@extends('layouts.layouts')

@section('title', 'SISGA | Reporte Manejo de Vientre')

@section('content')

 <!--CABECERA DEL REPORTE --> 
    <div>
        <table class="table">
            <thead> 
                @if($formato=="html" or $formato=="Pdf")
                <tr>
                       <th rowspan="2" style="text-align: left; font-size: 10px; width:8%; border: none; background-color:#fff;">
                            <!--<img class="card-img-top logo" src="{{asset($finca->url_logo) }}">
                          
                            <img class="card-img-top logo" src="{{public_path().$logoFinca}}" alt="Logo de la Finca" width="110" height="50">-->

                            <img class="card-img-top logo" src="{{asset($logoFinca)}}" alt="Logo de la Finca" width="110" height="50">
                           
                       </th>
                       <th style="text-align: left; font-size: 18px; padding-left: 13px; vertical-align: bottom; border: none; background-color: #fff;">
                          {{$finca->nombre}}
                       </th>
                       <th style="text-align: center; font-size: 20px; width:25%; border: none; background-color: #fff;">
                            <!--
                                <img class="card-img-top logo1" src="{{public_path().'/imagenes/sisga_logo.png'}}" alt="SISGA" width="90" height="50">-->
                                <img class="card-img-top logo1" src="{{asset($logoSistema)}}" alt="SISGA" width="90" height="50">
                        
                       </th>     
                </tr> 
                <tr>
                   <th style="text-align:left; font-size: 15px; padding-left: 13px; border: none; background-color: #fff;"> 
                        Reporte: Manejo de Vientre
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
                        Reporte: Manejo de Vientre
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
                                Serie: {{$r_serie}} |
                            @endif 

                            @if(!is_null($r_tipo))
                                Tipología: {{$r_tipo}} |
                            @endif
                            @if(!is_null($r_lote))
                                Lote: {{$r_lote}} |
                            @endif
                            @if(!is_null($r_tgdesde))
                                Desde: {{\Carbon\Carbon::parse($r_tgdesde)->format('d-m-Y')}} |
                            @endif
                            @if(!is_null($r_tghasta))
                                Hasta: {{\Carbon\Carbon::parse($r_tghasta)->format('d-m-Y')}}  
                            @endif
                            @if(!is_null($r_nroparto))
                                Nro. Parto {{$r_operador}} {{$r_nroparto}} 
                            @endif
                            @if(!is_null($r_ida))
                                IDA {{$r_operador}} {{$r_ida}} 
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
                            @if($r_orden=="sganims.id_tipologia")
                                Tipología
                            @endif 
                             @if($r_orden=="sganims.nparto")
                                Nro. de Partos
                            @endif 
                        </th>
                </tr>
                <tr>
                        <th style="text-align:left; border: none; background-color: #fff;">
                            Estatus: 
                        </th>
                        <th colspan="2" style="text-align:left; border: none; background-color: #fff;">
                            @if($r_status==0)
                                Inactivo
                            @endif 
                            @if($r_status==1)
                                Activo 
                            @endif 
                        </th>
                </tr>
            </thead>
        </table>

    </div>
    <!--FIN DE CABECERA DEL REPORTE -->

