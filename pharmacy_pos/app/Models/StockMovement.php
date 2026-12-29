<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = ['batch_id', 'user_id', 'type', 'quantity', 'reference', 'notes'];

    protected function casts(): array
    {
        return ['quantity' => 'decimal:3'];
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }
}
