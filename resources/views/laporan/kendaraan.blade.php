@extends('layouts.app')

@section('title', 'Laporan Inventaris Kendaraan')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Laporan Kendaraan</h1>
            <p class="text-slate-500 font-medium">Daftar lengkap inventaris kendaraan dan status kondisi</p>
        </div>
        <div>
            <a href="{{ route('laporan.kendaraan.pdf', request()->all()) }}" 
                class="px-6 py-3 bg-red-600 text-white rounded-2xl font-bold text-sm hover:bg-red-700 transition shadow-lg shadow-red-600/20 flex items-center gap-2">
                <i class="fas fa-file-pdf"></i>
                <span>Export PDF</span>
            </a>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Total Unit</p>
            <h3 class="text-3xl font-black text-slate-800">{{ $data->count() }}</h3>
        </div>
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kondisi Baik</p>
            <h3 class="text-3xl font-black text-emerald-600">
                {{ $data->filter(fn($v) => $v->condition?->name == 'Baik')->count() }}
            </h3>
        </div>
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Rusak (Ringan/Berat)</p>
            <h3 class="text-3xl font-black text-red-600">
                {{ $data->filter(fn($v) => in_array($v->condition?->name, ['Rusak Ringan', 'Rusak Berat']))->count() }}
            </h3>
        </div>
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Total Nilai Aset</p>
            <h3 class="text-2xl font-black text-slate-800 truncate" title="Rp {{ number_format($totalNilai, 0, ',', '.') }}">
                Rp {{ number_format($totalNilai, 0, ',', '.') }}
            </h3>
        </div>
    </div>

    <!-- Filter Toolbar -->
    <div class="bg-white border border-slate-200 rounded-[2rem] p-6 shadow-sm">
        <form action="" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div class="md:col-span-12 lg:col-span-4 relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="No. Polisi, Merk, Model, Lambung..." 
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
                 <select name="kondisi" class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 cursor-pointer">
                    <option value="">Semua Kondisi</option>
                    @foreach($conditions as $cond)
                    <option value="{{ $cond->id }}" {{ request('kondisi') == $cond->id ? 'selected' : '' }}>{{ $cond->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-6 lg:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 bg-brand-900 text-white rounded-xl font-bold text-sm tracking-wide hover:bg-brand-950 transition">
                    Filter
                </button>
                <a href="{{ route('laporan.kendaraan') }}" class="px-4 py-3 bg-slate-100 text-slate-500 rounded-xl hover:bg-slate-200 transition">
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
                        <th class="px-8 py-5">No.</th>
                        <th class="px-8 py-5">Identitas Unit</th>
                        <th class="px-8 py-5">Detail</th>
                        <th class="px-8 py-5 text-center">Tahun</th>
                        <th class="px-8 py-5 text-center">Kondisi</th>
                        <th class="px-8 py-5 text-right">Nilai Aset</th>
                        <th class="px-8 py-5">Departemen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($data as $i => $v)
                    <tr class="hover:bg-brand-50/30 transition group">
                        <td class="px-8 py-5 text-center font-bold text-slate-400 text-xs">{{ $i + 1 }}</td>
                        <td class="px-8 py-5">
                            <span class="px-3 py-1 bg-slate-800 text-white rounded-lg font-mono text-xs font-bold border-2 border-slate-700 shadow-sm">
                                {{ $v->police_number }}
                            </span>
                             @if($v->hull_number)
                            <div class="text-[10px] font-bold text-slate-500 mt-1">LBG: {{ $v->hull_number }}</div>
                            @endif
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-sm font-bold text-slate-700">{{ $v->brand }} {{ $v->model }}</span>
                            <div class="text-[10px] text-slate-400 uppercase tracking-wide">{{ $v->category->nama ?? '-' }}</div>
                        </td>
                        <td class="px-8 py-5 text-center text-xs font-bold text-slate-500">{{ $v->year ?? '-' }}</td>
                        <td class="px-8 py-5 text-center">
                            @if($v->condition)
                                <span class="px-2 py-1 rounded text-[10px] font-black uppercase bg-slate-100 text-slate-600">
                                    {{ $v->condition->name }}
                                </span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-8 py-5 text-right font-mono text-xs font-bold text-slate-700">
                            Rp {{ number_format($v->nilai_aset, 0, ',', '.') }}
                        </td>   
                        <td class="px-8 py-5 text-xs text-slate-500 font-medium">
                            {{ $v->department->name ?? '-' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 border-t border-slate-200">
                    <tr>
                        <td colspan="5" class="px-8 py-4 text-right text-xs font-black uppercase tracking-widest text-slate-500">Total Nilai Aset:</td>
                        <td class="px-8 py-4 text-right font-mono text-sm font-black text-brand-700">
                            Rp {{ number_format($totalNilai, 0, ',', '.') }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
