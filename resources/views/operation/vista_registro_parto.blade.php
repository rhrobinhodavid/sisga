@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<!--Boton de Volver -->
<div class="row">
  <div class="col my-3">
    <a href="{{route('operation_parto',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left text-primary"></i></a>
  </div>
</div>
<!--/.Volver -->

<!--Creamos el Buscador de Series --> 

<div class="row">
	<div class="col-8">
		<fieldset class="block-fieldset">
			<form method="GET" action="{{route('view_op_parto_register',[$finca->id_finca])}}" role="search"  class="form-trans">	
				<div class="row">
					<div class="col-6 my-3">
					<div class="input-group mb-2 ">
					  <input type="text" class="form-control" name ="serie" id="serie" placeholder="Buscar serie o número de chip" aria-label="Buscar Serie" aria-describedby="button-addon2">
					  <button class="btn btn-outline-secondary" type="submit" id="button-addon2"><i class="fas fa-search"></i></button>
					</div>					
					</div>
				</div>
			</form>
		</fieldset>
	</div>
</div>
<!--/End. Buscador--> 
<form method="POST" action="{{route('save_op_parto_register',[$finca->id_finca])}}" class="form-trans">    
@csrf
<!-- Campos de referencias -->
<div class="row">
	<div class="col my-2">
		<fieldset class="block-fieldset">
			@foreach($vientres as $vientre)
				<div class="row">
					<div class="col my-2 mb-2 oculto">
					<div class="input-group flex-nowrap">
					  <span class="input-group-text title-filed" id="addon-wrapping">idSerie</span>
					  <input type="text" class="form-control" name="idserie" id="idserie" placeholder="Id Serie" aria-label="serie" aria-describedby="addon-wrapping" readonly value="{{$vientre->id}}">
					</div>
					</div>
					
					<div class="col my-2 mb-2">
					<div class="input-group flex-nowrap">
					  <span class="input-group-text title-filed" id="addon-wrapping">Serie</span>
					  <input type="text" class="form-control" name="serie" id="serie" placeholder="Serie" aria-label="serie" aria-describedby="addon-wrapping" readonly value="{{$vientre->serie}}">
					</div>
					</div>
					<div class="col my-2 mb-2">
					<div class="input-group flex-nowrap">
					  <span class="input-group-text title-filed" id="addon-wrapping">Edad</span>
					  <input type="text" class="form-control" name="edad" id="edad" placeholder="Edad" aria-label="edad" aria-describedby="addon-wrapping" readonly value="{{$vientre->edad}}">
					</div>
					</div>
					<div class="col my-2 mb-2">
					<div class="input-group flex-nowrap">
					  <span class="input-group-text title-filed" id="addon-wrapping">Tipología</span>
					  <input type="text" class="form-control" name="tipologia" id="tipologia" placeholder="Tipología" aria-label="tipologia" aria-describedby="addon-wrapping" readonly value="{{$vientre->tipo}}">
					</div>
					</div>
					<div class="col my-2 mb-2">
						<div class="input-group flex-nowrap">
					  <span class="input-group-text title-filed" id="addon-wrapping">Peso Actual</span>
					  <input type="number" class="form-control" name="pesoactual" id="pesoactual" placeholder="Peso actual" aria-label="pesoactual" aria-describedby="addon-wrapping" readonly value="{{$vientre->pesoactual}}">
					</div>
					</div>
				</div>

				<div class="row">
					<div class="col my-2 mb-2">
						<div class="input-group flex-nowrap">
						<span class="input-group-text title-filed" id="addon-wrapping">Último Servicio</span>
						<input type="date" class="form-control" name="fecus" id="fecus" placeholder="Último Servicio" aria-label="ultservicio" aria-describedby="addon-wrapping" readonly value="{{$vientre->fecus}}">
						</div>
					</div>
					<div class="col my-2 mb-2">
						<div class="input-group flex-nowrap">
						<span class="input-group-text title-filed" id="addon-wrapping">Último Parto</span>
						<input type="date" class="form-control" name="ultparto" id="ultparto" placeholder="Último Parto" aria-label="ultparto" aria-describedby="addon-wrapping" readonly value="{{$vientre->fecup}}">
						</div>
					</div>
					<div class="col my-2 mb-2">
						<div class="input-group flex-nowrap">
						<span class="input-group-text title-filed" id="addon-wrapping">F. Estimada Preñez</span>
						<input type="date" class="form-control" name="festipre" id="festiprenez" placeholder="Fecha Estimada Preñez" aria-label="festipre" aria-describedby="addon-wrapping" value ="{{$vientre->fepre}}" readonly>
						</div>
					</div>
					<div class="col-4 my-2 mb-2">
						<div class="input-group">
							<span class="input-group-text title-filed">F. Aproximada Parto</span>
							<input type="date" aria-label="First name" class="form-control" name="fapropartoini" id="fapropartoini"   value ="{{\Carbon\Carbon::parse($vientre->fepre)->addDay($dapi)->format('Y-m-d')}}" readonly>
							<input type="date" aria-label="Last name" class="form-control" name="fapropartofin" id="fapropartofin"  value ="{{\Carbon\Carbon::parse($vientre->fepre)->addDay($dapf)->format('Y-m-d')}}" readonly>
						</div>
					</div>	
					
					<div class="col my-2 mb-2 oculto">
						<div class="input-group flex-nowrap">
							<span class="input-group-text title-filed" id="addon-wrapping">F. Aproximada Parto</span>
							<input type="date" class="form-control" name="faproparto" id="faproparto" placeholder="Fecha Aproximada de Parto" aria-label="faproparto" aria-describedby="addon-wrapping" readonly value="{{$vientre->fecap}}">
						</div>
						
				</div>

				<div class="row">
					<div class="col oculto">
						<div class="input-group flex-nowrap">
					  	<span class="input-group-text title-filed" id="addon-wrapping">Toro Temporada</span>
					  	<input type="text" class="form-control" name="torotemp" id="torotemp" placeholder="Id Serie" aria-label="serie" aria-describedby="addon-wrapping" readonly value="{{$vientre->torotemp}}">
						</div>	
					</div>
					<div class="col oculto">
						<div class="input-group flex-nowrap">
					  	<span class="input-group-text title-filed" id="addon-wrapping">Pajuela</span>
					  	<input type="text" class="form-control" name="toropaj" id="toropaj" placeholder="Id Serie" aria-label="serie" aria-describedby="addon-wrapping" readonly value="{{$vientre->toropaj}}">
						</div>	
					</div>
					<div class="col oculto">
						<div class="input-group flex-nowrap">
					  	<span class="input-group-text title-filed" id="addon-wrapping">Toros</span>
					  	<input type="text" class="form-control" name="data" id="data" placeholder="Id Serie" aria-label="serie" aria-describedby="addon-wrapping" readonly value="{{$vientre->data}}">
						</div>	
					</div>
				</div>
				<div class="row">
					<div class="col oculto">
						<label class="checkbox oculto" for= "asignacionloteprod">Asignacion Lote false:</label>
						<input type="radio" aria-label="Radio button for following text input" name="asignacionloteprod" id="asignacionloteprodfalse" 
							value="0"> 
						<label class="checkbox oculto" for= "asignacionloteprod">Asignacion Lote true</label>
						<input type="radio" aria-label="Radio button for following text input" name="asignacionloteprod" id="asignacionloteprodtrue" value="1"> 
					</div>    
				</div>

				</div>
			@endforeach
		</fieldset>
	</div>
