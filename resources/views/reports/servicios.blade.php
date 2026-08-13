@extends('layouts.layouts')

@section('title', 'SISGA | Servicios Registrados')

@section('content')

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
                        Reporte: Servicios Registrados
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
                        Reporte: Servicios Registrados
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
                                Serie: {{$r_serie}} |
                            @endif 

                            @if(!is_null($r_tserv))
                                Tiempo de Servicio: {{$r_operatorSelect}} {{$r_tserv}} |
                            @endif
                            @if(!is_null($r_fsdesde))
                                Desde: {{\Carbon\Carbon::parse($r_fsdesde)->format('d-m-Y')}} |
                            @endif
                            @if(!is_null($r_fshasta))
                                Hasta: {{\Carbon\Carbon::parse($r_fshasta)->format('d-m-Y')}} |
                            @endif
                            
                        </th>
                        <th style="text-align:center; padding-left: 5px; border: none; background-color: #fff;" > 
                           Fecha de Reporte: {{\Carbon\Carbon::parse($fechadereporte )->format('d-m-Y, h:m:s')}}
                        </th>
                </tr>
                <tr>
                        <!--Serie-->
                        @if($tipoReporte==1) 
                        <th colspan="2" style="text-align:left; border: none; background-color: #fff;">
                            @if($r_ordenserie=="ordenserie")
                               Serie
                            @endif

                            @if($r_ordenserie=="sganims.codmadre")
                               Código de Madre
                            @endif

                            @if($r_ordenserie=="sgtipologias.nomenclatura")
                               Tipología
                            @endif

                            @if($r_ordenserie=="sgservs.iers")
                               Intervalo Entre Servicios
                            @endif    

                            @if($r_ordenserie=="tiempo_servicio")
                               Tiempo de Servicio
                            @endif

                            de Forma
                            @if($r_ordertypeserie=="ASC")
                                Ascendente
                            @endif
                            @if($r_ordertypeserie=="DESC")
                                Descendente
                            @endif

                        </th>
                        @endif

                        <!--Servicio -->
                        @if($tipoReporte==2) 
                        <th colspan="2" style="text-align:left; border: none; background-color: #fff;">
                            @if($r_ordenservicio=="ordenserie")
                               Serie
                            @endif 
                            @if($r_ordenservicio=="fecha")
                                Fecha
                            @endif 
                            @if($r_ordenservicio=="snro")
                                N° Servicio
                            @endif 
                            @if($r_ordenservicio=="nomi")
                                Responsable | Inseminador
                            @endif 
                            @if($r_ordenservicio=="peso")
                                Peso
                            @endif 
                            @if($r_ordenservicio=="Toro")
                                Toro
                            @endif 

                            @if($r_ordenservicio=="paju")
                                Pajuela
                            @endif 

                            @if($r_ordenservicio=="cant_paju")
                                Cantidad de Pajuela
                            @endif 

                            @if($r_ordenservicio=="iers")
                                Intervalo Entre Servicios
                            @endif

                            @if($r_ordenservicio=="tiempo_servicio")
                                Tiempo de Servicio
                            @endif

                            de Forma
                            @if($r_ordertypeservicio=="ASC")
                                Ascendente
                            @endif
                            @if($r_ordertypeservicio=="DESC")
                                Descendente
                            @endif

                        </th>
                        @endif
                </tr>
                <tr>
                        <th style="text-align:left; border: none; background-color: #fff;">
                            Reporte Tipo: 
                        </th>
                        <th colspan="2" style="text-align:left; border: none; background-color: #fff;">
                            @if($r_tipe==2)
                                Servicio
                            @endif 
                            @if($r_tipe==1)
                                Serie 
                            @endif 
                        </th>
                </tr>
                <tr>
                    <th style="text-align:left; border: none; background-color: #fff; width: 9.5%;">
                        Reporte mostrado hasta: 
                    </th>
                    <th style="text-align:left; border: none; background-color: #fff;">
                        @if($r_tipe==1)
                            @if($r_mostrar=="1")
                                1er Servicio
                            @endif 

                            @if($r_mostrar=="1,2")
                                2do Servicio
                            @endif

                            @if($r_mostrar=="1,2,3")
                                Repaso
                            @endif

                            @if($r_mostrar=="1,2,3,4")
                                Diagnóstico de Palpaciones
                            @endif
                        @endif
                    </th>
                </tr>
            </thead>
        </table>
    </div>
    <!--FIN DE CABECERA DEL REPORTE -->

