<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgAutoProductionMilksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sg_auto__production_milks', function (Blueprint $table) {
            $table->id('id');
            $table->date('fecha')->nullable();
            $table->float('cant')->nullable();
            $table->float('ltam')->nullable();
            $table->float('ltpm')->nullable();
            $table->float('ltcria')->nullable();
            $table->float('ltcria_am')->nullable();
            $table->float('ltcria_pm')->nullable();
            $table->string('destinoentrega')->nullable();
            $table->string('vaquera')->nullable(); # Lote donde que se está ordeñando
            $table->enum('status',["0","1","2"])->nullable();
            $table->float('entrada')->nullable();
            # Referencia a la tabla Tipo de Queso
            $table->integer('id_tanque')->unsigned();
            $table->foreign('id_tanque')->references('id')->on('sgtanques');

            $table->bigInteger('user_id')->unsigned();
            # Referencia a la tabla usuario
            $table->foreign('user_id')->references('id')->on('users');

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
        Schema::dropIfExists('sg_auto__production_milks');
    }
}
