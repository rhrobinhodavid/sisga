<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveColumnasFromSglecaHistoricosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgleca_historicos', function (Blueprint $table) {
            
            $table->dropColumn('lactancia_parcial');
            $table->dropColumn('prom_acumulados');
            $table->dropColumn('lactancia_ajustada');
            $table->dropColumn('indice_lechero');
            $table->dropColumn('indice_lechero_ajustado');
            $table->dropColumn('pario');
            $table->dropColumn('patologia');
            $table->dropColumn('kg');
            $table->dropColumn('n_ciclo');
            $table->dropColumn('historia');
 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgleca_historicos', function (Blueprint $table) {

            $table->float('lactancia_parcial')->nullable();
            $table->float('prom_acumulados')->nullable();
            $table->float('lactancia_ajustada')->nullable();
            $table->float('indice_lechero')->nullable();
            $table->float('indice_lechero_ajustado')->nullable();
            $table->boolean('pario')->nullable();
            $table->string('patologia')->nullable();
            $table->float('kg')->nullable();
            $table->integer('n_ciclo')->nullable();
            $table->boolean('historia')->nullable();
        });
    }
}
