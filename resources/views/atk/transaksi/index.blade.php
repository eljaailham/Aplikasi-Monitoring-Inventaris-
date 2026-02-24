@extends('layouts.app')

@section('title', 'Transaksi ATK')

@section('content')
<div class="space-y-8">
    <!-- Header & Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Logistik & Transaksi</h1>
            <p class="text-slate-500 font-medium">Pencatatan barang masuk, keluar, dan peminjaman</p>
        </div>
        <div class="flex gap-3">
            <button onclick="document.getElementById('transactionModal').classList.remove('hidden')" 
               class="px-6 py-3 bg-brand-600 text-white rounded-2xl font-bold text-sm hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">
                <i class="fas fa-plus mr-2"></i>Catat Transaksi
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-100 text-green-600 p-4 rounded-2xl flex items-center gap-3">
        <i class="fas fa-check-circle text-xl"></i>
        <span class="font-bold">{{ session('success') }}</span>
    </div>
    @endif
    
    @if(session('error'))
    <div class="bg-red-50 border border-red-100 text-red-600 p-4 rounded-2xl flex items-center gap-3">
        <i class="fas fa-exclamation-circle text-xl"></i>
        <span class="font-bold">{{ session('error') }}</span>
    </div>
    @endif

    <!-- Filter & Toolbar -->
    <div class="bg-white border border-slate-200 rounded-[2rem] p-6 shadow-sm">
        <form action="{{ route('atk.transactions') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4">
             <div class="md:col-span-4 relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama barang..."
                    class="w-full pl-11 pr-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 placeholder:text-slate-400 transition">
            </div>

            <div class="md:col-span-3">
                <select name="tipe" class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 cursor-pointer">
                    <option value="">Semua Tipe Transaksi</option>
                    <option value="masuk" {{ request('tipe') == 'masuk' ? 'selected' : '' }}>Barang Masuk</option>
                    <option value="keluar" {{ request('tipe') == 'keluar' ? 'selected' : '' }}>Barang Keluar</option>
                    <option value="pinjam" {{ request('tipe') == 'pinjam' ? 'selected' : '' }}>Peminjaman</option>
                    <option value="kembali" {{ request('tipe') == 'kembali' ? 'selected' : '' }}>Pengembalian</option>
                </select>
            </div>

            <div class="md:col-span-3 grid grid-cols-2 gap-2">
                 <input type="date" name="from" value="{{ request('from') }}" 
                    class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500">
                 <input type="date" name="to" value="{{ request('to') }}" 
                    class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500">
            </div>
            
            <div class="md:col-span-2">
                <button type="submit" class="w-full h-full bg-brand-900 text-white rounded-xl font-bold text-sm tracking-wide hover:bg-brand-950 transition py-3">
                    Filter Data
                </button>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white border border-slate-200 rounded-[2rem] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-8 py-5">Tanggal</th>
                        <th class="px-8 py-5">Barang</th>
                        <th class="px-8 py-5 text-center">Jenis Transaksi</th>
                        <th class="px-8 py-5 text-center">Jumlah</th>
                        <th class="px-8 py-5">Pihak Terkait</th>
                        <th class="px-8 py-5">Keterangan</th>
                        <th class="px-8 py-5 text-right">Dicatat Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transactions as $trx)
                    <tr class="hover:bg-brand-50/30 transition group">
                        <td class="px-8 py-5">
                            <span class="font-mono text-xs font-bold text-slate-500">{{ $trx->tanggal->format('d/m/Y') }}</span>
                        </td>
                        <td class="px-8 py-5">
                             <p class="text-sm font-bold text-slate-700 group-hover:text-brand-600 transition">{{ $trx->item->nama ?? '-' }}</p>
                        </td>
                        <td class="px-8 py-5 text-center">
                            @if($trx->tipe == 'masuk')
                                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-[10px] font-black uppercase tracking-wide">Masuk</span>
                            @elseif($trx->tipe == 'keluar')
                                <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-[10px] font-black uppercase tracking-wide">Keluar</span>
                            @elseif($trx->tipe == 'pinjam')
                                <span class="px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-[10px] font-black uppercase tracking-wide">Pinjam</span>
                            @else
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-[10px] font-black uppercase tracking-wide">Kembali</span>
                            @endif
                        </td>
                        <td class="px-8 py-5 text-center">
                            <span class="font-bold text-slate-700">{{ $trx->jumlah }}</span>
                        </td>
                        <td class="px-8 py-5">
                             <div class="flex flex-col">
                                <span class="text-xs font-bold text-slate-700">{{ $trx->peminjam ?? '-' }}</span>
                                <span class="text-[10px] text-slate-400 font-bold uppercase">{{ $trx->departemen ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-5 max-w-xs">
                             <p class="text-xs text-slate-500 font-medium truncate" title="{{ $trx->keterangan }}">{{ Str::limit($trx->keterangan, 30) }}</p>
                        </td>
                        <td class="px-8 py-5 text-right">
                             <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $trx->user->name ?? '-' }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                         <td colspan="7" class="px-8 py-16 text-center text-slate-400">
                            <div class="w-20 h-20 bg-slate-50 rounded-3xl mx-auto flex items-center justify-center mb-4">
                                <i class="fas fa-clipboard-list text-3xl text-slate-300"></i>
                            </div>
                            <p class="font-bold text-slate-500">Belum ada riwayat transaksi.</p>
                            <p class="text-xs mt-1">Catat transaksi baru untuk memulai data logistik.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
        <div class="px-8 py-6 border-t border-slate-100 bg-slate-50/50">
            {{ $transactions->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Stylized Modal -->
<div id="transactionModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 transition-opacity backdrop-blur-sm" aria-hidden="true" onclick="document.getElementById('transactionModal').classList.add('hidden')"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <!-- Modal Panel -->
        <div class="inline-block align-bottom bg-white rounded-[2rem] text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
            <div class="bg-white px-8 py-6 border-b border-slate-100 flex justify-between items-center">
                <h3 class="text-xl font-black text-slate-800" id="modal-title">Transaksi Baru</h3>
                <button onclick="document.getElementById('transactionModal').classList.add('hidden')" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:bg-slate-100 hover:text-slate-600 flex items-center justify-center transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form action="{{ route('atk.transactions.store') }}" method="POST" class="px-8 py-6 space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pilih Barang</label>
                    <select name="item_id" required class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 transition">
                        <option value="">-- Cari Barang --</option>
                        @foreach($items as $item)
                        <option value="{{ $item->id }}">{{ $item->nama }} (Stok: {{ $item->stok }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tipe Transaksi</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="tipe" value="masuk" class="peer sr-only" required>
                            <div class="px-4 py-3 bg-slate-50 rounded-xl text-center text-sm font-bold text-slate-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-600 peer-checked:ring-2 peer-checked:ring-emerald-500 transition">
                                <i class="fas fa-arrow-down mr-1"></i> Masuk
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="tipe" value="keluar" class="peer sr-only">
                            <div class="px-4 py-3 bg-slate-50 rounded-xl text-center text-sm font-bold text-slate-500 peer-checked:bg-red-50 peer-checked:text-red-600 peer-checked:ring-2 peer-checked:ring-red-500 transition">
                                <i class="fas fa-arrow-up mr-1 whitespace-nowrap"></i> Keluar
                            </div>
                        </label>
                         <label class="cursor-pointer">
                            <input type="radio" name="tipe" value="pinjam" class="peer sr-only">
                            <div class="px-4 py-3 bg-slate-50 rounded-xl text-center text-sm font-bold text-slate-500 peer-checked:bg-amber-50 peer-checked:text-amber-600 peer-checked:ring-2 peer-checked:ring-amber-500 transition">
                                <i class="fas fa-clock mr-1"></i> Pinjam
                            </div>
                        </label>
                         <label class="cursor-pointer">
                            <input type="radio" name="tipe" value="kembali" class="peer sr-only">
                            <div class="px-4 py-3 bg-slate-50 rounded-xl text-center text-sm font-bold text-slate-500 peer-checked:bg-blue-50 peer-checked:text-blue-600 peer-checked:ring-2 peer-checked:ring-blue-500 transition">
                                <i class="fas fa-check mr-1"></i> Kembali
                            </div>
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jumlah</label>
                        <input type="number" name="jumlah" required min="1" class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 transition">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pihak Terkait</label>
                        <input type="text" name="peminjam" placeholder="Nama..." class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 transition">
                    </div>
                     <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Departemen</label>
                        <input type="text" name="departemen" placeholder="Divisi..." class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="2" class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 transition" placeholder="Catatan tambahan..."></textarea>
                </div>

                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="document.getElementById('transactionModal').classList.add('hidden')" 
                        class="flex-1 px-6 py-3 bg-slate-100 text-slate-500 rounded-xl font-bold text-sm tracking-wide hover:bg-slate-200 transition">
                        Batal
                    </button>
                    <button type="submit" class="flex-[2] px-6 py-3 bg-brand-600 text-white rounded-xl font-bold text-sm tracking-wide hover:bg-brand-700 shadow-lg shadow-brand-600/20 transition">
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
