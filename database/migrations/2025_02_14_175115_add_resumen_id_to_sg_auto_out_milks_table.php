<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddResumenIdToSgAutoOutMilksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sg_auto_out_milks', function (Blueprint $table) {
            $table->bigInteger('resumen_id')->nullable()->unsigned();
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
            $table->dropColumn('resumen_id');
        });
    }
}
