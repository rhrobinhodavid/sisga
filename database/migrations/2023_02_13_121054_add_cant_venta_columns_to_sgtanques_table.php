<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCantVentaColumnsToSgtanquesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgtanques', function (Blueprint $table) {
            $table->float('cant_venta')->nullable()->after('salida');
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
            $table->dropColumn('cant_venta');
        });
    }
}
