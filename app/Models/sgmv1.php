<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgmv1 extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_serie', 'serie_hijo','serie'
      ];

    # Define la relacion con la tabla manejo de vientre  
    public function sganims()
    {
        return $this->belongsTo('App\Models\sganim','id_serie','id');
        # return $this->belongsTo('App\Models\sganim','serie','serie_hijo');
        # return $this->hasOne('App\Models\sganim','serie','serie_hijo')->latestOfMany('updated_at');
        #return $this->belongsToMany('App\Models\sganim','sganims','id','id_serie');
    }

}
