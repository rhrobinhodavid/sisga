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
	                     <div class="col title-header">Edición de Lote</div>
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
        <form action="{{ route ('lote.update', [$lote->id_lote, $finca->id_finca]) }}"  method="POST">
            @method('PUT')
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
                          value="{{ $lote->nombre_lote }}">

                    <label class="col-form-label oculto">slug:</label>
                          <input 
                          class="form-control oculto" 
                          id="slug" 
                          type="text" 
                          name="slug"  
                          placeholder="slug"
                          readonly="true" 
                          value="{{ $lote->slug }}">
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
                            id="tipo_estrategico" value="Estrategico" 
                              {!! $lote->tipo=='Estrategico'?"checked":"" !!}>
                            <label class="form-check-label"  for= "estrategico">Estratégico</label>
                  </div>
                   <div class="form-check my-2">
                          <input 
                            type="radio" 
                            aria-label="Radio button for following text input"
                            name="tipo"
                            class="form-check-input" 
                            id="tipo_temporada" value="Temporada"
                            {!! $lote->tipo=='Temporal'?"checked":"" !!}>
                            <label class="form-check-label"  for="temporal">Temporada</label> 
                      </div> 
                      <div class="form-check"> 
                          <input 
                            type="radio" 
                            aria-label="Radio button for following text input"
                            name="tipo"
                            class="form-check-input" 
                            id="tipo_produccion" value="Prod"
                            {!! $lote->tipo=='Prod'?"checked":"" !!}>
                            <label class="form-check-label"   for="produccion">Producción</label>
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
                          placeholder="Describa la Función del lote" value="{{ $lote->funcion  }}">
                    		</div>
                  			</div>  
                		</div>
        			</div>
	              </div>
	              <!-- /.card-body -->
	              <div class="card-footer clearfix">
	              	<button type="submit" class="btn alert-success aling-boton">
                  <i class="fas fa-save"></i> Guardar</button>
                  <a href="{{ route ('lote', $finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
          </form>
	              </div>
	        </div>
		</div>
		<div class="col-md-6 min-cards">
			<div class="card">
	              <div class="card-header">
	                   <div class="col title-header">Listado de Lote</div>
	              </div>
	              <!-- /.card-header -->
	              <div class="card-body">
	              	<table class="table table-especie">
			            <thead>
				            <tr>
				              <th scope="col">Lote</th>
				              <th scope="col">Tipo</th>
				              <th scope="col">Función</th>
				            </tr>
			            </thead>
          				<tbody>
			                <tr>
			                  <td>
			                    {{ $lote->nombre_lote}}
			                  </td>
			                  <td style="width: 15%;">
			                    {{ $lote->tipo}}
			                  </td>
			                  <td style="width: 60%;">
			                    {{ $lote->funcion}}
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
    

@stop
