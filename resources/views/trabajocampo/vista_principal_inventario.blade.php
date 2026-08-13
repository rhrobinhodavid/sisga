@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row my-2">
		<div class="col min-cards">
			<!-- Button trigger modal -->
			<button type="button" class="btn btn-primary btn-sm float-right mr-2" title="Crear Trabajo de Campo" alt="Crear Trabajo de Campo" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="fas fa-plus"></i>
			</button>
			{{-- <!--
			<a href="{{route('vistacomparar',$finca->id_finca)}}" class="btn alert-success btn-sm float-right mr-2">
		    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-right" viewBox="0 0 16 16">
		    <path fill-rule="evenodd" d="M1 11.5a.5.5 0 0 0 .5.5h11.793l-3.147 3.146a.5.5 0 0 0 .708.708l4-4a.5.5 0 0 0 0-.708l-4-4a.5.5 0 0 0-.708.708L13.293 11H1.5a.5.5 0 0 0-.5.5zm14-7a.5.5 0 0 1-.5.5H2.707l3.147 3.146a.5.5 0 1 1-.708.708l-4-4a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 4H14.5a.5.5 0 0 1 .5.5z"/>
		    </svg></a>--> --}}
		</div>
	</div>
	<div class="row">
		<div class="col-md-12"> <!-- Col1 -->
			<div class="card">
	              	<div class="card-header">
	                	<h3 class="card-title title-header">Lista de Trabajo de Campo</h3>
	               	<form method="GET" action="{{route('inventario', $finca->id_finca) }}" role="search">
	               	 	<div class="card-tools search-table">
	                    <div class="input-group input-group-sm" style="width: 250px;">
	                      <input type="text" name="tc" id="tc" class="form-control float-right" placeholder="Buscar Trabajo de Campo...">
	                        <div class="input-group-append">
	                          <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
	                        </div>
	                    </div>
	                	</div>
	            	</form>
	              	</div>
	              	@if(session('msj'))
		 			<div class="alert alert-success alert-dismissible fade show" role="alert">
				  		<strong>¡Felicidades!</strong> {{ session('msj') }}
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
						</button>
					</div>
		 			@endif
	              <!-- /.card-header -->
	              <div class="card-body">
	              	<table class="table table-hover text-nowrap">
	                  	<thead>
		                    <tr>
		                      <th>Nombre</th>
		                      <th style="text-align: center;">F. Inicio</th>
		                      <th style="text-align: center;">F. Final</th>
		                      <th style="text-align:center;">Tipo</th>
		                      <th style="text-align: center;">Acción</th>
		                    </tr>
	                  	</thead>
		                  	<tbody>
		                  	@foreach($trabajoCampo as $item)
			                    <tr> 	
			                      	<td>
				                       	<a href="{{route('tc.detalle',[$finca->id_finca, $item->id])}}">
				                      		{{ $item->nombre }}
				                        </a>
			                     	</td>
			                      	<td style="text-align:center;">
			                      		@if(!is_null($item->fi))
			                      		{{\Carbon\Carbon::parse($item->fi)->format('d-m-Y')}}
			                      		@endif
			                      	</td>
			                      	<td style="text-align:center;">
			                      		@if(!is_null($item->ff))
			                      		{{\Carbon\Carbon::parse($item->ff)->format('d-m-Y')}}
			                      		@endif
			                      	</td>
			                      	<td style="text-align:center;">
			                      		{!!$item->tipo==0? "Apertura":"Cierre"!!}
			                      	</td>

		                      	  <td style="width: 20%; text-align: center;">
		                      	  	<button type="button" class="btn alert-success btn-sm modalsal" id="{{$item->id}}" title="Editar Registro" alt="Editar Registro" data-bs-toggle="modal" data-bs-target="#editarModal" data-item-id ="{{$item->id}}" data-item-nombre="{{$item->nombre}}" data-item-fi="{{$item->fi}}" data-item-ff="{{$item->ff}}" data-item-tipo="{{$item->tipo}}" data-item-nota="{{$item->nota}}" data-item-obs_lote="{{$item->obs_lote}}" data-item-obs_general="{{$item->obs_general}}"><i class="fas fa-edit"></i>
                        				</button>

											      		<form action="{{ route('tc.eliminar', [$finca->id_finca, $item->id]) }}" class="d-inline form-delete" method="POST">
													    	@method('DELETE')
													    	@csrf
														    	<button type="submit" class="btn btn-danger btn-sm" title="Eliminar Registro"><i class="fas fa-regular fa-trash"></i> </button>
																</form>
																
					       							</td>
					      		</tr>
		                    @endforeach()
		                  	</tbody>
                	</table>
	              </div>
	              <!-- /.card-body -->
	              <div class="card-footer clearfix title-header">
	              	{{ $trabajoCampo->links() }}
	              </div>
	        </div>
		</div>
	</div>

