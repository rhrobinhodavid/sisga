<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RutasController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MedicalController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\AutoProcces;
use App\Http\Controllers\DiarioController;
use App\Http\Controllers\OperationController;
use App\Http\Controllers\PropositoController;
use App\Http\Controllers\PlanSanitarioVacunaController;
use App\Http\Controllers\TipoVacunaController;
use App\Http\Controllers\PedigreePajuelaController;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Crypt;
use App\Models\User;
/*
Route::get('/', function () {
    return view('welcome');
}); 

/*---> Estas son las rutas para el ingreso 
del sistema según el siste map <---*/

/*Ruta principal del sistemas*/
Route::get('/', [RutasController::class, 'inicio' ])->name('inicio'); 


/*--->*/
Route::get('home', [RutasController::class, 'home' ])->name('home'); 

/*--->*/

/*En esta ruta obtenemos el listado de todas las fincas*/
Route::get('/home/fincas', [App\Http\Controllers\HomeController::class, 'fincas'])->name('fincas');

/*Con ésta ruta pasamos los argumentos al controlador registro y guardar en la tabla finca */
Route::post('/home/fincas', [App\Http\Controllers\HomeController::class, 'crear'])->name('fincas.crear'); 
/*Con ésta ruta pasamos los argumentos al controlador para editar el registro y guardar en la tabla finca */
Route::get('/home/fincas/{id}', [App\Http\Controllers\HomeController::class, 'editar'])->name('fincas.editar'); 

Route::put('/home/fincas/{id}', [App\Http\Controllers\HomeController::class, 'update'])->name('fincas.update');

Route::delete('/home/fincas/eliminar/{id}', [App\Http\Controllers\HomeController::class, 'eliminar'])->name('fincas.eliminar'); 

/*-->Fin Rutas Finca*/




/*Ruta para la vista administrativa*/

Route::get('/home/sisga-admin/finca/{id}', [App\Http\Controllers\HomeController::class, 'admin'])->name('admin');

Route::get('/home/sisga-admin/finca/{id}/series-activas', [App\Http\Controllers\HomeController::class, 'series_activas'])->name('series_activas');  

Route::get('/home/sisga-admin/finca/{id}/series-inactivas', [App\Http\Controllers\HomeController::class, 'series_inactivas'])->name('series_inactivas');  

Route::get('/home/sisga-admin/finca/{id}/series-por-destetar', [App\Http\Controllers\HomeController::class, 'series_pordestetar'])->name('series_pordestetar');  

Route::get('/home/sisga-admin/finca/{id}/series-productivas', [App\Http\Controllers\HomeController::class, 'series_hembras_productivas'])->name('series_hembras_productivas');  


# Ruta para el filtrado de la Grafica de Gestión Reproductiva Anual 
Route::get('/home/sisga-admin/finca/{id_finca}/gestion-reproductiva/{year}', 
    [App\Http\Controllers\HomeController::class, 'getDataYear'])->name('gestionfiltrerChartsYear');


# Ruta para el filtrado de la Grafica de Indicadores Productivos 
Route::get('/home/sisga-admin/finca/{id_finca}/indicadores-reproductivos/{year}', 
    [App\Http\Controllers\HomeController::class, 'indicadoresgetDataYear'])->name('indicadoresfiltrerChartsYear');


# Ruta para el filtrado de la Grafica de Temporada (Obtenemos las cantidades de Servicios, Prenez por temporada)
Route::get('/home/sisga-admin/finca/{id_finca}/data-temporada/{idtemp}', 
    [App\Http\Controllers\HomeController::class, 'temporadaMontagetDataId'])->name('temporadaMontafiltrerChartsId');

# Ruta para el filtrado de la Grafica de Temporada (Obtenemos las cantidades de Servicios, Prenez por temporada)
Route::get('/home/sisga-admin/finca/{id_finca}/data-temporada-percent/{idtemp}', 
    [App\Http\Controllers\HomeController::class, 'temporadaMontaPercentgetDataId'])->name('temporadaMontaPercentfiltrerChartsId');


# Ruta para mostrar la vista de Series Proximas a ser Secadas

Route::get('/home/sisga-admin/finca/{id}/series-proximas-secar', [App\Http\Controllers\HomeController::class, 'series_proximas_secar'])->name('series_proximas_secar'); 


Route::get('/home/sisga-admin/finca/{id}/casos-pendientes', [App\Http\Controllers\HomeController::class, 'casos_pendientes_home'])->name('casos_pendientes_home'); 





/*--->*/

/***********************************************
* Inicio Ruta de Variable de Control Especie
************************************************/

Route::get('/home/sisga-admin/finca/{id_finca}/especie', [App\Http\Controllers\HomeController::class, 'especie'])->name('especie');
/*
Route::get('/home/sisga-admin/especie', [App\Http\Controllers\HomeController::class, 'especie'])->name('especie');
*/
Route::post('/home/sisga-admin/finca/{id_finca}/especie', [App\Http\Controllers\HomeController::class, 'crear_especie'])->name('especie.crear');

Route::get('/home/sisga-admin/finca/{id_finca}/especie/{id}', [App\Http\Controllers\HomeController::class, 'editar_especie'])->name('especie.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/especie/{id}', [App\Http\Controllers\HomeController::class, 'update_especie'])->name('especie.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/especie/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_especie'])->name('especie.eliminar'); 

/***********************************************
* Fin Ruta de Variable de Control Especie
************************************************/

/***********************************************
* Inicio Ruta de Variable de Control raza
************************************************/

Route::get('/home/sisga-admin/finca/{id_finca}/raza', [App\Http\Controllers\HomeController::class, 'raza'])->name('raza');
/*
Route::get('/home/sisga-admin/raza', [App\Http\Controllers\HomeController::class, 'raza'])->name('raza');
*/

Route::post('/home/sisga-admin/finca/{id_finca}/raza', [App\Http\Controllers\HomeController::class, 'crear_raza'])->name('raza.crear'); 

Route::get('/home/sisga-admin/finca/{id_finca}/raza/{id}', [App\Http\Controllers\HomeController::class, 'editar_raza'])->name('raza.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/raza/{id}', [App\Http\Controllers\HomeController::class, 'update_raza'])->name('raza.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/raza/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_raza'])->name('raza.eliminar'); 

/***********************************************
* End Ruta de Variable de Control raza
************************************************/


/***********************************************
* Inicio Ruta de Variable de Control Tipologia
************************************************/
/*Ruta para la vista tipologia*/
Route::get('/home/sisga-admin/finca/{id_finca}/tipologias', [App\Http\Controllers\HomeController::class, 'tipologia'])->name('tipologia');
/*
Route::get('/home/sisga-admin/tipologias', [App\Http\Controllers\HomeController::class, 'tipologia'])->name('tipologia');
*/

Route::post('/home/sisga-admin/finca/{id_finca}/tipologias', [App\Http\Controllers\HomeController::class, 'crear_tipo'])->name('tipologia.crear'); 

Route::get('/home/sisga-admin/finca/{id_finca}/tipologias/{id}', [App\Http\Controllers\HomeController::class, 'editar_tipo'])->name('tipologia.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/tipologias/{id}', [App\Http\Controllers\HomeController::class, 'update_tipo'])->name('tipologia.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/tipologias/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_tipo'])->name('tipologia.eliminar'); 

/***********************************************
* End Ruta de Variable de Control Tipologia
************************************************/

/***********************************************
* Inicio de Ruta para la vista Condiciones Corporales
************************************************/


Route::get('/home/sisga-admin/finca/{id_finca}/condicion-corporal', [App\Http\Controllers\HomeController::class, 'condicion_corporal'])->name('condicion_corporal');

Route::post('/home/sisga-admin/finca/{id_finca}/condicion-corporal', [App\Http\Controllers\HomeController::class, 'crear_condicioncorporal'])->name('condicion_corporal.crear'); 

Route::get('/home/sisga-admin/finca/{id_finca}/condicion-corporal/{id}', [App\Http\Controllers\HomeController::class, 'editar_condicion'])->name('condicion_corporal.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/condicion-corporal/{id}', [App\Http\Controllers\HomeController::class, 'update_condicion'])->name('condicion_corporal.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/condicion-corporal/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_condicion'])->name('condicion_corporal.eliminar'); 

/***********************************************
* End de Ruta para la vista Condiciones Corporales
************************************************/

/***********************************************
* *Ruta para el diagnostico de palpaciones
************************************************/

Route::get('/home/sisga-admin/finca/{id_finca}/diagnostico-palpaciones', [App\Http\Controllers\HomeController::class, 'diagnostico_palpaciones'])->name('diagnostico_palpaciones');

Route::post('/home/sisga-admin/finca/{id_finca}/diagnostico-palpaciones', [App\Http\Controllers\HomeController::class, 'crear_diagnosticopalpaciones'])->name('diagnostico_palpaciones.crear'); 

Route::get('/home/sisga-admin/finca/{id_finca}/diagnostico-palpaciones/{id}', [App\Http\Controllers\HomeController::class, 'editar_diagnostico_palpaciones'])->name('diagnostico_palpaciones.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/diagnostico-palpaciones/{id}', [App\Http\Controllers\HomeController::class, 'update_diagnostico_palpaciones'])->name('diagnostico_palpaciones.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/diagnostico-palpaciones/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_diagnostico_palpaciones'])->name('diagnostico_palpaciones.eliminar'); 
/*-->> End Ruta palpaciones*/

/*Ruta para motivos de entrada y salidas de series*/

Route::get('/home/sisga-admin/finca/{id_finca}/motivos-entrada-salida', [App\Http\Controllers\HomeController::class, 'motivo_entrada_salida'])->name('motivo_entrada_salida');
/*
Route::get('/home/sisga-admin/motivos-entrada-salida', [App\Http\Controllers\HomeController::class, 'motivo_entrada_salida'])->name('motivo_entrada_salida');
*/
Route::post('/home/sisga-admin/finca/{id_finca}/motivos-entrada-salida', [App\Http\Controllers\HomeController::class, 'crear_motivo_entrada_salida'])->name('motivo_entrada_salida.crear'); 

Route::get('/home/sisga-admin/finca/{id_finca}/motivos-entrada-salida/{id}', [App\Http\Controllers\HomeController::class, 'editar_motivo_entrada_salida'])->name('motivo_entrada_salida.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/motivos-entrada-salida/{id}', [App\Http\Controllers\HomeController::class, 'update_motivo_entrada_salida'])->name('motivo_entrada_salida.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/motivos-entrada-salida/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_motivo_entrada_salida'])->name('motivo_entrada_salida.eliminar'); 
/*-->> End Ruta motivos*/


/*Ruta para el registro de patologías*/
Route::get('/home/sisga-admin/finca/{id_finca}/patologia', [App\Http\Controllers\HomeController::class, 'patologia'])->name('patologia');

Route::post('/home/sisga-admin/finca/{id_finca}/patologia', [App\Http\Controllers\HomeController::class, 'crear_patologia'])->name('patologia.crear');

Route::get('/home/sisga-admin/finca/{id_finca}/patologia/{id}', [App\Http\Controllers\HomeController::class, 'editar_patologia'])->name('patologia.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/patologia/{id}', [App\Http\Controllers\HomeController::class, 'update_patologia'])->name('patologia.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/patologia/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_patologia'])->name('patologia.eliminar'); 

/*
*Parámetros de Control Ganaderia
*/

/*Ruta para el registro de patologías*/
Route::get('/home/sisga-admin/finca/{id_finca}/parametros', [App\Http\Controllers\HomeController::class, 'parametros'])->name('parametros');


Route::post('/home/sisga-admin/finca/{id_finca}/parametros-ganaderia', [App\Http\Controllers\HomeController::class, 'crear_parametros_ganaderia'])->name('parametros_ganaderia.crear');


Route::post('/home/sisga-admin/finca/{id_finca}/parametros-reproduccion', [App\Http\Controllers\HomeController::class, 'crear_parametros_reproduccion'])->name('parametros_reproduccion.crear');


Route::post('/home/sisga-admin/finca/{id_finca}/parametros-produccion-lechera', [App\Http\Controllers\HomeController::class, 'crear_parametros_produccion_leche'])->name('parametros_produccion_leche.crear');



Route::get('/home/sisga-admin/finca/{id_finca}/parametros-ganaderia/{id}', [App\Http\Controllers\HomeController::class, 'editar_parametros_ganaderia'])->name('parametros_ganaderia.editar');

Route::get('/home/sisga-admin/finca/{id_finca}/parametros-reproduccion/{id}', [App\Http\Controllers\HomeController::class, 'editar_parametros_reproduccion'])->name('parametros_reproduccion.editar');

Route::get('/home/sisga-admin/finca/{id_finca}/parametros-produccion/{id}', [App\Http\Controllers\HomeController::class, 'editar_parametros_produccion_leche'])->name('parametros_produccion_leche.editar');



Route::put('/home/sisga-admin/finca/{id_finca}/parametros-ganaderia/{id}', [App\Http\Controllers\HomeController::class, 'update_parametros_ganaderia'])->name('parametros_ganaderia.update');

Route::put('/home/sisga-admin/finca/{id_finca}/parametros-reproduccion/{id}', [App\Http\Controllers\HomeController::class, 'update_parametros_reproduccion'])->name('parametros_reproduccion.update');

