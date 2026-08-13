<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\sgespecie as Especie;

class EspeciesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    
        $especie = Especie::create([
            'nombre'            => 'Ganado Bovino o Vacuno',
            'nomenclatura'      => 'BNO',
        ]);

        $especie = Especie::create([
            'nombre'            => 'Ganado Caprino',
            'nomenclatura'      => 'CNO',
        ]);

        $especie = Especie::create([
            'nombre'            => 'Ganado Ovino',
            'nomenclatura'      => 'ONO',
        ]);

        $especie = Especie::create([
            'nombre'            => 'Ganado Porcino',
            'nomenclatura'      => 'PNO',
        ]);

        $especie = Especie::create([
            'nombre'            => 'Ganado Equino',
            'nomenclatura'      => 'ENO',
        ]);

    }
}
