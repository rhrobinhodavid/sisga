<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>SISGA | Catálogo de Ganado por Inseminación</title>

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
                        Reporte: Catálogo de Ganado Animales por Inseminación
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
                        Reporte: Catálogo de Ganado Animales por Inseminación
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
                            @if(!is_null($r_pajuela))
                                Código de Pajuela: {{$r_pajuela}} 
                            @endif 
                            @if(!is_null($r_tipo))
                                Tipología: {{$r_tipo}} 
                            @endif 

                            @if(!is_null($r_lote))
                                Lote: {{$r_lote}} 
                            @endif
                            @if(!is_null($r_desde))
                                Desde: {{$r_desde}} 
                            @endif
                            @if(!is_null($r_hasta))
                                Hasta: {{$r_hasta}} 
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
                        @if($r_orden=="sganims.serie")
                          Serie
                        @endif
                        @if($r_orden=="sganims.chipt_id")
                            Chip N°
                        @endif
                        @if($r_orden=="sganims.sexo")
                            Sexo
                        @endif 
                        @if($r_orden=="sgrazas.nombreraza")
                            Raza
                        @endif
                        @if($r_orden=="sganims.codmadre")
                            Código de Madre
                        @endif
                        @if($r_orden=="sganims.edad")
                            Código de Madre
                        @endif
                        @if($r_orden=="sgtipologias.nomenclatura")
                            Tipología
                        @endif 
                        @if($r_orden=="sganims.nombrelote")
                            Lote
                        @endif 
                        @if($r_orden=="sganims.pajuela")
                            Pajuela
                        @endif 
                         @if($r_orden=="sganims.fulpes")
                            Fecha último Peso
                        @endif 
                         @if($r_orden=="sganims.color_pelaje")
                            Color Pelaje
                        @endif 
                        @if($r_orden=="sganims.pesoactual")
                            Peso Actual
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
        <table class="table table-bordered">
           <thead>                                  
                <tr>
                  
                  <th colspan="4" style="text-align: center; background-color:#9b9b9b;"></th>
                  <th style="text-align: center; background-color:#9b9b9b;">EDAD</th>
                  <th style="text-align: center; background-color:#9b9b9b;"></th>
                  <th colspan="2" style="text-align: center; background-color:#9b9b9b;">ASCENDENCIA</th>
                  <th colspan="2" style="text-align: center; background-color:#9b9b9b;">ÚLTIMO PESO</th>
                  <th colspan="1" style="text-align: center; background-color:#9b9b9b;"></th>
                  <th style="text-align: center; background-color:#9b9b9b;"></th>
                </tr>
                <tr class="title-header-table">
                  <th style="text-align: center; background-color:#eaeaea;">#</th>
                  <th style="text-align: center; background-color:#eaeaea;">SERIE</th>
                  <th style="text-align: center; background-color:#eaeaea;">CHIP N°</th>
                  <th style="text-align: center; background-color:#eaeaea;">RAZA</th>
                  <th style="text-align: center; background-color:#eaeaea;">A-M-D</th>
                  <th style="text-align: center; background-color:#eaeaea;">TIPOLOGÍA</th>
                  <th style="text-align: center; background-color:#eaeaea;">C. MAD</th>
                  <th style="text-align: center; background-color:#eaeaea;">C. PAD</th>         
                  <th style="text-align: center; background-color:#eaeaea;">FECHA</th>
                  <th style="text-align: center; background-color:#eaeaea;">KG</th>
                  <th style="text-align: center; background-color:#eaeaea;">LOTE</th>
                  <th style="text-align: center; background-color:#eaeaea;">PELAJE</th>
                </tr>
        </thead>
            <tbody>
            @foreach($series as $item)
            <tr>
                <td>
                    {{ $loop->iteration}}
                </td>
                <td>
                    {{ $item->serie}}
                </td>
                 <td>
                    {{ $item->chipt_id}}
                </td>
                <td>
                    {{ $item->nombreraza}}
                </td>
                <td>
                  {{ $item->edad }}
                </td>
                <td>
                  {{ $item->nomenclatura }}
                </td>
                <td>
                  {{ $item->codmadre }}
                </td>
                 <td>
                  {{ $item->codpadre }} {{$item->pajuela}}
                </td>
                <td>
                   @if( !is_null($item->fulpes)  ) 
                    {{\Carbon\Carbon::parse($item->fulpes)->format('d-m-Y')}}
                   @endif 
                </td>
                 <td>
                   {{ $item->pesoactual }}
                </td>
                <td>
                   {{ $item->nombrelote }}
                </td>
                <td>
                   {{ $item->color_pelaje }}
                 
                </td>
            </tr>
            <tr>
                <td colspan="10" style="text-align:left;">
                   @if(!is_null($item->observa)) 
                    OBSERVACIÓN: {{ $item->observa }}
                   @endif
                </td>
            </tr>   
            @endforeach
            </tbody>        
        </table>
    </div> 
    <br>       
    <div>
        <div class="row">
            <div class="col-6">
                <table class="table table-bordered">
                <thead>
                    <tr>
                        <th colspan="2" style="text-align: center; background-color:#9b9b9b;">
                            RESUMEN
                        </th>
                    </tr>
                    <tr>
                        <th style="text-align: center; background-color:#9b9b9b;">
                            TIPO
                        </th>
                        <th style="text-align: center; background-color:#9b9b9b;">
                            CANT. 
                        </th>
                    </tr>
                </thead>
                <tbody>
                    
                    @foreach($series->countBy('nomenclatura') as $key => $item)
                    <tr>
                        <th style="text-align: center; background-color:#fff;">
                            {{$key}}
                        </th>
                        <th style="text-align: center; background-color:#fff;">
                            {{$item}}
                        </th>
                    </tr>
                    @endforeach
                </tbody>
                </table>
            </div>
        </div>
    </div>
    <br>
    <div>
        <div class="row">
            <div class="col-6">
                <table class="table table-bordered">
                <thead>
                    <tr>
                        <th colspan="2" style="text-align: center; background-color:#9b9b9b;">
                            
                        </th>
                    </tr>
                    <tr>
                        <th style="text-align: center; background-color:#9b9b9b;">
                            PAJUELA
                        </th>
                        <th style="text-align: center; background-color:#9b9b9b;">
                            CANT. CRÍAS
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($series->countBy('pajuela') as $key => $item)
                    <tr>
                        <th style="text-align: center; background-color:#fff;">
                            {{$key}}
                        </th>
                        <th style="text-align: center; background-color:#fff;">
                            {{$item}}
                        </th>
                    </tr>
                    @endforeach
                </tbody>
                </table>
            </div>
        </div>
    </div>
    <br>
    <div>
        <div class="row">
            <div class="col-6">
                <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="text-align: center; background-color:#9b9b9b;">
                            TOTAL REGISTROS
                        </th>
                        <th style="text-align: center; background-color:#fff;">
                            {{$cantregistro}}
                        </th>
                    </tr>
                </tbody>
                </table>
            </div>
        </div>
    </div>
    <br>
    
    <div>
        <div class="row">
            <div class="col-6">
                <table class="table table-bordered">
                    
                <tbody>
                    <tr>
                        <th colspan="2" style="text-align: center; background-color:#9b9b9b;">
                            LEYENDA
                        </th>
                    </tr>    
                    @foreach($tipologia as $value)
                    <tr>
                        <th style="text-align: center; background-color:#FFF;">
                           {{$value->nomenclatura}} 
                        </th>
                        <th style="text-align: center; background-color:#fff;">
                            {{$value->nombre_tipologia}}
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
