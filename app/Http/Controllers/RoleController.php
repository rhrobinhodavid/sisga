<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\Role;
use App\Models\sgfinca;
use App\Models\Permission;
use App\Models;
use Carbon\Carbon; 
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','roles.index');

        $finca = sgfinca::findOrFail($id_finca);

        if (! empty($request->search) ) {
            $rol = DB::table('roles')
                ->where('name','like',"%".$request->search."%")
                ->orderBy('id','ASC')
                ->take(4)->paginate(4);
            } else {
            $rol = DB::table('roles')
                ->where('name','like',"%".$request->search."%")
                ->orderBy('id','ASC')
                ->take(10)->paginate(10);
        }

        $permisos = Permission::get();     
            
        return view('auth.roles.roles',compact('rol','permisos','finca'));   
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id_finca)
    {
        //return $request; 
        Gate::authorize('haveaccess','roles.create');
        $finca = sgfinca::findOrFail($id_finca);        
        $permisos = Permission::get(); 
        return view('auth.roles.roles_create',compact('permisos','finca'));   
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','roles.create');
        #Validando los datos
        $request->validate([
            'name'=> [
                'required',
                 Rule::unique('roles')->ignore($request->id),
            ],
            
        ]);

        $campoSlug = str::slug($request['name'], '-');

        $rolNuevo = Role::create([
            'name'=>$request->name,
            'description'=>$request->description,
            'full-access'=>$request->fullaccess,
            'slug'=> $campoSlug,
        ]); 
        
        if ($request->get('idpermiso')) {

           $rolNuevo->permissions()->sync($request->get('idpermiso')); 
        }
    
        return redirect()->route('roles.index',$id_finca)
            ->with('msj', 'Rol registrado satisfactoriamente');
       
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
    public function edit($id_finca, Role $role)
    {   
        Gate::authorize('haveaccess','roles.edit');
        $finca = sgfinca::findOrFail($id_finca);
        #Con esta verificamos si existe una relación role-permission
        $cont=count($role->permissions);

        if ($cont>0) {
            #Si existe entonces recorremos el foreach.
            foreach ($role->permissions as $key ) {
                $permission_role[] = $key->id;    
            }    
        } else {
            #Si no exste el valor de la variable, la pasamos a null
            $permission_role = null; 
        }
        
        $permisos = Permission::get();     

        return view('auth.roles.roles_edit',compact('permisos','role','permission_role','finca'));   
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,  $id_finca, Role $role)
    {
        Gate::authorize('haveaccess','roles.edit');
        $finca = sgfinca::findOrFail($id_finca);
        #Validando los datos
        $request->validate([
            //'name'=> 'required|unique:roles,name,'.$role->id,
            'name'=> 'required',
        ]);

        $campoSlug = str::slug($request['name'], '-');

        $role->update([
            'name'=>$request->name,
            'description'=>$request->description,
            'full-access'=>$request->fullaccess,
            'slug'=> $campoSlug,
        ]);

        if ($request->get('idpermiso')) {

           $role->permissions()->sync($request->get('idpermiso')); 
        }

        return redirect()->route('roles.index',$id_finca)
            ->with('msj', 'Registro actualizado satisfactoriamente');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy( $id_finca, Role $role)
    {
        Gate::authorize('haveaccess','roles.destroy');

        try {
        
            $role->delete();
            return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }
}
