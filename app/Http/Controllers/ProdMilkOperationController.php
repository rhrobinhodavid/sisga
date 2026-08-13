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
use App\Models\sgAuto_ProductionMilk as ProductionMilk;
use App\Models\sgAutoOutMilk as OutMilk;
use App\Models\sgtanque as TanqueMilk;
use App\Models\sgfinca as Finca;
use App\Models\sgsaladeordeno as SalaOrdeno;
use App\Models\sgAutoOutResumenMilk as OutResumenMilk;
use App\Models\sgOperationLecaMilk  as OperationLeca;


use App\Models\sgSalidaLeche as SalidaLeche;
use App\Models\sgAjusteRemanenteOperation as AjusteRemaOperation;
use App\Models\sgAjusteRemanente as AjusteRemanente;

# use App\Jobs\sgAuto_ProductionMilk;
use App\Events\OperationMilkEvent;
use App\Notifications\OperationMilk;

# use App\Jobs\sgAutoOutMilk;
use App\Events\OperationOutMilkEvent;
use App\Notifications\OperationOutMilk;

use App\Events\OperationPesajeMilkEvent;
use App\Notifications\OperationPesajeMilk;

use App\Events\AjusteRemanenteOperationEvent;
use App\Notifications\AjusteRemanenteOperation;



class ProdMilkOperationController extends Controller
{
    
    public function rg_operation_prodmilk (Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','operation.produccion');

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $fechaHoy = Carbon::now()->format('Y-m-d');
        
       # if ( is_null($request->serie) ) {
            /*
           $operationsProcess = DB::table('sg_auto__production_milks')
                ->select('sg_auto__production_milks.id','sg_auto__production_milks.fecha','sg_auto__production_milks.cant','sg_auto__production_milks.ltam','sg_auto__production_milks.ltpm','sg_auto__production_milks.ltcria','sg_auto__production_milks.ltcria_am','sg_auto__production_milks.ltcria_pm','sg_auto__production_milks.destinoentrega','sg_auto__production_milks.vaquera','sg_auto__production_milks.status','sg_auto__production_milks.id_tanque','sgtanques.nombre','users.name','sg_auto__production_milks.id_finca','sg_auto__production_milks.created_at','users.sigla_user','sg_auto__production_milks.entrada')

                    ->join('sgtanques','sgtanques.id','=','sg_auto__production_milks.id_tanque')
                    ->join('users','users.id','=','sg_auto__production_milks.user_id')
                    ->where([
                            ['sg_auto__production_milks.id_finca',$id_finca],
                            ])
                    ->orderBy('sg_auto__production_milks.created_at','DESC')
                    ->get();
            */
        # } else {
            $operationsProcess = DB::table('sg_auto__production_milks')
                ->select('sg_auto__production_milks.id','sg_auto__production_milks.fecha','sg_auto__production_milks.cant','sg_auto__production_milks.ltam','sg_auto__production_milks.ltpm','sg_auto__production_milks.ltcria','sg_auto__production_milks.ltcria_am','sg_auto__production_milks.ltcria_pm','sg_auto__production_milks.destinoentrega','sg_auto__production_milks.vaquera','sg_auto__production_milks.status','sg_auto__production_milks.id_tanque','sgtanques.nombre','users.name','sg_auto__production_milks.id_finca','sg_auto__production_milks.created_at','users.sigla_user','sg_auto__production_milks.entrada')

                ->join('sgtanques','sgtanques.id','=','sg_auto__production_milks.id_tanque')
                ->join('users','users.id','=','sg_auto__production_milks.user_id')
                ->where([
                        ['sg_auto__production_milks.id_finca',$id_finca],
                        ])
                ->orderBy('sg_auto__production_milks.created_at','DESC')
                ->get();
        # }

        $tanque = TanqueMilk::where('id_finca',$id_finca)->get();

        $salaOrdenho = SalaOrdeno::where('id_finca',$id_finca)->get();

            
        return view('operation.vista_registro_prod_milk',get_defined_vars());
    }
 
    public function view_op_produccion_register (Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','operation.produccion');

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $fechaHoy = Carbon::now()->format('Y-m-d');
        

        $tanque = DB::table('sgtanques')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->get();      

        $salaOrdenho = DB::table('sgsaladeordenos')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->get();

        
        return view('operation.vista_create_prod_milk',get_defined_vars());    
    }

