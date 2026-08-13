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
                        @if($r_orden=="sganims.chipt_id")
                            Nro. de Chip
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
                  <th style="width: 5%;" >#</th>
                  <th colspan="3"></th>
                  <!--
                  <th class="line-th-td"></th>
                  <th class="line-th-td"></th>
                  <th class="line-th-td"></th> 
                  -->
                  <th style="width: 12%;">EDAD</th>
                  <th ></th>
                  <th colspan="2">ASCENDENCIA</th>
                  <th colspan="1">PESO</th>
                  <th colspan="2"></th>
                  
                  
                </tr>
                <tr class="title-header-table">
                  <th ></th>  
                  <th style="width: 10%;">SERIE</th>
                  <th style="width: 15%;">CHIP ID</th>
                  <th >RAZA</th>
                  <th style="width: 12%;">A-M-D</th>
                  <th style="width: 9%;">TIPO</th>
                  <th style="width: 9%;">C. MAD</th>
                  <th style="width: 9%;">C. PAD</th>         
                  <!--<th style="width:9%;">Fecha</th>-->
                  <th >KG</th>
                  <th >LOTE</th>
                  <th >PELAJE</th>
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
                    <td style="text-align: center; width: 2%;">  {{$loop->iteration}} </td>
                    <td style="text-align: center; width: 3%;">           
                        @if($item->patologia_count >0 )
                           **
                        @endif
                        @if($item->casospendientes_count > 0)
                            CP
                        @endif    
                    </td>
                    
                    <td style="text-align: left; width: 8%; @if(!is_null($item->reg_asoc)) font-weight: 600; @endif">
                        {{ $item->serie}}
                    </td>
                     <td style=" text-align: center; width: 13%; @if(!is_null($item->reg_asoc)) font-weight: 600; @endif ">
                        {{ $item->chipt_id}}
                    </td>
                    <td style=" text-align: center; ">
                        {{ $item->nombreraza}}
                    </td>
                    <td style=" text-align: center; width: 11%; ">
                      {{ $item->anho.'-'.$item->mes }} 
                      @if(! ($item->destatado) )
                        {{'-'.$item->days}}
                      @endif
                    </td>
                    <td style="text-align: center; width: 10%;">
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
                    <td style="text-align: center;width: 8%;">
                      {{ $item->codmadre }}
                    </td>
                     <td style="text-align: center;width: 9%; ">
                      {{ $item->codpadre }} {{ $item->pajuela }} 
                    </td>
                    <td style="text-align: center; width: 5%;">
                       {{ $item->pesoactual }}
                    </td>
                    <td style="text-align: center; ">
                       {{ $item->nombrelote }}
                    </td>
                    <td style="text-align: left; width: 5%; ">
                       {{ $item->color_pelaje }}  
                    </td>
                </tr>
                <tr >
                    <td colspan="10" style="text-align: left;">
                       {!!$item->observa==null ? "" : "OBSERVACIÓN: ". $item->observa  !!}
                    </td>
                </tr>
            @endforeach()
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
                                <th style="background-color: #9b9b9b;">
                                   {{$cantregistro}} 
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
                    <th style="text-align: left; background-color: #fff;">
                       Indicador Intervalo de Dias Abiertos (IDA): es el número denotado entre corchetes ubicado al lado de la tipología, ej: VVSC [85]   
                    </th>
                </tr>
                <tr>
                    <th style="text-align: left; background-color: #fff;">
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
@stop
