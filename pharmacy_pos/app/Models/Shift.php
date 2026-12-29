<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $fillable = [
        'user_id', 'branch_id', 'opening_cash', 'closing_cash', 'cash_sales',
        'digital_sales', 'system_expected_cash', 'discrepancy', 'opened_at', 'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'opened_at' => 'datetime', 'closed_at' => 'datetime',
            'opening_cash' => 'decimal:2', 'closing_cash' => 'decimal:2',
            'cash_sales' => 'decimal:2', 'digital_sales' => 'decimal:2',
            'system_expected_cash' => 'decimal:2', 'discrepancy' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function transactions()
    {
        return $this->hasMany(ShiftTransaction::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