Route::put('/home/sisga-admin/finca/{id_finca}/parametros-produccion/{id}', [App\Http\Controllers\HomeController::class, 'update_parametros_produccion_leche'])->name('parametros_produccion_leche.update');


/***********************************************
* Inicio Ruta de Variable de Control Tipo de Montas para cada Finca.
************************************************/

Route::get('/home/sisga-admin/finca/{id_finca}/tipo-monta', [App\Http\Controllers\HomeController::class, 'tipomonta'])->name('tipomonta');

Route::post('/home/sisga-admin/finca/{id_finca}/tipo-monta', [App\Http\Controllers\HomeController::class, 'crear_tipomonta'])->name('tipomonta.crear');

Route::get('/home/sisga-admin/finca/{id_finca}/tipo-monta/{id}', [App\Http\Controllers\HomeController::class, 'editar_tipomonta'])->name('tipomonta.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/tipo-monta/{id}', [App\Http\Controllers\HomeController::class, 'update_tipomonta'])->name('tipomonta.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/tipo-monta/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_tipomonta'])->name('tipomonta.eliminar'); 

/*
*-> Rutas para Variables de Control - Tablas menores "Causa de Muertes"
*/

/*Ruta para el registro de Causas de Muertes*/
Route::get('/home/sisga-admin/finca/{id_finca}/causa-de-muerte', [App\Http\Controllers\HomeController::class, 'causamuerte'])->name('causamuerte');

Route::post('/home/sisga-admin/finca/{id_finca}/causa-de-muerte', [App\Http\Controllers\HomeController::class, 'crear_causamuerte'])->name('causamuerte.crear');

Route::get('/home/sisga-admin/finca/{id_finca}/causa-de-muerte/{id}', [App\Http\Controllers\HomeController::class, 'editar_causamuerte'])->name('causamuerte.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/causa-de-muerte/{id}', [App\Http\Controllers\HomeController::class, 'update_causamuerte'])->name('causamuerte.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/causa-de-muerte/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_causamuerte'])->name('causamuerte.eliminar'); 

/*Ruta para el registro Destinos de Salida*/
Route::get('/home/sisga-admin/finca/{id_finca}/destino-salida', [App\Http\Controllers\HomeController::class, 'destinosalida'])->name('destinosalida');

Route::post('/home/sisga-admin/finca/{id_finca}/destino-salida', [App\Http\Controllers\HomeController::class, 'crear_destinosalida'])->name('destinosalida.crear');

Route::get('/home/sisga-admin/finca/{id_finca}/destino-salida/{id}', [App\Http\Controllers\HomeController::class, 'editar_destinosalida'])->name('destinosalida.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/destino-salida/{id}', [App\Http\Controllers\HomeController::class, 'update_destinosalida'])->name('destinosalida.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/destino-salida/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_destinosalida'])->name('destinosalida.eliminar'); 

/*Ruta para el registro Procedencia*/
Route::get('/home/sisga-admin/finca/{id_finca}/procedencia', [App\Http\Controllers\HomeController::class, 'procedencia'])->name('procedencia');

Route::post('/home/sisga-admin/finca/{id_finca}/procedencia', [App\Http\Controllers\HomeController::class, 'crear_procedencia'])->name('procedencia.crear');

Route::get('/home/sisga-admin/finca/{id_finca}/procedencia/{id}', [App\Http\Controllers\HomeController::class, 'editar_procedencia'])->name('procedencia.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/procedencia/{id}', [App\Http\Controllers\HomeController::class, 'update_procedencia'])->name('procedencia.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/procedencia/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_procedencia'])->name('procedencia.eliminar'); 


/*Ruta para el registro Sala de Ordeño*/
Route::get('/home/sisga-admin/finca/{id_finca}/sala-de-ordeno', [App\Http\Controllers\HomeController::class, 'salaordeno'])->name('salaordeno');

Route::post('/home/sisga-admin/finca/{id_finca}/sala-de-ordeno', [App\Http\Controllers\HomeController::class, 'crear_salaordeno'])->name('salaordeno.crear');

Route::get('/home/sisga-admin/finca/{id_finca}/sala-de-ordeno/{id}', [App\Http\Controllers\HomeController::class, 'editar_salaordeno'])->name('salaordeno.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/sala-de-ordeno/{id}', [App\Http\Controllers\HomeController::class, 'update_salaordeno'])->name('salaordeno.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/sala-de-ordeno/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_salaordeno'])->name('salaordeno.eliminar'); 

/*Ruta para el registro Tanque de Enfriamiento*/
Route::get('/home/sisga-admin/finca/{id_finca}/tanque-enfriamiento', [App\Http\Controllers\HomeController::class, 'tanque'])->name('tanque');

Route::post('/home/sisga-admin/finca/{id_finca}/tanque-enfriamiento', [App\Http\Controllers\HomeController::class, 'crear_tanque'])->name('tanque.crear');

Route::get('/home/sisga-admin/finca/{id_finca}/tanque-enfriamiento/{id}', [App\Http\Controllers\HomeController::class, 'editar_tanque'])->name('tanque.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/tanque-enfriamiento/{id}', [App\Http\Controllers\HomeController::class, 'update_tanque'])->name('tanque.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/tanque-enfriamiento/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_tanque'])->name('tanque.eliminar'); 


#Filtrar los tanques en el modal
Route::get('/home/sisga-admin/finca/{id_finca}/tanque/{id}', [App\Http\Controllers\ProduccionLechera::class, 'filterTanque'])->name('filterTanque'); 

#Tipo Queso

/*Ruta para el registro Sala de Ordeño*/
Route::get('/home/sisga-admin/finca/{id_finca}/tipo-queso', [App\Http\Controllers\HomeController::class, 'tipoqueso'])->name('tipoqueso');

Route::post('/home/sisga-admin/finca/{id_finca}/tipo-queso', [App\Http\Controllers\HomeController::class, 'crear_tipoqueso'])->name('tipoqueso.crear');

Route::get('/home/sisga-admin/finca/{id_finca}/tipo-queso/{id}', [App\Http\Controllers\HomeController::class, 'editar_tipoqueso'])->name('tipoqueso.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/tipo-queso/{id}', [App\Http\Controllers\HomeController::class, 'update_tipoqueso'])->name('tipoqueso.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/tipo-queso/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_tipoqueso'])->name('tipoqueso.eliminar'); 


/*Ruta para el registro de colores utilizados en  el Campo*/
Route::get('/home/sisga-admin/finca/{id_finca}/colores-campo', [App\Http\Controllers\HomeController::class, 'colores'])->name('colores');

Route::post('/home/sisga-admin/finca/{id_finca}/colores-campo', [App\Http\Controllers\HomeController::class, 'crear_colores'])->name('colores.crear');

Route::get('/home/sisga-admin/finca/{id_finca}/colores-campo/{id}', [App\Http\Controllers\HomeController::class, 'editar_colores'])->name('colores.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/colores-campo/{id}', [App\Http\Controllers\HomeController::class, 'update_colores'])->name('colores.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/colores-campo/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_colores'])->name('colores.eliminar'); 



# Categorias de Productos 
Route::get('/home/sisga-admin/finca/{id_finca}/categoria-producto', [App\Http\Controllers\HomeController::class, 'categoria_product'])->name('categoria');

Route::post('/home/sisga-admin/finca/{id_finca}/categoria-producto', [App\Http\Controllers\HomeController::class, 'crear_categoria'])->name('categoria.crear');

Route::post('/home/sisga-admin/finca/{id_finca}/editar-categoria-producto', [App\Http\Controllers\HomeController::class, 'editar_categoria'])->name('categoria.editar'); 

Route::delete('/home/sisga-admin/finca/{id_finca}/eliminar-categoria-producto/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_categoria'])->name('categoria.eliminar'); 

# Pasto
Route::get('/home/sisga-admin/finca/{id_finca}/pasto', [App\Http\Controllers\HomeController::class, 'pasto'])->name('pasto');

Route::post('/home/sisga-admin/finca/{id_finca}/pasto', [App\Http\Controllers\HomeController::class, 'crear_pasto'])->name('pasto.crear');

Route::post('/home/sisga-admin/finca/{id_finca}/editar-pasto', [App\Http\Controllers\HomeController::class, 'editar_pasto'])->name('pasto.editar'); 

Route::delete('/home/sisga-admin/finca/{id_finca}/eliminar-pasto/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_pasto'])->name('pasto.eliminar'); 


# Potrero

Route::get('/home/sisga-admin/finca/{id_finca}/potrero', [App\Http\Controllers\HomeController::class, 'potrero'])->name('potrero');

Route::post('/home/sisga-admin/finca/{id_finca}/potrero', [App\Http\Controllers\HomeController::class, 'crear_potrero'])->name('potrero.crear');

Route::post('/home/sisga-admin/finca/{id_finca}/editar-potrero', [App\Http\Controllers\HomeController::class, 'editar_potrero'])->name('potrero.editar'); 

Route::delete('/home/sisga-admin/finca/{id_finca}/eliminar-potrero/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_potrero'])->name('potrero.eliminar'); 



/***********************************************
* Fin de Ruta de Variable de Control Tipo de Montas para cada Finca.
************************************************/

/* ----> BeginRoute: Estas son las rutas 
definidas para el Módulo de ganadería <-----

Route::get('/home/ganaderia/ficha-de-ganado', [App\Http\Controllers\RutasController::class, 'ganaderia'])->name('ficha'); 
*/

/*Ruta para la vista ficha de ganado*/
Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/ficha-de-ganado', [App\Http\Controllers\RutasController::class, 'ganaderia'])->name('ficha'); 

	//--> Ruta para filtrar el select Tipologia por sexo en forma dinamica.
	Route::get('/home/ganaderia/ficha-de-ganado/sexo/{sexo}', [App\Http\Controllers\RutasController::class, 'filterSexo'])->name('filterSexo');

Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/ficha-de-ganado', [App\Http\Controllers\RutasController::class, 'crear_fichaganado'])->name('fichaganado.crear');

Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/ficha-de-ganado/{serie}', [App\Http\Controllers\RutasController::class, 'editar_fichaganado'])->name('fichaganado.editar');

Route::put('/home/sisga-admin/finca/{id_finca}/ganaderia/ficha-de-ganado/{serie}', [App\Http\Controllers\RutasController::class, 'update_fichaganado'])->name('fichaganado.update'); 

/*
* Ruta para el reporte de Catalogo de Ganado.
*/
Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/ficha-de-ganado/reportes/catalogo-de-ganado', [App\Http\Controllers\ReportController::class, 'report_catalogoganado'])->name('catalogodeganado.reporte'); 

Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/ficha-de-ganado/reportes/catalogo-de-ganado-inactivo', [App\Http\Controllers\ReportController::class, 'report_catalogoganadoinactivo'])->name('catalogoganadoinactivo.reporte'); 

Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/ficha-de-ganado/reportes/catalogo-de-ganado-por-destetar', [App\Http\Controllers\ReportController::class, 'report_catalogoganadopordestete'])->name('ganadopordestete.reporte'); 

Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/ficha-de-ganado/reportes/catalogo-de-ganado-hembras-reproductivas', [App\Http\Controllers\ReportController::class, 'report_catalogohemrepro'])->name('catalogohemrepro.reporte'); 
/*
*
*/
	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/ficha-de-ganado/peso-especifico/{serie}', [App\Http\Controllers\RutasController::class, 'registar_pesoespecifico'])->name('pesoespecifico.mostrar');

	Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/ficha-de-ganado/peso-especifico/{serie}', [App\Http\Controllers\RutasController::class, 'crear_pesoespecifico'])->name('pesoespecifico.crear');

	Route::delete('/home/sisga-admin/finca/{id_finca}/ganaderia/ficha-de-ganado/eliminar-peso-especifico/{id_peso}', [App\Http\Controllers\RutasController::class, 'eliminar_pesoespecifico'])->name('pesoespecifico.eliminar'); 

	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/ficha-de-ganado/peso-especifico/reportes/{serie}', [App\Http\Controllers\ReportController::class, 'report_pesoespecifico'])->name('pesoespecifico.reporte');

#reporte de pesos registrados e Impresion.

    Route::get('/home/sisga-admin/finca/{id_finca}/reporte-peso', [App\Http\Controllers\RutasController::class, 'vista_reportes_peso'])->name('vistapesos'); 

    Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/ficha-de-ganado/print-peso-registrados', [App\Http\Controllers\ReportController::class, 'report_pesos_registrados'])->name('print_pesos');    

 #reporte de detalle de pesos

    Route::get('/home/sisga-admin/finca/{id_finca}/reporte-detalle-peso', [App\Http\Controllers\RutasController::class, 'vista_detalle_peso'])->name('vistadetallepesos'); 

   Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/ficha-de-ganado/print-detalle-peso', [App\Http\Controllers\ReportController::class, 'report_detalle_pesos'])->name('print_detalle_pesos');    


/*Ruta para la vista Lote*/
Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/lote', [App\Http\Controllers\RutasController::class, 'lote'])->name('lote'); 

