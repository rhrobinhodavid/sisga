<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use Illuminate\Validation\Rule;

use App\Models\User;
use App\Models\sgfinca as Finca;
use App\Models\Lote; 
use App\Models\sganim as Series;
use App\Models\sgdiagnosticpalpaciones as Diagnostico;
use App\Models\sgpatologia as Patologias;
use App\Models\sgtempreprod as TemporadaReproduccion;

use Carbon\Carbon; 
use Barryvdh\DomPDF\Facade as PDF;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;

class PalpacionesController extends Controller
{
     #Retorna  a la vista de pesaje general de animales
    public function jornada_palpaciones (Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','reproduccion.palpacion');

        $finca = Finca::findOrFail($id_finca);
 
        $lote = \App\Models\sglote::where('id_finca',$id_finca)->get();
 
        # Verificamos la relación finca->especie para poder usar el id 
        # y encontrar los pesos min, prom, y max de la tipologias.    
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
 
        $tipologia = \App\Models\sgtipologia::where([
                                                    ['id_especie',$especie_finca],
                                                    ])->get();
         
        #Obetenemos el peso min. 
        $pMin = $tipologia->min('peso');
        $pMax = $tipologia->max('peso');
        $pProm = $tipologia->avg('peso'); 
 
        $pGDiasDestete = \App\Models\sgparametros_ganaderia::all();
 
        #Aqui recorremos y obtenemos el parametro Dias de destete.
        foreach ($pGDiasDestete as $key ) {
            $diasDestete = $key->diasaldestete;
        }

        $slice_serie = explode(',',$request->serie);


        $slice_chip  = explode(',',$request->chiptid);   

        if ( !empty($request->serie) && !empty($request->chiptid) ) {
               
            return back()->with('mensaje','search'); 
        }

        $query = DB::table('sganims')            
            ->select(DB::raw('DATEDIFF(CURDATE(),sganims.fnac) as edaddias'),
                    DB::raw('ROUND(sganims.ultgdp,3) as ultgdp'), 
                     'sganims.id', 'sganims.serie','sganims.chipt_id','sganims.fnac', 'sganims.codmadre', 'sganims.fulpes','sganims.pesoactual','sganims.pesoi','sgrazas.nombreraza','sgcondicioncorporals.nombre_condicion','sganims.sexo','sgtipologias.nomenclatura as tipo','sganims.nombrelote','sganims.edad','sgtipologias.nomenclatura')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                ->join('sgrazas','sgrazas.idraza','=','sganims.idraza')
                ->join('sgcondicioncorporals','sgcondicioncorporals.id_condicion','=','sganims.id_condicion')
                ->where([
                    ['sganims.id_finca','=',$id_finca],
                    ['sganims.destatado','=',1], #aqui se valida que sean solamente animales destetado
                    ['sganims.status','=',1], # Solo que muestre aimales activos 
                    ['sganims.sexo',0],
                    ['sganims.pesoactual','>=',$pProm],
                    ['sganims.parida','>=',0],
                    ])
                ->orderBy('sganims.serie','ASC');
                          
                ($request->serie==null) ? "":$query->whereIn('sganims.serie',$slice_serie);
                ($request->chiptid==null) ? "":$query->whereIn('sganims.chipt_id',$slice_chip);
                ($request->codmadre==null) ? "":$query->where('sganims.codmadre','like',$request->codmadre."%");    
                ($request->lote==null) ? "":$query->where('sganims.nombrelote','=',$request->lote);     
        $series = $query->take(8)->get(); 
 
        $diagnostico = Diagnostico::all();

        $patologias = Patologias::all();

        $palpador   = User::all();


        $fechaHoy = Carbon::now()->format('Y-m-d');


        return view('info.jornada_palpaciones',get_defined_vars());
    }    

