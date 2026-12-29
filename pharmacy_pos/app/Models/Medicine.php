<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medicine extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id', 'manufacturer_id', 'brand_name', 'generic_name', 'dosage_form',
        'strength', 'rack_no', 'reorder_level', 'barcode', 'is_prescription_required', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_prescription_required' => 'boolean', 'is_active' => 'boolean'];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function manufacturer()
    {
        return $this->belongsTo(Manufacturer::class);
    }

    public function batches()
    {
        return $this->hasMany(Batch::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function getAvailableStockAttribute(): float
    {
        return (float) $this->batches()->where('stock_qty', '>', 0)
            ->where('expiry_date', '>', now()->toDateString())->sum('stock_qty');
    }
}