//Ruta con el Slug de Lote
//Route::post('/home/ganaderia/lote', [App\Http\Controllers\RutasController::class, 'chechkSlug_lote'])->name('lote.chechkSlug');

Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/lote', [App\Http\Controllers\RutasController::class, 'crear_lote'])->name('lote.crear'); 

Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/lote/{id}', [App\Http\Controllers\RutasController::class, 'editar_lote'])->name('lote.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/ganaderia/lote/{id}', [App\Http\Controllers\RutasController::class, 'update_lote'])->name('lote.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/ganaderia/lote/{id}', [App\Http\Controllers\RutasController::class, 'eliminar_lote'])->name('lote.eliminar'); 

/*---> END REGISTRO DE LOTES*/


/*Ruta para la vista Crear los SubLotes*/
	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/lote/crear-sub-lote/{id}', [App\Http\Controllers\RutasController::class, 'sublote'])->name('sublote'); 

	Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/lote/crear-sub-lote/{id}', [App\Http\Controllers\RutasController::class, 'crear_sublote'])->name('sublote.crear'); 


	Route::delete('/home/sisga-admin/finca/{id_finca}/ganaderia/lote/crear-sub-lote/eliminar/{id}', [App\Http\Controllers\RutasController::class, 'eliminar_sublote'])->name('sublote.eliminar');  	
/*----> End Registro de Sub Lote.*/ 


/*---> Rutas para la vista Cambio de Tipologia*/

Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/cambio-de-tipologia', [App\Http\Controllers\RutasController::class, 'cambio_tipologia'])->name('cambio_tipologia'); 

Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/cambio-de-tipologia', [App\Http\Controllers\RutasController::class, 'cambiar_tipo'])->name('tipologia.cambiar'); 


     #--> Ruta para obtener la tipologia propuesta
    Route::get('/home/ganaderia/cambio-tipologia/tipologia/{nombre_tipologia}', [App\Http\Controllers\RutasController::class, 'tipologiapro'])->name('tipologiapro');


/* -> Fin de Rutas para cambio de Tiologia*/



/*Ruta para la vista ver las series asignadas a un lote*/
	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/lote/series-en-lote/{id}', [App\Http\Controllers\RutasController::class, 'seriesenlote'])->name('seriesenlote'); 

	/*Ruta para la vista ver las series asignadas a un sub lote*/
	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/lote/series-en-sublote/{id}', [App\Http\Controllers\RutasController::class, 'seriesensublote'])->name('seriesensublote'); 

	
	/*Ruta para la vista General para asignar series a un Lote o a un sublote en específico*/
	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/asignar-series', [App\Http\Controllers\RutasController::class, 'asignarseries'])->name('asignarseries');
/*
	//--> Ruta para filtrar el select sub-lote en forma dinamica.
	Route::get('/home/ganaderia/asignar-series/{nombre_lote}', [App\Http\Controllers\RutasController::class, 'filterName'])->name('filterName');
*/	
	//--> Ruta para filtrar el select sub-lote en forma dinamica.
	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/asignar-series/{nombre_lote}', [App\Http\Controllers\RutasController::class, 'filterName'])->name('filterName');

	//--> Ruta para filtrar el select lote en forma dinamica.
	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/asignar-series/tipo/{tipo}', [App\Http\Controllers\RutasController::class, 'filterTipo'])->name('filterTipo');

	//--> Ruta que envia los numeros de id y permite hacer en el controlador el update de los campos
	Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/asignar-series', [App\Http\Controllers\RutasController::class, 'asignar_serielote'])->name('serielote.asignar'); 
/*End Ruta para la vista ver las series asignadas a un lote*/
 


/*Ruta para la transferencia*/
Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/transferencia', [App\Http\Controllers\RutasController::class, 'transferencia'])->name('transferencia'); 
 
Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/transferencia', [App\Http\Controllers\RutasController::class, 'transferir_series'])->name('serie.transferir'); 

	//lleva a la vista de reporte de Transferencia 


	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/vista-reportes-transferencia', [App\Http\Controllers\RutasController::class, 'vista_reportestransferencia'])->name('reportes_transferencia'); 
    
	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/reportes-transferencia', [App\Http\Controllers\ReportController::class, 'report_transferencia'])->name('transferencia.reporte');

/*End Transferencia*/


/*Ruta para la salida de Animales*/
Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/salida-de-series', [App\Http\Controllers\RutasController::class, 'salida'])->name('salida'); 
 

/*Ruta para Editar salida de Animal*/

Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/salida-de-serie/{id}', [App\Http\Controllers\RutasController::class, 'editar_salida'])->name('salida.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/ganaderia/salida-de-serie/{id}', [App\Http\Controllers\RutasController::class, 'update_salida'])->name('salida.update');


/*Ruta para Eliminar Salida del Animal*/

Route::delete('/home/sisga-admin/finca/{id_finca}/ganaderia/salida-de-serie/{id}', [App\Http\Controllers\RutasController::class, 'eliminar_salida'])->name('salida.eliminar'); 




Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/salida-de-series', [App\Http\Controllers\RutasController::class, 'salida_series'])->name('serie.salida'); 

# Salida de serie mediante Ajax para serie donde su cria pasara a sute
Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/salida-de-series-sute', [App\Http\Controllers\RutasController::class, 'salida_seriessute'])->name('seriesute.salida'); 

# Salida de serie mediante Ajax para serie que se encuentra en una monta activa
Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/salida-de-series-monta', [App\Http\Controllers\RutasController::class, 'salida_seriesmonta'])->name('seriemonta.salida'); 

# Salida de serie mediante Ajax para serie donde su cria pasara a sute
Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/salida-de-series-produccion', [App\Http\Controllers\RutasController::class, 'salida_vientres_produccion'])->name('vientresprod.salida');

# /End

Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/salida-de-ficha', [App\Http\Controllers\RutasController::class, 'salida_fichaganado'])->name('salida.ficha'); 





	//lleva a la vista de reporte de Transferencia 
    /*
	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/vista-reportes-transferencia-de-series', [App\Http\Controllers\RutasController::class, 'vista_reportes_transf'])->name('reportes_transferencia'); 
    */
	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/reportes-salida-de-series', [App\Http\Controllers\ReportController::class, 'report_salida'])->name('salida.reporte');
/*End Transferencia*/


/*Ruta para la vista de pajuela*/

Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/pajuela', [App\Http\Controllers\RutasController::class, 'pajuela'])->name('pajuela'); 

Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/entrada-pajuela', [App\Http\Controllers\RutasController::class, 'entrada_pajuela'])->name('pajuela.entrada'); 

Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/salida-pajuela', [App\Http\Controllers\RutasController::class, 'salidapajuela'])->name('salidapajuela'); 

Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/salida-pajuela', [App\Http\Controllers\RutasController::class, 'salida_pajuela'])->name('pajuela.salida'); 

/*
Route::get('/home/ganaderia/pajuela', [App\Http\Controllers\RutasController::class, 'pajuela'])->name('pajuela'); 
*/
Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/pajuela', [App\Http\Controllers\RutasController::class, 'crear_pajuela'])->name('pajuela.crear'); 

Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/pajuela/{id}', [App\Http\Controllers\RutasController::class, 'editar_pajuela'])->name('pajuela.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/ganaderia/pajuela/{id}', [App\Http\Controllers\RutasController::class, 'update_pajuela'])->name('pajuela.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/ganaderia/pajuela/eliminar/{id}', [App\Http\Controllers\RutasController::class, 'eliminar_pajuela'])->name('pajuela.eliminar'); 


Route::resource('/home/sisga-admin/finca/{id_finca}/registro-pedigree-pajuela', PedigreePajuelaController::class)->names('view_pedigree_paju');

//->END PAJUELA


/*--> Rutas para el Ajuste de Peso*/

Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/peso-ajustado', [App\Http\Controllers\RutasController::class, 'peso_ajustado'])->name('peso_ajustado'); 

Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/calcular-peso-ajustado', [App\Http\Controllers\RutasController::class, 'calcular_peso_ajustado'])->name('calcular_peso_ajustado');

//lleva a la vista de reporte de Transferencia 
	
	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/vista-reportes-de-ajuste-de-peso', [App\Http\Controllers\RutasController::class, 'vista_reportespesoajustado'])->name('reportes_pesoajustado');

    //--> Ruta para filtrar el select Tipologia por sexo en forma dinamica.
    Route::get('/home/ganaderia/vista-report-peso-ajustado/sexo/{sexo}', [App\Http\Controllers\RutasController::class, 'filterSexoDestete'])->name('filterSexoDestete');


    /*
	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/reportes-peso-ajustado', [App\Http\Controllers\ReportController::class, 'report_pesoajustado'])->name('pesoajustado.reporte');
    */
	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/reportes-de-ajuste-de-peso', [App\Http\Controllers\ReportController::class, 'report_pa'])->name('pa.reporte');



/* End Transferencia */

/*-> FIN de Rutas Ajuste de Peso*/

/*---> Rutas para la vista Cambio de Tipologia*/ 

Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/peso', [App\Http\Controllers\RutasController::class, 'cambiar_tipo'])->name('tipologia.cambiar'); 

/* -> Fin de Rutas para cambio de Tiologia*/


/*Ruta para la vista de reportes generales*/

Route::get('/home/sisga-admin/finca/{id_finca}/reportes-generales', [App\Http\Controllers\RutasController::class, 'vista_reportesgenerales'])->name('reportes_generales'); 

	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/vista-catalogo-de-ganado', [App\Http\Controllers\RutasController::class, 'vista_reportecatalogoganado'])->name('reportes_catalogodeganado');

    Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/vista-catalogo-de-ganado-chip', [App\Http\Controllers\RutasController::class, 'vista_reportecatalogoganadochip'])->name('reportes_catalogodeganadochip');
	
	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/reportes-catalogo-de-ganado', [App\Http\Controllers\ReportController::class, 'report_catalogoseries'])->name('catalago.reporte');

    Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/reportes-catalogo-de-ganado-chip', [App\Http\Controllers\ReportController::class, 'report_catalogoserieschip'])->name('catalagochip.reporte');


	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/vista-pajuela', [App\Http\Controllers\RutasController::class, 'vista_reportepajuela'])->name('reportes_pajuela');

	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/reporte-pajuela', [App\Http\Controllers\ReportController::class, 'report_pajuela'])->name('pajuela.reporte');

	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/vista-historial-salida', [App\Http\Controllers\RutasController::class, 'vista_reportehistsalida'])->name('reportes_histsalida');

	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/reporte-historial-salida', [App\Http\Controllers\ReportController::class, 'report_historialsalida'])->name('histsal.reporte');

	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/vista-movimiento-lote', [App\Http\Controllers\RutasController::class, 'vista_reportemovimientolote'])->name('reportes_movimientolote');

	Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/reporte-movimiento-lote', [App\Http\Controllers\ReportController::class, 'report_movimientolote'])->name('movimientolote.reporte');

    Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/vista-ficha-individual-de-ganado', [App\Http\Controllers\RutasController::class, 'vista_report_ficha_ganado'])->name('reporte_ficha_ganado');   

    Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/reporte-ficha-individual-de-ganado', [App\Http\Controllers\ReportController::class, 'report_ficha_ganado'])->name('reporte_ficha_ganado.reporte');

# Reporte de produccion.

    # Reporte Especifico
    Route::get('/home/sisga-admin/finca/{id_finca}/produccion/lactancia', [App\Http\Controllers\RutasController::class, 'vista_reporteproduccion'])->name('reporte_produccion');

    Route::get('/home/sisga-admin/finca/{id_finca}/produccion/reporte-lactancia', [App\Http\Controllers\ReportController::class, 'report_produccion_lactancia'])->name('produccionleche.reporte');


    # Reporte Entrada de Leche.
    Route::get('/home/sisga-admin/finca/{id_finca}/produccion/view-report-entrada-leche', [App\Http\Controllers\RutasController::class, 'vista_reporte_entrada_produccion'])->name('reporte_entrada_produccion');

    Route::get('/home/sisga-admin/finca/{id_finca}/produccion/report-entrada-leche', [App\Http\Controllers\ReportController::class, 'report_entrada_produccion_lache'])->name('produccionentradaleche.reporte');


    # Reporte Salida de Leche.
    Route::get('/home/sisga-admin/finca/{id_finca}/produccion/view-report-salida-leche', [App\Http\Controllers\RutasController::class, 'vista_reporte_salida_produccion'])->name('reporte_salida_produccion');

    Route::get('/home/sisga-admin/finca/{id_finca}/produccion/report-salida-leche', [App\Http\Controllers\ReportController::class, 'report_salida_produccion_lache'])->name('produccionsalidaleche.reporte');


    # Reporte Rebaño de Leche.
    Route::get('/home/sisga-admin/finca/{id_finca}/produccion/view-report-rebano-leche', [App\Http\Controllers\RutasController::class, 'vista_reporte_rebano_produccion'])->name('reporte_rebano_produccion');

    Route::get('/home/sisga-admin/finca/{id_finca}/produccion/report-produccion-rebano-leche', [App\Http\Controllers\ReportController::class, 'report_rebano_produccion_lache'])->name('produccionrebanoleche.reporte');


    # Reporte Rebaño de Leche.
    Route::get('/home/sisga-admin/finca/{id_finca}/produccion/view-report-analitico-produccion', [App\Http\Controllers\RutasController::class, 'vista_reporte_analitico_produccion'])->name('reporte_analitico_produccion');


    Route::get('/home/sisga-admin/finca/{id_finca}/produccion/report-analitico-leche', [App\Http\Controllers\ReportController::class, 'report_analitico_produccion_lache'])->name('produccionanaliticoleche.reporte');


    # Reporte de Pesaje lactancia.

    Route::get('/home/sisga-admin/finca/{id_finca}/produccion/view-report-pesaje-produccion', [App\Http\Controllers\RutasController::class, 'vista_reporte_pesaje_lactancia'])->name('reporte_pesaje_lactancia');


    Route::get('/home/sisga-admin/finca/{id_finca}/produccion/report-pesaje-lactancia', [App\Http\Controllers\ReportController::class, 'report_produccion_especifica'])->name('produccionespecifica.reporte');


    # Reporte de Vientres proximas a secar

    Route::get('/home/sisga-admin/finca/{id_finca}/produccion/view-report-proximas-secar', [App\Http\Controllers\RutasController::class, 'vista_reporte_proxima_secar'])->name('reporte_proxima_secar');

    
    Route::get('/home/sisga-admin/finca/{id_finca}/produccion/report-proxima-secar', [App\Http\Controllers\ReportController::class, 'report_proxima_secar'])->name('proximasecar.reporte');
    

    # Reporte Historial de Secado

    Route::get('/home/sisga-admin/finca/{id_finca}/produccion/view-report-historial-secado', [App\Http\Controllers\RutasController::class, 'vista_reporte_historial_secado'])->name('reporte_historial_secado');

    Route::get('/home/sisga-admin/finca/{id_finca}/produccion/report-historial-secado', [App\Http\Controllers\ReportController::class, 'report_historial_secado'])->name('historialsecado.reporte');
    
    # Reporte de Produccion x Potrero
    
    Route::get('/home/sisga-admin/finca/{id_finca}/vista-produccion-potrero', [App\Http\Controllers\RutasController::class, 'vista_reporteproduccion_potrero'])->name('reporte_produccion_potrero');

    Route::get('/home/sisga-admin/finca/{id_finca}/reporte-produccion-potrero', [App\Http\Controllers\ReportController::class, 'report_produccion_potrero'])->name('produccionpotrero.reporte');


