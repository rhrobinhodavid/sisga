<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPreCulminadaColumnsToSgprenhezsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgprenhezs', function (Blueprint $table) {
            $table->boolean('pre_culminada')->nullable()->after('id_ciclo');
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
            $table->dropColumn('pre_culminada');
        });
    }
}
