@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop
 
@section('content')
<div class="container">
    <!--Mensajesr -->
    <div class="row">
        <div class="col">
      @if(session('msj')) 
         <div class="alert alert-success alert-dismissible fade show my-4" role="alert">
             <strong>¡Felicidades!</strong> {{ session('msj') }}
           <button type="button" class="close" data-dismiss="alert" aria-label="Close">
               <span aria-hidden="true">&times;</span>
           </button>
         </div>
      @endif
      @if(session('mesaj'))
     <div class="alert alert-warning alert-dismissible fade show my-4" role="alert">
         <strong>¡información!</strong> {{ session('mesaj') }}
       <button type="button" class="close" data-dismiss="alert" aria-label="Close">
           <span aria-hidden="true">&times;</span>
       </button>
     </div>
      @endif
      @error('id')
     <div class="alert alert-warning alert-dismissible fade show my-4" role="alert">
       <strong>Atención!</strong> La serie ya fue registrada.
       <button type="button" class="close" data-dismiss="alert" aria-label="Close">
         <span aria-hidden="true">&times;</span>
       </button>
     </div>
      @enderror
      @if(session('ext'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>¡Atención!</strong> {{ session('ext') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif
    </div>
    </div>
    <!--Fin bloque Mensaje -->
    <!--Botón Manga -->
    <div class="row">
        <!-- Button trigger modal -->
        <div class="col my-2">
            <!--<button type="button" class="btn btn-primary float-right  mr-2" data-bs-toggle="modal" data-bs-target="#mangaModal">
            <i class="fas fa-plus"></i> Contar Manga
            </button>-->
            
            <a href="{{route('vista_conteo_manga',[$finca->id_finca,$tc->id])}}" class="btn btn-primary float-right  mr-2"><i class="fas fa-plus"></i> Contar Manga</a>

            <button type="button" class="btn btn-primary float-right  mr-2" data-bs-toggle="modal" data-bs-target="#loteModal">
              <i class="fas fa-plus"></i> Lote
            </button>

            <button type="button" class="btn btn-primary float-right  mr-2" data-bs-toggle="modal" data-bs-target="#usuarioModal">
                <i class="fas fa-plus"></i> Habilitar Palpador
            </button>        
        </div>
    </div>      

    <!--row. search -->
    <div class="row">
        <fieldset  class="block-fieldset my-4">
            <!--Form-->
            <form method="GET" action="{{route ('tc.detalle',[$finca->id_finca,$tc->id]) }}" role="search"  class="form-trans">  
        @csrf
          <div class="row">
            <div class="col mb-2">
              <label class="col-form-label title-filed">Serie</label>
                <input type="text" id="buscaserie" name="serie" class="form-control" placeholder="Serie...">
            </div>
            <div class="col mb-2">
                <label class="col-form-label title-filed">Chip N°</label>  
                 <input type="text" name="chiptid" id="chiptid" class="form-control float-right" placeholder="Buscar N° de Chip">
            </div>
            <div class="col mb-2 tip">
                  <label class="col-form-label title-filed">Lote Estratégico</label>
                    <select class="form-select width-field" name="lote" aria-label="select example">
                      <option value="" selected>Seleccione una opción</option>
                        @foreach($loteEstrategico as $item)
                          <option value="{{$item->nombre_lote}}">{{$item->nombre_lote}}</option>
                        @endforeach()
                    </select>    
            </div>
            <div class="col mb-2 tip">
                  <label class="col-form-label title-filed">Tipología</label>
                    <select class="form-select width-field" name="tipo" aria-label="select example">
                      <option value="" selected>Seleccione una opción</option>
                        @foreach($tipologia as $item)
                          <option value="{{$item->id_tipologia}}"> {{$item->nombre_tipologia}}
                          </option>
                        @endforeach()
                    </select>    
            </div>
            <div class="col mb-2">
                  <div class="form-group">              
                      <button type="submit" class="btn alert-success float-left btn-ver">
                      <i class="fas fa-search"></i></button>
                  </div>
            </div>
          </div>  

        </form> 
            <!--/form --> 
        </fieldset>
    </div> 
    <!-- /search-->
    
    <div class="row">
        <!--Tabla1-->
        <fieldset  class="block-fieldset">
            <div class="row">
                @foreach($series as $item)
                    <table class="table my-2">
                        <thead  class="title-table">
                            <tr>
                                <th scope="col" style="text-align: center;">Serie</th>
                                <th scope="col" style="text-align: center;">Chip N°</th>
                                <th scope="col" style="text-align: center;">Sexo</th>
                                <th scope="col" style="text-align: center;">Edad</th>
                                <th scope="col" style="text-align: center;">Color</th>
                                    
                                <th scope="col" style="text-align: center;">Tipología</th>
                                <th scope="col" style="text-align: center;">C. Mad</th>
                                <th scope="col" style="text-align: center;">Lote</th>
                                <th scope="col" style="text-align: center;">IDA</th>
                                <th scope="col" style="text-align: center;">Estatus</th>
                            </tr>
                          </thead>
                        <tbody>
                            <tr  class="text-body-table">
                                <td style="width: 5%;text-align: center; font-weight: 400;">
                                    {{ $item->serie }}
                                </td>
                                <td style="width: 5%;text-align: center; font-weight: 400;">
                                    {{ $item->chipt_id }}
                                </td>
                                <td style="width: 5%;text-align: center; font-weight: 400;">                
                                    {!!$item->sexo?"M":"H" !!}
                                </td>
                                <td style="width: 5%;text-align: center; font-weight: 400;">
                                    {{ $item->year}}-{{ $item->monthstrans}}
                                    @if( !($item->destatado) )
                                        -{{ $item->daystrans}}
                                    @endif
                                </td>
                                <td style="width: 5%;text-align: center; font-weight: 400;">
                                    {{ $item->color_pelaje }}
                                </td>    
                                <td style="width: 5%; text-align: center; font-weight: 400;">
                                    {{ $item->tipo }}
                                    @if(!is_null($item->lprod))
                                      <strong>ORD</strong>
                                    @endif
                                    @if($item->sexo=="0") 
                                      @if( !is_null($item->fepre) && is_null($item->pre_culminada))
                                        <strong> {{$item->mesespre}} M - {{$item->masdias}} D</strong>
                                      @else
                                        [{{$item->idacal}}]
                                      @endif 
                                    @endif 
                                </td>
                                <td style="width: 8%;text-align: center; font-weight: 400;">
                                    {{ $item->codmadre}}
                                </td>
                                <td style="width: 8%;text-align: center; font-weight: 400;">
                                    {{ $item->nombrelote}}
                                </td>
                                <td style="width: 8%;text-align: center; font-weight: 400;">
                                    @if(is_null($item->pre_culminada))
                                        {{$item->intdiaabi}}
                                    @else
                                        {{$item->idacal}}
                                    @endif
                                </td>

                                <td style="width: 8%;text-align: center; font-weight: 700;" class="{!! $item->status==0? "text-danger":"text-success"!!}" >
                                    {!! $item->status==0? "Inactivo":"Activo"!!}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                @endforeach    
            </div>
         </fieldset>
        <!--/.End Table -->
        
        <!--Cuandro Pincipal para los Tab-->
        <!--@foreach($series as $item) @endforeach -->
        <fieldset  class="block-fieldset my-4">
            <div class="row my-2"> 
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item title-table" role="presentation">
                    <button class="nav-link active" id="ficha-tab" data-bs-toggle="tab" data-bs-target="#ficha-tab-pane" type="button" role="tab" aria-controls="ficha-tab-pane" aria-selected="true">Ficha de Ganado</button>
                  </li>
                    @if($item->sexo==0)
                      <li class="nav-item title-table" role="presentation">
                        <button class="nav-link" id="celo-tab" data-bs-toggle="tab" data-bs-target="#celo-tab-pane" type="button" role="tab" aria-controls="celo-tab-pane" aria-selected="false">Celo</button>
                      </li>
                      <li class="nav-item title-table" role="presentation">
                        <button class="nav-link" id="servicio-tab" data-bs-toggle="tab" data-bs-target="#servicio-tab-pane" type="button" role="tab" aria-controls="servicio-tab-pane" aria-selected="false">Servicio</button>
                      </li>
                      <li class="nav-item title-table" role="presentation">
                        <button class="nav-link" id="prenez-tab" data-bs-toggle="tab" data-bs-target="#prenez-tab-pane" type="button" role="tab" aria-controls="prenez-tab-pane" aria-selected="false">Preñez</button>
                      </li>
            
                       <li class="nav-item title-table" role="presentation">
                        <button class="nav-link" id="vientre-tab" data-bs-toggle="tab" data-bs-target="#vientre-tab-pane" type="button" role="tab" aria-controls="vientre-tab-pane" aria-selected="false">Manejo Vientre</button>
                      </li>
            
                      <li class="nav-item title-table" role="presentation">
                        <button class="nav-link" id="parto-tab" data-bs-toggle="tab" data-bs-target="#parto-tab-pane" type="button" role="tab" aria-controls="parto-tab-pane" aria-selected="false">Parto</button>
                      </li>
                      <li class="nav-item title-table" role="presentation">
                        <button class="nav-link" id="palpacion-tab" data-bs-toggle="tab" data-bs-target="#palpacion-tab-pane" type="button" role="tab" aria-controls="palpacion-tab-pane" aria-selected="false">Diag. de Preñez</button>
                      </li>
                    @endif

                    @if($montaSerie->count()>0)
                    <li class="nav-item title-table" role="presentation">
                        <button class="nav-link" id="monta-tab" data-bs-toggle="tab" data-bs-target="#monta-tab-pane" type="button" role="tab" aria-controls="monta-tab-pane" aria-selected="false">Inf. Monta</button>
                    </li>
                    @endif


                    <li class="nav-item title-table" role="presentation">
                    <button class="nav-link" id="trabajo-tab" data-bs-toggle="tab" data-bs-target="#trabajo-tab-pane" type="button" role="tab" aria-controls="trabajo-tab-pane" aria-selected="false">Trabajo de Campo</button>
                  </li>
                    @if($item->status==0)
                    <li class="nav-item title-table" role="presentation">
                        <button class="nav-link" id="salida-tab" data-bs-toggle="tab" data-bs-target="#salida-tab-pane" type="button" role="tab" aria-controls="salida-tab-pane" aria-selected="false">Info. Salida</button>
                    </li>
                    @endif
                    @if(!is_null($item->sgpartosncs))
                    <li class="nav-item title-table" role="presentation">
                        <button class="nav-link" id="gestacionnc-tab" data-bs-toggle="tab" data-bs-target="#gestacionnc-tab-pane" type="button" role="tab" aria-controls="gestacionnc-tab-pane" aria-selected="false">Gestación NC</button>
                    </li>
                    @endif
                    @if($item->sgabortos)
                    <li class="nav-item title-table" role="presentation">
                        <button class="nav-link" id="abortos-tab" data-bs-toggle="tab" data-bs-target="#abortos-tab-pane" type="button" role="tab" aria-controls="abortos-tab-pane" aria-selected="false">Info. Abortos</button>
                    </li>
                    @endif
                </ul>
                
                <!--Comienzan el contenido de los Tabs de consulta -->
                <div class="tab-content" id="myTabContent">
                    
                    <!-- Ficha Ganado Tabs -->
                    <div class="tab-pane fade show active" id="ficha-tab-pane" role="tabpanel" aria-labelledby="ficha-tab" tabindex="0">
                        <div class="container">
                            <div class="row">
                                <fieldset class="block-fieldset my-2">
                                    <table class="table table-bordered my-2">
                                        <thead>
                                            <tr>
                                              <th style="text-align: center; font-size: 12px;">
                                                 F. Nac.
                                              </th>
                                              <th style="text-align: center; font-size: 12px;">
                                                F. Reg.
                                              </th>
                                              <th style="text-align: center;  font-size: 12px;">
                                                Raza
                                              </th>
                                              <th style="text-align: center;  font-size: 12px;">
                                                C.C
                                              </th>
                                              <th style="text-align: center;  font-size: 12px;">
                                                Cód. Reg.
                                              </th>
                                              <th style="text-align: center;  font-size: 12px;">
                                                Procedencia
                                              </th>
                                              <th style="text-align: center;  font-size: 12px;">
                                                Cód. Padre
                                              </th>
                                              <th style="text-align: center;  font-size: 12px;">
                                                Nro. Monta
                                              </th>
                                              @foreach($series as $item)
                                              @if( ($item->sexo==0) && ($item->destatado==1) )
                                                <th style="text-align: center;  font-size: 12px;">
                                                  Nro. Parto
                                                </th>
                                                <th style="text-align: center;  font-size: 12px;">
                                                  Nro. Aborto
                                                </th>
                                                <th style="text-align: center;  font-size: 12px;">
                                                  Nro. Parto NC
                                                </th>
                                                <th style="text-align: center;  font-size: 12px;">
                                                  F. Ult. Parto
                                                </th>
                                                <th style="text-align: center;  font-size: 12px;">
                                                  Últ. Aborto
                                                </th>
                                                <th style="text-align: center;  font-size: 12px;">
                                                  Últ. Gestación NC
                                                </th>
                                              @endif 
                                              @endforeach 
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($series as $item)
                                              <tr class="text-body-table">
                                                <td style="text-align:center;">
                                                  @if(! is_null($item->fnac) )
                                                    {{\Carbon\Carbon::parse($item->fnac)->format('d-m-Y')}}
                                                  @endif
                                                  
                                                </td>
                                                <td style="text-align:center;">
                        
                                                  @if(! is_null($item->fecr) )
                                                    {{\Carbon\Carbon::parse($item->fecr)->format('d-m-Y')}}
                                                  @endif
                                                  
                                                </td>
                                                <td style="text-align:center;">
                                                     {{$item->nombreraza}}
                                                </td>
                                                <td style="text-align:center;">
                                                     {{$item->nombre_condicion}}
                                                </td>
                                                <td style="text-align:center;">
                                                     {{$item->reg_asoc}}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{$item->procede}}
                                                </td>
                                                <td style="text-align:center;">
                                                  @if(!is_null($item->codpadre))
                                                    {{$item->codpadre}}
                                                  @else
                                                    {{$item->pajuela}}
                                                  @endif  
                                                </td>
                                                <td style="text-align:center;">
                                                  {{$item->nro_monta}}
                                                </td>
                                                @if( ($item->sexo==0) && ($item->destatado==1) )
                                                <td style="text-align:center;">
                                                  {{$item->nparto}}
                                                </td>
                                                <td style="text-align:center;">
                                                  {{$item->abort}}
                                                </td>
                                                <td style="text-align:center;">
                                                  {{$item->npartonc}}
                                                </td>
                                                <td style="text-align:center;">
                                                  @if(! is_null($item->fecup) )
                                                    {{\Carbon\Carbon::parse($item->fecup)->format('d-m-Y')}}
                                                  @endif
                                                </td>
                                                <td style="text-align:center;">
                                                  @if(! is_null($vlrultAborto) )
                                                    {{\Carbon\Carbon::parse($vlrultAborto)->format('d-m-Y')}}
                                                  @endif
                                                </td>
                                                 <td style="text-align:center;">
                                                  @if(! is_null($vlrultGestacionNC) )
                                                    {{\Carbon\Carbon::parse($vlrultGestacionNC)->format('d-m-Y')}}
                                                  @endif
                                                </td>
                                                @endif
                                              </tr>
                                            @endforeach  
                                      </tbody>
                                    </table>
                                </fieldset>

                                <fieldset class="block-fieldset my-2 table-responsive "  style="height:252px;">
                                    <div class="row">
                                        <table class="table table-bordered my-2 table-head-fixed">
                                            <thead>
                                          <tr class="text-body-table">
                                            <th>
                                              Nro. Cría: {{$countCria}}
                                            </th>
                                          </tr>
                                          <tr class="text-body-table">
                                            <th style="text-align:center;">
                                              Crías Serie
                                            </th>
                                            <th style="text-align:center;">
                                              Tipología
                                            </th>
                                            <th style="text-align:center;">
                                              Peso Actual
                                            </th>
                                            <th style="text-align:center;">
                                              P. Destete
                                            </th>
                                            <th style="text-align:center;">
                                              Edad
                                            </th>
                                          </tr>
                                        </thead>
                                            <tbody>
                                                 @foreach($criaSeriePrima as $value)
                                                <tr class="text-body-table">
                                                  <td style="text-align:center;">
                                                    {{$value->serie}}
                                                  </td>
                                                   <td style="text-align:center;">
                                                    {{$value->tipo}}
                                                  </td>
                                                   <td style="text-align:center;">
                                                    {{$value->pesoactual}}
                                                  </td>
                                                   <td style="text-align:center;">
                                                    {{$value->pesodestete}}
                                                  </td>
                                                   <td style="text-align:center;">
                                                    {{$value->edad}}
                                                  </td>
                                            </tr>
                                                @endforeach
                                        </tbody>
                                            <tfoot>
                                          <tr class="text-body-table">
                                            <td colspan="2" style="text-align:center; font-weight: 700;">
                                              Promedios
                                            </td>
                                            <td style="text-align:center; font-weight: 700;">
                                              {{round($avgPeso,2)}}
                                            </td>
                                            <td style="text-align:center; font-weight: 700;">
                                              {{round($avgPesoDestete,2)}}
                                            </td>
                                          </tr>
                                        </tfoot>
                                        </table>
                                    </div>
                                </fieldset>

                                <fieldset class="block-fieldset my-2 table-responsive " style="height:150px;">
                                    <table class="table table-bordered my-2 table-head-fixed">
                                        <thead>
                                            <tr class="text-body-table">
                                              <th style="text-align:center;">
                                                Fecha Pesaje
                                              </th>
                                              <th style="text-align:center;">
                                                Peso
                                              </th>
                                              <th style="text-align:center;">
                                                GDP
                                              </th>
                                              <th style="text-align:center;">
                                                Días
                                              </th>
                                              <th style="text-align:center;">
                                                Dif Días
                                              </th>
                                              <th style="text-align:center;">
                                                Destete
                                              </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if($pesoSerie->count()>0)
                                              @foreach($pesoSerie as $vp)
                                                
                                                <tr class="text-body-table">
                                                  <td style="text-align:center;">
                                                     @if(! is_null($vp->fecha) )
                                                        {{\Carbon\Carbon::parse($vp->fecha)->format('d-m-Y')}}
                                                      @endif
                                                  </td>
                                                  <td style="text-align:center;">
                                                    {{$vp->peso}}
                                                  </td>
                                                  <td style="text-align:center;">
                                                    {{$vp->gdp}}
                                                  </td>
                                                  <td style="text-align:center;">
                                                    {{$vp->dias}}
                                                  <td style="text-align:center;">
                                                    {{$vp->difdia}}
                                                  </td>
                                                  <td style="text-align:center;">
                                                    {!!$vp->destetado==0? "No":"Si"!!}
                                                  </td>
                                                </tr>
                                              @endforeach
                                            @else
                                                <tr class="text-body-table"> 
                                                  <td colspan="6" style="text-align:center; font-size: 12px; font-weight: 600;" class="alert-primary"> Esta serie no posee registro de peso </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>  
                                </fieldset>
                            </div> <!--/.row-->
                        </div>
                    </div>
                    <!--/.Ficha ganado Tabs -->
                    
                    <!--Creamos la Ficha  -->   
                    @if($item->sexo==0)
                        <!--Celos -->
                        <div class="tab-pane fade" id="celo-tab-pane" role="tabpanel" aria-labelledby="celo-tab" tabindex="0">
                            <fieldset class="block-fieldset my-2 table-responsive" style="height:160px;">
                              <table class="table table-bordered my-2 table-head-fixed">
                                <thead>
                                  <tr class="text-body-table">
                                    <th style="text-align:center;">
                                      Fecha
                                    </th>
                                    <th style="text-align:center;">
                                      Días
                                    </th>
                                    <th style="text-align:center;">
                                      Resp
                                    </th>
                                    <th style="text-align:center;">
                                      Próximo Celo
                                    </th>
                                    <th style="text-align:center;">
                                      IDA
                                    </th>
                                    <th style="text-align:center;">
                                      ¿Es temporada?
                                    </th>
                                  </tr>
                                </thead>
                                <tbody>
                                  @if($celoSerie->count()>0)
                                    @foreach($celoSerie as $vp)
                                      
                                      <tr class="text-body-table">
                                        <td style="text-align:center;">
                                           @if(! is_null($vp->fechr) )
                                              {{\Carbon\Carbon::parse($vp->fechr)->format('d-m-Y')}}
                                            @endif
                                        </td>
                                        <td style="text-align:center;">
                                          {{$vp->dias}}
                                        </td>
                                        <td style="text-align:center;">
                                          {{$vp->resp}}
                                        </td>
                                        <td style="text-align:center;">
                                          {{$vp->fecestprocel}}
                                        <td style="text-align:center;">
                                          {{$vp->intdiaabi}}
                                        </td>
                                        <td style="text-align:center;">
                                          {!!$vp->estemporada==0? "No":"Si"!!}
                                        </td>
                                      </tr>
                                    @endforeach
                                  @else
                                  <tr class="text-body-table"> 
                                    <td colspan="6" style="text-align:center; font-size: 12px; font-weight: 600;" class="alert-primary"> Esta serie no posee registro de celo </td>
                                  </tr>
                                  @endif
                                </tbody>
                              </table>  
                            </fieldset>
                        </div>
                        <!--Celos -->
                        
                        <!--Servicio -->
                        <div class="tab-pane fade" id="servicio-tab-pane" role="tabpanel" aria-labelledby="servicio-tab" tabindex="0"> 
                             <fieldset class="block-fieldset my-2 table-responsive" style="height:160px;">
                                <table class="table table-bordered my-2 table-head-fixed">
                                  <thead>
                                    <tr class="text-body-table">
                                      <th style="text-align:center;">
                                        Fecha
                                      </th>
                                      <th style="text-align:center;">
                                        Nro. Servicios
                                      </th>
                                      <th style="text-align:center;">
                                        Resp
                                      </th>
                                      <th style="text-align:center;">
                                        Toro | Pajuela
                                      </th>
                                      <th style="text-align:center;">
                                        C. Paj
                                      </th>
                                      <th style="text-align:center;">
                                        IES
                                      </th>
                                      <th style="text-align:center;">
                                        T. Serv (Días)
                                      </th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    @if($servicioSerie->count()>0)
                                      @foreach($servicioSerie as $vp)
                                        
                                        <tr class="text-body-table">
                                          <td style="text-align:center;">
                                             @if(! is_null($vp->fecha) )
                                                {{\Carbon\Carbon::parse($vp->fecha)->format('d-m-Y')}}
                                              @endif
                                          </td>
                                          <td style="text-align:center;">
                                            {{$vp->snro}}
                                          </td>
                                          <td style="text-align:center;">
                                            {{$vp->nomi}}
                                          </td>
                                          <td style="text-align:center;">
                                            {!!$vp->toro<>null? $vp->toro:$vp->paju !!}
                                          <td style="text-align:center;">
                                            {{$vp->cant_paju}}
                                          </td>
                                          <td style="text-align:center;">
                                            {{$vp->iers}}
                                          </td>
                                           <td style="text-align:center;">
                                            {!!$vp->serv_time==null? $vp->tiempo_servicio : $vp->serv_time!!}
                                          </td>
                                        </tr>
                                      @endforeach 
                                    @else
                                    <tr class="text-body-table"> 
                                      <td colspan="7" style="text-align:center; font-size: 12px; font-weight: 600;" class="alert-primary"> Esta serie no posee servicios registrados </td>
                                    </tr>
                                    @endif
                                  </tbody>
                                </table>  
                            </fieldset>
                        </div>
                        <!--/.Servicios -->
                    
                        <!--Preñez -->
                        <div class="tab-pane fade" id="prenez-tab-pane" role="tabpanel" aria-labelledby="prenez-tab" tabindex="0">      
                            <fieldset class="block-fieldset my-2 table-responsive" style="height:160px;"> 
                                <table class="table table-bordered my-2 table-head-fixed">
                                  <thead>
                                     <tr class="text-body-table">
                                      <th scope="col" style="text-align: center;">F. Registro</th>
                                      <th scope="col" style="text-align: center;">F. E. Preñez</th>
                                      <th scope="col" style="text-align: center;">F. A. Secado</th>
                                      <th scope="col" style="text-align: center;">F. A. Parto</th>
                                      <th scope="col" style="text-align: center;">Toro/Pajuela</th>
                                      <th scope="col" style="text-align: center;">IDA</th>
                                      <th scope="col" style="text-align: center;">IERP</th>
                                      <th scope="col" style="text-align: center;">Estatus</th>
                                      <th scope="col" style="text-align: center;">Razón</th>
                                      <th scope="col" style="text-align: center;">Tiempo Preñez</th>
                                      <th scope="col" style="text-align: center;">Temporada</th>
                                      <th scope="col" style="text-align: center;">P. Toros</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    @if($prenezSerie->count()>0)
                                      @foreach($prenezSerie as $item)
                                        <tr class="text-body-table">
                                          <td style="text-align: center;">
                                            {{\Carbon\Carbon::parse($item->fregp )->format('d-m-Y')}}
                                          </td>
                                          <td style="text-align: center;">
                                            {{\Carbon\Carbon::parse($item->fepre)->format('d-m-Y')}}
                                          </td>
                                          <td style="text-align: center;">
                                            {{\Carbon\Carbon::parse($item->fecas)->format('d-m-Y')}}
                                          </td>
                                          <td style="text-align: center;">
                                            {{\Carbon\Carbon::parse($item->fecap)->format('d-m-Y')}}
                                          </td>
                                          <td style="text-align: center;">
                                            {!! !is_null($item->toropaj)? $item->toropaj: $item->torotemp !!}
                                          </td>
                                           <td style="text-align: center;">
                                            {{ $item->intdiaabi }}
                                          </td>
                                          <td style="text-align: center;">
                                              {{ $item->intestpar }}
                                          </td>
                                          <td class="
                                           @if(is_null($item->pre_culminada))
                                            text-warning
                                           @endif
                                           @if(!(is_null($item->pre_culminada)) and ($item->pre_culminada==0) )
                                            text-danger
                                           @endif
                                           @if(!(is_null($item->pre_culminada)) and ($item->pre_culminada==1) )
                                            text-success
                                           @endif
                                            " style="font-weight:600;">
                                           @if(is_null($item->pre_culminada))
                                            Activa
                                           @endif
                                           @if(!(is_null($item->pre_culminada)) and ($item->pre_culminada==0) )
                                            No Culminada
                                           @endif
                                           @if(!(is_null($item->pre_culminada)) and ($item->pre_culminada==1) )
                                            Culminada
                                           @endif 
                                          </td>
                                          <td>
                                            @if(is_null($item->pre_culminada))
                                                                    -
                                            @endif
                                            @if(!(is_null($item->pre_culminada)) and ($item->pre_culminada==0) )
                                                
                                                @if($item->razon=="NC")
                                                    PNC
                                                @else
                                                    {{$item->razon}}        
                                                @endif
                                            @endif
                                            @if(!(is_null($item->pre_culminada)) and ($item->pre_culminada==1) )
                                              -
                                            @endif 
                                          </td>
                                          <td style="text-align: center;">                            
                                            @if(is_null($item->pre_culminada))
                                                @if(!is_null($item->dias_prenez))
                                                    {{$item->diasprenada}} (D)
                                                @endif

                                                @if(!is_null($item->mesespre))
                                                    {{$item->mesesprenada}} (M)
                                                @endif
                                            @else
                                                {{$item->dias_prenez}} (D) | {{$item->mesespre}} (M)
                                            @endif
                                          </td>
                                          <td style="text-align: center;">
                                            {!!$item->estemporada?"Si":"No"!!}
                                          </td>
                                          <td style="text-align: center;">
                                            {{$item->data}}
                                          </td>
                                        </tr>
                                      @endforeach
                                    @else
                                    <tr class="text-body-table">
                                       <td colspan="11" class="alert-primary" style="text-align:center;" >
                                          Esta serie no posee registros de preñez
                                       </td>
                                    </tr>  
                                    @endif  
                                  </tbody>
                                </table>   
                            </fieldset>
                        </div>
                        <!--/Preñez -->
                        
                        <!--Manejo de vientre -->
                        <div class="tab-pane fade" id="vientre-tab-pane" role="tabpanel" aria-labelledby="vientre-tab" tabindex="0">   
                            <fieldset class="block-fieldset my-2 table-responsive" style="height:280px;">  
                                <table class="table table-bordered my-2 table-head-fixed">
                                  @if($mvmadres->count()>0)

                                    @foreach($mvmadres as $vientre)   
                                      <thead>
                                       
                                      </thead>
                                      <!-- Creamos la tabla de los hijos-->
                                      <tbody>
                                         
                                        <!--filas de relleno -->
                                        <tr></tr>
                                          <tr class="text-body-table">
                                            
                                              <th colspan="2" style="text-align: left; font-size: 12px !important;">Parto Reg.: {{$vientre->nparto}}</th>
                                              <th style="text-align: left; font-size: 12px !important; width: 9%;">N°. Aborto: {{$vientre->nabortoreport}}</th>
                                              <th style="text-align: left; font-size: 12px !important; width: 15%;">F. Nac.: 
                                                  @if ( !is_null($vientre->fnac) )
                                                      {{\Carbon\Carbon::parse($vientre->fnac)->format('d-m-Y')}}
                                                  @endif
                                              </th>
                                              <th style="text-align: left; font-size: 12px !important; width: 18%;">F. Apróx Parto: 
                                                  @if( !is_null($vientre->fecaproxparto) )
                                                      {{\Carbon\Carbon::parse($vientre->fecaproxparto)->format('d-m-Y')}}
                                                  @endif
                                              </th>
                                              <th style="text-align: left; font-size: 12px !important; width:11%;">N°. Preñez NC: {{$vientre->npartonc}}</th>
                                               <th colspan="3" style="text-align: left; font-size: 12px !important; width: 10%;">M. Preñez: {!!$vientre->mesesprenada>$tG? "" : $vientre->mesesprenada !!} </th>
                                          </tr>
                                          <tr class="text-body-table">
                                            <th colspan="3" style="text-align: left; font-size: 12px !important;">Observación: {{$vientre->observa}}</th> 
                                            <th style="text-align: left; font-size: 12px !important; width: 0%;">IDA: 
                                            @if(is_null($vientre->pre_culminada))
                                                {{$vientre->intdiaabi}}
                                            @else
                                                {{$vientre->ida}}
                                            @endif    
                                            </th>         
                                            <th style="text-align: left; font-size: 12px !important; width: 0%;">A-M: 
                                                  @if($vientre->edad==null)
                                                  {{$vientre->anho}} - {{$vientre->mes}}
                                                  @else
                                                   {{$vientre->edad}}
                                                  @endif
                                            </th>
                                            <th colspan="2" style="text-align: left; font-size: 12px !important;">Lote: {{$vientre->nombrelote}}</th>
                                            <th  colspan="4" style="text-align: left; font-size: 12px !important; width: 15%;">N° Serv.: {{$vientre->nservi}}</th>
                                              
                                          </tr>
                                          <!--filas de relleno -->
                                          <tr></tr>
                                          <!--Fin de Filas de Relleno-->

                                          <!--Cabeceras Columnas -->
                                          <tr class="text-body-table">
                                              <th style="text-align: center; font-size: 10px !important; width: 2%;"></th>
                                              <th style="text-align: center; font-size: 11px !important; width: 10%;">Caso</th>
                                              <th style="text-align: center; font-size: 11px !important; width: 7%;">Serie</th>
                                              <th colspan="2" style="text-align: center; font-size: 11px !important; width: 7%;">Tipo</th>
                                              <th style="text-align: center; font-size: 11px !important; width: 7%;">Peso Destete</th>
                                              <th style="text-align: center; font-size: 11px !important; width: 7%;">Padre</th>
                                              <th colspan="2" style="text-align: center; font-size: 11px !important; width: 10%;">Fecha Parto / Aborto</th>
                                              <th style="text-align: center; font-size: 11px !important;">IEE</th>
                                              <th style="text-align: center; font-size: 11px !important;">IEP</th>
                                          </tr>    
                                          <!-- foreach -->
                                       
                                          @foreach($vientre->sgmv1s as $cria)
                                            @if(($cria->caso<>"PREÑ"))
                                                <tr>
                                                    <td style="text-align: center; font-size: 12px !important;">
                                                        @foreach($infoCria as $inf)
                                                           
                                                                @if(($inf->serie==$cria->serie_hijo) )
                                                                    
                                                                    @if( ($inf->status==0) and (str_contains($inf->motivo,'Muerte')))
                                                                        <span>+</span>
                                                                    @elseif(($inf->status==0) and !(str_contains($inf->motivo,'Muerte')))
                                                                        <span>x</span>
                                                                    @endif

                                                                @endif
                                                           
                                                       @endforeach
                                                    </td>
                                                    <td style="text-align:center; text-transform: uppercase; font-size: 12px;">
                                                        {!!$cria->caso=="PREÑ"?"":$cria->caso!!}
                                                    </td>
                                                    <td style="text-align:center; font-size: 12px;">
                                                        {{$cria->serie_hijo}}                                                 
                                                    </td>
                                                    <td colspan="2" style="text-align:center; width: 7%; font-size: 12px;">
                                                        @foreach($infoCria as $inf)
                                                            @if(($inf->serie == $cria->serie_hijo) )
                                                                {{ $inf->tipoactual }}
                                                            @endif
                                                        @endforeach
                                                    </td>

                                                    <td  style="text-align:center; width: 7%; font-size: 12px;">
                                                       @foreach($infoCria as $inf)
                                                            @if(($inf->serie==$cria->serie_hijo) )
                                                                {{$inf->pesodestete}}
                                                            @endif
                                                       @endforeach
                                                    </td>

                                                    <td  style="text-align:center; width: 7%; font-size: 12px">
                                                        {{$cria->codpadre}}
                                                        {{$cria->pajuela}}
                                                    </td>

                                                    <td colspan="2"  style="text-align:center; width: 10%; font-size: 12px;">
                                                        @if( !is_null($cria->fecha) )
                                                            {{\Carbon\Carbon::parse($cria->fecha)->format('d-m-Y')}}
                                                        @endif
                                                    </td>
                                                    <td style="text-align:center; font-size: 12px;">
                                                  
                                                        @foreach($vientre->sgdatosvidas as $datoVida)
                                                            @if ( ($datoVida->seriem == $vientre->serie) && ($datoVida->serieh == $cria->serie_hijo) )
                                                                 {{$datoVida->iee}}
                                                            @endif
                                                        @endforeach

                                                    </td>
                                                    <td style="text-align:center; font-size: 12px;">
                                                  
                                                        @foreach($vientre->sgdatosvidas as $datoVida)
                                                            @if ( ($datoVida->seriem == $vientre->serie) && ($datoVida->serieh == $cria->serie_hijo) )
                                                                 {{$datoVida->ientpar}}
                                                            @endif
                                                        @endforeach
                                                    </td>        
                                                </tr>
                                            @endif    
                                          @endforeach
                                          <!-- EndForeach -->

                                         
                                                 
                                          <tr class="text-body-table">
                                              <th colspan="2" style="background-color: #c2c0c0;">Nro. Crías: {{$nroCria}} </th>
                                              <th colspan="3" style="background-color: #c2c0c0;">PROMEDIOS</th>
                                              <td style="text-align: center; background-color: #c2c0c0;"><strong>{{$pD}}</strong></td>
                                              <td></td>
                                              <td></td>
                                              <td></td>
                                              
                                              <td style="text-align: center; background-color: #c2c0c0;">
                                                <strong>
                                                @foreach($promIEE as $keyIEE => $valueIEE)
                                                    {{round($valueIEE,2)}}
                                                @endforeach 
                                               </strong>
                                              </td>
                                              <td style="text-align: center; background-color: #c2c0c0;">
                                                <strong>
                                                    @foreach($promIEP as $keyIEP => $valueIEP)
                                                        {{round($valueIEP,2)}}
                                                    @endforeach 
                                                </strong>
                                              </td> 
                                          </tr>
                                             
                                      </tbody>
                                    
                                    @endforeach
                                  @else
                                  <tr>
                                    <td colspan="7" style="text-align:center; font-weight: 700; font-size: 12px;" class="alert-primary"> Esta serie no posee registros</td>
                                  </tr>  
                                  @endif
                                </table>
                            </fieldset>
                        </div>
                        <!--/Manejo de vientre -->
                        
                        <!--/parto -->
                        <div class="tab-pane fade" id="parto-tab-pane" role="tabpanel" aria-labelledby="parto-tab" tabindex="0"> 
                            <fieldset class="block-fieldset my-2 table-responsive" style="height:280px;">
                                <table class="table table table-bordered my-2 table-head-fixed">
                                    <thead>
                                      @if($partos->count()>0)
                                        @foreach($partos as $parto)
                                    
                                       <tr class="text-body-table">
                                           <th colspan="3">
                                               F. de Parto: 
                                               @if(!is_null($parto->fecpar))
                                                {{\Carbon\Carbon::parse($parto->fecpar)->format('d-m-Y')}}
                                               @endif
                                           </th>
                                           <th colspan="2">
                                              Padre: 
                                               @if(!is_null($parto->toropaj))
                                                    {{$parto->toropaj}}
                                               @elseif (!is_null($parto->torotemp))
                                                    {{$parto->torotemp}}
                                               @else
                                                    {{$parto->codtp}}
                                               @endif
                                           </th>
                                           <th colspan="4">
                                             Observación: {{$parto->obspar}} 
                                           </th>
                                       </tr>
                                       <tr class="text-body-table">
                                           <th>
                                               
                                           </th>
                                           <th style="text-align:center;">
                                              Serie 
                                           </th>
                                           <th style="text-align:center;">
                                              Sexo 
                                           </th>
                                           <th style="text-align:center;">
                                              C.C
                                           </th>
                                           <th style="text-align:center;">
                                              Pesp I.
                                           </th>
                                           <th style="text-align:center;">
                                              Raza
                                           </th>
                                           <th style="text-align:center;">
                                              IEP
                                           </th>
                                           <th style="text-align:center;">
                                             Causa
                                           </th>
                                           <th style="text-align:center;">
                                             Observación Parto
                                           </th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="text-body-table"> <!--Cria 1-->
                                            <td style="text-align:center;">
                                                {!!$parto->becer!==null?"<strong>Cría 1</strong>":""!!}
                                            </td>
                                            <td style="text-align:center;"> 
                                                {{$parto->becer}}
                                            </td>
                                            <td style="text-align:center;">                                
                                                @if(is_null($parto->sexo))

                                                @elseif($parto->sexo==0)
                                                H
                                                @elseif($parto->sexo==1)
                                                M
                                                @endif
                                            </td>
                                            <td style="text-align:center;">
                                                {{$parto->edobece}}
                                            </td>
                                            <td style="text-align:center;">
                                                {{$parto->pesoib}}
                                            </td>
                                            <td style="text-align:center;">
                                                @if (!($parto->becer==null) or !empty($parto->becer) )
                                                    {{$parto->razabe}}
                                                @endif
                                            </td>
                                            <td style="text-align:center;">
                                                {!!$parto->becer!==null?"$parto->ientpar":""!!}
                                            </td>
                                            <td style="text-align:center;">
                                                {{$parto->causanm}}
                                            </td>
                                            <td style="text-align:center;">
                                                {{$parto->obsernm}}
                                            </td>

                                        </tr>
                                        <tr class="text-body-table"><!--Cria 2-->
                                            <td style="text-align:center;"> 
                                                {!!$parto->becer1!==null?"<strong>Cría 2</strong>":""!!}
                                            </td>
                                            <td style="text-align:center;"> 
                                                {{$parto->becer1}}
                                            </td>
                                            <td style="text-align:center;">
                                                @if(is_null($parto->sexo1))

                                                @elseif($parto->sexo1==0)
                                                H
                                                @elseif($parto->sexo1==1)
                                                M
                                                @endif
                                            </td>
                                            <td style="text-align:center;">
                                                {{$parto->edobece1}}
                                            </td>
                                            <td style="text-align:center;">
                                                {{$parto->pesoib1}}
                                            </td>
                                            <td style="text-align:center;">
                                                @if (!($parto->becer1==null) or !empty($parto->becer1) )
                                                    {{$parto->razabe}}
                                                @endif
                                            </td>

                                            <td style="text-align:center;">
                                                {!!$parto->becer1!==null?"$parto->ientpar":""!!}
                                            </td>
                                            <td style="text-align:center;">
                                                {{$parto->causanm1}}
                                            </td>
                                            <td style="text-align:center;">
                                                {{$parto->obsernm1}}
                                            </td>
                                        </tr> 
                                        @endforeach
                                      @else
                                        <tr class="text-body-table">
                                          <td style="text-align:center; font-size: 12px; font-weight: 700;" class="alert-primary">
                                              No posee registro de partos
                                          </td>
                                        </tr>  
                                      @endif  
                                    </tbody>
                                </table>
                            </fieldset>
                        </div>
                        <!--/parto -->
                        
                        <!--Palpacion -->
                        <div class="tab-pane fade" id="palpacion-tab-pane" role="tabpanel" aria-labelledby="palpacion-tab" tabindex="0"> 
                            <fieldset class="block-fieldset my-2 table-responsive" style="height:240px;">
                                <table class="table table table-bordered my-2 table-head-fixed">
                                    <thead>
                                    </thead>
                                    <tbody>
                                      @if($seriesPalpa->count()>0)
                                      @foreach($seriesPalpa as $key => $value)
                                        <tr class="text-body-table">
                                        <td style="text-align:left; font-weight: 700;">
                                          Palpador: {{$key}}
                                        </td>
                                        </tr>
                                        <tr class="text-body-table">
                                         <th style="text-align:center;">
                                            # 
                                         </th>
                                         <th style="text-align:center;">
                                            Serie 
                                         </th>
                                         <th style="text-align:center;">
                                            F. Palpación
                                         </th>
                                         <th style="text-align:center;">
                                            Diagnóstico
                                         </th>
                                         <th style="text-align:center;">
                                            Lote
                                         </th>
                                         <th style="text-align:center;">
                                            Patología
                                         </th>
                                         <th style="text-align:center;">
                                            Evaluación
                                         </th>
                                        </tr>
                                        
                                        @foreach($value as $item)
                                          <tr class="text-body-table">
                                            <td style="text-align:center;"> 
                                                {{$loop->iteration}}
                                            </td>
                                            <td style="text-align:center;"> 
                                                {{$item->serie}}
                                            </td>
                                            <td style="text-align:center;">
                                                @if(!is_null($item->fechr))
                                                    {{\Carbon\Carbon::parse($item->fechr)->format('d-m-Y')}}
                                                @endif
                                            </td>
                                            <td style="text-align:center;">
                                                {{$item->nombre}}
                                            </td>
                                            <td style="text-align:center;">
                                                {{$item->nombrelote}}
                                            </td>
                                            <td style="text-align:center;">
                                                {{$item->patologia}}
                                            </td>
                                            <td style="text-align:center;">
                                                {{$item->eval}}
                                            </td>
                                          </tr>
                                        @endforeach
                                      @endforeach
                                      @else
                                      <tr class="text-body-table">
                                        <td style="text-align:center; font-size: 12px; font-weight: 700;" class="alert-primary">
                                          Esta serie no posee diagnósticos registrados
                                        </td>
                                      </tr>
                                      @endif    
                                    </tbody>
                                </table> 
                        </fieldset>
                        </div>
                        <!--/Palpacion -->
                    @endif
    
                    <!--Monta -->
                    <div class="tab-pane fade" id="monta-tab-pane" role="tabpanel" aria-labelledby="monta-tab" tabindex="0"> 
                        <fieldset class="block-fieldset my-2 table-responsive" style="height:240px;">
                            <table class="table table-bordered my-2 table-head-fixed">
                                    <thead>
                                        <tr class="text-body-table">
                                            <th style="text-align:center;">
                                                #
                                            </th>
                                            <th style="text-align:center;">
                                                F. Reg
                                            </th>
                                            <th style="text-align:center;">
                                                Tipo Entrada
                                            </th>
                                            <th style="text-align:center;">
                                                Tipo Salida 
                                            </th>
                                            <th style="text-align:center;"> 
                                                Ubicación
                                            </th>
                                            <th style="text-align:center;">
                                                Fin Repaso
                                            </th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if($montaSerie->count()>0)
                                            @foreach($montaSerie as $inf)
                                            <tr class="text-body-table">
                                                <td style="text-align:center;">
                                                    {{$loop->iteration}}
                                                </td>
                                                <td style="text-align:center;">
                                                    @if(!is_null($inf->fecreg))
                                                        {{\Carbon\Carbon::parse($inf->fecreg )->format('d-m-Y')}}
                                                    @endif
                                                </td>
                                                <td style="text-align:center;">
                                                    {{$inf->nomenclatura}}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{$inf->tipologia_salida}}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{$inf->nombre_lote}}
                                                </td>
                                                <td style="text-align:center;">
                                                    @if(!is_null($inf->fecfinrepaso))
                                                        {{\Carbon\Carbon::parse($inf->fecfinrepaso )->format('d-m-Y')}}
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        @else
                                            <tr class="text-body-table">
                                                <td style="text-align:center; font-size: 12px; font-weight: 700;" class="alert-primary">
                                                Esta serie no posee registro de monta.
                                                </td>
                                            </tr> 
                                        @endif
                                    </tbody>
                                </table>
                        </fieldset>
                    </div>
                    <!--/Monta -->
                     
                    <!--Trabajo de Campo -->
                    <div class="tab-pane fade" id="trabajo-tab-pane" role="tabpanel" aria-labelledby="trabajo-tab" tabindex="0">  
                        <fieldset class="block-fieldset my-2 table-responsive" style="height:240px;">
                            <table class="table table-bordered my-2 table-head-fixed">
                              <thead>
                                  <tr class="text-body-table">
                                    <th style="text-align:center;">
                                      Fecha
                                    </th>
                                    <th style="text-align:center;">
                                      Resp
                                    </th>
                                    <th style="text-align:center;">
                                      Caso
                                    </th>
                                    <th style="text-align:center;">
                                      Trabajo C.
                                    </th>
                                    <th style="text-align:center;">
                                      Evaluación
                                    </th>
                                    <th style="text-align:center;">
                                      Diagnóstico
                                    </th>
                                    <th style="text-align:center;">
                                      ¿Pasó?
                                    </th>
                                    <th style="text-align:center;">
                                     Caso Pendiente
                                    </th>
                                    
                                  </tr>
                              </thead>
                              <tbody>
                                @if($serieTc->count()>0)
                                  @foreach($serieTc as $vp)
                                  <tr class="text-body-table">
                                    <td style="text-align:center;">
                                       @if(!is_null($vp->freg_tc))
                                          {{\Carbon\Carbon::parse($vp->freg_tc)->format('d-m-Y')}}
                                        @endif
                                    </td>
                                    <td style="text-align:center;">
                                      {{$vp->resp}}
                                    </td>
                                    <td style="text-align:center;">
                                      {{$vp->caso}}
                                    </td>
                                    <td style="text-align:center;">
                                      {{$vp->nombre}}
                                    </td>
                                    <td style="text-align:center;">
                                      {{$vp->evaluacion}}
                                    </td>
                                    <td style="text-align:center;">
                                       {{$vp->diagnostico}}
                                    </td>
                                    <td style="text-align:center;">
                                      {!!$vp->paso==0? "No":"Si" !!}
                                    </td>
                                    <td style="text-align:center;">
                                      {!!$vp->status==0? "Si":"No" !!}
                                    </td>
                                  </tr>
                                  @endforeach  
                                @else
                                  <tr class="text-body-table">
                                    <td colspan="8" style="text-align:center; font-size: 12px; font-weight: 700;" class="alert-primary">
                                      Esta serie no posee registros en Trabajo de Campo
                                    </td>
                                  </tr>
                                @endif
                              </tbody>
                            </table>
                         </fieldset>               
                    </div> 
                    <!--/Trabajo de Campo -->
                                    
                    <!--Salida -->
                    <div class="tab-pane fade" id="salida-tab-pane" role="tabpanel" aria-labelledby="salida-tab" tabindex="0">
                        <fieldset class="block-fieldset my-2 table-responsive" style="height:150px;">
                            <table class="table table-bordered my-2 table-head-fixed">
                                <thead>
                                    <tr class="text-body-table">
                                      <th style="text-align:center;">
                                        F. Salida
                                      </th>
                                      <th style="text-align:center;">
                                        Motivo
                                      </th>
                                      <th style="text-align:center;">
                                        Destino
                                      </th>
                                      <th style="text-align:center;">
                                        Peso Prom (Kg)
                                      </th>
                                      <th style="text-align:center;">
                                        Observación
                                      </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($serieSalida->count()>0)
                                        @foreach($serieSalida as $vs)
                                          <tr class="text-body-table">
                                          <td style="text-align:center;">
                                            @if(!is_null($vs->fechs))
                                              {{\Carbon\Carbon::parse($vs->fechs)->format('d-m-Y')}}
                                            @endif
                                          </td>
                                          <td style="text-align:center;">
                                            {{$vs->motivo}}
                                          </td>
                                          <td style="text-align:center;">
                                            {{$vs->destino}}
                                          </td>
                                          <td style="text-align:center;">
                                            {{$vs->peso}}
                                          </td>
                                           <td style="text-align:center;">
                                            {{$vs->obser}}
                                          </td>
                                          </tr>
                                        @endforeach
                                      @else
                                        <tr class="text-body-table">
                                          <td colspan="8" style="text-align:center; font-size: 12px; font-weight: 700;" class="alert-primary">
                                            Esta serie no posee información de salida
                                          </td>
                                        </tr>
                                    @endif  
                                </tbody>
                            </table>
                        </fieldset>               
                    </div>
                    <!--Salida -->
                    

                    <!--Gestacion NC -->
                    <div class="tab-pane fade" id="gestacionnc-tab-pane" role="tabpanel" aria-labelledby="gestacionnc-tab" tabindex="0"> 
                        <fieldset class="block-fieldset my-2 table-responsive" style="height:240px;">
                            <table class="table table-bordered my-2 table-head-fixed">
                                    <thead>
                                        <tr class="text-body-table">
                                            <th style="text-align:center;">
                                                F. Reg
                                            </th>
                                            <th style="text-align:center;">
                                                Causa
                                            </th>
                                            <th style="text-align:center;">
                                                Días de Preñez 
                                            </th>
                                            <th style="text-align:center;"> 
                                                Observación
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($series as $item)
                                            @if(!is_null($item->sgpartosncs))
                                                @foreach($item->sgpartosncs as $inf)
                                                <tr class="text-body-table">
                                                    
                                                    <th style="text-align:center;">
                                                        @if(! is_null($inf->fecregistro) )
                                                            {{\Carbon\Carbon::parse($inf->fecregistro)->format('d-m-Y')}}
                                                          @endif
                                                    </th>
                                                    <th style="text-align:center;">
                                                        {{$inf->causa}}
                                                    </th>
                                                    <th style="text-align:center;">
                                                        {{$inf->diaprenez}} 
                                                    </th>
                                                    <th style="text-align:center;"> 
                                                        {{$inf->obser}}
                                                    </th>
                                                </tr>
                                                @endforeach
                                            @else
                                                <tr class="text-body-table">
                                                    <td style="text-align:center; font-size: 12px; font-weight: 700;" class="alert-primary">
                                                    Esta serie no posee registro de Gestación No Culminada.
                                                    </td>
                                                </tr> 
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                        </fieldset>
                    </div>
                    <!--/Gestacion NC -->       
                    
                    <!--Inf Aborto -->
                    <div class="tab-pane fade" id="abortos-tab-pane" role="tabpanel" aria-labelledby="abortos-tab" tabindex="0"> 
                        <fieldset class="block-fieldset my-2 table-responsive" style="height:240px;">
                            <table class="table table-bordered my-2 table-head-fixed">
                                    <thead>
                                        <tr class="text-body-table">
                                            <th style="text-align:center;">
                                                F. Reg
                                            </th>
                                            <th style="text-align:center;">
                                                Causa
                                            </th>
                                            <th style="text-align:center;">
                                                Días de Preñez 
                                            </th>
                                            <th style="text-align:center;"> 
                                                Observación
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($series as $item)
                                            @if(!is_null($item->sgabortos))
                                                @foreach($item->sgabortos as $inf)
                                                <tr class="text-body-table">
                                                    
                                                    <th style="text-align:center;">
                                                        @if(! is_null($inf->fecr) )
                                                            {{\Carbon\Carbon::parse($inf->fecr)->format('d-m-Y')}}
                                                          @endif
                                                    </th>
                                                    <th style="text-align:center;">
                                                        {{$inf->causa}}
                                                    </th>
                                                    <th style="text-align:center;">
                                                        {{$inf->diap}} 
                                                    </th>
                                                    <th style="text-align:center;"> 
                                                        {{$inf->obser}}
                                                    </th>
                                                </tr>
                                                @endforeach
                                            @else
                                                <tr class="text-body-table">
                                                    <td style="text-align:center; font-size: 12px; font-weight: 700;" class="alert-primary">
                                                    Esta serie no posee registro de Abortos.
                                                    </td>
                                                </tr> 
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                        </fieldset>
                    </div>
                    <!--/Info Aborto -->


                </div><!--Terminan los Tabs de Consulta -->
                    
            </div> <!--/.row my-2--> 
        </fieldset>

        <!--/.EndTab-->
    </div>    
    
    <div class="row my-4">
         <ul class="nav nav-tabs" id="myTabWork" role="tablist">
            <li class="nav-item title-table" role="presentation">
            <button class="nav-link active" id="registro-tab" data-bs-toggle="tab" data-bs-target="#registro-tab-pane" type="button" role="tab" aria-controls="registro-tab-pane" aria-selected="true">Crear Registro Serie: {{$item->serie}}</button>
          </li>
            <li class="nav-item title-table" role="presentation">
            <button class="nav-link " id="consulta-tab" data-bs-toggle="tab" data-bs-target="#consulta-tab-pane" type="button" role="tab" aria-controls="consulta-tab-pane" aria-selected="false">Consultar Registros</button>
          </li>
            <li class="nav-item title-table" role="manga">
            <button class="nav-link " id="manga-tab" data-bs-toggle="tab" data-bs-target="#manga-tab-pane" type="button" role="tab" aria-controls="manga-tab-pane" aria-selected="false">Animales Contados en Manga</button>
          </li>
        </ul>    
    </div>
    
    <div class="tab-content" id="myTabWorkContent">
        <!--Panel de Registro-->
        <div class="tab-pane fade show active" id="registro-tab-pane" role="tabpanel" aria-labelledby="registro-tab" tabindex="0">
            <form method="POST" action="{{route ('tc.guardar',[$finca->id_finca, $tc->id]) }}" role="search"  class="form-trans">        
            @csrf  
            @foreach($series as $item)
            <div class="row">
                <fieldset class="block-fieldset my-4">
                    <div class="row">  
                        <div class="col-2">
                        <label class="col-form-label title-filed">Fec. Registro</label>
                        <div class="input-group mb-2">
                            <input type="date" name="freg_tc" id="freg_tc" min="1980-01-01" max="{{$fechaHoy}}" class="form-control" value="{{$fechaHoy}}" aria-label="freg_tc" aria-describedby="basic-addon2">
                        </div>
                        </div>
                        <div class="col-2">
                        <label class="col-form-label title-filed">Palpador</label>
                        <select class="form-select" name="resp[{{$item->id}}]" id="resp" aria-label="select example">
                           
                            <option value="">Seleccione una opción</option>
                            
                            @foreach($palpador as $vp)
                              <option value="{{ $vp->sigla_user}}"  selected>{{ $vp->name }} ({{$vp->sigla_user}})</option>
                            @endforeach
                        </select>     
                        </div> 

                        <div class="col-2">
                            <label class="col-form-label title-filed">Lote a trabajar</label>
                            <select class="form-select" name="lotetrabajar[{{$item->id}}]" id="lotetrabajar" aria-label="select example">
                               
                                <option value="">Seleccione una opción</option>
                                @foreach($loteActivosTc as $vp)
                                  <option value="{{ $vp->nombre_lote}}"  selected>{{ $vp->nombre_lote}}</option>
                                @endforeach
                            </select>     
                        </div>
                    </div>    
                </fieldset>  
            </div>
            <div class="row"> 
                <div class="col">
                    <div class="form-check">        
                        <input class="form-check-input idserie" type="checkbox" value="{{ $item->id}}" id="id_serie" name="id[]" checked>
                    </div>    
                </div>
                <fieldset class="block-fieldset my-2">
                   
                    <div class="row">

                        <div class="form-group">
                            <label class="col-form-label title-filed">Mostrar:</label>
                            <select class="select2bs4 select2-hidden-accessible" multiple="" data-placeholder="Seleccione una o varias opciones" style="width: 100%;" data-select2-id="29" tabindex="-1" aria-hidden="true" name="status[]">
                                 <option value="0">Como un caso pendiente</option>
                                 <option value="1">Como observación en ficha de ganado</option>
                            </select>
                        </div>   
                    </div>
                </fieldset>      
            </div>
            <div class="row">
                <fieldset class="block-fieldset my-2">
                    <div class="row">
                        <div class="col-3">
                        <label class="col-form-label title-filed">Diagnóstico</label>
                        <select class="form-select" name="diagnostico[{{$item->id}}]" id="diagnostico" aria-label="select example">
                            <option value="" selected>Seleccione una opción</option>
                                @foreach($diagnostic as $value)
                                    <option value="{{ $value->nombre}}">{{ $value->nombre }}</option>
                                @endforeach
                        </select>     
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label class="col-form-label title-filed">Patología</label>
                                <select class="select2bs4 select2-hidden-accessible" multiple="" data-placeholder="Seleccione una o varias opciones" style="width: 100%;" data-select2-id="23" tabindex="-1" aria-hidden="true" name="patologia[]">
                                    @foreach($patologias as $val)
                                        <option value="{{ $val->nomenclatura}}">{{ $val->patologia }}</option>
                                    @endforeach
                                </select>
                            </div>  
                        </div>
                       
                        <div class="col">
                        <label class="col-form-label title-filed">Grado IBR</label>
                        <select class="form-select" name="ibr[{{$item->id}}]" id="ibr" aria-label="select example">
                            <option value="" selected>Seleccione una opción</option>
                               
                               <option value="1">Grado 1</option>
                               <option value="2">Grado 2</option>
                               <option value="3">Grado 3</option>
                               <option value="4">Grado 4</option>
                               <option value="5">Grado 5</option>
                               
                        </select>     
                        </div>
                        
                    </div>
                </fieldset>          
            </div>

            <div class="row">
                <fieldset class="block-fieldset my-2">
                    <div class="col">

                        <div class="row">
                            <div class="col mb-2">
                                <label class="col-form-label title-filed">Color</label>
                                    <select class="form-select" name="color[{{$item->id}}]" id="color" aria-label="select example">
                                  <option value="" selected>Seleccione un color</option>
                                    @foreach($color as $vp)
                                      <option value="{{ $vp->nombre}}">{{ $vp->nombre }} </option>
                                    @endforeach
                                    </select>     
                            </div>
                            <div class="col mb-2">
                                <label class="col-form-label title-filed">Lote Destino</label>
                                <select class="form-select" name="lotedestino[{{$item->id}}]" id="lotedestino" aria-label="select example">
                                <option value=" " selected>Seleccione una opción</option>
                                @foreach($loteEstrategico as $le)
                                    <option value="{{$le->nombre_lote}}">{{$le->nombre_lote}}</option>
                                @endforeach
                                </select>     
                            </div>
                        </div>
                    </div>
                </fieldset>  
                <fieldset class="block-fieldset my-2">        
                    <div class="col mb-2">
                   
                        <div class="row">
                            <div class="col">
                                <label class="col-form-label title-filed">Tipo de caso</label>
                                <select class="form-select" name="casotipo[{{$item->id}}]" id="casotipo" aria-label="select example">
                                    <option value="2" selected>Seleccione una opción</option>
                                    <option value="PR">R. Preñez</option>
                                    <option value="PG">R. Peso General</option>
                                    <option value="PD">R. Peso Destete</option>
                                    <option value="PP">R. Peso General y Preñez</option>
                                </select>    
                            </div>    
                            
                            <div class="col mb-2">
                                <label class="col-form-label title-filed">Peso actual</label>
                                <input class="form-control" id="pesoactual" type="number" name="pesoactual[{{$item->id}}]" min="30" value="" readonly>     
                            </div>
                            <div class="col mb-2">
                                <label class="col-form-label title-filed">Tiempo Preñez</label>
                                <input class="form-control" id="tiempogestacion" type="number" name="tiempogestacion[{{$item->id}}]" min="1" max="9" value="" step="any" readonly>     
                            </div>
                        </div>
                    </div>
                </fieldset> 
            </div>
          
                <div class="row">
                <fieldset class="block-fieldset my-2 father-cow oculto">
                    <div class="col my-2 mb-2">
                        
                        <table class="table table-hover" id="resultTg">
                            <thead>
                                <tr class="text-body-table">
                                    
                                    <th style="text-align:center;" >
                                     
                                    </th>
                                    <th style="text-align:center;">
                                      Toro Temp | Pajuela
                                    </th>
                                    <th style="text-align:left;">
                                  
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr class="text-body-table">
                                    
                                    <th style="text-align:center;" >
                                        
                                    </th>
                                    <th style="text-align:center;">
                                       <input type="text" class="form-control" aria-label="Text input with " value="" name="toropaj[{{$item->id}}]" placeholder="Ninguno" readonly id="codpadre" > 
                                    </th>
                                    <th style="text-align:center;">
                                        <input class="form-check-input" type="radio" name="macho_paju[{{$item->id}}]" id="radioDefault1" value="" checked>
                                    </th>
                                    
                                </tr>
                        
                            </tbody>
                        </table>

                        {{--<div class="form-check form-check-inline">
                          <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1" value="" checked>
                          <label class="form-check-label title-filed" for="inlineRadio1">Ninguno</label>
                        </div>
                       
                        <div class="form-check form-check-inline">
                          <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2" value="">
                          <label class="form-check-label" for="inlineRadio2"></label>
                        </div>--}}
                       
                    </div>  
                </fieldset>
                </div>
         
            <div class="row">
                <fieldset class="block-fieldset my-2">
                    <div class="col mb-2">
                        <label class="col-form-label title-filed">Observación</label>
                        <input class="form-control" type="text" value="" id="observacion" name="observacion[{{$item->id}}]">
                    </div>
                </fieldset>
            </div>
            @endforeach
            <div class="row">
                <fieldset class="block-fieldset my-2 mb-4">
                    <div class="card-footer clearfix">
                      <button type="submit" class="btn alert-success aling-boton">
                        <i class="fas fa-save"></i> Registrar</button>
                        <a href="{{route('inventario',$finca->id_finca)}}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
                    </div>
                </fieldset>        
            </div>
          
            </form>  
        </div>
        <!--/.Panel de Registro-->
        
        <!--Panel Informativo -->
        <div class="tab-pane fade" id="consulta-tab-pane" role="tabpanel" aria-labelledby="consulta-tab" tabindex="0">

            <div class="row">
                <div class="col">
                     <fieldset class="block-fieldset">
                        <label class="title-filed"> CONTEO TRABAJO DE CAMPO</label>
                        <div class="row">
                            <div class="col">
                                <div class="card-body">
                                    @foreach ($tcdetalle->countBy('paso') as $i => $valor)  
                                        @if($i==1)  
                                            <a class="btn btn-app">
                                                <i class="fas">{{$valor}}</i> Han pasado 
                                            </a>
                                        @endif
                                        @if($i==0)  
                                            <a class="btn btn-app">
                                                <i class="fas">{{$valor}}</i> No han pasado  
                                            </a>
                                         @endif
                                    @endforeach    

                                    @foreach ($tcdetalle->countBy('diagnostico') as $d => $dvalor)
                                        @if($d=='VC')
                                            <a class="btn btn-app">
                                              <i class="fas">{{$dvalor}}</i> Vacías 
                                            </a>
                                        @elseif ($d=='PÑ')
                                            <a class="btn btn-app">
                                              <i class="fas">{{$dvalor}}</i> Preñeces 
                                            </a>
                                        @endif
                                    @endforeach 
                                    
                                    @foreach ($tcdetalle->countBy('casotipo') as $key => $value)
                                        @if($key=='PG')
                                        <a class="btn btn-app" title="Pesos Generales">
                                          <i class="fas">{{$value}}</i> Pesos Generales 
                                        </a>
                                        @elseif ($key=='PD')
                                        <a class="btn btn-app" title="Pesos Destetes">
                                          <i class="fas">{{$value}}</i> Pesos Destetes
                                        </a>
                                        @endif
                                    @endforeach 

                                    @foreach ($tcdetalle->countBy('diagnostico_status') as $d => $dvalor)
                                        @if($d=='CP')
                                            <a class="btn btn-app">
                                              <i class="fas">{{$dvalor}}</i> CP 
                                            </a>
                                        @elseif ($d=='NP')
                                            <a class="btn btn-app">
                                              <i class="fas">{{$dvalor}}</i> NP 
                                            </a>
                                        @endif
                                    @endforeach 

                                </div>
                            </div>
                        </div>
                    </fieldset>    
                </div>
            </div>
           <div class="row">
                <div class="col my-2">
                     <fieldset class="block-fieldset">
                        <label class="title-filed"> DISTRIBUCIÓN DE LOTE</label>
                        <div class="row">
                            <div class="col">
                                <div class="card-body">
                                    @foreach ($tcdetalle->countBy('ldtr') as $i => $valor)  
                                        <a class="btn btn-app">
                                            <i class="fas">{{$valor}}</i> {{$i}} 
                                        </a> 
                                    @endforeach 

                                </div>
                            </div>
                        </div>
                    </fieldset>    
                </div>
            </div>

           

            <fieldset class="block-fieldset my-2">
                <form method="GET" action="{{route('tc.detalle',[$finca->id_finca, $tc->id]) }}" role="search">
                  <div class="card-tools search-table">
                    <div class="input-group input-group-sm">
                      <!--<input type="text" name="serie_animal" id="buscaserie_animal" class="form-control float-right" placeholder="Buscar serie..."> -->
                      
                         
                        <input type="text" name="chipt_id" id="chipt_id" class="form-control float-right mb-2" placeholder="Buscar serie...">   
                        <!--    
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                            </div>
                        -->
                    
                  </div>
                </form>  
                <div class="card-body table-responsive p-0" style="height: 300px;">                   
                    <!--Tabla detalle -->
                    <div class="row">

                        <div class="">
                           
                        </div>
                        <div class="table">
                            <table class="table table-head-fixed text-nowrap" id="resultTable"> 
                                <thead class="title-table">
                                    <tr>
                                      <th scope="col" style="text-align: center;">Serie</th>
                                      <th scope="col" style="text-align: center;">Chip N°</th>
                                      <th scope="col" style="text-align: center;">Sexo</th>
                                      <th scope="col" style="text-align: center;">Edad</th>
                                      <th scope="col" style="text-align: center;">Tipología</th>
                                      <th scope="col" style="text-align: center;">C. Mad</th>
                                      <th scope="col" style="text-align: center;">¿Pasó?</th>
                                      <th scope="col" style="text-align: center;">Fecha</th>
                                      <th scope="col" style="text-align: center;">Lote Trabajado</th>
                                      <th scope="col" style="text-align: center;">Lote Destino</th>
                                      <th scope="col" style="text-align: center;">Diagnóstico</th>
                                      <th scope="col" style="text-align: center;">Evaluación</th>
                                      <th scope="col" style="text-align: center;">IBR</th>
                                      <th scope="col" style="text-align: left;">Observación</th>
                                      <th scope="col" style="text-align: center;">Acción</th>
                                    </tr>
                                </thead>
                                  <tbody>
                                      @foreach($tcdetalle as $item)
                                        <tr class="text-body-table">
                                            <td style="text-align: center;">
                                                <a href="{{ route('fichaganado.editar', [$finca->id_finca,$item->serie]) }}">{{$item->serie}}</a> 
                                            </td>

                                           <td style="text-align: center;">
                                                {{ $item->chipt_id }}
                                              </td>
                                              <td style="text-align: center;">                
                                                {!!$item->sexo?"M":"H" !!}
                                              </td>
                                              <td style="text-align: center;">
                                                {{ $item->edad }}
                                              </td>
                                              <td style="text-align: center;">
                                                {{ $item->tipo }}
                                              </td>
                                              <td style="text-align: center;">
                                                {{ $item->codmadre}}
                                              </td>
                                              <td style="text-align: center;">
                                                {!!$item->paso?"Si":"No"!!}
                                              </td>
                                              <td style="text-align: center;">
                                                @if(!is_null($item->freg_tc))
                                                  {{\Carbon\Carbon::parse($item->freg_tc)->format('d-m-Y')}}
                                                @endif
                                              </td>
                                              <td style="text-align: center;">
                                                {{$item->ltr}}
                                              </td>
                                              <td style="text-align: center;">
                                                {{$item->ldtr}}
                                              </td>
                                              <td style="text-align: center;">
                                                {{$item->diagnostico}}   
                                              </td>
                                              <td style="text-align: left;">
                                                {{$item->evaluacion}}
                                              </td>
                                              <td style="text-align: left;">
                                                {{$item->grado_ibr}}
                                              </td>
                                              <td style="text-align: left;">
                                                {{$item->observacion}}
                                              </td>
                                            
                                            <td style="text-align: center;">
                                              <button type="button" class="btn btn-default btn-sm modalsal" id="{{$item->id}}" title="Editar registro" alt="Editar registro" data-bs-toggle="modal" data-bs-target="#exampleModal" data-item-id="{{$item->id}}" data-item-serie="{{$item->serie}}" data-item-idserie="{{$item->id_serie}}" data-item-paso="{{$item->paso}}" data-item-diagnostico="{{$item->diagnostico}}" data-item-evaluacion="{{$item->evaluacion}}"data-item-obser="{{$item->observacion}}" data-item-freg_tc="{{$item->freg_tc}}"  
                                                ><i class="fa fal fa-edit"></i>
                                              </button>

                                              <form action="{{route('detalle_tc.eliminar',[$finca->id_finca, $tc->id, $item->id_serie])}}" class="d-inline form-delete" method="POST">
                                              @method('DELETE')
                                              @csrf
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                  <i class="fas fa-trash-alt"></i> 
                                              </button>
                                              </form>
                                            </td>
                                        </tr>
                                      @endforeach 
                                  </tbody>
                            </table>
                        </div>
                        <div></div>
                    </div>
                </div>  
                
             </fieldset>
        </div>
        <!--/Panel de Consulta -->
        
        <!--Registro en Manga -->
            <div class="tab-pane fade" id="manga-tab-pane" role="tabpanel" aria-labelledby="manga-tab" tabindex="0">
                <fieldset class="block-fieldset my-4">
                  Contador: {{$manga->count()}}
                </fieldset> 
                
                <fieldset class="block-fieldset my-2">
                    <form method="GET" action="{{route('tc.detalle',[$finca->id_finca, $tc->id]) }}" role="search">
                        <div class="card-tools search-table">
                    <div class="input-group input-group-sm">
                      <!-- <input type="text" name="serie_animal" id="buscaserie_manga" class="form-control float-right" placeholder="Buscar serie..."> -->
                      <input type="text" name="chipt_id" id="chipt_idmanga" class="form-control float-right" placeholder="Buscar serie...">
                        <!--
                        <div class="input-group-append">
                          <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                        </div>
                        -->
                    </div>
                  </div>
                    </form>  
                    <div class="card-body table-responsive p-0" style="height: 300px;">
                        <!--Tabla detalle -->
                        <div class="row">
                            <div class="table">
                                <table class="table table-head-fixed text-nowrap" id="resultManga">
                                    <thead class="title-table">
                        <tr>
                          <th scope="col" style="text-align: center;">#</th>
                          <th scope="col" style="text-align: center;">Serie</th>
                          <th scope="col" style="text-align: center;">Chip N°</th>
                          <th scope="col" style="text-align: center;">Sexo</th>
                          <th scope="col" style="text-align: center;">Tipología</th>
                        </tr>
                    </thead>
                     
                    <tbody>
                      @foreach($manga as $item)
                        <tr class="text-body-table">
                            <td style="width: 5%;text-align: center;">
                                {{ $item->posicion }}
                            </td>
                            <td style="width: 5%;text-align: center;">
                              <a href="{{route('tc_search.detalle',[$finca->id_finca,$tc->id,$item->serie])}}" class="buscacodigo" data-item-serie="{{$item->serie}}" >{{$item->serie}}</a> 
                            </td>
                            <td style="width: 8%;text-align: center;">
                              {{ $item->chipt_id }}
                            </td>
                            <td style="width: 5%;text-align: center;">                
                              {!!$item->sexo?"M":"H" !!}
                            </td>
                            <td style="width: 10%; text-align: center;">
                              {{ $item->tipo }}
                            </td>
                        </tr>
                      @endforeach
                      </tbody>
                               
                                </table>
                        
                            <div class="footer-table title-table">
                      
                            </div>             
                        </div>
                    </div>
                  </div>  
                </fieldset>
            </div>
        <!--Registro en Manga -->
    </div>    
    

</div> <!--Fin Container -->


<!-- Aquí comienza el modal -->
<form action="{{route('detalle_tc.update',[$finca->id_finca, $tc->id]) }}" class="d-inline" method="POST">
@csrf
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title title-header" id="exampleModalLabel">Editar Datos</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
 
          <div class="row my-2">

            <div class="col oculto">
                <label class="col-form-label title-filed">id.:</label>
                <input class="form-control" id="iddtcmodal" type="text"  name="iddtcmodal" readonly  value="" >
            </div>
            <div class="col oculto">
                <label class="col-form-label title-filed">id Serie.:</label>
                <input class="form-control" id="idserie" type="text"  name="idserie" readonly  value="" >
            </div>
            <div class="col oculto">
                <label class="col-form-label title-filed">fecha registro.:</label>
                <input class="form-control" id="freg_tc" type="text"  name="freg_tc" readonly  value="" >
            </div>

            <div class="col">
                <label class="col-form-label title-filed">Serie.:</label>
                <input class="form-control" id="seriemodal" type="text"  name="seriemodal" readonly  value="" >
            </div>
             <div class="col">
                 <label class="col-form-label title-filed">¿Pasó?</label>
                <div class="col">
                  <select class="form-select" name="pasomodal" aria-label="select example" id="pasomodal">
                    <option value="">Seleccione una opión</option>
                    <option value="1">Si</option>
                    <option value="0">No</option>
                  </select> 
                </div>
              </div>
              <div class="col">
              <label class="col-form-label title-filed">Diagnóstico</label>
                <select class="form-select" name="diagnosticomodal" aria-label="select example" id="diagnosticomodal">
                    <option value="">Seleccione una opión</option>
                    @foreach($diagnostic as $value)
                      <option value="{{$value->nombre}}">{{$value->nombre}}</option>
                    @endforeach
                </select> 
            </div>
            <div class="col">
              <label class="col-form-label title-filed">Evaluación</label>
                <select class="select2bs4 select2-hidden-accessible" multiple="" data-placeholder="Seleccione una o varias opciones" style="width: 100%;" data-select2-id="25" tabindex="-1" aria-hidden="true" name="evaluacionmodal[]">
                    @foreach($patologias as $val)
                        <option value="{{ $val->nomenclatura}}">{{ $val->patologia }}</option>
                    @endforeach
                </select>
            </div>

          </div>

          <div class="row my-2">
            <div class="col">
              <label class="col-form-label title-filed">Observación:</label>
                  <input 
                  class="form-control text-area" 
                  id="observamodal" 
                  type="text"
                  name="observamodal"
                  maxlength="150"                   
                  value="">  
            </div>
          </div>  
    
          
      </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Guardar</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
    </div>
  </div>
  </div>
</form>  

<!-- Aqui termina el modal-->


<!-- Modal -->
<form action="{{route('conteo_manga.save',[$finca->id_finca, $tc->id]) }}" class="d-inline" method="POST">
@csrf
<div class="modal fade" id="mangaModal" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Conteo de Series en la Manga</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
            <div class="col">
              <label class="col-form-label title-filed">Chip ID</label>
               
                <input  class="form-control text-area" id="observamodal" type="text" name="chipidmodal" id="chipidmodal" value=""> 
                <!--multiple="multiple"-->             
               

                {{--
                <select class="js-example-basic-multiple" name="chipid[]" id="chipid" >
           
                  @foreach($seriesBuscador as $item)
                    <option value=""></option>
                    <option value="{{$item->id}}">{{$item->chipt_id}} | {{$item->tipo}}</option>
                  @endforeach
                  @foreach($seriesBuscador as $value)
                    <option value=""></option>
                    <option value="{{$value->id}}">{{$value->serie}} | {{$value->tipo}}</option>
                  @endforeach

                </select>
                --}}
            </div>
        </div>
       
      </div>
      <div class="modal-footer">
        {{--<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>--}}

        <button type="submit" class="btn btn-success">Guardar</button>
      </div>
    </div>
  </div>
</div>
</form>

<!-- Modal Habilitar Palpador-->
<form action="{{route('palpador.habilitar',[$finca->id_finca]) }}" class="d-inline" method="POST">
@csrf
<div class="modal fade" id="usuarioModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title fs-5" id="exampleModalLabel">Habilitar Palpador</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <fieldset class="block-fieldset my-2">
            <div class="row">
                @foreach($userAll as $user)
                <div class="col-4" style="border: 1solid #eaeaea;">    
                    <div class="form-check form-switch">
                      <input class="form-check-input" type="checkbox" role="switch" id="activo_{{$user->id}}" name="useractivo[]" value="{{$user->id}}"
                       @if($user->activo && !is_null($user->activo))
                        checked
                       @endif        
                      >       
                    <label class="form-check-label title-filed" for="flexSwitchCheckDefault">{{$user->name}} ({{$user->sigla_user}})
                    </div>
                </div>    
                @endforeach
            </div>
        </fieldset>    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary">Guardar</button>
      </div>
    </div>
  </div>
</div>
</form>
<!-- Fin Modal Palpador-->

<!-- Modal Habilitar Lote de Trabajo de Campo-->
<form action="{{route('lotetc.crear',[$finca->id_finca]) }}" class="d-inline" method="POST">
@csrf
<div class="modal fade" id="loteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title fs-5" id="exampleModalLabel">Habilitar Lote</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

            <fieldset class="block-fieldset my-2">
                <div class="row">
                    <div class="col">
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="tipo" id="flexRadiotipo2" checked value="1">
                          <label class="form-check-label title-filed" for="flexRadioDefault2">
                            Crear Lote
                          </label>
                        </div>
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="tipo" id="flexRadiotipo1" value="0">
                          <label class="form-check-label title-filed" for="flexRadioDefault1">
                            Habilitar Lote
                          </label>
                        </div>
                    </div>      
                </div>
            </fieldset>
            

            <!-- Crear Lote --> 
            <fieldset class="block-fieldset my-2" id ="fieldset_2">
                <div class="row">
                    <div class="col">
                        <div class="form-group">
                            <label class="col-form-label">Lote:</label>
                            <input class="form-control" id="nombre_lote" type="text" name="nombre_lote" placeholder="Ingrese Nombre del lote" data-role="tagsinput" value="{{ old('nombre_lote') }}">

                            <label class="col-form-label oculto">slug:</label>
                            <input class="form-control oculto" id="slug" type="text" name="slug" placeholder="slug" readonly="true" value="{{ old('slug') }}">
                        </div>
                    </div>
                    <div class="col">
                        <div class="form-group">
                            <label class="col-form-label">Función del Lote:</label>
                            <input class="form-control" id="funcion" type="text" name="funcion" placeholder="Describa la Función del lote" value="{{ old('funcion') }}">
                        </div>
                    </div>  
                </div>
            </fieldset>
            <!-- -->

            <!-- Habilitar Lote-->
            <fieldset class="block-fieldset"  id ="fieldset_1">
                <div class="row">
                @foreach($loteTc as $lote)
                <div class="col-4" style="border: 1solid #eaeaea;">    
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="loteactivo_{{$lote->id_lote}}" name="loteactivo[]" value="{{$lote->id_lote}}"
                        @if($lote->activo && !is_null($lote->activo))
                            checked
                        @endif        
                      >       
                    <label class="form-check-label title-filed" for="flexSwitchCheckDefault">{{$lote->nombre_lote}}
                    </div>
                </div>    
                @endforeach
                </div>
            </fieldset>
            <!-- /End. Habilitar Lote-->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary">Guardar</button>
      </div>
    </div>
  </div>
</div>
</form>
<!-- Fin Modal Habilitar Lote-->


@stop

@section('css')
<!-- CSS only -->


<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.css" rel="stylesheet"/>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />


<!-- Select2 -->
<!--<link rel="stylesheet" href="/css/select2.min.css">-->
<link rel="stylesheet" href="/css/bootstrap-tagsinput.css">

<link rel="stylesheet" href="/select2/css/select2.min.css">

<link rel="stylesheet" href="/select2-bootstrap4-theme/select2-bootstrap4.min.css">

<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
<link rel="stylesheet" href="/css/admin_custom.css">

<!--
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">

<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
<link rel="stylesheet" href="/select2-bootstrap4-theme/select2-bootstrap4.min.css">
<link rel="stylesheet" href="/css/select2.min.css">
-->

@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    {!! Html::script('js/jquery.min.js')!!}
    {!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}
    {!! Html::script('js/bootstrap-tagsinput.min.js')!!}

    {!! Html::script('select2/js/select2.full.min.js')!!} 
    {!! Html::script('js/metodos.js')!!} 
    {!! Html::script('js/dropdown.js')!!} 
    {!! Html::script('js/sweetalert2.js')!!} 


<script type="text/javascript">
    $(".alert-dismissible").fadeTo(300, 500).slideUp(500, function(){
        $(".alert-dismissible").alert('close');
    });
</script>

@if (session('mensaje')=='search')
    <script>
        Swal.fire({
            text:'Está intentando buscar una serie por dos identificadores únicos, se sugiere utilizar un sólo campo para la búsqueda',
            icon: 'info',
            title:'¡Busqueda equivocada!'
        })
    </script>
@endif  

@if (session('serie')=='contado')
    <script>
        Swal.fire({
            text:'La serie o el Chip buscado ya fué contado en la manga',
            icon: 'info',
            title:'Serie o Chip Contado en la Manga'
        })
    </script>
@endif  
    
@if(session('mensaje')=='ok')
    <script>
        Swal.fire({
            title: '¡Eliminado!',
            text:  'Registro Eliminado Satisfactoriamente',
            icon:  'success'
        })
  </script>
@endif
    
@if(session('chip')=='errado')
    <script>
        Swal.fire({
            title: '¡N° de Chip no Encontrado!',
            text:  'El Número de chip no se encuentra registrado o asignado a un animal',
            icon:  'info'
        })
    </script>
@endif

@if(session('serie')=='duplicado')
    <script>
        Swal.fire({
            title: '¡N° de Serie Encontrado!',
            text:  'Esta serie ya pasó por manga',
            icon:  'info'
        })
    </script>
@endif



@if(session('mensaje')=='sp')
    <script>
        Swal.fire({
        title: '¡Diagnóstico sin palpador!',
        text:  'Se ha detectado el  registro de un diagnóstico sin palpador asociado. Por favor, revise y complete la información necesaria',
        icon:  'info'
      })
    </script>
@endif

@if(session('mensaje')=='sd')
    <script>
        Swal.fire({
        title: '¡Serie palpada sin diagnóstico!',
        text:  'Se ha detectado el registro de una palpación sin un diagnóstico asociado. Por favor, revise y complete la información necesaria',
        icon:  'info'
      })
    </script>
@endif

@if(session('mensaje')=='sl')
    <script>
        Swal.fire({
        title: '¡Oops, algo no está bien!',
        text:  'El lote de destino, es un campo requerido',
        icon:  'info'
      })
    </script>
@endif


@if (session('mensaje')=='error')
    <script>
        Swal.fire({
        text:'Está siendo usado por otro recurso',
        icon: 'error',
        title:'¡No Eliminado!'
      })
    </script>
@endif

@if(session('msjinfo')=='ok')
    <script>
        Swal.fire({
        title: '¡Trabajo de Campo!',
        text:  'Debe seleccionar una serie para realizar el registro',
        icon:  'error'
      })
    </script>
@endif


    
<script>
    $(document).ready(function() {
      $('#chipid').select2({
          allowClear:true,
          width:'100%',
          language: {
            inputTooShort: function () {
             // $( '.entrada' ).addClass( 'entradaoculta' ); 
             // $( '.form_newpaju' ).addClass( 'newoculto' ); 
              return "Ingrese el código a buscar...";
            },
            noResults: function(){
              //$( '.form_newpaju' ).removeClass( 'newoculto' ); 
              return "Serie o N° Chip no encontrado";
            },
          },
          placeholder: 'Ingresa el código',
          minimumInputLength: 3
        });
      });
</script>




<script>

    $('.form-delete').submit(function(e){
      e.preventDefault();
      Swal.fire({
      title:'¿Está seguro que desea Eliminar el Registro?',
      text:"Este cambio es irreverible",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Eliminar',
      cancelButtonText: 'Cancelar'
    }).then((result)=>{
      if (result.value){
        this.submit();
      }
    })
    }); 

</script>   

<script>
  $('#tiempogestacion').on('change', function() {
    
    $('#codpadre').val('');

    var _token = $("input[name=_token]").val();

    const path = window.location.pathname; // Tomamos la ruta
    const segments = path.split('/'); // segmentamos la ruta por daca /
    const idTc = segments[8]; 

    var id_finca = @json($finca->id_finca);
    var serieModelo = @json($series);

    var idSerie = serieModelo[0].id;
    var fecharegistro = $('#freg_tc').val();
    var tiempogestacion = $('#tiempogestacion').val();

    var url_data = `/home/ganaderia/finca/`+id_finca+`/trabajo-campo/`+idTc+`/serie/`+idSerie+`/tiempogestacion/`+tiempogestacion;
    
    $.ajax({
          type:'GET',
          url:url_data,
          data: {fecharegistro,
                 _token: _token  
          },
          success:function(response){
            //Limpiamos el input
            $('#codpadre').val(response);
          }
        });
  });




</script>

<script >

  $('#casotipo').on('change', function() {
      var tipocaso = $('#casotipo').val();  

      if(tipocaso == 'PG'){
        
        document.getElementById('pesoactual').readOnly= false;
        document.getElementById('tiempogestacion').readOnly= true;
        $('.father-cow').addClass('oculto');
                    
      } else if (tipocaso == 'PR'){
        
        document.getElementById('pesoactual').readOnly= true;
        document.getElementById('tiempogestacion').readOnly= false;
        // En caso de ser registro de prenez removemos la clase oculto
        $('.father-cow').removeClass('oculto');



      } else if ( tipocaso == 2 )  {
        
        document.getElementById('pesoactual').readOnly= true;
        document.getElementById('tiempogestacion').readOnly= true;
        
        $('.father-cow').addClass('oculto');
                   
      } else if (tipocaso == 'PD'){
        
        document.getElementById('pesoactual').readOnly= false;
        document.getElementById('tiempogestacion').readOnly= true; 
        
        $('.father-cow').addClass('oculto');

      } else if (tipocaso == 'PP'){
        
        document.getElementById('pesoactual').readOnly= false;
        document.getElementById('tiempogestacion').readOnly= false; 
        
        $('.father-cow').removeClass('oculto');

      }              
  });
</script>

<script>
  //Agregamos los datos al modal
  $(document).on("click", ".modalsal" ,function () {
     
      //Variables desde el foreach
      var id            = $(this).attr('data-item-id');  
      var paso          = $(this).attr('data-item-paso');  
      var serie         = $(this).attr('data-item-serie');     
      var idserie       = $(this).attr('data-item-idserie');      
      var freg_tc       = $(this).attr('data-item-freg_tc');

      var diagnostico   = $(this).attr('data-item-diagnostico');
      var evaluacion    = $(this).attr('data-item-evaluacion');
      var obser         = $(this).attr('data-item-obser');


      $("#iddtcmodal").val(id);
      $("#seriemodal").val(serie);
      $("#diagnosticomodal").val(diagnostico);
      $("#evaluacionmodal").val(evaluacion);
      $("#observamodal").val(obser);
      $("#pasomodal").val(paso);

      $("#idserie").val(idserie);
      $("#freg_tc").val(freg_tc);  

  }); 

</script> 
<script>
  $(function () {
      //Initialize Select2 Elements
      //$('.select2').select2()

      //Initialize Select2 Elements
      $('.select2bs4').select2({
        theme: 'bootstrap4'
      })
  });
</script>


<script>
    $(document).ready(function(){
      $("#buscaserie_animal").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#resultTable tbody tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
      });
    });
</script>

<script>
    $(document).ready(function(){
      $("#chipt_id").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#resultTable tbody tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
      });
    });
</script> 


<script>
    $(document).ready(function(){
      $("#buscaserie_manga").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#resultManga tbody tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
      });
    });
</script> 

<script>
    $(document).ready(function(){
      $("#chipt_idmanga").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#resultManga tbody tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
      });
    });
</script> 





@stop
