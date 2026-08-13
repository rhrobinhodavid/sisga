<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Model\sgdatosvida;

class sgleca extends Model
{
    use HasFactory;

    
    public function sganims()
    {
        return $this->belongsTo('App\Models\sganim','id_serie','id');
        
    }

    public function sgdatosvidas()
    {
      # hasMany
      return $this->hasOne('App\Models\sgdatosvida','id_serie','id_serie'); #->latestOfMany();
    }
    
    public function historialsecado()
    {
      return $this->hasMany('App\Models\sghistsecado','id_serie','id_serie');
    }

}
