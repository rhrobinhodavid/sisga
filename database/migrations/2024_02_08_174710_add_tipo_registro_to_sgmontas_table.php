<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipoRegistroToSgmontasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sgmontas', function (Blueprint $table) {
            $table->enum('tipo_reg',["E","C"])->nullable()->after('activo');
            # E = Registro de Entrada: Cuando se hace el ingreso de registro en inicio de monta, eso clasificara cada registro.
            # C = Registro de Cambio: Cuando se deja asentado que la serie en la monta fue cambiado a otro lote.
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sgmontas', function (Blueprint $table) {
           $table->dropColumn('tipo_reg');
        });
    }
}
