<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCantVendidaColumnsToSglecrsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sglecrs', function (Blueprint $table) {
             $table->float('cant_vendida')->nullable()->after('cant');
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
            $table->dropColumn('cant_vendida');
        });
    }
}
