@php
    use App\Models\Setting;
    use App\Models\Notification;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Request;
    use Illuminate\Support\Facades\Storage;

    // Fetch Global Settings
    $appName = Setting::get('app_name', 'GA Inventaris');
    $companyName = Setting::get('company_name', 'PT. Cipta Kridatama');
    $siteName = Setting::get('site_name', 'Site BIB');
    $logoPath = Setting::get('logo_path');
    $faviconPath = Setting::get('favicon_path');

    $theme_presets = [
        'indigo' => ['primary' => '#4F46E5', 'hover' => '#4338ca', 'sidebar' => 'from-slate-900 via-indigo-950 to-slate-950'],
        'ocean'  => ['primary' => '#0284c7', 'hover' => '#0369a1', 'sidebar' => 'from-slate-900 via-sky-950 to-slate-950'],
        'nature' => ['primary' => '#059669', 'hover' => '#047857', 'sidebar' => 'from-slate-900 via-emerald-950 to-slate-950'],
        'rose'   => ['primary' => '#e11d48', 'hover' => '#be123c', 'sidebar' => 'from-slate-900 via-rose-950 to-slate-950'],
        'sunset' => ['primary' => '#ea580c', 'hover' => '#c2410c', 'sidebar' => 'from-slate-900 via-orange-950 to-slate-950'],
        'teal'   => ['primary' => '#0d9488', 'hover' => '#0f766e', 'sidebar' => 'from-slate-900 via-teal-950 to-slate-950']
    ];
    
    $currentPreset = Setting::get('theme_preset', 'indigo');
    $theme = $theme_presets[$currentPreset] ?? $theme_presets['indigo'];
    $cleanThemeColor = str_replace('#', '', $theme['primary']);

    $notifications = collect([]);
    $unreadCount = 0;
    if (Auth::check()) {
        $notifications = Notification::forUser(Auth::id())->latest()->take(10)->get();
        $unreadCount = Notification::forUser(Auth::id())->unread()->count();
    }
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ $appName }}</title>
    
    @if($faviconPath && Storage::disk('public')->exists($faviconPath))
        <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $faviconPath) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @endif

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: {
                        brand: {
                            50: '#f8fafc', 100: '#f1f5f9', 200: '#e2e8f0',
                            500: '{{ $theme['primary'] }}',
                            600: '{{ $theme['hover'] }}',
                            800: '#1e293b', 900: '#0f172a', 950: '#020617',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.05); }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.2); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.3); }
    </style>
</head>

