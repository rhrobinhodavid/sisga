<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgMangasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sg_mangas', function (Blueprint $table) {
           
            $table->engine = 'InnoDB';
            $table->id();
            $table->integer('id_serie')->unsigned();
            $table->string('serie',50);
            $table->bigInteger('chipt_id')->nullable();
            $table->boolean('sexo');
            $table->string('tipo',50); 

            $table->integer('id_tc')->unsigned();
            $table->foreign('id_tc')->references('id')->on('trabajocampos');
            //Hace referencia a la tabla sganims a través de nuero de serie 
            $table->foreign('id_serie')->references('id')->on('sganims');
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
        Schema::dropIfExists('sg_mangas');
    }
}
