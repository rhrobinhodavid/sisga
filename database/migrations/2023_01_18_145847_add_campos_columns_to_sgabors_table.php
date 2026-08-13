<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCamposColumnsToSgaborsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgabors', function (Blueprint $table) {
            $table->string('trimestre')->nullable()->after('estemporada');
            $table->string('tgv')->nullable()->after('id_finca');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgabors', function (Blueprint $table) {
            $table->dropColumn('trimestre');
            $table->dropColumn('tgv');
        });
    }
}
