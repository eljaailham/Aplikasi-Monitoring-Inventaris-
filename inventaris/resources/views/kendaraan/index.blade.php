@extends('layouts.app')

@section('title', 'Aset Kendaraan')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Aset Kendaraan</h1>
            <p class="text-slate-500 font-medium mt-1">Manajemen unit kendaraan operasional perusahaan</p>
        </div>
        <a href="{{ route('kendaraan.create') }}" class="inline-flex items-center px-6 py-3 bg-brand-600 text-white rounded-2xl font-bold text-sm shadow-lg shadow-brand-600/20 hover:bg-brand-700 transition hover:-translate-y-1">
            <i class="fas fa-plus mr-2"></i>Tambah Data
        </a>
    </div>

    <!-- Filter -->
    <div class="bg-white border border-slate-200 rounded-[1.5rem] p-6 shadow-sm">
        <form action="{{ route('kendaraan.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-[240px]">
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Pencarian</label>
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Polisi, Merk, Model..."
                        class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all">
                </div>
            </div>
            
            <div class="w-full md:w-48">
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kondisi</label>
                <select name="kondisi" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 appearance-none bg-no-repeat bg-[right_1rem_center]">
                    <option value="">Semua Kondisi</option>
                    <option value="baik" {{ request('kondisi') == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak_ringan" {{ request('kondisi') == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="rusak_berat" {{ request('kondisi') == 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                </select>
            </div>

            <div class="w-full md:w-48">
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kategori</label>
                <select name="kategori" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 appearance-none">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('kategori') == $cat->id ? 'selected' : '' }}>{{ $cat->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="px-6 py-3 bg-slate-800 text-white rounded-xl font-bold text-sm hover:bg-slate-900 transition shadow-lg shadow-slate-800/20">
                    Filter
                </button>
                <a href="{{ route('kendaraan.index') }}" class="px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-50 transition">
                    Reset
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
                        <th class="px-8 py-5">Unit Kendaraan</th>
                        <th class="px-8 py-5">Kategori</th>
                        <th class="px-8 py-5 text-center">Tahun</th>
                        <th class="px-8 py-5 text-center">Kondisi</th>
                        <th class="px-8 py-5">Penanggung Jawab</th>
                        <th class="px-8 py-5 text-center">Next Service</th>
                        <th class="px-8 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($vehicles as $v)
                    <tr class="hover:bg-brand-50/30 transition group">
                        <td class="px-8 py-5">
                            <p class="text-sm font-bold text-slate-700">{{ $v->merk }} {{ $v->model }}</p>
                            <span class="inline-block mt-1 px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[10px] font-black uppercase tracking-tight">{{ $v->no_polisi }}</span>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-xs font-bold text-slate-500">{{ $v->category->nama ?? 'Tanpa Kategori' }}</span>
                        </td>
                        <td class="px-8 py-5 text-center text-sm font-bold text-slate-600">{{ $v->tahun ?? '-' }}</td>
                        <td class="px-8 py-5 text-center">
                            @php
                                $badgeClass = match($v->kondisi) {
                                    'baik' => 'bg-green-100 text-green-700',
                                    'rusak_ringan' => 'bg-amber-100 text-amber-700',
                                    'rusak_berat' => 'bg-red-100 text-red-700',
                                    default => 'bg-slate-100 text-slate-700'
                                };
                            @endphp
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase {{ $badgeClass }}">
                                {{ str_replace('_', ' ', $v->kondisi) }}
                            </span>
                        </td>
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-500">
                                    {{ substr($v->pic ?? 'U', 0, 1) }}
                                </div>
                                <span class="text-xs font-bold text-slate-600">{{ $v->pic ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-5 text-center">
                            @if($v->servis_next)
                                @if($v->servis_next->isPast())
                                    <span class="text-xs font-bold text-red-500">{{ $v->servis_next->format('d/m/Y') }}</span>
                                @elseif($v->servis_next->diffInDays(now()) <= 7)
                                    <span class="text-xs font-bold text-amber-500">{{ $v->servis_next->format('d/m/Y') }}</span>
                                @else
                                    <span class="text-xs font-bold text-slate-500">{{ $v->servis_next->format('d/m/Y') }}</span>
                                @endif
                            @else
                                <span class="text-slate-300">-</span>
                            @endif
                        </td>
                        <td class="px-8 py-5 text-center">
                            <div class="flex items-center justify-center gap-2 opacity-60 group-hover:opacity-100 transition">
                                <a href="{{ route('kendaraan.edit', $v) }}" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-brand-50 text-slate-400 hover:text-brand-600 transition" title="Edit">
                                    <i class="fas fa-pen text-xs"></i>
                                </a>
                                <form action="{{ route('kendaraan.destroy', $v) }}" method="POST" class="delete-form inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-red-50 text-slate-400 hover:text-red-500 transition" title="Hapus">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-8 py-10 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mb-4">
                                    <i class="fas fa-truck text-slate-300 text-2xl"></i>
                                </div>
                                <p class="text-slate-500 font-bold">Belum ada data kendaraan.</p>
                                <p class="text-slate-400 text-xs mt-1">Silakan tambahkan data baru melalui tombol di atas.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-8 py-6 border-t border-slate-100 bg-slate-50/50">
            {{ $vehicles->links() }}
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Hapus Data?',
            text: 'Data kendaraan ini akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl',
                cancelButton: 'rounded-xl'
            }
        }).then((result) => {
            if (result.isConfirmed) this.submit();
        });
    });
});
</script>
@endsection
