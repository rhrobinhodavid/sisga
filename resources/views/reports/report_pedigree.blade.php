@extends('layouts.layouts')

@section('title', 'SISGA | Pedigree del Animal')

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
                        Reporte: Pedigree del Animal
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
                        Reporte: Pedigree del Animal
                    </th>
                    <th style="text-align:center; font-weight: 600; border: none;"> 
                        SISGA
                    </th>  
                </tr>
                @endif
                
                <tr>
                        <th style="text-align:left; border: none; background-color: #fff;">
                             
                        </th>
                        <th style="text-align:left; border: none; background-color: #fff;">
                           
                        </th>
                        <th style="text-align:center; padding-left: 5px; border: none; background-color: #fff;" > 
                           Fecha de Reporte: {{\Carbon\Carbon::parse($fechadereporte )->format('d-m-Y, h:m:s')}}
                        </th>
                </tr>
                <tr>
                        <th style="text-align:left; border: none; background-color: #fff;">
                            
                        </th>
                        <th colspan="2" style="text-align:left; border: none; background-color: #fff;">
                          
                        </th>
                </tr>
                
            </thead>
        </table>

    </div>
    <!--FIN DE CABECERA DEL REPORTE -->
<div>
    <br>
    <!-- Va una tabla con  --> 
        <table class="table table-bordered table-body"  style="border: solid 1px #000;">
            <thead class="title-table">
                <tr>
                  <th style="background-color: #fff; text-align:left;">Serie: {{$serie->serie}}</th>
                  <th style="background-color: #fff; text-align:left;">Lote: {{$serie->nombrelote}}</th>
                  <th style="background-color: #fff; text-align:left;">Fec. Nac: {{$serie->fnac}}</th>
                  <th style="background-color: #fff; text-align:left;">Sexo: {!!$serie->sexo==0? "H":"M"!!}</th>
                </tr>
                <tr>
                  <th style="background-color: #fff; text-align:left;">Raza: {{$razas->descripcion}}</th>
                  <th style="background-color: #fff; text-align:left;">Asociación (1):</th>
                  <th style="background-color: #fff; text-align:left;">Registro (1): {{$serie->reg_asoc}}</th>
                </tr>
                <tr>
                  <th style="background-color: #fff; text-align:left;">Peso al Nacer: {{$serie->pesoi}}</th>
                  <th style="background-color: #fff; text-align:left;">Peso D: {{$serie->pesodestete}}</th>
                  <th style="background-color: #fff; text-align:left;">Asociación (2):</th>
                  <th style="background-color: #fff; text-align:left;">Registro (2):</th>
                </tr>
                <tr>
                  <th style="background-color: #fff; text-align:left;">Últ GDP: {{$serie->ultgdp}}</th>
                  <th style="background-color: #fff; text-align:left;">Último Peso: {{$serie->pesoactual}}</th>
                  <th style="background-color: #fff; text-align:left;">Peso Ajustado 205 días: {{$serie->pa1}}</th>
                  <th style="background-color: #fff; text-align:left;">365 días: {{$serie->pa2}}</th>
                  <th style="background-color: #fff; text-align:left;">540 días: {{$serie->pa3}}</th>
                  <th style="background-color: #fff; text-align:left;">730 días: {{$serie->pa4}}</th>
                </tr>
            </thead>
        </table>    
    <br>    
    </div>
