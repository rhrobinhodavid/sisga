<?php

namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use Illuminate\Validation\Rule;
use App\Models;
use Carbon\Carbon; 
use Carbon\CarbonPeriod;
use Barryvdh\DomPDF\Facade as PDF;
use App\Models\sganim;
use App\Models\sgtipologia as Tipologia;
use Maatwebsite\Excel\Facades\Excel;
Use App\Http\Controllers\Controllers;
use Illuminate\Contracs\View\View;
//use Maatwebsite\Excel\Concerns\FromCollection;
use App\Exports\SeriesActivas;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
//use Illuminate\Pagination\LengthAwarePaginator as LengthPaginator;
 
class ReprodController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
   /*
    public function __construct()
    {
        $this->middleware('auth');
    } */

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    { 
        return view('home');
    }

    //Controlaremos el acceso al sistema con un formulario para
    //loging del usuario
    public function inicio(){
    	return view('auth/login'); //agro_bienvenida' 
    }

    public function temporada_monta(Request $request, $id_finca){

    	$finca = \App\Models\sgfinca::findOrFail($id_finca);

    	if (! empty($request->temporada) ) {
    		$temp_reprod = DB::table('sgtempreprods')
    		->where('id_finca','=',$id_finca)
    		->where('nombre','like',$request->temporada."%")
            ->orderBy('created_at','DESC')
    		->paginate(5);
    	} else {
    		$temp_reprod = \App\Models\sgtempreprod::where('id_finca','=',$id_finca)
    		->orderBy('created_at','DESC')->paginate(5);	
    	}
    	
    	return view('reproduccion.temporada_ciclo',compact('finca','temp_reprod'));
    }

    public function crear_temporada(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','temporada.crear');

        $request->validate([
            'nombre'=> [
                'required',
                'unique:sgtempreprods,nombre,NULL,NULL,id_finca,'. $id_finca,
            ],
            'fecini'=> [
                'required',
            ],
        ]);

        $temporadaNueva = new \App\Models\sgtempreprod;

        $temporadaNueva->nombre = $request->nombre;
        $temporadaNueva->fecini = $request->fecini;
        $temporadaNueva->fecfin = $request->fecfin;
        $temporadaNueva->id_finca = $id_finca;

        $temporadaNueva-> save(); 

        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_temporada($id_finca, $id)
    {
        Gate::authorize('haveaccess','temporada.editar');
        //Se buscala finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        return view('reproduccion.editar_temporada_ciclo', compact('finca','temp_reprod'));
    } 

    public function update_temporada(Request $request, $id, $id_finca)
    {

        Gate::authorize('haveaccess','temporada.update');
        //Valida que  las series sean requeridos y que no se repitan.
        $request->validate([
            'nombre'=> [
                'required',
            ],

        ]);

        $temporadaUpdate = \App\Models\sgtempreprod::findOrFail($id);

        $temporadaUpdate->nombre = $request->nombre;
            //$temporadaUpdate->fecini = $request->fecini;
        $temporadaUpdate->fecfin = $request->fecfin;

        $temporadaUpdate-> save(); 

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }

    public function eliminar_temporada($id_finca, $id)
    {

        Gate::authorize('haveaccess','temporada.eliminar');

        $temporadaEliminar = \App\Models\sgtempreprod::findOrFail($id);

        try {
            $temporadaEliminar->delete();
            return back()->with('mensaje', 'ok');     
        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }

    }

    public function cierre_temporada(Request $request, $id_finca, $id)
    {

        Gate::authorize('haveaccess','temporada.cerrar');

        $timesTamps = Carbon::now()->toDateTimeString();

        $temporadaCierre = \App\Models\sgtempreprod::findOrFail($id);

        $fechacierre = Carbon::now()->format('Y-m-d');

        #Fecha de Cierre 
        $temporadaCierre->fecdefcierre = $fechacierre;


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

        #Bucamos los pesos promedios de tipologias Hembras destetadas
        $tipologias = DB::table('sgtipologias')
            ->where([
                    ['id_especie',$especie_finca],
                    ['destetado','=',1],
                    ['sexo','=',0],
                    ])
            ->get();

        $pMin = $tipologias->min('peso'); # Peso Mínimo
        $pPro = $tipologias->avg('peso'); # Peso Promedio
        $pMax = $tipologias->max('peso'); # Peso Máximo
    

        #Obtenemos las series de todas las montas
        $seriesEnMonta = DB::table('sgmontas')
            ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
            ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
            ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod') 
            ->where([
                    ['sgtempreprods.id','=',$id],
                    ])   
            ->pluck('id_serie');

        try {
            
            # Contamos la cantidad de series en Monta
            $cont = $seriesEnMonta->count();
            
            for($i=0; $i < $cont; $i++){

                # Obtenemos la información de cada serie
                $series = \App\Models\sganim::findOrFail($seriesEnMonta[$i]);
                
                # Obtenemos la tipologia Saliente de la monta para luego verificar que no sea null.
                $tipoMontaSalida = DB::table('sgmontas')
                    ->where([
                            ['id_serie','=',$series->id], 
                            ])
                    ->get();
                
                # Obtenemos el Id Tipologia Entrante | Tipologia de Salida
                foreach ($tipoMontaSalida as $value) {
                    $tipologiaEntrante_Id = $value->idtipoentrante;
                    $tipologiaSalida_name = $value->tipologia_salida; 
                }

                # Ahora verificamos que la tipologia de Salida este nula o vacia
                if ( ($tipologiaSalida_name==null) || (empty($tipologiaSalida_name)) ) {
                    
                    
                    # Incrementamos el Nro de Monta.
                    $nroMonta = $series->nro_monta + 1; 

                    # Verificamos que la tipologia entrante sea hembra con una monta para que pase a hembra monta = 1.  
                    
                    if ( ($series->sexo==0) && ($series->nro_monta==0) && ($series->prenada==0) && ($series->parida==0) && ($series->tienecria==0) && ($series->criaviva==0) && ($series->ordenho==0) && ($series->detectacelo==0)  ) {
                        
                        # Buscamos la tipologia nueva
                        $newTipo = DB::table('sgtipologias')
                            ->where([
                                    ['sexo','=',$series->sexo],
                                    ['destetado','=',1],
                                    ['prenada','=',0],
                                    ['parida','=',0],
                                    ['tienecria','=',0],
                                    ['criaviva','=',0],
                                    ['ordenho','=',0],
                                    ['detectacelo','=',0],
                                    ['nro_monta','=',$nroMonta],
                                    ['peso','>',$pPro],
                                    ])
                            ->get();

                        foreach ($newTipo as $value) {
                            # Obtenemos el Id y el Nombre de la tipologia saliente
                            $out_tipo_id    = $value->id_tipologia;
                            $out_tipo_name  = $value->nombre_tipologia; 
                            $out_prenada    = $value->prenada;
                            $out_tienecria  = $value->tienecria;
                            $out_criaviva   = $value->criaviva;
                            $out_ordenho    = $value->ordenho;
                            $out_detectacelo = $value->detectacelo;
                            $out_nro_monta   = $value->nro_monta; 
                        }
                    }

                    # Verificamos que la tipologia entrante sea novilla 1 pra que pase a novilla2. 
                    if ( ($series->sexo==0) && ($series->nro_monta==1) && ($series->prenada==0) && ($series->parida==0) && ($series->tienecria==0) && ($series->criaviva==0) && ($series->ordenho==0) && ($series->detectacelo==0)  ) {
                        
                        # Buscamos la tipologia nueva
                        $newTipo = DB::table('sgtipologias')
                            ->where([
                                    ['sexo','=',$series->sexo],
                                    ['prenada','=',0],
                                    ['parida','=',0],
                                    ['tienecria','=',0],
                                    ['criaviva','=',0],
                                    ['ordenho','=',0],
                                    ['detectacelo','=',0],
                                    ['nro_monta','=',$nroMonta],
                                    ['peso','>',$pPro],
                                    ])
                            ->get();

                       foreach ($newTipo as $value) {
                            # Obtenemos el Id y el Nombre de la tipologia saliente
                            $out_tipo_id    = $value->id_tipologia;
                            $out_tipo_name  = $value->nombre_tipologia; 
                            $out_prenada    = $value->prenada;
                            $out_tienecria  = $value->tienecria;
                            $out_criaviva   = $value->criaviva;
                            $out_ordenho    = $value->ordenho;
                            $out_detectacelo = $value->detectacelo;
                            $out_nro_monta   = $value->nro_monta; 
                        }

                        
                    }
    
                    
                    if ( ($series->sexo==0) && ($series->nro_monta<>0) || ($series->prenada<>0) || ($series->parida<>0) || ($series->tienecria<>0) || ($series->criaviva<>0) || ($series->ordenho<>0) || ($series->detectacelo<>0)  ) {
                        
                        # Buscamos la tipologia entrante 
                        $out_tipo_id     = $series->id_tipologia;
                        $out_tipo_name   = $series->tipo; 
                        $out_prenada     = $series->prenada;
                        $out_tienecria   = $series->tienecria;
                        $out_criaviva    = $series->criaviva;
                        $out_ordenho     = $series->ordenho;
                        $out_detectacelo = $series->detectacelo;
                        $out_nro_monta   = $series->nro_monta; 

                    }

                    if ($series->sexo==1) {
                       
                        # Buscamos la tipologia entrante 
                        $out_tipo_id     = $series->id_tipologia;
                        $out_tipo_name   = $series->tipo; 
                        $out_prenada     = $series->prenada;
                        $out_tienecria   = $series->tienecria;
                        $out_criaviva    = $series->criaviva;
                        $out_ordenho     = $series->ordenho;
                        $out_detectacelo = $series->detectacelo;
                        $out_nro_monta   = $series->nro_monta; 

                    }

                        # Actualizamos la tipologia de salida en el lote de monta
                        $updateSeriesMonta = DB::table('sgmontas')
                            ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
                            ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
                            ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod') 
                            ->where([
                                    ['sgtempreprods.id','=',$id],
                                    ['sgmontas.id_serie','=',$seriesEnMonta[$i]],   
                                    ])                            
                            ->update(['sgmontas.tipologia_salida' => $out_tipo_name,
                                       'sgmontas.updated_at'      =>$timesTamps   
                                     ]);

                        # Actualizamos la tipologia en Sganims. 
                        $updateSeries = DB::table('sganims')
                            ->where([
                                    ['id_finca','=',$id_finca],
                                    ['id','=',$seriesEnMonta[$i]],    
                                    ])
                            ->update(['id_tipologia' => $out_tipo_id,
                                      'tipo' => $out_tipo_name, 
                                      'tipoanterior' => $series->tipo, #hardcode
                                      'nro_monta'    => $nroMonta,
                                      'prenada'      => $out_prenada,
                                      'tienecria'    => $out_tienecria,
                                      'criaviva'     => $out_criaviva,
                                      'ordenho'      => $out_ordenho,
                                      'detectacelo'  => $out_detectacelo,
                                      'monta_activa' => 0, #Monta Activa        
                                      'updated_at'   =>$timesTamps]); 
                } else {
                   
                   
                   # Sumarle uno al campo numero de monta  
                   $nroMonta = $series->nro_monta + 1;  

                   # Actualizamos el campo nroMonta. 
                   $updateSeries = DB::table('sganims')
                        ->where([
                                ['id_finca','=',$id_finca],
                                ['id','=',$seriesEnMonta[$i]],    
                                ])
                        ->update(['nro_monta'   =>$nroMonta,
                                  'monta_activa'=>0,
                                  'updated_at'   =>$timesTamps
                                  ]); #Monta Activa  Falso.
                }
            }       
            
            #Guarda la Fecha de cierre
            $temporadaCierre-> save();
        
            $cierreCiclo = DB::table('sgciclos')
                ->where([
                        ['id_temp_reprod',$temporadaCierre->id],
                        ])
                ->update(['fecfincierre'=>$fechacierre,
                          'updated_at'   =>$timesTamps 
                         ]); 
            
            return back()->with('msje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('msje', 'error');

        }
    }


    public function temporada_detalle(Request $request, $id_finca, $id)
    {
            //Se buscala finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        if (! empty($request->ciclo) ) {
           $ciclo = DB::table('sgciclos')
           ->join('sgtipomontas','sgtipomontas.id','=','sgciclos.id_tipomonta')
           ->where('sgciclos.id_finca','=',$id_finca)
           ->where('sgciclos.ciclo','like',$request->ciclo."%")
           ->where('sgciclos.id_temp_reprod','=',$temp_reprod->id)
           ->get();
       } else {
           $ciclo = DB::table('sgciclos')
           ->join('sgtipomontas','sgtipomontas.id','=','sgciclos.id_tipomonta')
           ->where('sgciclos.id_finca','=',$id_finca)
           ->where('sgciclos.id_temp_reprod','=',$temp_reprod->id)
           ->get();	
       }

       return view('reproduccion.vista_general_ciclo', compact('finca','temp_reprod','ciclo'));
    } 


    public function ciclo(Request $request, $id_finca, $id)
    {

        Gate::authorize('haveaccess','ciclo');   
        
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        		//Muestra todos los lotes de Temporada
        $lote = \App\Models\sglote::where('id_finca', '=', $id_finca)
          ->where('tipo', '=', "Temporada")->get();

        $sublote = DB::table('sgsublotes')->where('sgsublotes.id_finca','=',$id_finca)
          ->join('sglotes', 'sglotes.nombre_lote', '=', 'sgsublotes.nombre_lote')
          ->get();

        $tipomonta = \App\Models\sgtipomonta::get();	

        $ciclo = \App\Models\sgciclo::where('sgciclos.id_finca','=',$id_finca)
          ->join('sgtipomontas','sgtipomontas.id','=','sgciclos.id_tipomonta')
          ->where('sgciclos.id_temp_reprod','=',$temp_reprod->id)
          ->paginate(3);	

        $fechafin = Carbon::parse($temp_reprod->fecini)->addDay(90)->format('Y-m-d');

        $months = Carbon::parse($temp_reprod->fecini)->diffInMonths($fechafin) + 1;

	    $dt = $months * 30; //días Transcurridos

	    $day = Carbon::parse($temp_reprod->fecini)->diffInDays($fechafin)-$dt;

	    $duracion = $months."-".$day;
    	

        return view('reproduccion.crear_ciclo',compact('finca','temp_reprod','ciclo','lote','sublote', 'tipomonta','fechafin','duracion' ));
    }

    public function crear_ciclo(Request $request, $id_finca, $id)
    {

        Gate::authorize('haveaccess','ciclo.crear');


        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        $request->validate([
            'ciclo'=> [
                'required',
                'unique:sgciclos,ciclo,NULL,NULL,id_temp_reprod,'. $id,
            ],
            'tipomonta'=> [
                'required',
            ],
        ]);

        /*
		* Se realiza obtienen la fechas con la finalidad de hacer
		* el corrido de las mismas.
		*/
        $comienzo = Carbon::parse($temp_reprod->fecini)->format('Y-m-d');

        $final = Carbon::parse($temp_reprod->fecfin)->format('Y-m-d');

        $periodo = CarbonPeriod::create($comienzo,'1 days' ,$final);

        $tmp = $periodo->toArray();

        //Con esto buscanos el nombre del tipo de monta para agregarlo en la tabla de Monta

        $nombremonta = \App\Models\sgtipomonta::findOrFail($request->tipomonta);

        $cicloNuevo = new \App\Models\sgciclo;

        $cicloNuevo->ciclo = $request->ciclo;
        $cicloNuevo->fechainicialciclo = $request->fechainicialciclo;
        $cicloNuevo->fechafinalciclo = $request->fechafinalciclo;
        $cicloNuevo->duracion = $request->duracion;
        $cicloNuevo->id_tipomonta = $request->tipomonta;
        $cicloNuevo->id_temp_reprod = $id;
        $cicloNuevo->id_finca = $id_finca;
        $cicloNuevo->tipomonta = $nombremonta->nombre;

        $cicloNuevo-> save(); 

        $ultimociclo = DB::table('sgciclos')
              ->select(DB::raw('MAX(id_ciclo) as ultimociclo'))
              ->where('id_finca','=',$id_finca)
              ->where('id_temp_reprod', '=', $id)
              ->get();

              foreach ($ultimociclo as $key) {
                  $idciclo = $key->ultimociclo;
              }

        $cont = count($periodo);

        for($i=0; $i < $cont; $i++){

        $histTempReproNuevo = new \App\Models\sghistoricotemprepro;

        $histTempReproNuevo->fecharegistro = $tmp[$i];

        $histTempReproNuevo->id_ciclo = $idciclo;
        $histTempReproNuevo->id_finca = $id_finca;

        $histTempReproNuevo-> save();   	

        }

        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_ciclo($id_finca, $id, $id_ciclo)
    {

            Gate::authorize('haveaccess','ciclo.editar');

                //Se busca la finca por su id - Segun modelo
            $finca = \App\Models\sgfinca::findOrFail($id_finca);

            $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

            $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

            #Muestra todos los lotes de Temporada
            $lote = \App\Models\sglote::where('id_finca', '=', $id_finca)
                ->where('tipo', '=', "Temporada")->get();

            $sublote = DB::table('sgsublotes')->where('sgsublotes.id_finca','=',$id_finca)
                ->join('sglotes', 'sglotes.nombre_lote', '=', 'sgsublotes.nombre_lote')
                ->get();

            $tipomonta = \App\Models\sgtipomonta::get();

            $fechafin = Carbon::parse($temp_reprod->fecini)->addDay(90)->format('Y-m-d');
	
        	# se restan los meses para obtener los meses transcurridos. 
        		
            $months = Carbon::parse($temp_reprod->fecini)->diffInMonths($fechafin) + 1;

	        $dt = $months * 30; //días Transcurridos

	        $day = Carbon::parse($temp_reprod->fecini)->diffInDays($fechafin)-$dt;

	        $duracion = $months."-".$day;

            return view('reproduccion.editar_ciclo', compact('ciclo','finca', 'temp_reprod','lote','sublote','tipomonta','fechafin','duracion'));
        }

        public function update_ciclo(Request $request, $id_finca, $id, $id_ciclo)
        {

            Gate::authorize('haveaccess','ciclo.update');
            //Valida que  las series sean requeridos y que no se repitan.
            $request->validate([
                'ciclo'=> [
                    'required',
                ],
                
            ]);

            $tipomonta = \App\Models\sgtipomonta::findOrFail($request->tipomonta);

            $cicloUpdate = \App\Models\sgciclo::findOrFail($id_ciclo);            

            $cicloUpdate->ciclo = $request->ciclo;
            $cicloUpdate->fechainicialciclo = $request->fechainicialciclo;
            $cicloUpdate->fechafinalciclo = $request->fechafinalciclo;
            $cicloUpdate->tipomonta = $tipomonta->nombre;
            $cicloUpdate->duracion = $request->duracion;
            $cicloUpdate->id_tipomonta = $request->tipomonta;
            $cicloUpdate->id_temp_reprod = $id;
            $cicloUpdate->id_finca = $id_finca;

            $cicloUpdate-> save(); 

            return back()->with('msj', 'Registro actualizado satisfactoriamente');
        }

        public function eliminar_ciclo($id_finca, $id, $id_ciclo)
        {

            Gate::authorize('haveaccess','ciclo.eliminar');

            $cicloEliminar = \App\Models\sgciclo::findOrFail($id_ciclo);

            try {

                $histTempReprod = DB::table('sghistoricotemprepros')
                ->where('id_ciclo','=',$id_ciclo)
                ->where('id_finca','=',$id_finca)
                ->delete(); 
                
                $cicloEliminar->delete();

                return back()->with('mensaje', 'ok');     

            }catch (\Illuminate\Database\QueryException $e){
                return back()->with('mensaje', 'error');
            }

        }

	/*
	*	Aquí se colca la funcion para mostrar la vista detalle de ciclo.
	*/

	public function detalle_ciclo(Request $request, $id_finca, $id, $id_ciclo)
    {

        //Se busca la finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

    		//Muestra todos los lotes de Temporada
        $lote = \App\Models\sglote::where([
                                          ['id_finca', '=', $id_finca],
                                          ['tipo', '=', "Temporada"]  
                                          ])->get();

        $sublote = DB::table('sgsublotes')
            ->where([
                    ['sgsublotes.id_finca','=',$id_finca]
                    ])
            ->join('sglotes', 'sglotes.nombre_lote', '=', 'sgsublotes.nombre_lote')
            ->get();

        $tipomonta = \App\Models\sgtipomonta::get();

        $lotemonta = DB::table('sglotemontas')
            ->join('sgciclos', 'sgciclos.id_ciclo', '=', 'sglotemontas.id_ciclo')
            ->where([
                    ['sglotemontas.id_ciclo','=',$id_ciclo]    
                    ])
            ->get();	
    
		/*
		* Se realiza obtienen la fechas con la finalidad de hacer
		* el corrido de las mismas.
		*/
        $comienzo = Carbon::parse($temp_reprod->fecini)->format('Y-m-d');

        $final = Carbon::parse($temp_reprod->fecfin)->format('Y-m-d');

        # Periodo 
        $periodo = CarbonPeriod::create($comienzo,'1 Months' ,$final);


        # De la variable Periodo, formateamos la fecha
        $fechasFormateadas = [];
        
        foreach ($periodo as $date) {
            $fechasFormateadas[] = $date->format('Y-m-d');
        }

        # Creamos las Etiqueta para la grafica
        $labels = collect($fechasFormateadas)->map(function ($fecha) {
            // Convierte la string de fecha a un objeto Carbon
            $carbonFecha = Carbon::parse($fecha);
            
            // Configura el idioma a español y obtén el nombre corto del mes
            return $carbonFecha->locale('es')->shortMonthName;
        })->values()->toArray();

        $labels = array_map('strtoupper', $labels);


        # Obtenemos los meses Unicos 
        $mesesGra = collect($fechasFormateadas)->map(function ($fecha) {
            // Convierte la string de fecha a un objeto Carbon
            $carbonFecha = Carbon::parse($fecha)->format('m');
            
            // Configura el idioma a español y obtén el nombre corto del mes
            return $carbonFecha;
        })->unique()->values()->toArray();


        # Creamos los datos de la Grafica: Celos, Servicios, Prenez, Partos, Gestacion NC
        # Segun los meses

        foreach ($mesesGra as $value) {
            # Obtenemos los celos por mes y por ciclo
            $celosGraf []  = DB::table('sgcelos')
                ->where([
                        ['id_finca',$id_finca],
                        ['id_ciclo',$id_ciclo],
                        ])
                ->whereMonth('fechr',$value)
                ->distinct()->count();

            $serviciosGraf [] = DB::table('sgservs')
                ->where([
                        ['id_finca',$id_finca],
                        ['id_ciclo',$id_ciclo],
                        ])
                ->whereMonth('fecha',$value)
                ->distinct()->count();

            $prenezGraf [] = DB::table('sgprenhez_historicos')
                ->where([
                        ['id_finca',$id_finca],
                        ['id_ciclo',$id_ciclo],
                        ])
                ->whereMonth('fregp',$value)
                ->distinct()->count();
    
            $partosGraf [] = DB::table('sgpartos')
                ->where([
                        ['id_finca',$id_finca],
                        ['id_ciclo',$id_ciclo],
                        ])
                ->whereMonth('fecpar',$value)
                ->distinct()->count();  

            $gestaNCGraf [] = DB::table('sgpartosncs')
                ->where([
                        ['id_finca',$id_finca],
                        ['id_ciclo',$id_ciclo],
                        ])
                ->whereMonth('fecregistro',$value)
                ->distinct()->count();        

        }
        
        $tmp = $periodo->toArray();

        $historicoTemporada = \App\Models\sghistoricotemprepro::where('id_ciclo', '=', $id_ciclo)
            ->where('fecharegistro', '>=', $comienzo) 
            ->where('id_finca', '=', $id_finca)
            ->get(); 

        if (! empty($request->serie) ) {
            
            $seriesparareproduccion = DB::table('sgmontas')
                ->select('sgmontas.id_serie', 'sgmontas.serie', 'sganims.sexo', 'sgmontas.tipologia_salida', 'sganims.pesoactual', 'sgmontas.id_lotemonta', 'sgtipologias.nombre_tipologia','sganims.tipo as tipoactual','sgmontas.fecreg','sgmontas.fecfinrepaso','sgmontas.activo')
                ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
                ->join('sganims','sganims.id','=','sgmontas.id_serie')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sgmontas.idtipoentrante')
                
                ->where([
                        ['sglotemontas.id_ciclo','=',$id_ciclo],
                        ['sganims.destatado','=',1],
                        ['sgmontas.serie', 'like', $request->serie."%"],   
                        ])
                ->orderBy('sgmontas.serie','ASC')
                ->get();

        } else {
            $seriesparareproduccion = DB::table('sgmontas')
                ->select('sgmontas.id_serie', 'sgmontas.serie', 'sganims.sexo', 'sgmontas.tipologia_salida', 'sganims.pesoactual', 'sgmontas.id_lotemonta', 'sgtipologias.nombre_tipologia','sganims.tipo as tipoactual','sgmontas.fecreg','sgmontas.fecfinrepaso','sgmontas.activo')
                ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
                ->join('sganims','sganims.id','=','sgmontas.id_serie')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sgmontas.idtipoentrante')
                
                ->where([
                        ['sglotemontas.id_ciclo','=',$id_ciclo],
                        ['sganims.destatado','=',1],
                        ['sgmontas.serie', 'like', $request->serie."%"],   
                        ])
                ->orderBy('sgmontas.serie','ASC')
                ->get();
        }
    
        $validaBoton = 0; # 0 = false    
        $nombre_monta = $ciclo->tipomonta; 
        
        $tipo_monta = strrchr($nombre_monta, "Inseminación Artificial / Monta Controlada");

        #Obtenemos el o los lotes de montas que se hayan creado para la temp
        
        if ( !($lotemonta->count()>0) ) 
        {
            return back()->with('msj_monta','n_lotemonta');
        }    

        foreach ($lotemonta as $key) {
            $lotemonta_id [] = $key->id_lotemonta; 
        }

        $loteMonta_cambio  = DB::table('sglotemontas')
            ->join('sgciclos', 'sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
            ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
            ->where([
                    ['sgtempreprods.id',$id],
                    ])
            ->whereNotIn('id_lotemonta',$lotemonta_id)         
            ->get(); 

        if ($tipo_monta) {
            $validaBoton = 1; # 1 = true    
        } else {
            $validaBoton = 0; # 0 = false    
        }
        
        $machosEnMontaLote = DB::table('sgmontas')
            ->select('sgmontas.id_serie','sgmontas.id_lotemonta','sganims.sexo','sgmontas.serie')
            ->join('sganims','sganims.id','=','sgmontas.id_serie')
            ->where([
                    ['sganims.sexo',1],
                    ['sgmontas.activo',1], # Si machos activo
                    ])
            ->whereIn('sgmontas.id_lotemonta',$lotemonta_id)
            ->get();


        if ($machosEnMontaLote->count()>0) {
            $hayMahchos = 1;
        } else {
            $hayMahchos = 0;
        }
              

        $fechaHoy = Carbon::now()->format('Y-m-d');
            
        # return view('reproduccion.detalle_ciclo', compact('ciclo','finca', 'temp_reprod','lote','sublote','tipomonta', 'periodo','historicoTemporada','seriesparareproduccion','lotemonta'));
        return view('reproduccion.detalle_ciclo', get_defined_vars());
    }

    /*
    * 	Fin de detalle de ciclo 
    */

    #Crear el CRUD de Lotes de Montas donde se asocian con el Ciclo 

    public function lotemonta(Request $request, $id_finca, $id, $id_ciclo)
    {

        Gate::authorize('haveaccess','lotemonta');

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        //Muestra todos los lotes de Temporada
        $lote = \App\Models\sglote::where('id_finca', '=', $id_finca)
            ->where('tipo', '=', "Temporada")->get();

        $sublote = DB::table('sgsublotes')->where('sgsublotes.id_finca','=',$id_finca)
            ->join('sglotes', 'sglotes.nombre_lote', '=', 'sgsublotes.nombre_lote')
            ->get();

        $tipomonta = \App\Models\sgtipomonta::get();	

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        $lotemonta = \App\Models\sglotemonta::where('sglotemontas.id_ciclo','=',$id_ciclo)
              ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
              ->paginate(7);		

        $fechafin = Carbon::parse($temp_reprod->fecini)->addDay(90)->format('Y-m-d');

		/*
		*se restan los meses para obtener los meses transcurridos. 
		*/
        $months = Carbon::parse($temp_reprod->fecini)->diffInMonths($fechafin) + 1;

        $dt = $months * 30; //días Transcurridos

        //dd($dt);

        $day = Carbon::parse($temp_reprod->fecini)->diffInDays($fechafin)-$dt;

        $duracion = $months."-".$day;


        return view('reproduccion.crear_lote_monta',compact('finca','temp_reprod','ciclo','lote','sublote', 'tipomonta','fechafin','duracion','lotemonta' ));
    }

    public function crear_lotemonta(Request $request, $id_finca, $id, $id_ciclo)
    {

        Gate::authorize('haveaccess','lotemonta.crear'); 

        $request->validate([
            'lote'=> [
                'required',
                'unique:sglotemontas,id_lote,NULL,NULL,id_ciclo,'. $id_ciclo,
            ],
            'sublote'=> [
                'unique:sglotemontas,sub_lote,NULL,NULL,id_ciclo,'. $id_ciclo,
            ],

        ]);


        $anho1 = Carbon::parse($request->fechainicialciclo)->format('Y');

        $anho2 = Carbon::parse($request->fechafinalciclo)->format('Y');

        $nombrelote = \App\Models\sglote::findOrFail($request->lote); 

        $lotemontaNuevo = new \App\Models\sglotemonta;

        $lotemontaNuevo->fechainirea = $request->fechainicialciclo;
        $lotemontaNuevo->fechafinrea = $request->fechafinalciclo;
        $lotemontaNuevo->anho1 = $anho1;
        $lotemontaNuevo->anho2 = $anho2;
        $lotemontaNuevo->id_lote = $request->lote;
        $lotemontaNuevo->nombre_lote = $nombrelote->nombre_lote;
        $lotemontaNuevo->sub_lote = $request->sublote;
        $lotemontaNuevo->id_ciclo = $id_ciclo;           

        $lotemontaNuevo-> save(); 

        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }


    public function editar_lotemonta($id_finca, $id, $id_ciclo, $id_lotemonta)
    {

        Gate::authorize('haveaccess','lotemonta.editar');
        
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        		//Muestra todos los lotes de Temporada
        $lote = \App\Models\sglote::where('id_finca', '=', $id_finca)
           ->where('tipo', '=', "Temporada")->get();

        $sublote = DB::table('sgsublotes')->where('sgsublotes.id_finca','=',$id_finca)
             ->join('sglotes', 'sglotes.nombre_lote', '=', 'sgsublotes.nombre_lote')
             ->get();

        $tipomonta = \App\Models\sgtipomonta::get();	

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);


        $lotemonta = \App\Models\sglotemonta::findOrFail($id_lotemonta);


        $fechafin = Carbon::parse($temp_reprod->fecini)->addDay(90)->format('Y-m-d');

    		/*
    		*se restan los meses para obtener los meses transcurridos. 
    		*/
        $months = Carbon::parse($temp_reprod->fecini)->diffInMonths($fechafin) + 1;

	        $dt = $months * 30; //días Transcurridos

	        //dd($dt);

	        $day = Carbon::parse($temp_reprod->fecini)->diffInDays($fechafin)-$dt;

	        $duracion = $months."-".$day;



        return view('reproduccion.editar_lote_monta', compact('ciclo','finca', 'temp_reprod','lote','sublote','tipomonta','fechafin','duracion','lotemonta'));
    }

    public function update_lotemonta(Request $request, $id, $id_finca, $id_ciclo, $id_lotemonta)
    {

            Gate::authorize('haveaccess','lotemonta.update');
            //Valida que  las series sean requeridos y que no se repitan.
            $request->validate([
                'lote'=> [
                    'required',
                ],
                
            ]);

            $nombrelote = \App\Models\sglote::findOrFail($request->lote);           
            $lotemontaUpdate = \App\Models\sglotemonta::findOrFail($id_lotemonta);

            $lotemontaUpdate->id_lote = $request->lote;
            $lotemontaUpdate->nombre_lote = $nombrelote->nombre_lote;
            $lotemontaUpdate->sub_lote = $request->sublote;

            $lotemontaUpdate-> save(); 

            return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }

    public function eliminar_lotemonta($id_finca, $id, $id_ciclo, $id_lotemonta)
    {
        Gate::authorize('haveaccess','lotemonta.eliminar');
        
        $lotemontaEliminar = \App\Models\sglotemonta::findOrFail($id_lotemonta);

            try {
                $lotemontaEliminar->delete();
                return back()->with('mensaje', 'ok');     

            }catch (\Illuminate\Database\QueryException $e){
                return back()->with('mensaje', 'error');
            }

    }

    public function serieslotemonta(Request $request, $id_finca, $id, $id_ciclo)
    {
        
        Gate::authorize('haveaccess','serieslotemonta');        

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

        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        $edadMaxTipologia = DB::table('sgtipologias')
          ->select(DB::raw('MAX(edad) as edadmax'))
          ->where('id_especie', $especie_finca)
          ->get();  

        $lote = \App\Models\sglote::where('id_finca','=',$id_finca)
            ->get(); #hardcode   
       
        foreach ($edadMaxTipologia as $key ) {
             $edadmax = $key->edadmax; 
         }	

        $seriesSearch = explode(',',$request->serie);
        $slice_chip  = explode(',',$request->chiptid);   

        if ( !empty($request->serie) && !empty($request->chiptid) ) {
               
            return back()->with('mensaje','search'); 
        }

        #Obtenemos el año de cierre de la fecha de Cierre de Temporada . 
        
        $fechaCierreCampana = Carbon::parse($temp_reprod->fecfin);
        $yearCierreCampana = $fechaCierreCampana->year; 
        $fechaIni = $yearCierreCampana.'-01-01';
        $fechaFin = $temp_reprod->fecfin; 
        
    
        if ($ciclo->id_tipomonta == 1) {

            # Con este Query se muestran las series hembras que esten vacias y preñadas pero con fecha a proximada de parto entre 01-01-$año y Fecha final de la campaña. 
            $query = DB::table('sganims')
                    ->select('sganims.id','sganims.serie','sganims.chipt_id','sganims.codmadre','sgtipologias.nomenclatura','sgtipologias.nombre_tipologia','sgtipologias.prenada','sgtipologias.edad','sganims.edad', 'sganims.pesoactual','sganims.pesoactual','sganims.sexo','sganims.nombrelote', 'sganims.sub_lote', 'sganims.data','sganims.prenada','sgprenhezs.fepre','sgprenhezs.fecap')
                    ->join('sgtipologias', 'sgtipologias.id_tipologia','=','sganims.id_tipologia')
                    ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sganims.id')    
                    ->where([
                            ['sganims.status', 1],
                            ['sganims.destatado',1],
                            ['sganims.sexo',0],
                           # ['sganims.prenada','=',0],
                            ['sgtipologias.edad','>=',$edadmax],
                            ['sganims.id_finca', '=', $finca->id_finca],
                            ])
                    #->whereIn('sganims.prenada',[0,1])
                    #->orWhereBetween('sgprenhezs.fecap',[$fechaIni, $fechaFin])
                    ->orderBy('sganims.id','ASC');

            ($request->serie==null) ? "":$query->whereIn('sganims.serie',$seriesSearch);
            ($request->chiptid==null) ? "":$query->whereIn('sganims.chipt_id',$slice_chip);
            ($request->loteestrategico==null) ? "":$query->where('sganims.nombrelote','=',$request->loteestrategico);
               
            $seriesrepro = $query->take(150)->paginate(7);         

        }

        if ($ciclo->id_tipomonta == 2) {
		                
            #Se trata de una reproduccion con ambos métodos
			# Aqui entran machos y hembras. 
            $query = DB::table('sganims')
                ->select('sganims.id','sganims.serie','sganims.chipt_id','sganims.codmadre','sgtipologias.nomenclatura','sgtipologias.nombre_tipologia','sgtipologias.prenada','sgtipologias.edad','sganims.edad', 'sganims.pesoactual','sganims.pesoactual','sganims.sexo','sganims.nombrelote', 'sganims.sub_lote', 'sganims.monta_activa','sganims.data')
                ->join('sgtipologias', 'sgtipologias.id_tipologia','=','sganims.id_tipologia') 
               
               ->where('sganims.status', '=', 1)
               ->where('sganims.destatado','=',1) #Series destetadas
               ->where('sganims.id_finca', '=', $id_finca)

               //->whereNull('sganims.monta_activa')
               //->orwhere('sganims.monta_activa',0) 
               //->where('sganims.prenada','=',0) //Que sean hembras no preñadas
                // ->where('sganims.sexo','=',0) //Sexo = hembra
            
               //->where('sganims.nro_monta','<>',2) //Que no muestre las novillas 2
               
               ->orderBy('sganims.id','ASC');
           

            ($request->serie==null) ? "":$query->whereIn('sganims.serie',$seriesSearch);
             ($request->chiptid==null) ? "":$query->whereIn('sganims.chipt_id',$slice_chip);
            ($request->loteestrategico==null) ? "":$query->where('sganims.nombrelote','=',$request->loteestrategico);
               
            $seriesrepro = $query->take(150)->paginate(7); 
            
        }
        
		$fechanow= Carbon::now()->format('Y-m-d');

    	#Muestra todos los lotes de Temporada
		$loteMonta = \App\Models\sglotemonta::where('id_ciclo', '=', $id_ciclo)
            ->get();

        $sublote = \App\Models\sglotemonta::where('id_ciclo', '=', $id_ciclo)
            ->get();

        if (! empty($request->lote) ) {

            $monta = DB::table('sgmontas')
                ->join('sglotemontas', 'sglotemontas.id_lotemonta', '=', 'sgmontas.id_lotemonta')
                ->join('sgciclos', 'sgciclos.id_ciclo', '=', 'sglotemontas.id_ciclo')
                ->join('sgtipologias', 'sgtipologias.id_tipologia', '=', 'sgmontas.idtipoentrante')
                ->where('sgciclos.id_ciclo','=',$id_ciclo)
                ->orderBy('sgmontas.serie')
                ->get();
          } else {

            $monta = DB::table('sgmontas')
                ->join('sglotemontas', 'sglotemontas.id_lotemonta', '=', 'sgmontas.id_lotemonta')
                ->join('sgciclos', 'sgciclos.id_ciclo', '=', 'sglotemontas.id_ciclo')
                ->join('sgtipologias', 'sgtipologias.id_tipologia', '=', 'sgmontas.idtipoentrante')
                ->where('sgciclos.id_ciclo','=',$id_ciclo)
                ->orderBy('sgmontas.serie')
                ->get();
        }

        $fechaHoy = Carbon::now()->format('Y-m-d');        

        return view('reproduccion.series_lote_monta',get_defined_vars());
    }


    public function asignarserieslotemonta(Request $request, $id_finca, $id, $id_ciclo)
    {

        Gate::authorize('haveaccess','asignarserieslotemonta');               
        
        $timesTamps = Carbon::now()->toDateTimeString();
        //Validamos los campos Nombre de lote y las series a través de su id
        $request->validate([
            'lote'  =>['required',],
            'id'    =>['required',],
            'fecharegistro'    =>['required',],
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

		/*
		 * Tiempo o cantidad de Dias que dura la monta.
		 * Proviene del Calculo de la Diferenecia entre fecha inicial del ciclo y la 
		 *  Fecha final del ciclo.
		 */

        $day = Carbon::parse($request->fechainicialciclo)->diffInDays($request->fechafinalciclo);

        $loteMonta = \App\Models\sglotemonta::findOrFail($request->lote); 

        $nombrelote = \App\Models\sglote::findOrFail($loteMonta->id_lote); 

    	/*
    	* Se agrega una variable para diferenciar la serie que se encuentra en estatus activas. 
    	* 0 = serie no está en temporada de monta. 1 = pertenece a unamonta activa.
    	* Este variable pasará a 0 al momento que se haga un cierre de temporada de reproducción.
    	*/ 
        $tipologiaMachos = DB::table('sgtipologias')
            ->where([
                    ['id_especie',$especie_finca],
                    ['sexo',1],
                    ])
            ->get();

         $pMin = $tipologiaMachos->min('peso');
         $pPro = $tipologiaMachos->avg('peso');
         $pMax = $tipologiaMachos->max('peso');     

    	$montaActiva = 1;
        $activo = 1; 

        $cont = count($request->id);
        for($i=0; $i < $cont; $i++){                         

            $series = \App\Models\sganim::findOrFail($request->id[$i]);

            $serie = $series->serie;

            # Obtenemos el numero de monta de la serie

            # $nroMonta = $series->nro_monta + 1;

            #Aqui se valida que no exista una serie duplicada en un lote de monta
            $buscarSerieMonta = DB::table('sgmontas')
                ->where([
                        ['id_serie',$request->id[$i]],
                        ['id_lotemonta',$request->lote],
                        ['activo',$activo],
                        ])
                ->get();

            if ($buscarSerieMonta->count()>0) {

                return back()->with('inf', 'La serie '.$serie.' ya esta incluida en el lote');
            }

            #Aqui validamos que la serie no exista en otro lote de monta     

            #1.- Buscamos los ciclos de monta de la temporada.
            $cicloTemp = DB::table('sgciclos')
                ->where([
                        ['id_finca',$id_finca],
                        ['id_temp_reprod',$id],
                        ])
                ->pluck('id_ciclo');

            #1.1.- Con los ciclos obtenemos los id_lotemonta que sean distinto al lote donde se está incluyendo el  animal
        
            $loteMonta = DB::table('sglotemontas')
                ->whereIn('id_ciclo',$cicloTemp)
                ->where([
                        ['id_lotemonta','<>',$request->lote],
                        ])
                ->pluck('id_lotemonta');

            # Buscamos si la serie está activa en el mismo lote de monta.    
            $buscarSerieOtraMonta = DB::table('sgmontas')
                ->where([
                        ['id_serie',$request->id[$i]],
                        ['activo',$activo],
                        ])
                ->whereIn('id_lotemonta', $loteMonta)
                ->get();

            # Enviamos mensaje si se comprueba su existencia    
            if ($buscarSerieOtraMonta->count()>0) {

                return back()->with('pend', 'La serie '.$serie.' está activo en otro Lote de Monta de la Misma Temporada');
            }                    
            

            #Aqui verificamos si la serie es macho y mayor = al peso maximo tipologico
            # y su nro_monta = 0 le asignamos el parametro nro_monta = 1 buscamos la ti tipologia actualizamos su tipologia id_tipo, tipoActual, y TipoAnterior
            #Guardamos en el la monta. 
            
            $tipoNombre = null;
                 
            if (($series->sexo==1) and ($series->pesoactual >= $pPro) and ($series->destatado==1) and ($series->nro_monta == 0) and ($series->detectacelo==1) ) {

                $nro_monta = 1; # 
                $prena     = 1; # Preña

                $tipoEntrante_id = $series->id_tipologia; 
                $tipoEntrante_name = $series->tipo;     

                $tipology = Tipologia::where([
                            ['id_especie',$especie_finca],
                            ['destetado','=',$series->destatado],
                            ['sexo','=',$series->sexo],
                            ['peso','>=',$pPro],
                            ['nro_monta','=',$nro_monta],
                            ['prenada','=',$prena],
                            ['detectacelo','=',$series->detectacelo],
                            ])->get();


                if ($tipology->count()>0) {
                    foreach ($tipology as $value){
                        $tipoNombre = $value->nombre_tipologia;
                        $tipo_id    = $value->id_tipologia;
                    }

                    $tipologiaSalida =  $tipoNombre;
                    
                    # Actualizamos la tipologia de la serie
                    $serieUpdatelotemonta = DB::table('sganims')
                        ->where([
                                ['id',$request->id[$i]],
                                ['id_finca', $finca->id_finca],
                                ])
                        ->update(['id_tipologia'    =>$tipo_id,
                                  'tipo'            =>$tipoNombre,
                                  'tipoanterior'    =>$tipoEntrante_name,
                                  'prenada'         =>$prena,
                                  'parida'          =>$series->parida,
                                  'tienecria'       =>$series->tienecria,
                                  'criaviva'        =>$series->criaviva,
                                  'ordenho'         =>$series->ordenho,
                                  'detectacelo'     =>$series->detectacelo,
                                  'updated_at'      =>$timesTamps
                                 ]);    
                } 
            }


            $retVal = ($tipoNombre<>null) ? $tipoNombre : null ;
        
        
            # $fecregistro = Carbon::now();
            #Actualizamos la tipolgia en de la serie en la tabla sganim

            $montaNuevo = new \App\Models\sgmonta;

                $montaNuevo->id_serie   = $request->id[$i];
                $montaNuevo->serie      = $series->serie;
                $montaNuevo->fecreg     = $request->fecharegistro;
                $montaNuevo->finim      = $request->fechainicialciclo;
                $montaNuevo->ffinm      = $request->fechafinalciclo;
                $montaNuevo->tiempo     = $day;
                $montaNuevo->id_lotemonta   = $request->lote;
                $montaNuevo->sub_lote       = $request->sublote;
                $montaNuevo->tipologia_salida   = $retVal;
                $montaNuevo->activo             = $activo;
                $montaNuevo->tipo_reg           = "E"; # Todos los registros de las series asignadas por este medio es de tipo entrante.
                $montaNuevo->tempid             = $id;
                $montaNuevo->idtipoentrante = $series->id_tipologia;

            $montaNuevo-> save(); 

            # Actualizamos el estatus de la serie
            $activoUpdatelotemonta = DB::table('sganims')
                ->where([
                        ['id',$request->id[$i]],
                        ['id_finca', $finca->id_finca],
                        ])
                ->update([
                          'monta_activa'    =>$montaActiva,
                          'updated_at'      =>$timesTamps
                         ]);                 
        }   

        return back()->with('msj', 'Serie (s) asignada satisfactoriamente');
    }  

/*
***********************************************************************************
		---|> CONTROLES PARA CADA PORCESO DE MONTA <|---	
***********************************************************************************
*/

    public function celos(Request $request, $id_finca, $id, $id_ciclo, $id_serie)
    {
 
        //Se busca la finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);



        //Muestra todos los lotes de Temporada
        $lote = \App\Models\sglote::where('id_finca', '=', $id_finca)
            ->where('tipo', '=', "Temporada")
            ->get();

        $sublote = DB::table('sgsublotes')
            ->where('sgsublotes.id_finca','=',$id_finca)
            ->join('sglotes', 'sglotes.nombre_lote', '=', 'sgsublotes.nombre_lote')
            ->get();

        $usuario = \App\Models\User::all();

        $tipomonta = \App\Models\sgtipomonta::get();

    	/*
    	* ->| Se calculan las fechas y la duración del ciclo.
    	*/	

    	$fechafin = Carbon::parse($temp_reprod->fecini)->addDay(90)->format('Y-m-d');
    		
    		//se restan los meses para obtener los meses transcurridos. 
        $months = Carbon::parse($temp_reprod->fecini)->diffInMonths($fechafin) + 1;

        $dt = $months * 30; //días Transcurridos

        $day = Carbon::parse($temp_reprod->fecini)->diffInDays($fechafin)-$dt;

        $duracion = $months."-".$day;

		/*
		*->| Fin 
		*/
		
        $series = \App\Models\sganim::findOrFail($id_serie);

        $raza = \App\Models\sgraza::findOrFail($series->idraza);

        $celos = \App\Models\sgcelo::where('id_serie','=',$id_serie)
            ->where([
                    ['id_ciclo','=',$id_ciclo],
                    ['id_finca','=',$id_finca],
                    ])
            ->orderBy('fechr', 'DESC')
            ->paginate(5);
        
        $parto = \App\Models\sgparto::where('id_serie','=',$id_serie)
            ->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)->get();

        $prenhez = \App\Models\sgprenhez::where('id_serie','=',$id_serie)
            ->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)->get();

        /*
        * Con esta consulta ubicamos el parametros días entre celo 
        */
        $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $finca->id_finca)->get();

        if ( !($pR->count()>0)) {
            # Que envie un mensaje informando esta finca no posee el parametro dias entre celos configurado.
            return back()->with('msj_pa','no_pa');
        } 
        
        foreach ($pR as $key) {
        	//$dec = Días entre Celo
        	$dec = $key->diasentrecelo; 
        }

        #obtenemos los lotes de la monta.
        $lotemonta = DB::table('sglotemontas')
            ->join('sgciclos', 'sgciclos.id_ciclo', '=', 'sglotemontas.id_ciclo')
            ->where('sglotemontas.id_ciclo','=',$id_ciclo)
            ->get();

        #Obtenemos el o los lotes de montas que se hayan creado para la temp
        
        if ( !($lotemonta->count()>0) ) 
        {
            return back()->with('msj_monta','n_lotemonta');
        }    

        foreach ($lotemonta as $key) {
            $lotemonta_id [] = $key->id_lotemonta; 
            $nombreLote      = $key->nombre_lote;
        }

        $loteMonta_cambio  = DB::table('sglotemontas')
            ->join('sgciclos', 'sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
            ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
            ->where([
                    ['sgtempreprods.id',$id],
                    ])
            ->whereNotIn('id_lotemonta',$lotemonta_id)         
            ->get();     



        $fechaHoy = Carbon::now()->format('Y-m-d');
            return view('reproduccion.formulario_celos', get_defined_vars());
    }


    public function crear_celos(Request $request, $id_finca, $id, $id_ciclo, $id_serie)
    {
      
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $timesTamps = Carbon::now()->toDateTimeString();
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

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        #Ubicamos la Serie a través de su Id.
        $series = \App\Models\sganim::findOrFail($id_serie);

        #Se ubica su tipología, ya que nos indicará si está preñada. 
        $tipoActualSerie = $series->id_tipologia; 

        $seriesPrenada = DB::table('sgtipologias')
            ->where([
                    ['id_especie',  $especie_finca],
                    ['prenada','=',1],
                    ['id_tipologia','=',$tipoActualSerie],
                    ])
            ->get();

        $cont = $seriesPrenada->count();

        if ($cont>0) {
            # Si esta preñada, entonces enviamos un mensaje informativo, no se puede registrar celo a una serie preñada.
            return back()->with('celos','prenada');
            
            } else {
                # Si no está preñada podremos crear el registro

                $request->validate([
                    'resp'      => ['required',],
                    'fregistro' => ['required',],
                ]);    
                
                $ultCeloReg = DB::table('sgcelos')
                    ->where([
                            ['id_finca',$id_finca],
                            ['tempid',$id],
                            ])
                    ->whereDate('fechr',$request->fregistro)
                    ->count();

                if($ultCeloReg>0){
                    return back()->with('celos','registrado');
                }
                    
                # 0 = Registro no es de temporada / 1 = Registro es de una temporada
                
                $estemporada= 1; 
                
                # ->| Se registran los nuevos Celos
                
                $celoNuevo = new \App\Models\sgcelo;

                    $celoNuevo->id_serie    = $id_serie;
                    $celoNuevo->serie       = $request->serie;
                    $celoNuevo->fechr       = $request->fregistro;
                    $celoNuevo->dias        = $request->ier;
                    $celoNuevo->resp        = $request->resp;
                    $celoNuevo->fecestprocel  = $request->fproxcelo;
                    $celoNuevo->intdiaabi     = $request->ida;
                    $celoNuevo->estemporada = $estemporada;
                    $celoNuevo->tempid      = $id;
                    $celoNuevo->id_ciclo = $id_ciclo;
                    $celoNuevo->id_finca = $id_finca;

                $celoNuevo-> save(); 
                /*
                * ->| Se registran los nuevos Celos en el historial. 
                */
                $historias = 0;

                $celoHistorial = new \App\Models\sghistcelo;

                    $celoHistorial->id_serie    = $id_serie;
                    $celoHistorial->serie       = $request->serie;
                    $celoHistorial->fechr   = $request->fregistro;
                    $celoHistorial->dias    = $request->ier;
                    $celoHistorial->resp    = $request->resp;
                    $celoHistorial->fecestprocel    = $request->fproxcelo;
                    $celoHistorial->intdiaabi       = $request->ida;
                    $celoHistorial->estemporada     = $estemporada;
                    $celoHistorial->id_ciclo        = $id_ciclo;
                    $celoHistorial->tempid          = $id;
                    $celoHistorial->nciclo      = $ciclo->ciclo;
                    $celoHistorial->historias       = $historias;

                $celoHistorial-> save(); 
                /*
                * Se cuentan la cantidad de celos por la fecha de registro.
                */
                $countcelo =  DB::table('sgcelos')
                    ->where([
                            ['fechr','=',$request->fregistro],
                            ['id_finca','=', $id_finca],
                            ['id_ciclo','=', $id_ciclo],
                            ])
                    ->count(); 

                $nrocelo = DB::table('sghistoricotemprepros')
                    ->where([
                            ['fecharegistro','=',$request->fregistro],
                            ['id_finca','=', $id_finca],
                            ['id_ciclo','=', $id_ciclo],
                            ])
                    ->update(['nrocelo'     =>$countcelo,
                              'updated_at'  =>$timesTamps  
                             ]);     
                /*
                * Actualiza el campo fecha del último celo. 
                */
                $ultimocelo = DB::table('sganims')
                    ->where([
                            ['id','=',$request->idserie],
                            ['id_finca','=', $id_finca],
                            ])
                    ->update(['fecuc'       =>$request->fregistro,
                              'updated_at'  =>$timesTamps  
                             ]); 

            # Enviamos un mensaje Informativo. 
            return back()->with('celos','success');

        }
    }

    public function crear_celos_automatico(Request $request, $id_finca, $id, $id_ciclo, $id_serie)
    {

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $timesTamps = Carbon::now()->toDateTimeString();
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

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        #Ubicamos la Serie a través de su Id.
        $series = \App\Models\sganim::findOrFail($id_serie);

        #Se ubica su tipología, ya que nos indicará si está preñada. 
        $tipoActualSerie = $series->id_tipologia; 

        $seriesPrenada = DB::table('sgtipologias')
            ->where([
                    ['id_especie',  $especie_finca],
                    ['prenada','=',1],
                    ['id_tipologia','=',$tipoActualSerie],
                    ])
            ->get();

        $cont = $seriesPrenada->count();
        
        if ($cont>0) {
            # Si esta preñada, entonces enviamos un mensaje informativo, no se puede registrar celo a una serie preñada.
            return back()->with('celos','prenada');
            
            } else {
                # Si no está preñada podremos crear el registro
                $request->validate([
                    'resp'      => ['required',],
                    'fregistro' => ['required',],
                ]);            
                /*
                * Identifica si el registro proviene de una temporada
                * 0 = Registro no es de temporada / 1 = Registro es de una temporada
                */
                $estemporada= 1; 
                /*
                * ->| Se registran los nuevos Celos
                */
                $celoNuevo = new \App\Models\sgcelo;

                    $celoNuevo->id_serie    = $id_serie;
                    $celoNuevo->serie       = $request->serie;
                    $celoNuevo->fechr       = $request->fregistro;
                    $celoNuevo->dias        = $request->ier;
                    $celoNuevo->resp        = $request->resp;
                    $celoNuevo->fecestprocel  = $request->fproxcelo;
                    $celoNuevo->intdiaabi     = $request->ida;
                    $celoNuevo->estemporada = $estemporada;
                    $celoNuevo->tempid      = $id;
                    $celoNuevo->id_ciclo = $id_ciclo;
                    $celoNuevo->id_finca = $id_finca;

                $celoNuevo-> save(); 
                /*
                * ->| Se registran los nuevos Celos en el historial. 
                */
                $historias = 0;

                $celoHistorial = new \App\Models\sghistcelo;

                    $celoHistorial->id_serie    = $id_serie;
                    $celoHistorial->serie       = $request->serie;
                    $celoHistorial->fechr   = $request->fregistro;
                    $celoHistorial->dias    = $request->ier;
                    $celoHistorial->resp    = $request->resp;
                    $celoHistorial->fecestprocel    = $request->fproxcelo;
                    $celoHistorial->intdiaabi       = $request->ida;
                    $celoHistorial->estemporada     = $estemporada;
                    $celoHistorial->tempid          = $id;
                    $celoHistorial->id_ciclo    = $id_ciclo;
                    $celoHistorial->nciclo      = $ciclo->ciclo;
                    $celoHistorial->historias   = $historias;

                $celoHistorial-> save(); 
                /*
                * Se cuentan la cantidad de celos por la fecha de registro.
                */
                $countcelo =  DB::table('sgcelos')
                    ->where([
                            ['fechr','=',$request->fregistro],
                            ['id_finca','=', $id_finca],
                            ['id_ciclo','=', $id_ciclo],
                            ])
                    ->count(); 

                $nrocelo = DB::table('sghistoricotemprepros')
                    ->where([
                            ['fecharegistro','=',$request->fregistro],
                            ['id_finca','=', $id_finca],
                            ['id_ciclo','=', $id_ciclo],
                            ])
                    ->update(['nrocelo'     =>$countcelo,
                              'updated_at'  =>$timesTamps  
                             ]);     
                /*
                * Actualiza el campo fecha del último celo. 
                */
                $ultimocelo = DB::table('sganims')
                    ->where([
                            ['id','=',$request->idserie],
                            ['id_finca','=', $id_finca],
                            ])
                    ->update(['fecuc'       =>$request->fregistro,
                              'updated_at'  =>$timesTamps  
                             ]); 

                #return back()->with('msj', 'Registro agregado satisfactoriamente');
                #return redirect()->route('ciclo.detalle',[$finca->id_finca, $temp_reprod->id, $ciclo->id_ciclo]);
                return redirect()->route('ciclo.detalle',[$id_finca,$id,$id_ciclo])->with('msj', 'Registro agregado satisfactoriamente');

        }
    }




    public function editar_celos($id_finca, $id, $id_ciclo, $id_serie, $id_celo)
    {

            $finca = \App\Models\sgfinca::findOrFail($id_finca);

            $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

            $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

            $celos = \App\Models\sgcelo::findOrFail($id_celo);	

            $series = \App\Models\sganim::findOrFail($celos->id_serie);

            $raza = \App\Models\sgraza::findOrFail($series->idraza);

            $usuario = \App\Models\User::all();

    		/*
            * Con esta consulta ubicamos el parametros días entre celo 
            */
            $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $finca->id_finca)->get();
            
            foreach ($pR as $key) {
            	//$dec = Días entre Celo
            	$dec = $key->diasentrecelo; 
            }
            $fechaHoy = Carbon::now()->format('Y-m-d');
            return view('reproduccion.editar_celo', get_defined_vars());
    }

    public function update_celos(Request $request, $id_finca, $id, $id_ciclo, $id_serie, $id_celo)
    {

        $timesTamps = Carbon::now()->toDateTimeString();
        //Valida que  las series sean requeridos y que no se repitan.
        $request->validate([

            'fregistro'=> [
                'required',
            ],
            'resp'=>[
                'required',
                ],

        ]);

        $estemporada = 1; //Proviene de una Temporada la actualizacion	

        $celosUpdate = \App\Models\sgcelo::findOrFail($id_celo);

        $fecha= $celosUpdate->fechr;

        $celosUpdate->fechr = $request->fregistro;
        $celosUpdate->dias = $request->ier;
        $celosUpdate->resp = $request->resp;
        $celosUpdate->fecestprocel  = $request->fproxcelo;
        $celosUpdate->intdiaabi = $request->ida;
        $celosUpdate->estemporada = $estemporada;
        $celosUpdate->id_ciclo = $id_ciclo;
        $celosUpdate->id_finca = $id_finca;

        $celosUpdate-> save(); 

        $celoHistUpdate = \App\Models\sghistcelo::findOrFail($id_celo);

        $celoHistUpdate->fechr = $request->fregistro;
        $celoHistUpdate->dias = $request->ier;
        $celoHistUpdate->resp = $request->resp;
        $celoHistUpdate->fecestprocel  = $request->fproxcelo;
        $celoHistUpdate->intdiaabi = $request->ida;
        $celoHistUpdate->estemporada = $estemporada;
        $celoHistUpdate->id_ciclo = $id_ciclo;

        $celoHistUpdate-> save(); 

        /*
        * Se cuentan la cantidad de celos por la fecha de registro.
        */
        $countcelo =  DB::table('sgcelos')
            ->where('fechr','=',$fecha)
            ->where('id_finca','=', $id_finca)
            ->where('id_ciclo','=', $id_ciclo)
            ->count(); 

        $nroceloantes = DB::table('sghistoricotemprepros')
            ->where('fecharegistro','=',$fecha)
            ->where('id_finca','=', $id_finca)
            ->where('id_ciclo','=', $id_ciclo)
            ->update(['nrocelo'=>$countcelo,
                      'updated_at'=>$timesTamps  
                     ]);          

        $countceloahora =  DB::table('sgcelos')
            ->where('fechr','=',$request->fregistro)
            ->where('id_finca','=', $id_finca)
            ->where('id_ciclo','=', $id_ciclo)
            ->count();         

        $nrocelo = DB::table('sghistoricotemprepros')
            ->where('fecharegistro','=',$request->fregistro)
            ->where('id_finca','=', $id_finca)
            ->where('id_ciclo','=', $id_ciclo)
            ->update(['nrocelo'=>$countceloahora,
                     'updated_at'=>$timesTamps
                     ]);  
        /*
        * Actualiza el campo fecha del último celo. 
        */
        $ultimocelo = DB::table('sganims')
            ->where('id','=',$request->idserie)
            ->where('id_finca','=', $id_finca)
            ->update(['fecuc'=>$request->fregistro,
                      'updated_at'=>$timesTamps
                     ]);  

        #return back()->with('msj', 'Registro actualizado satisfactoriamente');
        return redirect()->route('ciclo.detalle',[$id_finca,$id,$id_ciclo])->with('msj', 'Registro actualizado satisfactoriamente');
    }

    
    public function eliminar_celo($id_finca, $id, $id_ciclo, $id_serie, $id_celo)
    {

        $series = \App\Models\sganim::findOrFail($id_serie);

        $timesTamps = Carbon::now()->toDateTimeString();

        $celoEliminar = \App\Models\sgcelo::findOrFail($id_celo);
        $celoHistEliminar = \App\Models\sghistcelo::findOrFail($id_celo);

        $fecha= $celoEliminar->fechr;    
        
        try {
            $celoEliminar->delete();
            $celoHistEliminar->delete();
             /*
            * Se cuentan la cantidad de celos por la fecha de registro.
            */
             $countcelo =  DB::table('sgcelos')
                 ->where([
                         ['fechr','=',$fecha],
                         ['id_finca','=', $id_finca],
                         ['id_ciclo','=', $id_ciclo],
                         ])
                 ->count(); 

             $nrocelo = DB::table('sghistoricotemprepros')
                 ->where([
                         ['fecharegistro','=',$fecha],
                         ['id_finca','=', $id_finca],
                         ['id_ciclo','=', $id_ciclo],
                         ])
                 ->update(['nrocelo'=>$countcelo,
                           'updated_at'=>$timesTamps 
                          ]);     

             $ultimafechacelo = DB::table('sgcelos')
                 ->select(DB::raw('MAX(fechr) as ultfechacelo'))
                 ->where([
                         ['id_serie',$id_serie],
                         ['id_finca',$id_finca],
                         ])
                 ->get();
			/*
			*->| Comprueba el ultimo celo y actualiza el campo Fecha ultimo celo en la tabla sganims.  
			*/	
			foreach ($ultimafechacelo as $key) {
             $ultfechacelo = $key->ultfechacelo;
         }	

         $ultimocelo = DB::table('sganims')
             ->where([
                     ['id','=',$id_serie],
                     ['id_finca','=', $id_finca],
                     ])
             ->update(['fecuc'       =>$ultfechacelo,
                       'updated_at' =>$timesTamps
                      ]);	

         return back()->with('mensaje', 'ok');     

         }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }

    }
    /*
    *--> Registros de Servicios
    */  
    public function servicio(Request $request, $id_finca, $id, $id_ciclo, $id_serie)
    {

  		//Se busca la finca por su id - Segun modelo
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

        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

		//Muestra todos los lotes de Temporada
        $lote = \App\Models\sglote::where('id_finca', '=', $id_finca)
        ->where('tipo', '=', "Temporada")->get();

        $sublote = DB::table('sgsublotes')->where('sgsublotes.id_finca','=',$id_finca)
        ->join('sglotes', 'sglotes.nombre_lote', '=', 'sgsublotes.nombre_lote')
        ->get();

        $usuario = \App\Models\User::all();


        $tipomonta = \App\Models\sgtipomonta::get();

        $status=1;

        $tipologia = DB::table('sgtipologias')
            ->select(DB::raw('MAX(peso) as pesomax'))
            ->where('id_especie', $especie_finca)
            ->get(); 

        foreach ($tipologia as $key) 
        {
           $pesotipo = $key->pesomax; 	
        }	 

        $series = \App\Models\sganim::findOrFail($id_serie);

        //*************************************************
	        //Se calcula con la herramienta carbon la edad
        $year = Carbon::parse($series->fnac)->diffInYears(Carbon::now());
	        //Se multiplica los años obtendios por 12 para saber los meses de la cantidad de años.
        $dt = $year*12;
	        //se restan los meses para obtener los meses transcurridos. 
        $months = Carbon::parse($series->fnac)->diffInMonths(Carbon::now()) - $dt;
	        // se pasa a la variable edad, para guardar junto a la información que proviene del form.
        $edad = $year."-".$months;
		    //*************************************************

        $condicorpo = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

        $raza = \App\Models\sgraza::findOrFail($series->idraza);

        $servicio = \App\Models\sgserv::where('sgservs.id_serie','=',$id_serie)
                   ->select('sgservs.id','sgservs.serie', 'sgservs.fecha', 'sgservs.toro', 'sgservs.paju','sgservs.snro','sgservs.edad','sgservs.peso','sgservs.nomi','sgtipologias.nomenclatura','sgservs.cant_paju','sgservs.iatf')
                   ->join('sgtipologias','sgtipologias.id_tipologia','=','sgservs.id_tipologia')
                   ->where('sgservs.id_ciclo','=',$id_ciclo)
                   ->where('sgservs.id_finca','=',$id_finca)
                   ->orderBy('fecha', 'DESC')
                   ->paginate(5);

        $parto = \App\Models\sgparto::where('id_serie','=',$id_serie)
                   ->where('id_ciclo','=',$id_ciclo)
                   ->where('id_finca','=',$id_finca)->get();

        $prenhez = \App\Models\sgprenhez::where('id_serie','=',$id_serie)
                   ->where('id_ciclo','=',$id_ciclo)
                   ->where('id_finca','=',$id_finca)->get();

        $pajuela = \App\Models\sgpaju::where('cant', '>', 0)->get();

        $serietoro = \App\Models\sganim::where('id_finca', '=', $finca->id_finca)
                ->where('pesoactual','>=',$pesotipo)
	            ->where('sexo','=',1) //Sexo macho
	            ->where('destatado','=',1) //Que se encuentre destetado
	            ->where('status','=',$status)->get();

             /*
            *-> Aquí colocamos un procedimiento que busque un celo registrado menos de un día
            para que pueda registrar el servicio. Sino se envía un mensaje informando que se
            debe registrar primero un celo y luego hacer el servicio
            */

            #0.- Buscamos el último Celo.
            $fechaUltimoCelo = DB::table('sgcelos')
                  ->select(DB::raw('MAX(fechr) as fecUltimoCelo'))
                  ->where('id_finca', '=',$id_finca)
                  ->where('id_ciclo','=',$id_ciclo)
                  ->where('id_serie','=',$id_serie)
                  ->get();  

            foreach ($fechaUltimoCelo as $key) {
                $fechaUltimoCelo = $key->fecUltimoCelo; 
            }

            if (!($fechaUltimoCelo==null) ) {
                #Si existe una ultima fecha de celos 
                #Calculamos con la fecha y ahora la diferencia
                $ahora = Carbon::now()->subDay(1);
                #1.- Aqui obtenemos la comparación de la fecha del ultimo celo. 
                $diferenciaFecha = Carbon::parse($fechaUltimoCelo)->diffInHours($ahora);
            } else {
                #Si no existe la fecha de ultimo celo, entonces la diferencia de horas
                # es 0.
                $diferenciaFecha= 0;
            }
                 
            //return $diferenciaFecha; 
            #2.- Aquí validamos que la fecha obtenida no sea mayor a un año para poder realizar el servicio.
            # HARDCODE
            /*
            if ( ($diferenciaFecha>0) and ($diferenciaFecha<=8760)) {
                #Si existe un servicio registrado se procede a realizar el registro del servicio
                # $fechaHoy = Carbon::now()->format('Y-m-d');
            } 
            */

            $fechaHoy = Carbon::now()->format('Y-m-d');
            return view('reproduccion.formulario_servicio', get_defined_vars());
            
            /*
            else {
                #Retornamos el mensaje informativo y lo enviamos a la vista 
                return back()->with('celos', 'noregistro');
            } 
            */       
    }

    public function crear_servicio(Request $request, $id_finca, $id, $id_ciclo, $id_serie)
    {

       
	    $timesTamps = Carbon::now()->toDateTimeString();
        //Valida que el serial provenga de una Serie Padrote o Pajuela.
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

        $pR = DB::table('sgparametros_reproduccion_animals')
                ->where([
                        ['id_finca',$id_finca],
                        ])
                ->first();

        $arrPajuela = (!is_null($request->paju)) ? explode('|',$request->paju) : null ;
    
        $countElem = count($arrPajuela);

        $sexada = ($countElem>1) ? 1 : 0 ;
        $seriePaj = trim($arrPajuela[0]);
        $seriePajSex = ($countElem>1) ? trim($arrPajuela[0]).' - SEX' : trim($arrPajuela[0]) ;

        
        if ($request->serie_macho=="0") {
            $seriepadre=$request->seriepadre;
            $codpajuela=null;            
        }

        if ($request->serie_macho=="1") {
            $codpajuela = $seriePajSex;
            $seriepadre=null;
        }

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        $series = \App\Models\sganim::findOrFail($id_serie);

        $tipologia = \App\Models\sgtipologia::findOrFail($series->id_tipologia);

        # Identifica si el registro proviene de una temporada
        # 0 = Registro no es de temporada / 1 = Registro es de una temporada
        
        $estemporada= 1; 


        if ($request->serie_macho=="1") {

            $request->validate([
                'paju'      => ['required',],
                'cantpaju'  => ['required',],
                'resp'      => ['required',],
                'fregistro' => ['required',],
            ]);      	   
        } else {
            $request->validate([
                'seriepadre'=> ['required',],
                'fregistro' => ['required',],
            ]);
        }

        $ultimoCelo = DB::table('sgcelos')
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie',$id_serie],
                    ])
            ->orderBy('fechr','DESC')
            ->first();

        # Validar si existe el celo y coincide conn la fecha de registro
        $existeCelo = DB::table('sgcelos')
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie',$id_serie],
                    ])
            ->whereDate('fechr',$request->fregistro)
            ->get();
            
        if(! $existeCelo->count()>0){

            #Se ubica su tipología, ya que nos indicará si está preñada. 
            $tipoActualSerie = $series->id_tipologia; 

            $seriesPrenada = DB::table('sgtipologias')
                ->where([
                        ['id_especie',  $especie_finca],
                        ['prenada','=',1],
                        ['id_tipologia','=',$tipoActualSerie],
                        ])
                ->get();

            $cont = $seriesPrenada->count();

            if ($cont>0) {
                # Si esta preñada, entonces enviamos un mensaje informativo, no se puede registrar celo a una serie preñada.
                return back()->with('celos','prenada');
            }

            $ultParto = DB::table('sgpartos')
                ->where([
                        ['id_finca',$id_finca],
                        ['id_serie',$id_serie],
                        ])
                ->orderBy('fecpar','DESC')
                ->first();

            $ida = Carbon::parse($ultParto->fecpar)->diffInDays($request->fregistro);
            $fproxcelo = Carbon::parse($request->fregistro)->addDays($pR->diasentrecelo)->format('Y-m-d');
            
            $celoNuevo = new \App\Models\sgcelo;

                $celoNuevo->id_serie    = $id_serie;
                $celoNuevo->serie       = $request->serie;
                $celoNuevo->fechr       = $request->fregistro;
                $celoNuevo->dias        = $request->ier;
                $celoNuevo->resp        = $request->resp;
                $celoNuevo->fecestprocel  = $fproxcelo;
                $celoNuevo->intdiaabi     = $ida;
                $celoNuevo->estemporada = $estemporada;
                $celoNuevo->tempid      = $id;
                $celoNuevo->id_ciclo    = $id_ciclo;
                $celoNuevo->id_finca    = $id_finca;

            $celoNuevo-> save(); 
                
            $historias = 0;

            $celoHistorial = new \App\Models\sghistcelo;

                $celoHistorial->id_serie    = $id_serie;
                $celoHistorial->serie       = $request->serie;
                $celoHistorial->fechr       = $request->fregistro;
                $celoHistorial->dias        = $request->ier;
                $celoHistorial->resp        = $request->resp;
                $celoHistorial->fecestprocel    = $fproxcelo;
                $celoHistorial->intdiaabi       = $ida;
                $celoHistorial->estemporada     = $estemporada;
                $celoHistorial->id_ciclo        = $id_ciclo;
                $celoHistorial->tempid          = $id;
                $celoHistorial->nciclo          = $ciclo->ciclo;
                $celoHistorial->historias       = $historias;

            $celoHistorial-> save(); 
                
            $countcelo =  DB::table('sgcelos')
                ->where([
                        ['fechr','=',$request->fregistro],
                        ['id_finca','=', $id_finca],
                        ['id_ciclo','=', $id_ciclo],
                        ])
                ->count(); 

            $nrocelo = DB::table('sghistoricotemprepros')
                ->where([
                        ['fecharegistro','=',$request->fregistro],
                        ['id_finca','=', $id_finca],
                        ['id_ciclo','=', $id_ciclo],
                        ])
                ->update(['nrocelo'     =>$countcelo,
                            'updated_at'  =>$timesTamps  
                            ]);     
                
            $ultimocelo = DB::table('sganims')
                ->where([
                        ['id','=',$id_serie],
                        ['id_finca','=', $id_finca],
                        ])
                ->update(['fecuc'       =>$request->fregistro,
                          'updated_at'  =>$timesTamps  
                            ]);     
        }

        # Con el Id de la serie, buscamos su ultimo servicio.
        $lastService = DB::table('sgservs')
            ->select(DB::raw('MAX(fecha) as ultservicio'))
                ->where([
                        ['id_serie', '=', $id_serie],
                        ['id_finca','=',$id_finca],
                        ])
                ->get();

        foreach ($lastService as $key) {
            $ultServ = $key->ultservicio;
        }


        # Calculamos el tiempo  y actualizamos el tiempo de servicio.
        $fechaServida = Carbon::parse($request->fregistro)->diffInDays($ultServ);

        if ( !is_null($ultServ) or !(empty($ultServ)) ) {
            
            $service = DB::table('sgservs')
                ->where([
                        ['id_serie', '=', $id_serie],
                        ['id_finca','=',$id_finca],
                        ])
                ->whereDate('fecha',$ultServ)
                ->update(['serv_time' => $fechaServida,
                          'updated_at'=>$timesTamps  
                         ]);    
        }

        $snro = DB::table('sgservs')
                ->select(DB::raw('MAX(snro) as snro'))
                ->where([
                        ['id_serie', '=', $id_serie],
                        ['id_finca','=',$id_finca],
                        ['id_ciclo','=',$id_ciclo],
                        ])
                ->get();

        foreach ($snro as $key) {
            $numeroServicio = $key->snro;
        }

        $numeroServicio = $numeroServicio + 1;
        
        # Mensaje de Validación para registro de servicios si el número snro es mayor 2

        if($numeroServicio>2)
        {
            return back()->with('servicio','snro');
        }

		# ->| Se registran los nuevos Celos



        $servicioNuevo = new \App\Models\sgserv;

            $servicioNuevo->id_serie    = $id_serie;
            $servicioNuevo->serie       = $request->serie;
            $servicioNuevo->fecha   = $request->fregistro;
            $servicioNuevo->toro    = $seriepadre;
            $servicioNuevo->paju    = $codpajuela;
            $servicioNuevo->espajuela   = $request->serie_macho;
            $servicioNuevo->marca       = null; 
            $servicioNuevo->snro    = $numeroServicio;
            $servicioNuevo->nomi    = $request->resp;
            $servicioNuevo->iers    = $request->ier;
            $servicioNuevo->edad    = $request->edad;
            $servicioNuevo->peso    = $request->pesoactual;
            $servicioNuevo->id_ciclo    = $id_ciclo;
            $servicioNuevo->id_finca    = $id_finca;
            $servicioNuevo->tempid      = $id;     
            $servicioNuevo->iatf        = $request->iatf;
            $servicioNuevo->id_tipologia    = $series->id_tipologia;
            $servicioNuevo->cant_paju   = $request->cantpaju; 

            $servicioNuevo->serv_time   = null; 
            $servicioNuevo->estemporada = $estemporada;

        $servicioNuevo-> save(); 
        /*
		* ->| Se registran los nuevos servicios en el historial. 
		*/
		$historias = 0;

        $servicioHistorial = new \App\Models\sgserv_historico;

            $servicioHistorial->id_serie    = $id_serie;
            $servicioHistorial->serie       = $request->serie;
            $servicioHistorial->fecha       = $request->fregistro;
            $servicioHistorial->toro        = $seriepadre;
            $servicioHistorial->paju        = $codpajuela;
            $servicioHistorial->espajuela   = $request->serie_macho;
            $servicioHistorial->marca       = null;
            $servicioHistorial->snro        = $numeroServicio;
            $servicioHistorial->nomi    = $request->resp;
            $servicioHistorial->iers    = $request->ier;
            $servicioHistorial->edad    = $request->edad;
            $servicioHistorial->peso    = $request->pesoactual;
            $servicioHistorial->id_ciclo    = $id_ciclo;
            $servicioHistorial->id_finca    = $id_finca;
            $servicioHistorial->iatf        = $request->iatf;

            $servicioHistorial->id_tipologia    = $series->id_tipologia;
            $servicioHistorial->historias       = $historias;
            $servicioHistorial->nciclo      = $ciclo->ciclo;
            $servicioHistorial->tempid      = $id;
            $servicioHistorial->cant_paju   = $request->cantpaju; 
            $servicioHistorial->estemporada = $estemporada;
        
        $servicioHistorial-> save(); 

    	/*
        * Se cuentan la cantidad de servicios por la fecha de registro.
        */
        $countserv =  DB::table('sgservs')
            ->where([
                    ['fecha','=',$request->fregistro],
                    ['id_finca','=', $id_finca],
                    ['id_ciclo','=', $id_ciclo],
                    ])
            ->count(); 

        $nroservicio = DB::table('sghistoricotemprepros')
            ->where([
                    ['fecharegistro','=',$request->fecharegistro],
                    ['id_finca','=', $id_finca],
                    ['id_ciclo','=', $id_ciclo],    
                    ])
            ->update(['nroservicio' =>$countserv,
                      'updated_at'  =>$timesTamps 
                     ]);     
        /*
        * Actualiza el campo fecha del último servicio. 
        */
        $ultimoServicio = DB::table('sganims')
            ->where([
                    ['id','=',$id_serie],
                    ['id_finca','=', $id_finca],
                    ])
            ->update(['fecus'   =>$request->fregistro,
                      'nservi'  =>$numeroServicio,
                      'updated_at'  =>$timesTamps
                     ]); 

        if ($request->serie_macho=="1") {
   
	    	$cantdispaju = DB::table('sgpajus')
                ->select('cant','mini','maxi')
                ->where([
                        ['serie','=',$seriePaj],
                        ['id_finca','=', $id_finca],
                        ['sexada',$sexada],
                        ])
                ->get();

            foreach ($cantdispaju as $item) {
                $disponible  = (int) $item->cant;
                $cantSalida  = (int) $item->maxi;
            }

            $canttotal     = $disponible - $request->cantpaju;
            $cant_salida   = $cantSalida + $request->cantpaju;   
        
            # Actualiza el campo cant de pajuela con la variable $canttotal
            $cantpajuela = DB::table('sgpajus')
                ->where([
                        ['serie','=',$seriePaj],
                        ['id_finca','=', $id_finca],
                        ['sexada',$sexada],
                        ])
                ->update([
                        'cant'  => $canttotal,
                        'maxi'  => $cant_salida,
                        'updated_at'=>$timesTamps    
                        ]);
        } 
        
        $obsersalida = 'Salida automatica por registro de servicio'; # Hardcode
        $motivosalida = 'INS';
        # Creamos el registro de salida.
        $salidaNueva = new \App\Models\sghistsalidapaju;

            $salidaNueva->serie     = $seriePaj;
            $salidaNueva->cant      = $request->cantpaju;
            $salidaNueva->fechs     = $request->fregistro;
            $salidaNueva->procede   = $finca->nombre;
            $salidaNueva->destino   = $finca->nombre;
            $salidaNueva->obser     = $obsersalida;
            $salidaNueva->motivo    = $motivosalida;
            $salidaNueva->sexada    = $sexada;
            $salidaNueva->id_finca  = $id_finca;

        $salidaNueva-> save();     

        # Actualizamos a tabla mvmadres   
        
        #Buscamos el Numero de parto que tiene la serie
        $nroParto = DB:: table('sgpartos')
            ->where([
                    ['id_finca','=',$id_finca],
                    ['id_serie','=',$id_serie],
                    ])
            ->get();

        #Buscamos el Numero de abortos que tiene la serie
        $nroAborto = DB:: table('sgabors')
            ->where([
                    ['id_finca','=',$id_finca],
                    ['id_serie','=',$id_serie],
                    ])
            ->get();

        #Buscamos el Numero de abortos que tiene la serie
        $nroServicios = DB:: table('sgservs')
        ->where([
                ['id_finca','=',$id_finca],
                ['id_serie','=',$id_serie],
                ])
        ->get();        

        $npartos    = $nroParto->count(); 
        $nabortos   = $nroAborto->count();
        $nservicios = $nroServicios->count(); 
        /*
        * Actualizamos la tabla mvmadres
        */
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

        if ($buscaMvMadre->count()>0) {
                # Si existe, actualizamos los registros 
            try{
                //$prenezNueva-> save();
                $updateMvMadre = DB::table('sgmvmadres')
                    ->where('id_serie','=',$idmadre)
                    ->update(['fnac'        =>$series->fnac,
                             'tipologia'    =>$series->tipo,
                             'id_tipologia' =>$tipologia->id_tipologia,
                             'npartos'      =>$npartos,
                             'nabortos'     =>$nabortos,
                             'nservicios'   =>$nservicios,
                             'lote'         =>$series->lote,
                             'observacion'  =>$series->observa,
                             'faproxparto'  =>$request->faproparto,
                             'IDA'          =>$request->ida,
                             'fepre'        =>$request->festipre,
                             'fecs'         =>$fecsistema,
                             'fecup'        =>$request->fecharegistro,
                             'vaquera'      =>null,    
                             'id_finca'     =>$id_finca,
                             'updated_at'   =>$timesTamps
                             ]); 

            }catch (\Illuminate\Database\QueryException $e){
                return back()->with('mensaje', 'error');
            }       
        } else {

            $mvMadreNueva = new \App\Models\sgmvmadre;

                $mvMadreNueva->id_serie     = $id_serie;
                $mvMadreNueva->codmadre     = $series->serie;
                $mvMadreNueva->fnac         = $series->fnac;
                $mvMadreNueva->tipologia    = $series->tipo;
                $mvMadreNueva->id_tipologia = $tipologia->id_tipologia;
                $mvMadreNueva->npartos      = $request->nroparto;
                $mvMadreNueva->nabortos     = $request->nroaborto;
                $mvMadreNueva->nservicios   = $nservicios;
                $mvMadreNueva->lote         = $series->lote;
                $mvMadreNueva->observacion  = $series->observa;
                $mvMadreNueva->faproxparto  = $request->faproparto;
                $mvMadreNueva->IDA          = $request->ida;
                $mvMadreNueva->fepre        = $request->festipre;
                $mvMadreNueva->fecs         = $fecsistema;
                $mvMadreNueva->fecup        = $request->fecharegistro;
                $mvMadreNueva->vaquera      = null;
                $mvMadreNueva->id_finca     = $id_finca;

            $mvMadreNueva->save();  
        }


        #return back()->with('msj', 'Registro agregado satisfactoriamente');
        return redirect()->route('ciclo.detalle',[$id_finca,$id,$id_ciclo])->with('msj', 'Registro agregado satisfactoriamente');

    }

    public function editar_servicio($id_finca, $id, $id_ciclo, $id_serie, $id_servicio)
    {

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        $servicio = \App\Models\sgserv::findOrFail($id_servicio);	

        $series = \App\Models\sganim::findOrFail($servicio->id_serie);

        $raza = \App\Models\sgraza::findOrFail($series->idraza);

        $tipologia = \App\Models\sgtipologia::findOrFail($servicio->id_tipologia);

        $usuario = \App\Models\User::all();

        $condicorpo = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

		#Se calcula con la herramienta carbon la edad
        $year = Carbon::parse($series->fnac)->diffInYears(Carbon::now());
    		        //Se multiplica los años obtendios por 12 para saber los meses de la cantidad de años.
        $dt = $year*12;
    		        //se restan los meses para obtener los meses transcurridos. 
        $months = Carbon::parse($series->fnac)->diffInMonths(Carbon::now()) - $dt;
    		        // se pasa a la variable edad, para guardar junto a la información que proviene del form.
        $edad = $year."-".$months;
    		    //*************************************************
        $status = 1; 

        $serietoro = \App\Models\sganim::where('id_finca', '=', $finca->id_finca)
                ->where('codpadre','<>',Null)
	            ->where('id_tipologia','=',18) //hardcod
	            ->where('status','=',$status)->get();	    

        $pajuela = \App\Models\sgpaju::where('cant', '>', 0)->get();
        
        $fechaHoy = Carbon::now()->format('Y-m-d');

        return view('reproduccion.editar_servicio', get_defined_vars());
    }

    public function update_servicio(Request $request, $id_finca, $id, $id_ciclo, $id_serie, $id_servicio)
    {

        $timesTamps = Carbon::now()->toDateTimeString();
        #Valida que el serial provenga de una Serie Toro o Pajuela.
        $seriepadre = ($request->serie_macho=="1")?($seriepadre=null):($seriepadre=$request->seriepadre);

        $codpajuela = ($request->serie_macho=="0")?($codpajuela=null):($codpajuela = $request->paju);

        if ($request->serie_macho=="1") {

            $request->validate([
                  'paju'        => ['required',],
                  'cantpaju'    => ['required',],
                  'resp'        => ['required',],
                  'fregistro'   => ['required',],
            ]);
        } else {
            $request->validate([
                'seriepadre'    => ['required',],
                'fregistro'     => ['required',],
            ]);
        }

 		$estemporada = 1; //Proviene de una Temporada la actualizacion	

        $servicioUpdate = \App\Models\sgserv::findOrFail($id_servicio);


            $cantPajuelaUsada = $servicioUpdate->cant_paju; 
            $pajuelaActual    = $servicioUpdate->paju; 

            $fecha = $servicioUpdate->fecha; 

            $servicioUpdate->fecha  = $request->fregistro;
            $servicioUpdate->toro   = $seriepadre;
            $servicioUpdate->paju   = $codpajuela;
            $servicioUpdate->espajuela  = $request->serie_macho;
            $servicioUpdate->marca      = $request->marca; //Este campo no existe
    	       // $servicioUpdate->snro  = $numeroServicio;
            $servicioUpdate->nomi = $request->resp;
            $servicioUpdate->iers = $request->ier;
            $servicioUpdate->edad = $request->edad;
            $servicioUpdate->peso = $request->pesoactual;
            
            $servicioUpdate->iatf = $request->iatf;

            $servicioUpdate->cant_paju = $request->cantpaju;
            $servicioUpdate->estemporada = $estemporada;

        $servicioUpdate-> save(); 

        $servicioHistUpdate = DB::table('sgserv_historicos')
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie',$servicioUpdate->id_serie],
                    ['fecha','=',$servicioUpdate->fecha],
                    ])
            ->update([
                      'fecha'   =>$request->fregistro,
                      'toro'    =>$seriepadre,
                      'paju'    =>$codpajuela,
                      'espajuela'=>$request->serie_macho,
                      'marca'   =>$request->marca,
                      'nomi'    =>$request->resp,
                      'iers'    =>$request->ier,
                      'edad'    =>$request->edad,
                      'peso'    =>$request->pesoactual,
                      'iatf'    =>$request->iatf,
                      'cant_paju'   =>$request->cantpaju,
                      'estemporada' =>$estemporada
                     ]);

        /*
        * Se cuentan la cantidad de servicios por la fecha de registro.
          */  
        $countserv =  DB::table('sgservs')
                ->where([
                        ['id_finca','=', $id_finca],
                        ['id_ciclo','=', $id_ciclo],
                        ])
                ->whereDate('fecha','=',$fecha)
                ->count(); 

        $nroservicioantes = DB::table('sghistoricotemprepros')
                ->whereDate('fecharegistro','=',$fecha)
                ->where([
                        ['id_finca','=', $id_finca],
                        ['id_ciclo','=', $id_ciclo],
                        ])  
                ->update(['nroservicio'=>$countserv,
                          'updated_at' =>$timesTamps 
                         ]);          
      
        $countservahora =  DB::table('sgservs')
                ->whereDate('fecha','=',$request->fregistro)
                ->where([
                        ['id_finca','=', $id_finca],
                        ['id_ciclo','=', $id_ciclo],
                        ])
                ->count();                     

        $nroservicio = DB::table('sghistoricotemprepros')
                ->whereDate('fecharegistro','=',$request->fregistro)
                ->where([
                        ['id_finca','=', $id_finca],
                        ['id_ciclo','=', $id_ciclo],
                        ])
                ->update(['nroservicio'=>$countservahora,
                          'updated_at' =>$timesTamps 
                         ]);

        /*
        * Actualiza el campo fecha del último servicio y nro_monta.
        * Ya que un servicio es una monta 
        */
        $ultimoservicio = DB::table('sganims')
                ->where([
                        ['id','=',$request->id_serie],
                        ['id_finca','=', $id_finca],
                        ])
                ->update(['fecus'      =>$request->fregistro,
                          'nservi'     =>$countservahora,
                          'updated_at' =>$timesTamps
                         ]);  


        if ($request->cantpaju > 0) {
            /*
	    	*-> Calculamos la cantidad disponible de pajuela
	    	*/
	    	$cantdispaju = DB::table('sgpajus')
                ->select('cant','mini','maxi')
                ->where([
                        ['serie','=',$request->paju],
                        ['id_finca','=', $id_finca],
                        ])
                ->get();

            foreach ($cantdispaju as $item) {
                $disponible  = (int) $item->cant; 
                $cantEntrada = (int) $item->mini;
                $cantSalida  = (int) $item->maxi;
            }

      
            if( ($request->paju==$pajuelaActual) && ($request->cantpaju==$cantPajuelaUsada) ) {
                
                $canttotal   = $disponible; 
                $cant_salida = $cantSalida;  

            }

            if( ($pajuelaActual==$request->paju) && ($request->cantpaju<$cantPajuelaUsada) ) {

                $cantActualizada =  $cantPajuelaUsada - $request->cantpaju;
                #Entrada
                $canttotal       = $disponible + $cantActualizada; 
                $cant_salida     = $cantSalida - $cantActualizada; 
            }

            if( ($pajuelaActual==$request->paju) && ($request->cantpaju>$cantPajuelaUsada) ) {


                $cantActualizada =  $request->cantpaju - $cantPajuelaUsada;
                $canttotal       = $disponible - $cantActualizada; 
                $cant_salida     = $cantSalida + $cantActualizada; 
            }

            if( ($pajuelaActual<>$request->paju) && ($request->cantpaju<$cantPajuelaUsada) || ($request->cantpaju>=$cantPajuelaUsada)) {

                $cantActualizada =  $request->cantpaju;
                $canttotal     = $disponible - $cantActualizada; 
                $cant_salida   = $cantSalida + $cantActualizada; 

            }

            # Actualizamos la pajuela actual
            if( ($pajuelaActual<>$request->paju) ) {

                # Actualizamos la pajuela anterior sumando la disponibilidad y restando la salida

                $cantDispaju = DB::table('sgpajus')
                    ->select('cant','mini','maxi')
                    ->where([
                            ['serie','=',$pajuelaActual],
                            ['id_finca','=', $id_finca],
                            ])
                    ->get();

                foreach ($cantDispaju as $item) {
                    $disponible  = (int) $item->cant; 
                    $cantEntrada = (int) $item->mini;
                    $cantSalida  = (int) $item->maxi;
                }

                $salidaPaju     = $cantSalida - $request->cantpaju;
                $disponiblePaju = $disponible + $request->cantpaju;

                $antPajuela = DB::table('sgpajus')
                    ->where([
                            ['serie','=',$pajuelaActual],
                            ['id_finca','=', $id_finca],
                            ])
                    ->update(['cant' => $disponiblePaju,
                              'maxi' => $salidaPaju,
                              'updated_at'=>$timesTamps
                             ]);   
            }
        
	        # Actualiza el campo cant de pajuela con la variable $canttotal
	              
	        $cantpajuela = DB::table('sgpajus')
                ->where([
                        ['serie','=',$request->paju],
                        ['id_finca','=', $id_finca],
                        ])
                ->update(['cant' => $canttotal,
                          'maxi' => $cant_salida,
                          'updated_at'=>$timesTamps
                         ]);                        
        }                        

        #return back()->with('msj', 'Registro actualizado satisfactoriamente');
        return redirect()->route('ciclo.detalle',[$id_finca,$id,$id_ciclo])->with('msj', 'Registro actualizado satisfactoriamente');
    }

    public function eliminar_servicio($id_finca, $id, $id_ciclo, $id_serie, $id_servicio)
    {

       $timesTamps = Carbon::now()->toDateTimeString();

       $series = \App\Models\sganim::findOrFail($id_serie);

       $servicioEliminar = \App\Models\sgserv::findOrFail($id_servicio);
       #$servicioHistEliminar = \App\Models\sgserv_historico::findOrFail($id_servicio);

       $fecha = $servicioEliminar->fecha; 

       # Obtenemos la pajuela y la canidad usada
       $pajUsada     =  $servicioEliminar->paju;
       $cantDevolver = $servicioEliminar->cant_paju;

       $cantdispaju = DB::table('sgpajus')
            ->select('cant','mini','maxi')
            ->where([
                    ['serie','=',$pajUsada],
                    ['id_finca','=', $id_finca],
                    ])
            ->get();

        foreach ($cantdispaju as $item) {
              $disponible  = (int) $item->cant; 
              $cantSalida  = (int) $item->maxi;
        }

       $canttotal     = $disponible + $cantDevolver; 
       $cant_salida   = $cantSalida - $cantDevolver; 


       try {

        $servicioEliminar->delete();
        
        $servicioHistEliminar = DB::table('sgserv_historicos')
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie',$servicioEliminar->id_serie],
                    ['fecha','=',$servicioEliminar->fecha],
                    ])
            ->delete();

        /*
        * Se cuentan la cantidad de servcios por la fecha de registro.
        */
        $countserv =  DB::table('sgservs')
            ->whereDate('fecha','=',$fecha)
            ->where([
                    ['id_finca','=', $id_finca],
                    ['id_ciclo','=', $id_ciclo],
                    ])
            ->count(); 

        $nroservicio = DB::table('sghistoricotemprepros')
            ->whereDate('fecharegistro','=',$fecha)
            ->where([
                    ['id_finca','=', $id_finca],
                    ['id_ciclo','=', $id_ciclo],
                    ])
            ->update(['nroservicio'=>$countserv,
                      'updated_at' =>$timesTamps 
                     ]); 	
            
        $ultimafechaservicio = DB::table('sgservs')
            ->select(DB::raw('MAX(fecha) as ultservicio'))
            ->where([
                    ['id_finca','=',$id_finca],
                    ['serie', '=', $series->serie],
                    ])
            ->get();
			/*
			*->| Comprueba el ultimo celo y actualiza el campo Fecha ultimo celo en la tabla sganims.  
			*/	
		foreach ($ultimafechaservicio as $key) {
             $ultfechaservicio = $key->ultservicio;
        }	


        $cantpajuela = DB::table('sgpajus')
                ->where([
                        ['serie','=',$pajUsada],
                        ['id_finca','=', $id_finca],
                        ])
                ->update(['cant' => $canttotal,
                          'maxi' => $cant_salida,
                          'updated_at'=>$timesTamps
                         ]);                   

        $ultimoserv = DB::table('sganims')
            ->where([
                    ['id','=',$id_serie],
                    ['id_finca','=', $id_finca],
                    ])
            ->update([
                     'fecus' =>$ultfechaservicio,
                     'nservi'=>$countserv,
                     'updated_at' => $timesTamps
                    ]);	

         return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
    } 
    /*
    *--> Registros de palpaciones
    */  

    public function palpacion(Request $request, $id_finca, $id, $id_ciclo, $id_serie)
    {
            //Se busca la finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

    		//Muestra todos los lotes de Temporada
        $lote = \App\Models\sglote::where('id_finca', '=', $id_finca)
         ->where('tipo', '=', "Temporada")->get();

        $sublote = DB::table('sgsublotes')->where('sgsublotes.id_finca','=',$id_finca)
            ->join('sglotes', 'sglotes.nombre_lote', '=', 'sgsublotes.nombre_lote')
            ->get();

        $usuario = \App\Models\User::all();

        $tipomonta = \App\Models\sgtipomonta::get();

        $status=1;

        $series = \App\Models\sganim::findOrFail($id_serie);

            //*************************************************
		        //Se calcula con la herramienta carbon la edad
        $year = Carbon::parse($series->fnac)->diffInYears(Carbon::now());
		        //Se multiplica los años obtendios por 12 para saber los meses de la cantidad de años.
        $dt = $year*12;
		        //se restan los meses para obtener los meses transcurridos. 
        $months = Carbon::parse($series->fnac)->diffInMonths(Carbon::now()) - $dt;
		        // se pasa a la variable edad, para guardar junto a la información que proviene del form.
        $edad = $year."-".$months;
		    //*************************************************

        $condicorpo = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

        $raza = \App\Models\sgraza::findOrFail($series->idraza);

        $servicio = \App\Models\sgserv::where('sgservs.id_serie','=',$id_serie)
            ->select('sgservs.id','sgservs.serie', 'sgservs.fecha', 'sgservs.toro', 'sgservs.paju','sgservs.snro','sgservs.edad','sgservs.peso','sgservs.nomi','sgtipologias.nomenclatura')
            ->join('sgtipologias','sgtipologias.id_tipologia','=','sgservs.id_tipologia')
            ->where('sgservs.id_ciclo','=',$id_ciclo)
            ->where('sgservs.id_finca','=',$id_finca)
            ->paginate(5);

        $palpacion = \App\Models\sgpalp::where('id_serie','=',$id_serie)
            ->join('sgdiagnosticpalpaciones','sgdiagnosticpalpaciones.id_diagnostico','=','sgpalps.id_diagnostico')
            ->where('sgpalps.id_ciclo','=',$id_ciclo)
            ->where('sgpalps.id_finca','=',$id_finca)
            ->orderBy('sgpalps.fechr', 'DESC')->paginate(5);	


        $diagnostico =	\App\Models\sgdiagnosticpalpaciones::get();

        $patologia = \App\Models\sgpatologia::get();	

        $parto = \App\Models\sgparto::where('id_serie','=',$id_serie)
            ->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)->get();

        $prenhez = \App\Models\sgprenhez::where('id_serie','=',$id_serie)
            ->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)->get();

        $pajuela = \App\Models\sgpaju::where('cant', '>', 0)->get();

        $serietoro = \App\Models\sganim::where('id_finca', '=', $finca->id_finca)
            ->where('codpadre','<>',Null)
            ->where('id_tipologia','=',18)
            ->where('status','=',$status)->get();	

        $fechaHoy = Carbon::now()->format('Y-m-d');    
        return view('reproduccion.formulario_palpacion', get_defined_vars());
    }

    public function crear_palpacion(Request $request, $id_finca, $id, $id_ciclo, $id_serie)
    {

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

        $timesTamps = Carbon::now()->toDateTimeString();

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        $series = \App\Models\sganim::findOrFail($id_serie);

        $request->validate([
            'fecharegistro'=> ['required',],
            'diagnostico'  => ['required',],
            'resp'         => ['required',],
        ]);      	   

        $tipologia = DB::table('sgtipologias')
            ->where([
                    ['id_especie',$especie_finca],
                    ['destetado',1],
                    ['sexo',0]
                    ])        
            ->get();
        
        $pesoMin    = $tipologia->min('peso');
        $pesoProm   = $tipologia->avg('peso');
        $pesoMax    = $tipologia->max('peso');

        $diagnostico = $request->diagnostico; 

        $palpacionEncontrada = DB::table('sgpalps')
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie',$id_serie],
                    ['fechr','=',$request->fecharegistro],
                    ])
            ->count(); 
        
        if ($palpacionEncontrada>0) {
            return back()->with('palp','encontrada');
        }    

        #Aqui buscamos la ultima palpación verificamos el ultimo ciclo.

        $cicloPalp = DB::table('sgpalps')
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie',$id_serie],
                    ])
            ->get();

        $fechaUltPalp = $cicloPalp->max('fechr'); 

        $ultCicloPalp = DB::table('sgpalps')
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie',$id_serie],
                    ])
            ->whereDate('fechr',$fechaUltPalp)
            ->get();

        foreach ($ultCicloPalp as $pal) {
            $idCiclo = $pal->id_ciclo;
        }


        if ( !is_null($request->prcita) && ($request->prcita < $request->fecharegistro)  ){
            return back()->with('mensaje','fechas');
        }
        /*
        $estemporada= 1; 
		
		# ->|Se registran las palpaciones.
		
        $palpacionNueva = new \App\Models\sgpalp;

            $palpacionNueva->id_serie = $id_serie;
            $palpacionNueva->serie = $request->serie;
            $palpacionNueva->fechr = $request->fecharegistro;
            $palpacionNueva->resp = $request->resp;
            $palpacionNueva->eval = $request->eval;
            $palpacionNueva->prcita = $request->prcita;
            $palpacionNueva->id_diagnostico = $request->diagnostico;
            $palpacionNueva->id_ciclo = $id_ciclo;
            $palpacionNueva->id_finca = $id_finca;
            $palpacionNueva->patologia = $request->patologia;
            $palpacionNueva->estemporada = $estemporada;

        $palpacionNueva-> save(); 
    
        */

         # Aca obtenemos las patologias
        $patologias = null;
        if(!is_null($request->patologia)){
            $patologias = implode(',',$request->patologia);
        }

        $estemporada = 0; 

        # HARDCODE
        # Si se determina que existe una prenez
        if ($diagnostico==1) {
            # Si el vientre es diagnosticado prenado.
            $buscaPrenez = DB::table('sgprenhezs')
                ->where([
                        ['id_finca',$id_finca],
                        ['id_serie',$id_serie],
                        ['pre_culminada',null],
                        ])
                ->get();

            # Validamos si existe
            if($buscaPrenez->count()>0){

                foreach ($buscaPrenez as $vlr) {
                    $estemporada = $vlr->estemporada;
                }
                # Registramos la palpacion
                
                #->|Se registran las palpaciones.
                # HARDCODE 
                $prenesConfirmada = "CP";

                $palpacionNueva = new \App\Models\sgpalp;

                    $palpacionNueva->id_serie   = $id_serie;
                    $palpacionNueva->serie      = $request->serie;
                    $palpacionNueva->fechr      = $request->fecharegistro;
                    $palpacionNueva->resp       = $request->resp;
                    $palpacionNueva->eval       = $request->eval;
                    $palpacionNueva->prcita         = $request->prcita;
                    $palpacionNueva->id_diagnostico = $request->diagnostico;
                    $palpacionNueva->id_ciclo       = $id_ciclo;
                    $palpacionNueva->id_finca       = $id_finca;
                    $palpacionNueva->patologia      = $patologias;
                    $palpacionNueva->diagnostico_status     = $prenesConfirmada;
                    $palpacionNueva->estemporada    = $estemporada;
                
                $palpacionNueva-> save(); 


                return back()->with('palp','cp');

            }else{

               # Guardamos la palpacion 
               
                # ->|Se registran las palpaciones.
                $prenesConfirmada = "NP";
                $palpacionNueva = new \App\Models\sgpalp;

                    $palpacionNueva->id_serie   = $id_serie;
                    $palpacionNueva->serie      = $request->serie;
                    $palpacionNueva->fechr      = $request->fecharegistro;
                    $palpacionNueva->resp       = $request->resp;
                    $palpacionNueva->eval       = $request->eval;
                    $palpacionNueva->prcita     = $request->prcita;
                    $palpacionNueva->id_diagnostico = $request->diagnostico;
                    $palpacionNueva->id_ciclo       = $id_ciclo;
                    $palpacionNueva->id_finca       = $id_finca;
                    $palpacionNueva->patologia      = $patologias;
                    $palpacionNueva->diagnostico_status     = $prenesConfirmada;
                    $palpacionNueva->estemporada    = $estemporada;
                
                $palpacionNueva-> save(); 
         
                # Enviamos el mensaje con la Fecha, Id_serie, el campo NP y redirigimos a la ventana de pre;ez.
                return back()->with('palp','prenez');
            }    

        }else{
            
            # Sino registramos la palpacion nada mas.
            $palpacionNueva = new \App\Models\sgpalp;

                $palpacionNueva->id_serie   = $id_serie;
                $palpacionNueva->serie      = $request->serie;
                $palpacionNueva->fechr      = $request->fecharegistro;
                $palpacionNueva->resp       = $request->resp;
                $palpacionNueva->eval       = $request->eval;
                $palpacionNueva->prcita     = $request->prcita;
                $palpacionNueva->id_diagnostico = $request->diagnostico;
                $palpacionNueva->id_ciclo       = $id_ciclo;
                $palpacionNueva->id_finca       = $id_finca;
                $palpacionNueva->patologia      = $patologias;
                $palpacionNueva->estemporada    = $estemporada;
            
            $palpacionNueva-> save(); 
        }


        
        # Se cuentan la cantidad de palpaciones por la fecha de registro.
        $countpalps =  DB::table('sgpalps')
            ->where([
                    ['fechr','=',$request->fecharegistro ],
                    ['id_finca','=', $id_finca],
                    ['id_ciclo','=', $id_ciclo],
                    ])
            ->count(); 

        $nropalpaciones = DB::table('sghistoricotemprepros')
            ->where([
                    ['fecharegistro','=',$request->fechaRegistroPrenez  ],
                    ['id_finca','=', $id_finca],
                    ['id_ciclo','=', $id_ciclo],
                    ])
            ->update(['nropalpa'  =>$countpalps,
                      'updated_at'=>$timesTamps
                     ]);     
        
        /*   
        #hardcode    
        if ($diagnostico==1) {
            #en el caso de diagnosticar una preñez
            return back()->with('palp','prenez');
        } 
        */    
      
        #return back()->with('msj', 'Registro agregado satisfactoriamente');
        return redirect()->route('ciclo.detalle',[$id_finca,$id,$id_ciclo])->with('msj', 'Registro agregado satisfactoriamente');

    }

    public function editar_palpacion($id_finca, $id, $id_ciclo, $id_serie, $id_palpacion)
    {  			

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        $palpacion = \App\Models\sgpalp::findOrFail($id_palpacion);	

        $series = \App\Models\sganim::findOrFail($palpacion->id_serie);

        $raza = \App\Models\sgraza::findOrFail($series->idraza);

        $usuario = \App\Models\User::all();

        $condicorpo = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

    	
		#Se calcula con la herramienta carbon la edad
        $year = Carbon::parse($series->fnac)->diffInYears(Carbon::now());
		
        #Se multiplica los años obtendios por 12 para saber los meses de la cantidad de años.
        $dt = $year*12;
		#se restan los meses para obtener los meses transcurridos. 
        $months = Carbon::parse($series->fnac)->diffInMonths(Carbon::now()) - $dt;
		        // se pasa a la variable edad, para guardar junto a la información que proviene del form.
        $edad = $year."-".$months;
    		    //*************************************************
        $status = 1; 

        $pajuela = \App\Models\sgpaju::where('cant', '>', 0)->get();


        $diagnostico =	\App\Models\sgdiagnosticpalpaciones::all();

        $diagnosticopalpa =	DB::table('sgpalps')
            ->join('sgdiagnosticpalpaciones','sgdiagnosticpalpaciones.id_diagnostico','=','sgpalps.id_diagnostico')
            ->where('sgpalps.id','=',$id_palpacion)
            ->get();

        $patologia = \App\Models\sgpatologia::get();
        
        $fechaHoy = Carbon::now()->format('Y-m-d');
        
        return view('reproduccion.editar_palpacion', get_defined_vars());
    }

    public function update_palpacion(Request $request, $id_finca, $id, $id_ciclo, $id_serie, $id_palpacion)
    {

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $series = \App\Models\sganim::findOrFail($id_serie);

    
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

        $timesTamps = Carbon::now()->toDateTimeString();

        $request->validate([
             'fecharegistro'    => ['required',],
             'diagnostico'      => ['required',],
             'resp'             => ['required',],
        ]);   

        $diagnostico = $request->diagnostico;  

        $tipologia = DB::table('sgtipologias')
            ->where([
                    ['id_especie',$especie_finca],
                    ['destetado',1],
                    ['sexo',0]
                    ])        
            ->get();
        
        $pesoMin    = $tipologia->min('peso');
        $pesoProm   = $tipologia->avg('peso');
        $pesoMax    = $tipologia->max('peso');

        $estemporada = 1; //Proviene de una Temporada la actualizacion	

        $palpacionUpdate = \App\Models\sgpalp::findOrFail($id_palpacion);

        $fecha= $palpacionUpdate->fechr;

        $palpacionUpdate->fechr = $request->fecharegistro;
        $palpacionUpdate->resp = $request->resp;
        $palpacionUpdate->eval = $request->eval;
        $palpacionUpdate->prcita = $request->prcita;
        $palpacionUpdate->id_diagnostico = $request->diagnostico;
        $palpacionUpdate->patologia = $request->patologia;
        $palpacionUpdate->estemporada = $estemporada;
            
        $palpacionUpdate-> save(); 
            /*
	        * Se cuentan la cantidad de servicios por la fecha de registro.
	        */
        $countpalps =  DB::table('sgpalps')
            ->where('fechr','=',$fecha)
            ->where('id_finca','=', $id_finca)
            ->where('id_ciclo','=', $id_ciclo)
            ->count(); 

        $nropalpsantes = DB::table('sghistoricotemprepros')
            ->where('fecharegistro','=',$fecha)
            ->where('id_finca','=', $id_finca)
            ->where('id_ciclo','=', $id_ciclo)
            ->update(['nropalpa'=>$countpalps,
                      'updated_at' =>$timesTamps  
                     ]);          

        $countpalpsahora =  DB::table('sgpalps')
            ->where('fechr','=',$request->fecharegistro)
            ->where('id_finca','=', $id_finca)
            ->where('id_ciclo','=', $id_ciclo)
            ->count();                     

        $nropalpaciones = DB::table('sghistoricotemprepros')
            ->where('fecharegistro','=',$request->fecharegistro)
            ->where('id_finca','=', $id_finca)
            ->where('id_ciclo','=', $id_ciclo)
            ->update(['nropalpa'   =>$countpalpsahora,
                      'updated_at' =>$timesTamps  
                     ]);

        # Una vez realizada la edición de la palpacion buscamos su datos

        $palpacion = \App\Models\sgpalp::findOrFail($id_palpacion);            

        if ($palpacion->id_diagnostico==1) {
            #en el caso de diagnosticar una preñez
            return back()->with('palp','prenez');
        } 
        

        #return back()->with('msj', 'Registro actualizado satisfactoriamente');
        return redirect()->route('ciclo.detalle',[$id_finca,$id,$id_ciclo])->with('msj', 'Registro actualizado satisfactoriamente');
    }

    public function eliminar_palpacion($id_finca, $id, $id_ciclo, $id_serie, $id_palpacion)
    {

        $timesTamps = Carbon::now()->toDateTimeString();

        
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

        $series = \App\Models\sganim::findOrFail($id_serie);

        $palpacionEliminar = \App\Models\sgpalp::findOrFail($id_palpacion);

        $fecha= $palpacionEliminar->fechr;     

        $tipologia = DB::table('sgtipologias')
            ->where([
                    ['id_especie',$especie_finca],
                    ['destetado',1],
                    ['sexo',0]
                    ])        
            ->get();
        
        $pesoMin    = $tipologia->min('peso');
        $pesoProm   = $tipologia->avg('peso');
        $pesoMax    = $tipologia->max('peso');

        try {

            $palpacionEliminar->delete();

        
        # Se cuentan la cantidad de celos por la fecha de registro.
        
        $countpalps =  DB::table('sgpalps')
            ->where([
                    ['fechr','=',$fecha ],
                    ['id_finca','=', $id_finca],
                    ['id_ciclo','=', $id_ciclo],
                    ])
            ->count(); 

        $nropalps = DB::table('sghistoricotemprepros')
            ->where([
                    ['fecharegistro','=',$fecha ],
                    ['id_finca','=', $id_finca],
                    ['id_ciclo','=', $id_ciclo],
                    ])
            ->update(['nropalpa'    =>$countpalps,
                      'updated_at'  =>$timesTamps  
                     ]); 	

            return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
    } 	


    #--> Controladores de Preñez
    
    public function prenez(Request $request, $id_finca, $id, $id_ciclo, $id_serie)
    {
        
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);
        
        $usuario = \App\Models\User::all();

        $tipomonta = \App\Models\sgtipomonta::get(); 	

        $series = \App\Models\sganim::findOrFail($id_serie);

        $condicorpo = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

        $metodo = DB::table('sgtipomontas')
            ->where('id','=',$ciclo->id_tipomonta)
            ->get();

        foreach ($metodo as $key) {
            $idtipomonta    = $key->id;
            $nombre_monta   = $key->nombre; 
        }	
    
        #Hardcode
        $tipo_monta = strrchr($nombre_monta, "Inseminación Artificial / Monta Controlada");

        
        if ($nombre_monta <> $tipo_monta ) {
        
            $loteMonta = DB::table('sglotemontas')
                ->where([
                        ['id_ciclo',$id_ciclo],
                        ])
                ->pluck('id_lotemonta');
        
            $toroEnMonta = DB::table('sgmontas')
                ->select('sgmontas.id_serie', 'sgmontas.serie', 'sgmontas.idtipoentrante', 'sgmontas.id_lotemonta','sgtipologias.sexo')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sgmontas.idtipoentrante')
                ->whereIn('sgmontas.id_lotemonta', $loteMonta)
                ->where([
                        ['sgtipologias.sexo',1], #Obtendriamos >0 si existen toros en el lote sino vacío  
                        ])
                ->get();

            if (!($toroEnMonta->count()>0)) {

                return back()->with('sintoro','sintoro'); 
            }  
        }

        $parametrosReprod = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $finca->id_finca)->get();
            
        foreach ($parametrosReprod as $key) {
            $tgesta              = $key->tiempogestacion;
            $diasAproxPartoIni   = $key->dapi;
            $diasAproxPartoFin   = $key->dapf;
        }
        
        $parametrosProd = \App\Models\sgparametros_reproduccion_leche::where('id_finca', '=', $finca->id_finca)->get();
            
        foreach ($parametrosProd as $key) {
            $tsecado = $key->diassecado; 
        }

        # Ahora valiamos en que parte de las montas natural se encuentran
        $loteMonta = DB::table('sglotemontas')
            ->where([
                    ['id_ciclo',$id_ciclo]
                    ])
            ->get();

        foreach ($loteMonta as $lote ) {
            $loteMonta_id = $lote->id_lotemonta;
        }            

        $montaMachos = DB::table('sgmontas')
            ->join('sgtipologias','sgtipologias.id_tipologia','=','sgmontas.idtipoentrante')
            ->where([
                    ['sgmontas.id_lotemonta',$loteMonta_id],
                    ['sgtipologias.sexo',1]
                    ])
            ->get();   

        $cantMachosMontaActivo = $montaMachos->where('activo',1)->count();
                    
        $fechaMini = $montaMachos->min('fecreg');
        $fechaMaxi = $montaMachos->max('fecfinrepaso');

        $montaMachosJson = json_encode($montaMachos);

        $serieHembraMonta = DB::table('sgmontas')
            ->where([
                    ['id_lotemonta',$loteMonta_id],
                    ['id_serie',$id_serie]
                    ])
            ->get(); 

        foreach ($serieHembraMonta as $sm) {
            $fecreg = $sm->fecreg;        
        }    

        $serieMacho = DB::table('sgmontas')
            ->where([
                    ['id_lotemonta',$loteMonta_id]
                    ])
            ->whereBetween('fecreg',[$fechaMini,$request->festipre])
            ->whereBetween('fecfinrepaso',[$request->festipre,$fechaMaxi])
            ->get();
            
        $i = $serieMacho->count();
       
        $machosParents = $serieMacho->pluck('serie')->toArray();                  
        
        if($i>0){
            if($i==1){
                $torotemp = implode(',', $machosParents);
            }else{
                $data = implode(',', $machosParents);
            }
        }

        $year = Carbon::parse($series->fnac)->diffInYears(Carbon::now());
        $dt = $year*12;
        $months = Carbon::parse($series->fnac)->diffInMonths(Carbon::now()) - $dt;
        $edad = $year."-".$months;
	   
        $fechAproxPartoIni = 'DATE_ADD(fepre, INTERVAL ' .$diasAproxPartoIni. ' DAY)';
        $fechAproxPartoFin = 'DATE_ADD(fepre, INTERVAL ' .$diasAproxPartoFin. ' DAY)';  

        $raza = \App\Models\sgraza::findOrFail($series->idraza);

        $celos = \App\Models\sgcelo::where('id_serie','=',$id_serie)
            ->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)
            ->paginate(5);

        $parto = \App\Models\sgparto::where('id_serie','=',$id_serie)
            ->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)->get();

         
        $prenhez = \App\Models\sgprenhez::select('id','id_serie','serie','fregp','fepre','fecas','toropaj','torotemp','intdiaabi','intestpar','pre_culminada','razon','fechculm','dias_prenez','mesespre','data','estemporada',
            DB::raw($fechAproxPartoIni." ".'as fechaproxpartoini'),DB::raw($fechAproxPartoFin." ".'as fechaproxpartofin'))
            ->where([
                    ['id_serie','=',$id_serie],
                    ['id_finca','=',$id_finca]
                    ])
            ->get();

      	$tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$series->id_tipologia)->get();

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
	
        $servicioReciente = DB::table('sgservs')  
            ->select(DB::raw('MAX(fecha) as ultservicio'))
            ->where([
                    ['serie', '=', $series->serie],
                    ['id_finca','=',$id_finca]
                    ])
            ->get();

        foreach ($servicioReciente as $key) {
            $ultservicio = $key->ultservicio;
        }		
  
        $diasServicio = Carbon::parse($ultservicio)->diffInDays(Carbon::now());

        if (!($ultservicio==null) and $diasServicio<45) {
            $servicioActivo = 1; 
        } else {
            $servicioActivo = 0;
        }
        
        $buscaPrenez = \App\Models\sgprenhez::where('id_serie','=',$id_serie)
            ->where([
                    ['id_finca','=',$id_finca],
                    ])
            ->get();

        if ($buscaPrenez->count()>0) {
            
            foreach ($buscaPrenez as $key ) {
                $fep        = $key->fepre;
                $idprenez   = (int) $key->id; 
                $preconcluida   = $key->pre_culminada;  
                $fregprenez     = $key->fregp; 
            }   
            $tgc = Carbon::parse($request->fecharegistro)->diffInDays($fep);//Tiempo de Gestación Trasncurridos
        } else {
            $tgc            = null; 
            $preconcluida   = null; #Cuando se registra una preñez va por default null
            $fregprenez     = null; # Aqui se determina que si no existe no hay fecha registro 
        }

        $fechaHoy = Carbon::now()->format('Y-m-d');

        return view('reproduccion.formulario_prenez', get_defined_vars());
    }


    public function crear_prenez(Request $request, $id_finca, $id, $id_ciclo, $id_serie)
    {
        
    
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $timesTamps = Carbon::now()->toDateTimeString();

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

        #Aqui se comprueba el tipo de métodos para asi validar los campos
        if ($request->metodo_prenez == 1) {
            
            #Aquí validamos que la fecha del ultimo servicio no sea mayor 45 días para poder realizar la preñez
            #hardcode - revisar y adaptar con las especies
            
            # Viene del método inseminación artificial/ Monta Controlada 
            $request->validate([
                'diaprenez'     => ['required',],
                'fecharegistro' => ['required',],
            ]);
                
           
        } else {
            # Viene del méodo Monta Libre
            $request->validate([
                'mesesprenez'   => ['required',],
                'fecharegistro' => ['required',],
            ]);
        }

        # Datos del request
        # Fecha de Registro dado por el usuario
        $fechaRegistro = $request->fecharegistro;

        # Tiempo de Gestacion o Prenez dada por el Medico Vet.
        $tiempPrenezDado = (is_null($request->diaprenez)) ? $request->mesesprenez * 30 : $request->diaprenez ;


        # Obtenemos el Modelo Ciclo.
        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        # Obtenemos el Tipo de Monta Sea Natural | Inseminacion
        $tipoMonta = \App\Models\sgtipomonta::findOrFail($request->metodo_prenez);
        $metodo     = $tipoMonta->nombre; 
        
        # Modelo Series.
        $series = \App\Models\sganim::findOrFail($id_serie);
    	

        #Con esto obtenermos el parametro tiempo de gestacion        
        $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $id_finca)->get();

        foreach ($pR as $key) {
            
           $tgesta          = $key->tiempogestacion;
           
           # Tiempo Limite para la gestacion es decir, tiempo que el vientre 
           # para que el vientre para.
           $tiempoLimit     = $key->tiempolimite;
            
           # Tiempo de Holgura, valor para generar +- para los tiempos de partos. 
           $tiempoHolgura   = $key->tiempoholgura; 
        }

    
        # Se pasa los valores a nulo porque se trata de una monta natural 
        # Se desconoce los valores del Toro Padre o Pajuela. 
      
        $toropaj        = null;
        $torotemp       = null;
        $nomi           = null; 
        $data           = null;
        $ciclo_id       = null;  
        $estemporada    = 0;
        $loteMonta_id   = null;

        $tempid         = null;
        $pre_culminada  = null; # Aseguramos que la preñez se crea con estatus activa
        $fechaServicio  = null; 
        $tiempoServicio = -1; #hardcode para que pase a false y no cumpla con la condicion
        $tiempoServ     = null;
        $difServPre     = null;    

             
        # Calculos partiendo del tiempo de preñez y la fecha de registro
        $tiempoEstPrenez  = Carbon::parse($request->fecharegistro)->subDays($tiempPrenezDado)->format('Y-m-d') ;    
        
        # Id de la Serie
        $series_id = $series->id; 

        # Calcula el tiempo limite de Holgura para minimizar el error de prediccion dada por el palpador
        $limTiempoHolgura = Carbon::parse($request->festipre)->diffInDays($request->fecharegistro) + $tiempoHolgura;

    
        # 0. Obtenemos los lotes en las que estuvo el vientre en la  monta
        $loteMonta = DB::table('sgmontas')
            ->where([
                    ['id_serie',$series->id],
                    ['finim','<=',$tiempoEstPrenez],
                    ['updated_at','>=',$tiempoEstPrenez] # La ultima actualizacion de registro
                    ])
            ->pluck('id_lotemonta')->toArray();
        

        # Ubicamos la Monta mas Cercana a la fecha Estimada de Prenez y los diferentes Lotes de Montas.
        
        $montaMasCercano = DB::table('sgmontas')
            ->select('sgmontas.fecreg','sgmontas.fecfinrepaso','sglotemontas.id_lotemonta','tempid', DB::raw("ABS(DATEDIFF(sgmontas.fecreg, '$tiempoEstPrenez'))  as countAbsMonta"), 'sgmontas.id','sgtempreprods.id as idTemp','sgtempreprods.nombre','sgciclos.id_ciclo','sgciclos.ciclo','sgciclos.tipomonta','sglotemontas.nombre_lote')
            
            ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
            ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
            ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
            
            #->where([['sgmontas.fecfinrepaso','!=',null]])
            ->where([['id_serie',$series->id]])
            ->where([['tempid',$id]])    
            #->whereIn('sgmontas.id_lotemonta',$loteMonta)        
            ->orderByRaw("ABS(DATEDIFF(fecreg, '$tiempoEstPrenez')) DESC")
            ->first();


        $montaMasCercanoFinRepaso = DB::table('sgmontas')
            ->select('sgmontas.fecreg','sgmontas.fecfinrepaso','sglotemontas.id_lotemonta','tempid',DB::raw("ABS(DATEDIFF(sgmontas.fecreg, '$tiempoEstPrenez'))  as countAbsMonta"), 'sgmontas.id','sgtempreprods.id as idTemp','sgtempreprods.nombre','sgciclos.id_ciclo','sgciclos.ciclo','sgciclos.tipomonta','sglotemontas.nombre_lote')
            
            ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
            ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
            ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
            
            #  ->where([['sgmontas.fecfinrepaso','!=',null]])
            ->where([['id_serie',$series->id]])  
            ->where([['tempid',$id]])       
            #->whereIn('sgmontas.id_lotemonta',$loteMonta)        
            ->orderByRaw("ABS(DATEDIFF(fecreg, '$tiempoEstPrenez'))")
            ->first();
        
        $series_id = $series->id;


        # 1 Con la información de la monta comprobamos si existe un ultimo servicio
        # Luego validamos directamente si  posee un servicio con la fecha Real de Prenez
        $ultimoServicioMasCercano = DB::table('sgservs')
                ->select('fecha','paju', 'toro','nomi','estemporada','tempid',DB::raw("ABS(DATEDIFF(fecha, '$tiempoEstPrenez'))  as countAbsServicio"),'id_ciclo')
                ->where([
                        ['id_serie',$series->id],
                        ])
             
                ->where('fecha',function ($qryz) use ($series_id) {
                    $qryz->select(DB::raw('MAX(fecha) as ultserv'))
                         ->from('sgservs')
                         ->where('id_serie','=',$series_id);
                })
               
                ->orderByRaw("ABS(DATEDIFF(fecha, '$tiempoEstPrenez'))")
                ->first();

        
        # Validamos que la ultima monta exista ya que se trata de variables unicamente de servicio.
        if(!is_null($ultimoServicioMasCercano)){
                
            # Determinamos cuantos días ha transcurrido de la fecha del ultimo servicio a la fecha de registro         
            $tiempoServ = Carbon::parse($ultimoServicioMasCercano->fecha)->diffInDays($request->fecharegistro);

            # Determinamos los dias que transcurren entre el tiempo de servicio y el tiempo de Prenez
            $difServPre = Carbon::parse($ultimoServicioMasCercano->fecha)->diffInDays($tiempoEstPrenez);
        }    
        
        # En la variable $retValMonta almacenamos los valores si se trata de una monta mas cercana al principio o al final de la monta.                   
        $retValMonta = null;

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
    
        if(!is_null($retValMonta)){  
            # Se indica que el registro es de temporada
            $estemporada    = 1;  
            $ciclo_id           = $retValMonta->id_ciclo;
           # $tempid             = $retValMonta->idTemp; 
           # $loteMontaId        = $retValMonta->id_lotemonta;  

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
                ->select('sgmontas.fecreg','sgmontas.fecfinrepaso','sglotemontas.id_lotemonta','tempid',DB::raw("ABS(DATEDIFF(sgmontas.fecreg, '$tiempoEstPrenez'))  as countAbsMonta"), 'sgmontas.id','sgtempreprods.id as idTemp','sgtempreprods.nombre','sgciclos.id_ciclo','sgciclos.ciclo','sgciclos.tipomonta','sglotemontas.nombre_lote')
               
                ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
                ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
                ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')  
                ->where([
                        ['id_serie',$series->id],
                        ])  
                ->whereIn('sgmontas.id_lotemonta',$loteMontaMacho)        
                ->orderByRaw("ABS(DATEDIFF(fecreg, '$tiempoEstPrenez'))")
                ->first(); 

            # Como existe una monta se compara con el servicio     
            if (!is_null($ultimoServicioMasCercano) && ($ultimoServicioMasCercano->countAbsServicio <= $retValMonta->countAbsMonta ) ) {

                if(($ultimoServicioMasCercano->countAbsServicio<=$tiempoLimit) && ($ultimoServicioMasCercano->countAbsServicio<=$limTiempoHolgura)  ) {
            
                    $toropaj     = $ultimoServicioMasCercano->paju;
                    $nomi        = $ultimoServicioMasCercano->nomi;
                    $tempid      = $ultimoServicioMasCercano->tempid; 
                    $ciclo_id    = $ultimoServicioMasCercano->id_ciclo;
            
                }

            }else{

                if(!is_null($vientreMachos) && ($vientreMachos->countAbsMonta<=$tiempoLimit) ){
                
                   # $estemporada        = 1;
                    $metodo             = $vientreMachos->tipomonta;
                    $ciclo_id           = $vientreMachos->id_ciclo;
                    $loteMonta_id       = $vientreMachos->id_lotemonta;
                    $tempid             = $vientreMachos->tempid;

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
        }


    	# Para Crear una preñez, primero se verifica que la serie no tenga
    	# Un Registro de preñez en curso con tiempo de gestación menor al 
    	# Parametro Configurado
    	#
    	$buscaPrenez = \App\Models\sgprenhez::where('id_serie','=',$id_serie)
                        ->where('id_finca','=',$id_finca)
                        ->get();

        foreach ($buscaPrenez as $key ) {
           $fep         = $key->fepre;
           $idprenez    = (int) $key->id; 
        }	

        # Si existe la preñez		
        if ($buscaPrenez->count()>0) {
    		# Si exite calculamos los días transcurridos de gestación.
    		$tgc = Carbon::parse($request->fecharegistro)->diffInDays($fep);//Tiempo de Gestación Trasncurridos
        		
    		if ($tgc < $tgesta) {
    			#Se envía el mensaje
                return back()->with('info', 'ok');  
            } else {
    			
				# ->| Se registran las nuevas preñez (Actualiza el campo)
                try{
		         	//$prenezNueva-> save();
                    $updatePreñez = DB::table('sgprenhezs')
                          ->where('id','=',$idprenez)
                          ->update(['fecap'     =>$request->faproparto,
                                    'fecas'     =>$request->faprosecado,
                                    'fecser'    =>$request->fecus,
                                    'toropaj'   =>$toropaj,
                                    'nomi'      =>$nomi,
                                    'torotemp'  =>$torotemp,
                                    'fregp'     =>$request->fecharegistro,
                                    'intdiaabi' =>$request->ida,
                                    'intestpar' =>$request->ier,
                                    'pesopre'   =>$request->pesoactual,
                                    'mesespre'  =>$request->mesesprenez,
                                    'dias_prenez'   =>$request->diaprenez,
                                    'metodo'        =>$metodo,
                                    'id_ciclo'      =>$ciclo_id,
                                    'pre_culminada' =>$pre_culminada,  
                                    'tempid'        =>$tempid,    
                                    'fepre'     =>$request->festipre,
                                    'data'      =>$data,
                                    'updated_at'=>$timesTamps
                                    ]); 
                    $prenez = 1;  	
                    
                    }catch (\Illuminate\Database\QueryException $e){
                    
                    $prenez = 0; 
                    
                    return back()->with('mensaje', 'error');
                }
            
			    # ->| Se registran las nuevas Preñez en el historial. 
			
			    $historias = 0;

                $prenezHistorial = new \App\Models\sgprenhez_historico;

                    $prenezHistorial->id_serie  = $id_serie;
                    $prenezHistorial->serie     = $request->serie;
                    $prenezHistorial->fecap     = $request->faproparto;
                    $prenezHistorial->fecas     = $request->faprosecado;
                    $prenezHistorial->fecser    = $request->fecus;

                    $prenezHistorial->toropaj   = $toropaj;
                    $prenezHistorial->nomi      = $nomi;
                    $prenezHistorial->torotemp  = $torotemp;

                    $prenezHistorial->fregp     = $request->fecharegistro;
                    $prenezHistorial->intdiaabi = $request->ida;
                    $prenezHistorial->intestpar = $request->ier;
                    $prenezHistorial->pesopre       = $request->pesoactual;
                    $prenezHistorial->dias_prenez   = $request->diaprenez;
                    $prenezHistorial->mesespre  = $request->mesesprenez;
                    $prenezHistorial->metodo    = $metodo;
                    $prenezHistorial->fepre     = $request->festipre;
                    $prenezHistorial->tempid    = $id;


                    $prenezHistorial->id_ciclo = $id_ciclo;
                    $prenezHistorial->id_finca = $id_finca;
                    $prenezHistorial->pre_culminada = $pre_culminada;
                    $prenezHistorial->estemporada   = $estemporada;

                $prenezHistorial-> save(); 

            }

        }else{

                # Identifica si el registro proviene de una temporada
                # 0 = Registro no es de temporada / 1 = Registro es de una temporada
    	            
                #$estemporada= 1; 
    				
    		    # ->| Se registran los nuevos Celos
    				
                $prenezNueva = new \App\Models\sgprenhez;

                    $prenezNueva->id_serie  = $id_serie;
                    $prenezNueva->serie     = $request->serie;
                    $prenezNueva->fecap     = $request->faproparto;
                    $prenezNueva->fecas     = $request->faprosecado;
                    $prenezNueva->fecser    = $request->fecus;

                    $prenezNueva->toropaj   = $toropaj;
                    $prenezNueva->nomi      = $nomi;
                    $prenezNueva->torotemp  = $torotemp;

                    $prenezNueva->fregp     = $request->fecharegistro;
                    $prenezNueva->intdiaabi = $request->ida;
                    $prenezNueva->intestpar = $request->ier;
                    $prenezNueva->pesopre   = $request->pesoactual;
                    $prenezNueva->dias_prenez   = $request->diaprenez;
                    $prenezNueva->mesespre      = $request->mesesprenez;
                    $prenezNueva->metodo    = $metodo;
                    $prenezNueva->fepre     = $request->festipre;
                    $prenezNueva->tempid    = $tempid;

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

                $prenezHistorial->id_serie  = $id_serie;
                $prenezHistorial->serie     = $request->serie;
                $prenezHistorial->fecap     = $request->faproparto;
                $prenezHistorial->fecas     = $request->faprosecado;
                $prenezHistorial->fecser    = $request->fecus;

                $prenezHistorial->toropaj   = $toropaj;
                $prenezHistorial->nomi      = $nomi;
                $prenezHistorial->torotemp  = $torotemp;

                $prenezHistorial->fregp         = $request->fecharegistro;
                $prenezHistorial->intdiaabi     = $request->ida;
                $prenezHistorial->intestpar     = $request->ier;
                $prenezHistorial->pesopre       = $request->pesoactual;
                $prenezHistorial->dias_prenez   = $request->diaprenez;
                $prenezHistorial->mesespre      = $request->mesesprenez;
                $prenezHistorial->metodo    = $metodo;
                $prenezHistorial->fepre     = $request->festipre;
                $prenezHistorial->tempid    = $tempid;

                $prenezHistorial->id_ciclo = $ciclo_id;
                $prenezHistorial->id_finca = $id_finca;
                $prenezHistorial->data     = $data;
                $prenezHistorial->pre_culminada = $pre_culminada;
                $prenezHistorial->estemporada   = $estemporada;

                $prenezHistorial-> save(); 

    	        
        }	

        # Se cuentan la cantidad de prenez que se registran a la fecha por la fecha de registro.
                
        $countprenez =  DB::table('sgprenhez_historicos')
            ->where([
                    ['fregp','=',$request->fecharegistro],
                    ['id_finca','=', $id_finca],
                    ['id_ciclo','=', $ciclo_id],
                    ])
            ->count(); 

        $nroprenez = DB::table('sghistoricotemprepros')
            ->where([
                    ['fecharegistro','=',$request->fecharegistro],
                    ['id_finca','=', $id_finca],
                    ['id_ciclo','=', $ciclo_id],
                    ])
            ->update(['nropre'      =>  $countprenez,
                      'updated_at'  =>  $timesTamps  
                     ]);                                            
               
                # Aqui actualizamos la Tipologia en caso de una preñez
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
        #Obteneos la tipologia anterior
        $tipoAnterior = $tipologiaName;
    
        # Numero de monta se cambiará de lugar y seactualizará aparte.
        $nroMonta = $series->nro_monta;

        # Se hace un cotación unicamente para series jorras pasa a Vaca Vacia Sin Cria
        if( ($edad>0) && ($destetado==1) && ($nro_monta>=0) && ($prenada==0) && ($parida==1) && ($tienecria==1) && ($criaviva==0) && ($ordenho==0) && ($detectacelo==0) && ($sexo==0) ){ 

            $tienecria = 0;
        }


        # Actualizamos si se efectua la preñez.
        $tipologia= DB::table('sgtipologias')
            ->where([
               #    ['edad','=',$edad],
               #    ['peso','=',$peso],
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
            $tipologiaName  = $key->nombre_tipologia;
            $nomenclatura   = $key->nomenclatura; 
            $idtipo         = $key->id_tipologia;
            $prenada        = $key->prenada;
            $parida         = $key->parida;
            $tienecria      = $key->tienecria;
            $criaviva       = $key->criaviva;
            $ordenho        = $key->ordenho;
            $detectacelo    = $key->detectacelo;
        }   

        $idTipologiaNueva   = $idtipo;
        $nuevaTipologiaName = $tipologiaName; 
        $nuevaTipoNomenclatura = $nomenclatura; 

        # Se actualiza el campo tipologia_id la prenez registrada

        $tipoIdPrenez = DB::table('sgprenhezs')
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie',$id_serie]
                    ])
            ->whereDate('fregp',$request->fecharegistro)
            ->update(['tipologia_id'=>$idTipologiaNueva]);

        # Actualizamos la tabla de historico de prenez
        $tipoIdPrenezHistorico = DB::table('sgprenhez_historicos')
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie',$id_serie]
                    ])
            ->whereDate('fregp',$request->fecharegistro)
            ->update(['tipologia_id'=>$idTipologiaNueva]);



        # Aca utilizamos el ciclo donde se encuentra actualmente la serie
        $loteMonta = DB::table('sglotemontas')
            ->where([
                    ['id_ciclo','=',$id_ciclo],
                    ])
            ->get();

        foreach ($loteMonta as $key ) {

            $id_lotemonta = $key->id_lotemonta;

            $monta = DB::table('sgmontas')
                ->where([
                        ['id_serie','=',$id_serie],
                        ['id_lotemonta','=', $id_lotemonta],
                        ])
                ->get();

            if ($monta->count()>0) {
                # Actualizamos la tabla de monta con el nombre de tipologia nueva o saliente
                $tipoSaliente = DB::table('sgmontas')
                     ->where([
                             ['id_serie','=',$id_serie],
                             ['id_lotemonta','=', $id_lotemonta],  
                             ])
                     ->update(['tipologia_salida'   =>$nuevaTipoNomenclatura,
                               'updated_at'         =>$timesTamps
                              ]);       
             }

        }   
            
        # Actualizamos a tabla mvmadres   
        #Buscamos el Numero de parto que tiene la serie
        $nroParto = DB:: table('sgpartos')
               ->where([
                       ['id_finca','=',$id_finca],
                       ['id_serie','=',$id_serie],
                       ])
               ->get();

        #Buscamos el Numero de abortos que tiene la serie
        $nroAborto = DB:: table('sgabors')
               ->where([
                       ['id_finca','=',$id_finca],
                       ['id_serie','=',$id_serie], 
                       ])
               ->get();

        #Buscamos el Numero de abortos que tiene la serie
        $nroServicios = DB:: table('sgservs')
               ->where([
                       ['id_finca','=',$id_finca],
                       ['id_serie','=',$id_serie],
                       ])
               ->get();     

        $npartos = $nroParto->count(); 
        $nabortos = $nroAborto->count();
        $nservicios = $nroServicios->count(); 


        #Aqui ubicamos la cantidad de monta que tiene cada serie y
        #actualizamos el campo nro_monta
        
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
    
                # $nroMonta = $series->nro_monta;

        # Aqui se valida que el númro de monta no esté actulizado 
        if ($series->nro_monta<$contadorMonta) {
            if ( ($series->sexo==0) && ($temporadaActiva->count()>0) ) {
                $nroMonta = $series->nro_monta + 1;  
            }
        }    
                
        # Actualizamos la tabla mvmadres
                
        $fecsistema = Carbon::now();
    
        # Para Crear el registro primero se verifica que la serie no tenga
        # Un Registro en la tabla. 
        
        $buscaMvMadre = \App\Models\sgmvmadre::where('id_serie','=',$series->id)
                ->where('id_finca','=',$id_finca)
                ->get();

        foreach ($buscaMvMadre as $key ) {
            $idmadre= $key->id_serie;
             
        }   

        if ($buscaMvMadre->count()>0) {
            # Si existe, actualizamos los registros 
            try{
                //$prenezNueva-> save();
                $updateMvMadre = DB::table('sgmvmadres')
                       ->where('id_serie','=',$idmadre)
                       ->update(['fnac'         =>$series->fnac,
                                 'tipologia'    =>$nuevaTipologiaName,
                                 'id_tipologia' =>$idTipologiaNueva,
                                 'npartos'      =>$npartos,
                                 'nabortos'     =>$nabortos,
                                 'nservicios'   =>$nservicios,
                                 'lote'         =>$series->lote,
                                 'observacion'  =>$series->observa,
                                 'faproxparto'  =>$request->faproparto,
                                 'IDA'          =>$request->ida,
                                 'fepre'        =>$request->festipre,
                                 'fecs'         =>$fecsistema,
                                 'fecup'        =>$request->fecharegistro,
                                 'vaquera'      =>null,    
                                 'id_finca'     =>$id_finca,
                                 'updated_at'   =>$timesTamps
                                ]); 

               }catch (\Illuminate\Database\QueryException $e){
                return back()->with('mensaje', 'error');
            }       
        } else {

            $mvMadreNueva = new \App\Models\sgmvmadre;

                $mvMadreNueva->id_serie = $id_serie;    
                $mvMadreNueva->codmadre = $series->serie;
                $mvMadreNueva->fnac     = $series->fnac;
                $mvMadreNueva->tipologia    = $nuevaTipologiaName;
                $mvMadreNueva->id_tipologia = $idTipologiaNueva;
                $mvMadreNueva->npartos  = $request->nroparto;
                $mvMadreNueva->nabortos = $request->nroaborto;
                $mvMadreNueva->nservicios   = $nservicios;
                $mvMadreNueva->lote         = $series->lote;
                $mvMadreNueva->observacion  = $series->observa;
                $mvMadreNueva->faproxparto  = $request->faproparto;
                $mvMadreNueva->IDA      = $request->ida;
                $mvMadreNueva->fepre    = $request->festipre;
                $mvMadreNueva->fecs     = $fecsistema;
                $mvMadreNueva->fecup    = $request->fecharegistro;
                $mvMadreNueva->vaquera  = null;
                $mvMadreNueva->id_finca = $id_finca;

            $mvMadreNueva->save();  
        }
        # FIN mvmadres

        # Actualizamos la tabla sgmv1

        $caso = "PREÑ"; //hardcode
        $mv1Nueva = new \App\Models\sgmv1;

            $mv1Nueva->id_serie = $id_serie;
            $mv1Nueva->codmadre = $series->serie;
            $mv1Nueva->serie_hijo = null;
            $mv1Nueva->caso = $caso;

            $mv1Nueva->id_finca = $id_finca;                        

        $mv1Nueva->save();  

        # Fin de Tabla sgmv1

        $ultimaPrenez = DB::table('sganims')
                ->where([
                        ['id','=',$request->idserie],
                        ['id_finca','=', $id_finca],
                        ])
                ->update(['fecupre' =>$request->fecharegistro,
                          'tipo'    =>$nuevaTipologiaName,
                          'id_tipologia'=>$idTipologiaNueva,
                          'tipoanterior'=>$tipoAnterior,
                          'nro_monta'   =>$nroMonta,
                          'prenada'     =>$prenada,
                          'parida'      =>$parida,
                          'tienecria'   =>$tienecria,
                          'criaviva'    =>$criaviva,
                          'ordenho'     =>$ordenho,
                          'detectacelo' =>$detectacelo,
                          'updated_at'  =>$timesTamps
                         ]); 

        return redirect()->route('ciclo.detalle',[$id_finca,$id,$id_ciclo])->with('msj', 'Registro agregado satisfactoriamente');
                                                    
    }
    

    public function editar_prenez($id_finca, $id, $id_ciclo, $id_serie, $id_prenez)
    {


        //Se busca la finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        $usuario = \App\Models\User::all();

        $tipomonta = \App\Models\sgtipomonta::get();

        $series = \App\Models\sganim::findOrFail($id_serie);

        $condicorpo = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

    		//*************************************************
		        //Se calcula con la herramienta carbon la edad
        $year = Carbon::parse($series->fnac)->diffInYears(Carbon::now());
		        //Se multiplica los años obtendios por 12 para saber los meses de la cantidad de años.
        $dt = $year*12;
		        //se restan los meses para obtener los meses transcurridos. 
        $months = Carbon::parse($series->fnac)->diffInMonths(Carbon::now()) - $dt;
		        // se pasa a la variable edad, para guardar junto a la información que proviene del form.
        $edad = $year."-".$months;
		    //*************************************************

        $raza = \App\Models\sgraza::findOrFail($series->idraza);

        $celos = \App\Models\sgcelo::where('id_serie','=',$id_serie)
            ->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)
            ->paginate(5);

        $parto = \App\Models\sgparto::where('id_serie','=',$id_serie)
            ->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)->get();

        $prenhez = \App\Models\sgprenhez::findOrFail($id_prenez);

        $metodo = DB::table('sgtipomontas')
            ->where('nombre','=',$prenhez->metodo)
            ->get();    

        foreach ($metodo as $key) {
            $idtipomonta = $key->id;
        }
            
        ############################################


        # Ahora valiamos en que parte de las montas natural se encuentran

        $loteMonta = DB::table('sglotemontas')
            ->where([
                    ['id_ciclo',$id_ciclo],
                    ])
            ->get();

        # Extraemos la Fechas
        foreach ($loteMonta as $lote ) {
            $loteMonta_id = $lote->id_lotemonta;
        }            

        $montaMachos = DB::table('sgmontas')
            ->join('sgtipologias','sgtipologias.id_tipologia','=','sgmontas.idtipoentrante')
            ->where([
                    ['sgmontas.id_lotemonta',$loteMonta_id],
                    ['sgtipologias.sexo',1],
                    ])
            ->get();   

            
        # Primero validamos que los machos no esten activos    
        $cantMachosMontaActivo = $montaMachos->where('activo',1)->count();

        /*
        if($cantMachosMontaActivo>0){
            return back()->with('monta','activa');
        }
        */
        #Obtenemos la fecha min y max
        $fechaMini = $montaMachos->min('fecreg');
        $fechaMaxi = $montaMachos->max('fecfinrepaso');

            /*
            *-> Se crea un identificador para saber si la serie se le ha practicado
            * un servicio en menos de 90 días.
            */	

            $servicioReciente = DB::table('sgservs')  
                ->select(DB::raw('MAX(fecha) as ultservicio'))
                ->where('serie', '=', $series->serie)
                ->where('id_finca','=',$id_finca)
                ->get();

            foreach ($servicioReciente as $key) {
             $ultservicio = $key->ultservicio;
         }		
			/*
            * Con esto obtenermos el parametro tiempo de gestacion
            */
         $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $finca->id_finca)->get();

         foreach ($pR as $key) {
            	//$tgesta = Tiempo de Gestación (días)
             $tgesta = $key->tiempogestacion; 
         }

            /*
            * Aquí obtenemos el parametro tiempo de secado.
            */
            $pP = \App\Models\sgparametros_reproduccion_leche::where('id_finca', '=', $finca->id_finca)->get();
            
            foreach ($pP as $key) {
            	//$tgesta = Tiempo de Gestación (días)
            	$tsecado = $key->diassecado; 
            }
            /*
			* Se calcula el tiempo del ciclo de monta $tm = Tiempo de monta
			*/	
            $tm = Carbon::parse($ciclo->fechainicialciclo)->diffInDays($ciclo->fechafinalciclo);	
            
            /*
            * Con el Valor de la feha del ultimo servicio se calcula la diferencia en días 
            * con Carbon y ver si es menor al tiempo de monga.. 
            */
            $diasServicio = Carbon::parse($ultservicio)->diffInDays(Carbon::now());

            if (!($ultservicio==null) and $diasServicio<$tm) {
                $servicioActivo = 1;
            } else { 
                $servicioActivo = 0;
            }
        $fechaHoy = Carbon::now()->format('Y-m-d');    
        return view('reproduccion.editar_prenez', get_defined_vars());
    }

    public function update_prenez(Request $request, $id_finca, $id, $id_ciclo, $id_serie, $id_prenez)
    {
       
    	$timesTamps = Carbon::now()->toDateTimeString();

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

    	$tipomonta = \App\Models\sgtipomonta::findOrFail($request->metodo_prenez);

    	$series = \App\Models\sganim::findOrFail($id_serie);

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


		# Fin de Consulta de Servicio
		# Con esto obtenermos el parametro tiempo de gestacion
        
        $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $id_finca)->get();

        foreach ($pR as $key) {
        	//$tgesta = Tiempo de Gestación (días)
           $tgesta          = $key->tiempogestacion;
           $tiempoLimit     = $key->tiempolimite; 
           $tiempoHolgura   = $key->tiempoholgura; 
        }

        $metodo = $tipomonta->nombre;
        
        # Se inician las variables en null.         
        $toropaj    = null;
        $torotemp   = null;
        $nomi       = null;
        $data       = null;
        $ciclo_id   = null;
        $tempid     = null;
 
        $estemporada= 1; 
     

        if ($request->metodo_prenez == 1) {
            
            # Viene del método inseminación artificial/ Monta Controlada 
            $request->validate([
                'diaprenez'     => ['required',],
                'fecharegistro' => ['required',],
            ]);
                
        } else {
            # Viene del método Monta Libre
            $request->validate([
                'mesesprenez'   => ['required',],
                'fecharegistro' => ['required',],
            ]);               
        }


        $tiempoEstPrenez = Carbon::parse($request->festipre)->format('Y-m-d'); 
      
        $limTiempoHolgura = Carbon::parse($request->festipre)->diffInDays($request->fecharegistro) + $tiempoHolgura;

        
        # 0. Obtenemos los lotes en las que estuvo el vientre en la  monta
        $loteMonta = DB::table('sgmontas')
            ->where([
                    ['id_serie',$series->id],
                    ['finim','<=',$tiempoEstPrenez],
                    ['updated_at','>=',$tiempoEstPrenez] # La ultima actualizacion de registro
                    ])
            ->pluck('id_lotemonta')->toArray();
        

        # Ubicamos la Monta mas Cercana a la fecha Estimada de Prenez y los diferentes Lotes de Montas.
        
        $montaMasCercano = DB::table('sgmontas')
                ->select('sgmontas.fecreg','sgmontas.fecfinrepaso','sglotemontas.id_lotemonta','tempid', DB::raw("ABS(DATEDIFF(sgmontas.fecreg, '$tiempoEstPrenez'))  as countAbsMonta"), 'sgmontas.id','sgtempreprods.id as idTemp','sgtempreprods.nombre','sgciclos.id_ciclo','sgciclos.ciclo','sgciclos.tipomonta','sglotemontas.nombre_lote')
               
                ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
                ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
                ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
               
                #->where([['sgmontas.fecfinrepaso','!=',null]])
                ->where([['id_serie',$series->id]])
                ->where([['tempid',$id]])    
                #->whereIn('sgmontas.id_lotemonta',$loteMonta)        
                ->orderByRaw("ABS(DATEDIFF(fecreg, '$tiempoEstPrenez')) DESC")
                ->first();


        $montaMasCercanoFinRepaso = DB::table('sgmontas')
                            ->select('sgmontas.fecreg','sgmontas.fecfinrepaso','sglotemontas.id_lotemonta','tempid',DB::raw("ABS(DATEDIFF(sgmontas.fecreg, '$tiempoEstPrenez'))  as countAbsMonta"), 'sgmontas.id','sgtempreprods.id as idTemp','sgtempreprods.nombre','sgciclos.id_ciclo','sgciclos.ciclo','sgciclos.tipomonta','sglotemontas.nombre_lote')
                           
                            ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
                            ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
                            ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
                           
                          #  ->where([['sgmontas.fecfinrepaso','!=',null]])
                            ->where([['id_serie',$series->id]])  
                            ->where([['tempid',$id]])       
                            #->whereIn('sgmontas.id_lotemonta',$loteMonta)        
                            ->orderByRaw("ABS(DATEDIFF(fecreg, '$tiempoEstPrenez'))")
                            ->first();
        
        $series_id = $series->id;


        # 1 Con la información de la monta comprobamos si existe un ultimo servicio
        # Luego validamos directamente si  posee un servicio con la fecha Real de Prenez
        $ultimoServicioMasCercano = DB::table('sgservs')
                ->select('fecha','paju', 'toro','nomi','estemporada','tempid',DB::raw("ABS(DATEDIFF(fecha, '$tiempoEstPrenez'))  as countAbsServicio"),'id_ciclo')
                ->where([
                        ['id_serie',$series->id],
                        ])
             
                ->where('fecha',function ($qryz) use ($series_id) {
                    $qryz->select(DB::raw('MAX(fecha) as ultserv'))
                         ->from('sgservs')
                         ->where('id_serie','=',$series_id);
                })
               
                ->orderByRaw("ABS(DATEDIFF(fecha, '$tiempoEstPrenez'))")
                ->first();

        
        # Validamos que la ultima monta exista ya que se trata de variables unicamente de servicio.
        if(!is_null($ultimoServicioMasCercano)){
                
            # Determinamos cuantos días ha transcurrido de la fecha del ultimo servicio a la fecha de registro         
            $tiempoServ = Carbon::parse($ultimoServicioMasCercano->fecha)->diffInDays($request->fecharegistro);

            # Determinamos los dias que transcurren entre el tiempo de servicio y el tiempo de Prenez
            $difServPre = Carbon::parse($ultimoServicioMasCercano->fecha)->diffInDays($tiempoEstPrenez);
        }    
        
        # En la variable $retValMonta almacenamos los valores si se trata de una monta mas cercana al principio o al final de la monta.                   
        $retValMonta = null;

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
    
        if(!is_null($retValMonta)){  
            # Se indica que el registro es de temporada
            $estemporada    = 1;  
            $ciclo_id           = $retValMonta->id_ciclo;
           # $tempid             = $retValMonta->idTemp; 
           # $loteMontaId        = $retValMonta->id_lotemonta;  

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
                ->select('sgmontas.fecreg','sgmontas.fecfinrepaso','sglotemontas.id_lotemonta','tempid',DB::raw("ABS(DATEDIFF(sgmontas.fecreg, '$tiempoEstPrenez'))  as countAbsMonta"), 'sgmontas.id','sgtempreprods.id as idTemp','sgtempreprods.nombre','sgciclos.id_ciclo','sgciclos.ciclo','sgciclos.tipomonta','sglotemontas.nombre_lote')
               
                ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
                ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
                ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')  
                ->where([
                        ['id_serie',$series->id],
                        ])  
                ->whereIn('sgmontas.id_lotemonta',$loteMontaMacho)        
                ->orderByRaw("ABS(DATEDIFF(fecreg, '$tiempoEstPrenez'))")
                ->first(); 

            # Como existe una monta se compara con el servicio     
            if (!is_null($ultimoServicioMasCercano) && ($ultimoServicioMasCercano->countAbsServicio <= $retValMonta->countAbsMonta ) ) {

                if(($ultimoServicioMasCercano->countAbsServicio<=$tiempoLimit) && ($ultimoServicioMasCercano->countAbsServicio<=$limTiempoHolgura)  ) {
            
                    $toropaj     = $ultimoServicioMasCercano->paju;
                    $nomi        = $ultimoServicioMasCercano->nomi;
                    $tempid      = $ultimoServicioMasCercano->tempid; 
                    $ciclo_id    = $ultimoServicioMasCercano->id_ciclo;
            
                }

            }else{

                if(!is_null($vientreMachos) && ($vientreMachos->countAbsMonta<=$tiempoLimit) ){
                
                   # $estemporada        = 1;
                    $metodo             = $vientreMachos->tipomonta;
                    $ciclo_id           = $vientreMachos->id_ciclo;
                    $loteMonta_id       = $vientreMachos->id_lotemonta;
                    $tempid             = $vientreMachos->tempid;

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
        }
                
		#Ahora validamos; Si la preñez es no culminada, Guardamos en PNC
        # La Información de Preñez no Culminada.
        $fechaHoy   = Carbon::now()->format('Y-m-d');
        $causa      = "Desconocida";
        $diaprenez  = (is_null($request->mesesprenez)) ? $request->diaprenez: $request->mesesprenez*30; # Aqui los meses lo llevamos a días.
            

        #Con el modelo finca obtenemos el id de la especie para filtrar
        #la tabla sgrazas. 


        if (!is_null($request->pre_culminada) && $request->pre_culminada == 0 && is_null($request->fechculm)) {
            return back()->with('gestacionnc','sinfecha');
        }

        # Buscaos los valores de los trimestres segun la especie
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
            if (($diaprenez >=1) and ($diaprenez<=$t1)) {
                $trimestre = $t1_name;
            }

            if( ($diaprenez>$t1) and ($diaprenez<=$t2) ){
                $trimestre = $t2_name;
            }
            
            if( ($diaprenez>$t2) and ($diaprenez<=$t3) ){

                $trimestre = $t3_name;
            }

            #$observacion = "Preñez no concluida, registro automático de preñez"; 
            $razon = null;
    
            if (! is_null($request->pre_culminada) and ($request->pre_culminada==0)) {

                $razon = $request->razon;
                $prenezNoCulminada = new \App\Models\sgpartosnc;

                $prenezNoCulminada->id_serie    = $id_serie;
                $prenezNoCulminada->serie       = $series->serie;
                $prenezNoCulminada->fecregistro = $request->fechculm;
                $prenezNoCulminada->diaprenez   = $diaprenez;
                $prenezNoCulminada->trimestre   = $trimestre;
                $prenezNoCulminada->causa       = $causa;
                $prenezNoCulminada->obser       = $request->observ;
                $prenezNoCulminada->razon       = $razon;
                $prenezNoCulminada->estemporada = $estemporada;
                $prenezNoCulminada->id_finca    = $id_finca;

                $prenezNoCulminada->save();

                $updatePrenezNoCulminada = DB::table('sgprenhezs')
                    ->where([
                            ['id_serie','=', $id_serie],
                            ['fregp','=',$request->fecharegistro],
                            ])
                    ->update(['pre_culminada'   =>$request->pre_culminada,
                              'razon'           =>$razon,
                              'fechculm'        =>$request->fechculm,  
                              'updated_at'  =>$timesTamps 
                             ]);     
            }

			# ->| Se registran 
            $prenezUpdate = \App\Models\sgprenhez::findOrFail($id_prenez);

    	        # Aquí almacenamos la fecha de Registro de Preñez
                $fechaRegistroPrenez    = $prenezUpdate->fregp;

                $prenezUpdate->fecap    = $request->faproparto;
                $prenezUpdate->fecas    = $request->faprosecado;
                $prenezUpdate->fecser   = $request->fecus;

                $prenezUpdate->toropaj  = $toropaj;
                $prenezUpdate->nomi     = $nomi;
                $prenezUpdate->torotemp = $torotemp;

                $prenezUpdate->fregp        = $request->fecharegistro;
                $prenezUpdate->intdiaabi    = $request->ida;
                $prenezUpdate->intestpar    = $request->ier;
                $prenezUpdate->pesopre      = $request->pesoactual;
                $prenezUpdate->dias_prenez  = $request->diaprenez;
                $prenezUpdate->mesespre     = $request->mesesprenez;
                $prenezUpdate->metodo       = $metodo;
                $prenezUpdate->fepre        = $request->festipre;

                $prenezUpdate->razon        = $razon;

                $prenezUpdate->id_ciclo = $ciclo_id;
                $prenezUpdate->id_finca = $id_finca;

                $prenezUpdate->pre_culminada = $request->pre_culminada;
                $prenezUpdate->estemporada   = $estemporada;
                $prenezUpdate->data          = $data;

            $prenezUpdate-> save(); 
            /*
			* ->| Se registran los nuevos Celos en el historial. 
			*/
			$historias = 0;

            $updateHistoriaPrenez = DB::table('sgprenhez_historicos')
              ->where('id_serie','=', $id_serie)
              ->where('fregp','=',$fechaRegistroPrenez)
              ->update(['fecap'         =>$request->faproparto,
                       'fecas'          =>$request->faprosecado,
                       'fecser'         =>$request->fecus,
                       'toropaj'        =>$toropaj,
                       'nomi'           =>$nomi,
                       'torotemp'       =>$torotemp,
                       'fregp'          =>$request->fecharegistro,
                       'intdiaabi'      =>$request->ida,
                       'intestpar'      =>$request->ier,
                       'pesopre'        =>$request->pesoactual,
                       'mesespre'       =>$request->mesesprenez,
                       'dias_prenez'    =>$request->diaprenez,
                       'metodo'         =>$metodo, 
                       'pre_culminada'  =>$request->pre_culminada,    
                       'fepre'          =>$request->festipre,
                       'razon'          =>$razon, 
                       'fechculm'       =>$request->fechculm,
                       'data'           =>$data,
                       'updated_at'     =>$timesTamps
                       ]); 
            /*
	        * Se cuentan la cantidad de servicios por la fecha de registro.
	        */
            $countprenez =  DB::table('sgprenhez_historicos')
               ->where('fregp','=',$fechaRegistroPrenez)
               ->where('id_finca','=', $id_finca)
               ->where('id_ciclo','=', $id_ciclo)
               ->count(); 

            $nroprenezantes = DB::table('sghistoricotemprepros')
                   ->where('fecharegistro','=',$fechaRegistroPrenez)
                   ->where('id_finca','=', $id_finca)
                   ->where('id_ciclo','=', $id_ciclo)
                   ->update(['nropre'=>$countprenez,
                             'updated_at'=>$timesTamps 
                            ]);          

            $countprenezahora =  DB::table('sgprenhez_historicos')
                   ->where('fregp','=',$request->fecharegistro)
                   ->where('id_finca','=', $id_finca)
                   ->where('id_ciclo','=', $id_ciclo)
                   ->count();                     

            $nroprenez = DB::table('sghistoricotemprepros')
                   ->where('fecharegistro','=',$request->fecharegistro)
                   ->where('id_finca','=', $id_finca)
                   ->where('id_ciclo','=', $id_ciclo)
                   ->update(['nropre'=>$countprenezahora,
                             'updated_at'=>$timesTamps
                            ]);
            /*
            * Actualiza el campo fecha del última preñez. 
            */
            $ultimaPrenez = DB::table('sganims')
                  ->where([
                          ['id','=',$request->idserie],
                          ['id_finca','=', $id_finca],
                          ])
                  ->update(['fecupre'=>$request->fecharegistro,
                            'updated_at'=>$timesTamps    
                           ]);

            #Se actualizara la tipologia siempre y cuando el se trate de una preñez no culminada    
            if (! is_null($request->pre_culminada) and !($request->pre_culminada) ) {
                #Si pre culminada es false = 0 
                # Hacemos el cambio de tipologia actual a la tipologia anterior.
                $tipologiaActual = \App\Models\sgtipologia::where('id_tipologia','=',$series->id_tipologia)->get();

                foreach ($tipologiaActual as $key) {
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

            # Si es novilla Preñada pasa Novilla    
            if( ($destetado==1) && ($nro_monta>=0) && ($prenada==1) && ($parida==0) && ($tienecria==0) && ($criaviva==0) && ($ordenho==0) && ($detectacelo==0) && ($sexo==0) ){ 
                    $prenada = 0;
            }     

            # Si es Vaca Prenada  pasa Vaca Vacia Sin cria    
            if( ($destetado==1) && ($nro_monta>=0) && ($prenada==1) && ($parida==1) && ($tienecria==0) && ($criaviva==0) && ($ordenho==0) && ($detectacelo==0) && ($sexo==0) ){ 
                    $prenada = 0;
            }

            # Si es Vaca Prenada con Becerro pasa Vaca Vacia     
            if( ($destetado==1) && ($nro_monta>=0) && ($prenada==1) && ($parida==1) && ($tienecria==1) && ($criaviva==1) && ($ordenho==0) && ($detectacelo==0) && ($sexo==0) ){ 
                    $prenada = 0;
            }

            # Si es novilla 1 Preñada pasa Novilla 1   
            if( ($destetado==1) && ($nro_monta>=1) && ($prenada==1) && ($parida==0) && ($tienecria==0) && ($criaviva==0) && ($ordenho==0) && ($detectacelo==0) && ($sexo==0) ){ 
                    $prenada = 0;
            }   

            # Actualizamos si se efectua la preñez.
            $tipologia= DB::table('sgtipologias')
                ->where([
                   #    ['edad','=',$edad],
                   #    ['peso','=',$peso],
                        ['destetado','=',$destetado],
                        ['sexo','=',$sexo],
                        ['nro_monta','<=',$nro_monta],
                        ['prenada','=',$prenada],
                        ['parida','=',$parida],
                        ['tienecria','=',$tienecria],
                        ['criaviva','=',$criaviva],
                        ['ordenho','=',$ordenho],
                        ['detectacelo','=',$detectacelo],
                        ['id_especie','=',$especie_finca],
                        ])
                ->get();

                foreach ($tipologia as $key ) {
                    $tipologiaName  = $key->nombre_tipologia;
                    $nomenclatura   = $key->nomenclatura; 
                    $idtipo         = $key->id_tipologia;
                    $prenada        = $key->prenada;
                    $parida         = $key->parida;
                    $tienecria      = $key->tienecria;
                    $criaviva       = $key->criaviva;
                    $ordenho        = $key->ordenho;
                    $detectacelo    = $key->detectacelo;
                }  

            # Actalizamos la tipologia en la tabla sganims.    
            $actTipologia = DB::table('sganims')
                ->where([
                        ['id',$id_serie],   
                        ])
                ->update(['tipoanterior'=>$series->tipo,
                          'id_tipologia'=>$idtipo,
                          'tipo'        =>$tipologiaName,
                          'nro_monta'   =>$nro_monta,
                          'prenada'     =>$prenada,
                          'parida'      =>$parida,
                          'tienecria'   =>$tienecria,
                          'criaviva'    =>$criaviva,
                          'ordenho'     =>$ordenho,
                          'detectacelo' =>$detectacelo,
                          'updated_at'  =>$timesTamps
                         ]);   
            }          
       # return back()->with('msj', 'Registro agregado satisfactoriamente');  
        return redirect()->route('ciclo.detalle',[$id_finca,$id,$id_ciclo])->with('msj', 'Registro agregado satisfactoriamente');   
    }

    public function eliminar_prenez($id_finca, $id, $id_ciclo, $id_serie, $id_prenez)
    {

        $timesTamps = Carbon::now()->toDateTimeString();

        $series = \App\Models\sganim::findOrFail($id_serie);

        $prenezEliminar = \App\Models\sgprenhez::findOrFail($id_prenez);

        $fechaRegistroPrenez = $prenezEliminar->fregp;

        try {
                $prenezEliminar->delete();
           
                $prenezHistoricoEliminar = DB::table('sgprenhez_historicos')
                ->where([
                        ['id_serie','=',$id_serie],
                        ])
                ->whereDate('fregp',$prenezEliminar->fregp)
                ->delete();
            
             $countprenez =  DB::table('sgprenhez_historicos')
                 ->whereDate('fregp',$fechaRegistroPrenez)
                 ->where([
                         ['id_finca','=', $id_finca],
                         ['id_ciclo','=', $id_ciclo],
                         ])
                 ->count(); 

             $nroprenez = DB::table('sghistoricotemprepros')
                 ->whereDate('fecharegistro',$fechaRegistroPrenez)
                 ->where([
                         ['id_finca','=', $id_finca],
                         ['id_ciclo','=', $id_ciclo],
                         ])
                 ->update(['nropre'     =>$countprenez,
                           'updated_at' =>$timesTamps
                          ]); 			

            /*
            * Recalcular el numero de preñez y actualizar en la tabla sganim
            */

            $ultimafechaprenez = DB::table('sgprenhez_historicos')
                ->select(DB::raw('MAX(fepre) as ultprenez'))
                ->where([
                        ['serie', '=', $series->serie],
                        ['id_finca','=',$id_finca],
                        ])
                ->get();
			
			foreach ($ultimafechaprenez as $key) {
                $ultprenez = $key->ultprenez;
            }	
            
            $loteMonta = DB::table('sglotemontas')
                ->where('id_ciclo','=',$id_ciclo)
                ->get();

            foreach ($loteMonta as $key ) {

                $id_lotemonta = $key->id_lotemonta;

                $monta = DB::table('sgmontas')
                    ->where([
                            ['id_serie','=',$id_serie],
                            ['id_lotemonta','=', $id_lotemonta],    
                            ])
                    ->get();

                foreach ($monta as $key) {
                    $idtipoentrante = $key->idtipoentrante;
                    $tipologia_salida = $key->tipologia_salida;
                }        

                $tipologia = \App\Models\sgtipologia::findOrFail($idtipoentrante);


                if ($monta->count()>0) {
			        /*
		            * Actualizamos la tabla de monta con el nombre de tipologia nueva o saliente a null ya que la tipologia saliente depende de la preñez.
		            */	
                    $tipoSaliente = DB::table('sgmontas')
                        ->where([
                                ['id_serie','=',$id_serie],
                                ['id_lotemonta','=', $id_lotemonta],
                                ])
                        ->update(['tipologia_salida'=>null,
                                  'updated_at'=>$timesTamps  
                                 ]);		
                }
            }

            $nroMonta = $series->nro_monta - 1;
	       	/*
       		* Actualizamos la tabla sganims y los parametros tipologicos.
       		*/
       		$ultimovezprenada = DB::table('sganims')
                ->where([
                        ['id','=',$id_serie],
                        ['id_finca','=', $id_finca],
                        ])
                ->update(['fecupre'     =>$ultprenez,
                         'id_tipologia' =>$idtipoentrante,
                         'tipo'         =>$tipologia->nombre_tipologia,
                         'tipoanterior' =>null,
                         'prenada'      =>$tipologia->prenada,
                         'parida'       =>$tipologia->parida,
                         'tienecria'    =>$tipologia->tienecria,
                         'criaviva'     =>$tipologia->criaviva,
                         'ordenho'      =>$tipologia->ordenho,
                         'nro_monta'    =>$nroMonta, 
                         'detectacelo'  =>$tipologia->detectacelo,
                         'updated_at'   =>$timesTamps
                        ]);

            return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }

    }
    /*Fin - Preñez*/   


    # Es enviado desde el modal de sweetAlert2, con Ajax
    public function prenez_automatic (Request $request, $id_finca, $id, $id_ciclo, $id_serie)
    {
    
        Gate::authorize('haveaccess','prenez_ft.crear');

        $timesTamps = Carbon::now()->toDateTimeString();
        #Obtenemos el modelo de la serie, tabla Sganims
        $series = \App\Models\sganim::findOrFail($id_serie);

        # Buscamos el metodo 
        $metodo = \App\Models\sgtipomonta::findOrFail($request->metodo);
        
        #Ahora validamos; Si la preñez es no culminada, Guardamos en PNC
        # La Información de Preñez no Culminada.
        $fechaHoy   = Carbon::now()->format('Y-m-d');
        
        $causa      = "Desconocida";
        $diaprenez  = (is_null($request->mesesprenez_a)) ? $request->dias_prenez_a: $request->mesesprenez_a*30; # Aqui los meses lo llevamos a días.

        $estemporada = 1; # Es un registro que proviene de la temporada
        
        $data = null; 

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

        # Buscaos los valores de los trimestres segun la especie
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


        #hardcode esto no cambia 
        if (($diaprenez >=1) and ($diaprenez<=$t1)) {
            $trimestre = $t1_name;
        }

        if( ($diaprenez>$t1) and ($diaprenez<=$t2) ){
            $trimestre = $t2_name;
        }
        
        if( ($diaprenez>$t2) and ($diaprenez<=$t3) ){

            $trimestre = $t3_name;
        }

        #Aqui si el metodo es Inseminación
        if ($request->metodo_prenez == 1) {
            
            # Se obtienen los valores de Toro Pajuela, Toro Tempo y Inseminador
            $toropaj        = $toropaj;
            $torotemp       = $torotemp;
            $nomi           = $nomi;    

        } else {
            
            #Se pasa los valores a nulo porque se trata de una monta natural 
            $toropaj = null;
            $torotemp = null;
            $nomi = null; 
        }
        
        $observacion = "Preñez no concluida, registro automático de preñez"; #hardcod
        
        # 1. Con los datos de la preñez actual registramos la preñez no concluida

        $prenezNoCulminada = new \App\Models\sgpartosnc;

            $prenezNoCulminada->id_serie    = $id_serie;
            $prenezNoCulminada->serie       = $request->serie_a;
            $prenezNoCulminada->fecregistro = $request->fecharegistro;
            $prenezNoCulminada->diaprenez   = $diaprenez;
            $prenezNoCulminada->trimestre   = $trimestre;
            $prenezNoCulminada->causa       = $causa;
            $prenezNoCulminada->obser       = $observacion;
            $prenezNoCulminada->estemporada = $request->estemporada_a;
            $prenezNoCulminada->id_ciclo    = $id_ciclo;
            $prenezNoCulminada->tempid      = $id;

            $prenezNoCulminada->id_finca    = $id_finca;

        $prenezNoCulminada->save();
        
        #2.- Update tabla sgprenhez_historicos 
        $pre_culminada = 0; # Aqui se afirma que la preñez actual se  trata de una preñez No Concluida
        
        $updatePrenezHist = DB::table('sgprenhez_historicos')
                ->where([
                          ['id_serie','=', $id_serie],
                        ])
                ->whereDate('fregp',$request->fecharegistro_a)
                ->update([
                            'pre_culminada'=>$pre_culminada,
                            'razon'        =>"NC", 
                            'updated_at'  =>$timesTamps  
                         ]); 
        
        #3 update de la tabla sgmvmadres
        $fecsistema = Carbon::now()->format('Y-m-d');
        
        # 3.1.- Buscamos en la tabla sgpartonc para obtener la cantidad de 
        # Preñeces no concluida y la fecha más actual de regstro de PNC 

        $prenezNoConcluida = DB::table('sgpartosncs')
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie',$id_serie],
                    ])
            ->get();

        $cantPrenezNc   = $prenezNoConcluida->count();
        $npartoNc       = $cantPrenezNc + 1; 
        $ultPartoNc     = $prenezNoConcluida->max('fecregistro'); 

        # 3.2.- Actualizamos la tabla
        $updateMvMadre = DB::table('sgmvmadres')
            ->where([
                    ['id_serie',$id_serie],
                    ['id_finca',$id_finca],
                    ])
            ->update(['lote'        =>$series->nombrelote,
                      'npartonc'    =>$npartoNc,
                      'fecupartonc' =>$ultPartoNc,
                      'updated_at'  =>$timesTamps
                    ]); 


        # 4.- Actualizamos con los datos de la nueva preñez.
        $pre_culminada = null; # Aqui se afirma que la preñez es nueva por eso es null 
        
        $toropaj        = $toropaj;
        $torotemp       = $torotemp;
        $nomi           = $nomi;   

        $nuevaPrenez = DB::table('sgprenhezs')
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie',$id_serie],
                    ])
            ->update(['fregp' =>$request->fecharegistro,
                      'fepre' =>$request->festipre,
                      'fecas' =>$request->faprosecado,
                      'fecap' =>$request->faproparto,
                      'intdiaabi' =>$request->ida,
                      'intestpar' =>$request->ier,
                      'pesopre'   =>$request->pesoactual,
                      'mesespre'  =>$request->mesesprenez,
                      'dias_prenez' =>$request->diaprenez,
                      'metodo'      =>$metodo->nombre,
                      'toropaj'     =>$toropaj,
                      'torotemp'    =>$torotemp,
                      'nomi'        =>$nomi,
                      'pre_culminada' =>$pre_culminada,
                      'estemporada'   =>$estemporada,
                      'tempid'        =>$id,
                      'data'          =>$data,
                      'razon'         =>null,
                      'updated_at'    =>$timesTamps  
                    ]);     

        # 5.- Creamos un nuevo registros en historco de preñez    
        $prenezHistorial = new \App\Models\sgprenhez_historico;

            $prenezHistorial->id_serie  = $id_serie;
            $prenezHistorial->serie     = $request->serie;
            $prenezHistorial->fecap     = $request->faproparto;
            $prenezHistorial->fecas     = $request->faprosecado;
            $prenezHistorial->fecser    = $request->fecus;

            $prenezHistorial->toropaj   = $toropaj;
            $prenezHistorial->nomi      = $nomi;
            $prenezHistorial->torotemp  = $torotemp;

            $prenezHistorial->fregp     = $request->fecharegistro;
            $prenezHistorial->intdiaabi = $request->ida;
            $prenezHistorial->intestpar = $request->ier;
            $prenezHistorial->pesopre   = $request->pesoactual;

            $prenezHistorial->dias_prenez   = $request->diaprenez;
            $prenezHistorial->mesespre      = $request->mesesprenez;
            $prenezHistorial->metodo        = $metodo->nombre;
            $prenezHistorial->fepre         = $request->festipre;

            $prenezHistorial->razon         = null;
            $prenezHistorial->tempid        = $id;

            $prenezHistorial->id_ciclo = $id_ciclo;
            $prenezHistorial->id_finca = $id_finca;

            $prenezHistorial->estemporada   = $estemporada;

        $prenezHistorial-> save(); 
    
        #6.- Actualizamos la tabla sgmvmadres

        $upMvMadreRegNew = DB::table('sgmvmadres')
            ->where([
                    ['id_serie',$id_serie],
                    ['id_finca',$id_finca],
                    ])
            ->update(['lote'        =>$series->nombrelote,
                      'faproxparto' =>$request->faproparto,
                      'IDA'         =>$request->ida,
                      'fepre'       =>$request->festipre,
                      'fecs'        =>$request->faprosecado,
                      'fecup'       =>$request->festipre,
                      'updated_at'  =>$timesTamps
                    ]);         

        # 7.- Insert en la tabla sgmv1
        $casoP = "PREÑ"; //hardcode
        
        $mv1Nueva = new \App\Models\sgmv1;

            $mv1Nueva->id_serie     = $id_serie;
            $mv1Nueva->codmadre     = $series->serie;
            $mv1Nueva->serie_hijo   = null;
            $mv1Nueva->caso         = $casoP;
            $mv1Nueva->id_finca     = $id_finca;                        

        $mv1Nueva->save();  

        # 8.- Actualizamos la tabla historico de temporada
        # contamos las preñeces no concluidas
        $countpnc =  DB::table('sgpartosncs')
            ->where([
                    ['fecregistro','=',$request->fecharegistro],
                    ['id_finca','=', $id_finca],
                    ['id_ciclo','=', $id_ciclo],  
                    ])
            ->count(); 

        $nropartnc = DB::table('sghistoricotemprepros')
            ->where([
                    ['fecharegistro','=',$request->fecharegistro],
                    ['id_finca','=', $id_finca],
                    ['id_ciclo','=', $id_ciclo],   
                    ])
            ->update(['nropartnc'   =>$countpnc,
                      'updated_at'  =>$timesTamps  
                     ]); 

        # 9.- Actualizamos la tabla sganim
        $ultimaPrenez = DB::table('sganims')
                        ->where([
                                ['id','=',$id_serie],
                                ['id_finca','=', $id_finca],
                                ])
                        ->update(['fecupre' =>$request->fecharegistro,
                                  'edad'        =>$request->edad,
                                  'updated_at'  =>$timesTamps
                                ]);                         

        #return back()->with('msj', 'Registro agregado satisfactoriamente');  
        return redirect()->route('ciclo.detalle',[$id_finca,$id,$id_ciclo])->with('msj', 'Registro agregado satisfactoriamente');    
    } 

    /*
    *--> Controladores de Parto
    */
    public function parto(Request $request, $id_finca, $id, $id_ciclo, $id_serie)
    {

        $timesTamps = Carbon::now()->toDateTimeString();

        #Se busca la finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);
        
        $usuario = \App\Models\User::all();

        $tipomonta = \App\Models\sgtipomonta::get();

        $series = \App\Models\sganim::findOrFail($id_serie);

        $condicorpo = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

        $condiCorpoCria = \App\Models\sgcondicioncorporal::all();

        $loteEstrategico = \App\Models\sglote::where('id_finca', '=', $id_finca)
            ->where('tipo', '=', "Estrategico")->get();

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

        # Buscaos los valores de los trimestres segun la especie
        $trimestreG = DB::table('sgtrimestregestacions')
            ->where([
                    ['especie_id',$especie_finca],
                    ])
            ->get();
 
        if($trimestreG->count()>0){
             #Si existe el parametro de reproduccion
             foreach($trimestreG as $value){
                 $t1 = $value->t1;
                 $t2 = $value->t2;
                 $t3 = $value->t3; 
             }
        } else {    
            return back()->with('msj_t','tG');
        }   

        $tipologia = \App\Models\sgtipologia::where([
                        ['id_especie',$especie_finca],
                        ])->get();

        # Obtenemos los parámetros como el tiempo de gestacion segun la finca y la especie.
        $pR = DB::table('sgparametros_reproduccion_animals')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->get();

        #Si existe el parametro de reproduccion
        foreach($pR as $value){
           $tiempoGestacion     = $value->tiempogestacion; 
           $tiempoLimit         = $value->tiempolimite;
           $diasAproxPartoIni   = $value->dapi;
           $diasAproxPartoFin   = $value->dapf;
           $tgesta              = $value->tiempogestacion; 
        }
        
        $pP = \App\Models\sgparametros_reproduccion_leche::where('id_finca', '=', $finca->id_finca)->get();
            
        foreach ($pP as $key) {
                //$tgesta = Tiempo de Gestación (días)
                $tsecado = $key->diassecado; 
        }   

        # Buscar la informacion de preñez. 
        $ultimaprenez = DB::table('sgprenhezs')  
            ->select(DB::raw('MAX(fepre) as ultprenez'))
            ->where([
                    ['serie', '=', $series->serie],
                    ['id_finca','=',$id_finca],
                    ])
            ->get();

        # Recorremos el array para saber si tiene algo el campo    
        foreach ($ultimaprenez as $value) {
            $ultprenez = $value->ultprenez;   
        }  

        $existePrenez   = 0; # false
        $estemporada    = 0; 
        $toroPajuela    = null;
        $toroTemporada  = null;
        $data           = null;
        $preCulminada   = null;

        if ( !is_null($ultprenez) || !empty($ultprenez) ){
          
            # Calculamos el tiempo de preñez que lleva la serie
            $tp = Carbon::parse($ultprenez)->diffInDays(Carbon::now());    

            $datosUltimaPrenez = DB::table('sgprenhezs')
                ->where([
                        ['serie', '=', $series->serie],
                        ['id_finca','=',$id_finca],
                        ['pre_culminada','=',null],
                        ])
                ->whereDate('fepre',$ultprenez)
            ->get(); 

            # Como se validó que existe, verificamos si está activa
            if ($datosUltimaPrenez->count()>0) {
                # La preñez existe y está activa 
                #Obtenemos los datos de la preñez necesarios para los registros
                foreach ($datosUltimaPrenez as $dup) {
                    $toroPajuela    = $dup->toropaj;
                    $toroTemporada  = $dup->torotemp;
                    $data           = $dup->data;
                    $preCulminada   = $dup->pre_culminada;
                }
                $existePrenez       = 1; # true
            } 
        } 

        $metodo = DB::table('sgtipomontas')
            ->where('id','=',$ciclo->id_tipomonta)
            ->get();

        foreach ($metodo as $key) {
            $idtipomonta    = $key->id;
            $nombre_monta   = $key->nombre; 
        }   
    
        #Hardcode
        $tipo_monta = strrchr($nombre_monta, "Inseminación Artificial / Monta Controlada");

        # Vemos el tipo de metodo y lo validamos con el metedo strrchr que busca coincidencia en una cadena. 
        if ($nombre_monta <> $tipo_monta ) {
        
            # Aqui vamos a buscar toros incuidos

            #1.1.- Con los ciclos obtenemos los id_lotemonta que sean distinto al lote donde se está incluyendo el  animal
        
            $loteMonta = DB::table('sglotemontas')
                ->where([
                        ['id_ciclo',$id_ciclo],
                        ])
                ->pluck('id_lotemonta');
        
            $toroEnMonta = DB::table('sgmontas')
                ->select('sgmontas.id_serie', 'sgmontas.serie', 'sgmontas.idtipoentrante', 'sgmontas.id_lotemonta','sgtipologias.sexo')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sgmontas.idtipoentrante')
                ->whereIn('sgmontas.id_lotemonta', $loteMonta)
                ->where([
                        ['sgtipologias.sexo',1], #Obtendriamos >0 si existen toros en el lote sino vacío  
                        ])
                ->get();

            if (!($toroEnMonta->count()>0)) {

                return back()->with('sintoro','sintoro'); 
            }                    
        }     

        $pMin   = $tipologia->min('peso');
        $pProm  = $tipologia->avg('peso');
        $pMax   = $tipologia->max('peso');                         

    	#Se calcula con la herramienta carbon la edad
        $year = Carbon::parse($series->fnac)->diffInYears(Carbon::now());
    	#Se multiplica los años obtendios por 12 para saber los meses de la cantidad de años.
        $dt = $year*12;
    	#se restan los meses para obtener los meses transcurridos. 
        $months = Carbon::parse($series->fnac)->diffInMonths(Carbon::now()) - $dt;
    	# se pasa a la variable edad, para guardar junto a la información que proviene del form.
        $edad = $year."-".$months;
        #***********************************************

        $causamuerte = \App\Models\sgcausamuerte::all(); 

        $raza = \App\Models\sgraza::findOrFail($series->idraza);

        $razacria = \App\Models\sgraza::all(); 

        $celos = \App\Models\sgcelo::where('id_serie','=',$id_serie)
            ->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)
            ->paginate(5);

        $parto = \App\Models\sgparto::where('id_serie','=',$id_serie)

            ->orderBy('fecpar','DESC')
            ->where('id_finca','=',$id_finca)->paginate(7);

        $colorpelaje = \App\Models\colorescampo::get();	
  
        if ( !is_null($toroPajuela) && is_null($preCulminada) ) {
            $servicioActivo = 1;
        } else {
            $servicioActivo = 0;
        }
         
        $prenhez = \App\Models\sgprenhez::whereDate('fepre','=',$ultprenez)
            ->where([
                    ['serie', '=', $series->serie],
                    ['id_finca','=',$id_finca],
                    ])

            ->get();

        if ($prenhez->count()>0) {
            foreach ($prenhez as $key) {
                $festipre    = $key->fepre;
                $ieep    = $key->intestpar;
                $ida     = $key->intdiaabi;
                $faprosecado = $key->fecas; 
                $faproparto  = $key->fecap;
                $pre_culminada = $key->pre_culminada;
            }
        }else{
            $festipre    = null;
            $ieep    = null;
            $ida     = null;
            $faprosecado = null; 
            $faproparto  = null;
            $pre_culminada = -1; # Hardcode para la existencia de la variable de comprobacion.
        }    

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
        
        $diasprenez = Carbon::parse($festipre)->diffInDays(Carbon::now()); 
        $mesesprenez = Carbon::parse($festipre)->diffInMonths(Carbon::now());
    
        $estemporada = 1; # Indica que es un registro de temporada          
        $fechaHoy = Carbon::now()->format('Y-m-d');

        $fechAproxPartoIni = (!is_null($ultprenez)) ? Carbon::parse($ultprenez)->addDays($diasAproxPartoIni)->toDateString() : null ;
        $fechAproxPartoFin = (!is_null($ultprenez)) ? Carbon::parse($ultprenez)->addDays($diasAproxPartoFin)->toDateString() : null ;
 

        return view('reproduccion.formulario_parto', get_defined_vars());
    }

    public function crear_parto(Request $request, $id_finca, $id, $id_ciclo, $id_serie)
    {      

        $finca = \App\Models\sgfinca::findOrFail($id_finca);
        $timesTamps = Carbon::now()->toDateTimeString();

        
        $cont = count($finca->sgespecies);
   
        if ($cont>0) {
            foreach ($finca->sgespecies as $key ) {
                $especie_finca = $key->id;    
            }

        } else {
            $especie_finca = null;    
        }

        $pR = DB::table('sgparametros_reproduccion_animals')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->get();

        if($pR->count()>0){
          
           foreach($pR as $value){
               $tiempoGestacion     = $value->tiempogestacion; 
               $tiempoLimit         = $value->tiempolimite;
               $tiempoHolgura       = $value->tiempoholgura;
               $diasAproxPartIni    = $value->dapi;
               $diasAproxPartFin    = $value->dapf;    
           }
        } else {
            return back()->with('msj_p','pR');
        }   
        
        $tiempoGesta = (int) $tiempoGestacion;

        #$tGesta = $request->tgesta; 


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

        $ciclo      = \App\Models\sgciclo::findOrFail($id_ciclo);
        $tipomonta  = \App\Models\sgtipomonta::findOrFail($ciclo->id_tipomonta);
        $series     = \App\Models\sganim::findOrFail($id_serie);
        $raza       = \App\Models\sgraza::findOrFail($series->idraza);
        $condicion  = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

        $series_id = $series->id; 
        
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
                    ['sganims.id',$id_serie],
                    ])
            ->get(); 

        $fechaUltimoIee = $ieeCalculo->max('fepre','fecpar','fecregistro','fecr','fecha', 'fechr');

        if ( !is_null($request->fnac) ) {
            $fecParto = $request->fnac;
        } elseif ( !is_null($request->fnacmuerte) ) {
            $fecParto = $request->fnacmuerte;
        } elseif ( !is_null($request->fnac2) ) {
            $fecParto = $request->fnac2;
        } elseif ( !is_null($request->fnacmuerte2) ) {
            $fecParto = $request->fnacmuerte2;
        } elseif ( !is_null($request->fnac) and ! is_null($request->fnacmuerte2)  ) {
            $fecParto = $request->fnac;
        } elseif ( !is_null($request->fnac2) and ! is_null($request->fnacmuerte)  ) {
            $fecParto = $request->fnac2;
        } elseif ( !is_null($request->fnacmuerte) and ! is_null($request->fnacmuerte2)  ) {
            $fecParto = $request->fnacmuerte;
        }

        $ieeDifDias = Carbon::parse($fechaUltimoIee)->diffInDays($fecParto);
        $masMenos = 15;
        
        $datosUltimaPrenez = DB::table('sgprenhezs')  
            ->where([
                    ['id_serie', '=', $series->id],
                    ['id_finca','=',$id_finca],
                    ['pre_culminada', null]
                    ])
            ->orderBy('id','DESC')
            ->get(); 

    

        if ($datosUltimaPrenez->count()>0) {
           
            foreach ($datosUltimaPrenez as $item) {
                $fechEstPren    = $item->fepre;
                $fechEstSecado  = $item->fecas;
                $fechAproxPartoIni = Carbon::parse($fechEstPren)->addDays($diasAproxPartIni)->format('Y-m-d');
                $fechAproxPartoFin = Carbon::parse($fechEstPren)->addDays($diasAproxPartFin)->format('Y-m-d'); 
                $fechAproxParto    = $item->fecap;   
                $fechServ          = $item->fecser;
                $toroPajuela       = $item->toropaj;
                $resp              = $item->nomi;
                $intvDiasAbierto   = $item->intdiaabi;
                $intvEntParto      = $item->intestpar;
                $pesoEnPrenez      = $item->pesopre;
                $mesesPreActual    = Carbon::parse($fechEstPren)->diffInMonths($fecParto);
                $diasPreActual     = Carbon::parse($fechEstPren)->diffInDays($fecParto);
                $metodoPrenez      = $item->metodo;
                $toroTemporada     = $item->torotemp;
                $idCicloPren       = $item->id_ciclo;
                $pre_culminada     = $item->pre_culminada;
                $esTemporada       = $item->estemporada; 
                $tempid            = $item->tempid;
                $tipoIdPrenez      = $item->tipologia_id; 
                $data              = $item->data;
            }
        }else{
            return back()->with('msjpre','sinpre');
        }
        
        if ( !($esTemporada) ){
            return back()->with('msjpre','pre_ft');
        }

        $timeEntrePartoFnac = Carbon::parse($request->fnac)->diffInDays($request->fecup);
    
        if((!is_null($request->fnac)) && ( !is_null($request->fecup) ) && ($timeEntrePartoFnac < $tiempoGesta) ){
            return back()->with('inf','mensaje');
        }
  
        $tGestaCalFnacMuerte = Carbon::parse($request->fnacmuerte)->diffInDays($request->fecup);

        
        if( (!is_null($request->fnacmuerte)) && (!is_null($request->fecup)) && ($tGestaCalFnacMuerte < $tiempoGesta) ){
            return back()->with('inf','mensaje');
        }

           
        $tGestaCalFnac2 = Carbon::parse($request->fnac2)->diffInDays($request->fecup);

        if( (!is_null($request->fnac2)) && (!is_null($request->fecup)) && ($tGestaCalFnac2 < $tiempoGesta) ){
            return back()->with('inf','mensaje');
        }

        $tGestaCalFnacMuerte2 = Carbon::parse($request->fnacmuerte2)->diffInDays($request->fecup);

        if( (!is_null($request->fnacmuerte2)) && (!is_null($request->fecup)) && ($tGestaCalFnacMuerte2 < $tiempoGesta) ){
            return back()->with('inf','mensaje');
        }

        $tiempoRealPrenez = Carbon::parse($fecParto)->subDays($tiempoGesta); 

        $partoMorocho   = ($request->tipoparto=="on") ? 1 : 0 ;
        

        # 1-> Validamos que el parto no sea morocho y este en condicion vivo 
        if (!($request->tipoparto=="on") and ($request->condicionnac1==1)) {

            $request->validate([
                'seriecria1'    => ['required',],
                'razacria1'     => ['required',],
                'pesoicria1'    => ['required',],
                'lotecria1'     => ['required',],
                'condicorpocria1'   => ['required',],
                'fnac'              => ['required',],
            ]);
            # Aquí colocamos la Marca Vi para clasificar que ha nacido vivo y Mu que
            # ha nacido muerto
            $marca = "Vi";   # hardcod
            
            $tipoActual = $series->tipo;
            
            # Guardamos en la tabla de partos los registros del form. 
            $caso = "PARTO"; //hardcod

            $buscaSerieParto = DB::table('sgpartos')
                ->where([
                        ['id_finca',$id_finca],
                        ['becer', $request->seriecria1],
                        ])
                ->get(); 

            if ($buscaSerieParto->count()>0) {
                return back()->with('msj_duplicado','duplicado');             
            }

            $buscaSerie = DB::table('sganims')
                ->where([
                        ['id_finca',$id_finca],
                        ['serie', $request->seriecria1],
                        ])
                ->get(); 

            if ($buscaSerie->count()>0) {
                return back()->with('msj_duplicado','duplicado');             
            }

            $buscaChip_Cria1 = DB::table('sganims')
                ->where([
                        ['id_finca',$id_finca],
                        ['chipt_id', $request->chiptid1],
                        ['chipt_id','<>',null],
                        ])
                ->get(); 

            if ($buscaChip_Cria1->count()>0) {
                return back()->with('msj_duplicado','chipduplicado');             
            }

           
            $fecPartoMenos = Carbon::parse($fechAproxPartoIni)->subDays($masMenos);
            $fecPartoMas   = Carbon::parse($fechAproxPartoFin)->addDays($masMenos);

            # 1. Parto (Extemporaneo) Temporada.  
            if( ($diasPreActual>$tiempoLimit) && (is_null($pre_culminada) ) && $fechAproxParto >= $fecPartoMenos && $fechAproxParto <= $fecPartoMas ) {

                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest."~".$toroTemporada."~".$toroPajuela."~".$resp."~".$esTemporada."~".$data."~".$metodoPrenez;
            
                return back()->with('msj_pre',$strParametros);
            }  

            # Parto Extemporaneo pero no es de temporada
            if(is_null($pre_culminada) && $diasPreActual>$tiempoLimit && $fechAproxParto < $fecPartoMenos || $fecParto > $fecPartoMas) {
         
                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest;

                return back()->with('parto_ft',$strParametros);

            }

            # Dias de Prenez son menores al 2do Trimestre
            if ($diasPreActual<=$t2) {
                return back()->with('info', 'int');
            }

            # Parto en tiempo pero no es de temporada
            if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto < $fecPartoMenos || $fecParto > $fecPartoMas) {
                # return bac()->with('msjpre','pre_ft');

                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest;

                return back()->with('parto_ft',$strParametros);

            } 
            

            if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto >= $fecPartoMenos && $fecParto <= $fecPartoMas) {
                       
                $partoNuevo = new \App\Models\sgparto;

                    $partoNuevo->id_serie   = $id_serie;
                    $partoNuevo->serie      = $request->serie;
                    $partoNuevo->tipo       = null;
                    $partoNuevo->estado     = $request->condicorpo;
                    $partoNuevo->edad       = $request->edad;
                    $partoNuevo->tipoap     = $series->tipo;
                    $partoNuevo->fecup      = $request->fecup;

                    # Comienza los datos de la Cría 1 #
                    $partoNuevo->fecpar     = $request->fnac;
                    $partoNuevo->sexo       = $request->sexocria1;
                    $partoNuevo->becer      = $request->seriecria1;
                    $partoNuevo->lotebecerro    = $request->lotecria1;
                    $partoNuevo->obspar         = $request->observa;
                    $partoNuevo->edobece    = $request->condicorpocria1;
                    $partoNuevo->razabe     = $request->razacria1;
                    $partoNuevo->pesoib     = $request->pesoicria1;
                    $partoNuevo->ientpar    = $request->ier;
                    $partoNuevo->marcabec1  = $marca;
                    $partoNuevo->color_pelaje   = $request->colorpelaje;

                    $partoNuevo->id_ciclo   = $idCicloPren;#$id_ciclo;
                    $partoNuevo->id_finca   = $id_finca;
                    $partoNuevo->data       = $data;
                    $partoNuevo->estemporada    = $esTemporada;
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
                    
                    return back()->with('mensaje', 'error');
                }
              
            }else{
                return back()->with('parto','fueralimites');
            }

            $countparto = DB::table('sgpartos')
                    ->where([
                            ['id_finca','=',$id_finca],
                            ['id_serie','=',$id_serie]
                            ])
                    ->count(); 

            $nroparto = DB::table('sghistoricotemprepros')
                    ->whereDate('fecharegistro','=',$request->fnac)
                    ->where([
                            ['id_finca','=', $id_finca],
                            ['id_ciclo','=', $idCicloPren] #$id_ciclo
                            ])
                    ->update(['nropart'=>$countparto,
                              'updated_at'=>$timesTamps  
                             ]);  
            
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

            # Actualizamos si se efectua el parto.
            $tipologia= DB::table('sgtipologias')
                    ->where([
                            ['edad','=',$edad],
                            ['peso','=',$peso],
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
                    $paridaVtr     = $key->parida;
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

            $tipologiaParto = DB::table('sgpartos')
                    ->where([
                            ['id_finca','=',$id_finca],
                            ['id_ciclo','=',$idCicloPren],
                            ['id_serie','=',$id_serie],
                            ])
                    ->update(['tipo'=>$nuevaTipologiaName,
                              'updated_at'=>$timesTamps  
                             ]);        
         
            $servicio = DB::table('sgservs')
                    ->select(DB::raw('MIN(fecha) as fpserv'))
                        ->where([
                                ['id_serie','=',$id_serie],
                                ['id_finca','=',$id_finca],
                                ])
                        ->get();
             
            if ($servicio->count()>0) {
                #Si existe el servicio buscamo la fecha del primer servicio.
                foreach ($servicio as $key) {
                    $fechaPrimerServicio = $key->fpserv;    
                }
            } 

            $fechaPrimerServicio = ($servicio->count()>0) ? $fechaPrimerServicio : null ;

            # Con la fecha del primer servicio buscamo la tipologia primer servicio
            $tipoPrimerServicio = DB::table('sgservs')
                    ->whereDate('fecha','=',$fechaPrimerServicio)
                    ->where([
                            ['id_serie','=',$id_serie],
                            ['id_finca','=',$id_finca]
                            ])
                    ->get();

            if ($tipoPrimerServicio->count()>0) {
 
                foreach ($tipoPrimerServicio as $key) {
                    $id_tipologia    = $key->id_tipologia;
                    $pesops          = $key->peso;      
                }
          
                $tipologia = \App\Models\sgtipologia::findOrFail($id_tipologia);
            } #Fin ./ Tipologia y Edad Cuando se realizó el primer servicio

            $tipops = ($tipoPrimerServicio->count()>0) ? $tipologia->nombre_tipologia : null ;
            $pesops = ($tipoPrimerServicio->count()>0) ? $pesops : null ;

            # Aquí buscamos la fecha del primer servicio donde se generó la preñez  
            $servicioPrimerPrenez = DB::table('sgprenhez_historicos')
                    ->select(DB::raw('MIN(fecser) as fespr'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ['toropaj','<>',null],
                            ])
                    ->orWhere('torotemp','<>',null)
                    ->get();  

            if ( $servicioPrimerPrenez->count()>0) {
                foreach ($servicioPrimerPrenez as $key) {
                    $fechasPr = $key->fespr; 
                }
            }
            $fechasPr = ($servicioPrimerPrenez->count()>0) ? $fechasPr : null ;
            
            $pajuela = DB::table('sgpajus')
                ->where([
                        ['id_finca','=',$id_finca],
                        ['serie','=',$toroPajuela],
                        ])
                ->get();
           
            if ($pajuela->count()>0) {
                foreach ($pajuela as $key) {
                    $idpaju      = $key->id;
                    $razapaju    = $key->nombreraza;
                    $fechanac    = $key->fnac;
                    $nombrepa    = $key->nomb; 
                }
            } 
            
            $nombrepadre = ($pajuela->count()>0) ? $nombrepa : null ;
            $razapadre   = ($pajuela->count()>0) ? $razapaju : null ;
            $fechanacpadre = ($pajuela->count()>0) ? $fechanac : null ;
            $espajuela = ($pajuela->count()>0) ? 1 : 0; 
            $idpaju = ($pajuela->count()>0) ? $idpaju : null ;


            $toroPadrotes = DB::table('sganims')
                ->where([
                        ['id_finca','=',$id_finca],
                        ['serie','=',$toroTemporada],
                        ])
                ->get();

            if ($toroPadrotes->count()>0) {
                foreach ($toroPadrotes as $key) {
                    $razatoro       = $key->idraza;
                    $idtipo         = $key->id_tipologia;
                    $fecnacPadre    = $key->fnac;
                }
            
                $raza       = \App\Models\sgraza::findOrFail($razatoro);
                $tipotoro   = \App\Models\sgtipologia::findOrFail($idtipo);
            } 

            $razapadre  =  ($toroPadrotes->count()>0) ? $raza->nombreraza : null ;
            $tipopadre  = ($toroPadrotes->count()>0) ? $tipotoro->nombre_tipologia: null ;
            $fechanacpadre  = ($toroPadrotes->count()>0) ? $fecnacPadre: null;
             
            # Ubicamosla Edad primer servicio
            $edadPrimerServicio = DB::table('sgservs')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fecha','=', $fechaPrimerServicio)
                    ->get();        

            if ($edadPrimerServicio->count()>0) {
                foreach ($edadPrimerServicio as $key ) {
                    $edadPservicio = $key->edad;
                }
            } 
            
            $edadPservicio =  ($edadPrimerServicio->count()>0) ? $edadPservicio : null ;
           
            $fechaPrimerParto = DB::table('sgpartos')
                    ->select(DB::raw('MIN(fecpar) as fprimerParto'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 

            if ($fechaPrimerParto->count()>0) {
                foreach ($fechaPrimerParto as $key) {
                    $fpParto = $key->fprimerParto; 
                }               
            } 
            $fpParto = ($fechaPrimerParto->count()>0) ? $fpParto : null ;

            $edadPrimerParto = DB::table('sgpartos')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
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
                        ['id_ciclo','=',$idCicloPren],
                        ['id_serie','=',$id_serie],
                        ])
                ->get();

            $nroCelos = $celos->count();    
              
            $fechaPrimerCelo = DB::table('sgcelos')
                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                ->where([
                    ['id_finca','=',$id_finca],
                   # ['id_ciclo','=',$id_ciclo],
                    ['id_serie','=',$id_serie],
                    ])
                ->get(); 
        
            if ( $fechaPrimerCelo->count()>0) {

                foreach ($fechaPrimerCelo as $key) {
                    $fPrimerCelo = $key->fecPrimerCelo;
                }

                $fpCelo = $fPrimerCelo;
                # Se calcula con la herramienta carbon la edad
                $year = Carbon::parse($series->fnac)->diffInYears($fpCelo);    
                $dt = $year*12;
                $months = Carbon::parse($series->fnac)->diffInMonths($fpCelo) - $dt;
                $edadpc = $year."-".$months;
                                
            } 
            $fpCelo = ($fechaPrimerCelo->count()>0) ? $fpCelo : null ;
            $edadpc = ($fechaPrimerCelo->count()>0) ? $edadpc : null ;


            $fechaUltimoCelo = DB::table('sgcelos')
                    ->select(DB::raw('MAX(fechr) as fecUltimoCelo'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_ciclo','=',$idCicloPren],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 
            
            # Comprobamos si el ultimo celo existe.
            
            if ( $fechaUltimoCelo->count()>0 ) {
                foreach ($fechaUltimoCelo as $key) {
                    $fuCelo = $key->fecUltimoCelo;
                }
                $fuc = $fuCelo;
            }   

            $fuc = ( $fechaUltimoCelo->count()>0 ) ? $fuc : null ;
            

            $ultimoCelo = DB::table('sgcelos')
                    ->where([
                            ['id_finca', '=',$id_finca],
                           # ['id_ciclo','=',$id_ciclo],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fechr','=',$fuc)
                    ->get(); 

            if ( ($ultimoCelo->count()>0) ) {
                foreach ($ultimoCelo as $key ) {
                    $ientcel = $key->dias; 
                }   
                $ientcelos = $ientcel;
            } 
            $ientcelos = ($ultimoCelo->count()>0) ? $ientcelos : null ;   
            
            $ultServicio = DB::table('sgservs')
                    ->select(DB::raw('MAX(fecha) as fultservicio'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get();

            if ($ultServicio->count()>0) {
                foreach ($ultServicio as $key) {
                    $fultserv = $key->fultservicio;
                }
            } 

            $fultserv = ($ultServicio->count()>0) ? $fultserv : null ;

            # Ubicamosla iserv del ultimo servicio
            $intServicio = DB::table('sgservs')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fecha','=', $fultserv)
                    ->get();        
            
            if ($intServicio->count()>0 ) {
                foreach ($intServicio as $key ) {
                    $intEntreServ = $key->iers; 
                }   
            } 
            
            $intEntreServ = ($intServicio->count()>0 ) ? $intEntreServ : null ;
            

            $fechaUltimoParto = DB::table('sgpartos')
                    ->select(DB::raw('MAX(fecpar) as fultParto'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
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
                            ['id_serie','=',$id_serie],
                            ])
                ->whereDate('fecpar','=',$fultParto)
                ->get();                        
            
            if ($intervaloEntreParto->count()>0) {
                
                foreach ($intervaloEntreParto as $key) {
                    $intentpart = $key->ientpar; 
                }
            
            } 
            $intentpart = ($intervaloEntreParto->count()>0) ? $intentpart : null ;

            if ( ($intentpart>0) and !($fpCelo==null)  ) {
                # si el Intervalo entre parto existe.
                $difdias = Carbon::parse($fpCelo)->diffInDays($fultParto);
                $iparpc = $intentpart - $difdias;
            } 
            $iparpc = (($intentpart>0) and !($fpCelo==null)) ? $iparpc : null ;

            $sghprodNuevo = new \App\Models\sghprenhez;

                $sghprodNuevo->id_serie     = $id_serie;
                $sghprodNuevo->serie        = $series->serie;
                $sghprodNuevo->tipo         = $tipoAnterior;

                #Condicion de la madres
                $sghprodNuevo->estado   = $condicion->nombre_condicion;
                $sghprodNuevo->raza     = $raza->nombreraza;
                $sghprodNuevo->idraza   = $raza->idraza;
                
                $sghprodNuevo->edad     = $request->edad;
                $sghprodNuevo->nservi   = $series->nservi;
                $sghprodNuevo->tipops   = $tipops;
                $sghprodNuevo->pesps    = $pesops;
                $sghprodNuevo->fecps    = $fechaPrimerServicio;
                $sghprodNuevo->edadps   = $edadPservicio;

                $sghprodNuevo->fecspr      = $fechasPr;
                $sghprodNuevo->codtp       = $toroPajuela;
                $sghprodNuevo->respi       = $resp;
                $sghprodNuevo->torotemp    = $toroTemporada;

                $sghprodNuevo->tipoap  = $series->tipoanterior;
                $sghprodNuevo->fecup   = $fultParto;
                $sghprodNuevo->edadpp  = $edadPp;
                $sghprodNuevo->fecpar  = $request->fnac; //La fecha en que nace la cria

                /*
                * Datos del animal cría 1
                */
                $sghprodNuevo->sexo     = $request->sexocria1;
                $sghprodNuevo->becer    = $request->seriecria1;
                $sghprodNuevo->obspar   = $request->observa;
                $sghprodNuevo->edobece  = $request->condicorpocria1;
                $sghprodNuevo->razabe   = $request->razacria1;
                $sghprodNuevo->pesoib   = $request->pesoicria1;
                $sghprodNuevo->ientpar      = $request->ier;
                $sghprodNuevo->marcabec1    = $marca;

                #Verificamos si viene el padre es pajuela o torotemporada.
                
                $codpadre = (!$toroPajuela==null) ? $toroPajuela : $toroTemporada ;

                if (($toroPajuela==null) and ($toroPajuela==null)) {
                    $codpadre = null; //Se desconoce el valor del codigo del padre; 
                }

                $sghprodNuevo->codp          = $codpadre;
                $sghprodNuevo->razapadre     = $razapadre;
                $sghprodNuevo->nombrepadre   = $nombrepadre;
                $sghprodNuevo->tipopadre     = $tipopadre;
                $sghprodNuevo->fechanacpadre = $fechanacpadre;
                
                $sghprodNuevo->espajuela = $espajuela;

                $sghprodNuevo->fecas        = $fechEstSecado;

                $sghprodNuevo->ncelos   = $nroCelos;
                $sghprodNuevo->fecpc    = $fpCelo;
                $sghprodNuevo->edadpc   = $edadpc;
                $sghprodNuevo->fecuc    = $fuc;

                $sghprodNuevo->ientcel  = $ientcelos;
                $sghprodNuevo->iserv    = $intEntreServ;
                $sghprodNuevo->ientpar  = $intentpart; 

                $sghprodNuevo->iparps = $iparpc;
                $sghprodNuevo->iparpc = $iparpc; 


                $sghprodNuevo->id_temp_repr = $tempid; //Se guarda la temporada de reproduccion.
                $sghprodNuevo->nciclo       = $idCicloPren; #$id_ciclo;
                $sghprodNuevo->id_finca     = $id_finca;

            $sghprodNuevo->save(); 
    
            $fecsistema = Carbon::now(); 
            
            $mv1Nuevo = new \App\Models\sgmv1;

                $mv1Nuevo->id_serie     = $id_serie;
                $mv1Nuevo->codmadre     = $request->serie;
                $mv1Nuevo->serie_hijo   = $request->seriecria1;
                $mv1Nuevo->codpadre     = $codpadre;

                # Como se trata de un parto nuevo vivo, la tipologia viene por calcualda asi
                $tipologiaPartoNuevo = DB::table('sgtipologias')
                        ->where([
                                ['edad','=', 0],
                                ['sexo','=',$request->sexocria1],
                                ['peso','<=',$request->pesoicria1],
                                ['destetado','=',0],
                                ['id_especie', $especie_finca],
                                ]) //hadcode, ya que es un animal que no tiene edad
                        ->get();

                foreach ($tipologiaPartoNuevo as $key) {

                    $idtipoPartNuevo = $key->id_tipologia;
                    $nombreTipo = $key->nombre_tipologia; 

                }

                $mv1Nuevo->tipologia    = $nombreTipo;
                $mv1Nuevo->id_tipo      = $idtipoPartNuevo;

                $mv1Nuevo->caso         = $caso;
                $mv1Nuevo->fecha        = $request->fnac;
                $mv1Nuevo->fecs         = $fecsistema;

                $mv1Nuevo->id_finca = $id_finca;

            $mv1Nuevo->save();
            
            $datosDeVidaNuevo = new \App\Models\sgdatosvida;

                $datosDeVidaNuevo->id_serie     = $id_serie;
                $datosDeVidaNuevo->seriem       = $series->serie;
                $datosDeVidaNuevo->fecha        = $request->fnac;
                $datosDeVidaNuevo->caso         = $caso;
                $datosDeVidaNuevo->nservicios   = $series->nservi;
                $datosDeVidaNuevo->pesps    = $pesops;
                $datosDeVidaNuevo->edadps   = $edadPservicio;
                $datosDeVidaNuevo->codp     = $codpadre;
                $datosDeVidaNuevo->edadpp   = $edadPp;

                $datosDeVidaNuevo->serieh = $request->seriecria1;
                $datosDeVidaNuevo->pespih = $request->pesoicria1;

                $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                
                $datosDeVidaNuevo->diapr   = $retVal;
                $datosDeVidaNuevo->ncelos  = $nroCelos;
                $datosDeVidaNuevo->edadpc  = $edadpc;

                $datosDeVidaNuevo->fecas    = $fechEstSecado;

                $datosDeVidaNuevo->ientpar  = $intentpart; 
                $datosDeVidaNuevo->ientcel  = $ientcelos;
                $datosDeVidaNuevo->iserv    = $intEntreServ;
                $datosDeVidaNuevo->iee      = $ieeDifDias; #Mejorar
                $datosDeVidaNuevo->id_finca = $id_finca;

            $datosDeVidaNuevo->save();          
          

            $partoRegistro = DB::table('sganims')
                    ->where([
                            ['id_finca','=', $id_finca],
                            ['id','=',$id_serie],
                        ])
                    ->update(['nparto'       => $countparto,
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
                            'frealpre'       => $tiempoRealPrenez,
                            'updated_at'     => $timesTamps
                            ]);

            $tipoPartoNuevo = DB::table('sgtipologias')
                    ->where([
                            ['sexo','=',$request->sexocria1],
                            ['edad','=',0],
                            ['peso','<=',$request->pesoicria1],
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

            $razaPartoNuevo = DB::table('sgrazas')
                ->where([
                        ['nombreraza','=',$request->razacria1],
                        ['id_especie', $especie_finca],
                        ])        
                ->get();
        
            foreach ($razaPartoNuevo as $key) {
                $idraza = $key->idraza;     
            }

            $condPartoNuevo = DB::table('sgcondicioncorporals')
                    ->where('nombre_condicion','=',$request->condicorpocria1)
                    ->get();    

            foreach ($condPartoNuevo as $key ) {
                $idcondicion = $key->id_condicion;      
            }   
            
            # Por ultimo Creamos la Ficha de Ganado para la nueva Cría
                        
            $nuevaSerieParto = new \App\Models\sganim;

                $nuevaSerieParto->serie       = $request->seriecria1;
                $nuevaSerieParto->chipt_id    = $request->chiptid1;
                $nuevaSerieParto->sexo        = $request->sexocria1;
                $nuevaSerieParto->nombrelote  = $request->lotecria1;
                $nuevaSerieParto->codmadre    = $series->serie; # Es la Serie que pario
                $nuevaSerieParto->codpadre    = $toroTemporada;
                $nuevaSerieParto->espajuela   = $espajuela; 
                $nuevaSerieParto->pajuela     = $toroPajuela;

                $nuevaSerieParto->fnac        = $request->fnac;
                $nuevaSerieParto->fecr        = $request->fnac;
                $nuevaSerieParto->motivo      = null; 
                $nuevaSerieParto->status      = 1; #Activo
                $nuevaSerieParto->tipo        = $nombreTipo;
                $nuevaSerieParto->color_pelaje  = $request->colorpelaje; 
                $nuevaSerieParto->observa       = $request->observa;
                $nuevaSerieParto->procede       = $finca->nombre;

                $nuevaSerieParto->pesoi      = $request->pesoicria1;
                $nuevaSerieParto->pesoactual = $request->pesoicria1;
                
                $nuevaSerieParto->fulpes        = $request->fnac;
                
                $nuevaSerieParto->destatado     = $destetado;
                $nuevaSerieParto->edad          = "0-0"; #hardcode.
                $nuevaSerieParto->id_tipologia  = $idTipo;
                $nuevaSerieParto->idraza        = $idraza;
                $nuevaSerieParto->id_condicion  = $idcondicion;
                $nuevaSerieParto->lnaci         = $series->nombrelote;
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


        # 2-> Validamos que el parto no sea morocho y este en condicion muerto
        if ( !($request->tipoparto=="on") and ($request->condicionnac1==0) ) {        		
        
            # Validamos los campos que utilizaremos
            $request->validate([
                'fnacmuerte'        => ['required',],
                'muerterazacria1'   => ['required',],
                'causamuerte1'      => ['required',],
            ]);
            
            # Aquí colocamos la Marca Mu para clasificar que ha nacido vivo y Mu que
            # ha nacido muerto
            $marca = "Mu"; 	 // hardcod
            
            
            # es importante buscar la tipología actual que es la misma que tiene
            # antes del parto
            
            $tipoActual = $series->tipo;

            /*
            * 2-> Guardamos en la tabla de partos los registros del form. 
            */	 
            $caso = "NAC. M"; //hardcod

            $fecPartoMenos = Carbon::parse($fechAproxPartoIni)->subDays($masMenos);
            $fecPartoMas   = Carbon::parse($fechAproxPartoFin)->addDays($masMenos);


            
            # 1. Parto (Extemporaneo) Temporada.  
            if( ($diasPreActual>$tiempoLimit) && (is_null($pre_culminada) ) && $fechAproxParto >= $fecPartoMenos && $fechAproxParto <= $fecPartoMas ) {

                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest."~".$toroTemporada."~".$toroPajuela."~".$resp."~".$esTemporada."~".$data."~".$metodoPrenez;
            
            
                return back()->with('msj_pre',$strParametros);
            }  

            # Parto Extemporaneo pero no es de temporada
            if(is_null($pre_culminada) && $diasPreActual>$tiempoLimit && $fechAproxParto < $fecPartoMenos || $fecParto > $fecPartoMas) {
         
                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest;

                return back()->with('parto_ft',$strParametros);

            }

            # Dias de Prenez son menores al 2do Trimestre
            if ($diasPreActual<=$t2) {
                return back()->with('info', 'int');
            }

            # Parto en tiempo pero no es de temporada
            if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto < $fecPartoMenos || $fecParto > $fecPartoMas) {
                # return bac()->with('msjpre','pre_ft');

                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest;

                return back()->with('parto_ft',$strParametros);

            } 


            if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto >= $fecPartoMenos && $fecParto <= $fecPartoMas) {
                                 
                $partoNuevo = new \App\Models\sgparto;

                    $partoNuevo->id_serie   = $id_serie;
                    $partoNuevo->serie      = $request->serie;
                    $partoNuevo->tipo       = null;
                    $partoNuevo->estado     = $request->condicorpo;
                    $partoNuevo->edad       = $request->edad;
                    $partoNuevo->tipoap     = $series->tipo;
                    $partoNuevo->fecup      = $request->fecup;

                    # Comienza los datos de la Cría 1 #
                    $partoNuevo->fecpar     = $request->fnacmuerte;
                    $partoNuevo->causanm    = $request->causamuerte1;
                    $partoNuevo->razabe     = $request->muerterazacria1;
                    $partoNuevo->obsernm    = $request->observamuerte1;

                    $partoNuevo->ientpar    = $request->ier;
                    $partoNuevo->marcabec1  = $marca;

                    $partoNuevo->id_ciclo   = $idCicloPren; #$id_ciclo;
                    $partoNuevo->id_finca   = $id_finca;
                    $partoNuevo->data       = $data;
                    $partoNuevo->estemporada = $esTemporada;
                    $partoNuevo->tempid      = $tempid;

                        try{
                            $partoNuevo-> save();
                            #Se Cambian los parametros tipologicos para cambio e tipologia
                            $pario          = 1;  
                            $tienesucria    = 1;
                            $crianacioviva  = 0; 
                            $prenez         = 0;    
                        }catch (\Illuminate\Database\QueryException $e){
                                #Se devuelven los cambios en caso de haber un error.
                            $pario = 0;  
                            $tienesucria = 0;
                            $crianacioviva = 0; 
                            $prenez = 1;
                            return back()->with('mensaje', 'error');
                        }
            }else{
                return back()->with('parto','fueralimites');
            }   

            # Buscamos el numero de partos que lleva el vientre
            $countparto = DB::table('sgpartos')
                    ->where([
                            ['id_finca','=',$id_finca],
                            ['id_serie','=',$id_serie]
                            ])
                    ->count(); 

            $nroparto = DB::table('sghistoricotemprepros')
                    ->whereDate('fecharegistro','=',$request->fnacmuerte)
                    ->where([
                            ['id_finca','=', $id_finca],
                            ['id_ciclo','=', $idCicloPren],
                            ])
                    ->update(['nropart'=>$countparto,
                              'updated_at'=>$timesTamps  
                             ]); 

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
            
            $tipoAnterior = $tipologiaName;
            $nroMonta = $series->nro_monta;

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
                        ['id_especie',$especie_finca]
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
            
            $tipologiaParto= DB::table('sgpartos')
                ->where([
                        ['id_finca','=',$id_finca],
                        ['id_ciclo','=',$id_ciclo],
                        ['id_serie','=',$id_serie],
                        ])
                ->update(['tipo'=>$nuevaTipologiaName,
                          'updated_at'=>$timesTamps  
                         ]);        
            
             $servicio = DB::table('sgservs')
                    ->select(DB::raw('MIN(fecha) as fpserv'))
                        ->where([
                                ['id_serie','=',$id_serie],
                                ['id_finca','=',$id_finca],
                                ])
                        ->get();
             
            if ($servicio->count()>0) {
                #Si existe el servicio buscamo la fecha del primer servicio.
                foreach ($servicio as $key) {
                    $fechaPrimerServicio = $key->fpserv;    
                }
            } 

             $fechaPrimerServicio = ($servicio->count()>0) ? $fechaPrimerServicio : null ;

            # Con la fecha del primer servicio buscamo la tipologia primer servicio
            $tipoPrimerServicio = DB::table('sgservs')
                    ->whereDate('fecha','=',$fechaPrimerServicio)
                    ->where([
                            ['id_serie','=',$id_serie],
                            ['id_finca','=',$id_finca]
                            ])
                    ->get();

            if ($tipoPrimerServicio->count()>0) {
 
                foreach ($tipoPrimerServicio as $key) {
                    $id_tipologia    = $key->id_tipologia;
                    $pesops          = $key->peso;      
                }
          
                $tipologia = \App\Models\sgtipologia::findOrFail($id_tipologia);
            } #Fin ./ Tipologia y Edad Cuando se realizó el primer servicio

            $tipops = ($tipoPrimerServicio->count()>0) ? $tipologia->nombre_tipologia : null ;
            $pesops = ($tipoPrimerServicio->count()>0) ? $pesops : null ;
                    
            # Aquí buscamos la fecha del primer servicio donde se generó la preñez  
            $servicioPrimerPrenez = DB::table('sgprenhez_historicos')
                    ->select(DB::raw('MIN(fecser) as fespr'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ['toropaj','<>',null],
                            ])
                    ->orWhere('torotemp','<>',null)
                    ->get();  

            if ( $servicioPrimerPrenez->count()>0) {
                foreach ($servicioPrimerPrenez as $key) {
                    $fechasPr = $key->fespr; 
                }
            }
            $fechasPr = ($servicioPrimerPrenez->count()>0) ? $fechasPr : null ;
            
            $pajuela = DB::table('sgpajus')
                ->where([
                        ['id_finca','=',$id_finca],
                        ['serie','=',$toroPajuela],
                        ])
                ->get();
           
            if ($pajuela->count()>0) {
                foreach ($pajuela as $key) {
                    $idpaju      = $key->id;
                    $razapaju    = $key->nombreraza;
                    $fechanac    = $key->fnac;
                    $nombrepa    = $key->nomb; 
                }
            } 
            
            $nombrepadre = ($pajuela->count()>0) ? $nombrepa : null ;
            $razapadre   = ($pajuela->count()>0) ? $razapaju : null ;
            $fechanacpadre = ($pajuela->count()>0) ? $fechanac : null ;
            $espajuela = ($pajuela->count()>0) ? 1 : 0; 
            $idpaju = ($pajuela->count()>0) ? $idpaju : null ;


            $toroPadrotes = DB::table('sganims')
                ->where([
                        ['id_finca','=',$id_finca],
                        ['serie','=',$toroTemporada],
                        ])
                ->get();

            if ($toroPadrotes->count()>0) {
                foreach ($toroPadrotes as $key) {
                    $razatoro       = $key->idraza;
                    $idtipo         = $key->id_tipologia;
                    $fecnacPadre    = $key->fnac;
                }
            
                $raza       = \App\Models\sgraza::findOrFail($razatoro);
                $tipotoro   = \App\Models\sgtipologia::findOrFail($idtipo);
            } 

            $razapadre  =  ($toroPadrotes->count()>0) ? $raza->nombreraza : null ;
            $tipopadre  = ($toroPadrotes->count()>0) ? $tipotoro->nombre_tipologia: null ;
            $fechanacpadre  = ($toroPadrotes->count()>0) ? $fecnacPadre: null;

             # Ubicamosla Edad primer servicio
            $edadPrimerServicio = DB::table('sgservs')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fecha','=', $fechaPrimerServicio)
                    ->get();        

            if ($edadPrimerServicio->count()>0) {
                foreach ($edadPrimerServicio as $key ) {
                    $edadPservicio = $key->edad;
                }
            } 
            
            $edadPservicio =  ($edadPrimerServicio->count()>0) ? $edadPservicio : null ;
           
            $fechaPrimerParto = DB::table('sgpartos')
                    ->select(DB::raw('MIN(fecpar) as fprimerParto'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 

            if ($fechaPrimerParto->count()>0) {
                foreach ($fechaPrimerParto as $key) {
                    $fpParto = $key->fprimerParto; 
                }               
            } 
            $fpParto = ($fechaPrimerParto->count()>0) ? $fpParto : null ;

            $edadPrimerParto = DB::table('sgpartos')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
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
                        ['id_ciclo','=',$idCicloPren],
                        ['id_serie','=',$id_serie],
                        ])
                ->get();

            $nroCelos = $celos->count();  

            $fechaPrimerCelo = DB::table('sgcelos')
                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                ->where([
                    ['id_finca','=',$id_finca],
                   # ['id_ciclo','=',$id_ciclo],
                    ['id_serie','=',$id_serie],
                    ])
                ->get(); 
        
            if ( $fechaPrimerCelo->count()>0) {

                foreach ($fechaPrimerCelo as $key) {
                    $fPrimerCelo = $key->fecPrimerCelo;
                }

                $fpCelo = $fPrimerCelo;
                # Se calcula con la herramienta carbon la edad
                $year = Carbon::parse($series->fnac)->diffInYears($fpCelo);    
                $dt = $year*12;
                $months = Carbon::parse($series->fnac)->diffInMonths($fpCelo) - $dt;
                $edadpc = $year."-".$months;
                                
            } 
            $fpCelo = ($fechaPrimerCelo->count()>0) ? $fpCelo : null ;
            $edadpc = ($fechaPrimerCelo->count()>0) ? $edadpc : null ;


            $fechaUltimoCelo = DB::table('sgcelos')
                    ->select(DB::raw('MAX(fechr) as fecUltimoCelo'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_ciclo','=',$idCicloPren],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 
            
            # Comprobamos si el ultimo celo existe.
            
            if ( $fechaUltimoCelo->count()>0 ) {
                foreach ($fechaUltimoCelo as $key) {
                    $fuCelo = $key->fecUltimoCelo;
                }
                $fuc = $fuCelo;
            }   

            $fuc = ( $fechaUltimoCelo->count()>0 ) ? $fuc : null ;


            $ultimoCelo = DB::table('sgcelos')
                    ->where([
                            ['id_finca', '=',$id_finca],
                           # ['id_ciclo','=',$id_ciclo],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fechr','=',$fuc)
                    ->get(); 

            if ( ($ultimoCelo->count()>0) ) {
                foreach ($ultimoCelo as $key ) {
                    $ientcel = $key->dias; 
                }   
                $ientcelos = $ientcel;
            } 
            $ientcelos = ($ultimoCelo->count()>0) ? $ientcelos : null ;   


            $ultServicio = DB::table('sgservs')
                    ->select(DB::raw('MAX(fecha) as fultservicio'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get();

            if ($ultServicio->count()>0) {
                foreach ($ultServicio as $key) {
                    $fultserv = $key->fultservicio;
                }
            } 

            $fultserv = ($ultServicio->count()>0) ? $fultserv : null ;

            # Ubicamosla iserv del ultimo servicio
            $intServicio = DB::table('sgservs')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fecha','=', $fultserv)
                    ->get();        
            
            if ($intServicio->count()>0 ) {
                foreach ($intServicio as $key ) {
                    $intEntreServ = $key->iers; 
                }   
            } 
            
            $intEntreServ = ($intServicio->count()>0 ) ? $intEntreServ : null ;
            

            $fechaUltimoParto = DB::table('sgpartos')
                    ->select(DB::raw('MAX(fecpar) as fultParto'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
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
                            ['id_serie','=',$id_serie],
                            ])
                ->whereDate('fecpar','=',$fultParto)
                ->get();                        
            
            if ($intervaloEntreParto->count()>0) {
                
                foreach ($intervaloEntreParto as $key) {
                    $intentpart = $key->ientpar; 
                }
            
            } 

            $intentpart = ($intervaloEntreParto->count()>0) ? $intentpart : null ;
        
            if ( ($intentpart>0) and !($fpCelo==null)  ) {
                # si el Intervalo entre parto existe.
                $difdias = Carbon::parse($fpCelo)->diffInDays($fultParto);
                $iparpc = $intentpart - $difdias;
            } 
            $iparpc = (($intentpart>0) and !($fpCelo==null)) ? $iparpc : null ;


            
            $sghprodNuevo = new \App\Models\sghprenhez;

                $sghprodNuevo->id_serie = $id_serie;
                $sghprodNuevo->serie    = $series->serie;
                $sghprodNuevo->tipo     = $tipoAnterior;

                #Condicion de la madres
                $sghprodNuevo->estado   = $condicion->nombre_condicion;
                $sghprodNuevo->raza     = $raza->nombreraza;
                $sghprodNuevo->idraza   = $raza->idraza;
                
                $sghprodNuevo->edad     = $request->edad;
                $sghprodNuevo->nservi   = $series->nservi;
                $sghprodNuevo->tipops   = $tipops;
                $sghprodNuevo->pesps    = $pesops;
                $sghprodNuevo->fecps    = $fechaPrimerServicio;
                $sghprodNuevo->edadps   = $edadPservicio;

                $sghprodNuevo->fecspr   = $fechasPr;
                $sghprodNuevo->codtp    = $toroPajuela;
                $sghprodNuevo->respi    = $resp;
                $sghprodNuevo->torotemp = $toroTemporada;

                $sghprodNuevo->tipoap   = $series->tipoanterior;
                $sghprodNuevo->fecup    = $fultParto;
                $sghprodNuevo->edadpp   = $edadPp;
                $sghprodNuevo->fecpar   = $request->fnacmuerte; //La fecha en que nace la cria
                
                # Datos del animal cría 1
                
                $sghprodNuevo->obsernm      = $request->observamuerte1;
                $sghprodNuevo->causanm      = $request->causamuerte1;
                $sghprodNuevo->razabe       = $request->razacria1;
                $sghprodNuevo->marcabec1    = $marca;
            
                #Verificamos si viene el padre es pajuela o torotemporada.
                $codpadre = (!$toroPajuela==null) ? $toroPajuela : $toroTemporada ;

                if (($toroPajuela==null) and ($toroTemporada==null)) {
                    $codpadre = null; //Se desconoce el valor del codigo del padre; 
                }
                $sghprodNuevo->codp             = $codpadre;
                $sghprodNuevo->razapadre        = $razapadre;
                $sghprodNuevo->nombrepadre      = $nombrepadre;
                $sghprodNuevo->tipopadre        = $tipopadre;
                $sghprodNuevo->fechanacpadre    = $fechanacpadre;
                
                $sghprodNuevo->espajuela        = $espajuela;
                $sghprodNuevo->fecas            = $fechEstSecado;
                $sghprodNuevo->ncelos           = $nroCelos;
                $sghprodNuevo->fecpc            = $fpCelo;
                $sghprodNuevo->edadpc           = $edadpc;
                $sghprodNuevo->fecuc            = $fuc;

                $sghprodNuevo->ientcel          = $ientcelos;
                $sghprodNuevo->iserv            = $intEntreServ;
                $sghprodNuevo->ientpar          = $intentpart; 

                $sghprodNuevo->iparps           = $iparpc;
                $sghprodNuevo->iparpc           = $iparpc; 

                $sghprodNuevo->id_temp_repr     = $tempid; 
                $sghprodNuevo->nciclo           = $idCicloPren; #$id_ciclo;
                $sghprodNuevo->id_finca         = $id_finca;

            $sghprodNuevo->save(); 

                   
            $fecsistema = Carbon::now(); 
            
            $mv1Nuevo = new \App\Models\sgmv1;

                $mv1Nuevo->id_serie = $id_serie;
                $mv1Nuevo->codmadre = $request->serie;
                $mv1Nuevo->caso     = $caso;
                $mv1Nuevo->fecha    = $request->fnacmuerte;
                $mv1Nuevo->fecs     = $fecsistema;
                $mv1Nuevo->id_finca = $id_finca;

            $mv1Nuevo->save();
            

            $datosDeVidaNuevo = new \App\Models\sgdatosvida;

                $datosDeVidaNuevo->id_serie = $id_serie;
                $datosDeVidaNuevo->seriem   = $series->serie;
                $datosDeVidaNuevo->fecha    = $request->fnacmuerte;
                $datosDeVidaNuevo->caso     = $caso;
                $datosDeVidaNuevo->nservicios   = $series->nservi;
                $datosDeVidaNuevo->pesps        = $pesops;
                $datosDeVidaNuevo->edadps       = $edadPservicio;

                $datosDeVidaNuevo->codp         = $codpadre;
                $datosDeVidaNuevo->edadpp       = $edadPp;

                $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                
                $datosDeVidaNuevo->diapr        = $retVal;
                $datosDeVidaNuevo->ncelos       = $nroCelos;
                $datosDeVidaNuevo->edadpc       = $edadpc;

                $datosDeVidaNuevo->fecas        = $fechEstSecado;

                $datosDeVidaNuevo->ientpar      = $intentpart; 
                $datosDeVidaNuevo->ientcel      = $ientcelos;
                $datosDeVidaNuevo->iserv        = $intEntreServ;
                $datosDeVidaNuevo->iee          = $ieeDifDias; 

                $datosDeVidaNuevo->id_finca     = $id_finca;

            $datosDeVidaNuevo->save();          
            

            $partoRegistro = DB::table('sganims')
                    ->where('id_finca','=', $id_finca)
                    ->where('id','=',$id_serie)
                    ->update(['nparto'      =>$countparto,
                            'fecup'         =>$fultParto,
                            'tipo'          =>$nuevaTipologiaName,
                            'id_tipologia'  =>$idTipologiaNueva,
                            'tipoanterior'  =>$tipoAnterior,
                            #Actualizamos los parametros tipologicos.
                            'prenada'       =>$prenhada,
                            'parida'        =>$paridaVtr, 
                            'tienecria'     =>$tienecria,
                            'criaviva'      =>$criaViva,
                            'ordenho'       =>$ordeNho,
                            'detectacelo'   =>$detectaCelo,
                            'frealpre'      => $tiempoRealPrenez,
                            'updated_at'    =>$timesTamps
                            ]);
        } //.Fin if
        
        
        # 3-> Partos Morochos y las dos crías están vivas.
        if ( ($request->tipoparto=="on") and ($request->condicionnac1==1) and ($request->condicionnac2==1) ) 
        {

            $request->validate([
                'seriecria1'    => ['required',],
                'razacria1'     => ['required',],
                'pesoicria1'    => ['required',],
                'lotecria1'     => ['required',],
                'condicorpocria1'   => ['required',],
                'fnac'              => ['required',],
                'seriecria2'    => ['required',],
                'razacria2'     => ['required',],
                'pesoicria2'    => ['required',],
                'lotecria2'     => ['required',],
                'condicorpocria2'   => ['required',],
                'fnac2'             => ['required',],
            ]);
            # Aquí colocamos la Marca Vi para clasificar que ha nacido vivo y Mu que
            # ha nacido muerto
            $marca = "Vi"; 	 // hardcod
            
            $tipoActual = $series->tipo;

            $caso = "PART M"; //hardcod parto morocho


            # Validamos que los campos seriecria1 y serie cria2 no sean iguales.
            if ( !is_null($request->seriecria1) &&  !is_null($request->seriecria2) && $request->seriecria1== $request->seriecria2 ) {
                return back()->with('campo_duplicado','duplicado');               
            }

            if (!is_null($request->chiptid1) &&  !is_null($request->chiptid2) && $request->chiptid1 == $request->chiptid2) {                
                return back()->with('campo_duplicado','duplicado');               
            }

            #1.- Validamos que en parto no exista el mismo serial
            $buscaSerieParto = DB::table('sgpartos')
                    ->where([
                        ['id_finca','=',$id_finca],
                        ['becer','=',$request->seriecria1],
                        ])
                    ->orWhere('becer1','=',$request->seriecria2)
                    ->get(); 

            if ($buscaSerieParto->count()>0) {
                # Si existe el numero de serie, entonces enviamos la alerta
                return back()->with('msj_duplicado','duplicado');             
            }

            # 2.- Validamos que no exista en la tabla de ganado
            $buscaSerie1 = DB::table('sganims')
                ->where([
                    ['id_finca','=',$id_finca],
                    ['serie','=', $request->seriecria1],
                    ])
                ->get(); 

            if ($buscaSerie1->count()>0) {
                # Si existe el numero de serie, entonces enviamos la alerta
                return back()->with('msj_duplicado','duplicado');             
            }
  
            $buscaSerie2 = DB::table('sganims')
                ->where([
                    ['id_finca','=',$id_finca],
                    ['serie','=', $request->seriecria2],
                    ])
                ->get(); 
        
            if ($buscaSerie2->count()>0) {
                # Si existe el numero de serie, entonces enviamos la alerta
                return back()->with('msj_duplicado','duplicado');             
            }

            $buscaChip_Cria1 = DB::table('sganims')
                ->where([
                        ['id_finca',$id_finca],
                        ['chipt_id', $request->chiptid1],
                        ['chipt_id','<>',null],
                        ])
                ->get(); 

            if ($buscaChip_Cria1->count()>0) {
                return back()->with('msj_duplicado','chipduplicado');             
            }

            $buscaChip_Cria2 = DB::table('sganims')
                ->where([
                        ['id_finca',$id_finca],
                        ['chipt_id', $request->chiptid2],
                        ['chipt_id','<>',null],
                        ])
                ->get(); 

            if ($buscaChip_Cria2->count()>0) {
                return back()->with('msj_duplicado','chipduplicado');             
            }

            $fecPartoMenos = Carbon::parse($fechAproxPartoIni)->subDays($masMenos);
            $fecPartoMas   = Carbon::parse($fechAproxPartoFin)->addDays($masMenos);


            # 1. Parto (Extemporaneo) Temporada.  
            if( ($diasPreActual>$tiempoLimit) && (is_null($pre_culminada) ) && $fechAproxParto >= $fecPartoMenos && $fechAproxParto <= $fecPartoMas ) {

                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest."~".$toroTemporada."~".$toroPajuela."~".$resp."~".$esTemporada."~".$data."~".$metodoPrenez;
            
                return back()->with('msj_pre',$strParametros);
            }  

            # Parto Extemporaneo pero no es de temporada
            if(is_null($pre_culminada) && $diasPreActual>$tiempoLimit && $fechAproxParto < $fecPartoMenos || $fecParto > $fecPartoMas) {
         
                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest;

                return back()->with('parto_ft',$strParametros);

            }

            # Dias de Prenez son menores al 2do Trimestre
            if ($diasPreActual<=$t2) {
                return back()->with('info', 'int');
            }

            # Parto en tiempo pero no es de temporada
            if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto < $fecPartoMenos || $fecParto > $fecPartoMas) {
                # return bac()->with('msjpre','pre_ft');

                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest;

                return back()->with('parto_ft',$strParametros);

            }  
            
            if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto >= $fecPartoMenos && $fecParto <= $fecPartoMas) {
                
                 
                $partoNuevo = new \App\Models\sgparto;

                    $partoNuevo->id_serie   = $id_serie;
                    $partoNuevo->serie      = $request->serie;
                    $partoNuevo->tipo       = null;
                    $partoNuevo->estado     = $request->condicorpo;
                    $partoNuevo->edad       = $request->edad;
                    $partoNuevo->tipoap     = $tipoActual = $series->tipo;
                    $partoNuevo->fecup      = $request->fecup;

                    # Comienza los datos de la Cría 1 #
                    $partoNuevo->fecpar         = $request->fnac;
                    $partoNuevo->sexo           = $request->sexocria1;
                    $partoNuevo->becer          = $request->seriecria1;
                    $partoNuevo->lotebecerro    = $request->lotecria1;
                    $partoNuevo->obspar         = $request->observa;
                    $partoNuevo->edobece        = $request->condicorpocria1;
                    $partoNuevo->razabe         = $request->razacria1;
                    $partoNuevo->pesoib         = $request->pesoicria1;
                    $partoNuevo->ientpar        = $request->ier;
                    $partoNuevo->marcabec1      = $marca;
                    $partoNuevo->color_pelaje   = $request->colorpelaje;
                    
                    # Comienza los datos de la Cría 2 #
                    $partoNuevo->fecpar         = $request->fnac2;
                    $partoNuevo->sexo1          = $request->sexocria2;
                    $partoNuevo->becer1         = $request->seriecria2;
                    $partoNuevo->lotebecerro1   = $request->lotecria2;
                    $partoNuevo->obspar1        = $request->observa;
                    $partoNuevo->edobece1       = $request->condicorpocria2;
                    $partoNuevo->razabe         = $request->razacria2;
                    $partoNuevo->pesoib1        = $request->pesoicria2;
                    $partoNuevo->ientpar        = $request->ier;
                    $partoNuevo->marcabec2      = $marca;
                    $partoNuevo->color_pelaje1  = $request->colorpelaje1;

                    $partoNuevo->id_ciclo       = $idCicloPren; #$id_ciclo;
                    $partoNuevo->id_finca       = $id_finca;
                    $partoNuevo->estemporada    = $esTemporada;
                    $partoNuevo->tempid         = $tempid;
                    $partoNuevo->data           = $data;        
                    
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
            }else{
                return back()->with('parto','fueralimites');
            }
            
            
           $countparto = DB::table('sgpartos')
                    ->where([
                            ['id_finca','=',$id_finca],
                            ['id_serie','=',$id_serie]
                            ])
                    ->count(); 

            $nroparto = DB::table('sghistoricotemprepros')
                    ->whereDate('fecharegistro','=',$request->fnac)
                    ->where([
                            ['id_finca','=', $id_finca],
                            ['id_ciclo','=', $idCicloPren]
                            ])
                    ->update(['nropart'=>$countparto,
                              'updated_at'=>$timesTamps  
                             ]);  
            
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

            # Actualizamos si se efectua el parto.
            $tipologia= DB::table('sgtipologias')
                    ->where([
                            ['edad','=',$edad],
                            ['peso','=',$peso],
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
                    $paridaVtr     = $key->parida;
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

            $tipologiaParto = DB::table('sgpartos')
                    ->where([
                            ['id_finca','=',$id_finca],
                            ['id_ciclo','=',$id_ciclo],
                            ['id_serie','=',$id_serie],
                            ])
                    ->update(['tipo'=>$nuevaTipologiaName,
                              'updated_at'=>$timesTamps  
                             ]);        
         
            $servicio = DB::table('sgservs')
                    ->select(DB::raw('MIN(fecha) as fpserv'))
                        ->where([
                                ['id_serie','=',$id_serie],
                                ['id_finca','=',$id_finca],
                                ])
                        ->get();
             
            if ($servicio->count()>0) {
                #Si existe el servicio buscamo la fecha del primer servicio.
                foreach ($servicio as $key) {
                    $fechaPrimerServicio = $key->fpserv;    
                }
            } 

            $fechaPrimerServicio = ($servicio->count()>0) ? $fechaPrimerServicio : null ;

            # Con la fecha del primer servicio buscamo la tipologia primer servicio
            $tipoPrimerServicio = DB::table('sgservs')
                    ->whereDate('fecha','=',$fechaPrimerServicio)
                    ->where([
                            ['id_serie','=',$id_serie],
                            ['id_finca','=',$id_finca]
                            ])
                    ->get();

            if ($tipoPrimerServicio->count()>0) {
 
                foreach ($tipoPrimerServicio as $key) {
                    $id_tipologia    = $key->id_tipologia;
                    $pesops          = $key->peso;      
                }
          
                $tipologia = \App\Models\sgtipologia::findOrFail($id_tipologia);
            } #Fin ./ Tipologia y Edad Cuando se realizó el primer servicio

            $tipops = ($tipoPrimerServicio->count()>0) ? $tipologia->nombre_tipologia : null ;
            $pesops = ($tipoPrimerServicio->count()>0) ? $pesops : null ;

            # Aquí buscamos la fecha del primer servicio donde se generó la preñez  
            $servicioPrimerPrenez = DB::table('sgprenhez_historicos')
                    ->select(DB::raw('MIN(fecser) as fespr'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ['toropaj','<>',null],
                            ])
                    ->orWhere('torotemp','<>',null)
                    ->get();  

            if ( $servicioPrimerPrenez->count()>0) {
                foreach ($servicioPrimerPrenez as $key) {
                    $fechasPr = $key->fespr; 
                }
            }
            $fechasPr = ($servicioPrimerPrenez->count()>0) ? $fechasPr : null ;
            
            $pajuela = DB::table('sgpajus')
                ->where([
                        ['id_finca','=',$id_finca],
                        ['serie','=',$toroPajuela],
                        ])
                ->get();
           
            if ($pajuela->count()>0) {
                foreach ($pajuela as $key) {
                    $idpaju      = $key->id;
                    $razapaju    = $key->nombreraza;
                    $fechanac    = $key->fnac;
                    $nombrepa    = $key->nomb; 
                }
            } 
            
            $nombrepadre = ($pajuela->count()>0) ? $nombrepa : null ;
            $razapadre   = ($pajuela->count()>0) ? $razapaju : null ;
            $fechanacpadre = ($pajuela->count()>0) ? $fechanac : null ;
            $espajuela = ($pajuela->count()>0) ? 1 : 0; 
            $idpaju = ($pajuela->count()>0) ? $idpaju : null ;


            $toroPadrotes = DB::table('sganims')
                ->where([
                        ['id_finca','=',$id_finca],
                        ['serie','=',$toroTemporada],
                        ])
                ->get();

            if ($toroPadrotes->count()>0) {
                foreach ($toroPadrotes as $key) {
                    $razatoro       = $key->idraza;
                    $idtipo         = $key->id_tipologia;
                    $fecnacPadre    = $key->fnac;
                }
            
                $raza       = \App\Models\sgraza::findOrFail($razatoro);
                $tipotoro   = \App\Models\sgtipologia::findOrFail($idtipo);
            } 

            $razapadre  =  ($toroPadrotes->count()>0) ? $raza->nombreraza : null ;
            $tipopadre  = ($toroPadrotes->count()>0) ? $tipotoro->nombre_tipologia: null ;
            $fechanacpadre  = ($toroPadrotes->count()>0) ? $fecnacPadre: null;
             
 
            # Ubicamosla Edad primer servicio
            $edadPrimerServicio = DB::table('sgservs')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fecha','=', $fechaPrimerServicio)
                    ->get();        

            if ($edadPrimerServicio->count()>0) {
                foreach ($edadPrimerServicio as $key ) {
                    $edadPservicio = $key->edad;
                }
            } 
            
            $edadPservicio =  ($edadPrimerServicio->count()>0) ? $edadPservicio : null ;
           
            $fechaPrimerParto = DB::table('sgpartos')
                    ->select(DB::raw('MIN(fecpar) as fprimerParto'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 

            if ($fechaPrimerParto->count()>0) {
                foreach ($fechaPrimerParto as $key) {
                    $fpParto = $key->fprimerParto; 
                }               
            } 
            $fpParto = ($fechaPrimerParto->count()>0) ? $fpParto : null ;

            $edadPrimerParto = DB::table('sgpartos')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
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
                        ['id_ciclo','=',$idCicloPren],
                        ['id_serie','=',$id_serie],
                        ])
                ->get();

            $nroCelos = $celos->count();    
              
            $fechaPrimerCelo = DB::table('sgcelos')
                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                ->where([
                    ['id_finca','=',$id_finca],
                   # ['id_ciclo','=',$id_ciclo],
                    ['id_serie','=',$id_serie],
                    ])
                ->get(); 
        
            if ( $fechaPrimerCelo->count()>0) {

                foreach ($fechaPrimerCelo as $key) {
                    $fPrimerCelo = $key->fecPrimerCelo;
                }

                $fpCelo = $fPrimerCelo;
                # Se calcula con la herramienta carbon la edad
                $year = Carbon::parse($series->fnac)->diffInYears($fpCelo);    
                $dt = $year*12;
                $months = Carbon::parse($series->fnac)->diffInMonths($fpCelo) - $dt;
                $edadpc = $year."-".$months;
                                
            } 
            $fpCelo = ($fechaPrimerCelo->count()>0) ? $fpCelo : null ;
            $edadpc = ($fechaPrimerCelo->count()>0) ? $edadpc : null ;


            $fechaUltimoCelo = DB::table('sgcelos')
                    ->select(DB::raw('MAX(fechr) as fecUltimoCelo'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_ciclo','=',$idCicloPren],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 
            
            # Comprobamos si el ultimo celo existe.
            
            if ( $fechaUltimoCelo->count()>0 ) {
                foreach ($fechaUltimoCelo as $key) {
                    $fuCelo = $key->fecUltimoCelo;
                }
                $fuc = $fuCelo;
            }   

            $fuc = ( $fechaUltimoCelo->count()>0 ) ? $fuc : null ;
            

            $ultimoCelo = DB::table('sgcelos')
                    ->where([
                            ['id_finca', '=',$id_finca],
                           # ['id_ciclo','=',$id_ciclo],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fechr','=',$fuc)
                    ->get(); 

            if ( ($ultimoCelo->count()>0) ) {
                foreach ($ultimoCelo as $key ) {
                    $ientcel = $key->dias; 
                }   
                $ientcelos = $ientcel;
            } 
            $ientcelos = ($ultimoCelo->count()>0) ? $ientcelos : null ;   
            
            $ultServicio = DB::table('sgservs')
                    ->select(DB::raw('MAX(fecha) as fultservicio'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get();

            if ($ultServicio->count()>0) {
                foreach ($ultServicio as $key) {
                    $fultserv = $key->fultservicio;
                }
            } 

            $fultserv = ($ultServicio->count()>0) ? $fultserv : null ;

            # Ubicamosla iserv del ultimo servicio
            $intServicio = DB::table('sgservs')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fecha','=', $fultserv)
                    ->get();        
            
            if ($intServicio->count()>0 ) {
                foreach ($intServicio as $key ) {
                    $intEntreServ = $key->iers; 
                }   
            } 
            
            $intEntreServ = ($intServicio->count()>0 ) ? $intEntreServ : null ;
            

            $fechaUltimoParto = DB::table('sgpartos')
                    ->select(DB::raw('MAX(fecpar) as fultParto'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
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
                            ['id_serie','=',$id_serie],
                            ])
                ->whereDate('fecpar','=',$fultParto)
                ->get();                        
            
            if ($intervaloEntreParto->count()>0) {
                
                foreach ($intervaloEntreParto as $key) {
                    $intentpart = $key->ientpar; 
                }
            
            } 
            $intentpart = ($intervaloEntreParto->count()>0) ? $intentpart : null ;

            if ( ($intentpart>0) and !($fpCelo==null)  ) {
                # si el Intervalo entre parto existe.
                $difdias = Carbon::parse($fpCelo)->diffInDays($fultParto);
                $iparpc = $intentpart - $difdias;
            } 
            $iparpc = (($intentpart>0) and !($fpCelo==null)) ? $iparpc : null ;

            $sghprodNuevo = new \App\Models\sghprenhez;

                $sghprodNuevo->id_serie     = $id_serie;
                $sghprodNuevo->serie        = $series->serie;
                $sghprodNuevo->tipo         = $tipoAnterior;

                #Condicion de la madres
                $sghprodNuevo->estado   = $condicion->nombre_condicion;
                $sghprodNuevo->raza     = $raza->nombreraza;
                $sghprodNuevo->idraza   = $raza->idraza;
                  
                $sghprodNuevo->edad     = $request->edad;
                $sghprodNuevo->nservi   = $series->nservi;
                $sghprodNuevo->tipops   = $tipops;
                $sghprodNuevo->pesps    = $pesops;
                $sghprodNuevo->fecps    = $fechaPrimerServicio;
                $sghprodNuevo->edadps   = $edadPservicio;

                $sghprodNuevo->fecspr   = $fechasPr;
                $sghprodNuevo->codtp    = $toroPajuela;
                $sghprodNuevo->respi    = $resp;
                $sghprodNuevo->torotemp = $toroTemporada;

                  $sghprodNuevo->tipoap = $series->tipoanterior;
                  $sghprodNuevo->fecup  = $fultParto;
                  $sghprodNuevo->edadpp = $edadPp;
                  $sghprodNuevo->fecpar = $request->fnac; //La fecha en que nace la cria

                  
                  # Datos del animal cría 1
                  
                  $sghprodNuevo->sexo   = $request->sexocria1;
                  $sghprodNuevo->becer  = $request->seriecria1;
                  $sghprodNuevo->obspar     = $request->observa;
                  $sghprodNuevo->edobece    = $request->condicorpocria1;
                  $sghprodNuevo->razabe     = $request->razacria1;
                  $sghprodNuevo->pesoib     = $request->pesoicria1;
            
                  $sghprodNuevo->marcabec1  = $marca;
                  
                  # Datos del animal cria 2
                 
                  $sghprodNuevo->sexo1      = $request->sexocria2;
                  $sghprodNuevo->becer1     = $request->seriecria2;
                  $sghprodNuevo->obsebec1   = $request->observa2;
                  $sghprodNuevo->edobece1   = $request->condicorpocria2;
                  $sghprodNuevo->pesoib1    = $request->pesoicria2;
                  
                  $sghprodNuevo->marcabec2  = $marca;
                  
                  $codpadre = (!$toroPajuela==null) ? $toroPajuela : $toroTemporada ;

                  if (($toroPajuela==null) and ($toroTemporada==null)) {
                      $codpadre = null; //Se desconoce el valor del codigo del padre; 
                  }

                  $sghprodNuevo->codp             = $codpadre;
                  $sghprodNuevo->razapadre        = $razapadre;
                  $sghprodNuevo->nombrepadre      = $nombrepadre;
                  $sghprodNuevo->tipopadre        = $tipopadre;
                  $sghprodNuevo->fechanacpadre    = $fechanacpadre;
                  
                  $sghprodNuevo->espajuela        = $espajuela;
                  $sghprodNuevo->fecas            = $fechEstSecado;

                  $sghprodNuevo->ncelos         = $nroCelos;
                  $sghprodNuevo->fecpc          = $fpCelo;
                  $sghprodNuevo->edadpc         = $edadpc;
                  $sghprodNuevo->fecuc          = $fuc;

                  $sghprodNuevo->ientcel        = $ientcelos;
                  $sghprodNuevo->iserv          = $intEntreServ;
                  $sghprodNuevo->ientpar        = $intentpart; 

                  $sghprodNuevo->iparps = $iparpc;
                  $sghprodNuevo->iparpc = $iparpc; 

                  $sghprodNuevo->id_temp_repr    = $tempid; //Se guarda la temporada de reproduccion.
                  $sghprodNuevo->nciclo          = $idCicloPren; #$id_ciclo;
                  $sghprodNuevo->id_finca        = $id_finca;

              $sghprodNuevo->save(); 

              $fecsistema = Carbon::now(); 
              
              $mv1Nuevo = new \App\Models\sgmv1;

              $mv1Nuevo->id_serie     = $id_serie;
              $mv1Nuevo->codmadre     = $request->serie;
              $mv1Nuevo->serie_hijo   = $request->seriecria1;
              $mv1Nuevo->codpadre     = $codpadre;

                # Como se trata de un parto nuevo vivo, la tipologia viene por calcualda asi
                $tipologiaPartoNuevo = DB::table('sgtipologias')
                    ->where([
                            ['edad','=', 0],
                            ['sexo','=',$request->sexocria1],
                            ['peso','<=',$request->pesoicria1],
                            ['destetado','=',0],
                            ['id_especie',$especie_finca],
                            ])
                    ->get();


                    foreach ($tipologiaPartoNuevo as $key) {
                        $idtipoPartNuevo = $key->id_tipologia;
                        $nombreTipo = $key->nombre_tipologia;
                    }

                    $mv1Nuevo->tipologia    = $nombreTipo;
                    $mv1Nuevo->id_tipo      = $idtipoPartNuevo;

                    $mv1Nuevo->caso         = $caso;
                    $mv1Nuevo->fecha        = $request->fnac;
                    $mv1Nuevo->fecs         = $fecsistema;

                    $mv1Nuevo->id_finca = $id_finca;

              $mv1Nuevo->save();

                  
              $mv1Nuevo = new \App\Models\sgmv1;

                  $mv1Nuevo->id_serie     = $id_serie;
                  $mv1Nuevo->codmadre     = $request->serie;
                  $mv1Nuevo->serie_hijo   = $request->seriecria2;
                  $mv1Nuevo->codpadre     = $codpadre;

              # Como se trata de un parto nuevo vivo, la tipologia viene por calcualda asi
              $tipologiaPartoNuevo2 = DB::table('sgtipologias')
                    ->where([
                            ['edad','=', 0],
                            ['sexo','=',$request->sexocria2],
                            ['peso','<=',$request->pesoicria2],
                            ['destetado','=',0],
                            ['id_especie',$especie_finca],
                            ])
                  ->get();

              foreach ($tipologiaPartoNuevo2 as $key) {
                  $idtipoPartNuevo2 = $key->id_tipologia;
                  $nombreTipo2      = $key->nombre_tipologia;   
              }

                  $mv1Nuevo->tipologia  = $nombreTipo2;
                  $mv1Nuevo->id_tipo    = $idtipoPartNuevo2;

                  $mv1Nuevo->caso   = $caso;
                  $mv1Nuevo->fecha  = $request->fnac;
                  $mv1Nuevo->fecs   = $fecsistema;

                  $mv1Nuevo->id_finca = $id_finca;

              $mv1Nuevo->save();
             

              $datosDeVidaNuevo = new \App\Models\sgdatosvida;

                  $datosDeVidaNuevo->id_serie   = $id_serie;
                  $datosDeVidaNuevo->seriem     = $series->serie;
                  $datosDeVidaNuevo->fecha      = $request->fnac;
                  $datosDeVidaNuevo->caso       = $caso;
                  $datosDeVidaNuevo->nservicios = $series->nservi;
                  $datosDeVidaNuevo->pesps      = $pesops;
                  $datosDeVidaNuevo->edadps     = $edadPservicio;
                  $datosDeVidaNuevo->codp       = $codpadre;
                  $datosDeVidaNuevo->edadpp     = $edadPp;

                  $datosDeVidaNuevo->serieh = $request->seriecria1;
                  $datosDeVidaNuevo->pespih = $request->pesoicria1;

                  $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                  
                  $datosDeVidaNuevo->diapr      = $retVal;
                  $datosDeVidaNuevo->ncelos     = $nroCelos;
                  $datosDeVidaNuevo->edadpc     = $edadpc;

                  $datosDeVidaNuevo->fecas = $fechEstSecado;

                  $datosDeVidaNuevo->ientpar    = $intentpart; 
                  $datosDeVidaNuevo->ientcel    = $ientcelos;
                  $datosDeVidaNuevo->iserv      = $intEntreServ;
                  $datosDeVidaNuevo->iee        = $ieeDifDias; 

                  $datosDeVidaNuevo->id_finca = $id_finca;

              $datosDeVidaNuevo->save();
             

              $datosDeVidaNuevo = new \App\Models\sgdatosvida;

                  $datosDeVidaNuevo->id_serie   = $id_serie;
                  $datosDeVidaNuevo->seriem     = $series->serie;
                  $datosDeVidaNuevo->fecha      = $request->fnac;
                  $datosDeVidaNuevo->caso       = $caso;
                  $datosDeVidaNuevo->nservicios = $series->nservi;
                  $datosDeVidaNuevo->pesps  = $pesops;
                  $datosDeVidaNuevo->edadps = $edadPservicio;
                  $datosDeVidaNuevo->codp   = $codpadre;
                  $datosDeVidaNuevo->edadpp = $edadPp;

                  $datosDeVidaNuevo->serieh = $request->seriecria2;
                  $datosDeVidaNuevo->pespih = $request->pesoicria2;

                  $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                  
                  $datosDeVidaNuevo->diapr  = $retVal;
                  $datosDeVidaNuevo->ncelos = $nroCelos;
                  $datosDeVidaNuevo->edadpc = $edadpc;

                  $datosDeVidaNuevo->fecas = $fechEstSecado;

                  $datosDeVidaNuevo->ientpar = $intentpart; 
                  $datosDeVidaNuevo->ientcel = $ientcelos;
                  $datosDeVidaNuevo->iserv      = $intEntreServ;
                  $datosDeVidaNuevo->iee        = $ieeDifDias; 

                  $datosDeVidaNuevo->id_finca = $id_finca;

              $datosDeVidaNuevo->save();
             
              $partoRegistro = DB::table('sganims')
                  ->where('id_finca','=', $id_finca)
                  ->where('id','=',$id_serie)
                  ->update(['nparto'      =>$countparto,
                          'fecup'       =>$fultParto,
                          'tipo'        =>$nuevaTipologiaName,
                          'id_tipologia'=>$idTipologiaNueva,
                          'tipoanterior'=>$tipoAnterior,
                          #Actualizamos los parametros tipologicos.
                          'prenada'     => $prenhada,
                          'parida'      => $paridaVtr,
                          'tienecria'   => $tienecria,
                          'criaviva'    => $criaViva,
                          'ordenho'     => $ordeNho,
                          'detectacelo' => $detectaCelo,
                          'frealpre'       => $tiempoRealPrenez,
                          'updated_at' => $timesTamps ]);
               
              $tipoPartoNuevo = DB::table('sgtipologias')
                    ->where([
                            ['sexo','=',$request->sexocria1],
                            ['edad','=',0],
                            ['peso','<=',$request->pesoicria1],
                            ['id_especie',$especie_finca]
                            ])    
                  ->get();

              foreach ($tipoPartoNuevo as $key) {
                  $nombreTipo   = $key->nombre_tipologia;
                  $idTipo       = $key->id_tipologia;
                  $destetado1    = $key->destetado;
                  #Sacamos los parametros tipologicos.
                  $nroMonta1     = $key->nro_monta;
                  $prenada1      = $key->prenada; 
                  $parida1       = $key->parida; 
                  $tieneCria1    = $key->tienecria; 
                  $criaViva1     = $key->criaviva;
                  $ordenho1      = $key->ordenho;
                  $detectaCelo1  = $key->detectacelo;   
              }
               
              $razaPartoNuevo = DB::table('sgrazas')
                  ->where([
                            ['nombreraza','=',$request->razacria1],
                            ['id_especie',$especie_finca]
                            ])  
                  ->get();

                  foreach ($razaPartoNuevo as $key) {
                      $idraza = $key->idraza;     
                  }

              $condPartoNuevo = DB::table('sgcondicioncorporals')
                  ->where('nombre_condicion','=',$request->condicorpocria1)
                  ->get();    

              foreach ($condPartoNuevo as $key ) {
                  $idcondicion = $key->id_condicion;      
              } 
            
              $nuevaSerieParto = new \App\Models\sganim;

                  $nuevaSerieParto->serie       = $request->seriecria1;
                  $nuevaSerieParto->chipt_id    = $request->chiptid1;
                  $nuevaSerieParto->sexo        = $request->sexocria1;
                  $nuevaSerieParto->nombrelote  = $request->lotecria1;
                  $nuevaSerieParto->codmadre    = $series->serie; # Es la Serie que pario

                  $nuevaSerieParto->codpadre  = $toroTemporada;
                  $nuevaSerieParto->espajuela = $espajuela; #voy a verificarlo
                  $nuevaSerieParto->pajuela   = $toroPajuela;
                  
                  $nuevaSerieParto->fnac    = $request->fnac;
                  $nuevaSerieParto->fecr    = $request->fnac;
                  $nuevaSerieParto->motivo  = null; #Lo voy a Sacar
                  $nuevaSerieParto->status  = 1; #Activo
                  $nuevaSerieParto->tipo    = $nombreTipo;
                  $nuevaSerieParto->color_pelaje    = $request->colorpelaje; 
                  $nuevaSerieParto->observa         = $request->observa;
                  $nuevaSerieParto->procede     = $finca->nombre;
                  $nuevaSerieParto->pesoi       = $request->pesoicria1;
                  $nuevaSerieParto->destatado   = $destetado1;
                  $nuevaSerieParto->edad        = "0-0"; #hardcode.
                  $nuevaSerieParto->id_tipologia    = $idTipo;
                  $nuevaSerieParto->idraza          = $idraza;
                  $nuevaSerieParto->id_condicion    = $idcondicion;
                  $nuevaSerieParto->lnaci       = $series->nombrelote;
                  
                  #Sacamos los parametros tipologicos.
                  $nuevaSerieParto->nro_monta   = $nroMonta1;
                  $nuevaSerieParto->prenada     = $prenada1; 
                  $nuevaSerieParto->parida      = $parida1; 
                  $nuevaSerieParto->tienecria   = $tieneCria1; 
                  $nuevaSerieParto->criaviva    = $criaViva1;
                  $nuevaSerieParto->ordenho     = $ordenho1;

                  $nuevaSerieParto->pesoactual  = $request->pesoicria1;
                  $nuevaSerieParto->fulpes      = $request->fnac;
                  $nuevaSerieParto->detectacelo = $detectaCelo1;
                  $nuevaSerieParto->id_finca    = $id_finca;
                  $nuevaSerieParto->data        = $data;

              $nuevaSerieParto->save();
              
              $tipoPartoNuevo2 = DB::table('sgtipologias')
                  ->where([
                            ['sexo','=',$request->sexocria2],
                            ['edad','=',0],
                            ['peso','<=',$request->pesoicria2],
                            ['id_especie',$especie_finca],
                          ])
                  ->get();

              foreach ($tipoPartoNuevo2 as $key) {
                  $nombreTipo2  = $key->nombre_tipologia;
                  $idTipo2      = $key->id_tipologia;
                  $destetado2   = $key->destetado;
                  #Sacamos los parametros tipologicos.
                  $nroMonta2    = $key->nro_monta;
                  $prenada2     = $key->prenada; 
                  $parida2      = $key->parida; 
                  $tieneCria2   = $key->tienecria; 
                  $criaViva2    = $key->criaviva;
                  $ordenho2     = $key->ordenho;
                  $detectaCelo2 = $key->detectacelo;
              }
 
              $razaPartoNuevo2 = DB::table('sgrazas')
                    ->where([
                            ['nombreraza','=',$request->razacria2],
                            ['id_especie',$especie_finca]
                            ])
                  ->get();


              foreach ($razaPartoNuevo2 as $key) {
                  $idraza2 = $key->idraza;     
              }

              $condPartoNuevo2 = DB::table('sgcondicioncorporals')
                  ->where('nombre_condicion','=',$request->condicorpocria2)
                  ->get();    

              foreach ($condPartoNuevo2 as $key ) {
                  $idcondicion2 = $key->id_condicion;      
              }   
                          
              $nuevaSerieParto2 = new \App\Models\sganim;

                  $nuevaSerieParto2->serie     = $request->seriecria2;
                  $nuevaSerieParto2->chipt_id  = $request->chiptid2;
                  $nuevaSerieParto2->sexo       = $request->sexocria2;
                  $nuevaSerieParto2->nombrelote = $request->lotecria2;
                  $nuevaSerieParto2->codmadre   = $series->serie; # Es la Serie que pario

                  $nuevaSerieParto2->codpadre     = $toroTemporada;
                  $nuevaSerieParto2->espajuela    = $espajuela; #voy a verificarlo
                  $nuevaSerieParto2->pajuela      = $toroPajuela;

                  $nuevaSerieParto2->fnac       = $request->fnac;
                  $nuevaSerieParto2->fecr       = $request->fnac;
                  $nuevaSerieParto2->motivo     = null; #Lo voy a Sacar
                  $nuevaSerieParto2->status     = 1; #Activo
                  $nuevaSerieParto2->tipo       = $nombreTipo;
                  $nuevaSerieParto2->color_pelaje = $request->colorpelaje1; 
                  $nuevaSerieParto2->observa = $request->observa2;
                  $nuevaSerieParto2->procede = $finca->nombre;
                  
                  $nuevaSerieParto2->pesoi = $request->pesoicria2;

                  $nuevaSerieParto2->pesoactual = $request->pesoicria2;
                  $nuevaSerieParto2->fulpes     = $request->fnac2;

                  $nuevaSerieParto2->destatado  = $destetado2;
                  $nuevaSerieParto2->edad       = "0-0"; #hardcode.
                  $nuevaSerieParto2->id_tipologia = $idTipo2;
                  $nuevaSerieParto2->idraza         = $idraza2;
                  $nuevaSerieParto2->id_condicion   = $idcondicion2;
                  $nuevaSerieParto2->lnaci          = $series->nombrelote;
                  #Sacamos los parametros tipologicos.
                  $nuevaSerieParto2->nro_monta      = $nroMonta2;
                  $nuevaSerieParto2->prenada        = $prenada2; 
                  $nuevaSerieParto2->parida         = $parida2; 
                  $nuevaSerieParto2->tienecria      = $tieneCria2; 
                  $nuevaSerieParto2->criaviva       = $criaViva2;
                  $nuevaSerieParto2->ordenho        = $ordenho2;
                  $nuevaSerieParto2->detectacelo    = $detectaCelo2;

                  $nuevaSerieParto2->id_finca   = $id_finca;
                  $nuevaSerieParto2->data       = $data;
              $nuevaSerieParto2->save();
  
        } //Fin

        
        # 4-> Aquí cuando hay parto morochos naci vivo la primera Cría y la segunda muerta
        
        if ( ($request->tipoparto=="on") and ($request->condicionnac1==1) and  ($request->condicionnac2==0) ) 
        {
                #Cría 1 Vivo Cría 2 Muerto
            
                $request->validate([
                    'seriecria1'        => ['required',],
                    'razacria1'         => ['required',],
                    'pesoicria1'        => ['required',],
                    'lotecria1'         => ['required',],
                    'condicorpocria1'   => ['required',],
                    'fnac'              => ['required',],
                    'fnacmuerte2'       => ['required',],
                    'muerterazacria2'   => ['required',],
                    'causamuerte2'      => ['required',],
                ]);

                # Aquí colocamos la Marca Vi para clasificar que ha nacido vivo y Mu que
                # ha nacido muerto
                $marca = "Vi"; 	 // hardcod
                $marca2 = "Mu"; 	 // hardcod
               
                $tipoActual = $series->tipo;
               
                $caso = "PART M"; //hardcod
                $casoM = "PART M. NAC. M"; //hardcoe

            
                #1.- Validamos que en parto no exista el mismo serial
                $buscaSerieParto = DB::table('sgpartos')
                    ->where([
                            ['id_finca',$id_finca],
                            ['becer', $request->seriecria1],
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
                            ['serie', $request->seriecria1],
                            ])
                    ->get(); 

                if ($buscaSerie->count()>0) {
                # Si existe el numero de serie, entonces enviamos la alerta
                    return back()->with('msj_duplicado','duplicado');             
                }    
                
                $buscaChip_Cria1 = DB::table('sganims')
                ->where([
                        ['id_finca',$id_finca],
                        ['chipt_id', $request->chiptid1],
                        ['chipt_id','<>',null],
                        ])
                ->get(); 

                if ($buscaChip_Cria1->count()>0) {
                    return back()->with('msj_duplicado','chipduplicado');             
                }

                 $fecPartoMenos = Carbon::parse($fechAproxPartoIni)->subDays($masMenos);
            $fecPartoMas   = Carbon::parse($fechAproxPartoFin)->addDays($masMenos);


            # 1. Parto (Extemporaneo) Temporada.  
            if( ($diasPreActual>$tiempoLimit) && (is_null($pre_culminada) ) && $fechAproxParto >= $fecPartoMenos && $fechAproxParto <= $fecPartoMas ) {

                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest."~".$toroTemporada."~".$toroPajuela."~".$resp."~".$esTemporada."~".$data."~".$metodoPrenez;
            
                return back()->with('msj_pre',$strParametros);
            }  

            # Parto Extemporaneo pero no es de temporada
            if(is_null($pre_culminada) && $diasPreActual>$tiempoLimit && $fechAproxParto < $fecPartoMenos || $fecParto > $fecPartoMas) {
         
                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest;

                return back()->with('parto_ft',$strParametros);

            }

            # Dias de Prenez son menores al 2do Trimestre
            if ($diasPreActual<=$t2) {
                return back()->with('info', 'int');
            }

            # Parto en tiempo pero no es de temporada
            if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto < $fecPartoMenos || $fecParto > $fecPartoMas) {
                # return bac()->with('msjpre','pre_ft');

                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest;

                return back()->with('parto_ft',$strParametros);

            }   
            
            if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto >= $fecPartoMenos && $fecParto <= $fecPartoMas) {

                    $partoNuevo = new \App\Models\sgparto;

                        $partoNuevo->id_serie   = $id_serie;
                        $partoNuevo->serie      = $request->serie;
                        $partoNuevo->tipo       = null;
                        $partoNuevo->estado     = $request->condicorpo;
                        $partoNuevo->edad       = $request->edad;
                        $partoNuevo->tipoap     = $tipoActual;
                        $partoNuevo->fecup      = $request->fecup;

                        # Comienza los datos de la Cría 1 #
                        $partoNuevo->fecpar     = $request->fnac;
                        $partoNuevo->sexo       = $request->sexocria1;
                        $partoNuevo->becer      = $request->seriecria1;
                        $partoNuevo->lotebecerro = $request->lotecria1;
                        $partoNuevo->obspar         = $request->observa;
                        $partoNuevo->edobece        = $request->condicorpocria1;
                        $partoNuevo->razabe         = $request->razacria1;
                        $partoNuevo->pesoib         = $request->pesoicria1;
                
                        $partoNuevo->marcabec1      = $marca;
                        $partoNuevo->color_pelaje   = $request->colorpelaje;

                        # Comienza los datos de la Cría 2 #

                        $partoNuevo->causanm1       = $request->causamuerte2;
                        $partoNuevo->obsernm1       = $request->observamuerte2;
                        $partoNuevo->marcabec2      = $marca2;

                        $partoNuevo->id_ciclo       = $idCicloPren; #$id_ciclo;
                        $partoNuevo->id_finca       = $id_finca;
                        $partoNuevo->estemporada    = $esTemporada;
                        $partoNuevo->tempid         = $tempid;
                        $partoNuevo->data           = $data;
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
          
            }else{
                return back()->with('parto','fueralimites');
            }
            
           $countparto = DB::table('sgpartos')
                    ->where([
                            ['id_finca','=',$id_finca],
                            ['id_serie','=',$id_serie]
                            ])
                    ->count(); 

            $nroparto = DB::table('sghistoricotemprepros')
                    ->whereDate('fecharegistro','=',$request->fnac)
                    ->where([
                            ['id_finca','=', $id_finca],
                            ['id_ciclo','=', $idCicloPren]
                            ])
                    ->update(['nropart'=>$countparto,
                              'updated_at'=>$timesTamps  
                             ]);  
            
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

            # Actualizamos si se efectua el parto.
            $tipologia= DB::table('sgtipologias')
                    ->where([
                            ['edad','=',$edad],
                            ['peso','=',$peso],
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
                    $paridaVtr     = $key->parida;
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

            $tipologiaParto = DB::table('sgpartos')
                    ->where([
                            ['id_finca','=',$id_finca],
                            ['id_ciclo','=',$idCicloPren],
                            ['id_serie','=',$id_serie],
                            ])
                    ->update(['tipo'=>$nuevaTipologiaName,
                              'updated_at'=>$timesTamps  
                             ]);        
         
            $servicio = DB::table('sgservs')
                    ->select(DB::raw('MIN(fecha) as fpserv'))
                        ->where([
                                ['id_serie','=',$id_serie],
                                ['id_finca','=',$id_finca],
                                ])
                        ->get();
             
            if ($servicio->count()>0) {
                #Si existe el servicio buscamo la fecha del primer servicio.
                foreach ($servicio as $key) {
                    $fechaPrimerServicio = $key->fpserv;    
                }
            } 

            $fechaPrimerServicio = ($servicio->count()>0) ? $fechaPrimerServicio : null ;

            # Con la fecha del primer servicio buscamo la tipologia primer servicio
            $tipoPrimerServicio = DB::table('sgservs')
                    ->whereDate('fecha','=',$fechaPrimerServicio)
                    ->where([
                            ['id_serie','=',$id_serie],
                            ['id_finca','=',$id_finca]
                            ])
                    ->get();

            if ($tipoPrimerServicio->count()>0) {
 
                foreach ($tipoPrimerServicio as $key) {
                    $id_tipologia    = $key->id_tipologia;
                    $pesops          = $key->peso;      
                }
          
                $tipologia = \App\Models\sgtipologia::findOrFail($id_tipologia);
            } #Fin ./ Tipologia y Edad Cuando se realizó el primer servicio

            $tipops = ($tipoPrimerServicio->count()>0) ? $tipologia->nombre_tipologia : null ;
            $pesops = ($tipoPrimerServicio->count()>0) ? $pesops : null ;

            # Aquí buscamos la fecha del primer servicio donde se generó la preñez  
            $servicioPrimerPrenez = DB::table('sgprenhez_historicos')
                    ->select(DB::raw('MIN(fecser) as fespr'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ['toropaj','<>',null],
                            ])
                    ->orWhere('torotemp','<>',null)
                    ->get();  

            if ( $servicioPrimerPrenez->count()>0) {
                foreach ($servicioPrimerPrenez as $key) {
                    $fechasPr = $key->fespr; 
                }
            }
            $fechasPr = ($servicioPrimerPrenez->count()>0) ? $fechasPr : null ;
            
            $pajuela = DB::table('sgpajus')
                ->where([
                        ['id_finca','=',$id_finca],
                        ['serie','=',$toroPajuela],
                        ])
                ->get();
           
            if ($pajuela->count()>0) {
                foreach ($pajuela as $key) {
                    $idpaju      = $key->id;
                    $razapaju    = $key->nombreraza;
                    $fechanac    = $key->fnac;
                    $nombrepa    = $key->nomb; 
                }
            } 
            
            $nombrepadre = ($pajuela->count()>0) ? $nombrepa : null ;
            $razapadre   = ($pajuela->count()>0) ? $razapaju : null ;
            $fechanacpadre = ($pajuela->count()>0) ? $fechanac : null ;
            $espajuela = ($pajuela->count()>0) ? 1 : 0; 
            $idpaju = ($pajuela->count()>0) ? $idpaju : null ;


            $toroPadrotes = DB::table('sganims')
                ->where([
                        ['id_finca','=',$id_finca],
                        ['serie','=',$toroTemporada],
                        ])
                ->get();

            if ($toroPadrotes->count()>0) {
                foreach ($toroPadrotes as $key) {
                    $razatoro       = $key->idraza;
                    $idtipo         = $key->id_tipologia;
                    $fecnacPadre    = $key->fnac;
                }
            
                $raza       = \App\Models\sgraza::findOrFail($razatoro);
                $tipotoro   = \App\Models\sgtipologia::findOrFail($idtipo);
            } 

            $razapadre  =  ($toroPadrotes->count()>0) ? $raza->nombreraza : null ;
            $tipopadre  = ($toroPadrotes->count()>0) ? $tipotoro->nombre_tipologia: null ;
            $fechanacpadre  = ($toroPadrotes->count()>0) ? $fecnacPadre: null;
             
 
            # Ubicamosla Edad primer servicio
            $edadPrimerServicio = DB::table('sgservs')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fecha','=', $fechaPrimerServicio)
                    ->get();        

            if ($edadPrimerServicio->count()>0) {
                foreach ($edadPrimerServicio as $key ) {
                    $edadPservicio = $key->edad;
                }
            } 
            
            $edadPservicio =  ($edadPrimerServicio->count()>0) ? $edadPservicio : null ;
           
            $fechaPrimerParto = DB::table('sgpartos')
                    ->select(DB::raw('MIN(fecpar) as fprimerParto'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 

            if ($fechaPrimerParto->count()>0) {
                foreach ($fechaPrimerParto as $key) {
                    $fpParto = $key->fprimerParto; 
                }               
            } 
            $fpParto = ($fechaPrimerParto->count()>0) ? $fpParto : null ;

            $edadPrimerParto = DB::table('sgpartos')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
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
                        ['id_ciclo','=',$idCicloPren],
                        ['id_serie','=',$id_serie],
                        ])
                ->get();

            $nroCelos = $celos->count();    
              
            $fechaPrimerCelo = DB::table('sgcelos')
                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                ->where([
                    ['id_finca','=',$id_finca],
                   # ['id_ciclo','=',$id_ciclo],
                    ['id_serie','=',$id_serie],
                    ])
                ->get(); 
        
            if ( $fechaPrimerCelo->count()>0) {

                foreach ($fechaPrimerCelo as $key) {
                    $fPrimerCelo = $key->fecPrimerCelo;
                }

                $fpCelo = $fPrimerCelo;
                # Se calcula con la herramienta carbon la edad
                $year = Carbon::parse($series->fnac)->diffInYears($fpCelo);    
                $dt = $year*12;
                $months = Carbon::parse($series->fnac)->diffInMonths($fpCelo) - $dt;
                $edadpc = $year."-".$months;
                                
            } 
            $fpCelo = ($fechaPrimerCelo->count()>0) ? $fpCelo : null ;
            $edadpc = ($fechaPrimerCelo->count()>0) ? $edadpc : null ;


            $fechaUltimoCelo = DB::table('sgcelos')
                    ->select(DB::raw('MAX(fechr) as fecUltimoCelo'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_ciclo','=',$idCicloPren],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 
            
            # Comprobamos si el ultimo celo existe.
            
            if ( $fechaUltimoCelo->count()>0 ) {
                foreach ($fechaUltimoCelo as $key) {
                    $fuCelo = $key->fecUltimoCelo;
                }
                $fuc = $fuCelo;
            }   

            $fuc = ( $fechaUltimoCelo->count()>0 ) ? $fuc : null ;
            

            $ultimoCelo = DB::table('sgcelos')
                    ->where([
                            ['id_finca', '=',$id_finca],
                           # ['id_ciclo','=',$id_ciclo],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fechr','=',$fuc)
                    ->get(); 

            if ( ($ultimoCelo->count()>0) ) {
                foreach ($ultimoCelo as $key ) {
                    $ientcel = $key->dias; 
                }   
                $ientcelos = $ientcel;
            } 
            $ientcelos = ($ultimoCelo->count()>0) ? $ientcelos : null ;   
            
            $ultServicio = DB::table('sgservs')
                    ->select(DB::raw('MAX(fecha) as fultservicio'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get();

            if ($ultServicio->count()>0) {
                foreach ($ultServicio as $key) {
                    $fultserv = $key->fultservicio;
                }
            } 

            $fultserv = ($ultServicio->count()>0) ? $fultserv : null ;

            # Ubicamosla iserv del ultimo servicio
            $intServicio = DB::table('sgservs')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fecha','=', $fultserv)
                    ->get();        
            
            if ($intServicio->count()>0 ) {
                foreach ($intServicio as $key ) {
                    $intEntreServ = $key->iers; 
                }   
            } 
            
            $intEntreServ = ($intServicio->count()>0 ) ? $intEntreServ : null ;
            

            $fechaUltimoParto = DB::table('sgpartos')
                    ->select(DB::raw('MAX(fecpar) as fultParto'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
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
                            ['id_serie','=',$id_serie],
                            ])
                ->whereDate('fecpar','=',$fultParto)
                ->get();                        
            
            if ($intervaloEntreParto->count()>0) {
                
                foreach ($intervaloEntreParto as $key) {
                    $intentpart = $key->ientpar; 
                }
            
            } 
            $intentpart = ($intervaloEntreParto->count()>0) ? $intentpart : null ;

            if ( ($intentpart>0) and !($fpCelo==null)  ) {
                # si el Intervalo entre parto existe.
                $difdias = Carbon::parse($fpCelo)->diffInDays($fultParto);
                $iparpc = $intentpart - $difdias;
            } 

            $iparpc = (($intentpart>0) and !($fpCelo==null)) ? $iparpc : null ;
                    
            # Se actualiza la tabla de Sghprenhez = sghpro, por cada parto que se realiza 
            $sghprodNuevo = new \App\Models\sghprenhez;

                $sghprodNuevo->id_serie         = $id_serie;
                $sghprodNuevo->serie            = $series->serie;
                $sghprodNuevo->tipo             = $tipoAnterior;

                #Condicion de la madres
                $sghprodNuevo->estado           = $condicion->nombre_condicion;
                $sghprodNuevo->raza             = $raza->nombreraza;
                $sghprodNuevo->idraza           = $raza->idraza;
                
                $sghprodNuevo->edad             = $request->edad;
                $sghprodNuevo->nservi           = $series->nservi;
                $sghprodNuevo->tipops           = $tipops;
                $sghprodNuevo->pesps            = $pesops;
                $sghprodNuevo->fecps            = $fechaPrimerServicio;
                $sghprodNuevo->edadps           = $edadPservicio;

                $sghprodNuevo->fecspr           = $fechasPr;
                $sghprodNuevo->codtp            = $toroPajuela;
                $sghprodNuevo->respi            = $resp;
                $sghprodNuevo->torotemp         = $toroTemporada;

                $sghprodNuevo->tipoap           = $series->tipoanterior;
                $sghprodNuevo->fecup            = $fultParto;
                $sghprodNuevo->edadpp           = $edadPp;
                $sghprodNuevo->fecpar           = $request->fnac; //La fecha en que nace la cria
                
                # Datos del animal cría 1
                
                $sghprodNuevo->sexo             = $request->sexocria1;
                $sghprodNuevo->becer            = $request->seriecria1;
                $sghprodNuevo->obspar           = $request->observa;
                $sghprodNuevo->edobece          = $request->condicorpocria1;
                $sghprodNuevo->razabe           = $request->razacria1;
                $sghprodNuevo->pesoib           = $request->pesoicria1;
                
                $sghprodNuevo->marcabec1 = $marca;
                
                # Datos del animal cria 2
                
                $sghprodNuevo->obsernm          = $request->observamuerte2;
                $sghprodNuevo->causanm1         = $request->causamuerte2;
                
                $sghprodNuevo->marcabec2        = $marca2;
                        
                #Verificamos si viene el padre es pajuela o torotemporada.
            
                $codpadre = (!$toroPajuela==null) ? $toroPajuela : $toroTemporada ;


                if (($toroPajuela==null) and ($torotemporada==null)) {
                    $codpadre = null; //Se desconoce el valor del codigo del padre; 
                }

                $sghprodNuevo->codp         = $codpadre;
                $sghprodNuevo->razapadre    = $razapadre;
                $sghprodNuevo->nombrepadre  = $nombrepadre;
                $sghprodNuevo->tipopadre    = $tipopadre;
                $sghprodNuevo->fechanacpadre = $fechanacpadre;
                
                $sghprodNuevo->espajuela = $espajuela;

                $sghprodNuevo->fecas = $fechEstSecado;

                $sghprodNuevo->ncelos   = $nroCelos;
                $sghprodNuevo->fecpc    = $fpCelo;
                $sghprodNuevo->edadpc   = $edadpc;
                $sghprodNuevo->fecuc    = $fuc;

                $sghprodNuevo->ientcel  = $ientcelos;
                $sghprodNuevo->iserv    = $intEntreServ;
                $sghprodNuevo->ientpar  = $intentpart; 

                $sghprodNuevo->iparps = $iparpc;
                $sghprodNuevo->iparpc = $iparpc; 

                $sghprodNuevo->id_temp_repr = $tempid; //Se guarda la temporada de reproduccion.
                $sghprodNuevo->nciclo = $idCicloPren; #$id_ciclo;
                $sghprodNuevo->id_finca = $id_finca;

            $sghprodNuevo->save(); 

           
            $fecsistema = Carbon::now(); 
            
            $mv1Nuevo = new \App\Models\sgmv1;

            $mv1Nuevo->id_serie = $id_serie;
            $mv1Nuevo->codmadre = $request->serie;
            $mv1Nuevo->serie_hijo = $request->seriecria1;
            $mv1Nuevo->codpadre =   $codpadre;

            # Como se trata de un parto nuevo vivo, la tipologia viene  calcualda asi
            $tipologiaPartoNuevo = DB::table('sgtipologias')
                ->where([
                        ['edad','=', 0],
                        ['sexo','=',$request->sexocria1],
                        ['peso','<=',$request->pesoicria1],
                        ['destetado','=',0],
                        ['id_especie',$especie_finca]
                        ])
                ->get();

            foreach ($tipologiaPartoNuevo as $key) {
                $idtipoPartNuevo    = $key->id_tipologia;
                $nombreTipo         = $key->nombre_tipologia;
                $destetado          = $key->destetado;
                #Sacamos los parametros tipologicos.
                $nroMonta           = $key->nro_monta;
                $prenada            = $key->prenada; 
                $parida             = $key->parida; 
                $tieneCria          = $key->tienecria; 
                $criaViva           = $key->criaviva;
                $ordenho            = $key->ordenho;
                $detectaCelo        = $key->detectacelo; 
            }

                $mv1Nuevo->tipologia    = $nombreTipo;
                $mv1Nuevo->id_tipo      = $idtipoPartNuevo;

                $mv1Nuevo->caso     = $caso;
                $mv1Nuevo->fecha    = $request->fnac;
                $mv1Nuevo->fecs     = $fecsistema;

                $mv1Nuevo->id_finca = $id_finca;

            $mv1Nuevo->save();

            # Segunda Cria muerta mv1
            # Se actualiza la tabla mv1 manejo de vientre para cría muerta                 
            $mv1Nuevo = new \App\Models\sgmv1;
            
                $mv1Nuevo->id_serie = $id_serie;
                $mv1Nuevo->codmadre = $request->serie;

                $mv1Nuevo->caso = $casoM;
                $mv1Nuevo->fecha = $request->fnacmuerte2;
                $mv1Nuevo->fecs = $fecsistema;

                $mv1Nuevo->id_finca = $id_finca;

            $mv1Nuevo->save();

            $datosDeVidaNuevo = new \App\Models\sgdatosvida;

                $datosDeVidaNuevo->id_serie = $id_serie;
                $datosDeVidaNuevo->seriem   = $series->serie;
                $datosDeVidaNuevo->fecha    = $request->fnac;
                $datosDeVidaNuevo->caso     = $caso;
                $datosDeVidaNuevo->nservicios = $series->nservi;
                $datosDeVidaNuevo->pesps    = $pesops;
                $datosDeVidaNuevo->edadps   = $edadPservicio;

                $datosDeVidaNuevo->codp   = $codpadre;
                $datosDeVidaNuevo->edadpp = $edadPp;

                $datosDeVidaNuevo->serieh = $request->seriecria1;
                $datosDeVidaNuevo->pespih = $request->pesoicria1;

                $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                
                $datosDeVidaNuevo->diapr    = $retVal;
                $datosDeVidaNuevo->ncelos   = $nroCelos;
                $datosDeVidaNuevo->edadpc   = $edadpc;

                $datosDeVidaNuevo->fecas    = $fechEstSecado;

                $datosDeVidaNuevo->ientpar  = $intentpart; 
                $datosDeVidaNuevo->ientcel  = $ientcelos;
                $datosDeVidaNuevo->iserv    = $intEntreServ;
                $datosDeVidaNuevo->iee      = $ieeDifDias; # Mejorar

                $datosDeVidaNuevo->id_finca = $id_finca;

            $datosDeVidaNuevo->save();
            

            $datosDeVidaNuevo2 = new \App\Models\sgdatosvida;

                $datosDeVidaNuevo2->id_serie    = $id_serie;
                $datosDeVidaNuevo2->seriem      = $series->serie;
                $datosDeVidaNuevo2->fecha       = $request->fnacmuerte2;
                $datosDeVidaNuevo2->caso        = $casoM;
                $datosDeVidaNuevo2->nservicios = $series->nservi;
                $datosDeVidaNuevo2->pesps       = $pesops;
                $datosDeVidaNuevo2->edadps      = $edadPservicio;
                $datosDeVidaNuevo2->codp        = $codpadre;
                $datosDeVidaNuevo2->edadpp      = $edadPp;

                $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                            
                $datosDeVidaNuevo2->diapr   = $retVal;
                $datosDeVidaNuevo2->ncelos  = $nroCelos;
                $datosDeVidaNuevo2->edadpc  = $edadpc;

                $datosDeVidaNuevo2->fecas   = $fechEstSecado;

                $datosDeVidaNuevo2->ientpar = $intentpart; 
                $datosDeVidaNuevo2->ientcel = $ientcelos;
                $datosDeVidaNuevo2->iserv   = $intEntreServ;
                $datosDeVidaNuevo2->iee     = $ieeDifDias; # Mejorar

                $datosDeVidaNuevo2->id_finca = $id_finca;

            $datosDeVidaNuevo2->save();
            /*
            * Aqui se debe actualizar la tabla sganims cuando se realiza el parto
            */
            $partoRegistro = DB::table('sganims')
                        ->where('id_finca','=', $id_finca)
                        ->where('id','=',$id_serie)
                        ->update(['nparto'      =>$countparto,
                                'fecup'       =>$fultParto,
                                'tipo'        =>$nuevaTipologiaName,
                                'id_tipologia'=>$idTipologiaNueva,
                                'tipoanterior'=>$tipoAnterior,
                                #Actualizamos los parametros tipologicos.
                                'prenada'     => $prenhada,
                                'parida'      => $parida,  
                                'tienecria'   =>$tienecria,
                                'criaviva'    =>$criaViva,
                                'ordenho'     =>$ordeNho,
                                'detectacelo' =>$detectaCelo,
                                'frealpre'    => $tiempoRealPrenez,
                                'updated_at'  =>$timesTamps]);
            /*
            * Sacamos la Tipologia inicial
            */  
            $tipoPartoNuevo = DB::table('sgtipologias')
                        ->where([
                                ['sexo','=',$request->sexocria1],
                                ['edad','=',0],
                                ['peso','<=',$request->pesoicria1],
                                ['id_especie',$especie_finca],
                                ])
                        ->get();


            foreach ($tipoPartoNuevo as $key) {
                $nombreTipo = $key->nombre_tipologia;
                $idTipo     = $key->id_tipologia;
                $destetado  = $key->destetado;
                #Sacamos los parametros tipologicos.
                $nroMonta   = $key->nro_monta;
                $prenada    = $key->prenada; 
                $parida     = $key->parida; 
                $tieneCria  = $key->tienecria; 
                $criaViva   = $key->criaviva;
                $ordenho    = $key->ordenho;
                $detectaCelo  = $key->detectacelo;
            }
               
            $razaPartoNuevo = DB::table('sgrazas')
                        ->where('nombreraza','=',$request->razacria1)
                        ->where('id_especie',$especie_finca)
                        ->get();
            foreach ($razaPartoNuevo as $key) {
                $idraza = $key->idraza;     
            }

            $condPartoNuevo = DB::table('sgcondicioncorporals')
                        ->where('nombre_condicion','=',$request->condicorpocria1)
                        ->get();    

            foreach ($condPartoNuevo as $key ) {
                $idcondicion = $key->id_condicion;      
            }   
                       
            $nuevaSerieParto = new \App\Models\sganim;

                $nuevaSerieParto->serie     = $request->seriecria1;
                $nuevaSerieParto->chipt_id  = $request->chiptid1;
                $nuevaSerieParto->sexo      = $request->sexocria1;
                $nuevaSerieParto->nombrelote = $request->lotecria1;
                $nuevaSerieParto->codmadre  = $series->serie; # Es la Serie que pario

                $nuevaSerieParto->codpadre    = $toroTemporada;
                $nuevaSerieParto->espajuela   = $espajuela; #voy a verificarlo
                $nuevaSerieParto->pajuela     = $toroPajuela;

                $nuevaSerieParto->fnac        = $request->fnac;
                $nuevaSerieParto->fecr        = $request->fnac;
                $nuevaSerieParto->motivo      = null; #Lo voy a Sacar
                $nuevaSerieParto->status      = 1; #Activo
                $nuevaSerieParto->tipo        = $nombreTipo;
                $nuevaSerieParto->color_pelaje = $request->colorpelaje; 
                $nuevaSerieParto->observa      = $request->observa;
                $nuevaSerieParto->procede      = $finca->nombre;
                $nuevaSerieParto->pesoi        = $request->pesoicria1;

                $nuevaSerieParto->pesoactual = $request->pesoicria1;
                $nuevaSerieParto->fulpes     = $request->fnac;

                $nuevaSerieParto->destatado = $destetado;
                $nuevaSerieParto->edad      = "0-0"; #hardcode.
                $nuevaSerieParto->id_tipologia  = $idTipo;
                $nuevaSerieParto->idraza        = $idraza;
                $nuevaSerieParto->id_condicion  = $idcondicion;
                $nuevaSerieParto->lnaci         = $series->nombrelote;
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
        }
                
        # 5-> Parto Morocho nace muerto la primera Cría y la segunda viva.

        if ( ($request->tipoparto=="on") and ($request->condicionnac1==0) and ($request->condicionnac2==1) ) 
        {
        
            # Validamos los campos que utilizaremos
        
            $request->validate([
                'seriecria2'        => ['required',],
                'razacria2'         => ['required',],
                'pesoicria2'        => ['required',],
                'lotecria2'         => ['required',],
                'condicorpocria2'   => ['required',],
                'fnac2'             => ['required',],
                'fnacmuerte'        => ['required',],
                'muerterazacria1'   => ['required',],
                'causamuerte1'  => ['required',],
            ]);

            # Aquí colocamos la Marca Vi para clasificar que ha nacido vivo y Mu que
            # ha nacido muerto
            $marca  = "Vi"; 	 // hardcod
            $marca2 = "Mu"; 	 // hardcod
          
            $tipoActual = $series->tipo;

            
            $caso   = "PART M V"; //hardcod
            $casoM  = "PART M NAC. M"; //hardcod


            #1.- Validamos que en parto no exista el mismo serial
            $buscaSerieParto = DB::table('sgpartos')
                ->where([
                        ['id_finca',$id_finca],
                        ['becer1', $request->seriecria2],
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
                        ['serie', $request->seriecria2],
                        ])
                ->get(); 

            if ($buscaSerie->count()>0) {
            # Si existe el numero de serie, entonces enviamos la alerta
                return back()->with('msj_duplicado','duplicado');             
            }     
            
            $buscaChip_Cria2 = DB::table('sganims')
                ->where([
                        ['id_finca',$id_finca],
                        ['chipt_id', $request->chiptid2],
                        ['chipt_id','<>',null],
                        ])
                ->get(); 

            if ($buscaChip_Cria2->count()>0) {
                return back()->with('msj_duplicado','chipduplicado');             
            }

             $fecPartoMenos = Carbon::parse($fechAproxPartoIni)->subDays($masMenos);
            $fecPartoMas   = Carbon::parse($fechAproxPartoFin)->addDays($masMenos);


            # 1. Parto (Extemporaneo) Temporada.  
            if( ($diasPreActual>$tiempoLimit) && (is_null($pre_culminada) ) && $fechAproxParto >= $fecPartoMenos && $fechAproxParto <= $fecPartoMas ) {

                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest."~".$toroTemporada."~".$toroPajuela."~".$resp."~".$esTemporada."~".$data."~".$metodoPrenez;
            
                return back()->with('msj_pre',$strParametros);
            }  

            # Parto Extemporaneo pero no es de temporada
            if(is_null($pre_culminada) && $diasPreActual>$tiempoLimit && $fechAproxParto < $fecPartoMenos || $fecParto > $fecPartoMas) {
         
                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest;

                return back()->with('parto_ft',$strParametros);

            }

            # Dias de Prenez son menores al 2do Trimestre
            if ($diasPreActual<=$t2) {
                return back()->with('info', 'int');
            }

            # Parto en tiempo pero no es de temporada
            if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto < $fecPartoMenos || $fecParto > $fecPartoMas) {
                # return bac()->with('msjpre','pre_ft');

                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest;

                return back()->with('parto_ft',$strParametros);

            }   

            if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto >= $fecPartoMenos && $fecParto <= $fecPartoMas){
                #Aqui solo guardamos el parto 
                $partoNuevo = new \App\Models\sgparto;

                    $partoNuevo->id_serie   = $id_serie;
                    $partoNuevo->serie      = $request->serie;
                    $partoNuevo->tipo       = null;
                    $partoNuevo->estado     = $request->condicorpo;
                    $partoNuevo->edad       = $request->edad;
                    $partoNuevo->tipoap     = $tipoActual = $series->tipo;
                    $partoNuevo->fecup      = $request->fecup;

                    # Comienza los datos de la Cría 2 #
                    $partoNuevo->fecpar     = $request->fnac2;
                    $partoNuevo->sexo1      = $request->sexocria2;
                    $partoNuevo->becer1     = $request->seriecria2;
                    $partoNuevo->lotebecerro1   = $request->lotecria2;
                    $partoNuevo->obspar1        = $request->observa2;
                    $partoNuevo->edobece1       = $request->condicorpocria2;
                    $partoNuevo->razabe         = $request->razacria2;
                    $partoNuevo->pesoib1        = $request->pesoicria2;
                    $partoNuevo->ientpar        = $request->ier;
                    $partoNuevo->marcabec2      = $marca;
                    $partoNuevo->color_pelaje1  = $request->colorpelaje1;

                    # Comienza los datos de la Cría 1 #
                    $partoNuevo->causanm    = $request->causamuerte1;
                    $partoNuevo->obsernm    = $request->observamuerte1;
                    $partoNuevo->marcabec1  = $marca2;

                    $partoNuevo->id_ciclo   = $idCicloPren; #$id_ciclo;
                    $partoNuevo->id_finca   = $id_finca;
                    $partoNuevo->estemporada    = $esTemporada;
                    $partoNuevo->tempid         = $tempid;
                    $partoNuevo->data           = $data;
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
            }else{
                return back()->with('parto','fueralimites');
            }
           
        
              $countparto = DB::table('sgpartos')
                    ->where([
                            ['id_finca','=',$id_finca],
                            ['id_serie','=',$id_serie]
                            ])
                    ->count(); 

            $nroparto = DB::table('sghistoricotemprepros')
                    ->whereDate('fecharegistro','=',$request->fnac)
                    ->where([
                            ['id_finca','=', $id_finca],
                            ['id_ciclo','=', $idCicloPren]
                            ])
                    ->update(['nropart'=>$countparto,
                              'updated_at'=>$timesTamps  
                             ]);  
            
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

            # Actualizamos si se efectua el parto.
            $tipologia= DB::table('sgtipologias')
                    ->where([
                            ['edad','=',$edad],
                            ['peso','=',$peso],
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
                    $paridaVtr     = $key->parida;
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

            $tipologiaParto = DB::table('sgpartos')
                    ->where([
                            ['id_finca','=',$id_finca],
                            ['id_ciclo','=',$idCicloPren],
                            ['id_serie','=',$id_serie],
                            ])
                    ->update(['tipo'=>$nuevaTipologiaName,
                              'updated_at'=>$timesTamps  
                             ]);        
         
            $servicio = DB::table('sgservs')
                    ->select(DB::raw('MIN(fecha) as fpserv'))
                        ->where([
                                ['id_serie','=',$id_serie],
                                ['id_finca','=',$id_finca],
                                ])
                        ->get();
             
            if ($servicio->count()>0) {
                #Si existe el servicio buscamo la fecha del primer servicio.
                foreach ($servicio as $key) {
                    $fechaPrimerServicio = $key->fpserv;    
                }
            } 

            $fechaPrimerServicio = ($servicio->count()>0) ? $fechaPrimerServicio : null ;

            # Con la fecha del primer servicio buscamo la tipologia primer servicio
            $tipoPrimerServicio = DB::table('sgservs')
                    ->whereDate('fecha','=',$fechaPrimerServicio)
                    ->where([
                            ['id_serie','=',$id_serie],
                            ['id_finca','=',$id_finca]
                            ])
                    ->get();

            if ($tipoPrimerServicio->count()>0) {
 
                foreach ($tipoPrimerServicio as $key) {
                    $id_tipologia    = $key->id_tipologia;
                    $pesops          = $key->peso;      
                }
          
                $tipologia = \App\Models\sgtipologia::findOrFail($id_tipologia);
            } #Fin ./ Tipologia y Edad Cuando se realizó el primer servicio

            $tipops = ($tipoPrimerServicio->count()>0) ? $tipologia->nombre_tipologia : null ;
            $pesops = ($tipoPrimerServicio->count()>0) ? $pesops : null ;

            # Aquí buscamos la fecha del primer servicio donde se generó la preñez  
            $servicioPrimerPrenez = DB::table('sgprenhez_historicos')
                    ->select(DB::raw('MIN(fecser) as fespr'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ['toropaj','<>',null],
                            ])
                    ->orWhere('torotemp','<>',null)
                    ->get();  

            if ( $servicioPrimerPrenez->count()>0) {
                foreach ($servicioPrimerPrenez as $key) {
                    $fechasPr = $key->fespr; 
                }
            }
            $fechasPr = ($servicioPrimerPrenez->count()>0) ? $fechasPr : null ;
            
            $pajuela = DB::table('sgpajus')
                ->where([
                        ['id_finca','=',$id_finca],
                        ['serie','=',$toroPajuela],
                        ])
                ->get();
           
            if ($pajuela->count()>0) {
                foreach ($pajuela as $key) {
                    $idpaju      = $key->id;
                    $razapaju    = $key->nombreraza;
                    $fechanac    = $key->fnac;
                    $nombrepa    = $key->nomb; 
                }
            } 
            
            $nombrepadre = ($pajuela->count()>0) ? $nombrepa : null ;
            $razapadre   = ($pajuela->count()>0) ? $razapaju : null ;
            $fechanacpadre = ($pajuela->count()>0) ? $fechanac : null ;
            $espajuela = ($pajuela->count()>0) ? 1 : 0; 
            $idpaju = ($pajuela->count()>0) ? $idpaju : null ;


            $toroPadrotes = DB::table('sganims')
                ->where([
                        ['id_finca','=',$id_finca],
                        ['serie','=',$toroTemporada],
                        ])
                ->get();

            if ($toroPadrotes->count()>0) {
                foreach ($toroPadrotes as $key) {
                    $razatoro       = $key->idraza;
                    $idtipo         = $key->id_tipologia;
                    $fecnacPadre    = $key->fnac;
                }
            
                $raza       = \App\Models\sgraza::findOrFail($razatoro);
                $tipotoro   = \App\Models\sgtipologia::findOrFail($idtipo);
            } 

            $razapadre  =  ($toroPadrotes->count()>0) ? $raza->nombreraza : null ;
            $tipopadre  = ($toroPadrotes->count()>0) ? $tipotoro->nombre_tipologia: null ;
            $fechanacpadre  = ($toroPadrotes->count()>0) ? $fecnacPadre: null;
             
 
            # Ubicamosla Edad primer servicio
            $edadPrimerServicio = DB::table('sgservs')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fecha','=', $fechaPrimerServicio)
                    ->get();        

            if ($edadPrimerServicio->count()>0) {
                foreach ($edadPrimerServicio as $key ) {
                    $edadPservicio = $key->edad;
                }
            } 
            
            $edadPservicio =  ($edadPrimerServicio->count()>0) ? $edadPservicio : null ;
           
            $fechaPrimerParto = DB::table('sgpartos')
                    ->select(DB::raw('MIN(fecpar) as fprimerParto'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 

            if ($fechaPrimerParto->count()>0) {
                foreach ($fechaPrimerParto as $key) {
                    $fpParto = $key->fprimerParto; 
                }               
            } 
            $fpParto = ($fechaPrimerParto->count()>0) ? $fpParto : null ;

            $edadPrimerParto = DB::table('sgpartos')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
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
                        ['id_ciclo','=',$idCicloPren],
                        ['id_serie','=',$id_serie],
                        ])
                ->get();

            $nroCelos = $celos->count();    
              
            $fechaPrimerCelo = DB::table('sgcelos')
                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                ->where([
                    ['id_finca','=',$id_finca],
                   # ['id_ciclo','=',$id_ciclo],
                    ['id_serie','=',$id_serie],
                    ])
                ->get(); 
        
            if ( $fechaPrimerCelo->count()>0) {

                foreach ($fechaPrimerCelo as $key) {
                    $fPrimerCelo = $key->fecPrimerCelo;
                }

                $fpCelo = $fPrimerCelo;
                # Se calcula con la herramienta carbon la edad
                $year = Carbon::parse($series->fnac)->diffInYears($fpCelo);    
                $dt = $year*12;
                $months = Carbon::parse($series->fnac)->diffInMonths($fpCelo) - $dt;
                $edadpc = $year."-".$months;
                                
            } 
            $fpCelo = ($fechaPrimerCelo->count()>0) ? $fpCelo : null ;
            $edadpc = ($fechaPrimerCelo->count()>0) ? $edadpc : null ;


            $fechaUltimoCelo = DB::table('sgcelos')
                    ->select(DB::raw('MAX(fechr) as fecUltimoCelo'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_ciclo','=',$idCicloPren],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 
            
            # Comprobamos si el ultimo celo existe.
            
            if ( $fechaUltimoCelo->count()>0 ) {
                foreach ($fechaUltimoCelo as $key) {
                    $fuCelo = $key->fecUltimoCelo;
                }
                $fuc = $fuCelo;
            }   

            $fuc = ( $fechaUltimoCelo->count()>0 ) ? $fuc : null ;
            

            $ultimoCelo = DB::table('sgcelos')
                    ->where([
                            ['id_finca', '=',$id_finca],
                           # ['id_ciclo','=',$id_ciclo],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fechr','=',$fuc)
                    ->get(); 

            if ( ($ultimoCelo->count()>0) ) {
                foreach ($ultimoCelo as $key ) {
                    $ientcel = $key->dias; 
                }   
                $ientcelos = $ientcel;
            } 
            $ientcelos = ($ultimoCelo->count()>0) ? $ientcelos : null ;   
            
            $ultServicio = DB::table('sgservs')
                    ->select(DB::raw('MAX(fecha) as fultservicio'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get();

            if ($ultServicio->count()>0) {
                foreach ($ultServicio as $key) {
                    $fultserv = $key->fultservicio;
                }
            } 

            $fultserv = ($ultServicio->count()>0) ? $fultserv : null ;

            # Ubicamosla iserv del ultimo servicio
            $intServicio = DB::table('sgservs')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fecha','=', $fultserv)
                    ->get();        
            
            if ($intServicio->count()>0 ) {
                foreach ($intServicio as $key ) {
                    $intEntreServ = $key->iers; 
                }   
            } 
            
            $intEntreServ = ($intServicio->count()>0 ) ? $intEntreServ : null ;
            

            $fechaUltimoParto = DB::table('sgpartos')
                    ->select(DB::raw('MAX(fecpar) as fultParto'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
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
                            ['id_serie','=',$id_serie],
                            ])
                ->whereDate('fecpar','=',$fultParto)
                ->get();                        
            
            if ($intervaloEntreParto->count()>0) {
                
                foreach ($intervaloEntreParto as $key) {
                    $intentpart = $key->ientpar; 
                }
            
            } 
            $intentpart = ($intervaloEntreParto->count()>0) ? $intentpart : null ;

            if ( ($intentpart>0) and !($fpCelo==null)  ) {
                # si el Intervalo entre parto existe.
                $difdias = Carbon::parse($fpCelo)->diffInDays($fultParto);
                $iparpc = $intentpart - $difdias;
            } 
            $iparpc = (($intentpart>0) and !($fpCelo==null)) ? $iparpc : null ;
                    
            $sghprodNuevo = new \App\Models\sghprenhez;

                $sghprodNuevo->id_serie     = $id_serie;
                $sghprodNuevo->serie        = $series->serie;
                $sghprodNuevo->tipo         = $tipoAnterior;

                #Condicion de la madres
                $sghprodNuevo->estado       = $condicion->nombre_condicion;
                $sghprodNuevo->raza         = $raza->nombreraza;
                $sghprodNuevo->idraza       = $raza->idraza;
                
                $sghprodNuevo->edad         = $request->edad;
                $sghprodNuevo->nservi       = $series->nservi;
                $sghprodNuevo->tipops       = $tipops;
                $sghprodNuevo->pesps        = $pesops;
                $sghprodNuevo->fecps        = $fechaPrimerServicio;
                $sghprodNuevo->edadps       = $edadPservicio;

                $sghprodNuevo->fecspr       = $fechasPr;
                $sghprodNuevo->codtp        = $toroPajuela;
                $sghprodNuevo->respi        = $resp;
                $sghprodNuevo->torotemp     = $toroTemporada;

                $sghprodNuevo->tipoap       = $series->tipoanterior;
                $sghprodNuevo->fecup        = $fultParto;
                $sghprodNuevo->edadpp       = $edadPp;
                /*
                * Datos del animal cría 2
                */
                $sghprodNuevo->fecpar       = $request->fnac2; //La fecha en que nace la cria
                $sghprodNuevo->sexo1        = $request->sexocria2;
                $sghprodNuevo->becer1       = $request->seriecria2;
                $sghprodNuevo->obsebec1     = $request->observa2;
                $sghprodNuevo->edobece1     = $request->condicorpocria2;
                $sghprodNuevo->razabe       = $request->razacria2;
                $sghprodNuevo->pesoib1      = $request->pesoicria2;
                
                $sghprodNuevo->marcabec2 = $marca;
                
                $sghprodNuevo->obsernm      = $request->observamuerte1;
                $sghprodNuevo->causanm      = $request->causamuerte1;
                
                $sghprodNuevo->marcabec1    = $marca2;
                        
                #Verificamos si viene el padre es pajuela o torotemporada.
                

                $codpadre = (!$toroPajuela==null) ? $toroPajuela : $toroTemporada ; 

                if (($toroPajuela==null) and ($toroTemporada==null)) {
                    $codpadre = null; //Se desconoce el valor del codigo del padre; 
                }

                $sghprodNuevo->codp         = $codpadre;
                $sghprodNuevo->razapadre    = $razapadre;
                $sghprodNuevo->nombrepadre  = $nombrepadre;
                $sghprodNuevo->tipopadre    = $tipopadre;
                $sghprodNuevo->fechanacpadre = $fechanacpadre;
                
                $sghprodNuevo->espajuela = $espajuela;

                $sghprodNuevo->fecas = $fechEstSecado;

                $sghprodNuevo->ncelos   = $nroCelos;
                $sghprodNuevo->fecpc    = $fpCelo;
                $sghprodNuevo->edadpc   = $edadpc;
                $sghprodNuevo->fecuc    = $fuc;

                $sghprodNuevo->ientcel  = $ientcelos;
                $sghprodNuevo->iserv    = $intEntreServ;
                $sghprodNuevo->ientpar  = $intentpart; 

                $sghprodNuevo->iparps   = $iparpc;
                $sghprodNuevo->iparpc   = $iparpc; 

                $sghprodNuevo->id_temp_repr = $tempid; //Se guarda la temporada de reproduccion.
                $sghprodNuevo->nciclo       = $idCicloPren; #$id_ciclo;
                $sghprodNuevo->id_finca     = $id_finca;

            $sghprodNuevo->save(); 

                   
            $fecsistema = Carbon::now(); 
                
                $mv1Nuevo = new \App\Models\sgmv1;

                    $mv1Nuevo->id_serie = $id_serie;
                    $mv1Nuevo->codmadre = $request->serie;
                    $mv1Nuevo->serie_hijo = $request->seriecria2;
                    $mv1Nuevo->codpadre =   $codpadre;

                # Como se trata de un parto nuevo vivo, la tipologia viene  calcualda asi
                $tipologiaPartoNuevo = DB::table('sgtipologias')
                    ->where([
                            ['edad','=', 0],
                            ['sexo','=',$request->sexocria2],
                            ['peso','<=',$request->pesoicria2],
                            ['destetado','=',0],
                            ['id_especie',$especie_finca],
                            ])
                    ->get();

                foreach ($tipologiaPartoNuevo as $key) {
                    $idtipoPartNuevo    = $key->id_tipologia;
                    $nombreTipo         = $key->nombre_tipologia; 
                    $destetado          = $key->destetado;
                    #Sacamos los parametros tipologicos.
                    $nroMonta       = $key->nro_monta;
                    $prenada        = $key->prenada; 
                    $parida     = $key->parida; 
                    $tieneCria  = $key->tienecria; 
                    $criaViva   = $key->criaviva;
                    $ordenho    = $key->ordenho;
                    $detectaCelo    = $key->detectacelo;
                }

                    $mv1Nuevo->tipologia    = $nombreTipo;
                    $mv1Nuevo->id_tipo      = $idtipoPartNuevo;

                    $mv1Nuevo->caso     = $caso;
                    $mv1Nuevo->fecha    = $request->fnac2;
                    $mv1Nuevo->fecs     = $fecsistema;

                    $mv1Nuevo->id_finca = $id_finca;

                $mv1Nuevo->save();

                # Segunda Cria 1 muerta mv1
                # Se actualiza la tabla mv1 manejo de vientre para cría muerta                 
                $mv1Nuevo = new \App\Models\sgmv1;

                    $mv1Nuevo->id_serie = $id_serie;
                    $mv1Nuevo->codmadre = $request->serie;

                    $mv1Nuevo->caso = $casoM;
                    $mv1Nuevo->fecha = $request->fnacmuerte;
                    $mv1Nuevo->fecs = $fecsistema;

                    $mv1Nuevo->id_finca = $id_finca;

                $mv1Nuevo->save();
                /*
                * Aqui Actualizamos la tabla datos de Vida
                */
                $datosDeVidaNuevo = new \App\Models\sgdatosvida;

                    $datosDeVidaNuevo->id_serie     = $id_serie;
                    $datosDeVidaNuevo->seriem       = $series->serie;
                    $datosDeVidaNuevo->fecha    = $request->fnac2;
                    $datosDeVidaNuevo->caso     = $caso;
                    $datosDeVidaNuevo->nservicios   = $series->nservi;
                    $datosDeVidaNuevo->pesps        = $pesops;
                    $datosDeVidaNuevo->edadps   = $edadPservicio;
                    $datosDeVidaNuevo->codp     = $codpadre;
                    $datosDeVidaNuevo->edadpp   = $edadPp;

                    $datosDeVidaNuevo->serieh = $request->seriecria1;
                    $datosDeVidaNuevo->pespih = $request->pesoicria1;

                    $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                    
                    $datosDeVidaNuevo->diapr    = $retVal;
                    $datosDeVidaNuevo->ncelos   = $nroCelos;
                    $datosDeVidaNuevo->edadpc   = $edadpc;

                    $datosDeVidaNuevo->fecas = $fechEstSecado;

                    $datosDeVidaNuevo->ientpar = $intentpart; 
                    $datosDeVidaNuevo->ientcel = $ientcelos;
                    $datosDeVidaNuevo->iserv    = $intEntreServ;
                    $datosDeVidaNuevo->iee      = $ieeDifDias; 

                    $datosDeVidaNuevo->id_finca = $id_finca;

                $datosDeVidaNuevo->save();
                    
                /*
                * Actualizamos nuevamente la tabla Datos de Vida para la cria Muerta
                */
                $datosDeVidaNuevo2 = new \App\Models\sgdatosvida;

                    $datosDeVidaNuevo2->id_serie    = $id_serie;
                    $datosDeVidaNuevo2->seriem      = $series->serie;
                    $datosDeVidaNuevo2->fecha   = $request->fnacmuerte;
                    $datosDeVidaNuevo2->caso    = $casoM;
                    $datosDeVidaNuevo2->nservicios  = $series->nservi;
                    $datosDeVidaNuevo2->pesps       = $pesops;
                    $datosDeVidaNuevo2->edadps  = $edadPservicio;
                    $datosDeVidaNuevo2->codp    = $codpadre;
                    $datosDeVidaNuevo2->edadpp  = $edadPp;

                    //$datosDeVidaNuevo->serieh = $request->seriecria2;
                    //$datosDeVidaNuevo->pespih = $request->pesoicria2;

                    $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                                
                    $datosDeVidaNuevo2->diapr   = $retVal;
                    $datosDeVidaNuevo2->ncelos  = $nroCelos;
                    $datosDeVidaNuevo2->edadpc  = $edadpc;

                    $datosDeVidaNuevo2->fecas = $fechEstSecado;

                    $datosDeVidaNuevo2->ientpar     = $intentpart; 
                    $datosDeVidaNuevo2->ientcel     = $ientcelos;
                    $datosDeVidaNuevo2->iserv   = $intEntreServ;
                    $datosDeVidaNuevo2->iee     = $ieeDifDias; 

                    $datosDeVidaNuevo2->id_finca = $id_finca;

                $datosDeVidaNuevo2->save();
               
                $partoRegistro = DB::table('sganims')
                        ->where('id_finca','=', $id_finca)
                        ->where('id','=',$id_serie)
                        ->update(['nparto'      =>$countparto,
                                    'fecup'     =>$fultParto,
                                    'tipo'      =>$nuevaTipologiaName,
                                    'id_tipologia'  =>$idTipologiaNueva,
                                    'tipoanterior'  =>$tipoAnterior,
                                    #Actualizamos los parametros tipologicos.
                                    'prenada'   =>$prenhada,
                                    'parida'    =>$paridaVtr,
                                    'tienecria' =>$tienecria,
                                    'criaviva'  =>$criaViva,
                                    'ordenho'   =>$ordeNho,
                                    'detectacelo'   =>$detectaCelo,
                                    'frealpre'       => $tiempoRealPrenez,
                                    'updated_at'    =>$timesTamps]);
                 
                $tipoPartoNuevo = DB::table('sgtipologias')
                    ->where([
                            ['sexo','=',$request->sexocria2],
                            ['edad','=',0],
                            ['peso','<=',$request->pesoicria2],
                            ['id_especie',$especie_finca]
                            ])
                    ->get();

                foreach ($tipoPartoNuevo as $key) {
                            $nombreTipo     = $key->nombre_tipologia;
                            $idTipo         = $key->id_tipologia;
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
                  
                $razaPartoNuevo = DB::table('sgrazas')
                            ->where('nombreraza','=',$request->razacria2)
                            ->where('id_especie',$especie_finca)
                            ->get();
                foreach ($razaPartoNuevo as $key) {
                                $idraza = $key->idraza;     
                }

                $condPartoNuevo = DB::table('sgcondicioncorporals')
                            ->where('nombre_condicion','=',$request->condicorpocria2)
                            ->get();    

                foreach ($condPartoNuevo as $key ) {
                    $idcondicion = $key->id_condicion;      
                }   
                /*
                * Por ultimo Creamos la Ficha de Ganado para la nueva Cría 1 Viva
                */            
                $nuevaSerieParto = new \App\Models\sganim;

                    $nuevaSerieParto->serie         = $request->seriecria2;
                    $nuevaSerieParto->chipt_id      = $request->chiptid2;
                    $nuevaSerieParto->sexo          = $request->sexocria2;
                    $nuevaSerieParto->nombrelote    = $request->lotecria2;
                    $nuevaSerieParto->codmadre      = $series->serie; # Es la Serie que pario

                    $nuevaSerieParto->codpadre    = $toroTemporada;
                    $nuevaSerieParto->espajuela   = $espajuela; #voy a verificarlo
                    $nuevaSerieParto->pajuela     = $toroPajuela;

                    $nuevaSerieParto->fnac      = $request->fnac2;
                    $nuevaSerieParto->fecr      = $request->fnac2;
                    
                    $nuevaSerieParto->motivo    = null; #Lo voy a Sacar
                    $nuevaSerieParto->status    = 1; #Activo
                    $nuevaSerieParto->tipo      = $nombreTipo;
                    $nuevaSerieParto->color_pelaje  = $request->colorpelaje1; 
                    $nuevaSerieParto->observa       = $request->observa2;
                    $nuevaSerieParto->procede       = $finca->nombre;
                    $nuevaSerieParto->pesoi         = $request->pesoicria2;

                    $nuevaSerieParto->pesoactual    = $request->pesoicria2;
                    $nuevaSerieParto->fulpes        = $request->fnac2;
                    
                    $nuevaSerieParto->destatado     = $destetado;
                    $nuevaSerieParto->edad          = "0-0"; #hardcode.
                    $nuevaSerieParto->id_tipologia  = $idTipo;
                    $nuevaSerieParto->idraza        = $idraza;
                    $nuevaSerieParto->id_condicion  = $idcondicion;
                    $nuevaSerieParto->lnaci         = $series->nombrelote;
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

        }
        
        # 6-> Partos Morochos y los dos nacen muertos.
        
        if ( ($request->tipoparto=="on") and ($request->condicionnac1==0) and ($request->condicionnac2==0) ) 
        {


            $request->validate([

                'fnacmuerte'        => ['required',],
                'muerterazacria1'   => ['required',],
                'causamuerte1'      => ['required',],
                'fnacmuerte2'       => ['required',],
                'muerterazacria2'   => ['required',],
                'causamuerte2'      => ['required',],
            ]);
            # Aquí colocamos la Marca Vi para clasificar que ha nacido vivo y Mu que
            # ha nacido muerto
            $marca  = "Mu"; 	 // hardcod
            $marca2 = "Mu"; 	 // hardcod
            
            $tipoActual = $series->tipo;
 
            $caso = "PART M"; //hardcod
            $casoM = "PART M NAC. M"; //hardcode

             $fecPartoMenos = Carbon::parse($fechAproxPartoIni)->subDays($masMenos);
            $fecPartoMas   = Carbon::parse($fechAproxPartoFin)->addDays($masMenos);


            # 1. Parto (Extemporaneo) Temporada.  
            if( ($diasPreActual>$tiempoLimit) && (is_null($pre_culminada) ) && $fechAproxParto >= $fecPartoMenos && $fechAproxParto <= $fecPartoMas ) {

                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest."~".$toroTemporada."~".$toroPajuela."~".$resp."~".$esTemporada."~".$data."~".$metodoPrenez;
            
                return back()->with('msj_pre',$strParametros);
            }  

            # Parto Extemporaneo pero no es de temporada
            if(is_null($pre_culminada) && $diasPreActual>$tiempoLimit && $fechAproxParto < $fecPartoMenos || $fecParto > $fecPartoMas) {
         
                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest;

                return back()->with('parto_ft',$strParametros);

            }

            # Dias de Prenez son menores al 2do Trimestre
            if ($diasPreActual<=$t2) {
                return back()->with('info', 'int');
            }

            # Parto en tiempo pero no es de temporada
            if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto < $fecPartoMenos || $fecParto > $fecPartoMas) {
                # return bac()->with('msjpre','pre_ft');

                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest;

                return back()->with('parto_ft',$strParametros);

            } 
            
            if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto >= $fecPartoMenos && $fecParto <= $fecPartoMas) {
                            #Aqui solo guardamos el parto 
                            
                $partoNuevo = new \App\Models\sgparto;

                        $partoNuevo->id_serie   = $id_serie;
                        $partoNuevo->serie      = $request->serie;
                        $partoNuevo->tipo       = null;
                        $partoNuevo->estado     = $request->condicorpo;
                        $partoNuevo->edad       = $request->edad;
                        $partoNuevo->tipoap     = $series->tipo;
                        $partoNuevo->fecup      = $request->fecup;

                        # Comienza los datos de la Cría 2 #
                        $partoNuevo->causanm1   = $request->causamuerte2;
                        $partoNuevo->obsernm1   = $request->observamuerte2;
                        $partoNuevo->marcabec2  = $marca2;
                        

                        # Comienza los datos de la Cría 1 #
                        $partoNuevo->razabe     = $request->razacria1;
                        $partoNuevo->fecpar     = $request->fnacmuerte;
                        $partoNuevo->causanm    = $request->causamuerte1;
                        $partoNuevo->obsernm    = $request->observamuerte1;
                        $partoNuevo->marcabec1  = $marca;
                        

                        $partoNuevo->id_ciclo   = $idCicloPren; #$id_ciclo;
                        $partoNuevo->id_finca   = $id_finca;
                        $partoNuevo->data       = $data;
                        $partoNuevo->estemporada = $esTemporada;
                        $partoNuevo->tempid      = $tempid;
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
            }else{
                return back()->with('parto','fueralimites');
            }

            $countparto = DB::table('sgpartos')
                    ->where([
                            ['id_finca','=',$id_finca],
                            ['id_serie','=',$id_serie]
                            ])
                    ->count(); 

            $nroparto = DB::table('sghistoricotemprepros')
                    ->whereDate('fecharegistro','=',$request->fnac)
                    ->where([
                            ['id_finca','=', $id_finca],
                            ['id_ciclo','=', $idCicloPren]
                            ])
                    ->update(['nropart'=>$countparto,
                              'updated_at'=>$timesTamps  
                             ]);  
            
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

            # Actualizamos si se efectua el parto.
            $tipologia= DB::table('sgtipologias')
                    ->where([
                            ['edad','=',$edad],
                            ['peso','=',$peso],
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
                    $paridaVtr     = $key->parida;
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

            $tipologiaParto = DB::table('sgpartos')
                    ->where([
                            ['id_finca','=',$id_finca],
                            ['id_ciclo','=',$idCicloPren],
                            ['id_serie','=',$id_serie],
                            ])
                    ->update(['tipo'=>$nuevaTipologiaName,
                              'updated_at'=>$timesTamps  
                             ]);        
         
            $servicio = DB::table('sgservs')
                    ->select(DB::raw('MIN(fecha) as fpserv'))
                        ->where([
                                ['id_serie','=',$id_serie],
                                ['id_finca','=',$id_finca],
                                ])
                        ->get();
             
            if ($servicio->count()>0) {
                #Si existe el servicio buscamo la fecha del primer servicio.
                foreach ($servicio as $key) {
                    $fechaPrimerServicio = $key->fpserv;    
                }
            } 

            $fechaPrimerServicio = ($servicio->count()>0) ? $fechaPrimerServicio : null ;

            # Con la fecha del primer servicio buscamo la tipologia primer servicio
            $tipoPrimerServicio = DB::table('sgservs')
                    ->whereDate('fecha','=',$fechaPrimerServicio)
                    ->where([
                            ['id_serie','=',$id_serie],
                            ['id_finca','=',$id_finca]
                            ])
                    ->get();

            if ($tipoPrimerServicio->count()>0) {
 
                foreach ($tipoPrimerServicio as $key) {
                    $id_tipologia    = $key->id_tipologia;
                    $pesops          = $key->peso;      
                }
          
                $tipologia = \App\Models\sgtipologia::findOrFail($id_tipologia);
            } #Fin ./ Tipologia y Edad Cuando se realizó el primer servicio

            $tipops = ($tipoPrimerServicio->count()>0) ? $tipologia->nombre_tipologia : null ;
            $pesops = ($tipoPrimerServicio->count()>0) ? $pesops : null ;

            # Aquí buscamos la fecha del primer servicio donde se generó la preñez  
            $servicioPrimerPrenez = DB::table('sgprenhez_historicos')
                    ->select(DB::raw('MIN(fecser) as fespr'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ['toropaj','<>',null],
                            ])
                    ->orWhere('torotemp','<>',null)
                    ->get();  

            if ( $servicioPrimerPrenez->count()>0) {
                foreach ($servicioPrimerPrenez as $key) {
                    $fechasPr = $key->fespr; 
                }
            }
            $fechasPr = ($servicioPrimerPrenez->count()>0) ? $fechasPr : null ;
            
            $pajuela = DB::table('sgpajus')
                ->where([
                        ['id_finca','=',$id_finca],
                        ['serie','=',$toroPajuela],
                        ])
                ->get();
           
            if ($pajuela->count()>0) {
                foreach ($pajuela as $key) {
                    $idpaju      = $key->id;
                    $razapaju    = $key->nombreraza;
                    $fechanac    = $key->fnac;
                    $nombrepa    = $key->nomb; 
                }
            } 
            
            $nombrepadre = ($pajuela->count()>0) ? $nombrepa : null ;
            $razapadre   = ($pajuela->count()>0) ? $razapaju : null ;
            $fechanacpadre = ($pajuela->count()>0) ? $fechanac : null ;
            $espajuela = ($pajuela->count()>0) ? 1 : 0; 
            $idpaju = ($pajuela->count()>0) ? $idpaju : null ;


            $toroPadrotes = DB::table('sganims')
                ->where([
                        ['id_finca','=',$id_finca],
                        ['serie','=',$toroTemporada],
                        ])
                ->get();

            if ($toroPadrotes->count()>0) {
                foreach ($toroPadrotes as $key) {
                    $razatoro       = $key->idraza;
                    $idtipo         = $key->id_tipologia;
                    $fecnacPadre    = $key->fnac;
                }
            
                $raza       = \App\Models\sgraza::findOrFail($razatoro);
                $tipotoro   = \App\Models\sgtipologia::findOrFail($idtipo);
            } 

            $razapadre  =  ($toroPadrotes->count()>0) ? $raza->nombreraza : null ;
            $tipopadre  = ($toroPadrotes->count()>0) ? $tipotoro->nombre_tipologia: null ;
            $fechanacpadre  = ($toroPadrotes->count()>0) ? $fecnacPadre: null;
             
 
            # Ubicamosla Edad primer servicio
            $edadPrimerServicio = DB::table('sgservs')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fecha','=', $fechaPrimerServicio)
                    ->get();        

            if ($edadPrimerServicio->count()>0) {
                foreach ($edadPrimerServicio as $key ) {
                    $edadPservicio = $key->edad;
                }
            } 
            
            $edadPservicio =  ($edadPrimerServicio->count()>0) ? $edadPservicio : null ;
           
            $fechaPrimerParto = DB::table('sgpartos')
                    ->select(DB::raw('MIN(fecpar) as fprimerParto'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 

            if ($fechaPrimerParto->count()>0) {
                foreach ($fechaPrimerParto as $key) {
                    $fpParto = $key->fprimerParto; 
                }               
            } 
            $fpParto = ($fechaPrimerParto->count()>0) ? $fpParto : null ;

            $edadPrimerParto = DB::table('sgpartos')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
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
                        ['id_ciclo','=',$idCicloPren],
                        ['id_serie','=',$id_serie],
                        ])
                ->get();

            $nroCelos = $celos->count();    
              
            $fechaPrimerCelo = DB::table('sgcelos')
                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                ->where([
                    ['id_finca','=',$id_finca],
                   # ['id_ciclo','=',$id_ciclo],
                    ['id_serie','=',$id_serie],
                    ])
                ->get(); 
        
            if ( $fechaPrimerCelo->count()>0) {

                foreach ($fechaPrimerCelo as $key) {
                    $fPrimerCelo = $key->fecPrimerCelo;
                }

                $fpCelo = $fPrimerCelo;
                # Se calcula con la herramienta carbon la edad
                $year = Carbon::parse($series->fnac)->diffInYears($fpCelo);    
                $dt = $year*12;
                $months = Carbon::parse($series->fnac)->diffInMonths($fpCelo) - $dt;
                $edadpc = $year."-".$months;
                                
            } 
            $fpCelo = ($fechaPrimerCelo->count()>0) ? $fpCelo : null ;
            $edadpc = ($fechaPrimerCelo->count()>0) ? $edadpc : null ;


            $fechaUltimoCelo = DB::table('sgcelos')
                    ->select(DB::raw('MAX(fechr) as fecUltimoCelo'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_ciclo','=',$idCicloPren],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 
            
            # Comprobamos si el ultimo celo existe.
            
            if ( $fechaUltimoCelo->count()>0 ) {
                foreach ($fechaUltimoCelo as $key) {
                    $fuCelo = $key->fecUltimoCelo;
                }
                $fuc = $fuCelo;
            }   

            $fuc = ( $fechaUltimoCelo->count()>0 ) ? $fuc : null ;
            

            $ultimoCelo = DB::table('sgcelos')
                    ->where([
                            ['id_finca', '=',$id_finca],
                           # ['id_ciclo','=',$id_ciclo],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fechr','=',$fuc)
                    ->get(); 

            if ( ($ultimoCelo->count()>0) ) {
                foreach ($ultimoCelo as $key ) {
                    $ientcel = $key->dias; 
                }   
                $ientcelos = $ientcel;
            } 
            $ientcelos = ($ultimoCelo->count()>0) ? $ientcelos : null ;   
            
            $ultServicio = DB::table('sgservs')
                    ->select(DB::raw('MAX(fecha) as fultservicio'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get();

            if ($ultServicio->count()>0) {
                foreach ($ultServicio as $key) {
                    $fultserv = $key->fultservicio;
                }
            } 

            $fultserv = ($ultServicio->count()>0) ? $fultserv : null ;

            # Ubicamosla iserv del ultimo servicio
            $intServicio = DB::table('sgservs')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->whereDate('fecha','=', $fultserv)
                    ->get();        
            
            if ($intServicio->count()>0 ) {
                foreach ($intServicio as $key ) {
                    $intEntreServ = $key->iers; 
                }   
            } 
            
            $intEntreServ = ($intServicio->count()>0 ) ? $intEntreServ : null ;
            

            $fechaUltimoParto = DB::table('sgpartos')
                    ->select(DB::raw('MAX(fecpar) as fultParto'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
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
                            ['id_serie','=',$id_serie],
                            ])
                ->whereDate('fecpar','=',$fultParto)
                ->get();                        
            
            if ($intervaloEntreParto->count()>0) {
                
                foreach ($intervaloEntreParto as $key) {
                    $intentpart = $key->ientpar; 
                }
            
            } 
            $intentpart = ($intervaloEntreParto->count()>0) ? $intentpart : null ;

            if ( ($intentpart>0) and !($fpCelo==null)  ) {
                # si el Intervalo entre parto existe.
                $difdias = Carbon::parse($fpCelo)->diffInDays($fultParto);
                $iparpc = $intentpart - $difdias;
            } 
            $iparpc = (($intentpart>0) and !($fpCelo==null)) ? $iparpc : null ;
        
            #********************************************************#
            # Se actualiza la tabla de Sghprenhez = sghpro, por cada parto que se realiza 
            $sghprodNuevo = new \App\Models\sghprenhez;

                $sghprodNuevo->id_serie     = $id_serie;
                $sghprodNuevo->serie        = $series->serie;
                $sghprodNuevo->tipo         = $tipoAnterior;

                #Condicion de la madres
                $sghprodNuevo->estado       = $condicion->nombre_condicion;
                $sghprodNuevo->raza         = $raza->nombreraza;
                $sghprodNuevo->idraza       = $raza->idraza;
                
                $sghprodNuevo->edad         = $request->edad;
                $sghprodNuevo->nservi       = $series->nservi;
                $sghprodNuevo->tipops       = $tipops;
                $sghprodNuevo->pesps        = $pesops;
                $sghprodNuevo->fecps        = $fechaPrimerServicio;
                $sghprodNuevo->edadps       = $edadPservicio;

                $sghprodNuevo->fecspr       = $fechasPr;
                $sghprodNuevo->codtp        = $toroPajuela;
                $sghprodNuevo->respi        = $resp;
                $sghprodNuevo->torotemp     = $toroTemporada;

                $sghprodNuevo->tipoap       = $series->tipoanterior;
                $sghprodNuevo->fecup        = $fultParto;
                $sghprodNuevo->edadpp       = $edadPp;
                
                $sghprodNuevo->fecpar       = $request->fnacmuerte; //La fecha en que nace la cria

                $sghprodNuevo->obsernm      = $request->observamuerte1;
                $sghprodNuevo->causanm      = $request->causamuerte1;
         
                $sghprodNuevo->marcabec1    = $marca2;
               
                $sghprodNuevo->obsernm1     = $request->observamuerte2;
                $sghprodNuevo->causanm1     = $request->causamuerte2;
                
                $sghprodNuevo->marcabec1    = $marca2;
                
                #Verificamos si viene el padre es pajuela o torotemporada.

                $codpadre = (!$toroPajuela==null) ? $toroPajuela : $toroTemporada ;


                if (($toroPajuela==null) and ($toroTemporada==null)) {
                    $codpadre = null; //Se desconoce el valor del codigo del padre; 
                }

                $sghprodNuevo->codp         = $codpadre;
                $sghprodNuevo->razapadre    = $razapadre;
                $sghprodNuevo->nombrepadre  = $nombrepadre;
                $sghprodNuevo->tipopadre    = $tipopadre;
                $sghprodNuevo->fechanacpadre    = $fechanacpadre;
                
                $sghprodNuevo->espajuela        = $espajuela;

                $sghprodNuevo->fecas        = $fechEstSecado;

                $sghprodNuevo->ncelos       = $nroCelos;
                $sghprodNuevo->fecpc        = $fpCelo;
                $sghprodNuevo->edadpc       = $edadpc;
                $sghprodNuevo->fecuc        = $fuc;

                $sghprodNuevo->ientcel      = $ientcelos;
                $sghprodNuevo->iserv        = $intEntreServ;
                $sghprodNuevo->ientpar      = $intentpart; 

                $sghprodNuevo->iparps       = $iparpc;
                $sghprodNuevo->iparpc       = $iparpc; 

                $sghprodNuevo->id_temp_repr = $tempid; //Se guarda la temporada de reproduccion.
                $sghprodNuevo->nciclo       = $idCicloPren; #$id_ciclo;
                $sghprodNuevo->id_finca     = $id_finca;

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

                $mv1Nuevo->id_serie = $id_serie;
                $mv1Nuevo->codmadre = $request->serie;
                $mv1Nuevo->caso = $casoM;
                $mv1Nuevo->fecha = $request->fnacmuerte;
                $mv1Nuevo->fecs = $fecsistema;
                $mv1Nuevo->id_finca = $id_finca;

            $mv1Nuevo->save();

        
            # Segunda Cria 2 muerta mv1
            # Se actualiza la tabla mv1 manejo de vientre para cría muerta                 
            $mv1Nuevo = new \App\Models\sgmv1;

                $mv1Nuevo->id_serie = $id_serie;
                $mv1Nuevo->codmadre = $request->serie;
                
                $mv1Nuevo->caso = $casoM;
                $mv1Nuevo->fecha = $request->fnacmuerte2;
                $mv1Nuevo->fecs = $fecsistema;

                $mv1Nuevo->id_finca = $id_finca;

            $mv1Nuevo->save();

          
            $datosDeVidaNuevo = new \App\Models\sgdatosvida;
            
            $datosDeVidaNuevo->id_serie     = $id_serie;
            $datosDeVidaNuevo->seriem       = $series->serie;
            $datosDeVidaNuevo->fecha        = $request->fnacmuerte;
            $datosDeVidaNuevo->caso         = $casoM;

            $datosDeVidaNuevo->nservicios   = $series->nservi;
            $datosDeVidaNuevo->pesps        = $pesops;
            $datosDeVidaNuevo->edadps       = $edadPservicio;
            $datosDeVidaNuevo->codp         = $codpadre;
            $datosDeVidaNuevo->edadpp       = $edadPp;

            $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
            
            $datosDeVidaNuevo->diapr        = $retVal;
            $datosDeVidaNuevo->ncelos       = $nroCelos;
            $datosDeVidaNuevo->edadpc       = $edadpc;

            $datosDeVidaNuevo->fecas        = $fechEstSecado  ;

            $datosDeVidaNuevo->ientpar      = $intentpart; 
            $datosDeVidaNuevo->ientcel      = $ientcelos;
            $datosDeVidaNuevo->iserv        = $intEntreServ;
            $datosDeVidaNuevo->iee          = $ieeDifDias; 

            $datosDeVidaNuevo->id_finca = $id_finca;

            $datosDeVidaNuevo->save();
        
            /*
            * Actualizamos nuevamente la tabla Datos de Vida para la cria Muerta
            */
            $datosDeVidaNuevo2 = new \App\Models\sgdatosvida;

            $datosDeVidaNuevo2->id_serie    = $id_serie;
            $datosDeVidaNuevo2->seriem  = $series->serie;
            $datosDeVidaNuevo2->fecha   = $request->fnacmuerte2;
            $datosDeVidaNuevo2->caso    = $casoM;
            $datosDeVidaNuevo2->nservicios  = $series->nservi;
            $datosDeVidaNuevo2->pesps       = $pesops;
            $datosDeVidaNuevo2->edadps      = $edadPservicio;
            $datosDeVidaNuevo2->codp        = $codpadre;
            $datosDeVidaNuevo2->edadpp      = $edadPp;

            $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
            
            $datosDeVidaNuevo2->diapr   = $retVal;
            $datosDeVidaNuevo2->ncelos  = $nroCelos;
            $datosDeVidaNuevo2->edadpc  = $edadpc;

            $datosDeVidaNuevo2->fecas = $fechEstSecado;

            $datosDeVidaNuevo2->ientpar = $intentpart; 
            $datosDeVidaNuevo2->ientcel = $ientcelos;
            $datosDeVidaNuevo2->iserv   = $intEntreServ;
            $datosDeVidaNuevo2->iee     = $ieeDifDias; 

            $datosDeVidaNuevo2->id_finca = $id_finca;

            $datosDeVidaNuevo2->save();
            /*
            * Aqui se debe actualizar la tabla sganims cuando se realiza el parto
            */
            $partoRegistro = DB::table('sganims')
                    ->where('id_finca','=', $id_finca)
                    ->where('id','=',$id_serie)
                    ->update(['nparto'    =>$countparto,
                            'fecup'     =>$fultParto,
                            'tipo'      =>$nuevaTipologiaName,
                            'id_tipologia'  =>$idTipologiaNueva,
                            'tipoanterior'  =>$tipoAnterior,
                            #Actualizamos los parametros tipologicos.
                            'prenada'       =>$prenhada,
                            'parida'        =>$paridaVtr,
                            'tienecria'     =>$tienecria,
                            'criaviva'      =>$criaViva,
                            'ordenho'       =>$ordeNho,
                            'detectacelo'   =>$detectaCelo,
                            'frealpre'      => $tiempoRealPrenez,
                            'updated_at'    =>$timesTamps]);
        }
    
    
        #Actualizamos el lote de la madre por reasigancion

        if ($request->cambiolote == 1) {
            #Buscamos la serie en sganims y hacemos el update  
            $updateLoteSerie = DB::table('sganims')
                ->where([
                        ['id',$id_serie],
                        ['id_finca',$id_finca],
                        ])
                ->update(['nombrelote'=> $request->lotecria1]);
        } elseif ( $request->cambiolote2== 1) {
            #Buscamos la serie en sganims y hacemos el update  
            $updateLoteSerie = DB::table('sganims')
                ->where([
                        ['id',$id_serie],
                        ['id_finca',$id_finca],
                        ])
                ->update(['nombrelote'=> $request->lotecria2]);
        } elseif ($request->cambiolote == 1 or $request->cambiolote2 == 1) {
            #Buscamos la serie en sganims y hacemos el update  
            $updateLoteSerie = DB::table('sganims')
                ->where([
                        ['id',$id_serie],
                        ['id_finca',$id_finca],
                        ])
                ->update(['nombrelote'=> $request->lotecria2]);
        }

        if ($request->asignacionloteprod ==1){

             $loteParametrosProd= DB::table('sglote_prod_parametro')
                ->join('sglotes','sglotes.id_lote','=','sglote_prod_parametro.lote_id')
                ->where([
                        ['finca_id',$id_finca],
                        ])
                ->orderBy('indicador','DESC')    
                ->first();
        
            $loteProdMax = (!is_null($loteParametrosProd)) ? $loteParametrosProd->nombre_lote : null ;
            
            $retValFech = collect([
                $request->fnac,
                $request->fnac2,
                $request->fnacmuerte,
                $request->fnacmuerte2,
            ])->first(function ($valor) {
                return !is_null($valor);
            });

            $updateSerie = DB::table('sganims')
                ->where([
                        ['id_finca',$id_finca],
                        ['id',$id_serie],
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
                    ['id_serie',$id_serie],
                    ['id_finca',$id_finca],
                    ])
            ->get();

        foreach ($prenezFind as $key) {
            $fepre = $key->fepre;        
        }    

    
        $upadatePrenez = DB::table('sgprenhezs')
            ->where([
                    ['id_serie',$id_serie],
                    ['id_finca',$id_finca],
                    ['fepre','=',$fepre]
                    ])
            ->update([  'pre_culminada'  => $culmino,
                        'frealpre'       => $tiempoRealPrenez,
                        'updated_at'     =>$timesTamps 
                     ]);

        $upadatePrenezHist = DB::table('sgprenhez_historicos')
            ->where([
                    ['id_serie',$id_serie],
                    ['id_finca',$id_finca],
                    ])
            ->whereDate('fepre','=',$fepre)
            ->update([
                        'pre_culminada'  => $culmino,
                        'frealpre'       => $tiempoRealPrenez,    
                        'updated_at'     => $timesTamps  
                     ]);    


        #return back()->with('msj', 'Registro agregado satisfactoriamente');
        return redirect()->route('ciclo.detalle',[$id_finca,$id,$id_ciclo])->with('msj', 'Registro agregado satisfactoriamente');

    } /*Fin - Parto*/


    public function eliminar_parto($id_finca, $id, $id_ciclo, $id_serie, $id_parto)
    {

        $finca = \App\Models\sgfinca::findOrFail($id_finca);
        
        $timesTamps = Carbon::now()->toDateTimeString();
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

        $series = \App\Models\sganim::findOrFail($id_serie);

        $partoEliminar = \App\Models\sgparto::findOrFail($id_parto);

        $cicloId = $partoEliminar->id_ciclo;

        $fecha= $partoEliminar->fecpar;

        
        try {

            $eliminarSghprenez = DB::table('sghprenhezs')
                ->where('id_serie', $id_serie)
                ->where('id_finca',$id_finca)
                ->whereDate('fecpar','=', $partoEliminar->fecpar)
                ->delete();

            $eliminarDatosVida = DB::table('sgdatosvidas')
                ->where('id_serie', $id_serie)
                ->whereDate('fecha','=', $partoEliminar->fecpar)
                ->where('id_finca',$id_finca)
                ->delete();    

            $partoEliminar->delete();

            $countparto =  DB::table('sgpartos')
                ->where('fecpar','=',$fecha)
                ->where('id_finca','=', $id_finca)
                ->where('id_ciclo','=', $cicloId)
                ->count(); 

            $nroparto = DB::table('sghistoricotemprepros')
                ->where('fecharegistro','=',$fecha)
                ->where('id_finca','=', $id_finca)
                ->where('id_ciclo','=', $cicloId)
                ->update(['nropart'=>$countparto,
                          'updated_at'=>$timesTamps
                         ]);

            /*
            * Recalcular el numero de parto y actualizar en la tabla sganim
            */
            $ultimafechaparto = DB::table('sgpartos')
                ->select(DB::raw('MAX(fecpar) as ultparto'))
                ->where('serie', '=', $series->serie)
                ->where('id_finca','=',$id_finca)
                ->get();
			/*
			*->| Comprueba el ultimo parto y actualiza el campo Fecha ultimo parto en la tabla sganims.  
			*/	
			foreach ($ultimafechaparto as $key) {
             $ultpar = $key->ultparto;
         }

         $tipoAnterioSerie = $series->tipoanterior;

         $tipologiaAnterior = DB::table('sgtipologias')
             ->where('nombre_tipologia','=',$tipoAnterioSerie)
             ->where('id_especie',$especie_finca)
             ->get();

         foreach ($tipologiaAnterior as $key ) {
           $tipoNombre = $key->nombre_tipologia;
           $idTipo = $key->id_tipologia;
           $prenada = $key->prenada;
           $parida = $key->parida;
           $tienecria = $key->tienecria;
           $criaviva = $key->criaviva;
           $ordenho = $key->ordenho;
           $detectacelo = $key->detectacelo; 
        } 

        #Como se elimina el parto, Se debe eliminar de la tabla sganim la cría registrada    
        #Aqui se contempla la eliminación por fecha de parto = fecha de nacimiento
        $eliminarSerieHijo = DB::table('sganims')
               ->where('id_finca','=',$id_finca)
               ->whereDate('fnac','=',$fecha)
               ->where('codmadre','=', $series->serie)
               ->delete();         	

        $ultimoparto = DB::table('sganims')
               ->where('id','=',$id_serie)
               ->where('id_finca','=', $id_finca)
               ->update(['fecup'=>$ultpar,
                        #Actualizamos la tipologia
                       'tipo'=>$tipoNombre,
                       'id_tipologia'=>$idTipo,
                        #Actualizamos los parametros tipologicos
                       'prenada'=>$prenada,
                       'parida'=>$parida,
                       'tienecria'=>$tienecria,
                       'criaviva'=>$criaviva, 
                       'ordenho'=>$ordenho,
                       'detectacelo'=>$detectacelo,
                       'updated_at' =>$timesTamps ]);	

     
        
        # Buscamos en el historial la ultima preñez
        $ultimaprenezRegistrada = DB::table('sgprenhezs')
            ->select(DB::raw('MAX(fepre) as fepre'))
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie',$id_serie], 
                    ])
            ->get();
        
        #Obtenemos el valor de la fecha ultima preñez    
        foreach($ultimaprenezRegistrada as $item){
            $fechaPrenez = $item->fepre;
        }
        
        # Luego Actualizamos
        # Null utilizamos el valor ya que por defecto equivale activo
        $status_update = DB::table('sgprenhezs')
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie',$id_serie], 
                    ])
            ->whereDate('fepre',$fechaPrenez)    
            ->update(['pre_culminada'=>null,
                      'updated_at'  =>$timesTamps  
                     ]);
        $status_updateHis = DB::table('sgprenhez_historicos')
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie',$id_serie], 
                    ])
            ->whereDate('fepre',$fechaPrenez)    
            ->update(['pre_culminada'=>null,
                      'updated_at'  =>$timesTamps  
                     ]);    
        
       return back()->with('mensaje', 'ok');     

       }catch (\Illuminate\Database\QueryException $e){
        return back()->with('mensaje', 'error');
        }
    }

    /*
    *--> Controladores de Parto
    */
    public function aborto(Request $request, $id_finca, $id, $id_ciclo, $id_serie)
    {

        //Se busca la finca por su id - Segun modelo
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

        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        $usuario = \App\Models\User::all();

        $tipomonta = \App\Models\sgtipomonta::get();

        $series = \App\Models\sganim::findOrFail($id_serie);

        $condicorpo = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

        $condiCorpoCria = \App\Models\sgcondicioncorporal::all();

        $loteEstrategico = \App\Models\sglote::where('id_finca', '=', $id_finca)
            ->where('tipo', '=', "Estrategico")->get();

        $metodo = DB::table('sgtipomontas')
            ->where('id','=',$ciclo->id_tipomonta)
            ->get();

        foreach ($metodo as $key) {
            $idtipomonta    = $key->id;
            $nombre_monta   = $key->nombre; 
        }   
    
        #Hardcode
        $tipo_monta = strrchr($nombre_monta, "Inseminación Artificial / Monta Controlada");

        # Vemos el tipo de metodo y lo validamos con el metedo strrchr que busca coincidencia en una cadena. 
        if ($nombre_monta <> $tipo_monta ) {
        
            # Aqui vamos a buscar toros incuidos

            #1.1.- Con los ciclos obtenemos los id_lotemonta que sean distinto al lote donde se está incluyendo el  animal
        
            $loteMonta = DB::table('sglotemontas')
                ->where([
                        ['id_ciclo',$id_ciclo],
                        ])
                ->pluck('id_lotemonta');
        
            $toroEnMonta = DB::table('sgmontas')
                ->select('sgmontas.id_serie', 'sgmontas.serie', 'sgmontas.idtipoentrante', 'sgmontas.id_lotemonta','sgtipologias.sexo')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sgmontas.idtipoentrante')
                ->whereIn('sgmontas.id_lotemonta', $loteMonta)
                ->where([
                        ['sgtipologias.sexo',1], #Obtendriamos >0 si existen toros en el lote sino vacío  
                        ])
                ->get();

            if (!($toroEnMonta->count()>0)) {

                return back()->with('sintoro','sintoro'); 
            }                    
        }

    	//*************************************************
		//Se calcula con la herramienta carbon la edad
        $year = Carbon::parse($series->fnac)->diffInYears(Carbon::now());
		        //Se multiplica los años obtendios por 12 para saber los meses de la cantidad de años.
        $dt = $year*12;
		        //se restan los meses para obtener los meses transcurridos. 
        $months = Carbon::parse($series->fnac)->diffInMonths(Carbon::now()) - $dt;
		        // se pasa a la variable edad, para guardar junto a la información que proviene del form.
        $edad = $year."-".$months;
		    //*************************************************

        $causamuerte = \App\Models\sgcausamuerte::all(); 

        $raza = \App\Models\sgraza::findOrFail($series->idraza);

        $razacria = \App\Models\sgraza::all(); 

        $celos = \App\Models\sgcelo::where('id_serie','=',$id_serie)
        ->where('id_ciclo','=',$id_ciclo)
        ->where('id_finca','=',$id_finca)
        ->paginate(5);

        $parto = \App\Models\sgparto::where('id_serie','=',$id_serie)
        ->where('id_ciclo','=',$id_ciclo)
        ->where('id_finca','=',$id_finca)->paginate(7);

        $aborto = \App\Models\sgabor::where('id_serie','=',$id_serie)
        ->where('id_ciclo','=',$id_ciclo)
        ->where('id_finca','=',$id_finca)->paginate(7);	

        $causa = \App\Models\sgcausamuerte::all();	
            /*
            * Aquí se obtiene los datos de la última preñez.
            */	
            $ultimaprenez = DB::table('sgprenhezs')  
            ->select(DB::raw('MAX(fepre) as ultprenez'))
            ->where('serie', '=', $series->serie)
            ->where('id_finca','=',$id_finca)
            ->get();

            foreach ($ultimaprenez as $t ) {
             $ultpre = $t->ultprenez;
            }

			/*
            *-> Se crea un identificador para saber si la serie se le ha practicado
            * un servicio en menos de 90 días.
            */	
            $servicioReciente = DB::table('sgservs')  
            ->select(DB::raw('MAX(fecha) as ultservicio'))
            ->where('serie', '=', $series->serie)
            ->where('id_finca','=',$id_finca)
            ->get();

            foreach ($servicioReciente as $key) {
             $ultservicio = $key->ultservicio;
         }		


			/*
			* Se calcula el tiempo del ciclo de monta $tm = Tiempo de monta
			*/	
            $tm = Carbon::parse($ciclo->fechainicialciclo)->diffInDays($ciclo->fechafinalciclo);
            /*
            * Con el Valor de la feha del ultimo servicio se calcula la diferencia en días 
            * con Carbon y ver si está dentro del tipo del ciclo monta 
            */
            $diasServicio = Carbon::parse($ultservicio)->diffInDays(Carbon::now());

            if (!($ultservicio==null) and $diasServicio<$tm) {
             $servicioActivo = 1;
         } else {
             $servicioActivo = 0;
         }
            /*
            * Con esto obtenermos el parametro tiempo de gestacion
            */
            $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $finca->id_finca)->get();
            
            foreach ($pR as $key) {
            	//$tgesta = Tiempo de Gestación (días)
            	$tgesta = $key->tiempogestacion; 
            }

            /*
            * Aquí obtenemos el parametro tiempo de secado.
            */
            $pP = \App\Models\sgparametros_reproduccion_leche::where('id_finca', '=', $finca->id_finca)->get();
            
            foreach ($pP as $key) {
            	//$tgesta = Tiempo de Gestación (días)
            	$tsecado = $key->diassecado; 
            }	

            $trimestreG = DB::table('sgtrimestregestacions')
                ->where([
                        ['especie_id',$especie_finca],
                        ])
                ->get();    

            /*
            * Se calcula el tiempo de preñez, ya que existe, es decir, verificar que la preñez no sea  antigua para que se registre una preñez nueva
            */
            $tp = Carbon::parse($ultpre)->diffInDays(Carbon::now());  
            
            $tp=205;
			/*
			*Aquí se comprueba que exista un registro de preñez para poder
			*registrar parto.	
			*/
			if (empty($ultpre) or ($ultpre==null)) {
				
				return back()->with('info', 'ok');
				
			} else {
				
				if ($tp>$tgesta) {
					return back()->with('info', 'oka');
				} else {
					if ($tp<$tgesta) {
    					//return back()->with('info', 'int');
                         $prenhez = \App\Models\sgprenhez::where('fepre','=',$ultpre)
                         ->where('serie', '=', $series->serie)
                         ->where('id_finca','=',$id_finca)
                         ->get();

                        foreach ($prenhez as $key) {
                           $ieep = $key->intestpar;
                           $ida = $key->intdiaabi;
                           $festipre = $key->fepre;
                           $faprosecado = $key->fecas; 
                           $faproparto = $key->fecap;
                          # $diasprenez = $key->dias_prenez;
                          # $mesesprenez = $key->mesespre;
                        }
                   }
                }
            
       }
        $mesesprenez = Carbon::now()->diffInMonths($ultpre);
        $diasprenez  = Carbon::now()->diffInDays($ultpre);
     
        $fechaHoy = Carbon::now()->format('Y-m-d');
        return view('reproduccion.formulario_aborto', get_defined_vars());
    }

    public function crear_aborto(Request $request, $id_finca, $id, $id_ciclo, $id_serie)
    {
        $timesTamps = Carbon::now()->toDateTimeString();
        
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
                    ['sganims.id',$id_serie],
                    ])
            ->get(); 

        $fechaUltimoIee = $ieeCalculo->max('fepre','fecpar','fecregistro','fecr','fecha', 'fechr');

        $ieeDifDias = Carbon::parse($fechaUltimoIee)->diffInDays($request->freg);

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        $tipomonta = \App\Models\sgtipomonta::findOrFail($ciclo->id_tipomonta);

        $series = \App\Models\sganim::findOrFail($id_serie);

        $condicion = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

        $raza = \App\Models\sgraza::findOrFail($series->idraza);

        $estemporada = 1; 

        # Validamos los campos que utilizaremos
        $request->validate([
            'freg'      => ['required',],
            'tgv'     => ['required',],
            'causa'     => ['required',],
        ]);

        if (!($request->mesesprenez==null)) {
        		$diap = $request->mesesprenez*30;//Es para llevar los meses a días. 
        	} else {
        		$diap = $request->diaprenez;
        }


        # Obtenemos el valor de los trimestres
        # Buscaos los valores de los trimestres segun la especie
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
        
        # and ($diap<=$t3)
        if( ($diap>$t2) ){
            $trimestre = $t3_name;
        }


        # Obtenemos la fecha ultima preñez
        $fechaUltimaPrenez = DB::table('sgprenhezs')  
            ->select(DB::raw('MAX(fepre) as ultprenez'))
            ->where([
                    ['serie', '=', $series->serie],
                    ['id_finca','=',$id_finca],
                    ])
            ->get();
         
        # Si hay fecha obtenemos la informacion de la misma.
        if($fechaUltimaPrenez->count()>0){

            foreach ($fechaUltimaPrenez as $key) {
                $fechaultprenez = $key->ultprenez;
                
            }

            $ultPrenez = DB::table('sgprenhezs')
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie', '=', $series->id],
                    ])
            ->whereDate('fepre',$fechaultprenez)
            ->get();

            foreach ($ultPrenez as $item) {
                $tempid     = $item->tempid;
                $ciclo_id    = $item->id_ciclo;
            }
        # Sino fecha de ultima prenez queda en nulo igual que el tempid    
        }else{
            $ultprenez = null;
            $tempid    = null;
            $ciclo_id  = null;
        }

        

    	/*
    	* -> Guardamos en la tabla de Abortos los registros del form. 
    	*/	 
    	$caso = "ABORTO"; //hardcod

    	$abortoNuevo = new \App\Models\sgabor;

             $abortoNuevo->id_serie     = $id_serie;
             $abortoNuevo->serie        = $request->serie;
             $abortoNuevo->fecr         = $request->freg;
             $abortoNuevo->diap         = $diap;
             $abortoNuevo->causa        = $request->causa;
             $abortoNuevo->obser        = $request->observacion;
             $abortoNuevo->trimestre    = $trimestre;
             $abortoNuevo->tgv          = $request->tgv;
             $abortoNuevo->id_ciclo     = $ciclo_id;
             $abortoNuevo->id_finca     = $id_finca;
             $abortoNuevo->estemporada  = $estemporada;
             $abortoNuevo->tempid       = $tempid;

             try{
                $abortoNuevo-> save();
                #Se Cambian los parametros tipologicos para cambio e tipologia
                $pario = 1;  
                    $tienecria = 1; // Equivale a No Culminó su tiempo de Gestación
                    $criaviva = 0; 
                    $prenez = 0;    
                }catch (\Illuminate\Database\QueryException $e){
                #Se devuelven los cambios en caso de haber un error.
                    $pario = 1;  
                    $tienecria = 0;
                    $criaviva = 1; 
                    $prenez = 1;
                    return back()->with('mensaje', 'error');
                }   
    	        /*
    	        * Se cuentan la cantidad de prenez que se registran a la fecha por la fecha de registro.
    	        */
    	        $countaborto =  DB::table('sgabors')
                     ->where([
                                ['fecr','=',$request->freg],
                                ['id_finca','=', $id_finca],
                                ['id_ciclo','=', $id_ciclo],
                             ])
                     ->count(); 

                $nroaborto = DB::table('sghistoricotemprepros')
                     ->where([
                             ['fecharegistro','=',$request->freg],
                             ['id_finca','=', $id_finca],
                             ['id_ciclo','=', $id_ciclo],   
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
                    $peso       = $key->peso;
                    $destetado  = $key->destetado;
                    $sexo       = $key->sexo;
                    $nro_monta  = $key->nro_monta;
                    $prenada    = $key->prenada;
                    $parida     = $key->parida;
                    $tienecria  = $key->tienecria;
                    $criaviva   = $key->criaviva;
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

                # Actualizamos si se efectua el parto.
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
                        $prenada    = $key->prenada;
                        $tcria      = $key->tienecria;
                        $criav      = $key->criaviva;
                        $ordenho        = $key->ordenho;
                        $detectacelo    = $key->detectacelo;
                    }   

                    $idTipologiaNueva   = $idtipo;
                    $nuevaTipologiaName = $tipologiaName;
                    $prenhada   = $prenada;
                    $tienecria  = $tcria;
                    $criaViva   = $criav;
                    $ordeNho    = $ordenho;
                    $detectaCelo        = $detectacelo;
                
                # Buscamos la fecha del perimer servicio
                          
                $servicio = DB::table('sgservs')
                    ->select(DB::raw('MIN(fecha) as fpserv'))
                    ->where([
                            ['id_serie','=',$id_serie],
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
                            ['id_serie','=',$id_serie],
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
                            ['id_serie','=',$id_serie],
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
                            ['id_serie','=',$id_serie],
                            ['fecser','=',$fechasPr],
                            ])                    
                    ->get();  
                # Si existe la preñez, ubicamos el valor de Toropaj, Nomi, ToroTemp.    
                if ($prenezHistorico->count()>0) {
                    foreach ($prenezHistorico as $key) {
                        $toropaj = $key->toropaj;
                        $nomi = $key->nomi;
                        $torotemp = $key->torotemp; 
                    }
                } else {
                    $toropaj = null;
                    $nomi = null;
                    $torotemp = null;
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
                    #Como la pajuela existe entonces marcamos a verdadero que se trata de una pajuela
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
                    #Si no existe la pajuela, sus valores pasan a null.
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
                    #Si no existe el Toro, entonces se asume que fue una monta natural  
                    $razapadre = null;
                    $tipopadre = null;
                    $fechanacpadre = null;
                    $nombrepadre = null;
                    $toro =  null; 
                    #Se pasa a falso ya que fue por Monta natural
                    $espajuela = 0;         
                }
                #Actualizamos las variables si proviene de Pajuela o Toro.
                $fechasPr = $fechasPr; 
                $codtpajuela = $toropaj;
                $nomi = $nomi;
                $torotemporada = $torotemp;

                $razapadre = $razapadre;
                $tipopadre = $tipopadre;
                $fechanacpadre = $fechanacpadre;
                $nombrepadre = $nombrepadre;
                /*
                * Ubicamos el primer servicio
                */
                $primerServicio = DB::table('sgservs')
                    ->select(DB::raw('MIN(fecha) as fpservicio'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get();
                /*
                * Comprueba que el Primer servicio exista para darnos la edad sino pasa a null.
                */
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
                            ['id_serie','=',$id_serie],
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
                            ['id_serie','=',$id_serie],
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
                            ['id_serie','=',$id_serie],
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
                            ['id_ciclo','=',$id_ciclo],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get();

                $nroCelos = $celos->count();    
                
                # Ubicamos fecha del primer celo y la edad que se tenia en el primer celo
                
                $fechaPrimerCelo = DB::table('sgcelos')
                    ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_ciclo','=',$id_ciclo],
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 
                //if ( ($fechaPrimerCelo==null) or empty($fechaPrimerCelo) ) {
                if ( $fechaPrimerCelo->count()>0) {

                    foreach ($fechaPrimerCelo as $key) {
                        $fPrimerCelo = $key->fecPrimerCelo;
                    }

                    $fpCelo = $fPrimerCelo;

                    //*************************************************
                        //Se calcula con la herramienta carbon la edad
                    $year = Carbon::parse($series->fnac)->diffInYears($fpCelo);
                        //Se multiplica los años obtendios por 12 para saber los meses de la cantidad de años.
                    $dt = $year*12;
                        //se restan los meses para obtener los meses transcurridos. 
                    $months = Carbon::parse($series->fnac)->diffInMonths($fpCelo) - $dt;
                        // se pasa a la variable edad, para guardar junto a la información que proviene del form.
                    $edadpc = $year."-".$months;
                    //*************************************************                     
                } else {
                    $fpCelo = null; 
                    $edadpc = null; // no exsite;
                }

                $fechaUltimoCelo = DB::table('sgcelos')
                    ->select(DB::raw('MAX(fechr) as fecUltimoCelo'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_ciclo','=',$id_ciclo],
                            ['id_serie','=',$id_serie],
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
                /*
                * Con ultimo celo buscamos el ultimo Intervalo de Celo registrado.
                */
                $ultimoCelo = DB::table('sgcelos')
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_ciclo','=',$id_ciclo],
                            ['id_serie','=',$id_serie],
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
                            ['id_serie','=',$id_serie],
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
                            ['id_serie','=',$id_serie],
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
                            ['id_serie','=',$id_serie],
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

          
               
                # Fecha del ultimo parto
                
                $fechaUltimoParto = DB::table('sgpartos')
                    ->select(DB::raw('MAX(fecpar) as fultParto'))
                    ->where([
                            ['id_finca', '=',$id_finca],
                            ['id_serie','=',$id_serie],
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
                            ['id_serie','=',$id_serie],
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

                $sghprodNuevo->id_serie = $id_serie;
                $sghprodNuevo->serie = $series->serie;
                $sghprodNuevo->tipo = $tipoAnterior;

                #Condicion de la madres
                $sghprodNuevo->estado = $condicion->nombre_condicion;
                $sghprodNuevo->raza = $raza->nombreraza;
                $sghprodNuevo->idraza = $raza->idraza;
                
                $sghprodNuevo->edad = $request->edad;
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

                $sghprodNuevo->fecabo = $request->freg; //La fecha en que nace la cria
                $sghprodNuevo->causab = $request->causa;
                $sghprodNuevo->aobsab = $request->observacion;
                
                $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;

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

                $sghprodNuevo->codp = $codpadre;
                $sghprodNuevo->razapadre = $razapadre;
                $sghprodNuevo->nombrepadre = $nombrepadre;
                $sghprodNuevo->tipopadre = $tipopadre;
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

                $mv1Nuevo->id_serie = $id_serie;
                $mv1Nuevo->codmadre = $request->serie;
                $mv1Nuevo->caso = $caso;
                $mv1Nuevo->fecha = $request->freg;
                $mv1Nuevo->fecs = $fecsistema;
                $mv1Nuevo->id_finca = $id_finca;

                $mv1Nuevo->save();

                /*
                * Aqui Actualizamos la tabla datos de Vida
                */
                $datosDeVidaNuevo = new \App\Models\sgdatosvida;
                
                $datosDeVidaNuevo->id_serie = $id_serie;
                $datosDeVidaNuevo->seriem = $series->serie;
                $datosDeVidaNuevo->fecha = $request->freg;
                $datosDeVidaNuevo->caso = $caso;

                $datosDeVidaNuevo->nservicios = $series->nservi;
                $datosDeVidaNuevo->pesps = $pesops;
                $datosDeVidaNuevo->edadps = $edadPservicio;
                $datosDeVidaNuevo->codp = $codpadre;
                $datosDeVidaNuevo->edadpp = $edadPp;

                $datosDeVidaNuevo->diapr = $retVal;
                $datosDeVidaNuevo->ncelos = $nroCelos;
                $datosDeVidaNuevo->edadpc = $edadpc;

                $datosDeVidaNuevo->fecas = $fechaAproxSecado;

                $datosDeVidaNuevo->ientpar = $intentpart; 
                $datosDeVidaNuevo->ientcel = $ientcelos;
                $datosDeVidaNuevo->iserv = $intEntreServ;
                $datosDeVidaNuevo->iee = $ieeDifDias; # Mejorar

                $datosDeVidaNuevo->id_finca = $id_finca;

                $datosDeVidaNuevo->save();
                
                # Se actualiza a 0 = False, es decir no culmino su preñez.
                $updateUltPrenez = DB::table('sgprenhezs')
                    ->where([
                            ['id_finca',$id_finca],
                            ['id_serie',$id_serie],
                            ['fepre','=',$ultprenez],
                            ])
                    ->update([
                                'pre_culminada' =>0,
                                'fechculm'      =>$request->freg,
                                'razon'         =>'AB' # HARDCORD AB = Clasifica la no culminacion por aborto
                             ]); 

                $updateprenezHist = DB::table('sgprenhez_historicos')
                    ->where([
                            ['id_serie',$id_serie],
                            ['id_finca',$id_finca],
                            ['fepre','=',$ultprenez],
                            ])
                    ->update([
                              'pre_culminada' => 0, # No culminó la preñez
                              'fechculm'      => $request->freg, 
                              'razon'         =>'AB' # HARDCORD AB = Clasifica la no culminacion por aborto 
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
                    ->where('id','=',$id_serie)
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

                #return back()->with('msj', 'Registro agregado satisfactoriamente'); 
                return redirect()->route('ciclo.detalle',[$id_finca,$id,$id_ciclo])->with('msj', 'Registro agregado satisfactoriamente');      

    } // /.fin de Aborto

	public function eliminar_aborto($id_finca, $id, $id_ciclo, $id_serie, $id_aborto)
    {
        $timesTamps = Carbon::now()->toDateTimeString();
        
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
        
        $series = \App\Models\sganim::findOrFail($id_serie);

        $abortoEliminar = \App\Models\sgabor::findOrFail($id_aborto);

        $fecha = $abortoEliminar->fecr; 

       try {

            $abortoEliminar->delete();

           	/*
	        * Se cuentan la cantidad de prenez que se registran a la fecha por la fecha de registro.
	        */
             $countaborto =  DB::table('sgabors')
                 ->where([
                         ['fecr','=',$fecha],
                         ['id_finca','=', $id_finca],
                         ['id_ciclo','=', $id_ciclo],
                         ])
                 ->count(); 

             $nroaborto = DB::table('sghistoricotemprepros')
                 ->where([
                          ['fecharegistro','=',$fecha],
                          ['id_finca','=', $id_finca],
                          ['id_ciclo','=', $id_ciclo],  
                         ])
                 ->update(['nroabort'   =>$countaborto,    
                            'updated_at'=>$timesTamps
                          ]); 
            
            # Recalcular el numero de aborto y actualizar en la tabla sganim
            
            $ultimaFechaAborto = DB::table('sgabors')
                ->select(DB::raw('MAX(fecr) as ultaborto'))
                ->where([
                        ['serie', '=', $series->serie],
                        ['id_finca','=',$id_finca],
                        ])
                ->get();
			
			#->| Comprueba el ultimo aborto actualiza el campo Fecha ultimo aborto en la tabla sganims.  
				
			foreach ($ultimaFechaAborto as $key) {
                $ultabor = $key->ultaborto;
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

            # Se actualiza a null = Activo, es decir la preñez vuelve a estar activa.
            $updateUltPrenez = DB::table('sgprenhezs')
                ->where([
                        ['id_finca',$id_finca],
                        ['id_serie',$id_serie],
                        ['fepre','=',$ultprenez],
                        ])
                ->update([
                            'pre_culminada'=>null,
                            'razon'        =>null # HARDCORD AB = Clasifica la no culminacion por aborto
                        ]);

            # Se actualiza a null = Activo, es decir la preñez vuelve a estar activa.
            $updateUltPrenez = DB::table('sgprenhez_historicos')
                ->where([
                        ['id_finca',$id_finca],
                        ['id_serie',$id_serie],
                        ['fepre','=',$ultprenez],
                        ])
                ->update([
                            'pre_culminada'=>null,
                            'razon'        =>null # HARDCORD AB = Clasifica la no culminacion por aborto
                        ]);             


             /*
            *->| Aqui se debe ubicar la tipologia anterior y actualizar tanto el id como
            * el campo tipo
            */
            $tipoAnterioSerie = $series->tipoanterior;

            $tipologiaAnterior = DB::table('sgtipologias')
                ->where([
                        ['nombre_tipologia','=',$tipoAnterioSerie],
                        ['id_especie',$especie_finca],
                        ])
                ->get();

            foreach ($tipologiaAnterior as $key ) {
               $tipoNombre  = $key->nombre_tipologia;
               $idTipo      = $key->id_tipologia;
               $prenada     = $key->prenada;
               $parida          = $key->parida;
               $tienecria       = $key->tienecria;
               $criaviva    = $key->criaviva;
               $ordenho     = $key->ordenho;
               $detectacelo = $key->detectacelo; 
           }       

           $ultimoaborto = DB::table('sganims')
               ->where([
                       ['id','=',$id_serie],
                       ['id_finca','=', $id_finca],
                       ])
               ->update(['fecua'         =>$ultabor,
                         'nabortoreport' =>$countaborto,
                        
                        #Actualizamos la tipologia
                        'tipo'          =>$tipoNombre,
                        'id_tipologia'  =>$idTipo,
                        #Actualizamos los parametros tipologicos
                        'prenada'   =>$prenada,
                        'parida'    =>$parida,
                        'tienecria' =>$tienecria,
                        'criaviva'  =>$criaviva, 
                        'ordenho'   =>$ordenho,
                        'detectacelo'   =>$detectacelo,
                        'updated_at'    =>$timesTamps
                    ]);	

           return back()->with('mensaje', 'ok');     

       }catch (\Illuminate\Database\QueryException $e){
        return back()->with('mensaje', 'error');
        }

    }

    public function eliminar_seriemonta($id_finca, $id, $id_ciclo, $id_serie)
    {
    $timesTamps = Carbon::now()->toDateTimeString();
    $series = \App\Models\sganim::findOrFail($id_serie);

	/*
    * Uicamos la serie en la tabla monta segun el ciclo para 
    * Eliminar su registro.
    */	

    $loteMonta = DB::table('sglotemontas')
        ->where('id_ciclo','=',$id_ciclo)
        ->get();
    # Se guardan los o el id en un array, para mejor fucionaiento        
    foreach ($loteMonta as $key ) {

        $id_lotemonta [] = $key->id_lotemonta;
    }

    $monta = DB::table('sgmontas')
        ->where('id_serie','=',$id_serie)
        ->whereIn('id_lotemonta', $id_lotemonta)
        ->get();

    foreach ($monta as $key) {
           $idmonta = $key->id; 
    }

    $montaEliminar = \App\Models\sgmonta::findOrFail($idmonta);

        try {
            
            $montaEliminar->delete();      
    	    #Aqui le resta una unidad al numero de Monta.
            $nroMonta = $series->nro_monta - 1; 

            $retiroSerie = DB::table('sganims')
                 ->where([
                         ['serie','=',$series->serie],
                         ['id_finca','=', $id_finca],  
                         ])
                 ->update(['ltemp'          =>null,
                           'monta_activa'   =>0,
                           'nro_monta'      =>$nroMonta,
                           'updated_at'     =>$timesTamps
                            ]);	

             return back()->with('mensaje', 'ok');        

            }catch (\Illuminate\Database\QueryException $e){
                
                return back()->with('mensaje', 'error');
    }

    }
    /*
    *--> Controladores de Parto no Culminado
    */
    public function partonc(Request $request, $id_finca, $id, $id_ciclo, $id_serie)
    {

            //Se busca la finca por su id - Segun modelo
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

        $temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        $usuario = \App\Models\User::all();

        $tipomonta = \App\Models\sgtipomonta::get();

        $series = \App\Models\sganim::findOrFail($id_serie);

        $condicorpo = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

        $condiCorpoCria = \App\Models\sgcondicioncorporal::all();

        $loteEstrategico = \App\Models\sglote::where('id_finca', '=', $id_finca)
            ->where('tipo', '=', "Estrategico")->get();

            
        //Se calcula con la herramienta carbon la edad
        $year = Carbon::parse($series->fnac)->diffInYears(Carbon::now());
        //Se multiplica los años obtendios por 12 para saber los meses de la cantidad de años.
        $dt = $year*12;
        //se restan los meses para obtener los meses transcurridos. 
        $months = Carbon::parse($series->fnac)->diffInMonths(Carbon::now()) - $dt;
        //se pasa a la variable edad, para guardar junto a la información que proviene del form.
        $edad = $year."-".$months;
    

        $causamuerte = \App\Models\sgcausamuerte::all(); 

        $raza = \App\Models\sgraza::findOrFail($series->idraza);

        $razacria = \App\Models\sgraza::all(); 

        $celos = \App\Models\sgcelo::where('id_serie','=',$id_serie)
            ->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)
            ->paginate(5);

        $parto = \App\Models\sgparto::where('id_serie','=',$id_serie)
            ->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)->paginate(7);

        $partonc = \App\Models\sgpartosnc::where('id_serie','=',$id_serie)
            ->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)->paginate(7); 

        $causa = \App\Models\sgcausamuerte::all();  
        /*
        * Aquí se obtiene los datos de la última preñez.
        */  
        $ultimaprenez = DB::table('sgprenhezs')  
            ->select(DB::raw('MAX(fepre) as ultprenez'))
            ->where('serie', '=', $series->serie)
            ->where('id_finca','=',$id_finca)
            ->get();
            
            foreach ($ultimaprenez as $t ) {
                $ultpre = $t->ultprenez;
            }
            /*
            *-> Se crea un identificador para saber si la serie se le ha practicado
            * un servicio en menos de 90 días.
            */  
        $servicioReciente = DB::table('sgservs')  
            ->select(DB::raw('MAX(fecha) as ultservicio'))
            ->where('serie', '=', $series->serie)
            ->where('id_finca','=',$id_finca)
            ->get();

            foreach ($servicioReciente as $key) {
                $ultservicio = $key->ultservicio;
            }       
            
            /*
            * Se calcula el tiempo del ciclo de monta $tm = Tiempo de monta
            */  
        $tm = Carbon::parse($ciclo->fechainicialciclo)->diffInDays($ciclo->fechafinalciclo);
            /*
            * Con el Valor de la feha del ultimo servicio se calcula la diferencia en días 
            * con Carbon y ver si está dentro del tipo del ciclo monta 
            */
        $diasServicio = Carbon::parse($ultservicio)->diffInDays(Carbon::now());

            if (!($ultservicio==null) and $diasServicio<$tm) {
                $servicioActivo = 1;
            } else {
                $servicioActivo = 0;
            }
            /*
            * Con esto obtenermos el parametro tiempo de gestacion
            */
        $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $finca->id_finca)->get();
            
            foreach ($pR as $key) {
                //$tgesta = Tiempo de Gestación (días)
                $tgesta = $key->tiempogestacion; 
            }

            /*
            * Aquí obtenemos el parametro tiempo de secado.
            */
            $pP = \App\Models\sgparametros_reproduccion_leche::where('id_finca', '=', $finca->id_finca)->get();
            
            foreach ($pP as $key) {
                //$tgesta = Tiempo de Gestación (días)
                $tsecado = $key->diassecado; 
            }   

            /*
            * Se calcula el tiempo de preñez, ya que existe, es decir, verificar que la preñez no sea  antigua para que se registre una preñez nueva
            */
            $tp = Carbon::parse($ultpre)->diffInDays(Carbon::now());  
            /*
            *Aquí se comprueba que exista un registro de preñez para poder
            *registrar parto.   
            */
            if (empty($ultpre) or ($ultpre==null)) {

                return back()->with('info', 'ok');
                
            } else {

                if ($tp>$tgesta) {
                    return back()->with('info', 'oka');
                } else {
                    if ($tp<$tgesta) {
                    //return back()->with('info', 'int');
                        $prenhez = \App\Models\sgprenhez::where('fregp','=',$ultpre)
                        ->where('serie', '=', $series->serie)
                        ->where('id_finca','=',$id_finca)
                        ->get();
                        
                        foreach ($prenhez as $key) {
                            $ieep = $key->intestpar;
                            $ida = $key->intdiaabi;
                            $festipre = $key->fepre;
                            $faprosecado = $key->fecas; 
                            $faproparto = $key->fecap;
                            $diasprenez = $key->dias_prenez;
                            $mesesprenez = $key->mesespre;
                        }
                        $fechaHoy = Carbon::now()->format('Y-m-d');
                        return view('reproduccion.formulario_partonc', get_defined_vars());
                    }
                }
            }

        }

    public function crear_partonc(Request $request, $id_finca, $id, $id_ciclo, $id_serie)
    {
        $timesTamps = Carbon::now()->toDateTimeString();
        //return $request; 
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


        $ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        $tipomonta = \App\Models\sgtipomonta::findOrFail($ciclo->id_tipomonta);

        $series = \App\Models\sganim::findOrFail($id_serie);

        $condicion = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

        $raza = \App\Models\sgraza::findOrFail($series->idraza);

            # Validamos los campos que utilizaremos

        $request->validate([
            'freg'=> [
                'required',
             // 'unique:sgtempreprods,nombre,NULL,NULL,id_finca,'. $id_finca,
            ],
            'causa'=> [
                'required',
            ],
            'observacion'=> [
                'required',
            ],
        ]);
        

        if (!($request->mesesprenez==null)) {
            $diap = $request->mesesprenez/30;//Es para llevar los meses a días. 
        } else {
            $diap = $request->diaprenez;
        }
        

        # Obtenemos la ultima preñez
        $ultimaprenez = DB::table('sgprenhezs')  
            ->select(DB::raw('MAX(fepre) as ultprenez'))
            ->where([
                    ['serie', '=', $series->serie],
                    ['id_finca','=',$id_finca],
                    ])
            ->get();
        
            
        # Si hay fecha obtenemos la informacion de la misma.
        if($ultimaprenez->count()>0){

            foreach ($ultimaprenez as $key) {
                $fechaultprenez = $key->ultprenez;
                
            }

            $ultPrenez = DB::table('sgprenhezs')
            ->where([
                    ['id_finca',$id_finca],
                    ['id_serie', '=', $series->id],
                    ])
            ->whereDate('fepre',$fechaultprenez)
            ->get();

            foreach ($ultPrenez as $item) {
                $tempid     = $item->tempid;
                $ciclo_id    = $item->id_ciclo;
            }
        # Sino fecha de ultima prenez queda en nulo igual que el tempid    
        }else{
            $ultprenez = null;
            $tempid    = null;
            $ciclo_id  = null;
        }

        $estemporada = 1; 
        
        # -> Guardamos en la tabla de Abortos los registros del form. 
            
        $caso = "PART NC"; //hardcod

        $partoncNuevo = new \App\Models\sgpartosnc;

        $partoncNuevo->id_serie = $id_serie;
        $partoncNuevo->serie = $request->serie;
        $partoncNuevo->fecregistro = $request->freg;
        $partoncNuevo->diaprenez = $diap;
        $partoncNuevo->trimestre = $request->trimestre;
        $partoncNuevo->causa = $request->causa;
        $partoncNuevo->obser = $request->observacion;

        $partoncNuevo->id_ciclo = $ciclo_id;
        $partoncNuevo->id_finca = $id_finca;
        $partoncNuevo->estemporada  = $estemporada;
        $partoncNuevo->tempid       = $tempid;


        try{
            $partoncNuevo-> save();
            #Se Cambian los parametros tipologicos para cambio e tipologia
                $pario = 1;  
                $tienesucria = 1; 
                $crianacioviva = 0; 
                $prenez = 0;    
            }catch (\Illuminate\Database\QueryException $e){
            #Se devuelven los cambios en caso de haber un error.
                $pario = 0;  
                $tienesucria = 0;
                $crianacioviva = 0; 
                $prenez = 1;
                return back()->with('mensaje', 'error');
        }   
        /*
        * Se cuentan la cantidad de partos no concluidos que se registran a la fecha 
        */
        $countpnc =  DB::table('sgpartosncs')
            ->where('fecregistro','=',$request->freg)
            ->where('id_finca','=', $id_finca)
            ->where('id_ciclo','=', $id_ciclo)
            ->count(); 

        $nropartnc = DB::table('sghistoricotemprepros')
            ->where('fecharegistro','=',$request->freg)
            ->where('id_finca','=', $id_finca)
            ->where('id_ciclo','=', $id_ciclo)
            ->update(['nropartnc'=>$countpnc,
                        'updated_at'=>$timesTamps
                        ]);  
        /*
        * Aqui actualizamos la Tipologia en caso de una parto no concluido
        * ya que es un proceso que conlleva a eso.
        */
        #Buscamos la tipologia actual 
        $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$series->id_tipologia)->get();

        #Obtenemos todos parametros de la tipologia
        foreach ($tipoActual as $key ) {
            $tipologiaName = $key->nombre_tipologia;
            $edad = $key->edad;
            $peso = $key->peso;
            $destetado = $key->destetado;
            $sexo = $key->sexo;
            $nro_monta = $key->nro_monta;
            $prenada = $key->prenada;
            $parida = $key->parida;
            $tienecria = $key->tienecria;
            $criaviva = $key->criaviva;
            $ordenho = $key->ordenho;
            $detectacelo = $key->detectacelo;
            $idtipo = $key->id_tipologia;
        }
            
        #Actualizamos la tipologia
        #Obtenemos la tipologia anterior
        $tipoAnterior = $tipologiaName;
        $nroMonta = $series->nro_monta;

        # Actualizamos si se efectua el parto.
        $tipologia= DB::table('sgtipologias')
            ->where('edad','=',$edad)
            ->where('peso','=',$peso)
            ->where('destetado','=',$destetado)
            ->where('sexo','=',$sexo)
            ->where('nro_monta','<=',$nroMonta) //Revisar aqui
            ->where('prenada','=',$prenez)
            ->where('parida','=',$pario)
            ->where('tienecria','=',$tienesucria)
            ->where('criaviva','=',$crianacioviva)
            ->where('ordenho','=',$ordenho)
            ->where('detectacelo','=',$detectacelo)
            ->where('id_especie','=',$especie_finca)
            ->get();

        foreach ($tipologia as $key ) {
            $tipologiaName = $key->nombre_tipologia;
            $idtipo = $key->id_tipologia;
            $prenada =$key->prenada;
            $tcria = $key->tienecria;
            $criav = $key->criaviva;
            $ordenho = $key->ordenho;
            $detectacelo = $key->detectacelo;
        }   

            $idTipologiaNueva = $idtipo;
            $nuevaTipologiaName = $tipologiaName;
            $prenhada = $prenada;
            $tienecria = $tcria;
            $criaViva = $criav;
            $ordeNho = $ordenho;
            $detectaCelo = $detectacelo;

        /*
        * Buscamos la fecha del perimer servicio
        */          
        $servicio = DB::table('sgservs')
            ->select(DB::raw('MIN(fecha) as fpserv'))
            ->where('id_serie','=',$id_serie)
            ->where('id_finca','=',$id_finca)
            ->get();
        /*
        * Si tenemos registros buscamos la fecha del primer servicio
        */  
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
            ->where('id_serie','=',$id_serie)
            ->where('fecha','=',$fechaPrimerServicio)
            ->where('id_finca','=',$id_finca)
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
            ->where('id_finca', '=',$id_finca)
            ->where('id_serie','=',$id_serie)
            ->where('toropaj','<>',null)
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
            ->where('id_finca', '=',$id_finca)
            ->where('id_serie','=',$id_serie)
            ->where('fecser','=',$fechasPr)
            ->get();  
        # Si existe la preñez, ubicamos el valor de Toropaj, Nomi, ToroTemp.    
        if ($prenezHistorico->count()>0) {
            foreach ($prenezHistorico as $key) {
                $toropaj = $key->toropaj;
                $nomi = $key->nomi;
                $torotemp = $key->torotemp; 
            }
        } else {
            $toropaj = null;
            $nomi = null;
            $torotemp = null;
        }
        #Con los valores anteriores identificamos la pajuela
        $pajuela = DB::table('sgpajus')
            ->where('id_finca','=',$id_finca)
            ->where('serie','=',$toropaj)
            ->get();

        # Si la pajuela existe ubicamos sus datos como id, raza, fech nac. Nombre Padre         
        if ($pajuela->count()>0) {
            #Como la pajuela existe entonces marcamos a verdadero que se trata de una pajuela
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
            #Si no existe la pajuela, sus valores pasan a null.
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
            ->where('id_finca','=',$id_finca)
            ->where('serie','=',$torotemp)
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
            #Si no existe el Toro, entonces se asume que fue una monta natural  
            $razapadre = null;
            $tipopadre = null;
            $fechanacpadre = null;
            $nombrepadre = null;
            $toro = null; 
            #Se pasa a falso ya que fue por Monta natural
            $espajuela = 0;         
        }
        #Actualizamos las variables si proviene de Pajuela o Toro.
        $fechasPr = $fechasPr; 
        $codtpajuela = $toropaj;
        $nomi = $nomi;
        $torotemporada = $torotemp;

        $razapadre = $razapadre;
        $tipopadre = $tipopadre;
        $fechanacpadre = $fechanacpadre;
        $nombrepadre = $nombrepadre;
        /*
        * Ubicamos el primer servicio
        */
        $primerServicio = DB::table('sgservs')
            ->select(DB::raw('MIN(fecha) as fpservicio'))
            ->where('id_finca', '=',$id_finca)
            ->where('id_serie','=',$id_serie)
            ->get();
        /*
        * Comprueba que el Primer servicio exista para darnos la edad sino pasa a null.
        */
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
            ->where('id_finca', '=',$id_finca)
            ->where('id_serie','=',$id_serie)
            ->where('fecha','=', $fecha)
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
            ->where('id_finca', '=',$id_finca)
            ->where('id_serie','=',$id_serie)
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
            ->where('id_finca', '=',$id_finca)
            ->where('id_serie','=',$id_serie)
            ->where('fecpar','=',$fpParto)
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
            ->where('id_finca','=',$id_finca)
            ->where('id_ciclo','=',$id_ciclo)
            ->where('id_serie','=',$id_serie)
            ->get();

        $nroCelos = $celos->count();    
        /*
        * Ubicamos fecha del primer celo y la edad que se tenia en el primer celo
        */
        $fechaPrimerCelo = DB::table('sgcelos')
            ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
            ->where('id_finca', '=',$id_finca)
            ->where('id_ciclo','=',$id_ciclo)
            ->where('id_serie','=',$id_serie)
            ->get(); 
        //if ( ($fechaPrimerCelo==null) or empty($fechaPrimerCelo) ) {
        if ( $fechaPrimerCelo->count()>0) {

            foreach ($fechaPrimerCelo as $key) {
                $fPrimerCelo = $key->fecPrimerCelo;
            }

            $fpCelo = $fPrimerCelo;

            //*************************************************
                //Se calcula con la herramienta carbon la edad
            $year = Carbon::parse($series->fnac)->diffInYears($fpCelo);
                //Se multiplica los años obtendios por 12 para saber los meses de la cantidad de años.
            $dt = $year*12;
                //se restan los meses para obtener los meses transcurridos. 
            $months = Carbon::parse($series->fnac)->diffInMonths($fpCelo) - $dt;
                // se pasa a la variable edad, para guardar junto a la información que proviene del form.
            $edadpc = $year."-".$months;
            //*************************************************                     
        } else {
            $fpCelo = null; 
            $edadpc = null; // no exsite;
        }

        $fechaUltimoCelo = DB::table('sgcelos')
            ->select(DB::raw('MAX(fechr) as fecUltimoCelo'))
            ->where('id_finca', '=',$id_finca)
            ->where('id_ciclo','=',$id_ciclo)
            ->where('id_serie','=',$id_serie)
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
        /*
        * Con ultimo celo buscamos el ultimo Intervalo de Celo registrado.
        */
        $ultimoCelo = DB::table('sgcelos')
            ->where('id_finca', '=',$id_finca)
            ->where('id_ciclo','=',$id_ciclo)
            ->where('id_serie','=',$id_serie)
            ->where('fechr','=',$fuc)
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
            ->where('id_finca', '=',$id_finca)
            ->where('id_serie','=',$id_serie)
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
            ->where('id_finca', '=',$id_finca)
            ->where('id_serie','=',$id_serie)
            ->where('fecha','=', $fUltserv)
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
            ->where('id_finca','=',$id_finca)
            ->where('id_serie','=',$id_serie)
            ->get(); 
        if ($prenezActual->count()>0) {

            foreach ($prenezActual as $key ) {
                # Obtenemos la informacion de prenez para este caso utilizaremos la fecas
                $fechaAproxSecado = $key->fecas; 
            }   
        } else {
            $fechaAproxSecado = null; 
        }
        /*
        * Fecha del ultimo parto
        */
        $fechaUltimoParto = DB::table('sgpartos')
            ->select(DB::raw('MAX(fecpar) as fultParto'))
            ->where('id_finca', '=',$id_finca)
            ->where('id_serie','=',$id_serie)
            ->get();  
        if ($fechaUltimoParto->count()>0 ) {

            foreach ($fechaUltimoParto as $key) {
                $fultParto = $key->fultParto; 
            }   
        } else {
            $fultParto=null; //No existe
        }
        $intervaloEntreParto =  DB::table('sgpartos')
            ->where('id_finca', '=',$id_finca)
            ->where('id_serie','=',$id_serie)
            ->where('fecpar','=',$fultParto)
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

        $sghprodNuevo->id_serie = $id_serie;
        $sghprodNuevo->serie = $series->serie;
        $sghprodNuevo->tipo = $tipoAnterior;

        #Condicion de la madres
        $sghprodNuevo->estado = $condicion->nombre_condicion;
        $sghprodNuevo->raza = $raza->nombreraza;
        $sghprodNuevo->idraza = $raza->idraza;
        
        $sghprodNuevo->edad = $request->edad;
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

        $sghprodNuevo->fecregpnc = $request->freg; //La fecha en que nace la cria
        $sghprodNuevo->causapnc = $request->causa;
        $sghprodNuevo->observpnc = $request->observacion;
        
        $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;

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

        $sghprodNuevo->codp = $codpadre;
        $sghprodNuevo->razapadre = $razapadre;
        $sghprodNuevo->nombrepadre = $nombrepadre;
        $sghprodNuevo->tipopadre = $tipopadre;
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
        * Se actualiza la tabla mv1 manejo de vientre parto no concluido
        */
        $mv1Nuevo = new \App\Models\sgmv1;

        $mv1Nuevo->id_serie = $id_serie;
        $mv1Nuevo->codmadre = $request->serie;
        $mv1Nuevo->caso = $caso;
        $mv1Nuevo->fecha = $request->freg;
        $mv1Nuevo->fecs = $fecsistema;
        $mv1Nuevo->id_finca = $id_finca;

        $mv1Nuevo->save();

        /*
        * Aqui Actualizamos la tabla datos de Vida
        */
        $datosDeVidaNuevo = new \App\Models\sgdatosvida;
        
        $datosDeVidaNuevo->id_serie = $id_serie;
        $datosDeVidaNuevo->seriem = $series->serie;
        $datosDeVidaNuevo->fecha = $request->freg;
        $datosDeVidaNuevo->caso = $caso;

        $datosDeVidaNuevo->nservicios = $series->nservi;
        $datosDeVidaNuevo->pesps = $pesops;
        $datosDeVidaNuevo->edadps = $edadPservicio;
        $datosDeVidaNuevo->codp = $codpadre;
        $datosDeVidaNuevo->edadpp = $edadPp;

        $datosDeVidaNuevo->diapr = $retVal;
        $datosDeVidaNuevo->ncelos = $nroCelos;
        $datosDeVidaNuevo->edadpc = $edadpc;

        $datosDeVidaNuevo->fecas = $fechaAproxSecado;

        $datosDeVidaNuevo->ientpar = $intentpart; 
        $datosDeVidaNuevo->ientcel = $ientcelos;
        $datosDeVidaNuevo->iserv = $intEntreServ;
        $datosDeVidaNuevo->iee = $intentpart; # Mejorar

        $datosDeVidaNuevo->id_finca = $id_finca;

        $datosDeVidaNuevo->save();
        
        /*
        * Buscamos la última fecha de parto no concluido 
        */
        $ultimoPartoNc = DB::table('sgpartosncs')
            ->select(DB::raw('MAX(fecregistro) as ultopartonc'))
            ->where('serie', '=', $series->serie)
            ->where('id_finca','=',$id_finca)
            ->get();
        /*
        *->| Comprueba el ultimo aborto actualiza el campo fecua en la tabla sganims.  
        */  
        foreach ($ultimoPartoNc as $key) {
            $ultpartonc = $key->ultopartonc;
        }
        /*
        * Buscamos la cantidad de parto no concluidos para la serie y actualizamos la 
        * tabla sganims
        */
        $NroPartoNc = DB::table('sgpartosncs')
            ->where('serie', '=', $series->serie)
            ->where('id_finca','=',$id_finca)
            ->get();
        #obtenemos el nro de parto no concluido para la serie y actualizamos sganims
        $npartonc = $NroPartoNc->count();

        $ultimopartonc = DB::table('sganims')
            ->where('id','=',$id_serie)
            ->where('id_finca','=', $id_finca)
            ->update(['fecupartonc'=>$ultpartonc,
                        'npartonc'=>$npartonc,  
                        'tipo'=>$nuevaTipologiaName,
                        'id_tipologia'=>$idTipologiaNueva,
                        'tipoanterior'=>$tipoAnterior,    
                                        #Actualizamos los parametros tipologicos.
                        'prenada'=>$prenhada,
                        'tienecria'=>$tienecria,
                        'criaviva'=>$criaViva,
                        'ordenho'=>$ordeNho,
                        'detectacelo'=>$detectaCelo,
                        'updated_at'  =>$timesTamps
                        ]);

                #return back()->with('msj', 'Registro agregado satisfactoriamente');       
                return redirect()->route('ciclo.detalle',[$id_finca,$id,$id_ciclo])->with('msj', 'Registro agregado satisfactoriamente');

    } // /.fin de Aborto

    public function eliminar_partonc($id_finca, $id, $id_ciclo, $id_serie, $id_partonc)
    {
        $timesTamps = Carbon::now()->toDateTimeString();    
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


        $series = \App\Models\sganim::findOrFail($id_serie);

        $partoncEliminar = \App\Models\sgpartosnc::findOrFail($id_partonc);

        $fecha = $partoncEliminar->fecregistro; 

        try {

            $partoncEliminar->delete();

            /*
            * Se cuentan la cantidad de prenez que se registran a la fecha por la fecha de registro.
            */
            $countpartonc =  DB::table('sgpartosncs')
                ->where('fecregistro','=',$fecha)
                ->where('id_finca','=', $id_finca)
                ->where('id_ciclo','=', $id_ciclo)
                ->count(); 

            $nropartonc = DB::table('sghistoricotemprepros')
                ->where('fecharegistro','=',$fecha)
                ->where('id_finca','=', $id_finca)
                ->where('id_ciclo','=', $id_ciclo)
                ->update(['nropartnc'=>$countpartonc,
                          'updated_at'=>$timesTamps  
                         ]); 
            /*
            * Recalcular el numero de parto no culminado y actualizar en la tabla sganim
            */
            $ultimoPartoNoCulminado = DB::table('sgpartosncs')
                ->select(DB::raw('MAX(fecregistro) as ultpartonc'))
                ->where('serie', '=', $series->serie)
                ->where('id_finca','=',$id_finca)
                ->get();
            /*
            *->| Comprueba el ultimo parto no culminado  y actualiza el campo Fecha 
            * en la tabla sganims.  
            */  
            foreach ($ultimoPartoNoCulminado as $key) {
                $ultpnc = $key->ultpartonc;
            }   
            /*
            *->| Aqui se debe ubicar la tipologia anterior y actualizar tanto el id como
            * el campo tipo
            */
            $tipoAnterioSerie = $series->tipoanterior;

            $tipologiaAnterior = DB::table('sgtipologias')
            ->where('nombre_tipologia','=',$tipoAnterioSerie)
            ->where('id_especie','=',$especie_finca)
            ->get();

            foreach ($tipologiaAnterior as $key ) {
               $tipoNombre = $key->nombre_tipologia;
               $idTipo = $key->id_tipologia;
               $prenada = $key->prenada;
               $parida = $key->parida;
               $tienecria = $key->tienecria;
               $criaviva = $key->criaviva;
               $ordenho = $key->ordenho;
               $detectacelo = $key->detectacelo; 
           }       

           $ultimopnc = DB::table('sganims')
           ->where('id','=',$id_serie)
           ->where('id_finca','=', $id_finca)
           ->update(['fecupartonc'=>$ultpnc,
              'npartonc'=>$countpartonc,
                                          #Actualizamos la tipologia
              'tipo'=>$tipoNombre,
              'id_tipologia'=>$idTipo,
                                          #Actualizamos los parametros tipologicos
              'prenada'=>$prenada,
              'parida'=>$parida,
              'tienecria'=>$tienecria,
              'criaviva'=>$criaviva, 
              'ordenho'=>$ordenho,
              'detectacelo'=>$detectacelo,
              'updated_at'=>$timesTamps  ]);  

           return back()->with('mensaje', 'ok');     

       }catch (\Illuminate\Database\QueryException $e){
        return back()->with('mensaje', 'error');
    }

}




}
