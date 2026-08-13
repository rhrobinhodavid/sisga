<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCamposToDetalleTrabajoCamposTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('detalle_trabajo_campos', function (Blueprint $table) {
            $table->string('ltr',15)->nullable()->after('caso');
            $table->string('ldtr',15)->nullable()->after('caso');
            $table->string('casotipo',15)->nullable()->after('caso');
            $table->string('preneztipo',15)->nullable()->after('caso');
            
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
            $table->dropColumn('ltr');
            $table->dropColumn('ldtr');
            $table->dropColumn('casotipo');
            $table->dropColumn('preneztipo');
      
        });
    }
}
