@extends('layouts.app')

@section('title', 'Manajemen Kamar Mess')

@section('content')
<div class="space-y-8">
    <!-- Header & Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Manajemen Kamar</h1>
            <p class="text-slate-500 font-medium">Monitoring status dan ketersediaan kamar mess</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('mess.create') }}" 
               class="px-6 py-3 bg-brand-600 text-white rounded-2xl font-bold text-sm hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">
                <i class="fas fa-plus mr-2"></i>Tambah Kamar
            </a>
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

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm hover:border-brand-300 transition group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                    <i class="fas fa-door-open text-xl"></i>
                </div>
                <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Total Kamar</span>
            </div>
            <h3 class="text-3xl font-black text-slate-800">{{ $totalRooms }}</h3>
            <p class="text-xs text-slate-500 font-bold mt-2">Unit tersedia</p>
        </div>
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm hover:border-brand-300 transition group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-pink-50 text-pink-600 rounded-2xl flex items-center justify-center group-hover:bg-pink-600 group-hover:text-white transition-colors">
                    <i class="fas fa-bed text-xl"></i>
                </div>
                <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Terisi</span>
            </div>
            <h3 class="text-3xl font-black text-slate-800">{{ $occupiedRooms }}</h3>
            <p class="text-xs text-slate-500 font-bold mt-2">Kamar memiliki penghuni</p>
        </div>
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm hover:border-brand-300 transition group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition-colors">
                    <i class="fas fa-chart-pie text-xl"></i>
                </div>
                <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Okupansi</span>
            </div>
            <h3 class="text-3xl font-black text-slate-800">{{ $occupancyRate }}%</h3>
            <p class="text-xs text-slate-500 font-bold mt-2">Persentase hunian</p>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-white border border-slate-200 rounded-[2rem] p-6 shadow-sm">
        <form action="{{ route('mess.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4">
             <div class="md:col-span-5 relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor kamar..."
                    class="w-full pl-11 pr-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 placeholder:text-slate-400 transition">
            </div>
            
            <div class="md:col-span-3">
                <select name="status" class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="kosong" {{ request('status') == 'kosong' ? 'selected' : '' }}>Kosong (Hijau)</option>
                    <option value="terisi" {{ request('status') == 'terisi' ? 'selected' : '' }}>Terisi (Merah)</option>
                </select>
            </div>

            <div class="md:col-span-2">
                 <select name="gedung" class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 cursor-pointer">
                    <option value="">Semua Gedung</option>
                    @foreach($gedungs as $g)
                    <option value="{{ $g }}" {{ request('gedung') == $g ? 'selected' : '' }}>{{ $g }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <button type="submit" class="w-full h-full bg-slate-800 text-white rounded-xl font-bold text-sm tracking-wide hover:bg-slate-900 transition">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Grid View -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($rooms as $room)
        <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm hover:shadow-xl hover:border-brand-200 transition-all group relative overflow-hidden flex flex-col h-full">
            <!-- Status Strip -->
            <div class="absolute top-0 left-0 w-full h-1.5 {{ $room->status == 'terisi' ? 'bg-red-500' : 'bg-green-500' }}"></div>
            
            <div class="flex justify-between items-start mb-4 mt-2">
                <div>
                     <h3 class="text-2xl font-black text-slate-800">{{ $room->no_kamar }}</h3>
                     <p class="text-xs font-bold text-slate-400 uppercase mt-1">{{ $room->gedung ?? 'Gedung ?' }} - Lt. {{ $room->lantai ?? '-' }}</p>
                </div>
                <div class="w-10 h-10 rounded-2xl flex items-center justify-center {{ $room->status == 'terisi' ? 'bg-red-50 text-red-500' : 'bg-green-50 text-green-500' }} shadow-inner">
                    <i class="fas {{ $room->status == 'terisi' ? 'fa-door-closed' : 'fa-door-open' }}"></i>
                </div>
            </div>

            <!-- Capacity Info -->
             <div class="flex items-center gap-3 mb-6 bg-slate-50 p-3 rounded-2xl border border-slate-100">
                <div class="flex-1">
                    <div class="flex justify-between text-[10px] font-black uppercase text-slate-400 mb-1">
                        <span>Okupansi</span>
                        <span>{{ $room->activeOccupants->count() }} / {{ $room->kapasitas }}</span>
                    </div>
                     <div class="bg-slate-200 h-2 rounded-full overflow-hidden w-full">
                         <div class="{{ $room->status == 'terisi' ? 'bg-red-500' : 'bg-green-500' }} h-full rounded-full transition-all duration-500" 
                              style="width: {{ min(($room->activeOccupants->count() / $room->kapasitas) * 100, 100) }}%"></div>
                     </div>
                </div>
            </div>

            <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between">
                <span class="px-2 py-1 rounded-lg bg-slate-100 text-slate-500 text-[10px] font-black uppercase">{{ $room->kategori->nama ?? 'Standar' }}</span>
                
                <div class="flex gap-1 opacity-60 group-hover:opacity-100 transition">
                    <a href="{{ route('mess.edit', $room) }}" class="w-8 h-8 flex items-center justify-center rounded-xl hover:bg-brand-50 hover:text-brand-600 text-slate-400 transition">
                        <i class="fas fa-pen text-xs"></i>
                    </a>
                    <form action="{{ route('mess.destroy', $room) }}" method="POST" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-xl hover:bg-red-50 hover:text-red-600 text-slate-400 transition">
                            <i class="fas fa-trash text-xs"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full py-12 text-center">
            <div class="w-20 h-20 bg-slate-50 rounded-3xl mx-auto flex items-center justify-center mb-4">
                <i class="fas fa-search text-3xl text-slate-300"></i>
            </div>
            <p class="font-bold text-slate-500">Tidak ada kamar ditemukan.</p>
        </div>
        @endforelse
    </div>
    
    <div class="py-6">
        {{ $rooms->links() }}
    </div>
</div>

<script>
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Hapus Kamar?',
            text: 'Data yang dihapus tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'bg-red-600 rounded-xl px-4 py-2',
                cancelButton: 'bg-slate-400 rounded-xl px-4 py-2'
            }
        }).then((result) => { if (result.isConfirmed) this.submit(); });
    });
});
</script>
@endsection
