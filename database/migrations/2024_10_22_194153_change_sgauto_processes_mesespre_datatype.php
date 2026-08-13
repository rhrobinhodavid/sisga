<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeSgautoProcessesMesespreDatatype extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgauto_processes', function (Blueprint $table) {
            DB::statement("ALTER TABLE sgauto_processes MODIFY mesespre float  NULL;");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgauto_processes', function (Blueprint $table) {
            DB::statement("ALTER TABLE sgauto_processes MODIFY mesespre integer  NULL;");
        });
    }
}
