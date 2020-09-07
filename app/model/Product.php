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
        return $this->hasMany(ProductImage::class)->orderBy('id','desc');
    }

    //Menghubungkan table Product dengan product_inventories relasi secara one to one
    public function productInventory()
    {
        return $this->hasOne(productInventory::class);
    }

    //Membuat relasi pada tabel Product itu sendiri dengan field parent_id sebagai penghubung nya
    public function variants()
    {
        return $this->hasMany(Product::class,'parent_id')->orderBy('price','asc');
    }

    public function parent()
    {
        return $this->belongsTo(Product::class,'parent_id');
    }

    //Membuat relasi antara tabel product dan product_attribute_values secara one to many
    public function productAttributeValues()
    {
        return $this->hasMany(ProductAttributeValue::class,'parent_product_id');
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

    public function scopeActive($query)
    {
        // return $query->where('status',1)
        //         ->where('parent_id',null)
        //         ->orderBy('created_at','desc');
        return $query->where('status',1)
                ->where('parent_id',null);
    }

    public function price_label()
    {
        return ($this->variants->count() > 0) ? $this->variants->first()->price : $this->price; 
    }

    public function configurable()
    {
        return $this->type = 'configurable';
    }

    public function simple()
    {
        return $this->type = 'simple';
    }
}
