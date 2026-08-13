<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

use App\Models\sgProducts as Producto;
use App\Models\sgproveedor as Proveedor;
use App\Models\sgCategorias as Categoria;
use App\Models\sgfinca as Finca;
use App\Models\sgEntradaProducto;

class MedicalController extends Controller
{
    
    public function producto (Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','producto'); 

        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $producto = Producto::with('sgproveedor')->where('id_finca',$id_finca)->get();
    

        $proveedores = Proveedor::get();

        $categoria = Categoria::where('id_finca',$id_finca)->get();


        return view('product.producto', get_defined_vars()); 

    }

    
    public function entrada_producto(Request $request, $id_finca)
    {
        

        $request->validate([
            'productonew'       => ['required',],
            'fechaentrada'      => ['required',],
            'cantidadentrada'   => ['required',],
        ]);
        
        #Con el request buscmos la informacion de la pajuela
        $productoActual = DB::table('sg_products')
            ->where([
                    ['nombre',$request->productonew],
                    ['id_finca',$id_finca],
                    ])
            ->get();

        foreach ($productoActual as $value) {
            $cantMini = $value->entrada; #Cantidad entrada
            $cantMaxi = $value->salida; #Cantidad salida
            $cant     = $value->stock; #Cantidad disponible
            $idcategoria = $value->categoria_id;            
        }    

        $cantEntrada = $cantMini + $request->cantidadentrada;
        $cantDisponi = $cant + $request->cantidadentrada;
        
        #Actualizamos la Entrada
        $updateRegistro = DB::table('sg_products')
            ->where([
                    ['id_finca',$id_finca],
                    ['nombre','=',$request->productonew],
                    ])
            ->update([
                      'entrada' =>$cantEntrada,
                      'stock'   =>$cantDisponi,
                      'obser'   =>$request->obserentrada,
                     ]);

        $request->costoe = str_replace ( ',', '', $request->costoe);    

        # Creamos una entrada para 
        $entradaNueva = new \App\Models\sgEntradaProducto;

            $entradaNueva->producto      = $request->productonew;
            $entradaNueva->fechaentrada  = $request->fechaentrada;
            $entradaNueva->notafactura   = $request->notafactura;
            $entradaNueva->cant          = $request->cantidadentrada;
            $entradaNueva->obser         = $request->obserentrada;
            $entradaNueva->costo         = (float) $request->costoe;
            $entradaNueva->id_finca      = $id_finca;

        $entradaNueva-> save(); 

        return back()->with('reg', 'ok');  

    }

   
    public function crear_producto(Request $request, $id_finca)
    {
        #return $request;
        Gate::authorize('haveaccess','producto.crear');            
               
        $request->validate([
            #'nombre' => ['required', 
            #                    Rule::unique('sg_products')->ignore($request->id),                                
       # ],
            'nombre'    => ['required','unique:sg_products,id_finca'],
            'fecr'      => ['required',],
            'entrada'   => ['required',],
        ]);

        $request->costo = str_replace ( ',', '', $request->costo);

        $productoNew = new Producto;

             $productoNew->nombre       = $request->nombre;
             $productoNew->unidad       = $request->unid;
             $productoNew->precio       = (float) $request->costo;
             $productoNew->categoria_id = $request->categoria;
             $productoNew->entrada      = $request->entrada;
             $productoNew->salida       = $request->salida;
             $productoNew->stock        = $request->stock;
             $productoNew->obser        = $request->obser;
             $productoNew->id_finca     = $id_finca;

        $productoNew->save();

        # Creamos una entrada para 
        $entradaNueva = new \App\Models\sgEntradaProducto;

            $entradaNueva->producto      = $request->nombre;
            $entradaNueva->fechaentrada  = $request->fecr;
            $entradaNueva->notafactura   = $request->notafactura;
            $entradaNueva->cant          = $request->entrada;
            $entradaNueva->obser         = $request->obser;
            $entradaNueva->costo         = $request->costo;
            $entradaNueva->id_finca      = $id_finca;

        $entradaNueva-> save(); 

        if ($request->get('orig')) {
            $productoNew->sgproveedor()->sync($request->get('orig')); 
        }

        return back()->with('reg', 'ok');
    }

 
  
