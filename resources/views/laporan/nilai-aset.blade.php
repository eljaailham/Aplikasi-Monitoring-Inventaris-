@extends('layouts.app')

@section('title', 'Laporan Nilai Aset Total')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Laporan Nilai Aset</h1>
            <p class="text-slate-500 font-medium">Rekapitulasi total nilai aset perusahaan</p>
        </div>
        <div>
            <a href="{{ route('laporan.nilai-aset.pdf') }}" 
                class="px-6 py-3 bg-red-600 text-white rounded-2xl font-bold text-sm hover:bg-red-700 transition shadow-lg shadow-red-600/20 flex items-center gap-2">
                <i class="fas fa-file-pdf"></i>
                <span>Export PDF</span>
            </a>
        </div>
    </div>

    <!-- Grand Total -->
    <div class="bg-gradient-to-r from-brand-600 to-brand-800 rounded-[2rem] p-8 text-white shadow-xl shadow-brand-600/20 relative overflow-hidden">
        <div class="absolute top-0 right-0 p-8 opacity-10">
            <i class="fas fa-wallet text-9xl"></i>
        </div>
        <div class="relative z-10 text-center md:text-left">
            <p class="text-brand-100 font-bold uppercase tracking-widest text-sm mb-2">Total Estimasi Nilai Aset</p>
            <h2 class="text-4xl md:text-5xl font-black tracking-tight">Rp {{ number_format($grandTotal, 0, ',', '.') }}</h2>
            <p class="mt-4 text-sm text-brand-100 bg-white/10 inline-block px-4 py-2 rounded-xl backdrop-blur-sm">
                <i class="fas fa-info-circle mr-2"></i>Mencakup Kendaraan & Stok ATK
            </p>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Kendaraan -->
        <div class="bg-white border border-slate-200 p-6 rounded-[2rem] shadow-sm flex flex-col items-center text-center hover:border-blue-300 transition group">
            <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition shadow-sm">
                 <i class="fas fa-truck text-2xl"></i>
            </div>
            <h3 class="font-bold text-slate-800 text-lg mb-1">Aset Kendaraan</h3>
            <p class="text-3xl font-black text-slate-800 mb-2">{{ $kendaraan->jumlah ?? 0 }} <span class="text-sm text-slate-400 font-medium">Unit</span></p>
            <span class="px-4 py-2 bg-blue-50 text-blue-700 rounded-xl font-bold font-mono text-sm">
                Rp {{ number_format($kendaraan->total ?? 0, 0, ',', '.') }}
            </span>
        </div>

        <!-- ATK -->
        <div class="bg-white border border-slate-200 p-6 rounded-[2rem] shadow-sm flex flex-col items-center text-center hover:border-yellow-300 transition group">
            <div class="w-16 h-16 bg-yellow-50 text-yellow-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition shadow-sm">
                 <i class="fas fa-cubes text-2xl"></i>
            </div>
            <h3 class="font-bold text-slate-800 text-lg mb-1">Stok ATK</h3>
            <p class="text-3xl font-black text-slate-800 mb-2">{{ $atk->jumlah ?? 0 }} <span class="text-sm text-slate-400 font-medium">Item</span></p>
            <span class="px-4 py-2 bg-yellow-50 text-yellow-700 rounded-xl font-bold font-mono text-sm">
                Rp {{ number_format($atk->total ?? 0, 0, ',', '.') }}
            </span>
        </div>

        <!-- Mess -->
        <div class="bg-white border border-slate-200 p-6 rounded-[2rem] shadow-sm flex flex-col items-center text-center hover:border-emerald-300 transition group">
            <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition shadow-sm">
                 <i class="fas fa-building text-2xl"></i>
            </div>
            <h3 class="font-bold text-slate-800 text-lg mb-1">Fasilitas Mess</h3>
            <p class="text-3xl font-black text-slate-800 mb-2">{{ $mess }} <span class="text-sm text-slate-400 font-medium">Kamar</span></p>
            <span class="px-4 py-2 bg-slate-50 text-slate-400 rounded-xl font-bold text-xs uppercase tracking-wider">
                Non-Valuation Asset
            </span>
        </div>
    </div>

    <!-- Category Breakdown Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Kendaraan Table -->
        <div class="bg-white border border-slate-200 rounded-[2rem] shadow-sm overflow-hidden">
            <div class="px-8 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                <h3 class="text-lg font-black text-slate-800">Rincian Kategori Kendaraan</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4 text-center">Qty</th>
                            <th class="px-6 py-4 text-right">Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($byKategoriKendaraan as $k)
                        <tr class="hover:bg-brand-50/30 transition">
                            <td class="px-6 py-4 font-bold text-slate-700">{{ $k->kategori->nama ?? 'Tanpa Kategori' }}</td>
                            <td class="px-6 py-4 text-center font-bold text-slate-500">{{ $k->jumlah }}</td>
                            <td class="px-6 py-4 text-right font-mono text-sm font-bold text-brand-600">
                                Rp {{ number_format($k->total, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="px-6 py-8 text-center text-slate-400">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ATK Table -->
        <div class="bg-white border border-slate-200 rounded-[2rem] shadow-sm overflow-hidden">
             <div class="px-8 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                <h3 class="text-lg font-black text-slate-800">Rincian Kategori ATK</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4 text-center">Qty</th>
                            <th class="px-6 py-4 text-right">Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($byKategoriAtk as $a)
                        <tr class="hover:bg-brand-50/30 transition">
                            <td class="px-6 py-4 font-bold text-slate-700">{{ $a->kategori->nama ?? 'Tanpa Kategori' }}</td>
                            <td class="px-6 py-4 text-center font-bold text-slate-500">{{ $a->jumlah }}</td>
                            <td class="px-6 py-4 text-right font-mono text-sm font-bold text-brand-600">
                                Rp {{ number_format($a->total, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="px-6 py-8 text-center text-slate-400">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
