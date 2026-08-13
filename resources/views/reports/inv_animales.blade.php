@extends('layouts.layouts')

@section('title', 'SISGA | Inventario de Ganado')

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
                        Reporte: Inventario de Ganado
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
                        Reporte: Inventario de Ganado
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
                            @if($r_orden=="tipo")
                               Tipología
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
              <th style="width:20%;background-color:#9b9b9b;">TIPO DE GANADO</th>
              <th style="width:10%;background-color:#9b9b9b;">CANTIDAD</th>
              <th style="width:10%;background-color:#9b9b9b;">%</th>
            </tr>
        </thead>
    </table>
</div>
<div> 
    <table class="table table-bordered table-body">
        <tbody>
        @foreach($invAnimales as $item)
        <tr>
            <td style="width:20%; text-align: left;">
                {{ $item->tipo}}
            </td>
            <td style="width:10%;">
                {{ $item->cantTipo}}
            </td>
            <td style="width:10%;">
              {{ $item->percentTipo}} 
            </td>
        </tr>
        @endforeach
        <tr>
            <th style="text-align:center; background-color:#9b9b9b;">
                TOTAL ANIMALES
            </th>
            <td>
                {{$invAnimales->sum('cantTipo')}}
            </td>
        </tr>
        </tbody>        
    </table>
</div>      
@stop
