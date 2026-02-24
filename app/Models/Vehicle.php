<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vehicle extends Model
{
    protected $fillable = [
        'police_number', 'hull_number', 'chassis_number', 'engine_number',
        'commissioning_expired_date', 'category_id', 'brand', 'model',
        'year', 'last_km', 'next_service_date', 'condition_id',
        'department_id', 'photo_path', 'notes', 'nilai_aset',
        'lokasi', 'jenis', 'warna',
    ];

    protected $casts = [
        'commissioning_expired_date' => 'date',
        'next_service_date' => 'date',
        'nilai_aset' => 'decimal:2',
    ];

    // ✅ FIX UTAMA DI SINI
    public function category(): BelongsTo
    {
        return $this->belongsTo(VehicleCategory::class, 'category_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function condition(): BelongsTo
    {
        return $this->belongsTo(Condition::class);
    }

    public function scopeNeedService($query)
    {
        return $query->whereNotNull('next_service_date')
            ->where('next_service_date', '<=', now()->addDays(7));
    }
}
