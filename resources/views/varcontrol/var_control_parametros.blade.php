@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row my-2">
		<h3 class="title-header">Parámetros de Control</h3>
  		<div class="col"> 
    		<div role="tabpanel">
			    <ul class="nav nav-tabs" role="tablist">
			      <li class="nav-item title-tipo" role="presentation">
			        <a class="nav-link active" href="#seccion1" arial-controls="seccion1" data-toggle="tab" role="tab">Ganadería</a>
			      </li>
			      <li class="nav-item title-tipo" role="presentation">
			        <a class="nav-link" href="#seccion2" arial-controls="seccion2" arial-controls="" data-toggle="tab" role="tab">Reproducción</a>
			      </li>
			      <li class="nav-item title-tipo" role="presentation">
			        <a class="nav-link" href="#seccion3" arial-controls="seccion2" arial-controls="" data-toggle="tab" role="tab">Producción Lechera</a>
			      </li>
			    </ul>
    			<div class="tab-content">
      			<div class="tab-pane active" role="tabpanel" id="seccion1">
      				<form action="{{ route('parametros_ganaderia.crear', $finca->id_finca) }}" method="POST" class="form-trans">
        			@csrf
      					<div class="col-md-12 my-2"> <!-- Col1 -->
      				@if(session('msj'))
			          <div class="alert alert-success alert-dismissible fade show" role="alert">
			              <strong>¡Felicidades!</strong> {{ session('msj') }}
			            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
			                <span aria-hidden="true">&times;</span>
			            </button>
			          </div>
			        @endif		
					<div class="row my-4">
						<div class="col">
							<label class="col-form-label title-tipo">Días al Destete: </label>
							<input 
			              	class="form-control" 
			              	id="diasaldestete" 
			              	type="number" 
			              	min="0"
			              	max="999"
			              	placeholder="0"
			              	name="diasaldestete"
			              	value="{{old('$parametrosGanaderia->diasaldestete') }}"
			              	{!! $contpG>0?"readonly=true":"" !!}>
						</div>
						<div class="col">
							<label class="col-form-label title-tipo">Peso Ajustado al Destete: </label>
			              	<input 
			              	class="form-control" 
			              	id="pajustdestete" 
			              	type="number" 
			              	min="0"
			              	max="999"
			              	name="pajustdestete"
			              	placeholder="0"
			              	value="{{old('$parametrosGanaderia->pesoajustadoaldestete') }}"
			              	{!! $contpG>0?"readonly=true":"" !!}>
						</div>
						<div class="col">
							<label class="col-form-label title-tipo">Peso Ajustado 12 meses: </label>
			              	<input 
			              	class="form-control" 
			              	id="pajust12m" 
			              	type="number" 
			              	min="0"
			              	max="999"
			              	placeholder="0" 
			              	name="pajust12m"
			              	value="{{old('$parametrosGanaderia->pesoajustado12m') }}"
			              	{!! $contpG>0?"readonly=true":"" !!}>	
						</div>
						<div class="col">
							<label class="col-form-label title-tipo">Peso Ajustado 18 meses: </label>
			              	<input 
			              	class="form-control" 
			              	id="pajust18m" 
			              	type="number" 
			              	min="0"
			              	max="999"
			              	placeholder="0" 
			              	name="pajust18m"
			              	value="{{old('$parametrosGanaderia->pesoajustado18m') }}"
			              	{!! $contpG>0?"readonly=true":"" !!}>	
						</div>
						<div class="col">
							<label class="col-form-label title-tipo">Peso Ajustado 24 meses: </label>
			              	<input 
			              	class="form-control" 
			              	id="pajust24m" 
			              	type="number" 
			              	min="0"
			              	max="999"
			              	placeholder="0" 
			              	name="pajust24m"
			              	value="{{old('$parametrosGanaderia->pesoajustado24m') }}"
			              	{!! $contpG>0?"readonly=true":"" !!}>
						</div>
					</div>
					<div class="row">
						<div class="card-footer clearfix">
				            @if($contpG > 0)

				            @else
				            <button type="submit" class="btn alert-success aling-boton">
				            <i class="fas fa-save"></i> Registrar</button>
				            @endif
				            <a href="{{ route('admin',$finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
  						</div>
					</div>
				</div>
				</form>	
				<div class="col-md-12 my-4">
					<table class="table table-striped title-tipo">
	                  <thead>
	                    <tr>
	                      <th style="width: 15%; text-align: center;">Días al Destete</th>
	                      <th style="width: 15%; text-align: center;">PA al Destete (días)</th>
	                      <th style="width: 15%; text-align: center;">PA 12m (días)</th>
	                      <th style="width: 15%; text-align: center;">PA 18m (días)</th>
	                      <th style="width: 15%; text-align: center;">PA 24m (días)</th>
	                      <th style="width: 20%; text-align: center;">Acción</th>
	                    </tr>
	                  </thead>
	                  <tbody>
	                  	@foreach($parametrosGanaderia as $item)
	                    <tr>
	                      <td style="text-align: center;">
	                      	{{ $item->diasaldestete}}
	                      </td>
	                      <td style="text-align: center;">
	                        {{ $item->pesoajustadoaldestete}}
	                      </td>
	                      <td style="text-align: center;">
	                      	{{ $item->pesoajustado12m }}
	                      </td>
	                      <td style="text-align: center;">
	                      	{{ $item->pesoajustado18m }}
	                      </td>
	                      <td style="text-align: center;">
	                      	{{ $item->pesoajustado24m }}
	                      </td>
	                      <td style="text-align: center;">
	                      	<a href="{{route('parametros_ganaderia.editar', [$finca->id_finca, $item->id] ) }}" class="btn alert-success btn-sm">
				                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
				                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456l-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
				              <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z"/>
				              </svg> 
				            </a>
	                      </td>
	                    </tr>
	                  </tbody>
	                  @endforeach()
	            	</table>
				</div>
      			</div>
     			<div class="tab-pane" role="tabpanel" id="seccion2">
	     			<form action="{{ route('parametros_reproduccion.crear', $finca->id_finca) }}" method="POST" class="form-trans">
	     			@csrf	
     				<div class="row">
	        			<div class="col-md-12 my-2"> <!-- Col1 -->
	        			@if(session('msj'))
				          <div class="alert alert-success alert-dismissible fade show" role="alert">
				              <strong>¡Felicidades!</strong> {{ session('msj') }}
				            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
				                <span aria-hidden="true">&times;</span>
				            </button>
				          </div>
				        @endif			
							<div class="row my-4">
									<div class="col">
										<label class="col-form-label title-tipo">Días Entre Celos: </label>
										<input 
						              	class="form-control" 
						              	id="diasentrecelo" 
						              	type="number" 
						              	min="0"
						              	max="999"
						              	placeholder="0"
						              	name="diasentrecelo"
						              	value="{{old('$parametrosReproduccion->diasentrecelo') }}"
						              	{!! $contpR>0?"readonly=true":"" !!}>
									</div>
									<div class="col">
										<label class="col-form-label title-tipo">Tiempo de Gestación Ini. : </label>
						              	<input 
						              	class="form-control" 
						              	id="dapi" 
						              	type="number" 
						              	min="0"
						              	max="999"
						              	name="dapi"
						              	placeholder="0"
						              	value="{{old('$parametrosReproduccion->dapi') }}"
						              	{!! $contpR>0?"readonly=true":"" !!}>
									</div>
									<div class="col">
										<label class="col-form-label title-tipo">Tiempo de Gestación Med.: </label>
						              	<input 
						              	class="form-control" 
						              	id="tiempogestacion" 
						              	type="number" 
						              	min="0"
						              	max="999"
						              	name="tiempogestacion"
						              	placeholder="0"
						              	value="{{old('$parametrosReproduccion->tiempogestacion') }}"
						              	{!! $contpR>0?"readonly=true":"" !!}>
									</div>
									<div class="col">
										<label class="col-form-label title-tipo">Tiempo de Gestación Fin.: </label>
						              	<input 
						              	class="form-control" 
						              	id="dapf" 
						              	type="number" 
						              	min="0"
						              	max="999"
						              	name="dapf"
						              	placeholder="0"
						              	value="{{old('$parametrosReproduccion->dapf') }}"
						              	{!! $contpR>0?"readonly=true":"" !!}>
									</div>

									<div class="col">
										<label class="col-form-label title-tipo">Tiempo Límite de Cálculo: </label>
						              	<input 
						              	class="form-control" 
						              	id="tiempolimite" 
						              	type="number" 
						              	min="0"
						              	max="999"
						              	name="tiempolimite"
						              	placeholder="0"
						              	value="{{old('$parametrosReproduccion->tiempolimite') }}"
						              	{!! $contpR>0?"readonly=true":"" !!}>
									</div>
										<div class="col">
										<label class="col-form-label title-tipo">Tiempo Holgura de Cálculo: </label>
						              	<input 
						              	class="form-control" 
						              	id="tiempoholgura" 
						              	type="number" 
						              	min="0"
						              	max="999"
						              	name="tiempoholgura"
						              	placeholder="0"
						              	value="{{old('$parametrosReproduccion->tiempoholgura') }}"
						              	{!! $contpR>0?"readonly=true":"" !!}>
									</div>

							</div>
							<div class="row">
									<div class="card-footer clearfix">
										@if($contpR > 0)

				            			@else
							            <button type="submit" class="btn alert-success aling-boton">
							            <i class="fas fa-save"></i> Registrar</button>
							            @endif
							            <a href="{{ route('admin',$finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i>
										 Volver</a>
	          						</div>
							</div>
						</div>
					<div class="col-md-12 my-4">
								<table class="table table-striped title-tipo">
				                  <thead>
				                    <tr>
				                      <th style="width: 15%; text-align: center;"></th>
				                      <th colspan = "3" style="width: 15%; text-align: center; background-color: #eaeaea;">Duración de la Preñez (días)</th>
				                      <th colspan = "3" style="width: 15%; text-align: center;"></th>
				                    </tr>
				                    <tr>
				                      <th style="width: 15%; text-align: center;">Días Entre Celos</th>
				                      <th style="width: 15%; text-align: center; background-color: #eaeaea;">Tiempo Ini.</th>
				                      <th style="width: 15%; text-align: center; background-color: #eaeaea;">Tiempo Med.</th>
				                      <th style="width: 15%; text-align: center; background-color: #eaeaea;">Tiempo Fin.</th>
				                      <th style="width: 15%; text-align: center;">Tiempo Límite de cálculo (días)</th>
				                      <th style="width: 15%; text-align: center;">Tiempo Holgura de cálculo (días)</th>
				                      <th style="width: 20%; text-align: center;">Acción</th>
				                    </tr>
				                  </thead>
				                  <tbody>
				                  	@foreach($parametrosReproduccion as $item)
				                    <tr>
				                      <td style="text-align: center;">
				                      	{{ $item->diasentrecelo}}
				                      </td>
				                      <td style="text-align: center;">
				                        {{ $item->dapi}}
				                      </td>
				                       <td style="text-align: center;">
				                        {{ $item->tiempogestacion}}
				                      </td>
				                      <td style="text-align: center;">
				                        {{ $item->dapf}}
				                      </td>
				                      <td style="text-align: center;">
				                        {{ $item->tiempolimite}}
				                      </td>
				                       <td style="text-align: center;">
				                        {{ $item->tiempoholgura}}
				                      </td>
				                      <td style="text-align: center;">
				                      	<a href="{{route('parametros_reproduccion.editar', [$finca->id_finca, $item->id] ) }}" class="btn alert-success btn-sm">
							                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
							                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456l-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
							              <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z"/>
							              </svg> 
							            </a>
				                      </td>
				                    </tr>
				                  </tbody>
				                  @endforeach
				            	</table>
					</div>
					</div>
      				</form>
      			</div>
      			
      			<div class="tab-pane" role="tabpanel" id="seccion3">
      					<form action="{{ route('parametros_produccion_leche.crear', $finca->id_finca) }}" method="POST" class="form-trans">
	     				@csrf	
        				<div class="col-md-12 my-2"> <!-- Col1 -->
        				@if(session('msj'))
				          <div class="alert alert-success alert-dismissible fade show" role="alert">
				              <strong>¡Felicidades!</strong> {{ session('msj') }}
				            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
				                <span aria-hidden="true">&times;</span>
				            </button>
				          </div>
				        @endif
							<div class="row">
								<div class="col">
									<label class="col-form-label title-tipo" title="Tiempo de Secado">Secado (Días) </label>
									<input 
					              	class="form-control" 
					              	id="diassecado" 
					              	type="number" 
					              	min="0"
					              	max="999"
					              	placeholder="0"
					              	name="diassecado"
					              	value="{{old('$parametrosProduccion->diassecado') }}"
					              	{!! $contpP>0?"readonly=true":"" !!}>
								</div>
								<div class="col">
									<label class="col-form-label title-tipo" title="Lactancia Estimada">Lact. Estimada (Días) </label>
					              	<input 
					              	class="form-control" 
					              	id="diaslactanciaestimada" 
					              	type="number" 
					              	min="0"
					              	max="999"
					              	name="diaslactanciaestimada"
					              	placeholder="0"
					              	value="{{old('$parametrosProduccion->diaslactanciaestimada') }}"
					              	{!! $contpP>0?"readonly=true":"" !!}>
								</div>
								<div class="col">
									<label class="col-form-label title-tipo" title="Tiempo de Producción">Tiemp. Producción (Días) </label>
					              	<input 
					              	class="form-control" 
					              	id="diasproducionalmes" 
					              	type="number" 
					              	min="0"
					              	max="999"
					              	placeholder="0" 
					              	name="diasproducionalmes"
					              	value="{{old('$parametrosProduccion->diasproducionalmes ') }}"
					              	{!! $contpP>0?"readonly=true":"" !!}>	
								</div>
							</div>
							<div class="row my-2">
								<div class="col">
									<label class="col-form-label title-tipo" title="Lactancia Ajustada">Lact. Ajustada (Días)  </label>
					              	<input 
					              	class="form-control" 
					              	id="lactanciaajustada" 
					              	type="number" 
					              	min="0"
					              	max="999"
					              	placeholder="0" 
					              	name="lactanciaajustada"
					              	value="{{old('$parametrosProduccion->lactanciaajustada ') }}"
					              	{!! $contpP>0?"readonly=true":"" !!}>	
								</div>
								<div class="col">
									<label class="col-form-label title-tipo" title="Litros Promedio por Día">Umbral Mediana Prod (L)</label>
					              	<input 
					              	class="form-control" 
					              	id="litrospromedioaldia" 
					              	type="number" 
					              	min="0"
					              	max="999"
					              	placeholder="0" 
					              	name="litrospromedioaldia"
					              	value="{{old('$parametrosProduccion->	litrospromedioaldia ') }}"
					              	{!! $contpP>0?"readonly=true":"" !!}>
								</div>
								<div class="col">
									<label class="col-form-label title-tipo" title="Producción Ideal">Umbral Alta Producción (L) </label>
					              	<input 
					              	class="form-control" 
					              	id="produccionideal" 
					              	type="number" 
					              	min="0"
					              	max="999"
					              	placeholder="0" 
					              	name="produccionideal"
					              	value="{{old('$parametrosProduccion->produccionideal') }}"{!! $contpP>0?"readonly=true":"" !!}>
								</div>
							</div>
							<div class="row my-2">
								<div class="col">
									<label class="col-form-label title-tipo" title="Tiempo para Registro de Servicio">Tiempo Reg. de Servicio (Días)</label>
					              	<input 
					              	class="form-control" 
					              	id="t_servicio" 
					              	type="number" 
					              	min="0"
					              	max="999"
					              	placeholder="0" 
					              	name="t_servicio"
					              	value="{{old('$parametrosProduccion->t_servicio') }}"
					              	{!! $contpP>0?"readonly=true":"" !!}>
								</div>

								<div class="col">
									<label class="col-form-label title-tipo" title="Tiempo para Registro de Preñez">Tiempo para Reg. de Preñez (Días)  </label>
					              	<input 
					              	class="form-control" 
					              	id="t_regprenez" 
					              	type="number" 
					              	min="0"
					              	max="999"
					              	placeholder="0" 
					              	name="t_regprenez"
					              	value="{{old('$parametrosProduccion->t_regprenez ') }}"
					              	{!! $contpP>0?"readonly=true":"" !!}>	
								</div>
								
								<div class="col">
									<label class="col-form-label title-tipo" title="Tiempo para Descanso">Tiempo para Descanso (Días) </label>
					              	<input 
					              	class="form-control" 
					              	id="t_descanso" 
					              	type="number" 
					              	min="0"
					              	max="999"
					              	placeholder="0" 
					              	name="t_descanso"
					              	value="{{old('$parametrosProduccion->t_descanso') }}"{!! $contpP>0?"readonly=true":"" !!}>
								</div>
							</div>

							<div class="row">
								<div class="card-footer clearfix">
									@if($contpP > 0)

				            		@else
						            <button type="submit" class="btn alert-success aling-boton">
						            <i class="fas fa-save"></i> Registrar</button>
						            @endif
						            <a href="{{ route('admin',$finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
          						</div>
							</div>
						</div>
						<div class="col-md-12 my-4">
							<table class="table table-striped title-tipo">
			                  <thead>
			                    <tr>
			                      <th style="width: 15%; text-align: center;">Días a Ser Secado</th>
			                      <th style="width: 15%; text-align: center;">Lactancia Estimada (Días)</th>
			                      <th style="width: 15%; text-align: center;">Producción al Mes (Días)</th>
			                      <th style="width: 15%; text-align: center;">Lactancia Ajustada (Días)</th>
			                      <th style="width: 15%; text-align: center;">Umbral Mediana Prod (L)</th>
			                      <th style="width: 15%; text-align: center;">Umbral Alta Prod (L)</th>
			                      <th style="width: 15%; text-align: center;">Reg. Servicio (Días)</th>
			                      <th style="width: 15%; text-align: center;">Preñez (Días)</th>
			                      <th style="width: 15%; text-align: center;">Descanso (Días)</th>
			                      <th style="width: 20%; text-align: center;">Acción</th>
			                    </tr>
			                  </thead>
			                  <tbody>
			                  	@foreach($parametrosProduccion as $item)
			                    <tr>
			                      <td style="text-align: center;">
			                      	{{ $item->diassecado }}
			                      </td>
			                      <td style="text-align: center;">
			                        {{ $item->diaslactanciaestimada }}
			                      </td>
			                      <td style="text-align: center;">
			                      	{{ $item->diasproducionalmes }}
			                      </td>
			                      <td style="text-align: center;">
			                      	{{ $item->lactanciaajustada }}
			                      </td>
			                      <td style="text-align: center;">
			                      	{{ $item->litrospromedioaldia }}
			                      </td>
			                      <td style="text-align: center;">
			                      	{{ $item->produccionideal  }}
			                      </td>

			                      <td style="text-align: center;">
			                      	{{ $item->t_servicio }}
			                      </td>
			                      <td style="text-align: center;">
			                      	{{ $item->t_regprenez }}
			                      </td>
			                      <td style="text-align: center;">
			                      	{{ $item->t_descanso  }}
			                      </td>

			                      <td style="text-align: center;">
			                      	<a href="{{route('parametros_produccion_leche.editar', [$finca->id_finca, $item->id] ) }}" class="btn alert-success btn-sm">
						                <i class="fas fa-edit"></i>
						            </a> 
			                      </td>
			                    </tr>
			                  </tbody>
			                  @endforeach()
			            	</table>
						</div>
      					</form>
      				</div>
    			</div>
    		</div>
  		</div>
	</div>
</div><!-- /.container-->	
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
    $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
       $(".alert-dismissible").alert('close');
});
    </script>
   {!! Html::script('js/jquery-3.5.1.min.js')!!}
  	{!! Html::script('js/dropdown.js')!!}
  	{!! Html::script('js/sweetalert2.js')!!}	

   @if(session('mensaje')=='ok')
	  	<script>
	  		Swal.fire({
				title: '¡Eliminado!',
				text:  'Registro Eliminado Satisfacoriamente',
				icon:  'success'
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
  

@stop
