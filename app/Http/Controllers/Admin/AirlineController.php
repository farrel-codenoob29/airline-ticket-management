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
                    $btn = '<button class="editAirlineBtn px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 mr-2" data-id="' . $row->id . '">Edit</button>';
                    $btn .= '<button class="deleteAirlineBtn px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700" data-id="' . $row->id . '">Delete</button>';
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
