<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Airline;
use Yajra\DataTables\Facades\DataTables;

class AirlineController extends Controller
{
    public function index()
    {
        return view('admin.airlines.index');
    }

    public function getTable(Request $request)
    {
        if ($request->ajax()) {
            $data = Airline::orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '
                        <div class="flex items-center space-x-2">
                        <button
                            class="editAirlineBtn group flex items-center justify-center w-8 h-8 bg-blue-50 text-blue-600 rounded-lg border border-blue-100 hover:bg-blue-600 hover:text-white hover:shadow-md transition-all duration-200"
                            data-id="' . $row->id . '"
                            title="Edit Maskapai">
                            <svg class="w-4 h-4 transform group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                                <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>
                        </button>';

                    $btn .= '
                        <button
                            class="deleteAirlineBtn group flex items-center justify-center w-8 h-8 bg-red-50 text-red-600 rounded-lg border border-red-100 hover:bg-red-600 hover:text-white hover:shadow-md transition-all duration-200"
                            data-id="' . $row->id . '"
                            title="Hapus Maskapai">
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
                ->rawColumns(['action'])
                ->make(true);
        }
        return abort(404);
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:airlines,code',
            'name' => 'required|string',
            'country' => 'required|string',
            'capacity_economy' => 'nullable|integer|min:0',
            'capacity_business' => 'nullable|integer|min:0',
            'capacity_first_class' => 'nullable|integer|min:0',
        ]);

        $totalCapacity = ($request->capacity_economy ?? 0) + ($request->capacity_business ?? 0) + ($request->capacity_first_class ?? 0);

        Airline::create([
            'code' => $request->code,
            'name' => $request->name,
            'country' => $request->country,
            'capacity_economy' => $request->capacity_economy,
            'capacity_business' => $request->capacity_business,
            'capacity_first_class' => $request->capacity_first_class,
            'total_capacity' => $totalCapacity,
        ]);

        return response()->json(['success' => true, 'message' => 'Airline added successfully.']);
    }

    public function edit($id)
    {
        $airline = Airline::findOrFail($id);
        return response()->json($airline);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|string|unique:airlines,code,' . $id,
            'name' => 'required|string',
            'country' => 'required|string',
            'capacity_economy' => 'nullable|integer|min:0',
            'capacity_business' => 'nullable|integer|min:0',
            'capacity_first_class' => 'nullable|integer|min:0',
        ]);

        $totalCapacity = ($request->capacity_economy ?? 0) + ($request->capacity_business ?? 0) + ($request->capacity_first_class ?? 0);

        $airline = Airline::findOrFail($id);
        $airline->update([
            'code' => $request->code,
            'name' => $request->name,
            'country' => $request->country,
            'capacity_economy' => $request->capacity_economy,
            'capacity_business' => $request->capacity_business,
            'capacity_first_class' => $request->capacity_first_class,
            'total_capacity' => $totalCapacity,
        ]);

        return response()->json(['success' => true, 'message' => 'Airline updated successfully.']);
    }

    public function destroy($id)
    {
        Airline::findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Airline deleted successfully.']);
    }
}
