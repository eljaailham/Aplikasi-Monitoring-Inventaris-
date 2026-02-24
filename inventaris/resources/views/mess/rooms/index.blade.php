@extends('layouts.app')

@section('title', 'Daftar Kamar Mess')

@section('content')
<div class="space-y-8">

    {{-- ================= HEADER ================= --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Manajemen Mess</h1>
            <p class="text-slate-500 font-medium">
                Pengelolaan kamar dan penghuni mess perusahaan
            </p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('mess.create') }}"
               class="px-6 py-3 bg-brand-600 text-white rounded-2xl font-bold text-sm hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">
                <i class="fas fa-plus mr-2"></i>
                Tambah Kamar
            </a>
        </div>
    </div>


    {{-- ================= ALERT SUCCESS ================= --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-100 text-green-600 p-4 rounded-2xl flex items-center gap-3">
            <i class="fas fa-check-circle text-xl"></i>
            <span class="font-bold">{{ session('success') }}</span>
        </div>
    @endif


    {{-- ================= STATS ================= --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- Total --}}
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm">
            <h3 class="text-3xl font-black">{{ $totalRooms }}</h3>
            <p class="text-xs text-slate-500 font-bold">Total Kamar</p>
        </div>

        {{-- Terisi --}}
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm">
            <h3 class="text-3xl font-black">{{ $occupiedRooms }}</h3>
            <p class="text-xs text-slate-500 font-bold">Kamar Terisi</p>
        </div>

        {{-- Okupansi --}}
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm">
            <h3 class="text-3xl font-black">{{ $occupancyRate }}%</h3>
            <p class="text-xs text-slate-500 font-bold">Tingkat Okupansi</p>
        </div>

    </div>


    {{-- ================= FILTER ================= --}}
    <div class="bg-white border border-slate-200 rounded-[2rem] p-6 shadow-sm">

        <form action="{{ route('mess.index') }}" method="GET"
              class="grid grid-cols-1 md:grid-cols-12 gap-4">

            {{-- Search --}}
            <div class="md:col-span-4">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nomor kamar..."
                       class="w-full px-4 py-3 bg-slate-50 rounded-xl">
            </div>

            {{-- Status --}}
            <div class="md:col-span-3">
                <select name="status" class="w-full px-4 py-3 bg-slate-50 rounded-xl">
                    <option value="">Semua Status</option>
                    <option value="kosong">Kosong</option>
                    <option value="terisi">Terisi</option>
                </select>
            </div>

            {{-- Gedung --}}
            <div class="md:col-span-3">
                <select name="gedung" class="w-full px-4 py-3 bg-slate-50 rounded-xl">
                    <option value="">Semua Gedung</option>
                    @foreach($gedungs as $g)
                        <option value="{{ $g }}">{{ $g }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <button class="w-full bg-brand-900 text-white rounded-xl py-3">
                    Filter
                </button>
            </div>
        </form>
    </div>


    {{-- ================= TABLE ================= --}}
    <div class="bg-white border border-slate-200 rounded-[2rem] shadow-sm overflow-hidden">

        <table class="w-full text-left">

            <thead class="bg-slate-50 text-xs uppercase text-slate-400">
                <tr>
                    <th class="px-6 py-4">No Kamar</th>
                    <th class="px-6 py-4">Lokasi</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4 text-center">Penghuni</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($rooms as $room)
                <tr class="border-t">

                    <td class="px-6 py-4 font-bold">
                        {{ $room->no_kamar }}
                    </td>

                    <td class="px-6 py-4">
                        {{ $room->gedung }} - Lantai {{ $room->lantai }}
                    </td>

                    <td class="px-6 py-4">
                        {{ $room->kategori->nama ?? '-' }}
                    </td>

                    {{-- Penghuni --}}
                    <td class="px-6 py-4 text-center">
                        {{ $room->activeOccupants->count() }} / {{ $room->kapasitas }}
                    </td>

                    <td class="px-6 py-4 text-center">
                        {{ ucfirst($room->status) }}
                    </td>

                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('mess.edit', $room) }}"
                           class="text-blue-600">Edit</a>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-10 text-slate-400">
                        Belum ada data kamar.
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>

        <div class="p-4">
            {{ $rooms->links() }}
        </div>
    </div>

</div>
@endsection
