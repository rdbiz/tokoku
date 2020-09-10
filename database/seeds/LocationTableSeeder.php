<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Kavist\RajaOngkir\Facades\RajaOngkir;

class LocationTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $daftarProvinsi = RajaOngkir::provinsi()->all();
        foreach($daftarProvinsi as $provinsi)
        {
	        	DB::table('provinces')->insert([
	        		'province_id'=>$provinsi['province_id'],
	        		'title'=>$provinsi['province']
	        	]);

	        $daftarKota = RajaOngkir::kota()->dariProvinsi($provinsi['province_id'])->get();
	        foreach($daftarKota as $kota)
	        {
	        	DB::table('cities')->insert([
	        		'province_id'=>$provinsi['province_id'],
	        		'city_id'=>$kota['city_id'],
	        		'title'=>$kota['city_name']
	        	]);
	        }

    	}
    }
}
