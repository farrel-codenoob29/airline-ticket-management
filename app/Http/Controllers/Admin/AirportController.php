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
                        <button
                            class="editAirportModal inline-flex items-center px-3 py-1.5 mr-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            data-url="' . route('admin.airports.edit', $row->id) . '"
                            title="Edit Bandara">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.121 2.121 0 113 3L7 19l-4 1 1-4 12.5-12.5z" />
                            </svg>
                            Edit
                        </button>';

                    $btn .= '
                        <button
                            class="deleteAirportBtn inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-red-600 rounded hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500"
                            data-id="' . $row->id . '"
                            title="Hapus Bandara">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <polyline points="3 6 5 6 21 6" />
                                <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6" />
                                <path d="M10 11v6" />
                                <path d="M14 11v6" />
                                <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2" />
                            </svg>
                            Delete
                        </button>';

                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);

        }
    }
}
