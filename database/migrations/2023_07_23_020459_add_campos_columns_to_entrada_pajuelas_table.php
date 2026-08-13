<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCamposColumnsToEntradaPajuelasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('entrada_pajuelas', function (Blueprint $table) {
            $table->string('costo',25)->nullable();
            $table->string('proveedor',300)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('entrada_pajuelas', function (Blueprint $table) {
            $table->dropColumn('costo');
            $table->dropColumn('proveedor');
        });
    }
}
