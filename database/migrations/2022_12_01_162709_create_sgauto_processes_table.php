<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgautoProcessesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sgauto_processes', function (Blueprint $table) {
            $table->id('id');
            $table->string('caso_tipo',3)->nullable();
            $table->date('fecha')->nullable();
            $table->integer('peso')->nullable();
            $table->integer('mesespre')->nullable();

            $table->string('serie',50)->notnull();
            $table->string('codmadre',50)->nullable();
            $table->string('lote')->nullable();
            $table->integer('id_serie')->unsigned();
            $table->integer('tc_id')->unsigned();
            $table->integer('finca_id')->unsigned();
            $table->string('observacion')->nullable();
            $table->boolean('status')->notnull();
            
            # Hace referencia a la tabla sganims a través de nuero de serie 
            $table->foreign('id_serie')->references('id')->on('sganims');

            # Hace referencia a la tabla trabajo de campo
            $table->foreign('tc_id')->references('id')->on('trabajocampos');

            # Referencia a la tabla finca
            $table->foreign('finca_id')->references('id_finca')->on('sgfincas');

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
        Schema::dropIfExists('sgauto_processes');
    }
}