# End Reporte Produccion
    

/* ----> EndRoute Módulo de ganadería <-----*/

/***********************************************
* Inicio Rutas Módulo de Reproducción Animal
************************************************/
Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva', [App\Http\Controllers\ReprodController::class, 'temporada_monta'])->name('temporada_monta');

Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva', [App\Http\Controllers\ReprodController::class, 'crear_temporada'])->name('temporada.crear'); 

Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva/{id}', [App\Http\Controllers\ReprodController::class, 'editar_temporada'])->name('temporada.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva/{id}', [App\Http\Controllers\ReprodController::class, 'update_temporada'])->name('temporada.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva/eliminar/{id}', [App\Http\Controllers\ReprodController::class, 'eliminar_temporada'])->name('temporada.eliminar');

Route::put('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-cierre/{id}', [App\Http\Controllers\ReprodController::class, 'cierre_temporada'])->name('temporada.cerrar');

//Con esta Ruta Ingresamos dentro de la Temporada
Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}', [App\Http\Controllers\ReprodController::class, 'temporada_detalle'])->name('temporada.detalle'); 

//Con esta Ruta Creamos el Ciclo reproductivo
Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/ciclo', [App\Http\Controllers\ReprodController::class, 'ciclo'])->name('ciclo'); 

Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/crear-ciclo', [App\Http\Controllers\ReprodController::class, 'crear_ciclo'])->name('ciclo.crear'); 

Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/editar-ciclo/{id_ciclo}', [App\Http\Controllers\ReprodController::class, 'editar_ciclo'])->name('ciclo.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/editar-ciclo/{id_ciclo}', [App\Http\Controllers\ReprodController::class, 'update_ciclo'])->name('ciclo.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva/{id}/eliminar-ciclo/{id_ciclo}', [App\Http\Controllers\ReprodController::class, 'eliminar_ciclo'])->name('ciclo.eliminar');


/*
*	Aquí se coloca la ruta que mostrara el progreso de la temporada de monta
*/
	Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}', [App\Http\Controllers\ReprodController::class, 'detalle_ciclo'])->name('ciclo.detalle'); 


	// Creamos la ruta que permitira asignar las series a los lotes de montas. 

	Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/ciclo/{id_ciclo}/lote-de-monta', [App\Http\Controllers\ReprodController::class, 'lotemonta'])->name('lotemonta'); 

	Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/ciclo/{id_ciclo}/lote-de-monta', [App\Http\Controllers\ReprodController::class, 'crear_lotemonta'])->name('lotemonta.crear'); 

	Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/ciclo/{id_ciclo}/editar-lote-de-monta/{id_lotemonta}', [App\Http\Controllers\ReprodController::class, 'editar_lotemonta'])->name('lotemonta.editar'); 

	Route::put('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/ciclo/{id_ciclo}/editar-lote-de-monta/{id_lotemonta}', [App\Http\Controllers\ReprodController::class, 'update_lotemonta'])->name('lotemonta.update');

	Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/ciclo/{id_ciclo}/eliminar-lote-de-monta/{id_lotemonta}', [App\Http\Controllers\ReprodController::class, 'eliminar_lotemonta'])->name('lotemonta.eliminar');



	Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/ciclo/{id_ciclo}/series-en-lote-de-monta', [App\Http\Controllers\ReprodController::class, 'serieslotemonta'])->name('serieslotemonta'); 

	Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/ciclo/{id_ciclo}/asignando-series-en-lote-de-monta', [App\Http\Controllers\ReprodController::class, 'asignarserieslotemonta'])->name('asignarserieslotemonta'); 
/*						
* Rutas para el registro de cada proceso que se raliza en la monta 
*/

/*
*--->| Registro de Celos
*/
Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/celo', [App\Http\Controllers\ReprodController::class,'celos'])->name('celos');


Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/crear-celo', [App\Http\Controllers\ReprodController::class, 'crear_celos'])->name('celos.crear');

#Crea el celo automaticamente si hay mas de 2 celos registrados
Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/crear-celo-automatico', [App\Http\Controllers\ReprodController::class, 'crear_celos_automatico'])->name('celos_automatico.crear');



Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/editar-celo/{id_celo}', [App\Http\Controllers\ReprodController::class, 'editar_celos'])->name('celos.editar');

Route::put('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/actualizar-registro-de-celo/{id_celo}', [App\Http\Controllers\ReprodController::class, 'update_celos'])->name('celos.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/eliminar-registro-de-celo/{id_celo}', [App\Http\Controllers\ReprodController::class, 'eliminar_celo'])->name('celos.eliminar');

/*
*--->| Registro de Servicios
*/
Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/servicio', [App\Http\Controllers\ReprodController::class,'servicio'])->name('servicio');


Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/crear-servicio', [App\Http\Controllers\ReprodController::class, 'crear_servicio'])->name('servicio.crear');


Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/editar-servicio/{id_servicio}', [App\Http\Controllers\ReprodController::class, 'editar_servicio'])->name('servicio.editar');

Route::put('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/actualizar-registro-de-servicio/{id_servicio}', [App\Http\Controllers\ReprodController::class, 'update_servicio'])->name('servicio.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/eliminar-registro-de-servicio/{id_servicio}', [App\Http\Controllers\ReprodController::class, 'eliminar_servicio'])->name('servicio.eliminar');


/*
*--->| Registro de Palpaciones
*/
Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/palpaciones', [App\Http\Controllers\ReprodController::class,'palpacion'])->name('palpacion');


Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/crear-palpacion', [App\Http\Controllers\ReprodController::class, 'crear_palpacion'])->name('palpacion.crear');


Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/editar-palpacion/{id_palpacion}', [App\Http\Controllers\ReprodController::class, 'editar_palpacion'])->name('palpacion.editar');

Route::put('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/actualizar-registro-de-palpacion/{id_palpacion}', [App\Http\Controllers\ReprodController::class, 'update_palpacion'])->name('palpacion.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/eliminar-registro-de-palpacion/{id_palpacion}', [App\Http\Controllers\ReprodController::class, 'eliminar_palpacion'])->name('palpacion.eliminar');


/*
*--->| Registro de Preñez
*/
Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/prenez', [App\Http\Controllers\ReprodController::class,'prenez'])->name('prenez');


Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/crear-prenez', [App\Http\Controllers\ReprodController::class, 'crear_prenez'])->name('prenez.crear');

/*
Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/crear-prenez', [App\Http\Controllers\PrenezRegister::class, 'crear_prenez'])->name('prenez.crear');
*/


Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/editar-prenez/{id_prenez}', [App\Http\Controllers\ReprodController::class, 'editar_prenez'])->name('prenez.editar');

Route::put('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/actualizar-registro-de-prenez/{id_prenez}', [App\Http\Controllers\ReprodController::class, 'update_prenez'])->name('prenez.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/eliminar-registro-de-prenez/{id_prenez}', [App\Http\Controllers\ReprodController::class, 'eliminar_prenez'])->name('prenez.eliminar');


# Proceso automatico reproduccion
Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/crear-prenez-auto', [App\Http\Controllers\ReprodController::class, 'prenez_automatic'])->name('prenez_auto_t.crear');

/*
*--->| Registro de Parto
*/
Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/parto', [App\Http\Controllers\ReprodController::class,'parto'])->name('parto');


Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/crear-parto', [App\Http\Controllers\ReprodController::class, 'crear_parto'])->name('parto.crear');

Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/eliminar-registro-de-parto/{id_parto}', [App\Http\Controllers\ReprodController::class, 'eliminar_parto'])->name('parto.eliminar');

/*
*--->| Registro de Aborto
*/
Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/aborto', [App\Http\Controllers\ReprodController::class,'aborto'])->name('aborto');


Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/crear-aborto', [App\Http\Controllers\ReprodController::class, 'crear_aborto'])->name('aborto.crear');

Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/eliminar-registro-de-aborto/{id_aborto}', [App\Http\Controllers\ReprodController::class, 'eliminar_aborto'])->name('aborto.eliminar');

/*
*--->| Registro de Parto No concluido
*/
Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/parto-no-concluido', [App\Http\Controllers\ReprodController::class,'partonc'])->name('partonc');

Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/crear-parto-no-concluido', [App\Http\Controllers\ReprodController::class, 'crear_partonc'])->name('partonc.crear');

Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/serie/{id_serie}/eliminar-registro-de-parto-no-concluido/{id_partonc}', [App\Http\Controllers\ReprodController::class, 'eliminar_partonc'])->name('partonc.eliminar');


Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/retirar-serie/{id_serie}', [App\Http\Controllers\ReprodController::class, 'eliminar_seriemonta'])->name('seriemonta.eliminar');

/***********************************************
* Fin Rutas Módulo de  Reproducción Animal
************************************************/

/*
* Trabajo de Campo - Inventario
*/
Route::get('/home/sisga-admin/finca/{id_finca}/inventario/trabajo-de-campo', [App\Http\Controllers\RutasController::class, 'tc_inventario'])->name('inventario'); 

Route::post('/home/sisga-admin/finca/{id_finca}/inventario/crear-trabajo-de-campo', [App\Http\Controllers\RutasController::class, 'crear_tc'])->name('tc.crear'); 

Route::post('/home/sisga-admin/finca/{id_finca}/inventario/editar-trabajo-de-campo', [App\Http\Controllers\RutasController::class, 'editar_tc'])->name('tc.editar'); 


Route::get('/home/sisga-admin/finca/{id_finca}/inventario/trabajo-de-campo/detalle/{id_tc}', [App\Http\Controllers\RutasController::class, 'detalle_tc'])->name('tc.detalle');


/*
Route::get('/home/sisga-admin/finca/{id_finca}/inventario/trabajo-de-campo/search-pasaron/{id_tc}', [App\Http\Controllers\RutasController::class, 'buscador_seriestc'])->name('buscaserie.detalletc');
*/ 


Route::get('/home/sisga-admin/finca/{id_finca}/inventario/trabajo-de-campo/detalle/{id_tc}/search/{serie}', [App\Http\Controllers\RutasController::class, 'detalle_tc_search'])->name('tc_search.detalle');

Route::post('/home/sisga-admin/finca/{id_finca}/inventario/trabajo-de-campo/detalle/{id_tc}/update/', [App\Http\Controllers\RutasController::class, 'update_detalletrabajo'])->name('detalle_tc.update');

# Conteo de manga
Route::get('/home/sisga-admin/finca/{id_finca}/inventario/trabajo-de-campo/detalle/{id_tc}/vista-conteo-de-manga/', [App\Http\Controllers\RutasController::class, 'vista_conteomanga'])->name('vista_conteo_manga');

Route::post('/home/sisga-admin/finca/{id_finca}/inventario/trabajo-de-campo/detalle/{id_tc}/conteo-de-manga/', [App\Http\Controllers\RutasController::class, 'save_conteomanga'])->name('conteo_manga.save');
#-> Fin Conteo de Manga


Route::post('/home/sisga-admin/finca/{id_finca}/inventario/guardar-trabajo-de-campo/{id_tc}', [App\Http\Controllers\RutasController::class, 'guardar_tc'])->name('tc.guardar');

Route::delete('/home/sisga-admin/finca/{id_finca}/inventario/eliminar-trabajo-de-campo/{id_tc}', [App\Http\Controllers\RutasController::class, 'eliminar_tc'])->name('tc.eliminar'); 