    public function editar_producto(Request $request, $id_finca, $id)
    {
        $finca = \App\Models\sgfinca::findOrFail($id_finca);

        $producto = Producto::findOrFail($id);
    
        $proveedores = Proveedor::get();

        $categoria = Categoria::where('id_finca',$id_finca)->get();


        return view('product.editar_producto', get_defined_vars()); 
    }

  
    public function update_producto(Request $request, $id_finca, $id)
    {
       #return $request;
        Gate::authorize('haveaccess','producto.crear');            
               
        $request->validate([
            'nombre'  => ['required',],
            'entrada'   => ['required',],
        ]);

        $request->costo = str_replace ( ',', '', $request->costo);


        $productoUpdate = Producto::findOrFail($id);

             $productoUpdate->nombre       = $request->nombre;
             $productoUpdate->unidad       = $request->unid;
             $productoUpdate->precio       = (float) $request->costo;
             $productoUpdate->categoria_id = $request->categoria;
             $productoUpdate->entrada      = $request->entrada;
             $productoUpdate->salida       = $request->salida;
             $productoUpdate->stock        = $request->stock;
             $productoUpdate->obser        = $request->obser;
             $productoUpdate->id_finca     = $id_finca;

        $productoUpdate->save();

       

        if ($request->get('orig')) {
            $productoUpdate->sgproveedor()->sync($request->get('orig')); 
        }

        return back()->with('reg', 'ok');
    }

    
    public function eliminar_producto(Request $request, $id_finca, $id)
    {
        Gate::authorize('haveaccess','producto.eliminar');

        $productoDestroy = Producto::findOrFail($id);
                
        try {

                $productoDestroy->delete();
            
                return back()->with('mensaje', 'ok');     

            }catch (\Illuminate\Database\QueryException $e){
            
                return back()->with('mensaje', 'error');
            
            }
    }

    
    public function salidaproducto(Request $request, $id_finca)
    {
        Gate::authorize('haveaccess','producto.salida');
       
        # Se buscala finca por su id - Segun modelo
        $finca = Finca::findOrFail($id_finca);

        # Se trae el modelo de pajuela por el id de finca
        $producto = Producto::where('id_finca', '=', $finca->id_finca)->get();

    
        return view('product.salida_producto', get_defined_vars());

    }

    public function salida_producto(Request $request, $id_finca)
    {

        Gate::authorize('haveaccess','producto.salida');            
            
        $request->validate([
            'fechaentrada'      => ['required',],
            'cantidadentrada'   => ['required',],
        ]);
    
        $finca = \App\Models\sgfinca::findOrFail($id_finca);    

        #Con el request buscmos la informacion de la pajuela
        $productoActual = DB::table('sg_products')
            ->where([
                    ['nombre',$request->nombreproducto],
                    ['id_finca',$id_finca],
                    ])
            ->get();

        foreach ($productoActual as $value) {
            $cantMini = $value->entrada; #Cantidad entrada
            $cantMaxi = $value->salida; #Cantidad salida
            $cant     = $value->stock; #Cantidad disponible                  
        }    

        $cantSalida     = $cantMaxi + $request->cantidadentrada;
        $cantDisponi    = $cant - $request->cantidadentrada;
    
        #Validamos que la cantidad a sali no sea mayor a la cantidad disponible

        if ($request->cantidadentrada>$cant) {
            return back()->with('salida','error');
        }

        #Actualizamos la Entrada
        $updateRegistro = DB::table('sg_products')
            ->where([
                    ['id_finca',$id_finca],
                    ['nombre','=',$request->nombreproducto],
                    ])
            ->update([
                      'salida'=>$cantSalida,
                      'stock'=>$cantDisponi,
                      'obser'=>$request->obserentrada,
                     ]);

        $salidaNueva = new \App\Models\sgSalidaProducto;

            $salidaNueva->producto        = $request->nombreproducto;
            $salidaNueva->fechsalida     = $request->fechaentrada;
            $salidaNueva->procede         = $finca->nombre;
            $salidaNueva->destino         = $finca->nombre;
            $salidaNueva->cant            = $request->cantidadentrada;
            $salidaNueva->obser           = $request->obserentrada;
            $salidaNueva->id_finca        = $id_finca;

        $salidaNueva-> save(); 

        return redirect()->route('productos',$id_finca)->with('reg', 'ok');


    }

}
