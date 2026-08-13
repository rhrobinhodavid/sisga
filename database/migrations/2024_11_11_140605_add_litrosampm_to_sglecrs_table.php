<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLitrosampmToSglecrsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sglecrs', function (Blueprint $table) {
            $table->float('ltcria_am')->nullable()->after('ltcria');
            $table->float('ltcria_pm')->nullable()->after('ltcria');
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
            $table->dropColumn('ltcria_am');
            $table->dropColumn('ltcria_pm');
        });
    }
}