Route::get('/home/sisga-admin/finca/{id_finca}/comparar/trabajo-de-campo', [App\Http\Controllers\RutasController::class, 'tc_comparar'])->name('vistacomparar'); 

Route::get('/home/sisga-admin/finca/{id_finca}/comparar/trabajo-de-campo-print', [App\Http\Controllers\RutasController::class, 'tc_imprimir'])->name('imprimircomparar'); 


Route::delete('/home/sisga-admin/finca/{id_finca}/inventario/trabajo-de-campo/{id_tc}/eliminar-detalle/{id_serie}', [App\Http\Controllers\RutasController::class, 'eliminar_detalle_tc'])->name('detalle_tc.eliminar'); 

# Reporte del Trabajo de Campo

Route::get('/home/sisga-admin/finca/{id_finca}/reporte-view-tc', [App\Http\Controllers\RutasController::class, 'vista_reporte_tc'])->name('vista_report_tc'); 

Route::get('/home/sisga-admin/finca/{id_finca}/print-reporte-trabajo-de-campo', [App\Http\Controllers\ReportController::class, 'report_trabajo_campo'])->name('print.tc');


# Fin de reutas de trabajo de campo


# Reporte para el reporte de Indicadores Productivos de la Finca

# Reporte del Trabajo de Campo

Route::get('/home/sisga-admin/finca/{id_finca}/reporte-indicadores-finca', [App\Http\Controllers\RutasController::class, 'vista_reporte_indicadores'])->name('vista_report_indicadores'); 

Route::post('/home/sisga-admin/finca/{id_finca}/print-reporte-indicadores-productivos-finca', [App\Http\Controllers\ReportController::class, 'report_indicadores_productivos'])->name('print.indicadores');

# Fin Reporte



#|--------------Vista para proceso automático---------------|#


Route::get('/home/sisga-admin/finca/{id_finca}/auto-process/trabajo-de-campo', [App\Http\Controllers\AutoProcess::class, 'tc_autoprocess'])->name('autoprocess'); 

Route::get('/home/sisga-admin/finca/{id_finca}/auto-process/trabajo-de-campo/detalle/{id_tc}', [App\Http\Controllers\AutoProcess::class, 'detalle_autoprocess'])->name('autoprocess.detalle');

Route::post('/home/sisga-admin/finca/{id_finca}/auto-process/{id_tc}/eliminar/', [App\Http\Controllers\AutoProcess::class, 'eliminar_autoprocess'])->name('autoprocess.eliminar'); 

Route::post('/home/sisga-admin/finca/{id_finca}/auto-process/{id_tc}/update/', [App\Http\Controllers\AutoProcess::class, 'update_autoprocess'])->name('autoprocess.update');

Route::post('/home/sisga-admin/finca/{id_finca}/auto-process/{id_tc}/ejecutar-process/', [App\Http\Controllers\AutoProcess::class, 'ejecutar_autoprocess'])->name('autoprocess.ejecutar');
#|----------------------------------------------------------|#



/*
* Block de Notas 
*/
/*
Route::get('/home/sisga-admin/finca/{id_fina}/block-notas-test', [App\Http\Controllers\HomeController::class, 'blocknotastest'])->name('blocknotastest');
*/

Route::get('/home/sisga-admin/finca/{id_finca}/block-notas', [App\Http\Controllers\HomeController::class, 'blocknotas'])->name('blocknotas');


Route::post('/home/sisga-admin/finca/{id_finca}/block-notas', [App\Http\Controllers\HomeController::class, 'crear_blocknotas'])->name('blocknotas.crear'); 

Route::get('/home/sisga-admin/finca/{id_finca}/block-notas-detalles/{id}', [App\Http\Controllers\HomeController::class, 'editar_blocknotas'])->name('blocknotas.editar'); 

Route::post('/home/sisga-admin/finca/{id_finca}/block-notas-update/{id}', [App\Http\Controllers\HomeController::class, 'update_blocknotas'])->name('blocknotas.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/block-notas-eliminar/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_blocknotas'])->name('blocknotas.eliminar'); 


Route::post('/home/sisga-admin/finca/{id_finca}/block-notas-item', [App\Http\Controllers\HomeController::class, 'crear_blocknotasitem'])->name('blocknotasitem.crear');

Route::post('/home/sisga-admin/finca/{id_finca}/editar-block-notas-item', [App\Http\Controllers\HomeController::class, 'editar_blocknotasitem'])->name('blocknotasitem.editar');

Route::delete('/home/sisga-admin/finca/{id_finca}/block-notas-item-eliminar/{id}', [App\Http\Controllers\HomeController::class, 'eliminar_blocknotasitem'])->name('blocknotasitem.eliminar');
 
Route::post('/home/sisga-admin/finca/{id_finca}/block-notas-detalles-item/{id}', [App\Http\Controllers\HomeController::class, 'guardar_blocknotasitem'])->name('blocknotasitem.guardar'); 


# Cramos una Ruta para ver el detalle de las notificaciones del Block de notas

Route::get('/home/sisga-admin/finca/{id_finca}/notificaciones-block-notas', [App\Http\Controllers\HomeController::class, 'verblocknotas'])->name('verblocknotas');



/*-->Fin Rutas Block de Notas*/

#Rutas del Diario

Route::get('/home/sisga-admin/finca/{id_finca}/vista-actividades-diarias', [App\Http\Controllers\DiarioController::class, 'diario'])->name('diario');

#Crear Diario
Route::get('/home/sisga-admin/finca/{id_finca}/registro-actividades-diarias', [App\Http\Controllers\DiarioController::class, 'form_crear_diario'])->name('diario.form'); 

Route::post('/home/sisga-admin/finca/{id_finca}/registro-actividades-diarias', [App\Http\Controllers\DiarioController::class, 'crear_diario'])->name('diario.crear'); 

Route::get('/home/sisga-admin/finca/{id_finca}/editar-registro-activiad/{id}', [App\Http\Controllers\DiarioController::class, 'form_editar_diario'])->name('diario.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/editar-registro-activiad/{id}', [App\Http\Controllers\DiarioController::class, 'update_diario'])->name('diario.update');

Route::get('/home/sisga-admin/finca/{id_finca}/subir-imagenes-diario/{id}', [App\Http\Controllers\DiarioController::class, 'form_subir_imagenes'])->name('vista.subir_imagenes'); 

Route::post('/home/sisga-admin/finca/{id_finca}/subir-imagenes-diario/{id}', [App\Http\Controllers\DiarioController::class, 'subir_imagenes'])->name('subir.imagenes');

Route::post('/home/sisga-admin/finca/{id_finca}/update-imagen', [App\Http\Controllers\DiarioController::class, 'update_img'])->name('update.img'); 

Route::delete('/home/sisga-admin/finca/{id_finca}/eliminar-imagen/{id}', [App\Http\Controllers\DiarioController::class, 'eliminar_img'])->name('img.eliminar');

Route::delete('/home/sisga-admin/finca/{id_finca}/eliminar-diario-completo/{id}', [App\Http\Controllers\DiarioController::class, 'eliminar_diario'])->name('diario.eliminar');


#
Route::resource('/home/sisga-admin/finca/{id_finca}/roles',  RoleController::class)->names('roles');

Route::resource('/home/sisga-admin/finca/{id_finca}/usuario',  UserController::class)->names('usuario');

#Para la vista de permisos
Route::get('/home/sisga-admin/finca/{id_finca}/permisos', [App\Http\Controllers\PermissionController::class, 'index'])->name('permisos');

Route::post('/home/sisga-admin/finca/{id_finca}/crear-permisos', [App\Http\Controllers\PermissionController::class, 'create'])->name('permiso.crear'); 

Route::get('/home/sisga-admin/finca/{id_finca}/editar-permisos/{id}', [App\Http\Controllers\PermissionController::class, 'edit'])->name('permiso.editar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/editar-permisos/{id}', [App\Http\Controllers\PermissionController::class, 'update'])->name('permiso.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/eliminar-permisos/{id}', [App\Http\Controllers\PermissionController::class, 'destroy'])->name('permiso.eliminar'); 

/*
*->| Ruta para la vista de Reporte personalizado
*/

Route::get('/home/sisga-admin/finca/{id_finca}/reporte-personalizado', [App\Http\Controllers\RutasController::class, 'vistareporte_personalizado'])->name('personreport');

Route::get('/home/sisga-admin/finca/{id_finca}/crear-reporte-personalizado', [App\Http\Controllers\RutasController::class, 'vista_crear_reporte_personalizado'])->name('crear_reporte_person');

Route::post('/home/sisga-admin/finca/{id_finca}/save-reporte-personalizado', [App\Http\Controllers\RutasController::class, 'save_report_personalizado_new'])->name('save_report_new');

Route::delete('/home/sisga-admin/finca/{id_finca}/eliminar-reporte-personalizado/{id}', [App\Http\Controllers\RutasController::class, 'eliminar_report_personalizado_new'])->name('reportepersonal.eliminar');



Route::post('/home/sisga-admin/finca/{id_finca}/print-reporte-personalizado', [App\Http\Controllers\ReportController::class, 'print_report_personalizado_new'])->name('print_report_new');

Route::post('/home/sisga-admin/finca/{id_finca}/print-reporte-personalizado-no-save', [App\Http\Controllers\ReportController::class, 'print_report_personalizado_new_no_save'])->name('print_report_new_no_save');


Route::post('/home/sisga-admin/finca/{id_finca}/print-reporte-personalizado-ganaderia', [App\Http\Controllers\ReportController::class, 'report_personal_ganaderia'])->name('print_report');



Route::post('/home/sisga-admin/finca/{id_finca}/print-reporte-personalizado-reproduccion', [App\Http\Controllers\ReportController::class, 'report_personal_reproduccion'])->name('print_report_reproducion');



#reporte de Vientres Vista e Impresion.
Route::get('/home/sisga-admin/finca/{id_finca}/reporte-manejo-de-vientres', [App\Http\Controllers\RutasController::class, 'vista_reportes_manejo_vientre'])->name('vistamanejovientre'); 

Route::post('/home/sisga-admin/finca/{id_finca}/impresion-manejo-de-vientres', [App\Http\Controllers\ReportController::class, 'report_manejo_vientre'])->name('print_mv');

#reporte de registro de celos Vista e Impresion.
Route::get('/home/sisga-admin/finca/{id_finca}/reporte-registro-de-celos', [App\Http\Controllers\RutasController::class, 'vista_reportes_celo'])->name('vista_reportecelo'); 

Route::post('/home/sisga-admin/finca/{id_finca}/impresion-registro-de-celos', [App\Http\Controllers\ReportController::class, 'report_celos'])->name('print_celos');

#Reporte de Servicios Registrados
Route::get('/home/sisga-admin/finca/{id_finca}/reporte-registro-de-servicios', [App\Http\Controllers\RutasController::class, 'vista_reportes_servicios'])->name('vista_reporteservicios'); 

Route::post('/home/sisga-admin/finca/{id_finca}/impresion-registro-de-servicios', [App\Http\Controllers\ReportController::class, 'report_servicios'])->name('print_servicios');


# Reporte de Registros de Servicios Proyectados

Route::post('/home/sisga-admin/finca/{id_finca}/impresion-registro-de-servicios-proyectados', [App\Http\Controllers\ReportController::class, 'report_servicios_proyectados'])->name('print_serv_proy');


#Reporte de Servicios Registrados
Route::get('/home/sisga-admin/finca/{id_finca}/reporte-registro-de-partos', [App\Http\Controllers\RutasController::class, 'vista_reportes_partos'])->name('vista_reportepartos'); 

Route::post('/home/sisga-admin/finca/{id_finca}/impresion-registro-de-partos', [App\Http\Controllers\ReportController::class, 'report_partos'])->name('print_partos');


#Reporte de Abortos Registrados
Route::get('/home/sisga-admin/finca/{id_finca}/reporte-registro-de-abortos', [App\Http\Controllers\RutasController::class, 'vista_reportes_abortos'])->name('vista_reporteabortos'); 

Route::post('/home/sisga-admin/finca/{id_finca}/impresion-registro-de-abortos', [App\Http\Controllers\ReportController::class, 'report_abortos'])->name('print_abortos');


#Reporte de registros de partos no culminados
Route::get('/home/sisga-admin/finca/{id_finca}/reporte-registro-de-gestacion-no-culminado', [App\Http\Controllers\RutasController::class, 'vista_reportes_partosnc'])->name('vista_reportepartosnc'); 

Route::post('/home/sisga-admin/finca/{id_finca}/impresion-registro-de-gestacion-no-culminados', [App\Http\Controllers\ReportController::class, 'report_partosnc'])->name('print_partosnc');


#Reporte de series próximas a palpar.
Route::get('/home/sisga-admin/finca/{id_finca}/reporte-registro-de-series-proximas-palpar', [App\Http\Controllers\RutasController::class, 'vista_reportes_proximaspalpar'])->name('vista_proximaspalpar'); 

Route::post('/home/sisga-admin/finca/{id_finca}/impresion-registro-de-series-proximas-palpar-post-servicio', [App\Http\Controllers\ReportController::class, 'report_palparpostservicio'])->name('print_palparpostservicio');

Route::post('/home/sisga-admin/finca/{id_finca}/impresion-registro-de-series-proximas-palpar-post-parto', [App\Http\Controllers\ReportController::class, 'report_palparpostparto'])->name('print_palparpostparto');