<!-- Aquí comienza el modal -->
<div class="modal fade" id="exampleModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Registro Trabajo de Campo</h5>
        @if(session('msj'))
		 	<div class="alert alert-success alert-dismissible fade show" role="alert">
		  		<strong>¡Felicidades!</strong> {{ session('msj') }}
				<button type="button" class="close" data-dismiss="alert" aria-label="Close">
						<span aria-hidden="true">&times;</span>
				</button>
			</div>
		@endif
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      	<div class="modal-body">
	        <form action="{{route('tc.crear',$finca->id_finca)}}" method="POST" class = "form-trans">
			 @csrf
			 @error('nombre')
	        	<div class="alert alert-warning alert-dismissible fade show" role="alert">
		            <span>
		              <strong>Atención! </strong>El Campo nombre es obligatorio o <strong>Ya existe.</strong>
		            </span>
		        	<button type="button" class="close" data-dismiss="alert" aria-label="Close">
		          		<span aria-hidden="true">&times;</span>
		        	</button>
				</div>
			@enderror
			@error('fi')
	        	<div class="alert alert-warning alert-dismissible fade show" role="alert">
		            <span>
		              <strong>Atención! </strong>El Campo Fecha Inicio es obligatorio o <strong>Ya existe.</strong>
		            </span>
		        	<button type="button" class="close" data-dismiss="alert" aria-label="Close">
		          		<span aria-hidden="true">&times;</span>
		        	</button>
				</div>
			@enderror
			@error('ff')
	        	<div class="alert alert-warning alert-dismissible fade show" role="alert">
		            <span>
		              <strong>Atención! </strong>El Campo Fecha Final es obligatorio o <strong>Ya existe.</strong>
		            </span>
		        	<button type="button" class="close" data-dismiss="alert" aria-label="Close">
		          		<span aria-hidden="true">&times;</span>
		        	</button>
				</div>
			@enderror
	        <div class="mb-3">
	          	<div class="row">
		          	<div class="col">
		          		<div class="form-group">
			            	<label class="col-form-label title-filed">Nombre:</label>
				                <input class="form-control" id="nombre" type="text" name="nombre" placeholder="Ingrese Nombre del Trabajo de Campo" data-role="tagsinput" value="{{ old('nombre') }}">	
	         			</div>
		          	</div>	
	          	</div>
	          	<div class="row">
	          		<div class="col">
	          			<div class="form-group">
				        	<label class="col-form-label">Tipo:</label>
				          
				            <input type="radio" aria-label="Radio button for following text input" name="tipo"
				            id="tipo1" value="0" checked>
				            <label class="checkbox-inline title-field"  for="campo1">Apertura</label>

				            <input 
				            type="radio" aria-label="Radio button for following text input" name="tipo"
				            id="tipo2" value="1">
				            <label class="checkbox-inline title-field"  for="campo2">Cierre</label>
				          </div>  
				      	</div>
	          	</div>
	          	<div class="row">
	          		<div class="col">
		          		<label class="col-form-label form-group title-field">F. Inicio.</label>
						    <div class="input-group mb-3 form-group">
							  	<input type="date" id="fi"name="fi"   class="form-control" aria-label="fi" aria-describedby="basic-addon2"value="{{old('fi')}}">
							</div>	
	          		</div>
	          		<div class="col">
	          			<label class="col-form-label form-group title-field">F. Final.</label>
						    <div class="input-group mb-3 form-group">
							  	<input  type="date" id="ff" name="ff"  class="form-control"  aria-label="ff" aria-describedby="basic-addon2" value="{{old('ff')}}">
							</div>		
	          		</div>
	          	</div>

	          	<div class="row">
	          		<div class="col">
	          			<label class="col-form-label form-group title-field">Nota Trabajo Campo</label>
						    		<div class="input-group mb-3 form-group">
							  			<input  type="text" id="nota" name="nota" class="form-control"  aria-label="nota" aria-describedby="basic-addon2" value="{{old('nota')}}">
										</div>		
	          		</div>
	          	</div>
	          	<div class="row">
	          		<div class="col">
	          			<label class="col-form-label form-group title-field">Observación Lote</label>
						    		<div class="input-group mb-3 form-group">
							  			<input  type="text" id="obs_lote" name="obs_lote" class="form-control"  aria-label="obs_lote" aria-describedby="basic-addon2" value="{{old('obs_lote')}}">
										</div>		
	          		</div>
	          	</div>
	          	<div class="row">
	          		<div class="col">
	          			<label class="col-form-label form-group title-field">Observación General</label>
						    		<div class="input-group mb-3 form-group">
							  			<input  type="text" id="obs_general" name="obs_general" class="form-control"  aria-label="obs_general" aria-describedby="basic-addon2" value="{{old('obs_general')}}">
										</div>		
	          		</div>
	          	</div>
        	</div>
      	</div>
      <div class="modal-footer">
        <button type="button" class="btn bg-light" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-success">Guardar</button>
    		</form>
      </div>
    </div>
  </div>
