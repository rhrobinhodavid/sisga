@extends('layouts.layouts')

@section('title', 'SISGA | Entrada de Pajuela')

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
                    Reporte: Entrada de Pajuela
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
                    Reporte: Entrada de Pajuela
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
                            Código de Pajuela: {{$r_serie}} 
                        @endif 
                        @if(!is_null($r_nota))
                            Nota | Factura: {{$r_nota}} 
                        @endif 

                        @if(!is_null($r_fadesde))
                            Desde: {{$r_fadesde}} 
                        @endif
                        
                        @if(!is_null($r_fahasta))
                            Hasta: {{$r_fahasta}} 
                        @endif
                        
                        @if(!is_null($r_observacion))
                            Observación: {{$r_observacion}} 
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
                      
                        @if($r_orden=="serie")
                           Serie
                        @endif 

                        @if($r_orden=="fechaentrada")
                            Fecha de Entrada
                        @endif 

                        @if($r_orden=="cant")
                            Cantidad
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
                <th style="text-align:center; width:2%; background-color: #9b9b9b;">
                  #
                </th>
                <th style="text-align:center; width:4%; background-color: #9b9b9b;">
                    PAJUELA 
                </th>
                <th style="text-align:center; width:3%; background-color: #9b9b9b;">
                    CANTIDAD
                </th>
                <th style="text-align:center; width:5%; background-color: #9b9b9b;">
                  FECHA ENTRADA
                </th>
                <th style="text-align:center; width:8%; background-color: #9b9b9b;">
                  NOTA | FACT
                </th>
                <th style="text-align:left; width:15%; background-color: #9b9b9b;">
                  OBSERVACIÓN 
                </th>
            </tr>
        </thead>   
    </table> 
</div>


<div>
    <table class="table table-bordered">
        <thead>  
       
        </thead>
            <tbody>
                @foreach($entradaPajuela as $entrada)
                    <tr>
                        <td style="text-align:center; width:2%;"> 
                           {{$loop->iteration}}  
                        </td>
                        <td style="text-align:center; width:5%;"> 
                            {{$entrada->serie}}
                        </td>
                        <td style="text-align:center; width:5%;">
                            {{$entrada->cant}}
                        </td>
                        <td style="text-align:center; width:5%;">
                            @if(!is_null($entrada->fechaentrada))
                                {{\Carbon\Carbon::parse($entrada->fechaentrada)->format('d-m-Y')}}
                            @endif
                        </td>
                        
                        <td style="text-align:center; width:10%">
                            {{$entrada->notafactura}}
                        </td>
                        <td style="text-align:left; width:15%">
                            {{$entrada->obser}}
                        </td>
                    </tr>  
                @endforeach                                           
            </tbody>
    </table>
</div> 

 <br>
    <div class="row">
        <div class="col">
            <table>
                <tbody>
             
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                          CANT. REGISTROS
                        </th>
                        <th style="text-align:center; background-color: #fff;">
                           {{$cantregistro}}
                        </th>
                    </tr>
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
                    <th  colspan="2" style="text-align:center; background-color: #9b9b9b;">
                        RESUMEN
                    </th>
                </tr>
                <tr>
                    <th style="text-align:center; background-color: #9b9b9b;">
                        NOTA | FACTURA
                    </th>
                    <th style="text-align:center; background-color: #9b9b9b;">
                        CANT
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach($countFactura as $item)
                <tr>
                    <th style="text-align:center; background-color: #fff;">
                       {{$item->notafactura}} 
                    </th>
                    <th style="text-align:center; background-color: #fff;">
                        {{$item->totalFact}}
                    </th>
                </tr>
                @endforeach
                <tr>
                    <th style="text-align:center; background-color: #9b9b9b;">
                      TOTAL 
                    </th>
                    <th style="text-align:center; background-color: #fff;">
                       {{$entradaPajuela->sum('cant')}}
                    </th>
                </tr>
            </tbody>
        </table>
    </div>
</div>
      
@stop
