<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgentregaLecrsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sgentrega_lecrs', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->float('costlt')->nullable();
            $table->boolean('entregada')->nullable();
            $table->float('ingresosbrutos')->nullable();
            $table->float('lecherecibida')->nullable();
            $table->string('destinoentrega')->nullable();
            $table->string('cliente')->nullable();
            $table->date('fecha_recibo')->nullable();
            $table->float('cant')->nullable();
            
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
        Schema::dropIfExists('sgentrega_lecrs');
    }
}
