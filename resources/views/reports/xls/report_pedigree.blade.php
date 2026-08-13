<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SISGA | Pedigree del Animal</title>
  
  <!--Estilos para el header -->
  <style >
        .title-nodo
        {
          text-align: left;
          font-size: 14px;
        }
        .title-membrete
        {
           font-size: 20px;
           font-weight: 500;
           text-align: left;
           margin-right: 470px; 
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
         .table-body
         {
            margin-right: auto;
            margin-left: auto;
            width: 100%;
         }

         .nodo-serie
        {
          height: 25px;
          margin-top: 10px
          margin-bottom:10px;
          border: 1px solid #eaeaea;
          border-radius: 3px;
          padding: 5px;
          text-align: center;
        }

        .nodo-padres
        {
          height: 25px;
          margin-top: 10px
          margin-bottom:10px;
          border: 1px solid #eaeaea;
          border-radius: 3px;
          padding: 5px;
          text-align: center;
        }
        .nodo-abuelos
        {
          height: 25px;
          margin-top: 10px
          margin-bottom:10px;
          border: 1px solid #eaeaea;
          border-radius: 3px;
          padding: 5px;
          text-align: center;
        }
        .nodo-bisabuelos
        {
          height: 25px;
          margin-top: 10px
          padding: 5px;
          text-align: center;
          margin-bottom: 10px;
          border: solid 1px #eaeaea;
          border-radius: 3px;
        }

        .div-vacio
        {
          height: 15px;
          margin-top: 10px
          margin-bottom:10px;
        }
        .enlace 
        {
          font-weight: 700;
        }

        .family-tree {
          width: 750px;
          display:block;
          margin: 30px auto;
        }

        .family-tree .tree-nodo {
          float:left;
          width: 25%;
          height: 260px;
          position:relative;
          /*margin-top: 20px;*/
        }

        .family-tree .tree-nodo-padres {
          float:left;
          width: 25%;
          height: 260px;
          position:relative;
          /*margin-top: 20px;*/
        }

        .family-tree .tree-nodo-abuelos {
          float:left;
          width: 25%;
          height: 260px;
          position:relative;
          /*margin-top: 20px;*/
        }

        .family-tree .tree-nodo-bisabuelos {
          float:left;
          width: 25%;
          height: 260px;
          position:relative;
          /*margin-top: 20px;*/

        }

        .family-tree .tree-ejemplar {
          width: 100%;
          height:50px;
          display: block;
          position:relative;
          border-right:1px solid gray;
          margin:20px 0;
        }

        .family-tree .tree-padres {
          width: 100%;
          height:50px;
          display: block;
          position:relative;
          margin:10px 0;
          border-right:1px solid gray;
        }
        .family-tree .tree-abuelos {
          width: 100%;
          height:50px;
          display: block;
          position:relative;
          margin:5px 0;
        }

        .family-tree p {
          line-height: normal;
          padding: 0 15px;
          width: 100%;
          position: absolute;
          /*top: 50%;*/
          transform: translateY(-50%);
          /*
          para asignar recuadro a cada nombre
          border:1px solid silver;
          eliminar los demás bordes
          */ 
        }

        .family-tree .tree-bisabuelos {
          width: 100%;
          height:45px;
          display: block;
          position:relative;
          /*margin:5px 0;*/
          border-left: 1px solid #808080;
        }
        /**********************************/
        /*
        * Estilos De la tabla
        */
        th
        {
            text-align: left;
            vertical-align: middle;
           /* border: 1px solid #eaeaea;
           /*
            background-color: #eaeaea;*/
            color: #333;
            margin-top: 150px;
            font-size: 14px;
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
                  <th >Serie: {{$serie->serie}}</th>
                  <th >Lote: {{$serie->nombrelote}}</th>
                  <th >Fec. Nac:
                    @if(!is_null($serie->fnac))
                      {{\Carbon\Carbon::parse($serie->fnac)->format('d-m-Y')}}
                    @endif
                    </th>
                  <th >Sexo: {!!$serie->sexo==0? "H":"M"!!}</th>
                </tr>
                <tr>
                  <th>Raza:{{$razas->descripcion}}</th>
                  <th>Asociación (1):</th>
                  <th>Registro (1): {{$serie->reg_asoc}}</th>
                </tr>
                <tr>
                  <th>Peso al Nacer: {{$serie->pesoi}}</th>
                  <th>Peso D: {{$serie->pesodestete}}</th>
                  <th>Asociación (2):</th>
                  <th>Registro (2):</th>
                </tr>
                <tr>
                  <th>Últ GDP: {{$serie->ultgdp}}</th>
                  <th>Último Peso: {{$serie->pesoactual}}</th>
                  <th>Peso Ajustado 205 días: {{$serie->pa1}}</th>
                  <th>365 días: {{$serie->pa2}}</th>
                  <th>540 días: {{$serie->pa3}}</th>
                  <th>730 días: {{$serie->pa4}}</th>
                </tr>
            </thead>  
            <tbody>
              
            </tbody>
        </table>
       <br> 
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
                              {{$madre}} 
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
                            {{$abuelaPa}} 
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
                              {{$abuelaMa}} 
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
                              {{$mamaAbueloPa}}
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
                              {{$mamaAbuelaPa}}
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
                              {{$mamaAbueloMa}}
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
                              {{$mamaAbuelaMa}}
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
</body>
</html>    
            
