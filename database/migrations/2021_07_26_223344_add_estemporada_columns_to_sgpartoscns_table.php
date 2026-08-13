<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEstemporadaColumnsToSgpartoscnsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgpartosncs', function (Blueprint $table) {
             $table->boolean('estemporada')->after('id_ciclo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgpartosncs', function (Blueprint $table) {
            $table->dropColumn('estemporada');
        });
    }
}
