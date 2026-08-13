<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdaIepToNameDetalleTrabajoCampos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('detalle_trabajo_campos', function (Blueprint $table) {
            $table->integer('ida')->nullable();//Intervalo de Dias abiertos.
            $table->integer('iep')->nullable();//Intervalo entre partos.
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('detalle_trabajo_campos', function (Blueprint $table) {
            $table->dropColumn('ida');
            $table->dropColumn('iep');
        });
    }
}
