@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row">
		<div class="col-md-6"> <!-- Col1 -->
			<div class="card">
	              	<div class="card-header">
	                	<div class="col title-header">Editar Tanque de Enfriamiento</div>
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
	            		<div class="form-registro">
          					<form action="{{ route ('tanque.update',[ $finca->id_finca, $tanque->id]) }}" method="POST">
          					@method('PUT')	
				            @csrf
				            @error('nombre')
			                <div class="alert alert-warning alert-dismissible fade show" role="alert">
			                  <strong>Atención!</strong> El campo Nombre es obligatorio o ya existe.
			                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
			                      <span aria-hidden="true">&times;</span>
			                    </button>
			                </div>
			                @enderror
                			<div class="row">
                  				<div class="col">
				                    <div class="form-group">
				                      <label>Nombre:</label>
				                          <input 
				                          class="form-control" 
				                          id="nombre" 
				                          type="text" 
				                          name="nombre"  
				                          placeholder="Ingrese el Nombre" 
				                          value="{{ $tanque->nombre }}">
				                    </div>
                  				</div>
               				</div>
               				<div class="row my-2">
               					<div class="col">
				    				<label class="col-form-label">Capacidad:</label>
				    				<div class="input-group">
										<input  class="form-control" id="capacidad" type="number" name="capacidad" min="0" step="any" placeholder="0 (L)" value="{{ $tanque->capacidad }}">		
									</div>
				    			</div>
				    			<div class="col">
				    				<label class="col-form-label">Entrada:</label>
				    				<div class="input-group">
										<input  class="form-control" id="entrada" type="number" name="entrada" min="0" step="any" placeholder="0 (L)" value="{{$tanque->entrada}}">		
									</div>
				    			</div>
				    			<div class="col">
				    				<label class="col-form-label">Salida:</label>
				    				<div class="input-group">
										<input  class="form-control" id="salida" type="number" name="salida" min="0" step="any" placeholder="0 (L)" value="{{$tanque->salida}}">		
									</div>
				    			</div>
               				</div>
                		</div>            
        			</div>          	
	              	<!-- /.card-body -->
	              	<div class="card-footer clearfix">
	              	  <button type="submit" class="btn alert-success aling-boton">
			            <i class="fas fa-save"></i> Guardar
		            </button>
            		<a href="{{ route('tanque',$finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
         			</form>
	            	</div>
	        </div>
		</div>

		<div class="col-md-6">
			<div class="card">
	           	<div class="card-header">
	                <div class="col title-header border-bottom">Listado Tanques de Enfriamiento</div>
	            </div>
	            <!-- /.card-header -->
	            <div class="card-body">
	            	<table class="table table-especie">
			          	<thead>
				            <tr>
				              <th scope="col" style="text-align:left;">Nombre</th>
				              <th scope="col" style="text-align:center;">Capacidad (L)</th>
				              <th scope="col" style="text-align:center;">Entrada (L)</th>
				              <th scope="col" style="text-align:center;">Salida (L)</th>
				              <th scope="col" style="text-align:center;">Queda (L)</th>
				            
				            </tr>
			          	</thead>
          				<tbody>
            				<tr>
				                <td style="text-align:left;">
				                  {{ $tanque->nombre}}
				                </td>
				                <td style="text-align:center;">
				                  {{ $tanque->capacidad}}
				                </td>
				                <td style="text-align:center;">
				                  {{ $tanque->entrada}}
				                </td>
				                <td style="text-align:center;">
				                  {{ $tanque->salida}}
				                </td>
				                <td style="text-align:center;">
				                  {{ $tanque->queda}}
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
  	@if (session('dif')=='es')
	  	<script>
	  		Swal.fire({
				text:'La información de Salida no puede ser mayor a la información de Entrada ',
				icon: 'error',
				title:'¡Registro no correcto!'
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
