<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessOccupant extends Model
{
    protected $fillable = [
        'room_id', 'karyawan_nama', 'nik', 'jabatan', 'departemen',
        'no_hp', 'checkin_date', 'checkout_date', 'status', 'keterangan'
    ];

    protected $casts = [
        'checkin_date' => 'date',
        'checkout_date' => 'date',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(MessRoom::class, 'room_id');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'active' => '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Aktif</span>',
            'checkout' => '<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">Checkout</span>',
            default => '<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">-</span>',
        };
    }

    public function checkout(): void
    {
        $this->update([
            'status' => 'checkout',
            'checkout_date' => now()
        ]);
        $this->room->updateStatus();
    }
}
