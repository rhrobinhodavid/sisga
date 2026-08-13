@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop 

@section('content')

<div class="container">
	<div class="row">
		<div class="col my-2">
			<a href="{{route('view_pedigree_paju.index',$finca->id_finca)}}" class="btn btn-primary btn-sm float-left"><i class="fas fa-arrow-up"></i> Pedigree </a>
		</div>
	</div>
	<div class="row">
		<div class="col">
			<div class="card min-cards">
				<div class="card-header">
					<div class="row">
						<div class=" col title-header ml-2">Editando la Ficha de Gando.: {{ $serie->serie }}
						</div>
						
						<div class="col">
								 <div class="card-tools">
					                <form method="GET" action="{{route('fichaganado.editar',[$finca->id_finca, $serie->serie]) }}" role="search">
					               	 	<div class="card-tools search-table">
					                    <div class="input-group input-group-sm">
					                      <input type="text" name="serie" id="buscaserie" class="form-control float-right" placeholder="Buscar serie...">

					                      <input type="text" name="buscachip" id="buscachip" class="form-control float-right" placeholder="Buscar N° de Chip">
					                        <div class="input-group-append">
					                          <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
					                        </div>
					                    </div>
					                	</div>
					              	</form>
				                </div>
			            </div>
					</div>
					<div class="row">
						<div class="col">
                       		<a href="#" class="enlace my-2  float-left" id="{{$serie->id}}" title="Ver datos de salida" alt="Ver datos de salida" data-bs-toggle="modal" data-bs-target="#medicalHistoryModal"><i class="fas fa-regular fa-notes-medical"></i> Ver Historial Médico </a>  
						</div>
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
				<div class="card-body">
					<div class="form-registro">
						<form action="{{ route('fichaganado.update', [$serie->serie,$finca->id_finca]) }}" method="POST">
						@method('PUT')	
						@csrf
						@error('serie')
							<div class="alert alert-warning alert-dismissible fade show" role="alert">
							<span>
								<strong>¡Atención! </strong>El campo Serie es obligatorio o <strong>Ya existe</strong>
							</span>
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
							</div>
						@enderror
						@error('fechasalida')
							<div class="alert alert-warning alert-dismissible fade show" role="alert">
							<span>
								<strong>Atención! </strong>El campo Fecha de Salida es requerido.
							</span>         
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
							</div>
						@enderror		
						@error('sexo')
							<div class="alert alert-warning alert-dismissible fade show" role="alert">
							<span>
								<strong>Atención! </strong>El campo sexo es requerido.
							</span>         
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
							</div>
						@enderror
						@error('fnac')
							<div class="alert alert-warning alert-dismissible fade show" role="alert">
							<span>
								<strong>Atención! </strong>El campo Fecha de Nacimiento es requerido.
							</span>         
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
							</div>
						@enderror
						@error('tipologia')
							<div class="alert alert-warning alert-dismissible fade show" role="alert">
							<span>
								<strong>Atención! </strong>El campo Tipología es requerido
							</span>         
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
							</div>
						@enderror
						@error('raza')
							<div class="alert alert-warning alert-dismissible fade show" role="alert">
							<span>
								<strong>Atención! </strong>El campo Raza es requerido.
							</span>         
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
							</div>
						@enderror
						@error('condicion_corporal')
							<div class="alert alert-warning alert-dismissible fade show" role="alert">
							<span>
								<strong>Atención! </strong>El campo Condición Corporal es requerido.
							</span>         
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
							</div>
						@enderror
						@error('fecr')
							<div class="alert alert-warning alert-dismissible fade show" role="alert">
							<span>
								<strong>Atención! </strong>El campo Fecha de Registro es requerido.
							</span>         
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
							</div>
						@enderror
						@error('motivoentrada')
							<div class="alert alert-warning alert-dismissible fade show" role="alert">
									<span>
										<strong>Atención! </strong>El motivo de entrada es requerido.
									</span>         
									<button type="button" class="close" data-dismiss="alert" aria-label="Close">
										<span aria-hidden="true">&times;</span>
									</button>
							</div>
						@enderror
						<fieldset class="block-fieldset">
							<div class="row">
								<div class="col my-2">
									<div class="form-check form-switch">
										<input 
										class="form-check-input"
										name="status" 
										type="checkbox" 
										id="status" 
										{!! $serie->status?"checked":"" !!}
										>
										<label class="form-check-label" for="status">Activo</label>
									</div>

									<div class="col-mini-siderbar label-lote-estrategic">
										<label class="col-form-label" id="label_motivo_e">Motivo Entrada:</label>
										<select class="form-select" name="motivoentrada" aria-label="select example" id="motivo_e">
												<option value="">Seleccione una opción</option>
											@foreach ($motivoentrada as $item)
												<option value="{{ $item->nombremotivo }}" selected> {{ $item->nombremotivo}} </option>
											@endforeach() 
										</select> 
									</div>
								</div>
								<div class="col my-2">

									<!-- Button trigger modal -->

			  
									@if(!$serie->status)
										<button type="button" class="btn btn-primary btn-sm modalsal float-right" id="{{$salidaHist->id}}" title="Ver datos de salida" alt="Ver datos de salida" data-bs-toggle="modal" data-bs-target="#exampleModal" data-item-motivo ="{{ $salidaHist->motivo }}" data-item-fechs="{{ $salidaHist->fechs }}" data-item-destino="{{ $salidaHist->destino }}" data-item-obser="{{ $salidaHist->obser }}" data-item-serie="{{ $salidaHist->serie }}" ><i class="fas fa-eye"></i> Información Salida
										</button>
                        			@endif
					
							   </div>
							</div>
	  						<div class="row">
	  							<div class="col my-2">
									<label class="col-form-label">Serie Nro.:</label>
									<input 
									class="form-control text-center" 
									id="serie" 
									type="text" 
									name="serie"  
									readonly="true" 
									value="{{ $serie->serie }}">
								</div>
								
								<div class="col my-2">   
									<label class="col-form-label">Edad (A-M):</label>
									<input 
									class="form-control" 
									id="edad" 
									type="text" 
									name="edad"  
									readonly="true" 
									value="{{ $edad }}">
								</div>	
								<div class="col my-2">
									<label class="col-form-label">Nro. Monta</label>
									<input 
									class="form-control" 
									id="nro_monta" 
									type="text" 
									name="nro_monta"  
									readonly="true" 
									value="{{ $serie->nro_monta }}"> 
								</div>	
								<div class="col my-2">
									<!--Nro de Partos -->
									<label class="col-form-label">Nro. Partos:</label>
									<input 
									class="form-control text-input" 
									id="nrocria" 
									type="number" 
									name="nparto"  
									placeholder="0"
									readonly="true" 
									value="{{$serie->nparto}}">	
								</div>
								<div class="col my-2">
									<!--Nro de Abortos -->
									<label class="col-form-label">Nro. Abortos:</label>
									<input 
									class="form-control text-input" 
									id="nabortoreport" 
									type="number" 
									name="nabortoreport"  
									placeholder="0"
									readonly="true" 
									value="{{ $serie->nabortoreport  }}">	
								</div>
								<div class="col my-2">
									<!--Nro de Abortos -->
									<label class="col-form-label">Nro. Partos N.C.:</label>
									<input 
									class="form-control text-input" 
									id="npartonc " 
									type="number" 
									name="npartonc "  
									placeholder="0"
									readonly="true" 
									value="{{ $serie->npartonc }}">	
								</div>
									
								<div class="row oculto">
									<div class="col-4">
										<!--Nro Hijos-->
										<label class="col-form-label">Nro. Hijos:</label>
										<input 
										class="form-control text-input" 
										id="nrohijos" 
										type="number" 
										name="nrohijos"  
										placeholder="0"
										readonly="true" 
										value="{{ $nrohijos }}">	
									</div>
								</div>
	  						</div>
	  						<div class="row">
	  							<div class="col my-2">
									<!-- Fecha de Ultima Preñez-->
									<label class="col-form-label">Fec. Ult. Parto:</label>
									<input 
									class="form-control text-input" 
									id="ultimapreñez" 
									type="date" 
									name="ultimapreñez"  
									readonly="true" 
									value="{{ $serie->fecup }}">	
								</div>
	  							<div class="col my-2">
									<!-- Fecha de Ultima Preñez-->
									<label class="col-form-label">Últ. Aborto:</label>
									<input 
									class="form-control text-input" 
									id="ultaborto" 
									type="date" 
									name="ultaborto"  
									readonly="true" 
									value="{{ $vlrultAborto }}">	
								</div>
								<div class="col my-2">
									<!-- Fecha de Ultima Preñez-->
									<label class="col-form-label">Últ. Gestación NC:</label>
									<input 
									class="form-control text-input" 
									id="ultgestacionnc" 
									type="date" 
									name="ultgestacionnc"  
									readonly="true" 
									value="{{ $vlrultGestacionNC }}">	
								</div>
	  						</div>
						</fieldset>

						<fieldset class="block-fieldset my-2">
							<!-- row 1-->
							<div class="row">
								<div class="col">
								  	<label class="col-form-label">Chip N°:</label>
						            <input 
			                    	class="form-control" 
			                    	id="chiptid" 
			                    	type="text" 
			                    	name="chiptid"  
			                    	placeholder="Chip N°" 
			                    	value="{{ $serie->chipt_id }}">   
								</div>
								<!-- Col 1-1 -->
	  							<div class="col">
	  								<label class="col-form-label">Sexo:</label>
									<select class="form-select" name="sexo" id="sexo" aria-label="select example">
										<option value="">Seleccione una opción</option>
										<option value="0" {!! $serie->sexo?"":"selected" !!} >Hembra</option>
										<option value="1"{!! $serie->sexo?"selected":"" !!} >Macho</option>
									</select>
								</div>
							    <!-- Col 1-2 -->
	  							<div class="col">
	  								<label class="col-form-label">Raza:</label>
									<select class="form-select" name="raza" aria-label="select example">
										<option value="">Seleccione una opción</option>
										@foreach ($serieraza as $item)
										<option value="{{ $item->idraza }}" selected> {{ $item->descripcion." (".$item->nombreraza.")" }} </option>
										@endforeach() 
										@foreach ($raza as $item)
										<option value="{{ $item->idraza }}">{{ $item->descripcion." (".$item->nombreraza.")" }}
										</option>
										@endforeach() 
									</select> 
								</div>	
								<!-- Col 1-3 -->
								<div class="col">
	  								<div class="col-mini-siderbar label-tipologia">
										<label class="col-form-label">Tipología:</label>
										{!! Form::select('tipologia',[$serie->id_tipologia=>$serie->tipo],null,['id'=>'tipologia' ,'class'=>'form-select']) !!}
									</div>
	  							</div>
								<!-- Col 1-4 -->
	  							<div class="col">
	  								<label class="col-form-label">Fec. Nac.:</label>
									<div class="input-group mb-3">
										<input 
										type="date" 
										name="fnac"
										class="form-control" 
										min="1980-01-01" 
										max="{{$fechaHoy}}"
										value="{{ $serie->fnac }}"
										title="{{ $serie->fnac }}" 
										aria-label="Recipient's username" aria-describedby="basic-addon2" >
										<span class="input-group-text" id="basic-addon2">
											<i class="fas fa-calendar-alt"></i>
										</span>
									</div>     	
	  							</div>
	  						</div>
	  						<!--  row 2-->
	  						<div class="row">
	  							<!-- Col 2-1 -->
	  							<div class="col">
									<div class="col-mini-siderbar label-lote-estrategic">
										<label class="col-form-label">Lote Estratégico:</label>
										<select class="form-select" name="lote" aria-label="select example">
											<option value="" selected>Seleccione una opción</option>
											<option value="{{ $serie->nombrelote }}" selected>{{ $serie->nombrelote }}</option>
											@foreach ($lote as $item)
											<option value="{{ $item->nombre_lote }}">{{ $item->nombre_lote }}
											</option>
											@endforeach()
										</select>   
									</div>	
								</div>
								<!-- Col 2-2 -->
								<div class="col">
									<label class="col-form-label">Color de Pelaje:</label>
									<select class="form-select" name="colorpelaje" aria-label="select example">
										<option value="{{$serie->color_pelaje}}" selected>{{$serie->color_pelaje}} </option>
										@foreach ($colorpelaje as $item)
										<option value="{{ $item->nombre }}">{{ $item->nombre}}
										</option>
										@endforeach()	
									</select>  			
								</div>
								<!-- Col 2-3 -->
								<div class="col">
									<label class="col-form-label">Condición corporal:</label>
									<select class="form-select" name="condicion_corporal" aria-label="select example">
										<option value="">Seleccione una opción</option>
										@foreach ($seriecondicion as $item)
										<option value="{{ $item->id_condicion }}" selected> {{ $item->nombre_condicion }} </option>
										@endforeach() 
										@foreach ($condicion_corporal as $item)
										<option value="{{ $item->id_condicion }}">{{ $item->nombre_condicion }}
										</option>
										@endforeach() 
									</select>   	
	  							</div>
	  							<!-- Col 2-4 -->
	  							<div class="col">
	  								<label class="col-form-label">Cód. Registro</label>
										<input 
										class="form-control text-input" 
										id="reg_asoc" 
										type="text" 
										name="reg_asoc"  
										placeholder="Registro Asociación" 
										value="{{ $serie->reg_asoc }}">  
	  							</div>
	  							<!-- Col 2-5 -->
	  							<div class="col">
	  								<label class="col-form-label">Fec. Registro:</label>
									<div class="input-group mb-3">
										<input 
										type="date" 
										name="fecr"
										class="form-control"
										value="{{ $serie->fecr }}" 
										title="{{ $serie->fecr }}" 
										min="1980-01-01" 
										max="{{$fechaHoy}}"
										aria-label="Recipient's username" aria-describedby="basic-addon2">
										<span class="input-group-text" id="basic-addon2">
											<i class="fas fa-calendar-alt"></i>
										</span>
									</div> 
	  							</div>
	  						</div>
						</fieldset>

						<fieldset class="block-fieldset my-2">
							<div class="row">
								<div class="col">
									<label class="col-form-label">Cod. Madre</label>
										<input 
										class="form-control text-input" 
										id="codmadre" 
										type="text" 
										name="codmadre"  
										placeholder="Serie Madre" 
										value="{{ $serie->codmadre }}">
								</div>
								<div class="col">
									<div class="row">
										<div class="col">
											<label class="col-form-label">Cod. Padre</label>
										</div>
										<div class="col">		
											<div class="form-check form-switch">
												<input class="form-check-input form-check-input-paju"
												type="checkbox" 
												id="espajuela"
												name="espajuela"
												{!! $serie->espajuela?"checked":"" !!}
												>
												<label class="col-form-label" for="espajuela">¿Es Pajuela?</label>
											</div>
										</div>
									</div>
									<select class="form-select" id="pajuela" name="pajuela" aria-label="select example">
										<option value="">Seleccione una opción</option>
										@if($serie->pajuela !=null)
										<option value="{{ $serie->pajuela }}" selected>{{ $serie->pajuela }}</option>
										@endif
										@foreach ($pajuela as $item)
										<option value="{{ $item->serie }}">{{ $item->serie }}</option>
										@endforeach()
									</select>
									<select class="form-select" id="seriepadre" name="seriepadre" aria-label="select example">
										<option value="">Seleccione una opción</option>
									
										@if($serie->codpadre != null)
										<option value="{{ $serie->codpadre }}" selected>{{ $serie->codpadre }}</option>
										@endif

										@foreach ($serietoro as $item)
										<option value="{{ $item->serie }}">{{ $item->serie }}</option>
										@endforeach()
									</select> 	
								</div>	
								<div class="col">
			              			<label class="col-form-label">Procedencia:</label>
									<select class="form-select" id="procede"
										name="procede" aria-label="select example">
	                          			<option value="">Seleccione una opción</option>
	                          			<option value="{{ $serie->procede }}" selected>{{ $serie->procede }}</option>

	                          			@foreach ($procedencia as $item)
		                          		<option value="{{ $item->nombre}}">{{ $item->nombre}}
		                          		</option>
	                          			@endforeach()

	                          			@foreach ($procedenciaFinca as $item)
		                          		<option value="{{ $item->nombre }}">{{ $item->nombre }}
		                          		</option>
	                          			@endforeach()	
	                            	</select>	
			              		</div>	
							</div>
						</fieldset>

						<fieldset class="block-fieldset my-2">
							<ul class="nav nav-tabs my-2" id="myTab" role="tablist">
							  @if($serie->sexo==0)
							  <li class="nav-item" role="presentation">
							    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane" type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true"><strong>Nro. Crías: {{$countCria }}</strong></button>
							  </li>
							  @endif
							  @if($serie->sexo==0 && $serie->destatado==1)
							  <li class="nav-item" role="presentation">
							    <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile-tab-pane" type="button" role="tab" aria-controls="profile-tab-pane" aria-selected="false">Información de Preñez</button>
							  </li>
							  @endif
							  @if($monta->count()>0)
							  <li class="nav-item" role="presentation">
							    <button class="nav-link" id="monta-tab" data-bs-toggle="tab" data-bs-target="#monta-tab-pane" type="button" role="tab" aria-controls="monta-tab-pane" aria-selected="false">Información de monta</button>
							  </li>
							  @endif
							</ul>
							<div class="tab-content mb-2" id="myTabContent">
								<div class="tab-pane fade show active table-responsive p-0" style="height: 150px;" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab" tabindex="0">
									<table class="table table-head-fixed">
								        <thead>
						                    <tr>
						                      <th>Cría Serie</th>
						                      <th>Tipo</th>
						                      <th>Peso Actual</th>
						                      <th>Edad</th>
						                    </tr>
								        </thead>
								        <tbody>
				                  			@foreach($criaSeriePrima as $cs)
						                    <tr>
						                      <td>
						                      	<a href="{{ route('fichaganado.editar', [$finca->id_finca, $cs->serie]) }}">
						                      	{{$cs->serie}}
						                      	</a>
						                      </td>
						                      <td>{{$cs->tipo}}</td>
						                      <td><span class="tag tag-success">{{$cs->pesoactual}}</span></td>
						                      <td>{{$cs->edad}}</td>
						                    </tr>
						                    @endforeach
								        </tbody>
									    <tfoot>
						                  	<th>
						                  		AVG Peso.
						                  	</th>
										    <td></td>
						                  	<td>
						                  		<strong>{{round($avgPeso,2)}}</strong>	
						                  	</td>
									    </tfoot>
							        </table>
								 </div>

							  	<div class="tab-pane fade" id="profile-tab-pane" role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
							  		<table class="table">
								        <thead>
								           <tr>
								            <th scope="col">F. Registro</th>
								            <th scope="col">F. E. Preñez</th>
								            <th scope="col">F. A. Secado</th>
								            <th scope="col">F. A. Parto</th>
								            <th scope="col">Toro/Pajuela</th>
								            <th scope="col">IDA</th>
								            <th scope="col">IERP</th>
								            <th scope="col">Estatus</th>
								             <th scope="col">Razón</th>
								            <th scope="col" style="text-align: center;">Tiempo Preñez</th>
								            <th scope="col" style="text-align: center;">Temporada</th>
								            <th scope="col" style="text-align: center;">P. Toros</th>
								          </tr>
								        </thead>
        								<tbody>
								         @foreach($prenezInfo as $item)
								          <tr>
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
								            
								            <td style="text-align:center;">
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
								          @endforeach()
        								</tbody>
        							</table>  
							  	</div>

							  	<div class="tab-pane fade" id="monta-tab-pane" role="tabpanel" aria-labelledby="monta-tab" tabindex="0">
							  		<table class="table">
							  			<thead>
							  				<tr>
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
							  				@foreach($monta as $inf)
							  				<tr>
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
							  			</tbody>
							  		</table>
							  	</div>	
							</div>

						</fieldset>

						<fieldset class="block-fieldset my-2">
							<div class="row">
								<div class="col my-2">
									<label class="col-form-label">Posibles Padres de Monta:</label>
									<input 
									class="form-control text-area" 
									id="padreMonta" 
									type="text"
									name="padreMonta"
									value="{{ $serie->data }}"
									data-role="tagsinput"
									disabled="true" 
									>  
								</div>
							</div>	
							<div class="row">
								<div class="col mb-2">
									<label class="col-form-label">Observación:</label>
									<input 
									class="form-control text-area" 
									id="observa" 
									type="text"
									name="observa"
									maxlength="130"                   
									value="{{ $serie->observa }}">  
								</div>	
							</div>
						</fieldset>
						
					<!--</form> -->
					</div>
				</div>
				<div class="card-footer clearfix">
					<button type="submit" class="btn alert-success mb-2 float-right">
						<i class="fas fa-save"></i> Guardar</button>
						<!--<a href="{{route('admin',$finca->id_finca)}}" class="btn btn-warning float-right mr-2"><i class="fas fa-arrow-left"></i> volver</a> -->
						<a href="{{url(url()->previous())}}" class="btn btn-warning float-right mr-2"><i class="fas fa-arrow-left"></i> Volver</a> 
				</div>
			</div>
		</div>		
	</div>

	<div class="row">
		<div class="col-md-6">
			<div class="card" style="height: 95%;">
				<div class="card-header">
					<div class="row">
						<div class="col-md-4">
							<div class=" col title-header">Parámetros de Peso</div>
						</div>
						<div class="col-md-8">
							<a href="{{ route ('pesoespecifico.mostrar', [$finca->id_finca, $serie->serie] ) }}" class="enlace my-2  float-right" ><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-file-earmark-check" viewBox="0 0 16 16">
								<path d="M10.854 7.854a.5.5 0 0 0-.708-.708L7.5 9.793 6.354 8.646a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0l3-3z"/>
								<path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z"/> </svg> Registro de peso </a>  
							</div>
					</div>
				</div>
				<!-- /.card-header -->
				<div class="card-body">
					<div class="row">
						<div class="col-mini-siderbar col">
							<label class="col-form-label">Peso Inicial:</label>
							<input 
							class="form-control" 
							id="pesoi" 
							type="number" 
							name="pesoi"
							min="{{$pMin}}"  
							value="{{ $serie->pesoi }}">     
						</div>
						<div class="col-mini-siderbar col">
							<label class="col-form-label">Peso Actual:</label>
							<input 
							class="form-control" 
							id="pesoactual" 
							type="text" 
							name="pesoactual"  
							readonly="true" 
							value="{{ $serie->pesoactual }}">     
						</div>
					</div>
					<div class="row">
						<div class="col-mini-siderbar col">
							<label class="col-form-label">Peso Destete:</label>
							<input 
							class="form-control" 
							id="pesodestete" 
							type="text" 
							name="pesodestete"  
							readonly="true" 
							value="{{ $serie->pesodestete }}">     
						</div>
						<div class="col-mini-siderbar col">
							<label class="col-form-label">GDP:</label>
							<input 
							class="form-control" 
							id="ultgdp" 
							type="text" 
							name="ultgdp"  
							readonly="true" 
							value="{{ $serie->ultgdp }}">     
						</div>
					</div>	
				</div>
				<!-- /.card-body -->
				<div class="card-footer clearfix">

				</div>
			</div> <!--Col2 -->
		</div>
		<div class="col-md-6">
						<div class="card">
							<div class="card-header">
								<div class="col title-header">Parámetros Tipológicos</div>
							</div>
							<!-- /.card-header -->
							<div class="card-body">
								<div class="row">
									<div class="col-mini-siderbar label-activo">
										<div class="form-check form-switch">
											<input 
											class="form-check-input"
											name="destatado" 
											type="checkbox" 
											id="destatado" 
											disabled
											{!! $serie->destatado?"checked":"" !!}
											>
											<label class="form-check-label" for="destatado">¿Destetado?</label>
										</div>
										<div class="form-check form-switch">
											<input 
											class="form-check-input"
											name="prenada" 
											type="checkbox" 
											id="prenada"
											disabled
											{!! $serie->prenada?"checked":"" !!}
											>
											<label class="form-check-label" for="destatado">¿Preñada? o ¿Reproduce?</label>
										</div>
										<div class="form-check form-switch">
											<input 
											class="form-check-input"
											name="parida" 
											type="checkbox" 
											id="parida"
											disabled 
											{!! $serie->parida?"checked":"" !!}
											>
											<label class="form-check-label" for="destatado">¿Parida?</label>
										</div>
										<div class="form-check form-switch">
											<input 
											class="form-check-input"
											name="tienecria" 
											type="checkbox" 
											id="tienecria"
											disabled 
											{!! $serie->tienecria?"checked":"" !!}
											>
											<label class="form-check-label" for="destatado">¿Tiene Cría?</label>
										</div>
										<div class="form-check form-switch">
											<input 
											class="form-check-input"
											name="criaviva" 
											type="checkbox" 
											id="criaviva"
											disabled 
											{!! $serie->criaviva?"checked":"" !!}
											>
											<label class="form-check-label" for="destatado">¿Cría está viva?</label>
										</div>
										<div class="form-check form-switch">
											<input 
											class="form-check-input"
											name="ordenho" 
											type="checkbox" 
											id="ordenho"
											disabled 
											{!! $serie->ordenho?"checked":"" !!}
											>
											<label class="form-check-label" for="destatado">¿Está en Ordeño?</label>
										</div>
										<div class="form-check form-switch">
											<input 
											class="form-check-input"
											name="detectacelo" 
											type="checkbox" 
											id="detectacelo"
											disabled 
											{!! $serie->detectacelo?"checked":"" !!}
											>
											<label class="form-check-label" for="destatado">¿Detecta Celo?</label>
										</div>
									</div>  
								</div>
							</div>
							<!-- /.card-body -->
							<div class="card-footer clearfix">

							</div>
						</div> <!--Col2 -->
		</div>
	</div>
	</form> <!-- /.End Fom-->

	<!-- Fila Ascendencia -->
	<div class="row">
		<div class="col-md-12"> <!-- Col1 -->
		<div class="card">
          	<div class="card-header">
            	<label class="title-header">Árbol de Ascendencia</label>
          	</div>
          	<!-- /.card-header -->
          	<div class="card-body" style="height: 370px;">
          		<div class="family-tree">
				  	<div class="tree-nodo">
					    <div class="tree-ejemplar">
					      <p class="title-header">Serie (Hijo): {{$hijo}}</p>

					      <!--<p class="title-header">Reg. Asoc: {{$reg_asocHijo}}</p>-->
					    </div>
				  	</div>
					<div class="tree-nodo">
					    <div class="tree-padres nodo">
					      	<p class="title-header">Serie Padre:
						      	@if(!empty($padre)) 
									{{$padre}} 
								@endif
							</p>
					    </div>
					    <div class="tree-padres nodo">
					      	<p class="title-header">Serie Madre: 
					      		@if(!empty($madre))
									<a href="{{ route('fichaganado.editar', [$finca->id_finca, $madre]) }}">{{$madre}}</a> 
								@endif
					  	  	</p>
					    </div>
					</div>
				  	<div class="tree-nodo">
					    <div class="tree-abuelos nodo">
					      <p class="title-header">Serie Padre: 
					      	@if(!empty($abueloPa))
								{{$abueloPa}}
							@endif
					      </p>
					    </div>
					    <div class="tree-abuelos nodo">
					      <p class="title-header">Serie Madre: 
					      	@if(!empty($abuelaPa))
								<a href="{{ route('fichaganado.editar', [$finca->id_finca, $abuelaPa]) }}">{{$abuelaPa}}</a> 
							@endif
					      </p>
					    </div>
					    <div class="tree-abuelos nodo">
					      	<p class="title-header">Serie Padre: 
						      	@if(!empty($abueloMa))
									{{$abueloMa}}
								@endif
					      	</p>
					    </div>
					    <div class="tree-abuelos nodo">
					      	<p class="title-header">Serie Madre: 
						      	@if(!empty($abuelaMa))
									<a href="{{ route('fichaganado.editar', [$finca->id_finca, $abuelaMa]) }}">{{$abuelaMa}}</a> 
								@endif
					      	</p>
					    </div>
				  	</div>
				  	<div class="tree-nodo">
				  		<div class="tree-bisabuelos nodo">
					      	<p class="title-header">Serie Padre:
						      	@if(!empty($papaAbueloPa))
									{{$papaAbueloPa}}
								@endif
					      	</p>
					    </div>
					    <div class="tree-bisabuelos nodo">
					      	<p class="title-header">Serie Madre:
						      	@if(!empty($mamaAbueloPa))
									<a href="{{ route('fichaganado.editar', [$finca->id_finca, $mamaAbueloPa]) }}">{{$mamaAbueloPa}}</a> 
								@endif
					      	</p>
					    </div>
					    <div class="tree-bisabuelos nodo">
					      	<p class="title-header">Serie Padre:
						      	@if(!empty($papaAbuelaPa))
									{{$papaAbuelaPa}}
								@endif
					      	</p>
					    </div>
					    <div class="tree-bisabuelos nodo">
					      	<p class="title-header">Serie Madre:
						      	@if(!empty($mamaAbuelaPa))
									<a href="{{ route('fichaganado.editar', [$finca->id_finca, $mamaAbuelaPa]) }}">{{$mamaAbuelaPa}}</a> 
								@endif
					      	</p>
					    </div>
					    <div class="tree-bisabuelos nodo">
					      	<p class="title-header">Serie Padre:
						      	@if(!empty($papaAbueloMa))
									{{$papaAbueloMa}}
								@endif
					      	</p>
					    </div>
					    <div class="tree-bisabuelos nodo">
					      	<p class="title-header">Serie Madre:
						      	@if(!empty($mamaAbueloMa))
									<a href="{{ route('fichaganado.editar', [$finca->id_finca, $mamaAbueloMa]) }}">{{$mamaAbueloMa}}</a> 
								@endif
					      	</p>
					    </div>
					    <div class="tree-bisabuelos nodo">
					      	<p class="title-header">Serie Padre:
						      	@if(!empty($papaAbuelaMa))
									{{$papaAbuelaMa}}
								@endif
					      	</p>
					    </div>
					    <div class="tree-bisabuelos nodo">
					      	<p class="title-header">Serie Madre:
						      	@if(!empty($mamaAbuelaMa))
									<a href="{{ route('fichaganado.editar', [$finca->id_finca, $mamaAbuelaMa]) }}">{{$mamaAbuelaMa}}</a> 
								@endif
					      	</p>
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


