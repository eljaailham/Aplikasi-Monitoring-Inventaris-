<?php

namespace App\Http\Controllers;

use App\Models\AtkItem;
use App\Models\AtkTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AtkTransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = AtkTransaction::with(['item', 'user']);

        if ($request->filled('search')) {
            $query->whereHas('item', fn($q) => $q->where('nama', 'like', "%{$request->search}%"));
        }

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        if ($request->filled('from') && $request->filled('to')) {
            $query->whereBetween('tanggal', [$request->from, $request->to]);
        }

        $transactions = $query->latest()->paginate(15)->withQueryString();
        $items = AtkItem::orderBy('nama')->get();
        
        return view('atk.transaksi.index', compact('transactions', 'items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:atk_items,id',
            'tipe' => 'required|in:masuk,keluar,pinjam,kembali',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'peminjam' => 'nullable|string|max:100',
            'departemen' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $item = AtkItem::findOrFail($validated['item_id']);

        // Check stock for keluar/pinjam
        if (in_array($validated['tipe'], ['keluar', 'pinjam'])) {
            if ($item->stok < $validated['jumlah']) {
                return back()->with('error', 'Stok tidak mencukupi!')->withInput();
            }
            $item->decrement('stok', $validated['jumlah']);
        } else {
            $item->increment('stok', $validated['jumlah']);
        }

        $validated['user_id'] = Auth::id();
        AtkTransaction::create($validated);

        return redirect()->route('atk.transactions')->with('success', 'Transaksi berhasil dicatat.');
    }
}
