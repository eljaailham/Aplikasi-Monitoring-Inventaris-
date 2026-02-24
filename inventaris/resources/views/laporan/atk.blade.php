@extends('layouts.app')

@section('title', 'Laporan Stok ATK')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Laporan Stok ATK</h1>
            <p class="text-slate-500 font-medium">Rekapitulasi inventaris dan valuasi aset ATK</p>
        </div>
        <div>
            <a href="{{ route('laporan.atk.pdf', request()->all()) }}" 
                class="px-6 py-3 bg-red-600 text-white rounded-2xl font-bold text-sm hover:bg-red-700 transition shadow-lg shadow-red-600/20 flex items-center gap-2">
                <i class="fas fa-file-pdf"></i>
                <span>Export PDF</span>
            </a>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Total Item Terdaftar</p>
            <h3 class="text-3xl font-black text-slate-800">{{ $totalItems }}</h3>
        </div>
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Stok Perlu Restock</p>
            <h3 class="text-3xl font-black text-red-600">{{ $lowStock }}</h3>
        </div>
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Total Valuasi Aset</p>
            <h3 class="text-3xl font-black text-slate-800">Rp {{ number_format($totalValue, 0, ',', '.') }}</h3>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="bg-white border border-slate-200 rounded-[2rem] p-6 shadow-sm">
        <form action="" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div class="md:col-span-12 lg:col-span-4 relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Kode atau Nama Barang..." 
                    class="w-full pl-11 pr-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 placeholder:text-slate-400 transition">
            </div>
            <div class="md:col-span-6 lg:col-span-2">
                 <input type="date" name="from" value="{{ request('from') }}" placeholder="Dari Tanggal"
                    class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500">
            </div>
            <div class="md:col-span-6 lg:col-span-2">
                 <input type="date" name="to" value="{{ request('to') }}" placeholder="Sampai Tanggal"
                    class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500">
            </div>
            <div class="md:col-span-6 lg:col-span-2">
                <select name="status" class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="low" {{ request('status') == 'low' ? 'selected' : '' }}>Stok Rendah</option>
                </select>
            </div>
            <div class="md:col-span-6 lg:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 bg-brand-900 text-white rounded-xl font-bold text-sm tracking-wide hover:bg-brand-950 transition">
                    Filter
                </button>
                <a href="{{ route('laporan.atk') }}" class="px-4 py-3 bg-slate-100 text-slate-500 rounded-xl hover:bg-slate-200 transition">
                    <i class="fas fa-refresh"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white border border-slate-200 rounded-[2rem] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-5">Kode</th>
                        <th class="px-6 py-5">Nama Barang</th>
                        <th class="px-6 py-5">Kategori</th>
                        <th class="px-6 py-5 text-center">Stok Fisik</th>
                        <th class="px-6 py-5 text-center">Limit Min</th>
                        <th class="px-6 py-5 text-center">Status</th>
                        <th class="px-6 py-5 text-right">Harga Satuan</th>
                        <th class="px-6 py-5 text-right">Total Nilai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($data as $item)
                    <tr class="hover:bg-brand-50/30 transition group {{ $item->isLowStock() ? 'bg-red-50/30' : '' }}">
                        <td class="px-6 py-4 font-mono text-xs font-bold text-slate-500">{{ $item->kode_barang ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-bold text-slate-700">{{ $item->nama }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-black uppercase tracking-wide">
                                {{ $item->kategori->nama ?? '-' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center font-bold text-slate-700">
                            {{ $item->stok }} <span class="text-[10px] text-slate-400 font-medium uppercase">{{ $item->satuan }}</span>
                        </td>
                        <td class="px-6 py-4 text-center text-xs font-medium text-slate-400">{{ $item->min_stok }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($item->isLowStock())
                                <span class="px-2 py-1 bg-red-100 text-red-700 rounded-md text-[10px] font-black uppercase tracking-wide">Restock</span>
                            @else
                                <span class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded-md text-[10px] font-black uppercase tracking-wide">Aman</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right font-mono text-xs text-slate-600">
                            Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-right font-mono text-xs font-bold text-slate-800">
                            Rp {{ number_format($item->stok * $item->harga_satuan, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 border-t border-slate-200">
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-right text-xs font-black uppercase tracking-widest text-slate-500">Total Valuasi Aset:</td>
                        <td class="px-6 py-4 text-right font-mono text-sm font-black text-brand-700">
                            Rp {{ number_format($totalValue, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
