@extends('layouts.layouts')

@section('title', 'SISGA | Estadística de Nacimientos')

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
                        Reporte: Estadística de Nacimientos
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
                        Reporte: Estadística de Nacimientos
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
                            @if(!is_null($r_yearProd))
                                Año Productivo: {{$r_yearProd}} 
                            @endif 
                            @if(!is_null($r_calendar))
                                Año Calendario: {{$r_calendar}} 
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
        <table class="table table-bordered">
            <thead>
                
            </thead>
            <tbody>
                <tr>
                    
                    <th colspan="{{$naciPorAnho->count()+1}}" style="text-align:center; background-color: #9b9b9b;">NACIMIENTOS POR AÑOS</th>
                </tr>
                <tr>
                    <th></th>
                    <th colspan="{{$naciPorAnho->count()}}" style="text-align:center; background-color: #EAEAEA;">AÑOS</th>
                </tr>

                <tr>
                    <th  style="text-align:center; background-color: #EAEAEA;">MESES</th>
                    @foreach($naciPorAnho as $key => $value)
                        <th style="text-align:center;">{{$key}}</th>
                    @endforeach    
                </tr>
              
                
                @foreach($arrMes as $key => $value)   

                <tr>
                    <th  style="text-align:center; background-color: #EAEAEA;">{{$key}}</th>
                    @foreach($naciPorAnho as $nG => $naci)
                        <th style="text-align:center;">
                        @foreach($naci as $item)
                           
                            @if($item->anho == $nG && $item->mes==$value)
                                {{$item->total_partos}}
                            @endif
                       
                        @endforeach
                        </th>     
                    @endforeach    
                </tr>
                @endforeach
                
                <tr>
                    <th style="text-align:center; background-color: #9b9b9b;">NACIMIENTO ANUAL</th>
                    @foreach($naciPorAnho as $nG => $naci)
                    <th style="text-align:center; background-color: #9b9b9b;">
                        @foreach($arraTotal as $keys => $totalNac)
                           
                            @if($keys == $nG)
                                {{$totalNac}}
                            @endif
                       
                        @endforeach

                    </th>
                    @endforeach    
                </tr>
            </tbody>
        </table>
    </div>
    
    <br>
    <div class="row">
        <table class="table table-bordered">
            <thead>
           
            </thead>
            <tbody>
                <tr>
                    <th colspan="5" style="text-align:center; background-color: #9b9b9b;">ESTADÍSTICAS DE NACIMIENTOS</th>
                </tr>  
                <tr>
                   <th colspan="2">
                      
                   </th>
                   <th style="text-align:center; background-color: #eaeaea;">
                      NACIMIENTOS 
                   </th>
                   <th colspan="2" style="text-align:center; background-color: #eaeaea;">
                      MUERTES ANTES DEL DESTETE
                   </th>
                </tr>
                <tr>   
                   <th style="text-align:center; background-color: #eaeaea;">
                     #
                   </th>
                   <th style="text-align:center; background-color: #eaeaea;">
                      AÑO 
                   </th>
                   <th style="text-align:center; background-color: #eaeaea;">
                     CANTIDAD
                   </th>
                   <th style="text-align:center; background-color: #eaeaea;">
                      CANTIDAD
                   </th>
                   <th style="text-align:center; background-color: #eaeaea;">
                       %
                   </th>
                </tr>
                    @foreach($naciAnuales as $item)
                    <tr>   
                       <th>
                        {{$loop->iteration}}
                       </th>
                       <th>
                         {{$item->anhoparto}}
                       </th>
                       <th>
                         {{$item->cantPartos}}
                       </th>
                        <th>
                            @foreach($naciMuertos as $value)   
                                @if($value->anhonac == $item->anhoparto)
                                    {{$value->cantnac}}
                                @endif
                            @endforeach   
                        </th>
                        <th>
                            @foreach($naciMuertos as $value)   
                                @if($value->anhonac == $item->anhoparto)
                                    @if($item->anhoparto!=0)
                                      {{round((($value->cantnac)*100)/$item->cantPartos,2) }}  
                                    @endif
                                @endif
                            @endforeach   
                        </th>
                        
                    </tr>
                    @endforeach
                   <tr>
                       <th colspan="2" style="text-align:center; background-color: #9b9b9b;">TOTAL</th>


                       <th> {{$sumcantPartos}}</th>
                       <th> {{$sumNacMuertos}}</th>
                       <th> 
                          @if($totalNac!=0)
                            {{round( (($sumNacMuertos*100)/$sumcantPartos),2)}}
                          @endif   
                        </th>
                   </tr>
                </tbody>
        </table>
    </div>
     
@stop
