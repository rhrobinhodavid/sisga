<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEstemporadaColumnsToSgservHistoricosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgserv_historicos', function (Blueprint $table) {
            $table->boolean('estemporada')->after('id_tipologia'); //0=servicios registrado en no temporada; 1= servicios registrado en temporada.
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgserv_historicos', function (Blueprint $table) {
            $table->dropColumn('estemporada');
        });
    }
}
