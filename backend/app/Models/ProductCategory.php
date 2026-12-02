<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    public function stores()
    {
        return $this->belongsToMany(Store::class,'store_product_category','product_category_id','store_id');
    }
}
