<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\StockMovement;
use App\Models\User;

class StockMovementService
{
    public function record(Batch $batch, string $type, float $quantity, ?User $user = null, ?string $reference = null, ?string $notes = null): StockMovement
    {
        return StockMovement::create([
            'batch_id' => $batch->id,
            'user_id' => $user?->id,
            'type' => $type,
            'quantity' => $quantity,
            'reference' => $reference,
            'notes' => $notes,
        ]);
    }
}
