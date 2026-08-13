@extends('layouts.layouts')

@section('title', 'SISGA | Series Próximas a Destetar')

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
                                Serie: {{$r_serie}} 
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
    <table class="table table-bordered table-body">
        <thead>  
            <tr>
                <th style="width: 3%; text-align: center; background-color: #9b9b9b;">
                  #
                </th>
                <th style="width: 10%; text-align: center; background-color: #9b9b9b;">
                  SERIE 
                </th>
                 <th style="width: 10%; text-align: center; background-color: #9b9b9b;">
                  CHIP N° 
                </th>
                
                <th style="width: 10%; text-align: center; background-color: #9b9b9b;">
                  F. NAC 
                </th>
                <th style="text-align:center; width: 10%; background-color: #9b9b9b;">
                  EDAD (DÍAS)
                </th>
                <th style="text-align:center; width: 6%; background-color: #9b9b9b;">
                  SEXO
                </th>
                <th style="width: 10%; text-align: center; background-color: #9b9b9b;">
                  CÓD MADRE
                </th>   
                <th style="width: 10%; text-align: center; background-color: #9b9b9b;">
                  CÓD PADRE
                </th>                
                <th style="text-align:center; width: 10%; background-color: #9b9b9b;">
                  PROX DESTETE
                </th>
                <th style="text-align:center; background-color: #9b9b9b;">
                      LOTE
                </th>
            </tr>
        </thead>
    </table>   
</div>


<div>
    <table class="table table-bordered table-body">
        <tbody>
            @foreach($seriesdestetar as $item)
            <tr>

                <td style="text-align:center; width: 3%;"> 
                    {{$loop->iteration}}
                </td>
                <td style="text-align:center; width: 10%;"> 
                    {{$item->serie}}
                </td>
                <td style="text-align:center; width: 10%;"> 
                    {{$item->chipt_id}}
                </td>
                <td style="text-align:center; width: 10%;">
                    @if( !is_null($item->fnac))
                        {{\Carbon\Carbon::parse($item->fnac)->format('d-m-Y')}}
                    @endif
                </td>
                <td style="width: 10%; text-align: center;">
                    {{$item->edaddias}}
                </td>
                <td style="text-align:center; width: 6%;">
                    {!!$item->sexo==0?"H":"M"!!}
                </td>
                
                <td style="text-align:center; width: 10%;">
                    {{$item->codmadre}}
                </td>
                <td style="text-align:center;">
                        {{$item->pajuela}}
                </td>
                <td style="text-align:center; width: 10%;">
                    @if( !is_null($item->fechaproxdestete))
                        {{\Carbon\Carbon::parse($item->fechaproxdestete)->format('d-m-Y')}}
                    @endif
                </td>
                <td style="text-align:center;">
                        {{$item->nombrelote}}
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
                   
                </thead>
                <tbody>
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
                    @foreach($seriesdestetar->countBy('sexo') as $key => $value)
                    <tr>
                        <td>
                            {!!$key==0? "HEMBRA":"MACHO"!!}
                        </td>
                        <td>
                            {{$value}}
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
@stop
