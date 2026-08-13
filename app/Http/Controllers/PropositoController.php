<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\sgfinca;
use App\Models\sgProposito as Proposito;
use App\Models;
use Carbon\Carbon; 

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Validation\Rule;



class PropositoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $id_finca)
    {
       Gate::authorize('haveaccess','proposito.index');

        $finca = sgfinca::findOrFail($id_finca);

        $proposito = DB::table('sg_propositos')
                ->where('nombre','like',"%".$request->search."%")
                ->orderBy('id','ASC')
                ->get();
        /*        
        if (! empty($request->search) ) {
            $proposito = DB::table('sg_propositos')
                ->where('nombre','like',"%".$request->search."%")
                ->orderBy('id','ASC')
                ->take(4)->paginate(4);
            } else {
                
            $proposito = DB::table('sg_propositos')
                ->where('nombre','like',"%".$request->search."%")
                ->orderBy('id','ASC')
                ->get();
        }
        */
        return view('varcontrol.view_proposito', get_defined_vars());  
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
  
        Gate::authorize('haveaccess','proposito.create');
        #Validando los datos
        $request->validate([
            'nombre'=> [
                'required',
                 Rule::unique('sg_propositos')->ignore($request->id),
            ],
            
        ]);
  
        $propositoNuevo = Proposito::create([
            'nombre'        =>$request->nombre,
            'descripcion'   =>$request->descripcion,
        ]); 
        
        /*
        if ($request->get('idpermiso')) {

           $rolNuevo->permissions()->sync($request->get('idpermiso')); 
        }
        */    
        return redirect()->route('proposito.index',$id_finca)
            ->with('registro', 'success');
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
    public function edit($id_finca, Proposito $proposito)
    {
        
        Gate::authorize('haveaccess','proposito.edit');

        $finca = sgfinca::findOrFail($id_finca);

        return view('varcontrol.proposito_edit',get_defined_vars());   
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_finca, Proposito $proposito)
    {
        Gate::authorize('haveaccess','proposito.edit');
 
        $finca = sgfinca::findOrFail($id_finca);
      
        $request->validate([

            'nombre'=> 'required',
        ]);

        $proposito->update([
            'nombre'        =>$request->nombre,
            'descripcion'   =>$request->descripcion,
        ]);

        return redirect()->route('proposito.index',$id_finca)
            ->with('registro', 'updatesuccess');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id_finca, Proposito $proposito)
    {
       Gate::authorize('haveaccess','proposito.destroy');

        try {
        
            $proposito->delete();
            
            return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }

    }
}
