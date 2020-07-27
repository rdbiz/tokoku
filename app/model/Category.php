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

    public static function childIds($parentId = 0)
    {
        $categories = Category::select('id','name','parent_id')->where('parent_id',$parentId)->get()->toArray();

        $childIds = [];

        if (!empty($categories)) {
            foreach ($categories as $category) {
                $childIds[] = $category['id'];
                $childIds = array_merge($childIds, Category::childIds($category['id']));
            }
        }

        return $childIds;
    }
}
