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

        // Cek apakah kursi sudah diambil di penerbangan yang sama
        $seatTaken = Booking::where('flight_id', $flightId)
            ->where('seat_number', $seatNumber)
            ->exists();

        if ($seatTaken) {
            return back()->withErrors(['seat_number' => 'Kursi ini sudah dipesan. Silakan pilih kursi lain.'])->withInput();
        }

        // Simpan booking
        Booking::create([
            'user_id' => auth()->id(),
            'flight_id' => $flightId,
            'passenger_name' => $request->passenger_name,
            'seat_number' => $seatNumber,
            'status' => 'pending', // atau 'pending' sesuai kebutuhan
        ]);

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
        $allSeats = [];

        // Contoh pembuatan kursi A1 - Axx berdasarkan kapasitas
        for ($i = 1; $i <= $flight->capacity; $i++) {
            $seat = 'A' . $i;
            if (!in_array($seat, $takenSeats)) {
                $allSeats[] = $seat;
            }
        }

        return response()->json($allSeats);
    }



}
