<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeChiptIdDeTipoString extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sg_mangas', function (Blueprint $table) {
            DB::statement("ALTER TABLE sg_mangas MODIFY chipt_id varchar(150)  NULL;");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sg_mangas', function (Blueprint $table) {
            DB::statement("ALTER TABLE sg_mangas MODIFY chipt_id bigInteger(20) NULL;");
        });
    }
}
