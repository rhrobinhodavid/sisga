<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddParametroslecheToSgparametrosReproduccionLechesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgparametros_reproduccion_leches', function (Blueprint $table) {
           $table->integer('t_regprenez')->nullable()->after('produccionideal');
           $table->integer('t_servicio')->nullable()->after('produccionideal');
           $table->integer('t_descanso')->nullable()->after('produccionideal');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgparametros_reproduccion_leches', function (Blueprint $table) {
            $table->dropColumn('t_regprenez');
            $table->dropColumn('t_servicio');
            $table->dropColumn('t_descanso');
        });
    }
}
