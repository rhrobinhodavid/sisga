<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSglecrsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sglecrs', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->date('fecha')->nullable();
            $table->float('cant')->nullable();
            $table->float('costlt')->nullable();
            $table->float('ltam')->nullable();
            $table->float('ltpm')->nullable();
            $table->float('prom_animales_dia')->nullable();
            $table->float('lecheporanimal')->nullable();
            $table->float('perdida')->nullable();
            $table->float('porc_perdida')->nullable();
            $table->float('perdida_animal')->nullable();
            $table->float('perdida_dia')->nullable();
            $table->integer('animales_ordenho')->nullable();
            $table->boolean('entregada')->nullable();
            $table->float('lecherecibida')->nullable();
            $table->string('destinoentrega')->nullable();
            $table->float('porc_perdida_animal')->nullable();
            $table->string('cliente')->nullable();
            $table->date('fecha_recibo')->nullable();
            $table->integer('vaquera')->nullable(); # Lote donde que se está ordeñando
        
            $table->float('temperatura')->nullable();
            $table->float('Ph')->nullable();
            $table->float('cant_grasa')->nullable();

            # Referencia a la tabla Tipo de Queso
            $table->integer('id_tanque')->unsigned();
            $table->foreign('id_tanque')->references('id')->on('sgtanques');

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
        Schema::dropIfExists('sglecrs');
    }
}
