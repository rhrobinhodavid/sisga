<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Carbon\Carbon; 
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Jobs\AutoProcesses;

use App\Models\sgfinca as Finca;

class AutoProcess extends Controller
{
    
    public function tc_autoprocess(Request $request, $id_finca)
    {
        
        $finca = Finca::findOrFail($id_finca);

        #Con el modelo finca obtenemos el id de la especie para filtrar
        #la tabla sgrazas. 

        $cont = count($finca->sgespecies);
   
        if ($cont>0) {
            #Si la hay entonces obtenemos los id
            foreach ($finca->sgespecies as $key ) {
                $especie_finca = $key->id;    
            }

        } else {
           #Entonces lo pasamos a null. 
            $especie_finca = null;    
        }

        if (($request->tc == null) or empty($request->tc)) {
            # Si tc es nulo que muestre todo
            $trabajoCampo = DB::table('trabajocampos')
            ->where([
                    ['id_finca','=',$id_finca],
                    ])
            ->paginate(5);
        } else {
            
            $trabajoCampo = DB::table('trabajocampos')
            ->where([
                    ['id_finca','=',$id_finca],
                    ['nombre','like',"%".$request->tc."%"],
                    ])
            ->take(3)->paginate(5);
        }
 

        return view('trabajocampo.autoprocess', get_defined_vars());
    }

    public function detalle_autoprocess (Request $request, $id_finca, $id_tc)
    {

        Gate::authorize('haveaccess','tc.detalle');
        
        $finca = Finca::findOrFail($id_finca);

        $cont = count($finca->sgespecies);
   
        if ($cont>0) {
            #Si la hay entonces obtenemos los id
            foreach ($finca->sgespecies as $key ) {
                $especie_finca = $key->id;    
            }

        } else {
           #Entonces lo pasamos a null. 
            $especie_finca = null;    
        }

        $loteEstrategico = DB::table('sglotes')
            ->where([
                    ['id_finca',$id_finca],
                    ['tipo','=','Estrategico'],
                    ])
            ->get();

        $slice_serie = explode(',',$request->serie);

        $tc = \App\Models\trabajocampo::findOrFail($id_tc);
        
        if ( is_null($request->serie) ) {
            
            $auto_process = DB::table('sgauto_processes')
                ->select('sgauto_processes.id','sgauto_processes.codmadre','sgauto_processes.serie','sgauto_processes.id_serie','sgauto_processes.peso','sgauto_processes.status','sgauto_processes.caso_tipo','sgauto_processes.fecha','sgauto_processes.mesespre','sgauto_processes.tc_id','sgauto_processes.finca_id','sgauto_processes.observacion','sgauto_processes.lote','trabajocampos.nombre')
                ->join('trabajocampos','trabajocampos.id','=','sgauto_processes.tc_id')
                ->where([
                        ['sgauto_processes.finca_id',$id_finca],
                        ['sgauto_processes.tc_id',$id_tc],
                       # ['sgauto_processes.status', 0], # Mostrará los que no se han procesado
                        ])
                ->get(); 
        
        } else {
            $auto_process = DB::table('sgauto_processes')
                ->select('sgauto_processes.id','sgauto_processes.codmadre','sgauto_processes.serie','sgauto_processes.id_serie','sgauto_processes.peso','sgauto_processes.status','sgauto_processes.caso_tipo','sgauto_processes.fecha','sgauto_processes.mesespre','sgauto_processes.tc_id','sgauto_processes.finca_id','sgauto_processes.observacion','sgauto_processes.lote','trabajocampos.nombre')
                ->join('trabajocampos','trabajocampos.id','=','sgauto_processes.tc_id')
                ->where([
                        ['sgauto_processes.finca_id',$id_finca],
                        ['sgauto_processes.tc_id',$id_tc],
                       # ['sgauto_processes.status',0], # Mostrará los que no se han procesado
                        ])
                ->whereIn('sgauto_processes.serie',$slice_serie)
                ->get(); 
        }
    
        $fechaHoy = Carbon::now()->format('Y-m-d');  
       # return $auto_process; 


        if ( !($auto_process->count()>0) ){
            return back()->with('msjinfo','ok');
        }

        return view('trabajocampo.detalle_autoprocess', get_defined_vars());

    }

