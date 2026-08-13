<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Temporada Reproductiva</title>

        <!-- Fonts -->
        <!-- <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
        -->
        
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
     <!--CABECERA DEL REPORTE --> 
    <div>
        <table class="table">
            <thead> 
                @if($formato=="html" or $formato=="Pdf")
                    <tr>
                           <th rowspan="2" style="text-align: left; font-size: 10px; width:8%; border: none; background-color:#fff;">
                                
                                <img class="card-img-top logo" src="{{asset($logoFinca)}}" alt="Logo de la Finca" width="110" height="50">

                           </th>
                           <th style="text-align: left; font-size: 18px; padding-left: 13px; vertical-align: bottom; border: none; background-color: #fff;">
                              {{$finca->nombre}}
                           </th>
                           <th style="text-align: center; font-size: 20px; width:25%; border: none; background-color: #fff;">
                                
                                <img class="card-img-top logo1" src="{{asset($logoSistema)}}" alt="SISGA" width="90" height="50">
                            
                           </th>     
                    </tr> 
                    <tr>
                       <th style="text-align:left; font-size: 15px; padding-left: 13px; border: none; background-color: #fff;"> 
                            Reporte: Temporada Reproductiva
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
                            Reporte: Temporada Reproductiva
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
                            @if(!is_null($r_tempReprod))
                                {{$r_tempReprod}} 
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

                            @if($r_orden=="sgmontas.fecreg")
                               Fecha Entrada
                            @endif 

                            @if($r_orden=="tipoentrante")
                               Tipología Entrante
                            @endif 

                            @if($r_orden=="sgmontas.fecfinrepaso")
                               Fecha Salida
                            @endif

                            @if($r_orden=="tipologia_salida")
                               Tipología Salida
                            @endif

                            @if($r_orden=="tipoactual")
                               Tipología Actual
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
                <tr>
                        <th style="text-align:left; border: none; background-color: #fff;">
                            Reporte Tipo: 
                        </th>
                        <th colspan="2" style="text-align:left; border: none; background-color: #fff;">
                            {{$r_tiporeporte}} 
                        </th>
                </tr>
            </thead>
        </table>

    </div>
    <!--FIN DE CABECERA DEL REPORTE -->   
         
    <div>
    <!-- Tabla Datos Temporada-->
    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
            <tbody>  
                <tr>
                    @foreach($temporadaQuery as $value)      
                       <th style="text-align:left; border: none;">
                          Inicio.: {{\Carbon\Carbon::parse($value->fecini)->format('d-m-Y')}}
                       </th>
                       <th style="text-align:left; border: none;">
                          Fin.: {{\Carbon\Carbon::parse($value->fecfin)->format('d-m-Y')}}
                       </th>
                       <th style="text-align:left; border: none;">
                          Estatus.: {!!$value->fecdefcierre==null? "NO CERRADA": "CERRADA"!!} 
                          @if(!is_null($value->fecdefcierre))
                            {{\Carbon\Carbon::parse($value->fecdefcierre)->format('d-m-Y')}} 
                          @endif
                       </th>
                    @endforeach                            
                </tr>
            </tbody>
            </table>
        </div>
    </div>
    <br>     
    
    @if($retVal==1) 
        <div>
            <table class="table">
                <thead>
                    <tr>
                        <th style="text-align:center">DETALLE</th>
                    </tr>
                </thead>
            </table> 
        </div>      
        <!-- Tabla Datos del Ciclo y luego el detalle-->    
        @foreach($cicloQuery as $key => $cQ)
                @foreach($cQ as $item)
                    <table class="table">  
                        <thead>  
                            <tr>
                               <th style="text-align:left;  background-color: #9b9b9b;">
                                  CICLO.: {{$key}}
                               </th>
                               <th style="text-align:left;  background-color: #9b9b9b;">
                                  INICIO.: {{$item->fechainicialciclo}}
                               </th>
                               <th style="text-align:left;  background-color: #9b9b9b;">
                                  FIN.: {{$item->fechafinalciclo}}
                               </th>
                               <th style="text-align:left;  background-color: #9b9b9b;">
                                  TIPO MONTA.:  {{$item->tipomonta}}
                               </th>
                               <th style="text-align:left;  background-color: #9b9b9b;">
                                  DURACIÓN.:   {{$item->duracion}}
                               </th>
                            </tr>
                        </thead>
                    </table>
                    <table class="table">
                        <tbody>
                        @foreach($loteMonta as $k => $vlr)
                            @if($k == $key)
                                <tr>
                                    <th style="text-align:center;  background-color: #9b9b9b;">
                                      #
                                   </th>
                                   <th style="text-align:center; background-color: #9b9b9b;">
                                      SERIE 
                                   </th>
                                   <th style="text-align:center; background-color: #9b9b9b;">
                                      N° CHIP 
                                   </th>
                                   <th style="text-align:center;  background-color: #9b9b9b;">
                                      FECHA ENTRADA 
                                   </th>
                                   
                                   <th style="text-align:center;  background-color: #9b9b9b;">
                                      TIPOLOGÍA ENTRADA
                                   </th>
                                  
                                   <th style="text-align:center;  background-color: #9b9b9b;">
                                      FECHA SALIDA
                                   </th>
                                   <th style="text-align:center;  background-color: #9b9b9b;">
                                      TIPOLOGÍA SALIDA
                                   </th>
                                   <th style="text-align:center;  background-color: #9b9b9b;">
                                      TIPOLOGÍA ACTUAL
                                   </th>
                                </tr>
                                @foreach($vlr as $item)
                                    <tr>
                                        <td style="text-align:center;"> 
                                            {{$loop->iteration}}
                                        </td>
                                        <td style="text-align:center;"> 
                                            {{$item->serie}}
                                        </td>
                                         <td style="text-align:center;"> 
                                            {{$item->chipt_id}}
                                        </td>
                                        <td style="text-align:center;">
                                            @if ( !is_null($item->fecreg) )
                                                {{\Carbon\Carbon::parse($item->fecreg)->format('d-m-Y')}}
                                            @endif    
                                        </td>
                                       
                                        <td style="text-align:center;">
                                            {{$item->tipoentrante}}
                                        </td>
                                        
                                        <td style="text-align:center;">
                                            @if( !is_null($item->fecfinrepaso) )
                                                {{\Carbon\Carbon::parse($item->fecfinrepaso )->format('d-m-Y')}}
                                            @endif
                                                
                                        </td>
                                        <td style="text-align:center;">
                                            {{$item->tipologia_salida}}
                                        </td>
                                        
                                        <td style="text-align:center;">
                                            {{$item->nomenclaturaactual}}

                                        </td>
                                    </tr> 
                                @endforeach    
                            @endif
                        @endforeach
                        </tbody>
                    </table>
                    {{-- 
                    <table class="table">
                        <tbody>
                            <!-- Datos Estadisticos por Lote-->
                            @foreach($loteMonta as $k => $vlr)
                                @if($k == $key)
                                    <tr>
                                        <th style="text-align:left; font-size:12px;">ESTADÍSTICA DE ENTRADA</th>
                                    </tr>
                                    <tr>
                                        <th>Nro. Series en Lote</th>
                                         @foreach ($vlr->countBy('tipoentrante') as $i => $valor)
                                            <th>Nro. {{$i}}</th>
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <th>{{$vlr->count()}}</th>
                                         @foreach ($vlr->countBy('tipoentrante') as $i => $valor)
                                            <th> {{$valor}}</th>
                                        @endforeach
                                    </tr> 
                                    <tr>
                                        <th>{{ round(($vlr->count()*100)/$vlr->count(),2) }} %</th>
                                         @foreach ($vlr->countBy('tipoentrante') as $i => $valor)
                                            <th>
                                                @if( ($vlr->count()<>0) )
                                                  {{ round(($valor * 100)/$vlr->count(),2) }} %
                                                @endif 
                                                
                                            </th>
                                        @endforeach
                                    </tr>                               
                                @endif 
                                
                            @endforeach           
                        </tbody>
                    </table>
                    <table class="table">
                        <tbody>
                            <!-- Datos Estadisticos por Lote-->
                            @foreach($loteMontaSalida as $k => $vlr)
                                @if($k == $key)
                                    <tr>
                                        <th style="text-align:left; font-size:12px;">ESTADÍSTICA DE SALIDA</th>
                                    </tr>
                                    <tr>
                                        <th>Nro. Vientres en Lote</th>
                                         
                                         @foreach ($vlr->countBy('tipologia_salida') as $i => $valor)
                                            <th>
                                                {!!$i<>null? $i : "TIPO S = E" !!}
                                            </th>        
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <!--Contamos solo las hembras-->
                                        <th>
                                            @foreach ($vlr->countBy('sexo') as $s => $hvalor)
                                                @if($s==0)
                                                    {{$aux=$hvalor}}
                                                @endif 
                                            @endforeach
                                        </th>
                                        
                                            
                                        @foreach ($vlr->countBy('tipologia_salida') as $i => $valor)
                                            <th>
                                                {{$valor}}  
                                            </th>        
                                        @endforeach
                                    </tr> 
                                    <tr>
                                        <th>
                                            {{ round(($hvalor*100)/$hvalor,2) }} %
                                        </th>

                                            @foreach ($vlr->countBy('tipologia_salida') as $i => $valor)
                                                   
                                                @if( ($hvalor<>0) )
                                                <th>
                                                    {{ round(($valor * 100)/ $aux,2) }} %
                                                </th>  
                                                @endif 
                                                
                                            @endforeach
                                    </tr>   
                                @endif 
                                
                            @endforeach           
                        </tbody>
                    </table>
                    --}}
                @endforeach     
        @endforeach    
    
        <!-- ANIMALES ENTRANTES EN MONTA X TIPOLOGIA-->
        <br>
        <div class="row">
            <div class="col-6">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th colspan ="3" style="text-align:center; background-color:#9b9b9b;">
                            ANIMALES EN MONTA POR TIPOLOGÍA 
                            </th>    
                        </tr>
                        <tr>
                            <th style="text-align:center; background-color:#eaeaea;">
                                TIPOLOGÍA
                            </th>
                            <th style="text-align:center; background-color:#eaeaea;">
                                ENTRANTES
                            </th>
                        </tr>
                        @foreach($arrTipoMain as $pey => $value)
                        <tr>
                            <td>
                                {{$pey}}
                            </td>
                            <td>
                                @foreach($animalEntrateTipo as $ekey => $vlr)
                                    @if($ekey == $pey)
                                        {{$vlr}}
                                    @endif
                                @endforeach
                            </td>
                           
                        </tr>
                        @endforeach
                        <tr>
                            <th style="text-align:center; background-color: #9b9b9b;">
                                TOTAL
                            </th>
                            <td style="font-weight: 600;">
                                {{$animalEntrateTipo->sum()}}
                            </td>
                        </tr>

                    </tbody>
                </table>    
            </div>
        </div>
        <!-- /.END-->

    @endif

    <div class="row">
        <div class="col">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;"> 
                            @if(!is_null($r_tempReprod))
                                {{$r_tempReprod}} 
                            @endif 
                        </th>
                    </tr>
                </tbody>
            </table> 
        </div>
    </div>
    <!-- ANIMALES ENTRANTES EN MONTA x LOTES -->
    <br>
    <div class="row">
        <div class="col-4">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th colspan="2" style="text-align:center; background-color: #FFF; border:none;"></th>
                        <th colspan="4" style="text-align:center; background-color: #FFF;">1ERA ETAPA</th>
                    
                    </tr>
                    <tr>
                        <th colspan="2" style="text-align:center; background-color: #FFF; border:none;"></th>
                        <th colspan="4" style="text-align:center; background-color: #9b9b9b;">
                            DISTRIBUCIÓN DE ANIMALES (ENTRADA)
                        </th>
                    </tr>
                    
                    <tr>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            #
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            LOTE DE TEMPORADA
                        </th>

                        <th style="text-align:center; background-color: #EAEAEA;">
                            H
                        </th>

                        <th style="text-align:center; background-color: #EAEAEA;">
                            M
                        </th>

                    </tr>
                    @foreach($cicloQuery as $key => $cQ)
                        <tr>
                            <td>
                                {{$loop->iteration}}
                            </td>
                            <td style="text-align:left;">
                                {{$key}}
                            </td>
                            <td>
                                @foreach($vtresEntrantes as $k => $vlr)
                                    @if($k == $key)    
                                        
                                        {{$tV=$vlr->count()}}
                                        
                                    @endif
                                @endforeach    
                            </td>
                            <td>    
                                @foreach($machosMonta as $k => $vlr)

                                    @if($k == $key)    
                                
                                        {{$vlr->count()}}
                                        
                                    @endif
                                @endforeach                                        
                            </td>
                            
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2" style="font-weight: 600; background-color: #9b9b9b; ">
                            TOTAL
                        </th>
                        <td style="font-weight: 600; ">
                            {{$countVtresEntrantes}}
                        </td>
                        <td style="font-weight: 600; ">
                            {{$totalMachos}}
                        </td>
                    </tr>
                </tfoot>
            </table>    
        </div>  
    </div>  
    <!-- /.END -->

    <!-- 2DA, 3ERA Y 4TA ETAPA -->
    <br>
    <div class="row">
        <div class="col-12">
                <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th colspan="2" style="text-align:center; background-color: #FFF; border:none;"></th>
                        <th colspan="4" style="text-align:center; background-color: #FFF;">2DA ETAPA</th>
                        <th colspan="6" style="text-align:center; background-color: #FFF;">3RA ETAPA</th>
                        <th colspan="2" style="text-align:center; background-color: #FFF;">4TA ETAPA</th>
                        <th colspan="2" style="text-align:center; background-color: #FFF;">5TA ETAPA</th>
                    </tr>
                    <tr>
                        <th colspan="2" style="text-align:center; background-color: #FFF; border:none;"></th>
                        <th colspan="4" style="text-align:center; background-color: #9b9b9b;">
                            SERVICIOS | DIAGNÓSTICO
                        </th>
                        <th colspan="6" style="text-align:center; background-color: #9b9b9b;">
                            PARICIÓN
                        </th>
                        <th colspan="2" style="text-align:center; background-color: #9b9b9b;">
                            ESTADÍSTICA DE NACIMIENTO
                        </th>
                        <th colspan="2" style="text-align:center; background-color: #9b9b9b;">
                            DESTETES
                        </th>
                    </tr>
                    
                    <tr>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            #
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            LOTE DE TEMPORADA
                        </th>

                        <th style="text-align:center; background-color: #EAEAEA;">
                            VTRES MONTA
                        </th>

                        <th style="text-align:center; background-color: #EAEAEA;">
                            INACTIVAS
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            ACTIVAS
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            PÑ
                        </th>
                        
                        <th style="text-align:center; background-color: #EAEAEA;">
                            INACTIVAS PREÑADAS
                        </th>
                        <th colspan="3" style="text-align:center; background-color: #EAEAEA;">
                            PARTOS (H | M | NM)
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            ABORTOS
                        </th>
                        <th style="text-align:center; background-color: #EAEAEA;">
                            GESTACIÓN NC
                        </th>
                        <th colspan="2" style="text-align:center; background-color: #EAEAEA; width:9%">
                            NAC. VIVOS MUERTOS ANTES DEL DESTETE % MORTALIDAD (H | M)
                        </th>
                        <th colspan="2" style="text-align:center; background-color: #EAEAEA;">
                            H | M
                        </th>
                    </tr>
                    @foreach($cicloQuery as $key => $cQ)
                        <tr>
                            <td>
                                {{$loop->iteration}}
                            </td>
                            <td style="text-align:left;">
                                {{$key}}
                            </td>
                                <td>
                            @foreach($vientresMonta as $k => $vlr)
                                    @if($k == $key)    
                                        {{$tV = $vlr->count()}}
                                    @endif
                                @endforeach    
                            </td>
                            <td>
                                @foreach($vientresInactivos as $k => $vlr)
                                    @if($k == $key)    
                                        {{$vlr->count()}}     
                                    @endif
                                @endforeach    
                            </td>
                                <td>
                                @foreach($vientresActivos as $k => $vlr)
                                    @if($k == $key)    
                                        {{$vlr->count()}} 
                                    @endif
                                @endforeach    
                            </td>
                            <td>
                                @foreach($preCount as $k => $vlr)
                                    @if($k == $key)    
                                        {{$vlr}}
                                        @if($tV != 0)
                                            [ {{round(($vlr*100)/$tV,2)}} %]
                                        @endif
                                    @endif
                                @endforeach    
                            </td>
                            
                            <td>
                                @foreach($preCountInact as $k => $vlr)
                                    @if($k == $key)    
                                        {{$vlr}}
                                        @if($tV != 0)
                                            [ {{round(($vlr*100)/$tV,2)}} %]
                                        @endif
                                    @endif
                                @endforeach    
                            </td>
                            <td>
                                @foreach($conteoPartosSexo as $k => $vlr)
                                    @foreach($vlr as $item => $valor)                                           
                                        @if($k == $key && $item=="0")
                                            {{$tPh = $valor}} 
                                            @if($tV != 0)
                                                [ {{round(($valor*100)/$tV,2)}} %]
                                            @endif
                                            
                                        @endif
                                    @endforeach
                                @endforeach    
                            </td>
                            <td>
                                @foreach($conteoPartosSexo as $k => $vlr)
                                    @foreach($vlr as $item => $valor)                                           
                                        @if($k == $key && $item=="1")
                                            {{$tPm = $valor}} 
                                            @if($tV != 0)
                                                [ {{round(($valor*100)/$tV,2)}} %]
                                            @endif   
                                        @endif
                                    @endforeach
                                @endforeach    
                            </td>
                            <td>
                                @foreach($conteoPartosSexo as $k => $vlr)
                                    @foreach($vlr as $item => $valor)                                           
                                        @if($k == $key && $item=="")
                                            {{$valor}} 
                                            @if($tV != 0)
                                                [ {{round(($valor*100)/$tV,2)}} %]
                                            @endif
                                        @endif
                                    @endforeach
                                @endforeach       
                            </td>

                            <td>
                                @foreach($abortCount as $k => $vlr)
                                    @if($k == $key)    
                                        {{$vlr}}
                                        @if($tV != 0)
                                            [ {{round(($vlr*100)/$tV,2)}} %]
                                        @endif
                                    @endif
                                @endforeach    
                            </td>
                            <td>
                                @foreach($prencCount as $k => $vlr)
                                    @if($k == $key)    
                                        {{$vlr}}
                                        @if($tV != 0)
                                            [ {{round(($vlr*100)/$tV,2)}} %]
                                        @endif
                                    @endif
                                @endforeach    
                            </td>
                            <td>
                                @foreach($conteoPartosMuertosSexo as $k => $vlr)
                                    @foreach($vlr as $item => $valor)                                           
                                        @if($k == $key && $item=="0")
                                            {{$valor}} 
                                                @if($tV != 0)
                                                [ {{round(($valor*100)/$tV,2)}} %]
                                            @endif
                                        @endif
                                    @endforeach
                                @endforeach       
                            </td>
                            <td>
                                @foreach($conteoPartosMuertosSexo as $k => $vlr)
                                    @foreach($vlr as $item => $valor)                                           
                                        @if($k == $key && $item=="1")
                                            {{$valor}} 
                                            @if($tV != 0)
                                                [ {{round(($valor*100)/$tV,2)}} %]
                                            @endif
                                        @endif
                                    @endforeach
                                @endforeach  
                            </td>
                            <td>
                                @foreach($conteoDesteteSexo as $k => $vlr)
                                    @foreach($vlr as $item => $valor)                                           
                                        @if($k == $key && $item=="0")
                                            {{$valor}} 
                                            @if($tPh != 0)
                                                [ {{round(($valor*100)/$tPh,2)}} %]
                                            @endif
                                        @endif
                                    @endforeach
                                @endforeach  
                            </td>
                            <td>
                                    @foreach($conteoDesteteSexo as $k => $vlr)
                                    @foreach($vlr as $item => $valor)                                           
                                        @if($k == $key && $item=="1")
                                            {{$valor}} 
                                            @if($tPm != 0)
                                                [ {{round(($valor*100)/$tPm,2)}} %]
                                            @endif
                                        @endif
                                    @endforeach
                                @endforeach  
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" style="font-weight: 600; background-color: #9b9b9b; ">
                            TOTAL
                        </th>
                        <td style="font-weight: 600; ">
                            {{$countVinac}}
                        </td>
                        <td style="font-weight: 600; ">
                            {{$countVact}}
                        </td>
                        <td style="font-weight: 600; ">
                            {{array_sum($preCount)}}
                        </td>
                        
                        <td style="font-weight: 600; ">
                            {{array_sum($preCountInact)}}
                        </td>

                        <td style="font-weight: 600; ">
                            {{$totalHembras}}
                        </td>
                        <td style="font-weight: 600; ">
                            {{$totalMachos}}
                        </td>
                        <td style="font-weight: 600; ">
                            {{$totalNoId}}
                        </td>
                        
                        <td style="font-weight: 600; ">
                            {{$totalabortCount}}
                        </td>
                        <td style="font-weight: 600; ">
                            {{$totalprencCount}}
                        </td>
                        <td style="font-weight: 600; ">
                            {{$totalNacMuertosHembras}}
                        </td>
                        <td style="font-weight: 600; ">
                            {{$totalNacMuertosMachos}}
                        </td>
                        
                        <td style="font-weight: 600; ">
                            {{$totalDesteteHembras}}
                        </td>
                        <td style="font-weight: 600; ">
                            {{$totalDesteteMachos}}
                        </td>

                    </tr>
                </tfoot>
            </table> 
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-4">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;" colspan="3" >
                            RESUMEN DE SERVICIOS INSEMINACIÓN ARTIFICIAL
                        </th>
                    </tr>
                    <tr>
                        <th style="text-align:center; background-color: #eaeaea;">
                            
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                            #
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                            %
                        </th> 
                    </tr>
                    <tr>
                        <td style="text-align:left; background-color: #fff;">
                            SELECCIONADAS A SERIVICIOS
                        </td>
                        <td style="text-align:center; background-color: #fff;">
                            {{$vientresIa}}
                        </td>
                        <td style="text-align:center; background-color: #fff;">
                            
                        </td> 
                    </tr>
                    
                    <tr>
                        <td style="text-align:left; background-color: #fff;">
                            N° VTRES 1ER SERV
                        </td>
                        <td style="text-align:center; background-color: #fff;">
                                {{$primerServ}}
                        </td>
                        <td style="text-align:center; background-color: #fff;">
                            @if($vientresIa > 0)
                                {{round( (($primerServ*100)/$vientresIa),2)}}
                            @endif
                        </td> 
                    </tr>
                    <tr>
                        <td style="text-align:left; background-color: #fff;">
                            N° VTRES 2DO SERV
                        </td>
                        <td style="text-align:center; background-color: #fff;">
                            {{$segundoServ}}    
                        </td>
                        <td style="text-align:center; background-color: #fff;">
                            @if($primerServ > 0)
                                {{round( (($segundoServ*100)/$primerServ),2)}}
                            @endif
                        </td> 
                    </tr>

                    <tr>
                        <td style="text-align:left; background-color: #fff;">
                            TOTAL SERVICIOS REALIZADOS
                        </td>
                        <td style="text-align:center; background-color: #fff;">
                                {{$cantServ}}
                        </td>
                        <td style="text-align:center; background-color: #fff;">
                            
                        </td> 
                    </tr>

                    <tr>
                        <td style="text-align:left; background-color: #fff;">
                            PROM DE PAJUELA POR VIENTRE
                        </td>
                        <td style="text-align:center; background-color: #fff;">
                            @if($primerServ > 0)
                                {{round( (($cantServ)/$primerServ),2)}}
                            @endif
                        </td>
                        <td style="text-align:center; background-color: #fff;">
                            
                        </td> 
                    </tr>

                </tbody>
            </table> 
        </div>
    </div>

    <!-- /.END -->

  


    <!-- PAJUELA -->
    <br>
    <div class="row">
        <div class="col-6">
             <table class="table table-bordered">
                 
                 <tbody>
                    <tr>
                        <th colspan="6" style="text-align: center; background-color: #9b9b9b;">
                            EFECTIVIDAD DE PAJUELA
                        </th>
                        
                     </tr>
                    <tr>
                        <th style="text-align: center; background-color: #eaeaea;">
                             #
                        </th>
                        <th style="text-align: center; background-color: #eaeaea;">
                             PAJUELA
                        </th>
                        <th style="text-align: center; background-color: #eaeaea;">
                             CANT SERV
                        </th>
                        <th style="text-align: center; background-color: #eaeaea;">
                             PREÑECES
                        </th>
                        
                        <th style="text-align: center; background-color: #eaeaea;">
                             EFECT (%)
                        </th>
                     </tr>
                    @foreach($pajuela as $vlP)
                     <tr>
                        <td>
                            {{$loop->iteration}}
                        </td>
                        <td>
                            {{$vlP}}
                        </td>
                        <td>
                            @foreach($serviciosMont->countBy('paju') as $key => $valor)
                                @if($vlP==$key)
                                    {{$valor}}
                                @endif 
                            @endforeach 
                        </td>
                        <td>
                            @foreach($ps as $kPs => $val)
                                @if($vlP==$kPs)
                                    {{$val}}
                                @endif 
                            @endforeach
                        </td>
                        
                        <td>
                            @foreach($serviciosMont->countBy('paju') as $key => $valor)   
                                @foreach($ps as $kPs => $val)
                                    @if($vlP==$kPs && $vlP==$key)
                                        @if($valor!=0)
                                            {{round((($val*100)/$valor),2)}} %
                                        @endif
                                    @endif 
                                @endforeach
                            @endforeach 
                        </td>
                     </tr>
                    @endforeach 
                 </tbody>
                 <tfoot>
                     <tr>
                         <th colspan="2" style="text-align: center; background-color: #9b9b9b;">
                             TOTALES
                         </th>
                         <th >
                             {{$totalPajuUse}}
                         </th>
                         <th>
                             {{$cPlogradas}}
                         </th>
                     </tr>
                 </tfoot>
             </table>
        </div>
    </div> 
    <!-- /END. PAJUELA -->

   
   
                
    </div>

    </body>
</html>
