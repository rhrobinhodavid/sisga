<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Reporte Ficha del Animal</title>

        <!-- Fonts -->
        <!-- <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet"> -->

        <!-- CSS only -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">

    
        <!--<link rel="stylesheet" href="{{ env('APP_URL') }}/css/admin_custom.css"> -->
        <!-- Styles -->
        <style>
            /*
            * Estilos del membrete del reporte.
            */
            /**********************************/
            
            *
            {
               font-family: Arial, Helvetica, sans-serif;
               font-size: 13px;
            }
            .title-membrete
            {
               font-size: 20px;
               font-weight: 500;
               text-align: left;
               margin-right: 470px; 
            }
            .logo
            {
                width: 120px;
                height: 90px;
            }
            .logo1{
                width: 70px;
            }
            .title-system
            {
               font-size: 13px;
               font-style: 500;    
            }
             
            .title-report-name
            {
                font-size: 13px;
                font-weight: 500px;
                font-family: Arial, Helvetica, sans-serif;
                margin-right: 390px;
                line-height: 25px;
            }

            .table > :not(caption) > * > * {
                padding: .1rem .1rem;
                border: 1px solid #9b9b9b;
            }

            /**********************************/
            /*
            * Estilos De la tabla
            */

            th
            {
                text-align: center;
                vertical-align: middle;
               
                border: 1px solid #9b9b9b;
               
                color: #333;
                
                padding-left: 26px;
                padding-right: 26px;
                margin-top: 160px;
                font-size: 12px;
            } 


            td
            {
                text-align: center;
                border: 1px solid #9b9b9b;
                vertical-align: middle; 
            }   
            .resumen-data 
            {
               
                /*background-color: #b7b6b6;*/
                border:1px solid #9b9b9b;
                border-radius: 3px; 
                width: 100%;
            }
            .content-resumen-data 
            {
              font-size: 12px;
              line-height: 3;
              margin-left: 10px;   
              font-weight: 600;   
            }

            .page-break {
                page-break-after: always;
            }            
        </style> 
    </head>
    <body>
    
    @if($seriesBuscadas->count()>0)
        @foreach($seriesBuscadas as $item)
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
                                Reporte: Ficha del Animal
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
                                Reporte: Ficha del Animal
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
                                

                                </th>
                        </tr>
                    </thead>
                </table>

            </div>
            <!--FIN DE CABECERA DEL REPORTE -->
            <div>
                <div class="row">
                    <div class="col">
                    <table class="table">
                        <thead>

                        </thead>
                        <tbody>
                        
                                <tr>
                                    <th rowspan="6" style="width:50%;"><strong style="font-size:30px;">SERIE: {{$item->serie}} </strong> </th>
                                    <td  colspan="2" style="text-align:left;">FECHA NAC.:  @if( !is_null($item->fnac) )
                                                                                            {{\Carbon\Carbon::parse($item->fnac)->format('d-m-Y')}}
                                                                                            @endif</td>    
                                </tr>
                                <tr>
                                    <td colspan="2"  style="text-align:left;">TIPOLOGÍA.: {{$item->tipo}} ({{$item->nomenclatura}})</td>
                                </tr>
                                <tr>
                                    <td colspan="2"  style="text-align:left;">RAZA.: {{$item->descripcion}} ({{$item->nombreraza}})</td>
                                </tr>
                                <tr>
                                    <td  style="text-align:left;">MADRE.: {{$item->codmadre}}</td>
                                    <td  style="text-align:left;">PADRE.: 
                                        @if(!is_null($item->codpadre))
                                            {{$item->codpadre}}
                                        @else
                                            {{$item->pajuela}}
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td  colspan="2" style="text-align:left;">PELAJE.: {{$item->color_pelaje}}</td>
                                </tr>
                                <tr>
                                    <td colspan="2"  style="text-align:left;"> <strong>CHIP NRO.: {{$item->chipt_id}}</strong></td>
                                </tr>
                            
                        </tbody>
                    </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <table class="table">
                            <tbody>
                            
                                    <tr>
                                        <th style="text-align:center; background-color: #9b9b9b;">HISTORIAL DE PESO</th>   
                                    </tr>
                                    <tr>
                                        <td  style="text-align:left;">PESO NAC (Kg).: {{$item->pesoi}} </td>
                                    </tr>
                                    <tr>
                                        <td  style="text-align:left;">FECHA DESTETE.:
                                            @if( !is_null($item->fecdes) )
                                                {{\Carbon\Carbon::parse($item->fecdes)->format('d-m-Y')}}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td  style="text-align:left;">PESO DESTETE (Kg).: {{$item->pesodestete}}</td>
                                    </tr>
                                    <tr>
                                        <td  style="text-align:left;">PESO ACTUAL (Kg).: {{$item->pesoactual}}</td>
                                    </tr>
                                    <tr>
                                        <td  style="text-align:left;">FECHA ÚLTIMO PESO.: 
                                            @if( !is_null($item->fulpes) )
                                                {{\Carbon\Carbon::parse($item->fulpes)->format('d-m-Y')}}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td  style="text-align:left;">GDP.: {{$item->ultgdp}}</td>
                                    </tr>
                                
                            </tbody>
                        </table>
                    </div>
                    <div class="col">
                        <table class="table">
                            <tbody>
                                @if($item->sgprenhezs->count()>0)
                                    @foreach($item->sgprenhezs as $datosPrenez)
                                        <tr>
                                            <th colspan="2" style="text-align:center; background-color: #9b9b9b;">INFORMACIÓN REPORDUCTIVA</th>   
                                        </tr>
                                        <tr>
                                            <td  colspan="2" style="text-align:left;">FECHA EST. PREÑEZ.:
                                                @if( !is_null($datosPrenez->fepre) )
                                                    {{\Carbon\Carbon::parse($datosPrenez->fepre)->format('d-m-Y')}}
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td  colspan="2" style="text-align:left;">ÚLTIMA INSEMINACIÓN.: {{$datosPrenez->fecser}}</td>
                                        </tr>
                                        <tr>
                                            <td  colspan="2" style="text-align:left;">FECHA APROXIMADA DE PARTO.:  
                                                @if( !is_null($datosPrenez->fecha_partoIni) )
                                                    {{\Carbon\Carbon::parse($datosPrenez->fecha_partoIni)->format('d-m-Y')}}
                                                @else
                                                -
                                                @endif
                                                | 
                                                @if( !is_null($datosPrenez->fecha_partoFin) )
                                                    {{\Carbon\Carbon::parse($datosPrenez->fecha_partoFin)->format('d-m-Y')}}
                                                @else
                                                -
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td  style="text-align:left;">IDA.: {{$datosPrenez->intdiaabi}}</td>
                                            <td  style="text-align:left;">IEP.: {{$datosPrenez->intestpar}}</td>
                                        </tr>
                                        <tr>
                                            <td  style="text-align:left;">TORO.: {{$datosPrenez->torotemp}}</td>
                                            <td  style="text-align:left;">PAJUELA.: {{$datosPrenez->toropaj}}</td>
                                        </tr>
                                        <tr>
                                            <td  colspan="2" style="text-align:left;">TIMEPO GESTACIÓN (MESES).: {{$datosPrenez->tiempo_gestacion}}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                            <th colspan="2" style="text-align:center; background-color: #9b9b9b;">INFORMACIÓN REPORDUCTIVA</th>   
                                        </tr>
                                        <tr>
                                            <td  colspan="2" style="text-align:left;">FECHA EST. PREÑEZ.: -
                                            </td>
                                        </tr>
                                        <tr>
                                            <td  colspan="2" style="text-align:left;">ÚLTIMA INSEMINACIÓN.: - </td>
                                        </tr>
                                        <tr>
                                            <td  colspan="2" style="text-align:left;">FECHA APROXIMADA DE PARTO.: - | -
                                            </td>
                                        </tr>
                                        <tr>
                                            <td  style="text-align:left;">IDA.: - </td>
                                            <td  style="text-align:left;">IEP.: - </td>
                                        </tr>
                                        <tr>
                                            <td  style="text-align:left;">TORO.: - </td>
                                            <td  style="text-align:left;">PAJUELA.: - </td>
                                        </tr>
                                        <tr>
                                            <td  colspan="2" style="text-align:left;">TIMEPO GESTACIÓN (MESES).: -</td>
                                        </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <table class="table">
                            <tbody>
                                
                                    <tr>
                                        <th colspan="5" style="text-align:center; background-color: #9b9b9b;">INFORMACIÓN PRODUCTIVA DE LA MADRE</th>   
                                    </tr>
                                    @if($item->sglecas->count()>0)
                                        @foreach($item->sglecas as $datosProdu) 
                                        <tr>
                                        
                                            <td  style="text-align:left;">NRO. CICLO.: {{$datosProdu->nro_ciclo}}</td>
                                            <td  style="text-align:left;">LACT ACUMULADA (L).: {{$datosProdu->lactancia_acumulada}}</td>
                                            <td  style="text-align:left;">NRO. PESAJE.:  {{$datosProdu->nro_pesaje}}</td>
                                            <td  style="text-align:left;">DÍAS EN ORDEÑO.: {{$datosProdu->dias_acumulado}}</td>
                                        </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                        
                                            <td  style="text-align:left;">NRO. CICLO.: -</td>
                                            <td  style="text-align:left;">LACT ACUMULADA (L).: - </td>
                                            <td  style="text-align:left;">NRO. PESAJE.:  - </td>
                                            <td  style="text-align:left;">DÍAS EN ORDEÑO.: -</td>
                                        </tr>
                                    @endif
                                    
                                
                            </tbody>
                        </table>
                    </div>
                
                </div>

                <div class="row">
                    <div class="col">
                        <table class="table">
                            <tbody>
                            
                                    <tr>
                                        <th colspan="5" style="text-align:center; background-color: #9b9b9b;">VALORES PROMEDIOS</th>   
                                    </tr>
                                    @if($item->promproduccion->count()>0)
                                    @foreach($item->promproduccion as $promProdu) 
                                        <tr>
                                            <td  style="text-align:center;">PROM A.M. (L)</td>
                                            <td  style="text-align:center;">PROM A.P. (L)</td>
                                            <td  style="text-align:center;">PROM TOTAL (L)</td>
                                            <td  style="text-align:center;">PROM ACUM (L)</td>
                                            <td  style="text-align:center;">PROM PEZONES ACT (L)</td>
                                        </tr>
                                        <tr>
                                            <td  style="text-align:center;">{{$promProdu->promam}}</td>
                                            <td  style="text-align:center;">{{$promProdu->prompm}}</td>
                                            <td  style="text-align:center;">{{$promProdu->promtotal}}</td>
                                            <td  style="text-align:center;">{{$promProdu->promlactacu}}</td>
                                            <td  style="text-align:center;">{{$promProdu->prompezones}}</td>
                                        </tr>
                                    @endforeach
                                    @else
                                        <tr>
                                            <td  style="text-align:center;">PROM A.M. (L)</td>
                                            <td  style="text-align:center;">PROM A.P. (L)</td>
                                            <td  style="text-align:center;">PROM TOTAL (L)</td>
                                            <td  style="text-align:center;">PROM ACUM (L)</td>
                                            <td  style="text-align:center;">PROM PEZONES ACT (L)</td>
                                        </tr>
                                        <tr>
                                            <td  style="text-align:center;"> - </td>
                                            <td  style="text-align:center;"> - </td>
                                            <td  style="text-align:center;"> - </td>
                                            <td  style="text-align:center;"> - </td>
                                            <td  style="text-align:center;"> - </td>
                                        </tr>
                                    @endif    
                            </tbody>
                        </table>
                    </div>
                
                </div>

                <div class="row">
                    <div class="col">
                        <table class="table">
                            <tbody>
                                
                                    <tr>
                                        <th colspan="4" style="text-align:center; background-color: #9b9b9b;">PEDIGREE</th>   
                                    </tr>

                                    @if($item->sgpedigree->count()>0)
                                        @foreach($item->sgpedigree as $pedigree)
                                            <tr>
                                                <td rowspan="8">SERIE: <strong>{{$pedigree->serie}}</strong></td>
                                                <td rowspan="4"> PADRE: <strong> {{$pedigree->padre}} </strong></td>
                                                <td rowspan="2">PADRE:  <strong>{{$pedigree->padre_p}}  </strong></td>
                                                <td>PADRE:  <strong>{{$pedigree->padre_p_p}} </strong></td> {{--C4F1--}}
                                            </tr>
                                            <tr>
                                                <td>MADRE:  <strong>{{$pedigree->madre_p_p}} </strong></td>
                                            </tr>
                                            <tr>
                                                <td rowspan="2">MADRE: <strong> {{$pedigree->madre_p}} </strong></td>
                                                <td>PADRE: <strong> {{$pedigree->padre_m_p}} </strong></td> {{--C4F1--}}
                                            </tr>
                                            <tr>
                                                <td>MADRE: <strong> {{$pedigree->madre_m_p}} </strong></td>
                                            </tr>
                                            <tr>
                                                <td rowspan="4">MADRE: <strong> {{$pedigree->madre}} </strong></td>
                                                <td rowspan="2">PADRE:  <strong>{{$pedigree->padre_m}} </strong></td>
                                                <td>PADRE: <strong> {{$pedigree->padre_p_m}} </strong></td>
                                            </tr>
                                            <tr>
                                                <!--<td>SERIE 4</td>-->
                                                <td>MADRE: <strong> {{$pedigree->madre_p_m}} </strong></td>
                                            
                                            </tr>
                                            <tr>
                                                <!-- <td>SERIE PADRE 5</td> -->
                                                <td rowspan="2">MADRE: <strong> {{$pedigree->madre_m}} </strong></td>
                                                <td>PADRE: <strong> {{$pedigree->padre_m_m}} </strong></td> {{--C4F7--}}
                                            </tr>
                                            <tr>
                                                <!--  <td>SERIE PADRE 7</td> -->
                                                <td>MADRE: <strong> {{$pedigree->madre_m_m}} </strong></td>
                                                
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                                <td rowspan="8">SERIE {{$item->serie}}</td>
                                                <td rowspan="4"> SERIE PADRE: 
                                                    <?php
                                                        $codigoPadre =  (!is_null($item->codpadre)) ? $item->codpadre : $item->pajuela ;  
                                                    ?>
                                                    <strong> {{$codigoPadre}} </strong> 
                                                </td>

                                                <td rowspan="2">
                                                    SERIE PADRE:
                                                    <?php
                                                        $ascendenciaExterna = null;
                                                        $ascendenciaInterna = null;
                                                        
                                                        if(!is_null($codigoPadre)){
                                                            $ascendenciaExterna = $pedrigreeGeneral->where('serie',$codigoPadre)->first();                                                                                              
                                                            $ascendenciaInterna = $raices->where('serie',$codigoPadre)->first();  
                                                        }    
                                                        
                                                    ?>
                                                    @if(!is_null($ascendenciaExterna))
                                                        <strong> {{ $ascendenciaExterna->padre}} </strong>  
                                                    @else
                                                        <?php 
                                                            $padre_p = null;
                                                            if(!is_null($ascendenciaInterna)){
                                                                $padre_p = $ascendenciaInterna->codpadre;
                                                            }                    
                                                        ?>   
                                                        <strong> {{$padre_p}} </strong>          
                                                    @endif
                                                </td>
                                                <td>SERIE PADRE: 
                                                    @if(!is_null($ascendenciaExterna))
                                                    <strong> {{$ascendenciaExterna->padre_p}} </strong>
                                                    @else
                                                        <?php
                                                            $padre_p_p = null;
                                                            if(!is_null($padre_p)){          
                                                                $ascendenciaInterna = $raices->where('serie',$padre_p)->first();
                                                                $padre_p_p =  (!is_null($ascendenciaInterna)) ? $ascendenciaInterna->codpadre : null ; 
                                                            } 
                                                        ?>
                                                    <strong> {{$padre_p_p}}   </strong>        
                                                    @endif
                                                </td> {{--C4F1--}}
                                            </tr>
                                            <tr>
                                                <td>SERIE MADRE:
                                                    @if(!is_null($ascendenciaExterna))
                                                    <strong> {{$ascendenciaExterna->padre_m}}  </strong>  
                                                    @else
                                                        <?php
                                                         $madre_p_p = null;
                                                         if(!is_null($padre_p)){          
                                                            $ascendenciaInterna = $raices->where('serie',$padre_p)->first();                                                            
                                                            $madre_p_p = (!is_null($ascendenciaInterna)) ?  $ascendenciaInterna->codmadre : null ; 
                                                         }  
                                                        ?>
                                                        <strong>{{$madre_p_p}}</strong>             
                                                    @endif

                                                </td>
                                            </tr>
                                            <tr>
                                                <td rowspan="2">SERIE MADRE:
                                                    @if(!is_null($ascendenciaExterna))
                                                    <strong> {{ $ascendenciaExterna->madre}}  </strong>  
                                                    @else
                                                    <?php 
                                                        $madre_p = null;
                                                        if(!is_null($codigoPadre)){ 
                                                            $ascendenciaInterna = $raices->where('serie',$codigoPadre)->first();
                                                            $madre_p = (!is_null($ascendenciaInterna)) ?  $ascendenciaInterna->codmadre : null ; 
                                                        } 
                                                    ?>   
                                                    <strong>{{$madre_p}}</strong>         
                                                    @endif    
                                                </td>
                                                <td>SERIE PADRE:
                                                    @if(!is_null($ascendenciaExterna))
                                                    <strong> {{$ascendenciaExterna->madre_p}} </strong>  
                                                    @else
                                                        <?php
                                                            $padre_m_p = null;
                                                            if(!is_null($madre_p)){ 
                                                                $ascendenciaInterna = $raices->where('serie',$madre_p)->first();
                                                                $padre_m_p = (!is_null($ascendenciaInterna)) ?  $ascendenciaInterna->codpadre : null ;
                                                            } 
                                                        ?>
                                                        <strong> {{$padre_m_p}}  </strong>         
                                                    @endif

                                                </td> {{--C4F1--}}
                                            </tr>
                                            <tr>
                                                <td>SERIE MADRE:
                                                    @if(!is_null($ascendenciaExterna))
                                                    <strong> {{$ascendenciaExterna->madre_m}} </strong>  
                                                    @else
                                                        <?php
                                                            $madre_m_p = null;
                                                            if(!is_null($madre_p)){ 
                                                                $ascendenciaInterna = $raices->where('serie',$madre_p)->first();
                                                                $madre_m_p = (!is_null($ascendenciaInterna)) ?  $ascendenciaInterna->codmadre : null ;
                                                            }
                                                        ?>
                                                        <strong>{{$madre_m_p}}</strong>          
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td rowspan="4">SERIE MADRE:
                                                <strong> {{$item->codmadre}} </strong>  
                                                </td>
                                                <td rowspan="2">SERIE PADRE:
                                                    <?php
                                                        $ascendenciaExterna = $pedrigreeGeneral->where('serie',$item->codmadre)->first();
                                                        $ascendenciaInterna = $raices->where('serie',$item->codmadre)->first();
                                                    ?>
                                                    @if(!is_null($ascendenciaExterna))
                                                        <strong> {{ $ascendenciaExterna->padre}} </strong>  
                                                    @else
                                                        <?php 
                                                            $padre_m = null;
                                                            if(!is_null($ascendenciaInterna)){
                                                                $padre_m = $ascendenciaInterna->codpadre; 
                                                            }
                                                        ?>   
                                                        <strong> {{$padre_m}} </strong>          
                                                    @endif
                                                </td>

                                                <td>SERIE PADRE:
                                                    @if(!is_null($ascendenciaExterna))
                                                    <strong> {{$ascendenciaExterna->padre_p}} </strong>
                                                    @else
                                                        <?php
                                                            $padre_p_m = null;

                                                            if(!is_null($padre_m)){
                                                                $ascendenciaInterna = $raices->where('serie',$padre_m)->first();
                                                                $padre_p_m = (!is_null($ascendenciaInterna)) ?   $ascendenciaInterna->codpadre : null ;
                                                            }
                                                        ?>
                                                    <strong> {{$padre_p_m}} </strong>        
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <!--<td>SERIE 4</td>-->
                                                <td>SERIE MADRE:
                                                    @if(!is_null($ascendenciaExterna))
                                                    <strong> {{$ascendenciaExterna->padre_m}}  </strong>  
                                                    @else
                                                        <?php
                                                            $madre_p_m = null;
                                                            if(!is_null($padre_m)){
                                                                $ascendenciaInterna = $raices->where('serie',$padre_m)->first();
                                                                $madre_p_m  = (!is_null($ascendenciaInterna)) ?  $ascendenciaInterna->codmadre : null ;
                                                            }
                                                        ?>
                                                        <strong>{{$madre_p_m}}</strong>             
                                                    @endif
                                                </td>
                                            
                                            </tr>
                                            <tr>
                                                <!-- <td>SERIE PADRE 5</td> -->
                                                <td rowspan="2">SERIE MADRE:
                                                    @if(!is_null($ascendenciaExterna))
                                                    <strong> {{ $ascendenciaExterna->madre}}  </strong>  
                                                    @else
                                                    <?php 
                                                        $madre_m = null;
                                                        if(!is_null($item->codmadre)){
                                                            $ascendenciaInterna = $raices->where('serie',$item->codmadre)->first();
                                                            $madre_m = (!is_null($ascendenciaInterna)) ?  $ascendenciaInterna->codmadre : null ;
                                                        }
                                                    ?>   
                                                    <strong>{{$madre_m}}</strong>         
                                                    @endif        
                                                </td>
                                                <td>SERIE PADRE:
                                                    @if(!is_null($ascendenciaExterna))
                                                    <strong> {{$ascendenciaExterna->madre_p}} </strong>  
                                                    @else
                                                        <?php
                                                            $padre_m_m = null;
                                                            if(!is_null($madre_m)){
                                                                $ascendenciaInterna = $raices->where('serie',$madre_m)->first();
                                                                $padre_m_m =  (!is_null($ascendenciaInterna)) ?  $ascendenciaInterna->codpadre : null ;
                                                            }
                                                        ?>
                                                    <strong> {{$padre_m_m}} </strong>           
                                                    @endif

                                                </td> {{--C4F7--}}
                                            </tr>
                                            <tr>
                                                <!--  <td>SERIE PADRE 7</td> -->
                                                <td>SERIE MADRE:
                                                    @if(!is_null($ascendenciaExterna))
                                                    <strong> {{$ascendenciaExterna->madre_m}} </strong>  
                                                    @else
                                                        <?php
                                                            $madre_m_m = null;
                                                            if(!is_null($madre_m)){
                                                                $ascendenciaInterna = $raices->where('serie',$madre_m)->first();
                                                                $madre_m_m = (!is_null($ascendenciaInterna)) ?  $ascendenciaInterna->codmadre : null ;
                                                            }
                                                        ?>
                                                        <strong>{{$madre_m_m}} </strong>          
                                                    @endif
                                                </td>
                                                
                                            </tr>
                                    
                                    @endif
                            </tbody>
                        </table>
                    </div>
                
                </div>

                <div class="row">
                    <div class="col">
                        <table class="table">
                            <tbody>
                                    <tr>
                                        <td style="text-align:left; background-color: #eaeaea;">PROM. DESTETE DE LA MADRE (KG).: 
                                            <?php
                                                $pesoPromDestete = $raices->where('codmadre',$item->codmadre)->avg('pesodestete');                        
                                            ?>
                                            <strong> {{round($pesoPromDestete,2)}} </strong>
                                        </td>   
                                    </tr>
                            </tbody>
                        </table>
                    </div>
                
                </div>

                <div class="page-break"></div>
            </div>
        @endforeach
    @else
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
                            Reporte: Ficha del Animal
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
                            Reporte: Ficha del Animal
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
                            

                            </th>
                    </tr>
                </thead>
            </table>

        </div>
        <!--FIN DE CABECERA DEL REPORTE -->
        
        <diV>
            <div class="row">
                <div class="col">
                     <table class="table">
                        <tbody>
                            <tr>
                                <th style="text-align:center;">
                                    <h3>FICHA NO ENCONTRADA</h3>
                                </th> 
                            </tr>
                        </tbody>
                     </table>
                </div>
            </div>
        </div>
    @endif
<!--<script type="text/javascript"> 
  window.addEventListener("load", window.print());
</script> -->
    </body>
</html>
