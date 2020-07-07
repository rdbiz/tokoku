<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    public function user()
    {
    	return $this->belongsTo('\App\Model\User');
    }

    public function category()
    {
    	return $this->belongsToMany(Category::class,'product_categories');
    }

    public function productImage()
    {
        return $this->hasMany(ProductImage::class);
    }

    public static function status()
    {
    	return 
    	[
    		'0'=>'draft',
    		'1'=>'active',
    		'2'=>'inactive'
    	];
    }
}
