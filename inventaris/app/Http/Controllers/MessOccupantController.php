<?php

namespace App\Http\Controllers;

use App\Models\MessOccupant;
use App\Models\MessRoom;
use Illuminate\Http\Request;

class MessOccupantController extends Controller
{
    public function index(Request $request)
    {
        $query = MessOccupant::with('room');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('karyawan_nama', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $occupants = $query->latest()->paginate(10)->withQueryString();
        
        return view('mess.occupants.index', compact('occupants'));
    }

    public function create()
    {
        $rooms = MessRoom::where('status', '!=', 'maintenance')
            ->withCount(['activeOccupants'])
            ->get()
            ->filter(fn($room) => $room->active_occupants_count < $room->kapasitas);
            
        return view('mess.occupants.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:mess_rooms,id',
            'karyawan_nama' => 'required|string|max:100',
            'nik' => 'nullable|string|max:30',
            'jabatan' => 'nullable|string|max:100',
            'departemen' => 'nullable|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'checkin_date' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $room = MessRoom::findOrFail($validated['room_id']);
        
        if ($room->activeOccupants()->count() >= $room->kapasitas) {
            return back()->with('error', 'Kamar sudah penuh.')->withInput();
        }

        $validated['status'] = 'active';
        MessOccupant::create($validated);
        $room->updateStatus();

        return redirect()->route('mess.occupants.index')->with('success', 'Penghuni berhasil ditambahkan.');
    }

    public function edit(MessOccupant $occupant)
    {
        $rooms = MessRoom::where('status', '!=', 'maintenance')->get();
        return view('mess.occupants.edit', compact('occupant', 'rooms'));
    }

    public function update(Request $request, MessOccupant $occupant)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:mess_rooms,id',
            'karyawan_nama' => 'required|string|max:100',
            'nik' => 'nullable|string|max:30',
            'jabatan' => 'nullable|string|max:100',
            'departemen' => 'nullable|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'checkin_date' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $oldRoom = $occupant->room;
        $occupant->update($validated);
        
        $oldRoom->updateStatus();
        if ($oldRoom->id !== $validated['room_id']) {
            MessRoom::find($validated['room_id'])->updateStatus();
        }

        return redirect()->route('mess.occupants.index')->with('success', 'Data penghuni berhasil diperbarui.');
    }

    public function checkout(MessOccupant $occupant)
    {
        $occupant->checkout();
        return redirect()->route('mess.occupants.index')->with('success', 'Penghuni berhasil checkout.');
    }

    public function destroy(MessOccupant $occupant)
    {
        $room = $occupant->room;
        $occupant->delete();
        $room->updateStatus();

        return redirect()->route('mess.occupants.index')->with('success', 'Data penghuni berhasil dihapus.');
    }
}
