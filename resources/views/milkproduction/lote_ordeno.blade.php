@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
	
@stop

@section('content')

<div class="container">
	<div class="row">
		<div class="col my-3">
			<!-- Button trigger modal -->
			<button type="button" class="btn alert-success" data-bs-toggle="modal" data-bs-target="#exampleModal">
  				<i class="fas fa-plus"></i> Crear Lote de Ordeño
			</button>

		</div>
	</div>

	<div class="row">
		<div class="col-md-12"> <!-- Col1 -->
			<div class="card">
	            <div class="card-header">
	              		<form method="GET" action="{{ route ('crearloteordenho',[$finca->id_finca]) }}" role="search">
           					@csrf
	                	<div class="row">
			                <div class="col">
			                  <label class="form-label title-header">Lote Estratégico:</label>
			                   <select class="form-select" name="loteestrategico" 
			                              id="loteestrategico" aria-label="select example">
			                    <option value=" " selected>Seleccione una opción</option>
			                    @foreach($loteEstrategico as $lote)
			                        <option value="{{$lote->nombre_lote}}">{{$lote->nombre_lote}}</option>
			                    @endforeach  
			                    </select>    
			                </div>
			                <div class="col">
			                    <label class="form-label title-header">Serie:</label>
			                      <input type="text" name="serie" id="serie" class="form-control float-right ml-4" placeholder="Buscar Series" data-role="tagsinput">
			                </div>
			                <div class="col">
			                  <label class="form-label title-header">Chip N°:</label>
			                    <input type="text" name="chiptid" id="chiptid" class="form-control float-right" placeholder="Buscar N° de Chip" data-role="tagsinput">     
			                </div>
			                <div class="col my-4">
			                  <div class="input-group-append">
			                    <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
			                  </div>
			                </div>
			            </div> 	
			            </form>
	            </div>
	            <!-- /.card-header -->
	            <form action="{{ route ('asignarseriesloteprod', [$finca->id_finca] ) }}" method="POST">
            	@csrf  
		            <div class="card-body">
		              	<!-- Campo de registro-->
		              	<div class="row">
		              		<fieldset class="block-fieldset">
		              			<div class="row">
									<div class="col-4 my-2">
								<label class="title-label">F. Registro</label>
						    	<div class="input-group form-group">
								  	<input type="date" id="fecprod" name="fecprod" min="" max="{{$fechaHoy}}" class="form-control" aria-label="fecprod" aria-describedby="basic-addon2">	
								</div>	
									</div>
									<div class="col-4 my-2">
										<label class="title-label mb-2">Lote de Ordeño</label>
										<select class="form-select" aria-label="Default select example" name="loteprod">
										  <option selected>Seleccione un Lote</option>
										  @foreach($loteOrdeno as $lote)
										  	<option value="{{$lote->nombre_lote}}">{{$lote->nombre_lote}}</option>
										  @endforeach
										</select>
									</div>
								</div>
							</fieldset>
						</div>

		              	<!--Tabla de seleccion-->	
		              	<div class="row">
							<div class="col my-3">
								<fieldset class="block-fieldset">
									<table class="table table-hover text-nowrap my-2">
							            <thead>
							              <tr>
							                <th scope="col" style="width: 5%;text-align: center;">
							                  <div class="form-check">        
							                      <input 
							                        class="form-check-input" 
							                        type="checkbox" 
							                        value="" id="idselectall"
							                        title="Seleccionar Todos"
							                        name="idselectall">
							                    </div>
							                </th> 
							                <th style="width: 8%">Serie</th>
							                <th style="width: 8%">Chip N°</th>
							                <th style="width: 8%">C. Madre</th>
							                <th style="width: 10%">Tipología</th>
							                <th style="width: 10%">Edad (A-M)</th>
							                <th style="width: 10%">P. Actual (Kg)</th>
							                <th style="width: 10%">Lote Est</th>
							                <th style="width: 10%">Lote Prod</th>
							              </tr>
							            </thead>
							            <tbody>

							            	@foreach($seriesPro as $serie) 
							                <tr> 
							                	<td style="width: 5%;text-align: center;">
							                    <div class="form-check">        
							                      <input 
							                        class="form-check-input idserie" 
							                        type="checkbox" 
							                        value="{{$serie->id}}" id="id_serie"
							                        name="id[]">
							                    </div>  
							                  </td> 
							                  <td>
							                 	{{$serie->serie}}
							                  </td>
							                  <td>
							           			{{$serie->chipt_id}}
							                  </td>
							                  <td>
							                  	{{$serie->codmadre}}
							                  </td>
							                  <td>
							                   {{$serie->nomenclatura}}
							                  </td>
							                  <td>
							                    {{$serie->edad}}
							                  </td>
							                  <td>
							                    {{$serie->pesoactual}} 
							                  </td>
							                  <td>
							                    {{$serie->nombrelote}} 
							                  </td>
							                  <td>
							                    {{$serie->lprod}} 
							                  </td>
							                  
							              	</tr>
							            	@endforeach
							            </tbody>
							         </table>
								</fieldset>
							</div>
						</div>
						<!-- /End Tabla de Seleccion-->
		            </div>
		            <!-- /.card-body -->
		            <div class="card-footer clearfix">
		              	<div class="row">
		              		<div class="col-8">
		              			{{ $seriesPro->withQueryString()->links() }} 
		              		</div>
		              		<div class="col-4">
				               <button type="submit" class="btn alert-success aling-boton float-right" title="Agregar al Lote">
				               	<i class="fas fa-exchange-alt"></i>
				               </button>
				                <a href="{{ url()->previous() }}" class="btn btn-warning aling-boton float-right" title="Volver"><i class="fas fa-arrow-left"></i>
				                </a>
				            </div>
		              	</div>
		              	 	
		            </div>
	        	</form>
	        </div>
		</div>
	</div>	

	
	
	{{--<div class="row">
		<div class="col my-3">
			<!-- Tabla de series seleccionadas --> 
			<fieldset class="block-fieldset">
				<table class="table table-hover text-nowrap my-2">
		            <thead>
		              <tr>
		                <th style="width: 8%">Serie</th>
		                <th style="width: 8%">Chip N°</th>
		                <th style="width: 8%">C. Madre</th>
		                <th style="width: 10%">Tipología</th>
		                <th style="width: 10%">Edad (A-M)</th>
		                <th style="width: 10%">P. Actual (Kg)</th>
		                <th style="width: 10%">Lote Est</th>
		                <th style="width: 10%">Lote Prod</th>
		              </tr>
		            </thead>
		            <tbody>

		            	@foreach($seriesPro as $serie) 
		                <tr> 
		                  <td>
		                 	{{$serie->serie}}
		                  </td>
		                  <td>
		           			{{$serie->chipt_id}}
		                  </td>
		                  <td>
		                  	{{$serie->codmadre}}
		                  </td>
		                  <td>
		                   {{$serie->nomenclatura}}
		                  </td>
		                  <td>
		                    {{$serie->edad}}
		                  </td>
		                  <td>
		                    {{$serie->pesoactual}} 
		                  </td>
		                  <td>
		                    {{$serie->nombrelote}} 
		                  </td>
		                  <td>
		                    {{$serie->lprod}} 
		                  </td>
		                  
		              	</tr>
		            	@endforeach
		            </tbody>
		         </table>			
			</fieldset>
		</div>
	</div>--}}

