<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Reporte Vientres Pre Servidas</title>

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
                        Reporte: Vientres Pre Servidas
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
                        Reporte: Vientres Pre Servidas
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

                        @if(!is_null($r_lotestrategico))
                            Lote Estratégico: {{$r_lotestrategico}}
                        @endif

                        @if(!is_null($r_fadesde) || !is_null($r_fahasta) )
                             Fecha: Desde {{\Carbon\Carbon::parse($r_fadesde )->format('d-m-Y')}} Hasta {{\Carbon\Carbon::parse($r_fahasta )->format('d-m-Y')}} 
                        @endif 

                        @if(!is_null($r_raza))
                            Raza: {{$r_raza}}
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
                            Nro. Chip
                        @endif 
                        @if($r_orden=="sganims.lprod")
                            Lote Producción
                        @endif 
                        @if($r_orden=="sganims.nombrelote")
                            Lote Estratégico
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
                          <th colspan="7">DATOS DEL ANIMAL</th>
                          <th colspan="6">DATOS REPRODUCTIVO</th>
                          <th colspan="6">DIAGNÓSTICO ACTUAL</th>
                          <th colspan="6">DIAGNÓSTICO ANTERIOR</th>
                          <th colspan="4">ÚLTIMO PESAJE</th>
                          <th colspan="2">UBICACIÓN</th>
                     </tr>
                     <tr>
                        
                        <th style="background-color: #9b9b9b;text-align:center;">
                            #
                        </th>
                        
                        <th style="background-color: #9b9b9b;text-align:center;">
                            SERIE
                        </th>
                        
                        <th style="background-color: #9b9b9b;text-align:center;">
                            NRO. CHIP  
                        </th>
                        
                        <th style="background-color: #9b9b9b;text-align:center;">
                            TIPO   
                        </th>
                        
                        <th style="background-color: #9b9b9b;text-align:center;">
                            RAZA             
                        </th>
                        
                        <th style="background-color: #9b9b9b;text-align:center;">
                            A-M 
                        </th>
                        <th style="background-color: #9b9b9b;text-align:center;">
                            P ACTUAL (Kg)                     
                        </th> 
                        
                        <th style="background-color: #9b9b9b;text-align:center;">
                            NRO. SERV 
                        </th>

                        <th style="background-color: #9b9b9b;text-align:center;">
                            ÚLT. SERV    
                        </th>
                        
                        <th style="background-color: #9b9b9b;text-align:center;">
                            NRO. PARTO 
                        </th>
                        
                        <th style="background-color: #9b9b9b;text-align:center;">
                           
                            ÚLT. PARTO 
                        </th>
                        
                        <th style="background-color: #9b9b9b; text-align:center;">
                            IEP 
                        </th>
                        
                        <th style="background-color: #9b9b9b; text-align:center;">
                            IDA 
                        </th>

                        <th style="text-align:center; background-color: #EAEAEA;">
                            F. DIAG        
                        </th>
                        
                        <th style="text-align:center; background-color: #EAEAEA;">
                            RESP 
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            Dx
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            ESTÁTUS Dx 
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            PATOL 
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            OBSERVACIÓN 
                        </th>

                         <th style="text-align:center; background-color: #EAEAEA;">
                            F. DIAG        
                        </th>
                        
                        <th style="text-align:center; background-color: #EAEAEA;">
                            RESP 
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            Dx
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            ESTÁTUS Dx 
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            PATOL 
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            OBSERVACIÓN 
                        </th>

                        <th  style="text-align:center; background-color: #EAEAEA;">
                           ÚLT. PESAJE                    
                        </th>
                        <th  style="text-align:center; background-color: #EAEAEA;">
                            PROD. TOTAL (L)
                        </th>
                        <th  style="text-align:center; background-color: #EAEAEA;">
                            LACT. ACUM (L)
                        </th>
                        <th  style="text-align:center; background-color: #EAEAEA;">
                            DÍAS ACUM.
                        </th>


                        <th style="background-color: #EAEAEA;text-align:center;">
                            L. PROD                     
                        </th>

                        <th style="background-color: #EAEAEA;text-align:center;">
                            L.  ESTRAT.        
                        </th> 

                    </tr> 
                     @foreach($preServidas as $item) 
                     <tr>
                        <td style="background-color: #fff;text-align:center;">
                            {{$loop->iteration}}
                        </td>
                        <td style="background-color: #fff;text-align:center;">
                            {{$item->serie}}
                        </td>
                        <td style="background-color: #fff;text-align:center;">
                            {{$item->chipt_id}}
                        </td>
                        <td style="background-color: #fff;text-align:center;">
                            {{$item->nomenclatura}}   
                        </td>
                        <td style="background-color: #fff;text-align:center;">
                            {{$item->nombreraza}}             
                        </td>
                        <td style="background-color: #fff;text-align:center;">
                            {{$item->anho. "-". $item->mes}}
                        </td>
                        <td  style="background-color: #fff;text-align:center;">
                            {{$item->pesoactual}}                    
                        </td> 
                        <td style="background-color: #fff;text-align:center;">
                            {{$item->nservi}}
                        </td>
                        <td style="background-color: #fff;text-align:center;"> 
                            @if(!is_null($item->fecus))
                                {{\Carbon\Carbon::parse($item->fecus)->format('d-m-Y')}}
                            @endif
                        </td>
                        <td style="background-color: #fff;text-align:center;">
                            {{$item->npartorepor}}
                        </td>
                        <td style="background-color: #fff;text-align:center;">
                            @if(!is_null($item->fecup))
                               {{\Carbon\Carbon::parse($item->fecup)->format('d-m-Y')}}
                            @endif    
                        </td>
                        <td style="background-color: #fff; text-align:center;">
                            {{$item->intestpar}}
                        </td>
                        <td style="background-color: #fff; text-align:center;">
                            @if(is_null($item->pre_culminada))
                               ({{$item->intdiaabi}})
                            @else
                                [{{$item->idacal}}]
                            @endif
                        </td>
                        
                        @if($item->sgpalps->count()>0)
                            @foreach($item->sgpalps as $ultsdiag)
                                @if($loop->iteration < 3)  
                                    <td style="text-align:center; background-color: #fff;">
                                       
                                        @if(!is_null($ultsdiag->fechr))
                                            {{\Carbon\Carbon::parse($ultsdiag->fechr)->format('d-m-Y')}}
                                        @endif    
                                            
                                    </td>
                                                
                                    <td style="text-align:center; background-color: #fff;">
                                        
                                        {{$ultsdiag->resp}}
                                          
                                    </td>
                                    <td style="text-align:center; background-color: #fff;">
                                         
                                        @foreach($diagnosticos as $diag)
                                            @if($ultsdiag->id_diagnostico==$diag->id_diagnostico)
                                            {{$diag->nombre}}
                                            @endif
                                        @endforeach
                                        
                                    </td>
                                    <td style="text-align:center; background-color: #fff;">
                                        {{$ultsdiag->diagnostico_status}}
                                    </td>
                                    <td style="text-align:center; background-color: #fff;">
                                        {{$ultsdiag->patologia}} 
                                    </td>
                                    <td style="text-align:center; background-color: #fff;">
                                        {{$ultsdiag->eval}}
                                    </td>
                                @endif
                            @endforeach
                        @else
                            <td style="text-align:center; background-color: #fff;">
                            </td>
                                                
                            <td style="text-align:center; background-color: #fff;">
                            </td>
                            <td style="text-align:center; background-color: #fff;">                                        
                            </td>
                            <td style="text-align:center; background-color: #fff;">
                            </td>
                            <td style="text-align:center; background-color: #fff;">
                            </td>
                            <td style="text-align:center; background-color: #fff;">
                            </td>
                            <td style="text-align:center; background-color: #fff;">
                            </td>
                            <td style="text-align:center; background-color: #fff;">
                            </td>
                            <td style="text-align:center; background-color: #fff;">                                 
                            </td>
                            <td style="text-align:center; background-color: #fff;">
                            </td>
                            <td style="text-align:center; background-color: #fff;">
                            </td>
                            <td style="text-align:center; background-color: #fff;">
                            </td>
                        @endif    

                     
                        @if(!is_null($item->ultpesLeche))    
                            <td  style="text-align:center; background-color: #fff;">
                               
                               @if(!is_null($item->ultpesLeche))
                                    {{\Carbon\Carbon::parse($item->ultpesLeche)->format('d-m-Y')}}
                               @endif 
                                               
                            </td>
                            <td  style="text-align:center; background-color: #fff;">
                                   
                                {{$item->lttotal}}
                              
                            </td>
                            <td  style="text-align:center; background-color: #fff;">
                               
                                {{$item->lactancia_acumulada}}
                          
                            </td>
                            <td  style="text-align:center; background-color: #fff;">
                                 
                                {{$item->dias_acumulado}}
                               
                            </td>
                        @else
                            <td  style="text-align:center; background-color: #fff;">
                                            
                            </td>
                            <td  style="text-align:center; background-color: #fff;">
                               
                            </td>
                            <td  style="text-align:center; background-color: #fff;">
                               
                            </td>
                            <td  style="text-align:center; background-color: #fff;">
                               
                            </td>
                        @endif  

                        <td style="background-color: #fff;text-align:center;">
                            {{$item->lprod}}                    
                        </td>
                        <td style="background-color: #fff;text-align:center;">
                            {{$item->nombrelote}}        
                        </td> 
                    @endforeach 
                 </tbody>
             </table>
               
        </div>
    </div>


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
                    <td>IDA</td>
                    <td style="text-align:left;">Intervalos de Días Abiertos: Expone la cantidad de días que han transcurrido desde que el vientre parió hasta su próxima preñez, para este caso se denota entre "[]", en caso de que el vientre presente una preñez, muestra entre "()" la cantidad de días que tuvo abierta antes de su preñez</td>
                </tr>
                <tr>
                    <td>IEP</td>
                    <td style="text-align:left;">Intervalos entre partos: Expone la cantidad de días que han transcurrido entre un parto y otro</td>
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
                    <td>Dx</td>
                    <td style="text-align:left;">Expone el diagnóstico valorado por el profesional veterinario</td>
                </tr>
                <tr>      
                    <td>
                      ESTATÚS Dx:   
                    </td> 
                    <td style="text-align: left;">
                      Es un indicador que permite identificar el tipo de preñez diagnosticada, es decir, si se trata de una confirmación de preñez o de una preñez nueva.   
                    </td>                                  
                </tr>
                <tr>      
                    <td>
                     CONFIRMACIÓN DE PREÑEZ (CP):     
                    </td>
                    <td style="text-align: left;">
                     este indicador expresa que la preñez diagnosticada es una confirmación del tiempo de gestación que posee la serie.      
                    </td>                                  
                </tr>
                <tr>      
                    <td>
                     NUEVA PREÑEZ (NP): 
                    </td>  
                    <td style="text-align: left;">
                     Nueva Preñez, este indicador expresa que la preñez diagnosticada se trata de un nuevo tiempo de gestación o nueva preñez. 
                    </td>                                  
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="row">
    <div class="col">
        <table class="table table-bordered">
          
            <tbody>
                @foreach($diagnosticos as $item)
                <tr>
                    <td>{{$item->nombre}}</td>
                    <td style="text-align:left;">{{$item->descrip}}</td>
                </tr>
                @endforeach
                
            </tbody>
        </table>
    </div>
</div>


<div class="row">
    <div class="resumen-data">
        <label class="content-resumen-data">Cant. de Vientres: {{$cantregistro}} </label>
        <br>
       
    </div>
</div>

        
</body>
    

</html>
