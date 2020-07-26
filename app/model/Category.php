<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
//suse App\Model\Product;

class Category extends Model
{
    protected $guarded = [];

    public function child()
    {
    	return $this->hasMany('App\Model\Category','parent_id');
    }

    public function parent()
    {
    	return $this->belongsTo('App\Model\Category','parent_id');
    }

    public function product()
    {
    	return $this->belongsToMany(Product::class,'product_categories');
    }

    public static function scopeParentCategories($query)
    {
        return $query->where('parent_id',0);
    }
}
