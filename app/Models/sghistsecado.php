<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sghistsecado extends Model
{
    use HasFactory;

    public function sglecas()
    {
      return $this->belongsTo('App\Models\sgleca','id_serie','id_serie');
    }

}
