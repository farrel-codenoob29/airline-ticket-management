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
        
        return response()->json([
            'passenger_name' => $booking->passenger_name,
            'airline' => optional($booking->flight->airline)->name,
            'flight_code' => $booking->flight->flight_code,
            'class' => ucfirst(str_replace('_', ' ', $booking->ticket_class)),
            'seat_number' => $booking->seat_number,
            'status' => ucfirst($booking->status),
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

                // Tambahkan warna untuk status
                ->addColumn('status', function ($booking) {
                    $statusText = ucfirst($booking->status);
                    
                    if($booking->payment_status == 'pending_verification') {
                         $statusText = 'Verifikasi Admin';
                         $statusClass = 'bg-blue-100 text-blue-700';
                    } elseif ($booking->payment_status == 'waiting_payment') {
                         $statusText = 'Waiting Payment';
                         $statusClass = 'bg-yellow-100 text-yellow-700';
                    } elseif ($booking->status == 'confirmed') {
                         $statusClass = 'bg-green-100 text-green-700';
                    } elseif ($booking->status == 'expired') {
                        $statusClass = 'bg-red-100 text-red-700 font-bold'; // EXPIRED STYLE
                    } else {
                         $statusClass = 'bg-gray-100 text-gray-700';
                    }

                    return '<span class="px-2 py-1 rounded text-sm font-semibold ' . $statusClass . '">'
                        . $statusText . '</span>';
                })
                
                ->addColumn('payment_proof', function($booking) {
                    if($booking->payment_proof) {
                        return '<a href="'. asset('storage/' . $booking->payment_proof) .'" target="_blank" class="text-blue-600 hover:underline">Lihat Bukti</a>';
                    }
                    return '-';
                })

                // Tombol aksi
                ->addColumn('status_action', function ($booking) {
                    $status = strtolower(trim($booking->status));
                    $paymentStatus = $booking->payment_status;
                    
                    $buttons = '<div class="flex space-x-2 items-center">';

                    // Detail Button
                    $buttons .= '<button class="viewDetailBtn px-2 py-1 text-xs rounded bg-blue-500 text-white hover:bg-blue-600" data-id="' . $booking->id . '">Detail</button>';
 
                    // Only show actions if Payment Proof is uploaded (Pending Verification)
                    if ($status === 'pending' && $paymentStatus === 'pending_verification') {
                        // Confirm (Verification)
                        $buttons .= '<form method="POST" action="' . route('admin.bookings.updateStatus', $booking->id) . '" onsubmit="return confirm(\'Verifikasi pembayaran dan konfirmasi?\')">'
                            . csrf_field() . method_field('PATCH') . '
                    <input type="hidden" name="status" value="confirmed">
                    <button type="submit" class="px-2 py-1 text-xs rounded bg-green-500 text-white">
                        Verifikasi
                    </button>
                </form>';

                        // Cancel (Reject) - Opens Modal
                        $buttons .= '<button type="button" 
                            class="rejectBtn px-2 py-1 text-xs rounded bg-red-500 text-white" 
                            data-id="' . $booking->id . '"
                            data-url="' . route('admin.bookings.updateStatus', $booking->id) . '">
                            Tolak
                        </button>';
                    }

                    // Delete button for Cancelled OR Expired
                    if ($status === 'cancelled' || $status === 'expired') {
                        // Tombol Hapus
                        $buttons .= '<form method="POST" action="' . route('admin.bookings.destroy', $booking->id) . '" onsubmit="return confirm(\'Yakin ingin menghapus booking ini?\')">'
                            . csrf_field() . method_field('DELETE') . '
                    <button type="submit" class="px-2 py-1 text-xs rounded bg-red-500 text-white">
                        Delete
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
