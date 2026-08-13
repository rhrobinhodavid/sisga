<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipologiaIdToSgprenhezsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgprenhezs', function (Blueprint $table) {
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
        Schema::table('sgprenhezs', function (Blueprint $table) {
            $table->dropColumn('tipologia_id');
        });
    }
}
