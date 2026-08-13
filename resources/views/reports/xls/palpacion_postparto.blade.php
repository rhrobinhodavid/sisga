<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Series Próximas a Palpar (Post-Parto)</title>

        <!-- Fonts -->
        <!-- <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
        -->
        <!--<link rel="stylesheet" href="{{ env('APP_URL') }}/css/admin_custom.css"> -->
                <!-- CSS only -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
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
            }
            /**********************************/
            /*
            * Estilos De la tabla
            */
            th
            {
                text-align: center;
                vertical-align: middle;
               
                border: 1px solid #eaeaea;
               
                color: #333;
                
                padding-left: 26px;
                padding-right: 26px;
                margin-top: 160px;
                font-size: 12px;
            } 
           td
            {
                text-align: center; 
            }   
            .resumen-data 
            {
               
                /*background-color: #eaeaea;*/
                border:1px solid #aeaeae;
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
        <div>
            <div>
                <table class="table">
                    <thead>  
                       <tr>
                           <th style="text-align: left; font-size: 20px;">
                              Finca: {{$nombrefinca}}
                           </th>
                       </tr>
                    </thead>
                        <tbody>
                        <tr>
                            <td style="text-align:left;"> 
                                SISGA - Reporte: Series Próximas a Palpar (Post - Parto)
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align:left;"> 
                                {{\Carbon\Carbon::parse($fechadereporte)->format('d-m-Y, h:m:s')}}
                            </td>
                        </tr>  
                                                 
                    </tbody>
                </table>
                <!--<label class="title-report-name">Reporte: Servicios Registrados</label>-->
                <!--<label>{{ $fechadereporte }}</label>-->        
            </div>
            <div>
                <div>
                <table class="table">
                    <thead>  
                       <tr>
                           <th>
                              Serie 
                           </th>
                           <th>
                              N° Servicio
                           </th>
                           <th>
                              N° Partos
                           </th>
                           <th>
                              N° Abortos
                           </th>
                           <th>
                              Último Parto
                           </th>
                           <th>
                              Fecha
                           </th>
                           <th>
                              Toro/Pajuela
                           </th>
                           <th>
                              Fecha Registro
                           </th>
                           <th>
                              Evaluación
                           </th>
                           <th>
                              Diagnóstico
                           </th>
                           <th>
                              Próxima Cita
                           </th>
                       </tr>
                    </thead>
                        <tbody>
                        @foreach($palpacionPostParto as $item)
                        <tr>
                            <td style="text-align:center;"> 
                                {{$item->serie}}
                            </td>
                            <td style="text-align:center;">
                                {{$item->snro}}
                            </td>
                            <td style="text-align:center;">
                                {{$item->nparto}}
                            </td>
                            <td style="text-align:center;">
                                {{$item->abort}}
                            </td>
                            <td style="text-align:center;">
                                @if ( !is_null($item->fecup) )
                                {{\Carbon\Carbon::parse($item->fecup)->format('d-m-Y')}}
                                @endif
                            </td>
                            <td style="text-align:center;">
                                @if( !is_null($item->fecha) )
                                {{\Carbon\Carbon::parse($item->fecha)->format('d-m-Y')}}
                                @endif
                            </td>
                            <td style="text-align:center;">
                                {{$item->toro}}
                                {{$item->paju}}
                            </td>
                             <td style="text-align:center;">
                                @if(!is_null($item->fechr))
                                    {{\Carbon\Carbon::parse($item->fechr)->format('d-m-Y')}}
                                @endif
                            </td>
                             <td style="text-align:center;">
                                {{$item->eval}}
                            </td>
                            <td style="text-align:center;">
                                {{$item->nombre}}
                            </td>
                            <td style="text-align:center;">
                                @if( !is_null($item->prcita) )
                                    {{\Carbon\Carbon::parse($item->prcita)->format('d-m-Y')}}
                                @endif
                            </td>
                        </tr>  
                      @endforeach()                                        
                    </tbody>
                </table>
            </div>
            <br><br><br><br>
            <div class="row">
                <div class="resumen-data">
                    <label class="content-resumen-data">Cant. registro: {{$cantregistro}} </label>
                    <br>
                </div>
            </div>
 
        </div>
<!--<script type="text/javascript"> 
  window.addEventListener("load", window.print());
</script> -->
    </body>
</html>
