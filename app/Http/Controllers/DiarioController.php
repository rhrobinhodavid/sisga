<?php

namespace App\Http\Controllers;

use App\Models;
use Illuminate\Http\Request;
use App\Models\sgfinca;
use App\Models\diario;
use Carbon\Carbon; 
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;


class DiarioController extends Controller
{
      //Retorna a la vista del block
    public function diario(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','diario');

        $finca = sgfinca::findOrFail($id_finca);

        # Primero Obtenemos el Id del usuario logueado
        $userId = auth()->user()->id; 
        
        if (!is_null($request->title)) {
            
            $diario = \App\Models\diario::where([['finca_id',$id_finca],['title','like',"%".$request->title]])
                ->select('diarios.id','diarios.title','diarios.descripcion','diarios.fecha_reg','users.id as usarioid','users.name')
                ->join('users','users.id','=','diarios.user_id')
                ->orderBy('diarios.fecha_reg','DESC')
                ->take(7)->paginate(7);            
        }else{

            $diario = \App\Models\diario::where([['finca_id',$id_finca],])
                ->select('diarios.id','diarios.title','diarios.descripcion','diarios.fecha_reg','users.id as usarioid','users.name')
                ->join('users','users.id','=','diarios.user_id')
                ->orderBy('diarios.fecha_reg','DESC')
                ->take(7)->paginate(7);
        }

            
        #return view('block.blocknotas',compact('blockList','blockListDetail','countDetail','finca'));
        return view('info.diario',get_defined_vars());
    }

    #
    public function form_crear_diario(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','diario.crear');
        #return $request;
        //Se buscala finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $fechaHoy = Carbon::now()->format('Y-m-d'); 

        return view('diario.crear_diario',get_defined_vars());
    }

    public function crear_diario(Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','diario.crear');   
      
        //Validando los datos
        $request->validate([
                  'title'=>'required',
                  'fecha_reg' =>'required',
                  'file'      =>'required|max:16384'#|image|array'
                  ]); 
        //Se buscala finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $cont = count($request->file); 
 
        #Hardcode
        #condicionamos para que al subir imagen no sean mas de 4
        if($cont>4){
            return back()->with('imagen','cant');
        }  

        # Primero Obtenemos el Id del usuario logueado
        $userId = auth()->user()->id; 

        $newRegistro = new \App\Models\diario;

            $newRegistro->title     = $request->title;
            $newRegistro->fecha_reg     = $request->fecha_reg;
            $newRegistro->descripcion   = $request->descripcion;
          #  $newRegistro->url           = $url;
            $newRegistro->finca_id      = $request->id_finca;
            $newRegistro->user_id   = $userId; 

        $newRegistro->save();

        $lastRegister = DB::table('diarios')
            ->select(DB::raw('MAX(id) as ult_id'))
            ->where([
                    ['finca_id',$id_finca],
                    ])
            ->get();

        foreach ($lastRegister as $value) {
            $ultimoId = $value->ult_id;         
        }    

         
        for ($i=0; $i < $cont; $i++) { 

        #$imagenes = $request->file('file')->store('public/imagenes'); 
        $imagenes = $request->file[$i]->store('public/imagenes'); 
        $url = Storage::url($imagenes);
        
        # Registramos los valores en la tabla de detalle asociado un id diario
        $newRegistroDetail = new \App\Models\detalle_diario;

            $newRegistroDetail->url           = $url;
            $newRegistroDetail->diario_id     = $ultimoId; 

        $newRegistroDetail->save();    


        }
                 
        $fechaHoy = Carbon::now()->format('Y-m-d'); 

        return redirect()->route('vista.subir_imagenes',[$id_finca,$ultimoId])->with('msj', 'Registro actualizado satisfactoriamente');
    }

    public function form_subir_imagenes(Request $request, $id_finca, $id)
    {
        Gate::authorize('haveaccess','diario.crear');
        #return $request;
        //Se buscala finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $diario = \App\Models\diario::findOrFail($id);

        $imagenes = DB::table('detalle_diarios')
            ->where([
                    ['diario_id',$diario->id],
                    ])
            ->get(); 

        $fechaHoy = Carbon::now()->format('Y-m-d'); 

        return view('diario.vista_subir_imagenes',get_defined_vars());
    }

