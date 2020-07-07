<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            //$table->integer('user_id')->unsigned();
            $table->foreignId('user_id')->references('id')->on('users');
            $table->string('sku');
            $table->string('name');
            $table->decimal('price',8,2);
            $table->decimal('weight',5,2);
            $table->decimal('height',5,2);
            $table->decimal('length',8,2);
            $table->text('description')->nullable();
            $table->text('short_description')->nullable();
            $table->integer('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
}
