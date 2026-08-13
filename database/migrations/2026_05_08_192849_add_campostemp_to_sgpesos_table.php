<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCampostempToSgpesosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgpesos', function (Blueprint $table) {
            $table->integer('tempid')->nullable()->after('difdia');
            $table->integer('id_ciclo')->nullable()->after('difdia');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgpesos', function (Blueprint $table) {
            $table->dorpColumn('tempid');
            $table->dorpColumn('id_ciclo');
        });
    }
}
