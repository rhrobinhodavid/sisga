<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\DB;

use Illuminate\Pagination\Paginator;

use Illuminate\Validation\Rule;

use App\Models;
use App\Models\sganim;
use App\Models\User;

use Carbon\Carbon; 
use Carbon\CarbonPeriod;
use Barryvdh\DomPDF\Facade as PDF;

use Maatwebsite\Excel\Facades\Excel;

Use App\Http\Controllers\Controllers;

use Illuminate\Contracs\View\View;

use App\Exports\SeriesActivas;

use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;

use Illuminate\Support\Facades\Gate;
 
class PrenezRegister extends Controller
{
    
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
        $fechaServicio = null; 
        $tiempoServicio = -1; #hardcode para que pase a false y no cumpla con la condicion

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
            

            # Validamos los tiempos entre las fechas para ver cual es la mas aproximada entre las cercanas.                                                    
            if(!is_null($ultimoServicioMasCercano) && !is_null($vientreMachos) && ($ultimoServicioMasCercano->countAbsServicio<$vientreMachos->countAbsMonta) && ($ultimoServicioMasCercano->countAbsServicio<=$tiempoLimit) && ($ultimoServicioMasCercano->countAbsServicio<=$limTiempoHolgura)  ) {
        
                $toropaj     = $ultimoServicioMasCercano->paju;
                $nomi        = $ultimoServicioMasCercano->nomi;
                # $estemporada = $ultimoServicioMasCercano->estemporada; 
                $tempid      = $ultimoServicioMasCercano->tempid; 
                $id_ciclo    = $ultimoServicioMasCercano->id_ciclo;
        
            } else {
                # && ($vientreMachos->countAbsMonta<=$tiempoHolgura)
                if(!is_null($vientreMachos) && ($vientreMachos->countAbsMonta<=$tiempoLimit) ){
                
                   # $estemporada        = 1;
                    $metodo             = $vientreMachos->tipomonta;
                    $id_ciclo           = $vientreMachos->id_ciclo;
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
                       
            #Aquí hacemos una pequeña validación para asegurarnos que existe el ultimo servicio     
            if ( !is_null($ultimoServicioMasCercano) && $ultimoServicioMasCercano->countAbsServicio<=$limTiempoHolgura) {
                #Si existe un servicio obtenemos la fecha de servicios
                $fechaServicio  = $ultimoServicioMasCercano->fecha;
                $toropaj        = $ultimoServicioMasCercano->paju;
                $nomi           = $ultimoServicioMasCercano->nomi;
                $tempid         = $ultimoServicioMasCercano->tempid; 
                $id_ciclo       = $ultimoServicioMasCercano->id_ciclo;
                #Calculamos con la fecha y dia la diferencia
                $diaActual      = $request->fecharegistro; 
                
                #1.- Aqui obtenemos la comparación de la fecha del ultimo servicio. 
                $tiempoServicio = Carbon::parse($fechaServicio)->diffInDays($diaActual); 

            } 

            # Despues de Comprobar la información de Monta indicamos que es un registro de temporada
            $estemporada    = 1;   

        }else{
      
               
            if ( !is_null($ultimoServicioMasCercano) && ($ultimoServicioMasCercano->countAbsServicio<=$tiempoLimit) && ($ultimoServicioMasCercano->countAbsServicio<=$limTiempoHolgura) ) {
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
 
        # Para Crear una preñez, primero se verifica que la serie no tenga
        # Un Registro de preñez en curso con tiempo de gestación menor al 
        # Parametro Configurado
        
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

    } #.end/Crear Prenez


}
