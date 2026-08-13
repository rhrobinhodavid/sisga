<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCamposToSghistsalidapajusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sghistsalidapajus', function (Blueprint $table) {
            $table->string('motivo')->nullable()->after('id_finca');
            $table->boolean('sexada')->nullable()->after('id_finca');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sghistsalidapajus', function (Blueprint $table) {
            $table->dropColumn('motivo');
            $table->dropColumn('sexada');
        });
    }
}
