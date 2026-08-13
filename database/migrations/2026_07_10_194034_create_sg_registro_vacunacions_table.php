<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgRegistroVacunacionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sg_registro_vacunacions', function (Blueprint $table) {
            $table->id();
            $table->integer('id_serie')->unsigned();
            $table->string('serie');
            $table->date('fecha_vacuna')->nullable();
            $table->string('tipo_vacuna')->nullable();
            $table->string('medicamento')->nullable();
            $table->integer('dosis')->nullable();
            $table->string('obser',200)->nullable();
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
        Schema::dropIfExists('sg_registro_vacunacions');
    }
}
