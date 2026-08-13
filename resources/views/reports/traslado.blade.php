@extends('layouts.layouts')

@section('title', 'SISGA | Traslado de Pajuela')

@section('content')

<!--CABECERA DEL REPORTE --> 
<div>
    <table class="table">
        <thead> 
            @if($formato=="html" or $formato=="Pdf")
            <tr>
                   <th rowspan="2" style="text-align: left; font-size: 10px; width:8%; border: none; background-color:#fff;">
                    
                        <img class="card-img-top logo" src="{{$logoFinca}}" alt="Logo de la Finca" width="110" height="50">
                       
                   </th>
                   <th style="text-align: left; font-size: 18px; padding-left: 13px; vertical-align: bottom; border: none; background-color: #fff;">
                      {{$finca->nombre}}
                   </th>
                   <th style="text-align: center; font-size: 20px; width:25%; border: none; background-color: #fff;">
                        
                        <img class="card-img-top logo1" src="{{$logoSistema}}" alt="SISGA" width="90" height="50">
                    
                   </th>     
            </tr> 
            <tr>
               <th style="text-align:left; font-size: 15px; padding-left: 13px; border: none; background-color: #fff;"> 
                    Reporte: Traslado de Pajuela
                </th>
                <th style="text-align:center; border: none; background-color: #fff;"> 
                    SISGA
                </th>  
            </tr>
            @else 
            <tr></tr>
            <tr></tr>
            <tr></tr>
            <tr></tr> 
            <tr>
                <th style="text-align: left; font-size: 15px; padding-left: 15px; vertical-align: middle; border: none; ">
                  {{$finca->nombre}}
                </th>

                <th style="text-align: center; font-size: 20px; border: none;">
                   
                </th>     
            </tr> 
            <tr>
               <th colspan="13" style="text-align:left; font-size: 15px; padding-left: 15px; border: none;"> 
                    Reporte: Traslado de pajuela
                </th>
                <th style="text-align:center; font-weight: 600; border: none;"> 
                    SISGA
                </th>  
            </tr>
            @endif
            
            <tr>
                    <th style="text-align:left; border: none; background-color: #fff;">
                        Reporte Filtrado por: 
                    </th>
                    <th style="text-align:left; border: none; background-color: #fff;">
                        @if(!is_null($r_serie))
                            Código de Pajuela: {{$r_serie}} 
                        @endif 
                        @if(!is_null($r_fadesde))
                            Desde: {{\Carbon\Carbon::parse($r_fadesde )->format('d-m-Y')}} 
                        @endif 

                        @if(!is_null($r_fahasta))
                            Hasta: {{\Carbon\Carbon::parse($r_fadesde )->format('d-m-Y')}} 
                        @endif
                        @if(!is_null($r_destino))
                            Destino: {{$r_destino}} 
                        @endif
                        @if(!is_null($r_obser))
                            Observación: {{$r_obser}} 
                        @endif
                    </th>
                    <th style="text-align:center; padding-left: 5px; border: none; background-color: #fff;" > 
                       Fecha de Reporte: {{\Carbon\Carbon::parse($fechadereporte )->format('d-m-Y, h:m:s')}}
                    </th>
            </tr>
            <tr>
                    <th style="text-align:left; border: none; background-color: #fff;">
                        Ordenado por: 
                    </th>
                     <th colspan="2" style="text-align:left; border: none; background-color: #fff;">
                        @if($r_orden=="serie")
                           Serie
                        @endif
                        @if($r_orden=="fechs")
                            Fecha de Traslado
                        @endif 
                        @if($r_orden=="cant")
                            Cantidad
                        @endif 
                        @if($r_orden=="destino")
                            Destino
                        @endif 

                        de Forma
                        @if($r_ordertype=="ASC")
                            Ascendente
                        @endif 

                        @if($r_ordertype=="DESC")
                            Descendente
                        @endif 
                    </th>
            </tr>
        </thead>
    </table>

</div>
<!--FIN DE CABECERA DEL REPORTE -->
<div>
        <table class="table table-bordered table-body">
            <thead>  
                <tr>
                   <th style="width: 3%; background-color:#9b9b9b;">
                      # 
                   </th>
                   <th style="width: 10%;background-color:#9b9b9b;">
                      SERIE
                   </th>
                   <th style="width: 5%; background-color:#9b9b9b;">
                      CANT
                   </th>
                   <th style="width: 8%; background-color:#9b9b9b;">
                      F. TRASLADO
                   </th>
                   <th style="width: 15%;background-color:#9b9b9b;">
                      DESTINO
                   </th>
                   <th style="width: 15%; background-color:#9b9b9b;">
                      OBSERVACIÓN
                   </th>
                </tr>
            </thead>    
        </table>
    </div>

<div>
    <table class="table table-bordered">
        <thead>  
       
        </thead>
            <tbody>
                @foreach($histSalidaPajuela as $salida)
                <tr>
                     <td style="text-align:center; width:3%"> 
                       {{$loop->iteration}}  
                    </td>
                    <td style="text-align:center; width:10%"> 
                        {{$salida->serie}}
                    </td>
                    <td style="text-align:center; width: 4%;">
                        {{$salida->cant}}
                    </td>
                    <td style="text-align:center; width: 8%;">
                        @if(!is_null($salida->fechs))
                            {{\Carbon\Carbon::parse($salida->fechs)->format('d-m-Y')}}
                        @endif
                    </td>
                    
                    <td style="text-align:center; width: 15%;">
                        {{$salida->destino}}
                    </td>
                    <td style="padding-left: 10px; width: 15%;">    
                        {{$salida->obser}}
                    </td>
                    
                </tr>  
              @endforeach                                        
            </tbody>
    </table>
</div> 

<div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th colspan="2" style="background-color:#9b9b9b; text-align: center;">
                            RESUMEN
                        </th>
                    </tr>
                    <tr>
                        <th style="background-color:#9b9b9b; text-align: center;">
                            PAJUELA
                        </th>
                        <th style="background-color:#9b9b9b; text-align: center;">
                            CANT
                        </th>
                    </tr>
                </thead>
                <tbody> 
                    @foreach($sumTotPaju as $value )
                    <tr>
                        <th style="background-color:#fff; text-align: center;">
                            {{$value->serie}}
                        </th>
                        <th style="background-color:#fff; text-align: center;">
                            {{$value->totalPajuela}}
                        </th>
                    </tr>
                    @endforeach
                    <tr>
                        <th style="background-color:#9b9b9b; text-align: center;">
                            TOTAL TRASLADO
                        </th>
                        <th style="background-color:#FFF; text-align: center;">
                            {{$sumTotPaju->sum('totalPajuela')}} 
                        </th>
                    </tr>
                </tbody>

            </table>
        </div>

    </div>
    <br>
     <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
         
                <tbody> 
                 
                    <tr>
                        <th style="background-color:#9b9b9b; text-align: center;">
                            TOTAL REGISTROS
                        </th>
                        <th style="background-color:#FFF; text-align: center;">
                            {{$cantregistro}} 
                        </th>
                    </tr>
                </tbody>

            </table>
        </div>

    </div>
@stop