<!-- Aquí comienza el modal historial médico -->
<div class="modal fade " id="medicalHistoryModal" tabindex="-1" aria-labelledby="medicalHistoryModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
	  <div class="modal-content">
		<div class="modal-header">	
		  <h5 class="modal-title title-header" id="medicalHistoryModalLabel">Historial Médico del Animal</h5>
		  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		</div>
		<div class="modal-body">
			<form action="#" method="POST">
            	@csrf
	            @if($historiaMedical->count()>0)
		            @foreach($historiaMedical as $key => $palps)
			            <table class="table table-bordered">
			            	<thead>
			            		<tr>
			            			<th style="text-align: center; font-size: 12px;">
			            				Médico / Resp: 
			            			</th>
			            			<th colspan="5" style="text-align: left; font-size: 12px;">{{$key}}</th>
			            		</tr>
			            		<tr>
			            			<th style="text-align: center; font-size: 12px;">Fecha</th>
			            			<th style="text-align: center; font-size: 12px;">Diagnóstico</th>
			            			<th style="text-align: center; font-size: 12px;">Patología</th>
			            			<th style="text-align: center; font-size: 12px;">Evaluación</th>
			            			<th style="text-align: center; font-size: 12px;">Temporada</th>
			            		</tr>
			            	</thead>
			            	@foreach($palps as $item)
			            		<tbody>
			            		<tr>
			            			<td style="text-align: center;font-size: 12px;">
			            				@if( !(is_null($item->fechr) ) )
			                        		{{\Carbon\Carbon::parse($item->fechr)->format('d-m-Y')}}
			                    		@endif
			            			</td>
			            			<td style="text-align: center;font-size: 12px;">
			            				{{$item->nombre}}
			            			</td>
			            			<td style="text-align: center;font-size: 12px;">
			            				{{$item->patologia}}
			            			</td>
			            			<td style="text-align: center;font-size: 12px;">
			            				{{$item->eval}}
			            			</td>
			            			<td style="text-align: center;font-size: 12px;">
			            				{!!$item->estemporada? "Si":"No"!!}
			            			</td>
			            		</tr>
			            		</tbody>
			            	@endforeach
			            </table>
		            @endforeach
	            @else
	            	<label class="title-header alert-warning">Ésta serie no posee historial médico</label>
	            @endif
				  <div class="modal-footer">
					<button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="fas fa-times-circle"></i> Cerrar</button>
				  </div>
			</form>
	  	</div>
	  </div>
	</div>
