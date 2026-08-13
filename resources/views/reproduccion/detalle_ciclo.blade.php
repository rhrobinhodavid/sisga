@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">	
	

@foreach($lotemonta as $monta)
	<div class="row">
		<div class="col-md-12 my-4"> <!-- Col1 -->
			<div class="card">

	            @if(session('msj'))
		 			<div class="alert alert-success alert-dismissible fade show" role="alert">
				  		<strong>¡Felicidades!</strong> {{ session('msj') }}
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
						</button>
					</div>
		 		@endif
	            @error('id')
	              <div class="alert alert-warning alert-dismissible fade show" role="alert">
	                <span>
	                  <strong>¡Atención! </strong>Debe seleccionar al menos un Nro. de Serie.
	                </span>
	                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
	                  <span aria-hidden="true">&times;</span>
	                </button>
	              </div>
	            @enderror
	            <div class="card-header">
	            	<div class="row">
		            	<div class="col-9">
		               		<h3 class="card-title title-header">Lote de Monta: {{$monta->nombre_lote}}</h3>
		               	</div>
		               	<div class="col-3" style="text-align: end;">
		               		<div class="card-tools">
								<form method="GET" action="{{route('ciclo.detalle', [$finca->id_finca, $temp_reprod->id, $ciclo->id_ciclo]) }}" role="search">
									<div class="card-tools search-table">
									<div class="input-group input-group-sm" style="width: 185px;">
										<input type="text" name="serie" id="buscaserie" class="form-control float-right" placeholder="Buscar serie...">
										<div class="input-group-append">
											<button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
										</div>
									</div>
									</div>
								</form>
							</div>
		               		
	                	</div>
                	</div>	
	            </div>
	              <!-- /.card-header -->
	           	<div class="card-body table-responsive p-0" style="height: 300px;">
	            <table class="table table-hover text-nowrap table-head-fixed text-nowrap">
                  	<thead>
	                    <tr>
	                    	{{--@if ($validaBoton)--}}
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
				                {{--@endif--}}  
	                      <th style="width: 10%;">Serie</th>
	                      <th>Sexo</th>
	                      <th>Fec. Ingreso</th>
	                      <th>Tipología E.</th>
	                      <th>Tipología S.</th>
	                      <th>Tipología A.</th>
	                      <th>Peso</th>
	                      <th>Acción</th>
	                    </tr>
                 	</thead>
	                <tbody>
	                  	@foreach($seriesparareproduccion as $item)
	                  	<!--Sólo mostrará las series activas en la monta -->
	                  	@if($item->activo==1)
	                    	<tr>
	                    		@if($item->id_lotemonta == $monta->id_lotemonta)
	                    	{{--@if ($validaBoton)--}}
		                    	<td style="width: 5%;text-align: center;">
				                    <div class="form-check">        
				                      <input 
				                        class="form-check-input idserie" 
				                        type="checkbox" 
				                        value="{{ $item->id_serie }}" id="id_serie"
				                        name="id[]">
				                    </div>  
			                  	</td> 
			                  {{--@endif--}}
		                      <td>{{ $item->serie }}</td>
		                      <td>{!! $item->sexo?"Macho":"Hembra" !!}</td>
		                      <td>{!! $item->fecreg!==null? \Carbon\Carbon::parse($item->fecreg)->format('d-m-Y') :"" !!}</td>
		                      <td>{{ $item->nombre_tipologia }}</td>
		                      <td>{{ $item->tipologia_salida }}</td>
		                      <td>{{ $item->tipoactual }}</td>
		                      <td><span class="tag tag-success">{{$item->pesoactual}}</span></td>
	                      	<td>	
	                      	@if($temp_reprod->fecdefcierre==null)
	                      		<form action="{{route('seriemonta.eliminar',[$finca->id_finca, $temp_reprod->id, $ciclo->id_ciclo, $item->id_serie]) }}" class="d-inline form-delete" method="POST">
							    @method('DELETE')
							    @csrf
					              	<button type="submit" class="btn btn-danger btn-sm ">
										<i class="fas fa-trash-alt" title="Eliminar serie de la Monta"></i>
					               	</button>
						        </form> 
						        <!--Aquí llamaremos un modal -->
						        @if (  ($item->activo==1) )   	
						         	<button type="submit" class="btn btn-success btn-sm repaso-modal" data-bs-toggle="modal" data-bs-target="#repasoModal" data-repaso-idserie="{{$item->id_serie}}">
										<i class="fas fa-solid fa-arrow-right" title="Finalizar Monta"></i>
						            </button>
						        @endif   	
						            
	                      		@if ($item->sexo == 0)
		                      	<div class="btn-group dropend">
			            			<button type="button" class="btn dropdown-toggle mr-2" data-toggle="dropdown" aria-expanded="false">
						            	<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-list" viewBox="0 0 16 16">
										  		<path fill-rule="evenodd" d="M2.5 11.5A.5.5 0 0 1 3 11h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4A.5.5 0 0 1 3 7h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4A.5.5 0 0 1 3 3h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/>
													</svg>
			            			</button>
				                    <div class="dropdown-menu" style="">
				                    	<a class="dropdown-item" href="{{route('celos',[$finca->id_finca, $temp_reprod->id, $ciclo->id_ciclo, $item->id_serie ])}}">R. Celo
				                    	</a>
				                    	
					                    <a class="dropdown-item" href="{{route('servicio',[$finca->id_finca, $temp_reprod->id, $ciclo->id_ciclo, $item->id_serie ])}}">R. Servicio</a>

					                    <div class="dropdown-divider"></div>
					                    <a class="dropdown-item" href="{{route('palpacion',[$finca->id_finca, $temp_reprod->id, $ciclo->id_ciclo, $item->id_serie ])}}">R. Palpaciones</a>
					                      <div class="dropdown-divider"></div>
					                    <a class="dropdown-item" href="{{route('prenez',[$finca->id_finca, $temp_reprod->id, $ciclo->id_ciclo, $item->id_serie ])}}">R. Preñez</a>
					                    <a class="dropdown-item" href="{{route('parto',[$finca->id_finca, $temp_reprod->id, $ciclo->id_ciclo, $item->id_serie ])}}">R. Parto</a>
					                      <div class="dropdown-divider"></div>
					                    <a class="dropdown-item" href="{{route('aborto',[$finca->id_finca, $temp_reprod->id, $ciclo->id_ciclo, $item->id_serie ])}}">R. Aborto</a>
					                    <!--<a class="dropdown-item" href="{{route('partonc',[$finca->id_finca, $temp_reprod->id, $ciclo->id_ciclo, $item->id_serie ])}}">R. Preñez No Culminada</a>-->
				                    </div>
		                		</div>	<!-- /btn-group -->
	                			@endif
	                		@endif  
	                		</td>
	                  			@endif
	                  		</tr>
	                    @endif
	                   @endforeach 
	                </tbody>
	                </table>
	            </div><!-- /.card-body -->
	            <div class="card-footer clearfix">
		            <div class="row">
						<div class="col">
								
							@if($hayMahchos)		
								<!-- Button trigger modal -->
								<button type="button" class="btn alert-danger float-left" data-bs-toggle="modal" data-bs-target="#fintorosModal" title="Retirar Toros del Lote Temporada"><i class="fas fa-solid fa-arrow-down"></i> Retirar Toros</button>
							@endif

						</div>
						<div class="col">
							{{--@if ($validaBoton)--}}
							<!--Aqui va el boton si se comprueba que es un modal-->
							<!--Comprobamos si es una monta de tipo artifical desde el controlador -->
							
							<button type="submit" class="btn alert-success btn-sm float-right modalsal" title="Pasar a Toros" data-bs-toggle="modal" data-bs-target="#cambioLoteModal" data-monta-nombre ="{{$monta->nombre_lote}}" data-monta-id="{{$monta->id_lotemonta}}">
								<i class="fas fa-angle-double-right"></i>
							</button>
							{{--@endif--}}
						</div>
						
		         	</div>
				</div>
	        </div>
		</div>	
	</div>	
