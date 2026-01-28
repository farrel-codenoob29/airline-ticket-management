<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Flight;
use App\Models\Airport;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;


use App\Http\Controllers\Controller;

class FlightController extends Controller
{
    public function index()
    {
        $airports = Airport::orderBy('code')->get();
        $airlines = \App\Models\Airline::orderBy('name')->get();
        $flights = Flight::with(['fromAirport', 'toAirport', 'airline'])->get();

        return view('admin.flights.index', compact('airports', 'flights', 'airlines'));
    }

    public function userIndex()
    {
        $flights = Flight::with(['fromAirport', 'toAirport'])
            ->where('capacity', '>', 0)
            ->where('departure_time', '>', Carbon::now()) // Hide past flights
            ->orderBy('departure_time')
            ->get();

        return view('user.flights.index', compact('flights'));
    }

    public function create()
    {
        return view('admin.flights.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'flight_code' => 'required|string|unique:flights,flight_code',
            'airline_id' => 'required|exists:airlines,id',
            'from_airport_id' => 'required|exists:airports,id|different:to_airport_id',
            'to_airport_id' => 'required|exists:airports,id',
            'departure_time' => 'required|date|before:arrival_time',
            'arrival_time' => 'required|date|after:departure_time',
            'price_economy' => 'nullable|numeric|min:0',
            'price_business' => 'nullable|numeric|min:0',
            'price_first_class' => 'nullable|numeric|min:0',
        ]);

