@extends('layouts.layouts')

@section('title', 'SISGA | Catálogo de Ganado por Inseminación')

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
    <table class="table table-bordered table-body">
        <thead>                                  
           
        </thead>
    </table>
    </div>
<div> 
    <table class="table table-bordered table-body">
        <tbody>
             <tr>
              
              <th colspan="4" style="text-align: center; background-color:#9b9b9b;"></th>
              <th style="text-align: center; background-color:#9b9b9b;">EDAD</th>
              <th style="text-align: center; background-color:#9b9b9b;"></th>
              <th colspan="2" style="text-align: center; background-color:#9b9b9b;">ASCENDENCIA</th>
              <th colspan="2" style="text-align: center; background-color:#9b9b9b;">ÚLTIMO PESO</th>
              <th colspan="2" style="text-align: center; background-color:#9b9b9b;"></th>
              
              
            </tr>
            <tr class="title-header-table">
              <th style="width:7.5%; background-color:#eaeaea;">#</th>
              <th style="width:10%; background-color:#eaeaea;">SERIE</th>
              <th style="width:10%; background-color:#eaeaea;">CHIP N°</th>
              <th style="width:7%; background-color:#eaeaea;">RAZA</th>
              <th style="width:9%; background-color:#eaeaea;">A-M-D</th>
              <th style="width:9%; background-color:#eaeaea;">TIPO</th>
              <th style="width:10%; background-color:#eaeaea;">C. MAD</th>
              <th style="width:10%; background-color:#eaeaea;">C. PAD</th>         
              <th style="width:10%; background-color:#eaeaea;">FECHA</th>
              <th style="width:6%; background-color:#eaeaea;">KG</th>
              <th style="width:10%; background-color:#eaeaea;">LOTE E</th>
              <th style="width:10%; background-color:#eaeaea;">PELAJE</th>
              
            </tr>
            
        @foreach($series as $item)
        <tr>
            <td>
                {{ $loop->iteration}}
            </td>
            <td style="width:10%;">
                {{ $item->serie}}
            </td>
            <td style="width:10%;">
                {{ $item->chipt_id}}
            </td>
            <td style="width:7%;">
                {{ $item->nombreraza}}
            </td>
            <td style="width:9%;">
              {{ $item->anho }} - {{ $item->mes }} 
            </td>
            <td style="width:9%;">
              {{ $item->nomenclatura }}
            </td>
            <td style="width:10%;">
              {{ $item->codmadre }}
            </td>
             <td style="width:10%;">
              {{ $item->codpadre }} {{$item->pajuela}}
            </td>
            <td style="width:10%;">
                @if( !(is_null($item->fulpes) ) )
                    {{\Carbon\Carbon::parse($item->fulpes)->format('d-m-Y')}}
                @endif
            </td>
             <td style="width:6%;">
               {{ $item->pesoactual }}
            </td>
            <td style="width:10%;">
               {{ $item->nombrelote }}
            </td>
            <td style="width:10%;">
               {{ $item->color_pelaje }}
            </td>
        </tr>
            @if(!is_null($item->observa)) 
                <tr>
                    <td colspan="10" style="text-align: left;">
                        OBSERVACIÓN: {{ $item->observa }}
                    </td>
                </tr>  
            @endif 
        @endforeach()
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
@stop
