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
			        <a class="nav-link active" href="#seccion2" arial-controls="seccion2" arial-controls="" data-toggle="tab" role="tab">Reproducción</a>
			      </li>
			    </ul>
    			<div class="tab-content">				
     				<div class="tab-pane active" role="tabpanel" id="seccion2">
	     				<form action="{{ route('parametros_reproduccion.update', [$finca->id_finca, $parametrosReproduccion->id]) }}" method="POST" class="form-trans">
	     				@method('PUT')	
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
					              	value="{{ $parametrosReproduccion->diasentrecelo }}"
					              >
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
					              	value="{{$parametrosReproduccion->dapi}}">
								</div>

								<div class="col">
									<label class="col-form-label title-tipo">Tiempo de Gestación Med: </label>
					              	<input 
					              	class="form-control" 
					              	id="tiempogestacion" 
					              	type="number" 
					              	min="0"
					              	max="999"
					              	name="tiempogestacion"
					              	placeholder="0"
					              	value="{{ $parametrosReproduccion->tiempogestacion }}"
					              	>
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
					              	value="{{$parametrosReproduccion->dapf}}">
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
					              	value="{{ $parametrosReproduccion->tiempolimite }}"
					              	>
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
					              	value="{{ $parametrosReproduccion->tiempoholgura }}"
					              	>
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
				                      <th style="width: 15%; text-align: center;"></th>
				                      <th colspan = "3" style="width: 15%; text-align: center; background-color: #eaeaea;">Duración de la Preñez (días)</th>
				                      <th colspan = "3" style="width: 15%; text-align: center;"></th>
				                    </tr>
				                    <tr>
				                      <th style="width: 15%; text-align: center;">Días Entre Celos</th>
				                       <th style="width: 15%; text-align: center; background-color: #eaeaea;">Tiempo Ini.</th>
				                      <th style="width: 15%; text-align: center; background-color: #eaeaea;">Tiempo Med.</th>
				                      <th style="width: 15%; text-align: center; background-color: #eaeaea;">Tiempo Fin.</th>
				                      <th style="width: 15%; text-align: center;">Tiempo límite de Cálculo (días)</th>
				                      <th style="width: 15%; text-align: center;">Tiempo Holgura de Cálculo (días)</th>
				                    </tr>
				                  </thead>
				                  <tbody>
				                    <tr>
				                      <td style="text-align: center;">
				                      	{{ $parametrosReproduccion->diasentrecelo}}
				                      </td>
				                       <td style="text-align: center;">
				                        {{ $parametrosReproduccion->dapi}}
				                      </td>
				                      <td style="text-align: center;">
				                        {{ $parametrosReproduccion->tiempogestacion}}
				                      </td>
				                       <td style="text-align: center;">
				                        {{ $parametrosReproduccion->dapf}}
				                      </td>
				                      <td style="text-align: center;">
				                        {{ $parametrosReproduccion->tiempolimite}}
				                      </td>
				                      <td style="text-align: center;">
				                        {{ $parametrosReproduccion->tiempoholgura}}
				                      </td>
				                    </tr>
				                  </tbody>
				            	</table>
							</div>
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
