@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')
 
<div class="container">
	
	<div class="row">
		<div class="col my-2">
			<a href="{{route('operation_prodmilk',$finca->id_finca)}}" class="btn btn-warning"><i class="fas fa-arrow-left"></i> Volver</a>	
		</div>
	</div>

	<div class="row">
		<div class="col">
			<form action="{{ route ('save_op_produccion_register', $finca->id_finca) }}" method="POST">
			@csrf 
			<div class="card">
        <div class="card-header">
          <h3 class="card-title">Producción Diaria de Leche</h3>
        </div>
	              
              <!-- /.card-header -->
              <div class="card-body">

	              <fieldset class="block-fieldset">
		        				<div class="row">
						       		<div class="col">
						       			<label for="check_in" class="title-header">Fecha Registro:</label>
						       				<input  class="form-control text-input" id="fecha" type="date" name="fecha" value="">
					    				</div>	
					    						
			    						<div class="col">
			    							<label for="check_in" class="title-header">Destino:</label>
			    			
			    							<div class="form-check">
							  					<input class="form-check-input" type="radio" name="destino" id="flexRadioDefault3" value="Tanque" checked>
							  					<label class="form-check-label" for="flexRadioDefault3">
							    					Tanque
							  					</label>
												</div>


			    							<div class="form-check">
								  				<input class="form-check-input" type="radio" name="destino" id="flexRadioDefault1" value="Venta" disabled>
								  				<label class="form-check-label" for="flexRadioDefault1">
								    			Venta - Cliente
								  				</label>
												</div>

												<div class="form-check">
												  <input class="form-check-input" type="radio" name="destino" id="flexRadioDefault2" value="Quesera" disabled>
												  <label class="form-check-label" for="flexRadioDefault2">
												    Quesera
												  </label>
												</div>
			    						</div>
		    						</div>
	    					</fieldset>

    						<fieldset class="block-fieldset my-2">
			    			<div class="row my-2">
			    				<div class="col">
				    				<label class="col-form-label title-header">Sala de Ordeño:</label>
				    				<div class="input-group">
				    				<select class="form-select" aria-label="Default select example" name="salaordenho" id="salaordenho">

									  {{--<option selected value="">Seleccione una opción</option> --}}
									  @foreach($salaOrdenho as $item)
									  	<option value="{{$item->nombre}}">{{$item->nombre}}</option>
									  @endforeach
									</select>
				    				</div>
				    			</div>
				    			<div class="col">
				    				<label class="col-form-label title-header">Tanque:</label>	
				    				<div class="input-group">
				    				
				    				<select class="form-select" aria-label="Default select example" name="tanque" id="taque">
									  {{--<option selected value="">Seleccione una opción</option>--}}
									  @foreach($tanque as $item)
									  	<option value="{{$item->id}}">{{$item->nombre}}</option>
									  @endforeach
									</select>
				    				</div>	
				    			</div>	
			    			</div>	
			    			</fieldset>
 
 								<fieldset class="block-fieldset my-2">
				    			{{--  
				    			<div class="row">
				    				<div class="col">
				    				<label class="col-form-label title-header">% Grasa:</label>
				    				<div class="input-group">
										<input  class="form-control" id="grasa" type="number" name="grasa" min="0" step="any" placeholder="Porcentaje Grasa" value="0">		
											</div>
				    				</div>
				    				<div class="col">
				    				<label class="col-form-label title-header">Ph:</label>
				    				<div class="input-group">
										<input  class="form-control" id="ph" type="number" name="ph" min="0" step="any" placeholder="Ph" value="0">		
											</div>
				    				</div>
				    				<div class="col">
				    				<label class="col-form-label title-header">Temperatura (°C):</label>
				    				<div class="input-group">
										<input  class="form-control" id="temperatura" type="number" name="temperatura" min="0" step="any" placeholder="Temperatura" value="0">		
											</div>
				    				</div>
				    				<div class="col">
				    				<label class="col-form-label title-header">Costo por Litro:</label>
				    				<div class="input-group">
										<input  class="form-control" id="costlt" type="number" name="costlt" min="0" step="any" placeholder="Costo por Litro" value="0">		
											</div>
				    				</div>
				    			</div>
				    			--}}
				    			<div class="row my-2">
				    				<div class="col">
				    				<label class="col-form-label title-header">Prod. AM</label>
				    				<div class="input-group">
										<input  class="form-control" id="lam" type="number" name="lam" min="0" step="any" placeholder="Producción AM" value="">		
									</div>
				    				</div>
				    				<div class="col">
				    				<label class="col-form-label title-header">Prod. PM</label>
				    				<div class="input-group">
										<input  class="form-control" id="lpm" type="number" name="lpm" min="0" step="any" placeholder="Producción PM" value="">		
									</div>
				    				</div>

				    				<div class="col">
					    				<label class="col-form-label title-header">Leche Cría AM (L)</label>
					    				<div class="input-group">
											<input  class="form-control" id="lcrias_am" type="number" name="lcrias_am" min="0" step="any" placeholder="Litros para Crías AM" value="">		
										</div>
				    				</div>
				    				<div class="col">
					    				<label class="col-form-label title-header">Leche Cría PM (L)</label>
					    				<div class="input-group">
											<input  class="form-control" id="lcrias_pm" type="number" name="lcrias_pm" min="0" step="any" placeholder="Litros para Crías PM" value="">		
										</div>
				    				</div>

				    				<div class="col">
				    				<label class="col-form-label title-header">Prod Total (L)</label>
				    				<div class="input-group">
										<input  class="form-control" id="lttotales" type="number" name="lttotales" min="0" step="any" placeholder="Litros Totales" value="0" readonly="true">		
									</div>
				    				</div>	
				    			</div>
				    		</fieldset>

				    		<fieldset class="block-fieldset my-2">
				    			<div class="row">
				    				<div class="col">
				    				<label class="col-form-label title-header">Entrada (L)</label>
				    				<div class="input-group">
										<input  class="form-control" id="lentrada" type="number" name="lentrada" min="0" step="any" placeholder="Listro de Entrada" value="0" readonly="true">		
									</div>
				    			</div>
				    			<div class="col">
				    				<label class="col-form-label title-header">Capacidad Tanque (L)</label>
				    				<div class="input-group">
										<input  class="form-control" id="capacidad" type="number" name="capacidad" min="0" step="any" placeholder="Capacidad del Tanque" value="0" readonly="true">		
									</div>
				    			</div>
				    			<div class="col">
				    				<label class="col-form-label title-header">Leche Disponible en Tanque (L)</label>
				    				<div class="input-group">
										<input  class="form-control" id="queda" type="number" name="queda" min="0" step="any" placeholder="0" value="0" readonly="true">		
									</div>
				    			</div>
				    			
				    			<div class="col">
				    				<label class="col-form-label title-header">Capacidad Disponible Tanque (L)</label>
				    				<div class="input-group">
										<input  class="form-control" id="capacidaddisponible" type="number" name="capacidaddisponible" min="0" step="any" placeholder="Capacidad del Tanque" value="0" readonly="true">		
									</div>

				    			</div>
				    		</fieldset>	

              </div>
              <!-- /.card-body -->
              

              <div class="card-footer clearfix">

              	<button type="submit" class="btn alert-success float-right"><i class="fas fa-save"></i> Registrar</button>
              </div>
        </div> <!--Col2 -->
      	</form>	
		</div>
	</div>



