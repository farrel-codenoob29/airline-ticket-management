<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;

use App\Models\Booking;
use App\Models\Flight;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;


class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['flight.fromAirport', 'flight.toAirport'])
            ->where('user_id', auth()->id()) // 🛡️ hanya booking milik user
            ->latest()
            ->get();

        return view('user.bookings.index', compact('bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'passenger_name' => 'required|string|max:255',
            'seat_number' => [
                'required',
                Rule::unique('bookings')->where(function ($query) use ($request) {
                    return $query->where('flight_id', $request->flight_id);
                }),
            ],
        ]);

        $flightId = $request->flight_id;
        $seatNumber = $request->seat_number;

        $flight = Flight::findOrFail($flightId);

        // Cek jika kursi sudah diambil (redundan tapi aman)
        $seatTaken = Booking::where('flight_id', $flightId)
            ->where('seat_number', $seatNumber)
            ->exists();

        if ($seatTaken) {
            return back()->withErrors(['seat_number' => 'Kursi ini sudah dipesan. Silakan pilih kursi lain.'])->withInput();
        }

        // Cek jika kapasitas masih tersedia
        if ($flight->capacity <= 0) {
            return back()->withErrors(['seat_number' => 'Penerbangan ini sudah penuh.'])->withInput();
        }

        // Simpan booking
        Booking::create([
            'user_id' => auth()->id(),
            'flight_id' => $flightId,
            'passenger_name' => $request->passenger_name,
            'seat_number' => $seatNumber,
            'status' => 'pending',
        ]);

        // Kurangi kapasitas flight
        $flight->decrement('capacity');

        return redirect()->route('user.bookings.index')->with('success', 'Tiket berhasil dipesan!');
    }

    public function getAvailableSeats(Flight $flight)
    {
        $bookedSeats = $flight->bookings()->pluck('seat_number')->toArray();

        $allSeats = collect(range(1, $flight->capacity))->map(function ($num) {
            return 'A' . $num;
        });

        $availableSeats = $allSeats->filter(function ($seat) use ($bookedSeats) {
            return !in_array($seat, $bookedSeats);
        })->values();

        return response()->json($availableSeats);
    }

    public function availableSeats(Flight $flight)
    {
        $takenSeats = Booking::where('flight_id', $flight->id)->pluck('seat_number')->toArray();

        $seatSections = range('A', 'F');
        $seatsPerRow = count($seatSections);
        $totalRows = ceil($flight->capacity / $seatsPerRow);
        $totalValidSeats = [];

        for ($row = 1; $row <= $totalRows; $row++) {
            foreach ($seatSections as $col) {
                $seat = $col . $row;

                if (count($totalValidSeats) >= $flight->capacity) {
                    break 2;
                }

                $totalValidSeats[] = $seat;
            }
        }

        // Bagi berdasarkan status
        $available = array_values(array_diff($totalValidSeats, $takenSeats));

        return response()->json([
            'available' => $available,
            'all' => $totalValidSeats
        ]);
    }




    public function destroy(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403, 'Tidak diizinkan.');
        }

        if ($booking->status !== 'pending') {
            return back()->withErrors(['error' => 'Tiket tidak dapat dibatalkan karena sudah dikonfirmasi.']);
        }

        $flight = $booking->flight;
        $flight->increment('capacity');

        $booking->delete();

        return back()->with('success', 'Tiket berhasil dibatalkan.');
    }


}
