@extends('layouts.layouts')

@section('title', 'SISGA | Reporte Ranking de Producción')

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
               <th style="text-align: left; font-size: 18px; padding-left: 15px; vertical-align: bottom; border: none;background-color:#fff;">
                  {{$finca->nombre}}
               </th>

               <th style="text-align: center; font-size: 20px; width:25%; border: none;background-color:#fff;">
                    <img class="card-img-top logo1" src="{{asset($logoSistema) }}">
               </th>     
        </tr> 
        <tr>
           <th style="text-align:left; font-size: 15px; padding-left: 15px; border: none;background-color:#fff;"> 
                Reporte: Ranking de Producción
            </th>
            <th style="text-align:center; border: none;background-color:#fff;"> 
                SISGA
            </th>  
        </tr>
        @else 
        <tr></tr>
        <tr></tr>
        <tr></tr>
        <tr></tr> 
        <tr>
           <th style="text-align: left; font-size: 15px; padding-left: 15px; vertical-align: middle; border: none;background-color:#fff; ">
              {{$finca->nombre}}
           </th>

           <th style="text-align: center; font-size: 20px; border: none;background-color:#fff;">
               
           </th>     
        </tr> 
        <tr>
           <th colspan="13" style="text-align:left; font-size: 15px; padding-left: 15px; border: none;background-color:#fff;"> 
                Reporte: Ranking de Producción
            </th>
            <th style="text-align:center; font-weight: 600; border: none;background-color:#fff;"> 
                SISGA
            </th>  
        </tr>
        @endif
        
        <tr>
            <th style="text-align:left; border: none;background-color:#fff;">
                Reporte Filtrado por: 
            </th>
            <th style="text-align:left; border: none;background-color:#fff;">
                @if(!is_null($r_serie))
                    Serie: {{$r_serie}}
                @endif
               
                @if(!is_null($r_fadesde) || !is_null($r_fahasta) )
                     Fecha de Registro: Desde {{\Carbon\Carbon::parse($r_fadesde )->format('d-m-Y')}} Hasta {{\Carbon\Carbon::parse($r_fahasta )->format('d-m-Y')}} 
                @endif 
            </th>
            <th style="text-align:center; padding-left: 5px; border: none;background-color:#fff;"> 
               Fecha de Reporte: {{\Carbon\Carbon::parse($fechadereporte)->format('d-m-Y, h:m:s')}}
            </th>
        </tr>
        <tr>
            <th style="text-align:left; border: none;background-color:#fff;">
                Ordenado por: 
            </th>
            <th colspan="2" style="text-align:left; border: none;background-color:#fff;">

                @if($r_orden=="sglecas.serie")
                   Serie
                @endif

            </th>
            
        </tr>
        <tr>
            <th colspan="2" style="text-align:left; border: none;background-color:#fff;">
                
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

{{-- Tabla de Ranking de Mejores series --}}

<div class="row">
    <div class="col">
        <table class="table table-bordered">
            <tbody>
                 <tr>
                    <th colspan="6" style="background-color: #9b9b9b;text-align:center;">RANKING DE PRODUCCIÓN (*)</th>
                </tr>

                <tr>
                    <th style="text-align:center; background-color:#eaeaea;">
                        #
                    </th>
                    <th style="text-align:center; background-color:#eaeaea;">
                        SERIE
                    </th>
                    <th style="text-align:center; background-color:#eaeaea;">
                        PROM. AM (L)
                    </th>
                    <th style="text-align:center; background-color:#eaeaea;">
                        PROM. PM (L)
                    </th>
                    <th style="text-align:center; background-color:#eaeaea;">
                        PROM. TOTAL (L)
                    </th>
                    <th style="text-align:center; background-color:#eaeaea;">
                        INDICADOR
                    </th>
                </tr>
                @foreach($rankingProduccion as $item)
                <tr>
                    <th style="text-align:center;">
                        {{$loop->iteration}}
                    </th>
                    <th style="text-align:center;">
                        {{$item->serie}}
                    </th>
                    <th style="text-align:center;">
                        {{round($item->promAM,2)}}
                    </th>
                    <th style="text-align:center;">
                        {{round($item->promPM,2)}}
                    </th>
                    <th style="text-align:center;">
                        {{round($item->promTotal,2)}}
                    </th>
                    <th 
                        @if($item->promTotal>=$produccionIdeal)
                           style="text-align:center; color:#0e7604;
                        @else
                           style="text-align:center; color:#cb1806;
                        @endif
                        ">
                        @if($item->promTotal>=$produccionIdeal)
                            >= Producción Ideal ({{$produccionIdeal}} Litros)
                        @else
                            <= Producción Ideal ({{$produccionIdeal}} Litros)
                        @endif
                    </th>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
{{-- End Tabla--}}

<br>
{{--Tabla de Leyenda --}}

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
                    <td>PROM. AM (L)</td>
                    <td style="text-align:left;">Expone la cantidad promedio de litros de leche que se producen en horario A.M., para cada vientre en ordeño.</td>
                </tr>
                <tr>
                    <td>PROM. PM (L)</td>
                    <td style="text-align:left;">Expone la cantidad promedio de litros de leche que se producen en horario P.M., para cada vientre en ordeño.</td>
                </tr>
                <tr>
                    <td>PROM. TOTAL (L)</td>
                    <td style="text-align:left;">Expresa cantidad promedio total de litros de leche que produce cada vientre en ordeño.</td>
                </tr>
{{-- 
                <tr>
                    <td>LACT. AJUSTADA 244 DÍAS</td>
                    <td style="text-align:left;">Es un indicador que nos permite comparar la productividad de los animales entre sí, esta viene dada por: Producción de leche ajustada a 244 días = (Producción de la lactancia (litros) /
(Fecha de secado – Fecha del parto)) * 244 días.</td>
                </tr>
                <tr>
                    <td>LACT. AJUSTADA 305 DÍAS</td>
                    <td style="text-align:left;">Es un indicador que nos permite comparar la productividad de los animales entre sí, esta viene dada por: Producción de leche ajustada a 305 días = (Producción de la lactancia (litros) /
(Fecha de secado – Fecha del parto)) * 305 días.</td>
                </tr>
                    --}}
                <tr>
                    <td>(*)</td>
                    <td style="text-align:left;">El ranking de producción, permite mostrar los mejores promedios de producción y cuales de esos vientres son superiores al valor de producción ideal esperado.</td>
                </tr>

            </tbody>
        </table>
    </div>
</div>

{{-- End Tabla Leyenda--}}
<div class="row">
    <div class="resumen-data">
        <label class="content-resumen-data">Cant. de Registros: {{$cantregistro}} </label>
        <br>
    </div>
</div>

</div> 

  
@stop
