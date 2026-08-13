@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row">
		<div class="col-md-6 min-cards"> <!-- Col1 -->
			<div class="card">
	              	<div class="card-header">
	                	<div class="col title-header">Registro Tipo de Monta</div>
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
          					<form action="{{ route ('tipomonta.crear', $finca->id_finca) }}" method="POST">
				            @csrf
				            @error('nombre')
			                <div class="alert alert-warning alert-dismissible fade show" role="alert">
			                  <strong>Atención!</strong> El campo Nombre es obligatorio o ya existe.
			                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
			                      <span aria-hidden="true">&times;</span>
			                    </button>
			                </div>
			                @enderror
			                @error('nomenclatura')
			                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
			                    <strong>Atención!</strong> El campo Nomenclatura es obligatorio.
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
				                          placeholder="Ingrese nombre del Tipo Monta" 
				                          value="{{ old('nombre') }}">
				                    </div>
                  				</div>
                  				<div class="col">
                    				<div class="form-group">
				                    <label>Nomenclatura:</label>
				                        <input 
				                          class="form-control" 
				                          id="nomenclatura" 
				                          type="text" 
				                          name="nomenclatura"  
				                          placeholder="Escriba una Nomenclatura" 
				                          value="{{ old('nomenclatura') }}">  
				                    </div>
                  				</div>
               				</div>
                			<div class="row">
                 				 <div class="col">
				                    <div class="form-group">
				                      <label>Descripción:</label>
				                        <input 
				                          class="form-control" 
				                          id="descripcion" 
				                          type="text" 
				                          name="descripcion"  
				                          placeholder="Descripción para el Tipo de Monta" 
				                          value="{{ old('descripcion') }}">   
				                    </div>
                 				</div>
                			</div>            
        				</div>          	

	              </div>
	              	<!-- /.card-body -->
	              	<div class="card-footer clearfix">
	              		<button type="submit" class="btn alert-success aling-boton">
		            		<i class="fas fa-save"></i>
		            	Registrar</button>
            
            			<a href="{{ route('admin',$finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> 
            			Volver</a>
         			</form>
	            </div>
	        </div>
		</div>
		<div class="col-md-6 min-cards">
			<div class="card">
	           	<div class="card-header">
	                <div class="col title-header border-bottom">Listado de Tipo de Monta</div>
	            </div>
	            <!-- /.card-header -->
	            <div class="card-body">
	            	<table class="table table-especie">
			          	<thead>
				            <tr>
				              <th scope="col" style="width:20%;">Nombre</th>
				              <th scope="col">Nomenclatura</th>
				              <th scope="col" style="width:40%;">Descripción</th>
				              <th scope="col">Acción</th>
				            </tr>
			          	</thead>
          				<tbody>
           				@foreach ($tipomonta as $item)
            				<tr>
				                <td>
				                  {{ $item->nombre}}
				                </td>
				                <td style="text-align: center;">
				                  {{ $item->nomenclatura}}
				                </td>
				                <td>
				                  {{ $item->descripcion}}
				                </td>
					                <td>
					                <a href="{{ route ('tipomonta.editar', [$finca->id_finca, $item->id] ) }}" class="btn alert-success btn-sm">
					                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
					                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456l-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
					              	<path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z"/>
					              	</svg> 
					           	 	</a>
					                <form action="{{ route ('tipomonta.eliminar', [$finca->id_finca, $item->id]) }}" class="d-inline form-delete" method="POST">
					                @method('DELETE')
					                @csrf
					                <button type="submit" class="btn btn-danger btn-sm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
					                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
					              	<path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4L4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
					              	</svg> </button>
					            	</form> 
					             	</td>
           					</tr>
        				@endforeach()
         			</tbody>
     			 </table>
	            </div>
	            <!-- /.card-body -->
	            <div class="card-footer clearfix">
	                <div class="col">{{ $tipomonta->links() }}</div> 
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
