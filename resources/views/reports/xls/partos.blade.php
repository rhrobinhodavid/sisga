<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>SISGA | Reporte Partos Registrados</title>

        <!-- Fonts -->
        <!-- <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
        -->
        <!--<link rel="stylesheet" href="{{ env('APP_URL') }}/css/admin_custom.css"> -->
                <!-- CSS only -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">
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
                        Reporte: Partos Registrados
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
                        Reporte: Partos Registrados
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
                            @if(!is_null($r_fpdesde))
                                Fecha de Parto Desde: {{\Carbon\Carbon::parse($r_fpdesde)->format('d-m-Y')}} 
                            @endif 

                            @if(!is_null($r_fphasta))
                                Hasta: {{\Carbon\Carbon::parse($r_fphasta)->format('d-m-Y')}} 
                            @endif
                            @if(!is_null($r_toros))
                                Toros: {{$r_toros}} 
                            @endif
                            @if(!is_null($r_pajuela))
                                Pajuela: {{$r_pajuela}} 
                            @endif
                            @if(!is_null($r_nroparto))
                                Nro. Parto: {{$r_operador}} {{$r_nroparto}} 
                            @endif
                            @if(!is_null($r_ida))
                                IDA: {{$r_operador}} {{$r_ida}} 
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
                            @if($r_orden=="nombreraza")
                               Raza
                            @endif 
                            @if($r_orden=="sganims.nparto")
                               Nro. Parto
                            @endif 
                            @if($r_orden=="sghprenhezs.fecpar")
                                Fecha aproximada de Parto
                            @endif
                            @if($r_orden=="sganims.nservi")
                                N° Servicios
                            @endif
                            @if($r_orden=="idacal")
                                IDA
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
               
        @foreach($partos as $parto)
            <table class="table table-bordered">
                <tbody>
                    <tr>
                       <th style="background-color: #9b9b9b; font-size: 15px; text-align: left;">
                          VIENTRE: {{$parto->serie}} 
                       </th>
                       <th style="background-color: #eaeaea; font-size: 15px; text-align: left;">
                          VIENTRE: {{$parto->chipt_id}} 
                       </th>
                    </tr>
                    
                    <tr>
                       <th style="text-align:left;">
                          TIPOLOGÍA:  {{$parto->nomenclatura}} 
                       </th>
                       <th style="text-align:left;">
                            PESO PROM DESTETE (Kg):
                            @foreach($pesoEspecificoDestete as $item)  
                                @if($item->codmadre==$parto->serie)  
                                     {{$item->pesodestete}} 
                                @endif
                            @endforeach   
                        </th>
                       <th style="text-align:left;">
                          RAZA: {{$parto->nombreraza}} 
                       </th>
                       <th style="text-align:left;">
                          EDAD (A-M): {{''.$parto->edad.''}}
                       </th>
                       <th style="text-align:left;">
                          N° PARTOS: {{$parto->nparto}} 
                       </th>
                       <th style="text-align:left;">
                          N°. SERVICIOS: {{$parto->nservi}}
                       </th>
                       <th style="text-align:left;">
                          IDA: {{$parto->idacal}}
                       </th>
                       
                    </tr>

                    <tr>
                       <th style="text-align:left;">
                           FECHA PARTO: 
                           @if(!is_null($parto->fecpar))
                            {{\Carbon\Carbon::parse($parto->fecpar)->format('d-m-Y')}}
                           @endif
                       </th>
                       <th style="text-align:left;">
                          
                          PADRE: {{$parto->toropaj}} {{$parto->torotemp}}
                       </th>
                       <th style="text-align:left;">
                         CONDICIÓN CORPORAL.: {{$parto->estado}}

                       </th>
                       <th colspan="4" style="text-align:left;">
                         OBSERVACIÓN: {{$parto->obspar}} 
                       </th>
                    </tr>
                </tbody>
            </table>
        
            <table class="table table-bordered">
                <tbody>    
                    <tr>
                       <th>
                           
                       </th>
                       <th>
                          SERIE 
                       </th>
                       <th>
                          SEXO
                       </th>
                       <th>
                          CONDICIÓN CORPORAL
                       </th>
                       <th>
                          PESO INICIAL
                       </th>
                       <th>
                          RAZA
                       </th>
                       <th>
                          IEP
                       </th>
                       @if(!is_null($parto->causanm))
                           <th>
                              CAUSA DE MUERTE
                           </th>
                       @endif
                       @if(!is_null($parto->obsernm))
                       <th>
                          OBSERVACION
                       </th>
                       @endif
                    </tr>    
                    <tr> <!--Cria 1-->
                        <td style="text-align:center;">
                            {!!$parto->becer!==null?"<strong>Cría 1</strong>":""!!}
                        </td>
                        <td style="text-align:center;"> 
                            {{$parto->becer}}
                        </td>
                        <td style="text-align:center;">                                
                            @if(is_null($parto->sexo))

                            @elseif($parto->sexo==0)
                            H
                            @elseif($parto->sexo==1)
                            M
                            @endif
                        </td>
                        <td style="text-align:center;">
                            {{$parto->edobece}}
                        </td>
                        <td style="text-align:center;">
                            {{$parto->pesoib}}
                        </td>
                        <td style="text-align:center;">
                            @if (!($parto->becer==null) or !empty($parto->becer) )
                                {{$parto->razabe}}
                            @endif
                        </td>
                        <td style="text-align:center;">
                            {!!$parto->becer!==null?"$parto->ientpar":""!!}
                        </td>
                        @if(!is_null($parto->causanm))
                            <td style="text-align:center;">
                                {{$parto->causanm}} 
                            </td>
                        @endif
                        @if(!is_null($parto->obsernm))
                            <td style="text-align:center;">
                                {{$parto->obsernm}} 
                            </td>
                        @endif
                    </tr>
                    <tr><!--Cria 2-->
                            <td style="text-align:center;"> 
                                {!!$parto->becer1!==null?"<strong>Cría 2</strong>":""!!}
                            </td>
                            <td style="text-align:center;"> 
                                {{$parto->becer1}}
                            </td>
                            <td style="text-align:center;">
                                @if(is_null($parto->sexo1))

                                @elseif($parto->sexo1==0)
                                H
                                @elseif($parto->sexo1==1)
                                M
                                @endif
                            </td>
                            <td style="text-align:center;">
                                {{$parto->edobece1}}
                            </td>
                            <td style="text-align:center;">
                                {{$parto->pesoib1}}
                            </td>
                            <td style="text-align:center;">
                                @if (!($parto->becer1==null) or !empty($parto->becer1) )
                                    {{$parto->razabe}}
                                @endif
                            </td>

                            <td style="text-align:center;">
                                {!!$parto->becer1!==null?"$parto->ientpar":""!!}
                            </td>
                            @if(!is_null($parto->causanm1))
                                <td style="text-align:center;">
                                    {{$parto->causanm1}}
                                </td>
                            @endif
                            @if(!is_null($parto->obsernm1))
                                <td style="text-align:center;">
                                    {{$parto->obsernm1}}
                                </td>
                            @endif
                    </tr> 
                </tbody>
            </table>        
        @endforeach                                       
         
    </div>
    
    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th style="text-align:center; background-color: #9B9B9B;">
                           RESUMEN 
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
                            <th style="background-color: #9b9b9b; text-align: center;">
                                
                            </th>
                            <th  style="background-color: #9b9b9b; text-align: center;">
                               CANT 
                            </th>
                        </tr>
                        <tr>
                            <th>
                               TOTAL CRIAS  
                            </th>
                             <th>
                               {{$totalCria}} 
                            </th>
                        </tr>
                       
                        <tr>
                            <th>
                               TOTAL CRÍAS HEMBRAS
                            </th>
                            <th>
                               {{$totalHembra}} 
                            </th>
                        </tr>
                            
                        <tr>    
                            <th>
                               TOTAL CRÍAS MACHOS
                            </th>
                            <th>
                               {{$totalMacho}}
                            </th>
                        </tr>
                         <tr>    
                            <th>
                               PARTOS PROMEDIOS POR SERIE  
                            </th>
                            <th>
                                {{$partosPromAnimal}}
                            </th>
                        </tr>
                        <tr>
                            <th>
                               PROMEDIO N° SERVICIOS  
                            </th>
                            <th>
                               {{$promServicio}} 
                            </th>
                        </tr>

                        <tr>
                            <th>
                               PROMEDIO IEP (Días) 
                            </th>
                            <th>
                               {{$promIentPart}} 
                            </th>
                        </tr>    
                        <tr>    
                            <th>
                               PESO PROMEDIO DE DESTETE (Kg)  
                            </th>

                            <th>
                               {{$pD}} 
                            </th>
                        </tr>
                        <tr>    
                            <th>
                               PESO PROMEDIO AL NACIMIENTO (Kg)
                            </th>
                            <th>
                               {{$promPesoAlNacer}}  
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
                        <th style="text-align: center; background-color: #9b9b9b;">
                           TOTAL PARTOS 
                        </th>
                        <th>
                          {{$cantregistro}} 
                        </th>
                    </tr>                        
                </thead>     
            </table>    
        </div>
              
    </div>

    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="text-align: center; background-color: #9b9b9b;">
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
                        <th style="text-align: center; background-color: #eaeaea;">
                          TIPOLOGÍA       
                        </th>
                        <th style="text-align: center; background-color: #eaeaea;">
                          DESCRIPCIÓN
                        </th>
                    </tr>         
                    @foreach($tipologia as $item)
                    <tr>
                        <td >
                          {{$item->nomenclatura}}       
                        </td>
                        <td >
                          {{$item->nombre_tipologia}}
                        </td>
                    </tr>    
                    @endforeach                         
                </tbody>     
            </table>    
        </div>
              
    </div>

    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="text-align: center; background-color: #eaeaea;">
                          CONDICIÓN       
                        </th>
                        <th style="text-align: center; background-color: #eaeaea;">
                          DESCRIPCIÓN
                        </th>
                    </tr>         
                    @foreach($condiCorpo as $item)
                    <tr>
                        <td >
                          {{$item->nombre_condicion}}       
                        </td>
                        <td style="text-align: left;">
                          {{$item->descripcion}}
                        </td>
                    </tr>    
                    @endforeach                         
                </tbody>     
            </table>    
        </div>
              
    </div>
 


    </body>
</html>
