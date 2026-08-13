<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSghistsecadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sghistsecados', function (Blueprint $table) {
            $table->id();
            $table->integer('id_serie')->unsigned();
            $table->string('serie',50)->nullable();
            $table->date('inicio_lact')->nullable();
            $table->date('fecha_secado')->nullable();
            $table->float('la305')->nullable();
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
        Schema::dropIfExists('sghistsecados');
    }
}
