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

use \App\Models\sgfinca     as Finca;
use \App\Models\sgtanque    as Tanque;
use \App\Models\sglecr      as RegDiarioProdLeche;
use \App\Models\sgAjusteRemanente      as AjusteRemanente;
use \App\Models\User        as User;

class AjusteRemanenteController extends Controller
{
    
    //Obtener el ultimo registro de produccion 
    public function filterRegDiario(Request $request, $id_finca ,$id)
    {

        if($request->ajax()){
            $ultReg = RegDiarioProdLeche::ultimoRegistro($id_finca,$id); 
            return response()->json($ultReg);
        }
    }

    public function crar_registro_remanente(Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','ajuste');

        $finca = Finca::findOrFail($id_finca);

        $fechaHoy = Carbon::now()->format('Y-m-d');
        
        $tanque = Tanque::where('id_finca',$id_finca)->get();

        $ajusteRemanente = DB::table('sg_ajuste_remanentes')
            ->select('sg_ajuste_remanentes.id','sg_ajuste_remanentes.fecha','sg_ajuste_remanentes.cant_ajustada','sg_ajuste_remanentes.observ','sg_ajuste_remanentes.resp','sg_ajuste_remanentes.tanque_id','sg_ajuste_remanentes.id_finca','sg_ajuste_remanentes.user_id','users.sigla_user','sgtanques.nombre','sg_ajuste_remanentes.created_at')
            ->join('users','sg_ajuste_remanentes.user_id','=','users.id')
            ->join('sgtanques','sg_ajuste_remanentes.tanque_id','=','sgtanques.id')
            ->where([
                    ['sg_ajuste_remanentes.id_finca',$id_finca],
                    ])
            ->orderBy('sg_ajuste_remanentes.fecha','DESC')
            ->get();
           
            
        return view('milkproduction.ajuste_remanente',get_defined_vars());   
    }

    public function save_ajuste_remanente (Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','ajuste.save');

        # Obtenemos informacion de la finca.
        $finca = Finca::findOrFail($id_finca);

        # Obtenemos el usuario logueado
        $userId = auth()->id();

        # Con el Id del Usuario Logueado obtendremos las siglas del nombre del usuario logueado
        $userLog = User::findOrFail($userId);

        # Creamos los campos para validacion

        if(is_null($request->fecha)){
            return back()->with('campofecha','vacio');
        }

        if(is_null($request->cant_ajuste) || ($request->cant_ajuste==0) ){
            return back()->with('campoCant','vacio');
        }

        if(is_null($request->obser) || empty($request->obser) ){
            return back()->with('campoObserv','vacio');
        }
            

        # Aqui guardamos el registro
        try {
        
            $newRegister = new AjusteRemanente;

                $newRegister->fecha         = $request->fecha;
                $newRegister->cant_ajustada = $request->cant_ajuste;
                $newRegister->observ        = $request->obser;
                $newRegister->resp          = $userLog->sigla_user;
                $newRegister->tanque_id     = $request->tanque;
                $newRegister->id_finca      = $id_finca;
                $newRegister->user_id       = $userId;
            $newRegister->save();
            
            # Aqui hacemos el Update del Tanque y el ajuste como tal
            $updateTanque = Tanque::findOrFail($request->tanque);
                $queda               = $updateTanque->queda;
                $updateTanque->queda = $queda - $request->cant_ajuste;
            $updateTanque->save();
                
            return back()->with('msj','succes');

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('msj', 'error');
        }
    }

    public function eliminar_registro_ajuste($id_finca, $id)
    {
  
        Gate::authorize('haveaccess','ajuste.eliminar');

        $AjusteRemanente = AjusteRemanente::findOrFail($id);
        $idTanque       = $AjusteRemanente->tanque_id;
        $cant_ajustada  = $AjusteRemanente->cant_ajustada;

        try {

            # Se elimina el registro
            $AjusteRemanente->delete();

            # Aqui hacemos el Update del Tanque regresando el valor de
            # la cantidad ajustada.
            $updateTanque = Tanque::findOrFail($idTanque);
                $queda               = $updateTanque->queda;
                $updateTanque->queda = $queda + $cant_ajustada;
            $updateTanque->save();

        
            return back()->with('msj', 'deleteok');     

        }catch (\Illuminate\Database\QueryException $e){
        
            return back()->with('mensaje', 'error');
        
        }
    }


}
