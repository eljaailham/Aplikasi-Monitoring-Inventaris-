@extends('layouts.app')

@section('title', 'Laporan Pengelolaan Mess')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Laporan Pengelolaan Mess</h1>
            <p class="text-slate-500 font-medium">Rekapitulasi data kamar, penghuni, dan okupansi</p>
        </div>
        <div>
            <a href="{{ route('laporan.mess.pdf', request()->all()) }}" 
                class="px-6 py-3 bg-red-600 text-white rounded-2xl font-bold text-sm hover:bg-red-700 transition shadow-lg shadow-red-600/20 flex items-center gap-2">
                <i class="fas fa-file-pdf"></i>
                <span>Export PDF</span>
            </a>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Total Kamar</p>
            <h3 class="text-3xl font-black text-slate-800">{{ $totalRooms }}</h3>
        </div>
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kamar Terisi</p>
            <h3 class="text-3xl font-black text-blue-600">{{ $occupiedRooms }}</h3>
        </div>
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Sedang Maintenance</p>
            <h3 class="text-3xl font-black text-amber-500">{{ $maintenanceRooms }}</h3>
        </div>
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Occupancy Rate</p>
            <h3 class="text-3xl font-black text-emerald-600">{{ $occupancyRate }}%</h3>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="bg-white border border-slate-200 rounded-[2rem] p-6 shadow-sm">
        <form action="" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div class="md:col-span-8 lg:col-span-4 relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor kamar, nama penghuni, atau nik..." 
                    class="w-full pl-11 pr-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 placeholder:text-slate-400 transition">
            </div>
            <div class="md:col-span-6 lg:col-span-3">
                 <input type="date" name="from" value="{{ request('from') }}" placeholder="Dari Tanggal"
                    class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500">
            </div>
            <div class="md:col-span-6 lg:col-span-3">
                 <input type="date" name="to" value="{{ request('to') }}" placeholder="Sampai Tanggal"
                    class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500">
            </div>
            <div class="md:col-span-12 lg:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 bg-brand-900 text-white rounded-xl font-bold text-sm tracking-wide hover:bg-brand-950 transition">
                    Filter
                </button>
                <a href="{{ route('laporan.mess') }}" class="px-4 py-3 bg-slate-100 text-slate-500 rounded-xl hover:bg-slate-200 transition">
                    <i class="fas fa-refresh"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Rooms Table -->
    <div class="bg-white border border-slate-200 rounded-[2rem] shadow-sm overflow-hidden mb-8">
        <div class="px-8 py-5 border-b border-slate-100 bg-slate-50">
            <h3 class="text-lg font-black text-slate-800">Daftar Kamar Mess</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-8 py-4">No. Kamar</th>
                        <th class="px-8 py-4">Gedung / Lokasi</th>
                        <th class="px-8 py-4 text-center">Kapasitas</th>
                        <th class="px-8 py-4 text-center">Terisi</th>
                        <th class="px-8 py-4 text-center">Status</th>
                        <th class="px-8 py-4">Fasilitas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($rooms as $room)
                    <tr class="hover:bg-brand-50/30 transition group">
                        <td class="px-8 py-4">
                            <span class="text-sm font-bold text-brand-600">{{ $room->no_kamar }}</span>
                        </td>
                        <td class="px-8 py-4">
                            <span class="text-sm font-medium text-slate-600">{{ $room->gedung ?? '-' }}</span>
                        </td>
                        <td class="px-8 py-4 text-center">
                            <span class="font-bold text-slate-700">{{ $room->kapasitas }}</span>
                        </td>
                        <td class="px-8 py-4 text-center">
                            <span class="font-bold {{ $room->activeOccupants->count() >= $room->kapasitas ? 'text-red-500' : 'text-slate-700' }}">
                                {{ $room->activeOccupants->count() }}
                            </span>
                        </td>
                        <td class="px-8 py-4 text-center">
                            {!! $room->status_badge !!}
                        </td>
                        <td class="px-8 py-4 text-xs text-slate-500 max-w-xs truncate">
                            {{ Str::limit($room->fasilitas, 40) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Occupants Table -->
    <div class="bg-white border border-slate-200 rounded-[2rem] shadow-sm overflow-hidden">
         <div class="px-8 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
            <h3 class="text-lg font-black text-slate-800">Daftar Penghuni Aktif</h3>
            <span class="px-3 py-1 bg-brand-100 text-brand-700 rounded-full text-xs font-bold">{{ $occupants->count() }} Orang</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-8 py-4">Nama Lengkap</th>
                        <th class="px-8 py-4">NIK</th>
                        <th class="px-8 py-4">Kamar</th>
                        <th class="px-8 py-4">Jabatan</th>
                        <th class="px-8 py-4">Departemen</th>
                        <th class="px-8 py-4 text-center">Tanggal Masuk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($occupants as $occ)
                    <tr class="hover:bg-brand-50/30 transition group">
                        <td class="px-8 py-4">
                            <span class="text-sm font-bold text-slate-700 group-hover:text-brand-600 transition">{{ $occ->karyawan_nama }}</span>
                        </td>
                        <td class="px-8 py-4">
                            <span class="font-mono text-xs font-bold text-slate-500">{{ $occ->nik ?? '-' }}</span>
                        </td>
                        <td class="px-8 py-4">
                            <span class="px-2 py-1 bg-blue-50 text-blue-600 rounded text-xs font-bold">{{ $occ->room->no_kamar ?? '-' }}</span>
                        </td>
                        <td class="px-8 py-4 text-xs font-medium text-slate-600">{{ $occ->jabatan ?? '-' }}</td>
                        <td class="px-8 py-4 text-xs font-medium text-slate-600">{{ $occ->departemen ?? '-' }}</td>
                        <td class="px-8 py-4 text-center font-bold text-slate-700">{{ optional($occ->check_in_date)->format('d/m/Y') ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
