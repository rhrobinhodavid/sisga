<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgqueserasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sgqueseras', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->date('fecha')->nullable();
            $table->float('lecherecibida')->nullable(); 
            $table->float('lecheprocesada')->nullable();
            $table->float('quesoproducido')->nullable(); 
            $table->float('factor')->nullable();
            $table->float('remanente')->nullable();

            # Referencia a la tabla Tipo de Queso
            $table->integer('tipoqueso_id')->unsigned();
            $table->foreign('tipoqueso_id')->references('id')->on('sgtipoquesos');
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
        Schema::dropIfExists('sgqueseras');
    }
}
