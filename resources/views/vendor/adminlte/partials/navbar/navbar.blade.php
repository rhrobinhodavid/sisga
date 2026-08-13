<nav class="main-header navbar
    {{ config('adminlte.classes_topnav_nav', 'navbar-expand') }}
    {{ config('adminlte.classes_topnav', 'navbar-white navbar-light') }}">

    {{-- Navbar left links --}}
    <ul class="navbar-nav">
        {{-- Left sidebar toggler link --}}
        @include('adminlte::partials.navbar.menu-item-left-sidebar-toggler')

        {{-- Configured left links --}}

        <li class="my-2 ml-2"> 
           <span> Finca: {{$finca->nombre}} </span>
        </li>
        @each('adminlte::partials.navbar.menu-item', $adminlte->menu('navbar-left'), 'item')

        {{-- Custom left links --}}
        @yield('content_top_nav_left')
    </ul>

    {{-- Navbar right links --}}
    <ul class="navbar-nav ml-auto">
        {{-- Custom right links --}}
        @yield('content_top_nav_right')

        {{-- Configured right links --}}
        <!--
        @each('adminlte::partials.navbar.menu-item', $adminlte->menu('navbar-right'), 'item')
        -->

       
        @if(auth()->check())
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
              <i class="far fa-bell"></i>
                @if(count(auth()->user()->unreadNotifications))
                    <span class="badge badge-warning navbar-badge">
                        {{count(auth()->user()->unreadNotifications)}}    
                    </span>
                @endif
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                @if( count(auth()->user()->unreadNotifications)>1 )
                    <span class="dropdown-item dropdown-header">
                        {{count(auth()->user()->unreadNotifications)}} Notificaciones
                    </span>
                @else
                    <span class="dropdown-item dropdown-header" style="text-align: center;">
                        {{count(auth()->user()->unreadNotifications)}} Notificación
                    </span>
                @endif
                
                @if(auth()->user()->unreadNotifications)
                
                    {{--Block Nota Notifications--}}
                  
                        @foreach(auth()->user()->unreadNotifications->countBy('type') as $key => $value )
                            @if($key=="App\Notifications\BlockItemNotification")
                            <div class="dropdown-divider"></div>
                                <a href="{{route('verblocknotas',$finca->id_finca)}}" class="dropdown-item" >
                                    <i class="fas fa-edit mr-2"></i> {{$value}} Notas Pend.
                                    <span class="float-right text-muted text-sm">
                                        {{$tiempoB=null}}
                                        @foreach(auth()->user()->unreadNotifications as $notifications)
                                            @if(($notifications->type=="App\Notifications\BlockItemNotification") && $notifications->count()>0) 
                                                @php
                                                    $tiempoB = $notifications->created_at->longAbsoluteDiffForHumans(); 
                                                @endphp
                                            @endif
                                        @endforeach
                                        @if(!is_null($tiempoB))
                                            {{$tiempoB}}
                                        @endif
                                    </span>        
                                </a>
                            @endif
                        @endforeach
                        
                    
                    {{--Pesos Notifications--}}
                   
                        @foreach(auth()->user()->unreadNotifications->countBy('type') as $key => $value )
                            @if($key=="App\Notifications\OperationNotification")
                                <div class="dropdown-divider"></div>
                                <a href="{{route('rg_operation',$finca->id_finca)}}" class="dropdown-item" >
                                    <i class="fas fa-solid fa-weight-hanging mr-2"></i>{{$value}} Reg. Pesos Pend.
                                    <span class="float-right text-muted text-sm">
                                        @foreach(auth()->user()->unreadNotifications as $notifications)
                                            {{$tiempoPe=null}}
                                            @if(($notifications->type=="App\Notifications\OperationNotification") && $notifications->count()>0) 
                                                @php
                                                    $tiempoPe = $notifications->created_at->longAbsoluteDiffForHumans(); 
                                                @endphp
                                            @endif
                                        @endforeach
                                        @if(!is_null($tiempoPe))
                                            {{$tiempoPe}}
                                        @endif
                                    </span>
                                </a>
                            @endif
                        @endforeach
                        
                
                    {{--Preneces Notifications--}}
                   
                        @foreach(auth()->user()->unreadNotifications->countBy('type') as $key => $value )
                            @if($key=="App\Notifications\OperationPrenez")
                                <div class="dropdown-divider"></div>
                                <a href="{{route('operation_prenez',$finca->id_finca)}}" class="dropdown-item">
                                    <i class="fas fa-solid fa-stethoscope mr-2"></i>{{$value}} Reg. Preñez Pend.
                                    <span class="float-right text-muted text-sm">
                                        {{$tiempoPre=null}}
                                        @foreach(auth()->user()->unreadNotifications as $notifications)
                                            @if(($notifications->type=="App\Notifications\OperationPrenez") && $notifications->count()>0)
                                                @php
                                                    $tiempoPre = $notifications->created_at->longAbsoluteDiffForHumans(); 
                                                @endphp
                                            @endif
                                        @endforeach
                                        @if(!is_null($tiempoPre))
                                            {{$tiempoPre}}
                                        @endif
                                    </span>
                                </a> 
                            @endif
                        @endforeach
                        

                    {{--Parto Notifications--}}
                   
                        @foreach(auth()->user()->unreadNotifications->countBy('type') as $key => $value )
                            @if($key=="App\Notifications\OperationParto")
                                <div class="dropdown-divider"></div>
                                <a href="{{route('operation_parto',$finca->id_finca)}}" class="dropdown-item">
                                    <i class="fas fa-solid fa-hat-cowboy-side mr-2"></i>{{$value}} Reg. Partos Pend.
                                    <span class="float-right text-muted text-sm">
                                        {{$tiempoPa=null}}
                                        @foreach(auth()->user()->unreadNotifications as $notifications)
                                            @if(($notifications->type=="App\Notifications\OperationParto") && $notifications->count()>0) 
                                                @php
                                                    $tiempoPa = $notifications->created_at->longAbsoluteDiffForHumans(); 
                                                @endphp
                                            @endif
                                        @endforeach
                                        @if(!is_null($tiempoPa))
                                            {{$tiempoPa}}
                                        @endif
                                    </span>
                                </a> 
                            @endif
                        @endforeach
                       
                   
                    {{--Aborto Notifications--}}
                    
                        @foreach(auth()->user()->unreadNotifications->countBy('type') as $key => $value )
                            @if($key=="App\Notifications\OperationAborto")
                                <div class="dropdown-divider"></div>
                                <a href="{{route('operation_aborto',$finca->id_finca)}}" class="dropdown-item">
                                    <i class="fas far fa-frown mr-2"></i>{{$value}} Reg. Abortos Pend.
                                    <span class="float-right text-muted text-sm">
                                        {{$tiempoA=null}}
                                        @foreach(auth()->user()->unreadNotifications as $notifications)
                                            @if(($notifications->type=="App\Notifications\OperationAborto") && $notifications->count()>0)
                                                @php
                                                    $tiempoA = $notifications->created_at->longAbsoluteDiffForHumans(); 
                                                @endphp
                                            @endif
                                        @endforeach
                                        @if(!is_null($tiempoA))
                                            {{$tiempoA}}
                                        @endif
                                    </span>
                                </a>       
                            @endif
                        @endforeach
                        
                    {{--Muerte Notifications--}}
                   
                        @foreach(auth()->user()->unreadNotifications->countBy('type') as $key => $value )
                            @if($key=="App\Notifications\OperationMuerte")
                                <div class="dropdown-divider"></div>
                                <a href="{{route('operation_nmuerte',$finca->id_finca)}}" class="dropdown-item">
                                    <i class="fas fa-solid fa-skull mr-2"></i>{{$value}} Reg. Salida Pend.
                                    <span class="float-right text-muted text-sm">
                                        {{$tiempoM=null}}
                                        @foreach(auth()->user()->unreadNotifications as $notifications)
                                            @if(($notifications->type=="App\Notifications\OperationMuerte") && $notifications->count()>0)
                                                @php
                                                    $tiempoM = $notifications->created_at->longAbsoluteDiffForHumans(); 
                                                @endphp
                                            @endif
                                        @endforeach
                                        @if(!is_null($tiempoM))
                                            {{$tiempoM}}
                                        @endif
                                    </span>
                                </a>     
                            @endif
                        @endforeach

                    {{--Registro Diario de Leche--}}
                   
                        @foreach(auth()->user()->unreadNotifications->countBy('type') as $key => $value )
                            @if($key=="App\Notifications\OperationMilk")
                                <div class="dropdown-divider"></div>
                                <a href="{{route('operation_prodmilk',$finca->id_finca)}}" class="dropdown-item">
                                   <i class="fas fa-keyboard mr-2"></i>{{$value}} Reg. Leche Pend.
                                    <span class="float-right text-muted text-sm">
                                        {{$tiempoDi=null}}
                                        @foreach(auth()->user()->unreadNotifications as $notifications)
                                            @if(($notifications->type=="App\Notifications\OperationMilk") && $notifications->count()>0)
                                                @php
                                                    $tiempoDi = $notifications->created_at->longAbsoluteDiffForHumans(); 
                                                @endphp
                                            @endif
                                        @endforeach
                                        @if(!is_null($tiempoDi))
                                            {{$tiempoDi}}
                                        @endif
                                    </span>
                                </a>     
                            @endif
                        @endforeach


                    {{--Registro Salida de Leche--}}
                   
                        @foreach(auth()->user()->unreadNotifications->countBy('type') as $key => $value )
                            @if($key=="App\Notifications\OperationOutMilk")
                                <div class="dropdown-divider"></div>
                                <a href="{{route('operation_outmilk',$finca->id_finca)}}" class="dropdown-item">
                                    <i class="fas fa-external-link-alt mr-2"></i>{{$value}} Reg. Salida Pend.
                                    <span class="float-right text-muted text-sm">
                                        {{$tiempoSa=null}}
                                        @foreach(auth()->user()->unreadNotifications as $notifications)
                                            @if(($notifications->type=="App\Notifications\OperationOutMilk") && $notifications->count()>0)
                                                @php
                                                    $tiempoSa = $notifications->created_at->longAbsoluteDiffForHumans(); 
                                                @endphp
                                            @endif
                                        @endforeach
                                        @if(!is_null($tiempoSa))
                                            {{$tiempoSa}}
                                        @endif
                                    </span>
                                </a>     
                            @endif
                        @endforeach
                            
                    {{--Registro Pesaje especifico--}}

                        @foreach(auth()->user()->unreadNotifications->countBy('type') as $key => $value )
                            @if($key=="App\Notifications\OperationPesajeMilk")
                            <div class="dropdown-divider"></div>
                                <a href="{{route('operation_pesajemilk',$finca->id_finca)}}" class="dropdown-item" >
                                    <i class="fas fa-edit mr-2"></i> {{$value}} Reg. Pesaje Pend.
                                    <span class="float-right text-muted text-sm">
                                        {{$tiempoEs=null}}
                                        @foreach(auth()->user()->unreadNotifications as $notifications)
                                            @if(($notifications->type=="App\Notifications\OperationPesajeMilk") && $notifications->count()>0) 
                                                @php
                                                    $tiempoEs = $notifications->created_at->longAbsoluteDiffForHumans(); 
                                                @endphp
                                            @endif
                                        @endforeach
                                        @if(!is_null($tiempoEs))
                                            {{$tiempoEs}}
                                        @endif
                                    </span>        
                                </a>
                            @endif
                        @endforeach

                    {{--Registro Ajustes de Remanente--}}

                        @foreach(auth()->user()->unreadNotifications->countBy('type') as $key => $value )
                            @if($key=="App\Notifications\AjusteRemanenteOperation")
                            <div class="dropdown-divider"></div>
                                <a href="{{route('ajuste_operation_prod',$finca->id_finca)}}" class="dropdown-item" >
                                    <i class="fas fa-edit mr-2"></i> {{$value}} Ajst. Tanque Pend.
                                    <span class="float-right text-muted text-sm">
                                        {{$tiempoEs=null}}
                                        @foreach(auth()->user()->unreadNotifications as $notifications)
                                            @if(($notifications->type=="App\Notifications\AjusteRemanenteOperation") && $notifications->count()>0) 
                                                @php
                                                    $tiempoEs = $notifications->created_at->longAbsoluteDiffForHumans(); 
                                                @endphp
                                            @endif
                                        @endforeach
                                        @if(!is_null($tiempoEs))
                                            {{$tiempoEs}}
                                        @endif
                                    </span>        
                                </a>
                            @endif
                        @endforeach    

                
                    {{-- Tiempo de Gestacion Excedido --}}
                   
                        @foreach(auth()->user()->unreadNotifications->countBy('type') as $key => $value )
                            @if($key=="App\Notifications\AvisoPrenezNotification")
                                <div class="dropdown-divider"></div>
                                <a href="{{route('view_notificaciones_prenez',$finca->id_finca)}}" class="dropdown-item">
                                    <i class="fas fa-solid fa-stethoscope mr-2"></i>{{$value}} PÑ. Pasado de Fecha
                                    <span class="float-right text-muted text-sm">
                                        {{$tiempoPre=null}}
                                        @foreach(auth()->user()->unreadNotifications as $notifications)
                                            @if(($notifications->type=="App\Notifications\AvisoPrenezNotification") && $notifications->count()>0)
                                                @php
                                                    $tiempoPre = $notifications->created_at->longAbsoluteDiffForHumans(); 
                                                @endphp
                                            @endif
                                        @endforeach
                                        @if(!is_null($tiempoPre))
                                            {{$tiempoPre}}
                                        @endif
                                    </span>
                                </a> 
                            @endif
                        @endforeach    
                @endif  
                        
            <!--
              <div class="dropdown-divider"></div>
              <a href="#" class="dropdown-item">
                <i class="fas fa-users mr-2"></i> 8 friend requests
                <span class="float-right text-muted text-sm">12 hours</span>
              </a>
            -->
           

              <div class="dropdown-divider"></div>
              <a href="{{route('markAsRead')}}" class="dropdown-item dropdown-footer" style="text-align:center; font-weight: 600;">Marcar como leídas</a>
            </div>
        </li>
        @endif


        {{-- User menu link --}}
        @if(Auth::user())
            @if(config('adminlte.usermenu_enabled'))
                @include('adminlte::partials.navbar.menu-item-dropdown-user-menu')
            @else
                @include('adminlte::partials.navbar.menu-item-logout-link')
            @endif
        @endif

        {{-- Right sidebar toggler link --}}
        @if(config('adminlte.right_sidebar'))
            @include('adminlte::partials.navbar.menu-item-right-sidebar-toggler')
        @endif
    </ul>

</nav>
