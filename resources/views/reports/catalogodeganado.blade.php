@extends('layouts.layouts')

@section('title', 'SISGA | Reporte Catálogo de Ganado')

@section('content')

    <!--CABECERA DEL REPORTE --> 
    <div>
        <table class="table">
            <thead> 
                @if($formato=="html" or $formato=="Pdf")
                <tr>
                       <th rowspan="2" style="text-align: left; font-size: 10px; width:8%; border: none; background-color:#fff;">
                        
                            <img class="card-img-top logo" src="{{$logoFinca}}" alt="Logo de la Finca" width="110" height="50">
                           
                       </th>
                       <th style="text-align: left; font-size: 18px; padding-left: 13px; vertical-align: bottom; border: none; background-color: #fff;">
                          {{$finca->nombre}}
                       </th>
                       <th style="text-align: center; font-size: 20px; width:25%; border: none; background-color: #fff;">
                           
                            <img class="card-img-top logo1" src="{{$logoSistema}}" alt="SISGA" width="90" height="50">
                        
                       </th>     
                </tr> 
                <tr>
                   <th style="text-align:left; font-size: 15px; padding-left: 13px; border: none; background-color: #fff;"> 
                        Reporte: Catálogo de Ganado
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
                        Reporte: Catálogo de Ganado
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
                                Desde: {{\Carbon\Carbon::parse($r_desde)->format('d-m-Y')}} 
                            @endif

                            @if(!is_null($r_hasta))
                                Hasta: {{\Carbon\Carbon::parse($r_hasta)->format('d-m-Y')}} 
                            @endif

                            @if(!is_null($r_codmadre))
                                Código de Madre: {{$r_codmadre}} 
                            @endif

                            @if(!is_null($r_codpadre))
                                Código de Padre: {{$r_codpadre}} 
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
        <table class="table table-bordered table-body">
            <thead>                                  
                <tr>
                  <th style="background-color: #9b9b9b;">#</th>
                  <th colspan="2" style="background-color: #9b9b9b;"></th>
                  <!--
                  <th class="line-th-td"></th>
                  <th class="line-th-td"></th>
                  <th class="line-th-td"></th> 
                  -->
                  <th  style="background-color: #9b9b9b;">EDAD</th>
                  <th  style="background-color: #9b9b9b;"></th>
                  <th colspan="2" style="background-color: #9b9b9b;">ASCENDENCIA</th>
                  <th colspan="1" style="background-color: #9b9b9b;">ÚLTIMO PESO</th>
                  <th colspan="2" style="background-color: #9b9b9b;"></th>
                  
                  
                </tr>
                <tr class="title-header-table">
                  <th style="width:3%; background-color: #9b9b9b;"></th>  
                  <th style="width:7%; background-color: #9b9b9b;">SERIE</th>
                  <th style="width:7%; background-color: #9b9b9b;">RAZA</th>
                  <th style="width:6%; background-color: #9b9b9b;">A-M-D</th>
                  <th style="width:5%; background-color: #9b9b9b;">TIPO</th>
                  <th style="width:7%; background-color: #9b9b9b;">C. MAD</th>
                  <th style="width:7%; background-color: #9b9b9b;">C. PAD</th>         
                  <!--<th style="width:9%;">Fecha</th>-->
                  <th style="width:3%; background-color: #9b9b9b;">KG</th>
                  <th style="width:8%; background-color: #9b9b9b;" >LOTE E</th>
                  <th style="width:10%; background-color: #9b9b9b;">PELAJE</th>
                </tr>
                <!--
                <tr>
                    <th style="width:10%;">Observación</th>
                </tr>
            -->
            </thead>
        </table>
    </div>

<div> 
    <table class="table table-bordered table-body">
        <tbody>
        @foreach($series as $item)
        <tr>
            <td style="text-align: center;">  {{$loop->iteration}} </td>
            <td style="width:2%; text-align: center;">           
                @if($item->patologia_count >0 )
                   **
                @endif
                @if($item->casospendientes_count > 0)
                    CP
                @endif    
            </td>
            
            <td style="width:9%; text-align: left; @if(!is_null($item->reg_asoc)) font-weight: 600; @endif ">
                {{ $item->serie}}
            </td>
            <td style="width:10%; text-align: center; @if(!is_null($item->reg_asoc)) font-weight: 600; @endif ">
                {{ $item->nombreraza}}
            </td>
            <td style="width:10%; text-align: center; ">
              {{ $item->anho.'-'.$item->mes }}
              @if( !($item->destatado) )
                {{'-'.$item->days}}
              @endif

            </td>
            <td style="width:10%; text-align: center; ">
              {{ $item->nomenclatura }}
              @if(!is_null($item->lprod))
                <strong>ORD</strong>
              @endif
              @if( is_null($item->pre_culminada) )
                {{$item->mesespre}}-{{$item->predays}} | {{$item->intdiaabi}}
               @else
                [{{$item->idacal}}]
               @endif 

            </td>
            <td style="width:12%; text-align: center;">
              {{ $item->codmadre }}
            </td>
             <td style="width:10%; text-align: center; ">
              {{ $item->codpadre }} {{ $item->pajuela }} 
            </td>
            

             <td style="width:8%; text-align: center; ">
               {{ $item->pesoactual }}
            </td>
            <td style="width:12%; text-align: center; ">
               {{ $item->nombrelote }}
            </td>
            <td style="width:15%; ">
               {{ $item->color_pelaje }}  
            </td>
        </tr>
        <tr >
            <td colspan="9" style="text-align:left; padding-left: 60px;">
               {!!$item->observa==null ? "" : "OBSERVACIÓN: ". $item->observa  !!}
            </td>
        </tr>
        @endforeach
        </tbody>        
    </table>
</div> 

<br>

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
                    <th style="background-color: #fff;">
                        TIPO
                    </th>
                    <th style="background-color: #fff;">
                        CANT.
                    </th>
                </tr>
            </thead>
            <tbody>
               @foreach($series->countBy('nomenclatura') as $key => $value)
                <tr>
                    <th  style="background-color: #fff;">
                        {{$key}}                                     
                    </th>
                    <th  style="background-color: #fff;">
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
                    <th style="text-align: left; background-color: #fff;">
                        ** La serie posee una patología registrada   
                    </th>
                </tr>
                 <tr>
                    <th style="text-align: left; background-color: #fff;">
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
                       Indicador Preñez M-D | IDA: éste parámetro que se muestra al lado de la tipología de la serie, denota el tiempo de gestación actual en Meses, Días y los días abiertos (IDA) que tuvo este vientre hasta el momento de su preñez, ej: VPÑ 6-22 | 85 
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
     
@stop
