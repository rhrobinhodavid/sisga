<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class detalle_trabajo_campo extends Model
{
    use HasFactory;

    public function trabajocampo()
    {
        return $this->belongsTo('App\Models\trabajocampo','id_serie','id');
        
    }

    public function sganims()
    {
        return $this->belongsTo('App\Models\sganim','id_serie','id');
        //return $this->belongsToMany('App\Models\sganim','id','id_serie');
    }
 
    
}