#Reporte de Temporada.
Route::get('/home/sisga-admin/finca/{id_finca}/reporte-temporada-reproductiva', [App\Http\Controllers\RutasController::class, 'vista_reportes_temporada_reproductiva'])->name('vista_temporada_reproductiva'); 

Route::post('/home/sisga-admin/finca/{id_finca}/impresion-temporada-reproductiva', [App\Http\Controllers\ReportController::class, 'report_temporada_reproductiva'])->name('print_temporada_reproductiva');




#Reporte de series próximas a parir
Route::get('/home/sisga-admin/finca/{id_finca}/reporte-registro-de-series-proximas-parir', [App\Http\Controllers\RutasController::class, 'vista_reportes_proximasparir'])->name('vista_reporteproximasparir'); 

Route::post('/home/sisga-admin/finca/{id_finca}/impresion-registro-de-series-proximas-parir', [App\Http\Controllers\ReportController::class, 'report_proximasparir'])->name('print_proximasparir');

#Reporte de series a destetar
Route::get('/home/sisga-admin/finca/{id_finca}/reporte-registro-de-series-destetar', [App\Http\Controllers\RutasController::class, 'vista_reportes_seriesdestetar'])->name('vista_reporteseriesdestetar'); 

Route::post('/home/sisga-admin/finca/{id_finca}/impresion-registro-de-series-destetar', [App\Http\Controllers\ReportController::class, 'report_seriesdestetar'])->name('print_seriesdestetar');


#Rutas del Proceso reproductivo que se dan fuera de una temporada de Monta. 
/*
*--->| Registro de Celos
*/
Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/celo', [App\Http\Controllers\fueraTempController::class,'celos'])->name('celos_ft');

Route::post('/home/sisga-admin/finca/{id_finca}/serie/{id_serie}/crear-celo', [App\Http\Controllers\fueraTempController::class, 'crear_celos'])->name('celos_ft.crear');

Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/editar-celo/{id_celo}', [App\Http\Controllers\fueraTempController::class, 'editar_celos'])->name('celos_ft.editar');

Route::put('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/actualizar-registro-de-celo/{id_celo}', [App\Http\Controllers\fueraTempController::class, 'update_celos'])->name('celos_ft.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/eliminar-registro-de-celo/{id_celo}', [App\Http\Controllers\fueraTempController::class, 'eliminar_celo'])->name('celos_ft.eliminar');

/*
*--> Registros de Servicio
*/

Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/servicio', [App\Http\Controllers\fueraTempController::class,'servicio'])->name('servicio_ft');


Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/crear-servicio', [App\Http\Controllers\fueraTempController::class, 'crear_servicio'])->name('servicio_ft.crear');


Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/editar-servicio/{id_servicio}', [App\Http\Controllers\fueraTempController::class, 'editar_servicio'])->name('servicio_ft.editar');

Route::put('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/actualizar-registro-de-servicio/{id_servicio}', [App\Http\Controllers\fueraTempController::class, 'update_servicio'])->name('servicio_ft.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/eliminar-registro-de-servicio/{id_servicio}', [App\Http\Controllers\fueraTempController::class, 'eliminar_servicio'])->name('servicio_ft.eliminar');


/*
*--->| Registro de Palpaciones
*/
Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/palpaciones', [App\Http\Controllers\fueraTempController::class,'palpacion'])->name('palpacion_ft');

Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/crear-palpacion', [App\Http\Controllers\fueraTempController::class, 'crear_palpacion'])->name('palpacion_ft.crear');

Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/editar-palpacion/{id_palpacion}', [App\Http\Controllers\fueraTempController::class, 'editar_palpacion'])->name('palpacion_ft.editar');

Route::put('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/actualizar-registro-de-palpacion/{id_palpacion}', [App\Http\Controllers\fueraTempController::class, 'update_palpacion'])->name('palpacion_ft.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/eliminar-registro-de-palpacion/{id_palpacion}', [App\Http\Controllers\fueraTempController::class, 'eliminar_palpacion'])->name('palpacion_ft.eliminar');

/*
*--->| Registro de Preñez fuera de Temporada.
*/
Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/prenez', [App\Http\Controllers\fueraTempController::class,'prenez'])->name('prenez_ft');


Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/crear-prenez', [App\Http\Controllers\fueraTempController::class, 'crear_prenez'])->name('prenez_ft.crear');

/*
Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/crear-prenez', [App\Http\Controllers\PrenezRegister::class, 'crear_prenez'])->name('prenez.crear');
*/
Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/editar-prenez/{id_prenez}', [App\Http\Controllers\fueraTempController::class, 'editar_prenez'])->name('prenez_ft.editar');

Route::put('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/actualizar-registro-de-prenez/{id_prenez}', [App\Http\Controllers\fueraTempController::class, 'update_prenez'])->name('prenez_ft.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/eliminar-registro-de-prenez/{id_prenez}', [App\Http\Controllers\fueraTempController::class, 'eliminar_prenez'])->name('prenez_ft.eliminar');


Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/parto', [App\Http\Controllers\fueraTempController::class,'parto'])->name('parto_ft');


Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/crear-parto', [App\Http\Controllers\fueraTempController::class, 'crear_parto'])->name('parto_ft.crear');

Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/eliminar-registro-de-parto/{id_parto}', [App\Http\Controllers\fueraTempController::class, 'eliminar_parto'])->name('parto_ft.eliminar');




Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/aborto', [App\Http\Controllers\fueraTempController::class,'aborto'])->name('aborto_ft');

Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/crear-aborto', [App\Http\Controllers\fueraTempController::class, 'crear_aborto'])->name('aborto_ft.crear');

Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/eliminar-registro-de-aborto/{id_aborto}', [App\Http\Controllers\fueraTempController::class, 'eliminar_aborto'])->name('aborto_ft.eliminar');



Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/parto-no-concluido', [App\Http\Controllers\fueraTempController::class,'partonc'])->name('partonc_ft');

Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/crear-parto-no-concluido', [App\Http\Controllers\fueraTempController::class, 'crear_partonc'])->name('partonc_ft.crear');

Route::delete('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/eliminar-registro-de-parto-no-concluido/{id_partonc}', [App\Http\Controllers\fueraTempController::class, 'eliminar_partonc'])->name('partonc_ft.eliminar');


# Ruta para el registro de Preñez Automatica
/*
Route::post('/home/sisga-admin/finca/crear-prenez-auto', [App\Http\Controllers\fueraTempController::class, 'prenez_automatic'])->name('prenez_auto_ft.crear');
*/


Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion-natural/serie/{id_serie}/crear-prenez-auto', [App\Http\Controllers\fueraTempController::class, 'prenez_automatic'])->name('prenez_auto_ft.crear');



# Comportamiento Anual de Nacieminto.
Route::get('/home/sisga-admin/finca/{id_finca}/sisga-admin/reporte-comportamiento-anual-nacimiento', [App\Http\Controllers\ReportController::class, 'report_comportamientoanual'])->name('comportamiento.reporte');

#Routes Productos

#Route::resource('/home/sisga-admin/finca/{id_finca}/productos',  MedicalController::class)->names('productos');

Route::get('/home/sisga-admin/finca/{id_finca}/productos', [App\Http\Controllers\MedicalController::class, 'producto'])->name('productos');

Route::post('/home/sisga-admin/finca/{id_finca}/entrada-productos', [App\Http\Controllers\MedicalController::class, 'entrada_producto'])->name('producto.entrada');

Route::post('/home/sisga-admin/finca/{id_finca}/crear-producto', [App\Http\Controllers\MedicalController::class, 'crear_producto'])->name('producto.crear');

Route::get('/home/sisga-admin/finca/{id_finca}/editar-producto/{id}', [App\Http\Controllers\MedicalController::class, 'editar_producto'])->name('producto.editar');

Route::put('/home/sisga-admin/finca/{id_finca}/ganaderia/producto/{id}', [App\Http\Controllers\MedicalController::class, 'update_producto'])->name('producto.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/ganaderia/eliminar-producto/{id}', [App\Http\Controllers\MedicalController::class, 'eliminar_producto'])->name('producto.eliminar');


Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/view-salida-producto', [App\Http\Controllers\MedicalController::class, 'salidaproducto'])->name('salidaproducto'); 

Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/create-salida-producto', [App\Http\Controllers\MedicalController::class, 'salida_producto'])->name('producto.salida'); 


Route::resource('/home/sisga-admin/finca/{id_finca}/proveedores',  ProveedorController::class)->names('proveedores');


#Vista para la generación campaña de destete.
Route::get('/home/sisga-admin/finca/{id_finca}/jornada-de-destete', [App\Http\Controllers\RutasController::class, 'jornada_destete'])->name('jornada.destete');

#Aqui ejecuta el procedimiento de destete
Route::post('/home/sisga-admin/finca/{id_finca}/ejecutando-destete', [App\Http\Controllers\RutasController::class, 'save_destete'])->name('save_destete');


#Vista para la generación de pesaje general de animales.
Route::get('/home/sisga-admin/finca/{id_finca}/jornada-de-pesaje-general', [App\Http\Controllers\RutasController::class, 'jornada_pesaje'])->name('jornada.pesaje');

#Aqui ejecuta el procedimiento de pesaje general de animales
Route::post('/home/sisga-admin/finca/{id_finca}/ejecutando-pesaje-general', [App\Http\Controllers\RutasController::class, 'save_pesaje'])->name('save_pesaje');





# Aqui colocamos la ruta para el reporte de animales por inseminación

Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/vista-catalogo-animales-inseminacion', [App\Http\Controllers\RutasController::class, 'vista_reporte_animales_inseminacion'])->name('reportes_animales_insemina');
    
    Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/reportes-catalogo-animales-inseminacion', [App\Http\Controllers\ReportController::class, 'report_animales_inseminacion'])->name('animales_insemina.reporte');

# Reporte de Inventario de Animales por Finca

Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/vista-inventario-animales', [App\Http\Controllers\RutasController::class, 'vista_reporte_inventario_animales'])->name('vista_inv_animales');
    
    Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/reportes-inventario-animales', [App\Http\Controllers\ReportController::class, 'report_inventario_animales'])->name('inv_animales.reporte');

# Reporte Pedigree

Route::get('/home/sisga-admin/finca/{id_finca}/reporte-pedigree', [App\Http\Controllers\RutasController::class, 'vista_reporte_pedigree'])->name('vista_report_pedigree'); 

Route::get('/home/sisga-admin/finca/{id_finca}/print-reporte-pedigree', [App\Http\Controllers\ReportController::class, 'report_pedigree'])->name('print.pedigree');

# Cambio de Lote de Monta (Pasar a Toros)

Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/cambio-lote-monta', [App\Http\Controllers\RutasController::class, 'cambiar_lotemonta'])->name('lotemonta.cambiar'); 

Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/fin-monta-repaso', [App\Http\Controllers\RutasController::class, 'finalizar_loterepaso'])->name('finloterepaso.crear'); 

# Con esta ruta procederemos actualizar el lote de destino en la finca de destino, en la transferencia

 #--> Ruta para obtener la tipologia propuesta
 Route::get('/home/ganaderia/lote-finca/finca/{id_finca}', [App\Http\Controllers\RutasController::class, 'lotefinca'])->name('lotefinca');




 # Creamos las rutas para la cración de los parámetros Trimstre de gestación 


Route::get('/home/sisga-admin/finca/{id_finca}/trimestres-gestacion', [App\Http\Controllers\HomeController::class, 'trimestres'])->name('trimestres');

Route::post('/home/sisga-admin/finca/{id_finca}/parametro-trimestres-gestacion', [App\Http\Controllers\HomeController::class, 'crear_trimestre'])->name('trimestre.crear');

Route::get('/home/sisga-admin/finca/{id_finca}/parametro-trimestres-gestacion/{id}', [App\Http\Controllers\HomeController::class, 'editar_trimestre'])->name('trimestre.editar');

Route::put('/home/sisga-admin/finca/{id_finca}/parametro-trimestres-gestacion/{id}', [App\Http\Controllers\HomeController::class, 'update_trimestre'])->name('trimestre.update');



# Casos pendientes.
Route::get('/home/sisga-admin/finca/{id_finca}/casos-pendientes-trabajo-campo', [App\Http\Controllers\RutasController::class, 'casos_pendientes'])->name('casos');

Route::post('/home/sisga-admin/finca/{id_finca}/casos-pendientes-trabajo-campo-update', [App\Http\Controllers\RutasController::class, 'casos_pendientes_update'])->name('casos.update');


#reporte de pesos registrados e Impresion.

Route::get('/home/sisga-admin/finca/{id_finca}/reporte-casos-pendientes', [App\Http\Controllers\RutasController::class, 'vista_reportes_casos_pendientes'])->name('vistacasospendientes'); 

Route::get('/home/sisga-admin/finca/{id_finca}/reporte-casos-pendientes-print', [App\Http\Controllers\ReportController::class, 'report_casospendientes'])->name('casospendientes.reporte');



# Rutas para la Producción de Leche
# Ruta Registro Diario

Route::get('/home/sisga-admin/finca/{id_finca}/produccion-leche-rebanho', [App\Http\Controllers\ProduccionLechera::class, 'index_lecherebanho'])->name('lecherebanho');

