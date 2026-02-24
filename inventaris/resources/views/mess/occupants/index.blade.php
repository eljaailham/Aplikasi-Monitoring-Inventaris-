@extends('layouts.app')

@section('title', 'Daftar Penghuni Mess')

@section('content')
<div class="space-y-8">
    <!-- Header & Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Penghuni Mess</h1>
            <p class="text-slate-500 font-medium">Manajemen data penghuni dan riwayat okupansi</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('mess.occupants.create') }}" 
               class="px-6 py-3 bg-brand-600 text-white rounded-2xl font-bold text-sm hover:bg-brand-700 transition shadow-lg shadow-brand-600/20">
                <i class="fas fa-user-plus mr-2"></i>Check-in Baru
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

    <!-- Filter & Toolbar -->
    <div class="bg-white border border-slate-200 rounded-[2rem] p-6 shadow-sm">
        <form action="{{ route('mess.occupants.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div class="md:col-span-6 relative">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama karyawan atau NIK..."
                    class="w-full pl-11 pr-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 placeholder:text-slate-400 transition">
            </div>
            
            <div class="md:col-span-4">
                <select name="status" class="w-full px-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-brand-500 cursor-pointer">
                    <option value="">Semua Status Log</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif (Sedang Menghuni)</option>
                    <option value="checkout" {{ request('status') == 'checkout' ? 'selected' : '' }}>Checkout (Riwayat)</option>
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 bg-brand-900 text-white rounded-xl font-bold text-sm tracking-wide hover:bg-brand-950 transition">
                    Filter
                </button>
                <a href="{{ route('mess.occupants.index') }}" class="px-4 py-3 bg-slate-100 text-slate-500 rounded-xl hover:bg-slate-200 transition">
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
                        <th class="px-8 py-5">Nama Karyawan</th>
                        <th class="px-8 py-5">NIK / ID</th>
                        <th class="px-8 py-5">Kamar</th>
                        <th class="px-8 py-5">Jabatan & Dept</th>
                        <th class="px-8 py-5 text-center">Tanggal Masuk</th>
                        <th class="px-8 py-5 text-center">Status</th>
                        <th class="px-8 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($occupants as $occ)
                    <tr class="hover:bg-brand-50/30 transition group">
                        <td class="px-8 py-5">
                            <span class="text-sm font-bold text-slate-700 group-hover:text-brand-600 transition">{{ $occ->karyawan_nama }}</span>
                        </td>
                        <td class="px-8 py-5">
                            <span class="font-mono text-xs font-bold text-slate-500">{{ $occ->nik ?? '-' }}</span>
                        </td>
                        <td class="px-8 py-5">
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-[10px] font-black uppercase tracking-wide">
                                {{ $occ->room->no_kamar ?? '-' }}
                            </span>
                        </td>
                        <td class="px-8 py-5">
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-slate-700">{{ $occ->jabatan ?? '-' }}</span>
                                <span class="text-[10px] font-bold text-slate-400 uppercase">{{ $occ->departemen ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-5 text-center">
                            <span class="text-xs font-semibold text-slate-600">{{ $occ->checkin_date->format('d/m/Y') }}</span>
                        </td>
                        <td class="px-8 py-5 text-center">
                            @if($occ->status == 'active')
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-black uppercase tracking-wide">Aktif</span>
                            @else
                                <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-full text-[10px] font-black uppercase tracking-wide">Checkout</span>
                            @endif
                        </td>
                        <td class="px-8 py-5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                @if($occ->status == 'active')
                                <form action="{{ route('mess.occupants.checkout', $occ) }}" method="POST" class="inline checkout-form">
                                    @csrf
                                    <button type="submit" 
                                            class="px-3 py-1 bg-orange-100 text-orange-600 rounded-lg hover:bg-orange-600 hover:text-white transition shadow-sm text-[10px] font-bold uppercase tracking-wide flex items-center gap-1">
                                        <i class="fas fa-sign-out-alt"></i> Checkout
                                    </button>
                                </form>
                                @endif
                                <a href="{{ route('mess.occupants.edit', $occ) }}" 
                                   class="w-8 h-8 rounded-lg flex items-center justify-center bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition shadow-sm">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                <form action="{{ route('mess.occupants.destroy', $occ) }}" method="POST" class="delete-form">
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
                        <td colspan="7" class="px-8 py-16 text-center text-slate-400">
                            <div class="w-20 h-20 bg-slate-50 rounded-3xl mx-auto flex items-center justify-center mb-4">
                                <i class="fas fa-users text-3xl text-slate-300"></i>
                            </div>
                            <p class="font-bold text-slate-500">Belum ada data penghuni mess.</p>
                            <p class="text-xs mt-1">Lakukan Check-in untuk menambah penghuni baru.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($occupants->hasPages())
        <div class="px-8 py-6 border-t border-slate-100 bg-slate-50/50">
            {{ $occupants->links() }}
        </div>
        @endif
    </div>
</div>

<script>
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Hapus Data?',
            text: 'Data riwayat ini akan dihapus permanen!',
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

document.querySelectorAll('.checkout-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Checkout Penghuni?',
            text: 'Penghuni akan ditandai keluar dari kamar ini.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#f97316',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Checkout!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'bg-orange-600 rounded-xl px-4 py-2',
                cancelButton: 'bg-slate-400 rounded-xl px-4 py-2'
            }
        }).then((result) => { if (result.isConfirmed) this.submit(); });
    });
});
</script>
@endsection
