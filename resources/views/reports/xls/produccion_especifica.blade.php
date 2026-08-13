<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Report Produccion Específica</title>

        <!-- Fonts -->
        <!-- <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
        -->
        <!--<link rel="stylesheet" href="{{ env('APP_URL') }}/css/admin_custom.css"> -->
        <!-- Styles -->

        <!-- CSS only -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
        <style>
            /*
            * Estilos del membrete del reporte.
            */
            /**********************************/
            
            *
            {
               font-family: Arial, Helvetica, sans-serif;
               font-size: 13px;
            }
            .title-membrete
            {
               font-size: 20px;
               font-weight: 500;
               text-align: left;
               margin-right: 470px; 
            }
            .logo
            {
                width: 120px;
                height: 90px;
            }
            .logo1{
                width: 70px;
            }
            .title-system
            {
               font-size: 13px;
               font-style: 500;    
            }
             
            .title-report-name
            {
                font-size: 13px;
                font-weight: 500px;
                font-family: Arial, Helvetica, sans-serif;
                margin-right: 390px;
                line-height: 25px;
            }

            .table > :not(caption) > * > * {
                padding: .1rem .1rem;
                border: 1px solid #9b9b9b;
            }

            /**********************************/
            /*
            * Estilos De la tabla
            */

            th
            {
                text-align: center;
                vertical-align: middle;
               
                border: 1px solid #9b9b9b;
               
                color: #333;
                
                padding-left: 26px;
                padding-right: 26px;
                margin-top: 160px;
                font-size: 12px;
            } 


            td
            {
                text-align: center;
                border: 1px solid #9b9b9b; 
            }   
            .resumen-data 
            {
               
                /*background-color: #b7b6b6;*/
                border:1px solid #9b9b9b;
                border-radius: 3px; 
                width: 100%;
            }
            .content-resumen-data 
            {
              font-size: 12px;
              line-height: 3;
              margin-left: 10px;   
              font-weight: 600;   
            }
            .page-break {
                page-break-after: always;
            }            
        </style>
    </head>
    <body>

