<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function history()
    {
        $bookings = Booking::where('user_id', auth()->id())
                    ->with(['flight.airline', 'flight.fromAirport', 'flight.toAirport'])
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('user.payment.history', compact('bookings'));
    }

    public function index($bookingCode)
    {
        // Get all bookings with this code
        $bookings = Booking::where('booking_code', $bookingCode)->get();

        if ($bookings->isEmpty()) {
            return redirect()->route('user.flights.index')->with('error', 'Booking tidak ditemukan.');
        }

        $booking = $bookings->first();
        
        // Timer check
        if ($booking->payment_expires_at && Carbon::now()->greaterThan($booking->payment_expires_at) && $booking->payment_status === 'waiting_payment') {
             // Expire logic
             Booking::where('booking_code', $bookingCode)->update([
                 'status' => 'cancelled',
                 'payment_status' => 'expired'
             ]);
             
             return redirect()->route('user.flights.index')->with('error', 'Waktu pembayaran telah habis. Booking dibatalkan otomatis.');
        }

        $totalPrice = $bookings->sum('total_price');

        // Midtrans Config
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized');
        \Midtrans\Config::$is3ds = config('midtrans.is_3ds');

        // Check if snap_token already exists in booking (optional, to avoid re-generating)
        // For now, let's regenerate or use session if needed. 
        // We'll regenerate for simplicity or pass params.
        
        $params = [
            'transaction_details' => [
                'order_id' => $bookingCode . '-' . time(),
                'gross_amount' => (int) $totalPrice, // Must be integer
            ],
            'customer_details' => [
                'first_name' => $booking->passenger_name, // Or user name
                'email' => $booking->passenger_email,
                'phone' => auth()->user()->phone ?? '08123456789', // Fallback or fetch from user
            ],
        ];

        try {
            // Use createTransaction to get both token and redirect_url
            $transaction = \Midtrans\Snap::createTransaction($params);
            $snapToken = $transaction->token;
            $redirectUrl = $transaction->redirect_url;
        } catch (\Exception $e) {
            $snapToken = null;
            $redirectUrl = null;
            session()->flash('error', 'Midtrans Error: ' . $e->getMessage());
        }

        return view('user.payment.index', compact('booking', 'bookings', 'totalPrice', 'bookingCode', 'snapToken', 'redirectUrl'));
    }

    public function updateMethod(Request $request, $bookingCode)
    {
        $request->validate([
            'payment_method' => 'required|in:retail,transfer_bank',
        ]);

        Booking::where('booking_code', $bookingCode)->update([
            'payment_method' => $request->payment_method
        ]);

        return redirect()->route('user.payment.index', $bookingCode);
    }

    public function success(Request $request, $bookingCode)
    {
        $booking = Booking::where('booking_code', $bookingCode)->firstOrFail();

        // Localhost Fix: Check status directly from Midtrans API 
        // because Webhook won't reach localhost without Ngrok.
        
        try {
            \Midtrans\Config::$serverKey = config('midtrans.server_key');
            \Midtrans\Config::$isProduction = config('midtrans.is_production');
            \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized');
            \Midtrans\Config::$is3ds = config('midtrans.is_3ds');

            $midtransOrderId = $request->query('order_id') ?? $bookingCode;
            $status = \Midtrans\Transaction::status($midtransOrderId);
            $transactionStatus = $status->transaction_status;
            $fraudStatus = $status->fraud_status;

            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'challenge') {
                    $booking->update(['payment_status' => 'pending_verification']);
                } else {
                    $booking->update(['payment_status' => 'paid', 'status' => 'confirmed', 'paid_at' => now()]);
                }
            } elseif ($transactionStatus == 'settlement') {
                $booking->update(['payment_status' => 'paid', 'status' => 'confirmed', 'paid_at' => now()]);
            } elseif ($transactionStatus == 'pending') {
                $booking->update(['payment_status' => 'waiting_payment']);
            } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
                $booking->update(['payment_status' => 'cancelled', 'status' => 'cancelled']);
            }

        } catch (\Exception $e) {
            // Ignore error if transaction not found (e.g. direct access)
        }
        
        return view('user.payment.success', compact('booking'));
    }

    // Dev/Localhost only: Bypass payment for testing
    public function devPay($bookingCode)
    {
        if (config('app.env') !== 'local' && !config('midtrans.is_production')) {
             abort(403); 
        }

        $booking = Booking::where('booking_code', $bookingCode)->firstOrFail();
        $booking->update([
            'payment_status' => 'paid',
            'status' => 'confirmed', 
            'paid_at' => now()
        ]);

        return redirect()->route('user.payment.success', $bookingCode)->with('success', 'Bypassed Payment (Dev Mode)');
    }

    public function uploadProof(Request $request, $bookingCode)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'payment_method' => 'required|in:retail,transfer_bank',
        ]);

        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('payment_proofs', 'public');

            Booking::where('booking_code', $bookingCode)->update([
                'payment_proof' => $path,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending_verification', // User uploaded proof
                'paid_at' => \Carbon\Carbon::now(), 
            ]);

            return redirect()->route('user.payment.index', $bookingCode)->with('success', 'Bukti pembayaran berhasil diupload. Mohon tunggu verifikasi admin.');
        }

        return back()->with('error', 'Gagal upload bukti.');
    }
}
