<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgmonta extends Model
{
    use HasFactory;

    public function sgservs()
    {
      return $this->hasMany('App\Models\sgserv','id_serie','id_serie');
      #return $this->belongsTo('App\Models\sgserv','id_serie','id_serie');
    }
}
