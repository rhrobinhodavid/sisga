<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Reporte Analítico de Producción</title>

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
                          
                                <img class="card-img-top logo" src="{{URL::asset($logoFinca) }}">
                           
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
                        Reporte: Analítico de Producción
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
                        Reporte: Analítico de Producción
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
                       Serie (s): {{$r_serie}}
                       @endif
                       
                       @if(!is_null($r_loteProd))
                       Lote de Ordeño: {{$r_loteProd}}
                       @endif

                       @if(!is_null($r_potrero))
                       Potrero: {{$r_potrero}}
                       @endif

                       @if(!is_null($r_dia1) || !is_null($r_dia2) || !is_null($r_dia3) )
                       Día: {{$r_dia1}} | {{$r_dia2}} | {{$r_dia3}}  
                       @endif

                       @if(!is_null($r_humedad))
                       Humedad (%): {{$r_humedad}}
                       @endif

                       @if(!is_null($r_temperatura))
                       Temperatura (°C): {{$r_temperatura}}
                       @endif

                       @if(!is_null($r_alimento))
                        Nutrición: {{$r_alimento}}
                       @endif

                        @if(!is_null($r_fadesde) || !is_null($r_fahasta) )
                             Fecha: Desde {{\Carbon\Carbon::parse($r_fadesde )->format('d-m-Y')}} Hasta {{\Carbon\Carbon::parse($r_fahasta )->format('d-m-Y')}} 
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
                        @if($r_orden=="sglecas.fecha")
                            Fecha de producción
                        @endif 
                        @if($r_orden=="sglecas.lttotal")
                            Producción Total
                        @endif 
                        @if($r_orden=="sglecas.lt_am")
                            Producción AM
                        @endif
                        @if($r_orden=="sglecas.lt_pm")
                            Producción PM
                        @endif
                        @if($r_orden=="sglecas.difdia")
                            Diferencia de Días
                        @endif 
                        @if($r_orden=="sglecas.lactancia_acumulada")
                            Lactancia Acumulada
                        @endif 
                        @if($r_orden=="sglecas.dias_acumulado")
                            Días Acumulados
                        @endif 
                        @if($r_orden=="sglecas.lactancia_estimada")
                            Lactancia Estimada
                        @endif
                        @if($r_orden=="sglecas.cant_pezones")
                            Cantidad de Pezones
                        @endif 
                        @if($r_orden=="sglecas.dias_tipo")
                            Días Tipo
                        @endif 
                        @if($r_orden=="sglecas.humedad")
                            Humedad
                        @endif 
                        @if($r_orden=="sglecas.temperatura")
                            Temperatura
                        @endif 
                        @if($r_orden=="sglecas.potrero_id")
                            Potrero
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

            @foreach($prodLacteaGrup as $key => $regProd)
            <table class="table table-bordered">
               
                <tbody>
                    @foreach($datoSerie as $dato)
                        @if($dato->serie==$key)
                            <tr>
                                <th style="background-color: #9b9b9b;text-align:center;">
                                    SERIE 
                                </th>
                                <td style="background-color: #fff;text-align:center;">
                                    {{$key}}
                                </td>
                                <td style="background-color: #fff;text-align:center;">
                                    {{$dato->chipt_id}}
                                </td>
                            </tr>    
                            <tr>
                                <th style="background-color: #fff;text-align:center;">
                                    TIPOLOGÍA: {{$dato->tipo}}                    
                                </th>
                                <th style="background-color: #fff;text-align:center;">
                                    TIEMPO DE LACT: 
                                    @if(!is_null($dato->fechasecado))
                                        {{\Carbon\Carbon::parse($dato->fecup)->diffInDays($dato->fechasecado)}}
                                    @else
                                        {{$dato->tiempolact}}
                                    @endif
                                </th>
                                <th style="background-color: #fff;text-align:center;">
                                    A-M: {{''.$dato->edad.''}}
                                </th>
                                <th style="background-color: #fff;text-align:center;">

                                    ÚLT. SERV: 
                                        @if (!is_null($dato->fecus))
                                            {{\Carbon\Carbon::parse($dato->fecus)->format('d-m-Y')}}
                                        @endif
                                </th>
                                <th style="background-color: #fff;text-align:center;">
                                    ÚLT. PARTO: 
                                        @if (!is_null($dato->fecup))
                                            {{\Carbon\Carbon::parse($dato->fecup)->format('d-m-Y')}}
                                        @endif
                                </th>
                                <th style="background-color: #fff; text-align:center;">
                                    IEP: {{$dato->intestpar}}
                                </th>
                                <th style="background-color: #fff; text-align:center;">
                                    IDA: {{$dato->intdiaabi}}
                                </th>
                                <th colspan="2" style="background-color: #fff;text-align:center;">
                                    INGRESO LOTE PROD: 
                                        @if (!is_null($dato->fecprod))
                                            {{\Carbon\Carbon::parse($dato->fecprod)->format('d-m-Y')}}
                                        @endif
                                </th>
                                <th colspan="4" style="background-color: #fff;text-align:center;">
                                    LOTE PROD: {{$dato->lprod}}                    
                                </th> 
                                <th colspan="4" style="background-color: #fff;text-align:center;">
                                    FECHA SECADO:  
                                        @if (!is_null($dato->fechasecado))
                                            {{\Carbon\Carbon::parse($dato->fechasecado)->format('d-m-Y')}}
                                        @endif                
                                </th> 
                            </tr>
                        @endif
                    @endforeach            
                </tbody>
            </table>

             <table class="table table-bordered">
                
                <tbody>

                    <tr>
                        <th style="text-align:center;">
                          #
                        </th>
                        
                        <th  style="text-align:center; background-color: #EAEAEA;">
                           FECHA                    
                        </th>
                        <th  style="text-align:center; background-color: #EAEAEA;">
                            PROD. AM (L)
                        </th>
                        <th  style="text-align:center; background-color: #EAEAEA;">
                            PROD. PM (L)
                        </th>
                        <th  style="text-align:center; background-color: #EAEAEA;">
                            PROD. TOTAL
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;" >
                            LACT. EST
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;" >
                            LACT. ACUM
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;" >
                            PEZONES ACT
                        </th>
                        <th  style="text-align:center; background-color: #EAEAEA;">
                            DIF DÍA
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            DÍAS ACUM
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            POTRERO
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                           DÍA TIPO 
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            TEMP °C
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            HUMEDAD %
                        </th>
                        
                        <th style="text-align:center; background-color: #EAEAEA;">
                            CICLO
                        </th>

                        <th style="text-align:center; background-color: #EAEAEA;">
                            PESAJE NRO
                        </th>
                        
                        <th style="text-align:center; background-color: #EAEAEA;">
                            NUTRICIÓN
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            OBSERVACIÓN
                        </th>
                    </tr>  
                    
                @foreach($regProd as $prod)
                <tr>
                    <td style="text-align:center;">
                      {{$loop->iteration}}
                    </td>
                    <td  style="text-align:center;">
                         
                        @if (!is_null($prod->fecha))
                            {{\Carbon\Carbon::parse($prod->fecha)->format('d-m-Y')}}
                        @endif 

                    </td>
                    <td  style="text-align:center;">
                        {{$prod->lt_am}}
                    </td>
                    <td  style="text-align:center;">
                        {{$prod->lt_pm}}
                    </td>
                    <td  style="text-align:center;">
                        {{$prod->lttotal}}
                    </td>
                    <td style="text-align:center;" >
                        {{$prod->lactancia_estimada}}
                    </td>
                    <td style="text-align:center;" >
                        {{$prod->lactancia_acumulada}}
                    </td>
                    <td style="text-align:center;" >
                        {{$prod->cant_pezones}}
                    </td>
                    <td style="text-align:center;" >
                        {{$prod->difdia}}
                    </td>
                    <td style="text-align:center;" >
                        {{$prod->dias_acumulado}}
                    </td>
                    <td  style="text-align:center;">
                         {{$prod->nombre}}
                    </td>

                    <td style="text-align:center;">
                        {{$prod->dia_tipo}}
                    </td>
                    <td style="text-align:center;" >
                        {{$prod->temperatura}}
                    </td>
                    <td style="text-align:center;" >
                        {{$prod->humedad}}
                    </td>
                    <td style="text-align:center;" >
                        {{$prod->nro_ciclo}}
                    </td>
                    <td style="text-align:center;" >
                        {{$prod->nro_pesaje}}
                    </td>
                    <td style="text-align:center;" >
                        {{$prod->product_gen}} [{{$prod->cant_gen}}] |
                        {{$prod->product_esp}} [{{$prod->cant_esp}}] 
                    </td>
                    <td style="text-align:center;" >
                        {{$prod->obser}}
                    </td>
                </tr>  
                @endforeach
                 <tr>
                    <th colspan="4"  style="text-align:center; background-color: #EAEAEA;">
                        PRODUCCIÓN PROMEDIO
                    </th>
                    <td>
                      {{round($regProd->avg('lttotal'),2)}}
                    </td>
                </tr>                                       
                </tbody>
            </table>
            @endforeach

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
                         ESTADÍSTICA DE LACTANCIA
                     </th>
                 </tr>
                 <tr>
                     <th style="text-align:center; background-color: #EAEAEA;">
                         
                     </th>
                     <th style="text-align:center; background-color: #EAEAEA;">
                         PROM A.M (L)
                     </th>
                     <th style="text-align:center; background-color: #EAEAEA;">
                         PROM P.M (L)
                     </th>
                     <th style="text-align:center; background-color: #EAEAEA;">
                         PROM TOTAL (L)
                     </th>
                     <th style="text-align:center; background-color: #EAEAEA;">
                         PROM LACT ACUMULADA (L)
                     </th>
                     <th style="text-align:center; background-color: #EAEAEA;">
                         PROM DE PEZONES ACT
                     </th>
                </tr>
                <tr>
                     <th style="text-align:center;">
                        POR ANIMAL
                     </th>
                     <th style="text-align:center;">
                         {{round($promAM,2)}}
                     </th>
                     <th style="text-align:center;">
                         {{round($promPM,2)}}
                     </th>
                     <th style="text-align:center;">
                         {{round($promTl,2)}}
                     </th>
                     <th style="text-align:center;">
                         {{round($promAc,2)}}
                     </th>
                     <th style="text-align:center;">
                         {{round($promPz,2)}}
                     </th>
                 </tr>
             </tbody>
         </table>
    </div>
