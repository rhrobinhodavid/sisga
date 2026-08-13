<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Registros de Pesos</title>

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
                        Reporte: Registros de Pesos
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
                        Reporte: Registros de Pesos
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
                            @if(!is_null($r_tipo))
                                Tipología: {{$r_tipo}} 
                            @endif 

                            @if(!is_null($r_fpdesde))
                                Desde: {{\Carbon\Carbon::parse($r_fpdesde)->format('d-m-Y')}} 
                            @endif
                            @if(!is_null($r_fphasta))
                                Hasta: {{\Carbon\Carbon::parse($r_fphasta)->format('d-m-Y')}} 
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
                            
                            @if($r_orden=="sgpesos.fecha")
                                Fecha de Registro
                            @endif 
                            
                            @if($r_orden=="sgpesos.peso")
                                Peso
                            @endif

                            @if($r_orden=="sgtipologias.nomenclatura")
                                Tipología
                            @endif

                            @if($r_orden=="sganims.codmadre")
                                Código de Madre
                            @endif

                            @if($r_orden=="sganims.codmadre")
                                Código de Madre
                            @endif    

                            @if($r_orden=="sgpesos.gdp")
                                Ganancia de Peso
                            @endif

                            @if($r_orden=="sgpesos.dias")
                                Días de Pesaje
                            @endif

                            @if($r_orden=="sgpesos.pgan")
                                Peso Ganado
                            @endif

                            @if($r_orden=="sgpesos.difdia")
                                Diferencia de Días
                            @endif
                             De Forma 
                            @if($r_ordenType=="ASC")
                               Ascendente
                            @endif 
                            
                            @if($r_ordenType=="DESC")
                                Descendente
                            @endif  
                        </th>
                </tr>
                <tr>
                        <th style="text-align:left; border: none; background-color: #fff;">
                            Reporte Tipo: 
                        </th>
                        <th colspan="2" style="text-align:left; border: none; background-color: #fff;">
                            @if($r_tipe==0)
                                Todos
                            @endif 
                            @if($r_tipe==1)
                                Destete 
                            @endif 
                            @if($r_tipe==2)
                                General 
                            @endif 
                        </th>
                </tr>
            </thead>
        </table>

    </div>
    <!--FIN DE CABECERA DEL REPORTE -->   
           
            <div class="row">
                <table class="table table-bordered">
                  <thead>                  
                    <tr class="title-header-table">
                      <th style="text-align:center; background-color:#9b9b9b;">#</th>
                      <th style="text-align:center; background-color:#9b9b9b;">SERIE</th>
                      <th style="text-align:center; background-color:#9b9b9b;">TIPO</th>
                      <th style="text-align:center; background-color:#9b9b9b;">CÓD. MADRE</th>
                      <th style="text-align:center; background-color:#9b9b9b;">FECHA</th>
                      <th style="text-align:center; background-color:#9b9b9b;">PESO</th>
                      <th style="text-align:center; background-color:#9b9b9b;">GDP</th>
                      <th style="text-align:center; background-color:#9b9b9b;">DÍAS</th>
                      <th style="text-align:center; background-color:#9b9b9b;">PESO GANADO</th>
                      <th style="text-align:center; background-color:#9b9b9b;">DIF DÍAS</th>
                      <th style="text-align:center; background-color:#9b9b9b;">¿ES PESO DE DESTETE?</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($pesoreport as $item)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>
                            {{ $item->serie }}
                        </td>
                        <td>
                            {{ $item->nomenclatura }}
                        </td>
                        <td>
                            {{ $item->codmadre }}
                        </td>
                        <td>
                            @if(!is_null($item->fecha))
                                {{\Carbon\Carbon::parse($item->fecha)->format('d-m-Y')}}
                            @endif
                        </td>
                        <td>
                          {{ $item->peso }}
                        </td>
                        <td>
                          {{ $item->gdp }}
                        </td>
                        <td>
                          {{ $item->dias }}
                        </td>
                         <td>
                          {{ $item->pgan }}
                        </td>
                         <td>
                           {{ $item->difdia }}
                        </td>
                        <td style="text-align: center;">
                            <input style="text-align: center;" type="checkbox" name="destetado" disabled="true"
                            @if($item->destetado)
                            checked
                            @endif
                            >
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
                        <thead>
                           
                        </thead>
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
                        <thead>
                            
                        </thead>
                        <tbody>
                            
                            <tr>
                                <th style="text-align:center; background-color:#9b9b9b;">
                                    PESO
                                </th>
                                <th style="text-align:center; background-color:#9b9b9b;">
                                    CANT
                                </th>
                            </tr>
                            @foreach($pesoreport->countBy('destetado') as $key => $value)
                            <tr>
                                <td>
                                    @if($key==0)
                                        GENERAL
                                    @else
                                        DESTETE
                                    @endif
                                </td>
                                <td>
                                    {{$value}}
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
                                <th colspan="2" style="text-align:center; background-color:#9b9b9b;">
                                    PROMEDIOS DE PESAJE
                                </th>
                            </tr>
                            <tr>
                                <th style="text-align:center; background-color:#9b9b9b;">
                                    
                                </th>
                                <th style="text-align:center; background-color:#9b9b9b;">
                                    CANT
                                </th>
                            </tr>
                            <tr>
                                <th>
                                    PESO
                                </th>
                                <td>
                                    {{$prompeso}}
                                </td>
                            </tr>
                             <tr>
                                <th>
                                    GDP
                                </th>
                                <td>
                                     {{$prompgdp}} 
                                </td>
                            </tr>
                            <tr>
                                <th>
                                    PESO GANADO 
                                </th>
                                <td>
                                    {{$prompPgan}}
                                </td>
                            </tr>
                            <tr>
                                <th>
                                     DIF. DÍAS 
                                </th>
                                <td>
                                   {{$promDifDia}} 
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
                                    PROMEDIO DE PESO POR SEXO
                                </th>
                            </tr>
                            <tr>
                                <th style="text-align:center; background-color:#9b9b9b;">
                                   
                                </th>
                                <th style="text-align:center; background-color:#9b9b9b;">
                                    DESTETE
                                </th>
                                <th style="text-align:center; background-color:#9b9b9b;">
                                   GENERAL
                                </th>
                            </tr>
                            <tr>
                                <th>
                                    MACHO
                                </th>
                                <td>
                                    {{$pesoPormMD}}
                                </td>
                                <td>
                                    {{$pesoPormM}}
                                </td>
                            </tr>
                             <tr>
                                <th>
                                   HEMBRA
                                </th>
                                <td>
                                   {{$pesoPormHD}}  
                                </td>
                                <td>
                                    {{$pesoPormH}}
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
                                    
                                </th>
                                <th style="text-align:center; background-color:#9b9b9b;">
                                    CANT
                                </th>
                            </tr>
                            @foreach($pesoreport->countBy('nomenclatura') as $key => $value)
                            <tr>
                                <th>
                                    {{$key}}
                                </th>
                                <td>
                                    {{$value}}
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
                                   CANTIDAD DE REGISTRO (S) 
                                </th>
                                <td>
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
                                <th colspan="2" style="text-align:center; background-color:#9b9b9b;">
                                   LEYENDA
                                </th>
                            </tr>
                            <tr>
                                <th  style="text-align:left;">
                                    Diferencia de Días (difdia)
                                </th>
                                <td  style="text-align:left;">
                                    Denota la cantidad de días que transcurre entre un pesaje y otro. 
                                </td>
                            </tr>
                            <tr>
                                <th  style="text-align:left;">
                                    Días (Días)
                                </th>
                                <td  style="text-align:left;">
                                    Se define como el tiempo en días que ha transcurrido entre el último registro de peso y su fecha nacimiento o registro.  
                                </td>
                            </tr>
                            <tr>
                                <th  style="text-align:left;">
                                    Ganancia de Peso (GDP)
                                </th>
                                <td  style="text-align:left;">
                                    La ganancia de peso se considera como el aumento cuantificable de la masa corporal durante un período de tiempo específico, y viene cálculado de la siguiente manera: GDP = (Peso Final - Peso Anterior) / difdia
                                </td>
                            </tr>
                            @foreach($tipologia as $item)
                            <tr>
                                <th>
                                   {{$item->nomenclatura}}
                                </th>
                                <td>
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
