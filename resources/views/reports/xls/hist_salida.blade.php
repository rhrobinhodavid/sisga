<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>SISGA | Historial Salida de Animales</title>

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
                        Reporte: Historial Salida de Animales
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
                        Reporte: Historial Salida de Animales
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
                                Serie: {{$r_serie}} 
                            @endif 
                            @if(!is_null($r_desde))
                                Desde: {{\Carbon\Carbon::parse($r_desde)->format('d-m-Y')}}  
                            @endif 

                            @if(!is_null($r_hasta))
                                Hasta: {{\Carbon\Carbon::parse($r_hasta)->format('d-m-Y')}}  
                            @endif
                            @if(!is_null($r_motivo))
                                Motivo: {{$r_motivo}} 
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
                            @if($r_orden=="ordenserie")
                               Serie
                            @endif
                            @if($r_orden=="sganims.chipt_id")
                               Chip N°
                            @endif
                            @if($r_orden=="sgtipologias.nomenclatura")
                                Tipología
                            @endif   
                            @if($r_orden=="sghsals.fechs")
                                Fecha de Salida
                            @endif
                            @if($r_orden=="sganims.edad")
                                Edad
                            @endif
                            @if($r_orden=="sganims.codmadre")
                                Código de Madre
                            @endif
                            @if($r_orden=="sghsals.motivo")
                                Motivo de Salida
                            @endif
                            @if($r_orden=="difdia")
                                Días en la Finca
                            @endif
                            @if($r_orden=="sghsals.destino")
                                Destino
                            @endif
                            @if($r_orden=="sghsals.peso")
                                Destino
                            @endif
                            @if($r_orden=="sghsals.pesoactual")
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
        <table class="table">
            <thead> 
                <tr>
                  <!--<th style="width: 8%;"></th>-->
                  <th colspan="9" style="text-align: center; background-color: #dedcdb;">DATOS REGISTRO INICIAL</th>
                  <th colspan="5" style="text-align: center; background-color: #9b9b9b;">DATOS REGISTRO SALIDA</th>
                </tr>
                <tr class="title-header-table">
                    <th scope="col" style="width: 2%;text-align: center;">#</th>
                    <th scope="col" style="width: 5%;text-align: center;">SERIE</th>
                    <th scope="col" style="width: 5%;text-align: center;">CHIP N°</th>
                    <th scope="col" style="width: 2%;text-align: center;">EDAD (A-M)</th>
                    <th scope="col" style="width: 3%;text-align: center;">PESO (Kg)</th>
                    <th scope="col" style="width: 4%;text-align: center;">TIPO</th>
                   
                    <th scope="col" style="width: 5%;text-align: center;">F. REG</th>
                    <th scope="col" style="width: 5%;text-align: center; ">CÓD. MADRE</th>
                    <th scope="col" style="width: 5%;text-align: center; ">TORO | PAJUELA</th>
                    <th scope="col" style="width: 10%;text-align: center;">MOTIVO</th>
                    <th scope="col" style="width: 5%;text-align: center; ">F. SALIDA</th>
                    <th scope="col" style="width: 5%;text-align: center;">DÍAS FINCA</th>
                    <th scope="col" style="width: 10%;text-align: center; ">DESTINO</th>
                    <th scope="col" style="width: 10%;text-align: center; ">PESO PROM VENTA(KG)</th>
                   <!-- <th scope="col" style="width: 20%;text-align: center; background-color: #c4c3c3;">Observación</th>-->
                </tr>
            </thead>
        <tbody>
              @foreach($histsalida as $item)
              <tr>
                <td>{{$loop->iteration}}</td>
                <td style="width: 5%;text-align: center;">
                  {{ $item->serie }}
                </td>
                <td style="width: 5%;text-align: center;">
                  {{ $item->chipt_id }}
                </td>
                <td style="width: 5%;text-align: center;">
                  {{''.$item->edadcal.''}}
                </td>
                <td style="width: 3%; text-align: center;">
                  {{ $item->pesoactual}}
                </td>
                <td style="width: 4%;text-align: center;">
                  {{ $item->nomenclatura }}
                </td>                
                <td style="width: 5%;text-align: center;">
                    @if( !is_null($item->fecr)  ) 
                    {{\Carbon\Carbon::parse($item->fecr)->format('d-m-Y')}}
                    @endif
                </td>
                <td style="width: 5%;text-align: center;">
                  {{ $item->codmadre }}
                </td>
                <td style="width: 5%;text-align: center;">
                  {{$item->codpadre}} {{$item->pajuela}}
                </td>
               
                <td style="width: 10%;text-align: center;">   
                    {{ $item->motivo}}
                </td>
               
                <td style="width: 5%;text-align: center;">
                    @if( !is_null($item->fechs)  ) 
                        {{\Carbon\Carbon::parse($item->fechs)->format('d-m-Y')}}
                    @endif    
                </td>
                <td style="width: 5%;text-align: center;">
                 {{$item->difdia}}
                </td>
                <td style="width: 10%;text-align: center;">
                    @if( $item->motivo!="Muerte" )
                        {{ $item->destino }}  
                    @endif
                </td>
                <td style="width: 10%;text-align: center;">
                    {{ $item->peso }}  
                </td>
              </tr>  
              <tr>
                    <td style="width: 0%;text-align: left;" colspan="10">
                       
                       @if  ( is_null($item->obser) or empty($item->obser) )
                       @else
                       <strong>OBSERVACIÓN:</strong> {{ $item->obser }}
                       @endif 
                    </td>
              </tr> 
              @endforeach
              <tr>
                  <th colspan="3" style="text-align:center; background-color: #9b9b9b;">
                      PROM
                  </th>
                  <td style="text-align:center;"> 
                    {{round($histsalida->avg('yearcal'),0)}}-{{round($histsalida->avg('monthcal'),0)}}
                  </td>
                  <td style="text-align:center;"> 
                    {{round($histsalida->avg('pesoactual'),2)}}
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
                    <tr>
                        <th colspan="2" style="text-align:center; background-color: #9b9b9b;">
                            RESUMEN
                        </th>
                    </tr>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            TIPO
                        </th>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            CANT
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($histsalida->countBy('nomenclatura') as $key => $item)
                    <tr>
                        <th style="text-align:center; background-color: #fff;">
                            {{$key}}
                        </th>
                        <th style="text-align:center; background-color: #fff;">
                            {{$item}}
                        </th>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
     <br>
    <div class="row">
        <div class="col-6">
            <table>
                <thead>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            CANTIDAD DE REGISTROS
                        </th>
                        <th style="text-align:center; background-color: #FFF;">
                            {{$cantregistro}}
                        </th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    </body>
</html>
