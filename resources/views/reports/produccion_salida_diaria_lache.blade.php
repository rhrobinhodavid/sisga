@extends('layouts.layouts')

@section('title', 'SISGA | Reporte Salida Diaria de Leche')

@section('content')
<div>
   
<!--CABECERA DEL REPORTE -->
<div>
    <table class="table">

        <thead> 
            @if($formato=="html" or $formato=="Pdf")
            <tr>
                   <th rowspan="2" style="text-align: left; font-size: 20px; width:8%; border: none; background-color:#fff;">
                        <!--<img class="card-img-top logo" src="{{asset($finca->url_logo) }}">-->
                        <img class="card-img-top logo" src="{{asset($logoFinca)}}">
                   </th>
                   <th style="text-align: left; font-size: 18px; padding-left: 15px; vertical-align: bottom; border: none; background-color:#fff;">
                      {{$finca->nombre}}
                   </th>

                   <th style="text-align: center; font-size: 20px; width:25%; border: none; background-color:#fff;">
                        <img class="card-img-top logo1" src="{{asset($logoSistema) }}">
                   </th>     
            </tr> 
            <tr>
               <th style="text-align:left; font-size: 15px; padding-left: 15px; border: none; background-color:#fff;"> 
                    Reporte: Salida Diaria de Leche
                </th>
                <th style="text-align:center; border: none;"> 
                    SISGA
                </th>  
            </tr>
            @else 
            <tr></tr>
            <tr></tr>
            <tr></tr>
            <tr></tr> 
            <tr>
               <th style="text-align: left; font-size: 15px; padding-left: 15px; vertical-align: middle; border: none; background-color:#fff; ">
                  {{$finca->nombre}}
               </th>

               <th style="text-align: center; font-size: 20px; border: none; background-color:#fff;">
                   
               </th>     
            </tr> 
            <tr>
               <th colspan="13" style="text-align:left; font-size: 15px; padding-left: 15px; border: none; background-color:#fff;"> 
                    Reporte: Salida Diaria de Leche 
                </th>
                <th style="text-align:center; font-weight: 600; border: none; background-color:#fff;"> 
                    SISGA
                </th>  
            </tr>
            @endif
            
            <tr>
                <th style="text-align:left; border: none; background-color:#fff;">
                    Reporte Filtrado por: 
                </th>
                <th style="text-align:left; border: none; background-color:#fff;">
                    @if(!is_null($r_tanque))
                        Tanque: {{$r_tanque}}
                    @endif

                    @if(!is_null($r_resp))
                        Responsable: {{$r_resp}}
                    @endif

                    @if(!is_null($r_caso))
                        Caso: {{$r_caso}}
                    @endif

                    @if(!is_null($r_destino))
                        Destino: {{$r_destino}}
                    @endif

                    @if(!is_null($r_obser))
                        Observación: {{$r_obser}}
                    @endif
                    
                    @if(!is_null($r_fadesde) || !is_null($r_fahasta) )
                         Fecha de Registro: Desde {{\Carbon\Carbon::parse($r_fadesde )->format('d-m-Y')}} Hasta {{\Carbon\Carbon::parse($r_fahasta )->format('d-m-Y')}} 
                    @endif 

                </th>
                <th style="text-align:center; padding-left: 5px; border: none; background-color:#fff;"> 
                   Fecha de Reporte: {{\Carbon\Carbon::parse($fechadereporte)->format('d-m-Y, h:m:s')}}
                </th>
            </tr>
            <tr>
                <th style="text-align:left; border: none; background-color:#fff;">
                    Ordenado por: 
                </th>
                <th colspan="2" style="text-align:left; border: none; background-color:#fff;">
                  
                    @if($r_orden=="sg_resumen_salida_leches.fecha")
                       Fecha
                    @endif 
                    
                    @if($r_orden=="sg_resumen_salida_leches.caso")
                        Caso
                    @endif 
                    
                    @if($r_orden=="sg_resumen_salida_leches.cliente")
                        Cliente
                    @endif
                    
                    @if($r_orden=="sg_resumen_salida_leches.cant_salida")
                        Cantidad de Salida
                    @endif 
                    
                    @if($r_orden=="sg_resumen_salida_leches.cant_entregada")
                        Cantidad de Entregada
                    @endif 

                    @if($r_orden=="sg_resumen_salida_leches.difmanejo")
                        Diferencia Manejo
                    @endif 

                    @if($r_orden=="sg_resumen_salida_leches.resp")
                        Responsable
                    @endif 

                    @if($r_orden=="sgtanques.id")
                        Tanque
                    @endif 

                </th>
                
            </tr>
            <tr>
                <th colspan="2" style="text-align:left; border: none; background-color:#fff;">
                    
                    De forma
                    @if($r_ordenType=="DESC")
                        Descendente
                    @endif
                    @if($r_ordenType=="ASC")
                        Ascendente
                    @endif
                </th>
            </tr>
          
        </thead>
     
    </table>        
