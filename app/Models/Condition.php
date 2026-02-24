<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Condition extends Model
{
    protected $fillable = ['name', 'description'];

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }
}
