<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHeadercolumnatablasToDetailsPersonalReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('details_personal_reports', function (Blueprint $table) {
            $table->text('headercolumnatabla')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('details_personal_reports', function (Blueprint $table) {
            $table->dropColumn('headercolumnatabla');
        });
    }
}
