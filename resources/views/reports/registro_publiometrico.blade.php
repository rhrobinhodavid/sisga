
@extends('layouts.layouts')

@section('title', 'SISGA | Registro Publiométrico')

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
                    Reporte: Registro Publiométrico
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
                    Reporte: Registro Publiométrico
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
                        @if(!is_null($rangofechadesde))
                            Año Calendario Desde: {{$rangofechadesde}} 
                        @endif 
                        @if(!is_null($rangofechahasta))
                            Año Calendario Hasta: {{$rangofechahasta}} 
                        @endif 
                    </th>
                    <th style="text-align:center; padding-left: 5px; border: none; background-color: #fff;" > 
                       Fecha de Reporte: {{\Carbon\Carbon::parse($fechadereporte )->format('d-m-Y, h:m:s')}}
                    </th>
            </tr>

        </thead>
    </table>
</div>
<!--FIN DE CABECERA DEL REPORTE -->    

<div class="row">
	<div class="col">
    	<table class="table table-bordered">
        <thead>
            
        </thead>
        <tbody>
            <tr>
                
                <th colspan="14" style="text-align:center; background-color: #9b9b9b;">REGISTRO PUBLIOMÉTRICO</th>
            </tr>
            <tr>
                <th style="text-align:center; background-color: #EAEAEA;">AÑO</th>
                @foreach($arrMes as $key => $value)
                    <th style="text-align:center; background-color: #EAEAEA;">{{$key}}</th>
                @endforeach
                <th style="text-align:center; background-color: #EAEAEA;">TOTAL</th>
            </tr>
            @foreach($registroPublio as $year => $item)
            <tr>

                <td style="text-align:center;">{{$year}}</td>
                @foreach($arrMes as $key => $value)
                    <td style="text-align:center;">
                        @foreach($item as $valor)             
                            @if($valor->mes==$value)
                                {{$valor->total_lluvia}}
                            @endif
                        @endforeach
                    </td>
                @endforeach
                <td style="text-align:center;">
                    {{$item->sum('total_lluvia')}}
				</td>
            </tr>
            @endforeach
            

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
                    <th colspan ="6" style="text-align:center; background-color: #9b9b9b;">LEYENDA</th>
                </tr>
                <tr>

                    <td style="text-align:center;">(*)</td>
                    <td style="text-align:left;">Los valores publiométricos es la cantidad de precipitación durante un período de tiempo, expresados en milímetros (mm) de agua. Para estos registros es el acumulado mensual durante cada año.</td>
                </tr>
                
            </tbody>
        </table>
    </div>
</div>

@stop