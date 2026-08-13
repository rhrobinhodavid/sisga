<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgserv extends Model
{
    use HasFactory;


    public function sgmontas()
    {
        return $this->belongsTo('App\Models\sgmonta','id_serie','id_serie');
        #return $this->hasMany('App\Models\sgmonta','id_serie','id_serie');
    }

    public function sgpalps()
    {
        #return $this->belongsTo('App\Models\sgmonta','id_serie','id_serie');
        return $this->hasMany('App\Models\sgpalp','id_serie','id_serie');
    }
}
