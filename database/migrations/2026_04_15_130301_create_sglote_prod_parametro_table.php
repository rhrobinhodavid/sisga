<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgloteProdParametroTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sglote_prod_parametro', function (Blueprint $table) {
            $table->id();
            $table->integer('lote_id')->nullable();
            $table->integer('indicador')->nullable();
            $table->integer('finca_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sglote_prod_parametro');
    }
}
