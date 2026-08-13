<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>SISGA | Series Próximas a Destetar</title>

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
                        Reporte: Series Próximas a Destetar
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
                        Reporte: Series Próximas a Destetar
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
                                Trabajo de Campo: {{$r_serie}} 
                            @endif 
                            @if(!is_null($r_fadesde))
                                Desde: {{\Carbon\Carbon::parse($r_fadesde)->format('d-m-Y')}} 
                            @endif 

                            @if(!is_null($r_fahasta))
                                Hasta: {{\Carbon\Carbon::parse($r_fahasta)->format('d-m-Y')}} 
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
                        @if($r_orden=="sganims.fnac")
                            Fecha de Nacimiento
                        @endif 
                         @if($r_orden=="sganims.codmadre")
                            Código de Madre
                        @endif 
                        @if($r_orden=="sganims.sexo")
                            Sexo
                        @endif 
                        @if($r_orden=="edaddias")
                            Edad (Días)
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
                   <th style="text-align:center; background-color: #9b9b9b;">#</th>
                   <th style="text-align:center; background-color: #9b9b9b;">
                      SERIE 
                   </th>
                   <th style="text-align:center; background-color: #9b9b9b;">
                      CHIP N° 
                   </th>
                   <th style="text-align:center; background-color: #9b9b9b;">
                      F. NAC.
                   </th>
                   <th style="text-align:center; background-color: #9b9b9b;">
                      EDAD (DÍAS)
                   </th>
                   <th style="text-align:center; background-color: #9b9b9b;">
                      SEXO
                   </th>
                   <th style="text-align:center; background-color: #9b9b9b;">
                      CÓD. MADRE
                   </th>
                   <th style="text-align:center; background-color: #9b9b9b;">
                      CÓD. PADRE 
                   </th>
                   <th style="text-align:center; background-color: #9b9b9b;">
                      F. PROX. DESTETE
                   </th>
                    <th style="text-align:center; background-color: #9b9b9b;">
                      LOTE
                   </th>
               </tr>
            </thead>
                <tbody>
                @foreach($seriesdestetar as $item)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td style="text-align:center;"> 
                        {{$item->serie}}
                    </td>
                    <td style="text-align:center;"> 
                        {{$item->chipt_id}}
                    </td>
                    <td style="text-align:center;">
                        @if(!is_null($item->fnac))
                            {{\Carbon\Carbon::parse($item->fnac)->format('d-m-Y')}}
                        @endif
                    </td>
                    <td style="text-align:center;">
                        {{$item->edaddias}}
                    </td>
                    <td style="text-align:center;">
                        {!!$item->sexo==0?"H":"M"!!}
                    </td>

                    <td style="text-align:center;">
                        {{$item->codmadre}}
                    </td>
                    <td style="text-align:center;">
                        {{$item->pajuela}}
                    </td>

                    <td style="text-align:center;">
                        @if(!is_null($item->fechaproxdestete))
                            {{\Carbon\Carbon::parse($item->fechaproxdestete)->format('d-m-Y')}}
                        @endif
                    </td>
                    <td style="text-align:center;">
                        {{$item->nombrelote}}
                    </td>
        
                </tr>  
              @endforeach                                       
            </tbody>
        </table>
    </div>
    <br>
    <div class="row">
        <div class="col">
            <table>
                <thead>
                    <tr>
                        <th colspan="2" style="text-align:center; background-color: #9b9b9b;">
                            RESUMEN
                        </th>
                    </tr>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            SEXO   
                        </th>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            CANTIDAD
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($seriesdestetar->countBy('sexo') as $key => $value)
                    <tr>
                        <th>
                            {!!$key==0? "HEMBRA":"MACHO"!!}
                        </th>
                        <th>
                            {{$value}}
                        </th>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <br>

    <div class="row">
        <div class="col">
            <table>
                <tbody>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            TOTAL REGISTROS
                        </th>
                        <td>
                           {{$cantregistro}} 
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div> 
    </body>
</html>