<div>
     @foreach($mvmadres as $vientre)  
        <table class="table table-bordered">
            <thead>
             
            </thead>
            <!-- Creamos la tabla de los hijos-->
            <tbody>
                <tr>
                  <th colspan ="2" style="background-color:#9b9b9b; font-size: 13.5px; text-align: left;">VIENTRE: {{$vientre->serie}} </th>
                </tr>
                <!--filas de relleno -->
                <th style="font-size: 13.5px; text-align: left;">HISTÓRICO DE PESO:</th>
                      @foreach($vientre->sgpesos as $pesos )
                        <th>
                            {{$pesos->tipo}} : {{$pesos->peso}}  @if($pesos->peso>0)Kg @endif
                        </th>

                      @endforeach
                <tr>
                    <th style="text-align: left; font-size: 12px !important; width: 17%; background-color: #fff;">TIPO: {{$vientre->tipo}}</th>
                    
                    <th style="text-align: left; font-size: 12px !important;width: 17%; background-color: #fff;">F. NAC.: 
                        @if ( !is_null($vientre->fnac) )
                            {{\Carbon\Carbon::parse($vientre->fnac)->format('d-m-Y')}}
                        @endif
                    </th>
                    <th style="text-align: left; font-size: 12px !important;width: 17%; background-color: #fff;">A-M: 
                        @if($vientre->edad==null)
                        {{$vientre->anho.'-'.$vientre->mes}}
                        @else
                         {{''.$vientre->edad.''}}
                        @endif
                    </th>
                    <th style="text-align: left; font-size: 12px !important;width: 17%; background-color: #fff;">LOTE: {{$vientre->nombrelote}}</th>

                    <th style="text-align: left; font-size: 12px !important;width: 17%; background-color: #fff;">ÚLTIMO PARTO.: 
                        @if (!is_null($vientre->fecup) )
                            {{\Carbon\Carbon::parse($vientre->fecup)->format('d-m-Y')}}
                        @endif
                    </th>
                    
                    <th style="text-align: left; font-size: 12px !important; width: 17%; background-color: #fff;">PARTO REG.: {{$vientre->nparto}}</th>
                   
                </tr>

                <tr>
                    <th  style="text-align: left; font-size: 12px !important; background-color: #fff">N° SERVICIO (S).: {{$vientre->nservi}}</th>
                    <th  style="text-align: left; font-size: 12px !important; background-color: #fff">ÚLTIMO SERVICIO.: 
                        @if ( !is_null($vientre->fecus) )
                            {{\Carbon\Carbon::parse($vientre->fecus)->format('d-m-Y')}}
                        @endif 
                    </th>

                    <th style="text-align: left; font-size: 12px !important; background-color: #fff">N°. ABORTO: {{$vientre->nabortoreport}}</th>
                  
                    <th style="text-align: left; font-size: 12px !important; background-color: #fff ">N°. PREÑEZ NC: {{$vientre->npartonc}}</th>
                    
                    <th style="text-align: left; font-size: 12px !important; background-color: #fff">IDA: 
                        @if(is_null($vientre->pre_culminada))
                            {{$vientre->intdiaabi}}
                        @else
                            {{$vientre->ida}}
                        @endif
                    </th>         
                 
                    <th style="text-align: left; font-size: 12px !important; background-color: #fff">TORO | PAJUELA:
                    @if(is_null($vientre->pre_culminada))
                        {{$vientre->toropaj}} {{$vientre->torotemp}}
                    @endif
                    </th>
                </tr>
                <tr>
                    <th style="text-align: left; font-size: 12px !important; background-color: #fff ">F. APROX PARTO: 
                        @if(is_null($vientre->pre_culminada))
                            @if( !is_null($vientre->fecaproxparto) )
                                {{\Carbon\Carbon::parse($vientre->fecaproxparto)->format('d-m-Y')}}
                            @endif
                        @endif
                    </th>
                   

                     <th style="text-align: left; font-size: 12px !important; background-color: #fff">M. PREÑEZ: 
                        @if(is_null($vientre->pre_culminada))
                            {{$vientre->mesesprenada}}
                        @endif
                    </th>
                    
                    <th colspan="4" style="text-align: left; font-size: 12px !important; background-color: #fff">OBSERVACIÓN: {{$vientre->observa}}</th> 
                </tr>
           </tbody>
        </table>

        <!--filas de relleno 
        <tr></tr>
        Fin de Filas de Relleno-->


        
        <!--Cabeceras Columnas -->
            <table class="table table-bordered">
                <tbody>
                    @if($r_tipe==1) 
                        <tr>
                            <th style="text-align: center; font-size: 10px !important; width: 3%;"></th>
                            <th style="text-align: center; font-size: 11px !important; width: 7%;">CASO</th>
                            <th style="text-align: center; font-size: 11px !important; width: 12%;">SERIE</th>
                            <th style="text-align: center; font-size: 11px !important; width: 12%;">TIPO</th>
                            <th style="text-align: center; font-size: 11px !important;">PESO DESTETE</th>
                            <th style="text-align: center; font-size: 11px !important;">PADRE</th>
                            <th style="text-align: center; font-size: 11px !important;">FECHA PARTO|ABORTO</th>
                            <th style="text-align: center; font-size: 11px !important; width: 4%;">IEE</th>
                            <th style="text-align: center; font-size: 11px !important; width: 4%;">IEP</th>
                        </tr>
                        @foreach($vientre->sgmv1s as $cria )
                            <tr>
                                <td>
                                    @if( ($cria->status_actualizado==0) and (str_contains($cria->motivo_actualizado,'Muerte')))
                                        <span>+</span>
                                    @elseif(($cria->status_actualizado==0) and !(str_contains($cria->motivo_actualizado,'Muerte')))
                                        <span>x</span>
                                    @endif
                                </td>
                                <td style="text-align:center; text-transform: uppercase;">
                                    {{$cria->caso}}
                                </td>
                                <td style="text-align:center;">
                                    {{$cria->serie_hijo}}                                                 
                                </td>
                                <td style="text-align:center; width: 7%;">
                                    {{ $cria->tipo_actualizado }}
                                </td>
                                <td  style="text-align:center; width: 7%;">
                                    {{$cria->pesodestete_actualizado}}
                                </td>
                                <td  style="text-align:center; width: 7%;">
                                    {{$cria->codpadre}}
                                    {{$cria->pajuela}}
                                </td>
                                <td style="text-align:center; width: 10%;">
                                    @if( !is_null($cria->fecha) )
                                        {{\Carbon\Carbon::parse($cria->fecha)->format('d-m-Y')}}
                                    @endif
                                </td>
                                <td style="text-align:center;"> 
                                    {{$cria->iee_actual}}  
                                </td>
                                <td style="text-align:center;">
                                    {{$cria->ientpar_actual}} 
                                </td>   
                            </tr>
                        @endforeach  
                            <tr>
                                <th colspan ="2">
                                    Nro. CRÍAS: {{$vientre->sgmv1s->where('serie_hijo','!=', null)->count('serie_hijo')}}  
                                </th>
                                <th colspan="2">PROMEDIO PESO DESTETE</th>
                                <td style="text-align: center; font-weight: 600;">
                                    {{round($vientre->sgmv1s->avg('pesodestete_actualizado'),2)}}
                                </td>
                            </tr>                       
                    @endif    
                </tbody>
            </table>
         @endforeach
</div> 
 <br>

    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th colspan="2" style="background-color: #9b9b9b;">RESUMEN</th>
                    </tr>
                    <tr>
                        <th style="background-color: #9b9b9b;">
                           TIPO 
                        </th>
                        <th style="background-color: #9b9b9b;">CANT</th>
                    </tr>
                    @foreach($mvmadres->countBy('tipo') as $key =>$value)
                    <tr>
                        <th style="text-align: left;">
                           {{$key}}
                        </th>
                        <th>{{$value}}</th>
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
                <tbody>
                    
                    <tr>
                        <th style="background-color: #9b9b9b;">
                           CANTIDAD DE VIENTRES 
                        </th>
                        <th>{{$cantregistro}}</th>
                    </tr>
                </tbody>
            </table>
            
        </div>
    </div>

    <br>
    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th colspan="2" style="background-color: #9b9b9b;">LEYENDA</th>
                    </tr>
                    <tr>
                        <th style="text-align:left;">
                           x = Fuera de la Finca por Otros Motivos  
                        </th>
                    </tr>
                    <tr> 
                        <th style="text-align:left;">
                           + = Fuera de la Finca por Muerte
                        </th>
                    </tr>
                </tbody>
            </table>
            
        </div>
    </div>

     
@stop
