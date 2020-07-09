<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ProductInventory extends Model
{
    protected $guarded = [];

    public function Product()
    {
    	return $this->belongsTo(Product::class);
    }
}
