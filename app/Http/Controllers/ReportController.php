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
//use Barryvdh\DomPDF\Facade as PDF;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use App\Models\sganim;
use Maatwebsite\Excel\Facades\Excel;
Use App\Http\Controllers\Controllers;
use Illuminate\Contracs\View\View;
use Illuminate\Support\Arr;
//use Maatwebsite\Excel\Concerns\FromCollection;
use App\Exports\SeriesActivas;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

use App\Models\sgfinca;
use App\Models\sgmv1;
use App\Models\sgmonta as Monta;
use App\Models\sgcelo;
use App\Models\sgprenhez_historico as HistoricoPrenez;
use App\Models\trabajocampo as Tc;
use App\Models\detalle_trabajo_campo as DetalleTc;
use App\Models\EntradaPajuela;
use App\Models\sghistsalidapaju;
use App\Models\PersonalReport;

use App\Models\sgdatosvida as DatosVida;

# Los exports de los reportes
use App\Exports\ProximasParir;
use App\Exports\PartosNoconcluidos;
use App\Exports\Abortos;
use App\Exports\Partos;
use App\Exports\Servicios;
use App\Exports\Celos;
use App\Exports\ManejoVientre;
use App\Exports\CatalogoGanado;
use App\Exports\CatalogoChip;
use App\Exports\CatalogoInseminacion;
use App\Exports\CatalogoPajuela;
use App\Exports\HistorialSalida;
use App\Exports\Transferencia;
use App\Exports\SeriesDestetar;
use App\Exports\PesoAjustado;
use App\Exports\SeriesProxPalpar;
use App\Exports\SeriesProxPalparParto;
use App\Exports\TemporadaReproduccion;
use App\Exports\PesoRegistrados;
use App\Exports\TrabajoCampo;
use App\Exports\InventarioAnimales;
use App\Exports\DetallePeso;
use App\Exports\CasosPendientes;
use App\Exports\RegistroDiarioLecheExport;
use App\Exports\PotreroExport;

#Export para los reportes personalizados
use App\Exports\PersonalizadoGanaderia;
use App\Exports\PersonReprodCelos;
use App\Exports\PersonReprodServicios;
use App\Exports\PersonReprodPalpaciones;
use App\Exports\PersonReprodPrenez;
use App\Exports\PersonReprodPartos;
use App\Exports\PersonReprodAbortos;
use App\Exports\PersonReprodPartosNoCulminados;
use App\Exports\IndicadoresReproductivos; 
use App\Exports\TrasladoPaju; 
use App\Exports\EntradaPajula; 
use App\Exports\HistPajula; 
use App\Exports\SeriesMuertas; 
use App\Exports\EstadisticasNacimientos;
use App\Exports\HistorialSecadoExport;
use App\Exports\SalidaDiariaLeche;
use App\Exports\LecheRebano;
use App\Exports\LactanciaEspecificaExport;
use App\Exports\AnaliticoProduccionExport;
use App\Exports\ProduccionEspecificoExport;
use App\Exports\ProximasSecarExport;
use App\Exports\RegistroPubliometrico;
use App\Exports\AjusteRemanenteExport;
use App\Exports\HabilidadExport;


use Illuminate\Support\Facades\Schema;

use Illuminate\Contracts\Queue\ShouldQueue;


class ReportController extends Controller
{
    /*
    *Aquí se introducen los controladores de los reportes
    */

    # Funcion que muestra el logo y corrige el error signal 11;
    public function muestraImagen ($url_logo)
    {
       
        # 1. Obtener la extension del archivo
        $urlLogo = $url_logo;
        $extFile = explode('.', $urlLogo);
        
        # Cuando se use el sistema en local habilitar este la linea de codigo
        # $imageData = file_get_contents(public_path($urlLogo));

        # Cuando se use el sistema en produccion habilitar este la linea de codigo
          $imageData = file_get_contents(asset($urlLogo));
        
        // Convertir la imagen a Base64
        $base64 = base64_encode($imageData);
        // Crear el string para la etiqueta <img>
        $logo = 'data:image/'.$extFile[1].';base64,' . $base64; // Cambia 'image/jpeg' según el tipo de imagen
        
        return $logo;

    }

   // Reporte de Registro de peso especifico
   public function report_pesoespecifico (Request $request,  $id_finca, $ser)
   {
         	
     	//dd($id_finca, $ser);
        $fechadereporte = Carbon::now();

        // dd($fechadereporte); 
        	
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        //A través del código serie se obtiene el id y lo pasamos al modelo
        $codserie = DB::table('sganims')->select('id')->where('serie', '=', $ser)->get();
        //recorremos el modelo y obtenemos el id este id lo pasamos al modelo de $serie.
        foreach ($codserie as $serieid) {
            $id= (int) $serieid->id;
        }

        $serie = \App\Models\sganim::findOrFail($id);

        $pesoreport = \App\Models\sgpeso::where('id_serie', '=', $serie->id)
            ->where('id_finca', '=', $finca->id_finca)
            ->get();

        $cantregistro=$pesoreport->count(); 
        $prompeso = collect($pesoreport)->avg('peso'); 

        $pdf = PDF::loadView('reports.pesoreport',compact('finca','serie','pesoreport','fechadereporte','cantregistro','prompeso'));  

        return $pdf->stream('Peso_Específico.pdf');
                
   }

   public function report_catalogoganado (Request $request,  $id_finca)
   {
         

        $fechadereporte = Carbon::now();
            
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

        $nombrefinca = $finca->nombre;
        
        $status = 1; //Series activas
         
         $tipologia = \App\Models\sgtipologia::where('id_especie',$especie_finca)
            ->get();

        $y = 'TIMESTAMPDIFF(YEAR, fnac, CURDATE())';
        $dt = $y.'*12';
        $months = 'TIMESTAMPDIFF(MONTH, fnac, CURDATE()) -'.$dt;

        $query = sganim::select('sganims.id','sganims.serie', 'sgrazas.nombreraza','sgcondicioncorporals.nombre_condicion', 'sganims.codmadre', 'sganims.edad','sgtipologias.nomenclatura', 'sganims.fnac','sganims.fecr','sganims.pesoi','sganims.nombrelote','sganims.sub_lote','sganims.codpadre', 'sganims.pajuela','sganims.fulpes','sganims.color_pelaje','sganims.observa','sganims.pesoactual', DB::raw($y." ".'as anho'), 
                 DB::raw($months." ".'as mes'),DB::raw('CAST(sgtransferencias.serie as SIGNED) as ordenserie') )
           ->join('sgrazas', 'sgrazas.idraza', '=', 'sganims.idraza')
           ->join('sgtipologias', 'sgtipologias.id_tipologia', '=', 'sganims.id_tipologia')
           ->join('sgcondicioncorporals', 'sgcondicioncorporals.id_condicion', '=', 'sganims.id_condicion')
           
           #->join('sgpalps','sgpalps.id_serie','=','sganims.id')
           ->where('sganims.id_finca','=',$id_finca)
           ->where('sganims.status','=',$status)
           # ->withCount('sgpalps as palps_count') # cuenta las relaciones
           ->withCount(['detalle_trabajo_campos as casospendientes_count' => function ($qrz) {
                    $qrz->where([
                                ['status',0],
                                ]);
            }])
          # ->with('sgpalps')
           ->withCount(['sgpalps as patologia_count' => function ($qry) {
                    $qry->where([
                                ['patologia', '<>', null],
                                ])
                        ->where('fechr',function ($qryz){
                            $qryz->select(DB::raw('MAX(fechr) as ultpalpa'))
                                 ->from('sgpalps')
                                 ->whereRaw('sgpalps.id_serie = sganims.id');
                        });
            }])
           
           /*
           ->withCount(['sgpalps as patologia_count' => function ($qry) {
                    $qry->where([
                                ['patologia', '<>', null],
                                ]);
            }])*/

           ->orderBy($request->orderby,$request->ordertype);
           
          ($request->tipo==null) ? "":$query->whereIn('sganims.id_tipologia',$request->tipo);
          ($request->desde==null) ? "":$query->whereDate('sganims.fnac','>=',$request->desde);
          ($request->hasta==null) ? "":$query->whereDate('sganims.fnac','<=',$request->hasta);
          ($request->lote==null) ? "":$query->where('sganims.nombrelote','=',$request->lote);
         
        $series = $query->get();   

        $cantregistro=$series->count(); 

        $pdf = PDF::loadView('reports.catalogodeganado',compact('nombrefinca','series','fechadereporte','cantregistro'));
    
            $pdf->setOptions([
                'margin-top'   => 45,
                'page-size'    => 'letter',
                'footer-center'  => '[page]',
                'header-html'  => view('layouts.headers.header_catalogodeganado',compact('nombrefinca','fechadereporte','cantregistro')), 
            ]);      

            
        return $pdf->download('Cátalogo_de_Ganado.pdf');
   }

   public function report_catalogoganadoinactivo (Request $request,  $id_finca)
   {
            
      $fechadereporte = Carbon::now();
            
      $finca = \App\Models\sgfinca::findOrFail($id_finca);
            
      $status = 0; //Series inactivas
           // $series = \App\Models\sganim::view();
            
 
      $series = DB::table('sganims')
                ->join('sgrazas', 'sgrazas.idraza', '=', 'sganims.idraza')
                ->join('sgtipologias', 'sgtipologias.id_tipologia', '=', 'sganims.id_tipologia')
                ->where('sganims.id_finca','=',$finca->id_finca)
                ->where('sganims.status','=',$status)->get();
 
      $cantregistro=$series->count(); 
                 
      return view('reports.catalogodeganadoinactivo',compact('finca','series','fechadereporte','cantregistro'));
   }

   public function report_catalogoganadopordestete (Request $request,  $id_finca)
   {
            
            $fechadereporte = Carbon::now();
            
            $finca = \App\Models\sgfinca::findOrFail($id_finca);
            
            $status = 1; //Series activas
        
            $series = DB::table('sganims')
                ->select('sganims.serie', 'sgrazas.nombreraza','sgcondicioncorporals.nombre_condicion', 'sganims.codmadre', 'sganims.edad','sgtipologias.nomenclatura', 'sganims.fnac', 'sganims.pesoi','sganims.nombrelote','sganims.sub_lote', DB::raw('DATE_ADD(sganims.fnac,INTERVAL 210 DAY) as fechaproxdestete'))
                ->join('sgrazas', 'sgrazas.idraza', '=', 'sganims.idraza')
                ->join('sgtipologias', 'sgtipologias.id_tipologia', '=', 'sganims.id_tipologia')
                ->join('sgcondicioncorporals', 'sgcondicioncorporals.id_condicion', '=', 'sganims.id_condicion')
                ->where('sganims.id_finca','=',$finca->id_finca)
                ->where('sganims.status','=',$status)
                ->where('sganims.destatado','=',0)->get();
 
            $cantregistro=$series->count(); 
        
            //return $series->all();      
            //$fecha = $series->pluck('fnac') + $fechadereporte;
            //return response()->json($fecha);
                 
           // set_time_limit(300);
            
            //$pdf = PDF::loadView('reports.catalogodeganadoinactivo',compact('finca','series','fechadereporte','cantregistro'));  

            //set_time_limit(300);

            //return $pdf->download('Cátalogo_de_Ganado_Inactivo.pdf');
              
            //return Excel::download(new SeriesActivas, 'Series_Activas.xlsx');  

           // dd($series);

           return view('reports.ganadopordestete',compact('finca','series','fechadereporte','cantregistro'));
   }

   public function report_catalogohemrepro (Request $request,  $id_finca)
   {
            
            $fechadereporte = Carbon::now();
            
            $finca = \App\Models\sgfinca::findOrFail($id_finca);
            
            $status = 1; //Series inactivas
            // $series = \App\Models\sganim::view();
            
 
            $series = DB::table('sganims')
                ->join('sgrazas', 'sgrazas.idraza', '=', 'sganims.idraza')
                ->join('sgtipologias', 'sgtipologias.id_tipologia', '=', 'sganims.id_tipologia')
                ->where('sganims.id_finca','=',$finca->id_finca)
                ->where('sganims.status','=',$status)
                ->where('sganims.sexo','=',0)
                ->where('sganims.destatado','=',1)->get();
 
            $cantregistro=$series->count(); 
            
           // return $series->all();            
           // set_time_limit(300);
            
            //$pdf = PDF::loadView('reports.catalogodeganadoinactivo',compact('finca','series','fechadereporte','cantregistro'));  

            //set_time_limit(300);

            //return $pdf->download('Cátalogo_de_Ganado_Inactivo.pdf');
              
            //return Excel::download(new SeriesActivas, 'Series_Activas.xlsx');  
            return view('reports.hembras_reprod',compact('finca','series','fechadereporte','cantregistro'));
   }

   public function report_transferencia (Request $request,  $id_finca)
   {
      
        #Enviamos un mensaje si el campo destino esta vacio

        if ($request->destino == null) {
            #Enviamos mensaje
            return back()->with('mensaje','info');  
        } 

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

        $nombrefinca = $finca->nombre;


        $query = DB::table('sgtransferencias')
                ->select(DB::raw('CAST(sgtransferencias.serie as SIGNED) as ordenserie'), 'sgtransferencias.serie','sgtransferencias.tipo','sgtransferencias.id_serie','sgtransferencias.fecs','sgtransferencias.codm','sgtransferencias.pesoactual','sgtransferencias.fulpes','sgtransferencias.lote','sgtransferencias.procede','sgtransferencias.destino','sgtransferencias.obser','sgtipologias.nomenclatura','sganims.chipt_id')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sgtransferencias.id_tipologia')
                ->join('sganims','sganims.id','=','sgtransferencias.id_serie')
                ->where('sgtransferencias.id_finca','=',$id_finca)
                ->orderBy($request->orderby,$request->ordertype);

                ($request->desde==null) ? "":$query->whereDate('sgtransferencias.fecs','>=',$request->desde);
                ($request->hasta==null) ? "":$query->whereDate('sgtransferencias.fecs','<=',$request->hasta);
      
                ($request->destino==null) ? "":$query->where('sgtransferencias.destino','=',$request->destino);

                ($request->tipo==null) ? "":$query->whereIn('sgtransferencias.id_tipologia',$request->tipo);

        $transfrealizada = $query->get(); 


        $fechadereporte = Carbon::now();
        
        $rangofechadesde = $request->desde;
        $rangofechahasta = $request->hasta;

    
        #Con el modelo finca obtenemos el id de la especie para filtrar
        #la tabla sgrazas. 

        $destino = \App\Models\sgfinca::all();
        
        $todasTipo = DB::table('sgtipologias')
            ->where([
                    ['id_especie',$especie_finca],
                    ])
            ->get();

        if(!is_null($request->tipo) ){
            $tipologia = \App\Models\sgtipologia::where('id_especie',$especie_finca)
            ->whereIn('id_tipologia',$request->tipo)->pluck('nombre_tipologia')->toArray();    
        }
            

        $valTipologia = (is_null($request->tipo)) ? $request->tipo : implode(',',$tipologia) ;  
    
        $motivo = \App\Models\sgmotivoentradasalida::where('tipo','=','Salida')->get(); 
        
        $cantregistro = $transfrealizada->count();


        $procede = $transfrealizada->pluck('procede')->first();
        $destino = $transfrealizada->pluck('destino')->first();
        $obser   = $transfrealizada->pluck('obser')->first();         
        
        # Variable para indicar Los filtros
        $r_destino    = $request->destino;
        $r_desde      = $request->desde;
        $r_hasta      = $request->hasta;
        $r_tipo       = $valTipologia;


        # Varianle que indica el campo de ordenamiento
        $r_orden        = $request->orderby;
        $r_ordertype    = $request->r_ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
       
        # Variables para el logo
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca   = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }

        if ($request->formato == "html") {
          
            return view('reports.xls.seriestransferidas',get_defined_vars());
        }

        if ($request->formato == "Pdf") {

            $pdf = PDF::loadView('reports.seriestransferidas',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'   => 15,
                'page-size'    => 'letter',
                'footer-center'  => '[page]',
                'footer-font-size' => 8,
                'header-html'  => view('layouts.headers.header_seriestransferidas',get_defined_vars()), 
            ]);
            
            return $pdf->download('Transferencias_Realizadas.pdf');
        }

        if ($request->formato == "xls") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new Transferencia ($finca,$transfrealizada,$fechadereporte,$cantregistro,$rangofechadesde, $rangofechahasta, $procede,$destino,$obser, $r_destino,$r_desde,$r_hasta,$r_tipo, $r_orden, $formato,$logoFinca,$logoSistema, $todasTipo, $r_ordertype), 'Transferencias_Realizadas.xlsx');
            
        }

    }

   #Vista para el reporte de Salida de Animales
   public function report_salida (Request $request,  $id_finca)
   {
            
        $query = DB::table('sgtransferencias')
            ->where('id_finca','=',$id_finca)
            ->orderBy($request->orderby,'ASC');

            ($request->desde==null) ? "":$query->whereDate('fecs','>=',$request->desde);
            ($request->hasta==null) ? "":$query->whereDate('fecs','<=',$request->hasta);
            ($request->destino==null) ? "":$query->where('destino','=',$request->destino);
            ($request->tipo==null) ? "":$query->where('id_tipologia','=',$request->tipo);

        $salidarealizada = $query->get(); 
            
        

      $fechadereporte = Carbon::now();
     
      $finca = \App\Models\sgfinca::findOrFail($id_finca);

      $destino = \App\Models\sgfinca::all();
      
      $tipologia = \App\Models\sgtipologia::where('id_finca','=',$id_finca)
         ->get();

      $motivo = \App\Models\sgmotivoentradasalida::where('tipo','=','Salida')->get(); 
     
      $cantregistro = $salidarealizada->count();

      return view('reports.seriesretiradas',compact('finca','salidarealizada','tipologia','destino','motivo','fechadereporte','cantregistro'));
   }


   # Reporte Principal de Catalago de ganado
   
    public function report_catalogoseries (Request $request,  $id_finca)
    {


        ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
        set_time_limit(3600);

        $status = 1; //Porque se muestran los animales activos en la finca.

        $fechadereporte = Carbon::now();
        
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

        $valPatologia = (is_null($request->tipo)) ? $request->tipo : implode(',',$request->tipo) ;

        $nombrefinca = $finca->nombre;
  
        $tipologia = \App\Models\sgtipologia::where('id_especie',$especie_finca)
            ->get();

        $y = 'TIMESTAMPDIFF(YEAR, sganims.fnac, CURDATE())';
        $dt = $y.'*12';
        $months = 'TIMESTAMPDIFF(MONTH, sganims.fnac, CURDATE()) -'.$dt;
        $difmonth = 'TIMESTAMPDIFF(MONTH, sganims.fnac, CURDATE())';
        $mt = $difmonth.'*31';
        $days = 'TIMESTAMPDIFF(DAY, sganims.fnac, CURDATE()) -'.$mt;
       
        $ida = 'TIMESTAMPDIFF(DAY, sganims.fecup, CURDATE())';
        $monthsPre = 'TIMESTAMPDIFF(MONTH, sgprenhezs.fepre, CURDATE())';

        $mtPre = $monthsPre.'*31';
        $preDays  = 'ABS(TIMESTAMPDIFF(DAY, sgprenhezs.fepre, CURDATE()) -'.$mtPre.')';


        $query = sganim::select('sganims.id','sganims.serie','sganims.chipt_id','sganims.destatado' ,'sgrazas.nombreraza','sgcondicioncorporals.nombre_condicion', 'sganims.codmadre', 'sganims.edad','sgtipologias.nomenclatura','sganims.id_tipologia','sganims.fnac','sganims.sexo' ,'sganims.fecr', 'sganims.pesoi','sganims.nombrelote','sganims.sub_lote','sganims.codpadre','sganims.pajuela' , 'sganims.fulpes','sganims.color_pelaje','sganims.observa','sganims.pesoactual','sgprenhezs.intdiaabi','sgprenhezs.fepre','sgprenhezs.pre_culminada', DB::raw($y." ".'as anho'), DB::raw($months." ".'as mes'), DB::raw($days." ".'as days'), DB::raw($ida." ".'as idacal'), DB::raw($monthsPre." ".'as mesespre'), DB::raw($preDays." ".'as predays'), DB::raw('CAST(sganims.serie AS SIGNED) as ordenserie'), DB::raw('CAST(sganims.codmadre AS SIGNED) as ordenmadre'), DB::raw('DATEDIFF(CURDATE(),sganims.fnac) as edadcal'), 'sganims.reg_asoc','sganims.lprod')
           ->join('sgrazas', 'sgrazas.idraza', '=', 'sganims.idraza')
           ->join('sgtipologias', 'sgtipologias.id_tipologia', '=', 'sganims.id_tipologia')
           ->join('sgcondicioncorporals', 'sgcondicioncorporals.id_condicion', '=', 'sganims.id_condicion')
           ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sganims.id')
           
           #->join('sgpalps','sgpalps.id_serie','=','sganims.id')
           ->where('sganims.id_finca','=',$id_finca)
           ->where('sganims.status','=',$status)
           # ->withCount('sgpalps as palps_count') # cuenta las relaciones
           ->withCount(['detalle_trabajo_campos as casospendientes_count' => function ($qrz) {
                    $qrz->where([
                                ['status',0],
                                ]);
            }])

           ->withCount(['sgpalps as patologia_count' => function ($qry) {
                    $qry->where([
                                ['patologia', '<>', null],
                                ])
                        ->where('fechr',function ($qryz){
                            $qryz->select(DB::raw('MAX(fechr) as ultpalpa'))
                                 ->from('sgpalps')
                                 ->whereRaw('sgpalps.id_serie = sganims.id');
                        });
            }])
           
           ->orderBy($request->orderby, $request->ordertype);
           
          ($request->tipo==null) ? "":$query->whereIn('sganims.tipo',$request->tipo);
          ($request->codmadre==null) ? "":$query->where('sganims.codmadre','=',$request->codmadre);
          #($request->codpadre==null) ? "":$query->where('sganims.codpadre','=',$request->codpadre);
          ($request->desde==null) ? "":$query->whereDate('sganims.fnac','>=',$request->desde);
          ($request->hasta==null) ? "":$query->whereDate('sganims.fnac','<=',$request->hasta);
          ($request->lote==null) ? "":$query->where('sganims.nombrelote','=',$request->lote);
         
        $series = $query->get(); 


        $cantregistro = $series->count();

        # Campos de la Cabecera

        # Variable para indicar que tipo de reporte se esta generando
        $r_tipo     = $valPatologia;
        $r_desde    = $request->desde;
        $r_hasta    = $request->hasta;
        $r_lote     = $request->lote;
        $r_codmadre    = $request->codmadre;
        $r_codpadre    = $request->codpadre;
        $r_pajuela     = null;

        # Varianle que indica el campo de ordenamiento
        $r_orden        = $request->orderby;
        $r_ordertype    = $request->ordertype;
        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        

        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca   = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }


        if ($request->formato == "html") {
          
          return view('reports.xls.catalogodeganado',get_defined_vars());
        }

        if ($request->formato == "Pdf") {

            $pdf = PDF::loadView('reports.catalogodeganado',get_defined_vars());
    
            $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'footer-font-size'  => 8,
                'header-html'  => view('layouts.headers.header_catalogodeganado',get_defined_vars()), 
            ]);
            
            return $pdf->download('Cátalogo_de_Ganado.pdf');
        }

        if ($request->formato == "xls") {
            

            return Excel::download(new CatalogoGanado($finca,$series,$fechadereporte,$cantregistro, $r_tipo, $r_desde, $r_hasta, $r_lote, $r_codmadre, $r_codpadre, $r_orden, $r_pajuela, $formato, $logoFinca, $logoSistema, $r_ordertype), 'Catalogo_de_Ganado.xlsx');
        }
    }
    
    public function report_catalogoserieschip (Request $request,  $id_finca)
    {
    
        $status = 1; //Porque se muestran los animales activos en la finca.

        $fechadereporte = Carbon::now();
        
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

        $valPatologia = (is_null($request->tipo)) ? $request->tipo : implode(',',$request->tipo) ;

        $nombrefinca = $finca->nombre;
  
        $tipologia = \App\Models\sgtipologia::where('id_especie',$especie_finca)
            ->get();

        $y = 'TIMESTAMPDIFF(YEAR, sganims.fnac, CURDATE())';
        $dt = $y.'*12';
        $months = 'TIMESTAMPDIFF(MONTH, sganims.fnac, CURDATE()) -'.$dt;
        $difmonth = 'TIMESTAMPDIFF(MONTH, sganims.fnac, CURDATE())';
        $mt = $difmonth.'*31';
        $days = 'TIMESTAMPDIFF(DAY, sganims.fnac, CURDATE()) -'.$mt;
        $monthsPre = 'TIMESTAMPDIFF(MONTH, sgprenhezs.fepre, CURDATE())';

        $ida = 'TIMESTAMPDIFF(DAY, sganims.fecup, CURDATE())';

        $mtPre = $monthsPre.'*31';
        $preDays  = 'ABS(TIMESTAMPDIFF(DAY, sgprenhezs.fepre, CURDATE()) -'.$mtPre.')';



        $query = sganim::select('sganims.id','sganims.serie','sganims.chipt_id','sganims.destatado' ,'sgrazas.nombreraza','sgcondicioncorporals.nombre_condicion', 'sganims.codmadre', 'sganims.edad','sgtipologias.nomenclatura','sganims.id_tipologia','sganims.fnac','sganims.sexo' ,'sganims.fecr', 'sganims.pesoi','sganims.nombrelote','sganims.sub_lote','sganims.codpadre','sganims.pajuela' , 'sganims.fulpes','sganims.color_pelaje','sganims.observa','sganims.pesoactual', 'sgprenhezs.intdiaabi','sgprenhezs.fepre','sgprenhezs.pre_culminada', DB::raw($y." ".'as anho'), DB::raw($months." ".'as mes'), DB::raw($preDays." ".'as predays'), DB::raw($days." ".'as days'),DB::raw($ida." ".'as idacal'), DB::raw($monthsPre." ".'as mesespre') ,DB::raw('CAST(sganims.serie AS SIGNED) as ordenserie'), DB::raw('CAST(sganims.codmadre AS SIGNED) as ordenmadre'), DB::raw('DATEDIFF(CURDATE(),sganims.fnac) as edadcal'),'sganims.reg_asoc','sganims.lprod')
           ->join('sgrazas', 'sgrazas.idraza', '=', 'sganims.idraza')
           ->join('sgtipologias', 'sgtipologias.id_tipologia', '=', 'sganims.id_tipologia')
           ->join('sgcondicioncorporals', 'sgcondicioncorporals.id_condicion', '=', 'sganims.id_condicion')
           ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sganims.id')

           #->join('sgpalps','sgpalps.id_serie','=','sganims.id')
           ->where('sganims.id_finca','=',$id_finca)
           ->where('sganims.status','=',$status)
           # ->withCount('sgpalps as palps_count') # cuenta las relaciones
           ->withCount(['detalle_trabajo_campos as casospendientes_count' => function ($qrz) {
                    $qrz->where([
                                ['status',0],
                                ]);
            }])

           ->withCount(['sgpalps as patologia_count' => function ($qry) {
                    $qry->where([
                                ['patologia', '<>', null],
                                ])
                        ->where('fechr',function ($qryz){
                            $qryz->select(DB::raw('MAX(fechr) as ultpalpa'))
                                 ->from('sgpalps')
                                 ->whereRaw('sgpalps.id_serie = sganims.id');
                        });
            }])
           /*
           ->withCount(['sgpalps as patologia_count' => function ($qry) {
                    $qry->where([
                                ['patologia', '<>', null],
                                ]);
            }])*/
           ->orderBy($request->orderby, $request->ordertype);
           
          ($request->tipo==null) ? "":$query->whereIn('sganims.tipo',$request->tipo);
          ($request->codmadre==null) ? "":$query->where('sganims.codmadre','=',$request->codmadre);
          ($request->codpadre==null) ? "":$query->where('sganims.codpadre','LIKE',"%".$request->codpadre."%");
          ($request->pajuela==null) ? "":$query->where('sganims.pajuela','LIKE',"%".$request->pajuela."%");
          ($request->desde==null) ? "":$query->whereDate('sganims.fnac','>=',$request->desde);
          ($request->hasta==null) ? "":$query->whereDate('sganims.fnac','<=',$request->hasta);
          ($request->lote==null) ? "":$query->where('sganims.nombrelote','=',$request->lote);
         
        $series = $query->get(); 

        $cantregistro = $series->count();

        # Variable para indicar que tipo de reporte se esta generando
        $r_tipo     = $valPatologia;
        $r_desde    = $request->desde;
        $r_hasta    = $request->hasta;
        $r_lote     = $request->lote;
        $r_codmadre    = $request->codmadre;
        $r_codpadre    = $request->codpadre;
        $r_pajuela     = $request->pajuela;    

        # Varianle que indica el campo de ordenamiento
        $r_orden        = $request->orderby;
        $r_ordertype    = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
       
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca   = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }
  

        if ($request->formato == "html") {
          
          return view('reports.xls.catalogodeganadochipt',get_defined_vars());
        }

        if ($request->formato == "Pdf") {

            $pdf = PDF::loadView('reports.catalogodeganadochipt',get_defined_vars());
    
            $pdf->setOptions([
                'margin-top'   => 15,
                'page-size'    => 'letter',
                'footer-center'  => '[page]',
                'footer-font-size'  => 8,
                'header-html'  => view('layouts.headers.header_catalogodeganadochipt',get_defined_vars()), 
            ]);
            
            return $pdf->download('Catálogo_de_Ganado_Chip.pdf');
        }

        if ($request->formato == "xls") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new CatalogoChip($finca,$series,$fechadereporte,$cantregistro,$r_tipo, $r_desde, $r_hasta, $r_lote, $r_codmadre, $r_codpadre, $r_orden, $r_pajuela ,$formato, $logoFinca, $logoSistema, $r_ordertype), 'Catalogo_de_Ganado_chipt.xlsx');

        }
    }

   public function report_pajuela (Request $request,  $id_finca)
   {

 

        $query = DB::table('sgpajus')
            ->where('id_finca','=',$id_finca)
            ->orderBy($request->orderby,$request->ordertype);

            if($request->tipe==1){
                ($request->tipe==1) ? $query->where('cant','>',0):"";
            }else if($request->tipe==2){
                ($request->tipe==2) ? $query->where('cant','=',0):"";    
            }else if ($request->tipe==0){
                 ($request->tipe==0) ? "":"";    
            }

            ($request->desde==null) ? "":$query->whereDate('fecr','>=',$request->desde);
            ($request->hasta==null) ? "":$query->whereDate('fecr','<=',$request->hasta);

            ($request->raza==null) ? "":$query->where('nombreraza','=',$request->raza);
            
            ($request->obser==null) ? "":$query->where('obser','LIKE',"%".$request->obser."%");
            ($request->serie==null) ? "":$query->where('serie','LIKE',"%".$request->serie);

            ($request->sexada==null) ? "":$query->where('sexada','=',$request->sexada);

        $pajuela = $query->get(); 
   
        # Obtenemos la disponibilidad de pajuela por raza.
        $dispPorRaza = $query->select('nombreraza', DB::raw('SUM(cant) as disp'))
                                 ->groupBy('nombreraza')
                                 ->get(); 
        

        $fechadereporte = Carbon::now();
        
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

        $raza = DB::table('sgrazas')
            ->where([
                    ['id_especie',$especie_finca],
                    ])
            ->get();


        $nombrefinca = $finca->nombre; 

        $cantregistro = $pajuela->count();

        $sumCant = $pajuela->sum('cant');
        $sumEntrada = $pajuela->sum('mini');
        $sumSalida  = $pajuela->sum('maxi');


        # Campos de la Cabecera

        # Variable para indicar Los filtros
        $r_serie    = $request->serie;
        $r_desde    = $request->desde;
        $r_hasta    = $request->hasta;
        $r_raza     = $request->raza;
        $r_sexada   = ($request->sexada) ? "SI" : "NO" ;
        $r_obser    = $request->obser;

        # Varianle que indica el campo de ordenamiento
        $r_orden = $request->orderby;
        $r_ordertype = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;

        # Variable para Indicar Tipe
        $tipe = $request->tipe;

        # Variables para Indicar los logos.
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca      = $this->muestraImagen($urlLogo);    
            $logoSistema    = $this->muestraImagen($urlLogoSistema); 
        }


        if ($request->formato == "html") {
          
            return view('reports.xls.catalogo_pajuela',get_defined_vars());
        }

        if ($request->formato == "Pdf") {

            $pdf = PDF::loadView('reports.catalogo_pajuela',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'    => 15,
                'page-size'     => 'letter',
                'footer-center'     => '[page]',
                'footer-font-size'  =>8,
                #'orientation'   => 'Landscape',
                'header-html'  => view('layouts.headers.header_catalogodepajuela',get_defined_vars()), 
            ]);
            
            return $pdf->download('Cátalogo_de_Pajuela.pdf');
        }

        if ($request->formato == "xls") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new CatalogoPajuela($finca,$pajuela,$fechadereporte,$cantregistro, $sumCant, $sumEntrada,  $sumSalida, $r_serie,$r_desde,$r_hasta, $r_raza, $r_obser, $r_orden, $formato, $tipe, $logoFinca,$logoSistema, $raza, $r_ordertype, $r_sexada, $dispPorRaza), 'Catalogo_de_Pajuela.xlsx');
        }
   }

   public function report_historialsalida (Request $request,  $id_finca)
   {   
        #Consulta de Salida.

        $y = 'TIMESTAMPDIFF(YEAR, sganims.fnac, CURDATE())';
        $dt = $y.'*12';
        $months = 'TIMESTAMPDIFF(MONTH, sganims.fnac, CURDATE()) -'.$dt;
        $edad = 'CONCAT('.$y.',"-",'.$months.')';

        

        $query = DB::table('sghsals')
                ->select('sghsals.serie','sganims.chipt_id','sghsals.fechs','sghsals.feche', 'sganims.pesoi','sghsals.procede','sghsals.peso','sghsals.motivo', 'sghsals.destino','sghsals.obser','sganims.tipo','sganims.codmadre','sganims.codpadre','sganims.pajuela','sganims.fecr','sgtipologias.nomenclatura','sghsals.obser','sganims.pesoactual','sganims.chipt_id' ,
                    DB::raw('DATEDIFF(sghsals.fechs, sganims.fecr) as difdia'),
                    DB::raw('ROUND(sganims.ultgdp, 3) as ultgdp'), 
                    DB::raw('CAST(sghsals.serie AS SIGNED) as ordenserie'),
                    DB::raw($edad." ".'as edadcal'), 
                    DB::raw($y." ".'as yearcal'),
                    DB::raw($months." ".'as monthcal'))
                ->join('sganims', 'sganims.id', '=', 'sghsals.id_serie')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                ->where('sghsals.id_finca','=',$id_finca)
                ->orderBy($request->orderby,$request->ordertype);
                ($request->serie==null) ? "":$query->where('sghsals.serie','=',$request->serie);
                ($request->motivo==null) ? "":$query->where('sghsals.id_motsal','=',$request->motivo);
                ($request->destino==null) ? "":$query->where('sghsals.destino','=',$request->destino);
                ($request->desde==null) ? "":$query->whereDate('sghsals.fechs','>=',$request->desde);
                ($request->hasta==null) ? "":$query->whereDate('sghsals.fechs','<=',$request->hasta);
                ($request->obser==null) ? "":$query->where('sghsals.obser','like',"%".$request->obser."%");

        $histsalida = $query->get();

        #Contador sobre la busqueda 
        $query_c = DB::table('sghsals')
                ->select('sghsals.serie','sghsals.feche', 'sganims.pesoi','sghsals.procede','sghsals.fechs','sghsals.peso','sghsals.motivo', 'sghsals.destino','sghsals.obser','sganims.tipo','sganims.codmadre','sganims.fecr','sgtipologias.nomenclatura','sghsals.obser',
                    DB::raw('DATEDIFF(sghsals.fechs, sganims.fecr) as difdia'),
                    DB::raw('ROUND(sganims.ultgdp, 3) as ultgdp'), 
                    DB::raw('CAST(sghsals.serie AS SIGNED) as ordenserie'))
                ->join('sganims', 'sganims.id', '=', 'sghsals.id_serie')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                ->where('sghsals.id_finca','=',$id_finca)
                ->orderBy($request->orderby,$request->ordertype);
                ($request->serie==null) ? "":$query_c->where('sghsals.serie','=',$request->serie);
                ($request->motivo==null) ? "":$query_c->where('sghsals.id_motsal','=',$request->motivo);
                ($request->destino==null) ? "":$query_c->where('sghsals.destino','=',$request->destino);
                ($request->desde==null) ? "":$query_c->whereDate('sghsals.fechs','>=',$request->desde);
                ($request->hasta==null) ? "":$query_c->whereDate('sghsals.fechs','<=',$request->hasta);
                ($request->obser==null) ? "":$query_c->where('sghsals.obser','like',"%".$request->obser."%");

        $histsalida_c = $query_c->get(); 

        $fechadereporte = Carbon::now();

        $rangofechadesde = $request->desde;
        $rangofechahasta = $request->hasta;
        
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

        $nombrefinca = $finca->nombre;

        $destino = \App\Models\sgfinca::all();
        
        $tipologia = \App\Models\sgtipologia::where('id_especie',$especie_finca)
            ->get();

        $motivo = \App\Models\sgmotivoentradasalida::where('tipo','=','Salida')->get(); 
        
        $cantregistro = $histsalida_c->count();

        if (is_null($request->motivo) or empty($request->motivo)) {
            $valMotivo = null; 
        }else{
            $motivoSalida = \App\Models\sgmotivoentradasalida::findOrFail($request->motivo);
            $valMotivo = $motivoSalida->nombremotivo;
        }
        
        # Campos de la Cabecera

        # Variable para indicar Los filtros
        $r_serie    = $request->serie;
        $r_desde    = $request->desde;
        $r_hasta    = $request->hasta;
        $r_motivo   = $valMotivo;
        $r_destino  = $request->destino;
        $r_obser    = $request->obser;

        # Varianle que indica el campo de ordenamiento
        $r_orden        = $request->orderby;
        $r_ordertype    = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }

       
        if ($request->formato == "html") {
          
          return view('reports.xls.hist_salida',get_defined_vars());
        }

        if ($request->formato == "Pdf") {

            $pdf = PDF::loadView('reports.hist_salida',get_defined_vars());

            $pdf->setOptions([
                'margin-top'   => 15,
                'page-size'    => 'letter',
                #'orientation'    => 'Landscape',
                'footer-center'  => '[page]',
                'footer-font-size' => 8,
                'header-html'  => view('layouts.headers.header_hist_salida',get_defined_vars()), 
            ]);

            return $pdf->download('Historial_de_Salida.pdf');
        }

        if ($request->formato == "xls") {
            
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


           return Excel::download(new HistorialSalida ($finca,$histsalida,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta, $r_serie,$r_desde,$r_hasta, $r_motivo, $r_destino, $r_obser, $r_orden,$formato,$logoFinca,$logoSistema, $r_ordertype), 'Historial_de_Salida.xlsx');
        }

    }

   public function report_movimientolote (Request $request,  $id_finca)
   {
      
      //return $request; 
      $query = DB::table('sghistlotes')
               ->where('id_finca','=',$id_finca)
               ->orderBy($request->orderby,'ASC');
               ($request->desde==null) ? "":$query->whereDate('fecharegistro','>=',$request->desde);
               ($request->hasta==null) ? "":$query->whereDate('fecharegistro','<=',$request->hasta);
               ($request->serie==null) ? "":$query->where('serie','=',$request->serie);

               $movimientolote = $query->get(); 

      $fechadereporte = Carbon::now();

      $rangofechadesde = $request->desde;
      $rangofechahasta = $request->hasta;
     

      $finca = \App\Models\sgfinca::findOrFail($id_finca);

      $cantregistro = $movimientolote->count();

      return view('reports.movimiento_lote',compact('finca','movimientolote','fechadereporte','cantregistro','rangofechadesde','rangofechahasta'));
   }

   # Reporte de Peso ajustado.
   public function report_pa (Request $request,  $id_finca)
   {
        
        # return $request; 

        $fechadereporte = Carbon::now()->subDay(1);

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre; 
        
        $sliceSerie = explode(',', $request->serie);


        if (!is_null($request->tipo)) {
            $tipologia = DB::table('sgtipologias')
                ->whereIn('id_tipologia',$request->tipo)
                ->pluck('nomenclatura');    
        }
            

        # Ubicamos las series para el analitico de peso.
        $query0 = DB::table('sganims')
                ->where([
                        ['id_finca',$id_finca],
                        ['status',1],
                        ['destatado',1],
                        ]);
                ($request->serie==null) ? "":$query0->whereIn('serie',$sliceSerie);
                ($request->sexo ==null) ? "":$query0->where('sexo','=',$request->sexo);
                ($request->tipo==null)  ? "":$query0->whereIn('id_tipologia',$request->tipo);

        $seriesSganims = $query0->pluck('id'); #get(); 
        


        if ($request->orderby =="sgtipologias.nomenclatura" || $request->orderby =="sganims.codmadre" || $request->orderby =="sgajusts.fecha" || $request->orderby =="sgajusts.pa1" || $request->orderby =="sgajusts.pa2" || $request->orderby =="sgajusts.pa3" || $request->orderby =="sgajusts.pa4") {
            
            $request->orderby = 'sgpesos.gdp';
        }

        if ($request->orderby =="peso" || $request->orderby =="gdp" || $request->orderby =="difdia") {
            
            $request->orderby = 'sgpesos.'.$request->orderby;
        }    

        # Sacaremos los promedios tanto para hembras y machos.

        $qry = DB::table('sgpesos')
                ->select('sgpesos.id_serie', 'sgpesos.serie','sgpesos.fecha','sgpesos.peso','sgpesos.gdp','sgpesos.id_finca','sgpesos.dias','sgpesos.pgan','sganims.sexo','sgpesos.difdia','sgpesos.destetado', DB::raw('CAST(sgpesos.serie AS SIGNED) as ordenserie'), 'sganims.status' )
                ->leftjoin('sganims', 'sganims.id','=', 'sgpesos.id_serie')
                ->where([
                        ['sgpesos.id_finca',$id_finca],
                        ['sganims.status',1],
                        ]);
                
                ($request->sexo==null) ? "":$qry->where('sganims.sexo',$request->sexo);

        $promediosPesos =  $qry->get();

        $gdpMax   = $promediosPesos->max('gdp');
        $gdpMed   = $promediosPesos->avg('gdp');
        $gdpMin   = $promediosPesos->min('gdp');
        

        $query1 = DB::table('sgpesos')
                ->select('sgpesos.id_serie', 'sgpesos.serie','sgpesos.fecha','sgpesos.peso','sgpesos.gdp','sgpesos.id_finca','sgpesos.dias','sgpesos.pgan','sgpesos.difdia','sgpesos.destetado','sgtipologias.nomenclatura',DB::raw('CAST(sgpesos.serie AS SIGNED) as ordenserie') )
               ->leftjoin('sganims', 'sganims.id','=', 'sgpesos.id_serie')
               ->join('sgtipologias', 'sgtipologias.id_tipologia','=', 'sganims.id_tipologia')
                ->where([
                        ['sgpesos.id_finca',$id_finca],
                        ['sgpesos.destetado','=',1],
                        ])
                ->orderBy('sgpesos.gdp','DESC');

                # Por defecto
                $query1->whereIn('sgpesos.id_serie',$seriesSganims);
               
        $pesosDestetes = $query1->get()->take(25);


        # Agregamos este valor para usar este Query agrupado
        \DB::statement("SET SQL_MODE=''");//this is the trick use it just before your query

        $query2 = DB::table('sgpesos')
                ->select('sgpesos.id_serie','sgpesos.serie','sgpesos.fecha','sgpesos.peso','sgpesos.gdp','sgpesos.id_finca','sgpesos.dias','sgpesos.pgan','sgpesos.difdia','sgpesos.destetado', 'sgtipologias.nomenclatura',DB::raw('MAX(sgpesos.fecha) as ulpeso'), DB::raw('CAST(sgpesos.serie AS SIGNED) as ordenserie'))
                ->leftjoin('sganims', 'sganims.id','=', 'sgpesos.id_serie')
                ->join('sgtipologias', 'sgtipologias.id_tipologia','=', 'sganims.id_tipologia')
                
                ->where([
                        ['sgpesos.id_finca',$id_finca],
                        ['sgpesos.destetado','=',0],
                        ])
                ->groupBy('sgpesos.id_serie')
                ->orderBy('sgpesos.gdp','DESC');
                # Por defecto
                $query2->whereIn('sgpesos.id_serie',$seriesSganims);
            
        $pesosNoDestetes = $query2->get()->take(25);        


       
        if ($request->orderby =="sgpesos.pgan" || $request->orderby =="sgpesos.dias" || $request->orderby =="sgpesos.gdp") {
            
            $request->orderby = 'sgajusts.pesdes';
        }

        if ($request->orderby =="sgpesos.peso"  || $request->orderby =="sgpesos.difdia") {
            # 'sgajusts.'.$request->orderby; 
            $request->orderby = str_replace('sgpesos', 'sgajusts', $request->orderby);
        }  


        $query = DB::table('sgajusts')
               ->select('sgajusts.id','sgajusts.fecha','sgajusts.id_serie','sgajusts.serie','sgajusts.sexo','sgajusts.pesdes', 'sgajusts.peso', 'sgajusts.difdia', 'sgajusts.difpeso', 'sgajusts.pesoi','sgajusts.pa1','sgajusts.c1','sgajusts.pa2','sgajusts.c2','sgajusts.pa3','sgajusts.c3', 'sgajusts.pa4','sgajusts.c4','sgajusts.gdp','sgajusts.idraza','sgajusts.fnac','sgajusts.lote','sgajusts.id_finca','sganims.codmadre','sganims.fecdes','sganims.tipo','sgtipologias.nomenclatura' ,'sganims.edad',
                    DB::raw('CAST(sgajusts.serie AS SIGNED) as ordenserie') )
               ->join('sganims','sganims.id','=','sgajusts.id_serie')
               ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
               ->where('sgajusts.id_finca','=',$id_finca)
               ->orderBy($request->orderby,$request->ordertype);

                $query->whereIn('sgajusts.id_serie',$seriesSganims);
                ($request->desde==null) ? "":$query->whereDate('sgajusts.fecha','>=',$request->desde);
                ($request->hasta==null) ? "":$query->whereDate('sgajusts.fecha','<=',$request->hasta);
                ($request->sexo==null) ? "":$query->where('sgajusts.sexo',$request->sexo);

        $ajust = $query->get(); 


        $queryClas = DB::table('sgpesos')
                ->select('sgpesos.id_serie', 'sgpesos.serie','sgpesos.fecha', 'sganims.codmadre','sgpesos.peso','sgpesos.gdp','sgpesos.id_finca','sganims.sexo','sganims.id_tipologia','sgtipologias.nomenclatura', DB::raw('AVG(sgpesos.gdp) as promgdp'), DB::raw('CAST(sgpesos.serie AS SIGNED) as ordenserie'), 'sganims.status')
                ->join('sganims', 'sganims.id','=', 'sgpesos.id_serie')
                ->join('sgtipologias', 'sgtipologias.id_tipologia','=', 'sganims.id_tipologia')
                ->where([
                        ['sgpesos.id_finca',$id_finca],
                        ['sganims.status',1]
                        ])
                ->groupBy('sgpesos.id_serie')
               ->orderBy('promgdp','DESC');
        
                $queryClas->whereIn('sgpesos.id_serie',$seriesSganims);
                
                ($request->desde==null) ? "":$queryClas->whereDate('sgpesos.fecha','>=',$request->desde);
                ($request->hasta==null) ? "":$queryClas->whereDate('sgpesos.fecha','<=',$request->hasta);
                ($request->sexo==null)  ? "":$queryClas->where('sganims.sexo',$request->sexo);

        $clasSerie = $queryClas->get();       

        $cantregistro=$ajust->count(); 
         
        $promPesoDestete = round(collect($ajust)->avg('pesdes'),2);
        $promPa1 = round(collect($ajust)->avg('pa1'),2);
        $promPa2 = round(collect($ajust)->avg('pa2'),2);
        $promPa3 = round(collect($ajust)->avg('pa3'),2);
        $promPa4 = round(collect($ajust)->avg('pa4'),2);

        # Variable para indicar Los filtros
        $r_sexo     = $request->sexo;
        $r_desde    = $request->desde;
        $r_hasta    = $request->hasta;
        $r_serie    = $request->serie;
        $r_tipo     = (!is_null($request->tipo) )? implode(',', $tipologia->toArray()) : null ;


        # Varianle que indica el campo de ordenamiento
        $r_orden     = $request->orderby;
        $r_ordenType = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }


 
        if ($request->formato == "html") {
          
          return view('reports.xls.pesoajustado',get_defined_vars());
        }

        if ($request->formato == "Pdf") {

            $pdf = PDF::loadView('reports.pesoajustado',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'footer-font-size'  => 8,
                'header-html'  => view('layouts.headers.header_pesoajustado',get_defined_vars()), 
            ]);
            
            return $pdf->download('Reporte_Peso_Ajustado.pdf');
        }

        
        if ($request->formato == "xls") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


             return Excel::download(new PesoAjustado ($finca,$ajust,$fechadereporte,$cantregistro,$promPesoDestete,$promPa1,$promPa2,$promPa3,$promPa4,$r_desde,$r_hasta, $r_orden, $formato,$logoFinca, $logoSistema, $r_sexo, $gdpMax, $gdpMed, $gdpMin, $clasSerie, $r_serie, $r_tipo, $r_ordenType, $pesosDestetes, $pesosNoDestetes), 'Reporte_Peso_Ajustado.xlsx');
        }


   }

   public function report_personal_ganaderia (Request $request,  $id_finca)
   {
   
        $fechadereporte = Carbon::now(); 

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre; 

        #Comprobamos que el request no venga en null
        #Guardamos las opciones de los campos en un array
        $option = collect($request->campo);

        $cont = $option->count();   

         #Validamos que se han seleccionado campos para mostrar
         if ($request->campo==null) {
         #Sino hay campos
            $indicador = 0; #false
            $cantregistro = 0;
            #Esto es para que la variable no pase en vacio
            $reportGanaderia = DB::table('sganims')
               ->select('sganims.serie','sgrazas.nombreraza','sganims.edad', 'sgtipologias.nomenclatura','sgtipologias.id_tipologia','sganims.codmadre','sganims.codpadre', 'sganims.fecr','sganims.sexo','sganims.pesoi','sganims.fnac','sganims.fulpes','sganims.pesodestete','sganims.fecdes','sganims.nombrelote','sganims.pesoactual', DB::raw('CAST(sganims.serie AS SIGNED) as ordenserie'))
                   ->join('sgrazas','sgrazas.idraza','=','sganims.idraza')
                   ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                   ->join('sgcondicioncorporals','sgcondicioncorporals.id_condicion','=','sganims.id_condicion')
                   ->where('sganims.id_finca','=',$id_finca)
                   ->orderBy($request->orderby,'ASC')
                   ->get(); 
            } else {

            $indicador = 1; #false

            $query = DB::table('sganims')
                  ->select('sganims.serie','sgrazas.nombreraza','sganims.edad', 'sgtipologias.nomenclatura','sgtipologias.id_tipologia','sganims.codmadre','sganims.codpadre', 'sganims.fecr','sganims.sexo','sganims.pesoi','sganims.fnac','sganims.fulpes','sganims.pesodestete','sganims.fecdes','sganims.nombrelote','sganims.pesoactual',
                      DB::raw('CAST(sganims.serie AS SIGNED) as ordenserie'))
                      ->join('sgrazas','sgrazas.idraza','=','sganims.idraza')
                      ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                      ->join('sgcondicioncorporals','sgcondicioncorporals.id_condicion','=','sganims.id_condicion')
                      ->where('sganims.id_finca','=',$id_finca)
                      ->where('sganims.status','=',1)
                      ->orderBy($request->orderby,'ASC');
                     ($request->tipo==null) ? "":$query->where('sganims.id_tipologia','=',$request->tipo);
                     ($request->frdesde==null) ? "":$query->whereDate('sganims.fecr','>=',$request->frdesde);
                     ($request->frhasta==null) ? "":$query->whereDate('sganims.fecr','<=',$request->frhasta);
                     ($request->pdesde==null) ? "":$query->where('sganims.pesoactual','>=',$request->pdesde);
                     ($request->phasta==null) ? "":$query->where('sganims.pesoactual','<=',$request->phasta);
                     ($request->fddesde==null) ? "":$query->whereDate('sganims.fecdes','>=',$request->fddesde);
                     ($request->fdhasta==null) ? "":$query->whereDate('sganims.fecdes','<=',$request->fdhasta);
            
                     $reportGanaderia = $query->get(); 
            }

        $cantregistro = $reportGanaderia->count();

        if ($request->formato == "html") {
          
          //return view('reports.xls.abortos',compact('nombrefinca','abortos','fechadereporte','cantregistro','rangofechadesde','rangofechahasta'));
          return view('reports.xls.person_ganaderia', compact('nombrefinca','reportGanaderia','fechadereporte','cantregistro', 'option','indicador'));  
        }

        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.person_ganaderia',compact('nombrefinca','reportGanaderia','fechadereporte','cantregistro', 'option','indicador'));
            
            $pdf->setOptions([
                'margin-top'   => 45,
                'page-size'    => 'letter',
                'footer-center'  => '[page]',
                'header-html'  => view('layouts.headers.header_person_ganaderia',compact('nombrefinca','fechadereporte','cantregistro')), 
            ]);

            return $pdf->download('Reporte_Personalizado_Ganderia.pdf');
        }

        if ($request->formato == "xls") {
            
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            return Excel::download(new PersonalizadoGanaderia($nombrefinca,$reportGanaderia,$fechadereporte,$cantregistro, $option,$indicador), 'Rerpote_Personalizado_Ganaderia.xlsx');
        }

    }    

    #Aqui Va el otro controlador de reporudccion.
    public function report_personal_reproduccion (Request $request,  $id_finca)
    {

        //return $request;

        $fechadereporte = Carbon::now(); 

        $finca = \App\Models\sgfinca::findOrFail($id_finca);
        $nombrefinca = $finca->nombre; 

        #Comprobamos que el request no venga en null
        #Guardamos las opciones de los campos en un array
        $option = collect($request->campo);

        $cont = $option->count();   
        #Celos
        if ($request->tipo=="t1") 
        {
            #Validamos que se han seleccionado campos para mostrar
            if ($request->campo==null) {
            #Sino hay campos
               $indicador = 0; #false
               $cantregistro = 0;
               #Esto es para que la variable no pase en vacio
               $reporteReproducion = DB::table('sgcelos')
                    ->select('serie','fechr','dias','resp','fecestprocel','intdiaabi',
                    DB::raw('CAST(serie AS SIGNED) as ordenserie'))  
                    ->where('id_finca','=',$id_finca)
                    ->orderBy($request->orderby,'ASC')
                    ->get(); 
               } else {

               $indicador = 1; #false

               $query = DB::table('sgcelos')
                        ->select('serie','fechr','dias','resp','fecestprocel','intdiaabi',
                        DB::raw('CAST(serie AS SIGNED) as ordenserie'))
                        ->where('id_finca','=',$id_finca)
                        ->orderBy($request->orderby,'ASC');
                        ($request->resp==null) ? "":$query->where('resp','=',$request->resp);

                        ($request->frdesde==null) ? "":$query->whereDate('fechr','>=',$request->frdesde);
                        ($request->frhasta==null) ? "":$query->whereDate('fechr','<=',$request->frhasta);
                        ($request->fpcdesde==null) ? "":$query->whereDate('fecestprocel','>=',$request->fpcdesde);
                        ($request->fpchasta==null) ? "":$query->whereDate('fecestprocel','<=',$request->fpchasta);
               
                        $reporteReproducion = $query->get(); 
               }

            $cantregistro = $reporteReproducion->count(); 
            
            if ($request->formato == "html") {
                
                return view('reports.xls.person_repro_celos', compact('nombrefinca','reporteReproducion','fechadereporte','cantregistro', 'option','indicador'));  
            }

            if ($request->formato == "Pdf") {
                $pdf = PDF::loadView('reports.person_repro_celos',compact('nombrefinca','reporteReproducion','fechadereporte','cantregistro','option','indicador'));
                
                $pdf->setOptions([
                    'margin-top'   => 45,
                    'page-size'    => 'letter',
                    'footer-center'  => '[page]',
                    'header-html'  => view('layouts.headers.header_person_reprod_celos',compact('nombrefinca','fechadereporte','cantregistro','option','indicador')), 
                ]);

                return $pdf->download('Reporte_Personalizado_Celos.pdf');
            }

            if ($request->formato == "xls") {
                
                ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
                set_time_limit(3600);

                return Excel::download(new PersonReprodCelos($nombrefinca,$reporteReproducion,$fechadereporte,$cantregistro,$option,$indicador), 'Rerporte_Personalizado_Reproducción_Celos.xlsx');
            }

        }
        #Servicios
        if ($request->tipo=="t2") 
        {
           #Validamos que se han seleccionado campos para mostrar
            if ($request->campo==null) {
            #Sino hay campos
               $indicador = 0; #false
               $cantregistro = 0;
               #Esto es para que la variable no pase en vacio
               $reporteReproducion = DB::table('sgservs')
                  ->select('sgservs.serie','sgservs.fecha','sgservs.toro','sgservs.paju','sgservs.snro','sgservs.peso','sgservs.nomi','sgservs.iers','sgservs.id_tipologia','sgtipologias.nomenclatura',
                      DB::raw('CAST(sgservs.serie AS SIGNED) as ordenserie'))
                      ->join('sgtipologias','sgtipologias.id_tipologia','=','sgservs.id_tipologia')
                      ->where('sgservs.id_finca','=',$id_finca)
                      ->orderBy($request->orderbys,'ASC')
                      ->get(); 
               } else {

               $indicador = 1; #false

               $query = DB::table('sgservs')
                     ->select('sgservs.serie','sgservs.fecha','sgservs.toro','sgservs.paju','sgservs.snro','sgservs.peso','sgservs.nomi','sgservs.iers','sgservs.id_tipologia','sgservs.edad','sgtipologias.nomenclatura',
                         DB::raw('CAST(sgservs.serie AS SIGNED) as ordenserie'))
                     ->join('sgtipologias','sgtipologias.id_tipologia','=','sgservs.id_tipologia')
                     ->where('sgservs.id_finca','=',$id_finca)
                     ->orderBy($request->orderbys,'ASC');

                        ($request->resp==null) ? "":$query->where('sgservs.nomi','=',$request->resp);
                        ($request->frdesde==null) ? "":$query->whereDate('sgservs.fecha','>=',$request->frdesde);
                        ($request->frhasta==null) ? "":$query->whereDate('sgservs.fecha','<=',$request->frhasta);
                        ($request->pdesde==null) ? "":$query->where('sgservs.peso','>=',$request->pdesde);
                        ($request->phasta==null) ? "":$query->where('sgservs.peso','<=',$request->phasta);
               
                        $reporteReproducion = $query->get(); 
               }

            $cantregistro = $reporteReproducion->count();

            if ($request->formato == "html") {
                
                return view('reports.xls.person_repro_servicios', compact('nombrefinca','reporteReproducion','fechadereporte','cantregistro', 'option','indicador'));
            }

            if ($request->formato == "Pdf") {
                $pdf = PDF::loadView('reports.person_repro_servicios',compact('nombrefinca','reporteReproducion','fechadereporte','cantregistro','option','indicador'));
                
                $pdf->setOptions([
                    'margin-top'   => 45,
                    'page-size'    => 'letter',
                    'footer-center'  => '[page]',
                    'header-html'  => view('layouts.headers.header_person_reprod_servicios',compact('nombrefinca','fechadereporte','cantregistro','option','indicador')), 
                ]);

                return $pdf->download('Reporte_Personalizado_Servicios.pdf');
            }

            if ($request->formato == "xls") {
                
                ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
                set_time_limit(3600);

                return Excel::download(new PersonReprodServicios($nombrefinca,$reporteReproducion,$fechadereporte,$cantregistro,$option,$indicador), 'Rerporte_Personalizado_Reproducción_Servicios.xlsx');
            }

        }

        if ($request->tipo=="t3") 
        {
           #Validamos que se han seleccionado campos para mostrar
            if ($request->campo==null) {
            #Sino hay campos
               $indicador = 0; #false
               $cantregistro = 0;
               #Esto es para que la variable no pase en vacio
               $reporteReproducion = DB::table('sgpalps')
                  ->select('sgpalps.serie','sgpalps.fechr','sgpalps.resp','sgpalps.eval','sgpalps.prcita','sgdiagnosticpalpaciones.id_diagnostico','sgdiagnosticpalpaciones.nombre','sgpalps.patologia',
                      DB::raw('CAST(sgpalps.serie AS SIGNED) as ordenserie'))
                  ->join('sgdiagnosticpalpaciones','sgdiagnosticpalpaciones.id_diagnostico','=','sgpalps.id_diagnostico')
                      ->where('sgpalps.id_finca','=',$id_finca)
                      ->orderBy($request->orderbyp,'ASC')
                      ->get(); 
               } else {

               $indicador = 1; #false

               $query = DB::table('sgpalps')
                  ->select('sgpalps.serie','sgpalps.fechr','sgpalps.resp','sgpalps.eval','sgpalps.prcita','sgdiagnosticpalpaciones.id_diagnostico','sgdiagnosticpalpaciones.nombre','sgpalps.patologia',
                      DB::raw('CAST(sgpalps.serie AS SIGNED) as ordenserie'))
                  ->join('sgdiagnosticpalpaciones','sgdiagnosticpalpaciones.id_diagnostico','=','sgpalps.id_diagnostico')
                      ->where('sgpalps.id_finca','=',$id_finca)
                      ->orderBy($request->orderbyp,'ASC');
                     ($request->frdesde==null) ? "":$query->whereDate('sgpalps.fechr','>=',$request->frdesde);
                     ($request->frhasta==null) ? "":$query->whereDate('sgpalps.fechr','<=',$request->frhasta);
                     ($request->diag==null) ? "":$query->where('sgpalps.id_diagnostico','=',$request->diag);
                     ($request->patol==null) ? "":$query->where('sgpalps.patologia','<=',$request->patol);
                     ($request->citadesde==null) ? "":$query->whereDate('sgpalps.prcita','>=',$request->citadesde);
                     ($request->citahasta==null) ? "":$query->whereDate('sgpalps.prcita','<=',$request->citahasta);
            
                     $reporteReproducion = $query->get(); 
               }

            $cantregistro = $reporteReproducion->count(); 
                        
            if ($request->formato == "html") {
                
                return view('reports.xls.person_repro_palpaciones', compact('nombrefinca','reporteReproducion','fechadereporte','cantregistro', 'option','indicador'));    
            }

            if ($request->formato == "Pdf") {
                
                $pdf = PDF::loadView('reports.person_repro_palpaciones',compact('nombrefinca','reporteReproducion','fechadereporte','cantregistro','option','indicador'));
                
                $pdf->setOptions([
                    'margin-top'   => 45,
                    'page-size'    => 'letter',
                    'footer-center'  => '[page]',
                    'header-html'  => view('layouts.headers.header_person_reprod_palpaciones',compact('nombrefinca','fechadereporte','cantregistro','option','indicador')), 
                ]);

                return $pdf->download('Reporte_Personalizado_Palpaciones.pdf');
            }

            if ($request->formato == "xls") {

                ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
                set_time_limit(3600);


                return Excel::download(new PersonReprodPalpaciones($nombrefinca,$reporteReproducion,$fechadereporte,$cantregistro,$option,$indicador), 'Rerporte_Personalizado_Reproducción_Palpaciones.xlsx');
            }

        }

        if ($request->tipo=="t4") 
        {
           #Validamos que se han seleccionado campos para mostrar
            if ($request->campo==null) {
            #Sino hay campos
               $indicador = 0; #false
               $cantregistro = 0;
               #Esto es para que la variable no pase en vacio
               $reporteReproducion = DB::table('sgprenhezs')
                    ->select('serie','fregp','fepre','fecser','toropaj','nomi','intdiaabi','intestpar','fecap','dias_prenez','torotemp','metodo',
                    DB::raw('CAST(serie AS SIGNED) as ordenserie'))
                    ->where('id_finca','=',$id_finca)
                    ->orderBy($request->orderbypre,'ASC')
                    ->get(); 
               } else {

               $indicador = 1; #false

               $mesdesde = $request->dpredesde/30;
               $meshasta = $request->dprehasta/30; 

               $query = DB::table('sgprenhezs')
                    ->select('serie','fregp','fepre','fecser','toropaj','nomi','intdiaabi','intestpar','fecap','dias_prenez','torotemp','metodo',
                    DB::raw('CAST(serie AS SIGNED) as ordenserie'))   
                      ->where('id_finca','=',$id_finca)
                      ->orderBy($request->orderbypre,'ASC');
                     ($request->frdesde==null) ? "":$query->whereDate('fregp','>=',$request->frdesde);
                     ($request->frhasta==null) ? "":$query->whereDate('fregp','<=',$request->frhasta);

                     ($request->fepartdesde==null) ? "":$query->whereDate('fecap','>=',$request->fepartdesde);
                     ($request->feparthasta==null) ? "":$query->whereDate('fecap','<=',$request->feparthasta);

                     ($request->dpredesde==null) ? "":$query->where('dias_prenez','>=',$request->dpredesde);
                     ($request->dprehasta==null) ? "":$query->where('dias_prenez','<=',$request->dprehasta);

                     ($request->dpredesde==null) ? "":$query->orWhere('mesespre','>=',$mesdesde);
                     ($request->dprehasta==null) ? "":$query->orWhere('mesespre','<=',$meshasta);
                     
                     ($request->fepredesde==null) ? "":$query->whereDate('fepre','>=',$request->fepredesde);
                     ($request->feprehasta==null) ? "":$query->whereDate('fepre','<=',$request->feprehasta);
            
                     $reporteReproducion = $query->get(); 
               }

            $cantregistro = $reporteReproducion->count(); 
                        
            if ($request->formato == "html") {
                
                return view('reports.xls.person_repro_prenez', compact('nombrefinca','reporteReproducion','fechadereporte','cantregistro', 'option','indicador'));                
            }

            if ($request->formato == "Pdf") {
                
                $pdf = PDF::loadView('reports.person_repro_prenez',compact('nombrefinca','reporteReproducion','fechadereporte','cantregistro','option','indicador'));
                
                $pdf->setOptions([
                    'margin-top'   => 45,
                    'page-size'    => 'letter',
                    'footer-center'  => '[page]',
                    'header-html'  => view('layouts.headers.header_person_reprod_prenez',compact('nombrefinca','fechadereporte','cantregistro','option','indicador')), 
                ]);

                return $pdf->download('Reporte_Personalizado_Preñez.pdf');
            }

            if ($request->formato == "xls") {

                ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
                set_time_limit(3600);

                return Excel::download(new PersonReprodPrenez($nombrefinca,$reporteReproducion,$fechadereporte,$cantregistro,$option,$indicador), 'Rerporte_Personalizado_Reproducción_Preñez.xlsx');
            }    
        }

        if ($request->tipo=="t5") 
        {
           #Validamos que se han seleccionado campos para mostrar
            if ($request->campo==null) {
            #Sino hay campos
               $indicador = 0; #false
               $cantregistro = 0;
               #Esto es para que la variable no pase en vacio
               $reporteReproducion = DB::table('sgpartos')
                      ->select('serie','tipo','estado','edad','fecup','fecpar','becer','sexo','sexo1','becer1','obspar','obspar1','ientpar','marcabec1','marcabec2','causanm','causanm1','obsernm','obsernm1',DB::raw('CAST(serie AS SIGNED) as ordenserie'))  
                      ->where('id_finca','=',$id_finca)
                      ->orderBy($request->orderbypa,'ASC')
                      ->get(); 
               } else {

               $indicador = 1; #false

   
               $query = DB::table('sgpartos')
                    ->select('serie','tipo','estado','edad','fecup','fecpar','becer','sexo','sexo1','becer1','obspar','obspar1','ientpar','marcabec1','marcabec2','causanm','causanm1','obsernm','obsernm1',DB::raw('CAST(serie AS SIGNED) as ordenserie'))  
                      ->where('id_finca','=',$id_finca)
                      ->orderBy($request->orderbypre,'ASC');
                     
                     ($request->fpartdesde==null) ? "":$query->whereDate('fecpar','>=',$request->fpartdesde);
                     ($request->fparthasta==null) ? "":$query->whereDate('fecpar','<=',$request->fparthasta);

                     ($request->condi==null) ? "":$query->where('marcabec1','=',$request->condi);
                     ($request->condi==null) ? "":$query->orWhere('marcabec2','=',$request->condi);

                     ($request->causa==null) ? "":$query->where('causanm','=',$request->causa);
                    // ($request->causa==null) ? "":$query->orWhere('causanm1','=',$request->causa);
            
                     $reporteReproducion = $query->get(); 
               }

            $cantregistro = $reporteReproducion->count(); 
                        
            if ($request->formato == "html") {

                return view('reports.xls.person_repro_parto', compact('nombrefinca','reporteReproducion','fechadereporte','cantregistro', 'option','indicador'));                
            }

            if ($request->formato == "Pdf") {
                
                $pdf = PDF::loadView('reports.person_repro_parto',compact('nombrefinca','reporteReproducion','fechadereporte','cantregistro','option','indicador'));
                
                $pdf->setOptions([
                    'margin-top'   => 45,
                    'page-size'    => 'letter',
                    'footer-center'  => '[page]',
                    'header-html'  => view('layouts.headers.header_person_reprod_partos',compact('nombrefinca','fechadereporte','cantregistro','option','indicador')), 
                ]);

                return $pdf->download('Reporte_Personalizado_Partos.pdf');
            }

            if ($request->formato == "xls") {

                ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
                set_time_limit(3600);


                return Excel::download(new PersonReprodPartos($nombrefinca,$reporteReproducion,$fechadereporte,$cantregistro,$option,$indicador), 'Rerporte_Personalizado_Reproducción_Partos.xlsx');
            } 

        }

        if ($request->tipo=="t6") 
        {
         #Validamos que se han seleccionado campos para mostrar
            if ($request->campo==null) {
            #Sino hay campos
               $indicador = 0; #false
               $cantregistro = 0;
               #Esto es para que la variable no pase en vacio
               $reporteReproducion = DB::table('sgabors')
                  ->select('serie','fecr','causa','diap','obser',DB::raw('CAST(serie AS SIGNED) as ordenserie'))      
                  ->where('id_finca','=',$id_finca)
                  ->orderBy($request->orderbya,'ASC')
                  ->get(); 
               } else {

               $indicador = 1; #false

   
               $query = DB::table('sgabors')
                    ->select('serie','fecr','causa','diap','obser',DB::raw('CAST(serie AS SIGNED) as ordenserie'))      
                    ->where('id_finca','=',$id_finca)
                    ->orderBy($request->orderbya,'ASC');
                     
                     ($request->fabordesde==null) ? "":$query->whereDate('fecr','>=',$request->fabordesde);
                     ($request->faborhasta==null) ? "":$query->whereDate('fecr','<=',$request->faborhasta);

                     ($request->causaabor==null) ? "":$query->where('causa','=',$request->causaabor);
                   
                     $reporteReproducion = $query->get(); 
               }

            $cantregistro = $reporteReproducion->count(); 
                        
            if ($request->formato == "html") {

                return view('reports.xls.person_repro_aborto', compact('nombrefinca','reporteReproducion','fechadereporte','cantregistro', 'option','indicador'));                
            }

            if ($request->formato == "Pdf") {
                
                $pdf = PDF::loadView('reports.person_repro_aborto',compact('nombrefinca','reporteReproducion','fechadereporte','cantregistro','option','indicador'));
                
                $pdf->setOptions([
                    'margin-top'   => 45,
                    'page-size'    => 'letter',
                    'footer-center'  => '[page]',
                    'header-html'  => view('layouts.headers.header_person_reprod_aborto',compact('nombrefinca','fechadereporte','cantregistro','option','indicador')), 
                ]);

                return $pdf->download('Reporte_Personalizado_Abortos.pdf');
            }

            if ($request->formato == "xls") {
                
                ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
                set_time_limit(3600);


                return Excel::download(new PersonReprodAbortos($nombrefinca,$reporteReproducion,$fechadereporte,$cantregistro,$option,$indicador), 'Rerporte_Personalizado_Reproducción_Abortos.xlsx');
            } 

        }

        if ($request->tipo=="t7") 
        {
           #Validamos que se han seleccionado campos para mostrar
            if ($request->campo==null) {
            #Sino hay campos
               $indicador = 0; #false
               $cantregistro = 0;
               #Esto es para que la variable no pase en vacio
               $reporteReproducion = DB::table('sgpartosncs')
                    ->select('serie','fecregistro','causa','diaprenez','trimestre','obser',
                    DB::raw('CAST(serie AS SIGNED) as ordenserie'))
                    ->where('id_finca','=',$id_finca)
                    ->orderBy($request->orderbypnc,'ASC')
                    ->get(); 
               } else {

               $indicador = 1; #false

   
               $query = DB::table('sgpartosncs')
                    ->select('serie','fecregistro','causa','diaprenez','trimestre','obser',
                    DB::raw('CAST(serie AS SIGNED) as ordenserie'))
                    ->where('id_finca','=',$id_finca)
                    ->orderBy($request->orderbypnc,'ASC');
                     
                     ($request->fpncdesde==null) ? "":$query->whereDate('fecregistro','>=',$request->fpncdesde);
                     ($request->fpnchasta==null) ? "":$query->whereDate('fecregistro','<=',$request->fpnchasta);
                     
                     ($request->causapnc==null) ? "":$query->where('causa','=',$request->causapnc);
                   
                     $reporteReproducion = $query->get(); 
               }

            $cantregistro = $reporteReproducion->count(); 
                        
             if ($request->formato == "html") {

                
            return view('reports.xls.person_repro_pn', compact('nombrefinca','reporteReproducion','fechadereporte','cantregistro', 'option','indicador'));
            }

            if ($request->formato == "Pdf") {
                
                $pdf = PDF::loadView('reports.person_repro_pn',compact('nombrefinca','reporteReproducion','fechadereporte','cantregistro','option','indicador'));
                
                $pdf->setOptions([
                    'margin-top'   => 45,
                    'page-size'    => 'letter',
                    'footer-center'  => '[page]',
                    'header-html'  => view('layouts.headers.header_person_reprod_pnc',compact('nombrefinca','fechadereporte','cantregistro','option','indicador')), 
                ]);

                return $pdf->download('Reporte_Personalizado_Preñez_No_Culminados.pdf');
            }

            if ($request->formato == "xls") {

                ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
                set_time_limit(3600);

                return Excel::download(new PersonReprodPartosNoCulminados($nombrefinca,$reporteReproducion,$fechadereporte,$cantregistro,$option,$indicador), 'Rerporte_Personalizado_Reproducción_Preñeces_No_Culminadas.xlsx');
            }
        }     
    }     


  
    # Reporte manejo de Vientre

    # Reporte manejo de Vientre
    public function report_manejo_vientre (Request $request, $id_finca)
    { 
        ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
        set_time_limit(3600);

        $finca = sgfinca::findOrFail($id_finca);   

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

        #Obtenemos el peso
        $tipologiaPeso = \App\Models\sgtipologia::where([
                ['id_especie',$especie_finca],
                ['sexo','=',0],
                ['destetado','=',1],
                ])->get();
        
        #Obetenemos el peso min. 
        $pMin   = $tipologiaPeso->min('peso');
        $pMax   = $tipologiaPeso->max('peso');
        $pProm  = $tipologiaPeso->avg('peso'); 

        if(!is_null($request->tipo)){
            #Obtenemos las tipologias segun filtro
            $tipologia = \App\Models\sgtipologia::where([
                    ['id_especie',$especie_finca],
                    ['sexo','=',0],
                    ['destetado','=',1],
                    ])
                ->whereIn('id_tipologia',$request->tipo)
                ->pluck('nombre_tipologia')->toArray();
        }

        $pR = \App\Models\sgparametros_reproduccion_animal::where([
                    ['id_finca',$id_finca],
                ])->get();

        foreach ($pR as $key) {
            #Tomamos el tiempo de Gestcións
            $tG = $key->tiempogestacion; 
        }


        #Obtenemos el tiempo de gestación determinado por finca
        $tG = round($tG/30,0);
    
        $nombrefinca = $finca->nombre; 
    
        $valSeries = explode(',', $request->serie);
        $valTipo = (is_null($request->tipo))? $request->tipo:implode(',',$tipologia);

      
        #Calculamos las fechas
        $y = 'TIMESTAMPDIFF(YEAR, sganims.fnac, CURDATE())';
        $dt = $y.'*12';
        $months = 'TIMESTAMPDIFF(MONTH, sganims.fnac, CURDATE()) -'.$dt;

        $mpre = 'TIMESTAMPDIFF(MONTH, sgprenhezs.fepre, CURDATE())';

        $ida = 'DATEDIFF(CURDATE(),sganims.fecup)';

        $fecaproxparto = 'DATE_ADD(sganims.fecupre, INTERVAL'." ". $tG." ".'MONTH)';

        
        #1.- Obtenemos las madres segun filtros
        # 
        $sqlquery = \App\Models\sganim::select(DB::raw($y." ".'as anho'), 
                        DB::raw($months." ".'as mes'), 
                        DB::raw($mpre." ".'as mesesprenada'),
                        DB::raw($ida." ".'as ida'),
                        DB::raw($fecaproxparto." ".'as fecaproxparto_s'),
                         'sganims.id','sganims.serie','sganims.fnac','sganims.edad', 'sganims.tipo','sganims.id_tipologia','sganims.nparto', 'sganims.npartonc','sganims.nabortoreport','sganims.nservi','sganims.nombrelote', 'sganims.observa','sganims.fecupre','sganims.fecs','sganims.fecup', 'sganims.fecupartonc','sganims.pesodestete','sgprenhezs.fecap as fecaproxparto','sgprenhezs.pre_culminada','sgprenhezs.intdiaabi' ,'sgprenhezs.toropaj', 'sgprenhezs.torotemp','sganims.fecus' , 
                         DB::raw('CAST(sganims.serie AS SIGNED) as ordenserie') )
                ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sganims.id')
                ->where([
                        ['sganims.id_finca','=',$id_finca],
                        ['sganims.pesoactual','>=',$pProm],   
                        ['sganims.sexo','=',0],
                      # ['status','=',1],
                        ])
                # Obtenemos la relacion sganims->pesos
                ->with(['sgpesos' => function ($query) {
                    $query->where('tipo','<>',null); // Opcional: selecciona los campos de los comentarios
                }])

                
                # Obtenemos la relacion sganims->pesos
                ->with(['sgmv1s' => function ($query) {
                    $query->where('caso','<>','PREÑ')
                        ->addSelect([
                                    'status_actualizado' => Sganim::select('status')
                                        ->whereColumn('serie', 'sgmv1s.serie_hijo')
                                        ->limit(1)
                                    ])
                        ->addSelect([
                                    'motivo_actualizado' => Sganim::select('motivo')
                                        ->whereColumn('serie', 'sgmv1s.serie_hijo')
                                        ->limit(1)
                                    ])            
                        ->addSelect([
                                    'pesodestete_actualizado' => Sganim::select('pesodestete')
                                        ->whereColumn('serie', 'sgmv1s.serie_hijo')
                                        ->limit(1)
                                ]) 
                        ->addSelect([
                                    'tipo_actualizado' => Sganim::select('tipo')
                                        ->whereColumn('serie', 'sgmv1s.serie_hijo')
                                        ->limit(1)       
                                    ])
                        ->addSelect([
                                    'iee_actual' => DatosVida::select('iee')
                                        ->whereColumn('serieh', 'sgmv1s.serie_hijo')
                                        ->limit(1)       
                                    ])
                        ->addSelect([
                                    'ientpar_actual' => DatosVida::select('ientpar')
                                        ->whereColumn('serieh', 'sgmv1s.serie_hijo')
                                        ->limit(1)       
                                    ]);                    
                }])

                ->orderBy($request->orderby,'ASC');
                ($request->status   ==null) ? "":$sqlquery->where('sganims.status','=',$request->status);       
                ($request->serie    ==null) ? "":$sqlquery->whereIn('sganims.serie',$valSeries);
                ($request->tipo     ==null) ? "":$sqlquery->whereIn('sganims.id_tipologia',$request->tipo);
                ($request->lote     ==null) ? "":$sqlquery->where('sganims.nombrelote','=',$request->lote);
                ($request->tgdesde  ==null) ? "":$sqlquery->whereRaw($mpre." ".'>='.$request->tgdesde);
                ($request->tghasta  ==null) ? "":$sqlquery->whereRaw($mpre." ".'<='.$request->tghasta);
               
                ($request->nroparto     ==null) ? "":$sqlquery->where('sganims.nparto',$request->operatorSelect,$request->nroparto);

                # ($request->ida   ==null) ? "":$sqlquery->whereRaw('IF(sgprenhezs.intdiaabi is not null,'.$ida.','.$ida.')'. " ".$request->operatorSelect." ".$request->ida);

                ($request->ida   ==null) ? "":$sqlquery->whereRaw('IF(sgprenhezs.pre_culminada is null, sgprenhezs.intdiaabi,'.$ida.')'. " ".$request->operatorSelect." ".$request->ida);

        $mvmadres = $sqlquery->get(); 

       
        # return $PromediosCria;        
        $fechadereporte = Carbon::now();

        $rangofechadesde = $request->desde;
        $rangofechahasta = $request->hasta;
     
        $cantregistro = $mvmadres->count();


         # Campos de la Cabecera

        # Variable para indicar Los filtros
        $r_status       = $request->status;
        $r_serie        = $request->serie;
        $r_tipo         = $valTipo;
        $r_lote         = $request->lote;
        $r_tgdesde      = $request->tgdesde;
        $r_tghasta      = $request->tghasta;
        $r_nroparto     = $request->nroparto;
        $r_ida          = $request->ida;
        $r_tipe         = $request->tipe;
        $r_operador     = $request->operatorSelect;



        # Varianle que indica el campo de ordenamiento
        $r_orden = $request->orderby;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        # Variables para Indicar los logos.
        $logoFinca = $finca->url_logo;
        $logoSistema = '/storage/imagenes/sisga_logo.png';


        if ($request->formato == "html") {
          
         return view('reports.xls.manejo_vientre',get_defined_vars());
        }

        if ($request->formato == "Pdf") {
          
            $pdf = PDF::loadView('reports.manejo_vientre',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'orientation'       => 'Landscape',
                'footer-font-size'  => 5,
                'header-html'  => view('layouts.headers.header_manejo_vientre',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_Manejo_de_Vientres.pdf');
        }

        
        if ($request->formato == "xls") {
            return Excel::download(new ManejoVientre($finca,$mvmadres,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta,$serieHijoActivo,$r_status,$r_serie, $r_tipo, $r_lote,$r_tgdesde,$r_tghasta,$r_nroparto,$r_ida, $r_orden, $formato,$logoFinca,$logoSistema, $r_operador), 'Manejo_de_Vientres.xlsx');
        }   

    } 

    
    public function report_celos(Request $request, $id_finca)
    {

        ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
        set_time_limit(3600);

        $finca = sgfinca::findOrFail($id_finca);

        $nombrefinca= $finca->nombre; 

        $valSerie = (is_null($request->serie)) ? $request->serie : explode(',', $request->serie) ;

        $query = DB::table('sgcelos')
                ->select('sgcelos.serie','sgcelos.fechr','sgcelos.dias','sgcelos.resp','sgcelos.intdiaabi','sgcelos.fecestprocel', DB::raw('CAST(sgcelos.serie as SIGNED) as ordenserie'), 'sganims.chipt_id','sgtipologias.nomenclatura')
                ->join('sganims','sgcelos.id_serie','=','sganims.id')
                ->join('sgtipologias','sganims.id_tipologia','=','sgtipologias.id_tipologia')
                ->where('sgcelos.id_finca','=',$id_finca)
                ->orderBy($request->orderby,$request->ordertype);
                         
                ($request->serie==null) ? "":$query->whereIn('serie',$valSerie);

                ($request->fcdesde==null) ? "":$query->whereDate('fechr','>=',$request->fcdesde);
                ($request->fchasta==null) ? "":$query->whereDate('fechr','<=',$request->fchasta);
                     
                ($request->fpcdesde==null) ? "":$query->whereDate('fecestprocel','>=',$request->fpcdesde);
                ($request->fpchasta==null) ? "":$query->whereDate('fecestprocel','<=',$request->fpchasta);
                        
        $celos = $query->get(); 
            
        //return $celos; 
            
        $fechadereporte = Carbon::now(); 

        $rangofechadesde = $request->fcdesde;
        $rangofechahasta = $request->fchasta;   
    
        $cantregistro = $celos->count(); 
    

        # Campos de la Cabecera

        # Variable para indicar Los filtros
        $r_serie        = $request->serie;
        $r_fcdesde      = $request->fcdesde;
        $r_fchasta      = $request->fchasta;
        $r_fpcdesde     = $request->fpcdesde;
        $r_fpchasta     = $request->fpchasta;

        # Varianle que indica el campo de ordenamiento
        $r_orden     = $request->orderby;
        $r_ordertype = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;


        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }


        # Datos para la Leyenda

        $user = DB::table('users')
            ->where([
                    ['id','<>',1],
                    ])
            ->get();

        if ($request->formato == "html") {

          
            return view('reports.xls.celos',get_defined_vars());
        }

        if ($request->formato == "Pdf") {

           $pdf = PDF::loadView('reports.celos',get_defined_vars());

           $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'footer-font-size'  => 8,
                'header-html'  => view('layouts.headers.header_celos',get_defined_vars()), 
            ]);



            //return $pdf->stream('Celos_Registrados.pdf');
            return $pdf->download('Celos_Registrados.pdf');
        }

        if ($request->formato == "xls") {

            return Excel::download(new Celos($finca,$celos,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta, $r_serie,$r_fcdesde,$r_fchasta,$r_fpcdesde,$r_fpchasta, $r_orden,$formato, $logoFinca, $logoSistema, $user, $r_ordertype), 'Celos_Registrados.xlsx');
        }   
    }

    public function report_servicios(Request $request, $id_finca)
    {


        $finca = sgfinca::findOrFail($id_finca);

        $tipoReporte = $request->tipe;

        $nombrefinca = $finca->nombre;

        $days = 'TIMESTAMPDIFF(DAY, sgservs.fecha, CURDATE())';

        $tserv_ini = $request->tserv; 
        $tserv_fin = $request->tserv + 2; 

        if(is_null($request->fsdesde)){
            return back()->with('msj','rangofecha');
        }

        $optionValue = explode(',', $request->mostrar);


        $min = $request->fsdesde;
        $max = $request->fshasta;

        $primerServicio  = null;
        $segundoServicio = null;
        $count = null;
        $palpaciones = null;
        $idlote = null;
        $repaso= null;
        $montaMacho= null;
        $inicioMonta= null;


        $valSerie = (is_null($request->serie))? $request->serie: explode(',',$request->serie) ;

        $valPaju  = (is_null($request->paju))? $request->paju: implode(',',$request->paju) ;

        # Tipo Serie
        if($tipoReporte==1){

            $query =\App\Models\sgserv::select('sgservs.id_serie','sgservs.snro','sgservs.serie','sgservs.nomi','sgservs.peso', 'sgservs.edad','sgservs.toro','sgservs.paju','sgservs.iers','sgservs.id_finca','sgservs.fecha','sgservs.cant_paju','sgservs.serv_time','sgservs.id_ciclo' ,DB::raw('IF(sgservs.serv_time is not null, sgservs.serv_time,'.$days.') as tiempo_servicio'), DB::raw('CAST(sgservs.serie AS SIGNED) as ordenserie'), 'sganims.codmadre','sgtipologias.nomenclatura as tipo')
                ->join('sganims','sganims.id','=','sgservs.id_serie')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')

                ->where('sgservs.id_finca','=',$id_finca)
                 
                ->orderBy($request->orderbyserie,$request->ordertypeserie);

                ($request->serie==null) ? "":$query->whereIn('sgservs.serie',$valSerie);
                ($request->fsdesde ==null) ? "":$query->whereDate('sgservs.fecha','>=',$request->fsdesde);
                ($request->fshasta ==null) ? "":$query->whereDate('sgservs.fecha','<=',$request->fshasta);
                ($request->tserv   ==null) ? "":$query->whereRaw('IF(sgservs.serv_time is not null, sgservs.serv_time,'.$days.')'." ". " ".$request->operatorSelect." ".$tserv_ini);
               # ($request->paju==null) ? "":$query->whereIn('sgservs.paju',$request->paju);

            $servicios = $query->get()->groupBy('serie');   

            $seriesServidas = $query->pluck('id_serie');
            
            $inicioServio = $query->min('fecha');

            $servTotal = $query->get(); 
            
            $primerServicio     = $servTotal->where('snro','=',1); 
            $segundoServicio    = $servTotal->where('snro','=',2); 


            $count = $servTotal->countBy('serie'); 


            $diagnostic     = [];
            $palpaciones    = [];   

            # Colocamos un condicionante para evitar el error de series sin servicios
            if($servicios->count()>0){

                foreach ($servicios as $key => $servicio) {
                    foreach ($servicio as $value) {
                        $sId = $value->id_serie;
                        $palpaciones [$value->serie] = DB::table('sgpalps')
                            #->select(DB::raw('MAX(sgpalps.fechr) as maxPalp'))
                            ->join('sgdiagnosticpalpaciones','sgdiagnosticpalpaciones.id_diagnostico','=','sgpalps.id_diagnostico')
                            ->where([
                                    ['sgpalps.id_serie',$value->id_serie],
                                    ['sgpalps.id_finca',$id_finca],
                                    ])
                            ->whereDate('fechr','>',$value->fecha)
                            ->where('fechr',function ($qryz) use ($sId) {
                                $qryz->select(DB::raw('MAX(fechr) as ultpalpa'))
                                     ->from('sgpalps')
                                     ->where('id_serie',$sId);
                            })
                            ->get();          
                    
                        $diagnostic [$value->serie] = DB::table('detalle_trabajo_campos')
                            #->select(DB::raw('MAX(sgpalps.fechr) as maxPalp'))
                            #->join('sgdiagnosticpalpaciones','sgdiagnosticpalpaciones.id_diagnostico','=','sgpalps.id_diagnostico')
                            ->where([
                                    ['id_serie',$value->id_serie],
                                    ['id_finca',$id_finca],
                                    ])
                            ->where('freg_tc',function ($qryz) use ($sId) {
                                $qryz->select(DB::raw('MAX(freg_tc) as ultdiag'))
                                     ->from('detalle_trabajo_campos')
                                     ->where('id_serie',$sId);
                            })
                            ->get();    

                        $montaServicios [$value->serie] = DB::table('sgmontas')
                            ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
                            ->where([
                                    ['id_serie',$value->id_serie],
                                    ])   
                            ->whereDate('fecreg','>',$value->fecha)
                            ->get(); 
                    } 
                               
                } 
           
                $palpCollet = collect($palpaciones);
                $arrayCollapsePalpa = $palpCollet->collapse();


                $diagCollet = collect($diagnostic);
                $arrayCollapseDiag = $diagCollet->collapse();

                

                # $arrayDiag = $arrayCollapseDiag->where('diagnostico','=','PÑ');
                
                $idlote =[] ;
                $repaso = [];    

                foreach ($servicios as $key => $value) {
                    foreach ($value as $item) {
                            if( !is_null($item->sgmontas) ){
                                $idlote[$key] = $item->sgmontas->id_lotemonta;
                                $repaso [$key] = $item->sgmontas->fecreg;
                            }    
                     }   
                }

                
                foreach ($montaServicios as $key => $montaServicio) {
                    foreach ($montaServicio as $item) {
                        $montaMacho [$item->serie]  = DB::table('sgmontas')
                            ->join('sganims','sganims.id','=','sgmontas.id_serie')
                            ->where([
                                    ['sgmontas.id_lotemonta',$item->id_lotemonta],
                                    ['sganims.sexo',1], # Solo machos
                                    ])    
                            #->whereDate('sgmontas.fecreg','>=',$item->fecreg)
                            ->get();        
                    }
                }                
            }        

        }

        # Tipo Servicio
        if($tipoReporte==2){
            $query = DB::table('sgservs')
                ->select('id_serie','snro','serie','nomi','peso', 'edad','toro','paju','iers','id_finca','fecha','cant_paju','serv_time', DB::raw('IF(serv_time is not null, serv_time,'.$days.') as tiempo_servicio'), DB::raw('CAST(serie AS SIGNED) as ordenserie'))
                ->where('id_finca','=',$id_finca)
                ->orderBy($request->orderbyservicio,$request->ordertypeservicio);

                ($request->serie==null) ? "":$query->whereIn('serie',$valSerie);
                ($request->fsdesde ==null) ? "":$query->whereDate('fecha','>=',$request->fsdesde);
                ($request->fshasta ==null) ? "":$query->whereDate('fecha','<=',$request->fshasta);
                ($request->tserv   ==null) ? "":$query->whereRaw('IF(serv_time is not null, serv_time,'.$days.')'." ". " ".$request->operatorSelect." ".$tserv_ini);
                #($request->paju==null) ? "":$query->whereIn('paju',$request->paju);

            $servicios = $query->get();         
        }


        $fechadereporte = Carbon::now(); 

        $rangofechadesde = $request->fsdesde;
        $rangofechahasta = $request->fshasta;   

        $fechaproyectada = $request->fechaproy; 
    
        $cantregistro = $servicios->count(); 

        $operadorBusqueda = $request->operatorSelect;

        #Caluclar la sumatoria de las pajuelas usadas
        $contPajuelasUsadas = $servicios->groupBy('paju');

        $pajuelasUsadas = $servicios->pluck('paju'); # Solo Serie 

        $sumPajuela = $servicios->whereIn('paju',$pajuelasUsadas)->sum('cant_paju');

        $pajuelasPrimerServ = $servicios->where('snro','=',1)->groupBy('paju');

        $pajuelasSegundoServ = $servicios->where('snro','>',1)->groupBy('paju');

        $pajuelas = DB::table('sgpajus')
            ->where([
                    ['id_finca',$id_finca], 
                    ])
            ->get();
       
        # Consulta de Servicios conteo por pajuela. 
        $vectorServicios = $servicios->countBy('paju');

        # Consulta de Servicios conteo por nomi. 
        $vectorServNomi = $servicios->countBy('nomi');

        $contador = 0;  

        if($tipoReporte==2){
        
            # Conteo para el primer servicio
            # Iniciamos los array en 0. 
            $countPrimerServicio = [];
            $pajussCont = [];

            foreach ($pajuelasPrimerServ as $key => $value) {   
                $countPrimerServicio [$key] = $value->count(); 
                # Resetea el array;
                $serie_id   = [];
                $fechaSer   = []; 
                foreach ($value as $item) {
                    $serie_id [] = $item->id_serie;
                    $fechaSer [] = $item->fecha;
                }
                $pajussCont [$key] = $servicios->where('snro','=',2)->whereIn ('id_serie', $serie_id)->count();
                
            }

            $cPrimerServ = collect($countPrimerServicio);

            # Completar el primer servicio
            # con este metodo aseguramos que si la coleccion tenga las mismas dimensiones
            # 1. Obtener la tupla key => valor que estan en el primero pero no en el segundo
            $diffServ1 = $vectorServicios->diffKeys($cPrimerServ);

            # 2. Modificamos a 0 porque no existen en la coleccion final
            $multipliedServ1 = $diffServ1->map(function ($item, $key) {
                return $item * 0;
            });

            foreach ($multipliedServ1 as $key => $value) {
           
            # 3. Agremamos a la ultima coleccion
                $countPrimerServicio = $cPrimerServ->put($key,$value);
            }

            $pajuelasSegundoServ = (is_null($pajuelasSegundoServ)) ? null : $pajuelasSegundoServ ;

            # Conteo para el segundo servicio
            # Iniciamos los array en 0. 
            $countSegundoServicio = [];
            $celosCount     = [];
            $repiteCelos    = [];
            foreach ($pajuelasSegundoServ as $key => $value) {   
                $countSegundoServicio [$key] = $value->count();  
                # Resetea el array;
                $serie       = [];
               
                #$repiteCelos   = []; 
                foreach ($value as $item) {
                   #$serie [] = $item->serie;
                   #$fecha [] = $item->fecha;
                   $repiteCelos [] = DB::table('sgcelos')
                        ->where([
                                ['id_finca',$id_finca],
                                ['serie',$item->serie],
                                ])
                        ->whereDate('fechr','>',$item->fecha)
                        ->get(); 
                } 
            }


            # Convertimos el Arr, en una colletion
            $repiteCelosCollet = collect($repiteCelos);
            $arrayCollapse = $repiteCelosCollet->collapse();
           
            # Obtenemos los id, recorriendo la collections
            $seriesCelos = []; 
            foreach ($arrayCollapse as $value) {
                $seriesCelos [] = $value->id_serie; 
            }

            $cSegundoServ = collect($countSegundoServicio);
            # Completar el primer servicio
            # con este metodo aseguramos que si la coleccion tenga las mismas dimensiones
            # 1. Obtener la tupla key => valor que estan en el primero pero no en el segundo
            $diffServ2 = $vectorServicios->diffKeys($cSegundoServ);

            # 2. Modificamos a 0 porque no existen en la coleccion final
            $multipliedServ2 = $diffServ2->map(function ($item, $key) {
                return $item * 0;
            });

            foreach ($multipliedServ2 as $key => $value) {
           
            # 3. Agremamos a la ultima coleccion
                $countSegundoServicio = $cSegundoServ->put($key,$value);
            }

            # Con los Id de series obtenidos del registro de celos, los consultamos en la tabla servicios de la segundo servicio.
            $celosSeries = $servicios->where('snro','>',1)->whereIn('id_serie', $seriesCelos)->groupBy('paju');
            


            $cCelos = [];
            foreach ($celosSeries as $cC => $vC) {
                # Obtenemos el conteo del vector
                $cCelos [$cC] = $vC->count();
                
            }
            # Convertimos a Collection   
            $cCelosCollet = collect($cCelos);
            # con este metodo aseguramos que si la coleccion tenga las mismas dimensiones
            # 1. Obtener la tupla key => valor que estan en el primero pero no en el segundo
            $diff = $vectorServicios->diffKeys($cCelosCollet);

            # 2. Modificamos a 0 porque no existen en la coleccion final
            $multiplied = $diff->map(function ($item, $key) {
                return $item * 0;
            });

            foreach ($multiplied as $key => $value) {
            # 3. Agremamos a la ultima coleccion
                $celosServicios = $cCelosCollet->put($key,$value);
            }

            $cPajussCont = collect($pajussCont);
            # con este metodo aseguramos que si la coleccion tenga las mismas dimensiones
            # 1. Obtener la tupla key => valor que estan en el primero pero no en el segundo
            $diffPajuCont = $vectorServicios->diffKeys($cPajussCont);

            # 2. Modificamos a 0 porque no existen en la coleccion final
            $multipliedPajuCont = $diffPajuCont->map(function ($item, $key) {
                return $item * 0;
            });

            foreach ($multipliedPajuCont as $key => $value) {
            # 3. Agremamos a la ultima coleccion
                $pajussCont = $cPajussCont->put($key,$value);
            }

            # Calculamos la efectividad Absoluta 

            $prenezes = DB::table('sgprenhezs')
                ->where([
                        ['id_finca',$id_finca],
                        ])
                ->whereDate('fecser','>=',$request->fsdesde)
                ->whereDate('fecser','<=',$request->fshasta)
                ->get();

            $prenezServicios = $prenezes->where('toropaj','!=',null)->whereIn('id_serie',$servicios->pluck('id_serie'))->groupBy('toropaj');

            # Obtenemos la cantidad de Prenez por pajuela. 
            $cPS = [];
            foreach ($prenezServicios as $key => $prenezServ) {
                $cPS [$key] = $prenezServ->count();
            }

            $cPrenezServ = collect($cPS);
            # con este metodo aseguramos que si la coleccion tenga las mismas dimensiones
            # 1. Obtener la tupla key => valor que estan en el primero pero no en el segundo
            $diffPrenezServ = $vectorServicios->diffKeys($cPrenezServ);

            # 2. Modificamos a 0 porque no existen en la coleccion final
            $multipliedPrenezServ = $diffPrenezServ->map(function ($item, $key) {
                return $item * 0;
            });

            foreach ($multipliedPrenezServ as $key => $value) {
            # 3. Agremamos a la ultima coleccion
                $cPS = $cPrenezServ->put($key,$value);
            }


            $prenezNomi = $prenezes->where('nomi','!=',null)->whereIn('id_serie',$servicios->pluck('id_serie'))->groupBy('nomi');

            $totalPrenezNomi = $prenezes->where('nomi','!=',null)->whereIn('id_serie',$servicios->pluck('id_serie'))->count();


            # Obtenemos la cantidad de Prenez por pajuela. 
            $cPNomi = [];
            foreach ($prenezNomi as $key => $pNomi) {
                $cPNomi [$key] = $pNomi->count();
            }

            $cPrenezNomi = collect($cPNomi);
            # con este metodo aseguramos que si la coleccion tenga las mismas dimensiones
            # 1. Obtener la tupla key => valor que estan en el primero pero no en el segundo
            $diffPrenezNomi = $vectorServNomi->diffKeys($cPrenezNomi);

            # 2. Modificamos a 0 porque no existen en la coleccion final
            $multipliedPrenezNomi = $diffPrenezNomi->map(function ($item, $key) {
                return $item * 0;
            });

            foreach ($multipliedPrenezNomi as $key => $value) {
            # 3. Agremamos a la ultima coleccion
                $cPNomi = $cPrenezNomi->put($key,$value);
            }

        }


        $usuario = DB::table('users')
            ->whereNotIn('id',[1])
            ->get();

        # Campos de la Cabecera

        # Variable para indicar Los filtros
        $r_serie            = $request->serie;
        $r_paju             = $valPaju; 
        $r_operatorSelect   = $request->operatorSelect;
        $r_mostrar          = $request->mostrar;

        $r_tserv            = $request->tserv;
        $r_fsdesde  = $request->fsdesde;
        $r_fshasta  = $request->fshasta;
        $r_tipe     = $request->tipe;
        
        $r_ordertypeserie    = $request->ordertypeserie;
        $r_ordertypeservicio = $request->ordertypeservicio;

        # Varianle que indica el campo de ordenamiento
        $r_ordenserie = $request->orderbyserie;
        $r_ordenservicio = $request->orderbyservicio;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        # Variables para Indicar los logos.
        
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 

        }    

        if ($request->formato == "html") {
          
          return view('reports.xls.servicios',get_defined_vars());
        }

        if ($request->formato == "Pdf") {
          
            $pdf = PDF::loadView('reports.servicios',get_defined_vars());

            if($tipoReporte==1){
                $pdf->setOptions([
                    'margin-top'    => 15,
                    'page-size'     => 'letter',
                    'orientation'       => 'Landscape',
                    'footer-center'     => '[page]',
                    'footer-font-size'  =>8,
                    'header-html'  => view('layouts.headers.header_servicios',get_defined_vars()), 
                ]);
            }

            if($tipoReporte==2){
                $pdf->setOptions([
                    'margin-top'    => 15,
                    'page-size'     => 'letter',
                    'footer-center'     => '[page]',
                    'footer-font-size'  => 8,
                    'header-html'  => view('layouts.headers.header_servicios',get_defined_vars()), 
                ]);
            }

            return $pdf->download('Servicios_Registrados.pdf');
        }


        if ($request->formato == "xls") {
            
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            # Si el reporte es de tipo 1, las variables que no se necesitan las pasamos a nula.
            if($r_tipe==1){
                $countPrimerServicio    = null;
                $countSegundoServicio   = null;
                $pajussCont             = null;
                $celosServicios         = null;
                $cPS                    = null;
                $cPNomi                 = null;
                $totalPrenezNomi        = null;
                $arrayCollapse          = null;
                $cCelosCollet           = null; 

            }

            if($r_tipe==2){
                $primerServicio    = null;
                $segundoServicio   = null;
                $inicioMonta       = null;
                $montaMacho        = null;
                $palpaciones       = null;
                $arrayCollapse     = null;
                $arrayCollapsePalpa = null;
                $servTotal         = null;
                $r_mostrar         = null;
                $arrayDiag         = null;
                $optionValue       = null; 
                $servTotal         = null;
                $montaServicios    = null; 
            }

            return Excel::download(new Servicios($finca,$servicios,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta,$fechaproyectada,$pajuelasSegundoServ,$pajuelas,$tserv_ini,$operadorBusqueda,$countPrimerServicio, $countSegundoServicio,$pajussCont, $tipoReporte, $primerServicio,$segundoServicio,$count,$palpaciones,$idlote,$repaso,$montaMacho,$montaServicios,$r_serie,$r_operatorSelect, $r_tserv, $r_fsdesde,$r_fshasta, $r_ordenserie, $r_ordertypeserie, $r_ordertypeservicio,$r_ordenservicio , $r_tipe, $formato,$logoFinca, $logoSistema, $r_paju, $celosServicios, $cPS, $cPNomi, $totalPrenezNomi, $arrayCollapse, $r_mostrar, $arrayCollapsePalpa, $arrayDiag, $optionValue, $usuario, $servTotal), 'Servicios_Registrados.xlsx');

        }
    }


    public function report_servicios_proyectados(Request $request, $id_finca)
    {

        $finca = sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre;

        $retVal = ($request->fechaproy==null) ? 'CURDATE()' : $request->fechaproy ;

        # $days = 'TIMESTAMPDIFF(DAY, fecha,'.$retVal.')';
        $days = 'TIMESTAMPDIFF(DAY, fecha, " '.$retVal. '")';

        $tserv_ini = $request->tserv - 2; 
        $tserv_fin = $request->tserv + 2; 

        $query = DB::table('sgservs')
                ->select(DB::raw($days." ".'as tiempo_servicio'),'id_serie','serie','snro','nomi','peso', 'edad','toro','paju','iers','id_finca','fecha','cant_paju','serv_time')    
                ->where('id_finca','=',$id_finca)
                ->orderBy($request->orderby,'ASC');
                         
                #($request->fechaproy==null) ? "":$query->whereDate('fecha','>=',$request->fechaproy);
                #($request->tserv==null)   ? "":$query->whereRaw($days." ".'='.$request->tserv);
                ($request->tserv==null)   ? "":$query->whereRaw($days." ".'>='.$tserv_ini);
                ($request->tserv==null)   ? "":$query->whereRaw($days." ".'<='.$tserv_fin);


        $servicios = $query->get(); 
            
        $fechadereporte = Carbon::now(); 

        $rangofechadesde = $request->fsdesde;
        $rangofechahasta = $request->fshasta;  

        $fechaproyectada = $request->fechaproy; 
    
        $cantregistro = $servicios->count(); 

        $operadorBusqueda = '=';

        $pajuelasSegundoServ = $servicios->where('snro','>',1)->groupBy('paju');

        $pajuelas = DB::table('sgpajus')
            ->where([
                    ['id_finca',$id_finca], 
                    ])
            ->get();

    

        if ($request->formato == "html") {
          
          return view('reports.xls.servicios',compact('nombrefinca','servicios','fechadereporte','cantregistro','rangofechadesde','rangofechahasta','fechaproyectada','pajuelasSegundoServ','pajuelas','tserv_ini','operadorBusqueda'));
        }

        if ($request->formato == "Pdf") {
          
            $pdf = PDF::loadView('reports.servicios',compact('nombrefinca','servicios','fechadereporte','cantregistro','rangofechadesde','rangofechahasta','fechaproyectada','pajuelasSegundoServ','pajuelas','tserv_ini','operadorBusqueda'));

            $pdf->setOptions([
                'margin-top'   => 45,
                'page-size'    => 'letter',
                'footer-center'  => '[page]',
                'header-html'  => view('layouts.headers.header_servicios',compact('nombrefinca','fechadereporte','cantregistro','rangofechadesde','rangofechahasta')), 
            ]);

            return $pdf->download('Servicios_Registrados.pdf');
        }

        if ($request->formato == "xls") {
            
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new Servicios($nombrefinca,$servicios,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta,$pajuelasSegundoServ,$pajuelas,$tserv_ini,$operadorBusqueda), 'Servicios_Registrados.xlsx');
        }
    }

    public function report_partos(Request $request, $id_finca)
    {

        $finca = sgfinca::findOrFail($id_finca);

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

        $condiCorpo = DB::table('sgcondicioncorporals')->get();
            
        $nombrefinca = $finca->nombre; 

        $serieString = (is_null($request->serie)) ? null : explode(',', $request->serie) ;
        $torosString = (is_null($request->toros)) ? null : implode(',', $request->toros) ;
        $pajuelaString = (is_null($request->pajuela)) ? null : implode(',', $request->pajuela) ;

        if (is_null($request->fpdesde) && is_null($request->fpdesde)) {
            return back()->with('msj','rangofecha');
        }


        $ida = 'DATEDIFF(CURDATE(),sganims.fecup)';

        #Aqui hacemos la consulta general

        $query = DB::table('sghprenhezs')
                ->select('sghprenhezs.id_serie', 'sghprenhezs.serie', 'sghprenhezs.tipo','sghprenhezs.estado','sghprenhezs.edad','sghprenhezs.tipoap','sghprenhezs.fecup','sghprenhezs.fecpar', 'sghprenhezs.sexo','sghprenhezs.sexo1', 'sghprenhezs.becer','sghprenhezs.becer1','sghprenhezs.obspar', 'sghprenhezs.edobece', 'sghprenhezs.edobece1','sghprenhezs.razabe', 'sghprenhezs.pesoib', 'sghprenhezs.pesoib1', 'sghprenhezs.ientpar', 'sgprenhezs.intdiaabi','sgprenhezs.pre_culminada' ,'sghprenhezs.codap','sghprenhezs.raza as nombreraza', 'sganims.nparto', 'sganims.nservi', 'sgprenhezs.toropaj', 'sgprenhezs.torotemp','sganims.status', 'sghprenhezs.marcabec1', 'sghprenhezs.marcabec2', 'sghprenhezs.causanm', 'sghprenhezs.causanm1', 'sghprenhezs.obsernm','sghprenhezs.obsernm1','sgtipologias.nomenclatura', DB::raw('CAST(sghprenhezs.serie AS SIGNED) as ordenserie'), 'sganims.chipt_id', DB::raw('IF(sgprenhezs.pre_culminada is null, sgprenhezs.intdiaabi,'.$ida.') as idacal'))

                ->join('sganims','sganims.id','=','sghprenhezs.id_serie')
                ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sghprenhezs.id_serie')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                ->where('sghprenhezs.id_finca','=',$id_finca)
                #->where('sganims.status',1) #Estatus activo
                ->orderBy($request->orderby, $request->ordertype);
                         
                ($request->serie==null) ? "":$query->whereIn('sghprenhezs.serie',$serieString);

                ($request->fpdesde==null) ? "":$query->whereDate('sghprenhezs.fecpar','>=',$request->fpdesde);
                ($request->fphasta==null) ? "":$query->whereDate('sghprenhezs.fecpar','<=',$request->fphasta);
                ($request->toros==null) ? "":$query->whereIn('sgprenhezs.torotemp',$request->toros);
                ($request->pajuela==null) ? "":$query->whereIn('sgprenhezs.toropaj',$request->pajuela);

                ($request->nroparto     ==null) ? "":$query->where('sganims.nparto',$request->operatorSelect,$request->nroparto);

                ($request->ida   ==null) ? "":$query->whereRaw('IF(sgprenhezs.pre_culminada is null, sgprenhezs.intdiaabi,'.$ida.')'. " ".$request->operatorSelect." ".$request->ida);

        $partos = $query->get();


        #Aqui calculamos los datos promedios para el cuadro resumen.
        #Query para sacar la tabla de resumen

        $cantregistro = $partos->count(); 

    
        $cantHembra = $partos->where('sexo', 0)->count();
        $cantMacho =  $partos->where('sexo', 1)->count();

        $cantHembra1 = $partos->whereStrict('sexo1',0)->count();
        $cantMacho1 =  $partos->where('sexo1', 1)->count();
 
        $totalHembra = $cantHembra +  $cantHembra1;
        $totalMacho = $cantMacho + $cantMacho1; 

        $cantCria1 = $partos->where('becer','!=', Null)->count(); 
        $cantCria2 = $partos->where('becer1','!=', Null)->count(); 
        
        $totalCria = $cantCria1 + $cantCria2;

        $becer = $partos->where('becer','!=', Null)->pluck('becer'); 

        $becer1 = $partos->where('becer1','!=', Null)->pluck('becer1'); 

        if ($cantregistro>0) {
        
            $partosPromAnimal = round((($cantCria1 + $cantCria2)/$cantregistro),2);  
        
            $promServicio = round(($partos->sum('nservi')/$cantregistro),2);

            $promIentPart = round(($partos->sum('ientpar')/$cantregistro),2);

            $promPesoAlNacer = round(( ( $partos->sum('pesoib')+ $partos->sum('pesoib1') ) /$cantregistro),2);
            
            foreach ($partos as $key) {
                $vientres [] = $key->serie;
            }

        } else {

            $partosPromAnimal = 0;  
        
            $promServicio = 0;

            $promIentPart = 0;

            $promPesoAlNacer = 0;

            $vientres [] = null; 
        }
        
        $pesoEspecificoDestete = DB::table('sganims')
            ->select(DB::raw('ROUND(AVG(pesodestete),2) as pesodestete'),'codmadre')
            ->where('id_finca',$id_finca)
            ->where('destatado', 1)
            ->whereIn('codmadre',$vientres)
            ->groupBy('codmadre')
            ->get(); 

        #Aqui alculamos el peso de destete para los becerros destetado

        $pDesteteBecer = DB::table('sganims')
            ->where('id_finca',$id_finca)
            ->where('destatado', 1)
            ->whereIn('serie',$becer)
            ->avg('pesodestete'); 
            
        $pDesteteBecer1 = DB::table('sganims')
            ->where('id_finca',$id_finca)
            ->where('destatado', 1)
            ->whereIn('serie',$becer1)
            ->avg('pesodestete');     

        #Validamos los averages para el peso de destete. 

        if (($pDesteteBecer == 0) and ($pDesteteBecer1 == 0) ) {
            $pD = 0;        
        }

        if (($pDesteteBecer > 0) and ($pDesteteBecer1 == 0) ) {
            $pD = round($pDesteteBecer,2);
        }

        if (($pDesteteBecer == 0) and ($pDesteteBecer1 > 0) ) {
            $pD = round($pDesteteBecer1,2);
        }
         
        if (($pDesteteBecer >0) and ($pDesteteBecer1 > 0) ) {
            
            $pD = round(($pDesteteBecer + $pDesteteBecer1)/2,2);   
        }        
            
        $fechadereporte = Carbon::now(); 

        $rangofechadesde = $request->fpdesde;
        $rangofechahasta = $request->fphasta;   


        # Campos de la Cabecera

        # Variable para indicar Los filtros
        $r_serie    = $request->serie;
        $r_fpdesde  = $request->fpdesde;
        $r_fphasta  = $request->fphasta;
    
        $r_toros    = $torosString;
        $r_pajuela    = $pajuelaString;

        # Varianle que indica el campo de ordenamiento
        $r_orden = $request->orderby;
        $r_ordertype = $request->ordertype;

        $r_nroparto    = $request->nroparto;
        $r_ida         = $request->ida;
        $r_operador    = $request->operatorSelect;


        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para Indicar los logos.
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }




        if ($request->formato == "html") {
          
          return view('reports.xls.partos',get_defined_vars());
        }

        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.partos',get_defined_vars());

           $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'footer-font-size'  =>8,
                'header-html'  => view('layouts.headers.header_partos',get_defined_vars()), 
            ]);

            return $pdf->download('Partos_Registrados.pdf');
        }


        if ($request->formato == "xls") {
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            return Excel::download(new Partos($finca,$partos,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta,$cantCria1,$cantCria2,$totalCria,$partosPromAnimal,$promServicio,$promIentPart,$promPesoAlNacer,$totalHembra,$totalMacho,$pD,$pesoEspecificoDestete, $r_serie, $r_fpdesde, $r_fphasta,$r_toros,$r_pajuela,$r_orden,$formato, $logoFinca,$logoSistema, $tipologia, $condiCorpo, $r_nroparto,$r_ida,$r_operador, $r_ordertype), 'Partos_Registrados.xlsx');
        }
        
    }

    public function report_abortos(Request $request, $id_finca)
    {

        $finca = sgfinca::findOrFail($id_finca);


        $nombrefinca = $finca->nombre; 

        $valSerie = (is_null($request->serie)) ? $request->serie : explode(',', $request->serie) ;

        $query = DB::table('sgabors')
                ->select('sgabors.serie','sgabors.fecr','sgabors.causa','sgabors.diap','sgabors.obser','sgabors.tgv','sgabors.trimestre' ,'sganims.chipt_id' ,
                  DB::raw('CAST(sgabors.serie as SIGNED) as ordenserie'))  
                ->join('sganims','sgabors.id_serie','=','sganims.id')     
                ->where('sgabors.id_finca','=',$id_finca)
                ->orderBy($request->orderby,$request->ordertype);
                         
                ($request->serie==null) ? "":$query->whereIn('sgabors.serie',$valSerie);

                ($request->fadesde==null) ? "":$query->whereDate('sgabors.fecr','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query->whereDate('sgabors.fecr','<=',$request->fahasta);
                ($request->causa==null) ? "":$query->where('sgabors.causa','=',$request->causa);
        $abortos = $query->get(); 
            
            
        $fechadereporte = Carbon::now(); 

        $rangofechadesde = $request->fadesde;
        $rangofechahasta = $request->fahasta;   
    
        $cantregistro = $abortos->count(); 
    
        # Variable para indicar que tipo de reporte se esta generando
        $r_serie    = $request->serie;
        $r_fadesde  = $request->fadesde;
        $r_fahasta  = $request->fahasta;
        $r_causa    = $request->causa;

        # Varianle que indica el campo de ordenamiento
        $r_orden = $request->orderby;
        $r_ordertype = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para Indicar los logos.
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }


        if ($request->formato == "html") {
          
          #return view('reports.xls.abortos',compact('finca','abortos','fechadereporte','cantregistro','rangofechadesde','rangofechahasta'));
           
           return view('reports.xls.abortos', get_defined_vars());
        }

        if ($request->formato == "Pdf") {
            
            $pdf = PDF::loadView('reports.abortos', get_defined_vars());

            # $pdf = PDF::loadView('reports.abortos', compact('nombrefinca','abortos','fechadereporte','cantregistro','rangofechadesde','rangofechahasta'));
            
            $pdf->setOptions([
                'margin-top'   => 45,
                'page-size'    => 'letter',
                'footer-center'  => '[page]',
                'header-html'  => view('layouts.headers.header_abortos',get_defined_vars()), 
            ]);

            return $pdf->download('Abortos_Registrados.pdf');
        }

        if ($request->formato == "xls") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            return Excel::download(new Abortos($finca,$abortos,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta, $r_serie, $r_fadesde, $r_fahasta, $r_causa, $logoFinca, $logoSistema, $r_orden, $formato, $r_ordertype), 'Abortos_Registrados.xlsx');
        }
    }

   public function report_partosnc(Request $request, $id_finca)
   {
        # return $request;
        $finca = sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre;

        $seriesIn = explode(',', $request->serie); 
        
        $razonIn = explode(',',$request->razon);

        $tiempoPre = $request->tiempoprenez*30;
   
        # Colocamos una validacion

        $fechaI = $request->fregistrodesde;#$request->fepdesde;
        $fechaF = $request->fregistrohasta;#$request->fephasta;
        $query = HistoricoPrenez::select('sgprenhez_historicos.id_serie','sgprenhez_historicos.serie','sgprenhez_historicos.fepre', 'sgprenhez_historicos.fechculm','sgprenhez_historicos.fecap','sgprenhez_historicos.estemporada','sgprenhez_historicos.id_finca','sgprenhez_historicos.pre_culminada','sgprenhez_historicos.razon',DB::raw('CAST(sgprenhez_historicos.serie AS SIGNED) as ordenserie'),'sganims.chipt_id')
                
                ->join('sganims','sgprenhez_historicos.id_serie','=','sganims.id')
                ->where([
                        ['sgprenhez_historicos.id_finca','=',$id_finca],
                        ['sgprenhez_historicos.pre_culminada','=',0], #Preñez no culminada
                        ])
                ->with('sgpartosncs')
                ->with('sgabors')
                /*        
                ->with(['sgpartosncs' => function ($q) use($fechaI, $fechaF) {
                        $q->whereBetween('fecregistro',[$fechaI, $fechaF]);
                      }]) 
                ->with(['sgabors' => function ($qr) use($fechaI, $fechaF) {
                        $qr->whereBetween('fecr',[$fechaI, $fechaF]);
                      }])
                */         
                ->orderBy($request->orderby, $request->ordertype); #'$request->orderby'
                
                # Serie    
                ($request->serie==null) ? "":$query->whereIn('sgprenhez_historicos.serie',$seriesIn);
                # Razon    
                ($request->razon==null) ? "":$query->whereIn('sgprenhez_historicos.razon',$razonIn);
                
                # Fecha estimada de prenez
                ($request->fepdesde==null) ? "":$query->whereDate('sgprenhez_historicos.fepre','>=',$request->fepdesde);
                ($request->fephasta==null) ? "":$query->whereDate('sgprenhez_historicos.fepre','<=',$request->fephasta);

                #Fecha Registro
                ($request->fregistrodesde==null) ? "":$query->whereDate('sgprenhez_historicos.fregp','>=',$request->fregistrodesde);
                ($request->fregistrohasta==null) ? "":$query->whereDate('sgprenhez_historicos.fregp','<=',$request->fregistrohasta);

                #Fecha Registro de Aborto o Gestacion no Culminada
                ($request->fregdesde==null) ? "":$query->whereDate('sgprenhez_historicos.fechculm','>=',$request->fregdesde);
                ($request->freghasta==null) ? "":$query->whereDate('sgprenhez_historicos.fechculm','<=',$request->freghasta);

        $partosnc = $query->get(); #->groupBy('serie');

        #return $partosnc;

        $fechadereporte = Carbon::now(); 

        $rangofechadesde = $request->fpncdesde;
        $rangofechahasta = $request->fpnchasta;   
    
        $cantregistro = $partosnc->count(); 
    

        # Campos de la Cabecera

        # Variable para indicar Los filtros
        $r_serie    = $request->serie;
        $r_razon    = $request->razon;

        # Fecha de registro
        $r_fpncdesde  = $request->fregistrodesde;
        $r_fpnchasta  = $request->fregistrohasta;

        # Fecha Estimada de Prenez.
        $r_fepdesde  = $request->fepdesde;
        $r_fephasta  = $request->fephasta;
        
        # Fecha Estimada de Parto.
        $r_fapdesde  = $request->fapdesde;
        $r_faphasta  = $request->faphasta;

        # Varianle que indica el campo de ordenamiento
        $r_orden      = $request->orderby;
        $r_ordertype  = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para Indicar los logos.
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }



        if ($request->formato == "html") {
          
          return view('reports.xls.partosnc',get_defined_vars());
        }

        if ($request->formato == "Pdf") {
          
           $pdf = PDF::loadView('reports.partosnc',get_defined_vars());

           $pdf->setOptions([
                'margin-top'    => 13,
                'page-size'     => 'letter',
                'footer-center' => '[page]',
                'footer-font-size' => 8,
                'header-html'  => view('layouts.headers.header_partonc',get_defined_vars()), 
            ]);

            return $pdf->download('Registro_Gestacion_No_Culminadas.pdf');
        }

        if ($request->formato == "xls") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new PartosNoconcluidos($finca,$partosnc,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta, $r_serie, $r_fpncdesde,$r_fpnchasta,$r_fepdesde,$r_fephasta,$r_fapdesde, $r_faphasta, $r_orden, $formato, $logoFinca,$logoSistema, $r_razon, $r_ordertype), 'Gestacion_No_Culminadas.xlsx');
        }
   }

   public function report_palparpostservicio(Request $request, $id_finca)
   {
    
        #return $request;
        
        $finca = sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre;

        $serieExpl = (is_null($request->serie)) ? $request->serie : explode(',',$request->serie);
        
        $patoImplo = (is_null($request->patologia)) ? $request->patologia : implode(',',$request->patologia);

        if (is_null($request->diagnostico)) {
           $diag = $request->diagnostico;
        } else{
           $diagnosticoModel =  \App\Models\sgdiagnosticpalpaciones::findOrFail($request->diagnostico);  
           $diag = $diagnosticoModel->nombre; 
        }
      
      #  $retVal = ($request->orderby=='ordenserie') ? 'ASC' : 'DESC';
 
        $query = DB::table('sgpalps')
                ->select('sgpalps.id_serie','sganims.chipt_id','sgpalps.serie','sgtipologias.nomenclatura' ,'sgpalps.resp' ,'sgpalps.id_diagnostico', 'sgpalps.eval','sgpalps.patologia', 'sganims.nombrelote', 'sgdiagnosticpalpaciones.nombre','sgpalps.fechr', DB::raw('CAST(sgpalps.serie AS SIGNED) as ordenserie'))
                #->join('sgservs','sgservs.id_serie','=','sgpalps.id_serie')
                ->join('sgdiagnosticpalpaciones','sgdiagnosticpalpaciones.id_diagnostico','=','sgpalps.id_diagnostico')
                ->join('sganims','sganims.id','=','sgpalps.id_serie')
                ->join('sgtipologias','sganims.id_tipologia','=','sgtipologias.id_tipologia')
                ->where('sgpalps.id_finca','=',$id_finca)
                ->orderBy($request->orderby, $request->ordertype);
                         
                ($request->serie==null) ? "":$query->whereIn('sgpalps.serie',$serieExpl);
                ($request->fpaldesde==null) ? "":$query->whereDate('sgpalps.fechr','>=',$request->fpaldesde);
                ($request->fpalhasta==null) ? "":$query->whereDate('sgpalps.fechr','<=',$request->fpalhasta);
                
                ($request->diagnostico==null) ? "":$query->where('sgpalps.id_diagnostico','=',$request->diagnostico);

                ($request->patologia==null) ? "":$query->whereIn('sgpalps.patologia',$request->patologia);
                ($request->obser==null) ? "":$query->where('sgpalps.eval','LIKE',"%".$request->obser."%");
                ($request->lote==null) ? "":$query->where('sganims.nombrelote','=',$request->lote);
        
        $palpacionPostService = $query->get()->groupBy('resp'); 
        
        $palpSinAgrupar     = $query->get();

        $palpAgrupdosLotes  = $query->get()->groupBy('nombrelote');    
 
        $diagnosticos = DB::table('sgdiagnosticpalpaciones')->get();

        $user = DB::table('users')
            ->where('id','!=',1)
            ->get();


        $fechadereporte = Carbon::now(); 

        $rangofechadesde = $request->fpaldesde;
        $rangofechahasta = $request->fpalhasta;   
    
        $cantregistro = $palpacionPostService->count(); 
    
        # Variable para indicar Los filtros
        $r_serie      = $request->serie;
        $r_patologia  = $patoImplo;
        $r_fpaldesde  = $request->fpaldesde;
        $r_fpalhasta    = $request->fpalhasta;
        $r_diagnostico  = $diag;
        $r_obser        = $request->obser;
        $r_lote        = $request->lote;

        # Varianle que indica el campo de ordenamiento
        $r_orden        = $request->orderby;
        $r_ordertype    = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para Indicar los logos.
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }


        //return $palpacionPostService; 


        if ($request->formato == "html") {
          
          return view('reports.xls.palpacion_postservicio',get_defined_vars());
        }

        if ($request->formato == "Pdf") {
          
           $pdf = PDF::loadView('reports.palpacion_postservicio',get_defined_vars());

           $pdf->setOptions([
                'margin-top'    => 13,
                'page-size'     => 'letter',
                'footer-center'     => '[page]',
                'footer-font-size'  => 8,
                'header-html'  => view('layouts.headers.header_palpacion_postservicio',get_defined_vars()), 
            ]);

            return $pdf->download('Series_Pŕoximas_a_Palpar_(Post-Servicio).pdf');
        }


        if ($request->formato == "xls") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new SeriesProxPalpar($finca,$palpacionPostService,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta, $r_serie,$r_patologia,$r_fpaldesde,$r_fpalhasta,$r_diagnostico,$r_obser,$r_orden,$formato,$logoFinca,$logoSistema, $palpSinAgrupar, $palpAgrupdosLotes, $diagnosticos, $user, $r_lote, $r_ordertype), 'Registro_de_Series_Palpadas.xlsx');
        }
   }

   public function report_palparpostparto(Request $request, $id_finca)
   {
    

         //return $request; 
        $finca = sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre;

        $query = DB::table('sgpalps')
                ->select('sgpalps.id_serie','sgpalps.serie', 'sgpalps.id_diagnostico', 'sgpalps.eval','sgpalps.patologia','sgdiagnosticpalpaciones.nombre','sgpalps.prcita', 'sganims.nombrelote', 'sganims.fecus','sgpalps.fechr','sgservs.toro', 'sgservs.snro','sgservs.paju', 'sganims.fecup','sganims.nparto','sganims.abort','sgservs.fecha')
                ->join('sgservs','sgservs.id_serie','=','sgpalps.id_serie')
                ->join('sgdiagnosticpalpaciones','sgdiagnosticpalpaciones.id_diagnostico','=','sgpalps.id_diagnostico')
                ->join('sganims','sganims.id','=','sgpalps.id_serie')
                ->where('sgpalps.id_finca','=',$id_finca)
                ->orderBy($request->orderby,'ASC');
                         
                ($request->serie==null) ? "":$query->where('sgpalps.serie','=',$request->serie);

                ($request->fsdesde==null) ? "":$query->whereDate('sgpalps.fechr','>=',$request->fsdesde);
                ($request->fshasta==null) ? "":$query->whereDate('sgpalps.fechr','<=',$request->fshasta);
                ($request->tipo==null) ? "":$query->where('sganims.id_tipologia','=',$request->tipo);
        
        $palpacionPostParto = $query->get(); 
            
            
        $fechadereporte = Carbon::now(); 

        $rangofechadesde = $request->fsdesde;
        $rangofechahasta = $request->fshasta;   
    
        $cantregistro = $palpacionPostParto->count(); 

        //return $palpacionPostParto; 

        if ($request->formato == "html") {
          
          return view('reports.xls.palpacion_postparto',compact('nombrefinca','palpacionPostParto','fechadereporte','cantregistro','rangofechadesde','rangofechahasta'));
        }

        if ($request->formato == "Pdf") {
          
           $pdf = PDF::loadView('reports.palpacion_postparto',compact('nombrefinca','palpacionPostParto','fechadereporte','cantregistro','rangofechadesde','rangofechahasta'));

           $pdf->setOptions([
                'margin-top'   => 45,
                'page-size'    => 'letter',
                'footer-center'  => '[page]',
                'header-html'  => view('layouts.headers.header_palpacion_postparto',compact('nombrefinca','fechadereporte','cantregistro','rangofechadesde','rangofechahasta')), 
            ]);

            return $pdf->download('Series_Pŕoximas_a_Palpar_(Post-Parto).pdf');
        }

        if ($request->formato == "xls") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new SeriesProxPalparParto($nombrefinca,$palpacionPostParto,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta), 'Series_Pŕoximas_a_Palpar_(Post-Parto).xlsx');
        }    
   
   }

   public function report_temporada_reproductiva(Request $request, $id_finca) 
   {
        
        $finca = sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre;

        #Con el modelo finca obtenemos el id de la especie para filtrar
        #la tabla sgrazas. 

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
        
        if ( is_null($request->tempReprod) || ($request->tempReprod=="") ) {
            return back()->with('msj','temp'); 
        }

        # harcode
        $retVal = ($request->tiporeporte==0) ? "1" : "0" ;

        # Obtenemos el parametro de ganaderia de la finca
        $pG = DB::table('sgparametros_ganaderias')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->get();

        if(!$pG->count()>0){
            return back()->with('sin','parametro');
        }
            
        foreach ($pG as $value) {
            $dDestete = $value->diasaldestete;
        }  

        # Calcularemos las primera fecha de prenez y la ultima de prenez para poder obtener el rango 
        # de Vientres y asi calcular el rango de nacimientos.

        $pRA = DB::table('sgparametros_reproduccion_animals')->where([['id_finca',$id_finca]])->get(); 

        # Validamos que exista el parametro

        if(!$pRA->count()>0){
            return back()->with('sin','parametro');
        }

        foreach ($pRA as $value) {
           $tg = $value->tiempogestacion;
        }


        # Obtenemos la temporada
        $tempQuery = DB::table('sgtempreprods')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->orderBy('id','ASC');
            ($request->tempReprod==null) ? "":$tempQuery->where('id','=',$request->tempReprod);

        $temporadaQuery = $tempQuery->get();  

        if ($temporadaQuery->count()>0) {
            # Vamos a obtener las fechas inicial y fin de la campaña
            foreach ($temporadaQuery as $value) {
                $fIniCamp = $value->fecini;
                $fFinCamp = $value->fecfin;
                $nameTempReprod = $value->nombre;        
            }        // code...
        } else {
                $fIniCamp = null;
                $fFinCamp = null;
                $nameTempReprod = null;        
        }

        #Calculamos con la fecha fin de la camapaña un rago de 3 meses hacia detras

        $rangFechIni = Carbon::parse($fFinCamp)->subMonth(3)->format('Y-m-d');   
        $rangFechFin = Carbon::parse($fFinCamp)->addMonths(3)->format('Y-m-d');


        $tipologia = DB::table('sgtipologias')
            ->where([
                    ['id_especie',$especie_finca],
                    ])
            ->get();

       
        $pesoMiniH = $tipologia->where('sexo',0)->min('peso');
        $pesoPromH = $tipologia->where('sexo',0)->avg('peso');
        $pesoMaxiH = $tipologia->where('sexo',0)->max('peso');


        $pesoMiniM = $tipologia->where('sexo',1)->min('peso');
        $pesoPromM = $tipologia->where('sexo',1)->avg('peso');
        $pesoMaxiM = $tipologia->where('sexo',1)->max('peso');


        # -> Calculos para Obtener los Animales entrantes en Monta
            # Obtenemos los ciclos
            $cQuery = DB::table('sgciclos')
                ->where([
                        ['sgciclos.id_finca',$id_finca],
                        ])
                ->orderBy('id_ciclo','ASC');

                ($request->tempReprod==null) ? "":$cQuery->where('sgciclos.id_temp_reprod','=',$request->tempReprod);

            $cicloQuery = $cQuery->get()->groupBy('ciclo');  

            $fechaInicioMonta = $cQuery->min('fechainicialciclo');
            $fechafinalMonta  = $cQuery->max('fechafinalciclo');

            $mesInicioMonta = Carbon::parse($fechaInicioMonta)->format('m');
            $mesFinMonta    = Carbon::parse($fechafinalMonta)->format('m');

            $yearInicioMonta = Carbon::parse($fechaInicioMonta)->format('Y');
            $yearFinMonta    = Carbon::parse($fechafinalMonta)->format('Y');

            $latestTipo = DB::table('sgtipologias')
                ->select('nombre_tipologia as b','nomenclatura')
                ->where('id_especie',$especie_finca)
                ->groupBy('nombre_tipologia','nomenclatura');

            # Datos Iniciales de la monta.    
            $query0 = DB::table('sgmontas')
                    ->select('sgmontas.id_serie','sgmontas.serie','sganims.chipt_id','sgmontas.idtipoentrante','sgtipologias.nomenclatura as tipoentrante','sgtipologias.nombre_tipologia as nombre_tipo','sgmontas.tipologia_salida','sganims.tipo as tipoactual', 'sgmontas.id_lotemonta','sglotemontas.nombre_lote', 'sgciclos.id_ciclo','sgciclos.ciclo', 'sgciclos.duracion','sgciclos.tipomonta','sgciclos.fechainicialciclo','sgciclos.fechafinalciclo','sgtempreprods.nombre as nombre_temporada', 'sgtempreprods.fecini', 'sgtempreprods.fecfin', 'sgtempreprods.fecdefcierre', 'sganims.sexo','sganims.prenada','sgmontas.fecreg','sgmontas.fecfinrepaso', 'latest_tipo.nomenclatura as nomenclaturaactual','sgmontas.activo' ,
                        DB::raw('CAST(sgmontas.serie AS SIGNED) as ordenserie'))

                    ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
                    ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
                    ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
                    ->join('sganims','sganims.id','=','sgmontas.id_serie')
                    ->join('sgtipologias','sgtipologias.id_tipologia','=','sgmontas.idtipoentrante')
                    
                    ->joinSub($latestTipo, 'latest_tipo', function ($join) {
                            $join->on('sganims.tipo', '=', 'latest_tipo.b');
                            })
                    #->whereMonth('sgmontas.fecreg','=',$mesInicioMonta)
                    #->whereYear('sgmontas.fecreg','=',$yearInicioMonta)
                    #->whereMonth('sgmontas.fecreg','<=',$mesFinMonta)
                    ->where([
                            ['sgtempreprods.id_finca','=',$id_finca],
                            ['sgmontas.tipo_reg','=',"E"],
                            ])
                    ->orderBy($request->orderby,'ASC');
                                     
                    ($request->tempReprod==null) ? "":$query0->where('sgtempreprods.id','=',$request->tempReprod);
            
            $animalesEntranteMonta = $query0->get();   

            # Datos para la tabla de Animales que entraron a la monta. 
            $vtresEntrantes         = $animalesEntranteMonta->where('sexo',0)->groupBy('ciclo');
            $countVtresEntrantes    = $animalesEntranteMonta->where('sexo',0)->count(); 
            # End Datos Iniciales de la monta

            # Machos en la Monta
            $machosMonta = $animalesEntranteMonta->where('sexo',1)->groupBy('ciclo');
            $totalMachos = $animalesEntranteMonta->where('sexo',1)->count();

            # Vector para completar el Array. 
            #$vectorcicloQuery = $animalesEntranteMonta->countBy('ciclo');

        #-> End. Calculos de Animales Entrantes en Monta.

        #-> Obtenemos los animales en monta por tipologia
            # Con estos datos construiremos la 2da Tabla. Tipologias Entrantes y Salientes.
            # TipoEntrante
            $animalEntrateTipo = $animalesEntranteMonta->countBy('tipoentrante');

            #TipoActual Saliente
            $animalSalienteTipo = $animalesEntranteMonta->countBy('nomenclaturaactual');

            # Union de la dos consultas 
            $arrTipoMain = $animalEntrateTipo->merge($animalSalienteTipo);

        #->End.

        # Progreso de la Monta | Aqui sacaremos los calculos
        $query = DB::table('sgmontas')
                ->select('sgmontas.id_serie','sgmontas.serie','sganims.chipt_id','sgmontas.idtipoentrante','sgtipologias.nomenclatura as tipoentrante','sgtipologias.nombre_tipologia as nombre_tipo','sgmontas.tipologia_salida','sganims.tipo as tipoactual', 'sgmontas.id_lotemonta','sglotemontas.nombre_lote', 'sgciclos.id_ciclo','sgciclos.ciclo', 'sgciclos.duracion','sgciclos.tipomonta','sgciclos.fechainicialciclo','sgciclos.fechafinalciclo','sgtempreprods.nombre as nombre_temporada', 'sgtempreprods.fecini', 'sgtempreprods.fecfin', 'sgtempreprods.fecdefcierre', 'sganims.sexo','sganims.prenada','sgmontas.fecreg','sgmontas.fecfinrepaso', 'latest_tipo.nomenclatura as nomenclaturaactual','sgmontas.updated_at','sgmontas.activo','sgmontas.tipo_reg',
                    DB::raw('CAST(sgmontas.serie AS SIGNED) as ordenserie'))

                ->join('sglotemontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta')
                ->join('sgciclos','sgciclos.id_ciclo','=','sglotemontas.id_ciclo')
                ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
                ->join('sganims','sganims.id','=','sgmontas.id_serie')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sgmontas.idtipoentrante')
                
                ->joinSub($latestTipo, 'latest_tipo', function ($join) {
                        $join->on('sganims.tipo', '=', 'latest_tipo.b');
                        })
                ->where('sgtempreprods.id_finca','=',$id_finca)
                ->orderBy($request->orderby,$request->ordertype);
                                 
                ($request->tempReprod==null) ? "":$query->where('sgtempreprods.id','=',$request->tempReprod);
        
        $loteMonta = $query->get()->groupBy('ciclo');    

        # Todo lo datos de la monta general
        $dataGeneral = $query->get(); 
        $detalleMonta =  $query->get()->groupBy('nombre_lote');

        # Detalle de Vientres en la Monta Agrupados por ciclos
        $vientresMonta = $dataGeneral->where('sexo',0)->groupBy('ciclo'); 
        
        # Conteo de Vientres filtrados por fecha inicial de registro                            
        $countVM = $dataGeneral->where('sexo',0)->count();

        # Vector para completar el Array. 
        $arrayQuery = $dataGeneral->countBy('ciclo');

        # Machos en la Monta
        $machosMontaProg = $dataGeneral->where('sexo',1)->groupBy('ciclo');
        $totalMachosProg = $dataGeneral->where('sexo',1)->count(); 

        #Obtenemos los vientres inactivos
        $vientresInactivos = $dataGeneral->where('sexo',0)->where('activo',0)->groupBy('ciclo');

        # Obtenemos los vientres activos
        $vientresActivos = $dataGeneral->where('sexo',0)->where('activo',1)->groupBy('ciclo');

        $countVinac = $dataGeneral->where('sexo',0)->where('activo',0)->count();
        $countVact  = $dataGeneral->where('sexo',0)->where('activo',1)->count();


        # Obtenemos los vientres por cada lote
        $servCount  = [];
        foreach ($vtresEntrantes as $key => $vientre) {
            $idVientres = [];
            # $celos = [];
            foreach ($vientre as $item) {
                $idVientres [] = $item->id_serie;
            }

            #Calculamos de los vientres activos cuales han sidos servidos
            $servCount [$key] = DB::table('sgservs')
                ->join('sgciclos','sgciclos.id_ciclo','=','sgservs.id_ciclo')
                ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
                ->where([
                        ['sgservs.id_finca', $id_finca],
                      # ['estemporada',1],
                        ['sgtempreprods.id',$request->tempReprod],
                        ['sgservs.snro',1], # se toma el primer servicio
                        ])
                ->whereIn('sgservs.id_serie',$idVientres)
                ->count();
                #->get();
        }

        #Se aumengta a un mes la fecha final de la monta para garantizar un rango mas amplio
        $fechaFinalMas = Carbon::parse($fechafinalMonta)->addMonth(1)->format('Y-m-d');

        $preCount   = [];
        $partCount  = [];
        $abortCount = [];
        $prencCount = [];
        $vacias = [];    
        
        
        foreach ($vientresMonta as $key => $vientreMonta) {
            $idVientresMonta = [];
            $idVientresUnicosMonta = [];            
            foreach ($vientreMonta as $value) {
               $idVientresMonta [] = $value->id_serie;
               $cicloId = $value->id_ciclo;
               $idVientresUnicosMonta [] = $value->id_serie;
            }

            #Calculamos las preñeces
            #Calculamos de los vientres activos cuales han sidos servidos
            $preCount [$key] = DB::table('sgprenhez_historicos')
                ->join('sgciclos','sgciclos.id_ciclo','=','sgprenhez_historicos.id_ciclo')
                ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
                ->where([
                        ['sgprenhez_historicos.id_finca', $id_finca],
                        ['sgprenhez_historicos.tempid',$request->tempReprod],
                        ['sgprenhez_historicos.id_ciclo','=',$cicloId], 
                        ])
                #->whereIn('sgprenhez_historicos.id_serie',$idVientresMonta)   
                ->count();
                # ->get();     
            
            #Calculamos de los vientres activos cuales han sidos servidos
            $partCount = DB::table('sgpartos')
                ->where([
                        ['sgpartos.id_finca', $id_finca],
                        ['sgpartos.tempid',$request->tempReprod],
                        ['sgpartos.id_ciclo','=',$cicloId],
                        ])
                # ->whereIn('sgpartos.id_serie',$idVientresMonta)
                #->count();
                ->get();  
            
            $conteoPartosSexo [$key] = $partCount->countBy('sexo');

            $seriesNac  = $partCount->pluck('becer');  

            #Calculamos de los vientres activos cuales han sidos servidos
            $abortCount [$key] = DB::table('sgabors')
                ->where([
                        ['sgabors.id_finca', $id_finca],
                        ['sgabors.tempid', $request->tempReprod],
                        ['sgabors.id_ciclo','=',$cicloId],
                        ])
                ->count();
                #->get();  

            #Calculamos de los vientres activos cuales han sidos servidos
            $prencCount [$key] = DB::table('sgpartosncs')
              
                ->where([
                        ['sgpartosncs.id_finca', $id_finca],
                        ['sgpartosncs.tempid', $request->tempReprod],
                        ['sgpartosncs.id_ciclo','=',$cicloId],
                        ])
                #->whereIn('sgpartosncs.id_serie',$idVientresMonta)
                ->count();
                #->get();  
            
            # Vientres prenadas que estan inactivas
            $preCountInact [$key] = DB::table('sgprenhez_historicos')
                ->join('sgciclos','sgciclos.id_ciclo','=','sgprenhez_historicos.id_ciclo')
                ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
                ->join('sganims','sganims.id','=','sgprenhez_historicos.id_serie')
                ->where([
                        ['sgprenhez_historicos.id_finca', $id_finca],
                        ['sgprenhez_historicos.tempid',$request->tempReprod],
                        ['sgprenhez_historicos.id_ciclo','=',$cicloId],
                        ['sgprenhez_historicos.pre_culminada',null],
                        ['sganims.status',0], 
                        ])
                #->whereIn('sgprenhez_historicos.id_serie',$idVientresMonta)   
                ->count();

            $preCountPluck  = DB::table('sgprenhez_historicos')
                ->join('sgciclos','sgciclos.id_ciclo','=','sgprenhez_historicos.id_ciclo')
                ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
                ->where([
                        ['sgprenhez_historicos.id_finca', $id_finca],
                        ['sgprenhez_historicos.tempid',$request->tempReprod],
                        ])
                ->pluck('id_serie');         
                
            $vacias [$key] =  collect($idVientresUnicosMonta)->diff($preCountPluck);

            # Partos Muertos
            $partTempoMuertos = DB::table('sganims')
                ->select('sganims.id','sganims.serie','sganims.sexo','sganims.codmadre','sganims.codpadre','sganims.fnac','sghsals.obser','sghsals.motivo', DB::raw('CAST(sganims.serie as SIGNED) as ordenserie'))   
                ->leftjoin('sghsals','sghsals.id_serie','=','sganims.id')   
                ->where([
                        ['sganims.id_finca', $id_finca],
                        ['sganims.destatado',0],
                        ['sghsals.motivo','=','Muerte'],
                        ])
                ->whereIn('sganims.serie',$seriesNac)
                #->count();
                ->get(); 
            
            $conteoPartosMuertosSexo [$key] = $partTempoMuertos->countBy('sexo');

            $destetes = DB::table('sgpesos')
                ->join('sgciclos','sgciclos.id_ciclo','=','sgpesos.id_ciclo')
                ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
                ->join('sganims','sganims.id','=','sgpesos.id_serie')
                ->where([
                        ['sgpesos.id_finca', $id_finca],
                        ['sgpesos.tempid',$request->tempReprod],
                        ['sgpesos.id_ciclo','=',$cicloId],
                        ['sgpesos.destetado',1],
                        ])
                ->whereIn('sganims.serie',$seriesNac)  
                ->get();

             $conteoDesteteSexo [$key] = $destetes->countBy('sexo');

        }
        
        $totalabortCount = array_sum($abortCount); 
        $totalprencCount = array_sum($prencCount);
        $totalServCount  = array_sum($servCount);
        $totalpreCount   = array_sum($preCount);

        $coleccionPartos = collect($conteoPartosSexo);
            $totalHembras = $coleccionPartos->pluck('0')->sum();
            $totalMachos  = $coleccionPartos->pluck('1')->sum();
            $totalNoId    = $coleccionPartos->pluck('')->sum();

        $coleccionPartosMuertos = collect($conteoPartosMuertosSexo);
            $totalNacMuertosHembras = $coleccionPartosMuertos->pluck('0')->sum();
            $totalNacMuertosMachos  = $coleccionPartosMuertos->pluck('1')->sum();

        $coleccionDestetes = collect($conteoDesteteSexo);
            $totalDesteteHembras = $coleccionDestetes->pluck('0')->sum();
            $totalDesteteMachos  = $coleccionDestetes->pluck('1')->sum();

            
        # Calcularemos la cantidad de Vientres en Inseminación
        # HARDCODE, ya qque el método no cambiará.
        $vientresIa = $animalesEntranteMonta->where('tipomonta','=','Inseminación Artificial / Monta Controlada')->count();        
        
        $serviciosMont  = DB::table('sgservs')
                ->join('sgciclos','sgciclos.id_ciclo','=','sgservs.id_ciclo')
                ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
                ->where([
                        ['sgservs.id_finca', $id_finca],
                        ['sgtempreprods.id',$request->tempReprod],
                        ])
                ->get();       
        
        # Con los servicio agrupados por series contamos la cantidad de series que fueron servidas

        $primerServ     = $serviciosMont->where('snro','=',1)->count();
        $segundoServ    = $serviciosMont->where('snro','=',2)->count();
        $cantServ       = $serviciosMont->count();


       # $countpajuelaMonta = $serviciosMont->sum('cant_paju');
        
        $prenezLograda = DB::table('sgprenhezs')
                ->join('sgciclos','sgciclos.id_ciclo','=','sgprenhezs.id_ciclo')
                ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
                ->where([
                        ['sgprenhezs.id_finca', $id_finca],
                        ['sgtempreprods.id',$request->tempReprod],
                      #  ['sgprenhezs.toropaj','!=',null],
                      # ['estemporada',1],
                      # ['sgservs.snro',1], # se toma el primer servicio
                        ])
                ->whereIn('sgprenhezs.id_serie',$idVientres)
                ->get();
    
        # Preneces de la Temporada tanto de Servicio como del Repaso
        $prenecesPorServicios = $prenezLograda->where('toropaj','!=',null)->count();        
        $prenecesPorRepaso = $prenezLograda->where('torotemp','!=',null)->count();
        # /End. 

        # Pajuelas usadas en la Monta   
        $pajuela = $serviciosMont->unique('paju')->pluck('paju'); 
        $totalPajuUse = $serviciosMont->where('paju','<>',null)->count();  
        # /End.

        $prenezLogradaPaju = DB::table('sgprenhezs')
                ->join('sgciclos','sgciclos.id_ciclo','=','sgprenhezs.id_ciclo')
                ->join('sgtempreprods','sgtempreprods.id','=','sgciclos.id_temp_reprod')
                ->where([
                        ['sgprenhezs.id_finca', $id_finca],
                        ['sgtempreprods.id',$request->tempReprod],
                        ])
                ->whereIn('toropaj',$pajuela)
                ->get(); 

        $ps = $prenezLogradaPaju->countBy('toropaj');
        
        $cPlogradas = $prenezLogradaPaju->count();         

       
        $fechadereporte = Carbon::now(); 

        $rangofechadesde = $request->fsdesde;
        $rangofechahasta = $request->fshasta;   

        # $tipoPalpacionesEs  = $palpacionEspecifica->groupBy('resp'); 
        $cantregistro = $loteMonta->count(); 

        $retValTipoReport = ($request->tiporeporte == 0 ) ? "Detallado" : "Resumen";


        # Campos de la Cabecera
        # Variable para indicar Los filtros
        $r_tiporeporte    = $retValTipoReport;
        $r_tempReprod     = $nameTempReprod;

        # Varianle que indica el campo de ordenamiento
        $r_orden     = $request->orderby;
        $r_ordertype = $request->ordertype;


        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para Indicar los logos.
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }


        if ($request->formato == "html") {
          
          return view('reports.xls.temporada_reproduccion', get_defined_vars());
        }

        if ($request->formato == "Pdf") {
          
           $pdf = PDF::loadView('reports.temporada_reproduccion',get_defined_vars());
          
            $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'footer-font-size'  => 8,
                'header-html'  => view('layouts.headers.header_temporada_reproduccion',get_defined_vars()), 
            ]);
          

            return $pdf->download('Reporte_Temporada_Reproductiva.pdf');
        }

        if ($request->formato == "xls") {
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);
            
            return Excel::download(new TemporadaReproduccion($finca, $r_tempReprod, $r_orden, $r_ordertype, $r_tiporeporte, $temporadaQuery, $retVal, $cicloQuery, $vtresEntrantes, $machosMonta, $countVtresEntrantes, $vientresMonta, $vientresInactivos, $vientresActivos, $preCount, $preCountInact, $conteoPartosSexo, $abortCount, $prencCount, $conteoPartosMuertosSexo, $conteoDesteteSexo, $countVinac, $countVact, $totalHembras, $totalMachos, $totalNoId, $totalabortCount, $totalprencCount, $totalNacMuertosHembras, $totalNacMuertosMachos, $totalDesteteHembras, $totalDesteteMachos,$vientresIa,$primerServ, $segundoServ, $formato, $logoFinca, $logoSistema, $fechadereporte, $rangofechadesde, $rangofechahasta, $cantregistro, $cantServ, $pajuela, $serviciosMont, $ps, $totalPajuUse, $cPlogradas ), 'Reporte_Temporada_Reproductiva.xlsx');
        }    

   }

   public function report_proximasparir(Request $request, $id_finca)
   {

        #return $request;

        $finca = sgfinca::findOrFail($id_finca);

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
        
        $tipologia = DB::table('sgtipologias')
            ->where([
                    ['id_especie',$especie_finca],
                    ])
            ->get();

        $nombrefinca = $finca->nombre; 

        $serieExpl = (is_null($request->serie)) ? $request->serie : explode(',',$request->serie);

        $torosImpl = (is_null($request->toros)) ? $request->toros : implode(',', $request->toros);
       
        $pajueImpl = (is_null($request->pajuela)) ? $request->pajuela : implode(',', $request->pajuela);

        # Calculamos el tiempo de gestacion en meses
        $tgm = 'TIMESTAMPDIFF(MONTH, sgprenhezs.fepre, CURDATE())';

        # Calculamos el tiempo de gestacion en DIAS
        $tgd = 'TIMESTAMPDIFF(DAY, sgprenhezs.fepre, CURDATE())';

        $mtPre = $tgm.'*31';
        $daysPre = 'ABS(TIMESTAMPDIFF(DAY, sgprenhezs.fepre, CURDATE()) -'.$mtPre.')';
        
       

        $query = DB::table('sgprenhezs')
                ->select('sgprenhezs.id_serie','sganims.status','sganims.chipt_id','sgprenhezs.serie', 'sganims.tipo','sgprenhezs.fepre' ,'sgprenhezs.fecap', 'sganims.fecup', 'sgprenhezs.fecser', 'sganims.fecua', 'sganims.fecupartonc', 'sganims.npartorepor', 'sganims.nabortoreport', 'sganims.npartonc', 'sgprenhezs.mesespre','sgprenhezs.dias_prenez', 'sganims.nombrelote','sgprenhezs.toropaj', 'sgprenhezs.torotemp','sgtipologias.nomenclatura','sgprenhezs.pre_culminada','sganims.prenada','sgprenhezs.estemporada', DB::raw($tgm." ".'as tiempoGestaMeses'), DB::raw($tgd." ".'as tiempoGestaDias'),DB::raw($daysPre." ".'as predays') ,
                    DB::raw('CAST(sgprenhezs.serie AS SIGNED) as ordenserie'),'sgprenhezs.intdiaabi','sgprenhezs.intestpar' )
                ->join('sganims', 'sganims.id','=', 'sgprenhezs.id_serie')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                ->where([
                        ['sgprenhezs.id_finca','=',$id_finca],
                        ['sganims.prenada','=',1], # Estatus
                        ['sganims.status','=',1], #Estus Activo
                        ])
                ->orderBy($request->orderby,$request->ordertype);
                         
                ($request->serie==null) ? "":$query->whereIn('sgprenhezs.serie',$serieExpl);
                ($request->fapdesde==null) ? "":$query->whereDate('sgprenhezs.fecap','>=',$request->fapdesde);
                ($request->faphasta==null) ? "":$query->whereDate('sgprenhezs.fecap','<=',$request->faphasta);

                ($request->toros==null) ? "":$query->whereIn('sgprenhezs.torotemp',$request->toros);
                ($request->pajuela==null) ? "":$query->whereIn('sgprenhezs.toropaj',$request->pajuela);
                
        $proximasParir = $query->get(); 
            

        $fechadereporte = Carbon::now(); 

        $rangofechadesde = $request->fapdesde;
        $rangofechahasta = $request->faphasta;   
    
        $cantregistro = $proximasParir->count(); 
    

        # Campos de la Cabecera

        # Variable para indicar Los filtros
        $r_serie        = $request->serie;
        $r_fapdesde     = $request->fapdesde;
        $r_faphasta     = $request->faphasta;
        
        $r_toros        = $torosImpl;
        $r_pajuela      = $pajueImpl;

        # Varianle que indica el campo de ordenamiento
        $r_orden = $request->orderby;
        $r_ordertype = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para Indicar los logos.
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.
        $logoFinca = $urlLogo;    
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }


        if ($request->formato == "html") {
          
          return view('reports.xls.series_prox_parir',get_defined_vars());
        }

        if ($request->formato == "Pdf") {
            
            $pdf = PDF::loadView('reports.series_prox_parir',get_defined_vars());
        
            $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'orientation'       => 'Landscape',
                'footer-font-size'  => 8,
                'header-html'   => view('layouts.headers.header_series_prox_parir',get_defined_vars()), 
            ]);
  
            return $pdf->download('Series_Próximas_Parir.pdf');
        }

        
        if ($request->formato == "xls") {
            
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            return Excel::download(new ProximasParir($finca,$proximasParir,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta, $r_serie,$r_fapdesde,$r_faphasta,$r_toros,$r_pajuela, $r_orden,$formato,$logoFinca,$logoSistema, $tipologia, $r_ordertype), 'Series_Proximas_Parir.xlsx');
        }

   }

   public function report_pesos_registrados (Request $request,  $id_finca)
   {

         
        $fechadereporte = Carbon::now();
            
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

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


    
        $tipologia = DB::table('sgtipologias')
            ->where([
                    ['id_especie',$especie_finca],
                    ])
            ->get();

    
        if (!is_null($request->tipo)) {
        
            $tipologiaName = DB::table('sgtipologias')
                ->where([
                        ['id_especie',$especie_finca],
                        ])
                ->whereIn('id_tipologia',$request->tipo)
                ->get();

            $nameTipo = implode(',',$tipologiaName->pluck('nomenclatura')->toArray());
                  
        } 

        $nombrefinca = $finca->nombre;

        if (!is_null($request->serie)) {
            $sliceSerie = explode(',', $request->serie);
        }
        
        $query0 = DB::table('sganims')
            ->where([
                    ['id_finca',$id_finca],
                  #  ['status',1],
                    ]);
            ($request->tipo==null)  ? "":$query0->whereIn('id_tipologia',$request->tipo);
            ($request->serie==null) ? "":$query0->whereIn('serie',$sliceSerie);

        $idSeries =  $query0->pluck('id');   


        $query =DB::table('sgpesos')
                ->select('sgpesos.id_serie', 'sgpesos.serie', 'sgtipologias.nomenclatura','sganims.codmadre','sgpesos.fecha','sgpesos.peso','sgpesos.gdp','sgpesos.id_finca','sgpesos.dias','sgpesos.pgan','sgpesos.difdia','sgpesos.destetado', 'sganims.sexo',
                    DB::raw('CAST(sgpesos.serie AS SIGNED) as ordenserie'),'sgpesos.tipo' )
                ->join('sganims', 'sganims.id','=', 'sgpesos.id_serie')
                ->join('sgtipologias', 'sgtipologias.id_tipologia','=', 'sganims.id_tipologia')
                ->where('sgpesos.id_finca',$id_finca)
                ->orderBy($request->orderby,$request->ordertype);
                if($request->tipe==1){
                    ($request->tipe==null) ? "":$query->where('sgpesos.destetado','=',1);
                }
                if($request->tipe==2){
                    ($request->tipe==null) ? "":$query->where('sgpesos.destetado','=',0);
                }    

                $query->whereIn('id_serie',$idSeries);
               # ($request->serie==null) ? "":$query->whereIn('sgpesos.serie',$sliceSerie);
                ($request->fpdesde==null) ? "":$query->whereDate('sgpesos.fecha','>=',$request->fpdesde);
                ($request->fphasta==null) ? "":$query->whereDate('sgpesos.fecha','<=',$request->fphasta);
               # ($request->tipo==null) ? "":$query->whereIn('sganims.id_tipologia',$request->tipo);
                
        $pesoreport = $query->get(); 

        $cantregistro=$pesoreport->count(); 

        $prompeso = round(collect($pesoreport)->avg('peso'),2);
        $prompgdp = round(collect($pesoreport)->avg('gdp'),2);
        $prompPgan = round(collect($pesoreport)->avg('pgan'),2);
        $promDifDia = round(collect($pesoreport)->avg('difdia'),2);


        $pesoPormM = round($pesoreport->where('sexo',1)->avg('peso'),2);
        $pesoPormH = round($pesoreport->where('sexo',0)->avg('peso'),2);

        $pesoPormMD = round($pesoreport->where('sexo',1)->where('destetado',1)->avg('peso'),2);
        $pesoPormHD = round($pesoreport->where('sexo',0)->where('destetado',1)->avg('peso'),2);



        $rangofechadesde = $request->fpdesde;
        $rangofechahasta = $request->fphasta;   

         # Campos de la Cabecera

        # Variable para indicar Los filtros
        $r_serie    = $request->serie;
        $r_fpdesde  = $request->fpdesde;
        $r_fphasta  = $request->fphasta;
        $r_tipe     = $request->tipe; # Indica el tipo de reporte a imprimir
        $r_tipo     = (!is_null($request->tipo)) ? $nameTipo : $request->tipo;  # Idenfica el filtro por tipologia

        # Varianle que indica el campo de ordenamiento
        $r_orden     = $request->orderby;
        $r_ordenType = $request->ordertype;
        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;

        
        # Variables para el logo
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca   = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }


        

        if ($request->formato == "html") {
          
          return view('reports.xls.peso_registrados',get_defined_vars());
        }

        if ($request->formato == "Pdf") {
            
            $pdf = PDF::loadView('reports.pesos_registrados',get_defined_vars());
        
            $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                #'orientation'      => 'Portrait',
                'footer-font-size'  => 8,
                'header-html'   => view('layouts.headers.header_peso_registrado',get_defined_vars()), 
            ]);
  
            return $pdf->download('Reporte_Registro_de_Peso.pdf');
        }

        
        if ($request->formato == "xls") {
            
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new PesoRegistrados($finca,$pesoreport,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta,$prompeso, $prompgdp,$prompPgan,$promDifDia,$r_serie,$r_fpdesde,$r_fphasta,$r_tipe,$r_tipo,$r_orden,$formato,$logoFinca,$logoSistema, $tipologia, $pesoPormM, $pesoPormH, $pesoPormMD, $pesoPormHD,$r_ordenType), 'Reporte_Pesos_Registrados.xlsx');
        }        
                
   }



    public function report_detalle_pesos (Request $request,  $id_finca)
    {
       
        $fechadereporte = Carbon::now();    
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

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


        $tipologia = DB::table('sgtipologias')
            ->where([
                    ['id_especie',$especie_finca],
                    ])
            ->get();

        $nombrefinca = $finca->nombre;

        $seriesIn = explode(',', $request->serie);

        $valTipo = (is_null($request->tipo)) ? $request->tipo : implode(',',$request->tipo) ;

        $query = sganim::with('sgajusts')
                ->select('sganims.id','sganims.serie','sganims.chipt_id','sganims.status','sganims.codmadre','sganims.sexo','sgtipologias.nomenclatura','sganims.pesoi','sganims.pesodestete','sganims.pesoactual', DB::raw('TIMESTAMPDIFF(DAY, sganims.fnac, sganims.fecdes) AS difdia'),'sganims.ultgdp as gananciadepeso',DB::raw('CAST(sganims.serie AS SIGNED) as ordenserie') )
                ->join('sgtipologias', 'sgtipologias.id_tipologia','=', 'sganims.id_tipologia')
                ->where([
                        ['sganims.id_finca',$id_finca],
                        ['sganims.status',1], # Activo   
                        ])
                ->orderBy($request->orderby,$request->ordertype);

                ($request->serie==null) ? "":$query->whereIn('sganims.serie',$seriesIn);
                ($request->tipo==null) ? "":$query->whereIn('sganims.tipo',$request->tipo);
                /*
                ($request->fpdesde==null) ? "":$query->whereDate('sgpesos.fecha','>=',$request->fpdesde);
                ($request->fphasta==null) ? "":$query->whereDate('sgpesos.fecha','<=',$request->fphasta);
                */
        $detallepesoreport = $query->get(); 
        
        $cantregistro=$detallepesoreport->count(); 

        $rangofechadesde = $request->fpdesde;
        $rangofechahasta = $request->fphasta;   

        $promDestete = round($detallepesoreport->avg('pesodestete'),2);
        $promPesoAct = round($detallepesoreport->avg('pesoactual'),2);
        $promDif     = round($detallepesoreport->avg('difdia'),2);
        $promGDP     = round($detallepesoreport->avg('gananciadepeso'),2);

      
        # Variable para indicar Los filtros
        $r_serie  = $request->serie;
        $r_tipo  = $valTipo;
       
        # Varianle que indica el campo de ordenamiento
        $r_orden = $request->orderby;
        $r_ordertype = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
       
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }




        if ($request->formato == "html") {
          
          return view('reports.xls.detalle_pesos',get_defined_vars());
        }

        if ($request->formato == "Pdf") {
            
            $pdf = PDF::loadView('reports.detalle_pesos',get_defined_vars());
        
            $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'orientation'       => 'Landscape',
                'footer-font-size'  => 8,
                'header-html'   => view('layouts.headers.header_detalle_pesos',get_defined_vars()), 
            ]);
  
            return $pdf->download('Reporte_Detalle_de_Pesos.pdf');
        }

        if ($request->formato == "xls") {
            
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            return Excel::download(new DetallePeso($finca,$detallepesoreport,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta,$r_serie,$r_tipo,$r_orden,$formato,$logoFinca,$logoSistema, $tipologia, $promDestete,$promPesoAct,$promDif,$promGDP, $r_ordertype), 'Reporte_Deatlle_Pesos.xlsx');
        }        
                
   }


   public function report_seriesdestetar(Request $request, $id_finca)
   {
    

        $finca = sgfinca::findOrFail($id_finca);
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

        $tipologia = \App\Models\sgtipologia::where('id_especie',$especie_finca)->get();
        
        #Obetenemos el peso min. 
        $pMin = $tipologia->min('peso');
        $pMax = $tipologia->max('peso');
        $pProm = $tipologia->avg('peso'); 


        $nombrefinca = $finca->nombre; 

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
       

        $fechaad = 'DATE_ADD(sganims.fnac, INTERVAL '.$diasDestete.' DAY)';
        
        $dias_nac = 'DATEDIFF(CURDATE(),sganims.fnac)';
        #Utilizaremos carbon para generar el where


        if(!is_null($request->serie)){
            $reqSinEspacio = trim($request->serie);
            $serieExpl = explode(',',$reqSinEspacio);
        }else{
            $serieExpl = null;
        }

       
        $query = DB::table('sganims')
                ->select(DB::raw($fechaad." ".' as fechaproxdestete'),
                        DB::raw($dias_nac." ".'as edaddias'),
                        DB::raw('ROUND(sganims.ultgdp,3) as ultgdp'), 
                    'sganims.id', 'sganims.serie', 'sganims.chipt_id','sganims.fnac', 'sganims.codmadre','sganims.pajuela', 'sganims.fulpes','sganims.pesoactual','sganims.pesoi','sgrazas.nombreraza','sgcondicioncorporals.nombre_condicion','sganims.sexo', 'sganims.tipo',DB::raw('CAST(sganims.serie as SIGNED) as ordenserie'),'sganims.nombrelote')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                ->join('sgrazas','sgrazas.idraza','=','sganims.idraza')
                ->join('sgcondicioncorporals','sgcondicioncorporals.id_condicion','=','sganims.id_condicion')
                ->where('sganims.id_finca','=',$id_finca)
                ->where('sganims.destatado','=',0) #aqui se valida que sean solamente animales no destetado
                ->where('sganims.status','=',1) # Solo que muestre aimales activos
                #->whereRaw($dias_nac." ".'>='.$menos_diasDestete)
               
                ->orderBy($request->orderby, $request->ordertype);
                
               # $query->whereRaw($dias_nac." ".'>='.$menos_diasDestete);         

                ($request->serie==null) ? "":$query->whereIn('sganims.serie',$serieExpl);  
               # ($request->faddesde==null) ? "":$query->whereRaw($fechaad.'>='."'".$request->faddesde."'");
                ($request->fadhasta==null) ? "":$query->whereRaw($fechaad." ".'<='."'".$request->fadhasta."'");
                
        $seriesdestetar = $query->get(); 
            
        #return $seriesdestetar; 
            
        $fechadereporte = Carbon::now(); 

        $rangofechadesde = $request->faddesde;
        $rangofechahasta = $request->fadhasta;   
    
        $cantregistro = $seriesdestetar->count(); 
        

        # Campos de la Cabecera

        # Variable para indicar Los filtros
        $r_serie    = $request->serie;
        $r_fadesde  = $request->faddesde;
        $r_fahasta  = $request->fadhasta;
    
        # Varianle que indica el campo de ordenamiento
        $r_orden     = $request->orderby;
        $r_ordertype = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
       

        # Variables para el logo
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca   = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }




        if ($request->formato == "html") {
          
          return view('reports.xls.series_prox_destetar',get_defined_vars());
        }

        if ($request->formato == "Pdf") {

            $pdf = PDF::loadView('reports.series_prox_destetar',get_defined_vars());
        
             $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'footer-font-size'  => 8,
                'header-html'  => view('layouts.headers.header_series_prox_destetar',get_defined_vars()), 
            ]);

            return $pdf->download('series_Próximas_Destetar.pdf');

        }

        if ($request->formato == "xls") {
            
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new SeriesDestetar ($finca,$seriesdestetar,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta,$r_serie,$r_fadesde,$r_fahasta,$r_orden, $formato,$logoFinca, $logoSistema, $r_ordertype), 'Animales_a_Destetar.xlsx');
        }

   }

   public function report_comportamientoanual(Request $request, $id_finca)
   {
        #Permite obtener los resultados del comportamiento anual de nacimiento
        $finca = \App\Models\sgfinca::findOrFail($id_finca);  

        $nombrefinca = $finca->nombre; 

        #Aquí se obtienen la información Comportamiento Anual Nacimiento.
        $RegisterYearAll = DB::table('sganims')
            ->select(DB::raw('YEAR(fecr) as year'))
                ->where('id_finca', $finca->id_finca)
                ->groupBy('year')
                ->orderBy('year','DESC')
                ->get();
       /* 
        $celosAnuales = DB::table('sgcelos')
                ->select(DB::raw('YEAR(fechr) as anhocelo'), DB::raw('COUNT(*) as cantCelos'))
                ->where('sgcelos.id_finca', $finca->id_finca)
                ->groupBy('anhocelo')
                ->orderBy('anhocelo','DESC')
                ->get(); 

         $servsAnuales = DB::table('sgservs')
                ->select(DB::raw('YEAR(fecha) as anhoservicio'), DB::raw('COUNT(*) as cantServicios'))
                ->where('sgservs.id_finca', $finca->id_finca)
                ->groupBy('anhoservicio')
                ->orderBy('anhoservicio','DESC')
                ->get();    
        */

        $prenezAnuales = DB::table('sgprenhezs')
                ->select(DB::raw('YEAR(fregp) as anhoprenez'), DB::raw('COUNT(*) as cantPrenez'))
                ->where('sgprenhezs.id_finca', $finca->id_finca)
                ->groupBy('anhoprenez')
                ->orderBy('anhoprenez','DESC')
                ->get();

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
                        
        $promNac = round($partosAnuales->avg('cantPartos'),2); 
    
        $fechadereporte = Carbon::now(); 
    
        $cantregistro = $RegisterYearAll->count(); 

        $pdf = PDF::loadView('reports.comportamiento_anual_nacimiento',compact('nombrefinca','RegisterYearAll','fechadereporte','cantregistro', 'prenezAnuales', 'partosAnuales', 'partosNcAnuales', 'abortosAnuales','promNac'));
        
             $pdf->setOptions([
                'margin-top'   => 45,
                'page-size'    => 'letter',
                'footer-center'  => '[page]',
                'header-html'  => view('layouts.headers.header_comportamiento_anual_nacimiento',compact('nombrefinca','fechadereporte')), 
            ]);

            return $pdf->download('Comportamiento_Anual_Nacimiento.pdf');

   }

     # Reporte Principal de Catalago de ganado
   
   public function report_animales_inseminacion (Request $request,  $id_finca)
   {
    
        
        $status = 1; //Porque se muestran los animales activos en la finca.

        $fechadereporte = Carbon::now();
        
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


        $nombrefinca = $finca->nombre;
  
        $valPatologia = (is_null($request->tipo)) ? $request->tipo : implode(',',$request->tipo) ;


        $tipologia = \App\Models\sgtipologia::where('id_especie',$especie_finca)
            ->get();

        $y = 'TIMESTAMPDIFF(YEAR, fnac, CURDATE())';
        $dt = $y.'*12';
        $months = 'TIMESTAMPDIFF(MONTH, fnac, CURDATE()) -'.$dt;

        $query = DB::table('sganims')
                   ->select('sganims.serie', 'sgrazas.nombreraza','sganims.chipt_id','sganims.sexo','sganims.fulpes','sgcondicioncorporals.nombre_condicion', 'sganims.codmadre', 'sganims.pajuela','sganims.edad','sgtipologias.nomenclatura', 'sganims.fnac','sganims.fecr', 'sganims.pesoi','sganims.nombrelote','sganims.id_tipologia' ,'sganims.sub_lote','sganims.codpadre', 'sganims.fulpes','sganims.color_pelaje','sganims.observa', 'sganims.pajuela' ,'sganims.id_finca','sganims.pesoactual', DB::raw($y." ".'as anho'), 
                         DB::raw($months." ".'as mes'))
                   ->join('sgrazas', 'sgrazas.idraza', '=', 'sganims.idraza')
                   ->join('sgtipologias', 'sgtipologias.id_tipologia', '=', 'sganims.id_tipologia')
                   ->join('sgcondicioncorporals', 'sgcondicioncorporals.id_condicion', '=', 'sganims.id_condicion')
                    ->where([
                           ['sganims.id_finca',$id_finca],
                           ['sganims.status','=',$status], 
                           ['sganims.codmadre','!=',null],
                          # ['sganims.codpadre','!=',null],
                           ])
                   #->orWhere('sganims.pajuela','!=',null)
                   ->where('sganims.pajuela','!=',null)
                   ->orderBy($request->orderby,$request->ordertype);
                   
                  ($request->tipo   ==null) ? "":$query->whereIn('sganims.tipo',$request->tipo);
                  ($request->desde  ==null) ? "":$query->whereDate('sganims.fecr','>=',$request->desde);
                  ($request->hasta  ==null) ? "":$query->whereDate('sganims.fecr','<=',$request->hasta);
                  ($request->lote   ==null) ? "":$query->where('sganims.nombrelote','=',$request->lote);
                  ($request->pajuela  ==null) ? "":$query->where('sganims.pajuela','LIKE',$request->pajuela."%");
         
                  $series = $query->get(); 
  
                 
                
        $cantregistro = $series->count();

         # Campos de la Cabecera

        # Variable para indicar Los filtros
        $r_tipo    = $valPatologia;
        $r_desde  = $request->desde;
        $r_hasta  = $request->hasta;
        $r_lote     = $request->lote;
        $r_pajuela  = $request->pajuela;

        # Varianle que indica el campo de ordenamiento
        $r_orden        = $request->orderby;
        $r_ordertype    = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        # Variables para Indicar los logos.
        
        # Variables para el logo
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }


        if ($request->formato == "html") {
          
          return view('reports.xls.cata_insemina',get_defined_vars());
        }

        if ($request->formato == "Pdf") {

            $pdf = PDF::loadView('reports.cata_insemina',get_defined_vars());
    
            $pdf->setOptions([
                'margin-top'   => 15,
                'page-size'    => 'letter',
                'footer-center'  => '[page]',
                'footer-font-size' => 8, 
                'header-html'  => view('layouts.headers.header_cata_insemina',get_defined_vars()), 
            ]);

            return $pdf->download('Cátalogo_de_Ganado_por_inseminación.pdf');
        }


        if ($request->formato == "xls") {
            
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new CatalogoInseminacion($finca,$series,$fechadereporte,$cantregistro, $r_tipo, $r_desde,$r_hasta,$r_lote, $r_pajuela,$r_orden,$formato, $logoFinca, $logoSistema, $r_ordertype), 'Catalogo_de_Ganado_por_inseinación.xlsx');
        }
   }

    # Reporte de Trabajo de Campo
    public function report_trabajo_campo (Request $request,  $id_finca)
    {
        
        ini_set('max_execution_time', 29500);
        
        $fechadereporte = Carbon::now(); 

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
        //Se trae el modelo de pajuela por el id de finca
        $tipologia = \App\Models\sgtipologia::where('id_especie', $especie_finca)->get();

        $patologias = DB::table('sgpatologias')->get();

        $nombrefinca = $finca->nombre; 
      
        #obtenemos el id del trabajo de campo
        $tc_id = $request->tc; 


        $reportTipo = $request->tipe;

        if ($request->tc==null) {
            return back()->with('msj','campo_null');
        }

        $valPatologia = (is_null($request->patologia)) ? $request->patologia : implode(',',$request->patologia) ;


        # Ubicamos el trabajo de campo
        $trabajoCampo  = \App\Models\trabajocampo::findorFail($request->tc);

        $nombreTrabajoCampo = $trabajoCampo->nombre;

        # Subconsulta para encontrar el ID del último servicio para cada vientre
        $latestSgservs = \App\Models\sgserv::select('id_serie', DB::raw('MAX(fecha) as ultserv'))
            ->groupBy('id_serie');

        # Ultimo diganostico al trabajo de campo
        $latestPalp = \App\Models\sgpalp::select('sgpalps.id_serie',DB::raw('MAX(sgpalps.fechr) as ultdiag'))
            ->where([
                    ['sgpalps.fechr','<',$trabajoCampo->fi],
                    ['sgpalps.id_finca',$id_finca]
                    ])
            ->groupBy('sgpalps.id_serie');


        $fechaTc = $trabajoCampo->fi;    

        $y = 'TIMESTAMPDIFF(YEAR, sganims.fnac, CURDATE())';
        $dt = $y.'*12';
        $months = 'TIMESTAMPDIFF(MONTH, sganims.fnac, CURDATE()) -'.$dt;
        $edad = 'CONCAT('.$y.',"-",'.$months.')';


        # DB::table('trabajocampos')
        $query = \App\Models\trabajocampo::select('trabajocampos.id','trabajocampos.nombre','detalle_trabajo_campos.id_serie','detalle_trabajo_campos.serie','detalle_trabajo_campos.sexo','detalle_trabajo_campos.observacion','detalle_trabajo_campos.paso','detalle_trabajo_campos.diagnostico','detalle_trabajo_campos.evaluacion','detalle_trabajo_campos.caso','sganims.id_tipologia','sganims.codmadre', 'sganims.nombrelote','sgtipologias.nomenclatura','detalle_trabajo_campos.status','detalle_trabajo_campos.status_obs','sganims.codmadre','sganims.edad','sganims.nparto','sganims.chipt_id','sganims.fecup','trabajocampos.nota','detalle_trabajo_campos.ltr','detalle_trabajo_campos.ldtr','detalle_trabajo_campos.casotipo','detalle_trabajo_campos.freg_tc','sganims.destatado','detalle_trabajo_campos.ida','detalle_trabajo_campos.iep','sgservs.fecha as fechaserv', DB::raw('DATEDIFF(CURDATE(), sgservs.fecha) as tserv'), 'sgpalps.fechr as ultdiagnostico','sgpalps.patologia','sgpalps.eval','sgpalps.id_diagnostico','sgdiagnosticpalpaciones.nombre as diag','detalle_trabajo_campos.diagnostico_status','sganims.nro_monta','sganims.nabortoreport','sganims.npartonc',DB::raw($edad." ".'as edadcal'))

                ->join('detalle_trabajo_campos','detalle_trabajo_campos.id_tc','=','trabajocampos.id')
                ->join('sganims','sganims.id','=','detalle_trabajo_campos.id_serie')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
              
                # Ultimo Servicio
                ->leftjoinSub($latestSgservs, 'latest_services', function ($join) {
                    $join->on('sganims.id', '=', 'latest_services.id_serie');
                    })->leftjoin('sgservs', function ($join) {
                        $join->on('sgservs.id_serie', '=', 'latest_services.id_serie')
                             ->on('sgservs.fecha', '=', 'latest_services.ultserv');
                    })
           
                # Ultimo diagnostico anterior al TC
                ->leftjoinSub($latestPalp, 'latest_diag', function ($join) {
                    $join->on('sganims.id', '=', 'latest_diag.id_serie');
                    })->leftjoin('sgpalps', function ($join) {
                        $join->on('sgpalps.id_serie', '=', 'latest_services.id_serie')
                             ->on('sgpalps.fechr', '=', 'latest_diag.ultdiag');
                    })    
                # Nombre de Diagnostico
                ->leftjoin('sgdiagnosticpalpaciones', function ($join) {
                    $join->on('sgdiagnosticpalpaciones.id_diagnostico', '=', 'sgpalps.id_diagnostico');
                })
                

                ->where('trabajocampos.id_finca', $id_finca)
                ->orderBy($request->orderby,$request->ordertype);

                ($request->tc==null) ? "":$query->where('trabajocampos.id','=',$request->tc);
                ($request->tc_lote==null) ? "":$query->where('detalle_trabajo_campos.ltr','=',$request->tc_lote);
                ($request->diagnostico==null) ? "":$query->where('detalle_trabajo_campos.diagnostico','=',$request->diagnostico);
                ($request->patologia==null) ? "":$query->where('detalle_trabajo_campos.evaluacion','like',"%".$valPatologia."%");
                ($request->observa==null) ? "":$query->where('detalle_trabajo_campos.observacion','like',"%".$request->observa."%");
                ($request->paso==null) ? "":$query->where('detalle_trabajo_campos.paso','=',$request->paso);
                    
        $reportTrabajoCampo = $query->get(); #->groupBy('nombrelote');

        #return $reportTrabajoCampo;

        $codMadres = $reportTrabajoCampo->pluck('serie');

        #  return $codMadres;

        $PromediosCria = DB::table('sganims')
            #   ->select('sgmv1s.id_serie','sgmv1s.codmadre','sgmv1s.serie_hijo','sgmv1s.tipologia','sgmv1s.pesodestete','sgmv1s.codpadre','sgmv1s.pajuela','sgmv1s.fecha','sgmv1s.caso','sgdatosvidas.serieh','sgdatosvidas.iee','sgdatosvidas.ientpar','sganims.motivo', 'sganims.status','sganims.id_finca')
                # DB::raw('ROUND(AVG(pesodestete),2) as pD'),
               
               ->select(DB::raw('ROUND(AVG(pesodestete),2) as pD'),DB::raw('COUNT(pesodestete) as nrodestete'),'codmadre')
               ->where([
                       ['id_finca','=',$id_finca],
                       ['pesodestete','<>',NULL],
                       ])
               ->whereIn('codmadre',$codMadres)
               #->unique()
               ->groupBy('codmadre')
               ->get(); 

   
        $trabajoCampoSinG = $query->get();

        $trabajoCampoAgrup = $query->get()->groupBy('ltr');

        $distribLote = $reportTrabajoCampo->groupBy('ldtr');


        $arraySegunTc = [];
        $arrayCountSegunTc = [];
        foreach ($trabajoCampoAgrup as $key => $value) {
             $arraySegunTc [$key]  = $value->countBy('nomenclatura'); 
             $arrayCountSegunTc  [$key]        = $value->count();
        }


        #return $distribLote;
        $arrayDistribucion = [];
        $arrayCount = [];
        foreach ($distribLote as $key => $value) {
             $arrayDistribucion [$key]  = $value->countBy('nomenclatura'); 
             $arrayCount  [$key]        = $value->count();
        }

        


        #return $arrayCount;

        $vtrsPorLotes = $trabajoCampoSinG->where('destatado',1)->where('sexo',0)->countBy('ltr');
        $criasPorLotes = $trabajoCampoSinG->where('destatado',0)->countBy('ltr');
  

        # con este metodo aseguramos que si la coleccion tenga las mismas dimensiones
        # 1. Obtener la tupla key => valor que estan en el primero pero no en el segundo
        $diff = $vtrsPorLotes->diffKeys($criasPorLotes);

        # 2. Modificamos a 0 porque no existen en la coleccion final
        $multiplied = $diff->map(function ($item, $key) {
            return $item * 0;
        });

        foreach ($multiplied as $key => $value) {
        # 3. Agremamos a la ultima coleccion
            $criasPorLotes = $criasPorLotes->put($key,$value);
        }
        

        # 3.- Obtenemos los pomedios y las cantidades    
        $detalle_Tc = DB::table('detalle_trabajo_campos')
                 ->where([
                        ['id_tc',$tc_id],
                        ['id_finca',$id_finca],
                        ])
                 ->get();
         
        
        #Resumen General#   
        #La cantidad detallada de animales que pasan por la manga (Por Tipologia)
        $contPasadoMangaDetail = $trabajoCampoSinG->where('paso',1)->countBy('nomenclatura'); 
        #La cantidad total. 
        $cantPasadoManga = $trabajoCampoSinG->where('paso',1)->count();

        #Cantidad de animales pendientes por pasar.
        $contNoPasadoMangaDetail = $trabajoCampoSinG->where('paso',0)->countBy('nomenclatura'); 
        #La cantidad total. 
        $cantNoPasadoManga = $trabajoCampoSinG->where('paso',0)->count();
        #Series de Animales que no han pasado
        $serieNoPasado = $trabajoCampoSinG->where('paso',0);

        # Agrupamos las series que no pasaron
        $SeriesNoPasaronPluck = $trabajoCampoSinG->where('paso',0)->unique('serie')->groupBy('serie'); 

        # Total de Vientres
        $totalVtrs = $trabajoCampoSinG->where('destatado',1)->where('sexo',0)->where('diagnostico','!=',null)->count();

        # Total de Vientres Prenados
        $totalVtrsPn = $trabajoCampoSinG->where('destatado',1)->where('sexo',0)->where('diagnostico','=','PÑ')->count();
    

        # obtenemos el conteo por serie de cuantas veces no han pasado
        $workCampaing  = [];
        foreach ($SeriesNoPasaronPluck as $key => $animal) {

            $seriecod = [];
            foreach ($animal as $item) {
                $seriecod [] = $item->serie; 
            }
           
            $workCampaing [$key] = DB::table('detalle_trabajo_campos')
                ->where([
                        ['paso',0],
                        ['id_finca',$id_finca],
                        ])
                ->whereIn('serie',$seriecod)
                ->count();
            #->get()->groupBy('serie');
        }    

        # Obtenemos a traves del proceso automatizado el pesaje. 

        $autoProcessResults = DB::table('sgauto_processes')
            ->select('sganims.sexo','sgauto_processes.serie','sgauto_processes.id_serie','sgauto_processes.tc_id','sgauto_processes.finca_id','sgauto_processes.caso_tipo','sgauto_processes.status')
            ->join('sganims','sganims.id','=','sgauto_processes.id_serie')
            ->where([
                    ['sgauto_processes.finca_id',$id_finca],
                    ['sgauto_processes.tc_id',$request->tc],
                    ['sgauto_processes.caso_tipo','=','PD'],
                    ])
            ->get();

   
        $cant_diagnostico = $detalle_Tc->countBy('diagnostico');

        $cant_paso = $detalle_Tc->countBy('paso');

        $cant_eval = $detalle_Tc->countBy('evaluacion');

        $prenezTipoCount = $detalle_Tc->countBy('preneztipo');

        #$cant_regist = $detalle_Tc->count();  
       
        $cant_regist = ($detalle_Tc->count()>0) ? $detalle_Tc->count() : 0 ;
                       
        $cantregistro = $reportTrabajoCampo->count();

        #Filtros y Campos de ordenamiento, utilizados
        $r_tc           = $nombreTrabajoCampo;
        $r_tc_lote      = $request->tc_lote;
        $r_diagnostico  = $request->diagnostico;
        $r_patologia    = $valPatologia;
        $r_paso         = $request->paso;
        $r_observa      = $request->observa;


        #Campos de ordenamientos
        $r_orden        = $request->orderby;
        $r_ordertype    = $request->ordertype;

        # Tipo de Reporte
        $r_tipo = $request->tipe;
        
        # formato
        $formato = $request->formato;

        
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }


        if ($request->formato == "html") {
            return view('reports.xls.trabajo_campo_detalle',get_defined_vars());
        }


        if ($request->formato == "Pdf") {
            
            $pdf = PDF::loadView('reports.trabajo_campo', get_defined_vars());

            if($r_tipo==2){
                $orientacion = 'Landscape';
            }else{
                $orientacion = 'Portrait';
            }

            $pdf->setOptions([
                'margin-top'    => 15,
                'page-size'     => 'letter',           
                'orientation'   => $orientacion,
                'footer-center' => '[page]',
                'footer-font-size'=>8,
                'header-html'   => view('layouts.headers.header_trabajo_campo', get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_detalle_trabajo_campo.pdf');
        }

        if ($request->formato == "xls") {
    
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new TrabajoCampo($finca, $nombreTrabajoCampo, $fechadereporte, $r_tc, $r_tc_lote, $r_diagnostico, $r_patologia,$r_paso,$r_observa,$r_orden,$r_tipo, $trabajoCampoAgrup,$contPasadoMangaDetail, $cantPasadoManga,$contNoPasadoMangaDetail,$serieNoPasado, $workCampaing, $cantNoPasadoManga, $cant_paso, $autoProcessResults,$cant_eval, $cant_diagnostico, $prenezTipoCount, $trabajoCampo, $vtrsPorLotes, $tipologia, $patologias, $reportTipo, $cant_regist, $criasPorLotes, $logoFinca, $logoSistema,$formato, $totalVtrs, $totalVtrsPn,$arrayDistribucion,$arrayCount, $arraySegunTc,$arrayCountSegunTc, $r_ordertype, $PromediosCria), 'Rerpote_detalle_trabajo_campo.xlsx');
        }

    } 


    public function report_inventario_animales(Request $request, $id_finca)
    {

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $fechadereporte = Carbon::now(); 
        
        $nombrefinca = $finca->nombre;     
        
        $status = 1; 
    
        $valTipo = (is_null($request->tipo)) ? $request->tipo : implode(',', $request->tipo) ;

        $cantAnim = DB::table('sganims')
                ->where([
                        ['id_finca',$id_finca],
                        ['status',$status],
                        ])
                ->get(); 

        #cantidad de animales en el catalago.       
        $nroAnimales = $cantAnim->count();

        $cantHembra = $cantAnim->where('sexo',0)->count(); 
        $cantMacho = $cantAnim->where('sexo',1)->count(); 

        if ($nroAnimales>0) {
            $porcientoHembra = round(($cantHembra*100)/$nroAnimales,2);
            $porcientoMacho =  round(($cantMacho*100)/$nroAnimales,2);
        } else {
            $porcientoHembra = 0;
            $porcientoMacho =  0;
        }
        
        $query = DB::table('sganims')
                    ->select('id_tipologia','tipo','status','id_finca','sexo','serie')
                    ->select('tipo',
                          DB::raw('COUNT(*)  as cantTipo'),
                          DB::raw('ROUND((COUNT(*)*100)/'."'".$nroAnimales."'".',2) as percentTipo'))           
                    ->where([
                            ['id_finca',$id_finca],
                            ['status',$status],
                            ])
                 ->orderBy($request->orderby,$request->ordertype);
                
                 ($request->tipo==null) ? "":$query->whereIn('tipo',$request->tipo);

        $invAnimales = $query->groupBy('tipo')->get(); 

        # Variable de la Tipologia
        $r_tipo    = $valTipo;    
        
        # Varianle que indica el campo de ordenamiento
        
        $r_orden        = $request->orderby;
        $r_ordertype    = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }



        if ($request->formato == "html") {
            return view('reports.xls.inv_animales',get_defined_vars());
        }

        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.inv_animales',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'    => 15,
                'page-size'     => 'letter',
                #'orientation'   => 'Landscape',
                'footer-center'     => '[page]',
                'footer-font-size'  => 8,
                'header-html'   => view('layouts.headers.header_inv_animales',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_Inventario_animales.pdf');
        }

        if ($request->formato == "xls") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new InventarioAnimales($finca,$invAnimales,$fechadereporte,$nroAnimales, $cantHembra,$cantMacho,$porcientoHembra,$porcientoMacho, $r_tipo, $r_orden, $formato, $logoFinca, $logoSistema, $r_ordertype), 'Rerpote_inventario_Animales.xlsx');
        }

    }

    # Reporte de Trabajo de Campo
    public function report_pedigree (Request $request,  $id_finca)
    {

        #Validamos que si el campo viene vacio envie un mensaje informativo
        if (empty($request->serie)) {
            return back()->with('vacio','vacio'); 
        }    
   
        $fechadereporte = Carbon::now(); 

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre; 

        # A través del código serie se obtiene el id y lo pasamos al modelo
        $codserie = DB::table('sganims')->select('id')
            ->where([
                     ['serie', '=', $request->serie],
                     ['id_finca', '=', $id_finca],
                    ])
            ->get();
            
        if ($codserie->count()>0) {
                    //recorremos el modelo y obtenemos el id este id lo pasamos al modelo de $serie.
            foreach ($codserie as $serieid) {
                $id= (int) $serieid->id;
            }
        } else {
            return back()->with('mensaje','ok'); 
        }

        $serie = \App\Models\sganim::findOrFail($id);//findOrFail(2);
     
        #Aqui permitira obtener la raza
        $razas = \App\Models\sgraza::findOrFail($serie->idraza); 

        #Esto permitira crear el arbol 
        $hijo = $serie->serie; 
        $reg_asocHijo = $serie->reg_asoc; 

        $padre = (!is_null($serie->pajuela)) ? $serie->pajuela : $serie->codpadre ; 

        $cod_regPadre = sganim::retornaNroRegistro($id_finca, $padre);

        $madre = $serie->codmadre; 

        $cod_regMadre = sganim::retornaNroRegistro($id_finca, $madre);

        #Abuelo por parte padre
        $abuelosPaternos = DB::table('sganims')
            ->select('codpadre','codmadre')
            ->where('serie',$padre)
            ->distinct()->get();  
     
        if ($abuelosPaternos->count()>0) {
            foreach ($abuelosPaternos as $key) {
                   $abueloPa = $key->codpadre;
                   $abuelaPa = $key->codmadre;
               }       
        } else {
                $abueloPa = null;
                $abuelaPa = null;
        }
        
        $cod_regAbueloPa = sganim::retornaNroRegistro($id_finca, $abueloPa);

        $cod_regAbuelaPa = sganim::retornaNroRegistro($id_finca, $abuelaPa);


        #Abuelo por parte madre
        $abuelosMaternos = DB::table('sganims')
            ->select('codpadre','codmadre')
            ->where('serie',$madre)
            ->distinct()->get();  

            
        if ($abuelosMaternos->count()>0) {
            foreach ($abuelosMaternos as $key) {
               $abueloMa = $key->codpadre;
               $abuelaMa = $key->codmadre;
            }       
        } else {
            $abueloMa = null;
            $abuelaMa = null;
        }

        $cod_regAbueloMa = sganim::retornaNroRegistro($id_finca, $abueloMa);

        $cod_regAbuelaMa = sganim::retornaNroRegistro($id_finca, $abuelaMa);

            #bisabuelos por parte padre
            $bisabuelosAbueloPa = DB::table('sganims')
                ->select('codpadre','codmadre')
                ->where('serie',$abueloPa)
                ->distinct()->get();  

            if ($bisabuelosAbueloPa->count()>0) {
                foreach ($bisabuelosAbueloPa as $key) {
                    $papaAbueloPa = $key->codpadre;
                    $mamaAbueloPa = $key->codmadre;
                   }       
            } else {
                $papaAbueloPa = null;
                $mamaAbueloPa = null;
            }    
            
        $cod_regPapaAbueloPa = sganim::retornaNroRegistro($id_finca, $papaAbueloPa);

        $cod_regMamaAbueloPa = sganim::retornaNroRegistro($id_finca, $mamaAbueloPa);    


        $bisabuelosAbuelaPa = DB::table('sganims')
            ->select('codpadre','codmadre')
            ->where('serie',$abuelaPa)
            ->distinct()->get();      

        if ($bisabuelosAbuelaPa->count()>0) {
            foreach ($bisabuelosAbuelaPa as $key) {
                $papaAbuelaPa = $key->codpadre;
                $mamaAbuelaPa = $key->codmadre;
               }       
        } else {
            $papaAbuelaPa = null;
            $mamaAbuelaPa = null;
        }     
        
        $cod_regPapaAbuelaPa = sganim::retornaNroRegistro($id_finca, $papaAbuelaPa);

        $cod_regMamaAbuelaPa = sganim::retornaNroRegistro($id_finca, $mamaAbuelaPa);    
            
        #Bisacuelos por parte de madre    
        $bisabuelosAbueloMa = DB::table('sganims')
                ->select('codpadre','codmadre')
                ->where('serie',$abueloMa)
                ->distinct()->get();  

        if ($bisabuelosAbueloMa->count()>0) {
            foreach ($bisabuelosAbueloMa as $key) {
                $papaAbueloMa = $key->codpadre;
                $mamaAbueloMa = $key->codmadre;
               }       
        } else {
            $papaAbueloMa = null;
            $mamaAbueloMa = null;
        }    

        $cod_regPapaAbueloMa = sganim::retornaNroRegistro($id_finca, $papaAbueloMa);

        $cod_regMamaAbueloMa = sganim::retornaNroRegistro($id_finca, $mamaAbueloMa); 
            
        
        $bisabuelosAbuelaMa = DB::table('sganims')
            ->select('codpadre','codmadre')
            ->where('serie',$abuelaMa)
            ->distinct()->get();      

        if ($bisabuelosAbuelaMa->count()>0) {
            foreach ($bisabuelosAbuelaMa as $key) {
                $papaAbuelaMa = $key->codpadre;
                $mamaAbuelaMa = $key->codmadre;
               }       
        } else {
            $papaAbuelaMa = null;
            $mamaAbuelaMa = null;
        }

        $cod_regPapaAbuelaMa = sganim::retornaNroRegistro($id_finca, $papaAbuelaMa);

        $cod_regMamaAbuelaMa = sganim::retornaNroRegistro($id_finca, $mamaAbuelaMa); 


        $formato = $request->formato;
        
        # Variables para Indicar los logos.
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }




        if ($request->formato == "html") {
          
          return view('reports.xls.report_pedigree',get_defined_vars());
        }  


        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.report_pedigree',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'    => 15,
                'page-size'     => 'letter',
                'orientation'   => 'Landscape',
                'footer-center' => '[page]',
                'header-html'   => view('layouts.headers.header_reporte_pedigree',get_defined_vars()), 
            ]);

            return $pdf->download('Pedigree_Animal.pdf');
        }
    } 

    public function report_casospendientes (Request $request,  $id_finca)
    { 
        
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $fechadereporte = Carbon::now();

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

        $series = explode(',', $request->serie);

        if(is_null($request->tc)){
            $trabajoCampo = $request->tc;
        }else{
           $trabajoCampoModel = \App\Models\trabajocampo::findOrFail($request->tc);

           $trabajoCampo = $trabajoCampoModel->nombre;
        }
        
        
        $query = \App\Models\detalle_trabajo_campo::select('detalle_trabajo_campos.id_serie','sganims.chipt_id','detalle_trabajo_campos.serie','detalle_trabajo_campos.sexo','detalle_trabajo_campos.observacion','detalle_trabajo_campos.freg_tc','detalle_trabajo_campos.id_tc','detalle_trabajo_campos.status','detalle_trabajo_campos.caso','trabajocampos.nombre',
            DB::raw('CAST(detalle_trabajo_campos.serie AS SIGNED) as ordenserie'))
                    ->where([
                        ['detalle_trabajo_campos.id_finca',$id_finca],
                        ['detalle_trabajo_campos.status',0],
                        ])
                 ->join('trabajocampos','trabajocampos.id','=','detalle_trabajo_campos.id_tc')
                 ->join('sganims','detalle_trabajo_campos.id_serie','=','sganims.id')
                 ->orderBy($request->orderby,$request->ordertype);
            ($request->serie==null) ? "":$query->whereIn('detalle_trabajo_campos.serie',$series);
            ($request->tc==null) ? "":$query->where('trabajocampos.id','=',$request->tc);
            ($request->frdesde==null) ? "":$query->whereDate('detalle_trabajo_campos.freg_tc','>=',$request->frdesde);
            ($request->frhasta==null) ? "":$query->whereDate('detalle_trabajo_campos.freg_tc','<=',$request->frhasta);
         
        $series = $query->get()->groupBy('serie'); 

        $cantregistro = $series->count();


         # Campos de la Cabecera

        # Variable para indicar Los filtros
        $r_serie    = $request->serie;
        $r_frdesde  = $request->frdesde;
        $r_frhasta  = $request->frhasta;
        $r_tc       = $trabajoCampo;

        # Varianle que indica el campo de ordenamiento
        $r_orden     = $request->orderby;
        $r_ordertype = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;

        # Variables Logo
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }


        if ($request->formato == "html") {
          
          return view('reports.xls.casos_pendientes',get_defined_vars());
        }

        if ($request->formato == "Pdf") {

            $pdf = PDF::loadView('reports.casos_pendientes',get_defined_vars());
    
            $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'footer-font-size'  =>8,
                'header-html'  => view('layouts.headers.header_casos_pendientes',get_defined_vars()), 
            ]);
            
            return $pdf->download('Casos_Pendientes_Animal.pdf');
        }


        if ($request->formato == "xls") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new CasosPendientes($finca,$series,$fechadereporte,$cantregistro, $r_serie, $r_frdesde, $r_frhasta,$r_tc, $r_orden, $formato, $logoFinca,$logoSistema, $tipologia, $r_ordertype), 'Casos_Pendientes_Animal.xlsx');
        }   

    }

    # Reporte Traslado de Pajuela
    public function report_traslado(Request $request, $id_finca)
    {

        $finca = sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre;  

        $query = DB::table('traslado_pajus')
                ->select('serie','fechs','destino','cant','obser', DB::raw('CAST(serie as SIGNED) as ordenserie'))     
                ->where([
                        ['id_finca','=',$id_finca],
                        ])
                ->orderBy($request->orderby,$request->ordertype);
                         
                ($request->serie==null) ? "":$query->where('serie','=',$request->serie);
                ($request->fadesde==null) ? "":$query->whereDate('fechs','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query->whereDate('fechs','<=',$request->fahasta);
                ($request->destino==null) ? "":$query->where('destino','=',$request->destino);
                ($request->obser==null) ? "":$query->where('obser','LIKE',"%".$request->obser."%");
        
        $histSalidaPajuela = $query->get(); 


        $query1 = DB::table('traslado_pajus')
                ->select('serie', DB::raw('SUM(cant) as totalPajuela'))     
                ->where([
                        ['id_finca','=',$id_finca],
                        ])
                ->orderBy($request->orderby,$request->ordertype)
                ->groupBy('serie');
                         
                ($request->serie==null) ? "":$query->where('serie','=',$request->serie);
                ($request->fadesde==null) ? "":$query->whereDate('fechs','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query->whereDate('fechs','<=',$request->fahasta);
                ($request->destino==null) ? "":$query->where('destino','=',$request->destino);
                ($request->obser==null) ? "":$query->where('obser','LIKE',"%".$request->obser."%");
        
        $sumTotPaju = $query1->get(); 

            
        $fechadereporte = Carbon::now(); 

        $rangofechadesde = $request->fadesde;
        $rangofechahasta = $request->fahasta;   
    
        $cantregistro = $histSalidaPajuela->count(); 
    
        # Campos de la Cabecera

        # Variable para indicar Los filtros
        $r_serie    = $request->serie;
        $r_fadesde  = $request->fadesde;
        $r_fahasta  = $request->fahasta;
        $r_destino  = $request->destino;
        $r_obser  = $request->obser;

        # Varianle que indica el campo de ordenamiento
        $r_orden = $request->orderby;
        $r_ordertype = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        # Variables para Indicar los logos.
        
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }


        if ($request->formato == "html") {
          
          return view('reports.xls.traslado',get_defined_vars());
        }

        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.traslado',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'footer-font-size'  =>8,
                'header-html'  => view('layouts.headers.header_traslado',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_Traslado_de_Pajuelas.pdf');
        }


        if ($request->formato == "xls") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new TrasladoPaju($finca,$histSalidaPajuela,$fechadereporte,$cantregistro,$r_serie, $r_fadesde, $r_fahasta, $r_destino, $r_obser, $r_orden,$formato, $logoFinca, $logoSistema, $sumTotPaju, $r_ordertype), 'Reporte_Traslado_de_Pajuelas.xlsx');

        }
    }

    # Reporte Traslado de Pajuela
    public function report_entrada(Request $request, $id_finca)
    {

        $finca = sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre;  

        $query = DB::table('entrada_pajuelas')
                ->select('serie','fechaentrada','notafactura','cant','obser',
                  DB::raw('CAST(serie as SIGNED) as ordenserie'))     
                ->where([
                        ['id_finca','=',$id_finca],
                        ])
                ->orderBy($request->orderby,$request->ordertype);
                         
                ($request->serie==null) ? "":$query->where('serie','=',$request->serie);

                ($request->fadesde==null) ? "":$query->whereDate('fechaentrada','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query->whereDate('fechaentrada','<=',$request->fahasta);
                ($request->nota==null) ? "":$query->where('notafactura','=',$request->nota);
                ($request->observacion==null) ? "":$query->where('obser','like',"%".$request->observacion."%");
        
        $entradaPajuela = $query->get(); 

        $query_1 = DB::table('entrada_pajuelas')
                ->select('notafactura', DB::raw('SUM(cant) as totalFact'))     
                ->where([
                        ['id_finca','=',$id_finca],
                        ])
                ->orderBy($request->orderby,$request->ordertype)
                ->groupBy('notafactura');
                         
                ($request->serie==null) ? "":$query_1->where('serie','=',$request->serie);

                ($request->fadesde==null) ? "":$query_1->whereDate('fechaentrada','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query_1->whereDate('fechaentrada','<=',$request->fahasta);
                ($request->nota==null) ? "":$query_1->where('notafactura','=',$request->nota);
                ($request->observacion==null) ? "":$query_1->where('obser','like',"%".$request->observacion."%");
        
        $countFactura = $query_1->get(); 
            
        $fechadereporte = Carbon::now(); 

        $rangofechadesde = $request->fadesde;
        $rangofechahasta = $request->fahasta;   
    
        $cantregistro = $entradaPajuela->count(); 

        # Campos de la Cabecera

        # Variable para indicar Los filtros
        $r_serie    = $request->serie;
        $r_fadesde  = $request->fadesde;
        $r_fahasta  = $request->fahasta;
        $r_nota         = $request->nota;
        $r_observacion  = $request->observacion;

        # Varianle que indica el campo de ordenamiento
        $r_orden = $request->orderby;
        $r_ordertype = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
       
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        
        # Variables para Indicar los logos.
        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }

      

        if ($request->formato == "html") {
          return view('reports.xls.entrada',get_defined_vars());
        }

        if ($request->formato == "Pdf") {
            
            $pdf = PDF::loadView('reports.entrada',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'footer-font-size'  =>8,
                'header-html'  => view('layouts.headers.header_entrada_pajuela',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_Entrada_de_Pajuelas.pdf');
        }


        if ($request->formato == "xls") {
            
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            return Excel::download(new EntradaPajula($finca,$entradaPajuela,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta, $r_serie, $r_fadesde, $r_fahasta, $r_nota, $r_observacion, $r_orden, $formato, $logoFinca, $logoSistema, $countFactura, $r_ordertype), 'Reporte_Entrada_de_Pajuelas.xlsx');
        }
    }

    public function report_salida_pajuela(Request $request, $id_finca)
    {

        $finca = sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre;  

        $query = DB::table('sghistsalidapajus')
                ->select('serie','fechs','destino','cant','obser','motivo',
                  DB::raw('CAST(serie as SIGNED) as ordenserie'),
                  DB::raw("(CASE WHEN sexada IS NOT NULL AND sexada = '1' THEN CONCAT(serie, ' - ', '(SEX)') ELSE serie END) as serie_resultado"))     
                ->where([
                        ['id_finca','=',$id_finca],
                        ])
                ->orderBy($request->orderby,$request->ordertype);
                         
                ($request->serie==null) ? "":$query->where('serie','=',$request->serie);

                ($request->fadesde==null) ? "":$query->whereDate('fechs','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query->whereDate('fechs','<=',$request->fahasta);
                ($request->destino==null) ? "":$query->where('destino','=',$request->destino);
                ($request->obser==null) ? "":$query->where('obser','like',"%".$request->obser."%");
                ($request->sexada==null) ? "":$query->where('sexada','=',$request->sexada);
                ($request->motivosalida==null) ? "":$query->where('motivo','=',$request->motivosalida);
        
        $salidaPajuela = $query->get(); 
        
        $query1 = DB::table('sghistsalidapajus')
                ->select('serie','sexada',DB::raw('SUM(cant) as totalSali'), DB::raw("(CASE WHEN sexada IS NOT NULL AND sexada = '1' THEN CONCAT(serie, ' - ', '(SEX)') ELSE serie END) as serie_resultado"))     
                ->where([
                        ['id_finca','=',$id_finca],
                       # ['sexada',0] # Para poder mostrar las Pajuelas que no son Sexada
                        ])
                ->orderBy($request->orderby,$request->ordertype)
                ->groupBy('serie','sexada');
                         
                ($request->serie==null) ? "":$query1->where('serie','=',$request->serie);

                ($request->fadesde==null) ? "":$query1->whereDate('fechs','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query1->whereDate('fechs','<=',$request->fahasta);
                ($request->destino==null) ? "":$query1->where('destino','=',$request->destino);
                ($request->obser==null) ? "":$query1->where('obser','like',"%".$request->obser."%");
                ($request->motivosalida==null) ? "":$query1->where('motivo','=',$request->motivosalida);
                ($request->sexada==null) ? "":$query1->where('sexada','=',$request->sexada);
            
        $contSalPaju = $query1->get();
        
        $totalPaju  = $contSalPaju->sum('totalSali');


       # $totalPajuSex   = $contSalPajuSex->sum('totalSali');


        $fechadereporte = Carbon::now(); 

        $rangofechadesde = $request->fadesde;
        $rangofechahasta = $request->fahasta;   
    
        $cantregistro = $salidaPajuela->count(); 
    
        # Campos de la Cabecera

        # Variable para indicar Los filtros
        $r_serie    = $request->serie;
        $r_fadesde  = $request->fadesde;
        $r_fahasta  = $request->fahasta;
        $r_destino  = $request->destino;
        $r_obser    = $request->obser;

        # Varianle que indica el campo de ordenamiento
        $r_orden        = $request->orderby;
        $r_ordertype    = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;

        # Variables para el logo
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }


        if ($request->formato == "html") {
          
          return view('reports.xls.salida',get_defined_vars());
        }

        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.salida_pajuela',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'    => 15,
                'page-size'     => 'letter',
                'footer-center'     => '[page]',
                'footer-font-size'  => 8,
                'header-html'  => view('layouts.headers.header_salida_pajuela',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_Salida_de_Pajuelas.pdf');
        }

       
        if ($request->formato == "xls") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new HistPajula($finca,$salidaPajuela,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta, $r_serie,$r_fadesde,$r_fahasta,$r_destino, $r_obser, $r_orden, $formato, $logoFinca, $logoSistema, $contSalPaju, $total, $r_ordertype), 'Reporte_Salida_de_Pajuelas.xlsx');
        }
    }


    public function report_nacidos_muertos(Request $request, $id_finca)
    {

        $finca = sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre;  

        $serieExpl = explode(',',$request->serie);


        if(!is_null($request->years)){        

      
        # Se suprime los espacios en blanco de la fecha
        $varRequest = str_replace(' ', '', $request->years);
        
        # Hacemos un explode para ejecutar un between
        $arrayYearDate = explode('-',$varRequest); 

        # Vamos obtener las fechas del rango del año Productivo
        $anho_I = $arrayYearDate[0]; 
        $anho_F = $arrayYearDate[1];

        # $anho_I  = Carbon::parse($arrayYearDate[0])->format('Y');
        # $anho_F  = Carbon::parse($arrayYearDate[1])->format('Y'); 

        $anhioContable = DB::table('sgtempreprods')
            ->select(DB::raw('MIN(fecini) as fecIni'),DB::raw('MIN(fecfin) as fecFin'))
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->whereRaw('YEAR(fecini)='.$anho_I)
            ->whereRaw('YEAR(fecfin)='.$anho_F)
            ->get();
        
            foreach ($anhioContable as $item ) {
                $fecha_I = $item->fecIni;
                $fecha_F = $item->fecFin;
            }

        }

       

        $qry = DB::table('sgpartos')
            ->select('sgpartos.id_serie as idmadre','sgpartos.serie as codmad','sgpartos.becer','sgpartos.becer1','sgpartos.fecpar','sgpartos.marcabec1','sgpartos.marcabec2','sgpartos.obsernm','sgpartos.obsernm1', 'sgpartos.sexo','sgpartos.sexo1', DB::raw('CAST(sgpartos.serie as SIGNED) as ordenserie'))
            ->join('sganims','sgpartos.id_serie','=','sganims.id')
            ->where([
                    ['sgpartos.id_finca',$id_finca],
                   
                    ])
          
            ->orderBy($request->orderby,$request->ordertype);

            ($request->fadesde==null) ? "":$qry->whereDate('fecpar','>=',$request->fadesde);
            ($request->fahasta==null) ? "":$qry->whereDate('fecpar','<=',$request->fahasta);

            ($request->years==null) ? "":$qry->whereDate('fecpar','>=',$fecha_I);
            ($request->years==null) ? "":$qry->whereDate('fecpar','<=',$fecha_F);

            ($request->startDate==null) ? "":$qry->whereYear('fecpar','=',$request->startDate);

        $partosMuertos = $qry->get()->unique();


        $partMorochoM1 = $partosMuertos->where('marcabec1','Mu');
        $partMorochoM2 = $partosMuertos->where('marcabec2','Mu');
        
        $colectMerge = $partMorochoM1->concat($partMorochoM2);


        $query = DB::table('sganims')
                ->select('sganims.id','sganims.serie','sganims.sexo','sganims.codmadre','sganims.codpadre','sganims.fnac','sghsals.obser','sghsals.motivo', DB::raw('CAST(sganims.serie as SIGNED) as ordenserie'))
                ->leftjoin('sghsals','sghsals.id_serie','=','sganims.id')
                ->where([
                        ['sganims.id_finca','=',$id_finca],
                        ['sganims.destatado','=',0],
                        ['sghsals.motivo','=','Muerte'], # Hardcode
                      
                        ])
                ->orderBy('sganims.serie','ASC');
                         
                ($request->serie==null) ? "":$query->whereIn('sganims.serie',$serieExpl);

                ($request->fadesde==null) ? "":$query->whereDate('sganims.fnac','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query->whereDate('sganims.fnac','<=',$request->fahasta);

                ($request->years==null) ? "":$query->whereDate('sganims.fnac','>=',$fecha_I);
                ($request->years==null) ? "":$query->whereDate('sganims.fnac','<=',$fecha_F);

                ($request->startDate==null) ? "":$query->whereYear('sganims.fnac','=',$request->startDate);
                
        $naciMuertos = $query->get(); 


        # Consultamos la cantidad total de nacimientos.
        $qry = DB::table('sganims')
                ->where([
                        ['id_finca','=',$id_finca],
                        ])
                ->orderBy('id','ASC');
                             
                ($request->serie==null) ? "":$qry->whereIn('serie',$serieExpl);
                
                # Fecha de Nacimiento
                ($request->fadesde==null) ? "":$qry->whereDate('fnac','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$qry->whereDate('fnac','<=',$request->fahasta);

                # Fecha Anhio contable
                ($request->years==null) ? "":$qry->whereDate('fnac','>=',$fecha_I);
                ($request->years==null) ? "":$qry->whereDate('fnac','<=',$fecha_F);

                # Anhio calendario
                ($request->startDate==null) ? "":$qry->whereYear('sganims.fnac','=',$request->startDate);


        $totalNacidos = $qry->count();
            

        $fechadereporte = Carbon::now(); 

        $rangofechadesde = $request->fadesde;
        $rangofechahasta = $request->fahasta;   
    
        $cantregistro = $naciMuertos->count(); 
    
        # Campos de la Cabecera

        # Variable para indicar Los filtros
        $r_serie    = $request->serie;
        $r_fadesde  = $request->fadesde;
        $r_fahasta  = $request->fahasta;
        $r_yearProd = $request->years;
        $r_calendar = $request->startDate;

        # Varianle que indica el campo de ordenamiento
        $r_orden     = $request->orderby;
        $r_ordertype = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para Indicar los logos.
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }



        if ($request->formato == "html") {
          
          return view('reports.xls.nacimuertos',get_defined_vars());
        }

        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.nacimuertos',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'orientation'       => 'Landscape',
                'footer-font-size'  => 8,
                'header-html'  => view('layouts.headers.header_nacimuertos',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_Series_Muertas_.pdf');
        }

        if ($request->formato == "xls") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new SeriesMuertas($finca,$naciMuertos,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta, $r_serie,$r_fadesde,$r_fahasta,$r_yearProd,$r_calendar,$r_orden,$formato,$logoFinca,$logoSistema, $totalNacidos, $colectMerge, $r_ordertype), 'Reporte_Series_Muertas_.xlsx');
        }
    }

    public function report_estadisticas_nacimientos(Request $request, $id_finca)
    {

        #return $request;

        $finca = sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre;  


        if(!is_null($request->years)){

        # Se suprime los espacios en blanco de la fecha
        $varRequest = str_replace(' ', '', $request->years);
        
        # Hacemos un explode para ejecutar un between
        $arrayYearDate = explode('-',$varRequest); 

        # Vamos obtener las fechas del rango del año Productivo
        $anho_I = $arrayYearDate[0]; 
        $anho_F = $arrayYearDate[1];

        #$anho_I  = Carbon::parse($arrayYearDate[0])->format('Y');
        #$anho_F  = Carbon::parse($arrayYearDate[1])->format('Y'); 

        }

        # Array de nombre de los meses para presentacion del informe
        $arrMes = ['ENE'=> 1, 'FEB'=>2,'MAR'=>3,'ABR'=>4,'MAY'=>5,'JUN'=>6,'JUL'=>7, 'AGO'=>8, 'SEP'=>9,'OCT'=>10,'NOV'=>11,'DIC'=>12 ];

        # Obtenemos la cantidad de nacimientos por año
        $query = DB::table('sganims')
                ->select(DB::raw('YEAR(fnac) as anhoparto'), DB::raw('COUNT(*) as cantPartos'))
                ->where([
                        ['id_finca', $id_finca],

                        ])
                ->groupBy('anhoparto')
                ->orderBy('anhoparto','DESC');

            ($request->codpadre=="todos") ? "":$query->where('pajuela','!=',null);

            ($request->years==null) ? "":$query->whereYear('fnac','>=',$anho_I);
            ($request->years==null) ? "":$query->whereYear('fnac','<=',$anho_F);

            ($request->startDateDesde==null) ? "":$query->whereYear('fnac','>=',$request->startDateDesde);  
            ($request->startDateHasta==null) ? "":$query->whereYear('fnac','<=',$request->startDateHasta);    

        $naciAnuales = $query->get(); 


        $query1 = DB::table('sganims')
                
               # ->select('sganims.id','sganims.serie','sganims.codmadre','sganims.codpadre','sganims.fnac','sghsals.obser','sghsals.motivo', DB::raw('CAST(sganims.serie as SIGNED) as ordenserie'))  
                
                ->select(DB::raw('YEAR(sganims.fnac) as anhonac'), DB::raw('COUNT(*) as cantnac'))
                ->leftjoin('sghsals','sghsals.id_serie','=','sganims.id')
                ->where([
                        ['sganims.id_finca','=',$id_finca],
                        ['sganims.destatado','=',0],
                        ['sghsals.motivo','=','Muerte'], # Hardcode
                        ])
                ->groupBy('anhonac')
                ->orderBy('anhonac','DESC');
                
                ($request->codpadre=="todos") ? "":$query->where('pajuela','!=',null);

                ($request->years==null) ? "":$query1->whereYear('sganims.fnac','>=',$anho_I);
                ($request->years==null) ? "":$query1->whereYear('sganims.fnac','<=',$anho_F);

                ($request->startDateDesde==null) ? "":$query->whereYear('fecpar','>=',$request->startDateDesde);  
                ($request->startDateHasta==null) ? "":$query->whereYear('fecpar','<=',$request->startDateHasta); 
                
        $naciMuertos = $query1->get(); 
                 

        $query2 = DB::table('sganims')
            ->select(DB::raw('YEAR(fnac) as anho'),DB::raw('MONTH(fnac) as mes'), DB::raw('COUNT(*) as total_partos') )
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->groupBy('anho','mes')
            ->orderBy('anho','DESC');

            ($request->codpadre=="todos") ? "":$query2->where('sganims.pajuela','!=',null);

            ($request->years==null) ? "":$query2->whereYear('sganims.fnac','>=',$anho_I);
            ($request->years==null) ? "":$query2->whereYear('sganims.fnac','<=',$anho_F);

            ($request->startDateDesde==null) ? "":$query2->whereYear('sganims.fnac','>=',$request->startDateDesde);
            ($request->startDateHasta==null) ? "":$query2->whereYear('sganims.fnac','<=',$request->startDateHasta);


        $naciPorAnho = $query2->get()->groupBy('anho');  
   
        
        $arraTotal = [];

        foreach ($naciPorAnho as $key => $nacimientos) {
            $arraTotal [$key] = $nacimientos->sum('total_partos'); 
        }
        
     
        $fechadereporte = Carbon::now(); 

        $rangofechadesde = $request->fadesde;
        $rangofechahasta = $request->fahasta;   
    
        $cantregistro = $naciMuertos->count(); 
    
        $sumcantPartos      = $naciAnuales->sum('cantPartos');
        $sumNacMuertos      = $naciMuertos->sum('cantnac');


        # Campos de la Cabecera

        # Variable para indicar Los filtros
        $r_yearProd = $request->years;
        $r_calendar = $request->startDate;

        # Varianle que indica el campo de ordenamiento
        $r_orden = $request->orderby;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para Indicar los logos.
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }




        if ($request->formato == "html") {
          
          return view('reports.xls.estadistica_nacimientos',get_defined_vars());
        }

        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.estadistica_nacimientos',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'footer-font-size'  => 8,
                'header-html'  => view('layouts.headers.header_estadistica_nacimientos',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_Estadistica_Nacimientos_.pdf');
        }



        if ($request->formato == "xls") {
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);



            return Excel::download(new EstadisticasNacimientos($finca,$naciAnuales, $naciMuertos,$fechadereporte,$cantregistro,$rangofechadesde,$rangofechahasta,$sumcantPartos,$sumNacMuertos, $r_yearProd, $r_calendar,$r_orden, $formato,$logoFinca,$logoSistema, $naciPorAnho,$arraTotal, $arrMes), 'Reporte_Estadisticas_Nacimientos_Muertos_.xlsx');
        }   
    }


    # Reporte de Trabajo de Campo
    public function report_indicadores_productivos (Request $request,  $id_finca)
    {
     
        $fechadereporte = Carbon::now(); 


        #|** INSUMOS PARA EL REPORTE **|#

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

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
         
        # Anho contable obtenemos las fechas exactas
        if(!is_null($request->years)){

            # Se suprime los espacios en blanco de la fecha
            $varRequest = str_replace(' ', '', $request->years);
            
            # Hacemos un explode para ejecutar un between
            $arrayDate = explode('|',$varRequest); 

            # Vamos obtener las fechas del rango del año Productivo
            $fecha_I = $arrayDate[0]; 
            $fecha_F = $arrayDate[1];
        }

        # Obtendremos la informacion de prenez 
        $queryPrenez =  DB::table('sgprenhez_historicos')
            ->leftjoin('sgtipologias','sgprenhez_historicos.tipologia_id','=','sgtipologias.id_tipologia')
            ->where([
                    ['sgprenhez_historicos.id_finca',$id_finca],
                    ])
            ->orderBy('sgprenhez_historicos.serie','ASC');

            ($request->years==null) ? "":$queryPrenez->whereDate('sgprenhez_historicos.fepre','>=',$fecha_I);  
            ($request->years==null) ? "":$queryPrenez->whereDate('sgprenhez_historicos.fepre','<=',$fecha_F);


            # Anho Calendario
            ($request->startDate==null) ? "":$queryPrenez->whereYear('sgprenhez_historicos.fepre','=',$request->startDate);  
          # ($request->startDate==null) ? "":$queryPrenez->whereYear('fepre','<=',$request->startDate);

        $prenezFinca = $queryPrenez->get()->unique('serie');   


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


        # Información de servicio
        $queryInfoSer = DB::table('sgservs')
            ->where([
                    ['id_finca',$id_finca]
                    ])
            ->orderBy('serie','ASC');

            ($request->years==null) ? "":$queryInfoSer->whereDate('fecha','>=',$fecha_I);  
            ($request->years==null) ? "":$queryInfoSer->whereDate('fecha','<=',$fecha_F);

            # Anho Calendario
            ($request->startDate==null) ? "":$queryInfoSer->whereYear('fecha','=',$request->startDate);  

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

                ($request->years==null) ? "":$queryServ->whereDate('fepre','>=',$fecha_I);  
                ($request->years==null) ? "":$queryServ->whereDate('fepre','<=',$fecha_F);


                # Anho Calendario
                ($request->startDate==null) ? "":$queryServ->whereYear('fepre','=',$request->startDate);  
     
        $prenezServ = $queryServ->get()->unique('id_serie');   


        # Obtenemos la tasa de partos (%)
        $queryPartos = DB::table('sgpartos')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->orderBy('serie','DESC');

            ($request->years==null) ? "":$queryPartos->whereDate('fecpar','>=',$fecha_I);  
            ($request->years==null) ? "":$queryPartos->whereDate('fecpar','<=',$fecha_F);


            # Anho Calendario
            ($request->startDate==null) ? "":$queryPartos->whereYear('fecpar','=',$request->startDate);  

        $infPartos = $queryPartos->get();


        # Informacion de Aborto
        $queryAborto = DB::table('sgabors')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->orderBy('serie','DESC');

            ($request->years==null) ? "":$queryAborto->whereDate('fecr','>=',$fecha_I);  
            ($request->years==null) ? "":$queryAborto->whereDate('fecr','<=',$fecha_F);


            # Anho Calendario
            ($request->startDate==null) ? "":$queryAborto->whereYear('fecr','=',$request->startDate);  
            
        $infoAborto = $queryAborto->get();

        # Unicamente registros del 1er Servicio relizado
        $seriesServ1 = $servicios->where('snro','=',1);
        $prenezServicio1 [] = null;
        if ($seriesServ1->count()>0) {
            # Recorremos con la dupla id_serie | Paju
            foreach ($seriesServ1 as $value) {
                $seriesIdServ1   = $value->id_serie;
                $pajuelaServ1    = $value->paju;

                # Creamos un vector de la dupla id_serie | pajuela y comprobamos su preñez
                $queryPrenezSer1  = DB::table('sgprenhezs')
                    ->where([
                            ['id_finca',$id_finca],
                            ['id_serie','=',$seriesIdServ1],
                            ['toropaj','=',$pajuelaServ1],
                            ]);
                ($request->years==null) ? "":$queryPrenezSer1->whereDate('fepre','>=',$fecha_I);  
                ($request->years==null) ? "":$queryPrenezSer1->whereDate('fepre','<=',$fecha_F);


                # Anho Calendario
                ($request->startDate==null) ? "":$queryPrenezSer1->whereYear('fepre','=',$request->startDate);  


                  
                $prenezServicio1 [] =  $queryPrenezSer1->get();     
            }
        }

        # En el manejo de Vientre obtenemos los casos de Abortos y Nacimientos Muertos y Partos Muertos (Que tienen serial)
        $queryMvs1 = DB::table('sgmv1s')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->whereIn('caso',["NAC. M","PART M"])
            ->orderBy('id_serie','DESC');

            ($request->years==null) ? "":$queryMvs1->whereDate('fecha','>=',$fecha_I);  
            ($request->years==null) ? "":$queryMvs1->whereDate('fecha','<=',$fecha_F);


            # Anho Calendario
            ($request->startDate==null) ? "":$queryMvs1->whereYear('fecha','=',$request->startDate);  
            
        $manejoVientre = $queryMvs1->get();        

      
        # Obtendremos los nacimientos (Vivos) en el anho registrado en ficha

        $queryNac = DB::table('sganims')
            ->where([
                    ['id_finca',$id_finca],
                   # ['status',0],
                    ])
            ->orderBy('id','ASC');

            ($request->years==null) ? "":$queryNac->whereDate('fnac','>=',$fecha_I);  
            ($request->years==null) ? "":$queryNac->whereDate('fnac','<=',$fecha_F);

            # Anho Calendario
            ($request->startDate==null) ? "":$queryNac->whereYear('fnac','=',$request->startDate);  

        $nacidosVivos = $queryNac->get();    

        $seriesId = $nacidosVivos->pluck('id');

        # Destetes 
        $queryDestetes = DB::table('sgpesos')
            ->select('sgpesos.id_serie','sgpesos.serie','sgpesos.destetado','sganims.sexo','sgpesos.fecha','sgpesos.id_finca')
            ->join('sganims','sgpesos.id_serie','=','sganims.id')
            ->where([
                    ['sgpesos.id_finca',$id_finca],
                    ['sgpesos.destetado',1]
                    ])
            ->whereIn('sgpesos.id_serie',$seriesId)
            ->orderBy('sgpesos.id_serie','ASC');  

        $pesosDestetes = $queryDestetes->get();#->unique();

  
        # Datos de produccion
        $queryLecas = DB::table('sglecas')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->orderBy('id_serie','ASC');

            ($request->years==null) ? "":$queryLecas->whereDate('fecha','>=',$fecha_I);  
            ($request->years==null) ? "":$queryLecas->whereDate('fecha','<=',$fecha_F);


            # Anho Calendario
            ($request->startDate==null) ? "":$queryLecas->whereYear('fecha','=',$request->startDate);  

        $lecas = $queryLecas->get();


        # Registro Diario de produccion 
        $queryLecrs = DB::table('sglecrs')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->orderBy('fecha','DESC');

            ($request->years==null) ? "":$queryLecrs->whereDate('fecha','>=',$fecha_I);  
            ($request->years==null) ? "":$queryLecrs->whereDate('fecha','<=',$fecha_F);

            # Anho Calendario
            ($request->startDate==null) ? "":$queryLecrs->whereYear('fecha','=',$request->startDate);  

        $lecrs =  $queryLecrs->get();
    
        $pP = DB::table('sgparametros_reproduccion_leches')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->get();

        if($pP->count()>0){
            foreach ($pP as $value) {
                $diasdelactancia = $value->diaslactanciaestimada;
            }
        } else {
            return back()->with('sin','parametros');
        }   


        $nroSerie = $prenezFinca->pluck('serie');

        #|** VARIABLES PARA EL REPORTE **|#

        # I.- Datos Prenez en finca
        # Vientres Preñadas por año
        $vientresPrenYears = $prenezFinca->count();
       
        # Vientres Aptos en finca
        $vientresAptosFinca= $vientres->count();

        $tasaPrenezFinca = null;
        if($vientresAptosFinca>0){
            $tasaPrenezFinca = round(($vientresPrenYears/$vientresAptosFinca)*100,2);
        }

        # II.- Tasa de Servicio Eficiente.
        # Cantidad de Vientres servidos en el periodo seleccionado
        $vientresServidas =  count($seriesServidas);   

        # Cantidad de Vientres pre;ados en el mismo periodo
        $vientresPrenServicio = $prenezServ->count();

        $tasaServicio = null;
        if($vientresServidas>0){
            $tasaServicio = round(($vientresPrenServicio/$vientresServidas)*100,2);
        }


        # III.- Tasa de Partos.
        # Cantidad de partos

        $nroPartos = $infPartos->count();

        $tasaPartosFinca = null;
        if($vientresAptosFinca>0){
            $tasaPartosFinca = round(($nroPartos/$vientresAptosFinca)*100,2);
        }

        # IV.- Intervalo entre Partos
        # Calculamos la sumatoria de todo los intervalo entre parto
        $sumaIEP = $prenezFinca->sum('intestpar');

        $promIEP = null;
        if($nroPartos>0){
            $promIEP  = round(($sumaIEP/$nroPartos),2);
        }

        # V.- Intervalo Dias Abiertos
        $sumaIDA = $prenezFinca->sum('intdiaabi');

        $promIDA = null;
        if($vientresPrenYears>0){
           $promIDA  = round(($sumaIDA/$vientresPrenYears),2); 
           # $promIDA2 = round($prenezFinca->avg('intdiaabi'),2); 
        }  

      
        # VI.- Porcentaje de Aborto
        $nroAbortos = $infoAborto->count();

        $tasaAborto = null;
        if($vientresPrenYears>0){
           $tasaAborto = round( ($nroAbortos/$vientresPrenYears)*100,2);
        }

        # VII.- Numero de Servicio x Prenez

        $nroServicio = $servicios->count();
        $vientrePrenadoServicio = $prenezServ->count();

        $servicioPrenez = null;
        if($vientrePrenadoServicio>0){
           $servicioPrenez = round( ($nroServicio/$vientrePrenadoServicio),2);
        }


         # Collapsamos el Array y contamos    
        $arrayFlatten = Arr::flatten($prenezServicio1); 

        #Preñeces en el primer sevicio
        $prenezPrimerServ = count($arrayFlatten);  


        # VIII.- Tasa de Pre;ez al Primer Servicio
        $tasaPrePrimerServ = null;
        if($vientresServidas>0){
           $tasaPrePrimerServ = round( ($prenezPrimerServ/$vientresServidas)*100,2); 
        }
        
        $partosMuertos = $manejoVientre->count();
        $gnc = $prenezFinca->where('razon','=','NC')->count();


        # IX.- Tasa de Perdidas Prenatales
        $tasaPerdidasPrenatal = null;
        if($vientresPrenYears>0){
           $tasaPerdidasPrenatal = round( (($nroAbortos + $partosMuertos + $gnc )/$vientresPrenYears)*100 ,2);    
        }


        # X.- Destete

        # Total nacidos en anho
        $totalNacYears = $nacidosVivos->count();

        # Hembras nacidas 
        $hemNacYears = $nacidosVivos->where('sexo',0)->count();

        # Machos Nacidos
        $macNacYears = $nacidosVivos->where('sexo',1)->count();

        # Total Destete
        $totalDestete = $pesosDestetes->count();

        # Hebras Destetadas 
        $hemDestetadas = $pesosDestetes->where('sexo',0)->count();

        # Machos Destetados
        $macDestetados = $pesosDestetes->where('sexo',1)->count();

        $percentDesteteHem = null;
        $percentDesteteMac = null;
        $percentTotalDestete = null;

        if($totalNacYears>0){
            $percentDesteteHem = round(($hemDestetadas * 100)/$totalNacYears,2);
            $percentDesteteMac = round(($macDestetados * 100)/$totalNacYears,2);

            $percentTotalDestete = round(($totalDestete*100)/$totalNacYears,2);    
        }
        
        # XI Prenez por tipo
        $prenezTipo = $prenezFinca->countBy('nomenclatura');


        # XII. Produccion

        # Vientres en produccion
        $vientresLactancia = $lecas->unique('id_serie')->count();

        # Produccion Prom x Vientre
        $promProdccVientre = round($lecas->avg('lttotal'),2);

        # Produccion Prom x AM
        $promProdccAM = round($lecas->avg('lt_am'),2);

        # Produccion Prom x PM
        $promProdccPM = round($lecas->avg('lt_pm'),2);

        # Produccion Total anho
        $prodTotalYear = $lecrs->sum('cant');    
        $prodAM = $lecrs->sum('ltam');
        $prodPM = $lecrs->sum('ltpm'); 

        $indiceLech = null;
        if(($vientresLactancia>0) && !is_null($diasdelactancia)){
            $indiceLech = round(($prodTotalYear/$vientresLactancia)/$diasdelactancia,2);
        }
        

        # Variable para indicar Los filtros
        $r_years         = $request->startDate; 

        $r_yearscontable = null;
        if(!is_null($request->years)){
            
            $formatofecha_I = Carbon::parse($fecha_I)->format('d-m-Y');
            $formatofecha_F = Carbon::parse($fecha_F)->format('d-m-Y');
            $r_yearscontable = $formatofecha_I.' | '.$formatofecha_F;
        }
        

        # Varianle que indica el campo de ordenamiento
        # $r_orden = $request->orderby;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para Indicar los logos.
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }



        if ($request->formato == "html") {
          
          return view('reports.xls.indicadores_productivos',get_defined_vars());
        }


        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.indicadores_productivos',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'    => 13,
                'page-size'     => 'letter',
                #'orientation'   => 'Landscape',
                'footer-center' => '[page]',
                'footer-font-size' => 8,
                'header-html'   => view('layouts.headers.header_indicadores_productivos',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_detalle_trabajo_campo.pdf');
        }

        if ($request->formato == "xls") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new IndicadoresReproductivos($finca,$fechadereporte, $r_yearscontable,$r_years,$tasaPrenezFinca, $vientresServidas,$tasaServicio, $nroPartos, $promIEP, $vientresPrenYears, $promIDA,$tasaAborto, $servicioPrenez, $tasaPrePrimerServ, $tasaPerdidasPrenatal, $prenezTipo, $totalNacYears, $hemNacYears, $macNacYears, $hemDestetadas, $macDestetados, $totalDestete, $percentDesteteHem, $percentDesteteMac, $percentTotalDestete, $lecas, $vientresLactancia, $promProdccVientre, $promProdccAM, $promProdccPM, $lecrs, $prodAM, $prodPM, $prodTotalYear, $diasdelactancia, $indiceLech, $tasaPartosFinca ,$formato,$logoFinca,$logoSistema), 'Rerpote_Indicadores_Reproductivos.xlsx');
        }
    } 


    public function report_produccion_lactancia (Request $request,  $id_finca)
    {

        $fechadereporte = Carbon::now();

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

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


        if (!is_null($request->serie)) {
            $arraySerie = explode(',', $request->serie);
        }
        
        $concentrado = $request->alimentogeneal;

        # Datos de Ordenho
        $query = DB::table('sglecas')
                
                ->select('sglecas.id_serie', 'sglecas.serie','sglecas.fecha','sglecas.lt_am','sglecas.lt_pm','sglecas.lttotal','sglecas.lactancia_acumulada','sglecas.lactancia_estimada','sglecas.dias_acumulado','sglecas.cant_pezones','sglecas.difdia','sglotes.nombre_lote','sg_potreros.nombre', 'sglecas.lote_id','sglecas.potrero_id','sglecas.dia_tipo', 'sglecas.product_gen','sglecas.cant_gen','sglecas.product_esp', 'sglecas.cant_esp', 'sglecas.temperatura', 'sglecas.nro_ciclo','sglecas.nro_pesaje','sglecas.humedad', 'sglecas.obser', DB::raw('CAST(sglecas.serie as SIGNED) as ordenserie'))  
                ->leftjoin('sg_potreros','sg_potreros.id','=','sglecas.potrero_id')
                ->leftjoin('sglotes','sglotes.id_lote','=','sglecas.lote_id')
                ->where([
                        ['sglecas.id_finca','=',$id_finca],
                        ])
                ->orderBy($request->orderby, $request->ordertype);
                
                ($request->serie==null) ? "":$query->whereIn('sglecas.serie',$arraySerie);

                ($request->fadesde==null) ? "":$query->whereDate('sglecas.fecha','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query->whereDate('sglecas.fecha','<=',$request->fahasta);

                ($request->loteprodu==null) ? "":$query->where('sglecas.lote_id','=',$request->loteprodu);
                ($request->potrero==null) ? "":$query->where('sglecas.potrero_id','=',$request->potrero);
                
                ($request->tipo1==null) ? "":$query->where('sglecas.dia_tipo','=',$request->tipo1);
                ($request->tipo2==null) ? "":$query->where('sglecas.dia_tipo','=',$request->tipo2);
                ($request->tipo3==null) ? "":$query->where('sglecas.dia_tipo','=',$request->tipo3);

                ($request->humedad==null) ? "":$query->where('sglecas.humedad','=',$request->humedad);
                ($request->temperatura==null) ? "":$query->where('sglecas.temperatura','=',$request->temperatura);

                ($request->alimentogeneal==null) ? "":$query->when($concentrado, function ($qrys) use ($concentrado) {
                        $qrys->whereIn('sglecas.product_gen',$concentrado)->orWhereIn('sglecas.product_esp',$concentrado);
                    });

                ($request->obser==null) ? "":$query->where('sglecas.obser','LIKE',"%".$request->obser);
   
        $prodLactea = $query->get(); 

        #return $prodLactea;
     
        # Datos Agrupados
        $prodLacteaGrup = $prodLactea->groupBy('serie');

        # Obtenemos los ID.
        $serieID = $prodLactea->unique('id_serie')->pluck('id_serie');

        # Datos del Animal. 
        $datoSerie = DB::table('sganims')
            ->select('sganims.id','sganims.chipt_id','sganims.serie','sganims.tipo', DB::raw('DATEDIFF(NOW(),sganims.fecup) as tiempolact'),'sganims.edad','sganims.fecup','sgprenhezs.intestpar','sgprenhezs.intdiaabi','sganims.lprod','sganims.fechasecado','sganims.fecprod','sganims.fecus')
            ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sganims.id')    
            ->where([
                    ['sganims.id_finca',$id_finca]
                    ])
            ->whereIn('sganims.id',$serieID)
            ->get();

        $lactAjustada = $prodLactea->where('lactancia_ajustada','<>',null)->groupBy('serie');
        
        $indicadorIdeal = DB::table('sgparametros_reproduccion_leches')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->get();

        foreach ($indicadorIdeal as $value) {
            $produccionIdeal = $value->produccionideal;        
        }    

        $rankingProduccion = DB::table('sglecas')
            ->select('id_serie','serie', DB::raw('AVG(lt_am) as promAM'), DB::raw('AVG(lt_pm) as promPM'), DB::raw('AVG(lttotal) as promTotal'))
            ->groupBy('serie','id_serie')
            ->orderBy('promTotal','DESC')
            ->get();

        if (!is_null($request->potrero)) {
            $potrero = \App\Models\sgPotrero::findOrFail($request->potrero);
            $r_potrero = $potrero->nombre;
        }else{
            $r_potrero = null;
        }

        #return $lactAjustada;    
                  
        # Variable que indica el campo de ordenamiento
        $r_orden = $request->orderby;
        $r_fadesde  = $request->fadesde;
        $r_fahasta  = $request->fahasta;
        $r_serie    = $request->serie;
        $r_loteProd = $request->loteprodu;

        $r_dia1     = $request->tipo1;
        $r_dia2     = $request->tipo2;
        $r_dia3     = $request->tipo3;
        $r_humedad  = $request->humedad;
        $r_temperatura = $request->temperatura;
        $r_alimento    = $request->alimentogeneal;
        $r_obser       = $request->obser;


        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para el logo
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca   = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }

        # CALCULOS ESTADISTICOS EN GLOBAL #
        $promAM = $prodLactea->avg('lt_am'); 
        $promPM = $prodLactea->avg('lt_pm');
        $promTl = $prodLactea->avg('lttotal');
        $promAc = $prodLactea->avg('lactancia_acumulada');
        $promPz = $prodLactea->avg('cant_pezones');

        
        $nroVientre = $prodLacteaGrup->count();
        
        $cantregistro = $prodLactea->count();


        
        if ($request->formato == "html") {
          
          return view('reports.xls.produccion_lactea',get_defined_vars());
        }


        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.produccion_lactea',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'    => 13,
                'page-size'     => 'letter',
                'orientation'   => 'Landscape',
                'footer-center' => '[page]',
                'footer-font-size' => 8,
                'header-html'   => view('layouts.headers.header_produccion_lactea',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_Produccion_Lactea.pdf');
        }




        if ($request->formato == "xls") {
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            return Excel::download(new LactanciaEspecificaExport($finca,$fechadereporte,$prodLactea,$prodLacteaGrup, $lactAjustada, $r_potrero, $r_fadesde,$r_fahasta, $r_serie, $r_loteProd,$r_dia1, $r_dia2, $r_dia3, $r_humedad, $r_temperatura, $r_alimento, $r_obser, $promAM, $promPM, $promTl,$promAc, $promPz, $nroVientre, $datoSerie, $cantregistro, $r_orden,$formato,$logoFinca,$logoSistema, $produccionIdeal, $rankingProduccion), 'Rerpote_Produccion_Lactea.xlsx');
        }


    }

    # Reporte Produccion por Potrero

    public function report_produccion_potrero (Request $request,  $id_finca)
    {
        
        $fechadereporte = Carbon::now();

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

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


        if (!is_null($request->serie)) {
            $arraySerie = explode(',', $request->serie);
        }
        

        $query = DB::table('sglecas')
                ->select('sg_potreros.nombre', DB::raw('SUM(sglecas.lttotal) as total_leche'))  
                ->leftjoin('sg_potreros','sg_potreros.id','=','sglecas.potrero_id')
                ->where([
                        ['sglecas.id_finca','=',$id_finca],
                        ])
                ->groupBy('sg_potreros.nombre');
               # ->orderBy($request->orderby, $request->ordertype);
                
              
                ($request->fadesde==null) ? "":$query->whereDate('sglecas.fecha','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query->whereDate('sglecas.fecha','<=',$request->fahasta);

                ($request->potrero==null) ? "":$query->where('sglecas.potrero_id','=',$request->potrero);
                
        $prodLacteaPotrero = $query->get(); 
        
        $criterio = $request->orderby;
        
        $prodLacteaPotreroOrder = ($request->ordertype=='ASC') ? $prodLacteaPotrero->sortBy($criterio) : $prodLacteaPotrero->sortByDesc($criterio) ;
       
        # Variable que indica el campo de ordenamiento
        $r_orden    = $request->orderby;
        $r_fadesde  = $request->fadesde;
        $r_fahasta  = $request->fahasta;
        $r_potrero     = $request->potrero; 

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para el logo
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca   = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }


        if ($request->formato == "html") {
          
          return view('reports.xls.produccion_potrero',get_defined_vars());
        }


        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.produccion_potrero',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'    => 13,
                'page-size'     => 'letter',
                'orientation'   => 'Landscape',
                'footer-center' => '[page]',
                'footer-font-size' => 8,
                'header-html'   => view('layouts.headers.header_produccion_potrero',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_Produccion_Por_Potrero.pdf');
        }


        if ($request->formato == "xls") {
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            return Excel::download(new PotreroExport($finca,$fechadereporte, $prodLacteaPotreroOrder, $prodLacteaPotrero, $r_potrero, $r_fadesde,$r_fahasta, $r_orden ,$formato ,$logoFinca ,$logoSistema), 'Rerpote_Produccion_Potrero.xlsx');
        }


    }


    # Registro Diario
    public function report_entrada_produccion_lache(Request $request,  $id_finca)
    {

        # ini_set('max_execution_time', 3600);
        $fechadereporte = Carbon::now();

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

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


        $query = DB::table('sglecrs')
                ->select('sglecrs.id','sglecrs.fecha','sglecrs.cant','sglecrs.cant_entrada','sglecrs.id_tanque','sgtanques.nombre')  
                ->join('sgtanques','sgtanques.id','=','sglecrs.id_tanque')
                ->where([
                        ['sglecrs.id_finca','=',$id_finca],
                        ])
                ->orderBy($request->orderby,$request->ordertype);
                
                ($request->fadesde==null) ? "":$query->whereDate('sglecrs.fecha','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query->whereDate('sglecrs.fecha','<=',$request->fahasta);
                ($request->tanque==null) ? "":$query->where('sglecrs.id_tanque','=',$request->tanque);
               
        $produccionDiaria = $query->get(); 


        $query0 = DB::table('sglecrs')
                ->select('sgtanques.nombre',DB::raw('SUM(cant) as totalProd'), DB::raw('SUM(cant_entrada) as totalEntrada'))  
                ->join('sgtanques','sgtanques.id','=','sglecrs.id_tanque')
                ->where([
                        ['sglecrs.id_finca','=',$id_finca],
                        ])
                ->groupBy('sgtanques.nombre')
                ->orderBy($request->orderby,$request->ordertype);
                
                ($request->fadesde==null) ? "":$query0->whereDate('sglecrs.fecha','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query0->whereDate('sglecrs.fecha','<=',$request->fahasta);
                ($request->tanque==null) ? "":$query0->where('sglecrs.id_tanque','=',$request->tanque);
               
        $sumaCant = $query0->get();
        
        
        # Variable que indica el campo de ordenamiento
        $r_orden    = $request->orderby;
        $r_fadesde  = $request->fadesde;
        $r_fahasta  = $request->fahasta;
        $r_ordenType = $request->ordertype;

        if (!is_null($request->tanque)) {
           $tanque = \App\Models\sgtanque::findOrFail($request->tanque); 
           $r_tanque = $tanque->nombre;
        }else{
          $r_tanque  = null;
        }
    
        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para el logo
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca   = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }

        $cantregistro = $produccionDiaria->count();

        
        if ($request->formato == "html") {
          
          return view('reports.xls.produccion_diaria_lactea',get_defined_vars());
        }


        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.produccion_diaria_lactea',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'    => 13,
                'page-size'     => 'letter',
                #'orientation'   => 'Landscape',
                'footer-center' => '[page]',
                'footer-font-size' => 8,
                'header-html'   => view('layouts.headers.header_produccion_diaria_lactea',get_defined_vars()), 
            ]);

            return $pdf->download('Rerpote_Registrio_Diario_Produccion_Lactea.pdf');
        }

        if ($request->formato == "xls") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new RegistroDiarioLecheExport($finca,$fechadereporte, $produccionDiaria, 
                $sumaCant, $r_orden,$r_fadesde,$r_fahasta, $r_tanque, $formato,$logoFinca,$logoSistema, $cantregistro, $r_ordenType), 'Rerpote_Registrio_Diario_Produccion_Lactea.xlsx');
        }

    }

    # Registro Salida
    public function report_salida_produccion_lache(Request $request,  $id_finca)
    {

       # return $request;

        $fechadereporte = Carbon::now();

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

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

        $query = DB::table('sg_resumen_salida_leches')
                ->select('sg_resumen_salida_leches.id','sg_resumen_salida_leches.fecha','sg_resumen_salida_leches.cliente','sg_resumen_salida_leches.caso','sg_resumen_salida_leches.cant_salida','sg_resumen_salida_leches.cant_entregada','sg_resumen_salida_leches.difmanejo','sg_resumen_salida_leches.observ','sg_resumen_salida_leches.temperatura','sgtanques.nombre','users.sigla_user') 
                ->join('users','users.id','=','sg_resumen_salida_leches.user_id') 
                ->join('sgtanques','sgtanques.id','=','sg_resumen_salida_leches.id_tanque')
                ->where([
                        ['sg_resumen_salida_leches.id_finca','=',$id_finca],
                        ])
                ->orderBy($request->orderby,$request->ordertype);
                
                ($request->fadesde==null) ? "":$query->whereDate('sg_resumen_salida_leches.fecha','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query->whereDate('sg_resumen_salida_leches.fecha','<=',$request->fahasta);
                
                ($request->caso==null) ? "":$query->where('sg_resumen_salida_leches.caso','=',$request->caso);
                
                ($request->tanque==null) ? "":$query->where('sg_resumen_salida_leches.id_tanque','=',$request->tanque);
                
                ($request->destino==null) ? "":$query->where('sg_resumen_salida_leches.cliente','=',$request->destino);
                
                ($request->resp==null) ? "":$query->where('sg_resumen_salida_leches.user_id','=',$request->resp);
                
                ($request->obser==null) ? "":$query->where('sg_resumen_salida_leches.observ','LIKE',"%".$request->obser."%");
               
        $salidaDiaria = $query->get(); 

        $responsable = DB::table('users')->where('id','<>',1)->get();

        switch ($request->caso) {
            case 'V':
                $caso = 'Venta';
                break;
            case 'Q':
                $caso = 'Quesera';
                 break;
            case 'O':
                $caso = 'Otro';
                 break;
            default:
                $caso = null;
                break;     
        }


        if (!is_null($request->resp)) {
           $resp    = User::findOrFail($request->resp); 
           $r_resp  = $resp->sigla_user;
        }else{
            $r_resp = null;
        }

        # Variable que indica el campo de ordenamiento
        $r_orden    = $request->orderby;
        $r_fadesde  = $request->fadesde;
        $r_fahasta  = $request->fahasta;
        $r_caso     = $caso;
        $r_destino  = $request->destino;
        $r_obser    = $request->obser;
       
        $r_ordenType = $request->ordertype;

        if (!is_null($request->tanque)) {
           $tanque = \App\Models\sgtanque::findOrFail($request->tanque); 
           $r_tanque = $tanque->nombre;
        }else{
          $r_tanque  = null;
        }
    
        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para el logo
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca   = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }
        $cantregistro = $salidaDiaria->count();

        if ($request->formato == "html") {
          
          return view('reports.xls.produccion_salida_diaria_lache',get_defined_vars());
        }

        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.produccion_salida_diaria_lache',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'    => 13,
                'page-size'     => 'letter',
                #'orientation'   => 'Landscape',
                'footer-center' => '[page]',
                'footer-font-size' => 8,
                'header-html'   => view('layouts.headers.header_produccion_salida_diaria_lache',get_defined_vars()), 
            ]);

            return $pdf->download('Rerpote_Salida_Diaria_Lache.pdf');
        }

        if ($request->formato == "xls") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new SalidaDiariaLeche($finca,$fechadereporte, $salidaDiaria, $responsable,$r_resp, $r_orden, $r_fadesde, $r_fahasta, $r_caso, $r_destino, $r_obser, $r_ordenType, $r_tanque, $formato, $logoFinca, $logoSistema, $cantregistro), 'Rerpote_Salida_Diaria_Lache.xlsx');
        }

    }

    # Registro Diario rebano
    public function report_rebano_produccion_lache(Request $request,  $id_finca)
    {


        $fechadereporte = Carbon::now();

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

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


        $query = DB::table('sglecrs')
                ->select('sglecrs.id','sglecrs.fecha','sglecrs.cant','sglecrs.ltam','sglecrs.ltpm','sglecrs.ltcria','sglecrs.ltcria_am','sglecrs.ltcria_pm','sglecrs.destinoentrega','sglecrs.vaquera','sglecrs.ltam','sglecrs.id_tanque','sgtanques.nombre')  
                ->join('sgtanques','sgtanques.id','=','sglecrs.id_tanque')
                ->where([
                        ['sglecrs.id_finca','=',$id_finca],
                        ])
                ->orderBy($request->orderby,$request->ordertype);
                
                ($request->fadesde==null) ? "":$query->whereDate('sglecrs.fecha','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query->whereDate('sglecrs.fecha','<=',$request->fahasta);
                ($request->tanque==null) ? "":$query->where('sglecrs.id_tanque','=',$request->tanque);
               
        $produccionRebano = $query->get(); 


        $query0 = DB::table('sglecrs')
                ->select('sgtanques.nombre',DB::raw('SUM(cant) as totalProd'), DB::raw('SUM(ltam) as totalAM'), DB::raw('SUM(ltpm) as totalPM'), DB::raw('SUM(ltcria) as totalCria'),DB::raw('SUM(ltcria_am) as totalCriaAM'),DB::raw('SUM(ltcria_pm) as totalCriaPM'))  
                ->join('sgtanques','sgtanques.id','=','sglecrs.id_tanque')
                ->where([
                        ['sglecrs.id_finca','=',$id_finca],
                        ])
                ->groupBy('sgtanques.nombre')
                ->orderBy($request->orderby,$request->ordertype);
                
                ($request->fadesde==null) ? "":$query0->whereDate('sglecrs.fecha','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query0->whereDate('sglecrs.fecha','<=',$request->fahasta);
                ($request->tanque==null) ? "":$query0->where('sglecrs.id_tanque','=',$request->tanque);
               
        $sumaCant = $query0->get();
        
        
        # Variable que indica el campo de ordenamiento
        $r_orden    = $request->orderby;
        $r_fadesde  = $request->fadesde;
        $r_fahasta  = $request->fahasta;
        $r_ordenType = $request->ordertype;

        if (!is_null($request->tanque)) {
           $tanque = \App\Models\sgtanque::findOrFail($request->tanque); 
           $r_tanque = $tanque->nombre;
        }else{
          $r_tanque  = null;
        }
    
        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para el logo
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca   = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }


        $cantregistro = $produccionRebano->count();

        
        if ($request->formato == "html") {
          
          return view('reports.xls.produccion_rebano_lactea',get_defined_vars());
        }


        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.produccion_rebano_lactea',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'    => 13,
                'page-size'     => 'letter',
                #'orientation'   => 'Landscape',
                'footer-center' => '[page]',
                'footer-font-size' => 8,
                'header-html'   => view('layouts.headers.header_produccion_rebano_lactea',get_defined_vars()), 
            ]);

            return $pdf->download('Rerpote_Produccion_Rebano.pdf');
        }

        if ($request->formato == "xls") {
            
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new LecheRebano($finca,$fechadereporte, $produccionRebano, 
                $sumaCant, $r_orden,$r_fadesde,$r_fahasta, $r_tanque, $formato,$logoFinca,$logoSistema, $cantregistro, $r_ordenType), 'Rerpote_Produccion_Rebano.xlsx');
        }

    }

    # Registro Analitico 
    public function report_analitico_produccion_lache(Request $request,  $id_finca)
    {


        $fechadereporte = Carbon::now();

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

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


        if (!is_null($request->serie)) {
            $arraySerie = explode(',', $request->serie);
        }
        
        $concentrado = $request->alimentogeneal;

        # Datos de Ordenho
        $query = \App\Models\sgleca::select('sglecas.id_serie', 'sglecas.serie','sglecas.fecha','sglecas.lt_am','sglecas.lt_pm','sglecas.lttotal','sglecas.lactancia_acumulada','sglecas.lactancia_estimada','sglecas.dias_acumulado','sglecas.cant_pezones','sglecas.difdia','sglotes.nombre_lote','sg_potreros.nombre', 'sglecas.lote_id','sglecas.potrero_id','sglecas.dia_tipo', 'sglecas.product_gen','sglecas.cant_gen','sglecas.product_esp', 'sglecas.cant_esp', 'sglecas.temperatura', 'sglecas.humedad', 'sglecas.obser', DB::raw('CAST(sglecas.serie as SIGNED) as ordenserie'))  
                ->leftjoin('sg_potreros','sg_potreros.id','=','sglecas.potrero_id')
                ->leftjoin('sglotes','sglotes.id_lote','=','sglecas.lote_id')
               
                ->where([
                        ['sglecas.id_finca','=',$id_finca],
                        ])
                ->orderBy($request->orderby, $request->ordertype);
                
                ($request->serie==null) ? "":$query->whereIn('sglecas.serie',$arraySerie);

                ($request->fadesde==null) ? "":$query->whereDate('sglecas.fecha','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query->whereDate('sglecas.fecha','<=',$request->fahasta);

        $prodLactea = $query->get(); 


        # Datos Agrupados
        $prodLacteaGrup = $prodLactea->groupBy('serie');

        $indicadorIdeal = DB::table('sgparametros_reproduccion_leches')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->get();

        foreach ($indicadorIdeal as $value) {
            $produccionIdeal = $value->produccionideal;        
        }    

        $rankingProduccion = DB::table('sglecas')
            ->select('id_serie','serie', DB::raw('AVG(lt_am) as promAM'), DB::raw('AVG(lt_pm) as promPM'), DB::raw('AVG(lttotal) as promTotal'))
            ->groupBy('serie','id_serie')
            ->orderBy('promTotal','DESC')
            ->get();
        
        # Variable que indica el campo de ordenamiento
        $r_serie    = $request->serie;    
        $r_orden    = $request->orderby;
        $r_fadesde  = $request->fadesde;
        $r_fahasta  = $request->fahasta;
        $r_ordenType = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para el logo
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca   = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }

        $cantregistro = $rankingProduccion->count();

        
        if ($request->formato == "html") {
          
          return view('reports.xls.analitico_produccion',get_defined_vars());
        }


        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.analitico_produccion',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'    => 13,
                'page-size'     => 'letter',
                #'orientation'   => 'Landscape',
                'footer-center' => '[page]',
                'footer-font-size' => 8,
                'header-html'   => view('layouts.headers.header_analitico_produccion',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_Analitico_Produccion.pdf');
        }


    

        if ($request->formato == "xls") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);


            return Excel::download(new AnaliticoProduccionExport($fechadereporte,$finca,$prodLactea,$prodLacteaGrup,$produccionIdeal,$rankingProduccion,$r_serie,$r_orden,$r_fadesde,$r_fahasta,$r_ordenType,$formato,$logoFinca,$logoSistema,$cantregistro), 'Rerpote_Analitico_Produccion.xlsx');
        }

    }

    # Registro Produccion Especifica Reporte Resumen
    public function report_produccion_especifica(Request $request,  $id_finca)
    {
  
  
        $fechadereporte = Carbon::now();

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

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


        if (!is_null($request->serie)) {
            $arraySerie = explode(',', $request->serie);
        }
        
        if(is_null($request->fecha)){
            return back()->with('sin','fecha');
        }

        $fechaUbicar = $request->fecha;

        $ida = 'TIMESTAMPDIFF(DAY, sganims.fecup, CURDATE())';
        
        $monthsPre = 'TIMESTAMPDIFF(MONTH, sgprenhezs.fepre, CURDATE())';

        $mtPre = $monthsPre.'*31';
        $preDays  = 'ABS(TIMESTAMPDIFF(DAY, sgprenhezs.fepre, CURDATE()) -'.$mtPre.')';

        $operatorSelect = '=';


        # Obtenemos la Fecha anterior al pesaje

        $fechaPesaje = DB::table('sglecas')
            ->select(DB::raw('MAX(fecha) as ultfecha'))
            ->where ([
                      ['id_finca',$id_finca],
                      ['fecha','<',$request->fecha]  
                     ])
            ->orderBy('sglecas.fecha', 'DESC')
            ->groupBy('fecha')
            ->first();
            #->groupBy('id_serie');
    
        # Aca Obtenemos el Pesaje anterior a la Fecha del Pesaje

        $qry = \App\Models\sgleca::select('sglecas.id_serie', 'sglecas.serie','sglecas.fecha','sglecas.lt_am','sglecas.lt_pm','sglecas.lttotal','sglecas.cant_pezones','sglotes.nombre_lote','sg_potreros.nombre', 'sglecas.lote_id','sglecas.potrero_id','sglecas.obser', DB::raw('CAST(sglecas.serie as SIGNED) as ordenserie'),'sganims.fecup','sganims.chipt_id','sgprenhezs.intestpar', 'sgprenhezs.intdiaabi' ,DB::raw($ida." ".'as idacal'), 'sgprenhezs.pre_culminada','sgtipologias.nomenclatura', DB::raw($monthsPre." ".'as mesespre'), DB::raw($preDays." ".'as predays'),'sgprenhezs.fepre')  #'sgdatosvidas.iee' 
                ->join('sg_potreros','sg_potreros.id','=','sglecas.potrero_id')
                ->join('sglotes','sglotes.id_lote','=','sglecas.lote_id')
                
                ->join('sganims','sganims.id','=','sglecas.id_serie')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                
                ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sglecas.id_serie')
               
                ->where([
                        ['sglecas.id_finca','=',$id_finca],
                        ])
            
                ->orderBy('sglecas.fecha', 'DESC');
                
                ($request->serie==null) ? "":$qry->whereIn('sglecas.serie',$arraySerie);

                ($request->fecha==null) ? "":$qry->whereDate('sglecas.fecha',$fechaPesaje->ultfecha);
                ($request->loteprodu==null) ? "":$qry->where('sglecas.lote_id','>=',$request->loteprodu);
                ($request->potrero==null) ? "":$qry->where('sglecas.potrero_id','>=',$request->potrero);

                ($request->ida   ==null) ? "":$qry->whereRaw('IF(sgprenhezs.pre_culminada is null, sgprenhezs.intdiaabi,'.$ida.')'. " ".$operatorSelect." ".$request->ida);

                ($request->ientpart==null) ? "":$qry->where('sgprenhezs.intestpar','>=',$request->ientpart);
                ($request->obser ==null) ? "":$qry->where('sglecas.obser','LIKE','%'.$request->obser.'%');

        $prodLacteaAnte = $qry->get();     
  

        # Con los datos de Vidas hacemos una consulta sobre los IEE.

        $latestSgdatos = \App\Models\sgdatosvida::select('id_serie', DB::raw('MAX(id) as ultdatos'))
            ->groupBy('id_serie');

        # Datos de Ordenho
        $query = \App\Models\sgleca::select('sglecas.id_serie', 'sglecas.serie','sglecas.fecha','sglecas.lt_am','sglecas.lt_pm','sglecas.lttotal','sglecas.cant_pezones','sglotes.nombre_lote','sg_potreros.nombre', 'sglecas.lote_id','sglecas.potrero_id','sglecas.obser', DB::raw('CAST(sglecas.serie as SIGNED) as ordenserie'),'sganims.fecup','sganims.chipt_id','sgprenhezs.intestpar', 'sgprenhezs.intdiaabi' ,DB::raw($ida." ".'as idacal'), 'sgprenhezs.pre_culminada','sgtipologias.nomenclatura','sglecas.nro_ciclo', DB::raw($monthsPre." ".'as mesespre'), DB::raw($preDays." ".'as predays'),'sgprenhezs.fepre','sgdatosvidas.iee','sgdatosvidas.fecha as fechadatos')   
                ->join('sg_potreros','sg_potreros.id','=','sglecas.potrero_id')
                ->join('sglotes','sglotes.id_lote','=','sglecas.lote_id')
                
                ->join('sganims','sganims.id','=','sglecas.id_serie')
                ->join('sgtipologias','sgtipologias.id_tipologia','=','sganims.id_tipologia')
                
                ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sglecas.id_serie')

                # Ultimo Dato
                ->leftjoinSub($latestSgdatos, 'latest_datos', function ($join) {
                    $join->on('sganims.id', '=', 'latest_datos.id_serie');
                    })->leftjoin('sgdatosvidas', function ($join) {
                        $join->on('sgdatosvidas.id_serie', '=', 'latest_datos.id_serie')
                             ->on('sgdatosvidas.id', '=', 'latest_datos.ultdatos');
                    })

                ->addSelect([
                    
                    'prompesaje' => DB::table('sglecas as sub_prom')
                        ->selectRaw('ROUND(AVG(lttotal),2)')
                        ->whereColumn([
                                        ['sub_prom.id_serie', 'sglecas.id_serie'],
                                        ['sub_prom.nro_ciclo','sglecas.nro_ciclo'],
                                      ])
                        ->where('sub_prom.id_finca', $id_finca)

                ])
                ->where([
                        ['sglecas.id_finca','=',$id_finca],
                        ])
            
                ->orderBy($request->orderby, $request->ordertype);
                
                ($request->serie==null) ? "":$query->whereIn('sglecas.serie',$arraySerie);

                ($request->fecha==null) ? "":$query->whereDate('sglecas.fecha','=',$request->fecha);
                ($request->loteprodu==null) ? "":$query->where('sglecas.lote_id','>=',$request->loteprodu);
                ($request->potrero==null) ? "":$query->where('sglecas.potrero_id','>=',$request->potrero);

                ($request->ida   ==null) ? "":$query->whereRaw('IF(sgprenhezs.pre_culminada is null, sgprenhezs.intdiaabi,'.$ida.')'. " ".$operatorSelect." ".$request->ida);

                ($request->ientpart==null) ? "":$query->where('sgprenhezs.intestpar','>=',$request->ientpart);
                ($request->obser ==null) ? "":$query->where('sglecas.obser','LIKE','%'.$request->obser.'%');

        $prodLactea = $query->get(); 
    
        $interParto = $prodLactea->where('intdiaabi','>',0);
        

        # Consulta para Totalizar produccion por potreros
        $query_1 = DB::table('sglecas')
                ->select('sglecas.potrero_id','sg_potreros.nombre', DB::raw('SUM(sglecas.lt_am) as sumltam'), DB::raw('SUM(sglecas.lt_pm) as sumltpm'), DB::raw('SUM(sglecas.lttotal) as sumlttotal'))
                ->join('sg_potreros','sg_potreros.id','=','sglecas.potrero_id')
                ->where([
                        ['sglecas.id_finca','=',$id_finca],
                        ])
                ->groupBy('sglecas.potrero_id','sg_potreros.nombre')
                ->orderBy('sg_potreros.nombre', 'ASC');
                ($request->fecha==null) ? "":$query_1->whereDate('sglecas.fecha','>=',$request->fecha);

        $prodPotrero = $query_1->get();

        # Consulta para totalizar por lote de produccion
        $query_2 = DB::table('sglecas')
                ->select('sglecas.lote_id','sglotes.nombre_lote', DB::raw('SUM(sglecas.lt_am) as sumltam'), DB::raw('SUM(sglecas.lt_pm) as sumltpm'), DB::raw('SUM(sglecas.lttotal) as sumlttotal'))
                 ->join('sglotes','sglotes.id_lote','=','sglecas.lote_id')
                ->where([
                        ['sglecas.id_finca','=',$id_finca],
                        ])
                ->groupBy('sglecas.lote_id','sglotes.nombre_lote')
                ->orderBy('sglotes.nombre_lote', 'ASC');
                ($request->fecha==null) ? "":$query_1->whereDate('sglecas.fecha','>=',$request->fecha);

        $prodLote = $query_2->get();


        $r_loteprod = null;
        if(!is_null($request->loteprodu)){
            $loteProduccion = \App\Models\sglote::findOrFail($request->loteprodu);
            $r_loteprod = $loteProduccion->nombre_lote;
        }

        $r_potrero = null;
        if(!is_null($request->potrero)){
            $potrero = \App\Models\sgPotrero::findOrFail($request->potrero);
            $r_potrero = $potrero->nombre;
        }

        # Variable que indica el campo de ordenamiento
        $r_serie        = $request->serie; 
        $r_orden        = $request->orderby;
        $r_ida          = $request->ida;
        $r_iep          = $request->ientpart;
        $r_obser        = $request->obser;

        $r_fadesde  = $request->fecha;
       
       # $r_fahasta  = $request->fahasta;
       
        $r_ordertype = $request->ordertype;

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        
        # Variables para el logo
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca   = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }

        $cantregistro = $prodLactea->count();

        
        if ($request->formato == "html") {
          
          return view('reports.xls.produccion_especifica',get_defined_vars());
        }


        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.produccion_especifica',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'    => 13,
                'page-size'     => 'letter',
                'orientation'   => 'Landscape',
                'footer-center' => '[page]',
                'footer-font-size' => 8,
                'header-html'   => view('layouts.headers.header_produccion_especifica',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_Produccion_Especifica.pdf');
        }


        if ($request->formato == "xls") {
            
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);



            return Excel::download(new ProduccionEspecificoExport($fechadereporte,$finca,$fechaUbicar,$prodLactea,$prodPotrero, $prodLote, $r_loteprod, $r_potrero, $r_serie, $r_orden, $r_ida, $r_iep, $r_obser, $r_fadesde, $r_ordertype, $formato, $logoFinca, $logoSistema, $cantregistro, $prodLacteaAnte, $fechaPesaje, $interParto), 'Rerpote_Produccion_Especifica.xlsx');
        }

    }

    # Registro Proxima a Secar
    public function report_proxima_secar(Request $request,  $id_finca)
    {
  
        # return $request;

        $fechadereporte = Carbon::now();

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre; 

        $cont = count($finca->sgespecies);
   
        $fechaHoy = Carbon::now()->format('Y-m-d');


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
                        ])->get();

        if (!is_null($request->serie)) {
            $arraySerie = explode(',', $request->serie);
        }
        
        $parametrosProduccion = DB::table('sgparametros_reproduccion_leches')
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->get();

        foreach ($parametrosProduccion as $pP) {
            $diasSecado = $pP->diassecado;
            $diasLacEst = $pP->diaslactanciaestimada;
        }    


        $ida = 'TIMESTAMPDIFF(DAY, sganims.fecup, CURDATE())';
        $tiempoLact = 'TIMESTAMPDIFF(DAY, sganims.fecup, CURDATE())';
        $fechaSecado = 'DATE_ADD(sgprenhezs.fepre, INTERVAL '.$diasSecado.' DAY)';
        $operatorSelect = '=';

        # Datos de Ordenho
        $query = \App\Models\sganim::with('latestsgdatosvidas')
                ->select('sganims.id','sganims.serie','sganims.chipt_id','sgtipologias.nomenclatura','sganims.fecup','sganims.lprod','sgprenhezs.intestpar','sgprenhezs.intdiaabi', DB::raw($ida." ".'as idacal'), DB::raw('CAST(sganims.serie as SIGNED) as ordenserie'),'sganims.tipo','sgprenhezs.pre_culminada','sgprenhezs.fepre', DB::raw($fechaSecado." ".'as fechaproxsecado'), DB::raw($tiempoLact." ".'as tiempolact'), 'sganims.fecprod')
                ->join('sgprenhezs','sganims.id','=','sgprenhezs.id_serie')
                ->join('sgtipologias','sganims.id_tipologia','=','sgtipologias.id_tipologia')
                ->where([
                        ['sganims.id_finca','=',$id_finca],
                        ['sganims.lprod','!=',null],
                        ])
            
                ->orderBy($request->orderby, $request->ordertype);
                
                ($request->serie==null) ? "":$query->whereIn('sganims.serie',$arraySerie);

                ($request->fcupdesde==null) ? "":$query->whereDate('sgprenhezs.fepre','>=',$request->fcupdesde);
                ($request->fcuphasta==null) ? "":$query->whereDate('sgprenhezs.fepre','<=',$request->fcuphasta);

                ($request->fproxdesde==null) ? "":$query->whereRaw($fechaSecado." ".'>='."'".$request->fproxdesde."'");
                ($request->fproxhasta==null) ? "":$query->whereRaw($fechaSecado." ".'<='."'".$request->fproxhasta."'");

                ($request->tipo==null) ? "":$query->whereIn('sganims.tipo', $request->tipo);

                ($request->loteprodu==null) ? "":$query->where('sganims.lprod','=',$request->loteprodu);

                ($request->ida==null) ? "":$query->whereRaw('IF(sgprenhezs.pre_culminada is null, sgprenhezs.intdiaabi,'.$ida.')'. " ".$operatorSelect." ".$request->ida);

                ($request->iep==null) ? "":$query->where('sgprenhezs.intestpar','>=',$request->iep);
                 
        $proxSecar = $query->get(); 
       

        $sgLecasProm = DB::table('sglecas')
            ->select('id_serie',DB::raw('AVG(lttotal) as prompesaje'))
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->groupBy('id_serie')
            ->get();

        # return $sgLecasProm;


        #return $proxSecar;

        # Variable que indica el campo de ordenamiento
        $r_serie        = $request->serie; 

        $r_tipo = null;
        if(!is_null($request->tipo)){
           $r_tipo = implode(',', $request->tipo); 
        }

        $r_fcupdesde = $request->fcupdesde;
        $r_fcuphasta = $request->fcuphasta;
        
        $r_fproxdesde = $request->fproxdesde;
        $r_fproxhasta = $request->fproxhasta;

        $r_orden        = $request->orderby;
        $r_ordertype    = $request->ordertype;

        $r_ida          = $request->ida;
        $r_iep          = $request->iep;
        
        
        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para el logo
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        
        # Variables para Indicar los logos.
        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca   = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }


        $cantregistro = $proxSecar->count();

        
        if ($request->formato == "html") {
          
          return view('reports.xls.proximas_secar',get_defined_vars());
        }


        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.proximas_secar',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'    => 13,
                'page-size'     => 'letter',
              # 'orientation'   => 'Landscape',
                'footer-center' => '[page]',
                'footer-font-size' => 8,
                'header-html'   => view('layouts.headers.header_proxima_secar',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_Proximas_a_Secar.pdf');
        }


        if ($request->formato == "xls") {
            
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            return Excel::download(new ProximasSecarExport($fechadereporte,$finca,$proxSecar, $r_serie, $r_tipo, $r_fcupdesde, $r_fcuphasta, $r_fproxdesde, $r_fproxhasta,$r_orden,$r_ordertype,$r_ida,$r_iep,$formato,$logoFinca,$logoSistema,$cantregistro, $fechaHoy, $diasSecado, $sgLecasProm, $tipologia), 'Reporte_Proximas_a_Secar.xlsx');
        }

    }


    # Reporte Historial de Secado
    public function report_historial_secado(Request $request,  $id_finca)
    {
  

        $fechadereporte = Carbon::now();

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre; 

        $cont = count($finca->sgespecies);
   
        $fechaHoy = Carbon::now()->format('Y-m-d');

        $arraySerie = explode(',',$request->serie);

        # Datos de Ordenho
        $query = \App\Models\sghistsecado::select('sghistsecados.id_serie','sghistsecados.serie','sganims.chipt_id','sgtipologias.nomenclatura', DB::raw('DATEDIFF(sghistsecados.fecha_secado,sghistsecados.inicio_lact) as diasordenho'), 'sghistsecados.la305', DB::raw('CAST(sghistsecados.serie as SIGNED) as ordenserie'),'sghistsecados.inicio_lact','sghistsecados.fecha_secado' )
                ->join('sganims','sganims.id','=','sghistsecados.id_serie')
                ->join('sgtipologias','sganims.id_tipologia','=','sgtipologias.id_tipologia')
                ->where([
                        ['sghistsecados.id_finca','=',$id_finca],
                        ])
            
                ->orderBy($request->orderby, $request->ordertype);
                
                ($request->serie==null) ? "":$query->whereIn('sganims.serie',$arraySerie);

                ($request->fadesde==null) ? "":$query->whereDate('sghistsecados.inicio_lact','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query->whereDate('sghistsecados.fecha_secado','<=',$request->fahasta);                 
        $historialSecado = $query->get(); 
        
        $histSecAgr = $historialSecado->groupBy('serie');

         # Obtenemos los ID.
        $serieID = $historialSecado->unique('id_serie')->pluck('id_serie');

        # Datos del Animal. 
        $datoSerie = DB::table('sganims')
            ->select('sganims.id','sganims.chipt_id','sganims.serie','sganims.tipo', DB::raw('DATEDIFF(NOW(),sganims.fecup) as tiempolact'),'sganims.edad','sganims.fecup','sgprenhezs.intestpar','sgprenhezs.intdiaabi','sgtipologias.nomenclatura')
            ->join('sgtipologias','sganims.id_tipologia','=','sgtipologias.id_tipologia')
            ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sganims.id')    
            ->where([
                    ['sganims.id_finca',$id_finca]
                    ])
            ->whereIn('sganims.id',$serieID)
            ->get();

        # Variable que indica el campo de ordenamiento
        $r_serie        = $request->serie; 

        $r_fadesde = $request->fadesde;
        $r_fahasta = $request->fahasta;
        
        $r_orden        = $request->orderby;
        $r_ordertype    = $request->ordertype;

        
        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;

        # Variables para el logo
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca   = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }

        $cantregistro = $historialSecado->count();

        
        if ($request->formato == "html") {
          
          return view('reports.xls.historial_secado',get_defined_vars());
        }


        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.historial_secado',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'    => 13,
                'page-size'     => 'letter',
              # 'orientation'   => 'Landscape',
                'footer-center' => '[page]',
                'footer-font-size' => 8,
                'header-html'   => view('layouts.headers.header_historial_secado',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_Historial_de_Secado.pdf');
        }



        if ($request->formato == "xls") {
            
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            return Excel::download(new HistorialSecadoExport($finca,$histSecAgr,$datoSerie,$fechadereporte,$r_serie, $r_fadesde,$r_fahasta,$r_orden,$r_ordertype,$logoFinca,$logoSistema, $cantregistro, $formato), 'Reporte_Historial_de_Secado.xlsx');
        }

    }


    # Reportes Personalizados
    public function print_report_personalizado_new (Request $request,  $id_finca)
    {
        ini_set('max_execution_time', 3600);

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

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

        # Identificamos el formato del reporte
        $formato     = $request->formato;
        $logoFinca   = $finca->url_logo;

        $logoSistema = '/storage/imagenes/sisga_logo.png';

        # Obtenemos el Modelo del Reporte
        $reportModel = \App\Models\PersonalReport::findOrFail($request->idreport);


        # Recorremos el detalle de los reportes
        $detalleReporte = DB::table('details_personal_reports')
            ->where([
                    ['finca_id',$id_finca],
                    ['rp_id',$request->idreport],
                    ]) 
            ->get();          

        foreach ($detalleReporte as $item) {
            $tipoReporte  = $item->report_type;
            $subType      = $item->sub_type;  
            $selectColumn = $item->column_string_select;
            $headerString = $item->column_string_header;
            $whereString  = $item->column_string_where;
            $whereDateString    = $item->column_string_where_date;
            $whereInString      = $item->column_string_wherein;
            $orderByColumn      = $item->column_orderby;
            $orderByType        = $item->orderby_type;
            
            $totalcount         = $item->totalcount;
            
            $avgHeader          = $item->header_avg;
            $avgColumn          = $item->column_avg;

            $minHeader          = $item->header_min;
            $minColumn          = $item->column_min;

            $maxHeader          = $item->header_max;
            $maxColumn          = $item->column_max;

            $filter_1           = $item->filter_string_1;
            $filter_2           = $item->filter_string_2;
            $filter_3           = $item->filter_string_3;

            $viewTipo           = $item->view_reg_type;

            $columnatablaheader = $item->headercolumnatabla;

        }


        # Convertimos las cabeceras en un array
        $arrHeader          = explode(',',$headerString);
        $arrColumns         = explode(',',$selectColumn);

        $arrColumnWhere     = explode(',',$whereString);
        $arrColumnWhereDate = explode(',',$whereDateString);

        
        $filterArray1       = explode(',', $filter_1);
        $filterArray2       = explode(',', $filter_2);
        $filterArray3       = explode(',', $filter_3);
    
     
        # Extrae el Json para su consulta
        $arrwhereInString     = json_decode($whereInString);

        # Extrae el Json para su consulta
        $jsoncolumnatablaheader = json_decode($columnatablaheader);

       
        $soloColumna    = [];
        $soloTablas     = [];
        foreach ($arrColumns as $columna) {
            $g = strpos($columna,'.');
            $soloColumna [] = substr($columna,$g+1);
            $soloTablas [] = substr($columna,0,$g);
        }

        # Obtenemos el numero de columnas que hemos seleccionado
        $countReg = count($arrColumns);

        # Obtenemos solo las tablas que intervienen en la consulta
        $soloTablas = array_unique($soloTablas);
        # Reiniciamos los indices del Array
        $soloTablas = array_values($soloTablas);

        # Obtenemos un contador 
        $tableCount = count($soloTablas);


        $columnaAvg = [];
        $f = strpos($avgColumn,'.');
        $columnaAvg [] = substr($avgColumn,$f+1);


        $columnaMin = [];
        $h = strpos($minColumn,'.');
        $columnaMin [] = substr($minColumn,$h+1);


        $columnaMax = [];
        $i = strpos($maxColumn,'.');
        $columnaMax [] = substr($maxColumn,$i+1);


        $fechadereporte = $reportModel->created_at;  

         $tablaTransf = null;
        # Dependiendo de la Forma que el usuario desea ver la informacion lo pasamos por el Switch

        $ordenDirection = 'ASC';
        $limit = 1;
        $operador = '<=';
        
        switch ($viewTipo) {
            case 'first':
                $ordenDirection = 'ASC';
                $limit = 1;
                break;
            case 'latest':
                $ordenDirection = 'DESC';
                $limit = 1;
                break;
            case 'take_2':
                $ordenDirection = 'DESC';
                $limit = 2;
                break;
            case 'take_3':
                $ordenDirection = 'DESC';
                $limit = 3;
                break;        
            default:
                $ordenDirection = 'ASC';
                $limit = 1;
                $operador = '>=';
        }

        $subConsulta = [];

        # Array para cada Tabla.
        $selectColumnTp     = [];
        $selectColumnTrans  = []; 
        $selectColumnSalida = [];
        $selectColumnPesos  = [];
        $selectColumnPaju   = [];
        $selectColumnEntradaPaju = [];
        $selectColumnSalidaPaju  = [];
        $selectColumnTraslPaju   = []; 
        $selectColumnPalps       = [];
        $selectColumnCelos       = [];
        $selectColumnServs       = [];  
        $selectColumnPrenez      = [];
        $selectColumnPartos      = [];
        $selectColumnAbortos     = [];
        $selectColumnGestaNC     = [];
        $selectColumnMonta       = [];
        $selectColumnTrabCampo   = [];
        $selectColumnLeca        = [];

    
        # Array tabla Diagnositco SubConsulta Palsp
        $fromTablaJoinDiag       = [];
        $fromTablaJoinTp         = [];  
        #Array tablas Tipologia y Temporada SubConsulta Serv
        $fromTablaJoinServ_Tipo         = [];
        $fromTablaJoinServ_Temp         = [];
        $fromTablaJoinPrenez_Temp       = [];
        $fromTablaJoinPartos_Temp       = [];
        $fromTablaJoinAbortos_Temp      = [];
        $fromTablaJoinGestaNC_Temp      = [];
        $fromTablaJoiMonta_Tipo = [];
        $fromTablaJoiMonta_Temp = [];
        $fromTablaJoiMonta_Lote = [];
        $fromTablaJoinTrabCampo_Temp    = [];

        $fromTablaJoinLote_Prod     = [];
        $fromTablaJoinPotrero_Prod  = [];


        $idSeries                = null;
        $pajuSeries              = null;

    
        # Para Obtener las Header de Cada Campo para el reporte
        $columnaViewTP   = [];
        $cabecerasViewTP = [];

        $cabecerasViewTrans     = [];
        $cabecerasViewSalida    = [];
        $cabecerasViewPesos     = [];
        $cabecerasViewPaju      = [];
        $cabecerasViewEntrPaju  = [];
        $cabecerasViewSaliPaju  = [];
        $cabecerasViewTrasPaju  = [];

        $cabecerasViewPalpa     = [];
        $cabecerasViewCelos     = [];
        $cabecerasViewServ      = [];
        $cabecerasViewPrenez    = [];
        $cabecerasViewParto     = [];
        $cabecerasViewAborto    = [];
        $cabecerasViewGestaNC   = [];
        $cabecerasViewMonta     = [];
        $cabecerasViewTC        = [];
        $cabecerasViewSgLeca    = [];

        $claves = [];

        # Variables para los filtros
        $filtroPersonUnoTp  = null;
        $filtroPersonDosTp  = null;
        $filtroPersonTresTp = null;
        
        $filtroPersonUnoTrans   = null;
        $filtroPersonDosTrans   = null;
        $filtroPersonTresTrans  = null;

        $filtroPersonUnoSal     = null;
        $filtroPersonDosSal     = null;
        $filtroPersonTresSal    = null;

        $filtroPersonUnoPesos   = null;
        $filtroPersonDosPesos   = null;
        $filtroPersonTresPesos  = null;

        $filtroPersonUnoPaju    = null;
        $filtroPersonDosPaju    = null;
        $filtroPersonTresPaju   = null;

        $filtroPersonUnoEntPaju     = null;
        $filtroPersonDosEntPaju     = null;
        $filtroPersonTresEntPaju    = null;

        $filtroPersonUnoSalPaju     = null;
        $filtroPersonDosSalPaju     = null;
        $filtroPersonTresSalPaju    = null;

        $filtroPersonUnoTraslPaju   = null;
        $filtroPersonDosTraslPaju   = null;
        $filtroPersonTresTraslPaju  = null;

        $filtroPersonUnoSgPalps     = null;
        $filtroPersonDosSgPalps     = null;   
        $filtroPersonTresSgPalps    = null;


        $filtroPersonUnoSgCelos     = null;
        $filtroPersonDosSgCelos     = null;
        $filtroPersonTresSgCelos    = null;

        $filtroPersonUnoSgservs     = null;
        $filtroPersonDosSgservs     = null;
        $filtroPersonTresSgservs    = null;

        $filtroPersonUnoSgPrenez    = null;
        $filtroPersonDosSgPrenez    = null;
        $filtroPersonTresSgPrenez   = null;

        $filtroPersonUnoSgPartos   = null;
        $filtroPersonDosSgPartos   = null;
        $filtroPersonTresSgPartos  = null;

        $filtroPersonUnoSgAbortos  = null;
        $filtroPersonDosSgAbortos  = null;
        $filtroPersonTresSgAbortos = null;

        $filtroPersonUnoSgGnc   = null;
        $filtroPersonDosSgGnc   = null;
        $filtroPersonTresSgGnc  = null;

        $filtroPersonUnoSgMontas    = null;
        $filtroPersonDosSgMontas    = null;
        $filtroPersonTresSgMontas   = null;

        $filtroPersonUnoSgTc        = null;
        $filtroPersonDosSgTc        = null;
        $filtroPersonTresSgTc       = null;

        $filtroPersonUnoSgLecas     = null; 
        $filtroPersonDosSgLecas     = null;
        $filtroPersonTresSgLecas    = null;
        #/ End. Filtror

        # Definimos todas las variables de las consultas
        # Ganaderia
        $tablaPrincipal =null;
        $tablaTransf    =null;
        $tablaSalida    =null;
        $tablaPesos     =null;
        $tablaPajuela   =null;
        $tablaEntPaju   =null;
        $tablaSalPaju   =null;
        $tablaTraslPaju =null;

        # Reproduccion
        $tablaPalps     = null;
        $tablaCelos     = null;
        $tablaServs     = null;
        $tablaPrenez    = null;
        $tablaPartos    = null;
        $tablaAbortos   = null;
        $tablaGNC       = null;
        $tablaMonta     = null;

        # Inventario
        $tablaTC        = null;

        # Produccion 
        $tablaLecas     = null;

        
        # Validaremos la cantidad de Tablas que viene en la consulta de los campos
        for ($t=0; $t < $countReg; $t++) {
            
            # Para obtener solo la tabla
            $g = strpos($arrColumns[$t],'.');
            
            # Convertimos en Array el Json. 
            $array_asociativo = (array) $jsoncolumnatablaheader[$t];
        
            # Obtenemos las claves para comprarlas
            $claves = array_keys($array_asociativo);

            # Tabla Principal
            if (substr($arrColumns[$t],0,$g) =="sganims" || substr($arrColumns[$t],0,$g) =="sgrazas" || substr($arrColumns[$t],0,$g) =="sgtipologias" || substr($arrColumns[$t],0,$g) =="sgcondicioncorporals")
            {
                # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                $selectColumnTp [] = $arrColumns[$t];
                #$selectColumnTp [] = substr($arrColumns[$t],$g+1);
                # Obtenemos las columnas para cada Tabla.        
                $columnaViewTP []  = substr($arrColumns[$t],$g+1);
            }
            
            # Convertimos array el objeto.
            if (substr($claves[0],0,$g) =="sganims" || substr($claves[0],0,$g) =="sgrazas" || substr($claves[0],0,$g) =="sgtipologias" || substr($claves[0],0,$g) =="sgcondicioncorporals")
            {               
                # Obtenermos las Cabeceras
                $cabecerasViewTP [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
            }
            
            # GANADERIA
                # Transferencias
                if (substr($arrColumns[$t],0,$g) =="sgtransferencias") {
                    # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                    #$selectColumnTrans [] = substr($arrColumns[$t],$g+1);
                    $selectColumnTrans [] = $arrColumns[$t]; #substr($arrColumns[$t],$g+1);
                }
                if (substr($claves[0],0,$g) =="sgtransferencias") {
                    $cabecerasViewTrans [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End.Transferencia


                # sghsalida
                if (substr($arrColumns[$t],0,$g)=="sghsals") {
                    # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                    #$selectColumnSalida [] = substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                    $selectColumnSalida [] = $arrColumns[$t]; #$arrColumns[$i];
                }
                if (substr($claves[0],0,$g) =="sghsals") {
                    $cabecerasViewSalida [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End.sghsalida

                # sgpesos
                if (substr($arrColumns[$t],0,$g)=="sgpesos") {
                    # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                    #$selectColumnPesos [] = substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                    $selectColumnPesos []  = $arrColumns[$t];
                }
                if (substr($claves[0],0,$g) =="sgpesos") {
                    $cabecerasViewPesos [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End.sgpesos


                # sgpajus 
                if(substr($arrColumns[$t],0,$g)=="sgpajus"){
                    # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                    #$selectColumnPaju [] = substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                    $selectColumnPaju [] = $arrColumns[$t];
                }
                if (substr($claves[0],0,$g) =="sgpajus") {
                    $cabecerasViewPaju [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End.pajus


                # entrada_pajuelas 
                if(substr($arrColumns[$t],0,$g)=="entrada_pajuelas"){
                    # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                    #$selectColumnEntradaPaju [] = substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                    $selectColumnEntradaPaju [] = $arrColumns[$t]; #$arrColumns[$i];
                }
                if (substr($claves[0],0,$g) =="entrada_pajuelas") {
                    $cabecerasViewEntrPaju [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /.End Entrada Paju.

                # sghistsalidapajus 
                if(substr($arrColumns[$t],0,$g)=="sghistsalidapajus"){
                    # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                    # $selectColumnSalidaPaju [] = substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                    $selectColumnSalidaPaju [] = $arrColumns[$t]; #$arrColumns[$i];
                }
                if (substr($claves[0],0,$g) =="sghistsalidapajus") {
                    $cabecerasViewSaliPaju [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /.End Salida Paju.


                # sgtraslado de Pajuela
                if(substr($arrColumns[$t],0,$g)=="traslado_pajus" ){
                    # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                    # $selectColumnTraslPaju [] = substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                    $selectColumnTraslPaju [] = $arrColumns[$t]; #$arrColumns[$i]; 
                }

                if (substr($claves[0],0,$g) =="traslado_pajus") {
                    $cabecerasViewTrasPaju [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /.End Salida Paju.

            # REPRODUCCION    

                # sgpalps
                if(substr($arrColumns[$t],0,$g)=="sgpalps" || substr($arrColumns[$t],0,$g)=="sgdiagnosticpalpaciones"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="sgpalps"){
                        #$selectColumnPalps [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                        $selectColumnPalps []  =  $arrColumns[$t];    
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="sgdiagnosticpalpaciones"){
                        #$selectColumnPalps [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                        $selectColumnPalps []  =  $arrColumns[$t];    
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="sgdiagnosticpalpaciones"){
                       $fromTablaJoinDiag [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sgpalps" || substr($claves[0],0,$g) =="sgdiagnosticpalpaciones")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewPalpa [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }

                # sgcelos
                if(substr($arrColumns[$t],0,$g)=="sgcelos" ){
                    # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                    # $selectColumnCelos [] = substr($arrColumns[$i],$g+1);  #$arrColumns[$i]; 
                    $selectColumnCelos [] = $arrColumns[$t];
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sgcelos")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewCelos [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /.End Celos

                # sgservs
                if(substr($arrColumns[$t],0,$g)=="sgservs"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="sgservs"){
                        #$selectColumnServs [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];  
                        $selectColumnServs [] =  $arrColumns[$t];
                    }

                    /*
                    if(substr($arrColumns[$t],0,$g)=="sganims"){
                       $fromTablaJoinTp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }

                   
                    if(substr($arrColumns[$t],0,$g)=="sgtipologias"){
                       $fromTablaJoinServ_Tipo [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }

                    if(substr($arrColumns[$t],0,$g)=="sgtempreprods"){
                       $fromTablaJoinServ_Temp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    } 
                    */                    
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sgservs")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewServ [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End. Serv.


                #sgphprenez
                if(substr($arrColumns[$t],0,$g)=="sgprenhez_historicos"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="sgprenhez_historicos"){
                        #$selectColumnPrenez [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                        $selectColumnPrenez [] =  $arrColumns[$t];   
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="sgtempreprods"){
                       
                        $selectColumnPrenez []  =  $arrColumns[$t];    
                    }
                    

                    if(substr($arrColumns[$t],0,$g)=="sgtempreprods"){
                       $fromTablaJoinPrenez_Temp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }

                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sgprenhez_historicos")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewPrenez [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End. sgphprenez.

                #sgpartos
                if(substr($arrColumns[$t],0,$g)=="sgpartos"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="sgpartos"){
                        # $selectColumnPartos [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];  
                         $selectColumnPartos [] =  $arrColumns[$t];  
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="sgtempreprods"){
                       $fromTablaJoinPartos_Temp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }
                    /*
                    if(substr($arrColumns[$t],0,$g)=="sganims"){
                       $fromTablaJoinTp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }*/
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sgpartos")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewParto [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End. sgpartos.

                #sgabortos
                if(substr($arrColumns[$t],0,$g)=="sgabors"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="sgabors"){
                        #$selectColumnAbortos [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                        $selectColumnAbortos [] =  $arrColumns[$t]; #$arrColumns[$i];  
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="sgtempreprods"){
                       $fromTablaJoinAbortos_Temp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }
                     
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sgabors")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewAborto [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End. sgabors.


                #sggestacionnc
                if(substr($arrColumns[$t],0,$g)=="sgpartosncs"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="sgpartosncs"){
                        # $selectColumnGestaNC [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];   
                        $selectColumnGestaNC [] =  $arrColumns[$t]; #$arrColumns[$i];   
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="sgtempreprods"){
                       $fromTablaJoinGestaNC_Temp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }
                     
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sgpartosncs")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewGestaNC [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End. sgpartosncs.


                # sgmontas
                if(substr($arrColumns[$t],0,$g)=="sgmontas" || substr($arrColumns[$t],0,$g)=="sglotemontas" || substr($arrColumns[$t],0,$g)=="sgtempreprods" || substr($arrColumns[$t],0,$g)=="sgtipologias"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="sgmontas"){
                        # $selectColumnMonta [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i]; 
                        $selectColumnMonta []   =  $arrColumns[$t]; #$arrColumns[$i];   
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="sgtipologias"){
                       $fromTablaJoiMonta_Tipo [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="sgtempreprods"){
                       $fromTablaJoiMonta_Temp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }

                    if(substr($arrColumns[$t],0,$g)=="sglotemontas"){
                       $fromTablaJoiMonta_Lote [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }
                     
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sgmontas" || substr($claves[0],0,$g) =="sgtempreprods" || substr($claves[0],0,$g) =="sglotemontas")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewMonta [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End. sgpartosncs.


            # INVENTARIO

                #detalle_trabjo_campo
                if(substr($arrColumns[$t],0,$g)=="detalle_trabajo_campos" || substr($arrColumns[$t],0,$g)=="trabajocampos"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="detalle_trabajo_campos"){
                        #$selectColumnTrabCampo [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i]; 
                        $selectColumnTrabCampo []   =  $arrColumns[$t]; #$arrColumns[$i]; 
                    }

                     if(substr($arrColumns[$t],0,$g)=="trabajocampos"){
                        #$selectColumnTrabCampo [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i]; 
                        $selectColumnTrabCampo []   =  $arrColumns[$t]; #$arrColumns[$i]; 
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="trabajocampos"){
                       $fromTablaJoinTrabCampo_Temp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }
                     
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="detalle_trabajo_campos" || substr($claves[0],0,$g) =="trabajocampos")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewTC [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End. detalle_trabajo_campos.

            # PRODUCCION
                
                #sgleca - pesaje
                if(substr($arrColumns[$t],0,$g)=="sglecas" || substr($arrColumns[$t],0,$g)=="sglotes" || substr($arrColumns[$t],0,$g)=="sg_potreros"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="sglecas"){
                       # $selectColumnLeca [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];    
                        $selectColumnLeca []  =  $arrColumns[$t]; #$arrColumns[$i];    
                    }

                    if(substr($arrColumns[$t],0,$g)=="sglotes"){
                        #$selectColumnLeca [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];    
                        $selectColumnLeca [] =  $arrColumns[$t]; #$arrColumns[$i];
                    }

                    if(substr($arrColumns[$t],0,$g)=="sg_potreros"){
                        #$selectColumnLeca [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];    
                        $selectColumnLeca [] =  $arrColumns[$t]; #$arrColumns[$i]; 
                    }


                    
                    if(substr($arrColumns[$t],0,$g)=="sglotes"){
                       $fromTablaJoinLote_Prod [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }

                    if(substr($arrColumns[$t],0,$g)=="sg_potreros"){
                       $fromTablaJoinPotrero_Prod [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }
                     
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sglecas" || substr($claves[0],0,$g) =="sglotes" || substr($claves[0],0,$g) =="sg_potreros")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewSgLeca [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End. detalle_trabajo_campos.
                
        }

        # Obtenemos el filtrado para cada Tabla
        
        # Tabla Principal
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                # Convertimos array el objeto.
                if (substr($filterArray1[0],0,$h) =="sganims" || substr($filterArray1[0],0,$h) =="sgrazas" || substr($filterArray1[0],0,$h) =="sgtipologias" || substr($filterArray1[0],0,$h) =="sgcondicioncorporals")
                {               
                    # Obtenermos las Cabeceras
                    $filtroPersonUnoTp  = $filterArray1;
                }

            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                # Convertimos array el objeto.
                if (substr($filterArray2[0],0,$h) =="sganims" || substr($filterArray2[0],0,$h) =="sgrazas" || substr($filterArray2[0],0,$h) =="sgtipologias" || substr($filterArray2[0],0,$h) =="sgcondicioncorporals")
                {               
                    # Obtenermos las Cabeceras
                    $filtroPersonDosTp  = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="sganims" || substr($filterArray3[0],0,$h) =="sgrazas" || substr($filterArray3[0],0,$h) =="sgtipologias" || substr($filterArray3[0],0,$h) =="sgcondicioncorporals")
                {               
                    # Obtenermos las Cabeceras
                    $filtroPersonTresTp  = $filterArray3;
                }
            }

        # End. Tabla Principal

        # Tabla sgTransferencias. 
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                
                if (substr($filterArray1[0],0,$h) =="sgtransferencias") {
                    $filtroPersonUnoTrans = $filterArray1;
                }
            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                if (substr($filterArray2[0],0,$h) =="sgtransferencias") {
                    $filtroPersonDosTrans = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="sgtransferencias") {
                    $filtroPersonTresTrans = $filterArray3;
                }
            }

        #End. 
    
        # Tabla sgsalida. 
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                
                if (substr($filterArray1[0],0,$h) =="sghsals") {
                    $filtroPersonUnoSal = $filterArray1;
                }
            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                if (substr($filterArray2[0],0,$h) =="sghsals") {
                    $filtroPersonDosSal = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="sghsals") {
                    $filtroPersonTresSal = $filterArray3;
                }
            }
        #End. 

        # Tabla sgPesos
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                
                if (substr($filterArray1[0],0,$h) =="sgpesos") {
                    $filtroPersonUnoPesos = $filterArray1;
                }
            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                if (substr($filterArray2[0],0,$h) =="sgpesos") {
                    $filtroPersonDosPesos = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="sgpesos") {
                    $filtroPersonTresPesos = $filterArray3;
                }
            }
        # End Pesos

        # Tabla sgpajus
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                
                if (substr($filterArray1[0],0,$h) =="sgpajus") {
                    $filtroPersonUnoPaju = $filterArray1;
                }
            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                if (substr($filterArray2[0],0,$h) =="sgpajus") {
                    $filtroPersonDosPaju = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="sgpajus") {
                    $filtroPersonTresPaju = $filterArray3;
                }
            }
        # End Pesos
         
        # Tabla Entrada sgpajus
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                
                if (substr($filterArray1[0],0,$h) =="entrada_pajuelas") {
                    $filtroPersonUnoEntPaju = $filterArray1;
                }
            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                if (substr($filterArray2[0],0,$h) =="entrada_pajuelas") {
                    $filtroPersonDosEntPaju = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="entrada_pajuelas") {
                    $filtroPersonTresEntPaju = $filterArray3;
                }
            }
        # End Entrada sgpajus

        # Tabla Salida sgpajus
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                
                if (substr($filterArray1[0],0,$h) =="sghistsalidapajus") {
                    $filtroPersonUnoSalPaju = $filterArray1;
                }
            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                if (substr($filterArray2[0],0,$h) =="sghistsalidapajus") {
                    $filtroPersonDosSalPaju = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="sghistsalidapajus") {
                    $filtroPersonTresSalPaju = $filterArray3;
                }
            }
        # End Salida sgpajus
            
        # Tabla Traslado sgpajus
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                
                if (substr($filterArray1[0],0,$h) =="traslado_pajus") {
                    $filtroPersonUnoTraslPaju = $filterArray1;
                }
            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                if (substr($filterArray2[0],0,$h) =="traslado_pajus") {
                    $filtroPersonDosTraslPaju = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="traslado_pajus") {
                    $filtroPersonTresTraslPaju = $filterArray3;
                }
            }
        # End Trasl sgpajus    

        # Tabla sgpalps
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                
                if (substr($filterArray1[0],0,$h) =="sgpalps" || substr($filterArray1[0],0,$h) =="sgdiagnosticpalpaciones") {
                    $filtroPersonUnoSgPalps = $filterArray1;
                }
            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                if (substr($filterArray2[0],0,$h) =="sgpalps" || substr($filterArray2[0],0,$h) =="sgdiagnosticpalpaciones") {
                    $filtroPersonDosSgPalps = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="sgpalps" || substr($filterArray3[0],0,$h) =="sgdiagnosticpalpaciones") {
                    $filtroPersonTresSgPalps = $filterArray3;
                }
            }
        # End sgpalps

        # Tabla sgcelos
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                
                if (substr($filterArray1[0],0,$h) =="sgcelos") {
                    $filtroPersonUnoSgCelos = $filterArray1;
                }
            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                if (substr($filterArray2[0],0,$h) =="sgcelos") {
                    $filtroPersonDosSgCelos = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="sgcelos" ) {
                    $filtroPersonTresSgCelos = $filterArray3;
                }
            }
        # End sgcelos    

        # Tabla sgservs
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                
                if (substr($filterArray1[0],0,$h) =="sgservs") {
                    $filtroPersonUnoSgservs = $filterArray1;
                }
            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                if (substr($filterArray2[0],0,$h) =="sgservs") {
                    $filtroPersonDosSgservs = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="sgservs" ) {
                    $filtroPersonTresSgservs = $filterArray3;
                }
            }
        # End sgservs

        # Tabla sgprenez
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                
                if (substr($filterArray1[0],0,$h) =="sgprenhez_historicos" || substr($filterArray1[0],0,$h) =="sgtempreprods") {
                    $filtroPersonUnoSgPrenez = $filterArray1;
                }
            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                if (substr($filterArray2[0],0,$h) =="sgprenhez_historicos" || substr($filterArray2[0],0,$h) =="sgtempreprods") {
                    $filtroPersonDosSgPrenez = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="sgprenhez_historicos" || substr($filterArray3[0],0,$h) =="sgtempreprods" ) {
                    $filtroPersonTresSgPrenez = $filterArray3;
                }
            }
        # End sgprenez    

        # Tabla sgpartos
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                
                if (substr($filterArray1[0],0,$h) =="sgpartos" || substr($filterArray1[0],0,$h) =="sgtempreprods") {
                    $filtroPersonUnoSgPartos = $filterArray1;
                }
            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                if (substr($filterArray2[0],0,$h) =="sgpartos" || substr($filterArray2[0],0,$h) =="sgtempreprods") {
                    $filtroPersonDosSgPartos = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="sgpartos" || substr($filterArray3[0],0,$h) =="sgtempreprods" ) {
                    $filtroPersonTresSgPartos = $filterArray3;
                }
            }
        # End sgpartos

        # Tabla sgabortos
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                
                if (substr($filterArray1[0],0,$h) =="sgabors" || substr($filterArray1[0],0,$h) =="sgtempreprods") {
                    $filtroPersonUnoSgAbortos = $filterArray1;
                }
            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                if (substr($filterArray2[0],0,$h) =="sgabors" || substr($filterArray2[0],0,$h) =="sgtempreprods") {
                    $filtroPersonDosSgAbortos = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="sgabors" || substr($filterArray3[0],0,$h) =="sgtempreprods" ) {
                    $filtroPersonTresSgAbortos = $filterArray3;
                }
            }
        # End sgabortos

        # Tabla gestacion NC
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                
                if (substr($filterArray1[0],0,$h) =="sgpartosncs" || substr($filterArray1[0],0,$h) =="sgtempreprods") {
                    $filtroPersonUnoSgGnc = $filterArray1;
                }
            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                if (substr($filterArray2[0],0,$h) =="sgpartosncs" || substr($filterArray2[0],0,$h) =="sgtempreprods") {
                    $filtroPersonDosSgGnc = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="sgpartosncs" || substr($filterArray3[0],0,$h) =="sgtempreprods" ) {
                    $filtroPersonTresSgGnc = $filterArray3;
                }
            }
        # End gestacion NC

        # Tabla Monta
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                
                if (substr($filterArray1[0],0,$h) =="sgmontas" || substr($filterArray1[0],0,$h) =="sgtempreprods" || substr($filterArray1[0],0,$h) =="sglotemontas") {
                    $filtroPersonUnoSgMontas = $filterArray1;
                }
            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                if (substr($filterArray2[0],0,$h) =="sgmontas" || substr($filterArray2[0],0,$h) =="sgtempreprods" || substr($filterArray2[0],0,$h) =="sglotemontas") {
                    $filtroPersonDosSgMontas = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="sgmontas" || substr($filterArray3[0],0,$h) =="sgtempreprods" || substr($filterArray3[0],0,$h) =="sglotemontas" ) {
                    $filtroPersonTresSgMontas = $filterArray3;
                }
            }
        # End Monta

        # Invenatrio

        # Tabla de Trabajo de Campo
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                
                if (substr($filterArray1[0],0,$h) =="detalle_trabajo_campos" || substr($filterArray1[0],0,$h) =="trabajocampos") {
                    $filtroPersonUnoSgTc = $filterArray1;
                }
            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                if (substr($filterArray2[0],0,$h) =="detalle_trabajo_campos" || substr($filterArray2[0],0,$h) =="trabajocampos") {
                    $filtroPersonDosSgTc = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="detalle_trabajo_campos" || substr($filterArray3[0],0,$h) =="trabajocampos") {
                    $filtroPersonTresSgTc = $filterArray3;
                }
            }

        # End. Trabajo Campo   


        # Produccion 

        # Tabla de Produccion
            
            if(!is_null($filter_1)){
            # Filtros Personalizados
                $h = strpos($filter_1,'.');
                
                if (substr($filterArray1[0],0,$h) =="sglecas" || substr($filterArray1[0],0,$h) =="sg_potreros") {
                    $filtroPersonUnoSgLecas = $filterArray1;
                }
            }

            if(!is_null($filter_2)){
                $h = strpos($filter_2,'.');
                if (substr($filterArray2[0],0,$h) =="sglecas" || substr($filterArray2[0],0,$h) =="sg_potreros") {
                    $filtroPersonDosSgLecas = $filterArray2;
                }
            }

            if(!is_null($filter_3)){
                $h = strpos($filter_3,'.');
                # Convertimos array el objeto.
                if (substr($filterArray3[0],0,$h) =="sglecas" || substr($filterArray3[0],0,$h) =="sg_potreros") {
                    $filtroPersonTresSgLecas = $filterArray3;
                }
            }

        # End. Tabla de Produccion    


        # --> Aca validamos los campos calculados.

                # Parametros para la fecha proxima de destete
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
       

        $fechaad = 'DATE_ADD(sganims.fnac, INTERVAL '.$diasDestete.' DAY)';


        # Array para cada Tabla.
        # Array donde se guardará el resultado final para cuando el viewTipo = null
        $selectColumn = [];


        # Array donde se guardará el resultado final para la Tabla TP viewTipo != null
        $columnsTablaPrincipal  = [];
        $columnsTablaTrans      = [];
        $columnsTablaSalida     = [];
        $columnsTablaPesos      = [];
        $columnsTablaPajuela    = [];
        $columnsTablaEntradaPajuela = [];
        $columnsTablaSalidaPajuela  = [];
        $columnsTablaTraslPajuela   = [];
        $columnsTablaPalps          = [];
        $columnsTablaJoinDiag       = []; # Array que almacena los elementos del Joins
        $columnsTablaCelos          = [];
        $columnsTablaServs          = [];
        $columnsTablaPrenez         = [];
        $columnsTablaJoinTempPre    = []; # Array que almacena los elementos del Joins

        $columnsTablaParto          = [];
        $columnsTablaAborto         = [];
        $columnsTablaGnc            = [];

        $columnsTablaMonta              = [];
        $columnsTablaJoinLoteMonta      = []; # Array que almacena los elementos del Joins
        $columnsTablaJoinTipoMonta      = []; # Array que almacena los elementos del joins
        $columnsTablaJoinTempMonta      = []; # Array que almacena los elementos del joins

        $columnsTablaInv = [];
        $columnsTablaJoinTC = []; # Array que almacena los elementos del Joins

        $columnsTablaProd = [];
        $columnsTablaJoinPotrero = []; # Array que almacena los elementos del Joins
        $columnsTablaJoinLoteProd = [];


        if(!isset($viewTipo)){
            # Aca fijamos las columnas que son caluladas en un Array
            $columCal = [
                        'sganims.edadcal' =>'CONCAT(TIMESTAMPDIFF(YEAR, sganims.fnac, CURDATE()),"-",TIMESTAMPDIFF(MONTH, sganims.fnac, CURDATE()) - TIMESTAMPDIFF(YEAR, sganims.fnac, CURDATE())*12 )',
                        'sganims.edadday' => 'TIMESTAMPDIFF(DAY, sganims.fnac, CURDATE())',
                        'sganims.idacal'  => 'TIMESTAMPDIFF(DAY, sganims.fecup, CURDATE())',
                        'sgservs.tiempo_servicio' => 'IF(sgservs.serv_time is not null, sgservs.serv_time,TIMESTAMPDIFF(DAY, sgservs.fecha, CURDATE()))',
                        
                        'sganims.proxdestete'       => $fechaad,
                        'sgabors.fechaaborto'       => 'sgabors.fecr', 
                        
                        'sgpajus.fecregpaju'        => 'sgpajus.fecr',
                        'sgpajus.fnacpaju'          => 'sgpajus.fnac',
                        'sgpajus.stock'                  => 'sgpajus.cant', 
                        'sgpajus.nombrerazapaju'         => 'sgpajus.nombreraza',
                        'sgpajus.obserpaju'              => 'sgpajus.obser',

                        'entrada_pajuelas.cantentpaju'   => 'entrada_pajuelas.cant',
                        'entrada_pajuelas.obserentpaju'  => 'entrada_pajuelas.obser',

                        'sghistsalidapajus.cantsalpaju'  => 'sghistsalidapajus.cant',  
                        'sghistsalidapajus.fechsalpaj'   => 'sghistsalidapajus.fechs',
                        'sghistsalidapajus.obsersalpaju' => 'sghistsalidapajus.obser',
                        
                        'sghsals.destinosal'             => 'sghsals.destino',
                        'sghsals.pesosal'                => 'sghsals.peso',
                        'sghsals.obsersalida'            => 'sghsals.obser',
                        'sghsals.procedesal'             => 'sghsals.procede',
                        
                        'sgpesos.difdiapeso'             => 'sgpesos.difdia',
                        'sgpesos.fechapeso'              => 'sgpesos.fecha',

                        'sgtransferencias.destinotrans'  => 'sgtransferencias.destino',
                        'sgtransferencias.obsertrans'    => 'sgtransferencias.obser',
                        'sgtransferencias.edadtransf'    => 'sgtransferencias.edad',
                        'sgtransferencias.fecstrans'     => 'sgtransferencias.fecs',
                        'sgcondicioncorporals.cctrans'   => 'sgcondicioncorporals.nombre_condicion',
                        'sgtransferencias.pesoactualtrans' =>  'sgtransferencias.pesoactual',
                        'sgtransferencias.edadtrans'       => 'sgtransferencias.edad',

                        'traslado_pajus.fechatraslpaju'  => 'traslado_pajus.fechs',
                        'traslado_pajus.procedepaju'     => 'traslado_pajus.procede', 
                        'traslado_pajus.canttraslpaju'   => 'traslado_pajus.cant',
                        'traslado_pajus.destinopaju'     => 'traslado_pajus.destino',   
                        'traslado_pajus.obsertraspaju'   => 'traslado_pajus.obser',
                        

                        'sgpalps.palpador'               => 'sgpalps.resp',
                        'sgpalps.fechrpalp'              => 'sgpalps.fechr',
                        'sgdiagnosticpalpaciones.estadovientre' => 'sgdiagnosticpalpaciones.nombre',

                        'sgcelos.diascelos'              => 'sgcelos.dias',
                        'sgcelos.intdiaabicelos'         => 'sgcelos.intdiaabi', 

                        'sgservs.fechains'              => 'sgservs.fecha',
                        'sgservs.edadserv'              => 'sgservs.edad',
                        'sgservs.pesoserv'              => 'sgservs.peso',
                        'sgservs.nomiserv'              => 'sgservs.nomi',
                      # 'sgtempreprods.nombretempserv'  => 'sgtempreprods.nombre',
                        'sgtipologias.nombre_tipologiaserv' => 'sgtipologias.nombre_tipologia',
                        
                        'sgprenhez_historicos.nomipre'      => 'sgprenhez_historicos.nomi',
                        'sgprenhez_historicos.intdiaabipre' => 'sgprenhez_historicos.intdiaabi',


                        'sgprenhez_historicos.mesescal'         => 'IF(sgprenhez_historicos.pre_culminada is null, TIMESTAMPDIFF(MONTH, sgprenhez_historicos.fepre, CURDATE()),"")', 
                        'sgprenhez_historicos.dias_prenezcal'   => 'IF(sgprenhez_historicos.pre_culminada is null, TIMESTAMPDIFF(DAY, sgprenhez_historicos.fepre, CURDATE()),"")',
                      # 'sgtempreprods.nombrepre'           => 'sgtempreprods.nombre',
                        
                        'sgpartos.edadparto'             => 'sgpartos.edad',
                        'sgpartos.partoanterior'         => 'sgpartos.fecup',    
                        'sgpartos.sexoc1'                => 'sgpartos.sexo',
                      # 'sgtempreprods.nombreparto'      => 'sgtempreprods.nombre',
                        'sgpartos.color_pelajec1'        => 'sgpartos.color_pelaje',
                       
                        'sgpartosncs.causagnc'           => 'sgpartosncs.causa',
                        'sgpartosncs.obsergnc'           => 'sgpartosncs.obser',
                        'sgtempreprods.nombregnc'        => 'sgtempreprods.nombre',
                        
                        'sgabors.fecraborto'            => 'sgabors.fecr',
                        'sgabors.causaaborto'           => 'sgabors.causa',
                        'sgabors.diapaborto'            => 'sgabors.diap',        
                        'sgabors.obseraborto'           => 'sgabors.obser',
                       # 'sgtempreprods.nombreaborto'    => 'sgtempreprods.nombre',

                       # 'sgtempreprods.nombremonta'     => 'sgtempreprods.nombre',

                        'sglecas.diaentrepesaje'        => 'sglecas.difdia',  
                        'sg_potreros.potrero'           => 'sg_potreros.nombre',
                        'sglotes.nombre_lote'           => 'sglotes.nombre_lote',

                        #'sgmontas.idtipoentrante'      => 'sgtipologias.nomenclatura',

                        'sgtipologias.nomenclatura'     => 'sgtipologias.nomenclatura',

                        'detalle_trabajo_campos.palpadortc'     => 'detalle_trabajo_campos.resp',
                        'detalle_trabajo_campos.diagnostico_statustc'=>'detalle_trabajo_campos.diagnostico_status',
                        'trabajocampos.nombre'                  => 'trabajocampos.nombre',    
                        'trabajocampos.fi'                      => 'trabajocampos.fi',
                        'trabajocampos.ff'                      => 'trabajocampos.ff',    
                        'trabajocampos.nota'                    => 'trabajocampos.nota',
                        'trabajocampos.obs_lote'                => 'trabajocampos.obs_lote',
                        'trabajocampos.obs_general'             => 'trabajocampos.obs_general'
                        ];
              
            foreach ($arrColumns as $columna) {
                # 1. Verifica si la columna existe como clave en el array $expresiones
                if (array_key_exists($columna, $columCal)) {
                    # 1.1 Ubicamos la posición del campo definido por punto
                    $i = strpos($columna,'.');
                    # 2. Si existe, agrega la expresión SQL del segundo array
                    
                    # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                    $selectColumn[] =  DB::raw($columCal[$columna]. ' as ' . substr($columna,$i+1) ); #$columna
                } else {
                    // 3. Si no existe, agrega el nombre de la columna original
                    $selectColumn[] = $columna;
                }
            }

            # Para Validar los Filtros
            
            # 1
            if (array_key_exists($filterArray1[0], $columCal)) {
             
                    # 1.1 Ubicamos la posición del campo definido por punto
                    $j = strpos($filterArray1[0],'.');
                    # 2. Si existe, agrega la expresión SQL del segundo array
            
                    # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                    $filterArray1[0] =  DB::raw($columCal[$filterArray1[0]]); #$columna
                
            } else {
                // 3. Si no existe, agrega el nombre de la columna original
                $filterArray1[0] = $filterArray1[0];
            }

            # 2
            if (array_key_exists($filterArray2[0], $columCal)) {
             
                    # 1.1 Ubicamos la posición del campo definido por punto
                    $j = strpos($filterArray2[0],'.');
                    # 2. Si existe, agrega la expresión SQL del segundo array
            
                    # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                    $filterArray2[0] =  DB::raw($columCal[$filterArray2[0]]); #$columna
                
            } else {
                // 3. Si no existe, agrega el nombre de la columna original
                $filterArray2[0] = $filterArray2[0];
            }

             # 3
            if (array_key_exists($filterArray3[0], $columCal)) {
             
                    # 1.1 Ubicamos la posición del campo definido por punto
                    $j = strpos($filterArray3[0],'.');
                    # 2. Si existe, agrega la expresión SQL del segundo array
            
                    # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                    $filterArray3[0] =  DB::raw($columCal[$filterArray3[0]]); #$columna
                
            } else {
                // 3. Si no existe, agrega el nombre de la columna original
                $filterArray3[0] = $filterArray3[0];
            }


        }else{

            # Se tomaran los campos calculados para cada Tabla
            # Aca fijamos las columnas que son caluladas en un Array
                $columCalTp = [
                    'sganims.edadcal' =>'CONCAT(TIMESTAMPDIFF(YEAR, sganims.fnac, CURDATE()),"-",TIMESTAMPDIFF(MONTH, sganims.fnac, CURDATE()) - TIMESTAMPDIFF(YEAR, sganims.fnac, CURDATE())*12 )',
                    'sganims.edadday' => 'TIMESTAMPDIFF(DAY, sganims.fnac, CURDATE())',
                    'sganims.idacal'  => 'TIMESTAMPDIFF(DAY, sganims.fecup, CURDATE())',
                    'sganims.proxdestete'       => $fechaad
                            
                            ];
                           
                foreach ($selectColumnTp as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalTp)) {
                        # 1.1 Ubicamos la posición del campo definido por punto
                        $i = strpos($columna,'.');
                        # 2. Si existe, agrega la expresión SQL del segundo array
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $columnsTablaPrincipal[] =  DB::raw($columCalTp[$columna]. ' as ' . substr($columna,$i+1) ); #$columna
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $columnsTablaPrincipal[] = $columna;
                    }
                }

            # Campos Calculados Transferencias

                # Aca fijamos las columnas que son caluladas en un Array
                $columCalTrans = [
                            'sgtransferencias.destinotrans'     => 'destino',
                            'sgtransferencias.obsertrans'       => 'obser',
                            'sgtransferencias.fecstrans'        => 'fecs',
                            'sgcondicioncorporals.cctrans'      => 'nombre_condicion',
                            'sgtransferencias.pesoactualtrans'  => 'pesoactual',
                            'sgtransferencias.edadtrans'        => 'edad'
                            ];
                  
                foreach ($selectColumnTrans as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalTrans)) {
                        $columnsTablaTrans[] =  DB::raw($columCalTrans[$columna]);
                        #$columna
                    } else {
                        # Si la columna no existe en el array, extrae solo el campo
                        $g = strpos($columna,'.');
                        $columnsTablaTrans[] = substr($columna,$g+1);
                    }
                }

                # Campos calculados para los filtros
                # 1

                if (!is_null($filtroPersonUnoTrans)){
                    if(array_key_exists($filtroPersonUnoTrans[0], $columCalTrans)) {
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoTrans[0] =  DB::raw($columCalTrans[$filtroPersonUnoTrans[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoTrans[0],'.');
                        $filtroPersonUnoTrans[0] = substr($filtroPersonUnoTrans[0],$j+1);
                    }   
                }  

                
                # 2
                if (!is_null($filtroPersonDosTrans)) {
                    if(array_key_exists($filtroPersonDosTrans[0], $columCalTrans)) {

                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosTrans[0] =  DB::raw($columCalTrans[$filtroPersonDosTrans[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosTrans[0],'.');
                        $filtroPersonDosTrans[0] = substr($filtroPersonDosTrans[0],$j+1);
                    }
                }
                    
                # 3
                if (!is_null($filtroPersonTresTrans)) {
                    if(array_key_exists($filtroPersonTresTrans[0], $columCalTrans)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresTrans[0] =  DB::raw($columCalTrans[$filtroPersonTresTrans[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonTresTrans[0],'.');
                        $filtroPersonTresTrans[0] = substr($filtroPersonTresTrans[0], $j+1);
                    }

                }
            # End.
            
            # Campos Calculados Historial de Salida
                $columCalSalida = [
                    'sghsals.destinosal'             => 'destino',
                    'sghsals.pesosal'                => 'peso',
                    'sghsals.obsersalida'            => 'obser',
                    'sghsals.procedesal'             => 'procede'
                ];

                  
                foreach ($selectColumnSalida as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalSalida)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaSalida[] =  DB::raw($columCalSalida[$columna]);
                        #$columna
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaSalida[] = substr($columna,$g+1);
                    }
                }

                # Campos calculados para los filtros
                
                # 1
                if (!is_null($filtroPersonUnoSal)){
                    if(array_key_exists($filtroPersonUnoSal[0], $columCalSalida)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSal[0] =  DB::raw($columCalSalida[$filtroPersonUnoSal[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSal[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSal[0] = substr($filtroPersonUnoSal[0], $j+1);
                    }   
                }  

                
                # 2
                if (!is_null($filtroPersonDosSal)) {
                    if(array_key_exists($filtroPersonDosSal[0], $columCalSalida)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSal[0] =  DB::raw($columCalSalida[$filtroPersonDosSal[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSal[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSal[0] = substr($filtroPersonDosSal[0], $j+1);
                    }
                }
                    
                # 3
                if (!is_null($filtroPersonTresSal)) {
                    if(array_key_exists($filtroPersonTresSal[0], $columCalSalida)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSal[0] =  DB::raw($columCalSalida[$filtroPersonTresSal[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSal[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSal[0] = substr($filtroPersonTresSal[0], $j+1);
                    }

                }
            # End.

            # Campos Calculados Pesos
                $columCalPeso = [
                    'sgpesos.difdiapeso'    => 'difdia',
                    'sgpesos.fechapeso'     => 'fecha'
                ];

                foreach ($selectColumnPesos as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalPeso)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaPesos[] =  DB::raw($columCalPeso[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaPesos[] = substr($columna,$g+1);
                    }
                }

                # Campos calculados para los filtros
                # 1
                if (!is_null($filtroPersonUnoPesos)){
                    if(array_key_exists($filtroPersonUnoPesos[0], $columCalPeso)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoPesos[0] =  DB::raw($columCalPeso[$filtroPersonUnoPesos[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoPesos[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoPesos[0] = substr($filtroPersonUnoPesos[0], $j+1);
                    }   
                }  

                
                # 2
                if (!is_null($filtroPersonDosPesos)) {
                    if(array_key_exists($filtroPersonDosPesos[0], $columCalPeso)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosPesos[0] =  DB::raw($columCalPeso[$filtroPersonDosPesos[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosPesos[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosPesos[0] = substr($filtroPersonDosPesos[0], $j+1);
                    }
                }
                    
                # 3
                if (!is_null($filtroPersonTresPesos)) {
                    if(array_key_exists($filtroPersonTresPesos[0], $columCalPeso)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresPesos[0] =  DB::raw($columCalPeso[$filtroPersonTresPesos[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresPesos[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresPesos[0] = substr($filtroPersonTresPesos[0], $j+1);
                    }

                }
            # End.    
            
            # Campos para Pajuela
               $columCalPajuela = [
                    'sgpajus.fecregpaju'        => 'fecr',
                    'sgpajus.fnacpaju'          => 'fnac',
                    'sgpajus.stock'             => 'cant', 
                    'sgpajus.nombrerazapaju'    => 'nombreraza',
                    'sgpajus.obserpaju'         => 'obser'
                ];
           
                foreach ($selectColumnPaju as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalPajuela)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaPajuela[] =  DB::raw($columCalPajuela[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaPajuela[] = substr($columna,$g+1);
                    }
                }

                # Campos calculados para los filtros
                # 1
                if (!is_null($filtroPersonUnoPaju)){
                    if(array_key_exists($filtroPersonUnoPaju[0], $columCalPajuela)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoPaju[0] =  DB::raw($columCalPajuela[$filtroPersonUnoPaju[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoPaju[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoPaju[0] = substr($filtroPersonUnoPaju[0], $j+1);
                    }   
                }  
                
                # 2
                if (!is_null($filtroPersonDosPaju)) {
                    if(array_key_exists($filtroPersonDosPaju[0], $columCalPajuela)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosPaju[0] =  DB::raw($columCalPajuela[$filtroPersonDosPaju[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosPaju[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosPaju[0] = substr($filtroPersonDosPaju[0], $j+1);
                    }
                }
                    
                # 3
                if (!is_null($filtroPersonTresPaju)) {
                    if(array_key_exists($filtroPersonTresPaju[0], $columCalPajuela)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresPaju[0] =  DB::raw($columCalPajuela[$filtroPersonTresPaju[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresPaju[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresPaju[0] = substr($filtroPersonTresPaju[0], $j+1);
                    }

                }  
            # End 

            # Campos Entrada de Pajuela
                $columCalEntradaPajuela = [
                    'entrada_pajuelas.cantentpaju'   => 'cant',
                    'entrada_pajuelas.obserentpaju'  => 'obser'
                ];

                foreach ($selectColumnEntradaPaju as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalEntradaPajuela)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaEntradaPajuela[] =  DB::raw($columCalEntradaPajuela[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaEntradaPajuela[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (!is_null($filtroPersonUnoEntPaju)){
                    if(array_key_exists($filtroPersonUnoEntPaju[0], $columCalEntradaPajuela)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoEntPaju[0] =  DB::raw($columCalEntradaPajuela[$filtroPersonUnoEntPaju[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoEntPaju[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoEntPaju[0] = substr($filtroPersonUnoEntPaju[0], $j+1);
                    }   
                }  
                
                # 2
                if (!is_null($filtroPersonDosEntPaju)) {
                    if(array_key_exists($filtroPersonDosEntPaju[0], $columCalEntradaPajuela)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosEntPaju[0] =  DB::raw($columCalEntradaPajuela[$filtroPersonDosEntPaju[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosEntPaju[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosEntPaju[0] = substr($filtroPersonDosEntPaju[0], $j+1);
                    }
                }
                    
                # 3
                if (!is_null($filtroPersonTresEntPaju)) {
                    if(array_key_exists($filtroPersonTresEntPaju[0], $columCalEntradaPajuela)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresEntPaju[0] =  DB::raw($columCalEntradaPajuela[$filtroPersonTresEntPaju[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresEntPaju[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresEntPaju[0] = substr($filtroPersonTresEntPaju[0], $j+1);
                    }

                } 
            # End

            # Campos Salida de Pajuela
                $columCalSalidaPajuela = [
                    'sghistsalidapajus.cantsalpaju'  => 'cant',  
                    'sghistsalidapajus.fechsalpaj'   => 'fechs',
                    'sghistsalidapajus.obsersalpaju' => 'obser'
                ];

                foreach ($selectColumnSalidaPaju as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalSalidaPajuela)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaSalidaPajuela[] =  DB::raw($columCalSalidaPajuela[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaSalidaPajuela[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (!is_null($filtroPersonUnoSalPaju)){
                    if(array_key_exists($filtroPersonUnoSalPaju[0], $columCalSalidaPajuela)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSalPaju[0] =  DB::raw($columCalSalidaPajuela[$filtroPersonUnoSalPaju[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSalPaju[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSalPaju[0] = substr($filtroPersonUnoSalPaju[0], $j+1);
                    }   
                }  
                
                # 2
                if (!is_null($filtroPersonDosSalPaju)) {
                    if(array_key_exists($filtroPersonDosSalPaju[0], $columCalSalidaPajuela)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSalPaju[0] =  DB::raw($columCalSalidaPajuela[$filtroPersonDosSalPaju[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSalPaju[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSalPaju[0] = substr($filtroPersonDosSalPaju[0], $j+1);
                    }
                }
                    
                # 3
                if (!is_null($filtroPersonTresSalPaju)) {
                    if(array_key_exists($filtroPersonTresSalPaju[0], $columCalSalidaPajuela)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSalPaju[0] =  DB::raw($columCalSalidaPajuela[$filtroPersonTresSalPaju[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSalPaju[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSalPaju[0] = substr($filtroPersonTresSalPaju[0], $j+1);
                    }

                } 

            # End    

            # Campos Traslado de Pajuela
                $columCalTraslPajuela = [
                    'traslado_pajus.fechatraslpaju'  => 'fechs',
                    'traslado_pajus.procedepaju'     => 'procede', 
                    'traslado_pajus.canttraslpaju'   => 'cant',
                    'traslado_pajus.destinopaju'     => 'destino',   
                    'traslado_pajus.obsertraspaju'   => 'obser'
                ];

                foreach ($selectColumnTraslPaju as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalTraslPajuela)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaTraslPajuela[] =  DB::raw($columCalTraslPajuela[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaTraslPajuela[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (!is_null($filtroPersonUnoTraslPaju)){
                    if(array_key_exists($filtroPersonUnoTraslPaju[0], $columCalTraslPajuela)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoTraslPaju[0] =  DB::raw($columCalTraslPajuela[$filtroPersonUnoTraslPaju[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoTraslPaju[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoTraslPaju[0] = substr($filtroPersonUnoTraslPaju[0], $j+1);
                    }   
                }  
                
                # 2
                if (!is_null($filtroPersonDosTraslPaju)) {
                    if(array_key_exists($filtroPersonDosTraslPaju[0], $columCalTraslPajuela)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosTraslPaju[0] =  DB::raw($columCalTraslPajuela[$filtroPersonDosTraslPaju[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosTraslPaju[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosTraslPaju[0] = substr($filtroPersonDosTraslPaju[0], $j+1);
                    }
                }
                    
                # 3
                if (!is_null($filtroPersonTresTraslPaju)) {
                    if(array_key_exists($filtroPersonTresTraslPaju[0], $columCalTraslPajuela)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresTraslPaju[0] =  DB::raw($columCalTraslPajuela[$filtroPersonTresTraslPaju[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresTraslPaju[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresTraslPaju[0] = substr($filtroPersonTresTraslPaju[0], $j+1);
                    }

                }
            # End.    

            # Campos Palpación

                $columCalPalp = [
                    'sgpalps.palpador'   => 'resp',
                    'sgpalps.fechrpalp'  => 'fechr',
                    'sgdiagnosticpalpaciones.estadovientre' => 'nombre'
                ];

                foreach ($selectColumnPalps as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalPalp)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaPalps[] =  DB::raw($columCalPalp[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaPalps[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (!is_null($filtroPersonUnoSgPalps)){
                    if(array_key_exists($filtroPersonUnoSgPalps[0], $columCalPalp)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgPalps[0] =  DB::raw($columCalPalp[$filtroPersonUnoSgPalps[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgPalps[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgPalps[0] = substr($filtroPersonUnoSgPalps[0], $j+1);
                    }   
                }  
                
                # 2
                if (!is_null($filtroPersonDosSgPalps)) {
                    if(array_key_exists($filtroPersonDosSgPalps[0], $columCalPalp)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgPalps[0] =  DB::raw($columCalPalp[$filtroPersonDosSgPalps[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgPalps[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgPalps[0] = substr($filtroPersonDosSgPalps[0], $j+1);
                    }
                }
                    
                # 3
                if (!is_null($filtroPersonTresSgPalps)) {
                    if(array_key_exists($filtroPersonTresSgPalps[0], $columCalPalp)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgPalps[0] =  DB::raw($columCalPalp[$filtroPersonTresSgPalps[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgPalps[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgPalps[0] = substr($filtroPersonTresSgPalps[0], $j+1);
                    }

                }

                $columCalJoinDiag = [
                    'sgdiagnosticpalpaciones.estadovientre' => 'sgdiagnosticpalpaciones.nombre'
                ];
                
                foreach ($fromTablaJoinDiag as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalJoinDiag)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                            
                        $columnsTablaJoinDiag[] =  DB::raw($columCalJoinDiag[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaJoinDiag[] = substr($columna,$g+1);
                    }
                }
            # End

            # Campo Celos 
                $columCalCelos = [
                    'sgcelos.diascelos'      => 'dias',
                    'sgcelos.intdiaabicelos' => 'intdiaabi' 
                ];

                foreach ($selectColumnCelos as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalCelos)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaCelos[] =  DB::raw($columCalCelos[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaCelos[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (!is_null($filtroPersonUnoSgCelos)){
                    if(array_key_exists($filtroPersonUnoSgCelos[0], $columCalCelos)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgCelos[0] =  DB::raw($columCalCelos[$filtroPersonUnoSgCelos[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgCelos[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgCelos[0] = substr($filtroPersonUnoSgCelos[0], $j+1);
                    }   
                }  
                
                # 2
                if (!is_null($filtroPersonDosSgCelos)) {
                    if(array_key_exists($filtroPersonDosSgCelos[0], $columCalCelos)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgCelos[0] =  DB::raw($columCalCelos[$filtroPersonDosSgCelos[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgCelos[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgCelos[0] = substr($filtroPersonDosSgCelos[0], $j+1);
                    }
                }
                    
                # 3
                if (!is_null($filtroPersonTresSgCelos)) {
                    if(array_key_exists($filtroPersonTresSgCelos[0], $columCalCelos)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgCelos[0] =  DB::raw($columCalCelos[$filtroPersonTresSgCelos[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgCelos[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgCelos[0] = substr($filtroPersonTresSgCelos[0], $j+1);
                    }

                }
            # End.    
         
            # Campo Servs
                $columCalServs = [
                    'sgservs.tiempo_servicio' => 'IF(serv_time is not null, serv_time,TIMESTAMPDIFF(DAY, fecha, CURDATE()))',
                    'sgservs.fechains'              => 'fecha',
                    'sgservs.edadserv'              => 'edad',
                    'sgservs.pesoserv'              => 'peso',
                    'sgservs.nomiserv'              => 'nomi',
                ];

                foreach ($selectColumnServs as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalServs)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaServs[] =  DB::raw($columCalServs[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaServs[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (!is_null($filtroPersonUnoSgservs)){
                    if(array_key_exists($filtroPersonUnoSgservs[0], $columCalServs)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgservs[0] =  DB::raw($columCalServs[$filtroPersonUnoSgservs[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgservs[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgservs[0] = substr($filtroPersonUnoSgservs[0], $j+1);
                    }   
                }  
                
                # 2
                if (!is_null($filtroPersonDosSgservs)) {
                    if(array_key_exists($filtroPersonDosSgservs[0], $columCalServs)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgservs[0] =  DB::raw($columCalServs[$filtroPersonDosSgservs[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgservs[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgservs[0] = substr($filtroPersonDosSgservs[0], $j+1);
                    }
                }
                    
                # 3
                if (!is_null($filtroPersonTresSgservs)) {
                    if(array_key_exists($filtroPersonTresSgservs[0], $columCalServs)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgservs[0] =  DB::raw($columCalServs[$filtroPersonTresSgservs[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgservs[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgservs[0] = substr($filtroPersonTresSgservs[0], $j+1);
                    }

                }
            # End     

            # Campo Prenez
                $columCalPrenez = [
                    'sgprenhez_historicos.nomipre'      => 'nomi',
                    'sgprenhez_historicos.intdiaabipre' => 'intdiaabi',
                    'sgprenhez_historicos.mesescal'         => 'IF(pre_culminada is null, TIMESTAMPDIFF(MONTH, fepre, CURDATE()),"")', 
                    'sgprenhez_historicos.dias_prenezcal'   => 'IF(pre_culminada is null, TIMESTAMPDIFF(DAY, fepre, CURDATE()),"")'
                ];

                foreach ($selectColumnPrenez as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalPrenez)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaPrenez[] =  DB::raw($columCalPrenez[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaPrenez[] = substr($columna,$g+1);
                    }
                }


                # 1
                if (!is_null($filtroPersonUnoSgPrenez)){
                    if(array_key_exists($filtroPersonUnoSgPrenez[0], $columCalPrenez)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgPrenez[0] =  DB::raw($columCalPrenez[$filtroPersonUnoSgPrenez[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgPrenez[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgPrenez[0] = substr($filtroPersonUnoSgPrenez[0], $j+1);
                    }   
                }  
                
                # 2
                if (!is_null($filtroPersonDosSgPrenez)) {
                    if(array_key_exists($filtroPersonDosSgPrenez[0], $columCalPrenez)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgPrenez[0] =  DB::raw($columCalPrenez[$filtroPersonDosSgPrenez[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgPrenez[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgPrenez[0] = substr($filtroPersonDosSgPrenez[0], $j+1);
                    }
                }
                    
                # 3
                if (!is_null($filtroPersonTresSgPrenez)) {
                    if(array_key_exists($filtroPersonTresSgPrenez[0], $columCalPrenez)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgPrenez[0] =  DB::raw($columCalPrenez[$filtroPersonTresSgPrenez[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgPrenez[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgPrenez[0] = substr($filtroPersonTresSgPrenez[0], $j+1);
                    }

                }

                $columCalJoinTempPrenez = [
                    'sgtempreprods.nombrepre'  => 'sgtempreprods.nombre',
                ];
                
                foreach ($fromTablaJoinDiag as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalJoinTempPrenez)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                            
                        $columnsTablaJoinTempPre[] =  DB::raw($columCalJoinTempPrenez[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaJoinTempPre[] = substr($columna,$g+1);
                    }
                }

            # End  

            # Campo Partos
                $columCalPartos = [
                    'sgpartos.edadparto'             => 'edad',
                    'sgpartos.partoanterior'         => 'fecup',    
                    'sgpartos.sexoc1'                => 'sexo',
                    'sgpartos.color_pelajec1'        => 'color_pelaje'
                ];

                foreach ($selectColumnPartos as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalPartos)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaParto[] =  DB::raw($columCalPartos[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaParto[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (!is_null($filtroPersonUnoSgPartos)){
                    if(array_key_exists($filtroPersonUnoSgPartos[0], $columCalPartos)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgPartos[0] =  DB::raw($columCalPartos[$filtroPersonUnoSgPartos[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgPartos[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgPartos[0] = substr($filtroPersonUnoSgPartos[0], $j+1);
                    }   
                }  
                
                # 2
                if (!is_null($filtroPersonDosSgPartos)) {
                    if(array_key_exists($filtroPersonDosSgPartos[0], $columCalPartos)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgPartos[0] =  DB::raw($columCalPartos[$filtroPersonDosSgPartos[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgPartos[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgPartos[0] = substr($filtroPersonDosSgPartos[0], $j+1);
                    }
                }
                    
                # 3
                if (!is_null($filtroPersonTresSgPartos)) {
                    if(array_key_exists($filtroPersonTresSgPartos[0], $columCalPartos)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgPartos[0] =  DB::raw($columCalPartos[$filtroPersonTresSgPartos[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgPartos[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgPartos[0] = substr($filtroPersonTresSgPartos[0], $j+1);
                    }

                }

            # End   

            # Campo Abortos
                $columCalAbortos = [
                    'sgabors.fecraborto'            => 'fecr',
                    'sgabors.causaaborto'           => 'causa',
                    'sgabors.diapaborto'            => 'diap',        
                    'sgabors.obseraborto'           => 'obser'
                ];

                foreach ($selectColumnAbortos as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalAbortos)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaAborto[] =  DB::raw($columCalAbortos[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaAborto[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (!is_null($filtroPersonUnoSgAbortos)){
                    if(array_key_exists($filtroPersonUnoSgAbortos[0], $columCalAbortos)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgAbortos[0] =  DB::raw($columCalAbortos[$filtroPersonUnoSgAbortos[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgAbortos[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgAbortos[0] = substr($filtroPersonUnoSgAbortos[0], $j+1);
                    }   
                }  
                
                # 2
                if (!is_null($filtroPersonDosSgAbortos)) {
                    if(array_key_exists($filtroPersonDosSgAbortos[0], $columCalAbortos)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgAbortos[0] =  DB::raw($columCalAbortos[$filtroPersonDosSgAbortos[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgAbortos[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgAbortos[0] = substr($filtroPersonDosSgAbortos[0], $j+1);
                    }
                }
                    
                # 3
                if (!is_null($filtroPersonTresSgAbortos)) {
                    if(array_key_exists($filtroPersonTresSgAbortos[0], $columCalAbortos)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgAbortos[0] =  DB::raw($columCalAbortos[$filtroPersonTresSgAbortos[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgAbortos[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgAbortos[0] = substr($filtroPersonTresSgAbortos[0], $j+1);
                    }
                }    

            # End    

            # Campo Gestacion No Culminada

                $columCalGestacionNC = [
                    'sgpartosncs.fecregistro' => 'fecregistro', 
                    'sgpartosncs.causa'       => 'causa',  
                    'sgpartosncs.diaprenez'   => 'diaprenez',
                    'sgpartosncs.obsergnc'    => 'obsergnc'
                ];

                foreach ($selectColumnGestaNC as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalGestacionNC)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaGnc[] =  DB::raw($columCalGestacionNC[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaGnc[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (!is_null($filtroPersonUnoSgGnc)){
                    if(array_key_exists($filtroPersonUnoSgGnc[0], $columCalGestacionNC)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgGnc[0] =  DB::raw($columCalGestacionNC[$filtroPersonUnoSgGnc[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgGnc[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgGnc[0] = substr($filtroPersonUnoSgGnc[0], $j+1);
                    }   
                }  
                
                # 2
                if (!is_null($filtroPersonDosSgGnc)) {
                    if(array_key_exists($filtroPersonDosSgGnc[0], $columCalGestacionNC)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgGnc[0] =  DB::raw($columCalGestacionNC[$filtroPersonDosSgGnc[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgGnc[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgGnc[0] = substr($filtroPersonDosSgGnc[0], $j+1);
                    }
                }
                    
                # 3
                if (!is_null($filtroPersonTresSgGnc)) {
                    if(array_key_exists($filtroPersonTresSgGnc[0], $columCalGestacionNC)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgGnc[0] =  DB::raw($columCalGestacionNC[$filtroPersonTresSgGnc[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgGnc[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgGnc[0] = substr($filtroPersonTresSgGnc[0], $j+1);
                    }
                }  

            # End 

            # Campo Monta 
                $columCalMonta = [
                    'sgmontas.fecreg'  => 'fecreg',
                    'sgmontas.finim'   => 'finim' ,
                    'sgmontas.ffinm'   => 'ffinm',
                    'sgmontas.idtipoentrante'     => 'nomenclatura', 
                    'sgmontas.tipologia_salida'     => 'tipologia_salida',
                    'sglotemontas.nombre_lote'      => 'nombre_lote',
                    
                    'sgtempreprods.nombremonta'     => 'nombre',
                    'sgtempreprods.fecini'          => 'fecini',
                    'sgtempreprods.fecfin'          => 'fecfin',
                    'sgtempreprods.fecdefcierre'    => 'fecdefcierre'   
                ];
    
                
                foreach ($selectColumnMonta as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalMonta)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaMonta[] =  DB::raw($columCalMonta[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaMonta[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (!is_null($filtroPersonUnoSgMontas)){
                    if(array_key_exists($filtroPersonUnoSgMontas[0], $columCalMonta)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgMontas[0] =  DB::raw($columCalMonta[$filtroPersonUnoSgMontas[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgMontas[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgMontas[0] = substr($filtroPersonUnoSgMontas[0], $j+1);
                    }   
                }  
                
                # 2
                if (!is_null($filtroPersonDosSgMontas)) {
                    if(array_key_exists($filtroPersonDosSgMontas[0], $columCalMonta)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgMontas[0] =  DB::raw($columCalMonta[$filtroPersonDosSgMontas[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgMontas[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgMontas[0] = substr($filtroPersonDosSgMontas[0], $j+1);
                    }
                }
                    
                # 3
                if (!is_null($filtroPersonTresSgMontas)) {
                    if(array_key_exists($filtroPersonTresSgMontas[0], $columCalMonta)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgMontas[0] =  DB::raw($columCalMonta[$filtroPersonTresSgMontas[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgMontas[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgMontas[0] = substr($filtroPersonTresSgMontas[0], $j+1);
                    }
                }  

                $columCalLoteMonta = [
                      'sglotemontas.nombre_lote' =>   'sglotemontas.nombre_lote'
                ];
                
                foreach ($fromTablaJoiMonta_Lote as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalLoteMonta)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                            
                        $columnsTablaJoinLoteMonta[] =  DB::raw($columCalLoteMonta[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaJoinLoteMonta[] = substr($columna,$g+1);
                    }
                }
                
                
                $columCalTipoMonta = [
                    'sgtipologias.nomenclatura' => 'sgtipologias.nomenclatura'
                ];
              

                foreach ($fromTablaJoiMonta_Tipo as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalTipoMonta)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                            
                        $columnsTablaJoinTipoMonta[] =  DB::raw($columCalTipoMonta[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaJoinTipoMonta[] = substr($columna,$g+1);
                    }
                }
                

                $columCalTempMonta = [
                    'sgtempreprods.nombremonta'     => 'sgtempreprods.nombremonta', 
                    'sgtempreprods.fecini'          => 'sgtempreprods.fecini',
                    'sgtempreprods.fecfin'          => 'sgtempreprods.fecfin',
                    'sgtempreprods.fecdefcierre'    => 'sgtempreprods.fecdefcierre'
                ];
                
                foreach ($fromTablaJoiMonta_Temp as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalTempMonta)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                            
                        $columnsTablaJoinTempMonta[] =  DB::raw($columCalTempMonta[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaJoinTempMonta[] = substr($columna,$g+1);
                    }
                }

            # End 


            # Campo Inventario
            
                $columCalInv = [
                    'detalle_trabajo_campos.palpadortc'     => 'resp',
                    'detalle_trabajo_campos.diagnostico_statustc'=>'diagnostico_status',
                    'trabajocampos.nombre'                  => 'nombre',    
                    'trabajocampos.fi'                      => 'fi',
                    'trabajocampos.ff'                      => 'ff',    
                    'trabajocampos.nota'                    => 'nota',
                    'trabajocampos.obs_lote'                => 'obs_lote',
                    'trabajocampos.obs_general'             => 'obs_general'
                ];

                foreach ($selectColumnTrabCampo as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalInv)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaInv[] =  DB::raw($columCalInv[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaInv[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (!is_null($filtroPersonUnoSgTc)){
                    if(array_key_exists($filtroPersonUnoSgTc[0], $columCalInv)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgTc[0] =  DB::raw($columCalInv[$filtroPersonUnoSgTc[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgTc[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgTc[0] = substr($filtroPersonUnoSgTc[0], $j+1);
                    }   
                }  
                
                # 2
                if (!is_null($filtroPersonDosSgTc)) {
                    if(array_key_exists($filtroPersonDosSgTc[0], $columCalInv)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgTc[0] =  DB::raw($columCalInv[$filtroPersonDosSgTc[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgTc[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgTc[0] = substr($filtroPersonDosSgTc[0], $j+1);
                    }
                }
                    
                # 3
                if (!is_null($filtroPersonTresSgTc)) {
                    if(array_key_exists($filtroPersonTresSgTc[0], $columCalInv)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgTc[0] =  DB::raw($columCalInv[$filtroPersonTresSgTc[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgTc[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgTc[0] = substr($filtroPersonTresSgTc[0], $j+1);
                    }
                }


                $columCalTC = [
                    'trabajocampos.nombre'  => 'trabajocampos.nombre',
                    'trabajocampos.fi'      => 'trabajocampos.fi',
                    'trabajocampos.ff'      => 'trabajocampos.ff',
                    'trabajocampos.nota'    => 'trabajocampos.nota',
                    'trabajocampos.obs_lote'     => 'trabajocampos.obs_lote',
                    'trabajocampos.obs_general'  => 'trabajocampos.obs_general'
                ];
    
                
                foreach ($fromTablaJoinTrabCampo_Temp as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalTC)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaJoinTC[] =  DB::raw($columCalTC[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaJoinTC[] = substr($columna,$g+1);
                    }
                }
            # End 

            # Campo Produccion
                
                $columCalProd = [
                    'sglecas.diaentrepesaje'        => 'difdia',  
                    'sg_potreros.potrero'           => 'nombre',
                    'sglotes.nombre_lote'           => 'nombre_lote'
                ];

                foreach ($selectColumnLeca as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalProd)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaProd[] =  DB::raw($columCalProd[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaProd[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (!is_null($filtroPersonUnoSgLecas)){
                    if(array_key_exists($filtroPersonUnoSgLecas[0], $columCalProd)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgLecas[0] =  DB::raw($columCalProd[$filtroPersonUnoSgLecas[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgLecas[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgLecas[0] = substr($filtroPersonUnoSgLecas[0], $j+1);
                    }   
                }  
                
                # 2
                if (!is_null($filtroPersonDosSgLecas)) {
                    if(array_key_exists($filtroPersonDosSgLecas[0], $columCalProd)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgLecas[0] =  DB::raw($columCalProd[$filtroPersonDosSgLecas[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgLecas[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgLecas[0] = substr($filtroPersonDosSgLecas[0], $j+1);
                    }
                }
                    
                # 3
                if (!is_null($filtroPersonTresSgLecas)) {
                    if(array_key_exists($filtroPersonTresSgLecas[0], $columCalProd)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgLecas[0] =  DB::raw($columCalProd[$filtroPersonTresSgLecas[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgLecas[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgLecas[0] = substr($filtroPersonTresSgLecas[0], $j+1);
                    }
                }

                $columCalPotrero = [
                   
                    'sg_potreros.potrero'  => 'sg_potreros.nombre'
                  
                ];

                foreach ($fromTablaJoinPotrero_Prod as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalPotrero)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaJoinPotrero[] =  DB::raw($columCalPotrero[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaJoinPotrero[] = substr($columna,$g+1);
                    }
                }

                $columCalLoteProd = [
                   
                   'sglotes.nombre_lote'   => 'sglotes.nombre_lote' 
                  
                ];

                foreach ($fromTablaJoinLote_Prod as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalLoteProd)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaJoinLoteProd[] =  DB::raw($columCalLoteProd[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaJoinLoteProd[] = substr($columna,$g+1);
                    }
                }



            # End    
        }

        
        # -> CONSULTAS <- #
        
        if(isset($viewTipo)){ 
           
            # TABLA PRINCIPAL
            # Comenzamos con los Query para cada Tabla
            if(count($selectColumnTp)>0) {
                $queryTp = DB::table('sganims')
                            # Campos seleccionados
                            #->select($selectColumnTp)

                            # Colocamos los Join que son fijos
                            ->leftjoin('sgrazas', 'sgrazas.idraza', '=', 'sganims.idraza')
                            ->leftjoin('sgtipologias', 'sgtipologias.id_tipologia', '=', 'sganims.id_tipologia')
                            ->leftjoin('sgcondicioncorporals', 'sgcondicioncorporals.id_condicion', '=', 'sganims.id_condicion');
                           
                            # Filtro WhereIn
                            if(!is_null($whereInString)){
                              
                                foreach ($arrwhereInString as $columna) {                                         
                                    $z = strpos($columna,':');
                                    $columnaWhereIn       = substr($columna, 0,$z);
                                    $columnaWhereInValue  = explode(',',substr($columna,$z+1));
                                    $queryTp->whereIn($columnaWhereIn,$columnaWhereInValue);
                                }

                            } 

                            $queryTp->select($columnsTablaPrincipal);
                            # Obtenemos los id. 
                            $queryTp->selectRaw('id as id_serie');

                            # FILTROS PERSONALIZADOS
                           
                            # Filtro 1                                
                            if(!is_null($filtroPersonUnoTp)) {

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonUnoTp[0]=="sganims.sexo") {
                                    if ($filtroPersonUnoTp[2]=="H" || $filtroPersonUnoTp[2]=="h") {
                                        $filtroPersonUnoTp[2]=0;
                                    } else {
                                        $filtroPersonUnoTp[2]=1;
                                    }
                                }
                                $queryTp->where($filtroPersonUnoTp[0],$filtroPersonUnoTp[1],$filtroPersonUnoTp[2]);
                            } 

                            # Filtro 2

                            if(!is_null($filtroPersonDosTp)) {

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonDosTp[0]=="sganims.sexo") {
                                    if ($filtroPersonDosTp[2]=="H" || $filtroPersonDosTp[2]=="h") {
                                        $filtroPersonDosTp[2]=0;
                                    } else {
                                        $filtroPersonDosTp[2]=1;
                                    }
                                }
                                $queryTp->where($filtroPersonDosTp[0],$filtroPersonDosTp[1],$filtroPersonDosTp[2]);
                            } 

                            # Filtro 3
                            if(!is_null($filtroPersonTresTp)) {

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonTresTp[0]=="sganims.sexo") {
                                    if ($filtroPersonTresTp[2]=="H" || $filtroPersonTresTp[2]=="h") {
                                        $filtroPersonTresTp[2]=0;
                                    } else {
                                        $filtroPersonTresTp[2]=1;
                                    }
                                }
                                $queryTp->where($filtroPersonTresTp[0],$filtroPersonTresTp[1],$filtroPersonTresTp[2]);
                            } 

                            # Where Fijos y Ordenamiento para la tabla principal
                            $queryTp->where([
                                            ['sganims.id_finca','=',$id_finca],
                                            ])
                                  ->orderBy('sganims.serie')  
                                  ->orderBy($orderByColumn, $orderByType);

                $tablaPrincipal = $queryTp->get(); 
        
                # Obtenemos los id de la Tabla Principal
                $idSeries = $tablaPrincipal->pluck('id_serie');

            }

            # GANADERIA

            # sgtransferencias
            if(count($selectColumnTrans)>0){
                   
                $queryTrans = DB::table('sgtransferencias') 
                            #->select($columnsTablaTrans)
                            ->fromSub(function ($qTrans) use ($ordenDirection) {
                                $qTrans->from('sgtransferencias', 't')
                                    ->select('t.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY t.id_serie ORDER BY t.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            ->where('sub.rn', $operador, $limit);
                            
                            $queryTrans->select($columnsTablaTrans);

                            # Obtenemos los id. 
                            $queryTrans->selectRaw('id_serie,created_at');

                            ($idSeries==null) ? "":$queryTrans->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(!is_null($filtroPersonUnoTrans)){
                                $queryTrans->where($filtroPersonUnoTrans[0],$filtroPersonUnoTrans[1],$filtroPersonUnoTrans[2]);
                            } 

                            # Filtro 2
                            if(!is_null($filtroPersonDosTrans)){
                                $queryTrans->where($filtroPersonDosTrans[0],$filtroPersonDosTrans[1],$filtroPersonDosTrans[2]);
                            } 

                            # Filtro 3
                            if(!is_null($filtroPersonTresTrans)){
                                $queryTrans->where($filtroPersonTresTrans[0],$filtroPersonTresTrans[1],$filtroPersonTresTrans[2]);
                            } 

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                # Resultados
                $tablaTransf = $queryTrans->get(); 
            }

            # sghsalida
            if(count($selectColumnSalida)>0){
                $querySalid = DB::table('sghsals') 
                            #->select($selectColumnSalida)
                            ->fromSub(function ($qSalidad) use ($ordenDirection) {
                                $qSalidad->from('sghsals', 's')
                                    ->select('s.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY s.id_serie ORDER BY s.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            ->where('sub.rn', $operador, $limit);
                            
                            $querySalid->select($columnsTablaSalida);

                            # Obtenemos los id. 
                            $querySalid->selectRaw('id_serie,created_at');

                            ($idSeries==null) ? "":$querySalid->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados


                            # Filtro 1
                            if(!is_null($filtroPersonUnoSal)){

                                $querySalid->where($filtroPersonUnoSal[0],$filtroPersonUnoSal[1],$filtroPersonUnoSal[2]);
                            } 

                            # Filtro 2
                            if(!is_null($filtroPersonDosSal)){

                                $querySalid->where($filtroPersonDosSal[0],$filtroPersonDosSal[1],$filtroPersonDosSal[2]);
                            } 

                            # Filtro 3
                            if(!is_null($filtroPersonTresSal)){

                                $querySalid->where($filtroPersonTresSal[0],$filtroPersonTresSal[1],$filtroPersonTresSal[2]);
                            } 


                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                # Resultados
                $tablaSalida = $querySalid->get(); 
            }


            # sgpesos
            if(count($selectColumnPesos)>0){
                $queryPesos = DB::table('sgpesos') 
                            #->select($selectColumnPesos)
                            ->fromSub(function ($qPesos) use ($ordenDirection) {
                                $qPesos->from('sgpesos', 'p')
                                    ->select('p.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY p.id_serie ORDER BY p.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            ->where('sub.rn', $operador, $limit);
                            $queryPesos->select($columnsTablaPesos);
                            # Obtenemos los id. 
                            $queryPesos->selectRaw('id_serie,created_at');

                            ($idSeries==null) ? "":$queryPesos->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            # Filtro 1



                            if(!is_null($filtroPersonUnoPesos)){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonUnoPesos[0]=="sgpesos.destetado") {
                                    if ($filtroPersonUnoPesos[2]=="NO" || $filtroPersonUnoPesos[2]=="No") {
                                        $filtroPersonUnoPesos[2]=0;
                                    } else {
                                        $filtroPersonUnoPesos[2]=1;
                                    }
                                }

                                $queryPesos->where($filtroPersonUnoPesos[0],$filtroPersonUnoPesos[1],$filtroPersonUnoPesos[2]);
                            } 

                            # Filtro 2
                            if(!is_null($filtroPersonDosPesos)){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonDosPesos[0]=="sgpesos.destetado") {
                                    if ($filtroPersonDosPesos[2]=="NO" || $filtroPersonDosPesos[2]=="No") {
                                        $filtroPersonDosPesos[2]=0;
                                    } else {
                                        $filtroPersonDosPesos[2]=1;
                                    }
                                }



                                $queryPesos->where($filtroPersonDosPesos[0],$filtroPersonDosPesos[1],$filtroPersonDosPesos[2]);
                            } 

                            # Filtro 3
                            if(!is_null($filtroPersonTresPesos)){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonTresPesos[0]=="sgpesos.destetado") {
                                    if ($filtroPersonTresPesos[2]=="NO" || $filtroPersonTresPesos[2]=="No") {
                                        $filtroPersonTresPesos[2]=0;
                                    } else {
                                        $filtroPersonTresPesos[2]=1;
                                    }
                                }

                                $queryPesos->where($filtroPersonTresPesos[0],$filtroPersonTresPesos[1],$filtroPersonTresPesos[2]);
                            } 

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                # Resultados
                $tablaPesos = $queryPesos->get(); 
            }
            
            # sgpajus
            if(count($selectColumnPaju)>0){
                $queryPaju = DB::table('sgpajus')
                        
                        #->select($selectColumnPaju);
                        ->select($columnsTablaPajuela);
                        $queryPaju->selectRaw('serie');

                        # Aca colocaremos los filtros personalizados
                        # Filtro 1
                        if(!is_null($filtroPersonUnoPaju)){

                            # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                            if ($filtroPersonUnoPaju[0]=="sgpajus.sexada") {
                                if ($filtroPersonUnoPaju[2]=="NO" || $filtroPersonUnoPaju[2]=="No") {
                                    $filtroPersonUnoPaju[2]=0;
                                } else {
                                    $filtroPersonUnoPaju[2]=1;
                                }
                            }


                            $queryPaju->where($filtroPersonUnoPaju[0],$filtroPersonUnoPaju[1],$filtroPersonUnoPaju[2]);
                        } 

                        # Filtro 2
                        if(!is_null($filtroPersonDosPaju)){
                            
                            # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                            if ($filtroPersonDosPaju[0]=="sgpajus.sexada") {
                                if ($filtroPersonDosPaju[2]=="NO" || $filtroPersonDosPaju[2]=="No") {
                                    $filtroPersonDosPaju[2]=0;
                                } else {
                                    $filtroPersonDosPaju[2]=1;
                                }
                            }

                            $queryPaju->where($filtroPersonDosPaju[0],$filtroPersonDosPaju[1],$filtroPersonDosPaju[2]);
                        } 

                        # Filtro 3
                        if(!is_null($filtroPersonTresPaju)){

                            # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                            if ($filtroPersonTresPaju[0]=="sgpajus.sexada") {
                                if ($filtroPersonTresPaju[2]=="NO" || $filtroPersonTresPaju[2]=="No") {
                                    $filtroPersonTresPaju[2]=0;
                                } else {
                                    $filtroPersonTresPaju[2]=1;
                                }
                            }

                            $queryPaju->where($filtroPersonTresPaju[0],$filtroPersonTresPaju[1],$filtroPersonTresPaju[2]);
                        } 


                        $queryPaju->where([
                                          ['id_finca','=',$id_finca],
                                          ])
                                ->orderBy('serie','ASC');  
                              #->orderBy($orderByColumn,$orderByType);

                $tablaPajuela = $queryPaju->get(); 
                
                # Obtenemos los codigo de pajuela como tabla principal de pajuela
                $pajuSeries =  $tablaPajuela->pluck('serie'); 

            }
            
            # Entrada Pajuela
            if(count($selectColumnEntradaPaju)>0){
                $queryEntPaju = DB::table('entrada_pajuelas') 
                           # ->select($selectColumnEntradaPaju)
                            ->fromSub(function ($qEntPaju) use ($ordenDirection) {
                                $qEntPaju->from('entrada_pajuelas', 'e')
                                    ->select('e.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY e.serie ORDER BY e.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            ->where('sub.rn', $operador, $limit);
                            
                            $queryEntPaju->select($columnsTablaEntradaPajuela);

                            # Obtenemos el codigo paju. 
                            $queryEntPaju->selectRaw('serie,created_at');


                            ($pajuSeries==null) ? "":$queryEntPaju->whereIn('serie',$pajuSeries);
                            # Aca colocaremos los filtros personalizados
                            
                            # Aca colocaremos los filtros personalizados
                            # Filtro 1
                            if(!is_null($filtroPersonUnoEntPaju)){

                                $queryEntPaju->where($filtroPersonUnoEntPaju[0],$filtroPersonUnoEntPaju[1],$filtroPersonUnoEntPaju[2]);
                            } 

                            # Filtro 2
                            if(!is_null($filtroPersonDosEntPaju)){

                                $queryEntPaju->where($filtroPersonDosEntPaju[0],$filtroPersonDosEntPaju[1],$filtroPersonDosEntPaju[2]);
                            } 

                            # Filtro 3
                            if(!is_null($filtroPersonTresEntPaju)){

                                $queryEntPaju->where($filtroPersonTresEntPaju[0],$filtroPersonTresEntPaju[1],$filtroPersonTresEntPaju[2]);
                            } 

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                # Resultados
                $tablaEntPaju = $queryEntPaju->get(); 
            }

            # Salida de Pajuelas
            if(count($selectColumnSalidaPaju)>0){
                # sgHistorial Salida Paju
                $querySalPaju = DB::table('sghistsalidapajus') 
                            #->select($selectColumnSalidaPaju)
                            ->fromSub(function ($qSalPaj) use ($ordenDirection) {
                                $qSalPaj->from('sghistsalidapajus', 's')
                                    ->select('s.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY s.serie ORDER BY s.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            ->where('sub.rn', $operador, $limit);
                            
                            $querySalPaju->select($columnsTablaSalidaPajuela);
                            # Obtenemos el codigo paju. 
                            $querySalPaju->selectRaw('serie,created_at');

                            ($pajuSeries==null) ? "":$querySalPaju->whereIn('serie',$pajuSeries);

                            # Aca colocaremos los filtros personalizados
                            # Filtro 1
                            if(!is_null($filtroPersonUnoSalPaju)){

                                $querySalPaju->where($filtroPersonUnoSalPaju[0],$filtroPersonUnoSalPaju[1],$filtroPersonUnoSalPaju[2]);
                            } 

                            # Filtro 2
                            if(!is_null($filtroPersonDosSalPaju)){

                                $querySalPaju->where($filtroPersonDosSalPaju[0],$filtroPersonDosSalPaju[1],$filtroPersonDosSalPaju[2]);
                            } 

                            # Filtro 3
                            if(!is_null($filtroPersonTresSalPaju)){

                                $querySalPaju->where($filtroPersonTresSalPaju[0],$filtroPersonTresSalPaju[1],$filtroPersonTresSalPaju[2]);
                            } 

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                # Resultados
                $tablaSalPaju = $querySalPaju->get();

            }

            # Traslado de pajuela
            if(count($selectColumnTraslPaju)>0){
                # Traslado Pajuela
                $queryTraslPaju = DB::table('traslado_pajus') 
                            #->select($selectColumnTraslPaju)
                            ->fromSub(function ($qTrasPaj) use ($ordenDirection) {
                                $qTrasPaj->from('traslado_pajus', 't')
                                    ->select('t.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY t.serie ORDER BY t.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            ->where('sub.rn', $operador, $limit);

                            $queryTraslPaju->select($columnsTablaSalidaPajuela);
                            
                            # Obtenemos el codigo de la pajuela
                            $queryTraslPaju->selectRaw('serie, created_at');

                            ($pajuSeries==null) ? "":$queryTraslPaju->whereIn('serie',$pajuSeries);

                            # Aca colocaremos los filtros personalizados

                            # Filtro 1
                            if(!is_null($filtroPersonUnoTraslPaju)){

                                $queryTraslPaju->where($filtroPersonUnoTraslPaju[0],$filtroPersonUnoTraslPaju[1],$filtroPersonUnoTraslPaju[2]);
                            } 

                            # Filtro 2
                            if(!is_null($filtroPersonDosTraslPaju)){

                                $queryTraslPaju->where($filtroPersonDosTraslPaju[0],$filtroPersonDosTraslPaju[1],$filtroPersonDosTraslPaju[2]);
                            } 

                            # Filtro 3
                            if(!is_null($filtroPersonTresTraslPaju)){

                                $queryTraslPaju->where($filtroPersonTresTraslPaju[0],$filtroPersonTresTraslPaju[1],$filtroPersonTresTraslPaju[2]);
                            } 


                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                # Resultados
                $tablaTraslPaju = $queryTraslPaju->get();
            }     

            
            # REPRODUCTIVA
           

            # sgpalps
            if(count($selectColumnPalps)>0){
                # Convertimos el array en cadena
                $stringfromTablaJoinDiag = implode(',',$columnsTablaJoinDiag);
            
                $queryPalps = DB::table('sgpalps') 
                            #->select($columnsTablaPalps)
                            ->fromSub(function ($qPalps) use ($ordenDirection) {
                                $qPalps->from('sgpalps', 'p')
                                    ->select('p.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY p.id_serie ORDER BY p.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            # Los Join forman parte de la subconsulta
                            ->leftjoin('sgdiagnosticpalpaciones','sub.id_diagnostico','=','sgdiagnosticpalpaciones.id_diagnostico')
                            ->where('sub.rn', $operador, $limit);
                            
                            $queryPalps->select($columnsTablaPalps);

                            # Obtenemos el id_serie
                            if (count($fromTablaJoinDiag)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryPalps->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinDiag);
                            }else{
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryPalps->selectRaw('sub.id_serie, sub.created_at');
                            }

                            ($idSeries==null) ? "":$queryPalps->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(!is_null($filtroPersonUnoSgPalps)){

                                $queryPalps->where($filtroPersonUnoSgPalps[0],$filtroPersonUnoSgPalps[1],$filtroPersonUnoSgPalps[2]);
                            } 

                            # Filtro 2
                            if(!is_null($filtroPersonDosSgPalps)){

                                $queryPalps->where($filtroPersonDosSgPalps[0],$filtroPersonDosSgPalps[1],$filtroPersonDosSgPalps[2]);
                            } 

                            # Filtro 3
                            if(!is_null($filtroPersonTresSgPalps)){

                                $queryPalps->where($filtroPersonTresSgPalps[0],$filtroPersonTresSgPalps[1],$filtroPersonTresSgPalps[2]);
                            } 

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                     
                # Resultados
                $tablaPalps = $queryPalps->get();
            }    
            
        
            # sgcelos
            if(count($selectColumnCelos)>0){
                $queryCelos = DB::table('sgcelos') 
                            #->select($selectColumnCelos)
                            ->fromSub(function ($qTrans) use ($ordenDirection) {
                                $qTrans->from('sgcelos', 'c')
                                    ->select('c.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY c.id_serie ORDER BY c.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            ->where('sub.rn', $operador, $limit);

                            $queryCelos->select($columnsTablaCelos);
                            
                            # Obtenemos los id. 
                            $queryCelos->selectRaw('id_serie,created_at');

                            

                            ($idSeries==null) ? "":$queryCelos->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(!is_null($filtroPersonUnoSgCelos)){

                                $queryCelos->where($filtroPersonUnoSgCelos[0],$filtroPersonUnoSgCelos[1],$filtroPersonUnoSgCelos[2]);
                            } 

                            # Filtro 2
                            if(!is_null($filtroPersonDosSgCelos)){

                                $queryCelos->where($filtroPersonDosSgCelos[0],$filtroPersonDosSgCelos[1],$filtroPersonDosSgCelos[2]);
                            } 

                            # Filtro 3
                            if(!is_null($filtroPersonTresSgCelos)){

                                $queryCelos->where($filtroPersonTresSgCelos[0],$filtroPersonTresSgCelos[1],$filtroPersonTresSgCelos[2]);
                            } 

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                # Resultados
                $tablaCelos = $queryCelos->get(); 
            }
              
            # sgservs
            if(count($selectColumnServs)>0){
                # Convertimos el array en cadena
                $stringfromTablaJoinServ_Tipo = implode(',',$fromTablaJoinServ_Tipo);
                $stringfromTablaJoinServ_Temp = implode(',',$fromTablaJoinServ_Temp);

                #$stringfromTablaJoinTp= implode(',',$fromTablaJoinTp);
               
                $queryServs = DB::table('sgservs') 
                            #->select($selectColumnServs)
                            ->fromSub(function ($qServs) use ($ordenDirection) {
                                $qServs->from('sgservs', 's')
                                    ->select('s.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY s.id_serie ORDER BY s.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            # Los Join forman parte de la subconsulta
                           # ->join('sgtipologias','sub.id_tipologia','=','sgtipologias.id_tipologia')
                            ->leftjoin('sgtempreprods','sub.tempid','=','sgtempreprods.id')
                            #->join('sganims','sub.id_serie','=','sganims.id')
                            ->where('sub.rn', $operador, $limit);

                            $queryServs->select($columnsTablaServs);
                            
                            #$queryServs->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinTp);

                            if (count($fromTablaJoinServ_Tipo)>0 && !count($fromTablaJoinServ_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryServs->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinServ_Tipo);
                            }

                            if (!count($fromTablaJoinServ_Tipo)>0 && count($fromTablaJoinServ_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryServs->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinServ_Temp);
                            }

                            if (count($fromTablaJoinServ_Tipo)>0 && count($fromTablaJoinServ_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryServs->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinServ_Tipo.', '.$stringfromTablaJoinServ_Temp);
                            }

                            if (!count($fromTablaJoinServ_Tipo)>0 && !count($fromTablaJoinServ_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryServs->selectRaw('sub.id_serie, sub.created_at');
                            }

                            ($idSeries==null) ? "":$queryServs->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(!is_null($filtroPersonUnoSgservs)){

                                $queryServs->where($filtroPersonUnoSgservs[0],$filtroPersonUnoSgservs[1],$filtroPersonUnoSgservs[2]);
                            } 

                            # Filtro 2
                            if(!is_null($filtroPersonDosSgservs)){

                                $queryServs->where($filtroPersonDosSgservs[0],$filtroPersonDosSgservs[1],$filtroPersonDosSgservs[2]);
                            } 

                            # Filtro 3
                            if(!is_null($filtroPersonTresSgservs)){

                                $queryServs->where($filtroPersonTresSgservs[0],$filtroPersonTresSgservs[1],$filtroPersonTresSgservs[2]);
                            } 
                     
                # Resultados
                $tablaServs = $queryServs->get(); #->groupBy('id_serie');
            }

            # prenez
            if(count($selectColumnPrenez)>0){
                # Convertimos el array en cadena
                $stringfromTablaJoinPrenez_Temp = implode(',',$columnsTablaJoinTempPre);
        
                $queryPrenez = DB::table('sgprenhez_historicos') 
                           # ->select($selectColumnPrenez)
                            ->fromSub(function ($qPrenez) use ($ordenDirection) {
                                $qPrenez->from('sgprenhez_historicos', 'p')
                                    ->select('p.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY p.id_serie ORDER BY p.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            # Los Join forman parte de la subconsulta
                            ->leftjoin('sgtempreprods','sub.tempid','=','sgtempreprods.id')
                            ->where('sub.rn', $operador, $limit);
                            
                            $queryPrenez->select($columnsTablaPrenez);
                            
                            if (count($fromTablaJoinPrenez_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryPrenez->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinPrenez_Temp);
                            }else{
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryPrenez->selectRaw('sub.id_serie, sub.created_at');
                            }
                            

                            ($idSeries==null) ? "":$queryPrenez->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            # Filtro 1
                            if(!is_null($filtroPersonUnoSgPrenez)){

                                $queryPrenez->where($filtroPersonUnoSgPrenez[0],$filtroPersonUnoSgPrenez[1],$filtroPersonUnoSgPrenez[2]);
                            } 

                            # Filtro 2
                            if(!is_null($filtroPersonDosSgPrenez)){

                                $queryPrenez->where($filtroPersonDosSgPrenez[0],$filtroPersonDosSgPrenez[1],$filtroPersonDosSgPrenez[2]);
                            } 

                            # Filtro 3
                            if(!is_null($filtroPersonTresSgPrenez)){

                                $queryPrenez->where($filtroPersonTresSgPrenez[0],$filtroPersonTresSgPrenez[1],$filtroPersonTresSgPrenez[2]);
                            }


                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);
                     
                # Resultados
                $tablaPrenez = $queryPrenez->get();
            }

            # sgpartos
            if(count($selectColumnPartos)>0){
                # Convertimos el array en cadena
                $stringfromTablaJoinPartos_Temp = implode(',',$fromTablaJoinPartos_Temp);
                $stringfromTablaJoinTp= implode(',',array_unique($fromTablaJoinTp));
                
                $queryPartos = DB::table('sgpartos') 
                            #->select($selectColumnPartos)
                            ->fromSub(function ($qPartos) use ($ordenDirection) {
                                $qPartos->from('sgpartos', 'pa')
                                    ->select('pa.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY pa.id_serie ORDER BY pa.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            # Los Join forman parte de la subconsulta
                            ->leftjoin('sgtempreprods','sub.tempid','=','sgtempreprods.id')
                            #->join('sganims','sub.id_serie','=','sganims.id')
                            ->where('sub.rn', $operador, $limit);
                            
                            $queryPartos->select($columnsTablaParto);

                            #$queryPartos->selectRaw('sub.id_serie, sub.created_at, sganims.sexo, '.$stringfromTablaJoinTp);

                            if (count($fromTablaJoinPrenez_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryPartos->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinPartos_Temp);
                            }else{
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryPartos->selectRaw('sub.id_serie, sub.created_at');
                            }


                            ($idSeries==null) ? "":$queryPartos->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(!is_null($filtroPersonUnoSgPartos)){
                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonUnoSgPartos[0]=="sgpartos.sexoc1") {
                                    if ($filtroPersonUnoSgPartos[2]=="H" || $filtroPersonUnoSgPartos[2]=="h") {
                                        $filtroPersonUnoSgPartos[2]=0;
                                    } else {
                                        $filtroPersonUnoSgPartos[2]=1;
                                    }
                                }

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonUnoSgPartos[0]=="sgpartos.sexo1") {
                                    if ($filtroPersonUnoSgPartos[2]=="H" || $filtroPersonUnoSgPartos[2]=="h") {
                                        $filtroPersonUnoSgPartos[2]=0;
                                    } else {
                                        $filtroPersonUnoSgPartos[2]=1;
                                    }
                                }

                                $queryPartos->where($filtroPersonUnoSgPartos[0],$filtroPersonUnoSgPartos[1],$filtroPersonUnoSgPartos[2]);
                            } 

                            # Filtro 2
                            if(!is_null($filtroPersonDosSgPartos)){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonDosSgPartos[0]=="sgpartos.sexoc1") {
                                    if ($filtroPersonDosSgPartos[2]=="H" || $filtroPersonDosSgPartos[2]=="h") {
                                        $filtroPersonDosSgPartos[2]=0;
                                    } else {
                                        $filtroPersonDosSgPartos[2]=1;
                                    }
                                }

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonDosSgPartos[0]=="sgpartos.sexo1") {
                                    if ($filtroPersonDosSgPartos[2]=="H" || $filtroPersonDosSgPartos[2]=="h") {
                                        $filtroPersonDosSgPartos[2]=0;
                                    } else {
                                        $filtroPersonDosSgPartos[2]=1;
                                    }
                                }

                                $queryPartos->where($filtroPersonDosSgPartos[0],$filtroPersonDosSgPartos[1],$filtroPersonDosSgPartos[2]);
                            } 

                            # Filtro 3
                            if(!is_null($filtroPersonTresSgPartos)){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonTresSgPartos[0]=="sgpartos.sexoc1") {
                                    if ($filtroPersonTresSgPartos[2]=="H" || $filtroPersonTresSgPartos[2]=="h") {
                                        $filtroPersonTresSgPartos[2]=0;
                                    } else {
                                        $filtroPersonTresSgPartos[2]=1;
                                    }
                                }

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonTresSgPartos[0]=="sgpartos.sexo1") {
                                    if ($filtroPersonTresSgPartos[2]=="H" || $filtroPersonTresSgPartos[2]=="h") {
                                        $filtroPersonTresSgPartos[2]=0;
                                    } else {
                                        $filtroPersonTresSgPartos[2]=1;
                                    }
                                }

                                $queryPartos->where($filtroPersonTresSgPartos[0],$filtroPersonTresSgPartos[1],$filtroPersonTresSgPartos[2]);
                            }


                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);
                     
                # Resultados
                $tablaPartos = $queryPartos->get();
            }

            
            # sgabort
            if(count($selectColumnAbortos)>0){
                # Convertimos el array en cadena
                $stringfromTablaJoinAbort_Temp = implode(',',$fromTablaJoinAbortos_Temp);

                $queryAbort = DB::table('sgabors') 
                           # ->select($selectColumnAbortos)
                            ->fromSub(function ($qAbrtos) use ($ordenDirection) {
                                $qAbrtos->from('sgabors', 'a')
                                    ->select('a.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY a.id_serie ORDER BY a.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            # Los Join forman parte de la subconsulta
                            ->leftjoin('sgtempreprods','sub.tempid','=','sgtempreprods.id')
                            ->where('sub.rn', $operador, $limit);
                            $queryAbort->select($columnsTablaAborto);

                           if (count($fromTablaJoinAbortos_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryAbort->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinAbort_Temp);
                            }else{
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryAbort->selectRaw('sub.id_serie, sub.created_at');
                            }


                            ($idSeries==null) ? "":$queryAbort->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(!is_null($filtroPersonUnoSgAbortos)){

                                $queryAbort->where($filtroPersonUnoSgAbortos[0],$filtroPersonUnoSgAbortos[1],$filtroPersonUnoSgAbortos[2]);
                            } 

                            # Filtro 2
                            if(!is_null($filtroPersonDosSgAbortos)){

                                $queryAbort->where($filtroPersonDosSgAbortos[0],$filtroPersonDosSgAbortos[1],$filtroPersonDosSgAbortos[2]);
                            } 

                            # Filtro 3
                            if(!is_null($filtroPersonTresSgAbortos)){

                                $queryAbort->where($filtroPersonTresSgAbortos[0],$filtroPersonTresSgAbortos[1],$filtroPersonTresSgAbortos[2]);
                            }

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);
                     
                # Resultados
                $tablaAbortos = $queryAbort->get();
            }

            # sgNC
            if(count($selectColumnGestaNC)>0){
                # Convertimos el array en cadena
                $stringfromTablaJoinGestaNC_Temp = implode(',',$fromTablaJoinGestaNC_Temp);

                $queryGNC = DB::table('sgpartosncs') 
                            #->select($selectColumnGestaNC)
                            ->fromSub(function ($qGnc) use ($ordenDirection) {
                                $qGnc->from('sgpartosncs', 'g')
                                    ->select('g.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY g.id_serie ORDER BY g.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            # Los Join forman parte de la subconsulta
                            ->leftjoin('sgtempreprods','sub.tempid','=','sgtempreprods.id')
                            ->where('sub.rn', $operador, $limit);

                            $queryGNC->select($columnsTablaGnc);
                           
                           if (count($fromTablaJoinGestaNC_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryGNC->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinGestaNC_Temp);
                            }else{
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryGNC->selectRaw('sub.id_serie, sub.created_at');
                            }


                            ($idSeries==null) ? "":$queryGNC->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(!is_null($filtroPersonUnoSgGnc)){

                                $queryGNC->where($filtroPersonUnoSgGnc[0],$filtroPersonUnoSgGnc[1],$filtroPersonUnoSgGnc[2]);
                            } 

                            # Filtro 2
                            if(!is_null($filtroPersonDosSgGnc)){

                                $queryGNC->where($filtroPersonDosSgGnc[0],$filtroPersonDosSgGnc[1],$filtroPersonDosSgGnc[2]);
                            } 

                            # Filtro 3
                            if(!is_null($filtroPersonTresSgGnc)){

                                $queryGNC->where($filtroPersonTresSgGnc[0],$filtroPersonTresSgGnc[1],$filtroPersonTresSgGnc[2]);
                            }


                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);
                     
                # Resultados
                $tablaGNC = $queryGNC->get();
            }
   
        
            # sgmontas
            if(count($selectColumnMonta)>0){
                # Convertimos el array en cadena
                $stringfromTablaJoinMonta_Tipo = implode(',',$columnsTablaJoinTipoMonta);

                $stringfromTablaJoinMonta_Temp = implode(',',$columnsTablaJoinTempMonta);

                $stringfromTablaJoinMonta_Lote = implode(',',$columnsTablaJoinLoteMonta);
                


                $queryMonta = DB::table('sgmontas') 
                            #->select($selectColumnMonta)
                            ->fromSub(function ($qMonta) use ($ordenDirection) {
                                $qMonta->from('sgmontas', 'm')
                                    ->select('m.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY m.id_serie ORDER BY m.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            # Los Join forman parte de la subconsulta
                            ->leftjoin('sgtipologias','sub.idtipoentrante','=','sgtipologias.id_tipologia')
                            ->leftjoin('sglotemontas','sub.id_lotemonta','=','sglotemontas.id_lotemonta')
                            ->leftjoin('sgtempreprods','sub.tempid','=','sgtempreprods.id')
                            ->where('sub.rn', $operador, $limit);

                            $queryMonta->select($columnsTablaMonta);

                            if (count($fromTablaJoiMonta_Tipo)>0 && !count($fromTablaJoiMonta_Temp)>0 && !count($fromTablaJoiMonta_Lote)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryMonta->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinMonta_Tipo);
                            }

                            if (!count($fromTablaJoiMonta_Tipo)>0 && count($fromTablaJoiMonta_Temp)>0 && !count($fromTablaJoiMonta_Lote)>0 ) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryMonta->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinMonta_Temp);
                            }

                            if (!count($fromTablaJoiMonta_Tipo)>0 && !count($fromTablaJoiMonta_Temp)>0 && count($fromTablaJoiMonta_Lote)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryMonta->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinMonta_Lote);
                            }

                            
                            if (!count($fromTablaJoiMonta_Tipo)>0 && !count($fromTablaJoiMonta_Temp)>0 && !count($fromTablaJoiMonta_Lote)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryMonta->selectRaw('sub.id_serie, sub.created_at');
                            }

                            if (count($fromTablaJoiMonta_Tipo)>0 && count($fromTablaJoiMonta_Temp)>0 && count($fromTablaJoiMonta_Lote)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryMonta->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinMonta_Tipo.', '.$stringfromTablaJoinMonta_Temp.', '.$stringfromTablaJoinMonta_Lote);
                            }


                            if (count($fromTablaJoiMonta_Tipo)>0 && count($fromTablaJoiMonta_Temp)>0 && !count($fromTablaJoiMonta_Lote)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryMonta->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinMonta_Tipo.', '.$stringfromTablaJoinMonta_Temp);
                            }

                            if (count($fromTablaJoiMonta_Tipo)>0 && !count($fromTablaJoiMonta_Temp)>0 && count($fromTablaJoiMonta_Lote)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryMonta->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinMonta_Tipo.', '.$stringfromTablaJoinMonta_Lote);
                            }

                            if (!count($fromTablaJoiMonta_Tipo)>0 && count($fromTablaJoiMonta_Temp)>0 && count($fromTablaJoiMonta_Lote)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryMonta->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinMonta_Temp.', '.$stringfromTablaJoinMonta_Lote);
                            }


                            ($idSeries==null) ? "": $queryMonta->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(!is_null($filtroPersonUnoSgMontas)){

                                $queryMonta->where($filtroPersonUnoSgMontas[0],$filtroPersonUnoSgMontas[1],$filtroPersonUnoSgMontas[2]);
                            } 

                            # Filtro 2
                            if(!is_null($filtroPersonDosSgMontas)){

                                $queryMonta->where($filtroPersonDosSgMontas[0],$filtroPersonDosSgMontas[1],$filtroPersonDosSgMontas[2]);
                            } 

                            # Filtro 3
                            if(!is_null($filtroPersonTresSgMontas)){

                                $queryMonta->where($filtroPersonTresSgMontas[0],$filtroPersonTresSgMontas[1],$filtroPersonTresSgMontas[2]);
                            }

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                     
                # Resultados
                $tablaMonta = $queryMonta->get();
            }

            # TRABAJO CAMPO
            # Trabajo de Campo
            if(count($selectColumnTrabCampo)>0) {
                # Convertimos el array en cadena
                $stringfromTablaJoinTrabCampo_Temp = implode(',',$columnsTablaJoinTC);
                
                $queryTc = DB::table('detalle_trabajo_campos') 
                            #->select($selectColumnTrabCampo)
                            ->fromSub(function ($qTc) use ($ordenDirection) {
                                $qTc->from('detalle_trabajo_campos', 't')
                                    ->select('t.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY t.id_serie ORDER BY t.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            # Los Join forman parte de la subconsulta
                            ->leftjoin('trabajocampos','sub.id_tc','=','trabajocampos.id')
                            ->where('sub.rn', $operador, $limit);
                            
                            $queryTc->select($columnsTablaInv);


                            if (count($fromTablaJoinTrabCampo_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryTc->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinTrabCampo_Temp);
                            }else{
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryTc->selectRaw('sub.id_serie, sub.created_at');
                            }
                            

                            ($idSeries==null) ? "":$queryTc->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(!is_null($filtroPersonUnoSgTc)){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonUnoSgTc[0]=="detalle_trabajo_campos.paso") {
                                    if ($filtroPersonUnoSgTc[2]=="NO" || $filtroPersonUnoSgTc[2]=="No") {
                                        $filtroPersonUnoSgTc[2]=0;
                                    } else {
                                        $filtroPersonUnoSgTc[2]=1;
                                    }
                                }

                                $queryTc->where($filtroPersonUnoSgTc[0],$filtroPersonUnoSgTc[1],$filtroPersonUnoSgTc[2]);
                            } 

                            # Filtro 2
                            if(!is_null($filtroPersonDosSgTc)){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonDosSgTc[0]=="detalle_trabajo_campos.paso") {
                                    if ($filtroPersonDosSgTc[2]=="NO" || $filtroPersonDosSgTc[2]=="No") {
                                        $filtroPersonDosSgTc[2]=0;
                                    } else {
                                        $filtroPersonDosSgTc[2]=1;
                                    }
                                }

                                $queryTc->where($filtroPersonDosSgTc[0],$filtroPersonDosSgTc[1],$filtroPersonDosSgTc[2]);
                            } 

                            # Filtro 3
                            if(!is_null($filtroPersonTresSgTc)){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonTresSgTc[0]=="detalle_trabajo_campos.paso") {
                                    if ($filtroPersonTresSgTc[2]=="NO" || $filtroPersonTresSgTc[2]=="No") {
                                        $filtroPersonTresSgTc[2]=0;
                                    } else {
                                        $filtroPersonTresSgTc[2]=1;
                                    }
                                }

                                $queryTc->where($filtroPersonTresSgTc[0],$filtroPersonTresSgTc[1],$filtroPersonTresSgTc[2]);
                            }

                # Resultados
                $tablaTC = $queryTc->get();
            }

            #return $tablaTC;
            # PRODUCCION 
            

            # sgleca
            if(count($selectColumnLeca)>0){
                # Convertimos el array en cadena
                $stringfromTablaJoinLote_Prod = implode(',',$columnsTablaJoinLoteProd);
                $stringfromTablaJoinPotrero_Prod = implode(',',$columnsTablaJoinPotrero);

                $queryLecas = DB::table('sglecas') 
                            #->select($selectColumnLeca)
                            ->fromSub(function ($qLecas) use ($ordenDirection) {
                                $qLecas->from('sglecas', 's')
                                    ->select('s.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY s.id_serie ORDER BY s.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                        
                            # Los Join forman parte de la subconsulta
                            ->leftjoin('sglotes','sub.lote_id','=','sglotes.id_lote')
                            ->leftjoin('sg_potreros','sub.potrero_id','=','sg_potreros.id')
                            ->where('sub.rn', $operador, $limit);
                            
                            $queryLecas->select($columnsTablaProd);


                            if (count($fromTablaJoinLote_Prod)>0 && !count($fromTablaJoinPotrero_Prod)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryLecas->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinLote_Prod);
                            }

                            if (!count($fromTablaJoinLote_Prod)>0 && count($fromTablaJoinPotrero_Prod)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryLecas->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinPotrero_Prod);
                            }

                            if (count($fromTablaJoinLote_Prod)>0 && count($fromTablaJoinPotrero_Prod)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryLecas->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinLote_Prod.', '.$stringfromTablaJoinPotrero_Prod);
                            }

                            if (!count($fromTablaJoinLote_Prod)>0 && !count($fromTablaJoinPotrero_Prod)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryLecas->selectRaw('sub.id_serie, sub.created_at');
                            }

                            ($idSeries==null) ? "":$queryLecas->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(!is_null($filtroPersonUnoSgLecas)){

                                $queryLecas->where($filtroPersonUnoSgLecas[0],$filtroPersonUnoSgLecas[1],$filtroPersonUnoSgLecas[2]);
                            } 

                            # Filtro 2
                            if(!is_null($filtroPersonDosSgLecas)){

                                $queryLecas->where($filtroPersonDosSgLecas[0],$filtroPersonDosSgLecas[1],$filtroPersonDosSgLecas[2]);
                            } 

                            # Filtro 3
                            if(!is_null($filtroPersonTresSgLecas)){

                                $queryLecas->where($filtroPersonTresSgLecas[0],$filtroPersonTresSgLecas[1],$filtroPersonTresSgLecas[2]);
                            }

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                     
                # Resultados
                $tablaLecas = $queryLecas->get();
            }

            # Colocaremos los arrays 
            
            $a1 = (!is_null($idSeries)) ? $idSeries : null ;
            $a2 = (!is_null($tablaTransf)) ? $tablaTransf->pluck('id_serie') : null ;
            $a3 = (!is_null($tablaSalida)) ? $tablaSalida->pluck('id_serie') : null ; 
            $a4 = (!is_null($tablaPesos)) ? $tablaPesos->pluck('id_serie') : null ; 

            # Pajuela
            $a5 = (!is_null($pajuSeries)) ? $pajuSeries->pluck('serie') : null ; 
            $a6 = (!is_null($tablaEntPaju)) ? $tablaEntPaju->pluck('serie') : null ; 
            $a7 = (!is_null($tablaSalPaju)) ? $tablaSalPaju->pluck('serie') : null ;  
            $a8 = (!is_null($tablaTraslPaju)) ? $tablaTraslPaju->pluck('serie') : null ; 

            # Reproduccion
            $a9 = (!is_null($tablaPalps)) ? $tablaPalps->pluck('id_serie') : null ; 
            $a10 = (!is_null($tablaCelos)) ? $tablaCelos->pluck('id_serie') : null ;  
            $a11 = (!is_null($tablaServs)) ? $tablaServs->pluck('id_serie') : null ;  
            $a12 = (!is_null($tablaPrenez)) ? $tablaPrenez->pluck('id_serie') : null ; 
            $a13 = (!is_null($tablaPartos)) ? $tablaPartos->pluck('id_serie') : null ;  
            $a14 = (!is_null($tablaAbortos)) ? $tablaAbortos->pluck('id_serie') : null ; 
            $a15 = (!is_null($tablaGNC)) ? $tablaGNC->pluck('id_serie') : null ;  
            $a16 = (!is_null($tablaMonta)) ? $tablaMonta->pluck('id_serie') : null ; 
            
            # Inventario
            $a17 = (!is_null($tablaTC)) ? $tablaTC->pluck('id_serie') : null ;  
            
            # Produccion 
            $a18 = (!is_null($tablaLecas)) ? $tablaLecas->pluck('id_serie') : null ; 

            # 1. Metemos todas las variables en un solo array
            $arrays = [$a1, $a2, $a3, $a4, $a5, $a6, $a7, $a8, $a9, $a10, $a11, $a12, $a13, $a14, $a15, $a16, $a17, $a18];

            # 2. Filtramos los que son null y convertimos todo a colecciones para asegurar compatibilidad
            $coleccionesValidas = collect($arrays)->filter(fn($item) => !is_null($item));

            # 3. Aplicamos la intersección dinámica
            $resultado = $coleccionesValidas->reduce(function ($carry, $item) {
                if (is_null($carry)) {
                    return collect($item);
                }
                return $carry->intersect($item);
            })->values()->all();

            # Extraemos la columna para el ordenamiento

            $countOrdByColumn = strpos($orderByColumn,'.');
            $orderByColumn  = substr($orderByColumn,$countOrdByColumn+1);

            $tablaPrincipal = ($orderByType=='DESC') ? $tablaPrincipal->whereIn('id_serie',$resultado)->sortByDesc($orderByColumn) : $tablaPrincipal->whereIn('id_serie',$resultado)->sortBy($orderByColumn) ;

        }
        



        if(!isset($viewTipo)){
            # Aca obtenemos todos los valores si el viewTipo es nullo
            $query = DB::table('sganims')
                    #->selectRaw($selectColumn)
                  
                    # Colocamos los Join que son fijos
                    ->join('sgrazas', 'sgrazas.idraza', '=', 'sganims.idraza')
                    ->join('sgtipologias', 'sgtipologias.id_tipologia', '=', 'sganims.id_tipologia')
                    ->join('sgcondicioncorporals', 'sgcondicioncorporals.id_condicion', '=', 'sganims.id_condicion');
                   
                    
                    for ($i=0; $i < $tableCount; $i++) { 
                        
                        # Los Joins se hara por tabla

                        # GANADERIA #

                            # sgtransferencia
                            if ($soloTablas[$i]=="sgtransferencias") {

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestTrans = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestTrans, 'latest_trans', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_trans.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_trans.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_trans.created_at');
                                                });            
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_trans';
                                
                            }

                            # sghsalida
                            if ($soloTablas[$i]=="sghsals") {

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestSalida = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestSalida, 'latest_salida', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_salida.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_salida.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_salida.created_at');
                                                });            
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_salida';
                                
                            }

                            # sgpesos
                            if ($soloTablas[$i]=="sgpesos") {

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestPesos = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestPesos, 'latest_pesos', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_pesos.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_pesos.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_pesos.created_at');
                                                });            
                                }

                            
                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_pesos';
                                
                            }
                        
                            # sgpajus 
                            if($soloTablas[$i]=="sgpajus"){

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');  
                                }

                            }

                            # entrada_pajuelas 
                            if($soloTablas[$i]=="entrada_pajuelas"){

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);

                                
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestEntradaPaju = DB::table($soloTablas[$i])
                                        ->select('serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestEntradaPaju, 'latest_entrada_paju', function ($join) use ($tabla) {
                                        $join->on('sganims.pajuela', '=', 'latest_entrada_paju.serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.serie', '=', 'latest_entrada_paju.serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_entrada_paju.created_at');
                                                });            
                                }

                            
                                if (! $existingJoins->pluck('table')->contains('sgpajus')) {
                                    
                                    $query->leftjoin('sgpajus', $soloTablas[$i].'.serie','=','sgpajus.serie');  
                                }
                                

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_entrada_paju';

                            }

                            # sghistsalidapajus 
                            if($soloTablas[$i]=="sghistsalidapajus"){

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);

                                if (! $existingJoins->pluck('table')->contains('sgpajus')) {
                                    
                                    $query->join('sgpajus', $soloTablas[$i].'.serie','=','sgpajus.serie');  
                                }

                                
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestSalidaPaju = DB::table($soloTablas[$i])
                                        ->select('serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestSalidaPaju, 'latest_salida_paju', function ($join) use ($tabla) {
                                        $join->on('sganims.pajuela', '=', 'latest_salida_paju.serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.serie', '=', 'latest_salida_paju.serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_salida_paju.created_at');
                                                });            
                                }


                                # Aca Agregamos el nombre de la Subconsulta
                                 $subConsulta [] = 'latest_salida_paju';

                            }

                            # sgtraslado de Pajuela

                            if($soloTablas[$i]=="traslado_pajus" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                
                                
                                //if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                //    $query->join('sgpajus', $soloTablas[$i].'.serie','=','sgpajus.serie');  
                                //}
                                

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta
                        
                                    $latestTraslPaj = DB::table($soloTablas[$i])
                                        ->select('serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestTraslPaj, 'latest_traslpaju', function ($join) use ($tabla) {
                                        $join->on('sgpajus.serie', '=', 'latest_traslpaju.serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.serie', '=', 'latest_traslpaju.serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_traslpaju.created_at');
                                                });            
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_traslpaju';
                            }

                        #REPRODUCCION#

                            # sgpalps
                            if($soloTablas[$i]=="sgpalps"){

                                
                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestPalps = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestPalps, 'latest_palps', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_palps.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_palps.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_palps.created_at');
                                                });            
                                }

                                if (! $existingJoins->pluck('table')->contains('sgdiagnosticpalpaciones')) {
                                    $query->join('sgdiagnosticpalpaciones','sgdiagnosticpalpaciones.id_diagnostico','=',$soloTablas[$i].'.id_diagnostico');
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_palps';

                            }

                            # sgdiagnostico
                            if($soloTablas[$i]=="sgdiagnosticpalpaciones"){

                         
                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                            
                                
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    $query->join('sgpalps', $soloTablas[$i].'.id_diagnostico','=','sgpalps.id_diagnostico');

                                }

                                if (! $existingJoins->pluck('table')->contains('sgpalps')) {
                                    $query->leftjoin('sgpalps','sgpalps.serie','=','sganims.serie');;
                                }
                            }

                                
                            # sgcelos
                            if($soloTablas[$i]=="sgcelos" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestCelos = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestCelos, 'latest_celos', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_celos.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_celos.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_celos.created_at');
                                                });            
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_celos';
                            }

                            # sgservs
                            if($soloTablas[$i]=="sgservs" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestServs = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestServs, 'latest_servs', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_servs.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_servs.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_servs.created_at');
                                                });            
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_servs';
                            }

                            # sgprenhezs
                            if($soloTablas[$i]=="sgprenhez_historicos" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestPrenez = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestPrenez, 'latest_prenez', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_prenez.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_prenez.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_prenez.created_at');
                                                });            
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_prenez';
                            }

                            # sgpartos
                            if($soloTablas[$i]=="sgpartos" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestPartos = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestPartos, 'latest_partos', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_partos.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_partos.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_partos.created_at');
                                                });            
                                }
                                
                                
                                //if (! $existingJoins->pluck('table')->contains('sgtempreprods')) {
                                //    $query->leftjoin($soloTablas[$i],'sgtempreprods.id','=',$soloTablas[$i].'.tempid');
                                //}
                                

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_partos';
                            }

                            # sgabortos
                            if($soloTablas[$i]=="sgabors" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestAbortos = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestAbortos, 'latest_abortos', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_abortos.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_abortos.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_abortos.created_at');
                                                });            
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_abortos';
                            }

                            # GestacionNC
                            if($soloTablas[$i]=="sgpartosncs" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestGestacionNC = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestGestacionNC, 'latest_gnc', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_gnc.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_gnc.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_gnc.created_at');
                                                });            
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_gnc';
                            }


                            # sgmontas
                            if($soloTablas[$i]=="sgmontas" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                               

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestMonta = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestMonta, 'latest_monta', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_monta.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_monta.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_monta.created_at');
                                                });            
                                }

                                
                                if (! $existingJoins->pluck('table')->contains('sglotemontas')) {
                                    $query->leftjoin('sglotemontas','sglotemontas.id_lotemonta','=',$soloTablas[$i].'.id_lotemonta');
                                }

                                if (! $existingJoins->pluck('table')->contains('sgtempreprods')) {
                                    $query->leftjoin('sgtempreprods','sgtempreprods.id','=',$soloTablas[$i].'.tempid');
                                }
                            
                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_monta';
                            }

                            
                            # sglotemontas
                            if($soloTablas[$i]=="sglotemontas" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                
                                //if (! $existingJoins->pluck('table')->contains('sgmontas')) {
                                //    $query->leftjoin('sganims', 'sgmontas.id_serie','=','sganims.id');
                                //}
                                    

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    $query->leftjoin('sgmontas',$soloTablas[$i].'.id_lotemonta','=','sgmontas.id_lotemonta');
                                }

                                if (! $existingJoins->pluck('table')->contains('sgtempreprods')) {
                                    $query->leftjoin('sgmontas','sgtempreprods.id','=','sgmontas.tempid');
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                #$subConsulta [] = 'latest_monta';
                            }

                            # sgtempreprods
                            if($soloTablas[$i]=="sgtempreprods" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                
                                
                                if (! $existingJoins->pluck('table')->contains('sgmontas')) {
                                    $query->leftjoin('sganims', 'sgmontas.id_serie','=','sganims.id');
                                }
                                
                                    
                                if (! $existingJoins->pluck('table')->contains('sglotemontas')) {
                                    $query->leftjoin('sgmontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta');
                                }

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    $query->leftjoin('sgmontas',$soloTablas[$i].'.id','=','sgmontas.tempid');
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                #$subConsulta [] = 'latest_monta';
                            }
                            

                        # INVENTARIO #

                            # detalle_trabajo_campos
                            if($soloTablas[$i]=="detalle_trabajo_campos"){

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                            
                                // Verificar si el join para la tabla 'categories' ya fue agregado
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    #$query->leftjoin($soloTablas[$i],$soloTablas[$i].'.serie','=','sganims.serie');

                                    $latestTC = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestTC, 'latest_tc', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_tc.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_tc.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_tc.created_at');
                                                });
                                }

                            
                                if (! $existingJoins->pluck('table')->contains('trabajocampos')) {
                                    $query->leftjoin('trabajocampos',$soloTablas[$i].'.id_tc','=','trabajocampos.id') ;
                                }
                                
                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_tc';

                            }

                        # PRODUCCION #
                    
                            # sglecas
                            if($soloTablas[$i]=="sglecas"){

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                            
                                // Verificar si el join para la tabla 'categories' ya fue agregado
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    #$query->leftjoin($soloTablas[$i],$soloTablas[$i].'.serie','=','sganims.serie');

                                    $latestLecas = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestLecas, 'latestLecas', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latestLecas.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latestLecas.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latestLecas.created_at');
                                                });
                                }

                                if (! $existingJoins->pluck('table')->contains('sg_potreros')) {
                                    $query->leftjoin('sg_potreros',$soloTablas[$i].'.potrero_id','=','sg_potreros.id');
                                }

                                if (! $existingJoins->pluck('table')->contains('sglotes')) {
                                    $query->leftjoin('sglotes',$soloTablas[$i].'.lote_id','=','sglotes.id_lote');
                                }
                                
                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latestLecas';

                            }

                            # sg_potreros
                            if($soloTablas[$i]=="sg_potreros"){

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                            
                                if (! $existingJoins->pluck('table')->contains('sglecas')) {
                                    $query->leftjoin('sglecas','sglecas.id_serie','=','sganims.id');
                                }

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    $query->leftjoin('sglecas',$soloTablas[$i].'.id','=','sglecas.potrero_id');
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                #$subConsulta [] = 'latestLecas';

                            }              
                    }
                    
                    $query->select($selectColumn);

                    $query->where([
                                   ['sganims.id_finca','=',$id_finca],
                                  # ['latest_pesajeleche.rn','<=' ,$limit] 
                                  ])
                          ->orderBy('sganims.serie');  
                          #->orderBy($orderByColumn,$orderByType);
                

                    #Filtro Where para la subconsulta
                    if(!is_null($subConsulta)){
                        foreach ($subConsulta as $subCons) {
                            $query->where([
                                            [$subCons.'.rn',$operador,$limit], 
                                          ]);    
                        }
                    }      

                    # Filtro Where
                    if(!is_null($whereString)){
                        foreach ($arrColumnWhere as $columna) {                                         
                            $y = strpos($columna,':');
                            $columnaWhere       = substr($columna, 0,$y);
                            $columnaWhereValue  = substr($columna,$y+1);
                            $query->where($columnaWhere,'=',$columnaWhereValue);
                        }
                    } 

                    # Filtro WhereIn
                    if(!is_null($whereInString)){
                        foreach ($arrwhereInString as $columna) {                                         
                            $z = strpos($columna,':');
                            $columnaWhereIn       = substr($columna, 0,$z);
                            $columnaWhereInValue  = explode(',',substr($columna,$z+1));
                            $query->whereIn($columnaWhereIn,$columnaWhereInValue);
                        } 
                    } 
                 
                    # Filtro WhereDate
                    if(!is_null($whereDateString)){
                        if ($arrColumnWhereDate[0]!="") {
                            $query->whereDate('sganims.fnac','>=',$arrColumnWhereDate[0]);
                        }
                        if ($arrColumnWhereDate[1]!="") {
                            $query->whereDate('sganims.fnac','>=',$arrColumnWhereDate[1]);
                        }
                    } 

                    
                    # Filtros Personalizados
                    if(!is_null($filter_1)){

                        # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                        if ($filterArray1[0]=="sganims.sexo") {
                            if ($filterArray1[2]=="H" || $filterArray1[2]=="h") {
                                $filterArray1[2]=0;
                            } else {
                                $filterArray1[2]=1;
                            }
                        }

                        # Creamos una peq conversion en el caso de que el usuario seleccione el Pajuela Sexada
                        if ($filterArray1[0]=="sgpajus.sexada") {
                            if ($filterArray1[2]=="NO" || $filterArray1[2]=="No" ) {
                                $filterArray1[2]=0;
                            } else {
                                $filterArray1[2]=1;
                            }
                        }

                        # Creamos una peq conversion en el caso de que el usuario seleccione el pesos de destete
                        if ($filterArray1[0]=="sgpesos.destatado") {
                            if ($filterArray1[2]=="NO" || $filterArray1[2]=="No" ) {
                                $filterArray1[2]=0;
                            } else {
                                $filterArray1[2]=1;
                            }
                        }

                        if ($filterArray1[0]=="sgpartos.sexoc1") {
                            if ($filterArray1[2]=="H" || $filterArray1[2]=="h" ) {
                                $filterArray1[2]=0;
                            } else {
                                $filterArray1[2]=1;
                            }
                        }

                        if ($filterArray1[0]=="sgpartos.sexo1") {
                            if ($filterArray1[2]=="H" || $filterArray1[2]=="h" ) {
                                $filterArray1[2]=0;
                            } else {
                                $filterArray1[2]=1;
                            }
                        }

                        if ($filterArray1[0]=="detalle_trabajo_campos.paso") {
                            if ($filterArray1[2]=="NO" || $filterArray1[2]=="No" ) {
                                $filterArray1[2]=0;
                            } else {
                                $filterArray1[2]=1;
                            }
                        }


                        $query->where($filterArray1[0],$filterArray1[1],$filterArray1[2]);
                    } 

                    # Filtro 2
                    if(!is_null($filter_2)){

                        # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                        if ($filterArray2[0]=="sganims.sexo") {
                            if ($filterArray2[2]=="H" || $filterArray2[2]=="h") {
                                $filterArray2[2]=0;
                            } else {
                                $filterArray2[2]=1;
                            }
                        }

                        # Creamos una peq conversion en el caso de que el usuario seleccione el Pajuela Sexada
                        if ($filterArray2[0]=="sgpajus.sexada") {
                            if ($filterArray2[2]=="NO" || $filterArray2[2]=="No" ) {
                                $filterArray2[2]=0;
                            } else {
                                $filterArray2[2]=1;
                            }
                        }

                        # Creamos una peq conversion en el caso de que el usuario seleccione el pesos de destete
                        if ($filterArray2[0]=="sgpesos.destatado") {
                            if ($filterArray2[2]=="NO" || $filterArray2[2]=="No" ) {
                                $filterArray2[2]=0;
                            } else {
                                $filterArray2[2]=1;
                            }
                        }

                        if ($filterArray2[0]=="sgpartos.sexoc1") {
                            if ($filterArray2[2]=="H" || $filterArray2[2]=="h" ) {
                                $filterArray2[2]=0;
                            } else {
                                $filterArray2[2]=1;
                            }
                        }

                        if ($filterArray1[0]=="sgpartos.sexo1") {
                            if ($filterArray2[2]=="H" || $filterArray2[2]=="h" ) {
                                $filterArray2[2]=0;
                            } else {
                                $filterArray2[2]=1;
                            }
                        }

                        if ($filterArray2[0]=="detalle_trabajo_campos.paso") {
                            if ($filterArray2[2]=="NO" || $filterArray2[2]=="No" ) {
                                $filterArray2[2]=0;
                            } else {
                                $filterArray2[2]=1;
                            }
                        }


                        $query->where($filterArray2[0],$filterArray2[1],$filterArray2[2]);
                    } 

                    
                    # Filtro 3
                    if(!is_null($filter_3)){

                        # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                        if ($filterArray3[0]=="sganims.sexo") {
                            if ($filterArray3[2]=="H" || $filterArray3[2]=="h") {
                                $filterArray3[2]=0;
                            } else {
                                $filterArray3[2]=1;
                            }
                        }

                        # Creamos una peq conversion en el caso de que el usuario seleccione el Pajuela Sexada
                        if ($filterArray3[0]=="sgpajus.sexada") {
                            if ($filterArray3[2]=="NO" || $filterArray3[2]=="No" ) {
                                $filterArray3[2]=0;
                            } else {
                                $filterArray3[2]=1;
                            }
                        }

                        # Creamos una peq conversion en el caso de que el usuario seleccione el pesos de destete
                        if ($filterArray3[0]=="sgpesos.destatado") {
                            if ($filterArray3[2]=="NO" || $filterArray3[2]=="No" ) {
                                $filterArray3[2]=0;
                            } else {
                                $filterArray3[2]=1;
                            }
                        }

                        if ($filterArray3[0]=="sgpartos.sexoc1") {
                            if ($filterArray3[2]=="H" || $filterArray3[2]=="h" ) {
                                $filterArray3[2]=0;
                            } else {
                                $filterArray3[2]=1;
                            }
                        }

                        if ($filterArray3[0]=="sgpartos.sexo1") {
                            if ($filterArray3[2]=="H" || $filterArray3[2]=="h" ) {
                                $filterArray3[2]=0;
                            } else {
                                $filterArray3[2]=1;
                            }
                        }

                        if ($filterArray3[0]=="detalle_trabajo_campos.paso") {
                            if ($filterArray3[2]=="NO" || $filterArray3[2]=="No" ) {
                                $filterArray3[2]=0;
                            } else {
                                $filterArray3[2]=1;
                            }
                        }

                        $query->where($filterArray3[0],$filterArray3[1],$filterArray3[2]);
                    } 
                    
            $sganimsTabla = $query->get();

            $countOrdByColumn = strpos($orderByColumn,'.');
            $orderByColumn  = substr($orderByColumn,$countOrdByColumn+1);

            $sganimsTabla = ($orderByType=='DESC') ? $sganimsTabla->sortByDesc($orderByColumn) : $sganimsTabla->sortBy($orderByColumn) ;

        }
        
        

      
        # Segun el Formato
        if ($request->formato == "html") {
          
           return view('reports.xls.reporte_personal_new',get_defined_vars());
        }


        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.reporte_personal_new',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'    => 13,
                'page-size'     => 'letter',
                #'orientation'   => 'Landscape',
                'footer-center' => '[page]',
                'footer-font-size' => 8,
                'header-html'   => view('layouts.headers.header_reporte_personal_new',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_Personalizado'.$reportModel->titulo.'.pdf');
        }



    }

    public function print_report_personalizado_new_no_save (Request $request,  $id_finca)
    {
    
        ini_set('max_execution_time', 3600);

        #dd($request);

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre; 

        $cont = count($finca->sgespecies);
        
        $reportModel = null;

        $titulo = $request->reporttitle;
        
        if ($cont>0) {
            #Si la hay entonces obtenemos los id
            foreach ($finca->sgespecies as $key ) {
                $especie_finca = $key->id;    
            }

        } else {
           #Entonces lo pasamos a null. 
            $especie_finca = null;    
        }

        # Identificamos el formato del reporte
       # $formato     = $request->formato;
        $logoFinca   = $finca->url_logo;

        $logoSistema = '/storage/imagenes/sisga_logo.png';
   
        # Convertimos las cabeceras en un array
        $arrHeader              = explode(',',$request->cabeceras);
        $arrColumns             = explode(',',$request->columnsCatalago);
       
        $columnatablaheader    = $request->columnstablaheader;

        $avgHeader = $request->headeravg;
        $avgColumn = $request->columnavg;
        $minHeader = $request->headermin;
        $minColumn = $request->columnmin;
        $maxHeader = $request->headermax;
        $maxColumn = $request->columnmax;
        $viewTipo  = $request->mostrar;
        
        # Validamos que los filtros personalizado no sea Null
        $filterArray       = $request->filtrosArray;

        # Campos de Ordenamiento
        $orderByColumn = $request->columnorderby; 
        $orderByType   = $request->orderby;

        $arrayWhereIn   = [];

        $stringWhereIn = (!is_null($request->tipo)) ? implode(',',$request->tipo) : null ;  

        if (!is_null($request->tipo)) {

            $value = 'sganims.id_tipologia'.':'.$stringWhereIn;
            array_push($arrayWhereIn, $value);
        }

        if (!is_null($request->status)) {

            $value = 'sganims.status'.':'.$request->status;
            array_push($arrayWhereIn, $value);
        }

        if (!is_null($request->padre)) {
            
            $value = 'sganims.espajuela'.':'.$request->padre;
            array_push($arrayWhereIn, $value);
        }

        if (!is_null($request->serie_s)) {
            
            $value = 'sganims.serie'.':'.$request->serie_s;
            array_push($arrayWhereIn, $value);
        }

        if (!is_null($request->chipt_id)) {
            
            $value = 'sganims.chipt_id'.':'.$request->chipt_id;
            array_push($arrayWhereIn, $value);
        }

        # Se obtiene los valores que pasa por un WhereIn
        $arrwhereInString     = $arrayWhereIn;

        

        # Extrae el Json para su consulta
        $jsoncolumnatablaheader = json_decode($columnatablaheader);

        $soloColumna    = [];
        $soloTablas     = [];
        foreach ($arrColumns as $columna) {
            $g = strpos($columna,'.');
            $soloColumna [] = substr($columna,$g+1);
            $soloTablas [] = substr($columna,0,$g);
        }

        # Obtenemos el numero de columnas que hemos seleccionado
        $countReg = count($arrColumns);

        # Obtenemos solo las tablas que intervienen en la consulta
        $soloTablas = array_unique($soloTablas);

        # Reiniciamos los indices del Array
        $soloTablas = array_values($soloTablas);

        # Obtenemos un contador 
        $tableCount = count($soloTablas);


        $columnaAvg = [];
        $f = strpos($avgColumn,'.');
        $columnaAvg [] = substr($avgColumn,$f+1);


        $columnaMin = [];
        $h = strpos($minColumn,'.');
        $columnaMin [] = substr($minColumn,$h+1);


        $columnaMax = [];
        $i = strpos($maxColumn,'.');
        $columnaMax [] = substr($maxColumn,$i+1);

        $fechadereporte = Carbon::now()->format('d-m-Y');  

        # Dependiendo de la Forma que el usuario desea ver la informacion lo pasamos por el Switch

        $ordenDirection = 'ASC';
        $limit = 1;
        $operador = '<=';
        
        switch ($viewTipo) {
            case 'first':
                $ordenDirection = 'ASC';
                $limit = 1;
                break;
            case 'latest':
                $ordenDirection = 'DESC';
                $limit = 1;
                break;
            case 'take_2':
                $ordenDirection = 'DESC';
                $limit = 2;
                break;
            case 'take_3':
                $ordenDirection = 'DESC';
                $limit = 3;
                break;        
            default:
                $ordenDirection = 'ASC';
                $limit = 1;
                $operador = '>=';
        }

        $subConsulta = [];

        # Array para cada Tabla.
        $selectColumnTp     = [];
        $selectColumnTrans  = []; 
        $selectColumnSalida = [];
        $selectColumnPesos  = [];
        $selectColumnPaju   = [];
        $selectColumnEntradaPaju = [];
        $selectColumnSalidaPaju  = [];
        $selectColumnTraslPaju   = []; 
        $selectColumnPalps       = [];
        $selectColumnCelos       = [];
        $selectColumnServs       = [];  
        $selectColumnPrenez      = [];
        $selectColumnPartos      = [];
        $selectColumnAbortos     = [];
        $selectColumnGestaNC     = [];
        $selectColumnMonta       = [];
        $selectColumnTrabCampo   = [];
        $selectColumnLeca        = [];

        # Array tabla Diagnositco SubConsulta Palsp
        $fromTablaJoinDiag       = [];
        $fromTablaJoinTp         = [];  
        #Array tablas Tipologia y Temporada SubConsulta Serv
        $fromTablaJoinServ_Tipo         = [];
        $fromTablaJoinServ_Temp         = [];
        $fromTablaJoinPrenez_Temp       = [];
        $fromTablaJoinPartos_Temp       = [];
        $fromTablaJoinAbortos_Temp      = [];
        $fromTablaJoinGestaNC_Temp      = [];
        $fromTablaJoiMonta_Tipo = [];
        $fromTablaJoiMonta_Temp = [];
        $fromTablaJoiMonta_Lote = [];
        $fromTablaJoinTrabCampo_Temp    = [];

        $fromTablaJoinLote_Prod     = [];
        $fromTablaJoinPotrero_Prod  = [];

        $idSeries                = null;
        $pajuSeries              = null;
    
        # Para Obtener las Header de Cada Campo para el reporte
        $columnaViewTP   = [];
        $cabecerasViewTP = [];

        $cabecerasViewTrans     = [];
        $cabecerasViewSalida    = [];
        $cabecerasViewPesos     = [];
        $cabecerasViewPaju      = [];
        $cabecerasViewEntrPaju  = [];
        $cabecerasViewSaliPaju  = [];
        $cabecerasViewTrasPaju  = [];

        $cabecerasViewPalpa     = [];
        $cabecerasViewCelos     = [];
        $cabecerasViewServ      = [];
        $cabecerasViewPrenez    = [];
        $cabecerasViewParto     = [];
        $cabecerasViewAborto    = [];
        $cabecerasViewGestaNC   = [];
        $cabecerasViewMonta     = [];
        $cabecerasViewTC        = [];
        $cabecerasViewSgLeca    = [];

        $claves = [];

        # Variables para los filtros
        $filtroPersonUnoTp  = [];
        $filtroPersonDosTp  = [];
        $filtroPersonTresTp = [];
        
        $filtroPersonUnoTrans   = [];
        $filtroPersonDosTrans   = [];
        $filtroPersonTresTrans  = [];

        $filtroPersonUnoSal     = [];
        $filtroPersonDosSal     = [];
        $filtroPersonTresSal    = [];

        $filtroPersonUnoPesos   = [];
        $filtroPersonDosPesos   = [];
        $filtroPersonTresPesos  = [];

        $filtroPersonUnoPaju    = [];
        $filtroPersonDosPaju    = [];
        $filtroPersonTresPaju   = [];

        $filtroPersonUnoEntPaju     = [];
        $filtroPersonDosEntPaju     = [];
        $filtroPersonTresEntPaju    = [];

        $filtroPersonUnoSalPaju     = [];
        $filtroPersonDosSalPaju     = [];
        $filtroPersonTresSalPaju    = [];

        $filtroPersonUnoTraslPaju   = [];
        $filtroPersonDosTraslPaju   = [];
        $filtroPersonTresTraslPaju  = [];

        $filtroPersonUnoSgPalps     = [];
        $filtroPersonDosSgPalps     = [];   
        $filtroPersonTresSgPalps    = [];


        $filtroPersonUnoSgCelos     = [];
        $filtroPersonDosSgCelos     = [];
        $filtroPersonTresSgCelos    = [];

        $filtroPersonUnoSgservs     = [];
        $filtroPersonDosSgservs     = [];
        $filtroPersonTresSgservs    = [];

        $filtroPersonUnoSgPrenez    = [];
        $filtroPersonDosSgPrenez    = [];
        $filtroPersonTresSgPrenez   = [];

        $filtroPersonUnoSgPartos   = [];
        $filtroPersonDosSgPartos   = [];
        $filtroPersonTresSgPartos  = [];

        $filtroPersonUnoSgAbortos  = [];
        $filtroPersonDosSgAbortos  = [];
        $filtroPersonTresSgAbortos = [];

        $filtroPersonUnoSgGnc   = [];
        $filtroPersonDosSgGnc   = [];
        $filtroPersonTresSgGnc  = [];

        $filtroPersonUnoSgMontas    = [];
        $filtroPersonDosSgMontas    = [];
        $filtroPersonTresSgMontas   = [];

        $filtroPersonUnoSgTc        = [];
        $filtroPersonDosSgTc        = [];
        $filtroPersonTresSgTc       = [];

        $filtroPersonUnoSgLecas     = []; 
        $filtroPersonDosSgLecas     = [];
        $filtroPersonTresSgLecas    = [];
        #/ End. Filtror

        # Definimos todas las variables de las consultas
        # Ganaderia
        $tablaPrincipal =null;
        $tablaTransf    =null;
        $tablaSalida    =null;
        $tablaPesos     =null;
        $tablaPajuela   =null;
        $tablaEntPaju   =null;
        $tablaSalPaju   =null;
        $tablaTraslPaju =null;

        # Reproduccion
        $tablaPalps     = null;
        $tablaCelos     = null;
        $tablaServs     = null;
        $tablaPrenez    = null;
        $tablaPartos    = null;
        $tablaAbortos   = null;
        $tablaGNC       = null;
        $tablaMonta     = null;

        # Inventario
        $tablaTC        = null;

        # Produccion 
        $tablaLecas     = null;

        # Validaremos la cantidad de Tablas que viene en la consulta de los campos
        for ($t=0; $t < $countReg; $t++) {
            
            # Para obtener solo la tabla
            $g = strpos($arrColumns[$t],'.');
            
            # Convertimos en Array el Json. 
            $array_asociativo = (array) $jsoncolumnatablaheader[$t];
        
            # Obtenemos las claves para comprarlas
            $claves = array_keys($array_asociativo);

            # Tabla Principal
            if (substr($arrColumns[$t],0,$g) =="sganims" || substr($arrColumns[$t],0,$g) =="sgrazas" || substr($arrColumns[$t],0,$g) =="sgtipologias" || substr($arrColumns[$t],0,$g) =="sgcondicioncorporals")
            {
                # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                $selectColumnTp [] = $arrColumns[$t];
                #$selectColumnTp [] = substr($arrColumns[$t],$g+1);
                # Obtenemos las columnas para cada Tabla.        
                $columnaViewTP []  = substr($arrColumns[$t],$g+1);
            }
            
            # Convertimos array el objeto.
            if (substr($claves[0],0,$g) =="sganims" || substr($claves[0],0,$g) =="sgrazas" || substr($claves[0],0,$g) =="sgtipologias" || substr($claves[0],0,$g) =="sgcondicioncorporals")
            {               
                # Obtenermos las Cabeceras
                $cabecerasViewTP [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
            }
            
            # GANADERIA
                # Transferencias
                if (substr($arrColumns[$t],0,$g) =="sgtransferencias") {
                    # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                    #$selectColumnTrans [] = substr($arrColumns[$t],$g+1);
                    $selectColumnTrans [] = $arrColumns[$t]; #substr($arrColumns[$t],$g+1);
                }
                if (substr($claves[0],0,$g) =="sgtransferencias") {
                    $cabecerasViewTrans [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End.Transferencia


                # sghsalida
                if (substr($arrColumns[$t],0,$g)=="sghsals") {
                    # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                    #$selectColumnSalida [] = substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                    $selectColumnSalida [] = $arrColumns[$t]; #$arrColumns[$i];
                }
                if (substr($claves[0],0,$g) =="sghsals") {
                    $cabecerasViewSalida [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End.sghsalida

                # sgpesos
                if (substr($arrColumns[$t],0,$g)=="sgpesos") {
                    # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                    #$selectColumnPesos [] = substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                    $selectColumnPesos []  = $arrColumns[$t];
                }
                if (substr($claves[0],0,$g) =="sgpesos") {
                    $cabecerasViewPesos [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End.sgpesos


                # sgpajus 
                if(substr($arrColumns[$t],0,$g)=="sgpajus"){
                    # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                    #$selectColumnPaju [] = substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                    $selectColumnPaju [] = $arrColumns[$t];
                }
                if (substr($claves[0],0,$g) =="sgpajus") {
                    $cabecerasViewPaju [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End.pajus


                # entrada_pajuelas 
                if(substr($arrColumns[$t],0,$g)=="entrada_pajuelas"){
                    # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                    #$selectColumnEntradaPaju [] = substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                    $selectColumnEntradaPaju [] = $arrColumns[$t]; #$arrColumns[$i];
                }
                if (substr($claves[0],0,$g) =="entrada_pajuelas") {
                    $cabecerasViewEntrPaju [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /.End Entrada Paju.

                # sghistsalidapajus 
                if(substr($arrColumns[$t],0,$g)=="sghistsalidapajus"){
                    # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                    # $selectColumnSalidaPaju [] = substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                    $selectColumnSalidaPaju [] = $arrColumns[$t]; #$arrColumns[$i];
                }
                if (substr($claves[0],0,$g) =="sghistsalidapajus") {
                    $cabecerasViewSaliPaju [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /.End Salida Paju.


                # sgtraslado de Pajuela
                if(substr($arrColumns[$t],0,$g)=="traslado_pajus" ){
                    # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                    # $selectColumnTraslPaju [] = substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                    $selectColumnTraslPaju [] = $arrColumns[$t]; #$arrColumns[$i]; 
                }

                if (substr($claves[0],0,$g) =="traslado_pajus") {
                    $cabecerasViewTrasPaju [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /.End Salida Paju.

            # REPRODUCCION    

                # sgpalps
                if(substr($arrColumns[$t],0,$g)=="sgpalps" || substr($arrColumns[$t],0,$g)=="sgdiagnosticpalpaciones"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="sgpalps"){
                        #$selectColumnPalps [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                        $selectColumnPalps []  =  $arrColumns[$t];    
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="sgdiagnosticpalpaciones"){
                        #$selectColumnPalps [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                        $selectColumnPalps []  =  $arrColumns[$t];    
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="sgdiagnosticpalpaciones"){
                       $fromTablaJoinDiag [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sgpalps" || substr($claves[0],0,$g) =="sgdiagnosticpalpaciones")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewPalpa [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }

                # sgcelos
                if(substr($arrColumns[$t],0,$g)=="sgcelos" ){
                    # Aca vamos a poner una rutina para extraer solo los campos de esta tabla
                    # $selectColumnCelos [] = substr($arrColumns[$i],$g+1);  #$arrColumns[$i]; 
                    $selectColumnCelos [] = $arrColumns[$t];
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sgcelos")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewCelos [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /.End Celos

                # sgservs
                if(substr($arrColumns[$t],0,$g)=="sgservs"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="sgservs"){
                        #$selectColumnServs [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];  
                        $selectColumnServs [] =  $arrColumns[$t];
                    }

                    /*
                    if(substr($arrColumns[$t],0,$g)=="sganims"){
                       $fromTablaJoinTp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }

                   
                    if(substr($arrColumns[$t],0,$g)=="sgtipologias"){
                       $fromTablaJoinServ_Tipo [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }

                    if(substr($arrColumns[$t],0,$g)=="sgtempreprods"){
                       $fromTablaJoinServ_Temp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    } 
                    */                    
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sgservs")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewServ [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End. Serv.


                #sgphprenez
                if(substr($arrColumns[$t],0,$g)=="sgprenhez_historicos"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="sgprenhez_historicos"){
                        #$selectColumnPrenez [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                        $selectColumnPrenez [] =  $arrColumns[$t];   
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="sgtempreprods"){
                       
                        $selectColumnPrenez []  =  $arrColumns[$t];    
                    }
                    

                    if(substr($arrColumns[$t],0,$g)=="sgtempreprods"){
                       $fromTablaJoinPrenez_Temp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }

                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sgprenhez_historicos")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewPrenez [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End. sgphprenez.

                #sgpartos
                if(substr($arrColumns[$t],0,$g)=="sgpartos"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="sgpartos"){
                        # $selectColumnPartos [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];  
                         $selectColumnPartos [] =  $arrColumns[$t];  
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="sgtempreprods"){
                       $fromTablaJoinPartos_Temp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }
                    /*
                    if(substr($arrColumns[$t],0,$g)=="sganims"){
                       $fromTablaJoinTp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }*/
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sgpartos")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewParto [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End. sgpartos.

                #sgabortos
                if(substr($arrColumns[$t],0,$g)=="sgabors"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="sgabors"){
                        #$selectColumnAbortos [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];
                        $selectColumnAbortos [] =  $arrColumns[$t]; #$arrColumns[$i];  
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="sgtempreprods"){
                       $fromTablaJoinAbortos_Temp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }
                     
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sgabors")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewAborto [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End. sgabors.


                #sggestacionnc
                if(substr($arrColumns[$t],0,$g)=="sgpartosncs"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="sgpartosncs"){
                        # $selectColumnGestaNC [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];   
                        $selectColumnGestaNC [] =  $arrColumns[$t]; #$arrColumns[$i];   
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="sgtempreprods"){
                       $fromTablaJoinGestaNC_Temp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }
                     
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sgpartosncs")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewGestaNC [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End. sgpartosncs.


                # sgmontas
                if(substr($arrColumns[$t],0,$g)=="sgmontas" || substr($arrColumns[$t],0,$g)=="sglotemontas" || substr($arrColumns[$t],0,$g)=="sgtempreprods" || substr($arrColumns[$t],0,$g)=="sgtipologias"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="sgmontas"){
                        # $selectColumnMonta [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i]; 
                        $selectColumnMonta []   =  $arrColumns[$t]; #$arrColumns[$i];   
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="sgtipologias"){
                       $fromTablaJoiMonta_Tipo [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="sgtempreprods"){
                       $fromTablaJoiMonta_Temp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }

                    if(substr($arrColumns[$t],0,$g)=="sglotemontas"){
                       $fromTablaJoiMonta_Lote [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }
                     
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sgmontas" || substr($claves[0],0,$g) =="sgtempreprods" || substr($claves[0],0,$g) =="sglotemontas")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewMonta [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End. sgpartosncs.


            # INVENTARIO

                #detalle_trabjo_campo
                if(substr($arrColumns[$t],0,$g)=="detalle_trabajo_campos" || substr($arrColumns[$t],0,$g)=="trabajocampos"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="detalle_trabajo_campos"){
                        #$selectColumnTrabCampo [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i]; 
                        $selectColumnTrabCampo []   =  $arrColumns[$t]; #$arrColumns[$i]; 
                    }

                     if(substr($arrColumns[$t],0,$g)=="trabajocampos"){
                        #$selectColumnTrabCampo [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i]; 
                        $selectColumnTrabCampo []   =  $arrColumns[$t]; #$arrColumns[$i]; 
                    }
                    
                    if(substr($arrColumns[$t],0,$g)=="trabajocampos"){
                       $fromTablaJoinTrabCampo_Temp [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }
                     
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="detalle_trabajo_campos" || substr($claves[0],0,$g) =="trabajocampos")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewTC [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End. detalle_trabajo_campos.

            # PRODUCCION
                
                #sgleca - pesaje
                if(substr($arrColumns[$t],0,$g)=="sglecas" || substr($arrColumns[$t],0,$g)=="sglotes" || substr($arrColumns[$t],0,$g)=="sg_potreros"){
                    # Aca vamos a poner una rutina para extraer solo los campos de cada Tabla cuando hay Joins

                    if(substr($arrColumns[$t],0,$g)=="sglecas"){
                       # $selectColumnLeca [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];    
                        $selectColumnLeca []  =  $arrColumns[$t]; #$arrColumns[$i];    
                    }

                    if(substr($arrColumns[$t],0,$g)=="sglotes"){
                        #$selectColumnLeca [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];    
                        $selectColumnLeca [] =  $arrColumns[$t]; #$arrColumns[$i];
                    }

                    if(substr($arrColumns[$t],0,$g)=="sg_potreros"){
                        #$selectColumnLeca [] =  substr($arrColumns[$t],$g+1); #$arrColumns[$i];    
                        $selectColumnLeca [] =  $arrColumns[$t]; #$arrColumns[$i]; 
                    }


                    
                    if(substr($arrColumns[$t],0,$g)=="sglotes"){
                       $fromTablaJoinLote_Prod [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }

                    if(substr($arrColumns[$t],0,$g)=="sg_potreros"){
                       $fromTablaJoinPotrero_Prod [] = $arrColumns[$t]; #substr($arrColumns[$i],$g+1);
                    }
                     
                }
                # Convertimos array el objeto.
                if (substr($claves[0],0,$g) =="sglecas" || substr($claves[0],0,$g) =="sglotes" || substr($claves[0],0,$g) =="sg_potreros")
                {               
                    # Obtenermos las Cabeceras
                     $cabecerasViewSgLeca [] = $jsoncolumnatablaheader[$t]->{$claves[0]};
                }
                # /End. detalle_trabajo_campos.    
        }

        # Obtenemos el filtrado para cada Tabla
        
        if(!is_null($filterArray)){
            # Contamos cuantos filtros vienen en el array
            $countFilter = count($filterArray);

            # Obtendremos el request de los filtros personalizados.
            $campo      = [];
            $operador   = [];
            $valor      = [];

            for ($i=0; $i < $countFilter; $i++) { 
                
                #$arrayFilter [$i] = $filterArray[$i];
                # Recorremos cada filas de campos 
            
                foreach ($filterArray[$i] as $key => $value) {

                    if ($key=="campo") {
                        $campo [$i] = $value;
                    }

                    if ($key=="operador") {
                            
                        $operador [$i] = $value;
                    }

                    if ($key=="valor") {
                        
                        $valor [$i] = $value;

                        if ($campo [$i] =="sganims.sexo") {
                            if ($valor [$i] =="H") {
                                $valor [$i] = 0;
                            } else {
                                $valor [$i] = 1;
                            }
                        }
                    }
                   
                } 

                # General para todos
                $h = strpos($campo [$i],'.');

                # Filtros para tabla Principal
                if($i==0){
                    
                    if (substr($campo [$i],0,$h) =="sganims" || substr($campo [$i],0,$h) =="sgrazas" || substr($campo [$i],0,$h) =="sgtipologias" || substr($campo [$i],0,$h) =="sgcondicioncorporals")
                    {               
                        # Obtenermos las Cabeceras
                        $filtroPersonUnoTp [0] = $campo [$i];
                        $filtroPersonUnoTp [1] = $operador [$i];
                        $filtroPersonUnoTp [2] = $valor [$i];
                    }
                }

                if($i==1){
                 
                    if (substr($campo [$i],0,$h) =="sganims" || substr($campo [$i],0,$h) =="sgrazas" || substr($campo [$i],0,$h) =="sgtipologias" || substr($campo [$i],0,$h) =="sgcondicioncorporals")
                    {               
                        # Obtenermos las Cabeceras
                        $filtroPersonDosTp [0]  = $campo [$i];
                        $filtroPersonDosTp [1]  = $operador [$i];
                        $filtroPersonDosTp [2]  = $valor [$i];
                    }
                }

                if($i==2){
   
                    if (substr($campo [$i],0,$h) =="sganims" || substr($campo [$i],0,$h) =="sgrazas" || substr($campo [$i],0,$h) =="sgtipologias" || substr($campo [$i],0,$h) =="sgcondicioncorporals")
                    {               
                        # Obtenermos las Cabeceras
                        $filtroPersonTresTp [0]  = $campo [$i];
                        $filtroPersonTresTp [1]  = $operador [$i];
                        $filtroPersonTresTp [2]  = $valor [$i];
                    }
                }

                # End. Tabla Principal

                # Filtros sgTransferencia
                if($i==0){
                    if (substr($campo [$i],0,$h) =="sgtransferencias") {
                        $filtroPersonUnoTrans [0] = $campo [$i];
                        $filtroPersonUnoTrans [1] = $operador [$i];
                        $filtroPersonUnoTrans [2] = $valor [$i];
                    }
                }

                if($i==1){
                    if (substr($campo [$i],0,$h) =="sgtransferencias") {
                        $filtroPersonDosTrans [0]= $campo [$i];
                        $filtroPersonDosTrans [1]= $operador [$i];
                        $filtroPersonDosTrans [2]= $valor [$i];
                    }
                }

                if($i==2){
                    if (substr($campo [$i],0,$h) =="sgtransferencias") {
                        $filtroPersonTresTrans [0] = $campo [$i];
                        $filtroPersonTresTrans [1] = $operador [$i];
                        $filtroPersonTresTrans [2] = $valor [$i];
                    }
                }
                # End sgTransfderencia

                # Filtros sghSalida
                 if($i==0){
                    if (substr($campo [$i],0,$h) =="sghsals") {
                        $filtroPersonUnoSal [0] = $campo [$i];
                        $filtroPersonUnoSal [1] = $operador [$i];
                        $filtroPersonUnoSal [2] = $valor [$i];
                    }
                }

                if($i==1){
                    if (substr($campo [$i],0,$h) =="sghsals") {
                        $filtroPersonDosSal [0] = $campo [$i];
                        $filtroPersonDosSal [1] = $operador [$i];
                        $filtroPersonDosSal [2] = $valor [$i];
                    }
                }

                if($i==2){
                    if (substr($campo [$i],0,$h) =="sghsals") {
                        $filtroPersonTresSal [0] = $campo [$i];
                        $filtroPersonTresSal [1] = $operador [$i];
                        $filtroPersonTresSal [2] = $valor [$i];
                    }
                }
                # End sghSalida

                # Filtros sgpesos
                if($i==0){
                    if (substr($campo [$i],0,$h) =="sgpesos") {
                        $filtroPersonUnoPesos [0] = $campo [$i];
                        $filtroPersonUnoPesos [1] = $operador [$i];
                        $filtroPersonUnoPesos [2] = $valor [$i];
                    }
                }

                if($i==1){
                    if (substr($campo [$i],0,$h) =="sgpesos") {
                        $filtroPersonDosPesos [0] = $campo [$i];
                        $filtroPersonDosPesos [1] = $operador [$i];
                        $filtroPersonDosPesos [2] = $valor [$i];
                    }
                }

                if($i==2){
                    if (substr($campo [$i],0,$h) =="sgpesos") {
                        $filtroPersonTresPesos [0] = $campo [$i];
                        $filtroPersonTresPesos [1] = $operador [$i];
                        $filtroPersonTresPesos [2] = $valor [$i];
                    }
                }
                # End sgpesos

                # Filtros sgpajus
                if($i==0){
                    if (substr($campo [$i],0,$h) =="sgpajus") {
                        $filtroPersonUnoPaju [0] = $campo [$i];
                        $filtroPersonUnoPaju [1] = $operador [$i];
                        $filtroPersonUnoPaju [2] = $valor [$i];
                    }
                }

                if($i==1){
                    if (substr($campo [$i],0,$h) =="sgpajus") {
                        $filtroPersonDosPaju [0] = $campo [$i];
                        $filtroPersonDosPaju [1] = $operador [$i];
                        $filtroPersonDosPaju [2] = $valor [$i];
                    }
                }

                if($i==2){
                    if (substr($campo [$i],0,$h) =="sgpajus") {
                        $filtroPersonTresPaju [0] = $campo [$i];
                        $filtroPersonTresPaju [1] = $operador [$i];
                        $filtroPersonTresPaju [2] = $valor [$i];
                    }
                }
                # End sgpajus

                # Filtros entrada_pajuelas
                if($i==0){
                    if (substr($campo [$i],0,$h) =="entrada_pajuelas") {
                        $filtroPersonUnoEntPaju [0] = $campo [$i];
                        $filtroPersonUnoEntPaju [1] = $operador [$i];
                        $filtroPersonUnoEntPaju [2] = $valor [$i];
                    }
                }

                if($i==1){
                    if (substr($campo [$i],0,$h) =="entrada_pajuelas") {
                        $filtroPersonDosEntPaju [0] = $campo [$i];
                        $filtroPersonDosEntPaju [1] = $operador [$i];
                        $filtroPersonDosEntPaju [2] = $valor [$i];
                    }
                }

                if($i==2){
                    if (substr($campo [$i],0,$h) =="entrada_pajuelas") {
                        $filtroPersonTresEntPaju [0] = $campo [$i];
                        $filtroPersonTresEntPaju [1] = $operador [$i];
                        $filtroPersonTresEntPaju [2] = $valor [$i];
                    }
                }
                # End entrada_pajuelas

                # Filtros sghistsalidapajus
                if($i==0){
                    if (substr($campo [$i],0,$h) =="sghistsalidapajus") {
                        $filtroPersonUnoSalPaju [0] = $campo [$i];
                        $filtroPersonUnoSalPaju [1] = $operador [$i];
                        $filtroPersonUnoSalPaju [2] = $valor [$i];
                    }
                }

                if($i==1){
                    if (substr($campo [$i],0,$h) =="sghistsalidapajus") {
                        $filtroPersonDosSalPaju [0] = $campo [$i];
                        $filtroPersonDosSalPaju [1] = $operador [$i];
                        $filtroPersonDosSalPaju [2] = $valor [$i];
                    }
                }

                # Filtros sghistsalidapajus
                if($i==2){
                    if (substr($campo [$i],0,$h) =="sghistsalidapajus") {
                        $filtroPersonTresSalPaju [0] = $campo [$i];
                        $filtroPersonTresSalPaju [1] = $operador [$i];
                        $filtroPersonTresSalPaju [2] = $valor [$i];
                    }
                }
                # End sghistsalidapajus

                # Filtros traslado_pajus
                if($i==0){
                    if (substr($campo [$i],0,$h) =="traslado_pajus") {
                        $filtroPersonUnoTraslPaju [0] = $campo [$i];
                        $filtroPersonUnoTraslPaju [1] = $operador [$i];
                        $filtroPersonUnoTraslPaju [2] = $valor [$i];
                    }
                }

                if($i==1){
                    if (substr($campo [$i],0,$h) =="traslado_pajus") {
                        $filtroPersonDosTraslPaju [0] = $campo [$i];
                        $filtroPersonDosTraslPaju [1] = $operador [$i];
                        $filtroPersonDosTraslPaju [2] = $valor [$i];
                    }
                }

                if($i==2){
                    if (substr($campo [$i],0,$h) =="traslado_pajus") {
                        $filtroPersonTresTraslPaju [0] = $campo [$i];
                        $filtroPersonTresTraslPaju [1] = $operador [$i];
                        $filtroPersonTresTraslPaju [2] = $valor [$i];
                    }
                }
                # End traslado_pajus

                # Filtros sgpalps
                if($i==0){
                    if (substr($campo [$i],0,$h) =="sgpalps" || substr($campo [$i],0,$h) =="sgdiagnosticpalpaciones") {
                        $filtroPersonUnoSgPalps [0] = $campo [$i];
                        $filtroPersonUnoSgPalps [1] = $operador [$i];
                        $filtroPersonUnoSgPalps [2] = $valor [$i];
                    }
                }

                if($i==1){
                    if (substr($campo [$i],0,$h) =="sgpalps" || substr($campo [$i],0,$h) =="sgdiagnosticpalpaciones") {
                        $filtroPersonDosSgPalps [0] = $campo [$i];
                        $filtroPersonDosSgPalps [1] = $operador [$i];
                        $filtroPersonDosSgPalps [2] = $valor [$i];
                    }
                }

                if($i==2){
                    if (substr($campo [$i],0,$h) =="sgpalps" || substr($campo [$i],0,$h) =="sgdiagnosticpalpaciones") {
                        $filtroPersonTresSgPalps [0] = $campo [$i];
                        $filtroPersonTresSgPalps [1] = $operador [$i];
                        $filtroPersonTresSgPalps [2] = $valor [$i];
                    }
                }
                # End sgpalps

                # Filtros sgcelos
                if($i==0){
                    if (substr($campo [$i],0,$h) =="sgcelos") {
                        $filtroPersonUnoSgCelos [0] = $campo [$i];
                        $filtroPersonUnoSgCelos [1] = $operador [$i];
                        $filtroPersonUnoSgCelos [2] = $valor [$i];
                    }
                }

                if($i==1){
                    if (substr($campo [$i],0,$h) =="sgcelos") {
                        $filtroPersonUnoSgCelos [0] = $campo [$i];
                        $filtroPersonUnoSgCelos [1] = $operador [$i];
                        $filtroPersonUnoSgCelos [2] = $valor [$i];
                    }
                }

                if($i==2){
                    if (substr($campo [$i],0,$h) =="sgcelos") {
                        $filtroPersonUnoSgCelos [0] = $campo [$i];
                        $filtroPersonUnoSgCelos [1] = $operador [$i];
                        $filtroPersonUnoSgCelos [2] = $valor [$i];
                    }
                }
                # End sgcelos

                # Filtros sgservs
                if($i==0){
                    if (substr($campo [$i],0,$h) =="sgservs") {
                        $filtroPersonUnoSgservs [0] = $campo [$i];
                        $filtroPersonUnoSgservs [1] = $operador [$i];
                        $filtroPersonUnoSgservs [2] = $valor [$i];
                    }
                }

                if($i==1){
                    if (substr($campo [$i],0,$h) =="sgservs") {
                        $filtroPersonDosSgservs [0] = $campo [$i];
                        $filtroPersonDosSgservs [1] = $operador [$i];
                        $filtroPersonDosSgservs [2] = $valor [$i];
                    }
                }

                if($i==2){
                    if (substr($campo [$i],0,$h) =="sgservs") {
                        $filtroPersonTresSgservs [0] = $campo [$i];
                        $filtroPersonTresSgservs [1] = $operador [$i];
                        $filtroPersonTresSgservs [2] = $valor [$i];

                    }
                }
                # End sgservs

                # Filtros sgprenhez_historicos
                if($i==0){
                    if (substr($campo [$i],0,$h) =="sgprenhez_historicos") {
                        $filtroPersonUnoSgPrenez [0] = $campo [$i];
                        $filtroPersonUnoSgPrenez [1] = $operador [$i];
                        $filtroPersonUnoSgPrenez [2] = $valor [$i];
                    }
                }

                if($i==1){
                    if (substr($campo [$i],0,$h) =="sgprenhez_historicos") {
                        $filtroPersonDosSgPrenez [0] = $campo [$i];
                        $filtroPersonDosSgPrenez [1] = $operador [$i];
                        $filtroPersonDosSgPrenez [2] = $valor [$i];
                    }
                }

                if($i==2){
                    if (substr($campo [$i],0,$h) =="sgprenhez_historicos") {
                        $filtroPersonTresSgPrenez [0] = $campo [$i];
                        $filtroPersonTresSgPrenez [1] = $operador [$i];
                        $filtroPersonTresSgPrenez [2] = $valor [$i];
                    }
                }
                # End sgprenhez_historicos

                # Filtros sgpartos
                if($i==0){
                    if (substr($campo [$i],0,$h) =="sgpartos") {
                        $filtroPersonUnoSgPartos [0] = $campo [$i];
                        $filtroPersonUnoSgPartos [1] = $operador [$i];
                        $filtroPersonUnoSgPartos [2] = $valor [$i];
                    }
                }

                if($i==1){
                    if (substr($campo [$i],0,$h) =="sgpartos") {
                        $filtroPersonDosSgPartos [0] = $campo [$i];
                        $filtroPersonDosSgPartos [1] = $operador [$i];
                        $filtroPersonDosSgPartos [2] = $valor [$i];
                    }
                }

                if($i==2){
                    if (substr($campo [$i],0,$h) =="sgpartos") {
                        $filtroPersonTresSgPartos [0] = $campo [$i];
                        $filtroPersonTresSgPartos [1] = $operador [$i];
                        $filtroPersonTresSgPartos [2] = $valor [$i];
                    }
                }
                # End sgpartos

                # Filtros sgabors
                if($i==0){
                    if (substr($campo [$i],0,$h) =="sgabors") {
                        $filtroPersonUnoSgAbortos [0] = $campo [$i];
                        $filtroPersonUnoSgAbortos [1] = $operador [$i];
                        $filtroPersonUnoSgAbortos [2] = $valor [$i];
                    }
                }

                if($i==1){
                    if (substr($campo [$i],0,$h) =="sgabors") {
                        $filtroPersonDosSgAbortos [0] = $campo [$i];
                        $filtroPersonDosSgAbortos [1] = $operador [$i];
                        $filtroPersonDosSgAbortos [2] = $valor [$i];
                    }
                }

                if($i==2){
                    if (substr($campo [$i],0,$h) =="sgabors") {
                        $filtroPersonTresSgAbortos [0] = $campo [$i];
                        $filtroPersonTresSgAbortos [1] = $operador [$i];
                        $filtroPersonTresSgAbortos [2] = $valor [$i];
                    }
                }
                # End sgabors

                # Filtros Gestacin NC
                if($i==0){
                    if (substr($campo [$i],0,$h) =="sgpartosncs") {
                        $filtroPersonUnoSgGnc = $campo [$i];
                        $filtroPersonUnoSgGnc = $operador [$i];
                        $filtroPersonUnoSgGnc = $valor [$i];

                    }
                }

                if($i==1){
                    if (substr($campo [$i],0,$h) =="sgpartosncs") {
                        $filtroPersonDosSgGnc [0]= $campo [$i];
                        $filtroPersonDosSgGnc [1] = $operador [$i];
                        $filtroPersonDosSgGnc [2] = $valor [$i];
                    }
                }

                if($i==2){
                    if (substr($campo [$i],0,$h) =="sgpartosncs") {
                        $filtroPersonTresSgGnc [0] = $campo [$i];
                        $filtroPersonTresSgGnc [1] = $operador [$i];
                        $filtroPersonTresSgGnc [2] = $valor [$i];
                    }
                }
                # End Gestacion NC

                # Filtros Gestacin NC
                if($i==0){
                    if (substr($campo [$i],0,$h) =="sgmontas" || substr($campo [$i],0,$h) =="sglotemontas" || substr($campo [$i],0,$h) =="sgtempreprods") {
                        $filtroPersonUnoSgMontas [0] = $campo [$i];
                        $filtroPersonUnoSgMontas [1] = $operador [$i];
                        $filtroPersonUnoSgMontas [2] = $valor [$i];

                    }
                }

                if($i==1){
                    if (substr($campo [$i],0,$h) =="sgmontas" || substr($campo [$i],0,$h) =="sglotemontas" || substr($campo [$i],0,$h) =="sgtempreprods") {
                        $filtroPersonDosSgMontas [0] = $campo [$i];
                        $filtroPersonDosSgMontas [1] = $operador [$i];
                        $filtroPersonDosSgMontas [2] = $valor [$i];
                    }
                }

                if($i==2){
                    if (substr($campo [$i],0,$h) =="sgmontas" || substr($campo [$i],0,$h) =="sglotemontas" || substr($campo [$i],0,$h) =="sgtempreprods") {
                        $filtroPersonTresSgMontas [0] = $campo [$i];
                        $filtroPersonTresSgMontas [1] = $operador [$i];
                        $filtroPersonTresSgMontas [2] = $valor [$i];
                    }
                }
                # End Gestacion NC

                # Filtros detalle_trabajo_campos
                if($i==0){
                    if (substr($campo [$i],0,$h) =="detalle_trabajo_campos" || substr($campo [$i],0,$h) =="trabajocampos") {
                        $filtroPersonUnoSgTc [0] = $campo [$i];
                        $filtroPersonUnoSgTc [1] = $operador [$i];
                        $filtroPersonUnoSgTc [2] = $valor [$i];
                    }
                }

                if($i==1){
                    if (substr($campo [$i],0,$h) =="detalle_trabajo_campos" || substr($campo [$i],0,$h) =="trabajocampos") {
                        $filtroPersonDosSgTc [0] = $campo [$i];
                        $filtroPersonDosSgTc [1] = $operador [$i];
                        $filtroPersonDosSgTc [2] = $valor [$i];
                    }
                }

                if($i==2){
                    if (substr($campo [$i],0,$h) =="detalle_trabajo_campos" || substr($campo [$i],0,$h) =="trabajocampos") {
                        $filtroPersonTresSgTc [0] = $campo [$i];
                        $filtroPersonTresSgTc [1] = $operador [$i];
                        $filtroPersonTresSgTc [2] = $valor [$i];
                    }
                }
                # End detalle_trabajo_campos

                # Filtros Produccion
                if($i==0){
                    if (substr($campo [$i],0,$h) =="sglecas" || substr($campo [$i],0,$h) =="sg_potreros") {
                        $filtroPersonUnoSgLecas [0] = $campo [$i];
                        $filtroPersonUnoSgLecas [1] = $operador [$i];
                        $filtroPersonUnoSgLecas [2] = $valor [$i];
                    }
                }

                if($i==1){
                    if (substr($campo [$i],0,$h) =="sglecas" || substr($campo [$i],0,$h) =="sg_potreros") {
                        $filtroPersonDosSgLecas [0] = $campo [$i];
                        $filtroPersonDosSgLecas [1] = $operador [$i];
                        $filtroPersonDosSgLecas [2] = $valor [$i];
                    }
                }

                if($i==2){
                    if (substr($campo [$i],0,$h) =="sglecas" || substr($campo [$i],0,$h) =="sg_potreros") {
                        $filtroPersonTresSgLecas [0] = $campo [$i];
                        $filtroPersonTresSgLecas [1] = $operador [$i];
                        $filtroPersonTresSgLecas [2] = $valor [$i];
                    }
                }
                # End Produccion

                # $query->where($campo[$i],$operador[$i],$valor[$i]);
            }    
        }


        # --> Aca validamos los campos calculados.

        # Parametros para la fecha proxima de destete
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
   
        $fechaad = 'DATE_ADD(sganims.fnac, INTERVAL '.$diasDestete.' DAY)';


        # Array para cada Tabla.
        # Array donde se guardará el resultado final para cuando el viewTipo = null
        $selectColumn = [];


        # Array donde se guardará el resultado final para la Tabla TP viewTipo != null
        $columnsTablaPrincipal  = [];
        $columnsTablaTrans      = [];
        $columnsTablaSalida     = [];
        $columnsTablaPesos      = [];
        $columnsTablaPajuela    = [];
        $columnsTablaEntradaPajuela = [];
        $columnsTablaSalidaPajuela  = [];
        $columnsTablaTraslPajuela   = [];
        $columnsTablaPalps          = [];
        $columnsTablaJoinDiag       = []; # Array que almacena los elementos del Joins
        $columnsTablaCelos          = [];
        $columnsTablaServs          = [];
        $columnsTablaPrenez         = [];
        $columnsTablaJoinTempPre    = []; # Array que almacena los elementos del Joins

        $columnsTablaParto          = [];
        $columnsTablaAborto         = [];
        $columnsTablaGnc            = [];

        $columnsTablaMonta              = [];
        $columnsTablaJoinLoteMonta      = []; # Array que almacena los elementos del Joins
        $columnsTablaJoinTipoMonta      = []; # Array que almacena los elementos del joins
        $columnsTablaJoinTempMonta      = []; # Array que almacena los elementos del joins

        $columnsTablaInv = [];
        $columnsTablaJoinTC = []; # Array que almacena los elementos del Joins

        $columnsTablaProd = [];
        $columnsTablaJoinPotrero = []; # Array que almacena los elementos del Joins
        $columnsTablaJoinLoteProd = [];

        # Aca ubicamos los campos Calculados y que a su vez pueden presentarse en los
        # Filtros personalizados.


        if(!isset($viewTipo)){
            # Aca fijamos las columnas que son caluladas en un Array
            $columCal = [
                        'sganims.edadcal' =>'CONCAT(TIMESTAMPDIFF(YEAR, sganims.fnac, CURDATE()),"-",TIMESTAMPDIFF(MONTH, sganims.fnac, CURDATE()) - TIMESTAMPDIFF(YEAR, sganims.fnac, CURDATE())*12 )',
                        'sganims.edadday' => 'TIMESTAMPDIFF(DAY, sganims.fnac, CURDATE())',
                        'sganims.idacal'  => 'TIMESTAMPDIFF(DAY, sganims.fecup, CURDATE())',
                        'sgservs.tiempo_servicio' => 'IF(sgservs.serv_time is not null, sgservs.serv_time,TIMESTAMPDIFF(DAY, sgservs.fecha, CURDATE()))',
                        
                        'sganims.proxdestete'       => $fechaad,
                        'sgabors.fechaaborto'       => 'sgabors.fecr', 
                        
                        'sgpajus.fecregpaju'        => 'sgpajus.fecr',
                        'sgpajus.fnacpaju'          => 'sgpajus.fnac',
                        'sgpajus.stock'                  => 'sgpajus.cant', 
                        'sgpajus.nombrerazapaju'         => 'sgpajus.nombreraza',
                        'sgpajus.obserpaju'              => 'sgpajus.obser',

                        'entrada_pajuelas.cantentpaju'   => 'entrada_pajuelas.cant',
                        'entrada_pajuelas.obserentpaju'  => 'entrada_pajuelas.obser',

                        'sghistsalidapajus.cantsalpaju'  => 'sghistsalidapajus.cant',  
                        'sghistsalidapajus.fechsalpaj'   => 'sghistsalidapajus.fechs',
                        'sghistsalidapajus.obsersalpaju' => 'sghistsalidapajus.obser',
                        
                        'sghsals.destinosal'             => 'sghsals.destino',
                        'sghsals.pesosal'                => 'sghsals.peso',
                        'sghsals.obsersalida'            => 'sghsals.obser',
                        'sghsals.procedesal'             => 'sghsals.procede',
                       
                        'sgpesos.difdiapeso'             => 'sgpesos.difdia',
                        'sgpesos.fechapeso'              => 'sgpesos.fecha',

                        'sgtransferencias.destinotrans'  => 'sgtransferencias.destino',
                        'sgtransferencias.obsertrans'    => 'sgtransferencias.obser',
                        'sgtransferencias.edadtransf'    => 'sgtransferencias.edad',
                        'sgtransferencias.fecstrans'     => 'sgtransferencias.fecs',
                        'sgcondicioncorporals.cctrans'   => 'sgcondicioncorporals.nombre_condicion',
                        'sgtransferencias.pesoactualtrans' =>  'sgtransferencias.pesoactual',
                        'sgtransferencias.edadtrans'       => 'sgtransferencias.edad',

                        'traslado_pajus.fechatraslpaju'  => 'traslado_pajus.fechs',
                        'traslado_pajus.procedepaju'     => 'traslado_pajus.procede', 
                        'traslado_pajus.canttraslpaju'   => 'traslado_pajus.cant',
                        'traslado_pajus.destinopaju'     => 'traslado_pajus.destino',   
                        'traslado_pajus.obsertraspaju'   => 'traslado_pajus.obser',
                        

                        'sgpalps.palpador'               => 'sgpalps.resp',
                        'sgpalps.fechrpalp'              => 'sgpalps.fechr',
                        'sgdiagnosticpalpaciones.estadovientre' => 'sgdiagnosticpalpaciones.nombre',

                        'sgcelos.diascelos'              => 'sgcelos.dias',
                        'sgcelos.intdiaabicelos'         => 'sgcelos.intdiaabi', 

                        'sgservs.fechains'              => 'sgservs.fecha',
                        'sgservs.edadserv'              => 'sgservs.edad',
                        'sgservs.pesoserv'              => 'sgservs.peso',
                        'sgservs.nomiserv'              => 'sgservs.nomi',
                      # 'sgtempreprods.nombretempserv'  => 'sgtempreprods.nombre',
                        'sgtipologias.nombre_tipologiaserv' => 'sgtipologias.nombre_tipologia',
                        
                        'sgprenhez_historicos.nomipre'      => 'sgprenhez_historicos.nomi',
                        'sgprenhez_historicos.intdiaabipre' => 'sgprenhez_historicos.intdiaabi',
                        'sgprenhez_historicos.mesescal'         => 'IF(sgprenhez_historicos.pre_culminada is null, TIMESTAMPDIFF(MONTH, sgprenhez_historicos.fepre, CURDATE()),"")', 
                        'sgprenhez_historicos.dias_prenezcal'   => 'IF(sgprenhez_historicos.pre_culminada is null, TIMESTAMPDIFF(DAY, sgprenhez_historicos.fepre, CURDATE()),"")',
                      # 'sgtempreprods.nombrepre'           => 'sgtempreprods.nombre',
                        
                        'sgpartos.edadparto'             => 'sgpartos.edad',
                        'sgpartos.partoanterior'         => 'sgpartos.fecup',    
                        'sgpartos.sexoc1'                => 'sgpartos.sexo',
                      # 'sgtempreprods.nombreparto'      => 'sgtempreprods.nombre',
                        'sgpartos.color_pelajec1'        => 'sgpartos.color_pelaje',
                       
                        'sgpartosncs.causagnc'           => 'sgpartosncs.causa',
                        'sgpartosncs.obsergnc'           => 'sgpartosncs.obser',
                        'sgtempreprods.nombregnc'        => 'sgtempreprods.nombre',
                        
                        'sgabors.fecraborto'            => 'sgabors.fecr',
                        'sgabors.causaaborto'           => 'sgabors.causa',
                        'sgabors.diapaborto'            => 'sgabors.diap',        
                        'sgabors.obseraborto'           => 'sgabors.obser',
                       # 'sgtempreprods.nombreaborto'    => 'sgtempreprods.nombre',

                       # 'sgtempreprods.nombremonta'     => 'sgtempreprods.nombre',

                        'sglecas.diaentrepesaje'        => 'sglecas.difdia',  
                        'sg_potreros.potrero'           => 'sg_potreros.nombre',
                        'sglotes.nombre_lote'           => 'sglotes.nombre_lote',

                        #'sgmontas.idtipoentrante'      => 'sgtipologias.nomenclatura',

                        'sgtipologias.nomenclatura'     => 'sgtipologias.nomenclatura',

                        'detalle_trabajo_campos.palpadortc'     => 'detalle_trabajo_campos.resp',
                        'detalle_trabajo_campos.diagnostico_statustc'=>'detalle_trabajo_campos.diagnostico_status',
                        'trabajocampos.nombre'                  => 'trabajocampos.nombre',    
                        'trabajocampos.fi'                      => 'trabajocampos.fi',
                        'trabajocampos.ff'                      => 'trabajocampos.ff',    
                        'trabajocampos.nota'                    => 'trabajocampos.nota',
                        'trabajocampos.obs_lote'                => 'trabajocampos.obs_lote',
                        'trabajocampos.obs_general'             => 'trabajocampos.obs_general'
            ];
              
            foreach ($arrColumns as $columna) {
                # 1. Verifica si la columna existe como clave en el array $expresiones
                if (array_key_exists($columna, $columCal)) {
                    # 1.1 Ubicamos la posición del campo definido por punto
                    $i = strpos($columna,'.');
                    # 2. Si existe, agrega la expresión SQL del segundo array
                    
                    # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                    $selectColumn[] =  DB::raw($columCal[$columna]. ' as ' . substr($columna,$i+1) ); #$columna
                } else {
                    // 3. Si no existe, agrega el nombre de la columna original
                    $selectColumn[] = $columna;
                }
            }

            # Para Validar los Filtros
            if(!is_null($filterArray)){
                # Contamos cuantos filtros vienen en el array
                $countFilter = count($filterArray);

                # Obtendremos el request de los filtros personalizados.
                $campo      = [];
                $operador   = [];
                $valor      = [];
            
                for ($i=0; $i < $countFilter; $i++) { 
                    foreach ($filterArray[$i] as $key => $value) {

                        if ($key=="campo") {
                            $campo [$i] = $value;
                        }

                        if ($key=="operador") {
                                
                            $operador [$i] = $value;
                        }

                        if ($key=="valor") {
                            
                            $valor [$i] = $value;

                            if ($campo [$i] =="sganims.sexo") {
                                if ($valor [$i] =="H") {
                                    $valor [$i] = 0;
                                } else {
                                    $valor [$i] = 1;
                                }
                            }
                        }
                    } 
                    # Validamos si en los filtros personalizados tiene valores calculados
                    if (array_key_exists($campo [$i], $columCal)) {
                         
                            # 1.1 Ubicamos la posición del campo definido por punto
                            $j = strpos($campo [$i],'.');
                            # 2. Si existe, agrega la expresión SQL del segundo array
                    
                            # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                            $campo [$i] =  DB::raw($columCal[$campo [$i]]); #$columna
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $campo [$i] = $campo [$i];
                    }                 
                }
            } # End if
        }else{

            # Se tomaran los campos calculados para cada Tabla
            # Aca fijamos las columnas que son caluladas en un Array
                $columCalTp = [
                    'sganims.edadcal' =>'CONCAT(TIMESTAMPDIFF(YEAR, sganims.fnac, CURDATE()),"-",TIMESTAMPDIFF(MONTH, sganims.fnac, CURDATE()) - TIMESTAMPDIFF(YEAR, sganims.fnac, CURDATE())*12 )',
                    'sganims.edadday' => 'TIMESTAMPDIFF(DAY, sganims.fnac, CURDATE())',
                    'sganims.idacal'  => 'TIMESTAMPDIFF(DAY, sganims.fecup, CURDATE())',
                    'sganims.proxdestete'       => $fechaad
                            
                            ];
                           
                foreach ($selectColumnTp as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalTp)) {
                        # 1.1 Ubicamos la posición del campo definido por punto
                        $i = strpos($columna,'.');
                        # 2. Si existe, agrega la expresión SQL del segundo array
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $columnsTablaPrincipal[] =  DB::raw($columCalTp[$columna]. ' as ' . substr($columna,$i+1) ); #$columna
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $columnsTablaPrincipal[] = $columna;
                    }
                }

            # Campos Calculados Transferencias

                # Aca fijamos las columnas que son caluladas en un Array
                $columCalTrans = [
                            'sgtransferencias.destinotrans'     => 'destino',
                            'sgtransferencias.obsertrans'       => 'obser',
                            'sgtransferencias.fecstrans'        => 'fecs',
                            'sgcondicioncorporals.cctrans'      => 'nombre_condicion',
                            'sgtransferencias.pesoactualtrans'  => 'pesoactual',
                            'sgtransferencias.edadtrans'        => 'edad'
                            ];
                  
                foreach ($selectColumnTrans as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalTrans)) {
                        $columnsTablaTrans[] =  DB::raw($columCalTrans[$columna]);
                        #$columna
                    } else {
                        # Si la columna no existe en el array, extrae solo el campo
                        $g = strpos($columna,'.');
                        $columnsTablaTrans[] = substr($columna,$g+1);
                    }
                }

                # Campos calculados para los filtros
                # 1
                
                if (count($filtroPersonUnoTrans)>0){
                    if(array_key_exists($filtroPersonUnoTrans[0], $columCalTrans)) {
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoTrans[0] =  DB::raw($columCalTrans[$filtroPersonUnoTrans[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoTrans[0],'.');
                        $filtroPersonUnoTrans[0] = substr($filtroPersonUnoTrans[0],$j+1);
                    }   
                }  

                
                # 2
                if (count($filtroPersonDosTrans)>0) {
                    if(array_key_exists($filtroPersonDosTrans[0], $columCalTrans)) {

                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosTrans[0] =  DB::raw($columCalTrans[$filtroPersonDosTrans[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosTrans[0],'.');
                        $filtroPersonDosTrans[0] = substr($filtroPersonDosTrans[0],$j+1);
                    }
                }
                    
                # 3
                if (count($filtroPersonTresTrans)>0) {
                    if(array_key_exists($filtroPersonTresTrans[0], $columCalTrans)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresTrans[0] =  DB::raw($columCalTrans[$filtroPersonTresTrans[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonTresTrans[0],'.');
                        $filtroPersonTresTrans[0] = substr($filtroPersonTresTrans[0], $j+1);
                    }

                }
            # End.
            
            # Campos Calculados Historial de Salida
                $columCalSalida = [
                    'sghsals.destinosal'             => 'destino',
                    'sghsals.pesosal'                => 'peso',
                    'sghsals.obsersalida'            => 'obser',
                    'sghsals.procedesal'             => 'procede'
                ];

                  
                foreach ($selectColumnSalida as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalSalida)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaSalida[] =  DB::raw($columCalSalida[$columna]);
                        #$columna
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaSalida[] = substr($columna,$g+1);
                    }
                }

                # Campos calculados para los filtros
                
                # 1
                if (count($filtroPersonUnoSal)>0){
                    if(array_key_exists($filtroPersonUnoSal[0], $columCalSalida)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSal[0] =  DB::raw($columCalSalida[$filtroPersonUnoSal[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSal[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSal[0] = substr($filtroPersonUnoSal[0], $j+1);
                    }   
                }  

                
                # 2
                if (count($filtroPersonDosSal)>0) {
                    if(array_key_exists($filtroPersonDosSal[0], $columCalSalida)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSal[0] =  DB::raw($columCalSalida[$filtroPersonDosSal[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSal[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSal[0] = substr($filtroPersonDosSal[0], $j+1);
                    }
                }
                    
                # 3
                if (count($filtroPersonTresSal)>0) {
                    if(array_key_exists($filtroPersonTresSal[0], $columCalSalida)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSal[0] =  DB::raw($columCalSalida[$filtroPersonTresSal[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSal[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSal[0] = substr($filtroPersonTresSal[0], $j+1);
                    }

                }
            # End.

            # Campos Calculados Pesos
                $columCalPeso = [
                    'sgpesos.difdiapeso'    => 'difdia',
                    'sgpesos.fechapeso'     => 'fecha'
                ];

                foreach ($selectColumnPesos as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalPeso)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaPesos[] =  DB::raw($columCalPeso[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaPesos[] = substr($columna,$g+1);
                    }
                }

                # Campos calculados para los filtros
                # 1
                if (count($filtroPersonUnoPesos)>0){
                    if(array_key_exists($filtroPersonUnoPesos[0], $columCalPeso)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoPesos[0] =  DB::raw($columCalPeso[$filtroPersonUnoPesos[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoPesos[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoPesos[0] = substr($filtroPersonUnoPesos[0], $j+1);
                    }   
                }  

                
                # 2
                if (count($filtroPersonDosPesos)>0) {
                    if(array_key_exists($filtroPersonDosPesos[0], $columCalPeso)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosPesos[0] =  DB::raw($columCalPeso[$filtroPersonDosPesos[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosPesos[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosPesos[0] = substr($filtroPersonDosPesos[0], $j+1);
                    }
                }
                    
                # 3
                if (count($filtroPersonTresPesos)>0) {
                    if(array_key_exists($filtroPersonTresPesos[0], $columCalPeso)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresPesos[0] =  DB::raw($columCalPeso[$filtroPersonTresPesos[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresPesos[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresPesos[0] = substr($filtroPersonTresPesos[0], $j+1);
                    }

                }
            # End.    
            
            # Campos para Pajuela
               $columCalPajuela = [
                    'sgpajus.fecregpaju'        => 'fecr',
                    'sgpajus.fnacpaju'          => 'fnac',
                    'sgpajus.stock'             => 'cant', 
                    'sgpajus.nombrerazapaju'    => 'nombreraza',
                    'sgpajus.obserpaju'         => 'obser'
                ];
           
                foreach ($selectColumnPaju as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalPajuela)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaPajuela[] =  DB::raw($columCalPajuela[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaPajuela[] = substr($columna,$g+1);
                    }
                }

                # Campos calculados para los filtros
                # 1
                if (count($filtroPersonUnoPaju)>0){
                    if(array_key_exists($filtroPersonUnoPaju[0], $columCalPajuela)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoPaju[0] =  DB::raw($columCalPajuela[$filtroPersonUnoPaju[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoPaju[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoPaju[0] = substr($filtroPersonUnoPaju[0], $j+1);
                    }   
                }  
                
                # 2
                if (count($filtroPersonDosPaju)>0) {
                    if(array_key_exists($filtroPersonDosPaju[0], $columCalPajuela)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosPaju[0] =  DB::raw($columCalPajuela[$filtroPersonDosPaju[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosPaju[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosPaju[0] = substr($filtroPersonDosPaju[0], $j+1);
                    }
                }
                    
                # 3
                if (count($filtroPersonTresPaju)>0) {
                    if(array_key_exists($filtroPersonTresPaju[0], $columCalPajuela)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresPaju[0] =  DB::raw($columCalPajuela[$filtroPersonTresPaju[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresPaju[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresPaju[0] = substr($filtroPersonTresPaju[0], $j+1);
                    }

                }  
            # End 

            # Campos Entrada de Pajuela
                $columCalEntradaPajuela = [
                    'entrada_pajuelas.cantentpaju'   => 'cant',
                    'entrada_pajuelas.obserentpaju'  => 'obser'
                ];

                foreach ($selectColumnEntradaPaju as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalEntradaPajuela)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaEntradaPajuela[] =  DB::raw($columCalEntradaPajuela[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaEntradaPajuela[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (count($filtroPersonUnoEntPaju)>0){
                    if(array_key_exists($filtroPersonUnoEntPaju[0], $columCalEntradaPajuela)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoEntPaju[0] =  DB::raw($columCalEntradaPajuela[$filtroPersonUnoEntPaju[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoEntPaju[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoEntPaju[0] = substr($filtroPersonUnoEntPaju[0], $j+1);
                    }   
                }  
                
                # 2
                if (count($filtroPersonDosEntPaju)>0) {
                    if(array_key_exists($filtroPersonDosEntPaju[0], $columCalEntradaPajuela)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosEntPaju[0] =  DB::raw($columCalEntradaPajuela[$filtroPersonDosEntPaju[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosEntPaju[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosEntPaju[0] = substr($filtroPersonDosEntPaju[0], $j+1);
                    }
                }
                    
                # 3
                if (count($filtroPersonTresEntPaju)>0) {
                    if(array_key_exists($filtroPersonTresEntPaju[0], $columCalEntradaPajuela)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresEntPaju[0] =  DB::raw($columCalEntradaPajuela[$filtroPersonTresEntPaju[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresEntPaju[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresEntPaju[0] = substr($filtroPersonTresEntPaju[0], $j+1);
                    }

                } 
            # End

            # Campos Salida de Pajuela
                $columCalSalidaPajuela = [
                    'sghistsalidapajus.cantsalpaju'  => 'cant',  
                    'sghistsalidapajus.fechsalpaj'   => 'fechs',
                    'sghistsalidapajus.obsersalpaju' => 'obser'
                ];

                foreach ($selectColumnSalidaPaju as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalSalidaPajuela)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaSalidaPajuela[] =  DB::raw($columCalSalidaPajuela[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaSalidaPajuela[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (count($filtroPersonUnoSalPaju)>0){
                    if(array_key_exists($filtroPersonUnoSalPaju[0], $columCalSalidaPajuela)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSalPaju[0] =  DB::raw($columCalSalidaPajuela[$filtroPersonUnoSalPaju[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSalPaju[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSalPaju[0] = substr($filtroPersonUnoSalPaju[0], $j+1);
                    }   
                }  
                
                # 2
                if (count($filtroPersonDosSalPaju)>0) {
                    if(array_key_exists($filtroPersonDosSalPaju[0], $columCalSalidaPajuela)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSalPaju[0] =  DB::raw($columCalSalidaPajuela[$filtroPersonDosSalPaju[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSalPaju[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSalPaju[0] = substr($filtroPersonDosSalPaju[0], $j+1);
                    }
                }
                    
                # 3
                if (count($filtroPersonTresSalPaju)>0) {
                    if(array_key_exists($filtroPersonTresSalPaju[0], $columCalSalidaPajuela)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSalPaju[0] =  DB::raw($columCalSalidaPajuela[$filtroPersonTresSalPaju[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSalPaju[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSalPaju[0] = substr($filtroPersonTresSalPaju[0], $j+1);
                    }

                } 

            # End    

            # Campos Traslado de Pajuela
                $columCalTraslPajuela = [
                    'traslado_pajus.fechatraslpaju'  => 'fechs',
                    'traslado_pajus.procedepaju'     => 'procede', 
                    'traslado_pajus.canttraslpaju'   => 'cant',
                    'traslado_pajus.destinopaju'     => 'destino',   
                    'traslado_pajus.obsertraspaju'   => 'obser'
                ];

                foreach ($selectColumnTraslPaju as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalTraslPajuela)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaTraslPajuela[] =  DB::raw($columCalTraslPajuela[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaTraslPajuela[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (count($filtroPersonUnoTraslPaju)>0){
                    if(array_key_exists($filtroPersonUnoTraslPaju[0], $columCalTraslPajuela)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoTraslPaju[0] =  DB::raw($columCalTraslPajuela[$filtroPersonUnoTraslPaju[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoTraslPaju[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoTraslPaju[0] = substr($filtroPersonUnoTraslPaju[0], $j+1);
                    }   
                }  
                
                # 2
                if (count($filtroPersonDosTraslPaju)>0) {
                    if(array_key_exists($filtroPersonDosTraslPaju[0], $columCalTraslPajuela)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosTraslPaju[0] =  DB::raw($columCalTraslPajuela[$filtroPersonDosTraslPaju[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosTraslPaju[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosTraslPaju[0] = substr($filtroPersonDosTraslPaju[0], $j+1);
                    }
                }
                    
                # 3
                if (count($filtroPersonTresTraslPaju)>0) {
                    if(array_key_exists($filtroPersonTresTraslPaju[0], $columCalTraslPajuela)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresTraslPaju[0] =  DB::raw($columCalTraslPajuela[$filtroPersonTresTraslPaju[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresTraslPaju[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresTraslPaju[0] = substr($filtroPersonTresTraslPaju[0], $j+1);
                    }

                }
            # End.    

            # Campos Palpación

                $columCalPalp = [
                    'sgpalps.palpador'   => 'resp',
                    'sgpalps.fechrpalp'  => 'fechr',
                    'sgdiagnosticpalpaciones.estadovientre' => 'nombre'
                ];

                foreach ($selectColumnPalps as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalPalp)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaPalps[] =  DB::raw($columCalPalp[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaPalps[] = substr($columna,$g+1);
                    }
                }

             
                # 1
                if (count($filtroPersonUnoSgPalps)>0){
                    if(array_key_exists($filtroPersonUnoSgPalps[0], $columCalPalp)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgPalps[0] =  DB::raw($columCalPalp[$filtroPersonUnoSgPalps[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgPalps[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgPalps[0] = substr($filtroPersonUnoSgPalps[0], $j+1);
                    }   
                }  
                
                # 2
                if (count($filtroPersonDosSgPalps)>0) {
                    if(array_key_exists($filtroPersonDosSgPalps[0], $columCalPalp)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgPalps[0] =  DB::raw($columCalPalp[$filtroPersonDosSgPalps[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgPalps[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgPalps[0] = substr($filtroPersonDosSgPalps[0], $j+1);
                    }
                }
                    
                # 3
                if (count($filtroPersonTresSgPalps)>0) {
                    if(array_key_exists($filtroPersonTresSgPalps[0], $columCalPalp)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgPalps[0] =  DB::raw($columCalPalp[$filtroPersonTresSgPalps[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgPalps[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgPalps[0] = substr($filtroPersonTresSgPalps[0], $j+1);
                    }

                }

                $columCalJoinDiag = [
                    'sgdiagnosticpalpaciones.estadovientre' => 'sgdiagnosticpalpaciones.nombre'
                ];
                
                foreach ($fromTablaJoinDiag as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalJoinDiag)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                            
                        $columnsTablaJoinDiag[] =  DB::raw($columCalJoinDiag[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaJoinDiag[] = substr($columna,$g+1);
                    }
                }
            # End

            # Campo Celos 
                $columCalCelos = [
                    'sgcelos.diascelos'      => 'dias',
                    'sgcelos.intdiaabicelos' => 'intdiaabi' 
                ];

                foreach ($selectColumnCelos as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalCelos)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaCelos[] =  DB::raw($columCalCelos[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaCelos[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (count($filtroPersonUnoSgCelos)>0){
                    if(array_key_exists($filtroPersonUnoSgCelos[0], $columCalCelos)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgCelos[0] =  DB::raw($columCalCelos[$filtroPersonUnoSgCelos[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgCelos[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgCelos[0] = substr($filtroPersonUnoSgCelos[0], $j+1);
                    }   
                }  
                
                # 2
                if (count($filtroPersonDosSgCelos)>0) {
                    if(array_key_exists($filtroPersonDosSgCelos[0], $columCalCelos)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgCelos[0] =  DB::raw($columCalCelos[$filtroPersonDosSgCelos[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgCelos[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgCelos[0] = substr($filtroPersonDosSgCelos[0], $j+1);
                    }
                }
                    
                # 3
                if (count($filtroPersonTresSgCelos)>0) {
                    if(array_key_exists($filtroPersonTresSgCelos[0], $columCalCelos)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgCelos[0] =  DB::raw($columCalCelos[$filtroPersonTresSgCelos[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgCelos[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgCelos[0] = substr($filtroPersonTresSgCelos[0], $j+1);
                    }

                }
            # End.    
         
            # Campo Servs
                $columCalServs = [
                    'sgservs.tiempo_servicio' => 'IF(serv_time is not null, serv_time,TIMESTAMPDIFF(DAY, fecha, CURDATE()))',
                    'sgservs.fechains'              => 'fecha',
                    'sgservs.edadserv'              => 'edad',
                    'sgservs.pesoserv'              => 'peso',
                    'sgservs.nomiserv'              => 'nomi',
                ];

                foreach ($selectColumnServs as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalServs)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaServs[] =  DB::raw($columCalServs[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaServs[] = substr($columna,$g+1);
                    }
                }

      
                # 1
                if (count($filtroPersonUnoSgservs)>0){
                    if(array_key_exists($filtroPersonUnoSgservs[0], $columCalServs)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgservs[0] =  DB::raw($columCalServs[$filtroPersonUnoSgservs[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgservs[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgservs[0] = substr($filtroPersonUnoSgservs[0], $j+1);
                    }   
                }  
                
                # 2
                if (count($filtroPersonDosSgservs)>0) {
                    if(array_key_exists($filtroPersonDosSgservs[0], $columCalServs)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgservs[0] =  DB::raw($columCalServs[$filtroPersonDosSgservs[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgservs[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgservs[0] = substr($filtroPersonDosSgservs[0], $j+1);
                    }
                }
                    
                # 3
                if (count($filtroPersonTresSgservs)>0) {
                    if(array_key_exists($filtroPersonTresSgservs[0], $columCalServs)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgservs[0] =  DB::raw($columCalServs[$filtroPersonTresSgservs[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgservs[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgservs[0] = substr($filtroPersonTresSgservs[0], $j+1);
                    }

                }
            # End     

            # Campo Prenez
                $columCalPrenez = [
                    'sgprenhez_historicos.nomipre'      => 'nomi',
                    'sgprenhez_historicos.intdiaabipre' => 'intdiaabi',
                    'sgprenhez_historicos.mesescal'         => 'IF(pre_culminada is null, TIMESTAMPDIFF(MONTH, fepre, CURDATE()),"")', 
                    'sgprenhez_historicos.dias_prenezcal'   => 'IF(pre_culminada is null, TIMESTAMPDIFF(DAY, fepre, CURDATE()),"")'
                ];

                foreach ($selectColumnPrenez as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalPrenez)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaPrenez[] =  DB::raw($columCalPrenez[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaPrenez[] = substr($columna,$g+1);
                    }
                }


                # 1
                if (count($filtroPersonUnoSgPrenez)>0){
                    if(array_key_exists($filtroPersonUnoSgPrenez[0], $columCalPrenez)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgPrenez[0] =  DB::raw($columCalPrenez[$filtroPersonUnoSgPrenez[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgPrenez[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgPrenez[0] = substr($filtroPersonUnoSgPrenez[0], $j+1);
                    }   
                }  
                
                # 2
                if (count($filtroPersonDosSgPrenez)>0) {
                    if(array_key_exists($filtroPersonDosSgPrenez[0], $columCalPrenez)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgPrenez[0] =  DB::raw($columCalPrenez[$filtroPersonDosSgPrenez[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgPrenez[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgPrenez[0] = substr($filtroPersonDosSgPrenez[0], $j+1);
                    }
                }
                    
                # 3
                if (count($filtroPersonTresSgPrenez)>0) {
                    if(array_key_exists($filtroPersonTresSgPrenez[0], $columCalPrenez)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgPrenez[0] =  DB::raw($columCalPrenez[$filtroPersonTresSgPrenez[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgPrenez[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgPrenez[0] = substr($filtroPersonTresSgPrenez[0], $j+1);
                    }

                }

                $columCalJoinTempPrenez = [
                    'sgtempreprods.nombrepre'  => 'sgtempreprods.nombre',
                ];
                
                foreach ($fromTablaJoinDiag as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalJoinTempPrenez)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                            
                        $columnsTablaJoinTempPre[] =  DB::raw($columCalJoinTempPrenez[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaJoinTempPre[] = substr($columna,$g+1);
                    }
                }

            # End  

            # Campo Partos
                $columCalPartos = [
                    'sgpartos.edadparto'             => 'edad',
                    'sgpartos.partoanterior'         => 'fecup',    
                    'sgpartos.sexoc1'                => 'sexo',
                    'sgpartos.color_pelajec1'        => 'color_pelaje'
                ];

                foreach ($selectColumnPartos as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalPartos)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaParto[] =  DB::raw($columCalPartos[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaParto[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (count($filtroPersonUnoSgPartos)>0){
                    if(array_key_exists($filtroPersonUnoSgPartos[0], $columCalPartos)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgPartos[0] =  DB::raw($columCalPartos[$filtroPersonUnoSgPartos[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgPartos[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgPartos[0] = substr($filtroPersonUnoSgPartos[0], $j+1);
                    }   
                }  
                
                # 2
                if (count($filtroPersonDosSgPartos)>0) {
                    if(array_key_exists($filtroPersonDosSgPartos[0], $columCalPartos)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgPartos[0] =  DB::raw($columCalPartos[$filtroPersonDosSgPartos[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgPartos[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgPartos[0] = substr($filtroPersonDosSgPartos[0], $j+1);
                    }
                }
                    
                # 3
                if (count($filtroPersonTresSgPartos)>0) {
                    if(array_key_exists($filtroPersonTresSgPartos[0], $columCalPartos)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgPartos[0] =  DB::raw($columCalPartos[$filtroPersonTresSgPartos[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgPartos[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgPartos[0] = substr($filtroPersonTresSgPartos[0], $j+1);
                    }

                }

            # End   

            # Campo Abortos
                $columCalAbortos = [
                    'sgabors.fecraborto'            => 'fecr',
                    'sgabors.causaaborto'           => 'causa',
                    'sgabors.diapaborto'            => 'diap',        
                    'sgabors.obseraborto'           => 'obser'
                ];

                foreach ($selectColumnAbortos as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalAbortos)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaAborto[] =  DB::raw($columCalAbortos[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaAborto[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (count($filtroPersonUnoSgAbortos)>0){
                    if(array_key_exists($filtroPersonUnoSgAbortos[0], $columCalAbortos)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgAbortos[0] =  DB::raw($columCalAbortos[$filtroPersonUnoSgAbortos[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgAbortos[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgAbortos[0] = substr($filtroPersonUnoSgAbortos[0], $j+1);
                    }   
                }  
                
                # 2
                if (count($filtroPersonDosSgAbortos)>0) {
                    if(array_key_exists($filtroPersonDosSgAbortos[0], $columCalAbortos)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgAbortos[0] =  DB::raw($columCalAbortos[$filtroPersonDosSgAbortos[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgAbortos[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgAbortos[0] = substr($filtroPersonDosSgAbortos[0], $j+1);
                    }
                }
                    
                # 3
                if (count($filtroPersonTresSgAbortos)>0) {
                    if(array_key_exists($filtroPersonTresSgAbortos[0], $columCalAbortos)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgAbortos[0] =  DB::raw($columCalAbortos[$filtroPersonTresSgAbortos[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgAbortos[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgAbortos[0] = substr($filtroPersonTresSgAbortos[0], $j+1);
                    }
                }    

            # End    

            # Campo Gestacion No Culminada

                $columCalGestacionNC = [
                    'sgpartosncs.fecregistro' => 'fecregistro', 
                    'sgpartosncs.causa'       => 'causa',  
                    'sgpartosncs.diaprenez'   => 'diaprenez',
                    'sgpartosncs.obsergnc'    => 'obsergnc'
                ];

                foreach ($selectColumnGestaNC as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalGestacionNC)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaGnc[] =  DB::raw($columCalGestacionNC[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaGnc[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (count($filtroPersonUnoSgGnc)>0){
                    if(array_key_exists($filtroPersonUnoSgGnc[0], $columCalGestacionNC)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgGnc[0] =  DB::raw($columCalGestacionNC[$filtroPersonUnoSgGnc[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgGnc[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgGnc[0] = substr($filtroPersonUnoSgGnc[0], $j+1);
                    }   
                }  
                
                # 2
                if (count($filtroPersonDosSgGnc)>0) {
                    if(array_key_exists($filtroPersonDosSgGnc[0], $columCalGestacionNC)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgGnc[0] =  DB::raw($columCalGestacionNC[$filtroPersonDosSgGnc[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgGnc[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgGnc[0] = substr($filtroPersonDosSgGnc[0], $j+1);
                    }
                }
                    
                # 3
                if (count($filtroPersonTresSgGnc)>0) {
                    if(array_key_exists($filtroPersonTresSgGnc[0], $columCalGestacionNC)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgGnc[0] =  DB::raw($columCalGestacionNC[$filtroPersonTresSgGnc[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgGnc[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgGnc[0] = substr($filtroPersonTresSgGnc[0], $j+1);
                    }
                }  

            # End 

            # Campo Monta 
                $columCalMonta = [
                    'sgmontas.fecreg'  => 'fecreg',
                    'sgmontas.finim'   => 'finim' ,
                    'sgmontas.ffinm'   => 'ffinm',
                    'sgmontas.idtipoentrante'     => 'nomenclatura', 
                    'sgmontas.tipologia_salida'     => 'tipologia_salida',
                    'sglotemontas.nombre_lote'      => 'nombre_lote',
                    
                    'sgtempreprods.nombremonta'     => 'nombre',
                    'sgtempreprods.fecini'          => 'fecini',
                    'sgtempreprods.fecfin'          => 'fecfin',
                    'sgtempreprods.fecdefcierre'    => 'fecdefcierre'   
                ];
    
                
                foreach ($selectColumnMonta as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalMonta)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaMonta[] =  DB::raw($columCalMonta[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaMonta[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (count($filtroPersonUnoSgMontas)>0){
                    if(array_key_exists($filtroPersonUnoSgMontas[0], $columCalMonta)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgMontas[0] =  DB::raw($columCalMonta[$filtroPersonUnoSgMontas[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgMontas[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgMontas[0] = substr($filtroPersonUnoSgMontas[0], $j+1);
                    }   
                }  
                
                # 2
                if (count($filtroPersonDosSgMontas)>0) {
                    if(array_key_exists($filtroPersonDosSgMontas[0], $columCalMonta)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgMontas[0] =  DB::raw($columCalMonta[$filtroPersonDosSgMontas[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgMontas[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgMontas[0] = substr($filtroPersonDosSgMontas[0], $j+1);
                    }
                }
                    
                # 3
                if (count($filtroPersonTresSgMontas)>0) {
                    if(array_key_exists($filtroPersonTresSgMontas[0], $columCalMonta)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgMontas[0] =  DB::raw($columCalMonta[$filtroPersonTresSgMontas[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgMontas[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgMontas[0] = substr($filtroPersonTresSgMontas[0], $j+1);
                    }
                }  

                $columCalLoteMonta = [
                      'sglotemontas.nombre_lote' =>   'sglotemontas.nombre_lote'
                ];
                
                foreach ($fromTablaJoiMonta_Lote as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalLoteMonta)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                            
                        $columnsTablaJoinLoteMonta[] =  DB::raw($columCalLoteMonta[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaJoinLoteMonta[] = substr($columna,$g+1);
                    }
                }
                
                
                $columCalTipoMonta = [
                    'sgtipologias.nomenclatura' => 'sgtipologias.nomenclatura'
                ];
              

                foreach ($fromTablaJoiMonta_Tipo as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalTipoMonta)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                            
                        $columnsTablaJoinTipoMonta[] =  DB::raw($columCalTipoMonta[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaJoinTipoMonta[] = substr($columna,$g+1);
                    }
                }
                

                $columCalTempMonta = [
                    'sgtempreprods.nombremonta'     => 'sgtempreprods.nombremonta', 
                    'sgtempreprods.fecini'          => 'sgtempreprods.fecini',
                    'sgtempreprods.fecfin'          => 'sgtempreprods.fecfin',
                    'sgtempreprods.fecdefcierre'    => 'sgtempreprods.fecdefcierre'
                ];
                
                foreach ($fromTablaJoiMonta_Temp as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalTempMonta)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                            
                        $columnsTablaJoinTempMonta[] =  DB::raw($columCalTempMonta[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaJoinTempMonta[] = substr($columna,$g+1);
                    }
                }

            # End 


            # Campo Inventario
            
                $columCalInv = [
                    'detalle_trabajo_campos.palpadortc'     => 'resp',
                    'detalle_trabajo_campos.diagnostico_statustc'=>'diagnostico_status',
                    'trabajocampos.nombre'                  => 'nombre',    
                    'trabajocampos.fi'                      => 'fi',
                    'trabajocampos.ff'                      => 'ff',    
                    'trabajocampos.nota'                    => 'nota',
                    'trabajocampos.obs_lote'                => 'obs_lote',
                    'trabajocampos.obs_general'             => 'obs_general'
                ];

                foreach ($selectColumnTrabCampo as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalInv)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaInv[] =  DB::raw($columCalInv[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaInv[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (count($filtroPersonUnoSgTc)>0){
                    if(array_key_exists($filtroPersonUnoSgTc[0], $columCalInv)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgTc[0] =  DB::raw($columCalInv[$filtroPersonUnoSgTc[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgTc[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgTc[0] = substr($filtroPersonUnoSgTc[0], $j+1);
                    }   
                }  
                
                # 2
                if (count($filtroPersonDosSgTc)>0) {
                    if(array_key_exists($filtroPersonDosSgTc[0], $columCalInv)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgTc[0] =  DB::raw($columCalInv[$filtroPersonDosSgTc[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgTc[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgTc[0] = substr($filtroPersonDosSgTc[0], $j+1);
                    }
                }
                    
                # 3
                if (count($filtroPersonTresSgTc)>0) {
                    if(array_key_exists($filtroPersonTresSgTc[0], $columCalInv)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgTc[0] =  DB::raw($columCalInv[$filtroPersonTresSgTc[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgTc[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgTc[0] = substr($filtroPersonTresSgTc[0], $j+1);
                    }
                }


                $columCalTC = [
                    'trabajocampos.nombre'  => 'trabajocampos.nombre',
                    'trabajocampos.fi'      => 'trabajocampos.fi',
                    'trabajocampos.ff'      => 'trabajocampos.ff',
                    'trabajocampos.nota'    => 'trabajocampos.nota',
                    'trabajocampos.obs_lote'     => 'trabajocampos.obs_lote',
                    'trabajocampos.obs_general'  => 'trabajocampos.obs_general'
                ];
    
                
                foreach ($fromTablaJoinTrabCampo_Temp as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalTC)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaJoinTC[] =  DB::raw($columCalTC[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaJoinTC[] = substr($columna,$g+1);
                    }
                }
            # End 

            # Campo Produccion
                
                $columCalProd = [
                    'sglecas.diaentrepesaje'        => 'difdia',  
                    'sg_potreros.potrero'           => 'nombre',
                    'sglotes.nombre_lote'           => 'nombre_lote'
                ];

                foreach ($selectColumnLeca as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalProd)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaProd[] =  DB::raw($columCalProd[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaProd[] = substr($columna,$g+1);
                    }
                }

                # 1
                if (count($filtroPersonUnoSgLecas)>0){
                    if(array_key_exists($filtroPersonUnoSgLecas[0], $columCalProd)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonUnoSgLecas[0] =  DB::raw($columCalProd[$filtroPersonUnoSgLecas[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonUnoSgLecas[0],'.');
                        // 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonUnoSgLecas[0] = substr($filtroPersonUnoSgLecas[0], $j+1);
                    }   
                }  
                
                # 2
                if (count($filtroPersonDosSgLecas)>0) {
                    if(array_key_exists($filtroPersonDosSgLecas[0], $columCalProd)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonDosSgLecas[0] =  DB::raw($columCalProd[$filtroPersonDosSgLecas[0]]); #$columna
                    
                    } else {
                        $j = strpos($filtroPersonDosSgLecas[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonDosSgLecas[0] = substr($filtroPersonDosSgLecas[0], $j+1);
                    }
                }
                    
                # 3
                if (count($filtroPersonTresSgLecas)>0) {
                    if(array_key_exists($filtroPersonTresSgLecas[0], $columCalProd)) {
                 
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                        $filtroPersonTresSgLecas[0] =  DB::raw($columCalProd[$filtroPersonTresSgLecas[0]]); #$columna
                    
                    } else {
                        
                        $j = strpos($filtroPersonTresSgLecas[0],'.');
                        # 3. Si no existe, agrega el nombre de la columna original
                        $filtroPersonTresSgLecas[0] = substr($filtroPersonTresSgLecas[0], $j+1);
                    }
                }

                $columCalPotrero = [
                   
                    'sg_potreros.potrero'  => 'sg_potreros.nombre'
                  
                ];

                foreach ($fromTablaJoinPotrero_Prod as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalPotrero)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaJoinPotrero[] =  DB::raw($columCalPotrero[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaJoinPotrero[] = substr($columna,$g+1);
                    }
                }

                $columCalLoteProd = [
                   
                   'sglotes.nombre_lote'   => 'sglotes.nombre_lote' 
                  
                ];

                foreach ($fromTablaJoinLote_Prod as $columna) {
                    # 1. Verifica si la columna existe como clave en el array $expresiones
                    if (array_key_exists($columna, $columCalLoteProd)) {
                        
                        # Suprimimos la tabla con la finalidad de evitar redundacia en el codigo Mysql
                  
                        $columnsTablaJoinLoteProd[] =  DB::raw($columCalLoteProd[$columna]);
                        
                    } else {
                        // 3. Si no existe, agrega el nombre de la columna original
                        $g = strpos($columna,'.');
                        $columnsTablaJoinLoteProd[] = substr($columna,$g+1);
                    }
                }
            # End    
        }

        
        # Consulta cuando $viewTipo ==null
        if(!isset($viewTipo)){

            # Aca obtenemos todos los valores si el viewTipo es nullo
            $query = DB::table('sganims')
                    #->selectRaw($selectColumn)
                  
                    # Colocamos los Join que son fijos
                    ->leftjoin('sgrazas', 'sgrazas.idraza', '=', 'sganims.idraza')
                    ->leftjoin('sgtipologias', 'sgtipologias.id_tipologia', '=', 'sganims.id_tipologia')
                    ->leftjoin('sgcondicioncorporals', 'sgcondicioncorporals.id_condicion', '=', 'sganims.id_condicion');
                   
                    
                    for ($i=0; $i < $tableCount; $i++) { 
                        
                        # Los Joins se hara por tabla

                        # GANADERIA #

                            # sgtransferencia
                            if ($soloTablas[$i]=="sgtransferencias") {

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestTrans = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestTrans, 'latest_trans', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_trans.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_trans.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_trans.created_at');
                                                });            
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_trans';
                                
                            }

                            # sghsalida
                            if ($soloTablas[$i]=="sghsals") {

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestSalida = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestSalida, 'latest_salida', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_salida.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_salida.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_salida.created_at');
                                                });            
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_salida';
                                
                            }

                            # sgpesos
                            if ($soloTablas[$i]=="sgpesos") {

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestPesos = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestPesos, 'latest_pesos', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_pesos.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_pesos.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_pesos.created_at');
                                                });            
                                }

                            
                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_pesos';
                                
                            }
                        
                            # sgpajus 
                            if($soloTablas[$i]=="sgpajus"){

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');  
                                }

                            }

                            # entrada_pajuelas 
                            if($soloTablas[$i]=="entrada_pajuelas"){

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);

                                
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestEntradaPaju = DB::table($soloTablas[$i])
                                        ->select('serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestEntradaPaju, 'latest_entrada_paju', function ($join) use ($tabla) {
                                        $join->on('sganims.pajuela', '=', 'latest_entrada_paju.serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.serie', '=', 'latest_entrada_paju.serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_entrada_paju.created_at');
                                                });            
                                }

                            
                                if (! $existingJoins->pluck('table')->contains('sgpajus')) {
                                    
                                    $query->leftjoin('sgpajus', $soloTablas[$i].'.serie','=','sgpajus.serie');  
                                }
                                

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_entrada_paju';

                            }

                            # sghistsalidapajus 
                            if($soloTablas[$i]=="sghistsalidapajus"){

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);

                                if (! $existingJoins->pluck('table')->contains('sgpajus')) {
                                    
                                    $query->join('sgpajus', $soloTablas[$i].'.serie','=','sgpajus.serie');  
                                }

                                
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestSalidaPaju = DB::table($soloTablas[$i])
                                        ->select('serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestSalidaPaju, 'latest_salida_paju', function ($join) use ($tabla) {
                                        $join->on('sganims.pajuela', '=', 'latest_salida_paju.serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.serie', '=', 'latest_salida_paju.serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_salida_paju.created_at');
                                                });            
                                }


                                # Aca Agregamos el nombre de la Subconsulta
                                 $subConsulta [] = 'latest_salida_paju';

                            }

                            # sgtraslado de Pajuela

                            if($soloTablas[$i]=="traslado_pajus" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                
                                /*
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    $query->join('sgpajus', $soloTablas[$i].'.serie','=','sgpajus.serie');  
                                }
                                */

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta
                        
                                    $latestTraslPaj = DB::table($soloTablas[$i])
                                        ->select('serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestTraslPaj, 'latest_traslpaju', function ($join) use ($tabla) {
                                        $join->on('sgpajus.serie', '=', 'latest_traslpaju.serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.serie', '=', 'latest_traslpaju.serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_traslpaju.created_at');
                                                });            
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_traslpaju';
                            }

                        #REPRODUCCION#

                            # sgpalps
                            if($soloTablas[$i]=="sgpalps"){

                                
                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestPalps = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestPalps, 'latest_palps', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_palps.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_palps.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_palps.created_at');
                                                });            
                                }

                                if (! $existingJoins->pluck('table')->contains('sgdiagnosticpalpaciones')) {
                                    $query->join('sgdiagnosticpalpaciones','sgdiagnosticpalpaciones.id_diagnostico','=',$soloTablas[$i].'.id_diagnostico');
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_palps';

                            }

                            # sgdiagnostico
                            if($soloTablas[$i]=="sgdiagnosticpalpaciones"){

                         
                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                            
                                
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    $query->join('sgpalps', $soloTablas[$i].'.id_diagnostico','=','sgpalps.id_diagnostico');

                                }

                                if (! $existingJoins->pluck('table')->contains('sgpalps')) {
                                    $query->leftjoin('sgpalps','sgpalps.serie','=','sganims.serie');;
                                }
                            }

                                
                            # sgcelos
                            if($soloTablas[$i]=="sgcelos" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestCelos = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestCelos, 'latest_celos', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_celos.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_celos.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_celos.created_at');
                                                });            
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_celos';
                            }

                            # sgservs
                            if($soloTablas[$i]=="sgservs" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestServs = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestServs, 'latest_servs', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_servs.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_servs.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_servs.created_at');
                                                });            
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_servs';
                            }

                            # sgprenhezs
                            if($soloTablas[$i]=="sgprenhez_historicos" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestPrenez = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestPrenez, 'latest_prenez', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_prenez.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_prenez.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_prenez.created_at');
                                                });            
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_prenez';
                            }

                            # sgpartos
                            if($soloTablas[$i]=="sgpartos" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestPartos = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestPartos, 'latest_partos', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_partos.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_partos.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_partos.created_at');
                                                });            
                                }
                                
                                /*
                                if (! $existingJoins->pluck('table')->contains('sgtempreprods')) {
                                    $query->leftjoin($soloTablas[$i],'sgtempreprods.id','=',$soloTablas[$i].'.tempid');
                                }
                                */

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_partos';
                            }

                            # sgabortos
                            if($soloTablas[$i]=="sgabors" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestAbortos = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestAbortos, 'latest_abortos', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_abortos.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_abortos.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_abortos.created_at');
                                                });            
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_abortos';
                            }

                            # GestacionNC
                            if($soloTablas[$i]=="sgpartosncs" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestGestacionNC = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestGestacionNC, 'latest_gnc', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_gnc.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_gnc.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_gnc.created_at');
                                                });            
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_gnc';
                            }


                            # sgmontas
                            if($soloTablas[$i]=="sgmontas" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                               

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    # Si no existe la query->joins
                                    # Hacemos la subconsulta

                                    $latestMonta = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestMonta, 'latest_monta', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_monta.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_monta.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_monta.created_at');
                                                });            
                                }

                                
                                if (! $existingJoins->pluck('table')->contains('sglotemontas')) {
                                    $query->leftjoin('sglotemontas','sglotemontas.id_lotemonta','=',$soloTablas[$i].'.id_lotemonta');
                                }

                                if (! $existingJoins->pluck('table')->contains('sgtempreprods')) {
                                    $query->leftjoin('sgtempreprods','sgtempreprods.id','=',$soloTablas[$i].'.tempid');
                                }
                            
                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_monta';
                            }

                            
                            # sglotemontas
                            if($soloTablas[$i]=="sglotemontas" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                /*
                                if (! $existingJoins->pluck('table')->contains('sgmontas')) {
                                    $query->leftjoin('sganims', 'sgmontas.id_serie','=','sganims.id');
                                }
                                */    

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    $query->leftjoin('sgmontas',$soloTablas[$i].'.id_lotemonta','=','sgmontas.id_lotemonta');
                                }

                                if (! $existingJoins->pluck('table')->contains('sgtempreprods')) {
                                    $query->leftjoin('sgmontas','sgtempreprods.id','=','sgmontas.tempid');
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                #$subConsulta [] = 'latest_monta';
                            }

                            # sgtempreprods
                            if($soloTablas[$i]=="sgtempreprods" ){

                                #$query = $query->join($soloTablas[$i], $soloTablas[$i].'.serie','=','sganims.pajuela');

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                                
                                
                                if (! $existingJoins->pluck('table')->contains('sgmontas')) {
                                    $query->leftjoin('sganims', 'sgmontas.id_serie','=','sganims.id');
                                }
                                
                                    
                                if (! $existingJoins->pluck('table')->contains('sglotemontas')) {
                                    $query->leftjoin('sgmontas','sglotemontas.id_lotemonta','=','sgmontas.id_lotemonta');
                                }

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    $query->leftjoin('sgmontas',$soloTablas[$i].'.id','=','sgmontas.tempid');
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                #$subConsulta [] = 'latest_monta';
                            }
                            

                        # INVENTARIO #

                            # detalle_trabajo_campos
                            if($soloTablas[$i]=="detalle_trabajo_campos"){

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                            
                                // Verificar si el join para la tabla 'categories' ya fue agregado
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    #$query->leftjoin($soloTablas[$i],$soloTablas[$i].'.serie','=','sganims.serie');

                                    $latestTC = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestTC, 'latest_tc', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latest_tc.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latest_tc.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latest_tc.created_at');
                                                });
                                }

                            
                                if (! $existingJoins->pluck('table')->contains('trabajocampos')) {
                                    $query->leftjoin('trabajocampos',$soloTablas[$i].'.id_tc','=','trabajocampos.id') ;
                                }
                                
                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latest_tc';

                            }

                        # PRODUCCION #
                    
                            # sglecas
                            if($soloTablas[$i]=="sglecas"){

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                            
                                // Verificar si el join para la tabla 'categories' ya fue agregado
                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    
                                    #$query->leftjoin($soloTablas[$i],$soloTablas[$i].'.serie','=','sganims.serie');

                                    $latestLecas = DB::table($soloTablas[$i])
                                        ->select('id_serie','created_at')
                                        ->orderBy('created_at',$ordenDirection)
                                        ->groupBy('id_serie','created_at')
                                        ->selectRaw('ROW_NUMBER() OVER (PARTITION BY id_serie ORDER BY created_at '.$ordenDirection.' ) as rn');

                                    # Creamos el join    
                                    $tabla = $soloTablas[$i];
                                        
                                    $query->leftjoinSub($latestLecas, 'latestLecas', function ($join) use ($tabla) {
                                        $join->on('sganims.id', '=', 'latestLecas.id_serie');
                                                })->leftjoin($tabla, function ($join) use ($tabla) {
                                                $join->on($tabla.'.id_serie', '=', 'latestLecas.id_serie')
                                                     ->on($tabla.'.created_at', '=', 'latestLecas.created_at');
                                                });
                                }

                                if (! $existingJoins->pluck('table')->contains('sg_potreros')) {
                                    $query->leftjoin('sg_potreros',$soloTablas[$i].'.potrero_id','=','sg_potreros.id');
                                }

                                if (! $existingJoins->pluck('table')->contains('sglotes')) {
                                    $query->leftjoin('sglotes',$soloTablas[$i].'.lote_id','=','sglotes.id_lote');
                                }
                                
                                # Aca Agregamos el nombre de la Subconsulta
                                $subConsulta [] = 'latestLecas';

                            }

                            # sg_potreros
                            if($soloTablas[$i]=="sg_potreros"){

                                // Obtener la colección de joins existentes
                                $existingJoins = collect($query->joins);
                            
                                if (! $existingJoins->pluck('table')->contains('sglecas')) {
                                    $query->leftjoin('sglecas','sglecas.id_serie','=','sganims.id');
                                }

                                if (! $existingJoins->pluck('table')->contains($soloTablas[$i])) {
                                    $query->leftjoin('sglecas',$soloTablas[$i].'.id','=','sglecas.potrero_id');
                                }

                                # Aca Agregamos el nombre de la Subconsulta
                                #$subConsulta [] = 'latestLecas';

                            }
                                               
                    }
                    
                    $query->select($selectColumn);

                    $query->where([
                                   ['sganims.id_finca','=',$id_finca],
                                  # ['latest_pesajeleche.rn','<=' ,$limit] 
                                  ])
                           ->orderBy('sganims.serie');  
                           #->orderBy($orderByColumn,$orderByType);
                

                    #Filtro Where para la subconsulta
                    if(!is_null($subConsulta)){
                        foreach ($subConsulta as $subCons) {
                            $query->where([
                                            [$subCons.'.rn',$operador,$limit], 
                                          ]);    
                        }
                    }      

                    /*
                    # Filtro Where
                    if(!is_null($whereString)){
                        foreach ($arrColumnWhere as $columna) {                                         
                            $y = strpos($columna,':');
                            $columnaWhere       = substr($columna, 0,$y);
                            $columnaWhereValue  = substr($columna,$y+1);
                            $query->where($columnaWhere,'=',$columnaWhereValue);
                        }
                    } 
                    */
              
                    # Filtro WhereIn
                    if(count($arrwhereInString)>0){
                        foreach ($arrwhereInString as $columna) {                                     
                            $z = strpos($columna,':');
                            $columnaWhereIn       = substr($columna, 0,$z);
                            $columnaWhereInValue  = explode(',',substr($columna,$z+1));
                            $query->whereIn($columnaWhereIn,$columnaWhereInValue);
                        } 
                    }
                    
                    /*
                    # Filtro WhereDate
                    if(!is_null($whereDateString)){
                        if ($arrColumnWhereDate[0]!="") {
                            $query->whereDate('sganims.fnac','>=',$arrColumnWhereDate[0]);
                        }
                        if ($arrColumnWhereDate[1]!="") {
                            $query->whereDate('sganims.fnac','>=',$arrColumnWhereDate[1]);
                        }
                    } 
                    */    
                        
                    # Aca obtendremos cada Array del campo Filtros

                    if(!is_null($filterArray)){
                        # Contamos cuantos filtros vienen en el array
                        $countFilter = count($filterArray);
                        # Obtendremos el request de los filtros personalizados.
                        #$campo      = []; # Viene de los campos calculados
                        $operador   = [];
                        $valor      = [];
                        for ($i=0; $i < $countFilter; $i++) { 
                            
                            #$arrayFilter [$i] = $filters[$i];
                            # Recorremos cada filas de campos 
                    
                            foreach ($filterArray[$i] as $key => $value) {

                                /*
                                if ($key=="campo") {
                                    $campo [$i] = $value;
                                }
                                */

                                if ($key=="operador") {
                                        
                                    $operador [$i] = $value;
                                }

                                if ($key=="valor") {
                                    
                                    $valor [$i] = $value;

                                    if ($campo [$i] =="sganims.sexo") {
                                        if ($valor [$i] =="H" || $valor [$i] =="h" ) {
                                            $valor [$i] = 0;
                                        } else {
                                            $valor [$i] = 1;
                                        }
                                    }

                                    if ($campo [$i] =="sgpajus.sexada") {
                                        if ($valor [$i] =="NO" || $valor [$i] =="No" ) {
                                            $valor [$i] = 0;
                                        } else {
                                            $valor [$i] = 1;
                                        }
                                    }

                                    if ($campo [$i] =="sgpesos.destetado") {
                                        if ($valor [$i] =="NO" || $valor [$i] =="No" ) {
                                            $valor [$i] = 0;
                                        } else {
                                            $valor [$i] = 1;
                                        }
                                    }

                                    if ($campo [$i] =="sgpartos.sexoc1") {
                                        if ($valor [$i] =="H" || $valor [$i] =="h" ) {
                                            $valor [$i] = 0;
                                        } else {
                                            $valor [$i] = 1;
                                        }
                                    }

                                    if ($campo [$i] =="sgpartos.sexo1") {
                                        if ($valor [$i] =="H" || $valor [$i] =="h" ) {
                                            $valor [$i] = 0;
                                        } else {
                                            $valor [$i] = 1;
                                        }
                                    }

                                    if ($campo [$i] =="detalle_trabajo_campos.paso") {
                                        if ($valor [$i] =="NO" || $valor [$i] =="No" ) {
                                            $valor [$i] = 0;
                                        } else {
                                            $valor [$i] = 1;
                                        }
                                    }

                                }
                               
                            } 
                            $query->where($campo[$i],$operador[$i],$valor[$i]);
                        }    
                    }
                        
            $sganimsTabla = $query->get();

            $countOrdByColumn = strpos($orderByColumn,'.');
            $orderByColumn  = substr($orderByColumn,$countOrdByColumn+1);

            $sganimsTabla = ($orderByType=='DESC') ? $sganimsTabla->sortByDesc($orderByColumn) : $sganimsTabla->sortBy($orderByColumn) ;

        }
       

        if(isset($viewTipo)){
          
            # TABLA PRINCIPAL
            # Comenzamos con los Query para cada Tabla
            if(count($selectColumnTp)>0){
                $queryTp = DB::table('sganims')
                            # Campos seleccionados
                            #->select($selectColumnTp)

                            # Colocamos los Join que son fijos
                            ->leftjoin('sgrazas', 'sgrazas.idraza', '=', 'sganims.idraza')
                            ->leftjoin('sgtipologias', 'sgtipologias.id_tipologia', '=', 'sganims.id_tipologia')
                            ->leftjoin('sgcondicioncorporals', 'sgcondicioncorporals.id_condicion', '=', 'sganims.id_condicion');
                           
                         
                            # Filtro WhereIn
                            if(count($arrwhereInString)>0){
                              
                                foreach ($arrwhereInString as $columna) {                                         
                                    $z = strpos($columna,':');
                                    $columnaWhereIn       = substr($columna, 0,$z);
                                    $columnaWhereInValue  = explode(',',substr($columna,$z+1));
                                    $queryTp->whereIn($columnaWhereIn,$columnaWhereInValue);
                                }

                            } 
                            

                            $queryTp->select($columnsTablaPrincipal);
                            # Obtenemos los id. 
                            $queryTp->selectRaw('id as id_serie');

                            # FILTROS PERSONALIZADOS
                           
                            # Filtro 1                                
                            if(count($filtroPersonUnoTp)>0){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonUnoTp[0]=="sganims.sexo") {
                                    if ($filtroPersonUnoTp[2]=="H" || $filtroPersonUnoTp[2]=="h") {
                                        $filtroPersonUnoTp[2]=0;
                                    } else {
                                        $filtroPersonUnoTp[2]=1;
                                    }
                                }
                                $queryTp->where($filtroPersonUnoTp[0],$filtroPersonUnoTp[1],$filtroPersonUnoTp[2]);
                            } 

                            # Filtro 2

                            if(count($filtroPersonDosTp)>0){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonDosTp[0]=="sganims.sexo") {
                                    if ($filtroPersonDosTp[2]=="H" || $filtroPersonDosTp[2]=="h") {
                                        $filtroPersonDosTp[2]=0;
                                    } else {
                                        $filtroPersonDosTp[2]=1;
                                    }
                                }
                                $queryTp->where($filtroPersonDosTp[0],$filtroPersonDosTp[1],$filtroPersonDosTp[2]);
                            } 

                            # Filtro 3
                            if(count($filtroPersonTresTp)>0){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonTresTp[0]=="sganims.sexo") {
                                    if ($filtroPersonTresTp[2]=="H" || $filtroPersonTresTp[2]=="h") {
                                        $filtroPersonTresTp[2]=0;
                                    } else {
                                        $filtroPersonTresTp[2]=1;
                                    }
                                }
                                $queryTp->where($filtroPersonTresTp[0],$filtroPersonTresTp[1],$filtroPersonTresTp[2]);
                            } 

                            # Where Fijos y Ordenamiento para la tabla principal
                            $queryTp->where([
                                            ['sganims.id_finca','=',$id_finca],
                                            ])
                                  ->orderBy('sganims.serie')  
                                  ->orderBy($orderByColumn, $orderByType);

                $tablaPrincipal = $queryTp->get(); 


        
            # Obtenemos los id de la Tabla Principal
            $idSeries = $tablaPrincipal->pluck('id_serie');
        
            }


            # GANADERIA

            # sgtransferencias
            if(count($selectColumnTrans)>0){
                   
                $queryTrans = DB::table('sgtransferencias') 
                            #->select($columnsTablaTrans)
                            ->fromSub(function ($qTrans) use ($ordenDirection) {
                                $qTrans->from('sgtransferencias', 't')
                                    ->select('t.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY t.id_serie ORDER BY t.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            ->where('sub.rn', $operador, $limit);
                            
                            $queryTrans->select($columnsTablaTrans);

                            # Obtenemos los id. 
                            $queryTrans->selectRaw('id_serie,created_at');

                            ($idSeries==null) ? "":$queryTrans->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(count($filtroPersonUnoTrans)>0){
                                $queryTrans->where($filtroPersonUnoTrans[0],$filtroPersonUnoTrans[1],$filtroPersonUnoTrans[2]);
                            } 

                            # Filtro 2
                            if(count($filtroPersonDosTrans)>0){
                                $queryTrans->where($filtroPersonDosTrans[0],$filtroPersonDosTrans[1],$filtroPersonDosTrans[2]);
                            } 

                            # Filtro 3
                            if(count($filtroPersonTresTrans)>0){
                                $queryTrans->where($filtroPersonTresTrans[0],$filtroPersonTresTrans[1],$filtroPersonTresTrans[2]);
                            } 

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                # Resultados
                $tablaTransf = $queryTrans->get(); 
            }

            # sghsalida
            if(count($selectColumnSalida)>0){
                $querySalid = DB::table('sghsals') 
                            #->select($selectColumnSalida)
                            ->fromSub(function ($qSalidad) use ($ordenDirection) {
                                $qSalidad->from('sghsals', 's')
                                    ->select('s.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY s.id_serie ORDER BY s.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            ->where('sub.rn', $operador, $limit);
                            
                            $querySalid->select($columnsTablaSalida);

                            # Obtenemos los id. 
                            $querySalid->selectRaw('id_serie,created_at');

                            ($idSeries==null) ? "":$querySalid->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados


                            # Filtro 1
                            if(count($filtroPersonUnoSal)>0){

                                $querySalid->where($filtroPersonUnoSal[0],$filtroPersonUnoSal[1],$filtroPersonUnoSal[2]);
                            } 

                            # Filtro 2
                            if(count($filtroPersonDosSal)>0){

                                $querySalid->where($filtroPersonDosSal[0],$filtroPersonDosSal[1],$filtroPersonDosSal[2]);
                            } 

                            # Filtro 3
                            if(count($filtroPersonTresSal)>0){

                                $querySalid->where($filtroPersonTresSal[0],$filtroPersonTresSal[1],$filtroPersonTresSal[2]);
                            } 


                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                # Resultados
                $tablaSalida = $querySalid->get(); 
            }

            # sgpesos
            if(count($selectColumnPesos)>0){
                $queryPesos = DB::table('sgpesos') 
                            #->select($selectColumnPesos)
                            ->fromSub(function ($qPesos) use ($ordenDirection) {
                                $qPesos->from('sgpesos', 'p')
                                    ->select('p.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY p.id_serie ORDER BY p.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            ->where('sub.rn', $operador, $limit);
                            $queryPesos->select($columnsTablaPesos);
                            # Obtenemos los id. 
                            $queryPesos->selectRaw('id_serie,created_at');

                            ($idSeries==null) ? "":$queryPesos->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            # Filtro 1



                            if(count($filtroPersonUnoPesos)>0){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonUnoPesos[0]=="sgpesos.destetado") {
                                    if ($filtroPersonUnoPesos[2]=="NO" || $filtroPersonUnoPesos[2]=="No") {
                                        $filtroPersonUnoPesos[2]=0;
                                    } else {
                                        $filtroPersonUnoPesos[2]=1;
                                    }
                                }

                                $queryPesos->where($filtroPersonUnoPesos[0],$filtroPersonUnoPesos[1],$filtroPersonUnoPesos[2]);
                            } 

                            # Filtro 2
                            if(count($filtroPersonDosPesos)>0){
                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonDosPesos[0]=="sgpesos.destetado") {
                                    if ($filtroPersonDosPesos[2]=="NO" || $filtroPersonDosPesos[2]=="No") {
                                        $filtroPersonDosPesos[2]=0;
                                    } else {
                                        $filtroPersonDosPesos[2]=1;
                                    }
                                }

                                $queryPesos->where($filtroPersonDosPesos[0],$filtroPersonDosPesos[1],$filtroPersonDosPesos[2]);
                            } 

                            # Filtro 3
                            if(count($filtroPersonTresPesos)>0){
                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonTresPesos[0]=="sgpesos.destetado") {
                                    if ($filtroPersonTresPesos[2]=="NO" || $filtroPersonTresPesos[2]=="No") {
                                        $filtroPersonTresPesos[2]=0;
                                    } else {
                                        $filtroPersonTresPesos[2]=1;
                                    }
                                }

                                $queryPesos->where($filtroPersonTresPesos[0],$filtroPersonTresPesos[1],$filtroPersonTresPesos[2]);
                            } 

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                # Resultados
                $tablaPesos = $queryPesos->get(); 
            }
            
            # sgpajus
            if(count($selectColumnPaju)>0){
                $queryPaju = DB::table('sgpajus')
                        
                        #->select($selectColumnPaju);
                        ->select($columnsTablaPajuela);
                        $queryPaju->selectRaw('serie');

                        # Aca colocaremos los filtros personalizados
                        # Filtro 1
                        if(count($filtroPersonUnoPaju)>0){

                            # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                            if ($filtroPersonUnoPaju[0]=="sgpajus.sexada") {
                                if ($filtroPersonUnoPaju[2]=="NO" || $filtroPersonUnoPaju[2]=="No") {
                                    $filtroPersonUnoPaju[2]=0;
                                } else {
                                    $filtroPersonUnoPaju[2]=1;
                                }
                            }

                            $queryPaju->where($filtroPersonUnoPaju[0],$filtroPersonUnoPaju[1],$filtroPersonUnoPaju[2]);
                        } 

                        # Filtro 2
                        if(count($filtroPersonDosPaju)>0){

                            # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                            if ($filtroPersonDosPaju[0]=="sgpajus.sexada") {
                                if ($filtroPersonDosPaju[2]=="NO" || $filtroPersonDosPaju[2]=="No") {
                                    $filtroPersonDosPaju[2]=0;
                                } else {
                                    $filtroPersonDosPaju[2]=1;
                                }
                            }

                            $queryPaju->where($filtroPersonDosPaju[0],$filtroPersonDosPaju[1],$filtroPersonDosPaju[2]);
                        } 

                        # Filtro 3
                        if(count($filtroPersonTresPaju)>0){

                            # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                            if ($filtroPersonTresPaju[0]=="sgpajus.sexada") {
                                if ($filtroPersonTresPaju[2]=="NO" || $filtroPersonTresPaju[2]=="No") {
                                    $filtroPersonTresPaju[2]=0;
                                } else {
                                    $filtroPersonTresPaju[2]=1;
                                }
                            }

                            $queryPaju->where($filtroPersonTresPaju[0],$filtroPersonTresPaju[1],$filtroPersonTresPaju[2]);
                        } 


                        $queryPaju->where([
                                          ['id_finca','=',$id_finca],
                                          ])
                                ->orderBy('serie','ASC');  
                              #->orderBy($orderByColumn,$orderByType);

                $tablaPajuela = $queryPaju->get(); 
                
                # Obtenemos los codigo de pajuela como tabla principal de pajuela
                $pajuSeries =  $tablaPajuela->pluck('serie'); 

            }
            
            # Entrada Pajuela
            if(count($selectColumnEntradaPaju)>0){
                $queryEntPaju = DB::table('entrada_pajuelas') 
                           # ->select($selectColumnEntradaPaju)
                            ->fromSub(function ($qEntPaju) use ($ordenDirection) {
                                $qEntPaju->from('entrada_pajuelas', 'e')
                                    ->select('e.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY e.serie ORDER BY e.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            ->where('sub.rn', $operador, $limit);
                            
                            $queryEntPaju->select($columnsTablaEntradaPajuela);

                            # Obtenemos el codigo paju. 
                            $queryEntPaju->selectRaw('serie,created_at');


                            ($pajuSeries==null) ? "":$queryEntPaju->whereIn('serie',$pajuSeries);
                            # Aca colocaremos los filtros personalizados
                            
                            # Aca colocaremos los filtros personalizados
                            # Filtro 1
                            if(count($filtroPersonUnoEntPaju)>0){

                                $queryEntPaju->where($filtroPersonUnoEntPaju[0],$filtroPersonUnoEntPaju[1],$filtroPersonUnoEntPaju[2]);
                            } 

                            # Filtro 2
                            if(count($filtroPersonDosEntPaju)>0){

                                $queryEntPaju->where($filtroPersonDosEntPaju[0],$filtroPersonDosEntPaju[1],$filtroPersonDosEntPaju[2]);
                            } 

                            # Filtro 3
                            if(count($filtroPersonTresEntPaju)>0){

                                $queryEntPaju->where($filtroPersonTresEntPaju[0],$filtroPersonTresEntPaju[1],$filtroPersonTresEntPaju[2]);
                            } 

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                # Resultados
                $tablaEntPaju = $queryEntPaju->get(); 
            }

            # Salida de Pajuelas
            if(count($selectColumnSalidaPaju)>0){
                # sgHistorial Salida Paju
                $querySalPaju = DB::table('sghistsalidapajus') 
                            #->select($selectColumnSalidaPaju)
                            ->fromSub(function ($qSalPaj) use ($ordenDirection) {
                                $qSalPaj->from('sghistsalidapajus', 's')
                                    ->select('s.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY s.serie ORDER BY s.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            ->where('sub.rn', $operador, $limit);
                            
                            $querySalPaju->select($columnsTablaSalidaPajuela);
                            # Obtenemos el codigo paju. 
                            $querySalPaju->selectRaw('serie,created_at');

                            ($pajuSeries==null) ? "":$querySalPaju->whereIn('serie',$pajuSeries);

                            # Aca colocaremos los filtros personalizados
                            # Filtro 1
                            if(count($filtroPersonUnoSalPaju)>0){

                                $querySalPaju->where($filtroPersonUnoSalPaju[0],$filtroPersonUnoSalPaju[1],$filtroPersonUnoSalPaju[2]);
                            } 

                            # Filtro 2
                            if(count($filtroPersonDosSalPaju)>0){

                                $querySalPaju->where($filtroPersonDosSalPaju[0],$filtroPersonDosSalPaju[1],$filtroPersonDosSalPaju[2]);
                            } 

                            # Filtro 3
                            if(count($filtroPersonTresSalPaju)>0){

                                $querySalPaju->where($filtroPersonTresSalPaju[0],$filtroPersonTresSalPaju[1],$filtroPersonTresSalPaju[2]);
                            } 

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                # Resultados
                $tablaSalPaju = $querySalPaju->get();

            }

            # Traslado de pajuela
            if(count($selectColumnTraslPaju)>0){
                # Traslado Pajuela
                $queryTraslPaju = DB::table('traslado_pajus') 
                            #->select($selectColumnTraslPaju)
                            ->fromSub(function ($qTrasPaj) use ($ordenDirection) {
                                $qTrasPaj->from('traslado_pajus', 't')
                                    ->select('t.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY t.serie ORDER BY t.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            ->where('sub.rn', $operador, $limit);

                            $queryTraslPaju->select($columnsTablaSalidaPajuela);
                            
                            # Obtenemos el codigo de la pajuela
                            $queryTraslPaju->selectRaw('serie, created_at');

                            ($pajuSeries==null) ? "":$queryTraslPaju->whereIn('serie',$pajuSeries);

                            # Aca colocaremos los filtros personalizados

                            # Filtro 1
                            if(count($filtroPersonUnoTraslPaju)>0){

                                $queryTraslPaju->where($filtroPersonUnoTraslPaju[0],$filtroPersonUnoTraslPaju[1],$filtroPersonUnoTraslPaju[2]);
                            } 

                            # Filtro 2
                            if(count($filtroPersonDosTraslPaju)>0){

                                $queryTraslPaju->where($filtroPersonDosTraslPaju[0],$filtroPersonDosTraslPaju[1],$filtroPersonDosTraslPaju[2]);
                            } 

                            # Filtro 3
                            if(count($filtroPersonTresTraslPaju)>0){

                                $queryTraslPaju->where($filtroPersonTresTraslPaju[0],$filtroPersonTresTraslPaju[1],$filtroPersonTresTraslPaju[2]);
                            } 


                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                # Resultados
                $tablaTraslPaju = $queryTraslPaju->get();
            }     
            
            # REPRODUCTIVA
           
            # sgpalps
            if(count($selectColumnPalps)>0){
                # Convertimos el array en cadena
                $stringfromTablaJoinDiag = implode(',',$columnsTablaJoinDiag);
            
                $queryPalps = DB::table('sgpalps') 
                            #->select($columnsTablaPalps)
                            ->fromSub(function ($qPalps) use ($ordenDirection) {
                                $qPalps->from('sgpalps', 'p')
                                    ->select('p.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY p.id_serie ORDER BY p.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            # Los Join forman parte de la subconsulta
                            ->leftjoin('sgdiagnosticpalpaciones','sub.id_diagnostico','=','sgdiagnosticpalpaciones.id_diagnostico')
                            ->where('sub.rn', $operador, $limit);
                            
                            $queryPalps->select($columnsTablaPalps);

                            # Obtenemos el id_serie
                            if (count($fromTablaJoinDiag)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryPalps->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinDiag);
                            }else{
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryPalps->selectRaw('sub.id_serie, sub.created_at');
                            }

                            ($idSeries==null) ? "":$queryPalps->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(count($filtroPersonUnoSgPalps)>0){

                                $queryPalps->where($filtroPersonUnoSgPalps[0],$filtroPersonUnoSgPalps[1],$filtroPersonUnoSgPalps[2]);
                            } 

                            # Filtro 2
                            if(count($filtroPersonDosSgPalps)>0){

                                $queryPalps->where($filtroPersonDosSgPalps[0],$filtroPersonDosSgPalps[1],$filtroPersonDosSgPalps[2]);
                            } 

                            # Filtro 3
                            if(count($filtroPersonTresSgPalps)>0){

                                $queryPalps->where($filtroPersonTresSgPalps[0],$filtroPersonTresSgPalps[1],$filtroPersonTresSgPalps[2]);
                            } 

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                     
                # Resultados
                $tablaPalps = $queryPalps->get();
            }    
                    
            # sgcelos
            if(count($selectColumnCelos)>0){
                $queryCelos = DB::table('sgcelos') 
                            #->select($selectColumnCelos)
                            ->fromSub(function ($qTrans) use ($ordenDirection) {
                                $qTrans->from('sgcelos', 'c')
                                    ->select('c.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY c.id_serie ORDER BY c.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            ->where('sub.rn', $operador, $limit);

                            $queryCelos->select($columnsTablaCelos);
                            
                            # Obtenemos los id. 
                            $queryCelos->selectRaw('id_serie,created_at');

                            

                            ($idSeries==null) ? "":$queryCelos->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(count($filtroPersonUnoSgCelos)>0){

                                $queryCelos->where($filtroPersonUnoSgCelos[0],$filtroPersonUnoSgCelos[1],$filtroPersonUnoSgCelos[2]);
                            } 

                            # Filtro 2
                            if(count($filtroPersonDosSgCelos)>0){

                                $queryCelos->where($filtroPersonDosSgCelos[0],$filtroPersonDosSgCelos[1],$filtroPersonDosSgCelos[2]);
                            } 

                            # Filtro 3
                            if(count($filtroPersonTresSgCelos)>0){

                                $queryCelos->where($filtroPersonTresSgCelos[0],$filtroPersonTresSgCelos[1],$filtroPersonTresSgCelos[2]);
                            } 

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                # Resultados
                $tablaCelos = $queryCelos->get(); 
            }
              
            # sgservs
            if(count($selectColumnServs)>0){
                # Convertimos el array en cadena
                $stringfromTablaJoinServ_Tipo = implode(',',$fromTablaJoinServ_Tipo);
                $stringfromTablaJoinServ_Temp = implode(',',$fromTablaJoinServ_Temp);

                #$stringfromTablaJoinTp= implode(',',$fromTablaJoinTp);

                $queryServs = DB::table('sgservs') 
                            #->select($selectColumnServs)
                            ->fromSub(function ($qServs) use ($ordenDirection) {
                                $qServs->from('sgservs', 's')
                                    ->select('s.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY s.id_serie ORDER BY s.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            # Los Join forman parte de la subconsulta
                           # ->join('sgtipologias','sub.id_tipologia','=','sgtipologias.id_tipologia')
                            ->leftjoin('sgtempreprods','sub.tempid','=','sgtempreprods.id')
                            #->join('sganims','sub.id_serie','=','sganims.id')
                            ->where('sub.rn', $operador, $limit);

                            $queryServs->select($columnsTablaServs);
                            
                            #$queryServs->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinTp);

                            if (count($fromTablaJoinServ_Tipo)>0 && !count($fromTablaJoinServ_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryServs->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinServ_Tipo);
                            }

                            if (!count($fromTablaJoinServ_Tipo)>0 && count($fromTablaJoinServ_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryServs->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinServ_Temp);
                            }

                            if (count($fromTablaJoinServ_Tipo)>0 && count($fromTablaJoinServ_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryServs->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinServ_Tipo.', '.$stringfromTablaJoinServ_Temp);
                            }

                            if (!count($fromTablaJoinServ_Tipo)>0 && !count($fromTablaJoinServ_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryServs->selectRaw('sub.id_serie, sub.created_at');
                            }

                            ($idSeries==null) ? "":$queryServs->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(count($filtroPersonUnoSgservs)>0){

                                $queryServs->where($filtroPersonUnoSgservs[0],$filtroPersonUnoSgservs[1],$filtroPersonUnoSgservs[2]);
                            } 

                            # Filtro 2
                            if(count($filtroPersonDosSgservs)>0){

                                $queryServs->where($filtroPersonDosSgservs[0],$filtroPersonDosSgservs[1],$filtroPersonDosSgservs[2]);
                            } 

                            # Filtro 3
                            if(count($filtroPersonTresSgservs)>0){

                                $queryServs->where($filtroPersonTresSgservs[0],$filtroPersonTresSgservs[1],$filtroPersonTresSgservs[2]);
                            } 
         
                # Resultados
                $tablaServs = $queryServs->get(); #->groupBy('id_serie');
            }

            # prenez
            if(count($selectColumnPrenez)>0){
                # Convertimos el array en cadena
                $stringfromTablaJoinPrenez_Temp = implode(',',$columnsTablaJoinTempPre);
        
                $queryPrenez = DB::table('sgprenhez_historicos') 
                           # ->select($selectColumnPrenez)
                            ->fromSub(function ($qPrenez) use ($ordenDirection) {
                                $qPrenez->from('sgprenhez_historicos', 'p')
                                    ->select('p.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY p.id_serie ORDER BY p.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            # Los Join forman parte de la subconsulta
                            ->leftjoin('sgtempreprods','sub.tempid','=','sgtempreprods.id')
                            ->where('sub.rn', $operador, $limit);
                            
                            $queryPrenez->select($columnsTablaPrenez);
                            
                            if (count($fromTablaJoinPrenez_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryPrenez->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinPrenez_Temp);
                            }else{
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryPrenez->selectRaw('sub.id_serie, sub.created_at');
                            }
                            

                            ($idSeries==null) ? "":$queryPrenez->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            # Filtro 1
                            if(count($filtroPersonUnoSgPrenez)>0){

                                $queryPrenez->where($filtroPersonUnoSgPrenez[0],$filtroPersonUnoSgPrenez[1],$filtroPersonUnoSgPrenez[2]);
                            } 

                            # Filtro 2
                            if(count($filtroPersonDosSgPrenez)>0){

                                $queryPrenez->where($filtroPersonDosSgPrenez[0],$filtroPersonDosSgPrenez[1],$filtroPersonDosSgPrenez[2]);
                            } 

                            # Filtro 3
                            if(count($filtroPersonTresSgPrenez)>0){

                                $queryPrenez->where($filtroPersonTresSgPrenez[0],$filtroPersonTresSgPrenez[1],$filtroPersonTresSgPrenez[2]);
                            }


                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);
                     
                # Resultados
                $tablaPrenez = $queryPrenez->get();
            }

            # sgpartos
            if(count($selectColumnPartos)>0){
                # Convertimos el array en cadena
                $stringfromTablaJoinPartos_Temp = implode(',',$fromTablaJoinPartos_Temp);
                $stringfromTablaJoinTp= implode(',',array_unique($fromTablaJoinTp));
                
                $queryPartos = DB::table('sgpartos') 
                            #->select($selectColumnPartos)
                            ->fromSub(function ($qPartos) use ($ordenDirection) {
                                $qPartos->from('sgpartos', 'p')
                                    ->select('p.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY p.id_serie ORDER BY p.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            # Los Join forman parte de la subconsulta
                            ->leftjoin('sgtempreprods','sub.tempid','=','sgtempreprods.id')
                            #->join('sganims','sub.id_serie','=','sganims.id')
                            ->where('sub.rn', $operador, $limit);
                            
                            $queryPartos->select($columnsTablaParto);

                            #$queryPartos->selectRaw('sub.id_serie, sub.created_at, sganims.sexo, '.$stringfromTablaJoinTp);

                            if (count($fromTablaJoinPrenez_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryPartos->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinPartos_Temp);
                            }else{
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryPartos->selectRaw('sub.id_serie, sub.created_at');
                            }


                            ($idSeries==null) ? "":$queryPartos->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(count($filtroPersonUnoSgPartos)>0){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonUnoSgPartos[0]=="sgpartos.sexoc1") {
                                    if ($filtroPersonUnoSgPartos[2]=="H" || $filtroPersonUnoSgPartos[2]=="h") {
                                        $filtroPersonUnoSgPartos[2]=0;
                                    } else {
                                        $filtroPersonUnoSgPartos[2]=1;
                                    }
                                }

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonUnoSgPartos[0]=="sgpartos.sexo1") {
                                    if ($filtroPersonUnoSgPartos[2]=="H" || $filtroPersonUnoSgPartos[2]=="h") {
                                        $filtroPersonUnoSgPartos[2]=0;
                                    } else {
                                        $filtroPersonUnoSgPartos[2]=1;
                                    }
                                }

                                $queryPartos->where($filtroPersonUnoSgPartos[0],$filtroPersonUnoSgPartos[1],$filtroPersonUnoSgPartos[2]);
                            } 

                            # Filtro 2
                            if(count($filtroPersonDosSgPartos)>0){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonDosSgPartos[0]=="sgpartos.sexoc1") {
                                    if ($filtroPersonDosSgPartos[2]=="H" || $filtroPersonDosSgPartos[2]=="h") {
                                        $filtroPersonDosSgPartos[2]=0;
                                    } else {
                                        $filtroPersonDosSgPartos[2]=1;
                                    }
                                }

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonDosSgPartos[0]=="sgpartos.sexo1") {
                                    if ($filtroPersonDosSgPartos[2]=="H" || $filtroPersonDosSgPartos[2]=="h") {
                                        $filtroPersonDosSgPartos[2]=0;
                                    } else {
                                        $filtroPersonDosSgPartos[2]=1;
                                    }
                                }

                                $queryPartos->where($filtroPersonDosSgPartos[0],$filtroPersonDosSgPartos[1],$filtroPersonDosSgPartos[2]);
                            } 

                            # Filtro 3
                            if(count($filtroPersonTresSgPartos)>0){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonTresSgPartos[0]=="sgpartos.sexoc1") {
                                    if ($filtroPersonTresSgPartos[2]=="H" || $filtroPersonTresSgPartos[2]=="h") {
                                        $filtroPersonTresSgPartos[2]=0;
                                    } else {
                                        $filtroPersonTresSgPartos[2]=1;
                                    }
                                }

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonTresSgPartos[0]=="sgpartos.sexo1") {
                                    if ($filtroPersonTresSgPartos[2]=="H" || $filtroPersonTresSgPartos[2]=="h") {
                                        $filtroPersonTresSgPartos[2]=0;
                                    } else {
                                        $filtroPersonTresSgPartos[2]=1;
                                    }
                                }

                                $queryPartos->where($filtroPersonTresSgPartos[0],$filtroPersonTresSgPartos[1],$filtroPersonTresSgPartos[2]);
                            }


                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);
                     
                # Resultados
                $tablaPartos = $queryPartos->get();
            }

            # sgabort
            if(count($selectColumnAbortos)>0){
                # Convertimos el array en cadena
                $stringfromTablaJoinAbort_Temp = implode(',',$fromTablaJoinAbortos_Temp);

                $queryAbort = DB::table('sgabors') 
                           # ->select($selectColumnAbortos)
                            ->fromSub(function ($qAbrtos) use ($ordenDirection) {
                                $qAbrtos->from('sgabors', 'a')
                                    ->select('a.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY a.id_serie ORDER BY a.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            # Los Join forman parte de la subconsulta
                            ->leftjoin('sgtempreprods','sub.tempid','=','sgtempreprods.id')
                            ->where('sub.rn', $operador, $limit);
                            $queryAbort->select($columnsTablaAborto);

                           if (count($fromTablaJoinAbortos_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryAbort->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinAbort_Temp);
                            }else{
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryAbort->selectRaw('sub.id_serie, sub.created_at');
                            }


                            ($idSeries==null) ? "":$queryAbort->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(count($filtroPersonUnoSgAbortos)>0){

                                $queryAbort->where($filtroPersonUnoSgAbortos[0],$filtroPersonUnoSgAbortos[1],$filtroPersonUnoSgAbortos[2]);
                            } 

                            # Filtro 2
                            if(count($filtroPersonDosSgAbortos)>0){

                                $queryAbort->where($filtroPersonDosSgAbortos[0],$filtroPersonDosSgAbortos[1],$filtroPersonDosSgAbortos[2]);
                            } 

                            # Filtro 3
                            if(count($filtroPersonTresSgAbortos)>0){

                                $queryAbort->where($filtroPersonTresSgAbortos[0],$filtroPersonTresSgAbortos[1],$filtroPersonTresSgAbortos[2]);
                            }

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);
                     
                # Resultados
                $tablaAbortos = $queryAbort->get();
            }

            # sgNC
            if(count($selectColumnGestaNC)>0){
                # Convertimos el array en cadena
                $stringfromTablaJoinGestaNC_Temp = implode(',',$fromTablaJoinGestaNC_Temp);

                $queryGNC = DB::table('sgpartosncs') 
                            #->select($selectColumnGestaNC)
                            ->fromSub(function ($qGnc) use ($ordenDirection) {
                                $qGnc->from('sgpartosncs', 'g')
                                    ->select('g.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY g.id_serie ORDER BY g.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            # Los Join forman parte de la subconsulta
                            ->leftjoin('sgtempreprods','sub.tempid','=','sgtempreprods.id')
                            ->where('sub.rn', $operador, $limit);

                            $queryGNC->select($columnsTablaGnc);
                           
                           if (count($fromTablaJoinGestaNC_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryGNC->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinGestaNC_Temp);
                            }else{
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryGNC->selectRaw('sub.id_serie, sub.created_at');
                            }


                            ($idSeries==null) ? "":$queryGNC->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(count($filtroPersonUnoSgGnc)>0){

                                $queryGNC->where($filtroPersonUnoSgGnc[0],$filtroPersonUnoSgGnc[1],$filtroPersonUnoSgGnc[2]);
                            } 

                            # Filtro 2
                            if(count($filtroPersonDosSgGnc)>0){

                                $queryGNC->where($filtroPersonDosSgGnc[0],$filtroPersonDosSgGnc[1],$filtroPersonDosSgGnc[2]);
                            } 

                            # Filtro 3
                            if(count($filtroPersonTresSgGnc)>0){

                                $queryGNC->where($filtroPersonTresSgGnc[0],$filtroPersonTresSgGnc[1],$filtroPersonTresSgGnc[2]);
                            }


                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);
                     
                # Resultados
                $tablaGNC = $queryGNC->get();
            }
          
            # sgmontas
            if(count($selectColumnMonta)>0){
                # Convertimos el array en cadena
                $stringfromTablaJoinMonta_Tipo = implode(',',$columnsTablaJoinTipoMonta);

                $stringfromTablaJoinMonta_Temp = implode(',',$columnsTablaJoinTempMonta);

                $stringfromTablaJoinMonta_Lote = implode(',',$columnsTablaJoinLoteMonta);
                


                $queryMonta = DB::table('sgmontas') 
                            #->select($selectColumnMonta)
                            ->fromSub(function ($qMonta) use ($ordenDirection) {
                                $qMonta->from('sgmontas', 'm')
                                    ->select('m.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY m.id_serie ORDER BY m.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            # Los Join forman parte de la subconsulta
                            ->leftjoin('sgtipologias','sub.idtipoentrante','=','sgtipologias.id_tipologia')
                            ->leftjoin('sglotemontas','sub.id_lotemonta','=','sglotemontas.id_lotemonta')
                            ->leftjoin('sgtempreprods','sub.tempid','=','sgtempreprods.id')
                            ->where('sub.rn', $operador, $limit);

                            $queryMonta->select($columnsTablaMonta);

                            if (count($fromTablaJoiMonta_Tipo)>0 && !count($fromTablaJoiMonta_Temp)>0 && !count($fromTablaJoiMonta_Lote)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryMonta->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinMonta_Tipo);
                            }

                            if (!count($fromTablaJoiMonta_Tipo)>0 && count($fromTablaJoiMonta_Temp)>0 && !count($fromTablaJoiMonta_Lote)>0 ) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryMonta->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinMonta_Temp);
                            }

                            if (!count($fromTablaJoiMonta_Tipo)>0 && !count($fromTablaJoiMonta_Temp)>0 && count($fromTablaJoiMonta_Lote)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryMonta->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinMonta_Lote);
                            }

                            
                            if (!count($fromTablaJoiMonta_Tipo)>0 && !count($fromTablaJoiMonta_Temp)>0 && !count($fromTablaJoiMonta_Lote)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryMonta->selectRaw('sub.id_serie, sub.created_at');
                            }

                            if (count($fromTablaJoiMonta_Tipo)>0 && count($fromTablaJoiMonta_Temp)>0 && count($fromTablaJoiMonta_Lote)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryMonta->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinMonta_Tipo.', '.$stringfromTablaJoinMonta_Temp.', '.$stringfromTablaJoinMonta_Lote);
                            }


                            if (count($fromTablaJoiMonta_Tipo)>0 && count($fromTablaJoiMonta_Temp)>0 && !count($fromTablaJoiMonta_Lote)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryMonta->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinMonta_Tipo.', '.$stringfromTablaJoinMonta_Temp);
                            }

                            if (count($fromTablaJoiMonta_Tipo)>0 && !count($fromTablaJoiMonta_Temp)>0 && count($fromTablaJoiMonta_Lote)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryMonta->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinMonta_Tipo.', '.$stringfromTablaJoinMonta_Lote);
                            }

                            if (!count($fromTablaJoiMonta_Tipo)>0 && count($fromTablaJoiMonta_Temp)>0 && count($fromTablaJoiMonta_Lote)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryMonta->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinMonta_Temp.', '.$stringfromTablaJoinMonta_Lote);
                            }


                            ($idSeries==null) ? "": $queryMonta->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(count($filtroPersonUnoSgMontas)>0){

                                $queryMonta->where($filtroPersonUnoSgMontas[0],$filtroPersonUnoSgMontas[1],$filtroPersonUnoSgMontas[2]);
                            } 

                            # Filtro 2
                            if(count($filtroPersonDosSgMontas)>0){

                                $queryMonta->where($filtroPersonDosSgMontas[0],$filtroPersonDosSgMontas[1],$filtroPersonDosSgMontas[2]);
                            } 

                            # Filtro 3
                            if(count($filtroPersonTresSgMontas)>0){

                                $queryMonta->where($filtroPersonTresSgMontas[0],$filtroPersonTresSgMontas[1],$filtroPersonTresSgMontas[2]);
                            }

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                     
                # Resultados
                $tablaMonta = $queryMonta->get();
            }

            # TRABAJO CAMPO
            # Trabajo de Campo
            if(count($selectColumnTrabCampo)>0){
                # Convertimos el array en cadena
                $stringfromTablaJoinTrabCampo_Temp = implode(',',$columnsTablaJoinTC);
                
                $queryTc = DB::table('detalle_trabajo_campos') 
                            #->select($selectColumnTrabCampo)
                            ->fromSub(function ($qTc) use ($ordenDirection) {
                                $qTc->from('detalle_trabajo_campos', 't')
                                    ->select('t.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY t.id_serie ORDER BY t.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                            # Los Join forman parte de la subconsulta
                            ->leftjoin('trabajocampos','sub.id_tc','=','trabajocampos.id')
                            ->where('sub.rn', $operador, $limit);
                            
                            $queryTc->select($columnsTablaInv);


                            if (count($fromTablaJoinTrabCampo_Temp)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryTc->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinTrabCampo_Temp);
                            }else{
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryTc->selectRaw('sub.id_serie, sub.created_at');
                            }
                            

                            ($idSeries==null) ? "":$queryTc->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(count($filtroPersonUnoSgTc)>0){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonUnoSgTc[0]=="detalle_trabajo_campos.paso") {
                                    if ($filtroPersonUnoSgTc[2]=="NO" || $filtroPersonUnoSgTc[2]=="No") {
                                        $filtroPersonUnoSgTc[2]=0;
                                    } else {
                                        $filtroPersonUnoSgTc[2]=1;
                                    }
                                }


                                $queryTc->where($filtroPersonUnoSgTc[0],$filtroPersonUnoSgTc[1],$filtroPersonUnoSgTc[2]);
                            } 

                            # Filtro 2
                            if(count($filtroPersonDosSgTc)>0){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonDosSgTc[0]=="detalle_trabajo_campos.paso") {
                                    if ($filtroPersonDosSgTc[2]=="NO" || $filtroPersonDosSgTc[2]=="No") {
                                        $filtroPersonDosSgTc[2]=0;
                                    } else {
                                        $filtroPersonDosSgTc[2]=1;
                                    }
                                }


                                $queryTc->where($filtroPersonDosSgTc[0],$filtroPersonDosSgTc[1],$filtroPersonDosSgTc[2]);
                            } 

                            # Filtro 3
                            if(count($filtroPersonTresSgTc)>0){

                                # Creamos una peq conversion en el caso de que el usuario seleccione el campo sexo
                                if ($filtroPersonTresSgTc[0]=="detalle_trabajo_campos.paso") {
                                    if ($filtroPersonTresSgTc[2]=="NO" || $filtroPersonTresSgTc[2]=="No") {
                                        $filtroPersonTresSgTc[2]=0;
                                    } else {
                                        $filtroPersonTresSgTc[2]=1;
                                    }
                                }

                                $queryTc->where($filtroPersonTresSgTc[0],$filtroPersonTresSgTc[1],$filtroPersonTresSgTc[2]);
                            }


                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);
                     
                # Resultados
                $tablaTC = $queryTc->get();
            }

            #return $tablaTC;
            # PRODUCCION 
            

            # sgleca
            if(count($selectColumnLeca)>0){
                # Convertimos el array en cadena
                $stringfromTablaJoinLote_Prod = implode(',',$columnsTablaJoinLoteProd);
                $stringfromTablaJoinPotrero_Prod = implode(',',$columnsTablaJoinPotrero);

                $queryLecas = DB::table('sglecas') 
                            #->select($selectColumnLeca)
                            ->fromSub(function ($qLecas) use ($ordenDirection) {
                                $qLecas->from('sglecas', 's')
                                    ->select('s.*')
                                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY s.id_serie ORDER BY s.created_at '.$ordenDirection.') as rn');
                            }, 'sub')
                        
                            # Los Join forman parte de la subconsulta
                            ->leftjoin('sglotes','sub.lote_id','=','sglotes.id_lote')
                            ->leftjoin('sg_potreros','sub.potrero_id','=','sg_potreros.id')
                            ->where('sub.rn', $operador, $limit);
                            
                            $queryLecas->select($columnsTablaProd);


                            if (count($fromTablaJoinLote_Prod)>0 && !count($fromTablaJoinPotrero_Prod)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryLecas->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinLote_Prod);
                            }

                            if (!count($fromTablaJoinLote_Prod)>0 && count($fromTablaJoinPotrero_Prod)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryLecas->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinPotrero_Prod);
                            }

                            if (count($fromTablaJoinLote_Prod)>0 && count($fromTablaJoinPotrero_Prod)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryLecas->selectRaw('sub.id_serie, sub.created_at, '.$stringfromTablaJoinLote_Prod.', '.$stringfromTablaJoinPotrero_Prod);
                            }

                            if (!count($fromTablaJoinLote_Prod)>0 && !count($fromTablaJoinPotrero_Prod)>0) {
                                # Obtenemos el id_serie y los campos concatenados en los Joins
                                $queryLecas->selectRaw('sub.id_serie, sub.created_at');
                            }

                            ($idSeries==null) ? "":$queryLecas->whereIn('id_serie',$idSeries);

                            # Aca colocaremos los filtros personalizados
                            
                            # Filtro 1
                            if(count($filtroPersonUnoSgLecas)>0){

                                $queryLecas->where($filtroPersonUnoSgLecas[0],$filtroPersonUnoSgLecas[1],$filtroPersonUnoSgLecas[2]);
                            } 

                            # Filtro 2
                            if(count($filtroPersonDosSgLecas)>0){

                                $queryLecas->where($filtroPersonDosSgLecas[0],$filtroPersonDosSgLecas[1],$filtroPersonDosSgLecas[2]);
                            } 

                            # Filtro 3
                            if(count($filtroPersonTresSgLecas)>0){

                                $queryLecas->where($filtroPersonTresSgLecas[0],$filtroPersonTresSgLecas[1],$filtroPersonTresSgLecas[2]);
                            }

                            # Aca colocamos la forma de ordenamiento del 
                            #->orderBy($orderByColumn,$orderByType);

                     
                # Resultados
                $tablaLecas = $queryLecas->get();
            }

      
             # Colocaremos los arrays 
            
            $a1 = (!is_null($idSeries)) ? $idSeries : null ;
            $a2 = (!is_null($tablaTransf)) ? $tablaTransf->pluck('id_serie') : null ;
            $a3 = (!is_null($tablaSalida)) ? $tablaSalida->pluck('id_serie') : null ; 
            $a4 = (!is_null($tablaPesos)) ? $tablaPesos->pluck('id_serie') : null ; 

            # Pajuela
            $a5 = (!is_null($pajuSeries)) ? $pajuSeries->pluck('serie') : null ; 
            $a6 = (!is_null($tablaEntPaju)) ? $tablaEntPaju->pluck('serie') : null ; 
            $a7 = (!is_null($tablaSalPaju)) ? $tablaSalPaju->pluck('serie') : null ;  
            $a8 = (!is_null($tablaTraslPaju)) ? $tablaTraslPaju->pluck('serie') : null ; 

            # Reproduccion
            $a9 = (!is_null($tablaPalps)) ? $tablaPalps->pluck('id_serie') : null ; 
            $a10 = (!is_null($tablaCelos)) ? $tablaCelos->pluck('id_serie') : null ;  
            $a11 = (!is_null($tablaServs)) ? $tablaServs->pluck('id_serie') : null ;  
            $a12 = (!is_null($tablaPrenez)) ? $tablaPrenez->pluck('id_serie') : null ; 
            $a13 = (!is_null($tablaPartos)) ? $tablaPartos->pluck('id_serie') : null ;  
            $a14 = (!is_null($tablaAbortos)) ? $tablaAbortos->pluck('id_serie') : null ; 
            $a15 = (!is_null($tablaGNC)) ? $tablaGNC->pluck('id_serie') : null ;  
            $a16 = (!is_null($tablaMonta)) ? $tablaMonta->pluck('id_serie') : null ; 
            
            # Inventario
            $a17 = (!is_null($tablaTC)) ? $tablaTC->pluck('id_serie') : null ;  
            
            # Produccion 
            $a18 = (!is_null($tablaLecas)) ? $tablaLecas->pluck('id_serie') : null ; 

            # 1. Metemos todas las variables en un solo array
            $arrays = [$a1, $a2, $a3, $a4, $a5, $a6, $a7, $a8, $a9, $a10, $a11, $a12, $a13, $a14, $a15, $a16, $a17, $a18];

            # 2. Filtramos los que son null y convertimos todo a colecciones para asegurar compatibilidad
            $coleccionesValidas = collect($arrays)->filter(fn($item) => !is_null($item));

            # 3. Aplicamos la intersección dinámica
            $resultado = $coleccionesValidas->reduce(function ($carry, $item) {
                if (is_null($carry)) {
                    return collect($item);
                }
                return $carry->intersect($item);
            })->values()->all();

            # Extraemos la columna para el ordenamiento

            $countOrdByColumn = strpos($orderByColumn,'.');
            $orderByColumn  = substr($orderByColumn,$countOrdByColumn+1);

            $tablaPrincipal = ($orderByType=='DESC') ? $tablaPrincipal->whereIn('id_serie',$resultado)->sortByDesc($orderByColumn) : $tablaPrincipal->whereIn('id_serie',$resultado)->sortBy($orderByColumn) ;
            
        }


        $formato ="html";
        
        # Segun el Formato
        if ($formato == "html") {
            return view('reports.xls.reporte_personal_new',get_defined_vars())->render();
        }
        

       
    }

    # Reporte de Registro Publiometricos

    public function report_registro_publiometrico(Request $request, $id_finca)
    {

        #return $request;

        $finca = sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre;  

        # Array de nombre de los meses para presentacion del informe
        $arrMes = ['ENE'=> 1, 'FEB'=>2,'MAR'=>3,'ABR'=>4,'MAY'=>5,'JUN'=>6,'JUL'=>7, 'AGO'=>8, 'SEP'=>9,'OCT'=>10,'NOV'=>11,'DIC'=>12 ];

       
        $query2 = DB::table('publiometricos')
             ->select(DB::raw('YEAR(fecha) as anho'),DB::raw('MONTH(fecha) as mes'), DB::raw('SUM(cant_lluvia) as total_lluvia') )
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->groupBy('anho','mes')
            ->orderBy('anho','ASC')            
            ->orderBy('mes','ASC');

            ($request->startDateDesde==null) ? "":$query2->whereYear('fecha','>=',$request->startDateDesde);
            ($request->startDateHasta==null) ? "":$query2->whereYear('fecha','<=',$request->startDateHasta);


        $registroPublio = $query2->get()->groupBy('anho');  
   
    
        $fechadereporte = Carbon::now(); 

        $rangofechadesde = $request->startDateDesde;
        $rangofechahasta = $request->startDateHasta;   
    
        $total_lluvia = [];
        foreach ($registroPublio as $key => $datoPub) {
            $total_lluvia [$key] =$datoPub->sum('total_lluvia') ;
        }

    
        # Campos de la Cabecera

        # Varianle que indica el campo de ordenamiento
        $r_orden = 'ASC';

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para Indicar los logos.
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }



        if ($request->formato == "html") {
          
          return view('reports.xls.registro_publiometrico',get_defined_vars());
        }

        if ($request->formato == "Pdf") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            $pdf = PDF::loadView('reports.registro_publiometrico',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'footer-font-size'  => 8,
                'header-html'  => view('layouts.headers.header_registro_publiometrico',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_Registro_Publiometrico_.pdf');
        }



        if ($request->formato == "xls") {
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            return Excel::download(new RegistroPubliometrico($finca,$arrMes,$registroPublio,$fechadereporte,$rangofechadesde,$rangofechahasta, $total_lluvia, $formato, $logoFinca,$logoSistema), 'Reporte_Registro_Publiometrico.xlsx');
        }   
    }

    public function report_ajuste_remanente(Request $request, $id_finca)
    {

        #return $request;

        $finca = sgfinca::findOrFail($id_finca);

        $nombrefinca = $finca->nombre;  

       
        $query = DB::table('sg_resumen_salida_leches')
            ->select('sg_resumen_salida_leches.id','sg_resumen_salida_leches.fecha','sg_resumen_salida_leches.cant_salida','sg_resumen_salida_leches.cant_entregada','sg_resumen_salida_leches.difmanejo','sg_resumen_salida_leches.id_tanque','sg_resumen_salida_leches.id_finca','sgtanques.nombre')

            ->join('sgtanques','sgtanques.id','=','sg_resumen_salida_leches.id_tanque')
            ->where([
                    ['sg_resumen_salida_leches.id_finca',$id_finca],
                    ['sg_resumen_salida_leches.difmanejo','<',0]
                    ])
            ->orderBy($request->orderby, $request->ordertype);

            ($request->fadesde==null) ? "":$query->where('sg_resumen_salida_leches.fecha','>=',$request->fadesde);
            ($request->fahasta==null) ? "":$query->where('sg_resumen_salida_leches.fecha','<=',$request->fahasta);
            ($request->tanque==null) ? "":$query->where('sg_resumen_salida_leches.id_tanque','<=',$request->tanque);

        $salidasDifManejo = $query->get()->groupBy('nombre');  
   
        
        $query1 = DB::table('sg_ajuste_remanentes')
            ->where([
                     ['id_finca',$id_finca],   
                    ])
            ->orderBy('fecha','ASC');

            ($request->fadesde==null) ? "":$query->where('fecha','>=',$request->fadesde);

        $ajusteReman = $query1->get();

        $r_tanque       = null;
        if(!is_null($request->tanque))
        {
            $tanque = \App\Models\sgtanque::findOrFail($request->tanque);
            $r_tanque       = $tanque->nombre;
        }

        $fechadereporte = Carbon::now(); 

        $r_fadesde = $request->fadesde;
        $r_fahasta = $request->fahasta;   
    
        
        # Campos de la Cabecera

        # Varianle que indica el campo de ordenamiento
        $r_orden        = $request->orderby;
        $r_ordertype    = $request->ordertype;
        
        $cantregistro = $salidasDifManejo->count();

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para Indicar los logos.
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }

        if ($request->formato == "html") {
          
          return view('reports.xls.ajuste_remanente_tanque',get_defined_vars());
        }


        if ($request->formato == "Pdf") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            $pdf = PDF::loadView('reports.ajuste_remanente_tanque',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'footer-font-size'  => 8,
                'header-html'  => view('layouts.headers.header_ajuste_remanente',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_Registro_Publiometrico_.pdf');
        }

        
        if ($request->formato == "xls") {
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            return Excel::download(new AjusteRemanenteExport($finca,$salidasDifManejo,$ajusteReman,$r_tanque,$fechadereporte,$r_fadesde,$r_fahasta,$r_orden,$r_ordertype,$cantregistro,$formato,$logoFinca,$logoSistema), 'Reporte_Ajuste_Remanente.xlsx');
        }   
    }


    public function report_vientres_preservidas (Request $request,  $id_finca)
    {

       # return $request; 
        $fechadereporte = Carbon::now();

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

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

        //Se trae el modelo de pajuela por el id de finca
        $tipologia = \App\Models\sgtipologia::where('id_especie', $especie_finca)->where('sexo',0)->get();

        #Obetenemos el peso min. 
        $pMin = $tipologia->min('peso');
        $pMax = $tipologia->max('peso');
        $pProm = $tipologia->avg('peso'); 


        if (!is_null($request->serie)) {
            $arraySerie = explode(',', $request->serie);
        }
        

   
        $y = 'TIMESTAMPDIFF(YEAR, sganims.fnac, CURDATE())';
        $dt = $y.'*12';
        $months = 'TIMESTAMPDIFF(MONTH, sganims.fnac, CURDATE()) -'.$dt;
        $difmonth = 'TIMESTAMPDIFF(MONTH, sganims.fnac, CURDATE())';
        $mt = $difmonth.'*31';
        $days = 'TIMESTAMPDIFF(DAY, sganims.fnac, CURDATE()) -'.$mt;
       
        $ida = 'TIMESTAMPDIFF(DAY, sganims.fecup, CURDATE())';
        $monthsPre = 'TIMESTAMPDIFF(MONTH, sgprenhezs.fepre, CURDATE())';

        $mtPre = $monthsPre.'*31';
        $preDays  = 'ABS(TIMESTAMPDIFF(DAY, sgprenhezs.fepre, CURDATE()) -'.$mtPre.')';

        
        $latestPesaje = \App\Models\sgleca::select('id_serie', DB::raw('MAX(fecha) as ultpesaje'))
            ->groupBy('id_serie');

        $query = sganim::select('sganims.id','sganims.serie','sganims.chipt_id','sganims.destatado' ,'sganims.idraza','sgrazas.nombreraza','sgcondicioncorporals.nombre_condicion', 'sganims.edad','sgtipologias.nomenclatura','sganims.id_tipologia','sganims.fnac','sganims.sexo' ,'sganims.fecr', 'sganims.pesoi','sganims.nombrelote','sganims.fulpes','sganims.pesoactual','sgprenhezs.intdiaabi','sgprenhezs.intestpar','sgprenhezs.fepre','sgprenhezs.pre_culminada','sganims.nservi', DB::raw($y." ".'as anho'), DB::raw($months." ".'as mes'), DB::raw($days." ".'as days'), DB::raw($ida." ".'as idacal'), DB::raw($monthsPre." ".'as mesespre'), DB::raw($preDays." ".'as predays'), DB::raw('CAST(sganims.serie AS SIGNED) as ordenserie'), DB::raw('CAST(sganims.codmadre AS SIGNED) as ordenmadre'), DB::raw('DATEDIFF(CURDATE(),sganims.fnac) as edadcal'), 'sganims.reg_asoc','sganims.lprod','sganims.fecus','sganims.fecup', 'sglecas.fecha as ultpesLeche','sglecas.lactancia_acumulada','sglecas.dias_acumulado','sglecas.lttotal','sganims.npartorepor')


           ->join('sgrazas', 'sgrazas.idraza', '=', 'sganims.idraza')
           ->join('sgtipologias', 'sgtipologias.id_tipologia', '=', 'sganims.id_tipologia')
           ->join('sgcondicioncorporals', 'sgcondicioncorporals.id_condicion', '=', 'sganims.id_condicion')
           ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sganims.id')
           
           ->where([
                   ['sganims.id_finca','=',$id_finca],
                   ['sganims.status','=',1],
                   ['sganims.sexo','=',0],
                   ['sganims.destatado','=',1],
                   ['sganims.pesoactual','>=',$pProm],
                   ])

            # Dos ultimos diagnostico
            ->with(['sgpalps' => function ($qy) {
                $qy->latest();
            }])

            # Ultimo Pesaje
            ->leftjoinSub($latestPesaje, 'latest_pesajeleche', function ($join) {
                    $join->on('sganims.id', '=', 'latest_pesajeleche.id_serie');
                    })->leftjoin('sglecas', function ($join) {
                        $join->on('sglecas.id_serie', '=', 'latest_pesajeleche.id_serie')
                             ->on('sglecas.fecha', '=', 'latest_pesajeleche.ultpesaje');
                    })

           ->orderBy($request->orderby, $request->ordertype);
                
                ($request->serie==null) ? "":$query->whereIn('sganims.serie',$arraySerie);

                ($request->fadesde==null) ? "":$query->whereDate('sglecas.fecha','>=',$request->fadesde);
                ($request->fahasta==null) ? "":$query->whereDate('sglecas.fecha','<=',$request->fahasta);

                ($request->loteprodu==null) ? "":$query->where('sganims.lprod','=',$request->loteprodu);
                ($request->lotestrategico==null) ? "":$query->where('sganims.nombrelote','=',$request->lotestrategico);
                ($request->raza==null) ? "":$query->where('sganims.idraza','=',$request->raza);
   
        $preServidas = $query->get(); 

        #return $preServidas;

        $diagnosticos = DB::table('sgdiagnosticpalpaciones')
            ->get();

        #$preServidasGroup = $preServidas->groupBy('serie');  
                  
        # Variable que indica el campo de ordenamiento
        $r_orden = $request->orderby;
        $r_fadesde  = $request->fadesde;
        $r_fahasta  = $request->fahasta;
        $r_serie    = $request->serie;
        $r_loteProd = $request->loteprodu;
        $r_lotestrategico = $request->lotestrategico;
        $r_raza = $request->raza;



        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para el logo
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca   = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }

    
        $cantregistro = $preServidas->count();


        
        if ($request->formato == "html") {
          
          return view('reports.xls.preservidas',get_defined_vars());
        }


        if ($request->formato == "Pdf") {
            $pdf = PDF::loadView('reports.preservidas',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'    => 13,
                'page-size'     => 'letter',
                'orientation'   => 'Landscape',
                'footer-center' => '[page]',
                'footer-font-size' => 8,
                'header-html'   => view('layouts.headers.header_preservidas',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_Pre_Servidas.pdf');
        }



        /*
        if ($request->formato == "xls") {
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            return Excel::download(new LactanciaEspecificaExport($finca,$fechadereporte,$prodLactea,$prodLacteaGrup, $lactAjustada, $r_potrero, $r_fadesde,$r_fahasta, $r_serie, $r_loteProd,$r_dia1, $r_dia2, $r_dia3, $r_humedad, $r_temperatura, $r_alimento, $r_obser, $promAM, $promPM, $promTl,$promAc, $promPz, $nroVientre, $datoSerie, $cantregistro, $r_orden,$formato,$logoFinca,$logoSistema, $produccionIdeal, $rankingProduccion), 'Rerpote_Produccion_Lactea.xlsx');
        }
        */

    }


    public function reporte_habilidad_materna_Monta (Request $request, $id_finca)
    {
        
       

        $fechadereporte = Carbon::now();

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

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

        # Se trae el modelo de pajuela por el id de finca
        $tipologia = \App\Models\sgtipologia::where('id_especie', $especie_finca)->where('sexo',0)->get();
        
        $seriesNros = (!is_null($request->serie)) ? explode(',',$request->serie) : $request->serie;
        
        $y = 'TIMESTAMPDIFF(YEAR, main.fnac, CURDATE())';
        $dt = $y.'*12';
        $months = 'TIMESTAMPDIFF(MONTH, main.fnac, CURDATE()) -'.$dt;
        $edad = 'CONCAT('.$y.',"-",'.$months.')';

        
        $query = DB::table('sganims as main')
                ->join('sgtipologias', 'main.id_tipologia', '=', 'sgtipologias.id_tipologia')
                ->select(
                    'main.id', 'main.serie', 'main.chipt_id', 'main.codmadre', 'main.codpadre',
                    'main.pajuela', 'main.data', 'main.edad', 'main.pesoactual', 'main.pesodestete', 'main.tipo',
                    'sgtipologias.nomenclatura',
                DB::raw($edad." ".'as edadcal'),
                DB::raw("CAST(main.serie AS SIGNED) as ordenserie")
                )
                ->addSelect([
                    // Promedio de destete de las crías de esa madre
                    'promDesteteCria' => DB::table('sganims as sub_prom')
                        ->selectRaw('ROUND(AVG(pesodestete),2)')
                        ->whereColumn('sub_prom.codmadre', 'main.codmadre')
                        ->where('sub_prom.id_finca', $id_finca),

                    // Peso de destete que tuvo la madre misma
                    'pesodestete_madre' => DB::table('sganims as sub_madre')
                        ->select('pesodestete')
                        ->whereColumn('sub_madre.serie', 'main.codmadre')
                        ->where('sub_madre.id_finca', $id_finca)
                        ->limit(1)
                ])
                ->where('main.id_finca', $id_finca)
                ->where('main.status', 1);

                // Filtros dinámicos
                if ($request->serie) $query->whereIn('main.serie', $seriesNros);
                if ($request->tipo) $query->whereIn('main.tipo', $request->tipo);
                if ($request->lote) $query->where('main.nombrelote','=',$request->lote);

        $seriesBuscadas = $query->orderBy($request->orderby, $request->ordertype)->get();

        


        $fechadereporte = Carbon::now(); 
           
        # Campos de la Cabecera
        $r_serie = $request->serie;
        $r_tipo = (!is_null($request->tipo)) ? implode(',',$request->tipo) : null ;
        $r_lote = $request->lote;

        # Varianle que indica el campo de ordenamiento
        $r_orden        = $request->orderby;
        $r_ordertype    = $request->ordertype;
        
        $cantregistro = $seriesBuscadas->count();

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para Indicar los logos.
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }

        if ($request->formato == "html") {
          
          return view('reports.xls.habilidad_materna',get_defined_vars());
        }


        if ($request->formato == "Pdf") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            $pdf = PDF::loadView('reports.habilidad_materna',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'footer-font-size'  => 8,
                'header-html'  => view('layouts.headers.header_habilidad_materna',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_habilidad_materna_.pdf');
        }

        
        if ($request->formato == "xls") {
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            return Excel::download(new HabilidadExport($finca,$seriesBuscadas,$fechadereporte, $r_serie,$r_tipo,$r_lote,$r_orden,$r_ordertype,$cantregistro,$formato,$logoFinca,$logoSistema), 'Reporte_habilidad_materna.xlsx');
        }

    }

    public function report_ficha_ganado (Request $request, $id_finca)
    {
        
        #return $request;

        $fechadereporte = Carbon::now();

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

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

        # Se trae el modelo de pajuela por el id de finca
        $tipologia = \App\Models\sgtipologia::where('id_especie', $especie_finca)->where('sexo',0)->get();
        $raza = \App\Models\sgraza::where('id_especie',$especie_finca)->get();
        
        $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca', '=', $finca->id_finca)->get();
        
        if($pR->count()>0){
            foreach ($pR as $key) {
                $tgesta              = $key->tiempogestacion; 
                $diasAproxPartoIni   = $key->dapi;
                $diasAproxPartoFin   = $key->dapf;
            }
        }
        
      
        $seriesNros = (!is_null($request->serie)) ? explode(',',$request->serie) : $request->serie;
        
        $y = 'TIMESTAMPDIFF(YEAR, main.fnac, CURDATE())';
        $dt = $y.'*12';
        $months = 'TIMESTAMPDIFF(MONTH, main.fnac, CURDATE()) -'.$dt;
        $edad = 'CONCAT('.$y.',"-",'.$months.')';

        $monthsPre = 'TIMESTAMPDIFF(MONTH, sgprenhezs.fepre, CURDATE())';
        $mP        = $monthsPre.'*30';
        $daysP = 'DATEDIFF(CURDATE(), DATE_ADD(sgprenhezs.fepre, INTERVAL ' . $monthsPre . ' MONTH))';
        $preDias = $mP.'+'.$daysP;
        
        #$fechaAproxPartoIni = 'DATE_ADD(sgprenhezs.fepre, INTERVAL' . $diasAproxPartoIni .'DAY)';    
        #$fechaAproxPartoFin = 'DATE_ADD(sgprenhezs.fepre, INTERVAL' . $diasAproxPartoFin .'DAY)';

        $ida = 'TIMESTAMPDIFF(DAY, sganims.fecup, CURDATE())';
        

        $query = \App\Models\sganim::select('sganims.id', 'sganims.serie','sganims.chipt_id','sganims.color_pelaje','sganims.fnac','sganims.tipo',
                'sgtipologias.nomenclatura','sgrazas.descripcion','sgrazas.nombreraza','sganims.codmadre','sganims.codpadre','sganims.pajuela','sganims.pesoi',
                'sganims.fecdes','sganims.pesodestete','sganims.pesoactual','sganims.fulpes','sganims.ultgdp',DB::raw("CAST(sganims.serie AS SIGNED) as ordenserie"), DB::raw($ida." ".'as idacal'))
                ->join('sgtipologias', 'sganims.id_tipologia', '=', 'sgtipologias.id_tipologia')
                ->join('sgrazas', 'sganims.idraza', '=', 'sgrazas.idraza')
                ->leftjoin('sgprenhezs','sganims.id','=','sgprenhezs.id_serie')
                
                ->where([['sganims.id_finca', $id_finca],['sganims.status', 1]])
                
                ->with('sglecas')

                ->with('sgpedigree')

                ->with(['promproduccion'=>function ($prom){
                    $prom->selectRaw('id_serie, ROUND(AVG(lt_am),2) as promam, ROUND(AVG(lt_pm),2) as prompm, ROUND(AVG(lttotal),2) as promtotal, ROUND(AVG(lactancia_acumulada),2) as promlactacu, ROUND(AVG(cant_pezones),2) as prompezones')
                         ->groupBy('id_serie');
                }])
                ->with(['sgprenhezs' => function ($q) use ($diasAproxPartoIni, $diasAproxPartoFin) {
                    $q->where('pre_culminada',null)
                      ->ConDatosGestacion($diasAproxPartoIni,$diasAproxPartoFin); 
                }]);
               
                // Filtros dinámicos
                if ($request->serie) $query->whereIn('sganims.serie', $seriesNros);
              
        $seriesBuscadas = $query->orderBy($request->orderby, $request->ordertype)->get();
          
        # Agrupamos con el metodo de la transformada la relacion sganims->sglecas
        /*
        $seriesBuscadas->transform(function ($modelo) {
            // Reemplazamos la colección plana por una agrupada
            $modelo->setRelation('sglecas', $modelo->sglecas->groupBy('nro_ciclo'));
            return $modelo;
        });
        */
        $seriesBuscadas->transform(function ($modelo) {
            // 1. Agrupamos por el campo deseado
            // 2. Iteramos cada grupo y retornamos solo el último registro
            // 3. Reseteamos los índices con values()
            $ultimosRegistros = $modelo->sglecas
                ->groupBy('nro_ciclo')
                ->map(function ($grupo) {
                    return $grupo->last(); 
                    // Nota: Si necesitas un orden específico, usa $grupo->sortBy('fecha')->last();
                })
                ->values(); 

            // Reemplazamos la relación completa por nuestra nueva colección filtrada
            $modelo->setRelation('sglecas', $ultimosRegistros);
            
            return $modelo;
        });    

        $raices = DB::table('sganims')
            ->select('serie','codpadre','codmadre','pesodestete')
            #  ->where('serie',$padre)
            ->distinct()->get();  
            
        

        $pedrigreeGeneral = DB::table('sg_pedigree_pajuelas')->get(); 

        # return $seriesBuscadas;
        
        # Campos de la Cabecera
        $r_serie = $request->serie;
        # Varianle que indica el campo de ordenamiento
        $r_orden        = $request->orderby;
        $r_ordertype    = $request->ordertype;
        
        $cantregistro = $seriesBuscadas->count();

        # Variable para Indicar Tipo de Formato
        $formato = $request->formato;
        
        # Variables para Indicar los logos.
        $urlLogo = $finca->url_logo; 
        $urlLogoSistema = '/storage/imagenes/sisga_logo.png';
        # Variables para Indicar los logos.

        $logoFinca = $urlLogo;    
            
        $logoSistema = $urlLogoSistema; 

        if ($request->formato == "Pdf") {
            $logoFinca = $this->muestraImagen($urlLogo);    
            $logoSistema = $this->muestraImagen($urlLogoSistema); 
        }

        if ($request->formato == "html") {
          
          return view('reports.xls.ficha_individual_animal',get_defined_vars());
        }


        if ($request->formato == "Pdf") {

            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            $pdf = PDF::loadView('reports.ficha_individual_animal',get_defined_vars());
            
            $pdf->setOptions([
                'margin-top'        => 13,
                'page-size'         => 'letter',
                'footer-center'     => '[page]',
                'footer-font-size'  => 8,
                'header-html'  => view('layouts.headers.header_ficha_individual_animal',get_defined_vars()), 
            ]);

            return $pdf->download('Reporte_ficha_individual_animal.pdf');
        }

        /*   
        if ($request->formato == "xls") {
            ini_set('max_execution_time', 3600); // 3600 seconds = 60 minutes
            set_time_limit(3600);

            return Excel::download(new HabilidadExport($finca,$seriesBuscadas,$fechadereporte, $r_serie,$r_tipo,$r_lote,$r_orden,$r_ordertype,$cantregistro,$formato,$logoFinca,$logoSistema), 'Reporte_habilidad_materna.xlsx');
        }
         */   
    }

}
