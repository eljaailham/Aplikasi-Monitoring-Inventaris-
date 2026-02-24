<?php

namespace App\Http\Controllers;

use App\Models\AtkItem;
use App\Models\AtkCategory;
use App\Models\AtkTransaction;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AtkStockController extends Controller
{
    public function index(Request $request)
    {
        $query = AtkItem::with('kategori');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('kode_barang', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->filled('status')) {
            if ($request->status == 'low') {
                $query->whereColumn('stok', '<=', 'min_stok');
            } elseif ($request->status == 'ok') {
                $query->whereColumn('stok', '>', 'min_stok');
            }
        }

        $items = $query->latest()->paginate(10)->withQueryString();
        $categories = AtkCategory::all();
        
        // Stats
        $totalItems = AtkItem::count();
        $lowStockCount = AtkItem::lowStock()->count();
        $totalValue = AtkItem::selectRaw('SUM(stok * harga_satuan) as total')->value('total') ?? 0;
        
        return view('atk.stok.index', compact('items', 'categories', 'totalItems', 'lowStockCount', 'totalValue'));
    }

    public function create()
    {
        $categories = AtkCategory::all();
        $suppliers = Supplier::where('status', 'active')->get();
        return view('atk.stok.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'nullable|string|max:30|unique:atk_items',
            'nama' => 'required|string|max:150',
            'kategori_id' => 'nullable|exists:atk_categories,id',
            'satuan' => 'required|string|max:30',
            'stok' => 'required|integer|min:0',
            'min_stok' => 'required|integer|min:0',
            'harga_satuan' => 'nullable|numeric|min:0',
            'lokasi_penyimpanan' => 'nullable|string|max:100',
            'expired_date' => 'nullable|date',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('atk', 'public');
        }

        $item = AtkItem::create($validated);

        // Log initial stock as transaction
        if ($validated['stok'] > 0) {
            AtkTransaction::create([
                'item_id' => $item->id,
                'tipe' => 'masuk',
                'jumlah' => $validated['stok'],
                'tanggal' => now(),
                'keterangan' => 'Stok awal',
                'user_id' => Auth::id(),
            ]);
        }

        return redirect()->route('atk.index')->with('success', 'Item ATK berhasil ditambahkan.');
    }

    public function edit(AtkItem $atk)
    {
        $categories = AtkCategory::all();
        $suppliers = Supplier::where('status', 'active')->get();
        return view('atk.stok.edit', compact('atk', 'categories', 'suppliers'));
    }

    public function update(Request $request, AtkItem $atk)
    {
        $validated = $request->validate([
            'kode_barang' => 'nullable|string|max:30|unique:atk_items,kode_barang,' . $atk->id,
            'nama' => 'required|string|max:150',
            'kategori_id' => 'nullable|exists:atk_categories,id',
            'satuan' => 'required|string|max:30',
            'min_stok' => 'required|integer|min:0',
            'harga_satuan' => 'nullable|numeric|min:0',
            'lokasi_penyimpanan' => 'nullable|string|max:100',
            'expired_date' => 'nullable|date',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($atk->foto) Storage::disk('public')->delete($atk->foto);
            $validated['foto'] = $request->file('foto')->store('atk', 'public');
        }

        $atk->update($validated);

        return redirect()->route('atk.index')->with('success', 'Item ATK berhasil diperbarui.');
    }

    public function destroy(AtkItem $atk)
    {
        if ($atk->foto) Storage::disk('public')->delete($atk->foto);
        $atk->delete();
        return redirect()->route('atk.index')->with('success', 'Item ATK berhasil dihapus.');
    }
}
