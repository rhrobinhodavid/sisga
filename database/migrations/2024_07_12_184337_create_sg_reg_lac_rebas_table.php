<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgRegLacRebasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sg_reg_lac_rebas', function (Blueprint $table) {
            $table->id('id');
            
            $table->date('fecha')->nullable();
            $table->float('lt_am')->nullable();
            $table->float('lt_pm')->nullable();
            $table->integer('difdia')->nullable();
            $table->float('leche_por_animal')->nullable();
            $table->integer('cant_anim_ordenho')->nullable();

            $table->float('lttotal')->nullable();
            $table->float('ph')->nullable();      
            $table->integer('grasa_percent')->nullable();
            
            $table->enum('dia_tipo',["LLU","NUB","SOL"])->nullable();

            $table->float('temperatura')->nullable();
            $table->float('humedad')->nullable();
                        
            
            # Referencia a la tabla Tipo de Queso
            $table->integer('lote_id')->unsigned();
            $table->foreign('lote_id')->references('id_lote')->on('sglotes');

            #Referencia a la tabla sgfinca
            $table->integer('id_finca')->unsigned();
            $table->foreign('id_finca')->references('id_finca')->on('sgfincas');
            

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
        Schema::dropIfExists('sg_reg_lac_rebas');
    }
}
