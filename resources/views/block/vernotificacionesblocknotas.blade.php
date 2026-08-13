@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row">
		<div class="col my-3">
			<a href="{{route('admin',$finca->id_finca)}}" class="btn btn-default" title="Volver al Escritorio"><i class="fas fa-solid fa-arrow-left text-primary"></i></a>
		</div>
	</div>
	<div class="row">
		<div class="col-6 mb-2 my-2">
  			<div class="alert alert-secondary" role="alert">
  				LISTA DE NOTIFICACIONES
				</div>
		</div>
	</div>
	<div class="row">
		<div class="col-6">

			@if(auth()->user())
				@foreach($titleBlock  as $nota)
					
					@forelse ($notiBlock as $notificacion)
					
						@if($nota->id == $notificacion->data['id_blocknotas'])
						<div class="alert alert-primary" role="alert">
							<p>Notificación: {{$nota->titulo}}</p>
							<p>Descripción:  {{$notificacion->data['contenido']}}</p>
							<p>{{$notificacion->created_at->diffForHumans()}}</p>
							<button type="button" class="btn btn-outline-dark mark-as-read" data-id="{{$notificacion->id}}"><i class="fas fa-solid fa-check"></i> Marcar como Leído</button>
						</div>
						@endif
					@empty
						<div class="alert alert-primary" role="alert">
							No hay notificaciones pendientes por leer
						</div>
					@endforelse
					@if($loop->last)
							<a href="#" id="mark-all" class="btn btn-outline-secondary mb-2">Marcar todos como leídos</a> 
					@endif
				@endforeach
			@endif
			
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
	<!-- JavaScript Bundle with Popper -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>

	<!-- Script para los mensajes cuando se va a eliminar--> 
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 

  <script type="text/javascript">
	  $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
	      $(".alert-dismissible").alert('close');
		});
  </script>
    
  {!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!} 
	{!! Html::script('js/jquery-3.5.1.min.js')!!}
  {!! Html::script('js/metodos.js') !!}
  {!! Html::script('js/sweetalert2.js') !!} 


@if(session('msj')=='success')
	<script>
	  Swal.fire({
		  title: '¡Notificaciones!',
		  text:  'Registro actualizado',
		  icon:  'info',
		  allowOutsideClick: false
		})
	</script>
@endif
   
<!--Script para marcar las notificaciones como leidas -->
<script>

	function sendMarkRequest(id = null){
			
	   $.ajax({
        type:'POST',
        url: '{{route("markNotification")}}',
        data: {id, 
             _token: '{{csrf_token()}}'  
        },
        success:function(e){
          Swal.fire({
              text:'Registro marcado con Exito',
              icon: 'success',
              title:'¡Notificaciones!'
          }).then((e)=>{
              if(e.value){
                location.reload(true);
              }
          })
        }

    });
	} 

$(function(){

	$('.mark-as-read').click(function(){
		let request = sendMarkRequest($(this).attr('data-id'));			
	});
	

	$('#mark-all').click(function(){
		let request = sendMarkRequest();
	});
			
});
</script>
 
@stop