    public function update_autoprocess(Request $request, $id_finca, $id_tc)
    {
        Gate::authorize('haveaccess','detalletc.eliminar');
        
        try {
            $autoProcess = DB::table('sgauto_processes')
                ->where([
                        ['id_serie',$request->idseriemodal],
                        ['finca_id',$id_finca],
                        ['tc_id',$id_tc],
                        ])
                ->update([
                          'fecha'       => $request->fecha,
                          'caso_tipo'   => $request->tipocaso,
                          'peso'        => $request->pesomodal,  
                          'mesespre'    => $request->tiempoprenezmodal,
                          'lote'        => $request->lotedestino,
                          'observacion' => $request->observa
                         ]);

            return back()->with('update', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }


    public function eliminar_autoprocess(Request $request, $id_finca, $id_tc)
    {
        Gate::authorize('haveaccess','detalletc.eliminar');
        
        $id = $request->id; 

        $autoProcess = \App\Models\sgauto_processes::findOrFail($id);
 
        try {
            $autoProcess->delete();       

            return back()->with('mensaje', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }


    public function ejecutar_autoprocess(Request $request, $id_finca, $id_tc)
    {
       
        $timesTamps = Carbon::now()->toDateTimeString();

        $finca = Finca::findOrFail($id_finca);

        $cont = count($finca->sgespecies);

        if ($cont>0) {
            #Si la hay entonces obtenemos los id
            foreach ($finca->sgespecies as $key ) {
                $especie_finca = $key->id;    
            }

        } else {
           #Entonces lo pasamos a null. 
            $especie_finca = null;    
        }
    
        $timesTamps = Carbon::now()->toDateTimeString();

        $temp_reprod = \App\Models\trabajocampo::findorFail($id_tc);
        
        $status = 1; # ya que los mismo serán actualizados a procesados

        # Aquí obtenemos el parametro tiempo de secado.
        $pG = \App\Models\sgparametros_ganaderia::where('id_finca', '=', $finca->id_finca)->get();
            
        foreach ($pG as $key) {
            $tdestete = $key->diasaldestete;
            $pGPesoAjustadoAlDestete    = $key->pesoajustadoaldestete;
             $pGPesoAjustado12m         = $key->pesoajustado12m;
            $pGPesoAjustado18m          = $key->pesoajustado18m;
            $pGPesoAjustado24m          = $key->pesoajustado24m;
        }

        $pP = \App\Models\sgparametros_reproduccion_leche::where('id_finca', '=', $finca->id_finca)->get();
        
        if ($pP->count()>0){
            foreach ($pP as $key) {
                //$tgesta = Tiempo de Gestación (días)
                $tsecado = $key->diassecado; 
            }
        }

        $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $finca->id_finca)->get();
        
        if ($pR->count()>0){
            foreach ($pR as $key) {
                //$tgesta = Tiempo de Gestación (días)
                $tgesta         = $key->tiempogestacion;
                $tiempoLimit    = $key->tiempolimite;
                $tiempoHolgura  = $key->tiempoholgura;  
            }
        }


        # Ubicamos el peso promedio de las hembras
        $tipoHembraDestetadas = \App\Models\sgtipologia::where([
                    ['id_especie',$especie_finca],
                    ['sexo','=',0], # Sexo 0 es igual a Hembra 
                    ['destetado','=',1],
                    ])    
                ->get();

        $pMin_H   = $tipoHembraDestetadas->min('peso');
        $pMax_H   = $tipoHembraDestetadas->max('peso');
        $pProm_H  = $tipoHembraDestetadas->avg('peso');   

        # Ubicamos el peso promedio de los machos
        $tipoMachoDestetados = \App\Models\sgtipologia::where([
                ['id_especie',$especie_finca],
                ['sexo','=',1], # Sexo 1 es igual a Macho 
                ['destetado','=',1],
                ])    
            ->get();

        $pMin_M   = $tipoMachoDestetados->min('peso');
        $pMax_M   = $tipoMachoDestetados->max('peso');
        $pProm_M  = $tipoMachoDestetados->avg('peso');   

        if ($request->id==null) {
            return back()->with('proccess','sr');
        } else { 
            #Si no es nulo que lo active el contador con la cantidad de registros
            $cont = count($request->id);

            #recorremos el Array
            for($i=0; $i < $cont; $i++){    

                $proceso = \App\Models\sgauto_processes::findOrFail($request->id[$i]);

                $series = \App\Models\sganim::findOrFail($proceso->id_serie);

                
                $tipoanterior = $series->tipo; 


                if ($proceso->caso_tipo=="PG") {
                    
                    $destetado = 0; #1 = peso de destete
                    
                    # Ubicamos la serie para el registro de peso
                      $series = \App\Models\sganim::findOrFail($proceso->id_serie);   


                    # 2.2.- Validamos que el peso no venga en nulo o vacio
                    if ( ($proceso->peso==null) or ($proceso->peso==0) ) {
                        return back()->with('alert','El Peso para la Serie ' .$series->serie.' está en 0 o vacío'); 
                    }

                    #Identificamos si el peso actual es null entonces colocamos el peso inicial
                    $retVal = (is_null($series->pesoactual)) ? $series->pesoi : $series->pesoactual;
                    $pesoActual = $retVal; 
                     
                    $timeVal = (is_null($series->fulpes)) ? $series->fecr : $series->fulpes; 
                     
                    $dias       = Carbon::parse($series->fecr)->diffInDays($proceso->fecha);
                    $difdias    = Carbon::parse($timeVal)->diffInDays($proceso->fecha);
                    $diasNacido = Carbon::parse($series->fnac)->diffInDays($proceso->fecha);
                    $edad =  Carbon::parse($series->fnac)->diffInDays($series->fecdes);

                    # Validamos que el número de dias sea mayor 0, sino la ganancia de peso es igual 0
                    if ($difdias > 0) {
                         #Calculamos la ganancia de peso para cada serie
                         $gdp = round(($proceso->peso - $pesoActual)/$difdias,2);
                    } else {
                         $gdp = 0; 
                    }

                    $pesoGanado = $gdp * $difdias;

                    # Comprobamos si existe un registro de peso para la fecha  
                    $buscaRegPeso = \App\Models\sgpeso::where([
                                ['id_finca',$finca->id_finca],
                                ['id_serie',$series->id],
                                ['fecha','=',$proceso->fecha],
                                ])
                            ->get(); 

                    if (!($buscaRegPeso->count()>0) ) {
    
                        #2.2.- Guardamos la tabla peso los registros
                        $pesoNuevo = new \App\Models\sgpeso;
             
                            $pesoNuevo->id_finca    = $finca->id_finca;
                            $pesoNuevo->id_serie    = $series->id;
                            $pesoNuevo->serie       = $series->serie;
                            $pesoNuevo->peso        = $proceso->peso;
                            $pesoNuevo->peso_ant    = $pesoActual;
                            $pesoNuevo->gdp         = $gdp;
                            $pesoNuevo->dias        = $dias;
                            $pesoNuevo->pgan        = $pesoGanado;
                            $pesoNuevo->fecha       = $proceso->fecha;
                            $pesoNuevo->difdia      = $difdias;
                            $pesoNuevo->destetado   = $destetado;
             
                        $pesoNuevo-> save();
                    }
                    
                    #Actualizamos el peso, la fecha del ultipo pesaje y la ganacia de peso.
                    $updatepesoserie = DB::table('sganims')
                            ->where([
                                    ['id',$series->id],
                                    ['id_finca', $finca->id_finca],
                                    ])
                            ->update(['pesoactual'    => $proceso->peso,
                                        'fulpes'      => $proceso->fecha,
                                        'ultgdp'      => $gdp,
                                        'updated_at'  => $timesTamps,
                                    ]);

                    #Una vez actualizado ubicamos las condiciones para el cambio automático de tipologia
                    # 1.- Identificamos el tipo de series es decir,  Si es H 
                    # y cumple con los parametros de Mauta
        
                    if (($series->sexo == 0) and ($series->destatado==1) and ($series->nro_monta==0) and 
                    ($series->prenada==0) and ($series->parida==0) and ($series->tienecria==0) and 
                    ($series->criaviva==0) and ($series->ordenho==0) and($series->detectacelo==0) )  {
                
                        # ubicamos su tipologia actual. 
                        $tipoActual_id      = $series->id_tipologia; 
                        $tipoActual_name    = $series->tipo;
                    
                        #Ubicamos el peso Actual
                        $pesoActual = $proceso->peso;
                
                        # Obtenemos la tipologia de cambio 
                        $tipoChange = DB::table('sgtipologias')
                                ->where([
                                        ['sexo','=',$series->sexo],
                                        ['destetado','=',$series->destatado],
                                        ['nro_monta','=',$series->nro_monta],
                                        ['prenada','=',$series->prenada],
                                        ['parida','=',$series->parida],
                                        ['tienecria','=',$series->tienecria],
                                        ['ordenho','=',$series->ordenho],
                                        ['detectacelo','=',$series->detectacelo],
                                        ])
                                ->whereBetween('peso',[$pProm_H, $pesoActual])        
                                ->get(); 
                        #Si existe un  valor entoces cambiamos la tipologia   
                        if ($tipoChange->count()>0) {
                    
                            foreach ($tipoChange as $key) {
                                $tipologia_id   = $key->id_tipologia;
                                $tipologia_name = $key->nombre_tipologia; 
                                #Parametros Tipologicos
                                $prenada        = $key->prenada;
                                $parida         = $key->parida;
                                $tienecria      = $key->tienecria;
                                $ordenho        = $key->ordenho;
                                $detectacelo    = $key->detectacelo; 

                            }
                
                        # Actualizamos la tipologia
                        $tipoUdate = DB::table('sganims')
                            ->where([
                                    ['id',$series->id],
                                    ['id_finca',$id_finca],
                                    ])
                            ->update(['tipoanterior' => $tipoActual_name,
                                      'tipo'         => $tipologia_name,
                                      'id_tipologia' => $tipologia_id,            
                                      'prenada'      => $prenada,
                                      'parida'       => $parida,
                                      'tienecria'    => $tienecria,
                                      'ordenho'      => $ordenho,
                                      'detectacelo'  => $detectacelo,
                                      'updated_at'  => $timesTamps,
                                    ]);
                        } 
                    }


                    #Una vez actualizado ubicamos las condiciones para el cambio automático de tipologia
                    # 1.- Identificamos el tipo de series es decir,  Si es M  
                    # y cumple con los parametros de Maute
        
                    if (($series->sexo == 1) and ($series->destatado==1) and ($series->nro_monta==0) and 
                    ($series->prenada==0) and ($series->parida==0) and ($series->tienecria==0) and 
                    ($series->criaviva==0) and ($series->ordenho==0) and($series->detectacelo==0) )  {
                
                        # ubicamos su tipologia actual. 
                        $tipoActual_id      = $series->id_tipologia; 
                        $tipoActual_name    = $series->tipo;
                 
                        #Ubicamos el peso Actual
                        $pesoActual = $proceso->peso;
                
                        # Obtenemos la tipologia de cambio 
                        $query = DB::table('sgtipologias')
                            ->where([
                                    ['sexo','=',$series->sexo],
                                    ['destetado','=',$series->destatado],
                                    ['nro_monta','=',$series->nro_monta],
                                    ['prenada','=',$series->prenada],
                                    ['parida','=',$series->parida],
                                    ['tienecria','=',$series->tienecria],
                                    ['ordenho','=',$series->ordenho],
                                    ['detectacelo','=',1],
                                    ])
                            ->orderBy('id_tipologia','ASC');       
               
                            ($pesoActual >= $pMax_M) ? $query->whereBetween('peso',[$pMax_M, $pesoActual]) : "";
                            ($pesoActual <= $pProm_M) ? $query->where('peso','<=',$pProm_M): "";
                            (($pesoActual>= $pProm_M) ) ? $query->whereBetween('peso',[$pProm_M, $pesoActual]):"";

                        $tipoChange = $query->get(); 
               
                        #Si existe un  valor entoces cambiamos la tipologia   
                        if ($tipoChange->count()>0) {
                    
                            foreach ($tipoChange as $key) {
                                $tipologia_id   = $key->id_tipologia;
                                $tipologia_name = $key->nombre_tipologia;
                                
                                #Parametros Tipologicos
                                $prenada        = $key->prenada;
                                $parida         = $key->parida;
                                $tienecria      = $key->tienecria;
                                $ordenho        = $key->ordenho;
                                $detectacelo    = $key->detectacelo; 
                            }
                
                            # Actualizamos la tipologia
                            $tipoUdate = DB::table('sganims')
                                ->where([
                                        ['id',$series->id],
                                        ['id_finca',$id_finca],
                                        ])
                                ->update(['tipoanterior' => $tipoActual_name,
                                          'tipo'         => $tipologia_name,
                                          'id_tipologia' => $tipologia_id,
                                          'prenada'      => $prenada,
                                          'parida'       => $parida,
                                          'tienecria'    => $tienecria,
                                          'ordenho'      => $ordenho,
                                          'detectacelo'  => $detectacelo, 
                                          'updated_at'   => $timesTamps,        
                                        ]);
                        }      
                    }

                    #Una vez actualizado ubicamos las condiciones para el cambio automático de tipologia
                    # 1.- Identificamos el tipo de series es decir,  Si es M  
                    # y cumple con los parametros de Torete
        
                    if (($series->sexo == 1) and ($series->destatado==1) and ($series->nro_monta==0) and 
                    ($series->prenada==0) and ($series->parida==0) and ($series->tienecria==0) and 
                    ($series->criaviva==0) and ($series->ordenho==0) and($series->detectacelo==1) )  {
                
                        # ubicamos su tipologia actual. 
                        $tipoActual_id      = $series->id_tipologia; 
                        $tipoActual_name    = $series->tipo;
                 
                        #Ubicamos el peso Actual
                        $pesoActual = $proceso->peso;
                
                        # Obtenemos la tipologia de cambio 
                        $query = DB::table('sgtipologias')
                            ->where([
                                    ['sexo','=',$series->sexo],
                                    ['destetado','=',$series->destatado],
                                    ['nro_monta','=',$series->nro_monta],
                                    ['prenada','=',$series->prenada],
                                    ['parida','=',$series->parida],
                                    ['tienecria','=',$series->tienecria],
                                    ['ordenho','=',$series->ordenho],
                                    ['detectacelo','=',1],
                                    ])
                            ->orderBy('id_tipologia','ASC');       
                       
                            ($pesoActual>=$pMax_M) ? $query->whereBetween('peso',[$pMax_M, $pesoActual]) : "";
                            ($pesoActual <= $pProm_M) ? $query->where('peso','<=',$pProm_M): "";
                            (($pesoActual>=$pProm_M) ) ? $query->whereBetween('peso',[$pProm_M, $pesoActual]):"";

                        $tipoChange = $query->get(); 
               
                        #Si existe un  valor entoces cambiamos la tipologia   
                        if ($tipoChange->count()>0) {
                    
                            foreach ($tipoChange as $key) {
                                $tipologia_id   = $key->id_tipologia;
                                $tipologia_name = $key->nombre_tipologia;
                                
                                #Parametros Tipologicos
                                $prenada        = $key->prenada;
                                $parida         = $key->parida;
                                $tienecria      = $key->tienecria;
                                $ordenho        = $key->ordenho;
                                $detectacelo    = $key->detectacelo; 
                            }
                
                            # Actualizamos la tipologia
                            $tipoUdate = DB::table('sganims')
                                ->where([
                                        ['id',$series->id],
                                        ['id_finca',$id_finca],
                                        ])
                                ->update(['tipoanterior' => $tipoActual_name,
                                        'tipo'           => $tipologia_name,
                                        'id_tipologia'   => $tipologia_id,
                                        'prenada'        => $prenada,
                                        'parida'         => $parida,
                                        'tienecria'      => $tienecria,
                                        'ordenho'        => $ordenho,
                                        'detectacelo'    => $detectacelo,
                                        'updated_at'  => $timesTamps,         
                                        ]);
                        } 
                    }      

                    if($diasNacido >= $pGPesoAjustadoAlDestete && is_null($series->pa1) || $series->pa1=="0"){
                        
                        $ajusteNuevo = new \App\Models\sgajust;

                            $ajusteNuevo->id_serie  = $proceso->id_serie;
                            $ajusteNuevo->serie     = $series->serie;
                            $ajusteNuevo->sexo      = $series->sexo;
                            $ajusteNuevo->fecha     = $proceso->fecha;
                            $ajusteNuevo->pesdes    = $series->pesodestete;
                            $ajusteNuevo->peso      = $series->pesoactual;
                            $ajusteNuevo->difdia    = $edad;
                            $ajusteNuevo->difpeso   = $series->pesoactual - $series->pesoi;
                            $ajusteNuevo->pesoi     = $series->pesoi;
                            $ajusteNuevo->pa1       = ((($series->pesodestete - $series->pesoi) / $edad) *$pGPesoAjustadoAlDestete ) + $series->pesoi;

                            $ajusteNuevo->gdp       = ($series->pesodestete - $series->pesoi) / $edad;
                            $ajusteNuevo->fnac      = $series->fnac;
                            $ajusteNuevo->idraza    = $series->idraza;
                            $ajusteNuevo->lote      = $series->nombrelote;
                            
                            $ajusteNuevo->id_finca  = $id_finca;

                        $ajusteNuevo-> save(); 
                

                    
                        $paj205Prom = DB::table('sgajusts')
                            ->select(DB::raw('AVG(pa1) as prompaj205'))
                            ->where('id_finca','=',$id_finca)
                            ->whereDate('fecha','=',$proceso->fecha)
                            ->get();
                        
                        #Obtenemos el promedio del peso ajustado para poder calcular el indice    
                        foreach ($paj205Prom as $key ) {
                            $prom205 = $key->prompaj205;       
                        } 

                        #Obtenemos el peso Ajustado individual 
                        $ajustSerie = DB::table('sgajusts')
                            ->where('id_finca','=',$id_finca)
                            ->where('id_serie','=',$proceso->id_serie)
                            ->get();

                        foreach ($ajustSerie as $key ) {
                            $pa1 = $key->pa1;
                        }    
                        
                        #Calculamos el Promedio
                        $indice = ($pa1/$prom205)*100;  


                        #Actualizamos la tabla sgajusts con e indice para cada id serie
                        $ajustSerie = DB::table('sgajusts')
                            ->where('id_finca','=',$id_finca)
                            ->where('id_serie','=',$proceso->id_serie)
                            ->update([
                                    'c1'=>$indice, 
                                    'updated_at' => $timesTamps]);

                        $pa1 =((($series->pesodestete - $series->pesoi) / $edad) *$pGPesoAjustadoAlDestete ) + $series->pesoi;

                        $pajserie = DB::table('sganims')
                            ->where('id',$proceso->id_serie)
                            ->where('id_finca', $finca->id_finca)
                            ->update([
                                'pa1'=>$pa1, 
                                'updated_at' => $timesTamps]);       
                    }

                    # Aca los pesos ajustados paj365
                    if($diasNacido >= $pGPesoAjustado12m && is_null($series->pa2) || $series->pa2=="0"){

                        $ajusteNuevo = new \App\Models\sgajust;

                            $ajusteNuevo->id_serie  = $proceso->id_serie;
                            $ajusteNuevo->serie     = $series->serie;
                            $ajusteNuevo->sexo      = $series->sexo;
                            $ajusteNuevo->fecha     = $proceso->fecha;
                            $ajusteNuevo->pesdes    = $series->pesodestete;
                            $ajusteNuevo->peso      = $series->pesoactual;
                            $ajusteNuevo->difdia    = $edad;
                            $ajusteNuevo->difpeso   = $series->pesoactual - $series->pesoi;
                            $ajusteNuevo->pesoi     = $series->pesoi;
                            $ajusteNuevo->pa2       = ((($series->pesodestete - $series->pesoi) / $edad) *$pGPesoAjustado12m ) + $series->pesoi;

                            $ajusteNuevo->gdp       = ($series->pesodestete - $series->pesoi) / $edad;
                            $ajusteNuevo->fnac      = $series->fnac;
                            $ajusteNuevo->idraza    = $series->idraza;
                            $ajusteNuevo->lote      = $series->nombrelote;
                            
                            $ajusteNuevo->id_finca  = $id_finca;

                        $ajusteNuevo-> save(); 

                        $paj365Prom = DB::table('sgajusts')
                            ->select(DB::raw('AVG(pa2) as prompaj365'))
                            ->where('id_finca','=',$id_finca)
                            ->whereDate('fecha',$proceso->fecha)
                            ->get();
                    
                        #Obtenemos el promedio del peso ajustado para poder calcular el indice    
                        foreach ($paj365Prom as $key ) {
                            $prom365 = $key->prompaj365;       
                        }  

                        #Obtenemos el peso Ajustado individual 
                        $ajustSerie = DB::table('sgajusts')
                            ->where([
                                    ['id_finca','=',$id_finca],
                                    ['id_serie','=',$proceso->id_serie],
                                    ])
                            ->get();

                        foreach ($ajustSerie as $key ) {
                            $pa2 = $key->pa2;
                        }    
                    
                        #Calculamos el Promedio
                        $indice = ($pa2/$prom365)*100;    

                        #Actualizamos la tabla sgajusts con e indice para cada id serie
                        $ajustSerie = DB::table('sgajusts')
                            ->where([
                                    ['id_finca','=',$id_finca],
                                    ['id_serie','=',$proceso->id_serie],
                                    ])
                            ->update(['c2'  =>  $indice]);
                    
                        $pajserie = DB::table('sganims')
                                ->where([
                                        ['id',$proceso->id_serie],
                                        ['id_finca', $finca->id_finca],   
                                        ])
                                ->update([
                                        'pa2'=>$pa2, 
                                        'updated_at' => $timesTamps]);    
                    } # /.paj365
                    
                    # Aca los pesos ajustados paj540
                    if($diasNacido >= $pGPesoAjustado18m && is_null($series->pa3) || $series->pa3=="0"){

                    
                        $ajusteNuevo = new \App\Models\sgajust;
            
                            $ajusteNuevo->id_serie  = $proceso->id_serie;
                            $ajusteNuevo->serie     = $series->serie;
                            $ajusteNuevo->sexo      = $series->sexo;
                            $ajusteNuevo->fecha     = $proceso->fecha;
                            $ajusteNuevo->pesdes    = $series->pesodestete;
                            $ajusteNuevo->peso      = $series->pesoactual;
                            $ajusteNuevo->difdia    = $edad;
                            $ajusteNuevo->difpeso   = $series->pesoactual - $series->pesoi;
                            $ajusteNuevo->pesoi     = $series->pesoi;
                            $ajusteNuevo->pa3       = ((($series->pesodestete - $series->pesoi) / $edad) *$pGPesoAjustado18m ) + $series->pesoi;

                            $ajusteNuevo->gdp       = ($series->pesodestete - $series->pesoi) / $edad;
                            $ajusteNuevo->fnac      = $series->fnac;
                            $ajusteNuevo->idraza    = $series->idraza;
                            $ajusteNuevo->lote      = $series->nombrelote;
                        
                            $ajusteNuevo->id_finca = $id_finca;

                        $ajusteNuevo-> save(); 

                        $paj540Prom = DB::table('sgajusts')
                            ->select(DB::raw('AVG(pa3) as prompaj540'))
                            ->where('id_finca','=',$id_finca)
                            ->whereDate('fecha',$proceso->fecha)
                            ->get();
          
                        #Obtenemos el promedio del peso ajustado para poder calcular el indice    
                        foreach ($paj540Prom as $key ) {
                            $prom540 = $key->prompaj540;       
                        }  

                        #Obtenemos el peso Ajustado individual 
                        $ajustSerie = DB::table('sgajusts')
                            ->where([
                                    ['id_finca','=',$id_finca],
                                    ['id_serie','=',$proceso->id_serie],
                                    ])
                            ->get();

                        foreach ($ajustSerie as $key ) {
                            $pa3 = $key->pa3;
                        }    
                    
                        #Calculamos el Promedio
                        $indice = ($pa3/$prom540)*100;    

                        #Actualizamos la tabla sgajusts con e indice para cada id serie
                        $ajustSeries = DB::table('sgajusts')
                            ->where([
                                    ['id_finca','=',$id_finca],
                                    ['id_serie','=',$proceso->id_serie],
                                    ])
                            ->update(['c3'=>$indice]);

                        $pajserie = DB::table('sganims')
                            ->where([
                                    ['id',$proceso->id_serie],
                                    ['id_finca', $finca->id_finca],
                                    ])
                            ->update([  
                                    'pa3'=>$pa3, 
                                    'updated_at' => $timesTamps]);      
                    } # /.paj540   

                    # Aca los pesos ajustados paj730
                    if($diasNacido >= $pGPesoAjustado24m && is_null($series->pa3) || $series->pa3=="0"){

                        $ajusteNuevo = new \App\Models\sgajust;

                            $ajusteNuevo->id_serie  = $proceso->id_serie;
                            $ajusteNuevo->serie     = $series->serie;
                            $ajusteNuevo->sexo      = $series->sexo;
                            $ajusteNuevo->fecha     = $proceso->fecha;
                            $ajusteNuevo->pesdes    = $series->pesodestete;
                            $ajusteNuevo->peso      = $series->pesoactual;
                            $ajusteNuevo->difdia    = $edad;
                            $ajusteNuevo->difpeso   = $series->pesoactual - $series->pesoi;
                            $ajusteNuevo->pesoi     = $series->pesoi;
                            $ajusteNuevo->pa4       = ((($series->pesodestete - $series->pesoi) / $edad) *$pGPesoAjustado24m ) + $series->pesoi;

                            $ajusteNuevo->gdp       = ($series->pesodestete - $series->pesoi) / $edad;
                            $ajusteNuevo->fnac      = $series->fnac;
                            $ajusteNuevo->idraza    = $series->idraza;
                            $ajusteNuevo->lote      = $series->nombrelote;
                            
                            $ajusteNuevo->id_finca = $id_finca;

                        $ajusteNuevo-> save(); 
                        
                        $paj730Prom = DB::table('sgajusts')
                                ->select(DB::raw('AVG(pa4) as prompaj730'))
                                ->where('id_finca','=',$id_finca)
                                ->whereDate('fecha',$proceso->fecha)
                                ->get();
                    
                        #Obtenemos el promedio del peso ajustado para poder calcular el indice    
                        foreach ($paj730Prom as $key ) {
                                $prom730 = $key->prompaj730;       
                        }  

                        #Obtenemos el peso Ajustado individual 
                        $ajustSerie = DB::table('sgajusts')
                            ->where([
                                    ['id_finca','=',$id_finca],
                                    ['id_serie','=',$proceso->id_serie],
                                    ])
                            ->get();

                        foreach ($ajustSerie as $key ) {
                            $pa4 = $key->pa4;
                        }    
                    
                        #Calculamos el Promedio
                    
                        $indice = ($pa4/$prom730)*100;    

                        #Actualizamos la tabla sgajusts con e indice para cada id serie
                        $ajustSerie = DB::table('sgajusts')
                            ->where([
                                    ['id_finca','=',$id_finca],
                                    ['id_serie','=',$proceso->id_serie],
                                    ])
                            ->update(['c4'=>$indice]);
                        
                        #$rpa4 =((($series->pesodestete - $series->pesoi) / $edad) *$pGPesoAjustado24m ) + $series->pesoi;    
                        
                        $pajserie = DB::table('sganims')
                            ->where([
                                    ['id',$proceso->id_serie],
                                    ['id_finca', $finca->id_finca],
                                    ])
                            ->update([
                                    'pa4'=>$pa4, 
                                    'updated_at' => $timesTamps]);        
               
                    } # /.paj730


                } elseif ($proceso->caso_tipo=="PD") {

                    $destetado = 1; #1 = peso de destete

                    #Emitira un mensaje si existe un valor de Peso de Destete en 0 o null
                    if ( ($proceso->peso == 0) or ($proceso->peso == null) ) {
                        
                        return back()->with('alert', 'El Peso Destete para la Serie ' .$series->serie.' está en 0');
                    }

                    $serieNro = $series->serie;

                    $partoInfo = DB::table('sgpartos')
                        ->where('id_finca', $id_finca)
                        ->where(function ($query) use ($serieNro) {
                            $query->where('becer', $serieNro)
                                ->orWhere('becer1', $serieNro);
                        })
                    ->first();


                    #Identificamos si el peso actual es null entonces colocamos el peso inicial
                    $retVal = (is_null($series->pesoactual)) ? $series->pesoi : $series->pesoactual;
                    
                    $pesoActual = $retVal; 
                    
                    $timeVal = (is_null($series->fulpes)) ? $series->fecr : $series->fulpes; 
                    
                    $dias = Carbon::parse($timeVal)->diffInDays($proceso->fecha);

                    # Validamos que el número de dias sea mayor 0, sino la ganancia de peso es igual 0
                    if ($dias > 0) {
                        #Calculamos la ganancia de peso para cada serie
                        $gdp = round(($proceso->peso - $pesoActual)/$dias,3);

                    } else {
                        
                        $gdp = 0; 
                    }
                    
                    $pesoGanado = $gdp * $dias;

                    #2.2.- Guardamos la tabla peso lso registros
                    $pesoNuevo = new \App\Models\sgpeso;

                        $pesoNuevo->id_finca    = $finca->id_finca;
                        $pesoNuevo->id_serie    = $series->id;
                        $pesoNuevo->serie       = $series->serie;
                        $pesoNuevo->peso        = $proceso->peso;
                        $pesoNuevo->gdp         = $gdp;
                        $pesoNuevo->dias        = $dias;
                        $pesoNuevo->pgan        = $pesoGanado;
                        $pesoNuevo->fecha       = $proceso->fecha;
                        $pesoNuevo->difdia      = $dias;
                        $pesoNuevo->destetado   = $destetado;
                        $pesoNuevo->id_ciclo    = $partoInfo->id_ciclo;
                        $pesoNuevo->tempid      = $partoInfo->tempid;

                    $pesoNuevo-> save();

                    # 2.3.1 Verificamos que el peso destete sea mayor al peso promedio para que encuentre la tipo correcta 
                    $pesoDesteteVal = ($proceso->peso < $pProm_H) ? $pProm_H : $proceso->peso;

                    # Aqui se deja el peso menor o igual al peso promedio, garantizamos que todos sean mautas, ya que es un cambio obligatorio.
                    $buscatipologia = DB::table('sgtipologias')
                            ->where([
                                    ['id_especie','=',$especie_finca],
                                    ['destetado','=',$destetado],
                                    ['sexo','=',$series->sexo],
                                    ['peso','<=',$pProm_H],
                                    ])
                            ->get();

                    foreach ($buscatipologia as $value) 
                    {
                        $idtipo = $value->id_tipologia;
                    }  

                    $tipologia = \App\Models\sgtipologia::findOrFail($idtipo);

                    $updatepesoserie = DB::table('sganims')
                        ->where([
                                ['id',$proceso->id_serie],
                                ['id_finca', $finca->id_finca],
                                ])
                        ->update(['pesoactual'  => $proceso->peso,
                                  'fulpes'      => $proceso->fecha,
                                  'destatado'   => $destetado,
                                  'pesodestete' => $proceso->peso, 
                                  'fecdes'      => $proceso->fecha, 
                                  'ultgdp'      => $gdp,
                                  'tipo'        => $tipologia->nombre_tipologia,
                                  'tipoanterior'=> $tipoanterior,
                                  'id_tipologia'=> $tipologia->id_tipologia,
                                  'nro_monta'   => $tipologia->nro_monta,
                                  'prenada'     => $tipologia->prenada,
                                  'parida'      => $tipologia->parida,
                                  'tienecria'   => $tipologia->tienecria,
                                  'criaviva'    => $tipologia->criaviva,
                                  'ordenho'     => $tipologia->ordenho,
                                  'detectacelo' => $tipologia->detectacelo,
                                  'nombrelote'  => $proceso->lote,
                                  'updated_at'  => $timesTamps,
                                ]);

                    # Buscamos la madre de la serie.
                    $madreDestete = DB::table('sganims')
                        ->where([
                                ['id_finca','=',$id_finca],
                                ['serie','=',$series->codmadre],
                                ])
                        ->get();

                    $contador = $madreDestete->count();  
                    
                    if ($contador>0) {
                        #si existe la madre entonces hacemos el cambio de tipologia
                        foreach ($madreDestete as $key ) {
                            $idmadre          = $key->id;
                            $idtipologiaMadre = $key->id_tipologia;
                            $tipoActualMadre  = $key->tipo;
                            $prenada          = $key->prenada; #0 = falso 1 = verdadero    
                            $parida           = $key->parida;
                        }

                        #hardcode
                        #condicionantes pos destete - parametros
                        # Parametros Tipologicos
                        # $prenada = 0; #0 = falso 1 = verdadero
                        # $parida =  1; #0 = falso 1 = verdadero

                        $tienecria      =  0; #0 = falso 1 = verdadero
                        $criaviva       =  0; #0 = falso 1 = verdadero
                        $ordenho        =  0; #0 = falso 1 = verdadero
                        $detectacelo    =  0; #0 = falso 1 = verdadero

                        $tipologiaNuevaMadre = DB::table('sgtipologias')
                                ->where([
                                        ['prenada','=',$prenada],
                                        ['parida','=',$parida],
                                        ['tienecria','=',$tienecria],
                                        ['criaviva','=', $criaviva],
                                        ['ordenho','=', $ordenho],
                                        ['detectacelo','=', $detectacelo],
                                        ]) 
                                ->get(); 
                    
                        foreach ($tipologiaNuevaMadre as $key ) {
                            #Buscamos el id de la tipologia nueva
                            $idtipoMadreNueva       = $key->id_tipologia;
                            $nombreTipologiaNueva   = $key->nombre_tipologia;
                            $nomenclatura           = $key->nomenclatura;
                        }

                        $updateSerieMadre = DB::table('sganims')
                            ->where([
                                    ['id','=',$idmadre],
                                    ['id_finca','=',$finca->id_finca],
                                    ])
                            ->update(['tipo'            => $nombreTipologiaNueva,
                                      'tipoanterior'    => $tipoActualMadre,
                                      'id_tipologia'    => $idtipoMadreNueva,
                                      'prenada'         => $prenada,
                                      'parida'          => $parida,
                                      'tienecria'       => $tienecria,
                                      'criaviva'        => $criaviva,
                                      'ordenho'         => $ordenho,
                                      'detectacelo'     => $detectacelo,
                                      'updated_at'      => $timesTamps,
                                    ]);    
                    }

                    # Aca colocamos para que se realice el peso ajustado por defecto cada vez que exista
                    # un peso de destete.

                    #$fecregistro = Carbon::now()->subDay(1)->format('Y-m-d');

                    $edad =  Carbon::parse($series->fnac)->diffInDays($proceso->fecha);

                    $ajusteNuevo = new \App\Models\sgajust;

                        $ajusteNuevo->id_serie  = $series->id;
                        $ajusteNuevo->serie     = $series->serie;
                        $ajusteNuevo->sexo      = $series->sexo;
                        $ajusteNuevo->fecha     = $proceso->fecha;
                        $ajusteNuevo->pesdes    = $proceso->peso;;
                        $ajusteNuevo->peso      = $proceso->peso;
                        $ajusteNuevo->difdia    = $edad;
                        $ajusteNuevo->difpeso   = $proceso->peso - $series->pesoi;
                        $ajusteNuevo->pesoi     = $series->pesoi;
                        $ajusteNuevo->pa1       = ((($proceso->peso - $series->pesoi) / $edad) *$pGPesoAjustadoAlDestete ) + $series->pesoi;

                        $ajusteNuevo->gdp       = ($proceso->peso - $series->pesoi) / $edad;
                        $ajusteNuevo->fnac      = $series->fnac;
                        $ajusteNuevo->idraza    = $series->idraza;
                        $ajusteNuevo->lote      = $series->nombrelote;
                        
                        $ajusteNuevo->id_finca = $id_finca;

                    $ajusteNuevo-> save(); 

      
                    $paj205Prom = DB::table('sgajusts')
                        ->select(DB::raw('AVG(pa1) as prompaj205'))
                        ->where('id_finca','=',$id_finca)
                        ->whereDate('fecha','=',$proceso->fecha)
                        ->get();

                    #Obtenemos el promedio del peso ajustado para poder calcular el indice    
                    
                    foreach ($paj205Prom as $key ) {
                        $prom205 = $key->prompaj205;       
                    } 

                    #Obtenemos el peso Ajustado individual 
                    $ajustSerie = DB::table('sgajusts')
                        ->where([
                                ['id_finca','=',$id_finca],
                                ['id_serie','=',$series->id],
                                ])
                        ->get();

                    foreach ($ajustSerie as $key ) {
                        $pa1 = $key->pa1;
                    }    
                    
                    #Calculamos el Promedio
                    $indice = ($pa1/$prom205)*100;  


                    #Actualizamos la tabla sgajusts con e indice para cada id serie
                    $ajustSerie = DB::table('sgajusts')
                        ->where([
                                ['id_finca','=',$id_finca],
                                ['id_serie','=',$series->id],
                                ])
                        ->update([
                                  'c1'         =>$indice, 
                                  'updated_at' => $timesTamps
                                 ]);

                    $rpa1 = ((($proceso->peso - $series->pesoi) / $edad) *$pGPesoAjustadoAlDestete ) + $series->pesoi;    
                        
                    $pajserie = DB::table('sganims')
                            ->where('id',$series->id)
                            ->where('id_finca', $finca->id_finca)
                            ->update([
                                      'pa1'           =>$rpa1, 
                                      'updated_at'    => $timesTamps
                                    ]);       
                    

                } elseif ($proceso->caso_tipo=="PR") {

                    # Verificamos si la serie esta incluida en una monta activa
                    $pre_culminada = null; # Aseguramos que la preñez se crea con estatus activa

                    # Transformamos los meses en dias para poder incluir los tiempos en decimales
                    $tiempoPrenezAuto = $proceso->mesespre * 30;  # Tiempo preñez dado por el palapdor expresado en dias

                    # Calculos partiendo del tiempo de preñez y la fecha de registro
                    # $fepre  = Carbon::parse($proceso->fecha)->subMonth($proceso->mesespre)->format('Y-m-d');
                    # Fecha estimada de prenez calculada en dias.
                    $fepre  = Carbon::parse($proceso->fecha)->subDays($tiempoPrenezAuto)->format('Y-m-d');
                    
                    $faproparto = Carbon::parse($fepre)->addDay($tgesta)->format('Y-m-d');
                    $fecas = Carbon::parse($fepre)->addDay($tsecado)->format('Y-m-d');
                   

                     # Calculo de IER | IDA

                    if (is_null($series->fecup)) {
                        $ier = 0; 
                        $ida = 0;
                    } else {
                        $ier = Carbon::parse($series->faproparto)->diffInDays($series->fecup);
                        $ida = Carbon::parse($fepre)->diffInDays($series->fecup);
                    }

                    $diaprenez = null; # Iniciamos en null. 
                    # Buscamos la monta activa
                    #$series_id = $series->id; 
                    $series_id = $series->id; 
                
                    # Iniciamos las variables
                    $ciclo_id       = null;  
                    $toropaj        = null;
                    $torotemp       = null;
                    $nomi           = null;
                    $data           = null; 
                    $estemporada    = 0;
                    $tempid         = null;

                    $loteMonta_id   = null;
                    $temp_reprod_id = null;
                    
                    # Se hace un 
                    $metodo         = 'Monta Natural (Libre)'; # Hardcode
                    
                    $retValMonta    = null;
                    $ultServicio    = null;
                    $fechaServicio  = null;
                    
               
                    # Buscamos si existe algun registro de preñez en la serie
                    $buscaPrenez = \App\Models\sgprenhez::where('id_serie','=',$series->id)
                        ->where([
                                ['id_finca',$id_finca],
                                ])
                        ->get();

                    foreach ($buscaPrenez as $key ) {
                        $fep = $key->fepre; # Fecha de Preñez
                        $idprenez= (int) $key->id; # id de registro de preñez para el Update
                        $preCulminada = $key->pre_culminada; 

                    }  

                    # Se confima si no vienen vacios.
                    # Aca se actualiza las variables de Padres, ya que viene confirmado del TC.
                   
                    $toropaj = (is_null($proceso->toropaj)) ? $toropaj: $proceso->toropaj ;
                    
                    $torotemp   = (is_null($proceso->torotemp)) ? $torotemp : $proceso->torotemp ;
                    
                    $data = (is_null($proceso->data)) ? $data : $proceso->data;

                    # Ahora validamos si se trata de una temporada o no. 

                    if(!is_null($toropaj)){
                        # 1.- Si es de pajuela ubicamos su servicio. 
                        $lastService = DB::table('sgservs')
                            ->where([
                                    ['id_finca',$id_finca],
                                    ['id_serie',$proceso->id_serie],
                                    ['paju','=',$toropaj]
                                    ])
                            ->orderBy('fecha','DESC')
                            ->first();
                        
                        $estemporada = $lastService->estemporada;
                        $ciclo_id    = $lastService->id_ciclo;
                        $tempid      = $lastService->tempid;
                        $fechaServicio = $lastService->fecha;
                        $nomi          = $lastService->nomi; 
                        $metodo        ='Inseminación Artificial / Monta Controlada'; 
                    }elseif(!is_null($torotemp) || !is_null($data)){
                        # Si existe toro o data es por que fue echo por monta. 
                        $retVal = (!is_null($torotemp)) ? $torotemp : $data ;
                        $arrRetVal = explode(',',$retVal);

                        # Validamos si se trata un servicio unitoro o toros en monta. 

                        $lastService = DB::table('sgservs')
                            ->where([
                                    ['id_finca',$id_finca],
                                    ['id_serie',$proceso->id_serie],
                                    ])
                            ->whereIn('toro',$arrRetVal)
                            ->orderBy('fecha','DESC')
                            ->first();

                        # Comprobamos Toros y Toros
                        $lastMonta = DB::table('sgmontas')
                            ->whereIn('serie',$arrRetVal)
                            ->orderBy('fecreg','DESC')
                            ->first(); 
                        # Se comprueba    
                        if(!is_null($lastService)){
                            $estemporada = $lastService->estemporada;
                            $ciclo_id    = $lastService->id_ciclo;
                            $tempid      = $lastService->tempid;
                            $fechaServicio = $lastService->fecha;
                            $nomi          = $lastService->nomi; 
                        }elseif(!is_null($lastMonta)){
                            $estemporada = 1;
                            $tempid      = $lastMonta->tempid;
                            
                            $loteMonta = DB::table('sglotemontas')
                                ->where([
                                        ['id_lotemonta',$lastMonta->id_lotemonta],
                                        ])
                                ->first();            
                            $ciclo_id = $loteMonta->id_ciclo;    

                        }
                    }
                    
                    # Creamos la Prenez
                    # Si existe la preñez       
                    if ($buscaPrenez->count()>0) {

                        # Si exite calculamos los días transcurridos de gestación.
                        $tgc = Carbon::parse($proceso->fecha)->diffInDays($fep);//Tiempo de Gestación Trasncurridos
                        # Existe la preñez pero esta fuera del tiempo de gestación

                        if ( $tgc > $tgesta ) {
                              
                            try{
                                
                                $updatePrenez = DB::table('sgprenhezs')
                                      ->where([
                                              ['id','=',$idprenez],  
                                              ])
                                      ->update(['fecap'      =>$faproparto,
                                                'fecas'      =>$fecas,
                                                'fecser'     =>$fechaServicio,
                                                'toropaj'    =>$toropaj,
                                                'nomi'       =>$nomi,
                                                'torotemp'   =>$torotemp,
                                                'fregp'      =>$proceso->fecha,
                                                'intdiaabi'  =>$ida,
                                                'intestpar'  =>$ier,
                                                'pesopre'    =>$series->pesoactual,
                                                'mesespre'   =>$proceso->mesespre,
                                                'dias_prenez'=>$diaprenez,
                                                'metodo'        =>$metodo,
                                                'pre_culminada' =>$pre_culminada,    
                                                'estemporada'   =>$estemporada,
                                                'id_ciclo'      =>$ciclo_id,
                                                'tempid'        =>$tempid,
                                                'fepre'      =>$fepre,
                                                'data'       =>$data,
                                                'updated_at' =>$timesTamps]); 
                                
                                #Si no hay error regisramos la preñez es verdadera
                                $prenez = 1;   
                                
                                }catch (\Illuminate\Database\QueryException $e){
                                
                                #Si no hay error preñez es falsa
                                $prenez = 0; 
                                
                                return back()->with('mensaje', 'error');
                            }
                        
                            # ->| Se registran las nuevas Preñez en el historial. 
                        
                            $historias = 0;

                            $prenezHistorial = new \App\Models\sgprenhez_historico;

                                $prenezHistorial->id_serie  = $series->id;
                                $prenezHistorial->serie     = $series->serie;
                                $prenezHistorial->fecap     = $faproparto;
                                $prenezHistorial->fecas     = $fecas;
                                $prenezHistorial->fecser    = $fechaServicio;

                                $prenezHistorial->toropaj   = $toropaj;
                                $prenezHistorial->nomi      = $nomi;
                                $prenezHistorial->torotemp  = $torotemp;

                                $prenezHistorial->fregp     = $proceso->fecha;
                                $prenezHistorial->intdiaabi = $ida;
                                $prenezHistorial->intestpar = $ier;
                                $prenezHistorial->pesopre   = $series->pesoactual;
                                $prenezHistorial->dias_prenez   = $diaprenez;
                                $prenezHistorial->mesespre      = $proceso->mesespre;
                                $prenezHistorial->metodo        = $metodo;
                                $prenezHistorial->fepre         = $fepre;

                                $prenezHistorial->id_ciclo  = $ciclo_id;
                                $prenezHistorial->id_finca  = $id_finca;
                                $prenezHistorial->data      = $data;
                                $prenezHistorial->pre_culminada = $pre_culminada;
                                $prenezHistorial->estemporada   = $estemporada;
                                $prenezHistorial->tempid        = $tempid;

                            $prenezHistorial-> save();  

                            # se genera una redundancia de codigo por haber dos procesos que admiten cambio de tipo

                            # Simplificación de código (Mejora)
                            #Buscamos la tipologia actual 
                            $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$series->id_tipologia)->get();

                            #Obtenemos todos parametros de la tipologia

                            foreach ($tipoActual as $key ) {
                                $tipologiaName  = $key->nombre_tipologia;
                                $edad           = $key->edad;
                                $peso           = $key->peso;
                                $destetado      = $key->destetado;
                                $sexo           = $key->sexo;
                                $nro_monta      = $key->nro_monta;
                                $prenada        = $key->prenada;
                                $parida         = $key->parida;
                                $tienecria      = $key->tienecria;
                                $criaviva       = $key->criaviva;
                                $ordenho        = $key->ordenho;
                                $detectacelo    = $key->detectacelo;
                                $idtipo         = $key->id_tipologia;
                            }

                            #Obtenemos la tipologia anterior
                            $tipoAnterior = $tipologiaName;
                            $nroMonta = $series->nro_monta;

                    
                            # Jorra
                            if( ($edad>0) && ($destetado==1) && ($nro_monta>=0) && ($prenada==0) && ($parida==1) && ($tienecria==1) && ($criaviva==0) && ($ordenho==0) && ($detectacelo==0) && ($sexo==0) ){ 

                                $tienecria = 0;
                            }
                        
                            # Actualizamos si se efectua la preñez.
                            $tipologiaNueva = DB::table('sgtipologias')
                                ->where([
                                        ['id_especie','=',$especie_finca],
                                        ['destetado','=',$destetado],
                                        ['sexo','=',$sexo],
                                        ['nro_monta','<=',$nroMonta],
                                        ['prenada','=',$prenez],
                                        ])
                                ->where([
                                        ['parida','=',$parida],
                                        ['tienecria','=',$tienecria],
                                        ['criaviva','=',$criaviva],
                                        ['ordenho','=',$ordenho],
                                        ['detectacelo','=',$detectacelo],
                                        ])
                                ->get();
                                                    
                                foreach ($tipologiaNueva as $key ) {
                                    $tipologiaName  = $key->nombre_tipologia;
                                    $idtipo         = $key->id_tipologia;
                                    $edad           = $key->edad;
                                    $peso           = $key->peso;
                                    $destetado      = $key->destetado;
                                    $sexo           = $key->sexo;
                                    $nro_monta      = $key->nro_monta;
                                    $prenada        = $key->prenada;
                                    $parida         = $key->parida;
                                    $tienecria      = $key->tienecria;
                                    $criaviva       = $key->criaviva;
                                    $ordenho        = $key->ordenho;
                                    $detectacelo    = $key->detectacelo;
                                }   

                                $idTipologiaNueva   = $idtipo;
                                $nuevaTipologiaName = $tipologiaName; 
                                
                                # Actualizamos la tabla de monta con el nombre de tipologia nueva o saliente
                                $tipoSaliente = DB::table('sgmontas')
                                        ->where([
                                                ['id_serie','=',$series->id],
                                                ['id_lotemonta','=', $loteMonta_id],
                                                ])
                                        ->update(['tipologia_salida'=>$nuevaTipologiaName,
                                                  'updated_at'      =>$timesTamps    
                                                 ]); 
                                                        # Fin de Tabla sgmv1
                         
                                # Actualiza el campo fecha del último Preñez y la tipologia . 
                                $ultimaPrenez = DB::table('sganims')
                                    ->where([
                                            ['id','=',$series->id],
                                            ['id_finca','=', $id_finca],
                                            ])
                                    ->update(['fecupre'     =>$fepre,
                                              'tipo'        =>$nuevaTipologiaName,
                                              'id_tipologia'=>$idTipologiaNueva,
                                              'tipoanterior'=>$tipoAnterior,
                                              'prenada'     =>$prenada,
                                              'parida'      =>$parida,
                                              'tienecria'   =>$tienecria,
                                              'criaviva'    =>$criaviva,
                                              'ordenho'     =>$ordenho,
                                              'detectacelo' =>$detectacelo,
                                              'updated_at'  =>$timesTamps  
                                            ]); 
                                # Actualizamos a tabla mvmadres   
                                        
                                #Buscamos el Numero de parto que tiene la serie
                                $nroParto = DB:: table('sgpartos')
                                    ->where([
                                            ['id_finca','=',$id_finca],
                                            ['id_serie','=',$series->id],
                                            ])
                                    ->get();

                                #Buscamos el Numero de abortos que tiene la serie
                                $nroAborto = DB:: table('sgabors')
                                    ->where([
                                            ['id_finca','=',$id_finca],
                                            ['id_serie','=',$series->id],
                                            ])
                                    ->get();

                                #Buscamos el Numero de abortos que tiene la serie
                                $nroServicios = DB:: table('sgservs')
                                    ->where([
                                            ['id_finca','=',$id_finca],
                                            ['id_serie','=',$series->id],
                                            ])
                                    ->get();        

                                $npartos    = $nroParto->count(); 
                                $nabortos   = $nroAborto->count();
                                $nservicios = $nroServicios->count(); 


                                /* 
                                * Para Crear el registro primero se verifica que la serie no tenga
                                * Un Registro en la tabla. 
                                */
                                $buscaMvMadre = \App\Models\sgmvmadre::where('id_serie','=',$series->id)
                                        ->where('id_finca','=',$id_finca)
                                        ->get();

                                /*
                                foreach ($buscaMvMadre as $key ) {
                                    $idmadre= $key->id_serie; 
                                } 
                                */  

                                if ($buscaMvMadre->count()>0) 
                                {
                                    # Si existe, actualizamos los registros 
                                    try{

                                    #$prenezNueva-> save();
                                    $updateMvMadre = DB::table('sgmvmadres')
                                        ->where([
                                                ['id_serie','=',$series->id],
                                                ['id_finca',$id_finca],
                                                ])
                                        ->update(['fnac'        =>$series->fnac,
                                                  'tipologia'   =>$nuevaTipologiaName,
                                                  'id_tipologia'=>$idTipologiaNueva,
                                                  'npartos'     =>$npartos,
                                                  'nabortos'    =>$nabortos,
                                                  'nservicios'  =>$nservicios,
                                                  'lote'        =>$series->lote,
                                                  'observacion' =>$series->observa,
                                                  'faproxparto' =>$faproparto,
                                                  'IDA'         =>$ida,
                                                  'fepre'       =>$fepre,
                                                  'fecs'        =>$fechaServicio,
                                                  'fecup'       =>$series->fecup,
                                                  'vaquera'     =>null,    
                                                  #'id_finca'    =>$id_finca,
                                                  'updated_at' =>$timesTamps]); 
                                
                                    }catch (\Illuminate\Database\QueryException $e){
                                        return back()->with('mensaje', 'info');
                                    }       
                                } else {
                                
                                    $mvMadreNueva = new \App\Models\sgmvmadre;
                                        $mvMadreNueva->id_serie     = $series->id;
                                        $mvMadreNueva->codmadre     = $series->serie;
                                        $mvMadreNueva->fnac         = $series->fnac;
                                        $mvMadreNueva->tipologia    = $nuevaTipologiaName;
                                        $mvMadreNueva->id_tipologia = $idTipologiaNueva;
                                        $mvMadreNueva->npartos      = $npartos;
                                        $mvMadreNueva->nabortos     = $nabortos;
                                        $mvMadreNueva->nservicios   = $nservicios;
                                        $mvMadreNueva->lote         = $series->lote;
                                        $mvMadreNueva->observacion  = $series->observa;
                                        $mvMadreNueva->faproxparto  = $faproparto;
                                        $mvMadreNueva->IDA          = $ida;
                                        $mvMadreNueva->fepre        = $fepre;
                                        $mvMadreNueva->fecs         = $fechaServicio;
                                        $mvMadreNueva->fecup        = $series->fecup;
                                        $mvMadreNueva->vaquera      = null;
                                        $mvMadreNueva->id_finca     = $id_finca;

                                    $mvMadreNueva->save();                                     
                                
                                }
                                
                                # FIN mvmadres                                           

                        } 
                        
                        if ( $tgc <= $tgesta ){
                             
                            # Se actualiza el tiempo de preñez 
                                try{

                                    $updatePrenez = DB::table('sgprenhezs')
                                        ->where([
                                                ['id','=',$idprenez],  
                                                ])
                                        ->update(['fecap'      =>$faproparto,
                                                  'fecas'      =>$fecas,
                                                  'fecser'     =>$fechaServicio,
                                                  'toropaj'    =>$toropaj,
                                                  'nomi'       =>$nomi,
                                                  'torotemp'   =>$torotemp,
                                                  'fregp'      =>$proceso->fecha,
                                                  'intdiaabi'  =>$ida,
                                                  'intestpar'  =>$ier,
                                                  'pesopre'    =>$series->pesoactual,
                                                  'mesespre'   =>$proceso->mesespre,
                                                  'dias_prenez'=>$diaprenez,
                                                  'metodo'        =>$metodo,
                                                  'pre_culminada' =>$pre_culminada,    
                                                  'fepre'         =>$fepre,
                                                  'id_ciclo'    => $ciclo_id,
                                                  'estemporada'   => $estemporada,
                                                  'data'          =>$data,
                                                  'tempid'        =>$tempid,  
                                                  'updated_at'    =>$timesTamps]); 
                                    
                                    # Si no hay error regisramos la preñez es verdadera
                                    # $prenez = 1;    
                           
                                }catch (\Illuminate\Database\QueryException $e){
                                
                                    # Si no hay error preñez es falsa
                                    # $prenez = 0; 
                           
                                    #return back()->with('mensaje', 'error');
                                }

                        
                                # ->| Se registran las nuevas Preñez en el historial. 
                        
                                $historias = 0;

                                $prenezHistorial = DB::table('sgprenhez_historicos')
                                    ->where([
                                            ['id_serie',$series->id],
                                            ['fepre','=',$fepre]
                                            ])
                                    ->update([ 
                                              'fecap'   => $faproparto,
                                              'fecas'   => $fecas,
                                              'fecser'  => $fechaServicio,
                                              'toropaj' => $toropaj,
                                              'nomi'        => $nomi,
                                              'torotemp'    => $torotemp,

                                              'intdiaabi'   => $ida,
                                              'intestpar'   => $ier,
                                              'pesopre'     => $series->pesoactual,

                                              'mesespre'    => $proceso->mesespre,
                                              'dias_prenez' => $diaprenez,
                                              'metodo'      => $metodo,
                                             # 'fepre'       => $fepre,

                                              'id_ciclo'    => $ciclo_id,
                                              'id_finca'    => $id_finca,
                                              'pre_culminada'   => $pre_culminada,
                                              'data'            => $data,
                                              'estemporada'     => $estemporada,
                                              'tempid'          => $tempid,
                                              'updated_at'      => $timesTamps
                                             ]);

                                # Actualiza el campo fecha del último Preñez y la tipologia . 
                                $ultimaPrenez = DB::table('sganims')
                                    ->where([
                                            ['id','=',$series->id],
                                            ['id_finca','=', $id_finca],
                                            ])
                                    ->update(['fecupre'     =>$fepre,
                                             # 'prenada'     =>$prenada,
                                             # 'parida'      =>$parida,
                                             # 'tienecria'   =>$tienecria,
                                             # 'criaviva'    =>$criaviva,
                                             # 'ordenho'     =>$ordenho,
                                             # 'detectacelo' =>$detectacelo,
                                              'updated_at'  =>$timesTamps  
                                            ]);          
                        } # End If

                    }else{

                            # Identifica si el registro proviene de una temporada
                            # 0 = Registro no es de temporada / 1 = Registro es de una temporada
                                
                            #$estemporada= 1; 
                                
                            # ->| Se registran los nuevos Celos
                                
                            $prenezNueva = new \App\Models\sgprenhez;

                                $prenezNueva->id_serie  = $series->id;
                                $prenezNueva->serie     = $series->serie;
                                $prenezNueva->fecap     = $faproparto;
                                $prenezNueva->fecas     = $fecas;
                                $prenezNueva->fecser    = $fechaServicio;

                                $prenezNueva->toropaj   = $toropaj;
                                $prenezNueva->nomi      = $nomi;
                                $prenezNueva->torotemp  = $torotemp;

                                $prenezNueva->fregp     = $proceso->fecha;
                                $prenezNueva->intdiaabi = $ida;
                                $prenezNueva->intestpar = $ier;
                                $prenezNueva->pesopre   = $series->pesoactual;
                                $prenezNueva->dias_prenez   = $diaprenez;
                                $prenezNueva->mesespre      = $proceso->mesespre;
                                $prenezNueva->metodo    = $metodo;
                                $prenezNueva->fepre     = $fepre;

                                $prenezNueva->id_ciclo  = $ciclo_id;
                                $prenezNueva->tempid    = $tempid;
                                $prenezNueva->id_finca  = $id_finca;
                                $prenezNueva->data      = $data;
                                $prenezNueva->pre_culminada = $pre_culminada;
                                $prenezNueva->estemporada   = $estemporada;

                            try{
                                $prenezNueva-> save();
                                $prenez = 1;    

                            }catch (\Illuminate\Database\QueryException $e){
                               $prenez = 0; 
                               return back()->with('mensaje', 'error');
                            }
                            
                            # ->| Se registran los nuevos Celos en el historial. 
                                
                            $historias = 0;

                            $prenezHistorial = new \App\Models\sgprenhez_historico;

                                $prenezHistorial->id_serie  = $series->id;
                                $prenezHistorial->serie     = $series->serie;
                                $prenezHistorial->fecap     = $faproparto;
                                $prenezHistorial->fecas     = $fecas;
                                $prenezHistorial->fecser    = $fechaServicio;

                                $prenezHistorial->toropaj   = $toropaj;
                                $prenezHistorial->nomi      = $nomi;
                                $prenezHistorial->torotemp  = $torotemp;

                                $prenezHistorial->fregp         = $proceso->fecha;
                                $prenezHistorial->intdiaabi     = $ida;
                                $prenezHistorial->intestpar     = $ier;
                                $prenezHistorial->pesopre       = $series->pesoactual;
                                $prenezHistorial->dias_prenez   = $diaprenez;
                                $prenezHistorial->mesespre      = $proceso->mesespre;
                                $prenezHistorial->metodo    = $metodo;
                                $prenezHistorial->fepre     = $fepre;

                                $prenezHistorial->id_ciclo = $ciclo_id;
                                $prenezHistorial->id_finca = $id_finca;
                                $prenezHistorial->data     = $data;
                                $prenezHistorial->pre_culminada = $pre_culminada;
                                $prenezHistorial->estemporada   = $estemporada;
                                $prenezHistorial->tempid        = $tempid;

                            $prenezHistorial-> save(); 

                            #Buscamos la tipologia actual 
                    
                            $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$series->id_tipologia)->get();
                            #Obtenemos todos parametros de la tipologia

                            foreach ($tipoActual as $key ) {
                                $tipologiaName = $key->nombre_tipologia;
                                $edad           = $key->edad;
                                $peso           = $key->peso;
                                $destetado      = $key->destetado;
                                $sexo           = $key->sexo;
                                $nro_monta      = $key->nro_monta;
                                $prenada    = $key->prenada;
                                $parida     = $key->parida;
                                $tienecria  = $key->tienecria;
                                $criaviva   = $key->criaviva;
                                $ordenho    = $key->ordenho;
                                $detectacelo    = $key->detectacelo;
                                $idtipo         = $key->id_tipologia;
                            }

                            # Jorra
                            if( ($edad>0) && ($destetado==1) && ($nro_monta>=0) && ($prenada==0) && ($parida==1) && ($tienecria==1) && ($criaviva==0) && ($ordenho==0) && ($detectacelo==0) && ($sexo==0) ){ 

                                    $tienecria = 0;
                             }
                            

                            #Obteneos la tipologia anterior
                            $tipoAnterior = $tipologiaName;

                            # Se cambiará de lugar
                            $nroMonta = $series->nro_monta;


                            # Actualizamos si se efectua la preñez.
                            $tipologia= DB::table('sgtipologias')
                                ->where([
                                      #  ['edad','=',$edad],
                                      #  ['peso','=',$peso],
                                        ['destetado','=',$destetado],
                                        ['sexo','=',$sexo],
                                        ['nro_monta','<=',$nroMonta],
                                        ['prenada','=',$prenez],
                                        ['parida','=',$parida],
                                        ['tienecria','=',$tienecria],
                                        ['criaviva','=',$criaviva],
                                        ['ordenho','=',$ordenho],
                                        ['detectacelo','=',$detectacelo],
                                        ['id_especie','=',$especie_finca],
                                        ])
                                ->get();
                                
                            foreach ($tipologia as $key ) {
                                $tipologiaName = $key->nombre_tipologia;
                                $idtipo         = $key->id_tipologia;
                                $edad       = $key->edad;
                                $peso       = $key->peso;
                                $destetado  = $key->destetado;
                                $sexo       = $key->sexo;
                                $nro_monta  = $key->nro_monta;
                                $prenada    = $key->prenada;
                                $parida     = $key->parida;
                                $tienecria  = $key->tienecria;
                                $criaviva   = $key->criaviva;
                                $ordenho    = $key->ordenho;
                                $detectacelo = $key->detectacelo;
                            }   

                            $idTipologiaNueva   = $idtipo;
                            $nuevaTipologiaName = $tipologiaName;   
                            
                            # Actualizamos si se efectua la preñez.
                                        
                            # Actualizamos la tabla de monta con el nombre de tipologia nueva o saliente
                            $tipoSaliente = DB::table('sgmontas')
                                    ->where([
                                            ['id_serie','=',$series->id],
                                            ['id_lotemonta','=', $loteMonta_id],
                                            ])
                                    ->update(['tipologia_salida'=>$nuevaTipologiaName,
                                              'updated_at'      =>$timesTamps    
                                             ]);  
                                                    # Fin de Tabla sgmv1
                         
                            # Actualiza el campo fecha del último Preñez y la tipologia . 
                            $ultimaPrenez = DB::table('sganims')
                                ->where([
                                        ['id','=',$series->id],
                                        ['id_finca','=', $id_finca],
                                        ])
                                ->update(['fecupre'     =>$fepre,
                                          'tipo'        =>$nuevaTipologiaName,
                                          'id_tipologia'=>$idTipologiaNueva,
                                          'tipoanterior'=>$tipoAnterior,
                                          'prenada'     =>$prenada,
                                          'parida'      =>$parida,
                                          'tienecria'   =>$tienecria,
                                          'criaviva'    =>$criaviva,
                                          'ordenho'     =>$ordenho,
                                          'detectacelo' =>$detectacelo,
                                          'updated_at'  =>$timesTamps  
                                        ]); 
                            # Actualizamos a tabla mvmadres   
                                        
                            #Buscamos el Numero de parto que tiene la serie
                            $nroParto = DB:: table('sgpartos')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['id_serie','=',$series->id],
                                        ])
                                ->get();

                            #Buscamos el Numero de abortos que tiene la serie
                            $nroAborto = DB:: table('sgabors')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['id_serie','=',$series->id],
                                        ])
                                ->get();

                            #Buscamos el Numero de abortos que tiene la serie
                            $nroServicios = DB:: table('sgservs')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['id_serie','=',$series->id],
                                        ])
                                ->get();        

