<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgPedigreePajuela extends Model
{
    use HasFactory;

    public function sgpajus()
    {
      #return $this->hasMany('App\Models\sgserv','id_serie','id_serie');
      return $this->belongsTo('App\Models\sgpaju','serie','serie_pajuela');
    }

    public function sganims()
    {
      return $this->belongsTo('App\Models\sganim','serie','serie');
    }

}