</div>
<!--FIN DE CABECERA DEL REPORTE -->
<br>
 <div class="row">
    <div class="col">
        <table class="table table-bordered">
            <thead>  
               <tr>
                    <th style="background-color: #9b9b9b;text-align:center;">
                      #
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                        FECHA
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                        TIPO DE SALIDA                    
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                        ORIGEN                    
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                        DESTINO
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                       CANT. SALIDA
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                       CANT. ENTREGADA
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                       DIF. MANEJO
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                       TEMP
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                       RESP
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                       OBSERVACIÓN
                    </th>
               </tr>
            </thead>
            <tbody>
                @foreach($salidaDiaria as $RegDiario)
                    <tr>
                        <td style="text-align:center;">
                          {{$loop->iteration}}
                        </td>
                        <td  style="text-align:center;">
                           {{\Carbon\Carbon::parse($RegDiario->fecha)->format('d-m-Y')}}
                        </td>
                        <td  style="text-align:center;">
                            @if($RegDiario->caso=="V")
                                VENTA
                            @endif  

                            @if($RegDiario->caso=="Q")
                                QUESERA
                            @endif

                            @if($RegDiario->caso=="O")
                                OTROS
                            @endif                    
                        </td>
                        <td  style="text-align:center;">
                            {{$RegDiario->nombre}}
                        </td>
                        <td  style="text-align:center;">
                            {{$RegDiario->cliente}}
                        </td>
                        <td  style="text-align:center;">
                            {{$RegDiario->cant_salida}}
                        </td>

                         <td  style="text-align:center;">
                           {{$RegDiario->cant_entregada}}
                        </td>
                        <td  style="text-align:center;">
                            {{$RegDiario->difmanejo}}                    
                        </td>
                        <td  style="text-align:center;">
                            {{$RegDiario->temperatura}}                    
                        </td>
                        <td  style="text-align:center;">
                            {{$RegDiario->sigla_user}}
                        </td>
                        <td  style="text-align:center;">
                            {{$RegDiario->observ}}
                        </td>

                    </tr>  
                  @endforeach  
            </tbody>
        </table>
    </div>
</div>

{{--Tabla de Estadística  --}}
<div class="row">
    <div class="col">
         <table class="table table-bordered">
             <thead>
                 
             </thead>
             <tbody>
                <tr>
                    <th colspan="6" style="background-color: #9b9b9b;text-align:center;">
                        RESUMEN
                    </th>
                </tr>
                <tr>
                    <th style="text-align:center; background-color: #EAEAEA;">
                         
                    </th>
                    <th style="text-align:center; background-color: #EAEAEA;">
                         CANT. SALIDA
                    </th>
                    <th style="text-align:center; background-color: #EAEAEA;">
                         CANT. ENTREGADA
                    </th>
                    <th style="text-align:center; background-color: #EAEAEA;">
                         DIF. MANEJO
                    </th>
                </tr>
                  
                <tr>
                    <th style="text-align:center;">
                      TOTAL
                    </th>
                    <td style="text-align:center;">
                      {{$salidaDiaria->sum('cant_salida')}}
                    </td>
                    <td style="text-align:center;">
                       {{$salidaDiaria->sum('cant_entregada')}} 
                    </td>
                    <td style="text-align:center;">
                        {{$salidaDiaria->sum('difmanejo')}}
                    </td>
                </tr>
                    
             </tbody>
         </table>
    </div>
</div>   
{{--End. Estadistica --}}
<br><br>
{{-- Tabla Leyenda --}}       

<div class="row">
    <div class="col">
        <table class="table table-bordered">
            <thead>
                
            </thead>
            <tbody>
                <tr>
                    <th colspan="2" style="background-color: #9b9b9b;text-align:center;">LEYENDA</th>
                </tr>
                <tr>
                    <td style="text-align:left;">CANT. SALIDA</td>
                    <td style="text-align:left;">Muestra la cantidad de litros de leche que se han seleccionado para su comercialización y/o entrega.</td>
                </tr>
                <tr>
                    <td style="text-align:left;">CANT. ENTREGADA</td>
                    <td style="text-align:left;">Refiere a la cantidad de litros de leche que es recibido por el cliente o  entregado a un destino en específico.</td>
                </tr>
                <tr>
                    <td style="text-align:left;">DIF. MANEJO</td>
                    <td style="text-align:left;">Muestra la diferencia de litros de leches entre la cantidad de salida y la entregada.</td>
                </tr>
                <tr>
                    <td style="text-align:left;">TEMP</td>
                    <td style="text-align:left;">Muestra la temperatura de la leche en °C para el momento que se hizo el registro de salida.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<br>
<div class="row">
    <div class="col-4">
        <table class="table table-bordered">
            <thead>
                
            </thead>
            <tbody>
                <tr>
                    <th style="text-align:center; background-color: #9b9b9b;">RESPONSABLE</th>
                </tr>
                @foreach($responsable as $resp)
                <tr>
                    <td style="text-align:left;">{{$resp->name}} ({{$resp->sigla_user}})</td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>

<div class="row">
    <div class="resumen-data">
        <label class="content-resumen-data">Cant. de Registros: {{$cantregistro}} </label>
        <br>
    </div>
</div>

</div>   
@stop
