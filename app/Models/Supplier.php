<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $fillable = ['nama', 'kontak', 'alamat', 'email', 'status'];

    public function atkItems(): HasMany
    {
        return $this->hasMany(AtkItem::class, 'supplier_id');
    }
}
