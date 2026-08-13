<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Reporte Habilidad Materna</title>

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
                        
                        <img class="card-img-top logo" src="{{$logoFinca}}" alt="Logo de la Finca" width="110" height="50">
                       
                   </th>
                   <th style="text-align: left; font-size: 18px; padding-left: 13px; vertical-align: bottom; border: none; background-color: #fff;">
                      {{$finca->nombre}}
                   </th>
                   <th style="text-align: center; font-size: 20px; width:25%; border: none; background-color: #fff;">
                        
                        <img class="card-img-top logo1" src="{{$logoSistema}}" alt="SISGA" width="90" height="50">
                    
                   </th>     
            </tr> 
            <tr>
               <th style="text-align:left; font-size: 15px; padding-left: 13px; border: none; background-color: #fff;"> 
                    Reporte: Habilidad Materna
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
                    Reporte: Habilidad Materna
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
                        @if($r_orden=="main.chipt_id")
                            Nro. Chip
                        @endif 
                        @if($r_orden=="main.codmadre")
                            Código de Madre
                        @endif
                        @if($r_orden=="main.edadcal")
                            Edad
                        @endif 
                        @if($r_orden=="sgtipologias.nomenclatura")
                            Tipología
                        @endif 
                        @if($r_orden=="main.codpadre")
                            Código de Padre
                        @endif 
                        @if($r_orden=="main.pajuela")
                            Pajuela
                        @endif 
                        @if($r_orden=="main.pesodestete")
                            Peso de Destete
                        @endif 
                        @if($r_orden=="promDesteteCria")
                            Prom. Destete Cría
                        @endif 
                        @if($r_orden=="pesodestete_madre")
                            Peso Destete Madre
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
                <tbody>
                    <tr>
                        <th colspan="11" style="text-align:center; background-color: #9b9b9b;">DATOS DEL ANIMAL</th>
                        <th colspan="2" style="text-align:center; background-color: #eaeaea;">HABILIDAD MATERNA</th>
                    </tr>
                    <tr>
                        <th style="text-align:center; background-color: #eaeaea;">
                        #
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                            SERIE 
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                            CHIP
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                        CÓD MADRE
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                        CÓD PADRE
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                        CÓD PAJUELA
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                        POSIBLES PADRES
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                        EDAD (A-M) 
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                        TIPOLOGÍA ACTUAL 
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                        PESO ACTUAL (KG)
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                        PESO DESTETE  (KG)
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                        DESTETE PROM EN CRÍA 
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                        PESO DESTETE DE LA MADRE
                        </th>
                    </tr>

                    @foreach($seriesBuscadas as $item)
                        <tr>
                            <td style="text-align:center; width:3%"> 
                            {{$loop->iteration}}  
                            </td>
                            <td style="text-align:center; width:4%;"> 
                                {{$item->serie}}
                            </td>
                            <td style="text-align:center; width:5%;">
                            {{$item->chipt_id}}
                            </td>
                            <td style="text-align:center; width:4%;">
                            {{$item->codmadre}}
                            </td>
                            <td style="text-align:center; width:4%">
                                {{$item->codpadre}}    
                            </td>
                            <td style="text-align:center; width:5%">
                                {{$item->pajuela}}
                            </td>
                            <td style="text-align:center; width:8%">
                                {{$item->data}}
                            </td>
                            <td style="text-align:center; width:3%">
                                {{$item->edadcal}}
                            </td>
                            <td style="text-align:center; width:5%">
                                {{$item->nomenclatura}}
                            </td>
                            <td style="text-align:center; width:5%">
                                {{$item->pesoactual}}
                            </td>
                            <td style="text-align:center; width:5%">
                                {{$item->pesodestete}}
                            </td>
                            <td style="text-align:center; width:5%">
                                {{$item->promDesteteCria}}
                            </td>
                            <td style="text-align:center; width:5%">
                                {{$item->pesodestete_madre}}
                            </td>
                        </tr>  
                    @endforeach                                        
            </tbody>
        </table>
    </div>
   
    <br>
    <div class="row">
        <div class="col-6">
            <table>
                <thead>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            TOTAL REGISTROS
                        </th>
                        <th>
                            {{$cantregistro}}
                        </th>
                    </tr>
                   
                </thead>
            </table>
        </div>
    </div>
           
</body>
    

</html>

