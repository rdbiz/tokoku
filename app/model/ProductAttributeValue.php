<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class ProductAttributeValue extends Model
{
    protected $guarded = [];

    public function product()
    {
    	return $this->belongsTo(Product::class);
    }

    public function attribute()
    {
    	return $this->belongsTo(Attribute::class);
    }

    public static function getAttributeOptions($product, $attributeCode)
    {
    	$productVariantIDs = $product->variants->pluck('id');
        $attribute = Attribute::where('code', $attributeCode)->first();

        $attributeOptions = ProductAttributeValue::where('attribute_id', $attribute->id)
                            ->whereIn('product_id', $productVariantIDs)
                            ->get();

        return $attributeOptions;
    }
}
