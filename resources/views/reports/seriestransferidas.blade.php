@extends('layouts.layouts')

@section('title', 'SISGA | Transferencia de Animales')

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
                        
                        <img class="card-img-top logo" src="{{$logoSistema}}" alt="Logo de la Finca" width="110" height="50">
                   </th>     
            </tr> 
            <tr>
               <th style="text-align:left; font-size: 15px; padding-left: 13px; border: none; background-color: #fff;"> 
                    Reporte: Transferencias de Animales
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
                    Reporte: Transferencias de Animales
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
                        @if(!is_null($r_destino))
                            Destino: {{$r_destino}} 
                        @endif 

                        @if(!is_null($r_desde))
                            Desde: {{\Carbon\Carbon::parse($r_desde )->format('d-m-Y')}} 
                        @endif
                        @if(!is_null($r_hasta))
                            Hasta: {{\Carbon\Carbon::parse($r_hasta )->format('d-m-Y')}} 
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
                        @if($r_orden=="sgtransferencias.fecs")
                            Fecha de Salida
                        @endif 
                        @if($r_orden=="sgtransferencias.codm")
                            Código de Madre
                        @endif 
                        @if($r_orden=="sgtransferencias.pesoactual")
                            Peso Actual
                        @endif
                        @if($r_orden=="sgtransferencias.fulpes")
                            Fecha Último Peso
                        @endif
                        @if($r_orden=="sgtransferencias.lote")
                            Lote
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
       <tr class="title-header-table">
        <th scope="col" style="width: 3%;text-align: center; background-color: #9b9b9b;">#</th>  
        <th scope="col" style="width: 10%;text-align: center; background-color: #9b9b9b;">SERIE</th>
        <th scope="col" style="width: 10%;text-align: center; background-color: #9b9b9b;">CHIP N°</th>
        <th scope="col" style="width: 10%;text-align: center; background-color: #9b9b9b;">TIPOLOGÍA</th>
        <th scope="col" style="width: 10%;text-align: center; background-color: #9b9b9b;">F. TRANSF</th>
        <th scope="col" style="width: 8%;text-align: center; background-color: #9b9b9b;">C. MAD</th>
        <th scope="col" style="width: 8%;text-align: center; background-color: #9b9b9b;">P. ACT</th>
        <th scope="col" style="width: 10%;text-align: center; background-color: #9b9b9b;">F. ÚLT. PESO</th>
        <th scope="col" style="width: 12%;text-align: center; background-color: #9b9b9b;">LOTE</th>
      </tr>
    </thead>
  </table>   
</div>
<div>
  <table class="table table-bordered table-body">
    <tbody>
      @foreach($transfrealizada as $item)
          <tr class="text-body-table">
            <td style="width: 3%;text-align: center;">{{$loop->iteration}}</td>
            <td style="width: 10%;text-align: center;">
              {{ $item->serie }}
            </td>
            <td style="width: 10%;text-align: center;">
              {{ $item->chipt_id }}
            </td>
             <td style="width: 10%;text-align: center;">
              {{ $item->nomenclatura }}
            </td>
            <td style="width: 10%;text-align: center;">
              @if( !is_null($item->fecs))
                {{\Carbon\Carbon::parse($item->fecs)->format('d-m-Y')}}
              @endif
            </td>
            <td style="width: 8%;text-align: center;">
              {{ $item->codm}}
            </td>
            <td style="width: 8%;text-align: center;">
              {{ $item->pesoactual }}
            </td>
            <td style="width: 10%;text-align: center;">
              @if( !is_null($item->fulpes))
                {{\Carbon\Carbon::parse($item->fulpes)->format('d-m-Y')}}
              @endif
            </td>
            <td style="width: 12%;text-align: center;">
              {{ $item->lote }}
            </td>
          </tr>
      @endforeach()
    </tbody>
  </table>
</div> 
  
<br>
            <div class="row">
                <div class="col">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="2" style="background-color: #9b9b9b;">
                                   RESUMEN 
                                </th>
                            </tr>
                            <tr>
                                <th style="background-color: #9b9b9b;">
                                    TIPO
                                </th>
                                <th style="background-color: #9b9b9b;">
                                    CANT
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transfrealizada->countBy('nomenclatura') as $key => $value)
                            <tr>
                                <th style="background-color: #fff;">
                                    {{$key}}
                                </th>
                                <th style="background-color: #fff;">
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
                        <thead>
                            <tr>
                                <th style="background-color: #9b9b9b;">
                                    TOTAL REGISTROS
                                </th>
                                <th>
                                    {{$cantregistro}} 
                                </th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>

            <br>
            <div class="row">
                <div class="col">
                    <table>
                        <thead>
                           
                        </thead>
                        <tbody>
                             <tr>
                                <th colspan="2" style="background-color: #9b9b9b;">
                                    LEYENDA
                                </th>
                                
                            </tr>
                            @foreach($todasTipo as $value)
                            <tr>
                                <th style="background-color: #fff;">
                                    {{$value->nomenclatura}}
                                </th>
                                <th style="background-color: #fff;">
                                     {{$value->nombre_tipologia}} 
                                </th>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
 
@stop
