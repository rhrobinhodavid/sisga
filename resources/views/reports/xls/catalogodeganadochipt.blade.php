<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Reporte Catálago de Ganado por Chip</title>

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
                        Reporte: Catálogo de Ganado por Chip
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
                        Reporte: Catálogo de Ganado por Chip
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
                            @if(!is_null($r_codmadre))
                                Código de Madre: {{$r_codmadre}} 
                            @endif
                            @if(!is_null($r_codpadre))
                                Código de Padre: {{$r_codpadre}} 
                            @endif
                            @if(!is_null($r_pajuela))
                                Código de Pajuela: {{$r_pajuela}} 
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
                            @if($r_orden=="sgrazas.nombreraza")
                                Raza
                            @endif 
                            @if($r_orden=="ordenmadre")
                                Código de Madre
                            @endif
                            @if($r_orden=="edadcal")
                                Edad
                            @endif
                            @if($r_orden=="sganims.sexo")
                                Sexo
                            @endif 
                            @if($r_orden=="idacal")
                                IDA
                            @endif
                            @if($r_orden=="sgtipologias.nomenclatura")
                                Tipología
                            @endif  
                            @if($r_orden=="sganims.nombrelote")
                                Lote
                            @endif
                            @if($r_orden=="sganims.codpadre")
                                Código de Padre
                            @endif
                            @if($r_orden=="sganims.pajuela")
                                Pajuela
                            @endif
                            @if($r_orden=="sganims.color_pelaje")
                                Color de Pelaje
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
            <div class="row">
                <table class="table table-bordered">
                   <thead>                                  
                        <tr>
                          <th colspan="5" style="background-color: #9b9b9b;"></th> 
                          <th style="background-color: #9b9b9b;">EDAD</th>
                          <th style="background-color: #9b9b9b;"></th>
                          <th colspan="2" style="background-color: #9b9b9b;">ASCENDENCIA</th>
                          <th colspan="1" style="background-color: #9b9b9b;">ÚLT. PESO</th>
                          <th colspan="1" style="background-color: #9b9b9b;">LOTE EST.</th>
                          <th style="background-color: #9b9b9b;"></th>
                        </tr>
                        <tr>
                          <th style="background-color: #9b9b9b;">#</th>
                          <th style="background-color: #9b9b9b;"></th>
                          <th style="background-color: #9b9b9b;">SERIE</th>
                          <th style="background-color: #9b9b9b;">CHIP ID</th>
                          <th style="background-color: #9b9b9b;">RAZA</th>
                          <th style="background-color: #9b9b9b;">A-M-D</th>
                          <th style="background-color: #9b9b9b;">TIPOLOGÍA</th>
                          <th style="background-color: #9b9b9b;">C. MAD</th>
                          <th style="background-color: #9b9b9b;">C. PAD</th>         
                          <th style="background-color: #9b9b9b;">KG</th>
                          <th style="background-color: #9b9b9b;">LOTE</th>
                          <th style="background-color: #9b9b9b;">PELAJE</th>
                        <!--  <th>Observación</th> -->
                        </tr>
                </thead>
                    <tbody>
                    @foreach($series as $item)
                    <tr>
                        <td style="width:4%">
                              {{$loop->iteration}}  
                        </td>
                        <td>
                            @if($item->patologia_count >0 )
                               **
                            @endif 
                            @if($item->casospendientes_count > 0)
                             CP
                            @endif   
                        </td>
                        <td  style="width:8%; @if(!is_null($item->reg_asoc)) font-weight: 600; @endif">
                            {{ $item->serie}}
                        </td>
                        <td style="@if(!is_null($item->reg_asoc)) font-weight: 600; @endif">
                            {{ $item->chipt_id}}
                        </td>
                        <td>
                            {{ $item->nombreraza}}
                        </td>
                        <td>
                          {{ $item->anho.'-'.$item->mes }} 
                          @if(! ($item->destatado) )
                             {{'-'.$item->days}}
                          @endif
                        </td>
                        <td style="width:12%">
                            {{ $item->nomenclatura }}
                            @if($item->lprod)
                                <strong>ORD</strong>
                            @endif
                            @if( is_null($item->pre_culminada) )
                                {{$item->mesespre}}-{{$item->predays}} | {{$item->intdiaabi}}
                            @else
                                [{{$item->idacal}}]
                            @endif 
                        </td>
                        <td>
                          {{ $item->codmadre }}
                        </td>
                         <td style="width:5%">
                          {{ $item->codpadre }}
                          {{ $item->pajuela }}
                        </td>
                        
                         <td>
                           {{ $item->pesoactual }}
                        </td>
                        <td >
                           {{ $item->nombrelote }}
                        </td>
                        <td  style="width:12%">
                           {{ $item->color_pelaje }}
                        </td>
                    </tr>
                    <tr >
                        <td></td>
                        <td></td>
                        <td colspan="9" style="text-align:left; padding-left: 60px;">
                           {!!$item->observa==null ? "" : "OBSERVACIÓN: ". $item->observa  !!}

                        </td>
                    </tr>
                    @endforeach()
                    </tbody>        
                </table>
            </div>             
            <div class="row">
                <div class="col-6">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th colspan="2" style="background-color: #9b9b9b;">
                                    RESUMEN 
                                </th>
                            </tr>
                            <tr>
                                <th>
                                    TIPO
                                </th>
                                <th>
                                    CANT.
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                           @foreach($series->countBy('nomenclatura') as $key => $value)
                            <tr>
                                <th>
                                    {{$key}}                                     
                                </th>
                                <th>
                                    {{$value}}
                                </th>
                            </tr>
                            @endforeach
                            <tr>
                                <th style="background-color: #9b9b9b;">
                                    TOTAL. REGISTROS    
                                </th>
                                <th>
                                   {{$cantregistro}} 
                                </th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>          
            <div class="row">

                <div class="col-6">
                    <table class="table table-bordered">
                        <thead>
                            
                        </thead>
                        <tbody>
                            <tr>
                                <th style="background-color: #9b9b9b;">
                                    LEYENDA
                                </th>
                            </tr>
                            <tr>
                                <th style="text-align: left;">
                                    ** La serie posee una patología registrada   
                                </th>
                            </tr>
                             <tr>
                                <th style="text-align: left;">
                                   CP La serie posee un caso pendiente por resolver 
                                </th>
                            </tr>
                            <tr>
                                <th style="text-align: left;">
                                   Indicador Intervalo de Dias Abiertos (IDA): es el número denotado entre corchetes ubicado al lado de la tipología, ej: VVSC [85]   
                                </th>
                            </tr>
                            <tr>
                                <th style="text-align: left;">
                                   Indicador Preñez | IDA: éste parámetro que se expone al lado de la tipología de la serie, denota el tiempo de gestación actual y los días abiertos (IDA) que tuvo este vientre hasta el momento de su preñez, ej: VPÑ 6 | 85 
                                </th>
                            </tr>
                            <tr>
                            <th style="text-align: left;">
                               Las series que están marcadas en negritas, son aquellas que poseen número de registro, en otras palabras, son animales con registros de asociación.   
                            </th>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
<!--<script type="text/javascript"> 
  window.addEventListener("load", window.print());
</script> -->
    </body>
</html>
