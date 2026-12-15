<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/','HomeController@index');
// Route::get('/shop',function()
// {
// 	return view('themes.ezone.products.index');
// });
Route::get('/product','ProductController@index');
Route::get('/product/{slug}','ProductController@show');

Route::get('/carts','CartController@index');
Route::get('/carts/remove/{cart}','CartController@destroy');
Route::post('/carts','CartController@store');
Route::post('/carts/update','CartController@update');

Route::get('/orders/checkout', 'OrderController@checkout');
Route::post('/orders/checkout', 'OrderController@doCheckout');
Route::post('/orders/shipping-cost', 'OrderController@shippingCost');
Route::post('/orders/set-shipping', 'OrderController@setShipping');
Route::get('/orders/received/{orderID}', 'OrderController@received');
Route::get('/orders/invoice', 'OrderController@invoice');
//Route::get('/orders/{id}/cities', 'OrderController@cities');
Route::get('/orders/cities', 'OrderController@cities');

Route::post('payments/notification', 'PaymentController@notification');
Route::get('payments/completed', 'PaymentController@completed');
Route::get('payments/failed', 'PaymentController@failed');
Route::get('payments/unfinish', 'PaymentController@unfinish');

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
Route::group([
'namespace'=>'Admin','prefix'=>'admin','middleware'=>['auth']],function()
{
	Route::get('/dashboard','DashboardController@index');
	Route::resource('/categories','CategoryController');
	Route::resource('/products','ProductController');
	Route::get('/products/{product}/image','ProductController@image');
	Route::get('/products/{product}/add-image','ProductController@addImage')->name('products.addimage');
	Route::post('/products/{product}/add-image','ProductController@uploadImage');
	Route::delete('/products/{product}/delete','ProductController@imageDelete');
	//Route::get('/products/{product}/delete','ProductController@imageDelete');
	Route::resource('/attributes','AttributeController');
	Route::get('/attributes/{attributeId}/options','AttributeController@option')->name('attributes.options');
	Route::post('/attributes/{attributeId}/storeOptions','AttributeController@storeOption');
	Route::get('/attributes/{attributeId}/editOptions','AttributeController@editOption')->name('attributes.edit_option');
	Route::patch('/attributes/{attributeId}/updateOptions','AttributeController@updateOption');
	Route::delete('/attributes/{attributeId}/deleteOptions','AttributeController@deleteOption');
	Route::resource('/users','UserController');
	Route::resource('/roles','RoleController');
});
// Route::get('/admin/users/{user}/edit','admin\UserController@edit')->middleware('auth')->middleware('can:update,user');
// Route::patch('/admin/users/{user}','admin\UserController@update')->middleware('auth')->middleware('can:update,user');
// Route::delete('/admin/users/{user}','admin\UserController@destroy')->middleware('auth')->middleware('can:delete,user');
