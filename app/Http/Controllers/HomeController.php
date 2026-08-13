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
use Illuminate\Support\Facades\Storage;

use App\Models\User;
use App\Models\Role;
use App\Models\sgfinca;
use App\Models\sgespecie as Especie;
use App\Models\Permission;

use App\Models\sgtrimestregestacion as Trimestres;
use App\Models\sgtipologia as Tipologia;

use App\Models\blocknotasdetail as BlockItem;
use App\Notifications\BlockItemNotification;
use App\Events\BlockItemEvent;

use App\Notifications\BecerroDestetar;
use App\Events\BecerroDestetarEvent;

use App\Notifications\AvisoPrenezNotification;
use App\Events\AvisoPrenezEvent;


use App\Models\sgCategorias as Categoria;
use App\Models\sgPasto as Pasto;

use App\Models\sgPotrero as Potrero;
use App\Models\sgProposito as Proposito;



class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        # Comprobamos si el Perfil tiene este permiso
        //Gate::authorize('haveaccess','home');
        
        #Si lo tiene obtenemos el Id del Usuario Logueado
        $usuarioId = auth()->user()->id; 
        # Buscamos el Usuario. 
        $usuario = User::findOrFail($usuarioId);

        //$finca = \App\Models\sgfinca::all();

        #Comprobamos si el perfil tiene o no Accesos completos
        foreach ($usuario->roles as $role) {
            #Si tiene accessos completos
            if ($role['full-access']=='yes') {
                //return "tiene todos los accesos";
                #mostramos todas las fincas
                $finca = \App\Models\sgfinca::with('proposito')->with('sgespecies')->paginate(5);
            }else{ 
                
               //return "No tiene todos los accesos";
                #Buscamos las fincas asociadas a ese perfil
                #comprobamos si tenemos una relación usuario-finca
                    $cont = count($usuario->sgfincas);
                    if ($cont>0) {
                        foreach ($usuario->sgfincas as $key) { 
                        $sgfinca_id [] = $key->id_finca; 
                        }
                    $finca = \App\Models\sgfinca::with('proposito')->with('sgespecies')
                        ->whereIn('id_finca',$sgfinca_id)
                        ->paginate(5);    
                    }else{
                        //return view('error_401');          
                        return view('layouts.home_error');
                    }
                }
            }
        return view('layouts.home', get_defined_vars());
    }

    //Retorna a la vista administrativa para cada finca
    public function admin($id_finca)
    {
        #------------------------------    
        #Como pasamos el id en el controlador, almacenamos en una variable,
        #los datos del modelo. 
        
        #$idcifrada = Crypt::encryptString($id_finca);

    
        $finca = sgfinca::findOrFail($id_finca);

        $this->authorize('fincas', $finca);

        #el id es el parametro que pasaremos a la vista
        $fincaActiva = sgfinca::getsgfinca($finca);


        //Gate::authorize('haveaccess','fincas');
        # Variables y constantes necesarias para el filtrado
        # parametros de G/R

        $pGDiasDestete = \App\Models\sgparametros_ganaderia::where('id_finca', $id_finca)->get(); 
    
        if ($pGDiasDestete->count()>0) {
            #aqui recorremos y obtenemos el parametro Dias de destete.
            foreach ($pGDiasDestete as $key ) {
                $diasDestete = $key->diasaldestete;
            }
        } else {
            $diasDestete = 10; # Esto es para que de 0 
        }
            
        # Calculamos un rango de -10 dias al dia para destete
        $menos_diasDestete = $diasDestete - 10; 
        
        //$status = 1 activo; 0 = Inactivo;
        $seriesactivas = DB::table('sganims')
                ->where('status', '=', 1)
                ->where('id_finca', '=', $finca->id_finca)
                ->orderBy('id','ASC')
                #->where('monta_activa','=',0) #Muestra Todas la series que no estan en una monta
                ->get();           

        $seriesinactivas = DB::table('sganims')
                ->where('status', '=', 0)
                ->where('id_finca', '=', $finca->id_finca)
                ->orderBy('id','ASC')
                ->get();        
        //return $finca;
       
        $cantregisactiv = $seriesactivas->count();
        
        $cantregisinactiv = $seriesinactivas->count();
        

        $sexoSeriesAct   = $seriesactivas->countBy('sexo');
        $sexoSeriesInact = $seriesinactivas->countBy('sexo');


        $dias_nac = 'DATEDIFF(CURDATE(),fnac)';

        # Series que poseen 200 días o más de nacido a la fecha actual
        $query = DB::table('sganims')
                ->select(DB::raw($dias_nac." ".'as edaddias'), 'serie','codmadre','codpadre','tipo',
                    'fnac','edad','pesoactual','nombrelote','destatado','sexo')
                ->where([
                        ['destatado','=', 0],
                        ['status','=',1],
                        ['id_finca', '=', $finca->id_finca],
                        ])
                ->orderBy('serie','ASC');
                
                $query->whereRaw($dias_nac." ".'>='.$menos_diasDestete);

        $seriesnodestetado= $query->get();

        
        $sexoSeriesNoDestetado = $seriesnodestetado->countBy('sexo');

     
        $serieshembrasrepro = DB::table('sganims')
                ->where('destatado','=',1)
                ->where('sexo','=',0) //Sexo = hembra
                ->where('id_finca', '=', $finca->id_finca)
                ->orderBy('id','ASC')
                ->distinct()->get();

        #Aquí se obtienen la información Comportamiento Anual Nacimiento.

        $RegisterYearAll = DB::table('sganims')
                ->select(DB::raw('YEAR(fecr) as year'))
                ->where('id_finca', $finca->id_finca)
                ->orderBy('year','DESC')
                ->get()->groupBy('year');
          
        $prenezAnuales = DB::table('sgprenhez_historicos')
                ->select(DB::raw('YEAR(fregp) as anhoprenez'), DB::raw('COUNT(*) as cantPrenez'))
                ->where('id_finca', $finca->id_finca)
                ->groupBy('anhoprenez')
                ->orderBy('anhoprenez','DESC')
                ->get();
        #return $prenezAnuales;
        

        $partosAnuales = DB::table('sgpartos')
                ->select(DB::raw('YEAR(fecpar) as anhoparto'), DB::raw('COUNT(*) as cantPartos'))
                ->where('sgpartos.id_finca', $finca->id_finca)
                ->groupBy('anhoparto')
                ->orderBy('anhoparto','DESC')
                ->get(); 

        $partosNcAnuales = DB::table('sgpartosncs')
                ->select(DB::raw('YEAR(fecregistro) as anhopartonc'), DB::raw('COUNT(*) as cantPartosnc'))
                ->where('sgpartosncs.id_finca', $finca->id_finca)
                ->groupBy('anhopartonc')
                ->orderBy('anhopartonc','DESC')
                ->get();  
                   
        $abortosAnuales = DB::table('sgabors')
                ->select(DB::raw('YEAR(fecr) as anhoaborto'), DB::raw('COUNT(*) as cantAbortos'))
                ->where('sgabors.id_finca', $finca->id_finca)
                ->groupBy('anhoaborto')
                ->orderBy('anhoaborto','DESC')
                ->get();
        #Recorremos la coleción para ubicar por separado los años y las cantidades de partos

        if ($partosAnuales->count()>0) {
            foreach ($partosAnuales as $key) {
                $anhos [] = $key->anhoparto;
                $cantReg [] =$key->cantPartos;               
            }
        } else {
            $anhos = null;
            $cantReg =null;
        }

        if ($prenezAnuales->count()>0) {
            foreach ($prenezAnuales as $key) {
                # $anhos [] = $key->anhoparto;
                $cantRegPre [] =$key->cantPrenez;               
            }
        } else {
            # $anhos = null;
            $cantRegPre =null;
        }

        $promNac = round($partosAnuales->avg('cantPartos'),2); 
    
        #0.- Verificamos si existe la temporada
        $temp_reprod = DB::table('sgtempreprods')
            ->where([
                    ['id_finca','=',$id_finca],
                    ])
            ->orderBy('id','DESC')
            ->get();
        
        $contTemp = $temp_reprod->count();

        #1.- Validamos que exista la temporada    
        if ($contTemp>0) {
            # Si existe
            $tempReprodRcciente = DB::table('sgtempreprods')
                ->select(DB::raw('MAX(fecini) as ulttemporada'))
                ->where('id_finca','=',$id_finca)
                ->get();

            foreach ($tempReprodRcciente as $key ) {
                $fechultimatemp = $key->ulttemporada;
            }
            /*
             * Extraemos el Nombre 
            */    
            $detalleTemporada = DB::table('sgtempreprods')
                    ->where('fecini','=',$fechultimatemp)
                    ->where('id_finca','=',$id_finca)
                    ->get();
           
            foreach ($detalleTemporada as $key ) {
                $nombretemporada = $key->nombre; 
                $idTempRepro = $key->id; 
            } 

            # Aqui se cuenta la cantidad de series hembras que esta en la temporada.
            $tempCicloLoteMonta = DB::table('sgciclos')
                ->join('sglotemontas','sglotemontas.id_ciclo','=','sgciclos.id_ciclo')
                ->join('sgmontas','sgmontas.id_lotemonta','=','sglotemontas.id_lotemonta')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sgmontas.idtipoentrante') 
                ->where('sgciclos.id_finca','=',$id_finca)
                ->where('sgciclos.id_temp_reprod','=',$idTempRepro)
                ->where('sgtipologias.sexo','=',0) # Que cuente puras hembras
                ->get(); 

            $cantseries = $tempCicloLoteMonta->count(); #Cant Hembras 
            
            $nombretemporada = $nombretemporada ;
            
            # Con esta consulta obtenemos los meses a partir de la fechasregistradas
            $meses = DB::table('sghistoricotemprepros')
                ->select(DB::raw('MonthName(sghistoricotemprepros.fecharegistro) as mestempo'))
                ->join('sgciclos','sgciclos.id_ciclo','=','sghistoricotemprepros.id_ciclo')
                ->where('sghistoricotemprepros.id_finca', '=', $finca->id_finca)
                ->where('sgciclos.id_temp_reprod', '=', $idTempRepro)
                //->distinct()->get();
                ->distinct()->pluck('mestempo');
            
            #Con esta consulta obtenermos el numero de Servicio por mes.
            $mServices = DB::table('sghistoricotemprepros')
                ->select(DB::raw('Month(sghistoricotemprepros.fecharegistro) as mestmp'))
                ->join('sgciclos','sgciclos.id_ciclo','=','sghistoricotemprepros.id_ciclo')
                ->where('sghistoricotemprepros.id_finca', '=', $finca->id_finca)
                ->where('sgciclos.id_temp_reprod', '=', $idTempRepro)
                ->distinct()->get();
            
            foreach ($mServices as $key) {
                $nroMes = $key->mestmp;
                #Aqui lo calculamos el número de servicios por mes
                $nservicio[]  = DB::table('sghistoricotemprepros')
                    ->select(DB::raw('sum(sghistoricotemprepros.nroservicio) as nroservicio'))
                    ->join('sgciclos','sgciclos.id_ciclo','=','sghistoricotemprepros.id_ciclo')
                    ->where('sghistoricotemprepros.id_finca', '=', $finca->id_finca)
                    ->where('sgciclos.id_temp_reprod', '=', $idTempRepro)
                    ->whereMonth('sghistoricotemprepros.fecharegistro',$nroMes)
                    ->pluck('nroservicio');
                #Aqui lo calculamos el número de preñez por mes    
                $nprenez[]  = DB::table('sghistoricotemprepros')
                    ->select(DB::raw('sum(sghistoricotemprepros.nropre) as nroprenez'))
                    ->join('sgciclos','sgciclos.id_ciclo','=','sghistoricotemprepros.id_ciclo')
                    ->where('sghistoricotemprepros.id_finca', '=', $finca->id_finca)
                    ->where('sgciclos.id_temp_reprod', '=', $idTempRepro)
                    ->whereMonth('sghistoricotemprepros.fecharegistro',$nroMes)
                    ->pluck('nroprenez');    
                #Aqui calculamos el número de partos    
                $nparto[]  = DB::table('sghistoricotemprepros')
                    ->select(DB::raw('sum(sghistoricotemprepros.nropart) as nroparto'))
                    ->join('sgciclos','sgciclos.id_ciclo','=','sghistoricotemprepros.id_ciclo')
                    ->where('sghistoricotemprepros.id_finca', '=', $finca->id_finca)
                    ->where('sgciclos.id_temp_reprod', '=', $idTempRepro)
                    ->whereMonth('sghistoricotemprepros.fecharegistro',$nroMes)
                    ->pluck('nroparto'); 

                #Aqui calculamos el nro aborto     
                $naborto[]  = DB::table('sghistoricotemprepros')
                    ->select(DB::raw('sum(sghistoricotemprepros.nroabort) as nroaborto'))
                    ->join('sgciclos','sgciclos.id_ciclo','=','sghistoricotemprepros.id_ciclo')
                    ->where('sghistoricotemprepros.id_finca', '=', $finca->id_finca)
                    ->where('sgciclos.id_temp_reprod', '=', $idTempRepro)
                    ->whereMonth('sghistoricotemprepros.fecharegistro',$nroMes)
                    ->pluck('nroaborto');
                #Aqui calculamos el nro partos no culminados     
                $npartnc[]  = DB::table('sghistoricotemprepros')
                    ->select(DB::raw('sum(sghistoricotemprepros.nropartnc) as nropartnc'))
                    ->join('sgciclos','sgciclos.id_ciclo','=','sghistoricotemprepros.id_ciclo')
                    ->where('sghistoricotemprepros.id_finca', '=', $finca->id_finca)
                    ->where('sgciclos.id_temp_reprod', '=', $idTempRepro)
                    ->whereMonth('sghistoricotemprepros.fecharegistro',$nroMes)
                    ->pluck('nropartnc');             
            }

            #Aqui sacamos el Total de servicios registrados
            $totalServicio = DB::table('sghistoricotemprepros')
                    ->select(DB::raw('sum(sghistoricotemprepros.nroservicio) as totalservicio'))
                    ->join('sgciclos','sgciclos.id_ciclo','=','sghistoricotemprepros.id_ciclo')
                    ->where('sghistoricotemprepros.id_finca', '=', $finca->id_finca)
                    ->where('sgciclos.id_temp_reprod', '=', $idTempRepro)
                    ->get('totalservicio');
            #Obtenemos el Numero consultado
            foreach ($totalServicio as $key) {
                $ts = $key->totalservicio;           
                }
            #Consultamos el total de preñeces registradas.    
            $totalPrenez = DB::table('sghistoricotemprepros')
                    ->select(DB::raw('sum(sghistoricotemprepros.nropre) as totalprenez'))
                    ->join('sgciclos','sgciclos.id_ciclo','=','sghistoricotemprepros.id_ciclo')
                    ->where('sghistoricotemprepros.id_finca', '=', $finca->id_finca)
                    ->where('sgciclos.id_temp_reprod', '=', $idTempRepro)
                    ->get('totalprenez');
            #Obtenemos el total de preñeces registradas.         
            foreach ($totalPrenez as $key) {
                $tp = $key->totalprenez;           
                }
            #consultamos el total de partos registrados    
            $totalParto = DB::table('sghistoricotemprepros')
                    ->select(DB::raw('sum(sghistoricotemprepros.nropart) as totalpartos'))
                    ->join('sgciclos','sgciclos.id_ciclo','=','sghistoricotemprepros.id_ciclo')
                    ->where('sghistoricotemprepros.id_finca', '=', $finca->id_finca)
                    ->where('sgciclos.id_temp_reprod', '=', $idTempRepro)
                    ->get('totalpartos');
            #Obtenemos el total de partos registrados         
            foreach ($totalParto as $key) {
                $tpa = $key->totalpartos;           
                } 
            #consultamos el total de abortos Registrados    
            $totalAbortos = DB::table('sghistoricotemprepros')
                    ->select(DB::raw('sum(sghistoricotemprepros.nroabort) as totalabortos'))
                    ->join('sgciclos','sgciclos.id_ciclo','=','sghistoricotemprepros.id_ciclo')
                    ->where('sghistoricotemprepros.id_finca', '=', $finca->id_finca)
                    ->where('sgciclos.id_temp_reprod', '=', $idTempRepro)
                    ->get('totalabortos');
            #Obtenemos el total de partos registrados         
            foreach ($totalAbortos as $key) {
                $tab = $key->totalabortos;           
            }

            #consultamos el total de partos no culminados que se hayan  Registrados    
            $totalPartosNc = DB::table('sghistoricotemprepros')
                    ->select(DB::raw('sum(sghistoricotemprepros.nropartnc) as totalpartosnc'))
                    ->join('sgciclos','sgciclos.id_ciclo','=','sghistoricotemprepros.id_ciclo')
                    ->where('sghistoricotemprepros.id_finca', '=', $finca->id_finca)
                    ->where('sgciclos.id_temp_reprod', '=', $idTempRepro)
                    ->get('totalpartosnc');
            #Obtenemos el total de partos no culminados registrados         
            foreach ($totalPartosNc as $key) {
                $tpnc = $key->totalpartosnc;           
            }              

            /*
            * Esto va a permitir iniciar las variables a null en caso de que exista 
            * La temporada pero este vacía
            */
            #Aqui guardamos los valores Nro de Servicios en un array.    
                if (!empty($nservicio)) {
                    $ns = Arr::collapse($nservicio);
                    } else {
                    $ns = null; 
                }
                if (!empty($nprenez)) {
                    $np = Arr::collapse($nprenez);
                    } else {
                    $np = null;
                }
                if (!empty($nparto)) {
                    $npa = Arr::collapse($nparto);
                    } else {
                    $npa = null;
                }
                if (!empty($naborto)) {
                    $na = Arr::collapse($naborto);
                    } else {
                    $na = null;
                }
                if (!empty($npartnc)) {
                    $npanc = Arr::collapse($npartnc);
                    } else {
                    $npanc = null;
                }
                /*
                * Colocamos los porcentajes
                */
                if ($cantseries>0) {
                    #Aseguramos que el numero de serie exista para evitar division por cero
                    $tp_p = round(($tp*100)/$cantseries,2); //Porcentaje de preñez
                    $tpa_p = round(($tpa*100)/$cantseries,2); //Porcentaje de Parto
                    $tser_p = round(($ts*100)/$cantseries,2); //Porcentaje de Servicio
                    $tabo_p = round(($tab*100)/$cantseries,2); //Porcentaje de aborto
                    $tpnc_p = round(($tpnc*100)/$cantseries,2); //Porcentaje de Parto NC

                } else {
                    #Aqui evitamos la division por cero, en caso de que cantseries = 0
                    $tp_p = 0;
                    $tpa_p = 0;
                    $tser_p = 0;
                    $tabo_p = 0; 
                    $tpnc_p = 0; 
                }
                
                #Ahora procedemos a calcular la efectividad del Operador

                #1.- Es ver las palpaciones por Usuario.
                #Obtenemos el ultimo año para medir la palpación
                $ultimaFechaPalpacion = DB::table('sgpalps')
                    ->select(DB::raw('MAX(fechr) as fecha'))
                    ->where([
                            ['id_finca',$id_finca],
                            ])
                    ->get();
                #Si hay un registro obtenemos la fecha sino sera null.  
                if ($ultimaFechaPalpacion->count()>0) {
                    # code...
                    foreach ($ultimaFechaPalpacion as $key) {
                        $ultFech = $key->fecha; 
                    } 
                } else {
                    $ultFech = null; 
                }

                # La ultima fecha la convertimos en años 
                $last_year = Carbon::parse($ultFech)->format('Y'); 

            
                # Aquí obtenemos la cantidad de palpaciones ultimo año
                $nro_pal = DB::table('sgpalps')
                    ->select(DB::raw('COUNT(*) as palpaciones_year'))
                    ->whereYear('fechr', $last_year)
                    ->get();
                    
                foreach ($nro_pal as $cant ) {
                    $global_pal = (int)$cant->palpaciones_year;
                }    
                
                #Obtenemos los palpadores en el año y su palpaciones
                $user_palpa = DB::table('sgpalps')
                   # ->select('sgpalps.resp','sgpalps.id_diagnostico', 'sgdiagnosticpalpaciones.nombre','sgpalps.id_serie','sgpalps.serie')   
                    ->join('sgdiagnosticpalpaciones','sgdiagnosticpalpaciones.id_diagnostico','=','sgpalps.id_diagnostico')
                    ->where([
                            ['id_finca',$id_finca],
                            ])
                    ->whereYear('fechr','=',$last_year)        
                    ->get()->groupBy('resp'); 
                # Si user_palpa no está vacio
                if ($user_palpa->count()>0) {
                    # obtenemos las palpaciones y sus palpadores
                    foreach ($user_palpa as $key => $value) {
                        # 1.- Sacamos la cantidad de animales palpados de cada uno
                        $condition_count [$key] = $value->countBy('nombre');
                        $cant_user[$key] = $value->count();  
                        $serie_s [$key] = $value->groupBy('nombre');

                        # 2.- Obtenemos los palpadores para ubicar lsa series en condicion pÑ
                        $palpadores [] = $key;         
                    }
                    
                } else {
                    #Sino existe todos pasan a null.
                    $condition_count []   = null;
                    $cant_user []        = null;  
                    $serie_s []          = null;

                    # 2.- no hay palpadores
                    $palpadores [] = null; 
                }
            
                #Buscamos las series en preñez segun los palpadores. 
                $series_pre_palpa = DB::table('sgpalps')    
                    ->join('sgdiagnosticpalpaciones','sgdiagnosticpalpaciones.id_diagnostico','=','sgpalps.id_diagnostico')
                    ->where([
                            ['sgpalps.id_finca',$id_finca],
                            ['sgpalps.id_diagnostico','=',1], # debe mostrara todas las series con condicion pñ
                            ])
                    ->whereIn('resp', $palpadores)        
                    ->whereYear('fechr','>=',$last_year)        
                    ->get()->groupBy('resp'); 
                
                #Comprobamos que existan algun registro
                if ($series_pre_palpa->count()>0) {
                    #Verificamos si cada serie tiene un parto, esto tambien va en la vista 
                    foreach ($series_pre_palpa as $key_t => $value_t) {
                        $contador_pre [$key_t] = $value_t->count();
                        
                        foreach ($value_t as $item_t) {

                            $series_id []  = $item_t->id_serie;
                            $series_ [$key_t]  = $item_t->serie; 
                        }
                    }
                } else {
                    #Si no existen registro el vector pasa a null
                    $series_id []  = null;
                    $contador_pre [] = null;
                }
                 
                #Ubicamos los partos.
                $partos = DB::table('sgpalps')
                    #->select(DB::raw ('count(*) as cant_partos'))
                    ->join('sgpartos','sgpartos.id_serie','=','sgpalps.id_serie') 
                    ->where([
                            ['sgpalps.id_finca',$id_finca],
                            ])
                    ->whereIn('sgpartos.id_serie',$series_id)         
                    ->whereYear('fecpar','>=',$last_year)
                    ->whereIn('sgpalps.resp',$palpadores)
                    ->get()->groupBy('resp');        


                if ($partos->count()>0) {
                    # code...
                    foreach ($partos as $pk => $pv) {
                        $contador_part [$pk] = $pv->count(); 
                    }    
                } else {
                    $contador_part [] = null; 
                }
                 
                
                #Aqui colocamos los datos de Produccion Fuera de temporada
                #Partimos que existe una temporada
                $tempReprodRcciente = DB::table('sgtempreprods')
                    ->select(DB::raw('MAX(fecini) as fecinireciente'),
                            DB::raw('MAX(fecfin) as fecfinreciente'))
                    ->where('id_finca','=',$id_finca)
                    ->get();
        
                foreach ($tempReprodRcciente as $key) {
                    $fechaInicial = $key->fecinireciente;
                    $fechaFinal = $key->fecfinreciente;   
                }

                #Buscamos las preñeces dentro de esas fechas y donde estemporada = 0.

                $prenezNoTemp = DB::table('sgprenhezs')
                    ->where('id_finca','=', $id_finca)
                    ->where('estemporada','=', 0) # Indica que son preñeces fuera de temp
                    ->whereBetween('fregp',[$fechaInicial, $fechaFinal])
                    ->get();

                $countPrenezNoTemp = $prenezNoTemp->count();    
                    
                $partoNoTemp = DB::table('sgpartos')
                    ->where('id_finca','=', $id_finca)
                    ->where('estemporada','=', 0) # Indica que son preñeces fuera de temp
                    ->whereBetween('fecpar',[$fechaInicial, $fechaFinal])
                    ->get();
                
                $countPartoNoTemp = $partoNoTemp->count();    

                $abortoNoTemp = DB::table('sgabors')
                    ->where('id_finca','=', $id_finca)
                    ->where('estemporada','=', 0) # Indica que son preñeces fuera de temp
                    ->whereBetween('fecr',[$fechaInicial, $fechaFinal])
                    ->get();

                $countAbortoNoTemp = $abortoNoTemp->count();    

                $partoncNoTemp = DB::table('sgpartosncs')
                    ->where('id_finca','=', $id_finca)
                    ->where('estemporada','=', 0) # Indica que son preñeces fuera de temp
                    ->whereBetween('fecregistro',[$fechaInicial, $fechaFinal])
                    ->get();            

                $countPartoncNoTemp = $partoncNoTemp->count(); 

                $totalAnimalesReg = ($countPrenezNoTemp + $countPartoNoTemp + $countAbortoNoTemp + $countPartoncNoTemp);

                #Sacamos los porcentajes
                if ($totalAnimalesReg>0) {

                    $prenezPercent  = round((100*$countPrenezNoTemp)/$totalAnimalesReg,2);
                    $partoPercent   = round((100*$countPartoNoTemp)/$totalAnimalesReg,2);
                    $abortoPercent  = round((100*$countAbortoNoTemp)/$totalAnimalesReg,2);
                    $partoncPercent = round((100*$countPartoncNoTemp)/$totalAnimalesReg,2);

                } else {
                    $prenezPercent      = 0;
                    $partoPercent       = 0;
                    $abortoPercent      = 0;
                    $partoncPercent     = 0;
                    $totalAnimalesReg   = 0;
                    $totalAnimal = 0;
                }

                $totalAnimal = $cantseries + $totalAnimalesReg; 

                if ($totalAnimal>0) {
                    $totalPartosFinca = $tpa + $countPartoNoTemp;    
                    $efectFinca =round (($totalPartosFinca * 100)/$totalAnimal, 2);
                } else {
                    $totalPartosFinca = 0; 
                    $efectFinca = 0;
                }  
                
            } else {
                #En el caso de que no exista una temporada de monta, se inician los valores en 0 y null
                $cantseries = 0;
                $nombretemporada="";
                $meses=null;
                $nroservicio=0; 
                $nropre = 0; 
                $ns=null;
                $np=null;
                $npa=null; 
                $na = null;
                $npanc =null;
                $ts= 0; 
                $tp = 0; 
                $tpa=0;
                $tab =0;
                $tpnc = 0;   
                $tp_p = 0;
                $tpa_p= 0; 
                $tser_p = 0; 
                $tabo_p = 0;
                $tpnc_p = 0;  
                $efectividadUser = []; #Array Vacio o Nulo

                    $countPrenezNoTemp  = 0;
                    $countPartoNoTemp   = 0;
                    $countAbortoNoTemp  = 0;
                    $countPartoncNoTemp = 0;
                    $totalAnimalesReg   = 0; 
                    $prenezPercent  = 0;
                    $partoPercent   = 0;
                    $abortoPercent  = 0;
                    $partoncPercent = 0;
                    $efectFinca = 0;
                    $totalPartosFinca = 0;
            }

            $cantnodestetado = $seriesnodestetado->count(); //machos y hembras. 
            $canthemrepro = $serieshembrasrepro->count(); //machos y hembras.     
            
            # Colocaremos los datos de produccion Lactea en caso de que exista

            $lecheRebanho = DB::table('sglecrs')
                ->select('sglecrs.id','sglecrs.fecha','sglecrs.cant','sglecrs.ltam','sglecrs.ltpm','sglecrs.ltcria','sglecrs.ltcria_pm','ltcria_am','sgtanques.nombre','sglecrs.id_tanque','sglecrs.id_finca','sglecrs.cant_entrada','sglecrs.status','sglecrs.status_am','sglecrs.status_pm','sglecrs.vaquera','sgtanques.capacidad','sgtanques.queda')
                    ->join('sgtanques','sgtanques.id','=','sglecrs.id_tanque')
                    ->where([
                            ['sglecrs.id_finca',$id_finca],
                            ])
                    ->orderBy('sglecrs.fecha','DESC')
                    ->get();

                    
            # Con esto obtenemos de la consulta anterior los a;os de ordenho que se han realizado    
            $yearOrdenho = $lecheRebanho->groupBy(function ($item) {
                return Carbon::parse($item->fecha)->format('Y'); // Asume que tienes un campo 'created_at' de tipo fecha
            })->sortKeys();  


            # Parametros de Producción para cada Finca
            $pP = DB::table('sgparametros_reproduccion_leches')
                ->where([
                        ['id_finca',$id_finca]
                        ]) 
                ->get();

            $tsecado = 0;    
            # Validamos que exitan parametros en la finca    
            if ($pP->count()>0) {
                # Si existen obtenemos el tiempo de secado en días.
                foreach ($pP as $value) {
                    $tsecado = $value->diassecado;
                }
            } 
              
            $dias_pren = 'DATEDIFF(CURDATE(),sgprenhezs.fepre)';

            # Series que poseen 200 días o más de nacido a la fecha actual
            $query_s = DB::table('sganims')
                ->select(DB::raw($dias_pren." ".'as diasprenada'), 'sganims.serie', 'sganims.tipo', 'sganims.lprod','sgprenhezs.fepre','sgprenhezs.fecap','sgprenhezs.fecas')
                ->join('sgprenhezs','sganims.id','=','sgprenhezs.id_serie')
                ->where([
                        ['sganims.id_finca',$id_finca],
                        ['sganims.status',1],
                        ['sganims.lprod','<>',null],
                        ['sgprenhezs.pre_culminada','=',null],
                        ])
                ->orderBy('serie','ASC');
                
                $query_s->whereRaw($dias_pren." ".'>='.$tsecado);

        $proximasSecar= $query_s->get();

        # Calculamos los vientres poximo a secar por Lote
        $countLteProd = $proximasSecar->countBy('lprod');

        # Iniciamos el Array que almacenar
        $iniArray = [];

        foreach ($countLteProd as $key => $value) {
            $iniciales = explode(" ", $key);
            $corto = "";
            foreach ($iniciales as $primera) {
              $corto .= substr($primera, 0, 1);
            }
            $iniArray [] = [$corto => $value];
        }

        $query = DB::table('detalle_trabajo_campos')
                ->select('detalle_trabajo_campos.id','detalle_trabajo_campos.id_serie','detalle_trabajo_campos.serie','freg_tc','detalle_trabajo_campos.caso','detalle_trabajo_campos.observacion','detalle_trabajo_campos.diagnostico','detalle_trabajo_campos.evaluacion')
                ->join('sganims','detalle_trabajo_campos.id_serie','=','sganims.id')
                ->where([
                        ['detalle_trabajo_campos.id_finca',$id_finca],
                        ['detalle_trabajo_campos.status',0], # NO estan resuelto
                        ['sganims.status',1], # Series Activas
                        ])
                ->orderBy('id','DESC');

        $casosPendientes = $query->get();  

        $countCasosPendientes   = $casosPendientes->count();    

       return view('sisga-admin', get_defined_vars());     
    }

    # Filtrar dinamicamente la Data de Gestion Reproductiva de la Finca
    public function getDataYear(Request $request, $id_finca, $year)
    {
        
   
        $prenezAnuales = DB::table('sgprenhez_historicos')
                #->select(DB::raw('YEAR(fregp) as anhoprenez'), DB::raw('COUNT(*) as cantPrenez'))
                ->where([
                        ['id_finca', $id_finca],
                        ])
                ->whereYear('fepre','=',$year)
                ->orderBy('fepre','DESC')
                ->count();
        
        $partosAnuales = DB::table('sgpartos')
                #->select(DB::raw('YEAR(fecpar) as anhoparto'), DB::raw('COUNT(*) as cantPartos'))
                 ->where([
                        ['id_finca', $id_finca],
                        ])
                ->whereYear('fecpar','=',$year)
                ->orderBy('fecpar','DESC')
                ->count(); 

        $gestacionNcAnuales = DB::table('sgpartosncs')
               # ->select(DB::raw('YEAR(fecregistro) as anhopartonc'), DB::raw('COUNT(*) as cantPartosnc'))
                ->where([
                        ['id_finca', $id_finca],
                        ])
                ->whereYear('fecregistro','=',$year)
                ->orderBy('fecregistro','DESC')
                ->count();   
                   
        $abortosAnuales = DB::table('sgabors')
                #->select(DB::raw('YEAR(fecr) as anhoaborto'), DB::raw('COUNT(*) as cantAbortos'))
                ->where([
                        ['id_finca', $id_finca],
                        ])
                ->whereYear('fecr','=',$year)
                ->orderBy('fecr','DESC')
                ->count();  

        $data = [$prenezAnuales, $partosAnuales,$gestacionNcAnuales,$abortosAnuales];    
  
        /*        
        $data = $registrosPorMes->map(function ($item) use ($nombresMeses) {
            $item->nombre_mes = $nombresMeses[$item->mes_numero] ?? 'Desconocido';
            return $item;
        });
        */       
        // Asegúrate de retornar los datos que necesitan O puedes agregar más campos según tus necesidades
        return response()->json($data);
    }


