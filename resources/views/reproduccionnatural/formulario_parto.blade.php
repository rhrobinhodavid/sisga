@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
  <div class="row"> <!-- Datos de Preñez-->
    <div class="col-md-12"> <!-- Col1 -->
      <div class="card min-cards">
        <form action="{{ route('parto_ft.crear', [$finca->id_finca, $series->id]) }}" method="POST" class="form-trans" id="form-parto">
        @csrf
        <div class="card-header">
        	<div class="col">
        		<h3 class="card-title title-header">Registro de Parto</h3>		
        	</div>
        	<div class="col">
        		<div class="form-check aling-boton my-2">
        			<label class="col-form-label mr-3">Método de Preñez:</label>
                @foreach($tipomonta as $item)
                <input 
                    type="radio" 
                    aria-label="Radio button for following text input"
                    name="metodo_prenez"
                    id="{{$item->nomenclatura}}" 
                    value="{{$item->id}}"

                    @if( ($item->nomenclatura=="mia") and ($servicioActivo==1) )
                      checked="true"
                    @endif

                    @if( ($item->nomenclatura=="nral") and ($servicioActivo==0) )
                      checked="true"
                    @endif
                    > <!--hardcode-->
                    <label class="checkbox" for= "metodo_prenez">{{$item->nombre}}</label>
                @endforeach()
	           </div>	
        	</div>
        </div>
          <!-- /.card-header -->
          <div class="card-body">
              <div class="row">
                <div class="col oculto">
                  <label class="col-form-label oculto">id_finca:</label>
                        <input 
                        class="form-control oculto" 
                        id="id_finca" 
                        type="text" 
                        name="id_finca"
                        readonly="true" 
                        value="{{$finca->id_finca}}">   
                </div>
                <div class="col oculto">
                  <label class="col-form-label oculto">idSerie:</label>
                        <input 
                        class="form-control oculto" 
                        id="idserie" 
                        type="text" 
                        name="idserie"
                        readonly="true" 
                        value="{{$series->id}}">   
                </div>
                <div class="col oculto">
                  <label class="col-form-label oculto">tgesta:</label>
                        <input 
                        class="form-control oculto" 
                        id="tgesta" 
                        type="text" 
                        name="tgesta"
                        readonly="true" 
                        value="{{$tgesta}}">   
                </div>
                <div class="col oculto">
                  <label class="col-form-label oculto">tsecado:</label>
                        <input 
                        class="form-control oculto" 
                        id="tsecado" 
                        type="text" 
                        name="tsecado"
                        readonly="true" 
                        value="{{$tsecado}}">   
                </div>
                <div class="col oculto">
                  <label class="col-form-label oculto">¿es temporada?:</label>
                        <input 
                        class="form-control oculto" 
                        id="estemporada" 
                        type="text" 
                        name="estemporada"
                        readonly="true" 
                        value="{{$estemporada}}">   
                </div>
                <div class="col oculto">
                  <label class="col-form-label oculto">id temporada:</label>
                        <input 
                        class="form-control oculto" 
                        id="idtemporada" 
                        type="text" 
                        name="idtemporada"
                        readonly="true" 
                        value="{{$id}}">   
                </div>
                <div class="col oculto">
                  <label class="col-form-label oculto">id ciclo:</label>
                        <input 
                        class="form-control oculto" 
                        id="idciclo" 
                        type="text" 
                        name="id_ciclo"
                        readonly="true" 
                        value="{{$id_ciclo}}">   
                </div>
                <div class="col">
                  <label class="col-form-label">Serie:</label>
                        <input 
                        class="form-control" 
                        id="serie" 
                        type="text" 
                        name="serie"
                        readonly="true" 
                        value="{{$series->serie}}">   
                </div>
                <div class="col">
                  <label class="col-form-label">Fec. Nac.:
                  </label>
                  <div class="input-group mb-3">
                  <input 
                  type="text" 
                  name="fnac_madre"
                  id="fnac_madre"
                  min="1980-01-01" 
                  max="2031-12-31"
                  class="form-control" 
                  readonly="true"
                  value="{{$series->fnac}}"
                  title="{{$series->fnac}}"
                  aria-label="fnac" aria-describedby="basic-addon2">
                  <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span></div>
                </div>
                <div class="col">
                  <label class="col-form-label">Edad (A-M):</label>
                        <input 
                        class="form-control" 
                        id="edad" 
                        type="text" 
                        name="edad"
                        readonly="true"
                        value="{{$edad}}">   
                </div>
                <div class="col">
                  <label class="col-form-label">Raza:</label>
                        <input 
                        class="form-control" 
                        id="raza" 
                        type="text" 
                        name="raza"
                        readonly="true"
                        value="{{$raza->nombreraza}}">   
                </div>
                <div class="col">
                  <label class="col-form-label">Lote:</label>
                    <input 
                    class="form-control" 
                    id="lotemadre" 
                    type="text" 
                    name="lotemadre"
                    readonly="true" 
                    value="{{$series->nombrelote}}">
                </div>
                <div class="col">
                  <label class="col-form-label">Peso Actual:</label>
                        <input 
                        class="form-control" 
                        id="pesoactual" 
                        type="text" 
                        name="pesoactual"
                        readonly="true" 
                        value="{{$series->pesoactual}}">
                </div>
              </div>
            <div class="row">
            	<div class="col">
                  <label class="col-form-label">Condición Corporal:</label>
                        <input 
                        class="form-control" 
                        id="condicorpo" 
                        type="text" 
                        name="condicorpo"
                        readonly="true"
                        value="{{$condicorpo->nombre_condicion}}">   
              </div>
            <div class="col">
    	  				<label class="col-form-label">Fec. Ultimo Servicio:</label>
    				    	<div class="input-group mb-3">
    						  	<input 
    						  	type="date" 
    						  	id="fecus"
    						  	name="fecus"
    						  	min="1980-01-01" 
    					  		max="2031-12-31"
    						  	class="form-control" 
    						  	readonly="true"
    						  	value="{{$series->fecus}}"
                                title="{{$series->fecus}}"
    						  	aria-label="fecu" aria-describedby="basic-addon2">
    							<span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
    						</div>
	  			</div>
		        <div class="col">
	  				<label class="col-form-label">Fec. Ultimo Parto:</label>
				    	<div class="input-group mb-3">
						  	<input 
						  	type="date" 
						  	id="fecup"
						  	name="fecup"
						  	min="1980-01-01" 
					  		max="2031-12-31"
						  	class="form-control" 
						  	readonly="true"
						  	value="{{$series->fecup}}"
                            title="{{$series->fecup}}"
						  	aria-label="fecup" aria-describedby="basic-addon2">
							<span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
						</div>
	  			</div>
	            <div class="col">
					<label class="col-form-label">IEEP:</label>
	              	<input 
	              	class="form-control" 
	              	id="ier" 
	              	type="text" 
	              	name="ier"
	              	readonly="true" 
	              	value="{{$ieep}}">
				</div>
				<div class="col">
					<label class="col-form-label">IDA:</label>
	              	<input 
	              	class="form-control" 
	              	id="ida" 
	              	type="text" 
	              	name="ida"
	              	readonly="true" 
	              	value="{{$ida}}">
				</div>
            </div>  
            <div class="row">
                <div class="col">
	                <label class="col-form-label">F. Estimada de Preñez:
	                </label>
                  <div class="input-group mb-3">
                    <input 
                    type="date" 
                    id="festipre"
                    name="festipre"
                    min="1980-01-01" 
                    max="2031-12-31"
                    class="form-control" 
                    readonly="true"
                    value="{{$festipre}}"
                    title="{{$festipre}}"
                    aria-label="festipre" aria-describedby="basic-addon2">
                    <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                </div>	
                </div>
                <div class="col">
                    <label class="col-form-label">F. Apróx de Secado:
                  	</label>
                  	<div class="input-group mb-3">
                    <input 
                    type="date" 
                    id="faprosecado"
                    name="faprosecado"
                    min="1980-01-01" 
                    max="2031-12-31"
                    class="form-control" 
                    readonly="true"
                    value="{{$faprosecado}}"
                    title="{{$faprosecado}}"
                    aria-label="faprosecado" aria-describedby="basic-addon2">
                    <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                  </div>
                </div>
                <div class="col">
                  <label class="col-form-label">F. Apróx de Parto:</label>
                    <div class="input-group">
                          <span class="input-group-text title-filed">Desde</span>
                          <input type="date" id="desde" name="fapropartoini" class="form-control" min="1980-01-01" max="2031-12-31" aria-label="desde" aria-describedby="basic-addon2" readonly="true" value="{{$fechAproxPartoIni}}">

                          <input type="date" id="hasta" name="fapropartofin" class="form-control" min="1980-01-01" max="2031-12-31" aria-label="hasta" aria-describedby="basic-addon2" readonly="true" value="{{$fechAproxPartoFin}}">
                    </div>
                </div>
              </div>
              <div class="row">  

                <div class="col">
                	<label class="col-form-label" id="labeldias">Días de Preñez:</label>
                        <input 
                        class="form-control" 
                        id="diaprenez" 
                        type="number" 
                        name="diaprenez"
                        min="0"
                        max="365"
                        readonly="true" 
                        value="{{$diasprenez}}"
                        > 
                    <label class="col-form-label" id="labelmeses">Meses de Preñez:</label>
                        <input 
                        class="form-control" 
                        id="mesesprenez" 
                        type="number" 
                        name="mesesprenez"
                        min="0"
                        max="12"
                        readonly="true"
                        value="{{$mesesprenez}}"
                        >     
                </div>
                  <div class="col">
                  <label class="col-form-label" id="labeldias">Nro.Parto:</label>
                        <input 
                        class="form-control" 
                        id="nroparto" 
                        type="number" 
                        name="nroparto"
                        min="0"
                        max="365"
                        readonly="true"
                        value="{{$series->npartorepor}}"
                        > 
                </div>
                <div class="col">
                   <label class="col-form-label" id="labelmeses">Nro. Aborto:</label>
                        <input 
                        class="form-control" 
                        id="nroaborto" 
                        type="number" 
                        name="nroaborto"
                        min="0"
                        max="20"
                        readonly="true"
                        value="{{$series->nabortoreport}}" 
                        >     
                </div>
            </div>
          </div>
          <!-- /.card-body -->
      </div>
  </div>
  <div class="row my-2">  
      <div class="col"> 
        <div role="tabpanel">
          <div class="form-group">
            <div class="custom-control custom-checkbox aling-boton">
              <input class="custom-control-input" name="tipoparto" type="checkbox" id="customCheckbox1">
              <label for="customCheckbox1" class="custom-control-label">Parto Morochos</label>
            </div>  
          </div>
          <h3 class="title-header">Ficha de Nacimiento</h3>
          <ul class="nav nav-tabs tab-cri" role="tablist">
            <li id="cria1" class="nav-item title-tipo" role="presentation">
              <a class="nav-link active" href="#seccion1" arial-controls="seccion1" data-toggle="tab" role="tab">Cría 1</a>
            </li>
            <li  id="cria2" class="nav-item title-tipo" role="presentation">
              <a class="nav-link" href="#seccion2" arial-controls="seccion2" arial-controls="" data-toggle="tab" role="tab">Cría 2</a>
            </li>
          </ul>
          <div class="tab-content">
            <div class="tab-pane active" role="tabpanel" id="seccion1">
              <div class="col-md-12 my-2"> <!-- Col1 -->
                <div class="row">
                  <div class="form-check title-tipo">
                    <label class="col-form-label mr-3">Condición de Nacimiento:</label>
                    <input 
                      type="radio" 
                      aria-label="Radio button for following text input"
                      name="condicionnac1"
                      value="1"
                      id="vivo" 
                      checked>
                    <label class="checkbox"  for= "metodo_prenez">Vivo</label>
                    <input 
                      type="radio" 
                      aria-label="Radio button for following text input"
                      name="condicionnac1"
                      value="0"
                      id="muerto"
                      >
                      <label class="checkbox"  for="metodo_prenez">Muerto</label>
                  </div> 
                </div>
                <div class="card becerrovivo">
                  <div class="card-header">
                    <div class="form-check title-tipo">
                      <h3 class="title-header">Registro de Nacido Vivo</h3> 
                    </div> 
                  </div>
                  @if(session('msj'))
                  <div class="alert alert-success alert-dismissible fade show" role="alert">
                      <strong>¡Felicidades!</strong> {{ session('msj') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @endif
                  @error('seriecria1')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Serie de la Cría es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  
                  @error('razacria1')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Raza de la Cría es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  @error('pesoicria1')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Peso de la Cría es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  @error('lotecria1')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Lote Estratégico es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  @error('condicorpocria1')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Condición Corporal es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  @error('fnac')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Fecha de Nacimiento es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <label class="col-form-label title-tipo">Serie Cría:</label>
                            <input 
                              class="form-control" 
                              id="seriecria1" 
                              type="text" 
                              placeholder="Serie Cría"
                              name="seriecria1"
                              value=""
                             >
                        </div>
                        <div class="col">
                           <label class="col-form-label title-tipo">Chip Asignado:</label>
                          <input type="text" name="chiptid1" id="chiptid1" class="form-control float-right" placeholder="Buscar N° de Chip">
                        </div>
                        <div class="col">
                            <label class="col-form-label title-tipo">Sexo:</label>
                              <select class="form-select" name="sexocria1" 
                                id="sexo" aria-label="select example">
                                    <option value="0" selected>Hembra</option>
                                    <option value="1">Macho</option>
                              </select> 
                        </div>
                        <div class="col">
                            <label class="col-form-label title-tipo">Color de Pelaje:</label>
                                <select class="form-select" id="colorpelaje" name="colorpelaje" aria-label="select example">
                                <option value="" selected>Seleccione una opción</option>
                                @foreach ($colorpelaje as $item)
                                <option value="{{ $item->nombre }}">{{ $item->nombre}}
                                </option>
                                @endforeach()   
                                </select>  
                        </div>
                       
                    </div>

                    <div class="row">
                        <div class="col">
                            <label class="col-form-label title-tipo">Raza:</label>
                              <select class="form-select" id="razacria1" name="razacria1" aria-label="select example">
                                <option value="" selected>Seleccione una opción</option>
                                @foreach ($razacria as $item)
                                <option value="{{ $item->nombreraza }}">{{ $item->descripcion." (".$item->nombreraza.")" }}
                                </option>
                                @endforeach() 
                              </select>  
                        </div>
                        <div class="col">
                          <label class="col-form-label title-tipo">Lote Estratégico:</label>
                          <select class="form-select" id="lotecria1" name="lotecria1" aria-label="select example">
                            <option value="{{$series->nombrelote}}" selected>{{$series->nombrelote}}</option>
                            @foreach ($loteEstrategico as $item)
                                <option value="{{ $item->nombre_lote }}">{{ $item->nombre_lote }}
                                </option>
                              @endforeach()
                         </select> 
                        </div>
                        <div class="col oculto">
                            <label class="checkbox oculto" for= "cambiolote">Cambio Lote false:</label>
                            <input 
                              type="radio" 
                              aria-label="Radio button for following text input"
                              name="cambiolote"
                              id="cambiolotefalse" 
                              value="0"
                              > 
                            <label class="checkbox oculto" for= "cambiolote">Cambio Lote true</label>
                            <input 
                              type="radio" 
                              aria-label="Radio button for following text input"
                              name="cambiolote"
                              id="cambiolotetrue" 
                              value="1"
                              > 
                        </div>    
                        <div class="col">
                          <label class="col-form-label title-tipo">Peso Nac. (kg):</label>
                          <input 
                          class="form-control" 
                          id="pesoicria1" 
                          type="number" 
                          name="pesoicria1" 
                          min="{{$pMin}}" 
                          step="any"
                          placeholder="Peso de Nacimiento" 
                          value=""> 
                        </div> 
                    </div>
                    <!-- end first line-->

                    <div class="row">
                      <div class="col-3">
                        <label class="col-form-label title-tipo">Condición Corporal:</label>
                        <select class="form-select" id="condicorpocria1" name="condicorpocria1" aria-label="select example">
                          <option value="" selected>Seleccione una opción</option>
                          @foreach ($condiCorpoCria as $item)
                          <option value="{{ $item->nombre_condicion }}">{{ $item->nombre_condicion }}
                          </option>
                          @endforeach() 
                        </select>
                      </div>
                       <div class="col">
                          <label class="col-form-label title-tipo">Observación:</label>
                          <input 
                          class="form-control" 
                          id="observa" 
                          type="text"
                          name="observa"
                          maxlength="180"                   
                          value="">
                      </div>  
                      <div class="col-3">
                        <label class="col-form-label title-tipo">Fec. Nac.:</label>
                        <div class="input-group mb-3">
                          <input 
                          type="date" 
                          name="fnac"
                          id="fnac"
                          min="1980-01-01" 
                          max="{{$fechaHoy}}"
                          class="form-control" 
                          aria-label="fnac" aria-describedby="basic-addon2">
                          <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                        </div>
                      </div> 
                    </div>
               
                  </div> <!-- /.card-body -->
            
                </div>
                <div class="card becerromuerto"> <!-- Registro por Nacimiento Muerto -->
                  <div class="card-header">
                    <div class="form-check title-tipo">
                      <h3 class="title-header">Registro de Nacido Muerto</h3> 
                    </div> 
                  </div>
                  @if(session('msj'))
                  <div class="alert alert-success alert-dismissible fade show" role="alert">
                      <strong>¡Felicidades!</strong> {{ session('msj') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @endif
                   @error('fnacmuerte')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Fecha de Nacido es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  @error('muerterazacria1')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Raza es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                   @error('causamuerte1')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Causa de Muerte es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  @error('observamuerte1')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Observacioón es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  <div class="card-body">
                    <div class="row">
                      <div class="col">
                        <label class="col-form-label title-tipo">Observación:</label>
                        <input 
                        class="form-control text-area" 
                        id="observamuerte1" 
                        type="text"
                        name="observamuerte1"
                        maxlength="180"                   
                        value="{{ old('observa') }}"> 
                      </div>
                    </div>

                    <div class="row">
                      <div class="col">
                         <label class="col-form-label title-tipo">Raza:</label>
                          <select class="form-select" id="muerterazacria1" name="muerterazacria1" aria-label="select example">
                            <option value="" selected>Seleccione una opción</option>
                            @foreach ($razacria as $item)
                            <option value="{{ $item->nombreraza }}">{{ $item->descripcion." (".$item->nombreraza.")" }}
                            </option>
                            @endforeach() 
                          </select>  
                      </div>
                      <div class="col">
                          <label class="col-form-label title-tipo">Causa:</label>
                          <select class="form-select" id="causamuerte1" name="causamuerte1" aria-label="select example">
                            <option value="" selected>Seleccione una opción</option>
                            @foreach ($causamuerte as $item)
                            <option value="{{ $item->nombre }}">{{ $item->nombre }}
                            </option>
                            @endforeach() 
                            
                          </select>  
                      </div>
                      <div class="col">
                        <label class="col-form-label title-tipo">Fec. Nac.:</label>
                        <div class="input-group mb-3">
                          <input 
                          type="date" 
                          name="fnacmuerte"
                          id="fnacmuerte"
                          min="1980-01-01" 
                          max="{{$fechaHoy}}"
                          class="form-control" 
                          aria-label="fnac" aria-describedby="basic-addon2">
                          <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                        </div>
                      </div> 
                    </div>                  
                  </div> <!-- /.card-body -->
                </div>
              </div>  
            </div>
            <div class="tab-pane" role="tabpanel" id="seccion2">
                <div class="col-md-12 my-2"> <!-- Col1 -->
                <div class="row">
                  <div class="form-check title-tipo">
                    <label class="col-form-label mr-3">Condición de Nacimiento:</label>
                    <input 
                      type="radio" 
                      aria-label="Radio button for following text input"
                      name="condicionnac2"
                      value="1"
                      id="vivo2" 
                      checked>
                    <label class="checkbox"  for= "metodo_prenez">Vivo</label>
                    <input 
                      type="radio" 
                      aria-label="Radio button for following text input"
                      name="condicionnac2"
                      value="0"
                      id="muerto2"
                      >
                      <label class="checkbox"  for="metodo_prenez">Muerto</label>
                  </div> 
                </div>

                <div class="card becerrovivo">
                  <div class="card-header">
                    <div class="form-check title-tipo">
                      <h3 class="title-header">Registro de Nacido Vivo</h3> 
                    </div> 
                  </div>
                  @if(session('msj'))
                  <div class="alert alert-success alert-dismissible fade show" role="alert">
                      <strong>¡Felicidades!</strong> {{ session('msj') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @endif
                   @error('seriecria2')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Serie de la Cría es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  @error('sexocria2')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Sexo de la Cría es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  @error('razacria2')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Raza de la Cría es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  @error('pesoicria2')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Peso de la Cría es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  @error('lotecria2')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Lote Estratégico es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  @error('condicorpocria2')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Condición Corporal es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  @error('fnac2')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Fecha de Nacimiento es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  <div class="card-body">
                    <div class="row">
                        <div class="col">
                          <label class="col-form-label title-tipo">Serie Cría: </label>
                          <input 
                          class="form-control" 
                          id="seriecria2" 
                          type="text" 
                          placeholder="Serie Cría"
                          name="seriecria2"
                          value=""
                         >
                        </div>
                        <div class="col">
                           <label class="col-form-label title-tipo">Chip Asignado:</label>
                          <input type="text" name="chiptid2" id="chiptid2" class="form-control float-right" placeholder="Buscar N° de Chip">
                        </div>
                        <div class="col">
                          <label class="col-form-label title-tipo">Sexo:</label>
                          <select class="form-select" name="sexocria2" 
                            id="sexo2" aria-label="select example">
                                <option value="0" selected>Hembra</option>
                                <option value="1">Macho</option>
                          </select> 
                        </div>
                        <div class="col">
                            <label class="col-form-label title-tipo">Color de Pelaje:</label>
                                <select class="form-select" id="colorpelaje1" name="colorpelaje1" aria-label="select example">
                                <option value="" selected>Seleccione una opción</option>
                                @foreach ($colorpelaje as $item)
                                <option value="{{ $item->nombre }}">{{ $item->nombre}}
                                </option>
                                @endforeach()   
                                </select>  
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                          <label class="col-form-label title-tipo">Raza:</label>
                          <select class="form-select" name="razacria2" aria-label="select example">
                            <option value="" selected>Seleccione una opción</option>
                            @foreach ($razacria as $item)
                            <option value="{{ $item->nombreraza }}">{{ $item->descripcion." (".$item->nombreraza.")" }}
                            </option>
                            @endforeach() 
                          </select>  
                        </div>
                        <div class="col">
                          <label class="col-form-label title-tipo">Lote Estratégico:</label>
                          <select class="form-select" id="lotecria2" name="lotecria2" aria-label="select example">
                            <option value="{{$series->nombrelote}}" selected>{{$series->nombrelote}}</option>
                            @foreach ($loteEstrategico as $item)
                                <option value="{{ $item->nombre_lote }}">{{ $item->nombre_lote }}
                                </option>
                              @endforeach()
                         </select> 
                        </div> 
                        <div class="col oculto">
                            <label class="checkbox oculto" for= "cambiolote2">Cambio Lote false:</label>
                            <input 
                              type="radio" 
                              aria-label="Radio button for following text input"
                              name="cambiolote2"
                              id="cambiolotefalse2" 
                              value="0"
                              > 
                            <label class="checkbox oculto" for= "cambiolote2">Cambio Lote true</label>
                            <input 
                              type="radio" 
                              aria-label="Radio button for following text input"
                              name="cambiolote2"
                              id="cambiolotetrue2" 
                              value="1"
                              > 
                        </div>
                        <div class="col oculto">
                            <label class="checkbox oculto" for= "asignacionloteprod">Asignacion Lote false:</label>
                            <input 
                              type="radio" 
                              aria-label="Radio button for following text input"
                              name="asignacionloteprod"
                              id="asignacionloteprodfalse" 
                              value="0"
                              > 
                            <label class="checkbox oculto" for= "asignacionloteprod">Asignacion Lote true</label>
                            <input 
                              type="radio" 
                              aria-label="Radio button for following text input"
                              name="asignacionloteprod"
                              id="asignacionloteprodtrue" 
                              value="1"
                              > 
                        </div> 
                        <div class="col oculto">    
                          <input class="form-control oculto" id="idRegOperation" type="text" name="idRegOperation" readonly="true" value="">
                        </div>   
    
                        <div class="col">
                          <label class="col-form-label title-tipo">Peso Nac. (kg):</label>
                          <input 
                          class="form-control" 
                          id="pesoicria2" 
                          type="number" 
                          name="pesoicria2" 
                          min="{{$pMin}}" 
                          step="any"
                          placeholder="Peso de Nacimiento" 
                          value=""> 
                        </div>
                    </div>
                    <div class="row">
                     
                      <div class="col-3">
                        <label class="col-form-label title-tipo">Condición Corporal:</label>
                        <select class="form-select" id="condicorpocria2" name="condicorpocria2" aria-label="select example">
                          <option value="" selected>Seleccione una opción</option>
                          @foreach ($condiCorpoCria as $item)
                          <option value="{{ $item->nombre_condicion }}">{{ $item->nombre_condicion }}
                          </option>
                          @endforeach() 
                        </select>
                      </div>
                      <div class="col">
                          <label class="col-form-label title-tipo">Observación:</label>
                          <input 
                          class="form-control text-area" 
                          id="observa2" 
                          type="text"
                          name="observa2"
                          maxlength="180"                   
                          value="{{ old('observa') }}">
                      </div>
                      <div class="col-3">
                        <label class="col-form-label title-tipo">Fec. Nac.:</label>
                        <div class="input-group mb-3">
                          <input 
                          type="date" 
                          name="fnac2"
                          id="fnac2"
                          min="1980-01-01" 
                          max="{{$fechaHoy}}"
                          class="form-control" 
                          aria-label="fnac" aria-describedby="basic-addon2">
                          <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                        </div>
                      </div> 
                    </div>
                  </div> <!-- /.card-body -->
                </div>
                <div class="card becerromuerto"> <!-- Registro por Nacimiento Muerto -->
                  <div class="card-header">
                    <div class="form-check title-tipo">
                      <h3 class="title-header">Registro de Nacido Muerto</h3> 
                    </div> 
                  </div>
                  @if(session('msj'))
                  <div class="alert alert-success alert-dismissible fade show" role="alert">
                      <strong>¡Felicidades!</strong> {{ session('msj') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @endif
                   @error('fnacmuerte2')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Fecha de Nacido es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  @error('muerterazacria2')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Raza es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                   @error('causamuerte2')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>El campo Causa de Muerte es Requerido.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  @enderror
                  <div class="card-body">
                    <div class="row">
                      <div class="col">
                        <label class="col-form-label title-tipo">Observación:</label>
                        <input 
                        class="form-control text-area" 
                        id="observamuerte2" 
                        type="text"
                        name="observamuerte2"
                        maxlength="180"                   
                        value="{{ old('observa') }}"> 
                      </div>
                    </div>
                    <div class="row">
                      <div class="col">
                       <label class="col-form-label title-tipo">Raza:</label>
                        <select class="form-select" id="muerterazacria2" name="muerterazacria2" aria-label="select example">
                          <option value="" selected>Seleccione una opción</option>
                          @foreach ($razacria as $item)
                          <option value="{{ $item->nombreraza }}">{{ $item->descripcion." (".$item->nombreraza.")" }}
                          </option>
                          @endforeach() 
                        </select>  
                      </div>
                      <div class="col">
                        <label class="col-form-label title-tipo">Causa:</label>
                        <select class="form-select" id="causamuerte2" name="causamuerte2" aria-label="select example">
                          <option value="" selected>Seleccione una opción</option>
                          @foreach ($causamuerte as $item)
                          <option value="{{ $item->nombre }}">{{ $item->nombre }}
                          </option>
                          @endforeach() 
                        </select>  
                      </div>
                      <div class="col">
                        <label class="col-form-label title-tipo">Fec. Nac.:</label>
                        <div class="input-group mb-3">
                          <input 
                          type="date" 
                          name="fnacmuerte2"
                          id="fnacmuerte2"
                          min="1980-01-01" 
                          max="{{$fechaHoy}}"
                          class="form-control" 
                          aria-label="fnac" aria-describedby="basic-addon2">
                          <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                        </div>
                      </div> 
                    </div>
                  </div> <!-- /.card-body -->
                  
                </div>
              </div>  
            </div>
            <div class="card-footer clearfix">
              <button type="submit" class="btn alert-success aling-boton">
              <i class="fas fa-save"></i> Registrar</button>
              <a href="{{ route('series_activas', $finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
            </div> <!-- Cria 1 Vivo-->
          </form>
          </div>
        </div>
      </div>
  </div>
  <div class="col-md-12"> <!-- Listado de Nacimiento para la serie -->
      <div class="card ">
        <div class="card-header">
          <h3 class="card-title title-header">Lista de Partos Registrados</h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
        <thead>
          <tr>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th colspan="5" style="text-align: center; background-color: #eaeaea;">Cría 1</th>
          
            <th colspan="5" style="text-align: center; background-color: #fff;">Cría 2</th>
            <th colspan="2" style="text-align: center; background-color: #eaeaea;">Datos por Mortalidad</th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
            <th></th>
          </tr>
           <tr>
            <th scope="col">Serie</th>
            <th scope="col">Tipología A. Parto</th>
            <th scope="col">Tipología Actual</th>
            <th scope="col">F. Parto Anterior</th>
            <th scope="col">F. Parto</th>
            <th scope="col">Serie</th>
            <th scope="col">Sexo</th>
            <th scope="col">Lote</th>
            <th scope="col">Peso</th>
            <th scope="col">Observación</th>
            <th scope="col">Serie</th>
            <th scope="col">Sexo</th>
            <th scope="col">Lote</th>
            <th scope="col">Peso</th>
            <th scope="col">Observación</th>
            <th scope="col">Causa de Muerte</th>
            <th scope="col">Observación</th>
            <th scope="col">IEEP</th>
            <th scope="col">Acción</th>
          </tr>
        </thead>
        <tbody>
         @foreach($parto as $item)
          <tr>
            <td>
              {{ $item->serie }}
            </td>
            <td>
              {{ $item->tipoap }}
            </td>
            <td>
              {{ $item->tipo }}
            </td>
            <td>
              @if( !is_null($item->fecup) )
                {{\Carbon\Carbon::parse($item->fecup)->format('d-m-Y')}}
              @endif
            </td>
            <td>
              @if( !is_null($item->fecpar) )
              {{\Carbon\Carbon::parse($item->fecpar)->format('d-m-Y')}}
              @endif
            </td>
            <td>
              {{ $item->becer}}
            </td>
            <td style="text-align: center; ">
                @if(is_null($item->sexo))
                @endif
                @if( !(is_null($item->sexo) ) and ($item->sexo==0) )
                H
                @endif
                @if( !(is_null($item->sexo) ) and ($item->sexo==1) )
                M
                @endif
            </td>
            <td>
              {{ $item->lotebecerro }}
            </td>
            <td>
              {{ $item->pesoib }}
            </td>
            <td>
              {{ $item->obspar }}
            </td>
          
             <td>
              {{ $item->becer1}}
            </td>
            <td> 
                @if(is_null($item->sexo1))
                @endif
                @if( !(is_null($item->sexo1) ) and ($item->sexo1==0) )
                H
                @endif
                @if( !(is_null($item->sexo1) ) and ($item->sexo1==1) )
                M
                @endif
            </td>
            <td>
              {{ $item->lotebecerro1 }}
            </td>
            <td>
              {{ $item->pesoib1 }}
            </td>
            <td>
              {{ $item->obspar1 }}
            </td>
             <td>
              {!! $item->causanm==null?$item->causanm1:$item->causanm !!}
            </td>
            <td>
              {!! $item->obsernm==null?$item->obsernm1:$item->obsernm !!}
            </td>
            <td>
              {{ $item->ientpar }}
            </td>
            <td>
              @if(!$item->estemporada)
                @if($loop->first)
                  <form action="{{route('parto_ft.eliminar',[$finca->id_finca, $series->id, $item->id]) }}" class="d-inline form-delete" method="POST">
                  @method('DELETE')
                  @csrf
                    <button type="submit" class="btn btn-danger btn-sm">
                      <i class="far fa-trash-alt"></i>
                    </button>
                  </form> 
                @endif
            @endif
            </td>
          </tr>
          @endforeach()
        </tbody>
        </table>  
        </div>
        <!-- /.card-body -->
        <div class="card-footer clearfix">
       
        </div>
      </div>
  </div>
</div>
</div>
@stop

@section('css')
<!-- CSS only -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
    <link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/admin_custom.css">
   
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
@stop

@section('js')
  <!-- JavaScript Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>

  <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

   {!! Html::script('js/jquery-3.5.1.min.js')!!}
   <!--{!! Html::script('daterangepicker/daterangepicker.js')!!} -->
   {!! Html::script('js/dropdown.js')!!}
   {!! Html::script('js/sweetalert2.js')!!} 
   
  <script type="text/javascript">
    
    $(".alert-dismissible").fadeTo(5000, 500).slideUp(500, function(){
    $(".alert-dismissible").alert('close');

  });
  
  </script>
   
  @if(session('mensaje')=='ok')
      <script>
        Swal.fire({
        title: '¡Eliminado!',
        text:  'Registro Eliminado Satisfacoriamente',
        icon:  'success'
      })
      </script>
  @endif
  
  @if(session('parto')=='tempactiva')
      <script>
        Swal.fire({
        title: '¡Serie en Temporada de Monta Activa!',
        text:  'No se puede registrar un parto por esta vía, ya que esta serie está en una temporada de Monta que no se ha cerrado',
        icon:  'info'
      })
      </script>
  @endif
  
  @if (session('info')=='int')
    <script>
        Swal.fire({
        text:'No se puede registrar un parto donde el Tiempo de Preñez Estimada, no ha cumplido al Tiempo de Gestación',
        icon: 'info',
        title:'¡Registro de Parto!'
      })
    </script>
  @endif
  
  @if (session('mensaje')=='info')
      <script>
        Swal.fire({
        text:'El registro no pudeo ser guardado',
        icon: 'error',
        title:'¡Registro no Salvado!'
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
  
   @if (session('info')=='ok')
      <script>
        Swal.fire({
        text:'Esta serie No posee un Registro de Preñez Registrado',
        icon: 'info',
        title:'¡Registro de Parto!'
      })
      </script>
   @endif
  
   @if (session('infoser')=='ok')
      <script>
        Swal.fire({
        text:'Este Registro de Preñez no tiene un Servicio Registrado',
        icon: 'error',
        title:'¡Registro de Preñez Sin Servicio Previo!'
      })
      </script>
   @endif

  
<script>
  
  
  var propositoLeche = @json($esProduccionLeche);
  var loteProdMax    = @json($loteProdMax);
  var prenezActiva   = @json($prenezActiva);

   $("#asignacionloteprodfalse").prop('checked', true);
   
   if(propositoLeche && loteProdMax === null){
      Swal.fire({
        title: '¡Falta configurar umbrales!',
        text:  'La unidad de producción actual está designada como "Propósito Lechero", pero no cuenta con los parámetros métricos requeridos para operar el módulo.',
        icon:  'warning',
        allowOutsideClick: false
      }).then((result)=>{
          if (result.value){
            window.history.back();
          }  
        })  

                   
   } else if ( propositoLeche && prenezActiva) {
       
        Swal.fire({
            title: '¡Asignación de Lote Producción!',
            text:  'Vientre en inicio de lactancia ¿Desea Asignarla al lote '+ loteProdMax +' ?',
            icon:  'info',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Asignar',
            cancelButtonText: 'No Asignar',
            allowOutsideClick: false
            }).then((result)=>{
                if (result.value){
                    //Si el resultado fue reasignar    
                    //se cambia el valor del checked del campo cambio lote
                    $("#asignacionloteprodtrue").prop('checked', true);
                } else {
                    //Si no se confirma la preñez por inseminacion
                    //1.- Se decuelve el cambio al check
                    $("#asignacionloteprodfalse").prop('checked', true);
                    //$("#lotecria1").val(lotemadre);

                }  
            })
    } 
  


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
    }).then((respuesta)=>{
      if (respuesta.value){
        this.submit();
      }
    })
    }); 
</script>  

@if(session('msj_duplicado')=='duplicado')
  <script>
    Swal.fire({
      title: '¡Nro. Serie Duplicado!',
      text:  '¡Por favor! revise el número de Serie del Animal, Está intentando registrar un número de serie que ya existe',
      icon:  'info',               
        })
  </script>
@endif 

@if(session('msj_duplicado')=='chipduplicado')
  <script>
    Swal.fire({
      title: '¡Nro. Chip Duplicado!',
      text:  '¡Por favor! revise el número de Chip del Animal, Está intentando registrar un número de chip que ya existe',
      icon:  'info', 
      allowOutsideClick: false              
        })
  </script>
@endif 


@if(session('campo_duplicado')=='duplicado')
<script>
  Swal.fire({
    title: '¡Partos Morochos con Nro. de Serie Duplicado!',
    text:  '¡Por favor! revise los números de Series de las Crías, Está intentando registrar un parto morocho con número de serie iguales',
    icon:  'info',               
  })
</script>
@endif   

@if (session('inf')=='mensaje')
<script>
  Swal.fire({
    text:'Esta serie ya posee un Parto registrado recientemente, ¡Por favor verifique!',
    icon: 'info',
    title:'¡Registro de Parto!'
  })
</script>
@endif

@if(Session::has('msj_pre'))
  <script>

      // Obtenemos los parametros de la salida vienen del controlador
      let stringparametros = '{{ Session::get('msj_pre') }}';
      
      let arrparametros = stringparametros.split('~');

      /*Obtenemos los valores de*/
      parto_morocho = arrparametros[0];
      datos          = arrparametros[1];
      requestvar    = JSON.parse(datos.replace(/&quot;/g,'"'))   

      id_finca      = requestvar.id_finca;
      serie         = requestvar.serie;
     
      toroTemporada = arrparametros[2];
      toroPajuela   = arrparametros[3];
      resp          = arrparametros[4];
      esTemporada   = arrparametros[5];
      toros         = arrparametros[6];
      metodoPrenez  = arrparametros[7];

      // agreganmos la ruta donde se hara la salida
      var url_data = '/home/sisga-admin/finca/'+id_finca+'/ganaderia/parto-fuera-tiempo-gestacion';

      // Agregamos el token del form
      var _token = $("input[name=_token]").val();
                    
      Swal.fire({
          title:'¿Desea registrar el Parto para el Vientre '+serie+'?',
          text:"Está intentando registrar un parto donde el tiempo de gestación está extemporáneo",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Aceptar',
          cancelButtonText: 'Cancelar',
          allowOutsideClick: false
        }).then((resultado)=>{
        if (resultado.value){
         
           // Ajax
            $.ajax({
                type:'POST',
                url: url_data,
                data: {parto_morocho,id_finca, requestvar, toroTemporada, toroPajuela, resp, esTemporada, toros, metodoPrenez,
                     _token: _token  
                },               
                success:function(e){
                        Swal.fire({
                        text:'Registro Agregado con Exito',
                        icon: 'success',
                        title:'¡Registro de Parto!'
                    }).then((e)=>{
                        if(e.value){
                            location.reload(true);
                        }
                    })
                }
            });  

        }
      })  
  </script>  
@endif


@if(session('msj_p')=='pR')
  <script>
  Swal.fire({
    title: '¡Parámetros de Reproducción!',
    text:  'Finca sin parámetros de Reproducción , ¡Valla! a la Sección Variables de Control y Agregue un Valor.  ',
    icon:  'info'
  })
  </script>
@endif

@if(session('msj_p')=='pP')
<script>
  Swal.fire({
    title: '¡Parámetros de Producción Lactea!',
    text:  'Finca sin parámetros de Producción Lactea, ¡Valla! a la Sección Variables de Control y Agregue un Valor.  ',
    icon:  'info'
  })
</script>
@endif

@if(session('msj_t')=='tG')
  <script>
      Swal.fire({
      title: '¡Tiempos de Gestación!',
      text:  'Finca sin Tiempo de Gestación , ¡Valla! a la Sección Variables de Control y Agregue un Valor.  ',
      icon:  'info'
      })
  </script>
@endif  

@if(session('msjpre')=='sinpre')
  <script>
    Swal.fire({
      title: '¡Este parto no puede ser registrado!',
      text:  'Se sugiere validar la información de preñez para ésta serie, ya que está intentando crear un parto de esta serie que no posee información de preñez.',
      icon:  'info',
      allowOutsideClick: false
    })
  </script>
@endif

@if(session('parto')=='fueralimites')
  <script>
    Swal.fire({
      title: '¡Ops! Algo no esta bien',
      text:  'Este registro de parto se encuentra fuera de los rangos establecidos en sistema.',
      icon:  'info',
      allowOutsideClick: false
    })
  </script>
@endif



@stop
