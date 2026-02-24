<?php

namespace App\Http\Controllers;

use App\Models\MessOccupant;
use App\Models\MessRoom;
use App\Models\MessCategory;
use App\Models\Department;
use Illuminate\Http\Request;

class MessOccupantController extends Controller
{
    public function index(Request $request)
    {
        $query = MessOccupant::with(['room', 'category', 'department']);

        // Search Filter (Generic)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('employee_name', 'like', "%{$search}%")
                  ->orWhere('sn', 'like', "%{$search}%");
            });
        }

        // Smart Categorical Filter
        if ($request->filled('filter')) {
            $filter = $request->filter;
            
            $query->where(function($q) use ($filter) {
                // Match Category Name
                $q->whereHas('category', function($catQ) use ($filter) {
                    $catQ->where('nama', $filter);
                })
                // Match Job Position (Jabatan)
                ->orWhere('position', 'like', "%{$filter}%")
                // Match Room Capacity / Type
                ->orWhereHas('room', function($roomQ) use ($filter) {
                    if ($filter === 'Single') {
                        $roomQ->where('kapasitas', 1);
                    } elseif ($filter === 'Double') {
                        $roomQ->where('kapasitas', 2);
                    } elseif ($filter === 'Dormitory') {
                        $roomQ->where('kapasitas', '>', 2);
                    } elseif ($filter === 'VIP') {
                        $roomQ->where('keterangan', 'like', '%VIP%');
                    }
                });

                // Additional check for VIP in position or notes
                if ($filter === 'VIP') {
                    $q->orWhere('position', 'like', '%VIP%')
                      ->orWhere('notes', 'like', '%VIP%');
                }
            });
        }

        // Backward compatibility for old 'category' param just in case
        if ($request->filled('category') && !$request->filled('filter')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('nama', $request->category);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $occupants = $query->latest()->paginate(10)->withQueryString();
        
        // Define filters for the view
        $filters = [
            'Senior Staf', 'Junior Staf', 'Non Staf'
        ];
        
        return view('mess.occupants.index', compact('occupants', 'filters'));
    }

    public function create()
    {
        $rooms = MessRoom::where('status', '!=', 'maintenance') // Logic changed to remove 'maintenance' from enum, but status might be 'terisi' or 'kosong'.  Actually we want rooms with capacity.
            ->withCount(['activeOccupants'])
            ->get()
            ->filter(fn($room) => $room->active_occupants_count < $room->kapasitas);
            
        $categories = MessCategory::all();
        $departments = Department::all();

        return view('mess.occupants.create', compact('rooms', 'categories', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:mess_rooms,id',
            'employee_name' => 'required|string|max:100',
            'sn' => 'nullable|string|max:30',
            'category_id' => 'nullable|exists:mess_categories,id',
            'position' => 'nullable|string|max:100',
            'department_id' => 'nullable|exists:departments,id',
            'phone_number' => 'nullable|string|max:20',
            'poh' => 'nullable|string',
            'entry_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $room = MessRoom::findOrFail($validated['room_id']);
        
        if ($room->activeOccupants()->count() >= $room->kapasitas) {
            return back()->with('error', 'Kamar sudah penuh.')->withInput();
        }

        $validated['status'] = 'active';
        MessOccupant::create($validated);
        $room->updateStatus();

        return redirect()->route('mess.occupants.index', ['category' => $request->query('category') ?? 'Senior Staf'])
            ->with('success', 'Penghuni berhasil ditambahkan.');
    }

    public function edit(MessOccupant $occupant)
    {
        // Allow moving to any room that is not full?
        // Logic just gets rooms.
        $rooms = MessRoom::where('status', '!=', 'maintenance')->get(); // Maintenance removed from Enum but we can just filter by capacity in UI
        $categories = MessCategory::all();
        $departments = Department::all();

        return view('mess.occupants.edit', compact('occupant', 'rooms', 'categories', 'departments'));
    }

    public function update(Request $request, MessOccupant $occupant)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:mess_rooms,id',
            'employee_name' => 'required|string|max:100',
            'sn' => 'nullable|string|max:30',
            'category_id' => 'nullable|exists:mess_categories,id',
            'position' => 'nullable|string|max:100',
            'department_id' => 'nullable|exists:departments,id',
            'phone_number' => 'nullable|string|max:20',
            'poh' => 'nullable|string',
            'entry_date' => 'required|date',
            'notes' => 'nullable|string',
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
        return back()->with('success', 'Penghuni berhasil checkout.');
    }

    public function destroy(MessOccupant $occupant)
    {
        $room = $occupant->room;
        $occupant->delete();
        $room->updateStatus();

        return redirect()->route('mess.occupants.index')->with('success', 'Data penghuni berhasil dihapus.');
    }
}