    public function save_palpaciones_generales (Request $request, $id_finca)
    {
     
       #return $request;
        
        # Validamos los campos.
        $request->validate([
             'id'           =>['required', ],
             'freg'         =>['required', ],
        ]);
         
        $timesTamps = Carbon::now()->toDateTimeString();
        # Con el Id_finca obtenemos la finca
        $finca = Finca::findOrFail($id_finca);
 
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
     
        $cont = count($request->id);

        for($i=0; $i < $cont; $i++){
          
            $series = \App\Models\sganim::findOrFail($request->id[$i]);

            # hardocode    
            $estemporada = 0;
            $tempID = null;
            $cicloID = null;
            
        
            if ($request->temporada) {
                
                $montaSerie = DB::table('sgmontas')
                ->where([
                        ['id_serie',$series->id],
                        ])
                ->orderBy('id','DESC')        
                ->first();

                $tempID = $montaSerie->tempid;
                $loteMonta = \App\Models\sglotemonta::findOrFail($montaSerie->id_lotemonta);
                $temporadaRepd = TemporadaReproduccion::findOrFail($tempID); 
                
                $estemporada = (is_null($temporadaRepd->fecdefcierre)) ?  1 : 0;
                $tempID = (is_null($temporadaRepd->fecdefcierre)) ? $tempID : null ;
                $cicloID = (is_null($temporadaRepd->fecdefcierre)) ? $loteMonta->id_ciclo : null ;
                
            }


            if (is_null($request->diagnostico[$request->id[$i]])) {
               return back()->with('palp','sindiag');
            }
       
            $diagnostico = $request->diagnostico[$request->id[$i]]; 

            if ($diagnostico==1) {
                # Si el vientre es diagnosticado prenado.
                $buscaPrenez = DB::table('sgprenhezs')
                    ->where([
                            ['id_finca',$id_finca],
                            ['id_serie',$series->id],
                            ['pre_culminada',null],
                            ])
                    ->get();

            # Validamos si existe
                if($buscaPrenez->count()>0){
                
                    #->|Se registran las palpaciones.
                    # HARDCODE 
                    $prenesConfirmada = "CP";

                    $palpacionNueva = new \App\Models\sgpalp;

                        $palpacionNueva->id_serie   = $series->id;
                        $palpacionNueva->serie      = $series->serie;
                        $palpacionNueva->fechr      = $request->freg;
                        $palpacionNueva->resp       = $request->palpador;
                        $palpacionNueva->eval       = $request->observa[$request->id[$i]];
                        # $palpacionNueva->prcita         = $request->prcita;
                        $palpacionNueva->id_diagnostico = $diagnostico;
                        $palpacionNueva->id_ciclo       = $cicloID;
                        $palpacionNueva->tempid         = $tempID;
                        $palpacionNueva->id_finca       = $id_finca;
                        $palpacionNueva->patologia      = $request->patologias[$request->id[$i]];
                        $palpacionNueva->diagnostico_status     = $prenesConfirmada;
                        $palpacionNueva->estemporada            = $estemporada;

                    $palpacionNueva-> save(); 

                #return back()->with('palp','cp');

                }else{

                # Guardamos la palpacion 
                
                    # ->|Se registran las palpaciones.
                    $prenesConfirmada = "NP";
                    $palpacionNueva = new \App\Models\sgpalp;

                        $palpacionNueva->id_serie   = $series->id;
                        $palpacionNueva->serie      = $series->serie;
                        $palpacionNueva->fechr      = $request->freg;
                        $palpacionNueva->resp       = $request->palpador;
                        $palpacionNueva->eval       = $request->observa[$request->id[$i]];

                        $palpacionNueva->id_diagnostico = $diagnostico;
                        $palpacionNueva->id_ciclo       = $cicloID;
                        $palpacionNueva->tempid         = $tempID;
                        $palpacionNueva->id_finca       = $id_finca;
                        $palpacionNueva->patologia      = $request->patologias[$request->id[$i]];
                        $palpacionNueva->diagnostico_status     = $prenesConfirmada;
                        $palpacionNueva->estemporada            = $estemporada;
                    
                    $palpacionNueva-> save(); 
            
                    # Enviamos el mensaje con la Fecha, Id_serie, el campo NP y redirigimos a la ventana de pre;ez.
                    #return back()->with('palp','prenez');
                }    

            }else{
                
                # Sino registramos la palpacion nada mas.
                $palpacionNueva = new \App\Models\sgpalp;

                    $palpacionNueva->id_serie   = $series->id;
                        $palpacionNueva->serie      = $series->serie;
                        $palpacionNueva->fechr      = $request->freg;
                        $palpacionNueva->resp       = $request->palpador;
                        $palpacionNueva->eval       = $request->observa[$request->id[$i]];

                        $palpacionNueva->id_diagnostico = $diagnostico;
                        $palpacionNueva->id_ciclo       = $cicloID;
                        $palpacionNueva->tempid         = $tempID;
                        $palpacionNueva->id_finca       = $id_finca;
                        $palpacionNueva->patologia      = $request->patologias[$request->id[$i]];
                        $palpacionNueva->estemporada            = $estemporada;
                
                $palpacionNueva-> save(); 
            }


        } # Endfor
        return back()->with('msj', 'ok'); 
    }


}
