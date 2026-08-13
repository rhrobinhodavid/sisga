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
use App\Models\SgTipoVacunas as TipoVacuna;

class TipoVacunaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $id_finca)
    {
        # return $request;
        
        Gate::authorize('haveaccess','vacunacion');

        $finca = Finca::findOrFail($id_finca);

        $tipoVacunacion =  DB::table('sg_tipo_vacunas')
            ->select('sg_tipo_vacunas.id','sg_tipo_vacunas.tipo','sg_categorias.nombre','sg_tipo_vacunas.categoria_id')
            ->join('sg_categorias','sg_categorias.id','=','sg_tipo_vacunas.categoria_id')
            ->where([
                    ['sg_tipo_vacunas.finca_id',$id_finca],
                    ])
            ->get(); 

        $categoria = DB::table('sg_categorias')
            ->where([
                    ['id_finca', $id_finca],
                    ['grupo','=','MED'], # HARCODE filtrado para ese valor unicamente.  
                    ])
            ->get();

        return view('plansanitario.view_tipo_vaccination', get_defined_vars());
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
        Gate::authorize('haveaccess','vacunacion.save');
    
        #return $request;

        //Validando los datos
        $request->validate([
            'vacunacion'=>[
                'required',
                'unique:sg_tipo_vacunas,tipo,NULL,NULL,finca_id,'. $id_finca,
            ],
            'categoria'=>['required',],
        ]);
    
        $newRegister = new TipoVacuna;

            $newRegister->tipo          = $request->vacunacion;
            $newRegister->categoria_id  = $request->categoria;
            $newRegister->finca_id      = $id_finca;

        $newRegister-> save(); 
     
        # return redirect()->route('vacunacion.index',$id_finca)->with('registro', 'success');
        return back()->with('registro', 'success');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id_finca, $id)
    {
        
        Gate::authorize('haveaccess','vacunacion.actualizar');

        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        $request->validate([
            'tipovacuna'        => ['required',],
            'categoriamodal'    => ['required',],
        ]);

        $registerUpdate = TipoVacuna::findOrFail($request->idtipovacuna);

            $registerUpdate->tipo           = $request->tipovacuna;
            $registerUpdate->categoria_id   = $request->categoriamodal;
            
        $registerUpdate->save();

        return back()->with('reg', 'ok');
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
    public function update(Request $request, $id_finca, $id)
    {
        //
    }

   

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id_finca, $id)
    {
        
        Gate::authorize('haveaccess','vacunacion.eliminar');
        
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        $registerDelete = TipoVacuna::findOrFail($id);
            
        try {
            
            $registerDelete->delete();

            return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }

    }
}
