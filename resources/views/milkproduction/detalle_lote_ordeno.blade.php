@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
	
@stop

@section('content')

<div class="container">
	<div class="row">
		<div class="col my-3">
			<a href="{{route('vistapesaje',$finca->id_finca)}}" class="btn alert-success float-right mr-2" title="Lote de Ordeño" alt="Crear Ciclo"><i class="fas fa-plus"></i> Crear Pesaje</a>
		</div>

	</div>
	<div class="row">
		<div class="col-md-12 my-3"> <!-- Col1 -->
			<div class="card">
      	<div class="card-header">
        	
        	<div class="row">
        		<div class="col">
        			<h3 class="card-title">Lote: {{$nombre_lote}}</h3>		
        		</div>
        		<div class="col-3">
        			<div class="input-group input-group-sm">
						<input type="text" name="chipt_id" id="chipt_id" class="form-control float-right mb-2" placeholder="Buscar serie...">  
					</div>
        		</div>
        	</div>
      	</div>
              	
        <!-- /.card-header -->
        <div class="card-body table-responsive p-0" style="height:300px;">
        	<table class="table table-bordered table-hover table-head-fixed text-nowrap" id="resultTable">
                  <thead>
                    <tr>
                      <th style="text-align:center;">#</th>
                      <th style="text-align:center;">Serie</th>
                      <th style="text-align:center;">Chip Nro.</th>
                      <th style="text-align:center;">Prod. AM (L)</th>
                      <th style="text-align:center;">Prod. PM (L)</th>
                      <th style="text-align:center;">Prod. Total (L)</th>
                      <th style="text-align:center;">Potrero</th>
                      <th style="text-align:center;">Acción</th>
                    
                    </tr>
                  </thead>
                  <tbody>
                  	@if($seriesOrdenho->count()>0)
	                  	@foreach($seriesOrdenho as $item)
	                    <tr data-widget="expandable-table" aria-expanded="false">
	                      <td style="text-align:center;">{{$loop->iteration}}</td>
	                      <td style="text-align:center;">{{$item->serie}}</td>
	                      <td style="text-align:center;">{{$item->chipt_id}}</td>
	                      <td style="text-align:center;">{{$item->lt_am}}</td>
	                      <td style="text-align:center;">{{$item->lt_pm}}</td>
	                      <td style="text-align:center;">{{$item->lttotal}}</td>
	                      <td style="text-align:center;">
	                      	 {{$item->nombre}} 
	                      </td>
	                      	<td style="text-align:center;">

	                      	  	{{--<a href="{{ route ('colores.editar', [$finca->id_finca, $item->id] ) }}" class="btn alert-success btn-sm">
					            --}}   	
					           	</a>
					           	<!-- Button trigger modal -->
								<button type="button" class="btn alert-success btn-sm modalsal" data-bs-toggle="modal" data-bs-target="#exampleModal" data-item-id="{{$item->id}}" data-item-id_serie="{{$item->id_serie}}" data-item-serie="{{$item->serie}}" data-item-dia_tipo="{{$item->dia_tipo}}" data-item-humedad = "{{$item->humedad}}" data-item-temperatura = "{{$item->temperatura}}" data-item-fecha ="{{$item->fecha}}" data-item-potrero="{{$item->potrero_id}}" data-item-lote = "{{$item->lote_id}}"  data-item-pezones ="{{$item->cant_pezones}}" data-item-prod_am ="{{$item->lt_am}}" data-item-prod_pm ="{{$item->lt_pm}}" data-item-prod_total ="{{$item->lttotal}}" data-item-product_esp ="{{$item->product_esp}}" data-item-cant_esp ="{{$item->cant_esp}}" data-item-product_gen ="{{$item->product_gen}}" data-item-cant_gen ="{{$item->cant_gen}}" data-item-obser ="{{$item->obser}}" 

								> <i class="fas fa-edit"></i>
								</button>

					            <form action="{{route('registroordeno.eliminar',[$finca->id_finca,$item->id])}}" class="d-inline form-delete" method="POST">
					            @method('DELETE')
					            @csrf
					            <button type="submit" class="btn btn-danger btn-sm">
				                	<i class="fas fa-trash"></i> </button>
				            	</form>  
	                      	</td>
	                      
	                    </tr>
	                    @endforeach
	                  @else
	                  	<tr>
	                  		<th colspan="7" style="text-align:center;"><span> No hay registros de Lacatancia</span></th>
	                  	</tr>  
	                  @endif  
                  </tbody>
                </table>
        </div>
        <!-- /.card-body -->
        <div class="card-footer clearfix">
        	<a href="{{ route('producionporserie',$finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
        </div>
	  	</div>
		</div>
	</div>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl">
    <form action="{{ route ('produccion.update', [$finca->id_finca]) }}" method="POST">
    @method('PUT')
    @csrf
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Editar Registro de Lactancia</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
	  		<div class="col">
	  			<label class="title-label">Condiciones Climáticas</label>
	  			<fieldset class="block-fieldset">
	  				<div class="row">
	  					<div class="col my-4 border-right">
	  						<div class="form-check">
							  <input class="form-check-input" type="radio" name="tipodias" id="tipodias3"
							   value="SOL">
							  <label class="form-check-label" for="flexRadioDefault3">
							    Día Soleado
							  </label>
							</div>
	  						<div class="form-check">
							  <input class="form-check-input" type="radio" name="tipodias" id="tipodias1" value="LLU">
							  <label class="form-check-label" for="flexRadioDefault1">
							    Día Lluvioso
							  </label>
							</div>
							<div class="form-check">
							  <input class="form-check-input" type="radio" name="tipodias" id="tipodias2" value="NUB">
							  <label class="form-check-label" for="flexRadioDefault2">
							    Día Nublado
							  </label>
							</div>
	  					</div>
	  					<div class="col my-4 border-right">
	  						<label class="title-label">Humedad (%)</label>
	  						<div class="input-group input-group-sm mb-3">
							  <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="humedad" id="humedad">
							</div>
	  					</div>
	  					<div class="col my-4">
	  						<label  class="title-label">Temperatura (°C)</label>
	  						<div class="input-group input-group-sm mb-3">
							  <input type="number" min="0.00" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="temperatura" id="temperatura">
							</div>
	  					</div>
	  				</div>
	  			</fieldset>
	  		</div>
	  		{{--      
	  		<div class="col">
	  			<label class="title-label">Información de la Leche</label>
	  			<fieldset class="block-fieldset">
	  				<div class="row">
	  					<div class="col my-4 border-right">
	  						<label class="title-label">% Grasa</label>
	  						<div class="input-group input-group-sm mb-3">
							  <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="grasa" id="grasa">
							</div>
	  					</div>
	  					<div class="col my-4">
	  						<label  class="title-label">Ph</label>
	  						<div class="input-group input-group-sm mb-3">
							  <input type="number" min="0" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" step="any" name="ph" id="ph">
							</div>
	  					</div>
	  				</div>
	  			</fieldset>			
	  		</div>
	  		--}}
	  		<div class="col">
    			<label class="title-label">Nutrición General</label>
    			<fieldset class="block-fieldset">
    				<div class="row">
    					<div class="col mb-2">
    						<label  class="title-label">Concentrado</label>
							<select class="select2bs4 select2-hidden-accessible" multiple="multiple" data-placeholder="Seleccione una o varias opciones"  style="width: 100%;" tabindex="-1" aria-hidden="true" name="alimento_gen[]" id="alimento_gen">
								
 								@foreach($concentrados as $group => $concentrado)
 									<optgroup label="{{$group}}">
 										@foreach($concentrado as $producto)
 											<option value="{{$producto->nombre_producto}}">{{$producto->nombre_producto}} ({{$producto->stock}} {{$producto->unidad}})</option>
 										@endforeach	
 									</optgroup>	
  							@endforeach
    					</select>
    					</div>
    					<div class="col mb-2">
    						<label  class="title-label">Cantidad (Kg)</label>
		            <input  class="form-control" type="text" name="cant_gen" id="cant_gen" placeholder="Introduzca uno o varias cantidades" value="" > 
    					</div>
    				</div>
    			</fieldset>
    		</div> 			

	  	</div>
      	<div class="row">
      		<div class="col my-3">
      			<label class="title-label">Datos de Registros</label>
      			<fieldset class="block-fieldset">
      				<div class="row">
      					<div class="col my-2">
      						<label class="title-label">Fecha Registro</label>
      						<div class="input-group input-group-sm mb-3">
								<input type="date" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="fecha" id="fecha" max="{{$fechaHoy}}" readonly="false">
							</div>
      					</div>
      					<div class="col my-2 oculto">
      						<label class="title-label">Lote de Ordeño</label>
      						<select class="form-select" aria-label="Default select example" name="lprod" id="lprod">
									  <option selected>Seleccione una opción</option>
									  @foreach($loteOrdeno as $lote)	
									  	<option value="{{$lote->id_lote}}">{{$lote->nombre_lote}}</option>
									  @endforeach
									</select>
      					</div>

      					<div class="col my-2">
      						<label class="title-label">Potrero</label>
      						<select class="form-select" aria-label="Default select example" name="potrero" id="potrero">
								  	<option selected>Seleccione una opción</option>
									  @foreach($potreros as $potrero)	
									  	<option value="{{$potrero->id}}">{{$potrero->nombre}}</option>
									  @endforeach
									</select>
      					</div>
      				</div>	
      			</fieldset>
      		</div>
      	</div>
    
      	<div class="row">
      		<div class="col my-2">
      			<fieldset class="block-fieldset">
      				<div class="row">
      					<div class="col oculto">
		  						<label  class="title-label">Id</label>
			  						<div class="input-group input-group-sm mb-3">
									  <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" step="any" name="id" id="id" readonly="true">
									</div>
		  					</div>

      					<div class="col">
			  						<label  class="title-label">Serie</label>
			  					<div class="input-group input-group-sm mb-3">
									  <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" step="any" name="serie" id="serie" readonly="true">
									</div>
	  						</div>
		  					<div class="col">
		  						<label  class="title-label">Nutrición</label>
									<select class="select2bs4 select2-hidden-accessible" multiple="multiple" data-placeholder="Seleccione una o varias opciones"  style="width: 100%;" tabindex="-1" aria-hidden="true" name="alimento[]" id="alimento">
										
		 								@foreach($concentrados as $group => $concentrado)
		 									<optgroup label="{{$group}}">
		 										@foreach($concentrado as $producto)
		 											<option value="{{$producto->nombre_producto}}">{{$producto->nombre_producto}} ({{$producto->stock}} {{$producto->unidad}})</option>
		 										@endforeach	
		 									</optgroup>	
		  							@endforeach
	      					</select>
		  					</div>

		  					<div class="col">
		  						<label  class="title-label">Cantidad (Kg)</label>
				            <input  class="form-control cant_esp" type="text" name="cant_esp" id="cant_esp" placeholder="Introduzca uno o varias cantidades" value=""> 
		  					</div>

		  					<div class="col">
		  						<label  class="title-label">Pezones Activo</label>
		  						<input class="form-control" id="pezonesactivo" type="number" name="pezonesactivo" min="0" pattern="^[0-9]+" step="any" placeholder="0">
		  					</div>
	  					<div class="col">
	  						<label  class="title-label">Producción AM</label>
	  						<input class="form-control" id="prodam" type="number" name="prodam" min="0" pattern="^[0-9]+" step="any" placeholder="0">
	  					</div>
	  					<div class="col">
	  						<label  class="title-label">Producción PM</label>
	  						<input class="form-control" id="prodpm" type="number" name="prodpm" min="0" pattern="^[0-9]+" step="any" placeholder="0">
	  					</div>
	  					<div class="col">
	  						<label  class="title-label">Producción Total</label>
	  						<input class="form-control" id="prodtotal" type="number" name="prodtotal" min="0" pattern="^[0-9]+" step="any" placeholder="0" readonly="true">
	  					</div>
      			</div>
      			<div class="row">
      				<div class="col mb-2">
      					 <input class="form-control" id="obser" type="text" name="obser" placeholder="Observación" style=" margin-right:auto; margin-left:auto;">
      				</div>
      			</div>
      			</fieldset>
      		</div>
      	</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal"> <i class="fas fa-window-close"></i> Cerrar</button>
        <button type="submit" class="btn alert-success"><i class="far fa-save"></i> Guardar</button>
      </div>
    </div>
    </form>
  </div>
