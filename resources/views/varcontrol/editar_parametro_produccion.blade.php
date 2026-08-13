@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row my-2">
		<h3 class="title-header">Editar Parámetros de Control</h3>
  		<div class="col"> 
    		<div role="tabpanel">
			    <ul class="nav nav-tabs" role="tablist">
			      <li class="nav-item title-tipo" role="presentation">
			        <a class="nav-link active" href="#seccion3" arial-controls="seccion2" arial-controls="" data-toggle="tab" role="tab">Producción Lechera</a>
			      </li>
			    </ul>
    			<div class="tab-content">
      				<div class="tab-pane active" role="tabpanel" id="seccion3">
      					<form action="{{ route('parametros_produccion_leche.update',[ $finca->id_finca, $parametrosProduccion->id]) }}" method="POST" class="form-trans">
      					@method('PUT')	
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
									<label class="col-form-label title-tipo" title="Días para el Secado">Días a ser Secado: </label>
									<input 
					              	class="form-control" 
					              	id="diassecado" 
					              	type="number" 
					              	min="0"
					              	max="999"
					              	placeholder="0"
					              	name="diassecado"
					              	value="{{$parametrosProduccion->diassecado}}"
					              	>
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
					              	value="{{$parametrosProduccion->diaslactanciaestimada}}"
					              	>
								</div>
								<div class="col">
									<label class="col-form-label title-tipo" title="Días de Producción al Mes">Producción al Mes (Días) </label>
					              	<input 
					              	class="form-control" 
					              	id="diasproducionalmes" 
					              	type="number" 
					              	min="0"
					              	max="999"
					              	placeholder="0" 
					              	name="diasproducionalmes"
					              	value="{{$parametrosProduccion->diasproducionalmes}}"
					              	>	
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
					              	value="{{$parametrosProduccion->lactanciaajustada }}"
					              	>	
								</div>
								<div class="col">
									<label class="col-form-label title-tipo" title="Litros promedio por Días">Umbral Mediana Prod (L)</label>
					              	<input 
					              	class="form-control" 
					              	id="litrospromedioaldia" 
					              	type="number" 
					              	min="0"
					              	max="999"
					              	placeholder="0" 
					              	name="litrospromedioaldia"
					              	value="{{$parametrosProduccion->litrospromedioaldia}}"
					              	>
								</div>
								<div class="col">
									<label class="col-form-label title-tipo" title="Producción Ideal por Vientre">Umbral Alta Prod (L): </label>
					              	<input 
					              	class="form-control" 
					              	id="produccionideal" 
					              	type="number" 
					              	min="0"
					              	max="999"
					              	placeholder="0" 
					              	name="produccionideal"
					              	value="{{$parametrosProduccion->produccionideal}}">
								</div>
							</div>
							<div class="row my-2">
								<div class="col">
									<label class="col-form-label title-tipo" title="Tiempo para Registro de Servicio">Tiempo para Reg. de Servicio (Días)</label>
					              	<input 
					              	class="form-control" 
					              	id="t_servicio" 
					              	type="number" 
					              	min="0"
					              	max="999"
					              	placeholder="0" 
					              	name="t_servicio"
					              	value="{{$parametrosProduccion->t_servicio}}">
								</div>

								<div class="col">
									<label class="col-form-label title-tipo" title="Tiempo para Preñez">Tiempo para Reg. Preñez (Días)  </label>
					              	<input 
					              	class="form-control" 
					              	id="t_regprenez" 
					              	type="number" 
					              	min="0"
					              	max="999"
					              	placeholder="0" 
					              	name="t_regprenez"
					              	value="{{$parametrosProduccion->t_regprenez}}">	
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
					              	value="{{$parametrosProduccion->t_descanso}}">
								</div>
							</div>
							<div class="row">
								<div class="card-footer clearfix">
						            <button type="submit" class="btn alert-success aling-boton">
						            <i class="fas fa-save"></i> Guardar</button>
						            
						            <a href="{{route('parametros',$finca->id_finca)}}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
          						</div>
							</div>
						</div>
						<div class="col-md-12 my-4">
							<table class="table table-striped title-tipo">
			                  <thead>
			                    <tr>
			                      <th style="width: 15%; text-align: center;">Días a Ser Secado</th>
			                      <th style="width: 15%; text-align: center;">Días de Lactancia Estimada</th>
			                      <th style="width: 15%; text-align: center;">Días de Producción al Mes</th>
			                      <th style="width: 15%; text-align: center;">Lactancia Ajustada (Días)</th>
			                      <th style="width: 15%; text-align: center;">Umbral Mediana Prod (L)</th>
			                      <th style="width: 15%; text-align: center;">Umbral Alta Prod (L)</th>
			                      <th style="width: 15%; text-align: center;">Reg. Servicio (Días)</th>
			                      <th style="width: 15%; text-align: center;">Concepción Preñez (Días)</th>
			                      <th style="width: 15%; text-align: center;">Descanso (Días)</th>

			                    </tr>
			                  </thead>
			                  <tbody>
			                    <tr>
			                      <td style="text-align: center;">
			                      	{{ $parametrosProduccion->diassecado }}
			                      </td>
			                      <td style="text-align: center;">
			                        {{ $parametrosProduccion->diaslactanciaestimada }}
			                      </td>
			                      <td style="text-align: center;">
			                      	{{ $parametrosProduccion->diasproducionalmes }}
			                      </td>
			                      <td style="text-align: center;">
			                      	{{ $parametrosProduccion->lactanciaajustada }}
			                      </td>
			                      <td style="text-align: center;">
			                      	{{ $parametrosProduccion->litrospromedioaldia }}
			                      </td>
			                      <td style="text-align: center;">
			                      	{{ $parametrosProduccion->produccionideal  }}
			                      </td>
			                      <td style="text-align: center;">
			                      	{{ $parametrosProduccion->t_servicio }}
			                      </td>
			                      <td style="text-align: center;">
			                      	{{ $parametrosProduccion->t_regprenez }}
			                      </td>
			                      <td style="text-align: center;">
			                      	{{ $parametrosProduccion->t_descanso  }}
			                      </td>

			                    </tr>
			                  </tbody>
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
