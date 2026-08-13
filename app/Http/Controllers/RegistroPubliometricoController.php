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

use App\Models\sgfinca as Finca;


class RegistroPubliometricoController extends Controller
{
    public function rg_publiometrico (Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','publiometrico');
        
        $finca = Finca::findOrFail($id_finca);

        # Mostramos la Vista de para los registros publiometricos en la tabla
        $registroPubli = DB::table('publiometricos')
            ->select('publiometricos.id','publiometricos.fecha','publiometricos.cant_lluvia','publiometricos.temperatura','publiometricos.observacion','publiometricos.user_id','users.sigla_user','publiometricos.id_finca','publiometricos.created_at')
            ->join('users','publiometricos.user_id','=','users.id')
            ->where([
                    ['publiometricos.id_finca',$id_finca],
                    ])
            ->get();

        # Para mostrar los registros por anho en la grafica    
        $regPubliYear = DB::table('publiometricos')
            ->select(DB::raw('YEAR(fecha) as anho'))
            ->where([
                    ['id_finca',$id_finca],
                    ])
            ->groupBy('anho')
            ->orderBy('anho','ASC')
            ->get();  

        return view('publiometrico.vista_registro_publiometrico', get_defined_vars());
    }

    public function save_publiometrico_register(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','publiometrico.save');
        
        $usuarioId = auth()->id();
     
        $finca = Finca::findOrFail($id_finca);

            $newRegister = new \App\Models\Publiometrico;

                $newRegister->fecha         =  $request->fecha;
                $newRegister->cant_lluvia   =  $request->cant_lluvia;
                $newRegister->temperatura   =  $request->temperatura;
                $newRegister->observacion  =  $request->observacion;
                $newRegister->id_finca      =  $id_finca;
                $newRegister->user_id       =  $usuarioId;
            $newRegister->save();    

        return back()->with('ok','registro');
    }

    public function update_publiometrico_register(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','publiometrico.update');
        
        $usuarioId = auth()->id();
     
        $finca = Finca::findOrFail($id_finca);

            $updateReg = \App\Models\Publiometrico::findOrFail($request->idreg);


        try {

                $updateReg->fecha         =  $request->fechaedit;
                $updateReg->cant_lluvia   =  $request->cant_lluviaedit;
                $updateReg->temperatura   =  $request->temperaturaedit;
                $updateReg->observacion   =  $request->observacionedit;
                $updateReg->user_id       =  $usuarioId;
            $updateReg->save();


        }catch (\Illuminate\Database\QueryException $e){
             return back()->with('error','update');
        } 

        return back()->with('ok','update');    
    }

    public function eliminar_publiometrico_register($id_finca, $id)
    {
        Gate::authorize('haveaccess','publiometrico.eliminar');
        
        $finca = Finca::findOrFail($id_finca);

        try {

            $deleteReg = \App\Models\Publiometrico::findOrFail($id);  
            $deleteReg->delete();


        }catch (\Illuminate\Database\QueryException $e){
             return back()->with('error','delete');
        }  

           return back()->with('ok','delete');   
    }


    public function getDataPubliometrico(Request $request, $id_finca, $year)
    {

        #$data = Data::find($id);
        $data = DB::table('publiometricos')
                 ->select(DB::raw('YEAR(fecha) as anho'),DB::raw('MONTH(fecha) as mes'), DB::raw('SUM(cant_lluvia) as total_lluvia') )
                ->where([
                        ['id_finca',$id_finca],
                        ])
                ->whereYear('fecha',$year)
                ->groupBy('anho','mes')
                ->orderBy('anho','ASC')            
                ->orderBy('mes','ASC') 
                ->get();   

        // Asegúrate de retornar los datos que necesitan O puedes agregar más campos según tus necesidades
        return response()->json($data);
    }

}
