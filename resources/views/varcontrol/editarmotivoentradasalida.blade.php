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
	                	<div class="col title-header">Edición de Motivos: Entrada/Salida</div>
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
          <form action="{{ route ('motivo_entrada_salida.update', [$motivo_entrada_salida->id, $finca->id_finca]) }}" method="POST">
          
          @method('PUT')@csrf
          @error('nombremotivo')
               <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Atención!</strong> El nombre del Motivo de Entrada o Salida es obligatorio.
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
	                      id="nombremotivo" 
	                      type="text" 
	                      name="nombremotivo"  
	                      placeholder="Ingrese Nombre del Motivo" 
	                      value="{{ $motivo_entrada_salida->nombremotivo}}">

               		<label class="my-2">Nomenclatura:</label>
                      	<input 
	                      class="form-control" 
	                      id="nomenclatura" 
	                      type="text" 
	                      name="nomenclatura"  
	                      placeholder="Sigla o Nomenclatura" 
	                      value="{{ $motivo_entrada_salida->nomenclatura}}">
              		</div>  
                </div>
                <div class="col-4">
                  	<div class="title-tipo">Tipo</div>
	                    <input 
	                      type="radio" 
	                      aria-label="Radio button for following text input"
	                      name="tipo"
	                      id="tipo_salida" value="Salida" 
	                      {!! $motivo_entrada_salida->tipo=='Salida'?"checked":"" !!}>
	                      <label class="checkbox-inline"  for= "sexo">Salida</label>
                        <input 
	                      type="radio" 
	                      aria-label="Radio button for following text input"
	                      name="tipo"
	                      id="tipo_entrada" value="Entrada"
	                      {!! $motivo_entrada_salida->tipo=='Entrada'?"checked":"" !!}>
	                      <label class="checkbox-inline"  for="sexo">Entrada</label>   
                </div>
            </div>
        </div>
	</div>
		        <!-- /.card-body -->
		        <div class="card-footer clearfix">
		            <button type="submit" class="btn alert-success aling-boton">
		            <i class="fas fa-save"></i>
		        	Guardar</button>
            	<a href="{{ route ('motivo_entrada_salida', $finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i>
            	Volver</a>
          		</form>
		        </div>
	        </div>
		</div>
		<div class="col-md-6">
			<div class="card">
	              <div class="card-header">
	                <div class="col title-header">Lista Motivos: Entrada/Salida</div>
	              </div>
	              <!-- /.card-header -->
	              <div class="card-body">
	              	      <table class="table table-especie">
          <thead>
            <tr>
              <th scope="col">Motivo</th>
              <th scope="col">Nomenclatura</th>
              <th scope="col">Tipo</th>
            </tr>
          </thead>
          <tbody>
        
            <tr>
              <td>
                {{ $motivo_entrada_salida->nombremotivo}}
              </td>
              <td>
                {{ $motivo_entrada_salida->nomenclatura}}
              </td>
              <td>
                {{ $motivo_entrada_salida->tipo}}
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