    public function save_operation_produccion_register (Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','operation.produccion.save');

        $user_id = auth()->id();
        $userId = $user_id;

        # Validamos previamente antes de salvar el registro
        
        if($request->lentrada > $request->capacidaddisponible){
            return back()->with('tanque','sindispon');
        }

        
        # 0.- Si los valores de Produccion Son Nulls entonces emitimos el mensaje 
        if(is_null($request->lam) && is_null($request->lpm)){
            return back()->with('prod','nulo');
        }
      

        try {
            
            $ltcria = $request->lcrias_am + $request->lcrias_pm;

            $newRegister = new ProductionMilk;

                $newRegister->fecha             = $request->fecha;
                $newRegister->cant              = $request->lttotales;
                $newRegister->ltam              = $request->lam;
                $newRegister->ltpm              = $request->lpm;
                $newRegister->ltcria            = $ltcria;
                $newRegister->ltcria_am         = $request->lcrias_am;
                $newRegister->ltcria_pm         = $request->lcrias_pm;
                $newRegister->destinoentrega    = $request->destino;
                $newRegister->vaquera           = $request->salaordenho;
                $newRegister->status            = '0';
                $newRegister->entrada           = $request->lentrada;
                $newRegister->id_tanque         = $request->tanque;
                $newRegister->user_id           = $userId;    
                $newRegister->id_finca          = $id_finca;
            
            $newRegister->save();

            #auth()->user()->notify(new OperationMilk($newRegister));
            event(new OperationMilkEvent($newRegister)); 

            return redirect()->route('operation_prodmilk',$id_finca);

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
       
    }

    public function ejecutar_operation_produccion(Request $request, $id_finca)
    {
        #return $request;

        Gate::authorize('haveaccess','operation.produccion.ejecutar');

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
                
                $updateProceso = ProductionMilk::findOrFail($request->idoperation[$i]);
                $updateProceso->status = '2';
                $updateProceso->save();
            }

        }elseif($request->status=="3"){

            if ($request->idoperation==null) {
                return back()->with('proccess','sr');
            }

            for($i=0; $i < $cont; $i++){    
                
                $deleteProceso = ProductionMilk::findOrFail($request->idoperation[$i]);
                $deleteProceso->delete();
            }
        }else{
        
            if ($request->idoperation==null) {
                return back()->with('proccess','sr');
            } else { 
            
                #recorremos el Array
                for($i=0; $i < $cont; $i++){    

                    $proceso = ProductionMilk::findOrFail($request->idoperation[$i]);

                    # Validacion extra | no se puede aprobar un registro en revision
                    if ($request->status==1 && $proceso->status==2) {
                        return back()->with('registro','revision'); 
                    }

                    # Obtenemos primero informacion del tanque.
                    $tanque = TanqueMilk::findOrFail($proceso->id_tanque);
                    $capacidad  = $tanque->capacidad;
                    $queda      = $tanque->queda; 

                    $sumQuedaTotales = $queda + $proceso->entrada;

                    # Luego Validamos que el tanque no este lleno por cada registro.  
                    if($sumQuedaTotales > $capacidad){
                        return back()->with('capacidad',$proceso->id);
                    }    

                    # Ubicamos si existen registrios en la tabla sglecrs
                    $regDiario = DB::table('sglecrs')
                        ->where([
                                ['id_finca',$id_finca],
                                ['id_tanque',$proceso->id_tanque],
                                ])
                        ->whereDate('fecha', $proceso->fecha)
                        ->get();


                    # Guardamos en la tabla sglecrs segun sea el caso Produccion AM, PM o Ambas

                    # Para poder registrar cada momnento del pesaje se debe tener encuenta los siguientes escenarios
                    # 1.- Hay produccion AM y No hay produccion PM  
                    if(!is_null($proceso->ltam) && is_null($proceso->ltpm)){

                        if ($regDiario->count()>0) {
                            
                            foreach ($regDiario as $item) {
                                $cantExist       = $item->cant;
                                $ltcriaExist     = $item->ltcria;
                                $lpmExist        = $item->ltpm; 
                                $ltcria_amExist  = $item->ltcria_am;
                                $ltcria_pmExist  = $item->ltcria_pm;
                                $status_amExist  = $item->status_am;
                                $status_pmExist  = $item->status_pm;
                                $statusExist     = $item->status;
                                $cant_entradaExist = $item->cant_entrada;
                            }   

                            $cant        = $cantExist +  $proceso->ltam + $proceso->ltcria_am;
                            $cantEntrada = $cant_entradaExist +  $proceso->ltam;

                            # Para efectos internos y no afectar la suma en los valores colocaremos 
                            
                            # El valor de ltpm a 0 si el valor viene vacio o nulo del Form
                            $retValLtpm = (is_null($proceso->ltpm) || (!$proceso->ltpm >0)) ? $lpmExist : $proceso->ltpm;

                            # El valor para las crias pm
                            $retValLtcria_pm = (is_null($proceso->ltcria_pm) || (!$proceso->ltcria_pm>0) ) ? $ltcria_pmExist : $proceso->ltcria_pm;

                            # Sino Creamos el registro
                            $ltCrias = $proceso->ltcria_am + $retValLtcria_pm;
                            
                            # Validamos los status para AM y PM
                            $status_am = ($proceso->ltam>0) ? "0" : "1" ;
                            $status_pm = ($proceso->ltpm>0) ? "0" : "1" ;


                            $newRegister = DB::table('sglecrs')
                                ->where([
                                        ['id_finca', $id_finca],
                                        ['id_tanque',$proceso->id_tanque],
                                        ])
                                ->whereDate('fecha', $proceso->fecha)
                                ->update([
                                            'fecha'             => $proceso->fecha,
                                            'cant'              => $cant,
                                            'ltam'              => $proceso->ltam,
                                            'ltpm'              => $retValLtpm,
                                            'ltcria'            => $ltCrias,
                                            'ltcria_pm'         => $retValLtcria_pm,
                                            'ltcria_am'         => $proceso->ltcria_am,
                                            'destinoentrega'    => $proceso->destinoentrega,
                                            'vaquera'           => $proceso->vaquera,
                                            'id_tanque'         => $proceso->id_tanque,
                                            'id_finca'          => $id_finca,
                                            'status'            => "0", # Inicia en 0 ya que lo habilita para cerrarlo a 1 
                                            'cant_entrada'      => $proceso->entrada,
                                            'status_am'         => $status_am,
                                            'status_pm'         => $status_pm  
                                         ]);
                        } else {

                            # Validamos Si el Valor de AM es mayor a 0 colcar el estatus en 0 sino no en 1 
                            $status_am = ($proceso->ltam>0) ? "0" : "1" ;
                            $status_pm = ($proceso->ltpm>0) ? "0" : "1" ;

                            # Para efectos internos y no afectar la suma en los valores colocaremos 
                            # El valor de ltpm a 0 si el valor viene vacio o nulo del Form
                            $retValLtpm = (is_null($proceso->ltpm)) ? 0 : $proceso->ltpm;
                            $retValLtcria_pm = (is_null($proceso->ltcria_pm) || (!$proceso->ltcria_pm>0) ) ? 0 : $proceso->ltcria_pm;
                         
                            # Sino Creamos el registro
                            $ltCrias = $proceso->ltcria_am + $retValLtcria_pm;

                            $newRegister = \App\Models\sglecr::create([
                                    'fecha'             => $proceso->fecha,
                                    'cant'              => $proceso->cant,
                                    'ltam'              => $proceso->ltam,
                                    'ltpm'              => $retValLtpm,
                                    'ltcria'            => $ltCrias,
                                    'ltcria_pm'         => $retValLtcria_pm,
                                    'ltcria_am'         => $proceso->ltcria_am,
                                    'destinoentrega'    => $proceso->destinoentrega,
                                    'vaquera'           => $proceso->vaquera,
                                    'id_tanque'         => $proceso->id_tanque,
                                    'id_finca'          => $id_finca,
                                    'status'            => "0", # Inicia en 0 ya que lo habilita para cerrarlo a 1 
                                    'cant_entrada'      => $proceso->entrada,
                                    'status_am'         => $status_am, # Como el Valor Am el valor es 0, inicia cerrado o inabilitado
                                    'status_pm'         => "1",
                            ]);
                        }
                    }

                    # 2.- Hay produccion PM y no hay produccion AM
                    if(is_null($proceso->ltam) && !is_null($proceso->ltpm)){

                        if ($regDiario->count()>0) {
                            
                            foreach ($regDiario as $item) {
                                $cantExist       = $item->cant;
                                $ltcriaExist     = $item->ltcria;
                                $lamExist        = $item->ltam; 
                                $lpmExist        = $item->ltpm;
                                $ltcria_amExist  = $item->ltcria_am;
                                $ltcria_pmExist  = $item->ltcria_pm;
                                $status_amExist  = $item->status_am;
                                $status_pmExist  = $item->status_pm;
                                $statusExist     = $item->status;
                                $cant_entradaExist = $item->cant_entrada;
                            }   

                            $cant        = $cantExist +  $proceso->ltpm + $proceso->ltcria_pm;
                            $cantEntrada = $cant_entradaExist +  $proceso->ltpm;

                            # Para efectos internos y no afectar la suma en los valores colocaremos 
                            # El valor de ltpm a 0 si el valor viene vacio o nulo del Form
                            $retValLtam = (is_null($proceso->ltam) || (!$proceso->ltam >0)) ? $lamExist : $proceso->ltam;

                            # El valor para las crias pm
                            $retValLtcria_am = (is_null($proceso->ltcria_am) || (!$proceso->ltcria_am>0) ) ? $ltcria_amExist : $proceso->ltcria_am;

                            # Sino Creamos el registro
                            $ltCrias = $proceso->ltcria_am + $retValLtcria_am;
                            
                            # Validamos los status para AM y PM
                            $status_am = ($proceso->ltam>0) ? "0" : "1" ;
                            $status_pm = ($proceso->ltpm>0) ? "0" : "1" ;


                            $newRegister = DB::table('sglecrs')
                                ->where([
                                        ['id_finca',$id_finca],
                                        ['id_tanque',$proceso->id_tanque],
                                        ])
                                ->whereDate('fecha', $proceso->fecha)
                                ->update([
                                            'fecha'             => $proceso->fecha,
                                            'cant'              => $cant,
                                            'ltam'              => $retValLtam,
                                            'ltpm'              => $proceso->ltpm,
                                            'ltcria'            => $ltCrias,
                                            'ltcria_pm'         => $proceso->ltcria_pm,
                                            'ltcria_am'         => $retValLtcria_am,
                                            'destinoentrega'    => $proceso->destinoentrega,
                                            'vaquera'           => $proceso->vaquera,
                                            'id_tanque'         => $proceso->id_tanque,
                                            'id_finca'          => $id_finca,
                                            'status'            => "0", # Inicia en 0 ya que lo habilita para cerrarlo a 1 
                                            'cant_entrada'      => $proceso->entrada,
                                            'status_am'         => $status_am,
                                            'status_pm'         => $status_pm  
                                         ]);


                        } else {

                            # Validamos Si el Valor de AM es mayor a 0 colcar el estatus en 0 sino no en 1 
                            $status_am = ($proceso->ltam>0) ? "0" : "1" ;
                            $status_pm = ($proceso->ltpm>0) ? "0" : "1" ;

                            
                            # Para efectos internos y no afectar la suma en los valores colocaremos 
                            # El valor de ltpm a 0 si el valor viene vacio o nulo del Form
                            $retValLtam = (is_null($proceso->ltam) || (!$proceso->ltam >0)) ? 0 : $proceso->ltam;
                            # El valor para las crias pm
                            $retValLtcria_am = (is_null($proceso->ltcria_am) || (!$proceso->ltcria_am>0) ) ? 0 : $proceso->ltcria_am;

                            # Sino Creamos el registro
                            $ltCrias = $retValLtcria_am + $proceso->ltcria_pm;

                            $newRegister = \App\Models\sglecr::create([
                                    'fecha'             => $proceso->fecha,
                                    'cant'              => $proceso->lttotales,
                                    'ltam'              => $retValLtam,
                                    'ltpm'              => $proceso->ltpm,
                                    'ltcria'            => $ltCrias,
                                    'ltcria_pm'         => $proceso->ltcria_pm,
                                    'ltcria_am'         => $retValLtcria_am,
                                    'destinoentrega'    => $proceso->destinoentrega,
                                    'vaquera'           => $proceso->vaquera    ,
                                    'id_tanque'         => $proceso->id_tanque,
                                    'id_finca'          => $id_finca,
                                    'status'            => "0", # Inicia en 0 ya que lo habilita para cerrarlo a 1 
                                    'cant_entrada'      => $proceso->entrada,
                                    'status_am'         => $status_am, # Como el Valor Am el valor es 0, inicia cerrado o inabilitado
                                    'status_pm'         => $status_pm,
                            ]);
                        }
                    }

                    # 3.- Hay Produccion Am y PM
                    if(!is_null($proceso->ltam) && !is_null($proceso->ltpm)){

                        if ($regDiario->count()>0) {
                            
                           foreach ($regDiario as $item) {
                                $cantExist       = $item->cant;
                                $ltcriaExist     = $item->ltcria;
                                $lamExist        = $item->ltam; 
                                $lpmExist        = $item->ltpm; 
                                $ltcria_amExist  = $item->ltcria_am;
                                $ltcria_pmExist  = $item->ltcria_pm;
                                $status_amExist  = $item->status_am;
                                $status_pmExist  = $item->status_pm;
                                $statusExist     = $item->status;
                                $cant_entradaExist = $item->cant_entrada;
                            }   

                                        
                            # El valor de ltpm a 0 si el valor viene vacio o nulo del Form
                            $retValLtam = ($proceso->ltam<$lamExist ) ? $lamExist : $proceso->ltam;
                            $retValLtpm = ($proceso->ltpm<$lpmExist ) ? $lpmExist : $proceso->ltpm;

                            # El valor para las crias am
                            $retValLtcria_am = ($proceso->ltcria_am<$ltcria_amExist) ? $ltcria_amExist : $proceso->ltcria_am;

                            # El valor para las crias pm
                            $retValLtcria_pm = ($proceso->ltcria_pm<$ltcria_pmExist) ? $ltcria_pmExist : $proceso->ltcria_pm;

                            # Sino Creamos el registro
                            $ltCrias = $retValLtcria_am + $retValLtcria_pm;
                            
                            $cant        = $retValLtam + $retValLtcria_am + $retValLtpm + $retValLtcria_pm; 
                            $cantEntrada = $retValLtam + $retValLtpm;

                            # Validamos los status para AM y PM
                            $status_am = ($proceso->ltam>0) ? "0" : "1" ;
                            $status_pm = ($proceso->ltpm>0) ? "0" : "1" ;


                            $newRegister = DB::table('sglecrs')
                                ->where([
                                        ['id_finca',$id_finca],
                                        ['id_tanque',$proceso->id_tanque],
                                        ])
                                ->whereDate('fecha', $proceso->fecha)
                                ->update([
                                            'fecha'             => $proceso->fecha,
                                            'cant'              => $cant,
                                            'ltam'              => $retValLtam,
                                            'ltpm'              => $retValLtpm,
                                            'ltcria'            => $ltCrias,
                                            'ltcria_pm'         => $retValLtcria_pm,
                                            'ltcria_am'         => $retValLtcria_am,
                                            'destinoentrega'    => $proceso->destinoentrega,
                                            'vaquera'           => $proceso->vaquera,
                                            'id_tanque'         => $proceso->id_tanque,
                                            'id_finca'          => $id_finca,
                                            'status'            => "0", # Inicia en 0 ya que lo habilita para cerrarlo a 1 
                                            'cant_entrada'      => $cantEntrada,
                                            'status_am'         => $status_am,
                                            'status_pm'         => $status_pm  
                                         ]);

                        } else {

                            # Validamos Si el Valor de AM es mayor a 0 colcar el estatus en 0 sino no en 1 
                            $status_am = ($proceso->ltam>0) ? "0" : "1" ;
                            $status_pm = ($proceso->ltpm>0) ? "0" : "1" ;

                            if (is_null($proceso->ltcria_am) || (is_null($proceso->ltcria_pm)) ) {
                                return back()->with('sin','valor');
                            }

                            # Sino Creamos el registro
                            $ltCrias = $proceso->ltam  + $proceso->ltcria_pm;

                            $newRegister = \App\Models\sglecr::create([
                                    'fecha'             => $proceso->fecha,
                                    'cant'              => $proceso->cant,
                                    'ltam'              => $proceso->ltam,
                                    'ltpm'              => $proceso->ltpm,
                                    'ltcria'            => $ltCrias,
                                    'ltcria_pm'         => $proceso->ltcria_pm,
                                    'ltcria_am'         => $proceso->ltcria_am,
                                    'destinoentrega'    => $proceso->destinoentrega,
                                    'vaquera'           => $proceso->vaquera,
                                    'id_tanque'         => $proceso->id_tanque,
                                    'id_finca'          => $id_finca,
                                    'status'            => "0", # Inicia en 0 ya que lo habilita para cerrarlo a 1 
                                    'cant_entrada'      => $proceso->entrada,
                                    'status_am'         => $status_am, 
                                    'status_pm'         => $status_pm,
                            ]);
                        }
                    }


                    # Creamos la entrada en el tanque.
                    $updateRegister = \App\Models\sgtanque::findOrFail($proceso->id_tanque);


                        # Guardamos en la tabla Tanque

                        $entradaTotal = $updateRegister->entrada + $proceso->entrada; 
                        $queda        = $updateRegister->queda + $proceso->entrada;

                        $updateRegister->entrada = $entradaTotal;
                        $updateRegister->queda   = $queda;                                    
                    
                    $updateRegister->save();
                    

                    $procesosUpdate = DB::table('sg_auto__production_milks')
                        ->where([
                                ['id',$request->idoperation[$i]],
                                ['id_finca',$id_finca],
                                ])
                        ->update([
                                  'status'     => $status,
                                  'updated_at' =>$timesTamps
                                 ]);
                } # Fin del for

            } # Fin del else
        }
        
