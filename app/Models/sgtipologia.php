<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class sgtipologia extends Model
{
    use HasFactory;
    protected $primaryKey = "id_tipologia";

    protected $fillable = [
        'nombre_tipologia',
        'nomenclatura'
      ];

	// Filtra las tipologia por sexo
    public static function filtrartiposexo($sexo)
    {
        return \App\Models\sgtipologia::where ('sexo','=', $sexo)
        ->get();
    }

    // Filtra las tipologia 
    public static function filtrartipologia($id_tipologia)
    {

        return \App\Models\sgtipologia::where ('id_tipologia','=', $id_tipologia)
        ->get();
    }

    # Filtrar Tipologia destetadas
    public static function filtrartipodestetes($sexo)
    {

        return \App\Models\sgtipologia::where ([
                                               ['sexo','=', $sexo],
                                               ['destetado',1]
                                               ])
        ->get();
    }


    # Obtenemos la tipologia prouesta
    public static function filtertipologiapropuesta($nombre_tipologia)
    {
        # Con el valor e $tipologia obtendremos la secuencia de la tipologia actual

        $tipoActual = \App\Models\sgtipologia::where ('nombre_tipologia','=', $nombre_tipologia)
                    ->get();    

        foreach ($tipoActual as $key) {
            $id_especie = $key->id_especie; 
            $sexo       = $key->sexo; 
            $secuencia  = (int) $key->secuencia; 
        }    

        $secuenciaMasUno = $secuencia + 1; 

        return \App\Models\sgtipologia::where ('id_especie','=', $id_especie)
        ->where('sexo',$sexo)
        ->where('secuencia','=',$secuenciaMasUno)
        ->get();


        /*
        return \App\Models\sgtipologia::where ('nombre_tipologia','=', $nombre_tipologia)
        ->get(); */
    }



    # Obtenemos la tipologia nueva de la serie al hacer un registro que admite algún tipo de cambio tipologico
    

    public static function retornatipologiadestete($especieid, $pesaje, $destetado, $sexo)
    {
        
        return \App\Models\sgtipologia::select('id_tipologia')
                          ->where ([
                                   ['id_especie',$especieid],
                                   ['sexo',$sexo],
                                   ['destetado',$destetado],
                                   ['peso','<=',$pesaje],
                                   ])
        ->get();    

    }


    public static function retornatipologia($especieid, $edad, $pesaje, $destetado, $sexo, $nro_monta, $prenada,$parida,$tienecria,$criaviva,$ordenho,$detectacelo, $pmin_H,$ppro_H, $pmax_H, $pmin_M,$ppro_M, $pmax_M )
    {
        
     

        if ($sexo==0){

       
             # Obtenemos la tipologia de cambio 
            $query = DB::table('sgtipologias')
                ->where([
                        ['id_especie',$especieid],
                        ['destetado','=',$destetado],
                        ['sexo','=',$sexo],
                      # ['nro_monta','=',$nro_monta],
                        ['prenada','=',$prenada],
                        ['parida','=',$parida],
                        ['tienecria','=', $tienecria],
                        ['criaviva','=',$criaviva],
                        ['ordenho', '=',$ordenho],
                        ['detectacelo','=',$detectacelo],
                        ])
                ->orderBy('id_tipologia','ASC');       
           
                (($nro_monta>=2) && ($parida>0) ) ? $query->where('nro_monta','=',0) : $query->where('nro_monta','=',$nro_monta);
                ($pesaje>=$pmax_H) ? $query->whereBetween('peso',[$pmax_H, $pesaje]) : "";
                ($pesaje<= $ppro_H) ? $query->where('peso','<=',$ppro_H): "";
                #(($pesaje>=$ppro_H) and ($pesaje < $pmax_H) ) ? $query->where('peso','<',$pesaje):"";
                (($pesaje>=$ppro_H) ) ? $query->whereBetween('peso',[$ppro_H ,$pesaje]):"";
            $tipoChange = $query->get(); 

            return $tipoChange; 

        }

        if ($sexo==1){

            # Obtenemos la tipologia de cambio 
            $query = DB::table('sgtipologias')
                ->where([
                        ['id_especie',$especieid],
                        ['destetado',$destetado],
                        ['sexo', $sexo],
                    #    ['nro_monta','=',$nro_monta],
                        ['prenada','=',$prenada],
                        ['parida','=',$parida],
                        ['prenada', $prenada],
                        ['parida', $parida],
                        ['tienecria', $tienecria],
                        ['criaviva', $criaviva],
                        ['ordenho', $ordenho],
                        ['detectacelo', $detectacelo],
                        ])
                ->orderBy('id_tipologia','ASC');       
                
                (($nro_monta>1)) ? $query->where('nro_monta','=',1) : $query->where('nro_monta','=',$nro_monta);    
                ($pesaje>=$pmax_M) ? $query->whereBetween('peso',[$pmax_M, $pesaje]) : "";
                ($pesaje<= $ppro_M) ? $query->where('peso','<=',$ppro_M): "";
                #(($pesaje>=$ppro_M) and ($pesaje < $pmax_M) ) ? $query->where('peso','<=',$pesaje):"";
                (($pesaje>=$ppro_M) ) ? $query->whereBetween('peso',[$ppro_M, $pesaje]):"";


            $tipoChange = $query->get(); 

            return $tipoChange; 

        }




    }
}
