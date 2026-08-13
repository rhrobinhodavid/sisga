<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusamStatuspmToSglecrsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sglecrs', function (Blueprint $table) {
            $table->boolean('status_pm')->nullable()->after('id_finca');
            $table->boolean('status_am')->nullable()->after('id_finca');
            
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
            $table->dropColumn('status_am');
            $table->dropColumn('status_pm');
        });
    }
}