</div>



<!-- Aqui comienza el modal de Inactividad -->
<!-- Aquí comienza el modal -->
<div class="modal fade" id="inactiveModal" tabindex="-1" aria-labelledby="inactiveModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
    <div class="modal-header">
        
      <h5 class="modal-title title-header" id="inactiveModalLabel">Datos de Salida</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
      <form action="{{ route ('salida.ficha', $finca->id_finca) }}" method="POST">
            @csrf
        <div class="mb-3">
          <div class="row">
          <div class="col oculto">
          <div class="col-mini-siderbar label-serie my-2">
            <label>Serie Nro.:</label>
            <input 
            class="form-control text-center" 
            id="serieModal" 
            type="text" 
            name="serieModal"  
            readonly="true" 
            value="{{ $serie->serie }}">
          </div>
          </div>
          <div class="col">
            <div class="form-group">
              <label class="col-form-label title-tipo">Motivo:</label>
                <select class="form-select" aria-label="Default select example" name="motivo" id="motivo">
                  @foreach ($motivoSalida as $item)
                    <option value="{{$item->id}}" selected>{{ $item->nombremotivo }} ({{ $item->nomenclatura }})</option> 
                  @endforeach
                  </select>
            </div>
            </div>  
          <div class="col">
            <label class="col-form-label form-group title-tipo">F. Salida.</label>
            <div class="input-group mb-3 form-group">
              <input 
              type="date" 
              id="fechasalida"
              name="fechasalida"
              min="1950-01-01" 
              max="2031-12-31"
              class="form-control" 
              aria-label="fechasalida" aria-describedby="basic-addon2"
              value="{{$fechaHoy}}">
              <span class="input-group-text" id="basic-addon2">
              <i class="fas fa-calendar-alt"></i>
              </span> 
              </div>  
            </div>
          </div>

          <div class="row">
          <div class="col">
          <div class="form-group">
          <label class="col-form-label title-tipo">Destino:</label>
          <select class="form-select" aria-label="Default select example" name="destino" id="destino">
              @foreach($destino as $item)
                <option value="{{$item->nombre}}" selected>{{$item->nombre}}</option>
              @endforeach
            </select>
         </div>
          </div>
          </div>
        </div>
        <div class="mb-3">
        <div class="form-group">
        <label class="col-form-label title-tipo">Observación:</label>
          <input 
          class="form-control" 
          id="observa" 
          type="text" 
          name="observa" 
          value="">
        </div>
      </div>
      </div>
      <div class="modal-footer">
      <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="fas fa-times-circle"></i> Cerrar</button>
      <button type="submit" class="btn btn-primary" data-bs-dismiss="modal"><i class="fas fa-save"></i> Guardar</button>
      </div>
    </form>
    </div>
  </div>
