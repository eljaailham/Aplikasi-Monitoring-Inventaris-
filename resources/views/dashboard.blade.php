@extends('layouts.app')

@section('title', 'Dashboard')

@php
    use App\Models\Vehicle;
    use App\Models\MessRoom;
    use App\Models\MessOccupant;
    use App\Models\AtkItem;
    
    // Stats
    $totalKendaraan = Vehicle::count();
    $kendaraanBaik = Vehicle::whereHas('condition', function($q) {
        $q->where('name', 'Baik');
    })->count();
    $kendaraanRate = $totalKendaraan > 0 ? round(($kendaraanBaik / $totalKendaraan) * 100) : 0;
    
    $totalMess = MessRoom::count();
    $messTerisi = MessRoom::where('status', 'terisi')->count();
    $occupancyRate = $totalMess > 0 ? round(($messTerisi / $totalMess) * 100) : 0;
    
    $totalAtk = AtkItem::count();
    $lowStockAtk = AtkItem::whereColumn('stok', '<=', 'min_stok')->count();
    
    // Calculate Total Asset Value (Approximation)
    $nilaiKendaraan = Vehicle::sum('nilai_aset'); // Ensure this column exists or remove if not
    $nilaiAtk = AtkItem::selectRaw('SUM(stok * harga_satuan) as total')->value('total') ?? 0;
    $totalNilai = $nilaiKendaraan + $nilaiAtk;
    
    // Format large numbers
    function formatMoney($amount) {
        if ($amount >= 1000000000) {
            return 'Rp ' . number_format($amount / 1000000000, 2, ',', '.') . ' M';
        } elseif ($amount >= 1000000) {
            return 'Rp ' . number_format($amount / 1000000, 2, ',', '.') . ' jt';
        }
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    $recentKendaraan = Vehicle::with('condition')->latest()->take(5)->get();
@endphp

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
    <div class="lg:col-span-3 bg-white border border-slate-200 p-8 rounded-[2rem] flex flex-col md:flex-row items-center gap-8 shadow-sm">
        <div class="w-24 h-24 rounded-3xl flex items-center justify-center shrink-0 overflow-hidden shadow-lg border-4 border-slate-50">
             @if(Auth::user()->profile_photo_path)
                <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" class="w-full h-full object-cover">
            @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=2e45ff&color=fff&size=200" class="w-full h-full object-cover">
            @endif
        </div>
        <div class="text-center md:text-left">
            <h3 class="text-2xl font-extrabold text-slate-800 mb-1">Selamat Datang, {{ Auth::user()->name }}!</h3>
            <p class="text-slate-500 leading-relaxed max-w-lg">Pantau seluruh aset kendaraan, inventaris mess, dan stok ATK secara real-time melalui dashboard ini.</p>
        </div>
        <div class="ml-auto flex gap-3 w-full md:w-auto">
            <div class="relative group">
                <button class="flex-1 md:flex-none px-6 py-3 bg-brand-600 text-white rounded-2xl font-bold text-sm hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">
                    <i class="fas fa-plus mr-2"></i> Tambah Data
                </button>
                <!-- Quick Action Dropdown -->
                <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-slate-100 hidden group-hover:block z-10 p-2">
                    <a href="{{ route('kendaraan.create') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-600 rounded-lg font-bold">
                        <i class="fas fa-truck mr-2"></i> Kendaraan
                    </a>
                    <a href="{{ route('mess.create') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-600 rounded-lg font-bold">
                        <i class="fas fa-home mr-2"></i> Mess
                    </a>
                    <a href="{{ route('atk.create') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-brand-50 hover:text-brand-600 rounded-lg font-bold">
                        <i class="fas fa-box mr-2"></i> Stok ATK
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-brand-600 p-8 rounded-[2rem] text-white shadow-xl shadow-brand-200 flex flex-col justify-center">
        <p class="text-xs font-bold uppercase tracking-widest text-brand-200">Total Nilai Aset</p>
        <h4 class="text-2xl font-black mt-2 leading-tight">{{ formatMoney($totalNilai) }}</h4>
        <div class="mt-4 flex items-center gap-2 text-xs font-semibold text-brand-100 bg-brand-700/50 p-2 rounded-lg w-fit">
            <i class="fas fa-arrow-up text-green-400"></i> Estimasi Terkini
        </div>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
    <!-- Kendaraan Stats -->
    <a href="{{ route('kendaraan.index') }}" class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm hover:border-brand-300 transition group block">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center group-hover:bg-brand-600 group-hover:text-white transition-colors">
                <i class="fas fa-truck-moving text-xl"></i>
            </div>
            <span class="text-[10px] font-black uppercase text-slate-400">Unit Kendaraan</span>
        </div>
        <h5 class="text-3xl font-black text-slate-800">{{ $totalKendaraan }}</h5>
        <div class="mt-4 flex items-center gap-3">
            <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                <div class="w-[{{ $kendaraanRate }}%] h-full bg-blue-500 rounded-full" style="width: {{ $kendaraanRate }}%"></div>
            </div>
            <span class="text-[10px] font-bold text-slate-500">{{ $kendaraanRate }}% Baik</span>
        </div>
    </a>

    <!-- Mess Stats -->
    <a href="{{ route('mess.index') }}" class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm hover:border-brand-300 transition group block">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center group-hover:bg-brand-600 group-hover:text-white transition-colors">
                <i class="fas fa-bed text-xl"></i>
            </div>
            <span class="text-[10px] font-black uppercase text-slate-400">Kamar Mess</span>
        </div>
        <h5 class="text-3xl font-black text-slate-800">{{ $totalMess }}</h5>
        <div class="mt-4 flex items-center gap-3">
            <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                <div class="w-[{{ $occupancyRate }}%] h-full bg-emerald-500 rounded-full" style="width: {{ $occupancyRate }}%"></div>
            </div>
            <span class="text-[10px] font-bold text-slate-500">{{ $occupancyRate }}% Terisi</span>
        </div>
    </a>

    <!-- ATK Stats -->
    <a href="{{ route('atk.index') }}" class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm hover:border-brand-300 transition group block">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center group-hover:bg-brand-600 group-hover:text-white transition-colors">
                <i class="fas fa-boxes-stacked text-xl"></i>
            </div>
            <span class="text-[10px] font-black uppercase text-slate-400">Varian ATK</span>
        </div>
        <h5 class="text-3xl font-black text-slate-800">{{ $totalAtk }}</h5>
        <div class="mt-4 flex items-center gap-3">
            <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                <div class="w-[20%] h-full {{ $lowStockAtk > 0 ? 'bg-red-500' : 'bg-green-500' }} rounded-full" style="width: 100%"></div>
            </div>
            <span class="text-[10px] font-bold {{ $lowStockAtk > 0 ? 'text-red-500' : 'text-green-500' }}">
                @if($lowStockAtk > 0)
                    {{ $lowStockAtk }} Low Stock
                @else
                    Stok Aman
                @endif
            </span>
        </div>
    </a>
</div>

<div class="bg-white border border-slate-200 rounded-[2rem] shadow-sm overflow-hidden">
    <div class="p-8 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
        <div>
            <h4 class="text-lg font-bold text-slate-800">Unit Kendaraan Terbaru</h4>
            <p class="text-xs text-slate-400 font-medium">Data kendaraan yang baru ditambahkan</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('kendaraan.index') }}" class="w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-500 hover:text-brand-600 hover:border-brand-200 flex items-center justify-center transition">
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100">
                <tr>
                    <th class="px-8 py-5">Waktu Input</th>
                    <th class="px-8 py-5">Kategori</th>
                    <th class="px-8 py-5">Detail Unit</th>
                    <th class="px-8 py-5">Kondisi</th>
                    <th class="px-8 py-5 text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentKendaraan as $item)
                <tr class="hover:bg-brand-50/30 transition group">
                    <td class="px-8 py-5 text-xs font-bold text-slate-500 uppercase">{{ $item->created_at->format('d M, H:i') }}</td>
                    <td class="px-8 py-5">
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-[10px] font-black uppercase">Kendaraan</span>
                    </td>
                    <td class="px-8 py-5">
                        <p class="text-sm font-bold text-slate-700">{{ $item->brand }} {{ $item->model }}</p>
                        <p class="text-[10px] text-slate-400 font-medium tracking-tight">Plat: {{ $item->police_number }}</p>
                    </td>
                    <td class="px-8 py-5">
                         <span class="text-xs font-bold uppercase
                            {{ optional($item->condition)->name == 'Baik' ? 'text-green-600' : 'text-red-600' }}">
                            {{ optional($item->condition)->name ?? '-' }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-right">
                        <span class="text-[10px] font-black px-2 py-1 bg-green-100 text-green-700 rounded-full uppercase">Active</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-10 text-center text-slate-400 font-bold">Belum ada data kendaraan terbaru.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
