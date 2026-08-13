<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
//use Conner\Tagging\Taggable;

class sganim extends Model
{
  use HasFactory;
  //protected $primaryKey = "serie";
  
  //  use Taggable;
  protected $table = 'sganims';

  protected $fillable = [
      'serie','serie_hijo'
    ];

  protected $dates = [

  //    	'fulpes',
      'fecdes',
      'fecua',
    ];

  # Se defines esta relación para el caso del Manejo de Vientre Trabajo de Campo  
  public function sgmv1s()
  {
      return $this->hasMany('App\Models\sgmv1','id_serie','id');
  }    


  # Se define relacion con la tabla sganims, para el Reporte del Manejo de Vientre   
  public function manejovientre()
  {
      return $this->hasMany('App\Models\sgmv1','id_serie','id');
    # return $this->hasMany('App\Models\sgmv1','serie_hijo','serie');
    # return $this->belongsTo('App\Models\sgmv1','serie_hijo','serie'); 
    # return $this->belongsToMany('App\Models\sgmv1','sgmv1s','id_serie','id');
  }



  # Se define relacion con la tabla datos de vida
  public function sgdatosvidas()
  {
    return $this->hasMany('App\Models\sgdatosvida','id_serie','id');
  }

  # Mostrara el registro mas reciente 
  public function latestsgdatosvidas()
  {
    return $this->hasOne('App\Models\sgdatosvida','id_serie','id')->latestOfMany();
  }

  # Relación 1 a Muchos del modelo sganim. 
  public function sghsals()
  {
    return $this->hasMany('App\Models\sghsal','id_serie','id');
  }

  public function sgpalps()
  {
      return $this->hasMany('App\Models\sgpalp','id_serie','id');
    # return $this->belongsToMany('App\Models\sgpalp','id_serie','id');
    #belongsToMany
  }

    
  public function sgajusts()
  {
      return $this->hasMany('App\Models\sgajust','id_serie','id');
    # return $this->belongsToMany('App\Models\sgpalp','id_serie','id');
    #belongsToMany
  }

  public function detalle_trabajo_campos()
  {
    return $this->hasMany('App\Models\detalle_trabajo_campo','id_serie','id');
  }

  public function sgPotrero(){

      return $this->belongsToMany('App\Models\sgPotrero','sg_potrero_sganims','id_serie','potrero_id')->withTimesTamps();
  }

   
  public static function retornaNroRegistro($id_finca, $serie)
  {

      $codserie = DB::table('sganims')->select('id')
              ->where([
                        ['serie', '=', $serie],
                        ['id_finca', '=', $id_finca],
                      ])
              ->get();    

      if ($codserie->count()>0) {
                  //recorremos el modelo y obtenemos el id este id lo pasamos al modelo de $serie.
          foreach ($codserie as $serieid) {
              $id= (int) $serieid->id;
          }
          $serie = \App\Models\sganim::findOrFail($id); 
          return $serie->reg_asoc; 
      } else {
          return null; 
      }   

  }


  public function sglecas()
  {
    return $this->hasMany('App\Models\sgleca','id_serie','id');
  }

  public function promproduccion()
  {
    return $this->hasMany('App\Models\sgleca','id_serie','id');
  
  }

  public function sgpesos()
  {
    return $this->hasMany('App\Models\sgpeso','id_serie','id');
  
  }
    
  public function sgpartosncs()
  {
    return $this->hasMany('App\Models\sgpartosnc','id_serie','id');
  }

  public function sgabortos()
  {
    return $this->hasMany('App\Models\sgabor','id_serie','id');
  }

  public function sgprenhezs()
  {
    return $this->hasMany('App\Models\sgprenhez','id_serie','id');
  }

  public function tipologia()
  {
      // El primer parámetro es el modelo relacionado
      // El segundo es la llave foránea en 'sganims'
      // El tercero es la llave primaria en 'sgtipologias'
      return $this->belongsTo('\App\Models\sgtipologia', 'id_tipologia', 'id_tipologia');
  }

  public function sgpedigree()
  {
    return $this->hasMany('App\Models\sgPedigreePajuela','serie','serie');
  }


}