<body class="bg-[#F8FAFC] font-sans text-slate-900 h-full overflow-hidden" x-data="{ mobileSidebar: false, showNotifications: false }">

    <div class="flex h-full overflow-hidden">
        <aside
            class="fixed inset-y-0 left-0 z-50 w-72 bg-gradient-to-br {{ $theme['sidebar'] }} text-white transform transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-0 shadow-2xl flex flex-col h-full"
            :class="mobileSidebar ? 'translate-x-0' : '-translate-x-full'">

            <div class="h-24 flex items-center px-6 border-b border-white/5 bg-black/10 shrink-0">
                <div class="flex items-center gap-4 w-full">
                    <div class="w-11 h-11 bg-white rounded-xl flex items-center justify-center shadow-lg shrink-0">
                         @if($logoPath && Storage::disk('public')->exists($logoPath))
                            <img src="{{ asset('storage/' . $logoPath) }}" alt="Logo" class="w-8 h-8 object-contain">
                        @else
                            <i class="fas fa-warehouse text-brand-500 text-lg"></i>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <h1 class="font-extrabold text-sm tracking-tight uppercase truncate">{{ $appName }}</h1>
                        <p class="text-[10px] text-white/50 font-medium tracking-widest uppercase truncate">{{ $siteName }}</p>
                    </div>
                </div>
                <button @click="mobileSidebar = false" class="lg:hidden text-white/70 hover:text-white ml-2">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto custom-scrollbar overflow-x-hidden">
                <div class="mb-4 px-4">
                    <span class="text-[10px] font-black text-white/30 uppercase tracking-[0.3em]">Menu Utama</span>
                </div>

                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ Request::routeIs('dashboard') ? 'bg-brand-500 text-white shadow-lg' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                    <i class="fas fa-house-user w-5 text-center"></i>
                    <span class="text-sm font-medium">Dashboard</span>
                </a>

                <div class="pt-6 mb-4 px-4">
                    <span class="text-[10px] font-black text-white/30 uppercase tracking-[0.3em]">Aset & Fasilitas</span>
                </div>

                <!-- Armada Kendaraan -->
                <div x-data="{ open: {{ Request::routeIs('kendaraan.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        class="w-full flex items-center justify-between px-4 py-3 rounded-2xl transition-all group {{ Request::routeIs('kendaraan.*') ? 'text-white' : 'text-white/60 hover:text-white' }}">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-truck-fast w-5 text-center"></i>
                            <span class="text-sm font-medium">Armada Kendaraan</span>
                        </div>
                        <i class="fas fa-angle-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                    </button>
                    <div x-show="open" x-collapse class="pl-12 pr-2 space-y-1 mt-1" x-cloak>
                        <a href="{{ route('kendaraan.index') }}"
                            class="block py-2 text-sm {{ Request::routeIs('kendaraan.index') ? 'text-brand-500 font-bold' : 'text-white/40 hover:text-white' }}">Daftar Kendaraan</a>
                    </div>
                </div>

                <!-- Pengelolaan Mess -->
                <div x-data="{ open: {{ Request::routeIs('mess.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        class="w-full flex items-center justify-between px-4 py-3 rounded-2xl transition-all group {{ Request::routeIs('mess.*') ? 'text-white' : 'text-white/60 hover:text-white' }}">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-building-user w-5 text-center"></i>
                            <span class="text-sm font-medium">Pengelolaan Mess</span>
                        </div>
                        <i class="fas fa-angle-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                    </button>
                    <div x-show="open" x-collapse class="pl-12 pr-2 space-y-1 mt-1" x-cloak>
                        <a href="{{ route('mess.occupants.index') }}"
                            class="block py-2 text-sm {{ Request::routeIs('mess.occupants.index') ? 'text-brand-500 font-bold' : 'text-white/40 hover:text-white' }}">Daftar Penghuni</a>
                        <a href="{{ route('mess.index') }}"
                            class="block py-2 text-sm {{ Request::routeIs('mess.index') ? 'text-brand-500 font-bold' : 'text-white/40 hover:text-white' }}">Manajemen Kamar</a>
                    </div>
                </div>

                <div x-data="{ open: {{ Request::routeIs('atk.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        class="w-full flex items-center justify-between px-4 py-3 rounded-2xl transition-all group {{ Request::routeIs('atk.*') ? 'text-white' : 'text-white/60 hover:text-white' }}">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-boxes-stacked w-5 text-center"></i>
                            <span class="text-sm font-medium">Logistik ATK</span>
                        </div>
                        <i class="fas fa-angle-right text-[10px] transition-transform duration-300" :class="open ? 'rotate-90' : ''"></i>
                    </button>
                    <div x-show="open" x-collapse class="pl-12 pr-2 space-y-1 mt-1" x-cloak>
                        <a href="{{ route('atk.index') }}"
                            class="block py-2 text-sm {{ Request::routeIs('atk.index') ? 'text-brand-500 font-bold' : 'text-white/40 hover:text-white' }}">Stok Barang</a>
                        <a href="{{ route('atk.transactions') }}"
                            class="block py-2 text-sm {{ Request::routeIs('atk.transactions') ? 'text-brand-500 font-bold' : 'text-white/40 hover:text-white' }}">Riwayat Transaksi</a>
                    </div>
                </div>

                <div class="pt-6 mb-4 px-4">
                    <span class="text-[10px] font-black text-white/30 uppercase tracking-[0.3em]">Sistem</span>
                </div>

                <div x-data="{ open: {{ Request::routeIs('laporan.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        class="w-full flex items-center justify-between px-4 py-3 rounded-xl transition-all group {{ Request::routeIs('laporan.*') ? 'bg-brand-800/50 text-white font-semibold' : 'hover:bg-white/5 text-brand-100 hover:text-white font-medium' }}">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors {{ Request::routeIs('laporan.*') ? 'bg-brand-500' : 'bg-white/5 group-hover:bg-brand-500' }}">
                                <i class="fas fa-file-contract text-xs"></i>
                            </div>
                            <span class="text-sm">Laporan</span>
                        </div>
                        <i class="fas fa-chevron-down text-[10px] transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="open" x-collapse class="pl-14 pr-2 space-y-1 pt-2" x-cloak>
                        <a href="{{ route('laporan.kendaraan') }}" class="block px-3 py-2 rounded-lg text-xs {{ Request::routeIs('laporan.kendaraan') ? 'text-white bg-white/10' : 'text-brand-200 hover:text-white hover:bg-white/5' }}">Inventaris Kendaraan</a>
                        <a href="{{ route('laporan.mess') }}" class="block px-3 py-2 rounded-lg text-xs {{ Request::routeIs('laporan.mess') ? 'text-white bg-white/10' : 'text-brand-200 hover:text-white hover:bg-white/5' }}">Pengelolaan Mess</a>
                        <a href="{{ route('laporan.atk') }}" class="block px-3 py-2 rounded-lg text-xs {{ Request::routeIs('laporan.atk') ? 'text-white bg-white/10' : 'text-brand-200 hover:text-white hover:bg-white/5' }}">Stok ATK</a>
                        <a href="{{ route('laporan.nilai-aset') }}" class="block px-3 py-2 rounded-lg text-xs {{ Request::routeIs('laporan.nilai-aset') ? 'text-white bg-white/10' : 'text-brand-200 hover:text-white hover:bg-white/5' }}">Nilai Aset</a>
                        <a href="{{ route('laporan.mutasi') }}" class="block px-3 py-2 rounded-lg text-xs {{ Request::routeIs('laporan.mutasi') ? 'text-white bg-white/10' : 'text-brand-200 hover:text-white hover:bg-white/5' }}">Mutasi / History</a>
                    </div>
                </div>

                @if(Auth::check() && Auth::user()->role === 'admin')
                <a href="{{ route('master-data.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all group {{ Request::routeIs('master-data.*') ? 'bg-brand-800 text-white font-semibold' : 'hover:bg-white/5 text-brand-100 hover:text-white font-medium' }}">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors {{ Request::routeIs('master-data.*') ? 'bg-brand-500' : 'bg-white/5 group-hover:bg-brand-500' }}">
                        <i class="fas fa-users-gear text-xs"></i>
                    </div>
                    <span class="text-sm">Master Data</span>
                </a>
                @endif

                <a href="{{ route('settings.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ Request::routeIs('settings.*') ? 'bg-brand-500 text-white shadow-lg' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                    <i class="fas fa-gears w-5 text-center"></i>
                    <span class="text-sm">Konfigurasi</span>
                </a>
            </nav>

            <div class="p-6 border-t border-white/5 bg-black/20 shrink-0">
                <div class="flex items-center gap-4 mb-4">
                    <div class="relative shrink-0">
                        @if(Auth::user()->profile_photo_path)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" class="w-10 h-10 rounded-xl object-cover ring-2 ring-white/10">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background={{ $cleanThemeColor }}&color=fff&bold=true"
                                class="w-10 h-10 rounded-xl ring-2 ring-white/10">
                        @endif
                        <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-500 border-2 border-slate-900 rounded-full"></span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[9px] text-white/40 uppercase font-black tracking-widest">{{ Auth::user()->role }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-white/5 text-[10px] font-black uppercase tracking-widest hover:bg-red-500 hover:text-white transition-all duration-300">
                        <i class="fas fa-power-off mr-2"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <header class="h-24 bg-white border-b border-slate-100 flex items-center justify-between px-8 lg:px-12 shrink-0">
                <div class="flex items-center gap-6">
                    <button @click="mobileSidebar = true" class="lg:hidden w-11 h-11 rounded-xl bg-slate-50 text-slate-500 border border-slate-200">
                        <i class="fas fa-bars-staggered text-lg"></i>
                    </button>
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">@yield('title', 'Dashboard')</h2>
                        <div class="flex items-center gap-2 text-slate-400 mt-1">
                            <i class="fas fa-location-dot text-[9px]"></i>
                            <span class="text-[10px] font-bold uppercase tracking-widest">{{ $siteName }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden md:flex flex-col text-right mr-4">
                        <span class="text-[11px] font-black text-slate-900 uppercase">{{ now()->translatedFormat('l, d F Y') }}</span>
                        <span class="text-[9px] text-green-500 font-bold uppercase tracking-widest">Sistem Online</span>
                    </div>
                    <button @click="showNotifications = true"
                        class="w-12 h-12 rounded-xl bg-slate-50 text-slate-400 border border-slate-200 hover:text-brand-500 transition-all relative">
                        <i class="fas fa-bell"></i>
                        @if($unreadCount > 0)
                            <span class="absolute top-3 right-3 w-2 h-2 bg-red-500 rounded-full border-2 border-white animate-pulse"></span>
                        @endif
                    </button>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 lg:p-10 custom-scrollbar bg-[#F8FAFC]">
                @yield('content')
            </main>
        </div>
    </div>

    <template x-if="showNotifications">
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm" @click="showNotifications = false"></div>
            <div class="relative w-full max-w-xl bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[80vh]" @click.stop>
                <div class="p-6 border-b flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-brand-500 text-white rounded-2xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-bolt-lightning"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-black text-slate-900 uppercase">Notifikasi</h2>
                            <p class="text-[10px] text-brand-500 font-bold uppercase tracking-widest">{{ $unreadCount }} Pesan Baru</p>
                        </div>
                    </div>
                    <button @click="showNotifications = false" class="w-10 h-10 rounded-full hover:bg-slate-100 transition-colors">
                        <i class="fas fa-times text-slate-400"></i>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-6 space-y-3 custom-scrollbar">
                    @forelse($notifications as $notif)
                    <div class="p-4 rounded-2xl border flex gap-4 items-start transition-all {{ $notif->read_at ? 'bg-slate-50 opacity-60' : 'bg-brand-50/30 border-brand-100' }}">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center {{ $notif->icon_color ?? 'text-brand-500' }} shadow-sm shrink-0 border">
                            <i class="fas {{ $notif->icon ?? 'fa-circle-info' }}"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-start mb-1">
                                <h4 class="font-bold text-slate-900 text-xs uppercase truncate">{{ $notif->title }}</h4>
                                <span class="text-[9px] text-slate-400 whitespace-nowrap">{{ $notif->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-xs text-slate-600 line-clamp-2">{{ $notif->message }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12">
                        <i class="fas fa-inbox text-4xl text-slate-200 mb-3"></i>
                        <p class="text-slate-400 text-xs font-bold uppercase">Kosong</p>
                    </div>
                    @endforelse
                </div>

                <div class="p-6 border-t bg-slate-50 flex gap-3">
                    <form action="{{ route('notifications.read-all') }}" method="POST" class="flex-1">
                        @csrf
                        <button class="w-full py-3 bg-brand-500 text-white rounded-xl text-[10px] font-black uppercase hover:bg-brand-600 transition-all">Tandai Dibaca</button>
                    </form>
                    <form action="{{ route('notifications.clear') }}" method="POST">
                        @csrf
                        <button class="px-6 py-3 bg-white border text-slate-400 rounded-xl text-[10px] font-black uppercase hover:bg-red-500 hover:text-white transition-all">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </template>

    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        @if(session('success')) Toast.fire({ icon: 'success', title: '{{ session('success') }}' }); @endif
        @if(session('error')) Toast.fire({ icon: 'error', title: '{{ session('error') }}' }); @endif
    </script>
</body>
</html>