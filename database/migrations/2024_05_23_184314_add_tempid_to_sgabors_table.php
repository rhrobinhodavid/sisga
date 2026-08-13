<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTempidToSgaborsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgabors', function (Blueprint $table) {
            # Identifiamos la temporada a la que pertenece cada registro de prenez
            $table->integer('tempid')->nullable()->after('estemporada');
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
            $table->dropColumn('tempid');
        });
    }
}
