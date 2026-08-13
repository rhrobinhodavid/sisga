<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSgPedigreePajuelasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sg_pedigree_pajuelas', function (Blueprint $table) {
            $table->id();

                $table->string('serie')->nullable();
                
                $table->string('padre')->nullable();
                
                $table->string('padre_p')->nullable();
                $table->string('padre_p_p')->nullable();
                $table->string('padre_p_m')->nullable();
                
                $table->string('padre_m')->nullable();
                $table->string('padre_m_p')->nullable();
                $table->string('padre_m_m')->nullable();


                $table->string('madre')->nullable();

                $table->string('madre_p')->nullable();
                $table->string('madre_p_p')->nullable();
                $table->string('madre_p_m')->nullable();
                
                $table->string('madre_m')->nullable();
                $table->string('madre_m_p')->nullable();
                $table->string('madre_m_m')->nullable();
                $table->enum('tipo_pedigree',["T","P"])->nullable();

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
        Schema::dropIfExists('sg_pedigree_pajuelas');
    }
}