        $flights = Flight::create($validatedData);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Airport berhasil ditambahkan.',
                'flight' => $flights,
            ]);
        }


        return redirect()->route('admin.flights.index')->with('success', 'Penerbangan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $flight = Flight::findOrFail($id);
        return response()->json($flight);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'flight_code' => 'required|alpha_num|size:5|unique:flights,flight_code,' . $id,
            'airline_id' => 'required|exists:airlines,id',
            'from_airport_id' => 'required|exists:airports,id|different:to_airport_id',
            'to_airport_id' => 'required|exists:airports,id|different:from_airport_id',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after_or_equal:departure_time',
            'price_economy' => 'nullable|numeric|min:0',
            'price_business' => 'nullable|numeric|min:0',
            'price_first_class' => 'nullable|numeric|min:0',
        ]);

        $flight = Flight::findOrFail($id);
        $flight->update([
            'flight_code' => $request->flight_code,
            'airline_id' => $request->airline_id,
            'from_airport_id' => $request->from_airport_id,
            'to_airport_id' => $request->to_airport_id,
            'departure_time' => $request->departure_time,
            'arrival_time' => $request->arrival_time,
            // capacity removed
            'price_economy' => $request->price_economy,
            'price_business' => $request->price_business,
            'price_first_class' => $request->price_first_class,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Flight berhasil diupdate.',
                'flight' => $flight
            ]);
        }

        return redirect()->route('admin.flights.index')->with('success', 'Flight telah diedit!');
    }

    public function destroy(Request $request, $id)
    {
        $flight = Flight::findOrFail($id);
        $flight->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Data Penerbangan berhasil dihapus!',
            ]);
        }

        return redirect()->route('admin.flights.index')->with('success', 'data berhasil dihapus');
    }

    public function show($id)
    {

        try {
            $flight = Flight::with(['fromAirport', 'toAirport'])->findOrFail($id);

            return response()->json([
                'airline' => optional($flight->airline)->name,
                'flight_code' => $flight->flight_code,
                'departure_date' => Carbon::parse($flight->departure_time)->format('d F Y'),
                'departure_time' => Carbon::parse($flight->departure_time)->format('H:i A'),
                'arrival_date' => Carbon::parse($flight->arrival_time)->format('d F Y'),
                'arrival_time' => Carbon::parse($flight->arrival_time)->format('H:i A'),
                'arrival_time' => Carbon::parse($flight->arrival_time)->format('H:i A'),
                'arrival_time' => Carbon::parse($flight->arrival_time)->format('H:i A'),
                'capacity' => optional($flight->airline)->total_capacity ?? 0,
                'airline_capacities' => [
                    'economy' => optional($flight->airline)->capacity_economy ?? 0,
                    'business' => optional($flight->airline)->capacity_business ?? 0,
                    'first_class' => optional($flight->airline)->capacity_first_class ?? 0,
                ],
                'price_economy' => $flight->price_economy,
                'price_business' => $flight->price_business,
                'price_first_class' => $flight->price_first_class,
                'from_airport' => [
                    'name' => optional($flight->fromAirport)->name,
                    'code' => optional($flight->fromAirport)->code,
                    'city' => optional($flight->fromAirport)->city,
                ],
                'to_airport' => [
                    'name' => optional($flight->toAirport)->name,
                    'code' => optional($flight->toAirport)->code,
                    'city' => optional($flight->toAirport)->city,
                ],
            ]);
        } catch (\Throwable $e) {
            \Log::error("Gagal mengambil data flight: " . $e->getMessage());
            return response()->json(['error' => 'Gagal memuat data flight.'], 500);
        }
    }

    public function getTable(Request $request)
    {
        if ($request->ajax()) {
            $data = Flight::with(['fromAirport', 'toAirport', 'airline'])->orderBy('created_at', 'desc')->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('airline', function($row){
                    return $row->airline->name ?? '-';
                })
                ->addColumn('from_airport', function ($row) {
                    return $row->fromAirport->name ?? '-';
                })
                ->addColumn('to_airport', function ($row) {
                    return $row->toAirport->name ?? '-';
                })
                ->addColumn('departure_time', function ($row) {
                    return \Carbon\Carbon::parse($row->departure_time)->format('d-m-Y H:i');
                })
                ->addColumn('arrival_time', function ($row) {
                    return \Carbon\Carbon::parse($row->arrival_time)->format('d-m-Y H:i');
                })
                ->addColumn('capacity', function ($row) {
                    return $row->airline->total_capacity ?? '-';
                })
                ->addColumn('price_economy', function ($row) {
                    return $row->price_economy ? 'Rp ' . number_format($row->price_economy, 0, ',', '.') : '-';
                })
                ->addColumn('price_business', function ($row) {
                    return $row->price_business ? 'Rp ' . number_format($row->price_business, 0, ',', '.') : '-';
                })
                ->addColumn('price_first_class', function ($row) {
                    return $row->price_first_class ? 'Rp ' . number_format($row->price_first_class, 0, ',', '.') : '-';
                })
                ->addColumn('status', function ($row) {
                    if (Carbon::now()->greaterThan($row->departure_time)) {
                        return '<div class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-1.5"></span>
                            Selesai/Expired
                        </div>';
                    }
                    return '<div class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                         <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                         Scheduled
                    </div>';
                })
                ->addColumn('aksi', function ($row) {
                    $btn = '
                        <div class="flex items-center justify-end space-x-2">
                        <button
                            class="editFlightModal group flex items-center justify-center w-8 h-8 bg-blue-50 text-blue-600 rounded-lg border border-blue-100 hover:bg-blue-600 hover:text-white hover:shadow-md transition-all duration-200"
                            data-url="' . route('admin.flights.edit', $row->id) . '"
                            title="Edit Penerbangan">
                            <svg class="w-4 h-4 transform group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                                <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>
                        </button>';

                    $btn .= '
                        <button
                            class="deleteFlightBtn group flex items-center justify-center w-8 h-8 bg-red-50 text-red-600 rounded-lg border border-red-100 hover:bg-red-600 hover:text-white hover:shadow-md transition-all duration-200"
                            data-id="' . $row->id . '"
                            title="Hapus Penerbangan">
                            <svg class="w-4 h-4 transform group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <polyline points="3 6 5 6 21 6" />
                                <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6" />
                                <path d="M10 11v6" />
                                <path d="M14 11v6" />
                                <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2" />
                            </svg>
                        </button>
                        </div>';

                    return $btn;
                })

                ->rawColumns(['status', 'aksi'])
                ->make(true);
        }
    }
}
