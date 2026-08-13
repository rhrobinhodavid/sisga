<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTemperaturaToSgAutoOutMilksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sg_auto_out_milks', function (Blueprint $table) {
            $table->float('temperatura')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sg_auto_out_milks', function (Blueprint $table) {
            $table->dropColumn('temperatura');
        });
    }
}
