<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEntradaSalidaCamposToSgProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sg_products', function (Blueprint $table) {
            $table->float('entrada')->nullable()->before('stock');        
            $table->float('salida')->nullable()->before('stock');
            $table->string('unid',3)->nullable();
            $table->string('obser',180)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sg_products', function (Blueprint $table) {
            $table->dropColumn('entrada');
            $table->dropColumn('salida');
            $table->dropColumn('unid');
            $table->dropColumn('obser');
        });
    }
}
