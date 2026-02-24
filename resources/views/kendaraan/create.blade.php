@extends('layouts.app')

@section('title', 'Tambah Kendaraan')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tambah Kendaraan</h1>
            <p class="text-gray-500">Registrasi unit kendaraan baru ke dalam sistem</p>
        </div>
    </div>

    @if($errors->any())
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('kendaraan.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm p-6">
        @csrf
        
        <h3 class="text-lg font-bold text-slate-800 mb-4 pb-2 border-b">Identitas Kendaraan</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- No Polisi -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No. Polisi <span class="text-red-500">*</span></label>
                <input type="text" name="police_number" value="{{ old('police_number') }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 uppercase font-bold"
                    placeholder="KT 1234 AB">
            </div>

            <!-- No Lambung -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No. Lambung</label>
                <input type="text" name="hull_number" value="{{ old('hull_number') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 uppercase"
                    placeholder="LV-001">
            </div>

            <!-- No Rangka -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No. Rangka (Chassis)</label>
                <input type="text" name="chassis_number" value="{{ old('chassis_number') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 uppercase"
                    placeholder="MHF...">
            </div>

            <!-- No Mesin -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No. Mesin</label>
                <input type="text" name="engine_number" value="{{ old('engine_number') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 uppercase"
                    placeholder="2GD...">
            </div>
        </div>

        <h3 class="text-lg font-bold text-slate-800 mb-4 pb-2 border-b">Spesifikasi & Kategori</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
             <!-- Kategori -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Unit</label>
                <select name="category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nama ?? $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Merk -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Merk</label>
                <input type="text" name="brand" value="{{ old('brand') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500"
                    placeholder="Toyota, Mitsubishi...">
            </div>

            <!-- Model -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Model</label>
                <input type="text" name="model" value="{{ old('model') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500"
                    placeholder="Hilux, Triton...">
            </div>

            <!-- Tahun -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Pembuatan</label>
                <input type="number" name="year" value="{{ old('year') }}" min="1900" max="{{ date('Y') + 1 }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500"
                    placeholder="{{ date('Y') }}">
            </div>
        </div>

        <h3 class="text-lg font-bold text-slate-800 mb-4 pb-2 border-b">Status & Operasional</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Kondisi -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi Fisik</label>
                <select name="condition_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500">
                    <option value="">Pilih Kondisi</option>
                    @foreach($conditions as $cond)
                    <option value="{{ $cond->id }}" {{ old('condition_id') == $cond->id ? 'selected' : '' }}>{{ $cond->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Departemen -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Departemen Pengguna</label>
                <select name="department_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500">
                    <option value="">Pilih Departemen</option>
                    @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Expired Commissioning -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Expired Komisioning</label>
                <input type="date" name="commissioning_expired_date" value="{{ old('commissioning_expired_date') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500">
            </div>

            <!-- Next Service -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jadwal Service Berikutnya</label>
                <input type="date" name="next_service_date" value="{{ old('next_service_date') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500">
            </div>
            
            <!-- Last KM -->
             <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">KM Terakhir</label>
                <input type="number" name="last_km" value="{{ old('last_km', 0) }}" min="0"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500">
            </div>

            <!-- Lokasi -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Unit</label>
                <input type="text" name="lokasi" value="{{ old('lokasi', 'Site BIB') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500">
            </div>
            
             <!-- Nilai Aset -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Aset (Rp)</label>
                <input type="number" name="nilai_aset" value="{{ old('nilai_aset', 0) }}" min="0"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500">
            </div>
        </div>

        <h3 class="text-lg font-bold text-slate-800 mb-4 pb-2 border-b">Detail Tambahan</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Foto -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Foto Unit</label>
                <input type="file" name="photo_path" accept="image/*"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Max: 2MB</p>
            </div>

            <!-- Keterangan -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan</label>
                <textarea name="notes" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500"
                    placeholder="Kondisi khusus, kelengkapan, dll...">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="flex justify-end space-x-3 mt-8 pt-6 border-t">
            <a href="{{ route('kendaraan.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-xl hover:bg-gray-300 font-bold">Batal</a>
            <button type="submit" class="px-6 py-2 bg-brand-600 text-white rounded-xl hover:bg-brand-700 font-bold shadow-lg shadow-brand-600/20">
                <i class="fas fa-save mr-2"></i>Simpan Data
            </button>
        </div>
    </form>
</div>
@endsection
