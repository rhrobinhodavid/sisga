<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgTrasladoProductosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sg_traslado_productos', function (Blueprint $table) {
            $table->id('id');
            
            $table->string('producto')->notnull();
            $table->date('fechtraslado'); //indica la fecha de salida
            $table->string('procede',180)->nullable();
            $table->string('destino',180)->nullable();
            $table->float('cant')->nullable();
            $table->string('obser',300)->nullable();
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
        Schema::dropIfExists('sg_traslado_productos');
    }
}
