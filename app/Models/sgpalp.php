<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgpalp extends Model
{
    use HasFactory;

    # Relacion Inversa 
    public function sganims()
    {
        #return $this->belongsToMany('App\Models\sganim','id_serie','id');
        return $this->belongsToMany('App\Models\sganim','id_serie','id');
        #belongsToMany
        
    }

    public function sgservs()
    {
      #return $this->hasMany('App\Models\sgserv','id_serie','id_serie');
      return $this->belongsTo('App\Models\sgserv','id_serie','id_serie');
    }

}
