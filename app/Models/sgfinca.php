<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\View;

class sgfinca extends Model
{
    use HasFactory;

    protected $primaryKey = "id_finca";

    protected $table = 'sgfincas';

    
    public $finca;

    protected $fillable = [
        'nombre','id_finca', 
      ];

    public function sluggable()
    {
        return [
            'slug' => [
                'source' => 'nombre'
            ]
        ];
    }

    public function users(){

        return $this->belongsToMany('App\Models\User','sgfinca_user','id_finca','user_id')->withTimesTamps();
    }

    
    public function sgespecies(){

        return $this->belongsToMany('App\Models\sgespecie','especie_finca','id_finca','id_especie')->withTimesTamps();
    }


    public static function getsgfinca(sgfinca $finca){
        //return $fincaId = $finca->id_finca;
        return $finca; 
    }

 
    public function proposito(){

        return $this->belongsToMany('App\Models\sgProposito','proposito_finca','id_finca','proposito_id')->withTimesTamps();
    }


  
}
 