@extends('layouts.app')

@section('title', 'Armada Kendaraan')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Armada Kendaraan</h1>
            <p class="text-slate-500 font-medium mt-1">Manajemen unit kendaraan operasional dan status servis</p>
        </div>
        <a href="{{ route('kendaraan.create') }}" class="inline-flex items-center px-6 py-3 bg-brand-600 text-white rounded-2xl font-bold text-sm shadow-lg shadow-brand-600/20 hover:bg-brand-700 transition hover:-translate-y-1">
            <i class="fas fa-plus mr-2"></i>Tambah Unit
        </a>
    </div>

    <!-- Filter -->
    <div class="bg-white border border-slate-200 rounded-[1.5rem] p-6 shadow-sm">
        <form action="{{ route('kendaraan.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-[240px]">
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Pencarian</label>
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Polisi, Merk, Model, No. Lambung..."
                        class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all">
                </div>
            </div>
            
            <div class="w-full md:w-48">
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kondisi</label>
                <select name="condition_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 appearance-none">
                    <option value="">Semua Kondisi</option>
                    @foreach($conditions as $cond)
                    <option value="{{ $cond->id }}" {{ request('condition_id') == $cond->id ? 'selected' : '' }}>{{ $cond->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="w-full md:w-48">
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Kategori</label>
                <select name="category_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 appearance-none">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nama ?? $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="w-full md:w-48">
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Departemen</label>
                <select name="department_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 appearance-none">
                    <option value="">Semua Departemen</option>
                    @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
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
            <table class="w-full text-left whitespace-nowrap">
                <thead class="bg-slate-50 text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-5">No. Polisi</th>
                        <th class="px-6 py-5">No. Lambung</th>
                        <th class="px-6 py-5">No. Rangka</th>
                        <th class="px-6 py-5">No. Mesin</th>
                        <th class="px-6 py-5">Expired Komisioning</th>
                        <th class="px-6 py-5">Kategori</th>
                        <th class="px-6 py-5">Merk</th>
                        <th class="px-6 py-5">Model</th>
                        <th class="px-6 py-5">Tahun</th>
                        <th class="px-6 py-5">KM Terakhir</th>
                        <th class="px-6 py-5">Tanggal Service Berikutnya</th>
                        <th class="px-6 py-5">Kondisi</th>
                        <th class="px-6 py-5">Dept Pengguna</th>
                        <th class="px-6 py-5 text-center">Foto Kendaraan</th>
                        <th class="px-6 py-5">Keterangan</th>
                        <th class="px-6 py-5 text-center sticky right-0 bg-slate-50 z-10">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($vehicles as $v)
                    <tr class="hover:bg-brand-50/30 transition group">
                        <td class="px-6 py-4 text-xs font-bold text-slate-800">{{ $v->police_number }}</td>
                        <td class="px-6 py-4 text-xs text-slate-600">{{ $v->hull_number ?? '-' }}</td>
                        <td class="px-6 py-4 text-xs text-slate-500 font-mono">{{ $v->chassis_number ?? '-' }}</td>
                        <td class="px-6 py-4 text-xs text-slate-500 font-mono">{{ $v->engine_number ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @if($v->commissioning_expired_date)
                                @php $isExp = $v->commissioning_expired_date->isPast(); @endphp
                                <span class="px-2 py-1 rounded text-[10px] font-bold uppercase {{ $isExp ? 'bg-red-100 text-red-600' : 'bg-green-50 text-green-600' }}">
                                    {{ $v->commissioning_expired_date->format('d/m/Y') }}
                                </span>
                            @else
                                <span class="text-slate-300 text-xs">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs text-slate-600">{{ $v->category->nama ?? $v->category->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-xs text-slate-600">{{ $v->brand ?? '-' }}</td>
                        <td class="px-6 py-4 text-xs text-slate-600">{{ $v->model ?? '-' }}</td>
                        <td class="px-6 py-4 text-xs text-slate-600">{{ $v->year ?? '-' }}</td>
                        <td class="px-6 py-4 text-xs text-slate-600 font-mono">{{ number_format($v->last_km) }} KM</td>
                        <td class="px-6 py-4">
                            @if($v->next_service_date)
                                @php $isDue = $v->next_service_date->isPast() || $v->next_service_date->diffInDays(now()) <= 7; @endphp
                                <span class="px-2 py-1 rounded text-[10px] font-bold uppercase {{ $isDue ? 'bg-red-100 text-red-600' : 'bg-blue-50 text-blue-600' }}">
                                    {{ $v->next_service_date->format('d/m/Y') }}
                                </span>
                            @else
                                <span class="text-slate-300 text-xs">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-[10px] font-bold uppercase bg-slate-100 text-slate-600">
                                {{ $v->condition->name ?? '-' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs font-bold text-slate-700">{{ $v->department->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-center">
                            @if($v->photo_path)
                                <img src="{{ asset('storage/' . $v->photo_path) }}" class="w-10 h-10 rounded-lg object-cover bg-slate-100 border border-slate-200 mx-auto cursor-pointer hover:scale-150 transition-transform origin-center" alt="Foto">
                            @else
                                <span class="text-slate-300 text-xs">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs text-slate-500 max-w-[200px] truncate" title="{{ $v->notes }}">{{ $v->notes ?? '-' }}</td>
                        
                        <td class="px-6 py-4 text-center sticky right-0 bg-white z-10 group-hover:bg-brand-50 transition shadow-[-10px_0_20px_-5px_rgba(0,0,0,0.05)]">
                            <div class="flex items-center justify-center gap-2">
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
                        <td colspan="16" class="px-8 py-10 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mb-4">
                                    <i class="fas fa-truck text-slate-300 text-2xl"></i>
                                </div>
                                <p class="text-slate-500 font-bold">Belum ada data kendaraan.</p>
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