</div>




<!-- Aquí comienza el modal -->

<div class="modal fade" id="exampleModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Registro de Lote</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
         <form action=" {{ route ('lote.crear', $finca->id_finca) }}" method="POST">
		 @csrf
		
          <div class="mb-3">
          	<div class="row">
	          	<div class="col">
	          		<div class="form-group">
		            	<label class="col-form-label">Lote:</label>
			                <input class="form-control" id="nombre_lote" type="text" name="nombre_lote" placeholder="Ingrese Nombre del lote" data-role="tagsinput" value="{{ old('nombre_lote') }}">

            			<label class="col-form-label oculto">slug:</label>
			                <input  class="form-control oculto" id="slug" type="text" name="slug" placeholder="slug" readonly="true" value="{{ old('slug') }}">
         			 </div>
	          	</div>	
	          	<div class="col">
      			<label class="col-form-label">Tipo</label>
                    <div class="form-check">
                      <input  type="radio" aria-label="Radio button for following text input" name="tipo" class="form-check-input" disabled="true" id="tipo_estrategico" value="Estrategico">
                	<label class="form-check-label"  for= "estrategico">Estratégico</label>
                    </div>
                   <div class="form-check my-2">
                      <input 
                        type="radio"  aria-label="Radio button for following text input" name="tipo" class="form-check-input" 
                        id="tipo_temporada" value="Temporada" disabled="true">
                        <label class="form-check-label"  for="temporal">Temporada</label> 
                    </div> 
                      <div class="form-check"> 
                          <input 
                            type="radio"  aria-label="Radio button for following text input" name="tipo"
                            class="form-check-input" id="tipo_producción" value="Prod" checked>
                            <label class="form-check-label"   for="produccion">Producción</label>
                      </div>   
	          	</div>
          	</div>
        </div>
          <div class="mb-3">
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
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-success">Guardar</button>
    		</form>
      </div>
    </div>
  </div>
