<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCamposToTrabajocamposTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('trabajocampos', function (Blueprint $table) {
            $table->string('obs_general',1500)->nullable()->after('nota');
            $table->string('obs_lote',1500)->nullable()->after('nota');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('trabajocampos', function (Blueprint $table) {
            $table->dropColumn('obs_general');
            $table->dropColumn('obs_lote');
        });
    }
}
