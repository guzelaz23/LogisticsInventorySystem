<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockIn extends Model
{
    protected $table = 'stock_ins';

    protected $fillable = [
        'transaction_number', 'item_id', 'supplier_id',
        'quantity', 'date', 'notes',
    ];

    protected $casts = [
        'date'     => 'date',
        'quantity' => 'integer',
    ];

    protected static function booted(): void
    {
        static::created(function (StockIn $stockIn) {
            $stockIn->item()->increment('current_stock', $stockIn->quantity);
        });

        static::deleted(function (StockIn $stockIn) {
            $stockIn->item()->decrement('current_stock', $stockIn->quantity);
        });
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'master_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
}
