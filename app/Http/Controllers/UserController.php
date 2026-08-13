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
use App\Models\Permission;
use App\Models\sgfinca;
use App\Models;
use Carbon\Carbon; 
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id_finca)
    {
        Gate::authorize('haveaccess','usuario.index');

        $finca = sgfinca::findOrFail($id_finca);
        $user = User::with('roles')->orderBy('id', 'ASC')->paginate(5); 

        //dd($user);

        return view('auth.roles.user',compact('user','finca'));   
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id_finca)
    {
        Gate::authorize('haveaccess','usuario.create');
        
        $finca = sgfinca::findOrFail($id_finca);

        $fincaList = sgfinca::get();

        $user = User::get(); 

        $roles = Role::get();

        return view('auth.roles.user_create',compact('roles','user','finca','fincaList'));   
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $id_finca)
    {
         Gate::authorize('haveaccess','usuario.store');
        //return $request; 
        #Validando los datos
        $finca = sgfinca::findOrFail($id_finca); 
        $request->validate([
            'name'=> 'required',
            'email' => 'required|unique:users,email|email',
            'password' => 'required|min:6',
            'rol'=> 'required',
        ]);

        $password = bcrypt($request->password);         

        #Con el nombre obtenemos las iniciales.
        $sigla_name = '';
        $explodeName = explode(' ',$request->name);
        
        foreach($explodeName as $x){
            $sigla_name .=  $x[0];
        }

        $sigla_user = $sigla_name; 

        $userNuevo = User::create([
            'name'          => $request->name,
            'sigla_user'    => $sigla_user,
            'email'         => $request->email,
            'password'      => $password,
        ]); 
         
        #Aqui asignamos a la tabla pivot user_rol
        if ($request->get('rol')) {

           $userNuevo->roles()->sync($request->get('rol')); 
        }

        #Aqui asignamos a la tabla pivot finca_user
        if ($request->get('idfinca')) {

           $userNuevo->sgfincas()->sync($request->get('idfinca')); 
        }
    
        return redirect()->route('usuario.index',$id_finca)
            ->with('msj', 'Registro creado satisfactoriamente');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
       
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id_finca,  User $usuario)
    {
        Gate::authorize('haveaccess','usuario.edit');
        
        $finca = sgfinca::findOrFail($id_finca);

        $contador = count($usuario->roles);

        if ($contador>0) {
            #Obtenemos el rol de cada usuario.
            foreach ($usuario->roles as $key ) {
                $roles_user = $key->id;    
            }       
        } else {
           #Entonces lo pasamos a null. 
           $roles_user = null;
        }

        #comprobamos si tenemos una relación usuario-finca
        $cont = count($usuario->sgfincas);

        if ($cont>0) {
            #Si la hay entonces obtenemos los id
            foreach ($usuario->sgfincas as $key ) {
                $sgfinca_user [] = $key->id_finca;    
            }       
        } else {
           #Entonces lo pasamos a null. 
           $sgfinca_user = null;
        }
              
        $fincaList = sgfinca::get();

        $user = User::get(); 

        $roles = Role::get();

        return view('auth.roles.user_edit',compact('roles','usuario','user','fincaList','roles_user','sgfinca_user','finca')); 
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id_finca, User $usuario )
    {
        
        Gate::authorize('haveaccess','usuario.update');

        $finca = sgfinca::findOrFail($id_finca);

        #Validando los datos
        $request->validate([
            'name'=> 'required',
            'email' => 'required',
            'password' => 'required|min:6',
            'rol'=> 'required',
        ]);

        $password = bcrypt($request->password);  

        #Con el nombre obtenemos las iniciales.
        $sigla_name = '';
        
        $explodeName = explode(' ',$request->name);
        foreach($explodeName as $x){
            $sigla_name .=  $x[0];
        }       

        $usuario->update([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>$password,
            'sigla_user'    => $sigla_name,
        ]); 
        
        #Aqui asignamos a la tabla pivot user_rol
        if ($request->get('rol')) {

           $usuario->roles()->sync($request->get('rol')); 
        }

        #Aqui asignamos a la tabla pivot finca_user
        if ($request->get('idfinca')) {

           $usuario->sgfincas()->sync($request->get('idfinca')); 
        }
    
        return redirect()->route('usuario.index', $id_finca)
            ->with('msj', 'Registro Actualizado satisfactoriamente');
    }

    /**
     * Remove the specified resource from storage.
     *usuario
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id_finca, User $usuario )
    {
        Gate::authorize('haveaccess','usuario.destroy');
        
        try {
        
            $usuario->delete();
            return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }
    }
}
