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

use \App\Models\sgfinca as Finca;
use \App\Models\User as User;
class PlanSanitarioVacunaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','vacunacion');
        
        $finca = Finca::findOrFail($id_finca);
        $fechaHoy = Carbon::now()->format('Y-m-d');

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

        $hayResquest = (! is_null($request->buscador)) ? 1 : 0 ;

        if(! is_null($request->buscador)){
            
            $slice_serie = explode(',',$request->buscador);

            $seriesactivas = DB::table('sganims')
                ->select('sganims.id','sganims.serie','sganims.chipt_id','sganims.codmadre','sgrazas.nombreraza','sganims.codpadre','sganims.edad','sganims.tipo','sganims.destatado','sganims.sexo','sganims.pesoactual','sganims.nombrelote','sganims.pajuela','sgprenhezs.intdiaabi','sgprenhezs.fepre','sgprenhezs.pre_culminada','sgtipologias.nomenclatura','sgprenhezs.dias_prenez',
                    DB::raw($edad." ".'as edadcal'),DB::raw($days." ".'as daysnac'), DB::raw($monthsPre." ".'as mesespre'), DB::raw($ida." ".'as idacal'), DB::raw($daysP." ".'as masdias'),'sganims.reg_asoc','sganims.lprod', DB::raw($preDias." ".'as diasprenada')  )
                ->leftjoin('sgprenhezs','sgprenhezs.id_serie','=','sganims.id')
                ->join('sgrazas','sganims.idraza','=','sgrazas.idraza')
                ->join('sgtipologias','sganims.id_tipologia','=','sgtipologias.id_tipologia')
                ->where([
                        ['sganims.status', '=', 1],
                        ['sganims.id_finca', '=', $finca->id_finca]
                        ])   
                ->whereIn('sganims.serie', $slice_serie)
                ->orderBy('sganims.serie')
                ->get();

        }
           
        $tipoVacuna = DB::table('sg_tipo_vacunas')
            ->where([
                    ['finca_id',$id_finca],
                    ])
            ->get();
                 

        $productosMed = DB::table('sg_products')
            ->select('sg_products.id','sg_products.nombre as nombreproducto','sg_products.stock','sg_products.categoria_id','sg_categorias.nombre as categoria')
            ->join('sg_categorias','sg_categorias.id','=','sg_products.categoria_id')
            ->where([
                    ['sg_products.id_finca',$id_finca],
                    ['sg_categorias.grupo','=','MED'], # HARDCODE Se usa este valor para mostrar solamente productos medicos 
                    ])
            ->get();

        $palpador   = User::where('id', '!=', 1)->get();
        
 
        return view('plansanitario.view_register_vaccination', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $id_finca)
    {
        return $request;
        
        Gate::authorize('haveaccess','vacunacion.registrar');
        $finca = Finca::findOrFail($id_finca);


    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
