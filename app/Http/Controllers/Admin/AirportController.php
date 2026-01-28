<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Airport;
use Yajra\DataTables\Facades\DataTables;

use App\Http\Controllers\Controller;

class AirportController extends Controller
{
    public function index()
    {
        return view('admin.airports.index');
    }

    public function create()
    {
        return view('admin.airports.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:airports,code|size:3|alpha',
            'name' => 'required',
            'city' => 'required|unique:airports,city',
            'country' => 'required',
        ]);

        $airport = Airport::create($request->all());

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Airport berhasil ditambahkan.',
                'airport' => $airport,
            ]);
        }

        return redirect()->route('admin.airports.index')->with('success', 'Airport berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $airport = Airport::findOrFail($id);
        return response()->json($airport);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|size:3|alpha',
            'name' => 'required|max:255',
            'city' => 'required|max:255',
            'country' => 'required|max:255',
        ]);

        $airport = Airport::findOrFail($id);
        $airport->update([
            'code' => $request->code,
            'name' => $request->name,
            'city' => $request->city,
            'country' => $request->country,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Airport berhasil diupdate.',
                'airport' => $airport
            ]);
        }

        return redirect()->route('admin.airports.index')->with('success', 'Airport telah diedit!');
    }

    public function destroy(Request $request, $id)
    {
        $airport = Airport::findOrFail($id);
        $airport->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Data bandara berhasil dihapus!',
            ]);
        }

        return redirect()->route('admin.airports.index')->with('success', 'data berhasil dihapus');
    }

    public function getTable(Request $request)
    {
        if ($request->ajax()) {
            $data = Airport::orderBy('created_at', 'desc')->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {

                    $btn = '
                        <div class="flex items-center space-x-2">
                        <button
                            class="editAirportModal group flex items-center justify-center w-8 h-8 bg-blue-50 text-blue-600 rounded-lg border border-blue-100 hover:bg-blue-600 hover:text-white hover:shadow-md transition-all duration-200"
                            data-url="' . route('admin.airports.edit', $row->id) . '"
                            title="Edit Bandara">
                            <svg class="w-4 h-4 transform group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                                <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>
                        </button>';

                    $btn .= '
                        <button
                            class="deleteAirportBtn group flex items-center justify-center w-8 h-8 bg-red-50 text-red-600 rounded-lg border border-red-100 hover:bg-red-600 hover:text-white hover:shadow-md transition-all duration-200"
                            data-id="' . $row->id . '"
                            title="Hapus Bandara">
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
    }
}
