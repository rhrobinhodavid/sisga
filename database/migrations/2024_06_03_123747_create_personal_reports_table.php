<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonalReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('personal_reports', function (Blueprint $table) {
            $table->id('id');
           
            $table->string('titulo',30)->nullable(); 
            $table->integer('finca_id')->unsigned();
            $table->bigInteger('user_id')->unsigned();
            
            # Referencia a la tabla finca
            $table->foreign('finca_id')->references('id_finca')->on('sgfincas');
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
        Schema::dropIfExists('personal_reports');
    }
}
