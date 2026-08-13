@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop

@section('content')


<div class="container">
	<div class="row">
		<div class="col my-4">
			<a href="{{ route('personreport', $finca->id_finca)}}" class="btn btn-warning btn-sm float-left"><i class="fas fa-arrow-left"></i> Volver</a>
		</div>
		<div class="col my-4">
			
		</div>
	</div>
	<div class="card">
		<div class="card-body">
			
			<div class="row">
				<div class="col">
					<form action="{{route('save_report_new',$finca->id_finca)}}" method="POST" class="form-report">
					@csrf
					  	<div class="row">
					  		<div class="col my-2">
					  			<label class="col-form-label title-filed mb-3">Información General</label>
					  			<fieldset class="block-fieldset personal-report">
									<div class="row">
										<div class="col-6">
											<label class="col-form-label title-filed" id="inputGroup-sizing-sm">Título de Reporte</label>
											<div class="input-group input-group-sm mb-3">
										  		<input type="text" class="form-control" aria-label="Sizing example input" name="reporttitle" id="reporttitle" aria-describedby="inputGroup-sizing-sm" maxlength="30">
											</div>	
										</div>
									</div>
								</fieldset>
					  		</div>
					  	</div>
					  	<!--Origen de datos-->
					  	<div class="row">
					  		<div class="col my-2">
					  			<label class="col-form-label title-filed">Contenido del Informe</label>
					  			<fieldset class="block-fieldset personal-report">
					  				<div class="row">
					  					<div class="col-6 my-3">
					  						<label class="col-form-label title-filed text-primary">Categorías</label>
					  						<select class="form-select" aria-label="Default select example" id="categoriareporte"name="categoriareporte">
											  <option value="" selected>Seleccione una categoría</option>
											  <option value="G">Ganadería</option>
											  <option value="R">Reproducción</option>
											  <option value="I">Inventario</option>	
											  <option value="P">Producción</option>											
											</select>
					  					</div>
					  				</div>
					  				{{-- Radios --}}
					  				<div class="row" id="s-1">
					  					<label class="col-form-label title-filed">Información de.:</label>
					  					<div class="col my-3">
					  						<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio1" value="G1">
											  <label class="form-check-label title-filed" for="inlineRadio1">Catálogo de Ganado</label>
											</div>
											<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio2" value="G2">
											  <label class="form-check-label title-filed" for="inlineRadio2">Transferencia (s) de Animal (es)</label>
											</div>
											<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio3" value="G3">
											  <label class="form-check-label title-filed" for="inlineRadio3">Salida de Animal (es)</label>
											</div>
											<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio4" value="G4">
											  <label class="form-check-label title-filed" for="inlineRadio4">Invetario de Pajuela</label>
											</div>
											<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio5" value="G5">
											  <label class="form-check-label title-filed" for="inlineRadio5">Traslado de Pajuela</label>
											</div>
											<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio6" value="G6">
											  <label class="form-check-label title-filed" for="inlineRadio6">Registro de Peso</label>
											</div>
											
					  					</div>
					  				</div>

					  				<div class="row" id="s-2">
					  					<label class="col-form-label title-filed">Información de.:</label>
					  					<div class="col">
					  					
					  						<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio7" value="R5">
											  <label class="form-check-label title-filed" for="inlineRadio7">Registro de Celos</label>
											</div>
											<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio14" value="R7">
											  <label class="form-check-label  title-filed" for="inlineRadio14">Palpación</label>
											</div>

											<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio8" value="R1">
											  <label class="form-check-label title-filed" for="inlineRadio8">Registro de Servicios</label>
											</div>
											<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio9" value="R2">
											  <label class="form-check-label  title-filed" for="inlineRadio9">Preñeces</label>
											</div>
											<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio10" value="R3">
											  <label class="form-check-label  title-filed" for="inlineRadio10">Partos</label>
											</div>
											<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio11" value="R4">
											  <label class="form-check-label  title-filed" for="inlineRadio11">Abortos</label>
											</div>
											<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio12" value="R6">
											  <label class="form-check-label  title-filed" for="inlineRadio12">Gestación NC</label>
											</div>

											<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio13" value="R8">
											  <label class="form-check-label  title-filed" for="inlineRadio13">Monta</label>
											</div>

					  					</div>
					  				</div>

					  				<div class="row" id="s-3">
					  					<label class="col-form-label title-filed">Información de.:</label>
					  					<div class="col">
					  						<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio15" value="I1">
											  <label class="form-check-label  title-filed" for="inlineRadio15">Trabajo de Campo</label>
											</div>
											<!--
											<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio14" value="I2">
											  <label class="form-check-label  title-filed" for="inlineRadio14">Casos Pendientes</label>
											</div>
											-->
					  					</div>
					  				</div>

					  				<div class="row" id="s-4">
					  					<label class="col-form-label title-filed">Información de.:</label>
					  					<div class="col">
					  						<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio17" value="P1">
											  <label class="form-check-label  title-filed" for="inlineRadio16">Pesaje Leche</label>
											</div>
											<!--
											<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="subtype" id="inlineRadio14" value="I2">
											  <label class="form-check-label  title-filed" for="inlineRadio14">Casos Pendientes</label>
											</div>
											-->
					  					</div>
					  				</div>

					  				<div class="row" id="s-5">
					  					<div class="col">
					  						<input type="text" class="form-control" placeholder="Cabeceras" aria-label="Cabeceras" aria-describedby="basic-addon1" name="cabeceras[]" id="cabeceras">
					  					</div>

					  					<div class="col">
					  						<input type="text" class="form-control" placeholder="columnsCatalago" aria-label="columnsCatalago" aria-describedby="basic-addon1" name="columnsCatalago[]" id="columnsCatalago">
					  					</div>
					  					<div class="col">
					  						<input type="text" class="form-control" placeholder="columnstablaheader" aria-label="columnstablaheader" aria-describedby="basic-addon1" name="columnstablaheader[]" id="columnstablaheader">
					  					</div>
					  				</div>
					  				
					  				<hr>
					  				{{-- The Checks --}}
					  				<!-- Catalogo --> 
					  				<div class="row" id="s-6">
					  					@foreach($catalogoGanadoArray as $key=> $column)
				  						<div class="col-4">
					  						<div class="form-check">
											  <input class="form-check-input flexCheckDefault mi-check" type="checkbox" value="{{$key}}" id="flexCheckDefault_{{$key}}" name="columna[]" data="{{$column}}" >
											  <label class="form-check-label" for="flexCheckDefault">
											    {{$column}}
											  </label>
											</div>
										</div>
										@endforeach
					  				</div>
					  				<!-- Transferencia -->
					  				<div class="row" id="s-7">
					  					@foreach($transferenciasArray as  $key=> $column)
					  					<div class="col-4">
					  						<div class="form-check">
											  <input class="form-check-input flexCheckDefault mi-check" type="checkbox" value="{{$key}}" id="flexCheckDefault_{{$key}}" name="columna[]" data="{{$column}}" >
											  <label class="form-check-label" for="flexCheckDefault">
											    {{$column}}
											  </label>
											</div>
					  					</div>
					  					@endforeach
					  				</div>

					  				<!-- Salida -->
					  				<div class="row" id="s-8">
					  					@foreach($histSalidaArray as  $key=> $column)
					  					<div class="col-4">
					  						<div class="form-check">
											  <input class="form-check-input flexCheckDefault mi-check" type="checkbox" value="{{$key}}" id="flexCheckDefault_{{$key}}" name="columna[]" data="{{$column}}" >
											  <label class="form-check-label" for="flexCheckDefault">
											    {{$column}}
											  </label>
											</div>
					  					</div>
					  					@endforeach
					  				</div>		

					  				<!-- Inventario de Pajuela -->
					  				<div class="row" id="s-9">
					  					@foreach($invPajuelaArray as  $key=> $column)
					  					<div class="col-4">
					  						<div class="form-check">
											  <input class="form-check-input flexCheckDefault mi-check" type="checkbox" value="{{$key}}" id="flexCheckDefault_{{$key}}" name="columna[]" data="{{$column}}" >
											  <label class="form-check-label" for="flexCheckDefault">
											    {{$column}}
											  </label>
											</div>
					  					</div>
					  					@endforeach
					  				</div>	

					  				<!-- Traslado de Pajuela -->
					  				<div class="row" id="s-10">
					  					@foreach($trasladoPajuela as  $key=> $column)
					  					<div class="col-4">
					  						<div class="form-check">
											  <input class="form-check-input flexCheckDefault mi-check" type="checkbox" value="{{$key}}" id="flexCheckDefault_{{$key}}" name="columna[]" data="{{$column}}" >
											  <label class="form-check-label" for="flexCheckDefault">
											    {{$column}}
											  </label>
											</div>
					  					</div>
					  					@endforeach
					  				</div>	

					  				<!-- Registro de Peso -->
					  				<div class="row" id="s-11">
					  					@foreach($registroPeso as  $key=> $column)
					  					<div class="col-4">
					  						<div class="form-check">
											  <input class="form-check-input flexCheckDefault mi-check" type="checkbox" value="{{$key}}" id="flexCheckDefault_{{$key}}" name="columna[]" data="{{$column}}" >
											  <label class="form-check-label" for="flexCheckDefault">
											    {{$column}}
											  </label>
											</div>
					  					</div>
					  					@endforeach
					  				</div>	

					  				<!-- Registro de Celos -->
					  				<div class="row" id="s-12">
					  					@foreach($regCelosArray as  $key=> $column)
					  					<div class="col-4">
					  						<div class="form-check">
											  <input class="form-check-input flexCheckDefault mi-check" type="checkbox" value="{{$key}}" id="flexCheckDefault_{{$key}}" name="columna[]" data="{{$column}}" >
											  <label class="form-check-label" for="flexCheckDefault">
											    {{$column}}
											  </label>
											</div>
					  					</div>
					  					@endforeach
					  				</div>


					  				<!-- Registro de Servicio -->
					  				<div class="row" id="s-13">
					  					@foreach($regServiciosArray as  $key=> $column)
					  					<div class="col-4">
					  						<div class="form-check">
											  <input class="form-check-input flexCheckDefault mi-check" type="checkbox" value="{{$key}}" id="flexCheckDefault_{{$key}}" name="columna[]" data="{{$column}}" >
											  <label class="form-check-label" for="flexCheckDefault">
											    {{$column}}
											  </label>
											</div>
					  					</div>
					  					@endforeach
					  				</div>	

					  				<!-- Registro de Palpa -->
					  				<div class="row" id="s-14">
					  					@foreach($regPalpacionArray as  $key=> $column)
					  					<div class="col-4">
					  						<div class="form-check">
											  <input class="form-check-input flexCheckDefault mi-check" type="checkbox" value="{{$key}}" id="flexCheckDefault_{{$key}}" name="columna[]" data="{{$column}}" >
											  <label class="form-check-label" for="flexCheckDefault">
											    {{$column}}
											  </label>
											</div>
					  					</div>
					  					@endforeach
					  				</div>

					  				<!-- Registro de prenez -->
					  				<div class="row" id="s-15">
					  					@foreach($regPrenecesArray as  $key=> $column)
					  					<div class="col-4">
					  						<div class="form-check">
											  <input class="form-check-input flexCheckDefault mi-check" type="checkbox" value="{{$key}}" id="flexCheckDefault_{{$key}}" name="columna[]" data="{{$column}}" >
											  <label class="form-check-label" for="flexCheckDefault">
											    {{$column}}
											  </label>
											</div>
					  					</div>
					  					@endforeach
					  				</div>	
					  					
					  				<!-- Registro de partos -->
					  				<div class="row" id="s-16">
					  					@foreach($partosArray as  $key=> $column)
					  					<div class="col-4">
					  						<div class="form-check">
											  <input class="form-check-input flexCheckDefault mi-check" type="checkbox" value="{{$key}}" id="flexCheckDefault_{{$key}}" name="columna[]" data="{{$column}}" >
											  <label class="form-check-label" for="flexCheckDefault">
											    {{$column}}
											  </label>
											</div>
					  					</div>
					  					@endforeach
					  				</div>	

					  				
					  				<!-- Registro de Aborto  -->
					  				<div class="row" id="s-17">
					  					@foreach($abortosArray as  $key=> $column)
					  					<div class="col-4">
					  						<div class="form-check">
											  <input class="form-check-input flexCheckDefault mi-check" type="checkbox" value="{{$key}}" id="flexCheckDefault_{{$key}}" name="columna[]" data="{{$column}}" >
											  <label class="form-check-label" for="flexCheckDefault">
											    {{$column}}
											  </label>
											</div>
					  					</div>
					  					@endforeach
					  				</div>	
					  				
					  				<!-- Registro de Gestion NC -->
					  				<div class="row" id="s-18">
					  					@foreach($gestionNcArray as  $key=> $column)
					  					<div class="col-4">
					  						<div class="form-check">
											  <input class="form-check-input flexCheckDefault mi-check" type="checkbox" value="{{$key}}" id="flexCheckDefault_{{$key}}" name="columna[]" data="{{$column}}" >
											  <label class="form-check-label" for="flexCheckDefault">
											    {{$column}}
											  </label>
											</div>
					  					</div>
					  					@endforeach
					  				</div>	

					  				
					  				<!-- Trabajo de Campo -->
					  				<div class="row" id="s-19">
					  					@foreach($trabajoCampoArray as  $key=> $column)
					  					<div class="col-4">
					  						<div class="form-check">
											  <input class="form-check-input flexCheckDefault mi-check" type="checkbox" value="{{$key}}" id="flexCheckDefault_{{$key}}" name="columna[]" data="{{$column}}" >
											  <label class="form-check-label" for="flexCheckDefault">
											    {{$column}}
											  </label>
											</div>
					  					</div>
					  					@endforeach
					  				</div>

					  				<!-- Monta -->
					  				<div class="row" id="s-20">
					  					@foreach($montaArray as  $key=> $column)
					  					<div class="col-4">
					  						<div class="form-check">
											  <input class="form-check-input flexCheckDefault mi-check" type="checkbox" value="{{$key}}" id="flexCheckDefault_{{$key}}" name="columna[]" data="{{$column}}" >
											  <label class="form-check-label" for="flexCheckDefault">
											    {{$column}}
											  </label>
											</div>
					  					</div>
					  					@endforeach
					  				</div>

					  				<!-- Pesaje Especifico Leche -->
					  				<div class="row" id="s-21">
					  					@foreach($pesajeEspecificoArray as  $key=> $column)
					  					<div class="col-4">
					  						<div class="form-check">
											  <input class="form-check-input flexCheckDefault mi-check" type="checkbox" value="{{$key}}" id="flexCheckDefault_{{$key}}" name="columna[]" data="{{$column}}" >
											  <label class="form-check-label" for="flexCheckDefault">
											    {{$column}}
											  </label>
											</div>
					  					</div>
					  					@endforeach
					  				</div>

					  			</fieldset>
					  		</div>
					  	</div>
					  	<!-- Seccion de Filtros-->
					  	<div class="row">
					  		<div class="col my-2">
					  			<label class="col-form-label title-filed">Filtros Predeterminados</label>
					  			<fieldset class="block-fieldset personal-report">
					  				<!-- Filtro Catalago de Ganado-->
					  				<div class="row" id="f-5">
					  					<div class="col-6">
					  						<label class="col-form-label title-filed">Mostrar</label>
					  						<fieldset class="block-fieldset mb-3">
						  						<div class="form-check form-check-inline my-2">
												  <input class="form-check-input" type="radio" name="mostrar" id="mostrar0" value="" checked >
												  <label class="form-check-label title-filed" for="mostrar0">
												    Todos
												  </label>
												</div>

						  						<div class="form-check form-check-inline my-2">
												  <input class="form-check-input" type="radio" name="mostrar" id="mostrar1" value="first" >
												  <label class="form-check-label title-filed" for="mostrar1">
												    Primer Registro
												  </label>
												</div>
												<div class="form-check form-check-inline my-2">
												  <input class="form-check-input" type="radio" name="mostrar" id="mostrar2" value="latest">
												  <label class="form-check-label title-filed" for="mostrar2">
												    Último Registro
												  </label>
												</div>
												<div class="form-check form-check-inline my-2">
												  <input class="form-check-input" type="radio" name="mostrar" id="mostrar2" value="take_2">
												  <label class="form-check-label title-filed" for="mostrar2">
												    2 Últ. Registro
												  </label>
												</div>
												<!-- 
												<div class="form-check form-check-inline my-2">
												  <input class="form-check-input" type="radio" name="mostrar" id="mostrar2" value="take_3">
												  <label class="form-check-label title-filed" for="mostrar2">
												    3 Últ. Registro
												  </label>
												</div>
												-->
											</fieldset>
					  					</div>
					  					<div class="col-3">
					  						<label class="col-form-label title-filed">Estatus del Animal</label>
					  						<fieldset class="block-fieldset mb-3">
						  						<div class="form-check form-check-inline my-2">
												  <input class="form-check-input" type="radio" name="status" id="status1" value="1" checked >
												  <label class="form-check-label title-filed" for="status1">
												    Activos
												  </label>
												</div>
												<div class="form-check form-check-inline my-2">
												  <input class="form-check-input" type="radio" name="status" id="status2" value="0">
												  <label class="form-check-label title-filed" for="status2">
												    Inactivos
												  </label>
												</div>
												<div class="form-check form-check-inline my-2">
												  <input class="form-check-input" type="radio" name="status" id="status3" value="0,1">
												  <label class="form-check-label title-filed" for="status3">
												    Ambos
												  </label>
												</div>

											</fieldset>
					  					</div>
					  					<div class="col-3">
					  						<label class="col-form-label title-filed">Hijos de</label>
					  						<fieldset class="block-fieldset mb-3">
						  						<div class="form-check form-check-inline my-2">
												  <input class="form-check-input" type="radio" name="padre" id="padre0" value="0,1" checked >
												  <label class="form-check-label title-filed" for="padre0">
												    Ambos
												  </label>
												</div>

						  						<div class="form-check form-check-inline my-2">
												  <input class="form-check-input" type="radio" name="padre" id="padre1" value="0" >
												  <label class="form-check-label title-filed" for="padre1">
												    Toro (s)
												  </label>
												</div>
												<div class="form-check form-check-inline my-2">
												  <input class="form-check-input" type="radio" name="padre" id="padre2" value="1">
												  <label class="form-check-label title-filed" for="padre2">
												    Pajuela
												  </label>
												</div>
											</fieldset>
					  					</div>
					  					
					  				</div>

					  				<div class="row" id="f-6">
					  					{{-- 
					  					<div class="col-3">
					  						<div class="form-group">
					                          <label class="col-form-label title-filed">Agrupados por</label>
					                          <select class="select2bs4 select2-hidden-accessible" data-placeholder="Seleccione una opción" style="width: 100%;" aria-hidden="true" name="agrupados" id="agrupados">
					                            
					                            <option value="">Seleccione una opción</option>
					                            
					                          </select>
					                        </div>
					  					</div>
					  					--}}	
					  					<div class="col-4">
					  						<div class="form-group">
					                          <label class="col-form-label title-filed">Listar por Tipología</label>
					                          <select class="select2bs4 select2-hidden-accessible" multiple="" data-placeholder="Seleccione una o varias opciones" style="width: 100%;" data-select2-id="23" tabindex="-1" aria-hidden="true" name="tipo[]" id="tipo">
					                            @foreach($tipologia as $item)
					                              <option value="{{$item->id_tipologia}}"> {{$item->nombre_tipologia}}
					                              </option>
					                            @endforeach
					                          </select>
					                        </div>
					  					</div>
						  				<div class="col-4 mb-2">
						  					<div class="form-group">
					                      		<label class="col-form-label title-filed">Serie</label>
					                        	<input  class="form-control"  id="serie" type="text" name="serie" placeholder="Introduzca uno o varios números de series"value="{{ old('serie') }}" data-role="tagsinput">       
					                    	</div>
					                    </div>
					                    <div class="col-4 mb-2">
						  					<div class="form-group">
					                      		<label class="col-form-label title-filed">Chip Nro.</label>
					                        	<input  class="form-control"  id="chipt_id" type="text" name="chipt_id" placeholder="Introduzca uno o varios números de Chip"value="{{ old('chipt_id') }}" data-role="tagsinput">       
					                    	</div>
					                    </div>

					                    

					                </div>    

					  			</fieldset>
					  			
					  		</div>
					  	</div>
					  	<!-- /End Filtros-->

					  	<!-- Seccion de Filtros-->
					  	<div class="row">
					  		<div class="col my-2">
					  			<label class="col-form-label title-filed">Filtros Personalizados</label>
					  			<fieldset class="block-fieldset personal-report">
					  				<!-- Filtro Catalago de Ganado-->
								    <div class="card-body">
								        <div id="filtros-container">
								        </div>

								        <button type="button" class="btn btn-primary btn-sm" id="btn-agregar-filtro">
								            <i class="fas fa-plus"></i> Agregar Filtro
								        </button>
								    </div>
					  			</fieldset>
					  			
					  		</div>
					  	</div>
					  	<!-- /End Filtros-->


					   
					   <!-- Cabeceras Estadisticos-->
					  	<div class="row oculto">
							<div class="col">
								<input type="text" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1" name="headeravg" id="headeravg">
							</div>
							<div class="col">
								<input type="text" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1" name="headermin" id="headermin">
							</div>
							<div class="col">
								<input type="text" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1" name="headermax" id="headermax">
							</div>					  		
					  	</div>

					  	<div class="row oculto">
							<div class="col">
								<input type="text" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1" name="colmnavg" id="colmnavg">
							</div>
							<div class="col">
								<input type="text" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1" name="colmnmin" id="colmnmin">
							</div>
							<div class="col">
								<input type="text" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1" name="colmnmax" id="colmnmax">
							</div>					  		
					  	</div>

					  	
					  	<!-- Calculos Estadisticos-->
					  	<div class="row">
					  		<div class="col my-2">
					  			<label class="col-form-label title-filed">Métricas Estadísticas</label>
					  			<fieldset class="block-fieldset personal-report">
					  				<div class="row" id="d-5">
					  					<div class="col-2 my-4">
					  						<fieldset class="block-fieldset">
												<div class="form-check form-switch my-3 mb-3 ml-2">
												  <input class="form-check-input" type="checkbox" role="switch" value="1" id="totalcount" name="totalcount">
												  <label class="form-check-label title-filed" for="totalcount">Contador de Registro</label>
												</div>
											</fieldset>
					  					</div>
					  					<div class="col my-2">
					  						<div class="form-group">
					  							<label class="col-form-label title-filed">Campo Promedio (avg)</label>
					                          	<select class="form-select width-field" name="avg" id="avg" aria-label="select example">
					                            	<option  value ="" selected>Seleccione una opción</option>
						                              
					                          	</select> 
					                      	</div>
					  					</div>
					  					<div class="col my-2">
					  						<div class="form-group">
					  							<label class="col-form-label title-filed">Valor Mínimo (Mín)</label>
					                          	<select class="form-select width-field" name="min" id="min" aria-label="select example">
					                            	<option  value ="" selected>Seleccione una opción</option>
						                             
					                          	</select> 
					                      	</div>
					  					</div>
					  					<div class="col my-2">
					  						<div class="form-group">
					  							<label class="col-form-label title-filed">Valor Máximo (Máx)</label>
					                          	<select class="form-select width-field" name="max" id="max" aria-label="select example">
					                            	<option  value ="" selected>Seleccione una opción</option>
						                             
					                          	</select> 
					                      	</div>
					  					</div>

					  				</div>
					  			</fieldset>
					  			
					  		</div>
					  	</div>
					  	<!-- /Datos Estadisticos-->

					  	<!-- Forma de Ordenamiento-->
					  	<div class="row">
					  		<div class="col my-2">
					  			<label class="col-form-label title-filed">Ordenado por</label>
					  			<fieldset class="block-fieldset personal-report">
					  				<div class="row" id="o-15">
					  					<div class="col-4 my-2">
					  						<select class="form-select" aria-label="Default select example" name="columnorderby"  id="columnorderby">
											  <option selected>Seleccione una opción</option>
											  
											</select>
					  					</div>
					  					<div class="col-4 my-3">
					  						<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="orderby" id="orderby1" value="ASC" checked>
											  <label class="form-check-label" for="orderby1">
											  	 Ascendente <i class="fas fa-sort-alpha-down"></i>
											    
											  </label>
											</div>

					  						<div class="form-check form-check-inline">
											  <input class="form-check-input" type="radio" name="orderby" id="orderby2" value="DESC">
											  <label class="form-check-label" for="orderby2">
											     Descendente <i class="fas fa-sort-alpha-down-alt"></i>
											  </label>
											</div>
											
					  					</div>
					  				</div>
					  			</fieldset>
					  			
					  		</div>

					  	</div>
					  	<!-- /Ordenamiento-->
				</div>
			</div>
		</div>
		<div class="card-footer clearfix">
			<div class="row">
				<div class="col my-2 mb-2">
					<button type="submit" class="btn btn-success float-right"><i class="fas fa-save"></i> Crear</button>
				</div>
			</div>
	    </div>	
	    	</form>  			
	</div>

