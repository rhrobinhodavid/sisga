<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sgpaju extends Model
{
    use HasFactory;
   
    protected $table = 'sgpajus';
    
    protected $fillable = [
        'serie'
      ];

    public function sgpedigreepajuela()
    {
      #return $this->hasMany('App\Models\sgserv','id_serie','id_serie');
      return $this->belongsTo('App\Models\sgPedigreePajuela','serie_pajuela','serie');
    }

}
