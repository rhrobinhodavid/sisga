@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row">
		<div class="col-md-12 my-4"> <!-- Col1 -->
			<div class="card">
	              	<div class="card-header">
	                	<h3 class="card-title">Crear Diario</h3>
	              	</div>
	              	@if(session('msj'))
		 			<div class="alert alert-success alert-dismissible fade show" role="alert">
				  		<strong>¡Felicidades!</strong> {{ session('msj') }}
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
						</button>
					</div>
		 			@endif
		 			@error('title')
			            <div class="alert alert-warning alert-dismissible fade show" role="alert">
		                  	<strong>Atención!</strong> El campo Título es obligatorio.
		                    	<button type="button" class="close" data-dismiss="alert" aria-label="Close">
		                      		<span aria-hidden="true">&times;</span>
		                    	</button>
		                </div>
		            @enderror
		            @error('fecha_reg')
			            <div class="alert alert-warning alert-dismissible fade show" role="alert">
		                  	<strong>Atención!</strong> La Fecha de Creación es obligatorio.
		                    	<button type="button" class="close" data-dismiss="alert" aria-label="Close">
		                      		<span aria-hidden="true">&times;</span>
		                    	</button>
		                </div>
		            @enderror
		             @error('file')
			            <div class="alert alert-warning alert-dismissible fade show" role="alert">
		                  	<strong>Atención!</strong> El campo es requerido o el archivo no es de tipo imagen
		                    	<button type="button" class="close" data-dismiss="alert" aria-label="Close">
		                      		<span aria-hidden="true">&times;</span>
		                    	</button>
		                </div>
		            @enderror
	              	<!-- /.card-header -->
	              	<form action="{{ route ('diario.crear', $finca->id_finca) }}" method="POST" enctype="multipart/form-data">
	              	@csrf	
	              	<div class="card-body">
	              		<div class="row">
	              		<div class="col">
	              			<label>Título</label>
				                <input class="form-control" id="title" type="text" name="title" placeholder="Ingrese un Título" value="{{ old('title') }}">
	              		</div>
	              		<div class="col">
	              			<label>Fecha Creación:</label>
		                    <input class="form-control" id="fecha_reg" 
		                      	type="date" name="fecha_reg" value="{{ old('fecha_reg') }}"  min="1980-01-01" 
                    			max="{{$fechaHoy}}">
	              		</div>
	              		</div>
	              		<div class="row">
	              		<div class="col my-2">
	              			<label>Descripción</label>
				                <input class="form-control" id="descripcion" type="text" name="descripcion" placeholder="Ingrese una descripción" value="{{ old('descripcion') }}" maxlength="200">
	              		</div>
	              		</div>

	              		<div class="row">
	              		<div class="col my-2">
	              			<label>Subir imágenes</label>
	              			<input class="form-control" id="file" type="file" name="file[]" placeholder="Selecciona una o varias imágenes" accept="image/*" multiple>
	              		</div>
	              		</div>
	              	</div>
	              	<!-- /.card-body -->
	              	<div class="card-footer clearfix">
	              		<button type="submit" class="btn alert-success aling-boton">
              			<i class="fas fa-save"></i> Registrar</button>
              			<a href="{{route('diario',$finca->id_finca)}}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
	              	</div>
	              </form>
	        </div>
		</div>
	</div>
</div>
@stop

@section('css')
<!-- CSS only -->
	<!--<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />-->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" type="text/css" />
	
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">

    <link rel="stylesheet" href="/css/dropzone.min.css">

    <link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
    
    <link rel="stylesheet" href="/css/admin_custom.css">

@stop

@section('js')
	<!--<script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>-->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
    <script> console.log('Hi!'); </script>
    <script type="text/javascript">
    $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
       $(".alert-dismissible").alert('close');
});
    </script>
    {!! Html::script('js/jquery-3.5.1.min.js')!!}
  	{!! Html::script('js/dropdown.js')!!}
  	{!! Html::script('js/sweetalert2.js')!!}
  	{!! Html::script('js/dropzone.min.js')!!}		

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
    @if (session('imagen')=='cant')
	  	<script>
	  		Swal.fire({
				text:'El sistema solo permite la carga de cuatro imágenes',
				icon: 'info',
				title:'¡Carga de Imágenes!'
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
