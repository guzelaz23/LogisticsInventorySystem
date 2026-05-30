<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = ['name', 'city', 'address'];

    public function stockOuts()
    {
        return $this->hasMany(StockOut::class, 'branch_id');
    }
}