        return back()->with('ejecutar','ok');
    }


    public function update_operation_produccion(Request $request, $id_finca)
    {
    
        Gate::authorize('haveaccess','operation.produccion.update');

        $user_id = auth()->id();

        try {
            
            $id = $request->idop;

            $updateOperationProduction = ProductionMilk::findOrFail($id);

                $ltcria = $request->lcrias_am_m + $request->lcrias_pm_m;

                $updateOperationProduction->fecha             = $request->fecha_m;
                $updateOperationProduction->cant              = $request->lttotales_m;
                $updateOperationProduction->ltam              = $request->lam_m;
                $updateOperationProduction->ltpm              = $request->lpm_m;
                $updateOperationProduction->ltcria            = $ltcria;
                $updateOperationProduction->ltcria_am         = $request->lcrias_am_m;
                $updateOperationProduction->ltcria_pm         = $request->lcrias_pm_m;
                $updateOperationProduction->destinoentrega    = $request->destino_m;
                $updateOperationProduction->vaquera           = $request->salaordenho_m;
                $updateOperationProduction->status            = '0';
                $updateOperationProduction->entrada           = $request->lentrada_m;
                $updateOperationProduction->id_tanque         = $request->tanque_m;


            $updateOperationProduction->save();

            return back()->with('update', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }

    public function eliminar_operation_produccion(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','operation.produccion.delete');
        
        $id = $request->id; 

        $autoProcess = ProductionMilk::findOrFail($id);
 
        try {
            $autoProcess->delete();       

            return back()->with('mensaje', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }

    # Operaciones de Salida de Leche 
    public function rg_operation_outmilk(Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','operation.produccion');

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $fechaHoy = Carbon::now()->format('Y-m-d');
        
        $operationsProcess = DB::table('sg_auto_out_resumen_milks')
                ->select('sg_auto_out_resumen_milks.id','sg_auto_out_resumen_milks.fecha','sg_auto_out_resumen_milks.cliente','sg_auto_out_resumen_milks.caso','sg_auto_out_resumen_milks.cant_salida','sg_auto_out_resumen_milks.cant_entregada','sg_auto_out_resumen_milks.difmanejo','sg_auto_out_resumen_milks.resp','sg_auto_out_resumen_milks.observ','sg_auto_out_resumen_milks.status','sg_auto_out_resumen_milks.id_tanque','sg_auto_out_resumen_milks.id_finca','sg_auto_out_resumen_milks.user_id','users.sigla_user','users.name', 'sg_auto_out_resumen_milks.created_at', 'sgtanques.nombre')
                ->join('sgtanques','sgtanques.id','=','sg_auto_out_resumen_milks.id_tanque')
                ->join('users','users.id','=','sg_auto_out_resumen_milks.user_id')
                ->where([
                        ['sg_auto_out_resumen_milks.id_finca',$id_finca],
                        ])
                ->orderBy('sg_auto_out_resumen_milks.created_at','DESC')
                ->get();
        

        $tanque = TanqueMilk::where('id_finca',$id_finca)->get();

        $salaOrdenho = SalaOrdeno::where('id_finca',$id_finca)->get();

        return view('operation.vista_registro_out_milk',get_defined_vars());

    }

    public function view_op_out_register(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','operation.produccion');

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $tanque = \App\Models\sgtanque::where('id_finca',$id_finca)->get();

        $tipoQueso = DB::table('sgtipoquesos')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->get();

        $destinoSalida = DB::table('sgdestinosalidas')->get();    

        $salidas = DB::table('sglecrs')
            ->where([
                    ['id_finca',$id_finca],
                    ['status',0],

                    ])
            ->get();

        #return $request->tanque;    
        
        if(!empty($request->tanque) ){
           $salidas = $salidas->where('id_tanque',$request->tanque);
           return response()->json($salidas); 
        }    

        $fechaHoy = Carbon::now()->format('Y-m-d');   
        
        return view('operation.vista_create_out_milk',get_defined_vars());    

    }

    public function save_operation_out_register (Request $request, $id_finca)
    {

    
        Gate::authorize('haveaccess','operation.produccion.save');

        $user_id = auth()->id();
        $userId = $user_id;

        if ($request->caso=="V") {
            # Validamos los campos.
            $request->validate([
                'fecha'            =>['required', ],
                'tanque'           =>['required', ],
                'cant'             =>['required', ],
                'cant_entregada'   =>['required', ],
                'cliente'          =>['required', ],
            ]);
        }  

        if($request->caso=="Q"){
            # Validamos los campos.
            $request->validate([
                'fecha'            =>['required', ],
                'tanque'           =>['required', ],
                'cant'             =>['required', ],
                'cant_entregada'   =>['required', ],
                'tipoqueso'        =>['required', ],
                'qproducido'       =>['required', ],
                'leche_procesada'  =>['required', ],
            ]);
        }

        if($request->caso=="O"){
            # Validamos los campos.
            $request->validate([
                'fecha'            =>['required', ],
                'tanque'           =>['required', ],
                'cant'             =>['required', ],
                'cant_entregada'   =>['required', ],
                'observ'           =>['required', ],
            ]);
        }

        $resp = \App\Models\User::findOrFail($userId);

        #$idRegLec = explode(',',$request->idsalida);

        $idRegLec = json_decode($request->idsalida);

        $countID = count($idRegLec);

        $timesTamps = Carbon::now()->toDateTimeString();

        try {
           
            # Aca ingresamos el resumen 
            $newRegister = new OutResumenMilk;

                $newRegister->fecha          = $request->fecha;
                $newRegister->cliente        = $request->cliente;
                $newRegister->caso           = $request->caso;
                $newRegister->cant_salida    = $request->cant;
                $newRegister->cant_entregada = $request->cant_entregada;
                $newRegister->difmanejo      = $request->difmanejo;
                $newRegister->resp           = $resp->sigla_user;
                $newRegister->observ         = $request->observ;
                $newRegister->status         = '0';
                $newRegister->temperatura    = $request->temperatura;
                $newRegister->id_tanque      = $request->tanque;
                $newRegister->user_id        = $userId;
                $newRegister->id_finca       = $id_finca;

            $newRegister->save();
           
            event(new OperationOutMilkEvent($newRegister)); 

            # Consultamos el ultimo registro del resumen y obtenemos el id
            $OutResumenMilkLast = DB::table('sg_auto_out_resumen_milks')
                ->select(DB::raw('MAX(id) as Id'))
                ->whereDate('fecha',$request->fecha) 
                ->get();
            foreach ($OutResumenMilkLast as $value) {
                $idResumen = $value->Id; 
            }    
            
    
            for ($i=0; $i < $countID ; $i++) { 
            
                # Obtenemos la informacion del registro
                $sgLecRegs = \App\Models\sglecr::findOrFail($idRegLec[$i]->id);

                $remanente = ($request->caso=="Q") ? $request->remanente : null ;

                if( (!is_null($idRegLec[$i]->am)) && (!is_null($idRegLec[$i]->pm)) ){

                    $newRegisterAPM = OutMilk::updateOrCreate([
                         'fecha_prod'      => $idRegLec[$i]->fecha,
                         'resumen_id' => $idResumen
                        ], 
                        [
                            'fecha'         =>$request->fecha,
                            'cant_salida'   =>$request->cant,
                            'cliente'       =>$request->cliente,
                            'caso'          =>$request->caso,
                            'resp'          =>$resp->sigla_user,
                            'ltam'          =>$idRegLec[$i]->am,
                            'ltpm'          =>$idRegLec[$i]->pm,
                            'fecha_prod'    =>$sgLecRegs->fecha,
                            'observ'        =>$request->observ,
                            'cant_entregada'=>$request->cant_entregada,
                            'difmanejo'     =>$request->difmanejo,
                            'lecheprocesada'=>$request->leche_procesada,
                            'quesoproducido'=>$request->qproducido,
                            'factor'        =>$request->factor,
                            'remanente'     =>$remanente,
                            'tipoqueso_id'  =>$request->tipoqueso,
                            'id_tanque'     =>$request->tanque,
                            'temperatura'   =>$request->temperatura,
                            'id_finca'      =>$id_finca,
                            'user_id'       =>$userId,
                            'status'        =>"0",
                            'resumen_id'    => $idResumen
                        ]
                    );

                    # Actualizamos 

                    $sgLecRegs->status_am = '1';
                    $sgLecRegs->status_pm = '1';
                    $sgLecRegs->status    = '1';
                $sgLecRegs->save();
                }

                if((!is_null($idRegLec[$i]->am)) && (is_null($idRegLec[$i]->pm))){
                    # Actualiza AM
                    $newRegisterAM = OutMilk::updateOrCreate(
                        ['fecha_prod' => $idRegLec[$i]->fecha,
                         'resumen_id' => $idResumen,
                        ], # Parametores de Comparacion
                        [
                            'fecha'         =>$request->fecha,
                            'cant_salida'   =>$request->cant,
                            'cliente'       =>$request->cliente,
                            'caso'          =>$request->caso,
                            'resp'          =>$resp->sigla_user,
                            'ltam'          =>$idRegLec[$i]->am,
                          # 'ltpm'          =>$idRegLec[$i]->pm,
                            'fecha_prod'    =>$sgLecRegs->fecha,
                            'observ'        =>$request->observ,
                            'cant_entregada'=>$request->cant_entregada,
                            'difmanejo'     =>$request->difmanejo,
                            'lecheprocesada'=>$request->leche_procesada,
                            'quesoproducido'=>$request->qproducido,
                            'factor'        =>$request->factor,
                            'remanente'     =>$remanente,
                            'tipoqueso_id'  =>$request->tipoqueso,
                            'id_tanque'     =>$request->tanque,
                            'temperatura'   =>$request->temperatura,
                            'id_finca'      =>$id_finca,
                            'user_id'       =>$userId,
                            'status'        =>"0",
                            'resumen_id'    => $idResumen
                        ]  # Valores para Actualizar
                    );

                     # Actualizamos 
                    $sgLecRegs->status_am = '1';
                $sgLecRegs->save();
                }

                if((is_null($idRegLec[$i]->am)) && (!is_null($idRegLec[$i]->pm))) {
                    # Actualiza PM
                    $newRegisterPM = OutMilk::updateOrCreate(
                        ['fecha_prod'   => $idRegLec[$i]->fecha,
                         'resumen_id'   => $idResumen,
                        ], # Parametores de Comparacion
                        [
                            'fecha'         =>$request->fecha,
                            'cant_salida'   =>$request->cant,
                            'cliente'       =>$request->cliente,
                            'caso'          =>$request->caso,
                            'resp'          =>$resp->sigla_user,
                          # 'ltam'          =>$idRegLec[$i]->am,
                            'ltpm'          =>$idRegLec[$i]->pm,
                            'fecha_prod'    =>$sgLecRegs->fecha,
                            'observ'        =>$request->observ,
                            'cant_entregada'=>$request->cant_entregada,
                            'difmanejo'     =>$request->difmanejo,
                            'lecheprocesada'=>$request->leche_procesada,
                            'quesoproducido'=>$request->qproducido,
                            'factor'        =>$request->factor,
                            'remanente'     =>$remanente,
                            'tipoqueso_id'  =>$request->tipoqueso,
                            'id_tanque'     =>$request->tanque,
                            'temperatura'   =>$request->temperatura,
                            'id_finca'      =>$id_finca,
                            'user_id'       =>$userId,
                            'status'        =>"0",
                            'resumen_id'    => $idResumen
                        ]  # Valores para Actualizar
                    );
                     # Actualizamos 

                    $sgLecRegs->status_pm = '1';
                $sgLecRegs->save();
                }
                
                # Consultamos los estatus
                $sgLecRegsStatus = \App\Models\sglecr::findOrFail($idRegLec[$i]->id);

                    if($sgLecRegsStatus->status_am && $sgLecRegsStatus->status_pm){
                        $sgLecRegsStatus->status = '1';
                    }else{
                        $sgLecRegsStatus->status = '0';
                    }

                $sgLecRegsStatus->save();

            }

            return redirect()->route('operation_outmilk',$id_finca);

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
       
    }


    public function ejecutar_operation_out(Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','operation.produccion.ejecutar');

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
                
                $updateProceso = OutResumenMilk::findOrFail($request->idoperation[$i]);
                $updateProceso->status = '2';
                $updateProceso->save();
            }

        }else{
        
            if ($request->idoperation==null) {
                return back()->with('proccess','sr');
            } else { 
                
                
                #recorremos.
                for($i=0; $i < $cont; $i++){    

                    # Resumen de Salida
                    $proceso = OutResumenMilk::findOrFail($request->idoperation[$i]);

                    # Validacion extra | no se puede aprobar un registro en revision
                    if ($request->status==1 && $proceso->status==2) {
                        return back()->with('registro','revision'); 
                    }

                    # Obtenemos primero informacion del tanque.
                    $tanque = TanqueMilk::findOrFail($proceso->id_tanque);

                    $capacidad  = $tanque->capacidad;
                    $salida     = $tanque->salida;
                    $queda      = $tanque->queda; 

                    
                    # Actualizamos el resumen de salida
                    
                    # Validamos si existe el registro en sgResumenSalidaLeche sino lo creamos
                    
                    $existeRegSalida = DB::table('sg_resumen_salida_leches')
                        ->where([
                                ['caso','=',$proceso->caso],
                                ['cliente','=',$proceso->cliente],
                                ])
                        ->whereDate('fecha',$proceso->fecha)
                        ->get();

                    if ($existeRegSalida->count()>0) {
                        
                        foreach ($existeRegSalida as $datoExistente) {
                            $cant_salida    = $datoExistente->cant_salida;
                            $cant_entregada = $datoExistente->cant_entregada;
                            $difmanejo      = $datoExistente->difmanejo;
                        }    
                        #Se hace un update
                        $updateRegSalida = DB::table('sg_resumen_salida_leches')
                            ->where([
                                    ['caso','=',$proceso->caso],
                                    ['cliente','=',$proceso->cliente],
                                    ])
                            ->whereDate('fecha',$proceso->fecha)
                            ->update([
                                    'fecha'   => $proceso->fecha,
                                    'cliente' => $proceso->cliente,
                                    'caso'    => $proceso->caso,
                                    'cant_salida'       => $proceso->cant_salida +  $cant_salida,
                                    'cant_entregada'    => $proceso->cant_entregada + $cant_entregada,
                                    'difmanejo'         => $proceso->difmanejo + $difmanejo, 
                                    'resp'              => $proceso->resp, 
                                    'observ'            => $proceso->observ, 
                                    'id_tanque'         => $proceso->id_tanque, 
                                    'temperatura'       => $proceso->temperatura, 
                                    'id_finca'          => $id_finca,
                                    'user_id'           => $proceso->user_id  
                                     ]);
                        } else{

                            $resumenSalidaReg = new \App\Models\sgResumenSalidaLeche;

                                $resumenSalidaReg->fecha    = $proceso->fecha;
                                $resumenSalidaReg->cliente  = $proceso->cliente;
                                $resumenSalidaReg->caso     = $proceso->caso;       
                                $resumenSalidaReg->cant_salida      = $proceso->cant_salida;
                                $resumenSalidaReg->cant_entregada   = $proceso->cant_entregada;
                                $resumenSalidaReg->difmanejo        = $proceso->difmanejo;
                                $resumenSalidaReg->resp             = $proceso->resp;
                                $resumenSalidaReg->observ           = $proceso->observ; 
                                $resumenSalidaReg->id_tanque        = $proceso->id_tanque;
                                $resumenSalidaReg->temperatura      = $proceso->temperatura;
                                $resumenSalidaReg->id_finca         = $id_finca;
                                $resumenSalidaReg->user_id          = $proceso->user_id;     

                            $resumenSalidaReg->save();

                    }   
                    
                    $updateTanque = \App\Models\sgtanque::findOrFail($proceso->id_tanque);

                         $updateTanque->salida   = $salida + $proceso->cant_entregada;
                         $updateTanque->queda    = $queda - $proceso->cant_entregada; 
                      
                        /*
                        if ($proceso->difmanejo >0 ) {
                            $updateTanque->salida  = ($salida + $proceso->cant_entregada); #- $proceso->difmanejo;
                            $updateTanque->queda   = ($queda - $proceso->cant_entregada ); #+ $proceso->difmanejo;
                                 
                        } else {
                            $updateTanque->salida  = ($salida + $proceso->cant_entregada);
                            $updateTanque->queda   = ($queda - $proceso->cant_entregada);

                        }
                        */    
                    $updateTanque->save();

                    $procesosUpdate = DB::table('sg_auto_out_resumen_milks')
                        ->where([
                                ['id',$request->idoperation[$i]],
                                ['id_finca',$id_finca],
                                ])
                        ->update([
                                  'status'     => $status,
                                  'updated_at' =>$timesTamps
                                 ]);
                
                } # Fin del for


                # Creamos los registro de salida 

                $registrosSalida = DB::table('sg_auto_out_milks')
                    ->where([
                             ['id_finca',$id_finca], 
                             ['resumen_id',$proceso->id]                   
                            ])
                    ->get();


                foreach ($registrosSalida as $itemSalida) {

                     $newRegisterSalida = SalidaLeche::updateOrCreate([
                         'fecha_prod'    => $itemSalida->fecha_prod,
                         'id_finca'      => $itemSalida->id_finca
                        ], 
                        [
                            'fecha'         =>$itemSalida->fecha,
                            'cant_salida'   =>$itemSalida->cant_salida,
                            'cliente'       =>$itemSalida->cliente,
                            'caso'          =>$itemSalida->caso,
                            'resp'          =>$itemSalida->resp,
                            'ltam'          =>$itemSalida->ltam,
                            'ltpm'          =>$itemSalida->ltpm,
                            'fecha_prod'    =>$itemSalida->fecha_prod,
                            'observ'        =>$itemSalida->observ,
                            'id_tanque'     =>$itemSalida->id_tanque,
                            'temperatura'   =>$itemSalida->temperatura,
                            'id_finca'      =>$id_finca,
                            'user_id'       =>$itemSalida->user_id,
                        ]
                    );

                    # En el caso que sea Quesera
                    if ($itemSalida->caso=="Q") {
                        
                        $queseraNewReg = new \App\Models\sgquesera;

                            $queseraNewReg->fecha           = $itemSalida->fecha;
                            $queseraNewReg->lecherecibida   = $itemSalida->cant_entregada;
                            $queseraNewReg->lecheprocesada  = $itemSalida->lecheprocesada;
                            $queseraNewReg->quesoproducido  = $itemSalida->quesoproducido;
                            $queseraNewReg->factor          = $itemSalida->factor;
                            $queseraNewReg->remanente       = $itemSalida->remanente;
                            $queseraNewReg->tipoqueso_id    = $itemSalida->tipoqueso_id;
                            $queseraNewReg->id_finca        = $id_finca;

                        $queseraNewReg->save(); 

                    }
 
                    
                }
                        
            } # Fin del else
        }
        
        return back()->with('ejecutar','ok');
    }

    # Elimina registro de las salidas deiarias de produccion
    public function eliminar_operation_out(Request $request, $id_finca)
    {
        

        Gate::authorize('haveaccess','operation.produccion.delete');

        $timesTamps = Carbon::now()->toDateTimeString();

        $id = $request->id; 

        $autoProcess = OutResumenMilk::findOrFail($id);
        
        $outMilk = DB::table('sg_auto_out_milks')
            ->where([
                    ['id_finca',$id_finca],
                    ['resumen_id','=',$autoProcess->id]
                    ])
            ->get();

        try {

            # Antes de borrar actuializamos los registros de entrada para que esten disponible.
            foreach ($outMilk as $itemOutMilk) {
                # Registro Eliminado habilita el registro para su disponibilidad
                $updateSgLecrs = DB::table('sglecrs')
                    ->where([
                        #    ['ltam','=',$itemOutMilk->ltam],
                        #    ['ltpm','=',$itemOutMilk->ltpm],
                            ['id_finca',$id_finca]
                            ])
                    ->whereDate('fecha',$itemOutMilk->fecha_prod)
                    ->update([
                             'status'       => 0, # Estatus General
                             'status_am'    => 0, # Estatus Am
                             'status_pm'    => 0, # Estatus Pm
                             'updated_at' => $timesTamps 
                             ]);
            }

            # Borramos los registros de la tabla aut_out
            $deleteOutMilk = DB::table('sg_auto_out_milks')
                ->where([
                        ['id_finca',$id_finca],
                        ['resumen_id',$autoProcess->id]
                        ])
                ->delete();

            # Borramos el registro del resumen de salida 
            $autoProcess->delete();       

            return back()->with('mensaje', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }


    # Registro de Operaciones del Pesaje especifico

    public function rg_operation_pesajemilk(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','operation.produccion');


        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $fechaHoy = Carbon::now()->format('Y-m-d');
        
        $operationsProcess = DB::table('sg_operation_leca_milks')
                ->select('sg_operation_leca_milks.id','sg_operation_leca_milks.id_serie','sg_operation_leca_milks.serie','sg_operation_leca_milks.fecha','sg_operation_leca_milks.lt_am','sg_operation_leca_milks.lt_pm','sg_operation_leca_milks.lttotal','sg_operation_leca_milks.status','sg_operation_leca_milks.obser','sg_operation_leca_milks.cant_pezones','sg_operation_leca_milks.dia_tipo','sg_operation_leca_milks.humedad','sg_operation_leca_milks.temperatura','sg_operation_leca_milks.product_gen','sg_operation_leca_milks.cant_gen','sg_operation_leca_milks.product_esp','sg_operation_leca_milks.cant_esp','sg_operation_leca_milks.potrero_id','sg_operation_leca_milks.lote_id','sg_operation_leca_milks.id_finca','sg_operation_leca_milks.user_id','users.sigla_user','users.name','sg_operation_leca_milks.created_at','sgtipologias.nomenclatura','sganims.chipt_id')
                ->join('sganims','sganims.id','=','sg_operation_leca_milks.id_serie')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                ->join('users','users.id','=','sg_operation_leca_milks.user_id')
                ->where([
                        ['sg_operation_leca_milks.id_finca',$id_finca],
                        ])
                ->orderBy('sg_operation_leca_milks.updated_at','DESC')
                ->get();

        $concentrados = DB::table('sg_products')
                    ->select('sg_products.id as producto_id','sg_products.nombre as nombre_producto','sg_categorias.id as categoria_id','sg_categorias.nombre as nombre_categoria','sg_products.stock','sg_products.unidad')
                    ->join('sg_categorias','sg_categorias.id','=','sg_products.categoria_id')
                    ->where([
                            ['sg_products.id_finca',$id_finca],
                            ['sg_products.stock','>',0],
                            ])
                    ->get()->groupBy('nombre_categoria'); 

        # Obtenemos los parametros de Produccion - Variables de Control
        
        $pProd = DB::table('sgparametros_reproduccion_leches')
                ->where([
                        ['id_finca',$id_finca],
                        ])
                ->get();

        if ($pProd->count()>0) {
            foreach ($pProd as $parametro) {
                $tServicio  = $parametro->t_servicio;
                $tRegPrenez = $parametro->t_regprenez;
                $tDescanso  = $parametro->t_descanso;
                $tSecado    = $parametro->diassecado;
                $tLactancia = $parametro->diaslactanciaestimada;
            }
        } else {
            return back()->with('sin','parametros');
        }

        # Obtenemos el valor del tiempo de gestacion ya que esta involucrado en el proceso de produccion
        $pReproductivos = DB::table('sgparametros_reproduccion_animals')
                ->where([
                        ['id_finca',$id_finca],
                        ])
                ->get();


        if ($pReproductivos->count()>0) {
            foreach ($pReproductivos as $parametro) {
                $tGestacion  = $parametro->tiempogestacion;
            }
        } else {
            return back()->with('sin','parametros');
        }
                        
        $potreros = DB::table('sg_potreros')
                ->where([
                        ['id_finca',$id_finca],
                        ])
                ->get();

        $loteOrdeno = DB::table('sglotes')
                ->where([
                        ['id_finca',$id_finca],
                        ['tipo','=','Prod'],
                        ])
                ->get(); 



        return view('operation.vista_registro_pesaje_milk',get_defined_vars());

    }

    public function view_op_pesaje_register(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','operation.produccion');

       #return $request;

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $potreros = DB::table('sg_potreros')
                ->where([
                        ['id_finca',$id_finca],
                        ])
                ->get();

        $loteOrdeno = DB::table('sglotes')
                ->where([
                        ['id_finca',$id_finca],
                        ['tipo','=','Prod'],
                        ])
                ->get();
        

        # Para obtener los IDA Calculados        
        $ida = 'TIMESTAMPDIFF(DAY, sganims.fecup, CURDATE())';

        if(is_null($request->searchserie) && is_null($request->lprod)){
            $query = DB::table('sganims')
                ->select('sganims.id','sganims.serie','sganims.chipt_id','sganims.lprod','sganims.fecprod','sganims.fecup','sganims.fecus','sgprenhezs.fepre','sgprenhezs.fecap','sgprenhezs.intdiaabi',DB::raw($ida." ".'as idacal'), 'sgprenhezs.pre_culminada','sgtipologias.nomenclatura')
                ->join('sgprenhezs','sgprenhezs.id_serie','=','sganims.id')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                ->where([
                        ['sganims.id_finca',$id_finca],
                        ['sganims.lprod','<>',null],
                        ])
                ->orderBy('sganims.serie','ASC');
            $seriesPesaje = $query->get();

        }else{
            $query = DB::table('sganims')
                ->select('sganims.id','sganims.serie','sganims.chipt_id','sganims.lprod','sganims.fecup','sganims.fecprod','sganims.fecus','sgprenhezs.fepre','sgprenhezs.fecap', 'sgprenhezs.intdiaabi', DB::raw($ida." ".'as idacal'), 'sgprenhezs.pre_culminada','sgtipologias.nomenclatura')
                ->join('sgprenhezs','sgprenhezs.id_serie','=','sganims.id')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                ->where([
                        ['sganims.id_finca',$id_finca],
                        ['sganims.lprod','<>',null],
                        ])
                ->orderBy('sganims.serie','ASC');

                $serieSearch = explode(',',$request->searchserie);

                ($request->searchserie==null) ? "":$query->whereIn('sganims.serie',$serieSearch);
                ($request->lprod==null) ? "":$query->where('sganims.lprod','=',$request->lprod);

            $seriesPesaje = $query->get();    
            
        }        

        
        $patologias = DB::table('sgpatologias')->get();


        $concentrados = DB::table('sg_products')
                    ->select('sg_products.id as producto_id','sg_products.nombre as nombre_producto','sg_categorias.id as categoria_id','sg_categorias.nombre as nombre_categoria','sg_products.stock','sg_products.unidad')
                    ->join('sg_categorias','sg_categorias.id','=','sg_products.categoria_id')
                    ->where([
                            ['sg_products.id_finca',$id_finca],
                            ['sg_products.stock','>',0],
                            ])
                    ->get()->groupBy('nombre_categoria'); 

        # Obtenemos los parametros de Produccion - Variables de Control
        
        $pProd = DB::table('sgparametros_reproduccion_leches')
                ->where([
                        ['id_finca',$id_finca],
                        ])
                ->get();

        if ($pProd->count()>0) {
            foreach ($pProd as $parametro) {
                $tServicio  = $parametro->t_servicio;
                $tRegPrenez = $parametro->t_regprenez;
                $tDescanso  = $parametro->t_descanso;
                $tSecado    = $parametro->diassecado;
                $tLactancia = $parametro->diaslactanciaestimada;
            }
        } else {
            return back()->with('sin','parametros');
        }

        # Obtenemos el valor del tiempo de gestacion ya que esta involucrado en el proceso de produccion
        $pReproductivos = DB::table('sgparametros_reproduccion_animals')
                ->where([
                        ['id_finca',$id_finca],
                        ])
                ->get();


        if ($pReproductivos->count()>0) {
            foreach ($pReproductivos as $parametro) {
                $tGestacion  = $parametro->tiempogestacion;
            }
        } else {
            return back()->with('sin','parametros');
        }
                        
        $fechaHoy = Carbon::now()->format('Y-m-d');    

        return view('operation.vista_create_pesaje_milk',get_defined_vars());    

    }

    public function save_operation_pesaje_register (Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','operation.produccion.save');

        $user_id = auth()->id();
        $userId = $user_id;
        $resp = \App\Models\User::findOrFail($userId);

        # Validamos los campos.
        $request->validate([
            'id'            =>['required', ],
            'fecha'         =>['required', ],
            'potrero'       =>['required', ],
            'humedad'       =>['required', ],
            'temperatura'   =>['required', ],
        ]);
         
        # Con el Id_finca obtenemos la finca
        $finca = \App\Models\sgfinca::findOrFail($id_finca);
 
        #Verficamos la finca y su relación con la tabla specie
        $contFinca = count($finca->sgespecies);
    
        if ($contFinca>0) {
            #Si la hay entonces obtenemos los id
            foreach ($finca->sgespecies as $key ) {
                $especie_finca = $key->id;    
            }
        } else {
            #Entonces lo pasamos a null. 
            $especie_finca = null;    
        }

        if (is_null($request->alimentogeneal) && ($request->tipoalimento=="G") || ($request->tipoalimento=="A") ) {
            
            return back()->with('alimentogeneal','nulo');
        }
         

        if(!is_null($request->alimentogeneal)){
            # Validacion General
            $countAlimentoGeneral = count($request->alimentogeneal);
            
            # Explode de cadena 
            $cantGenArray = explode('-',$request->cant_gen);
            $countCantGen = count($cantGenArray);    

            if($countAlimentoGeneral <> $countCantGen){
                return back()->with('alim','cantgen');
            } 
        }

        # 1.- Obtenemos la cantidad de animales a pesar
        $cont = count($request->id);
 
        

        try {
            
           # 2.- Recorremos el array para poder guardar 
        for($i=0; $i < $cont; $i++){

            # 2.1.- Ubicamos la serie
            $series = \App\Models\sganim::findOrFail($request->id[$i]);

            $lote = DB::table('sglotes')
                    ->where('nombre_lote','=',$series->lprod)
                    ->get();

            if($lote->count()>0){
                foreach ($lote as $value) {
                    $idLote = $value->id_lote;
                }
            }else{
                return back()->with('sin','lote');
            }            

            /* Se comenta bloque de código para evitar error
            if ($request->tipoalimento =="E" )
            {

                # 2.2.- Validamos el Alimento.
                if ( is_null($request->Items[$request->id[$i]]) ) {
                    return back()->with('alimento',$series->serie); 
                }
             
                # 2.3.- Validamos la cantidad.
                if ( is_null($request->cant_esp[$request->id[$i]]) or ($request->cant_esp[$request->id[$i]]==0) ) {
                    return back()->with('cantidad',$series->serie); 
                }

            }
            */

            # 2.4.- Validamos el Total.
            if ( ($request->prodtotal[$request->id[$i]]==null) or ($request->prodtotal[$request->id[$i]]==0) ) 
            {
                return back()->with('prodtotal',$series->serie); 
            }
            
            # 2.5.- Validamos los pezones.
            if ( ($request->pezonesactivo[$request->id[$i]]==null) or ($request->pezonesactivo[$request->id[$i]]==0) ) {
                return back()->with('pezonesactivos',$series->serie); 
            }

            # 2.6.- Validamos que el número de Alimentos sean igual la cantidades introducidas

            /* 
                # Validacion especifica | Descomentar en caso de volver la alimentación especifica.
                if(!is_null($request->Items[$request->id[$i]])){
                    $ItemArray = explode(',',$request->Items[$request->id[$i]]);
                    $countItem [$request->id[$i]] = count($ItemArray);

                    # Explode de cadena 
                    $EspArray = explode('-',$request->cant_esp[$request->id[$i]]);
                    $countCantEsp[$request->id[$i]] = count($EspArray);
              
                    if( $countItem [$request->id[$i]] <> $countCantEsp[$request->id[$i]] ){
                        return back()->with('alimEsp', $series->serie);
                    }
                }
            */
               
            #2.2.- Guardamos la tabla peso lso registros
            $pesajeLactanciaNuevo = new \App\Models\sgOperationLecaMilk;
 
                $pesajeLactanciaNuevo->id_serie     = $series->id;
                $pesajeLactanciaNuevo->serie        = $series->serie;
                $pesajeLactanciaNuevo->fecha        = $request->fecha;
                $pesajeLactanciaNuevo->lt_am        = $request->prodam[$request->id[$i]];
                $pesajeLactanciaNuevo->lt_pm        = $request->prodpm[$request->id[$i]];
                $pesajeLactanciaNuevo->lttotal      = $request->prodtotal[$request->id[$i]];
                $pesajeLactanciaNuevo->status       = '0';
                $pesajeLactanciaNuevo->obser        = $request->obser[$request->id[$i]];
                $pesajeLactanciaNuevo->cant_pezones = $request->pezonesactivo[$request->id[$i]];
                $pesajeLactanciaNuevo->dia_tipo     = $request->tipodias;
                $pesajeLactanciaNuevo->humedad      = $request->humedad;
                $pesajeLactanciaNuevo->temperatura  = $request->temperatura;

                # Si el tipo de alimento es general 
                if($request->tipoalimento == "G" ){
                    $pesajeLactanciaNuevo->product_gen  = implode(',',$request->alimentogeneal);
                    $pesajeLactanciaNuevo->cant_gen     = $request->cant_gen;    
                }

                /*
                # Validacion especifica | Descomentar en caso de volver la alimentación especifica.
                # Si el tipo de alimento es Especifico
                if($request->tipoalimento == "E" ){
                    $pesajeLactanciaNuevo->product_esp  = $request->Items[$request->id[$i]];
                    $pesajeLactanciaNuevo->cant_esp     = $request->cant_esp[$request->id[$i]];    
                }

                # Si la Opcion es ambas
                if($request->tipoalimento == "A" ){
                    
                    $pesajeLactanciaNuevo->product_gen  = implode(',',$request->alimentogeneal);
                    $pesajeLactanciaNuevo->cant_gen     = $request->cant_gen;    

                    $pesajeLactanciaNuevo->product_esp  = $request->Items[$request->id[$i]];
                    $pesajeLactanciaNuevo->cant_esp     = $request->cant_esp[$request->id[$i]];    
                }
                */

                $pesajeLactanciaNuevo->potrero_id  = $request->potrero;
                $pesajeLactanciaNuevo->lote_id     = $idLote;
                $pesajeLactanciaNuevo->id_finca    = $finca->id_finca;

                $pesajeLactanciaNuevo->user_id    = $userId;

            $pesajeLactanciaNuevo-> save();

        }

            event(new OperationPesajeMilkEvent($pesajeLactanciaNuevo)); 

            return redirect()->route('operation_pesajemilk',$id_finca);

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
       
    }

    public function ejecutar_operation_pesaje(Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','operation.produccion.ejecutar');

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
                
                $updateProceso = \App\Models\sgOperationLecaMilk::findOrFail($request->idoperation[$i]);
                $updateProceso->status = '2';
                $updateProceso->save();
            }

        }elseif($request->status=="3"){
            if ($request->idoperation==null) {
                return back()->with('proccess','sr');
            }

            for($i=0; $i < $cont; $i++){    
                $deleteProceso = \App\Models\sgOperationLecaMilk::findOrFail($request->idoperation[$i]);
                $deleteProceso->delete();
            }
        }else{
        

            if ($request->idoperation==null) {
                return back()->with('proccess','sr');
            } else { 
            
                #recorremos el Array
                for($i=0; $i < $cont; $i++){    

                    $proceso = \App\Models\sgOperationLecaMilk::findOrFail($request->idoperation[$i]);

                    # Validacion extra | no se puede aprobar un registro en revision
                    if ($request->status==1 && $proceso->status==2) {
                        return back()->with('registro','revision'); 
                    }

                    # 2.1.- Ubicamos la serie
                    $series = \App\Models\sganim::findOrFail($proceso->id_serie);

                    $lote = DB::table('sglotes')
                            ->where('nombre_lote','=',$series->lprod)
                            ->get();

                    if($lote->count()>0){
                        foreach ($lote as $value) {
                            $idLote = $value->id_lote;
                        }
                    }else{
                        return back()->with('sin','lote');
                    }            

                    /*
                    if ($request->tipoalimento =="E" )
                    {

                        #return $request;
                        # 2.2.- Validamos el Alimento.
                        if ( is_null($request->Items[$request->id[$i]]) ) {
                            return back()->with('alimento',$series->serie); 
                        }
                     
                        # 2.3.- Validamos la cantidad.
                        if ( is_null($request->cant_esp[$request->id[$i]]) or ($request->cant_esp[$request->id[$i]]==0) ) {
                            return back()->with('cantidad',$series->serie); 
                        }

                    }
                    */            

                    # 2.4.- Validamos el Total.
                    if ( ($proceso->lttotal==null) or ($proceso->lttotal==0) ) {
                        return back()->with('prodtotal',$series->serie); 
                    }
            
                    # 2.5.- Validamos los pezones.
                    if ( ($proceso->cant_pezones==null) or ($proceso->cant_pezones==0) ) {
                        return back()->with('pezonesactivos',$series->serie); 
                    }

                    # 2.6.- Validamos que el número de Alimentos sean igual la cantidades introducidas

                    /*
                    # Validacion General
                    if(!is_null($request->Items[$request->id[$i]])){
                        $ItemArray = explode(',',$request->Items[$request->id[$i]]);
                        $countItem [$request->id[$i]] = count($ItemArray);

                        # Explode de cadena 
                        $EspArray = explode('-',$request->cant_esp[$request->id[$i]]);
                        $countCantEsp[$request->id[$i]] = count($EspArray);
                  
                        if( $countItem [$request->id[$i]] <> $countCantEsp[$request->id[$i]] ){
                            return back()->with('alimEsp', $series->serie);
                        }
                    }
                    */

                    # Debemos obtener el ciclo, a traves del historial de secado.

                    $histSecado = DB::table('sghistsecados')
                        ->where([
                                ['id_finca',$id_finca],
                                ['id_serie',$proceso->id_serie],
                                ])
                        ->count();
                    # con el conteo, sabremos cuantos ciclos a cumplido el vientre en el ordenho    
                    $nro_ciclo = $histSecado + 1;     

                    # informacion de  pesaje Lactancia
                    $pesoLact = DB::table('sglecas')
                            #->select(DB::raw('MAX(fecha) as fecultimolact'))
                            ->where([
                                    ['id_finca',$id_finca],
                                    ['id_serie',$proceso->id_serie],
                                    ['nro_ciclo',$nro_ciclo],
                                    ])
                            ->get();
                    # Calculamos el numero de pesaje Pesaje         
                    $nro_pesaje =  $pesoLact->count() +  1;    
            

                    if ($pesoLact->count()>0) {
                        $fecultimolact = $pesoLact->max('fecha');
                        $difdia = Carbon::parse($proceso->fecha)->diffInDays($fecultimolact);
                    }else{
                        $difdia = 0;
                    }
            
                    # Áca los valores acumulados
                    $diasAcumulado      = $pesoLact->sum('difdia') + $difdia;
                    $lactanciaEstimada  = $proceso->lttotal * $difdia;
                    

                    if($pesoLact->count()<1){
                        $lactanciaAcumulada = $pesoLact->sum('lttotal') + $proceso->lttotal;
                    }
         
                    if($pesoLact->count()==1){
                        $lactanciaAcumulada = $pesoLact->sum('lactancia_acumulada')+ $lactanciaEstimada;
                    }

                    if($pesoLact->count()>1){
                        $lactanciaAcumulada = $pesoLact->max('lactancia_acumulada') + $lactanciaEstimada;
                        #$lactanciaAcumulada = $pesoLact->sum('lactancia_estimada') + $lactanciaEstimada;
                    }

                    

                    #2.2.- Guardamos la tabla peso lso registros
                    $pesajeLactanciaNuevo = new \App\Models\sgleca;
         
                        $pesajeLactanciaNuevo->id_finca    = $finca->id_finca;
                        $pesajeLactanciaNuevo->id_serie    = $series->id;
                        $pesajeLactanciaNuevo->serie       = $series->serie;
                        $pesajeLactanciaNuevo->fecha       = $proceso->fecha;
                        $pesajeLactanciaNuevo->difdia      = $difdia;
                        
                        $pesajeLactanciaNuevo->dias_acumulado       = $diasAcumulado;
                        $pesajeLactanciaNuevo->lactancia_acumulada  = $lactanciaAcumulada;
                        $pesajeLactanciaNuevo->lactancia_estimada   = $lactanciaEstimada;

                        # Si el tipo de alimento es general 
                        
                        $pesajeLactanciaNuevo->product_gen  = $proceso->product_gen;
                        $pesajeLactanciaNuevo->cant_gen     = $proceso->cant_gen;    
                        

                        # Si el tipo de alimento es Especifico
                        $pesajeLactanciaNuevo->product_esp  = $proceso->product_esp;
                        $pesajeLactanciaNuevo->cant_esp     = $proceso->cant_esp;    
                        
                        /*
                        # Si la Opcion es ambas
                        if($request->tipoalimento == "A" ){
                            
                            $pesajeLactanciaNuevo->product_gen  = implode(',',$request->alimentogeneal);
                            $pesajeLactanciaNuevo->cant_gen     = $request->cant_gen;    

                            $pesajeLactanciaNuevo->product_esp  = $request->Items[$request->id[$i]];
                            $pesajeLactanciaNuevo->cant_esp     = $request->cant_esp[$request->id[$i]];    
                        }
                        */
    
                        $pesajeLactanciaNuevo->dia_tipo    = $proceso->dia_tipo;
                        $pesajeLactanciaNuevo->humedad     = $proceso->humedad;
                        $pesajeLactanciaNuevo->temperatura = $proceso->temperatura;

                        $pesajeLactanciaNuevo->potrero_id  = $proceso->potrero_id;
                        $pesajeLactanciaNuevo->lote_id     = $idLote;

                        $pesajeLactanciaNuevo->cant_pezones = $proceso->cant_pezones;

                        $pesajeLactanciaNuevo->lt_am    = $proceso->lt_am;
                        $pesajeLactanciaNuevo->lt_pm    = $proceso->lt_pm;
                        $pesajeLactanciaNuevo->lttotal  = $proceso->lttotal;
                        $pesajeLactanciaNuevo->obser    = $proceso->obser;

                        $pesajeLactanciaNuevo->nro_pesaje   = $nro_pesaje;
                        $pesajeLactanciaNuevo->nro_ciclo    = $nro_ciclo;

                    $pesajeLactanciaNuevo-> save();


                    #2.2.- Guardamos en la tabla los registros historicos
                    $pesajeLactanciaNuevo = new \App\Models\sgleca_historico;
         
                        $pesajeLactanciaNuevo->id_finca    = $finca->id_finca;
                        $pesajeLactanciaNuevo->id_serie    = $series->id;
                        $pesajeLactanciaNuevo->serie       = $series->serie;
                        $pesajeLactanciaNuevo->fecha       = $proceso->fecha;
                        $pesajeLactanciaNuevo->difdia      = $difdia;
                        
                        $pesajeLactanciaNuevo->dias_acumulado       = $diasAcumulado;
                        $pesajeLactanciaNuevo->lactancia_acumulada  = $lactanciaAcumulada;
                        $pesajeLactanciaNuevo->lactancia_estimada   = $lactanciaEstimada;

                        # Si el tipo de alimento es general 
                        
                        $pesajeLactanciaNuevo->product_gen  = $proceso->product_gen;
                        $pesajeLactanciaNuevo->cant_gen     = $proceso->cant_gen;    
                        

                        # Si el tipo de alimento es Especifico
                        $pesajeLactanciaNuevo->product_esp  = $proceso->product_esp;
                        $pesajeLactanciaNuevo->cant_esp     = $proceso->cant_esp;    
                        
                        /*
                        # Si la Opcion es ambas
                        if($request->tipoalimento == "A" ){
                            
                            $pesajeLactanciaNuevo->product_gen  = implode(',',$request->alimentogeneal);
                            $pesajeLactanciaNuevo->cant_gen     = $request->cant_gen;    

                            $pesajeLactanciaNuevo->product_esp  = $request->Items[$request->id[$i]];
                            $pesajeLactanciaNuevo->cant_esp     = $request->cant_esp[$request->id[$i]];    
                        }
                        */
    
                        $pesajeLactanciaNuevo->dia_tipo    = $proceso->dia_tipo;
                        $pesajeLactanciaNuevo->humedad     = $proceso->humedad;
                        $pesajeLactanciaNuevo->temperatura = $proceso->temperatura;

                        $pesajeLactanciaNuevo->potrero_id  = $proceso->potrero_id;
                        $pesajeLactanciaNuevo->lote_id     = $idLote;

                        $pesajeLactanciaNuevo->cant_pezones = $proceso->cant_pezones;

                        $pesajeLactanciaNuevo->lt_am    = $proceso->lt_am;
                        $pesajeLactanciaNuevo->lt_pm    = $proceso->lt_pm;
                        $pesajeLactanciaNuevo->lttotal  = $proceso->lttotal;
                        $pesajeLactanciaNuevo->obser    = $proceso->obser;

                        $pesajeLactanciaNuevo->nro_pesaje   = $nro_pesaje;
                        $pesajeLactanciaNuevo->nro_ciclo    = $nro_ciclo;

                       
                    $pesajeLactanciaNuevo-> save();

                    # $request->prodtotal[$request->id[$i]];
                    $lotesParametrizados = DB::table('sglote_prod_parametro')
                        ->where([
                                ['finca_id',$id_finca],  
                                ['indicador','<=',$proceso->lttotal]
                                ])
                        #->get();
                    ->orderBy('indicador','DESC')
                    ->first();

                    if ($lotesParametrizados) {
                        $loteId = $lotesParametrizados->lote_id;
                    }

                    $loteProd = \App\Models\sglote::findOrFail($loteId);

                    $updateLoteProd = DB::table('sganims')
                        ->where([
                                ['id_finca',$id_finca],
                                ['id',$series->id]
                                ])
                        ->update([
                                    'lprod' => $loteProd->nombre_lote,
                                    'updated_at' => $timesTamps,
                                ]); 

                    # Buscamos si ya existe un registro de resumen para la fecha

                    $resumen = DB::table('sg_reg_lac_rebas')
                                ->where([
                                        ['id_finca',$id_finca],
                                        ['lote_id',$idLote],
                                        ])
                                ->whereDate('fecha',$proceso->fecha)
                                ->count();
                
                    # Si existe hacemos un update sino creamos un registro nuevo

                    # Calculamos el resumen

                    $lechePesada = DB::table('sglecas')
                            ->where([
                                    ['id_finca',$id_finca],
                                    ])
                            ->whereDate('fecha',$proceso->fecha)
                            ->get();

                    # Asumiendo que es un gardado 
                    $sumLt_am       = $lechePesada->sum('lt_am');
                    $sumLt_pm       = $lechePesada->sum('lt_pm');
                    $lecheVientre   = $lechePesada->avg('lttotal');
                    $seriesOderno   = $lechePesada->unique('id_serie')->count();
                    $sumLt_to       = $lechePesada->sum('lttotal');

                    if ($resumen>0) {
                     $updateResumen = DB::table('sg_reg_lac_rebas')
                                    ->where([
                                            ['id_finca',$id_finca],
                                            ])
                                    ->whereDate('fecha',$proceso->fecha)
                                    ->update([
                                                'lt_am'=>$sumLt_am, 
                                                'lt_pm' => $sumLt_pm,
                                                'leche_por_animal'    => $lecheVientre, 
                                                'cant_anim_ordenho'   => $seriesOderno, 
                                                'lttotal'             => $sumLt_to
                                             ]);              
                    } else {
                    $pesajeResumen = new \App\Models\sgRegLacReba;

                        $pesajeResumen->fecha = $proceso->fecha;
                        $pesajeResumen->lt_am = $sumLt_am;
                        $pesajeResumen->lt_pm = $sumLt_pm;
                        $pesajeResumen->difdia = $difdia; 
                        $pesajeResumen->leche_por_animal    = $lecheVientre; 
                        $pesajeResumen->cant_anim_ordenho   = $seriesOderno; 
                        $pesajeResumen->lttotal             = $sumLt_to; 
                     
                        $pesajeResumen->dia_tipo       = $proceso->dia_tipo; 
                        $pesajeResumen->temperatura    = $proceso->temperatura; 
                        $pesajeResumen->humedad         = $proceso->humedad;
                        $pesajeResumen->lote_id         = $idLote;
                        $pesajeResumen->id_finca        = $id_finca;
                    $pesajeResumen->save();            
                    }

                    $procesosUpdate = DB::table('sg_operation_leca_milks')
                        ->where([
                                ['id',$request->idoperation[$i]],
                                ['id_finca',$id_finca],
                                ])
                        ->update([
                                  'status'     => $status,
                                  'updated_at' =>$timesTamps
                                 ]);
                
                } # Fin del for

            } # Fin del else
        }
        
        return back()->with('ejecutar','ok');
    }

    public function eliminar_operation_pesaje(Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','operation.produccion.delete');

        $timesTamps = Carbon::now()->toDateTimeString();

        $id = $request->id; 

        $autoProcess = OperationLeca::findOrFail($id);
        
        
        try {

            # Borramos el registro del resumen de salida 
            $autoProcess->delete();       

            return back()->with('mensaje', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }

    public function update_operation_pesaje(Request $request, $id_finca)
    {
    
        Gate::authorize('haveaccess','operation.produccion.update');

        $user_id = auth()->id();

        try {
            
            $id = $request->idop;

            $updateOperationProduction =\App\Models\sgOperationLecaMilk::findOrFail($id);

               # $updateOperationProduction->id_serie     = $series->id;
               # $updateOperationProduction->serie        = $series->serie;
                $updateOperationProduction->fecha        = $request->fecha;
                $updateOperationProduction->lt_am        = $request->prodam;
                $updateOperationProduction->lt_pm        = $request->prodpm;
                $updateOperationProduction->lttotal      = $request->prodtotal;
                $updateOperationProduction->status       = '0';
                $updateOperationProduction->obser        = $request->obser;
                $updateOperationProduction->cant_pezones = $request->pezonesactivo;
                $updateOperationProduction->dia_tipo     = $request->tipodias;
                $updateOperationProduction->humedad      = $request->humedad;
                $updateOperationProduction->temperatura  = $request->temperatura;

                # Si el tipo de alimento es general 
                if($request->tipoalimento == "G" ){
                    $updateOperationProduction->product_gen  = implode(',',$request->alimentogeneal);
                    $updateOperationProduction->cant_gen     = $request->cant_gen;    
                }

                # Si el tipo de alimento es Especifico
                if($request->tipoalimento == "E" ){
                    $updateOperationProduction->product_esp  = implode(',',$request->alimento);
                    $updateOperationProduction->cant_esp     = $request->cant_esp;    
                }

                # Si la Opcion es ambas
                if($request->tipoalimento == "A" ){
                    
                    $updateOperationProduction->product_gen  = implode(',',$request->alimentogeneal);
                    $updateOperationProduction->cant_gen     = $request->cant_gen;    

                    $updateOperationProduction->product_esp  = implode(',',$request->alimento);
                    $updateOperationProduction->cant_esp     = $request->cant_esp;    
                }

                $updateOperationProduction->potrero_id  = $request->potrero;
                $updateOperationProduction->lote_id     = $request->lprod;
                $updateOperationProduction->id_finca    = $id_finca;

                $updateOperationProduction->user_id    = $user_id;

            $updateOperationProduction-> save(); 


            return back()->with('update', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }
  

    # Modulo Operacional para el ajuste del Remanente en el Tanque.
    public function ajuste_operation_prod(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','operation.ajuste');
        
        $fechaHoy = Carbon::now()->format('Y-m-d');

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $operationsProcess = DB::table('sg_ajuste_remanente_operations')
            ->select('sg_ajuste_remanente_operations.id','sg_ajuste_remanente_operations.fecha','sg_ajuste_remanente_operations.cant_ajustada','sg_ajuste_remanente_operations.observ','sg_ajuste_remanente_operations.resp','sg_ajuste_remanente_operations.status','sg_ajuste_remanente_operations.tanque_id','sgtanques.nombre','sg_ajuste_remanente_operations.user_id','users.sigla_user','sg_ajuste_remanente_operations.created_at')
            ->join('sgtanques','sgtanques.id','=','sg_ajuste_remanente_operations.tanque_id')
            ->join('users','users.id','=','sg_ajuste_remanente_operations.user_id')
            ->where([
                    ['sg_ajuste_remanente_operations.id_finca',$id_finca],
                    ])
            ->orderBy('sg_ajuste_remanente_operations.fecha','DESC')
            ->get();
        $tanque = TanqueMilk::where('id_finca',$id_finca)->get();

        return view('operation.vista_ajuste_operation_prod',get_defined_vars());
    }

    public function view_op_ajuste_prod_reg (Request $request, $id_finca)
    {
 
        Gate::authorize('haveaccess','operation.produccion.create');

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $fechaHoy = Carbon::now()->format('Y-m-d');
        
        $tanque = \App\Models\sgtanque::where('id_finca',$id_finca)->get();


        
        return view('operation.vista_create_ajuste_remanente',get_defined_vars());    
    }


    public function save_operation_ajuste_register(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','operation.produccion.save');
        #return $request;

        $user_id = auth()->id();
        $userId = $user_id;
        
        # Creamos los campos para validacion

        if(is_null($request->fecha)){
            return back()->with('campofecha','vacio');
        }

        if(is_null($request->cant_ajuste) || ($request->cant_ajuste==0) ){
            return back()->with('campoCant','vacio');
        }

        if(is_null($request->obser) || empty($request->obser) ){
            return back()->with('campoObserv','vacio');
        }
            
        
        $resp = \App\Models\User::findOrFail($userId);

        $timesTamps = Carbon::now()->toDateTimeString();

        try {
           
            # Aca ingresamos el resumen 
            $newRegister = new AjusteRemaOperation;

                $newRegister->fecha          = $request->fecha;
                $newRegister->cant_ajustada  = $request->cant_ajuste;
                $newRegister->observ         = $request->obser;
                $newRegister->resp           = $resp->sigla_user;
                $newRegister->status        = "0";
                $newRegister->tanque_id      = $request->tanque;
                $newRegister->id_finca       = $id_finca;
                $newRegister->user_id        = $userId;

            $newRegister->save();
           
            event(new AjusteRemanenteOperationEvent($newRegister)); 

            return redirect()->route('ajuste_operation_prod',$id_finca);

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }


    public function ejecutar_operation_ajuste(Request $request, $id_finca)
    {
        #return $request;

        Gate::authorize('haveaccess','operation.produccion.ejecutar');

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
                
                $updateProceso = AjusteRemaOperation::findOrFail($request->idoperation[$i]);
                $updateProceso->status = '2';
                $updateProceso->save();
            }

        }else{
        
            if ($request->idoperation==null) {
                return back()->with('proccess','sr');
            } else { 
            
                #recorremos el Array
                for($i=0; $i < $cont; $i++){    

                    $proceso = AjusteRemaOperation::findOrFail($request->idoperation[$i]);

                    # Validacion extra | no se puede aprobar un registro en revision
                    if ($request->status==1 && $proceso->status==2) {
                        return back()->with('registro','revision'); 
                    }

                    # Obtenemos primero informacion del tanque.
                    $tanque = TanqueMilk::findOrFail($proceso->tanque_id);
                    $queda      = $tanque->queda; 
                    $salida     = $tanque->salida;

                    $cantAjustada = $queda - $proceso->cant_ajustada;

                    # Creamos el Registro en la tabla de sgAjusteRemanente

                        $newRegister = new AjusteRemanente;

                            $newRegister->fecha         = $proceso->fecha;
                            $newRegister->cant_ajustada = $proceso->cant_ajustada;
                            $newRegister->observ        = $proceso->observ;
                            $newRegister->resp          = $proceso->resp;
                            $newRegister->tanque_id     = $proceso->tanque_id;
                            $newRegister->id_finca      = $proceso->id_finca;
                            $newRegister->user_id       = $proceso->user_id;

                        $newRegister->save();

                    # Con la Información previamente del tanque actualizamos dicho tanque
                        
                        $tanque->queda = $cantAjustada;
                        $tanque->salida = $salida + $proceso->cant_ajustada;
                        $tanque->save(); 

                    # Actualizamos el estatus del registro a 1.
                        $proceso->status = $status;
                        $proceso->save();
                } # Fin del for

            } # Fin del else
        }
        
        return back()->with('ejecutar','ok');
    }

    public function update_operation_ajuste(Request $request, $id_finca)
    {
    
        Gate::authorize('haveaccess','operation.produccion.update');

        $user_id = auth()->id();

        try {
            
            $id = $request->idop;

            $updateOperationAjuste = AjusteRemanenteOperation::findOrFail($id);

                $updateOperationAjuste->fecha             = $request->fecha;
                $updateOperationAjuste->cant_ajustada     = $request->cant_ajuste;
                $updateOperationAjuste->observ            = $request->obser;
                $updateOperationAjuste->status            = "0";
                $updateOperationAjuste->tanque_id         = $request->tanque;

            $updateOperationAjuste->save();

            return back()->with('update', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }

     public function eliminar_operation_ajuste_remanente(Request $request, $id_finca)
    {
        

        Gate::authorize('haveaccess','operation.produccion.delete');

        $timesTamps = Carbon::now()->toDateTimeString();

        $id = $request->id; 

        $autoProcess = AjusteRemaOperation::findOrFail($id);
        
        try {

            # Borramos el registro de ajuste de remanente
            $autoProcess->delete();       

            return back()->with('mensaje', 'ok');  

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }

}
