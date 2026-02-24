<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AtkItem extends Model
{
    protected $fillable = [
        'kode_barang', 'nama', 'kategori_id', 'satuan', 'stok', 'min_stok',
        'harga_satuan', 'lokasi_penyimpanan', 'expired_date', 'supplier_id',
        'keterangan', 'foto'
    ];

    protected $casts = [
        'expired_date' => 'date',
        'harga_satuan' => 'decimal:2',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(AtkCategory::class, 'kategori_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(AtkTransaction::class, 'item_id');
    }

    public function isLowStock(): bool
    {
        return $this->stok <= $this->min_stok;
    }

    public function getStokBadgeAttribute(): string
    {
        if ($this->stok == 0) {
            return '<span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">Habis</span>';
        } elseif ($this->isLowStock()) {
            return '<span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">Rendah</span>';
        }
        return '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Aman</span>';
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('stok', '<=', 'min_stok');
    }
}
