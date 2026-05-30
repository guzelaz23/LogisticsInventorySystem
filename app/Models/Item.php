<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = 'items';
    protected $primaryKey = 'master_id';

    protected $fillable = [
        'code', 'name', 'categories_id', 'supplier_id',
        'brand', 'unit', 'min_stock', 'current_stock',
        'purchase_price', 'status',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'current_stock'  => 'integer',
        'min_stock'      => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'categories_id', 'categories_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function stockIns()
    {
        return $this->hasMany(StockIn::class, 'item_id', 'master_id');
    }

    public function stockOuts()
    {
        return $this->hasMany(StockOut::class, 'item_id', 'master_id');
    }

    public function getInventoryValueAttribute(): float
    {
        return $this->current_stock * $this->purchase_price;
    }

    public function isLowStock(): bool
    {
        return $this->current_stock > 0 && $this->current_stock <= $this->min_stock;
    }

    public function isOutOfStock(): bool
    {
        return $this->current_stock <= 0;
    }
}
