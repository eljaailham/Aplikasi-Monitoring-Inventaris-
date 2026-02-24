<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AtkTransaction extends Model
{
    protected $fillable = [
        'item_id', 'tipe', 'jumlah', 'tanggal', 'peminjam',
        'departemen', 'keterangan', 'user_id'
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(AtkItem::class, 'item_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getTipeBadgeAttribute(): string
    {
        return match($this->tipe) {
            'masuk' => '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Masuk</span>',
            'keluar' => '<span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">Keluar</span>',
            'pinjam' => '<span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">Pinjam</span>',
            'kembali' => '<span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">Kembali</span>',
            default => '<span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">-</span>',
        };
    }
}
