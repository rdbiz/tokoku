<?php

use Illuminate\Database\Seeder;
use App\Model\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
		Product::create([
            'user_id'=>1,
			'name'=>'Kemeja Formal',
			'sku'=>'AB324234',
			'price'=>30000,
            'weight'=>30,
            'height'=>1.5,
            'length'=>5,
			'status'=>1
		]);        
    }
}
