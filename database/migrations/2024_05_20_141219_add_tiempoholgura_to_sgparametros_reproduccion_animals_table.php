<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTiempoholguraToSgparametrosReproduccionAnimalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgparametros_reproduccion_animals', function (Blueprint $table) {
            # Define el tiempo suficiente en días para la estimación de padre (s) segun la fecha real de prenez.
            $table->integer('tiempoholgura')->nullable()->before('id_finca');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgparametros_reproduccion_animals', function (Blueprint $table) {
            $table->dropColumn('tiempoholgura');
        });
    }
}
