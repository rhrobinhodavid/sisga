<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgprenhez_historico extends Model
{
    use HasFactory;

    public function sgpartosncs()
    {
      return $this->hasMany('App\Models\sgpartosnc','id_serie','id_serie');
    }

    public function sgabors()
    {
      return $this->hasMany('App\Models\sgabor','id_serie','id_serie');
    }

}

