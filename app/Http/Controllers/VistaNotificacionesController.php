<?php

namespace App\Http\Controllers;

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


use \App\Models\sgfinca as Finca;
class VistaNotificacionesController extends Controller
{
    public function vista_notificaciones_prenez(Request $request, $id_finca)
    {
        $finca = Finca::findOrFail($id_finca);

        # Ubicamos los parametros de reproduccion 
        $pR = \App\Models\sgparametros_reproduccion_animal::where('id_finca',$id_finca)->get();

        if ($pR->count()>0 ) {
            foreach ($pR as $infpR) {
                $tiempoGestacion  = $infpR->tiempogestacion;
                $dapi             = $infpR->dapi;
                $dapf             = $infpR->dapf;  
            }
        }else{
            return back()->with('sin','parametros');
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


        $fechApi = 'DATE_ADD(sgprenhezs.fepre, INTERVAL '.$dapi.' DAY)';
        $fechApf = 'DATE_ADD(sgprenhezs.fepre, INTERVAL '.$dapf.' DAY)';

        
        /*''
        */
        # Consulta de Unicamente esos Vientres que Estan pasado de Fecha

        $seriesGestacionOut = DB::table('sganims')
                ->select('sganims.id','sganims.serie','sganims.chipt_id','sganims.codmadre','sganims.codpadre','sganims.edad','sganims.tipo','sganims.destatado','sganims.sexo','sganims.pesoactual','sganims.nombrelote','sganims.pajuela','sgprenhezs.intdiaabi','sgprenhezs.fepre','sgprenhezs.pre_culminada','sgtipologias.nomenclatura','sgprenhezs.dias_prenez',
                    DB::raw($edad." ".'as edadcal'),DB::raw($days." ".'as daysnac'),DB::raw($monthsPre." ".'as mesespre'), DB::raw($ida." ".'as idacal'), DB::raw($daysP." ".'as masdias'),'sganims.reg_asoc','sganims.lprod', DB::raw($preDias." ".'as diasprenada'), 'sgprenhezs.fecap', DB::raw($fechApi." ".'as fechapartoini'), DB::raw($fechApf." ".'as fechapartofin'),'sgprenhezs.id_ciclo','sgprenhezs.tempid','sgprenhezs.estemporada')

                ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sganims.id') 
                ->join('sgtipologias','sganims.id_tipologia','=','sgtipologias.id_tipologia')   
                ->where([
                        ['sganims.status', '=', 1],
                        ['sganims.id_finca', '=', $id_finca],
                        ['sganims.sexo',0],
                        ['sgprenhezs.pre_culminada','=',null],
                        ])
                ->whereRaw($preDias.'>'.$tiempoGestacion)
                #->having('diasprenada','>',$tiempoGestacion)
                ->orderBy('sganims.serie')
                ->get();
               # ->take(8)->paginate(8);

        # Marcamos todas las notificaciones como leidas para el usuario Logueado        
        Auth::user()->unreadNotifications->markAsRead();        
        

        return view('info.vista_tiempo_gestacion_fuera', get_defined_vars());  

    }
}
