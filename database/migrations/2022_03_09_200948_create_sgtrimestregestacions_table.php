<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgtrimestregestacionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sgtrimestregestacions', function (Blueprint $table) {
            $table->id();
            $table->integer('t1')->nullable();
            $table->string('t1_name',20)->nullable();
            $table->integer('t2')->nullable();
            $table->string('t2_name',20)->nullable();
            $table->integer('t3')->nullable();
            $table->string('t3_name',20)->nullable();
            $table->integer('especie_id')->unsigned();
            $table->foreign('especie_id')->references('id')->on('sgespecies');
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
        Schema::dropIfExists('sgtrimestregestacions');
    }
}
