<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MessCategory extends Model
{
    protected $fillable = ['nama', 'keterangan'];

    public function rooms(): HasMany
    {
        return $this->hasMany(MessRoom::class, 'kategori_id');
    }
}
