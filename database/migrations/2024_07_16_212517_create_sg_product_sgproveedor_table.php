<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgProductSgproveedorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sg_product_sgproveedor', function (Blueprint $table) {
            $table->id();

            $table->foreignId('proveedor_id')->references('id')->on('sgproveedors')->onDelete('cascade');
            $table->foreignId('product_id')->references('id')->on('sg_products')->onDelete('cascade');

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
        Schema::dropIfExists('sg_product_sgproveedor');
    }
}
