<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFiltrospersonalizadosToNameDetailsPersonalReports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('details_personal_reports', function (Blueprint $table) {
            $table->text('filter_string_1')->nullable();
            $table->text('filter_string_2')->nullable();
            $table->text('filter_string_3')->nullable();

            $table->string('view_reg_type',7)->nullable();
            #$table->text('field_reg_type')->nullable();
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
            $table->dropColumn('filter_string_1');
            $table->dropColumn('filter_string_2');
            $table->dropColumn('filter_string_3');

            $table->dropColumn('view_reg_type');
            #$table->dropColumn('field_reg_type');
        });
    }
}
