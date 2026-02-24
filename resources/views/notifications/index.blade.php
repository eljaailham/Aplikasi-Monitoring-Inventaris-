@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Notifikasi</h1>
            <p class="text-gray-500">Daftar semua notifikasi dan peringatan sistem</p>
        </div>
        <div class="flex space-x-3">
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-check-double mr-2"></i>Tandai Semua Dibaca
                </button>
            </form>
            <form action="{{ route('notifications.clear') }}" method="POST" 
                  onsubmit="return confirm('Hapus semua notifikasi?')">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-trash mr-2"></i>Hapus Semua
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif

    <!-- Notifications List -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        @forelse($notifications as $notification)
        <div class="flex items-start p-4 border-b hover:bg-gray-50 transition {{ !$notification->isRead() ? 'bg-blue-50' : '' }}">
            <div class="w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 {{ $notification->badge_class }} mr-4">
                <i class="fas {{ $notification->icon }} text-lg {{ $notification->icon_color }}"></i>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between mb-1">
                    <h3 class="font-semibold text-gray-800">{{ $notification->title }}</h3>
                    <span class="text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-sm text-gray-600 mb-2">{{ $notification->message }}</p>
                <div class="flex items-center space-x-4">
                    @if($notification->link)
                    <a href="{{ $notification->link }}" class="text-sm text-blue-600 hover:underline">
                        <i class="fas fa-external-link-alt mr-1"></i>Lihat detail
                    </a>
                    @endif
                    @if(!$notification->isRead())
                    <form action="{{ route('notifications.read', $notification) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-sm text-green-600 hover:underline">
                            <i class="fas fa-check mr-1"></i>Tandai dibaca
                        </button>
                    </form>
                    @endif
                    <form action="{{ route('notifications.destroy', $notification) }}" method="POST" class="inline"
                          onsubmit="return confirm('Hapus notifikasi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 hover:underline">
                            <i class="fas fa-trash mr-1"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
            @if(!$notification->isRead())
            <div class="w-3 h-3 bg-blue-500 rounded-full flex-shrink-0 ml-2"></div>
            @endif
        </div>
        @empty
        <div class="p-12 text-center">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-bell-slash text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-800 mb-1">Tidak ada notifikasi</h3>
            <p class="text-gray-500">Semua notifikasi dan peringatan akan muncul di sini</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($notifications->hasPages())
    <div class="flex justify-center">
        {{ $notifications->links() }}
    </div>
    @endif

    <!-- Legend -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Keterangan Warna</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="flex items-center space-x-2">
                <div class="w-4 h-4 bg-red-500 rounded-full"></div>
                <span class="text-sm text-gray-600">Peringatan Mendesak</span>
            </div>
            <div class="flex items-center space-x-2">
                <div class="w-4 h-4 bg-yellow-500 rounded-full"></div>
                <span class="text-sm text-gray-600">Perlu Perhatian</span>
            </div>
            <div class="flex items-center space-x-2">
                <div class="w-4 h-4 bg-blue-500 rounded-full"></div>
                <span class="text-sm text-gray-600">Informasi</span>
            </div>
            <div class="flex items-center space-x-2">
                <div class="w-4 h-4 bg-green-500 rounded-full"></div>
                <span class="text-sm text-gray-600">Sukses</span>
            </div>
        </div>
    </div>
</div>
@endsection
