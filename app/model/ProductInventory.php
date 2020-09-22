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

    public static function reduceStock($productId, $qty)
    {
    	$inventory = self::where('product_id',$productId)->firstOrFail();
    	$inventory->qty = $inventory->qty - $qty;
    	//print_r($inventory->toArray());die();
    	$inventory->save();
    }
}
