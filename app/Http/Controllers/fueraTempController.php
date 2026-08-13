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
use Maatwebsite\Excel\Facades\Excel;
Use App\Http\Controllers\Controllers;
use Illuminate\Contracs\View\View;
//use Maatwebsite\Excel\Concerns\FromCollection;
use App\Exports\SeriesActivas;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use App\Models\User;
use Illuminate\Support\Facades\Gate;


class fueraTempController extends Controller
{
    
    public function celos(Request $request, $id_finca, $id_serie)
    {
 
        Gate::authorize('haveaccess','celos_ft');   

        //Se busca la finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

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
        *->| Fin 
        */
        
        $series = \App\Models\sganim::findOrFail($id_serie);

        $raza = \App\Models\sgraza::findOrFail($series->idraza);

        $celos = \App\Models\sgcelo::where('id_serie','=',$id_serie)
            //->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)
            ->orderBy('fechr','DESC')
            ->paginate(5);
        
        $parto = \App\Models\sgparto::where('id_serie','=',$id_serie)
            //->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)->get();

        $prenhez = \App\Models\sgprenhez::where('id_serie','=',$id_serie)
            //->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)->get();

        /*
        * Con esta consulta ubicamos el parametros días entre celo 
        */
        $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $finca->id_finca)->get();
        
        if ($pR->count()>0) {
            foreach ($pR as $key) {
                //$dec = Días entre Celo
                $dec = $key->diasentrecelo; 
            }
        } else{
            return back()->with('msj_p','pR');    
        }
        

