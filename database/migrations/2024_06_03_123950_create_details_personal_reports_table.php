<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDetailsPersonalReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('details_personal_reports', function (Blueprint $table) {
            
            $table->id('id');
            $table->bigInteger('rp_id')->unsigned();
            $table->integer('finca_id')->unsigned();
            $table->enum('report_type',["G","R","I"])->nullable(); # G =Ganaderia | R = Reproduccion | I = Reporte
             $table->string('sub_type',3)->nullable(); 
            # $table->text('table_main')->nullable();
            $table->text('column_string_header')->nullable();
            $table->text('column_string_select')->nullable();
            $table->text('column_string_where')->nullable();
            $table->text('column_string_wherein')->nullable();
            $table->text('column_string_where_date')->nullable();
            # $table->text('join_1')->nullable();
            # $table->text('join_2')->nullable();
            # $table->text('join_3')->nullable();
            # $table->text('join_4')->nullable();
            $table->enum('orderby_type',["ASC","DESC"])->nullable();
            $table->string('column_orderby',50)->nullable();
            $table->string('column_groupby',50)->nullable();

            # Campos estadisticos
            $table->boolean('totalcount')->nullable(); # Identifica si se desea el contador de registro
            
            $table->string('header_sum')->nullable(); # Almacena la comuna para sumar.
            $table->string('column_sum')->nullable(); # Almacena la comuna para sumar.
           
            $table->string('header_avg')->nullable(); # Almacena la comuna para sumar.
            $table->string('column_avg')->nullable(); # Almacena la (s) columna (s) para promedio.
            
            $table->string('header_min')->nullable(); # Almacena la comuna para sumar.
            $table->string('column_min')->nullable(); # Almacena la columna para conocder el valor min
            
            $table->string('header_max')->nullable(); # Almacena la comuna para sumar.
            $table->string('column_max')->nullable(); # Almacena la columna para conocder el valor max

            # Referencia a la tabla reporte
            $table->foreign('rp_id')->references('id')->on('personal_reports');
            
            # Referencia a la tabla finca 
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
        Schema::dropIfExists('details_personal_reports');
    }
}
