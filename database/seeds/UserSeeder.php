<?php

use Illuminate\Database\Seeder;
use App\Model\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = [
        	'name'=>'Admin',
    		'email'=>'admin@example.com',
    		'password'=>Hash::make('admin'),
    		'created_at'=>now(),
    		'updated_at'=>now()];
    	if (!User::where('email',$admin['email'])->exists()) {
    		User::create($admin);
    	}
    }
}
