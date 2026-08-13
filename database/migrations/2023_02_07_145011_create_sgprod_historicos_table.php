<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgprodHistoricosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sgprod_historicos', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('serie');
            $table->date('fecap')->nullable();
            $table->date('fecas')->nullable();
            $table->date('fecpo')->nullable();
            $table->date('fecfo')->nullable();
            $table->float('prolt')->nullable();
            $table->float('prom')->nullable();
            $table->integer('dialac')->nullable();
            $table->integer('diaord')->nullable();
            $table->date('fecser')->nullable();
            $table->string('serie_cria')->nullable();
            $table->boolean('sexo')->nullable();
            $table->string('toropaj')->nullable();
            $table->string('nomi')->nullable();
            $table->date('fregp')->nullable();
            $table->integer('intdiaabi')->nullable();            
            $table->integer('intestpar')->nullable();            
            $table->float('peso_prenez')->nullable();            
            $table->integer('mesesprenada')->nullable();
            $table->string('metodo')->nullable();
            $table->date('fepre')->nullable();
            $table->string('torotemp')->nullable();            

            $table->boolean('activo')->nullable(); # Activo = 1 no Activo = 0
            $table->boolean('historia')->nullable(); # yes/no
            $table->string('nciclo')->nullable(); 

            #Referecnia a la tabla Sganims
            $table->integer('id_serie')->unsigned();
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
        Schema::dropIfExists('sgprod_historicos');
    }
}
