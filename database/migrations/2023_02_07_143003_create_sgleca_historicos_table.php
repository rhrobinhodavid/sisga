<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSglecaHistoricosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sgleca_historicos', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('serie');
            $table->date('fecha')->nullable();
            $table->float('lt_am')->nullable();
            $table->float('lt_pm')->nullable();
            $table->integer('difdia')->nullable();
            $table->float('lactancia_parcial')->nullable();
            $table->float('lactancia_acumulada')->nullable();

            $table->integer('dias_acumulado')->nullable();
            $table->float('prom_acumulados')->nullable();      
            $table->float('lactancia_ajustada')->nullable();
            $table->float('lactancia_estimada')->nullable();      
            $table->float('indice_lechero')->nullable();
            $table->float('indice_lechero_ajustado')->nullable();
            $table->boolean('pario')->nullable();
            $table->float('lttotal')->nullable();
            $table->boolean('historia')->nullable();
            $table->string('n_ciclo')->nullable();

            $table->boolean('activo')->nullable(); # Activo = 1 no Activo = 0
            
            #Referecnia a la tabla Sganims
            $table->integer('id_serie')->unsigned();
            $table->foreign('id_serie')->references('id')->on('sganims');

            # Referencia a la tabla Tipo de Queso
            $table->integer('lote_id')->unsigned();
            $table->foreign('lote_id')->references('id_lote')->on('sglotes');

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
        Schema::dropIfExists('sgleca_historicos');
    }
}
