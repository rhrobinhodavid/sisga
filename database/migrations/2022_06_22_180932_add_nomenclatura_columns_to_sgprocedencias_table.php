<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNomenclaturaColumnsToSgprocedenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgprocedencias', function (Blueprint $table) {
             $table->string('nomenclatura',8)->nullable()->after('nombre');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgprocedencias', function (Blueprint $table) {
              $table->dropColumn('nomenclatura');
        });
    }
}
