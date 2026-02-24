<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vehicle extends Model
{
    protected $fillable = [
        'no_polisi', 'vin', 'jenis', 'merk', 'model', 'tahun', 'warna',
        'km_terakhir', 'servis_next', 'kondisi', 'nilai_aset', 'pic',
        'lokasi', 'kategori_id', 'keterangan', 'foto'
    ];

    protected $casts = [
        'servis_next' => 'date',
        'nilai_aset' => 'decimal:2',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(VehicleCategory::class, 'kategori_id');
    }

    public function getKondisiBadgeAttribute(): string
    {
        return match($this->kondisi) {
            'baik' => '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Baik</span>',
            'rusak_ringan' => '<span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">Rusak Ringan</span>',
            'rusak_berat' => '<span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">Rusak Berat</span>',
            default => '<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">-</span>',
        };
    }

    public function scopeNeedService($query)
    {
        return $query->whereNotNull('servis_next')
            ->where('servis_next', '<=', now()->addDays(7));
    }
}
