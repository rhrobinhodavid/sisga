<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Gestación No Culminada</title>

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
                        Reporte: Gestación No Culminada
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
                        Reporte: Gestación No Culminada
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
                             @if(!is_null($r_razon))
                                Razón: {{$r_razon}} 
                            @endif 
                            
                            @if(!is_null($r_fpncdesde))
                               Fecha de Registro de Preñez Desde: {{\Carbon\Carbon::parse($r_fpncdesde )->format('d-m-Y')}} 
                            @endif 
                            @if(!is_null($r_fpnchasta))
                                Hasta {{\Carbon\Carbon::parse($r_fpnchasta )->format('d-m-Y')}} 
                            @endif 

                            @if(!is_null($r_fepdesde))
                               Fecha Estimada Preñez Desde: {{\Carbon\Carbon::parse($r_fepdesde )->format('d-m-Y')}} 
                            @endif 
                            @if(!is_null($r_fephasta))
                                Hasta {{\Carbon\Carbon::parse($r_fephasta )->format('d-m-Y')}} 
                            @endif 

                            @if(!is_null($r_fapdesde))
                               Fecha Aproximada de Parto Desde: {{\Carbon\Carbon::parse($r_fapdesde )->format('d-m-Y')}} 
                            @endif 
                            @if(!is_null($r_fapdesde))
                                Hasta {{\Carbon\Carbon::parse($r_faphasta )->format('d-m-Y')}} 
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

                        @if($r_orden=="sgprenhez_historicos.fepre")
                            Fecha de Preñez
                        @endif  
                        
                        @if($r_orden=="sgprenhez_historicos.razon")
                            Tipo de Registro
                        @endif  

                        @if($r_orden=="sgprenhez_historicos.fechculm")
                            Fecha de Registro
                        @endif

                        @if($r_orden=="sgprenhez_historicos.fecap")
                            Fecha Aproximada de Preñez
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
                        F. ESTIMADA PREÑEZ
                        </th>
                        <th style="text-align: center; background-color: #9b9b9b;">
                        TIPO REGISTRO
                        </th>
                        <th style="text-align: center; background-color: #9b9b9b;">
                        F. REGISTRO
                        </th>
                        <th style="text-align: center; background-color: #9b9b9b;">
                        TIEMPO DE PREÑEZ (Días)
                        </th>
                        <th style="text-align: center; background-color: #9b9b9b;">
                        F. APROX PARTO
                        </th>
                        <th style="text-align: center; background-color: #9b9b9b;">
                        TEMP
                        </th>
                        <th style="text-align: center; background-color: #9b9b9b;">
                        CAUSA
                        </th>
                        <th style="text-align: center; background-color: #9b9b9b;">
                        OBSERVACIÓN
                        </th>
                    </tr>
                @foreach($partosnc as $value)
                   <tr>
                        <td>
                            {{$loop->iteration}}
                        </td>
                        <td style="text-align:center; font-size: 12px;"> 
                            <strong>{{$value->serie}}</strong>  
                        </td>
                        <td style="text-align:center; font-size: 12px;"> 
                            {{$value->chipt_id}}  
                        </td>
                         <td style="text-align:center; font-size: 12px;"> 
                            @if(!is_null($value->fepre))
                                {{\Carbon\Carbon::parse($value->fepre)->format('d-m-Y')}}
                            @endif
                        </td>
                         <td style="text-align:center; font-size: 12px;"> 
                            {{$value->razon}}
                        </td>
                        <td style="text-align:center; font-size: 12px;"> 
                            @if($value->razon=="AB")
                                @foreach($value->sgabors as $item)
                                    @if(!is_null($item->fecr) && ($item->fecr==$value->fechculm))
                                        {{\Carbon\Carbon::parse($item->fecr)->format('d-m-Y')}}
                                    @endif
                                @endforeach
                            @endif 
                            @if($value->razon=="NC" || $value->razon=="RE" )
                                @foreach($value->sgpartosncs as $item)
                                    @if(!is_null($item->fecregistro) && ($item->fecregistro==$value->fechculm) )
                                        {{\Carbon\Carbon::parse($item->fecregistro)->format('d-m-Y')}}
                                    @endif
                                @endforeach
                            @endif    
                        </td>
                       
                        <td style="text-align:center; font-size: 12px;"> 
                            @if($value->razon=="AB")
                                @foreach($value->sgabors as $item)
                                   @if(!is_null($item->fecr) && ($item->fecr==$value->fechculm))
                                    {{$item->diap}}
                                   @endif
                                @endforeach
                            @endif 
                            @if($value->razon=="NC" || $value->razon=="RE")
                                @foreach($value->sgpartosncs as $item)
                                    @if(!is_null($item->fecregistro) && ($item->fecregistro==$value->fechculm) )
                                        {{$item->diaprenez}}
                                    @endif
                                   @endforeach
                            @endif  
                        </td>
                        <td style="text-align:center; font-size: 12px;"> 
                            @if(!is_null($value->fecap))
                                {{\Carbon\Carbon::parse($value->fecap)->format('d-m-Y')}}
                            @endif
                        </td>
                        <td style="text-align:center; font-size: 12px;"> 
                            @if($value->estemporada)
                                Si
                            @else
                                No    
                            @endif
                        </td>
                       
                        <td style="text-align:center; font-size: 12px;"> 
                            @if($value->razon=="AB")
                                @foreach($value->sgabors as $item)
                                    @if(!is_null($item->fecr) && ($item->fecr==$value->fechculm))
                                        {{$item->causa}}
                                    @endif    
                                @endforeach
                            @endif 
                            @if($value->razon=="NC" || $value->razon=="RE")
                                @foreach($value->sgpartosncs as $item)
                                    @if(!is_null($item->fecregistro) && ($item->fecregistro==$value->fechculm) )
                                        {{$item->causa}}
                                    @endif    
                                @endforeach
                            @endif  
                        </td>
                        <td style="text-align:center; font-size: 12px;"> 
                            @if($value->razon=="AB")
                                @foreach($value->sgabors as $item)
                                    @if(!is_null($item->fecr) && ($item->fecr==$value->fechculm))
                                        {{$item->obser}}
                                    @endif    
                                @endforeach
                            @endif 
                            @if($value->razon=="NC" || $value->razon=="RE")
                                @foreach($value->sgpartosncs as $item)
                                    @if(!is_null($item->fecregistro) && ($item->fecregistro==$value->fechculm) )
                                        {{$item->obser}}
                                    @endif    
                                @endforeach
                            @endif  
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
                        <th style="text-align: center; background-color: #9b9b9b;">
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
                        <th style="text-align: center; background-color: #9b9b9b;">
                            TOTAL ANIMALES
                        </th>
                        <td >
                            {{$cantregistro}}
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
                        <th style="text-align: center; background-color: #9b9b9b;">
                           LEYENDA
                        </th>
                    </tr>
                    <tr>
                        <td  style="text-align: left;">
                            AB: Obedece a la abreviatura de Aborto e identifica que la preñez no culminó por aborto. 
                        </td>
                    </tr>
                    <tr>
                        <td  style="text-align: left;">
                            NC: Identifica que la prenez ha sido registrada como una preñez que no fue culminada, NC, abreviatura de Preñez No Culminada. 
                        </td>
                    </tr>
                    <tr>
                        <td  style="text-align: left;">
                            RE: Identifica que la gestación no ha sido llevada a término  o que no fue culminada por una Reabsorción Embreonaria. 
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    </body>
</html>
