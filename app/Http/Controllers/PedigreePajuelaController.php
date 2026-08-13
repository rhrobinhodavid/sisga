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

use \App\Models\sganim  as Sganim;
use \App\Models\sgfinca as Finca;
use \App\Models\sgpaju  as Pajuela;
use \App\Models\sgPedigreePajuela as PedigreePajuela;


class PedigreePajuelaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','pedigree');

        $finca = Finca::findOrFail($id_finca);
        
        $cont = count($finca->sgespecies);
   
        if ($cont>0) {
            #Si la hay entonces obtenemos los id
            foreach ($finca->sgespecies as $key ) {
                $especie_finca = $key->id;    
            }

        } else {
           #Entonces lo pasamos a null. 
            $especie_finca = null;    
        }

        $tipologia = \App\Models\sgtipologia::where([
                                        ['id_especie', $especie_finca],
                                        ['sexo',1],
                                        ['destetado',1],
                                        ])->get();
                
        $promM =  $tipologia->avg('peso');

        $pajuela = Pajuela::where('id_finca',$id_finca)->orderBy('serie','ASC')->get()->unique('serie');

        
        $toro = Sganim::where([
                              ['id_finca', $id_finca],
                              ['status', 1],
                              ['sexo',1],
                              ['pesoactual','>=',$promM]
                              ])->get();

                   
        $pedigreePajuela = PedigreePajuela::all();

        return view('ganaderia.view_pedigree_pajuela', get_defined_vars());

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','pedigree');
        
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        if($request->tipopedigree_modal=='P'){
            $request->validate([
                'pajuelamodal' => ['required',],
            ]);
        }else{
            $request->validate([
                'toromodal' => ['required',],
            ]);
        }

        $toroPajuela  = ($request->tipopedigree_modal=='P') ? $request->pajuelamodal : $request->toromodal ;

        $registerUpdate = PedigreePajuela::findOrFail($request->idreg);

            $registerUpdate->serie         = $toroPajuela;
            $registerUpdate->padre         = $request->padre_modal;
            $registerUpdate->padre_p       = $request->pp_modal;
            $registerUpdate->padre_p_p     = $request->ppp_modal;
            $registerUpdate->padre_p_m     = $request->ppm_modal;

            $registerUpdate->padre_m       = $request->pm_modal;
            $registerUpdate->padre_m_p     = $request->pmp_modal;
            $registerUpdate->padre_m_m     = $request->pmm_modal;

            $registerUpdate->madre         = $request->madre_modal;
            $registerUpdate->madre_p       = $request->mp_modal;
            $registerUpdate->madre_p_p     = $request->mpp_modal;
            $registerUpdate->madre_p_m     = $request->mpm_modal;

            $registerUpdate->madre_m       = $request->mm_modal;
            $registerUpdate->madre_m_p     = $request->mmp_modal;
            $registerUpdate->madre_m_m     = $request->mmm_modal;

            $registerUpdate->tipo_pedigree  = $request->tipopedigree_modal;

        $registerUpdate->save();

        return back()->with('reg', 'ok');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','pedigree');
        
        #return $request; 

        $finca = Finca::findOrFail($id_finca);

        $toroPajuela  = ($request->tipopedigree=='P') ? $request->pajuela : $request->toro ;

        $newRegister = new PedigreePajuela;

            $newRegister->serie         = $toroPajuela;
            $newRegister->padre         = $request->padre;
            $newRegister->padre_p       = $request->pp;
            $newRegister->padre_p_p     = $request->ppp;
            $newRegister->padre_p_m     = $request->ppm;

            $newRegister->padre_m       = $request->pm;
            $newRegister->padre_m_p     = $request->pmp;
            $newRegister->padre_m_m     = $request->pmm;

            $newRegister->madre         = $request->madre;
            $newRegister->madre_p       = $request->mp;
            $newRegister->madre_p_p     = $request->mpp;
            $newRegister->madre_p_m     = $request->mpm;

            $newRegister->madre_m       = $request->mm;
            $newRegister->madre_m_p     = $request->mmp;
            $newRegister->madre_m_m     = $request->mmm;

            $newRegister->tipo_pedigree  = $request->tipopedigree;


        $newRegister-> save(); 

        return back()->with('reg', 'ok');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id_finca, $id)
    {
       
    }

    /**
     * Show the form for editing the specified resource.
     * 
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
       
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
 
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id_finca, $id)
    {
        Gate::authorize('haveaccess','pedigree');
        
        $finca =  \App\Models\sgfinca::findOrFail($id_finca);

        $registerDelete = PedigreePajuela::findOrFail($id);
            
        try {
            
            $registerDelete->delete();

            return back()->with('mensaje', 'ok');     

        }catch (\Illuminate\Database\QueryException $e){
            
            return back()->with('mensaje', 'error');
        }

    }
}
