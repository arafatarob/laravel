<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class SocialAccount extends Model
{
    protected $fillable = [
        'user_id',
        'platform',
        'account_type',
        'provider_user_id',
        'platform_account_id',
        'display_name',
        'username',
        'access_token',
        'refresh_token',
        'api_credentials',
        'scopes',
        'access_token_expires_at',
        'refresh_token_expires_at',
        'status',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'access_token' => 'encrypted',
            'refresh_token' => 'encrypted',
            'api_credentials' => 'encrypted:array',
            'scopes' => 'array',
            'access_token_expires_at' => 'datetime',
            'refresh_token_expires_at' => 'datetime',
            'metadata' => 'array',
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

    public function platformBadgeClass(): string
    {
        return match ($this->platform) {
            'facebook' => 'bg-blue-50 text-blue-600',
            'instagram' => 'bg-pink-50 text-pink-600',
            'youtube' => 'bg-red-50 text-red-600',
            'pinterest' => 'bg-rose-50 text-rose-600',
            default => 'bg-slate-100 text-slate-900',
        };
    }

    public function platformGlyph(): string
    {
        return match ($this->platform) {
            'facebook' => 'f',
            'instagram' => '◎',
            'youtube' => '▶',
            'pinterest' => 'P',
            'twitter' => '𝕏',
            default => '♪',
        };
    }
}
