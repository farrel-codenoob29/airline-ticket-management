<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Booking;
use Yajra\DataTables\Facades\DataTables;

use App\Http\Controllers\Controller;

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
        ]);

        $booking->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status booking diperbarui.');
    }

    public function getTable(Request $request)
    {
        if ($request->ajax()) {
            $bookings = Booking::with(['user', 'flight.fromAirport', 'flight.toAirport']);

            return DataTables::of($bookings)
                ->addColumn('user', fn($booking) => $booking->user->email ?? '-')
                ->addColumn('from', fn($booking) => $booking->flight->fromAirport->city)
                ->addColumn('to', fn($booking) => $booking->flight->toAirport->city)
                ->addColumn('status', fn($booking) => ucfirst($booking->status))
                ->addColumn('status_action', function ($booking) {
                    $status = strtolower(trim($booking->status));
                    $buttons = '<div class="flex space-x-2">';

                    if ($status === 'pending') {
                        $buttons .= '<form method="POST" action="' . route('admin.bookings.updateStatus', $booking->id) . '" onsubmit="return confirm(\'Ubah status menjadi Confirmed?\')">
                    ' . csrf_field() . method_field('PATCH') . '
                    <input type="hidden" name="status" value="confirmed">
                    <button type="submit" class="px-2 py-1 text-xs rounded bg-green-500 text-white">
                        Confirm
                    </button>
                </form>';

                        $buttons .= '<form method="POST" action="' . route('admin.bookings.updateStatus', $booking->id) . '" onsubmit="return confirm(\'Ubah status menjadi Cancelled?\')">
                    ' . csrf_field() . method_field('PATCH') . '
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" class="px-2 py-1 text-xs rounded bg-red-500 text-white">
                        Cancel
                    </button>
                </form>';
                    }

                    $buttons .= '</div>';
                    return $buttons;
                })
                ->rawColumns(['status_action']) // penting untuk render HTML
                ->make(true);
        }

        abort(403);
    }

}