# Filtrar dinamicamente la Data de Gestion Reproductiva de la Finca
    public function indicadoresgetDataYear(Request $request, $id_finca, $year)
    {
        
        $finca = sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre; 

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

        $tipologia = DB::table('sgtipologias')
            ->where([
                    ['id_especie',$especie_finca],
                    ])
            ->get();

        $pPromHDest = round($tipologia->where('sexo',0)->where('destetado',1)->avg('peso'),2); 

        # Obtenemos todos los vientres optimos de la finca en estatus activa   
        $queryVientresFinca = DB::table('sganims')
            ->where([
                    ['id_finca',$id_finca],
                    ['sexo',0],
                    ['destatado',1],
                    ['status',1],
                    ['pesoactual','>',$pPromHDest]
                    ])
            ->orderBy('serie','ASC');

        $vientres = $queryVientresFinca->get();


        $prenezAnuales = DB::table('sgprenhez_historicos')
                #->select(DB::raw('YEAR(fregp) as anhoprenez'), DB::raw('COUNT(*) as cantPrenez'))
                ->where([
                        ['id_finca', $id_finca],
                        ])
                ->whereYear('fepre','=',$year)
                ->orderBy('fepre','DESC')
                ->count();
        
        $partosAnuales = DB::table('sgpartos')
                #->select(DB::raw('YEAR(fecpar) as anhoparto'), DB::raw('COUNT(*) as cantPartos'))
                 ->where([
                        ['id_finca', $id_finca],
                        ])
                ->whereYear('fecpar','=',$year)
                ->orderBy('fecpar','DESC')
                ->count(); 

        $gestacionNcAnuales = DB::table('sgpartosncs')
               # ->select(DB::raw('YEAR(fecregistro) as anhopartonc'), DB::raw('COUNT(*) as cantPartosnc'))
                ->where([
                        ['id_finca', $id_finca],
                        ])
                ->whereYear('fecregistro','=',$year)
                ->orderBy('fecregistro','DESC')
                ->count();   
                   
        $abortosAnuales = DB::table('sgabors')
                #->select(DB::raw('YEAR(fecr) as anhoaborto'), DB::raw('COUNT(*) as cantAbortos'))
                ->where([
                        ['id_finca', $id_finca],
                        ])
                ->whereYear('fecr','=',$year)
                ->orderBy('fecr','DESC')
                ->count();  

        $vientresAptosFinca = $vientres->count();

        # Información de servicio
        $queryInfoSer = DB::table('sgservs')
            ->where([
                    ['id_finca',$id_finca]
                    ])
            ->orderBy('serie','ASC');

            # Anho Calendario
            ($request->startDate==null) ? "":$queryInfoSer->whereYear('fecha','=',$year);  

        $servicios = $queryInfoSer->get();

        # Detalle de series en Servidas
        $seriesServidas = $servicios->unique()->pluck('id_serie');


        # Pre;ez de vientres servidas
        $queryServ =  DB::table('sgprenhez_historicos')
                ->where([
                        ['id_finca',$id_finca],
                        ])
                ->whereIn('id_serie',$seriesServidas)        
                ->orderBy('serie','ASC');

                # Anho Calendario
                ($request->startDate==null) ? "":$queryServ->whereYear('fepre','=',$year);  
     
        $prenezServ = $queryServ->get()->unique('id_serie');   

        # En el manejo de Vientre obtenemos los casos de Abortos y Nacimientos Muertos y Partos Muertos (Que tienen serial)
        $queryMvs1 = DB::table('sgmv1s')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->whereIn('caso',["NAC. M","PART M"])
            ->orderBy('id_serie','DESC');

          
            # Anho Calendario
            ($request->startDate==null) ? "":$queryMvs1->whereYear('fecha','=',$year);  
            
        $manejoVientre = $queryMvs1->get();   

        

        $tasaPrenezFinca = null;
        if($vientresAptosFinca>0){
            $tasaPrenezFinca = round(($prenezAnuales/$vientresAptosFinca)*100,2);
        }

        $tasaPartosFinca = null;
        if($vientresAptosFinca>0){
            $tasaPartosFinca = round(($partosAnuales/$vientresAptosFinca)*100,2);
        }

        $tasaAbortosFinca = null;
        if($vientresAptosFinca>0){
            $tasaAbortosFinca = round(($abortosAnuales/$vientresAptosFinca)*100,2);
        }


        $vientresServidas =  count($seriesServidas);   

        # Cantidad de Vientres pre;ados en el mismo periodo
        $vientresPrenServicio = $prenezServ->count();

        $tasaServicio = null;
        if($vientresServidas>0){
            $tasaServicio = round(($vientresPrenServicio/$vientresServidas)*100,2);
        }

        $partosMuertos = $manejoVientre->count();

        # IX.- Tasa de Perdidas Prenatales
        $tasaPerdidasPrenatal = null;
        if($prenezAnuales>0){
           $tasaPerdidasPrenatal = round( (($abortosAnuales + $partosMuertos + $gestacionNcAnuales )/$prenezAnuales)*100 ,2);    
        }


        $data = [$tasaPrenezFinca, $tasaServicio, $tasaPartosFinca,$tasaPerdidasPrenatal, $tasaAbortosFinca,];    
  
        /*        
        $data = $registrosPorMes->map(function ($item) use ($nombresMeses) {
            $item->nombre_mes = $nombresMeses[$item->mes_numero] ?? 'Desconocido';
            return $item;
        });
        */       
        // Asegúrate de retornar los datos que necesitan O puedes agregar más campos según tus necesidades
        return response()->json($data);
    }