</div>

<div class="row">
	<div class="col">
	  <div class="card">
	  	<div class="card-body">

	  		<div class="row">
	  				<div class="col mb-2">
	  					<label class="title-filed">Condición de parto</label>
	  					<fieldset class="block-fieldset">
	  						<div class="row">
	  							<div class="col-3 my-2 mb-2">
	  								<div class="form-check">
										  <input class="form-check-input" type="checkbox" name="partomorocho" id="partomorochos">
										  <label class="form-check-label title-filed" for="partomorocho">
										    ¿Parto Morocho?
										  </label>
										</div>


	  							</div>
	  							
	  						</div>
	  					</fieldset>
	  				</div>
	  		</div>
	  		<div class="row">
	  			<div class="col">
	  				
	  				<fieldset class="block-fieldset">
	  					<div class="row">
	  						<div class="col-3 my-2 mb-2">
	  							<label class="title-filed mr-4">Primera Cría:</label>
	  							<div class="form-check form-check-inline">
										  <input class="form-check-input" type="radio" name="condinac" id="condinac1" value="1" checked>
										  <label class="form-check-label title-filed" for="condinac1">
										    Vivo
										  </label>
									</div>
	  							<div class="form-check form-check-inline">
										  <input class="form-check-input" type="radio" name="condinac" id="condinac2" value="0">
										  <label class="form-check-label title-filed" for="condinac2">
										    Muerto
										  </label>
									</div>
	  							</div>
	  					</div>
	  				</fieldset>
	  			</div>
	  		</div>

	  		<!-- Form de Cria 1 Viva -->
	  		<div class="row">
	  			<div class="col mb-2" id="primeracria">
	  				<fieldset class="block-fieldset">
	  					<div class="row">
	  						<div class="col my-2 mb-2">
	  							<div class="input-group flex-nowrap">
					  				<span class="input-group-text title-filed" id="addon-wrapping">Cría</span>
					  				<input type="text" class="form-control" name="cria1" id="cria1" placeholder="Nro. de Serie" aria-label="serie" aria-describedby="addon-wrapping" value="">
									</div>
	  						</div>
	  						<div class="col my-2 mb-2">
	  							<div class="input-group flex-nowrap">
					  				<span class="input-group-text title-filed" id="addon-wrapping">Nro. Chip</span>
					  				<input type="text" class="form-control" name="cria_chipt1" id="cria_chipt1" placeholder="Nro. de Serie" aria-label="serie" aria-describedby="addon-wrapping" value="">
									</div>
	  						</div>
	  						<div class="col my-2 mb-2">
	  								<div class="input-group mb-3">
									  	<label class="input-group-text title-filed" for="causa">Sexo</label>
										  <select class="form-select" id="sexo1" name="sexo1">
										    <option value="" selected>Seleccione una Opción</option>
										    <option value="0">Hembra</option>
										    <option value="1" >Macho</option>
										  </select>
										</div>
	  						</div>
	  					</div>
	  					<div class="row">
	  						<div class="col my-2 mb-2">
	  							<div class="input-group mb-3">
									  	<label class="input-group-text title-filed" >Condición Corporal</label>
										  <select class="form-select" id="condicorp1" name="condicorp1">
										    <option value="" selected>Seleccione una opción</option>
										    @foreach($condicionCorp as $item)
										    	<option value="{{$item->nombre_condicion}}">{{$item->nombre_condicion}}</option>
										    @endforeach
										  </select>
									</div>
	  						</div>
	  						<div class="col my-2 mb-2">
	  							<div class="input-group mb-3">
									  	<label class="input-group-text title-filed" >Color del Pelaje</label>
										  <select class="form-select" id="color_pelaje1" name="color_pelaje1">
										    <option value="" selected>Seleccione una opción</option>
										    @foreach($colorPelaje as $item)
										    	<option value="{{$item->nombre}}">{{$item->nombre}}</option>
										    @endforeach
										  </select>
									</div>
	  						</div>
	  						<div class="col my-2 mb-2">
	  							<div class="input-group flex-nowrap">
									  <span class="input-group-text title-filed" id="addon-wrapping">Peso al Nacer</span>
									  <input type="number" class="form-control" name="peso_nac1" id="peso_nac1" placeholder="Peso Nac" aria-label="peso_nac1" aria-describedby="addon-wrapping" min="0" value="">
									</div>
	  						</div>
	  					</div>
	  					
	  					<div class="row">
                <div class="col my-2 mb-2">
                  <div class="input-group flex-nowrap">
                    <span class="input-group-text title-filed" id="addon-wrapping">Observación</span>
                    <input type="text" class="form-control" name="obser" id="obser" placeholder="Observación Cría" aria-label="obser" aria-describedby="addon-wrapping"  value="">
                  </div>
                </div>
              </div>

	  				</fieldset>    
	  			</div>
	  		</div>
	  		<!-- /end.Form de Cria 1 Viva -->

	  		<div class="row">
	  			<div class="col condinaccria2">	
	  				<fieldset class="block-fieldset">
	  					<div class="row">
	  						<div class="col-3 my-2 mb-2">
	  							<label class="title-filed mr-4">Segunda Cría:</label>
	  							<div class="form-check form-check-inline">
										  <input class="form-check-input" type="radio" name="condinac2" id="condinac21" value="1" checked>
										  <label class="form-check-label title-filed" for="condinac2">
										    Vivo
										  </label>
									</div>
	  							<div class="form-check form-check-inline">
										  <input class="form-check-input" type="radio" name="condinac2" id="condinac22" value="0">
										  <label class="form-check-label title-filed" for="condinac2">
										    Muerto
										  </label>
									</div>
	  							</div>
	  					</div>
	  				</fieldset>
	  			</div>
	  		</div>

	  		<!-- Form de Cria 2 Viva -->
	  		<div class="row">
	  			<div class="col mb-2 segundacria" >
	  				
	  				<fieldset class="block-fieldset">
	  					<div class="row">
	  						<div class="col my-2 mb-2">
	  							<div class="input-group flex-nowrap">
					  				<span class="input-group-text title-filed" id="addon-wrapping">Cría</span>
					  				<input type="text" class="form-control" name="cria2" id="cria2" placeholder="Nro. de Serie" aria-label="serie" aria-describedby="addon-wrapping" value="">
									</div>
	  						</div>
	  						<div class="col my-2 mb-2">
	  							<div class="input-group flex-nowrap">
					  				<span class="input-group-text title-filed" id="addon-wrapping">Nro. Chip</span>
					  				<input type="text" class="form-control" name="cria_chipt2" id="cria_chipt2" placeholder="Nro. de Serie" aria-label="serie" aria-describedby="addon-wrapping" value="">
									</div>
	  						</div>
	  						<div class="col my-2 mb-2">
	  								<div class="input-group mb-3">
									  	<label class="input-group-text title-filed" for="causa">Sexo</label>
										  <select class="form-select" id="sexo2" name="sexo2">
										    <option value="" selected>Seleccione una Opción</option>
										    <option value="0">Hembra</option>
										    <option value="1" >Macho</option>
										  </select>
										</div>
	  						</div>
	  					</div>
	  					<div class="row">
	  						<div class="col my-2 mb-2">
	  							<div class="input-group mb-3">
									  	<label class="input-group-text title-filed" >Condición Corporal</label>
										  <select class="form-select" id="condicorp2" name="condicorp2">
										    <option value="" selected>Seleccione una opción</option>
										    @foreach($condicionCorp as $item)
										    	<option value="{{$item->nombre_condicion}}">{{$item->nombre_condicion}}</option>
										    @endforeach
										  </select>
									</div>
	  						</div>
	  						<div class="col my-2 mb-2">
	  							<div class="input-group mb-3">
									  	<label class="input-group-text title-filed" >Color del Pelaje</label>
										  <select class="form-select" id="color_pelaje2" name="color_pelaje2">
										    <option value="" selected>Seleccione una opción</option>
										    @foreach($colorPelaje as $item)
										    	<option value="{{$item->nombre}}">{{$item->nombre}}</option>
										    @endforeach
										  </select>
									</div>
	  						</div>
	  						<div class="col my-2 mb-2">
	  							<div class="input-group flex-nowrap">
									  <span class="input-group-text title-filed" id="addon-wrapping">Peso al Nacer</span>
									  <input type="number" class="form-control" name="peso_nac2" id="peso_nac2" placeholder="Peso Nac" aria-label="peso_nac1" aria-describedby="addon-wrapping" min="0" value="">
									</div>
	  						</div>
	  					</div>

	  					<div class="row">
                <div class="col my-2 mb-2">
                  <div class="input-group flex-nowrap">
                    <span class="input-group-text title-filed" id="addon-wrapping">Observación</span>
                    <input type="text" class="form-control" name="obser2" id="obser2" placeholder="Observación Cría 2" aria-label="obser2" aria-describedby="addon-wrapping"  value="">
                  </div>
                </div>
              </div>

	  				</fieldset>    
	  			</div>
	  		</div>

	  		<!-- Form Nacimiento Muerto -->
	  		<div class="row">
	  			<div class="col mb-2 my-2" id="nacmuerto">
	  				<label class="title-filed">Nacimiento Muerto</label>
	  				<fieldset class="block-fieldset">
	  					<div class="row">
	  						<div class="col my-2 mb-2">
	  								<div class="input-group flex-nowrap">
									  	<span class="input-group-text title-filed" id="addon-obser">Observación</span>
									  	<input type="text" class="form-control" name="obser_muerte" id="obser_muerte" placeholder="Observación" aria-label="obser_muerte" aria-describedby="addon-wrapping">
										</div>
	  						</div>
	  					</div>
	  				</fieldset>
	  			</div>
	  		</div>
	  		<!-- /end. Form Nacimiento Muerto -->

	  		<!-- Campos comunes entre los form-->
				<div class="row">
						<div class="col">
							<fieldset class="block-fieldset">
						
								<div class="row">

									<div class="col my-2 mb-2">
					          <div class="input-group mb-3">
									  	<label class="input-group-text title-filed" for="raza">Raza</label>
										  <select class="form-select" id="raza_crias" name="raza_crias">
										    <option value="" selected>Seleccione una opción</option>
										    @foreach($raza as $item)
										    	<option value="{{$item->nombreraza}}">{{$item->descripcion}}</option>
										    @endforeach
										  </select>
										</div>  
					        </div>
					        
					        <div class="col my-2 mb-2" id="collote">
					          <div class="input-group mb-3">
									  	<label class="input-group-text title-filed" for="raza">Lote Estratégico</label>
										  <select class="form-select" id="lote" name="lote">
										    <option value="" selected>Seleccione una opción</option>
										    @foreach($lote as $item)
										    	<option value="{{$item->nombre_lote}}">{{$item->nombre_lote}}</option>
										    @endforeach
										  </select>
										</div>  
					        </div>

									<div class="col my-2 mb-2" id="colcausam">
										<div class="input-group mb-3">
									  	<label class="input-group-text title-filed" for="causa">Causa</label>
										  <select class="form-select" id="causam" name="causa">
										    <option value="" selected>Seleccione una opción</option>
										    @foreach($causa as $item)
										    	<option value="{{$item->nombre}}">{{$item->nombre}}</option>
										    @endforeach
										  </select>
										</div>
									</div>

									<div class="col my-2 mb-2">
										<div class="input-group flex-nowrap">
									  <span class="input-group-text title-filed" id="addon-wrapping">Fecha Nacimiento</span>
									  <input type="date" class="form-control" name="fecreg" id="fecreg" placeholder="Fecha Registro" aria-label="fecreg" aria-describedby="addon-wrapping" min="1980-01-01" max="{{$fechaHoy}}">
										</div>
									</div>

								</div>

							
							</fieldset>
						</div>
				</div>
				<!-- /End. comunes-->
	  	</div>

	  	<div class="card-footer clearfix">
	  		<div class="row">
	  			<div class="col">
            <button type="submit" class="btn alert-success float-right btn-sm" title="Registrar"><i class="far fa-save"></i> Registrar</button>
          </div>
	  		</div>
	  	</div>
	  </div>
	</div>  <!-- /End. Col-->
