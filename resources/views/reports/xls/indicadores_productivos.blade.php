<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Reporte Indicadores</title>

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
                       <th rowspan="2" style="text-align: left; font-size: 10px; width:8%; border: none; background-color:#fff;">
                            <img class="card-img-top logo" src="{{asset($logoFinca)}}" alt="Logo de la Finca" width="110" height="50">
                           
                       </th>
                       <th style="text-align: left; font-size: 18px; padding-left: 13px; vertical-align: bottom; border: none; background-color: #fff;">
                          {{$finca->nombre}}
                       </th>
                       <th style="text-align: center; font-size: 20px; width:25%; border: none; background-color: #fff;">
                            
                            <img class="card-img-top logo1" src="{{asset($logoSistema)}}" alt="SISGA" width="90" height="50">
                        
                       </th>     
                </tr> 
                <tr>
                   <th style="text-align:left; font-size: 15px; padding-left: 13px; border: none; background-color: #fff;"> 
                        Reporte: Indicadores Productivos y Reproductivos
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
                        Reporte:  Indicadores Productivos y Reproductivos 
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
                            @if(!is_null($r_yearscontable))
                                Año Contable: {{$r_yearscontable}}
                            @endif 
                            @if(!is_null($r_years))
                                Año Calendario: {{$r_years}}
                            @endif 
                        </th>
                        <th style="text-align:center; padding-left: 5px; border: none; background-color: #fff;" > 
                           Fecha de Reporte: {{\Carbon\Carbon::parse($fechadereporte )->format('d-m-Y, h:m:s')}}
                        </th>
                </tr>
            </thead>
        </table>

    </div>
    <!--FIN DE CABECERA DEL REPORTE -->
        <div>
            
            <br>
            <table class="table">
                <thead>
                    <tr style="height: 20px">
                        <td colspan="4" style="font-weight:600; background-color: #9b9b9b;">INDICADORES REPRODUCTIVOS</td>
                    </tr>
                    <tr>
                        
                        <th style="text-align:center; background-color: #EAEAEA;">INDICADOR</th>
                        <th style="text-align:center; background-color: #EAEAEA;">VALOR OBTENIDO</th>
                        <th style="text-align:center; background-color: #EAEAEA;">VALOR ÓPTIMO ESPERADO</th>
                        <th style="text-align:center; background-color: #EAEAEA;">REFERENCIA</th>
                    </tr>  
                </thead>
                <tbody>
                    <tr>
                        <th style="text-align:left;">Tasa de Preñez en Finca (%)</th>
                
                        <td>{{$tasaPrenezFinca}}</td>
                        <td>[60 - 90] %</td>
                        <td>[1]</td>
                    </tr>

      
                    <tr>
                        <th style="text-align:left;">Tasa de Servicio Eficiente (%)</th>
                        @if($vientresServidas>0)
                           
                            <td>{{$tasaServicio}}</td>
                            <td>[60 - 70] %</td>
                        @else
                            <td colspan="2">Esta finca no posee información de servicios registrados</td>
                         @endif    
                        <td>[2]</td>
                    </tr>
                
                    <tr>
                        <th style="text-align:left;">Tasa de Partos (%)</th>
                        @if($nroPartos>0)
                        <td>{{$tasaPartosFinca}}</td>
                        <td>70 %</td>
                        @else
                            <td colspan="2">Esta finca no posee información de partos registrados</td>
                        @endif
                        <td>[3]</td>
                    </tr>
                    <tr>
                        <th style="text-align:left;">Prom IEP (días)</th>
                        @if($nroPartos>0)
                        <td>{{$promIEP}}</td>
                        <td>[380 - 395] días</td>
                        @else
                            <td colspan="2">Esta finca no posee información de partos registrados</td>   
                        @endif
                        <td>[4]</td>
                    </tr>
                    <tr>
                        <th style="text-align:left;">Prom IDA (días)</th>
                        @if($vientresPrenYears>0)

                        <td>{{$promIDA}}</td>
                        <td>[85 - 100] días</td>
                        @else
                            <td colspan="2">Esta finca no posee información de registro de preñez</td> 
                        @endif
                        <td>[5]</td>
                    </tr>

                    <tr>
                        <th style="text-align:left;">Tasa de Aborto (%)</th>
                        @if($vientresPrenYears>0)
            
                        <td>{{$tasaAborto}}</td>
                        <td> < 10 %</td>
                        @else
                            <td colspan="2">Esta finca no posee información de registro de preñez</td> 
                        @endif
                        <td>[6]</td>
                    </tr>

                    <tr>
                        <th style="text-align:left;">Servicios x PÑ</th>
                        @if($vientresPrenYears>0)
                        <td>{{$servicioPrenez}}</td>
                        <td>< 1,7</td>
                        @else
                          <td colspan="2">Esta finca no posee información de registro de preñez</td> 
                        @endif
                        <td>[7]</td>
                    </tr>

                    <tr>
                        <th style="text-align:left;">% Preñez al 1er Servicio</th>
                        @if($vientresServidas>0)
                        <td>{{$tasaPrePrimerServ}}</td>
                        <td>[50 - 60] %</td>
                        @else
                            <td colspan="2">Esta finca no posee información de servicios registrados</td> 
                        @endif
                        <td>[8]</td>
                    </tr>
                    

                    <tr>
                        <th style="text-align:left;">Pérdidas Prenatales E (%)</th>
                        @if($vientresPrenYears)
                        <td>{{$tasaPerdidasPrenatal}}</td>
                        <td> < 5 %</td>
                        @else
                            <td colspan="2">Esta finca no posee información de registro de preñez</td> 
                        @endif
                        <td>[9]</td>
                    </tr>
                </tbody>
            </table>
            <br>
        </div>
        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th colspan="3" style="font-weight:600; background-color: #9b9b9b;">INDICADORES PREÑEZ POR TIPOLOGÍA</th>
                    </tr>
                    <tr>
                        <th style="font-weight:600; background-color: #eaeaea;"></th>
                        <th style="font-weight:600; background-color: #eaeaea;">CANTIDAD</th>
                        <th style="font-weight:600; background-color: #eaeaea;">%</th>
                    </tr>
                    @foreach($prenezTipo as $name => $value)
                    <tr>
                        <th>{{$name}}</th>
                        <th>{{$value}}</th>
                        <th>
                           @if($vientresPrenYears>0) 
                             {{ round(($value/$vientresPrenYears)*100,2)}}
                           @endif 
                        </th>
                    </tr>
                    @endforeach
                    
                    <tr>
                        <th>TOTAL</th>
                        <th>{{$vientresPrenYears}}</th>
                        
                    </tr>
                </tbody>
            </table>
        </div>       
        
        <div class="col-6"> 
            <table class="table table-bordered">
                <thead>
                    
                </thead>
                <tbody>
                      <tr style="height: 20px">
                        <td colspan="8" style="font-weight:600; background-color: #9b9b9b;">INDICADORES DESTETES [10]</td>
                    </tr>
                    <tr>
                        <th style="background-color: #eaeaea;"></th>
                        <th style="background-color: #eaeaea;">H</th>
                        <th style="background-color: #eaeaea;">M</th>
                        <th style="background-color: #eaeaea;">TOTAL</th>
                    </tr>
                    @if($totalNacYears>0)
                    <tr>
                        <th style="text-align:left;">NRO. NACIMIENTOS</th>
                        <td>{{$hemNacYears}}</td>
                        <td>{{$macNacYears}}</td>
                        <td>{{$totalNacYears}}</td>
                    </tr>
                    <tr>
                        <th style="text-align:left;">NRO. DESTETES</th>
                        <th>{{$hemDestetadas}}</th>
                        <th>{{$macDestetados}}</th>
                        <th>{{$totalDestete}}</th>
                    </tr>
                    <tr>
                        <th style="text-align:left;">% DESTETES</th>
                        <th>{{$percentDesteteHem}}</th>
                        <th>{{$percentDesteteMac}}</th>
                        <th>{{$percentTotalDestete}}</th>
                    </tr>
                    @else
                    <tr>
                        <th colspan="4"> No se encontraron registros para este indicador</th>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>


        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th colspan="2" style="font-weight:600; background-color: #9b9b9b;">INDICADORES PRODUCTIVOS</th>
                    </tr>
                    @if($lecas->count()>0)
                    <tr>
                        <th style="background-color: #eaeaea;">
                            POR VIENTRES
                        </th>
                        <th style="background-color: #eaeaea;">
                            CANTIDAD
                        </th>
                    </tr>
                    <tr>
                        <th style="text-align: left;">
                            CANT. VIENTRES LACTANCIA
                        </th>
                        <td>
                           {{$vientresLactancia}}
                        </td>
                    </tr>
                    <tr>
                        <th style="text-align: left;">
                            PROMEDIO. PRODUCCIÓN X VIENTRE
                        </th>
                        <td>
                            {{$promProdccVientre}}
                        </td>
                    </tr>
                    <tr>
                        <th style="text-align: left;">
                            PROMEDIO. PRODUCCIÓN AM
                        </th>
                        <td>
                            {{$promProdccAM}}
                        </td>
                    </tr>
                    <tr>
                        <th style="text-align: left;">
                            PROMEDIO. PRODUCCIÓN PM
                        </th>
                        <td>
                            {{$promProdccPM}}
                        </td>
                    </tr>
                    @else
                    <tr>
                        <td colspan="2">No se encontraron registros para este indicador</td>
                    </tr>
                    @endif

                     @if($lecrs->count()>0)
                    <tr>
                        <th style="background-color: #eaeaea;">
                            POR REBAÑO
                        </th>
                        <th style="background-color: #eaeaea;">
                            CANTIDAD (L)
                        </th>
                    </tr>
                    <tr>
                        <th style="text-align: left;">
                            PRODUCCIÓN AM (L)
                        </th>
                        <td>
                        {{$prodAM}}
                        </td>
                    </tr>
                    <tr>
                        <th style="text-align: left;">
                            PRODUCCIÓN PM (L)
                        </th>
                        <td>
                         {{$prodPM}}
                        </td>
                    </tr>
                    <tr>
                        <th style="text-align: left;">
                            PRODUCCIÓN TOTAL (L)
                        </th>
                        <td>
                            {{$prodTotalYear}}
                        </td>
                    </tr>
                    <tr>
                        <th style="text-align: left;">
                            ÍNDICE LECHERO
                        </th>
                        <td>
                            @if(($vientresLactancia>0) && !is_null($diasdelactancia))
                                {{$indiceLech}} Litros/Vientres/Días
                            @endif
                        </td>
                    </tr>
                    @else
                    <tr>
                        <td colspan="2">No se encontraron registros para este indicador</td>
                    </tr>
                    @endif



                   
                </tbody>
            </table>
        </div>

        <div>
            <br><br>
            <div>
                <table class="table">
                    <thead>
                        <tr>
                            <td></td>
                            <th style="text-align:center; font-weight:600; background-color: #9b9b9b;">
                                 Referencia
                            </th>
                            <th style="text-align:center; font-weight:600; background-color: #9b9b9b;">
                                Descripción
                            </th>
                            <td></td>
                        </tr>
                    </thead>
                    <tbody>
                        
                         <tr>
                            <td></td>
                            <td style="text-align:center;">
                                [1]
                            </td>
                            <td style="text-align:justify;">
                                Se expresa en porcentaje (%) la proporción de vientres que quedan preñadas en un período, éste viene calculado en año calendario o año contable. Para su estimación se tiene; Tasa de Preñez en Finca (%) = (Vientres Preñados/Nro Vientres Aptos)*100
                            </td>
                            <td></td>
                        </tr>
                    
                        <tr>
                            <td></td>
                            <td style="text-align:center;">
                                [2]
                            </td>
                            <td style="text-align:justify;">
                                Es la cantidad de servicios que resultan en preñez; Este indicador se estima de la siguiente manera; Tasa de Servicio (%) = (Vientres Servidos que resultan Preñadas / Nro Vientres en Servicio)*100
                            </td>
                            <td></td>
                        </tr>

                           <tr>
                            <td></td>
                            <td style="text-align:center;">
                                [3]
                            </td>
                            <td style="text-align:justify;">
                                La tasa de parto, es el porcentaje de vientres que efectivamente paren en un período determinado. Este indicador se estima de la siguiente manera; Tasa de Parto (%) = (Nro Partos  / Nro Vientres Aptos)*100
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td style="text-align:center;">
                                [4]
                            </td>
                            <td style="text-align:justify;">
                                Intervalo de Parto Promedio, es la suma de todos los intervalos desde el parto hasta el siguiente, se estima de la siguiente manera; Prom IEP (días) = &Sigma;(Intervalo parto (dias))/N° Partos.
                            </td>
                            <td></td>
                        </tr>
                
                        <tr>
                            <td></td>
                            <td style="text-align:center;">
                                [5]
                            </td>
                            <td style="text-align:justify;">
                                Es la suma de los días que transcurre desde el momento del parto hasta lograr que el mismo vientre quede preñado de nuevo | Prom Días Abierto (días) = &Sigma;(Intervalo de Dias Abiertos (dias))/N° Vientres Preñados
                            </td>
                            <td></td>
                        </tr>

                        <tr>
                            <td></td>
                            <td style="text-align:center;">
                                [6]
                            </td>
                            <td style="text-align:justify;">
                               La tasa de aborto; es la proporción de gestaciones que no llegan a término. Es importante mencionar que un alto porcentaje puede indicar problemas de salud o manejo. Para su estimación debe realizarse de la siguiente manera. Tasa de Aborto (%) = (Nro. Abortos/ Nro de Preñeces)*100
                            </td>
                            <td></td>
                        </tr>

                         <tr>
                            <td></td>
                            <td style="text-align:center;">
                                [7]
                            </td>
                            <td style="text-align:justify;">
                                Es el número de servicios realizados para lograr una preñez | Nro. Serv x Preñez = Nro. Total de Servicios/N° Vientres Preñados | Se considera un problema cuando ésta cantidad excede los 2,5
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td style="text-align:center;">
                                [8]
                            </td>
                            <td style="text-align:justify;">
                                Es el número de vientres preñados al primer servicios. | (Nro. vientres preñados al 1er Serv * 100)/Nro de Vientres Servidos | Se considera un problema cuando se obtienen valores menores a 40% al primer servicio.
                            </td>
                            <td></td>
                        </tr>
                         <tr>
                            <td></td>
                            <td style="text-align:center;">
                                [9]
                            </td>
                            <td style="text-align:justify;">
                                Es el número de vientres que no parieron, del total de los vientres confirmados preñados previamente, Esta viene estimada con ((Nro. Abortos + Nro. Nacimientos Muertos + Gestaciones No Culminadas)/Nro. series preñadas)* 100) | Se considera un problema cuando se obtienen valores mayores a 10%.
                            </td>
                            <td></td>
                        </tr>
                        
                         <tr>
                            <td></td>
                            <td style="text-align:center;">
                                [10]
                            </td>
                            <td style="text-align:justify;">
                                Se refiere a aquellas crías que nacen y logra alcanzar el destete divido entre el número total de crías nacidos vivo en un año contable| Destete (%) = ((Nro Crías Destetados * 100)/Crías nacidas vivas )*100
                            </td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </body>
</html>
