<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCamposToSglecaHistoricosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgleca_historicos', function (Blueprint $table) {
            $table->integer('nro_ciclo')->nullable()->after('potrero_id');
            $table->integer('nro_pesaje')->nullable()->after('potrero_id');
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
            $table->dropColumn('nro_ciclo');
            $table->dropColumn('nro_pesaje');
        });
    }
}