</div>

@stop

@section('css')

<!-- CSS only -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">

<!-- daterange picker
<link rel="stylesheet" href="/css/daterangepicker.css"> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />

<!-- Estilos para el select-->
<link rel="stylesheet" href="/select2/css/select2.min.css">  
<link rel="stylesheet" href="/select2-bootstrap4-theme/select2-bootstrap4.min.css">


<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
<link rel="stylesheet" href="/css/admin_custom.css">

@stop

@section('js')

{!! Html::script('js/jquery.min.js')!!}
{!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}
{!! Html::script('select2/js/select2.full.min.js')!!} 
<!--{!! Html::script('js/moment.min.js')!!}-->
<!--{!! Html::script('js/package.js')!!}-->
<!--{!! Html::script('js/website.js')!!}-->
<!--{!! Html::script('js/daterangepicker.js')!!}-->
<!--{!! Html::script('js/tempusdominus-bootstrap-4.min.js')!!}-->
{!! Html::script('js/sweetalert2.js')!!}  
{!! Html::script('js/metodos.js')!!}
{!! Html::script('js/bootstrap-tagsinput.min.js')!!} 


<script>
    $(function () {
        //Initialize Select2 Elements
        $('.select2').select2()

        //Initialize Select2 Elements
        $('.select2bs4').select2({
          theme: 'bootstrap4'
        })
    });