    /*
    public function subir_imagenes(Request $request, $id_finca, $id)
    {
        
        Gate::authorize('haveaccess','diario.crear');   
        
        //Validando los datos
        $request->validate([
                  'title'=>'required',
                  'fecha_reg' =>'required',
                #  'file'      =>'required|image|max:2048'
                  ]); 
        //Se buscala finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $imagenes = $request->file('file')->store('public/imagenes');
        
            
        $url = Storage::url($imagenes);

        # Primero Obtenemos el Id del usuario logueado
        $userId = auth()->user()->id; 

        # Registramos los valores en la tabla de detalle asociado un id diario
        $newRegistroDetail = new \App\Models\detalle_diario;

            $newRegistroDetail->url           = $url;
            $newRegistroDetail->diario_id     = $id; 

        $newRegistroDetail->save();    

        # Obtenemos el id del utimo registro en la tabla diario y guardamos en la tabla detalle
        

        $fechaHoy = Carbon::now()->format('Y-m-d'); 

       # return back()->with('msj', 'Registro agregado satisfactoriamente');
    }
    */
    public function form_editar_diario(Request $request, $id_finca,$id)
    {
        
        Gate::authorize('haveaccess','diario.crear');   
        
        

        //Se buscala finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $diario = Diario::findorFail($id);

        $fechaHoy = Carbon::now()->format('Y-m-d'); 

        return view('diario.editar_diario',get_defined_vars());
    }

    public function update_diario(Request $request, $id_finca, $id)
    {
        
        Gate::authorize('haveaccess','diario.update');   
        
        //Validando los datos
        $request->validate([
                  'title'=>'required',
                  'fecha_reg' =>'required',
                  'file'      =>'required|max:16384|array'
                  ]); 
        //Se buscala finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

      
        # Primero Obtenemos el Id del usuario logueado
        $userId = auth()->user()->id; 

        $updateRegistro = \App\Models\diario::findOrFail($id);

            $usuarioId = $updateRegistro->user_id;

            #Validamos que el usuario que edita sea el mismo que subio el archivo
            if ( !($userId==$usuarioId) ) {
                return back()->with('msj','usuario');
            }

            $updateRegistro->title     = $request->title;
            $updateRegistro->fecha_reg     = $request->fecha_reg;
            $updateRegistro->descripcion   = $request->descripcion;
            #$updateRegistro->url       = $url;

        $updateRegistro->save();

       

        $fechaHoy = Carbon::now()->format('Y-m-d'); 

        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }

    public function update_img(Request $request, $id_finca)
    {
        
        Gate::authorize('haveaccess','update.img');   
      
        //Validando los datos
        $request->validate([
            'file' =>  'required|max:16384',
        ]); 
        
        //Se buscala finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $urlImagen = \App\Models\detalle_diario::findOrFail($request->idimagen);

        # Debemos eleminar el archivo antes de atualizar. 
        $urlDelete = str_replace('storage','public',$urlImagen->url); 
        Storage::delete($urlDelete);

        $imagenes = $request->file('file')->store('public/imagenes'); 
        #$imagenes = $request->file[$i]->store('public/imagenes'); 
        $url = Storage::url($imagenes);
        

        $updateRegistroDetail = DB::table('detalle_diarios')
            ->where([
                    ['diario_id',$request->iddiario],
                    ['id',$request->idimagen],
                    ])
            ->update([
                      'url'=>$url,  
                     ]);          
    
        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }

    public function eliminar_img(Request $request, $id_finca, $id)
    {
        
        Gate::authorize('haveaccess','img.eliminar');   
         
        //Se buscala finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $imagen = \App\Models\detalle_diario::findOrFail($id);

        $url = str_replace('storage','public',$imagen->url); 
        
        Storage::delete($url);
        
        $imagen->delete(); 

        
        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }

    public function eliminar_diario(Request $request, $id_finca, $id)
    {
        
        Gate::authorize('haveaccess','diario.eliminar');   
         
        //Se buscala finca por su id - Segun modelo
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $diario = \App\Models\diario::findOrFail($id);

        #Obtenos las Url
        $urlEliminar = DB::table('detalle_diarios')
            ->where([
                    ['diario_id',$diario->id],
                    ])
            ->pluck('url');

        $cont = $urlEliminar->count();     

        for ($i=0; $i < $cont ; $i++) { 
            $url = str_replace('storage','public',$urlEliminar[$i]); 
            Storage::delete($url);
        }
        
        $urlImagen = DB::table('detalle_diarios')
            ->where([
                    ['diario_id',$diario->id],
                    ])
            ->delete();

        $diario->delete();     
        
        return back()->with('msj', 'Registro actualizado satisfactoriamente');
    }

}
