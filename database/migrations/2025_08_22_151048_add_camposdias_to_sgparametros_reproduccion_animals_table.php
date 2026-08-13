<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCamposdiasToSgparametrosReproduccionAnimalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgparametros_reproduccion_animals', function (Blueprint $table) {
            $table->integer('dapi')->nullable(); # Días aproximado de Parto Inicial
            $table->integer('dapf')->nullable(); # Días aproximado de Parto final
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
            $table->dropColumn('dapi');
            $table->dropColumn('dapf');
        });
    }
}
