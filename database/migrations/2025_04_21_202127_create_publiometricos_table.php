<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePubliometricosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('publiometricos', function (Blueprint $table) {
            $table->id();
            $table->date('fecha')->nullable();
            $table->float('cant_lluvia')->nullable(); # Se mide en Milimetros
            $table->float('temperatura')->nullable(); # Se mide en °C
            $table->string('observacion')->nullable(); 
            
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
        Schema::dropIfExists('publiometricos');
    }
}
