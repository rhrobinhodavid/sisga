<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCondiNaci2ToSgautoOperationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgauto_operations', function (Blueprint $table) {
           
            $table->boolean('condi_naci2')->nullable()->after('cria2');
           
            $table->boolean('estemporada')->nullable()->after('toropaj');
            $table->date('fecser')->nullable()->after('toropaj');//fecha apróximada de parto.
            $table->date('fepre')->nullable()->after('toropaj'); //indica la fecha de preñez.
            $table->date('fecas')->nullable()->after('toropaj');//Fecha apróximada de secado.
            $table->date('fecap')->nullable()->after('toropaj');//fecha apróximada de parto.
            $table->string('resp',50)->nullable()->after('toropaj');
            $table->integer('id_ciclo')->nullable()->after('toropaj'); 

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgauto_operations', function (Blueprint $table) {
            
            $table->dropColumn('condi_naci2');

            $table->dropColumn('fecser');
            $table->dropColumn('fepre');
            $table->dropColumn('fecas');
            $table->dropColumn('fecap');

            $table->dropColumn('estemporada');
            $table->dropColumn('resp');
            $table->dropColumn('id_ciclo');

        });
    }
}
