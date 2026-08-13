<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCamposColumnsToSgtanquesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgtanques', function (Blueprint $table) {
            $table->float('capacidad')->nullable()->after('nombre');
            $table->float('entrada')->nullable()->after('capacidad');
            $table->float('salida')->nullable()->after('entrada');
            $table->float('queda')->nullable()->after('salida');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgtanques', function (Blueprint $table) {
            $table->dropColumn('capacidad');
            $table->dropColumn('entrada');
            $table->dropColumn('salida');
            $table->dropColumn('queda');
        });
    }
}
