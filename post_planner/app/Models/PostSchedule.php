<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class PostSchedule extends Model
{
    protected $fillable = [
        'post_id',
        'social_account_id',
        'scheduled_at',
        'status',
        'attempts',
        'max_attempts',
        'provider_post_id',
        'queue_job_id',
        'queued_at',
        'published_at',
        'last_error',
        'provider_response',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'queued_at' => 'datetime',
            'published_at' => 'datetime',
            'attempts' => 'integer',
            'max_attempts' => 'integer',
            'provider_response' => 'array',
        ];
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function socialAccount(): BelongsTo
    {
        return $this->belongsTo(SocialAccount::class);
    }
}
