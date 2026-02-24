@extends('layouts.app')

@section('title', 'Laporan Mutasi / History')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
           <h1 class="text-2xl font-black text-slate-800">Riwayat Mutasi Barang</h1>
            <p class="text-slate-500 font-medium">Laporan lengkap riwayat transaksi ATK masuk & keluar</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('laporan.mutasi.pdf', request()->all()) }}" 
                class="px-6 py-3 bg-red-600 text-white rounded-2xl font-bold text-sm hover:bg-red-700 transition shadow-lg shadow-red-600/20 flex items-center gap-2">
                <i class="fas fa-file-pdf"></i>
                <span>Export PDF</span>
            </a>
        </div>
    </div>

    <!-- Filter Section (Toolbar) -->
    <div class="bg-white border border-slate-200 rounded-[2rem] p-6 shadow-sm">
        <form action="" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <!-- Search -->
            <div class="md:col-span-4">
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pencarian</label>
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-3.5 text-slate-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Barang, Peminjam..." 
                        class="w-full pl-10 pr-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-semibold text-slate-700 placeholder-slate-400 focus:ring-2 focus:ring-brand-500 focus:bg-white transition shadow-inner">
                </div>
            </div>

            <!-- Date Range -->
            <div class="md:col-span-2">
                 <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Dari Tanggal</label>
                <input type="date" name="from" value="{{ request('from') }}" 
                    class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-semibold text-slate-700 focus:ring-2 focus:ring-brand-500 focus:bg-white transition shadow-inner">
            </div>
            <div class="md:col-span-2">
                 <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Sampai Tanggal</label>
                <input type="date" name="to" value="{{ request('to') }}" 
                    class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-semibold text-slate-700 focus:ring-2 focus:ring-brand-500 focus:bg-white transition shadow-inner">
            </div>

            <!-- Type Filter -->
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tipe Transaksi</label>
                <div class="relative">
                    <select name="tipe" class="w-full pl-4 pr-10 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 focus:bg-white transition shadow-inner appearance-none cursor-pointer">
                        <option value="">Semua Tipe</option>
                        <option value="masuk" {{ request('tipe') == 'masuk' ? 'selected' : '' }}>Masuk</option>
                        <option value="keluar" {{ request('tipe') == 'keluar' ? 'selected' : '' }}>Keluar</option>
                        <option value="pinjam" {{ request('tipe') == 'pinjam' ? 'selected' : '' }}>Pinjam</option>
                        <option value="kembali" {{ request('tipe') == 'kembali' ? 'selected' : '' }}>Kembali</option>
                    </select>
                    <i class="fas fa-chevron-down absolute right-4 top-3.5 text-slate-400 pointer-events-none text-xs"></i>
                </div>
            </div>

            <!-- Actions -->
            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 py-3 bg-brand-600 text-white rounded-xl font-bold text-sm hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">
                    Filter
                </button>
                <a href="{{ route('laporan.mutasi') }}" class="px-4 py-3 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 transition font-bold" title="Reset Filter">
                    <i class="fas fa-redo-alt"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Stats Summary -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white border border-slate-200 p-6 rounded-[2rem] shadow-sm flex flex-col items-center justify-center text-center">
            <span class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1">Barang Masuk</span>
            <span class="text-3xl font-black text-green-600">{{ $summary['masuk']->total_qty ?? 0 }}</span>
        </div>
        <div class="bg-white border border-slate-200 p-6 rounded-[2rem] shadow-sm flex flex-col items-center justify-center text-center">
            <span class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1">Barang Keluar</span>
            <span class="text-3xl font-black text-red-600">{{ $summary['keluar']->total_qty ?? 0 }}</span>
        </div>
        <div class="bg-white border border-slate-200 p-6 rounded-[2rem] shadow-sm flex flex-col items-center justify-center text-center">
            <span class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1">Dipinjam</span>
            <span class="text-3xl font-black text-yellow-500">{{ $summary['pinjam']->total_qty ?? 0 }}</span>
        </div>
        <div class="bg-white border border-slate-200 p-6 rounded-[2rem] shadow-sm flex flex-col items-center justify-center text-center">
             <span class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1">Dikembalikan</span>
             <span class="text-3xl font-black text-blue-600">{{ $summary['kembali']->total_qty ?? 0 }}</span>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white border border-slate-200 rounded-[2rem] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-5">Tanggal</th>
                        <th class="px-6 py-5">Item Barang</th>
                        <th class="px-6 py-5 text-center">Tipe Mutasi</th>
                        <th class="px-6 py-5 text-center">Qty</th>
                        <th class="px-6 py-5">Peminjam / Penerima</th>
                        <th class="px-6 py-5">Keterangan</th>
                        <th class="px-6 py-5">Operator</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($data as $trx)
                    <tr class="hover:bg-brand-50/30 transition group">
                        <td class="px-6 py-4 font-bold text-slate-600 text-xs">
                            <span class="flex items-center gap-2">
                                <i class="far fa-calendar-alt text-slate-400"></i>
                                {{ $trx->tanggal->format('d/m/Y') }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-slate-700 block">{{ $trx->item->nama ?? 'Item Terhapus' }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                             @if($trx->tipe == 'masuk')
                                <span class="px-3 py-1 rounded-lg bg-green-100 text-green-700 text-[10px] font-black uppercase">Masuk</span>
                            @elseif($trx->tipe == 'keluar')
                                <span class="px-3 py-1 rounded-lg bg-red-100 text-red-700 text-[10px] font-black uppercase">Keluar</span>
                            @elseif($trx->tipe == 'pinjam')
                                <span class="px-3 py-1 rounded-lg bg-yellow-100 text-yellow-700 text-[10px] font-black uppercase">Pinjam</span>
                            @elseif($trx->tipe == 'kembali')
                                <span class="px-3 py-1 rounded-lg bg-blue-100 text-blue-700 text-[10px] font-black uppercase">Kembali</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-black text-slate-800 text-sm bg-slate-100 px-3 py-1 rounded-lg">{{ $trx->jumlah }}</span>
                        </td>
                        <td class="px-6 py-4">
                             @if($trx->peminjam)
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-slate-200 flex items-center justify-center text-[10px] font-bold text-slate-500">
                                        {{ substr($trx->peminjam, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-semibold text-slate-700">{{ $trx->peminjam }}</span>
                                </div>
                            @else
                                <span class="text-xs text-slate-400 italic">Self / Internal</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-xs text-slate-500 font-medium truncate max-w-[200px]" title="{{ $trx->keterangan }}">
                                {{ $trx->keterangan ?? '-' }}
                            </p>
                        </td>
                         <td class="px-6 py-4">
                            <span class="text-[10px] font-bold text-brand-600 bg-brand-50 px-2 py-1 rounded text-center block w-fit">
                                {{ $trx->user->name ?? 'System' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-slate-400 font-bold">
                            Tidak ada data transaksi yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-100">
            {{ $data->withQueryString()->links() }} <!-- Using standard pagination for now, customize if needed -->
        </div>
    </div>
</div>
@endsection