</div>

<!-- Aqui termina el modal-->

<!-- Aquí comienza el modal -->
<div class="modal fade" id="editarModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog">
    
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Editar Registro Trabajo de Campo</h5>
        @if(session('msj'))
			 	<div class="alert alert-success alert-dismissible fade show" role="alert">
			  		<strong>¡Felicidades!</strong> {{ session('msj') }}
					<button type="button" class="close" data-dismiss="alert" aria-label="Close">
							<span aria-hidden="true">&times;</span>
					</button>
				</div>
				@endif
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
	        <form action="{{route('tc.editar',$finca->id_finca)}}" method="POST" class = "form-trans">
					 	@csrf
					 	@error('nombre')
		        	<div class="alert alert-warning alert-dismissible fade show" role="alert">
			            <span>
			              <strong>Atención! </strong>El Campo nombre es obligatorio o <strong>Ya existe.</strong>
			            </span>
			        	<button type="button" class="close" data-dismiss="alert" aria-label="Close">
			          		<span aria-hidden="true">&times;</span>
			        	</button>
							</div>
						@enderror
						@error('fi')
				        	<div class="alert alert-warning alert-dismissible fade show" role="alert">
					            <span>
					              <strong>Atención! </strong>El Campo Fecha Inicio es obligatorio o <strong>Ya existe.</strong>
					            </span>
					        	<button type="button" class="close" data-dismiss="alert" aria-label="Close">
					          		<span aria-hidden="true">&times;</span>
					        	</button>
							</div>
						@enderror
						@error('ff')
				        	<div class="alert alert-warning alert-dismissible fade show" role="alert">
					            <span>
					              <strong>Atención! </strong>El Campo Fecha Final es obligatorio o <strong>Ya existe.</strong>
					            </span>
					        	<button type="button" class="close" data-dismiss="alert" aria-label="Close">
					          		<span aria-hidden="true">&times;</span>
					        	</button>
							</div>
						@enderror
	        <div class="mb-3">
	          	<div class="row">
		          	<div class="col">
		          		<div class="form-group">
			            	<label class="col-form-label title-filed">Nombre:</label>
				                <input class="form-control" id="nombre_m" type="text" name="nombre_m" placeholder="Ingrese Nombre del Trabajo de Campo" data-role="tagsinput" value="{{ old('nombre') }}">	
	         				</div>
		          	</div>	
		          	<div class="col oculto">
		          		<div class="form-group">
			            	<label class="col-form-label title-filed">id:</label>
				                <input class="form-control" id="id_m" type="text" name="id_m" placeholder="id Trabajo de Campo" data-role="tagsinput" value="{{ old('id') }}">	
	         				</div>
		          	</div>	
	          	</div>
	          	
	          	<div class="row">
	          		<div class="col">
	          			<div class="form-group">
				        	<label class="col-form-label title-filed">Tipo:</label>
				          
				            <input type="radio" aria-label="Radio button for following text input" name="tipo_m"
				            id="tipo_m1" value="0">
				            <label class="checkbox-inline title-field"  for="campo1">Apertura</label>

				            <input 
				            type="radio" aria-label="Radio button for following text input" name="tipo_m"
				            id="tipo_m2" value="1">
				            <label class="checkbox-inline title-field"  for="campo2">Cierre</label>
				          </div>  
				      	</div>
	          	</div>

	          	<div class="row">
	          		<div class="col">
		          		<label class="col-form-label form-group title-field">F. Inicio.</label>
							    <div class="input-group mb-3 form-group">
								  	<input 
								  	type="date" id="fi_m"name="fi_m"  class="form-control" aria-label="fi" aria-describedby="basic-addon2"value="{{old('fi')}}">
									</div>	
	          		</div>
	          		<div class="col">
	          			<label class="col-form-label form-group title-field">F. Final.</label>
								   <div class="input-group mb-3 form-group">
									  	<input  type="date" id="ff_m" name="ff_m"  class="form-control"  aria-label="ff" aria-describedby="basic-addon2" value="{{old('ff')}}">
									</div>		
	          		</div>
	          	</div>

	          	<div class="row">
	          		<div class="col">
	          			<label class="col-form-label form-group title-field">Nota</label>
						    		<div class="input-group mb-3 form-group">
							  			<input  type="text" id="nota_m" name="nota_m" class="form-control"  aria-label="nota" aria-describedby="basic-addon2" value="{{old('nota')}}">
										</div>		
	          		</div>
	          	</div>

	          	<div class="row">
	          		<div class="col">
	          			<label class="col-form-label form-group title-field">Observación Lote</label>
						    		<div class="input-group mb-3 form-group">
							  			<input  type="text" id="obs_lote_m" name="obs_lote_m" class="form-control"  aria-label="obs_lote" aria-describedby="basic-addon2" value="{{old('obs_lote')}}">
										</div>		
	          		</div>
	          	</div>

	          	<div class="row">
	          		<div class="col">
	          			<label class="col-form-label form-group title-field">Observación General</label>
						    		<div class="input-group mb-3 form-group">
							  			<input  type="text" id="obs_general_m" name="obs_general_m" class="form-control"  aria-label="obs_general" aria-describedby="basic-addon2" value="{{old('obs_general')}}">
										</div>		
	          		</div>
	          	</div>

	        </div>
	    </div>
        	
      <div class="modal-footer">
        <button type="button" class="btn bg-light" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-success">Guardar</button>
    		</form>
      </div>

    </div>
  </div>
