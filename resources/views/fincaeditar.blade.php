@extends('layouts.master')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row">
		<div class="col-md-12" style="margin-top: 11%;  margin-bottom: 4%;"> <!-- Col1 -->
			<div class="card">
              	<div class="card-header">
                	<h3 class="card-title title-header">Editar Registro de Finca</h3>
              	</div>
              	<form action="{{ route('fincas.update', $fincas->id_finca) }}" method="POST"  enctype="multipart/form-data">
				@method('PUT')
				@csrf
              	@if(session('msj'))
	 			<div class="alert alert-success alert-dismissible fade show" role="alert">
			  		<strong>¡Felicidades!</strong> {{ session('msj') }}
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
							<span aria-hidden="true">&times;</span>
					</button>
				</div>
	 			@endif
	 			@error('nombre')
					<div class="alert alert-warning alert-dismissible fade show" role="alert">
					  <strong>Atención!</strong> El nombre de la Finca es obligatorio o ya existe.
					  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
					    <span aria-hidden="true">&times;</span>
					  </button>
					</div>
				@enderror
				@error('unidadprod')
					<div class="alert alert-warning alert-dismissible fade show" role="alert">
					  <strong>Atención!</strong> El campo Unidad de Prodrucción es obligatorio.
					  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
					    <span aria-hidden="true">&times;</span>
					  </button>
					</div>
				@enderror
                <!-- /.card-header -->
              	<div class="card-body">
              		<div class="form-registro">
						<div class="row">
							<div class="col">
								<label class=" col-form-label title-filed">Nombre de la Finca</label>
								<input class="form-control" id="nombrefinca" type="text" name="nombre" placeholder="Ingrese nombre de la Finca" 
								value="{{ $fincas->nombre }}">
							</div>
						</div>
						<fieldset class="block-fieldset my-2">
							<div class="row">
								<label class="title-filed my-2">Propósito de Finca (Seleccione todos los que aplique)</label>
								
								@foreach($proposito as $item)
									<div class="col-2">
										<div class="form-check">
											<input class="form-check-input flexCheckDefault mi-check" type="checkbox" value="{{$item->id}}" id="flexCheckDefault_{{$item->id}}" name="proposito[]" 
											@if( is_array(old('idproposito')) && in_array("$item->id", old('idproposito')) )
											checked
											@elseif( is_array($finca_proposito) && in_array("$item->id", $finca_proposito) )
											checked
											@endif
											>
											<label class="form-check-label" for="flexCheckDefault">
											{{$item->nombre}}
											</label>
										</div>
									</div>
								@endforeach
							</div>
						</fieldset>
					
						<div class="row">
							<div class="col">
								<label class="col-form-label oculto ">slug</label>
								<input class="form-control oculto" id="slug" type="text" name="slug" placeholder="slug" value="{{ old('slug') }}">
							</div>
						</div>
						<div class="row">
							<div class="col my-2">
								<label class="col-form-label title-filed">Unidad de Producción</label>    
								<select class="form-select" aria-label="Default select example" name="unidadprod">
								@foreach($fincas->sgespecies as $valor)
									<option value="{{$valor->id}}" selected>{{$valor->nombre}} ({{$valor->nomenclatura}})</option>
						      	@endforeach

								
								@foreach($especie as $tipo)
									<option value="{{$tipo->id}}">{{ $tipo->nombre}} ({{$tipo->nomenclatura}})</option>
								@endforeach
								</select>  
							</div>
						</div>
						<div class="row">
							<div class="col my-4">
								<label class = " col-form-label title-filed">Subir logo</label>
								<input class="form-control" id="file" type="file" name="file" placeholder="Seleccione el logo de la finca" accept="image/*">

							</div>
						</div> 	
					</div>
              	</div>
          		<!-- /.card-body -->
          		<div class="card-footer clearfix">
          			<button type="submit" class="btn alert-success aling-boton">
						<i class="far fa-save"></i> Guardar</button>
						<a href="{{ route('fincas.crear') }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> volver</a>  
				</form>
          		</div>
	        </div>
		</div>
		<div class="col-md-12" style="margin-bottom: 4%;">
			<div class="card">
              	<div class="card-header">
                	<h3 class="card-title title-header">Listado de Fincas</h3>
              	</div>
              	<!-- /.card-header -->
              	<div class="card-body">
	              	<table class="table table-especie">
			  			<thead>
						   <tr>
						      <th scope="col">ID</th>
						      <th scope="col">NOMBRE FINCA</th>
						      <th scope="col">UNIDAD DE PRODUCCIÓN</th>
							  <th scope="col">PROPÓSITO</th>
						    </tr>
			  			</thead>
			  			<tbody>
				    		<tr>
						      <th scope="row">
						      	{{ $fincas->id_finca }}
						      </th>
						      <td>
						      	{{ $fincas->nombre }}
						      </td>
						      <td>
								@foreach($fincas->sgespecies as $valor)
 									{{$valor->nombre}} ({{$valor->nomenclatura}})
						      	@endforeach
						      </td>
							  <td>
						      	<div class="tags-container">
										@foreach($fincas->proposito as $vlr)
											<span class="tag tag-genetica">{{$vlr->nombre}}</span>
										@endforeach
									</div>
						      </td>

						    </tr>
		  				</tbody>
					</table>			
	            </div>
	              <!-- /.card-body -->
	              <div class="card-footer clearfix">
	              
	              </div>
	        </div> <!--Col2 -->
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
