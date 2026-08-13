<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgPotrero extends Model
{
    use HasFactory;

     protected $fillable = [
        'nombre','id_finca',
    ];


    #Relación n:n pasto-potrero
    public function sgPasto(){

        return $this->belongsToMany('App\Models\sgPasto','sg_pasto_sg_potrero','potrero_id','pasto_id')->withTimesTamps();
    }

    public function sganim(){

        return $this->belongsToMany('App\Models\sganim','sg_potrero_sganims','potrero_id','id_serie')->withTimesTamps();
    }

}
