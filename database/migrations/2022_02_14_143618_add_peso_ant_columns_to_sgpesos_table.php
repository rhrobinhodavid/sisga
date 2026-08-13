<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPesoAntColumnsToSgpesosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgpesos', function (Blueprint $table) {
            $table->float('peso_ant')->nullable()->after('peso'); #Peso Actual
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgpesos', function (Blueprint $table) {
            $table->dropColumn('peso_ant');
        });
    }
}
