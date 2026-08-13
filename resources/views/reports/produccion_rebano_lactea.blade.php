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
                   <th rowspan="2" style="text-align: left; font-size: 20px; width:8%; border: none; background-color: #fff;">
                        <!--<img class="card-img-top logo" src="{{asset($finca->url_logo) }}">-->
                        <img class="card-img-top logo" src="{{asset($logoFinca)}}">
                   </th>
                   <th style="text-align: left; font-size: 18px; padding-left: 15px; vertical-align: bottom; border: none; background-color: #fff;">
                      {{$finca->nombre}}
                   </th>

                   <th style="text-align: center; font-size: 20px; width:25%; border: none; background-color: #fff;">
                        <img class="card-img-top logo1" src="{{asset($logoSistema) }}">
                   </th>     
            </tr> 
            <tr>
               <th style="text-align:left; font-size: 15px; padding-left: 15px; border: none; background-color: #fff;"> 
                    Reporte: Producción de Leche por Rebaño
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
               <th style="text-align: left; font-size: 15px; padding-left: 15px; vertical-align: middle; border: none;  background-color: #fff;">
                  {{$finca->nombre}}
               </th>

               <th style="text-align: center; font-size: 20px; border: none; background-color: #fff;">
                   
               </th>     
            </tr> 
            <tr>
               <th colspan="13" style="text-align:left; font-size: 15px; padding-left: 15px; border: none; background-color: #fff;"> 
                    Reporte: Producción de Leche por Rebaño
                </th>
                <th style="text-align:center; font-weight: 600; border: none; background-color: #fff;"> 
                    SISGA
                </th>  
            </tr>
            @endif
            
            <tr>
                <th style="text-align:left; border: none; background-color: #fff;">
                    Reporte Filtrado por: 
                </th>
                <th style="text-align:left; border: none; background-color: #fff;">
                    @if(!is_null($r_tanque))
                        Tanque: {{$r_tanque}}
                    @endif
                   
                    @if(!is_null($r_fadesde) || !is_null($r_fahasta) )
                         Fecha de Registro: Desde {{\Carbon\Carbon::parse($r_fadesde )->format('d-m-Y')}} Hasta {{\Carbon\Carbon::parse($r_fahasta )->format('d-m-Y')}} 
                    @endif 
                </th>
                <th style="text-align:center; padding-left: 5px; border: none; background-color: #fff;"> 
                   Fecha de Reporte: {{\Carbon\Carbon::parse($fechadereporte)->format('d-m-Y, h:m:s')}}
                </th>
            </tr>
            <tr>
                <th style="text-align:left; border: none; background-color: #fff;">
                    Ordenado por: 
                </th>
                <th colspan="2" style="text-align:left; border: none; background-color: #fff;">

                    @if($r_orden=="sglecrs.fecha")
                       Fecha
                    @endif

                    @if($r_orden=="sglecrs.cant")
                        Cantidad de producción
                    @endif 

                    @if($r_orden=="sglecrs.ltam")
                        Producción AM 
                    @endif
                    @if($r_orden=="sglecrs.ltpm")
                        Producción PM 
                    @endif

                    @if($r_orden=="sglecrs.ltcria")
                        Cantidad (L) para Crias
                    @endif

                    @if($r_orden=="sglecrs.ltcria_am")
                        Litros para Crias  AM 
                    @endif

                    @if($r_orden=="sglecrs.ltcria_pm")
                        Litros para Crias  PM 
                    @endif

                    @if($r_orden=="sglecrs.vaquera")
                        Sala de Ordeño
                    @endif

                    @if($r_orden=="sglecrs.id_tanque")
                        Tanque
                    @endif 
                </th>
                
            </tr>
            <tr>
                <th colspan="2" style="text-align:left; border: none; background-color: #fff;">
                    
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
                        PRODUCCIÓN (L)                     
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                        PRODUCCIÓN AM (L)
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                        PRODUCCIÓN PM (L)
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                        CANT. LECHE CRÍA (L)
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                        CANT. LECHE CRÍA AM (L)
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                        CANT. LECHE CRÍA PM (L)
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                        SALA DE ORDEÑO 
                    </th>
                    <th style="background-color: #9b9b9b;text-align:center;">
                       TANQUE
                    </th>
               </tr>
            </thead>
            <tbody>
                @foreach($produccionRebano as $RegDiario)
                    <tr>
                        <td style="text-align:center;">
                          {{$loop->iteration}}
                        </td>
                        <td  style="text-align:center;">
                           {{\Carbon\Carbon::parse($RegDiario->fecha)->format('d-m-Y')}}
                        </td>
                        <td style="text-align:center;">
                            {{$RegDiario->cant}}                    
                        </td>
                        <td style="text-align:center;">
                           {{$RegDiario->ltam}} 
                        </td>
                        <td style="text-align:center;">
                            {{$RegDiario->ltpm}}
                        </td>
                        <td style="text-align:center;">
                            {{$RegDiario->ltcria}}
                        </td>
                        <td style="text-align:center;">
                            {{$RegDiario->ltcria_am}}
                        </td>
                        <td style="text-align:center;">
                            {{$RegDiario->ltcria_pm}}
                        </td>
                        <td style="text-align:center;">
                            {{$RegDiario->vaquera}} 
                        </td>
                        <td style="text-align:center;">
                            {{$RegDiario->nombre}}
                        </td>
                    </tr>  
                   
                  @endforeach   
                   <tr>
                        <th colspan="2" style="text-align:center; background-color: #9b9b9b;">
                            TOTAL  
                        </th>
                        <td style="text-align:center; font-weight: 600;">
                            {{$produccionRebano->sum('cant')}}
                        </td>
                        <td style="text-align:center; font-weight: 600;">
                           {{$produccionRebano->sum('ltam')}}
                        </td>
                        <td style="text-align:center; font-weight: 600;">
                            {{$produccionRebano->sum('ltpm')}} 
                        </td>
                        <td style="text-align:center; font-weight: 600;">
                            {{$produccionRebano->sum('ltcria')}}
                        </td>
                        <td style="text-align:center; font-weight: 600;">
                            {{$produccionRebano->sum('ltcria_am')}}
                        </td>
                        <td style="text-align:center; font-weight: 600;">
                            {{$produccionRebano->sum('ltcria_pm')}}
                        </td>
                    </tr>
                     <tr>
                         <th colspan="2" style="text-align:center; background-color: #9b9b9b;">
                            PROM. PRODUCCIÓN 
                        </th>
                        <td style="text-align:center; font-weight: 600;">
                            {{round($produccionRebano->avg('cant'),2)}}
                        </td>
                        <td style="text-align:center; font-weight: 600;">
                           {{round($produccionRebano->avg('ltam'),2)}}
                        </td>
                        <td style="text-align:center; font-weight: 600;">
                            {{round($produccionRebano->avg('ltpm'),2)}} 
                        </td>
                        <td style="text-align:center; font-weight: 600;">
                            {{round($produccionRebano->avg('ltcria'),2)}}
                        </td>
                        <td style="text-align:center; font-weight: 600;">
                            {{round($produccionRebano->avg('ltcria_am'),2)}}
                        </td>
                        <td style="text-align:center; font-weight: 600;">
                            {{round($produccionRebano->avg('ltcria_pm'),2)}}
                        </td>
                    </tr>
                                    
            </tbody>
        </table>
    </div>
</div>

<br>
<br>

<div class="row">
    <div class="resumen-data">
        <label class="content-resumen-data">Cant. de Registros: {{$cantregistro}} </label>
        <br>
    </div>
</div>


</div> 

  
@stop