<div>
 <div class="row">
          <div class="col-md-12"> <!-- Col1 -->
            <div class="card">
                      <div class="card-header">
                      </div>
                      <!-- /.card-header -->
                      <div class="card-body">
                        <div class="family-tree">
                    <!--Serie -->      
                    <div class="tree-nodo">
                      <div class="tree-ejemplar nodo-serie" style="right: 54px;top: 172px;">
                        <p class="title-header title-nodo">Serie: {{$hijo}}</p>
                        <br>
                        <p class="title-header title-nodo">Reg. Nro: {{$reg_asocHijo}}</p>
                      </div>
                    </div>
                    <!--Padre -->
                    <div class="tree-nodo-padres">
                      <div class="tree-padres nodo-padres" style="top: 72px; right: 34px;">
                          <p class="title-header title-nodo">Padre:
                            @if(!empty($padre)) 
                          {{$padre}} 
                        @endif
                        </p>
                        <br>
                        <p class="title-header title-nodo">Reg. Nro: {{$cod_regPadre}}</p>
                      </div>
                      <div class="tree-padres nodo-padres" style="top: 224px; right: 34px;">
                          <p class="title-header title-nodo">Madre: 
                            @if(!empty($madre))
                          <a href="{{ route('fichaganado.editar', [$finca->id_finca, $madre]) }}">{{$madre}}</a> 
                        @endif
                          </p>
                          <br>
                          <p class="title-header title-nodo">Reg. Nro: {{$cod_regMadre}}</p>
                      </div>
                    </div>
                    <!--Abuelos -->
                    <div class="tree-nodo-abuelos">
                      <div class="tree-abuelos nodo-abuelos" style="top: 23px;right: 16px;">
                        <p class="title-header title-nodo">Padre: 
                          @if(!empty($abueloPa))
                          {{$abueloPa}}
                          @endif
                        </p>
                        <br>
                          <p class="title-header title-nodo">Reg. Nro: {{$cod_regAbueloPa}}</p>  
                      </div>
                      <div class="tree-abuelos nodo-abuelos" style="top: 66px;right: 16px;">
                        <p class="title-header title-nodo">Madre: 
                          @if(!empty($abuelaPa))
                        <a href="{{ route('fichaganado.editar', [$finca->id_finca, $abuelaPa]) }}">{{$abuelaPa}}</a> 
                        @endif
                        </p>
                        <br>
                          <p class="title-header title-nodo">Reg. Nro: {{$cod_regAbuelaPa}}</p>
                      </div>
                      <div class="tree-abuelos nodo-abuelos" style="top: 112px;right: 16px;">
                          <p class="title-header title-nodo">Padre: 
                            @if(!empty($abueloMa))
                          {{$abueloMa}}
                        @endif
                          </p>
                          <br>
                          <p class="title-header title-nodo">Reg. Nro: {{$cod_regAbueloMa}}</p>
                      </div>
                      <div class="tree-abuelos nodo-abuelos" style="top: 158px;right: 16px;">
                          <p class="title-header title-nodo">Madre: 
                            @if(!empty($abuelaMa))
                          <a href="#">{{$abuelaMa}}</a> 
                        @endif
                          </p>
                          <br>
                          <p class="title-header title-nodo">Reg. Nro: {{$cod_regAbuelaMa}}</p>
                      </div>
                    </div>

                    <!--Bisabuelos -->
                    <div class="tree-nodo-bisabuelos">
                      <div class="tree-bisabuelos nodo-bisabuelos">
                          <p class="title-header title-nodo">Padre:
                            @if(!empty($papaAbueloPa))
                          {{$papaAbueloPa}}
                        @endif
                          </p>
                          <br>
                          <p class="title-header title-nodo">Reg. Nro:{{$cod_regPapaAbueloPa}}</p>
                      </div>
                      <div class="tree-bisabuelos nodo-bisabuelos">
                          <p class="title-header title-nodo">Madre:
                            @if(!empty($mamaAbueloPa))
                          <a href="#">{{$mamaAbueloPa}}</a> 
                        @endif
                          </p>
                          <br>
                          <p class="title-header title-nodo">Reg. Nro: {{$cod_regMamaAbueloPa}}</p>
                      </div>
                      <div class="tree-bisabuelos nodo-bisabuelos">
                          <p class="title-header title-nodo">Padre:
                            @if(!empty($papaAbuelaPa))
                          {{$papaAbuelaPa}}
                        @endif
                          </p>
                          <br>
                          <p class="title-header title-nodo">Reg. Nro: {{$cod_regPapaAbuelaPa}}</p>
                      </div>
                      <div class="tree-bisabuelos nodo-bisabuelos">
                          <p class="title-header title-nodo">Madre:
                            @if(!empty($mamaAbuelaPa))
                          <a href="#">{{$mamaAbuelaPa}}</a> 
                        @endif
                          </p>
                          <br>
                          <p class="title-header title-nodo">Reg. Nro: {{$cod_regMamaAbuelaPa}}</p>
                      </div>
                      <div class="tree-bisabuelos nodo-bisabuelos">
                          <p class="title-header title-nodo">Padre:
                            @if(!empty($papaAbueloMa))
                          {{$papaAbueloMa}}
                        @endif
                          </p>
                          <br>
                          <p class="title-header title-nodo">Reg. Nro: {{$cod_regPapaAbueloMa}}</p>
                      </div>
                      <div class="tree-bisabuelos nodo-bisabuelos">
                          <p class="title-header title-nodo">Madre:
                            @if(!empty($mamaAbueloMa))
                            <a href="#">{{$mamaAbueloMa}}</a> 
                            @endif
                          </p>
                          <br>
                          <p class="title-header title-nodo">Reg. Nro: {{$cod_regMamaAbueloMa}}</p>
                      </div>
                      <div class="tree-bisabuelos nodo-bisabuelos">
                          <p class="title-header title-nodo">Padre:
                            @if(!empty($papaAbuelaMa))
                              {{$papaAbuelaMa}}
                            @endif
                          </p>
                          <br>
                          <p class="title-header title-nodo">Reg. Nro: {{$cod_regPapaAbuelaMa}}</p>
                      </div>
                      <div class="tree-bisabuelos nodo-bisabuelos">
                          <p class="title-header title-nodo">Madre:
                            @if(!empty($mamaAbuelaMa))
                            <a href="#">{{$mamaAbuelaMa}}</a> 
                            @endif
                          </p>
                          <br>
                          <p class="title-header title-nodo">Reg. Nro: {{$cod_regMamaAbuelaMa}}</p>
                      </div>
                    </div>  
                    </div>
                      </div>
                      <!-- /.card-body -->
                      <div class="card-footer clearfix">

                      </div>
                  </div>
          </div>
      </div>

</div>  

@stop