                            $npartos    = $nroParto->count(); 
                            $nabortos   = $nroAborto->count();
                            $nservicios = $nroServicios->count(); 

                            # Actualizamos la tabla mvmadres
                                    
                            $fecsistema = Carbon::now();
                            /* 
                            * Para Crear el registro primero se verifica que la serie no tenga
                            * Un Registro en la tabla. 
                            */
                            $buscaMvMadre = \App\Models\sgmvmadre::where('id_serie','=',$series->id)
                                    ->where('id_finca','=',$id_finca)
                                    ->get();

                            foreach ($buscaMvMadre as $key ) {
                                $idmadre= $key->id_serie; 
                            }   

                            if ($buscaMvMadre->count()>0) 
                            {
                                # Si existe, actualizamos los registros 
                                try{

                                #$prenezNueva-> save();
                                $updateMvMadre = DB::table('sgmvmadres')
                                    ->where([
                                            ['id_serie','=',$idmadre],
                                            ['id_finca',$id_finca],
                                            ])
                                    ->update(['fnac'        =>$series->fnac,
                                              'tipologia'   =>$nuevaTipologiaName,
                                              'id_tipologia'=>$idTipologiaNueva,
                                              'npartos'     =>$npartos,
                                              'nabortos'    =>$nabortos,
                                              'nservicios'  =>$nservicios,
                                              'lote'        =>$series->lote,
                                              'observacion' =>$series->observa,
                                              'faproxparto' =>$faproparto,
                                              'IDA'         =>$ida,
                                              'fepre'       =>$fepre,
                                              'fecs'        =>$fechaServicio,
                                              'fecup'       =>$series->fecup,
                                              'vaquera'     =>null,    
                                              #'id_finca'    =>$id_finca,
                                              'updated_at' =>$timesTamps]); 
                            
                                }catch (\Illuminate\Database\QueryException $e){
                                    return back()->with('mensaje', 'info');
                                }       
                            } else {
                            
                                $mvMadreNueva = new \App\Models\sgmvmadre;
                                    $mvMadreNueva->id_serie     = $series->id;
                                    $mvMadreNueva->codmadre     = $series->serie;
                                    $mvMadreNueva->fnac         = $series->fnac;
                                    $mvMadreNueva->tipologia    = $nuevaTipologiaName;
                                    $mvMadreNueva->id_tipologia = $idTipologiaNueva;
                                    $mvMadreNueva->npartos      = $npartos;
                                    $mvMadreNueva->nabortos     = $nabortos;
                                    $mvMadreNueva->nservicios   = $nservicios;
                                    $mvMadreNueva->lote         = $series->lote;
                                    $mvMadreNueva->observacion  = $series->observa;
                                    $mvMadreNueva->faproxparto  = $faproparto;
                                    $mvMadreNueva->IDA          = $ida;
                                    $mvMadreNueva->fepre        = $fepre;
                                    $mvMadreNueva->fecs         = $fechaServicio;
                                    $mvMadreNueva->fecup        = $series->fecup;
                                    $mvMadreNueva->vaquera      = null;
                                    $mvMadreNueva->id_finca     = $id_finca;

                                $mvMadreNueva->save();                                     
                            
                            }
                            
