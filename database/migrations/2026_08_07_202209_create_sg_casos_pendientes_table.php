<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgCasosPendientesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sg_casos_pendientes', function (Blueprint $table) {
            $table->id();
            $table->string('serie',50)->nullable();
            $table->date('fecha_reg')->nullable();
            $table->string('caso')->nullable();
            $table->string('observacion')->nullable();
            $table->string('potrero')->nullable();
            $table->enum('tipo_reg',["TC","RP"])->nullable();
            $table->boolean('status');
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
        Schema::dropIfExists('sg_casos_pendientes');
    }
}
