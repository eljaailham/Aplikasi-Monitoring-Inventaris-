<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AtkCategory extends Model
{
    protected $fillable = ['nama', 'keterangan'];

    public function items(): HasMany
    {
        return $this->hasMany(AtkItem::class, 'kategori_id');
    }
}
