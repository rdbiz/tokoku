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

    //Menghubungkan table Product dengan product_inventories relasi secara one to one
    public function productInventory()
    {
        return $this->hasOne(productInventory::class);
    }

    //Membuat relasi pada tabel Product itu sendiri dengan field parent_id sebagai penghubung nya
    public function variants()
    {
        return $this->hasMany(Product::class,'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(Product::class,'parent_id');
    }

    //Membuat relasi antara tabel product dan product_attribute_values secara one to many
    public function productAttributeValues()
    {
        return $this->hasMany(ProductAttributeValue::class);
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

    public function getStatus()
    {
        $statuses = self::status();
        return isset($this->status) ? $statuses[$this->status] : null; 
    }

    public static function types()
    {
        return [
            'simple'=>'Simple',
            'configurable'=>'Configurable'
        ];
    }
}
