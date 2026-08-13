<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Reporte Trabajo de Campo </title>        
         <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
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
                           <th rowspan="2" style="text-align: left; font-size: 20px; width:8%; border: none;">
                            
                                <img class="card-img-top logo" src="{{asset($logoFinca) }}">
                               
                           </th>
                           <th style="text-align: left; font-size: 18px; padding-left: 15px; vertical-align: bottom; border: none;">
                              {{$finca->nombre}}
                           </th>

                           <th style="text-align: center; font-size: 20px; width:25%; border: none;">
                               
                                <img class="card-img-top logo1" src="{{asset($logoSistema) }}">
                            
                           </th>     
                    </tr> 
                    <tr>
                       <th style="text-align:left; font-size: 15px; padding-left: 15px; border: none;"> 
                            Reporte: Trabajo de Campo {{$nombreTrabajoCampo}}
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
                            Reporte: Trabajo de Campo {{$nombreTrabajoCampo}}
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
                                @if(!is_null($r_tc))
                                    Trabajo de Campo: {{$r_tc}} 
                                @endif 
                                @if(!is_null($r_tc_lote))
                                    Lote: {{$r_tc_lote}} 
                                @endif 

                                @if(!is_null($r_diagnostico))
                                    Diagnóstico: {{$r_diagnostico}} 
                                @endif
                                @if(!is_null($r_patologia))
                                    Patología: {{$r_patologia}} 
                                @endif
                                @if(!is_null($r_paso))
                                    ¿Paso?: {{$r_paso}} 
                                @endif
                                @if(!is_null($r_observa))
                                    Observación: {{$r_observa}} 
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
                                @if($r_orden=="detalle_trabajo_campos.serie")
                                   Serie
                                @endif 

                                @if($r_orden=="sganims.chipt_id")
                                   N° CHIP
                                @endif 

                                @if($r_orden=="detalle_trabajo_campos.sexo")
                                   Sexo
                                @endif 

                                @if($r_orden=="sganims.codmadre")
                                    Código de Madre
                                @endif

                                @if($r_orden=="sgtipologias.nomenclatura")
                                    Tipología
                                @endif 

                                @if($r_orden=="detalle_trabajo_campos.diagnostico")
                                    Diagnóstico
                                @endif 

                                @if($r_orden=="detalle_trabajo_campos.evaluacion")
                                    Patología
                                @endif

                                @if($r_orden=="sganims.nparto")
                                   N° Partos
                                @endif

                                @if($r_orden=="sganims.fecup")
                                   Último Parto
                                @endif

                                @if($r_orden=="detalle_trabajo_campos.paso")
                                   ¿Pasó?
                                @endif

                                @if($r_orden=="detalle_trabajo_campos.ltr")
                                   Lote Trabajado
                                @endif

                                @if($r_orden=="detalle_trabajo_campos.ldtr")
                                   Lote Destino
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
                            <th style="text-align:left; border: none;">
                                Reporte Tipo: 
                            </th>
                            <th colspan="2" style="text-align:left; border: none;">
                                @if($r_tipo==2)
                                    Detalle
                                @endif 
                                @if($r_tipo==1)
                                    Resumen 
                                @endif 
                            </th>
                    </tr>
                </thead>
             
            </table>        
        </div>
        <!--FIN DE CABECERA DEL REPORTE -->

        <br>
        
        @if($reportTipo=="2")    
                <div>
                <table class="table table-bordered">
                    <thead> 


                    </thead>
                    <tbody>
                        @foreach($trabajoCampoAgrup as $lote => $detalle)    
                             <tr>
                                <th colspan="21" style="text-align: left; font-size:14px; font-weight: 600; padding-top: 2%;">
                                  NOMBRE DEL LOTE.: {{$lote}}
                                </th>
                                <th colspan="4" style="text-align: center; font-size:14px; font-weight: 600; padding-top: 2%;">
                                  INFORMACIÓN DE SERVICIO
                                </th>
                                <th colspan="4" style="text-align: center; font-size:14px; font-weight: 600; padding-top: 2%;">
                                  DIAGNÓSTICO ANTERIOR
                                </th>
                            </tr>
                           <!-- 
                                <tr>
                                    <th colspan="5"></th>
                                    <th colspan="2">DIAGNÓSTICO TC</th> 
                                    <th colspan="5"></th>
                                </tr>
                            -->  
                            <tr>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">
                                  #
                                </th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6; margin: auto;">
                                   SERIE 
                                </th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6; margin: auto;">
                                   N° CHIP 
                                </th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">
                                   SEXO 
                                </th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">
                                    MADRE
                                </th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">
                                    EDAD
                                </th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">TIPO</th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">Dx</th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">STATUS Dx</th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">PATOL</th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">CANT. PARTOS</th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">ÚLT. PARTO</th>

                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">NRO. MONTA</th>

                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">NRO. ABORTO</th>

                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">NRO. GNC</th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">NRO. DESTETE</th>

                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">PROM DEST (Kg)</th>

                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">¿PASÓ?</th>
                                <!--
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">LOTE TRABAJADO</th>
                                -->
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">LOTE DESTINO</th>
                               <!-- <th style="text-align: center; font-size:11px;">LOTE</th>-->
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">FECHA TC</th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">OBSERVACIÓN</th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">IDA</th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">IEP</th>

                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">ÚLT. SERV</th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">DÍAS. SERVIDA</th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">ÚLT. DIAG</th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">DIAG</th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">PATOLOGÍA</th>
                                <th style="text-align: center; font-size:11px; background-color: #b7b6b6;">EVALUACIÓN</th>
                               
                                <!--
                                <th style="text-align: center; font-size:11px;">PATOLOGÍA ANTERIOR</th>
                                <th style="text-align: center; font-size:11px;">OBSER. TC ANTERIOR</th>
                                <th style="text-align: center; font-size:11px;">COMIENZO DE TEMP</th>-->

                            </tr>                              
                            @foreach($detalle as $item)
                           
                                <tr>
                                    <td style="text-align: center; ">
                                      {{ $loop->iteration }}
                                    </td>
                                    <td style="text-align: center;">
                                      {{ $item->serie }}
                                    </td>
                                    <td style="text-align: center;">
                                      {{ $item->chipt_id }}
                                    </td>
                                    <td style="text-align: center; ">
                            
                                        @if(is_null($item->sexo))
                                        @endif
                                        @if(! is_null($item->sexo) and ($item->sexo==0))
                                        H
                                        @endif
                                        @if(! is_null($item->sexo) and ($item->sexo==1))
                                        M
                                        @endif

                                    </td>
                                    <td style="text-align: center;">
                                        {{$item->codmadre}}
                                    </td>
                                    <td style="text-align: center;">
                                        {{$item->edadcal}}
                                    </td>
                                    <td style="text-align: center; ">
                                      {{ $item->nomenclatura}}
                                    </td>
                                    <td style="text-align: center; ">
                                      {{ $item->diagnostico }}
                                    </td>
                                     <td style="text-align: center; ">
                                      {{ $item->diagnostico_status }}
                                    </td>
                                    <td style="text-align: center; ">
                                      {{ $item->evaluacion }}
                                    </td>
                                     
                                    <td style="text-align: center; ">
                                       {{ $item->nparto }}
                                    </td>
                                    <td style="text-align: center; ">
                                        @if(!is_null($item->fecup))
                                        {{\Carbon\Carbon::parse($item->fecup)->format('d-m-Y')}}    
                                        @endif
                                    </td>

                                    <td style="text-align: center; ">
                                       {{$item->nro_monta}}
                                    </td>
                                    <td style="text-align: center; ">
                                       {{$item->nabortoreport}}
                                    </td>
                                    <td style="text-align: center; ">
                                        {{$item->npartonc}}
                                    </td>
                                    
                                    <td style="text-align: center; ">
                                        @foreach($PromediosCria as $pCria)
                                            @if($pCria->codmadre == $item->serie)
                                                {{$pCria->nrodestete}}
                                            @endif
                                        @endforeach
                                    </td>
                                    <td style="text-align: center; ">
                                        @foreach($PromediosCria as $pCria)
                                            @if($pCria->codmadre == $item->serie)
                                                {{$pCria->pD}}
                                            @endif
                                        @endforeach
                                    </td>

                                    <td style="text-align: center; ">
                                      @if($item->paso==0)
                                      No
                                      @endif
                                      @if($item->paso==1)
                                      Sí
                                      @endif
                                    </td>
                                   {{-- 
                                    <td style="text-align: center;">
                                       {{$item->ltr}}
                                    </td>
                                    --}}
                                    <td style="text-align: center;">
                                       {{$item->ldtr}}
                                    </td>
                                    <td style="text-align: center;">
                                        @if(!is_null($item->freg_tc))
                                            {{\Carbon\Carbon::parse($item->freg_tc)->format('d-m-Y')}}
                                        @endif
                                    </td>
                                    <td style="text-align: left; font-size:11px; width:13%;">
                                      {{ $item->observacion }}
                                    </td>

                                    <td style="text-align: center; font-size:11px;">
                                      {{ $item->ida }}
                                    </td>
                                    <td style="text-align: center; font-size:11px;">
                                      {{ $item->iep }}
                                    </td>

                                    <td style="text-align: center; font-size:11px;">
                                        @if(!is_null($item->fechaserv))
                                            {{\Carbon\Carbon::parse($item->fechaserv)->format('d-m-Y')}}
                                        @endif
                                    </td>
                                    <td style="text-align: center; font-size:11px;">
                                      {{ $item->tserv }}
                                    </td>

                                     <td style="text-align: center; font-size:11px;">
                                        @if(!is_null($item->ultdiagnostico))
                                            {{\Carbon\Carbon::parse($item->ultdiagnostico)->format('d-m-Y')}}
                                        @endif
                                    </td>
                                    <td style="text-align: center; font-size:11px;">
                                      {{$item->diag}}
                                    </td>
                                    <td style="text-align: center; font-size:11px;">
                                      {{$item->patologia}}
                                    </td>
                                    <td style="text-align: center; font-size:11px;">
                                      {{$item->eval}}
                                    </td>
                                </tr>   
                            @endforeach
                            <tr>
                                <td colspan="13" style="text-align: center; font-size:12px; background-color: #b7b6b6; font-weight: 600;">
                                  RESUMEN DE LOTE
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3" style="text-align: left; font-size:12px; font-weight: 600;">
                                    Diagnóstico de Preñez:
                                </td>
                                <td colspan="10" style="text-align: left; font-size:12px;">
                                    @foreach($detalle->countBy('diagnostico') as $item => $value)
                                        {!!$item==null? "Sin Diagnóstico": $item!!}: {{$value}} 
                                    @endforeach  
                                </td>
                            </tr>
                            <tr></tr>
                            <tr>
                                <td colspan="3" style="text-align: left; font-size:12px; font-weight: 600;">
                                    Evaluación Veterinaria: 
                                </td>
                                <td colspan="10"  style="text-align: left; font-size:12px; ">
                                    @foreach($detalle->countBy('evaluacion') as $item => $value)
                                        {!!$item==null? "Sin Evaluación":$item !!}: {{$value}}
                                    @endforeach  
                                </td>
                            </tr>
                            <tr></tr>
                            <tr></tr>
                            <tr>
                                <td colspan="3" style="text-align: left; font-size:12px; font-weight: 600;">
                                    Tipo de Ganado: 
                                </td>
                                <td colspan="10" style="text-align: left; font-size:12px;">
                                  @foreach($detalle->countBy('nomenclatura') as $item => $value)
                                      {{$item}}:{{$value}} 
                                  @endforeach
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3" style="text-align: left; font-size:12px; font-weight: 600;">
                                    Tipo Status Dx: 
                                </td>
                                <td colspan="10" style="text-align: left; font-size:12px;">
                                  @foreach($detalle->countBy('diagnostico_status') as $item => $value)
                                      {{$item}}:{{$value}} 
                                  @endforeach
                                </td>
                            </tr>    
                            <tr>
                                <td colspan="3" style="text-align: left; font-size:12px; font-weight:600">
                                    Total Animales:
                                </td>
                                <td colspan="10" style="text-align: left; font-size:12px;">
                                  {{$detalle->count()}}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="13" style="text-align: center; font-size:13px; background-color: #b7b6b6; font-weight:600">
                                    
                                        @foreach($detalle->countBy('paso') as $item => $value)
                                          {!!$item ==1 ? "PASARON":" NO PASARON" !!}: {{$value}}
                                        @endforeach
                                      
                                </td>
                            </tr>
                        @endforeach    
                    </tbody>
                </table>
                </div>
        @endif 
        <br>
        
        <div class="row">
            <div class="col">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th colspan="2" style="background-color: #b7b6b6; text-align: center;">RESUMEN GENERAL
                            </th>
                        </tr>
                    </thead>
                </table> 
            </div>   
        </div>

        <div class="row">        
            <div class="col-6">
                <table class="table table-bordered">
                    <thead>
                      
                        <tr>
                            <th style="background-color: #b7b6b6; text-align: center;">
                                ANIMALES PASADOS POR MANGA
                            </th>
                            <th style="background-color: #b7b6b6; text-align: center;">
                                CANT   
                            </th>    
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contPasadoMangaDetail as $item => $value)
                        <tr>
                            <td>
                                {{$item}}
                            </td>
                            <td>
                                {{$value}}   
                            </td>    
                        </tr>
                        @endforeach
                        <tr>
                            <th style="background-color:#b7b6b6; font-weight: 600;">
                                TOTAL ANIMALES 
                            </th>
                            <th style="background-color:#b7b6b6; font-weight: 600;">
                                {{$cantPasadoManga}}
                            </th>
                        </tr>
                    </tbody>

                </table>
            </div>
        </div>
        <br>

        <div class="row">    
            <div class="col-6">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th colspan="3" style="text-align: center; background-color: #b7b6b6;">
                                ANIMALES PENDIENTES POR PASAR
                            </th>
                        
                        </tr>   
                      
                        <tr>
                            <th style="background-color: #b7b6b6; text-align: center;">
                                TIPOLOGÍA
                            </th>
                            <th style="background-color: #b7b6b6; text-align: center;">
                                CANT   
                            </th> 
                            <th style="background-color: #b7b6b6; text-align: center;">
                                SERIE (S)
                            </th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contNoPasadoMangaDetail as $item => $value)
                        <tr>
                            <td>
                                {{$item}}
                            </td>
                            <td>
                                {{$value}}   
                            </td>
                            <td>
                                @foreach($serieNoPasado as $vlr) 
                                    @if($vlr->nomenclatura == $item)
                                        [ {{$vlr->serie}}  

                                        @foreach($workCampaing as $key =>$vW)
                                           @if($key==$vlr->serie and $vW>1 )
                                            <strong>({{$vW}})</strong>
                                           @endif 
                                        @endforeach
                                        ]
                                    @endif
                                @endforeach
                            </td>    
                        </tr>
                        @endforeach
                        <tr>
                            <th style="background-color:#b7b6b6; font-weight: 600;">
                                TOTAL 
                            </th>
                            <th style="background-color:#b7b6b6; font-weight: 600;">
                                {{$cantNoPasadoManga}}
                            </th>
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
                            <th style="text-align:left; background-color: #b7b6b6; font-weight: 600;">PASARON POR MANGA</th>
                            <th style="background-color: #b7b6b6; font-weight:600">CANT.</th>
                            <th style="background-color: #b7b6b6; font-weight:600">% OCUP</th>
                        </tr>
                         @foreach($cant_paso as $item =>$value)
                            <tr>
                                <td style="text-align: left;">{!!$item==1? "Sí": "No"!!}</td>
                                <td style="text-align: center;">{{$value}}</td>
                                <!--%-->
                                @if($cant_regist!=0)
                                <td style="text-align: center;">{{round(($value*100)/$cant_regist,2)}}</td>
                                @endif
                            </tr>
                        @endforeach    
                    </tbody>
                 </table>  
            </div>
        </div>

        <br>
        <div class="row">
            <div class="col-6 ">
                 <table class="table table-bordered"> 
                    <tbody>
                        <tr>
                            <th style="text-align: center; background-color: #b7b6b6;">ANIMALES DESTETADOS</th>
                            <th style="text-align: center; background-color: #b7b6b6;">CANT.</th>
                        </tr> 
                        @foreach($autoProcessResults->countBy('sexo') as $item =>$value)
                            <tr>
                                <td style="text-align: left;">
                                    @if($item)
                                        M
                                    @else
                                        H
                                    @endif
                                </td>
                                <td style="text-align: center;">{{$value}}</td>
                                
                            </tr>
                        @endforeach
                        <tr>
                            <td style="text-align: center; background-color: #b7b6b6; font-weight: 600;">
                                TOTAL DESTETES
                            </td>
                            
                                <td style="text-align: center;">
                                    {{$autoProcessResults->count()}}
                                </td>
                        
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
                            <th style="background-color: #b7b6b6; font-weight: 600;">PATOLOGÍAS</th>
                            <th style="background-color: #b7b6b6; font-weight: 600;">CANT</th>
                        </tr> 
                        @foreach($cant_eval as $item =>$value)
                            <tr>
                                <td style="text-align: center;">
                                    @if(!is_null($item))
                                        {{$item}}
                                    @endif
                                </td>
                                <td style="text-align: center;">
                                    @if(!is_null($item) and !empty($item) and $item!="")
                                        {{$value}}
                                    @endif
                                </td>
                                <!--%-->
                                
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
                            <th colspan="4" style="text-align: center; background-color: #b7b6b6;">
                              VACAS | NOVILLAS  
                            </th> 
                        </tr>
                        @foreach($cant_diagnostico as $item =>$value)
                            <tr>
                                <th style="text-align: left;">
                                    @if(!is_null($item) and !empty($item) and $item!="")
                                    TOTAL {{$item}}    
                                    @endif    
                                </th>
                                <th style="text-align: center;">
                                    @if(!is_null($item) and !empty($item) and $item!="")
                                        {{$value}}
                                    @endif
                                </th>
                                <!--%-->
                                <th style="text-align: center;">
                                   
                                        @if(!is_null($item) and !empty($item) and $item!="" and $totalVtrs!=0)
                                            {{round((($value*100)/$totalVtrs),2)}} %
                                        @endif
                                 
                                </th>
                            </tr>
                        @endforeach
                        
                        @foreach($prenezTipoCount as $item =>$value)
                            <tr>
                                <td style="text-align: left; padding-left: 15px;">
                                    @if(!is_null($item) and !empty($item) and $item!="")
                                     {{$item}}    
                                    @endif    
                                </td>
                                <td style="text-align: center;">
                                    @if(!is_null($item) and !empty($item) and $item!="")
                                       {{$value}}
                                    @endif
                                </td>
                                <!--%-->
                                <th style="text-align: center;">
                                    @if(!is_null($item) and !empty($item) and $item!="" and $totalVtrsPn!=0)
                                       {{ round((($value*100)/$totalVtrsPn),2) }} %
                                    @endif
                                </th>
                            </tr>
                        @endforeach    
                        
                         <tr> 
                            <th style="text-align: left; background-color: #b7b6b6;">
                             TOTAL VIENTRES
                            </th> 
                            <th style="text-align: center; background-color: #b7b6b6;">
                             {{$totalVtrs}}
                            </th> 
                        </tr>

                    </tbody>
                </table>
            </div> 
        </div>

        <br>
        <div class="row">
            <div class="col">
                <table class="table table-bordered">
                     <tbody>
                         <tr>
                             <td colspan="8" style="text-align:justify; padding: 10px 0px 10px 0px; border: none;"> 
                               {{$trabajoCampo->nota}}  
                             </td>
                         </tr>
                        
                         <tr>
                             <td colspan="8" style="text-align:justify;  padding: 10px 0px 10px 0px; border: none;">
                               {{$trabajoCampo->obs_general}}  
                             </td>
                         </tr>
                      
                         <tr>
                             <td colspan="8" style="text-align:justify;  padding: 10px 0px 10px 0px; border: none;">
                               {{$trabajoCampo->obs_lote}}  
                             </td>
                         </tr>
                     </tbody>
                </table>
            </div>
        </div>

        <!-- Aqui debe ir el Resumen de Lotes de Vacas-->
        <div class="row">
            <div class="col">
                <table class="table table-bordered">
                    <thead>
                     <tr>
                         <th colspan="6" style="text-align:center; background-color: #b7b6b6;">RESUMEN DE LOTES DE VACAS</th>
                     </tr>
                     <tr>
                         <th colspan="2" style="text-align:center;"></th>
                     </tr>
                      <tr>
                        <th colspan="{{count($arraySegunTc)+1}}">SEGUN TRABAJO DE CAMPO</th>
                       <!-- <th colspan="3">QUEDANDO LOS LOTES DESPUES DE TRABAJO CAMPO</th>-->
                    </tr>
                    <tr>
                        @foreach($arraySegunTc as $loteKey => $tipo)
                            @if( !is_null($loteKey) && !empty($loteKey) && ($loteKey!="") )
                            <td style="text-align:center; background-color: #eaeaea;">
                                {{$loteKey}}
                            </td>
                            @endif
                        @endforeach
                        </tr>    
                    </thead>
                  <tbody>
                       <tr>
                            @foreach($arraySegunTc as $loteKey => $tipo)
                                @if( !is_null($loteKey) && !empty($loteKey) && ($loteKey!="") )
                                <td>
                                    @foreach($tipo as $name => $vlr)
                                        [{{$name}}:<strong>{{$vlr}}</strong>]
                                    @endforeach
                                </td>
                                @endif
                            @endforeach
                        </tr>
                        <tr>
                            @foreach($arraySegunTc as $loteKey => $tipo)
                                @if( !is_null($loteKey) && !empty($loteKey) && ($loteKey!="") )
                                <td style="text-align:center; background-color: #b7b6b6;">
                                    @foreach($arrayCountSegunTc as $keyCount => $vlr)
                                        @if($keyCount== $loteKey)
                                           <strong>TOTAL: {{$vlr}}</strong>
                                        @endif    
                                    @endforeach
                                </td>
                                @endif
                            @endforeach
                        </tr>        
                  </tbody>
                </table>
            </div>
        </div>

        <!-- Aqui debe ir el Resumen de Lotes de Vacas-->
        <div class="row">
            <div class="col">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th colspan="{{count($arrayDistribucion)+1}}" style="text-align:center; background-color: #b7b6b6;">DISTRIBUCIÓN DE LOTE POR TIPOLOGÍA</th>
                        </tr>
                        <tr>
                            @foreach($arrayDistribucion as $loteKey => $tipo)
                                @if( !is_null($loteKey) && !empty($loteKey) && ($loteKey!="") )
                                <td style="text-align:center; background-color: #eaeaea;">
                                    {{$loteKey}}
                                </td>
                                @endif
                            @endforeach
                        </tr>    
                    </thead>
                    <tbody>
                        <tr>
                            @foreach($arrayDistribucion as $loteKey => $tipo)
                                @if( !is_null($loteKey) && !empty($loteKey) && ($loteKey!="") )
                                <td>
                                    @foreach($tipo as $name => $vlr)
                                        [{{$name}}:<strong>{{$vlr}}</strong>]
                                    @endforeach
                                </td>
                                @endif
                            @endforeach
                        </tr>
                        <tr>
                            @foreach($arrayDistribucion as $loteKey => $tipo)
                                @if( !is_null($loteKey) && !empty($loteKey) && ($loteKey!="") )
                                <td style="text-align:center; background-color: #b7b6b6;">
                                    @foreach($arrayCount as $keyCount => $vlr)
                                        @if($keyCount== $loteKey)
                                           <strong>TOTAL: {{$vlr}}</strong>
                                        @endif    
                                    @endforeach
                                </td>
                                @endif
                            @endforeach
                        </tr>        
                    </tbody>
                </table>
            </div>
        </div>


        <br><br><br><br>
        <!-- Aqui la leyenda-->
        <div class="row">      
            <div class="col-6">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th colspan="2" style="background-color: #b7b6b6; font-weight: 600;">
                                LEYENDA 
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tipologia as $value)    
                        <tr>
                            <th>
                              {{$value->nomenclatura}}  
                            </th>  
                            <td>
                              {{$value->nombre_tipologia}}  
                            </td>                                  
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th colspan="2" style="text-align: center; background-color: #b7b6b6;">
                              
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($patologias as $value)    
                        <tr>
                            <td>
                              {{$value->nomenclatura}}  
                            </td>  
                            <td>
                              {{$value->patologia}}  
                            </td>                                  
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th colspan="2" style="text-align: center; background-color: #b7b6b6;">
                              
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                            
                        <tr>
                            <td style="text-align: justify;">
                              Dx. Es la abreviatura de la palabra Diagnóstico.  
                            </td>
                        </tr>
                        <tr>      
                            <td style="text-align: justify;">
                              PATOL. Es la abreviatura de la palabra Patología. 
                            </td>                                  
                        </tr>
                        <tr>      
                            <td style="text-align: justify;">
                              Indicador Nro. Trabajo de Campo: es el número que expresa la cantidad de trabajo de campo que una serie o un animal no ha pasado por manga, ej:  [ 40272 (2) ] 
                            </td>                                  
                        </tr>
                        <tr>      
                            <td style="text-align: justify;">
                              STATUS Dx: Es un indicador que permite identificar el tipo de preñez diagnosticada, es decir, si se trata de una confirmación de preñez o de una preñez nueva.   
                            </td>                                  
                        </tr>
                        <tr>      
                            <td style="text-align: justify;">
                             CONFIRMACIÓN DE PREÑEZ (CP): este indicador expresa que la preñez diagnosticada es una confirmación del tiempo de gestación que posee la serie.      
                            </td>                                  
                        </tr>
                        <tr>      
                            <td style="text-align: justify;">
                             NUEVA PREÑEZ (NP): Nueva Preñez, este indicador expresa que la preñez diagnosticada se trata de un nuevo tiempo de gestación o nueva preñez. 
                            </td>                                  
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>

    </body>
</html>
