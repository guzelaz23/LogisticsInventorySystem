<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'categories_id';

    protected $fillable = ['code', 'name', 'description', 'status'];

    public function items()
    {
        return $this->hasMany(Item::class, 'categories_id', 'categories_id');
    }
}