</div>






@stop

@section('css')
<!-- CSS only -->

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	
	<link rel="stylesheet" href="/select2/css/select2.min.css">

  <link rel="stylesheet" href="/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
	<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">  
	
	<link rel="stylesheet" href="/css/admin_custom.css">


@stop

@section('js')

	
	<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 

	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
	
	<!-- JavaScript Bundle with Popper -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	


	<script src="http://momentjs.com/downloads/moment.min.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
	<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
	<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>


	{!! Html::script('js/jquery-3.5.1.min.js')!!}
	{!! Html::script('select2/js/select2.full.min.js')!!}
	{!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}
	{!! Html::script('js/bootstrap-tagsinput.min.js')!!}
	{!! Html::script('js/dropdown.js')!!}
	{!! Html::script('js/sweetalert2.js')!!}	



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


	@if(session('msj'))
		<script>
			Swal.fire({
				title: '¡Registro de Pesaje Lactancia!',
				text:  'Registro guardado Satisfactoriamente',
				icon:  'success',
				allowOutsideClick: false
			})
		</script>
	@endif

	@if(session('alim')=='cantgen')
		<script>
			Swal.fire({
				title: 'Oops! Algo no ha salido bien',
				text:  'El número de alimentos seleccionados no coincide con el número de cantidades introducidas',
				icon:  'warning',
				allowOutsideClick: false
			})
		</script>
	@endif

	@if(session('alim')=='dif')
		<script>
			Swal.fire({
				title: 'Oops! Algo no ha salido bien',
				text:  'El número de alimentos seleccionados no coincide con el número de cantidades introducidas',
				icon:  'warning',
				allowOutsideClick: false
			})
		</script>
	@endif

	'alim','dif'


	@error('id')
		<script>
			Swal.fire({
				title: 'Oops! Algo no ha salido bien',
				text:  'Por favor, verifica que se haya seleccionado al menos serie y vuelve intentarlo',
				icon:  'warning',
				allowOutsideClick: false
			})
		</script>
	@enderror

	@error('fecha')
		<script>
			Swal.fire({
				title: 'Oops! Algo no ha salido bien',
				text:  'Por favor, seleccione un valor para el campo fecha y vuelve intentarlo',
				icon:  'warning',
				allowOutsideClick: false
			})
		</script>
	@enderror

	@error('humedad')
		<script>
			Swal.fire({
				title: 'Oops! Algo no ha salido bien',
				text:  'Por favor, agrege un valor para el campo Humedad y vuelve intentarlo',
				icon:  'warning',
				allowOutsideClick: false
			})
		</script>
	@enderror
	@error('ph')
		<script>
			Swal.fire({
				title: 'Oops! Algo no ha salido bien',
				text:  'Por favor, agrege un valor para el campo Ph y vuelve intentarlo',
				icon:  'warning',
				allowOutsideClick: false
			})
		</script>
	@enderror
	@error('grasa')
		<script>
			Swal.fire({
				title: 'Oops! Algo no ha salido bien',
				text:  'Por favor, agrege un valor para el campo Grasa y vuelve intentarlo',
				icon:  'warning',
				allowOutsideClick: false
			})
		</script>
	@enderror

	@error('temperatura')
		<script>
			Swal.fire({
				title: 'Oops! Algo no ha salido bien',
				text:  'Por favor, agrege un valor para el campo Temperatura y vuelve intentarlo',
				icon:  'warning',
				allowOutsideClick: false
			})
		</script>
	@enderror

	@error('potrero')
		<script>
			Swal.fire({
				title: 'Oops! Algo no ha salido bien',
				text:  'Por favor, seleccione un valor para el campo Potrero y vuelve intentarlo',
				icon:  'warning',
				allowOutsideClick: false
			})
		</script>
	@enderror


	@if(session('lprod'))
		<script>
			Swal.fire({
				title: 'Oops! Algo no ha salido bien',
				text:  'Por favor, seleccione un valor para el campo Lote de Ordeño y vuelve intentarlo',
				icon:  'warning',
				allowOutsideClick: false
			})
		</script>
	@endif

	@if(session('error')=='lote')
		<script>
			Swal.fire({
				title: 'Oops! Algo no ha salido bien',
				text:  'El Lote seleccionado no pertenece a la categoría de ordeño, por favor, consulte con su administrador de sistemas',
				icon:  'success',
				allowOutsideClick: false
			})
		</script>
	@endif

	@error('prodpm')
		<script>
			Swal.fire({
				title: 'Oops! Algo no ha salido bien',
				text:  'Por favor, agrege un valor para el campo Produción PM y vuelve intentarlo',
				icon:  'warning',
				allowOutsideClick: false
			})
		</script>
	@enderror

	@error('prodam')
		<script>
			Swal.fire({
				title: 'Oops! Algo no ha salido bien',
				text:  'Por favor, agrege un valor para el campo Produción AM y vuelve intentarlo',
				icon:  'warning',
				allowOutsideClick: false
			})
		</script>
	@enderror

	@error('pezonesactivo')
		<script>
			Swal.fire({
				title: 'Oops! Algo no ha salido bien',
				text:  'Por favor, agrege un valor para el campo Pesones Activos y vuelve intentarlo',
				icon:  'warning',
				allowOutsideClick: false
			})
		</script>
	@enderror

	@error('alimento')
		<script>
			Swal.fire({
				title: 'Oops! Algo no ha salido bien',
				text:  'Por favor, agrege un valor para el campo Alimento y vuelve intentarlo',
				icon:  'warning',
				allowOutsideClick: false
			})
		</script>
	@enderror

	@error('cantidad')
		<script>
			Swal.fire({
				title: 'Oops! Algo no ha salido bien',
				text:  'Por favor, agrege un valor para el campo Cantidad y vuelve intentarlo',
				icon:  'warning',
				allowOutsideClick: false
			})
		</script>
	@enderror
	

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
	    $(document).ready(function(){
	      $("#chipt_id").on("keyup", function() {
	        var value = $(this).val().toLowerCase();
	        $("#resultTable tbody tr").filter(function() {
	          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
	        });
	      });
	    });
	</script>
	
	<script>
		$('#prodam').on('change', function() {

		    var lt_am = parseFloat($('#prodam').val()); 
		    var lt_pm = parseFloat($('#prodpm').val()); 
		    var lt_total = (lt_am + lt_pm);

		   
		    if ( (lt_total< 0) ) {
		        Swal.fire({
		                text:'Se sugiere revisar la información ingresada',
		                icon: 'error',
		                title:'Litros totales en deficit'
		            });
		    } else {
		        $('#prodtotal').val(lt_total);    
		    }
    
		}); 

		$('#prodpm').on('change', function() {

		    var lt_am = parseFloat($('#prodam').val()); 
		    var lt_pm = parseFloat($('#prodpm').val()); 
		    var lt_total = (lt_am + lt_pm);

		   
		    if ( (lt_total< 0) ) {
		        Swal.fire({
		                text:'Se sugiere revisar la información ingresada',
		                icon: 'error',
		                title:'Litros totales en deficit'
		            });
		    } else {
		        $('#prodtotal').val(lt_total);    
		    }
    
		}); 
	</script>

	<script>
		
		$(document).on("click", ".modalsal" ,function () {
			
		

     	$('.select2bs4').select2({
        	theme: 'bootstrap4',
    	});
   
      let prodRebanho= @json($prodRebanho);



      //Variables desde el foreach
      var id            = $(this).attr('data-item-id');  
      var serie         = $(this).attr('data-item-serie');
      var tipoDia       = $(this).attr('data-item-dia_tipo');
			var humedad       = $(this).attr('data-item-humedad')	
      var temperatura   = $(this).attr('data-item-temperatura');	
      var fecha   	    = $(this).attr('data-item-fecha');
      var potrero   	  = $(this).attr('data-item-potrero');
      var lote   	  	  = $(this).attr('data-item-lote');
      var alimento_esp  = $(this).attr('data-item-product_esp');
      var cant_esp   	  = $(this).attr('data-item-cant_esp');

  		var alimento_gen  = $(this).attr('data-item-product_gen');
  		var cant_gen   	  = $(this).attr('data-item-cant_gen');

      var pezones   	  = $(this).attr('data-item-pezones');
      var prodam   	  = $(this).attr('data-item-prod_am');
      var prodpm   	  = $(this).attr('data-item-prod_pm');
      var obser  			= $(this).attr('data-item-obser');
      var prodtotal 	= $(this).attr('data-item-prod_total');

		

      	
      $("#id").val(id);	
      $("#serie").val(serie);
      $("#humedad").val(humedad);
      $("#temperatura").val(temperatura);
      $("#fecha").val(fecha);
      $("#potrero").val(potrero);
      $("#lprod").val(lote);
      $("#alimento").val(alimento);

      $("#pezonesactivo").val(pezones);
      $("#prodam").val(prodam);
      $("#prodpm").val(prodpm);
      $("#prodtotal").val(prodtotal);
      $("#obser").val(obser);

      //Bloquea el campo que ya tiene estatus 1 

     

      //Alimento especifico
      if(!(alimento_esp == null)){

  			let arrAliEsp = alimento_esp.split(','); 
      	$("#alimento").val(arrAliEsp).trigger('change');	
      	$(".cant_esp").val(cant_esp);
     
			}
     

      //Alimento General
      if(!(alimento_gen == null )){
				let arrAliGen = alimento_gen.split(','); 
  			$('#alimento_gen').val(arrAliGen).trigger('change');
  			$('#cant_gen').val(cant_gen);
  			
			}


      if(tipoDia=="SOL"){

      	radiobtn = document.getElementById("tipodias3");
				radiobtn.checked = true;

      }
      
      if(tipoDia=="LLU"){

      	radiobtn = document.getElementById("tipodias1");
				radiobtn.checked = true;

      }

      if(tipoDia=="NUB"){

      	radiobtn = document.getElementById("tipodias2");
				radiobtn.checked = true;
      }
	
      loteid = parseInt(lote);	
      
      let filters = {
			  fecha: [fecha],
			  lote_id: [loteid],
			};

			function multiFilter(array, filters) {
			  let filterKeys = Object.keys(filters);
			  return array.filter((item) => filterKeys.every((key) => (filters[key].indexOf(item[key]) !== -1)));
			}
			
			let arrProdRebanho = multiFilter(prodRebanho, filters);

			//Obtenemos los valores de la grasa y el php
			var grasa_percent = arrProdRebanho[0].grasa_percent;
			var ph 						= arrProdRebanho[0].ph;

      $("#grasa").val(grasa_percent);
      $("#ph").val(ph);

     
  }); 
	</script>
		
@stop
