<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SISGA | Reporte Personalizado</title>
  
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
                            <!--<img class="card-img-top logo" src="{{asset($finca->url_logo) }}">-->
                          
                                <img class="card-img-top logo" src="{{URL::asset($logoFinca) }}">
                           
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
                         @if(is_null($reportModel))
                            Reporte: {{$titulo}}
                        @else
                            Reporte: {{$reportModel->titulo}}
                        @endif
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
                        @if(is_null($reportModel))
                            Reporte: Personalizado 
                        @else
                            Reporte: {{$reportModel->titulo}}
                        @endif
                    </th>
                    <th style="text-align:center; font-weight: 600; border: none;"> 
                        SISGA
                    </th>  
                </tr>
                @endif
                
                <tr>
                    <th style="text-align:left; border: none;">
                        <!--Reporte Filtrado por:--> 
                    </th>
                    <th style="text-align:left; border: none;">
                       
                    </th>
                    <th style="text-align:center; padding-left: 5px; border: none;"> 
                       Fecha de Reporte: {{\Carbon\Carbon::parse($fechadereporte)->format('d-m-Y, h:m:s')}}
                    </th>
                </tr>
                <tr>
                    <th style="text-align:left; border: none;">
                        <!--Ordenado por:--> 
                    </th>
                    <th colspan="2" style="text-align:left; border: none;">
                         
                    </th>
                </tr>
              
            </thead>
         
        </table>        
    </div>
    <!--/END. CABECERA DEL REPORTE -->

    <div>
      <div class="row">
        <div class="col">
            <table class="table table-bordered">
   
                @if(is_null($viewTipo))
                    <tr>
                        <td style="text-align:center; background-color: #9b9b9b;">
                            #
                        </td>
                        @foreach($arrHeader as $header)
                            <th style="background-color: #9b9b9b;">
                                {{$header}}
                            </th>
                        @endforeach
                    </tr>

                    @foreach($sganimsTabla as $value)
                        <tr>
                            <td style="text-align:center;">
                                 {{$loop->iteration}}
                            </td>
                            @foreach($soloColumna as $item)
                                @if($item=="destetado")
                                    <td style="text-align:center;">
                                        @if($value->$item==0)
                                            No
                                        @endif
                                        @if($value->$item==1)
                                            Si
                                        @endif
                                    </td>
                                @elseif($item=="estemporada")
                                    <td style="text-align:center;">
                                        @if($value->$item==0)
                                            No
                                        @endif
                                        @if($value->$item==1)
                                            Si
                                        @endif
                                    </td>
                                    
                                @elseif($item=="sexo")
                                    <td style="text-align:center;">
                                        @if($value->$item==0)
                                            H
                                        @endif
                                        @if($value->$item==1)
                                            M
                                        @endif
                                    </td>
                                @elseif($item=="sexada")
                                    <td style="text-align:center;">
                                        @if($value->$item==0)
                                            No
                                        @endif
                                        @if($value->$item==1)
                                            Si
                                        @endif
                                    </td>
                                @elseif($item=="sexoc1")
                                    <td style="text-align:center;">
                                        @if($value->$item==0)
                                            H
                                        @endif
                                        @if($value->$item==1)
                                            M
                                        @endif
                                    </td>   
                                @elseif($item=="sexo1")
                                    <td style="text-align:center;">
                                        @if($value->$item==0)
                                            H
                                        @endif
                                        @if($value->$item==1)
                                            M
                                        @endif
                                    </td>       
                                 @elseif($item=="paso")
                                    <td style="text-align:center;">
                                        @if($value->$item==0)
                                            No
                                        @endif
                                        @if($value->$item==1)
                                            Sí
                                        @endif
                                    </td>       
                                @else
                                <td style="text-align:center;">
                                {{$value->$item}}
                             
                                </td>
                                @endif
                            @endforeach
                        </tr>
                    @endforeach  
                @else
            
                    <tr>
                        <th style="text-align:center; background-color: #9B9B9B;">
                            #
                        </th>
                        <!--Cabeceras Tabla Sganims -->
                @if(count($cabecerasViewTP)>0)
                    @foreach($cabecerasViewTP as $valor)
                        <th style="text-align:center; background-color: #9B9B9B;">
                            {{$valor}}
                        </th>
                    @endforeach
                @endif

                <!--Cabeceras Tabla Trans -->
                @if(count($cabecerasViewTrans)>0)

                    @if($viewTipo=="take_2")
                        @for ($i = 0; $i < 2; $i++)
                            @foreach($cabecerasViewTrans as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @else background-color: #9B9B9B;" @endif >
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @elseif($viewTipo=="take_3")
                        @for ($i = 0; $i < 3; $i++)
                            @foreach($cabecerasViewTrans as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @elseif($i==1)background-color: #9B9B9B;" @else background-color: #E1E1E1;" @endif>
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @else
                        @foreach($cabecerasViewTrans as $valor)
                            <th style="text-align:center; background-color: #9B9B9B;">
                                {{$valor}}
                            </th>
                        @endforeach
                    @endif

                @endif

                <!--Cabeceras Tabla Salida -->
                @if(count($cabecerasViewSalida)>0)
                    
                    @if($viewTipo=="take_2")
                        @for ($i = 0; $i < 2; $i++)
                            @foreach($cabecerasViewSalida as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @else background-color: #9B9B9B;" @endif >
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @elseif($viewTipo=="take_3")
                        @for ($i = 0; $i < 3; $i++)
                            @foreach($cabecerasViewSalida as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @elseif($i==1)background-color: #9B9B9B;" @else background-color: #E1E1E1;" @endif>
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @else
                        @foreach($cabecerasViewSalida as $valor)
                            <th style="text-align:center; background-color: #9B9B9B;">
                                {{$valor}}
                            </th>
                        @endforeach
                    @endif

                @endif

                <!--Cabeceras Tabla Pesos -->
                @if(count($cabecerasViewPesos)>0)
                    @if($viewTipo=="take_2")
                        @for ($i = 0; $i < 2; $i++)
                            @foreach($cabecerasViewPesos as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @else background-color: #9B9B9B;" @endif >
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @elseif($viewTipo=="take_3")
                        @for ($i = 0; $i < 3; $i++)
                            @foreach($cabecerasViewPesos as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @elseif($i==1)background-color: #9B9B9B;" @else background-color: #E1E1E1;" @endif>
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @else
                        @foreach($cabecerasViewPesos as $valor)
                            <th style="text-align:center; background-color: #9B9B9B;">
                                {{$valor}}
                            </th>
                        @endforeach
                    @endif
                @endif

                <!--Cabeceras Tabla pajuela -->
                @if(count($cabecerasViewPaju)>0)
                    
                    @if($viewTipo=="take_2")
                        @for ($i = 0; $i < 2; $i++)
                            @foreach($cabecerasViewPaju as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @else background-color: #9B9B9B;" @endif >
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @elseif($viewTipo=="take_3")
                        @for ($i = 0; $i < 3; $i++)
                            @foreach($cabecerasViewPaju as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @elseif($i==1)background-color: #9B9B9B;" @else background-color: #E1E1E1;" @endif>
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @else
                        @foreach($cabecerasViewPaju as $valor)
                            <th style="text-align:center; background-color: #9B9B9B;">
                                {{$valor}}
                            </th>
                        @endforeach
                    @endif

                @endif

                <!--Cabeceras Tabla EntradaPaju -->
                @if(count($cabecerasViewEntrPaju)>0)
                    
                    @if($viewTipo=="take_2")
                        @for ($i = 0; $i < 2; $i++)
                            @foreach($cabecerasViewEntrPaju as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @else background-color: #9B9B9B;" @endif >
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @elseif($viewTipo=="take_3")
                        @for ($i = 0; $i < 3; $i++)
                            @foreach($cabecerasViewEntrPaju as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @elseif($i==1)background-color: #9B9B9B;" @else background-color: #E1E1E1;" @endif>
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @else
                        @foreach($cabecerasViewEntrPaju as $valor)
                            <th style="text-align:center; background-color: #9B9B9B;">
                                {{$valor}}
                            </th>
                        @endforeach
                    @endif

                @endif

                <!--Cabeceras Tabla SalidaPaju -->
                @if(count($cabecerasViewSaliPaju)>0)
                    
                    @if($viewTipo=="take_2")
                        @for ($i = 0; $i < 2; $i++)
                            @foreach($cabecerasViewSaliPaju as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @else background-color: #9B9B9B;" @endif >
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @elseif($viewTipo=="take_3")
                        @for ($i = 0; $i < 3; $i++)
                            @foreach($cabecerasViewSaliPaju as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @elseif($i==1)background-color: #9B9B9B;" @else background-color: #E1E1E1;" @endif>
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @else
                        @foreach($cabecerasViewSaliPaju as $valor)
                            <th style="text-align:center; background-color: #9B9B9B;">
                                {{$valor}}
                            </th>
                        @endforeach
                    @endif

                @endif

                <!--Cabeceras Tabla TrasladoPajuela -->
                @if(count($cabecerasViewTrasPaju)>0)
                   
                    @if($viewTipo=="take_2")
                        @for ($i = 0; $i < 2; $i++)
                            @foreach($cabecerasViewTrasPaju as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @else background-color: #9B9B9B;" @endif >
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @elseif($viewTipo=="take_3")
                        @for ($i = 0; $i < 3; $i++)
                            @foreach($cabecerasViewTrasPaju as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @elseif($i==1)background-color: #9B9B9B;" @else background-color: #E1E1E1;" @endif>
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @else
                        @foreach($cabecerasViewTrasPaju as $valor)
                            <th style="text-align:center; background-color: #9B9B9B;">
                                {{$valor}}
                            </th>
                        @endforeach
                    @endif

                @endif

             
            <!-- Datos Reproductivos -->

                <!--Cabeceras Tabla Palpacion -->
                @if(count($cabecerasViewPalpa)>0)
                    
                    @if($viewTipo=="take_2")
                        @for ($i = 0; $i < 2; $i++)
                            @foreach($cabecerasViewPalpa as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @else background-color: #9B9B9B;" @endif >
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @elseif($viewTipo=="take_3")
                        @for ($i = 0; $i < 3; $i++)
                            @foreach($cabecerasViewPalpa as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @elseif($i==1)background-color: #9B9B9B;" @else background-color: #E1E1E1;" @endif>
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @else
                        @foreach($cabecerasViewPalpa as $valor)
                            <th style="text-align:center; background-color: #9B9B9B;">
                                {{$valor}}
                            </th>
                        @endforeach
                    @endif

                @endif

                <!--Cabeceras Tabla Celos -->
                @if(count($cabecerasViewCelos)>0)

                    @if($viewTipo=="take_2")
                        @for ($i = 0; $i < 2; $i++)
                            @foreach($cabecerasViewCelos as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @else background-color: #9B9B9B;" @endif >
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @elseif($viewTipo=="take_3")
                        @for ($i = 0; $i < 3; $i++)
                            @foreach($cabecerasViewCelos as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @elseif($i==1)background-color: #9B9B9B;" @else background-color: #E1E1E1;" @endif>
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @else
                        @foreach($cabecerasViewCelos as $valor)
                            <th style="text-align:center; background-color: #9B9B9B;">
                                {{$valor}}
                            </th>
                        @endforeach
                    @endif

                @endif

                <!--Cabeceras Tabla Servicios -->
                @if(count($cabecerasViewServ)>0)
                    
                    @if($viewTipo=="take_2")
                        @for ($i = 0; $i < 2; $i++)
                            @foreach($cabecerasViewServ as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @else background-color: #9B9B9B;" @endif >
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @elseif($viewTipo=="take_3")
                        @for ($i = 0; $i < 3; $i++)
                            @foreach($cabecerasViewServ as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @elseif($i==1)background-color: #9B9B9B;" @else background-color: #E1E1E1;" @endif>
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @else
                        @foreach($cabecerasViewServ as $valor)
                            <th style="text-align:center; background-color: #9B9B9B;">
                                {{$valor}}
                            </th>
                        @endforeach
                    @endif

                @endif

                <!--Cabeceras Tabla Prenez -->
                @if(count($cabecerasViewPrenez)>0)
                    
                    @if($viewTipo=="take_2")
                        @for ($i = 0; $i < 2; $i++)
                            @foreach($cabecerasViewPrenez as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @else background-color: #9B9B9B;" @endif >
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @elseif($viewTipo=="take_3")
                        @for ($i = 0; $i < 3; $i++)
                            @foreach($cabecerasViewPrenez as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @elseif($i==1)background-color: #9B9B9B;" @else background-color: #E1E1E1;" @endif>
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @else
                        @foreach($cabecerasViewPrenez as $valor)
                            <th style="text-align:center; background-color: #9B9B9B;">
                                {{$valor}}
                            </th>
                        @endforeach
                    @endif

                @endif

                <!--Cabeceras Tabla Parto -->
                @if(count($cabecerasViewParto)>0)
                   
                    @if($viewTipo=="take_2")
                        @for ($i = 0; $i < 2; $i++)
                            @foreach($cabecerasViewParto as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @else background-color: #9B9B9B;" @endif >
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @elseif($viewTipo=="take_3")
                        @for ($i = 0; $i < 3; $i++)
                            @foreach($cabecerasViewParto as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @elseif($i==1)background-color: #9B9B9B;" @else background-color: #E1E1E1;" @endif>
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @else
                        @foreach($cabecerasViewParto as $valor)
                            <th style="text-align:center; background-color: #9B9B9B;">
                                {{$valor}}
                            </th>
                        @endforeach
                    @endif

                @endif

                <!--Cabeceras Tabla Aborto -->
                @if(count($cabecerasViewAborto)>0)
                   
                    @if($viewTipo=="take_2")
                        @for ($i = 0; $i < 2; $i++)
                            @foreach($cabecerasViewAborto as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @else background-color: #9B9B9B;" @endif >
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @elseif($viewTipo=="take_3")
                        @for ($i = 0; $i < 3; $i++)
                            @foreach($cabecerasViewAborto as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @elseif($i==1)background-color: #9B9B9B;" @else background-color: #E1E1E1;" @endif>
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @else
                        @foreach($cabecerasViewAborto as $valor)
                            <th style="text-align:center; background-color: #9B9B9B;">
                                {{$valor}}
                            </th>
                        @endforeach
                    @endif

                @endif

                <!--Cabeceras Tabla Gestacion NC -->
                @if(count($cabecerasViewGestaNC)>0)
                   
                    @if($viewTipo=="take_2")
                        @for ($i = 0; $i < 2; $i++)
                            @foreach($cabecerasViewGestaNC as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @else background-color: #9B9B9B;" @endif >
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @elseif($viewTipo=="take_3")
                        @for ($i = 0; $i < 3; $i++)
                            @foreach($cabecerasViewGestaNC as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @elseif($i==1)background-color: #9B9B9B;" @else background-color: #E1E1E1;" @endif>
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @else
                        @foreach($cabecerasViewGestaNC as $valor)
                            <th style="text-align:center; background-color: #9B9B9B;">
                                {{$valor}}
                            </th>
                        @endforeach
                    @endif

                @endif

                <!--Cabeceras Tabla Monta -->
                @if(count($cabecerasViewMonta)>0)
                   
                    @if($viewTipo=="take_2")
                        @for ($i = 0; $i < 2; $i++)
                            @foreach($cabecerasViewMonta as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @else background-color: #9B9B9B;" @endif >
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @elseif($viewTipo=="take_3")
                        @for ($i = 0; $i < 3; $i++)
                            @foreach($cabecerasViewMonta as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @elseif($i==1)background-color: #9B9B9B;" @else background-color: #E1E1E1;" @endif>
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @else
                        @foreach($cabecerasViewMonta as $valor)
                            <th style="text-align:center; background-color: #9B9B9B;">
                                {{$valor}}
                            </th>
                        @endforeach
                    @endif

                @endif

                <!--Cabeceras Tabla TC -->
                @if(count($cabecerasViewTC)>0)
                    
                    @if($viewTipo=="take_2")
                        @for ($i = 0; $i < 2; $i++)
                            @foreach($cabecerasViewTC as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @else background-color: #9B9B9B;" @endif >
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @elseif($viewTipo=="take_3")
                        @for ($i = 0; $i < 3; $i++)
                            @foreach($cabecerasViewTC as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @elseif($i==1)background-color: #9B9B9B;" @else background-color: #E1E1E1;" @endif>
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @else
                        @foreach($cabecerasViewTC as $valor)
                            <th style="text-align:center; background-color: #9B9B9B;">
                                {{$valor}}
                            </th>
                        @endforeach
                    @endif

                @endif

                <!--Cabeceras Tabla Produccion -->
                @if(count($cabecerasViewSgLeca)>0)
                    
                    @if($viewTipo=="take_2")
                        @for ($i = 0; $i < 2; $i++)
                            @foreach($cabecerasViewSgLeca as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @else background-color: #9B9B9B;" @endif >
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @elseif($viewTipo=="take_3")
                        @for ($i = 0; $i < 3; $i++)
                            @foreach($cabecerasViewSgLeca as $valor)
                                <th style="text-align:center; @if($i==0) background-color: #E1E1E1;" @elseif($i==1)background-color: #9B9B9B;" @else background-color: #E1E1E1;" @endif>
                                    {{$valor}}
                                </th>
                            @endforeach
                        @endfor
                    @else
                        @foreach($cabecerasViewSgLeca as $valor)
                            <th style="text-align:center; background-color: #9B9B9B;">
                                {{$valor}}
                            </th>
                        @endforeach
                    @endif

                @endif

                    </tr> 

                        @if(isset($tablaPrincipal))
                          
                            @foreach($tablaPrincipal as $reg)
                            {{-- La celda de iteración y las columnas de $tablaPrincipal --}}
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                @foreach($columnaViewTP as $columna)
                                    
                                    @if($columna=="sexo")
                                        <td>
                                            @if($reg->$columna==0)
                                                H
                                            @endif
                                            @if($reg->$columna==1)
                                                M
                                            @endif  
                                        </td>
                                    @else
                                        <td>{{ $reg->$columna }}</td>
                                    @endif
                                    
                                @endforeach

                                @if(count($cabecerasViewTrans)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos Trasferencia --}}
                                    
                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                    
                                        $transferenciaRelacionados = $tablaTransf->where('id_serie', $reg->id_serie)->take(2);
                                        $contadorTransf = 0;
                                    ?>
                                     
                                    
                                    <!--selectColumnTrans-->
                                    @foreach($transferenciaRelacionados as $item)
                                        
                                        @foreach($columnsTablaTrans as $columna)
                                            <td>{{ $item->$columna }}</td>
                                        @endforeach
                                        <?php $contadorTransf++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 transferencia, y cada transferencia tiene N columnas
                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $t = 1;
                                        else{
                                            $t = 2;
                                        }    

                                        $numColumnasTransf = count($selectColumnTrans);
                                        $maxTransf = $t;    // Queremos mostrar 2 servicios
                                        $celdasEsperadas    = $maxTransf * $numColumnasTransf;
                                        $celdasActuales     = $contadorTransf * $numColumnasTransf;
                                        $celdasFaltantes    = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor

                                @endif
                                {{-- fin Transferencia--}}


                                @if(count($cabecerasViewSalida)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos sghsalidas --}}

                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $salidasRelacionadas = $tablaSalida->where('id_serie', $reg->id_serie)->take(2);
                                        $contadorSalida = 0;
                                    ?>

                                    @foreach($salidasRelacionadas as $item)
                                        @foreach($columnsTablaSalida as $columna)
                                            <td>{{ $item->$columna }}</td>
                                        @endforeach
                                        <?php $contadorSalida++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 transferencia, y cada transferencia tiene N columnas
                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $sal = 1;
                                        else{
                                            $sal = 2;
                                        }

                                        $numColumnasSalidas = count($selectColumnSalida);
                                        $maxSalidas = $sal; // Queremos mostrar 2 servicios
                                        $celdasEsperadas    = $maxSalidas * $numColumnasSalidas;
                                        $celdasActuales     = $contadorSalida * $numColumnasSalidas;
                                        $celdasFaltantes    = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor

                                @endif
                                {{-- fin sghsalidas--}}


                                @if(count($cabecerasViewPesos)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos sgPesos --}}

                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $pesosRelacionadas = $tablaPesos->where('id_serie', $reg->id_serie)->take(2);
                                        $contadorPesos = 0;
                                    ?>

                                    @foreach($pesosRelacionadas as $item)
                                        @foreach($columnsTablaPesos as $columna)
                                           
                                            @if($columna=="destetado")
                                                <td>
                                                    @if($item->$columna==0)
                                                        No
                                                    @endif
                                                    @if($item->$columna==1)
                                                        Sí
                                                    @endif  
                                                </td>
                                            @else
                                                <td>{{ $item->$columna }}</td>
                                            @endif

                                        @endforeach
                                        <?php $contadorPesos++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 transferencia, y cada transferencia tiene N columnas

                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $ps = 1;
                                        else{
                                            $ps = 2;
                                        }

                                        $numColumnasPesos = count($selectColumnPesos);
                                        $maxPesos = $ps; // Queremos mostrar 2 servicios
                                        $celdasEsperadas    = $maxPesos * $numColumnasPesos;
                                        $celdasActuales     = $contadorPesos * $numColumnasPesos;
                                        $celdasFaltantes    = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor

                                @endif
                                {{-- fin sgPesos--}}

                              
                                @if(count($cabecerasViewPaju)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos sgPajuelas --}}

                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $pajuelaRelacionadas = $tablaPajuela->where('serie', $reg->pajuela)->take(2);
                                        $contadorPajuelas = 0;
                                    ?>

                                    @foreach($pajuelaRelacionadas as $item)
                                        @foreach($columnsTablaPajuela as $columna)
                                            @if($columna=="sexada")
                                                <td>
                                                    @if($item->$columna==0)
                                                        No
                                                    @endif
                                                    @if($item->$columna==1)
                                                        Sí
                                                    @endif  
                                                </td>
                                            @else
                                                <td>{{ $item->$columna }}</td>
                                            @endif
                                        @endforeach
                                        <?php $contadorPajuelas++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 transferencia, y cada transferencia tiene N columnas
                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $paj = 1;
                                        else{
                                            $paj = 2;
                                        }

                                        $numColumnasPajuelas = count($selectColumnPaju);
                                        $maxPajuela = $paj; // Queremos mostrar 2 servicios
                                        $celdasEsperadas    = $maxPajuela * $numColumnasPajuelas;
                                        $celdasActuales     = $contadorPajuelas * $numColumnasPajuelas;
                                        $celdasFaltantes    = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor

                                @endif
                                {{-- fin sgPaju--}}

                                @if(count($cabecerasViewEntrPaju)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos Entrada --}}

                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $entradaRelacionados = $tablaEntPaju->where('serie', $reg->pajuela)->take(2);
                                        $contadorEntPaju = 0;
                                    ?>

                                    @foreach($entradaRelacionados as $item)
                                        @foreach($columnsTablaEntradaPajuela as $columna)
                                            <td>{{ $item->$columna }}</td>
                                        @endforeach
                                        <?php $contadorEntPaju++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 transferencia, y cada transferencia tiene N columnas
                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $entPa = 1;
                                        else{
                                            $entPa = 2;
                                        }

                                        $numColumnasEntPaju = count($selectColumnEntradaPaju);
                                        $maxEntPaju = $entPa; // Queremos mostrar 2 servicios
                                        $celdasEsperadas    = $maxEntPaju * $numColumnasEntPaju;
                                        $celdasActuales     = $contadorEntPaju * $numColumnasEntPaju;
                                        $celdasFaltantes    = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor

                                @endif
                                {{-- fin Entrada Pajuela--}}


                                @if(count($cabecerasViewSaliPaju)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos Entrada --}}

                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $salidaRelacionados = $tablaSalPaju->where('serie', $reg->pajuela)->take(2);
                                        $contadorSalPaju = 0;
                                    ?>

                                    @foreach($salidaRelacionados as $item)
                                        @foreach($columnsTablaSalidaPajuela as $columna)
                                            <td>{{ $item->$columna }}</td>
                                        @endforeach
                                        <?php $contadorSalPaju++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 transferencia, y cada transferencia tiene N columnas
                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $salPa = 1;
                                        else{
                                            $salPa = 2;
                                        }

                                        $numColumnasSalPaju = count($selectColumnSalidaPaju);
                                        $maxSalPaju = $salPa; // Queremos mostrar 2 servicios
                                        $celdasEsperadas    = $maxSalPaju * $numColumnasSalPaju;
                                        $celdasActuales     = $contadorSalPaju * $numColumnasSalPaju;
                                        $celdasFaltantes    = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor

                                @endif
                                {{-- fin Salida Pajuela--}}


                                @if(count($cabecerasViewTrasPaju)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos Entrada --}}

                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $trasladoPajRelacionados = $tablaTraslPaju->where('serie', $reg->pajuela)->take(2);
                                        $contadorTrasPaju = 0;
                                    ?>

                                    @foreach($trasladoPajRelacionados as $item)
                                        @foreach($columnsTablaTraslPajuela as $columna)
                                            <td>{{ $item->$columna }}</td>
                                        @endforeach
                                        <?php $contadorTrasPaju++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 transferencia, y cada transferencia tiene N columnas
                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $traslPa = 1;
                                        else{
                                            $traslPa = 2;
                                        }

                                        $numColumnasTrasPaju = count($selectColumnTraslPaju);
                                        $maxTrasPaju = $traslPa; // Queremos mostrar 2 servicios
                                        $celdasEsperadas    = $maxTrasPaju * $numColumnasTrasPaju;
                                        $celdasActuales     = $contadorTrasPaju * $numColumnasTrasPaju;
                                        $celdasFaltantes    = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor

                                @endif
                                {{-- fin Traslado Pajuela--}}

                                <!--Datos Reproductivos -->
                                @if(count($cabecerasViewPalpa)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos sgPajuelas --}}

                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $palpacionesRelacionadas = $tablaPalps->where('id_serie', $reg->id_serie)->take(2);
                                        $contadorPalpa = 0;
                                    ?>

                                    @foreach($palpacionesRelacionadas as $item)
                                        @foreach($columnsTablaPalps as $columna)
                                            <td>{{ $item->$columna }}</td>
                                        @endforeach
                                        <?php $contadorPalpa++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 transferencia, y cada transferencia tiene N columnas

                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $palp = 1;
                                        else{
                                            $palp = 2;
                                        }

                                        $numColumnasPalpa = count($selectColumnPalps);
                                        $maxPalpa = $palp; // Queremos mostrar 2 servicios
                                        $celdasEsperadas    = $maxPalpa * $numColumnasPalpa;
                                        $celdasActuales     = $contadorPalpa * $numColumnasPalpa;
                                        $celdasFaltantes    = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor

                                @endif
                                {{-- fin sgPalpa--}}


                                @if(count($cabecerasViewCelos)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos sgCelos --}}

                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $celosRelacionadas = $tablaCelos->where('id_serie', $reg->id_serie)->take(2);
                                        $contadorCelos = 0;
                                    ?>

                                    @foreach($celosRelacionadas as $item)
                                        @foreach($columnsTablaCelos as $columna)
                                            <td>{{ $item->$columna }}</td>
                                        @endforeach
                                        <?php $contadorCelos++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 transferencia, y cada transferencia tiene N columnas

                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $cel = 1;
                                        else{
                                            $cel = 2;
                                        }

                                        $numColumnasCelos = count($selectColumnCelos);
                                        $maxCelos = $cel; // Queremos mostrar 2 servicios
                                        $celdasEsperadas    = $maxCelos * $numColumnasCelos;
                                        $celdasActuales     = $contadorCelos * $numColumnasCelos;
                                        $celdasFaltantes    = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor

                                @endif
                                {{-- fin sgCelos--}}


                                @if(count($cabecerasViewServ)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos servicios --}}
                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $serviciosRelacionados = $tablaServs->where('id_serie', $reg->id_serie)->take(2);
                                        $contadorServicios = 0;
                                    ?>

                                    @foreach($serviciosRelacionados as $item)
                                        @foreach($columnsTablaServs as $columna)
                                            <td>{{ $item->$columna }}</td>
                                        @endforeach
                                        <?php $contadorServicios++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 servicios, y cada servicio tiene N columnas

                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $srvs = 1;
                                        else{
                                            $srvs = 2;
                                        }

                                        $numColumnasServicio = count($selectColumnServs);
                                        $maxServicios = $srvs; // Queremos mostrar 2 servicios
                                        $celdasEsperadas = $maxServicios * $numColumnasServicio;
                                        $celdasActuales = $contadorServicios * $numColumnasServicio;
                                        $celdasFaltantes = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor
                                @endif


                                @if(count($cabecerasViewPrenez)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos servicios --}}
                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $prenezRelacionados = $tablaPrenez->where('id_serie', $reg->id_serie)->take(2);
                                        $contadorPrenez = 0;
                                    ?>

                                    @foreach($prenezRelacionados as $item)
                                        @foreach($columnsTablaPrenez as $columna)
                                            <td>{{ $item->$columna }}</td>
                                        @endforeach
                                        <?php $contadorPrenez++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 servicios, y cada servicio tiene N columnas
                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $prez = 1;
                                        else{
                                            $prez = 2;
                                        }

                                        $numColumnasPrenez = count($selectColumnPrenez);
                                        $maxPrenez = $prez; // Queremos mostrar 2 servicios
                                        $celdasEsperadas = $maxPrenez * $numColumnasPrenez;
                                        $celdasActuales = $contadorPrenez * $numColumnasPrenez;
                                        $celdasFaltantes = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor
                                @endif


                                @if(count($cabecerasViewParto)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos servicios --}}
                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $partosRelacionados = $tablaPartos->where('id_serie', $reg->id_serie)->take(2);
                                        $contadorPartos = 0;
                                    ?>

                                    @foreach($partosRelacionados as $item)
                                        @foreach($columnsTablaParto as $columna)
                                           
                                            @if($columna=="sexo")
                                                <td>
                                                    @if($item->$columna==0)
                                                        H
                                                    @endif
                                                    @if($item->$columna==1)
                                                        M
                                                    @endif  
                                                </td>
                                            @elseif($columna=="sexo1")
                                                <td>
                                                    @if($item->$columna==0)
                                                        H
                                                    @endif
                                                    @if($item->$columna==1)
                                                        M
                                                    @endif  
                                                </td>    
                                            @else
                                                <td>{{ $item->$columna }}</td>
                                            @endif

                                        @endforeach
                                        <?php $contadorPartos++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 servicios, y cada servicio tiene N columnas

                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $prts = 1;
                                        else{
                                            $prts = 2;
                                        }   

                                        $numColumnasPartos = count($selectColumnPartos);
                                        $maxPartos = $prts; // Queremos mostrar 2 servicios
                                        $celdasEsperadas = $maxPartos * $numColumnasPartos;
                                        $celdasActuales = $contadorPartos * $numColumnasPartos;
                                        $celdasFaltantes = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor
                                @endif

                                @if(count($cabecerasViewAborto)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos sgAbortos --}}
                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $abortosRelacionados = $tablaAbortos->where('id_serie', $reg->id_serie)->take(2);
                                        $contadorAbortos = 0;
                                    ?>

                                    @foreach($abortosRelacionados as $item)
                                        @foreach($columnsTablaAborto as $columna)
                                            <td>{{ $item->$columna }}</td>
                                        @endforeach
                                        <?php $contadorAbortos++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 servicios, y cada servicio tiene N columnas
                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $abts = 1;
                                        else{
                                            $abts = 2;
                                        }

                                        $numColumnasAbortos = count($selectColumnAbortos);
                                        $maxAbortos = $abts; // Queremos mostrar 2 servicios
                                        $celdasEsperadas = $maxAbortos * $numColumnasAbortos;
                                        $celdasActuales = $contadorAbortos * $numColumnasAbortos;
                                        $celdasFaltantes = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor
                                @endif


                                @if(count($cabecerasViewGestaNC)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos sgGestacionNc --}}
                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $gestacionNCRelacionados = $tablaGNC->where('id_serie', $reg->id_serie)->take(2);
                                        $contadorGestaNC = 0;
                                    ?>

                                    @foreach($gestacionNCRelacionados as $item)
                                        @foreach($columnsTablaGnc as $columna)
                                            <td>{{ $item->$columna }}</td>
                                        @endforeach
                                        <?php $contadorGestaNC++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 servicios, y cada servicio tiene N columnas

                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $gnc = 1;
                                        else{
                                            $gnc = 2;
                                        }

                                        $numColumnasGestaNC = count($selectColumnGestaNC);
                                        $maxGestaNC = $gnc; // Queremos mostrar 2 servicios
                                        $celdasEsperadas = $maxGestaNC * $numColumnasGestaNC;
                                        $celdasActuales = $contadorGestaNC * $numColumnasGestaNC;
                                        $celdasFaltantes = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor
                                @endif

                                @if(count($cabecerasViewMonta)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos sgMontas --}}
                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $montaRelacionados = $tablaMonta->where('id_serie', $reg->id_serie)->take(2);
                                        $contadorMonta = 0;
                                    ?>

                                    @foreach($montaRelacionados as $item)
                                        @foreach($columnsTablaMonta as $columna)
                                            <td>{{ $item->$columna }}</td>
                                        @endforeach
                                        <?php $contadorMonta++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 servicios, y cada servicio tiene N columnas

                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $mt = 1;
                                        else{
                                            $mt = 2;
                                        }

                                        $numColumnasMonta = count($selectColumnMonta);
                                        $maxMonta = $mt; // Queremos mostrar 2 servicios
                                        $celdasEsperadas    = $maxMonta * $numColumnasMonta;
                                        $celdasActuales     = $contadorMonta * $numColumnasMonta;
                                        $celdasFaltantes    = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor
                                @endif

                               
                                @if(count($cabecerasViewTC)>0)

                                    {{-- 1. Obtener y mostrar los dos últimos TrabajoCampo --}}
                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $trabajoCampoRelacionados = $tablaTC->where('id_serie', $reg->id_serie)->take(2);
                                        $contadorTrabajoCampo = 0;
                                    ?>
                                
                                    @foreach($trabajoCampoRelacionados as $item)
                                        @foreach($columnsTablaInv as $columna)
                                            
                                            @if($columna=="paso")
                                                <td>
                                                    @if($item->$columna==0)
                                                        No
                                                    @endif
                                                    @if($item->$columna==1)
                                                        Sí
                                                    @endif  
                                                </td>
                                            @else
                                                <td>{{$item->$columna}}</td>    
                                            @endif    
                                        @endforeach
                                        <?php $contadorTrabajoCampo++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 servicios, y cada servicio tiene N columnas

                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $tc = 1;
                                        else{
                                            $tc = 2;
                                        }

                                        $numColumnasTrabajoCampo = count($selectColumnTrabCampo);
                                        $maxTrabajoCampo = $tc; // Queremos mostrar 2 servicios
                                        $celdasEsperadas = $maxTrabajoCampo * $numColumnasTrabajoCampo;
                                        $celdasActuales = $contadorTrabajoCampo * $numColumnasTrabajoCampo;
                                        $celdasFaltantes = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor
                                @endif


                                @if(count($cabecerasViewSgLeca)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos Produccion --}}
                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $produccionRelacionados = $tablaLecas->where('id_serie', $reg->id_serie)->take(2);
                                        $contadorProduccion = 0;
                                    ?>

                                    @foreach($produccionRelacionados as $item)
                                        @foreach($columnsTablaProd as $columna)
                                            <td>{{ $item->$columna }}</td>
                                        @endforeach
                                        <?php $contadorProduccion++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 servicios, y cada servicio tiene N columnas

                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $lec = 1;
                                        else{
                                            $lec = 2;
                                        }

                                        $numColumnasProduccion = count($selectColumnLeca);
                                        $maxProduccion = $lec; // Queremos mostrar 2 servicios
                                        $celdasEsperadas = $maxProduccion * $numColumnasProduccion;
                                        $celdasActuales = $contadorProduccion * $numColumnasProduccion;
                                        $celdasFaltantes = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor
                                @endif

                            </tr>
                            @endforeach

                         @else
                            

                            @foreach($tablaPajuela as $reg)
                            {{-- La celda de iteración y las columnas de $tablaPrincipal --}}
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                
                                @foreach($columnsTablaPajuela as $columna)
                                    <td>{{ $reg->$columna }}</td>

                                    @if($columna=="sexada")
                                        <td>
                                            @if($reg->$columna==0)
                                                No
                                            @endif
                                            @if($reg->$columna==1)
                                                Sí
                                            @endif  
                                        </td>
                                    @else
                                        <td>{{ $reg->$columna }}</td>
                                    @endif


                                @endforeach

                                @if(count($cabecerasViewEntrPaju)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos Entrada --}}

                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $entradaRelacionados = $tablaEntPaju->where('serie', $reg->serie)->take(2);
                                        $contadorEntPaju = 0;
                                    ?>

                                    @foreach($entradaRelacionados as $item)
                                        @foreach($columnsTablaEntradaPajuela as $columna)
                                            <td>{{ $item->$columna }}</td>
                                        @endforeach
                                        <?php $contadorEntPaju++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 transferencia, y cada transferencia tiene N columnas
                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $entPa = 1;
                                        else{
                                            $entPa = 2;
                                        }

                                        $numColumnasEntPaju = count($selectColumnEntradaPaju);
                                        $maxEntPaju = $entPa; // Queremos mostrar 2 servicios
                                        $celdasEsperadas    = $maxEntPaju * $numColumnasEntPaju;
                                        $celdasActuales     = $contadorEntPaju * $numColumnasEntPaju;
                                        $celdasFaltantes    = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor

                                @endif
                                {{-- fin Entrada Pajuela--}}


                                @if(count($cabecerasViewSaliPaju)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos Entrada --}}

                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $salidaRelacionados = $tablaSalPaju->where('serie', $reg->serie)->take(2);
                                        $contadorSalPaju = 0;
                                    ?>

                                    @foreach($salidaRelacionados as $item)
                                        @foreach($columnsTablaSalidaPajuela as $columna)
                                            <td>{{ $item->$columna }}</td>
                                        @endforeach
                                        <?php $contadorSalPaju++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 transferencia, y cada transferencia tiene N columnas
                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $salPa = 1;
                                        else{
                                            $salPa = 2;
                                        }

                                        $numColumnasSalPaju = count($selectColumnSalidaPaju);
                                        $maxSalPaju = $salPa; // Queremos mostrar 2 servicios
                                        $celdasEsperadas    = $maxSalPaju * $numColumnasSalPaju;
                                        $celdasActuales     = $contadorSalPaju * $numColumnasSalPaju;
                                        $celdasFaltantes    = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor

                                @endif
                                {{-- fin Salida Pajuela--}}


                                @if(count($cabecerasViewTrasPaju)>0)
                                    {{-- 1. Obtener y mostrar los dos últimos Entrada --}}

                                    <?php
                                        // Filtramos los servicios que coinciden con el id_serie actual
                                        // Asumo que $tablaServs es una colección de Laravel
                                        $trasladoPajRelacionados = $tablaTraslPaju->where('serie', $reg->serie)->take(2);
                                        $contadorTrasPaju = 0;
                                    ?>

                                    @foreach($trasladoPajRelacionados as $item)
                                        @foreach($columnsTablaSalidaPajuela as $columna)
                                            <td>{{ $item->$columna }}</td>
                                        @endforeach
                                        <?php $contadorTrasPaju++; ?>
                                    @endforeach

                                    {{-- 2. Rellenar con <td></td> si no hay suficientes servicios --}}
                                    <?php
                                        // Se asume que esperas 2 transferencia, y cada transferencia tiene N columnas
                                        if($viewTipo=="first" || $viewTipo=="latest")
                                            $traslPa = 1;
                                        else{
                                            $traslPa = 2;
                                        }

                                        $numColumnasTrasPaju = count($selectColumnTraslPaju);
                                        $maxTrasPaju = $traslPa; // Queremos mostrar 2 servicios
                                        $celdasEsperadas    = $maxTrasPaju * $numColumnasTrasPaju;
                                        $celdasActuales     = $contadorTrasPaju * $numColumnasTrasPaju;
                                        $celdasFaltantes    = $celdasEsperadas - $celdasActuales;
                                    ?>

                                    @for($i = 0; $i < $celdasFaltantes; $i++)
                                        <td></td> {{-- Celdas vacías para rellenar --}}
                                    @endfor

                                @endif
                                {{-- fin Salida Pajuela--}}

                            </tr>    
                        
                            @endforeach
                        

                        @endif
                @endif  
            </table>

        </div>
      </div>  
               
</body>
</html>    
            
