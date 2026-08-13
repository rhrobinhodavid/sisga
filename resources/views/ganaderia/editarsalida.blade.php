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
	                	<h3 class="card-title title-header">Editar Salida de Animal</h3>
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
	            		<form action="{{ route ('salida.update', [$finca->id_finca, $salida->id]) }}"  method="POST">
		         		@method('PUT')
		            	@csrf  	
		            	<!-- the field -->
		            	<div class="row">
		            		<div class="col">
	                    		<div class="form-group">
	                    			<label class="col-form-label">Serie:</label>
		                          <input 
		                          class="form-control" 
		                          id="serie" 
		                          type="text" 
		                          name="serie"  
		                          readonly="true" 
		                          data-role="tagsinput"
		                          value="{{$salida->serie}}">                  
	                  			</div>
	              			</div>
			                <div class="col">
                    			<label class="col-form-label">Fec. Salida:
                    			</label>
			                    <div class="input-group mb-3">
			                      <input 
			                      type="date" 
			                      name="fechs"
			                      min="1980-01-01" 
			                      max="2031-12-31"
			                      class="form-control" 
			                      value="{{$salida->fechs}}"
			                      aria-label="fnac" aria-describedby="basic-addon2">
			                      <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar"></i></span> 
			                    </div>
                  			</div> 	
		            	</div>
		            	<div class="row">
		            		<div class="col"> 
			                    <div class="form-group">
			                      	<!--Se utiliza para filtrar la raza segun la especie-->   
			                      	<label class="col-form-label">Motivo:</label> 
			                            <select class="form-select" name="motivo" aria-label="select example">
			                                <option value="{{ $salida->id_motsal }}" selected>{{$salida->motivo}}</option>
			                                @foreach ($motivo as $item)
			                                    <option value="{{ $item->id }}">{{ $item->nombremotivo}}
			                                    </option>
			                                @endforeach() 
			                            </select> 
			                    </div>  
			                </div> 
							<div class="col">
			                    <label class="col-form-label">Destino:</label>
			                    <select class="form-select" name="destino" aria-label="select example">
			                        <option value="{{$salida->destino}}" selected>{{$salida->destino}}</option>
			                        @foreach($destino as $item)
				                        <option value="{{ $item->nombre}}"> {{ $item->nombre }}
				                        </option>
			                        @endforeach()
			                    </select>
	                  		</div>
			                <div class="col">
			                    <label class="col-form-label">Peso Promedio:</label>
			                    <input 
			                    class="form-control" 
		                      	id="pesoprom" 
		                      	type="number" 
		                      	name="pesoprom" 
		                      	min="0" 
		                      	step="any"
		                      	placeholder="Peso Promedio" 
		                      	value="{{ $salida->peso }}">   
			                </div>	
		            	</div>
		            	<div class="row">
		            		<div class="col">
		            			<div class="form-group">
                    				<label class="col-form-label">Observación:</label>
			                        <input 
			                        class="form-control" 
			                        id="obser" 
			                        type="text"
			                        name="obser"
			                        maxlength="298"                   
			                        value="{{ $salida->obser}}">
		                    	</div>
                  			</div>
		            	</div>
	              	</div>	
	              	<!-- /.card-body -->
	              	<div class="card-footer clearfix">
		              	<button type="submit" class="btn alert-success aling-boton">
				        <i class="fas fa-save"></i> Guardar</button>
				       	<a href="{{ route ('salida', $finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
	              	</div>
	            		</form>
	        </div>
		</div>
		<div class="col-md-12 my-2">
			<div class="card">
	            <div class="card-header">
	               <h3 class="card-title title-header">Salida del Animal</h3>
	            </div>
	                <!-- /.card-header -->
	                <div class="card-body">
	              	  	<div class="table">
                 			<table class="table">
	                    		<thead>
	                      <tr>
	                        <th scope="col" style="width: 8%;text-align: center;">Serie</th>
	                        <th scope="col" style="width: 8%;text-align: center;">F. Sal</th>
	                        <th scope="col" style="text-align: left;">Motivo</th>
	                        <th scope="col" style="text-align: left;">Destino</th>
	                        <th scope="col" style="text-align: left;">Peso</th>
	                        <th scope="col" style="text-align: left;">Observación</th>
	                      </tr>
	                    		</thead>
                    			<tbody>
	                      <tr>
	                        <td style="width: 8%;text-align: center;">
	                          {{ $salida->serie }}
	                        </td>
	                         <td style="width: 12%;text-align: center;">
	                          {{\Carbon\Carbon::parse($salida->fechs)->format('d-m-Y')}}
	                        </td>
	                        <td style="text-align: left; width: 15%">
	                          {{ $salida->motivo }}
	                        </td>
	                        <td style="text-align: left;">
	                          {{ $salida->destino}}
	                        </td>
	                        <td style="text-align: left;">
	                          {{ $salida->peso }}
	                        </td>
	                        <td style="text-align: left; width: 30%;">
	                          {{ $salida->obser}}
	                        </td>
	                      </tr>
	                    		</tbody>
                  				</table>
              			</div>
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
