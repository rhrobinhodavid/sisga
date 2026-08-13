@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
	
@stop

@section('content')

<div class="container">
	<div class="row">
		<div class="col-md-12 my-3"> <!-- Col1 -->
			<div class="card">
	              	<div class="card-header">
	                	<h3 class="card-title">Registo de Lactancia</h3>
	              	</div>
	              	
	              <!-- /.card-header -->
	              <div class="card-body">
	              <form method="GET" action="{{ route('view_op_pesaje_register', $finca->id_finca) }}" role="search"  class="form-trans">	@csrf	
	              	<div class="row">
	              		<div class="col my-2 mb-4">
	              			<label class="title-label">Buscador</label>
	              			<fieldset class="block-fieldset backgroundfieldset">
	              				<div class="row">
	              					<div class="col my-2">
	              						<label class="title-label">Serie</label>
	              						<input  class="form-control"  id="searchserie" type="text" name="searchserie" placeholder="Introduzca uno o varias series"value="" data-role="tagsinput"> 
	              					</div>
	              					<div class="col my-2">
	              						<label class="title-label">Lote de Ordeño</label>
	              						<select class="form-select" aria-label="Default select example" name="lprod" id="lprod">
										  <option value="" selected>Seleccione una opción</option>
										  @foreach($loteOrdeno as $lote)	
										  <option value="{{$lote->nombre_lote}}">{{$lote->nombre_lote}}</option>
										  @endforeach
										</select>
	              					</div>
	              					<div class="col my-4">
	              						<button type="submit" class="btn btn-outline-secondary"><i class="fas fa-search"></i></button>
	              					</div>
	              				</div>
	              			</fieldset>			
	              		</div>
	              	</div>
	              </form>

	              <form method="POST" action="{{ route('save_op_pesaje_register', $finca->id_finca) }}" role="search"  class="form-trans" id="save_op_pesaje"> 
 					@csrf	
	              	<div class="row">
	              		<div class="col">
	              			<label class="title-label">Condiciones Climáticas</label>
	              			<fieldset class="block-fieldset backgroundfieldset">
	              				<div class="row">
	              					<div class="col my-4 border-right">
	              						<div class="form-check">
										  <input class="form-check-input" type="radio" name="tipodias" id="tipodias3" value="SOL"checked>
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
										  <input type="text" class="form-control campo" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="humedad" id="humedad">
										</div>
	              					</div>
	              					<div class="col my-4">
	              						<label  class="title-label">Temperatura (°C)</label>
	              						<div class="input-group input-group-sm mb-3">
										  	<input type="number" min="0.00" class="form-control campo" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="temperatura" id="temperatura">
										</div>
	              					</div>
	              				</div>
	              			</fieldset>
	              		</div>
	              		
	              		<div class="col">
			      			<label class="title-label">Nutrición General</label>
			      			<fieldset class="block-fieldset backgroundfieldset">
			      				<div class="row">
			      					
			      					<div class="col-3 my-4 border-right">
			      						<div class="form-check">
										  <input class="form-check-input" type="radio" name="tipoalimento" id="tipoalimento3" value="G"checked>
										  <label class="form-check-label" for="tipoalimento3">
										    General
										  </label>
										</div>
										{{--
	              						<div class="form-check">
										  <input class="form-check-input" type="radio" name="tipoalimento" id="tipoalimento1" value="E">
										  <label class="form-check-label" for="tipoalimento1">
										    Específico
										  </label>
										</div>
										<div class="form-check">
										  <input class="form-check-input" type="radio" name="tipoalimento" id="tipoalimento2" value="A">
										  <label class="form-check-label" for="tipoalimento2">
										    Ambos
										  </label>
										</div>
										--}}
			      					</div>
			      					
			      					<div class="col-5 my-4 border-right">
			      						<label class="title-label">Alimento Concentrado (s)</label>
			      						<select class="select2bs4 select2-hidden-accessible alimentogeneal" multiple="multiple" data-placeholder="Seleccione una opción" style="width: 100%;" data-select2-id="23" tabindex="-1" aria-hidden="true" name="alimentogeneal[]" id="alim">
               								@foreach($concentrados as $group => $concentrado)
               									<optgroup label="{{$group}}">
               										@foreach($concentrado as $item)
               											<option value="{{$item->nombre_producto}}">{{$item->nombre_producto}} ({{$item->unidad}})</option>
               										@endforeach	
               									</optgroup>	
                							@endforeach
	                  					</select>
			      					</div>
			      					<div class="col-3 my-4">	
			      						<label class="title-label">Cantidad (es)</label>
            								<input  class="form-control campo"  id="cant_gen" type="text" name="cant_gen" placeholder="Introduzca una o varias cantidades separadas con un guión (-) "value="" title="Introduzca una o varias cantidades separadas con un guión (-)"> 
			      					</div>	
			      				</div>
			      			</fieldset>
			      		</div> 	
	              	</div>
	              	<div class="row">
	              		<div class="col my-3">
	              			<label class="title-label">Datos de Registros</label>
	              			<fieldset class="block-fieldset backgroundfieldset">
	              				<div class="row">
	              					<div class="col my-2">
	              						<label class="title-label">Fecha Registro</label>
	              						<div class="input-group input-group-sm mb-3">
										  <input type="date" class="form-control campo" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="fecha" id="fecha" max="{{$fechaHoy}}">
										</div>
	              					</div>
	              					<div class="col my-2">
	              						<label class="title-label">Potrero</label>
	              						<select class="form-select campo" aria-label="Default select example" name="potrero" id="potrero">
										  	<option value="" selected>Seleccione una opción</option>
											  @foreach($potreros as $potrero)	
											  	<option value="{{$potrero->id}}">{{$potrero->nombre}}</option>
											  @endforeach
										</select>
	              					</div>
	              					{{--
	              					<div class="col my-2">
	              						<label class="title-label">Lote de Ordeño</label>
	              						<select class="form-select" aria-label="Default select example" name="lprod" id="lprod">
										  <option value="" selected>Seleccione una opción</option>
										  @foreach($loteOrdeno as $lote)	
										  <option value="{{$lote->nombre_lote}}">{{$lote->nombre_lote}}</option>
										  @endforeach
										</select>
	              					</div>
	              					--}}
	              				</div>	
	              			</fieldset>
	              		</div>
	              	</div>
	              	{{-- 
	              	<div class="row">
	              		<div class="col">
	              			<label class="title-label">Información de la Leche</label>
	              			<fieldset class="block-fieldset backgroundfieldset">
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
      				</div>
      				--}}	

      				<div class="row">
      					<div class="col my-2">
      						<fieldset class="block-fieldset table-responsive p-0" style="height:300px;">
      							<div class="row">
      								<div class="col my-2">
      									<table class="table table-hover text-nowrap">
						                  	<thead>
						                   		<tr>
							                      	<th style="text-align:center;">
								                      	<div class="form-check">        
													        <input class="form-check-input" type="checkbox" id="idselectall" title="Seleccionar Todos" name="idselectall">
													    </div>
							                      	</th>
							                      	<th style="text-align:center;">ESTADO</th>
								                    <th style="text-align:center;">SERIE</th>
								                    <th style="text-align:center;" title="Tipología Actual">TIPO</th>
								                    <th style="text-align:center;" title="Días en Producción">DÍAS PROD</th>
								                    <th style="text-align:center;" title="Intervalo de Días Abiertos">IDA</th>
								                    <th style="text-align:center;" title="Lote de Ordeño">LTE. ORD</th>
								                    <th style="text-align:center;" title="Pezones Activos">PZNS. ACT</th>
								                    <th style="text-align:center;" title="Producción AM">PROD. AM (L)</th>
								                    <th style="text-align:center;" title="Producción PM">PROD. PM (L)</th>
								                    <th style="text-align:center;" title="Total Producción En el Día">TOTAL (L)</th>
								                    <th style="text-align:center;" title="Observación">OBSERVACIÓN</th>
								                    <th style="text-align:center;">ACCIÓN</th>
							                    </tr>
						                  	</thead>
						                  	<tbody>
						                  		@foreach($seriesPesaje as $item)
						                  			<tr>
						                  				<td style="text-align:center;">
								                      		<div class="form-check">        
										                      	<input  class="form-check-input idserie" type="checkbox" value="{{ $item->id}}" id="{{$item->id}}" name="id[]" >
										                	</div>  
										               	</td>
										               	<td style="text-align:center;">
							                				@if( (\Carbon\Carbon::parse($item->fecup)->diffInDays($fechaHoy) <= $tLactancia) && !is_null($item->fecup))
															    <i class="fa fas fa-circle text-success" title="En Lactancia"></i>

																@if( (\Carbon\Carbon::parse($item->fecup)->diffInDays($fechaHoy) >= $tServicio) && (\Carbon\Carbon::parse($item->fecup)->diffInDays($fechaHoy) < $tRegPrenez) && !is_null($item->fecup) ) 	
																<i class="fa fas fa-circle text-info" title="Apta para servicio"></i>
			  													@endif
			  													

			  													@if( (\Carbon\Carbon::parse($item->fecup)->diffInDays($fechaHoy) >= $tRegPrenez) && (\Carbon\Carbon::parse($item->fepre)->diffInDays($fechaHoy)>=$tGestacion) && (\Carbon\Carbon::parse($item->fepre)->diffInDays($fechaHoy)< $tSecado) )
																	<i class="fa fas fa-circle text-warning" title="Apta para diagnóstico de Preñez"></i>
			  													@endif
			  													
			  													@if ((\Carbon\Carbon::parse($item->fepre)->diffInDays($fechaHoy) <= $tGestacion))
				  													@if( (\Carbon\Carbon::parse($item->fepre)->diffInDays($fechaHoy) >= $tSecado) )
																		<i class="fa fas fa-circle text-purple" title="Apta para secado"></i>
				  													@endif
			  													@endif

			  												@else
			  													<i class="fa fas fa-circle text-red" title="Serie en tiempo de lactancia excedido"></i>
															@endif
									                	</td>
							                      		<td style="text-align:center;">{{$item->serie}}</td>
							                      		<td style="text-align:center;">{{$item->nomenclatura}}</td>
							                      		<td style="text-align: center;">{{\Carbon\Carbon::parse($item->fecprod)->diffInDays($fechaHoy)-1}}</td>
								                      	<td style="text-align: center;"> 
								                      		@if( is_null($item->pre_culminada) )
	                            								({{$item->intdiaabi}})
									                        @else
									                            [{{$item->idacal}}]
									                        @endif 
	                      								</td>

	                      								<td style="text-align:center;">{{$item->lprod}}</td>
                      								 	<td style="text-align:center;">
									                      	<div class="form-input">        
													            <input class="form-control" id="pezonesactivo_{{$item->id}}" type="number" name="pezonesactivo[{{$item->id}}]" min="0" max="5" pattern="^[0-9]+" step="any" placeholder="0" style="width:70%; margin-right:auto; margin-left:auto;" value="0" onclick="checkbox_pezonesactivo({{$item->id}})">
													        </div>
									                    </td>
									                    <td style="text-align:center;">
									                      	<div class="form-input">        
													            <input class="form-control" id="prodam_{{$item->id}}" type="number" name="prodam[{{$item->id}}]" min="0" pattern="^[0-9]+" step="any" placeholder="0" style="width:70%; margin-right:auto; margin-left:auto;" value="0" onclick="checkbox_prodam({{$item->id}})" onKeyUp="checkbox_prodam({{$item->id}})">
													        </div>
									                    </td>
								                      	<td style="text-align:center;">
								                      		<div class="form-input">        
												            	<input class="form-control" id="prodpm_{{$item->id}}" type="number" name="prodpm[{{$item->id}}]" min="0" pattern="^[0-9]+"step="any"  placeholder="0" style="width:70%; margin-right:auto; margin-left:auto;" value="0" onclick="checkbox_prodpm({{$item->id}})" onKeyUp="checkbox_prodpm({{$item->id}})">
												        	</div>
										              	</td>
								                      	<td style="text-align:center;">
								                      		<div class="form-input">        
												                <input class="form-control" id="prodtotal_{{$item->id}}" type="number" name="prodtotal[{{$item->id}}]" min="0" pattern="^[0-9]+" step="any" placeholder="0" style="width:70%; margin-right:auto; margin-left:auto;" value="0" readonly="false">
												            </div>
								                      	</td>
								                      	<td>
												            <input class="form-control" id="obser_{{$item->id}}" type="text" name="obser[{{$item->id}}]" placeholder="Observación" style=" margin-right:auto; margin-left:auto;">
						                      			</td>
						                      			<td style="text-align:center;"> 
							                      		
															<button type="button" class="btn alert-success modalsecado" title="Secar" data-item-idserie = "{{$item->id }}" data-item-lprod = "{{$item->lprod}}" data-bs-toggle="modal" data-bs-target="#secarModal" > <i class="fas fa-sign-out-alt"></i> </button>
														
								                      		<button type="button" class="btn btn-danger modalretiro" title="Retirar serie del lote producción" data-item-idserie = "{{$item->id }}" data-item-lprod = "{{$item->lprod}}" data-bs-toggle="modal" data-bs-target="#retirarModal"><i class="fas fa-times-circle"></i>
								                      		</button>
							                      		
							                      		</td>
						                  			</tr>
						                  		@endforeach
						                    </tbody>
						                </table>
      								</div>
      							</div>
      						</fieldset>
      					</div>
      				</div>

	              </div>
	              <!-- /.card-body -->
	              <div class="card-footer clearfix">
	              	<button type="submit" class="btn alert-success aling-boton">
				          <i class="fas fa-save"></i> Registar</button>
				          
				          <a href="{{ route('operation_pesajemilk',$finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
	              </div>
	            	</form>	
	        </div>
		</div>
