<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAttributeRelationInProductAttributeValuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_attribute_values', function (Blueprint $table) {
            //Mengubah status relasi onDelete('cascade') antara tabel products_attribute_values dan attributes menjadi relasi foreign key biasa tanpa status onDelete('cascade');
            //Untuk melakukanya maka hapus relasi attribute_id sebelumnya dan membuat lagi relasi attribute_id yang baru; 
            $table->dropForeign('product_attribute_values_attribute_id_foreign');
            $table->foreign('attribute_id')->references('id')->on('attributes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_attribute_values', function (Blueprint $table) {
            $table->dropForeign('product_attribute_values_attribute_id_foreign');
            $table->foreign('attribute_id')->references('id')->on('attributes')->onDelete('cascade');
        });
    }
}