<div>
    @if($tipoReporte==1) 
        <table class="table table-bordered">
            <thead>
                
            </thead>
            <tbody>
                <!--
                <tr>
                    <th colspan="4" style="background-color:#9b9b9b;"> DATOS DEL ANIMAL</th>
                    <th colspan="6" style="background-color:#9b9b9b;"> SERVICIOS</th>
                    <th colspan="2" style="background-color:#9b9b9b;"> REPASO | MONTA NATURAL</th>
                    <th colspan="3" style="background-color:#9b9b9b;"> PALPACIÓN | DIAGNÓSTICO </th>
                </tr>
            -->
                <tr>
                    <th style="background-color:#9b9b9b;">
                        #
                    </th>
                    @foreach($optionValue as $pV)
                        @if($pV == "1")
                            <th style="background-color:#9b9b9b;">
                                SERIE
                            </th>
                            <th style="background-color:#9b9b9b;">
                                MADRE
                            </th>
                            <th style="background-color:#9b9b9b;">
                                TIPO
                            </th>
                            <th style="background-color:#9b9b9b;">
                                1RA INSEM
                            </th>
                            <th style="background-color:#9b9b9b;">
                                PAJUELA
                            </th>
                            
                        @endif
                    @endforeach
                    
                    @foreach($optionValue as $pV)
                        @if($pV == "2")
                            <th style="background-color:#9b9b9b;">
                                2DA INSEM
                            </th>
                            <th style="background-color:#9b9b9b;">
                                PAJUELA
                            </th>
                           
                            <!--
                            <th style="background-color:#9b9b9b;">
                                DÍAS
                            </th> -->
                        @endif
                    @endforeach
                    
                    <th style="background-color:#9b9b9b;">
                        IES
                    </th>
                    <th style="background-color:#9b9b9b;">
                        T. SERV (Días)
                    </th>
                    @foreach($optionValue as $pV)
                        @if($pV == "3")
                            <th style="background-color:#9b9b9b;">
                                REPASO
                            </th>
                            <th style="background-color:#9b9b9b;">
                                TORO
                            </th>
                        @endif
                    @endforeach

                    @foreach($optionValue as $pV)
                        @if($pV == "4")
                            <th style="background-color:#9b9b9b;">
                               FECHA
                            </th>
                             <th style="background-color:#9b9b9b;">
                                DIAGN
                            </th>
                            <th style="background-color:#9b9b9b;">
                                OBSERVACIONES
                            </th>
                         @endif
                    @endforeach
                </tr>

                @foreach($servicios as $key => $value)
                    <tr>
                        <td>
                            {{$loop->iteration}}  
                        </td>
                        <td>
                            {{$key}}  
                        </td>
                        @foreach($optionValue as $pV)
                            @if($pV == "1")
                        <td>
                            @foreach($primerServicio as $item) 
                                @if(($item->snro==1) && ($item->serie==$key) )  
                                    {{$item->codmadre}}
                                @endif
                            @endforeach    
                        </td>
                        <td>
                           @foreach($primerServicio as $item) 
                                @if(($item->snro==1) && ($item->serie==$key) )  
                                    {{$item->tipo}} 
                                @endif
                            @endforeach    
                        </td>
                        <td>
                            @foreach($primerServicio as $item) 
                                @if(($item->snro==1) && ($item->serie==$key) )  
                                    {{\Carbon\Carbon::parse($item->fecha)->format('d-m-Y')}} 
                                @endif
                            @endforeach 
                            
                        </td>
                        <td>
                            @foreach($primerServicio as $item) 
                                @if(($item->snro==1) && ($item->serie==$key) )  
                                    {{$item->paju}}   
                                @endif
                            @endforeach 
                        </td>
                       
                            @endif
                        @endforeach    



                        @foreach($optionValue as $pV)
                            @if($pV == "2")
                        <td>
                            @if(!is_null($segundoServicio))
                                @foreach($segundoServicio as $vlr) 
                                    @if(($vlr->snro=2) && ($vlr->serie==$key))
                                        {{\Carbon\Carbon::parse($vlr->fecha)->format('d-m-Y')}}
                                    @endif
                                @endforeach 
                            @endif   
                        </td>
                        <td>
                            @if(!is_null($segundoServicio))
                                @foreach($segundoServicio as $vlr) 
                                    @if(($vlr->snro==2) && ($vlr->serie==$key))
                                        {{$vlr->paju}}
                                    @endif
                                @endforeach  
                            @endif 
                        </td>
                        {{--<td>
                            @foreach($segundoServicio as $vlr) 
                                @if(($vlr->snro==2) && ($vlr->serie==$key))
                                    {!!$vlr->serv_time==null? $vlr->tiempo_servicio : $vlr->serv_time!!}
                                @endif
                            @endforeach  
                        </td>--}}
                            @endif
                        @endforeach
                        
                        <td>
                            @if($value->count()==1)
                                @foreach($primerServicio as $item) 
                                    @if(($item->snro==1) && ($item->serie==$key) )  
                                        {{$item->iers}}   
                                    @endif
                                @endforeach 
                            @else
                                @foreach($segundoServicio as $vlr) 
                                    @if(($vlr->snro==2) && ($vlr->serie==$key))
                                        {{$vlr->iers}}
                                    @endif
                                @endforeach
                            @endif  
                        </td>

                        <td>
                            @if($value->count()==1)
                                @foreach($primerServicio as $item) 
                                    @if(($item->snro==1) && ($item->serie==$key) )  
                                        {{$item->tiempo_servicio}}   
                                    @endif
                                @endforeach 
                            @else
                                @foreach($segundoServicio as $vlr) 
                                    @if(($vlr->snro==2) && ($vlr->serie==$key))
                                        {{$vlr->tiempo_servicio}}
                                    @endif
                                @endforeach
                            @endif  
                        </td>

                        @foreach($optionValue as $pV)
                            @if($pV == "3")
                            
                        <td>
                            @if($servicios->count()>0 && !is_null($montaServicios))
                                @foreach($montaServicios as $msKey => $montaServicio)
                                    @if($msKey == $key)
                                        @foreach($montaServicio as $item)
                                            {{\Carbon\Carbon::parse($item->fecreg)->format('d-m-Y')}}
                                        @endforeach
                                    @endif
                                @endforeach
                            @endif   
                        </td>
                        <td>
                            @if($servicios->count()>0 && !is_null($montaMacho))
                                @foreach($montaMacho as $mMkey => $machosRepaso)
                                    @if($mMkey == $key)
                                        @foreach($machosRepaso as $item)
                                            {{$item->serie}}
                                        @endforeach
                                    @endif
                                @endforeach
                            @endif
                        </td>
                            @endif
                        @endforeach
                        
                        @foreach($optionValue as $pV)
                            @if($pV == "4")    
                        <td>
                            @if($servicios->count()>0 && !is_null($palpaciones))
                                @foreach($palpaciones as $pal => $valor)
                                    @if($pal == $key)   
                                        @foreach($valor as $inf)
                                            {{\Carbon\Carbon::parse($inf->fechr)->format('d-m-Y')}}
                                        @endforeach
                                    @endif
                                @endforeach
                            @endif
                        </td>
                         <td>
                            @if($servicios->count()>0 && !is_null($palpaciones))
                                @foreach($palpaciones as $pal => $valor)
                                    @if($pal == $key)   
                                        @foreach($valor as $inf)
                                            {{$inf->nombre}}
                                        @endforeach
                                    @endif
                                @endforeach
                            @endif
                        </td>
                        <td>
                            @if($servicios->count()>0 && !is_null($palpaciones))
                                @foreach($palpaciones as $pal => $valor)
                                    @if($pal == $key)   
                                        @foreach($valor as $inf)
                                            {{$inf->eval}}
                                        @endforeach
                                    @endif
                                @endforeach
                            @endif
                        </td>
                            @endif
                        @endforeach    
                    </tr> 
                @endforeach    
            </tbody>
        </table>    
    @endif              

    @if($tipoReporte==2)    
        <table class="table table-bordered">
        <thead>  
           <tr>
                <th style="text-align:center; background-color: #9b9b9b;">
                  #
                </th>
                <th style="text-align:center; background-color: #9b9b9b;">
                    SERIE 
                </th>
                <th style="text-align:center; background-color: #9b9b9b;">
                    F. REG 
                </th>
                <th style="text-align:center; background-color: #9b9b9b;">
                  N°. SERV
                </th>
                <th style="text-align:center; background-color: #9b9b9b;">
                  RESP 
                </th>
                <th style="text-align:center; background-color: #9b9b9b;">
                  PESO 
                </th>
                <th style="text-align:center; background-color: #9b9b9b;">
                  EDAD
                </th>
                <th style="text-align:center; background-color: #9b9b9b;">
                  TORO | PAJUELA
                </th>
                <th style="text-align:center; background-color: #9b9b9b;">
                  C. PAJUELA
                </th>
                <th style="text-align:center; background-color: #9b9b9b;">
                  IES
                </th>
                <th style="text-align:center; background-color: #9b9b9b;">
                  T. SERV (Días)
                </th>
                 <th style="text-align:center; background-color: #9b9b9b; width: 22%;">
                  OBSERVACIÓN
                </th>
           </tr>
        </thead>
        <tbody>
            @foreach($servicios as $servicio)
            <tr>
                 <td style="text-align:center; 
                 @if($servicio->snro>1)
                    font-weight: 600;
                 @endif
                 "> 
                   {{$loop->iteration}}  
                </td>
                <td style="text-align:center;
                @if($servicio->snro>1)
                    font-weight: 600;
                @endif
                "> 
                    {{$servicio->serie}}
                </td>
                <td style="text-align:center;
                @if($servicio->snro>1)
                   font-weight: 600;
                @endif
                ">
                    @if(!is_null($servicio->fecha))
                        {{\Carbon\Carbon::parse($servicio->fecha)->format('d-m-Y')}}
                    @endif
                </td>
                <td style="text-align:center;
                @if($servicio->snro>1)
                   font-weight: 600;
                @endif
                ">
                    {{$servicio->snro}}
                </td>
                <td style="text-align:center;
                @if($servicio->snro>1)
                    font-weight: 600;
                @endif
                ">
                    {{$servicio->nomi}}
                </td>
                <td style="text-align:center;
                @if($servicio->snro>1)
                   font-weight: 600;
                @endif
                ">
                    {{$servicio->peso}}
                </td>
                <td style="text-align:center;
                @if($servicio->snro>1)
                   font-weight: 600;
                @endif
                ">
                    {{$servicio->edad}}
                </td>
                <td style="text-align:center;
                @if($servicio->snro>1)
                   font-weight: 600;
                @endif
                ">
                    {{$servicio->toro}}
                    {{$servicio->paju}}
                </td>
                <td style="text-align:center;
                @if($servicio->snro>1)
                    font-weight: 600;
                @endif
                ">
                    {{$servicio->cant_paju}}
                </td>
                <td style="text-align:center;
                @if($servicio->snro>1)
                    font-weight: 600;
                @endif
                ">
                    {{$servicio->iers}}
                </td>
                 <td style="text-align:center; 
                 @if($servicio->snro>1)
                    font-weight: 600;
                @endif

                 ">
                    {!!$servicio->serv_time==null? $servicio->tiempo_servicio : $servicio->serv_time!!}
                    
                </td>
                <td>
                    
                </td>
            </tr>  
          @endforeach                                        
        </tbody>
        </table>
    @endif
