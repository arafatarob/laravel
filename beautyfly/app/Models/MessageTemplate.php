<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageTemplate extends Model
{
    protected $fillable = ['event', 'channel', 'body_bn', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