<!--CABECERA DEL REPORTE -->
<div>
    <table class="table">

        <thead> 
            @if($formato=="html" or $formato=="Pdf")
            <tr>
                   <th rowspan="2" style="text-align: left; font-size: 20px; width:8%; border: none;">
                        <!--<img class="card-img-top logo" src="{{asset($finca->url_logo) }}">-->
                        <img class="card-img-top logo" src="{{asset($logoFinca)}}">
                   </th>
                   <th style="text-align: left; font-size: 18px; padding-left: 15px; vertical-align: bottom; border: none;">
                      {{$finca->nombre}}
                   </th>

                   <th style="text-align: center; font-size: 20px; width:25%; border: none;">
                        <img class="card-img-top logo1" src="{{asset($logoSistema) }}">
                   </th>     
            </tr> 
            <tr>
               <th style="text-align:left; font-size: 15px; padding-left: 15px; border: none;"> 
                    Reporte: Producción Específica de Leche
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
               <th style="text-align: left; font-size: 15px; padding-left: 15px; vertical-align: middle; border: none; ">
                  {{$finca->nombre}}
               </th>

               <th style="text-align: center; font-size: 20px; border: none;">
                   
               </th>     
            </tr> 
            <tr>
               <th colspan="13" style="text-align:left; font-size: 15px; padding-left: 15px; border: none;"> 
                    Reporte: Producción Específica de Leche 
                </th>
                <th style="text-align:center; font-weight: 600; border: none;"> 
                    SISGA
                </th>  
            </tr>
            @endif
            
            <tr>
                <th style="text-align:left; border: none;">
                    Reporte Filtrado por: 
                </th>
                <th style="text-align:left; border: none;">
                    @if(!is_null($r_serie))
                        Serie: {{$r_serie}}
                    @endif
                   
                    @if(!is_null($r_fadesde))
                         Fecha de Pesaje: {{\Carbon\Carbon::parse($r_fadesde )->format('d-m-Y')}} 
                    @endif 

                    @if(!is_null($r_loteprod))
                         Lote de Producción: {{$r_loteprod}} 
                    @endif 

                    @if(!is_null($r_potrero))
                         Potrero: {{$r_potrero}} 
                    @endif 

                    @if(!is_null($r_ida))
                         IDA: {{$r_ida}} 
                    @endif

                    @if(!is_null($r_iep))
                         IEP: {{$r_iep}} 
                    @endif 

                    @if(!is_null($r_obser))
                         Observación: {{$r_obser}} 
                    @endif 
                </th>
                <th style="text-align:center; padding-left: 5px; border: none;"> 
                   Fecha de Reporte: {{\Carbon\Carbon::parse($fechadereporte)->format('d-m-Y, h:m:s')}}
                </th>
            </tr>
            <tr>
                <th style="text-align:left; border: none;">
                    Ordenado por: 
                </th>
                <th colspan="2" style="text-align:left; border: none;">
                    
                    @if($r_orden=="ordenserie")
                       Serie
                    @endif

                    @if($r_orden=="sganims.chipt_id")
                        Cantidad de producción
                    @endif 
                    
                    @if($r_orden=="sglecas.lttotal")
                        Total Lts 
                    @endif
                    @if($r_orden=="sglecas.lt_am")
                        Lts AM
                    @endif 
                    @if($r_orden=="sglecas.lt_pm")
                        Lts PM
                    @endif 
                    @if($r_orden=="sglecas.cant_pezones")
                        Cantidad de Pezones
                    @endif 
                    @if($r_orden=="sglecas.lote_id")
                        Lote de Producción
                    @endif 
                    @if($r_orden=="sglecas.potrero_id")
                        Potrero
                    @endif
                    @if($r_orden=="sgprenhezs.intestpar")
                        Intervalo Entre Parto
                    @endif 
                    @if($r_orden=="sgprenhezs.intdiaabi")
                        Intervalo Días Abiertos
                    @endif 

                    de forma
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
<div class="row">
    <div class="col">
        <table class="table table-bordered">

            <tbody>
                <tr>
                    <th colspan="14" style="background-color: #9b9b9b;text-align:center;">
                      PESAJE VIENTRE POR VIENTRE {{\Carbon\Carbon::parse($fechaUbicar)->format('d-m-Y')}}
                    </th> 
                    <th style="background-color: #fff;text-align:center;">
                      PESAJE ANTERIOR {{\Carbon\Carbon::parse($fechaPesaje->ultfecha)->format('d-m-Y')}}
                    </th>    
                </tr>
                <tr>
                    <th style="background-color: #eaeaea;text-align:center;">
                      #
                    </th>
                    <th style="background-color: #eaeaea;text-align:center;">
                        SERIE
                    </th>
                    <th style="background-color: #eaeaea;text-align:center;">
                        CHIP N°                   
                    </th>
                    <th style="background-color: #eaeaea;text-align:center;">
                        TIPO                   
                    </th>
                    <th style="background-color: #eaeaea;text-align:center;">
                        CANT. PEZONES
                    </th>
                    <th style="background-color: #eaeaea;text-align:center;">
                        PESO AM 
                    </th>
                     <th style="background-color: #eaeaea;text-align:center;">
                        PESO PM 
                    </th>
                    <th style="background-color: #eaeaea;text-align:center;">
                        TOTAL DE LITROS 
                    </th>
                    <th style="background-color: #eaeaea;text-align:center;">
                        PROM PROD (L) 
                    </th>
                    <th style="background-color: #eaeaea;text-align:center;">
                        IDA 
                    </th>
                    <th style="background-color: #eaeaea;text-align:center;">
                        IEP
                    </th>
                    <!--
                    <th style="background-color: #eaeaea;text-align:center;">
                        IEE 
                    </th>
                    -->
                    <th style="background-color: #eaeaea;text-align:center;">
                        LOTE PROD 
                    </th>
                    <th style="background-color: #eaeaea;text-align:center;">
                        POTRERO 
                    </th>
                    <th style="background-color: #eaeaea;text-align:center;">
                       OBSERVACIÓN
                    </th>

                    <th style="background-color: #eaeaea;text-align:center;">
                       TOTAL LTS ANT
                    </th>
               </tr>
                <!-- Valor Acumulado-->
                @php
                    $totalAcumulado = 0;
                @endphp
               
                @foreach($prodLactea as $RegDiario)
                    <tr>
                        <td style="text-align:center;">
                          {{$loop->iteration}}
                        </td>
                        <td  style="text-align:center;">
                           {{$RegDiario->serie}}
                        </td>
                        <td  style="text-align:center; width: 10%;">
                           {{$RegDiario->chipt_id}}
                        </td>
                        <td  style="text-align:center; width: 5%;">
                           {{$RegDiario->nomenclatura}} 
                           @if(is_null($RegDiario->pre_culminada) && !is_null($RegDiario->fepre) )
                                <strong>{{$RegDiario->mesespre.' M '.' - '.$RegDiario->predays.' D'}}</strong>
                           @endif
                        </td>
                        <td  style="text-align:center; width: 4%;">
                            {{$RegDiario->cant_pezones}}                    
                        </td>
                        <td  style="text-align:center;">
                            {{$RegDiario->lt_am}}
                        </td>
                        <td  style="text-align:center;">
                            {{$RegDiario->lt_pm}}
                        </td>
                        <td  style="text-align:center;">
                            {{$RegDiario->lttotal}}
                        </td>
                        <td  style="text-align:center;">
                            {{$RegDiario->prompesaje}}
                        </td>

                        <td  style="text-align:center;">
                           
                            @if(is_null($RegDiario->pre_culminada) && !is_null($RegDiario->fepre))
                                {{$RegDiario->intdiaabi}}                     
                            @else
                                {{$RegDiario->idacal}}
                            @endif

                            @php
                                // Usamos el operador ternario para obtener el valor de la iteración actual
                                $valorActual = is_null($RegDiario->pre_culminada) ? $RegDiario->intdiaabi : $RegDiario->idacal;

                                // Sumamos el valor actual al total acumulado
                                $totalAcumulado += $valorActual;
                            @endphp


                            
                        </td>
                       
                        <td  style="text-align:center;">
                            {{$RegDiario->intestpar}}
                        </td>
                       
                        {{-- 
                        <td  style="text-align:center;">
                            {{$RegDiario->iee}}
                        </td>
                        --}}
                        <td  style="text-align:center;">
                            {{$RegDiario->nombre_lote}}
                        </td>
                        <td  style="text-align:center;">
                            {{$RegDiario->nombre}}
                        </td>

                        <td  style="text-align:center; width: 30%;">
                            {{$RegDiario->obser}}
                        </td>

                        <td  style="text-align:center;">
                            @foreach($prodLacteaAnte as $prdAnte)
                                @if($prdAnte->serie == $RegDiario->serie)
                                    {{$prdAnte->lttotal}}
                                @endif
                            @endforeach
                          
                        </td>

                    </tr>  
                  @endforeach    
                    <tr>
                        <th colspan="5" style="text-align:center; background-color: #9b9b9b; " >
                            TOTAL DE LTS
                        </th>
                        <th style="text-align:center;" >
                           {{$prodLactea->sum('lt_am')}}
                        </th>
                        <th style="text-align:center;" >
                            {{$prodLactea->sum('lt_pm')}}
                        </th>
                        <th style="text-align:center;" >
                            {{$prodLactea->sum('lttotal')}}
                        </th>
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
                    <th colspan="4" style="background-color: #9b9b9b;text-align:center;">
                        PROMEDIOS EN VAQUERA
                    </th>
                </tr>

                <tr>
                    <th style="text-align:center; width: 10%;">
                        IDA
                    </th>
                    <th style="text-align:center;width: 10%;">
                        @if($prodLactea->count()>0) 

                            {{round($totalAcumulado/$prodLactea->count(),2)}}
                        
                        
                        @endif
                    </th>
                </tr>
                <tr>    
                    <th style="text-align:center;width: 10%;">
                        IEP
                    </th>
                    <th style="text-align:center;width: 10%;">
                        {{round($interParto->avg('intestpar'),2)}}
                    </th>
                </tr>
                <tr>    
                    <th style="text-align:center;width: 10%;">
                        TOTAL
                    </th>
                    <th style="text-align:center;width: 10%;">
                        {{round($prodLactea->avg('lttotal'),2)}}
                    </th>
                </tr>

             </tbody>
        </table>


        <table class="table table-bordered">
            <tbody>
                 <tr>
                    <th colspan="4" style="text-align:center; background-color: #eaeaea; ">
                      VIENTRES EN VAQUERA
                    </th>
                </tr>   
                <tr>
                    <th style="text-align:center; width: 10%;">
                        TIPO
                    </th>
                    <th style="text-align:center;width: 10%;">
                        CANT
                    </th>
                </tr>
                @foreach($prodLactea->countBy('nomenclatura') as $prLacHey => $valor)
                 <tr>
                    <th style="text-align:center; width: 10%;">
                        {{$prLacHey}}
                    </th>
                    <td style="text-align:center;width: 10%;">
                        {{$valor}}
                    </td>
                </tr>
                @endforeach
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
                    <td>Peso AM</td>
                    <td style="text-align:left;">Muestra la cantidad de litros de leche producido por un vientre en el ordeño de la mañana.</td>
                </tr>
                <tr>
                    <td>Peso PM</td>
                    <td style="text-align:left;">Muestra la cantidad de litros de leche producido por un vientre en el ordeño de la tarde.</td>
                </tr>
                <tr>
                    <td>IDA</td>
                    <td style="text-align:left;">Parámetros de Intervalo de Días Abiertos; muestra la cantidad de días que transcurren desde su último parto hasta su póxima preñez. </td>
                </tr>
                <tr>
                    <td>IEP</td>
                    <td style="text-align:left;">Intervalo Entre Partos; muestra la cantidad de días que han transcurrido entre un parto y otro. </td>
                </tr>
                <tr>
                    <td>IEE</td>
                    <td style="text-align:left;">Intervalo Entre Evento; muestra la cantidad de días que transcurren entre la ocurrencia de un evento, como registro de preñez, parto, aborto o un registro de una gestación no culminada.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="row">
    <div class="col">
        <div class="resumen-data">
            <label class="content-resumen-data">Cant. de Registros: {{$cantregistro}} </label>
            <br>
        </div>
    </div>
</div>

        
</body>
    

</html>
