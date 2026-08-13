<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>SISGA | Reporte Trabajo de Campo: {{$nombreTc}}</title>        
        <style>
            /*
            * Estilos del membrete del reporte.
            */
            /**********************************/
            
            *
            {
               font-family: Arial, Helvetica, sans-serif;
               font-size: 15px;
            }
            .title-membrete
            {
               font-size: 20px;
               font-weight: 500;
               text-align: left;
               margin-right: 470px; 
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
            /**********************************/
            /*
            * Estilos De la tabla
            */
            th
            {
                text-align: center;
                vertical-align: middle;
                border: 1px solid #eaeaea;
                background-color: #eaeaea;
                color: #333;
                padding-left: 26px;
                padding-right: 26px;
                margin-top: 160px;
                font-size: 14px;
            } 
           td
            {
                text-align: center; 
            }   
            .resumen-data 
            {
                margin-top: 40px;
                background-color: #eaeaea;
                border:1px solid #aeaeae;
                border-radius: 3px; 
                width: 37%;
            }
            .content-resumen-data 
            {
              font-size: 15px;
              line-height: 2;
              margin-left: 10px;   
              font-weight: 600;          }
            
        </style>
    </head>
    <body>
        <div>
            <table class="table">
                <thead>  
                   <tr>
                       <th style="text-align: left; font-size: 11px;">
                          Finca: {{$nombrefinca}}
                       </th>
                   </tr>
                </thead>
                    <tbody>
                    <tr>
                        <td style="text-align:left;"> 
                            SISGA - Reporte Trabajo de Campo: {{$nombreTc}}
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align:left;"> 
                            Fecha de Reporte: {{\Carbon\Carbon::parse($fechadereporte)->format('d-m-Y, h:m:s')}}
                        </td>
                    </tr>  
                                             
                </tbody>
            </table>        
        </div>
        <div>
            <div>
                <table class="table table-bordered">
                    <thead>                                  
                    </thead>
                    <tbody>
                        @foreach($reportTrabajoCampo as $lote =>$detalle)
                            <tr>
                                <td style="text-align: left; font-size:11px; font-weight: 600;">
                                  {{$lote}}
                                </td>
                            </tr>
                            <tr class="title-header-table">
                                <th style="text-align: center; background-color: #dedcdb;">#</th>
                                <th style="text-align: center; background-color: #dedcdb;">Serie</th>
                                <th style="text-align: center; background-color: #dedcdb;">Sexo</th>
                                <th style="text-align: center; background-color: #dedcdb;">Tipología</th>
                                <th style="text-align: center; background-color: #dedcdb;">Cod. Madre</th>
                                <th style="text-align: center; background-color: #dedcdb;">¿Pasó?</th>
                                <th style="text-align: center; background-color: #dedcdb;">Diagnóstico</th>
                                <th style="text-align: center; background-color: #dedcdb;">Evaluación</th>
                                <th style="text-align: left; background-color: #dedcdb;">Observación</th>
                            </tr>
                            @foreach($detalle as $item)
                                <tr>
                                    <td style="text-align: center; ">
                                      {{ $loop->iteration }}
                                    </td>
                                    <td style="text-align: center; ">
                                      {{ $item->serie }}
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
                                    <td style="text-align: center; ">
                                      {{ $item->nomenclatura}}
                                    </td>
                                    <td style="text-align: center; ">
                                      {{ $item->codmadre }}
                                    </td>
                                    <td style="text-align: center; ">
                                      
                                      @if($item->paso==0)
                                      No
                                      @endif
                                      @if($item->paso==1)
                                      Sí
                                      @endif
                                    </td>
                                    <td style="text-align: center; ">
                                      {{ $item->diagnostico}}
                                    </td>
                                    <td style="text-align: center; ">
                                     {{$item->evaluacion}}
                                    </td>
                                    
                                    <td style="text-align: left;">
                                      {{ $item->observacion }}
                                    </td>
                                </tr>   
                            @endforeach()
                            <tr></tr>
                            <tr></tr>
                            <tr>
                                <td colspan="8" style="text-align: left; font-size:12px; background-color: #eaeaea;">
                                  <strong>RESUMEN DE LOTE</strong>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="8" style="text-align: left; font-size:10px;">
                                  <strong>Total Animales: {{$detalle->count()}}</strong>
                                </td>
                            </tr>
                            <tr></tr>
                            <tr>
                                <td colspan="8" style="text-align: left; font-size:10px; background-color: #eaeaea;">
                                  Tipo de Ganado: 
                                </td>
                            </tr>    
                            <tr>    
                                <td colspan="8" style="text-align: left; font-size:9px;">
                                  @foreach($detalle->countBy('caso') as $item => $value)
                                      {{$item}}: {{$value}} 
                                  @endforeach
                                </td>
                            </tr>
                            <tr></tr>
                            <tr>
                                <td colspan="8" style="text-align: left; font-size:9px;">
                                    <strong>
                                        @foreach($detalle->countBy('paso') as $item => $value)
                                          {!!$item ==1 ? "Cant. Pasaron":"Cant. No Pasaron" !!}: {{$value}}
                                        @endforeach
                                    </strong>  
                                </td>
                            </tr>
                            <tr></tr>
                            <tr>
                                <td colspan="8" style="text-align: left; font-size:10px; background-color: #eaeaea;">
                                  Diagnóstico de Preñez: 
                                </td>
                            </tr>
                            <tr>
                                <td colspan="8" style="text-align: left; font-size:9px;">
                                    @foreach($detalle->countBy('diagnostico') as $item => $value)
                                        {!!$item==null? "Sin Diagnóstico": $item!!}: {{$value}} 
                                    @endforeach  
                                </td>
                            </tr>
                            <tr></tr>
                            <tr>
                                <td colspan="8" style="text-align: left; font-size:9px; background-color: #eaeaea;">
                                  Evaluación Veterinaria: 
                                </td>
                            </tr>
                            <tr>
                                <td colspan="8"  style="text-align: left; font-size:9px; ">
                                    @foreach($detalle->countBy('evaluacion') as $item => $value)
                                        {!!$item==null? "Sin Evaluación":$item !!}: {{$value}}
                                    @endforeach  
                                </td>
                            </tr>
                            <tr></tr>

                        @endforeach()
                    </tbody>
                </table>
            </div>
            <!-- --> 
            <div style="page-break-after: always;"></div>
            <div class="row">
                <div class="resumen-data">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="8" style="background-color: #eaeaea; text-align: center;">RESUMEN GENERAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th colspan="8" style="border: 1px solid #eaeaea;">
                                    <label>Nro. de Lotes: {{$cantregistro}} </label>
                                </th>
                            </tr>
                            <tr></tr>
                            <tr>
                                <th colspan="6" style="text-align:left; background-color: #eaeaea;"><strong>Cant. Pasaron</strong></th>
                                <th style="background-color: #eaeaea;"><strong>Cant.</strong></th>
                                <th style="background-color: #eaeaea;"><strong>%</strong></th>
                            </tr>
                            @foreach($cant_paso as $item =>$value)
                                <tr>
                                    <td colspan="6" style="text-align: left;">{!!$item==1? "Sí": "No"!!}</td>
                                    <td style="text-align: center;">{{$value}}</td>
                                    <!--%-->
                                    <td style="text-align: center;">{{round(($value*100)/$cant_regist,2)}}</td>
                                </tr>
                            @endforeach    
                            <tr></tr>
                            <tr>
                                <th colspan="6" style="background-color: #eaeaea;"><strong>Tipo de Ganado</strong></th>
                                <th style="background-color: #eaeaea;"> <strong>Cant</strong></th>
                                <th style="background-color: #eaeaea;"><strong>%</strong></th>
                            </tr>
                            @foreach($cant_caso as $item =>$value)
                                <tr>    
                                    <td colspan="6" style="text-align: left;">{{$item}}</td>
                                    <td style="text-align: center;">{{$value}}</td>
                                    <!--%-->
                                    <td style="text-align: center;">{{round(($value*100)/$cant_regist,2)}}</td>
                                </tr>
                            @endforeach
                            <tr></tr>
                            <tr>
                                <th colspan="6" style="background-color: #eaeaea;"><strong>Diagnóstico de Preñez</strong></th>
                                <th style="background-color: #eaeaea;"> <strong>Cant</strong></th>
                                <th style="background-color: #eaeaea;"><strong>%</strong></th>
                            </tr>
                            @foreach($cant_diagnostico as $item =>$value)
                                <tr>
                                    <td colspan="6" style="text-align: left;">{!!$item==null? "Sin Diagnóstico": $item!!}</td>
                                    <td style="text-align: center;">{{$value}}</td>
                                    <!--%-->
                                    <td style="text-align: center;">{{round(($value*100)/$cant_regist,2)}}</td>
                                </tr>
                            @endforeach
                            <tr></tr>
                            <tr>
                                <th colspan="6" style="background-color: #eaeaea;"><strong>Evaluación Veterinaria</strong></th>
                                <th style="background-color: #eaeaea;"> <strong>Cant</strong></th>
                                <th style="background-color: #eaeaea;"><strong>%</strong></th>
                            </tr> 
                            @foreach($cant_eval as $item =>$value)
                                <tr>
                                    <td colspan="6" style="text-align: left;">{!!$item==null? "Sin Evaluación":$item !!}</td>
                                    <td style="text-align: center;">{{$value}}</td>
                                    <!--%-->
                                    <td style="text-align: center;">{{round(($value*100)/$cant_regist,2)}}</td>
                                </tr>
                            @endforeach
   
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </body>
</html>
