<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    protected $guarded = [];

    public function attributeOptions()
    {
    	return $this->hasMany(AttributeOption::class);
    }

    public static function types()
    {
    	return [
    		'text'=>'Text',
    		'textarea'=>'Textarea',
    		'price'=>'Price',
    		'boolean'=>'Boolean',
    		'select'=>'Select',
    		'datetime'=>'DateTime'
    	]; 
    }

    public static function booleanOptions()
    {
    	return [
    		1=>'Yes',
    		0=>'No',
    	];
    }

    public static function validation()
    {
    	return [
    		'header'=>'Number',
    		'decimanl'=>'Decimal',
    		'email'=>'Email',
    		'url'=>'Url',
    	];
    }
}
