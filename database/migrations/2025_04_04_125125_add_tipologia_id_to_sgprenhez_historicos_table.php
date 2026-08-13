<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipologiaIdToSgprenhezHistoricosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgprenhez_historicos', function (Blueprint $table) {
             $table->integer('tipologia_id')->nullable()->after('tempid');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgprenhez_historicos', function (Blueprint $table) {
            $table->dropColumn('tipologia_id');
        });
    }
}
