<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Shift;
use App\Models\ShiftTransaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ShiftService
{
    public function open(User $user, float $openingCash): Shift
    {
        return DB::transaction(function () use ($user, $openingCash) {
            User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            if (Shift::query()->where('user_id', $user->id)->whereNull('closed_at')->exists()) {
                throw ValidationException::withMessages(['shift' => ['You already have an open shift.']]);
            }

            $shift = Shift::create([
                'user_id' => $user->id,
                'branch_id' => $user->branch_id,
                'opening_cash' => $openingCash,
                'opened_at' => now(),
            ]);
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'shift.opened',
                'auditable_type' => Shift::class,
                'auditable_id' => $shift->id,
                'metadata' => ['opening_cash' => $openingCash],
                'ip_address' => request()->ip(),
            ]);

            return $shift;
        }, attempts: 3);
    }

    public function recordCashMovement(Shift $shift, User $user, string $type, float $amount, string $reason): ShiftTransaction
    {
        return DB::transaction(function () use ($shift, $user, $type, $amount, $reason) {
            $locked = Shift::query()->whereKey($shift->id)->lockForUpdate()->firstOrFail();
            if ($locked->user_id !== $user->id || $locked->closed_at !== null) {
                throw ValidationException::withMessages(['shift' => ['An active shift owned by you is required.']]);
            }

            if ($type === 'cash_out') {
                $cashIn = $locked->transactions()->where('type', 'cash_in')->sum('amount');
                $cashOut = $locked->transactions()->where('type', 'cash_out')->sum('amount');
                $available = (float) $locked->opening_cash + (float) $locked->cash_sales + (float) $cashIn - (float) $cashOut;
                if ($amount > $available) {
                    throw ValidationException::withMessages(['amount' => ['Cash out exceeds the cash currently available in this shift.']]);
                }
            }

            $movement = ShiftTransaction::create([
                'shift_id' => $locked->id,
                'user_id' => $user->id,
                'type' => $type,
                'amount' => $amount,
                'reason' => $reason,
            ]);
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'shift.'.$type,
                'auditable_type' => Shift::class,
                'auditable_id' => $locked->id,
                'metadata' => ['amount' => $amount, 'reason' => $reason],
                'ip_address' => request()->ip(),
            ]);

            return $movement;
        }, attempts: 3);
    }

    public function close(Shift $shift, User $user, float $closingCash): Shift
    {
        return DB::transaction(function () use ($shift, $user, $closingCash) {
            $locked = Shift::query()->whereKey($shift->id)->lockForUpdate()->firstOrFail();
            if ($locked->user_id !== $user->id || $locked->closed_at !== null) {
                throw ValidationException::withMessages(['shift' => ['An active shift owned by you is required.']]);
            }

            $cashIn = (float) $locked->transactions()->where('type', 'cash_in')->sum('amount');
            $cashOut = (float) $locked->transactions()->where('type', 'cash_out')->sum('amount');
            $expected = (float) $locked->opening_cash + (float) $locked->cash_sales + $cashIn - $cashOut;
            $locked->update([
                'closing_cash' => $closingCash,
                'system_expected_cash' => $expected,
                'discrepancy' => $closingCash - $expected,
                'closed_at' => now(),
            ]);
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'shift.closed',
                'auditable_type' => Shift::class,
                'auditable_id' => $locked->id,
                'metadata' => [
                    'expected_cash' => $expected,
                    'closing_cash' => $closingCash,
                    'discrepancy' => $closingCash - $expected,
                ],
                'ip_address' => request()->ip(),
            ]);

            return $locked->load('transactions');
        }, attempts: 3);
    }
}
