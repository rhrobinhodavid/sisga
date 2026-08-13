<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgAutoOutResumenMilksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sg_auto_out_resumen_milks', function (Blueprint $table) {
            $table->id();
            
            $table->date('fecha')->nullable();
            $table->string('cliente')->nullable();
            $table->enum('caso',['V','Q','O'])->nullable(); # V= Venta, Q=Queso, O=Otros
            $table->float('cant_salida')->nullable(); # Cantidad Salida marcada en los checks
            $table->float('cant_entregada')->nullable(); # Cantidad entregada al cliente
            $table->float('difmanejo')->nullable(); #Diferencia entre cantidad de salida y la entregada +-
            $table->string('resp')->nullable(); # Diferencia Manejo
            $table->string('observ',250)->nullable(); # Observacion
            $table->float('temperatura')->nullable();
            $table->enum('status',["0","1","2"])->nullable();
            
            $table->integer('id_tanque')->unsigned();
            $table->foreign('id_tanque')->references('id')->on('sgtanques');
            
            #Referencia a la tabla sgfinca
            $table->integer('id_finca')->unsigned();
            $table->foreign('id_finca')->references('id_finca')->on('sgfincas');

            $table->bigInteger('user_id')->unsigned();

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
        Schema::dropIfExists('sg_auto_out_resumen_milks');
    }
}