Route::post('/home/sisga-admin/finca/{id_finca}/crear-produccion-leche-rebanho', [App\Http\Controllers\ProduccionLechera::class, 'create_lecherebanho'])->name('lecherebanho.crear');

Route::post('/home/sisga-admin/finca/{id_finca}/update-produccion-leche-rebanho', [App\Http\Controllers\ProduccionLechera::class, 'update_lecherebanho'])->name('lecherebanho.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/eliminar-produccion-leche-rebanho/{id}', [App\Http\Controllers\ProduccionLechera::class, 'eliminar_lecherebanho'])->name('lecherebanho.eliminar'); 


# Ruta de Registro de Salida
Route::get('/home/sisga-admin/finca/{id_finca}/salida-leche-rebanho', [App\Http\Controllers\ProduccionLechera::class, 'salida_lecherebanho'])->name('salida_lecherebanho');

Route::get('/home/sisga-admin/finca/{id_finca}/crear-salida-leche-rebanho', [App\Http\Controllers\ProduccionLechera::class, 'crear_salida_lecherebanho'])->name('salida_lecherebanho.create');

Route::post('/home/sisga-admin/finca/{id_finca}/save-salida-leche-rebanho', [App\Http\Controllers\ProduccionLechera::class, 'save_salida_lecherebanho'])->name('salida_lecherebanho.save');



Route::post('/home/sisga-admin/finca/{id_finca}/editar-produccion-queso-rebanho', [App\Http\Controllers\ProduccionLechera::class, 'update_quesera'])->name('quesera.update'); 

Route::delete('/home/sisga-admin/finca/{id_finca}/eliminar-produccion-queso-rebanho/{id}', [App\Http\Controllers\ProduccionLechera::class, 'eliminar_quesera'])->name('quesera.eliminar'); 

Route::post('/home/sisga-admin/finca/{id_finca}/crear-registro-de-entrega', [App\Http\Controllers\ProduccionLechera::class, 'create_entrega'])->name('entrega.crear');

Route::post('/home/sisga-admin/finca/{id_finca}/editar-entrega-leche-rebanho', [App\Http\Controllers\ProduccionLechera::class, 'update_entrega'])->name('entrega.update'); 


# Rutas Produccion Lactea especifica

Route::get('/home/sisga-admin/finca/{id_finca}/produccion-leche-especifico', [App\Http\Controllers\ProduccionLechera::class, 'produccion_serie'])->name('producionporserie');

Route::get('/home/sisga-admin/finca/{id_finca}/lote-produccion-lactea', [App\Http\Controllers\ProduccionLechera::class, 'lote_ordeno'])->name('crearloteordenho');

Route::get('/home/sisga-admin/finca/{id_finca}/view-pesaje-produccion-lactea', [App\Http\Controllers\ProduccionLechera::class, 'vista_pesaje_lactancia'])->name('vistapesaje');

Route::post('/home/sisga-admin/finca/{id_finca}/registro-secado', [App\Http\Controllers\ProduccionLechera::class, 'registro_secado'])->name('secado.save'); 

Route::post('/home/sisga-admin/finca/{id_finca}/retiro-serie-lote-produccion', [App\Http\Controllers\ProduccionLechera::class, 'retiro_serieproduccion'])->name('serieproduccion.retirar'); 


Route::get('/home/sisga-admin/finca/{id_finca}/produccion/series-en-lote-de-producc', [App\Http\Controllers\ProduccionLechera::class, 'seriesloteprodu'])->name('seriesloteprodu'); 

Route::post('/home/sisga-admin/finca/{id_finca}/produccion/asignando-series-en-lote-de-produccion', [App\Http\Controllers\ProduccionLechera::class, 'asignarseriesloteprod'])->name('asignarseriesloteprod'); 

#Aqui ejecuta el procedimiento de pesaje leche de animales
Route::post('/home/sisga-admin/finca/{id_finca}/ejecutando-pesaje-leche', [App\Http\Controllers\ProduccionLechera::class, 'save_produccion'])->name('save_produccion');


# Ruta para el filtrado de la Grafica de Produccion de leche
Route::get('/home/sisga-admin/finca/{id_finca}/lote-produccion/{id}', 
    [App\Http\Controllers\ProduccionLechera::class, 'getData'])->name('filtrerCharts');

# Ruta para el filtrado de la Grafica de Produccion de Leche por rebanho anualmente
Route::get('/home/sisga-admin/finca/{id_finca}/leche-rebanho/{year}', 
    [App\Http\Controllers\ProduccionLechera::class, 'getDataYear'])->name('filtrerChartsYear');

# Ruta para el detalle de Lote de ordeno
Route::get('/home/sisga-admin/finca/{id_finca}/detalle-lote-produccion/{lte}', [App\Http\Controllers\ProduccionLechera::class, 'detalleloteordeno'])->name('detalleloteordeno');

Route::delete('/home/sisga-admin/finca/{id_finca}/eliminar-registro-lote-produccion/{id}', [App\Http\Controllers\ProduccionLechera::class, 'eliminar_datelleordeno'])->name('registroordeno.eliminar'); 

Route::put('/home/sisga-admin/finca/{id_finca}/save-lote-produccion', [App\Http\Controllers\ProduccionLechera::class, 'update_produccion'])->name('produccion.update');

Route::delete('/home/sisga-admin/finca/{id_finca}/eliminar-entrega-leche-rebanho/{id}', [App\Http\Controllers\ProduccionLechera::class, 'eliminar_entrega'])->name('entrega.eliminar'); 

Route::get('/home/sisga-admin/finca/{id_finca}/view-parametro-lote-produccion', [App\Http\Controllers\ProduccionLechera::class, 'parametrizarloteprod'])->name('parametrizarloteprod');

Route::post('/home/sisga-admin/finca/{id_finca}/save-parametro-lote-produccion', [App\Http\Controllers\ProduccionLechera::class, 'saveParametrosProduccion'])->name('saveParametrosLoteProd');

Route::post('/home/sisga-admin/finca/{id_finca}/update-parametro-lote-produccion', [App\Http\Controllers\ProduccionLechera::class, 'updateParametrosProduccion'])->name('updateParametrosLoteProd');


/*Ruta para la transferencia*/
Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/traslado-pajuela', [App\Http\Controllers\RutasController::class, 'traslado'])->name('traslado'); 
 
Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/traslado-pajuela', [App\Http\Controllers\RutasController::class, 'trasladar_pajuela'])->name('pajuela.trasladar'); 

Route::get('/home/sisga-admin/finca/{id_finca}/reporte-traslado-pajuela', [App\Http\Controllers\RutasController::class, 'vista_reporte_traslado_pajuela'])->name('vistatraslado'); 


Route::post('/home/sisga-admin/finca/{id_finca}/impresion-traslado-pajuela', [App\Http\Controllers\ReportController::class, 'report_traslado'])->name('print_traslado');

Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/vista-entrada-pajuela', [App\Http\Controllers\RutasController::class, 'vista_reportesentrada_pajuela'])->name('vista_entradapajuela');

Route::post('/home/sisga-admin/finca/{id_finca}/impresion-entrada-pajuela', [App\Http\Controllers\ReportController::class, 'report_entrada'])->name('print_entrada');


Route::get('/home/sisga-admin/finca/{id_finca}/ganaderia/vista-salida-pajuela', [App\Http\Controllers\RutasController::class, 'vista_reportes_salida_pajuela'])->name('vista_salidapajuela');

Route::post('/home/sisga-admin/finca/{id_finca}/impresion-salida-pajuela', [App\Http\Controllers\ReportController::class, 'report_salida_pajuela'])->name('print_salida');


Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/vista-nacimientos-muertos', [App\Http\Controllers\RutasController::class, 'vista_reportes_nacimientos_muertos'])->name('vista_nacimuertos');
Route::post('/home/sisga-admin/finca/{id_finca}/impresion-nacimientos-muertos', [App\Http\Controllers\ReportController::class, 'report_nacidos_muertos'])->name('print_nacimientosmuertos');


Route::get('/home/sisga-admin/finca/{id_finca}/reproduccion/estadistica-de-nacimientos', [App\Http\Controllers\RutasController::class, 'vista_reportes_estadistica_nacimiento'])->name('vista_estadistica');

Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/estadistica-de-nacimientos', [App\Http\Controllers\ReportController::class, 'report_estadisticas_nacimientos'])->name('print_estadisticas_nacimientos');


//--> Ruta que permite habilitar al palpador para el trabajo de campo
Route::post('/home/sisga-admin/finca/{id_finca}/habilitar-palpador', [App\Http\Controllers\RutasController::class, 'habilitar_palpador'])->name('palpador.habilitar'); 

//--> Ruta que permite crear y habilitar al palpador para el trabajo de campo
Route::post('/home/sisga-admin/finca/{id_finca}/lote-trabajo-campo', [App\Http\Controllers\RutasController::class, 'crearlote_trabajocampo'])->name('lotetc.crear'); 


# ---- Crearemos Las rutas para el proceso de operaciones
# -- Pesos
Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-campo/registro-de-pesos', [App\Http\Controllers\OperationController::class, 'rg_operation'])->name('rg_operation'); 

Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-campo/view-registro-de-pesos-operations', [App\Http\Controllers\OperationController::class, 'view_operationregister'])->name('view_operation_register');


Route::post('/home/sisga-admin/finca/{id_finca}/operaciones-campo/registro-de-pesos-operations', [App\Http\Controllers\OperationController::class, 'save_operationregister'])->name('save_operation_register');

Route::post('/home/sisga-admin/finca/{id_finca}/ejecutar-process-operation/', [App\Http\Controllers\OperationController::class, 'ejecutar_autooperation'])->name('autooperation.ejecutar');

Route::post('/home/sisga-admin/finca/{id_finca}/ejecutar-process-operation-eliminar/', [App\Http\Controllers\OperationController::class, 'eliminar_autooperation'])->name('autooperation.eliminar'); 

Route::post('/home/sisga-admin/finca/{id_finca}/auto-process-update/', [App\Http\Controllers\OperationController::class, 'update_autooperation'])->name('autooperation.update');

#-----#

#-- Registros prenez

Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-campo/registro-de-prenez', [App\Http\Controllers\OperationController::class, 'rg_operation_prenez'])->name('operation_prenez'); 

Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-campo/view-registro-de-prenez-operations', [App\Http\Controllers\OperationController::class, 'view_op_prenez_register'])->name('view_op_prenez_register');

Route::post('/home/sisga-admin/finca/{id_finca}/operaciones-campo/registro-de-prenez-operations', [App\Http\Controllers\OperationController::class, 'save_operation_prenez_register'])->name('save_op_prenez_register');

Route::post('/home/sisga-admin/finca/{id_finca}/ejecutar-process-operation-prenez/', [App\Http\Controllers\OperationController::class, 'ejecutar_autooperation_prenez'])->name('autoop_prenez.ejecutar');

Route::post('/home/sisga-admin/finca/{id_finca}/auto-process-prenez-update/', [App\Http\Controllers\OperationController::class, 'update_autooperation_prenez'])->name('autooperation_prenez.update');

# --

#-- Registros aborto
Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-campo/registro-de-aborto', [App\Http\Controllers\OperationController::class, 'rg_operation_aborto'])->name('operation_aborto'); 

Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-campo/view-registro-de-aborto-operations', [App\Http\Controllers\OperationController::class, 'view_op_aborto_register'])->name('view_op_aborto_register');

Route::post('/home/sisga-admin/finca/{id_finca}/operaciones-campo/registro-de-aborto-operations', [App\Http\Controllers\OperationController::class, 'save_operation_aborto_register'])->name('save_op_aborto_register');

Route::post('/home/sisga-admin/finca/{id_finca}/ejecutar-process-operation-aborto/', [App\Http\Controllers\OperationController::class, 'ejecutar_autooperation_aborto'])->name('autoop_aborto.ejecutar');


Route::post('/home/sisga-admin/finca/{id_finca}/auto-process-abort-update/', [App\Http\Controllers\OperationController::class, 'update_autooperation_aborto'])->name('autooperation_aborto.update');

# --

#-- Registros notificacion de muerte
Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-campo/registro-de-notificacion-muerte', [App\Http\Controllers\OperationController::class, 'rg_operation_nmuerte'])->name('operation_nmuerte'); 

Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-campo/view-registro-de-muerte-operations', [App\Http\Controllers\OperationController::class, 'view_op_nmuerte_register'])->name('view_op_nmuerte_register');


Route::post('/home/sisga-admin/finca/{id_finca}/operaciones-campo/registro-de-notificacion-muerte-operations', [App\Http\Controllers\OperationController::class, 'save_operation_nmuerte_register'])->name('save_op_nmuerte_register');

Route::post('/home/sisga-admin/finca/{id_finca}/ejecutar-process-operation-notificacion-muerte/', [App\Http\Controllers\OperationController::class, 'ejecutar_autooperation_nmuerte'])->name('autoop_nmuerte.ejecutar');


Route::post('/home/sisga-admin/finca/{id_finca}/auto-process-notificacion-muerte-update/', [App\Http\Controllers\OperationController::class, 'update_autooperation_nmuerte'])->name('autooperation_nmuerte.update');

# --


#-- Registros parto
Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-campo/registro-de-parto', [App\Http\Controllers\OperationController::class, 'rg_operation_parto'])->name('operation_parto'); 

Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-campo/view-registro-de-parto-operations', [App\Http\Controllers\OperationController::class, 'view_op_parto_register'])->name('view_op_parto_register');