</div>
<!-- Aqui termina el modal-->

<!-- Aquí comienza el modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title title-header" id="exampleModalLabel">Datos de Salida</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <div class="row">
                <div class="col">
                  <div class="form-group">
                    <label class="col-form-label title-tipo">Motivo:</label>
                        <input class="form-control" 
                        id="motivoinfo" type="text" name="motivoinfo" readonly = "true" value="">
                 </div>
                </div>  
                <div class="col">
                  <label class="col-form-label form-group title-tipo">F. Salida.</label>
                  <div class="input-group mb-3 form-group">
                    <input  type="date" id="fechasalidainfo" name="fechasalidainfo" min="1950-01-01" max="2031-12-31" readonly = "true" class="form-control" 
                    aria-label="fechasalida" aria-describedby="basic-addon2" value="">
                  <span class="input-group-text" id="basic-addon2">
                      <i class="fas fa-calendar-alt"></i>
                  </span> 
                </div>  
                </div>
            </div>
            <div class="row">
              <div class="col">
                <div class="form-group">
                  <label class="col-form-label title-tipo">Destino:</label>
                      <input  class="form-control" id="destinoinfo" type="text"  name="destinoinfo" readonly = "true"   value="">
               </div>
              </div>
            </div>
        </div>
        <div class="mb-3">
            <div class="form-group">
              <label class="col-form-label title-tipo">Observación:</label>
                  <input  class="form-control" id="observainfo" type="text" name="observainfo" readonly= "true"value="">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
    </div>
  </div>
