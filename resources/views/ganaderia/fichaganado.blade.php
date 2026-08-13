@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
   
@stop

@section('content')
<div class="container">
	<div class="row">
		<div class="col min-cards"> <!-- Col1 -->
			<div class="card">
	              	<div class="card-header">
	                	<h3 class="card-title title-header">Ficha de Ganado - Registro de Animal</h3>
	              	</div>
	              	<form action="{{ route('fichaganado.crear',$finca->id_finca) }}" method="POST">
					@csrf
	              	@if(session('msj'))
		 			<div class="alert alert-success alert-dismissible fade show" role="alert">
				  		<strong>¡Felicidades!</strong> {{ session('msj') }}
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
						</button>
					</div>
		 			@endif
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
		            <!-- /.card-header -->
		            <div class="card-body">
		              	<div class="row">
	              			<div class="col oculto">
				  				<label class="col-form-label oculto">idfinca:</label>
				                <input 
				                class="form-control oculto" 
				                id="id_finca" 
				                type="text" 
				                name="id_finca"  
				                placeholder="Ingrese el Nro. de Pajuela" 
				                value="{{ $finca->id_finca }}"> 
							</div>
							<div class="col">
					  				<label class="col-form-label">Serie:</label>
			                      	<input 
			                      	class="form-control" 
			                      	id="serie" 
			                      	type="text" 
			                      	name="serie"  
			                      	placeholder="Serie" 
			                      	value="{{ old('serie') }}">   
							</div>
							<div class="col">
					  			<label class="col-form-label">Chip N°:</label>
			              <input 
                    	class="form-control" 
                    	id="chiptid" 
                    	type="text" 
                    	name="chiptid"  
                    	placeholder="Chip N°" 
                    	value="{{ old('chipt_id') }}">   
							</div>
			        <div class="col">
			          <label class="col-form-label">Sexo:</label>
								<select class="form-select" name="sexo" 
									    id="sexo" aria-label="select example">
			                            <option value=" " selected>Seleccione una opción</option>
			                         	<option value="0">Hembra</option>
			                          	<option value="1">Macho</option>
			                        </select> 
			              	</div>	
			              	<div class="col">
		              			<label class="col-form-label">Tipología:</label>
								    {!! Form::select('tipologia',[''=>'Seleccione un opción'],null,['id'=>'tipologia' ,'class'=>'form-select']) !!}
		              		</div>
		              		<div class="col">
					  				<label class="col-form-label">Cód. Registro:</label>
			                      	<input 
			                      	class="form-control" 
			                      	id="reg_asoc" 
			                      	type="text" 
			                      	name="reg_asoc"  
			                      	placeholder="Registro de Asociación" 
			                      	value="{{ old('reg_asoc') }}">   
							</div>
		              	</div>
						<div class="row">
							<div class="col">
		              			<label class="col-form-label">Raza:</label>
			                    <select class="form-select" name="raza" aria-label="select example">
                          				<option value="" selected>Seleccione una opción</option>
                          				@foreach ($raza as $item)
	                          				<option value="{{ $item->idraza }}">{{ $item->descripcion." (".$item->nombreraza.")" }}
	                          				</option>
                          				@endforeach()	
                            	</select> 
		              		</div>	
		              		<div class="col">
	              				<label class="col-form-label">Color de Pelaje:</label>
		                      	<select class="form-select" name="colorpelaje" aria-label="select example">
                      				<option value="" selected>Seleccione una opción</option>
                      				@foreach ($colorpelaje as $item)
                          				<option value="{{ $item->nombre }}">{{ $item->nombre}}</option>
                      				@endforeach()	
                        		</select>  	
		              		</div>
		              		<div class="col">
	              		 		<label class="col-form-label">Condición Corporal:</label>
					    		<select class="form-select" name="condicion_corporal" aria-label="select example">
                      				<option value="" selected>Seleccione una opción</option>
                      				@foreach ($condicion_corporal as $item)
	                          			<option value="{{ $item->id_condicion }}">
	                          				{{ $item->nombre_condicion }}
	                          			</option>
                      				@endforeach()	
                        		</select>	
		              		</div>
		              		<div class="col">
	              				<label class="col-form-label">Lote Estratégico:</label>
		                      	<select class="form-select" name="lote" aria-label="select example">
			                        <option value="" selected>Seleccione una opción</option>
			                        @foreach ($lote as $item)
                          				<option value="{{ $item->nombre_lote }}">{{ $item->nombre_lote }}
		                          		</option>
                      				@endforeach()
		                       </select> 	
		              		</div>
						</div>	
		              	<div class="row">
		              		<div class="col">
	              				<label class="col-form-label">Cod. Madre</label>
		                      	<input 
		                      	class="form-control" 
		                      	id="codmadre" 
		                      	type="text" 
		                      	name="codmadre"  
		                      	placeholder="Serie Madre" 
		                      	value="{{ old('codmadre') }}">  
		              		</div>
		              		<div class="col">
		              			<div class="row">
									<div class="col-6">
										<label class="col-form-label">Cod. Padre</label>
									</div>
									<div class="col-6">
										<div class="form-check form-switch">
					                         <input class="form-check-input form-check-input-paju"
					                         type="checkbox" 
					                         id="espajuela"
					                         name="espajuela"

					                         >
					                         <label class="col-form-label" for="espajuela">¿Es Pajuela?</label>
				                      	</div>
			                      	</div>
			                    </div>
			                    <select class="form-select" id="pajuela" name="pajuela" aria-label="select example">
				                    <option value="" selected>Seleccione una opción</option>
				                        @foreach ($pajuela as $item)
	                          				<option value="{{ $item->serie }}">{{ $item->serie }}
			                          		</option>
                          				@endforeach()
			                    </select>
				               	<select class="form-select" id="seriepadre" name="seriepadre" aria-label="select example">
				                    <option value="" selected>Seleccione una opción</option>
				                        @foreach ($serietoro as $item)
	                          				<option value="{{ $item->serie }}">{{ $item->serie }}
			                          		</option>
                          				@endforeach()
			                   </select>
		              		</div>
		              		<div class="col">
		              			<label class="col-form-label">Fec. Nac.:</label>
						    	<div class="input-group mb-3">
									<input 
									  	type="date" 
									  	name="fnac"
									  	min="1980-01-01" 
								  		max="{{$fechaHoy}}"
									  	class="form-control" 
									  	aria-label="fnac" aria-describedby="basic-addon2">
										<span class="input-group-text" id="basic-addon2">
											<i class="fas fa-calendar-alt"></i>
										</span>
		              			</div>
			              	</div>
		              	</div>
		              	<hr>
		              	<div class="row">
		              		<div class="col-3">
		              			<label class="col-form-label">Fec. Registro:</label>
								<div class="input-group mb-3">
								  	<input 
								  	type="date" 
								  	name="fecr"
								  	class="form-control" 
								  	min="1980-01-01" 
							  		max="{{$fechaHoy}}"
								  	aria-label="fecr" aria-describedby="basic-addon2">
									<span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
								</div> 		
		              		</div>
		              		<div class="col">
	              				<label class="col-form-label">Peso Inicial:</label>
							    <input 
							    class="form-control" 
							    id="pesoi" 
							    type="number" 
							    name="pesoi" 
							    min="0" 
							    step="any"
							    placeholder="Peso inicial" 
							    value="{{ old('pesoi') }}">		
		              		</div>
		              		<div class="col">
		              			<label class="col-form-label">Procedencia:</label>
								<select class="form-select" id="procede"
									name="procede" aria-label="select example">
                          			<option value="" selected>Seleccione una opción</option>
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
		              		<div class="col-5">
		              			<label class="col-form-label">Observación:</label>
								    <input 
								    class="form-control text-area" 
								    id="observa" 
								    type="text"
								    name="observa"
								    maxlength="130"								    
								    value="{{ old('observa') }}">	              
		              		</div>
		              	</div>
	                </div>
	                <!-- /.card-body -->
	                <div class="card-footer clearfix">
	                	<button type="submit" class="btn alert-success aling-boton">
                			<i class="fas fa-save"></i> Registrar</button>
						</form>
						<a href="{{route('admin',$finca->id_finca)}}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> volver</a>		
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

@stop

@section('js')
    <script> console.log('Hi!'); </script>
    <script type="text/javascript">
	    $(".alert-dismissible").fadeTo(4000, 500).slideUp(500, function(){
	       $(".alert-dismissible").alert('close');
		});
    </script>
    {!! Html::script('js/jquery-3.5.1.min.js')!!}
  	{!! Html::script('js/dropdown.js')!!}
  	{!! Html::script('js/sweetalert2.js')!!}  

@if(session('msj_duplicado')=='duplicado')
<script>
  Swal.fire({
    title: '¡Nro. Serie Duplicado!',
    text:  '¡Por favor! revise el número de Serie del Animal, Está intentando registrar un número de serie que ya existe',
   	icon:  'info',               
	 		})
</script>
@endif


@stop