</div>

</form>
@stop

@section('css')
<!-- CSS only -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">


<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
<link rel="stylesheet" href="/css/bootstrap-tagsinput.css">
<link rel="stylesheet" href="/css/admin_custom.css">


@stop

@section('js')

    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
   
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.bundle.js" integrity="sha512-zO8oeHCxetPn1Hd9PdDleg5Tw1bAaP0YmNvPY8CwcRyUk7d7/+nyElmFrB6f7vg4f7Fv4sui1mcep8RIEShczg==" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>   

 

    <script> console.log('Hi!'); </script>
    <script type="text/javascript">
      $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
      $(".alert-dismissible").alert('close');
    });
    </script>
      {!! Html::script('js/jquery-3.5.1.min.js')!!}
      {!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}
      {!! Html::script('js/bootstrap-tagsinput.min.js')!!}
      {!! Html::script('js/metodos.js')!!} 
      {!! Html::script('js/dropdown.js')!!} 
      {!! Html::script('js/sweetalert2.js')!!} 
      
@if(Session::has('prenez'))  
  <script>

  	// Obtenemos los parametros de la salida vienen del controlador
  	var serie = '{{ Session::get('prenez') }}';
    Swal.fire({
      text:'Está intentando crear un registro de preñez a un vientre que posee una preñez activa',
      icon: 'info',
      title:'Serie '+serie+' ya posee un registro de preñez'
    })
  </script>
