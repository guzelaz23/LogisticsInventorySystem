<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOut extends Model
{
    protected $table = 'stock_outs';

    protected $fillable = [
        'transaction_number', 'item_id', 'branch_id',
        'quantity', 'date', 'requester', 'notes',
    ];

    protected $casts = [
        'date'     => 'date',
        'quantity' => 'integer',
    ];

    protected static function booted(): void
    {
        static::created(function (StockOut $stockOut) {
            $stockOut->item()->decrement('current_stock', $stockOut->quantity);
        });

        static::deleted(function (StockOut $stockOut) {
            $stockOut->item()->increment('current_stock', $stockOut->quantity);
        });
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id', 'master_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
}
