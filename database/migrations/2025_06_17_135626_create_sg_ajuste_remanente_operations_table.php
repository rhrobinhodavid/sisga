<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgAjusteRemanenteOperationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sg_ajuste_remanente_operations', function (Blueprint $table) {
            $table->id();

            $table->date('fecha')->nullable();
            $table->float('cant_ajustada')->nullable();
            $table->string('observ')->nullable();
            $table->string('resp')->nullable();
            $table->enum('status',["0","1","2"])->nullable();
            
            # Referecnia a la tabla Tanque
            $table->bigInteger('tanque_id')->unsigned();
            #$table->foreign('tanque_id')->references('id')->on('sgtanques');


            # Referencia a la tabla sgfinca
            $table->integer('id_finca')->unsigned();
            $table->foreign('id_finca')->references('id_finca')->on('sgfincas');   

            # Referecnia a la tabla Users
            $table->bigInteger('user_id')->unsigned();
            $table->foreign('user_id')->references('id')->on('users');
            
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
        Schema::dropIfExists('sg_ajuste_remanente_operations');
    }
}