@endif  
		  
@if (session('mensaje')=='search')
  <script>
    Swal.fire({
      text:'Está intentando buscar una serie por dos identificadores únicos, se sugiere utilizar un sólo campo para la búsqueda',
      icon: 'info',
      title:'¡Busqueda equivocada!'
    })
  </script>
@endif  

@if (session('sin')=='tipo')
  <script>
    Swal.fire({
      text:'Debe seleccionar que tipo de Peso desea registrar General o Destete',
      icon: 'info',
      title:'Registro de peso sin Tipo'
    })
  </script>
@endif  

@if (session('sin')=='fecha')
  <script>
    Swal.fire({
      text:'Debe seleccionar una fecha de registro, campo es de caracter obligatorio ',
      icon: 'info',
      title:'Campo Fecha de Registro es Obligatorio'
    })
  </script>
@endif  

@if (session('sin')=='nroserie')
  <script>
    Swal.fire({
      text:'Debe ingresar un número de serie para la Cría 1, campo es de caracter obligatorio ',
      icon: 'info',
      title:'Campo Número de Cría es Obligatorio'
    })
  </script>
@endif  

@if (session('sin')=='sexo')
  <script>
    Swal.fire({
      text:'Debe selecionar el tipo de sexo para la Cría, campo es de caracter obligatorio ',
      icon: 'info',
      title:'Campo Sexo de Cría es Obligatorio'
    })
  </script>
