<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgProposito extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre', 'descripcion',
    ];


    public function sgfincas(){

        return $this->belongsToMany('App\Models\sgfinca','proposito_finca','proposito_id','id_finca')->withTimesTamps();
    }


}
