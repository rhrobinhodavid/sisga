<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class sgprenhez extends Model
{
    use HasFactory;

    public function sganims()
    {
        return $this->belongsTo('App\Models\sganim','id_serie','id');        
    }
    
    /*// retorna la preñez de la serie segun la finca 
    public static function prenezJson($id_finca, $id_serie)
    {
        return \App\Models\sgprenhez::where('id_serie','=',$id_serie)
            ->where('id_finca','=',$id_finca)->get();   
    }
    */

    public function scopeConDatosGestacion($query, $diasAproxPartoIni, $diasAproxPartoFin)
    {
      
        return $query->selectRaw('sgprenhezs.*, DATE_ADD(fepre, INTERVAL ' .$diasAproxPartoIni. ' DAY) as fecha_partoIni, 
            DATE_ADD(fepre, INTERVAL ' .$diasAproxPartoFin. ' DAY) as fecha_partoFin, 
            TIMESTAMPDIFF(MONTH, fepre, CURDATE()) as tiempo_gestacion');    


    }


}
