<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgpartosnc extends Model
{
    use HasFactory;

    public function sgprenhez_historicos()
    {
        return $this->belongsTo('App\Models\sgprenhez_historico','id_serie','id_serie');
        
    }

    public function sganims()
    {
        return $this->belongsTo('App\Models\sganim','id_serie','id');        
    }
}
