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
                    Booking::where('booking_code', $bookingCode)->update(['payment_status' => 'pending_verification']);
                    return redirect()->route('user.payment.index', $bookingCode)->with('info', 'Pembayaran sedang diverifikasi.');
                } else {
                    Booking::where('booking_code', $bookingCode)->update(['payment_status' => 'paid', 'status' => 'confirmed', 'paid_at' => now()]);
                }
            } elseif ($transactionStatus == 'settlement') {
                Booking::where('booking_code', $bookingCode)->update(['payment_status' => 'paid', 'status' => 'confirmed', 'paid_at' => now()]);
            } elseif ($transactionStatus == 'pending') {
                Booking::where('booking_code', $bookingCode)->update(['payment_status' => 'waiting_payment']);
                return redirect()->route('user.payment.index', $bookingCode)->with('warning', 'Pembayaran belum diselesaikan. Silakan lakukan pembayaran.');
            } elseif ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
                Booking::where('booking_code', $bookingCode)->update(['payment_status' => 'cancelled', 'status' => 'cancelled']);
                return redirect()->route('user.payment.index', $bookingCode)->with('error', 'Pembayaran gagal atau kadaluarsa.');
            }

        } catch (\Exception $e) {
            // Ignore error if transaction not found (e.g. direct access)
            // If direct access and no status check possible, generic check
        }
        
        // Final check before showing success view
        if ($booking->payment_status !== 'paid') {
             return redirect()->route('user.payment.index', $bookingCode)->with('warning', 'Status pembayaran belum terkonfirmasi.');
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
        Booking::where('booking_code', $bookingCode)->update([
            'payment_status' => 'paid',
            'status' => 'confirmed', 
            'paid_at' => now()
        ]);

        return redirect()->route('user.payment.success', $bookingCode)->with('success', 'Bypassed Payment (Dev Mode)');
    }


    public function charge(Request $request, $bookingCode)
    {
        $request->validate([
            'payment_type' => 'required|in:gopay,bank_transfer',
            'bank' => 'nullable|required_if:payment_type,bank_transfer|in:bca,bni,bri,mandiri,permata',
        ]);

        $booking = Booking::where('booking_code', $bookingCode)->firstOrFail();
        $totalPrice = Booking::where('booking_code', $bookingCode)->sum('total_price');

        // Save Payment Method
        Booking::where('booking_code', $bookingCode)->update(['payment_method' => $request->payment_type]);

        // Midtrans Config
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized');
        \Midtrans\Config::$is3ds = config('midtrans.is_3ds');

        $params = [
            'payment_type' => $request->payment_type,
            'transaction_details' => [
                'order_id' => $bookingCode . '-' . time(), // Unique ID per attempt
                'gross_amount' => (int) $totalPrice,
            ],
            'customer_details' => [
                'first_name' => $booking->passenger_name,
                'email' => $booking->passenger_email,
                'phone' => auth()->user()->phone ?? '08123456789',
            ],
        ];

        if ($request->payment_type == 'gopay') {
            $params['gopay'] = [
                'enable_callback' => true,
                'callback_url' => route('user.payment.success', $bookingCode) // Optional redirect
            ];
        } elseif ($request->payment_type == 'bank_transfer') {
            $params['bank_transfer'] = [
                'bank' => $request->bank
            ];
        }

        try {
            $response = \Midtrans\CoreApi::charge($params);
            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
