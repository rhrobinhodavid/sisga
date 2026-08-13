<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnasPartoToSgautoOperationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgauto_operations', function (Blueprint $table) {
            

            $table->text('data')->nullable()->before('id_finca');
            $table->string('toropaj',50)->nullable()->after('causa');; //Toro pajuela.
            $table->string('torotemp',50)->nullable()->after('causa');;//registra la serie del toro que participa en una temporada 

            # Datos para la cria 2
            $table->string('raza_crias',50)->nullable()->after('causa');

            $table->string('obser_muerte',180)->nullable()->after('causa');
            $table->string('obser2',180)->nullable()->after('causa');
            $table->string('condi_corp2',50)->nullable()->after('causa');
            $table->string('color_pelaje2',50)->nullable()->after('causa');
            $table->boolean('sexo2')->nullable()->after('causa');
            $table->float('peso_nac2')->nullable()->after('causa');
            $table->string('cria_chipt2',20)->nullable()->after('causa');
            $table->string('cria2',50)->nullable()->after('causa');

            # Datos para la cria 1
            $table->string('condi_corp1',50)->nullable()->after('causa');
            $table->string('color_pelaje1',50)->nullable()->after('causa');
            $table->boolean('sexo1')->nullable()->after('causa');
            $table->float('peso_nac1')->nullable()->after('causa');
            $table->string('cria_chipt1',20)->nullable()->after('causa');
            $table->string('cria1',50)->nullable()->after('causa');

            $table->boolean('condi_naci')->nullable()->after('causa');
            $table->boolean('parto_morocho')->nullable()->after('causa');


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
            
            $table->dropColumn('parto_morocho');
            $table->dropColumn('condi_naci');
            
            # Cria 1
            $table->dropColumn('cria1');
            $table->dropColumn('cria_chipt1');
            $table->dropColumn('peso_nac1');
            $table->dropColumn('sexo1');
            $table->dropColumn('color_pelaje1');
            $table->dropColumn('condi_corp1');
            
            # Cria 2
            $table->dropColumn('cria2');
            $table->dropColumn('cria_chipt2');
            $table->dropColumn('peso_nac2');
            $table->dropColumn('sexo2');
            $table->dropColumn('color_pelaje2');
            $table->dropColumn('condi_corp2');
            $table->dropColumn('obser2');

            $table->dropColumn('obser_muerte');
            $table->dropColumn('raza_crias');

            $table->dropColumn('data');
            $table->dropColumn('toropaj');
            $table->dropColumn('torotemp');

        });
    }
}
