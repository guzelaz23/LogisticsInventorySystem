<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['code', 'name', 'contact_person', 'phone', 'email', 'address'];

    public function items()
    {
        return $this->hasMany(Item::class, 'supplier_id');
    }

    public function stockIns()
    {
        return $this->hasMany(StockIn::class, 'supplier_id');
    }
}
