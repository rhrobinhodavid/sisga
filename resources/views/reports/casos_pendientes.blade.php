@extends('layouts.layouts')

@section('title', 'SISGA | Reporte Casos Pendientes')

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
                        Reporte: Casos Pendientes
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
                        Reporte: Casos Pendientes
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
                                Series: {{$r_serie}} 
                            @endif 

                            @if(!is_null($r_frdesde))
                                Fecha de Registro Desde: {{\Carbon\Carbon::parse($r_frdesde)->format('d-m-Y')}} 
                            @endif

                            @if(!is_null($r_frhasta))
                                Hasta: {{\Carbon\Carbon::parse($r_frhasta)->format('d-m-Y')}} 
                            @endif 

                            @if(!is_null($r_tc))
                                Trabajo de Campo: {{$r_tc}} 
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
                           N° Chip
                        @endif 

                        @if($r_orden=="detalle_trabajo_campos.sexo")
                           Sexo
                        @endif

                        @if($r_orden=="detalle_trabajo_campos.caso")
                           Tipología
                        @endif

                        @if($r_orden=="detalle_trabajo_campos.observacion")
                           Caso
                        @endif

                        @if($r_orden=="detalle_trabajo_campos.freg_tc")
                            Fecha de Registro
                        @endif

                        @if($r_orden=="trabajocampos.nombre")
                            Trabajo de Campo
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
        <tbody>
            <tr>
               <th style="text-align:center; background-color: #9b9b9b;">
                  SERIE 
               </th>
               <th style="text-align:center; background-color: #9b9b9b;">
                 SEXO
               </th>
               <th style="text-align:center; background-color: #9b9b9b;">
                  TIPOLOGÍA
               </th>
               <th style="text-align:center; background-color: #9b9b9b;">
                  CASO
               </th>
               <th style="text-align:center; background-color: #9b9b9b;">
                  FECHA REGISTRO
               </th>
               <th style="text-align:center; background-color: #9b9b9b;">
                  TRABAJO CAMPO
               </th>
           </tr>
            @foreach($series as $key =>$value)
                <tr>
                    <td colspan="6" style="text-align: left;">
                        <strong>{{$key}}</strong>
                    </td>
                </tr>
                @foreach($value as $item)    
                <tr>
                    <td style="width:8%;">
                        
                    </td>
                    <td style="text-align:center; width:6%;"> 
                        {!!$item->sexo==0? "H":"M" !!}
                    </td>
                    <td style="text-align:center; width: 16%;">
                        {{$item->caso}}
                    </td>
                    <td style="text-align:left; width: 33%;">
                        {{$item->observacion}}
                    </td>
                    <td style="text-align:center; width: 11%;">
                        @if( !(is_null($item->freg_tc)) )
                            {{\Carbon\Carbon::parse($item->freg_tc)->format('d-m-Y')}}
                        @endif    
                    </td>
                    <td style="text-align:center; width: 16%;">
                        {{$item->nombre}}
                    </td>
                    
                </tr>  
                @endforeach
           @endforeach                                        
        </tbody>    
    </table>
</div> 
 <br>
    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            RESUMEN
                        </th>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            TOTAL REGISTRO
                        </th>
                        <td>
                            {{$cantregistro}}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            LEYENDA
                        </th>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            NOMENCLATURA
                        </th>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            TIPOLOGÍA
                        </th>
                    </tr>
                    @foreach($tipologia as $item)
                    <tr>
                        <td>
                            {{$item->nomenclatura}}
                        </td>
                        <td>
                            {{$item->nombre_tipologia}}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@stop