</div>

<!-- Aqui termina el modal-->


@stop

@section('css')
<!-- CSS only -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />

	<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">  
	<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.css">
	<link rel="stylesheet" href="/css/admin_custom.css">


@stop

@section('js')

	
	<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 
	<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.js"></script> 
	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
	
	<!-- JavaScript Bundle with Popper -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>

	<script type="text/javascript">
		$(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
			$(".alert-dismissible").alert('close');
		});
	</script>


	{!! Html::script('js/jquery-3.5.1.min.js')!!}
	{!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}
	{!! Html::script('js/bootstrap-tagsinput.min.js')!!}
	{!! Html::script('js/dropdown.js')!!}
	{!! Html::script('js/sweetalert2.js')!!}	
  {!! Html::script('bootstrap4-duallistbox/jquery.bootstrap-duallistbox.js')!!}   
  {!! Html::script('js/metodos.js')!!}


	<script src="http://momentjs.com/downloads/moment.min.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
	<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
	<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

	@error('loteprod')
		<script>
			Swal.fire({
				title: '¡Ups! Algo no ha salido bien',
				text:  'El nombre del Lote es obligatorio o ya existe',
				icon:  'error',
				allowOutsideClick: false
			})
		</script>
	@enderror

	@error('fecprod')
		<script>
			Swal.fire({
				title: '¡Ups! Algo no ha salido bien',
				text:  'El campo Fecha de Registro es obligatorio',
				icon:  'error',
				allowOutsideClick: false
			})
		</script>
	@enderror



	@if (session('mensaje')=='search')
      <script>
        Swal.fire({
        text:'Está intentando buscar una serie por dos identificadores únicos, se sugiere utilizar un sólo campo para la búsqueda',
        icon: 'info',
        title:'¡Busqueda equivocada!'
      })
      </script>
	@endif 


	@if(session('mensaje')=='ok')
		<script>
			Swal.fire({
				title: '¡Eliminado!',
				text:  'Registro Eliminado Satisfactoriamente',
				icon:  'success',
				allowOutsideClick: false
			})
		</script>
	@endif


	@if (session('mensaje')=='error')
		<script>
			Swal.fire({
				text:'Está siendo usado por otro recurso',
				icon: 'error',
				title:'¡No Eliminado!',
				allowOutsideClick: false
			})
		</script>
	@endif
	
	@if (session('msj')=='succes')
		<script>
			Swal.fire({
				text:'Información registrada satisfactoriamente',
				icon: 'success',
				title:'¡Registro Satisfactorio!',
				allowOutsideClick: false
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
    $('#serie').tagsinput({
      maxTags: 7
    });
</script>

<script>
    $('#chiptid').tagsinput({
      maxTags: 7
    });
</script>

	
@stop
