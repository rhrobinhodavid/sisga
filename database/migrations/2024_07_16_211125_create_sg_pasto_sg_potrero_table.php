<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgPastoSgPotreroTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sg_pasto_sg_potrero', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('pasto_id')->references('id')->on('sg_pastos')->onDelete('cascade');
            $table->foreignId('potrero_id')->references('id')->on('sg_potreros')->onDelete('cascade');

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
        Schema::dropIfExists('sg_pasto_sg_potrero');
    }
}
