<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeSglecrsVaqueraString extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sglecrs', function (Blueprint $table) {
            DB::statement("ALTER TABLE sglecrs MODIFY vaquera varchar(150)  NULL;");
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
            DB::statement("ALTER TABLE sglecrs MODIFY vaquera integer NULL;");
        });
    }
}
