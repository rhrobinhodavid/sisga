<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>SISGA | Catálogo de Pajuela</title>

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
                        <!--<img class="card-img-top logo" src="{{asset($finca->url_logo) }}">
                      
                        <img class="card-img-top logo" src="{{public_path().$logoFinca}}" alt="Logo de la Finca" width="110" height="50">-->

                        <img class="card-img-top logo" src="{{asset($logoFinca)}}" alt="Logo de la Finca" width="110" height="50">
                       
                   </th>
                   <th style="text-align: left; font-size: 18px; padding-left: 13px; vertical-align: bottom; border: none; background-color: #fff;">
                      {{$finca->nombre}}
                   </th>
                   <th style="text-align: center; font-size: 20px; width:25%; border: none; background-color: #fff;">
                        <!--
                            <img class="card-img-top logo1" src="{{public_path().'/imagenes/sisga_logo.png'}}" alt="SISGA" width="90" height="50">-->
                            <img class="card-img-top logo1" src="{{asset($logoSistema)}}" alt="SISGA" width="90" height="50">
                    
                   </th>     
                </tr> 
                <tr>
                   <th style="text-align:left; font-size: 15px; padding-left: 13px; border: none; background-color: #fff;"> 
                        Reporte: Catálogo de Pajuela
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
                        Reporte: Catálogo de Pajuela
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
                        @if(!is_null($r_raza))
                            Raza: {{$r_raza}} 
                        @endif 

                        @if(!is_null($r_desde))
                            Desde: {{$r_desde}} 
                        @endif
                        @if(!is_null($r_hasta))
                            Hasta: {{$r_hasta}} 
                        @endif
                        @if(!is_null($r_obser))
                            Observación: {{$r_obser}} 
                        @endif
                        @if(!is_null($r_obser))
                            Observación: {{$r_obser}} 
                        @endif
                        @if(!is_null($r_sexada))
                            Sexada: {{$r_sexada}} 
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
                           Código de Pajuela
                        @endif
                        @if($r_orden=="nombreraza")
                           Raza
                        @endif
                        @if($r_orden=="nomb")
                           Nombre Corto de Pajuela
                        @endif 
                        @if($r_orden=="fecr")
                            Fecha de Registro
                        @endif 
                        @if($r_orden=="fnac")
                           Fecha de Nacimiento
                        @endif 
                        @if($r_orden=="mini")
                            Cantidad de Entrada
                        @endif 
                        @if($r_orden=="maxi")
                            Cantidad de Salida
                        @endif 
                        @if($r_orden=="cant")
                           Cantidad Disponible
                        @endif 
                         @if(!is_null($r_sexada))
                            Sexada: {{$r_sexada}} 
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
                <tr>
                        <th style="text-align:left; border: none; background-color: #fff;">
                            Stock Tipo: 
                        </th>
                        <th colspan="2" style="text-align:left; border: none; background-color: #fff;">
                            @if($tipe==2)
                                No Disponible
                            @endif 
                            @if($tipe==1)
                                Disponible 
                            @endif 
                            @if($tipe==0)
                                Todo 
                            @endif 
                        </th>
                </tr>
            </thead>
        </table>
    </div>
    <!--FIN DE CABECERA DEL REPORTE -->   
    <div>
        <div class="main-table">
           <table class="table table-bordered">
                <thead class="title-table">
                   
                </thead>
                <tbody>
                     <tr>
                      
                      <th colspan="8" style="text-align:center; background-color:#9b9b9b;"></th>
                      <th colspan="3" style="text-align:center; background-color:#9b9b9b;">DISPONIBILIDAD STOCK</th>
                      <th colspan="2" style="text-align:center; background-color:#9b9b9b;"></th>  
                    </tr>
                    <tr>
                      <th style="text-align:center; background-color:#EAEAEA;">#</th> 
                      <th style="text-align:center; background-color:#EAEAEA;">SERIE</th>
                      <th style="text-align:center; background-color:#EAEAEA;">RAZA</th>
                      <th style="text-align:center; background-color:#EAEAEA;">NOMBRE</th>
                      <th style="text-align:center; background-color:#EAEAEA;">F. REGISTRO</th>
                      <th style="text-align:center; background-color:#EAEAEA;">F. NACI</th>
                      <th style="text-align:center; background-color:#EAEAEA;">SEXADA</th>
                      <th style="text-align:center; background-color:#EAEAEA;">UBICACIÓN</th>
                      <th style="text-align:center; background-color:#EAEAEA;">ENTRADA</th>
                      <th style="text-align:center; background-color:#EAEAEA;">SALIDA</th>
                      <th style="text-align:center; background-color:#EAEAEA;">DISP</th>
                      <th style="text-align:center; background-color:#EAEAEA;">OBSERVACIÓN</th>
                    </tr>
                    
                    @foreach($pajuela as $item)
                        <tr class="text-body-table">
                          <td>
                            {{ $loop->iteration }}
                          </td>
                          <td>
                            {{ $item->serie }}
                          </td>
                          <td >
                            {{ $item->nombreraza }}
                          </td>
                          <td >
                            {{ $item->nomb }}
                          </td>
                           <td>
                            @if( !is_null($item->fecr)  ) 
                            {{\Carbon\Carbon::parse($item->fecr)->format('d-m-Y')}}
                            @endif
                          </td>
                          <td >
                            @if( !is_null($item->fnac)  ) 
                            {{\Carbon\Carbon::parse($item->fnac)->format('d-m-Y')}}
                            @endif
                          </td>
                          <td >
                            @if($item->sexada)
                                SI
                            @else
                                NO    
                            @endif
                          </td>
                          <td >
                            {{ $item->ubica}}
                          </td>
                          <td >
                            {{ $item->mini }}
                          </td>
                          <td >
                            {{ $item->maxi }}
                          </td>
                          <td >
                           {{ $item->cant}}
                          </td>
                          <td >
                           {{ $item->obser }}
                          </td>
                        </tr>
                        
                    @endforeach()
                    
                    <tr>
                      <td colspan="8" style="text-align:center; background-color:#9b9b9b;">
                           <strong>TOTAL</strong> 
                      </td>
                      <td  style="text-align:center; background-color:#9b9b9b;">
                        <strong>{{$sumEntrada}}</strong>
                      </td>
                      <td style="text-align:center; background-color:#9b9b9b;" >
                        <strong>{{$sumSalida}}</strong>
                      </td>
                       <td  style="text-align:center; background-color:#9b9b9b;">
                        <strong>{{$sumCant}}</strong>
                      </td>
                      <td >
                       
                      </td>                                
                    </tr>
                </tbody>
            </table>    
        </div> 
        <br>
        <div class="row">
            <div class="col-6">
                <table>
                    <thead>
                        <tr >
                            <th colspan="3" style="text-align:center; background-color:#9b9b9b;">
                                RESUMEN
                            </th>
                        </tr>
                        <tr>
                            <th style="text-align:center; background-color:#EAEAEA;">
                                RAZA
                            </th>
                            <th style="text-align:center; background-color:#EAEAEA;">
                                CANT SERIE X RAZA
                            </th>
                            <th style="text-align:center; background-color:#EAEAEA;">
                                PAJULA DISP X RAZA
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pajuela->countBy('nombreraza') as $key => $value)

                            @foreach($dispPorRaza as $dpRaza)
                                @if($key==$dpRaza->nombreraza)
                                <tr>
                                    <th style="text-align:center;">
                                      {{$key}}  
                                    </th>
                                    <th style="text-align:center;">
                                      {{$value}}  
                                    </th>
                                    <th style="text-align:center;">
                                      {{$dpRaza->disp}}  
                                    </th>
                                </tr>
                                @endif
                            @endforeach
                        @endforeach
                        <tr>
                            <th style="text-align:center; background-color:#9b9b9b;">
                                CANT. REGISTROS
                            </th>
                            <th>
                                {{$cantregistro}}
                            </th>
                            <th>
                                {{$dispPorRaza->sum('disp')}}
                            </th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <br><br><br><br>
        <div class="row">
            <div class="col-6">
                <table>
                    <thead>
                       
                    </thead>
                    <tbody>
                         <tr>
                            <th colspan="2"  style="text-align:center; background-color:#9b9b9b;">
                                LEYENDA
                            </th>
                        </tr>
                        @foreach($raza as $value)
                        <tr>
                            <th>
                                {{$value->nombreraza}}
                            </th>
                            <th>
                                {{$value->descripcion}}
                            </th>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    </body>
</html>
