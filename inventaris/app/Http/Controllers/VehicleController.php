<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::with('kategori');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('no_polisi', 'like', "%{$search}%")
                  ->orWhere('merk', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $vehicles = $query->latest()->paginate(10)->withQueryString();
        $categories = VehicleCategory::all();
        
        return view('kendaraan.index', compact('vehicles', 'categories'));
    }

    public function create()
    {
        $categories = VehicleCategory::all();
        return view('kendaraan.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_polisi' => 'required|string|max:20|unique:vehicles',
            'vin' => 'nullable|string|max:50',
            'jenis' => 'nullable|string|max:100',
            'merk' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'tahun' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'warna' => 'nullable|string|max:50',
            'km_terakhir' => 'nullable|integer|min:0',
            'servis_next' => 'nullable|date',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'nilai_aset' => 'nullable|numeric|min:0',
            'pic' => 'nullable|string|max:100',
            'lokasi' => 'nullable|string|max:100',
            'kategori_id' => 'nullable|exists:vehicle_categories,id',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('vehicles', 'public');
        }

        Vehicle::create($validated);

        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    public function edit(Vehicle $kendaraan)
    {
        $categories = VehicleCategory::all();
        return view('kendaraan.edit', compact('kendaraan', 'categories'));
    }

    public function update(Request $request, Vehicle $kendaraan)
    {
        $validated = $request->validate([
            'no_polisi' => 'required|string|max:20|unique:vehicles,no_polisi,' . $kendaraan->id,
            'vin' => 'nullable|string|max:50',
            'jenis' => 'nullable|string|max:100',
            'merk' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'tahun' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'warna' => 'nullable|string|max:50',
            'km_terakhir' => 'nullable|integer|min:0',
            'servis_next' => 'nullable|date',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'nilai_aset' => 'nullable|numeric|min:0',
            'pic' => 'nullable|string|max:100',
            'lokasi' => 'nullable|string|max:100',
            'kategori_id' => 'nullable|exists:vehicle_categories,id',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($kendaraan->foto) {
                Storage::disk('public')->delete($kendaraan->foto);
            }
            $validated['foto'] = $request->file('foto')->store('vehicles', 'public');
        }

        $kendaraan->update($validated);

        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan berhasil diperbarui.');
    }

    public function destroy(Vehicle $kendaraan)
    {
        if ($kendaraan->foto) {
            Storage::disk('public')->delete($kendaraan->foto);
        }
        $kendaraan->delete();

        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan berhasil dihapus.');
    }
}
