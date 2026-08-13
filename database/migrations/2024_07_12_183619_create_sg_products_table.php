<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sg_products', function (Blueprint $table) {
            $table->id();
                $table->string('nombre')->nullable();
                $table->string('unidad')->nullable();
                $table->float('precio')->nullable();
                $table->float('stock')->nullable();    
                
                $table->bigInteger('categoria_id')->unsigned();
                $table->foreign('categoria_id')->references('id')->on('sg_categorias');

                #Referencia a la tabla sgfinca
                $table->integer('id_finca')->unsigned();
                $table->foreign('id_finca')->references('id_finca')->on('sgfincas');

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
        Schema::dropIfExists('sg_products');
    }
}
