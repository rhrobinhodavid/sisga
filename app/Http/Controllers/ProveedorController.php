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

use App\Models\sgfinca;
use App\Models\sgproveedor as Proveedor;

class ProveedorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $id_finca)
    {
        $finca = sgfinca::findOrFail($id_finca); 

        if ( !empty($request->table_search) ) {
            $proveedores = \App\Models\sgproveedor::where('nombre_empresa', 'like', $request->table_search."%")
            ->take(7)->paginate(7);        
        } else {
            $proveedores = \App\Models\sgproveedor::paginate(7);    
        }
        

        return view('product.crear_proveedores', compact('finca','proveedores'));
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
        
        Gate::authorize('haveaccess','proveedor.create');
        #Validando los datos
        $request->validate([
            'name'=> [
                'required',
            ],
            'empresa'=> [
                'required',
            ],
            'telef'=> [
                'required',
            ],
        ]);

        $proveedorNuevo = new \App\Models\sgproveedor;

        $proveedorNuevo->nombre_apellido = $request->name; 
        $proveedorNuevo->nombre_empresa  = $request->empresa;
        $proveedorNuevo->direccion       = $request->direccion;
        $proveedorNuevo->ciudad          = $request->ciudad;
        $proveedorNuevo->pais            = $request->pais;
        $proveedorNuevo->telef           = $request->telef;
        $proveedorNuevo->url_web         = $request->url_web;
        $proveedorNuevo->correo          = $request->correo;

        $proveedorNuevo->save();
      
        return redirect()->route('proveedores.index',$id_finca)
            ->with('msj', 'Proveedor registrado satisfactoriamente');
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
    public function edit($id_finca, $id)
    {
         
        Gate::authorize('haveaccess','proveedor.edit');

        $finca = sgfinca::findOrFail($id_finca); 

        $proveedores = \App\Models\sgproveedor::findOrFail($id);    
        
        return view('product.editar_proveedor', compact('finca','proveedores'));      
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id, $id_finca)
    {
         Gate::authorize('haveaccess','proveedor.update');
        //Valida que  las series sean requeridos y que no se repitan.
        $request->validate([
            'name'=> [
                'required',
            ],
            'empresa'=> [
                'required',
            ],
            'telef'=> [
                'required',
            ],
        ]);

        $proveedorUpdate = \App\Models\sgproveedor::findOrFail($id);

        $proveedorUpdate->nombre_apellido = $request->name; 
        $proveedorUpdate->nombre_empresa  = $request->empresa;
        $proveedorUpdate->direccion       = $request->direccion;
        $proveedorUpdate->ciudad          = $request->ciudad;
        $proveedorUpdate->pais            = $request->pais;
        $proveedorUpdate->telef           = $request->telef;
        $proveedorUpdate->url_web         = $request->url_web;
        $proveedorUpdate->correo          = $request->correo;
        
        $proveedorUpdate-> save(); 

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id_finca, $id)
    {
        Gate::authorize('haveaccess','proveedor.destroy');

        $proveedorEliminar = \App\Models\sgproveedor::findOrFail($id);
                
        try {
            $proveedorEliminar->delete();
            return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            return back()->with('mensaje', 'error');
        }
    }
}
