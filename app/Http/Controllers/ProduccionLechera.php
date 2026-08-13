<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Validation\Rule;
use App\Models;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use Carbon\Carbon; 
use Carbon\CarbonPeriod;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\auth;
use Illuminate\Support\Facades\Crypt;

use App\Models\User;
use App\Models\Role;
use App\Models\sgfinca;
use App\Models\sgespecie as Especie;
use App\Models\Permission;
use App\Models\sgSalidaLeche as SalidaLeche;

class ProduccionLechera extends Controller
{
    
    #Muestra la vista para crear el pesaje por rebaño
    public function index_lecherebanho(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','lecherebanho');
       
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        $lecheRebanho = DB::table('sglecrs')
        ->select('sglecrs.id','sglecrs.fecha','sglecrs.cant','sglecrs.ltam','sglecrs.ltpm','sglecrs.ltcria','sglecrs.ltcria_pm','ltcria_am','sgtanques.nombre','sglecrs.id_tanque','sglecrs.id_finca','sglecrs.cant_entrada','sglecrs.status','sglecrs.status_am','sglecrs.status_pm','sglecrs.vaquera','sgtanques.capacidad','sgtanques.queda')
            ->join('sgtanques','sgtanques.id','=','sglecrs.id_tanque')
            ->where([
                    ['sglecrs.id_finca',$id_finca],
                    ])
          #  ->orderBy('sglecrs.fecha','DESC')
            ->get();

        # Con esto obtenemos de la consulta anterior los a;os de ordenho que se han realizado    
        $yearOrdenho = $lecheRebanho->groupBy(function ($item) {
            return Carbon::parse($item->fecha)->format('Y'); // Asume que tienes un campo 'created_at' de tipo fecha
        });  

        $lecheRebanhoTabla = DB::table('sglecrs')
            ->select('sglecrs.id','sglecrs.fecha','sglecrs.cant','sglecrs.ltam','sglecrs.ltpm','sglecrs.ltcria','sglecrs.ltcria_pm','ltcria_am','sgtanques.nombre','sglecrs.id_tanque','sglecrs.id_finca','sglecrs.cant_entrada','sglecrs.status','sglecrs.status_am','sglecrs.status_pm','sglecrs.vaquera','sgtanques.capacidad','sgtanques.queda')
            ->join('sgtanques','sgtanques.id','=','sglecrs.id_tanque')
            ->where([
                    ['sglecrs.id_finca',$id_finca],
                    ])
            ->orderBy('sglecrs.fecha','DESC')
            ->get();    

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

        $tipoQueso = DB::table('sgtipoquesos')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->get();

        $quesera = DB::table('sgqueseras')
            ->select('sgqueseras.id','sgqueseras.fecha','sgqueseras.lecherecibida','sgqueseras.lecheprocesada','sgqueseras.quesoproducido','sgqueseras.factor','sgqueseras.remanente','sgtipoquesos.queso')
            ->join('sgtipoquesos','sgtipoquesos.id','=','sgqueseras.tipoqueso_id')
            ->where([
                    ['sgqueseras.id_finca',$id_finca],
                    ])
            ->get();   

        $entrega = DB::table('sgentrega_lecrs')
            ->select('sgentrega_lecrs.id','sgentrega_lecrs.costlt','sgentrega_lecrs.entregada','sgentrega_lecrs.ingresosbrutos','sgentrega_lecrs.lecherecibida','sgentrega_lecrs.destinoentrega','sgentrega_lecrs.cliente','sgentrega_lecrs.fecha_recibo','sgentrega_lecrs.cant','sgentrega_lecrs.temperatura','sgentrega_lecrs.Ph','sgentrega_lecrs.cant_grasa','sgtanques.nombre','sgtanques.id as id_tanque')
            ->join('sgtanques','sgtanques.id','=','sgentrega_lecrs.id_tanque')
            ->where([
                    ['sgentrega_lecrs.id_finca',$id_finca],
                    ])
            ->get();              

        # Iniciamos las variables en null;
        $labels []     = null;
        $dataCant []   = null; 
        $lam []        = null;
        $lpm []        = null;    
        if ($lecheRebanho->count()>0) {
            foreach ($lecheRebanho as $value) {
                $labels [] = Carbon::parse($value->fecha)->format('d-m-Y');
                $dataCant []   = $value->cant; 
                $lam [] = $value->ltam;
                $lpm [] = $value->ltpm;
            }
        } 

         # Iniciamos las variables en null;
        $labelsQueso []     = null;
        $lecheRecibida []   = null;  
        $lecheProcesada []  = null;  
        $dataCantQueso []   = null; 
        $factor []          = null;
        $remanente []       = null;    

        if ($quesera->count()>0) {
            foreach ($quesera as $value) {
                $labelsQueso []     = Carbon::parse($value->fecha)->format('d-m-Y');
                $dataCantQueso []   = $value->quesoproducido; 
                $lecheRecibida []   = $value->lecherecibida;
                $lecheProcesada []  = $value->lecheprocesada; 
                $factor [] = $value->factor;
                $remanente [] = $value->remanente;
            }
        } 
                

            
        $fechaHoy = Carbon::now()->format('Y-m-d');       

        return view('milkproduction.leche_rebanho', get_defined_vars());
    }



    # Crear Leche de Rebaño
    public function create_lecherebanho(Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','lecherebanho.crear');
       

        # Formateamos la fecha d/m/y en Y-m-d
        # $fecha = Carbon::createFromFormat('d/m/Y', $request->fecha);

        $fecha = Carbon::parse($request->fecha)->format('Y-m-d');


        //Validando los datos
        $request->validate([
            'fecha'       => ['required',],
            'salaordenho' => ['required',],
            'tanque'      => ['required',],
        ]);


        # Ubicamos si existen registrios sino actualizamos 
        $regDiario = DB::table('sglecrs')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->whereDate('fecha', $request->fecha)
            ->get();


        # 0.- Si los valores de Produccion Son Nulls entonces emitimos el mensaje 
        if(is_null($request->lam) && is_null($request->lpm)){
            return back()->with('prod','nulo');
        }

        # Para poder registrar cada momnento del pesaje se debe tener encuenta los siguientes escenarios
        # 1.- Hay produccion AM y No hay produccion PM  
        if(!is_null($request->lam) && is_null($request->lpm)){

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

                $cant        = $cantExist +  $request->lam + $request->lcrias_am;
                $cantEntrada = $cant_entradaExist +  $request->lam;

                # Para efectos internos y no afectar la suma en los valores colocaremos 
                
                # El valor de ltpm a 0 si el valor viene vacio o nulo del Form
                $retValLtpm = (is_null($request->lpm) || (!$request->lpm >0)) ? $lpmExist : $request->lpm;

                # El valor para las crias pm
                $retValLtcria_pm = (is_null($request->lcrias_pm) || (!$request->lcrias_pm>0) ) ? $ltcria_pmExist : $request->lcrias_pm;

                # Sino Creamos el registro
                $ltCrias = $request->lcrias_am + $retValLtcria_pm;
                
                # Validamos los status para AM y PM
                $status_am = ($request->lam>0) ? "0" : "1" ;
                $status_pm = ($request->lpm>0) ? "0" : "1" ;


                $newRegister = DB::table('sglecrs')
                    ->where([
                            ['id_finca',$id_finca],
                            ['id_tanque',$request->tanque],
                            ])
                    ->whereDate('fecha', $request->fecha)
                    ->update([
                                'fecha'             => $request->fecha,
                                'cant'              => $cant,
                                'ltam'              => $request->lam,
                                'ltpm'              => $retValLtpm,
                                'ltcria'            => $ltCrias,
                                'ltcria_pm'         => $retValLtcria_pm,
                                'ltcria_am'         => $request->lcrias_am,
                                'destinoentrega'    => $request->destino,
                                'vaquera'           => $request->salaordenho,
                                'id_tanque'         => $request->tanque,
                                'id_finca'          => $id_finca,
                                'status'            => "0", # Inicia en 0 ya que lo habilita para cerrarlo a 1 
                                'cant_entrada'      => $request->lentrada,
                                'status_am'         => $status_am,
                                'status_pm'         => $status_pm  
                             ]);


            } else {

                # Validamos Si el Valor de AM es mayor a 0 colcar el estatus en 0 sino no en 1 
                $status_am = ($request->lam>0) ? "0" : "1" ;
                $status_pm = ($request->lpm>0) ? "0" : "1" ;

                # Para efectos internos y no afectar la suma en los valores colocaremos 
                # El valor de ltpm a 0 si el valor viene vacio o nulo del Form
                $retValLtpm = (is_null($request->lpm)) ? 0 : $request->lpm;
                $retValLtcria_pm = (is_null($request->lcrias_pm) || (!$request->lcrias_pm>0) ) ? 0 : $request->lcrias_pm;
             
                # Sino Creamos el registro
                $ltCrias = $request->lcrias_am + $retValLtcria_pm;

                $newRegister = \App\Models\sglecr::create([
                        'fecha'             => $request->fecha,
                        'cant'              => $request->lttotales,
                        'ltam'              => $request->lam,
                        'ltpm'              => $retValLtpm,
                        'ltcria'            => $ltCrias,
                        'ltcria_pm'         => $retValLtcria_pm,
                        'ltcria_am'         => $request->lcrias_am,
                        'destinoentrega'    => $request->destino,
                        'vaquera'           => $request->salaordenho,
                        'id_tanque'         => $request->tanque,
                        'id_finca'          => $id_finca,
                        'status'            => "0", # Inicia en 0 ya que lo habilita para cerrarlo a 1 
                        'cant_entrada'      => $request->lentrada,
                        'status_am'         => $status_am, # Como el Valor Am el valor es 0, inicia cerrado o inabilitado
                        'status_pm'         => "1",
                ]);
            }
        }

