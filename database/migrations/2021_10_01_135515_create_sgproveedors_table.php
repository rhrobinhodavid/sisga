<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgproveedorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sgproveedors', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_apellido',50)->nullable();
            $table->string('nombre_empresa',50)->nullable();
            $table->string('direccion',120)->nullable();
            $table->string('ciudad',50)->nullable();
            $table->string('pais',50)->nullable();
            $table->string('telef',30)->nullable();
            $table->string('correo',100)->nullable();
            $table->string('url_web',50)->nullable();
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
        Schema::dropIfExists('sgproveedors');
    }
}
