<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title> SISGA | Analítico de Peso</title>

        <!-- Fonts -->
        <!-- <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
        -->
        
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
                        Reporte: Analítico de Peso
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
                        Reporte: Analítico de Peso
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
                            @if(!is_null($r_sexo))
                                Sexo: @if($r_sexo)
                                MACHO
                                @else
                                HEMBRA
                                @endif 
                            @endif 

                            @if(!is_null($r_tipo))
                                Tipología: {{$r_tipo}}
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
                            @if($r_orden=="sganims.codmadre")
                                Código de Madre
                            @endif 
                            @if($r_orden=="sgajusts.fecha")
                                Fecha de Ajuste
                            @endif 
                            @if($r_orden=="sgtipologias.nomenclatura")
                                Tipología
                            @endif 
                            @if($r_orden=="sgajusts.peso")
                                Peso
                            @endif 
                            @if($r_orden=="sgajusts.gdp" )
                                GDP
                            @endif 
                            @if($r_orden=="sgajusts.difdia" )
                                Días de Diferencia
                            @endif 
                            @if($r_orden=="sgajusts.pa1")
                                Peso Ajustado 205 días
                            @endif 
                            @if($r_orden=="sgajusts.pa2")
                                Peso Ajustado 365 días
                            @endif 
                            @if($r_orden=="sgajusts.pa3")
                                Peso Ajustado 540 días
                            @endif 
                            @if($r_orden=="sgajusts.pa4")
                                Peso Ajustado 730 días
                            @endif 
                            De Forma 
                            @if($r_ordenType=="ASC")
                               Ascendente
                            @endif 
                            
                            @if($r_ordenType=="DESC")
                                Descendente
                            @endif  
                        </th>
                </tr>
            </thead>
        </table>
    </div>
    <!--FIN DE CABECERA DEL REPORTE -->
    
    <div class="row">
        <div class="col">
            <table class="table table-bordered">
                <thead>  
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            ANALÍTICO DE PESOS 
                        </th>
                    </tr>                            
                </thead>
            </table>
        </div>
    </div>

    <br>
    <!-- Tabla pesos ajustados -->
    <div class="row">
        <div class="col">
            <table class="table table-bordered">
           <thead>      
                <tr>
                    <th colspan="11" style="text-align:center; background-color: #9b9b9b;">PESOS AJUSTADOS</th>    
                </tr>            
                <tr class="title-header-table">
                  <th style="text-align:center; background-color: #eaeaea;">#</th>
                  <th style="text-align:center; background-color: #eaeaea;">SERIE</th>
                  <th style="text-align:center; background-color: #eaeaea;">SEXO</th>
                  <th style="text-align:center; background-color: #eaeaea;">TIPOLOGÍA</th>
                  <th style="text-align:center; background-color: #eaeaea;">CÓD. MADRE</th>
                  <th style="text-align:center; background-color: #eaeaea;">DÍAS AL DESTETE</th>
                  <th style="text-align:center; background-color: #eaeaea;">PESO DESTETE</th>
                  <th style="text-align:center; background-color: #eaeaea;">Pa. 205 (KG)</th>

                  <th style="text-align:center; background-color: #eaeaea;">Pa. 365 (KG)</th>
                  <th style="text-align:center; background-color: #eaeaea;">Pa. 540 (KG)</th>
                  <th style="text-align:center; background-color: #eaeaea;">Pa. 730 (KG)</th>
                  

                  <!--<th style="text-align:center; background-color: #9b9b9b;">i (%)</th>-->
                </tr>
            </thead>
          <tbody>
            @foreach($ajust as $item)
            <tr>
                
                <td>
                    {{$loop->iteration}}
                </td>
                
                <td>
                   {{ $item->serie }}
                </td>
                <td>
                   {!! $item->sexo?"M":"H" !!}
                </td>
                 <td>
                   {{$item->nomenclatura}}
                </td>
                <td>
                   {{ $item->codmadre }}
                </td>
                <td>
                  {{ $item->difdia }}
                </td>
                <td>
                  {{ $item->pesdes }}
                </td>
                 <td>
                  {{ $item->pa1 }}
                </td>
                <td>
                  {{ $item->pa2 }}
                </td>
                <td>
                  {{ $item->pa3 }}
                </td>
                <td>
                  {{ $item->pa4 }}
                </td>
            </tr>
            @endforeach
          </tbody>
          <thead>                  
             <tr class="title-header-table">
              <th colspan="6" style="background-color: #9b9b9b;"> PROMEDIOS</th>
              <th style="background-color: #9b9b9b;">{{$promPesoDestete}}</th>
              <th style="background-color: #9b9b9b;">{{$promPa1}}</th>
              <th style="background-color: #9b9b9b;">{{$promPa2}}</th>
              <th style="background-color: #9b9b9b;">{{$promPa3}}</th>
              <th style="background-color: #9b9b9b;">{{$promPa4}}</th>
            </tr>
          </thead>
            </table>
        </div>
    </div> 

    <br>
    <div class="row">
         <!-- Tabla 25 mejores en gdp de destetes -->
        <div class="col-6">
            <table class="table table-bordered">
              <thead>   
                <tr>
                    <th colspan="9" style="text-align:center; background-color:#9b9b9b;">PESOS DE DESTETES</th>
                </tr>               
                <tr class="title-header-table">
                  <th style="text-align:center; background-color:#eaeaea;">#</th>
                  <th style="text-align:center; background-color:#eaeaea;">SERIE</th>
                  <th style="text-align:center; background-color:#eaeaea;">TIPOLOGÍA</th>
                  <th style="text-align:center; background-color:#eaeaea;">PESO</th>
                  <th style="text-align:center; background-color:#eaeaea;">FECHA</th>
                  <th style="text-align:center; background-color:#eaeaea;">GDP</th>
                  <th style="text-align:center; background-color:#eaeaea;">DÍAS</th>
                  <th style="text-align:center; background-color:#eaeaea;">PESO GANADO</th>
                  <th style="text-align:center; background-color:#eaeaea;">DIF DÍAS</th>
                  
                </tr>
              </thead>
              <tbody>

                @foreach($pesosDestetes as $item)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>
                        {{ $item->serie }}
                    </td>
                     <td>
                      {{ $item->nomenclatura }}
                    </td>
                    <td>
                      {{ $item->peso }}
                    </td>
                     <td>
                      @if(!is_null($item->fecha))
                        {{\Carbon\Carbon::parse($item->fecha)->format('d-m-Y')}}
                      @endif
                    </td>
                    <td>
                      {{ $item->gdp }}
                    </td>
                    <td>
                      {{ $item->dias }}
                    </td>
                     <td>
                      {{ $item->pgan }}
                    </td>
                     <td>
                       {{ $item->difdia }}
                    </td>
                </tr>
                @endforeach
              </tbody>
            </table>
        </div>
        <!-- Tabla 25 Mejores gdp Ultimo Peso-->
        <div class="col-6">
             <table class="table table-bordered">
              <thead>   
                <tr>
                    <th colspan="9" style="text-align:center; background-color:#9b9b9b;">ÚLTIMO PESAJE POST DESTETES</th>
                </tr>               
                <tr class="title-header-table">
                  <th style="text-align:center; background-color:#eaeaea;">#</th>
                  <th style="text-align:center; background-color:#eaeaea;">SERIE</th>
                  <th style="text-align:center; background-color:#eaeaea;">TIPOLOGÍA</th>
                  <th style="text-align:center; background-color:#eaeaea;">PESO</th>
                  <th style="text-align:center; background-color:#eaeaea;">FECHA</th>
                  <th style="text-align:center; background-color:#eaeaea;">GDP</th>
                  <th style="text-align:center; background-color:#eaeaea;">DÍAS</th>
                  <th style="text-align:center; background-color:#eaeaea;">PESO GANADO</th>
                  <th style="text-align:center; background-color:#eaeaea;">DIF DÍAS</th>
                  
                </tr>
              </thead>
              <tbody>
                @foreach($pesosNoDestetes as $item)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>
                        {{ $item->serie }}
                    </td>
                    <td>
                      {{ $item->nomenclatura }}
                    </td>
                    <td>
                      {{ $item->peso }}
                    </td>
                    <td>
                      @if(!is_null($item->fecha))
                        {{\Carbon\Carbon::parse($item->fecha)->format('d-m-Y')}}
                      @endif
                    </td>
                    <td>
                      {{ $item->gdp }}
                    </td>
                    <td>
                      {{ $item->dias }}
                    </td>
                     <td>
                      {{ $item->pgan }}
                    </td>
                     <td>
                       {{ $item->difdia }}
                    </td>
                </tr>
                @endforeach
              </tbody>
            </table>
        </div>
    </div>

    <br>
    <div class="row">
        <div class="col">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th colspan="7" style="text-align:center; background-color: #9b9b9b;">CLASIFICACIÓN POR GDP</th>  
                    </tr>
                    <tr>
                        <th style="text-align:center; background-color: #eaeaea; width: 5%;">#</th>
                        <th style="text-align:center; background-color: #eaeaea;">SERIE</th>
                        <th style="text-align:center; background-color: #eaeaea;">SEXO</th>
                        <th style="text-align:center; background-color: #eaeaea;">TIPOLOGÍA</th>
                        <th style="text-align:center; background-color: #eaeaea;">CÓD MADRE</th>
                        <th style="text-align:center; background-color: #eaeaea;">PROM. GDP</th>
                        <th style="text-align:center; background-color: #eaeaea;">RANKING</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clasSerie as $item)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$item->serie}}</td>
                        <td>{!! $item->sexo?"M":"H" !!}</td>
                        <td>{{$item->nomenclatura}}</td>
                        <td>{{$item->codmadre}}</td>
                        <td>{{round($item->promgdp,2)}}</td>
                        <td>
                            @if($item->promgdp>$gdpMax)
                                ***
                            @endif
                            @if($item->promgdp>$gdpMed && $item->promgdp<$gdpMax )
                                **
                            @endif
                            @if($item->promgdp<$gdpMed)
                                *
                            @endif
                        </td>
                    </tr>
                    @endforeach
                    <tr>
                        <th style="background-color: #9b9b9b;">   
                            TOTAL DE REGISTROS   
                        </th>
                        <td>   
                            {{$clasSerie->count()}}  
                        </td> 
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
                            <th  colspan="2" style="background-color: #9b9b9b;">   
                                PARÁMETROS REFERENCIALES  
                            </th>
                        </tr>
                        <tr>  
                            <td  style="background-color: #eaeaea;">   
                                GDP Máximo  
                            </td>
                            <td >   
                                {{round($gdpMax,2)}}  
                            </td>
                        </tr>
                        <tr>  
                            <td style="background-color: #eaeaea;">   
                                GDP Promedio  
                            </td>
                            <td>   
                                {{round($gdpMed,2)}}  
                            </td>
                        </tr>     
                        <tr>  
                            <td  style="background-color: #eaeaea;">   
                                GDP Mínimo  
                            </td>
                            <td>   
                                {{round($gdpMin,2)}}  
                            </td>
                        </tr>   
                 </tbody>   
            </table>    
        </div>

    </div>    
  
    </body>
</html>