        # 2.- Hay produccion PM y no hay produccion AM
        if(is_null($request->lam) && !is_null($request->lpm)){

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

                $cant        = $cantExist +  $request->lpm + $request->lcrias_pm;
                $cantEntrada = $cant_entradaExist +  $request->lpm;

                # Para efectos internos y no afectar la suma en los valores colocaremos 
                # El valor de ltpm a 0 si el valor viene vacio o nulo del Form
                $retValLtam = (is_null($request->lam) || (!$request->lam >0)) ? $lamExist : $request->lam;

                # El valor para las crias pm
                $retValLtcria_am = (is_null($request->lcrias_am) || (!$request->lcrias_am>0) ) ? $ltcria_amExist : $request->lcrias_am;

                # Sino Creamos el registro
                $ltCrias = $request->lcrias_am + $retValLtcria_am;
                
                # Validamos los status para AM y PM
                $status_am = ($request->lam>0) ? "0" : "1" ;
                $status_pm = ($request->lpm>0) ? "0" : "1" ;


                $newRegister = DB::table('sglecrs')
                    ->where([
                            ['id_finca',$id_finca],
                            ['id_tanque',$request->tanque],
                            ])
                    ->whereDate('fecha', $request->fecha)
                    ->update([
                                'fecha'             => $request->fecha,
                                'cant'              => $cant,
                                'ltam'              => $retValLtam,
                                'ltpm'              => $request->lpm,
                                'ltcria'            => $ltCrias,
                                'ltcria_pm'         => $request->lcrias_pm,
                                'ltcria_am'         => $retValLtcria_am,
                                'destinoentrega'    => $request->destino,
                                'vaquera'           => $request->salaordenho,
                                'id_tanque'         => $request->tanque,
                                'id_finca'          => $id_finca,
                                'status'            => "0", # Inicia en 0 ya que lo habilita para cerrarlo a 1 
                                'cant_entrada'      => $request->lentrada,
                                'status_am'         => $status_am,
                                'status_pm'         => $status_pm  
                             ]);


            } else {

                # Validamos Si el Valor de AM es mayor a 0 colcar el estatus en 0 sino no en 1 
                $status_am = ($request->lam>0) ? "0" : "1" ;
                $status_pm = ($request->lpm>0) ? "0" : "1" ;

                

                # Para efectos internos y no afectar la suma en los valores colocaremos 
                # El valor de ltpm a 0 si el valor viene vacio o nulo del Form
                $retValLtam = (is_null($request->lam) || (!$request->lam >0)) ? 0 : $request->lam;
                # El valor para las crias pm
                $retValLtcria_am = (is_null($request->lcrias_am) || (!$request->lcrias_am>0) ) ? 0 : $request->lcrias_am;

                # Sino Creamos el registro
                $ltCrias = $retValLtcria_am + $request->lcrias_pm;

                $newRegister = \App\Models\sglecr::create([
                        'fecha'             => $request->fecha,
                        'cant'              => $request->lttotales,
                        'ltam'              => $retValLtam,
                        'ltpm'              => $request->lpm,
                        'ltcria'            => $ltCrias,
                        'ltcria_pm'         => $request->lcrias_pm,
                        'ltcria_am'         => $retValLtcria_am,
                        'destinoentrega'    => $request->destino,
                        'vaquera'           => $request->salaordenho,
                        'id_tanque'         => $request->tanque,
                        'id_finca'          => $id_finca,
                        'status'            => "0", # Inicia en 0 ya que lo habilita para cerrarlo a 1 
                        'cant_entrada'      => $request->lentrada,
                        'status_am'         => $status_am, # Como el Valor Am el valor es 0, inicia cerrado o inabilitado
                        'status_pm'         => $status_pm,
                ]);
            }
        }

        # 3.- Hay Produccion Am y PM
        if(!is_null($request->lam) && !is_null($request->lpm)){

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
                $retValLtam = ($request->lam<$lamExist ) ? $lamExist : $request->lam;
                $retValLtpm = ($request->lpm<$lpmExist ) ? $lpmExist : $request->lpm;

                # El valor para las crias am
                $retValLtcria_am = ($request->lcrias_am<$ltcria_amExist) ? $ltcria_amExist : $request->lcrias_am;

                # El valor para las crias pm
                $retValLtcria_pm = ($request->lcrias_pm<$ltcria_pmExist) ? $ltcria_pmExist : $request->lcrias_pm;

                # Sino Creamos el registro
                $ltCrias = $retValLtcria_am + $retValLtcria_pm;
                
                $cant        = $retValLtam + $retValLtcria_am + $retValLtpm + $retValLtcria_pm; 
                $cantEntrada = $retValLtam + $retValLtpm;

                # Validamos los status para AM y PM
                $status_am = ($request->lam>0) ? "0" : "1" ;
                $status_pm = ($request->lpm>0) ? "0" : "1" ;


                $newRegister = DB::table('sglecrs')
                    ->where([
                            ['id_finca',$id_finca],
                            ['id_tanque',$request->tanque],
                            ])
                    ->whereDate('fecha', $request->fecha)
                    ->update([
                                'fecha'             => $request->fecha,
                                'cant'              => $cant,
                                'ltam'              => $retValLtam,
                                'ltpm'              => $retValLtpm,
                                'ltcria'            => $ltCrias,
                                'ltcria_pm'         => $retValLtcria_pm,
                                'ltcria_am'         => $retValLtcria_am,
                                'destinoentrega'    => $request->destino,
                                'vaquera'           => $request->salaordenho,
                                'id_tanque'         => $request->tanque,
                                'id_finca'          => $id_finca,
                                'status'            => "0", # Inicia en 0 ya que lo habilita para cerrarlo a 1 
                                'cant_entrada'      => $cantEntrada,
                                'status_am'         => $status_am,
                                'status_pm'         => $status_pm  
                             ]);

            } else {

                # Validamos Si el Valor de AM es mayor a 0 colcar el estatus en 0 sino no en 1 
                $status_am = ($request->lam>0) ? "0" : "1" ;
                $status_pm = ($request->lpm>0) ? "0" : "1" ;

                if (is_null($request->lcrias_am) || (is_null($request->lcrias_pm)) ) {
                    return back()->with('sin','valor');
                }

                # Sino Creamos el registro
                $ltCrias = $request->lam  + $request->lcrias_pm;

                $newRegister = \App\Models\sglecr::create([
                        'fecha'             => $request->fecha,
                        'cant'              => $request->lttotales,
                        'ltam'              => $request->lam,
                        'ltpm'              => $request->lpm,
                        'ltcria'            => $ltCrias,
                        'ltcria_pm'         => $request->lcrias_pm,
                        'ltcria_am'         => $request->lcrias_am,
                        'destinoentrega'    => $request->destino,
                        'vaquera'           => $request->salaordenho,
                        'id_tanque'         => $request->tanque,
                        'id_finca'          => $id_finca,
                        'status'            => "0", # Inicia en 0 ya que lo habilita para cerrarlo a 1 
                        'cant_entrada'      => $request->lentrada,
                        'status_am'         => $status_am, # Como el Valor Am el valor es 0, inicia cerrado o inabilitado
                        'status_pm'         => $status_pm,
                ]);
            }
        }

        # Creamos la entrada en el tanque.
        $updateRegister = \App\Models\sgtanque::findOrFail($request->tanque);

            $entradaAnterior = $updateRegister->entrada;
            $entradaActual   = $request->lentrada;
            
            $quedaAnterior = $updateRegister->queda;
       
            $entradaTotal    = $entradaAnterior + $entradaActual; 
            $queda           = $quedaAnterior + $entradaActual; 

            $updateRegister->entrada = $entradaTotal;
            $updateRegister->queda   = $queda;                                    
        
        $updateRegister->save();

        
        return back()->with('msj', 'succes');
    }

    public function update_lecherebanho(Request $request, $id_finca)
    {
        

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        # Consultamos la informacion de leche rebaño
        $sglecInf = \App\Models\sglecr::findOrFail($request->id_m);
        $entradaAnterior = $sglecInf->cant_entrada;

        # Consultanmos la informacion del tanque
        $tanqueInf = \App\Models\sgtanque::findOrFail($request->tanque_m);
        $cAT = $tanqueInf->capacidad; #Capacidad Actual del Tanque; 
        $eAT = $tanqueInf->entrada;   #Entrada Actual del Tanque;
        $sAT = $tanqueInf->salida;    #Salida Actual del Tanque;
        $qAT = $tanqueInf->queda;     #Disponibilidad Actual del Tanque;

        # Va a actualizar siempre y cuando si la entrada es diferente a la entrada a modificar        
        if($request->lentrada_m <> $entradaAnterior){

            if ($request->lentrada_m < $entradaAnterior) {
                    $difEntrada = $entradaAnterior - $request->lentrada_m;
                    $entradaActualizar = $eAT - $difEntrada;
                    $quedaActualizar   = $qAT - $difEntrada;
                }
            
            if ($request->lentrada_m > $entradaAnterior) {
                $difEntrada = $request->lentrada_m - $entradaAnterior;
                $entradaActualizar = $eAT + $difEntrada;
                $quedaActualizar   = $qAT + $difEntrada;
            }

            if ($quedaActualizar > $cAT ){
                
                return back()->with('capacidad','tanque');
            }

            # Actualizamos la Tabla sglecrs
            $updateLecreg = \App\Models\sglecr::findOrFail($request->id_m);
                # Obtenemos los valores de la entrada actual
               
              
                $updateLecreg->fecha            = $request->fecha_m;
                $updateLecreg->cant             = $request->lttotales_m;

                $updateLecreg->ltam             = $request->lam_m;
                $updateLecreg->ltpm             = $request->lpm_m;
                $updateLecreg->ltcria           = ($request->lcrias_am_m + $request->lcrias_pm_m);
                
                $updateLecreg->ltcria_pm        = $request->lcrias_pm_m;
                $updateLecreg->ltcria_am        = $request->lcrias_am_m;
                
                $updateLecreg->destinoentrega   = $request->destino_m;
                $updateLecreg->vaquera          = $request->salaordenho_m;
                $updateLecreg->id_tanque        = $request->tanque_m;

                $updateLecreg->id_finca         = $id_finca;
                $updateLecreg->cant_entrada     = $request->lentrada_m;

            $updateLecreg->save();

           
            # Actualizamos la Tabla Tanque
            $updateTanque = \App\Models\sgtanque::findOrFail($request->tanque_m);
                
                $updateTanque->entrada = $entradaActualizar;
                $updateTanque->queda   = $quedaActualizar;  


            $updateTanque->save();
        }    

        return back()->with('msj', 'succes');
    }


    public function eliminar_lecherebanho(Request $request, $id_finca, $id)
    {
        Gate::authorize('haveaccess','lecherebanho.eliminar');

            $finca = \App\Models\sgfinca::findOrFail($id_finca);

            $registerDelete = \App\Models\sglecr::findOrFail($id);

            $cantEntrada   = $registerDelete->cant_entrada;         
            $idTanque      = $registerDelete->id_tanque;

        try {

            $updateTanque = \App\Models\sgtanque::findOrFail($idTanque);
                
                $entrada = $updateTanque->entrada;
                $queda   = $updateTanque->queda;

                $updateTanque->entrada  = $entrada - $cantEntrada;
                $updateTanque->queda    = $queda - $cantEntrada;
            
            $updateTanque->save();

            $registerDelete->delete();

            return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
                return back()->with('mensaje', 'error');
        
        }
        
    }


    # La Salida de Produccion

    public function salida_lecherebanho (Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','salidalecherebanho');

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $detalleSalida = DB::table('sg_resumen_salida_leches')
            ->select('sg_resumen_salida_leches.id','sg_resumen_salida_leches.fecha','sg_resumen_salida_leches.cant_salida','sg_resumen_salida_leches.cant_entregada','sg_resumen_salida_leches.cliente','sg_resumen_salida_leches.caso','sg_resumen_salida_leches.difmanejo','sg_resumen_salida_leches.resp','sgtanques.nombre','sg_resumen_salida_leches.id_finca','users.sigla_user','users.name','sg_resumen_salida_leches.created_at')
            ->join('users','users.id','=','sg_resumen_salida_leches.user_id')
            ->join('sgtanques','sgtanques.id','=','sg_resumen_salida_leches.id_tanque')
            ->where([
                    ['sg_resumen_salida_leches.id_finca',$id_finca],
                    ])
            ->orderBy('sg_resumen_salida_leches.fecha','DESC')
            ->get();            

        return view('milkproduction.vista_salida_produccion',get_defined_vars());
    }    

    public function crear_salida_lecherebanho(Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','salidalecherebanho.create');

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

        return view('milkproduction.crear_salida_leche',get_defined_vars());
    }

    public function save_salida_lecherebanho(Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','salidalecherebanho.save');

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        #return $request;

        if ($request->caso=="V") {
            # Validamos los campos.
            $request->validate([
                'fecha'            =>['required', ],
                'tanque'           =>['required', ],
                'cant'             =>['required', ],
                'cant_entregada'   =>['required', ],
                'cliente'          =>['required', ],
                'temperatura'      =>['required', ],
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
        

        $user_id = auth()->id();
        $userId = $user_id;

        $resp = \App\Models\User::findOrFail($userId);

        #$idRegLec = explode(',',$request->idsalida);
        $idRegLec = json_decode($request->idsalida);

        $countID = count($idRegLec);
        
        for ($i=0; $i < $countID; $i++) { 


            # Obtenemos la informacion del registro
            $sgLecRegs = \App\Models\sglecr::findOrFail($idRegLec[$i]->id);

            $remanente = ($request->caso=="Q") ? $request->remanente : null ;

            if( (!is_null($idRegLec[$i]->am)) && (!is_null($idRegLec[$i]->pm)) ){

                $newRegisterAPM = SalidaLeche::updateOrCreate([
                     'fecha_prod'      => $idRegLec[$i]->fecha,
                     'id_finca'        => $id_finca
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
                        'id_tanque'     =>$request->tanque,
                        'temperatura'   =>$request->temperatura,
                        'id_finca'      =>$id_finca,
                        'user_id'       =>$userId,
                        'status'        =>"0"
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
                $newRegisterAM = SalidaLeche::updateOrCreate(
                    ['fecha_prod'   => $idRegLec[$i]->fecha,
                     'id_finca'     => $id_finca,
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
                        'id_tanque'     =>$request->tanque,
                        'temperatura'   =>$request->temperatura,
                        'id_finca'      =>$id_finca,
                        'user_id'       =>$userId,
                        'status'        =>"0"
                        
                    ]  # Valores para Actualizar
                );

                 # Actualizamos 
                $sgLecRegs->status_am = '1';
            $sgLecRegs->save();
            }

            if((is_null($idRegLec[$i]->am)) && (!is_null($idRegLec[$i]->pm))) {

               
                # Actualiza PM
                $newRegisterPM = SalidaLeche::updateOrCreate(
                    ['fecha_prod'   => $idRegLec[$i]->fecha,
                     'id_finca'     => $id_finca,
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
                        'id_tanque'     =>$request->tanque,
                        'temperatura'   =>$request->temperatura,
                        'id_finca'      =>$id_finca,
                        'user_id'       =>$userId,
                        'status'        =>"0"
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
            $resumenSalidaReg = new \App\Models\sgResumenSalidaLeche;

                $resumenSalidaReg->fecha    = $request->fecha;
                $resumenSalidaReg->cliente  = $request->cliente;
                $resumenSalidaReg->caso     = $request->caso;       
                $resumenSalidaReg->cant_salida      = $request->cant;
                $resumenSalidaReg->cant_entregada   = $request->cant_entregada;
                $resumenSalidaReg->difmanejo        = $request->difmanejo;
                $resumenSalidaReg->resp             = $resp->sigla_user;
                $resumenSalidaReg->observ           = $request->observ; 
                $resumenSalidaReg->id_tanque        = $request->tanque;
                $resumenSalidaReg->temperatura      = $request->temperatura;
                $resumenSalidaReg->id_finca         = $id_finca;
                $resumenSalidaReg->user_id          = $userId;     

            $resumenSalidaReg->save();

            # Actualizamos el Tanque. 
            $updaTanque = \App\Models\sgtanque::findOrFail($request->tanque);  
            $queda  = $updaTanque->queda;
            $salida = $updaTanque->salida;

            /*
            if ($request->difmanejo >0 ) {
                $updaTanque->salida  = ($salida + $request->cant_entregada) - $request->difmanejo;
                $updaTanque->queda   = ($queda - $request->cant_entregada ) + $request->difmanejo;
                     
            } else {
                $updaTanque->salida  = ($salida + $request->cant_entregada);
                $updaTanque->queda   = ($queda - $request->cant_entregada);

            }
             */   
            $updaTanque->salida  = ($salida + $request->cant_entregada);
            $updaTanque->queda   = ($queda - $request->cant_entregada);    
            
            $updaTanque->save();

            # En el caso que sea Quesera
            if ($request->caso=="Q") {
                
                $queseraNewReg = new \App\Models\sgquesera;

                    $queseraNewReg->fecha = $request->fecha;
                    $queseraNewReg->lecherecibida   = $request->cant_entregada;
                    $queseraNewReg->lecheprocesada  = $request->leche_procesada;
                    $queseraNewReg->quesoproducido  = $request->qproducido;
                    $queseraNewReg->factor          = $request->factor;
                    $queseraNewReg->remanente       = $request->remanente;
                    $queseraNewReg->tipoqueso_id    = $request->tipoqueso;
                    $queseraNewReg->id_finca        = $id_finca;

                $queseraNewReg->save(); 

            }

    
        # Return debe ser un redireccionamiento
        return redirect()->route('salida_lecherebanho',$id_finca);
        
        # return back()->with('reg','ok');
    }

   
    public function create_entrega(Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','entrega.crear');
       
         # Formateamos la fecha d/m/y en Y-m-d
        $fecha = Carbon::createFromFormat('d/m/Y', $request->fecha_reciboR);

        $fecha = Carbon::parse($fecha)->format('Y-m-d');

        $tanque = \App\Models\sgtanque::findOrFail($request->tanque_entrega);

        $id_tanque = $tanque->id;     
    

        # Validamos que la leche entregada no sea mayor a lo que queda
        if ($request->lrecibida_entrega > $tanque->queda) {
            return back()->with('msj','queda');
        }

        $updateTanque = \App\Models\sgtanque::findOrFail($request->tanque_entrega);

            $updateTanque->salida   = $request->lrecibida_entrega; 

            $updateTanque->queda    = $updateTanque->queda - $request->lrecibida_entrega; 

        $updateTanque->save();

        # Guardamos la entrega entrega
        $updateRegister = new \App\Models\sgentrega_lecr;

            $updateRegister->costlt         = $request->costlt_entrega;
            $updateRegister->entregada      = true;
            $updateRegister->ingresosbrutos = $request->ingresobruto_entrega; 
            $updateRegister->lecherecibida  = $request->lrecibida_entrega;
            $updateRegister->destinoentrega = $request->registro_destino;
            $updateRegister->cliente        = $request->cliente_entrega;
            $updateRegister->fecha_recibo   = $fecha;
            $updateRegister->temperatura    = $request->temp_entrega;
            $updateRegister->Ph             = $request->ph_entrega;
            $updateRegister->cant_grasa     = $request->grasa_entrega;
            $updateRegister->id_tanque      = $id_tanque;
            $updateRegister->id_finca       = $id_finca;
            
        $updateRegister->save();


        $newRegister = new \App\Models\sgentrega_lecr_hist;

            $newRegister->costlt         = $request->costlt_entrega;
            $newRegister->entregada      = true;
            $newRegister->ingresosbrutos = $request->ingresobruto_entrega;
            $newRegister->lecherecibida  = $request->lrecibida_entrega;
            $newRegister->destinoentrega = $request->registro_destino;
            $newRegister->cliente        = $request->cliente_entrega;
            $newRegister->fecha_recibo   = $fecha;
            $newRegister->temperatura    = $request->temp_entrega;
            $newRegister->Ph             = $request->ph;
            $newRegister->cant_grasa     = $request->grasa;
            $newRegister->id_tanque      = $id_tanque;
            $newRegister->id_finca       = $id_finca;
        
        $newRegister->save();

        
        
        return back()->with('msj', 'succes');
    }

    //Filtra los tanques por su ID
    public function filterTanque(Request $request, $id_finca ,$id)
    {

        if($request->ajax()){
            $tanque = \App\Models\sgtanque::filtrarTanque($id_finca,$id); 
            return response()->json($tanque);
        }
    }


    public function update_quesera(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','quesera.editar');

          # Formateamos la fecha d/m/y en Y-m-d
        
        $fecha = Carbon::createFromFormat('d/m/Y', $request->fechaquesera);

        $fecha = Carbon::parse($fecha)->format('Y-m-d');

        $tipoQueso = DB::table('sgtipoquesos')
            ->where([
                    ['id_finca',$id_finca],
                    ['queso','=',$request->tipoquesoquesera],
                    ])
            ->get();
        foreach ($tipoQueso as $value) {
            $id_tipo = $value->id;     
        }    

        $registerUpdate = \App\Models\sgquesera::findOrFail($request->idquesera);
            
            $registerUpdate->fecha          = $fecha;
            $registerUpdate->tipoqueso_id   = $id_tipo;
            $registerUpdate->lecherecibida  = $request->lrecibidaquesera;
            $registerUpdate->lecheprocesada = $request->lprocesadaquesera;
            $registerUpdate->quesoproducido = $request->qproducidoquesera;
            $registerUpdate->factor         = $request->factorquesera;
            $registerUpdate->remanente      = $request->remanentequesera;

        $registerUpdate->save();

        return back()->with('msj', 'succes');

    }

    public function update_entrega(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','entrega.editar');

        # Formateamos la fecha d/m/y en Y-m-d
        $fecha = Carbon::createFromFormat('d/m/Y', $request->fecha_recibo);

        $fecha = Carbon::parse($fecha)->format('Y-m-d');

        $tanque = \App\Models\sgtanque::findOrFail($request->tanqueentrega);

        $id_tanque = $tanque->id;     
    

        # Validamos que la leche entregada no sea mayor a lo que queda
        if ($request->lrecibidaentrega> $tanque->queda) {
            return back()->with('msj','queda');
        }

        $updateTanque = \App\Models\sgtanque::findOrFail($request->tanqueentrega);

            $updateTanque->salida   = $request->lrecibidaentrega; 

            $updateTanque->queda    = $updateTanque->queda - $request->lrecibidaentrega; 

        $updateTanque->save();

        # Guardamos la entrega entrega
        $updateRegister = \App\Models\sgentrega_lecr::findOrFail($request->identrega);

            $updateRegister->costlt         = $request->costltentrega;
            $updateRegister->entregada      = true;
            $updateRegister->ingresosbrutos = $request->ingresobrutoentrega; 
            $updateRegister->lecherecibida  = $request->lrecibidaentrega;
            $updateRegister->destinoentrega = $request->destino;
            $updateRegister->cliente        = $request->clienteentrega;
            $updateRegister->fecha_recibo   = $fecha;
            $updateRegister->temperatura    = $request->tempentrega;
            $updateRegister->Ph             = $request->phentrega;
            $updateRegister->cant_grasa     = $request->grasaentrega;
            $updateRegister->id_tanque      = $id_tanque;
            
        $updateRegister->save();

        return back()->with('msj', 'succes');

    }

        
    public function eliminar_quesera (Request $request, $id_finca, $id)
    {
        Gate::authorize('haveaccess','quesera.eliminar');

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $registerDelete = \App\Models\sgquesera::findOrFail($id);
 
        try {

            $registerDelete->delete();

            return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        
        }
        
    }

    public function eliminar_entrega (Request $request, $id_finca, $id)
    {
        Gate::authorize('haveaccess','entrega.eliminar');

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $registerDelete = \App\Models\sgentrega_lecr::findOrFail($id);
 
        try {

            $registerDelete->delete();

            return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        
        }
        
    }

    
    # Ordeno por serie

    #Muestra la vista para crear por vientre
    public function produccion_serie (Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','lecheespecifica');
        
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $lotesOrdeno = DB::table('sglotes')
                ->where([
                        ['id_finca',$id_finca],
                        ['tipo','=','Prod']
                        ])
                ->get();

        $ordenhoRebano = DB::table('sglecas')
                ->join('sglotes','sglotes.id_lote','=','sglecas.lote_id')
                ->where([
                        ['sglecas.id_finca','=',$id_finca],
                        ])    
                ->get()->groupBy('nombre_lote');


        # return $ordenhoRebano;        

        $ultimoOrdenho = DB::table('sg_reg_lac_rebas')
               # ->select('sg_reg_lac_rebas.lote_id', DB::raw('MAX(sg_reg_lac_rebas.fecha) as fecha'))
                ->join('sglotes','sglotes.id_lote','=','sg_reg_lac_rebas.lote_id')
                ->where([
                        ['sg_reg_lac_rebas.id_finca','=',$id_finca],
                        ])    
                ->get()->pluck('lote_id');

        $fechaHoy = Carbon::now()->format('Y-m-d');       

        return view('milkproduction.lactancia_vientre', get_defined_vars());
    }

    public function getData(Request $request, $id_finca, $id)
    {

        #$data = Data::find($id);
        $data = DB::table('sg_reg_lac_rebas')
                ->select('sg_reg_lac_rebas.lote_id','sg_reg_lac_rebas.fecha','sg_reg_lac_rebas.lttotal','sglotes.nombre_lote')
                ->join('sglotes','sglotes.id_lote','=','sg_reg_lac_rebas.lote_id')
                ->where([
                        ['sg_reg_lac_rebas.id_finca',$id_finca],
                        ['sg_reg_lac_rebas.lote_id',$id],
                        ])
                ->orderBy('sg_reg_lac_rebas.lote_id','ASC')            
                ->get();                
        // Asegúrate de retornar los datos que necesitan O puedes agregar más campos según tus necesidades
        return response()->json($data);
    }


    public function getDataYear(Request $request, $id_finca, $year)
    {
        
        $columnaFecha = 'fecha';


        // 2. Realizar la consulta a la base de datos para agrupar por mes
        $registrosPorMes = \App\Models\sglecr::select(
                                DB::raw('MONTH(' . $columnaFecha . ') as mes_numero'), // Extrae el número del mes
                                DB::raw('SUM(cant) as total_cant_leche'),// Extrae el número del mes
                                DB::raw('SUM(ltam) as total_cant_lam'),
                                DB::raw('SUM(ltpm) as total_cant_lpm')
                                 // Ejemplo: Suma la cantidad por mes
                                )
                            ->whereYear($columnaFecha, $year) // Filtra por el año especificado
                            ->groupBy('mes_numero') // Agrupa los resultados por el número del mes
                            ->orderBy('mes_numero', 'asc') // Ordena los meses de enero a diciembre
                            ->get();

        // 3. Mapear los números de mes a sus nombres en español para una mejor presentación
        $nombresMeses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
        ];

        $data = $registrosPorMes->map(function ($item) use ($nombresMeses) {
            $item->nombre_mes = $nombresMeses[$item->mes_numero] ?? 'Desconocido';
            return $item;
        });
               
        // Asegúrate de retornar los datos que necesitan O puedes agregar más campos según tus necesidades
        return response()->json($data);
    }

 
    # Lote de orde;o
    public function lote_ordeno (Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','lecherebanho');
        
        $finca = \App\Models\sgfinca::findOrFail($id_finca);
     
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

        $edadMaxTipologia = DB::table('sgtipologias')
                ->select(DB::raw('MAX(edad) as edadmax'))
                ->where('id_especie', $especie_finca)
                ->get();  

      
       
        foreach ($edadMaxTipologia as $key ) {
             $edadmax = $key->edadmax; 
         }  


        $seriesSearch   = explode(',',$request->serie);
        $slice_chip     = explode(',',$request->chiptid);   

        if ( !empty($request->serie) && !empty($request->chiptid) ) {
               
            return back()->with('mensaje','search'); 
        }

        $loteEstrategico = DB::table('sglotes')
            ->where([
                    ['id_finca','=',$id_finca],
                    ['tipo','=','Estrategico'],
                    ])
            ->get(); #hardcode   

        
        $loteOrdeno = DB::table('sglotes')
                ->where([
                        ['id_finca',$id_finca],
                        ['tipo','=','Prod'],
                        ])
                ->get();


        # Con este Query se muestran las series hembras que esten vacias y preñadas pero con fecha a proximada de parto entre 01-01-$año y Fecha final de la campaña. 
        $query = DB::table('sganims')
                ->select('sganims.id','sganims.serie','sganims.chipt_id','sganims.codmadre','sgtipologias.nomenclatura','sgtipologias.nombre_tipologia','sgtipologias.prenada','sgtipologias.edad','sganims.edad', 'sganims.pesoactual','sganims.pesoactual','sganims.sexo','sganims.nombrelote', 'sganims.lprod', 'sganims.data','sganims.prenada','sgprenhezs.fepre','sgprenhezs.fecap')
                ->join('sgtipologias', 'sgtipologias.id_tipologia','=','sganims.id_tipologia')
                ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sganims.id')    
                ->where([
                        ['sganims.status', 1],
                        ['sganims.destatado',1],
                        ['sganims.sexo',0],
                       # ['sganims.parida','=',1],
                        ['sganims.nparto','>=',0],
                        ['sgtipologias.edad','>=',$edadmax],
                        ['sganims.id_finca', '=', $finca->id_finca],
                        ])
                ->where('sganims.nabortoreport','>=',0)
                ->where('sganims.npartonc','>=',0)
                ->orderBy('sganims.id','ASC');

            ($request->serie==null) ? "": $query->whereIn('sganims.serie',$seriesSearch); 
            ($request->chiptid==null) ? "":$query->whereIn('sganims.chipt_id',$slice_chip);
            ($request->loteestrategico==null) ? "":$query->where('sganims.nombrelote','=',$request->loteestrategico);
           
        $seriesPro = $query->take(150)->paginate(7);         


        $fechaHoy = Carbon::now()->format('Y-m-d');       

        return view('milkproduction.lote_ordeno', get_defined_vars());
    }

    public function asignarseriesloteprod(Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','loteproduccion');               
        
        # return $request;

        $timesTamps = Carbon::now()->toDateTimeString();
        
        # Validamos los campos Nombre de lote y las series a través de su id
        $request->validate([
            'loteprod'  =>['required',],
            'id'        =>['required',],
            'fecprod'   =>['required',],
        ]);

        $finca = \App\Models\sgfinca::findOrFail($id_finca);
   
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

        $cont = count($request->id);
        for($i=0; $i < $cont; $i++){                         

            $series = \App\Models\sganim::findOrFail($request->id[$i]);

            $serie = $series->serie;

            # Actualizamos el estatus de la serie
            $activoUpdateloteProdu = DB::table('sganims')
                ->where([
                        ['id',$request->id[$i]],
                        ['id_finca', $finca->id_finca],
                        ])
                ->update([
                          'lprod'       =>$request->loteprod,
                          'fecprod'     =>$request->fecprod,
                          'updated_at'  =>$timesTamps
                         ]);                 
        }   

        return back()->with('msj', 'succes');
    }  
  
    public function parametrizarloteprod(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','loteproduccion');               
        
        $timesTamps = Carbon::now()->toDateTimeString();
        
        $finca = \App\Models\sgfinca::findOrFail($id_finca);
   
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
        
        $pP = DB::table('sgparametros_reproduccion_leches')
            ->where([
                    ['id_finca',$id_finca],    
                    ])
            ->first();
        
        $lotesProduccion = DB::table('sglotes')
            ->where([
                    ['id_finca',$id_finca],
                    ['tipo','=','Prod'],
                    ])
            ->get();            

        $lotesParametrizados = DB::table('sglote_prod_parametro')
            ->select('sglote_prod_parametro.id','sglote_prod_parametro.lote_id','sglote_prod_parametro.indicador','sglotes.nombre_lote')
            ->join('sglotes','sglote_prod_parametro.lote_id','=','sglotes.id_lote')
            ->where([
                    ['finca_id',$id_finca],
                    ])->get();


        return view('milkproduction.parametrizar_lote_produccion', get_defined_vars());

    }

    public function saveParametrosProduccion(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','loteproduccion');               
        
        $timesTamps = Carbon::now()->toDateTimeString();
        
        $finca = \App\Models\sgfinca::findOrFail($id_finca);
   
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
        
        $count = count($request->filtros);
        
        for ($i=0; $i < $count; $i++) { 

            $loteParametro = DB::table('sglote_prod_parametro')->insert([
                'lote_id'       => $request->filtros[$i]['lote'],
                'indicador'     => $request->filtros[$i]['valor'],
                'finca_id'      => $id_finca,
                'created_at'    => $timesTamps,
                'updated_at'    => $timesTamps
            ]);

        }    

         return back()->with('msj', 'succes');

    }


    public function updateParametrosProduccion(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','loteproduccion');               
        
        $timesTamps = Carbon::now()->toDateTimeString();
        
        $finca = \App\Models\sgfinca::findOrFail($id_finca);
   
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
 
        $updateRegistro = DB::table('sglote_prod_parametro')
                ->where([
                        ['finca_id',$id_finca],
                        ['id',$request->id_reg],    
                        ])
                ->update([
                        'lote_id'=>$request->lote
                        ]);
            
         return back()->with('msj', 'succes');

    }

    public function vista_pesaje_lactancia(Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','loteproduccion');  
        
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
                ->select('sganims.id','sganims.serie','sganims.chipt_id','sganims.lprod','sganims.fecup','sganims.fecprod','sganims.fecus','sgprenhezs.fepre','sgprenhezs.fecap','sgprenhezs.intdiaabi',DB::raw($ida." ".'as idacal'), 'sgprenhezs.pre_culminada','sgtipologias.nomenclatura')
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

                  
        return view('milkproduction.vista_pesaje_lactancia',get_defined_vars());
    }

    public function save_produccion (Request $request, $id_finca)
    {
 
        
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

        $lotesParametrizados = DB::table('sglote_prod_parametro')
                ->where([
                         ['finca_id',$id_finca],   
                        ])
                ->get();

        if(!$lotesParametrizados->count()>0){
            return back()->with('lotes','sinparametros');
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

            # 2.4.- Validamos el Total.
            if ( ($request->prodtotal[$request->id[$i]]==null) or ($request->prodtotal[$request->id[$i]]==0) ) {
                return back()->with('prodtotal',$series->serie); 
            }
            
            # 2.5.- Validamos los pezones.
            if ( ($request->pezonesactivo[$request->id[$i]]==null) or ($request->pezonesactivo[$request->id[$i]]==0) ) {
                return back()->with('pezonesactivos',$series->serie); 
            }

            # Debemos obtener el ciclo, a traves del historial de secado.

            $histSecado = DB::table('sghistsecados')
                ->where([
                        ['id_finca',$id_finca],
                        ['id_serie',$request->id[$i]],
                        ])
                ->count();

            # con el conteo, sabremos cuantos ciclos a cumplido el vientre en el ordenho    
            $nro_ciclo = $histSecado + 1;     

            # informacion de  pesaje Lactancia
            $pesoLact = DB::table('sglecas')
                    #->select(DB::raw('MAX(fecha) as fecultimolact'))
                    ->where([
                            ['id_finca',$id_finca],
                            ['id_serie',$request->id[$i]],
                            ['nro_ciclo',$nro_ciclo],
                            ])
                    ->get();
            # Calculamos el numero de pesaje Pesaje         
            $nro_pesaje =  $pesoLact->count() +  1;       

            if ($pesoLact->count()>0) {
                $fecultimolact = $pesoLact->max('fecha');
                $difdia = Carbon::parse($request->fecha)->diffInDays($fecultimolact);
            }else{
                $difdia = 0;
            }
            
            # Áca los valores acumulados
            $diasAcumulado      = $pesoLact->sum('difdia') + $difdia;
            $lactanciaEstimada  = $request->prodtotal[$request->id[$i]] * $difdia;
            

            if($pesoLact->count()<1){
                $lactanciaAcumulada = $pesoLact->sum('lttotal') + $request->prodtotal[$request->id[$i]];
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
                $pesajeLactanciaNuevo->fecha       = $request->fecha;
                $pesajeLactanciaNuevo->difdia      = $difdia;
                
                $pesajeLactanciaNuevo->dias_acumulado       = $diasAcumulado;
                $pesajeLactanciaNuevo->lactancia_acumulada  = $lactanciaAcumulada;
                $pesajeLactanciaNuevo->lactancia_estimada   = $lactanciaEstimada;

                # Si el tipo de alimento es general 
                if($request->tipoalimento == "G" ){
                    $pesajeLactanciaNuevo->product_gen  = implode(',',$request->alimentogeneal);
                    $pesajeLactanciaNuevo->cant_gen     = $request->cant_gen;    
                }

                $pesajeLactanciaNuevo->dia_tipo    = $request->tipodias;
                $pesajeLactanciaNuevo->humedad     = $request->humedad;
                $pesajeLactanciaNuevo->temperatura = $request->temperatura;

                $pesajeLactanciaNuevo->potrero_id  = $request->potrero;
                $pesajeLactanciaNuevo->lote_id     = $idLote;

                $pesajeLactanciaNuevo->cant_pezones = $request->pezonesactivo[$request->id[$i]];

                $pesajeLactanciaNuevo->lt_am    = $request->prodam[$request->id[$i]];
                $pesajeLactanciaNuevo->lt_pm    = $request->prodpm[$request->id[$i]];
                $pesajeLactanciaNuevo->lttotal  = $request->prodtotal[$request->id[$i]];

                $pesajeLactanciaNuevo->obser    = $request->obser[$request->id[$i]];

                $pesajeLactanciaNuevo->nro_pesaje   = $nro_pesaje;
                $pesajeLactanciaNuevo->nro_ciclo    = $nro_ciclo;

            $pesajeLactanciaNuevo-> save();


            #2.2.- Guardamos en la tabla los registros historicos
            $pesajeLactanciaNuevo = new \App\Models\sgleca_historico;
 
                $pesajeLactanciaNuevo->id_finca    = $finca->id_finca;
                $pesajeLactanciaNuevo->id_serie    = $series->id;
                $pesajeLactanciaNuevo->serie       = $series->serie;
                $pesajeLactanciaNuevo->fecha       = $request->fecha;
                $pesajeLactanciaNuevo->difdia      = $difdia;
                
                $pesajeLactanciaNuevo->dias_acumulado = $diasAcumulado;
                $pesajeLactanciaNuevo->lactancia_acumulada  = $lactanciaAcumulada;

                $pesajeLactanciaNuevo->dia_tipo    = $request->tipodias;
                $pesajeLactanciaNuevo->humedad     = $request->humedad;
                $pesajeLactanciaNuevo->temperatura = $request->temperatura;

                $pesajeLactanciaNuevo->potrero_id  = $request->potrero;
                $pesajeLactanciaNuevo->lote_id     = $idLote;
                

                # Si el tipo de alimento es general 
                if($request->tipoalimento == "G" ){
                    $pesajeLactanciaNuevo->product_gen  = implode(',',$request->alimentogeneal);
                    $pesajeLactanciaNuevo->cant_gen     = $request->cant_gen;    
                }

                /*
                  # Se comenta blqoeu de codigo por inabilitacion de la opcion alimento especifico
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
                $pesajeLactanciaNuevo->cant_pezones = $request->pezonesactivo[$request->id[$i]];

                $pesajeLactanciaNuevo->lt_am    = $request->prodam[$request->id[$i]];
                $pesajeLactanciaNuevo->lt_pm    = $request->prodpm[$request->id[$i]];
                $pesajeLactanciaNuevo->lttotal  = $request->prodtotal[$request->id[$i]];
                $pesajeLactanciaNuevo->obser    = $request->obser[$request->id[$i]];

                $pesajeLactanciaNuevo->nro_pesaje   = $nro_pesaje;
                $pesajeLactanciaNuevo->nro_ciclo    = $nro_ciclo;
               
            $pesajeLactanciaNuevo-> save();

            # Actualizamos el lote de produccion segun la comparacion del pesaje

            # $request->prodtotal[$request->id[$i]];
            $lotesParametrizados = DB::table('sglote_prod_parametro')
                ->where([
                        ['finca_id',$id_finca],  
                        ['indicador','<=',$request->prodtotal[$request->id[$i]]]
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

        }

        # Buscamos si ya existe un registro de resumen para la fecha

        $resumen = DB::table('sg_reg_lac_rebas')
                    ->where([
                            ['id_finca',$id_finca],
                            ['lote_id',$idLote],
                            ])
                    ->whereDate('fecha',$request->fecha)
                    ->count();
        
        # Si existe hacemos un update sino creamos un registro nuevo

        # Calculamos el resumen

            $lechePesada = DB::table('sglecas')
                    ->where([
                            ['id_finca',$id_finca],
                            ])
                    ->whereDate('fecha',$request->fecha)
                    ->get();

            # Asumiendo que es un guardado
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
                            ->whereDate('fecha',$request->fecha)
                            ->update([
                                        'lt_am'=>$sumLt_am, 
                                        'lt_pm' => $sumLt_pm,
                                        'leche_por_animal'    => $lecheVientre, 
                                        'cant_anim_ordenho'   => $seriesOderno, 
                                        'lttotal'             => $sumLt_to
                                     ]);              
        } else {
            $pesajeResumen = new \App\Models\sgRegLacReba;

                $pesajeResumen->fecha = $request->fecha;
                $pesajeResumen->lt_am = $sumLt_am;
                $pesajeResumen->lt_pm = $sumLt_pm;
                $pesajeResumen->difdia = $difdia; 
                $pesajeResumen->leche_por_animal    = $lecheVientre; 
                $pesajeResumen->cant_anim_ordenho   = $seriesOderno; 
                $pesajeResumen->lttotal             = $sumLt_to; 
                $pesajeResumen->ph             = $request->ph; 
                $pesajeResumen->grasa_percent  = $request->grasa; 
                $pesajeResumen->dia_tipo       = $request->tipodias; 
                $pesajeResumen->temperatura    = $request->temperatura; 
                $pesajeResumen->humedad         = $request->humedad;
                $pesajeResumen->lote_id         = $idLote;
                $pesajeResumen->id_finca        = $id_finca;
            $pesajeResumen->save();            // code...
        }
                    
        return back()->with('msj', 'succes'); 
    }

    public function detalleloteordeno (Request $request, $id_finca, $lte)
    {
        $nombre_lote = decrypt($lte);

        # Con el Id_finca obtenemos la finca
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $loteOrdenho = DB::table('sglotes')
            ->select('id_lote')
            ->where([
                    ['id_finca',$id_finca],
                    ['tipo','=','Prod'],
                    ['nombre_lote','=',$nombre_lote],
                    ])
            ->get();

        foreach ($loteOrdenho as $value) {
           $idLoteOrd = $value->id_lote;
        }    


        $seriesOrdenho = DB::table('sglecas')
            ->select('sglecas.id','sglecas.serie','sglecas.id_serie','sglecas.fecha','sglecas.lt_am','sglecas.lt_pm','sglecas.difdia','sglecas.lactancia_acumulada','sglecas.dias_acumulado','lactancia_estimada','sglecas.lttotal','sglecas.activo','sglecas.lote_id','sglotes.nombre_lote','sglecas.id_finca','sglecas.cant_pezones','sglecas.dia_tipo','sglecas.humedad','sglecas.temperatura','sglecas.product_gen','sglecas.cant_gen','sglecas.product_esp','sglecas.cant_esp','sg_potreros.nombre','sganims.chipt_id','sglecas.potrero_id', 'sglecas.obser')

            ->join('sg_potreros','sg_potreros.id','=','sglecas.potrero_id')
            ->join('sganims','sganims.id','=','sglecas.id_serie')
            ->join('sglotes','sglotes.id_lote','=','sglecas.lote_id')
            #->join('sg_products','sg_products.id','=','sglecas.product_id')
            ->where([
                    ['sglecas.id_finca',$id_finca],
                    ['sglecas.lote_id',$idLoteOrd],
                    ])
            ->get();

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


        $concentrados = DB::table('sg_products')
                    ->select('sg_products.id as producto_id','sg_products.nombre as nombre_producto','sg_categorias.id as categoria_id','sg_categorias.nombre as nombre_categoria','sg_products.stock','sg_products.unidad')
                    ->join('sg_categorias','sg_categorias.id','=','sg_products.categoria_id')
                    ->where([
                            ['sg_products.id_finca',$id_finca],
                            ['sg_products.stock','>',0],
                            ])
                    ->get()->groupBy('nombre_categoria'); 

        $prodRebanho = DB::table('sg_reg_lac_rebas')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->get();

 
        $fechaHoy = Carbon::now()->format('Y-m-d');  
        # return $seriesOrdenho;

        return view('milkproduction.detalle_lote_ordeno',get_defined_vars());
    }

    
    public function update_produccion (Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','produccion.update');   
        
        #Validando los datos
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        
         $request->validate([
            'id'            =>['required', ],
            'fecha'         =>['required', ],
            'potrero'       =>['required', ],
            'humedad'       =>['required', ],
            'temperatura'   =>['required', ],
        ]);
         
        # Ubicamos a traves del modelo el registro actual a modificar
        $currentProduccion = \App\Models\sgleca::findOrFail($request->id);

        # Nutricion General
        $prodArrayActual = explode(',', $currentProduccion->product_gen);
        $cantArrayActual = explode('-', $currentProduccion->cant_gen);
        $cantRequest     = explode('-',$request->cant_gen);

        # Nutricion Especifica.
        $prodArrayActualEsp = explode(',', $currentProduccion->product_esp);
        $cantArrayActualEsp = explode('-', $currentProduccion->cant_esp);
        $cantRequestEsp     = explode('-',$request->cant_esp);

        # Validamos si tienen el mismo numero de contenido  Nutricion General
        $countRequest   = (is_null($request->alimento_gen)) ? 0 : count($request->alimento_gen) ;
        $countArrActual = (is_null($currentProduccion->product_gen)) ? 0 : count($prodArrayActual);
        

        # Validamos si tienen el mismo numero de contenido  Nutricion Especifico
        $countRequestEsp   = (is_null($request->alimento)) ? 0 : count($request->alimento);
        $countArrActualEsp = (is_null($currentProduccion->product_esp)) ? 0 : count($prodArrayActualEsp);

        $currentFecha       = $currentProduccion->fecha;
        $currentdifdia      = $currentProduccion->difdia;
        $currentSerieID     = $currentProduccion->id_serie;
        $currentDiasAcum    = $currentProduccion->dias_acumulado;
        
    
        # Encontramos el Id anterior al modificado
        $idAnterior = DB::table('sglecas')
            ->where([
                    ['id_finca',$id_finca],
                    ['id','<',$request->id],
                    ['id_serie','=',$currentSerieID],
                    ])
            ->get();

        # Validamos si la modificacion hace cambio de registro
        if ($request->fecha != $currentFecha) {

            # Calculamos la diferencia de dias entre las fechas.
            $difdia = Carbon::parse($request->fecha)->diffInDays($currentFecha);

            # Calculamos la lactancia estimada
            $lactanciaEstimada = $request->prodtotal * $difdia;
            

            if ($idAnterior->count()>0) {
                # Dias Acumulados.
                $dias_acumulado    = $difdia + $idAnterior->sum('dias_acumulado');

                # Lactancia Acumulada 
                $lactanciaAcumulada = $idAnterior->max('lactancia_acumulada') + $lactanciaEstimada;            
            
            } else {
                # Si no existen rgistro
                $lactanciaAcumulada = $request->prodtotal;
                $dias_acumulado    = $difdia;
            }

        }else{ 
            # Suponiendo que no existan cambios de fechas.
            $difdia = $currentdifdia;
            
            # Calculamos la lactancia estimada
            $lactanciaEstimada = $request->prodtotal * $difdia;

            # Dias Acumulados.
            $dias_acumulado = $currentDiasAcum;

            if ($idAnterior->count()>0) {
               
                # Lactancia Acumulada 
                $lactanciaAcumulada = $idAnterior->max('lactancia_acumulada') + $lactanciaEstimada;            
            
            } else {
                # Si no existen rgistro
                $lactanciaAcumulada = $request->prodtotal;
            }

        }

        # Valida que el campo Nutricion general haga un request vacio con valores en sus cantidades.
        $alimentoGeneral = null;
        if (!is_null($request->alimento_gen)) {

            $alimentoGeneral = implode(',', $request->alimento_gen);

            # Validacion General
            $countAlimentoGeneral = count($request->alimento_gen);
            
            # Explode de cadena 
            $cantGenArray = explode('-',$request->cant_gen);
            $countCantGen = count($cantGenArray);    

            if($countAlimentoGeneral <> $countCantGen){
                return back()->with('alim','cantgen');
            } 


        }

        $alimentoEsp = null;
        if (!is_null($request->alimento)) {

            $alimentoEsp = implode(',', $request->alimento);

            # Validacion General
            $countAlimentoEsp = count($request->alimento);
            
            # Explode de cadena 
            $cantEspArray = explode('-',$request->cant_esp);
            $countCantEsp = count($cantEspArray);    

            if($countAlimentoEsp <> $countCantEsp){
                return back()->with('alim','cantgen');
            } 
            

        }

        $updateProdccion = \App\Models\sgleca::findOrFail($request->id);

            $updateProdccion->fecha = $request->fecha;
            $updateProdccion->lt_am = $request->prodam;
            $updateProdccion->lt_pm     = $request->prodpm;
            $updateProdccion->lttotal   = $request->prodtotal;
            $updateProdccion->lote_id   = $request->lprod;
            $updateProdccion->kg        = $request->cantidad;
            $updateProdccion->cant_pezones  = $request->pezonesactivo;
            $updateProdccion->dia_tipo      = $request->tipodias;
            
            $updateProdccion->product_gen   = $alimentoGeneral;
            $updateProdccion->cant_gen      = $request->cant_gen;

             $updateProdccion->product_esp  = $alimentoEsp;
            $updateProdccion->cant_esp      = $request->cant_esp;

            $updateProdccion->humedad       = $request->humedad;
            $updateProdccion->temperatura   = $request->temperatura;
            $updateProdccion->potrero_id    = $request->potrero;

            #calculamos las variables acumuladas.
            $updateProdccion->lactancia_acumulada   = $lactanciaAcumulada;
            $updateProdccion->lactancia_estimada    = $lactanciaEstimada;
            $updateProdccion->difdia                = $difdia;
            $updateProdccion->dias_acumulado        = $dias_acumulado;
            $updateProdccion->obser                 = $request->obser;

        $updateProdccion->save();


        # Actualizamos el Historial
        $updateHistorial = DB::table('sgleca_historicos')
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie',$updateProdccion->id_serie],
                    ['lote_id',$updateProdccion->lote_id],
                    ])
            ->whereDate('fecha',$updateProdccion->fecha)       
            ->update([
                        'fecha' => $request->fecha,
                        'lt_am' => $request->prodam,
                        'lt_pm'     => $request->prodpm,
                        'lttotal'   => $request->prodtotal,
                        'lote_id'   => $request->lprod,
                        'kg'        => $request->cantidad,
                        'cant_pezones' => $request->pezonesactivo,
                        'dia_tipo'     => $request->tipodias,
                        'product_gen'  => $alimentoGeneral, 
                        'cant_gen'     => $request->cant_gen,
                        'product_esp'  => $alimentoEsp,
                        'cant_esp'     => $request->cant_esp,
                        'humedad'      => $request->humedad,
                        'temperatura'  => $request->temperatura,
                        'potrero_id'   => $request->potrero,
                        'lactancia_acumulada' => $lactanciaAcumulada,
                        'lactancia_estimada'  => $lactanciaEstimada,
                        'difdia'              => $difdia,
                        'obser'               => $request->obser,
                        'dias_acumulado'      => $dias_acumulado
                     ]);            
        

        # Actualizamos los valores para cuando existe valores posteriores al Id que se está Editando

        # PosteriorID
        $idPosterior = DB::table('sglecas')
            ->where([
                    ['id_finca',$id_finca],
                    ['id','>',$request->id],
                    ['id_serie','=',$currentSerieID],
                    ])
            ->get();

        if ($idPosterior->count()>0) {
            # Si existe
            foreach ($idPosterior as $pitem) {

                $serieEditar = \App\Models\sgleca::findOrFail($request->id);


                $updateProdccion = \App\Models\sgleca::findOrFail($pitem->id);

                    $difDays = Carbon::parse($updateProdccion->fecha)->diffInDays($serieEditar->fecha);
                    
                    $updateProdccion->lactancia_estimada =   $serieEditar->lttotal * $difDays;
                    
                    $lactanciaAcumulada = $serieEditar->lactancia_acumulada + $updateProdccion->lactancia_estimada;

                    $updateProdccion->lactancia_acumulada =  $lactanciaAcumulada;
                    $updateProdccion->difdia              =  $difDays;
                    $updateProdccion->dias_acumulado      =  $difDays + $serieEditar->dias_acumulado;

                $updateProdccion->save();
                
                # Aca actualizamos la vaeiable request Id para actualizar el modelo $seriesEditar.
                $request->id = $updateProdccion->id;

                # Actualizamos el Historial
                $updateHistorial = DB::table('sgleca_historicos')
                    ->where([
                            ['id_finca',$id_finca],
                            ['id_serie',$serieEditar->id_serie],
                            ['lote_id',$serieEditar->lote_id],
                            ])
                    ->whereDate('fecha',$serieEditar->fecha)       
                    ->update([
                                'lactancia_acumulada' => $lactanciaAcumulada,
                                'lactancia_estimada'  => $lactanciaEstimada,
                                'difdia'              => $difdia,
                                'dias_acumulado'      => $dias_acumulado
                             ]);            
            }
            
           
        }
        
        # Nutricion General
        # Validamos si el request es diferente de los registros de la base de datos.
        if(($request->alimento_gen <> $prodArrayActual) ){
           

            # 1.- Si no hay registro en la BD pero hay en el request. (Esta agregando Registro)
            if((!$countArrActual>0) && ($countRequest>0) ){
           
                for ($i=0; $i < $countRequest; $i++) { 

                    # Consultamos el inventario de productos
                    $invProduct = DB::table('sg_products')
                        ->where([
                                  ['nombre','=',$request->alimento_gen[$i]],
                                  ['id_finca',$id_finca]  
                                ])
                        ->get();

                    #Como ya existe el producto, se consulta la disponibilidad actual 
                    foreach ($invProduct as $value) {
                        $stock  = $value->stock;
                        $salida = $value->salida;
                    }  

                    $updateProduct = DB::table('sg_products')
                        ->where([
                                  ['nombre','=',$request->alimento_gen[$i]],
                                  ['id_finca',$id_finca]  
                                ])
                        ->update([
                                    'stock' =>  $stock - floatval($cantRequest[$i]),
                                    'salida'=>  $salida + floatval($cantRequest[$i])
                                 ]);

                }
                # Si hay en la base de datos, pero no hay en el request (Quintan los valores del form)
            }

            # 2.- Hay Registro en la BD Pero Quitaron los registros del request.
            if( ($countArrActual>0) && (!$countRequest>0) ){
           


                for ($i=0; $i < $countArrActual; $i++) { 

                    # Consultamos el inventario de productos
                    $invProduct = DB::table('sg_products')
                        ->where([
                                  ['nombre','=',$prodArrayActual[$i]],
                                  ['id_finca',$id_finca]  
                                ])
                        ->get();

                    #Como ya existe el producto, se consulta la disponibilidad actual 
                    foreach ($invProduct as $value) {
                        $stock  = $value->stock;
                        $salida = $value->salida;
                    }  

                    $updateProduct = DB::table('sg_products')
                            ->where([
                                      ['nombre','=',$prodArrayActual[$i]],
                                      ['id_finca',$id_finca]  
                                    ])
                            ->update([
                                        'stock' =>  $stock + floatval($cantArrayActual[$i]),
                                        'salida'=>  $salida - floatval($cantArrayActual[$i])
                                     ]);

                }
            }

            # 3. Hay Registros en la BD y en el request pero no son iguales
            if( ($countArrActual>0) && ($countRequest>0) ){

                # Validamos los elementos que estan en BD pero fueron quitados del form
                $productSub = array_values(array_diff($prodArrayActual, $request->alimento_gen));

                # Obtenemos el valor borrado.
                $keysSub = array_keys($cantRequest);
                $contSub = count($keysSub); # Cuenta la cantidad de elementos a borrar

                for ($i=0; $i <$contSub ; $i++) { 
                     unset($cantArrayActual[$keysSub[$i]]);
                }
                
                $cantSub = array_values($cantArrayActual);

                # Validamos las elementos  que fueron agregados y que no estan en BD 
                $productAdd = array_values(array_diff($request->alimento_gen, $prodArrayActual));
                $keysAdd = array_keys($cantArrayActual);

                $contAdd = count($keysAdd); # Cuenta la cantidad de elementos a borrar

                for ($i=0; $i <$contAdd ; $i++) { 
                     unset($cantRequest[$keysAdd[$i]]);
                }
                
                $cantAdd = array_values($cantRequest);

    
                #Actualizamos en dos momentos la tabla de productos
                # 1. Productos Retirados
                if (!empty($productSub)) {
                
                    $countproductSub = count($productSub);

                    for ($i=0; $i < $countproductSub ; $i++) { 
                        
                        # Consultamos el inventario de productos BD
                        $invProductDB = DB::table('sg_products')
                            ->where([
                                      ['nombre','=',$productSub[$i]],
                                      ['id_finca',$id_finca]  
                                    ])
                            ->get();


                        #Como ya existe el producto, se consulta la disponibilidad actual 
                        foreach ($invProductDB as $value) {
                            $stock  = $value->stock;
                            $salida = $value->salida;
                        }


                        $updateProduct = DB::table('sg_products')
                            ->where([
                                      ['nombre','=',$productSub[$i]],
                                      ['id_finca',$id_finca]  
                                    ])
                            ->update([
                                        'stock' =>  $stock + floatval($cantSub[$i]),
                                        'salida'=>  $salida - floatval($cantSub[$i])
                                     ]);

                    }
                }

                # 2. Productos Agregados
                if (!empty($productAdd)) {
                
                    $countproductAdd = count($productAdd);

                    for ($i=0; $i < $countproductAdd ; $i++) { 
                        
                        # Consultamos el inventario de productos BD
                        $invProductDB = DB::table('sg_products')
                            ->where([
                                      ['nombre','=',$productAdd[$i]],
                                      ['id_finca',$id_finca]  
                                    ])
                            ->get();


                        #Como ya existe el producto, se consulta la disponibilidad actual 
                        foreach ($invProductDB as $value) {
                            $stock  = $value->stock;
                            $salida = $value->salida;
                        }


                        $updateProduct = DB::table('sg_products')
                            ->where([
                                      ['nombre','=',$productAdd[$i]],
                                      ['id_finca',$id_finca]  
                                    ])
                            ->update([
                                        'stock' =>  $stock - floatval($cantAdd[$i]),
                                        'salida'=>  $salida + floatval($cantAdd[$i])
                                     ]);

                    }
                }                
            }


        }else if(($request->alimento_gen == $prodArrayActual)) {
    
                for ($i=0; $i < $countRequest; $i++) { 
                    
                    # Consultamos el inventario de productos
                        $invProduct = DB::table('sg_products')
                            ->where([
                                      ['nombre','=',$request->alimento_gen[$i]],
                                      ['id_finca',$id_finca]  
                                    ])
                            ->get();

                        #Como ya existe el producto, se consulta la disponibilidad actual 
                        foreach ($invProduct as $value) {
                            $stock  = $value->stock;
                            $salida = $value->salida;
                        } 
   
                    # Si el producto es igual pero las cantidad es mayor 
                    if(($request->alimento_gen[$i]==$prodArrayActual[$i]) && ($cantRequest[$i]>$cantArrayActual[$i]) ){
                        
                        $difSalida = $cantRequest[$i] - $cantArrayActual[$i]; 

                        $updateProduct = DB::table('sg_products')
                            ->where([
                                      ['nombre','=',$request->alimento_gen[$i]],
                                      ['id_finca',$id_finca]  
                                    ])
                            ->update([
                                        'stock' =>  $stock - floatval($difSalida),
                                        'salida'=>  $salida + floatval($difSalida)
                                     ]);

                    }else if(($request->alimento_gen[$i]==$prodArrayActual[$i]) && ($cantRequest[$i]<$cantArrayActual[$i])){

                        $difSalida =  $cantArrayActual[$i] - $cantRequest[$i]; 

                        $updateProduct = DB::table('sg_products')
                            ->where([
                                      ['nombre','=',$request->alimento_gen[$i]],
                                      ['id_finca',$id_finca]  
                                    ])
                            ->update([
                                        'stock' =>  $stock + floatval($difSalida),
                                        'salida'=>  $salida - floatval($difSalida)
                                     ]);
                    }
                    
                } # /end for
        }

        # Nutricion Especifica
        # Validamos si el request es diferente de los registros de la base de datos.
        if(($request->alimento <> $prodArrayActualEsp) ){
           

            # 1.- Si no hay registro en la BD pero hay en el request. (Esta agregando Registro)
            if((!$countArrActualEsp>0) && ($countRequestEsp>0) ){
           
                for ($i=0; $i < $countRequestEsp; $i++) { 

                    # Consultamos el inventario de productos
                    $invProduct = DB::table('sg_products')
                        ->where([
                                  ['nombre','=',$request->alimento[$i]],
                                  ['id_finca',$id_finca]  
                                ])
                        ->get();

                    #Como ya existe el producto, se consulta la disponibilidad actual 
                    foreach ($invProduct as $value) {
                        $stock  = $value->stock;
                        $salida = $value->salida;
                    }  

                    $updateProduct = DB::table('sg_products')
                        ->where([
                                  ['nombre','=',$request->alimento[$i]],
                                  ['id_finca',$id_finca]  
                                ])
                        ->update([
                                    'stock' =>  $stock - floatval($cantRequestEsp[$i]),
                                    'salida'=>  $salida + floatval($cantRequestEsp[$i])
                                 ]);

                }
                # Si hay en la base de datos, pero no hay en el request (Quintan los valores del form)
            }

            # 2.- Hay Registro en la BD Pero Quitaron los registros del request.
            if( ($countArrActualEsp>0) && (!$countRequestEsp>0) ){
           
                for ($i=0; $i < $countArrActualEsp; $i++) { 

                    # Consultamos el inventario de productos
                    $invProduct = DB::table('sg_products')
                        ->where([
                                  ['nombre','=',$prodArrayActualEsp[$i]],
                                  ['id_finca',$id_finca]  
                                ])
                        ->get();

                    #Como ya existe el producto, se consulta la disponibilidad actual 
                    foreach ($invProduct as $value) {
                        $stock  = $value->stock;
                        $salida = $value->salida;
                    }  

                    $updateProduct = DB::table('sg_products')
                            ->where([
                                      ['nombre','=',$prodArrayActualEsp[$i]],
                                      ['id_finca',$id_finca]  
                                    ])
                            ->update([
                                        'stock' =>  $stock + floatval($cantArrayActualEsp[$i]),
                                        'salida'=>  $salida - floatval($cantArrayActualEsp[$i])
                                     ]);

                }
            }

            # 3. Hay Registros en la BD y en el request pero no son iguales
            if( ($countArrActualEsp>0) && ($countRequestEsp>0) ){

                # Validamos los elementos que estan en BD pero fueron quitados del form
                $productSub = array_values(array_diff($prodArrayActualEsp, $request->alimento));

                # Obtenemos el valor borrado.
                $keysSub = array_keys($cantRequestEsp);
                $contSub = count($keysSub); # Cuenta la cantidad de elementos a borrar

                for ($i=0; $i <$contSub ; $i++) { 
                     unset($cantArrayActualEsp[$keysSub[$i]]);
                }
                
                $cantSub = array_values($cantArrayActualEsp);

                # Validamos las elementos  que fueron agregados y que no estan en BD 
                $productAdd = array_values(array_diff($request->alimento, $prodArrayActualEsp));
                

                $keysAdd = array_keys($cantArrayActualEsp);
                $contAdd = count($keysAdd); # Cuenta la cantidad de elementos a borrar
                
                for ($i=0; $i <$contAdd ; $i++) { 
                     unset($cantRequestEsp[$keysAdd[$i]]);
                }
                
                $cantAdd = array_values($cantRequestEsp);


                #Actualizamos en dos momentos la tabla de productos
                # 1. Productos Retirados
                if (!empty($productSub)) {
                
                    $countproductSub = count($productSub);

                    for ($i=0; $i < $countproductSub ; $i++) { 
                        
                        # Consultamos el inventario de productos BD
                        $invProductDB = DB::table('sg_products')
                            ->where([
                                      ['nombre','=',$productSub[$i]],
                                      ['id_finca',$id_finca]  
                                    ])
                            ->get();


                        #Como ya existe el producto, se consulta la disponibilidad actual 
                        foreach ($invProductDB as $value) {
                            $stock  = $value->stock;
                            $salida = $value->salida;
                        }


                        $updateProduct = DB::table('sg_products')
                            ->where([
                                      ['nombre','=',$productSub[$i]],
                                      ['id_finca',$id_finca]  
                                    ])
                            ->update([
                                        'stock' =>  $stock + floatval($cantSub[$i]),
                                        'salida'=>  $salida - floatval($cantSub[$i])
                                     ]);

                    }
                }

                # 2. Productos Agregados
                if (!empty($productAdd)) {
                
                    $countproductAdd = count($productAdd);

                    for ($i=0; $i < $countproductAdd ; $i++) { 
                        
                        # Consultamos el inventario de productos BD
                        $invProductDB = DB::table('sg_products')
                            ->where([
                                      ['nombre','=',$productAdd[$i]],
                                      ['id_finca',$id_finca]  
                                    ])
                            ->get();


                        #Como ya existe el producto, se consulta la disponibilidad actual 
                        foreach ($invProductDB as $value) {
                            $stock  = $value->stock;
                            $salida = $value->salida;
                        }


                        $updateProduct = DB::table('sg_products')
                            ->where([
                                      ['nombre','=',$productAdd[$i]],
                                      ['id_finca',$id_finca]  
                                    ])
                            ->update([
                                        'stock' =>  $stock + floatval($cantAdd[$i]),
                                        'salida'=>  $salida - floatval($cantAdd[$i])
                                     ]);

                    }
                }                
            }


        }else if(($request->alimento == $prodArrayActualEsp)) {
    
                for ($i=0; $i < $countRequestEsp; $i++) { 
                    
                    # Consultamos el inventario de productos
                        $invProduct = DB::table('sg_products')
                            ->where([
                                      ['nombre','=',$request->alimento[$i]],
                                      ['id_finca',$id_finca]  
                                    ])
                            ->get();

                        #Como ya existe el producto, se consulta la disponibilidad actual 
                        foreach ($invProduct as $value) {
                            $stock  = $value->stock;
                            $salida = $value->salida;
                        } 
   
                    # Si el producto es igual pero las cantidad es mayor 
                    if(($request->alimento[$i]==$prodArrayActualEsp[$i]) && ($cantRequestEsp[$i]>$cantArrayActualEsp[$i]) ){
                        
                        $difSalida = $cantRequestEsp[$i] - $cantArrayActualEsp[$i]; 

                        $updateProduct = DB::table('sg_products')
                            ->where([
                                      ['nombre','=',$request->alimento[$i]],
                                      ['id_finca',$id_finca]  
                                    ])
                            ->update([
                                        'stock' =>  $stock - floatval($difSalida),
                                        'salida'=>  $salida + floatval($difSalida)
                                     ]);

                    }else if(($request->alimento[$i]==$prodArrayActualEsp[$i]) && ($cantRequestEsp[$i]<$cantArrayActualEsp[$i])){

                        $difSalida =  $cantArrayActualEsp[$i] - $cantRequestEsp[$i]; 

                        $updateProduct = DB::table('sg_products')
                            ->where([
                                      ['nombre','=',$request->alimento[$i]],
                                      ['id_finca',$id_finca]  
                                    ])
                            ->update([
                                        'stock' =>  $stock + floatval($difSalida),
                                        'salida'=>  $salida - floatval($difSalida)
                                     ]);
                    }
                    
                } # /end for
        }
        
        
        
    
        return back()->with('msj', 'succes');
    }

    public function registro_secado (Request $request, $id_finca)
    {
        

        #return $request;

        Gate::authorize('haveaccess','secado.save');   
        
        # return $request;
        #Validando los datos
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        $updateSecado = DB::table('sganims')
            ->where([
                    ['id_finca',$id_finca],
                    ['id',$request->idserie],
                    ['lprod','=',$request->loteprod],
                    ])
            ->update([
                     'fechasecado'  =>  $request->fechasecado,
                     'lprod'        =>  null,
                    ]);

        $productionLote = DB::table('sglotes')
            ->select('id_lote')
            ->where([
                    ['id_finca',$id_finca],
                    ['nombre_lote','=',$request->loteprod],
                    ])
            ->get();     

        # No se valida ya que se parte de la existencia del lote    
        foreach ($productionLote as $lote) {
            $idLote = $lote->id_lote;
        }   

        # consultaremos los datos de produccion de la serie.    
        $serie = DB::table('sganims')
                ->select('sganims.id','sganims.serie','sganims.fecup','sganims.fechasecado', 'sganims.fecprod')    
                ->where([
                    ['id_finca',$id_finca],
                    ['id',$request->idserie],
                    ['status',1],
                    ])
                ->get();

        # Partiendo de la existencia de la serie obtendremos los valores selecionados        
        foreach ($serie as $item) {
            $ultiParto      =  $item->fecup;
            $fechaSecado    =  $item->fechasecado;
            $fechaProd      =  $item->fecprod;
            $serieNro       =  $item->serie;  
        }         

        $serieLeca = DB::table('sglecas')
            ->where([
                    ['id_finca',$id_finca],
                    ['lote_id',$idLote],
                    ['id_serie',$request->idserie],
                    ])
            ->get();

        $ultCiclo = $serieLeca->max('nro_ciclo');

        $diasAcumulado = $serieLeca->where('nro_ciclo',$ultCiclo)->max('dias_acumulado');
        $produccLact   = $serieLeca->where('dias_acumulado','=',$diasAcumulado)->max('lactancia_acumulada');
        $ultimoPesaje  = $serieLeca->where('nro_ciclo',$ultCiclo)->max('fecha');

        # Constante que no va a cambiar.
        $diasAj305 = 305; #HARDCODE

        $difDays = Carbon::parse($fechaProd)->diffInDays($request->fechasecado);
        # Actualizamos la tabla Historial de Secado. Esta guardara un registro cada vez que se realice el secado.
        if($difDays>0){
            $la305 = ($produccLact/($difDays))*$diasAj305;
        }else{
            $la305 = 0;    
        }
              
        $newRegisterSecado = new \App\Models\sghistsecado;
            $newRegisterSecado->id_serie        = $request->idserie;
            $newRegisterSecado->serie           = $serieNro;
            $newRegisterSecado->inicio_lact     = $fechaProd;
            $newRegisterSecado->fecha_secado    = $request->fechasecado;
             $newRegisterSecado->la305          = $la305;
            $newRegisterSecado->id_finca        = $id_finca;
        $newRegisterSecado->save();


        return back()->with('msj', 'succes');    
    }

    public function retiro_serieproduccion (Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','serieproduccion.retirar');   
        
        #return $request;
        #Validando los datos
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        $updateSecado = DB::table('sganims')
            ->where([
                    ['id_finca',$id_finca],
                    ['id',$request->idserieretiro],
                    ['lprod','=',$request->loteprodretiro],
                    ])
            ->update([
                     'lprod' =>  null,
                    ]);

        return back()->with('msj', 'succes');    
    }

    public function eliminar_datelleordeno (Request $request, $id_finca, $id)
    {
        Gate::authorize('haveaccess','registroordeno.eliminar');   

        $regLeca = \App\Models\sgleca::findOrFail($id);

        $loteProdID = $regLeca->lote_id;
        $fechaProd  = $regLeca->fecha;
        $difDia     = $regLeca->difdia;
        $serieId    = $regLeca->id_serie; 
        
        $productGen = $regLeca->product_gen;
        $productEsp = $regLeca->product_esp;

        $cantGen = $regLeca->cant_gen;
        $cantEsp = $regLeca->cant_esp;
        
        # Eliminamos el registrto.

        try {
              
                $regLeca->delete();
                # Con la fecha y el ID, filtramos en la tabla sglecas. 
                
                # Borramos el registro en la tabla historial
                $histLecas = DB::table('sgleca_historicos')
                    ->where([
                            ['id_finca',$id_finca],
                            ['id_serie',$serieId],
                            ['lote_id',$loteProdID],
                            ])
                    ->whereDate('fecha',$fechaProd)
                    ->delete();
                
                # Hacemos recalculo para las variables lactancia acumulada  y dias acumulado.
                $regAnterior = \App\Models\sgleca::where([
                                                         ['id_finca',$id_finca],
                                                         ['id','<',$id],
                                                         ['id_serie','=',$serieId]
                                                         ])
                                            ->orderBy('id','DESC')
                                            ->first();
                

                # Si existe registro anterior    
                if (!is_null($regAnterior)) {
                    
                    # Obtenemos las variables que nos permitiran actualizar
                    $idAnt         = $regAnterior->id;  
                    
                    $idPosterior = DB::table('sglecas')
                        ->where([
                                ['id_finca',$id_finca],
                                ['id','>',$idAnt],
                                ['id_serie','=',$serieId],
                                ])
                        ->get();

                    if ($idPosterior->count()>0) {
                        # Si existe
                        foreach ($idPosterior as $pitem) {

                            $registroAnt = \App\Models\sgleca::findOrFail($idAnt);

                            $updateProdccion = \App\Models\sgleca::findOrFail($pitem->id);

                                $difDays = Carbon::parse($updateProdccion->fecha)->diffInDays($registroAnt->fecha);
                                
                                # Calculamos la lactancia estimada
                                $lactanciaEstimada = $updateProdccion->lttotal * $difDays;
                                
                                $dias_acumulado    = $difDays + $registroAnt->dias_acumulado;

                                $updateProdccion->lactancia_estimada =   $lactanciaEstimada;                    
                                
                                $lactanciaAcumulada = $registroAnt->lactancia_acumulada + $updateProdccion->lactancia_estimada;

                                $updateProdccion->lactancia_acumulada =  $lactanciaAcumulada;
                                $updateProdccion->difdia              =  $difDays;
                                $updateProdccion->dias_acumulado      =  $dias_acumulado;

                            $updateProdccion->save();
                            
                            # Aca actualizamos la vaeiable request Id para actualizar el modelo $seriesEditar.
                            $idAnt = $updateProdccion->id;

                            # Actualizamos el Historial
                            $updateHistorial = DB::table('sgleca_historicos')
                                ->where([
                                        ['id_finca',$id_finca],
                                        ['id_serie',$pitem->id_serie],
                                        ['lote_id',$pitem->lote_id],
                                        ])
                                ->whereDate('fecha',$pitem->fecha)       
                                ->update([
                                            'lactancia_acumulada' => $lactanciaAcumulada,
                                            'lactancia_estimada'  => $lactanciaEstimada,
                                            'difdia'              => $difDays,
                                            'dias_acumulado'      => $dias_acumulado
                                         ]);            
                        }
                    }   
                
                }else{

                    # Validamos si existen registro posterior del primero
                    $regNext = \App\Models\sgleca::where([
                                                         ['id_finca',$id_finca],
                                                         ['id','>',$id],
                                                         ['id_serie','=',$serieId]
                                                         ])
                                                ->get();
                                            
                    # Si existe al menos un registro                            
                    if(!is_null($regNext->count()>0)){
                       
                       foreach ($regNext as $key => $item) {
                            if ($key==0) {
                               # Primer registro 
                                $updateProdccion = \App\Models\sgleca::findOrFail($item->id);

                                $difDays = 0;
                                # Calculamos la lactancia estimada
                                $lactanciaEstimada = 0;
                                $dias_acumulado    = 0;
                                $updateProdccion->lactancia_estimada =   $lactanciaEstimada;                    
                                
                                $lactanciaAcumulada = $updateProdccion->lttotal;

                                $updateProdccion->lactancia_acumulada =  $lactanciaAcumulada;
                                $updateProdccion->difdia              =  $difDays;
                                $updateProdccion->dias_acumulado      =  $dias_acumulado;

                            $updateProdccion->save();

                        
                            }else{
                                # Hacemos recalculo para las variables lactancia acumulada  y dias acumulado.
                                $regAnterior = \App\Models\sgleca::where([
                                                                         ['id_finca',$id_finca],
                                                                         ['id','<',$item->id],
                                                                         ['id_serie','=',$serieId]
                                                                         ])
                                                            ->orderBy('id','DESC')
                                                            ->first();
                                # Obtenemos las variables que nos permitiran actualizar
                                $idAnt         = $regAnterior->id;  

                               
                                # Registro que no sea el primero
                                $registroAnt = \App\Models\sgleca::findOrFail($idAnt);

                                $updateProdccion = \App\Models\sgleca::findOrFail($item->id);

                                    $difDays = Carbon::parse($updateProdccion->fecha)->diffInDays($registroAnt->fecha);
                                    
                                    # Calculamos la lactancia estimada
                                    $lactanciaEstimada = $updateProdccion->lttotal * $difDays;
                                    
                                    $dias_acumulado    = $difDays + $registroAnt->dias_acumulado;

                                    $updateProdccion->lactancia_estimada =   $lactanciaEstimada;                    
                                    
                                    $lactanciaAcumulada = $registroAnt->lactancia_acumulada + $updateProdccion->lactancia_estimada;

                                    $updateProdccion->lactancia_acumulada =  $lactanciaAcumulada;
                                    $updateProdccion->difdia              =  $difDays;
                                    $updateProdccion->dias_acumulado      =  $dias_acumulado;

                                $updateProdccion->save();
                                
                                # Aca actualizamos la vaeiable request Id para actualizar el modelo $seriesEditar.
                                #$idAnt = $updateProdccion->id; 
                                # Actualizamos el Historial
                                
                           } 
                            $updateHistorial = DB::table('sgleca_historicos')
                                    ->where([
                                            ['id_finca',$id_finca],
                                            ['id_serie',$item->id_serie],
                                            ['lote_id',$item->lote_id],
                                            ])
                                    ->whereDate('fecha',$item->fecha)       
                                    ->update([
                                                'lactancia_acumulada' => $lactanciaAcumulada,
                                                'lactancia_estimada'  => $lactanciaEstimada,
                                                'difdia'              => $difDays,
                                                'dias_acumulado'      => $dias_acumulado
                                             ]);           
                       }

                    }                            
                }        
                    
                # Actualizamos el Resumen con estos datos
                $sgLecaReg = DB::table('sglecas')
                    ->where([
                            ['id_finca',$id_finca],
                            ['lote_id',$loteProdID],
                            ])
                    ->whereDate('fecha',$fechaProd)
                    ->get();    

                $totalAm = $sgLecaReg->sum('lt_am');
                $totalPm = $sgLecaReg->sum('lt_pm');

                $lecheVientre   = $sgLecaReg->avg('lttotal');
                $seriesOderno   = $sgLecaReg->unique('id_serie')->count();
                $sumTotal       = $sgLecaReg->sum('lttotal');
                

                $resumen = DB::table('sg_reg_lac_rebas')
                    ->where([
                            ['id_finca',$id_finca],
                            ['lote_id',$loteProdID],
                            ])
                    ->whereDate('fecha',$fechaProd)
                    ->count();


                # Actualizamos la tabla de reg_lac_rebas
                if ($resumen>0) {
                    $updateResumen = DB::table('sg_reg_lac_rebas')
                            ->where([
                                    ['id_finca',$id_finca],
                                    ])
                            ->whereDate('fecha',$request->fecha)
                            ->update([
                                        'lt_am' =>$totalAm, 
                                        'lt_pm' => $totalPm,
                                        'leche_por_animal'    => $lecheVientre, 
                                        'cant_anim_ordenho'   => $seriesOderno, 
                                        'lttotal'             => $sumTotal
                                     ]);              
                } 

                # Recalculamos el producto.

                if(!is_null($productGen))
                {

                    $arrayProductGen    = explode(',', $productGen);
                    $countProductGen    = count($arrayProductGen);
                    $arrayCantGeneral   = explode('-', $cantGen);

                   
                    for ($p=0; $p <$countProductGen; $p++) { 
                        
                        # Ubicamos la Informacion del Producto

                        $products = DB::table('sg_products')
                                ->where([
                                        ['id_finca', $id_finca],
                                        ['nombre','=',$arrayProductGen[$p]],
                                        ])
                                ->get();

                        foreach ($products as $product) {
                            $salida = $product->salida;
                            $stock  = $product->stock;
                        }        

                        $updateGeneralProduct = DB::table('sg_products')
                                ->where([
                                        ['id_finca', $id_finca],
                                        ['nombre','=',$arrayProductGen[$p]]
                                        ])
                                ->update([
                                           'salida'=> $salida - floatval($arrayCantGeneral[$p]),
                                           'stock' => $stock  + floatval($arrayCantGeneral[$p])
                                         ]);
                    }

                }
            
                if(!is_null($productEsp))
                {
                    $arrayProductEsp    = explode(',', $productEsp);
                    $countProductEsp    = count($arrayProductEsp);
                    $arrayCantEsp       = explode('-', $cantEsp);

                    for ($e=0; $e <$countProductEsp; $e++) { 
                        
                        # Ubicamos la Informacion del Producto

                        $products = DB::table('sg_products')
                                ->where([
                                        ['id_finca', $id_finca],
                                        ['nombre','=',$arrayProductEsp[$e]],
                                        ])
                                ->get();

                        foreach ($products as $producto) {
                            $salida = $producto->salida;
                            $stock  = $producto->stock;
                        }        

                        $updateEspProduct = DB::table('sg_products')
                                ->where([
                                        ['id_finca', $id_finca],
                                        ['nombre','=',$arrayProductEsp[$e]]
                                        ])
                                ->update([
                                           'salida'=> $salida - floatval($arrayCantEsp[$e]),
                                           'stock' => $stock  + floatval($arrayCantEsp[$e])
                                         ]);
                    }
                }

                return back()->with('mensaje', 'ok');  
            
            }catch (\Illuminate\Database\QueryException $e){
              
              return back()->with('mensaje', 'error');
            }    
    }

    
    




} 