</div>   
{{--End. Estadistica --}}

<br>
{{-- Pesaje Ajustado en 244 y 305 Dias --}}


<br>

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
                    <td>P. AM</td>
                    <td style="text-align:left;">Expone la cantidad de litros de leche que se producen en horario A.M., para una fecha de registro</td>
                </tr>
                <tr>
                    <td>P. PM</td>
                    <td style="text-align:left;">Muestra la cantidad de litros de leche que se producen en horario P.M., para una fecha de registro</td>
                </tr>
                <tr>
                    <td>P. TOTAL</td>
                    <td style="text-align:left;">Expresa la cantidad total de litros de leche que se producen por fecha de registro, y viene dada por la sumatoria de los valores A.M. y P.M.</td>
                </tr>
                <tr>
                    <td>LACT. ACUMULADA</td>
                    <td style="text-align:left;">Muestra  la cantidad de litros de leche que una serie o vientre va acumulando en cada pesaje de leche que se realiza en su tiempo de lactancia.</td>
                </tr>
                <tr>
                    <td>NUTRICIÓN</td>
                    <td style="text-align:left;">Es un indicador que nos permite visualizar el tipo de alimento y las cantidades que se le ha suministrado al animal, ya sea por; nutrición general, específica o ambas. La misma puede leerse de la siguiente forma ej: Alimento A, Alimento B  [Cantidad Alimento A -  Cantidad Alimento B], despues de la barra "|" signifca que al animal recibió especificamente un tipo de alimentación, adicional a la nutrición general a la hora de su ordeño. </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="row">
    <div class="resumen-data">
        <label class="content-resumen-data">Cant. de Vientres: {{$nroVientre}} </label>
        <br>
        <label class="content-resumen-data">Cant. de Registros: {{$cantregistro}} </label>
        <br>
    </div>
</div>

        
</body>
    

</html>