@endif  

@if (session('sin')=='condicorp1')
  <script>
    Swal.fire({
      text:'Debe selecionar la Condición Corporal para la Cría 1, campo es de caracter obligatorio ',
      icon: 'info',
      title:'Campo Condición Corporal de la Cría es Obligatorio'
    })
  </script>
@endif

@if (session('sin')=='condicorp1')
  <script>
    Swal.fire({
      text:'Debe selecionar la Condición Corporal para la Cría 2, campo es de caracter obligatorio ',
      icon: 'info',
      title:'Campo Condición Corporal de la Cría es Obligatorio'
    })
  </script>
@endif


@if (session('sin')=='pelaje')
  <script>
    Swal.fire({
      text:'Debe selecionar un Color de Pelaje para la Cría 1, campo es de caracter obligatorio ',
      icon: 'info',
      title:'Campo Color de Pelaje de la Cría es Obligatorio'
    })
  </script>
@endif

@if (session('sin')=='pesonac')
  <script>
    Swal.fire({
      text:'Debe selecionar ingresar un Peso de Nacimiento para la Cría 1, campo es de caracter obligatorio ',
      icon: 'info',
      title:'Campo Peso de Nacimiento de la Cría es Obligatorio'
    })
  </script>
@endif

@if (session('sin')=='raza')
  <script>
    Swal.fire({
      text:'Debe selecionar una Raza para la Cría (s), campo es de caracter obligatorio ',
      icon: 'info',
      title:'Campo Raza es Obligatorio'
    })
  </script>
@endif

@if (session('sin')=='lote')
  <script>
    Swal.fire({
      text:'Debe selecionar una Lote Estratégico para la Cría (s), campo es de caracter obligatorio ',
      icon: 'info',
      title:'Campo Lote Estratégico es Obligatorio'
    })
  </script>
