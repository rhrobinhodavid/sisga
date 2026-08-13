<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Registros de Palpaciones</title>

        <!-- Fonts -->
        <!-- <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
        -->
        <!--<link rel="stylesheet" href="{{ env('APP_URL') }}/css/admin_custom.css"> -->
                <!-- CSS only -->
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
                        Reporte: Registros de Palpaciones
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
                        Reporte: Registros de Palpaciones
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
                        @if(!is_null($r_patologia))
                            Patología: {{$r_patologia}} 
                        @endif 

                        @if(!is_null($r_fpaldesde))
                            Fecha de Palpación Desde: {{\Carbon\Carbon::parse($r_fpaldesde)->format('d-m-Y')}} 
                        @endif

                        @if(!is_null($r_fpalhasta))
                            Hasta: {{\Carbon\Carbon::parse($r_fpalhasta)->format('d-m-Y')}} 
                        @endif
                        
                        @if(!is_null($r_diagnostico))
                            Diagnóstico: {{$r_diagnostico}} 
                        @endif

                        @if(!is_null($r_obser))
                            Observación: {{$r_obser}} 
                        @endif
                        @if(!is_null($r_lote))
                            Lote Estratégico: {{$r_lote}} 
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

                        @if($r_orden=="sgpalps.fechr")
                            Fecha Palpación
                        @endif

                        @if($r_orden=="sgdiagnosticpalpaciones.nombre")
                            Diagnóstico
                        @endif

                        @if($r_orden=="sgpalps.patologia")
                            Patología
                        @endif

                        @if($r_orden=="sganims.nombrelote")
                            Lote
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
        <div>
        @foreach($palpacionPostService as $key => $value)
        <table class="table">
            <thead>  
        
            </thead>
            <tbody>
                <tr>
                    <td colspan="4" style="text-align:left;">
                        <strong>PALPADOR: {{$key}}</strong>
                    </td>
                </tr>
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
                      TIPO 
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      FECHA PALPACIÓN
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      DIAGNÓSTICO
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      LOTE
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      PATOLOGÍA
                   </th>
                   <th style="text-align: center; background-color: #9b9b9b;">
                      EVALUACIÓN
                   </th>
                </tr>
                @foreach($value as $item)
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
                        @if(!is_null($item->fechr))
                            {{\Carbon\Carbon::parse($item->fechr)->format('d-m-Y')}}
                        @endif
                    </td>
                    <td style="text-align:center;">
                        {{$item->nombre}}
                    </td>
                    <td style="text-align:center;">
                        {{$item->nombrelote}}
                    </td>
                    <td style="text-align:center;">
                        {{$item->patologia}}
                    </td>
                    <td style="text-align:center;">
                        {{$item->eval}}
                    </td>
                    </tr>  
                @endforeach                                   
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
                        <th style="text-align: center; background-color: #9b9b9b;">
                            RESUMEN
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
                        <th style="text-align: center; background-color: #9b9b9b;">
                            DIAGNÓSTICO
                        </th>
                        <th style="text-align: center; background-color: #9b9b9b;">
                            CANTIDAD
                        </th>
                        <th style="text-align: center; background-color: #9b9b9b;">
                            %
                        </th>
                    </tr>
                    
                    @foreach($palpSinAgrupar->countBy('nombre') as $dig => $vlr)
                    <tr>
                        <td>
                            {{$dig}}
                        </td>
                        <td>
                            {{$vlr}}
                        </td>
                        <td>
                           @if($palpSinAgrupar->count() != 0)
                            {{ round((($vlr*100)/$palpSinAgrupar->count()),2) }}
                           @endif
                        </td>
                    </tr>
                    @endforeach
                     <tr>
                         <th style="text-align: center; background-color: #9b9b9b;">
                             TOTAL
                         </th>
                         <td>
                             {{$palpSinAgrupar->count()}}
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
                        
                        <th colspan="5" style="text-align: center; background-color: #9b9b9b;">
                            DIAGNÓSTICO POR LOTE
                        </th>
                        
                    </tr>
                    <tr>
                        <th style="text-align: center; background-color: #eaeaea;">
                            LOTE
                        </th>
                        <th style="text-align: center; background-color: #eaeaea;">
                            VC
                        </th>
                        <th style="text-align: center; background-color: #eaeaea;">
                            PÑ
                        </th>
                        <th style="text-align: center; background-color: #eaeaea;">
                            PP
                        </th>
                        <th style="text-align: center; background-color: #eaeaea;">
                            TOTAL
                        </th>
                    </tr>
                    @foreach($palpAgrupdosLotes as $key => $vlr)
                        <tr>
                            
                            <td>
                                {{$key}}   
                            </td>
                            <td>
                            @foreach($vlr->where('nombrelote','=',$key)->countBy('nombre') as $v_key => $value)
                                @if($v_key=="VC")
                                    {{$value}} 
                                @endif
                            @endforeach
                            </td>  
                            <td>
                            @foreach($vlr->where('nombrelote','=',$key)->countBy('nombre') as $v_key => $value)
                                @if($v_key=="PÑ")
                                    {{$value}} 
                                @endif
                            @endforeach
                            </td>  
                            <td>
                            @foreach($vlr->where('nombrelote','=',$key)->countBy('nombre') as $v_key => $value)
                                @if($v_key=="PP")
                                    {{$value}} 
                                @endif
                            @endforeach
                            </td>  
                            <td>
                               {{$vlr->where('nombrelote','=',$key)->count()}}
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
                <tbody>
                    <tr>
                        
                        <th colspan="5" style="text-align: center; background-color: #9b9b9b;">
                            DIAGNÓSTICO POR PALPADOR
                        </th>
                        
                    </tr>
                    <tr>
                        <th style="text-align: center; background-color: #eaeaea;">
                            RESPONSABLE | PALPADOR
                        </th>
                        <th style="text-align: center; background-color: #eaeaea;">
                            VC
                        </th>
                        <th style="text-align: center; background-color: #eaeaea;">
                            PÑ
                        </th>
                        <th style="text-align: center; background-color: #eaeaea;">
                            PP
                        </th>
                        <th style="text-align: center; background-color: #eaeaea;">
                            TOTAL
                        </th>
                    </tr>
                    @foreach($palpacionPostService as $key => $vlr)
                        <tr>
                            
                            <td>
                                {{$key}}   
                            </td>
                            <td>
                            @foreach($vlr->where('resp','=',$key)->countBy('nombre') as $v_key => $value)
                                @if($v_key=="VC")
                                    {{$value}} 
                                @endif
                            @endforeach
                            </td>  
                            <td>
                            @foreach($vlr->where('resp','=',$key)->countBy('nombre') as $v_key => $value)
                                @if($v_key=="PÑ")
                                    {{$value}} 
                                @endif
                            @endforeach
                            </td>  
                            <td>
                            @foreach($vlr->where('resp','=',$key)->countBy('nombre') as $v_key => $value)
                                @if($v_key=="PP")
                                    {{$value}} 
                                @endif
                            @endforeach
                            </td>  
                            <td>
                               {{$vlr->where('resp','=',$key)->count()}}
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
                <tbody>
                    <tr>
                        <th style="text-align: center; background-color: #9b9b9b;">
                            PATOLOGÍA
                        </th>
                        <th style="text-align: center; background-color: #9b9b9b;">
                            CANTIDAD
                        </th>
                        <th style="text-align: center; background-color: #9b9b9b;">
                            %
                        </th>
                    </tr>
                    
                    @foreach($palpSinAgrupar->countBy('patologia') as $pat => $vlr)
                    <tr>
                        <td>
                            
                            @if(is_null($pat) || $pat=="")
                                SIN PATOLOGÍA
                            @else
                                {{$pat}}
                            @endif    
                        </td>
                        <td>
                            {{$vlr}}
                        </td>
                        <td>
                           @if($palpSinAgrupar->count() != 0)
                            {{ round((($vlr*100)/$palpSinAgrupar->count()),2) }}
                           @endif
                        </td>
                    </tr>
                    @endforeach
                     <tr>
                         <th style="text-align: center; background-color: #9b9b9b;">
                             TOTAL
                         </th>
                         <td>
                             {{$palpSinAgrupar->count()}}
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
                        <th style="text-align:center; background-color:#9b9b9b;">
                            LEYENDA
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
                        <th style="text-align:center; background-color:#9b9b9b;">
                            PALPADOR | RESPOSNABLE
                        </th>
                        <th style="text-align:center; background-color:#9b9b9b;">
                            DESCRIPCÍON
                        </th>
                    </tr>
                    @foreach($user as $value)
                    <tr>
                        <td>
                            {{$value->sigla_user}}
                        </td>
                        <td>
                            {{$value->name}}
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
                <tbody>
                    <tr>
                        <th style="text-align:center; background-color:#9b9b9b;">
                            DIAGNÓSTICO
                        </th>
                        <th style="text-align:center; background-color:#9b9b9b;">
                            DESCRIPCÍON
                        </th>
                    </tr>
                    @foreach($diagnosticos as $value)
                    <tr>
                        <td>
                            {{$value->nombre}}
                        </td>
                        <td>
                            {{$value->descrip}}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

   
    </body>
</html>
