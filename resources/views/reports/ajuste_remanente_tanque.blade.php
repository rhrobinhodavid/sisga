@extends('layouts.layouts')

@section('title', 'SISGA | Ajuste Remanente Tanque')

@section('content')

<!--CABECERA DEL REPORTE -->
<div>
    <table class="table">

        <thead> 
            @if($formato=="html" or $formato=="Pdf")
            <tr>
                   <th rowspan="2" style="text-align: left; font-size: 20px; width:8%; border: none; background-color: #fff;">
                   
                        <img class="card-img-top logo" src="{{$logoFinca}}" alt="Logo de la Finca" width="110" height="50">
                   </th>
                   <th style="text-align: left; font-size: 18px; padding-left: 15px; vertical-align: bottom; border: none;  background-color: #fff;">
                      {{$finca->nombre}}
                   </th>

                   <th style="text-align: center; font-size: 20px; width:25%; border: none;  background-color: #fff;">
                        <img class="card-img-top logo1" src="{{$logoSistema}}" width="90" height="50">
                   </th>     
            </tr> 
            <tr>
               <th style="text-align:left; font-size: 15px; padding-left: 15px; border: none;  background-color: #fff;"> 
                    Reporte: Ajuste Remanente Tanque
                </th>
                <th style="text-align:center; border: none;  background-color: #fff;"> 
                    SISGA
                </th>  
            </tr>
            @else 
            <tr></tr>
            <tr></tr>
            <tr></tr>
            <tr></tr> 
            <tr>
               <th style="text-align: left; font-size: 15px; padding-left: 15px; vertical-align: middle; border: none;   background-color: #fff;">
                  {{$finca->nombre}}
               </th>

               <th style="text-align: center; font-size: 20px; border: none;  background-color: #fff;">
                   
               </th>     
            </tr> 
            <tr>
               <th colspan="13" style="text-align:left; font-size: 15px; padding-left: 15px; border: none;  background-color: #fff;"> 
                    Reporte: Ajuste Remanente Tanque
                </th>
                <th style="text-align:center; font-weight: 600; border: none;  background-color: #fff;"> 
                    SISGA
                </th>  
            </tr>
            @endif
            
            <tr>
                <th style="text-align:left; border: none;  background-color: #fff;">
                    Reporte Filtrado por: 
                </th>
                <th style="text-align:left; border: none;  background-color: #fff;">
                    @if(!is_null($r_tanque))
                        Tanque: {{$r_tanque}}
                    @endif
                   
                    @if(!is_null($r_fadesde) || !is_null($r_fahasta) )
                         Fecha: Desde {{\Carbon\Carbon::parse($r_fadesde )->format('d-m-Y')}} Hasta {{\Carbon\Carbon::parse($r_fahasta )->format('d-m-Y')}} 
                    @endif 
                </th>
                <th style="text-align:center; padding-left: 5px; border: none;  background-color: #fff;"> 
                   Fecha de Reporte: {{\Carbon\Carbon::parse($fechadereporte)->format('d-m-Y, h:m:s')}}
                </th>
            </tr>
            <tr>
                <th style="text-align:left; border: none;  background-color: #fff;">
                    Ordenado por: 
                </th>
                <th colspan="2" style="text-align:left; border: none;  background-color: #fff;">

                    @if($r_orden=="sg_resumen_salida_leches.fecha")
                       Fecha
                    @endif

                </th>
                
            </tr>
            <tr>
                <th colspan="2" style="text-align:left; border: none;  background-color: #fff;">
                    De forma
                    @if($r_ordertype=="DESC")
                        Descendente
                    @endif
                    @if($r_ordertype=="ASC")
                        Ascendente
                    @endif
                </th>
            </tr>
          
        </thead>
     
    </table>        
</div>
<!--FIN DE CABECERA DEL REPORTE -->
<br>

{{-- Tabla de Registro --}}

<div class="row">
    <div class="col">
        <table class="table table-bordered table-body">
            <tbody>
                 <tr>
                    <th colspan="7" style="background-color: #868585;text-align:center;">AJUSTE DE REMANENTES </th>
                </tr>
            </tbody>
        </table>
         @foreach($salidasDifManejo as $key => $salida)
            <table class="table table-bordered table-body">
               
                <tbody>
                    <tr>
                        <th> {{$key}}</th> 
                    </tr>
                    <tr>
                        <th>#</th>
                        <th>FECHA AJUSTE</th>
                        <th>CANT. DISPONIBLE SALIDA</th>
                        <th>CANT. ENTREGADA</th>
                        <th>DIF. MANEJO</th>
                        <th>AJUSTE</th>
                        <th>OBSERVACIÓN</th> 
                    </tr>                    
                    @foreach($salida as $inf)
                        @foreach($ajusteReman as $ajuste)
                            @if($ajuste->fecha >= $inf->fecha)
                                <tr>
                                    <th>{{$loop->iteration}}</th>
                                    <th>{{\Carbon\Carbon::parse($ajuste->fecha)->format('d-m-Y')}}</th>
                                    <th>{{$inf->cant_salida}}</th>
                                    <th>{{$inf->cant_entregada}}</th>
                                    <th>{{$inf->difmanejo}}</th>
                                    <th>{{$ajuste->cant_ajustada}}</th>
                                    <th>{{$ajuste->observ}}</th> 
                                </tr>
                            @endif
                        @endforeach
                    @endforeach                
                </tbody>
            </table>

            
        @endforeach

    </div>
</div>
{{-- End Tabla--}}

<br>


{{-- End Tabla Leyenda--}}
<div class="row">
    <div class="resumen-data">
        <label class="content-resumen-data">Cant. de Registros: {{$cantregistro}} </label>
        <br>
    </div>
</div>


@stop
