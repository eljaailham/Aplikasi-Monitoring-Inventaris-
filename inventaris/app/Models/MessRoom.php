<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MessRoom extends Model
{
    protected $fillable = [
        'no_kamar', 'gedung', 'lantai', 'kapasitas', 'status',
        'fasilitas', 'last_maintenance', 'kategori_id', 'keterangan'
    ];

    protected $casts = [
        'last_maintenance' => 'date',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(MessCategory::class, 'kategori_id');
    }

    public function occupants(): HasMany
    {
        return $this->hasMany(MessOccupant::class, 'room_id');
    }

    public function activeOccupants(): HasMany
    {
        return $this->hasMany(MessOccupant::class, 'room_id')->where('status', 'active');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'kosong' => '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Kosong</span>',
            'terisi' => '<span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">Terisi</span>',
            'maintenance' => '<span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">Maintenance</span>',
            default => '<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">-</span>',
        };
    }

    public function updateStatus(): void
    {
        if ($this->status !== 'maintenance') {
            $activeCount = $this->activeOccupants()->count();
            $this->status = $activeCount > 0 ? 'terisi' : 'kosong';
            $this->save();
        }
    }
}
