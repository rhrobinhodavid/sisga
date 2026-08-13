<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCamposSglecaHistoricosToSglecaHistoricosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgleca_historicos', function (Blueprint $table) {
            $table->float('kg')->nullable();
          #  $table->date('fechasecado')->nullable();
            $table->string('obser',200)->nullable();
            $table->integer('cant_pezones')->nullable();
            $table->string('status')->nullable();
            $table->string('patologia')->nullable();
            $table->enum('dia_tipo',["LLU","NUB","SOL"])->nullable();
            $table->float('humedad')->nullable();
            $table->float('temperatura')->nullable();
            $table->text('product_gen')->nullable();
            $table->text('cant_gen')->nullable();
            $table->text('product_esp')->nullable();
            $table->text('cant_esp')->nullable();
            $table->bigInteger('potrero_id')->unsigned()->nullable();
           
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgleca_historicos', function (Blueprint $table) {
           $table->dropColumn('kg');
          #  $table->dropColumn('fechasecado');
            $table->dropColumn('obser');
            $table->dropColumn('cant_pezones');
            $table->dropColumn('status');
            $table->dropColumn('patologia');
            $table->dropColumn('dia_tipo');
            $table->dropColumn('humedad');
            $table->dropColumn('temperatura');
            $table->dropColumn('product_gen');
            $table->dropColumn('cant_gen');
            $table->dropColumn('product_esp');
            $table->dropColumn('cant_esp');
            $table->dropColumn('potrero_id');
        });
    }
}