</script>

<script>
	$(document).ready(function() {
	    var headercolumns = [];
	    var columns = [];
	    var tablacolumnheader = [];

	    $('input[name="columna[]"]').on('change', function() {
	        headercolumns = [];
	    	columns = [];
	    	tablacolumnheader = [];

	        $('input[name="columna[]"]:checked').map(function() {
	            headercolumns.push($(this).attr('data'));
	        	columns.push($(this).attr('value'));
	        	tablacolumnheader.push({[$(this).attr('value')]: $(this).attr('data')});
	        });
	        
	        let jsonString = JSON.stringify(tablacolumnheader);

	        $("#cabeceras").val(headercolumns);  
			$("#columnsCatalago").val(columns);
			$("#columnstablaheader").val(jsonString);
	        
	    });
	});
</script>

<script>
	
	/*Cuando cargue la pagina cargamos la variable columnaEstadistica*/	

	/*Informacion Ganaderia*/
	var valorescatalogo			= @json($catalogoGanadoArray);	
	var valoresinvPajuela		= @json($invPajuelaArray);
	var valoresRegPeso		    = @json($registroPeso);
	var valoressalida			= @json($histSalidaArray);
	var valorestrans 			= @json($transferenciasArray);
	var valoresTrasPajuela	    = @json($trasladoPajuela);
	var valoresRegCelos	    	= @json($regCelosArray);
	var valoresRegServ		    = @json($regServiciosArray);
	var valoresPalpacion	    = @json($regPalpacionArray);
	var valoresPrenez		    = @json($regPrenecesArray);
	var valoresParto		    = @json($partosArray);
	var valoresGestaNC		    = @json($gestionNcArray);
	var valoresAbortos		    = @json($abortosArray);
	var valoresMonta		    = @json($montaArray);
	var valoresPesajeEsp	    = @json($pesajeEspecificoArray);
	var valoresTrabajo		    = @json($trabajoCampoArray);

	/* JSON para los campos estadisticas*/
	var estadisticaCatalogo		= @json($columnEstadisticaCatalogo);
	var estadisticainvPajuela 	= @json($columnEstadisticainvPajuela);
	var estadisticaRegistroPeso = @json($columnEstadisticaRegistroPeso);
	var estadisticaHistSalida 	= @json($columnEstadisticaHistSalida);
	var estadisticaTransferencias 	= @json($columnEstadisticaTransferencias);
	var estadisticaTrasladoPajuela 	= @json($columnEstadisticaTrasladoPajuela);
	var estadisticaRegCelos			= @json($columnEstadisticaRegCelos);
	var estadisticaRegServicios 	= @json($columnEstadisticaregServicios);
	var estadisticaRegPalpacion 	= @json($columnEstadisticaRegPalpacion);
	var estadisticaRegPreneces 		= @json($columnEstadisticaRegPreneces);
	var estadisticaPartos 			= @json($columnEstadisticaPartos);
	var estadisticaGestionNc  	= @json($columnEstadisticaGestionNc);
	var estadisticaAbortos 		= @json($columnEstadisticaAbortos);
	var estadisticaMonta 		= @json($columnEstadisticaMonta);
	var estadisticaPesajeEspecifico = @json($columnEstadisticaPesajeEspecifico);
	var estadisticaTrabajoCampo 	= @json($columnEstadisticaTrabajoCampo);
  	
  	var filtrosPerson = '';


	/*Info de Inventario*/

	


	/* Iniciamos con los campos ocultos */
	$('#s-1').hide();
	$('#s-2').hide();
	$('#s-3').hide();
	$('#s-4').hide();
	$('#s-5').hide();
	$('#s-6').hide();
	$('#s-7').hide();
	$('#s-8').hide();
	$('#s-9').hide();
	$('#s-10').hide();
	$('#s-11').hide();
	$('#s-12').hide();
	$('#s-13').hide();
	$('#s-14').hide();
	$('#s-15').hide();
	$('#s-16').hide();
	$('#s-17').hide();
	$('#s-18').hide();
	$('#s-19').hide();
	$('#s-20').hide();
	$('#s-21').hide();

	// Si Hay cambios en el Select de Categiorias
	$('#categoriareporte').on('change', function(){
		
		// Si esta vacio
		if ($('#categoriareporte').val()=="") {
			$('#s-1').hide();
			$('#s-2').hide();
			$('#s-3').hide();
			$('#s-4').hide();
		}

		// Si se selecciona Ganaderia
		if ($('#categoriareporte').val()=="G") {
			$('#s-1').show();
			$('#s-2').hide();
			$('#s-3').hide();
			$('#s-4').hide();
			$("#inlineRadio1").prop('checked', true);
		}

		// Si se selecciona Reproducción
		if ($('#categoriareporte').val()=="R") {
			$('#s-1').hide();
			$('#s-2').show();
			$('#s-3').hide();
			$('#s-4').hide();
			$("#inlineRadio7").prop('checked', true);
		}

		// Si se selecciona Inventario
		if ($('#categoriareporte').val()=="I") {
			$('#s-1').hide();
			$('#s-2').hide();
			$('#s-3').show();
			$('#s-4').hide();
			$("#inlineRadio15").prop('checked', true);
		}

		// Si se selecciona Producción
		if ($('#categoriareporte').val()=="P") {
			$('#s-1').hide();
			$('#s-2').hide();
			$('#s-3').hide();
			$('#s-4').show();
			$("#inlineRadio17").prop('checked', true);
		}
		
		
		let tipo = $('input[name="subtype"]:checked').val();
		
		if (tipo=="G1") {
			
			
			//$('#s-5').show();
			
			$('#s-6').show();
			$('#s-7').hide();
			$('#s-8').hide();
			$('#s-9').hide();
			$('#s-10').hide();
			$('#s-11').hide();
			$('#s-12').hide();
			$('#s-13').hide();
			$('#s-14').hide();
			$('#s-15').hide();
			$('#s-16').hide();
			$('#s-17').hide();
			$('#s-18').hide();
			$('#s-19').hide();
			$('#s-20').hide();
			$('#s-21').hide();

			

			/*
			$("#avg").find('option').not(':first').remove();
			$("#min").find('option').not(':first').remove();
			$("#max").find('option').not(':first').remove();
			*/
			$("#columnorderby").find('option').not(':first').remove();

		
			$.each(estadisticaCatalogo, function(key, column) {
				$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });

		    $.each(estadisticaCatalogo, function(key, column) {
		    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });

		    $.each(estadisticaCatalogo, function(key, column) {
		    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });
			
		    $.each(valorescatalogo, function(key, column) {
				$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });
			
			filtrosPerson = valorescatalogo;
		}


		if (tipo=="R5") {
			$('#s-6').hide();
			$('#s-7').hide();
			$('#s-8').hide();
			$('#s-9').hide();
			$('#s-10').hide();
			$('#s-11').hide();
			$('#s-12').show();
			$('#s-13').hide();
			$('#s-14').hide();
			$('#s-15').hide();
			$('#s-16').hide();
			$('#s-17').hide();
			$('#s-18').hide();
			$('#s-19').hide();
			$('#s-20').hide();
			$('#s-21').hide();
		
			/*
			$("#avg").find('option').not(':first').remove();
			$("#min").find('option').not(':first').remove();
			$("#max").find('option').not(':first').remove();
			*/
			$("#columnorderby").find('option').not(':first').remove();


			$.each(estadisticaRegCelos, function(key, column) {
				$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });

		    $.each(estadisticaRegCelos, function(key, column) {
		    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });

		    $.each(estadisticaRegCelos, function(key, column) {
		    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });
		
		    /*
		    $.each(valoresRegCelos, function(key, column) {
				$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });
			*/
			$.each(valorescatalogo, function(key, column) {
				$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });

		    filtrosPerson = valoresRegCelos;

		}

		if (tipo=="I1") {
			$('#s-6').hide();
			$('#s-7').hide();
			$('#s-8').hide();
			$('#s-9').hide();
			$('#s-10').hide();
			$('#s-11').hide();
			$('#s-12').hide();
			$('#s-13').hide();
			$('#s-14').hide();
			$('#s-15').hide();
			$('#s-16').hide();
			$('#s-17').hide();
			$('#s-18').hide();
			$('#s-19').show();
			$('#s-20').hide();
			$('#s-21').hide();
			


			$("#avg").find('option').not(':first').remove();
			$("#min").find('option').not(':first').remove();
			$("#max").find('option').not(':first').remove();
			
			$("#columnorderby").find('option').not(':first').remove();

			
			$.each(estadisticaTrabajoCampo, function(key, column) {
				$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });

		    $.each(estadisticaTrabajoCampo, function(key, column) {
		    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });

		    $.each(estadisticaTrabajoCampo, function(key, column) {
		    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });
			
			/*
		    $.each(valoresTrabajo, function(key, column) {
				$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });
			*/
			$.each(valorescatalogo, function(key, column) {
				$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });		
	
		    filtrosPerson = valoresTrabajo;
		}

		if (tipo=="P1") {
			$('#s-6').hide();
			$('#s-7').hide();
			$('#s-8').hide();
			$('#s-9').hide();
			$('#s-10').hide();
			$('#s-11').hide();
			$('#s-12').hide();
			$('#s-13').hide();
			$('#s-14').hide();
			$('#s-15').hide();
			$('#s-16').hide();
			$('#s-17').hide();
			$('#s-18').hide();
			$('#s-19').hide();
			$('#s-20').hide();
			$('#s-21').show();
			

			/*
			$("#avg").find('option').not(':first').remove();
			$("#min").find('option').not(':first').remove();
			$("#max").find('option').not(':first').remove();
			*/
			$("#columnorderby").find('option').not(':first').remove();

			
			$.each(estadisticaPesajeEspecifico, function(key, column) {
				$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });

		    $.each(estadisticaPesajeEspecifico, function(key, column) {
		    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });

		    $.each(estadisticaPesajeEspecifico, function(key, column) {
		    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });
			
		    /*
		    $.each(valoresPesajeEsp, function(key, column) {
				$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });
			*/
			$.each(valorescatalogo, function(key, column) {
				$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });

		    filtrosPerson = valoresPesajeEsp;

		}

	});


	//Cada Checks
	$('#inlineRadio1').on('click', function(){
	
		
			$('#s-6').show();
			$('#s-7').hide();
			$('#s-8').hide();
			$('#s-9').hide();
			$('#s-10').hide();
			$('#s-11').hide();
			$('#s-12').hide();
			$('#s-13').hide();
			$('#s-14').hide();
			$('#s-15').hide();
			$('#s-16').hide();
			$('#s-17').hide();
			$('#s-18').hide();
			$('#s-19').hide();
			$('#s-20').hide();
			$('#s-21').hide();

			/*
			$("#avg").find('option').not(':first').remove();
			$("#min").find('option').not(':first').remove();
			$("#max").find('option').not(':first').remove();
			*/
			$("#columnorderby").find('option').not(':first').remove();

	
			$.each(estadisticaCatalogo, function(key, column) {
				$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });

		    $.each(estadisticaCatalogo, function(key, column) {
		    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });

		    $.each(estadisticaCatalogo, function(key, column) {
		    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		    });
			
		    $.each(valorescatalogo, function(key, column) {
				$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
			});

			filtrosPerson = '';
			filtrosPerson = valorescatalogo;
			
	});

	$('#inlineRadio2').on('click', function(){
		
		/*
		$("#avg").find('option').not(':first').remove();
		$("#min").find('option').not(':first').remove();
		$("#max").find('option').not(':first').remove();
		*/
		$("#columnorderby").find('option').not(':first').remove();
		//$("#agrupados").find('option').not(':first').remove();
		/*
		//Al adar Click en la categoria limpiamos los checks
		document.querySelectorAll('input[type=checkbox]').forEach(function(checkElement) {
       	 checkElement.checked = false;
    	});
		*/

			$('#s-6').hide();
			$('#s-7').show();
			$('#s-8').hide();
			$('#s-9').hide();
			$('#s-10').hide();
			$('#s-11').hide();
			$('#s-12').hide();
			$('#s-13').hide();
			$('#s-14').hide();
			$('#s-15').hide();
			$('#s-16').hide();
			$('#s-17').hide();
			$('#s-18').hide();
			$('#s-19').hide();
			$('#s-20').hide();
			$('#s-21').hide();

	   
		$.each(estadisticaTransferencias, function(key, column) {
			$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaTransferencias, function(key, column) {
	    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaTransferencias, function(key, column) {
	    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		
	    /*
	    $.each(valorestrans, function(key, column) {
	    	$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
	    */
	    $.each(valorescatalogo, function(key, column) {
				$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		});

	    filtrosPerson = '';
		filtrosPerson = valorestrans;
	});

	$('#inlineRadio3').on('click', function(){
		
		$("#columnorderby").find('option').not(':first').remove();
		//$("#agrupados").find('option').not(':first').remove();

		
			$('#s-6').hide();
			$('#s-7').hide();
			$('#s-8').show();
			$('#s-9').hide();
			$('#s-10').hide();
			$('#s-11').hide();
			$('#s-12').hide();
			$('#s-13').hide();
			$('#s-14').hide();
			$('#s-15').hide();
			$('#s-16').hide();
			$('#s-17').hide();
			$('#s-18').hide();
			$('#s-19').hide();
			$('#s-20').hide();
			$('#s-21').hide();

	
		$.each(estadisticaHistSalida, function(key, column) {
			$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaHistSalida, function(key, column) {
	    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaHistSalida, function(key, column) {
	    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		
		/*
	    $.each(valoressalida, function(key, column) {
	    	$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		*/
		$.each(valorescatalogo, function(key, column) {
				$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		});
	    
	    filtrosPerson = '';
		filtrosPerson = valoressalida;

	});

	$('#inlineRadio4').on('click', function(){
		
		$("#columnorderby").find('option').not(':first').remove();
		

		$('#s-6').hide();
		$('#s-7').hide();
		$('#s-8').hide();
		$('#s-9').show();
		$('#s-10').hide();
		$('#s-11').hide();
		$('#s-12').hide();
		$('#s-13').hide();
		$('#s-14').hide();
		$('#s-15').hide();
		$('#s-16').hide();
		$('#s-17').hide();
		$('#s-18').hide();
		$('#s-19').hide();
		$('#s-20').hide();
		$('#s-21').hide();

	
		$.each(estadisticainvPajuela, function(key, column) {
			$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticainvPajuela, function(key, column) {
	    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticainvPajuela, function(key, column) {
	    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		
		/*
	    $.each(valoresinvPajuela, function(key, column) {
	    	$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		*/
		$.each(valorescatalogo, function(key, column) {
				$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		});

	    filtrosPerson = '';
		filtrosPerson = valoresinvPajuela;
	});

	$('#inlineRadio5').on('click', function(){
		
		$("#columnorderby").find('option').not(':first').remove();
		
		$('#s-6').hide();
		$('#s-7').hide();
		$('#s-8').hide();
		$('#s-9').hide();
		$('#s-10').show();
		$('#s-11').hide();
		$('#s-12').hide();
		$('#s-13').hide();
		$('#s-14').hide();
		$('#s-15').hide();
		$('#s-16').hide();
		$('#s-17').hide();
		$('#s-18').hide();
		$('#s-19').hide();
		$('#s-20').hide();
		$('#s-21').hide();

	
		$.each(estadisticaTrasladoPajuela, function(key, column) {
			$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaTrasladoPajuela, function(key, column) {
	    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaTrasladoPajuela, function(key, column) {
	    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		/*
	    $.each(valoresTrasPajuela, function(key, column) {
	    	$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		*/
		$.each(valorescatalogo, function(key, column) {
			$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		});

	    filtrosPerson = '';
		filtrosPerson = valoresTrasPajuela;

	});

	$('#inlineRadio6').on('click', function(){
		
		$("#columnorderby").find('option').not(':first').remove();
		$("#agrupados").find('option').not(':first').remove();

		$('#s-6').hide();
		$('#s-7').hide();
		$('#s-8').hide();
		$('#s-9').hide();
		$('#s-10').hide();
		$('#s-11').show();
		$('#s-12').hide();
		$('#s-13').hide();
		$('#s-14').hide();
		$('#s-15').hide();
		$('#s-16').hide();
		$('#s-17').hide();
		$('#s-18').hide();
		$('#s-19').hide();
		$('#s-20').hide();
		$('#s-21').hide();

		
		
		$.each(estadisticaRegistroPeso, function(key, column) {
			$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaRegistroPeso, function(key, column) {
	    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaRegistroPeso, function(key, column) {
	    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		
		/*
	    $.each(valoresRegPeso, function(key, column) {
	    	$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		*/
		
		$.each(valorescatalogo, function(key, column) {
			$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
		});

	    filtrosPerson = '';
		filtrosPerson = valoresRegPeso;


	});

	/* Reproducción */

	$('#inlineRadio7').on('click', function(){

		$("#columnorderby").find('option').not(':first').remove();

		
		$('#s-6').hide();
		$('#s-7').hide();
		$('#s-8').hide();
		$('#s-9').hide();
		$('#s-10').hide();
		$('#s-11').hide();
		$('#s-12').show();
		$('#s-13').hide();
		$('#s-14').hide();
		$('#s-15').hide();
		$('#s-16').hide();
		$('#s-17').hide();
		$('#s-18').hide();
		$('#s-19').hide();
		$('#s-20').hide();
		$('#s-21').hide();


		$.each(estadisticaRegCelos, function(key, column) {
			$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaRegCelos, function(key, column) {
	    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaRegCelos, function(key, column) {
	    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		
	    /*
	    $.each(valoresRegCelos, function(key, column) {
	    	$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		*/
		$.each(valorescatalogo, function(key, column) {
			$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    filtrosPerson = '';
		filtrosPerson = valoresRegCelos;

	});

	$('#inlineRadio8').on('click', function(){


		$("#columnorderby").find('option').not(':first').remove();


		$('#s-6').hide();
		$('#s-7').hide();
		$('#s-8').hide();
		$('#s-9').hide();
		$('#s-10').hide();
		$('#s-11').hide();
		$('#s-12').hide();
		$('#s-13').show();
		$('#s-14').hide();
		$('#s-15').hide();
		$('#s-16').hide();
		$('#s-17').hide();
		$('#s-18').hide();
		$('#s-19').hide();
		$('#s-20').hide();
		$('#s-21').hide();

		
		
		$.each(estadisticaRegServicios, function(key, column) {
			$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaRegServicios, function(key, column) {
	    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaRegServicios, function(key, column) {
	    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		
	    /*
	    $.each(valoresRegServ, function(key, column) {
	    	$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		*/

	 	$.each(valorescatalogo, function(key, column) {
			$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    filtrosPerson = '';
		filtrosPerson = valoresRegServ;
	});

	$('#inlineRadio9').on('click', function(){

		$("#columnorderby").find('option').not(':first').remove();

	
		$('#s-6').hide();
		$('#s-7').hide();
		$('#s-8').hide();
		$('#s-9').hide();
		$('#s-10').hide();
		$('#s-11').hide();
		$('#s-12').hide();
		$('#s-13').hide();
		$('#s-14').hide();
		$('#s-15').show();
		$('#s-16').hide();
		$('#s-17').hide();
		$('#s-18').hide();
		$('#s-19').hide();
		$('#s-20').hide();
		$('#s-21').hide();

	
		
		$.each(estadisticaRegPreneces, function(key, column) {
			$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaRegPreneces, function(key, column) {
	    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaRegPreneces, function(key, column) {
	    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		/*
	    $.each(valoresPrenez, function(key, column) {
	    	$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
	    */

     	$.each(valorescatalogo, function(key, column) {
			$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });


	    filtrosPerson = '';
		filtrosPerson = valoresPrenez;

	});

	$('#inlineRadio10').on('click', function(){
		
		$("#columnorderby").find('option').not(':first').remove();

		

		$('#s-6').hide();
		$('#s-7').hide();
		$('#s-8').hide();
		$('#s-9').hide();
		$('#s-10').hide();
		$('#s-11').hide();
		$('#s-12').hide();
		$('#s-13').hide();
		$('#s-14').hide();
		$('#s-15').hide();
		$('#s-16').show();
		$('#s-17').hide();
		$('#s-18').hide();
		$('#s-19').hide();
		$('#s-20').hide();
		$('#s-21').hide();

		
		$.each(estadisticaPartos, function(key, column) {
			$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaPartos, function(key, column) {
	    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaPartos, function(key, column) {
	    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		
		/*
	    $.each(valoresParto, function(key, column) {
	    	$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		*/
	 	$.each(valorescatalogo, function(key, column) {
			$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    filtrosPerson = '';
		filtrosPerson = valoresParto;

	});

	$('#inlineRadio11').on('click', function(){
		
		$("#columnorderby").find('option').not(':first').remove();


		$('#s-6').hide();
		$('#s-7').hide();
		$('#s-8').hide();
		$('#s-9').hide();
		$('#s-10').hide();
		$('#s-11').hide();
		$('#s-12').hide();
		$('#s-13').hide();
		$('#s-14').hide();
		$('#s-15').hide();
		$('#s-16').hide();
		$('#s-17').show();
		$('#s-18').hide();
		$('#s-19').hide();
		$('#s-20').hide();
		$('#s-21').hide();


		$.each(estadisticaAbortos, function(key, column) {
			$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaAbortos, function(key, column) {
	    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaAbortos, function(key, column) {
	    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		
	    /*
	    $.each(valoresAbortos, function(key, column) {
	    	$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		*/

	 	$.each(valorescatalogo, function(key, column) {
			$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    filtrosPerson = '';
		filtrosPerson = valoresAbortos;

	});

	$('#inlineRadio12').on('click', function(){

		$("#columnorderby").find('option').not(':first').remove();


		$('#s-6').hide();
		$('#s-7').hide();
		$('#s-8').hide();
		$('#s-9').hide();
		$('#s-10').hide();
		$('#s-11').hide();
		$('#s-12').hide();
		$('#s-13').hide();
		$('#s-14').hide();
		$('#s-15').hide();
		$('#s-16').hide();
		$('#s-17').hide();
		$('#s-18').show();
		$('#s-19').hide();
		$('#s-20').hide();
		$('#s-21').hide();

	
		$.each(estadisticaGestionNc, function(key, column) {
			$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaGestionNc, function(key, column) {
	    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaGestionNc, function(key, column) {
	    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		
		/*
	    $.each(valoresGestaNC, function(key, column) {
	    	$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		*/

	 	$.each(valorescatalogo, function(key, column) {
			$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });


	    filtrosPerson = '';
		filtrosPerson = valoresGestaNC;

	});

	//Monta 
	$('#inlineRadio13').on('click', function(){


		$("#columnorderby").find('option').not(':first').remove();


		$('#s-6').hide();
		$('#s-7').hide();
		$('#s-8').hide();
		$('#s-9').hide();
		$('#s-10').hide();
		$('#s-11').hide();
		$('#s-12').hide();
		$('#s-13').hide();
		$('#s-14').hide();
		$('#s-15').hide();
		$('#s-16').hide();
		$('#s-17').hide();
		$('#s-18').hide();
		$('#s-19').hide();
		$('#s-20').show();
		$('#s-21').hide();

		
		$.each(estadisticaMonta, function(key, column) {
			$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaMonta, function(key, column) {
	    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaMonta, function(key, column) {
	    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		
		/*
	    $.each(valoresMonta, function(key, column) {
	    	$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		*/

	 	$.each(valorescatalogo, function(key, column) {
			$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    filtrosPerson = '';
		filtrosPerson = valoresMonta;

	});

	//Palpacion
	$('#inlineRadio14').on('click', function(){

		$("#columnorderby").find('option').not(':first').remove();


		$('#s-6').hide();
		$('#s-7').hide();
		$('#s-8').hide();
		$('#s-9').hide();
		$('#s-10').hide();
		$('#s-11').hide();
		$('#s-12').hide();
		$('#s-13').hide();
		$('#s-14').show();
		$('#s-15').hide();
		$('#s-16').hide();
		$('#s-17').hide();
		$('#s-18').hide();
		$('#s-19').hide();
		$('#s-20').hide();
		$('#s-21').hide();

	
		
		$.each(estadisticaRegPalpacion, function(key, column) {
			$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaRegPalpacion, function(key, column) {
	    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaRegPalpacion, function(key, column) {
	    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		
		/*
	    $.each(valoresPalpacion, function(key, column) {
	    	$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		*/

	 	$.each(valorescatalogo, function(key, column) {
			$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    filtrosPerson = '';
		filtrosPerson = valoresPalpacion;
	});

	/* Inventario */
	$('#inlineRadio15').on('click', function(){

		
		$("#columnorderby").find('option').not(':first').remove();

	
		$('#s-6').hide();
		$('#s-7').hide();
		$('#s-8').hide();
		$('#s-9').hide();
		$('#s-10').hide();
		$('#s-11').hide();
		$('#s-12').hide();
		$('#s-13').hide();
		$('#s-14').hide();
		$('#s-15').hide();
		$('#s-16').hide();
		$('#s-17').hide();
		$('#s-18').hide();
		$('#s-19').show();
		$('#s-20').hide();
		$('#s-21').hide();

		
		$.each(estadisticaTrabajoCampo, function(key, column) {
			$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaTrabajoCampo, function(key, column) {
	    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaTrabajoCampo, function(key, column) {
	    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		
	    /*
	    $.each(valoresTrabajo, function(key, column) {
	    	$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		*/

	 	$.each(valorescatalogo, function(key, column) {
			$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    filtrosPerson = '';
		filtrosPerson = valoresTrabajo;

	});

	/*Producción*/
	$('#inlineRadio17').on('click', function(){

		
		$("#columnorderby").find('option').not(':first').remove();

		

		$('#s-6').hide();
		$('#s-7').hide();
		$('#s-8').hide();
		$('#s-9').hide();
		$('#s-10').hide();
		$('#s-11').hide();
		$('#s-12').hide();
		$('#s-13').hide();
		$('#s-14').hide();
		$('#s-15').hide();
		$('#s-16').hide();
		$('#s-17').hide();
		$('#s-18').hide();
		$('#s-19').hide();
		$('#s-20').hide();
		$('#s-21').show();


		
		$.each(estadisticaPesajeEspecifico, function(key, column) {
			$("#avg").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaPesajeEspecifico, function(key, column) {
	    	$("#min").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    $.each(estadisticaPesajeEspecifico, function(key, column) {
	    	$("#max").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		
		/*
	    $.each(valoresPesajeEsp, function(key, column) {
	    	$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });
		*/
	 	
	 	$.each(valorescatalogo, function(key, column) {
			$("#columnorderby").append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    });

	    filtrosPerson = '';
		filtrosPerson = valoresPesajeEsp;
		
	});


	$('#avg').on('change', function(){
		var selectavg = document.getElementById('avg');
		var selectedOptionAvg = selectavg.options[selectavg.selectedIndex];
		
		var datacolumnAvg = selectedOptionAvg.getAttribute('data-item-column');
		var selectvalueAvg = $('#avg').val();
			
		$('#headeravg').val(datacolumnAvg);
		$('#colmnavg').val(selectvalueAvg);

	});

	$('#min').on('change', function(){
		
		var selectmin = document.getElementById('min');
		var selectedOptionMin = selectmin.options[selectmin.selectedIndex];
		
		var datacolumnMin = selectedOptionMin.getAttribute('data-item-column');
		var selectvalueMin = $('#min').val();
		
		$('#headermin').val(datacolumnMin);
		$('#colmnmin').val(selectvalueMin);
	});

	$('#max').on('change', function(){
		
		var selectmax = document.getElementById('max');
		var selectedOptionMax = selectmax.options[selectmax.selectedIndex];
		
		var datacolumnMax = selectedOptionMax.getAttribute('data-item-column');
		var selectvalueMax = $('#max').val();
		
		$('#headermax').val(datacolumnMax);
		$('#colmnmax').val(selectvalueMax);
	});


	// Aca colocaremos para crear los Inputs dinamicos.
	$(document).ready(function() {
    const MAX_FILAS = 3; // Límite de filas
    let contadorFilas = 0; // Contador actual de filas

    // -----------------------------------------------------------
    // 2. Función para construir las opciones del SELECT
    // -----------------------------------------------------------
    function construirOpciones() {
        let opciones = '<option value="">Seleccione Campo</option>';
        /*
        clavesAEliminar = ["sganims.serie","sganims.chipt_id"];

        // Itera sobre las claves y usa 'delete' en cada una
		clavesAEliminar.forEach(clave => {
		    delete filtrosPerson[clave];
		});
		*/
        $.each(filtrosPerson, function(key, column) {
        	
	    	//$(`#filtro-row-'${index}'`).append(`<option value='${key}' data-item-column = '${column}'>${column}</option>`);
	    	opciones += `<option value="${key}">${column}</option>`;

	    });
        
        return opciones;
    }


    // -----------------------------------------------------------
    // 1. Función para generar el HTML de una nueva fila
    // -----------------------------------------------------------
    function crearFilaFiltro(index) {
        // Usa el 'index' para que los nombres de los campos sean únicos (ej: filtros[0][campo])

        const opcionesHtml = construirOpciones();

        return `
            <div class="row mb-3 align-items-center" id="filtro-row-${index}">
                <div class="col-md-4">
                    <label class="form-label visually-hidden">Campo</label>
                    <select name="filtros[${index}][campo]" class="form-select">
                        ${opcionesHtml}
                        {{-- Puedes iterar aquí sobre tus columnas de la tabla si las tienes disponibles en PHP --}}
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label visually-hidden">Operador</label>
                    <select name="filtros[${index}][operador]" class="form-select">
                        <option value="">Seleccione un Operador</option>
                        <option value="=">Igual a (=)</option>
                        <option value=">">Mayor que (>)</option>
        				<option value=">=">Mayor e igual que (>=)</option>
                        <option value="<">Menor que (<)</option>
        				<option value="<=">Menor e igual que (<=)</option>
                       <option value="like">Contiene (LIKE)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label visually-hidden">Valor</label>
                    <input type="text" name="filtros[${index}][valor]" class="form-control" placeholder="Valor a buscar" required>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-danger btn-sm btn-eliminar-filtro" data-id="${index}">
                        &times; </button>
                </div>
            </div>
        `;
    }

    // -----------------------------------------------------------
    // 2. Lógica para Agregar Fila
    // -----------------------------------------------------------
    $('#btn-agregar-filtro').on('click', function() {
        if (contadorFilas < MAX_FILAS) {
            // Genera la nueva fila y la añade al contenedor
            const nuevaFila = crearFilaFiltro(contadorFilas);
            $('#filtros-container').append(nuevaFila);
            
            contadorFilas++;
            
            // Deshabilita el botón si se alcanza el límite
            if (contadorFilas >= MAX_FILAS) {
                $(this).prop('disabled', true);
            }
        }
    });

    // -----------------------------------------------------------
    // 3. Lógica para Eliminar Fila (usa delegado de eventos)
    // -----------------------------------------------------------
    $('#filtros-container').on('click', '.btn-eliminar-filtro', function() {
        const filaId = $(this).data('id');
        $(`#filtro-row-${filaId}`).remove(); // Elimina el elemento padre
              
        contadorFilas--; // Decrementa el contador
        
        // Vuelve a habilitar el botón si el contador es menor al límite

        if (contadorFilas < MAX_FILAS) {
            $('#btn-agregar-filtro').prop('disabled', false);
        }
    });

    // Opcional: Agregar la primera fila al cargar para tener un filtro inicial
    //$('#btn-agregar-filtro').trigger('click'); 
	});

</script>

<script>
	
	const LIMITE = 15;
    const $checks = $('.mi-check'); // Selecciona todos los checkboxes con la clase 'mi-check'

    // Escucha el evento 'change' en todos los checkboxes
    $checks.on('change', function() {
        // Cuenta cuántos checks están seleccionados actualmente
        const checksSeleccionados = $checks.filter(':checked').length;
        
      
        // Opcional: Bloquear la selección si se excede el límite
        if (checksSeleccionados > LIMITE) {
            // Desmarca el último check que se intentó seleccionar
            $(this).prop('checked', false);
            
            Swal.fire({
                icon: 'warning',
                title: 'Máximo Excedido',
                text: `Solo puedes seleccionar un máximo de ${LIMITE} ítems.`,
                confirmButtonText: 'OK'
            });
        }
    });

</script>

<script>
    $('#serie').tagsinput({
      maxTags: 20
    });
    $('#chipt_id').tagsinput({
      maxTags: 20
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
        cancelButtonText: 'Cancelar',
        allowOutsideClick: false
          }).then((result)=>{
            if (result.value){
              this.submit();
            }
        })
      }); 
    </script>  

    <script>
      $('.form-report').submit(function(e){
      e.preventDefault();
      Swal.fire({
          title: '¡Reporte Personalizado!',
          text:  'Intenta crear un reporte personalizado. ¿Desea que el reporte quede guardardo para su posterior consulta?',
          icon:  'info',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Guardar',
          cancelButtonText: 'No guardar',
          allowOutsideClick: false
      }).then((result)=>{
        if (result.value){
        	this.submit();
        }else{
        	
        	// Creamos Toke para el request
        	var _token = $("input[name=_token]").val();
        	

        	// Campos del request
        	var reporttitle 	= $('#reporttitle').val();	
        	var cabeceras 		= $('#cabeceras').val();
        	var columnsCatalago = $('#columnsCatalago').val();
       		var tipo 			= $('#tipo').val();
       		var status 			= $('input[name="status"]:checked').val();
			var padre 			= $('input[name="padre"]:checked').val();
			var serie_s 		= $('#serie').val();
			var chipt_id 		= $('#chipt_id').val();
			var headeravg 		= $('#headeravg').val();
			var headermin 		= $('#headermin').val();
			var headermax 		= $('#headermax').val();
			var colmnavg	 	= $('#colmnavg').val();
			var colmnmin 		= $('#colmnmin').val();
			var colmnmax 		= $('#colmnmax').val();	
			var avg 			= $('#avg').val();	
			var min 			= $('#min').val();
			var max 			= $('#max').val();	
			var columnorderby   = $('#columnorderby').val();
			var orderby  		= $('input[name="orderby"]:checked').val();
			var mostrar 		= $('input[name="mostrar"]:checked').val();

			var columnstablaheader = $('#columnstablaheader').val();
			
			// Con esto obtendremos el valor del campo contador de registro
			const $checkbox = $('#totalcount');
			const totalcount = $checkbox.is(':checked') ? $checkbox.val() : '0';

			// Aca obtenemos la variables de los filtros personalizados
			// La variable donde almacenaremos la información
	        let filtrosData = {}; 
	        
	        $('select[name^="filtros"], input[name^="filtros"]').each(function() {
	            const full_name = $(this).attr('name');
	            const value = $(this).val();
	            
	            // Expresión Regular para extraer el ÍNDICE (el número dentro del primer corchete [])
	            // y el NOMBRE DE LA PROPIEDAD (la palabra dentro del segundo corchete [])
	            const regex = /filtros\[(\d+)\]\[(campo|operador|valor)\]/;
	            const match = full_name.match(regex);

	            if (match) {
	                const index = match[1];      // Ej: '0'
	                const property = match[2];   // Ej: 'campo', 'operador', o 'valor'
	                
	                // Inicializa el objeto para este índice si aún no existe
	                if (!filtrosData[index]) {
	                    filtrosData[index] = {};
	                }
	                
	                // Asigna el valor a la propiedad correspondiente (campo, operador, o valor)
	                filtrosData[index][property] = value;
	            }
        	});

	        // Convertir el objeto asociativo a un array para que PHP lo reciba
	        // como un array indexado:
	        let filtrosArray = Object.values(filtrosData);

	        //console.log(filtrosArray);

	        //return false;

	        $.ajax({
	          type:'POST',
	          url:"{{ route('print_report_new_no_save',[$finca->id_finca] ) }}",
	          data: {cabeceras,columnsCatalago,tipo,status,padre,serie_s,chipt_id,totalcount,headeravg,headermin,headermax,colmnavg,colmnmin,colmnmax,avg,min,max,columnorderby,orderby,filtrosArray,mostrar,columnstablaheader,reporttitle,
	                 _token: _token  
	          },
	          success:function(e){
	            //$('#respuesta').html(data).fadeIn();
	            var nuevaVentana = window.open('', '_blank');
       
		        // 2. Escribir el contenido HTML en la nueva pestaña
		        nuevaVentana.document.write(e);
		        
		        // 3. Cerrar la escritura del documento
		        nuevaVentana.document.close();

		        // 4. Recargar la page
	            window.location.reload();

	            // 5. Limpiamos los campos de la vista blade 
	            //-> Campo Titulo
	            	document.getElementById('reporttitle').value = '';

	            //-> Limpiar los Checks de las categorias
	             	$('input[type="checkbox"]').prop('checked', false);
	             
	            //-> Campos Ocultos 	
	             	document.getElementById('cabeceras').value = '';
         			document.getElementById('columnsCatalago').value = '';

				//-> Filtros Predeterminado

				 	$('#mostrar0').prop('checked', true);
				 	$('#status1').prop('checked', true);
				 	$('#padre0').prop('checked', true);

				 	$('#tipo').val(null).trigger('change');

				 	document.getElementById('serie').value = '';
				 	document.getElementById('chipt_id').value = '';
			     
			    //-> Metricas. 
				 	$('#totalcount').prop('checked', false);

			    
					$("#avg").find('option').not(':first').remove();
					$("#min").find('option').not(':first').remove();
					$("#max").find('option').not(':first').remove();

				//->Campos de Ordenamientos 
					$("#columnorderby").find('option').not(':first').remove();
					$("#agrupados").find('option').not(':first').remove();
		
	          }
	        });
        }
        })
      }); 
    </script> 

  
@if (session('success')=='ok')
  <script>
    Swal.fire({
        text:'Reporte registrado satisfactoriamente',
        icon: 'success',
        title:'Registro de reporte'
      })
  </script>
@endif

@if (session('fecha')=='oblig')
  <script>
    Swal.fire({
        text:'Los campos de tipo Fecha son obligatorios',
        icon: 'info',
        title:'Registro de reporte'
      })
  </script>
@endif

@if (session('checks')=='Vacio')
  <script>
    Swal.fire({
        text:'Debe seleccionar al menos un campo para la creación del reporte',
        icon: 'info',
        title:'Registro de reporte'
      })
  </script>
@endif

@if (session('Campo')=='Vacio')
  <script>
    Swal.fire({
        text:'Debe agregar un título al reporte',
        icon: 'info',
        title:'Registro de reporte'
      })
  </script>
@endif



@stop



