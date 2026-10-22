<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'caption',
        'hashtags',
        'ai_prompt',
        'ai_tone',
        'target_language',
        'ai_metadata',
        'platform_options',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'hashtags' => 'array',
            'ai_metadata' => 'array',
            'platform_options' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(PostSchedule::class);
    }

    public function media(): BelongsToMany
    {
        return $this->belongsToMany(Media::class)->withPivot('position')->withTimestamps()->orderByPivot('position');
    }
}