            $fechaHoy = Carbon::now()->format('Y-m-d');
            #return view('reproduccionnatural.formulario_celos', compact('finca', 'lote','tipomonta','celos','series','usuario', 'raza', 'dec'));
            return view('reproduccionnatural.formulario_celos', get_defined_vars());
    }

    public function crear_celos(Request $request, $id_finca, $id_serie)
    {
        Gate::authorize('haveaccess','celos_ft.crear');   

        # Obtenemos los datos de la Finca.
        $finca = \App\Models\sgfinca::findOrFail($id_finca);
        
        # Variable de tiempo para recrear un registro en los campos Created_at y Updated_at
        $timesTamps = Carbon::now()->toDateTimeString();

        # Cuenta si la finca pertenece a la especie con la que se esta trabajando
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

        # Validamos que no la serie no este en una temporada activa.
        # Si está en una temporada, no permita registrar la preñez desde el home 
        $serieEnMonta = DB::table('sgmontas')
            ->where('id_serie',$id_serie)
            ->get(); 

        #Comprobamos que exista la serie en la monta para luego obtener el lote    
        if ($serieEnMonta->count()>0) {

            foreach ($serieEnMonta as $key ) {
                $loteMonta_id = $key->id_lotemonta;
            }

            #Buscamos el lote de monta y verificamos si existe 
            $loteMonta = DB::table('sglotemontas')
                ->where('id_lotemonta',$loteMonta_id)
                ->get();
            
            if ($loteMonta->count()>0) {
            
              foreach ($loteMonta as $key) {
                   $ciclo_id = $key->id_ciclo; 
            
                }  
            
                #Con el Id del Ciclo Obtenemos el id de la temporada al cual pertenece
                $ciclo = DB::table('sgciclos')
                    ->where('id_ciclo', $ciclo_id )
                    ->where('id_finca', $id_finca)
                    ->get();    
                
                if ($ciclo->count()>0) {
                    foreach ($ciclo as $key) {
                        $temp_reprod_id = $key->id_temp_reprod;
                    }

                    $statusTemp = DB::table('sgtempreprods')
                        ->where('id', $temp_reprod_id)
                        ->where('id_finca', $id_finca)
                        ->get();     
                    # Cteniendo el valor de la temporada recuperamos el campo la fecha de cierre y el estatus

                    if ($statusTemp->count()>0) {
                        foreach ($statusTemp as $key ) {
                            $fechaDefCierre = $key->fecdefcierre;                
                        }
                        # Una vez encntrado la temporada de la serie, enviamos el mensaje si se cumple
                        # la condicion de fecha de cierre. 
                        if ((is_null($fechaDefCierre))) {
                            #El mensaje esta serie está en una temporda activa
                            return back()->with('infcelo', 'tempactiva');
                        }                    
                    }    
                }    
            }
        }    

        #Ubicamos la Serie a través de su Id.
        $series = \App\Models\sganim::findOrFail($id_serie);

        #Se ubica su tipología, ya que nos indicará si está preñada. 
        $tipoActualSerie = $series->id_tipologia; 

        $seriesPrenada = DB::table('sgtipologias')
            ->where('id_especie', $especie_finca)
            ->where('prenada','=',1) #0=False; 1=True;
            ->where('id_tipologia','=',$tipoActualSerie) 
            ->get();

        $cont = $seriesPrenada->count();
        
        if ($cont>0) {
            # Si esta preñada, entonces enviamos un mensaje informativo
            return back()->with('celos','prenada');
            
            } else {
                # Si no está preñada podremos crear el registro
                $request->validate([
                    'resp'=> [
                        'required',
                        #'unique:sgtempreprods,nombre,NULL,NULL,id_finca,'. $id_finca,
                    ],
                    'fregistro'=> [
                        'required',
                    ],
                ]); 
                
                $ultCeloReg = DB::table('sgcelos')
                    ->where([
                            ['id_finca',$id_finca],
                           # ['tempid',$id],
                            ])
                    ->whereDate('fechr',$request->fregistro)
                    ->count();

                if($ultCeloReg>0){
                    return back()->with('celos','registrado');
                }

                /*
                * Identifica si el registro proviene de una temporada
                * 0 = Registro no es de temporada / 1 = Registro es de una temporada
                */
                $estemporada= 0; 
                /*
                * ->| Se registran los nuevos Celos
                */
                $celoNuevo = new \App\Models\sgcelo;

                $celoNuevo->id_serie = $id_serie;
                $celoNuevo->serie = $request->serie;
                $celoNuevo->fechr = $request->fregistro;
                $celoNuevo->dias = $request->ier;
                $celoNuevo->resp = $request->resp;
                $celoNuevo->fecestprocel  = $request->fproxcelo;
                $celoNuevo->intdiaabi = $request->ida;
                $celoNuevo->estemporada = $estemporada;
                $celoNuevo->id_ciclo = null;
                $celoNuevo->id_finca = $id_finca;

                $celoNuevo-> save(); 
                /*
                * ->| Se registran los nuevos Celos en el historial. 
                */
                $historias = 0;

                $celoHistorial = new \App\Models\sghistcelo;

                $celoHistorial->id_serie = $id_serie;
                $celoHistorial->serie = $request->serie;
                $celoHistorial->fechr = $request->fregistro;
                $celoHistorial->dias = $request->ier;
                $celoHistorial->resp = $request->resp;
                $celoHistorial->fecestprocel  = $request->fproxcelo;
                $celoHistorial->intdiaabi = $request->ida;
                $celoHistorial->estemporada = $estemporada;
                $celoHistorial->id_ciclo = null;
                $celoHistorial->nciclo = null;
                $celoHistorial->historias= $historias;

                $celoHistorial-> save(); 
                /*
                * Se cuentan la cantidad de celos por la fecha de registro.
                */
                $countcelo =  DB::table('sgcelos')
                    ->where('fechr','=',$request->fregistro)
                    ->where('id_finca','=', $id_finca)
                    ->where('estemporada','=', $estemporada)
                    ->count(); 

                #En esta parte los celos no se guardan en el diagrama    
               /* $nrocelo = DB::table('sghistoricotemprepros')
                    ->where('fecharegistro','=',$request->fregistro)
                    ->where('id_finca','=', $id_finca)
                   // ->where('id_ciclo','=', $id_ciclo)
                    ->update(['nrocelo'=>$countcelo]);     
                */    
                
                # Actualiza el campo fecha del último celo. 
                
                $ultimocelo = DB::table('sganims')
                    ->where('id','=',$request->idserie)
                    ->where('id_finca','=', $id_finca)
                    ->update(['fecuc'       => $request->fregistro,
                              'updated_at'  => $timesTamps]); 

                # return back()->with('msj', 'Registro agregado satisfactoriamente');  
                return back()->with('celos','success');          
        }
    }

    public function editar_celos($id_finca, $id_serie, $id_celo)
    {

        Gate::authorize('haveaccess','celos_ft.editar');   

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

       //$temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

       //$ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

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
        return view('reproduccionnatural.editar_celo', get_defined_vars());
    }

    public function update_celos(Request $request, $id_finca, $id_serie, $id_celo)
    {
        Gate::authorize('haveaccess','celos_ft.update');
        //Valida que  las series sean requeridos y que no se repitan.

        $timesTamps = Carbon::now()->toDateTimeString();

        $request->validate([

            'fregistro'=> [
                'required',
            ],
            'resp'=>[
             'required',
             ],

        ]);


        $estemporada = 0; //Proviene de una Temporada la actualizacion  

        $celosUpdate = \App\Models\sgcelo::findOrFail($id_celo);

        $fecha= $celosUpdate->fechr;

        $celosUpdate->fechr = $request->fregistro;
        $celosUpdate->dias = $request->ier;
        $celosUpdate->resp = $request->resp;
        $celosUpdate->fecestprocel  = $request->fproxcelo;
        $celosUpdate->intdiaabi = $request->ida;
        $celosUpdate->estemporada = $estemporada;
        $celosUpdate->id_ciclo = null;
        $celosUpdate->id_finca = $id_finca;

        $celosUpdate-> save(); 

        $celoHistUpdate = \App\Models\sghistcelo::findOrFail($id_celo);

        $celoHistUpdate->fechr = $request->fregistro;
        $celoHistUpdate->dias = $request->ier;
        $celoHistUpdate->resp = $request->resp;
        $celoHistUpdate->fecestprocel  = $request->fproxcelo;
        $celoHistUpdate->intdiaabi = $request->ida;
        $celoHistUpdate->estemporada = $estemporada;
        $celoHistUpdate->id_ciclo = null;

        $celoHistUpdate-> save(); 

        /*
        * Se cuentan la cantidad de celos por la fecha de registro.
        */
        $countcelo =  DB::table('sgcelos')
            ->where('fechr','=',$fecha)
            ->where('id_finca','=', $id_finca)
            ->where('estemporada','=', $estemporada)
            ->count(); 
        /*    
        $nroceloantes = DB::table('sghistoricotemprepros')
            ->where('fecharegistro','=',$fecha)
            ->where('id_finca','=', $id_finca)
            #where('id_ciclo','=', $id_ciclo)
            ->update(['nrocelo'=>$countcelo]);          
        */

        $countceloahora =  DB::table('sgcelos')
            ->where('fechr','=',$request->fregistro)
            ->where('id_finca','=', $id_finca)
            ->where('estemporada','=', $estemporada)
            ->count();         
        /*    
        $nrocelo = DB::table('sghistoricotemprepros')
            ->where('fecharegistro','=',$request->fregistro)
            ->where('id_finca','=', $id_finca)
            #->where('id_ciclo','=', $id_ciclo)
            ->update(['nrocelo'=>$countceloahora]);  
        */    
        
        #Actualiza el campo fecha del último celo. 
        
        $ultimocelo = DB::table('sganims')
            ->where('id','=',$request->idserie)
            ->where('id_finca','=', $id_finca)
            ->update(['fecuc'      =>$request->fregistro,
                      'updated_at' => $timesTamps]);  

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }

    public function eliminar_celo($id_finca, $id_serie, $id_celo)
    {

        Gate::authorize('haveaccess','celos_ft.eliminar');

        $timesTamps = Carbon::now()->toDateTimeString();

        $series = \App\Models\sganim::findOrFail($id_serie);

        $celoEliminar = \App\Models\sgcelo::findOrFail($id_celo);
        $celoHistEliminar = \App\Models\sghistcelo::findOrFail($id_celo);

        $estemporada = 0; 

        $fecha= $celoEliminar->fechr;    
            try {
                
                $celoEliminar->delete();
                $celoHistEliminar->delete();
            
                # Se cuentan la cantidad de celos por la fecha de registro.
                $countcelo =  DB::table('sgcelos')
                     ->where('fechr','=',$fecha)
                     ->where('id_finca','=', $id_finca)
                     #->where('id_ciclo','=', $id_ciclo)
                     ->count(); 
                /*
                 $nrocelo = DB::table('sghistoricotemprepros')
                 ->where('fecharegistro','=',$fecha)
                 ->where('id_finca','=', $id_finca)
                 #->where('id_ciclo','=', $id_ciclo)
                 ->update(['nrocelo'=>$countcelo]);     
                */

            $ultimafechacelo = DB::table('sgcelos')
                 ->select(DB::raw('MAX(fechr) as ultfechacelo'))
                 ->where('serie', '=', $series->serie)
                 ->where('estemporada','=', $estemporada)
                 ->get();
            
                #->| Comprueba el ultimo celo y actualiza el campo Fecha ultimo celo en la tabla sganims.  
             
                foreach ($ultimafechacelo as $key) {
                    $ultfechacelo = $key->ultfechacelo;
                }  

                $ultimocelo = DB::table('sganims')
                    ->where('id','=',$id_serie)
                    ->where('id_finca','=', $id_finca)
                    ->update(['fecuc'      =>$ultfechacelo,
                              'updated_at' => $timesTamps]);    

                return back()->with('mensaje', 'ok');     

            }catch (\Illuminate\Database\QueryException $e){
                return back()->with('mensaje', 'error');
        }
    }

    public function servicio(Request $request, $id_finca, $id_serie)
    {

        Gate::authorize('haveaccess','servicio_ft');
        #Se busca la finca por su id - Segun modelo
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
        //$temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        //$ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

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
            #->select(DB::raw('MAX(peso) as pesomax'))
            ->where([
                    ['id_especie',$especie_finca],
                    ])
            ->get(); 

        $pesoMinMacho = $tipologia->where('sexo',1)->where('destetado',1)->min('peso');
        $pesoAvgMacho = $tipologia->where('sexo',1)->where('destetado',1)->avg('peso');
        $pesoMaxMAcho = $tipologia->where('sexo',1)->where('destetado',1)->max('peso');
        

        $series = \App\Models\sganim::findOrFail($id_serie);

        $estemporada = 0;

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
                   ->select('sgservs.id','sgservs.serie', 'sgservs.fecha', 'sgservs.toro', 'sgservs.paju','sgservs.snro','sgservs.edad','sgservs.peso','sgservs.nomi','sgtipologias.nomenclatura', 'sgservs.estemporada','sgservs.iatf')
                   ->join('sgtipologias','sgtipologias.id_tipologia','=','sgservs.id_tipologia')
                  # ->where('sgservs.id_ciclo','=',$id_ciclo)
                   ->where('sgservs.id_finca','=',$id_finca)
                   ->orderBy('sgservs.fecha', 'DESC')
                   ->paginate(5);

        $parto = \App\Models\sgparto::where('id_serie','=',$id_serie)
                 #  ->where('id_ciclo','=',$id_ciclo)
                   ->where('id_finca','=',$id_finca)->get();

        $prenhez = \App\Models\sgprenhez::where('id_serie','=',$id_serie)
                #   ->where('id_ciclo','=',$id_ciclo)
                   ->where('id_finca','=',$id_finca)->get();

        $pajuela = \App\Models\sgpaju::where([
                                                ['cant', '>', 0],
                                                ['id_finca',$id_finca],
                                             ])->get();

        $serietoro =DB::table('sganims')
                ->where([
                        ['id_finca', '=', $id_finca],
                        ['pesoactual','>=',$pesoAvgMacho],
                        ['sexo',1],
                        ['destatado',1],
                        ['status',$status]
                        ])
                ->get();       
             /*
            *-> Aquí colocamos un procedimiento que busque un celo registrado menos de un día
            para que pueda registrar el servicio. Sino se envía un mensaje informando que se
            debe registrar primero un celo y luego hacer el servicio
            */

            #0.- Buscamos el último Celo.
            $fechaUltimoCelo = DB::table('sgcelos')
                  ->select(DB::raw('MAX(fechr) as fecUltimoCelo'))
                  ->where('id_finca', '=',$id_finca)
                  ->where('estemporada','=', $estemporada)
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
            
            $fechaHoy = Carbon::now()->format('Y-m-d');
            return view('reproduccionnatural.formulario_servicio', get_defined_vars());
            /*
            //return $diferenciaFecha; 
            #2.- Aquí validamos que la fecha obtenida no sea mayor a 24 horas para poder realizar el servicio
            if ( ($diferenciaFecha>0) and ($diferenciaFecha<=8710) ) {
                #Si existe un servicio registrado se procede a realizar el registro del servicio
               
            } else {
                #Retornamos el mensaje informativo y lo enviamos a la vista 
                return back()->with('celos', 'noregistro');
            } 
            */       
    }

    public function crear_servicio(Request $request, $id_finca, $id_serie)
    {
        Gate::authorize('haveaccess','servicio_ft.crear');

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


        $arrPajuela = (!is_null($request->paju)) ? explode('|',$request->paju) : null ;
    
        $countElem = count($arrPajuela);

        $sexada = ($countElem>1) ? 1 : 0 ;
        $seriePaj = trim($arrPajuela[0]);
        $seriePajSex = ($countElem>1) ? trim($arrPajuela[0]).' - SEX' : trim($arrPajuela[0]) ;

        #Valida que el serial provenga de una Serie Toro o Pajuela.
        $seriepadre = ($request->serie_macho=="1")?($seriepadre=null): $request->seriepadre;       
        $codpajuela = ($request->serie_macho=="0")?($codpajuela=null): $seriePajSex;
       

        $id_ciclo = null; # No hay ciclo es un servicio natural
        
        $series = \App\Models\sganim::findOrFail($id_serie);

        $tipologia = \App\Models\sgtipologia::findOrFail($series->id_tipologia);

        $pR = DB::table('sgparametros_reproduccion_animals')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->first();

        #Validamos que no la serie no este en una temporada activa.
        # Si está en una temporada, no permita registrar la preñez desde el home 
        $serieEnMonta = DB::table('sgmontas')
            ->where('id_serie',$id_serie)
            ->get(); 

        #Comprobamos que exista la serie en la monta para luego obtener el lote    
        if ($serieEnMonta->count()>0) {

            foreach ($serieEnMonta as $key ) {
                $loteMonta_id = $key->id_lotemonta;
            }

            #Buscamos el lote de monta y verificamos si existe 
            $loteMonta = DB::table('sglotemontas')
                ->where('id_lotemonta',$loteMonta_id)
                ->get();
            
            if ($loteMonta->count()>0) {
            
              foreach ($loteMonta as $key) {
                   $ciclo_id = $key->id_ciclo; 
            
                }  
            
                #Con el Id del Ciclo Obtenemos el id de la temporada al cual pertenece
                $ciclo = DB::table('sgciclos')
                    ->where('id_ciclo', $ciclo_id )
                    ->where('id_finca', $id_finca)
                    ->get();    
                
                if ($ciclo->count()>0) {
                    foreach ($ciclo as $key) {
                        $temp_reprod_id = $key->id_temp_reprod;
                    }

                    $statusTemp = DB::table('sgtempreprods')
                        ->where('id', $temp_reprod_id)
                        ->where('id_finca', $id_finca)
                        ->get();     
                    # Cteniendo el valor de la temporada recuperamos el campo la fecha de cierre y el estatus

                    if ($statusTemp->count()>0) {
                        foreach ($statusTemp as $key ) {
                            $fechaDefCierre = $key->fecdefcierre;                
                        }
                    # Una vez encntrado la temporada de la serie, enviamos el mensaje si se cumple
                    # la condicion de fecha de cierre. 
                    if ((is_null($fechaDefCierre))) {
                        #El mensaje esta serie está en una temporda activa
                        return back()->with('serv', 'tempactiva');
                    }                    
                    }    
                }    
            }
        }    

        if ($request->serie_macho=="1") {

            $request->validate([
                'paju'      => ['required',],
                'cantpaju'  => ['required',],
                'resp'      => ['required',],
                'fregistro' => ['required',],
            ]);

        } else {
            $request->validate([
                'seriepadre'  => ['required',],
                'fregistro'   => ['required',],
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
            
            $estemporada = 0; # HARDCODE no es temporada

            $celoNuevo = new \App\Models\sgcelo;

                $celoNuevo->id_serie    = $id_serie;
                $celoNuevo->serie       = $request->serie;
                $celoNuevo->fechr       = $request->fregistro;
                $celoNuevo->dias        = $request->ier;
                $celoNuevo->resp        = $request->resp;
                $celoNuevo->fecestprocel  = $fproxcelo;
                $celoNuevo->intdiaabi     = $ida;
                $celoNuevo->estemporada = $estemporada;
               # $celoNuevo->tempid      = $id;
               # $celoNuevo->id_ciclo    = $id_ciclo;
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
              #  $celoHistorial->id_ciclo        = $id_ciclo;
              #  $celoHistorial->tempid          = $id;
              #  $celoHistorial->nciclo          = $ciclo->ciclo;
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

        $servYear = Carbon::parse($request->fregistro)->format('Y');
        
        if ( !is_null($ultServ) or !(empty($ultServ)) ) {
            
            $service = DB::table('sgservs')
                ->where([
                        ['id_serie', '=', $id_serie],
                        ['id_finca','=',$id_finca],
                        ])
                ->whereDate('fecha',$ultServ)
                ->update(['serv_time' => $fechaServida,
                          'updated_at'=> $timesTamps ]);    
        }  

        $snro = DB::table('sgservs')
              ->select(DB::raw('MAX(snro) as snro'))
              ->where([
                        ['id_serie', '=', $id_serie],
                        ['id_finca','=',$id_finca],
                      ])
              ->whereYear('fecha',$servYear)
              ->get();

        foreach ($snro as $key) {
            $numeroServicio = $key->snro;
        }

        $numeroServicio = $numeroServicio + 1;
        
        $estemporada= 0; 
        
        $servicioNuevo = new \App\Models\sgserv;

            $servicioNuevo->id_serie    = $id_serie;
            $servicioNuevo->serie       = $request->serie;
            $servicioNuevo->fecha       = $request->fregistro;
            $servicioNuevo->toro        = $seriepadre;
            $servicioNuevo->paju        = $codpajuela;
            $servicioNuevo->espajuela   = $request->serie_macho;
            $servicioNuevo->marca       = $request->marca; //Este campo no existe
            $servicioNuevo->snro        = $numeroServicio;
            $servicioNuevo->nomi        = $request->resp;
            $servicioNuevo->iers        = $request->ier;
            $servicioNuevo->edad        = $request->edad;
            $servicioNuevo->peso        = $request->pesoactual;
            $servicioNuevo->id_ciclo        = $id_ciclo;
            $servicioNuevo->id_finca        = $id_finca;
            $servicioNuevo->id_tipologia = $series->id_tipologia;
            $servicioNuevo->cant_paju    = $request->cantpaju;
            $servicioNuevo->iatf         = $request->iatf;
            $servicioNuevo->estemporada  = $estemporada;

        $servicioNuevo-> save(); 
       
        $historias = 0;

        $servicioHistorial = new \App\Models\sgserv_historico;

            $servicioHistorial->id_serie    = $id_serie;
            $servicioHistorial->serie       = $request->serie;
            $servicioHistorial->fecha       = $request->fregistro;
            $servicioHistorial->toro        = $seriepadre;
            $servicioHistorial->paju        = $codpajuela;
            $servicioHistorial->espajuela   = $request->serie_macho;
            $servicioHistorial->marca       = $request->marca; //Este campo no existe
            $servicioHistorial->snro        = $numeroServicio;
            $servicioHistorial->nomi        = $request->resp;
            $servicioHistorial->iers        = $request->ier;
            $servicioHistorial->edad        = $request->edad;
            $servicioHistorial->peso        = $request->pesoactual;
            $servicioHistorial->id_ciclo    = $id_ciclo;
            $servicioHistorial->id_finca    = $id_finca;
            $servicioHistorial->id_tipologia = $series->id_tipologia;
            $servicioHistorial->historias   = $historias;
            $servicioHistorial->nciclo      = null; # no hay ciclo
            $servicioHistorial->cant_paju   = $request->cantpaju;
            $servicioHistorial->iatf        = $request->iatf;
            $servicioHistorial->estemporada = $estemporada;
        
        $servicioHistorial-> save(); 

        $countserv =  DB::table('sgservs')
            ->where('fecha','=',$request->fregistro)
            ->where('id_finca','=', $id_finca)
            ->where('estemporada','=', $estemporada)
            ->count(); 
        
        $ultimoServicio = DB::table('sganims')
            ->where('id','=',$id_serie)
            ->where('id_finca','=', $id_finca)
            ->update(['fecus'=>$request->fregistro,
                     'nservi'=>$numeroServicio,
                     'updated_at' =>$timesTamps]); 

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
                $disponible= (int) $item->cant;
                $cantSalida = (int) $item->maxi;
             }

            $canttotal    = $disponible - $request->cantpaju;  
            $cant_salida  = $cantSalida + $request->cantpaju;   
        
            # Actualiza el campo cant de pajuela con la variable $canttotal
        
            $cantpajuela = DB::table('sgpajus')
                ->where([
                        ['serie','=',$seriePaj],
                        ['id_finca','=', $id_finca],
                        ['sexada',$sexada],
                        ])
                ->update([
                        'cant'=>$canttotal,
                        'maxi'=>$cant_salida,
                        'updated_at' => $timesTamps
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
        
        # Actualizamos la tabla mvmadres
        
        $fecsistema = Carbon::now();
        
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
                    ->update(['fnac'=>$series->fnac,
                             'tipologia'=>$series->tipo,
                             'id_tipologia'=>$tipologia->id_tipologia,
                             'npartos'=>$npartos,
                             'nabortos'=>$nabortos,
                             'nservicios'=>$nservicios,
                             'lote'=>$series->lote,
                             'observacion'=>$series->observa,
                             'faproxparto'=>$request->faproparto,
                             'IDA'=>$request->ida,
                             'fepre'=>$request->festipre,
                             'fecs'=>$fecsistema,
                             'fecup'=>$request->fecharegistro,
                             'vaquera'=>null,    
                             'id_finca'=>$id_finca,
                             'updated_at'=>$timesTamps]); 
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

        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_servicio($id_finca, $id_serie, $id_servicio)
    {

        Gate::authorize('haveaccess','servicio_ft.editar');
            
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        #$temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        #$ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        $id_ciclo = null;

        $servicio = \App\Models\sgserv::findOrFail($id_servicio);  

        $series = \App\Models\sganim::findOrFail($servicio->id_serie);

        $raza = \App\Models\sgraza::findOrFail($series->idraza);

        $tipologia = \App\Models\sgtipologia::findOrFail($servicio->id_tipologia);

        $usuario = \App\Models\User::all();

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
        $status = 1; 

        $serietoro = \App\Models\sganim::where('id_finca', '=', $finca->id_finca)
                ->where('codpadre','<>',Null)
                ->where('id_tipologia','=',18) //hardcod
                ->where('status','=',$status)->get();       

        $pajuela = \App\Models\sgpaju::where('cant', '>', 0)->where('id_finca',$id_finca)->get();

        $fechaHoy = Carbon::now()->format('Y-m-d');

            return view('reproduccionnatural.editar_servicio', get_defined_vars());
    }

    public function update_servicio(Request $request, $id_finca, $id_serie, $id_servicio)
    {

        Gate::authorize('haveaccess','servicio_ft.update');

        $timesTamps = Carbon::now()->toDateTimeString();
        //Valida que el serial provenga de una Serie Toro o Pajuela.
        $seriepadre = ($request->serie_macho=="1")?($seriepadre=null):($seriepadre=$request->seriepadre);

        $codpajuela = ($request->serie_macho=="0")?($codpajuela=null):($codpajuela = $request->paju);

        if ($request->serie_macho=="1") {

               $request->validate([
                  'paju'=> [
                      'required',
                  ],
                  'cantpaju'=> [
                      'required',
                  ],
                  'resp'=> [
                      'required',
                  ],
                  'fregistro'=> [
                      'required',
                  ],
              ]);
        } else {
               $request->validate([
                  'seriepadre'=> [
                      'required',
                  ],
                  'fregistro'=> [
                      'required',
                  ],
              ]);
        }

        $estemporada =0; //No proviene de una temporada

        $servicioUpdate = \App\Models\sgserv::findOrFail($id_servicio);

        $cantPajuelaUsada = $servicioUpdate->cant_paju; 
        $pajuelaActual    = $servicioUpdate->paju; 

        $fecha = $servicioUpdate->fecha; 

        $servicioUpdate->fecha = $request->fregistro;
        $servicioUpdate->toro = $seriepadre;
        $servicioUpdate->paju = $codpajuela;
        $servicioUpdate->espajuela = $request->serie_macho;
        $servicioUpdate->marca = $request->marca; //Este campo no existe
        // $servicioUpdate->snro  = $numeroServicio;
        $servicioUpdate->nomi = $request->resp;
        $servicioUpdate->iers = $request->ier;
        $servicioUpdate->edad = $request->edad;
        $servicioUpdate->peso = $request->pesoactual;
        $servicioUpdate->cant_paju = $request->cantpaju;
        $servicioUpdate->iatf = $request->iatf;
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
                      'cant_paju'   =>$request->cantpaju,
                      'iatf'        =>$request->iatf,
                      'estemporada' =>$estemporada
                     ]);


        /*
        * Se cuentan la cantidad de servicios por la fecha de registro.
        */
        $countserv =  DB::table('sgservs')
                ->where([
                        ['id_finca','=', $id_finca],
                        ])
                ->whereDate('fecha','=',$fecha)
                ->count(); 

        $countservahora =  DB::table('sgservs')
                ->whereDate('fecha','=',$request->fregistro)
                ->where([
                     ['id_finca','=', $id_finca],
                     ])
                ->count();                     
    
        /*
        * Actualiza el campo fecha del último servicio y nro_monta.
        * Ya que un servicio es una monta 
        */
        $ultimoservicio = DB::table('sganims')
                ->where([
                        ['id','=',$request->id_serie],
                        ['id_finca','=', $id_finca],
                        ])
                ->update([
                         'fecus'=>$request->fregistro,
                         'nservi'=>$countservahora,
                         'updated_at' =>$timesTamps 
                        ]);  

            if ($request->cantpaju > 0) {
                
                # Calculamos la cantidad disponible de pajuela
                $cantdispaju = DB::table('sgpajus')
                    ->select('cant','mini','maxi')
                    ->where([
                            ['serie','=',$request->paju],
                            ['id_finca','=', $id_finca],      
                            ])
                    ->get();

            foreach ($cantdispaju as $item) {
              $disponible= (int) $item->cant;
              $cantEntrada = (int) $item->mini;
              $cantSalida  = (int) $item->maxi;
            }

            if( ($request->paju==$pajuelaActual) && ($request->cantpaju==$cantPajuelaUsada) ) {
                 $canttotal = $cantPajuelaUsada;
                 
            }

            if( ($request->paju==$pajuelaActual) && ($request->cantpaju<$cantPajuelaUsada) ) {

                 $cantActualizada =  $cantPajuelaUsada - $request->cantpaju;
                 #Entrada
                 $canttotal = $disponible + $cantActualizada; 
                 $cant_salida     = $cantSalida - $cantActualizada;

            }

            if( ($request->paju==$pajuelaActual) && ($request->cantpaju>$cantPajuelaUsada) ) {

                 $cantActualizada =  $request->cantpaju - $cantPajuelaUsada;
                 $canttotal       = $disponible - $cantActualizada; 
                 $cant_salida     = $cantSalida + $cantActualizada;
                
            }

            if( ($request->paju<>$pajuelaActual) && ($request->cantpaju<=$cantPajuelaUsada) || ($request->cantpaju>$cantPajuelaUsada)) {

                 $cantActualizada =  $request->cantpaju;
                 $canttotal     = $disponible - $cantActualizada; 
                 $cant_salida   = $cantSalida + $cantActualizada;

            }


   
            # Actualizamos la pajuela actual
            if( ($request->paju<>$pajuelaActual) ) {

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
                ->update([
                        'cant'=>$canttotal,
                        'maxi' => $cant_salida,
                        'updated_at' =>$timesTamps
                        ]);                        
          }                        

          return back()->with('msj', 'Registro actualizado satisfactoriamente');
      }

    public function eliminar_servicio($id_finca, $id_serie, $id_servicio)
    {
        Gate::authorize('haveaccess','servicio_ft.eliminar');

        $timesTamps = Carbon::now()->toDateTimeString();
         
        $series = \App\Models\sganim::findOrFail($id_serie);

       $servicioEliminar = \App\Models\sgserv::findOrFail($id_servicio);
       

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
        
        #$servicioHistEliminar->delete();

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
                        ])
                ->count(); 

            $ultimafechaservicio = DB::table('sgservs')
                ->select(DB::raw('MAX(fecha) as ultservicio'))
                ->where([
                        ['id_finca','=',$id_finca],
                        ['serie', '=', $series->serie],
                        ])
                ->get();
            
            # Comprueba el ultimo celo y actualiza el campo Fecha ultimo celo en la tabla sganims.  
            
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
                          'updated_at' => $timesTamps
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

    public function palpacion(Request $request, $id_finca, $id_serie)
    {
        
        Gate::authorize('haveaccess','palpacion_ft');
        //Se busca la finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        #$temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        #$ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        $id_ciclo = null; 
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
            #->where('sgservs.id_ciclo','=',$id_ciclo)
            ->where('sgservs.id_finca','=',$id_finca)
            ->paginate(5);

        $palpacion = \App\Models\sgpalp::where('id_serie','=',$id_serie)
            ->join('sgdiagnosticpalpaciones','sgdiagnosticpalpaciones.id_diagnostico','=','sgpalps.id_diagnostico')
            #->where('sgpalps.id_ciclo','=',$id_ciclo)
            ->where('sgpalps.id_finca','=',$id_finca)
            ->orderBy('fechr', 'DESC')->paginate(5); 

            


        $diagnostico =  \App\Models\sgdiagnosticpalpaciones::get();

        $patologia = \App\Models\sgpatologia::get();   

        $parto = \App\Models\sgparto::where('id_serie','=',$id_serie)
            #->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)->get();

        $prenhez = \App\Models\sgprenhez::where('id_serie','=',$id_serie)
            #->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)->get();

        $pajuela = \App\Models\sgpaju::where('cant', '>', 0)->get();

        $serietoro = \App\Models\sganim::where('id_finca', '=', $finca->id_finca)
            ->where('codpadre','<>',Null)
            ->where('id_tipologia','=',18)
            ->where('status','=',$status)->get();   

        $fechaHoy = Carbon::now()->format('Y-m-d');    
        return view('reproduccionnatural.formulario_palpacion', get_defined_vars());
    }

    public function crear_palpacion(Request $request, $id_finca, $id_serie)
    {
        # return $request; 
        Gate::authorize('haveaccess','palpacion_ft.crear');

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $timesTamps = Carbon::now()->toDateTimeString();

        $id_ciclo = null; 

        $series = \App\Models\sganim::findOrFail($id_serie);

        $request->validate([
            'fecharegistro'=> [
                
                'required',
                 ],
                
                'diagnostico'=> [
                     'required',
                 ],
                
                'resp'=> [
                     'required',
                 ],
             ]);
        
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

        # Validamos que no la serie no este en una temporada activa.
        # Si está en una temporada, no permita registrar la preñez desde el home 
        $serieEnMonta = DB::table('sgmontas')
            ->where('id_serie',$id_serie)
            ->get(); 

        #Comprobamos que exista la serie en la monta para luego obtener el lote    
        if ($serieEnMonta->count()>0) {

            foreach ($serieEnMonta as $key ) {
                $loteMonta_id = $key->id_lotemonta;
            }

            #Buscamos el lote de monta y verificamos si existe 
            $loteMonta = DB::table('sglotemontas')
                ->where('id_lotemonta',$loteMonta_id)
                ->get();
            
            if ($loteMonta->count()>0) {
            
              foreach ($loteMonta as $key) {
                   $ciclo_id = $key->id_ciclo; 
            
                }  
            
                #Con el Id del Ciclo Obtenemos el id de la temporada al cual pertenece
                $ciclo = DB::table('sgciclos')
                    ->where('id_ciclo', $ciclo_id )
                    ->where('id_finca', $id_finca)
                    ->get();    
                
                if ($ciclo->count()>0) {
                    foreach ($ciclo as $key) {
                        $temp_reprod_id = $key->id_temp_reprod;
                    }

                    $statusTemp = DB::table('sgtempreprods')
                        ->where('id', $temp_reprod_id)
                        ->where('id_finca', $id_finca)
                        ->get();     
                    # Cteniendo el valor de la temporada recuperamos el campo la fecha de cierre y el estatus

                    if ($statusTemp->count()>0) {
                        foreach ($statusTemp as $key ) {
                            $fechaDefCierre = $key->fecdefcierre;                
                        }
                    # Una vez encntrado la temporada de la serie, enviamos el mensaje si se cumple
                    # la condicion de fecha de cierre. 
                   /*
                    if ((is_null($fechaDefCierre))) {
                        #El mensaje esta serie está en una temporda activa
                        return back()->with('palpa', 'tempactiva');
                    }
                    */
                    }    
                }    
            }
        }                    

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
        /*
        $countpalps =  DB::table('sgpalps')
            ->where('fechr','=',$request->fecharegistro)
            ->where('id_finca','=', $id_finca)
            #->where('id_ciclo','=', $id_ciclo)
            ->count(); 
        */
        #hardcode    
        /*
        if ($diagnostico==1) {
            #en el caso de diagnosticar una preñez
            return back()->with('palp','prenez');
        } 
        */

        return back()->with('msj', 'Registro agregado satisfactoriamente');
    }

    public function editar_palpacion($id_finca, $id_serie, $id_palpacion)
    {           
        //dd($id_finca, $id, $id_ciclo, $id_serie, $id_celo); 
        Gate::authorize('haveaccess','palpacion_ft.editar');

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        #$temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        #$ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        $palpacion = \App\Models\sgpalp::findOrFail($id_palpacion);    

        $series = \App\Models\sganim::findOrFail($palpacion->id_serie);

        $raza = \App\Models\sgraza::findOrFail($series->idraza);

        $usuario = \App\Models\User::all();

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
        $status = 1; 

        $pajuela = \App\Models\sgpaju::where('cant', '>', 0)->get();


        $diagnostico = \App\Models\sgdiagnosticpalpaciones::all();

        $diagnosticopalpa =    DB::table('sgpalps')
            ->join('sgdiagnosticpalpaciones','sgdiagnosticpalpaciones.id_diagnostico','=','sgpalps.id_diagnostico')
            ->where('sgpalps.id','=',$id_palpacion)
            ->get();

        $patologia = \App\Models\sgpatologia::get();

        $fechaHoy = Carbon::now()->format('Y-m-d');    

        return view('reproduccionnatural.editar_palpacion', get_defined_vars());
    }

    public function update_palpacion(Request $request, $id_finca, $id_serie, $id_palpacion)
    {
        Gate::authorize('haveaccess','palpacion_ft.update');
        //return $request; 

        $request->validate([
        
             'fecharegistro'=> [
                 'required',
             ],
             'diagnostico'=> [
                 'required',
             ],
             'resp'=> [
                 'required',
             ],
         ]);    

        $estemporada = 0; //No Proviene de una Temporada la actualizacion  

        $palpacionUpdate = \App\Models\sgpalp::findOrFail($id_palpacion);

        $fecha= $palpacionUpdate->fechr;

        $palpacionUpdate->fechr = $request->fecharegistro;
        $palpacionUpdate->resp = $request->resp;
        $palpacionUpdate->eval = $request->eval;
        $palpacionUpdate->prcita = $request->prcita;
        $palpacionUpdate->id_diagnostico = $request->diagnostico;
        $palpacionUpdate->patologia = $request->patologia;
            
        $palpacionUpdate-> save(); 
        /*
        * Se cuentan la cantidad de servicios por la fecha de registro.
        */
        $countpalps =  DB::table('sgpalps')
            ->where('fechr','=',$fecha)
            ->where('id_finca','=', $id_finca)
           # ->where('id_ciclo','=', $id_ciclo)
            ->count(); 
        /*    
        $nropalpsantes = DB::table('sghistoricotemprepros')
            ->where('fecharegistro','=',$fecha)
            ->where('id_finca','=', $id_finca)
            #->where('id_ciclo','=', $id_ciclo)
            ->update(['nropalpa'=>$countpalps]);          
        */
        $countpalpsahora =  DB::table('sgpalps')
            ->where('fechr','=',$request->fecharegistro)
            ->where('id_finca','=', $id_finca)
            #->where('id_ciclo','=', $id_ciclo)
            ->count();                     
        /*    
        $nropalpaciones = DB::table('sghistoricotemprepros')
            ->where('fecharegistro','=',$request->fecharegistro)
            ->where('id_finca','=', $id_finca)
            #->where('id_ciclo','=', $id_ciclo)
            ->update(['nropalpa'=>$countpalpsahora]);
        */
            return back()->with('msj', 'Registro actualizado satisfactoriamente');
        }


    public function eliminar_palpacion($id_finca, $id_serie, $id_palpacion)
    {
        Gate::authorize('haveaccess','palpacion_ft.eliminar');
        
        $series = \App\Models\sganim::findOrFail($id_serie);

        $palpacionEliminar = \App\Models\sgpalp::findOrFail($id_palpacion);

        $fecha= $palpacionEliminar->fechr;     

        try {

            $palpacionEliminar->delete();

            /*
            * Se cuentan la cantidad de celos por la fecha de registro.
            */
            $countpalps =  DB::table('sgpalps')
                ->where('fechr','=',$fecha)
                ->where('id_finca','=', $id_finca)
                #->where('id_ciclo','=', $id_ciclo)
                ->count(); 
            /*    
            $nropalps = DB::table('sghistoricotemprepros')
                ->where('fecharegistro','=',$fecha)
                ->where('id_finca','=', $id_finca)
                #->where('id_ciclo','=', $id_ciclo)
                ->update(['nropalpa'=>$countpalps]);    
            */
            return back()->with('mensaje', 'ok');     

            }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
    }   


    /*
    *--> Controladores de Preñez
    */
    public function prenez(Request $request, $id_finca, $id_serie)
    {
        Gate::authorize('haveaccess','prenez_ft');
        #Se busca la finca por su id - Segun modelo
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

        #$temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        #$ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);
        
        $id_ciclo = null;

        $usuario = \App\Models\User::all();

        $series = \App\Models\sganim::findOrFail($id_serie);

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

        $raza = \App\Models\sgraza::findOrFail($series->idraza);

        $celos = \App\Models\sgcelo::where('id_serie','=',$id_serie)
            #->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)
            ->paginate(5);

        $parto = \App\Models\sgparto::where('id_serie','=',$id_serie)
            #->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)->get();

        $prenhez = \App\Models\sgprenhez::where('id_serie','=',$id_serie)
            #->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)->get();

        $prenhezHist = \App\Models\sgprenhez_historico::where('id_serie','=',$id_serie)
            #->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)->orderby('fregp','DESC')->paginate(5);    

            /*
            * Identificamos que la serie que se le intenta registrar la preñez no esta preñada
            */

            /*
            * Aqui actualizamos la Tipologia en caso de una preñez
            * ya que es un proceso que conlleva a eso.
            */
        #Buscamos la tipologia actual 
        $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$series->id_tipologia)->get();

        #Obtenemos todos parametros de la tipologia

        foreach ($tipoActual as $key ) {
            $tipologiaName = $key->nombre_tipologia;
            #$edad = $key->edad;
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

        $tipomonta = \App\Models\sgtipomonta::all();
        /*
        * Con el Valor de la feha del ultimo servicio se calcula la diferencia en días 
        * con Carbon y ver si es menor a 45 días.. 
        */
        $diasServicio = Carbon::parse($ultservicio)->diffInDays(Carbon::now());

    
        if (!($ultservicio==null) and $diasServicio<45) {
            $servicioActivo = 0;  # Todo a falso para que por default sea monta natural
        } else {
            $servicioActivo = 0;
        }
        
        /*
        * Con esto obtenermos el parametro tiempo de gestacion
        */
        $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $finca->id_finca)->get();
        
        if ($pR->count()>0){
            foreach ($pR as $key) {
                //$tgesta = Tiempo de Gestación (días)
                $tgesta = $key->tiempogestacion; 
            }
        } else {
            return back()->with('msj_p','pR');
        }
        
        /*
        * Aquí obtenemos el parametro tiempo de secado.
        */
        $pP = \App\Models\sgparametros_reproduccion_leche::where('id_finca', '=', $finca->id_finca)->get();
        
        if ($pP->count()>0){
            foreach ($pP as $key) {
                //$tgesta = Tiempo de Gestación (días)
                $tsecado = $key->diassecado; 
            }
        } else {
            return back()->with('msj_p','pP');
        }
        
    
        /* 
        * Para Crear una preñez, primero se verifica que la serie no tenga
        * Un Registro de preñez en curso con tiempo de gestación menor al 
        * Parametro Configurado
        */
        # Se valida en la vista el tiempo de gestación para poder enviar el mensaje de confirmación
        $buscaPrenez = \App\Models\sgprenhez::where('id_serie','=',$id_serie)
            ->where('id_finca','=',$id_finca)
            ->get();

        if ($buscaPrenez->count()>0) {
            
            foreach ($buscaPrenez as $key ) {
                $fep        = $key->fepre;
                $idprenez   = (int) $key->id; 
                $preconcluida = $key->pre_culminada;  
                $fregprenez = $key->fregp; 
            }   
            # Si exite calculamos los días transcurridos de gestación.
            
            $tgc = Carbon::parse($request->fecharegistro)->diffInDays($fep);//Tiempo de Gestación Trasncurridos

        } else {
            $tgc = null; 
            $preconcluida = null; #Cuando se registra una preñez va por default null
            $fregprenez = null; # Aqui se determina que si no existe no hay fecha registro 
        }
     
        $fechaHoy = Carbon::now()->format('Y-m-d');
        return view('reproduccionnatural.formulario_prenez', get_defined_vars());
    }

 
    public function crear_prenez(Request $request, $id_finca, $id_serie)
    {
        
        Gate::authorize('haveaccess','prenez_ft.crear');
      
        # Variable de Tiempo para dejar registro de Updated_at y Created_at
        $timesTamps = Carbon::now()->toDateTimeString();

        # Obtenemos el modelo de Finca.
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

        # Validamos que los campos no se envíen en Null o Vacíos 
        # Aqui se comprueba el tipo de métodos para asi validar los campos
        if ($request->metodo_prenez == 1) {
            # Viene del método inseminación artificial/ Monta Controlada 
                $request->validate([
                    'diaprenez'=> [
                        'required',
                    ],
                    'fecharegistro'=> [
                        'required',
                    ],
                ]);           
        } else {
            # Viene del méodo Monta Libre
            $request->validate([
                'mesesprenez'=> [
                    'required',
                ],
                'fecharegistro'=> [
                    'required',
                ],
            ]);
   
        }
       
        # Datos del request
        # Fecha de Registro dado por el usuario
        $fechaRegistro = $request->fecharegistro;

        # Tiempo de Gestacion o Prenez dada por el Medico Vet.
        $tiempPrenezDado = (is_null($request->diaprenez)) ? $request->mesesprenez * 30 : $request->diaprenez ;

        # Obtenemos el metodo de Monta (Artificial | Natural)
        $tipoMonta  = \App\Models\sgtipomonta::findOrFail($request->metodo_prenez);
        $metodo     = $tipoMonta->nombre; 

        # Obtenemos el modelo Serie. 
        $series     = \App\Models\sganim::findOrFail($id_serie);
              
        #Con esto obtenermos el parametro tiempo de gestacion        
        $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $id_finca)->get();

        foreach ($pR as $key) {
            # Tiempo de Gestacion (Variable de Control)
           $tgesta        = $key->tiempogestacion;
           # Tiempo Limite para la gestacion es decir, tiempo que el vientre 
           # para que el vientre para.
           $tiempoLimit   = $key->tiempolimite;

           # Tiempo de Holgura, valor para generar +- para los tiempos de partos. 
           $tiempoHolgura = $key->tiempoholgura;
        }

        # Inicializacion de Variables|
        $toropaj        = null; 
        $torotemp       = null;
        $nomi           = null; 
        $data           = null;
        $id_ciclo       = null;  
        $loteMonta_id   = null;
        $tempid         = null;
        $fechaServicio  = null;
        $pre_culminada  = null; # Aseguramos que la preñez se crea con estatus activa
        $tiempoServicio = -1; #hardcode para que pase a false y no cumpla con la condicion
        $tiempoServ     = null;
        $difServPre     = null;    

        # Con el tiempo de Prenez dado por el Medico Vet. Calculamos el Tiempo estimado de Prenez del vientre
        $tiempoEstPrenez  = Carbon::parse($request->fecharegistro)->subDays($tiempPrenezDado)->format('Y-m-d') ;

        # Identificamos ID de la Serie
        $series_id = $series->id; 
       
        # Calcula el tiempo limite de Holgura para minimizar el error de prediccion dada por el palpador
        $limTiempoHolgura = Carbon::parse($request->festipre)->diffInDays($request->fecharegistro) + $tiempoHolgura;

   

        # 0. Obtenemos los lotes en las que estuvo el vientre en la  monta
        $loteMonta = DB::table('sgmontas')
            ->where([
                    ['id_serie',$series->id],
                    ['finim','<=',$tiempoEstPrenez],
                    ['ffinm','>=',$tiempoEstPrenez]
                    ])
            ->pluck('id_lotemonta')->toArray();
                                         
        # Ubicamos la Monta mas Cercana a la fecha Estimada de Prenez y los diferentes Lotes de Montas.
        $montaMasCercano = DB::table('sgmontas')
            ->select('sgmontas.fecreg','sgmontas.fecfinrepaso','sglotemontas.id_lotemonta','tempid',DB::raw("ABS(DATEDIFF(sgmontas.fecreg, '$tiempoEstPrenez'))  as countAbsMonta"), 'sgmontas.id','sgtempreprods.id as idTemp','sgtempreprods.nombre','sgciclos.id_ciclo','sgciclos.ciclo','sgciclos.tipomonta','sglotemontas.nombre_lote')
           
            ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
            ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
            ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
           
            #->where([['sgmontas.fecfinrepaso','!=',null]])
                
            ->whereIn('sgmontas.id_lotemonta',$loteMonta)        
            ->orderByRaw("ABS(DATEDIFF(fecreg, '$tiempoEstPrenez'))")
            ->first();

        $montaMasCercanoFinRepaso = DB::table('sgmontas')
            ->select('sgmontas.fecreg','sgmontas.fecfinrepaso','sglotemontas.id_lotemonta','tempid',DB::raw("ABS(DATEDIFF(sgmontas.fecfinrepaso, '$tiempoEstPrenez'))  as countAbsMonta"), 'sgmontas.id','sgtempreprods.id as idTemp','sgtempreprods.nombre','sgciclos.id_ciclo','sgciclos.ciclo','sgciclos.tipomonta','sglotemontas.nombre_lote')
           
            ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
            ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
            ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
           
            ->where([['sgmontas.fecfinrepaso','!=',null]])
                
            ->whereIn('sgmontas.id_lotemonta',$loteMonta)        
            ->orderByRaw("ABS(DATEDIFF(fecfinrepaso, '$tiempoEstPrenez'))")
            ->first();

        # Buscamos el ultimo servicio
        $ultimoServicioMasCercano = DB::table('sgservs')
            ->select('fecha','paju', 'toro','nomi','estemporada','tempid',DB::raw("ABS(DATEDIFF(fecha, '$tiempoEstPrenez'))  as countAbsServicio"),'id_ciclo')
            ->where([
                    ['id_serie',$series->id],
                #    ['id_ciclo',$cicloId],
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
           
            # Información proviene de una monta
            # Obtenemos el Ciclo, Id de Temporada y el Ide del Lote.
            # $id_ciclo        = $retValMonta->id_ciclo;
            # $tempid          = $retValMonta->idTemp; 
            # $loteMonta_id    = $retValMonta->id_lotemonta;  

          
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
             
            # Despues de Comprobar la información de Monta indicamos que es un registro de temporada
            $estemporada    = 1; 
            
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
        }else{
            
            if ( !is_null($ultimoServicioMasCercano) && ($ultimoServicioMasCercano->countAbsServicio<=$tiempoLimit) && ($ultimoServicioMasCercano->countAbsServicio<=$limTiempoHolgura) && ($difServPre>=0) && ($difServPre <= $tiempoHolgura)) {
                #Si existe un servicio obtenemos la fecha de servicios
                  
                $fechaServicio  = $ultimoServicioMasCercano->fecha;
                $toropaj        = $ultimoServicioMasCercano->paju;
                $nomi           = $ultimoServicioMasCercano->nomi;

                #Calculamos con la fecha y dia la diferencia
                $diaActual  = $request->fecharegistro; 
                #1.- Aqui obtenemos la comparación de la fecha del ultimo servicio. 
                $tiempoServicio = Carbon::parse($fechaServicio)->diffInDays($diaActual);                    
            }
            # Aca se valida que el registro no es de temporada
            $estemporada    = 0; 
        }
        
        $buscaPrenez = \App\Models\sgprenhez::where('id_serie','=',$id_serie)
            ->where('id_finca','=',$id_finca)
            ->get();

        foreach ($buscaPrenez as $key ) {
            $fep        = $key->fepre;
            $idprenez   = (int) $key->id; 
            $culmino    = $key->pre_culminada;
        }   

        # Si existe la preñez       
        if ($buscaPrenez->count()>0) {
                # Si exite calculamos los días transcurridos de gestación.
                $tgc = Carbon::parse($request->fecharegistro)->diffInDays($fep);//Tiempo de Gestación Trasncurridos
                
                # $tgesta = parametro variable de control
                if ( ($tgc < $tgesta && $culmino==0) || ($tgc > $tgesta && $culmino==1) || ($tgc > $tgesta && $culmino==0)  ) {
                    
                    # Identifica si el registro proviene de una temporada
                    # 0 = Registro no es de temporada / 1 = Registro es de una temporada
                    
                    # ->| Se registran las nuevas preñez (Actualiza el campo)
                    try{
                        
                        $updatePrenez = DB::table('sgprenhezs')
                          ->where('id','=',$idprenez)
                          ->update(['fecap'         =>$request->faproparto,
                                    'fecas'         =>$request->faprosecado,
                                    'fecser'        =>$request->fecus,
                                    'toropaj'       =>$toropaj,
                                    'nomi'          =>$nomi,
                                    'torotemp'      =>$torotemp,
                                    'fregp'         =>$request->fecharegistro,
                                    'intdiaabi'     =>$request->ida,
                                    'intestpar'     =>$request->ier,
                                    'pesopre'       =>$request->pesoactual,
                                    'mesespre'      =>$request->mesesprenez,
                                    'dias_prenez'   =>$request->diaprenez,
                                    'metodo'        =>$metodo,
                                    'tempid'        =>$tempid,
                                    'pre_culminada' =>$pre_culminada,
                                    'razon'         =>null,    
                                    'fepre'      =>$request->festipre,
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
                        $prenezHistorial->metodo        = $metodo;
                        $prenezHistorial->fepre         = $request->festipre;

                        $prenezHistorial->id_ciclo = $id_ciclo;
                        $prenezHistorial->id_finca = $id_finca;
                        $prenezHistorial->pre_culminada = $pre_culminada;
                        $prenezHistorial->estemporada   = $estemporada;
                        $prenezHistorial->tempid        = $tempid;

                    $prenezHistorial-> save(); 

                    # Se cuentan la cantidad de prenez que se registran a la fecha por la fecha de registro.
                    
                    $countprenez =  DB::table('sgprenhez_historicos')
                        ->where([
                                ['fregp','=',$request->fecharegistro],
                                ['id_finca','=', $id_finca],
                                ])
                        ->count(); 
                    }

        }else{
            
                # ->| Se crean los registros de Prenez
                $prenezNueva = new \App\Models\sgprenhez;

                    $prenezNueva->id_serie  = $id_serie;
                    $prenezNueva->serie     = $request->serie;
                    $prenezNueva->fecap     = $request->faproparto;
                    $prenezNueva->fecas     = $request->faprosecado;
                    $prenezNueva->fecser    = $request->fecus;

                    $prenezNueva->toropaj   = $toropaj;
                    $prenezNueva->nomi      = $nomi;
                    $prenezNueva->torotemp  = $torotemp;

                    $prenezNueva->fregp         = $request->fecharegistro;
                    $prenezNueva->intdiaabi     = $request->ida;
                    $prenezNueva->intestpar     = $request->ier;
                    $prenezNueva->pesopre       = $request->pesoactual;
                    $prenezNueva->dias_prenez   = $request->diaprenez;
                    $prenezNueva->mesespre      = $request->mesesprenez;
                    $prenezNueva->metodo        = $metodo;
                    $prenezNueva->fepre         = $request->festipre;

                    $prenezNueva->id_ciclo      = $id_ciclo;
                    $prenezNueva->id_finca      = $id_finca;
                    $prenezNueva->pre_culminada = $pre_culminada;
                    $prenezNueva->tempid        = $tempid;
                    $prenezNueva->estemporada   = $estemporada;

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
                    $prenezHistorial->metodo        = $metodo;
                    $prenezHistorial->fepre         = $request->festipre;

                    $prenezHistorial->id_ciclo      = $id_ciclo;
                    $prenezHistorial->id_finca      = $id_finca;

                    $prenezHistorial->estemporada   = $estemporada;
                    $prenezHistorial->pre_culminada = $pre_culminada;
                    $prenezHistorial->tempid        = $tempid;

                $prenezHistorial-> save(); 

        }

        # Aqui actualizamos la Tipologia en caso de una preñez
        # ya que es un proceso que conlleva a eso.
                    
                    
        #Buscamos la tipologia actual 
        $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$series->id_tipologia)->get();

        #Obtenemos todos parametros de la tipologia actual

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
                $prenada        = $key->prenada;
                $parida         = $key->parida;
                $tienecria      = $key->tienecria;
                $criaviva       = $key->criaviva;
                $ordenho        = $key->ordenho;
                $detectacelo    = $key->detectacelo;
            }   

            $idTipologiaNueva   = $idtipo;
            $nuevaTipologiaName = $tipologiaName; 
            # Actualizamos a tabla mvmadres   
            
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
                                 'updated_at'   =>$timesTamps]); 

                   }catch (\Illuminate\Database\QueryException $e){

                    return back()->with('mensaje', 'info');
                }       
            } else {

                $mvMadreNueva = new \App\Models\sgmvmadre;

                    $mvMadreNueva->id_serie     = $id_serie;    
                    $mvMadreNueva->codmadre     = $series->serie;
                    $mvMadreNueva->fnac         = $series->fnac;
                    $mvMadreNueva->tipologia    = $nuevaTipologiaName;
                    $mvMadreNueva->id_tipologia = $idTipologiaNueva;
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
            # FIN mvmadres

            # Actualizamos la tabla sgmv1

            $casoP = "PREÑ"; //hardcode
            $mv1Nueva = new \App\Models\sgmv1;

                $mv1Nueva->id_serie     = $id_serie;
                $mv1Nueva->codmadre     = $series->serie;
                $mv1Nueva->serie_hijo   = null;
                $mv1Nueva->caso         = $casoP;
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
                          'id_tipologia'    =>$idTipologiaNueva,
                          'tipoanterior'    =>$tipoAnterior,
                          'prenada'     =>$prenada,
                          'parida'      =>$parida,
                          'tienecria'   =>$tienecria,
                          'criaviva'    =>$criaviva,
                          'ordenho'     =>$ordenho,
                          'detectacelo' =>$detectacelo,
                          'updated_at'  =>$timesTamps ]);                         

            return back()->with('msj', 'Registro agregado satisfactoriamente');

    }
    

    public function editar_prenez($id_finca, $id_serie, $id_prenez)
    {
        Gate::authorize('haveaccess','prenez_ft.editar');
        //Se busca la finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        #$temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        #$ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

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
            #->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)
            ->paginate(5);

        $parto = \App\Models\sgparto::where('id_serie','=',$id_serie)
            #->where('id_ciclo','=',$id_ciclo)
            ->where('id_finca','=',$id_finca)->get();
    
        $prenhez = \App\Models\sgprenhez::findOrFail($id_prenez);

        $metodo = DB::table('sgtipomontas')
            ->where('nombre','=',$prenhez->metodo)
            ->get();
            
        foreach ($metodo as $key) {
            $idtipomonta = $key->id;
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
        #$tm = Carbon::parse($ciclo->fechainicialciclo)->diffInDays($ciclo->fechafinalciclo);    
            
        /*
        * Con el Valor de la feha del ultimo servicio se calcula la diferencia en días 
        * con Carbon y ver si es menor al tiempo de monta.. 
        */
        $diasServicio = Carbon::parse($ultservicio)->diffInDays(Carbon::now());

        if (!($ultservicio==null) and $diasServicio<21) {
            $servicioActivo = 1;
        } else { 
            $servicioActivo = 0;
        }
        
        $fechaHoy = Carbon::now()->format('Y-m-d');

        return view('reproduccionnatural.editar_prenez',get_defined_vars());
    }

    public function update_prenez(Request $request, $id_finca, $id_serie, $id_prenez)
    {
     

        Gate::authorize('haveaccess','prenez_ft.update');
        #$ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        $timesTamps = Carbon::now()->toDateTimeString();

        $id_ciclo = null;

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $tipomonta = \App\Models\sgtipomonta::findOrFail($request->metodo_prenez);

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
        /*
        * Aquí consultamos el último servicio realizado para la serie
        * Consultada.
        */
        $ultimoservicio = DB::table('sgservs')
                ->select(DB::raw('MAX(fecha) as ultservicio'))
                ->where('serie', '=', $series->serie)
                ->where('id_finca','=',$id_finca)
                ->get();

                /*
                *->| Comprueba el ultimo servicio 
                */
                foreach ($ultimoservicio as $key) {
                  $fechaultimoservicio = $key->ultservicio;
              } 
                /*
                * Aquí hacemos la consulta eloquent donde obtendremos el JSON de la tabla basado en el criterio de consulta anterior
                */  
            $servicio = DB::table('sgservs')
                 ->where('serie', '=', $series->serie)
                 ->where('fecha', '=', $fechaultimoservicio)
                 ->where('id_finca','=',$id_finca)
                 ->get();

            /*
            *-|> Fin de Consulta de Servicio
            */  
             /*
            * Con esto obtenermos el parametro tiempo de gestacion
            */
            $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $id_finca)->get();

            foreach ($pR as $key) {
               $tgesta      = $key->tiempogestacion; 
               $tiempoLimit = $key->tiempolimite;
               $tiempoHolgura   = $key->tiempoholgura;
            }

            $metodo = $tipomonta->nombre;
            $estemporada    = 0; 
            $toropaj        = null;
            $torotemp       = null;
            $nomi           = null; 
            $data           = null;


            if ($request->metodo_prenez == 1) {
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

            /*
            * Identifica si el registro proviene de una temporada
            * 0 = Registro no es de temporada / 1 = Registro es de una temporada
            */
           
            $tiempoEstPrenez = $request->festipre; 
            
            $limTiempoHolgura = Carbon::parse($request->festipre)->diffInDays($request->fecharegistro) + $tiempoHolgura;

            # Luego validamos directamente si  posee un servicio con la fecha Real de Prenez
            $servicioMasCercano = DB::table('sgservs')
                                ->select('fecha','paju', 'toro','nomi','estemporada', DB::raw("ABS(DATEDIFF(fecha, '$tiempoEstPrenez'))  as countAbsServicio"))
                                ->where([
                                        ['id_serie',$series->id],
                                      #  ['id_finca',$id_finca],
                                        ])
                                ->orderByRaw("ABS(DATEDIFF(fecha, '$tiempoEstPrenez'))")
                                ->first();  
            $loteMonta = DB::table('sgmontas')
                    ->where([
                            ['id_serie',$series->id],
                            ])
                    ->pluck('id_lotemonta')->toArray();
                    


            # Ubicamos la Monta mas Cercana a la fecha.
            $montaMasCercano = DB::table('sgmontas')
                                ->select('fecfinrepaso','id_lotemonta',DB::raw("ABS(DATEDIFF(fecfinrepaso, '$tiempoEstPrenez'))  as countAbsMonta"))
                                /*
                                ->where([
                                        ['id_serie',$series->id],
                                        ])
                                */
                                ->where([['fecfinrepaso','!=',null]])
                                    
                                ->whereIn('id_lotemonta',$loteMonta)          
                                ->orderByRaw("ABS(DATEDIFF(fecfinrepaso, '$tiempoEstPrenez'))")
                                ->first();
            

            # Ubicamos la Monta mas Cercana a la fecha.
            $montaMasCercanoIni = DB::table('sgmontas')
                            ->select('fecreg','id_lotemonta',DB::raw("ABS(DATEDIFF(fecreg, '$tiempoEstPrenez'))  as countAbsMonta"))
                            ->where([
                                    ['id_serie',$series->id],
                                    ])
                            ->orderByRaw("ABS(DATEDIFF(fecreg, '$tiempoEstPrenez'))")
                            ->first();   


                              
            # Validamos los tiempos entre las fechas para ver cual es la mas aproximada entre las cercanas.                                                    
            if(!is_null($servicioMasCercano) && !is_null($montaMasCercano) && ($montaMasCercanoIni) && ($servicioMasCercano->countAbsServicio<$montaMasCercano->countAbsMonta) && ($servicioMasCercano->countAbsServicio<=$tiempoLimit) && ($servicioMasCercano->countAbsServicio<=$limTiempoHolgura) && ($servicioMasCercano->countAbsServicio<$montaMasCercanoIni->countAbsMonta) ){
                
                $toropaj     = $servicioMasCercano->paju;
                $nomi        = $servicioMasCercano->nomi;
                $estemporada = $servicioMasCercano->estemporada; 
                # Si no existe un servicio con esa fecha aproiximada buscamos en que lugar de la monta estuvo
                
            } else {
                # Si existe en una monta, se actualiza la variable estemporada
                $estemporada = 1;

                if(!is_null($montaMasCercano) && ($montaMasCercano->countAbsMonta<=$tiempoLimit) && ($montaMasCercano->countAbsMonta<=$limTiempoHolgura) && ($montaMasCercano->countAbsMonta<$montaMasCercanoIni->countAbsMonta) ){
            
                    $loteMontaId = $montaMasCercano->id_lotemonta;
                    
                    $loteMonta = DB::table('sgmontas')
                        ->select('sgmontas.id_serie','sgmontas.id_lotemonta','sganims.sexo','sgmontas.serie')                
                        ->join('sganims','sganims.id','=','sgmontas.id_serie')
                        ->where([
                                ['sgmontas.id_lotemonta',$loteMontaId],
                                ['sganims.sexo',1],
                                ])
                        ->get();

                    # Si existen macho (s)   
                    if ($loteMonta->count()>0) {
                        
                        $machosMonta = $loteMonta->pluck('serie')->toArray();
                        $contMacho = count($machosMonta);

                        if ($contMacho==1) {    
                            $torotemp = implode(",", $machosMonta);
                        }else{
                            $data = implode(",", $machosMonta);
                        }
                    }
                }

                # Compara a la Fecha inicio de Registro
                if(!is_null($montaMasCercanoIni) && ($montaMasCercanoIni->countAbsMonta<=$tiempoLimit) && ($montaMasCercanoIni->countAbsMonta<=$limTiempoHolgura) && ($montaMasCercanoIni->countAbsMonta<$montaMasCercano->countAbsMonta) ){
            
                    $loteMontaId = $montaMasCercanoIni->id_lotemonta;
                    
                    $loteMonta = DB::table('sgmontas')
                        ->select('sgmontas.id_serie','sgmontas.id_lotemonta','sganims.sexo','sgmontas.serie')                
                        ->join('sganims','sganims.id','=','sgmontas.id_serie')
                        ->where([
                                ['sgmontas.id_lotemonta',$loteMontaId],
                                ['sganims.sexo',1],
                                ])
                        ->get();

                    # Si existen macho (s)   
                    if ($loteMonta->count()>0) {
                        
                        $machosMonta = $loteMonta->pluck('serie')->toArray();
                        $contMacho = count($machosMonta);

                        if ($contMacho==1) {    
                            $toroTemporada = implode(",", $machosMonta);
                        }else{
                            $data = implode(",", $machosMonta);
                        }
                    }
                }
            }


            #Ahora validamos; Si la preñez es no culminada, Guardamos en PNC
            # La Información de Preñez no Culminada.
            $fechaHoy   = Carbon::now()->format('Y-m-d');
            $causa      = "Desconocida";
            $diaprenez  = (is_null($request->mesesprenez)) ? $request->diaprenez: $request->mesesprenez*30; # Aqui los meses lo llevamos a días.
            
            
            if (!is_null($request->pre_culminada) && $request->pre_culminada==0 && is_null($request->fechculm)) {
               
                return back()->with('gestacionnc','sinfecha');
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
            
           # $observacion = "Preñez no concluida, registro automático de preñez"; 
            $razon = null;

            if (!is_null($request->pre_culminada) and ($request->pre_culminada==0) ) {
                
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
                    ->update([
                            'pre_culminada' => $request->pre_culminada,
                            'razon'         => $razon,
                            'fechculm'        =>$request->fechculm,  
                            'updated_at'    => $timesTamps
                            ]);                      
            }
            
            # ->| 
                        
            $prenezUpdate = \App\Models\sgprenhez::findOrFail($id_prenez);

                # Aquí almacenamos la fecha de Registro de Preñez
                $fechaRegistroPrenez = $prenezUpdate->fregp;

                $prenezUpdate->fecap = $request->faproparto;
                $prenezUpdate->fecas = $request->faprosecado;
                $prenezUpdate->fecser = $request->fecus;

                $prenezUpdate->toropaj = $toropaj;
                $prenezUpdate->nomi = $nomi;
                $prenezUpdate->torotemp = $torotemp;

                $prenezUpdate->fregp = $request->fecharegistro;
                $prenezUpdate->intdiaabi = $request->ida;
                $prenezUpdate->intestpar = $request->ier;
                $prenezUpdate->pesopre = $request->pesoactual;
                $prenezUpdate->dias_prenez = $request->diaprenez;
                $prenezUpdate->mesespre = $request->mesesprenez;
                $prenezUpdate->metodo = $metodo;
                $prenezUpdate->fepre = $request->festipre;

                $prenezUpdate->pre_culminada = $request->pre_culminada;
                
                $prenezUpdate->id_ciclo = $id_ciclo;
                $prenezUpdate->id_finca = $id_finca;

                $prenezUpdate->estemporada = $estemporada;

            $prenezUpdate-> save(); 
                
            $historias = 0;

            $updateHistoriaPrenez = DB::table('sgprenhez_historicos')
                        ->where('id_serie','=', $id_serie)
                        ->where('fregp','=',$fechaRegistroPrenez)
                        ->update(['fecap'       =>$request->faproparto,
                                  'fecas'       =>$request->faprosecado,
                                  'fecser'      =>$request->fecus,
                                  'toropaj'     =>$toropaj,
                                  'nomi'        =>$nomi,
                                  'torotemp'    =>$torotemp,
                                  'fregp'       =>$request->fecharegistro,
                                  'intdiaabi'   =>$request->ida,
                                  'intestpar'   =>$request->ier,
                                  'pesopre'     =>$request->pesoactual,
                                  'mesespre'    =>$request->mesesprenez,
                                  'dias_prenez' =>$request->diaprenez,
                                  'metodo'      =>$metodo, 
                                  'razon'       =>$razon, 
                                  'fechculm'    =>$request->fechculm,     
                                  'fepre'       =>$request->festipre,
                                  'pre_culminada'=>$request->pre_culminada,
                                  'updated_at'  =>$timesTamps]); 
                        
            $countprenez =  DB::table('sgprenhez_historicos')
                       ->where('fregp','=',$fechaRegistroPrenez)
                       ->where('id_finca','=', $id_finca)
                       #->where('id_ciclo','=', $id_ciclo)
                       ->count(); 

            $countprenezahora =  DB::table('sgprenhez_historicos')
                       ->where('fregp','=',$request->fecharegistro)
                       ->where('id_finca','=', $id_finca)
                       ->count();                        
            
            # Actualiza el campo fecha del última preñez. 
            $ultimaPrenez = DB::table('sganims')
                ->where('id','=',$request->idserie)
                ->where('id_finca','=', $id_finca)
                ->update(['fecupre'=>$request->fecharegistro,
                          'updated_at'=>$timesTamps ]); 

            #Se actualizara la tipologia siempre y cuando el se trate de una preñez culminada    
            if (! is_null($request->pre_culminada) and !($request->pre_culminada) ) {
             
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
                    ->where('id',$id_serie)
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
                              'updated_at'  =>$timesTamps ]);   
            }    
                    
            return back()->with('msj', 'Registro agregado satisfactoriamente');     
    }

    public function eliminar_prenez($id_finca, $id_serie, $id_prenez)
    {
       
        Gate::authorize('haveaccess','prenez_ft.eliminar');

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

        $prenezEliminar = \App\Models\sgprenhez::findOrFail($id_prenez);

        $fechaRegistroPrenez = $prenezEliminar->fregp;

        #Con los datos de la serie, buscamos la Tipologia Anterior     
        $tipoAnterior = $series->tipoanterior; 

        #Ubicamos sus parametros
        $tipologia = DB::table('sgtipologias')
            ->where('id_especie','=',$especie_finca)
            ->where('nombre_tipologia','=',$tipoAnterior)
            ->get();

        try {
            
            # Se elimina la preñez
            $prenezEliminar->delete();
            
            # Se elimina el historico de preñez
            $prenezHistoricoEliminar = DB::table('sgprenhez_historicos')
                ->where('id_serie','=',$id_serie)
                ->where('fregp','=',$prenezEliminar->fregp)
                ->delete();

            #Esta elimina si la preñez tiene estatus 0 = No Culminada    
            if (!($prenezEliminar->pre_culminada)) {
                # Eliminamos la preñez no concluida     
                $prenezNoConcluida = DB::table('sgpartosncs')
                    ->where('id_serie','=',$id_serie)
                    ->where('fecregistro','=',$prenezEliminar->fregp)
                    ->delete();
            }    
            
            # Se cuentan la cantidad de preñez por la fecha de registro.
            $countprenez =  DB::table('sgprenhez_historicos')
                 ->where('fregp','=',$fechaRegistroPrenez)
                 ->where('id_finca','=', $id_finca)
                 #->where('id_ciclo','=', $id_ciclo)
                 ->count();                         
        
            # Recalcular el numero de preñez y actualizar en la tabla sganim
    
            $ultimafechaprenez = DB::table('sgprenhez_historicos')
                ->select(DB::raw('MAX(fepre) as ultprenez'))
                ->where('serie', '=', $series->serie)
                ->where('id_finca','=',$id_finca)
                ->get();
        
            #->| Comprueba la ultimo preñez y actualiza el campo Fecha ultima preñez en la tabla sganims.  
          
            foreach ($ultimafechaprenez as $key) {
                $ultprenez = $key->ultprenez;
            }  

            if ($tipologia->count()>0) {
                    #Existe la tipologia
                    foreach ($tipologia as $key ) {
                        $idtipo       = $key->id_tipologia;
                        $prenada      = $key->prenada;
                        $parida       = $key->parida;
                        $tienecria    = $key->tienecria;
                        $criaviva     = $key->criaviva;
                        $ordenho      = $key->ordenho;
                        $detectacelo  = $key->detectacelo;
                    }
            } 
        
            # Actualizamos la tipologia si pre_conlcuida es diferente de 0 y de 1
            # Es decir se trata de una preñez activa.
            if (is_null($prenezEliminar->pre_culminada)) {
                # Actualizamos la tabla sganims y los parametros tipologicos.
                $ultimovezprenada = DB::table('sganims')
                    ->where('id','=',$id_serie)
                    ->where('id_finca','=', $id_finca)
                    ->update(['fecupre'=>$ultprenez,
                             'id_tipologia'=>$idtipo,
                             'tipo'=>$tipoAnterior,
                             'tipoanterior'=>null,
                             'prenada'=>$prenada,
                             'parida'=>$parida,
                             'tienecria'=>$tienecria,
                             'criaviva'=>$criaviva,
                             'ordenho'=>$ordenho,
                             'detectacelo'=>$detectacelo,
                             'updated_at' =>$timesTamps]);
            }
            
            return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
    }

    # Es enviado desde el modal de sweetAlert2, con Ajax
    public function prenez_automatic (Request $request, $id_finca, $id_serie)
    {
         
        Gate::authorize('haveaccess','prenez_ft.crear');

        $timesTamps = Carbon::now()->toDateTimeString();

        #Obtenemos el modelo de la serie, tabla Sganims
        $series = \App\Models\sganim::findOrFail($id_serie);

        # Buscamos el metodo 
        $metodo = \App\Models\sgtipomonta::findOrFail($request->metodo);
        
        #Aqui obtenemos la preñez actual para inserta los registros en sgpartonc        
        

        #Ahora validamos; Si la preñez es no culminada, Guardamos en PNC
        # La Información de Preñez no Culminada.
        $fechaHoy   = Carbon::now()->format('Y-m-d');
        
        $causa      = "Desconocida";
        $diaprenez  = (is_null($request->mesesprenez_a)) ? $request->dias_prenez_a: $request->mesesprenez_a*30; # Aqui los meses lo llevamos a días.

        $estemporada = 0; # Es un registro que no proviene de temporada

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
        
        $observacion = "Preñez no concluida, registro automático de preñez"; 
        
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
            $prenezNoCulminada->id_finca    = $id_finca;

        $prenezNoCulminada->save();
        
        #2.- Update tabla sgprenhez_historicos 
        $pre_culminada = 0; # Aqui se afirma que la preñez actual se  trata de una preñez No Concluida
        
        $updatePrenezHist = DB::table('sgprenhez_historicos')
                ->where([
                        ['id_serie','=', $id_serie],
                        ['fregp','=',$request->fecharegistro_a],
                        ])
                ->update(['pre_culminada'=>$pre_culminada,
                          'razon'        =>'NC',  
                          'updated_at'  =>$timesTamps]); 
        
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
                      'updated_at'  =>$timesTamps]); 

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
                      'razon'       =>null,
                      'pre_culminada' =>$pre_culminada,
                      'estemporada'   =>$estemporada,
                      'updated_at'    =>$timesTamps]);     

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
            $prenezHistorial->razon         = null;
            $prenezHistorial->fepre         = $request->festipre;

            #$prenezHistorial->id_ciclo = $id_ciclo;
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
                      'updated_at'  =>$timesTamps]);         

        # 6.- Insert en la tabla sgmv1
        $casoP = "PREÑ"; //hardcode
        
        $mv1Nueva = new \App\Models\sgmv1;

            $mv1Nueva->id_serie     = $id_serie;
            $mv1Nueva->codmadre     = $series->serie;
            $mv1Nueva->serie_hijo   = null;
            $mv1Nueva->caso         = $casoP;
            $mv1Nueva->id_finca     = $id_finca;                        

        $mv1Nueva->save();  

        # 7.- Actualizamos la tabla sganim
        $ultimaPrenez = DB::table('sganims')
                        ->where([
                                ['id','=',$id_serie],
                                ['id_finca','=', $id_finca],
                                ])
                        ->update(['fecupre' =>$request->fecharegistro,
                                  'edad'    =>$request->edad,
                                  'updated_at'=>$timesTamps]);                         

        return back()->with('msj', 'Registro agregado satisfactoriamente');      
    }


    public function parto(Request $request, $id_finca, $id_serie)
    {
        Gate::authorize('haveaccess','parto_ft');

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


        $id_ciclo = null; 
        $estemporada = 0; # Se trata de un parto no temporada. (va a un capo oculto)
        $id = null; # Id temporada. 
         
        $tipologia = \App\Models\sgtipologia::where([
                                                    ['id_especie',$especie_finca],
                                                    ])->get();
        # Calculamos los valores min, promedios y max del peso de la tipologia para ambos sexo    
        $pMin = $tipologia->min('peso');
        $pPro = $tipologia->avg('peso');
        $pMax = $tipologia->max('peso');

        $usuario    = \App\Models\User::all();
        $tipomonta  = \App\Models\sgtipomonta::all();
        $series     = \App\Models\sganim::findOrFail($id_serie);
        $condicorpo = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

        $condiCorpoCria     = \App\Models\sgcondicioncorporal::all();
        $loteEstrategico    = \App\Models\sglote::where('id_finca', '=', $id_finca)
                ->where('tipo', '=', "Estrategico")
                ->get();

        $year = Carbon::parse($series->fnac)->diffInYears(Carbon::now());
        $dt = $year*12;
        $months = Carbon::parse($series->fnac)->diffInMonths(Carbon::now()) - $dt;
        $edad = $year."-".$months;
            
        $causamuerte    = \App\Models\sgcausamuerte::all(); 
        $raza           = \App\Models\sgraza::findOrFail($series->idraza);
        $razacria       = \App\Models\sgraza::all(); 

        $celos      = \App\Models\sgcelo::where('id_serie','=',$id_serie)
            ->where('id_finca','=',$id_finca)
            ->paginate(5);

        $parto      = \App\Models\sgparto::where('id_serie','=',$id_serie)
            ->where('id_finca','=',$id_finca)->orderby('fecpar', 'DESC')->paginate(7);

        $colorpelaje = \App\Models\colorescampo::get();    
        
        # Buscar la informacion de preñez. 
        $ultimaprenez = DB::table('sgprenhezs')  
            ->select(DB::raw('MAX(fepre) as ultprenez'))
            ->where([
                    ['id_serie', '=', $series->id],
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
          
        $servicioReciente = DB::table('sgservs')  
            ->select(DB::raw('MAX(fecha) as ultservicio'))
            ->where([
                    ['id_serie', '=', $series->id],
                    ['id_finca','=',$id_finca],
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
        
        # Con esto obtenermos el parametro tiempo de gestacion
        
        $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $finca->id_finca)->get();
        
        if($pR->count()>0){
            foreach ($pR as $key) {
                $tgesta              = $key->tiempogestacion; 
                $diasAproxPartoIni   = $key->dapi;
                $diasAproxPartoFin   = $key->dapf;
            }
        } else {
            return back()->with('msj_p','pR');
        }
        

        # Aquí obtenemos el parametro tiempo de secado.
        $pP = \App\Models\sgparametros_reproduccion_leche::where('id_finca', '=', $finca->id_finca)->get();
                
        if($pP->count()>0){
            foreach ($pP as $key) {
                $tsecado    = $key->diassecado; 
            }
        } else {
            return back()->with('msj_p','pP');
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
            $pre_culminada = -1; # Hardcode, para que exista la variable de comprabcion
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


        # Esto nos dará los días y los meses de preñez que lleva la serie          
        $diasprenez     = Carbon::parse($festipre)->diffInDays(Carbon::now()); 
        $mesesprenez    = Carbon::parse($festipre)->diffInMonths(Carbon::now());
        

        $fechAproxPartoIni = (!is_null($ultprenez)) ? Carbon::parse($ultprenez)->addDays($diasAproxPartoIni)->toDateString() : null ;
        $fechAproxPartoFin = (!is_null($ultprenez)) ? Carbon::parse($ultprenez)->addDays($diasAproxPartoFin)->toDateString() : null ;

        $fechaHoy = Carbon::now()->format('Y-m-d');
        
        return view('reproduccionnatural.formulario_parto', get_defined_vars());   
    
    }   


    public function crear_parto(Request $request, $id_finca, $id_serie)
    {
                  
        Gate::authorize('haveaccess','parto_ft.crear');
        
        $timesTamps = Carbon::now()->toDateTimeString();

        $finca = \App\Models\sgfinca::findOrFail($id_finca);
        #Con el modelo finca obtenemos el id de la especie para filtrar
        #la tabla sgrazas. 

        $cont = count($finca->sgespecies);
        
        #Obtenemos los parametros de gestacion para la finca

        $pR = DB::table('sgparametros_reproduccion_animals')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->get();

        if($pR->count()>0){
           #Si existe el parametro de reproduccion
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



        if ($cont>0) {
            #Si la hay entonces obtenemos los id
            foreach ($finca->sgespecies as $key ) {
                $especie_finca = $key->id;    
            }
        } 
        $especie_finca = ($cont>0) ? $especie_finca : null ;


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
 
        $tipomonta  = \App\Models\sgtipomonta::all();
        $series     = \App\Models\sganim::findOrFail($id_serie);
        $series_id  = $series->id;

        $raza       = \App\Models\sgraza::findOrFail($series->idraza);
        $condicion  = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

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

        
        if(!is_null($tempid)){
            $temporadaAct = \App\Models\sgtempreprod::findOrFail($tempid); 

            if (is_null($temporadaAct->fecdefcierre) && $esTemporada) {
                return back()->with('parto','tempactiva'); 
            }

        }

        # 1.1.-Calculamos la diferencia de días
        $timeEntrePartoFnac = Carbon::parse($request->fnac)->diffInDays($request->fecup);
    
        # Validamos y enviamos el mensaje.
        
        if( ($request->fnac<>null) and ($request->fecup<>null) and ($timeEntrePartoFnac < $tiempoGesta) ){
            return back()->with('inf','mensaje');
        }

        $tGestaCalFnacMuerte = Carbon::parse($request->fnacmuerte)->diffInDays($request->fecup);

        if( ($request->fnacmuerte<>null) and ($request->fecup<>null) and ($tGestaCalFnacMuerte < $tiempoGesta) ){
            return back()->with('inf','mensaje');
        }

        $tGestaCalFnac2 = Carbon::parse($request->fnac2)->diffInDays($request->fecup);

        
        if( ($request->fnac2<>null) and ($request->fecup<>null) and ($tGestaCalFnac2 < $tiempoGesta) ){
            return back()->with('inf','mensaje');
        }

        $tGestaCalFnacMuerte2 = Carbon::parse($request->fnacmuerte2)->diffInDays($request->fecup);

        if( ($request->fnacmuerte2<>null) and ($request->fecup<>null) and ($tGestaCalFnacMuerte2 < $tiempoGesta) ){
            return back()->with('inf','mensaje');
        }

        $tiempoRealPrenez = Carbon::parse($fecParto)->subDays($tiempoGesta); 

        $partoMorocho   = ($request->tipoparto=="on") ? 1 : 0 ;

       
        
        # Obtenemos el tiempo real de prenez, y con este valor sabremos con que macho | pajuela estuvo el vientre
        $fparto =  (!is_null($request->fnac) ) ? $request->fnac : $request->fnac2 ;

        $tiempoRealPrenez = Carbon::parse($fparto)->subDays($tiempoGesta); 
        #return $tiempoRealPrenez;
       
      
        $partoMorocho   = ($request->tipoparto=="on") ? 1 : 0 ;

        # 1-> Validamos que el parto no sea morocho y este en condicion vivo
        
        if (!($request->tipoparto=="on") and ($request->condicionnac1==1)) 
        {
            
                # Validamos los campos que utilizaremos     
                $request->validate([
                    'seriecria1'        => ['required',],
                    'razacria1'         => ['required',],
                    'pesoicria1'        => ['required',],
                    'lotecria1'         => ['required',],
                    'condicorpocria1'   => ['required',],
                    'fnac'              => ['required',],
                ]);

                # Aquí colocamos la Marca Vi para clasificar que ha nacido vivo y Mu que
                # ha nacido muerto
                $marca = "Vi";   // hardcod
               
                $tipoActual = $series->tipo;

                # 2-> Guardamos en la tabla de partos los registros del form.                    
                $caso = "Parto"; //hardcod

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


            # Parto Extemporaneo pero no es de temporada
            if(is_null($pre_culminada) && $diasPreActual>$tiempoLimit ) {
         
                /*
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest;
                */
                
                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest."~".$toroTemporada."~".$toroPajuela."~".$resp."~".$esTemporada."~".$data."~".$metodoPrenez;

                return back()->with('msj_pre',$strParametros);
            }

            if ($diasPreActual<=$t2) {
                # Se comprueba que no esté en el 3er Trimestre.
                return back()->with('info', 'int');

            }


            if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto >= $fecPartoMenos && $fecParto <= $fecPartoMas){
                                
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

                    $partoNuevo->id_ciclo   = null;
                    $partoNuevo->id_finca   = $id_finca;
                    $partoNuevo->estemporada    = $esTemporada;
          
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
                
            $countparto =  DB:: table('sgpartos')
                    ->where([
                            ['id_finca','=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->count(); 
    
            $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$series->id_tipologia)->get();
                        
            foreach ($tipoActual as $key ) {
                $tipologiaName      = $key->nombre_tipologia;
                $edad               = $key->edad;
                $peso               = $key->peso;
                $destetado          = $key->destetado;
                $sexo               = $key->sexo;
                $nro_monta          = $key->nro_monta;
                $prenada            = $key->prenada;
                $parida             = $key->parida;
                $tienecria          = $key->tienecria;
                $criaviva           = $key->criaviva;
                $ordenho            = $key->ordenho;
                $detectacelo        = $key->detectacelo;
                $idtipo             = $key->id_tipologia;
            }
               
            $tipoAnterior   = $tipologiaName;
            $nroMonta       = $series->nro_monta;

            $tipologia= DB::table('sgtipologias')
                    ->where([
                        #    ['edad','=',$edad],
                        #    ['peso','=',$peso],
                            ['destetado','=',$destetado],
                            ['sexo','=',$sexo],
                            ['nro_monta','<=',$nroMonta],
                            ['prenada','=',$prenez],
                            ['parida','=',$pario],
                            ['tienecria','=',$tienesucria],
                            ['criaviva','=',$crianacioviva],
                            ['ordenho','=',$ordenho],
                            ['detectacelo','=',$detectacelo],
                            ['id_especie','=',$especie_finca],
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
            $prenhada   = $prenada;
            $paridaVtr   = $paridaVtr;
            $tienecria  = $tcria;
            $criaViva   = $criav;
            $ordeNho    = $ordenho;
            $detectaCelo    = $detectacelo;
                
            $tipologiaParto= DB::table('sgpartos')
                ->where([
                            ['id_finca','=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                ->update(['tipo'=>$nuevaTipologiaName,
                          'updated_at' => $timesTamps]);         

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
                     

            #Con los valores anteriores identificamos la pajuela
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
            
            $nombrepadre    = ($pajuela->count()>0) ? $nombrepa : null ;
            $razapadre      = ($pajuela->count()>0) ? $razapaju : null ;
            $fechanacpadre  = ($pajuela->count()>0) ? $fechanac : null ;
            $espajuela      = ($pajuela->count()>0) ? 1 : 0; 
            $idpaju         = ($pajuela->count()>0) ? $idpaju : null ;
                     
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
                        ['id_serie','=',$id_serie],
                        ])
                ->get();

            $nroCelos = $celos->count();    
              
            $fechaPrimerCelo = DB::table('sgcelos')
                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                ->where([
                    ['id_finca','=',$id_finca],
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
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 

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

            
            #Con esto calculamos los valores IPARPC e IPARPS
            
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

                $sghprodNuevo->tipoap   = $series->tipoanterior;
                $sghprodNuevo->fecup    = $fultParto;
                $sghprodNuevo->edadpp   = $edadPp;
                $sghprodNuevo->fecpar   = $request->fnac; //La fecha en que nace la cria

                # Datos del animal cría 1
            
                $sghprodNuevo->sexo     = $request->sexocria1;
                $sghprodNuevo->becer    = $request->seriecria1;
                $sghprodNuevo->obspar   = $request->observa;
                $sghprodNuevo->edobece  = $request->condicorpocria1;
                $sghprodNuevo->razabe   = $request->razacria1;
                $sghprodNuevo->pesoib   = $request->pesoicria1;
                $sghprodNuevo->ientpar  = $request->ier;
                $sghprodNuevo->marcabec1 = $marca;
            
                $codpadre = (!$toroPajuela==null) ? $toroPajuela : $toroTemporada ;
            
                if (($toroPajuela==null) and ($toroTemporada==null)) {
                    $codpadre = null; //Se desconoce el valor del codigo del padre; 
                }
            
                $sghprodNuevo->codp             = $codpadre;
                $sghprodNuevo->razapadre        = $razapadre;
                $sghprodNuevo->nombrepadre      = $nombrepadre;
                $sghprodNuevo->tipopadre        = $tipopadre;
                $sghprodNuevo->fechanacpadre    = $fechanacpadre;
                
                $sghprodNuevo->espajuela    = $espajuela;
                $sghprodNuevo->fecas        = $fechEstSecado;
                $sghprodNuevo->ncelos       = $nroCelos;

                $sghprodNuevo->fecpc    = $fpCelo;
                $sghprodNuevo->edadpc   = $edadpc;
                $sghprodNuevo->fecuc    = $fuc;
                $sghprodNuevo->ientcel  = $ientcelos;
                $sghprodNuevo->iserv    = $intEntreServ;
                $sghprodNuevo->ientpar  = $intentpart; 

                $sghprodNuevo->iparps = $iparpc;
                $sghprodNuevo->iparpc = $iparpc; 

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
                                    ['edad','=', 0], #Edad 0 porque esta naciendo
                                    ['sexo','=',$request->sexocria1],
                                    ['peso','<=',$request->pesoicria1],
                                    ['destetado','=',0], # Destetado es falso = 0,
                                    ['id_especie',$especie_finca], 
                                    ]) 
                            ->get();

                foreach ($tipologiaPartoNuevo as $key) {

                    $idtipoPartNuevo  = $key->id_tipologia;
                    $nombreTipo       = $key->nombre_tipologia; 
                }

                $mv1Nuevo->tipologia    = $nombreTipo;
                $mv1Nuevo->id_tipo      = $idtipoPartNuevo;

                $mv1Nuevo->caso     = $caso;
                $mv1Nuevo->fecha    = $request->fnac;
                $mv1Nuevo->fecs     = $fecsistema;

                $mv1Nuevo->id_finca = $id_finca;

            $mv1Nuevo->save();
            
            $datosDeVidaNuevo = new \App\Models\sgdatosvida;

                $datosDeVidaNuevo->id_serie = $id_serie;
                $datosDeVidaNuevo->seriem   = $series->serie;
                $datosDeVidaNuevo->fecha    = $request->fnac;
                $datosDeVidaNuevo->caso     = $caso;
                $datosDeVidaNuevo->nservicios = $series->nservi;
                $datosDeVidaNuevo->pesps        = $pesops;
                $datosDeVidaNuevo->edadps       = $edadPservicio;
                $datosDeVidaNuevo->codp     = $codpadre;
                $datosDeVidaNuevo->edadpp   = $edadPp;

                $datosDeVidaNuevo->serieh   = $request->seriecria1;
                $datosDeVidaNuevo->pespih   = $request->pesoicria1;

                $timeVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                
                $datosDeVidaNuevo->diapr    = $timeVal;
                $datosDeVidaNuevo->ncelos   = $nroCelos;
                $datosDeVidaNuevo->edadpc   = $edadpc;

                $datosDeVidaNuevo->fecas    = $fechEstSecado;

                $datosDeVidaNuevo->ientpar  = $intentpart; 
                $datosDeVidaNuevo->ientcel  = $ientcelos;
                $datosDeVidaNuevo->iserv    = $intEntreServ;
                $datosDeVidaNuevo->iee      = $ieeDifDias;  

                $datosDeVidaNuevo->id_finca = $id_finca;

            $datosDeVidaNuevo->save();          
            
            
            $partoRegistro = DB::table('sganims')
                    ->where('id_finca','=', $id_finca)
                    ->where('id','=',$id_serie)
                    ->update(['nparto'     =>$countparto,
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
                            'frealpre'      =>$tiempoRealPrenez,
                            'updated_at'    =>$timesTamps]);
            
            # Sacamos la Tipologia inicial
            $tipoPartoNuevo = DB::table('sgtipologias')
                    ->where([
                            ['sexo','=',$request->sexocria1],
                            ['edad','=',0],
                            ['peso','<=',$request->pesoicria1],
                            ['id_especie',$especie_finca],
                            ])
                    ->get();

            foreach ($tipoPartoNuevo as $key) {

                $nombreTipo     = $key->nombre_tipologia;
                $idTipo         = $key->id_tipologia;
                $destetado      = $key->destetado;
                #Sacamos los parametros tipologicos.
                $nroMonta       = $key->nro_monta;
                $prenada        = $key->prenada; 
                $parida         = $key->parida; 
                $tieneCria      = $key->tienecria; 
                $criaViva       = $key->criaviva;
                $ordenho        = $key->ordenho;
                $detectaCelo    = $key->detectacelo;  
            }
              
            $razaPartoNuevo = DB::table('sgrazas')
                ->where([
                        ['nombreraza','=',$request->razacria1],
                        ['id_especie',$especie_finca],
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

                $nuevaSerieParto->serie         = $request->seriecria1;
                $nuevaSerieParto->chipt_id      = $request->chiptid1;
                $nuevaSerieParto->sexo          = $request->sexocria1;
                $nuevaSerieParto->nombrelote    = $request->lotecria1;
                $nuevaSerieParto->codmadre      = $series->serie; # Es la Serie que pario
                
                $nuevaSerieParto->codpadre      = $toroTemporada; #$codpadre;
                $nuevaSerieParto->espajuela     = $espajuela; #voy a verificarlo


                $nuevaSerieParto->pajuela    = $toroPajuela; #$codpadre;
                
                $nuevaSerieParto->fnac       = $request->fnac;
                $nuevaSerieParto->fecr       = $request->fnac;

                $nuevaSerieParto->motivo     = null; 
                $nuevaSerieParto->status     = 1; #Activo
                $nuevaSerieParto->tipo       = $nombreTipo;
                $nuevaSerieParto->color_pelaje  = $request->colorpelaje; 
                $nuevaSerieParto->observa       = $request->observa;
                $nuevaSerieParto->procede       = $finca->nombre;
                $nuevaSerieParto->pesoi         = $request->pesoicria1;
                
                $nuevaSerieParto->pesoactual    = $request->pesoicria1;
                $nuevaSerieParto->fulpes        = $request->fnac;

                $nuevaSerieParto->destatado = $destetado;
                $nuevaSerieParto->edad      = "0-0"; #Como es un nacimiento nuevo hardcode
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
                $nuevaSerieParto->ordenho       = $ordenho;
                $nuevaSerieParto->detectacelo   = $detectaCelo;  
                $nuevaSerieParto->id_finca      = $id_finca;

            $nuevaSerieParto->save();
       
        }  //.Fin if
         

        # 2-> Validamos que el parto no sea morocho y este en condicion muerto
       
        if ( !($request->tipoparto=="on") and ($request->condicionnac1==0) ) 
        {              

            # Validamos los campos que utilizaremos
            $request->validate([

                'fnacmuerte'        => ['required',],
                'muerterazacria1'   => ['required',],
                'causamuerte1'      => ['required',],
            ]);
            
            $marca = "Mu";   // hardcod
            
            $tipoActual = $series->tipo;
  
            $caso = "NAC. M"; //hardcod

            $fecPartoMenos = Carbon::parse($fechAproxPartoIni)->subDays($masMenos);
            $fecPartoMas   = Carbon::parse($fechAproxPartoFin)->addDays($masMenos);

            
            # Parto Extemporaneo pero no es de temporada
            if(is_null($pre_culminada) && $diasPreActual>$tiempoLimit ) {
                /*
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest;
                */
                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest."~".$toroTemporada."~".$toroPajuela."~".$resp."~".$esTemporada."~".$data."~".$metodoPrenez;

                return back()->with('msj_pre',$strParametros);
            }

            if ($diasPreActual<=$t2) {
                # Se comprueba que no esté en el 3er Trimestre.
                return back()->with('info', 'int');

            }


            if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto >= $fecPartoMenos && $fecParto <= $fecPartoMas){
                      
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

                            $partoNuevo->id_ciclo       = null;
                            $partoNuevo->id_finca       = $id_finca;
                            $partoNuevo->estemporada    = $esTemporada;

                        try{
                            
                            $partoNuevo-> save();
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
            }else{
                return back()->with('parto','fueralimites');
            }
        
            # Buscamos el numero de partos que lleva el vientre
            $countparto =  DB:: table('sgpartos')
                    ->where([
                            ['id_finca','=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->count(); 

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
            $nroMonta     = $series->nro_monta;

            $tipologia= DB::table('sgtipologias')
               # ->where('edad','=',$edad)
               # ->where('peso','=',$peso)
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
                        ['id_especie','=',$especie_finca],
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
            $prenhada       = $prenada;
            $paridaVtr      = $paridaVtr;
            $tienecria      = $tcria;
            $criaViva       = $criav;
            $ordeNho        = $ordenho;
            $detectaCelo    = $detectacelo;
            
            $tipologiaParto= DB::table('sgpartos')
                ->where([
                        ['id_finca','=',$id_finca],
                        ['id_serie','=',$id_serie],
                        ])
                ->update(['tipo'      =>$nuevaTipologiaName,
                          'updated_at'=> $timesTamps  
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
                     

            #Con los valores anteriores identificamos la pajuela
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
            
            $nombrepadre    = ($pajuela->count()>0) ? $nombrepa : null ;
            $razapadre      = ($pajuela->count()>0) ? $razapaju : null ;
            $fechanacpadre  = ($pajuela->count()>0) ? $fechanac : null ;
            $espajuela      = ($pajuela->count()>0) ? 1 : 0; 
            $idpaju         = ($pajuela->count()>0) ? $idpaju : null ;
                     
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
                        ['id_serie','=',$id_serie],
                        ])
                ->get();

            $nroCelos = $celos->count();    
              
            $fechaPrimerCelo = DB::table('sgcelos')
                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                ->where([
                    ['id_finca','=',$id_finca],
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
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 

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

            #Con esto calculamos los valores IPARPC e IPARPS
            
            if ( ($intentpart>0) and !($fpCelo==null)  ) {
                # si el Intervalo entre parto existe.
                $difdias = Carbon::parse($fpCelo)->diffInDays($fultParto);
                $iparpc = $intentpart - $difdias;
            } 
            $iparpc = (($intentpart>0) and !($fpCelo==null)) ? $iparpc : null ;

            # Se actualiza la tabla de Sghprenhez = sghpro, por cada parto que se realiza 
            $sghprodNuevo = new \App\Models\sghprenhez;

                $sghprodNuevo->id_serie     = $id_serie;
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
                /*
                * Datos del animal cría 1
                */
                $sghprodNuevo->obsernm      = $request->observamuerte1;
                $sghprodNuevo->causanm      = $request->causamuerte1;
                $sghprodNuevo->razabe       = $request->razacria1;
                $sghprodNuevo->marcabec1    = $marca;

            #Verificamos si viene el padre es pajuela o torotemporada.
            
            if (!$toroPajuela==null) {
            
                $codpadre = $toroPajuela;

            } else {
            
                $codpadre = $toroTemporada;
            }
            
            if (($toroPajuela==null) and ($toroTemporada==null)) {
                $codpadre = null; //Se desconoce el valor del codigo del padre; 
            }
                $sghprodNuevo->codp         = $codpadre;
                $sghprodNuevo->razapadre    = $razapadre;
                $sghprodNuevo->nombrepadre  = $nombrepadre;
                $sghprodNuevo->tipopadre        = $tipopadre;
                $sghprodNuevo->fechanacpadre    = $fechanacpadre;
                
                $sghprodNuevo->espajuela    = $espajuela;
                $sghprodNuevo->fecas        = $fechEstSecado;

                $sghprodNuevo->ncelos   = $nroCelos;
                $sghprodNuevo->fecpc    = $fpCelo;
                $sghprodNuevo->edadpc   = $edadpc;
                $sghprodNuevo->fecuc    = $fuc;

                $sghprodNuevo->ientcel  = $ientcelos;
                $sghprodNuevo->iserv    = $intEntreServ;
                $sghprodNuevo->ientpar  = $intentpart; 

                $sghprodNuevo->iparps   = $iparpc;
                $sghprodNuevo->iparpc   = $iparpc; 

                $sghprodNuevo->id_finca = $id_finca;

            $sghprodNuevo->save(); 
    
            $fecsistema = Carbon::now(); 
           
            $mv1Nuevo = new \App\Models\sgmv1;

                $mv1Nuevo->id_serie     = $id_serie;
                $mv1Nuevo->codmadre     = $request->serie;
                $mv1Nuevo->caso     = $caso;
                $mv1Nuevo->fecha    = $request->fnacmuerte;
                $mv1Nuevo->fecs     = $fecsistema;

                $mv1Nuevo->id_finca = $id_finca;

            $mv1Nuevo->save();
            
            $datosDeVidaNuevo = new \App\Models\sgdatosvida;

                $datosDeVidaNuevo->id_serie     = $id_serie;
                $datosDeVidaNuevo->seriem       = $series->serie;
                $datosDeVidaNuevo->fecha        = $request->fnacmuerte;
                $datosDeVidaNuevo->caso         = $caso;
                $datosDeVidaNuevo->nservicios   = $series->nservi;
                $datosDeVidaNuevo->pesps    = $pesops;
                $datosDeVidaNuevo->edadps   = $edadPservicio;
                $datosDeVidaNuevo->codp     = $codpadre;
                $datosDeVidaNuevo->edadpp   = $edadPp;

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
            /*
            * Aqui se debe actualizar la tabla sganims cuando se realiza el parto
            */
            $partoRegistro = DB::table('sganims')
                    ->where([
                            ['id_finca','=', $id_finca],
                            ['id','=',$id_serie],
                            ])
                    ->update(['nparto'  =>$countparto,
                              'fecup'       =>$fultParto,
                              'tipo'        =>$nuevaTipologiaName,
                              'id_tipologia'=>$idTipologiaNueva,
                              'tipoanterior'=>$tipoAnterior,
                              #Actualizamos los parametros tipologicos.
                              'prenada'     => $prenhada,
                              'parida'      => $paridaVtr,
                              'tienecria'   =>$tienecria,
                              'criaviva'    =>$criaViva,
                              'ordenho'     =>$ordeNho,
                              'frealpre'      =>$tiempoRealPrenez,
                              'detectacelo' =>$detectaCelo,
                              'updated_at'  =>$timesTamps]);
        
        } //.Fin if
    
        # 3-> Partos Morochos y las dos crías están vivas.
        
        if ( ($request->tipoparto=="on") and ($request->condicionnac1==1) and ($request->condicionnac2==1) ) 
        {

            $request->validate([
              'seriecria1'  => ['required',],
              'razacria1'   => ['required',],
              'pesoicria1'  => ['required',],
              'lotecria1'   => ['required',],
              'condicorpocria1' => ['required',],
              'fnac'            => ['required',],

              'seriecria2'  => ['required',],
              'razacria2'   => ['required',],
              'pesoicria2'  => ['required',],
              'lotecria2'   => ['required',],
              'condicorpocria2' => ['required',],
              'fnac2'           => ['required',],
            ]);
            
            $marca = "Vi";   // hardcod
            
            $tipoActual = $series->tipo;

            $caso = "PART M"; //hardcod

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

            # Parto Extemporaneo pero no es de temporada
            if(is_null($pre_culminada) && $diasPreActual>$tiempoLimit ) {
                /*
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest;
                */
                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest."~".$toroTemporada."~".$toroPajuela."~".$resp."~".$esTemporada."~".$data."~".$metodoPrenez;

                return back()->with('msj_pre',$strParametros);
            }

            if ($diasPreActual<=$t2) {
                # Se comprueba que no esté en el 3er Trimestre.
                return back()->with('info', 'int');

            }


            if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto >= $fecPartoMenos && $fecParto <= $fecPartoMas){
                    #Aqui solo guardamos el parto 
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
                        $partoNuevo->obspar     = $request->observa;
                        $partoNuevo->edobece    = $request->condicorpocria1;
                        $partoNuevo->razabe     = $request->razacria1;
                        $partoNuevo->pesoib     = $request->pesoicria1;
                        $partoNuevo->ientpar    = $request->ier;
                        $partoNuevo->marcabec1  = $marca;
                        $partoNuevo->color_pelaje = $request->colorpelaje;
                        
                        # Comienza los datos de la Cría 2 #
                        $partoNuevo->fecpar     = $request->fnac2;
                        $partoNuevo->sexo1      = $request->sexocria2;
                        $partoNuevo->becer1         = $request->seriecria2;
                        $partoNuevo->lotebecerro1   = $request->lotecria2;
                        $partoNuevo->obspar1        = $request->observa;
                        $partoNuevo->edobece1       = $request->condicorpocria2;
                        $partoNuevo->razabe         = $request->razacria2;
                        $partoNuevo->pesoib1        = $request->pesoicria2;
                        $partoNuevo->ientpar        = $request->ier;
                        $partoNuevo->marcabec2      = $marca;
                        $partoNuevo->color_pelaje1  = $request->colorpelaje1;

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

            $countparto =  DB:: table('sgpartos')
                    ->where([
                            ['id_finca','=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->count(); 
    
            $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$series->id_tipologia)->get();
                        
            foreach ($tipoActual as $key ) {
                $tipologiaName      = $key->nombre_tipologia;
                $edad               = $key->edad;
                $peso               = $key->peso;
                $destetado          = $key->destetado;
                $sexo               = $key->sexo;
                $nro_monta          = $key->nro_monta;
                $prenada            = $key->prenada;
                $parida             = $key->parida;
                $tienecria          = $key->tienecria;
                $criaviva           = $key->criaviva;
                $ordenho            = $key->ordenho;
                $detectacelo        = $key->detectacelo;
                $idtipo             = $key->id_tipologia;
            }
               
            $tipoAnterior   = $tipologiaName;
            $nroMonta       = $series->nro_monta;

            $tipologia= DB::table('sgtipologias')
                    ->where([
                        #    ['edad','=',$edad],
                        #    ['peso','=',$peso],
                            ['destetado','=',$destetado],
                            ['sexo','=',$sexo],
                            ['nro_monta','<=',$nroMonta],
                            ['prenada','=',$prenez],
                            ['parida','=',$pario],
                            ['tienecria','=',$tienesucria],
                            ['criaviva','=',$crianacioviva],
                            ['ordenho','=',$ordenho],
                            ['detectacelo','=',$detectacelo],
                            ['id_especie','=',$especie_finca],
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
            $prenhada   = $prenada;
            $paridaVtr   = $paridaVtr;
            $tienecria  = $tcria;
            $criaViva   = $criav;
            $ordeNho    = $ordenho;
            $detectaCelo    = $detectacelo;
                
            $tipologiaParto= DB::table('sgpartos')
                ->where([
                            ['id_finca','=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                ->update(['tipo'=>$nuevaTipologiaName,
                          'updated_at' => $timesTamps]);         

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
                     

            #Con los valores anteriores identificamos la pajuela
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
            
            $nombrepadre    = ($pajuela->count()>0) ? $nombrepa : null ;
            $razapadre      = ($pajuela->count()>0) ? $razapaju : null ;
            $fechanacpadre  = ($pajuela->count()>0) ? $fechanac : null ;
            $espajuela      = ($pajuela->count()>0) ? 1 : 0; 
            $idpaju         = ($pajuela->count()>0) ? $idpaju : null ;
                     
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
                        ['id_serie','=',$id_serie],
                        ])
                ->get();

            $nroCelos = $celos->count();    
              
            $fechaPrimerCelo = DB::table('sgcelos')
                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                ->where([
                    ['id_finca','=',$id_finca],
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
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 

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

            
            #Con esto calculamos los valores IPARPC e IPARPS
            
            if ( ($intentpart>0) and !($fpCelo==null)  ) {
                # si el Intervalo entre parto existe.
                $difdias = Carbon::parse($fpCelo)->diffInDays($fultParto);
                $iparpc = $intentpart - $difdias;
            } 
            $iparpc = (($intentpart>0) and !($fpCelo==null)) ? $iparpc : null ;

            $sghprodNuevo = new \App\Models\sghprenhez;

                  $sghprodNuevo->id_serie   = $id_serie;
                  $sghprodNuevo->serie      = $series->serie;
                  $sghprodNuevo->tipo       = $tipoAnterior;

                  #Condicion de la madres
                  $sghprodNuevo->estado     = $condicion->nombre_condicion;
                  $sghprodNuevo->raza       = $raza->nombreraza;
                  $sghprodNuevo->idraza     = $raza->idraza;
                  
                  $sghprodNuevo->edad       = $request->edad;
                  $sghprodNuevo->nservi     = $series->nservi;
                  $sghprodNuevo->tipops     = $tipops;
                  $sghprodNuevo->pesps      = $pesops;
                  $sghprodNuevo->fecps      = $fechaPrimerServicio;
                  $sghprodNuevo->edadps     = $edadPservicio;

                  $sghprodNuevo->fecspr     = $fechasPr;
                  $sghprodNuevo->codtp      = $toroPajuela;
                  $sghprodNuevo->respi      = $resp;
                  $sghprodNuevo->torotemp   = $toroTemporada;

                  $sghprodNuevo->tipoap     = $series->tipoanterior;
                  $sghprodNuevo->fecup      = $fultParto;
                  $sghprodNuevo->edadpp     = $edadPp;
                  $sghprodNuevo->fecpar     = $request->fnac; //La fecha en que nace la cria

                  
                  # Datos del animal cría 1
                  
                  $sghprodNuevo->sexo   = $request->sexocria1;
                  $sghprodNuevo->becer  = $request->seriecria1;
                  $sghprodNuevo->obspar = $request->observa;
                  $sghprodNuevo->edobece = $request->condicorpocria1;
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
                  $sghprodNuevo->ncelos           = $nroCelos;
                  $sghprodNuevo->fecpc            = $fpCelo;
                  $sghprodNuevo->edadpc           = $edadpc;
                  $sghprodNuevo->fecuc            = $fuc;

                  $sghprodNuevo->ientcel          = $ientcelos;
                  $sghprodNuevo->iserv            = $intEntreServ;
                  $sghprodNuevo->ientpar          = $intentpart; 

                  $sghprodNuevo->iparps           = $iparpc;
                  $sghprodNuevo->iparpc           = $iparpc; 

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

              
              # Segunda Cria viva mv1
              # Se actualiza la tabla mv1 manejo de vientre 
              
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

                  $mv1Nuevo->tipologia      = $nombreTipo2;
                  $mv1Nuevo->id_tipo        = $idtipoPartNuevo2;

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

                  $datosDeVidaNuevo->serieh     = $request->seriecria1;
                  $datosDeVidaNuevo->pespih     = $request->pesoicria1;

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

              $datosDeVidaNuevo->serieh = $request->seriecria2;
              $datosDeVidaNuevo->pespih = $request->pesoicria2;

              $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
              
              $datosDeVidaNuevo->diapr  = $retVal;
              $datosDeVidaNuevo->ncelos = $nroCelos;
              $datosDeVidaNuevo->edadpc = $edadpc;

              $datosDeVidaNuevo->fecas = $fechEstSecado;

              $datosDeVidaNuevo->ientpar = $intentpart; 
              $datosDeVidaNuevo->ientcel = $ientcelos;
              $datosDeVidaNuevo->iserv  = $intEntreServ;
              $datosDeVidaNuevo->iee    = $ieeDifDias; 

              $datosDeVidaNuevo->id_finca = $id_finca;

              $datosDeVidaNuevo->save();
             

              $partoRegistro = DB::table('sganims')
                  ->where([
                            ['id_finca','=', $id_finca],
                            ['id','=',$id_serie],
                          ])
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
                            ['id_especie',$especie_finca],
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
                            ['id_especie',$especie_finca],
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

              /*
              * Por ultimo Creamos la Ficha de Ganado para la nueva Cría
              */            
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
                            ['id_especie',$especie_finca]
                          ])
                  ->get();

              foreach ($tipoPartoNuevo2 as $key) {
                  $nombreTipo2      = $key->nombre_tipologia;
                  $idTipo2          = $key->id_tipologia;
                  $destetado2       = $key->destetado;
                  #Sacamos los parametros tipologicos.
                  $nroMonta2        = $key->nro_monta;
                  $prenada2         = $key->prenada; 
                  $parida2          = $key->parida; 
                  $tieneCria2       = $key->tienecria; 
                  $criaViva2        = $key->criaviva;
                  $ordenho2         = $key->ordenho;
                  $detectaCelo2     = $key->detectacelo;
              }

              /*
              * Sacamos la Raza
              */   
              $razaPartoNuevo2 = DB::table('sgrazas')
                  ->where([
                            ['nombreraza','=',$request->razacria2],
                            ['id_especie',$especie_finca],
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
              /*
              * Por ultimo Creamos la Ficha de Ganado para la nueva Cría 2
              */            
              $nuevaSerieParto2 = new \App\Models\sganim;

                  $nuevaSerieParto2->serie     = $request->seriecria2;
                  $nuevaSerieParto2->chipt_id  = $request->chiptid2;
                  $nuevaSerieParto2->sexo = $request->sexocria2;
                  $nuevaSerieParto2->nombrelote = $request->lotecria2;
                  $nuevaSerieParto2->codmadre = $series->serie; # Es la Serie que pario

                  $nuevaSerieParto2->codpadre     = $toroTemporada;
                  $nuevaSerieParto2->espajuela    = $espajuela; #voy a verificarlo
                  $nuevaSerieParto2->pajuela      = $toroPajuela;

                  $nuevaSerieParto2->fnac       = $request->fnac;
                  $nuevaSerieParto2->fecr       = $request->fnac;
                  $nuevaSerieParto2->motivo     = null; #Lo voy a Sacar
                  $nuevaSerieParto2->status     = 1; #Activo
                  $nuevaSerieParto2->tipo       = $nombreTipo;
                  $nuevaSerieParto2->color_pelaje = $request->colorpelaje1; 
                  $nuevaSerieParto2->observa        = $request->observa2;
                  $nuevaSerieParto2->procede        = $finca->nombre;
                  
                  $nuevaSerieParto2->pesoi          = $request->pesoicria2;

                  $nuevaSerieParto2->pesoactual     = $request->pesoicria2;
                  $nuevaSerieParto2->fulpes         = $request->fnac2;

                  $nuevaSerieParto2->destatado      = $destetado2;
                  $nuevaSerieParto2->edad           = "0-0"; #hardcode.
                  $nuevaSerieParto2->id_tipologia   = $idTipo2;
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

                  $nuevaSerieParto2->id_finca       = $id_finca;
                  $nuevaSerieParto2->data           = $data;

              $nuevaSerieParto2->save();

        } //Fin

        # 4-> caso Aquí cuando hay parto morochos naci vivo la primera Cría y la segunda muerta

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
            
            $marca = "Vi";   // hardcod
            $marca2 = "Mu";      // hardcod
           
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
                        ['chipt_id','<>',null],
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

            
            # Parto Extemporaneo pero no es de temporada
            if(is_null($pre_culminada) && $diasPreActual>$tiempoLimit ) {
                /*
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest;
                */

                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest."~".$toroTemporada."~".$toroPajuela."~".$resp."~".$esTemporada."~".$data."~".$metodoPrenez;

                return back()->with('msj_pre',$strParametros);
            }

            if ($diasPreActual<=$t2) {
                # Se comprueba que no esté en el 3er Trimestre.
                return back()->with('info', 'int');

            }


            if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto >= $fecPartoMenos && $fecParto <= $fecPartoMas){
               
                $partoNuevo = new \App\Models\sgparto;

                    $partoNuevo->id_serie   = $id_serie;
                    $partoNuevo->serie      = $request->serie;
                    $partoNuevo->tipo       = null;
                    $partoNuevo->estado     = $request->condicorpo;
                    $partoNuevo->edad       = $request->edad;
                    $partoNuevo->tipoap     = $tipoActual = $series->tipo;
                    $partoNuevo->fecup      = $request->fecup;

              
                    $partoNuevo->fecpar     = $request->fnac;          # Comienza los datos de la Cría 1 #
                    $partoNuevo->sexo       = $request->sexocria1;
                    $partoNuevo->becer      = $request->seriecria1;
                    $partoNuevo->lotebecerro    = $request->lotecria1;
                    $partoNuevo->obspar         = $request->observa;
                    $partoNuevo->edobece    = $request->condicorpocria1;
                    $partoNuevo->razabe     = $request->razacria1;
                    $partoNuevo->pesoib     = $request->pesoicria1;
    
                    $partoNuevo->marcabec1      = $marca;
                    $partoNuevo->color_pelaje   = $request->colorpelaje;

                    # Comienza los datos de la Cría 2 #

                    $partoNuevo->causanm1   = $request->causamuerte2;
                    $partoNuevo->obsernm1   = $request->observamuerte2;
                    $partoNuevo->marcabec2  = $marca2;

         
                    $partoNuevo->id_finca       = $id_finca;
                    $partoNuevo->estemporada    = $esTemporada;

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

            $countparto =  DB:: table('sgpartos')
                ->where([
                        ['id_finca','=',$id_finca],
                        ['id_serie','=',$id_serie],
                        ])
                ->count(); 
    
            $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$series->id_tipologia)->get();
                        
            foreach ($tipoActual as $key ) {
                $tipologiaName      = $key->nombre_tipologia;
                $edad               = $key->edad;
                $peso               = $key->peso;
                $destetado          = $key->destetado;
                $sexo               = $key->sexo;
                $nro_monta          = $key->nro_monta;
                $prenada            = $key->prenada;
                $parida             = $key->parida;
                $tienecria          = $key->tienecria;
                $criaviva           = $key->criaviva;
                $ordenho            = $key->ordenho;
                $detectacelo        = $key->detectacelo;
                $idtipo             = $key->id_tipologia;
            }
               
            $tipoAnterior   = $tipologiaName;
            $nroMonta       = $series->nro_monta;

            $tipologia= DB::table('sgtipologias')
                    ->where([
                        #    ['edad','=',$edad],
                        #    ['peso','=',$peso],
                            ['destetado','=',$destetado],
                            ['sexo','=',$sexo],
                            ['nro_monta','<=',$nroMonta],
                            ['prenada','=',$prenez],
                            ['parida','=',$pario],
                            ['tienecria','=',$tienesucria],
                            ['criaviva','=',$crianacioviva],
                            ['ordenho','=',$ordenho],
                            ['detectacelo','=',$detectacelo],
                            ['id_especie','=',$especie_finca],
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
            $prenhada   = $prenada;
            $paridaVtr   = $paridaVtr;
            $tienecria  = $tcria;
            $criaViva   = $criav;
            $ordeNho    = $ordenho;
            $detectaCelo    = $detectacelo;
                
            $tipologiaParto= DB::table('sgpartos')
                ->where([
                            ['id_finca','=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                ->update(['tipo'=>$nuevaTipologiaName,
                          'updated_at' => $timesTamps]);         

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
                     

            #Con los valores anteriores identificamos la pajuela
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
            
            $nombrepadre    = ($pajuela->count()>0) ? $nombrepa : null ;
            $razapadre      = ($pajuela->count()>0) ? $razapaju : null ;
            $fechanacpadre  = ($pajuela->count()>0) ? $fechanac : null ;
            $espajuela      = ($pajuela->count()>0) ? 1 : 0; 
            $idpaju         = ($pajuela->count()>0) ? $idpaju : null ;
                     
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
                        ['id_serie','=',$id_serie],
                        ])
                ->get();

            $nroCelos = $celos->count();    
              
            $fechaPrimerCelo = DB::table('sgcelos')
                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                ->where([
                    ['id_finca','=',$id_finca],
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
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 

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

            
            #Con esto calculamos los valores IPARPC e IPARPS
            
            if ( ($intentpart>0) and !($fpCelo==null)  ) {
                # si el Intervalo entre parto existe.
                $difdias = Carbon::parse($fpCelo)->diffInDays($fultParto);
                $iparpc = $intentpart - $difdias;
            } 
            $iparpc = (($intentpart>0) and !($fpCelo==null)) ? $iparpc : null ;
                    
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
                $sghprodNuevo->fecpar       = $request->fnac; //La fecha en que nace la cria
                /*
                * Datos del animal cría 1
                */
                $sghprodNuevo->sexo         = $request->sexocria1;
                $sghprodNuevo->becer        = $request->seriecria1;
                $sghprodNuevo->obspar       = $request->observa;
                $sghprodNuevo->edobece      = $request->condicorpocria1;
                $sghprodNuevo->razabe       = $request->razacria1;
                $sghprodNuevo->pesoib       = $request->pesoicria1;
        
                $sghprodNuevo->marcabec1    = $marca;
                /*
                * Datos del animal cria 2
                */
                $sghprodNuevo->obsernm      = $request->observamuerte2;
                $sghprodNuevo->causanm      = $request->causamuerte2;
   
                $sghprodNuevo->marcabec2    = $marca2;
                        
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
                
                $sghprodNuevo->espajuela    = $espajuela;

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

                $sghprodNuevo->id_finca = $id_finca;

            $sghprodNuevo->save(); 

               
            $fecsistema = Carbon::now(); 
            
            $mv1Nuevo = new \App\Models\sgmv1;

                $mv1Nuevo->id_serie         = $id_serie;
                $mv1Nuevo->codmadre         = $request->serie;
                $mv1Nuevo->serie_hijo       = $request->seriecria1;
                $mv1Nuevo->codpadre         =   $codpadre;

            # Como se trata de un parto nuevo vivo, la tipologia viene  calcualda asi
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
                   $destetado = $key->destetado;
                   #Sacamos los parametros tipologicos.
                   $nroMonta = $key->nro_monta;
                   $prenada = $key->prenada; 
                   $parida = $key->parida; 
                   $tieneCria = $key->tienecria; 
                   $criaViva = $key->criaviva;
                   $ordenho = $key->ordenho;
                   $detectaCelo = $key->detectacelo; 
            }

               $mv1Nuevo->tipologia = $nombreTipo;
               $mv1Nuevo->id_tipo   = $idtipoPartNuevo;

               $mv1Nuevo->caso = $caso;
               $mv1Nuevo->fecha = $request->fnac;
               $mv1Nuevo->fecs = $fecsistema;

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

          /*
          * Aqui Actualizamos la tabla datos de Vida Solo faltaria sacar las 
          */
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

          $timeVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
          
          $datosDeVidaNuevo->diapr  = $timeVal;
          $datosDeVidaNuevo->ncelos = $nroCelos;
          $datosDeVidaNuevo->edadpc = $edadpc;

          $datosDeVidaNuevo->fecas = $fechEstSecado;

          $datosDeVidaNuevo->ientpar = $intentpart; 
          $datosDeVidaNuevo->ientcel = $ientcelos;
          $datosDeVidaNuevo->iserv      = $intEntreServ;
          $datosDeVidaNuevo->iee        = $ieeDifDias; 

          $datosDeVidaNuevo->id_finca   = $id_finca;

          $datosDeVidaNuevo->save();
          /*
          * Actualizamos nuevamente la tabla Datos de Vida para la cria 2
          */
          $datosDeVidaNuevo2 = new \App\Models\sgdatosvida;

          $datosDeVidaNuevo2->id_serie  = $id_serie;
          $datosDeVidaNuevo2->seriem    = $series->serie;
          $datosDeVidaNuevo2->fecha     = $request->fnacmuerte2;
          $datosDeVidaNuevo2->caso          = $casoM;
          $datosDeVidaNuevo2->nservicios    = $series->nservi;
          $datosDeVidaNuevo2->pesps     = $pesops;
          $datosDeVidaNuevo2->edadps    = $edadPservicio;
          $datosDeVidaNuevo2->codp      = $codpadre;
          $datosDeVidaNuevo2->edadpp    = $edadPp;

          $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                    
          $datosDeVidaNuevo2->diapr     = $retVal;
          $datosDeVidaNuevo2->ncelos    = $nroCelos;
          $datosDeVidaNuevo2->edadpc    = $edadpc;

          $datosDeVidaNuevo2->fecas     = $fechEstSecado;

          $datosDeVidaNuevo2->ientpar = $intentpart; 
          $datosDeVidaNuevo2->ientcel = $ientcelos;
          $datosDeVidaNuevo2->iserv     = $intEntreServ;
          $datosDeVidaNuevo2->iee       = $ieeDifDias;

          $datosDeVidaNuevo2->id_finca = $id_finca;

          $datosDeVidaNuevo2->save();

          # Buscamos el numero de partos que lleva el vientre
          $countparto =  DB:: table('sgpartos')
                    ->where([
                            ['id_finca','=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->count(); 

          /*
          * Aqui se debe actualizar la tabla sganims cuando se realiza el parto
          */
          $partoRegistro = DB::table('sganims')
                    ->where('id_finca','=', $id_finca)
                    ->where('id','=',$id_serie)
                    ->update(['nparto'  =>$countparto,
                              'fecup'   =>$fultParto,
                              'tipo'        =>$nuevaTipologiaName,
                              'id_tipologia'=>$idTipologiaNueva,
                              'tipoanterior'=>$tipoAnterior,
                               #Actualizamos los parametros tipologicos.
                              'prenada'     =>$prenhada,
                              'parida'      =>$paridaVtr,
                              'tienecria'   =>$tienecria,
                              'criaviva'    =>$criaViva,
                              'ordenho'     =>$ordeNho,
                              'detectacelo' =>$detectaCelo,
                              'frealpre'      =>$tiempoRealPrenez,
                              'updated_at'  =>$timesTamps
                          ]);
          /*
          * Sacamos la Tipologia inicial
          */  
          $tipoPartoNuevo = DB::table('sgtipologias')
                    ->where('sexo','=',$request->sexocria1)
                    ->where('edad','=',0)
                    ->where('peso','<=',$request->pesoicria1)
                    ->where('id_especie', $especie_finca)
                    ->get();

          foreach ($tipoPartoNuevo as $key) {
            $nombreTipo     = $key->nombre_tipologia;
            $idTipo         = $key->id_tipologia;
            $destetado      = $key->destetado;
            #Sacamos los parametros tipologicos.
            $nroMonta       = $key->nro_monta;
            $prenada        = $key->prenada; 
            $parida         = $key->parida; 
            $tieneCria      = $key->tienecria; 
            $criaViva       = $key->criaviva;
            $ordenho        = $key->ordenho;
            $detectaCelo    = $key->detectacelo;
          }
          
          $razaPartoNuevo = DB::table('sgrazas')
                    ->where('nombreraza','=',$request->razacria1)
                    ->where('id_especie', $especie_finca)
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
          /*
          * Por ultimo Creamos la Ficha de Ganado para la nueva Cría 1 Viva
          */            
          $nuevaSerieParto = new \App\Models\sganim;

          $nuevaSerieParto->serie       = $request->seriecria1;
          $nuevaSerieParto->chipt_id    = $request->chiptid1; 
          $nuevaSerieParto->sexo        = $request->sexocria1;
          $nuevaSerieParto->nombrelote  = $request->lotecria1;
          $nuevaSerieParto->codmadre    = $series->serie; # Es la Serie que pario
          $nuevaSerieParto->codpadre    = $toroTemporada;
          $nuevaSerieParto->espajuela   = $espajuela; #voy a verificarlo
          $nuevaSerieParto->pajuela     = $toroPajuela;
          $nuevaSerieParto->fnac    = $request->fnac;
          $nuevaSerieParto->fecr    = $request->fnac;
          $nuevaSerieParto->motivo  = null; #Lo voy a Sacar
          $nuevaSerieParto->status  = 1; #Activo
          $nuevaSerieParto->tipo    = $nombreTipo;
          $nuevaSerieParto->color_pelaje    = $request->colorpelaje; 
          $nuevaSerieParto->observa         = $request->observa;
          $nuevaSerieParto->procede     = $finca->nombre;
          $nuevaSerieParto->pesoi       = $request->pesoicria1;
          $nuevaSerieParto->destatado   = $destetado;
          $nuevaSerieParto->edad        = "0-0"; #hardcode.
        
          $nuevaSerieParto->pesoactual  = $request->pesoicria1;
          $nuevaSerieParto->fulpes      = $request->fnac;

          $nuevaSerieParto->id_tipologia = $idTipo;
          $nuevaSerieParto->idraza       = $idraza;
          $nuevaSerieParto->id_condicion = $idcondicion;
          $nuevaSerieParto->lnaci        = $series->nombrelote;
          $nuevaSerieParto->nro_monta    = $nroMonta;
          $nuevaSerieParto->prenada      = $prenada; 
          $nuevaSerieParto->parida       = $parida; 
          $nuevaSerieParto->tienecria    = $tieneCria;
          $nuevaSerieParto->criaviva     = $criaViva;
          $nuevaSerieParto->ordenho      = $ordenho;
          $nuevaSerieParto->detectacelo  = $detectaCelo;  
          $nuevaSerieParto->id_finca     = $id_finca;

          $nuevaSerieParto->save();               
        
        }

        # 5-> caso Parto Morocho nace muerto la primera Cría y la segunda viva.
        if ( ($request->tipoparto=="on") and ($request->condicionnac1==0) and ($request->condicionnac2==1) ) 
        {
            
            # Validamos los campos que utilizaremos
            #Cría 1 muerto y Cría 2 vivo    
            $request->validate(['seriecria2'=> ['required',],
                'razacria2'     => ['required',],
                'pesoicria2'    => ['required',],
                'lotecria2'     => ['required',],
                'condicorpocria2'   => ['required',],
                'fnac2'             => ['required',],
                'fnacmuerte'        => ['required',],
                'muerterazacria1'   => ['required',],
                'causamuerte1'  => ['required',],
            ]);
           
            $marca = "Mu";   // hardcod
            $marca2 = "Vi";      // hardcod
            $caso = "PART M V"; //hardcod
            $casoM = "PART M NAC. M"; //hardcod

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

            
            # Parto Extemporaneo pero no es de temporada
            if(is_null($pre_culminada) && $diasPreActual>$tiempoLimit ) {
                
                /*
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest;
                 */

                #$stringRequest  = implode('~',$request->all());    
                $stringRequest = json_encode($request->all());
                $strParametros = $partoMorocho."~".$stringRequest."~".$toroTemporada."~".$toroPajuela."~".$resp."~".$esTemporada."~".$data."~".$metodoPrenez;

                return back()->with('msj_pre',$strParametros);
            }

            if ($diasPreActual<=$t2) {
                # Se comprueba que no esté en el 3er Trimestre.
                return back()->with('info', 'int');

            }


            if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto >= $fecPartoMenos && $fecParto <= $fecPartoMas){
                                
                $partoNuevo = new \App\Models\sgparto;

                    $partoNuevo->id_serie   = $id_serie;
                    $partoNuevo->serie      = $request->serie;
                    $partoNuevo->tipo       = null;
                    $partoNuevo->estado     = $request->condicorpo;
                    $partoNuevo->edad       = $request->edad;
                    $partoNuevo->tipoap     = $tipoActual;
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
                    $partoNuevo->causanm        = $request->causamuerte1;
                    $partoNuevo->obsernm        = $request->observamuerte1;
                    $partoNuevo->marcabec1      = $marca2;

                    $partoNuevo->id_ciclo       = null;
                    $partoNuevo->id_finca       = $id_finca;
                    $partoNuevo->estemporada    = $esTemporada;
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

                
                $countparto =  DB:: table('sgpartos')
                                    ->where([
                                            ['id_finca','=',$id_finca],
                                            ['id_serie','=',$id_serie],
                                            ])
                                    ->count(); 
    
                $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$series->id_tipologia)->get();
                            
                foreach ($tipoActual as $key ) {
                    $tipologiaName      = $key->nombre_tipologia;
                    $edad               = $key->edad;
                    $peso               = $key->peso;
                    $destetado          = $key->destetado;
                    $sexo               = $key->sexo;
                    $nro_monta          = $key->nro_monta;
                    $prenada            = $key->prenada;
                    $parida             = $key->parida;
                    $tienecria          = $key->tienecria;
                    $criaviva           = $key->criaviva;
                    $ordenho            = $key->ordenho;
                    $detectacelo        = $key->detectacelo;
                    $idtipo             = $key->id_tipologia;
                }
               
                $tipoAnterior   = $tipologiaName;
                $nroMonta       = $series->nro_monta;

                $tipologia= DB::table('sgtipologias')
                        ->where([
                            #    ['edad','=',$edad],
                            #    ['peso','=',$peso],
                                ['destetado','=',$destetado],
                                ['sexo','=',$sexo],
                                ['nro_monta','<=',$nroMonta],
                                ['prenada','=',$prenez],
                                ['parida','=',$pario],
                                ['tienecria','=',$tienesucria],
                                ['criaviva','=',$crianacioviva],
                                ['ordenho','=',$ordenho],
                                ['detectacelo','=',$detectacelo],
                                ['id_especie','=',$especie_finca],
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
                $prenhada   = $prenada;
                $paridaVtr   = $paridaVtr;
                $tienecria  = $tcria;
                $criaViva   = $criav;
                $ordeNho    = $ordenho;
                $detectaCelo    = $detectacelo;
                
                $tipologiaParto= DB::table('sgpartos')
                    ->where([
                                ['id_finca','=',$id_finca],
                                ['id_serie','=',$id_serie],
                                ])
                    ->update(['tipo'=>$nuevaTipologiaName,
                              'updated_at' => $timesTamps]);         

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
                     

                #Con los valores anteriores identificamos la pajuela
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
            
                $nombrepadre    = ($pajuela->count()>0) ? $nombrepa : null ;
                $razapadre      = ($pajuela->count()>0) ? $razapaju : null ;
                $fechanacpadre  = ($pajuela->count()>0) ? $fechanac : null ;
                $espajuela      = ($pajuela->count()>0) ? 1 : 0; 
                $idpaju         = ($pajuela->count()>0) ? $idpaju : null ;
                     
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
                            ['id_serie','=',$id_serie],
                            ])
                    ->get();

                $nroCelos = $celos->count();    
                  
                $fechaPrimerCelo = DB::table('sgcelos')
                    ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                    ->where([
                        ['id_finca','=',$id_finca],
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
                                ['id_serie','=',$id_serie],
                                ])
                        ->get(); 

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

            
                #Con esto calculamos los valores IPARPC e IPARPS
                
                if ( ($intentpart>0) and !($fpCelo==null)  ) {
                    # si el Intervalo entre parto existe.
                    $difdias = Carbon::parse($fpCelo)->diffInDays($fultParto);
                    $iparpc = $intentpart - $difdias;
                } 
                $iparpc = (($intentpart>0) and !($fpCelo==null)) ? $iparpc : null ;
                    
            
                    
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
                
                $sghprodNuevo->espajuela    = $espajuela;

                $sghprodNuevo->fecas    = $fechEstSecado;

                $sghprodNuevo->ncelos   = $nroCelos;
                $sghprodNuevo->fecpc    = $fpCelo;
                $sghprodNuevo->edadpc   = $edadpc;
                $sghprodNuevo->fecuc    = $fuc;

                $sghprodNuevo->ientcel  = $ientcelos;
                $sghprodNuevo->iserv    = $intEntreServ;
                $sghprodNuevo->ientpar  = $intentpart; 

                $sghprodNuevo->iparps   = $iparpc;
                $sghprodNuevo->iparpc   = $iparpc; 

                $sghprodNuevo->nciclo       = null;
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
                 $idtipoPartNuevo   = $key->id_tipologia;
                 $nombreTipo        = $key->nombre_tipologia; 
                 $destetado         = $key->destetado;
                 #Sacamos los parametros tipologicos.
                 $nroMonta          = $key->nro_monta;
                 $prenada           = $key->prenada; 
                 $parida            = $key->parida; 
                 $tieneCria         = $key->tienecria; 
                 $criaViva          = $key->criaviva;
                 $ordenho           = $key->ordenho;
                 $detectaCelo       = $key->detectacelo;
          }

              $mv1Nuevo->tipologia      = $nombreTipo;
              $mv1Nuevo->id_tipo        = $idtipoPartNuevo;

              $mv1Nuevo->caso           = $caso;
              $mv1Nuevo->fecha          = $request->fnac2;
              $mv1Nuevo->fecs           = $fecsistema;

              $mv1Nuevo->id_finca = $id_finca;

          $mv1Nuevo->save();

                          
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

              $datosDeVidaNuevo->id_serie   = $id_serie;
              $datosDeVidaNuevo->seriem     = $series->serie;
              $datosDeVidaNuevo->fecha      = $request->fnac2;
              $datosDeVidaNuevo->caso       = $caso;
              $datosDeVidaNuevo->nservicios = $series->nservi;
              $datosDeVidaNuevo->pesps      = $pesops;
              $datosDeVidaNuevo->edadps     = $edadPservicio;
              $datosDeVidaNuevo->codp       = $codpadre;
              $datosDeVidaNuevo->edadpp     = $edadPp;

              $datosDeVidaNuevo->serieh = $request->seriecria1;
              $datosDeVidaNuevo->pespih = $request->pesoicria1;

              $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
              
              $datosDeVidaNuevo->diapr  = $retVal;
              $datosDeVidaNuevo->ncelos = $nroCelos;
              $datosDeVidaNuevo->edadpc = $edadpc;

              $datosDeVidaNuevo->fecas = $fechEstSecado;

              $datosDeVidaNuevo->ientpar    = $intentpart; 
              $datosDeVidaNuevo->ientcel    = $ientcelos;
              $datosDeVidaNuevo->iserv      = $intEntreServ;
              $datosDeVidaNuevo->iee        = $ieeDifDias;

              $datosDeVidaNuevo->id_finca = $id_finca;

          $datosDeVidaNuevo->save();
                    
          /*
          * Actualizamos nuevamente la tabla Datos de Vida para la cria Muerta
          */
          $datosDeVidaNuevo2 = new \App\Models\sgdatosvida;

              $datosDeVidaNuevo2->id_serie  = $id_serie;
              $datosDeVidaNuevo2->seriem    = $series->serie;
              $datosDeVidaNuevo2->fecha     = $request->fnacmuerte;
              $datosDeVidaNuevo2->caso      = $casoM;
              $datosDeVidaNuevo2->nservicios    = $series->nservi;
              $datosDeVidaNuevo2->pesps         = $pesops;
              $datosDeVidaNuevo2->edadps    = $edadPservicio;
              $datosDeVidaNuevo2->codp      = $codpadre;
              $datosDeVidaNuevo2->edadpp    = $edadPp;

              //$datosDeVidaNuevo->serieh = $request->seriecria2;
              //$datosDeVidaNuevo->pespih = $request->pesoicria2;

              $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                        
              $datosDeVidaNuevo2->diapr         = $retVal;
              $datosDeVidaNuevo2->ncelos        = $nroCelos;
              $datosDeVidaNuevo2->edadpc        = $edadpc;

              $datosDeVidaNuevo2->fecas         = $fechEstSecado;

              $datosDeVidaNuevo2->ientpar       = $intentpart; 
              $datosDeVidaNuevo2->ientcel       = $ientcelos;
              $datosDeVidaNuevo2->iserv         = $intEntreServ;
              $datosDeVidaNuevo2->iee           = $ieeDifDias;

              $datosDeVidaNuevo2->id_finca = $id_finca;

          $datosDeVidaNuevo2->save();
          
          $partoRegistro = DB::table('sganims')
                  ->where('id_finca','=', $id_finca)
                  ->where('id','=',$id_serie)
                  ->update(['nparto'=>$countparto,
                            'fecup'=>$fultParto,
                            'tipo'=>$nuevaTipologiaName,
                            'id_tipologia'=>$idTipologiaNueva,
                            'tipoanterior'=>$tipoAnterior,
                            #Actualizamos los parametros tipologicos.
                            'prenada'   =>$prenhada,
                            'parida'    =>$paridaVtr,
                            'tienecria' =>$tienecria,
                            'criaviva'  =>$criaViva,
                            'ordenho'   =>$ordeNho,
                            'frealpre'      =>$tiempoRealPrenez,
                            'detectacelo'=>$detectaCelo,
                            'updated_at' =>$timesTamps]);
         
            $tipoPartoNuevo = DB::table('sgtipologias')
                    ->where('sexo','=',$request->sexocria2)
                    ->where('edad','=',0)
                    ->where('peso','<=',$request->pesoicria2)
                    ->where('id_especie',$especie_finca)
                    ->get();

            foreach ($tipoPartoNuevo as $key) {
                    $nombreTipo     = $key->nombre_tipologia;
                    $idTipo         = $key->id_tipologia;
                    $destetado      = $key->destetado;
                    #Sacamos los parametros tipologicos.
                    $nroMonta       = $key->nro_monta;
                    $prenada        = $key->prenada; 
                    $parida         = $key->parida; 
                    $tieneCria      = $key->tienecria; 
                    $criaViva       = $key->criaviva;
                    $ordenho        = $key->ordenho;
                    $detectaCelo    = $key->detectacelo;
            }

            $razaPartoNuevo = DB::table('sgrazas')
                    ->where([
                            ['nombreraza','=',$request->razacria2],
                            ['id_especie',$especie_finca]
                            ])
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

              $nuevaSerieParto->serie       = $request->seriecria2;
              $nuevaSerieParto->chipt_id    = $request->chiptid2; 
              $nuevaSerieParto->sexo        = $request->sexocria2;
              $nuevaSerieParto->nombrelote  = $request->lotecria2;
              $nuevaSerieParto->codmadre    = $series->serie; # Es la Serie que pario
              $nuevaSerieParto->codpadre    = $toroTemporada;
              $nuevaSerieParto->espajuela   = $espajuela; #voy a verificarlo
              $nuevaSerieParto->pajuela     = $toroPajuela;
              $nuevaSerieParto->fnac        = $request->fnac2;
              $nuevaSerieParto->fecr        = $request->fnac2;
              $nuevaSerieParto->motivo      = null; #Lo voy a Sacar
              $nuevaSerieParto->status      = 1; #Activo
              $nuevaSerieParto->tipo            = $nombreTipo;
              $nuevaSerieParto->color_pelaje    = $request->colorpelaje1; 
              $nuevaSerieParto->observa     = $request->observa2;
              $nuevaSerieParto->procede     = $finca->nombre;
              $nuevaSerieParto->pesoi       = $request->pesoicria2;
              $nuevaSerieParto->destatado   = $destetado;
              $nuevaSerieParto->edad            = "0-0"; #hardcode.
              $nuevaSerieParto->id_tipologia    = $idTipo;
              $nuevaSerieParto->idraza          = $idraza;
              $nuevaSerieParto->id_condicion    = $idcondicion;
              $nuevaSerieParto->lnaci           = $series->nombrelote;
              
              $nuevaSerieParto->pesoactual      = $request->pesoicria2;
              $nuevaSerieParto->fulpes          = $request->fnac2;

              #Parametros tipologicos 
              $nuevaSerieParto->nro_monta       = $nroMonta;
              $nuevaSerieParto->prenada         = $prenada; 
              $nuevaSerieParto->parida      = $parida; 
              $nuevaSerieParto->tienecria   = $tieneCria;
              $nuevaSerieParto->criaviva    = $criaViva;
              $nuevaSerieParto->ordenho     =  $ordenho;
              $nuevaSerieParto->detectacelo = $detectaCelo;

              $nuevaSerieParto->id_finca    = $id_finca;

          $nuevaSerieParto->save();               
        
        } # Fin 
        
         
        # 6-> caso Partos Morochos y los dos nacen muertos.   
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
               
                $marca = "Mu";   // hardcod
                $marca2 = "Mu";      // hardcod
                
                $tipoActual = $series->tipo;

                $caso = "PART M"; //hardcod
                $casoM = "PART M NAC. M"; //hardcode

                # Parto Extemporaneo pero no es de temporada
                if(is_null($pre_culminada) && $diasPreActual>$tiempoLimit ) {
                    /*
                    $stringRequest = json_encode($request->all());
                    $strParametros = $partoMorocho."~".$stringRequest;
                    */
                    #$stringRequest  = implode('~',$request->all());    
                    $stringRequest = json_encode($request->all());
                    $strParametros = $partoMorocho."~".$stringRequest."~".$toroTemporada."~".$toroPajuela."~".$resp."~".$esTemporada."~".$data."~".$metodoPrenez;


                    return back()->with('msj_pre',$strParametros);
                }

                if ($diasPreActual<=$t2) {
                    # Se comprueba que no esté en el 3er Trimestre.
                    return back()->with('info', 'int');
                }

                $fecPartoMenos = Carbon::parse($fechAproxPartoIni)->subDays($masMenos);
                $fecPartoMas   = Carbon::parse($fechAproxPartoFin)->addDays($masMenos);


                if(is_null($pre_culminada) && $diasPreActual<=$tiempoLimit && $fecParto >= $fecPartoMenos && $fecParto <= $fecPartoMas){
                            
                    $partoNuevo = new \App\Models\sgparto;

                        $partoNuevo->id_serie       = $id_serie;
                        $partoNuevo->serie          = $request->serie;
                        $partoNuevo->tipo           = null;
                        $partoNuevo->estado         = $request->condicorpo;
                        $partoNuevo->edad           = $request->edad;
                        $partoNuevo->tipoap         = $series->tipo;
                        $partoNuevo->fecup          = $request->fecup;

                        # Comienza los datos de la Cría 2 #
                        $partoNuevo->causanm1       = $request->causamuerte2;
                        $partoNuevo->obsernm1       = $request->observamuerte2;
                        $partoNuevo->marcabec2      = $marca2;

                        # Comienza los datos de la Cría 1 #
                        $partoNuevo->razabe         = $request->razacria1;
                        $partoNuevo->fecpar         = $request->fnacmuerte;
                        $partoNuevo->causanm        = $request->causamuerte1;
                        $partoNuevo->obsernm        = $request->observamuerte1;
                        $partoNuevo->marcabec1      = $marca;

                        $partoNuevo->id_ciclo       = null;
                        $partoNuevo->id_finca       = $id_finca;
                        $partoNuevo->estemporada    = $esTemporada;  

                        try{

                                $partoNuevo-> save();
                                #Se Cambian los parametros tipologicos para cambio e tipologia
                                $pario              = 1;  
                                $tienesucria        = 1;
                                $crianacioviva      = 0; 
                                $prenez             = 0;    
                        }catch (\Illuminate\Database\QueryException $e){
                                #Se devuelven los cambios en caso de haber un error.
                                $pario              = 0;  
                                $tienesucria        = 0;
                                $crianacioviva      = 1; 
                                $prenez             = 1;
                            return back()->with('mensaje', 'error');
                        }                     
                }else{
                return back()->with('parto','fueralimites');
            }
                

                 $countparto =  DB:: table('sgpartos')
                    ->where([
                            ['id_finca','=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                    ->count(); 
    
            $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$series->id_tipologia)->get();
                        
            foreach ($tipoActual as $key ) {
                $tipologiaName      = $key->nombre_tipologia;
                $edad               = $key->edad;
                $peso               = $key->peso;
                $destetado          = $key->destetado;
                $sexo               = $key->sexo;
                $nro_monta          = $key->nro_monta;
                $prenada            = $key->prenada;
                $parida             = $key->parida;
                $tienecria          = $key->tienecria;
                $criaviva           = $key->criaviva;
                $ordenho            = $key->ordenho;
                $detectacelo        = $key->detectacelo;
                $idtipo             = $key->id_tipologia;
            }
               
            $tipoAnterior   = $tipologiaName;
            $nroMonta       = $series->nro_monta;

            $tipologia= DB::table('sgtipologias')
                    ->where([
                        #    ['edad','=',$edad],
                        #    ['peso','=',$peso],
                            ['destetado','=',$destetado],
                            ['sexo','=',$sexo],
                            ['nro_monta','<=',$nroMonta],
                            ['prenada','=',$prenez],
                            ['parida','=',$pario],
                            ['tienecria','=',$tienesucria],
                            ['criaviva','=',$crianacioviva],
                            ['ordenho','=',$ordenho],
                            ['detectacelo','=',$detectacelo],
                            ['id_especie','=',$especie_finca],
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
            $prenhada   = $prenada;
            $paridaVtr   = $paridaVtr;
            $tienecria  = $tcria;
            $criaViva   = $criav;
            $ordeNho    = $ordenho;
            $detectaCelo    = $detectacelo;
                
            $tipologiaParto= DB::table('sgpartos')
                ->where([
                            ['id_finca','=',$id_finca],
                            ['id_serie','=',$id_serie],
                            ])
                ->update(['tipo'=>$nuevaTipologiaName,
                          'updated_at' => $timesTamps]);         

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
                     

            #Con los valores anteriores identificamos la pajuela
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
            
            $nombrepadre    = ($pajuela->count()>0) ? $nombrepa : null ;
            $razapadre      = ($pajuela->count()>0) ? $razapaju : null ;
            $fechanacpadre  = ($pajuela->count()>0) ? $fechanac : null ;
            $espajuela      = ($pajuela->count()>0) ? 1 : 0; 
            $idpaju         = ($pajuela->count()>0) ? $idpaju : null ;
                     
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
                        ['id_serie','=',$id_serie],
                        ])
                ->get();

            $nroCelos = $celos->count();    
              
            $fechaPrimerCelo = DB::table('sgcelos')
                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                ->where([
                    ['id_finca','=',$id_finca],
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
                            ['id_serie','=',$id_serie],
                            ])
                    ->get(); 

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

            
            #Con esto calculamos los valores IPARPC e IPARPS
            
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
                    
                    $sghprodNuevo->fecpar       = $request->fnacmuerte; //La fecha en que nace la cria

                    $sghprodNuevo->obsernm      = $request->observamuerte1;
                    $sghprodNuevo->causanm      = $request->causamuerte1;
                    
                    $sghprodNuevo->marcabec1    = $marca2;
                    
                    $sghprodNuevo->obsernm1     = $request->observamuerte2;
                    $sghprodNuevo->causanm1     = $request->causamuerte2;
                    
                    $sghprodNuevo->marcabec1    = $marca2;
                    
                    $codpadre = (!$toroPajuela==null) ? $toroPajuela : $toroTemporada ;
                    
                    if (($toroPajuela==null) and ($toroTemporada==null)) {
                        $codpadre = null; //Se desconoce el valor del codigo del padre; 
                    }

                    $sghprodNuevo->codp         = $codpadre;
                    $sghprodNuevo->razapadre    = $razapadre;
                    $sghprodNuevo->nombrepadre  = $nombrepadre;
                    $sghprodNuevo->tipopadre    = $tipopadre;
                    $sghprodNuevo->fechanacpadre = $fechanacpadre;
                    
                    $sghprodNuevo->espajuela    = $espajuela;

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

                    $sghprodNuevo->nciclo       = null;
                    $sghprodNuevo->id_finca     = $id_finca;

                $sghprodNuevo->save(); 

                  
                $fecsistema = Carbon::now(); 
                                 
                $mv1Nuevo = new \App\Models\sgmv1;

                    $mv1Nuevo->id_serie     = $id_serie;
                    $mv1Nuevo->codmadre     = $request->serie;
                    $mv1Nuevo->caso         = $casoM;
                    $mv1Nuevo->fecha        = $request->fnacmuerte;
                    $mv1Nuevo->fecs         = $fecsistema;
                    $mv1Nuevo->id_finca     = $id_finca;

                $mv1Nuevo->save();
                 
                $mv1Nuevo = new \App\Models\sgmv1;

                    $mv1Nuevo->id_serie     = $id_serie;
                    $mv1Nuevo->codmadre     = $request->serie;
                    
                    $mv1Nuevo->caso         = $casoM;
                    $mv1Nuevo->fecha        = $request->fnacmuerte2;
                    $mv1Nuevo->fecs         = $fecsistema;
                    $mv1Nuevo->id_finca     = $id_finca;

                $mv1Nuevo->save();

                $datosDeVidaNuevo = new \App\Models\sgdatosvida;
                
                    $datosDeVidaNuevo->id_serie     = $id_serie;
                    $datosDeVidaNuevo->seriem       = $series->serie;
                    $datosDeVidaNuevo->fecha        = $request->fnacmuerte;
                    $datosDeVidaNuevo->caso         = $casoM;

                    $datosDeVidaNuevo->nservicios = $series->nservi;
                    $datosDeVidaNuevo->pesps    = $pesops;
                    $datosDeVidaNuevo->edadps   = $edadPservicio;
                    $datosDeVidaNuevo->codp     = $codpadre;
                    $datosDeVidaNuevo->edadpp   = $edadPp;

                    $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                    
                    $datosDeVidaNuevo->diapr    = $retVal;
                    $datosDeVidaNuevo->ncelos   = $nroCelos;
                    $datosDeVidaNuevo->edadpc   = $edadpc;

                    $datosDeVidaNuevo->fecas = $fechEstSecado;

                    $datosDeVidaNuevo->ientpar  = $intentpart; 
                    $datosDeVidaNuevo->ientcel  = $ientcelos;
                    $datosDeVidaNuevo->iserv    = $intEntreServ;
                    $datosDeVidaNuevo->iee      = $ieeDifDias; 
                    $datosDeVidaNuevo->id_finca = $id_finca;

                $datosDeVidaNuevo->save();
                

                $datosDeVidaNuevo2 = new \App\Models\sgdatosvida;

                    $datosDeVidaNuevo2->id_serie    = $id_serie;
                    $datosDeVidaNuevo2->seriem      = $series->serie;
                    $datosDeVidaNuevo2->fecha       = $request->fnacmuerte2;
                    $datosDeVidaNuevo2->caso        = $casoM;
                    $datosDeVidaNuevo2->nservicios  = $series->nservi;
                    $datosDeVidaNuevo2->pesps       = $pesops;
                    $datosDeVidaNuevo2->edadps      = $edadPservicio;
                    $datosDeVidaNuevo2->codp        = $codpadre;
                    $datosDeVidaNuevo2->edadpp      = $edadPp;

                    $retVal = (!($request->mesesprenez==null))? ($request->mesesprenez*30) : $request->dias_prenez;
                    
                    $datosDeVidaNuevo2->diapr       = $retVal;
                    $datosDeVidaNuevo2->ncelos      = $nroCelos;
                    $datosDeVidaNuevo2->edadpc      = $edadpc;

                    $datosDeVidaNuevo2->fecas       = $fechEstSecado;

                    $datosDeVidaNuevo2->ientpar     = $intentpart; 
                    $datosDeVidaNuevo2->ientcel     = $ientcelos;
                    $datosDeVidaNuevo2->iserv       = $intEntreServ;
                    $datosDeVidaNuevo2->iee         = $ieeDifDias; 

                    $datosDeVidaNuevo2->id_finca    = $id_finca;

                $datosDeVidaNuevo2->save();

                # Buscamos el numero de partos que lleva el vientre
                $countparto =  DB:: table('sgpartos')
                        ->where([
                                ['id_finca','=',$id_finca],
                                ['id_serie','=',$id_serie],
                                ])
                        ->count(); 
                #
                $partoRegistro = DB::table('sganims')
                      ->where([
                               ['id_finca','=', $id_finca],
                               ['id','=',$id_serie], 
                              ])
                      ->update(['nparto'        =>$countparto,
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
                                'frealpre'      =>$tiempoRealPrenez,
                                'updated_at'    =>$timesTamps]);
        }

        #Actualizamos el lote de la madre por reasignacion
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
                    ['fepre','=',$fepre],
                    ])
            ->update([
                      'pre_culminada'=> $culmino,
                      'frealpre'      =>$tiempoRealPrenez,
                      'updated_at'  =>$timesTamps  
                    ]);

        $upadatePrenezHist = DB::table('sgprenhez_historicos')
            ->where([
                    ['id_serie',$id_serie],
                    ['id_finca',$id_finca],
                    ])
            ->whereDate('fepre','=',$fepre)
            ->update([
                      'pre_culminada'=> $culmino,
                      'frealpre'      =>$tiempoRealPrenez,
                      'updated_at'   => $timesTamps 
                    ]);    

       return back()->with('msj', 'Registro agregado satisfactoriamente');       
            
    } /*Fin - Parto*/

 
    public function eliminar_parto($id_finca, $id_serie, $id_parto)
    {
        Gate::authorize('haveaccess','parto_ft.eliminar');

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

           $partoEliminar = \App\Models\sgparto::findOrFail($id_parto);

           $fecha= $partoEliminar->fecpar;

           try {

            $partoEliminar->delete();

            $countparto =  DB::table('sgpartos')
                ->whereDate('fecpar','=',$fecha)
                ->where('id_finca','=', $id_finca)
                ->count(); 
            /*    
            $nroparto = DB::table('sghistoricotemprepros')
                ->where('fecharegistro','=',$fecha)
                ->where('id_finca','=', $id_finca)
                #->where('id_ciclo','=', $id_ciclo)
                ->update(['nropart'=>$countparto]);
            */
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
            #Como se elimina el parto, Se debe eliminar de la tabla sganim la cría registrada    
            #Aqui se contempla la eliminación por fecha de parto = fecha de nacimiento
            
            $eliminarSerieHijo = DB::table('sganims')
                   ->where('id_finca','=',$id_finca)
                   ->whereDate('fnac','=',$fecha)
                   ->where('codmadre','=', $series->serie)
                   ->delete();          
            
            $nparto = $series->nparto - 1; 

            $ultimoparto = DB::table('sganims')
                   ->where([
                            ['id','=',$id_serie],
                            ['id_finca','=', $id_finca],
                            ])
                   ->update(['fecup'    =>$ultpar,
                             'nparto'   =>$nparto,
                             #Actualizamos la tipologia
                             'tipo'     =>$tipoNombre,
                             'id_tipologia'=>$idTipo,
                             #Actualizamos los parametros tipologicos
                             'prenada'  =>$prenada,
                             'parida'   =>$parida,
                             'tienecria'=>$tienecria,
                            
                             'criaviva' =>$criaviva, 
                             'ordenho'  =>$ordenho,
                             'detectacelo'=>$detectacelo,
                             'updated_at' =>$timesTamps]);   
            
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
            $status_updatePre = DB::table('sgprenhezs')
                ->where([
                        ['id_finca',$id_finca],
                        ['id_serie',$id_serie], 
                        ])
                ->whereDate('fepre',$fechaPrenez)    
                ->update(['pre_culminada'=>null,
                          'updated_at' => $timesTamps 
                         ]);
            
            # Null utilizamos el valor ya que por defecto equivale activo
            $status_update = DB::table('sgprenhez_historicos')
                ->where([
                        ['id_finca',$id_finca],
                        ['id_serie',$id_serie], 
                        ])
                ->whereDate('fepre',$fechaPrenez)    
                ->update(['pre_culminada'=>null,
                          'updated_at' => $timesTamps 
                         ]);

           return back()->with('mensaje', 'ok');     

       }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
    }


    /*
    *--> Controladores de Parto
    */
    public function aborto(Request $request, $id_finca, $id_serie)
    {
        
        Gate::authorize('haveaccess','aborto_ft');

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
        //$ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);

        $id_ciclo = null;

        $usuario = \App\Models\User::all();

        $tipomonta = \App\Models\sgtipomonta::get();

        $series = \App\Models\sganim::findOrFail($id_serie);

        $condicorpo = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

        $condiCorpoCria = \App\Models\sgcondicioncorporal::all();

        $loteEstrategico = \App\Models\sglote::where('id_finca', '=', $id_finca)
        ->where('tipo', '=', "Estrategico")->get();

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
            ->where('id_finca','=',$id_finca)
            ->paginate(5);

        $parto = \App\Models\sgparto::where('id_serie','=',$id_serie)
            ->where('id_finca','=',$id_finca)->paginate(7);

        $aborto = \App\Models\sgabor::where('id_serie','=',$id_serie)
            ->where('id_finca','=',$id_finca)->paginate(7); 
    
        $causa = \App\Models\sgcausamuerte::all();  
            /*
            * Aquí se obtiene los datos de la última preñez.
            */  
        $ultimaprenez = DB::table('sgprenhezs')  
            ->select(DB::raw('MAX(fregp) as ultprenez'))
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
            #$tm = Carbon::parse($ciclo->fechainicialciclo)->diffInDays($ciclo->fechafinalciclo);
            /*
            * Con el Valor de la feha del ultimo servicio se calcula la diferencia en días 
            * con Carbon y ver si está dentro del tipo del ciclo monta 
            */
            $diasServicio = Carbon::parse($ultservicio)->diffInDays(Carbon::now());

            if (!($ultservicio==null) and $diasServicio<45) {
                 $servicioActivo = 1;
            } else {
                $servicioActivo = 0;
            }
            /*
            * Con esto obtenermos el parametro tiempo de gestacion
            */
            $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $finca->id_finca)->get();
            
            if ($pR->count()>0){
                foreach ($pR as $key) {
                    //$tgesta = Tiempo de Gestación (días)
                    $tgesta = $key->tiempogestacion; 
                }
            }else{
                return back()->with('msj_p','pR');
            }
            
            $trimestreG = DB::table('sgtrimestregestacions')
                ->where([
                        ['especie_id',$especie_finca],
                        ])
                ->get();    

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
            *registrar aborto.
            */

            # Si no existe la preñez o es una preñez muy anitgua
            if (empty($ultpre) or ($ultpre==null) or ($tp>$tgesta)) {                
                //return back()->with('info', 'ok');
                       $prenhez     = null; 
                       $ieep        = null;
                       $ida         = null;
                       $festipre    = null;
                       $faprosecado = null; 
                       $faproparto  = null;
                       $diasprenez  = null;
                       $mesesprenez = null;

            } else {

                # Si existe y el tiempo de gestación es menor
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
                    #   $diasprenez = $key->dias_prenez;
                    #   $mesesprenez = $key->mesespre;
                   }
            }

            $mesesprenez = Carbon::now()->diffInMonths($ultpre);
            $diasprenez  = Carbon::now()->diffInDays($ultpre);

            $fechaHoy = Carbon::now()->format('Y-m-d');

            return view('reproduccionnatural.formulario_aborto', get_defined_vars());

    }

    public function crear_aborto(Request $request, $id_finca, $id_serie)
    {
        # return $request; 
    
        Gate::authorize('haveaccess','aborto_ft.crear');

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
        //  return $request; 

                # Validamos que no la serie no este en una temporada activa.
        # Si está en una temporada, no permita registrar la preñez desde el home 
        $serieEnMonta = DB::table('sgmontas')
            ->where([
                    ['id_serie',$id_serie],
                    ])
            ->get(); 

        #Comprobamos que exista la serie en la monta para luego obtener el lote    
        if ($serieEnMonta->count()>0) {

            foreach ($serieEnMonta as $key ) {
                $loteMonta_id = $key->id_lotemonta;
            }

            #Buscamos el lote de monta y verificamos si existe 
            $loteMonta = DB::table('sglotemontas')
                ->where([
                        ['id_lotemonta',$loteMonta_id],
                        ])
                ->get();
            
            if ($loteMonta->count()>0) {
            
              foreach ($loteMonta as $key) {
                   $ciclo_id = $key->id_ciclo; 
            
                }  
            
                #Con el Id del Ciclo Obtenemos el id de la temporada al cual pertenece
                $ciclo = DB::table('sgciclos')
                    ->where([
                            ['id_ciclo', $ciclo_id ],
                            ['id_finca', $id_finca],
                            ])
                    ->get();    
                
                if ($ciclo->count()>0) {
                    foreach ($ciclo as $key) {
                        $temp_reprod_id = $key->id_temp_reprod;
                    }

                    $statusTemp = DB::table('sgtempreprods')
                        ->where([
                                ['id', $temp_reprod_id],
                                ['id_finca', $id_finca],
                                ])
                        ->get();     
                    # Cteniendo el valor de la temporada recuperamos el campo la fecha de cierre y el estatus

                    if ($statusTemp->count()>0) {
                        foreach ($statusTemp as $key ) {
                            $fechaDefCierre = $key->fecdefcierre;                
                        }
                    # Una vez encntrado la temporada de la serie, enviamos el mensaje si se cumple
                    # la condicion de fecha de cierre. 
                    if ((is_null($fechaDefCierre))) {
                        #El mensaje esta serie está en una temporda activa
                        return back()->with('aborto', 'tempactiva');
                    }                    
                    }    
                }    
            }
        }    

        #$ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);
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

        $id_ciclo = null; 

        $tipomonta = \App\Models\sgtipomonta::get(); 

        $series = \App\Models\sganim::findOrFail($id_serie);

        $condicion = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

        $raza = \App\Models\sgraza::findOrFail($series->idraza);


        $estemporada = 0; #No es un aborto dentro de una temporada de monta.

        # Con esto obtenermos el parametro tiempo de gestacion
        
        $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $finca->id_finca)->get();
            
        foreach ($pR as $key) {
            //$tgesta = Tiempo de Gestación (días)
            $tgesta = $key->tiempogestacion; 
        }

        # Validamos los campos que utilizaremos

            $request->validate([
                'freg'  => ['required',],
                'causa' => ['required',],
                'tgv'   => ['required',],
            ]);

        /*    
        if (!($request->mesesprenez==null)) {
                $diap = $request->mesesprenez*30;//Es para llevar los meses a días. 
        } else {
                $diap = $request->diaprenez;
        }
        */

        $diap = Carbon::parse($request->festipre)->diffInDays($request->freg);

        # -> Guardamos en la tabla de Abortos los registros del form. 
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
        
        if( ($diap>$t2) /*and ($diap<=$t3)*/ ){

            $trimestre = $t3_name;
        }
   

        $caso = "ABORTO"; //hardcod

        # Buscamos la ultima preñez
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

        # Sacamos los valores para calcular la preñez #
        $fechaPrenez = Carbon::parse($request->freg)->subDay($diap)->format('Y-m-d');
        $fechAproxParto = Carbon::parse($fechaPrenez)->addDay($tgesta)->format('Y-m-d');
        $fechAproxSecado = Carbon::parse($fechAproxParto)->addDay($request->tsecado)->format('Y-m-d');
        #$ida = Carbon::parse($request->freg)->diffInDays(Carbon::parse($request->fecup));
        $ida = Carbon::parse($fechaPrenez)->diffInDays(Carbon::parse($request->fecup));

        $ieep = Carbon::parse($fechAproxParto)->diffInDays(Carbon::parse($request->fecup));
        

        #Sino existe la preñez, guardamos el registro de preñez y el de aborto
        #Si existe y es mayor al tiempo de gestación creamos la preñez y los datos de aborto
        if ( empty($ultprenez) or ($ultprenez==null) or ($diap>$tgesta) ) {
                
            # Registro de Preñez. 
            $prenezNueva = new \App\Models\sgprenhez;

            $prenezNueva->id_serie = $id_serie;
            $prenezNueva->serie = $request->serie;

            $prenezNueva->fecap = $fechAproxParto;
            $prenezNueva->fecas = $fechAproxSecado;
            $prenezNueva->fecser = $request->fecus;

            $prenezNueva->toropaj = null;
            $prenezNueva->nomi = null;
            $prenezNueva->torotemp = null;

            $prenezNueva->fregp = $request->freg; # es la fecha de registro de parto
            $prenezNueva->intdiaabi = $ida;
            $prenezNueva->intestpar = $ieep;
            $prenezNueva->pesopre = $request->pesoactual;
            $prenezNueva->dias_prenez = $diap;
            $prenezNueva->pesopre = $request->pesoactual;
            $prenezNueva->mesespre = $request->mesesprenez;

            $prenezNueva->metodo = $request->metodo_prenez;

            $festipre = $fechaPrenez;
            
            $prenezNueva->fepre = $festipre;
            $prenezNueva->id_ciclo = null;
            $prenezNueva->pre_culminada = 0; # no culmina la preñez
            $prenezNueva->id_finca = $id_finca;
            $prenezNueva->estemporada = $estemporada;

            try{
                $prenezNueva-> save();
                $prenez = 1;    
            }catch (\Illuminate\Database\QueryException $e){
               $prenez = 0; 
               return back()->with('mensaje', 'info');
            }

            # ->| Se registran Preñeces en el historial. 
            
            $historias = 0;

            $prenezHistorial = new \App\Models\sgprenhez_historico;

            $prenezHistorial->id_serie = $id_serie;
            $prenezHistorial->serie = $request->serie;

            $prenezHistorial->fecap = $fechAproxParto;
            $prenezHistorial->fecas = $fechAproxSecado;
            $prenezHistorial->fecser = $request->fecus;

            $prenezHistorial->toropaj = null;
            $prenezHistorial->nomi = null;
            $prenezHistorial->torotemp = null;

            $prenezHistorial->fregp = $request->freg;
            $prenezHistorial->intdiaabi = $ida;
            $prenezHistorial->intestpar = $ieep;
            $prenezHistorial->pesopre = $request->pesoactual;
            $prenezHistorial->dias_prenez = $diap;
            
            $prenezHistorial->mesespre = $request->mesesprenez;
                
            $festipre = $fechaPrenez;

            $prenezHistorial->metodo = $request->metodo_prenez;
            $prenezHistorial->fepre = $festipre;

            $prenezHistorial->id_ciclo = null;
            $prenezHistorial->id_finca = $id_finca;
            $prenezHistorial->pre_culminada = 0; # No culminada

            $prenezHistorial->estemporada = $estemporada;

            $prenezHistorial-> save(); 

            #Buscamos la tipologia actual 
            $tipoActual = \App\Models\sgtipologia::where('id_tipologia','=',$series->id_tipologia)->get();


            #Obtenemos todos parametros de la tipologia
            foreach ($tipoActual as $key ) {
                $tipologiaName = $key->nombre_tipologia;
                $edad          = $key->edad;
                $peso          = $key->peso;
                $destetado     = $key->destetado;
                $sexo          = $key->sexo;
                $nro_monta     = $key->nro_monta;
                $prenada       = $key->prenada;
                $parida        = $key->parida;
                $tienecria     = $key->tienecria;
                $criaviva      = $key->criaviva;
                $ordenho       = $key->ordenho;
                $detectacelo   = $key->detectacelo;
                $idtipo        = $key->id_tipologia;
            }

            #Actualizamos la tipologia anterior
            $tipoAnterior = $tipologiaName;

            $nroMonta = $series->nro_monta;
            
            # Actualizamos si se efecta la preñez.
            $tipologia= DB::table('sgtipologias')
                ->where([
                    #    ['edad','=',$edad],
                    #    ['peso','=',$peso],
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
                        ['id_especie','=',$especie_finca],
                        ])
                ->get();

                #Obteneos la tipologia nueva.   
                foreach ($tipologia as $key ) {
                    $tipologiaNueva = $key->nombre_tipologia;
                    $idtipoNueva = $key->id_tipologia;
                }   

                $idTipologiaNueva = $idtipoNueva;
                $nuevaTipologiaName = $tipologiaNueva;   

                # Se cuentan la cantidad de prenez que se registran a la fecha por la fecha de registro.
                
                $countprenez =  DB::table('sgprenhez_historicos')
                    ->where([
                            ['fregp','=',$request->fecharegistro],
                            ['id_finca','=', $id_finca],
                            ])
                    ->count(); 
                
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
                    ->where('id_finca','=',$id_finca)
                    ->where('id_serie','=',$id_serie)
                    ->get();

                #Buscamos el Numero de abortos que tiene la serie
                $nroServicios = DB:: table('sgservs')
                    ->where('id_finca','=',$id_finca)
                    ->where('id_serie','=',$id_serie)
                    ->get();        

                $npartos = $nroParto->count(); 
                $nabortos = $nroAborto->count();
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
                    ->update(['fnac'=>$series->fnac,
                              'tipologia'=>$nuevaTipologiaName,
                              'id_tipologia'=>$idTipologiaNueva,
                              'npartos'=>$npartos,
                              'nabortos'=>$nabortos,
                              'nservicios'=>$nservicios,
                              'lote'=>$series->lote,
                              'observacion'=>$series->observa,
                              'faproxparto'=>$request->faproparto,
                              'IDA'=>$request->ida,
                              'fepre'=>$request->festipre,
                              'fecs'=>$fecsistema,
                              'fecup'=>$request->fecharegistro,
                              'vaquera'=>null,    
                              'id_finca'=>$id_finca,
                              'updated_at' =>$timesTamps]); 
                
                }catch (\Illuminate\Database\QueryException $e){
                    return back()->with('mensaje', 'error');
                }       
                        
                } else {

                $mvMadreNueva = new \App\Models\sgmvmadre;

                $mvMadreNueva->id_serie = $id_serie;
                $mvMadreNueva->codmadre = $series->serie;
                $mvMadreNueva->fnac = $series->fnac;
                $mvMadreNueva->tipologia = $nuevaTipologiaName;
                $mvMadreNueva->id_tipologia = $idTipologiaNueva;
                $mvMadreNueva->npartos = $npartos;
                $mvMadreNueva->nabortos = $nabortos;
                $mvMadreNueva->nservicios = $nservicios;
                $mvMadreNueva->lote = $series->lote;
                $mvMadreNueva->observacion = $series->observa;
                $mvMadreNueva->faproxparto = $request->faproparto;
                $mvMadreNueva->IDA = $request->ida;
                $mvMadreNueva->fepre = $request->festipre;
                $mvMadreNueva->fecs = $fecsistema;
                $mvMadreNueva->fecup = $request->fecharegistro;
                $mvMadreNueva->vaquera = null;
                $mvMadreNueva->id_finca = $id_finca;

                $mvMadreNueva->save();  
            
            }
            # FIN mvmadres

            # Actualizamos la tabla sgmv1
            $casoP = "PREÑ"; //hardcode
            
            $mv1Nueva = new \App\Models\sgmv1;
            $mv1Nueva->id_serie = $id_serie;
            $mv1Nueva->codmadre = $series->serie;
            $mv1Nueva->serie_hijo = null;
            $mv1Nueva->caso = $casoP;
            $mv1Nueva->id_finca = $id_finca;

            $mv1Nueva->save();  

                    # Fin de Tabla sgmv1
                            
                    # Actualiza el campo fecha del último Preñez y la tipologia . 
                
            $ultimaPrenez = DB::table('sganims')
                ->where('id','=',$request->idserie)
                ->where('id_finca','=', $id_finca)
                ->update(['fecupre'=>$request->fecharegistro,
                          'tipo'=>$nuevaTipologiaName,
                          'id_tipologia'=>$idTipologiaNueva,
                          'tipoanterior'=>$tipoAnterior,
                          'updated_at'  =>$timesTamps
                        ]);


            # Registro de Aborto 
            $abortoNuevo = new \App\Models\sgabor;

            $abortoNuevo->id_serie = $id_serie;
            $abortoNuevo->serie = $request->serie;
            $abortoNuevo->fecr = $request->freg;
            $abortoNuevo->diap = $diap;
            $abortoNuevo->causa = $request->causa;
            $abortoNuevo->obser = $request->observacion;
            $abortoNuevo->trimestre = $trimestre;
            $abortoNuevo->tgv = $request->tgv;

            $abortoNuevo->id_ciclo = $id_ciclo;
            $abortoNuevo->id_finca = $id_finca;
            $abortoNuevo->estemporada = $estemporada;

            try{
                $abortoNuevo-> save();
                #Se Cambian los parametros tipologicos para cambio e tipologia
                $pario = 1;  
                    $tienesucria = 1; // Equivale a No Culminó su tiempo de Gestación
                    $crianacioviva = 0; 
                    $prenez = 0;    
                }catch (\Illuminate\Database\QueryException $e){
                    #Se devuelven los cambios en caso de haber un error.
                    $pario = 1;  
                    $tienesucria = 0;
                    $crianacioviva = 1; 
                    $prenez = 1;
                    return back()->with('mensaje', 'info');
                }                   

            } else {
                # Si existe la preñez y es menor al tiempo de gestación, guardamos el registro de aborto
                $abortoNuevo = new \App\Models\sgabor;

                $abortoNuevo->id_serie = $id_serie;
                $abortoNuevo->serie = $request->serie;
                $abortoNuevo->fecr = $request->freg;
                $abortoNuevo->diap = $diap;
                $abortoNuevo->causa = $request->causa;
                $abortoNuevo->trimestre = $trimestre;
                $abortoNuevo->tgv = $request->tgv;

                $abortoNuevo->obser = $request->observacion;

                $abortoNuevo->id_ciclo = $id_ciclo;
                $abortoNuevo->id_finca = $id_finca;
                $abortoNuevo->estemporada = $estemporada;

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
                        return back()->with('mensaje', 'info');
                } 

                $updateprenez = DB::table('sgprenhezs')
                    ->where([
                            ['id_serie',$id_serie],
                            ['id_finca',$id_finca],
                            ['fepre','=',$ultprenez],
                            ])
                    ->update([
                              'pre_culminada' =>0, # No culminó la preñez
                              'razon'         =>'AB'    
                             ]);   

                 $updateprenezHist = DB::table('sgprenhez_historicos')
                    ->where([
                            ['id_serie',$id_serie],
                            ['id_finca',$id_finca],
                            ['fepre','=',$ultprenez],
                            ])
                    ->update([
                              'pre_culminada' => 0, # No culminó la preñez 
                              'razon'         =>'AB' # tipificamos la prenez con AB = Aborto     
                             ]);    
        }
        /*
        * Se cuentan la cantidad de prenez que se registran a la fecha por la fecha de registro.
        */
        $countaborto =  DB::table('sgabors')
             ->where('fecr','=',$request->freg)
             ->where('id_finca','=', $id_finca)
             ->where('estemporada','=', $estemporada)
             ->count(); 
        /*
        * Aqui actualizamos la Tipologia en caso de una aborto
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

            # Serie PÑ con Cria
            if( ($edad>0) && ($destetado==1) && ($nro_monta>=0) && ($prenada==1) && ($parida==1) && ($tienecria==1) && ($criaviva==1) && ($ordenho==0) && ($detectacelo==0) && ($sexo==0) ){ 
                $prenada    = 0;
                $parida     = 1;
                $tienecria  = 1;
                $criaviva   = 1;
                
            }


        # Actualizamos si se efectua el parto.
        $tipologia= DB::table('sgtipologias')
            #->where('edad','=',$edad)
            #->where('peso','=',$peso)
            ->where('destetado','=',$destetado)
            ->where('sexo','=',$sexo)
            ->where('nro_monta','<=',$nroMonta) //Revisar aqui
            ->where('prenada','=',$prenez)
            ->where('parida','=',$pario)
            ->where('tienecria','=',$tienecria)
            ->where('criaviva','=',$criaviva)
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
                ->where('estemporada','=', $estemporada)
                ->where('id_serie','=',$id_serie)
                ->get();

            $nroCelos = $celos->count();    
            /*
            * Ubicamos fecha del primer celo y la edad que se tenia en el primer celo
            */
            $fechaPrimerCelo = DB::table('sgcelos')
                ->select(DB::raw('MIN(fechr) as fecPrimerCelo'))
                ->where('id_finca', '=',$id_finca)
                ->where('estemporada','=', $estemporada)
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
                ->where('estemporada','=', $estemporada)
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
                ->where('estemporada','=', $estemporada)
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

            $sghprodNuevo->nciclo = null;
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
            $datosDeVidaNuevo->iee = $ieeDifDias; 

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
                         'pre_culminada'=>0,
                         'fechculm'     =>$request->freg,
                         'razon'         =>'AB' # HARDCORD AB = Clasifica la no culminacion por aborto 
                         ]); 

            # Se actualiza a 0 = False, es decir no culmino su preñez.
            $updateHistPrenez = DB::table('sgprenhez_historicos')
                ->where([
                        ['id_finca',$id_finca],
                        ['id_serie',$id_serie],
                        ['fepre','=',$ultprenez],
                        ])
                ->update([
                         'pre_culminada'=>0,
                         'fechculm'     =>$request->freg,
                         'razon'         =>'AB' # HARDCORD AB = Clasifica la no culminacion por aborto 
                         ]);     
            
            /*
            * Buscamos la última fecha de aborto 
            */
            $ultimaFechaAborto = DB::table('sgabors')
                ->select(DB::raw('MAX(fecr) as ultaborto'))
                ->where('serie', '=', $series->serie)
                ->where('id_finca','=',$id_finca)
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
                          'updated_at' =>$timesTamps]);

            return back()->with('msj', 'Registro agregado satisfactoriamente');       
    } // /.fin de Aborto

    public function eliminar_aborto($id_finca, $id_serie, $id_aborto)
    {

        Gate::authorize('haveaccess','aborto_ft.eliminar');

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
                 ->where('fecr','=',$fecha)
                 ->where('id_finca','=', $id_finca)
                 ->count(); 
             /*
             $nroaborto = DB::table('sghistoricotemprepros')
             ->where('fecharegistro','=',$fecha)
             ->where('id_finca','=', $id_finca)
             ->where('id_ciclo','=', $id_ciclo)
             ->update(['nroabort'=>$countaborto]); */
            /*
            * Recalcular el numero de aborto y actualizar en la tabla sganim
            */
            $ultimaFechaAborto = DB::table('sgabors')
                ->select(DB::raw('MAX(fecr) as ultaborto'))
                ->where('serie', '=', $series->serie)
                ->where('id_finca','=',$id_finca)
                ->get();
            /*
            *->| Comprueba el ultimo aborto actualiza el campo Fecha ultimo aborto en la tabla sganims.  
            */  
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
                ->update(['pre_culminada'=>null, 'razon'=>null]); 

            # Se actualiza a null = Activo, es decir la preñez vuelve a estar activa.
            $updateUltPrenez = DB::table('sgprenhez_historicos')
                ->where([
                        ['id_finca',$id_finca],
                        ['id_serie',$id_serie],
                        ['fepre','=',$ultprenez],
                        ])
                ->update(['pre_culminada'=>null, 'razon'=>null]); 
                    

             
            # Aqui se debe ubicar la tipologia anterior y actualizar tanto el id como
            # el campo tipo
            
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

           $ultimoaborto = DB::table('sganims')
           ->where('id','=',$id_serie)
           ->where('id_finca','=', $id_finca)
           ->update(['fecua'=>$ultabor,
                     'nabortoreport'=>$countaborto,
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
                     'updated_at'=>$timesTamps]);    

           return back()->with('mensaje', 'ok');     

       }catch (\Illuminate\Database\QueryException $e){
        return back()->with('mensaje', 'error');
        }

    }




 /*
    *--> Controladores de Parto no Culminado
    */


    public function partonc(Request $request, $id_finca, $id_serie)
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
        #$temp_reprod = \App\Models\sgtempreprod::findOrFail($id);

        $id_ciclo = null; 

        $usuario = \App\Models\User::all();

        $tipomonta = \App\Models\sgtipomonta::get();

        $series = \App\Models\sganim::findOrFail($id_serie);

        $condicorpo = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

        $condiCorpoCria = \App\Models\sgcondicioncorporal::all();

        $loteEstrategico = \App\Models\sglote::where('id_finca', '=', $id_finca)
        ->where('tipo', '=', "Estrategico")->get();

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

        $partonc = \App\Models\sgpartosnc::where('id_serie','=',$id_serie)
        ->where('id_ciclo','=',$id_ciclo)
        ->where('id_finca','=',$id_finca)->paginate(7); 

        $causa = \App\Models\sgcausamuerte::all();  
            /*
            * Aquí se obtiene los datos de la última preñez.
            */  
            $ultimaprenez = DB::table('sgprenhezs')  
            ->select(DB::raw('MAX(fregp) as ultprenez'))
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
           # $tm = Carbon::parse($ciclo->fechainicialciclo)->diffInDays($ciclo->fechafinalciclo);
            /*
            * Con el Valor de la feha del ultimo servicio se calcula la diferencia en días 
            * con Carbon y ver si está dentro del tipo del ciclo monta 
            */
            $diasServicio = Carbon::parse($ultservicio)->diffInDays(Carbon::now());

            if (!($ultservicio==null) and $diasServicio<45) {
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
                        return view('reproduccionnatural.formulario_partonc', get_defined_vars());
                    }
                }
            }

        }

  


    public function crear_partonc(Request $request, $id_finca, $id_serie)
    {
            //return $request; 

            #$ciclo = \App\Models\sgciclo::findOrFail($id_ciclo);
            $timesTamps = Carbon::now()->toDateTimeString();

            $finca = \App\Models\sgfinca::findOrFail($id_finca);

            $id_ciclo = null; 

            $tipomonta = \App\Models\sgtipomonta::get();

            $series = \App\Models\sganim::findOrFail($id_serie);

            $condicion = \App\Models\sgcondicioncorporal::findOrFail($series->id_condicion);

            $raza = \App\Models\sgraza::findOrFail($series->idraza);

                    # Validamos que no la serie no este en una temporada activa.
        # Si está en una temporada, no permita registrar la preñez desde el home 
        $serieEnMonta = DB::table('sgmontas')
            ->where('id_serie',$id_serie)
            ->get(); 

        #Comprobamos que exista la serie en la monta para luego obtener el lote    
        if ($serieEnMonta->count()>0) {

            foreach ($serieEnMonta as $key ) {
                $loteMonta_id = $key->id_lotemonta;
            }

            #Buscamos el lote de monta y verificamos si existe 
            $loteMonta = DB::table('sglotemontas')
                ->where('id_lotemonta',$loteMonta_id)
                ->get();
            
            if ($loteMonta->count()>0) {
            
              foreach ($loteMonta as $key) {
                   $ciclo_id = $key->id_ciclo; 
            
                }  
            
                #Con el Id del Ciclo Obtenemos el id de la temporada al cual pertenece
                $ciclo = DB::table('sgciclos')
                    ->where('id_ciclo', $ciclo_id )
                    ->where('id_finca', $id_finca)
                    ->get();    
                
                if ($ciclo->count()>0) {
                    foreach ($ciclo as $key) {
                        $temp_reprod_id = $key->id_temp_reprod;
                    }

                    $statusTemp = DB::table('sgtempreprods')
                        ->where('id', $temp_reprod_id)
                        ->where('id_finca', $id_finca)
                        ->get();     
                    # Cteniendo el valor de la temporada recuperamos el campo la fecha de cierre y el estatus

                    if ($statusTemp->count()>0) {
                        foreach ($statusTemp as $key ) {
                            $fechaDefCierre = $key->fecdefcierre;                
                        }
                    # Una vez encntrado la temporada de la serie, enviamos el mensaje si se cumple
                    # la condicion de fecha de cierre. 
                    if ((is_null($fechaDefCierre))) {
                        #El mensaje esta serie está en una temporda activa
                        return back()->with('pnc', 'tempactiva');
                    }                    
                    }    
                }    
            }
        }    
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


            $estemporada = 0;     
            /*
            * -> Guardamos en la tabla de Abortos los registros del form. 
            */   
            $caso = "PART NC"; //hardcod

            $partoncNuevo = new \App\Models\sgpartosnc;

            $partoncNuevo->id_serie = $id_serie;
            $partoncNuevo->serie = $request->serie;
            $partoncNuevo->fecregistro = $request->freg;
            $partoncNuevo->diaprenez = $diap;
            $partoncNuevo->trimestre = $request->trimestre;
            $partoncNuevo->causa = $request->causa;
            $partoncNuevo->obser = $request->observacion;

            $partoncNuevo->id_ciclo = $id_ciclo;
            $partoncNuevo->id_finca = $id_finca;
            $partoncNuevo->estemporada = $estemporada;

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
                 #   ->where('edad','=',$edad)
                 #   ->where('peso','=',$peso)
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

                #$sghprodNuevo->id_temp_repr = $id; //Se guarda la temporada de reproduccion.
                $sghprodNuevo->nciclo = null;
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
                              'updated_at' =>$timesTamps]);

                return back()->with('msj', 'Registro agregado satisfactoriamente');       

    } // /.fin de Aborto

    public function eliminar_partonc($id_finca, $id_serie, $id_partonc)
    {

        $timesTamps = Carbon::now()->toDateTimeString();

        $finca=\App\Models\sgfinca::findOrFail($id_finca);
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
                ->count(); 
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
                         'updated_at' =>$timesTamps]);  

           return back()->with('mensaje', 'ok');     

       }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
    }


}

}
