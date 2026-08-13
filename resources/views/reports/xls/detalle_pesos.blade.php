<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title> Detalle de Pesos</title>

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
                        Reporte: Detalle de Pesos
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
                        Reporte: Detalle de Pesos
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
                            @if(!is_null($r_serie) )
                                Serie: {{$r_serie}} 
                            @endif 
                            @if(!is_null($r_tipo))
                                Tipología: {{$r_tipo}} 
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
                            @if($r_orden=="sgtipologias.nomenclatura")
                               Tipología
                            @endif
                            @if($r_orden=="sganims.sexo")
                               Sexo
                            @endif
                            @if($r_orden=="sganims.pesoi")
                               Peso Nacimiento
                            @endif
                            @if($r_orden=="sganims.pesodestete")
                               Peso Destete
                            @endif 
                            @if($r_orden=="sganims.pesoactual")
                               Peso Actual
                            @endif 
                            @if($r_orden=="difdia")
                                Diferencia de Días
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
    
    <div class="row">
        <div class="card-especie">
        <table class="table table-bordered">
          <thead>                  
            <tr class="title-header-table">
              <td colspan="10"style="text-align: center; background-color:#9b9b9b;"></td>
              <th colspan="9" style="text-align: center; background-color:#9b9b9b;">PESOS AJUSTADOS</th>
            </tr>
            <tr class="title-header-table">
              <th style="text-align: center; background-color:#9b9b9b;">P</th>
              <th style="text-align: center; background-color:#9b9b9b;">SERIE</th>
              <th style="text-align: center; background-color:#9b9b9b;">CÓD. MADRE</th>
              <th style="text-align: center; background-color:#9b9b9b;">TIPO</th>
              <th style="text-align: center; background-color:#9b9b9b;">SEXO</th>
              <th style="text-align: center; background-color:#9b9b9b;">PESO. NAC.</th>
              <th style="text-align: center; background-color:#9b9b9b;">PESO. DESTETE</th>
              <th style="text-align: center; background-color:#9b9b9b;">DIF. DÍA</th>
              <th style="text-align: center; background-color:#9b9b9b;">PESO ACTUAL</th>
              <th style="text-align: center; background-color:#9b9b9b;">GDP</th>
              <th style="text-align: center; background-color:#9b9b9b;">DIF. PESO</th>
              <th style="text-align: center; background-color:#9b9b9b;">Pa (205)</th>
              <th style="text-align: center; background-color:#9b9b9b;">Pa (365)</th>
              <th style="text-align: center; background-color:#9b9b9b;">Pa (540)</th>
              <th style="text-align: center; background-color:#9b9b9b;">Pa (730)</th>
              <th style="text-align: center; background-color:#9b9b9b;">C1 %</th>
              <th style="text-align: center; background-color:#9b9b9b;">C2 %</th>
              <th style="text-align: center; background-color:#9b9b9b;">C3 %</th>
              <th style="text-align: center; background-color:#9b9b9b;">C4 %</th>
            </tr>
          </thead>
          <tbody>
			@foreach($detallepesoreport as $key => $value)
			<tr>
				<td>
				   {{$loop->iteration}}                       
                </td>
				<td>
					{{$value->serie}}
				</td>
				<td>
					{{$value->codmadre}}	   
                </td>
				<td>
                  {{$value->nomenclatura}}
                </td>
                
                <td>
                   {!!$value->sexo==0? "H":"M" !!}
                </td>
                <td>
                  {{$value->pesoi}}
                </td>
                <td>
                  {{$value->pesodestete}}
                </td>
                <td>
                  {{$value->difdia}}
                </td>
                <td>
                  {{$value->pesoactual}}
                </td>
                 <td>
                  {{round($value->gananciadepeso,3)}}
                </td>
           </tr>
                @foreach($value->sgajusts as $item)
                    <tr>
                        <td>
                          {{$item->difpeso}}
                        </td>
                        <td>
                          {{$item->pa1}}
                        </td>
                        <td>
                          {{$item->pa2}}
                        </td>
                        <td>
                          {{$item->pa3}}
                        </td>
                        <td>
                          {{$item->pa4}}
                        </td>
                        <td>
                          {{$item->c1}}
                        </td>
                        <td>
                          {{$item->c2}}
                        </td>
                        <td>
                          {{$item->c3}}
                        </td>
                        <td>
                          {{$item->c4}}
                        </td>
                    </tr>
			    @endforeach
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
                        <th colspan="2" style="text-align: center; background-color:#9b9b9b;">
                            RESUMEN
                        </th>
                    </tr>

                    <tr>
                        <th  style="text-align: center; background-color:#9b9b9b;">
                            TIPO
                        </th>
                        <th style="text-align: center; background-color:#9b9b9b;">
                            CANT
                        </th>
                    </tr>
                    @foreach($detallepesoreport->countBy('nomenclatura') as $key => $value)
                        <tr>
                            <th>
                                {{$key}}
                            </th>
                            <th>
                                {{$value}}
                            </th>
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
                        <th colspan="2" style="text-align: center; background-color:#9b9b9b;">
                            PROMEDIOS
                        </th>
                    </tr>

                    <tr>
                        <th style="text-align: left;">
                            PESO DESTETE
                        </th>
                        <td>
                            {{$promDestete}}
                        </td>
                    </tr>
                    <tr>
                        <th style="text-align: left;">
                            DIF. DIAS
                        </th>
                        <td>
                            {{$promDif}}
                        </td>
                    </tr>
                    <tr>
                        <th style="text-align: left;">
                           PESO ACTUAL
                        </th>
                        <td>
                           {{$promPesoAct}}
                        </td>
                    </tr>
                    <tr>
                        <th style="text-align: left;">
                           GDP
                        </th>
                        <td>
                            {{$promGDP}}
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
                        <th style="text-align: center; background-color:#9b9b9b;">
                            CANTIDAD DE REGISTROS
                        </th>
                        <th>
                            {{$cantregistro}}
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
                        <th colspan="2" style="text-align: center; background-color:#9b9b9b;">
                            LEYENDA
                        </th>
                    </tr>
                    <tr>
                        <th style="text-align: center; background-color:#9b9b9b;">
                            TIPOLOGÍA
                        </th>
                        <th style="text-align: center; background-color:#9b9b9b;">
                            CANTIDAD
                        </th>
                        
                    </tr>
                    @foreach($tipologia as $value)
                    <tr>
                        <th>
                            {{$value->nomenclatura}}
                        </th>
                        <th>
                            {{$value->nombre_tipologia}}
                        </th>
                        
                    </tr>
                    @endforeach
                    
                </tbody>
            </table>
        </div>
    </div>
        
    </body>
</html>
