<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'category',
        'slug',
        'name',
        'name_bn',
        'description_bn',
        'price_bdt',
        'duration_minutes',
        'recommended_sessions',
        'gap_days',
        'session_gaps',
        'is_active',
        'is_demo_price',
    ];

    protected function casts(): array
    {
        return [
            'session_gaps' => 'array',
            'is_active' => 'boolean',
            'is_demo_price' => 'boolean',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(ServiceSession::class);
    }

    public function gapForSession(int $sessionNumber): ?int
    {
        return $this->session_gaps[$sessionNumber] ?? $this->gap_days;
    }
}