Route::post('/home/sisga-admin/finca/{id_finca}/operaciones-campo/registro-de-parto-operations', [App\Http\Controllers\OperationController::class, 'save_operation_parto_register'])->name('save_op_parto_register');

Route::post('/home/sisga-admin/finca/{id_finca}/ejecutar-process-operation-parto/', [App\Http\Controllers\OperationController::class, 'ejecutar_autooperation_parto'])->name('autoop_parto.ejecutar');


Route::post('/home/sisga-admin/finca/{id_finca}/auto-process-parto-update/', [App\Http\Controllers\OperationController::class, 'update_autooperation_parto'])->name('autooperation_parto.update');


# MilkOperationController

Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-produccion/registro-diario-leche', [App\Http\Controllers\ProdMilkOperationController::class, 'rg_operation_prodmilk'])->name('operation_prodmilk');

Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-produccion/view-registro-de-produccion-leche-operations', [App\Http\Controllers\ProdMilkOperationController::class, 'view_op_produccion_register'])->name('view_op_produccion_register');

Route::post('/home/sisga-admin/finca/{id_finca}/operaciones-produccion/registro-de-producion-diaria-leche', [App\Http\Controllers\ProdMilkOperationController::class, 'save_operation_produccion_register'])->name('save_op_produccion_register');

Route::post('/home/sisga-admin/finca/{id_finca}/ejecutar-operation-production-milk/', [App\Http\Controllers\ProdMilkOperationController::class, 'ejecutar_operation_produccion'])->name('autoop_productionmilk.ejecutar');


Route::post('/home/sisga-admin/finca/{id_finca}/update-operation-production-milk/', [App\Http\Controllers\ProdMilkOperationController::class, 'update_operation_produccion'])->name('operation_produccion.update');


Route::post('/home/sisga-admin/finca/{id_finca}/ejecutar-operation-produccion-eliminar/', [App\Http\Controllers\ProdMilkOperationController::class, 'eliminar_operation_produccion'])->name('operation_produccion.eliminar'); 

# --

Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-produccion/registro-salida-diaria-leche', [App\Http\Controllers\ProdMilkOperationController::class, 'rg_operation_outmilk'])->name('operation_outmilk');

Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-produccion/view-registro-de-salida-leche-operations', [App\Http\Controllers\ProdMilkOperationController::class, 'view_op_out_register'])->name('view_op_out_register');

Route::post('/home/sisga-admin/finca/{id_finca}/operaciones-produccion/registro-de-salida-diaria-leche', [App\Http\Controllers\ProdMilkOperationController::class, 'save_operation_out_register'])->name('save_op_out_register');


Route::post('/home/sisga-admin/finca/{id_finca}/operation-salida-diaria-eliminar/', [App\Http\Controllers\ProdMilkOperationController::class, 'eliminar_operation_out'])->name('operation_out.eliminar'); 

Route::post('/home/sisga-admin/finca/{id_finca}/ejecutar-operation-out-milk/', [App\Http\Controllers\ProdMilkOperationController::class, 'ejecutar_operation_out'])->name('autoop_outnmilk.ejecutar');

# End Operation Milk

# Rutas para el pesaje especifico en la parte de operaciones.
Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-produccion/registro-pesaje-especifico', [App\Http\Controllers\ProdMilkOperationController::class, 'rg_operation_pesajemilk'])->name('operation_pesajemilk');

Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-produccion/view-registro-de-pesaje-leche-operations', [App\Http\Controllers\ProdMilkOperationController::class, 'view_op_pesaje_register'])->name('view_op_pesaje_register');

Route::post('/home/sisga-admin/finca/{id_finca}/operaciones-produccion/registro-de-pesaje-especifico-leche', [App\Http\Controllers\ProdMilkOperationController::class, 'save_operation_pesaje_register'])->name('save_op_pesaje_register');

Route::post('/home/sisga-admin/finca/{id_finca}/ejecutar-operation-pesaje-milk/', [App\Http\Controllers\ProdMilkOperationController::class, 'ejecutar_operation_pesaje'])->name('autoop_pesajemilk.ejecutar');

Route::post('/home/sisga-admin/finca/{id_finca}/update-operation-pesaje-milk/', [App\Http\Controllers\ProdMilkOperationController::class, 'update_operation_pesaje'])->name('operation_pesaje.update');

Route::post('/home/sisga-admin/finca/{id_finca}/delete-operation-pesaje-milk/', [App\Http\Controllers\ProdMilkOperationController::class, 'eliminar_operation_pesaje'])->name('operation_pesaje.eliminar'); 

# End Pesaje Especifica



# Ajuste de Remanente tanque
Route::get('/home/sisga-admin/finca/{id_finca}/ajuste-remanente-tanque', [App\Http\Controllers\AjusteRemanenteController::class, 'crar_registro_remanente'])->name('ajusteremanente');

# Filtrar ultimo registro de entrada 

Route::get('/home/sisga-admin/finca/{id_finca}/registro-entrada/{id}', [App\Http\Controllers\AjusteRemanenteController::class, 'filterRegDiario'])->name('filterRegDiario'); 

Route::post('/home/sisga-admin/finca/{id_finca}/save-registro-ajuste-remanente', [App\Http\Controllers\AjusteRemanenteController::class, 'save_ajuste_remanente'])->name('save_ajuste_remanente');

Route::delete('/home/sisga-admin/finca/{id_finca}/eliminar-ajuste-remanente/{id}', [App\Http\Controllers\AjusteRemanenteController::class, 'eliminar_registro_ajuste'])->name('ajuste.eliminar'); 


Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-produccion/ajuste-remanente-tanque', [App\Http\Controllers\ProdMilkOperationController::class, 'ajuste_operation_prod'])->name('ajuste_operation_prod');


Route::get('/home/sisga-admin/finca/{id_finca}/operaciones-produccion/view-registro-de-ajuste-remanente-operations', [App\Http\Controllers\ProdMilkOperationController::class, 'view_op_ajuste_prod_reg'])->name('view_op_ajuste_register');

Route::post('/home/sisga-admin/finca/{id_finca}/operaciones-produccion/registro-de-ajuste-remanente-operations', [App\Http\Controllers\ProdMilkOperationController::class, 'save_operation_ajuste_register'])->name('save_op_ajuste_register');

Route::post('/home/sisga-admin/finca/{id_finca}/ejecutar-operation-ajuste-remanente/', [App\Http\Controllers\ProdMilkOperationController::class, 'ejecutar_operation_ajuste'])->name('auto_op_ajuste.ejecutar');

Route::post('/home/sisga-admin/finca/{id_finca}/update-operation-ajuste-remanente/', [App\Http\Controllers\ProdMilkOperationController::class, 'update_operation_ajuste'])->name('operation_ajuste.update');

Route::post('/home/sisga-admin/finca/{id_finca}/operation-ajuste-remanente-eliminar/', [App\Http\Controllers\ProdMilkOperationController::class, 'eliminar_operation_ajuste_remanente'])->name('operation_ajuste_remanente.eliminar'); 


Route::get('/home/sisga-admin/finca/{id_finca}/vista-reporte-ajuste-remanente', [App\Http\Controllers\RutasController::class, 'vista_reporte_ajuste'])->name('vista_report_ajuste'); 

Route::get('/home/sisga-admin/finca/{id_finca}/produccion/report-ajuste-remanente', [App\Http\Controllers\ReportController::class, 'report_ajuste_remanente'])->name('print_ajuste_remanente');


# End/. Ajuste de Remanente tanque


# Ruta para el registro de partos extemporaneos.
Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/parto-fuera-tiempo-gestacion', [App\Http\Controllers\RutasController::class, 'partofueratiempo'])->name('partoext');

# Ruta para registrar Partos que se salen del rango de parto o Fuera de temporada
Route::post('/home/sisga-admin/finca/{id_finca}/ganaderia/parto-fuera-de-limites-de-gestacion', [App\Http\Controllers\RutasController::class, 'partofueratemporada'])->name('partofueratemporada');



# Rutas para retirar todos los toros del lote de monta. 

Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/temporada-reproductiva-detalle/{id}/detalle-de-monta/{id_ciclo}/fin-toros-monta', [App\Http\Controllers\RutasController::class, 'fintorostemporada'])->name('fintorostemp'); 


# Ruta para el Módulo Publiometrico
Route::get('/home/sisga-admin/finca/{id_finca}/registro-publiometrico', [App\Http\Controllers\RegistroPubliometricoController::class, 'rg_publiometrico'])->name('rg_publiometrico');

Route::post('/home/sisga-admin/finca/{id_finca}/save-registro-publiometrico', [App\Http\Controllers\RegistroPubliometricoController::class, 'save_publiometrico_register'])->name('save_publiometrico_register');

Route::post('/home/sisga-admin/finca/{id_finca}/update-registro-publiometrico', [App\Http\Controllers\RegistroPubliometricoController::class, 'update_publiometrico_register'])->name('update_publiometrico_register');

Route::delete('/home/sisga-admin/finca/{id_finca}/registro-publiometrico/{id}', [App\Http\Controllers\RegistroPubliometricoController::class, 'eliminar_publiometrico_register'])->name('eliminar_publiometrico_register'); 


# Ruta para el filtrado de la Grafica de Registros Publiometricos de la Finca
Route::get('/home/sisga-admin/finca/{id_finca}/anho-publiometrico/{year}', 
    [App\Http\Controllers\RegistroPubliometricoController::class, 'getDataPubliometrico'])->name('filtarGraficaPubliometrica');

#End/.Publiometrico

# Ruta para Animales de Selección de Monta
Route::get('/home/sisga-admin/finca/{id_finca}/vista-reporte-habilidad-materna', [App\Http\Controllers\RutasController::class, 'vista_reporte_habilidad_materna_Monta'])->name('habilidad_materna_monta'); 

Route::post('/home/sisga-admin/finca/{id_finca}/reporte-habilidad-materna', [App\Http\Controllers\ReportController::class, 'reporte_habilidad_materna_Monta'])->name('reporte_habilidad_materna'); 


# Ruta de las notificaciones
Route::get('markAsRead', function(){
    auth()->user()->unreadNotifications->markAsRead();
    return redirect()->back();
})->name('markAsRead');

Route::post('/home/sisga-admin/mark-as-read',[App\Http\Controllers\HomeController::class, 'markNotification'])
->name('markNotification');

# Reportes Publiometricos

Route::get('/home/sisga-admin/finca/{id_finca}/vista-reporte-publiometrico', [App\Http\Controllers\RutasController::class, 'vista_reporte_publi'])->name('vista_report_publi'); 

Route::post('/home/sisga-admin/finca/{id_finca}/reproduccion/registro-publiometrico', [App\Http\Controllers\ReportController::class, 'report_registro_publiometrico'])->name('print_registro_publiometrico');

# Ruta para filtrar la informacion de Monta desde el campo Tiempo de Prenez en la Interfaz del TC
Route::get('/home/ganaderia/finca/{id_finca}/trabajo-campo/{id_tc}/serie/{id_serie}/tiempogestacion/{tiempo}', [App\Http\Controllers\RutasController::class, 'filterMontaSerie'])->name('filterMontaSerie');


# Ruta para mostrar los vientres que estan fuera de tiempo de gestación
Route::get('/home/sisga-admin/finca/{id_finca}/vientres-fuera-de-gestacion', [App\Http\Controllers\VistaNotificacionesController::class, 'vista_notificaciones_prenez'])->name('view_notificaciones_prenez'); 


# Rutas para Modulo de Palpaciones Masivas

Route::get('/home/sisga-admin/finca/{id_finca}/jornada-de-palpaciones-general', [App\Http\Controllers\PalpacionesController::class, 'jornada_palpaciones'])->name('jornadapalpaciones');

#Aqui ejecuta el procedimiento de pesaje general de animales
Route::post('/home/sisga-admin/finca/{id_finca}/ejecutando-palpaciones-generales', [App\Http\Controllers\PalpacionesController::class, 'save_palpaciones_generales'])->name('save_palpaciones_generales');


# Rutas de reporte de Vientres Pre-Servidas

Route::get('/home/sisga-admin/finca/{id_finca}/vista-report-pre-servidas', [App\Http\Controllers\RutasController::class, 'vista_report_preservidas'])->name('reporte_preservidas');

Route::get('/home/sisga-admin/finca/{id_finca}/print-report-pre-servidas', [App\Http\Controllers\ReportController::class, 'report_vientres_preservidas'])->name('preservidas.reporte');


# Rutas para Clasificar el proposito de la Finca. 
Route::resource('/home/sisga-admin/finca/{id_finca}/proposito',  PropositoController::class)->names('proposito');

# Rutas para el plan Sanitario
Route::resource('/home/sisga-admin/finca/{id_finca}/plan-sanitario/reg-vacunacion',  PlanSanitarioVacunaController::class)->names('vacunacion');


    #Registros Tipo de Vacunacion
    # Categorias de Productos 
    Route::resource('/home/sisga-admin/finca/{id_finca}/tipo-vacunacion', TipoVacunaController::class)->names('vacunatipo');

    

# Fin de Rutas Plan Sanitario





# Fin de Rutas

Auth::routes(["register" => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
