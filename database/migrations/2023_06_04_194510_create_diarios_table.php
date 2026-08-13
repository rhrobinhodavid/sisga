<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('diarios', function (Blueprint $table) {
            $table->id();
            $table->string('title',100)->notnull();
            $table->string('descripcion',200)->nullable();
            $table->date('fecha_reg')->nullable(); //fecha de registro
            $table->string('url')->notnull();
            $table->integer('finca_id')->unsigned();
            $table->foreignId('user_id')->references('id')->on('users');
            $table->foreign('finca_id')->references('id_finca')->on('sgfincas');
        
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
        Schema::dropIfExists('diarios');
    }
}
