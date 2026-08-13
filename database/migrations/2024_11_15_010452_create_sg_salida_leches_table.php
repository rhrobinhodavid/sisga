<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgSalidaLechesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sg_salida_leches', function (Blueprint $table) {
            
            $table->id('id');
            $table->date('fecha')->nullable();
            $table->float('cant_salida')->nullable();
           # $table->float('cant_entregada')->nullable();
            $table->string('cliente')->nullable();
            $table->enum('caso',['V','Q','O'])->nullable(); # V= Venta, Q=Queso, O=Otros
           # $table->float('difmanejo')->nullable(); # Diferencia Manejo
            $table->string('resp')->nullable(); # Diferencia Manejo

            $table->float('ltam')->nullable(); 
            $table->float('ltpm')->nullable(); 
            
            $table->date('fecha_prod')->nullable();

            $table->string('observ',250)->nullable(); # Observacion

            $table->integer('id_tanque')->unsigned();
            $table->foreign('id_tanque')->references('id')->on('sgtanques');

            #Referencia a la tabla sgfinca
            $table->integer('id_finca')->unsigned();
            $table->foreign('id_finca')->references('id_finca')->on('sgfincas');


            $table->bigInteger('user_id')->unsigned();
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
        Schema::dropIfExists('sg_salida_leches');
    }
}
