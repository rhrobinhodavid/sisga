<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use \App\Models\sgleca;

class sgdatosvida extends Model
{
    use HasFactory;

    # Se define relaicon con la tabla sganims.
    public function sganims()
    {
        return $this->belongsTo('App\Models\sganim','id_serie','id');
    }


    public function sglecas()
    {
      return $this->belongsTo('App\Models\sgleca','id_serie','id_serie');
    }
  

   
}
