@extends('layouts.app')

@section('title', 'Stok ATK')

@section('content')
<div class="space-y-8">
    <!-- Header & Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Stok & Logistik ATK</h1>
            <p class="text-slate-500 font-medium">Monitoring ketersediaan alat tulis kantor</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('atk.create') }}" 
               class="px-6 py-3 bg-brand-600 text-white rounded-2xl font-bold text-sm hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">
                <i class="fas fa-plus mr-2"></i>Tambah Item Baru
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-100 text-green-600 p-4 rounded-2xl flex items-center gap-3">
        <i class="fas fa-check-circle text-xl"></i>
        <span class="font-bold">{{ session('success') }}</span>
    </div>
    @endif

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Card 1 -->
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm hover:border-brand-300 transition group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center group-hover:bg-brand-600 group-hover:text-white transition-colors">
                    <i class="fas fa-box-open text-xl"></i>
                </div>
                <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Total Item</span>
            </div>
            <h3 class="text-3xl font-black text-slate-800">{{ $totalItems }}</h3>
            <p class="text-xs text-slate-500 font-bold mt-2">Variasi produk terdaftar</p>
        </div>

        <!-- Card 2 -->
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm hover:border-brand-300 transition group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center group-hover:bg-red-600 group-hover:text-white transition-colors">
                    <i class="fas fa-triangle-exclamation text-xl"></i>
                </div>
                <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Stok Menipis</span>
            </div>
            <h3 class="text-3xl font-black text-slate-800">{{ $lowStockCount }}</h3>
            <p class="text-xs text-slate-500 font-bold mt-2">Perlu restock segera</p>
        </div>

        <!-- Card 3 -->
        <div class="bg-white border border-slate-200 p-6 rounded-3xl shadow-sm hover:border-brand-300 transition group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                    <i class="fas fa-coins text-xl"></i>
                </div>
                <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">Estimasi Aset</span>
            </div>
            <h3 class="text-3xl font-black text-slate-800">Rp {{ number_format($totalValue, 0, ',', '.') }}</h3>
            <p class="text-xs text-slate-500 font-bold mt-2">Total valuasi stok saat ini</p>
        </div>
    </div>

    <!-- Filter & Toolbar -->
    <div class="bg-white border border-slate-200 rounded-[2rem] p-6 shadow-sm">
        <form action="{{ route('atk.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div class="md:col-span-5 relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama barang..."
                    class="w-full pl-11 pr-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 placeholder:text-slate-400 transition">
            </div>
            
            <div class="md:col-span-3">
                <select name="kategori" class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 cursor-pointer">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('kategori') == $cat->id ? 'selected' : '' }}>{{ $cat->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="status" class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 cursor-pointer">
                    <option value="">Status Stok</option>
                    <option value="low" {{ request('status') == 'low' ? 'selected' : '' }}>Stok Rendah</option>
                    <option value="ok" {{ request('status') == 'ok' ? 'selected' : '' }}>Stok Aman</option>
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 bg-brand-900 text-white rounded-xl font-bold text-sm tracking-wide hover:bg-brand-950 transition">
                    Filter
                </button>
                <a href="{{ route('atk.index') }}" class="px-4 py-3 bg-slate-100 text-slate-500 rounded-xl hover:bg-slate-200 transition">
                    <i class="fas fa-refresh"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white border border-slate-200 rounded-[2rem] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-8 py-5">Kode Barang</th>
                        <th class="px-8 py-5">Nama Item</th>
                        <th class="px-8 py-5">Kategori</th>
                        <th class="px-8 py-5 text-center">Stok Fisik</th>
                        <th class="px-8 py-5 text-center">Limit Min.</th>
                        <th class="px-8 py-5 text-center">Status</th>
                        <th class="px-8 py-5 text-right">Harga Satuan</th>
                        <th class="px-8 py-5 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                    <tr class="hover:bg-brand-50/30 transition group {{ $item->isLowStock() ? 'bg-red-50/30' : '' }}">
                        <td class="px-8 py-5">
                            <span class="font-mono text-xs font-bold text-slate-500">{{ $item->kode_barang ?? '-' }}</span>
                        </td>
                        <td class="px-8 py-5">
                            <p class="text-sm font-bold text-slate-700 group-hover:text-brand-600 transition">{{ $item->nama }}</p>
                        </td>
                        <td class="px-8 py-5">
                            <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-black uppercase tracking-wide">
                                {{ $item->kategori->nama ?? 'Umum' }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-center">
                             <div class="inline-flex items-center gap-1 font-bold text-slate-700">
                                <span>{{ $item->stok }}</span>
                                <span class="text-[10px] text-slate-400 uppercase ml-1">{{ $item->satuan }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-5 text-center">
                            <span class="text-xs font-semibold text-slate-400">{{ $item->min_stok }}</span>
                        </td>
                        <td class="px-8 py-5 text-center">
                            @if($item->isLowStock())
                                <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-[10px] font-black uppercase tracking-wide">
                                    Restock!
                                </span>
                            @else
                                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-[10px] font-black uppercase tracking-wide">
                                    Aman
                                </span>
                            @endif
                        </td>
                        <td class="px-8 py-5 text-right font-mono text-xs font-bold text-slate-600">
                            Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                        </td>
                        <td class="px-8 py-5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('atk.edit', $item) }}" 
                                   class="w-8 h-8 rounded-lg flex items-center justify-center bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition shadow-sm">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                <form action="{{ route('atk.destroy', $item) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="w-8 h-8 rounded-lg flex items-center justify-center bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition shadow-sm">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-8 py-16 text-center text-slate-400">
                            <div class="w-20 h-20 bg-slate-50 rounded-3xl mx-auto flex items-center justify-center mb-4">
                                <i class="fas fa-box-open text-3xl text-slate-300"></i>
                            </div>
                            <p class="font-bold text-slate-500">Belum ada data ATK ditemukan.</p>
                            <p class="text-xs mt-1">Silakan tambahkan item baru untuk memulai.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())
        <div class="px-8 py-6 border-t border-slate-100 bg-slate-50/50">
            {{ $items->links() }}
        </div>
        @endif
    </div>
</div>

<script>
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Hapus Item?',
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
