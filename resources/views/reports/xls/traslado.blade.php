<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>SISGA | Traslado de Pajuela</title>

        <!-- Fonts -->
        <!-- <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet"> -->

            <!-- CSS only -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">

    
        <!--<link rel="stylesheet" href="{{ env('APP_URL') }}/css/admin_custom.css"> -->
        <!-- Styles -->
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
                                Hasta: {{\Carbon\Carbon::parse($r_fahasta )->format('d-m-Y')}} 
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
        <div>
        <table class="table table-bordered">
            <thead>  
               <tr>
                    <th style="background-color:#9b9b9b; text-align: center;  width:3%">
                      #
                    </th>
                    <th style="background-color:#9b9b9b; text-align: center; width:15%;">
                        PAJUELA 
                    </th>
                    <th style="background-color:#9b9b9b; text-align: center; width:5%;">
                        CANTIDAD
                    </th>
                    <th style="background-color:#9b9b9b; text-align: center; width:8%;">
                      FECHA TRASLADO
                    </th>
                    <th style="background-color:#9b9b9b; text-align: center; width:15%">
                      DESTINO
                    </th>
                    <th style="background-color:#9b9b9b; text-align: center; width:15%">
                      OBSERVACIÓN 
                    </th>
               </tr>
            </thead>
                <tbody>
                @foreach($histSalidaPajuela as $salida)
                <tr>
                     <td style="text-align:center; width:3%"> 
                       {{$loop->iteration}}  
                    </td>
                    <td style="text-align:center; width:15%;"> 
                        {{$salida->serie}}
                    </td>
                    <td style="text-align:center; width:5%;">
                        {{$salida->cant}}
                    </td>
                    <td style="text-align:center; width:8%;">
                        @if(!is_null($salida->fechs))
                            {{\Carbon\Carbon::parse($salida->fechs)->format('d-m-Y')}}
                        @endif
                    </td>
                    
                    <td style="text-align:center; width:15%">
                        {{$salida->destino}}
                    </td>
                    <td style="padding-left: 10px;">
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
            
    </body>
</html>
