<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class CallbackController extends Controller
{
    public function midtrans(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed == $request->signature_key) {
            // Parse order_id to get real booking code (remove timestamp)
            $parts = explode('-', $request->order_id);
            if (count($parts) > 1 && is_numeric(end($parts))) {
                array_pop($parts);
            }
            $realBookingCode = implode('-', $parts);

            $booking = Booking::where('booking_code', $realBookingCode)->first();
            
            if (!$booking) {
                return response()->json(['message' => 'Booking not found'], 404);
            }

            if ($request->transaction_status == 'capture') {
                 // For credit card
                if ($request->fraud_status == 'challenge') {
                    $booking->update(['payment_status' => 'pending_verification']);
                } else {
                    $booking->update(['payment_status' => 'paid', 'status' => 'confirmed', 'paid_at' => now()]);
                }
            } elseif ($request->transaction_status == 'settlement') {
                // For other methods
                $booking->update(['payment_status' => 'paid', 'status' => 'confirmed', 'paid_at' => now()]);
            } elseif ($request->transaction_status == 'pending') {
                $booking->update(['payment_status' => 'waiting_payment']);
            } elseif ($request->transaction_status == 'deny') {
                $booking->update(['payment_status' => 'failed', 'status' => 'cancelled']);
            } elseif ($request->transaction_status == 'expire') {
                $booking->update(['payment_status' => 'expired', 'status' => 'cancelled']);
            } elseif ($request->transaction_status == 'cancel') {
                 $booking->update(['payment_status' => 'cancelled', 'status' => 'cancelled']);
            }
            
            return response()->json(['message' => 'Callback success']);
        }
        
        return response()->json(['message' => 'Invalid signature'], 403);
    }
}
