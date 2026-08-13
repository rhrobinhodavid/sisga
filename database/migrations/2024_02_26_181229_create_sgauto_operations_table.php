<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgautoOperationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sgauto_operations', function (Blueprint $table) {
            $table->id('id');
            $table->string('caso_tipo',5)->nullable();
            $table->date('fecha')->nullable();
            $table->integer('peso')->nullable();
            $table->integer('mesespre')->nullable();

            $table->integer('id_serie')->unsigned();
            $table->string('serie',50)->notnull();
            $table->string('chipt_id',20)->nullable();
            $table->string('codmadre',50)->nullable();
            $table->string('lote')->nullable();
            
            $table->integer('finca_id')->unsigned();
            
            $table->enum('status',["0","1","2"])->nullable();
            
            $table->bigInteger('user_id')->unsigned();

            # Hace referencia a la tabla sganims a través de nuero de serie 
            $table->foreign('id_serie')->references('id')->on('sganims');

            # Referencia a la tabla finca
            $table->foreign('finca_id')->references('id_finca')->on('sgfincas');

            # Referencia a la tabla usuario
            $table->foreign('user_id')->references('id')->on('users');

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
        Schema::dropIfExists('sgauto_operations');
    }
}