</div>

<!-- Modal -->
<div class="modal fade" id="secarModal" tabindex="-1" aria-labelledby="secarModalLabel" aria-hidden="true"  data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog">
  	<form method="POST" action="{{ route('secado.save', $finca->id_finca) }}" role="search"  class="form-trans"> 
 		@csrf
    	<div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Registro de Secado</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
        	<div class="col">
        		<label class="title-label oculto">Id Serie</label>
        		<input type="text" class="form-control oculto" placeholder="id serie" aria-label="IdSerie" aria-describedby="basic-addon1" name="idserie" id="idserie">
        	</div>
        </div>
        <div class="row">
        	<div class="col">
        		<label class="title-label">Fecha de Secado</label>
        		<input type="date" class="form-control" placeholder="fechasecado" aria-label="fechasecado" aria-describedby="basic-addon1" name="fechasecado" id="fechasecado" max="{{$fechaHoy}}">
        	</div>
        	<div class="col">
        		<label class="title-label">Lote Producción</label>
        		<input type="text" class="form-control" placeholder="Lote Producción" aria-label="loteprod" aria-describedby="basic-addon1" name="loteprod" id="loteprod" readonly="true">
        	</div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary">Guardar</button>
      </div>
    	</div>
  	</form>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="retirarModal" tabindex="-1" aria-labelledby="retirarModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog">
  	<form method="POST" action="{{ route('serieproduccion.retirar', $finca->id_finca) }}" role="search"  class="form-trans"> 
 	@csrf
    <div class="modal-content">
      
      <div class="modal-body">
        <div class="row">
        	<div class="col">
        		<label class="title-label oculto">Id Serie</label>
        		<input type="text" class="form-control oculto" placeholder="id serie" aria-label="IdSerieretiro" aria-describedby="basic-addon1" name="idserieretiro" id="idserieretiro">
        	</div>
        </div>
        <div class="row">
        	
        	<div class="col">
        		<label class="title-label oculto">Lote Producción</label>
        		<input type="text" class="form-control oculto" placeholder="Lote Producción" aria-label="loteprodretiro" aria-describedby="basic-addon1" name="loteprodretiro" id="loteprodretiro" readonly="true">
        	</div>
        </div>
        <div class="row">
        	<div class="col" style="text-align: center;">
        		<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="fill: bisque;width: 50%;margin-left: 20px;/*! margin-right: 20px; */margin-left: 25%;margin-right: 25%;"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M504 256c0 137-111 248-248 248S8 393 8 256C8 119.1 119 8 256 8s248 111.1 248 248zm-248 50c-25.4 0-46 20.6-46 46s20.6 46 46 46 46-20.6 46-46-20.6-46-46-46zm-43.7-165.3l7.4 136c.3 6.4 5.6 11.3 12 11.3h48.5c6.4 0 11.6-5 12-11.3l7.4-136c.4-6.9-5.1-12.7-12-12.7h-63.4c-6.9 0-12.4 5.8-12 12.7z"/></svg>

        		<label class="title-label" style="margin-left: auto; margin-right:auto;">¿Está seguro que desea Retirar la serie del Lote de Producción?</label>
        		<p style="text-align:center;">Este cambio es irreverible</p>
        	</div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-danger">Retirar</button>
      </div>
    </div>
	</form>
  </div>
