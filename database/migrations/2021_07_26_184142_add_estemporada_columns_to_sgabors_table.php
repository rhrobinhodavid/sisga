<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEstemporadaColumnsToSgaborsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgabors', function (Blueprint $table) {
            $table->boolean('estemporada')->after('id_ciclo'); //0=partos registrado en no temporada; 1= parto registrado en temporada.
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgabors', function (Blueprint $table) {
           $table->dropColumn('estemporada');
        });
    }
}
