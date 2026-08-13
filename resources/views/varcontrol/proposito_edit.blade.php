@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row">
		<div class="col-md-12 min-cards"> <!-- Col1 -->
			<div class="card">
	              	<div class="card-header">
	                	<div class="col title-header">Editar Propósito de la Finca</div>
	              	</div>
	              	
		            <!-- /.card-header -->
		            <div class="card-body">
	            		<div class="form-registro">
          					<form action="{{ route ('proposito.update',[ $finca->id_finca, $proposito->id]) }}" method="POST">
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
				                          <input  class="form-control" id="nombre" type="text" name="nombre" placeholder="Ingrese el Nombre" 
				                          value="{{ $proposito->nombre }}">
				                    </div>
                  				</div>
                                <div class="col">
				                    <div class="form-group">
				                      <label>Descripcion:</label>
				                          <input  class="form-control" id="descripcion" type="text" name="descripcion" placeholder="Ingrese una Descripción" 
				                          value="{{ $proposito->descripcion }}">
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
            		<a href="{{route('proposito.index',$finca->id_finca)}}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i>
        			Volver</a>
         			</form>
	            	</div>
	        </div>
		</div>

		<div class="col-md-12 min-cards">
			<div class="card">
	           	<div class="card-header">
	                <div class="col title-header border-bottom">Listado Colores de Campo </div>
	            </div>
	            <!-- /.card-header -->
	            <div class="card-body">
	            	<table class="table table-especie">
			          	<thead>
				            <tr>
				              <th scope="col">ID</th>
				            
				              <th scope="col">NOMBRE</th>
				          
				              <th scope="col">DESCRIPCIÓN</th>
				            </tr>
			          	</thead>
          				<tbody>
            				<tr>
                                <td>
				                  {{ $proposito->id}}
				                </td>
                                <td>
				                  {{ $proposito->nombre}}
				                </td>
				                <td>
				                  {{ $proposito->descripcion}}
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

    @if (session('registro')=='updatesuccess')
	  	<script>
	  		Swal.fire({
				text:'Registro actualizado satisfactoriamente',
				icon: 'success',
				title:'¡Creación de Registro!'
			})
	  	</script>
  	@endif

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
    
    

@stop
