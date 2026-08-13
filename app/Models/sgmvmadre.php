<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgmvmadre extends Model
{
    use HasFactory;


    public function sgmv1s(){

        return $this->belongsToMany('App\Models\sgmv1s','especie_finca','id_finca','id_especie')->withTimesTamps();
    }

    
}