</div>
	


@stop

@section('css')
<!-- CSS only -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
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
 	{!! Html::script('js/dropdown.js')!!}
  {!! Html::script('js/sweetalert2.js')!!}	

  <script src="http://momentjs.com/downloads/moment.min.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
	<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
	<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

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

	@if(session('msj')=='queda')
  	<script>
  		Swal.fire({
			title: '¡Tanque sin disponibilidad!',
			text:  'Está entregando una cantidad que supera la disponibilidad del tanque',
			icon:  'error',
			allowOutsideClick: false
		})
  	</script>
	@endif

	@if(session('prod')=='nulo')
	  	<script>
	  		Swal.fire({
				title: '¡Oops!, Algo no está bien',
				text:  'Para crear el registro de producción, los campos AM y PM deben contener un valor. Por favor, revísalos y vuelve a intentarlo.',
				icon:  'error',
				allowOutsideClick: false
			})
	  	</script>
	@endif

	@if (session('mensaje')=='error')
  <script>
    Swal.fire({
      text:'Valide nuevamente los parámetros introducidos o consulte con su administrador',
      icon: 'error',
      title:'Algo inesperado ha ocurrido',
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

	@if (session('tanque')=='sindispon')
	  <script>
	  	Swal.fire({
          title:'Se sugiere revisar la información ingresada',
          icon: 'info',
          text:'El registro de producción a ingresar supera la capacidad del Tanque, se sugiere realizar una salida o seleccionar un tanque diferente para crear el registro',
          allowOutsideClick: false
      });
	  </script>
	@endif


	<!--Mensaje cuando se elimina un registro --> 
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

	<!-- Calculo de Litros de Producción-->
	<script>

	$('#lam').on('change', function() {
	    var lt_am = parseFloat($("#lam").val()); 
	    var lt_pm = parseFloat($("#lpm").val()); 
	    
	    var lt_cria_am = parseFloat($("#lcrias_am").val());
	    var lt_cria_pm = parseFloat($("#lcrias_pm").val()); 
	    
	    var lt_disponible = parseFloat($("#queda").val());
	    var capacidad 	  = parseFloat($("#capacidad").val());
	    var capacidaddispon 	  = parseFloat($("#capacidaddisponible").val());

	    if (isNaN(lt_am)) {
				lt_am = 0;
			}
			if (isNaN(lt_pm)) {
				lt_pm = 0;
			}

			if (isNaN(lt_cria_am)) {
				lt_cria_am = 0;
			}
			if (isNaN(lt_cria_pm)) {
				lt_cria_pm = 0;
			}

	    var lt_total = (lt_am + lt_pm + lt_cria_am + lt_cria_pm);
	    var entrada  = (lt_am + lt_pm);

	    var dispo_entrada = (lt_disponible + entrada);

	    $("#lttotales").val(lt_total);
	    $("#lentrada").val(entrada);
	    
	    
	 
	    if ( (entrada > capacidaddispon) ) {
	        Swal.fire({
              title:'¡Oops! Algo no está bien',
              icon: 'info',
              text:'El registro de producción a ingresar supera la capacidad del Tanque, se sugiere realizar una salida o seleccionar un tanque diferente para crear el registro'
          });
	    } 
	            
	    
    
	}); 

	$('#lpm').on('change', function() {
	    
	    var lt_am = parseFloat($("#lam").val()); 
	    var lt_pm = parseFloat($("#lpm").val()); 

	    var lt_cria_am = parseFloat($("#lcrias_am").val());
	    var lt_cria_pm = parseFloat($("#lcrias_pm").val()); 
	    
	    var lt_disponible = parseFloat($("#queda").val());
	    var capacidad 	  = parseFloat($("#capacidad").val());
	    var capacidaddispon 	  = parseFloat($("#capacidaddisponible").val());

	    if (isNaN(lt_am)) {
				lt_am = 0;
			}
			if (isNaN(lt_pm)) {
				lt_pm = 0;
			}

			if (isNaN(lt_cria_am)) {
				lt_cria_am = 0;
			}
			if (isNaN(lt_cria_pm)) {
				lt_cria_pm = 0;
			}

	    var lt_total = (lt_am + lt_pm + lt_cria_am + lt_cria_pm);
		
			var entrada  = (lt_am + lt_pm);

			var dispo_entrada = (lt_disponible + entrada); 

	  	$("#lttotales").val(lt_total);
			$("#lentrada").val(entrada);
	    
	    if ( (entrada > capacidaddispon ) ) {
	        Swal.fire({
              title:'¡Oops! Algo no está bien',
              icon: 'info',
              text:'El registro de producción a ingresar supera la capacidad del Tanque, se sugiere realizar una salida o seleccionar un tanque diferente para crear el registro'
          });
	    } 
    
	});

	$('#lcrias_am').on('change', function() {
	    var lt_am = parseFloat($("#lam").val()); 
	    var lt_pm = parseFloat($("#lpm").val()); 

	    var lt_cria_am = parseFloat($("#lcrias_am").val());
	    var lt_cria_pm = parseFloat($("#lcrias_pm").val()); 
	    
	    var lt_disponible = parseFloat($("#queda").val());
	    var capacidad 	  = parseFloat($("#capacidad").val());

	    var capacidaddispon 	  = parseFloat($("#capacidaddisponible").val());

	    if (isNaN(lt_am)) {
				lt_am = 0;
			}
			if (isNaN(lt_pm)) {
				lt_pm = 0;
			}

			if (isNaN(lt_cria_am)) {
				lt_cria_am = 0;
			}
			if (isNaN(lt_cria_pm)) {
				lt_cria_pm = 0;
			}


	    var lt_total = (lt_am + lt_pm + lt_cria_am + lt_cria_pm);
	    var entrada  = (lt_am + lt_pm);
	    var dispo_entrada = (lt_disponible + entrada); 

	    $("#lttotales").val(lt_total);
			$("#lentrada").val(entrada);

	    if ( (entrada > capacidaddispon) ) {
	        Swal.fire({
              title:'¡Oops! Algo no está bien',
              icon: 'info',
              text:'El registro de producción a ingresar supera la capacidad del Tanque, se sugiere realizar una salida o seleccionar un tanque diferente para crear el registro'
          });
	    } 
	}); 

	$('#lcrias_pm').on('change', function() {
	    var lt_am = parseFloat($("#lam").val()); 
	    var lt_pm = parseFloat($("#lpm").val());

	    var lt_cria_am = parseFloat($("#lcrias_am").val());
	    var lt_cria_pm = parseFloat($("#lcrias_pm").val()); 
	    
	    var lt_disponible = parseFloat($("#queda").val());
	    var capacidad 	  = parseFloat($("#capacidad").val());

	    var capacidaddispon 	  = parseFloat($("#capacidaddisponible").val());

	    if (isNaN(lt_am)) {
				lt_am = 0;
			}
			if (isNaN(lt_pm)) {
				lt_pm = 0;
			}

			if (isNaN(lt_cria_am)) {
				lt_cria_am = 0;
			}
			if (isNaN(lt_cria_pm)) {
				lt_cria_pm = 0;
			}

	    var lt_total = (lt_am + lt_pm + lt_cria_am + lt_cria_pm);
	    
	    var entrada  = (lt_am + lt_pm);
	    
	    var dispo_entrada = (lt_disponible + entrada); 

	    $("#lttotales").val(lt_total);
		  $("#lentrada").val(entrada);


	    if ( (entrada > capacidaddispon )) {
	        Swal.fire({
              title:'¡Oops! Algo no está bien',
              icon: 'info',
              text:'El registro de producción a ingresar supera la capacidad del Tanque, se sugiere realizar una salida o seleccionar un tanque diferente para crear el registro'
          });
	    } 
	}); 
	</script>

	<!--Carga el stock del tanque seleccionado -->
	<script>

	$('#taque').change(function(event){

	var finca_id = @json($finca->id_finca);	
	
    $.get(`/home/sisga-admin/finca/`+finca_id+`/tanque/${event.target.value}`, function(resp,id){
    	
	        //Variables de la consulta
	        var tanque_id       = resp[0].id;
	        var capacidad   	  = resp[0].capacidad;
	        var queda       	  = resp[0].queda;
	        var capdispon       = (capacidad - queda);

	      	$("#capacidad").val(capacidad);   
	    		$("#queda").val(queda);
	    		$("#capacidaddisponible").val(capdispon);

    	}); 
	});

	$('#taque').trigger('change');
	</script>
@stop
