<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'invoice_no', 'user_id', 'branch_id', 'customer_name', 'customer_phone',
        'prescription_image', 'subtotal', 'discount', 'tax', 'grand_total',
        'payment_type', 'paid_amount', 'change_amount', 'shift_id',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2', 'discount' => 'decimal:2', 'tax' => 'decimal:2',
            'grand_total' => 'decimal:2', 'paid_amount' => 'decimal:2',
            'change_amount' => 'decimal:2', 'created_at' => 'datetime',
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

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }
}
