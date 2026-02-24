<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessOccupant extends Model
{
    protected $fillable = [
        'room_id', 'category_id', 'sn', 'employee_name', 'department_id',
        'position', 'phone_number', 'poh', 'entry_date', 'checkout_date', 'status', 'notes'
    ];

    protected $casts = [
        'entry_date' => 'date',
        'checkout_date' => 'date',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(MessRoom::class, 'room_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MessCategory::class, 'category_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
    public function checkout()
    {
        $this->update([
            'status' => 'checkout',
            'checkout_date' => now(),
        ]);
        
        if ($this->room) {
            $this->room->updateStatus();
        }
    }
}
