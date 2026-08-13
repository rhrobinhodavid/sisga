<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeSgprenhezHistoricosMesespreDatatype extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgprenhez_historicos', function (Blueprint $table) {
            DB::statement("ALTER TABLE sgprenhez_historicos MODIFY mesespre float  NULL;");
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
            DB::statement("ALTER TABLE sgprenhez_historicos MODIFY mesespre integer  NULL;");
        });
    }
}