@endif

@if (session('sin')=='obser')
  <script>
    Swal.fire({
      text:'Debe ingresar una Observación de Muerte, campo es de caracter obligatorio ',
      icon: 'info',
      title:'Campo Observación es Obligatorio'
    })
  </script>
@endif

@if (session('sin')=='meses')
  <script>
    Swal.fire({
      text:'Se detectó que está intentando crear un registro de preñez para un animal sin indicar el tiempo de preñez',
      icon: 'info',
      title:'Campo Mes (es) de Preñez vacío '
    })
  </script>
@endif
@if (session('sin')=='causa')
  <script>
    Swal.fire({
      text:'Debe selecionar un valor para el campo Causa de Muerte',
      icon: 'info',
      title:'El Campo Causa está vacío'
    })
  </script>
@endif

@if (session('sin')=='trimestre')
  <script>
    Swal.fire({
      text:'Debe selecionar un valor para el campo Trimestre de gestación',
      icon: 'info',
      title:'Campo Trimestre de gestación vacío'
    })
  </script>
@endif

@if (session('update')=='ok')
  <script>
    Swal.fire({
      text:'Registro (s) de peso (s) realizado (s) Satisfactoriamente',
      icon: 'success',
      title:'Registro (s) de Peso (s)'
    })
  </script>
@endif

	@if (session('mensaje')=='error')
  <script>
    Swal.fire({
      text:'Valide nuevamente los parámetros introducidos o consulte con su administrador',
      icon: 'error',
      title:'Algo inesperado ha ocurrido'
    })
  </script>
@endif

@if(session('msj_duplicado')=='duplicado')
	<script>
	  Swal.fire({
	    title: '¡Nro. Serie Duplicado!',
	    text:  '¡Por favor! revise el número de Serie del Animal, Está intentando registrar un número de serie que ya existe',
	    icon:  'info', 
	    allowOutsideClick: false              
	    })
	</script>
@endif

@if(session('msj_pre')=='pre_act')
	<script>
	  Swal.fire({
		  title: '¡Este Parto No Pudo ser Registrado!',
		  text:  'Se sugiere ver datos de Preñez para ésta Serie, ya que posee una Preñez Activa fuera de Tiempo de Gestación',
		  icon:  'info',
		  allowOutsideClick: false
		})
	</script>
@endif

@if (session('info')=='int')
  <script>
      Swal.fire({
      text:'No se puede registrar un parto donde el Tiempo de Preñez Estimada, no ha cumplido el Tiempo de Gestación',
      icon: 'info',
      title:'¡Registro de Parto!',
      allowOutsideClick: false
    })
  </script>
@endif




<script>
      $(document).on("click", ".form-delete" ,function () {

        var id  = $(this).attr('data-item-id');  
        var _token = $("input[name=_token]").val();

        //url_data = 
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
        }).then((resp)=>{
            if (resp.value){
              $.ajax({
                type:'POST',
                
                url:"",
                data: {id, 
                      _token: _token  
                },
                success:function(e){
                  window.location.reload();
                  if(e){
                    Swal.fire({
                      title: '¡Eliminado!',
                      text:  'Registro Eliminado Satisfactoriamente',
                      icon:  'success',
                      allowOutsideClick: false
                    })  
                  }else{
                    Swal.fire({
                      text:'Está siendo usado por otro recurso',
                      icon: 'error',
                      title:'¡No Eliminado!',
                      allowOutsideClick: false
                    })
                  }
                }
              });
            }
          })
      }); 
</script> 

<script>
        
  $('.form-ejecutar').submit(function(e){
        e.preventDefault();
        Swal.fire({
        title:'¿Está seguro que desea ejecutar este proceso automático?',
        text:"Este proceso automático realizará cambios irreveribles en el sistema",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ejecutar',
        cancelButtonText: 'Cancelar'
      }).then((result)=>{
        if (result.value){
          this.submit();
        }
      })
      }); 
</script>     
       
<script>
      $('#buscaserie').tagsinput({
        maxTags: 7
      });

      $('#chiptid').tagsinput({
        maxTags: 7
      });
</script>  
    
<script>
   		let tipopeso = $('input[name="tipo_peso"]:checked').val();

			if (tipopeso=="PG"){
			   $("#pesotipo").val(tipopeso); 
			      $("#pesotipo1").val(tipopeso);  
			} else if(tipopeso=="PD"){
			   $("#pesotipo").val(tipopeso); 
			      $("#pesotipo1").val(tipopeso);  
			}

			$('#tipo_peso2').on('click', function(){
    			var tipopeso = $("#tipo_peso2").val();
			     $("#pesotipo").val(tipopeso);
			     $("#pesotipo1").val(tipopeso); 
			});

			$('#tipo_peso1').on('click', function(){
    			var tipopeso = $("#tipo_peso1").val();
			     $("#pesotipo").val(tipopeso); 
			     $("#pesotipo1").val(tipopeso); 
			});

