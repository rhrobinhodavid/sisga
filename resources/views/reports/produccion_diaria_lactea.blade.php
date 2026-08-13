@extends('layouts.layouts')

@section('title', 'SISGA | Reporte Entrada Diaria de Leche')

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
                    Reporte: Entrada Diaria de Leche
                </th>
                <th style="text-align:center; border: none; background-color:#fff;"> 
                    SISGA
                </th>  
            </tr>
            @else 
            <tr></tr>
            <tr></tr>
            <tr></tr>
            <tr></tr> 
            <tr>
               <th style="text-align: left; font-size: 15px; padding-left: 15px; vertical-align: middle; border: none; background-color:#fff;">
                  {{$finca->nombre}}
               </th>

               <th style="text-align: center; font-size: 20px; border: none; background-color:#fff;">
                   
               </th>     
            </tr> 
            <tr>
               <th colspan="13" style="text-align:left; font-size: 15px; padding-left: 15px; border: none; background-color:#fff;"> 
                    Reporte: Entrada Diaria de Leche 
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
                    @if($r_orden=="sglecrs.fecha")
                       Fecha
                    @endif 
                    @if($r_orden=="sglecrs.cant")
                        Cantidad de producción
                    @endif 
                    @if($r_orden=="sglecrs.cant_entrada")
                        Cantidad Ingresada al Tanque 
                    @endif
                    @if($r_orden=="sglecrs.id_tanque")
                        Tanque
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
                        CANT. PRODUCIDA                     
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                        CANT. INGRESADA
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                       TANQUE
                    </th>
               </tr>
            </thead>
            <tbody>
                @foreach($produccionDiaria as $RegDiario)
                    <tr>
                        <td style="text-align:center;">
                          {{$loop->iteration}}
                        </td>
                        <td  style="text-align:center;">
                           {{\Carbon\Carbon::parse($RegDiario->fecha)->format('d-m-Y')}}
                        </td>
                        <td  style="text-align:center;">
                            {{$RegDiario->cant}}                    
                        </td>
                        <td  style="text-align:center;">
                            {{$RegDiario->cant_entrada}}
                        </td>
                        <td  style="text-align:center;">
                            {{$RegDiario->nombre}}
                        </td>
                    </tr>  
                  @endforeach   
                  <tr>
                    <td colspan="2" style="background-color: #9b9b9b;text-align:center;">PROM PRODUCCIÓN</td>
                    <td>{{round($produccionDiaria->avg('cant'),2)}}</td>
                    <td>{{round($produccionDiaria->avg('cant_entrada'),2)}}</td>
                 </tr>                                      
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
                        RESUMEN DE INGRESO
                    </th>
                 </tr>
                 <tr>
                    <th style="text-align:center; background-color: #EAEAEA;">
                         
                    </th>
                    <th style="text-align:center; background-color: #EAEAEA;">
                         CANT. PRODUCIDA
                    </th>
                    <th style="text-align:center; background-color: #EAEAEA;">
                         CANT. INGRESADA
                    </th>
                </tr>
                    @foreach($sumaCant as $key => $item)
                     <tr>
                         <th style="text-align:center;">
                           {{$item->nombre}}
                         </th>
                         <th style="text-align:center;">
                             {{$item->totalProd}}
                         </th>
                         <th style="text-align:center;">
                             {{$item->totalEntrada}}
                         </th>
                     </tr>
                    @endforeach 
                    <tr>
                        <th style="text-align:center;">
                           TOTAL PRODUCCIÓN
                        </th>
                        <th style="text-align:center;">
                           {{$produccionDiaria->sum('cant')}}
                        </th>
                    </tr>    
             </tbody>
        </table>
    </div>
</div>   
{{--End. Estadistica --}}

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
                    <td>CANT. PRODUCIDA</td>
                    <td style="text-align:left;">Muestra la cantidad de litros de leche que se producen en un día de ordeño.</td>
                </tr>
                <tr>
                    <td>CANT. INGRESADA</td>
                    <td style="text-align:left;">Muestra la cantidad de litros de leche que ingresa al el tanque para una fecha de registro</td>
                </tr>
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
