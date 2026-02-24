@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Pengaturan Sistem</h1>
            <p class="text-gray-500">Kelola informasi perusahaan, tema, dan notifikasi.</p>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('settings.update_all') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- 1. Informasi Perusahaan -->
            <div class="bg-white rounded-[2rem] shadow-sm p-8 border border-slate-200">
                <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i class="fas fa-building"></i>
                    </div>
                    Informasi Perusahaan
                </h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">Nama Aplikasi</label>
                        <input type="text" name="app_name" value="{{ $settings['app_name'] ?? 'GA Inventaris' }}"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition bg-slate-50 font-bold text-gray-700">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">Nama Perusahaan</label>
                        <input type="text" name="company_name" value="{{ $settings['company_name'] ?? 'PT. Cipta Kridatama' }}"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition bg-slate-50 font-bold text-gray-700">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">Nama Site</label>
                        <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'Site BIB' }}"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition bg-slate-50 font-bold text-gray-700">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">Alamat</label>
                        <textarea name="company_address" rows="3"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition bg-slate-50 font-bold text-gray-700">{{ $settings['company_address'] ?? '' }}</textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">Telepon</label>
                            <input type="text" name="company_phone" value="{{ $settings['company_phone'] ?? '' }}"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition bg-slate-50 font-bold text-gray-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">Email</label>
                            <input type="email" name="company_email" value="{{ $settings['company_email'] ?? '' }}"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition bg-slate-50 font-bold text-gray-700">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Logo & Favicon -->
            <div class="space-y-8">
                <div class="bg-white rounded-[2rem] shadow-sm p-8 border border-slate-200">
                     <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center">
                            <i class="fas fa-images"></i>
                        </div>
                        Branding (Logo & Favicon)
                    </h2>
                    
                    <div class="grid grid-cols-2 gap-6">
                        <!-- Logo -->
                        <div class="text-center">
                             <div class="mb-4 flex justify-center">
                                @if(!empty($settings['logo_path']))
                                    <div class="w-24 h-24 rounded-xl border-2 border-dashed border-gray-200 p-2 flex items-center justify-center">
                                        <img src="{{ asset('storage/' . $settings['logo_path']) }}" class="max-w-full max-h-full object-contain">
                                    </div>
                                @else
                                    <div class="w-24 h-24 rounded-xl border-2 border-dashed border-gray-200 bg-slate-50 flex items-center justify-center text-slate-300">
                                        <i class="fas fa-image text-2xl"></i>
                                    </div>
                                @endif
                             </div>
                             <label class="block w-full">
                                <span class="sr-only">Choose logo</span>
                                <input type="file" name="logo" class="block w-full text-xs text-slate-500
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-full file:border-0
                                  file:text-xs file:font-semibold
                                  file:bg-brand-50 file:text-brand-700
                                  hover:file:bg-brand-100
                                "/>
                              </label>
                              <p class="text-[10px] text-slate-400 mt-2">Logo Perusahaan (Max 2MB)</p>
                        </div>

                        <!-- Favicon -->
                        <div class="text-center">
                             <div class="mb-4 flex justify-center">
                                @if(!empty($settings['favicon_path']))
                                    <div class="w-16 h-16 rounded-xl border-2 border-dashed border-gray-200 p-2 flex items-center justify-center">
                                        <img src="{{ asset('storage/' . $settings['favicon_path']) }}" class="max-w-full max-h-full object-contain">
                                    </div>
                                @else
                                    <div class="w-16 h-16 rounded-xl border-2 border-dashed border-gray-200 bg-slate-50 flex items-center justify-center text-slate-300">
                                        <i class="fas fa-globe text-xl"></i>
                                    </div>
                                @endif
                             </div>
                             <label class="block w-full">
                                <span class="sr-only">Choose favicon</span>
                                <input type="file" name="favicon" class="block w-full text-xs text-slate-500
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-full file:border-0
                                  file:text-xs file:font-semibold
                                  file:bg-brand-50 file:text-brand-700
                                  hover:file:bg-brand-100
                                "/>
                              </label>
                              <p class="text-[10px] text-slate-400 mt-2">Favicon Website (Max 1MB)</p>
                        </div>
                    </div>
                </div>

                <!-- 3. Notifikasi -->
                <div class="bg-white rounded-[2rem] shadow-sm p-8 border border-slate-200">
                    <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-yellow-50 text-yellow-600 flex items-center justify-center">
                            <i class="fas fa-bell"></i>
                        </div>
                        Pengaturan Notifikasi
                    </h2>
                    
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl">
                            <div>
                                <p class="font-bold text-gray-800 text-sm">Alert Stok Rendah ATK</p>
                                <p class="text-xs text-gray-500">Notifikasi saat stok di bawah minimum</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="low_stock_alert" class="sr-only peer" 
                                    {{ ($settings['low_stock_alert'] ?? '1') == '1' ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-600"></div>
                            </label>
                        </div>
                        
                        <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl">
                            <div>
                                <p class="font-bold text-gray-800 text-sm">Alert Servis Kendaraan</p>
                                <p class="text-xs text-gray-500">Notifikasi jadwal servis mendekati</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="service_alert" class="sr-only peer"
                                    {{ ($settings['service_alert'] ?? '1') == '1' ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-600"></div>
                            </label>
                        </div>

                         <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">Hari Sebelum Servis (Alert)</label>
                            <input type="number" name="service_alert_days" value="{{ $settings['service_alert_days'] ?? '7' }}" min="1" max="30"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition bg-slate-50 font-bold text-gray-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">Email Notifikasi</label>
                            <input type="email" name="notification_email" value="{{ $settings['notification_email'] ?? '' }}"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition bg-slate-50 font-bold text-gray-700"
                                placeholder="email@example.com">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 4. Tema & Tampilan (Full Width) -->
            <div class="lg:col-span-2 bg-white rounded-[2rem] shadow-sm p-8 border border-slate-200">
                <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                        <i class="fas fa-palette"></i>
                    </div>
                    Tema & Tampilan
                </h2>
                
                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4" x-data="{ selected: '{{ $settings['theme_preset'] ?? 'indigo' }}' }">
                    <!-- Indigo -->
                    <label class="cursor-pointer group relative">
                        <input type="radio" name="theme_preset" value="indigo" class="peer sr-only" x-model="selected">
                        <div class="p-4 rounded-2xl border-2 transition-all hover:scale-105 peer-checked:border-indigo-600 peer-checked:bg-indigo-50 border-slate-100">
                            <div class="h-16 rounded-xl bg-gradient-to-br from-indigo-900 via-purple-900 to-slate-900 shadow-md mb-3 flex items-center justify-center text-white">
                                <i class="fas fa-check text-2xl" x-show="selected === 'indigo'"></i>
                            </div>
                            <p class="text-center font-bold text-sm text-gray-700">Indigo</p>
                        </div>
                    </label>

                    <!-- Ocean -->
                    <label class="cursor-pointer group relative">
                        <input type="radio" name="theme_preset" value="ocean" class="peer sr-only" x-model="selected">
                        <div class="p-4 rounded-2xl border-2 transition-all hover:scale-105 peer-checked:border-sky-600 peer-checked:bg-sky-50 border-slate-100">
                            <div class="h-16 rounded-xl bg-gradient-to-br from-sky-900 via-blue-900 to-slate-900 shadow-md mb-3 flex items-center justify-center text-white">
                                <i class="fas fa-check text-2xl" x-show="selected === 'ocean'"></i>
                            </div>
                            <p class="text-center font-bold text-sm text-gray-700">Ocean</p>
                        </div>
                    </label>

                    <!-- Nature -->
                    <label class="cursor-pointer group relative">
                        <input type="radio" name="theme_preset" value="nature" class="peer sr-only" x-model="selected">
                        <div class="p-4 rounded-2xl border-2 transition-all hover:scale-105 peer-checked:border-green-600 peer-checked:bg-green-50 border-slate-100">
                            <div class="h-16 rounded-xl bg-gradient-to-br from-green-900 via-emerald-900 to-slate-900 shadow-md mb-3 flex items-center justify-center text-white">
                                <i class="fas fa-check text-2xl" x-show="selected === 'nature'"></i>
                            </div>
                            <p class="text-center font-bold text-sm text-gray-700">Nature</p>
                        </div>
                    </label>
                    
                    <!-- Rose -->
                    <label class="cursor-pointer group relative">
                        <input type="radio" name="theme_preset" value="rose" class="peer sr-only" x-model="selected">
                        <div class="p-4 rounded-2xl border-2 transition-all hover:scale-105 peer-checked:border-rose-600 peer-checked:bg-rose-50 border-slate-100">
                            <div class="h-16 rounded-xl bg-gradient-to-br from-rose-900 via-pink-900 to-slate-900 shadow-md mb-3 flex items-center justify-center text-white">
                                <i class="fas fa-check text-2xl" x-show="selected === 'rose'"></i>
                            </div>
                            <p class="text-center font-bold text-sm text-gray-700">Rose</p>
                        </div>
                    </label>

                    <!-- Sunset -->
                    <label class="cursor-pointer group relative">
                        <input type="radio" name="theme_preset" value="sunset" class="peer sr-only" x-model="selected">
                        <div class="p-4 rounded-2xl border-2 transition-all hover:scale-105 peer-checked:border-orange-600 peer-checked:bg-orange-50 border-slate-100">
                            <div class="h-16 rounded-xl bg-gradient-to-br from-orange-900 via-red-900 to-slate-900 shadow-md mb-3 flex items-center justify-center text-white">
                                <i class="fas fa-check text-2xl" x-show="selected === 'sunset'"></i>
                            </div>
                            <p class="text-center font-bold text-sm text-gray-700">Sunset</p>
                        </div>
                    </label>

                    <!-- Teal -->
                    <label class="cursor-pointer group relative">
                        <input type="radio" name="theme_preset" value="teal" class="peer sr-only" x-model="selected">
                        <div class="p-4 rounded-2xl border-2 transition-all hover:scale-105 peer-checked:border-teal-600 peer-checked:bg-teal-50 border-slate-100">
                            <div class="h-16 rounded-xl bg-gradient-to-br from-teal-900 via-cyan-900 to-slate-900 shadow-md mb-3 flex items-center justify-center text-white">
                                <i class="fas fa-check text-2xl" x-show="selected === 'teal'"></i>
                            </div>
                            <p class="text-center font-bold text-sm text-gray-700">Teal</p>
                        </div>
                    </label>
                </div>
            </div>

            <!-- 5. Pengaturan Tanda Tangan Laporan -->
            <div class="lg:col-span-2 bg-white rounded-[2rem] shadow-sm p-8 border border-slate-200">
                <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
                        <i class="fas fa-signature"></i>
                    </div>
                    Pengaturan Tanda Tangan Laporan
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Text Fields -->
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">Kota</label>
                                <input type="text" name="ttd_city" value="{{ $settings['ttd_city'] ?? 'Jakarta' }}"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition bg-slate-50 font-bold text-gray-700">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">Jabatan</label>
                                <input type="text" name="ttd_jabatan" value="{{ $settings['ttd_jabatan'] ?? 'Manager GA' }}"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition bg-slate-50 font-bold text-gray-700">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">Nama Penandatangan</label>
                            <input type="text" name="ttd_nama" value="{{ $settings['ttd_nama'] ?? 'Admin' }}"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition bg-slate-50 font-bold text-gray-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">SN Karyawan</label>
                            <input type="text" name="ttd_nip" value="{{ $settings['ttd_nip'] ?? '' }}"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition bg-slate-50 font-bold text-gray-700">
                        </div>
                    </div>

                    <!-- Image Upload -->
                    <div>
                         <label class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-4">Scan Tanda Tangan</label>
                         <div class="flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-2xl p-6 bg-slate-50 hover:bg-slate-100 transition">
                            
                            @if(!empty($settings['ttd_image']))
                                <img src="{{ asset('storage/' . $settings['ttd_image']) }}" class="h-24 object-contain mb-4">
                                <p class="text-xs text-green-600 font-bold mb-2">Tanda Tangan Tersimpan</p>
                            @else
                                <div class="w-20 h-20 rounded-full bg-slate-200 flex items-center justify-center text-slate-400 mb-4">
                                    <i class="fas fa-file-signature text-3xl"></i>
                                </div>
                            @endif

                             <label class="block w-full text-center">
                                <span class="sr-only">Choose Signature</span>
                                <input type="file" name="ttd_image" class="block w-full text-xs text-slate-500
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-full file:border-0
                                  file:text-xs file:font-semibold
                                  file:bg-brand-50 file:text-brand-700
                                  hover:file:bg-brand-100
                                "/>
                              </label>
                              <p class="text-[10px] text-slate-400 mt-2 text-center">Format: PNG/JPG (Transparan direkomendasikan). Max 2MB.</p>
                         </div>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-2 pt-6">
                 <button type="submit" class="w-full bg-brand-600 text-white py-4 rounded-2xl font-bold text-lg hover:bg-brand-700 transition shadow-xl shadow-brand-500/20 transform hover:-translate-y-1">
                    <i class="fas fa-save mr-2"></i>Simpan Semua Perubahan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