</script>  

<script> 

 			$('#fecreg').on('change',function(){
    	
    		// Si se cambia la fecha de registro debe cambiar la fecha estimada de prenez y aproximada de parto, segun los meses. 
 				var fechaR  = new Date(document.getElementById('fecreg').value);
 				var mesesP  = document.getElementById('mprenez').value;
 				var tgesta  = document.getElementById('tgesta').value;
    		
    		// Calculamos 
 				var contdia = (parseInt(mesesP))*30; 
        //Con esto calculamos en este mismo procedimiento la fecha aproximada de preñez        
        fechaR.setDate(fechaR.getDate() - contdia);
       	var fecprenez = fechaR.toJSON().slice(0,10); 
    		
    		$("#festiprenez").val(fecprenez);  

    		// Calculamos ahora el tiempo aproximado de parto
    		var fprenez = new Date(document.getElementById('festiprenez').value);    
    		var days = parseInt(tgesta);

    		fprenez.setDate(fprenez.getDate() + days);
    		var fechaaproxparto = fprenez.toJSON().slice(0,10);
            $("#faproparto").val(fechaaproxparto);

				});
</script>

<script> 
 			$('#mprenez').on('change',function(){
    	
 
    	
    		// Si se cambia la fecha de registro debe cambiar la fecha estimada de prenez y aproximada de parto, segun los meses. 
 				var fechaR  = new Date(document.getElementById('fecreg').value);
 				var mesesP  = document.getElementById('mprenez').value;
 				var tgesta  = document.getElementById('tgesta').value;
    		
    		// Calculamos 
 				var contdia = (parseInt(mesesP))*30; 
        //Con esto calculamos en este mismo procedimiento la fecha aproximada de preñez        
        fechaR.setDate(fechaR.getDate() - contdia);
       	var fecprenez = fechaR.toJSON().slice(0,10); 
    		
    		$("#festiprenez").val(fecprenez);  

    		// Calculamos ahora el tiempo aproximado de parto
    		var fprenez = new Date(document.getElementById('festiprenez').value);    
    		var days = parseInt(tgesta);

    		fprenez.setDate(fprenez.getDate() + days);
    		var fechaaproxparto = fprenez.toJSON().slice(0,10);
            $("#faproparto").val(fechaaproxparto);
				
			});
</script>
 		
