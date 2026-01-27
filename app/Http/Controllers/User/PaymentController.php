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

        return view('user.payment.index', compact('booking', 'bookings', 'totalPrice', 'bookingCode'));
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
