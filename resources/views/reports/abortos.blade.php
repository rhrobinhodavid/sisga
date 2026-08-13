@extends('layouts.layouts')

@section('title', 'SISGA | Reporte Registro de Abortos')

@section('content')

<!--CABECERA DEL REPORTE -->
<div>
    <table class="table">
        <thead> 
            @if($formato=="html" or $formato=="Pdf")
            <tr>
                   <th rowspan="2" style="text-align: left; font-size: 20px; width:8%; border: none;">
                      
                    <img class="card-img-top logo" src="{{$logoFinca}}">
                       
                   </th>
                   <th style="text-align: left; font-size: 18px; padding-left: 15px; vertical-align: bottom; border: none;">
                      {{$finca->nombre}}
                   </th>

                   <th style="text-align: center; font-size: 20px; width:25%; border: none;">
                       
                    <img class="card-img-top logo1" src="{{$logoSistema}}">
                    
                   </th>     
            </tr> 
            <tr>
               <th style="text-align:left; font-size: 15px; padding-left: 15px; border: none;"> 
                    Reporte: Registro de Aborto
                </th>
                <th style="text-align:center; border: none;"> 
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
                    Reporte: Registro de Abortos 
                </th>
                <th style="text-align:center; font-weight: 600; border: none;"> 
                    SISGA
                </th>  
            </tr>
            @endif
            
            <tr>
                <th style="text-align:left; border: none;">
                    Reporte Filtrado por: 
                </th>
                <th style="text-align:left; border: none;">
                    @if(!is_null($r_serie))
                        Serie: {{$r_serie}} 
                    @endif 
                    @if(!is_null($r_causa))
                        Causa: {{$r_causa}} 
                    @endif 
                    @if(!is_null($r_fadesde) || !is_null($r_fahasta) )
                         Fecha de Aborto: Desde {{\Carbon\Carbon::parse($r_fadesde )->format('d-m-Y')}} Hasta {{\Carbon\Carbon::parse($r_fahasta )->format('d-m-Y')}} 
                    @endif 
                </th>
                <th style="text-align:center; padding-left: 5px; border: none;"> 
                   Fecha de Reporte: {{\Carbon\Carbon::parse($fechadereporte )->format('d-m-Y, h:m:s')}}
                </th>
            </tr>
            <tr>
                <th style="text-align:left; border: none;">
                    Ordenado por: 
                </th>
                  <th colspan="2" style="text-align:left; border: none;">
                        @if($r_orden=="ordenserie")
                           Serie
                        @endif 

                        @if($r_orden=="sganims.chipt_id")
                           N° Chip
                        @endif 

                        @if($r_orden=="sgabors.fecr")
                            Fecha de Aborto
                        @endif 

                        @if($r_orden=="sgabors.causa")
                            Causa
                        @endif 

                        @if($r_orden=="sgabors.diap")
                            Días de Preñez
                        @endif 

                        @if($r_orden=="sgabors.trimestre")
                            Trimestre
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
<br>

    
<div class="row">
   <table class="table table-bordered">
        <thead>  
               
        </thead>
        <tbody>
            <tr>
                <th style="background-color: #9b9b9b; width: 3%;">
                  #
                </th>
                <th style="background-color: #9b9b9b; width: 5%;">
                  SERIE 
                </th>
                <th style="background-color: #9b9b9b; width: 5%;">
                  N° CHIP 
                </th>
                <th style="background-color: #9b9b9b; width: 6%;">
                  F. ABORTO                       
                </th>
                <th style="background-color: #9b9b9b; width: 8%;">
                  CAUSA
                </th>
                <th style="background-color: #9b9b9b; width: 6%;">
                  DÍAS. PREÑEZ
                </th>
                <th style="background-color: #9b9b9b; width: 7%;">
                  TRIMESTRE
                </th>
                <th style="background-color: #9b9b9b; text-align:left; width: 15%;">
                  OBSERVACIÓN
                </th>
            </tr>

            @foreach($abortos as $aborto)
            <tr>
                <td style="text-align:center; width: 3%;"> 
                    {{$loop->iteration}}
                </td>
                <td style="text-align:center; width: 5%;"> 
                    {{$aborto->serie}}
                </td>
                 <td style="text-align:center; width: 5%;"> 
                    {{$aborto->chipt_id}}
                </td>
                <td style="text-align:center; width: 6%;">
                    @if( !is_null($aborto->fecr) ) 
                    {{\Carbon\Carbon::parse($aborto->fecr)->format('d-m-Y')}}
                    @endif
                </td>
                <td style="text-align:center; width: 8%;">
                    {{$aborto->causa}}
                </td>
                <td style="text-align:center; width: 6%;">
                    {{$aborto->diap}}
                </td>
                <td style="text-align:center; width: 7%;">
                    {{$aborto->trimestre}}
                </td>
                <td style="text-align:left; width: 15%;">
                    {{$aborto->obser}}
                </td>
            </tr>  
          @endforeach                                       
        </tbody>
    </table>
</div> 

<div class="row">
    <div class="resumen-data">
        <label class="content-resumen-data">Cant. Registro (s): {{$cantregistro}} </label>
        <br>
    </div>
</div>     
@stop