# Filtrar dinamicamnete la Informacion de Temporada.

    public function temporadaMontagetDataId(Request $request, $id_finca, $idtemp)
    {
        # Obtenemos simplemente las cantidades de cada uno.
        $finca = sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre; 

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

        $tipologia = DB::table('sgtipologias')
            ->where([
                    ['id_especie',$especie_finca],
                    ])
            ->get();

        # Obtenemos el id de la temporada
        $tempid = $idtemp;
        $temporada = \App\Models\sgtempreprod::findOrFail($tempid);


        # Información de servicio
        $queryInfoSer = DB::table('sgservs')
            ->where([
                    ['id_finca',$id_finca],
                    ['tempid',$tempid]
                    ])
            ->orderBy('id_serie','ASC');

        $servicios = $queryInfoSer->get();


        $prenezTemp = DB::table('sgprenhez_historicos')
                ->where([
                        ['id_finca', $id_finca],
                        ['tempid',$tempid]
                        ])
                ->orderBy('id_serie','ASC')
                ->get();
        
        $partosTemp = DB::table('sgpartos')
                 ->where([
                        ['id_finca', $id_finca],
                        ['tempid',$tempid]
                        ])
                ->orderBy('id_serie','ASC')
                ->get(); 

        $gestacionNcTemp = DB::table('sgpartosncs')
                ->where([
                        ['id_finca', $id_finca],
                        ['tempid',$tempid]
                        ])                
                ->orderBy('id_serie','ASC')
                ->get();   
                   
        $abortosTemp = DB::table('sgabors')
                ->where([
                        ['id_finca', $id_finca],
                        ['tempid',$tempid]
                        ])
                ->orderBy('id_serie','DESC')
                ->get();  
        
        # Detalle de series en Servidas
        $seriesServidas = $servicios->unique()->pluck('id_serie');


        $nroServ    = count($seriesServidas);
        $nroPrenez  = $prenezTemp->count();
        $nroPartos  = $partosTemp->count();
        $nroGestaNC = $gestacionNcTemp->count();
        $nroAbortos = $abortosTemp->count(); 
        $nombreTemp = $temporada->nombre;
        
        $data = [$nroServ, $nroPrenez, $nroPartos, $nroAbortos,  $nroGestaNC, $nombreTemp];    
  
        /*        
        $data = $registrosPorMes->map(function ($item) use ($nombresMeses) {
            $item->nombre_mes = $nombresMeses[$item->mes_numero] ?? 'Desconocido';
            return $item;
        });
        */       
        // Asegúrate de retornar los datos que necesitan O puedes agregar más campos según tus necesidades
        return response()->json($data);
    }

    
    public function temporadaMontaPercentgetDataId(Request $request, $id_finca, $idtemp)
    {
        
        $finca = sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre; 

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

        $tipologia = DB::table('sgtipologias')
            ->where([
                    ['id_especie',$especie_finca],
                    ])
            ->get();

        # Obtenemos el id de la temporada
        $tempid = $idtemp;

         # Datos Iniciales de la monta.    
        $query0 = DB::table('sgmontas')
                ->select('sgmontas.id_serie','sgmontas.serie','sganims.chipt_id','sgmontas.idtipoentrante','sgtipologias.nomenclatura as tipoentrante','sgtipologias.nombre_tipologia as nombre_tipo','sgmontas.tipologia_salida','sganims.tipo as tipoactual', 'sgmontas.id_lotemonta','sglotemontas.nombre_lote', 'sgciclos.id_ciclo','sgciclos.ciclo', 'sgciclos.duracion','sgciclos.tipomonta','sgciclos.fechainicialciclo','sgciclos.fechafinalciclo','sgtempreprods.nombre as nombre_temporada', 'sgtempreprods.fecini', 'sgtempreprods.fecfin', 'sgtempreprods.fecdefcierre', 'sganims.sexo','sganims.prenada','sgmontas.fecreg','sgmontas.fecfinrepaso','sgmontas.activo' ,
                    DB::raw('CAST(sgmontas.serie AS SIGNED) as ordenserie'))

                ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
                ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
                ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
                ->join('sganims','sganims.id','=','sgmontas.id_serie')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sgmontas.idtipoentrante')
                
                ->where([
                        ['sgtempreprods.id_finca','=',$id_finca],
                        ['sgmontas.tipo_reg','=',"E"],
                        ['sgmontas.tempid',$tempid],
                        ['sganims.sexo',0]
                        ])
                ->orderBy('sgmontas.id_serie','ASC');
                                 
        $vientreEntranteMonta = $query0->get();  

        # Numero de Vientre en Monta
        $countVientreMonta = $vientreEntranteMonta->count();


        # Información de servicio
        $queryInfoSer = DB::table('sgservs')
            ->where([
                    ['id_finca',$id_finca],
                    ['tempid',$tempid]
                    ])
            ->orderBy('id_serie','ASC');

        $serviciosTempo = $queryInfoSer->get();

        $nroPrenezTempo = DB::table('sgprenhez_historicos')
                ->where([
                        ['id_finca', $id_finca],
                        ['tempid',$tempid]
                        ])
                
                ->orderBy('id_serie','DESC')
                ->count();
        
        $nroPartosTempo = DB::table('sgpartos')
                 ->where([
                        ['id_finca', $id_finca],
                        ['tempid',$tempid]
                        ])
                ->orderBy('id_serie','DESC')
                ->count(); 

        $nroGestacionNcTempo = DB::table('sgpartosncs')
                ->where([
                        ['id_finca', $id_finca],
                        ['tempid',$tempid]
                        ])
                ->orderBy('id_serie','DESC')
                ->count();   
                   
        $nroAbortosTempo = DB::table('sgabors')
                ->where([
                        ['id_finca', $id_finca],
                        ['tempid',$tempid]
                        ])
                ->orderBy('id_serie','DESC')
                ->count();  

        # Detalle de series en Servidas
        $seriesServidas = $serviciosTempo->unique()->pluck('id_serie');

        # Numero de Vientres Servidor
        $countVtrServ = count($seriesServidas);

        # % de Servicios
        $servPecent = ($countVientreMonta>0) ? round( (($countVtrServ/$countVientreMonta)*100), 2) : null ;

        # % de Prenez
        $prenezPecent = ($countVientreMonta>0) ? round( (($nroPrenezTempo/$countVientreMonta)*100), 2) : null ;

        # % de Partos
        $partosPecent = ($countVientreMonta>0) ? round( (($nroPartosTempo/$countVientreMonta)*100), 2) : null ;

        # % de Abortos
        $abortosPecent = ($countVientreMonta>0) ? round( (($nroAbortosTempo/$countVientreMonta)*100), 2) : null ;

        # % de Gestacion NC
        $gestacionNCPecent = ($countVientreMonta>0) ? round( (($nroGestacionNcTempo/$countVientreMonta)*100), 2) : null ;


        $data = [$servPecent, $prenezPecent, $partosPecent, $abortosPecent, $gestacionNCPecent];    
  

        /*        
        $data = $registrosPorMes->map(function ($item) use ($nombresMeses) {
            $item->nombre_mes = $nombresMeses[$item->mes_numero] ?? 'Desconocido';
            return $item;
        });

        */ 
        // Asegúrate de retornar los datos que necesitan O puedes agregar más campos según tus necesidades
        return response()->json($data);


    }

