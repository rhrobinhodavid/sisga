<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPadresToDetalleTrabajoCamposTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('detalle_trabajo_campos', function (Blueprint $table) {
            $table->text('data')->nullable()->after('status_obs'); # Multiples Toros
            $table->string('toropaj',50)->nullable()->after('status_obs'); #Toro pajuela.
            $table->string('torotemp',50)->nullable()->after('status_obs'); #Toro Unitoro 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('detalle_trabajo_campos', function (Blueprint $table) {
            $table->dropColumn('data');
            $table->dropColumn('toropaj');
            $table->dropColumn('torotemp');
        });
    }
}
