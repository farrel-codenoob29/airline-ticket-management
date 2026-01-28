<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Booking;
use Yajra\DataTables\Facades\DataTables;

use App\Http\Controllers\Controller;

use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        return view('admin.bookings.index');
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
            'cancellation_reason' => 'required_if:status,cancelled',
        ]);

        $data = [
            'status' => $request->status,
        ];

        // Ensure payment status is synced if confirming
        if ($request->status == 'confirmed') {
            $data['payment_status'] = 'paid';
            if (!$booking->paid_at) {
                $data['paid_at'] = Carbon::now();
            }
        } elseif ($request->status == 'cancelled') {
             $data['cancellation_reason'] = $request->cancellation_reason;
             $data['is_refunded'] = $request->has('is_refunded');
        }

        $booking->update($data);

        return back()->with('success', 'Status booking diperbarui.');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);

        // Kembalikan kursi jika ada seat dan flight
        // if ($booking->status === 'cancelled' && $booking->flight) {
        //     $booking->flight->increment('capacity');
        // }

        $booking->delete();

        return redirect()->back()->with('success', 'Booking berhasil dihapus.');
    }


    public function show($id)
    {
        $booking = Booking::with(['user', 'flight.airline', 'flight.fromAirport', 'flight.toAirport'])->findOrFail($id);
        
        $statusLabel = ucfirst($booking->status);
        if($booking->payment_status == 'pending_verification') $statusLabel = 'Pending Verification';
        if($booking->payment_status == 'waiting_payment') $statusLabel = 'Waiting Payment';

        return response()->json([
            'passenger_name' => $booking->passenger_name,
            'airline' => optional($booking->flight->airline)->name,
            'flight_code' => $booking->flight->flight_code,
            'class' => ucfirst(str_replace('_', ' ', $booking->ticket_class)),
            'seat_number' => $booking->seat_number,
            'status' => $statusLabel,
            'payment_proof_url' => $booking->payment_proof ? asset('storage/' . $booking->payment_proof) : null,
            'total_price' => 'Rp ' . number_format($booking->total_price, 0, ',', '.'),
            'route' => $booking->flight->fromAirport->city . ' -> ' . $booking->flight->toAirport->city,
            'departure_time' => Carbon::parse($booking->flight->departure_time)->translatedFormat('d M Y H:i'),
            'payment_method' => $booking->payment_method ? ucfirst(str_replace('_', ' ', $booking->payment_method)) : 'Menunggu Pembayaran',
            'paid_at' => $booking->paid_at ? Carbon::parse($booking->paid_at)->translatedFormat('d M Y H:i') : '-',
        ]);
    }

    public function getTable(Request $request)
    {
        if ($request->ajax()) {
            // AUTO-UPDATE: Set status 'confirmed' -> 'expired' if flight departure_time has passed
            try {
                Booking::where('status', 'confirmed')
                    ->whereHas('flight', function ($query) {
                        $query->where('departure_time', '<', Carbon::now());
                    })
                    ->update(['status' => 'expired']);
            } catch (\Exception $e) {
                // Log error but allow table to load
                \Log::error("Failed to auto-expire bookings: " . $e->getMessage());
            }


            $bookings = Booking::with(['user', 'flight.fromAirport', 'flight.toAirport']);

            return DataTables::of($bookings)
                ->addColumn('user', fn($booking) => $booking->user->email ?? '-')
                ->addColumn('from', fn($booking) => $booking->flight->fromAirport->city)
                ->addColumn('to', fn($booking) => $booking->flight->toAirport->city)
                ->addColumn('ticket_class', fn($booking) => ucfirst(str_replace('_', ' ', $booking->ticket_class ?? '-')))
                ->addColumn('total_price', fn($booking) => $booking->total_price ? 'Rp ' . number_format($booking->total_price, 0, ',', '.') : '-')

                // Status Badge with updated styling
                ->addColumn('status', function ($booking) {
                    $statusText = ucfirst($booking->status);
                    $baseClass = "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border";
                    
                    if($booking->payment_status == 'pending_verification') {
                         $statusText = 'Verifikasi Admin';
                         $statusClass = 'bg-blue-50 text-blue-700 border-blue-200';
                    } elseif ($booking->payment_status == 'waiting_payment') {
                         $statusText = 'Waiting Payment';
                         $statusClass = 'bg-amber-50 text-amber-700 border-amber-200';
                    } elseif ($booking->status == 'confirmed') {
                         $statusClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                    } elseif ($booking->status == 'expired') {
                        $statusClass = 'bg-gray-100 text-gray-500 border-gray-200';
                    } else { // Cancelled or others
                         $statusClass = 'bg-red-50 text-red-700 border-red-200';
                    }

                    return "<span class=\"{$baseClass} {$statusClass}\">{$statusText}</span>";
                })
                
                // Payment Proof: Thumbnail or Link
                ->addColumn('payment_proof', function($booking) {
                    if($booking->payment_proof) {
                        $url = asset('storage/' . $booking->payment_proof);
                         return '
                            <a href="'.$url.'" target="_blank" class="group relative flex items-center justify-center w-8 h-8 bg-gray-100 rounded-lg border border-gray-200 hover:border-blue-500 transition-colors">
                                <svg class="w-4 h-4 text-gray-500 group-hover:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                         ';
                    }
                    return '<span class="text-gray-300">-</span>';
                })

                // Action Buttons: Modern Icon Buttons
                ->addColumn('status_action', function ($booking) {
                    $status = strtolower(trim($booking->status));
                    $paymentStatus = $booking->payment_status;
                    
                    $buttons = '<div class="flex items-center space-x-2">';

                    // Detail Button (Blue Eye)
                    $buttons .= '
                        <button class="viewDetailBtn group flex items-center justify-center w-8 h-8 bg-blue-50 text-blue-600 rounded-lg border border-blue-100 hover:bg-blue-600 hover:text-white transition-all shadow-sm" 
                            data-id="' . $booking->id . '" title="Lihat Detail">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </button>';
 
                    // Verify (Green Check) - Only if Pending Verification
                    if ($status === 'pending' && $paymentStatus === 'pending_verification') {
                        $buttons .= '
                        <form method="POST" action="' . route('admin.bookings.updateStatus', $booking->id) . '" onsubmit="return confirm(\'Verifikasi pembayaran ini?\')">
                            ' . csrf_field() . method_field('PATCH') . '
                            <input type="hidden" name="status" value="confirmed">
                            <button type="submit" class="group flex items-center justify-center w-8 h-8 bg-emerald-50 text-emerald-600 rounded-lg border border-emerald-100 hover:bg-emerald-600 hover:text-white transition-all shadow-sm" title="Verifikasi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </button>
                        </form>';

                        // Reject (Red X)
                        $buttons .= '
                        <button type="button" 
                            class="rejectBtn group flex items-center justify-center w-8 h-8 bg-red-50 text-red-600 rounded-lg border border-red-100 hover:bg-red-600 hover:text-white transition-all shadow-sm" 
                            data-id="' . $booking->id . '"
                            data-url="' . route('admin.bookings.updateStatus', $booking->id) . '" title="Tolak / Batalkan">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>';
                    }

                    // Delete (Trash) - Only if Cancelled or Expired
                    if ($status === 'cancelled' || $status === 'expired') {
                        $buttons .= '
                        <form method="POST" action="' . route('admin.bookings.destroy', $booking->id) . '" onsubmit="return confirm(\'Hapus riwayat booking ini?\')">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="group flex items-center justify-center w-8 h-8 bg-gray-50 text-gray-500 rounded-lg border border-gray-200 hover:bg-red-600 hover:text-white hover:border-red-600 transition-all shadow-sm" title="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>';
                    }

                    $buttons .= '</div>';
                    return $buttons;
                })

                ->rawColumns(['status', 'payment_proof', 'status_action']) // render HTML
                ->make(true);
        }

        abort(403);

    }
}