#   Vistas generales de Series.

    public function series_activas(Request $request, $id_finca)
    {
        
        if ( !empty($request->serie) && !empty($request->chiptid) ) {
           
           return back()->with('msj','search'); 
        }

        # Obtenemos el día actual.
        $today = Carbon::now()->format('Y-m-d');

        $slice_serie = explode(',',$request->serie); 

        $slice_chipt = explode(',',$request->chiptid); 

        if (!empty($request->serie) ) {
            $retValor = $slice_serie; 
        } else {
            $retValor = $slice_chipt; 
        }
        
        $count_slice_serie = count($retValor);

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

        $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca',$id_finca)->get();

        if ($pR->count()>0 ) {
            foreach ($pR as $infpR) {
                $tiempoGestacion  = $infpR->tiempogestacion;
            }
        }else{
            return back()->with('sin','parametros');
        }
        

        $tipologia = Tipologia::where([
                                      ['id_especie',$especie_finca],
                                      ['sexo','=',0],
                                      ['destetado','=',1],
                                      ])->get();

        #Obetenemos el peso min. 
        $pMin = $tipologia->min('peso');
        $pMax = $tipologia->max('peso');
        $pProm = $tipologia->avg('peso'); 

        $y = 'TIMESTAMPDIFF(YEAR, sganims.fnac, CURDATE())';
        $dt = $y.'*12';
        $months = 'TIMESTAMPDIFF(MONTH, sganims.fnac, CURDATE()) -'.$dt;
        $edad = 'CONCAT('.$y.',"-",'.$months.')';
        $difmonth = 'TIMESTAMPDIFF(MONTH, sganims.fnac, CURDATE())';
        $mt = $difmonth.'*30';
        $days = 'TIMESTAMPDIFF(DAY, sganims.fnac, CURDATE()) -'.$mt;

      
        # $monthsPre = 'TIMESTAMPDIFF(MONTH, sgprenhezs.fepre, CURDATE())';
        # $daysP     = 'TIMESTAMPDIFF(DAY, sgprenhezs.fepre, CURDATE()) -'.$mP;
        
        $monthsPre = 'TIMESTAMPDIFF(MONTH, sgprenhezs.fepre, CURDATE())';
        $mP        = $monthsPre.'*30';
        $daysP = 'DATEDIFF(CURDATE(), DATE_ADD(sgprenhezs.fepre, INTERVAL ' . $monthsPre . ' MONTH))';
        $preDias = $mP.'+'.$daysP;
        $ida = 'TIMESTAMPDIFF(DAY, sganims.fecup, CURDATE())';


        if (! empty($request->serie) && ($count_slice_serie > 1) ) {
            
            $seriesactivas = DB::table('sganims')
                ->select('sganims.id','sganims.serie','sganims.chipt_id','sganims.codmadre','sganims.codpadre','sganims.edad','sganims.tipo','sganims.destatado','sganims.sexo','sganims.pesoactual','sganims.nombrelote','sganims.pajuela','sgprenhezs.intdiaabi','sgprenhezs.fepre','sgprenhezs.pre_culminada','sgtipologias.nomenclatura','sgprenhezs.dias_prenez',
                    DB::raw($edad." ".'as edadcal'),DB::raw($days." ".'as daysnac'), DB::raw($monthsPre." ".'as mesespre'), DB::raw($ida." ".'as idacal'), DB::raw($daysP." ".'as masdias'),'sganims.reg_asoc','sganims.lprod', DB::raw($preDias." ".'as diasprenada')  )
                ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sganims.id')
                ->join('sgtipologias','sganims.id_tipologia','=','sgtipologias.id_tipologia')
                ->where('sganims.status', '=', 1)
                ->where('sganims.id_finca', '=', $finca->id_finca)
                
                ->whereIn('sganims.serie', $slice_serie)
                ->orderBy('sganims.serie')
                ->take(8)->paginate(8);

        } else if (! empty($request->chiptid) && ($count_slice_serie > 0) ) {
            
            $seriesactivas = DB::table('sganims')
                ->select('sganims.id','sganims.serie','sganims.chipt_id','sganims.codmadre','sganims.codpadre','sganims.edad','sganims.tipo','sganims.destatado','sganims.sexo','sganims.pesoactual','sganims.nombrelote','sganims.pajuela','sgprenhezs.intdiaabi','sgprenhezs.fepre','sgprenhezs.pre_culminada','sgtipologias.nomenclatura','sgprenhezs.dias_prenez',
                    DB::raw($edad." ".'as edadcal'),DB::raw($days." ".'as daysnac'),DB::raw($monthsPre." ".'as mesespre'), DB::raw($ida." ".'as idacal'), DB::raw($daysP." ".'as masdias'),'sganims.reg_asoc','sganims.lprod', DB::raw($preDias." ".'as diasprenada') )
                ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sganims.id')
                ->join('sgtipologias','sganims.id_tipologia','=','sgtipologias.id_tipologia')        
                ->where('sganims.status', '=', 1)
                ->where('sganims.id_finca', '=', $finca->id_finca)
                
                ->whereIn('sganims.chipt_id', $slice_chipt)
                ->orderBy('sganims.chipt_id')
                ->take(8)->paginate(8);

        } else  {

            $query = DB::table('sganims')
                ->select('sganims.id','sganims.serie','sganims.chipt_id','sganims.codmadre','sganims.codpadre','sganims.edad','sganims.tipo','sganims.destatado','sganims.sexo','sganims.pesoactual','sganims.nombrelote','sganims.pajuela','sgprenhezs.intdiaabi','sgprenhezs.fepre','sgprenhezs.pre_culminada','sgtipologias.nomenclatura','sgprenhezs.dias_prenez',
                    DB::raw($edad." ".'as edadcal'),DB::raw($days." ".'as daysnac'),DB::raw($monthsPre." ".'as mesespre'), DB::raw($ida." ".'as idacal'), DB::raw($daysP." ".'as masdias'),'sganims.reg_asoc','sganims.lprod', DB::raw($preDias." ".'as diasprenada') )
                ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sganims.id') 
                ->join('sgtipologias','sganims.id_tipologia','=','sgtipologias.id_tipologia')   
                ->where('sganims.status', '=', 1)
                ->where('sganims.id_finca', '=', $finca->id_finca)
                #->where('sganims.serie', 'like', $request->serie."%")
                #->whereIn('serie', $slice_serie)
                ->orderBy('sganims.serie');
               # ->take(8)->paginate(8);

             ($request->serie==null) ? "":$query ->where('sganims.serie', 'like', $request->serie."%");

        # Serie Activas sin Paginacion     
        $seriesSinPag = $query->get();     
        
        # Series Activas con Paginacion
        $seriesactivas = $query->take(8)->paginate(8);

            # Consultamos el modelo de Notificaciones para el Tipo de notificaciones
            # Solo notificará si en el dia no se ha hecho la notificacion

            $notifyUnRead = DB::table('notifications')
                ->where([
                        ['type','=','App\Notifications\AvisoPrenezNotification'],
                        ['read_at','=',null]
                        ])
                ->whereDate('created_at',$today)
                ->get(); 

            # Validamos que no exista notificacion de ese dia
            if(!$notifyUnRead->count()>0){
                foreach ($seriesSinPag as $value) {
                   
                   if ($value->diasprenada > $tiempoGestacion && is_null($value->pre_culminada) && ($value->sexo==0)) {
                        
                        # Craemos el Array que pasaremos en la notificacion 
                        $newOperation = [
                            'id'                => $value->id,
                            'serie'             => $value->serie,
                            'fepre'             => $value->fepre,
                            'mesespre'          => $value->mesespre,           
                            'diasprenada'       => $value->diasprenada,
                        ];

                        # Con esta procedimiento enviamos unicamentes notificaciones a usuarios de cada Finca. 
                        User::join('sgfinca_user','users.id','=','sgfinca_user.user_id')
                            ->select('users.id','sgfinca_user.user_id','sgfinca_user.id_finca')
                            ->where('sgfinca_user.id_finca','=',$id_finca)
                            ->get()
                            ->each(function(User $userToNotify) use ($newOperation) {
                                //$user->notify(new BlockItemNotification($conteNotaNueva));
                                #Notification::send($user, new AvisoPrenezNotification($event->item));
                                // Envía la notificación
                                $userToNotify->notify(new AvisoPrenezNotification($newOperation));
                            });

                   }               

                }
            }
        }

        return view('info.series_activas', get_defined_vars()); 
    }

    public function series_inactivas(Request $request, $id_finca)
    {
        if ( !empty($request->serie) && !empty($request->chiptid) ) {
           
           return back()->with('msj','search'); 
        }

        $finca = \App\Models\sgfinca::findOrFail($id_finca);
         
        
        if (! empty($request->serie) ) {

            $seriesinactivas = DB::table('sganims')
                ->join('sgtipologias','sganims.id_tipologia','=','sgtipologias.id_tipologia')  
                ->join('sghsals','sghsals.id_serie','=','sganims.id')    
                ->select('sganims.id', 'sganims.serie', 'sganims.chipt_id','sganims.codmadre','sganims.codpadre','sganims.pajuela','sgtipologias.nomenclatura',
            'sganims.tipo','sganims.pesoactual','sganims.nombrelote','sganims.edad','sghsals.motivo',
            'sghsals.fechs','sghsals.obser','sghsals.destino','sghsals.id_finca','sganims.id_finca','sganims.reg_asoc')        
                ->where([
                        ['sganims.status', '=', 0],
                        ['sganims.id_finca', '=', $finca->id_finca],
                        ['sghsals.id_finca', '=', $finca->id_finca],
                        ['sganims.serie', 'like', $request->serie."%"],
                        ])
                ->whereDate('sghsals.fechs',\App\Models\sghsal::where([
                                                                    ['serie','like',$request->serie."%"],
                                                                    ['id_finca',$id_finca],                    
                                                                    ])->max('fechs'))        
                ->orderBy('sghsals.fechs', 'ASC')
                
                ->take(10)->paginate(10);
            
        } else if (! empty($request->chiptid)) {

            $seriePluck =  DB::table('sganims')
                ->where([
                        ['id_finca',$id_finca],
                        ['chipt_id','=',$request->chiptid],
                        ])
                ->pluck('serie');

            $seriesinactivas = DB::table('sganims')
                ->join('sgtipologias','sganims.id_tipologia','=','sgtipologias.id_tipologia')  
                ->join('sghsals','sghsals.id_serie','=','sganims.id')    
                ->select('sganims.id', 'sganims.serie','sgtipologias.nomenclatura','sganims.chipt_id','sganims.codmadre','sganims.codpadre','sganims.pajuela',
            'sganims.tipo','sganims.pesoactual','sganims.nombrelote','sganims.edad','sghsals.motivo',
            'sghsals.fechs','sghsals.obser','sghsals.destino','sghsals.id_finca','sganims.id_finca','sganims.reg_asoc')      
                ->where([
                        ['sganims.status', '=', 0],
                        ['sganims.id_finca', '=', $finca->id_finca],
                        ['sghsals.id_finca', '=', $finca->id_finca],
                        ['sganims.chipt_id', '=', $request->chiptid],
                        ])
                ->whereDate('sghsals.fechs',\App\Models\sghsal::where([
                                                                      ['id_finca',$id_finca],                    
                                                                      ])
                                                                ->whereIn('serie',$seriePluck)->max('fechs'))        
                ->orderBy('sghsals.fechs', 'ASC')
                
                ->take(10)->paginate(10);

        } else {

            $seriesinactivas = DB::table('sganims')
                ->join('sgtipologias','sganims.id_tipologia','=','sgtipologias.id_tipologia')  
                ->join('sghsals','sghsals.id_serie','=','sganims.id')    
                ->select('sganims.id', 'sganims.serie','sgtipologias.nomenclatura','sganims.chipt_id','sganims.codmadre','sganims.codpadre','sganims.pajuela',
                         'sganims.tipo','sganims.pesoactual','sganims.nombrelote','sganims.edad','sghsals.motivo',
                         'sghsals.fechs','sghsals.obser','sghsals.destino','sganims.reg_asoc')        
                ->where([
                        ['sganims.status', '=', 0],
                        ['sganims.id_finca', '=', $finca->id_finca],
                        ['sghsals.id_finca', '=', $finca->id_finca],
                     #   ['sganims.serie', 'like', $request->serie."%"],
                        ])
                ->orderBy('sganims.serie', 'ASC')
                ->distinct()->take(10)->paginate(10);   
        
        }
        
        return view('info.series_inactivas', compact('finca','seriesinactivas'));        
    }

    public function series_pordestetar(Request $request, $id_finca)
    {
        if ( !empty($request->serie) && !empty($request->chiptid) ) {
           
           return back()->with('msj','search'); 
        }

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        # parametros de G/R
        $pGDiasDestete = \App\Models\sgparametros_ganaderia::where('id_finca', $id_finca)->get(); 
    
        if ($pGDiasDestete->count()>0) {
            #aqui recorremos y obtenemos el parametro Dias de destete.
            foreach ($pGDiasDestete as $key ) {
                $diasDestete = $key->diasaldestete;
            }
        } else {
            $diasDestete = 10; # Esto es para que de 0 
        }
        
        # Calculamos un rango de -10 dias al dia para destete
        $menos_diasDestete = $diasDestete - 10; 

        $dias_nac = 'DATEDIFF(CURDATE(),fnac)';

        $y = 'TIMESTAMPDIFF(YEAR, fnac, CURDATE())';
        $dt = $y.'*12';
        $months = 'TIMESTAMPDIFF(MONTH, fnac, CURDATE()) -'.$dt;
        $edad = 'CONCAT('.$y.',"-",'.$months.')';
        $difmonth = 'TIMESTAMPDIFF(MONTH, fnac, CURDATE())';
        $mt = $difmonth.'*30';
        $days = 'TIMESTAMPDIFF(DAY, fnac, CURDATE()) -'.$mt;


        if (! empty($request->serie) ) {

            $query = DB::table('sganims')
                    ->select('sganims.serie','sganims.chipt_id','sganims.codmadre','sganims.codpadre','sganims.tipo','sgtipologias.nomenclatura',
                        'sganims.fnac','sganims.edad','sganims.pesoactual','sganims.nombrelote','sganims.destatado',DB::raw($edad." ".'as edadcal'), DB::raw($days." ".'as daysnac'),DB::raw($dias_nac." ".'as daysnacurrent'),'sganims.reg_asoc')
                    ->join('sgtipologias','sganims.id_tipologia','=','sgtipologias.id_tipologia')
                    ->where([
                            ['sganims.destatado','=', 0],
                            ['sganims.status','=',1],
                            ['sganims.id_finca', '=', $finca->id_finca],
                            ])
                    ->orderBy('sganims.serie','ASC');
                    $query->whereRaw($dias_nac." ".'>='.$menos_diasDestete);
                    ($request->serie==null) ? "":$query->where('sganims.serie','like',$request->serie."%");  
    
            $seriesnodestetado= $query->take(10)->paginate(10);
                
        } if (! empty($request->chiptid) ) { 

             $query = DB::table('sganims')
                    ->select('sganims.serie','sganims.chipt_id','sganims.codmadre','sganims.codpadre','sganims.tipo',
                        'sganims.fnac','sganims.edad','sganims.pesoactual','sganims.nombrelote','sganims.destatado',DB::raw($edad." ".'as edadcal'), DB::raw($days." ".'as daysnac'), DB::raw($dias_nac." ".'as daysnacurrent'), 'sgtipologias.nomenclatura','sganims.reg_asoc')
                    ->join('sgtipologias','sganims.id_tipologia','=','sgtipologias.id_tipologia')
                    ->where([
                            ['sganims.destatado','=', 0],
                            ['sganims.status','=',1],
                            ['sganims.id_finca', '=', $finca->id_finca],
                            ])
                    ->orderBy('sganims.serie','ASC');
                    $query->whereRaw($dias_nac." ".'>='.$menos_diasDestete);
                    ($request->chiptid==null) ? "":$query->where('sganims.chipt_id','like',$request->chiptid."%");  
    
            $seriesnodestetado= $query->take(10)->paginate(10);

        }else {


            $query = DB::table('sganims')
                   ->select('sganims.serie','sganims.chipt_id','sganims.codmadre','sganims.codpadre','sganims.tipo',
                        'sganims.fnac','sganims.edad','sganims.pesoactual','sganims.nombrelote','sganims.destatado',DB::raw($edad." ".'as edadcal'), DB::raw($days." ".'as daysnac'), DB::raw($dias_nac." ".'as daysnacurrent'),'sgtipologias.nomenclatura','sganims.reg_asoc')
                   ->join('sgtipologias','sganims.id_tipologia','=','sgtipologias.id_tipologia')
                    ->where([
                            ['sganims.destatado','=', 0],
                            ['sganims.status','=',1],
                            ['sganims.id_finca', '=', $finca->id_finca],
                            ])
                    ->orderBy('sganims.serie','ASC');
                    
                    $query->whereRaw($dias_nac." ".'>='.$menos_diasDestete);
    
            $seriesnodestetado= $query->take(10)->paginate(10);

        }

        return view('info.series_por_destetar', compact('finca','seriesnodestetado'));        
    }

    public function series_proximas_secar(Request $request, $id_finca)
    {
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        # Contralador
        # Parametros de Producción para cada Finca
        $pP = DB::table('sgparametros_reproduccion_leches')
            ->where([
                    ['id_finca',$id_finca]
                    ]) 
            ->get();

        $tsecado = 0;    
        # Validamos que exitan parametros en la finca    
        if ($pP->count()>0) {
            # Si existen obtenemos el tiempo de secado en días.
            foreach ($pP as $value) {
                $tsecado = $value->diassecado;
            }
        } 
        

        $y = 'TIMESTAMPDIFF(YEAR, sganims.fnac, CURDATE())';
        $dt = $y.'*12';
        $months = 'TIMESTAMPDIFF(MONTH, sganims.fnac, CURDATE()) -'.$dt;
        $edad = 'CONCAT('.$y.',"-",'.$months.')';
        $difmonth = 'TIMESTAMPDIFF(MONTH, sganims.fnac, CURDATE())';
        $mt = $difmonth.'*30';
        $days = 'TIMESTAMPDIFF(DAY, sganims.fnac, CURDATE()) -'.$mt;


        $monthsPre = 'TIMESTAMPDIFF(MONTH, sgprenhezs.fepre, CURDATE())';
        $mP        = $monthsPre.'*30';
        $daysP     = 'TIMESTAMPDIFF(DAY, sgprenhezs.fepre, CURDATE()) -'.$mP;
   
        $preDias = $mP.'+'.$daysP;

        $ida = 'TIMESTAMPDIFF(DAY, sganims.fecup, CURDATE())';

        $dias_pren = 'DATEDIFF(CURDATE(),sgprenhezs.fepre)';

        $tiempoProd = 'DATEDIFF(CURDATE(),sganims.fecprod)';

        $tiempoaproxsecado = 'DATE_ADD(sgprenhezs.fepre, INTERVAL '.$tsecado.' DAY)';

        # Series que poseen 200 días o más de nacido a la fecha actual
        $query_s = DB::table('sganims')
            ->select(DB::raw($dias_pren." ".'as diasprenada'), 'sganims.id' ,'sganims.serie','sganims.chipt_id', 'sganims.codmadre', 'sgtipologias.nomenclatura', 'sganims.lprod','sgprenhezs.fepre','sgprenhezs.fecap','sgprenhezs.fecas', 'sgprenhezs.intdiaabi','sgprenhezs.pre_culminada', DB::raw($edad." ".'as edadcal'), DB::raw($ida." ".'as idacal'), DB::raw($tiempoProd." ".'as timeprod'), DB::raw($tiempoaproxsecado." ".'as timeaproxsecado')) 


            ->join('sgprenhezs','sganims.id','=','sgprenhezs.id_serie')
            ->join('sgtipologias','sganims.id_tipologia','=','sgtipologias.id_tipologia')
            ->where([
                    ['sganims.id_finca',$id_finca],
                    ['sganims.status',1],
                    ['sganims.lprod','<>',null],
                    ['sgprenhezs.pre_culminada','=',null],
                    ])
            ->orderBy('serie','ASC');
            
            $query_s->whereRaw($dias_pren." ".'>='.$tsecado);

        $proximasSecar= $query_s->get();

        # Obtenemos el Ultimo Pesaje de Leche 
        $ultimosPesajes = \App\Models\sgleca::select('id_serie','serie','fecha','lt_am','lt_pm','lttotal')->whereIn('id', function($query) {
            $query->select(DB::raw('MAX(id)'))
                  ->from('sglecas')
                  ->groupBy('id_serie');
        })->get();

       
        # Obtenemos el ultimo ciclo
        $ultimosCiclos = DB::table('sglecas as s1')
            ->select('s1.id_serie','s1.serie','s1.lttotal','s1.fecha')
            ->whereRaw('nro_ciclo = (
                SELECT MAX(nro_ciclo) 
                FROM sglecas as s2 
                WHERE s2.id_serie = s1.id_serie
            )')
            ->get();

        return view('info.series_por_secar', get_defined_vars()); 

    }   


     public function casos_pendientes_home(Request $request, $id_finca)
    {
        $finca = \App\Models\sgfinca::findOrFail($id_finca);
        
            $query = DB::table('detalle_trabajo_campos')
                ->select('detalle_trabajo_campos.id','detalle_trabajo_campos.id_serie','detalle_trabajo_campos.serie','freg_tc','detalle_trabajo_campos.caso','detalle_trabajo_campos.observacion','detalle_trabajo_campos.diagnostico','detalle_trabajo_campos.evaluacion')
                ->join('sganims','detalle_trabajo_campos.id_serie','=','sganims.id')
                ->where([
                        ['detalle_trabajo_campos.id_finca',$id_finca],
                        ['detalle_trabajo_campos.status',0], # NO estan resuelto
                        ['sganims.status',1], # Series Activas
                        ])
                ->orderBy('id','DESC');

            $casosPendientes = $query->get();   


        return view('info.casos_pendientes_home', get_defined_vars()); 

    }    



    public function series_hembras_productivas(Request $request, $id_finca)
    {
         $finca = \App\Models\sgfinca::findOrFail($id_finca);
         
     /*      $seriesactivas = DB::table('sganims')
                ->where('status', '=', 1)
                ->where('id_finca', '=', $finca->id_finca)
                ->paginate(10);
     */    
        if (! empty($request->serie) ) {

            $serieshembrasrepro = DB::table('sganims')
                ->where('status', '=', 1)
                ->where('destatado','=',1)
                ->where('sexo','=',0) //Sexo = hembra
                ->where('id_finca', '=', $finca->id_finca)
                ->where('serie', 'like', $request->serie."%")
                ->take(10)->paginate(10);
        } else {

            $serieshembrasrepro = DB::table('sganims')
                ->where('status', '=', 1)
                ->where('destatado','=',1)
                ->where('sexo','=',0) //Sexo = hembra
                ->where('id_finca', '=', $finca->id_finca)
                ->where('serie', 'like', $request->serie."%")
                ->take(10)->paginate(10);
        }

         return view('info.hembras_reprod', compact('finca','serieshembrasrepro'));        
    }
