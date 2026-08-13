<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToSglecrsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sglecrs', function (Blueprint $table) {
            $table->boolean('status')->after('id_finca');
            $table->float('cant_entrada')->after('id_finca');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sglecrs', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropColumn('cant_entrada');
        });
    }
}
