 @extends('layouts.layouts')

@section('title', 'SISGA | Reporte de Producción por Potrero')

@section('content')

 <!--CABECERA DEL REPORTE -->
<div>
    <table class="table">

        <thead> 
            @if($formato=="html" or $formato=="Pdf")
            <tr>
                    <th rowspan="2" style="text-align: left; font-size: 20px; width:8%; border: none;">
                        <img class="card-img-top logo" src="{{$logoFinca}}" alt="Logo de la Finca" width="110" height="50">
                    </th>
                    <th style="text-align: left; font-size: 18px; padding-left: 15px; vertical-align: bottom; border: none;">
                        {{$finca->nombre}}
                    </th>

                    <th style="text-align: center; font-size: 20px; width:25%; border: none;">
                        <img class="card-img-top logo1" src="{{$logoSistema}}" width="90" height="50">
                    </th>     
            </tr> 
            <tr>
                <th style="text-align:left; font-size: 15px; padding-left: 15px; border: none;"> 
                    Reporte: Producción por Potrero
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
                    Reporte: Producción por Potrero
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
                    
                    @if(!is_null($r_fadesde) || !is_null($r_fahasta) )
                            Fecha: Desde {{\Carbon\Carbon::parse($r_fadesde )->format('d-m-Y')}} Hasta {{\Carbon\Carbon::parse($r_fahasta )->format('d-m-Y')}} 
                    @endif 
                    
                    @if(!is_null($r_potrero))
                        Potrero: {{$r_potrero}}
                    @endif

                </th>
                <th style="text-align:center; padding-left: 5px; border: none;"> 
                    Fecha de Reporte: {{\Carbon\Carbon::parse($fechadereporte)->format('d-m-Y, h:m:s')}}
                </th>
            </tr>
            <tr>
                <th style="text-align:left; border: none;">
                    Ordenado por: 
                </th>
                <th colspan="2" style="text-align:left; border: none;">
                    
                    @if($r_orden=="nombre")
                        Potrero
                    @endif 
                    @if($r_orden=="total_leche")
                        Producción
                    @endif 
                </th>
            </tr>
            
        </thead>
        
    </table>        
</div>
<!--FIN DE CABECERA DEL REPORTE -->
<br>
    <div class="row">
    <div class="col-6">
        
        <table class="table table-bordered">
            
            <tbody>
                <tr>
                    <th style="text-align:center; background-color: #9b9b9b;">
                        PRODUCCIÓN POR POTRERO
                    </th>
                </tr> 
            </tbody>
        </table>        
        <table class="table table-bordered">
            
            <tbody>
                <tr>
                    <th style="text-align:center; background-color: #9b9b9b;">
                        #
                    </th>
                    <th  style="text-align:center; background-color: #9b9b9b;">
                        POTRERO                   
                    </th>
                    <th  style="text-align:center; background-color: #9b9b9b;">
                        PROD. TOTAL (L)
                    </th>
                </tr>  
                
            @foreach($prodLacteaPotreroOrder as $regProd)
            <tr>
                <td style="text-align:center;">
                    {{$loop->iteration}}
                </td>
                <td  style="text-align:center;">
                        
                    {{$regProd->nombre}}

                </td>
                
                <td  style="text-align:center;">
                    {{$regProd->total_leche}}
                </td>
            </tr>  
            @endforeach
                <tr>
                <th colspan="2"  style="text-align:center; background-color: #9b9b9b;">
                    PRODUCCIÓN PROMEDIO (L)
                </th>
                <td>
                    {{round($prodLacteaPotrero->avg('total_leche'),2)}}
                </td>
            </tr>                                       
            </tbody>
        </table>
    
    </div>
</div>


{{-- Tabla Leyenda --}}       

<div class="row">
    <div class="col-6">
        <table class="table table-bordered">
            <thead>
                
            </thead>
            <tbody>
                <tr>
                    <th colspan="2" style="background-color: #9b9b9b;text-align:center;">LEYENDA</th>
                </tr>
               
                <tr>
                    <td>PROD. TOTAL</td>
                    <td style="text-align:left;">Expresa la cantidad total de litros de leche que se producen por potrero</td>
                </tr>
               
            </tbody>
        </table>
    </div>
</div>

@stop
