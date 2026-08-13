<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Ajuste Remanente Tanque</title>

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
                    Reporte: Ajuste Remanente Tanque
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
                    Reporte: Ajuste Remanente Tanque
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
                    @if(!is_null($r_tanque))
                        Tanque: {{$r_tanque}}
                    @endif
                   
                    @if(!is_null($r_fadesde) || !is_null($r_fahasta) )
                         Fecha: Desde {{\Carbon\Carbon::parse($r_fadesde )->format('d-m-Y')}} Hasta {{\Carbon\Carbon::parse($r_fahasta )->format('d-m-Y')}} 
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

                    @if($r_orden=="sg_resumen_salida_leches.fecha")
                       Fecha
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

{{-- Tabla de Registro --}}

<div class="row">
    <div class="col">
        <table class="table table-bordered">
            <tbody>
                 <tr>
                    <th colspan="7" style="background-color: #868585;text-align:center;">AJUSTE DE REMANENTES </th>
                </tr>
            </tbody>
        </table>
         @foreach($salidasDifManejo as $key => $salida)
            <table class="table table-bordered">
               
                <tbody>
                    <tr>
                        <th> {{$key}}</th> 
                    </tr>
                    <tr>
                        <th>#</th>
                        <th>FECHA AJUSTE</th>
                        <th>CANT. DISPONIBLE SALIDA</th>
                        <th>CANT. ENTREGADA</th>
                        <th>DIF. MANEJO</th>
                        <th>AJUSTE</th>
                        <th>OBSERVACIÓN</th> 
                    </tr>                    
                    @foreach($salida as $inf)
                        @foreach($ajusteReman as $ajuste)
                            @if($ajuste->fecha >= $inf->fecha)
                                <tr>
                                    <th>{{$loop->iteration}}</th>
                                    <th>{{\Carbon\Carbon::parse($ajuste->fecha)->format('d-m-Y')}}</th>
                                    <th>{{$inf->cant_salida}}</th>
                                    <th>{{$inf->cant_entregada}}</th>
                                    <th>{{$inf->difmanejo}}</th>
                                    <th>{{$ajuste->cant_ajustada}}</th>
                                    <th>{{$ajuste->observ}}</th> 
                                </tr>
                            @endif
                        @endforeach
                    @endforeach                
                </tbody>
            </table>

            
        @endforeach

    </div>
</div>
{{-- End Tabla--}}

<br>


{{-- End Tabla Leyenda--}}
<div class="row">
    <div class="resumen-data">
        <label class="content-resumen-data">Cant. de Registros: {{$cantregistro}} </label>
        <br>
    </div>
</div>

        
</body>
    

</html>
