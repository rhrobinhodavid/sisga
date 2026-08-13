<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTiempolimiteToSgparametrosReproduccionAnimalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgparametros_reproduccion_animals', function (Blueprint $table) {
            $table->integer('tiempolimite')->before('id_finca');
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
            $table->dropColumn('tiempolimite');
        });
    }
}
