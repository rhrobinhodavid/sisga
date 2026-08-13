@extends('layouts.layouts')

@section('title', 'SISGA | Detalle de Pesos')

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

 <div>
      <table class="table table-bordered table-body">
          <thead>                  
              <tr class="title-header-table">
                <th colspan="10"></th>
                <th colspan="9">PESOS AJUSTADOS</th>
              </tr>
              <tr class="title-header-table">
                    <th style="width:4%;background-color:#9b9b9b;">P.</th>
                    <th style="width:5%;background-color:#9b9b9b;">SERIE</th>
                    <th style="width:5%;background-color:#9b9b9b;">CÓD. MADRE</th>
                    <th style="width:5%;background-color:#9b9b9b;">TIPO</th>
                    <th style="width:5%;background-color:#9b9b9b;">SEXO</th>
                    <th style="width:5%;background-color:#9b9b9b;">PESO NAC.</th>
                    <th style="width:5%;background-color:#9b9b9b;">PESO DESTETE</th>
                    <th style="width:5%;background-color:#9b9b9b;">DIF. DÍA</th>
                    <th style="width:5%;background-color:#9b9b9b;">PESO. ACTUAL</th>
                    <th style="width:5%;background-color:#9b9b9b;">GDP</th>
                    <th style="width:5%;background-color:#9b9b9b;">DIF. PESO</th>
                    <th style="width:5%;background-color:#9b9b9b;">Pa (205)</th>
                    <th style="width:5%;background-color:#9b9b9b;">Pa (365)</th>
                    <th style="width:5%;background-color:#9b9b9b;">Pa (540)</th>
                    <th style="width:5%;background-color:#9b9b9b;">Pa (730)</th>
                    <th style="width:5%;background-color:#9b9b9b;">C1 %</th>
                    <th style="width:5%;background-color:#9b9b9b;">C2 %</th>
                    <th style="width:5%;background-color:#9b9b9b;">C3 %</th>
                    <th style="width:5%;background-color:#9b9b9b;">C4 %</th>
              </tr>
          </thead>
      </table>   
  </div>

<div>
    <table class="table table-bordered table-body">
      <tbody >
       	@foreach($detallepesoreport as $key => $value)
					<tr>
						<td style="width:2%;text-align:center;">
						   {{$loop->iteration}}                       
            </td>
						
            <td style="width:2%; text-align:center;">
							{{$value->serie}}
						</td>
            
            <td style="width:2%; text-align:center;">
							{{$value->codmadre}}	   
            </td>
            
            <td style="width:1%; text-align:center;">
              {{$value->nomenclatura}}
            </td>
            
            <td style="width:2%; text-align:center;">
               {!!$value->sexo==0? "H":"M" !!}
            </td>
            
            <td style="width:5%; text-align:center;">
              {{$value->pesoi}}
            </td>
            
            <td style="width:3%; text-align:center;">
              {{$value->pesodestete}}
            </td>
            <td style="width:2%; text-align:center;">
              {{$value->difdia}}
            </td>
            <td style="width:4%; text-align:center;">
              {{$value->pesoactual}}
            </td>
             <td style="width:4%; text-align:center;">
              {{round($value->gananciadepeso,3)}}
            </td>
            <td style="width:4%; text-align:center;"></td>
            <td style="width:4%; text-align:center;"></td>
            <td style="width:3%; text-align:center;"></td>
            <td style="width:3%; text-align:center;"></td>
            <td style="width:3%; text-align:center;"></td>
            <td style="width:3%; text-align:center;"></td>
            <td style="width:3%; text-align:center;"></td>
            <td style="width:4%; text-align:center;"></td>
            <td style="width:4%; text-align:center;"></td>
       </tr>
            @foreach($value->sgajusts as $item)
              <tr>
              	<td style="width:3%; text-align:center;"></td>
              	<td style="width:4%; text-align:center;"></td>
              	<td style="width:4%; text-align:center;"></td>
              	<td style="width:4%; text-align:center;"></td>
              	<td style="width:4%; text-align:center;"></td>
              	<td style="width:4%; text-align:center;"></td>
              	<td style="width:4%; text-align:center;"></td>
              	<td style="width:4%; text-align:center;"></td>
              	<td style="width:4%; text-align:center;"></td>
              	<td style="width:4%; text-align:center;"></td>
                  <td style="width: 4%; text-align:center;">
                    {{$item->difpeso}}
                  </td>
                  <td style="width:5%; text-align:center;">
                    {{$item->pa1}}
                  </td>
                  <td style="width:5%; text-align:center;">
                    {{$item->pa2}}
                  </td>
                  <td style="width:3%; text-align:center;">
                    {{$item->pa3}}
                  </td>
                  <td style="width:3%; text-align:center;">
                    {{$item->pa4}}
                  </td>
                  <td style="width:3%; text-align:center;"> 
                    {{$item->c1}}
                  </td>
                  <td style="width:4%; text-align:center;">
                    {{$item->c2}}
                  </td>
                  <td style="width:3%; text-align:center;">
                    {{$item->c3}}
                  </td>
                  <td style="width:3%; text-align:center;">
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
                            <th style="text-align: center; background-color:#FFF;">
                                {{$key}}
                            </th>
                            <th style="text-align: center; background-color:#FFF;">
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
                        <th style="text-align: left; background-color:#FFF;">
                            PESO DESTETE
                        </th>
                        <td style="text-align: center; background-color:#FFF;">
                            {{$promDestete}}
                        </td>
                    </tr>
                    <tr>
                        <th style="text-align: left; background-color:#FFF;">
                            DIF. DIAS
                        </th>
                        <td style="text-align: center; background-color:#FFF;">
                            {{$promDif}}
                        </td>
                    </tr>
                    <tr>
                        <th style="text-align: left; background-color:#FFF;">
                           PESO ACTUAL
                        </th>
                        <td style="text-align: center; background-color:#FFF;">
                           {{$promPesoAct}}
                        </td>
                    </tr>
                    <tr>
                        <th style="text-align: left; background-color:#FFF;">
                           GDP
                        </th>
                        <td style="text-align: center; background-color:#FFF;">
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
                        <th style="text-align: center; background-color:#FFF;">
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
                        <th style="text-align: center; background-color:#FFF;">
                            {{$value->nomenclatura}}
                        </th>
                        <th style="text-align: center; background-color:#FFF;">
                            {{$value->nombre_tipologia}}
                        </th>
                        
                    </tr>
                    @endforeach
                    
                </tbody>
            </table>
        </div>
    </div>
@stop
