<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceSession extends Model
{
    protected $fillable = [
        'client_id',
        'service_id',
        'booking_id',
        'session_number',
        'completed_at',
        'next_due_on',
        'gap_days_used',
        'gap_override_reason',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
            'next_due_on' => 'date',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
