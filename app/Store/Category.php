<?php

namespace App\Store;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;

abstract class Category extends Model
{
    protected $fillable = [
        'state',
        'title',
        'description',
        'slug',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'category_product', 'category_id', 'product_id');
    }
}
