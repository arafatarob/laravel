<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessHour extends Model
{
    protected $fillable = [
        'day_of_week',
        'opens_at',
        'closes_at',
        'slot_minutes',
        'capacity_per_slot',
        'is_closed',
    ];

    protected function casts(): array
    {
        return ['is_closed' => 'boolean'];
    }
}
