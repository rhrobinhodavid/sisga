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
	                	<h3 class="card-title title-header">Crear Proveedor</h3>
	              	</div>
	              	<form action="{{route('proveedores.update',[$proveedores->id, $finca->id_finca]) }}" method="POST">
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
	              <!-- /.card-header -->
	              <div class="card-body">
	              		              	<div class="row">
	              		<div class="col">
	              			<label class="col-form-label">Nombre y Apellido</label>
	              			<input class="form-control" id="name" type="text" name="name" placeholder="Nombre y Apellido" value="{{$proveedores->nombre_apellido}}">
	              		</div>
	              		<div class="col">
	              			<label class="col-form-label">Empresa</label>
	              			<input class="form-control" id="empresa" type="text" name="empresa" placeholder="Empresa" value="{{$proveedores->nombre_empresa}}">
	              		</div>
	              	</div>
	              	<!--Campo Dirección -->
	              	<div class="row">
	              		<div class="col">
	              			<label class="col-form-label">Dirección</label>
	              			<input class="form-control" id="direccion" type="text" name="direccion" placeholder="Dirección" value="{{$proveedores->direccion}}">
	              		</div>
	              	</div>
	              	<!-- Campos Ciudad y País--> 
	              	<div class="row">
	              		<div class="col">
	              			<label class="col-form-label">País</label>
	              			<input class="form-control" id="pais" type="text" name="pais" placeholder="País" value="{{$proveedores->pais}}">
	              		</div>
	              		<div class="col">
	              			<label class="col-form-label">Ciudad</label>
	              			<input class="form-control" id="ciudad" type="text" name="ciudad" placeholder="Ciudad" value="{{$proveedores->ciudad}}">
	              		</div>
	              	</div>
	              	<div class="row">
	              		<div class="col">
	              			<label class="col-form-label">Teléfono</label>
	              			<input class="form-control" id="telef" type="text" name="telef" placeholder="Teléfono" value="{{$proveedores->telef}}">	              	
	              		</div>
	              		<div class="col">
	              			<label class="col-form-label">URL Web</label>
	              			<input class="form-control" id="url_web" type="text" name="url_web" placeholder="https://ejemplo.com" value="{{$proveedores->url_web}}">
	              		</div>
	              	</div>
	              	<div class="row">
	              		<div class="col">
	              			<label class="col-form-label">Email</label>
	              			<input class="form-control" id="correo" type="text" name="correo" placeholder="proveedor@ejemplo.com" value="{{$proveedores->correo}}">
	              		</div>
	              	</div>

	              </div>
	              <!-- /.card-body -->
	              <div class="card-footer clearfix">
	              	<button type="submit" class="btn alert-success aling-boton">
	            		<i class="fas fa-save"></i> Guardar 
	            	</button>
           
            		<a href="{{route('proveedores.index',$finca->id_finca)}}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> 
            		Volver</a>
         			</form>
	              </div>
	        </div>
		</div>
		<div class="col-md-12">
			<div class="card">
	            <div class="card-header">
	                <h3 class="card-title title-header">Listado de Proveedores</h3>
	            </div>
	              <!-- /.card-header -->
	              <div class="card-body">
	              	<table class="table table-bordered">
                  <thead>                  
                    <tr>
                      <th style="width: 10px">ID</th>
                      <th>Nombre Ape.</th>
                      <th>Empresa</th>
                      <th>Dirección</th>
                      <th>Teléfono</th>
                      <th>País</th>
                      <th>Ciudad</th>
										  <th>Email</th>
										  <th>URL Web</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>{{$proveedores->id}}</td>
                      <td>
                      	{{$proveedores->nombre_apellido}}
                      </td>
                      <td>
                        {{$proveedores->nombre_empresa}}
                      </td>
                      <td>
                      	{{$proveedores->direccion}}
                      </td>
                      <td>
                        {{$proveedores->telef}}

                      </td>
                      <td>
                        {{$proveedores->pais}}
                      </td>
                      <td>
                        {{$proveedores->ciudad}}
                      </td>
                      <td>
                        {{$proveedores->correo}}
                      </td>
                      <td>
                        {{$proveedores->url_web}}
                      </td>
                      
                    </tr>
                  </tbody>
                </table>
	              </div>
	              <!-- /.card-body -->
	              <div class="card-footer clearfix pagination pagination-sm m-0 float-right">
	              	
	              </div>
	        </div> <!--Col2 -->
		</div>
	</div>
</div>proveedores
@stop

@section('css')
<!-- CSS only -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
    <link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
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
