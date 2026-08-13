<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyLdtrColumnOnDetalleTrabajoCamposTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('detalle_trabajo_campos', function (Blueprint $table) {
            DB::statement("ALTER TABLE detalle_trabajo_campos MODIFY ldtr varchar(160)  NULL;");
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
             DB::statement("ALTER TABLE detalle_trabajo_campos MODIFY ldtr varchar(15)  NULL;");
        });
    }
}
