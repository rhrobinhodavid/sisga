@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row">
		<div class="col-md-5 min-cards"> <!-- Col1 -->
			<div class="card">
          	<div class="card-header">
            	<div class="col title-header">Registro de Lote</div>
          	</div>
	        @if(session('msj'))
		 			<div class="alert alert-success alert-dismissible fade show" role="alert">
				  		<strong>¡Felicidades!</strong> {{ session('msj') }}
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
						</button>
					</div>
		 			@endif
		 			@if(session('ext'))
		 			<div class="alert alert-warning alert-dismissible fade show" role="alert">
				  		<strong>¡Atención!</strong> {{ session('ext') }}
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
						</button>
					</div>
		 			@endif
	              <!-- /.card-header -->
	              <div class="card-body">
	              	    <div class="form-registro">
				        <form action=" {{ route ('lote.crear', $finca->id_finca) }}" method="POST">
				        @csrf
				        @error('nombre_lote')
				        <div class="alert alert-warning alert-dismissible fade show" role="alert">
		                    <span>
		                      <strong>Atención! </strong>El nombre del lote es obligatorio o <strong>Ya existe.</strong>
		                    </span>
	                    	<button type="button" class="close" data-dismiss="alert" aria-label="Close">
	                      	<span aria-hidden="true">&times;</span>
	                    	</button>
               			</div>
               			@enderror
		                <div class="row">
		                  <div class="col">
		                    <div class="form-group">
		                    <label class="col-form-label">Lote:</label>
		                          <input 
		                          class="form-control" 
		                          id="nombre_lote" 
		                          type="text" 
		                          name="nombre_lote"  
		                          placeholder="Ingrese Nombre del lote" 
		                          data-role="tagsinput"
		                          value="{{ old('nombre_lote') }}">

		                    <label class="col-form-label oculto">slug:</label>
		                          <input 
		                          class="form-control oculto" 
		                          id="slug" 
		                          type="text" 
		                          name="slug"  
		                          placeholder="slug"
		                          readonly="true" 
		                          value="{{ old('slug') }}">
		                  </div>
		                  </div>
		                  <div class="col">
		                    <label class="col-form-label">Tipo</label>
		                    <div class="form-check">
		                      <input 
		                            type="radio" 
		                            aria-label="Radio button for following text input"
		                            name="tipo"
		                            class="form-check-input" 
		                            id="tipo_estrategico" value="Estrategico" checked>
		                            <label class="form-check-label"  for= "estrategico">Estratégico</label>
		                  </div>
		                   <div class="form-check my-2">
		                          <input 
		                            type="radio" 
		                            aria-label="Radio button for following text input"
		                            name="tipo"
		                            class="form-check-input" 
		                            id="tipo_temporada" value="Temporada">
		                            <label class="form-check-label"  for="temporal">Temporada</label> 
		                      </div> 
		                      <div class="form-check"> 
		                          <input 
		                            type="radio" 
		                            aria-label="Radio button for following text input"
		                            name="tipo"
		                            class="form-check-input" 
		                            id="tipo_produccion" value="Prod">
		                            <label class="form-check-label"   for="pastoreo">Producción</label>
		                      </div>   
		                  </div>
		                </div>
		                <div class="row">
		                  <div class="col">
		                    <div class="form-group">
		                      <label class="col-form-label">Función del Lote:</label>
		                          <input 
		                          class="form-control" 
		                          id="funcion" 
		                          type="text" 
		                          name="funcion"  
		                          placeholder="Describa la Función del lote" value="{{ old('funcion') }}">
		                    </div>
		                  </div>  
		                </div>
		       		</div>
	              </div>
	              <!-- /.card-body -->
	              <div class="card-footer clearfix">
	              		<button type="submit" class="btn alert-success aling-boton">
		              <i class="fas fa-save"></i> Registrar</button>
		                <a href="{{route('admin',$finca->id_finca)}}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
		          </form>
	              </div>
	        </div>
		</div>
		<div class="col-md-7 min-cards">
			<div class="card">
	              <div class="card-header">
	                <div class="col title-header">Listado de Lote</div>
	                <a href="{{ route('asignarseries', $finca->id_finca) }}" class="btn alert-success btn-sm aling-boton" title="Asignar series al Lote" alt="Asignar series al Lote"><i class="fas fa-plus"></i></a>
	              </div>
	              <!-- /.card-header -->
	              <div class="card-body">
	              	<table class="table table-especie">
            <thead>
            <tr>
              <th scope="col" style="width: 23%;">Lote</th>
              <th scope="col">Tipo</th>
              <th scope="col">Función</th>
              <th scope="col" style="text-align: center;">Acción</th>
            </tr>
            </thead>
          <tbody>
              @foreach ($lote as $item)
                <tr>
                  <td>
                    <a href="{{ route ('seriesenlote', [$finca->id_finca, $item->id_lote]) }}" class="">
                    {{ $item->nombre_lote}}
                    </a>
                  </td>
                  <td>
                    {{ $item->tipo}}
                  </td>
                  <td class="col-funcion">
                    {{ $item->funcion}}
                  </td>
                  <td style="text-align: center;">
                   <a href="{{ route ('lote.editar', [$finca->id_finca, $item->id_lote] ) }}" class="btn alert-success btn-sm" title="Editar Lote" alt="Editar Lote"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456l-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                    <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z"/>
                </svg> </a>
                        
                    <form action="{{ route ('lote.eliminar', [$finca->id_finca, $item->id_lote]) }}" class="d-inline form-delete" method="POST">
                      @method('DELETE')
                      @csrf
                      <button type="submit" class="btn btn-danger btn-sm" title="Eliminar Lote" alt="Eliminar Lote">
                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                      <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                    <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4L4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                    </svg> 
                    </button>
                    </form>
                 <!-- 
                  <a href="{{ route('sublote', [$finca->id_finca, $item->id_lote]) }}" class="btn alert-success btn-sm" title="Crear Sublote" alt="Crear Sublote"><i class="fas fa-chart-pie mr-1"></i></a>
									-->
                  </td>
                </tr>
              @endforeach()
          </tbody>
        </table>

	              </div>
	              <!-- /.card-body -->
	              <div class="card-footer clearfix">
	              	<div class="col title-table">{{  $lote->links() }}</div>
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
