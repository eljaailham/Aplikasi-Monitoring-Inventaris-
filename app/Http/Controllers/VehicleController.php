<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleCategory;
use App\Models\Department;
use App\Models\Condition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::with(['category', 'department', 'condition']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('police_number', 'like', "%{$search}%")
                  ->orWhere('hull_number', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        if ($request->filled('condition_id')) {
            $query->where('condition_id', $request->condition_id);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Sort by police_number default, or next_service_date
        $query->orderBy('police_number', 'asc');

        $vehicles = $query->paginate(10)->withQueryString();
        
        $categories = VehicleCategory::all();
        $departments = Department::all();
        $conditions = Condition::all();
        
        return view('kendaraan.index', compact('vehicles', 'categories', 'departments', 'conditions'));
    }

    public function create()
    {
        $categories = VehicleCategory::all();
        $departments = Department::all();
        $conditions = Condition::all();
        
        return view('kendaraan.create', compact('categories', 'departments', 'conditions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'police_number' => 'required|string|max:20|unique:vehicles,police_number',
            'hull_number' => 'nullable|string|max:50',
            'chassis_number' => 'nullable|string|max:50|unique:vehicles,chassis_number',
            'engine_number' => 'nullable|string|max:50|unique:vehicles,engine_number',
            'commissioning_expired_date' => 'nullable|date',
            'category_id' => 'nullable|exists:vehicle_categories,id',
            'brand' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'last_km' => 'nullable|integer|min:0',
            'next_service_date' => 'nullable|date',
            'condition_id' => 'nullable|exists:conditions,id',
            'department_id' => 'nullable|exists:departments,id',
            'notes' => 'nullable|string',
            'photo_path' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'nilai_aset' => 'nullable|numeric|min:0', // Keep existing field
            'lokasi' => 'nullable|string|max:100',
        ]);

        if ($request->hasFile('photo_path')) {
            $validated['photo_path'] = $request->file('photo_path')->store('vehicles', 'public');
        }

        Vehicle::create($validated);

        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    public function edit(Vehicle $kendaraan)
    {
        $categories = VehicleCategory::all();
        $departments = Department::all();
        $conditions = Condition::all();

        return view('kendaraan.edit', compact('kendaraan', 'categories', 'departments', 'conditions'));
    }

    public function update(Request $request, Vehicle $kendaraan)
    {
        $validated = $request->validate([
            'police_number' => 'required|string|max:20|unique:vehicles,police_number,' . $kendaraan->id,
            'hull_number' => 'nullable|string|max:50',
            'chassis_number' => 'nullable|string|max:50|unique:vehicles,chassis_number,' . $kendaraan->id,
            'engine_number' => 'nullable|string|max:50|unique:vehicles,engine_number,' . $kendaraan->id,
            'commissioning_expired_date' => 'nullable|date',
            'category_id' => 'nullable|exists:vehicle_categories,id',
            'brand' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'last_km' => 'nullable|integer|min:0',
            'next_service_date' => 'nullable|date',
            'condition_id' => 'nullable|exists:conditions,id',
            'department_id' => 'nullable|exists:departments,id',
            'notes' => 'nullable|string',
            'photo_path' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
             'nilai_aset' => 'nullable|numeric|min:0',
            'lokasi' => 'nullable|string|max:100',
        ]);

        if ($request->hasFile('photo_path')) {
            if ($kendaraan->photo_path) {
                Storage::disk('public')->delete($kendaraan->photo_path);
            }
            $validated['photo_path'] = $request->file('photo_path')->store('vehicles', 'public');
        }

        $kendaraan->update($validated);

        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan berhasil diperbarui.');
    }

    public function destroy(Vehicle $kendaraan)
    {
        if ($kendaraan->photo_path) {
            Storage::disk('public')->delete($kendaraan->photo_path);
        }
        $kendaraan->delete();

        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan berhasil dihapus.');
    }
}