</div>

 @if($tipoReporte==1)
    <br>
        <div class="row">
            <div class="col-6">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th style="text-align:center; background-color: #9b9b9b;">RESUMEN</th>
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
                        <th colspan ="2" style="text-align:center; background-color: #9b9b9b;">VIENTRES EN SERVICIOS</th>
                    </tr>
                    <tr>
                        <th style="text-align:center; background-color: #eaeaea;">
                            TIPOLOGÍA
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                            CANTIDAD
                        </th>
                    </tr>
                    @foreach($primerServicio->countBy('tipo') as $key => $valor)
                    <tr>
                        <td>
                            {{$key}}
                        </td>
                        <td>
                            {{$valor}}
                        </td>
                    </tr>
                    @endforeach
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            TOTAL
                        </th>
                        <td>
                            {{$primerServicio->count()}}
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
                        <th colspan ="2" style="text-align:center; background-color: #9b9b9b;">DIAGNÓSTICO O RESULTADOS DE PALPACIÓN</th>
                    </tr>
                    <tr>
                        <th style="text-align:center; background-color: #eaeaea;">
                            
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                            CANTIDAD
                        </th>
                    </tr>
                    @if($servicios->count()>0)
                       
                        @foreach($arrayCollapsePalpa->countBy('nombre') as $k =>$vlr)    
                        <tr>
                            <th style="text-align:center; background-color: #eaeaea;">
                               TOTAL {{$k}}
                            </th>
                            <td>
                               {{$vlr}}
                            </td>
                        </tr>
                        @endforeach  
                    @endif     
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            TOTAL VIENTRES
                        </th>
                        <td>
                            @if($servicios->count()>0)
                                {{$arrayCollapsePalpa->count()}}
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
                        <th colspan ="3" style="text-align:center; background-color: #9b9b9b;">INSEMINACIONES REALIZADAS</th>
                    </tr>
                    <tr>
                        <th style="text-align:center; background-color: #eaeaea;">
                            
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                            CANTIDAD
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                            %
                        </th>
                    </tr>
                    @foreach($servTotal->countBy('snro') as $k => $vlr)    
                    <tr>
                        <td>
                            {{$k}} SERVICIO
                        </td>
                        <td>
                            {{$vlr}} 
                        </td>
                        <td>
                            @if($servTotal->count()!=0)
                                {{round( (($vlr*100)/$servTotal->count()),2)}}
                            @endif
                        </td>
                    </tr>
                    @endforeach       
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            TOTAL
                        </th>
                        <td>
                            {{$servTotal->count()}}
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
                        <th colspan ="3" style="text-align:center; background-color: #9b9b9b;">USO DE PAJUELAS</th>
                    </tr>
                    <tr>
                        <th style="text-align:center; background-color: #eaeaea;">
                            
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                            CANTIDAD
                        </th>
                        <th style="text-align:center; background-color: #eaeaea;">
                            %
                        </th>
                    </tr>
                    @foreach($servTotal->countBy('paju') as $k => $vlr)    
                    <tr>
                        <td>
                            {{$k}} 
                        </td>
                        <td>
                            {{$vlr}} 
                        </td>
                        <td>
                            @if($servTotal->count()!=0)
                                {{round( (($vlr*100)/$servTotal->count()),2)}}
                            @endif
                        </td>
                    </tr>
                    @endforeach       
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">
                            TOTAL
                        </th>
                        <td>
                            {{$servTotal->count()}}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

