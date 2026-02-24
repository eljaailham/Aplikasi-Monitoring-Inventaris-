<?php

namespace App\Http\Controllers;

use App\Models\MessRoom;
use App\Models\MessCategory;
use Illuminate\Http\Request;

class MessRoomController extends Controller
{
    public function index(Request $request)
    {
        // ✅ LOAD SEMUA PENGHUNI + DEPARTMENT
        $query = MessRoom::with([
            'kategori',
            'occupants.department'
        ]);

        if ($request->filled('search')) {
            $query->where('no_kamar', 'like', "%{$request->search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('gedung')) {
            $query->where('gedung', $request->gedung);
        }

        $rooms = $query->latest()->paginate(10)->withQueryString();
        $categories = MessCategory::all();
        $gedungs = MessRoom::distinct()->pluck('gedung')->filter();

        // Stats
        $totalRooms = MessRoom::count();
        $occupiedRooms = MessRoom::where('status', 'terisi')->count();
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100) : 0;

        return view('mess.rooms.index', compact(
            'rooms',
            'categories',
            'gedungs',
            'totalRooms',
            'occupiedRooms',
            'occupancyRate'
        ));
    }

    public function create()
    {
        $categories = MessCategory::all();
        return view('mess.rooms.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_kamar' => 'required|string|max:20|unique:mess_rooms',
            'gedung' => 'nullable|string|max:50',
            'lantai' => 'nullable|string|max:10',
            'kapasitas' => 'required|integer|min:1|max:20',
            'status' => 'required|in:kosong,terisi',
            'fasilitas' => 'nullable|string',
            'last_maintenance' => 'nullable|date',
            'kategori_id' => 'nullable|exists:mess_categories,id',
            'keterangan' => 'nullable|string',
        ]);

        MessRoom::create($validated);

        return redirect()->route('mess.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(MessRoom $mess)
    {
        $categories = MessCategory::all();
        return view('mess.rooms.edit', compact('mess', 'categories'));
    }

    public function update(Request $request, MessRoom $mess)
    {
        $validated = $request->validate([
            'no_kamar' => 'required|string|max:20|unique:mess_rooms,no_kamar,' . $mess->id,
            'gedung' => 'nullable|string|max:50',
            'lantai' => 'nullable|string|max:10',
            'kapasitas' => 'required|integer|min:1|max:20',
            'status' => 'required|in:kosong,terisi',
            'fasilitas' => 'nullable|string',
            'last_maintenance' => 'nullable|date',
            'kategori_id' => 'nullable|exists:mess_categories,id',
            'keterangan' => 'nullable|string',
        ]);

        $mess->update($validated);

        return redirect()->route('mess.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(MessRoom $mess)
    {
        if ($mess->activeOccupants()->count() > 0) {
            return redirect()->route('mess.index')
                ->with('error', 'Tidak dapat menghapus kamar yang masih ada penghuni aktif.');
        }

        $mess->delete();

        return redirect()->route('mess.index')
            ->with('success', 'Kamar berhasil dihapus.');
    }
}
