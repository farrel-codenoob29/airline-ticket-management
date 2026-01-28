<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;

use App\Models\Booking;
use App\Models\Flight;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;


class BookingController extends Controller
{
    public function index()
    {
        // AUTO-UPDATE: Set status 'confirmed' -> 'expired' if flight departure_time has passed
        Booking::where('user_id', auth()->id())
            ->where('status', 'confirmed')
            ->whereHas('flight', function ($query) {
                $query->where('departure_time', '<', \Carbon\Carbon::now());
            })
            ->update(['status' => 'expired']);

        $bookings = Booking::with(['flight.fromAirport', 'flight.toAirport'])
            ->where('user_id', auth()->id()) // 🛡️ hanya booking milik user
            ->where('user_hidden', false)
            ->latest()
            ->get();

        return view('user.bookings.index', compact('bookings'));
    }

    public function create($flightId)
    {
        $flight = Flight::with(['airline', 'fromAirport', 'toAirport'])->findOrFail($flightId);
        
        // Prevent booking past flights
        if ($flight->departure_time < now()) {
            return redirect()->back()->with('error', 'Maaf, penerbangan ini sudah berangkat atau kedaluwarsa.');
        }

        return view('user.bookings.create', compact('flight'));
    }

    public function preview(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'ticket_class' => 'required|in:economy,business,first_class',
            'passenger_count' => 'required|integer|min:1',
            'passengers' => 'required|array',
            'passengers.*.title' => 'required|string',
            'passengers.*.name' => 'required|string',
            'selected_seats' => 'required|json',
            'passenger_email' => 'required|email',
        ]);

        $flight = Flight::with('airline', 'fromAirport', 'toAirport')->findOrFail($request->flight_id);

        if ($flight->departure_time < now()) {
            return redirect()->route('user.flights.index')->with('error', 'Penerbangan sudah kedaluwarsa.');
        }

        $selectedSeats = json_decode($request->selected_seats, true);
        
        if (count($selectedSeats) !== (int)$request->passenger_count) {
             return back()->withErrors(['selected_seats' => 'Jumlah kursi yang dipilih tidak sesuai dengan jumlah penumpang.'])->withInput();
        }
        
        // Calculate total price
        $priceColumn = 'price_' . $request->ticket_class;
        $unitPrice = $flight->$priceColumn;
        $totalPrice = $unitPrice * $request->passenger_count;

        return view('user.bookings.preview', [
            'flight' => $flight,
            'data' => $request->all(),
            'selectedSeats' => $selectedSeats,
            'unitPrice' => $unitPrice,
            'totalPrice' => $totalPrice,
            'ticketClass' => $request->ticket_class
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'ticket_class' => 'required|in:economy,business,first_class',
            'passengers' => 'required|array',
            'passengers.*.title' => 'required|string',
            'passengers.*.name' => 'required|string',
            'selected_seats' => 'required|array',
            'passenger_email' => 'required|email',
        ]);

        $flight = Flight::with('airline')->findOrFail($request->flight_id);

        // Final check for expiration
        if ($flight->departure_time < now()) {
            return redirect()->route('user.flights.index')->with('error', 'Gagal memproses. Penerbangan ini sudah berangkat.');
        }

        $bookingCode = 'ORD-' . strtoupper(uniqid());
        $priceColumn = 'price_' . $request->ticket_class;
        $unitPrice = $flight->$priceColumn;

        $passengers = $request->passengers;
        $seats = $request->selected_seats; // Array of seat codes

        // Loop passengers and create booking rows
        // Should verify availability again to be safe
        
        foreach ($passengers as $index => $passenger) {
            $seat = $seats[$index];
            
            // Final check
             $seatTaken = Booking::where('flight_id', $flight->id)
                ->where('seat_number', $seat)
                ->exists();
            
            if ($seatTaken) {
                return redirect()->route('user.flights.index')->with('error', "Kursi $seat sudah terisi! Silakan ulang pemesanan.");
            }

            Booking::create([
                'user_id' => auth()->id(),
                'flight_id' => $flight->id,
                'booking_code' => $bookingCode,
                'passenger_title' => $passenger['title'],
                'passenger_name' => $passenger['name'],
                'passenger_email' => $request->passenger_email,
                'seat_number' => $seat,
                'ticket_class' => $request->ticket_class,
                'total_price' => $unitPrice, // Price per ticket
                'status' => 'pending', // Pending confirmation
                'payment_status' => 'waiting_payment',
                'payment_expires_at' => \Carbon\Carbon::now()->addHour(),
            ]);
        }

        return redirect()->route('user.payment.index', $bookingCode)->with('success', 'Booking berhasil! Silakan selesaikan pembayaran.');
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

        // Jika status cancelled, expired, atau rejected -> Hide (Soft Delete for User)
        if (in_array($booking->status, ['cancelled', 'expired', 'rejected'])) {
            $booking->update(['user_hidden' => true]);
            return back()->with('success', 'Riwayat booking dihapus dari daftar.');
        }

        // Jika status pending -> Delete Permanen (Batal Booking)
        if ($booking->status == 'pending') {
            $booking->delete();
             return back()->with('success', 'Tiket berhasil dibatalkan.');
        }

        return back()->withErrors(['error' => 'Tiket tidak dapat dibatalkan karena sudah dikonfirmasi / dibayar.']);
    }

    public function showModal($id)
    {
        $booking = Booking::with(['flight.airline', 'flight.fromAirport', 'flight.toAirport'])->findOrFail($id);
        
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        return view('user.bookings.modal.show', compact('booking'));
    }

    public function printTicket(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403);
        }

        if ($booking->status !== 'confirmed') {
            return back()->with('error', 'Tiket belum dikonfirmasi.');
        }

        $booking->load(['flight.airline', 'flight.fromAirport', 'flight.toAirport']);

        // Generate QR Code
        $qrcode = base64_encode(QrCode::format('svg')->size(100)->generate($booking->booking_code));

        $pdf = Pdf::loadView('user.bookings.ticket_pdf', compact('booking', 'qrcode'));
        $pdf->setPaper('a4', 'landscape'); // Or portrait, landscape usually nice for tickets

        return $pdf->stream('E-Ticket-' . $booking->booking_code . '.pdf');
    }
}