</div>

<!-- Aqui termina el modal-->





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
    <script> console.log('Hi!'); </script>
    
    {!! Html::script('js/jquery-3.5.1.min.js')!!}
    {!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}
  	{!! Html::script('js/dropdown.js')!!}
  	{!! Html::script('js/sweetalert2.js')!!}	

    <script type="text/javascript">
    $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
       $(".alert-dismissible").alert('close');
	});
    </script>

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

    <script>
    
    $('.form-trans').submit(function(e){
  
      var fecini = new Date(document.getElementById('fi').value);    
      var fecfin = new Date(document.getElementById('ff').value);
      
      if (fecini > fecfin) {
        e.preventDefault();
        Swal.fire({
        text:'La Fecha "Final" no puede ser anterior a la fecha "Inicial" del ciclo',
        icon: 'error',
        title:'¡Rango de Fecha No valido!'
        })
      }
    }); 
	</script>  

  <script>
		var myModal = new bootstrap.Modal(document.getElementById('myModal'), options)
	</script>

<script>

  //Agregamos los datos al modal para editar los datos
  $(document).on("click", ".modalsal" ,function () {
      //Variables desde el foreach
      var id   			= $(this).attr('data-item-id');      
      var nombre  	= $(this).attr('data-item-nombre');
      var fi   			= $(this).attr('data-item-fi');
      var ff 				= $(this).attr('data-item-ff');
      var tipo   		= $(this).attr('data-item-tipo');
      var nota   		= $(this).attr('data-item-nota');
      var obs_lote  = $(this).attr('data-item-obs_lote');
      var obs_general   = $(this).attr('data-item-obs_general');
    

      $("#id_m").val(id);
      $("#nombre_m").val(nombre);
      $("#fi_m").val(fi);
      $("#ff_m").val(ff);
      if (tipo == 0) {
      	$("#tipo_m1").val(tipo);
      	$("#tipo_m1").prop('checked', true);	
      }else{
      	$("#tipo_m1").prop('checked', false);
      }

      if (tipo == 1) {
      	$("#tipo_m2").val(tipo);
      	$("#tipo_m2").prop('checked', true);	
      }else{
      	$("#tipo_m2").prop('checked', false);
      }

      $("#tipo_m2").val(tipo);
      $("#nota_m").val(nota);
      $("#obs_lote_m").val(obs_lote);
      $("#obs_general_m").val(obs_general);
      

  }); 

</script> 



@stop