@endif

@if($tipoReporte==2)
    <br>
    <div class="row">
        <div class="col-6">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="text-align:center; background-color: #9b9b9b;">RESUMEN</th>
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
                        <th colspan="11" style="text-align:center; background-color: #9b9b9b;">ESTADÍSTICA DE PAJUELA</th>
                    </tr>
                    <tr>
                        <th colspan="2" style="text-align:center; background-color: #eaeaea;"></th>
                        <td></td>
                        <th colspan="4" style="text-align:center; background-color: #eaeaea;">SERVICIO</th>
                        <th colspan="4" style="text-align:center; background-color: #eaeaea;">EFECTIVIDAD DE PAJUELAS</th>
                    </tr>
                    <tr>
                        <th style="width:20%;">PAJUELAS USADAS</th>
                        <th>SERVICIOS REALIZADOS</th>
                        <td></td>
                        <th>APLICADAS 1ER SERV</th>
                        <th>APLICADAS 2DO SERV</th>
                        <!--
                        <th>REPITEN SERVICIO</th>
                        <th>REPITEN CELOS</th>
                        -->
                        <th>TOTAL REPITEN CELOS</th>
                        <th>SIN REPETIR CELO</th>
                        <th>RELATIVA (%)</th>
                        <th>PREÑEZ LOGRADA</th>
                        <th>ABSOLUTA (%)</th>
                    </tr>
                    @foreach ($servicios->countBy('paju') as $i => $valor)
                    <tr>
                        <!--Pajuela -->
                        <th style="width:20%; text-align: left;">{{$i}}</th>
                        <!--Cantidad de Pajuelas Usadas --> 
                        <th>
                            {{$valor}}
                        </th>
                        <td></td>
                        <th>
                            @foreach ($countPrimerServicio as $k => $vlr)    
                                @if ($k==$i) 
                                    {{$vlr}}    
                                @endif
                            @endforeach    
                        </th>
                        <th>
                            @foreach ($countSegundoServicio as $k => $vlr)    
                                @if ($k==$i) 
                                    {{$vlr}}    
                                @endif
                            @endforeach    
                        </th>
                        {{--<!--
                        <th>
                            @foreach ($pajussCont as $pC => $v)    
                                @if ($pC==$i) 
                                    {{$v}}
                                @endif
                            @endforeach    
                        </th>
                        <th>
                            @foreach($celosServicios as $cS => $vlr)
                                @if ($cS==$i) 
                                    {{$vlr}}
                                @endif
                            @endforeach
                        </th>
                        -->--}}
                        <th>
                            @foreach ($pajussCont as $pC => $v) 
                                @foreach($celosServicios as $cS => $vlr)
                                    @if ($pC==$i and $cS==$i)
                                        {{$v+$vlr}}
                                    @endif
                                @endforeach
                            @endforeach     
                        </th>
                        <th>
                           @foreach ($pajussCont as $pC => $v) 
                                @foreach($celosServicios as $cS => $vlr)
                                    @if ($pC==$i and $cS==$i)
                                        {{$valor-($v+$vlr)}}
                                    @endif
                                @endforeach
                            @endforeach      

                        </th>
                        <th>
                            @if($valor!=0)
                                @foreach ($pajussCont as $pC => $v) 
                                    @foreach($celosServicios as $cS => $vlr)
                                        @if ($pC==$i and $cS==$i)
                                            {{ round((($valor-($v+$vlr))*100)/$valor,2) }} %
                                        @endif
                                    @endforeach
                                @endforeach   
                            @endif
                        </th>
                        <th> 
                            @foreach($cPS as $h => $vlr)
                                @if ($h==$i)
                                    {{ $vlr }} 
                                @endif
                            @endforeach
                        </th>    
                        <th>
                            @if($valor !=0)
                                @foreach($cPS as $h => $vlr)
                                    @if ($h==$i)
                                        {{ round( (($vlr*100)/$valor) ,2) }} %
                                    @endif
                                @endforeach
                            @endif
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
                        <th colspan="4" style="text-align:center; background-color: #9b9b9b;">ESTADÍSTICA DE SERVICIOS REALIZADOS POR INSEMINADOR</th>
                    </tr>
                    <tr>

                        <th style="text-align:center; background-color: #eaeaea;">RESP | INSEMINADOR</th>
                        <th style="text-align:center; background-color: #eaeaea;">CANT. SERV</th>
                        <th style="text-align:center; background-color: #eaeaea;">CANT. PREÑEZ</th>
                        <th style="text-align:center; background-color: #eaeaea;">EFECT. (%)</th>
                    </tr>
                    @foreach($servicios->countBy('nomi') as $key => $value)
                    <tr>

                        <th>{{$key}}</th>
                        <th>{{$value}}</th>
                        <th>
                           @foreach($cPNomi as $cPey => $item)
                            @if ($key==$cPey)
                                {{$item}}
                            @endif
                           @endforeach
                        </th>
                        <th> 
                            @if($value !=0)
                                @foreach($cPNomi as $cPey => $item)
                                    @if ($key==$cPey)
                                        {{ round((($item*100)/$value),2) }} %
                                    @endif
                                @endforeach
                            @endif
                       </th>
                    </tr>
                    @endforeach
                    <tr>
                        <th>TOTAL INSEMINACIONES</th>
                        <th>{{$servicios->count()}}</th>
                        <th>
                            {{$totalPrenezNomi}}
                        </th>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

