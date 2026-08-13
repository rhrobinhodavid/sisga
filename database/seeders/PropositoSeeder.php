<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\sgProposito as PropositoFinca;

class PropositoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $proposito = PropositoFinca::create([
            'nombre'=>'Cría',
            'description'=>'Objetivo principal es la producción de terneros (Ventas de Terneros)',
        ]);

        $proposito = PropositoFinca::create([
            'nombre'=>'Levante o Recría',
            'description'=>'Comprar animales recién destetados para hacerlos crecer hasta que alcancen un peso ideal de engorde para su venta.',
        ]);

        $proposito = PropositoFinca::create([
            'nombre'=>'Engorde o Ceba',
            'description'=>'El Objetivo es lograr que el animal gane grasa y músculo en el menor tiempo posible para enviarlo al mercado.',
        ]);


        $proposito = PropositoFinca::create([
            'nombre'=>'Producción de Leche',
            'description'=>'Objetivo espécifico es exclusivamente la producción de leche.',
        ]);
        
        $proposito = PropositoFinca::create([
            'nombre'=>'Producción de Genética',
            'description'=>'Dedicadas a la venta de animales puros, semen o embriones.',
        ]);

    }
}
