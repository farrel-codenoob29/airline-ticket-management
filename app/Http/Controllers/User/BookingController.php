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
            'ticket_class' => 'required|in:economy,business,first_class',
            'seat_number' => [
                'required',
                Rule::unique('bookings')->where(function ($query) use ($request) {
                    return $query->where('flight_id', $request->flight_id);
                }),
            ],
        ]);

        $flightId = $request->flight_id;
        $seatNumber = $request->seat_number;
        $ticketClass = $request->ticket_class;

        $flight = Flight::with('airline')->findOrFail($flightId);

        // Cek jika kursi sudah diambil (redundan tapi aman)
        $seatTaken = Booking::where('flight_id', $flightId)
            ->where('seat_number', $seatNumber)
            ->exists();

        if ($seatTaken) {
            return back()->withErrors(['seat_number' => 'Kursi ini sudah dipesan. Silakan pilih kursi lain.'])->withInput();
        }

        // Cek kapasitas per kelas
        $bookedInClass = Booking::where('flight_id', $flightId)
            ->where('ticket_class', $ticketClass)
            ->count();
            
        $capacityColumn = 'capacity_' . $ticketClass;
        $maxCapacity = $flight->airline->$capacityColumn;

        if ($bookedInClass >= $maxCapacity) {
             return back()->withErrors(['ticket_class' => 'Kuota tiket untuk kelas ' . ucfirst($ticketClass) . ' sudah habis.'])->withInput();
        }

        // Tentukan harga berdasarkan kelas
        $priceColumn = 'price_' . $ticketClass;
        $totalPrice = $flight->$priceColumn;

        // Simpan booking
        Booking::create([
            'user_id' => auth()->id(),
            'flight_id' => $flightId,
            'passenger_name' => $request->passenger_name,
            'seat_number' => $seatNumber,
            'status' => 'pending',
            'ticket_class' => $ticketClass,
            'total_price' => $totalPrice, 
        ]);

        return redirect()->route('user.bookings.index')->with('success', 'Tiket berhasil dipesan!');
    }

    // public function getAvailableSeats(Flight $flight) ... Removed or updated if needed. 
    // It seems 'availableSeats' is the main one used by frontend (based on route names usually).
    // Let's check routes. 'bookings.seats' points to getAvailableSeats, 'bookings.available-seats' points to availableSeats.
    // I should update this one too just in case.
    public function getAvailableSeats(Flight $flight)
    {
        $bookedSeats = $flight->bookings()->pluck('seat_number')->toArray();
        $capacity = $flight->airline->total_capacity;

        $allSeats = collect(range(1, $capacity))->map(function ($num) {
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
        $airline = $flight->airline;

        $capacities = [
            'first_class' => $airline->capacity_first_class ?? 0,
            'business' => $airline->capacity_business ?? 0,
            'economy' => $airline->capacity_economy ?? 0,
        ];

        $seatSections = range('A', 'F');
        $seatsPerRow = count($seatSections);
        
        $allSeats = [];
        $currentRow = 1;

        foreach ($capacities as $class => $cap) {
            if ($cap <= 0) continue;

            $rowsForClass = ceil($cap / $seatsPerRow);
            $generatedCount = 0;

            for ($i = 0; $i < $rowsForClass; $i++) {
                foreach ($seatSections as $col) {
                    if ($generatedCount >= $cap) break;

                    $seatCode = $col . $currentRow;
                    $allSeats[] = [
                        'code' => $seatCode,
                        'class' => $class,
                        'available' => !in_array($seatCode, $takenSeats),
                    ];
                    $generatedCount++;
                }
                $currentRow++;
            }
        }

        return response()->json([
            'seats' => $allSeats,
            'capacities' => $capacities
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

        // $flight = $booking->flight;
        // $flight->increment('capacity'); // Removed

        $booking->delete();

        return back()->with('success', 'Tiket berhasil dibatalkan.');
    }


}