<script>
 	 	/*Ocultaremos los campos segun las condiciones de parto*/
    $('input[name="partomorocho"]').prop('checked', function(e){
      if (this.checked) {
        // Si es parto Morocho
        $('.segundacria').removeClass('oculto');  
        $('#primeracria').removeClass('oculto'); 
        $('#collote').removeClass('oculto');
        $('.condinaccria2').removeClass('oculto'); 
        
      } else {
        // No es parto Morocho
        $('#primeracria').removeClass('oculto'); 
        $('.segundacria').addClass('oculto'); 
        $('#colcausam').addClass('oculto'); 
        $('#nacmuerto').addClass('oculto');
        $('.condinaccria2').addClass('oculto');
         $('#collote').removeClass('oculto');

      }
    });

    //Marcamos parto morocho
    /*Marcamos que es parto morocho por defecto las dos crias estan viva*/
    $('input[name="partomorocho"]').on('click', function(e){
      if (this.checked) {

          $('.segundacria').removeClass('oculto'); 
          $('#primeracria').removeClass('oculto');
          $('#collote').removeClass('oculto');
          $('.condinaccria2').removeClass('oculto');
          $('#colcausam').addClass('oculto'); 
          $('#nacmuerto').addClass('oculto');
          //$("#condinac1").val(condi_naci); 
          $("#condinac1").prop('checked', true); 
          //$("#condinac21").val(condi_naci2); 
          $("#condinac21").prop('checked', true); 

      } else {

      
        // Si ha cambiado el check a no es morocho y esta marcado en vivo
        if ( document.getElementById('condinac1').checked)  {
            $('#primeracria').removeClass('oculto');
            $('.segundacria').addClass('oculto'); 
            $('#colcausam').addClass('oculto'); 
            $('#nacmuerto').addClass('oculto');
            $('.condinaccria2').addClass('oculto');  
        } 

        // Si ha cambiado el check a no es morocho y esta marcado en vivo
        if ( document.getElementById('condinac2').checked)  {
            $('.segundacria').addClass('oculto'); 
            $('#primeracria').addClass('oculto');
            $('#colcausam').removeClass('oculto'); 
            $('#nacmuerto').removeClass('oculto'); 
            $('.condinaccria2').addClass('oculto'); 
        } 


      }
    }); 

    $('#condinac1').on('click', function(e){
      if (this.checked) {

          // Parto Morocho
          if($('input[name="partomorocho"]').prop('checked') ){

            //Vivo | Vivo
            if($('#condinac1').prop('checked') && $('#condinac21').prop('checked') ) {
              $('#primeracria').removeClass('oculto'); 
              $('#collote').removeClass('oculto');
              $('#nacmuerto').addClass('oculto'); 
              $('#colcausam').addClass('oculto');
              $('.segundacria').removeClass('oculto'); 
              $('.condinaccria2').removeClass('oculto');
            }

            //Vivo | Muerto
            if($('#condinac1').prop('checked') && $('#condinac22').prop('checked') ) {
              $('#primeracria').removeClass('oculto'); 
              $('#collote').removeClass('oculto');
              $('#nacmuerto').removeClass('oculto'); 
              $('#colcausam').removeClass('oculto');
              $('.segundacria').addClass('oculto'); 
              $('.condinaccria2').removeClass('oculto');
            }
          
          } else{
          // No es parto morocho  
            $('#primeracria').removeClass('oculto'); 
            $('#collote').removeClass('oculto');
            $('#nacmuerto').addClass('oculto'); 
            $('#colcausam').addClass('oculto');
            $('.segundacria').addClass('oculto'); 
            $('.condinaccria2').addClass('oculto');
          }                 
          
      } else {
         $('#collote').removeClass('oculto');   
      }
    });

    $('#condinac2').on('click', function(e){
      if (this.checked) {
        

        if($('input[name="partomorocho"]').prop('checked')){

            //Muerto| Vivo
            if($('#condinac2').prop('checked') && $('#condinac21').prop('checked') ) {
              $('#primeracria').addClass('oculto'); 
              $('#collote').removeClass('oculto');
              $('#nacmuerto').removeClass('oculto'); 
              $('#colcausam').removeClass('oculto');
              $('.segundacria').removeClass('oculto'); 
              $('.condinaccria2').removeClass('oculto');
            }

            //Muerto | Muerto
            if($('#condinac2').prop('checked') && $('#condinac22').prop('checked') ) {
              $('#primeracria').addClass('oculto'); 
              $('#collote').addClass('oculto');
              $('#nacmuerto').removeClass('oculto'); 
              $('#colcausam').removeClass('oculto');
              $('.segundacria').addClass('oculto'); 
              $('.condinaccria2').removeClass('oculto');
            }

          } else{
            //Parto Unico Muerto
            $('#primeracria').addClass('oculto'); 
            $('#collote').addClass('oculto');
            $('#nacmuerto').removeClass('oculto'); 
            $('#colcausam').removeClass('oculto');
            $('.segundacria').addClass('oculto'); 
            $('.condinaccria2').addClass('oculto');
          }            
      } else {
        $('#nacmuerto').addClass('oculto');  
      }
    });

    $('#condinac21').on('click', function(e){
      if (this.checked) {
        

        if($('input[name="partomorocho"]').prop('checked') ){

          //Vivo | Vivo
          if($('#condinac1').prop('checked') && $('#condinac21').prop('checked') ) {
              $('#primeracria').removeClass('oculto'); 
              $('#collote').removeClass('oculto');
              $('#nacmuerto').addClass('oculto'); 
              $('#colcausam').addClass('oculto');
              $('.segundacria').removeClass('oculto'); 
              $('.condinaccria2').removeClass('oculto');
          }

          //Muerto | vivo
          if($('#condinac21').prop('checked') && $('#condinac2').prop('checked') ) {
              
              $('#primeracria').addClass('oculto'); 
              $('#collote').removeClass('oculto');
              $('#nacmuerto').removeClass('oculto'); 
              $('#colcausam').removeClass('oculto');
              $('.segundacria').removeClass('oculto'); 
              $('.condinaccria2').removeClass('oculto');
          }
           
          
          }            
      } else {
        $('#nacmuerto').addClass('oculto');  
      }
    });

    $('#condinac22').on('click', function(e){
      if (this.checked) {
        
        // Viva | Muerta
        if($('input[name="partomorocho"]').prop('checked') && $('#condinac1').prop('checked')){

            $('#primeracria').removeClass('oculto'); 
            $('#collote').removeClass('oculto');
            $('#nacmuerto').removeClass('oculto'); 
            $('#colcausam').removeClass('oculto');
            $('.segundacria').addClass('oculto'); 
            $('.condinaccria2').removeClass('oculto');
          } 

          // Muerta | Muerta
        if($('input[name="partomorocho"]').prop('checked') && $('#condinac2').prop('checked')){

            $('#primeracria').addClass('oculto'); 
            $('#collote').addClass('oculto');
            $('#nacmuerto').removeClass('oculto'); 
            $('#colcausam').removeClass('oculto');
            $('.segundacria').addClass('oculto'); 
            $('.condinaccria2').removeClass('oculto');
          } 


      } else {
        $('#nacmuerto').addClass('oculto');  
      }
    });
 
</script>
   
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
      }).then((resultado)=>{
          if (resultado.value){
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
          }).then((resultado)=>{
              if (resultado.value){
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

@stop