</div>


@stop

@section('css')
<!-- CSS only -->
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />


	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	
	<link rel="stylesheet" href="/select2/css/select2.min.css">

    <link rel="stylesheet" href="/select2-bootstrap4-theme/select2-bootstrap4.min.css">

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
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

	<script src="http://momentjs.com/downloads/moment.min.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
	<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
	<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>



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
    {!! Html::script('select2/js/select2.full.min.js')!!}
	{!! Html::script('bootstrap4-duallistbox/jquery.bootstrap-duallistbox.js')!!}   
    {!! Html::script('js/metodos.js')!!}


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

	@if(session('alimentogeneal')=='nulo')
		<script>
			Swal.fire({
				title: 'Oops! Algo no ha salido bien',
				text:  'Información Incompleta, no se ha seleccionado un tipo de Nutrición para este grupo en ordeño',
				icon:  'warning',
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

	@if(Session::has('alimento'))
	  <script>
	      // Obtenemos los parametros de la salida vienen del controlador
	      var serie = '{{ Session::get('alimento') }}';
	      Swal.fire({
	          title:'¡Oops! Algo no ha salido bien para la Serie '+serie+'',
	          text:"Información Incompleta, no se ha seleccionado un tipo de alimento para ésta serie.",
	          icon: 'warning',
	          allowOutsideClick: false
	        })
	  </script>  
	@endif

	@if(Session::has('cantidad'))
	  <script>
	      // Obtenemos los parametros de la salida vienen del controlador
	      var serie = '{{ Session::get('cantidad') }}';
	      Swal.fire({
	          title:'¡Oops! Algo no ha salido bien para la Serie '+serie+'',
	          text:"Información Incompleta, ingrese un valor para el campo cantidad de alimento e intente realizar el registro nuevamente.",
	          icon: 'warning',
	          allowOutsideClick: false
	        })
	  </script>  
	@endif

	@if(Session::has('pezonesactivos'))
	  <script>
	      // Obtenemos los parametros de la salida vienen del controlador
	      var serie = '{{ Session::get('pezonesactivos') }}';
	      Swal.fire({
	          title:'¡Oops! Algo no ha salido bien para la Serie '+serie+'',
	          text:"Información Incompleta, para ésta serie no se han indicado la cantidad de Pezones Activos en el ordeño.",
	          icon: 'warning',
	          allowOutsideClick: false
	        })
	  </script>  
	@endif

	@if(Session::has('prodtotal'))
	  <script>
	      // Obtenemos los parametros de la salida vienen del controlador
	      var serie = '{{ Session::get('prodtotal') }}';
	      Swal.fire({
	          title:'¡Oops! Algo no ha salido bien para la Serie '+serie+'',
	          text:"Información Incompleta, el Campo Total no posee valor o está en 0",
	          icon: 'warning',
	          allowOutsideClick: false
	        })
	  </script>  
	@endif

	@if(Session::has('alimEsp'))
	  <script>
	      // Obtenemos los parametros de la salida vienen del controlador
	      var serie = '{{ Session::get('alimEsp') }}';
	      Swal.fire({
	          title:'¡Oops! Algo no ha salido bien para la Serie '+serie+'',
	          text:"Información Incompleta, para ésta serie, El número de alimentos seleccionados no coincide con el número de cantidades introducidas",
	          icon: 'warning',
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

	@if (session('sin')=='lote')
		<script>
			Swal.fire({
				text:'La serie no está asiganda algun lote de producción',
				icon: 'error',
				title:'Oops! Algo no ha salido bien',
				allowOutsideClick: false
			})
		</script>
	@endif	

	@if(session('sin')=='parametros')
		<script>
			Swal.fire({
				title: '¡Oops! Algo no ha salido bien',
				text:  'Esta finca no tiene parámetros de producción configurados',
				icon:  'error',
				allowOutsideClick: false
			})
		</script>
	@endif

	<script>
		$('.form-delete').submit(function(e){
			e.preventDefault();
			Swal.fire({
				title:'¿Está seguro que desea Retirar la serie del lote propducción?',
				text:"Este cambio es irreverible",
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Retirar',
				cancelButtonText: 'Cancelar'
			}).then((result)=>{
				if (result.value){
					this.submit();
				}
			})
		});	
	</script> 


	<script>
	  	$(function () {
	       //Initialize Select2 Elements
	       $('.select2').select2()
	  	});
	</script>

	<script>
		$(document).ready(function() {
		    $('.select2bs4').select2({
		        theme: 'bootstrap4'
		    });

		    // Capturamos el evento de cambio para convertir el valor a una cadena
		    $('.itemSelect').on('change', function() {
		        // Obtener los datos seleccionados
		        var selectedValues  = $(this).val();
		        var idSerie 		= $(this).attr('data-item-id');

		        // Convertir el array a un string
		        var selectedString = selectedValues.join(',');
		        // Aquí puedes hacer lo que necesites con selectedString
		        console.log(selectedString); // Imprime la cadena en la consola
		        $('#newItem_'+idSerie).val(selectedString);
		    });
		});
	</script>

	<script>
		//Agregamos los datos al modal
		$('.modalsecado').on("click",  function () {
			//Variables desde el foreach
			var idSerie  = $(this).attr('data-item-idserie');
			var lprod    = $(this).attr('data-item-lprod');			

			$("#idserie").val(idSerie);	
			$("#loteprod").val(lprod);	
		}); 
	</script>

	<script>
		//Agregamos los datos al modal
		$('.modalretiro').on("click",  function () {
			//Variables desde el foreach
			var idSerie  = $(this).attr('data-item-idserie');
			var lprod    = $(this).attr('data-item-lprod');			

			$("#idserieretiro").val(idSerie);	
			$("#loteprodretiro").val(lprod);	
		}); 
	</script>  
	
	<script>
	
		//--> Funcion que permite activar el check box al dale click.
		function checkbox_cantidad(id){
	    	$('#cantidad_'+ id + '').change(function(event){
	        	$('#'+ id + '').prop('checked', true);    
	    	});
		}
  	
  		function checkbox_pezonesactivo(id){
	    	$('#pezonesactivo_'+ id + '').change(function(event){
	        	$('#'+ id + '').prop('checked', true);    
	    	});
		}
	
		function checkbox_prodam(id){
		    $('#prodam_'+ id + '').change(function(event){
		         
	        	var prodam = parseFloat($('#prodam_'+ id + '').val());
	    		var prodpm = parseFloat($('#prodpm_'+ id + '').val());
	    		var totalProd = (prodam + prodpm);
	    		$('#prodtotal_'+ id + '').val(totalProd);
	    		$('#'+ id + '').prop('checked', true);   
		    });

		    $('#prodam_'+ id + '').on('change', function() {

			    var lt_am = parseFloat($('#prodam_'+ id + '').val()); 
			    var lt_pm = parseFloat($('#prodpm_'+ id + '').val()); 
			   
			    var lt_total = (lt_am + lt_pm);

			   
			    if ( (lt_total< 0) ) {
			        Swal.fire({
			                text:'Se sugiere revisar la información ingresada',
			                icon: 'error',
			                title:'Litros totales en deficit'
			            });
			    } else {
			        $('#prodtotal_'+ id + '').val(lt_total);    
			    }
	    
			}); 

		}
	
		function checkbox_prodpm(id){
	    	$('#prodpm_'+ id + '').change(function(event){
	        	$('#'+ id + '').prop('checked', true);
	        	var prodam = $('#prodam_'+ id + '').val();
			    var prodpm = $('#prodpm_'+ id + '').val();
			    var totalProd = parseFloat(prodam) + parseFloat(prodpm);

			    $('#prodtotal_'+ id + '').val(totalProd);
	    	});
		}
	</script>

	<script>
		
		var tipoAlimento = $('#tipoalimento3').val();

		if (tipoAlimento=="G") {
			$(".itemSelect").prop("disabled", true);
			$(".cant_esp").prop('disabled', true);
		}

		$("#tipoalimento3").on("click", function () {
		  $(".itemSelect").prop("disabled", true);
		  $(".cant_esp").prop('disabled', true);

		   $(".alimentogeneal").prop("disabled", false);
		  $("#cant_gen").prop('disabled', false);

		});

		$("#tipoalimento1").on("click", function () {
		  $(".itemSelect").prop("disabled", false);
		  $(".cant_esp").prop('disabled', false);

		  $(".alimentogeneal").prop("disabled", true);
		  $("#cant_gen").prop('disabled', true);
		});


		$("#tipoalimento2").on("click", function () {
		  $(".itemSelect").prop("disabled", false);
		  $(".cant_esp").prop('disabled', false);

		  $(".alimentogeneal").prop("disabled", false);
		  $("#cant_gen").prop('disabled', false);


		});


	</script>

	<script>
	
		/*Script para validar campos del formulario desde el frontend*/

		document.getElementById('save_op_pesaje').addEventListener('submit', function(evento) {
		    
		    // Detenemos el envío del formulario
		    evento.preventDefault();

		    let esValido = true;
		    const campos = this.querySelectorAll('.campo');
			const select = document.getElementById('alim');
		    
		    // Limpiar errores previos
		    campos.forEach(campo => {
		        campo.classList.remove('error-input');
		    });

		    // Validar cada campo
		    campos.forEach(campo => {
		        // Validar si está vacío o si es un email inválido
		        if (!campo.value.trim() || (campo.type === 'email' && !validarEmail(campo.value))) {
		            campo.classList.add('error-input');
		            esValido = false;
		        }
		    });


		    

		    if (esValido && !(select.value === "") ) {
		        //alert("¡Formulario listo para enviar!");
		        $('.select2-selection').removeClass('error-input')
		        this.submit();
		        //$('#save_op_pesaje').submit();
		    } else {
		        // alert("Por favor, rellena los campos resaltados en rojo.");
			    Swal.fire({
					title: '¡Oops! Algo no ha salido bien',
					text:  'Por favor, rellena los campos resaltados en rojo.',
					icon:  'info',
					allowOutsideClick: false
				})
				if (select.value === "") {
					$('.select2-selection').addClass('error-input')
			    	return false;
				}else{
					$('.select2-selection').removeClass('error-input')
				}
		    }
		});
	</script>

@stop
