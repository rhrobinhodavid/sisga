<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgPotreroSganimsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sg_potrero_sganims', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('potrero_id')->references('id')->on('sg_potreros')->onDelete('cascade');
            
            $table->integer('id_serie')->unsigned();
            $table->foreign('id_serie')->references('id')->on('sganims')->onDelete('cascade');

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
        Schema::dropIfExists('sg_potrero_sganims');
    }
}
