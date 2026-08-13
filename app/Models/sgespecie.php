<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgespecie extends Model
{
    use HasFactory;

    public function sgfincas(){

        return $this->belongsToMany('App\Models\sgfinca','especie_finca','id_especie','id_finca')->withTimesTamps();
    }
}
