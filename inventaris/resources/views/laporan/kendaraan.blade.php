@extends('layouts.app')

@section('title', 'Laporan Inventaris Kendaraan')

@section('content')
<div class="space-y-8">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Laporan Kendaraan</h1>
            <p class="text-slate-500 font-medium">
                Daftar lengkap inventaris kendaraan dan status kondisi
            </p>
        </div>
        <div>
            <a href="{{ route('laporan.kendaraan.pdf', request()->all()) }}"
               class="px-6 py-3 bg-red-600 text-white rounded-2xl font-bold text-sm hover:bg-red-700 transition flex items-center gap-2">
                <i class="fas fa-file-pdf"></i>
                Export PDF
            </a>
        </div>
    </div>

    <!-- Summary -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-3xl border">
            <p class="text-xs font-bold text-slate-400">TOTAL UNIT</p>
            <h3 class="text-3xl font-black">{{ $data->count() }}</h3>
        </div>

        <div class="bg-white p-6 rounded-3xl border">
            <p class="text-xs font-bold text-slate-400">KONDISI BAIK</p>
            <h3 class="text-3xl font-black text-emerald-600">
                {{ $data->filter(fn($v) => $v->condition?->name === 'Baik')->count() }}
            </h3>
        </div>

        <div class="bg-white p-6 rounded-3xl border">
            <p class="text-xs font-bold text-slate-400">RUSAK</p>
            <h3 class="text-3xl font-black text-red-600">
                {{ $data->filter(fn($v) =>
                    in_array($v->condition?->name, ['Rusak Ringan', 'Rusak Berat'])
                )->count() }}
            </h3>
        </div>

        <div class="bg-white p-6 rounded-3xl border">
            <p class="text-xs font-bold text-slate-400">TOTAL NILAI ASET</p>
            <h3 class="text-xl font-black">
                Rp {{ number_format($totalNilai, 0, ',', '.') }}
            </h3>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-white p-6 rounded-3xl border">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div class="md:col-span-4">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari No Polisi / Merk / Model"
                       class="w-full px-4 py-3 rounded-xl bg-slate-50">
            </div>

            <div class="md:col-span-2">
                <input type="date" name="from" value="{{ request('from') }}"
                       class="w-full px-4 py-3 rounded-xl bg-slate-50">
            </div>

            <div class="md:col-span-2">
                <input type="date" name="to" value="{{ request('to') }}"
                       class="w-full px-4 py-3 rounded-xl bg-slate-50">
            </div>

            <div class="md:col-span-2">
                <select name="kondisi" class="w-full px-4 py-3 rounded-xl bg-slate-50">
                    <option value="">Semua Kondisi</option>
                    @foreach($conditions as $cond)
                        <option value="{{ $cond->id }}"
                            {{ request('kondisi') == $cond->id ? 'selected' : '' }}>
                            {{ $cond->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button class="flex-1 bg-blue-600 text-white rounded-xl font-bold">
                    Filter
                </button>
                <a href="{{ route('laporan.kendaraan') }}"
                   class="px-4 py-3 bg-slate-200 rounded-xl">
                    <i class="fas fa-refresh"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl border overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-100 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">No Polisi</th>
                    <th class="px-6 py-4">Merk / Model</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4 text-center">Tahun</th>
                    <th class="px-6 py-4 text-center">Kondisi</th>
                    <th class="px-6 py-4 text-right">Nilai Aset</th>
                    <th class="px-6 py-4">Departemen</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @foreach($data as $i => $v)
                <tr>
                    <td class="px-6 py-4">{{ $i + 1 }}</td>

                    <td class="px-6 py-4 font-mono font-bold">
                        {{ $v->police_number }}
                    </td>

                    <td class="px-6 py-4 font-semibold">
                        {{ $v->brand }} {{ $v->model }}
                    </td>

                    <td class="px-6 py-4">
                        {{ $v->category->nama ?? 'Tanpa Kategori' }}
                    </td>

                    <td class="px-6 py-4 text-center">
                        {{ $v->year ?? '-' }}
                    </td>

                    <td class="px-6 py-4 text-center">
                        {{ $v->condition->name ?? '-' }}
                    </td>

                    <td class="px-6 py-4 text-right font-mono">
                        Rp {{ number_format($v->nilai_aset, 0, ',', '.') }}
                    </td>

                    <td class="px-6 py-4">
                        {{ $v->department->name ?? '-' }}
                    </td>
                </tr>
                @endforeach
            </tbody>

            <tfoot class="bg-slate-100">
                <tr>
                    <td colspan="6" class="px-6 py-4 text-right font-bold">
                        Total Nilai Aset
                    </td>
                    <td class="px-6 py-4 text-right font-black">
                        Rp {{ number_format($totalNilai, 0, ',', '.') }}
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>

</div>
@endsection
