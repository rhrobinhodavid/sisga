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
          	<h3 class="card-title">{{$diario->title}}</h3>
        	</div>
	
	              	<div class="card-columns">
	              		@foreach($imagenes as $imagen)
	              		<div class="card my-2 mb-2 ">
	              			<img class="card-img-top" src="{{asset($imagen->url) }}">
	              			<!-- Button trigger modal -->
											<button type="button" class="btn btn-default my-2 open-AddImgDialog" data-bs-toggle="modal" data-bs-target="#exampleModal" title="Ver Imagen" data-imagen-url="{{asset($imagen->url)}}"><i class="fas fa fa-light fa-eye"></i>
											</button>

											{{--<a href="{{ route ('diario.editar', [$finca->id_finca, $imagen->id] ) }}" class="btn alert-success btn-sm"> <i class="fas fa-edit"></i></a>--}}

											<!-- Button trigger modal -->
											<button type="button" class="btn btn-default open-UpdateImgDialog" data-bs-toggle="modal" data-bs-target="#editimg" title="Editar Imagen" data-imagen-id="{{$imagen->id}}" data-imagen-diarioid="{{$imagen->diario_id}}">
											<i class="fas fa-edit"></i>											
											</button>

											<form action="{{ route ('img.eliminar', [$finca->id_finca, $imagen->id]) }}" class="d-inline form-delete" method="POST">
                        @method('DELETE')
                        @csrf
                          <button type="submit" class="btn btn-danger btn-sm">
                          <i class="fas far fa-trash"></i>
                          </button>
                       </form>

	              		</div>
	              		@endforeach
	              	</div>
	              	<!-- /.card-body -->
	              
	              	<div class="card-footer clearfix">
	              	
              			<a href="{{route('diario',$finca->id_finca)}}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
	              	</div>

	        </div>
		</div>
	</div>
</div>




<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        
        	<h1 class="modal-title fs-5" id="exampleModalLabel"></h1>
        	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      	
      </div>
      <div class="modal-body">
        <img id="my-image" src="" class="dimension">
      </div>
      <div class="modal-footer">
        <!--<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>-->
      </div>
    </div>
  </div>
</div>
<!--/.endModal -->

<!-- Modal -->
<div class="modal fade" id="editimg" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="editModalLabel">Editar imagen</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{route('update.img',$finca->id_finca)}}" method="POST" enctype="multipart/form-data"> 
      @csrf	
      <div class="modal-body">
      	<div class="row">
      		<div class="col">
      			<input type="text" name="idimagen" id="idimagen" class="oculto">
      			<input type="text" name="iddiario" id="iddiario" class="oculto">
      		</div>
      	</div>
        <div class="row">
    			<div class="col my-2">
    			<label>Subir imagen</label>
    			<input class="form-control" id="file" type="file" name="file" placeholder="Selecciona una o varias imágenes" accept="image/*" >
    			</div>
    		</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary">Guardar</button>
      </div>
      </form>

    </div>
  </div>
</div>



@stop

@section('css')
<!-- CSS only -->
	<!--<link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />-->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" type="text/css" />
	
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
   
  <link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
    
  <link rel="stylesheet" href="/css/admin_custom.css">

@stop

@section('js')

 	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.6.0/dist/umd/popper.min.js" integrity="sha384-KsvD1yqQ1/1+IA7gi3P0tyJcT3vR+NdBTt13hSJ2lnve8agRGXTTyNaBYmCR/Nwi" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.min.js" integrity="sha384-nsg8ua9HAw1y0W1btsyWgBklPnCUAFLuTMS2G72MMONqmOymq585AcH49TLBQObG" crossorigin="anonymous"></script>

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
  	{!! Html::script('js/dropzone.js')!!}		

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
			text:"Este cambio es irreversible",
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

<script>
  $(document).on("click", ".open-AddImgDialog", function () {
 		var imgsrc = $(this).attr('data-imagen-url');
 		$('#my-image').attr('src',imgsrc);
	});
</script>
<script>
  $(document).on("click", ".open-UpdateImgDialog", function () {
 		var imgid 		= $(this).attr('data-imagen-id');
 		var diarioid 	= $(this).attr('data-imagen-diarioid');

 		$('#idimagen').val(imgid);
 		$('#iddiario').val(diarioid);
	}); 
</script>

@stop
