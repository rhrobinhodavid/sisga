<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; 
use Illuminate\Support\Facades\View;
use Carbon\Carbon; 
use App\Models\sgfinca;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::useBootstrap();
        // Configuración para fechas en español
        Carbon::setUTF8(true);
        Carbon::setLocale(config('app.locale'));
        setlocale(LC_TIME, config('app.locale'));

        //vendor.adminlte.partials.sidebar.left-sidebar
        
        /*View::composer("vendor.adminlte.partials.sidebar.left-sidebar",function($view){
           //$fincaId = sgfinca::getsgfinca($finca);
           //dd($fincaId); 
           $view->with('fincas','i');
        });*/
        #compartimos los datos de la finca activa
        View::share('vendor', 'adminlte.partials');
    
    }
}