@endforeach
 
<div class="row">
	{{-- Aca la Grafica de Cada Lote en la Monta --}}
	<div class="col my-4">
			 <canvas id="myChart"></canvas>
	</div>
</div>


<!-- Aquí comienza el modal -->

<div class="modal fade" id="cambioLoteModal" tabindex="-1" aria-labelledby="cambioLoteModalLabel" aria-hidden="true">
	<div class="modal-dialog">
	  <div class="modal-content">
			<div class="modal-header">
			  <h5 class="modal-title title-header" id="cambioLoteModalLabel">Cambio de Lote de Monta</h5>
			  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>

			<div class="modal-body">
			<form action="{{ route ('lotemonta.cambiar', [$finca->id_finca, $temp_reprod->id, $ciclo->id_ciclo] ) }}" method="POST">
			@csrf
		  	<div class="mb-3">
			  	<div class="row">
			  		<!--Campo oculto con los ids-->
			  		<div class="col oculto">
			  			<input 
                class="form-control idserie" 
                type="text" 
                value="" id="idseries"
                name="series_id">
			  		</div>
				  	<div class="col">
							<div class="form-group">
								<label class="col-form-label title-tipo">Lote de Monta Actual:</label>
									<input 
										class="form-control" 
										id="monta_nombre" 
										type="text" 
										name="monta_nombre"
										readonly="true" 
										value="">   
							</div>
				  	</div>
				  	<div class="col">
              <label class="col-form-label form-group title-tipo">Fec. Ingreso al Lote</label>
                  <div class="input-group mb-3 form-group">
                    <input 
                    type="date" 
                    id="fecreg"
                    name="fecreg"
                    min="{{$ciclo->fechainicialciclo}}" 
                    max="fc"
                    class="form-control" 
                    aria-label="fecharegistro" aria-describedby="basic-addon2"
                    value="">
                  <span class="input-group-text" id="basic-addon2"><i class="fas fa-fw fa-solid fa-calendar"></i></span> 
                </div>  
            </div>
			  	</div>
			  	<div class="row">
						<div class="col">
				  		<div class="form-group">
								<label class="col-form-label title-tipo">Lote de Monta Destino:</label>
								<select class="form-select" size="3" aria-label="size 3 select example" name="lotedestino" id="lotedestino">
									<!--<option selected>Seleccione una Opción</option>-->
									@foreach ($loteMonta_cambio as $item)
										<option value="{{$item->id_lotemonta}}">{{$item->nombre_lote}}</option>	
									@endforeach
								</select>	
				 			</div>
					  </div>
			  	</div>
		  	</div>
		  <div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
				<button type="submit" class="btn btn-primary">Cambiar</button>  		  
		  </div>
		  </form>
	  	</div>
		</div>
  </div>
