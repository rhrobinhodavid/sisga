
<aside class="main-sidebar {{ config('adminlte.classes_sidebar', 'sidebar-dark-primary elevation-4') }}">

    {{-- Sidebar brand logo --}}
    @if(config('adminlte.logo_img_xl'))
        @include('adminlte::partials.common.brand-logo-xl')
    @else
        @include('adminlte::partials.common.brand-logo-xs')
    @endif

    {{-- Sidebar menu --}}
    <div class="sidebar">
        <nav class="pt-2">
            <ul class="nav nav-pills nav-sidebar flex-column {{ config('adminlte.classes_sidebar_nav', '') }}"
                data-widget="treeview" role="menu"
                @if(config('adminlte.sidebar_nav_animation_speed') != 300)
                    data-animation-speed="{{ config('adminlte.sidebar_nav_animation_speed') }}"
                @endif
                @if(!config('adminlte.sidebar_nav_accordion'))
                    data-accordion="false"
                @endif>
                {{-- Configured sidebar links --}}
                <!--@each('adminlte::partials.sidebar.menu-item', $adminlte->menu('sidebar'), 'item')--> 
                
                <li class="nav-item">
                    <a class="nav-link" href="{{route('home')}}">
                        <i class="fas fa-fw fa-home "></i>
                        <p>Fincas
                        </p>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="{{route('admin',$finca->id_finca)}}">
                        <i class="fas fa-tachometer-alt"></i>
                        <p>Escritorio
                        </p>
                    </a>
                </li>
                  @if(Gate::check('haveaccess','roles.index') or Gate::check('haveaccess','usuario.index') or Gate::check('haveaccess','permisos') )
                    <li class="nav-header ">
                        PERFIL DE USUARIO
                    </li>
                    @endif
                    @if(Gate::check('haveaccess','permisos'))
                    <li class="nav-item">
                        <a class="nav-link  " href="{{route('permisos',$finca->id_finca)}}">
                            <i class="fas fa-solid fa-fw fa-lock-open"></i>
                            <p>Permisos</p>
                        </a>
                    </li>
                    @endif
                    @if(Gate::check('haveaccess','roles.index'))
                    <li class="nav-item">
                        <a class="nav-link  " href="/home/sisga-admin/finca/{{$finca->id_finca}}/roles">
                            <i class="fas fa-fw fa-lock "></i>
                            <p>Roles</p>
                        </a>
                    </li>
                    @endif
                    @if(Gate::check('haveaccess','usuario.index'))
                    <li class="nav-item">
                        <a class="nav-link  " href="/home/sisga-admin/finca/{{$finca->id_finca}}/usuario">
                            <i class="fas fa-fw fa-user "></i>
                            <p>Usuarios</p>
                        </a>
                    </li>
                    @endif
                <li class="nav-header ">
                    MENU PRINCIPAL
                </li>
                @if(Gate::check('haveaccess','variables'))
                <li class="nav-item has-treeview ">
                    <a class="nav-link  " href="">
                        <i class="fas fa-fw fa-cog "></i>
                        <p>Variables de Control
                        <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                    {{-- 
                    @if(Gate::check('haveaccess','proposito.index'))
                    <li class="nav-item">
                        <a class="nav-link  " href="/home/sisga-admin/finca/{{$finca->id_finca}}/proposito">
                              <i class="far fa-fw fa-circle text-info"></i>
                            <p>Propósito de Finca</p>
                        </a>
                    </li>
                    @endif
                    --}}
                        @if(Gate::check('haveaccess','especie'))
                        <li class="nav-item">
                                <a class="nav-link" href="{{route('especie',$finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-info"></i>
                                    <p>Especie</p>
                                </a>
                        </li>
                        @endif
                        @if(Gate::check('haveaccess','raza'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('raza',$finca->id_finca)}}">
                                <i class="far fa-fw fa-circle text-info"></i>
                                <p>Raza</p>
                            </a>
                        </li>
                        @endif
                        
                        @if(Gate::check('haveaccess','tipologia'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('tipologia',$finca->id_finca)}}">
                                <i class="far fa-fw fa-circle text-info"></i>
                                <p>Tipología</p>
                            </a>
                        </li>
                        @endif
                        
                        @if(Gate::check('haveaccess','condicion_corporal'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('condicion_corporal',$finca->id_finca)}}">
                                <i class="far fa-fw fa-circle text-info"></i>
                                <p>Condición Corporal</p>
                            </a>
                        </li>
                        @endif

                        @if(Gate::check('haveaccess','motivo_entrada_salida'))
                         <li class="nav-item">
                            <a class="nav-link" href="{{route('motivo_entrada_salida',$finca->id_finca)}}">
                                <i class="far fa-fw fa-circle text-info"></i>
                                <p>Motivos E/S</p>
                            </a>
                        </li>
                        @endif
                        
                        @if(Gate::check('haveaccess','colores'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('colores',$finca->id_finca)}}">
                                <i class="far fa-fw fa-circle text-info"></i>
                                <p>Colores Campo</p>
                            </a>
                        </li>
                        @endif
                        
                        @if(Gate::check('haveaccess','diagnostico_palpaciones'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('diagnostico_palpaciones',$finca->id_finca)}}">
                                <i class="far fa-fw fa-circle text-info"></i>
                                <p>Diagnóstico Preñez</p>
                            </a>
                        </li>
                        @endif
                        
                        @if(Gate::check('haveaccess','parametros'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('parametros',$finca->id_finca)}}">
                                <i class="far fa-fw fa-circle text-info"></i>
                                <p>Parámetros G/R</p>
                            </a>
                        </li>
                        @endif

                        @if(Gate::check('haveaccess','trimestres'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('trimestres',$finca->id_finca)}}">
                                <i class="far fa-fw fa-circle text-info"></i>
                                <p>Trimestres Gestación</p>
                            </a>
                        </li>
                        @endif
                        
                        @if(Gate::check('haveaccess','patologia'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('patologia',$finca->id_finca)}}">
                                <i class="far fa-fw fa-circle text-info"></i>
                                <p>Patología</p>
                            </a>
                        </li>
                        @endif
                        
                        @if(Gate::check('haveaccess','tipomonta'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('tipomonta',$finca->id_finca)}}">
                                <i class="far fa-fw fa-circle text-info"></i>
                                <p>Tipo de Montas</p>
                            </a>
                        </li>
                        @endif

                        @if(Gate::check('haveaccess','causamuerte'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('causamuerte',$finca->id_finca)}}">
                                <i class="far fa-fw fa-circle text-info"></i>
                                <p>Causa de Muerte</p>
                            </a>
                        </li>
                        @endif
                        
                        @if(Gate::check('haveaccess','destinosalida'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('destinosalida',$finca->id_finca)}}">
                                <i class="far fa-fw fa-circle text-info"></i>
                                <p>Destino de Salida</p>
                            </a>
                        </li>
                        @endif
                        
                        @if(Gate::check('haveaccess','procedencia'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('procedencia',$finca->id_finca)}}">
                                <i class="far fa-fw fa-circle text-info"></i>
                                <p>Procedencia</p>
                            </a>
                        </li>
                        @endif
                        @if(Gate::check('haveaccess','tanque'))
                        <li class="nav-item">
                                <a class="nav-link" href="{{route('tanque',$finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-info"></i>
                                    <p>Tanque</p>
                                </a>
                        </li>
                        @endif
                        @if(Gate::check('haveaccess','salaordeno'))
                        <li class="nav-item">
                                <a class="nav-link" href="{{route('salaordeno',$finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-info"></i>
                                    <p>Sala de Ordeño</p>
                                </a>
                        </li>
                        @endif
                        @if(Gate::check('haveaccess','tipoqueso'))
                        <li class="nav-item">
                                <a class="nav-link" href="{{route('tipoqueso',$finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-info"></i>
                                    <p> Tipos de Quesos</p>
                                </a>
                        </li>
                        @endif
                        @if(Gate::check('haveaccess','categoria'))
                        <li class="nav-item">
                                <a class="nav-link" href="{{route('categoria',$finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-info"></i>
                                    <p> Categoría Productos</p>
                                </a>
                        </li>
                        @endif

                        @if(Gate::check('haveaccess','pasto'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('pasto',$finca->id_finca)}}">
                                <!--<i class="fas fa-spa"></i>-->
                                <i class="far fa-fw fa-circle text-info"></i>
                                <p>Pasto</p>
                            </a>
                        </li>
                        @endif

                        @if(Gate::check('haveaccess','potrero'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('potrero',$finca->id_finca)}}">
                                <!--<i class="fas fa-spa"></i>-->
                                <i class="far fa-fw fa-circle text-info"></i>
                                <p>Potrero</p>
                            </a>
                        </li>
                        @endif

                    </ul>
                </li>
                @endif

                @if(Gate::check('haveaccess','ganaderia'))
                <li class="nav-item has-treeview ">
                    <a class="nav-link" href="">
                        <i class="fas fa-fw fa-paw "></i>
                        <p>Ganadería
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @if(Gate::check('haveaccess','ficha'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('ficha',$finca->id_finca)}}">
                                <i class="fas fa-fw fa-arrow-right text-warning"></i>
                                <p>Crear Ficha Ganado</p>
                            </a>
                        </li>
                        @endif
                        @if(Gate::check('haveaccess','lote'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('lote',$finca->id_finca)}}">
                                <i class="fas fa-fw fa-arrow-right text-warning"></i>
                                <p>Lote</p>
                            </a>
                        </li>
                        @endif
                        @if(Gate::check('haveaccess','transferencia'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('transferencia',$finca->id_finca)}}">
                                <i class="fas fa-fw fa-arrow-right text-warning"></i>
                                <p>Transferencia Animal</p>
                            </a>
                        </li>
                        @endif
                        @if(Gate::check('haveaccess','cambio_tipologia'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('cambio_tipologia',$finca->id_finca)}}">
                                <i class="fas fa-fw fa-arrow-right text-warning"></i>
                                <p>Cambio de Tipología</p>
                            </a>
                        </li>
                        @endif
                        @if(Gate::check('haveaccess','salida'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('salida',$finca->id_finca)}}">
                                <i class="fas fa-fw fa-arrow-right text-warning"></i>
                                <p>Salida de Animal</p>
                            </a>
                        </li>
                        @endif
                        @if(Gate::check('haveaccess','peso_ajustado'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('peso_ajustado',$finca->id_finca)}}">
                                <i class="fas fa-fw fa-arrow-right text-warning"></i>
                                <p>Crear Ajuste de Pesos</p>
                            </a>
                        </li>
                        @endif
                        
                        @if(Gate::check('haveaccess','pajuela'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('pajuela', $finca->id_finca)}}">
                                <i class="fas fa-fw fa-arrow-right text-warning"></i>
                                <p>Inventario Pajuela</p>
                            </a>
                        </li>
                        @endif

                        @if(Gate::check('haveaccess','traslado'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('traslado', $finca->id_finca)}}">
                                <i class="fas fa-fw fa-arrow-right text-warning"></i>
                                <p>Traslado Pajuela</p>
                            </a>
                        </li>
                        @endif

                        @if(Gate::check('haveaccess','jornada.destete'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('jornada.destete', $finca->id_finca)}}">
                                <i class="fas fa-fw fa-arrow-right text-warning"></i>
                                <p>Campaña Destete</p>
                            </a>
                        </li>
                        @endif
                        @if(Gate::check('haveaccess','jornada.pesaje'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('jornada.pesaje', $finca->id_finca)}}">
                                <i class="fas fa-fw fa-arrow-right text-warning"></i>
                                <p>Pesaje General</p>
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>
                @endif

                @if(Gate::check('haveaccess','manejo'))
                <li class="nav-item has-treeview ">
                    <a class="nav-link" href="">
                        <i class="fas fa-fw fa-notes-medical"></i> 
                        <p>Plan Sanitario
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @if(Gate::check('haveaccess','vacunacion.index'))
                            <li class="nav-item">
                                <a class="nav-link  " href="{{route('vacunacion.index',$finca->id_finca)}}">
                                    <i class="fas fa-syringe text-info"></i>
                                    <p>Vacunación</p>
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
                @endif

                @if(Gate::check('haveaccess','reproduccion'))
                <li class="nav-item has-treeview ">
                    <a class="nav-link  " href="">
                        <i class="fas fa-fw fa-clone "></i>
                        <p>Reproducción
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @if(Gate::check('haveaccess','temporada.crear'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('temporada_monta', $finca->id_finca) }}">
                                <i class="fas fa-fw fa-calendar text-orange"></i>
                                <p>Campaña Reprod.</p>
                            </a>
                        </li>
                        @endif
                        
                        @if(Gate::check('haveaccess','reproduccion.palpacion'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('jornadapalpaciones', $finca->id_finca) }}">
                                <i class="fas fa-fw fa-mitten text-orange"></i>
                                <p>Jornada Palpación</p>
                            </a>
                        </li>
                        @endif
                        
                    </ul>
                </li>
                @endif

                @if(Gate::check('haveaccess','produccion'))
                    <li class="nav-item has-treeview ">
                        <a class="nav-link  " href="">            
                            <i class="fas fa-fw fa-chart-line"></i>
                            <p>Producción Lactea
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @if(Gate::check('haveaccess','produccion.crear'))
                            <li class="nav-item">
                            <a class="nav-link" href="{{ route('lecherebanho', $finca->id_finca) }}">
                                <i class="fas fa-fw fa-file-signature text-white" ></i>
                                <p>Registro Diario</p>
                            </a>
                            </li>
                            @endif
                            @if(Gate::check('haveaccess','produccion.crear'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('salida_lecherebanho', $finca->id_finca) }}">
                                    <i class="fas fa-fw fa-file-signature text-white" ></i>
                                    <p>Salida Diaria</p>
                                </a>
                            </li>
                            @endif

                            @if(Gate::check('haveaccess','produccion.crear'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('producionporserie', $finca->id_finca) }}">
                                        <!--<i class="fas fa-fw fa-file-signature text-white" ></i>-->
                                        <i class="fas fa-hat-cowboy"></i>
                                        <p>Especifica</p>
                                    </a>
                                </li>
                            @endif
                        
                            @if(Gate::check('haveaccess','produccion.crear'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('ajusteremanente', $finca->id_finca) }}">
                                        <!--<i class="fas fa-fw fa-file-signature text-white" ></i>-->
                                        <i class="fas fa-hat-cowboy"></i>
                                        <p>Ajuste Remanente</p>
                                    </a>
                                </li>
                            @endif

                        </ul>
                    </li>
                @endif

                @if(Gate::check('haveaccess','inventario'))
                <li class="nav-item has-treeview ">
                    <a class="nav-link  " href="">
                        <i class="fas fa-fw fa-box "></i>
                        <p>Inventario
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @if(Gate::check('haveaccess','inventario'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('inventario',$finca->id_finca)}}">
                                <i class="fas fa-fw fa-briefcase text-lime"></i>
                                <p>Trabajo de Campo</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('autoprocess',$finca->id_finca)}}">
                                <i class="fas fa-fw fa-arrow-up text-lime" ></i>
                                <p>Proceso automático</p>
                            </a>
                        </li>
                        @endif
                        @if(Gate::check('haveaccess','casos'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('casos',$finca->id_finca)}}">
                                <i class="fas fa-fw fa-envelope text-lime"></i>
                                <p>Casos Pendientes</p>
                            </a>
                        </li>
                        @endif
                        @if(Gate::check('haveaccess','proveedor.index'))
                        <li class="nav-item">
                            <a class="nav-link" href="/home/sisga-admin/finca/{{$finca->id_finca}}/proveedores">
                                <!--<i class="fas fa-fw fa-syringe text-white"></i>-->
                                <i class="fas fa-fw fa-solid fa-users text-lime"></i>
                                <p>Proveedor</p>
                            </a>
                        </li>
                        @endif
                    </ul>
                    <ul class="nav nav-treeview">
                        @if(Gate::check('haveaccess','producto'))
                        <li class="nav-item">
                            <a class="nav-link" href="">
                                <!--<i class="fas fa-fw fa-briefcase-medical text-lime"></i>-->
                                <i class="fas fa-cubes text-lime"></i>
                                <p>Productos</p>
                                <i class="fas fa-angle-left right"></i>
                            </a>
                        
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{route('productos',$finca->id_finca)}}">
                                        <!--<i class="fas fa-fw fa-syringe text-white"></i>-->
                                        <i class="fas fa-sign-in-alt text-white"></i>
                                        <p>Entrada Productos</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{route('salidaproducto',$finca->id_finca)}}">
                                        <!--<i class="fas fa-fw fa-syringe text-white"></i>-->
                                        <i class="fas fa-sign-out-alt text-white"></i>
                                        <p>Salida Productos</p>
                                    </a>
                                </li>
                                {{-- 
                                <li class="nav-item">
                                    <a class="nav-link" href="">
                                        <!--<i class="fas fa-fw fa-syringe "></i>-->
                                        <i class="fas fa-newspaper text-white"></i>
                                        <p>Cotización</p>
                                    </a>
                                </li>
                                --}}    
                            </ul> 
                        </li>
                        @endif
                    </ul>
                </li>
                @endif

                <!-- Opcion de Operaciones -->
                <li class="nav-item has-treeview ">
                    @if(Gate::check('haveaccess','operation'))
                    <a class="nav-link  " href="">
                        <i class="fas fa-solid fa-fw fa-tractor"></i>
                        <p> Operaciones
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    @endif
                    <ul class="nav nav-treeview">
                        @if(Gate::check('haveaccess','operation.ganaderia'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('rg_operation',$finca->id_finca)}}">
                                <i class="fas fa-solid fa-fw fa-chevron-right text-info"></i>
                                <p>Registro de Peso</p>
                            </a>
                        </li>
                        @endif

                        @if(Gate::check('haveaccess','operation.ganaderia'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('operation_nmuerte',$finca->id_finca)}}">
                                <i class="fas fa-solid fa-fw fa-chevron-right text-info"></i>
                                <p>Notificación de Muerte</p>
                            </a>
                        </li>
                        @endif

                        @if(Gate::check('haveaccess','operation.reproduccion'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('operation_prenez',$finca->id_finca)}}">
                                <i class="fas fa-solid fa-fw fa-chevron-right text-info"></i>
                                <p>Registro de Preñez</p>
                            </a>
                        </li>
                       
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('operation_parto',$finca->id_finca)}}">
                                <i class="fas fa-solid fa-fw fa-chevron-right text-info"></i>
                                <p>Registro de Parto</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('operation_aborto',$finca->id_finca)}}">
                                <i class="fas fa-solid fa-fw fa-chevron-right text-info"></i>
                                <p>Registro de Aborto</p>
                            </a>
                        </li>
                       
                        @endif
                        @if(Gate::check('haveaccess','operation.produccion'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('operation_prodmilk',$finca->id_finca)}}">
                                <i class="fas fa-solid fa-fw fa-chevron-right text-info"></i>
                                <p>Producción Diaria Leche</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{route('operation_outmilk',$finca->id_finca)}}">
                                <i class="fas fa-solid fa-fw fa-chevron-right text-info"></i>
                                <p>Salida Diaria Leche</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('operation_pesajemilk',$finca->id_finca)}}">
                                <i class="fas fa-solid fa-fw fa-chevron-right text-info"></i>
                                <p>Pesaje Específico</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{route('ajuste_operation_prod',$finca->id_finca)}}">
                                <i class="fas fa-solid fa-fw fa-chevron-right text-info"></i>
                                <p>Ajuste Remanente</p>
                            </a>
                        </li>


                        @endif
                    </ul>   
                </li>

                <!-- Registro Publiometrico -->
                 <li class="nav-item has-treeview ">
                    @if(Gate::check('haveaccess','clima'))
                        <a class="nav-link  " href="">
                           
                            <i class="fas fa-cloud-rain"></i>
                            <p> Clima
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                
                    <ul class="nav nav-treeview">
                       
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('rg_publiometrico',$finca->id_finca)}}">
                                <i class="fas fa-solid fa-fw fa-chevron-right text-white"></i>
                                <p>Registro Publiométrico</p>
                            </a>
                        </li>
                       
                    </ul>
                    @endif
                </li>    

                <li class="nav-item has-treeview ">
                    <a class="nav-link  " href="">
                        <i class="fas fa-fw fa-print "></i>
                        <p>Reportes
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview ">
                            <a class="nav-link" href="">
                                <i class="far fa-fw fa-circle text-olive"></i>
                                <p>Ganadería
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('reporte_ficha_ganado', $finca->id_finca) }}">
                                    <i class="far fa-fw fa-circle text-olive"></i>
                                    <p>Ficha del Animal</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('reportes_catalogodeganado', $finca->id_finca) }}">
                                    <i class="far fa-fw fa-circle text-olive"></i>
                                    <p>Catálogo de Ganado</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('reportes_catalogodeganadochip', $finca->id_finca) }}">
                                    <i class="far fa-fw fa-circle text-olive"></i>
                                    <p>Catálogo x Chip</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('reportes_pajuela', $finca->id_finca) }}">
                                    <i class="far fa-fw fa-circle text-olive"></i>
                                    <p>Inventario de Pajuela</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('vistatraslado', $finca->id_finca) }}">
                                    <i class="far fa-fw fa-circle text-olive"></i>
                                    <p>Traslado de Pajuela</p>
                                </a>
                            </li> 
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('vista_entradapajuela', $finca->id_finca) }}">
                                    <i class="far fa-fw fa-circle text-olive"></i>
                                    <p>Entrada de Pajuela</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('vista_salidapajuela', $finca->id_finca) }}">
                                    <i class="far fa-fw fa-circle text-olive"></i>
                                    <p>Salida de Pajuela</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('reportes_animales_insemina', $finca->id_finca) }}">
                                    <i class="far fa-fw fa-circle text-olive"></i>
                                    <p>Animales Inseminación</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('reportes_histsalida', $finca->id_finca) }}">
                                    <i class="far fa-fw fa-circle text-olive"></i>
                                    <p>Salida de Animal (es)</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route ('reportes_transferencia', $finca->id_finca) }}">
                                    <i class="far fa-fw fa-circle text-olive"></i>
                                    <p>Transferencias</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('vista_reporteseriesdestetar', $finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-olive"></i>
                                    <p>Series a Destetar</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('vistapesos', $finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-olive"></i>
                                    <p>Registros de Pesos</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('reportes_pesoajustado', $finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-olive"></i>
                                    <p>Analítico de Pesos</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('vistadetallepesos', $finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-olive"></i>
                                    <p>Detalle de Pesos</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('vista_inv_animales', $finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-olive"></i>
                                    <p>Inv. de Ganado</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('vista_report_pedigree', $finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-olive"></i>
                                    <p>Pedigree del Animal</p>
                                </a>
                            </li>
                            </ul>
                        </li>
                        <li class="nav-item has-treeview ">
                            <a class="nav-link" href="">
                                <i class="far fa-fw fa-circle text-purple"></i>
                                <p>Reproducción
                                    <i class="fas fa-angle-left right"></i>
                                    </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('vistamanejovientre', $finca->id_finca)}}">
                                        <i class="far fa-fw fa-circle text-purple"></i>
                                        <p>Manejo de Vientres</p>
                                    </a>
                                </li>
                                
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('vista_reportecelo', $finca->id_finca)}}">
                                        <i class="far fa-fw fa-circle text-purple"></i>
                                        <p>Registros de Celos</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('vista_reporteservicios', $finca->id_finca)}}">
                                        <i class="far fa-fw fa-circle text-purple"></i>
                                        <p>Servicios Registrados</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('vista_reportepartos', $finca->id_finca)}}">
                                        <i class="far fa-fw fa-circle text-purple"></i>
                                        <p>Partos Registrados</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('vista_nacimuertos', $finca->id_finca)}}">
                                        <i class="far fa-fw fa-circle text-purple"></i>
                                        <p>Nac. Muertos</p>
                                    </a>
                                </li>
                                 <li class="nav-item">
                                    <a class="nav-link" href="{{ route('vista_estadistica', $finca->id_finca)}}">
                                        <i class="far fa-fw fa-circle text-purple"></i>
                                        <p>Estadística Nacimientos</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('vista_reporteabortos', $finca->id_finca)}}">
                                        <i class="far fa-fw fa-circle text-purple"></i>
                                        <p>Abortos Registrados</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{route('vista_reportepartosnc',$finca->id_finca)}}">
                                        <i class="far fa-fw fa-circle text-purple"></i>
                                        <p>Gestación No Culminada</p>
                                    </a>
                                </li>
                                
                                <li class="nav-item">
                                    <a class="nav-link" href="{{route('vista_proximaspalpar',$finca->id_finca)}}">
                                        <i class="far fa-fw fa-circle text-purple"></i>
                                        <p>Registro de Palpación</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{route('vista_reporteproximasparir',$finca->id_finca)}}">
                                        <i class="far fa-fw fa-circle text-purple"></i>
                                        <p>Series Próx a Parir</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{route('reporte_preservidas',$finca->id_finca)}}">
                                        <i class="far fa-fw fa-circle text-purple"></i>
                                        <p>Vientres Pre-Servidas</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{route('habilidad_materna_monta',$finca->id_finca)}}">
                                        <i class="far fa-fw fa-circle text-purple"></i>
                                        <p>Habilidad Materna</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="{{route('vista_temporada_reproductiva',$finca->id_finca)}}">
                                        <i class="far fa-fw fa-circle text-purple"></i>
                                        <p>Temporada Monta</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview ">
                            <a class="nav-link" href="">
                                <i class="far fa-fw fa-circle text-white"></i>
                                <p>Producción Lactea
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                        <ul class="nav nav-treeview">
                            
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('reporte_entrada_produccion', $finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-white"></i>
                                    <p>Registro Diario</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('reporte_salida_produccion', $finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-white"></i>
                                    <p>Salida Diaria</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('reporte_produccion', $finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-white"></i>
                                    <p>Analítico Lactancia</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('reporte_pesaje_lactancia', $finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-white"></i>
                                    <p>Lactancia Específica</p>
                                </a>
                            </li>
                            
                             <li class="nav-item">
                                <a class="nav-link" href="{{ route('reporte_produccion_potrero', $finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-white"></i>
                                    <p>Producción por Potrero</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{route('reporte_rebano_produccion',$finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-white"></i>
                                    <p>Lactancia Rebaño</p>
                                </a>
                            </li>

                             <li class="nav-item">
                                <a class="nav-link" href="{{route('reporte_analitico_produccion',$finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-white"></i>
                                    <p>Ranking Producción</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{route('reporte_proxima_secar',$finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-white"></i>
                                    <p>Próximas a Secar</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{route('reporte_historial_secado',$finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-white"></i>
                                    <p>Historial Secado</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{route('vista_report_ajuste',$finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-white"></i>
                                    <p>Ajuste Remanente</p>
                                </a>
                            </li>
                        </ul>
                    </ul>

                    <ul class="nav nav-treeview">
                        <li class="nav-item has-treeview ">
                            <a class="nav-link" href="">
                                <i class="far fa-fw fa-circle text-lime"></i>
                                <p>Inventario
                                    <i class="fas fa-angle-left right"></i>
                                </p>
                            </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('vista_report_tc', $finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-lime"></i>
                                    <p>Trabajo de Campo</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{route('vistacasospendientes',$finca->id_finca)}}">
                                    <i class="far fa-fw fa-circle text-lime"></i>
                                    <p>Casos Pendientes</p>
                                </a>
                            </li>
                        </ul>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('vista_report_indicadores', $finca->id_finca)}}">
                                <i class="far fa-fw fa-circle text-orange"></i>
                                <p>Ind. Productivos</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('personreport', $finca->id_finca)}}">
                                <i class="far fa-fw fa-circle text-teal"></i>
                                <p>Personalizados</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('vista_report_publi', $finca->id_finca)}}">
                                <i class="far fa-fw fa-circle text-white"></i>
                                <p>Publiométrico</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-header ">
                    RECURSOS
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{route ('blocknotas', $finca->id_finca)}}">
                        <i class="fas fa-fw fa-clipboard text-white"></i>
                        <p>Block de Notas</p>
                    </a>
                </li>

                @if(Gate::check('haveaccess','diario'))
                <li class="nav-item">
                    <a class="nav-link" href="{{route ('diario', $finca->id_finca)}}">
                        <i class="fas fa-fw fa-clipboard text-white"></i>
                        <p>Diario</p>
                    </a>
                </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link" href="https://docs.google.com/document/d/1KQ9p4qymjDn6XoRM7GVbhLs1nH395BLZkF9iUlfHZEY/export?format=pdf">
                        <!--<i class="fas fa-fw fa-clipboard text-white"></i>-->
                        <i class=" fas fa-fw fa-question text-white"></i>
                        <p>Guía de Usuario</p>
                    </a>
                </li>
        
    </ul>
</nav>
</div>

</aside>