@endif

<br>        
<div class="row">
    <div class="col-6">
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th style="text-align:center; background-color: #9b9b9b;">LEYENDA</th>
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
                    <td style="text-align:left;">
                        F. REG: Fecha de registro
                    </td>
                    <td style="text-align:left;">
                        N°. SERV: Número de servicio realizado
                    </td>
                </tr>
                <tr>
                    <td style="text-align:left;">
                        RESP: Inseminador o responsable del servicio
                    </td>
                    <td style="text-align:left;">
                        C. PAJUELA: Cantidad de pajuelas usadas en el servicio
                    </td>
                </tr>
                <tr>
                    <td style="text-align:left;">
                        IES: Intervalo entre servicios
                    </td>
                    <td style="text-align:left;">
                        T. SERV (Días): Tiempo que transcurre el servicio
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align:left;">
                        * Las series resaltadas en negritas identifican las hembras que poseen un segundo servicio
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align:left;">
                        Efectividad Absoluta de Pajuela: Muestra en porcentaje (%) que tan efectiva o acertada fue la preñez de un vientre después de haberse inseminado con dicha pajuela.  
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align:left;">
                        Efectividad Relativa de Pajuela: Muestra en porcentaje (%) que tan acertado ha sido el servicio o inseminación de un vientre con relación a la pajuela usada, ésta observada desde la detección del celo. La repitencia del celo, afecta proporcionalmente éste indicador. 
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
                <!--PALPADOR-->
                <tr>
                    <td style="background-color: #9b9b9b;">RESP </td>
                    <td style="background-color: #9b9b9b;">DESCRIPCION</td>
                </tr>
                @foreach($usuario as $u)
                <tr>
                    <td>{{$u->sigla_user}}</td>
                    <td>{{$u->name}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div> 

@stop
