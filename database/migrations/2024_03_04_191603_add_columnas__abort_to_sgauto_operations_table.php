<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnasAbortToSgautoOperationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgauto_operations', function (Blueprint $table) {
            $table->string('causa',180)->nullable()->after('lote');
            $table->string('trimestre',180)->nullable()->after('lote');
            $table->string('obser',180)->nullable()->after('lote');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgauto_operations', function (Blueprint $table) {
           $table->dropColumn('causa');
           $table->dropColumn('trimestre');
           $table->dropColumn('obser');
        });
    }
}