</div>  
<!-- Aqui termina el modal-->


<!-- Modal Salida de toros-->
<div class="modal fade" id="fintorosModal" tabindex="-100" aria-labelledby="fintorosModalLabel" aria-hidden="true" >
  <div class="modal-dialog">
    <div class="modal-content">
    	<form action="{{ route ('fintorostemp', [$finca->id_finca, $temp_reprod->id, $ciclo->id_ciclo] ) }}" method="POST">
			@csrf  
      <div class="modal-header">
        <h1 class="modal-title fs-5 title-header" id="fintorosModalLabel">Retiro de Machos del Lote Monta</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="col">
          <label class="col-form-label form-group title-tipo">Fecha de Retiro</label>
            <div class="input-group mb-3 form-group">
              <input type="date" id="fecfintoros" name="fecfintoros" min="{{$ciclo->fechainicialciclo}}" max="{{$fechaHoy}}" class="form-control" aria-label="fecfintoros" aria-describedby="basic-addon2" value=""> 
            </div>  
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary">Retirar Toros</button>
      </div>
    	</form>
    </div>
  </div>
</div>

<!-- Fin modal Salida Toro-->

<!-- Aquí comienza el modal de Finalizar repaso -->

<div class="modal fade" id="repasoModal" tabindex="-10" aria-labelledby="repasoModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
	<div class="modal-dialog">
	  <div class="modal-content">
			<div class="modal-header">
		  	<h5 class="modal-title title-header" id="repasoModalLabel">Finalización de Monta</h5>
		  	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
			<form action="{{ route ('finloterepaso.crear', [$finca->id_finca, $temp_reprod->id, $ciclo->id_ciclo] ) }}" method="POST">
			@csrf
		  	
		  	<div class="mb-3">
			  	<div class="row">
			  		<!--Campo oculto con los ids-->
			  		<div class="col oculto">
			  			<input class="form-control idserie" type="text" value="" id="idserierepaso" name="idserierepaso">
			  		</div>
				  	
				  	<div class="col">
              <label class="col-form-label form-group title-tipo">Fecha de Culminación</label>
                <div class="input-group mb-3 form-group">
	                <input type="date" id="fecfinrepaso" name="fecfinrepaso" min="{{$ciclo->fechainicialciclo}}" max="{{$fechaHoy}}" class="form-control" aria-label="fecfinrepaso" aria-describedby="basic-addon2" value="">
                  <span class="input-group-text" id="basic-addon2">
                  	<i class="fas fa-fw fa-solid fa-calendar"></i></span> 
                </div>  
            </div>
			  	</div>
		  	</div>

		  <div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
				<button type="submit" class="btn btn-primary">Finalizar</button>  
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
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.6.0/dist/umd/popper.min.js" integrity="sha384-KsvD1yqQ1/1+IA7gi3P0tyJcT3vR+NdBTt13hSJ2lnve8agRGXTTyNaBYmCR/Nwi" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.min.js" integrity="sha384-nsg8ua9HAw1y0W1btsyWgBklPnCUAFLuTMS2G72MMONqmOymq585AcH49TLBQObG" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
	
		{!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}
   	{!! Html::script('js/jquery-3.5.1.min.js')!!}
  	{!! Html::script('js/dropdown.js')!!}
  	{!! Html::script('js/sweetalert2.js')!!}
  	{!! Html::script('js/metodos.js')!!}  
  	{!! Html::script('js/routes.js')!!}  

	@if (session('mensaje')=='dok')
      <script>
        Swal.fire({
        text:'Las series fueron cambiadas de Lote de Monta satisfactoriamente',
        icon: 'success',
        title:'¡Cambio de Lote de Monta!'
      })
      </script>
    @endif
   	@if (session('mensaje')=='finrepaso')
      <script>
        Swal.fire({
        text:'La serie finalizó su monta satisfactoriamente',
        icon: 'success',
        title:'¡Fin de Lote de Monta!'
      })
      </script>
   @endif

  	@if(session('mensaje')=='ok')
      <script>
        Swal.fire({
        title: '¡Retirado!',
        text:  'Animal Retirado Satisfactoriamente',
        icon:  'success'
      })
      </script>
  	@endif
  	@if (session('mensaje')=='info')
      <script>
        Swal.fire({
        text:'El registro no pudeo ser guardado',
        icon: 'error',
        title:'¡Registro no Salvado!'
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
  @if (session('mensaje')=='nop')
      <script>
        Swal.fire({
        text:'No se puede Registrar Preñez a una Serie Preñada',
        icon: 'error',
        title:'¡Registro de Preñez!'
      })
      </script>
  @endif
  @if (session('msj_pa')=='no_pa')
      <script>
        Swal.fire({
        text:'No se puede realizar un registro de celo, sin parámetros de reproducción',
        icon: 'error',
        title:'¡Finca no posee parámetros de reproducción configurados!'
      })
      </script>
  @endif
  @if (session('info')=='ok')
      <script>
        Swal.fire({
        text:'Esta serie no posee registro de preñez. ¡Por favor! Realice un nuevo registro antes de continuar',
        icon: 'info',
        title:'¡No posee Preñez Registrada!'
      })
      </script>
  @endif
  @if (session('info')=='oka')
      <script>
        Swal.fire({
        text:'Esta serie no posee un registro de preñez reciente. ¡Por favor! Realice un nuevo registro antes de continuar',
        icon: 'info',
        title:'¡No posee Preñez Registrada!'
      })
      </script>
  @endif
  @if (session('info')=='int')
   	<script>
        Swal.fire({
        text:'No se puede registrar un parto donde el Tiempo de Preñez Estimada, es menor al Tiempo de Gestación',
        icon: 'info',
        title:'¡Registro de Parto!'
      })
    </script>
  @endif

  @if (session('infoser')=='ok')
      <script>
        Swal.fire({
        text:'Este Registro de Preñez no tiene un Servicio Registrado',
        icon: 'error',
        title:'¡Registro de Preñez Sin Servicio Previo!'
      })
      </script>
  @endif
  
 	@if(session('celos')=='noregistro')
    <script>
      Swal.fire({
        title: '¡Servicio Sin Celos Registrado!',
        text:  'Esta serie no posee registros de celos. ¡Por favor! Realice un nuevo registro de Celos antes de continuar',
       	icon:  'info',               
 	 		})
    </script>
  @endif

  @if(session('sintoro')=='sintoro')
    <script>
      Swal.fire({
        title: '¡Monta Natural!',
        text:  'Este Lote de Monta no posee Machos Incluidos',
       	icon:  'info',               
 	 		})
    </script>
  @endif

  @if(session('selected')=='serie')
    <script>
      Swal.fire({
        title: '¡No existen series seleccionada!',
        text:  'Debe seleccionar al menos una serie para realizar este cambio',
       	icon:  'info',               
 	 		})
    </script>
  @endif

@if(session('selected')=='fecfinrepaso')
    <script>
      Swal.fire({
        title: '¡Fecha Final en Monta!',
        text:  'Debe al menos ingresar una fecha final de monta, no puede ser un campo vacío',
       	icon:  'info',               
 	 		})
    </script>
@endif

@if(session('otro')=='pre_ft')
	<script>
		Swal.fire({
		  title: '¡Este parto no pudo ser registrado!',
		  text:  'Se sugiere verificar datos de preñez o fecha del último parto para ésta serie',
		  icon:  'info'
		})
	</script>
@endif


  <script>
    $('.form-delete').submit(function(e){
      e.preventDefault();
      Swal.fire({
	      title:'¿Está seguro que desea Retirar la Serie de la Monta?',
	      text:"Este cambio es irreverible",
	      icon: 'warning',
	      showCancelButton: true,
	      confirmButtonColor: '#3085d6',
	      cancelButtonColor: '#d33',
	      confirmButtonText: 'Retirar',
	      cancelButtonText: 'Cancelar',
	      allowOutsideClick: false
    	}).then((result)=>{
      	if (result.value){
        	this.submit();
      	}
   	  })
    }); 
    </script>  

    <script>
    $('.form-trans').submit(function(e){
      var fecus = new Date(document.getElementById('fecus').value);    
      var fecharegistro = new Date(document.getElementById('fecharegistro').value);
      
      if (fecus > fecharegistro) {
        e.preventDefault();
        Swal.fire({
	        text:'La Fecha "Último Servicio" no puede ser posterior a la fecha "Registro" del servicio',
	        icon: 'error',
	        title:'¡Rango de Fecha No valido!'
        })
      }
    }); 
    </script>
	<script>
		//Agregamos los datos al modal
		$('.modalsal').on("click",  function () {
			//Variables desde el foreach
			var monta_nombre  = $(this).attr('data-monta-nombre');
			//var id_lotemonta  = $('.modalsal').attr('data-monta-id');
			$("#monta_nombre").val(monta_nombre);	

		  	var seleccionados = new Array();

      		$("input[name='id[]']:checked").each(function(){
           		seleccionados.push(parseInt($(this).val()));      		
      		}); 

			$("#idseries").val(seleccionados);	

			}); 
	</script>  
	<script>
			$('.repaso-modal').on("click",  function () {
				//Obtenemos el id de la serie.
				var idserie  = $(this).attr('data-repaso-idserie');
				//Lo asignamos al modal
				$('#idserierepaso').val(idserie);
				//Mostramos el Modal.
				$('#repasoModal').modal('show');   		
			}); 

		
	</script>

<script>
  const ctx = document.getElementById('myChart');
  //Obtenemos la variable de la Etiqueta
  var etiqueta 	= <?php echo json_encode($labels); ?>;
  var celos  		= <?php echo json_encode($celosGraf); ?>;
  var servicios	= <?php echo json_encode($serviciosGraf); ?>; 
	var prenez	= <?php echo json_encode($prenezGraf); ?>; 
	var partos	= <?php echo json_encode($partosGraf); ?>; 
	var gestaNC	= <?php echo json_encode($gestaNCGraf); ?>; 




  const chart = new Chart(ctx, {
    type: 'bar',
    data: {
    		labels  : etiqueta, //['ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT','NOV','DIC','ENE','FEB','MAR','ABR'],
        datasets: [
          {
            backgroundColor: '#d7c3c3',
            borderColor    : '#3498db',
            label: 'Celos',
            data           :  celos //[18, 15, 23, 21, 17, 13, 10] //nroservicio// //Nro. Servicios
          },
          {
            backgroundColor: '#97d6d6',
            borderColor    : '#f9e79f',
            label: 'Servicios',
            data           :  servicios //[18, 15, 23, 21, 17, 13, 10] // nropre//[18, 15, 23, 21, 17, 13, 10] //Nro. preñeces
          },
          {
            backgroundColor: '#d2cae2',
            borderColor    : '#2ecc71',
            label: 'Preñeces',
            data           : prenez //[18, 15, 23, 21, 17, 13, 10] // nropar//[8, 15, 23, 21, 17, 13, 10] //Nro. Partos
          },
          {
            backgroundColor: '#ecada6',
            borderColor    : '#ec7063',
            label: 'Partos',
            data           : partos //[18, 15, 23, 21, 17, 13, 10] //nroaborto//[8, 15, 23, 21, 17, 13, 10] //Nro. Abortos
          },
          {
            backgroundColor: '#aab7b8',
            borderColor    : '#99a3a4',
            label: 'Gestación NC',
            data           : gestaNC //[18, 15, 23, 21, 17, 13, 10] //nroparnc//[8, 15, 23, 21, 17, 13, 10] //Nro. partos N C
          }
        ]
    }
});
</script>





@stop