</div>

<!-- Aqui termina el modal-->








<!-- -->
@stop

@section('css')
<!-- CSS only -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">

<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
<link rel="stylesheet" href="/css/bootstrap-tagsinput.css">
<link rel="stylesheet" href="/css/admin_custom.css">

@stop

@section('js')
<script> console.log('Hi!'); </script>
<script type="text/javascript">
	$(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
		$(".alert-dismissible").alert('close');
	});
</script>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

{!! Html::script('js/jquery-3.5.1.min.js')!!}
{!! Html::script('js/bootstrap.min.js')!!}
{!! Html::script('js/bootstrap-tagsinput.min.js')!!}

{!! Html::script('js/dropdown.js')!!}
{!! Html::script('js/sweetalert2.js')!!}

@if (session('mensaje')=='search')
      <script>
        Swal.fire({
        text:'Está intentando buscar una serie por dos identificadores únicos, se sugiere utilizar un sólo campo para la búsqueda',
        icon: 'info',
        title:'¡Busqueda equivocada!'
      })
      </script>
@endif  

@if (session('chipt')=='duplicado')
      <script>
        Swal.fire({
        text:'El Nro. de Chip que intenta ingresar ya fué registrado en otra serie',
        icon: 'info',
        title:'¡Nro. de Chip Duplicado!'
      })
      </script>
@endif  


@if(session('mensaje')=='ok')
<script>
	Swal.fire({
		title: '¡Ficha de Ganado no disponible!',
		text:  'No se encontró registros para esta Serie',
		icon:  'info'
	})
</script>
@endif   

<script>


  //Agregamos los datos al modal
  $(document).on("click", ".modalsal" ,function () {
      //Variables desde el foreach
      var serie   = $(this).attr('data-item-serie');      
      var motivo  = $(this).attr('data-item-motivo');
      var fechs   = $(this).attr('data-item-fechs');
      var destino = $(this).attr('data-item-destino');
      var obser   = $(this).attr('data-item-obser');
    
      console.log(destino);
      $("#motivoinfo").val(motivo);
      $("#fechasalidainfo").val(fechs);
      $("#destinoinfo").val(destino);
      $("#observainfo").val(obser);
      
  }); 

</script>  

@stop