                            # FIN mvmadres                    
                    }


                    # Cuenta las montas en general.
                    $contadorMonta = DB::table('sgmontas')
                        ->where([
                                ['id_serie', $series->id],
                                ])
                        ->count();    
                    
                    # Hacemos un count, para comprobar si la serie participa en una monta activa para asignar su nro de monta.

                    $temporadaActiva = DB::table('sgtempreprods')
                        ->join('sgciclos','sgciclos.id_temp_reprod','=','sgtempreprods.id')
                        ->join('sglotemontas','sglotemontas.id_ciclo','=','sgciclos.id_ciclo')
                        ->join('sgmontas','sgmontas.id_lotemonta','=', 'sglotemontas.id_lotemonta')
                        ->where([
                                ['sgtempreprods.fecdefcierre',null],
                                ['sgtempreprods.id_finca',$id_finca],
                                ['sgmontas.id_serie',$series->id],
                                ])
                        ->get();
            
                    $nroMonta = $series->nro_monta;

                    # Aqui se valida que el númro de monta no esté actulizado 
                    if ($series->nro_monta<$contadorMonta) {
                        if ( ($series->sexo==0) && ($temporadaActiva->count()>0) ) {
                            $nroMonta = $series->nro_monta + 1;  
                        }
                    }  

                    $updateNroMonta = DB::table('sganims')
                        ->where([
                                ['id',$series->id],
                                ['id_finca',$id_finca],
                                ]) 
                        ->update([
                                  'nro_monta' => $nroMonta, 
                                 ]);         

                    # Actualizamos la tabla sgmv1

                    $casoP = "PREÑ"; //hardcode

                    $mv1Nueva = new \App\Models\sgmv1;

                        $mv1Nueva->id_serie = $series->id;
                        $mv1Nueva->codmadre = $series->serie;
                        $mv1Nueva->serie_hijo   = null;
                        $mv1Nueva->caso         = $casoP;

                        $mv1Nueva->id_finca = $id_finca;

                    $mv1Nueva->save();  

                    
                } elseif ($proceso->caso_tipo=="PP") {

                    # Creamos el Peso General 
                     $destetado = 0; #1 = peso de destete
                    
                    # Ubicamos la serie para el registro de peso
                    $series = \App\Models\sganim::findOrFail($proceso->id_serie);   

                    # 2.2.- Validamos que el peso no venga en nulo o vacio
                    if ( ($proceso->peso==null) or ($proceso->peso==0) ) {
                        return back()->with('alert','El Peso para la Serie ' .$series->serie.' está en 0 o vacío'); 
                    }

                    #Identificamos si el peso actual es null entonces colocamos el peso inicial
                    $retVal = (is_null($series->pesoactual)) ? $series->pesoi : $series->pesoactual;
                    $pesoActual = $retVal; 
                     
                    $timeVal = (is_null($series->fulpes)) ? $series->fecr : $series->fulpes; 
                     
                    $dias = Carbon::parse($timeVal)->diffInDays($proceso->fecha);

                    # Validamos que el número de dias sea mayor 0, sino la ganancia de peso es igual 0
                    if ($dias > 0) {
                         #Calculamos la ganancia de peso para cada serie
                         $gdp = round(($proceso->peso - $pesoActual)/$dias,2);
                    } else {
                         $gdp = 0; 
                    }

                    $pesoGanado = $gdp * $dias;

                    # Comprobamos si existe un registro de peso para la fecha  
                    $buscaRegPeso = \App\Models\sgpeso::where([
                                ['id_finca',$finca->id_finca],
                                ['id_serie',$series->id],
                                ['fecha','=',$proceso->fecha],
                                ])
                            ->get(); 

                    if (!($buscaRegPeso->count()>0) ) {
    
                        #2.2.- Guardamos la tabla peso los registros
                        $pesoNuevo = new \App\Models\sgpeso;
             
                            $pesoNuevo->id_finca    = $finca->id_finca;
                            $pesoNuevo->id_serie    = $series->id;
                            $pesoNuevo->serie       = $series->serie;
                            $pesoNuevo->peso        = $proceso->peso;
                            $pesoNuevo->peso_ant    = $pesoActual;
                            $pesoNuevo->gdp         = $gdp;
                            $pesoNuevo->dias        = $dias;
                            $pesoNuevo->pgan        = $pesoGanado;
                            $pesoNuevo->fecha       = $proceso->fecha;
                            $pesoNuevo->difdia      = $dias;
                            $pesoNuevo->destetado   = $destetado;
             
                        $pesoNuevo-> save();
                    }
                    
                    #Actualizamos el peso, la fecha del ultipo pesaje y la ganacia de peso.
                    $updatepesoserie = DB::table('sganims')
                            ->where([
                                    ['id',$series->id],
                                    ['id_finca', $finca->id_finca],
                                    ])
                            ->update(['pesoactual'    => $proceso->peso,
                                        'fulpes'      => $proceso->fecha,
                                        'ultgdp'      => $gdp,
                                        'updated_at'  => $timesTamps,
                                    ]);

                    #Una vez actualizado ubicamos las condiciones para el cambio automático de tipologia
                    # 1.- Identificamos el tipo de series es decir,  Si es H 
                    # y cumple con los parametros de Mauta
        
                    if (($series->sexo == 0) and ($series->destatado==1) and ($series->nro_monta==0) and 
                    ($series->prenada==0) and ($series->parida==0) and ($series->tienecria==0) and 
                    ($series->criaviva==0) and ($series->ordenho==0) and($series->detectacelo==0) )  {
                
                        # ubicamos su tipologia actual. 
                        $tipoActual_id      = $series->id_tipologia; 
                        $tipoActual_name    = $series->tipo;
                    
                        #Ubicamos el peso Actual
                        $pesoActual = $proceso->peso;
                
                        # Obtenemos la tipologia de cambio 
                        $tipoChange = DB::table('sgtipologias')
                                ->where([
                                        ['sexo','=',$series->sexo],
                                        ['destetado','=',$series->destatado],
                                        ['nro_monta','=',$series->nro_monta],
                                        ['prenada','=',$series->prenada],
                                        ['parida','=',$series->parida],
                                        ['tienecria','=',$series->tienecria],
                                        ['ordenho','=',$series->ordenho],
                                        ['detectacelo','=',$series->detectacelo],
                                        ])
                                ->whereBetween('peso',[$pProm_H, $pesoActual])        
                                ->get(); 
                        #Si existe un  valor entoces cambiamos la tipologia   
                        if ($tipoChange->count()>0) {
                    
                            foreach ($tipoChange as $key) {
                                $tipologia_id   = $key->id_tipologia;
                                $tipologia_name = $key->nombre_tipologia; 
                                #Parametros Tipologicos
                                $prenada        = $key->prenada;
                                $parida         = $key->parida;
                                $tienecria      = $key->tienecria;
                                $ordenho        = $key->ordenho;
                                $detectacelo    = $key->detectacelo; 

                            }
                
                        # Actualizamos la tipologia
                        $tipoUdate = DB::table('sganims')
                            ->where([
                                    ['id',$series->id],
                                    ['id_finca',$id_finca],
                                    ])
                            ->update(['tipoanterior' => $tipoActual_name,
                                      'tipo'         => $tipologia_name,
                                      'id_tipologia' => $tipologia_id,            
                                      'prenada'      => $prenada,
                                      'parida'       => $parida,
                                      'tienecria'    => $tienecria,
                                      'ordenho'      => $ordenho,
                                      'detectacelo'  => $detectacelo,
                                      'updated_at'  => $timesTamps,
                                    ]);
                        } 
                    }


                    #Una vez actualizado ubicamos las condiciones para el cambio automático de tipologia
                    # 1.- Identificamos el tipo de series es decir,  Si es M  
                    # y cumple con los parametros de Maute
        
                    if (($series->sexo == 1) and ($series->destatado==1) and ($series->nro_monta==0) and 
                    ($series->prenada==0) and ($series->parida==0) and ($series->tienecria==0) and 
                    ($series->criaviva==0) and ($series->ordenho==0) and($series->detectacelo==0) )  {
                
                        # ubicamos su tipologia actual. 
                        $tipoActual_id      = $series->id_tipologia; 
                        $tipoActual_name    = $series->tipo;
                 
                        #Ubicamos el peso Actual
                        $pesoActual = $proceso->peso;
                
                        # Obtenemos la tipologia de cambio 
                        $query = DB::table('sgtipologias')
                            ->where([
                                    ['sexo','=',$series->sexo],
                                    ['destetado','=',$series->destatado],
                                    ['nro_monta','=',$series->nro_monta],
                                    ['prenada','=',$series->prenada],
                                    ['parida','=',$series->parida],
                                    ['tienecria','=',$series->tienecria],
                                    ['ordenho','=',$series->ordenho],
                                    ['detectacelo','=',1],
                                    ])
                            ->orderBy('id_tipologia','ASC');       
               
                            ($pesoActual >= $pMax_M) ? $query->whereBetween('peso',[$pMax_M, $pesoActual]) : "";
                            ($pesoActual <= $pProm_M) ? $query->where('peso','<=',$pProm_M): "";
                            (($pesoActual>= $pProm_M) ) ? $query->whereBetween('peso',[$pProm_M, $pesoActual]):"";

                        $tipoChange = $query->get(); 
               
                        #Si existe un  valor entoces cambiamos la tipologia   
                        if ($tipoChange->count()>0) {
                    
                            foreach ($tipoChange as $key) {
                                $tipologia_id   = $key->id_tipologia;
                                $tipologia_name = $key->nombre_tipologia;
                                
                                #Parametros Tipologicos
                                $prenada        = $key->prenada;
                                $parida         = $key->parida;
                                $tienecria      = $key->tienecria;
                                $ordenho        = $key->ordenho;
                                $detectacelo    = $key->detectacelo; 
                            }
                
                            # Actualizamos la tipologia
                            $tipoUdate = DB::table('sganims')
                                ->where([
                                        ['id',$series->id],
                                        ['id_finca',$id_finca],
                                        ])
                                ->update(['tipoanterior' => $tipoActual_name,
                                          'tipo'         => $tipologia_name,
                                          'id_tipologia' => $tipologia_id,
                                          'prenada'      => $prenada,
                                          'parida'       => $parida,
                                          'tienecria'    => $tienecria,
                                          'ordenho'      => $ordenho,
                                          'detectacelo'  => $detectacelo, 
                                          'updated_at'   => $timesTamps,        
                                        ]);
                        }      
                    }

                    #Una vez actualizado ubicamos las condiciones para el cambio automático de tipologia
                    # 1.- Identificamos el tipo de series es decir,  Si es M  
                    # y cumple con los parametros de Torete
        
                    if (($series->sexo == 1) and ($series->destatado==1) and ($series->nro_monta==0) and 
                    ($series->prenada==0) and ($series->parida==0) and ($series->tienecria==0) and 
                    ($series->criaviva==0) and ($series->ordenho==0) and($series->detectacelo==1) )  {
                
                        # ubicamos su tipologia actual. 
                        $tipoActual_id      = $series->id_tipologia; 
                        $tipoActual_name    = $series->tipo;
                 
                        #Ubicamos el peso Actual
                        $pesoActual = $proceso->peso;
                
                        # Obtenemos la tipologia de cambio 
                        $query = DB::table('sgtipologias')
                            ->where([
                                    ['sexo','=',$series->sexo],
                                    ['destetado','=',$series->destatado],
                                    ['nro_monta','=',$series->nro_monta],
                                    ['prenada','=',$series->prenada],
                                    ['parida','=',$series->parida],
                                    ['tienecria','=',$series->tienecria],
                                    ['ordenho','=',$series->ordenho],
                                    ['detectacelo','=',1],
                                    ])
                            ->orderBy('id_tipologia','ASC');       
                       
                            ($pesoActual>=$pMax_M) ? $query->whereBetween('peso',[$pMax_M, $pesoActual]) : "";
                            ($pesoActual <= $pProm_M) ? $query->where('peso','<=',$pProm_M): "";
                            (($pesoActual>=$pProm_M) ) ? $query->whereBetween('peso',[$pProm_M, $pesoActual]):"";

                        $tipoChange = $query->get(); 
               
                        #Si existe un  valor entoces cambiamos la tipologia   
                        if ($tipoChange->count()>0) {
                    
                            foreach ($tipoChange as $key) {
                                $tipologia_id   = $key->id_tipologia;
                                $tipologia_name = $key->nombre_tipologia;
                                
                                #Parametros Tipologicos
                                $prenada        = $key->prenada;
                                $parida         = $key->parida;
                                $tienecria      = $key->tienecria;
                                $ordenho        = $key->ordenho;
                                $detectacelo    = $key->detectacelo; 
                            }
                
                            # Actualizamos la tipologia
                            $tipoUdate = DB::table('sganims')
                                ->where([
                                        ['id',$series->id],
                                        ['id_finca',$id_finca],
                                        ])
                                ->update(['tipoanterior' => $tipoActual_name,
                                        'tipo'           => $tipologia_name,
                                        'id_tipologia'   => $tipologia_id,
                                        'prenada'        => $prenada,
                                        'parida'         => $parida,
                                        'tienecria'      => $tienecria,
                                        'ordenho'        => $ordenho,
                                        'detectacelo'    => $detectacelo,
                                        'updated_at'  => $timesTamps,         
                                        ]);
                        } 
                    }   

                    # Creamos la Preñez

                    # Verificamos si la serie esta incluida en una monta activa
                    $pre_culminada = null; # Aseguramos que la preñez se crea con estatus activa

                    # Calculos partiendo del tiempo de preñez y la fecha de registro
                    $fepre  = Carbon::parse($proceso->fecha)->subMonth($proceso->mesespre)->format('Y-m-d') ;
                    $faproparto = Carbon::parse($fepre)->addDay($tgesta)->format('Y-m-d');
                    $fecas = Carbon::parse($fepre)->addDay($tsecado)->format('Y-m-d');
                    $tiempoPrenezAuto = ($proceso->mesespre*30);  # Tiempo preñez dado por el palapdor expresado en dias

                     # Calculo de IER | IDA

                    if (is_null($series->fecup)) {
                        $ier = 0; 
                        $ida = 0;
                    } else {
                        $ier = Carbon::parse($series->faproparto)->diffInDays($series->fecup);
                        $ida = Carbon::parse($fepre)->diffInDays($series->fecup);
                    }

                    $diaprenez = null; # Iniciamos en null. 
                    # Buscamos la monta activa
                    #$series_id = $series->id; 
                    $series_id = $series->id; 
                    $montaSerie = DB::table('sgmontas')
                        ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
                        ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
                        ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
                        ->where([
                                ['sgmontas.id_serie',$series->id],
                                ['sgciclos.id_finca',$id_finca],
                               # ['sgtempreprods.fecdefcierre', null],
                                ])
                         ->where('sgmontas.created_at',function ($qryz) use ($series_id) {
                                    $qryz->select(DB::raw('MAX(created_at) as ultmonta'))
                                         ->from('sgmontas')
                                         ->where('id_serie','=',$series_id);
                                })                            
                        ->get();   
                    
                    # Si count monaSerie > 0 es porque esta serie tiene un registro en una monta    
                    if ($montaSerie->count()>0){

                        $estemporada = 1; 
                        # Si existe en la monta obtenemos los datos
                        foreach ($montaSerie as $value) {

                            $loteMonta_id = $value->id_lotemonta;
                            $ciclo_id     = $value->id_ciclo; 
                            $temp_reprod_id = $value->id_temp_reprod; 
                           # $fechIniCiclo   = $value->fechainicialciclo;
                           # $fechFinCiclo   = $value->fechafinalciclo;
                            $tipoMonta      = $value->tipomonta;                           
                        } 

                        $metodo = $tipoMonta; 

                        # Buscamos el último servicio                        
                        $series_id = $series->id; 
                        $ultimoservicio = DB::table('sgservs')
                            ->where([
                                    ['id_serie', '=', $series->id],
                                    ['id_finca',$id_finca],
                                    ])
                            ->where('fecha',function ($qryz) use ($series_id) {
                                    $qryz->select(DB::raw('MAX(fecha) as ultserv'))
                                         ->from('sgservs')
                                         ->where('id_serie','=',$series_id);
                                })                            
                            ->get();
                             
                        #Aquí hacemos una pequeña validación para asegurarnos que existe el ultimo servicio     
                        if ( $ultimoservicio->count()>0 ) {
                            #Si existe un ervicio obtenemos la fecha de servicios
                            foreach ($ultimoservicio as $serv) {
                                $fechaServicio = $serv->fecha;
                                $pajuela       = $serv->paju; 
                            }
                            #Calculamos con la fecha y dia la diferencia
                            $diaActual = $proceso->fecha; 
                            #1.- Aqui obtenemos la comparación de la fecha del ultimo servicio. 
                            $tiempoServicio = Carbon::parse($fechaServicio)->diffInDays($diaActual); 
                        } else {
                            #Si no existe la fecha de ultimo servicio, entonces la diferencia de días
                            # es 0.
                            $fechaServicio = null; 
                            $tiempoServicio = -1; #hardcode para que pase a false y no cumpla con la condicion
                        } 

                        # Se esta Calculando para que se tenga 10 días por debajo o por encima para mejorar la eficiencia de busqueda. 
                       

                        if ( ($tiempoServicio  >= ($tiempoPrenezAuto-15) ) && ( $tiempoServicio < ($tiempoPrenezAuto+16) ) && ($tiempoServicio<>-1) ) {
                        
                            foreach ($ultimoservicio as $item) {
                                    $toropaj    = $item->paju;
                                    $torotemp   = $item->toro;
                                    $nomi       = $item->nomi; 
                            } 
                            # comprueba que es una preñez de temporada
                            #$estemporada = 1;   

                            $diaprenez = $tiempoPrenezAuto;  
                            $data   = null; 
                           
                        } else {
                          
                            $toropaj = null; # Porque no trae servicio.
                            $nomi    = null; 
                            $torotemp = null;
                            $data   = null; 

                            # Significa que a pesar de que fue inseminada la preñez puede venir de monta natural
                            # Ahora validamos en que parte de las montas natural se encuentran
                            $montaMachos = DB::table('sgmontas')
                                ->join('sgtipologias','sgtipologias.id_tipologia','=','sgmontas.idtipoentrante')
                                ->where([
                                        ['sgmontas.id_lotemonta',$loteMonta_id],
                                        ['sgtipologias.sexo',1],
                                        ])
                                ->get();
  
                            # Primero validamos que los machos no esten activos    
                            
                            # $cantMachosMontaActivo = $montaMachos->where('activo',1)->count();

                            # if($cantMachosMontaActivo>0){
                              #  return back()->with('monta','activa');
                            # }

                            #Obtenemos la fecha min y max
                            $fechaMini = $montaMachos->min('fecreg');
                            $fechaMaxi = $montaMachos->max('fecfinrepaso');



                            if( ($fepre>=$fechaMini) && ($fepre<=$fechaMaxi) )
                            {
                                $estemporada = 1; 
                            }else{
                                $estemporada = 0; 
                                #$ciclo_id    = 0;
                            }

                            #Aqui determinamos que serie Macho Segun la Fecha Estimada de Preñez
                            $serieMacho = DB::table('sgmontas')
                                ->where([
                                        ['id_lotemonta',$loteMonta_id],
                                        ])
                                ->whereBetween('fecreg',[$fechaMini,$fepre])
                                ->whereBetween('fecfinrepaso',[$fepre,$fechaMaxi])
                                ->get();
                            
                            $sM = $serieMacho->count();
                             
                            $machosParents = $serieMacho->pluck('serie')->toArray();                  
            
                            if($sM>0){
                                if($sM==1){
                                    $torotemp = implode(',', $machosParents);
                                }else{
                                    $data = implode(',', $machosParents);
                                }
                            }

                        }
    
                        # Buscamos si existe algun registro de preñez en la serie
                        $buscaPrenez = \App\Models\sgprenhez::where('id_serie','=',$series->id)
                            ->where([
                                    ['id_finca',$id_finca],
                                    ])
                            ->get();

                        foreach ($buscaPrenez as $key ) {
                            $fep = $key->fepre; # Fecha de Preñez
                            $idprenez= (int) $key->id; # id de registro de preñez para el Update
                            $preCulminada = $key->pre_culminada; 

                        }  

                        # Aca tomamos los valores que vienen de la confirmacion del TC
                        $toropaj    = $proceso->toropaj;
                        $torotemp   = $proceso->torotemp;
                        $data       = $proceso->data;


                        # Si existe la preñez       
                        if ($buscaPrenez->count()>0) {

                            # Si exite calculamos los días transcurridos de gestación.
                            $tgc = Carbon::parse($proceso->fecha)->diffInDays($fep);//Tiempo de Gestación Trasncurridos
                            # Existe la preñez pero esta fuera del tiempo de gestación

                            if ( $tgc > $tgesta ) {
                                  
                                try{
                                    
                                    $updatePrenez = DB::table('sgprenhezs')
                                          ->where([
                                                  ['id','=',$idprenez],  
                                                  ])
                                          ->update(['fecap'      =>$faproparto,
                                                    'fecas'      =>$fecas,
                                                    'fecser'     =>$fechaServicio,
                                                    'toropaj'    =>$toropaj,
                                                    'nomi'       =>$nomi,
                                                    'torotemp'   =>$torotemp,
                                                    'fregp'      =>$proceso->fecha,
                                                    'intdiaabi'  =>$ida,
                                                    'intestpar'  =>$ier,
                                                    'pesopre'    =>$series->pesoactual,
                                                    'mesespre'   =>$proceso->mesespre,
                                                    'dias_prenez'=>$diaprenez,
                                                    'metodo'        =>$metodo,
                                                    'pre_culminada' =>$pre_culminada,    
                                                    'estemporada'   =>$estemporada,
                                                    'id_ciclo'      =>$ciclo_id,
                                                    'fepre'      =>$fepre,
                                                    'data'       =>$data,
                                                    'updated_at' =>$timesTamps]); 
                                    
                                    #Si no hay error regisramos la preñez es verdadera
                                    $prenez = 1;   
                                    
                                    }catch (\Illuminate\Database\QueryException $e){
                                    
                                    #Si no hay error preñez es falsa
                                    $prenez = 0; 
                                    
                                    return back()->with('mensaje', 'error');
                                }
                            
                                # ->| Se registran las nuevas Preñez en el historial. 
                            
                                $historias = 0;

                                $prenezHistorial = new \App\Models\sgprenhez_historico;

                                    $prenezHistorial->id_serie  = $series->id;
                                    $prenezHistorial->serie     = $series->serie;
                                    $prenezHistorial->fecap     = $faproparto;
                                    $prenezHistorial->fecas     = $fecas;
                                    $prenezHistorial->fecser    = $fechaServicio;

                                    $prenezHistorial->toropaj   = $toropaj;
                                    $prenezHistorial->nomi      = $nomi;
                                    $prenezHistorial->torotemp  = $torotemp;

                                    $prenezHistorial->fregp     = $proceso->fecha;
                                    $prenezHistorial->intdiaabi = $ida;
                                    $prenezHistorial->intestpar = $ier;
                                    $prenezHistorial->pesopre   = $series->pesoactual;
                                    $prenezHistorial->dias_prenez   = $diaprenez;
                                    $prenezHistorial->mesespre      = $proceso->mesespre;
                                    $prenezHistorial->metodo        = $metodo;
                                    $prenezHistorial->fepre         = $fepre;

                                    $prenezHistorial->id_ciclo  = $ciclo_id;
                                    $prenezHistorial->id_finca  = $id_finca;
                                    $prenezHistorial->data      = $data;
                                    $prenezHistorial->pre_culminada = $pre_culminada;
                                    $prenezHistorial->estemporada   = $estemporada;

                                $prenezHistorial-> save();  

                                # se genera una redundancia de codigo por haber dos procesos que admiten cambio de tipo

                                # Simplificación de código (Mejora)
                                #Buscamos la tipologia actual 
                                $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$series->id_tipologia)->get();

                                #Obtenemos todos parametros de la tipologia

                                foreach ($tipoActual as $key ) {
                                    $tipologiaName  = $key->nombre_tipologia;
                                    $edad           = $key->edad;
                                    $peso           = $key->peso;
                                    $destetado      = $key->destetado;
                                    $sexo           = $key->sexo;
                                    $nro_monta      = $key->nro_monta;
                                    $prenada        = $key->prenada;
                                    $parida         = $key->parida;
                                    $tienecria      = $key->tienecria;
                                    $criaviva       = $key->criaviva;
                                    $ordenho        = $key->ordenho;
                                    $detectacelo    = $key->detectacelo;
                                    $idtipo         = $key->id_tipologia;
                                }

                                #Obtenemos la tipologia anterior
                                $tipoAnterior = $tipologiaName;
                                $nroMonta = $series->nro_monta;

                        
                                # Jorra
                                if( ($edad>0) && ($destetado==1) && ($nro_monta>=0) && ($prenada==0) && ($parida==1) && ($tienecria==1) && ($criaviva==0) && ($ordenho==0) && ($detectacelo==0) && ($sexo==0) ){ 

                                    $tienecria = 0;
                                }
                            
                                # Actualizamos si se efectua la preñez.
                                $tipologiaNueva = DB::table('sgtipologias')
                                    ->where([
                                            ['id_especie','=',$especie_finca],
                                            ['destetado','=',$destetado],
                                            ['sexo','=',$sexo],
                                            ['nro_monta','<=',$nroMonta],
                                            ['prenada','=',$prenez],
                                            ])
                                    ->where([
                                            ['parida','=',$parida],
                                            ['tienecria','=',$tienecria],
                                            ['criaviva','=',$criaviva],
                                            ['ordenho','=',$ordenho],
                                            ['detectacelo','=',$detectacelo],
                                            ])
                                    ->get();
                                                        
                                    foreach ($tipologiaNueva as $key ) {
                                        $tipologiaName  = $key->nombre_tipologia;
                                        $idtipo         = $key->id_tipologia;
                                        $edad           = $key->edad;
                                        $peso           = $key->peso;
                                        $destetado      = $key->destetado;
                                        $sexo           = $key->sexo;
                                        $nro_monta      = $key->nro_monta;
                                        $prenada        = $key->prenada;
                                        $parida         = $key->parida;
                                        $tienecria      = $key->tienecria;
                                        $criaviva       = $key->criaviva;
                                        $ordenho        = $key->ordenho;
                                        $detectacelo    = $key->detectacelo;
                                    }   

                                    $idTipologiaNueva   = $idtipo;
                                    $nuevaTipologiaName = $tipologiaName; 
                                    
                                    # Actualizamos la tabla de monta con el nombre de tipologia nueva o saliente
                                    $tipoSaliente = DB::table('sgmontas')
                                            ->where([
                                                    ['id_serie','=',$series->id],
                                                    ['id_lotemonta','=', $loteMonta_id],
                                                    ])
                                            ->update(['tipologia_salida'=>$nuevaTipologiaName,
                                                      'updated_at'      =>$timesTamps    
                                                     ]); 
                                                            # Fin de Tabla sgmv1
                             
                                    # Actualiza el campo fecha del último Preñez y la tipologia . 
                                    $ultimaPrenez = DB::table('sganims')
                                        ->where([
                                                ['id','=',$series->id],
                                                ['id_finca','=', $id_finca],
                                                ])
                                        ->update(['fecupre'     =>$fepre,
                                                  'tipo'        =>$nuevaTipologiaName,
                                                  'id_tipologia'=>$idTipologiaNueva,
                                                  'tipoanterior'=>$tipoAnterior,
                                                  'prenada'     =>$prenada,
                                                  'parida'      =>$parida,
                                                  'tienecria'   =>$tienecria,
                                                  'criaviva'    =>$criaviva,
                                                  'ordenho'     =>$ordenho,
                                                  'detectacelo' =>$detectacelo,
                                                  'updated_at'  =>$timesTamps  
                                                ]); 
                                    # Actualizamos a tabla mvmadres   
                                            
                                    #Buscamos el Numero de parto que tiene la serie
                                    $nroParto = DB:: table('sgpartos')
                                        ->where([
                                                ['id_finca','=',$id_finca],
                                                ['id_serie','=',$series->id],
                                                ])
                                        ->get();

                                    #Buscamos el Numero de abortos que tiene la serie
                                    $nroAborto = DB:: table('sgabors')
                                        ->where([
                                                ['id_finca','=',$id_finca],
                                                ['id_serie','=',$series->id],
                                                ])
                                        ->get();

                                    #Buscamos el Numero de abortos que tiene la serie
                                    $nroServicios = DB:: table('sgservs')
                                        ->where([
                                                ['id_finca','=',$id_finca],
                                                ['id_serie','=',$series->id],
                                                ])
                                        ->get();        

                                    $npartos    = $nroParto->count(); 
                                    $nabortos   = $nroAborto->count();
                                    $nservicios = $nroServicios->count(); 

                                    /* 
                                    * Para Crear el registro primero se verifica que la serie no tenga
                                    * Un Registro en la tabla. 
                                    */
                                    $buscaMvMadre = \App\Models\sgmvmadre::where('id_serie','=',$series->id)
                                            ->where('id_finca','=',$id_finca)
                                            ->get();

                                    /*
                                    foreach ($buscaMvMadre as $key ) {
                                        $idmadre= $key->id_serie; 
                                    } 
                                    */  

                                    if ($buscaMvMadre->count()>0) 
                                    {
                                        # Si existe, actualizamos los registros 
                                        try{

                                        #$prenezNueva-> save();
                                        $updateMvMadre = DB::table('sgmvmadres')
                                            ->where([
                                                    ['id_serie','=',$series->id],
                                                    ['id_finca',$id_finca],
                                                    ])
                                            ->update(['fnac'        =>$series->fnac,
                                                      'tipologia'   =>$nuevaTipologiaName,
                                                      'id_tipologia'=>$idTipologiaNueva,
                                                      'npartos'     =>$npartos,
                                                      'nabortos'    =>$nabortos,
                                                      'nservicios'  =>$nservicios,
                                                      'lote'        =>$series->lote,
                                                      'observacion' =>$series->observa,
                                                      'faproxparto' =>$faproparto,
                                                      'IDA'         =>$ida,
                                                      'fepre'       =>$fepre,
                                                      'fecs'        =>$fechaServicio,
                                                      'fecup'       =>$series->fecup,
                                                      'vaquera'     =>null,    
                                                      #'id_finca'    =>$id_finca,
                                                      'updated_at' =>$timesTamps]); 
                                    
                                        }catch (\Illuminate\Database\QueryException $e){
                                            return back()->with('mensaje', 'info');
                                        }       
                                    } else {
                                    
                                        $mvMadreNueva = new \App\Models\sgmvmadre;
                                            $mvMadreNueva->id_serie     = $series->id;
                                            $mvMadreNueva->codmadre     = $series->serie;
                                            $mvMadreNueva->fnac         = $series->fnac;
                                            $mvMadreNueva->tipologia    = $nuevaTipologiaName;
                                            $mvMadreNueva->id_tipologia = $idTipologiaNueva;
                                            $mvMadreNueva->npartos      = $npartos;
                                            $mvMadreNueva->nabortos     = $nabortos;
                                            $mvMadreNueva->nservicios   = $nservicios;
                                            $mvMadreNueva->lote         = $series->lote;
                                            $mvMadreNueva->observacion  = $series->observa;
                                            $mvMadreNueva->faproxparto  = $faproparto;
                                            $mvMadreNueva->IDA          = $ida;
                                            $mvMadreNueva->fepre        = $fepre;
                                            $mvMadreNueva->fecs         = $fechaServicio;
                                            $mvMadreNueva->fecup        = $series->fecup;
                                            $mvMadreNueva->vaquera      = null;
                                            $mvMadreNueva->id_finca     = $id_finca;

                                        $mvMadreNueva->save();                                     
                                    
                                    }
                                    
                                    # FIN mvmadres                                           

                            } 
                            
                            if ( $tgc <= $tgesta ){
                                 
                                # Se actualiza el tiempo de preñez 
                                    try{

                                        $updatePrenez = DB::table('sgprenhezs')
                                            ->where([
                                                    ['id','=',$idprenez],  
                                                    ])
                                            ->update(['fecap'      =>$faproparto,
                                                      'fecas'      =>$fecas,
                                                      'fecser'     =>$fechaServicio,
                                                      'toropaj'    =>$toropaj,
                                                      'nomi'       =>$nomi,
                                                      'torotemp'   =>$torotemp,
                                                      'fregp'      =>$proceso->fecha,
                                                      'intdiaabi'  =>$ida,
                                                      'intestpar'  =>$ier,
                                                      'pesopre'    =>$series->pesoactual,
                                                      'mesespre'   =>$proceso->mesespre,
                                                      'dias_prenez'=>$diaprenez,
                                                      'metodo'        =>$metodo,
                                                      'pre_culminada' =>$pre_culminada,    
                                                      'fepre'         =>$fepre,
                                                      'id_ciclo'    => $ciclo_id,
                                                      'estemporada'   => $estemporada,
                                                      'data'          =>$data,
                                                      'updated_at'    =>$timesTamps]); 
                                        
                                        # Si no hay error regisramos la preñez es verdadera
                                        # $prenez = 1;    
                               
                                    }catch (\Illuminate\Database\QueryException $e){
                                    
                                        # Si no hay error preñez es falsa
                                        # $prenez = 0; 
                               
                                        #return back()->with('mensaje', 'error');
                                    }

                            
                                    # ->| Se registran las nuevas Preñez en el historial. 
                            
                                    $historias = 0;

                                    $prenezHistorial = DB::table('sgprenhez_historicos')
                                        ->where([
                                                ['id_serie',$series->id],
                                                ['fepre','=',$fepre]
                                                ])
                                        ->update([ 
                                                  'fecap'   => $faproparto,
                                                  'fecas'   => $fecas,
                                                  'fecser'  => $fechaServicio,
                                                  'toropaj' => $toropaj,
                                                  'nomi'        => $nomi,
                                                  'torotemp'    => $torotemp,

                                                  'intdiaabi'   => $ida,
                                                  'intestpar'   => $ier,
                                                  'pesopre'     => $series->pesoactual,

                                                  'mesespre'    => $proceso->mesespre,
                                                  'dias_prenez' => $diaprenez,
                                                  'metodo'      => $metodo,
                                                 # 'fepre'       => $fepre,

                                                  'id_ciclo'    => $ciclo_id,
                                                  'id_finca'    => $id_finca,
                                                  'pre_culminada'   => $pre_culminada,
                                                  'data'            => $data,
                                                  'estemporada'     => $estemporada,
                                                  'updated_at'      => $timesTamps
                                                 ]);

                                    # Actualiza el campo fecha del último Preñez y la tipologia . 
                                    $ultimaPrenez = DB::table('sganims')
                                        ->where([
                                                ['id','=',$series->id],
                                                ['id_finca','=', $id_finca],
                                                ])
                                        ->update(['fecupre'     =>$fepre,
                                                 # 'prenada'     =>$prenada,
                                                 # 'parida'      =>$parida,
                                                 # 'tienecria'   =>$tienecria,
                                                 # 'criaviva'    =>$criaviva,
                                                 # 'ordenho'     =>$ordenho,
                                                 # 'detectacelo' =>$detectacelo,
                                                  'updated_at'  =>$timesTamps  
                                                ]);          
                            } # End If

                        }else{

                                # Identifica si el registro proviene de una temporada
                                # 0 = Registro no es de temporada / 1 = Registro es de una temporada
                                    
                                #$estemporada= 1; 
                                    
                                # ->| Se registran los nuevos Celos
                                    
                                $prenezNueva = new \App\Models\sgprenhez;

                                    $prenezNueva->id_serie  = $series->id;
                                    $prenezNueva->serie     = $series->serie;
                                    $prenezNueva->fecap     = $faproparto;
                                    $prenezNueva->fecas     = $fecas;
                                    $prenezNueva->fecser    = $fechaServicio;

                                    $prenezNueva->toropaj   = $toropaj;
                                    $prenezNueva->nomi      = $nomi;
                                    $prenezNueva->torotemp  = $torotemp;

                                    $prenezNueva->fregp     = $proceso->fecha;
                                    $prenezNueva->intdiaabi = $ida;
                                    $prenezNueva->intestpar = $ier;
                                    $prenezNueva->pesopre   = $series->pesoactual;
                                    $prenezNueva->dias_prenez   = $diaprenez;
                                    $prenezNueva->mesespre      = $proceso->mesespre;
                                    $prenezNueva->metodo    = $metodo;
                                    $prenezNueva->fepre     = $fepre;

                                    $prenezNueva->id_ciclo  = $ciclo_id;
                                    $prenezNueva->id_finca  = $id_finca;
                                    $prenezNueva->data      = $data;
                                    $prenezNueva->pre_culminada = $pre_culminada;
                                    $prenezNueva->estemporada   = $estemporada;

                                try{
                                    $prenezNueva-> save();
                                    $prenez = 1;    

                                }catch (\Illuminate\Database\QueryException $e){
                                   $prenez = 0; 
                                   return back()->with('mensaje', 'error');
                                }
                                
                                # ->| Se registran los nuevos Celos en el historial. 
                                    
                                $historias = 0;

                                $prenezHistorial = new \App\Models\sgprenhez_historico;

                                    $prenezHistorial->id_serie  = $series->id;
                                    $prenezHistorial->serie     = $series->serie;
                                    $prenezHistorial->fecap     = $faproparto;
                                    $prenezHistorial->fecas     = $fecas;
                                    $prenezHistorial->fecser    = $fechaServicio;

                                    $prenezHistorial->toropaj   = $toropaj;
                                    $prenezHistorial->nomi      = $nomi;
                                    $prenezHistorial->torotemp  = $torotemp;

                                    $prenezHistorial->fregp         = $proceso->fecha;
                                    $prenezHistorial->intdiaabi     = $ida;
                                    $prenezHistorial->intestpar     = $ier;
                                    $prenezHistorial->pesopre       = $series->pesoactual;
                                    $prenezHistorial->dias_prenez   = $diaprenez;
                                    $prenezHistorial->mesespre      = $proceso->mesespre;
                                    $prenezHistorial->metodo    = $metodo;
                                    $prenezHistorial->fepre     = $fepre;

                                    $prenezHistorial->id_ciclo = $ciclo_id;
                                    $prenezHistorial->id_finca = $id_finca;
                                    $prenezHistorial->data     = $data;
                                    $prenezHistorial->pre_culminada = $pre_culminada;
                                    $prenezHistorial->estemporada   = $estemporada;

                                $prenezHistorial-> save(); 

                                #Buscamos la tipologia actual 
                        
                                $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$series->id_tipologia)->get();
                                #Obtenemos todos parametros de la tipologia

                                foreach ($tipoActual as $key ) {
                                    $tipologiaName = $key->nombre_tipologia;
                                    $edad           = $key->edad;
                                    $peso           = $key->peso;
                                    $destetado      = $key->destetado;
                                    $sexo           = $key->sexo;
                                    $nro_monta      = $key->nro_monta;
                                    $prenada    = $key->prenada;
                                    $parida     = $key->parida;
                                    $tienecria  = $key->tienecria;
                                    $criaviva   = $key->criaviva;
                                    $ordenho    = $key->ordenho;
                                    $detectacelo    = $key->detectacelo;
                                    $idtipo         = $key->id_tipologia;
                                }

                                # Jorra
                                if( ($edad>0) && ($destetado==1) && ($nro_monta>=0) && ($prenada==0) && ($parida==1) && ($tienecria==1) && ($criaviva==0) && ($ordenho==0) && ($detectacelo==0) && ($sexo==0) ){ 

                                        $tienecria = 0;
                                 }
                                

                                #Obteneos la tipologia anterior
                                $tipoAnterior = $tipologiaName;

                                # Se cambiará de lugar
                                $nroMonta = $series->nro_monta;


                                # Actualizamos si se efectua la preñez.
                                $tipologia= DB::table('sgtipologias')
                                    ->where([
                                          #  ['edad','=',$edad],
                                          #  ['peso','=',$peso],
                                            ['destetado','=',$destetado],
                                            ['sexo','=',$sexo],
                                            ['nro_monta','<=',$nroMonta],
                                            ['prenada','=',$prenez],
                                            ['parida','=',$parida],
                                            ['tienecria','=',$tienecria],
                                            ['criaviva','=',$criaviva],
                                            ['ordenho','=',$ordenho],
                                            ['detectacelo','=',$detectacelo],
                                            ['id_especie','=',$especie_finca],
                                            ])
                                    ->get();
                                    
                                foreach ($tipologia as $key ) {
                                    $tipologiaName = $key->nombre_tipologia;
                                    $idtipo         = $key->id_tipologia;
                                    $edad       = $key->edad;
                                    $peso       = $key->peso;
                                    $destetado  = $key->destetado;
                                    $sexo       = $key->sexo;
                                    $nro_monta  = $key->nro_monta;
                                    $prenada    = $key->prenada;
                                    $parida     = $key->parida;
                                    $tienecria  = $key->tienecria;
                                    $criaviva   = $key->criaviva;
                                    $ordenho    = $key->ordenho;
                                    $detectacelo = $key->detectacelo;
                                }   

                                $idTipologiaNueva   = $idtipo;
                                $nuevaTipologiaName = $tipologiaName;   
                                
                                # Actualizamos si se efectua la preñez.
                                            
                                # Actualizamos la tabla de monta con el nombre de tipologia nueva o saliente
                                $tipoSaliente = DB::table('sgmontas')
                                        ->where([
                                                ['id_serie','=',$series->id],
                                                ['id_lotemonta','=', $loteMonta_id],
                                                ])
                                        ->update(['tipologia_salida'=>$nuevaTipologiaName,
                                                  'updated_at'      =>$timesTamps    
                                                 ]);  
                                                        # Fin de Tabla sgmv1
                             
                                # Actualiza el campo fecha del último Preñez y la tipologia . 
                                $ultimaPrenez = DB::table('sganims')
                                    ->where([
                                            ['id','=',$series->id],
                                            ['id_finca','=', $id_finca],
                                            ])
                                    ->update(['fecupre'     =>$fepre,
                                              'tipo'        =>$nuevaTipologiaName,
                                              'id_tipologia'=>$idTipologiaNueva,
                                              'tipoanterior'=>$tipoAnterior,
                                              'prenada'     =>$prenada,
                                              'parida'      =>$parida,
                                              'tienecria'   =>$tienecria,
                                              'criaviva'    =>$criaviva,
                                              'ordenho'     =>$ordenho,
                                              'detectacelo' =>$detectacelo,
                                              'updated_at'  =>$timesTamps  
                                            ]); 
                                # Actualizamos a tabla mvmadres   
                                            
                                #Buscamos el Numero de parto que tiene la serie
                                $nroParto = DB:: table('sgpartos')
                                    ->where([
                                            ['id_finca','=',$id_finca],
                                            ['id_serie','=',$series->id],
                                            ])
                                    ->get();

                                #Buscamos el Numero de abortos que tiene la serie
                                $nroAborto = DB:: table('sgabors')
                                    ->where([
                                            ['id_finca','=',$id_finca],
                                            ['id_serie','=',$series->id],
                                            ])
                                    ->get();

                                #Buscamos el Numero de abortos que tiene la serie
                                $nroServicios = DB:: table('sgservs')
                                    ->where([
                                            ['id_finca','=',$id_finca],
                                            ['id_serie','=',$series->id],
                                            ])
                                    ->get();        

                                $npartos    = $nroParto->count(); 
                                $nabortos   = $nroAborto->count();
                                $nservicios = $nroServicios->count(); 

                                # Actualizamos la tabla mvmadres
                                        
                                $fecsistema = Carbon::now();
                                /* 
                                * Para Crear el registro primero se verifica que la serie no tenga
                                * Un Registro en la tabla. 
                                */
                                $buscaMvMadre = \App\Models\sgmvmadre::where('id_serie','=',$series->id)
                                        ->where('id_finca','=',$id_finca)
                                        ->get();

                                foreach ($buscaMvMadre as $key ) {
                                    $idmadre= $key->id_serie; 
                                }   

                                if ($buscaMvMadre->count()>0) 
                                {
                                    # Si existe, actualizamos los registros 
                                    try{

                                    #$prenezNueva-> save();
                                    $updateMvMadre = DB::table('sgmvmadres')
                                        ->where([
                                                ['id_serie','=',$idmadre],
                                                ['id_finca',$id_finca],
                                                ])
                                        ->update(['fnac'        =>$series->fnac,
                                                  'tipologia'   =>$nuevaTipologiaName,
                                                  'id_tipologia'=>$idTipologiaNueva,
                                                  'npartos'     =>$npartos,
                                                  'nabortos'    =>$nabortos,
                                                  'nservicios'  =>$nservicios,
                                                  'lote'        =>$series->lote,
                                                  'observacion' =>$series->observa,
                                                  'faproxparto' =>$faproparto,
                                                  'IDA'         =>$ida,
                                                  'fepre'       =>$fepre,
                                                  'fecs'        =>$fechaServicio,
                                                  'fecup'       =>$series->fecup,
                                                  'vaquera'     =>null,    
                                                  #'id_finca'    =>$id_finca,
                                                  'updated_at' =>$timesTamps]); 
                                
                                    }catch (\Illuminate\Database\QueryException $e){
                                        return back()->with('mensaje', 'info');
                                    }       
                                } else {
                                
                                    $mvMadreNueva = new \App\Models\sgmvmadre;
                                        $mvMadreNueva->id_serie     = $series->id;
                                        $mvMadreNueva->codmadre     = $series->serie;
                                        $mvMadreNueva->fnac         = $series->fnac;
                                        $mvMadreNueva->tipologia    = $nuevaTipologiaName;
                                        $mvMadreNueva->id_tipologia = $idTipologiaNueva;
                                        $mvMadreNueva->npartos      = $npartos;
                                        $mvMadreNueva->nabortos     = $nabortos;
                                        $mvMadreNueva->nservicios   = $nservicios;
                                        $mvMadreNueva->lote         = $series->lote;
                                        $mvMadreNueva->observacion  = $series->observa;
                                        $mvMadreNueva->faproxparto  = $faproparto;
                                        $mvMadreNueva->IDA          = $ida;
                                        $mvMadreNueva->fepre        = $fepre;
                                        $mvMadreNueva->fecs         = $fechaServicio;
                                        $mvMadreNueva->fecup        = $series->fecup;
                                        $mvMadreNueva->vaquera      = null;
                                        $mvMadreNueva->id_finca     = $id_finca;

                                    $mvMadreNueva->save();                                     
                                
                                }
                                
                                # FIN mvmadres                    
                        }  

                        # Cuenta las montas en general.
                        $contadorMonta = DB::table('sgmontas')
                            ->where([
                                    ['id_serie', $series->id],
                                    ])
                            ->count();    
                        
                        # Hacemos un count, para comprobar si la serie participa en una monta activa para asignar su nro de monta.

                        $temporadaActiva = DB::table('sgtempreprods')
                            ->join('sgciclos','sgciclos.id_temp_reprod','=','sgtempreprods.id')
                            ->join('sglotemontas','sglotemontas.id_ciclo','=','sgciclos.id_ciclo')
                            ->join('sgmontas','sgmontas.id_lotemonta','=', 'sglotemontas.id_lotemonta')
                            ->where([
                                    ['sgtempreprods.fecdefcierre',null],
                                    ['sgtempreprods.id_finca',$id_finca],
                                    ['sgmontas.id_serie',$series->id],
                                    ])
                            ->get();
            
                        $nroMonta = $series->nro_monta;

                        # Aqui se valida que el númro de monta no esté actulizado 
                        if ($series->nro_monta<$contadorMonta) {
                            if ( ($series->sexo==0) && ($temporadaActiva->count()>0) ) {
                                $nroMonta = $series->nro_monta + 1;  
                            }
                        }  
                        
                        $updateNroMonta = DB::table('sganims')
                            ->where([
                                    ['id',$series->id],
                                    ['id_finca',$id_finca],
                                    ]) 
                            ->update([
                                      'nro_monta' => $nroMonta, 
                                     ]);    

                        # Actualizamos la tabla sgmv1

                        $casoP = "PREÑ"; //hardcode

                        $mv1Nueva = new \App\Models\sgmv1;

                            $mv1Nueva->id_serie = $series->id;
                            $mv1Nueva->codmadre = $series->serie;
                            $mv1Nueva->serie_hijo   = null;
                            $mv1Nueva->caso         = $casoP;

                            $mv1Nueva->id_finca = $id_finca;

                        $mv1Nueva->save();  
                    
                    # Fuera de Monta
                    }else{

                        # Si no está en una monta simplemente creamos | update la preñez.
                        # ciclo inicia en null ya que no pertenece a ninguna monta.   
                        $ciclo_id      = null; 

                        # Se pasa los valores a nulo porque se trata de una monta natural 
                        $toropaj = null;
                        $torotemp = null;
                        $nomi = null; 

                        # Como no pertenece a una mona en especifico se deja por defecto de tipo monta natural
                        $tipomonta = \App\Models\sgtipomonta::findOrFail(2);

                        $metodo = $tipomonta->nombre;    
                        /*
                        # Calculos partiendo del tiempo de preñez y la fecha de registro
                        $fepre  = Carbon::parse($proceso->fecha)->subMonth($proceso->mesespre)->format('Y-m-d') ;
                        $faproparto = Carbon::parse($fepre)->addDay($tgesta)->format('Y-m-d');
                        $fecas = Carbon::parse($fepre)->addDay($tsecado)->format('Y-m-d'); */

                        # Ultimo Servicio
                        $serviSerie = DB::table('sgservs')
                            ->where([
                                    ['id_finca',$id_finca],
                                    ['id_serie',$proceso->id_serie],
                                    ])    
                            ->get(); 

                        $ultServicio = $serviSerie->max('fecha'); 
            
                        
                        # Buscamos si existe algun registro de preñez en la serie
                        $buscaPrenez = \App\Models\sgprenhez::where('id_serie','=',$series->id)
                            ->where([
                                    ['id_finca',$id_finca],
                                    ])
                            ->get();

                        foreach ($buscaPrenez as $key ) {
                            $fep = $key->fepre; # Fecha de Preñez
                            $idprenez= (int) $key->id; # id de registro de preñez para el Update

                        } 

                        # Si existe la preñez       
                        if ($buscaPrenez->count()>0) {
                            # Si exite calculamos los días transcurridos de gestación.
                            $tgc = Carbon::parse($proceso->fecha)->diffInDays($fep);//Tiempo de Gestación Trasncurridos
                           
                            # Existe la preñez pero esta fuera del tiempo de gestación
                            if ($tgc > $tgesta) {

                                $estemporada= 0; #No es preñez de temporada 
                                    
                                try{
                                    //$prenezNueva-> save();
                                    $updatePrenez = DB::table('sgprenhezs')
                                          ->where([
                                                  ['id','=',$idprenez],  
                                                  ])
                                          ->update(['fecap'      =>$faproparto,
                                                    'fecas'      =>$fecas,
                                                    'fecser'     =>$ultServicio,
                                                    'toropaj'    =>$toropaj,
                                                    'nomi'       =>$nomi,
                                                    'torotemp'   =>$torotemp,
                                                    'fregp'      =>$proceso->fecha,
                                                    'intdiaabi'  =>$ida,
                                                    'intestpar'  =>$ier,
                                                    'pesopre'    =>$series->pesoactual,
                                                    'mesespre'   =>$proceso->mesespre,
                                                   #'dias_prenez'=>$request->diaprenez,
                                                    'metodo'        =>$metodo,
                                                    'pre_culminada' =>$pre_culminada,    
                                                    'fepre'      =>$fepre,
                                                    'updated_at' =>$timesTamps]); 
                                
                                    #Si no hay error regisramos la preñez es verdadera
                                    $prenez = 1;    
                                    
                                    }catch (\Illuminate\Database\QueryException $e){
                                    
                                    #Si no hay error preñez es falsa
                                    $prenez = 0; 
                                    
                                    return back()->with('mensaje', 'error');
                                }
                            
                                # ->| Se registran las nuevas Preñez en el historial. 
                            
                                $historias = 0;

                                $prenezHistorial = new \App\Models\sgprenhez_historico;

                                $prenezHistorial->id_serie  = $series->id;
                                $prenezHistorial->serie     = $series->serie;
                                $prenezHistorial->fecap     = $faproparto;
                                $prenezHistorial->fecas     = $fecas;
                                $prenezHistorial->fecser    = $ultServicio;

                                $prenezHistorial->toropaj   = $toropaj;
                                $prenezHistorial->nomi      = $nomi;
                                $prenezHistorial->torotemp  = $torotemp;

                                $prenezHistorial->fregp     = $proceso->fecha;
                                $prenezHistorial->intdiaabi = $ida;
                                $prenezHistorial->intestpar = $ier;
                                $prenezHistorial->pesopre   = $series->pesoactual;
                               # $prenezHistorial->dias_prenez   = $request->diaprenez;
                                $prenezHistorial->mesespre      = $proceso->mesespre;
                                $prenezHistorial->metodo        = $metodo;
                                $prenezHistorial->fepre         = $fepre;

                                $prenezHistorial->id_ciclo = $ciclo_id;
                                $prenezHistorial->id_finca = $id_finca;
                                $prenezHistorial->pre_culminada = $pre_culminada;
                                $prenezHistorial->estemporada = $estemporada;

                                $prenezHistorial-> save(); 

                                # se genera una redundancia de codigo por haber dos procesos que admiten cambio de tipo

                                # Simplificación de código (Mejora)
                                #Buscamos la tipologia actual 
                                $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$series->id_tipologia)->get();

                                #Obtenemos todos parametros de la tipologia

                                foreach ($tipoActual as $key ) {
                                    $tipologiaName  = $key->nombre_tipologia;
                                    $edad           = $key->edad;
                                    $peso           = $key->peso;
                                    $destetado      = $key->destetado;
                                    $sexo           = $key->sexo;
                                    $nro_monta      = $key->nro_monta;
                                    $prenada        = $key->prenada;
                                    $parida         = $key->parida;
                                    $tienecria      = $key->tienecria;
                                    $criaviva       = $key->criaviva;
                                    $ordenho        = $key->ordenho;
                                    $detectacelo    = $key->detectacelo;
                                    $idtipo         = $key->id_tipologia;
                                }

                                #Obtenemos la tipologia anterior
                                $tipoAnterior = $tipologiaName;
                                $nroMonta = $series->nro_monta;

                        
                                # Jorra
                                if( ($edad>0) && ($destetado==1) && ($nro_monta>=0) && ($prenada==0) && ($parida==1) && ($tienecria==1) && ($criaviva==0) && ($ordenho==0) && ($detectacelo==0) && ($sexo==0) ){ 

                                    $tienecria = 0;
                                }
                            
                                # Actualizamos si se efectua la preñez.
                                $tipologiaNueva = DB::table('sgtipologias')
                                    ->where([
                                            ['id_especie','=',$especie_finca],
                                            ['destetado','=',$destetado],
                                            ['sexo','=',$sexo],
                                            ['nro_monta','<=',$nroMonta],
                                            ['prenada','=',$prenez],
                                            ])
                                    ->where([
                                            ['parida','=',$parida],
                                            ['tienecria','=',$tienecria],
                                            ['criaviva','=',$criaviva],
                                            ['ordenho','=',$ordenho],
                                            ['detectacelo','=',$detectacelo],
                                            ])
                                    ->get();

                                    foreach ($tipologiaNueva as $key ) {
                                        $tipologiaName  = $key->nombre_tipologia;
                                        $idtipo         = $key->id_tipologia;
                                        $edad           = $key->edad;
                                        $peso           = $key->peso;
                                        $destetado      = $key->destetado;
                                        $sexo           = $key->sexo;
                                        $nro_monta      = $key->nro_monta;
                                        $prenada        = $key->prenada;
                                        $parida         = $key->parida;
                                        $tienecria      = $key->tienecria;
                                        $criaviva       = $key->criaviva;
                                        $ordenho        = $key->ordenho;
                                        $detectacelo    = $key->detectacelo;
                                    }   

                                    $idTipologiaNueva   = $idtipo;
                                    $nuevaTipologiaName = $tipologiaName; 

                                    # Actualiza el campo fecha del último Preñez y la tipologia . 
                                    $ultimaPrenez = DB::table('sganims')
                                        ->where([
                                                ['id','=',$series->id],
                                                ['id_finca','=', $id_finca],
                                                ])
                                        ->update(['fecupre'     =>$fepre,
                                                  'tipo'        =>$nuevaTipologiaName,
                                                  'id_tipologia'=>$idTipologiaNueva,
                                                  'tipoanterior'=>$tipoAnterior,
                                                  'prenada'     =>$prenada,
                                                  'parida'      =>$parida,
                                                  'tienecria'   =>$tienecria,
                                                  'criaviva'    =>$criaviva,
                                                  'ordenho'     =>$ordenho,
                                                  'detectacelo' =>$detectacelo,
                                                  'updated_at'  =>$timesTamps  ]);  

                                    # Actualizamos a tabla mvmadres   
                                
                                    #Buscamos el Numero de parto que tiene la serie
                                    $nroParto = DB:: table('sgpartos')
                                        ->where([
                                                ['id_finca','=',$id_finca],
                                                ['id_serie','=',$series->id],
                                                ])
                                        ->get();

                                    #Buscamos el Numero de abortos que tiene la serie
                                    $nroAborto = DB:: table('sgabors')
                                        ->where([
                                                ['id_finca','=',$id_finca],
                                                ['id_serie','=',$series->id],
                                                ])
                                        ->get();

                                    #Buscamos el Numero de abortos que tiene la serie
                                    $nroServicios = DB:: table('sgservs')
                                        ->where([
                                                ['id_finca','=',$id_finca],
                                                ['id_serie','=',$series->id],
                                                ])
                                        ->get();        

                                    $npartos    = $nroParto->count(); 
                                    $nabortos   = $nroAborto->count();
                                    $nservicios = $nroServicios->count(); 

                                    # Actualizamos la tabla mvmadres
                                            
                                    $fecsistema = Carbon::now();
                                    /* 
                                    * Para Crear el registro primero se verifica que la serie no tenga
                                    * Un Registro en la tabla. 
                                    */
                                    $buscaMvMadre = \App\Models\sgmvmadre::where('id_serie','=',$series->id)
                                            ->where('id_finca','=',$id_finca)
                                            ->get();

                                    foreach ($buscaMvMadre as $key ) {
                                        $idmadre= $key->id_serie; 
                                    }   

                                    if ($buscaMvMadre->count()>0) 
                                    {
                                        # Si existe, actualizamos los registros 
                                        try{

                                        #$prenezNueva-> save();
                                        $updateMvMadre = DB::table('sgmvmadres')
                                            ->where('id_serie','=',$idmadre)
                                            ->update(['fnac'        =>$series->fnac,
                                                      'tipologia'   =>$nuevaTipologiaName,
                                                      'id_tipologia'=>$idTipologiaNueva,
                                                      'npartos'     =>$npartos,
                                                      'nabortos'    =>$nabortos,
                                                      'nservicios'  =>$nservicios,
                                                      'lote'        =>$series->lote,
                                                      'observacion' =>$series->observa,
                                                      'faproxparto' =>$faproparto,
                                                      'IDA'         =>$ida,
                                                      'fepre'       =>$fepre,
                                                      'fecs'        =>$ultServicio,
                                                      'fecup'       =>$series->fecup,
                                                      'vaquera'     =>null,    
                                                      'id_finca'    =>$id_finca,
                                                      'updated_at' =>$timesTamps]); 
                                        
                                        }catch (\Illuminate\Database\QueryException $e){
                                            return back()->with('mensaje', 'info');
                                        }       
                                    } else {
                                    
                                        $mvMadreNueva = new \App\Models\sgmvmadre;
                                            $mvMadreNueva->id_serie     = $series->id;
                                            $mvMadreNueva->codmadre     = $series->serie;
                                            $mvMadreNueva->fnac         = $series->fnac;
                                            $mvMadreNueva->tipologia    = $nuevaTipologiaName;
                                            $mvMadreNueva->id_tipologia = $idTipologiaNueva;
                                            $mvMadreNueva->npartos      = $npartos;
                                            $mvMadreNueva->nabortos     = $nabortos;
                                            $mvMadreNueva->nservicios   = $nservicios;
                                            $mvMadreNueva->lote         = $series->lote;
                                            $mvMadreNueva->observacion  = $series->observa;
                                            $mvMadreNueva->faproxparto  = $faproparto;
                                            $mvMadreNueva->IDA          = $ida;
                                            $mvMadreNueva->fepre        = $fepre;
                                            $mvMadreNueva->fecs         = $ultServicio;
                                            $mvMadreNueva->fecup        = $series->fecup;
                                            $mvMadreNueva->vaquera      = null;
                                            $mvMadreNueva->id_finca     = $id_finca;

                                        $mvMadreNueva->save();  
                                    }
                                
                                    # FIN mvmadres                   

                            } elseif ($tgc <= $tgesta) {

                                $estemporada= 0; #No es preñez de temporada 

                                 # Se actualiza el tiempo de preñez 
                                    try{
                                        
                                        $updatePrenez = DB::table('sgprenhezs')
                                              ->where([
                                                      ['id','=',$idprenez],  
                                                      ])
                                              ->update(['fecap'      =>$faproparto,
                                                        'fecas'      =>$fecas,
                                                        'fecser'     =>$ultServicio,
                                                        'toropaj'    =>$toropaj,
                                                        'nomi'       =>$nomi,
                                                        'torotemp'   =>$torotemp,
                                                        'fregp'      =>$proceso->fecha,
                                                        'intdiaabi'  =>$ida,
                                                        'intestpar'  =>$ier,
                                                        'pesopre'    =>$series->pesoactual,
                                                        'mesespre'   =>$proceso->mesespre,
                                                       #'dias_prenez'=>$request->diaprenez,
                                                        'metodo'        =>$metodo,
                                                        'pre_culminada' =>$pre_culminada,    
                                                        'fepre'      =>$fepre,
                                                        'updated_at' =>$timesTamps]); 
                                        
                                        # Si no hay error regisramos la preñez es verdadera
                                        # $prenez = 1;    
                                    }catch (\Illuminate\Database\QueryException $e){
                                    
                                        # Si no hay error preñez es falsa
                                        # $prenez = 0; 
                                    
                                        return back()->with('mensaje', 'error');
                                    }

                                    # ->| Se registran las nuevas Preñez en el historial. 
                            
                                    $historias = 0;
                                
                                    $prenezHistorial = DB::table('sgprenhez_historicos')
                                        ->where([
                                                ['id_serie',$series->id],
                                                ['fepre','=',$fepre]
                                                ])
                                        ->update([ 
                                                  'fecap'   => $faproparto,
                                                  'fecas'   => $fecas,
                                                  'fecser'  => $ultServicio,
                                                  'toropaj' => $toropaj,
                                                  'nomi'        => $nomi,
                                                  'torotemp'    => $torotemp,

                                                  'intdiaabi'   => $ida,
                                                  'intestpar'   => $ier,
                                                  'pesopre'     => $series->pesoactual,

                                                  'mesespre'    => $proceso->mesespre,
                                                  'metodo'      => $metodo,
                                                  'fepre'       => $fepre,

                                                  'id_ciclo'    => $ciclo_id,
                                                  'id_finca'    => $id_finca,
                                                  'pre_culminada'  => $pre_culminada,
                                                  'estemporada'  => $estemporada,
                                                  'updated_at' =>$timesTamps
                                                 ]);
                                     # Actualiza el campo fecha del último Preñez y la tipologia . 
                                    $ultimaPrenez = DB::table('sganims')
                                        ->where([
                                                ['id','=',$series->id],
                                                ['id_finca','=', $id_finca],
                                                ])
                                        ->update(['fecupre'     =>$fepre,
                                                  #'prenada'     =>$prenada,
                                                  #'parida'      =>$parida,
                                                  #'tienecria'   =>$tienecria,
                                                  #'criaviva'    =>$criaviva,
                                                  #'ordenho'     =>$ordenho,
                                                  #'detectacelo' =>$detectacelo,
                                                  'updated_at'  =>$timesTamps  ]); 

                            } # End if

                        }else{
                        
                            # Identifica si el registro proviene de una temporada
                            # 0 = Registro no es de temporada / 1 = Registro es de una temporada
                                
                            $estemporada= 0; 
                                
                            # ->| Se registran los nuevos Celos
                                
                            $prenezNueva = new \App\Models\sgprenhez;

                                $prenezNueva->id_serie  = $proceso->id_serie;
                                $prenezNueva->serie     = $series->serie;
                                $prenezNueva->fecap     = $faproparto;
                                $prenezNueva->fecas     = $fecas;
                                $prenezNueva->fecser    = $ultServicio;

                                $prenezNueva->toropaj   = $toropaj;
                                $prenezNueva->nomi      = $nomi;
                                $prenezNueva->torotemp  = $torotemp;

                                $prenezNueva->fregp     = $proceso->fecha;
                                $prenezNueva->intdiaabi = $ida;
                                $prenezNueva->intestpar = $ier;
                                $prenezNueva->pesopre   = $series->pesoactual;
                               # $prenezNueva->dias_prenez = $request->diaprenez;
                                $prenezNueva->mesespre  = $proceso->mesespre;
                                $prenezNueva->metodo    = $metodo;
                                $prenezNueva->fepre     = $fepre;

                                $prenezNueva->id_ciclo = $ciclo_id;
                                $prenezNueva->id_finca = $id_finca;
                                $prenezNueva->pre_culminada = $pre_culminada;
                                $prenezNueva->estemporada = $estemporada;

                            try{
                                $prenezNueva-> save();

                                $prenez = 1;    
                            }catch (\Illuminate\Database\QueryException $e){
                                $prenez = 0; 
                                return back()->with('mensaje', 'info');
                            }
                            
                            # ->| Se registran los nuevos Celos en el historial. 
                                
                            $historias = 0;

                            $prenezHistorial = new \App\Models\sgprenhez_historico;

                                $prenezHistorial->id_serie  = $proceso->id_serie;
                                $prenezHistorial->serie     = $series->serie;
                                $prenezHistorial->fecap     = $faproparto;
                                $prenezHistorial->fecas     = $fecas;
                                $prenezHistorial->fecser    = $ultServicio;

                                $prenezHistorial->toropaj   = $toropaj;
                                $prenezHistorial->nomi      = $nomi;
                                $prenezHistorial->torotemp  = $torotemp;

                                $prenezHistorial->fregp     = $proceso->fecha;
                                $prenezHistorial->intdiaabi = $ida;
                                $prenezHistorial->intestpar = $ier;
                                $prenezHistorial->pesopre   = $series->pesoactual;
                               # $prenezHistorial->dias_prenez = $request->diaprenez;
                                $prenezHistorial->mesespre  = $proceso->mesespre;
                                $prenezHistorial->metodo    = $metodo;
                                $prenezHistorial->fepre     = $fepre;

                                $prenezHistorial->id_ciclo = $ciclo_id;
                                $prenezHistorial->id_finca = $id_finca;

                                $prenezHistorial->estemporada   = $estemporada;
                                $prenezHistorial->pre_culminada = $pre_culminada;
                            $prenezHistorial-> save(); 

                            
                            # Se hace una redundancia de codigo ya que hay dos procesos que generan cambios de tipo

                            # Simplificación de código (Mejora)
                            #Buscamos la tipologia actual 
                            $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$series->id_tipologia)->get();

                            #Obtenemos todos parametros de la tipologia

                            foreach ($tipoActual as $key ) {
                                $tipologiaName  = $key->nombre_tipologia;
                                $edad           = $key->edad;
                                $peso           = $key->peso;
                                $destetado      = $key->destetado;
                                $sexo           = $key->sexo;
                                $nro_monta      = $key->nro_monta;
                                $prenada        = $key->prenada;
                                $parida         = $key->parida;
                                $tienecria      = $key->tienecria;
                                $criaviva       = $key->criaviva;
                                $ordenho        = $key->ordenho;
                                $detectacelo    = $key->detectacelo;
                                $idtipo         = $key->id_tipologia;
                            }

                            #Obtenemos la tipologia anterior
                            $tipoAnterior = $tipologiaName;
                            $nroMonta = $series->nro_monta;

                        
                            # Jorra
                            if( ($edad>0) && ($destetado==1) && ($nro_monta>=0) && ($prenada==0) && ($parida==1) && ($tienecria==1) && ($criaviva==0) && ($ordenho==0) && ($detectacelo==0) && ($sexo==0) ){ 

                                $tienecria = 0;
                            }
                            
                            # Actualizamos si se efectua la preñez.
                            $tipologiaNueva = DB::table('sgtipologias')
                                ->where([
                                        ['id_especie','=',$especie_finca],
                                        ['destetado','=',$destetado],
                                        ['sexo','=',$sexo],
                                        ['nro_monta','<=',$nroMonta],
                                        ['prenada','=',$prenez],
                                        ])
                                ->where([
                                        ['parida','=',$parida],
                                        ['tienecria','=',$tienecria],
                                        ['criaviva','=',$criaviva],
                                        ['ordenho','=',$ordenho],
                                        ['detectacelo','=',$detectacelo],
                                        ])
                                ->get();

                            foreach ($tipologiaNueva as $key ) {
                                $tipologiaName  = $key->nombre_tipologia;
                                $idtipo         = $key->id_tipologia;
                                $edad           = $key->edad;
                                $peso           = $key->peso;
                                $destetado      = $key->destetado;
                                $sexo           = $key->sexo;
                                $nro_monta      = $key->nro_monta;
                                $prenada        = $key->prenada;
                                $parida         = $key->parida;
                                $tienecria      = $key->tienecria;
                                $criaviva       = $key->criaviva;
                                $ordenho        = $key->ordenho;
                                $detectacelo    = $key->detectacelo;
                            }   

                            $idTipologiaNueva   = $idtipo;
                            $nuevaTipologiaName = $tipologiaName; 

                            # Actualiza el campo fecha del último Preñez y la tipologia . 
                            $ultimaPrenez = DB::table('sganims')
                                ->where([
                                        ['id','=',$series->id],
                                        ['id_finca','=', $id_finca],
                                        ])
                                ->update(['fecupre'     =>$fepre,
                                          'tipo'        =>$nuevaTipologiaName,
                                          'id_tipologia'=>$idTipologiaNueva,
                                          'tipoanterior'=>$tipoAnterior,
                                          'prenada'     =>$prenada,
                                          'parida'      =>$parida,
                                          'tienecria'   =>$tienecria,
                                          'criaviva'    =>$criaviva,
                                          'ordenho'     =>$ordenho,
                                          'detectacelo' =>$detectacelo,
                                          'updated_at'  =>$timesTamps  ]);  
                                # Actualizamos a tabla mvmadres   
                                
                                #Buscamos el Numero de parto que tiene la serie
                                $nroParto = DB:: table('sgpartos')
                                    ->where([
                                            ['id_finca','=',$id_finca],
                                            ['id_serie','=',$series->id],
                                            ])
                                    ->get();

                                #Buscamos el Numero de abortos que tiene la serie
                                $nroAborto = DB:: table('sgabors')
                                    ->where([
                                            ['id_finca','=',$id_finca],
                                            ['id_serie','=',$series->id],
                                            ])
                                    ->get();

                                #Buscamos el Numero de abortos que tiene la serie
                                $nroServicios = DB:: table('sgservs')
                                    ->where([
                                            ['id_finca','=',$id_finca],
                                            ['id_serie','=',$series->id],
                                            ])
                                    ->get();        

                                $npartos    = $nroParto->count(); 
                                $nabortos   = $nroAborto->count();
                                $nservicios = $nroServicios->count(); 

                                # Actualizamos la tabla mvmadres
                                        
                                $fecsistema = Carbon::now();
                                /* 
                                * Para Crear el registro primero se verifica que la serie no tenga
                                * Un Registro en la tabla. 
                                */
                                $buscaMvMadre = \App\Models\sgmvmadre::where('id_serie','=',$series->id)
                                        ->where('id_finca','=',$id_finca)
                                        ->get();

                                foreach ($buscaMvMadre as $key ) {
                                    $idmadre= $key->id_serie; 
                                }   

                                if ($buscaMvMadre->count()>0) 
                                {
                                    # Si existe, actualizamos los registros 
                                    try{

                                    #$prenezNueva-> save();
                                    $updateMvMadre = DB::table('sgmvmadres')
                                        ->where('id_serie','=',$idmadre)
                                        ->update(['fnac'        =>$series->fnac,
                                                  'tipologia'   =>$nuevaTipologiaName,
                                                  'id_tipologia'=>$idTipologiaNueva,
                                                  'npartos'     =>$npartos,
                                                  'nabortos'    =>$nabortos,
                                                  'nservicios'  =>$nservicios,
                                                  'lote'        =>$series->lote,
                                                  'observacion' =>$series->observa,
                                                  'faproxparto' =>$faproparto,
                                                  'IDA'         =>$ida,
                                                  'fepre'       =>$fepre,
                                                  'fecs'        =>$ultServicio,
                                                  'fecup'       =>$series->fecup,
                                                  'vaquera'     =>null,    
                                                  'id_finca'    =>$id_finca,
                                                  'updated_at' =>$timesTamps]); 
                                    
                                    }catch (\Illuminate\Database\QueryException $e){
                                        return back()->with('mensaje', 'info');
                                    }       
                                } else {
                                
                                    $mvMadreNueva = new \App\Models\sgmvmadre;
                                        $mvMadreNueva->id_serie     = $series->id;
                                        $mvMadreNueva->codmadre     = $series->serie;
                                        $mvMadreNueva->fnac         = $series->fnac;
                                        $mvMadreNueva->tipologia    = $nuevaTipologiaName;
                                        $mvMadreNueva->id_tipologia = $idTipologiaNueva;
                                        $mvMadreNueva->npartos      = $npartos;
                                        $mvMadreNueva->nabortos     = $nabortos;
                                        $mvMadreNueva->nservicios   = $nservicios;
                                        $mvMadreNueva->lote         = $series->lote;
                                        $mvMadreNueva->observacion  = $series->observa;
                                        $mvMadreNueva->faproxparto  = $faproparto;
                                        $mvMadreNueva->IDA          = $ida;
                                        $mvMadreNueva->fepre        = $fepre;
                                        $mvMadreNueva->fecs         = $ultServicio;
                                        $mvMadreNueva->fecup        = $series->fecup;
                                        $mvMadreNueva->vaquera      = null;
                                        $mvMadreNueva->id_finca     = $id_finca;

                                    $mvMadreNueva->save();  
                                }
                            
                                # FIN mvmadres                   
    
                            
                        }   

                        # Actualizamos la tabla sgmv1

                        $casoP = "PREÑ"; //hardcode

                        $mv1Nueva = new \App\Models\sgmv1;

                            $mv1Nueva->id_serie = $series->id;
                            $mv1Nueva->codmadre = $series->serie;
                            $mv1Nueva->serie_hijo   = null;
                            $mv1Nueva->caso         = $casoP;

                            $mv1Nueva->id_finca = $id_finca;

                        $mv1Nueva->save();  
                        
                        # Fin de Tabla sgmv1   
                    }   



                } # /endif

                $procesosUpdate = DB::table('sgauto_processes')
                    ->where([
                            ['id',$request->id[$i]],
                            ['finca_id',$id_finca],
                            ])
                    ->update([
                              'status'     => $status,
                              'updated_at' =>$timesTamps
                             ]);
                /*    
                # We will make to the update of sgauto_proccess status
                try{
                    $proceso ->status = 1; # Signifca que fue actualizado 
                    $proceso->save(); 

                }catch (\Illuminate\Database\QueryException $e){
            
                    return back()->with('ejecutar', 'error');
                }
                */
            } # Fin del for

        } # Fin del else

          
             return back()->with('ejecutar','ok');       
    }


}