# End

    //Retorna a la vista administrativa /finca
    public function fincas()
    {

        Gate::authorize('haveaccess','home');

        #Mostramos la lista de Fincas
        $fincas = \App\Models\sgfinca::with('proposito')->with('sgespecies')->get();

        #return $fincas;
      
        $especie = Especie::all();  

        $proposito = Proposito::all();

        return view('fincas',get_defined_vars());
    }

    //Con esto Agregamos datos en la tabla finca.
    public function crear(Request $request)
    {
 
        Gate::authorize('haveaccess','fincas.crear');

        //Validando los datos
        $request->validate([
            'nombre'=> [
                'required',
                Rule::unique('sgfincas')->ignore($request->id_finca),
            ],

            'unidadprod'=> [
                'required',
            ],            
        ]);
        


        $imagenes = $request->file('file')->store('public/imagenes'); 
        
        $url = Storage::url($imagenes);
       # return  $request ->all();
   

        $fincaNueva = new \App\Models\sgfinca;
            $fincaNueva->nombre = $request->nombre;
            $fincaNueva->especie = $request->especie;
            $fincaNueva->url_logo = $url;
            $fincaNueva->slug =  str::slug($request['nombre'], '-');

        $fincaNueva-> save();

        #Aqui asignamos a la tabla pivot finca_user
        if ($request->get('unidadprod')) {

           $fincaNueva->sgespecies()->sync($request->get('unidadprod')); 
        }

        #Aqui asignamos a la tabla pivot proposito_finca
        if ($request->get('proposito')) {

           $fincaNueva->proposito()->sync($request->get('proposito')); 
        }


        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar($id_finca){

        Gate::authorize('haveaccess','fincas.editar');
            
        $fincas = \App\Models\sgfinca::with('proposito')->with('sgespecies')->findOrFail($id_finca);

        # return $fincas;

        $contador = count($fincas->sgespecies);

        if ($contador>0) {
            #Obtenemos el rol de cada usuario.
            foreach ($fincas->sgespecies as $key ) {
                $especie_finca = $key->id;    
            }       
        } else {
           #Entonces lo pasamos a null. 
           $especie_finca = null;
        }

        $proposito = Proposito::all();
        
        $especie = \App\Models\sgespecie::all();

        #comprobamos si tenemos una relación usuario-finca
        $cont = count($fincas->proposito);

        if ($cont>0) {
            #Si la hay entonces obtenemos los id
            foreach ($fincas->proposito as $vlr ) {
                $finca_proposito [] = $vlr->id;    
            }       
        } else {
           #Entonces lo pasamos a null. 
           $finca_proposito = null;
        }

        
        return view('fincaeditar', get_defined_vars());
    }

    public function update(Request $request, $id_finca){
        
        //Validando los datos
        Gate::authorize('haveaccess','fincas.update');
        $request->validate([
                  'nombre'=>'required'
                  ]);

        $fincasUpdate = \App\Models\sgfinca::findOrFail($id_finca);


        $urlDelete = str_replace('storage','public', $fincasUpdate->url_logo); 
        Storage::delete($urlDelete);

        if(!is_null($request->file('file')) ) {
            $imagenes = $request->file('file')->store('public/imagenes'); 
            #$imagenes = $request->file[$i]->store('public/imagenes'); 
            $url = Storage::url($imagenes);
            $fincasUpdate->url_logo =$url;
        }
        

        $fincasUpdate->nombre   =$request->nombre;
        $fincasUpdate->especie  =$request->especie;
              
        $fincasUpdate->save();

        if ($request->get('unidadprod')) {

           $fincasUpdate->sgespecies()->sync($request->get('unidadprod')); 
        }

        #Aqui asignamos a la tabla pivot proposito_finca
        if ($request->get('proposito')) {

           $fincasUpdate->proposito()->sync($request->get('proposito')); 
        }

    
        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }

    public function eliminar(Request $request, $id_finca){
        
        Gate::authorize('haveaccess','fincas.eliminar');

        $fincasEliminar = \App\Models\sgfinca::findOrFail($id_finca);

        $url = str_replace('storage','public',$fincasEliminar->url_logo); 
        
        Storage::delete($url);
         
        try {
        $fincasEliminar->delete();

        return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
        
    }

    //Retorna la vista especie
    public function especie(Request $request, $id_finca) 
    {
        
        Gate::authorize('haveaccess','especie');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        
        $especie = DB::table('sgespecies')->paginate(5);

        return view('varcontrol.especie',compact('especie','finca'));
    }


    //Con esto Agregamos datos en la tabla especie.
    public function crear_especie(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','especie.crear');
         //Validando los datos
        $request->validate([
            'nombre'=> [
                'required',
                'unique:sgespecies,nombre',

            ],
            'nomenclatura'=> [
                'required',
            ],
        ]);

        $especieNueva = new \App\Models\sgespecie;
        
        $especieNueva->nombre = $request->nombre;
        $especieNueva->nomenclatura = $request->nomenclatura;
        
        $especieNueva-> save();
       
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_especie($id_finca, $id)
    {
    
        Gate::authorize('haveaccess','especie.editar');   
       
        $finca =  \App\Models\sgfinca::findOrFail($id_finca); 
        $especie = \App\Models\sgespecie::findOrFail($id);

        
        return view('varcontrol.editarespecie', compact('finca','especie'));
    }

    public function update_especie(Request $request, $id, $id_finca)
    {
        
        Gate::authorize('haveaccess','especie.update');   
        #Validando los datos
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        
        $request->validate([
            'nombre'=> [
                'required',
            ],
            'nomenclatura'=> [
                'required',
            ],
        ]);

        $especieUpdate = \App\Models\sgespecie::findOrFail($id);
        $especieUpdate->nombre=$request->nombre;
        $especieUpdate->nomenclatura=$request->nomenclatura;

        $especieUpdate->save();

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }

    public function eliminar_especie($id_finca, $id)
    {

        Gate::authorize('haveaccess','especie.eliminar');   
        
        $especieEliminar = \App\Models\sgespecie::findOrFail($id);
        
        try {
        $especieEliminar->delete();
        return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
    }
    //-->End Vista especie
/*Raza*/

/*---> //Retorna a la vista administrativa /raza*/
 
    public function raza(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','raza'); 

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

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

        $especie = \App\Models\sgespecie::where('id', $especie_finca)->get();   
 
        //$raza = \App\Models\sgraza::all();
        //$raza = \App\Models\sgraza::where('id_finca', '=', $finca->id_finca)->get();
        
        $raza= DB::table('sgrazas')
             ->join('sgespecies', 'sgespecies.id', '=', 'sgrazas.id_especie')
                ->where('sgrazas.id_especie', $especie_finca)->paginate(5);
       

        return view('varcontrol.raza', compact('raza','finca','especie', 'especie_finca'));
    }

    //Con esto Agregamos datos en la tabla raza.
      public function crear_raza(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','raza.crear'); 
        //return $id_finca; 
        //Validando los datos y que no se permita crear 
        $request->validate([
            'descripcion'=> [
                'required',
                //Rule::unique('sgrazas')->ignore($request->idraza),
            ],
            'nombreraza'=> [
                'required',
                'unique:sgrazas,nombreraza,NULL,NULL,id_especie,'. $request['especie'],
            ],
            'especie'=> [
                'required',
            ],
        ]);

        $razaNueva = new \App\Models\sgraza;

        $razaNueva->nombreraza = $request->nombreraza;
        $razaNueva->descripcion = $request->descripcion;
        $razaNueva->id_especie = $request->especie;

        $razaNueva-> save(); 
   
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_raza($id_finca, $idraza){

        Gate::authorize('haveaccess','raza.editar'); 
       
        //dd($id_finca, $idraza);
        $finca =  \App\Models\sgfinca::findOrFail($id_finca); 

        $raza = \App\Models\sgraza::findOrFail($idraza);
        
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


        $tableraza= DB::table('sgrazas')
             ->join('sgespecies', 'sgespecies.id', '=', 'sgrazas.id_especie')
                ->where('sgrazas.idraza','=',$idraza)->get();
        
        $especie = \App\Models\sgespecie::where('id', '=', $especie_finca)->get();

        //return $tableraza;
        return view('varcontrol.editarraza', compact('raza','finca','especie','tableraza'));
    }

    public function update_raza(Request $request, $idraza, $id_finca)
    {
        
        Gate::authorize('haveaccess','raza.update');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        
        $request->validate([
            'descripcion'=> [
                'required',
                //Rule::unique('sgrazas')->ignore($request->idraza),
            ],
            'nombreraza'=> [
                'required',
                //'unique:sgrazas,nombreraza,NULL,NULL,id_finca,'. $id_finca,
                //'unique:sgrazas,nombreraza,NULL,NULL,id_especie,'. $request['especie'],
            ],
            'especie'=> [
                'required',
            ],
        ]);

        $razaUpdate = \App\Models\sgraza::findOrFail($idraza);

        $razaUpdate->nombreraza=$request->nombreraza;
        $razaUpdate->descripcion=$request->descripcion;
        $razaUpdate->id_especie=$request->especie;
        
        $razaUpdate->save();

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }

    public function eliminar_raza($id_finca, $idraza){

        Gate::authorize('haveaccess','raza.eliminar');   
            
        $razaEliminar = \App\Models\sgraza::findOrFail($idraza);
            
        try {
        $razaEliminar->delete();
        return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }

    }


/*
*******************************************************
* Retorna a la vista administrativa /tipologia
*******************************************************
*/    
   
    public function tipologia($id_finca)
    {
         Gate::authorize('haveaccess','tipologia'); 

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);   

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
        
        # Las Tipologia estan asociada a una especie o unidad de producción
        $tipologia = \App\Models\sgtipologia::where('id_especie',$especie_finca)->get();
        
        return view('varcontrol.tipologia',compact('tipologia','finca'));
    }

    //Con esto Agregamos datos en la tabla finca.
    public function crear_tipo(Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','tipologia.crear'); 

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


        //Valida los Checks
        $request->destetado = ($request->destetado=="on")?($request->destetado=true):($request->destetado=false);

        $request->prenada = ($request->prenada=="on")?($request->prenada=true):
        ($request->prenada=false);

        $request->parida = ($request->parida=="on")?($request->parida=true):
        ($request->parida=false);

        $request->tienecria = ($request->tienecria=="on")?($request->tienecria=true):($request->tienecria=false);

        $request->criaviva = ($request->criaviva=="on")?($request->criaviva=true):($request->criaviva=false);

        $request->ordenho = ($request->ordenho=="on")?($request->ordenho=true):($request->ordenho=false);

        $request->detectacelo = ($request->detectacelo =="on")?($request->detectacelo=true):($request->detectacelo=false);
        
        //Validando los datos
        $request->validate([
            'nombre_tipologia'=> [
                'required',
                //Rule::unique('sgrazas')->ignore($request->idraza),
                 'unique:sgtipologias,nombre_tipologia',
            ],
            'nomenclatura'=> [
                'required',
            ],
            'edad'=> [
                'required',
            ],
            'peso'=> [
                'required',
            ],
            'nro_monta'=> [
                'required',
            ],
        ]);
        
       //  return  $request ->all(); 
                
        $tipologiaNueva = new \App\Models\sgtipologia;

        $tipologiaNueva->nombre_tipologia = $request->nombre_tipologia;
        $tipologiaNueva->nomenclatura = $request->nomenclatura;
        $tipologiaNueva->secuencia = $request->secuencia;
        $tipologiaNueva->edad = $request->edad;
        $tipologiaNueva->peso = $request->peso;
        $tipologiaNueva->destetado = $request->destetado;
        $tipologiaNueva->sexo = $request->sexo; 
        $tipologiaNueva->nro_monta = $request->nro_monta;
        $tipologiaNueva->prenada = $request->prenada;
        $tipologiaNueva->parida = $request->parida;
        $tipologiaNueva->tienecria = $request->tienecria;
        $tipologiaNueva->criaviva = $request->criaviva;
        $tipologiaNueva->ordenho = $request->ordenho;
        $tipologiaNueva->detectacelo = $request->detectacelo;
        $tipologiaNueva->descripcion = $request->descripcion;
        $tipologiaNueva->id_especie = $especie_finca;

        $tipologiaNueva-> save(); 
       
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_tipo($id_finca, $id_tipologia)
    {

        Gate::authorize('haveaccess','tipologia.editar');
           
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);    
        
        $tipologia = \App\Models\sgtipologia::findOrFail($id_tipologia);

        return view('varcontrol.editartipo', compact('tipologia','finca'));
    }

    public function update_tipo(Request $request, $id_tipologia, $id_finca)
    {
        
        Gate::authorize('haveaccess','tipologia.update');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        //Valida los Checks
        $request->destetado = ($request->destetado=="on")?($request->destetado=true):($request->destetado=false);

        $request->prenada = ($request->prenada=="on")?($request->prenada=true):
        ($request->prenada=false);

        $request->parida = ($request->parida=="on")?($request->parida=true):
        ($request->parida=false);

        $request->tienecria = ($request->tienecria=="on")?($request->tienecria=true):($request->tienecria=false);

        $request->criaviva = ($request->criaviva=="on")?($request->criaviva=true):($request->criaviva=false);

        $request->ordenho = ($request->ordenho=="on")?($request->ordenho=true):($request->ordenho=false);

        $request->detectacelo = ($request->detectacelo =="on")?($request->detectacelo=true):($request->detectacelo=false);

        //Validando los datos
        $request->validate([
                  'nombre_tipologia'=>'required',
                  'nomenclatura'=>'required',
                  'edad'=>'required',
                  'peso'=>'required',
                  ]);
         // return  $request ->all();
        $tipologiaUpdate = \App\Models\sgtipologia::findOrFail($id_tipologia);
/**/
        $tipologiaUpdate->nombre_tipologia = $request->nombre_tipologia;
        $tipologiaUpdate->nomenclatura = $request->nomenclatura;
        $tipologiaUpdate->secuencia = $request->secuencia;
        $tipologiaUpdate->edad = $request->edad;
        $tipologiaUpdate->peso = $request->peso;
        $tipologiaUpdate->destetado = $request->destetado;
        $tipologiaUpdate->sexo = $request->sexo; 
        $tipologiaUpdate->nro_monta = $request->nro_monta;
        $tipologiaUpdate->prenada = $request->prenada;
        $tipologiaUpdate->parida = $request->parida;
        $tipologiaUpdate->tienecria = $request->tienecria;
        $tipologiaUpdate->criaviva = $request->criaviva;
        $tipologiaUpdate->ordenho = $request->ordenho;
        $tipologiaUpdate->detectacelo = $request->detectacelo;
        $tipologiaUpdate->descripcion = $request->descripcion;

        $tipologiaUpdate->save(); 

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
        }

    public function eliminar_tipo($id_finca, $id_tipologia){

        Gate::authorize('haveaccess','tipologia.eliminar');
            
        $tipologiaEliminar = \App\Models\sgtipologia::findOrFail($id_tipologia);
        
        try {
           $tipologiaEliminar->delete();
        return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
    }

/*
*******************************************************
# Retorna a la vista administrativa /tipologia
*******************************************************
*/    

/*
*******************************************************
* Retorna a la vista administrativa /condicion-corporal
*******************************************************
*/    
 
    public function condicion_corporal($id_finca)
    {
        Gate::authorize('haveaccess','condicion_corporal');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);   
        //$condicion_corporal = \App\Models\sgcondicioncorporal::all();
        
        $condicion_corporal = DB::table('sgcondicioncorporals')
            ->paginate(5);
        
        return view('varcontrol.condicioncorporal',compact('condicion_corporal','finca'));
    }

    //Con esto Agregamos datos en la tabla finca.
        public function crear_condicioncorporal(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','condicion_corporal.crear');

        //Validando los datos
        $request->validate([
            'nombre_condicion'=>[
                'required',
                'unique:sgcondicioncorporals,nombre_condicion',
            ],
        ]);
        
         //return  $request ->all();
/**/
        $condicionNueva = new \App\Models\sgcondicioncorporal;

        $condicionNueva->nombre_condicion = $request->nombre_condicion;
        $condicionNueva->descripcion = $request->descripcion;

        $condicionNueva-> save(); 
   
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_condicion($id_finca, $id_condicion){

        Gate::authorize('haveaccess','condicion_corporal.editar');
       
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        $condicion_corporal = \App\Models\sgcondicioncorporal::findOrFail($id_condicion);
        
        return view('varcontrol.editarcondicion', compact('condicion_corporal','finca'));
    }

    public function update_condicion(Request $request, $id_condicion, $id_finca){

        Gate::authorize('haveaccess','condicion_corporal.update');
       
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        //Validando los datos
        $request->validate([
                  'nombre_condicion'=>'required',
                  'descripcion'=>'required'
                  ]);
        $condicionUpdate = \App\Models\sgcondicioncorporal::findOrFail($id_condicion);
        $condicionUpdate->nombre_condicion=$request->nombre_condicion;
        $condicionUpdate->descripcion=$request->descripcion;    
        
        $condicionUpdate->save();

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }
    
    public function eliminar_condicion($id_finca, $id_condicion)
    {
        Gate::authorize('haveaccess','condicion_corporal.eliminar');
            
        $condicionEliminar = \App\Models\sgcondicioncorporal::findOrFail($id_condicion);
             
        try {
            $condicionEliminar->delete();
        return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }  
    }
/*
*******************************************************
* Fin de la vista administrativa /condicion-corporal
*******************************************************
*/    


/*
************************************************************
* Retorna a la vista administrativa diagnostico palpaciones
************************************************************
*/    
 
    public function diagnostico_palpaciones($id_finca)
    {
        Gate::authorize('haveaccess','diagnostico_palpaciones');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);   
        
        $diagnostico_palpaciones = DB::table('sgdiagnosticpalpaciones')
            ->paginate(4);

        return view('varcontrol.diagnosticopalpaciones',compact('diagnostico_palpaciones','finca'));
    }
    //Con esto Agregamos datos en la tabla finca.
        public function crear_diagnosticopalpaciones(Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','diagnostico_palpaciones.crear');
        //Validando los datos
        $request->validate([
            'nombre'=> [
                'required',
                //Rule::unique('sgrazas')->ignore($request->idraza),
                 'unique:sgdiagnosticpalpaciones,nombre',
            ],
            'descrip'=> [
                'required',
            ],
        ]);
        
         //return  $request ->all();
/**/
        $diagnosticopalpacionesNueva = new \App\Models\sgdiagnosticpalpaciones;

        $diagnosticopalpacionesNueva->nombre = $request->nombre;
        $diagnosticopalpacionesNueva->descrip = $request->descrip;

        $diagnosticopalpacionesNueva-> save(); 
   
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_diagnostico_palpaciones($id_finca, $id_diagnostico){
       
        Gate::authorize('haveaccess','diagnostico_palpaciones.editar');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        $diagnostico_palpaciones = \App\Models\sgdiagnosticpalpaciones::findOrFail($id_diagnostico);
        
        return view('varcontrol.editardiagnosticopalpaciones', compact('diagnostico_palpaciones','finca'));
    }

    public function update_diagnostico_palpaciones(Request $request, $id_diagnostico,$id_finca)
    {
        
        Gate::authorize('haveaccess','diagnostico_palpaciones.update');
        //Validando los datos
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        $request->validate([
                  'nombre'=>'required',
                  'descrip'=>'required'
                  ]);
       
        $diagnostico_palpacionesUpdate = \App\Models\sgdiagnosticpalpaciones::findOrFail($id_diagnostico);
        $diagnostico_palpacionesUpdate->nombre=$request->nombre;
        $diagnostico_palpacionesUpdate->descrip=$request->descrip;    
        
        $diagnostico_palpacionesUpdate->save();

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }

    public function eliminar_diagnostico_palpaciones($id_finca, $id_diagnostico){
            
        
        Gate::authorize('haveaccess','diagnostico_palpaciones.eliminar');

        $diagnostico_palpacionesEliminar = \App\Models\sgdiagnosticpalpaciones::findOrFail($id_diagnostico);
             
        try {
            $diagnostico_palpacionesEliminar->delete();
        return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }     
    }

    # Fin de la vista administrativa diagnostico palpaciones
      
    # Retorna a la vista administrativa /motivo-entrada-salida
    
    public function motivo_entrada_salida($id_finca)
    {
     
        Gate::authorize('haveaccess','motivo_entrada_salida');   
        
        $finca =  \App\Models\sgfinca::findOrFail($id_finca); 

        //$motivo_entrada_salida = \App\Models\sgmotivoentradasalida::all();
        $motivo_entrada_salida = DB::table('sgmotivoentradasalidas')->paginate(5);

        return view('varcontrol.motivoentradasalida', compact('motivo_entrada_salida','finca'));
    }

    //Con esto Agregamos datos en la tabla finca.
    public function crear_motivo_entrada_salida(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','motivo_entrada_salida.crear');

        //Validando los datos
        $request->validate([
            'nombremotivo'=> [
                'required',
                //Rule::unique('sgrazas')->ignore($request->idraza),
                 'unique:sgmotivoentradasalidas,nombremotivo',
            ],
            'nomenclatura'=> [
                'required',
            ],
        ]);
        
        $motivo_entrada_salidaNueva = new \App\Models\sgmotivoentradasalida;

        $motivo_entrada_salidaNueva->nombremotivo = $request->nombremotivo;
        $motivo_entrada_salidaNueva->nomenclatura = $request->nomenclatura;
        $motivo_entrada_salidaNueva->tipo = $request->tipo;
        //$motivo_entrada_salidaNueva->id_finca = $id_finca;

        $motivo_entrada_salidaNueva-> save(); 
   
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_motivo_entrada_salida($id_finca, $id)
    {
   
        Gate::authorize('haveaccess','motivo_entrada_salida.editar');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        
        $motivo_entrada_salida = \App\Models\sgmotivoentradasalida::findOrFail($id);
        
        return view('varcontrol.editarmotivoentradasalida', compact('motivo_entrada_salida','finca'));
    }

    public function update_motivo_entrada_salida(Request $request, $id, $id_finca)
    {
        
        Gate::authorize('haveaccess','motivo_entrada_salida.update');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        //Validando los datos
        $request->validate([
                  'nombremotivo'=>'required',
                  'nomenclatura'=>'required'
                  ]);

        $motivo_entrada_salidaUpdate = \App\Models\sgmotivoentradasalida::findOrFail($id);
        $motivo_entrada_salidaUpdate->nombremotivo=$request->nombremotivo;
        $motivo_entrada_salidaUpdate->nomenclatura=$request->nomenclatura;
        $motivo_entrada_salidaUpdate->tipo=$request->tipo;    
        
        $motivo_entrada_salidaUpdate->save();

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }

    public function eliminar_motivo_entrada_salida($id_finca, $id){
        
        Gate::authorize('haveaccess','motivo_entrada_salida.eliminar');

        $motivo_entrada_salidaEliminar = \App\Models\sgmotivoentradasalida::findOrFail($id);
            
        try {
            $motivo_entrada_salidaEliminar->delete();
        return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
    }
/*
************************************************************
* Fin de la vista administrativa motivo-entrada-salida
************************************************************
*/  
/*
************************************************************
* Retorna a la vista administrativa Patología
************************************************************
*/  
     public function patologia($id_finca)
    {
        Gate::authorize('haveaccess','patologia');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        //$patologia = \App\Models\sgpatologia::all();
        
        $patologia = DB::table('sgpatologias')->paginate(5);

        return view('varcontrol.patologia', compact('patologia','finca'));
    }

     public function crear_patologia(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','patologia.crear');
        //Validando los datos
        $request->validate([
            'patologia'=>[
                'required',
                'unique:sgpatologias,patologia'
            ],
            'nomenclatura'=>[
                'required',
            ],
        ]);
        
        //return  $request ->all();
/**/
        $patologiaNueva = new \App\Models\sgpatologia;

        $patologiaNueva->patologia = $request->patologia;
        $patologiaNueva->nomenclatura = $request->nomenclatura;
        $patologiaNueva->descripcion = $request->descripcion;

        $patologiaNueva-> save(); 
   
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_patologia($id_finca, $id){

       
        Gate::authorize('haveaccess','patologia.editar');
        
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        $patologia = \App\Models\sgpatologia::findOrFail($id);
        
        return view('varcontrol.editarpatologia', compact('patologia', 'finca'));
    }

    public function update_patologia(Request $request, $id, $id_finca){
       
        Gate::authorize('haveaccess','patologia.update');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

       //Validando los datos
        $request->validate([
            'patologia'=>[
                'required',
            ],
            'nomenclatura'=>[
                'required',
            ],
        ]);

        $patologiaUpdate = \App\Models\sgpatologia::findOrFail($id);

        $patologiaUpdate->patologia=$request->patologia;
        $patologiaUpdate->nomenclatura=$request->nomenclatura;
        $patologiaUpdate->descripcion=$request->descripcion;
        
        $patologiaUpdate->save();

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }
    
    public function eliminar_patologia($id_finca, $id){
        

        Gate::authorize('haveaccess','patologia.eliminar');

        $patologiaEliminar = \App\Models\sgpatologia::findOrFail($id);
            
        try {
        $patologiaEliminar->delete();
        return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
    }

/************************************************************
* Retorna a la vista Parametros.
************************************************************
*/  
     public function parametros($id_finca)
    {
        Gate::authorize('haveaccess','parametros');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        //$patologia = \App\Models\sgpatologia::all();
        $parametrosGanaderia = \App\Models\sgparametros_ganaderia::where('id_finca', '=', $finca->id_finca)->get();

        $parametrosReproduccion = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $finca->id_finca)->get();

        $parametrosProduccion = \App\Models\sgparametros_reproduccion_leche::where('id_finca', '=', $finca->id_finca)->get();

        $contpG = $parametrosGanaderia->count();
        $contpR = $parametrosReproduccion->count();
        $contpP = $parametrosProduccion->count();

    

        return view('varcontrol.var_control_parametros', compact('parametrosGanaderia','parametrosReproduccion','parametrosProduccion','finca','contpG','contpR','contpP'));
    }

     public function crear_parametros_ganaderia(Request $request, $id_finca)
    {
    
        Gate::authorize('haveaccess','parametros_ganaderia.crear');

        $pgNuevo = new \App\Models\sgparametros_ganaderia;

        $pgNuevo->diasaldestete = $request->diasaldestete;
        $pgNuevo->pesoajustado18m = $request->pajust18m;
        $pgNuevo->pesoajustado12m = $request->pajust12m;
        $pgNuevo->pesoajustado24m = $request->pajust24m;
        $pgNuevo->pesoajustadoaldestete  = $request->pajustdestete;
        $pgNuevo->id_finca = $id_finca;

        $pgNuevo-> save(); 
   
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

     public function editar_parametros_ganaderia(Request $request, $id_finca, $id)
    {
        Gate::authorize('haveaccess','parametros_ganaderia.editar');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        $parametrosGanaderia = \App\Models\sgparametros_ganaderia::findOrFail($id);


        return view('varcontrol.editar_parametro_ganaderia', compact('parametrosGanaderia','finca'));
    }

     public function update_parametros_ganaderia(Request $request, $id_finca, $id){
       
        Gate::authorize('haveaccess','parametros_ganaderia.update');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

       

        $pgUpdate = \App\Models\sgparametros_ganaderia::findOrFail($id);

        $pgUpdate->diasaldestete = $request->diasaldestete;
        $pgUpdate->pesoajustado18m = $request->pajust18m;
        $pgUpdate->pesoajustado12m = $request->pajust12m;
        $pgUpdate->pesoajustado24m = $request->pajust24m;
        $pgUpdate->pesoajustadoaldestete  = $request->pajustdestete;
        
        $pgUpdate->save();

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }    


    public function crear_parametros_reproduccion(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','parametros_reproduccion.crear');

        $prNuevo = new \App\Models\sgparametros_reproduccion_animal;

            $prNuevo->diasentrecelo     = $request->diasentrecelo;
            $prNuevo->tiempogestacion   = $request->tiempogestacion;
            $prNuevo->tiempogestacion   = $request->dapi;
            $prNuevo->tiempogestacion   = $request->dapf;
            $prNuevo->tiempolimite      = $request->tiempolimite;
            $prNuevo->tiempoholgura     = $request->tiempoholgura;
        $prNuevo->id_finca = $id_finca;

        $prNuevo-> save(); 
   
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_parametros_reproduccion(Request $request, $id_finca, $id)
    {
        
        Gate::authorize('haveaccess','parametros_reproduccion.editar');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
       
        $parametrosReproduccion = \App\Models\sgparametros_reproduccion_animal::findOrFail($id);

        return view('varcontrol.editar_parametro_reproduccion', compact('parametrosReproduccion','finca'));
    }

    public function update_parametros_reproduccion(Request $request, $id_finca, $id)
    {
       
        Gate::authorize('haveaccess','parametros_reproduccion.update');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        $pRUpdate = \App\Models\sgparametros_reproduccion_animal::findOrFail($id);

            $pRUpdate->diasentrecelo    = $request->diasentrecelo;
            $pRUpdate->tiempogestacion  = $request->tiempogestacion;
            $pRUpdate->dapi             = $request->dapi;
            $pRUpdate->dapf             = $request->dapf;
            $pRUpdate->tiempolimite     = $request->tiempolimite;
            $pRUpdate->tiempoholgura    = $request->tiempoholgura;
        
        $pRUpdate->save();

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }    

    public function crear_parametros_produccion_leche(Request $request, $id_finca)
    {
      
        Gate::authorize('haveaccess','parametros_produccion_leche.crear');

        $pPNuevo = new \App\Models\sgparametros_reproduccion_leche;

            $pPNuevo->diassecado            = $request->diassecado;
            $pPNuevo->diaslactanciaestimada = $request->diaslactanciaestimada;
            $pPNuevo->diasproducionalmes    = $request->diasproducionalmes;
            $pPNuevo->lactanciaajustada     = $request->lactanciaajustada;
            $pPNuevo->litrospromedioaldia   = $request->litrospromedioaldia;
            $pPNuevo->produccionideal       = $request->produccionideal;
            $pPNuevo->t_servicio            = $request->t_servicio;
            $pPNuevo->t_regprenez           = $request->t_regprenez;
            $pPNuevo->t_descanso            = $request->t_descanso;
            $pPNuevo->id_finca              = $id_finca;

        $pPNuevo-> save(); 
   
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_parametros_produccion_leche(Request $request, $id_finca, $id)
    {
            
            Gate::authorize('haveaccess','parametros_produccion_leche.editar');
            
            $finca =  \App\Models\sgfinca::findOrFail($id_finca);
           
            $parametrosProduccion = \App\Models\sgparametros_reproduccion_leche::findOrFail($id);

            return view('varcontrol.editar_parametro_produccion', compact('parametrosProduccion','finca'));
        }

    public function update_parametros_produccion_leche(Request $request, $id_finca, $id){
           
            Gate::authorize('haveaccess','parametros_produccion_leche.update');

            $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        
            $pPUpdate = \App\Models\sgparametros_reproduccion_leche::findOrFail($id);

                $pPUpdate->diassecado               = $request->diassecado;
                $pPUpdate->diaslactanciaestimada    = $request->diaslactanciaestimada;
                $pPUpdate->diasproducionalmes       = $request->diasproducionalmes;
                $pPUpdate->lactanciaajustada        = $request->lactanciaajustada;
                $pPUpdate->litrospromedioaldia      = $request->litrospromedioaldia;
                $pPUpdate->produccionideal          = $request->produccionideal;
            
                $pPUpdate->t_servicio               = $request->t_servicio;
                $pPUpdate->t_regprenez              = $request->t_regprenez;
                $pPUpdate->t_descanso               = $request->t_descanso;

            $pPUpdate->save();

            return back()->with('msj', 'Registro actualizado satisfactoriamente');
        }    

    /*
    * Creamos las Clases para el tipo de monta - Variables de Control
    */

    public function tipomonta(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','tipomonta');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        //$patologia = \App\Models\sgpatologia::all();
        $tipomonta = DB::table('sgtipomontas')->paginate(5);

        return view('varcontrol.tipo_monta', compact('tipomonta','finca'));
    }

    public function crear_tipomonta(Request $request, $id_finca)
    {
       Gate::authorize('haveaccess','tipomonta.crear');     
        //Validando los datos
        $request->validate([
            'nombre'=>[
                'required',
                'unique:sgtipomontas,nombre',
            ],
            'nomenclatura'=>[
                'required',
            ],
        ]);
        
        //return  $request ->all();

        $tipomontaNueva = new \App\Models\sgtipomonta;

        $tipomontaNueva->nombre = $request->nombre;
        $tipomontaNueva->nomenclatura = $request->nomenclatura;
        $tipomontaNueva->descripcion = $request->descripcion;
        
        $tipomontaNueva-> save(); 
   
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }
    public function editar_tipomonta($id_finca, $id){
       
        Gate::authorize('haveaccess','tipomonta.editar');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        $tipomonta = \App\Models\sgtipomonta::findOrFail($id);
        
        return view('varcontrol.editar_tipo_monta', compact('tipomonta', 'finca'));
    }

    public function update_tipomonta(Request $request, $id, $id_finca){
       
        Gate::authorize('haveaccess','tipomonta.update');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

       //Validando los datos
        $request->validate([
            'nombre'=>[
                'required',
            ],
            'nomenclatura'=>[
                'required',
            ],
        ]);

        $tipomontaUpdate = \App\Models\sgtipomonta::findOrFail($id);

        $tipomontaUpdate->nombre=$request->nombre;
        $tipomontaUpdate->nomenclatura=$request->nomenclatura;
        $tipomontaUpdate->descripcion=$request->descripcion;
        
        $tipomontaUpdate->save();

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }
    
    public function eliminar_tipomonta($id_finca, $id){

        Gate::authorize('haveaccess','tipomonta.eliminar');

        $tipomontaEliminar = \App\Models\sgtipomonta::findOrFail($id);
            
        try {

        $tipomontaEliminar->delete();
        return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
    }

/*
************************************************************
* Retorna a la vista de Tablas Menores para Causa de Muerte
************************************************************
*/  
     public function causamuerte($id_finca)
    {
        Gate::authorize('haveaccess','causamuerte');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        //$patologia = \App\Models\sgpatologia::all();
        $causamuerte = DB::table('sgcausamuertes')->paginate(5);

        return view('varcontrol.causa_muerte', compact('causamuerte','finca'));
    }

     public function crear_causamuerte(Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','causamuerte.crear');        
        //Validando los datos
        $request->validate([
            'nombre'=>[
                'required',
                'unique:sgcausamuertes,nombre',
            ],
        ]);
        
        $causamuerteNuevo = new \App\Models\sgcausamuerte;

        $causamuerteNuevo->nombre = $request->nombre;

        $causamuerteNuevo-> save(); 
   
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_causamuerte($id_finca, $id){
       
        Gate::authorize('haveaccess','causamuerte.editar');
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        $causamuerte = \App\Models\sgcausamuerte::findOrFail($id);
        
        return view('varcontrol.editar_causa_muerte', compact('causamuerte', 'finca'));
    }

    public function update_causamuerte(Request $request, $id_finca, $id ){
       
       Gate::authorize('haveaccess','causamuerte.update');

       $finca =  \App\Models\sgfinca::findOrFail($id_finca);

       //Validando los datos
        $request->validate([
            'nombre'=>[
                'required',
            ],
        ]);

        $causamuerteUpdate = \App\Models\sgcausamuerte::findOrFail($id);

        $causamuerteUpdate->nombre=$request->nombre;
        
        $causamuerteUpdate->save();

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }
    
    public function eliminar_causamuerte($id_finca, $id){
            
        Gate::authorize('haveaccess','causamuerte.eliminar');

        $causamuerteEliminar = \App\Models\sgcausamuerte::findOrFail($id);
            
        try {
        $causamuerteEliminar->delete();
        return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
    }    

/*
************************************************************
* Retorna a la vista de Tablas Menores para Destino de Salida
************************************************************
*/  
     public function destinosalida($id_finca)
    {

        Gate::authorize('haveaccess','destinosalida');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        //$patologia = \App\Models\sgpatologia::all();
        $destinosalida = DB::table('sgdestinosalidas')->paginate(5);

        return view('varcontrol.destino_salida', compact('destinosalida','finca'));
    }

     public function crear_destinosalida(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','destinosalida.crear');        
        //Validando los datos
        $request->validate([
            'nombre'=>[
                'required',
                'unique:sgdestinosalidas,nombre',
            ],
        ]);
        
        $destinosalidaNuevo = new \App\Models\sgdestinosalida;

        $destinosalidaNuevo->nombre = $request->nombre;

        $destinosalidaNuevo-> save(); 
   
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_destinosalida($id_finca, $id){
       
        Gate::authorize('haveaccess','destinosalida.editar');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        $destinosalida = \App\Models\sgdestinosalida::findOrFail($id);
        
        return view('varcontrol.editar_destino_salida', compact('destinosalida', 'finca'));
    }

    public function update_destinosalida(Request $request, $id_finca, $id){

       
        Gate::authorize('haveaccess','destinosalida.update');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

       //Validando los datos
        $request->validate([
            'nombre'=>[
                'required',
            ],
        ]);

        $destinosalidaUpdate = \App\Models\sgdestinosalida::findOrFail($id);

        $destinosalidaUpdate->nombre=$request->nombre;
        
        $destinosalidaUpdate->save();

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }
    
    public function eliminar_destinosalida($id_finca, $id){
            
        Gate::authorize('haveaccess','destinosalida.eliminar');

        $destinosalidaEliminar = \App\Models\sgdestinosalida::findOrFail($id);
            
        try {
        $destinosalidaEliminar->delete();
        return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
    }    

/*
************************************************************
* Retorna a la vista de Tablas Menores para Procedencia
************************************************************
*/  
     public function procedencia($id_finca)
    {
        Gate::authorize('haveaccess','procedencia');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        //$patologia = \App\Models\sgpatologia::all();
        $procedencia = DB::table('sgprocedencias')->paginate(5);

        return view('varcontrol.procedencia', compact('procedencia','finca'));
    }

     public function crear_procedencia(Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','procedencia.crear');
        //Validando los datos
        $request->validate([
            'nombre'        =>['required','unique:sgprocedencias,nombre',],
            'nomenclatura'  =>['required',],
        ]);
        
        $procedenciaNueva = new \App\Models\sgprocedencia;

            $procedenciaNueva->nombre = $request->nombre;
            $procedenciaNueva->nomenclatura = $request->nomenclatura;

        $procedenciaNueva-> save(); 
   
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_procedencia($id_finca, $id){
       
  
        Gate::authorize('haveaccess','procedencia.editar');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        $procedencia = \App\Models\sgprocedencia::findOrFail($id);
        
        return view('varcontrol.editar_procedencia', compact('procedencia', 'finca'));
    }

    public function update_procedencia(Request $request, $id_finca, $id){
       
    
        Gate::authorize('haveaccess','procedencia.update');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

       //Validando los datos
        $request->validate([
            'nombre'=>[
                'required',
            ],
        ]);

        $procedenciaUpdate = \App\Models\sgprocedencia::findOrFail($id);

            $procedenciaUpdate->nombre          = $request->nombre;
            $procedenciaUpdate->nomenclatura    = $request->nomenclatura;
        
        $procedenciaUpdate->save();

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }
    
    public function eliminar_procedencia($id_finca, $id){
            
        Gate::authorize('haveaccess','procedencia.eliminar');

        $procedenciaEliminar = \App\Models\sgprocedencia::findOrFail($id);
            
        try {
        $procedenciaEliminar->delete();
        return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
    }

    /*

/*
************************************************************
* Retorna a la vista de Tablas Menores para Procedencia
************************************************************
*/  
    public function colores($id_finca)
    {
        Gate::authorize('haveaccess','colores');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        //$patologia = \App\Models\sgpatologia::all();
        //$colores = \App\Models\colorescampo::where('id_finca', '=', $finca->id_finca)->paginate(5);

        $colores = DB::table('colorescampos')
            ->paginate(5);

        return view('varcontrol.colorescampos', compact('colores','finca'));
    }

     public function crear_colores(Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','colores.crear');

        //Validando los datos
        $request->validate([
            'nombre'=>[
                'required',
                'unique:colorescampos,nombre',
            ],
        ]);
        
        $colorNuevo = new \App\Models\colorescampo;

        $colorNuevo->nombre = $request->nombre;

        $colorNuevo-> save(); 
   
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_colores($id_finca, $id){

        Gate::authorize('haveaccess','colores.editar');
       
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        $colores = \App\Models\colorescampo::findOrFail($id);
        
        return view('varcontrol.editar_colores_campo', compact('colores', 'finca'));
    }

    public function update_colores(Request $request, $id_finca, $id){
       
        Gate::authorize('haveaccess','colores.update');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

       //Validando los datos
        $request->validate([
            'nombre'=>[
                'required',
            ],
        ]);

        $colorUpdate = \App\Models\colorescampo::findOrFail($id);

        $colorUpdate->nombre=$request->nombre;
        
        $colorUpdate->save();

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }
    
    public function eliminar_colores($id_finca, $id){
            
        Gate::authorize('haveaccess','colores.eliminar');

        $colorEliminar = \App\Models\colorescampo::findOrFail($id);
            
        try {
        $colorEliminar->delete();
        return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
    }

    /* 

************************************************************
* Retorna a la vista de Tablas Menores para Sala ordeno
************************************************************
*/  
    public function salaordeno($id_finca)
    {
        
        Gate::authorize('haveaccess','salaordeno');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        //$patologia = \App\Models\sgpatologia::all();
        $salaordeno = \App\Models\sgsaladeordeno::where('id_finca', '=', $finca->id_finca)->paginate(5);

        return view('varcontrol.sala_ordeno', compact('salaordeno','finca'));
    }

     public function crear_salaordeno(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','salaordeno.crear');
        //Validando los datos
        $request->validate([
            'nombre'=>[
                'required',
                'unique:sgsaladeordenos,nombre,NULL,NULL,id_finca,'. $id_finca,
            ],
        ]);
        
        $salaordenoNueva = new \App\Models\sgsaladeordeno;

        $salaordenoNueva->nombre = $request->nombre;

        $salaordenoNueva->id_finca = $id_finca;

        $salaordenoNueva-> save(); 
   
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_salaordeno($id_finca, $id){

        Gate::authorize('haveaccess','salaordeno.editar');
       
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        $salaordeno = \App\Models\sgsaladeordeno::findOrFail($id);
        
        return view('varcontrol.editar_sala_ordeno', compact('salaordeno', 'finca'));
    }

    public function update_salaordeno(Request $request, $id, $id_finca){
       
        Gate::authorize('haveaccess','salaordeno.update');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

       //Validando los datos
        $request->validate([
            'nombre'=>[
                'required',
            ],
        ]);

        $salaordenoUpdate = \App\Models\sgsaladeordeno::findOrFail($id);

        $salaordenoUpdate->nombre=$request->nombre;
        
        $salaordenoUpdate->save();

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }
    
    public function eliminar_salaordeno($id_finca, $id){
            
        Gate::authorize('haveaccess','salaordeno.eliminar');

        $salaordenoEliminar = \App\Models\sgsaladeordeno::findOrFail($id);
            
        try {
        $salaordenoEliminar->delete();
        return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
    }        

 /*
************************************************************
* Retorna a la vista de Tablas Menores para Sala ordeno
************************************************************
*/  
    public function tanque($id_finca)
    {
        Gate::authorize('haveaccess','tanque');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        //$patologia = \App\Models\sgpatologia::all();
        $tanque = \App\Models\sgtanque::where('id_finca', '=', $finca->id_finca)->paginate(5);

        return view('varcontrol.tanque', compact('tanque','finca'));
    }

     public function crear_tanque(Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','tanque.crear');
        //Validando los datos
        $request->validate([
            'nombre'=>[
                'required',
                'unique:sgtanques,nombre,NULL,NULL,id_finca,'. $id_finca,
            ],
        ]);
        
         if($request->entrada < $request->salida){
            return back()->with('dif','es');
        }            

        $queda = ($request->entrada - $request->salida);

        $tanqueNuevo = new \App\Models\sgtanque;

            $tanqueNuevo->nombre    = $request->nombre;
            $tanqueNuevo->capacidad = $request->capacidad;
            $tanqueNuevo->entrada   = $request->entrada;
            $tanqueNuevo->salida    = $request->salida;        
            $tanqueNuevo->queda     = $queda; 
            $tanqueNuevo->id_finca  = $id_finca;

        $tanqueNuevo-> save(); 
   
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_tanque($id_finca, $id)
    {
        Gate::authorize('haveaccess','tanque.editar');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        $tanque = \App\Models\sgtanque::findOrFail($id);
        
        return view('varcontrol.editar_tanque', compact('tanque', 'finca'));
    }

    public function update_tanque(Request $request, $id_finca, $id)
    {
       
        Gate::authorize('haveaccess','tanque.update');
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

       //Validando los datos
        $request->validate([
            'nombre'=>[
                'required',
            ],
        ]);


        if($request->entrada < $request->salida){
            return back()->with('dif','es');
        }            

        $queda = ($request->entrada - $request->salida);

        $tanqueUpdate = \App\Models\sgtanque::findOrFail($id);

            $tanqueUpdate->nombre    = $request->nombre;
            $tanqueUpdate->capacidad = $request->capacidad;
            $tanqueUpdate->entrada   = $request->entrada;
            $tanqueUpdate->salida    = $request->salida;
            $tanqueUpdate->queda      = $queda;
        
        $tanqueUpdate->save();

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }
    
    public function eliminar_tanque($id_finca, $id){
        
        Gate::authorize('haveaccess','tanque.eliminar');    
        $tanqueEliminar = \App\Models\sgtanque::findOrFail($id);
            
        try {
        $tanqueEliminar->delete();
        return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
    }        


#---------| Tipo queso |----------------#

    public function tipoqueso($id_finca)
    {
        
        Gate::authorize('haveaccess','tipoqueso');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        $tipoQueso = \App\Models\sgtipoqueso::where('id_finca', '=', $finca->id_finca)->paginate(5);

        return view('varcontrol.tipo_queso', get_defined_vars());
    }

     public function crear_tipoqueso(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','tipoqueso.crear');
        //Validando los datos
        $request->validate([
            'queso'=>[
                'required',
                'unique:sgtipoquesos,queso,NULL,NULL,id_finca,'. $id_finca,
            ],
        ]);
        
        $newRegister = new \App\Models\sgtipoqueso;

            $newRegister->queso = $request->queso;

            $newRegister->id_finca = $id_finca;

        $newRegister-> save(); 
   
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_tipoqueso($id_finca, $id){

        Gate::authorize('haveaccess','tipoqueso.editar');
       
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

            $tipoQueso = \App\Models\sgtipoqueso::findOrFail($id);
        
        return view('varcontrol.editar_tipo_queso', get_defined_vars());
    }

    public function update_tipoqueso(Request $request, $id, $id_finca){
       
        Gate::authorize('haveaccess','tipoqueso.update');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

       //Validando los datos
        $request->validate([
            'queso' => ['required',],
        ]);

        $registerUpdate = \App\Models\sgtipoqueso::findOrFail($id);

            $registerUpdate->queso=$request->queso;
        
        $registerUpdate->save();

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }
    
    public function eliminar_tipoqueso($id_finca, $id){
            
        Gate::authorize('haveaccess','tipoqueso.eliminar');

        $registerDelete = \App\Models\sgtipoqueso::findOrFail($id);
            
        try {
            
            $registerDelete->delete();

            return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }    


    /*
    * Block de Notas: 
    */    
   
    //Retorna a la vista del block
    public function blocknotas($id_finca)
    {
        
        $finca = sgfinca::findOrFail($id_finca);

        # Primero Obtenemos el Id del usuario logueado
        $userId = auth()->user()->id; 
        #Filtramos la lista o e su defecto las notas creadas por el usuario 
        #logueado
        
        $blockList = \App\Models\blocknotas::where('user_id','=',$userId)
            ->get();

        #Si BlockList Existe entonces mostramos     
        if ($blockList->count()>0) {
            # Para evitar un volcado de la consulta
            foreach ($blockList as $key) {
                $id[] = $key->id;
            }

            $blockListDetail = DB::table('blocknotasdetails')
                ->whereIn('id_blocknotas',$id)
                ->get();

            #Aqui se cuenta el número de item para cada block de notas que no estan leídas     
            /*
            $countDetail = DB::table('blocknotas')
                ->join('blocknotasdetails','blocknotasdetails.id_blocknotas','=','blocknotas.id')
                ->select(DB::raw('count(*) as cant, blocknotas.titulo, blocknotas.id, blocknotasdetails.id_blocknotas'),'blocknotasdetails.id_blocknotas')
                ->where('read','=',0)
                ->whereIn('blocknotasdetails.id_blocknotas',$id)
                ->groupBy('blocknotasdetails.id_blocknotas')
                ->get();
            */    
            $countDetail = DB::table('blocknotasdetails')
                ->where('read','=',0)
                ->whereIn('id_blocknotas',$id) 
                ->get()->groupBy('id_blocknotas');    
        
        } else {
            # Si no existe la consultas la iniciamos en null
           
            $blockListDetail = null; 
            $countDetail = null; 
        }
               
        #return $countDetail; 

        #return view('block.blocknotas',compact('blockList','blockListDetail','countDetail','finca'));
        return view('block.blocknotas',get_defined_vars());
    }

    #Aquí creamos los titulos o notas como tal
    public function crear_blocknotas(Request $request, $id_finca)
    {
     
        $request->validate([
            'titulo'=> [
                'required',    
            ],
            
        ]);

        $userId = auth()->user()->id; 

        $tituloNotaNueva = new \App\Models\blocknotas;

        $tituloNotaNueva->titulo = $request->titulo;
        $tituloNotaNueva->user_id = $userId;

        $tituloNotaNueva-> save(); 

        return back()->with('msj', 'Nota Creada exitosamente');
    }

    public function editar_blocknotas(Request $request, $id_finca, $id)
    {
        
        $finca = sgfinca::findOrFail($id_finca);

        $blockList = \App\Models\blocknotas::findOrFail($id);
            
        $blockListDetail = DB::table('blocknotasdetails')
            //->select(DB::raw('date_format(updated_at,%Y) as timeago'))
            ->where('id_blocknotas','=',$id)
        //  ->where('read','=',0) # Me dará todos los items no leidos
            ->get();
        
        $blockListDetailUnRead = DB::table('blocknotasdetails')
            ->where('id_blocknotas','=',$id)
            ->where('read','=',0) # Me dará todos los items no leidos
            ->get();   
        
        $cant = $blockListDetailUnRead->count(); 


        //return $blockListDetail;     

        return view('block.blocknotasdetails',compact('blockList','blockListDetail','cant','finca'));
    }

    public function update_blocknotas(Request $request, $id_finca, $id)
    {
        #validamos si los items estan vacios
        if ($request->item==null) {
           //return "Nulo";
           $read = 0; 
           $blocknotasdetails = DB::table('blocknotasdetails')
                ->where('id_blocknotas','=',$id)
                ->update(['read'=>$read]); 
        } else {
             
            $read = 0; 
            
            $blocknotasdetails = DB::table('blocknotasdetails')
                ->where('id_blocknotas','=',$id)
                ->update(['read'=>$read]);   
            
            #Se cuenta la cantidad de registros
            $cont = count($request->item);
            
            #Se recorre el Array con los ids. 
            for($i=0; $i < $cont; $i++){

                $read = 1; 
                $blocknotasdetails = DB::table('blocknotasdetails')
                    ->where('id','=',$request->item[$i])
                    ->update(['read'=>$read]);
            }    

        }
        
        return back()->with('msj', 'Item Guardado exitosamente');
    }

    public function eliminar_blocknotas(Request $request, $id_finca, $id)
    {
        
        $blockNotasEliminar = \App\Models\blocknotas::findOrFail($id);
 
        $blockListDetail = DB::table('blocknotasdetails')
            ->where('id_blocknotas','=',$id)
            ->get();

        if ($blockListDetail->count()>0) {
            # Si existe entonces borramos las dos tablas
            try {
                
                $blockListDetail = DB::table('blocknotasdetails')
                    ->where('id_blocknotas','=',$id)
                    ->delete();
                $blockNotasEliminar->delete();

                return back()->with('mensaje', 'ok');     

            }catch (\Illuminate\Database\QueryException $e){
                return back()->with('mensaje', 'error');
            }        

        } else {
            #Si no hay contenido solo se borra la tabla del titulo con id
            try {
            $blockNotasEliminar->delete();
            return back()->with('mensaje', 'ok');     

            }catch (\Illuminate\Database\QueryException $e){
                return back()->with('mensaje', 'error');
            }
        
        }
    }
    
    #Creamos los item de cada nota.    
    public function crear_blocknotasitem(Request $request, $id_finca)
    {
        //return $request; 

        $valor = false; 
        $userId = auth()->user()->id; 

        $conteNotaNueva = new \App\Models\blocknotasdetail;

        $conteNotaNueva->contenido = $request->contenido;
        $conteNotaNueva->id_blocknotas = $request->iddelanota;
        $conteNotaNueva->read = $valor;

        $conteNotaNueva-> save(); 

        //auth()->user()->notify(new BlockItemNotification($conteNotaNueva));
        
        /*User::all()
            ->except($userId)
            ->each(function(User $user) use ($conteNotaNueva){
                $user->notify(new BlockItemNotification($conteNotaNueva));
            });
        */
        event(new BlockItemEvent($conteNotaNueva));   
        


        return back()->with('msj', 'Item Creado exitosamente');
    }

    public function editar_blocknotasitem(Request $request, $id_finca)
    {

        $blockListDetailUpdate = \App\Models\blocknotasdetail::findOrFail($request->iditemnota);

        $blockListDetailUpdate->contenido = $request->itemcontent;
           
        $blockListDetailUpdate-> save(); 

        
        event(new BlockItemEvent($blockListDetailUpdate)); 

        return back()->with('msj', 'Registro actualizado satisfactoriamente');          
    }

    public function guardar_blocknotasitem(Request $request, $id_finca, $id)
    {

        //return $request; 

        $blockList = \App\Models\blocknotas::findOrFail($id);

        if ($request->item==null) {
            #Si no hay item seleccionados y guardamos entonces todos pasaran a no leidos
            $read = 0;    
            $blockListDetail = DB::table('blocknotasdetails')
                ->where('id_blocknotas','=', $blockList->id)
                ->update(['read'=>$read]);
        } else {
            #Lo pasamos todos a no leidos y guardamos solo los marcados
            $read = 0;    
            $blockListDetail = DB::table('blocknotasdetails')
                ->where('id_blocknotas','=', $blockList->id)
                ->update(['read'=>$read]);

            $read = 1; 
            $cont = count($request->item);

            for($i=0; $i < $cont; $i++){

            $blockListDetail = DB::table('blocknotasdetails')
                //->where('id_blocknotas','=', $blockList->id)
                ->where('id','=',$request->item[$i])
                ->update(['read'=>$read]);
            }
        }
        
        
        return back()->with('msj', 'Registro actualizado satisfactoriamente');
          
    }

    public function eliminar_blocknotasitem(Request $request, $id_finca, $id)
    {
        $blockListDetail = \App\Models\blocknotasdetail::findOrFail($id);
    
        try {
                $blockListDetail->delete();

                return back()->with('mensaje', 'ok');     

            }catch (\Illuminate\Database\QueryException $e){
                return back()->with('mensaje', 'error');
            }        
    }

    # Vemos las notificaciones del Block de Notas    
    public function verblocknotas ($id_finca)
    {
        $finca = sgfinca::findOrFail($id_finca);

        # Primero Obtenemos el Id del usuario logueado
        $userId = auth()->user()->id; 
        #Filtramos la lista o e su defecto las notas creadas por el usuario 
        #logueado
        
        $notificaciones = auth()->user()->unreadNotifications;
        
        $notiBlock = $notificaciones->where('type','=',"App\Notifications\BlockItemNotification");

        $idBlockNotas = [];
        foreach ($notiBlock as $itemData) {
            $idBlockNotas [] = $itemData->data['id_blocknotas']; 
        }

        $titleBlock = DB::table('blocknotas')
            ->whereIn('id',$idBlockNotas)
            ->get();

        #return $titleBlock; 
        return view('block.vernotificacionesblocknotas',get_defined_vars());

        
    }

    # Aca marcamos las notificaciones como Leidas y no leidas asociamos con Js.

    public function markNotification(Request $request)
    {
            #$finca = sgfinca::findOrFail($id_finca);
            $idRequest = $request->id;
            auth()->user()->unreadNotifications
                    ->where('type','=',"App\Notifications\BlockItemNotification")
                    ->when($request->id, function($query) use ($idRequest){
                            return $query->where('id',$idRequest);
                    })->markAsRead();
            return redirect()->back();     
    }    



    # Creamos los controladores para los parámetros trimestres de gestación.
    public function trimestres(Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','trimestres');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        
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
       
        # tG = Trimestres Gestacion
        $tG = Trimestres::where([
                            ['especie_id', $especie_finca],
                            ])->get();
    
        $count_tG =$tG->count();    

        
        return view('varcontrol.var_control_trimestres', get_defined_vars());
    }

    public function crear_trimestre (Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','trimestre.crear');

        $request->validate([
            'name1'     => ['required',],
            'valor1'    => ['required',],
            'name2'     => ['required',],
            'valor2'    => ['required',],
            'name3'     => ['required',],
            'valor3'    => ['required',],
        ]);

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        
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

        $tgNuevo = new Trimestres;

            $tgNuevo->t1 = $request->valor1;
            $tgNuevo->t1_name = $request->name1;
            $tgNuevo->t2 = $request->valor2;
            $tgNuevo->t2_name = $request->name2;
            $tgNuevo->t3 = $request->valor3;
            $tgNuevo->t3_name = $request->name3;

            $tgNuevo->especie_id = $especie_finca;

        $tgNuevo-> save(); 
   
        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_trimestre(Request $request, $id_finca, $id)
    {
        
        Gate::authorize('haveaccess','trimestre.editar');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        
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
       
        # tG = Trimestres Gestacion
        $tG = Trimestres::findOrFail($id);
    
        return view('varcontrol.editar_trimestres', get_defined_vars());
    }

     public function update_trimestre(Request $request, $id_finca, $id)
     {

        Gate::authorize('haveaccess','trimestre.update');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);
        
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

        $tGUpdate = trimestres::findOrFail($id);

            $tGUpdate->t1_name = $request->name1;
            $tGUpdate->t1 = $request->valor1;

            $tGUpdate->t2_name = $request->name2;
            $tGUpdate->t2 = $request->valor2;

            $tGUpdate->t3_name = $request->name3;
            $tGUpdate->t3 = $request->valor3;
            
        $tGUpdate->save();

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }    


# --> Categoria de Producto


public function categoria_product ($id_finca)
{
    
    Gate::authorize('haveaccess','categoria');

    $finca =  \App\Models\sgfinca::findOrFail($id_finca);

    $categoria = Categoria::where('id_finca', '=', $finca->id_finca)->get();


    return view('varcontrol.categoria', get_defined_vars());
}


public function crear_categoria(Request $request, $id_finca)
{
    Gate::authorize('haveaccess','categoria.crear');
    
    # return $request;

    //Validando los datos
    $request->validate([
        'categoria'=>[
            'required',
            'unique:sg_categorias,nombre,NULL,NULL,id_finca,'. $id_finca,
        ],
        'grupo'=>['required',],
    ]);
    
    $newRegister = new Categoria;

        $newRegister->nombre = $request->categoria;
        $newRegister->grupo = $request->grupo;
        $newRegister->id_finca = $id_finca;

    $newRegister-> save(); 

    return back()->with('reg', 'ok');
}


public function editar_categoria(Request $request, $id_finca)
{
       
    Gate::authorize('haveaccess','categoria.update');

    $finca =  \App\Models\sgfinca::findOrFail($id_finca);

    
    $request->validate([
        'nomcategoria' => ['required',],
    ]);

    $registerUpdate = Categoria::findOrFail($request->idcategoria);

        $registerUpdate->nombre= $request->nomcategoria;
        $registerUpdate->grupo = $request->nomgrupo;
        
    $registerUpdate->save();

    return back()->with('reg', 'ok');
}


public function eliminar_categoria($id_finca, $id)
{
            
    Gate::authorize('haveaccess','categoria.eliminar');

    $registerDelete = Categoria::findOrFail($id);
            
    try {
        
        $registerDelete->delete();

        return back()->with('mensaje', 'ok');     

    }catch (\Illuminate\Database\QueryException $e){
        
        return back()->with('mensaje', 'error');
    }
}    

# --> Pasto

public function pasto ($id_finca)
{
    
    Gate::authorize('haveaccess','pasto');

    $finca =  \App\Models\sgfinca::findOrFail($id_finca);

    $pasto = Pasto::where('id_finca', '=', $finca->id_finca)->get();

    return view('varcontrol.pasto', get_defined_vars());
}


public function crear_pasto(Request $request, $id_finca)
{
    Gate::authorize('haveaccess','pasto.crear');
    
    //Validando los datos
    $request->validate([
        'nombrepasto'=>[
            'required',
            'unique:sg_pastos,nombre,NULL,NULL,id_finca,'. $id_finca,
        ],
    ]);
    
    $newRegister = new Pasto;

        $newRegister->nombre        = $request->nombrepasto;
        $newRegister->nomenclatura  = $request->nomenclatura;
        $newRegister->descripcion   = $request->descripcion;
        $newRegister->id_finca      = $id_finca;

    $newRegister-> save(); 

    return back()->with('reg', 'ok');
}


public function editar_pasto(Request $request, $id_finca)
{
       
    Gate::authorize('haveaccess','pasto.update');

    $finca =  \App\Models\sgfinca::findOrFail($id_finca);

    
    $request->validate([
        'nompasto' => ['required',],
    ]);

    $registerUpdate = Pasto::findOrFail($request->idpasto);

        $registerUpdate->nombre         = $request->nompasto;
        $registerUpdate->nomenclatura   = $request->nomenclaturaedit;
        $registerUpdate->descripcion    = $request->descripcionedit;

    $registerUpdate->save();

    return back()->with('reg', 'ok');
}


public function eliminar_pasto($id_finca, $id)
{
            
    Gate::authorize('haveaccess','pasto.eliminar');

    $registerDelete = Pasto::findOrFail($id);
            
    try {
        
        $registerDelete->delete();

        return back()->with('mensaje', 'ok');     

    }catch (\Illuminate\Database\QueryException $e){
        
        return back()->with('mensaje', 'error');
    }
}

# --> Potrero

public function potrero ($id_finca)
{
    
    Gate::authorize('haveaccess','potrero');

    $finca =  \App\Models\sgfinca::findOrFail($id_finca);
    
    $arridPasto = [];
    $arridPasto = json_encode($arridPasto);
    
    $potrero = Potrero::with('sgPasto')->where('id_finca', '=', $finca->id_finca)->get();
    
    $pasto = Pasto::where('id_finca', '=', $finca->id_finca)->get();

    return view('varcontrol.potrero', get_defined_vars());
}


public function crear_potrero(Request $request, $id_finca)
{
    Gate::authorize('haveaccess','potrero.crear');
    
    //Validando los datos
    $request->validate([
        'nombre'=>[
           'required',
                Rule::unique('sg_potreros')->ignore($request->id),
        ],
    ]);
    
    $newRegister = Potrero::create([
        'nombre'    =>  $request->nombre,
        'id_finca'  =>  $id_finca,
    ]);

    if ($request->get('idpasto')) {
       $newRegister->sgPasto()->sync($request->get('idpasto')); 
    }

    return back()->with('reg', 'ok');
}


public function editar_potrero(Request $request, $id_finca)
{
       
    Gate::authorize('haveaccess','potrero.update');

    $finca =  \App\Models\sgfinca::findOrFail($id_finca);

    $updatePotrero = Potrero::findOrFail($request->idpotrero);

    $request->validate([
        'nombre' => ['required',],
    ]);

    $updatePotrero->update([
        'nombre'    =>  $request->nombre,
    ]);

    if ($request->get('idpastoedit')) {
       $updatePotrero->sgPasto()->sync($request->get('idpastoedit')); 
    }


    return back()->with('reg', 'ok');
}


public function eliminar_potrero($id_finca, $id)
{
            
    Gate::authorize('haveaccess','potrero.eliminar');

    $registerDelete = Potrero::findOrFail($id);
            
    try {
        
        $registerDelete->delete();

        return back()->with('mensaje', 'ok');     

    }catch (\Illuminate\Database\QueryException $e){
        
        return back()->with('mensaje', 'error');
    }
}


}
