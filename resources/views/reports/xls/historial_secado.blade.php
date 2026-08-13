<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Reporte Historial de Secado</title>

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
                    Reporte: Historial de Secado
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
                    Reporte: Historial de Secado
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
                   
                    @if(!is_null($r_fadesde) || !is_null($r_fahasta) )
                         Fecha de Ordeño: Desde {{\Carbon\Carbon::parse($r_fadesde )->format('d-m-Y')}} Hasta {{\Carbon\Carbon::parse($r_fahasta )->format('d-m-Y')}} 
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

                    @if($r_orden=="sghistsecados.serie")
                       Serie
                    @endif
                    @if($r_orden=="sghistsecados.inicio_lact")
                       Fecha Inicio de Ordeño
                    @endif
                    @if($r_orden=="sghistsecados.fecha_secado")
                       Fecha de Secado
                    @endif
                    
                    @if($r_orden=="sghistsecados.la305")
                       Lactancia Ajustada 305 Días
                    @endif
                </th>
                
            </tr>
            <tr>
                <th colspan="2" style="text-align:left; border: none;">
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

{{-- Tabla de Historial de Secado --}}

<div class="row">
    <div class="col">
        <table class="table table-bordered">
            <tbody>
                 <tr>
                    <th colspan="6" style="background-color: #868585;text-align:center;">HISTORIAL DE SECADO </th>
                </tr>
            </tbody>
        </table>
         @foreach($histSecAgr as $key => $histSecado)
            <table class="table table-bordered">
               
                <tbody>
                    @foreach($datoSerie as $dato)
                        
                        @if($dato->serie==$key)
                            <tr>
                                <th style="background-color: #868585;text-align:center;">
                                    SERIE 
                                </th>
                                <th style="background-color: #868585;text-align:center;">
                                    NRO. CHIP 
                                </th>
                                <th style="background-color: #868585;text-align:center;">
                                    TIPOLOGÍA 
                                </th>
                                <th style="background-color: #868585;text-align:center;">
                                    EDAD (A-M) 
                                </th>
                                <th style="background-color: #868585;text-align:center;">
                                    ÚLT. PARTO
                                </th>
                                <th style="background-color: #868585;text-align:center;">
                                    IEP
                                </th>
                                <th style="background-color: #868585;text-align:center;">
                                    IDA
                                </th>
                            </tr>
                            <tr>
                                <td style="background-color: #fff;text-align:center;">
                                    {{$key}}
                                </td>
                                <td style="background-color: #fff;text-align:center;">
                                    {{$dato->chipt_id}}
                                </td>
                            
                                <th style="background-color: #fff;text-align:center;">
                                    {{$dato->nomenclatura}}                    
                                </th>
                                
                                <th style="background-color: #fff;text-align:center;">
                                     {{''.$dato->edad.''}}
                                </th>
                                <th style="background-color: #fff;text-align:center;">
                                        @if (!is_null($dato->fecup))
                                            {{\Carbon\Carbon::parse($dato->fecup)->format('d-m-Y')}}
                                        @endif
                                </th>
                                <th style="background-color: #fff; text-align:center;">
                                   {{$dato->intestpar}}
                                </th>
                                <th style="background-color: #fff; text-align:center;">
                                    {{$dato->intdiaabi}}
                                </th>
                            </tr>
                        @endif
                    @endforeach   

                    <tr>
                        <th style="text-align:center; background-color: #EAEAEA;">
                          #
                        </th>
                        
                        <th colspan="2" style="text-align:center; background-color: #EAEAEA;">
                           INICIO ORDEÑO                    
                        </th>
                        <th  style="text-align:center; background-color: #EAEAEA;">
                            FECHA SECADO
                        </th>
                        <th  style="text-align:center; background-color: #EAEAEA;">
                            LACT AJUST 305 (L)
                        </th>
                        <th colspan="2" style="text-align:center; background-color: #EAEAEA;">
                            DÍAS EN PROD (D)
                        </th>
                    </tr>  
                    
                @foreach($histSecado as $inf)
                <tr>
                    <td style="text-align:center;">
                      {{$loop->iteration}}
                    </td>
                    <td   colspan="2"  style="text-align:center;">
                         
                        @if (!is_null($inf->inicio_lact))
                            {{\Carbon\Carbon::parse($inf->inicio_lact)->format('d-m-Y')}}
                        @endif 

                    </td>
                    <td  style="text-align:center;">
                        @if (!is_null($inf->fecha_secado))
                            {{\Carbon\Carbon::parse($inf->fecha_secado)->format('d-m-Y')}}
                        @endif 
                    </td>
                    <td  style="text-align:center;">
                        {{$inf->la305}}
                    </td>
                     <td colspan="2" style="text-align:center;">
                         @if (!is_null($inf->inicio_lact) && !is_null($inf->fecha_secado))
                         {{\Carbon\Carbon::parse($inf->inicio_lact)->diffInDays($inf->fecha_secado)}}
                         @endif
                    </td>
                </tr>  
                @endforeach                    
                </tbody>
            </table>

            <table class="table table-bordered">
                
                <tbody>

                                 
                </tbody>
            </table>
            @endforeach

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
                
{{--                
                <tr>
                    <td>LACT. AJUSTADA 244 DÍAS</td>
                    <td style="text-align:left;">Es un indicador que nos permite comparar la productividad de los animales entre sí, esta viene dada por: Producción de leche ajustada a 244 días = (Producción de la lactancia (litros) /
(Fecha de secado – Fecha del parto)) * 244 días.</td>
                </tr>
                 --}}
                <tr>
                    <td>LACT. AJUSTADA 305 DÍAS</td>
                    <td style="text-align:left;">Es un indicador que nos permite comparar la productividad de los animales entre sí, esta viene dada por: Producción de leche ajustada a 305 días = (Producción de la lactancia (litros) /
(Días Reales de Lactancia)) * 305 días.</td>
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

        
</body>
    

</html>
