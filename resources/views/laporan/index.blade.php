@extends('layouts.app')

@section('title', 'Pusat Laporan')

@section('content')
<div class="space-y-8">
    <div>
        <h1 class="text-2xl font-black text-slate-800">Pusat Laporan</h1>
        <p class="text-slate-500 font-medium">Pilih jenis laporan untuk melihat statistik dan ekspor data</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Laporan 1: Kendaraan -->
        <a href="{{ route('laporan.kendaraan') }}" 
           class="group bg-white border border-slate-200 p-8 rounded-[2rem] hover:border-blue-500 hover:shadow-xl hover:shadow-blue-500/10 transition relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50 rounded-full group-hover:bg-blue-100 transition"></div>
            <div class="relative">
                <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-6 shadow-sm group-hover:scale-110 transition duration-300">
                    <i class="fas fa-truck-pickup text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2 group-hover:text-blue-600 transition">Inventaris Kendaraan</h3>
                <p class="text-sm text-slate-500 leading-relaxed font-medium">Laporan lengkap unit kendaraan, status kondisi fisik, dan riwayat servis.</p>
                <div class="mt-6 flex items-center text-xs font-bold text-blue-600 uppercase tracking-widest">
                    <span>Lihat Laporan</span>
                    <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition"></i>
                </div>
            </div>
        </a>

        <!-- Laporan 2: Mess -->
        <a href="{{ route('laporan.mess') }}" 
           class="group bg-white border border-slate-200 p-8 rounded-[2rem] hover:border-emerald-500 hover:shadow-xl hover:shadow-emerald-500/10 transition relative overflow-hidden">
             <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-50 rounded-full group-hover:bg-emerald-100 transition"></div>
            <div class="relative">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-6 shadow-sm group-hover:scale-110 transition duration-300">
                    <i class="fas fa-hotel text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2 group-hover:text-emerald-600 transition">Pengelolaan Mess</h3>
                <p class="text-sm text-slate-500 leading-relaxed font-medium">Data okupansi kamar, daftar penghuni aktif, dan status maintenance.</p>
                 <div class="mt-6 flex items-center text-xs font-bold text-emerald-600 uppercase tracking-widest">
                    <span>Lihat Laporan</span>
                    <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition"></i>
                </div>
            </div>
        </a>

        <!-- Laporan 3: ATK -->
        <a href="{{ route('laporan.atk') }}" 
           class="group bg-white border border-slate-200 p-8 rounded-[2rem] hover:border-brand-500 hover:shadow-xl hover:shadow-brand-500/10 transition relative overflow-hidden">
             <div class="absolute -right-4 -top-4 w-24 h-24 bg-brand-50 rounded-full group-hover:bg-brand-100 transition"></div>
            <div class="relative">
                <div class="w-14 h-14 bg-brand-50 text-brand-600 rounded-2xl flex items-center justify-center mb-6 shadow-sm group-hover:scale-110 transition duration-300">
                    <i class="fas fa-box-open text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2 group-hover:text-brand-600 transition">Stok & Logistik ATK</h3>
                <p class="text-sm text-slate-500 leading-relaxed font-medium">Monitoring sisa stok ATK, riwayat barang masuk/keluar, dan peringatan stok.</p>
                 <div class="mt-6 flex items-center text-xs font-bold text-brand-600 uppercase tracking-widest">
                    <span>Lihat Laporan</span>
                    <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition"></i>
                </div>
            </div>
        </a>

        <!-- Laporan 4: Nilai Aset -->
        <a href="{{ route('laporan.nilai-aset') }}" 
           class="group bg-white border border-slate-200 p-8 rounded-[2rem] hover:border-purple-500 hover:shadow-xl hover:shadow-purple-500/10 transition relative overflow-hidden">
             <div class="absolute -right-4 -top-4 w-24 h-24 bg-purple-50 rounded-full group-hover:bg-purple-100 transition"></div>
            <div class="relative">
                <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mb-6 shadow-sm group-hover:scale-110 transition duration-300">
                    <i class="fas fa-coins text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2 group-hover:text-purple-600 transition">Valuasi Aset Total</h3>
                <p class="text-sm text-slate-500 leading-relaxed font-medium">Ringkasan nilai total aset perusahaan berdasarkan kategori dan lokasi.</p>
                 <div class="mt-6 flex items-center text-xs font-bold text-purple-600 uppercase tracking-widest">
                    <span>Lihat Laporan</span>
                    <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition"></i>
                </div>
            </div>
        </a>

        <!-- Laporan 5: Mutasi -->
        <a href="{{ route('laporan.mutasi') }}" 
           class="group bg-white border border-slate-200 p-8 rounded-[2rem] hover:border-orange-500 hover:shadow-xl hover:shadow-orange-500/10 transition relative overflow-hidden">
             <div class="absolute -right-4 -top-4 w-24 h-24 bg-orange-50 rounded-full group-hover:bg-orange-100 transition"></div>
            <div class="relative">
                <div class="w-14 h-14 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center mb-6 shadow-sm group-hover:scale-110 transition duration-300">
                    <i class="fas fa-history text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2 group-hover:text-orange-600 transition">Log Aktivitas & Mutasi</h3>
                <p class="text-sm text-slate-500 leading-relaxed font-medium">Rekam jejak perubahan data, perbaikan, dan aktivitas user.</p>
                 <div class="mt-6 flex items-center text-xs font-bold text-orange-600 uppercase tracking-widest">
                    <span>Lihat Laporan</span>
                    <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition"></i>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
