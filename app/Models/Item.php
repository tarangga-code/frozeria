<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
    'category_id', 'name', 'photo', 'stock', 'min_stock', 
    'unit', 'price', 'purchase_price', 'weight', 'storage_location', 'description'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}