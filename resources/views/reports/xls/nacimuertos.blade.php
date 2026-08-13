<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Reporte Nacimientos Muertos</title>

        <!-- Fonts -->
        <!-- <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
        -->
        <!--<link rel="stylesheet" href="{{ env('APP_URL') }}/css/admin_custom.css"> -->
        <!-- Styles -->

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
                        Reporte: Registros de Nacimientos Muertos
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
                        Reporte: Registros de Nacimientos Muertos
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
                            @if(!is_null($r_fadesde))
                                Fecha de Nacimiento Dese:  {{\Carbon\Carbon::parse($r_fadesde)->format('d-m-Y')}} 
                            @endif 

                            @if(!is_null($r_fahasta))
                                Hasta: {{\Carbon\Carbon::parse($r_fahasta)->format('d-m-Y')}} 
                            @endif

                            @if(!is_null($r_calendar))
                                Año Calendario: {{$r_calendar}} 
                            @endif

                            @if(!is_null($r_yearProd))
                                Año Productivo {{$r_yearProd}} 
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

                            @if($r_orden=="sgpartos.fecpar")
                                Fecha Parto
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
                    <th colspan="7" style="text-align:center; background-color:#9b9b9b;">NACIDOS MUERTOS</th>
                </tr>  
                <tr>
                   <th style="text-align:center; background-color:#EAEAEA;">
                      #
                   </th>
                   <th style="text-align:center; background-color:#EAEAEA;">
                      CÓDIGO MADRE
                   </th>
                   <th style="text-align:center; background-color:#EAEAEA;">
                      FECHA PARTO
                   </th>
                   <th style="text-align:center; background-color:#EAEAEA;">
                      CONDICIÓN PARTO
                   </th>
                   <th style="text-align:center; background-color:#EAEAEA;">
                      OBSERVACIÓN
                   </th>
                </tr>
            </thead>
                <tbody>
                    @foreach($colectMerge as $item)
                        <tr>
                        <td style="text-align:center;"> 
                            {{$loop->iteration}}
                        </td>
                        <td style="text-align:center;"> 
                            {{$item->codmad}}
                        </td>
                        <td style="text-align:center;"> 
                             @if( !is_null($item->fecpar) ) 
                                {{\Carbon\Carbon::parse($item->fecpar)->format('d-m-Y')}}
                            @endif
                        </td>
                        <td style="text-align:center;"> 
                           @if($item->marcabec1=="Mu")
                            Cría 1 
                           @endif
                           @if($item->marcabec2=="Mu")
                            Cría 2 
                           @endif
                           
                           Muerta
                        </td>
                       
                        <td style="text-align:left;">
                            
                            {{$item->obsernm}} {{$item->obsernm1}}   
                        </td>
                        </tr>  
                    @endforeach                                        
            </tbody>
        </table>
    </div>
    <br>
    <div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th colspan="7" style="text-align:center; background-color:#9b9b9b;">ANIMALES NACIDOS VIVOS MUERTOS ANTES DEL DESTETE</th>
                    
                </tr>  
                <tr>
                   <th style="text-align:center; background-color:#EAEAEA;">
                      #
                   </th>
                   <th style="text-align:center; background-color:#EAEAEA;">
                      SERIE 
                   </th>
                   <th style="text-align:center; background-color:#EAEAEA;">
                      SEXO
                   </th>
                   <th style="text-align:center; background-color:#EAEAEA;">
                      CÓDIGO MADRE
                   </th>
                   <th style="text-align:center; background-color:#EAEAEA;">
                      CÓDIGO PADRE
                   </th>
                   <th style="text-align:center; background-color:#EAEAEA;">
                      FECHA NACIMIENTO
                   </th>
                   <th style="text-align:center; background-color:#EAEAEA;">
                      OBSERVACIÓN
                   </th>
                </tr>
            </thead>
                <tbody>
                    @foreach($naciMuertos as $nacimiento)
                        <tr>
                        <td style="text-align:center;"> 
                            {{$loop->iteration}}
                        </td>
                        <td style="text-align:center;"> 
                            {{$nacimiento->serie}}
                        </td>
                         <td style="text-align:center;"> 
                            {!!$nacimiento->sexo==0? "H" : "M" !!}
                        </td>
                        <td style="text-align:center;"> 
                            {{$nacimiento->codmadre}}
                        </td>
                        <td style="text-align:center;"> 
                            {{$nacimiento->codpadre}}
                        </td>
                        <td style="text-align:center;">
                            @if( !is_null($nacimiento->fnac) ) 
                                {{\Carbon\Carbon::parse($nacimiento->fnac)->format('d-m-Y')}}
                            @endif
                        </td>
                        <td style="text-align:left;">
                            {{$nacimiento->obser}}
                        </td>
                        </tr>  
                    @endforeach                                        
            </tbody>
        </table>
    </div>
    
    <br>
    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="text-align:center; background-color:#9b9b9b;">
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
                        <th style="text-align:center; background-color:#9b9b9b;">
                            TOTAL NACIDOS EN EL PERÍODO SELECCIONADO
                        </th>
                        <td>
                            {{$totalNacidos}}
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
                        <th colspan="3" style="text-align:center; background-color:#9b9b9b;">
                            NACIDOS MUERTOS
                        </th>
                    </tr>
                    <tr>
                        <th style="text-align:center; background-color:#eaeaea;">
                            CANTIDAD
                        </th>
                         <th style="text-align:center; background-color:#eaeaea;">
                            %
                        </th>
                    </tr>
                    <tr>    
                         <td style="text-align:center;">
                          @php
                            $totalCria1=0;
                            $totalCria2=0;
                          @endphp
                          @foreach($colectMerge->countBy('marcabec1') as $key => $value)
                            @if($key=="Mu")
                                @php
                                    $totalCria1 = $value;
                                @endphp
                            @endif
                          @endforeach
                          @foreach($colectMerge->countBy('marcabec2') as $key => $value2)
                            @if($key=="Mu")
                                @php
                                    $totalCria2 = $value2;
                                @endphp
                            @endif
                          @endforeach

                            {{$totalCrias = $totalCria1+$totalCria2}}
                        </td>   
                        <td>
                            @if($totalNacidos!=0)
                                {{round((( $totalCrias*100)/$totalNacidos),2)}}
                            @endif    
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
                        <th colspan="3" style="text-align:center; background-color:#9b9b9b;">
                            NACIMIEMTOS VIVOS, MUERTOS ANTES DEL DESTETE
                        </th>
                    </tr>
                    <tr>
                        <th style="text-align:center; background-color:#eaeaea;">
                            SEXO
                        </th>
                        <th style="text-align:center; background-color:#eaeaea;">
                            CANTIDAD
                        </th>
                         <th style="text-align:center; background-color:#eaeaea;">
                            %
                        </th>
                    </tr>
                    @foreach($naciMuertos->countBy('sexo') as $key => $value)
                    <tr>
                        <th>
                            {!!$key==0? "H" : "M" !!}
                        </th>
                        <td>
                            {{$value}}
                        </td>
                         <td>
                            @if($totalNacidos!=0)
                                {{round((($value*100)/$totalNacidos),2)}}
                            @endif    
                        </td>
                    </tr>
                    @endforeach
                    <tr>
                        <th style="text-align:center; background-color:#9b9b9b;">
                            TOTAL
                        </th>
                        <td>
                            {{$naciMuertos->count()}}
                        </td>
                        <td>
                            @if($totalNacidos!=0)
                                {{round((($naciMuertos->count()*100)/$totalNacidos),2)}}
                            @endif    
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
                            CANTIDAD DE REGISTROS
                        </th>
                         <td>
                            {{$cantregistro+$colectMerge->count()}}
                        </td>
                    </tr>
                </tbody>
            </table>    
        </div>
              
    </div>
 
       
    </body>
</html>
