<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgOperationLecaMilksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sg_operation_leca_milks', function (Blueprint $table) {
            $table->id();

            $table->integer('id_serie')->unsigned();
            $table->string('serie');
            $table->date('fecha')->nullable();
            $table->float('lt_am')->nullable();
            $table->float('lt_pm')->nullable();
            $table->float('lttotal')->nullable();
            $table->enum('status',["0","1","2"])->nullable();
            
            $table->string('obser',200)->nullable();
            $table->integer('cant_pezones')->nullable();
            $table->enum('dia_tipo',["LLU","NUB","SOL"])->nullable();
            $table->float('humedad')->nullable();
            $table->float('temperatura')->nullable();
            $table->text('product_gen')->nullable();
            $table->text('cant_gen')->nullable();
            $table->text('product_esp')->nullable();
            $table->text('cant_esp')->nullable();
            $table->bigInteger('potrero_id')->unsigned()->nullable();


            #Referecnia a la tabla Sganims
            
            $table->foreign('id_serie')->references('id')->on('sganims');

            # Referencia a la tabla Lote
            $table->integer('lote_id')->unsigned();
            $table->foreign('lote_id')->references('id_lote')->on('sglotes');

            #Referencia a la tabla sgfinca
            $table->integer('id_finca')->unsigned();
            $table->foreign('id_finca')->references('id_finca')->on('sgfincas');

            
            # Referencia a la tabla usuario 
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
        Schema::dropIfExists('sg_operation_leca_milks');
    }
}
