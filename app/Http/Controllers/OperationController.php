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
use Illuminate\Database\QueryException;

use App\Jobs\AutoProcesses;
use App\Models\sgfinca as Finca;
use App\Models\sgauto_operation;

use App\Events\OperationEvent;
use App\Notifications\OperationNotification;

use App\Events\OperationPrenezEvent;
use App\Notifications\OperationPrenez;

use App\Events\OperationPartoEvent;
use App\Notifications\OperationParto;

use App\Events\OperationAbortoEvent;
use App\Notifications\OperationAborto;

use App\Events\OperationMuerteEvent;
use App\Notifications\OperationMuerte;



class OperationController extends Controller
{
    # Mostramos aca la vista para el registro de Pesos a través de los Operadores.

    # -> Mostramos vista y registros de peso de Destete y Peso general
    public function rg_operation(Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','operation.ganaderia');

        $finca = Finca::findOrFail($id_finca);

        $lote = \App\Models\sglote::where([
                                            ['id_finca',$id_finca],
                                            ['tipo','=','Estrategico'],
                                          ])->get();

        $slice_serie = explode(',',$request->serie);
        
        if ( is_null($request->serie) ) {
            
           $operationsProcess = DB::table('sgauto_operations')
                ->select('sgauto_operations.id','sgauto_operations.caso_tipo','sgauto_operations.fecha','sgauto_operations.peso','sgauto_operations.id_serie','sgauto_operations.serie','sgauto_operations.codmadre','sgauto_operations.finca_id','sgauto_operations.status','sgauto_operations.created_at','users.name','users.sigla_user','sgauto_operations.lote','sgauto_operations.chipt_id','sgauto_operations.created_at')
                ->join('users','users.id','=','sgauto_operations.user_id')
                ->where([
                        ['sgauto_operations.finca_id',$id_finca],
                        ])
                ->whereIn('sgauto_operations.caso_tipo',['PD','PG'])
                ->orderBy('sgauto_operations.created_at','DESC')
                ->get();
        
        } else {
            $operationsProcess = DB::table('sgauto_operations')
            ->select('sgauto_operations.id','sgauto_operations.caso_tipo','sgauto_operations.fecha','sgauto_operations.peso','sgauto_operations.id_serie','sgauto_operations.serie','sgauto_operations.codmadre','sgauto_operations.finca_id','sgauto_operations.status','sgauto_operations.created_at','users.name','users.sigla_user','sgauto_operations.created_at')
            ->join('users','users.id','=','sgauto_operations.user_id')
            ->where([
                    ['sgauto_operations.finca_id',$id_finca],
                    ])
            ->whereIn('sgauto_operations.serie',$slice_serie)
            ->whereIn('sgauto_operations.caso_tipo',['PD','PG'])
            ->orderBy('sgauto_operations.created_at','DESC')
            ->get();
        }
            
        $fechaHoy = Carbon::now()->format('Y-m-d');

        # Mostraremos los datos de las series para su pesaje general, no incluye crias antes del destete.
        $series = DB::table('sganims')            
            ->select(DB::raw('DATEDIFF(CURDATE(),sganims.fnac) as edaddias'),
                    DB::raw('ROUND(sganims.ultgdp,3) as ultgdp'), 
                     'sganims.id', 'sganims.serie','sganims.chipt_id','sganims.fnac', 'sganims.codmadre', 'sganims.fulpes','sganims.pesoactual','sganims.pesoi','sgrazas.nombreraza','sgcondicioncorporals.nombre_condicion','sganims.sexo','sgtipologias.nomenclatura as tipo','sganims.nombrelote','sganims.edad' )
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                ->join('sgrazas','sgrazas.idraza','=','sganims.idraza')
                ->join('sgcondicioncorporals','sgcondicioncorporals.id_condicion','=','sganims.id_condicion')
                ->where([
                    ['sganims.id_finca','=',$id_finca],
                    ['sganims.destatado','=',1], #aqui se valida que sean solamente animales destetado
                    ['sganims.status','=',1], # Solo que muestre aimales activos 
                    ])
                ->orderBy('sganims.serie','ASC')                 
                ->get(); 

        $pGDiasDestete = \App\Models\sgparametros_ganaderia::all();

        #Aqui recorremos y obtenemos el parametro Dias de destete.
        foreach ($pGDiasDestete as $key ) {
            $diasDestete = $key->diasaldestete;
        }        

        $seriesdestetar = DB::table('sganims')
               
                ->select(DB::raw('DATE_ADD(sganims.fnac, INTERVAL ' .$diasDestete.' DAY) as fechaproxdestete'),
                        DB::raw('DATEDIFF(CURDATE(),sganims.fnac) as edaddias'),
                        DB::raw('ROUND(sganims.ultgdp,3) as ultgdp'), 
                    'sganims.id', 'sganims.serie','sganims.chipt_id' ,'sganims.fnac', 'sganims.codmadre', 'sganims.fulpes','sganims.pesoactual','sganims.pesoi','sgrazas.nombreraza','sgcondicioncorporals.nombre_condicion','sganims.sexo','sgtipologias.nomenclatura as tipo','sganims.nombrelote' )
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                ->join('sgrazas','sgrazas.idraza','=','sganims.idraza')
                ->join('sgcondicioncorporals','sgcondicioncorporals.id_condicion','=','sganims.id_condicion')
                ->where('sganims.id_finca','=',$id_finca)
                ->where('sganims.destatado','=',0) #aqui se valida que sean solamente animales no destetado
                ->where('sganims.status','=',1) # Solo que muestre aimales activos 
                ->orderBy('sganims.serie','ASC')
                ->get();         

        $loteEstrategico = DB::table('sglotes')
            ->where([
                    ['id_finca',$id_finca],
                    ['tipo','=','Estrategico'],
                    ])
            ->get();
                    

        return view('operation.vista_registro_peso_operation',get_defined_vars());
    }

    public function view_operationregister(Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','operation.ganaderia');

        $finca = Finca::findOrFail($id_finca);

        $lote = \App\Models\sglote::where([
                                            ['id_finca',$id_finca],
                                            ['tipo','=','Estrategico'],
                                          ])->get();

        $slice_serie = explode(',',$request->serie);
        
        $fechaHoy = Carbon::now()->format('Y-m-d');


        $slice_serie = explode(',',$request->serie);

        $slice_chip  = explode(',',$request->chiptid);   

        if ( !empty($request->serie) && !empty($request->chiptid) ) {
               
            return back()->with('mensaje','search'); 
        }

        #return $request;
        if ($request->pesotipo=="PD"){
           
            $operador = $request->pesotipo;
           
            $pGDiasDestete = \App\Models\sgparametros_ganaderia::all();

            #Aqui recorremos y obtenemos el parametro Dias de destete.
            foreach ($pGDiasDestete as $key ) {
                $diasDestete = $key->diasaldestete;
            }

            $fechaad = 'DATE_ADD(sganims.fnac, INTERVAL '.$diasDestete.' DAY)';
         
            $query = DB::table('sganims')
                ->select(DB::raw('DATE_ADD(sganims.fnac, INTERVAL ' .$diasDestete.' DAY) as fechaproxdestete'),
                        DB::raw('DATEDIFF(CURDATE(),sganims.fnac) as edaddias'),
                        DB::raw('ROUND(sganims.ultgdp,3) as ultgdp'), 
                    'sganims.id', 'sganims.serie','sganims.chipt_id' ,'sganims.fnac', 'sganims.codmadre', 'sganims.fulpes','sganims.pesoactual','sganims.pesoi','sgrazas.nombreraza','sgcondicioncorporals.nombre_condicion','sganims.sexo','sgtipologias.nomenclatura as tipo','sganims.nombrelote','sganims.edad' )
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                ->join('sgrazas','sgrazas.idraza','=','sganims.idraza')
                ->join('sgcondicioncorporals','sgcondicioncorporals.id_condicion','=','sganims.id_condicion')
                ->where('sganims.id_finca','=',$id_finca)
                ->where('sganims.destatado','=',0) #aqui se valida que sean solamente animales no destetado
                ->where('sganims.status','=',1) # Solo que muestre aimales activos 
                ->orderBy('sganims.serie','ASC');
                         
                ($request->serie==null) ? "":$query->whereIn('sganims.serie',$slice_serie);
                ($request->chiptid==null) ? "":$query->whereIn('sganims.chipt_id',$slice_chip);
                ($request->codmadre==null) ? "":$query->where('sganims.codmadre','like',$request->codmadre."%");    
                #($request->lote==null) ? "":$query->where('sganims.nombrelote','=',$request->lote);    
                ($request->desde==null) ? "":$query->whereRaw($fechaad.'>'."'".$request->desde."'");
                ($request->hasta==null) ? "":$query->whereRaw($fechaad." ".'<'."'".$request->hasta."'");
                
            $series = $query->get(); 

        } else if($request->pesotipo=="PG") {
       
            $operador = $request->pesotipo;
            #return $operador; 
            $query = DB::table('sganims')            
                ->select(DB::raw('DATEDIFF(CURDATE(),sganims.fnac) as edaddias'),
                        DB::raw('ROUND(sganims.ultgdp,3) as ultgdp'), 
                         'sganims.id', 'sganims.serie','sganims.chipt_id','sganims.fnac', 'sganims.codmadre', 'sganims.fulpes','sganims.pesoactual','sganims.pesoi','sgrazas.nombreraza','sgcondicioncorporals.nombre_condicion','sganims.sexo','sgtipologias.nomenclatura as tipo','sganims.nombrelote','sganims.edad' )
                    ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                    ->join('sgrazas','sgrazas.idraza','=','sganims.idraza')
                    ->join('sgcondicioncorporals','sgcondicioncorporals.id_condicion','=','sganims.id_condicion')
                    ->where([
                        ['sganims.id_finca','=',$id_finca],
                        ['sganims.destatado','=',1], #aqui se valida que sean solamente animales destetado
                        ['sganims.status','=',1], # Solo que muestre aimales activos 
                        ])
                    ->orderBy('sganims.serie','ASC');
                              
                    ($request->serie==null) ? "":$query->whereIn('sganims.serie',$slice_serie);
                    ($request->chiptid==null) ? "":$query->whereIn('sganims.chipt_id',$slice_chip);
                    ($request->codmadre==null) ? "":$query->where('sganims.codmadre','like',$request->codmadre."%");    
               # ($request->lote==null) ? "":$query->where('sganims.nombrelote','=',$request->lote);     
            $series = $query->get();

        }else{
            $operador = "PG";
            #return $operador; 
            $series = DB::table('sganims')            
                ->select(DB::raw('DATEDIFF(CURDATE(),sganims.fnac) as edaddias'),
                        DB::raw('ROUND(sganims.ultgdp,3) as ultgdp'), 
                         'sganims.id', 'sganims.serie','sganims.chipt_id','sganims.fnac', 'sganims.codmadre', 'sganims.fulpes','sganims.pesoactual','sganims.pesoi','sgrazas.nombreraza','sgcondicioncorporals.nombre_condicion','sganims.sexo','sgtipologias.nomenclatura as tipo','sganims.nombrelote','sganims.edad' )
                    ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                    ->join('sgrazas','sgrazas.idraza','=','sganims.idraza')
                    ->join('sgcondicioncorporals','sgcondicioncorporals.id_condicion','=','sganims.id_condicion')
                    ->where([
                        ['sganims.id_finca','=',$id_finca],
                        ['sganims.destatado','=',1], #aqui se valida que sean solamente animales destetado
                        ['sganims.status','=',1], # Solo que muestre aimales activos 
                        ])
                    ->orderBy('sganims.serie','ASC')
                    ->get(); 
        }
        
        return view('operation.vista_registro_peso',get_defined_vars());
    
    }


    public function save_operationregister(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','operation.ganaderia.save');
       

        # Se valida que se haya seleccionado una Opcion [general, Destete]
        if(is_null($request->pesotipo1) || ($request->pesotipo1=="") ){
            return back()->with('sin','tipo');
        }

        # Si es un peso de destete y no la fecha esta en blanco y el lote de destino en blanco emitir alerta
        if(($request->pesotipo1=="PD") && (is_null($request->freg)) ){
            return back()->with('sin','fecha');
        }

        if(($request->pesotipo1=="PD") && (is_null($request->lotedestino)) ){
            return back()->with('sin','lote');
        }

        if(($request->pesotipo1=="PG") && (is_null($request->freg)) ){
            return back()->with('sin','fecha');
        }

        $user_id = auth()->id();
        $userId = $user_id;

        try {

            # 1.- Obtenemos la cantidad de becerros a destetear. 
            $cont = count($request->id);

            for($i=0; $i < $cont; $i++){
                
                $serie = \App\Models\sganim::findOrFail($request->id[$i]);
                
                $newOperation = new \App\Models\sgauto_operation;

                    $newOperation->caso_tipo = $request->pesotipo1;
                    $newOperation->fecha     = $request->freg;
                    $newOperation->peso      = $request->pesodestete[$request->id[$i]];
                    $newOperation->id_serie  = $request->id[$i];
                    $newOperation->serie     = $serie->serie;
                    $newOperation->chipt_id  = $serie->chipt_id;
                    $newOperation->codmadre  = $serie->codmadre;
                    $newOperation->lote      = $request->lotedestino;
                    $newOperation->finca_id  = $id_finca;
                    $newOperation->status    = '0';
                    $newOperation->user_id   = $user_id;

                $newOperation->save();

                #auth()->user()->notify(new OperationNotification($newOperation));
                event(new OperationEvent($newOperation)); 

            }

            return redirect()->route('rg_operation',$id_finca);

            #return back()->with('update', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }

    public function ejecutar_autooperation(Request $request, $id_finca)
    {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
        Gate::authorize('haveaccess','operation.ganaderia.ejecutar');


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
        
        $status = '1'; # ya que los mismo serán actualizados a procesados

        # Aquí obtenemos el parametro tiempo de destete
        $pG = \App\Models\sgparametros_ganaderia::where('id_finca', '=', $finca->id_finca)->get();
            
        foreach ($pG as $key) {
            $tdestete                = $key->diasaldestete;
            $pGPesoAjustadoAlDestete = $key->pesoajustadoaldestete;
            $pGPesoAjustado12m       = $key->pesoajustado12m;
            $pGPesoAjustado18m       = $key->pesoajustado18m;
            $pGPesoAjustado24m       = $key->pesoajustado24m;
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
                $tgesta = $key->tiempogestacion; 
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


        if($request->status=="2"){

            if ($request->idoperation==null) {
                return back()->with('proccess','sr');
            }

            $cont = count($request->idoperation);
          
            for($i=0; $i < $cont; $i++){    
                
                $updateProceso = \App\Models\sgauto_operation::findOrFail($request->idoperation[$i]);
                $updateProceso->status = '2';
                $updateProceso->save();
            }

        }else{
        


            if ($request->idoperation==null) {
                return back()->with('proccess','sr');
            } else { 
            #Si no es nulo que lo active el contador con la cantidad de registros
            $cont = count($request->idoperation);

                #recorremos el Array
                for($i=0; $i < $cont; $i++){    

                    $proceso = \App\Models\sgauto_operation::findOrFail($request->idoperation[$i]);

                    # Validacion extra | no se puede aprobar un registro en revision
                    if ($request->status==1 && $proceso->status==2) {
                        return back()->with('registro','revision'); 
                    }

                    $series = \App\Models\sganim::findOrFail($proceso->id_serie);

                    $tipoanterior = $series->tipo; 

                    if ($proceso->caso_tipo=="PG") {
                        
                        $destetado = 0; #1 = peso de destete
                        
                        # Ubicamos la serie para el registro de peso
                        #$series = \App\Models\sganim::findOrFail($proceso->id_serie);   


                        # 2.2.- Validamos que el peso no venga en nulo o vacio
                        if ( ($proceso->peso==null) or ($proceso->peso==0) ) {
                           
                           # return back()->with('alert','El Peso para la Serie ' .$series->serie.' está en 0 o vacío');

                            return back()->with('peso',$series->serie); 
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
                                    $tipo_nomenclatura = $key->nomenclatura;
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

                            # Registramos la Tipologia al momento del cambio    
                            $pesajeUpdate = DB::table('sgpesos')
                                ->where([
                                        ['fecha','=',$proceso->fecha],
                                        ['id_serie', '=',$series->id],
                                        ['id_finca','=',$id_finca],
                                        ])
                                ->update([
                                          'tipo' => $tipo_nomenclatura,  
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
                                    $tipo_nomenclatura = $key->nomenclatura;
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

                                # Registramos la Tipologia al momento del cambio    
                                $pesajeUpdate = DB::table('sgpesos')
                                    ->where([
                                            ['fecha','=',$proceso->fecha],
                                            ['id_serie', '=',$series->id],
                                            ['id_finca','=',$id_finca],
                                            ])
                                    ->update([
                                              'tipo' => $tipo_nomenclatura,  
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
                                    $tipo_nomenclatura = $key->nomenclatura;
                                    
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

                                # Aca incluimos el Update para actualizar la tipologia en la tabla de peso
                                $pesajeUpdate = DB::table('sgpesos')
                                    ->where([
                                            ['fecha','=',$proceso->fecha],
                                            ['id_serie', '=',$series->id],
                                            ['id_finca','=',$id_finca],
                                            ])
                                    ->update([
                                              'tipo' => $tipo_nomenclatura,  
                                             ]); 
                             
                            } 
                        }

                        # Aca los pesos ajustados paj205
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

                        # Aca incluimos el Update para actualizar la tipologia en la tabla de peso
                        $pesajeUpdate = DB::table('sgpesos')
                            ->where([
                                    ['fecha','=',$proceso->fecha],
                                    ['id_serie', '=',$proceso->id_serie],
                                    ['id_finca','=',$id_finca],

                                    ])
                            ->update([
                                      'tipo' => $tipologia->nomenclatura,  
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

                        # Aca creamos los pesos ajustado para las series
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
                        }

                    
                        $procesosUpdate = DB::table('sgauto_operations')
                            ->where([
                                    ['id',$request->idoperation[$i]],
                                    ['finca_id',$id_finca],
                                    ])
                            ->update([
                                      'status'     => $status,
                                      'updated_at' => $timesTamps,
                                     ]);
                    
                } # Fin del for

            } # Fin del else

        }
 
        return back()->with('ejecutar','ok');
        
    }

    public function eliminar_autooperation(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','operation.ganaderia.delete');
        
        $id = $request->id; 

        $autoProcess = \App\Models\sgauto_operation::findOrFail($id);
 
        try {
            $autoProcess->delete();       

            return back()->with('mensaje', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }

    public function update_autooperation(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','operation.ganaderia.update');

        $user_id = auth()->id();
        try {
            $autoProcess = DB::table('sgauto_operations')
                ->where([
                        ['id',$request->idop],
                        ['finca_id',$id_finca],
                        ])
                ->update([
                          'fecha'       => $request->fecha,
                          'caso_tipo'   => $request->tipocaso,
                          'peso'        => $request->pesomodal,  
                          'lote'        => $request->lotedestino,
                          'status'      => '0',
                          'user_id'     => $user_id
                         ]);

            return back()->with('update', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }

    # /End.-> 

    # Registros de Prenez

    public function rg_operation_prenez(Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','operation.reproduccion');

        $finca = Finca::findOrFail($id_finca);

        $loteEstrategico  = \App\Models\sglote::where([
                                            ['id_finca',$id_finca],
                                            ['tipo','=','Estrategico'],
                                          ])->get();

        $slice_serie = explode(',',$request->serie);
        

        if ( is_null($request->serie) ) {
            
           $operationsProcess = DB::table('sgauto_operations')
                ->select('sgauto_operations.id','sgauto_operations.caso_tipo','sgauto_operations.fecha','sgauto_operations.id_serie','sgauto_operations.serie','sgauto_operations.codmadre','sgauto_operations.finca_id','sgauto_operations.status','sgauto_operations.created_at','users.name','users.sigla_user','sgauto_operations.chipt_id','sgauto_operations.mesespre','sgauto_operations.created_at')
                ->join('users','users.id','=','sgauto_operations.user_id')
                ->where([
                        ['sgauto_operations.finca_id',$id_finca],
                        ])
                ->whereIn('sgauto_operations.caso_tipo',['PR'])
                ->orderBy('sgauto_operations.created_at','DESC')
                ->get();
        
        } else {
            $operationsProcess = DB::table('sgauto_operations')
            ->select('sgauto_operations.id','sgauto_operations.caso_tipo','sgauto_operations.fecha','sgauto_operations.peso','sgauto_operations.id_serie','sgauto_operations.serie','sgauto_operations.codmadre','sgauto_operations.finca_id','sgauto_operations.status','sgauto_operations.created_at','users.name','users.sigla_user','sgauto_operations.mesespre','sgauto_operations.created_at')
            ->join('users','users.id','=','sgauto_operations.user_id')
            ->where([
                    ['sgauto_operations.finca_id',$id_finca],
                    ])
            ->whereIn('sgauto_operations.serie',$slice_serie)
            ->whereIn('sgauto_operations.caso_tipo',['PR'])
            ->orderBy('sgauto_operations.created_at','DESC')
            ->get();
        }
            
        $fechaHoy = Carbon::now()->format('Y-m-d');

                           

        return view('operation.vista_registro_prenez_operation',get_defined_vars());
    }

    public function view_op_prenez_register (Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','operation.reproduccion');

        $finca = Finca::findOrFail($id_finca);

        $contador = count($finca->sgespecies);
   
        $serieNro = $request->serie;

        if ($contador>0) {
            #Si la hay entonces obtenemos los id
            foreach ($finca->sgespecies as $key ) {
                $especie_finca = $key->id;    
            }   

        } else {
           #Entonces lo pasamos a null. 
            $especie_finca = null;    
        }

        $tipoVientres = DB::table('sgtipologias')
                ->where([
                        ['id_especie',$especie_finca],
                        ['destetado',1],
                        ])
                ->get();

        $pMinH  = $tipoVientres->where('sexo',0)->min('peso');       
        $pPromH = $tipoVientres->where('sexo',0)->avg('peso');        
        $pMaxH  = $tipoVientres->where('sexo',0)->max('peso');        

        $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $finca->id_finca)->get();
            
        foreach ($pR as $key) {
                $tgesta =   $key->tiempogestacion; 
                $dapi   =   $key->dapi;
                $dapf   =   $key->dapf;
        }

        if(!is_null($request->serie) ){
           
            $query = DB::table('sganims')
                ->select('sganims.id','sganims.serie','sganims.tipo','sganims.edad','sganims.pesoactual','sganims.fecus','sganims.fecup','sganims.fecupre','sgprenhezs.pre_culminada')
                ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sganims.id')
                ->where([
                        ['sganims.id_finca',$id_finca],
                        ['sganims.destatado','=',1],
                        ['sganims.status','=',1],
                        ['sganims.pesoactual','>',$pPromH],
                        ['sganims.sexo',0],
                       # ['sgprenhezs.pre_culminada','<>',null]
                        ])
                ->orderBy('sganims.serie','ASC');
         
                ($request->serie==null) ? "":$query->when($serieNro, function ($qry) use ($serieNro) {
                    $qry->where('sganims.serie', $serieNro)->orWhere('sganims.chipt_id',$serieNro);
                });

            $vientres = $query->get(); 

            if ( !($vientres->count()>0) ) {
                return back()->with('serie','noexiste');
            }    
            # Aca Validamos si el vientre ubicado posee una preñez activa
            foreach ($vientres as $vientre) {
                $serieId = $vientre->id;
                $serie   = $vientre->serie;
            }

            $prenezActiva = DB::table('sgprenhezs')
                ->where([
                        ['id_serie',$serieId],
                        ['pre_culminada',null]
                        ])
                ->count();  

            if($prenezActiva>0){
                return back()->with('prenez', $serie);
            }

        } else {

            $query = DB::table('sganims')
                ->select('sganims.id','sganims.serie','sganims.tipo','sganims.edad','sganims.pesoactual','sganims.fecus','sganims.fecup','sganims.fecupre','sgprenhezs.pre_culminada')
                ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sganims.id')
                ->where([
                        ['sganims.id_finca',$id_finca],
                        ['sganims.destatado','=',1],
                        ['sganims.status','=',1],
                        ['sganims.pesoactual','>',$pPromH],
                        ['sganims.sexo',0],
                        ['sgprenhezs.pre_culminada','<>',null]
                        ])
                ->limit(1)
                ->orderBy('sganims.serie','ASC');
         
            $vientres = $query->get(); 

        }
        

        $lote = \App\Models\sglote::where([
                                            ['id_finca',$id_finca],
                                            ['tipo','=','Estrategico'],
                                          ])->get();

        $slice_serie = explode(',',$request->serie);
        
        $fechaHoy = Carbon::now()->format('Y-m-d');


        $slice_serie = explode(',',$request->serie);

        $slice_chip  = explode(',',$request->chiptid);   

        if ( !empty($request->serie) && !empty($request->chiptid) ) {
               
            return back()->with('mensaje','search'); 
        }

    
        return view('operation.vista_registro_prenez',get_defined_vars());
    
    }

    public function save_operation_prenez_register(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','operation.reproduccion.save');
        
        $serie = \App\Models\sganim::findOrFail($request->idserie);

        $casoTipo = 'PR'; # Indica que el tipo de operacion es de Registro de Prenez

        # Si la fecha de registro esta en blanco.
        if(is_null($request->fecreg)) {
            return back()->with('sin','fecha');
        }

        if(!is_null($request->fecreg) && (is_null($request->mesesprenez)) ){
            return back()->with('sin','meses');
        }

        $user_id = auth()->id();

        try {

                $newOperation = new \App\Models\sgauto_operation;

                    $newOperation->caso_tipo = $casoTipo;
                    $newOperation->fecha     = $request->fecreg;
                    $newOperation->mesespre  = $request->mesesprenez;
                    $newOperation->id_serie  = $request->idserie;
                    $newOperation->serie     = $serie->serie;
                    $newOperation->chipt_id  = $serie->chipt_id;
                    $newOperation->codmadre  = $serie->codmadre;
                    $newOperation->fecap     = $request->faproparto;
                    $newOperation->fepre     = $request->festipre;
                    $newOperation->fecser    = $request->fecus;
                    $newOperation->finca_id  = $id_finca;
                    $newOperation->status    = '0';
                    $newOperation->user_id   = $user_id;

                $newOperation->save();

            event(new OperationPrenezEvent($newOperation)); 

            return redirect()->route('operation_prenez',$id_finca);

            #return back()->with('update', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }

    public function ejecutar_autooperation_prenez(Request $request, $id_finca)
    {
          
        Gate::authorize('haveaccess','operation.reproduccion.ejecutar');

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
        
        $status = '1'; # ya que los mismo serán actualizados a procesados

        # Aquí obtenemos el parametro tiempo de destete
        $pG = \App\Models\sgparametros_ganaderia::where('id_finca', '=', $finca->id_finca)->get();
            
        foreach ($pG as $key) {
            $tdestete = $key->diasaldestete;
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

        if($request->status=="2"){

            if ($request->idoperation==null) {
                return back()->with('proccess','sr');
            }

            $cont = count($request->idoperation);
          
            for($i=0; $i < $cont; $i++){    
                
                $updateProceso = \App\Models\sgauto_operation::findOrFail($request->idoperation[$i]);
                $updateProceso->status = '2';
                $updateProceso->save();
            }

        }else{

            $cont = count($request->idoperation);

            for($i=0; $i < $cont; $i++){ 

                $proceso = \App\Models\sgauto_operation::findOrFail($request->idoperation[$i]);

                $series = \App\Models\sganim::findOrFail($proceso->id_serie);

                if ($request->status==1 && $proceso->status==2) {
                    return back()->with('registro','revision'); 
                }

                if ($proceso->caso_tipo=="PR") {

                 
                    $pre_culminada = null; # Aseguramos que la preñez se crea con estatus activa

                    # Se calcula en dias el tiempo de gestacion expresado por el palpador
                    $tiempoPrenezAuto = ($proceso->mesespre*30);  # Tiempo preñez dado por el palapdor expresado en dias
                    
                    $fepre  = Carbon::parse($proceso->fecha)->subDays($tiempoPrenezAuto)->format('Y-m-d') ;
                    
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

                    $series_id = $series->id; 
                    $diaprenez = ($proceso->mesespre*30);
                    
                    # Calcula el tiempo limite de Holgura para minimizar el error de prediccion dada por el palpador
                    $limTiempoHolgura = Carbon::parse($fepre)->diffInDays($proceso->fecha) + $tiempoHolgura;

                    # Iniciamos las variables. 
                    $ciclo_id       = null;  
                    $toropaj        = null;
                    $torotemp       = null;
                    $nomi           = null;
                    $data           = null; 
                    $estemporada    = 0;
                    $loteMontaId    = null;
                    $metodo         = null;
                    $tempId         = null;
                    $retValMonta    = null;

                    # 0. Obtenemos los lotes en las que estuvo el vientre en la  monta
                    $loteMonta = DB::table('sgmontas')
                        ->where([
                                ['id_serie',$series->id],
                                ['finim','<=',$fepre],
                                ['ffinm','>=',$fepre],
                                ])
                        ->pluck('id_lotemonta')->toArray();
                                         
                    # Ubicamos la Monta mas Cercana a la fecha Estimada de Prenez y los diferentes Lotes de Montas.
                    $montaMasCercano = DB::table('sgmontas')
                            ->select('sgmontas.fecreg','sgmontas.fecfinrepaso','sglotemontas.id_lotemonta','tempid',DB::raw("ABS(DATEDIFF(sgmontas.fecreg, '$fepre'))  as countAbsMonta"), 'sgmontas.id','sgtempreprods.id as idTemp','sgtempreprods.nombre','sgciclos.id_ciclo','sgciclos.ciclo','sgciclos.tipomonta','sglotemontas.nombre_lote')
                           
                            ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
                            ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
                            ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')          
                            ->whereIn('sgmontas.id_lotemonta',$loteMonta)        
                            ->orderByRaw("ABS(DATEDIFF(fecreg, '$fepre'))")
                            ->first();

                    $montaMasCercanoFinRepaso = DB::table('sgmontas')
                            ->select('sgmontas.fecreg','sgmontas.fecfinrepaso','sglotemontas.id_lotemonta','tempid',DB::raw("ABS(DATEDIFF(sgmontas.fecfinrepaso, '$fepre'))  as countAbsMonta"), 'sgmontas.id','sgtempreprods.id as idTemp','sgtempreprods.nombre','sgciclos.id_ciclo','sgciclos.ciclo','sgciclos.tipomonta','sglotemontas.nombre_lote')
                            ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
                            ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
                            ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
                            ->where([['sgmontas.fecfinrepaso','!=',null]])
                            ->whereIn('sgmontas.id_lotemonta',$loteMonta)        
                            ->orderByRaw("ABS(DATEDIFF(fecfinrepaso, '$fepre'))")
                            ->first();
                    
                     # Buscamos el ultimo servicio
                    $ultimoServicioMasCercano = DB::table('sgservs')
                        ->select('fecha','paju', 'toro','nomi','estemporada','tempid',DB::raw("ABS(DATEDIFF(fecha, '$fepre'))  as countAbsServicio"),'id_ciclo')
                        ->where([
                                ['id_serie',$series->id],
                            #    ['id_ciclo',$cicloId],
                                ])
                        ->where('fecha',function ($qryz) use ($series_id) {
                            $qryz->select(DB::raw('MAX(fecha) as ultserv'))
                                ->from('sgservs')
                                ->where('id_serie','=',$series_id);
                        })
                        ->orderByRaw("ABS(DATEDIFF(fecha, '$fepre'))")
                        ->first();
                                
                    if(!is_null($ultimoServicioMasCercano)){
                        $tiempoServ = Carbon::parse($ultimoServicioMasCercano->fecha)->diffInDays($proceso->fecha);
                        $difServPre = Carbon::parse($ultimoServicioMasCercano->fecha)->diffInDays($fepre);
                    }    

                    # En la variable $retValMonta almacenamos los valores si se trata de una monta mas cercana al principio o al final de la monta.                   
                    $retValMonta = null;
                    /*
                    if (!is_null($montaMasCercano) && (!is_null($montaMasCercanoFinRepaso)) ) {
                        $retValMonta = ($montaMasCercano->countAbsMonta < $montaMasCercanoFinRepaso->countAbsMonta) ? $montaMasCercano : $montaMasCercanoFinRepaso ;  
                    } 
                    */

                    if (count($loteMonta)>0) {
                        # Hay lote (s) de monta
                        if (!is_null($montaMasCercano) && !is_null($montaMasCercanoFinRepaso))  {
                            $retValMonta = ($montaMasCercano->countAbsMonta < $montaMasCercanoFinRepaso->countAbsMonta) ? $montaMasCercano : $montaMasCercanoFinRepaso;   
                        }else if (!is_null($montaMasCercano) && is_null($montaMasCercanoFinRepaso)) {
                            $retValMonta = $montaMasCercano;
                        }else if(is_null($montaMasCercano) && !is_null($montaMasCercanoFinRepaso)){
                            $retValMonta = $montaMasCercanoFinRepaso;
                        }
                    }
                    
               

                    # Si count monaSerie > 0 es porque esta serie tiene un registro en una monta    
                    if (!is_null($retValMonta)){
                        
                        /*
                        $ciclo_id       = $retValMonta->id_ciclo;
                        $tempId         = $retValMonta->idTemp; 
                        $loteMontaId    = $retValMonta->id_lotemonta;  
                        */

                        # Ubicamos el o los lotes de los machos
                        $loteMontaMacho = DB::table('sgmontas')
                                ->select('sgmontas.id_serie','sgmontas.id_lotemonta','sganims.sexo','sgmontas.serie')                
                                ->join('sganims','sganims.id','=','sgmontas.id_serie')
                                ->where([
                                        ['sganims.sexo',1],
                                        ])
                                ->whereIn('sgmontas.id_lotemonta',$loteMonta)  
                                ->pluck('id_lotemonta');

                        # con el Id del lote de monta de los machos buscamos la fecha de registro del vientre cuando estuvo con machos en la monta
                        $vientreMachos = DB::table('sgmontas')
                            ->select('sgmontas.fecreg','sgmontas.fecfinrepaso','sglotemontas.id_lotemonta','tempid',DB::raw("ABS(DATEDIFF(sgmontas.fecreg, '$fepre'))  as countAbsMonta"), 'sgmontas.id','sgtempreprods.id as idTemp','sgtempreprods.nombre','sgciclos.id_ciclo','sgciclos.ciclo','sgciclos.tipomonta','sglotemontas.nombre_lote')
                           
                            ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
                            ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
                            ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')  
                            ->where([
                                    ['id_serie',$series->id],
                                    ])  
                            ->whereIn('sgmontas.id_lotemonta',$loteMontaMacho)        
                            ->orderByRaw("ABS(DATEDIFF(fecreg, '$fepre'))")
                            ->first();     

                        $diaActual  = $proceso->fecha; 
                        #1.- Aqui obtenemos la comparación de la fecha del ultimo servicio. 
                        $tiempoServicio = Carbon::parse($fechaServicio)->diffInDays($diaActual);     

                         # Como existe una monta se compara con el servicio     
                        if (!is_null($ultimoServicioMasCercano) && ($ultimoServicioMasCercano->countAbsServicio <= $retValMonta->countAbsMonta ) ) {

                            if(($ultimoServicioMasCercano->countAbsServicio<=$tiempoLimit) && ($ultimoServicioMasCercano->countAbsServicio<=$limTiempoHolgura)  ) {
                        
                                $toropaj     = $ultimoServicioMasCercano->paju;
                                $nomi        = $ultimoServicioMasCercano->nomi;
                                $tempId      = $ultimoServicioMasCercano->tempid; 
                                $ciclo_id    = $ultimoServicioMasCercano->id_ciclo;

                            }

                        }else{

                            if(!is_null($vientreMachos) && ($vientreMachos->countAbsMonta<=$tiempoLimit) ){
                            
                            # $estemporada        = 1;
                                $metodo             = $vientreMachos->tipomonta;
                                $ciclo_id           = $vientreMachos->id_ciclo;
                                $loteMonta_id       = $vientreMachos->id_lotemonta;
                                $tempId             = $vientreMachos->tempid;

                                $loteMontaMacho = DB::table('sgmontas')
                                    ->select('sgmontas.id_serie','sgmontas.id_lotemonta','sganims.sexo','sgmontas.serie')                
                                    ->join('sganims','sganims.id','=','sgmontas.id_serie')
                                    ->where([
                                            ['sgmontas.id_lotemonta',$loteMonta_id],
                                            ['sganims.sexo',1],
                                            ])
                                    ->get();

                                # Si existen macho (s)   
                                if ($loteMontaMacho->count()>0) {
                                    
                                    $machosMonta = $loteMontaMacho->pluck('serie')->toArray();
                                    $contMacho = count($machosMonta);

                                    if ($contMacho==1) {    
                                        $torotemp = implode(",", $machosMonta);
                                    }else{
                                        $data = implode(",", $machosMonta);
                                    }
                                }
                            } 

                        }

                    }else{
                         # Como no pertenece a una monta en especifico se deja por defecto de tipo monta natural
                        $tipomonta = \App\Models\sgtipomonta::findOrFail(2);

                        $metodo = $tipomonta->nombre;    
                        
                        if ( !is_null($ultimoServicioMasCercano) && ($ultimoServicioMasCercano->countAbsServicio<=$tiempoLimit) && ($ultimoServicioMasCercano->countAbsServicio<=$limTiempoHolgura) && ($difServPre>=0) && ($difServPre <= $tiempoHolgura)) {
                            #Si existe un servicio obtenemos la fecha de servicios
                            
                            $fechaServicio  = $ultimoServicioMasCercano->fecha;
                            $toropaj        = $ultimoServicioMasCercano->paju;
                            $nomi           = $ultimoServicioMasCercano->nomi;

                            #Calculamos con la fecha y dia la diferencia
                            #$diaActual  = $request->fecharegistro; 
                            #1.- Aqui obtenemos la comparación de la fecha del ultimo servicio. 
                            #$tiempoServicio = Carbon::parse($fechaServicio)->diffInDays($diaActual);                    
                        }

                        # Aca se valida que el registro no es de temporada
                        $estemporada    = 0; 
                    }  
                    

                    # Debemos registrar Aca.. 
                    # Buscamos si existe algun registro de preñez en la serie
                    $buscaPrenez = \App\Models\sgprenhez::where('id_serie','=',$series->id)
                        ->where([
                                ['id_finca',$id_finca],
                                ])
                        ->get();
                
                    # Si existe la preñez       
                    if ($buscaPrenez->count()>0) {

                        foreach ($buscaPrenez as $key ) {
                            $fep        = $key->fepre; 
                            $idprenez   = (int) $key->id;
                            $preCulminada = $key->pre_culminada; 
                        } 

                        $tgc = Carbon::parse($proceso->fecha)->diffInDays($fep);

                        # Si la pre;ez no este activa
                        if (!is_null($preCulminada)) {
                            
                            try{
                               
                                //$prenezNueva-> save();
                                $updatePrenez = DB::table('sgprenhezs')
                                        ->where([
                                                ['id','=',$idprenez],  
                                                ])
                                        ->update(['fecap'       =>$faproparto,
                                                'fecas'         =>$fecas,
                                                'fecser'        =>$series->fecus,
                                                'toropaj'       =>$toropaj,
                                                'nomi'          =>$nomi,
                                                'torotemp'      =>$torotemp,
                                                'data'          =>$data,
                                                'fregp'         =>$proceso->fecha,
                                                'intdiaabi'     =>$ida,
                                                'intestpar'     =>$ier,
                                                'pesopre'       =>$series->pesoactual,
                                                'mesespre'      =>$proceso->mesespre,
                                                'dias_prenez'   =>$diaprenez,
                                                'metodo'        =>$metodo,
                                                'pre_culminada' =>$pre_culminada, 
                                                'tempid'        =>$tempId,
                                                'id_ciclo'      =>$ciclo_id,
                                                'estemporada'   =>$estemporada,    
                                                'fepre'         =>$fepre,
                                                'updated_at'    =>$timesTamps]); 
                            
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
                            $prenezHistorial->fecser    = $series->fecus;

                            $prenezHistorial->toropaj   = $toropaj;
                            $prenezHistorial->nomi      = $nomi;
                            $prenezHistorial->torotemp  = $torotemp;
                            $prenezHistorial->data      = $data;

                            $prenezHistorial->fregp     = $proceso->fecha;
                            $prenezHistorial->intdiaabi = $ida;
                            $prenezHistorial->intestpar = $ier;
                            $prenezHistorial->pesopre   = $series->pesoactual;
                            $prenezHistorial->dias_prenez   = $diaprenez;
                            $prenezHistorial->mesespre      = $proceso->mesespre;
                            $prenezHistorial->metodo        = $metodo;
                            $prenezHistorial->fepre         = $fepre;

                            $prenezHistorial->id_ciclo = $ciclo_id;
                            $prenezHistorial->id_finca = $id_finca;
                            $prenezHistorial->pre_culminada = $pre_culminada;
                            $prenezHistorial->estemporada   = $estemporada;
                            $prenezHistorial->tempid        = $tempId;

                            $prenezHistorial-> save(); 

                            

                        } 
                    }else{
                         
                        $prenezNueva = new \App\Models\sgprenhez;

                            $prenezNueva->id_serie  = $proceso->id_serie;
                            $prenezNueva->serie     = $series->serie;
                            $prenezNueva->fecap     = $faproparto;
                            $prenezNueva->fecas     = $fecas;
                            $prenezNueva->fecser    = $series->fecus;

                            $prenezNueva->toropaj   = $toropaj;
                            $prenezNueva->nomi      = $nomi;
                            $prenezNueva->torotemp  = $torotemp;
                            $prenezNueva->data      = $data;

                            $prenezNueva->fregp     = $proceso->fecha;
                            $prenezNueva->intdiaabi = $ida;
                            $prenezNueva->intestpar = $ier;
                            $prenezNueva->pesopre   = $series->pesoactual;

                            $prenezNueva->mesespre      = $proceso->mesespre;
                            $prenezNueva->dias_prenez   = $diaprenez;
                            $prenezNueva->metodo    = $metodo;
                            $prenezNueva->fepre     = $fepre;

                            $prenezNueva->id_ciclo  = $ciclo_id;
                            $prenezNueva->id_finca  = $id_finca;
                            $prenezNueva->pre_culminada = $pre_culminada;
                            $prenezNueva->estemporada   = $estemporada;
                            $prenezNueva->tempid        = $tempId;

                        try{
                            $prenezNueva-> save();

                            $prenez = 1;    
                        }catch (\Illuminate\Database\QueryException $e){
                            $prenez = 0; 
                            return back()->with('mensaje', 'info');
                        }
                                                    
                        $historias = 0;

                        $prenezHistorial = new \App\Models\sgprenhez_historico;

                            $prenezHistorial->id_serie  = $proceso->id_serie;
                            $prenezHistorial->serie     = $series->serie;
                            $prenezHistorial->fecap     = $faproparto;
                            $prenezHistorial->fecas     = $fecas;
                            $prenezHistorial->fecser    = $series->fecus;

                            $prenezHistorial->toropaj   = $toropaj;
                            $prenezHistorial->nomi      = $nomi;
                            $prenezHistorial->torotemp  = $torotemp;
                            $prenezHistorial->data      = $data;

                            $prenezHistorial->fregp     = $proceso->fecha;
                            $prenezHistorial->intdiaabi = $ida;
                            $prenezHistorial->intestpar = $ier;
                            $prenezHistorial->pesopre   = $series->pesoactual;
                            $prenezHistorial->dias_prenez = $diaprenez;
                            $prenezHistorial->mesespre  = $proceso->mesespre;
                            $prenezHistorial->metodo    = $metodo;
                            $prenezHistorial->fepre     = $fepre;

                            $prenezHistorial->id_ciclo = $ciclo_id;
                            $prenezHistorial->id_finca = $id_finca;

                            $prenezHistorial->estemporada   = $estemporada;
                            $prenezHistorial->pre_culminada = $pre_culminada;
                            $prenezHistorial->tempid        = $tempId;

                        $prenezHistorial-> save();  
                    } 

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
                                            'fecs'        =>$series->fecus,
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
                                $mvMadreNueva->fecs         = $$series->fecus;
                                $mvMadreNueva->fecup        = $series->fecup;
                                $mvMadreNueva->vaquera      = null;
                                $mvMadreNueva->id_finca     = $id_finca;

                            $mvMadreNueva->save();  
                        }
                    
                        # FIN mvmadres  
                } #/end PR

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
                    
                # Fin de Tabla sgmv1   

                # /Registro de Prenez

                $procesosUpdate = DB::table('sgauto_operations')
                            ->where([
                                    ['id',$request->idoperation[$i]],
                                    ['finca_id',$id_finca],
                                    ])
                            ->update([
                                      'status'     => $status,
                                      'updated_at' => $timesTamps,
                                     ]);
                }

            }

        return back()->with('ejecutar','ok');
        
    }

    public function update_autooperation_prenez(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','operation.reproduccion.update');

        $user_id = auth()->id();
        try {
            $autoProcess = DB::table('sgauto_operations')
                ->where([
                        ['id',$request->idop],
                        ['finca_id',$id_finca],
                        ])
                ->update([
                          'fecha'       => $request->fecha,
                          'caso_tipo'   => $request->tipocaso,
                          'mesespre'     => $request->mesesmodal,  
                          'status'      => '0',
                          'user_id'     => $user_id
                         ]);

            return back()->with('update', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }

    # /.End Prenez

    # Registro de Aborto
    public function rg_operation_aborto(Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','operation.reproduccion');

        $finca = Finca::findOrFail($id_finca);

        $loteEstrategico  = \App\Models\sglote::where([
                                            ['id_finca',$id_finca],
                                            ['tipo','=','Estrategico'],
                                          ])->get();

        $slice_serie = explode(',',$request->serie);
        
        if ( is_null($request->serie) ) {
            
           $operationsProcess = DB::table('sgauto_operations')
                ->select('sgauto_operations.id','sgauto_operations.caso_tipo','sgauto_operations.fecha','sgauto_operations.id_serie','sgauto_operations.serie','sgauto_operations.codmadre','sgauto_operations.finca_id','sgauto_operations.status','sgauto_operations.created_at','users.name','users.sigla_user','sgauto_operations.chipt_id','sgauto_operations.trimestre','sgauto_operations.created_at','sgauto_operations.causa','sgauto_operations.obser', 'sgauto_operations.mesespre')
                ->join('users','users.id','=','sgauto_operations.user_id')
                ->where([
                        ['sgauto_operations.finca_id',$id_finca],
                        ])
                ->whereIn('sgauto_operations.caso_tipo',['RA'])
                ->orderBy('sgauto_operations.created_at','DESC')
                ->get();
        
        } else {
            $operationsProcess = DB::table('sgauto_operations')
            ->select('sgauto_operations.id','sgauto_operations.caso_tipo','sgauto_operations.fecha','sgauto_operations.peso','sgauto_operations.id_serie','sgauto_operations.serie','sgauto_operations.codmadre','sgauto_operations.finca_id','sgauto_operations.status','sgauto_operations.created_at','users.name','users.sigla_user','sgauto_operations.mesespre','sgauto_operations.created_at','sgauto_operations.trimestre','sgauto_operations.causa','sgauto_operations.obser','sgauto_operations.mesespre')
            ->join('users','users.id','=','sgauto_operations.user_id')
            ->where([
                    ['sgauto_operations.finca_id',$id_finca],
                    ])
            ->whereIn('sgauto_operations.serie',$slice_serie)
            ->whereIn('sgauto_operations.caso_tipo',['RA'])
            ->orderBy('sgauto_operations.created_at','DESC')
            ->get();
        }
            
        $fechaHoy = Carbon::now()->format('Y-m-d');

        $causa = \App\Models\sgcausamuerte::all();

                           
        return view('operation.vista_registro_aborto_operation',get_defined_vars());
    }

    public function view_op_aborto_register (Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','operation.reproduccion');

        $finca = Finca::findOrFail($id_finca);

        $contador = count($finca->sgespecies);
   
        $serieNro = $request->serie;

        if ($contador>0) {
            #Si la hay entonces obtenemos los id
            foreach ($finca->sgespecies as $key ) {
                $especie_finca = $key->id;    
            }   

        } else {
           #Entonces lo pasamos a null. 
            $especie_finca = null;    
        }

        $tipoVientres = DB::table('sgtipologias')
                ->where([
                        ['id_especie',$especie_finca],
                        ['destetado',1],
                        ])
                ->get();

        $pMinH  = $tipoVientres->where('sexo',0)->min('peso');       
        $pPromH = $tipoVientres->where('sexo',0)->avg('peso');        
        $pMaxH  = $tipoVientres->where('sexo',0)->max('peso');        



        if(!is_null($request->serie) ){
            $query = DB::table('sgprenhezs')
               ->join('sganims','sganims.id','=','sgprenhezs.id_serie')
               # ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
               # ->join('sgrazas','sgrazas.idraza','=','sganims.idraza')
               # ->join('sgcondicioncorporals','sgcondicioncorporals.id_condicion','=','sganims.id_condicion')
                ->where([
                        ['sgprenhezs.id_finca',$id_finca],
                        ['sganims.destatado','=',1],
                        ['sganims.status','=',1],
                       # ['sganims.pesoactual','>',$pPromH],
                       # ['sganims.sexo',0],
                         ['sgprenhezs.pre_culminada', null],
                        ])
                ->orderBy('sgprenhezs.serie','ASC');
         
                ($request->serie==null) ? "":$query->when($serieNro, function ($qry) use ($serieNro) {
                    $qry->where('sgprenhezs.serie', $serieNro)->orWhere('sganims.chipt_id',$serieNro);
                });

            $vientres = $query->get(); 

            # Aca Validamos si el vientre ubicado posee una preñez activa

            foreach ($vientres as $vientre) {
                $serieId = $vientre->id;
                $serie   = $vientre->serie;
            }

        
        } else {
            $query = DB::table('sgprenhezs')
                ->join('sganims','sganims.id','=','sgprenhezs.id_serie')
                #->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                #->join('sgrazas','sgrazas.idraza','=','sganims.idraza')
                #->join('sgcondicioncorporals','sgcondicioncorporals.id_condicion','=','sganims.id_condicion')
                ->where([
                        ['sgprenhezs.id_finca',$id_finca],
                        ['sganims.destatado','=',1],
                        ['sganims.status','=',1],
                       # ['sganims.pesoactual','>',$pPromH],
                       # ['sganims.sexo',0],
                       # ['sganims.prenada',1],
                         ['sgprenhezs.pre_culminada', null],
                        ])
                ->limit(1)
                ->orderBy('sgprenhezs.serie','ASC');
         
            $vientres = $query->get(); 

        }
        
        $causa = \App\Models\sgcausamuerte::all();

        $trimestreG = DB::table('sgtrimestregestacions')
                ->where([
                        ['especie_id',$especie_finca],
                        ])
                ->get();


        $lote = \App\Models\sglote::where([
                                            ['id_finca',$id_finca],
                                            ['tipo','=','Estrategico'],
                                          ])->get();

      #  $slice_serie = explode(',',$request->serie);
        
        $fechaHoy = Carbon::now()->format('Y-m-d');

        /*
        * Con esto obtenermos el parametro tiempo de gestacion
        */
        $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $finca->id_finca)->get();
            
        foreach ($pR as $key) {
                //$tgesta = Tiempo de Gestación (días)
                $tgesta = $key->tiempogestacion; 
        }
       
        

        return view('operation.vista_registro_aborto',get_defined_vars());
    
    }

    public function save_operation_aborto_register(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','operation.reproduccion.save');
    

        $casoTipo = 'RA'; # Indica que el tipo de operacion es de Registro de Aborto

        # Si la fecha de registro esta en blanco.
        if(is_null($request->fecreg)) {
            return back()->with('sin','fecha');
        }

        if(!is_null($request->fecreg) && (is_null($request->causa)) ){
            return back()->with('sin','causa');
        }

         if(!is_null($request->fecreg) && (is_null($request->trimestre)) ){
            return back()->with('sin','trimestre');
        }

        $user_id = auth()->id();

        # Con la Fecha estimada de prenez calculamos el tiempo de prenez en meses.

        $mesesPre = Carbon::parse($request->festipre)->diffInMonths($request->fecreg);

        # Buscamos informacion de Prenez para identificar y registrar si dicha prenez tiene tempId y Ciclo_id

        $regPrenez = DB::table('sgprenhezs')
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie',$request->idserie],
                    ['pre_culminada','=',null],
                    ])
            ->whereDate('fepre',$request->festipre)        
            ->first();
  
        try {

                $serie = \App\Models\sganim::findOrFail($request->idserie);
                
                $newOperation = new \App\Models\sgauto_operation;

                    $newOperation->caso_tipo = $casoTipo;
                    $newOperation->fecha     = $request->fecreg;
                    $newOperation->id_serie  = $request->idserie;
                    $newOperation->serie     = $serie->serie;
                    $newOperation->chipt_id  = $serie->chipt_id;
                    $newOperation->codmadre  = $serie->codmadre;                    
                    
                    $newOperation->mesespre  = $mesesPre;
                    $newOperation->causa     = $request->causa;
                    $newOperation->trimestre = $request->trimestre;
                    $newOperation->obser     = $request->obser;

                    $newOperation->finca_id  = $id_finca;
                    $newOperation->status    = '0';
                    $newOperation->user_id   = $user_id;

                    $newOperation->tempid    = $regPrenez->tempid;
                    $newOperation->id_ciclo  = $regPrenez->id_ciclo;

                $newOperation->save();

                event(new OperationAbortoEvent($newOperation)); 

            return redirect()->route('operation_aborto',$id_finca);

            #return back()->with('update', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }

    public function ejecutar_autooperation_aborto(Request $request, $id_finca)
    {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
        Gate::authorize('haveaccess','operation.reproduccion.ejecutar');
        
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
        
        $status = '1'; # ya que los mismo serán actualizados a procesados

        # Aquí obtenemos el parametro tiempo de destete
        $pG = \App\Models\sgparametros_ganaderia::where('id_finca', '=', $finca->id_finca)->get();
            
        foreach ($pG as $key) {
            $tdestete = $key->diasaldestete;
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
                $tgesta = $key->tiempogestacion; 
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

        if($request->status=="2"){

            if ($request->idoperation==null) {
                return back()->with('proccess','sr');
            }

            $cont = count($request->idoperation);
          
            for($i=0; $i < $cont; $i++){    
                
                $updateProceso = \App\Models\sgauto_operation::findOrFail($request->idoperation[$i]);
                $updateProceso->status = '2';
                $updateProceso->save();
            }

        }else{

            $cont = count($request->idoperation);

            for($i=0; $i < $cont; $i++){ 

                $proceso = \App\Models\sgauto_operation::findOrFail($request->idoperation[$i]);

                $series = \App\Models\sganim::findOrFail($proceso->id_serie);

                # Validacion extra | no se puede aprobar un registro en revision
                if ($request->status==1 && $proceso->status==2) {
                    return back()->with('registro','revision'); 
                }

                # Aqui el proceso de Aborto    
                if ($proceso->caso_tipo=="RA") {

                    # Validamos si la serie esta en una temporada activa. 
                    # Obtenemos el Evento
                    $ieeCalculo = DB::table('sganims')
                        ->select( DB::raw('MAX(sgprenhezs.fepre) as fepre, MAX(sgpartos.fecpar) as fecpar, MAX(sgpartosncs.fecregistro) as fecregistro, MAX(sgabors.fecr) as fecr, MAX(sgservs.fecha) as fecha, MAX(sgcelos.fechr) as fechr' ) )
                        ->leftjoin('sgprenhezs','sganims.id','=','sgprenhezs.id_serie')
                        ->leftjoin('sgpartosncs','sganims.id','=','sgpartosncs.id_serie')
                        ->leftjoin('sgpartos','sganims.id','=','sgpartos.id_serie')
                        ->leftjoin('sgabors','sganims.id','=','sgabors.id_serie')
                        ->leftjoin('sgservs','sganims.id','=','sgservs.id_serie')
                        ->leftjoin('sgcelos','sganims.id','=','sgcelos.id_serie')
                        ->where([
                                ['sganims.id_finca',$id_finca],
                                ['sganims.id',$series->id],
                                ])
                        ->get(); 

                    
                    $fechaUltimoIee = $ieeCalculo->max('fepre','fecpar','fecregistro','fecr','fecha', 'fechr');

                    $ieeDifDias = Carbon::parse($fechaUltimoIee)->diffInDays($proceso->fecha);

                    
                    # Partiendo del principio que para registrar un aborto el vientre debe estar prenado.
                    # Obtendremos de alli los datos de la temporada y clasificar si es de temporada o no.

                    $seriePre = DB::table('sgprenhezs')
                        ->where([
                                ['id_serie',$series->id],
                                ['pre_culminada',null],
                                ])
                        ->get();         

                    # Aca validamos, Si existe la prenez identificamos si es de temporada y el ciclo sino no es detemporada y por tanto su ciclo es null.
                    
                    if($seriePre->count()>0) {
                        # Se existe la prenez activa
                        foreach ($seriePre as $regPre) {
                            $estemporada = $regPre->estemporada;
                            $ciclo_id    = $regPre->id_ciclo;
                            $tempid      = $tempid;
                        }
                    } else{

                        return back()->with('sin','prenez');
                    }   


                    $ciclo = \App\Models\sgciclo::findOrFail($ciclo_id);

                    $tipomonta = \App\Models\sgtipomonta::findOrFail($ciclo->id_tipomonta);

                    $condicion = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

                    $raza = \App\Models\sgraza::findOrFail($series->idraza); 

                    # Llevamos los meses de prenez a dias con la finalidad de obtener los timestres.
                    $diap = $proceso->mesespre*30; 

                    $trimestreG = DB::table('sgtrimestregestacions')
                        ->where([
                                ['especie_id',$especie_finca],
                                ])
                        ->get();

                    if($trimestreG->count()>0){
                        #Si existe el parametro de reproduccion
                        foreach($trimestreG as $value){
                            $t1 = $value->t1;
                            $t1_name = $value->t1_name;
                            $t2 = $value->t2;
                            $t2_name = $value->t2_name;
                            $t3 = $value->t3; 
                            $t3_name = $value->t3_name;
                        }
                     } else {
                         return back()->with('msj_t','tG');
                     }

                   
                    #hardcode
                    if (($diap >=1) and ($diap<=$t1)) {
                    
                        $trimestre = $t1_name;
                    }

                    if( ($diap>$t1) and ($diap<=$t2) ){
                       
                        $trimestre = $t2_name;
                    }
                    
                    if( ($diap>$t2) and ($diap<=$t3) ){
                        
                        $trimestre = $t3_name;
                    }


                   

                    $caso = "ABORTO"; //hardcod

                    $abortoNuevo = new \App\Models\sgabor;

                    $abortoNuevo->id_serie  = $proceso->id_serie;
                    $abortoNuevo->serie     = $proceso->serie;
                    $abortoNuevo->fecr      = $proceso->fecha;
                    $abortoNuevo->diap      = $diap;
                    $abortoNuevo->causa     = $proceso->causa;
                    $abortoNuevo->obser     = $proceso->obser;
                    $abortoNuevo->trimestre = $trimestre;
                    $abortoNuevo->tgv       = $proceso->trimestre;
                    $abortoNuevo->id_ciclo  = $ciclo_id;
                    $abortoNuevo->id_finca  = $id_finca;
                    $abortoNuevo->estemporada   = $estemporada;
                    $abortoNuevo->tempid        = $tempid;

                    
                    try{

                        $abortoNuevo-> save();
                        #Se Cambian los parametros tipologicos para cambio e tipologia
                        $pario      = 1;  
                        $tienecria  = 1; // Equivale a No Culminó su tiempo de Gestación
                        $criaviva   = 0; 
                        $prenez     = 0;    
                    }catch (\Illuminate\Database\QueryException $e){
                        #Se devuelven los cambios en caso de haber un error.
                        $pario      = 1;  
                        $tienecria  = 0;
                        $criaviva   = 1; 
                        $prenez     = 1;
                            return back()->with('mensaje', 'error');
                    } 

                    # Se cuentan la cantidad de prenez que se registran a la fecha por la fecha de registro
                    $countaborto =  DB::table('sgabors')
                         ->where([
                                    ['fecr','=',$proceso->fecha],
                                    ['id_finca','=', $id_finca],
                                    ['id_ciclo','=', $ciclo_id],
                                 ])
                         ->count(); 

                    $nroaborto = DB::table('sghistoricotemprepros')
                         ->where([
                                 ['fecharegistro','=',$proceso->fecha],
                                 ['id_finca','=', $id_finca],
                                 ['id_ciclo','=', $ciclo_id],   
                                 ])
                         ->update(['nroabort'  => $countaborto,
                                   'updated_at'=> $timesTamps 
                                  ]);

                    # Aqui actualizamos la Tipologia en caso de una aborto
                    # ya que es un proceso que conlleva a eso.
                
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
                
                    #Actualizamos la tipologia
                    #Obtenemos la tipologia anterior
                    $tipoAnterior = $tipologiaName;
                    $nroMonta = $series->nro_monta;

                    # Novilla Prenada, Novilla 1 pasa a Jorra 
                    if( ($edad>0) && ($destetado==1) && ($nro_monta>=0) && ($prenada==1) && ($parida==0) && ($tienecria==0) && ($criaviva==0) && ($ordenho==0) && ($detectacelo==0) && ($sexo==0) ){ 

                        $prenada    = 0;
                        $parida     = 1;
                        $tienecria  = 1;
                        $criaviva   = 0;
                    }

                    # Jorra
                    if( ($edad>0) && ($destetado==1) && ($nro_monta>=0) && ($prenada==1) && ($parida==1) && ($tienecria==0) && ($criaviva==0) && ($ordenho==0) && ($detectacelo==0) && ($sexo==0) ){ 

                        $prenada    = 0;
                        $parida     = 1;
                        $tienecria  = 1;
                        $criaviva   = 0;
                    }

                    # Serie PÑ con Cria ->V
                    if( ($edad>0) && ($destetado==1) && ($nro_monta>=0) && ($prenada==1) && ($parida==1) && ($tienecria==1) && ($criaviva==1) && ($ordenho==0) && ($detectacelo==0) && ($sexo==0) ){ 
                        $prenada    = 0;
                        $parida     = 1;
                        $tienecria  = 1;
                        $criaviva   = 1;
                        
                    }

                    # Actualizamos 
                    $tipologia= DB::table('sgtipologias')
                        ->where([
                            #    ['edad','=',$edad],
                            #    ['peso','=',$peso],
                                ['destetado','=',$destetado],
                                ['sexo','=',$sexo],
                                ])
                        ->where([
                                ['nro_monta','<=',$nroMonta],
                                ['prenada','=',$prenez],
                                ['parida','=',$pario],
                                ['tienecria','=',$tienecria],                        
                                ]) //Revisar aqui
                        ->where([
                                ['criaviva','=',$criaviva],
                                ['ordenho','=',$ordenho],
                                ['detectacelo','=',$detectacelo],
                                ['id_especie',$especie_finca],
                                ])
                        ->get();

                    foreach ($tipologia as $key ) {
                        $tipologiaName  = $key->nombre_tipologia;
                        $idtipo         = $key->id_tipologia;
                        $prenada        = $key->prenada;
                        $tcria          = $key->tienecria;
                        $criav          = $key->criaviva;
                        $ordenho        = $key->ordenho;
                        $detectacelo    = $key->detectacelo;
                    }   

                    $idTipologiaNueva   = $idtipo;
                    $nuevaTipologiaName = $tipologiaName;
                    $prenhada           = $prenada;
                    $tienecria          = $tcria;
                    $criaViva           = $criav;
                    $ordeNho            = $ordenho;
                    $detectaCelo        = $detectacelo;                   

                    # Buscamos la fecha del perimer servicio
                          
                    $servicio = DB::table('sgservs')
                        ->select(DB::raw('MIN(fecha) as fpserv'))
                        ->where([
                                ['id_serie','=',$series->id],
                                ['id_finca','=',$id_finca],
                                ])
                        ->get();
                
                    # Si tenemos registros buscamos la fecha del primer servicio
                      
                    if ($servicio->count()>0) {
                        #Si existe el servicio buscamo la fecha del primer servicio.
                        foreach ($servicio as $key) {
                            $fechaPrimerServicio = $key->fpserv;    
                        }
                    } else {
                        $fechaPrimerServicio = null; 
                    }
                    # Con la fecha del primer servicio buscamo la tipologia primer servicio
                    $tipoPrimerServicio = DB::table('sgservs')
                        ->where([
                                ['id_serie','=',$series->id],
                                ['fecha','=',$fechaPrimerServicio],
                                ['id_finca','=',$id_finca],
                                ])
                        ->get();
                
                    if ($tipoPrimerServicio->count()>0) {
                        #Con la fecha del primer servicio obtenemos el ID de la tipologia Primer Servicio
                        foreach ($tipoPrimerServicio as $key) {
                            $id_tipologia = $key->id_tipologia;
                            $pesops = $key->peso;   
                        }
                        
                        # Con id ubicamos la Tipoloiga en la tabla
                        $tipologia = \App\Models\sgtipologia::findOrFail($id_tipologia);
                        #Obtenemos el Nombre de la Tipologia    
                        $tipops= $tipologia->nombre_tipologia;
                        #Obtenemos el peso que tiene la serie en el primer servicio
                        $pesops = $pesops; 

                    } else {
                        $tipops= null; //No existe
                        $pesops = null; //no existe
                    } #Fin ./ Tipologia y Edad Cuando se realizó el primer servicio
                    
                    # Aquí buscamos la fecha del primer servicio donde se generó la preñez  
                    $servicioPrimerPrenez = DB::table('sgprenhez_historicos')
                        ->select(DB::raw('MIN(fecser) as fespr'))
                        ->where([
                                ['id_finca', '=',$id_finca],
                                ['id_serie','=',$series->id],
                                ['toropaj','<>',null],
                                ])
                        ->orWhere('torotemp','<>',null)
                        ->get();  
                    # Comprobamos si existe el servicio que generó la preñez    
                    if ( $servicioPrimerPrenez->count()>0) {
                        #Si existe, obtenemos fecha de primer servicio 
                        foreach ($servicioPrimerPrenez as $key) {
                            $fechasPr = $key->fespr; 
                        }
                    } else {
                        $fechasPr = null; 
                    }           
                    /*
                    Con la fechasPr creamos una consulta para verificar 
                    si se trata de una preñez por toropajuela o torotempt 
                    */
                    $prenezHistorico = DB::table('sgprenhez_historicos')
                        ->where([
                                ['id_finca', '=',$id_finca],
                                ['id_serie','=',$series->id],
                                ['fecser','=',$fechasPr],
                                ])                    
                        ->get();  

                    # Si existe la preñez, ubicamos el valor de Toropaj, Nomi, ToroTemp.    
                    if ($prenezHistorico->count()>0) {
                        foreach ($prenezHistorico as $key) {
                            $toropaj    = $key->toropaj;
                            $nomi       = $key->nomi;
                            $torotemp   = $key->torotemp; 
                        }
                    } else {
                        
                        $toropaj    = null;
                        $nomi       = null;
                        $torotemp   = null;
                    }

                    #Con los valores anteriores identificamos la pajuela
                    $pajuela = DB::table('sgpajus')
                        ->where([
                                ['id_finca','=',$id_finca],
                                ['serie','=',$toropaj],
                                ])
                        ->get();
                    
                    # Si la pajuela existe ubicamos sus datos como id, raza, fech nac. Nombre Padre         
                    if ($pajuela->count()>0) {
                        # Como la pajuela existe entonces marcamos a verdadero que se trata de una pajuela
                        $espajuela = 1; 
                        foreach ($pajuela as $key) {
                            $idpaju = $key->id;
                            $razapaju = $key->nombreraza;
                            $fechanac = $key->fnac;
                            $nombrepa = $key->nomb; 
                        }
                        $nombrepadre = $nombrepa;
                        $razapadre = $razapaju;
                        $tipopadre = null;
                        $fechanacpadre = $fechanac;
                    } else {
                        # Si no existe la pajuela, sus valores pasan a null.
                        $idpaju = null;
                        $razapaju = null;
                        $fechanac = null;
                        $nombrepa = null;

                        $nombrepadre = $nombrepa;
                        $razapadre = $razapaju;
                        $tipopadre = null;
                        $fechanacpadre = $fechanac;
                        #Como la pajuela no existe entonces marcamos a falso 
                        $espajuela = 0; 
                    }
                    
                    # Ubicamos si es Toro en caso de existir la Preñez Historico                
                    $toro = DB::table('sganims')
                        ->where([
                                ['id_finca','=',$id_finca],
                                ['serie','=',$torotemp],
                                ])
                        ->get();

                    # Verificamos que el $torotemp exista
                    if ($toro->count()>0) {
                        #Si Toro existe entonces marcamos a falso ya que se trata de un Toro
                        $espajuela = 0; 
                        foreach ($toro as $key) {
                            $razatoro = $key->idraza;
                            $idtipo = $key->id_tipologia;
                            $fecnacPadre = $key->fnac;
                        }
                        
                        $raza = \App\Models\sgraza::findOrFail($razatoro);
                        $tipotoro = \App\Models\sgtipologia::findOrFail($idtipo);
                        
                        $razapadre = $raza->nombreraza;
                        $tipopadre = $tipotoro->nombre_tipologia;
                        $fechanacpadre = $fecnacPadre;
                        $nombrepadre = null; //el nombre del padre no existe en la tabla sganims

                    } else {
                        # Si no existe el Toro, entonces se asume que fue una monta natural  
                        $razapadre = null;
                        $tipopadre = null;
                        $fechanacpadre = null;
                        $nombrepadre = null;
                        $toro =  null; 
                        #Se pasa a falso ya que fue por Monta natural
                        $espajuela = 0;         
                    }
                    
                    # Actualizamos las variables si proviene de Pajuela o Toro.
                    $fechasPr = $fechasPr; 
                    $codtpajuela = $toropaj;
                    $nomi = $nomi;
                    $torotemporada = $torotemp;

                    $razapadre = $razapadre;
                    $tipopadre = $tipopadre;
                    $fechanacpadre = $fechanacpadre;
                    $nombrepadre = $nombrepadre;
                    
                    
                    # Ubicamos el primer servicio
                    
                    $primerServicio = DB::table('sgservs')
                        ->select(DB::raw('MIN(fecha) as fpservicio'))
                        ->where([
                                ['id_finca', '=',$id_finca],
                                ['id_serie','=',$series->id],
                                ])
                        ->get();

                    
                    # Comprueba que el Primer servicio exista para darnos la edad sino pasa a null.
                    
                    if ( $primerServicio->count()>0 ) {
                        foreach ($primerServicio as $key) {
                            $fecha = $key->fpservicio;
                        }
                    } else {
                        # No tiene servicio creado
                        $fecha=null; //no existe;
                    }
                    # Ubicamosla Edad primer servicio
                    $edadPrimerServicio = DB::table('sgservs')
                        ->where([
                                ['id_finca', '=',$id_finca],
                                ['id_serie','=',$series->id],
                                ['fecha','=', $fecha],
                                ])
                        ->get();        

                    if ($edadPrimerServicio->count()>0) {
                        foreach ($edadPrimerServicio as $key ) {
                            $edadPservicio = $key->edad;
                        }
                    } else {
                        $edadPservicio = null; //es decir no existe 
                    }
                    /*
                    * Ubicamos la fecha del Primer parto
                    */  
                    $fechaPrimerParto = DB::table('sgpartos')
                        ->select(DB::raw('MIN(fecpar) as fprimerParto'))
                        ->where([
                                ['id_finca', '=',$id_finca],
                                ['id_serie','=',$series->id],
                                ])
                        ->get(); 
                    
                    if ($fechaPrimerParto->count()>0) {
                        foreach ($fechaPrimerParto as $key) {
                            $fpParto = $key->fprimerParto; 
                        }               
                    } else {
                        $fpParto=null; // no existe
                    }                        
                    /*
                    * La edad del primer Parto
                    */
                    $edadPrimerParto = DB::table('sgpartos')
                        ->where([
                                ['id_finca', '=',$id_finca],
                                ['id_serie','=',$series->id],
                                ['fecpar','=',$fpParto],
                                ])
                        ->get();

                    if ($edadPrimerParto->count()>0) {
                        foreach ($edadPrimerParto as $key ) {
                            $edadPp = $key->edad; 
                        }
                    } else {
                        $edadPp=null; 
                    }
                    /*
                    * Ubicamos El numero de celos por la temporada de monta
                    */
                    $celos = DB::table('sgcelos')
                        ->where([
                                ['id_finca','=',$id_finca],
                                ['id_ciclo','=',$ciclo_id],
                                ['id_serie','=',$series->id],
                                ])
                        ->get();

                    $nroCelos = $celos->count();    
                
                    # Ubicamos fecha del primer celo y la edad que se tenia en el primer celo
                    
                    $fechaPrimerCelo = DB::table('sgcelos')
                        ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                        ->where([
                                ['id_finca', '=',$id_finca],
                                ['id_ciclo','=',$ciclo_id],
                                ['id_serie','=',$series->id],
                                ])
                        ->get(); 
                    # if ( ($fechaPrimerCelo==null) or empty($fechaPrimerCelo) ) {
                    if ( $fechaPrimerCelo->count()>0) {

                        foreach ($fechaPrimerCelo as $key) {
                            $fPrimerCelo = $key->fecPrimerCelo;
                        }

                        $fpCelo = $fPrimerCelo;

                        # *************************************************
                            //Se calcula con la herramienta carbon la edad
                        $year = Carbon::parse($series->fnac)->diffInYears($fpCelo);
                            //Se multiplica los años obtendios por 12 para saber los meses de la cantidad de años.
                        $dt = $year*12;
                            //se restan los meses para obtener los meses transcurridos. 
                        $months = Carbon::parse($series->fnac)->diffInMonths($fpCelo) - $dt;
                            // se pasa a la variable edad, para guardar junto a la información que proviene del form.
                        $edadpc = $year."-".$months;
                        # *************************************************                     
                    } else {
                        $fpCelo = null; 
                        $edadpc = null; // no exsite;
                    }

                    $fechaUltimoCelo = DB::table('sgcelos')
                        ->select(DB::raw('MAX(fechr) as fecUltimoCelo'))
                        ->where([
                                ['id_finca', '=',$id_finca],
                                ['id_ciclo','=',$ciclo_id],
                                ['id_serie','=',$series->id],
                                ])
                        ->get(); 
                    /*
                    * Comprobamos si el ultimo celo existe que lo entrege sino que sea null
                    */
                    if ( $fechaUltimoCelo->count()>0 ) {

                        foreach ($fechaUltimoCelo as $key) {
                            $fuCelo = $key->fecUltimoCelo;
                        }
                        $fuc = $fuCelo;
                    } else {
                        $fuc = null;
                    }   
                    
                    # Con ultimo celo buscamos el ultimo Intervalo de Celo registrado.
                    
                    $ultimoCelo = DB::table('sgcelos')
                        ->where([
                                ['id_finca', '=',$id_finca],
                                ['id_ciclo','=',$ciclo_id],
                                ['id_serie','=',$series->id],
                                ['fechr','=',$fuc],
                                ])
                        ->get(); 

                    if ( ($ultimoCelo->count()>0) ) {
                        foreach ($ultimoCelo as $key ) {
                            $ientcel = $key->dias; 
                        }   
                        $ientcelos = $ientcel;

                    } else {
                        $ientcelos= null; 
                    }   
                    /*
                    * Ubicamos el ultimo servicio
                    */
                    $ultServicio = DB::table('sgservs')
                        ->select(DB::raw('MAX(fecha) as fultservicio'))
                        ->where([
                                ['id_finca', '=',$id_finca],
                                ['id_serie','=',$series->id],
                                ])
                        ->get();

                    if ($ultServicio->count()>0) {
                        foreach ($ultServicio as $key) {
                            $fUltserv = $key->fultservicio;
                        }
                    } else {
                        # No tiene servicio creado
                        $fUltserv = null; //es decir no existe 
                    }
                    # Ubicamosla iserv del ultimo servicio
                    $intServicio = DB::table('sgservs')
                        ->where([
                                ['id_finca', '=',$id_finca],
                                ['id_serie','=',$series->id],
                                ['fecha','=', $fUltserv],
                                ])
                        ->get();  

                    if ($intServicio->count()>0 ) {
                        foreach ($intServicio as $key ) {
                            $intEntreServ = $key->iers; 
                        }   
                    } else {
                        $intEntreServ=null; //no existe.
                    }
                    /*
                    * Buscamo la preñez actual para saber el tiempo de secado
                    */  
                    $prenezActual = DB::table('sgprenhezs')
                        ->where([
                                ['id_finca','=',$id_finca],
                                ['id_serie','=',$series->id],
                                ])
                        ->get(); 
                    if ($prenezActual->count()>0) {

                        foreach ($prenezActual as $key ) {
                            # Obtenemos la informacion de prenez para este caso utilizaremos la fecas
                            $fechaAproxSecado = $key->fecas; 
                        }   
                    } else {
                        $fechaAproxSecado = null; 
                    }

          
                    # Obtenemos la ultima preñez
                    $ultimaprenez = DB::table('sgprenhezs')  
                        ->select(DB::raw('MAX(fepre) as ultprenez'))
                        ->where([
                                ['serie', '=', $series->serie],
                                ['id_finca','=',$id_finca],
                                ])
                        ->get();
                
                    foreach ($ultimaprenez as $key) {
                        $ultprenez = $key->ultprenez;   
                    } 

                    # Fecha del ultimo parto
                    
                    $fechaUltimoParto = DB::table('sgpartos')
                        ->select(DB::raw('MAX(fecpar) as fultParto'))
                        ->where([
                                ['id_finca', '=',$id_finca],
                                ['id_serie','=',$series->id],
                                ])
                        ->get();  

                    if ($fechaUltimoParto->count()>0 ) {

                        foreach ($fechaUltimoParto as $key) {
                            $fultParto = $key->fultParto; 
                        }   
                    } else {
                        $fultParto=null; //No existe
                    }

                    $intervaloEntreParto =  DB::table('sgpartos')
                        ->where([
                                ['id_finca', '=',$id_finca],
                                ['id_serie','=',$series->id],
                                ['fecpar','=',$fultParto],
                                ])                
                        ->get();                        
                
                    if ($intervaloEntreParto->count()>0) {
                        foreach ($intervaloEntreParto as $key) {
                            $intentpart = $key->ientpar; 
                        }
                    } else {
                        $intentpart = null; //ya que no existe;
                    }
                    /*
                    * Con esto calculamos los valores IPARPC e IPARPS
                    */
                    if ( ($intentpart>0) and !($fpCelo==null)  ) {
                        # si el Intervalo entre parto existe.
                        $difdias = Carbon::parse($fpCelo)->diffInDays($fultParto);
                        $iparpc = $intentpart - $difdias;
                    } else {
                        # De lo contrario
                        $iparpc = null; // Es decir no existe 
                    }
                
                    /********************************************************/
                    
                    # Se actualiza la tabla de Sghprenhez = sghpro, por cada parto que se realiza 
                    $sghprodNuevo = new \App\Models\sghprenhez;

                        $sghprodNuevo->id_serie = $series->id;
                        $sghprodNuevo->serie = $series->serie;
                        $sghprodNuevo->tipo = $tipoAnterior;

                        #Condicion de la madres
                        $sghprodNuevo->estado   = $condicion->nombre_condicion;
                        $sghprodNuevo->raza     = $raza->nombreraza;
                        $sghprodNuevo->idraza   = $raza->idraza;
                        
                        $sghprodNuevo->edad = $series->edad;
                        $sghprodNuevo->nservi = $series->nservi;
                        $sghprodNuevo->tipops = $tipops;
                        $sghprodNuevo->pesps = $pesops;
                        $sghprodNuevo->fecps = $fechaPrimerServicio;
                        $sghprodNuevo->edadps = $edadPservicio;

                        $sghprodNuevo->fecspr = $fechasPr;
                        $sghprodNuevo->codtp = $codtpajuela;
                        $sghprodNuevo->respi = $nomi;
                        $sghprodNuevo->torotemp = $torotemporada;

                        $sghprodNuevo->tipoap = $series->tipoanterior;
                        $sghprodNuevo->fecup = $fultParto;
                        $sghprodNuevo->edadpp = $edadPp;
                        
                        #Se registran los datos de abortos en la tabla sghpreñex = sghpro

                        $sghprodNuevo->fecabo = $proceso->fecha; //La fecha en que nace la cria
                        $sghprodNuevo->causab = $proceso->causa;
                        $sghprodNuevo->aobsab = $proceso->obser;
                        
                        # $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                        
                        $retVal = $diap;

                        $sghprodNuevo->diapr = $retVal;

                        #Verificamos si viene el padre es pajuela o torotemporada.
                        if (!$codtpajuela==null) {
                            $codpadre = $codtpajuela;
                        } else {
                            $codpadre = $torotemporada;
                        }
                        if (($codtpajuela==null) and ($torotemporada==null)) {
                            $codpadre = null; //Se desconoce el valor del codigo del padre; 
                        }

                        $sghprodNuevo->codp         = $codpadre;
                        $sghprodNuevo->razapadre    = $razapadre;
                        $sghprodNuevo->nombrepadre  = $nombrepadre;
                        $sghprodNuevo->tipopadre    = $tipopadre;
                        $sghprodNuevo->fechanacpadre = $fechanacpadre;
                        
                        $sghprodNuevo->espajuela = $espajuela;

                        $sghprodNuevo->fecas = $fechaAproxSecado;

                        $sghprodNuevo->ncelos = $nroCelos;
                        $sghprodNuevo->fecpc = $fpCelo;
                        $sghprodNuevo->edadpc = $edadpc;
                        $sghprodNuevo->fecuc = $fuc;

                        $sghprodNuevo->ientcel = $ientcelos;
                        $sghprodNuevo->iserv = $intEntreServ;
                        $sghprodNuevo->ientpar = $intentpart; 

                        $sghprodNuevo->iparps = $iparpc;
                        $sghprodNuevo->iparpc = $iparpc; 

                        $sghprodNuevo->id_temp_repr = $tempid; //Se guarda la temporada de reproduccion.
                        $sghprodNuevo->nciclo = $ciclo_id;
                        $sghprodNuevo->id_finca = $id_finca;

                    $sghprodNuevo->save(); 

                    /* ----------------------------------------------------------
                    *  Fin de Actualización Tabla de sghprenez = sghprod
                    -----------------------------------------------------------*/       
                    $fecsistema = Carbon::now(); 
                    /*
                    * Se actualiza la tabla mv1 manejo de vientre Cría 1 muerto
                    */
                    # Segunda Cria 1 muerta mv1
                    # Se actualiza la tabla mv1 manejo de vientre para cría muerta                 
                    $mv1Nuevo = new \App\Models\sgmv1;

                        $mv1Nuevo->id_serie = $series->id;
                        $mv1Nuevo->codmadre = $series->serie;
                        $mv1Nuevo->caso     = $caso;
                        $mv1Nuevo->fecha    = $proceso->fecha;
                        $mv1Nuevo->fecs     = $fecsistema;
                        $mv1Nuevo->id_finca = $id_finca;

                    $mv1Nuevo->save();

                    /*
                    * Aqui Actualizamos la tabla datos de Vida
                    */
                    $datosDeVidaNuevo = new \App\Models\sgdatosvida;
                    
                        $datosDeVidaNuevo->id_serie = $series->id;
                        $datosDeVidaNuevo->seriem   = $series->serie;
                        $datosDeVidaNuevo->fecha    = $proceso->fecha;
                        $datosDeVidaNuevo->caso     = $caso;

                        $datosDeVidaNuevo->nservicios   = $series->nservi;
                        $datosDeVidaNuevo->pesps        = $pesops;
                        $datosDeVidaNuevo->edadps       = $edadPservicio;
                        $datosDeVidaNuevo->codp         = $codpadre;
                        $datosDeVidaNuevo->edadpp       = $edadPp;

                        $datosDeVidaNuevo->diapr        = $retVal;
                        $datosDeVidaNuevo->ncelos       = $nroCelos;
                        $datosDeVidaNuevo->edadpc       = $edadpc;

                        $datosDeVidaNuevo->fecas = $fechaAproxSecado;

                        $datosDeVidaNuevo->ientpar      = $intentpart; 
                        $datosDeVidaNuevo->ientcel      = $ientcelos;
                        $datosDeVidaNuevo->iserv        = $intEntreServ;
                        $datosDeVidaNuevo->iee          = $ieeDifDias; # Mejorar

                        $datosDeVidaNuevo->id_finca = $id_finca;

                    $datosDeVidaNuevo->save();
                
                    # Se actualiza a 0 = False, es decir no culmino su preñez.
                    $updateUltPrenez = DB::table('sgprenhezs')
                        ->where([
                                ['id_finca',$id_finca],
                                ['id_serie',$series->id],
                                ['fepre','=',$ultprenez],
                                ])
                        ->update(['pre_culminada'=>0]); 

                    $updateprenezHist = DB::table('sgprenhez_historicos')
                        ->where([
                                ['id_serie',$series->id],
                                ['id_finca',$id_finca],
                                ['fepre','=',$ultprenez],
                                ])
                        ->update([
                                  'pre_culminada' => 0, # No culminó la preñez  
                                 ]);        
                    /*
                    * Buscamos la última fecha de aborto 
                    */
                    $ultimaFechaAborto = DB::table('sgabors')
                        ->select(DB::raw('MAX(fecr) as ultaborto'))
                        ->where([
                                ['serie', '=', $series->serie],
                                ['id_finca','=',$id_finca],
                                ])
                        ->get();
                    /*
                    *->| Comprueba el ultimo aborto actualiza el campo fecua en la tabla sganims.  
                    */  
                    foreach ($ultimaFechaAborto as $key) {
                        $ultabor = $key->ultaborto;
                    }   

                    $ultimoaborto = DB::table('sganims')
                    ->where('id','=',$series->id)
                    ->where('id_finca','=', $id_finca)
                    ->update(['fecua'=>$ultabor,
                              'tipo'=>$nuevaTipologiaName,
                              'nabortoreport'=>$countaborto,
                              'id_tipologia'=>$idTipologiaNueva,
                              'tipoanterior'=>$tipoAnterior,
                                              #Actualizamos los parametros tipologicos.
                              'prenada'=>$prenhada,
                              'tienecria'=>$tienecria,
                              'criaviva'=>$criaViva,
                              'ordenho'=>$ordeNho,
                              'detectacelo'=>$detectaCelo,
                              'updated_at' =>$timesTamps   ]);
                

                    $procesosUpdate = DB::table('sgauto_operations')
                            ->where([
                                    ['id',$request->idoperation[$i]],
                                    ['finca_id',$id_finca],
                                    ])
                            ->update([
                                      'status'     => $status,
                                      'updated_at' => $timesTamps,
                                     ]);
                } # End For.
            }

        } # End else

        return back()->with('ejecutar','ok');
        
    }

    public function update_autooperation_aborto(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','operation.reproduccion.update');


        $user_id = auth()->id();

        # Meses de prenez
        $proceso = \App\Models\sgauto_operation::findOrFail($request->idop);

        $fechaRegistrada    = $proceso->fecha;
        $mespreRegistrado   = $proceso->mesespre;

        # Fecha Estimada de Prenez actual
        $festPreActual  =  Carbon::parse($fechaRegistrada)->subMonth($mespreRegistrado);

        # Al existir una modificacion en la fecha calculamos la fecha de prenez nuevamente.
        $mesesPre = Carbon::parse($festPreActual)->diffInMonths($request->fecha);

        try {
            $autoProcess = DB::table('sgauto_operations')
                ->where([
                        ['id',$request->idop],
                        ['finca_id',$id_finca],
                        ])
                ->update([
                          'fecha'       => $request->fecha,
                          'caso_tipo'   => $request->tipocaso,
                          'mesespre'    => $mesesPre,  
                          'causa'       => $request->causaaborto,
                          'obser'       => $request->obsermodal,
                          'status'      => '0',
                          'user_id'     => $user_id,
                          
                         ]);

            return back()->with('update', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }


    # Notificacion de muerte

    public function rg_operation_nmuerte(Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','operation.ganaderia');

        $finca = Finca::findOrFail($id_finca);

        $loteEstrategico  = \App\Models\sglote::where([
                                            ['id_finca',$id_finca],
                                            ['tipo','=','Estrategico'],
                                          ])->get();

        $motivoSalida = \App\Models\sgmotivoentradasalida::where('id',2); #Hard Code


        $slice_serie = explode(',',$request->serie);
        
        if ( is_null($request->serie) ) {
            
           $operationsProcess = DB::table('sgauto_operations')
                ->select('sgauto_operations.id','sgauto_operations.caso_tipo','sgauto_operations.fecha','sgauto_operations.id_serie','sgauto_operations.serie','sgauto_operations.codmadre','sgauto_operations.finca_id','sgauto_operations.status','sgauto_operations.created_at','users.name','users.sigla_user','sgauto_operations.chipt_id','sgauto_operations.trimestre','sgauto_operations.created_at','sgauto_operations.causa','sgauto_operations.obser', 'sgauto_operations.mesespre')
                ->join('users','users.id','=','sgauto_operations.user_id')
                ->where([
                        ['sgauto_operations.finca_id',$id_finca],
                        ])
                ->whereIn('sgauto_operations.caso_tipo',['NM'])
                ->orderBy('sgauto_operations.created_at','DESC')
                ->get();
        
        } else {
            $operationsProcess = DB::table('sgauto_operations')
            ->select('sgauto_operations.id','sgauto_operations.caso_tipo','sgauto_operations.fecha','sgauto_operations.peso','sgauto_operations.id_serie','sgauto_operations.serie','sgauto_operations.codmadre','sgauto_operations.finca_id','sgauto_operations.status','sgauto_operations.created_at','users.name','users.sigla_user','sgauto_operations.mesespre','sgauto_operations.created_at','sgauto_operations.trimestre','sgauto_operations.causa','sgauto_operations.obser','sgauto_operations.mesespre')
            ->join('users','users.id','=','sgauto_operations.user_id')
            ->where([
                    ['sgauto_operations.finca_id',$id_finca],
                    ])
            ->whereIn('sgauto_operations.serie',$slice_serie)
            ->whereIn('sgauto_operations.caso_tipo',['NM'])
            ->orderBy('sgauto_operations.created_at','DESC')
            ->get();
        }
            
        $fechaHoy = Carbon::now()->format('Y-m-d');

        $causa = \App\Models\sgcausamuerte::all();

                           
        return view('operation.vista_registro_salida_muerte_operation',get_defined_vars());
    }

    public function view_op_nmuerte_register (Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','operation.ganaderia');

        $finca = Finca::findOrFail($id_finca);

        $contador = count($finca->sgespecies);
   
    
        if ($contador>0) {
            #Si la hay entonces obtenemos los id
            foreach ($finca->sgespecies as $key ) {
                $especie_finca = $key->id;    
            }   

        } else {
           #Entonces lo pasamos a null. 
            $especie_finca = null;    
        }

        $motivoSalida = \App\Models\sgmotivoentradasalida::findOrFail(2); # Hardcode

        $causa = \App\Models\sgcausamuerte::all();


        $lote = \App\Models\sglote::where([
                                            ['id_finca',$id_finca],
                                            ['tipo','=','Estrategico'],
                                          ])->get();

        $slice_serie = explode(',',$request->serie);
        
        # $slice_chip  = explode(',',$request->chiptid);   

        $fechaHoy = Carbon::now()->format('Y-m-d');

    
        if(!is_null($request->serie)) {
        
            $query = DB::table('sganims')            
                ->select(DB::raw('DATEDIFF(CURDATE(),sganims.fnac) as edaddias'),
                        DB::raw('ROUND(sganims.ultgdp,3) as ultgdp'), 
                         'sganims.id', 'sganims.serie','sganims.chipt_id','sganims.fnac', 'sganims.codmadre','sganims.codpadre', 'sganims.fulpes','sganims.pesoactual','sganims.pesoi','sganims.sexo','sgtipologias.nomenclatura as tipo','sganims.nombrelote','sganims.edad','sganims.codpadre','sganims.pajuela')
                    ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                    ->join('sgrazas','sgrazas.idraza','=','sganims.idraza')
                    ->join('sgcondicioncorporals','sgcondicioncorporals.id_condicion','=','sganims.id_condicion')
                    ->where([
                            ['sganims.id_finca','=',$id_finca],
                            ['sganims.status','=',1], # Solo que muestre aimales activos 
                            ])
                    ->orderBy('sganims.serie','ASC');
                              
                     ($request->serie==null) ? "":$query->when($slice_serie, function ($qry) use ($slice_serie) {
                        $qry->whereIn('sganims.serie', $slice_serie)->orWhereIn('sganims.chipt_id',$slice_serie);
                    });
                                
            $series = $query->get();

        }else{
            
            $series = DB::table('sganims')            
                ->select(DB::raw('DATEDIFF(CURDATE(),sganims.fnac) as edaddias'),
                        DB::raw('ROUND(sganims.ultgdp,3) as ultgdp'), 
                         'sganims.id', 'sganims.serie','sganims.chipt_id','sganims.fnac', 'sganims.codmadre', 'sganims.fulpes','sganims.pesoactual','sganims.pesoi','sgrazas.nombreraza','sgcondicioncorporals.nombre_condicion','sganims.sexo','sgtipologias.nomenclatura as tipo','sganims.nombrelote','sganims.edad','sganims.codpadre','sganims.pajuela' )
                    ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                    ->join('sgrazas','sgrazas.idraza','=','sganims.idraza')
                    ->join('sgcondicioncorporals','sgcondicioncorporals.id_condicion','=','sganims.id_condicion')
                    ->where([
                        ['sganims.id_finca','=',$id_finca],
                        ['sganims.status','=',1], # Solo que muestre aimales activos 
                        ])
                    ->orderBy('sganims.serie','ASC')
                    ->get(); 
        }
        

        return view('operation.vista_registro_nmuerte',get_defined_vars());
    
    }

    public function save_operation_nmuerte_register(Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','operation.ganaderia.save');
    
        $casoTipo = 'NM'; # Indica que el tipo de operacion es de Notificacion de Muerte

        # Si la fecha de registro esta en blanco.
        if(is_null($request->freg)) {
            return back()->with('sin','fecha');
        }
        
        $user_id = auth()->id();

        try {

            # 1.- Obtenemos la cantidad de becerros a destetear. 
            $cont = count($request->id);

            for($i=0; $i < $cont; $i++){
                
                $serie = \App\Models\sganim::findOrFail($request->id[$i]);
                
                $newOperation = new \App\Models\sgauto_operation;

                    $newOperation->caso_tipo = $casoTipo;
                    $newOperation->fecha     = $request->freg;
                    $newOperation->id_serie  = $request->id[$i];
                    $newOperation->serie     = $serie->serie;
                    $newOperation->chipt_id  = $serie->chipt_id;
                    $newOperation->codmadre  = $serie->codmadre;
                    $newOperation->causa     = $request->motivo;
                    $newOperation->obser     = $request->obser;
                    $newOperation->finca_id  = $id_finca;
                    $newOperation->status    = '0';
                    $newOperation->user_id   = $user_id;

                $newOperation->save();

                #auth()->user()->notify(new OperationNotification($newOperation));
                event(new OperationMuerteEvent($newOperation)); 

            }

            return redirect()->route('operation_nmuerte',$id_finca);

            #return back()->with('update', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }


    public function ejecutar_autooperation_nmuerte(Request $request, $id_finca)
    {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
        # return $request;
        Gate::authorize('haveaccess','operation.ganaderia.ejecutar');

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
        
        $status = '1'; # ya que los mismo serán actualizados a procesados

        $cont = count($request->idoperation);

        if($request->status=="2"){

            if ($request->idoperation==null) {
                return back()->with('proccess','sr');
            }

            for($i=0; $i < $cont; $i++){    
                
                $updateProceso = \App\Models\sgauto_operation::findOrFail($request->idoperation[$i]);
                $updateProceso->status = '2';
                $updateProceso->save();
            }

        }else{

        
            for($i=0; $i < $cont; $i++){ 

                $proceso = \App\Models\sgauto_operation::findOrFail($request->idoperation[$i]);

                $series = \App\Models\sganim::findOrFail($proceso->id_serie);

                # Validacion extra | no se puede aprobar un registro en revision
                if ($request->status==1 && $proceso->status==2) {
                    return back()->with('registro','revision'); 
                }

                $motivoS = DB::table('sgmotivoentradasalidas')
                    ->where([
                            ['nombremotivo','=',$proceso->causa],
                            ])
                    ->get();
                  
                foreach ($motivoS as $value) {
                    $idSalida = $value->id;        
                }    
              
                # Aqui el proceso de Aborto    
                if ($proceso->caso_tipo=="NM") {

                    # Aqui va el proceso de Salida

                    # 1.- Validamos Si la serie esta en una monta activa su status => 0 
                    $idserie = $series->id;
                    $ultMonta = DB::table('sgmontas')
                        ->where([
                                ['id_serie',$series->id],
                                ])    
                         ->where('fecreg',function ($qry) use ($idserie){
                                    $qry->select(DB::raw('MAX(fecreg) as ultregmonta'))
                                         ->from('sgmontas')
                                         ->whereRaw('id_serie = '.$idserie);
                                })
                        ->get();
            
                    if ($ultMonta->count()>0) {
                        foreach ($ultMonta as $value) {
                            $fechaRegistro = $value->fecreg; 
                            $loteMonta_id  = $value->id_lotemonta; 
                        }

                        $updateSerie = DB::table('sgmontas')
                            ->where([
                                    ['id_serie',$series->id],
                                    ])    
                            ->whereDate('fecreg',$fechaRegistro)
                            ->update([
                                     'activo' => 0,
                                     'updated_at' =>$timesTamps
                                     ]);
                    }    

                    # Ahora verificamos si posee cria sin destetar.

                    # Buscamos Crias sin destetar
                    $criasSindestetar = DB::table('sganims')
                        ->where([
                            ['id_finca',$id_finca],
                            ['codmadre','=',$series->serie],
                            ['destatado',0],
                            ['status',1],
                            ])
                        ->get(); 

                    # criaSindestete = Cria sin destetar     
                    $criaSindestete = $criasSindestetar->count();
                    # Si existe la cria sin destetar pasara a SUTE.
                    if (($series->sexo==0) and ($criaSindestete>0)  ) {
                        
                        # Ubicamos los datos de la cria
                        
                        foreach ($criasSindestetar as $cria) {
                            $idcria     = $cria->id;
                            $criaSerie  = $cria->serie;
                        }
                        
                        #Actualizamos los datos de la cria
                        
                        $updateserieCria = DB::table('sganims')
                            ->where([
                                    ['id',$idcria],
                                    ['id_finca', $id_finca],
                                    ])
                            ->update(['serie'       =>$criaSerie."-"."[S]",
                                      'updated_at'  => $timesTamps
                                      ]);
                    }

                    $serieHistoriaSal = new \App\Models\sghsal;

                        $serieHistoriaSal->id_serie     = $proceso->id_serie;
                        $serieHistoriaSal->serie        = $series->serie;
                        $serieHistoriaSal->motivo       = $proceso->causa;
                        $serieHistoriaSal->fechs        = $proceso->fecha;
                        $serieHistoriaSal->procede      = $finca->nombre;
                        $serieHistoriaSal->destino      = $finca->nombre;
                       # $serieHistoriaSal->peso         = $request->pesoprom;
                        $serieHistoriaSal->feche        = $series->fecr;
                        $serieHistoriaSal->e_s          = 0;
                        $serieHistoriaSal->id_motsal    = $idSalida;
                        $serieHistoriaSal->obser        = $proceso->obser;
                        $serieHistoriaSal->id_finca     = $finca->id_finca;

                    $serieHistoriaSal-> save();

                    # Ahora si se esta sacando la cria se actualiza la tipologia y estatus de la cria y la madre.

                    #Aqui se debe comprobar la edad de la serie.
                    $edadSerie = Carbon::parse($series->fnac)->diffInDays(Carbon::now());

                    #Si cumple la edad y que el motivo sea por muerte 
                    #hardcode
                    if (($series->destatado==0) and ($idSalida==2) ) {
                        #Buscamos a la madre de la serie
                        $madreSerie = DB::table('sganims')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['serie','=',$series->codmadre],
                                        ])
                                ->get();

                        #Comprobamos si existe la madre
                        if ($madreSerie->count()>0) {
                            #obtenemos el id de la madre y su tipologia
                            foreach ($madreSerie as $key) {
                                $idSerieMadre = $key->id;
                                $idTipoActualMadre = $key->id_tipologia;
                                $tipoActualMadre =$key->tipo; 
                                $edad       = $key->edad;
                                $destetado  = $key->destatado;
                                $nro_monta  = $key->nro_monta;
                                $prenada    = $key->prenada;
                                $parida     = $key->parida;
                                $tienecria  = $key->tienecria;
                                $criaviva   = $key->criaviva;
                                $ordenho    = $key->ordenho;
                                $detectacelo = $key->detectacelo;
                                $sexo        = $key->sexo;
                            }


                            # Serie Vacia con Cria
                            if( ($edad>0) && ($destetado==1) && ($nro_monta>=0) && ($prenada==0) && ($parida==1) && ($tienecria==1) && ($criaviva==1) && ($ordenho==0) && ($detectacelo==0) && ($sexo==0) ){ 
                                
                                #hardode
                                #pasamos los parametros tipologicos  
                                $prenada = 0; #0=Falso; 1 = Verdadero.
                                $parida = 1; #0=Falso; 1 = Verdadero.
                                $tienecria = 1; #0=Falso; 1 = Verdadero.
                                $criaviva = 0; #0=Falso; 1 = Verdadero.
                                $ordenho=0; #0=Falso; 1 = Verdadero.
                                $detectacelo= 0; #0=Falso; 1 = Verdadero.
                                
                            }    

                            # Serie PÑ con Cria
                            if( ($edad>0) && ($destetado==1) && ($nro_monta>=0) && ($prenada==1) && ($parida==1) && ($tienecria==1) && ($criaviva==1) && ($ordenho==0) && ($detectacelo==0) && ($sexo==0) ){ 
                                    $prenada    = 1;
                                    $parida     = 1;
                                    $tienecria  = 0;
                                    $criaviva   = 0;
                                    $ordenho=0; #0=Falso; 1 = Verdadero.
                                    $detectacelo= 0; #0=Falso; 1 = Verdadero.
                                
                            }

                            $tipoMadreNueva = DB::table('sgtipologias')
                                    ->where([
                                            ['id_especie',$especie_finca],
                                            ['prenada','=',$prenada],
                                            ['parida','=',$parida],
                                            ['tienecria','=',$tienecria],
                                            ['criaviva','=',$criaviva],
                                            ['ordenho','=',$ordenho],
                                            ['detectacelo','=',$detectacelo],
                                            ])
                                    ->get();

                            foreach ($tipoMadreNueva as $key) {
                                $idtipoMadreNueva = $key->id_tipologia;
                                $nombreTipoMadreNueva = $key->nombre_tipologia;
                                $nomenclaturaTipoMadreNueva = $key->nomenclatura;
                            }

                            // return $nombreTipoMadreNueva; 
                            # Luego acualizamos la tipologia de la seie madre.
                            $updateserieMadre = DB::table('sganims')
                                    ->where('id','=',$idSerieMadre)
                                    ->where('id_finca','=', $finca->id_finca)
                                    ->update(['id_tipologia'=>$idtipoMadreNueva,
                                              'tipo'        =>$nombreTipoMadreNueva,
                                              'tipoanterior'=>$tipoActualMadre,
                                              'updated_at'  => $timesTamps
                                            ]);                            
                        }        

                        # Luego acualizamos el status a inactivo en serie origen
                        $updateserie = DB::table('sganims')
                            ->where([
                                    ['id',$proceso->id_serie],
                                    ['id_finca', $finca->id_finca],
                                    ])
                            ->update(['status'  =>0,
                                      'motivo'  =>$proceso->causa,
                                      'fecs'    =>$proceso->fecha,
                                      'updated_at' => $timesTamps
                                      ]);
                    } 

                    # Luego acualizamos el status a inactivo en serie origen
                    $updateserie = DB::table('sganims')
                        ->where('id',$proceso->id_serie)
                        ->where('id_finca', $finca->id_finca)
                        ->update(['status'  =>0,
                                  'motivo'  =>$proceso->causa,
                                  'fecs'    =>$proceso->fecha,
                                  'updated_at' => $timesTamps
                                  ]);


                    # Luego Actualizamos el estaus del registro en la tabla de operaciones
                    $procesosUpdate = DB::table('sgauto_operations')
                            ->where([
                                    ['id',$request->idoperation[$i]],
                                    ['finca_id',$id_finca],
                                    ])
                            ->update([
                                      'status'     => $status,
                                      'updated_at' => $timesTamps,
                                     ]);
                } # End if

            } # End For.

        } # End else

        return back()->with('ejecutar','ok');
        
    }

    public function update_autooperation_nmuerte(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','operation.ganaderia.update');


        $user_id = auth()->id();

        # Meses de prenez
        $proceso = \App\Models\sgauto_operation::findOrFail($request->idop);

        $fechaRegistrada    = $proceso->fecha;
      
        try {
            $autoProcess = DB::table('sgauto_operations')
                ->where([
                        ['id',$request->idop],
                        ['finca_id',$id_finca],
                        ])
                ->update([
                          'fecha'       => $request->fecha,
                          'causa'       => $request->causamodal,
                          'obser'       => $request->obsermodal,
                          'status'      => '0',
                          'user_id'     => $user_id,                          
                         ]);

            return back()->with('update', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }

    # /End. notificacion de muertes.

    # Registro de Parto
    public function rg_operation_parto(Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','operation.reproduccion');

        $finca = Finca::findOrFail($id_finca);

        $contador = count($finca->sgespecies);
        
        if ($contador>0) {
           
            #Si la hay entonces obtenemos los id
            foreach ($finca->sgespecies as $key ) {
                $especie_finca = $key->id;    
            }   

        } else {
           #Entonces lo pasamos a null. 
            $especie_finca = null;    
        }

        $loteEstrategico  = \App\Models\sglote::where([
                                            ['id_finca',$id_finca],
                                            ['tipo','=','Estrategico'],
                                          ])->get();

        $condicionCorp = DB::table('sgcondicioncorporals')->get();
        $colorPelaje = DB::table('colorescampos')->get();

        $causa = \App\Models\sgcausamuerte::all();
        
        $lote = \App\Models\sglote::where([
                                          ['id_finca',$id_finca],
                                          ['tipo','=','Estrategico'],
                                          ])->get();

        $raza = DB::table('sgrazas')
                    ->where ([
                             ['id_especie',$especie_finca],
                             ])
                    ->get();                  
        

        $slice_serie = explode(',',$request->serie);
        
        
        if ( is_null($request->serie) ) {
            
           $operationsProcess = DB::table('sgauto_operations')
                  ->select('sgauto_operations.status','sgauto_operations.id','sgauto_operations.codmadre','sgauto_operations.id_serie','sgauto_operations.serie','sgauto_operations.chipt_id','sgauto_operations.caso_tipo','sgauto_operations.fecha','sgauto_operations.cria1','sgauto_operations.cria_chipt1','sgauto_operations.color_pelaje1','sgauto_operations.condi_corp1','sgauto_operations.sexo1','sgauto_operations.peso_nac1','sgauto_operations.lote','sgauto_operations.obser','sgauto_operations.cria2','sgauto_operations.cria_chipt2','sgauto_operations.color_pelaje2','sgauto_operations.condi_corp2','sgauto_operations.sexo2','sgauto_operations.peso_nac2','sgauto_operations.obser2','sgauto_operations.causa','sgauto_operations.obser_muerte', 'users.sigla_user','sgauto_operations.created_at','users.name','sgauto_operations.parto_morocho','sgauto_operations.condi_naci', 'sgauto_operations.raza_crias','sgauto_operations.condi_naci2','sganims.tipo')
                    ->join('users','users.id','=','sgauto_operations.user_id')
                    ->join('sganims','sganims.id','=','sgauto_operations.id_serie')
                    ->where([
                            ['sgauto_operations.finca_id',$id_finca],
                            ])
                    ->whereIn('sgauto_operations.caso_tipo',['RP'])
                    ->orderBy('sgauto_operations.created_at','DESC')
                    ->get();
        
        } else {
            $operationsProcess = DB::table('sgauto_operations')
                 ->select('sgauto_operations.status','sgauto_operations.id','sgauto_operations.codmadre','sgauto_operations.id_serie','sgauto_operations.serie','sgauto_operations.chipt_id','sgauto_operations.color_pelaje1','sgauto_operations.condi_corp1','sgauto_operations.condi_corp2','sgauto_operations.caso_tipo','sgauto_operations.fecha','sgauto_operations.cria1','sgauto_operations.cria_chipt1','sgauto_operations.sexo1','sgauto_operations.peso_nac1','sgauto_operations.lote','sgauto_operations.obser','sgauto_operations.cria2','sgauto_operations.cria_chipt2','sgauto_operations.color_pelaje2','sgauto_operations.sexo2','sgauto_operations.peso_nac2','sgauto_operations.obser2','sgauto_operations.causa','sgauto_operations.obser_muerte', 'users.sigla_user','sgauto_operations.created_at','users.name','sgauto_operations.parto_morocho','sgauto_operations.condi_naci', 'sgauto_operations.raza_crias','sgauto_operations.condi_naci2','sganims.tipo')
                ->join('users','users.id','=','sgauto_operations.user_id')
                ->join('sganims','sganims.id','=','sgauto_operations.id_serie')
                ->where([
                        ['sgauto_operations.finca_id',$id_finca],
                        ])
                ->whereIn('sgauto_operations.serie',$slice_serie)
                ->whereIn('sgauto_operations.caso_tipo',['RP'])
                ->orderBy('sgauto_operations.created_at','DESC')
                ->get();
        }
            
        $fechaHoy = Carbon::now()->format('Y-m-d');

                       
        return view('operation.vista_registro_parto_operation',get_defined_vars());
    }

    public function view_op_parto_register (Request $request, $id_finca)
    {


        Gate::authorize('haveaccess','operation.reproduccion');

        $finca = Finca::findOrFail($id_finca);

        $contador = count($finca->sgespecies);
   
        $serieNro = $request->serie;

        $fechaHoy = Carbon::now()->format('Y-m-d');


        if ($contador>0) {
            #Si la hay entonces obtenemos los id
            foreach ($finca->sgespecies as $key ) {
                $especie_finca = $key->id;    
            }   

        } else {
           #Entonces lo pasamos a null. 
            $especie_finca = null;    
        }

        $tipoVientres = DB::table('sgtipologias')
                ->where([
                        ['id_especie',$especie_finca],
                        ['destetado',1],
                        ])
                ->get();

        $pMinH  = $tipoVientres->where('sexo',0)->min('peso');       
        $pPromH = $tipoVientres->where('sexo',0)->avg('peso');        
        $pMaxH  = $tipoVientres->where('sexo',0)->max('peso');        

        $condicionCorp = DB::table('sgcondicioncorporals')->get();
        $colorPelaje = DB::table('colorescampos')->get();

        $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca',$id_finca)->get();

        foreach ($pR as $item) {
            $dapi = $item->dapi;
            $dapf = $item->dapf;
        } 
        
        # HARDCODE
        # Colocamos la variables $pre_culminada con valor -1 para fijar un valor diferente a los estatus manejado

  


        if(!is_null($request->serie) ){
            $query = DB::table('sgprenhezs')
               ->join('sganims','sganims.id','=','sgprenhezs.id_serie')
               # ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
               # ->join('sgrazas','sgrazas.idraza','=','sganims.idraza')
               # ->join('sgcondicioncorporals','sgcondicioncorporals.id_condicion','=','sganims.id_condicion')
                ->where([
                        ['sgprenhezs.id_finca',$id_finca],
                        ['sganims.destatado','=',1],
                        ['sganims.status','=',1],
                       # ['sganims.pesoactual','>',$pPromH],
                       # ['sganims.sexo',0],
                         ['sgprenhezs.pre_culminada', null],
                        ])
                ->orderBy('sgprenhezs.serie','ASC');
         
                ($request->serie==null) ? "":$query->when($serieNro, function ($qry) use ($serieNro) {
                    $qry->where('sgprenhezs.serie', $serieNro)->orWhere('sganims.chipt_id',$serieNro);
                });

            $vientres = $query->get(); 

            # Aca Validamos si el vientre ubicado posee una preñez activa

            foreach ($vientres as $vientre) {
                $serieId = $vientre->id;
                $serie   = $vientre->serie;
                $pre_culminada = $vientre->pre_culminada;
            }

        } else {
            $query = DB::table('sgprenhezs')
                ->join('sganims','sganims.id','=','sgprenhezs.id_serie')
                #->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                #->join('sgrazas','sgrazas.idraza','=','sganims.idraza')
                #->join('sgcondicioncorporals','sgcondicioncorporals.id_condicion','=','sganims.id_condicion')
                ->where([
                        ['sgprenhezs.id_finca',$id_finca],
                        ['sganims.destatado','=',1],
                        ['sganims.status','=',1],
                       # ['sganims.pesoactual','>',$pPromH],
                       # ['sganims.sexo',0],
                       # ['sganims.prenada',1],
                         ['sgprenhezs.pre_culminada', null],
                        ])
                ->limit(1)
                ->orderBy('sgprenhezs.serie','ASC');
         
            $vientres = $query->get(); 
            
            foreach ($vientres as $vientre) {
            #    $serieId = $vientre->id;
            #    $serie   = $vientre->serie;
                $pre_culminada = $vientre->pre_culminada;
            }

        }
        
        $causa = \App\Models\sgcausamuerte::all();

        $trimestreG = DB::table('sgtrimestregestacions')
                ->where([
                        ['especie_id',$especie_finca],
                        ])
                ->get();

        $lote = \App\Models\sglote::where([
                                            ['id_finca',$id_finca],
                                            ['tipo','=','Estrategico'],
                                          ])->get();

       
        $raza = DB::table('sgrazas')
            ->where ([
                     ['id_especie',$especie_finca],
                     ])
            ->get();                  
        
        # HARDCODE, Si es una finca de producción de Leche Emitirá el Mensaje    
        $esProduccionLeche = $finca->proposito->contains('id',4);
        $prenezActiva = (is_null($pre_culminada)) ? true : false ;

        $loteParametrosProd= DB::table('sglote_prod_parametro')
            ->join('sglotes','sglotes.id_lote','=','sglote_prod_parametro.lote_id')
            ->where([
                    ['finca_id',$id_finca],
                    ])
            ->orderBy('indicador','DESC')    
            ->first();
        
        $loteProdMax = (!is_null($loteParametrosProd)) ? $loteParametrosProd->nombre_lote : null ;

       
        

        return view('operation.vista_registro_parto',get_defined_vars());
    
    }

    public function save_operation_parto_register(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','operation.reproduccion.save');
   
    
        $finca = \App\Models\sgfinca::findOrFail($id_finca);
         
        $cont = count($finca->sgespecies);
        
        $paraReprod = DB::table('sgparametros_reproduccion_animals')
            ->where([
                     ['id_finca',$id_finca],   
                    ])
            ->get();


        foreach ($paraReprod as $item) {
            $tiempoLimit = $item->tiempolimite;        
        }    

        if ($cont>0) {
            #Si la hay entonces obtenemos los id
            foreach ($finca->sgespecies as $key ) {
                $especie_finca = $key->id;    
            }

        } else {
            #Entonces lo pasamos a null. 
            $especie_finca = null;    
        }

        # Buscamos los valores de los trimestres segun la especie
        $trimestreG = DB::table('sgtrimestregestacions')
            ->where([
                    ['especie_id',$especie_finca],
                    ])
            ->get();

        if($trimestreG->count()>0){
            #Si existe el parametro de reproduccion
            foreach($trimestreG as $value){
                $t1 = $value->t1;
                $t1_name = $value->t1_name;
                $t2 = $value->t2;
                $t2_name = $value->t2_name;
                $t3 = $value->t3; 
                $t3_name = $value->t3_name;
            }
         } else {
             return back()->with('msj_t','tG');
         }

        $serie = \App\Models\sganim::findOrFail($request->idserie);

        $retVal = ($request->partomorocho=="on") ? "1" : "0" ;

        #return $request; 
        # Colocamos las validaciones de Rigor.
        # Validaciones Parto Unico Vivo
        if ($retVal=="0" && $request->condinac=="1") {
            
            # 0.- Campo Fecha
            if (is_null($request->fecreg) || empty($request->fecreg) ) {
                return back()->with('sin','fecha');
            }
            
            # Campo Nro Cria 1 Vacio
            if (is_null($request->cria1) || empty($request->cria1) ) {
                return back()->with('sin','nroserie');
            }
             
            # Campo sexo Cria 1 no selecionado
            if (is_null($request->sexo1)) {
                return back()->with('sin','sexo');
            }

            # Campo condicion corporal cria 1 no seleccionado
            if (is_null($request->condicorp1) || empty($request->condicorp1) ) {
                return back()->with('sin','condicorp1');
            }

            # Campo condicion corporal cria 1 no seleccionado
            if (is_null($request->color_pelaje1) || empty($request->color_pelaje1) ) {
                return back()->with('sin','pelaje');
            }

            # Campo condicion corporal cria 1 no seleccionado
            if (is_null($request->peso_nac1) || empty($request->peso_nac1) ) {
                return back()->with('sin','pesonac');
            }

            # Campo condicion corporal cria 1 no seleccionado
            if (is_null($request->raza_crias) || empty($request->raza_crias) ) {
                return back()->with('sin','raza');
            }

            # Campo condicion corporal cria 1 no seleccionado
            if (is_null($request->lote) || empty($request->lote) ) {
                return back()->with('sin','lote');
            }
        }

        if ($retVal=="0" && $request->condinac=="0") {
            
            # 0.- Campo Fecha
            if (is_null($request->fecreg) || empty($request->fecreg) ) {
                return back()->with('sin','fecha');
            }

            # Campo raza de crias
            if (is_null($request->raza_crias) || empty($request->raza_crias) ) {
                return back()->with('sin','raza');
            }      

            # Sin Causa de Muerte
            if (is_null($request->causa) || empty($request->causa) ) {
                return back()->with('sin','causa');
            }

            # Sin Causa de Muerte
            if (is_null($request->obser_muerte) || empty($request->obser_muerte) ) {
                return back()->with('sin','obser');
            }                 
        }
        
        # Parto Morocho

        if ($retVal=="1") {

            # Vivo | Vivo
            if ($request->condinac=="1" && $request->condinac2=="1") {

                # 0.- Campo Fecha
                if (is_null($request->fecreg) || empty($request->fecreg) ) {
                    return back()->with('sin','fecha');
                }
            
                # Campo Nro Cria 1 Vacio
                if (is_null($request->cria1) || empty($request->cria1) ) {
                    return back()->with('sin','nroserie');
                }
            
                # Campo sexo Cria 1 no selecionado
                if (is_null($request->sexo1)) {
                    return back()->with('sin','sexo');
                }

                # Campo condicion corporal cria 1 no seleccionado
                if (is_null($request->condicorp1) || empty($request->condicorp1) ) {
                    return back()->with('sin','condicorp1');
                }

                # Campo condicion corporal cria 1 no seleccionado
                if (is_null($request->color_pelaje1) || empty($request->color_pelaje1) ) {
                    return back()->with('sin','pelaje');
                }

                # Campo condicion corporal cria 1 no seleccionado
                if (is_null($request->peso_nac1) || empty($request->peso_nac1) ) {
                    return back()->with('sin','pesonac');
                }

                # Campo condicion corporal cria 1 no seleccionado
                if (is_null($request->raza_crias) || empty($request->raza_crias) ) {
                    return back()->with('sin','raza');
                }

                # Campo condicion corporal cria 1 no seleccionado
                if (is_null($request->lote) || empty($request->lote) ) {
                    return back()->with('sin','lote');
                }

                # Cria 2           
                if (is_null($request->cria2) || empty($request->cria2) ) {
                    return back()->with('sin','nroserie');
                }
            
                # Campo sexo Cria 1 no selecionado
                if (is_null($request->sexo2)) {
                    return back()->with('sin','sexo');
                }

                # Campo condicion corporal cria 1 no seleccionado
                if (is_null($request->condicorp2) || empty($request->condicorp2) ) {
                    return back()->with('sin','condicorp2');
                }

                # Campo condicion corporal cria 1 no seleccionado
                if (is_null($request->color_pelaje2) || empty($request->color_pelaje2) ) {
                    return back()->with('sin','pelaje');
                }

                # Campo condicion corporal cria 1 no seleccionado
                if (is_null($request->peso_nac2) || empty($request->peso_nac2) ) {
                    return back()->with('sin','pesonac');
                }
            }

            # Vivo | Muerto
            if ($request->condinac=="1" && $request->condinac2=="0") { 

                 # 0.- Campo Fecha
                if (is_null($request->fecreg) || empty($request->fecreg) ) {
                    return back()->with('sin','fecha');
                }
            
                # Campo Nro Cria 1 Vacio
                if (is_null($request->cria1) || empty($request->cria1) ) {
                    return back()->with('sin','nroserie');
                }
            
                # Campo sexo Cria 1 no selecionado
                if (is_null($request->sexo1)) {
                    return back()->with('sin','sexo');
                }

                # Campo condicion corporal cria 1 no seleccionado
                if (is_null($request->condicorp1) || empty($request->condicorp1) ) {
                    return back()->with('sin','condicorp1');
                }

                # Campo condicion corporal cria 1 no seleccionado
                if (is_null($request->color_pelaje1) || empty($request->color_pelaje1) ) {
                    return back()->with('sin','pelaje');
                }

                # Campo condicion corporal cria 1 no seleccionado
                if (is_null($request->peso_nac1) || empty($request->peso_nac1) ) {
                    return back()->with('sin','pesonac');
                }

                # Campo condicion corporal cria 1 no seleccionado
                if (is_null($request->raza_crias) || empty($request->raza_crias) ) {
                    return back()->with('sin','raza');
                }

                # Campo condicion corporal cria 1 no seleccionado
                if (is_null($request->lote) || empty($request->lote) ) {
                    return back()->with('sin','lote');
                }

                # Cria 2           
               
                # Campo raza de crias
                if (is_null($request->raza_crias) || empty($request->raza_crias) ) {
                    return back()->with('sin','raza');
                }      

                # Sin Causa de Muerte
                if (is_null($request->causa) || empty($request->causa) ) {
                    return back()->with('sin','causa');
                }

                # Sin Causa de Muerte
                if (is_null($request->obser_muerte) || empty($request->obser_muerte) ) {
                    return back()->with('sin','obser');
                }                 
            }

            # Muerto | Vivo    
            if ($request->condinac=="0" && $request->condinac2=="1") { 

                 # Campo raza de crias
                if (is_null($request->raza_crias) || empty($request->raza_crias) ) {
                    return back()->with('sin','raza');
                }      

                # Sin Causa de Muerte
                if (is_null($request->causa) || empty($request->causa) ) {
                    return back()->with('sin','causa');
                }

                # Sin Causa de Muerte
                if (is_null($request->obser_muerte) || empty($request->obser_muerte) ) {
                    return back()->with('sin','obser');
                }                 
   
                # Cria 2 viva      
                if (is_null($request->cria2) || empty($request->cria2) ) {
                    return back()->with('sin','nroserie');
                }
            
                # Campo sexo Cria 1 no selecionado
                if (is_null($request->sexo2)) {
                    return back()->with('sin','sexo');
                }

                # Campo condicion corporal cria 1 no seleccionado
                if (is_null($request->condicorp2) || empty($request->condicorp2) ) {
                    return back()->with('sin','condicorp2');
                }

                # Campo condicion corporal cria 1 no seleccionado
                if (is_null($request->color_pelaje2) || empty($request->color_pelaje2) ) {
                    return back()->with('sin','pelaje');
                }

                # Campo condicion corporal cria 1 no seleccionado
                if (is_null($request->peso_nac2) || empty($request->peso_nac2) ) {
                    return back()->with('sin','pesonac');
                }
            }

            # Muerto | Muerto        
            if ($request->condinac=="0" && $request->condinac2=="0") {

                # Campo raza de crias
                if (is_null($request->raza_crias) || empty($request->raza_crias) ) {
                    return back()->with('sin','raza');
                }      

                # Sin Causa de Muerte
                if (is_null($request->causa) || empty($request->causa) ) {
                    return back()->with('sin','causa');
                }

                # Sin Causa de Muerte
                if (is_null($request->obser_muerte) || empty($request->obser_muerte) ) {
                    return back()->with('sin','obser');
                }                 
            }


        }

        # Antes de acceder a cualquier registro se valida la información respecitva
        #1.- Validamos que en parto no exista el mismo serial
        if (!is_null($request->cria1)) {
            $buscaSerieParto = DB::table('sgpartos')
                ->where([
                        ['id_finca',$id_finca],
                        ['becer', $request->cria1],
                        ])
                ->get(); 
            
            if ($buscaSerieParto->count()>0) {
                # Si existe el numero de serie, entonces enviamos la alerta
                return back()->with('msj_duplicado','duplicado');             
            } 
            
            # 2.- Validamos que no exista en la tabla de ganado
            $buscaSerie = DB::table('sganims')
                ->where([
                        ['id_finca',$id_finca],
                        ['serie', $request->cria1],
                        ])
                ->get(); 

            if ($buscaSerie->count()>0) {
                # Si existe el numero de serie, entonces enviamos la alerta
                return back()->with('msj_duplicado','duplicado');             
            }    

        }
        
        # Calculamos el tiempo de preñez que lleva la serie
        $tp = Carbon::parse($request->festipre)->diffInDays($request->fecreg);    
            
        #verificamos que el tiempo de gestación.
        # Buscamos si la serie posee una Preñez activa
        $prenez_found = DB::table('sgprenhezs')
            ->where([
                    ['serie', '=', $serie->serie],
                    ['id_finca','=',$id_finca],
                    ])
            ->get();

            #Existe la preñez
            foreach($prenez_found as $item){
              
                $toropaj            = $item->toropaj;
                $resp               = $item->nomi;
                $torotemp           = $item->torotemp;
                $idciclo            = $item->id_ciclo;
                $pre_culminada      = $item->pre_culminada;
                $estemporada        = $item->estemporada; 
                $tempid             = $item->tempid; 
                $data               = $item->data; 
            }
        
        # 1. Caso a validar: Prenez activa con pasado el tiempo de parto 
        #Si el tiempo de gestación es mayor a 330 y esa preñez esta activa envia un mensaje    
        # Manejar Casos Extemporaneo
        /*
        if( ($tp>$tiempoLimit) and (is_null($pre_culminada) ) ){
            return back()->with('msj_pre','pre_act');
        }        
        */

        # 2. Caso a Validar:
        if ($tp<=$t2) {
            # Se comprueba que no esté en el 3er Trimestre.
            return back()->with('info', 'int');
        }
   
        $casoTipo = 'RP'; # Indica que el tipo de operacion es de Registro de Parto
 
        $user_id = auth()->id();

       
        try {

                $newOperation = new \App\Models\sgauto_operation;

                    $newOperation->caso_tipo = $casoTipo;
                    $newOperation->fecha     = $request->fecreg;
                    $newOperation->id_serie  = $request->idserie;
                    $newOperation->serie     = $serie->serie;
                    $newOperation->chipt_id  = $serie->chipt_id;
                    $newOperation->codmadre  = $serie->codmadre;                    
                    
                    # Datos de Parto
                    $newOperation->parto_morocho  = $retVal;
                   
                    
                    # Datos de la Cria 1
                    $newOperation->condi_naci     = $request->condinac;
                    $newOperation->cria1           = $request->cria1;
                    $newOperation->cria_chipt1     = $request->cria_chipt1;
                    $newOperation->peso_nac1       = $request->peso_nac1;
                    $newOperation->sexo1           = $request->sexo1;
                    $newOperation->color_pelaje1   = $request->color_pelaje1;
                    $newOperation->condi_corp1     = $request->condicorp1;
                    $newOperation->obser           = $request->obser;

                    # Datos de la Cria 2
                    $newOperation->condi_naci2    = $request->condinac2;
                    $newOperation->cria2           = $request->cria2;
                    $newOperation->cria_chipt2     = $request->cria_chipt2;

                    $newOperation->peso_nac2       = $request->peso_nac2;
                    $newOperation->sexo2           = $request->sexo2;
                    $newOperation->color_pelaje2   = $request->color_pelaje2;
                    $newOperation->condi_corp2     = $request->condicorp2;
                    $newOperation->obser2          = $request->obser2;

                    # Datos de Muerte
                    $newOperation->obser_muerte    = $request->obser_muerte;
                    $newOperation->causa           = $request->causa;             
                   
                    # Datos Comunes
                    $newOperation->lote            = $request->lote;
                    $newOperation->raza_crias      = $request->raza_crias;
                    $newOperation->torotemp        = $request->torotemp;
                    $newOperation->toropaj         = $request->toropaj;
                    $newOperation->data            = $request->data;

                    $newOperation->id_ciclo        = $idciclo;

                    $newOperation->fecap           = $request->faproparto;
                    $newOperation->fepre           = $request->festipre;
                    $newOperation->fecser          = $request->fecus;
                    $newOperation->estemporada     = $estemporada;
                    $newOperation->tempid          = $tempid;
                    $newOperation->data            = $data;
                    # End.

                    #Asignacion Lote Prod
                    $newOperation->asignacionloteprod = $request->asignacionloteprod;

                    $newOperation->finca_id  = $id_finca;
                    $newOperation->status    = '0';
                    $newOperation->user_id   = $user_id;

                $newOperation->save();

                event(new OperationPartoEvent($newOperation)); 

            return redirect()->route('operation_parto',$id_finca);

            #return back()->with('update', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }

    public function ejecutar_autooperation_parto(Request $request, $id_finca)
    {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
        Gate::authorize('haveaccess','operation.reproduccion.ejecutar');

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
        
        $status = '1'; # ya que los mismo serán actualizados a procesados

        # Aquí obtenemos el parametro tiempo de destete
        $pG = \App\Models\sgparametros_ganaderia::where('id_finca', '=', $finca->id_finca)->get();
            
        foreach ($pG as $key) {
            $tdestete = $key->diasaldestete;
        }

        $pP = \App\Models\sgparametros_reproduccion_leche::where('id_finca', '=', $finca->id_finca)->get();
        
        if ($pP->count()>0){
            foreach ($pP as $key) {
                //$tsecado = Tiempo de secado (días)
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

        #tiempo de Gestación segun el parametro
        $pTiempo_Gestacion = (int) $tgesta;

        $masMenos = 15;

       
        if($request->status=="2"){

            if ($request->idoperation==null) {
                return back()->with('proccess','sr');
            }

            $cont = count($request->idoperation);
          
            for($i=0; $i < $cont; $i++){    
                
                $updateProceso = \App\Models\sgauto_operation::findOrFail($request->idoperation[$i]);
                $updateProceso->status = '2';
                $updateProceso->save();
            }

        }else{

            $cont = count($request->idoperation);

            for($i=0; $i < $cont; $i++){ 

                $proceso = \App\Models\sgauto_operation::findOrFail($request->idoperation[$i]);

                # Validacion extra | no se puede aprobar un registro en revision
                if ($request->status==1 && $proceso->status==2) {
                    return back()->with('registro','revision'); 
                }
                
                $serie = \App\Models\sganim::findOrFail($proceso->id_serie);
                
                $raza = \App\Models\sgraza::findOrFail($serie->idraza);

                # Con los datos de la serie obtenemos los datos de su ultima prenez.
                # 1.- Aqui ubicamos toda la información de preñez.

                # Calculamos el tiempo de preñez que lleva la serie
                $tp = Carbon::parse($proceso->fepre)->diffInDays($proceso->fecha);

                ## Obtenemos el Evento
                $ieeCalculo = DB::table('sganims')
                    ->select( DB::raw('MAX(sgprenhezs.fepre) as fepre, MAX(sgpartos.fecpar) as fecpar, MAX(sgpartosncs.fecregistro) as fecregistro, MAX(sgabors.fecr) as fecr, MAX(sgservs.fecha) as fecha, MAX(sgcelos.fechr) as fechr' ) )
                    ->leftjoin('sgprenhezs','sganims.id','=','sgprenhezs.id_serie')
                    ->leftjoin('sgpartosncs','sganims.id','=','sgpartosncs.id_serie')
                    ->leftjoin('sgpartos','sganims.id','=','sgpartos.id_serie')
                    ->leftjoin('sgabors','sganims.id','=','sgabors.id_serie')
                    ->leftjoin('sgservs','sganims.id','=','sgservs.id_serie')
                    ->leftjoin('sgcelos','sganims.id','=','sgcelos.id_serie')
                    ->where([
                            ['sganims.id_finca',$id_finca],
                            ['sganims.id',$serie->id],
                            ])
                    ->get(); 

                $fechaUltimoIee = $ieeCalculo->max('fepre','fecpar','fecregistro','fecr','fecha', 'fechr');

                $ieeDifDias = Carbon::parse($fechaUltimoIee)->diffInDays($proceso->fecha);    
                
                $festipre = Carbon::parse($proceso->fecha)->subDays($pTiempo_Gestacion)->format('Y-m-d');
                
                $mP = Carbon::parse($festipre)->diffInMonths($proceso->fecha); # Meses de Prenez actualizado al parto
                $dP = Carbon::parse($festipre)->diffInDays($proceso->fecha); # Dias de prenez actualizado al parto

                # Calculamos el parametro IDA
                $ida  = Carbon::parse($serie->fecup)->diffInDays($festipre);
                $ierp = Carbon::parse($serie->fecup)->diffInDays($proceso->fecha);

                $retValmp = $mP;

                $fap = Carbon::parse($festipre)->addDays($pTiempo_Gestacion)->format('Y-m-d'); # Fecha aproximada de parto

                $fasecado = Carbon::parse($festipre)->addDays($tsecado)->format('Y-m-d');

                #Condicion de la madre.
                $condicion = \App\Models\sgcondicioncorporal::findOrFail($serie->id_condicion);
                
                # Marca.

                $marca = ($proceso->condi_naci) ? "Vi" : "Mu" ;
                # Aqui obtenemos en que Temporada esta la serie.
                
                $caso = "PARTO"; //hardcod

                #$tiempoRealPrenez = Carbon::parse($fparto)->subDays($tGesta); 
                #return $tiempoRealPrenez;

                #Iniciamos las variables
                $estemporada = 0;
                #Seleccionamos por defecto la monta natural
                $tipomontas  = \App\Models\sgtipomonta::findOrFail(2);  
                $metodoMonta = $tipomontas->nombre;
                $idCiclo     = $proceso->id_ciclo;
                $torotemp    = $proceso->torotemp;
                $data        = $proceso->data;
                $toropaj     = $proceso->toropaj;
                $nomi        = $proceso->resp;
                $tempid      = $proceso->tempid;
                $estemporada = $proceso->estemporada;
                $diasPreActual     = Carbon::parse($proceso->fepre)->diffInDays($proceso->fecha);
                
             
                # Aqui el proceso de ejecucion    
                if ($proceso->caso_tipo=="RP") {

                    # Parto Extemporaneo
                  
                    if($diasPreActual>$tiempoLimit ) {
                
                        $partoMorocho = $proceso->parto_morocho;
                        $toroTemporada  = $torotemp;
                        $toroPajuela    = $toropaj;
                        $resp           = $nomi;
                        $esTemporada    = $estemporada;
                        $data           = $data;
                        $metodoPrenez   = $metodoMonta;
                       # $tempID         = $tempid;
                       # $cicloID        = $idCiclo;
                        $requestCollet = collect([
                            'idserie'       => $proceso->id_serie,
                            'serie'         => $proceso->serie,
                            'fnac'          => $proceso->fecha, 
                            'fnac2'         => $proceso->fecha,
                            'fnacmuerte'    => $proceso->fecha,
                            'fnacmuerte2'   => $proceso->fecha,
                            'festipre'      => $proceso->fepre,
                            'id_ciclo'      => $proceso->id_ciclo,
                            'idtemporada'   => $proceso->tempid,
                            'condicionnac1' => $proceso->condi_naci,
                            'condicionnac2' => $proceso->condi_naci2,
                            'sexocria1'     => $proceso->sexo1,
                            'seriecria1'    => $proceso->cria1,
                            'lotecria1'     => $proceso->lote,
                            'observa'       => $proceso->obser,
                            'condicorpocria1'   => $proceso->condi_corp1,
                            'razacria1'         => $proceso->raza_crias,
                            'pesoicria1'        => $proceso->peso_nac1,
                            'colorpelaje'       => $proceso->color_pelaje1,

                            'sexocria2'         => $proceso->sexo2, 
                            'seriecria2'        => $proceso->cria2,
                            'lotecria2'         => $proceso->lote,
                            'observa2'          => $proceso->obser2,
                            'condicorpocria2'   => $proceso->condi_corp2,
                            'razacria2'         => $proceso->raza_crias,
                            'pesoicria2'        => $proceso->peso_nac2,
                            'colorpelaje1'      => $proceso->color_pelaje2,
                            'chiptid1'          => $proceso->cria_chipt1,
                            'chiptid2'          => $proceso->cria_chipt2,

                            'causamuerte2'      => $proceso->causa, 
                            'observamuerte2'    => $proceso->obser_muerte,       
                            'razacria1'         => $proceso->raza_crias,
                            'causamuerte1'      => $proceso->causa,
                            'observamuerte1'    => $proceso->obser_muerte,
                            'asignacionloteprod'=> $proceso->asignacionloteprod,
                            'idRegOperation'    => $proceso->id,    
                            'id_finca'          => $proceso->finca_id        
                        ]);

                        $stringRequest = json_encode($requestCollet);
                        #$strParametros = $partoMorocho."~".$stringRequest."~".$toroTemporada."~".$toroPajuela."~".$resp."~".$esTemporada."~".$data."~".$metodoPrenez;
                        $strParametros = $partoMorocho."~".$stringRequest."~".$toroTemporada."~".$toroPajuela."~".$resp."~".$esTemporada."~".$data."~".$metodoPrenez;    
                        
                        return back()->with('msj_pre',$strParametros);
                    }

                    
                    if ($proceso->parto_morocho=="1") {

                        #Parto morocho
                        # Vivo | Vivo
                        if ($proceso->condi_naci=="1" && $proceso->condi_naci2=="1") {

                            $marca = "Vi";     // hardcod
            
                            # es importante buscar la tipología actual que es la misma que tiene
                            # antes del parto
                
                            $tipoActual = $serie->tipo;

                            # Guardamos en la tabla de partos los registros del form. 
                
                            $caso = "PART M"; //hardcod parto morocho

                            # Agregamos el parto y luego ubicamos la tipologia 
                            $partoNuevo = new \App\Models\sgparto;

                                #Datos de la madre
                                $partoNuevo->id_serie   = $serie->id;
                                $partoNuevo->serie      = $serie->serie;
                                $partoNuevo->tipo       = null;
                                $partoNuevo->estado     = $condicion->nombre_condicion;
                                $partoNuevo->edad       = $serie->edad;
                                $partoNuevo->tipoap     = $serie->tipo;
                                $partoNuevo->fecup      = $serie->fecup;

                                # Comienza los datos de la Cría 1 #
                                $partoNuevo->fecpar         = $proceso->fecha;
                                $partoNuevo->sexo           = $proceso->sexo1;
                                $partoNuevo->becer          = $proceso->cria1;
                                $partoNuevo->lotebecerro    = $proceso->lote;
                                $partoNuevo->obspar         = $proceso->obser;
                                $partoNuevo->edobece        = $proceso->condi_corp1;
                                $partoNuevo->razabe         = $proceso->raza_crias;
                                $partoNuevo->pesoib         = $request->peso_nac1;
                                $partoNuevo->color_pelaje   = $proceso->color_pelaje1;

                                # Datos Cria 2.

                                $partoNuevo->sexo1           = $proceso->sexo2;
                                $partoNuevo->becer1          = $proceso->cria2;
                                $partoNuevo->lotebecerro1    = $proceso->lote;
                                $partoNuevo->obspar1         = $proceso->obser2;
                                $partoNuevo->edobece1        = $proceso->condi_corp2;
                                $partoNuevo->razabe          = $proceso->raza_crias;
                                $partoNuevo->pesoib1         = $request->peso_nac2;
                                $partoNuevo->color_pelaje1   = $proceso->color_pelaje2;

                                # Datos comunes
                                $partoNuevo->ientpar        = $ierp;
                                $partoNuevo->marcabec1      = $marca;

                                $partoNuevo->id_ciclo       = $idCiclo;
                                $partoNuevo->id_finca       = $id_finca;
                                $partoNuevo->data           = $data;
                                $partoNuevo->estemporada    = $estemporada;
                                $partoNuevo->tempid         = $tempid;

                                try{

                            $partoNuevo-> save();
                                    #Se Cambian los parametros tipologicos para cambio e tipologia
                                    $pario          = 1;  
                                    $tienesucria    = 1; 
                                    $crianacioviva  = 1; 
                                    $prenez         = 0;    
                                
                                }catch (\Illuminate\Database\QueryException $e){
                                    #Se devuelven los cambios en caso de haber un error.
                                    $pario          = 0;  
                                    $tienesucria    = 0;
                                    $crianacioviva  = 0; 
                                    $prenez         = 1;
                                
                                    return back()->with('mensaje', 'info');
                                } 

                            # Se cuentan la cantidad de partos que se registran a la fecha por la fecha de registro.
                            $countparto =  DB::table('sgpartos')
                                ->whereDate('fecpar','=',$proceso->fecha)
                                ->where([
                                        ['id_finca','=', $id_finca],
                                        ['id_ciclo','=', $idCiclo],
                                        ])
                                ->count(); 

                            $nroparto = DB::table('sghistoricotemprepros')
                                ->whereDate('fecharegistro','=',$proceso->fecha)
                                    ->where([
                                            ['id_finca','=', $id_finca],
                                            ['id_ciclo','=', $idCiclo],
                                            ])
                                ->update([
                                         'nropart'=>$countparto,
                                         'updated_at'=>$timesTamps  
                                         ]);  

                            #Buscamos la tipologia actual 
                            $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$serie->id_tipologia)->get();
                                    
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

                            # Actualizamos la tipologia #
                            
                            # 1.- Obtenemos la tipologia anterior
                            $tipoAnterior   = $tipologiaName;
                            $nroMonta       = $serie->nro_monta;

                            # Actualizamos si se efectua el parto.
                            $tipologia= DB::table('sgtipologias')
                                ->where([

                                        ['destetado','=',$destetado],
                                        ['sexo','=',$sexo],
                                        ['nro_monta','<=',$nroMonta],
                                        ['prenada','=',$prenez],
                                        ['parida','=',$pario],
                                        ['tienecria','=',$tienesucria],
                                        ['criaviva','=',$crianacioviva],
                                        ['ordenho','=',$ordenho],
                                        ['detectacelo','=',$detectacelo],
                                        ['id_especie','=', $especie_finca],
                                        ])
                                ->get();

                            foreach ($tipologia as $key ) {
                                $tipologiaName  = $key->nombre_tipologia;
                                $idtipo         = $key->id_tipologia;
                                $prenada        = $key->prenada;
                                $paridaVtr      = $key->parida;
                                $tcria          = $key->tienecria;
                                $criav          = $key->criaviva;
                                $ordenho        = $key->ordenho;
                                $detectacelo    = $key->detectacelo;
                            }

                            $idTipologiaNueva   = $idtipo;
                            $nuevaTipologiaName = $tipologiaName;
                            $prenhada           = $prenada;
                            $paridaVtr          = $paridaVtr;
                            $tienecria          = $tcria;
                            $criaViva           = $criav;
                            $ordeNho            = $ordenho;
                            $detectaCelo        = $detectacelo;
                
                            # Actualizamos el campo tipo con la tipologia final
                        
                            $tipologiaParto = DB::table('sgpartos')
                                    ->where([
                                            ['id_finca','=',$id_finca],
                                            ['id_ciclo','=',$idCiclo],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->update([
                                                'tipo'          =>$nuevaTipologiaName,
                                                'updated_at'    =>$timesTamps  
                                             ]);        
                            # Buscamos la fecha del primer servicio
                            $servicio = DB::table('sgservs')
                                    ->select(DB::raw('MIN(fecha) as fpserv'))
                                        ->where([
                                                ['id_serie','=',$serie->id],
                                                ['id_finca','=',$id_finca],
                                                ])
                                        ->get();
                           
                            # Si tenemos registros buscamos la fecha del primer servicio
                            if ($servicio->count()>0) {
                                #Si existe el servicio buscamo la fecha del primer servicio.
                                foreach ($servicio as $key) {
                                    $fechaPrimerServicio = $key->fpserv;    
                                }
                            } 
                            
                            $fechaPrimerServicio = ($servicio->count()>0) ? $fechaPrimerServicio : null ; 

                            $tipoPrimerServicio = DB::table('sgservs')
                                    ->whereDate('fecha','=',$fechaPrimerServicio)
                                    ->where([
                                            ['id_serie','=',$serie->id],
                                            ['id_finca','=',$id_finca],
                                            ])
                                    ->get();

                            if ($tipoPrimerServicio->count()>0) {
                                
                                foreach ($tipoPrimerServicio as $key) {
                                    $id_tipologia    = $key->id_tipologia;
                                    $pesops          = $key->peso;      
                                }
                                $tipologia = \App\Models\sgtipologia::findOrFail($id_tipologia);
                            } 

                            $tipops = ($tipoPrimerServicio->count()>0) ? $tipologia->nombre_tipologia : null ;
                            $pesops = ($tipoPrimerServicio->count()>0) ? $pesops : null ;

                            $servicioPrimerPrenez = DB::table('sgprenhez_historicos')
                                    ->select(DB::raw('MIN(fecser) as fespr'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ['toropaj','<>',null],
                                            ])
                                    ->orWhere('torotemp','<>',null)
                                    ->get();  
                           

                            if ( $servicioPrimerPrenez->count()>0) {
                                #Si existe, obtenemos fecha de primer servicio 
                                foreach ($servicioPrimerPrenez as $key) {
                                    $fechasPr = $key->fespr; 
                                }
                            }
                            
                            $fechasPr = ($servicioPrimerPrenez->count()>0) ? $fechasPr : null ;

                            #Con los valores anteriores identificamos la pajuela si existe, para obtener su informacion
                            $pajuela = DB::table('sgpajus')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['serie','=',$toropaj],
                                        ])
                                ->get();

                            # Si la pajuela existe ubicamos sus datos como id, raza, fech nac. Nombre Padre 
                            if ($pajuela->count()>0) {
                                #Como la pajuela existe entonces marcamos a verdadero que se trata de una pajuela
                                foreach ($pajuela as $key) {
                                    $idpaju      = $key->id;
                                    $razapaju    = $key->nombreraza;
                                    $fechanac    = $key->fnac;
                                    $nombrepa    = $key->nomb; 
                                }
                            } 

                            $nombrepadre    = ($pajuela->count()>0) ? $nombrepa :null ;
                            $razapadre      = ($pajuela->count()>0) ? $razapaju :null ;
                            $fechanacpadre  = ($pajuela->count()>0) ? $fechanac :null ;
                            $idpaju         = ($pajuela->count()>0) ? $idpaju :null ;
                            $espajuela      = ($pajuela->count()>0) ? 1 : 0 ;

                            # Ubicamos la informacion, Si es Toro en caso de existir la Preñez Historico                
                            $toroPadrote = DB::table('sganims')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['serie','=',$torotemp],
                                        ])
                                ->get();

         
                            # Verificamos que el $torotemp exista
                            if ($toroPadrote->count()>0) {
                                
                                foreach ($toroPadrote as $key) {
                                    $razatoro       = $key->idraza;
                                    $idtipo         = $key->id_tipologia;
                                    $fecnacPadre    = $key->fnac;
                                }
                            
                                $raza       = \App\Models\sgraza::findOrFail($razatoro);
                                $tipotoro   = \App\Models\sgtipologia::findOrFail($idtipo);
                            } 

                            $razapadre = ($toroPadrote->count()>0) ? $raza->nombreraza : null ;
                            $tipopadre = ($toroPadrote->count()>0) ? $tipotoro->nombre_tipologia : null ;
                            $fechanacpadre = ($toroPadrote->count()>0) ? $fecnacPadre : null ;

                            #Actualizamos las variables si proviene de Pajuela o Toro.
                            $codtpajuela    = $toropaj;
                            $nomi           = $nomi;
                            $torotemporada  = $torotemp;
                            $razapadre      = $razapadre;
                            $tipopadre      = $tipopadre;
                            $fechanacpadre  = $fechanacpadre;
                           
                            # Ubicamos el primer servicio
                            $primerServicio = DB::table('sgservs')
                                ->select(DB::raw('MIN(fecha) as fpservicio'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();
                            
                            # Comprueba que el Primer servicio exista para darnos la edad sino pasa a null.
                            if ( $primerServicio->count()>0 ) {
                                foreach ($primerServicio as $key) {
                                    $fecha = $key->fpservicio;
                                }
                            } 
                            
                            $fecha = ($primerServicio->count()>0 ) ? $fecha : null ;


                            # Ubicamosla Edad primer servicio
                            $edadPrimerServicio = DB::table('sgservs')
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->whereDate('fecha','=', $fecha)
                                    ->get();        

                            if ($edadPrimerServicio->count()>0) {
                                    foreach ($edadPrimerServicio as $key ) {
                                        $edadPservicio = $key->edad;
                                    }
                            } 

                            $edadPservicio =  ($edadPrimerServicio->count()>0) ? $edadPservicio : null ;

                            # Ubicamos la fecha del Primer parto
                            $fechaPrimerParto = DB::table('sgpartos')
                                    ->select(DB::raw('MIN(fecpar) as fprimerParto'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->get(); 

                            if ($fechaPrimerParto->count()>0) {
                                foreach ($fechaPrimerParto as $key) {
                                $fpParto = $key->fprimerParto; 
                                }               
                            }    

                            $fpParto = ($fechaPrimerParto->count()>0) ? $fpParto : null ;

                            # La edad del primer Parto
                            $edadPrimerParto = DB::table('sgpartos')
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ['fecpar','=',$fpParto],
                                            ])
                                    ->get();
        
                            if ($edadPrimerParto->count()>0) {
                                
                                foreach ($edadPrimerParto as $key ) {
                                    $edadPp = $key->edad; 
                                }
                            } 
                            
                            $edadPp = ($edadPrimerParto->count()>0) ? $edadPp : null ;

                            $celos = DB::table('sgcelos')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();

                            $nroCelos = $celos->count();    
                      
                            $fechaPrimerCelo = DB::table('sgcelos')
                                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                                ->where([
                                    ['id_finca','=',$id_finca],
                                    ['id_ciclo','=',$idCiclo],
                                    ['id_serie','=',$serie->id],
                                    ])
                                ->get(); 
                    
                        
                            if ($fechaPrimerCelo->count()>0) {

                                foreach ($fechaPrimerCelo as $key) {
                                    $fPrimerCelo = $key->fecPrimerCelo;
                                }

                                $fpCelo     =  ($fechaPrimerCelo->count()>0) ? $fPrimerCelo : null; 
                                $year       = Carbon::parse($serie->fnac)->diffInYears($fpCelo);
                                $dt         = $year*12; 
                                $months     = Carbon::parse($serie->fnac)->diffInMonths($fpCelo) - $dt;
                                $edadpc     = $year."-".$months;
                            } 

                            $fechaUltimoCelo = DB::table('sgcelos')
                                ->select(DB::raw('MAX(fechr) as fecUltimoCelo'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get(); 
            
                            if ( $fechaUltimoCelo->count()>0 ) {
                                foreach ($fechaUltimoCelo as $key) {
                                    $fuCelo = $key->fecUltimoCelo;
                                }
                            } 

                            $fuc = ($fechaUltimoCelo->count()>0) ? $fuCelo: null ;

                            # Con ultimo celo buscamos el ultimo Intervalo de Celo registrado.
                            $ultimoCelo = DB::table('sgcelos')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fechr','=',$fuc)
                                ->get(); 

                     
                            if ( ($ultimoCelo->count()>0) ) {
                                foreach ($ultimoCelo as $key ) {
                                        $ientcel = $key->dias; 
                                }   
                            }   
            
                            $ientcelos = ($ultimoCelo->count()>0) ? $ientcel :null ;    
                            # Ubicamos el ultimo servicio
            
                            $ultServicio = DB::table('sgservs')
                                ->select(DB::raw('MAX(fecha) as fultservicio'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();
                               
                            
                            if ($ultServicio->count()>0) {       
                                foreach ($ultServicio as $key) {
                                    $fUltserv = $key->fultservicio;
                                }
                            } 
                            
                            $fUltserv = ($ultServicio->count()>0) ? $fUltserv : null ;

                            # Ubicamosla iserv del ultimo servicio
                            $intServicio = DB::table('sgservs')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fecha','=', $fUltserv)
                                ->get();        
            
                            if ($intServicio->count()>0 ) {
                            
                                foreach ($intServicio as $key ) {
                                    $intEntreServ = $key->iers; 
                                }   

                            } 
            
                            $intEntreServ = ($intServicio->count()>0) ? $intEntreServ : null ;
            
                            $prenezActual = DB::table('sgprenhezs')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get(); 
                            
                            
                            if ($prenezActual->count()>0) {

                                foreach ($prenezActual as $key ) {
                                    # Obtenemos la informacion de prenez para este caso utilizaremos la fecas
                                    $fechaAproxSecado = $key->fecas; 
                                }   
                            
                            } 
                            $fechaAproxSecado = ($prenezActual->count()>0) ? $fechaAproxSecado : null; 

                            $fechaUltimoParto = DB::table('sgpartos')
                                    ->select(DB::raw('MAX(fecpar) as fultParto'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->get();  
                                                 
                            if ($fechaUltimoParto->count()>0 ) {

                                foreach ($fechaUltimoParto as $key) {
                                    $fultParto = $key->fultParto; 
                                }   
                            } 

                            $fultParto = ($fechaUltimoParto->count()>0) ? $fultParto : null ;

                            $intervaloEntreParto =  DB::table('sgpartos')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fecpar','=',$fultParto)
                                ->get();                        
            
                            if ($intervaloEntreParto->count()>0) {
                                foreach ($intervaloEntreParto as $key) {
                                    $intentpart = $key->ientpar; 
                                }                            
                            } 
            
                            $intentpart = ($intervaloEntreParto->count()>0) ? $intentpart : null ;

                            # Con esto calculamos los valores IPARPC e IPARPS
                            if ( ($intentpart>0) and !($fpCelo==null)  ) {
                                # si el Intervalo entre parto existe.
                                $difdias = Carbon::parse($fpCelo)->diffInDays($fultParto);
                                $iparpc = $intentpart - $difdias;
                            } 

                            $iparpc = (($intentpart>0) and !($fpCelo==null)) ? $iparpc : null ;    

                            # Se actualiza la tabla de Sghprenhez = sghpro, por cada parto que se realiza 
                            $sghprodNuevo = new \App\Models\sghprenhez;

                                $sghprodNuevo->id_serie     = $serie->id;
                                $sghprodNuevo->serie        = $serie->serie;
                                $sghprodNuevo->tipo         = $tipoAnterior;

                                #Condicion de la madres
                                $sghprodNuevo->estado   = $condicion->nombre_condicion;
                                $sghprodNuevo->raza     = $raza->nombreraza;
                                $sghprodNuevo->idraza   = $raza->idraza;
                                
                                $sghprodNuevo->edad     = $serie->edad;
                                $sghprodNuevo->nservi   = $serie->nservi;
                                $sghprodNuevo->tipops   = $tipops;
                                $sghprodNuevo->pesps    = $pesops;
                                $sghprodNuevo->fecps    = $fechaPrimerServicio;
                                $sghprodNuevo->edadps   = $edadPservicio;

                                $sghprodNuevo->fecspr      = $fechasPr;
                                $sghprodNuevo->codtp       = $codtpajuela;
                                $sghprodNuevo->respi       = $nomi;
                                $sghprodNuevo->torotemp    = $torotemporada;

                                $sghprodNuevo->tipoap      = $serie->tipoanterior;
                                $sghprodNuevo->fecup       = $fultParto;
                                $sghprodNuevo->edadpp      = $edadPp;
                                $sghprodNuevo->fecpar      = $proceso->fecha; //La fecha en que nace la cria

                                
                                # Datos del animal cría 1
                                
                                $sghprodNuevo->sexo         = $proceso->sexo1;
                                $sghprodNuevo->becer        = $proceso->cria1;
                                $sghprodNuevo->obspar       = $proceso->obser;
                                $sghprodNuevo->edobece      = $proceso->condi_corp1;
                                $sghprodNuevo->razabe       = $proceso->raza_crias;
                                $sghprodNuevo->pesoib       = $proceso->peso_nac1;
                                $sghprodNuevo->marcabec1    = $marca;


                                
                                # Datos del animal cría 2
                                
                                $sghprodNuevo->sexo1         = $proceso->sexo2;
                                $sghprodNuevo->becer1        = $proceso->cria2;
                                $sghprodNuevo->obsebec1      = $proceso->obse2;
                                $sghprodNuevo->edobece1      = $proceso->condi_corp2;
                                $sghprodNuevo->pesoib1       = $proceso->peso_nac2;
                                $sghprodNuevo->marcabec2     = $marca;

                                #Verificamos si viene el padre es pajuela o torotemporada.
                                
                                $codpadre = (!$codtpajuela==null) ? $codtpajuela : $torotemporada ;

                                if (($codtpajuela==null) and ($torotemporada==null)) {
                                    $codpadre = null; //Se desconoce el valor del codigo del padre; 
                                }


                                $sghprodNuevo->codp             = $codpadre;
                                $sghprodNuevo->razapadre        = $razapadre;
                                $sghprodNuevo->nombrepadre      = $nombrepadre;
                                $sghprodNuevo->tipopadre        = $tipopadre;
                                $sghprodNuevo->fechanacpadre    = $fechanacpadre;
                                
                                $sghprodNuevo->espajuela        = $espajuela;

                                $sghprodNuevo->fecas            = $fechaAproxSecado;

                                $sghprodNuevo->ncelos           = $nroCelos;
                                $sghprodNuevo->fecpc            = $fpCelo;
                                $sghprodNuevo->edadpc           = $edadpc;
                                $sghprodNuevo->fecuc            = $fuc;

                                $sghprodNuevo->ientcel          = $ientcelos;
                                $sghprodNuevo->iserv            = $intEntreServ;
                                $sghprodNuevo->ientpar          = $intentpart; 

                                $sghprodNuevo->iparps           = $iparpc;
                                $sghprodNuevo->iparpc           = $iparpc; 


                                $sghprodNuevo->id_temp_repr     = $tempid; //Se guarda la temporada de reproduccion.
                                $sghprodNuevo->nciclo           = $idCiclo;
                                $sghprodNuevo->id_finca         = $id_finca;

                            $sghprodNuevo->save(); 
                            
                            # /.End Actualización Tabla de sghprenez = sghprod
                            $fecsistema = Carbon::now(); 
                            
                            # Consultamos la tipologia de las crias

                            # Como se trata de un parto nuevo vivo, la tipologia viene por calcualda asi
                            $tipologiaPartoNuevo = DB::table('sgtipologias')
                                ->where([
                                        ['edad','=', 0], //hadcode, ya que es un animal que no tiene edad
                                        ['sexo','=',$proceso->sexo1],
                                        ['peso','<=',$proceso->peso_nac1],
                                        ['destetado','=',0],
                                        ['id_especie',$especie_finca],
                                        ]) 
                                ->get();

                            foreach ($tipologiaPartoNuevo as $key) {
                          
                                $idtipoPartNuevo    = $key->id_tipologia;
                                $nombreTipo         = $key->nombre_tipologia;
                            }

                            # Se actualiza el manejo de Vientre
                            $mv1Nuevo = new \App\Models\sgmv1;

                                $mv1Nuevo->id_serie     = $serie->id;
                                $mv1Nuevo->codmadre     = $serie->serie;
                                $mv1Nuevo->serie_hijo   = $proceso->cria1;
                                $mv1Nuevo->codpadre     = $codpadre;

                                $mv1Nuevo->tipologia    = $nombreTipo;
                                $mv1Nuevo->id_tipo      = $idtipoPartNuevo;

                                $mv1Nuevo->caso         = $caso;
                                $mv1Nuevo->fecha        = $proceso->fecha;
                                $mv1Nuevo->fecs         = $fecsistema;

                                $mv1Nuevo->id_finca     = $id_finca;

                            $mv1Nuevo->save();


                            # Segunda Cria viva mv1
                            # Se actualiza la tabla mv1 manejo de vientre 
                            
                            # Como se trata de un parto nuevo vivo, la tipologia viene por calcualda asi
                            $tipologiaPartoNuevo2 = DB::table('sgtipologias')
                                  ->where([
                                          ['edad','=', 0],
                                          ['sexo','=',$proceso->sexo2],
                                          ['peso','<=',$proceso->peso_nac2],
                                          ['destetado','=',0],
                                          ['id_especie',$especie_finca],
                                          ]) //hadcode, ya que es un animal que no tiene edad
                                  ->get();

                            foreach ($tipologiaPartoNuevo2 as $key) {
                                  $idtipoPartNuevo2 = $key->id_tipologia;
                                  $nombreTipo2      = $key->nombre_tipologia;   
                            }

                            $mv1Nuevo = new \App\Models\sgmv1;

                              $mv1Nuevo->id_serie     = $serie->id;
                              $mv1Nuevo->codmadre     = $serie->serie;
                              $mv1Nuevo->serie_hijo   = $proceso->cria2;
                              $mv1Nuevo->codpadre     = $codpadre;

                              $mv1Nuevo->tipologia    = $nombreTipo2;
                              $mv1Nuevo->id_tipo      = $idtipoPartNuevo2;

                              $mv1Nuevo->caso       = $caso;
                              $mv1Nuevo->fecha      = $proceso->fecha;
                              $mv1Nuevo->fecs       = $fecsistema;

                              $mv1Nuevo->id_finca = $id_finca;

                            $mv1Nuevo->save();

                            # Aqui datos para el registro de la primera cria
                            
                            $datosDeVidaNuevo = new \App\Models\sgdatosvida;

                                $datosDeVidaNuevo->id_serie     = $serie->id;
                                $datosDeVidaNuevo->seriem       = $serie->serie;
                                $datosDeVidaNuevo->fecha        = $proceso->fecha;
                                $datosDeVidaNuevo->caso         = $caso;
                                $datosDeVidaNuevo->nservicios   = $serie->nservi;
                                $datosDeVidaNuevo->pesps        = $pesops;
                                $datosDeVidaNuevo->edadps       = $edadPservicio;
                                $datosDeVidaNuevo->codp         = $codpadre;
                                $datosDeVidaNuevo->edadpp       = $edadPp;

                                $datosDeVidaNuevo->serieh       = $proceso->cria1;
                                $datosDeVidaNuevo->pespih       = $proceso->peso_nac1;

                               # $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                                
                                $datosDeVidaNuevo->diapr        = $dP;
                                $datosDeVidaNuevo->ncelos       = $nroCelos;
                                $datosDeVidaNuevo->edadpc       = $edadpc;

                                $datosDeVidaNuevo->fecas        = $fechaAproxSecado;

                                $datosDeVidaNuevo->ientpar      = $intentpart; 
                                $datosDeVidaNuevo->ientcel      = $ientcelos;
                                $datosDeVidaNuevo->iserv        = $intEntreServ;
                                $datosDeVidaNuevo->iee          = $ieeDifDias; #Mejorar

                                $datosDeVidaNuevo->id_finca = $id_finca;

                            $datosDeVidaNuevo->save();       


                             # Aqui datos para el registro de la cria 2
                            
                            $datosDeVidaNuevo = new \App\Models\sgdatosvida;

                                $datosDeVidaNuevo->id_serie     = $serie->id;
                                $datosDeVidaNuevo->seriem       = $serie->serie;
                                $datosDeVidaNuevo->fecha        = $proceso->fecha;
                                $datosDeVidaNuevo->caso         = $caso;
                                $datosDeVidaNuevo->nservicios   = $serie->nservi;
                                $datosDeVidaNuevo->pesps        = $pesops;
                                $datosDeVidaNuevo->edadps       = $edadPservicio;
                                $datosDeVidaNuevo->codp         = $codpadre;
                                $datosDeVidaNuevo->edadpp       = $edadPp;

                                $datosDeVidaNuevo->serieh       = $proceso->cria2;
                                $datosDeVidaNuevo->pespih       = $proceso->peso_nac2;

                               # $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                                
                                $datosDeVidaNuevo->diapr        = $dP;
                                $datosDeVidaNuevo->ncelos       = $nroCelos;
                                $datosDeVidaNuevo->edadpc       = $edadpc;

                                $datosDeVidaNuevo->fecas        = $fechaAproxSecado;

                                $datosDeVidaNuevo->ientpar      = $intentpart; 
                                $datosDeVidaNuevo->ientcel      = $ientcelos;
                                $datosDeVidaNuevo->iserv        = $intEntreServ;
                                $datosDeVidaNuevo->iee          = $ieeDifDias; #Mejorar

                                $datosDeVidaNuevo->id_finca = $id_finca;

                            $datosDeVidaNuevo->save();       

                            # Aqui se debe actualizar la tabla sganims codmadre cuando se realiza el parto
                            
                            $partoRegistro = DB::table('sganims')
                                    ->where([
                                            ['id_finca','=', $id_finca],
                                            ['id','=',$serie->id],
                                        ])
                                    ->update([
                                            'nparto'         => $countparto,
                                            'fecup'          => $fultParto,
                                            'tipo'           => $nuevaTipologiaName,
                                            'id_tipologia'   => $idTipologiaNueva,
                                            'tipoanterior'   => $tipoAnterior,
                                            #Actualizamos los parametros tipologicos.
                                            'prenada'        => $prenhada,
                                            'parida'         => $paridaVtr,
                                            'tienecria'      => $tienecria,
                                            'criaviva'       => $criaViva,
                                            'ordenho'        => $ordeNho,
                                            'detectacelo'    => $detectaCelo,
                                            'updated_at'     => $timesTamps
                                            ]);
            
                            # Sacamos la Tipologia inicial
              
                            $tipoPartoNuevo = DB::table('sgtipologias')
                                    ->where([
                                            ['sexo','=',$proceso->sexo1],
                                            ['edad','=',0],
                                            ['peso','<=',$proceso->peso_nac1],
                                            ['id_especie', $especie_finca],
                                            ])
                                    ->get();

                            foreach ($tipoPartoNuevo as $key) {
                                $nombreTipo     = $key->nombre_tipologia;
                                $idTipo     = $key->id_tipologia;
                                $destetado  = $key->destetado;
                                #Sacamos los parametros tipologicos.
                                $nroMonta   = $key->nro_monta;
                                $prenada    = $key->prenada; 
                                $parida     = $key->parida; 
                                $tieneCria  = $key->tienecria; 
                                $criaViva   = $key->criaviva;
                                $ordenho    = $key->ordenho;
                                $detectaCelo    = $key->detectacelo;  
                            }

                            # Sacamos la Raza

                            $razaPartoNuevo = DB::table('sgrazas')
                                ->where([
                                        ['nombreraza','=',$proceso->raza_crias],
                                        ['id_especie', $especie_finca],
                                        ])        
                                ->get();
                        
                            foreach ($razaPartoNuevo as $key) {
                                $idraza = $key->idraza;     
                            }

                            $condPartoNuevo = DB::table('sgcondicioncorporals')
                                    ->where('nombre_condicion','=',$proceso->condi_corp1)
                                    ->get();    

                            foreach ($condPartoNuevo as $key ) {
                                $idcondicion = $key->id_condicion;      
                            }   
            
                            # Por ultimo Creamos la Ficha de Ganado para la Cria 1
                                        
                            $nuevaSerieParto = new \App\Models\sganim;

                                $nuevaSerieParto->serie       = $proceso->cria1;
                                $nuevaSerieParto->chipt_id    = $proceso->cria_chipt1;
                                $nuevaSerieParto->sexo        = $proceso->sexo1;
                                $nuevaSerieParto->nombrelote  = $proceso->lote;
                                $nuevaSerieParto->codmadre    = $serie->serie; # Es la Serie que pario
                                $nuevaSerieParto->codpadre    = $torotemporada;
                                $nuevaSerieParto->espajuela   = $espajuela; 
                                $nuevaSerieParto->pajuela     = $codtpajuela;

                                $nuevaSerieParto->fnac        = $proceso->fecha;
                                $nuevaSerieParto->fecr        = $proceso->fecha;
                                $nuevaSerieParto->motivo      = null; 
                                $nuevaSerieParto->status      = 1; #Activo
                                $nuevaSerieParto->tipo        = $nombreTipo;
                                $nuevaSerieParto->color_pelaje  = $proceso->color_pelaje1; 
                                $nuevaSerieParto->observa       = $proceso->obser;
                                $nuevaSerieParto->procede       = $finca->nombre;

                                $nuevaSerieParto->pesoi         = $proceso->peso_nac1;
                                $nuevaSerieParto->pesoactual    = $proceso->peso_nac1;
                                
                                $nuevaSerieParto->fulpes        = $proceso->fecha;
                                
                                $nuevaSerieParto->destatado     = $destetado;
                                $nuevaSerieParto->edad          = "0-0"; #hardcode.
                                $nuevaSerieParto->id_tipologia  = $idTipo;
                                $nuevaSerieParto->idraza        = $idraza;
                                $nuevaSerieParto->id_condicion  = $idcondicion;
                                $nuevaSerieParto->lnaci         = $serie->nombrelote;
                                
                                #Parametros tipologicos 
                                $nuevaSerieParto->nro_monta     = $nroMonta;
                                $nuevaSerieParto->prenada       = $prenada; 
                                $nuevaSerieParto->parida        = $parida; 
                                $nuevaSerieParto->tienecria     = $tieneCria;
                                $nuevaSerieParto->criaviva      = $criaViva;
                                $nuevaSerieParto->ordenho       = $ordenho;
                                $nuevaSerieParto->detectacelo   = $detectaCelo;  
                                $nuevaSerieParto->id_finca      = $id_finca;
                                $nuevaSerieParto->data          = $data;

                            $nuevaSerieParto->save();


                            # Por ultimo Creamos la Ficha de Ganado para la Cria 1
                                        
                            $nuevaSerieParto = new \App\Models\sganim;

                                $nuevaSerieParto->serie       = $proceso->cria2;
                                $nuevaSerieParto->chipt_id    = $proceso->cria_chipt2;
                                $nuevaSerieParto->sexo        = $proceso->sexo2;
                                $nuevaSerieParto->nombrelote  = $proceso->lote;
                                $nuevaSerieParto->codmadre    = $serie->serie; # Es la Serie que pario
                                $nuevaSerieParto->codpadre    = $torotemporada;
                                $nuevaSerieParto->espajuela   = $espajuela; 
                                $nuevaSerieParto->pajuela     = $codtpajuela;

                                $nuevaSerieParto->fnac        = $proceso->fecha;
                                $nuevaSerieParto->fecr        = $proceso->fecha;
                                $nuevaSerieParto->motivo      = null; 
                                $nuevaSerieParto->status      = 1; #Activo
                                $nuevaSerieParto->tipo        = $nombreTipo;
                                $nuevaSerieParto->color_pelaje  = $proceso->color_pelaje2; 
                                $nuevaSerieParto->observa       = $proceso->obser2;
                                $nuevaSerieParto->procede       = $finca->nombre;

                                $nuevaSerieParto->pesoi         = $proceso->peso_nac2;
                                $nuevaSerieParto->pesoactual    = $proceso->peso_nac2;
                                
                                $nuevaSerieParto->fulpes        = $proceso->fecha;
                                
                                $nuevaSerieParto->destatado     = $destetado;
                                $nuevaSerieParto->edad          = "0-0"; #hardcode.
                                $nuevaSerieParto->id_tipologia  = $idTipo;
                                $nuevaSerieParto->idraza        = $idraza;
                                $nuevaSerieParto->id_condicion  = $idcondicion;
                                $nuevaSerieParto->lnaci         = $serie->nombrelote;
                                
                                #Parametros tipologicos 
                                $nuevaSerieParto->nro_monta     = $nroMonta;
                                $nuevaSerieParto->prenada       = $prenada; 
                                $nuevaSerieParto->parida        = $parida; 
                                $nuevaSerieParto->tienecria     = $tieneCria;
                                $nuevaSerieParto->criaviva      = $criaViva;
                                $nuevaSerieParto->ordenho       =  $ordenho;
                                $nuevaSerieParto->detectacelo   = $detectaCelo;  
                                $nuevaSerieParto->id_finca      = $id_finca;
                                $nuevaSerieParto->data          = $data;

                            $nuevaSerieParto->save();

                        } # /End. If

                        # Vivo | Muerto
                        if ($proceso->condi_naci=="1" && $proceso->condi_naci2=="0") {

                            # Aquí colocamos la Marca Vi para clasificar que ha nacido vivo y Mu que
                            # ha nacido muerto
                            $marca = "Vi";   // hardcod
                            $marca2 = "Mu";      // hardcod

                            
                            # Es importante buscar la tipología actual que es la misma que tiene antes del parto.
                            $tipoActual = $serie->tipo;

                            # 2-> Guardamos en la tabla de partos los registros del form. 
              
                            $caso = "PART M"; //hardcod
                            $casoM = "PART M. NAC. M"; //hardcoe

                            $partoNuevo = new \App\Models\sgparto;

                                $partoNuevo->id_serie   = $serie->id;
                                $partoNuevo->serie      = $serie->serie;
                                $partoNuevo->tipo       = null;
                                $partoNuevo->estado     = $condicion->nombre_condicion;
                                $partoNuevo->edad       = $serie->edad;
                                $partoNuevo->tipoap     = $tipoActual;
                                $partoNuevo->fecup      = $serie->fecup;

                                # Comienza los datos de la Cría 1 #
                                $partoNuevo->fecpar         = $proceso->fecha;
                                $partoNuevo->sexo           = $proceso->sexo1;
                                $partoNuevo->becer          = $proceso->cria1;
                                $partoNuevo->lotebecerro    = $proceso->lote;
                                $partoNuevo->obspar         = $proceso->obser;
                                $partoNuevo->edobece        = $proceso->condi_corp1;
                                $partoNuevo->razabe         = $proceso->raza_crias;
                                $partoNuevo->pesoib         = $proceso->peso_nac1;
                                    
                                $partoNuevo->marcabec1      = $marca;
                                $partoNuevo->color_pelaje   = $proceso->color_pelaje1;

                                # Comienza los datos de la Cría 2 #
                                $partoNuevo->ientpar    = $ierp;
                                $partoNuevo->causanm1   = $proceso->causa;
                                $partoNuevo->obsernm1   = $proceso->obser_muerte;
                                $partoNuevo->marcabec2  = $marca2;

                                $partoNuevo->id_ciclo    = $idCiclo;
                                $partoNuevo->id_finca    = $id_finca;
                                $partoNuevo->estemporada = $estemporada;
                                $partoNuevo->tempid      = $tempid;
                                $partoNuevo->data        = $data;
                            try{

                            $partoNuevo-> save();
                                #Se Cambian los parametros tipologicos para cambio e tipologia
                                $pario          = 1;  
                                $tienesucria    = 1;
                                $crianacioviva  = 1; 
                                $prenez         = 0;    
                            }catch (\Illuminate\Database\QueryException $e){
                                #Se devuelven los cambios en caso de haber un error.
                                $pario          = 0;  
                                $tienesucria    = 0;
                                $crianacioviva  = 0; 
                                $prenez         = 1;
                                return back()->with('mensaje', 'error');
                            }  

                            $countparto =  DB::table('sgpartos')
                                ->whereDate('fecpar','=',$proceso->fecha)
                                ->where([
                                        ['id_finca','=', $id_finca],
                                        ['id_ciclo','=', $idCiclo],
                                        ])
                                ->count(); 

                            $nroparto = DB::table('sghistoricotemprepros')
                                ->whereDate('fecharegistro','=',$proceso->fecha)
                                    ->where([
                                            ['id_finca','=', $id_finca],
                                            ['id_ciclo','=', $idCiclo],
                                            ])
                                ->update([
                                         'nropart'=>$countparto,
                                         'updated_at'=>$timesTamps  
                                         ]);  

                            #Buscamos la tipologia actual 
                            $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$serie->id_tipologia)->get();
                                    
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

                            # Actualizamos la tipologia #
                            
                            # 1.- Obtenemos la tipologia anterior
                            $tipoAnterior   = $tipologiaName;
                            $nroMonta       = $serie->nro_monta;

                            # Actualizamos si se efectua el parto.
                            $tipologia= DB::table('sgtipologias')
                                ->where([

                                        ['destetado','=',$destetado],
                                        ['sexo','=',$sexo],
                                        ['nro_monta','<=',$nroMonta],
                                        ['prenada','=',$prenez],
                                        ['parida','=',$pario],
                                        ['tienecria','=',$tienesucria],
                                        ['criaviva','=',$crianacioviva],
                                        ['ordenho','=',$ordenho],
                                        ['detectacelo','=',$detectacelo],
                                        ['id_especie','=', $especie_finca],
                                        ])
                                ->get();

                            foreach ($tipologia as $key ) {
                                $tipologiaName  = $key->nombre_tipologia;
                                $idtipo         = $key->id_tipologia;
                                $prenada        = $key->prenada;
                                $paridaVtr      = $key->parida;
                                $tcria          = $key->tienecria;
                                $criav          = $key->criaviva;
                                $ordenho        = $key->ordenho;
                                $detectacelo    = $key->detectacelo;
                            }

                            $idTipologiaNueva   = $idtipo;
                            $nuevaTipologiaName = $tipologiaName;
                            $prenhada           = $prenada;
                            $paridaVtr          = $paridaVtr;
                            $tienecria          = $tcria;
                            $criaViva           = $criav;
                            $ordeNho            = $ordenho;
                            $detectaCelo        = $detectacelo;
                
                            # Actualizamos el campo tipo con la tipologia final
                        
                            $tipologiaParto = DB::table('sgpartos')
                                    ->where([
                                            ['id_finca','=',$id_finca],
                                            ['id_ciclo','=',$idCiclo],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->update([
                                                'tipo'          =>$nuevaTipologiaName,
                                                'updated_at'    =>$timesTamps  
                                             ]);        
                            # Buscamos la fecha del primer servicio
                            $servicio = DB::table('sgservs')
                                    ->select(DB::raw('MIN(fecha) as fpserv'))
                                        ->where([
                                                ['id_serie','=',$serie->id],
                                                ['id_finca','=',$id_finca],
                                                ])
                                        ->get();
                           
                            # Si tenemos registros buscamos la fecha del primer servicio
                            if ($servicio->count()>0) {
                                #Si existe el servicio buscamo la fecha del primer servicio.
                                foreach ($servicio as $key) {
                                    $fechaPrimerServicio = $key->fpserv;    
                                }
                            } 
                            
                            $fechaPrimerServicio = ($servicio->count()>0) ? $fechaPrimerServicio : null ; 

                            $tipoPrimerServicio = DB::table('sgservs')
                                    ->whereDate('fecha','=',$fechaPrimerServicio)
                                    ->where([
                                            ['id_serie','=',$serie->id],
                                            ['id_finca','=',$id_finca],
                                            ])
                                    ->get();

                            if ($tipoPrimerServicio->count()>0) {
                                
                                foreach ($tipoPrimerServicio as $key) {
                                    $id_tipologia    = $key->id_tipologia;
                                    $pesops          = $key->peso;      
                                }
                                $tipologia = \App\Models\sgtipologia::findOrFail($id_tipologia);
                            } 

                            $tipops = ($tipoPrimerServicio->count()>0) ? $tipologia->nombre_tipologia : null ;
                            $pesops = ($tipoPrimerServicio->count()>0) ? $pesops : null ;

                            $servicioPrimerPrenez = DB::table('sgprenhez_historicos')
                                    ->select(DB::raw('MIN(fecser) as fespr'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ['toropaj','<>',null],
                                            ])
                                    ->orWhere('torotemp','<>',null)
                                    ->get();  
                           

                            if ( $servicioPrimerPrenez->count()>0) {
                                #Si existe, obtenemos fecha de primer servicio 
                                foreach ($servicioPrimerPrenez as $key) {
                                    $fechasPr = $key->fespr; 
                                }
                            }
                            
                            $fechasPr = ($servicioPrimerPrenez->count()>0) ? $fechasPr : null ;

                            #Con los valores anteriores identificamos la pajuela si existe, para obtener su informacion
                            $pajuela = DB::table('sgpajus')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['serie','=',$toropaj],
                                        ])
                                ->get();

                            # Si la pajuela existe ubicamos sus datos como id, raza, fech nac. Nombre Padre 
                            if ($pajuela->count()>0) {
                                #Como la pajuela existe entonces marcamos a verdadero que se trata de una pajuela
                                foreach ($pajuela as $key) {
                                    $idpaju      = $key->id;
                                    $razapaju    = $key->nombreraza;
                                    $fechanac    = $key->fnac;
                                    $nombrepa    = $key->nomb; 
                                }
                            } 

                            $nombrepadre    = ($pajuela->count()>0) ? $nombrepa :null ;
                            $razapadre      = ($pajuela->count()>0) ? $razapaju :null ;
                            $fechanacpadre  = ($pajuela->count()>0) ? $fechanac :null ;
                            $idpaju         = ($pajuela->count()>0) ? $idpaju :null ;
                            $espajuela      = ($pajuela->count()>0) ? 1 : 0 ;

                            # Ubicamos la informacion, Si es Toro en caso de existir la Preñez Historico                
                            $toroPadrote = DB::table('sganims')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['serie','=',$torotemp],
                                        ])
                                ->get();

         
                            # Verificamos que el $torotemp exista
                            if ($toroPadrote->count()>0) {
                                
                                foreach ($toroPadrote as $key) {
                                    $razatoro       = $key->idraza;
                                    $idtipo         = $key->id_tipologia;
                                    $fecnacPadre    = $key->fnac;
                                }
                            
                                $raza       = \App\Models\sgraza::findOrFail($razatoro);
                                $tipotoro   = \App\Models\sgtipologia::findOrFail($idtipo);
                            } 

                            $razapadre = ($toroPadrote->count()>0) ? $raza->nombreraza : null ;
                            $tipopadre = ($toroPadrote->count()>0) ? $tipotoro->nombre_tipologia : null ;
                            $fechanacpadre = ($toroPadrote->count()>0) ? $fecnacPadre : null ;

                            #Actualizamos las variables si proviene de Pajuela o Toro.
                            $codtpajuela    = $toropaj;
                            $nomi           = $nomi;
                            $torotemporada  = $torotemp;
                            $razapadre      = $razapadre;
                            $tipopadre      = $tipopadre;
                            $fechanacpadre  = $fechanacpadre;
                           
                            # Ubicamos el primer servicio
                            $primerServicio = DB::table('sgservs')
                                ->select(DB::raw('MIN(fecha) as fpservicio'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();
                            
                            # Comprueba que el Primer servicio exista para darnos la edad sino pasa a null.
                            if ( $primerServicio->count()>0 ) {
                                foreach ($primerServicio as $key) {
                                    $fecha = $key->fpservicio;
                                }
                            } 
                            
                            $fecha = ($primerServicio->count()>0 ) ? $fecha : null ;


                            # Ubicamosla Edad primer servicio
                            $edadPrimerServicio = DB::table('sgservs')
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->whereDate('fecha','=', $fecha)
                                    ->get();        

                            if ($edadPrimerServicio->count()>0) {
                                    foreach ($edadPrimerServicio as $key ) {
                                        $edadPservicio = $key->edad;
                                    }
                            } 

                            $edadPservicio =  ($edadPrimerServicio->count()>0) ? $edadPservicio : null ;

                            # Ubicamos la fecha del Primer parto
                            $fechaPrimerParto = DB::table('sgpartos')
                                    ->select(DB::raw('MIN(fecpar) as fprimerParto'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->get(); 

                            if ($fechaPrimerParto->count()>0) {
                                foreach ($fechaPrimerParto as $key) {
                                $fpParto = $key->fprimerParto; 
                                }               
                            }    

                            $fpParto = ($fechaPrimerParto->count()>0) ? $fpParto : null ;

                            # La edad del primer Parto
                            $edadPrimerParto = DB::table('sgpartos')
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ['fecpar','=',$fpParto],
                                            ])
                                    ->get();
        
                            if ($edadPrimerParto->count()>0) {
                                
                                foreach ($edadPrimerParto as $key ) {
                                    $edadPp = $key->edad; 
                                }
                            } 
                            
                            $edadPp = ($edadPrimerParto->count()>0) ? $edadPp : null ;

                            $celos = DB::table('sgcelos')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();

                            $nroCelos = $celos->count();    
                      
                            $fechaPrimerCelo = DB::table('sgcelos')
                                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                                ->where([
                                    ['id_finca','=',$id_finca],
                                    ['id_ciclo','=',$idCiclo],
                                    ['id_serie','=',$serie->id],
                                    ])
                                ->get(); 
                    
                        
                            if ($fechaPrimerCelo->count()>0) {

                                foreach ($fechaPrimerCelo as $key) {
                                    $fPrimerCelo = $key->fecPrimerCelo;
                                }

                                $fpCelo     =  ($fechaPrimerCelo->count()>0) ? $fPrimerCelo : null; 
                                $year       = Carbon::parse($serie->fnac)->diffInYears($fpCelo);
                                $dt         = $year*12; 
                                $months     = Carbon::parse($serie->fnac)->diffInMonths($fpCelo) - $dt;
                                $edadpc     = $year."-".$months;
                            } 

                            $fechaUltimoCelo = DB::table('sgcelos')
                                ->select(DB::raw('MAX(fechr) as fecUltimoCelo'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get(); 
            
                            if ( $fechaUltimoCelo->count()>0 ) {
                                foreach ($fechaUltimoCelo as $key) {
                                    $fuCelo = $key->fecUltimoCelo;
                                }
                            } 

                            $fuc = ($fechaUltimoCelo->count()>0) ? $fuCelo: null ;

                            # Con ultimo celo buscamos el ultimo Intervalo de Celo registrado.
                            $ultimoCelo = DB::table('sgcelos')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fechr','=',$fuc)
                                ->get(); 

                     
                            if ( ($ultimoCelo->count()>0) ) {
                                foreach ($ultimoCelo as $key ) {
                                        $ientcel = $key->dias; 
                                }   
                            }   
            
                            $ientcelos = ($ultimoCelo->count()>0) ? $ientcel :null ;    
                            # Ubicamos el ultimo servicio
            
                            $ultServicio = DB::table('sgservs')
                                ->select(DB::raw('MAX(fecha) as fultservicio'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();
                               
                            
                            if ($ultServicio->count()>0) {       
                                foreach ($ultServicio as $key) {
                                    $fUltserv = $key->fultservicio;
                                }
                            } 
                            
                            $fUltserv = ($ultServicio->count()>0) ? $fUltserv : null ;

                            # Ubicamosla iserv del ultimo servicio
                            $intServicio = DB::table('sgservs')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fecha','=', $fUltserv)
                                ->get();        
            
                            if ($intServicio->count()>0 ) {
                            
                                foreach ($intServicio as $key ) {
                                    $intEntreServ = $key->iers; 
                                }   

                            } 
            
                            $intEntreServ = ($intServicio->count()>0) ? $intEntreServ : null ;
            
                            $prenezActual = DB::table('sgprenhezs')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get(); 
                            
                            
                            if ($prenezActual->count()>0) {

                                foreach ($prenezActual as $key ) {
                                    # Obtenemos la informacion de prenez para este caso utilizaremos la fecas
                                    $fechaAproxSecado = $key->fecas; 
                                }   
                            
                            } 
                            $fechaAproxSecado = ($prenezActual->count()>0) ? $fechaAproxSecado : null; 

                            $fechaUltimoParto = DB::table('sgpartos')
                                    ->select(DB::raw('MAX(fecpar) as fultParto'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->get();  
                                                 
                            if ($fechaUltimoParto->count()>0 ) {

                                foreach ($fechaUltimoParto as $key) {
                                    $fultParto = $key->fultParto; 
                                }   
                            } 

                            $fultParto = ($fechaUltimoParto->count()>0) ? $fultParto : null ;

                            $intervaloEntreParto =  DB::table('sgpartos')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fecpar','=',$fultParto)
                                ->get();                        
            
                            if ($intervaloEntreParto->count()>0) {
                                foreach ($intervaloEntreParto as $key) {
                                    $intentpart = $key->ientpar; 
                                }                            
                            } 
            
                            $intentpart = ($intervaloEntreParto->count()>0) ? $intentpart : null ;

                            # Con esto calculamos los valores IPARPC e IPARPS
                            if ( ($intentpart>0) and !($fpCelo==null)  ) {
                                # si el Intervalo entre parto existe.
                                $difdias = Carbon::parse($fpCelo)->diffInDays($fultParto);
                                $iparpc = $intentpart - $difdias;
                            } 

                            $iparpc = (($intentpart>0) and !($fpCelo==null)) ? $iparpc : null ;    

                            # Se actualiza la tabla de Sghprenhez = sghpro, por cada parto que se realiza 
                            $sghprodNuevo = new \App\Models\sghprenhez;

                                $sghprodNuevo->id_serie     = $serie->id;
                                $sghprodNuevo->serie        = $serie->serie;
                                $sghprodNuevo->tipo         = $tipoAnterior;

                                #Condicion de la madres
                                $sghprodNuevo->estado       = $condicion->nombre_condicion;
                                $sghprodNuevo->raza         = $raza->nombreraza;
                                $sghprodNuevo->idraza       = $raza->idraza;
                                
                                $sghprodNuevo->edad         = $serie->edad;
                                $sghprodNuevo->nservi       = $serie->nservi;
                                $sghprodNuevo->tipops       = $tipops;
                                $sghprodNuevo->pesps        = $pesops;
                                $sghprodNuevo->fecps        = $fechaPrimerServicio;
                                $sghprodNuevo->edadps       = $edadPservicio;

                                $sghprodNuevo->fecspr       = $fechasPr;
                                $sghprodNuevo->codtp        = $codtpajuela;
                                $sghprodNuevo->respi        = $nomi;
                                $sghprodNuevo->torotemp     = $torotemporada;

                                $sghprodNuevo->tipoap       = $serie->tipoanterior;
                                $sghprodNuevo->fecup        = $fultParto;
                                $sghprodNuevo->edadpp       = $edadPp;
                                $sghprodNuevo->fecpar       = $proceso->fecha; //La fecha en que nace la cria
                                
                                
                                # Datos del animal cría 1
                                
                                $sghprodNuevo->sexo         = $proceso->sexo1;
                                $sghprodNuevo->becer        = $proceso->cria1;
                                $sghprodNuevo->obspar       = $proceso->obser;
                                $sghprodNuevo->edobece      = $proceso->condi_naci;
                                $sghprodNuevo->razabe       = $proceso->raza_crias;
                                $sghprodNuevo->pesoib       = $proceso->peso_nac1;

                                $sghprodNuevo->marcabec1 = $marca;
                          
                                # Datos del animal cria 2
                                $sghprodNuevo->obsernm1      = $proceso->obser_muerte;
                                $sghprodNuevo->causanm1      = $proceso->causa;
                                $sghprodNuevo->marcabec2     = $marca2;
                                        
                                #Verificamos si viene el padre es pajuela o torotemporada.
                            
                                $codpadre = (!$codtpajuela==null) ? $codtpajuela : $torotemporada ;


                                if (($codtpajuela==null) and ($torotemporada==null)) {
                                    $codpadre = null; //Se desconoce el valor del codigo del padre; 
                                }

                                $sghprodNuevo->codp          = $codpadre;
                                $sghprodNuevo->razapadre     = $razapadre;
                                $sghprodNuevo->nombrepadre   = $nombrepadre;
                                $sghprodNuevo->tipopadre     = $tipopadre;
                                $sghprodNuevo->fechanacpadre = $fechanacpadre;

                                $sghprodNuevo->espajuela     = $espajuela;

                                $sghprodNuevo->fecas         = $fechaAproxSecado;

                                $sghprodNuevo->ncelos        = $nroCelos;
                                $sghprodNuevo->fecpc         = $fpCelo;
                                $sghprodNuevo->edadpc        = $edadpc;
                                $sghprodNuevo->fecuc         = $fuc;

                                $sghprodNuevo->ientcel       = $ientcelos;
                                $sghprodNuevo->iserv         = $intEntreServ;
                                $sghprodNuevo->ientpar       = $intentpart; 

                                $sghprodNuevo->iparps        = $iparpc;
                                $sghprodNuevo->iparpc        = $iparpc; 

                                $sghprodNuevo->id_temp_repr = $tempid; //Se guarda la temporada de reproduccion.
                                $sghprodNuevo->nciclo       = $idCiclo;
                                $sghprodNuevo->id_finca     = $id_finca;

                            $sghprodNuevo->save(); 

                            # Fin de Actualización Tabla de sghprenez = sghprod
            
                            $fecsistema = Carbon::now(); 
                    
                            # Como se trata de un parto nuevo vivo, la tipologia viene por calcualda asi
                            $tipologiaPartoNuevo = DB::table('sgtipologias')
                                ->where([
                                        ['edad','=', 0], //hadcode, ya que es un animal que no tiene edad
                                        ['sexo','=',$proceso->sexo1],
                                        ['peso','<=',$proceso->peso_nac1],
                                        ['destetado','=',0],
                                        ['id_especie',$especie_finca],
                                        ]) 
                                ->get();

                            foreach ($tipologiaPartoNuevo as $key) {
                          
                                $idtipoPartNuevo    = $key->id_tipologia;
                                $nombreTipo         = $key->nombre_tipologia;
                            }

                            # Se actualiza el manejo de Vientre
                            $mv1Nuevo = new \App\Models\sgmv1;

                                $mv1Nuevo->id_serie     = $serie->id;
                                $mv1Nuevo->codmadre     = $serie->serie;
                                $mv1Nuevo->serie_hijo   = $proceso->cria1;
                                $mv1Nuevo->codpadre     = $codpadre;

                                $mv1Nuevo->tipologia    = $nombreTipo;
                                $mv1Nuevo->id_tipo      = $idtipoPartNuevo;

                                $mv1Nuevo->caso         = $caso;
                                $mv1Nuevo->fecha        = $proceso->fecha;
                                $mv1Nuevo->fecs         = $fecsistema;

                                $mv1Nuevo->id_finca     = $id_finca;

                            $mv1Nuevo->save();


                            # Segunda Cria muerta mv1
                            # Se actualiza la tabla mv1 manejo de vientre para cría muerta                 
                            $mv1Nuevo = new \App\Models\sgmv1;
                            
                                $mv1Nuevo->id_serie = $serie->id;
                                $mv1Nuevo->codmadre = $serie->serie;
                                $mv1Nuevo->caso     = $casoM;
                                $mv1Nuevo->fecha    = $proceso->fecha;
                                $mv1Nuevo->fecs     = $fecsistema;
                                $mv1Nuevo->id_finca = $id_finca;

                            $mv1Nuevo->save();


                            # Aqui Actualizamos la tabla datos de Vida Solo faltaria sacar las 
                            
                            $datosDeVidaNuevo = new \App\Models\sgdatosvida;

                                $datosDeVidaNuevo->id_serie     = $serie->id;
                                $datosDeVidaNuevo->seriem       = $serie->serie;
                                $datosDeVidaNuevo->fecha        = $proceso->fecha;
                                $datosDeVidaNuevo->caso         = $caso;
                                $datosDeVidaNuevo->nservicios   = $serie->nservi;
                                $datosDeVidaNuevo->pesps        = $pesops;
                                $datosDeVidaNuevo->edadps       = $edadPservicio;

                                $datosDeVidaNuevo->codp         = $codpadre;
                                $datosDeVidaNuevo->edadpp       = $edadPp;

                                $datosDeVidaNuevo->serieh       = $proceso->cria1;
                                $datosDeVidaNuevo->pespih       = $proceso->peso_nac1;

                                #$retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                                
                                $datosDeVidaNuevo->diapr        = $dP;
                                $datosDeVidaNuevo->ncelos       = $nroCelos;
                                $datosDeVidaNuevo->edadpc       = $edadpc;

                                $datosDeVidaNuevo->fecas        = $fechaAproxSecado;

                                $datosDeVidaNuevo->ientpar      = $intentpart; 
                                $datosDeVidaNuevo->ientcel      = $ientcelos;
                                $datosDeVidaNuevo->iserv        = $intEntreServ;
                                $datosDeVidaNuevo->iee          = $ieeDifDias; # Mejorar

                                $datosDeVidaNuevo->id_finca     = $id_finca;

                            $datosDeVidaNuevo->save();
                            
                            
                            # Actualizamos nuevamente la tabla Datos de Vida para la cria 2
                            
                            $datosDeVidaNuevo2 = new \App\Models\sgdatosvida;

                                $datosDeVidaNuevo2->id_serie    = $serie->id;
                                $datosDeVidaNuevo2->seriem      = $serie->serie;
                                $datosDeVidaNuevo2->fecha       = $proceso->fecha;
                                $datosDeVidaNuevo2->caso        = $casoM;
                                $datosDeVidaNuevo2->nservicios  = $serie->nservi;
                                $datosDeVidaNuevo2->pesps       = $pesops;
                                $datosDeVidaNuevo2->edadps      = $edadPservicio;
                                $datosDeVidaNuevo2->codp        = $codpadre;
                                $datosDeVidaNuevo2->edadpp      = $edadPp;

                               # $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                                            
                                $datosDeVidaNuevo2->diapr       = $dP;
                                $datosDeVidaNuevo2->ncelos      = $nroCelos;
                                $datosDeVidaNuevo2->edadpc      = $edadpc;

                                $datosDeVidaNuevo2->fecas       = $fechaAproxSecado;

                                $datosDeVidaNuevo2->ientpar     = $intentpart; 
                                $datosDeVidaNuevo2->ientcel     = $ientcelos;
                                $datosDeVidaNuevo2->iserv       = $intEntreServ;
                                $datosDeVidaNuevo2->iee         = $ieeDifDias; # Mejorar

                                $datosDeVidaNuevo2->id_finca    = $id_finca;

                            $datosDeVidaNuevo2->save();

                             # Aqui se debe actualizar la tabla sganims codmadre cuando se realiza el parto
                            
                            $partoRegistro = DB::table('sganims')
                                    ->where([
                                            ['id_finca','=', $id_finca],
                                            ['id','=',$serie->id],
                                        ])
                                    ->update([
                                            'nparto'         => $countparto,
                                            'fecup'          => $fultParto,
                                            'tipo'           => $nuevaTipologiaName,
                                            'id_tipologia'   => $idTipologiaNueva,
                                            'tipoanterior'   => $tipoAnterior,
                                            #Actualizamos los parametros tipologicos.
                                            'prenada'        => $prenhada,
                                            'parida'         => $paridaVtr,
                                            'tienecria'      => $tienecria,
                                            'criaviva'       => $criaViva,
                                            'ordenho'        => $ordeNho,
                                            'detectacelo'    => $detectaCelo,
                                            'updated_at'     => $timesTamps
                                            ]);
            
                            # Sacamos la Tipologia inicial
              
                            $tipoPartoNuevo = DB::table('sgtipologias')
                                    ->where([
                                            ['sexo','=',$proceso->sexo1],
                                            ['edad','=',0],
                                            ['peso','<=',$proceso->peso_nac1],
                                            ['id_especie', $especie_finca],
                                            ])
                                    ->get();

                            foreach ($tipoPartoNuevo as $key) {
                                $nombreTipo     = $key->nombre_tipologia;
                                $idTipo     = $key->id_tipologia;
                                $destetado  = $key->destetado;
                                #Sacamos los parametros tipologicos.
                                $nroMonta   = $key->nro_monta;
                                $prenada    = $key->prenada; 
                                $parida     = $key->parida; 
                                $tieneCria  = $key->tienecria; 
                                $criaViva   = $key->criaviva;
                                $ordenho    = $key->ordenho;
                                $detectaCelo    = $key->detectacelo;  
                            }

                            # Sacamos la Raza

                            $razaPartoNuevo = DB::table('sgrazas')
                                ->where([
                                        ['nombreraza','=',$proceso->raza_crias],
                                        ['id_especie', $especie_finca],
                                        ])        
                                ->get();
                        
                            foreach ($razaPartoNuevo as $key) {
                                $idraza = $key->idraza;     
                            }

                            $condPartoNuevo = DB::table('sgcondicioncorporals')
                                    ->where('nombre_condicion','=',$proceso->condi_corp1)
                                    ->get();    

                            foreach ($condPartoNuevo as $key ) {
                                $idcondicion = $key->id_condicion;      
                            }   

                            # Por ultimo Creamos la Ficha de Ganado para la Cria 1
                                        
                            $nuevaSerieParto = new \App\Models\sganim;

                                $nuevaSerieParto->serie       = $proceso->cria1;
                                $nuevaSerieParto->chipt_id    = $proceso->cria_chipt1;
                                $nuevaSerieParto->sexo        = $proceso->sexo1;
                                $nuevaSerieParto->nombrelote  = $proceso->lote;
                                $nuevaSerieParto->codmadre    = $serie->serie; # Es la Serie que pario
                                $nuevaSerieParto->codpadre    = $torotemporada;
                                $nuevaSerieParto->espajuela   = $espajuela; 
                                $nuevaSerieParto->pajuela     = $codtpajuela;

                                $nuevaSerieParto->fnac        = $proceso->fecha;
                                $nuevaSerieParto->fecr        = $proceso->fecha;
                                $nuevaSerieParto->motivo      = null; 
                                $nuevaSerieParto->status      = 1; #Activo
                                $nuevaSerieParto->tipo        = $nombreTipo;
                                $nuevaSerieParto->color_pelaje  = $proceso->color_pelaje1; 
                                $nuevaSerieParto->observa       = $proceso->obser;
                                $nuevaSerieParto->procede       = $finca->nombre;

                                $nuevaSerieParto->pesoi         = $proceso->peso_nac1;
                                $nuevaSerieParto->pesoactual    = $proceso->peso_nac1;
                                
                                $nuevaSerieParto->fulpes        = $proceso->fecha;
                                
                                $nuevaSerieParto->destatado     = $destetado;
                                $nuevaSerieParto->edad          = "0-0"; #hardcode.
                                $nuevaSerieParto->id_tipologia  = $idTipo;
                                $nuevaSerieParto->idraza        = $idraza;
                                $nuevaSerieParto->id_condicion  = $idcondicion;
                                $nuevaSerieParto->lnaci         = $serie->nombrelote;
                                
                                #Parametros tipologicos 
                                $nuevaSerieParto->nro_monta     = $nroMonta;
                                $nuevaSerieParto->prenada       = $prenada; 
                                $nuevaSerieParto->parida        = $parida; 
                                $nuevaSerieParto->tienecria     = $tieneCria;
                                $nuevaSerieParto->criaviva      = $criaViva;
                                $nuevaSerieParto->ordenho       = $ordenho;
                                $nuevaSerieParto->detectacelo   = $detectaCelo;  
                                $nuevaSerieParto->id_finca      = $id_finca;
                                $nuevaSerieParto->data          = $data;

                            $nuevaSerieParto->save();


                        }  # /End. If


                        # Muerto | Vivo
                        if ($proceso->condi_naci=="0" && $proceso->condi_naci2=="1") {

                           # Aquí colocamos la Marca Vi para clasificar que ha nacido vivo y Mu que
                            # ha nacido muerto
                            $marca = "Vi";   // hardcod
                            $marca2 = "Mu";      // hardcod

                            
                            # Es importante buscar la tipología actual que es la misma que tiene antes del parto.
                            $tipoActual = $serie->tipo;

                            # 2-> Guardamos en la tabla de partos los registros del form. 
              
                            $caso = "PART M"; //hardcod
                            $casoM = "PART M. NAC. M"; //hardcoe

                            $partoNuevo = new \App\Models\sgparto;

                                $partoNuevo->id_serie   = $serie->id;
                                $partoNuevo->serie      = $serie->serie;
                                $partoNuevo->tipo       = null;
                                $partoNuevo->estado     = $condicion->nombre_condicion;
                                $partoNuevo->edad       = $serie->edad;
                                $partoNuevo->tipoap     = $tipoActual;
                                $partoNuevo->fecup      = $request->fecup;

                                # Comienza los datos de la Cría 2 #
                                $partoNuevo->fecpar         = $proceso->fecha;
                                $partoNuevo->sexo1          = $proceso->sexo2;
                                $partoNuevo->becer1         = $proceso->cria2;
                                $partoNuevo->lotebecerro1   = $proceso->lote;
                                $partoNuevo->obspar1        = $proceso->obser;
                                $partoNuevo->edobece1       = $proceso->condi_corp2;
                                $partoNuevo->razabe         = $proceso->raza_crias;
                                $partoNuevo->pesoib1        = $proceso->peso_nac2;
                                    
                                $partoNuevo->marcabec2      = $marca;
                                $partoNuevo->color_pelaje1  = $proceso->color_pelaje2;

                                # Comienza los datos de la Cría 1 #

                                $partoNuevo->causanm   = $proceso->causa;
                                $partoNuevo->obsernm   = $proceso->obser_muerte;
                                $partoNuevo->marcabec1  = $marca2;

                                $partoNuevo->ientpar    = $ierp;
                                $partoNuevo->id_ciclo    = $idCiclo;
                                $partoNuevo->id_finca    = $id_finca;
                                $partoNuevo->estemporada = $estemporada;
                                $partoNuevo->tempid      = $tempid;
                                $partoNuevo->data        = $data;
                            try{

                            $partoNuevo-> save();
                                #Se Cambian los parametros tipologicos para cambio e tipologia
                                $pario          = 1;  
                                $tienesucria    = 1;
                                $crianacioviva  = 1; 
                                $prenez         = 0;    
                            }catch (\Illuminate\Database\QueryException $e){
                                #Se devuelven los cambios en caso de haber un error.
                                $pario          = 0;  
                                $tienesucria    = 0;
                                $crianacioviva  = 0; 
                                $prenez         = 1;
                                return back()->with('mensaje', 'error');
                            }  

                            $countparto =  DB::table('sgpartos')
                                ->whereDate('fecpar','=',$proceso->fecha)
                                ->where([
                                        ['id_finca','=', $id_finca],
                                        ['id_ciclo','=', $idCiclo],
                                        ])
                                ->count(); 

                            $nroparto = DB::table('sghistoricotemprepros')
                                ->whereDate('fecharegistro','=',$proceso->fecha)
                                    ->where([
                                            ['id_finca','=', $id_finca],
                                            ['id_ciclo','=', $idCiclo],
                                            ])
                                ->update([
                                         'nropart'=>$countparto,
                                         'updated_at'=>$timesTamps  
                                         ]);  

                            #Buscamos la tipologia actual 
                            $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$serie->id_tipologia)->get();
                                    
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

                            # Actualizamos la tipologia #
                            
                            # 1.- Obtenemos la tipologia anterior
                            $tipoAnterior   = $tipologiaName;
                            $nroMonta       = $serie->nro_monta;

                            # Actualizamos si se efectua el parto.
                            $tipologia= DB::table('sgtipologias')
                                ->where([

                                        ['destetado','=',$destetado],
                                        ['sexo','=',$sexo],
                                        ['nro_monta','<=',$nroMonta],
                                        ['prenada','=',$prenez],
                                        ['parida','=',$pario],
                                        ['tienecria','=',$tienesucria],
                                        ['criaviva','=',$crianacioviva],
                                        ['ordenho','=',$ordenho],
                                        ['detectacelo','=',$detectacelo],
                                        ['id_especie','=', $especie_finca],
                                        ])
                                ->get();

                            foreach ($tipologia as $key ) {
                                $tipologiaName  = $key->nombre_tipologia;
                                $idtipo         = $key->id_tipologia;
                                $prenada        = $key->prenada;
                                $paridaVtr      = $key->parida;
                                $tcria          = $key->tienecria;
                                $criav          = $key->criaviva;
                                $ordenho        = $key->ordenho;
                                $detectacelo    = $key->detectacelo;
                            }

                            $idTipologiaNueva   = $idtipo;
                            $nuevaTipologiaName = $tipologiaName;
                            $prenhada           = $prenada;
                            $paridaVtr          = $paridaVtr;
                            $tienecria          = $tcria;
                            $criaViva           = $criav;
                            $ordeNho            = $ordenho;
                            $detectaCelo        = $detectacelo;
                
                            # Actualizamos el campo tipo con la tipologia final
                        
                            $tipologiaParto = DB::table('sgpartos')
                                    ->where([
                                            ['id_finca','=',$id_finca],
                                            ['id_ciclo','=',$idCiclo],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->update([
                                                'tipo'          =>$nuevaTipologiaName,
                                                'updated_at'    =>$timesTamps  
                                             ]);        
                            # Buscamos la fecha del primer servicio
                            $servicio = DB::table('sgservs')
                                    ->select(DB::raw('MIN(fecha) as fpserv'))
                                        ->where([
                                                ['id_serie','=',$serie->id],
                                                ['id_finca','=',$id_finca],
                                                ])
                                        ->get();
                           
                            # Si tenemos registros buscamos la fecha del primer servicio
                            if ($servicio->count()>0) {
                                #Si existe el servicio buscamo la fecha del primer servicio.
                                foreach ($servicio as $key) {
                                    $fechaPrimerServicio = $key->fpserv;    
                                }
                            } 
                            
                            $fechaPrimerServicio = ($servicio->count()>0) ? $fechaPrimerServicio : null ; 

                            $tipoPrimerServicio = DB::table('sgservs')
                                    ->whereDate('fecha','=',$fechaPrimerServicio)
                                    ->where([
                                            ['id_serie','=',$serie->id],
                                            ['id_finca','=',$id_finca],
                                            ])
                                    ->get();

                            if ($tipoPrimerServicio->count()>0) {
                                
                                foreach ($tipoPrimerServicio as $key) {
                                    $id_tipologia    = $key->id_tipologia;
                                    $pesops          = $key->peso;      
                                }
                                $tipologia = \App\Models\sgtipologia::findOrFail($id_tipologia);
                            } 

                            $tipops = ($tipoPrimerServicio->count()>0) ? $tipologia->nombre_tipologia : null ;
                            $pesops = ($tipoPrimerServicio->count()>0) ? $pesops : null ;

                            $servicioPrimerPrenez = DB::table('sgprenhez_historicos')
                                    ->select(DB::raw('MIN(fecser) as fespr'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ['toropaj','<>',null],
                                            ])
                                    ->orWhere('torotemp','<>',null)
                                    ->get();  
                           

                            if ( $servicioPrimerPrenez->count()>0) {
                                #Si existe, obtenemos fecha de primer servicio 
                                foreach ($servicioPrimerPrenez as $key) {
                                    $fechasPr = $key->fespr; 
                                }
                            }
                            
                            $fechasPr = ($servicioPrimerPrenez->count()>0) ? $fechasPr : null ;

                            #Con los valores anteriores identificamos la pajuela si existe, para obtener su informacion
                            $pajuela = DB::table('sgpajus')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['serie','=',$toropaj],
                                        ])
                                ->get();

                            # Si la pajuela existe ubicamos sus datos como id, raza, fech nac. Nombre Padre 
                            if ($pajuela->count()>0) {
                                #Como la pajuela existe entonces marcamos a verdadero que se trata de una pajuela
                                foreach ($pajuela as $key) {
                                    $idpaju      = $key->id;
                                    $razapaju    = $key->nombreraza;
                                    $fechanac    = $key->fnac;
                                    $nombrepa    = $key->nomb; 
                                }
                            } 

                            $nombrepadre    = ($pajuela->count()>0) ? $nombrepa :null ;
                            $razapadre      = ($pajuela->count()>0) ? $razapaju :null ;
                            $fechanacpadre  = ($pajuela->count()>0) ? $fechanac :null ;
                            $idpaju         = ($pajuela->count()>0) ? $idpaju :null ;
                            $espajuela      = ($pajuela->count()>0) ? 1 : 0 ;

                            # Ubicamos la informacion, Si es Toro en caso de existir la Preñez Historico                
                            $toroPadrote = DB::table('sganims')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['serie','=',$torotemp],
                                        ])
                                ->get();

         
                            # Verificamos que el $torotemp exista
                            if ($toroPadrote->count()>0) {
                                
                                foreach ($toroPadrote as $key) {
                                    $razatoro       = $key->idraza;
                                    $idtipo         = $key->id_tipologia;
                                    $fecnacPadre    = $key->fnac;
                                }
                            
                                $raza       = \App\Models\sgraza::findOrFail($razatoro);
                                $tipotoro   = \App\Models\sgtipologia::findOrFail($idtipo);
                            } 

                            $razapadre = ($toroPadrote->count()>0) ? $raza->nombreraza : null ;
                            $tipopadre = ($toroPadrote->count()>0) ? $tipotoro->nombre_tipologia : null ;
                            $fechanacpadre = ($toroPadrote->count()>0) ? $fecnacPadre : null ;

                            #Actualizamos las variables si proviene de Pajuela o Toro.
                            $codtpajuela    = $toropaj;
                            $nomi           = $nomi;
                            $torotemporada  = $torotemp;
                            $razapadre      = $razapadre;
                            $tipopadre      = $tipopadre;
                            $fechanacpadre  = $fechanacpadre;
                           
                            # Ubicamos el primer servicio
                            $primerServicio = DB::table('sgservs')
                                ->select(DB::raw('MIN(fecha) as fpservicio'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();
                            
                            # Comprueba que el Primer servicio exista para darnos la edad sino pasa a null.
                            if ( $primerServicio->count()>0 ) {
                                foreach ($primerServicio as $key) {
                                    $fecha = $key->fpservicio;
                                }
                            } 
                            
                            $fecha = ($primerServicio->count()>0 ) ? $fecha : null ;


                            # Ubicamosla Edad primer servicio
                            $edadPrimerServicio = DB::table('sgservs')
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->whereDate('fecha','=', $fecha)
                                    ->get();        

                            if ($edadPrimerServicio->count()>0) {
                                    foreach ($edadPrimerServicio as $key ) {
                                        $edadPservicio = $key->edad;
                                    }
                            } 

                            $edadPservicio =  ($edadPrimerServicio->count()>0) ? $edadPservicio : null ;

                            # Ubicamos la fecha del Primer parto
                            $fechaPrimerParto = DB::table('sgpartos')
                                    ->select(DB::raw('MIN(fecpar) as fprimerParto'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->get(); 

                            if ($fechaPrimerParto->count()>0) {
                                foreach ($fechaPrimerParto as $key) {
                                $fpParto = $key->fprimerParto; 
                                }               
                            }    

                            $fpParto = ($fechaPrimerParto->count()>0) ? $fpParto : null ;

                            # La edad del primer Parto
                            $edadPrimerParto = DB::table('sgpartos')
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ['fecpar','=',$fpParto],
                                            ])
                                    ->get();
        
                            if ($edadPrimerParto->count()>0) {
                                
                                foreach ($edadPrimerParto as $key ) {
                                    $edadPp = $key->edad; 
                                }
                            } 
                            
                            $edadPp = ($edadPrimerParto->count()>0) ? $edadPp : null ;

                            $celos = DB::table('sgcelos')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();

                            $nroCelos = $celos->count();    
                      
                            $fechaPrimerCelo = DB::table('sgcelos')
                                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                                ->where([
                                    ['id_finca','=',$id_finca],
                                    ['id_ciclo','=',$idCiclo],
                                    ['id_serie','=',$serie->id],
                                    ])
                                ->get(); 
                    
                        
                            if ($fechaPrimerCelo->count()>0) {

                                foreach ($fechaPrimerCelo as $key) {
                                    $fPrimerCelo = $key->fecPrimerCelo;
                                }

                                $fpCelo     =  ($fechaPrimerCelo->count()>0) ? $fPrimerCelo : null; 
                                $year       = Carbon::parse($serie->fnac)->diffInYears($fpCelo);
                                $dt         = $year*12; 
                                $months     = Carbon::parse($serie->fnac)->diffInMonths($fpCelo) - $dt;
                                $edadpc     = $year."-".$months;
                            } 

                            $fechaUltimoCelo = DB::table('sgcelos')
                                ->select(DB::raw('MAX(fechr) as fecUltimoCelo'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get(); 
            
                            if ( $fechaUltimoCelo->count()>0 ) {
                                foreach ($fechaUltimoCelo as $key) {
                                    $fuCelo = $key->fecUltimoCelo;
                                }
                            } 

                            $fuc = ($fechaUltimoCelo->count()>0) ? $fuCelo: null ;

                            # Con ultimo celo buscamos el ultimo Intervalo de Celo registrado.
                            $ultimoCelo = DB::table('sgcelos')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fechr','=',$fuc)
                                ->get(); 

                     
                            if ( ($ultimoCelo->count()>0) ) {
                                foreach ($ultimoCelo as $key ) {
                                        $ientcel = $key->dias; 
                                }   
                            }   
            
                            $ientcelos = ($ultimoCelo->count()>0) ? $ientcel :null ;    
                            # Ubicamos el ultimo servicio
            
                            $ultServicio = DB::table('sgservs')
                                ->select(DB::raw('MAX(fecha) as fultservicio'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();
                               
                            
                            if ($ultServicio->count()>0) {       
                                foreach ($ultServicio as $key) {
                                    $fUltserv = $key->fultservicio;
                                }
                            } 
                            
                            $fUltserv = ($ultServicio->count()>0) ? $fUltserv : null ;

                            # Ubicamosla iserv del ultimo servicio
                            $intServicio = DB::table('sgservs')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fecha','=', $fUltserv)
                                ->get();        
            
                            if ($intServicio->count()>0 ) {
                            
                                foreach ($intServicio as $key ) {
                                    $intEntreServ = $key->iers; 
                                }   

                            } 
            
                            $intEntreServ = ($intServicio->count()>0) ? $intEntreServ : null ;
            
                            $prenezActual = DB::table('sgprenhezs')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get(); 
                            
                            
                            if ($prenezActual->count()>0) {

                                foreach ($prenezActual as $key ) {
                                    # Obtenemos la informacion de prenez para este caso utilizaremos la fecas
                                    $fechaAproxSecado = $key->fecas; 
                                }   
                            
                            } 
                            $fechaAproxSecado = ($prenezActual->count()>0) ? $fechaAproxSecado : null; 

                            $fechaUltimoParto = DB::table('sgpartos')
                                    ->select(DB::raw('MAX(fecpar) as fultParto'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->get();  
                                                 
                            if ($fechaUltimoParto->count()>0 ) {

                                foreach ($fechaUltimoParto as $key) {
                                    $fultParto = $key->fultParto; 
                                }   
                            } 

                            $fultParto = ($fechaUltimoParto->count()>0) ? $fultParto : null ;

                            $intervaloEntreParto =  DB::table('sgpartos')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fecpar','=',$fultParto)
                                ->get();                        
            
                            if ($intervaloEntreParto->count()>0) {
                                foreach ($intervaloEntreParto as $key) {
                                    $intentpart = $key->ientpar; 
                                }                            
                            } 
            
                            $intentpart = ($intervaloEntreParto->count()>0) ? $intentpart : null ;

                            # Con esto calculamos los valores IPARPC e IPARPS
                            if ( ($intentpart>0) and !($fpCelo==null)  ) {
                                # si el Intervalo entre parto existe.
                                $difdias = Carbon::parse($fpCelo)->diffInDays($fultParto);
                                $iparpc = $intentpart - $difdias;
                            } 

                            $iparpc = (($intentpart>0) and !($fpCelo==null)) ? $iparpc : null ;    



                            # Se actualiza la tabla de Sghprenhez = sghpro, por cada parto que se realiza 
                            $sghprodNuevo = new \App\Models\sghprenhez;

                                $sghprodNuevo->id_serie     = $serie->id;
                                $sghprodNuevo->serie        = $serie->serie;
                                $sghprodNuevo->tipo         = $tipoAnterior;

                                #Condicion de la madres
                                $sghprodNuevo->estado       = $condicion->nombre_condicion;
                                $sghprodNuevo->raza         = $raza->nombreraza;
                                $sghprodNuevo->idraza       = $raza->idraza;
                                
                                $sghprodNuevo->edad         = $serie->edad;
                                $sghprodNuevo->nservi       = $serie->nservi;
                                $sghprodNuevo->tipops       = $tipops;
                                $sghprodNuevo->pesps        = $pesops;
                                $sghprodNuevo->fecps        = $fechaPrimerServicio;
                                $sghprodNuevo->edadps       = $edadPservicio;

                                $sghprodNuevo->fecspr       = $fechasPr;
                                $sghprodNuevo->codtp        = $codtpajuela;
                                $sghprodNuevo->respi        = $nomi;
                                $sghprodNuevo->torotemp     = $torotemporada;

                                $sghprodNuevo->tipoap       = $serie->tipoanterior;
                                $sghprodNuevo->fecup        = $fultParto;
                                $sghprodNuevo->edadpp       = $edadPp;
                                $sghprodNuevo->fecpar       = $proceso->fecha; //La fecha en que nace la cria
                                
                                
                                # Datos del animal cría 2
                                
                                $sghprodNuevo->sexo1         = $proceso->sexo2;
                                $sghprodNuevo->becer1        = $proceso->cria2;
                                $sghprodNuevo->obsebec1      = $proceso->obser2;
                                $sghprodNuevo->edobece1      = $proceso->condi_naci2;
                                $sghprodNuevo->razabe        = $proceso->raza_crias;
                                $sghprodNuevo->pesoib1       = $proceso->peso_nac2;

                                $sghprodNuevo->marcabec2     = $marca;
                          
                                # Datos del animal cria 1
                                $sghprodNuevo->obsernm      = $proceso->obser_muerte;
                                $sghprodNuevo->causanm      = $proceso->causa;
                                $sghprodNuevo->marcabec1    = $marca2;
                                        
                                #Verificamos si viene el padre es pajuela o torotemporada.
                            
                                $codpadre = (!$codtpajuela==null) ? $codtpajuela : $torotemporada ;


                                if (($codtpajuela==null) and ($torotemporada==null)) {
                                    $codpadre = null; //Se desconoce el valor del codigo del padre; 
                                }

                                $sghprodNuevo->codp          = $codpadre;
                                $sghprodNuevo->razapadre     = $razapadre;
                                $sghprodNuevo->nombrepadre   = $nombrepadre;
                                $sghprodNuevo->tipopadre     = $tipopadre;
                                $sghprodNuevo->fechanacpadre = $fechanacpadre;

                                $sghprodNuevo->espajuela     = $espajuela;

                                $sghprodNuevo->fecas         = $fechaAproxSecado;

                                $sghprodNuevo->ncelos        = $nroCelos;
                                $sghprodNuevo->fecpc         = $fpCelo;
                                $sghprodNuevo->edadpc        = $edadpc;
                                $sghprodNuevo->fecuc         = $fuc;

                                $sghprodNuevo->ientcel       = $ientcelos;
                                $sghprodNuevo->iserv         = $intEntreServ;
                                $sghprodNuevo->ientpar       = $intentpart; 

                                $sghprodNuevo->iparps        = $iparpc;
                                $sghprodNuevo->iparpc        = $iparpc; 

                                $sghprodNuevo->id_temp_repr = $tempid; //Se guarda la temporada de reproduccion.
                                $sghprodNuevo->nciclo       = $idCiclo;
                                $sghprodNuevo->id_finca     = $id_finca;

                            $sghprodNuevo->save(); 

                            # Fin de Actualización Tabla de sghprenez = sghprod
                            
                            
                            $fecsistema = Carbon::now(); 
                    
                            # Como se trata de un parto nuevo vivo, la tipologia viene por calcualda asi
                            $tipologiaPartoNuevo = DB::table('sgtipologias')
                                ->where([
                                        ['edad','=', 0], //hadcode, ya que es un animal que no tiene edad
                                        ['sexo','=',$proceso->sexo2],
                                        ['peso','<=',$proceso->peso_nac2],
                                        ['destetado','=',0],
                                        ['id_especie',$especie_finca],
                                        ]) 
                                ->get();

                            foreach ($tipologiaPartoNuevo as $key) {
                          
                                $idtipoPartNuevo    = $key->id_tipologia;
                                $nombreTipo         = $key->nombre_tipologia;
                            }

                            # Se actualiza el manejo de Vientre
                            $mv1Nuevo = new \App\Models\sgmv1;

                                $mv1Nuevo->id_serie     = $serie->id;
                                $mv1Nuevo->codmadre     = $serie->serie;
                                $mv1Nuevo->serie_hijo   = $proceso->cria2;
                                $mv1Nuevo->codpadre     = $codpadre;

                                $mv1Nuevo->tipologia    = $nombreTipo;
                                $mv1Nuevo->id_tipo      = $idtipoPartNuevo;

                                $mv1Nuevo->caso         = $caso;
                                $mv1Nuevo->fecha        = $proceso->fecha;
                                $mv1Nuevo->fecs         = $fecsistema;

                                $mv1Nuevo->id_finca     = $id_finca;

                            $mv1Nuevo->save();

                           
                            # Segunda Cria muerta mv1
                            # Se actualiza la tabla mv1 manejo de vientre para cría muerta                 
                            $mv1Nuevo = new \App\Models\sgmv1;
                            
                                $mv1Nuevo->id_serie = $serie->id;
                                $mv1Nuevo->codmadre = $serie->serie;
                                $mv1Nuevo->caso     = $casoM;
                                $mv1Nuevo->fecha    = $proceso->fecha;
                                $mv1Nuevo->fecs     = $fecsistema;
                                $mv1Nuevo->id_finca = $id_finca;

                            $mv1Nuevo->save();



                            # Aqui Actualizamos la tabla datos de Vida Cria 2 
                            
                            $datosDeVidaNuevo = new \App\Models\sgdatosvida;

                                $datosDeVidaNuevo->id_serie     = $serie->id;
                                $datosDeVidaNuevo->seriem       = $serie->serie;
                                $datosDeVidaNuevo->fecha        = $proceso->fecha;
                                $datosDeVidaNuevo->caso         = $caso;
                                $datosDeVidaNuevo->nservicios   = $serie->nservi;
                                $datosDeVidaNuevo->pesps        = $pesops;
                                $datosDeVidaNuevo->edadps       = $edadPservicio;

                                $datosDeVidaNuevo->codp         = $codpadre;
                                $datosDeVidaNuevo->edadpp       = $edadPp;

                                $datosDeVidaNuevo->serieh       = $proceso->cria2;
                                $datosDeVidaNuevo->pespih       = $proceso->peso_nac2;

                                #$retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                                
                                $datosDeVidaNuevo->diapr        = $dP;
                                $datosDeVidaNuevo->ncelos       = $nroCelos;
                                $datosDeVidaNuevo->edadpc       = $edadpc;

                                $datosDeVidaNuevo->fecas        = $fechaAproxSecado;

                                $datosDeVidaNuevo->ientpar      = $intentpart; 
                                $datosDeVidaNuevo->ientcel      = $ientcelos;
                                $datosDeVidaNuevo->iserv        = $intEntreServ;
                                $datosDeVidaNuevo->iee          = $ieeDifDias; # Mejorar

                                $datosDeVidaNuevo->id_finca     = $id_finca;

                            $datosDeVidaNuevo->save();
                            
                            
                            # Actualizamos nuevamente la tabla Datos de Vida para la cria 1  Muerta
                            
                            $datosDeVidaNuevo2 = new \App\Models\sgdatosvida;

                                $datosDeVidaNuevo2->id_serie    = $serie->id;
                                $datosDeVidaNuevo2->seriem      = $serie->serie;
                                $datosDeVidaNuevo2->fecha       = $proceso->fecha;
                                $datosDeVidaNuevo2->caso        = $casoM;
                                $datosDeVidaNuevo2->nservicios  = $serie->nservi;
                                $datosDeVidaNuevo2->pesps       = $pesops;
                                $datosDeVidaNuevo2->edadps      = $edadPservicio;
                                $datosDeVidaNuevo2->codp        = $codpadre;
                                $datosDeVidaNuevo2->edadpp      = $edadPp;

                               # $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                                            
                                $datosDeVidaNuevo2->diapr       = $dP;
                                $datosDeVidaNuevo2->ncelos      = $nroCelos;
                                $datosDeVidaNuevo2->edadpc      = $edadpc;

                                $datosDeVidaNuevo2->fecas       = $fechaAproxSecado;

                                $datosDeVidaNuevo2->ientpar     = $intentpart; 
                                $datosDeVidaNuevo2->ientcel     = $ientcelos;
                                $datosDeVidaNuevo2->iserv       = $intEntreServ;
                                $datosDeVidaNuevo2->iee         = $ieeDifDias; # Mejorar

                                $datosDeVidaNuevo2->id_finca    = $id_finca;

                            $datosDeVidaNuevo2->save();

                            # Aqui se debe actualizar la tabla sganims codmadre cuando se realiza el parto
                            
                            $partoRegistro = DB::table('sganims')
                                    ->where([
                                            ['id_finca','=', $id_finca],
                                            ['id','=',$serie->id],
                                        ])
                                    ->update([
                                            'nparto'         => $countparto,
                                            'fecup'          => $fultParto,
                                            'tipo'           => $nuevaTipologiaName,
                                            'id_tipologia'   => $idTipologiaNueva,
                                            'tipoanterior'   => $tipoAnterior,
                                            #Actualizamos los parametros tipologicos.
                                            'prenada'        => $prenhada,
                                            'parida'         => $paridaVtr,
                                            'tienecria'      => $tienecria,
                                            'criaviva'       => $criaViva,
                                            'ordenho'        => $ordeNho,
                                            'detectacelo'    => $detectaCelo,
                                            'updated_at'     => $timesTamps
                                            ]);
            
                            # Sacamos la Tipologia inicial
              
                            $tipoPartoNuevo = DB::table('sgtipologias')
                                    ->where([
                                            ['sexo','=',$proceso->sexo2],
                                            ['edad','=',0],
                                            ['peso','<=',$proceso->peso_nac2],
                                            ['id_especie', $especie_finca],
                                            ])
                                    ->get();

                            foreach ($tipoPartoNuevo as $key) {
                                $nombreTipo     = $key->nombre_tipologia;
                                $idTipo     = $key->id_tipologia;
                                $destetado  = $key->destetado;
                                #Sacamos los parametros tipologicos.
                                $nroMonta   = $key->nro_monta;
                                $prenada    = $key->prenada; 
                                $parida     = $key->parida; 
                                $tieneCria  = $key->tienecria; 
                                $criaViva   = $key->criaviva;
                                $ordenho    = $key->ordenho;
                                $detectaCelo    = $key->detectacelo;  
                            }

                            # Sacamos la Raza

                            $razaPartoNuevo = DB::table('sgrazas')
                                ->where([
                                        ['nombreraza','=',$proceso->raza_crias],
                                        ['id_especie', $especie_finca],
                                        ])        
                                ->get();
                        
                            foreach ($razaPartoNuevo as $key) {
                                $idraza = $key->idraza;     
                            }

                            $condPartoNuevo = DB::table('sgcondicioncorporals')
                                    ->where('nombre_condicion','=',$proceso->condi_corp2)
                                    ->get();    

                            foreach ($condPartoNuevo as $key ) {
                                $idcondicion = $key->id_condicion;      
                            }   

                            # Por ultimo Creamos la Ficha de Ganado para la Cria 1
                                        
                            $nuevaSerieParto = new \App\Models\sganim;

                                $nuevaSerieParto->serie       = $proceso->cria2;
                                $nuevaSerieParto->chipt_id    = $proceso->cria_chipt2;
                                $nuevaSerieParto->sexo        = $proceso->sexo2;
                                $nuevaSerieParto->nombrelote  = $proceso->lote;
                                $nuevaSerieParto->codmadre    = $serie->serie; # Es la Serie que pario
                                $nuevaSerieParto->codpadre    = $torotemporada;
                                $nuevaSerieParto->espajuela   = $espajuela; 
                                $nuevaSerieParto->pajuela     = $codtpajuela;

                                $nuevaSerieParto->fnac        = $proceso->fecha;
                                $nuevaSerieParto->fecr        = $proceso->fecha;
                                $nuevaSerieParto->motivo      = null; 
                                $nuevaSerieParto->status      = 1; #Activo
                                $nuevaSerieParto->tipo        = $nombreTipo;
                                $nuevaSerieParto->color_pelaje  = $proceso->color_pelaje2; 
                                $nuevaSerieParto->observa       = $proceso->obser2;
                                $nuevaSerieParto->procede       = $finca->nombre;

                                $nuevaSerieParto->pesoi         = $proceso->peso_nac2;
                                $nuevaSerieParto->pesoactual    = $proceso->peso_nac2;
                                
                                $nuevaSerieParto->fulpes        = $proceso->fecha;
                                
                                $nuevaSerieParto->destatado     = $destetado;
                                $nuevaSerieParto->edad          = "0-0"; #hardcode.
                                $nuevaSerieParto->id_tipologia  = $idTipo;
                                $nuevaSerieParto->idraza        = $idraza;
                                $nuevaSerieParto->id_condicion  = $idcondicion;
                                $nuevaSerieParto->lnaci         = $serie->nombrelote;
                                
                                #Parametros tipologicos 
                                $nuevaSerieParto->nro_monta     = $nroMonta;
                                $nuevaSerieParto->prenada       = $prenada; 
                                $nuevaSerieParto->parida        = $parida; 
                                $nuevaSerieParto->tienecria     = $tieneCria;
                                $nuevaSerieParto->criaviva      = $criaViva;
                                $nuevaSerieParto->ordenho       = $ordenho;
                                $nuevaSerieParto->detectacelo   = $detectaCelo;  
                                $nuevaSerieParto->id_finca      = $id_finca;
                                $nuevaSerieParto->data          = $data;

                            $nuevaSerieParto->save();
                        }

                        # Muerto | Muerto
                        if ($proceso->condi_naci=="0" && $proceso->condi_naci2=="0") {

                            # Aquí colocamos la Marca Vi para clasificar que ha nacido vivo y Mu que
                            # ha nacido muerto
                            $marca  = "Mu";      // hardcod
                            $marca2 = "Mu";      // hardcod

                            $tipoActual = $serie->tipo;

                            # Guardamos en la tabla de partos los registros del form. 
                 
                            $caso = "PART M"; //hardcod
                            $casoM = "PART M NAC. M"; //hardcode

                             #Aqui solo guardamos el parto 
                            
                            $partoNuevo = new \App\Models\sgparto;

                                $partoNuevo->id_serie   = $serie->id;
                                $partoNuevo->serie      = $serie->serie;
                                $partoNuevo->tipo       = null;
                                $partoNuevo->estado     = $condicion->nombre_condicion;
                                $partoNuevo->edad       = $serie->edad;
                                $partoNuevo->tipoap     = $serie->tipo;
                                $partoNuevo->fecup      = $serie->fecup;

                                # Comienza los datos de la Cría 2 #
                                $partoNuevo->causanm1   = $proceso->causa;
                                $partoNuevo->obsernm1   = $proceso->obser_muerte;
                                $partoNuevo->marcabec2  = $marca2;
                                
                                # Comienza los datos de la Cría 1 #
                                $partoNuevo->razabe     = $proceso->raza_crias;
                                $partoNuevo->fecpar     = $proceso->fecha;
                                $partoNuevo->causanm    = $proceso->causa;
                                $partoNuevo->obsernm    = $request->obser_muerte;
                                
                                $partoNuevo->marcabec1  = $marca;
                                $partoNuevo->ientpar    = $ierp;
                                $partoNuevo->id_ciclo       = $idCiclo;
                                $partoNuevo->id_finca       = $id_finca;
                                $partoNuevo->data           = $data;
                                $partoNuevo->estemporada    = $estemporada;
                                $partoNuevo->tempid         = $tempid;

                                try{

                            $partoNuevo-> save();
                                        #Se Cambian los parametros tipologicos para cambio e tipologia
                                        $pario          = 1;  
                                        $tienesucria    = 1;
                                        $crianacioviva  = 0; 
                                        $prenez         = 0;    

                                }catch (\Illuminate\Database\QueryException $e){
                                        #Se devuelven los cambios en caso de haber un error.
                                        $pario          = 0;  
                                        $tienesucria    = 0;
                                        $crianacioviva  = 1; 
                                        $prenez         = 1;
                                        
                                        return back()->with('mensaje', 'error');
                                }             

                                $countparto =  DB::table('sgpartos')
                                ->whereDate('fecpar','=',$proceso->fecha)
                                ->where([
                                        ['id_finca','=', $id_finca],
                                        ['id_ciclo','=', $idCiclo],
                                        ])
                                ->count(); 

                            $nroparto = DB::table('sghistoricotemprepros')
                                ->whereDate('fecharegistro','=',$proceso->fecha)
                                    ->where([
                                            ['id_finca','=', $id_finca],
                                            ['id_ciclo','=', $idCiclo],
                                            ])
                                ->update([
                                         'nropart'=>$countparto,
                                         'updated_at'=>$timesTamps  
                                         ]);  

                            #Buscamos la tipologia actual 
                            $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$serie->id_tipologia)->get();
                                    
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

                            # Actualizamos la tipologia #
                            
                            # 1.- Obtenemos la tipologia anterior
                            $tipoAnterior   = $tipologiaName;
                            $nroMonta       = $serie->nro_monta;

                            # Actualizamos si se efectua el parto.
                            $tipologia= DB::table('sgtipologias')
                                ->where([

                                        ['destetado','=',$destetado],
                                        ['sexo','=',$sexo],
                                        ['nro_monta','<=',$nroMonta],
                                        ['prenada','=',$prenez],
                                        ['parida','=',$pario],
                                        ['tienecria','=',$tienesucria],
                                        ['criaviva','=',$crianacioviva],
                                        ['ordenho','=',$ordenho],
                                        ['detectacelo','=',$detectacelo],
                                        ['id_especie','=', $especie_finca],
                                        ])
                                ->get();

                            foreach ($tipologia as $key ) {
                                $tipologiaName  = $key->nombre_tipologia;
                                $idtipo         = $key->id_tipologia;
                                $prenada        = $key->prenada;
                                $paridaVtr      = $key->parida;
                                $tcria          = $key->tienecria;
                                $criav          = $key->criaviva;
                                $ordenho        = $key->ordenho;
                                $detectacelo    = $key->detectacelo;
                            }

                            $idTipologiaNueva   = $idtipo;
                            $nuevaTipologiaName = $tipologiaName;
                            $prenhada           = $prenada;
                            $paridaVtr          = $paridaVtr;
                            $tienecria          = $tcria;
                            $criaViva           = $criav;
                            $ordeNho            = $ordenho;
                            $detectaCelo        = $detectacelo;
                
                            # Actualizamos el campo tipo con la tipologia final
                        
                            $tipologiaParto = DB::table('sgpartos')
                                    ->where([
                                            ['id_finca','=',$id_finca],
                                            ['id_ciclo','=',$idCiclo],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->update([
                                                'tipo'          =>$nuevaTipologiaName,
                                                'updated_at'    =>$timesTamps  
                                             ]);        
                            # Buscamos la fecha del primer servicio
                            $servicio = DB::table('sgservs')
                                    ->select(DB::raw('MIN(fecha) as fpserv'))
                                        ->where([
                                                ['id_serie','=',$serie->id],
                                                ['id_finca','=',$id_finca],
                                                ])
                                        ->get();
                           
                            # Si tenemos registros buscamos la fecha del primer servicio
                            if ($servicio->count()>0) {
                                #Si existe el servicio buscamo la fecha del primer servicio.
                                foreach ($servicio as $key) {
                                    $fechaPrimerServicio = $key->fpserv;    
                                }
                            } 
                            
                            $fechaPrimerServicio = ($servicio->count()>0) ? $fechaPrimerServicio : null ; 

                            $tipoPrimerServicio = DB::table('sgservs')
                                    ->whereDate('fecha','=',$fechaPrimerServicio)
                                    ->where([
                                            ['id_serie','=',$serie->id],
                                            ['id_finca','=',$id_finca],
                                            ])
                                    ->get();

                            if ($tipoPrimerServicio->count()>0) {
                                
                                foreach ($tipoPrimerServicio as $key) {
                                    $id_tipologia    = $key->id_tipologia;
                                    $pesops          = $key->peso;      
                                }
                                $tipologia = \App\Models\sgtipologia::findOrFail($id_tipologia);
                            } 

                            $tipops = ($tipoPrimerServicio->count()>0) ? $tipologia->nombre_tipologia : null ;
                            $pesops = ($tipoPrimerServicio->count()>0) ? $pesops : null ;

                            $servicioPrimerPrenez = DB::table('sgprenhez_historicos')
                                    ->select(DB::raw('MIN(fecser) as fespr'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ['toropaj','<>',null],
                                            ])
                                    ->orWhere('torotemp','<>',null)
                                    ->get();  
                           

                            if ( $servicioPrimerPrenez->count()>0) {
                                #Si existe, obtenemos fecha de primer servicio 
                                foreach ($servicioPrimerPrenez as $key) {
                                    $fechasPr = $key->fespr; 
                                }
                            }
                            
                            $fechasPr = ($servicioPrimerPrenez->count()>0) ? $fechasPr : null ;

                            #Con los valores anteriores identificamos la pajuela si existe, para obtener su informacion
                            $pajuela = DB::table('sgpajus')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['serie','=',$toropaj],
                                        ])
                                ->get();

                            # Si la pajuela existe ubicamos sus datos como id, raza, fech nac. Nombre Padre 
                            if ($pajuela->count()>0) {
                                #Como la pajuela existe entonces marcamos a verdadero que se trata de una pajuela
                                foreach ($pajuela as $key) {
                                    $idpaju      = $key->id;
                                    $razapaju    = $key->nombreraza;
                                    $fechanac    = $key->fnac;
                                    $nombrepa    = $key->nomb; 
                                }
                            } 

                            $nombrepadre    = ($pajuela->count()>0) ? $nombrepa :null ;
                            $razapadre      = ($pajuela->count()>0) ? $razapaju :null ;
                            $fechanacpadre  = ($pajuela->count()>0) ? $fechanac :null ;
                            $idpaju         = ($pajuela->count()>0) ? $idpaju :null ;
                            $espajuela      = ($pajuela->count()>0) ? 1 : 0 ;

                            # Ubicamos la informacion, Si es Toro en caso de existir la Preñez Historico                
                            $toroPadrote = DB::table('sganims')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['serie','=',$torotemp],
                                        ])
                                ->get();

         
                            # Verificamos que el $torotemp exista
                            if ($toroPadrote->count()>0) {
                                
                                foreach ($toroPadrote as $key) {
                                    $razatoro       = $key->idraza;
                                    $idtipo         = $key->id_tipologia;
                                    $fecnacPadre    = $key->fnac;
                                }
                            
                                $raza       = \App\Models\sgraza::findOrFail($razatoro);
                                $tipotoro   = \App\Models\sgtipologia::findOrFail($idtipo);
                            } 

                            $razapadre = ($toroPadrote->count()>0) ? $raza->nombreraza : null ;
                            $tipopadre = ($toroPadrote->count()>0) ? $tipotoro->nombre_tipologia : null ;
                            $fechanacpadre = ($toroPadrote->count()>0) ? $fecnacPadre : null ;

                            #Actualizamos las variables si proviene de Pajuela o Toro.
                            $codtpajuela    = $toropaj;
                            $nomi           = $nomi;
                            $torotemporada  = $torotemp;
                            $razapadre      = $razapadre;
                            $tipopadre      = $tipopadre;
                            $fechanacpadre  = $fechanacpadre;
                           
                            # Ubicamos el primer servicio
                            $primerServicio = DB::table('sgservs')
                                ->select(DB::raw('MIN(fecha) as fpservicio'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();
                            
                            # Comprueba que el Primer servicio exista para darnos la edad sino pasa a null.
                            if ( $primerServicio->count()>0 ) {
                                foreach ($primerServicio as $key) {
                                    $fecha = $key->fpservicio;
                                }
                            } 
                            
                            $fecha = ($primerServicio->count()>0 ) ? $fecha : null ;


                            # Ubicamosla Edad primer servicio
                            $edadPrimerServicio = DB::table('sgservs')
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->whereDate('fecha','=', $fecha)
                                    ->get();        

                            if ($edadPrimerServicio->count()>0) {
                                    foreach ($edadPrimerServicio as $key ) {
                                        $edadPservicio = $key->edad;
                                    }
                            } 

                            $edadPservicio =  ($edadPrimerServicio->count()>0) ? $edadPservicio : null ;

                            # Ubicamos la fecha del Primer parto
                            $fechaPrimerParto = DB::table('sgpartos')
                                    ->select(DB::raw('MIN(fecpar) as fprimerParto'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->get(); 

                            if ($fechaPrimerParto->count()>0) {
                                foreach ($fechaPrimerParto as $key) {
                                $fpParto = $key->fprimerParto; 
                                }               
                            }    

                            $fpParto = ($fechaPrimerParto->count()>0) ? $fpParto : null ;

                            # La edad del primer Parto
                            $edadPrimerParto = DB::table('sgpartos')
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ['fecpar','=',$fpParto],
                                            ])
                                    ->get();
        
                            if ($edadPrimerParto->count()>0) {
                                
                                foreach ($edadPrimerParto as $key ) {
                                    $edadPp = $key->edad; 
                                }
                            } 
                            
                            $edadPp = ($edadPrimerParto->count()>0) ? $edadPp : null ;

                            $celos = DB::table('sgcelos')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();

                            $nroCelos = $celos->count();    
                      
                            $fechaPrimerCelo = DB::table('sgcelos')
                                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                                ->where([
                                    ['id_finca','=',$id_finca],
                                    ['id_ciclo','=',$idCiclo],
                                    ['id_serie','=',$serie->id],
                                    ])
                                ->get(); 
                    
                        
                            if ($fechaPrimerCelo->count()>0) {

                                foreach ($fechaPrimerCelo as $key) {
                                    $fPrimerCelo = $key->fecPrimerCelo;
                                }

                                $fpCelo     =  ($fechaPrimerCelo->count()>0) ? $fPrimerCelo : null; 
                                $year       = Carbon::parse($serie->fnac)->diffInYears($fpCelo);
                                $dt         = $year*12; 
                                $months     = Carbon::parse($serie->fnac)->diffInMonths($fpCelo) - $dt;
                                $edadpc     = $year."-".$months;
                            } 

                            $fechaUltimoCelo = DB::table('sgcelos')
                                ->select(DB::raw('MAX(fechr) as fecUltimoCelo'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get(); 
            
                            if ( $fechaUltimoCelo->count()>0 ) {
                                foreach ($fechaUltimoCelo as $key) {
                                    $fuCelo = $key->fecUltimoCelo;
                                }
                            } 

                            $fuc = ($fechaUltimoCelo->count()>0) ? $fuCelo: null ;

                            # Con ultimo celo buscamos el ultimo Intervalo de Celo registrado.
                            $ultimoCelo = DB::table('sgcelos')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fechr','=',$fuc)
                                ->get(); 

                     
                            if ( ($ultimoCelo->count()>0) ) {
                                foreach ($ultimoCelo as $key ) {
                                        $ientcel = $key->dias; 
                                }   
                            }   
            
                            $ientcelos = ($ultimoCelo->count()>0) ? $ientcel :null ;    
                            # Ubicamos el ultimo servicio
            
                            $ultServicio = DB::table('sgservs')
                                ->select(DB::raw('MAX(fecha) as fultservicio'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();
                               
                            
                            if ($ultServicio->count()>0) {       
                                foreach ($ultServicio as $key) {
                                    $fUltserv = $key->fultservicio;
                                }
                            } 
                            
                            $fUltserv = ($ultServicio->count()>0) ? $fUltserv : null ;

                            # Ubicamosla iserv del ultimo servicio
                            $intServicio = DB::table('sgservs')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fecha','=', $fUltserv)
                                ->get();        
            
                            if ($intServicio->count()>0 ) {
                            
                                foreach ($intServicio as $key ) {
                                    $intEntreServ = $key->iers; 
                                }   

                            } 
            
                            $intEntreServ = ($intServicio->count()>0) ? $intEntreServ : null ;
            
                            $prenezActual = DB::table('sgprenhezs')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get(); 
                            
                            
                            if ($prenezActual->count()>0) {

                                foreach ($prenezActual as $key ) {
                                    # Obtenemos la informacion de prenez para este caso utilizaremos la fecas
                                    $fechaAproxSecado = $key->fecas; 
                                }   
                            
                            } 
                            $fechaAproxSecado = ($prenezActual->count()>0) ? $fechaAproxSecado : null; 

                            $fechaUltimoParto = DB::table('sgpartos')
                                    ->select(DB::raw('MAX(fecpar) as fultParto'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->get();  
                                                 
                            if ($fechaUltimoParto->count()>0 ) {

                                foreach ($fechaUltimoParto as $key) {
                                    $fultParto = $key->fultParto; 
                                }   
                            } 

                            $fultParto = ($fechaUltimoParto->count()>0) ? $fultParto : null ;

                            $intervaloEntreParto =  DB::table('sgpartos')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fecpar','=',$fultParto)
                                ->get();                        
            
                            if ($intervaloEntreParto->count()>0) {
                                foreach ($intervaloEntreParto as $key) {
                                    $intentpart = $key->ientpar; 
                                }                            
                            } 
            
                            $intentpart = ($intervaloEntreParto->count()>0) ? $intentpart : null ;

                            # Con esto calculamos los valores IPARPC e IPARPS
                            if ( ($intentpart>0) and !($fpCelo==null)  ) {
                                # si el Intervalo entre parto existe.
                                $difdias = Carbon::parse($fpCelo)->diffInDays($fultParto);
                                $iparpc = $intentpart - $difdias;
                            } 

                            $iparpc = (($intentpart>0) and !($fpCelo==null)) ? $iparpc : null ;    
 

                            $sghprodNuevo = new \App\Models\sghprenhez;

                                $sghprodNuevo->id_serie     = $serie->id;
                                $sghprodNuevo->serie        = $serie->serie;
                                $sghprodNuevo->tipo         = $tipoAnterior;

                                #Condicion de la madres
                                $sghprodNuevo->estado       = $condicion->nombre_condicion;
                                $sghprodNuevo->raza         = $raza->nombreraza;
                                $sghprodNuevo->idraza       = $raza->idraza;
                                
                                $sghprodNuevo->edad         = $serie->edad;
                                $sghprodNuevo->nservi       = $serie->nservi;
                                $sghprodNuevo->tipops       = $tipops;
                                $sghprodNuevo->pesps        = $pesops;
                                $sghprodNuevo->fecps        = $fechaPrimerServicio;
                                $sghprodNuevo->edadps       = $edadPservicio;

                                $sghprodNuevo->fecspr       = $fechasPr;
                                $sghprodNuevo->codtp        = $codtpajuela;
                                $sghprodNuevo->respi        = $nomi;
                                $sghprodNuevo->torotemp     = $torotemporada;

                                $sghprodNuevo->tipoap       = $serie->tipoanterior;
                                $sghprodNuevo->fecup        = $fultParto;
                                $sghprodNuevo->edadpp       = $edadPp;
                                
                                
                                # Datos del animal cría 1 Merto
                                $sghprodNuevo->fecpar       = $proceso->fecha; //La fecha en que nace la cria
                                $sghprodNuevo->obsernm      = $proceso->obser_muerte;
                                $sghprodNuevo->causanm      = $proceso->causa;
                                $sghprodNuevo->marcabec1    = $marca2;
                                
                                
                                # Datos del animal cria 2 Muerto
                            
                                $sghprodNuevo->obsernm1     = $proceso->obser_muerte;
                                $sghprodNuevo->causanm1     = $proceso->causa;
                                $sghprodNuevo->marcabec1    = $marca2;
                                
                                #Verificamos si viene el padre es pajuela o torotemporada.

                                $codpadre = (!$codtpajuela==null) ? $codtpajuela : $torotemporada ;


                                if (($codtpajuela==null) and ($torotemporada==null)) {
                                    $codpadre = null; //Se desconoce el valor del codigo del padre; 
                                }

                                $sghprodNuevo->codp             = $codpadre;
                                $sghprodNuevo->razapadre        = $razapadre;
                                $sghprodNuevo->nombrepadre      = $nombrepadre;
                                $sghprodNuevo->tipopadre        = $tipopadre;
                                $sghprodNuevo->fechanacpadre    = $fechanacpadre;
                                
                                $sghprodNuevo->espajuela        = $espajuela;

                                $sghprodNuevo->fecas            = $fechaAproxSecado;

                                $sghprodNuevo->ncelos           = $nroCelos;
                                $sghprodNuevo->fecpc            = $fpCelo;
                                $sghprodNuevo->edadpc           = $edadpc;
                                $sghprodNuevo->fecuc            = $fuc;

                                $sghprodNuevo->ientcel          = $ientcelos;
                                $sghprodNuevo->iserv            = $intEntreServ;
                                $sghprodNuevo->ientpar          = $intentpart; 

                                $sghprodNuevo->iparps           = $iparpc;
                                $sghprodNuevo->iparpc           = $iparpc; 

                                $sghprodNuevo->id_temp_repr     = $tempid; //Se guarda la temporada de reproduccion.
                                $sghprodNuevo->nciclo           = $idCiclo;
                                $sghprodNuevo->id_finca         = $id_finca;

                            $sghprodNuevo->save(); 

                            
                            #  Fin de Actualización Tabla de sghprenez = sghprod
                            
                            $fecsistema = Carbon::now(); 
                            
                            # Se actualiza la tabla mv1 manejo de vientre Cría 1 muerto
                            
                            # Segunda Cria 1 muerta mv1
                            # Se actualiza la tabla mv1 manejo de vientre para cría muerta                 
                            $mv1Nuevo = new \App\Models\sgmv1;

                                $mv1Nuevo->id_serie = $serie->id;
                                $mv1Nuevo->codmadre = $serie->serie;
                                $mv1Nuevo->caso     = $casoM;
                                $mv1Nuevo->fecha    = $proceso->fecha;
                                $mv1Nuevo->fecs     = $fecsistema;
                                $mv1Nuevo->id_finca = $id_finca;

                            $mv1Nuevo->save();

                        
                            # Segunda Cria 2 muerta mv1
                            # Se actualiza la tabla mv1 manejo de vientre para cría muerta                 
                            $mv1Nuevo = new \App\Models\sgmv1;

                                $mv1Nuevo->id_serie     = $serie->id;
                                $mv1Nuevo->codmadre     = $serie->serie;
                                
                                $mv1Nuevo->caso         = $casoM;
                                $mv1Nuevo->fecha        = $proceso->fecha;
                                $mv1Nuevo->fecs         = $fecsistema;

                                $mv1Nuevo->id_finca = $id_finca;

                            $mv1Nuevo->save();

                            
                            # Aqui Actualizamos la tabla datos de Vida
                            
                            $datosDeVidaNuevo = new \App\Models\sgdatosvida;
                            
                                $datosDeVidaNuevo->id_serie = $serie->id;
                                $datosDeVidaNuevo->seriem   = $serie->serie;
                                $datosDeVidaNuevo->fecha    = $proceso->fecha;
                                $datosDeVidaNuevo->caso     = $casoM;

                                $datosDeVidaNuevo->nservicios = $serie->nservi;
                                $datosDeVidaNuevo->pesps      = $pesops;
                                $datosDeVidaNuevo->edadps     = $edadPservicio;
                                $datosDeVidaNuevo->codp       = $codpadre;
                                $datosDeVidaNuevo->edadpp     = $edadPp;

                                #$retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                                
                                $datosDeVidaNuevo->diapr    = $dP;
                                $datosDeVidaNuevo->ncelos   = $nroCelos;
                                $datosDeVidaNuevo->edadpc   = $edadpc;

                                $datosDeVidaNuevo->fecas    = $fechaAproxSecado;

                                $datosDeVidaNuevo->ientpar  = $intentpart; 
                                $datosDeVidaNuevo->ientcel  = $ientcelos;
                                $datosDeVidaNuevo->iserv    = $intEntreServ;
                                $datosDeVidaNuevo->iee      = $ieeDifDias; 

                                $datosDeVidaNuevo->id_finca = $id_finca;

                            $datosDeVidaNuevo->save();
        
            
                            # Actualizamos nuevamente la tabla Datos de Vida para la cria Muerta
            
                            $datosDeVidaNuevo2 = new \App\Models\sgdatosvida;

                                $datosDeVidaNuevo2->id_serie    = $serie->id;
                                $datosDeVidaNuevo2->seriem      = $serie->serie;
                                $datosDeVidaNuevo2->fecha       = $proceso->fecha;
                                $datosDeVidaNuevo2->caso        = $casoM;
                                $datosDeVidaNuevo2->nservicios  = $serie->nservi;
                                $datosDeVidaNuevo2->pesps       = $pesops;
                                $datosDeVidaNuevo2->edadps      = $edadPservicio;
                                $datosDeVidaNuevo2->codp        = $codpadre;
                                $datosDeVidaNuevo2->edadpp      = $edadPp;

                                #$retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                                
                                $datosDeVidaNuevo2->diapr       = $dP;
                                $datosDeVidaNuevo2->ncelos      = $nroCelos;
                                $datosDeVidaNuevo2->edadpc      = $edadpc;

                                $datosDeVidaNuevo2->fecas       = $fechaAproxSecado;

                                $datosDeVidaNuevo2->ientpar     = $intentpart; 
                                $datosDeVidaNuevo2->ientcel     = $ientcelos;
                                $datosDeVidaNuevo2->iserv       = $intEntreServ;
                                $datosDeVidaNuevo2->iee         = $ieeDifDias; 

                                $datosDeVidaNuevo2->id_finca = $id_finca;

                            $datosDeVidaNuevo2->save();

                            # Aqui se debe actualizar la tabla sganims codmadre cuando se realiza el parto
                            
                            $partoRegistro = DB::table('sganims')
                                    ->where([
                                            ['id_finca','=', $id_finca],
                                            ['id','=',$serie->id],
                                        ])
                                    ->update([
                                            'nparto'         => $countparto,
                                            'fecup'          => $fultParto,
                                            'tipo'           => $nuevaTipologiaName,
                                            'id_tipologia'   => $idTipologiaNueva,
                                            'tipoanterior'   => $tipoAnterior,
                                            #Actualizamos los parametros tipologicos.
                                            'prenada'        => $prenhada,
                                            'parida'         => $paridaVtr,
                                            'tienecria'      => $tienecria,
                                            'criaviva'       => $criaViva,
                                            'ordenho'        => $ordeNho,
                                            'detectacelo'    => $detectaCelo,
                                            'updated_at'     => $timesTamps
                                            ]);    
                        } # /End. Partos Muerto | Muerto
                    }else{
                        
                    
                        # 1-> Validamos que el parto no sea morocho y este en condicion vivo
    
                        if ($proceso->condi_naci=="1") {
                            
                            $marca = "Vi";
                            # Agregamos el parto y luego ubicamos la tipologia 
                            $partoNuevo = new \App\Models\sgparto;

                                #Datos de la madre
                                $partoNuevo->id_serie   = $serie->id;
                                $partoNuevo->serie      = $serie->serie;
                                $partoNuevo->tipo       = null;
                                $partoNuevo->estado     = $condicion->nombre_condicion;
                                $partoNuevo->edad       = $serie->edad;
                                $partoNuevo->tipoap     = $serie->tipo;
                                $partoNuevo->fecup      = $serie->fecup;

                                # Comienza los datos de la Cría 1 #
                                $partoNuevo->fecpar     = $proceso->fecha;
                                $partoNuevo->sexo       = $proceso->sexo1;
                                $partoNuevo->becer      = $proceso->cria1;
                                $partoNuevo->lotebecerro    = $proceso->lote;
                                $partoNuevo->obspar         = $proceso->obser;
                                $partoNuevo->edobece        = $proceso->condi_corp1;
                                $partoNuevo->razabe         = $proceso->raza_crias;
                                $partoNuevo->pesoib         = $request->peso_nac1;
                                $partoNuevo->ientpar        = $ierp;
                                $partoNuevo->marcabec1      = $marca;
                                $partoNuevo->color_pelaje   = $proceso->color_pelaje1;

                                $partoNuevo->id_ciclo       = $idCiclo;
                                $partoNuevo->id_finca       = $id_finca;
                                $partoNuevo->data           = $data;
                                $partoNuevo->estemporada    = $estemporada;
                                $partoNuevo->tempid    = $tempid;

                                try{

                            $partoNuevo-> save();
                                    #Se Cambian los parametros tipologicos para cambio e tipologia
                                    $pario          = 1;  
                                    $tienesucria    = 1; 
                                    $crianacioviva  = 1; 
                                    $prenez         = 0;    
                                
                                }catch (\Illuminate\Database\QueryException $e){
                                    #Se devuelven los cambios en caso de haber un error.
                                    $pario          = 0;  
                                    $tienesucria    = 0;
                                    $crianacioviva  = 0; 
                                    $prenez         = 1;
                                
                                    return back()->with('mensaje', 'info');
                                } 

                            $countparto =  DB::table('sgpartos')
                                ->whereDate('fecpar','=',$proceso->fecha)
                                ->where([
                                        ['id_finca','=', $id_finca],
                                        ['id_ciclo','=', $idCiclo],
                                        ])
                                ->count(); 

                            $nroparto = DB::table('sghistoricotemprepros')
                                ->whereDate('fecharegistro','=',$proceso->fecha)
                                    ->where([
                                            ['id_finca','=', $id_finca],
                                            ['id_ciclo','=', $idCiclo],
                                            ])
                                ->update([
                                         'nropart'=>$countparto,
                                         'updated_at'=>$timesTamps  
                                         ]);  

                            #Buscamos la tipologia actual 
                            $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$serie->id_tipologia)->get();
                                    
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

                            # Actualizamos la tipologia #
                            
                            # 1.- Obtenemos la tipologia anterior
                            $tipoAnterior   = $tipologiaName;
                            $nroMonta       = $serie->nro_monta;

                            # Actualizamos si se efectua el parto.
                            $tipologia= DB::table('sgtipologias')
                                ->where([

                                        ['destetado','=',$destetado],
                                        ['sexo','=',$sexo],
                                        ['nro_monta','<=',$nroMonta],
                                        ['prenada','=',$prenez],
                                        ['parida','=',$pario],
                                        ['tienecria','=',$tienesucria],
                                        ['criaviva','=',$crianacioviva],
                                        ['ordenho','=',$ordenho],
                                        ['detectacelo','=',$detectacelo],
                                        ['id_especie','=', $especie_finca],
                                        ])
                                ->get();

                            foreach ($tipologia as $key ) {
                                $tipologiaName  = $key->nombre_tipologia;
                                $idtipo         = $key->id_tipologia;
                                $prenada        = $key->prenada;
                                $paridaVtr      = $key->parida;
                                $tcria          = $key->tienecria;
                                $criav          = $key->criaviva;
                                $ordenho        = $key->ordenho;
                                $detectacelo    = $key->detectacelo;
                            }

                            $idTipologiaNueva   = $idtipo;
                            $nuevaTipologiaName = $tipologiaName;
                            $prenhada           = $prenada;
                            $paridaVtr          = $paridaVtr;
                            $tienecria          = $tcria;
                            $criaViva           = $criav;
                            $ordeNho            = $ordenho;
                            $detectaCelo        = $detectacelo;
                
                            # Actualizamos el campo tipo con la tipologia final
                        
                            $tipologiaParto = DB::table('sgpartos')
                                    ->where([
                                            ['id_finca','=',$id_finca],
                                            ['id_ciclo','=',$idCiclo],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->update([
                                                'tipo'          =>$nuevaTipologiaName,
                                                'updated_at'    =>$timesTamps  
                                             ]);        
                            # Buscamos la fecha del primer servicio
                            $servicio = DB::table('sgservs')
                                    ->select(DB::raw('MIN(fecha) as fpserv'))
                                        ->where([
                                                ['id_serie','=',$serie->id],
                                                ['id_finca','=',$id_finca],
                                                ])
                                        ->get();
                           
                            # Si tenemos registros buscamos la fecha del primer servicio
                            if ($servicio->count()>0) {
                                #Si existe el servicio buscamo la fecha del primer servicio.
                                foreach ($servicio as $key) {
                                    $fechaPrimerServicio = $key->fpserv;    
                                }
                            } 
                            
                            $fechaPrimerServicio = ($servicio->count()>0) ? $fechaPrimerServicio : null ; 

                            $tipoPrimerServicio = DB::table('sgservs')
                                    ->whereDate('fecha','=',$fechaPrimerServicio)
                                    ->where([
                                            ['id_serie','=',$serie->id],
                                            ['id_finca','=',$id_finca],
                                            ])
                                    ->get();

                            if ($tipoPrimerServicio->count()>0) {
                                
                                foreach ($tipoPrimerServicio as $key) {
                                    $id_tipologia    = $key->id_tipologia;
                                    $pesops          = $key->peso;      
                                }
                                $tipologia = \App\Models\sgtipologia::findOrFail($id_tipologia);
                            } 

                            $tipops = ($tipoPrimerServicio->count()>0) ? $tipologia->nombre_tipologia : null ;
                            $pesops = ($tipoPrimerServicio->count()>0) ? $pesops : null ;

                            $servicioPrimerPrenez = DB::table('sgprenhez_historicos')
                                    ->select(DB::raw('MIN(fecser) as fespr'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ['toropaj','<>',null],
                                            ])
                                    ->orWhere('torotemp','<>',null)
                                    ->get();  
                           

                            if ( $servicioPrimerPrenez->count()>0) {
                                #Si existe, obtenemos fecha de primer servicio 
                                foreach ($servicioPrimerPrenez as $key) {
                                    $fechasPr = $key->fespr; 
                                }
                            }
                            
                            $fechasPr = ($servicioPrimerPrenez->count()>0) ? $fechasPr : null ;

                            #Con los valores anteriores identificamos la pajuela si existe, para obtener su informacion
                            $pajuela = DB::table('sgpajus')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['serie','=',$toropaj],
                                        ])
                                ->get();

                            # Si la pajuela existe ubicamos sus datos como id, raza, fech nac. Nombre Padre 
                            if ($pajuela->count()>0) {
                                #Como la pajuela existe entonces marcamos a verdadero que se trata de una pajuela
                                foreach ($pajuela as $key) {
                                    $idpaju      = $key->id;
                                    $razapaju    = $key->nombreraza;
                                    $fechanac    = $key->fnac;
                                    $nombrepa    = $key->nomb; 
                                }
                            } 

                            $nombrepadre    = ($pajuela->count()>0) ? $nombrepa :null ;
                            $razapadre      = ($pajuela->count()>0) ? $razapaju :null ;
                            $fechanacpadre  = ($pajuela->count()>0) ? $fechanac :null ;
                            $idpaju         = ($pajuela->count()>0) ? $idpaju :null ;
                            $espajuela      = ($pajuela->count()>0) ? 1 : 0 ;

                            # Ubicamos la informacion, Si es Toro en caso de existir la Preñez Historico                
                            $toroPadrote = DB::table('sganims')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['serie','=',$torotemp],
                                        ])
                                ->get();

         
                            # Verificamos que el $torotemp exista
                            if ($toroPadrote->count()>0) {
                                
                                foreach ($toroPadrote as $key) {
                                    $razatoro       = $key->idraza;
                                    $idtipo         = $key->id_tipologia;
                                    $fecnacPadre    = $key->fnac;
                                }
                            
                                $raza       = \App\Models\sgraza::findOrFail($razatoro);
                                $tipotoro   = \App\Models\sgtipologia::findOrFail($idtipo);
                            } 

                            $razapadre = ($toroPadrote->count()>0) ? $raza->nombreraza : null ;
                            $tipopadre = ($toroPadrote->count()>0) ? $tipotoro->nombre_tipologia : null ;
                            $fechanacpadre = ($toroPadrote->count()>0) ? $fecnacPadre : null ;

                            #Actualizamos las variables si proviene de Pajuela o Toro.
                            $codtpajuela    = $toropaj;
                            $nomi           = $nomi;
                            $torotemporada  = $torotemp;
                            $razapadre      = $razapadre;
                            $tipopadre      = $tipopadre;
                            $fechanacpadre  = $fechanacpadre;
                           
                            # Ubicamos el primer servicio
                            $primerServicio = DB::table('sgservs')
                                ->select(DB::raw('MIN(fecha) as fpservicio'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();
                            
                            # Comprueba que el Primer servicio exista para darnos la edad sino pasa a null.
                            if ( $primerServicio->count()>0 ) {
                                foreach ($primerServicio as $key) {
                                    $fecha = $key->fpservicio;
                                }
                            } 
                            
                            $fecha = ($primerServicio->count()>0 ) ? $fecha : null ;


                            # Ubicamosla Edad primer servicio
                            $edadPrimerServicio = DB::table('sgservs')
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->whereDate('fecha','=', $fecha)
                                    ->get();        

                            if ($edadPrimerServicio->count()>0) {
                                    foreach ($edadPrimerServicio as $key ) {
                                        $edadPservicio = $key->edad;
                                    }
                            } 

                            $edadPservicio =  ($edadPrimerServicio->count()>0) ? $edadPservicio : null ;

                            # Ubicamos la fecha del Primer parto
                            $fechaPrimerParto = DB::table('sgpartos')
                                    ->select(DB::raw('MIN(fecpar) as fprimerParto'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->get(); 

                            if ($fechaPrimerParto->count()>0) {
                                foreach ($fechaPrimerParto as $key) {
                                $fpParto = $key->fprimerParto; 
                                }               
                            }    

                            $fpParto = ($fechaPrimerParto->count()>0) ? $fpParto : null ;

                            # La edad del primer Parto
                            $edadPrimerParto = DB::table('sgpartos')
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ['fecpar','=',$fpParto],
                                            ])
                                    ->get();
        
                            if ($edadPrimerParto->count()>0) {
                                
                                foreach ($edadPrimerParto as $key ) {
                                    $edadPp = $key->edad; 
                                }
                            } 
                            
                            $edadPp = ($edadPrimerParto->count()>0) ? $edadPp : null ;

                            $celos = DB::table('sgcelos')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();

                            $nroCelos = $celos->count();    
                      
                            $fechaPrimerCelo = DB::table('sgcelos')
                                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                                ->where([
                                    ['id_finca','=',$id_finca],
                                    ['id_ciclo','=',$idCiclo],
                                    ['id_serie','=',$serie->id],
                                    ])
                                ->get(); 
                    
                        
                            if ($fechaPrimerCelo->count()>0) {

                                foreach ($fechaPrimerCelo as $key) {
                                    $fPrimerCelo = $key->fecPrimerCelo;
                                }

                                $fpCelo     =  ($fechaPrimerCelo->count()>0) ? $fPrimerCelo : null; 
                                $year       = Carbon::parse($serie->fnac)->diffInYears($fpCelo);
                                $dt         = $year*12; 
                                $months     = Carbon::parse($serie->fnac)->diffInMonths($fpCelo) - $dt;
                                $edadpc     = $year."-".$months;
                            } 

                            $fechaUltimoCelo = DB::table('sgcelos')
                                ->select(DB::raw('MAX(fechr) as fecUltimoCelo'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get(); 
            
                            if ( $fechaUltimoCelo->count()>0 ) {
                                foreach ($fechaUltimoCelo as $key) {
                                    $fuCelo = $key->fecUltimoCelo;
                                }
                            } 

                            $fuc = ($fechaUltimoCelo->count()>0) ? $fuCelo: null ;

                            # Con ultimo celo buscamos el ultimo Intervalo de Celo registrado.
                            $ultimoCelo = DB::table('sgcelos')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fechr','=',$fuc)
                                ->get(); 

                     
                            if ( ($ultimoCelo->count()>0) ) {
                                foreach ($ultimoCelo as $key ) {
                                        $ientcel = $key->dias; 
                                }   
                            }   
            
                            $ientcelos = ($ultimoCelo->count()>0) ? $ientcel :null ;    
                            # Ubicamos el ultimo servicio
            
                            $ultServicio = DB::table('sgservs')
                                ->select(DB::raw('MAX(fecha) as fultservicio'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();
                               
                            
                            if ($ultServicio->count()>0) {       
                                foreach ($ultServicio as $key) {
                                    $fUltserv = $key->fultservicio;
                                }
                            } 
                            
                            $fUltserv = ($ultServicio->count()>0) ? $fUltserv : null ;

                            # Ubicamosla iserv del ultimo servicio
                            $intServicio = DB::table('sgservs')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fecha','=', $fUltserv)
                                ->get();        
            
                            if ($intServicio->count()>0 ) {
                            
                                foreach ($intServicio as $key ) {
                                    $intEntreServ = $key->iers; 
                                }   

                            } 
            
                            $intEntreServ = ($intServicio->count()>0) ? $intEntreServ : null ;
            
                            $prenezActual = DB::table('sgprenhezs')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get(); 
                            
                            
                            if ($prenezActual->count()>0) {

                                foreach ($prenezActual as $key ) {
                                    # Obtenemos la informacion de prenez para este caso utilizaremos la fecas
                                    $fechaAproxSecado = $key->fecas; 
                                }   
                            
                            } 
                            $fechaAproxSecado = ($prenezActual->count()>0) ? $fechaAproxSecado : null; 

                            $fechaUltimoParto = DB::table('sgpartos')
                                    ->select(DB::raw('MAX(fecpar) as fultParto'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->get();  
                                                 
                            if ($fechaUltimoParto->count()>0 ) {

                                foreach ($fechaUltimoParto as $key) {
                                    $fultParto = $key->fultParto; 
                                }   
                            } 

                            $fultParto = ($fechaUltimoParto->count()>0) ? $fultParto : null ;

                            $intervaloEntreParto =  DB::table('sgpartos')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fecpar','=',$fultParto)
                                ->get();                        
            
                            if ($intervaloEntreParto->count()>0) {
                                foreach ($intervaloEntreParto as $key) {
                                    $intentpart = $key->ientpar; 
                                }                            
                            } 
            
                            $intentpart = ($intervaloEntreParto->count()>0) ? $intentpart : null ;

                            # Con esto calculamos los valores IPARPC e IPARPS
                            if ( ($intentpart>0) and !($fpCelo==null)  ) {
                                # si el Intervalo entre parto existe.
                                $difdias = Carbon::parse($fpCelo)->diffInDays($fultParto);
                                $iparpc = $intentpart - $difdias;
                            } 

                            $iparpc = (($intentpart>0) and !($fpCelo==null)) ? $iparpc : null ;    
 
                            # Se actualiza la tabla de Sghprenhez = sghpro, por cada parto que se realiza 
                            $sghprodNuevo = new \App\Models\sghprenhez;

                                $sghprodNuevo->id_serie     = $serie->id;
                                $sghprodNuevo->serie        = $serie->serie;
                                $sghprodNuevo->tipo         = $tipoAnterior;

                                #Condicion de la madres
                                $sghprodNuevo->estado   = $condicion->nombre_condicion;
                                $sghprodNuevo->raza     = $raza->nombreraza;
                                $sghprodNuevo->idraza   = $raza->idraza;
                                
                                $sghprodNuevo->edad     = $serie->edad;
                                $sghprodNuevo->nservi   = $serie->nservi;
                                $sghprodNuevo->tipops   = $tipops;
                                $sghprodNuevo->pesps    = $pesops;
                                $sghprodNuevo->fecps    = $fechaPrimerServicio;
                                $sghprodNuevo->edadps   = $edadPservicio;

                                $sghprodNuevo->fecspr      = $fechasPr;
                                $sghprodNuevo->codtp       = $codtpajuela;
                                $sghprodNuevo->respi       = $nomi;
                                $sghprodNuevo->torotemp    = $torotemporada;

                                $sghprodNuevo->tipoap      = $serie->tipoanterior;
                                $sghprodNuevo->fecup       = $fultParto;
                                $sghprodNuevo->edadpp      = $edadPp;
                                $sghprodNuevo->fecpar      = $proceso->fecha; //La fecha en que nace la cria

                                /*
                                * Datos del animal cría 1
                                */
                                $sghprodNuevo->sexo         = $proceso->sexo1;
                                $sghprodNuevo->becer        = $proceso->cria1;
                                $sghprodNuevo->obspar       = $proceso->obser;
                                $sghprodNuevo->edobece      = $proceso->condi_corp1;
                                $sghprodNuevo->razabe       = $proceso->raza_crias;
                                $sghprodNuevo->pesoib       = $proceso->peso_nac1;
                                $sghprodNuevo->ientpar      = $ierp;
                                $sghprodNuevo->marcabec1    = $marca;

                                #Verificamos si viene el padre es pajuela o torotemporada.
                                
                                $codpadre = (!$codtpajuela==null) ? $codtpajuela : $torotemporada ;

                                if (($codtpajuela==null) and ($torotemporada==null)) {
                                    $codpadre = null; //Se desconoce el valor del codigo del padre; 
                                }

                                $sghprodNuevo->codp             = $codpadre;
                                $sghprodNuevo->razapadre        = $razapadre;
                                $sghprodNuevo->nombrepadre      = $nombrepadre;
                                $sghprodNuevo->tipopadre        = $tipopadre;
                                $sghprodNuevo->fechanacpadre    = $fechanacpadre;
                                
                                $sghprodNuevo->espajuela        = $espajuela;

                                $sghprodNuevo->fecas            = $fechaAproxSecado;

                                $sghprodNuevo->ncelos           = $nroCelos;
                                $sghprodNuevo->fecpc            = $fpCelo;
                                $sghprodNuevo->edadpc           = $edadpc;
                                $sghprodNuevo->fecuc            = $fuc;

                                $sghprodNuevo->ientcel          = $ientcelos;
                                $sghprodNuevo->iserv            = $intEntreServ;
                                $sghprodNuevo->ientpar          = $intentpart; 

                                $sghprodNuevo->iparps           = $iparpc;
                                $sghprodNuevo->iparpc           = $iparpc; 


                                $sghprodNuevo->id_temp_repr     = $tempid; //Se guarda la temporada de reproduccion.
                                $sghprodNuevo->nciclo           = $idCiclo;
                                $sghprodNuevo->id_finca         = $id_finca;

                            $sghprodNuevo->save(); 
                            
                            # /.End Actualización Tabla de sghprenez = sghprod
                            $fecsistema = Carbon::now(); 
            
                            # Se actualiza la tabla mv1 manejo de vientre 
            
                            $mv1Nuevo = new \App\Models\sgmv1;

                                $mv1Nuevo->id_serie     = $serie->id;
                                $mv1Nuevo->codmadre     = $serie->serie;
                                $mv1Nuevo->serie_hijo   = $proceso->cria1;
                                $mv1Nuevo->codpadre     = $codpadre;

                                # Como se trata de un parto nuevo vivo, la tipologia viene por calcualda asi
                                $tipologiaPartoNuevo = DB::table('sgtipologias')
                                    ->where([
                                            ['edad','=', 0],
                                            ['sexo','=',$proceso->sexo1],
                                            ['peso','<=',$proceso->peso_nac1],
                                            ['destetado','=',0],
                                            ['id_especie', $especie_finca],
                                            ]) //hadcode, ya que es un animal que no tiene edad
                                    ->get();

                                foreach ($tipologiaPartoNuevo as $key) {

                                    $idtipoPartNuevo    = $key->id_tipologia;
                                    $nombreTipo         = $key->nombre_tipologia; 

                                }

                                $mv1Nuevo->tipologia    = $nombreTipo;
                                $mv1Nuevo->id_tipo      = $idtipoPartNuevo;

                                $mv1Nuevo->caso         = $caso;
                                $mv1Nuevo->fecha        = $proceso->fecha;
                                $mv1Nuevo->fecs         = $fecsistema;

                                $mv1Nuevo->id_finca = $id_finca;

                            $mv1Nuevo->save();
                            
                            # Aqui Actualizamos la tabla datos de Vida Solo faltaria sacar las 
                            # filas sumatorias y promedios para cada serie.
                            
                            $datosDeVidaNuevo = new \App\Models\sgdatosvida;

                                $datosDeVidaNuevo->id_serie     = $serie->id;
                                $datosDeVidaNuevo->seriem       = $serie->serie;
                                $datosDeVidaNuevo->fecha        = $proceso->fecha;
                                $datosDeVidaNuevo->caso         = $caso;
                                $datosDeVidaNuevo->nservicios   = $serie->nservi;
                                $datosDeVidaNuevo->pesps        = $pesops;
                                $datosDeVidaNuevo->edadps       = $edadPservicio;
                                $datosDeVidaNuevo->codp         = $codpadre;
                                $datosDeVidaNuevo->edadpp       = $edadPp;

                                $datosDeVidaNuevo->serieh       = $proceso->cria1;
                                $datosDeVidaNuevo->pespih       = $proceso->peso_nac1;

                               # $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                                
                                $datosDeVidaNuevo->diapr        = $dP;
                                $datosDeVidaNuevo->ncelos       = $nroCelos;
                                $datosDeVidaNuevo->edadpc       = $edadpc;

                                $datosDeVidaNuevo->fecas        = $fechaAproxSecado;

                                $datosDeVidaNuevo->ientpar      = $intentpart; 
                                $datosDeVidaNuevo->ientcel      = $ientcelos;
                                $datosDeVidaNuevo->iserv        = $intEntreServ;
                                $datosDeVidaNuevo->iee          = $ieeDifDias; #Mejorar

                                $datosDeVidaNuevo->id_finca = $id_finca;

                            $datosDeVidaNuevo->save();       


                            # Aqui se debe actualizar la tabla sganims codmadre cuando se realiza el parto
                            
                            $partoRegistro = DB::table('sganims')
                                    ->where([
                                            ['id_finca','=', $id_finca],
                                            ['id','=',$serie->id],
                                        ])
                                    ->update([
                                            'nparto'         => $countparto,
                                            'fecup'          => $fultParto,
                                            'tipo'           => $nuevaTipologiaName,
                                            'id_tipologia'   => $idTipologiaNueva,
                                            'tipoanterior'   => $tipoAnterior,
                                            #Actualizamos los parametros tipologicos.
                                            'prenada'        => $prenhada,
                                            'parida'         => $paridaVtr,
                                            'tienecria'      => $tienecria,
                                            'criaviva'       => $criaViva,
                                            'ordenho'        => $ordeNho,
                                            'detectacelo'    => $detectaCelo,
                                            'updated_at'     => $timesTamps
                                            ]);
            
                            # Sacamos la Tipologia inicial
              
                            $tipoPartoNuevo = DB::table('sgtipologias')
                                    ->where([
                                            ['sexo','=',$proceso->sexo1],
                                            ['edad','=',0],
                                            ['peso','<=',$proceso->peso_nac1],
                                            ['id_especie', $especie_finca],
                                            ])
                                    ->get();

                            foreach ($tipoPartoNuevo as $key) {
                                $nombreTipo     = $key->nombre_tipologia;
                                $idTipo     = $key->id_tipologia;
                                $destetado  = $key->destetado;
                                #Sacamos los parametros tipologicos.
                                $nroMonta   = $key->nro_monta;
                                $prenada    = $key->prenada; 
                                $parida     = $key->parida; 
                                $tieneCria  = $key->tienecria; 
                                $criaViva   = $key->criaviva;
                                $ordenho    = $key->ordenho;
                                $detectaCelo    = $key->detectacelo;  
                            }

                            # Sacamos la Raza

                            $razaPartoNuevo = DB::table('sgrazas')
                                ->where([
                                        ['nombreraza','=',$proceso->raza_crias],
                                        ['id_especie', $especie_finca],
                                        ])        
                                ->get();
                        
                            foreach ($razaPartoNuevo as $key) {
                                $idraza = $key->idraza;     
                            }

                            $condPartoNuevo = DB::table('sgcondicioncorporals')
                                    ->where('nombre_condicion','=',$proceso->condi_corp1)
                                    ->get();    

                            foreach ($condPartoNuevo as $key ) {
                                $idcondicion = $key->id_condicion;      
                            }   
            
                            # Por ultimo Creamos la Ficha de Ganado para la nueva Cría
                                        
                            $nuevaSerieParto = new \App\Models\sganim;

                                $nuevaSerieParto->serie       = $proceso->cria1;
                                $nuevaSerieParto->chipt_id    = $proceso->cria_chipt1;
                                $nuevaSerieParto->sexo        = $proceso->sexo1;
                                $nuevaSerieParto->nombrelote  = $proceso->lote;
                                $nuevaSerieParto->codmadre    = $serie->serie; # Es la Serie que pario
                                $nuevaSerieParto->codpadre    = $torotemporada;
                                $nuevaSerieParto->espajuela   = $espajuela; 
                                $nuevaSerieParto->pajuela     = $codtpajuela;

                                $nuevaSerieParto->fnac        = $proceso->fecha;
                                $nuevaSerieParto->fecr        = $proceso->fecha;
                                $nuevaSerieParto->motivo      = null; 
                                $nuevaSerieParto->status      = 1; #Activo
                                $nuevaSerieParto->tipo        = $nombreTipo;
                                $nuevaSerieParto->color_pelaje  = $proceso->color_pelaje1; 
                                $nuevaSerieParto->observa       = $proceso->obser;
                                $nuevaSerieParto->procede       = $finca->nombre;

                                $nuevaSerieParto->pesoi         = $proceso->peso_nac1;
                                $nuevaSerieParto->pesoactual    = $proceso->peso_nac1;
                                
                                $nuevaSerieParto->fulpes        = $proceso->fecha;
                                
                                $nuevaSerieParto->destatado     = $destetado;
                                $nuevaSerieParto->edad          = "0-0"; #hardcode.
                                $nuevaSerieParto->id_tipologia  = $idTipo;
                                $nuevaSerieParto->idraza        = $idraza;
                                $nuevaSerieParto->id_condicion  = $idcondicion;
                                $nuevaSerieParto->lnaci         = $serie->nombrelote;
                                
                                #Parametros tipologicos 
                                $nuevaSerieParto->nro_monta     = $nroMonta;
                                $nuevaSerieParto->prenada       = $prenada; 
                                $nuevaSerieParto->parida        = $parida; 
                                $nuevaSerieParto->tienecria     = $tieneCria;
                                $nuevaSerieParto->criaviva      = $criaViva;
                                $nuevaSerieParto->ordenho       =  $ordenho;
                                $nuevaSerieParto->detectacelo   = $detectaCelo;  
                                $nuevaSerieParto->id_finca      = $id_finca;
                                $nuevaSerieParto->data          = $data;

                            $nuevaSerieParto->save();

                        } //.Fin if

                        # 2->Parto unico Muerto
                        if ($proceso->condi_naci=="0") {

                            $marca = "Mu";      // hardcod
        
                            # es importante buscar la tipología actual que es la misma que tiene
                            # antes del parto
                        
                            $tipoActual = $serie->tipo;

                            
                            # 2-> Guardamos en la tabla de partos los registros del form. 
                               
                            $caso = "NAC. M"; //hardcod

                            #Creamos el parto Nacimiento Muerto Cria 1         
                            $partoNuevo = new \App\Models\sgparto;

                            $partoNuevo->id_serie   = $serie->id;
                            $partoNuevo->serie      = $serie->serie;
                            $partoNuevo->tipo       = null;
                            $partoNuevo->estado     = $condicion->nombre_condicion;
                            $partoNuevo->edad       = $serie->edad;
                            $partoNuevo->tipoap     = $serie->tipo;
                            $partoNuevo->fecup      = $serie->fecup;

                            # Comienza los datos de la Cría 1 #
                            $partoNuevo->fecpar     = $proceso->fecha;
                            $partoNuevo->causanm    = $proceso->causa;
                            $partoNuevo->razabe     = $proceso->raza_crias;
                            $partoNuevo->obsernm    = $proceso->obser_muerte;

                            $partoNuevo->ientpar    = $ierp;
                            $partoNuevo->marcabec1  = $marca;

                            $partoNuevo->id_ciclo   = $idCiclo;
                            $partoNuevo->id_finca   = $id_finca;
                            $partoNuevo->data           = $data;
                            $partoNuevo->estemporada    = $estemporada;
                            $partoNuevo->tempid    = $tempid;

                            try{
                                $partoNuevo-> save();
                                    #Se Cambian los parametros tipologicos para cambio e tipologia
                                $pario          = 1;  
                                $tienesucria    = 1;
                                $crianacioviva  = 0; 
                                $prenez         = 0;    
                            }catch (\Illuminate\Database\QueryException $e){
                                    #Se devuelven los cambios en caso de haber un error.
                                $pario          = 0;  
                                $tienesucria    = 0;
                                $crianacioviva  = 0; 
                                $prenez         = 1;
                                return back()->with('mensaje', 'error');
                            }

                            $countparto =  DB::table('sgpartos')
                                ->whereDate('fecpar','=',$proceso->fecha)
                                ->where([
                                        ['id_finca','=', $id_finca],
                                        ['id_ciclo','=', $idCiclo],
                                        ])
                                ->count(); 

                            $nroparto = DB::table('sghistoricotemprepros')
                                ->whereDate('fecharegistro','=',$proceso->fecha)
                                    ->where([
                                            ['id_finca','=', $id_finca],
                                            ['id_ciclo','=', $idCiclo],
                                            ])
                                ->update([
                                         'nropart'=>$countparto,
                                         'updated_at'=>$timesTamps  
                                         ]);  

                            #Buscamos la tipologia actual 
                            $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$serie->id_tipologia)->get();
                                    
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

                            # Actualizamos la tipologia #
                            
                            # 1.- Obtenemos la tipologia anterior
                            $tipoAnterior   = $tipologiaName;
                            $nroMonta       = $serie->nro_monta;

                            # Actualizamos si se efectua el parto.
                            $tipologia= DB::table('sgtipologias')
                                ->where([

                                        ['destetado','=',$destetado],
                                        ['sexo','=',$sexo],
                                        ['nro_monta','<=',$nroMonta],
                                        ['prenada','=',$prenez],
                                        ['parida','=',$pario],
                                        ['tienecria','=',$tienesucria],
                                        ['criaviva','=',$crianacioviva],
                                        ['ordenho','=',$ordenho],
                                        ['detectacelo','=',$detectacelo],
                                        ['id_especie','=', $especie_finca],
                                        ])
                                ->get();

                            foreach ($tipologia as $key ) {
                                $tipologiaName  = $key->nombre_tipologia;
                                $idtipo         = $key->id_tipologia;
                                $prenada        = $key->prenada;
                                $paridaVtr      = $key->parida;
                                $tcria          = $key->tienecria;
                                $criav          = $key->criaviva;
                                $ordenho        = $key->ordenho;
                                $detectacelo    = $key->detectacelo;
                            }

                            $idTipologiaNueva   = $idtipo;
                            $nuevaTipologiaName = $tipologiaName;
                            $prenhada           = $prenada;
                            $paridaVtr          = $paridaVtr;
                            $tienecria          = $tcria;
                            $criaViva           = $criav;
                            $ordeNho            = $ordenho;
                            $detectaCelo        = $detectacelo;
                
                            # Actualizamos el campo tipo con la tipologia final
                        
                            $tipologiaParto = DB::table('sgpartos')
                                    ->where([
                                            ['id_finca','=',$id_finca],
                                            ['id_ciclo','=',$idCiclo],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->update([
                                                'tipo'          =>$nuevaTipologiaName,
                                                'updated_at'    =>$timesTamps  
                                             ]);        
                            # Buscamos la fecha del primer servicio
                            $servicio = DB::table('sgservs')
                                    ->select(DB::raw('MIN(fecha) as fpserv'))
                                        ->where([
                                                ['id_serie','=',$serie->id],
                                                ['id_finca','=',$id_finca],
                                                ])
                                        ->get();
                           
                            # Si tenemos registros buscamos la fecha del primer servicio
                            if ($servicio->count()>0) {
                                #Si existe el servicio buscamo la fecha del primer servicio.
                                foreach ($servicio as $key) {
                                    $fechaPrimerServicio = $key->fpserv;    
                                }
                            } 
                            
                            $fechaPrimerServicio = ($servicio->count()>0) ? $fechaPrimerServicio : null ; 

                            $tipoPrimerServicio = DB::table('sgservs')
                                    ->whereDate('fecha','=',$fechaPrimerServicio)
                                    ->where([
                                            ['id_serie','=',$serie->id],
                                            ['id_finca','=',$id_finca],
                                            ])
                                    ->get();

                            if ($tipoPrimerServicio->count()>0) {
                                
                                foreach ($tipoPrimerServicio as $key) {
                                    $id_tipologia    = $key->id_tipologia;
                                    $pesops          = $key->peso;      
                                }
                                $tipologia = \App\Models\sgtipologia::findOrFail($id_tipologia);
                            } 

                            $tipops = ($tipoPrimerServicio->count()>0) ? $tipologia->nombre_tipologia : null ;
                            $pesops = ($tipoPrimerServicio->count()>0) ? $pesops : null ;

                            $servicioPrimerPrenez = DB::table('sgprenhez_historicos')
                                    ->select(DB::raw('MIN(fecser) as fespr'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ['toropaj','<>',null],
                                            ])
                                    ->orWhere('torotemp','<>',null)
                                    ->get();  
                           

                            if ( $servicioPrimerPrenez->count()>0) {
                                #Si existe, obtenemos fecha de primer servicio 
                                foreach ($servicioPrimerPrenez as $key) {
                                    $fechasPr = $key->fespr; 
                                }
                            }
                            
                            $fechasPr = ($servicioPrimerPrenez->count()>0) ? $fechasPr : null ;

                            #Con los valores anteriores identificamos la pajuela si existe, para obtener su informacion
                            $pajuela = DB::table('sgpajus')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['serie','=',$toropaj],
                                        ])
                                ->get();

                            # Si la pajuela existe ubicamos sus datos como id, raza, fech nac. Nombre Padre 
                            if ($pajuela->count()>0) {
                                #Como la pajuela existe entonces marcamos a verdadero que se trata de una pajuela
                                foreach ($pajuela as $key) {
                                    $idpaju      = $key->id;
                                    $razapaju    = $key->nombreraza;
                                    $fechanac    = $key->fnac;
                                    $nombrepa    = $key->nomb; 
                                }
                            } 

                            $nombrepadre    = ($pajuela->count()>0) ? $nombrepa :null ;
                            $razapadre      = ($pajuela->count()>0) ? $razapaju :null ;
                            $fechanacpadre  = ($pajuela->count()>0) ? $fechanac :null ;
                            $idpaju         = ($pajuela->count()>0) ? $idpaju :null ;
                            $espajuela      = ($pajuela->count()>0) ? 1 : 0 ;

                            # Ubicamos la informacion, Si es Toro en caso de existir la Preñez Historico                
                            $toroPadrote = DB::table('sganims')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['serie','=',$torotemp],
                                        ])
                                ->get();

         
                            # Verificamos que el $torotemp exista
                            if ($toroPadrote->count()>0) {
                                
                                foreach ($toroPadrote as $key) {
                                    $razatoro       = $key->idraza;
                                    $idtipo         = $key->id_tipologia;
                                    $fecnacPadre    = $key->fnac;
                                }
                            
                                $raza       = \App\Models\sgraza::findOrFail($razatoro);
                                $tipotoro   = \App\Models\sgtipologia::findOrFail($idtipo);
                            } 

                            $razapadre = ($toroPadrote->count()>0) ? $raza->nombreraza : null ;
                            $tipopadre = ($toroPadrote->count()>0) ? $tipotoro->nombre_tipologia : null ;
                            $fechanacpadre = ($toroPadrote->count()>0) ? $fecnacPadre : null ;

                            #Actualizamos las variables si proviene de Pajuela o Toro.
                            $codtpajuela    = $toropaj;
                            $nomi           = $nomi;
                            $torotemporada  = $torotemp;
                            $razapadre      = $razapadre;
                            $tipopadre      = $tipopadre;
                            $fechanacpadre  = $fechanacpadre;
                           
                            # Ubicamos el primer servicio
                            $primerServicio = DB::table('sgservs')
                                ->select(DB::raw('MIN(fecha) as fpservicio'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();
                            
                            # Comprueba que el Primer servicio exista para darnos la edad sino pasa a null.
                            if ( $primerServicio->count()>0 ) {
                                foreach ($primerServicio as $key) {
                                    $fecha = $key->fpservicio;
                                }
                            } 
                            
                            $fecha = ($primerServicio->count()>0 ) ? $fecha : null ;


                            # Ubicamosla Edad primer servicio
                            $edadPrimerServicio = DB::table('sgservs')
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->whereDate('fecha','=', $fecha)
                                    ->get();        

                            if ($edadPrimerServicio->count()>0) {
                                    foreach ($edadPrimerServicio as $key ) {
                                        $edadPservicio = $key->edad;
                                    }
                            } 

                            $edadPservicio =  ($edadPrimerServicio->count()>0) ? $edadPservicio : null ;

                            # Ubicamos la fecha del Primer parto
                            $fechaPrimerParto = DB::table('sgpartos')
                                    ->select(DB::raw('MIN(fecpar) as fprimerParto'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->get(); 

                            if ($fechaPrimerParto->count()>0) {
                                foreach ($fechaPrimerParto as $key) {
                                $fpParto = $key->fprimerParto; 
                                }               
                            }    

                            $fpParto = ($fechaPrimerParto->count()>0) ? $fpParto : null ;

                            # La edad del primer Parto
                            $edadPrimerParto = DB::table('sgpartos')
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ['fecpar','=',$fpParto],
                                            ])
                                    ->get();
        
                            if ($edadPrimerParto->count()>0) {
                                
                                foreach ($edadPrimerParto as $key ) {
                                    $edadPp = $key->edad; 
                                }
                            } 
                            
                            $edadPp = ($edadPrimerParto->count()>0) ? $edadPp : null ;

                            $celos = DB::table('sgcelos')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();

                            $nroCelos = $celos->count();    
                      
                            $fechaPrimerCelo = DB::table('sgcelos')
                                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                                ->where([
                                    ['id_finca','=',$id_finca],
                                    ['id_ciclo','=',$idCiclo],
                                    ['id_serie','=',$serie->id],
                                    ])
                                ->get(); 
                    
                        
                            if ($fechaPrimerCelo->count()>0) {

                                foreach ($fechaPrimerCelo as $key) {
                                    $fPrimerCelo = $key->fecPrimerCelo;
                                }

                                $fpCelo     =  ($fechaPrimerCelo->count()>0) ? $fPrimerCelo : null; 
                                $year       = Carbon::parse($serie->fnac)->diffInYears($fpCelo);
                                $dt         = $year*12; 
                                $months     = Carbon::parse($serie->fnac)->diffInMonths($fpCelo) - $dt;
                                $edadpc     = $year."-".$months;
                            } 

                            $fechaUltimoCelo = DB::table('sgcelos')
                                ->select(DB::raw('MAX(fechr) as fecUltimoCelo'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get(); 
            
                            if ( $fechaUltimoCelo->count()>0 ) {
                                foreach ($fechaUltimoCelo as $key) {
                                    $fuCelo = $key->fecUltimoCelo;
                                }
                            } 

                            $fuc = ($fechaUltimoCelo->count()>0) ? $fuCelo: null ;

                            # Con ultimo celo buscamos el ultimo Intervalo de Celo registrado.
                            $ultimoCelo = DB::table('sgcelos')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_ciclo','=',$idCiclo],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fechr','=',$fuc)
                                ->get(); 

                     
                            if ( ($ultimoCelo->count()>0) ) {
                                foreach ($ultimoCelo as $key ) {
                                        $ientcel = $key->dias; 
                                }   
                            }   
            
                            $ientcelos = ($ultimoCelo->count()>0) ? $ientcel :null ;    
                            # Ubicamos el ultimo servicio
            
                            $ultServicio = DB::table('sgservs')
                                ->select(DB::raw('MAX(fecha) as fultservicio'))
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get();
                               
                            
                            if ($ultServicio->count()>0) {       
                                foreach ($ultServicio as $key) {
                                    $fUltserv = $key->fultservicio;
                                }
                            } 
                            
                            $fUltserv = ($ultServicio->count()>0) ? $fUltserv : null ;

                            # Ubicamosla iserv del ultimo servicio
                            $intServicio = DB::table('sgservs')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fecha','=', $fUltserv)
                                ->get();        
            
                            if ($intServicio->count()>0 ) {
                            
                                foreach ($intServicio as $key ) {
                                    $intEntreServ = $key->iers; 
                                }   

                            } 
            
                            $intEntreServ = ($intServicio->count()>0) ? $intEntreServ : null ;
            
                            $prenezActual = DB::table('sgprenhezs')
                                ->where([
                                        ['id_finca','=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->get(); 
                            
                            
                            if ($prenezActual->count()>0) {

                                foreach ($prenezActual as $key ) {
                                    # Obtenemos la informacion de prenez para este caso utilizaremos la fecas
                                    $fechaAproxSecado = $key->fecas; 
                                }   
                            
                            } 
                            $fechaAproxSecado = ($prenezActual->count()>0) ? $fechaAproxSecado : null; 

                            $fechaUltimoParto = DB::table('sgpartos')
                                    ->select(DB::raw('MAX(fecpar) as fultParto'))
                                    ->where([
                                            ['id_finca', '=',$id_finca],
                                            ['id_serie','=',$serie->id],
                                            ])
                                    ->get();  
                                                 
                            if ($fechaUltimoParto->count()>0 ) {

                                foreach ($fechaUltimoParto as $key) {
                                    $fultParto = $key->fultParto; 
                                }   
                            } 

                            $fultParto = ($fechaUltimoParto->count()>0) ? $fultParto : null ;

                            $intervaloEntreParto =  DB::table('sgpartos')
                                ->where([
                                        ['id_finca', '=',$id_finca],
                                        ['id_serie','=',$serie->id],
                                        ])
                                ->whereDate('fecpar','=',$fultParto)
                                ->get();                        
            
                            if ($intervaloEntreParto->count()>0) {
                                foreach ($intervaloEntreParto as $key) {
                                    $intentpart = $key->ientpar; 
                                }                            
                            } 
            
                            $intentpart = ($intervaloEntreParto->count()>0) ? $intentpart : null ;

                            # Con esto calculamos los valores IPARPC e IPARPS
                            if ( ($intentpart>0) and !($fpCelo==null)  ) {
                                # si el Intervalo entre parto existe.
                                $difdias = Carbon::parse($fpCelo)->diffInDays($fultParto);
                                $iparpc = $intentpart - $difdias;
                            } 

                            $iparpc = (($intentpart>0) and !($fpCelo==null)) ? $iparpc : null ;    
 

                            # Se actualiza la tabla de Sghprenhez = sghpro, por cada parto que se realiza 
                            $sghprodNuevo = new \App\Models\sghprenhez;

                                $sghprodNuevo->id_serie     = $serie->id;
                                $sghprodNuevo->serie        = $serie->serie;
                                $sghprodNuevo->tipo         = $tipoAnterior;

                                #Condicion de la madres
                                $sghprodNuevo->estado   = $condicion->nombre_condicion;
                                $sghprodNuevo->raza     = $raza->nombreraza;
                                $sghprodNuevo->idraza   = $raza->idraza;
                                
                                $sghprodNuevo->edad     = $serie->edad;
                                $sghprodNuevo->nservi   = $serie->nservi;
                                $sghprodNuevo->tipops   = $tipops;
                                $sghprodNuevo->pesps    = $pesops;
                                $sghprodNuevo->fecps    = $fechaPrimerServicio;
                                $sghprodNuevo->edadps   = $edadPservicio;

                                $sghprodNuevo->fecspr      = $fechasPr;
                                $sghprodNuevo->codtp       = $codtpajuela;
                                $sghprodNuevo->respi       = $nomi;
                                $sghprodNuevo->torotemp    = $torotemporada;

                                $sghprodNuevo->tipoap      = $serie->tipoanterior;
                                $sghprodNuevo->fecup       = $fultParto;
                                $sghprodNuevo->edadpp      = $edadPp;
                                $sghprodNuevo->fecpar      = $proceso->fecha; //La fecha en que nace la cria

                                /*
                                * Datos del animal cría 1
                                */

                                $sghprodNuevo->obsernm      = $proceso->obser_muerte;
                                $sghprodNuevo->causanm        = $proceso->causa;
                                $sghprodNuevo->razabe       = $proceso->raza_crias;
                                $sghprodNuevo->marcabec1    = $marca;
                               
                                #Verificamos si viene el padre es pajuela o torotemporada.
                                
                                $codpadre = (!$codtpajuela==null) ? $codtpajuela : $torotemporada ;

                                if (($codtpajuela==null) and ($torotemporada==null)) {
                                    $codpadre = null; //Se desconoce el valor del codigo del padre; 
                                }

                                $sghprodNuevo->codp             = $codpadre;
                                $sghprodNuevo->razapadre        = $razapadre;
                                $sghprodNuevo->nombrepadre      = $nombrepadre;
                                $sghprodNuevo->tipopadre        = $tipopadre;
                                $sghprodNuevo->fechanacpadre    = $fechanacpadre;
                                
                                $sghprodNuevo->espajuela        = $espajuela;

                                $sghprodNuevo->fecas            = $fechaAproxSecado;

                                $sghprodNuevo->ncelos           = $nroCelos;
                                $sghprodNuevo->fecpc            = $fpCelo;
                                $sghprodNuevo->edadpc           = $edadpc;
                                $sghprodNuevo->fecuc            = $fuc;

                                $sghprodNuevo->ientcel          = $ientcelos;
                                $sghprodNuevo->iserv            = $intEntreServ;
                                $sghprodNuevo->ientpar          = $intentpart; 

                                $sghprodNuevo->iparps           = $iparpc;
                                $sghprodNuevo->iparpc           = $iparpc; 

                                $sghprodNuevo->id_temp_repr     = $tempid; //Se guarda la temporada de reproduccion.
                                $sghprodNuevo->nciclo           = $idCiclo;
                                $sghprodNuevo->id_finca         = $id_finca;

                            $sghprodNuevo->save(); 
                            
                            # /.End Actualización Tabla de sghprenez = sghprod
                            $fecsistema = Carbon::now(); 
            
                            # Se actualiza la tabla mv1 manejo de vientre 
            
                            $mv1Nuevo = new \App\Models\sgmv1;

                                $mv1Nuevo->id_serie = $serie->id;
                                $mv1Nuevo->codmadre = $serie->serie;
                                $mv1Nuevo->caso     = $caso;
                                $mv1Nuevo->fecha    = $proceso->fecha;
                                $mv1Nuevo->fecs     = $fecsistema;

                                $mv1Nuevo->id_finca = $id_finca;

                            $mv1Nuevo->save();
                            
                            # Aqui Actualizamos la tabla datos de Vida Solo faltaria sacar las 
                            # filas sumatorias y promedios para cada serie.
                            
                            $datosDeVidaNuevo = new \App\Models\sgdatosvida;

                                $datosDeVidaNuevo->id_serie = $serie->id;
                                $datosDeVidaNuevo->seriem   = $serie->serie;
                                $datosDeVidaNuevo->fecha    = $proceso->fecha;
                                $datosDeVidaNuevo->caso         = $caso;
                                $datosDeVidaNuevo->nservicios   = $serie->nservi;
                                $datosDeVidaNuevo->pesps        = $pesops;
                                $datosDeVidaNuevo->edadps       = $edadPservicio;

                                $datosDeVidaNuevo->codp         = $codpadre;
                                $datosDeVidaNuevo->edadpp       = $edadPp;

                                #$retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                                
                                $datosDeVidaNuevo->diapr    = $dP;
                                $datosDeVidaNuevo->ncelos   = $nroCelos;
                                $datosDeVidaNuevo->edadpc   = $edadpc;

                                $datosDeVidaNuevo->fecas    = $fechaAproxSecado;

                                $datosDeVidaNuevo->ientpar  = $intentpart; 
                                $datosDeVidaNuevo->ientcel  = $ientcelos;
                                $datosDeVidaNuevo->iserv    = $intEntreServ;
                                $datosDeVidaNuevo->iee      = $ieeDifDias; 

                                $datosDeVidaNuevo->id_finca = $id_finca;

                            $datosDeVidaNuevo->save();          

                            # Aqui se debe actualizar la tabla sganims codmadre cuando se realiza el parto
                            
                            $partoRegistro = DB::table('sganims')
                                    ->where([
                                            ['id_finca','=', $id_finca],
                                            ['id','=',$serie->id],
                                            ])
                                    ->update([
                                            'nparto'         => $countparto,
                                            'fecup'          => $fultParto,
                                            'tipo'           => $nuevaTipologiaName,
                                            'id_tipologia'   => $idTipologiaNueva,
                                            'tipoanterior'   => $tipoAnterior,
                                            #Actualizamos los parametros tipologicos.
                                            'prenada'        => $prenhada,
                                            'parida'         => $paridaVtr,
                                            'tienecria'      => $tienecria,
                                            'criaviva'       => $criaViva,
                                            'ordenho'        => $ordeNho,
                                            'detectacelo'    => $detectaCelo,
                                            'updated_at'     => $timesTamps
                                            ]);
                        }

                    } # /End. else
                   
                    # 4. Se actualiza el registro de prenez
                    #Actualizamos el lote de la madre por reasigancion

                    if ($proceso->lote != $serie->nombrelote) {
                        #Buscamos la serie en sganims y hacemos el update  
                        $updateLoteSerie = DB::table('sganims')
                            ->where([
                                    ['id',$serie->id],
                                    ['id_finca',$id_finca],
                                    ])
                            ->update(['nombrelote'=> $proceso->lote]);
                    }

                    if ($proceso->asignacionloteprod ==1){

                        $loteParametrosProd= DB::table('sglote_prod_parametro')
                            ->join('sglotes','sglotes.id_lote','=','sglote_prod_parametro.lote_id')
                            ->where([
                                    ['finca_id',$id_finca],
                                    ])
                            ->orderBy('indicador','DESC')    
                            ->first();
                    
                        $loteProdMax = (!is_null($loteParametrosProd)) ? $loteParametrosProd->nombre_lote : null ;

                        $retValFech = collect([
                            $proceso->fecha,
                        ])->first(function ($valor) {
                            return !is_null($valor);
                        });

                        $updateSerie = DB::table('sganims')
                            ->where([
                                    ['id_finca',$id_finca],
                                    ['id',$serie->id],
                                    ])
                            ->update([
                                    'lprod' => $loteProdMax,
                                    'fecprod'=> $retValFech  
                                    ]);
                    }
                    
                    $culmino = 1; # 1 = true, significa que culmino su preñez porque parió

                    # Buscamos la preñez
                    $prenezFind = DB::table('sgprenhezs')
                        ->where([
                                ['id_serie',$serie->id],
                                ['id_finca',$id_finca],
                                ])
                        ->get();

                    foreach ($prenezFind as $key) {
                        $fepre = $key->fepre;        
                    }    

                
                    $upadatePrenez = DB::table('sgprenhezs')
                        ->where([
                                ['id_serie',$serie->id],
                                ['id_finca',$id_finca],
                                ['fepre','=',$fepre]
                                ])
                        ->update([
                                   'pre_culminada'   => $culmino,
                                   'updated_at'     =>$timesTamps 
                                 ]);

                    $upadatePrenezHist = DB::table('sgprenhez_historicos')
                        ->where([
                                ['id_serie',$serie->id],
                                ['id_finca',$id_finca],
                                ])
                        ->whereDate('fepre','=',$fepre)
                        ->update([
                                  'pre_culminada'=> $culmino,
                                  'updated_at'  => $timesTamps  
                                 ]);    
                    
                    # Luego Actualizamos el estaus del registro en la tabla de operaciones
                    $procesosUpdate = DB::table('sgauto_operations')
                            ->where([
                                    ['id',$request->idoperation[$i]],
                                    ['finca_id',$id_finca],
                                    ])
                            ->update([
                                      'status'     => $status,
                                      'updated_at' => $timesTamps,
                                     ]);
                

                } # End For.
            } # /. End for

        } # End else

        return back()->with('ejecutar','ok');
        
    }

    public function update_autooperation_parto(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','operation.reproduccion.update');

        

        $user_id = auth()->id();

        # Meses de prenez
        $proceso = \App\Models\sgauto_operation::findOrFail($request->idop);

        $fechaRegistrada    = $proceso->fecha;
        $mespreRegistrado   = $proceso->mesespre;

        # Fecha Estimada de Prenez actual
        $festPreActual  =  Carbon::parse($fechaRegistrada)->subMonth($mespreRegistrado);

        # Al existir una modificacion en la fecha calculamos la fecha de prenez nuevamente.
        $mesesPre = Carbon::parse($festPreActual)->diffInMonths($request->fecha);

        try {

            if ($request->partomorocho=="1") {
              
                # Parto morocho #

                # Vivo | Vivo

                if ($request->condinac =="1" && $request->condinac2 =="1" ) {
                    
                    $autoProcess = DB::table('sgauto_operations')
                        ->where([
                                ['id',$request->idop],
                                ['finca_id',$id_finca],
                                ])
                        ->update([
                                  
                                  # Cria 1
                                  'cria1'           => $request->cria1,
                                  'cria_chipt1'     => $request->cria_chipt1,    
                                  'sexo1'           => $request->sexo1, 
                                  'condi_corp1'     => $request->condicorp1, 
                                  'color_pelaje1'   => $request->color_pelaje1, 
                                  'peso_nac1'       => $request->peso_nac1, 
                                  'obser'           => $request->obser, 
                                  'condi_naci'      => $request->condi_naci,

                                  # Cria 2
                                  'cria2'           => $request->cria2,
                                  'cria_chipt2'     => $request->cria_chipt2,    
                                  'sexo2'           => $request->sexo2, 
                                  'condi_corp2'     => $request->condicorp2, 
                                  'color_pelaje2'   => $request->color_pelaje2, 
                                  'peso_nac2'       => $request->peso_nac2, 
                                  'obser2'          => $request->obser2, 
                                  'condi_naci2'      => $request->condi_naci2,

                                  # Datos Comunes
                                  'raza_crias'      => $request->raza_crias,
                                  'lote'            => $request->lote,
                                  'fecha'           => $request->fecreg,

                                  'status'      => '0',
                                  'user_id'     => $user_id,
                                  
                                 ]);
                }

                # Vivo | Muerto
                if ($request->condinac =="1" && $request->condinac2 =="0" ) {
                    $autoProcess = DB::table('sgauto_operations')
                        ->where([
                                ['id',$request->idop],
                                ['finca_id',$id_finca],
                                ])
                        ->update([
                                  
                                  # Cria 1
                                  'cria1'           => $request->cria1,
                                  'cria_chipt1'     => $request->cria_chipt1,    
                                  'sexo1'           => $request->sexo1, 
                                  'condi_corp1'      => $request->condicorp1, 
                                  'color_pelaje1'   => $request->color_pelaje1, 
                                  'peso_nac1'       => $request->peso_nac1, 
                                  'obser'           => $request->obser, 
                                  'condi_naci'      => $request->condi_naci,
                                  # Cria 2 declarada Muerta
                                  'causa'           => $request->causa,
                                  'obser_muerte'    => $request->obser_muerte,    
                                  'condi_naci2'      => $request->condi_naci2,

                                  # Datos Comunes
                                  'raza_crias'      => $request->raza_crias,
                                  'lote'            => $request->lote,
                                  'fecha'           => $request->fecreg,

                                  'status'      => '0',
                                  'user_id'     => $user_id,
                                  
                                 ]);
                
                }
                # Muerto | Vivo
                if ($request->condinac =="0" && $request->condinac2 =="1" ) {
                    $autoProcess = DB::table('sgauto_operations')
                        ->where([
                                ['id',$request->idop],
                                ['finca_id',$id_finca],
                                ])
                        ->update([
                                  
                                  # Cria 1
                                  'causa'           => $request->causa,
                                  'obser_muerte'    => $request->obser_muerte, 
                                  'condi_naci'      => $request->condi_naci,
                                  
                                  # Cria 2
                                  'cria2'           => $request->cria2,
                                  'cria_chipt2'     => $request->cria_chipt2,    
                                  'sexo2'           => $request->sexo2, 
                                  'condi_corp2'      => $request->condicorp2, 
                                  'color_pelaje2'   => $request->color_pelaje2, 
                                  'peso_nac2'       => $request->peso_nac2, 
                                  'obser2'          => $request->obser2, 
                                  'condi_naci2'     => $request->condi_naci2,

                                  # Datos Comunes
                                  'raza_crias'      => $request->raza_crias,
                                  'lote'            => $request->lote,
                                  'fecha'           => $request->fecreg,

                                  'status'      => '0',
                                  'user_id'     => $user_id,
                                  
                                 ]);

                }
                # Muerto | Muerto
                if ($request->condinac =="0" && $request->condinac2 =="0" ) {
                    $autoProcess = DB::table('sgauto_operations')
                        ->where([
                                ['id',$request->idop],
                                ['finca_id',$id_finca],
                                ])
                        ->update([
                                  
                                  # Cria 1
                                  'causa'           => $request->causa,
                                  'obser_muerte'    => $request->obser_muerte, 
                                  'condi_naci'      => $request->condi_naci,
                                  
                                  # Cria 2
                                  'condi_naci2'     => $request->condi_naci2,

                                  # Datos Comunes
                                  'raza_crias'      => $request->raza_crias,
                                  'fecha'           => $request->fecreg,

                                  'status'      => '0',
                                  'user_id'     => $user_id,
                                  
                                 ]);

                }
            } else {
                # Parto Unico
                if ($request->condinac=="1") {
                    # Vivo
                    $autoProcess = DB::table('sgauto_operations')
                        ->where([
                                ['id',$request->idop],
                                ['finca_id',$id_finca],
                                ])
                        ->update([
                                  'cria1'           => $request->cria1,
                                  'cria_chipt1'     => $request->cria_chipt1,    
                                  'sexo1'           => $request->sexo1, 
                                  'condi_corp1'      => $request->condicorp1, 
                                  'color_pelaje1'   => $request->color_pelaje1, 
                                  'peso_nac1'       => $request->peso_nac1, 
                                  'obser'           => $request->obser, 
                                  # Datos Comunes
                                  'raza_crias'      => $request->raza_crias,
                                  'lote'            => $request->lote,
                                  'fecha'           => $request->fecreg,

                                  'status'      => '0',
                                  'user_id'     => $user_id,
                                  
                                 ]);
                }else{
                    # Muerto
                    $autoProcess = DB::table('sgauto_operations')
                        ->where([
                                ['id',$request->idop],
                                ['finca_id',$id_finca],
                                ])
                        ->update([
                                  # Datos de Muertes
                                  'obser_muerte'    => $request->obser_muerte,
                                  'causa'           => $request->causa,  
                                  # Datos Comunes
                                  'raza_crias'      => $request->raza_crias,
                                  'fecha'           => $request->fecreg,
                                  # Datos de auditoria
                                  'status'      => '0',
                                  'user_id'     => $user_id,
                                  
                                 ]);
                }
            }

            return back()->with('update', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }


    }




}
