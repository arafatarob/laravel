<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Batch extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'medicine_id', 'branch_id', 'supplier_id', 'batch_no', 'purchase_rate', 'mrp',
        'expiry_date', 'stock_qty', 'alert_days', 'is_quarantined',
    ];

    protected function casts(): array
    {
        return [
            'expiry_date' => 'date',
            'purchase_rate' => 'decimal:4',
            'mrp' => 'decimal:4',
            'stock_qty' => 'decimal:3',
            'is_quarantined' => 'boolean',
        ];
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }
}
