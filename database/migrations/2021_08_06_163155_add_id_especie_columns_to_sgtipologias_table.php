<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdEspecieColumnsToSgtipologiasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgtipologias', function (Blueprint $table) {
            $table->integer('id_especie')->unsigned()->after('descripcion'); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgtipologias', function (Blueprint $table) {
            $table->dropColumn('id_especie');
        });
    }
}
