<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Series Próximas a Parir</title>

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
                        Reporte: Series Próximas a Parir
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
                        Reporte: Series Próximas a Parir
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
                            @if(!is_null($r_toros))
                                Toro: {{$r_toros}} 
                            @endif 

                            @if(!is_null($r_pajuela))
                                Pajuela: {{$r_pajuela}} 
                            @endif
                            @if(!is_null($r_fapdesde))
                                Fecha aproximada de parto Desde: {{\Carbon\Carbon::parse($r_fapdesde)->format('d-m-Y')}} 
                            @endif
                            @if(!is_null($r_faphasta))
                                Hasta: {{\Carbon\Carbon::parse($r_faphasta)->format('d-m-Y')}} 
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

                            @if($r_orden=="sgtipologias.nomenclatura")
                               Tipología
                            @endif

                            @if($r_orden=="sganims.fecup")
                               Últimp Parto
                            @endif

                            @if($r_orden=="sgprenhezs.fecap")
                               Fecha Aproximada de Parto
                            @endif

                            @if($r_orden=="sganims.fecua")
                               Último Aborto
                            @endif

                            @if($r_orden=="sganims.fecupartonc")
                               Última Gestación NC
                            @endif

                            @if($r_orden=="sgprenhezs.fecser")
                               Fecha de Servicio
                            @endif

                            @if($r_orden=="sgprenhezs.fepre")
                               Fecha Estimada de Preñez
                            @endif

                            @if($r_orden=="sganims.npartorepor")
                               N° Partos
                            @endif

                            @if($r_orden=="sganims.nabortoreport")
                               N° Abortos
                            @endif

                            @if($r_orden=="sganims.npartonc")
                               N° Gestación NC
                            @endif

                            @if($r_orden=="tiempoGestaMeses")
                               Tiempo de Gestación (M)
                            @endif

                            @if($r_orden=="sganims.nombrelote")
                               Lote
                            @endif

                            @if($r_orden=="sgprenhezs.torotemp")
                               Macho Reproductor
                            @endif

                            @if($r_orden=="sgprenhezs.toropaj")
                               Pajuela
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
        <table class="table table-bordered">
            <thead>  
               <tr>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      #
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      SERIE 
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      N° CHIP 
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      TIPOLOGÍA
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      ÚLTIMO PARTO
                   </th>
                    <th style="text-align: center; background-color: #9b9b9b;">
                      FECHA EST. PREÑEZ
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      APROXIMADO PARTO
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      ÚLTIMO ABORTO
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      ÚLTIMA GESTACIÓN NC
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      FECHA SERVICIO
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      N° PARTO 
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                       N° ABORTO
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      N° PARTO NC 
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      TIEMPO GESTACIÓN
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      LOTE
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      REPRODUCTOR | PAJUELA
                   </th>
                    <th style="text-align: center; background-color: #9b9b9b;">
                      TEMPORADA
                   </th>
                    <th style="text-align: center; background-color: #9b9b9b;">
                      IDA
                   </th>
                    <th style="text-align: center; background-color: #9b9b9b;">
                      IEP
                   </th>
               </tr>
            </thead>
                <tbody>
                @foreach($proximasParir as $item)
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
                        {{$item->nomenclatura}}
                    </td>
                    <td style="text-align:center;">
                        @if( !is_null($item->fecup) )
                        {{\Carbon\Carbon::parse($item->fecup)->format('d-m-Y')}}
                        @endif
                    </td>
                    <td style="text-align:center;">
                        @if( !is_null($item->fepre) )
                        {{\Carbon\Carbon::parse($item->fepre)->format('d-m-Y')}}
                        @endif
                    </td>
                    <td style="text-align:center;">
                        @if( !is_null($item->fecap) )
                        {{\Carbon\Carbon::parse($item->fecap)->format('d-m-Y')}}
                        @endif
                    </td>
                    <td style="text-align:center;">
                        @if( !is_null($item->fecua) )
                        {{\Carbon\Carbon::parse($item->fecua)->format('d-m-Y')}}
                        @endif
                    </td>
                    <td style="text-align:center;">
                        @if( !is_null($item->fecupartonc) )
                        {{\Carbon\Carbon::parse($item->fecupartonc)->format('d-m-Y')}}
                        @endif
                    </td>
                    <td style="text-align:center;">
                        @if( !is_null($item->fecser) )
                        {{\Carbon\Carbon::parse($item->fecser)->format('d-m-Y')}}
                        @endif
                    </td>
                    <td style="text-align:center;">
                        {{$item->npartorepor}}
                    </td>
                    <td style="text-align:center;">
                        {{$item->nabortoreport}}
                    </td>
                    <td style="text-align:center;">
                        {{$item->npartonc}}
                    </td>
                    <td style="text-align:center;">
                        {!!$item->mesespre!==null? "$item->tiempoGestaMeses M-$item->predays"  : "$item->tiempoGestaDias D" !!}
                        
                    </td>
                    <td style="text-align:center;">
                        {{$item->nombrelote}}
                    </td>
                    <td style="text-align:center;">
                        {!!$item->toropaj!==null? $item->toropaj: $item->torotemp!!}
                        
                    </td>
                    <td style="text-align:center;">
                           {!!$item->estemporada==0? "No": "Si"!!}
                    </td>
                    <td style="text-align:center;">
                        {{$item->intdiaabi}}
                    </td>
                    <td style="text-align:center;">
                        {{$item->intestpar}}
                    </td>
                </tr>  
              @endforeach                                       
            </tbody>
        </table>
    </div>
   
    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            RESUMEN
                        </th>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            PREÑECES POR TIPOLOGÍA 
                        </th>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            CANTIDAD 
                        </th>
                    </tr>
                    @foreach($proximasParir->countBy('nomenclatura') as $key => $value)
                        <tr>
                            <td>
                                {{$key}} 
                            </td>
                            <td>
                               {{$value}} 
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <th>
                            TOTAL 
                        </th>
                        <td>
                           {{$proximasParir->count()}} 
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                           PREÑECES POR LOTE 
                        </th>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            CANTIDAD 
                        </th>
                    </tr>
                    @foreach($proximasParir->countBy('nombrelote') as $key => $value)
                        <tr>
                            <td>
                                {{$key}} 
                            </td>
                            <td>
                               {{$value}} 
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                            <th style="text-align:center; background-color: #9b9b9b;">
                                TOTAL
                            </th>
                            <td>
                               {{$proximasParir->count()}} 
                            </td>
                        </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                           PREÑECES POR REPRODUCTOR
                        </th>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            CANTIDAD 
                        </th>
                    </tr>
                    @foreach($proximasParir->countBy('torotemp') as $key => $value)
                        <tr>
                            <td>
                                @if(!is_null($key) and $key!="")
                                    {{$key}}
                                @endif
                            </td>
                            <td>
                                @if(!is_null($key) and $key!="")
                                    {{$value}}
                                @endif     
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            TOTAL
                        </th>
                        <td>
                            {{$proximasParir->where('torotemp','!=',null)->count()}}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                           PREÑECES POR PAJUELA
                        </th>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            CANTIDAD 
                        </th>
                    </tr>
                    @foreach($proximasParir->countBy('toropaj') as $key => $value)
                        <tr>
                            <td>
                                @if(!is_null($key) and $key!="")
                                    {{$key}}
                                @endif 
                            </td>
                            <td>
                                @if(!is_null($key) and $key!="")
                                    {{$value}}
                                @endif 
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                            <th style="text-align:center; background-color: #9b9b9b;">
                                TOTAL 
                            </th>
                            <td>
                               {{$proximasParir->where('toropaj','!=',null)->count()}}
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
                        <th style="text-align:center; background-color: #9b9b9b;">
                            TOTAL REGISTRO
                        </th>  
                         <td style="text-align:left;">
                            {{$cantregistro}}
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
                        <th style="text-align:center; background-color: #9b9b9b;">
                            LEYENDA
                        </th>                        
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            TIPOLOGÍA
                        </th>  
                         <th style="text-align:center; background-color: #9b9b9b;">
                            DESCRIPCIÓN
                        </th>                        
                    </tr>
                    @foreach($tipologia as $item)
                    <tr>
                        <td style="text-align:left;">
                            {{$item->nomenclatura}}
                        </td>  
                         <td style="text-align:left;">
                            {{$item->nombre_tipologia}}
                        </td>                        
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

   
   
    </body>
</html>
