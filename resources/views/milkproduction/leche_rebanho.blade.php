@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')
 
<div class="container">
	
	<div class="row">
		<div class="col my-2">
			<a href="{{route('admin',$finca->id_finca)}}" class="btn btn-warning"><i class="fas fa-arrow-left"></i> Volver</a>	
		</div>
		<div class="col my-2">
			<button type="submit" class="btn alert-success aling-boton" data-bs-toggle="modal" data-bs-target="#exampleModal">
				<i class="fas fa-save"></i> Registro Diario Leche</button>
		</div>
	</div>

	<div class="row">
		<div class="col my-4">
			<div class="card">
	              <!-- 
		              <div class="card-header">
		                <h3 class="card-title">Title Form</h3>
		              </div>
				  -->

	              <!-- /.card-header -->
	              <div class="card-body">
	              	<div class="row">
						<div class="col">
							<fieldset class="block-fieldset">
								
								<!--Grafica de Produccion Diaria -->
								@if($lecheRebanho->count()>0)		
									<div class="row">
										<div class="col-3 my-4">
											    <label>Producción por Año</label>
											    <select class="form-select" aria-label="Default select example" name="tiempoprod" id="tiempoprod">
											    	
											      {{--<option value="" selected>Todos</option>--}}
												      @foreach($yearOrdenho as $key => $year)	
												        <option value="{{$key}}" selected>{{$key}}</option>
												      @endforeach
											    </select>
											</div>
									</div>	
									<div class="row">
										<h5 style="text-align: center;" class="my-2">Curva de Producción</h5>
								  		

								  		<div class="col my-4">
								  			<div>
								  				<canvas id="myChart"></canvas>
								  			</div>
								  		</div>
									</div>
								@endif
								<!--Tabla de Produccion Diaria -->
								<div class="row">
									<div class="col my-2">
										<div class="card-body table-responsive p-0" style="height:250px">

									        <table class="table table-head-fixed text-nowrap">
					                          	<thead>
						                            <tr>
						                              <th style="text-align:center;">#</th>
						                              <th style="text-align:center;">Fecha</th>
						                              <th style="text-align:center;">Producción AM</th>
						                              <th style="text-align:center;">Producción PM</th>
						                              <th style="text-align:center;">L. Cría AM</th>
						                              <th style="text-align:center;">L. Cría PM</th>
						                              <th style="text-align:center;">Tanque</th>
						                              <th style="background-color:#eaeaea; text-align:center;">Total Producción</th>
						                              <th style="text-align:center;">Acción</th>
						                            </tr>
					                          	</thead>
									           	<tbody>
									           	@if($lecheRebanhoTabla->count()>0)	
									           		@foreach($lecheRebanhoTabla as $item)
					                            	<tr>
					                              		<td style="text-align:center;">{{$loop->iteration}}</td>	
					                              		<td style="text-align:center;">
					                              			@if(!is_null($item->fecha))
					                              				{{\Carbon\Carbon::parse($item->fecha)->format('d-m-Y')}}
					                              			@endif
					                              		</td>
					                              		
					                              		<td style="text-align:center;">
					                              			{{$item->ltam}}
					                              		</td>
					                              		<td style="text-align:center;">
					                              			{{$item->ltpm}}
					                              		</td>
					                              		<td style="text-align:center;">
					                              			{{$item->ltcria_am}}
					                              		</td>
					                              		<td style="text-align:center;">
					                              			{{$item->ltcria_pm}}
					                              		</td>					                              		
					                              		<td style="text-align:center;">
					                              			{{$item->nombre}}
					                              		</td>
					                              		<td style="background-color:#eaeaea; text-align:center;">
					                              			{{$item->cant}}
					                              		</td>
					                              		<td style="text-align:center;">

					                              			@if(($item->status_am=="0") || ($item->status_pm=="0") )
					                              			 <button type="button" class="btn alert-success btn-sm editmodal" data-bs-toggle="modal" data-bs-target="#editmodal" data-item-id="{{$item->id}}" data-item-fecha="{{$item->fecha}}" data-item-ltam="{{$item->ltam}}" data-item-ltpm="{{$item->ltpm}}" data-item-ltcria_am="{{$item->ltcria_am}}" data-item-ltcria_pm="{{$item->ltcria_pm}}" data-item-nombre="{{$item->nombre}}" data-item-cant="{{$item->cant}}" data-item-id_tanque="{{$item->id_tanque}}" data-item-vaquera="{{$item->vaquera}}" data-item-cant_entrada="{{$item->cant_entrada}}" data-item-capacidad="{{$item->capacidad}}" data-item-queda="{{$item->queda}}" data-item-status-am ="{{$item->status_am}}" data-item-status-pm ="{{$item->status_pm}}"><i class="fas fa-edit"></i>				                              			
  	                          								</button>
                            									@endif

					                              			@if(($item->status_am=="0") && ($item->status_pm=="0") )
													                    <form action="{{ route ('lecherebanho.eliminar', [$finca->id_finca, $item->id]) }}" class="d-inline form-delete" method="POST" title="Eliminar registro">
													                      @method('DELETE')
													                      @csrf
													                      	<button type="submit" class="btn btn-danger btn-sm">
													                      	<i class="fas far fa-trash"></i>
													                    	</button>
													                    </form>
													                    @endif
					                              		</td>
					                            	</tr>
					                            	@endforeach
					                            @else
					                            	<tr>
					                            		<td colspan="15" style="text-align:center; font-size: 13px; font-weight: 600; " class="text-blue">
					                            			<strong>
					                            				Finca sin registros o información de ordeño
					                            			</strong>
					                            		</td>
					                            	</tr>	
					                            @endif	
					                          	</tbody>
									        </table>

					    				</div>
									</div>
								</div>
							</fieldset>
						</div>
					</div>


	              </div>
	              <!-- /.card-body -->
	              <div class="card-footer clearfix">

	              </div>
	        </div> <!--Col2 -->
		</div>
	</div>
	
</div>


<!-- Modal Registro -->
<div class="modal" tabindex="-1" id="exampleModal" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-scrollable modal-xl">
  	<form action="{{ route ('lecherebanho.crear', $finca->id_finca) }}" method="POST">
	@csrf 
    <div class="modal-content">
      	<div class="modal-header">
        	<h5 class="modal-title">PRODUCCIÓN DIARIA DE LECHE</h5>
        	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      	</div>
      	<div class="modal-body">
        	<div class="container">
        		<fieldset class="block-fieldset">
		        	<div class="row">
			       		<div class="col">
			       		<label for="check_in" class="title-header">Fecha Registro:</label>
			       		<input  class="form-control text-input" id="fecha" type="date" name="fecha" max="{{$fechaHoy}}" value="">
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
							<input  class="form-control" id="lttotales" type="number" name="lttotales" min="0" step="any" placeholder="Litros Totales" value="" readonly="true">		
						</div>
	    				</div>	
	    			</div>
	    		</fieldset>

	    		{{-- 
	    		<fieldset class="block-fieldset my-2" id="venta">
	    			<div class="row my-2">
	    			<div class="col">
	    				<label class="col-form-label title-header">Cliente:</label>
	    				<input class="form-control" id="cliente" type="text" name="cliente"  placeholder="Cliente" value="{{ old('cliente') }}">      
	    				
	    			</div>
	    			<div class="col">
	    				<label class="col-form-label title-header">Cantidad Vendida (L):</label>
	    				<div class="input-group">
							<input  class="form-control" id="cant_vendida" type="number" name="cant_vendida" min="0" step="any" placeholder="Cantidad Vendida" value="0">		
						</div>
	    			</div>
	    			</div>
	    		</fieldset>

	    		<fieldset class="block-fieldset my-2" id="quesera">
	    			<div class="row">
	    				<div class="col">
	    				<label class="col-form-label title-header">Tipo:</label>
		    			<div class="input-group">
		    				<select class="form-select" aria-label="Default select example" name="tipoqueso" id="tipoqueso">
							  <option selected value="">Seleccione una opción</option>
							  @foreach($tipoQueso as $item)
							  	<option value="{{$item->id}}">{{$item->queso}}</option>
							  @endforeach
							</select>
		    			</div>
	    				</div>
	    				<div class="col">
	    				<label class="col-form-label title-header">Leche Recibida (L):</label>
	    				<div class="input-group">
							<input  class="form-control" id="lrecibida" type="number" name="lrecibida" min="0" step="any" placeholder="Leche Recibida" value="0">		
						</div>
	    				</div>
	    				<div class="col">
	    				<label class="col-form-label title-header">Leche Procesada (L):</label>
	    				<div class="input-group">
							<input  class="form-control" id="lprocesada" type="number" name="lprocesada" min="0" step="any" placeholder="Leche Procesada" value="0">		
						</div>
	    				</div>
	    				<div class="col">
	    				<label class="col-form-label title-header">Queso Producido (Kg):</label>
	    				<div class="input-group">
							<input  class="form-control" id="qproducido" type="number" name="qproducido" min="0" step="any" placeholder="Queso Producido" value="0">		
						</div>
	    				</div>
	    				<div class="row my-2">
	    			<div class="col">
	    				<label class="col-form-label title-header">Factor de Conversión (L/Kg):</label>
	    				<div class="input-group">
							<input  class="form-control" id="factor" type="number" name="factor" min="0" step="any" placeholder="Factor de Conversión" value="0" readonly="true">		
						</div>
	    			</div>
	    			<div class="col">
	    				<label class="col-form-label title-header">Remanente (L):</label>
	    				<div class="input-group">
							<input  class="form-control" id="remanente" type="number" name="remanente" min="0" step="any" placeholder="Remanente" value="0" readonly="true">		
						</div>
	    			</div>
	    				</div>
	    			</div>		
	    		</fieldset>
	    		--}}

	    		<fieldset class="block-fieldset my-2" id="tanque">
	    			<div class="row">
	    				<div class="col">
	    				<label class="col-form-label title-header">Entrada (L)</label>
	    				<div class="input-group">
							<input  class="form-control" id="lentrada" type="number" name="lentrada" min="0" step="any" placeholder="Listro de Entrada" value="0" readonly="true">		
						</div>
	    			</div>
	    			<div class="col">
	    				<label class="col-form-label title-header">Capacidad Tanque(L)</label>
	    				<div class="input-group">
							<input  class="form-control" id="capacidad" type="number" name="capacidad" min="0" step="any" placeholder="Capacidad del Tanque" value="0" readonly="true">		
						</div>
	    			</div>
	    			<div class="col">
	    				<label class="col-form-label title-header">Leche en Tanque (L)</label>
	    				<div class="input-group">
							<input  class="form-control" id="queda" type="number" name="queda" min="0" step="any" placeholder="Queda" value="0" readonly="true">		
						</div>
	    			</div>
	    			
	    			<div class="col">
	    				<label class="col-form-label title-header">Capacidad Disponible Tanque (L)</label>
	    				<div class="input-group">
							<input  class="form-control" id="capdisp" type="number" name="capdisp" min="0" step="any" placeholder="Capacidad Disponible" value="0" readonly="true">		
						</div>
	    			</div>

	    			</div>
	    		</fieldset>	
    		</div>	
      	</div>
      	<div class="modal-footer">
        	<button type="button" class="btn btn-danger" data-bs-dismiss="modal"> <i class="fas fa-window-close"></i> Cerrar</button>
        	<button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Registrar</button>
      	</div>
      	
    </div>
	</form>
  </div>
</div>
<!--/. End Modal -->



<!-- Modal Edit -->
<div class="modal" tabindex="-1" id="editmodal" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-scrollable modal-xl">
  	<form action="{{ route ('lecherebanho.update', $finca->id_finca) }}" method="POST">
	@csrf 
    <div class="modal-content">
      	<div class="modal-header">
        	<h5 class="modal-title">EDITAR PRODUCCIÓN DIARIA DE LECHE</h5>
        	<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      	</div>
      	<div class="modal-body">
        	<div class="container">
        		<fieldset class="block-fieldset">
		        	<div class="row">
		        		<div class="col oculto">
		        			<label for="check_in" class="title-header">Id</label>
			       			<input  class="form-control text-input" id="id_m" type="text" name="id_m" value="">
		        		</div>
			       		<div class="col">
			       		<label for="check_in" class="title-header">Fecha Registro:</label>
			       		<input  class="form-control text-input" id="fecha_m" type="date" name="fecha_m" value="">
		    			</div>	
		    			<div class="col">
		    			<label for="check_in" class="title-header">Destino:</label>
		    			
		    			<div class="form-check">
						  <input class="form-check-input" type="radio" name="destino_m" id="flexRadioDefault3_m" value="Tanque" checked>
						  <label class="form-check-label" for="flexRadioDefault3">
						    Tanque
						  </label>
						</div>


		    			<div class="form-check">
						  <input class="form-check-input" type="radio" name="destino_m" id="flexRadioDefault1_m" value="Venta" disabled>
						  <label class="form-check-label" for="flexRadioDefault1">
						    Venta - Cliente
						  </label>
						</div>

						<div class="form-check">
						  <input class="form-check-input" type="radio" name="destino_m" id="flexRadioDefault2_m" value="Quesera" disabled>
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
		    				<select class="form-select" aria-label="Default select example" name="salaordenho_m" id="salaordenho_m">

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
		    				
		    				<select class="form-select" aria-label="Default select example" name="tanque_m" id="tanque_m">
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
							<input  class="form-control" id="lam_m" type="number" name="lam_m" min="0" step="any" placeholder="Producción AM" value="0">		
						</div>
	    				</div>
	    				<div class="col">
	    				<label class="col-form-label title-header">Prod. PM</label>
	    				<div class="input-group">
							<input  class="form-control" id="lpm_m" type="number" name="lpm_m" min="0" step="any" placeholder="Producción PM" value="0">		
						</div>
	    				</div>

	    				<div class="col">
		    				<label class="col-form-label title-header">Leche Cría AM (L)</label>
		    				<div class="input-group">
								<input  class="form-control" id="lcrias_am_m" type="number" name="lcrias_am_m" min="0" step="any" placeholder="Litros para Crías AM" value="0">		
							</div>
	    				</div>
	    				<div class="col">
		    				<label class="col-form-label title-header">Leche Cría PM (L)</label>
		    				<div class="input-group">
								<input  class="form-control" id="lcrias_pm_m" type="number" name="lcrias_pm_m" min="0" step="any" placeholder="Litros para Crías PM" value="0">		
							</div>
	    				</div>

	    				<div class="col">
	    				<label class="col-form-label title-header">Prod Total (L)</label>
	    				<div class="input-group">
							<input  class="form-control" id="lttotales_m" type="number" name="lttotales_m" min="0" step="any" placeholder="Litros Totales" value="0" readonly="true">		
						</div>
	    				</div>	
	    			</div>
	    		</fieldset>

	    		{{-- 
	    		<fieldset class="block-fieldset my-2" id="venta">
	    			<div class="row my-2">
	    			<div class="col">
	    				<label class="col-form-label title-header">Cliente:</label>
	    				<input class="form-control" id="cliente_m" type="text" name="cliente_m"  placeholder="Cliente" value="{{ old('cliente') }}">      
	    				
	    			</div>
	    			<div class="col">
	    				<label class="col-form-label title-header">Cantidad Vendida (L):</label>
	    				<div class="input-group">
							<input  class="form-control" id="cant_vendida_m" type="number" name="cant_vendida_m" min="0" step="any" placeholder="Cantidad Vendida" value="0">		
						</div>
	    			</div>
	    			</div>
	    		</fieldset>

	    		<fieldset class="block-fieldset my-2" id="quesera_m">
	    			<div class="row">
	    				<div class="col">
	    				<label class="col-form-label title-header">Tipo:</label>
		    			<div class="input-group">
		    				<select class="form-select" aria-label="Default select example" name="tipoqueso_m" id="tipoqueso_m">
							  <option selected value="">Seleccione una opción</option>
							  @foreach($tipoQueso as $item)
							  	<option value="{{$item->id}}">{{$item->queso}}</option>
							  @endforeach
							</select>
		    			</div>
	    				</div>
	    				<div class="col">
	    				<label class="col-form-label title-header">Leche Recibida (L):</label>
	    				<div class="input-group">
							<input  class="form-control" id="lrecibida_m" type="number" name="lrecibida_m" min="0" step="any" placeholder="Leche Recibida" value="0">		
						</div>
	    				</div>
	    				<div class="col">
	    				<label class="col-form-label title-header">Leche Procesada (L):</label>
	    				<div class="input-group">
							<input  class="form-control" id="lprocesada_m" type="number" name="lprocesada_m" min="0" step="any" placeholder="Leche Procesada" value="0">		
						</div>
	    				</div>
	    				<div class="col">
	    				<label class="col-form-label title-header">Queso Producido (Kg):</label>
	    				<div class="input-group">
							<input  class="form-control" id="qproducido_m" type="number" name="qproducido_m" min="0" step="any" placeholder="Queso Producido" value="0">		
						</div>
	    				</div>
	    				<div class="row my-2">
	    			<div class="col">
	    				<label class="col-form-label title-header">Factor de Conversión (L/Kg):</label>
	    				<div class="input-group">
							<input  class="form-control" id="factor_m" type="number" name="factor_m" min="0" step="any" placeholder="Factor de Conversión" value="0" readonly="true">		
						</div>
	    			</div>
	    			<div class="col">
	    				<label class="col-form-label title-header">Remanente (L):</label>
	    				<div class="input-group">
							<input  class="form-control" id="remanente_m" type="number" name="remanente_m" min="0" step="any" placeholder="Remanente" value="0" readonly="true">		
						</div>
	    			</div>
	    				</div>
	    			</div>		
	    		</fieldset>
	    		--}}

	    		<fieldset class="block-fieldset my-2" id="tanque_m">
	    			<div class="row">
	    				<div class="col">
	    				<label class="col-form-label title-header">Entrada (L)</label>
	    				<div class="input-group">
							<input  class="form-control" id="lentrada_m" type="number" name="lentrada_m" min="0" step="any" placeholder="Listro de Entrada" value="0" readonly="true">		
						</div>
	    			</div>
	    			<div class="col">
	    				<label class="col-form-label title-header">Capacidad Tanque(L)</label>
	    				<div class="input-group">
							<input  class="form-control" id="capacidad_m" type="number" name="capacidad_m" min="0" step="any" placeholder="Capacidad del Tanque" value="0" readonly="true">		
						</div>
	    			</div>
	    			<div class="col">
	    				<label class="col-form-label title-header">Leche en Tanque (L)</label>
	    				<div class="input-group">
							<input  class="form-control" id="queda_m" type="number" name="queda_m" min="0" step="any" placeholder="Leche en Tanque" value="0" readonly="true">		
						</div>
	    			</div>
	    			<div class="col">
	    				<label class="col-form-label title-header">Capacidad Disponible Tanque (L)</label>
	    				<div class="input-group">
							<input  class="form-control" id="capdisp_m" type="number" name="capdisp_m" min="0" step="any" placeholder="Capacidad Disponible" value="0" readonly="true">		
						</div>
	    			</div>

	    			</div>
	    		</fieldset>	
    		</div>	
      	</div>
      	<div class="modal-footer">
        	<button type="button" class="btn btn-danger" data-bs-dismiss="modal"> <i class="fas fa-window-close"></i> Cerrar</button>
        	<button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Registrar</button>
      	</div>
      	
    </div>
	</form>
  </div>
</div>
<!--/. End Modal -->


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
    <script> console.log('Hi!'); </script>
    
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

	@if(session('sin')=='valor')
	  	<script>
	  		Swal.fire({
				title: '¡Oops!, Algo no está bien',
				text:  'El valor para los campos Leche Cría AM (L) y Leche Cría PM (L), no pueden ser vacíos o nulos, por favor, se sugiere revisar y vuelva a intentarlo',
				icon:  'error',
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


	@if(session('capacidad')=='tanque')
	  	<script>
		 	Swal.fire({
                text:'Se sugiere revisar la información ingresada o realizar un registro de salida',
                icon: 'error',
                title:'La Cantidad de Entrada supera la capacidad del Tanque',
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
	const ctx = document.getElementById('myChart').getContext('2d');
	let myChart = null;
	
	document.getElementById('tiempoprod').addEventListener('change', function() {

  	var valorId = @json($finca->id_finca); 

	  var dataValue     = [];
		var labelsValue   = [];
		var nombreGrafica = "";

		const year = this.value;
	  dataValue    = [];
		labelsValue  = [];
		data_lam     = [];
		data_lpm     = [];
 
    if (year) {
    	//Grafica si cambia el a;o de registro
		
        fetch(`/home/sisga-admin/finca/${valorId}/leche-rebanho/${year}`)

            .then(response => response.json())
            .then(data => {
            	console.log(data);

            		for (var i = 0; i < data.length; i++) {
            			dataValue.push(data[i].total_cant_leche);
            			data_lam.push(data[i].total_cant_lam);
            			data_lpm.push(data[i].total_cant_lpm);
            			labelsValue.push(data[i].nombre_mes);
            			nombreGrafica = 'Curva de Producción Año '+year;
            		}
            			
                // Suponiendo que tus datos tienen 'labels' y 'values'
                var labels 		= labelsValue; 
                var values 	  = dataValue;
                var valuesAm 		= data_lam;
								var valuesPm 		= data_lpm;

               if (myChart) {
							      myChart.destroy(); // Elimina la gráfica anterior si existe
							  }	
 
               myChart = new Chart(ctx, {
						    	type: 'line',
							    data: {
							      labels: labels,//['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
							      datasets: [{
							        label: 'Producción Total Mensual',
							        data: values,//[12, 19, 3, 5, 2, 3],
							        //borderWidth: 1
							      },{
										type: 'line',
										label: 'Producción AM Mensual',
										data: valuesAm,//[50, 50, 50, 50],
										//fill: false,
										//borderColor: 'rgb(54, 162, 235)'
										borderWidth: 1,
										tension: 0.1,
									},{
										type: 'line',
										label: 'Producción PM Mensual',
										data: valuesPm,//[50, 50, 50, 50],
										//fill: false,
										//borderColor: 'rgb(54, 162, 235)'
										borderWidth: 1,
										tension: 0.1,
									}]
							    }/*,
							    
							    options: {
							      scales: {
							        y: {
							          beginAtZero: true
							        }
							      }
							    }*/
						  	});

            })
            .catch(error => console.error('Error:', error));
    }
  });

</script>
 
<script>
	

	const year = $('#tiempoprod').val();

	//let myChart = null;
 	var valorId = @json($finca->id_finca); 

	var dataValue     = [];
	var labelsValue   = [];
	var nombreGrafica = "";


	dataValue    = [];
	labelsValue  = [];
	data_lam     = [];
	data_lpm     = [];
 	
  if (year) {
    	//Grafica si cambia el a;o de registro
		
        fetch(`/home/sisga-admin/finca/${valorId}/leche-rebanho/${year}`)

            .then(response => response.json())
            .then(data => {
            	console.log(data);

            		for (var i = 0; i < data.length; i++) {
            			dataValue.push(data[i].total_cant_leche);
            			data_lam.push(data[i].total_cant_lam);
            			data_lpm.push(data[i].total_cant_lpm);
            			labelsValue.push(data[i].nombre_mes);
            			nombreGrafica = 'Curva de Producción Año '+year;
            		}
            			
                // Suponiendo que tus datos tienen 'labels' y 'values'
                var labels 		= labelsValue; 
                var values 	  = dataValue;
                var valuesAm 		= data_lam;
								var valuesPm 		= data_lpm;

               if (myChart) {
							      myChart.destroy(); // Elimina la gráfica anterior si existe
							  }	
 
               myChart = new Chart(ctx, {
						    	type: 'line',
							    data: {
							      labels: labels,//['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
							      datasets: [{
							        label: 'Producción Total Mensual',
							        data: values,//[12, 19, 3, 5, 2, 3],
							        //borderWidth: 1
							      },{
										type: 'line',
										label: 'Producción AM Mensual',
										data: valuesAm,//[50, 50, 50, 50],
										//fill: false,
										//borderColor: 'rgb(54, 162, 235)'
										borderWidth: 1,
										tension: 0.1,
									},{
										type: 'line',
										label: 'Producción PM Mensual',
										data: valuesPm,//[50, 50, 50, 50],
										//fill: false,
										//borderColor: 'rgb(54, 162, 235)'
										borderWidth: 1,
										tension: 0.1,
									}]
							    }/*,
							    
							    options: {
							      scales: {
							        y: {
							          beginAtZero: true
							        }
							      }
							    }*/
						  	});

            })
            .catch(error => console.error('Error:', error));
  }

</script> 





<script>

	$('#lam').on('change', function() {
	    var lt_am = parseFloat($("#lam").val()); 
	    var lt_pm = parseFloat($("#lpm").val()); 
	    
	    var lt_cria_am = parseFloat($("#lcrias_am").val());
	    var lt_cria_pm = parseFloat($("#lcrias_pm").val()); 
	    
	    var lt_disponible = parseFloat($("#queda").val());
	    var capacidad 	  = parseFloat($("#capacidad").val());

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
	    
	    
	 
	    if ( (dispo_entrada > capacidad) ) {
	        Swal.fire({
	                text:'Se sugiere revisar la información ingresada o realizar un registro de salida',
	                icon: 'error',
	                title:'La Cantidad de Entrada supera la capacidad del Tanque'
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
	    
	    if ( (dispo_entrada > capacidad) ) {
	        Swal.fire({
	                text:'Se sugiere revisar la información ingresada o realizar un registro de salida',
	                icon: 'error',
	                title:'La Cantidad de Entrada supera la capacidad del Tanque'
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

	    if ( (dispo_entrada > capacidad) ) {
	        Swal.fire({
	                text:'Se sugiere revisar la información ingresada o realizar un registro de salida',
	                icon: 'error',
	                title:'La Cantidad de Entrada supera la capacidad del Tanque'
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


	    if ( (dispo_entrada > capacidad) ) {
	        Swal.fire({
	                text:'Se sugiere revisar la información ingresada o realizar un registro de salida',
	                icon: 'error',
	                title:'La Cantidad de Entrada supera la capacidad del Tanque'
	            });
	    } 
	}); 


</script>

<script >
	$('#destino_Entrega2').change(function(event){
        $("#cliente_entrega").attr('readonly', true);
	});  

    $('#destino_Entrega1').change(function(event){
        $("#cliente_entrega").attr('readonly', false);
	});  
</script>



<script>

	//Permite filtrar y cargar el select tipologia de forma dinamica de forma dinamica.
	$('#taque').change(function(event){

	var finca_id = @json($finca->id_finca);	
	
    $.get(`/home/sisga-admin/finca/`+finca_id+`/tanque/${event.target.value}`, function(resp,id){
    	
	        //Variables de la consulta
	        var tanque_id         = resp[0].id;
	        var capacidad   	  = resp[0].capacidad;
	        var queda       	  = resp[0].queda;
	        var capdisp         = capacidad - queda;
	        
	        $("#capacidad").val(capacidad);   
	    	  $("#queda").val(queda);
	    	  $("#capdisp").val(capdisp);
	    	   
    	}); 
	});

	$('#taque').trigger('change');



</script>

<script>
	//Agregamos los datos al modal
	$('.editmodal').on("click",  function () {

		$('#lam_m').prop('readonly', false);
    $('#lcrias_am_m').prop('readonly', false);
		$('#lpm_m').prop('readonly', false);
    $('#lcrias_pm_m').prop('readonly', false);

		var id  		= $(this).attr("data-item-id");
		var fecha  	   	= $(this).attr("data-item-fecha");
		var sala		= $(this).attr("data-item-vaquera");
		var idtanque	= $(this).attr("data-item-id_tanque");
		var ltam  	   	= $(this).attr("data-item-ltam");
		var ltpm  	   	= $(this).attr("data-item-ltpm");
		var ltcria_am  	= $(this).attr("data-item-ltcria_am");
		var ltcria_pm	= $(this).attr("data-item-ltcria_pm");

		var capacidad	= $(this).attr("data-item-capacidad");
		var queda		= $(this).attr("data-item-queda");
	
		var cant		= $(this).attr("data-item-cant");
		
		var cant_entrada	= $(this).attr("data-item-cant_entrada");

		var statusam  = $(this).attr('data-item-status-am');
    var statuspm  = $(this).attr('data-item-status-pm');
 		
    var capdisptanque = capacidad - queda;

 		if (statusam==="1") {
        $('#lam_m').prop('readonly', true);
        $('#lcrias_am_m').prop('readonly', true);
    }

    if (statuspm==="1") {
        $('#lpm_m').prop('readonly', true);
        $('#lcrias_pm_m').prop('readonly', true);
    }


		$("#id_m").val(id);
		$("#fecha_m").val(fecha);
		$("#salaordenho_m").val(sala);
		$("#tanque_m").val(idtanque);
		$("#lam_m").val(ltam);
		$("#lpm_m").val(ltpm);

		$("#lcrias_am_m").val(ltcria_am);
		$("#lcrias_pm_m").val(ltcria_pm);
		$("#lttotales_m").val(cant);

		$("#lentrada_m").val(cant_entrada);
		$("#capacidad_m").val(capacidad);
		$("#queda_m").val(queda);
		
		$("#capdisp_m").val(capdisptanque);

		$('#editmodal').modal('show');


		//Permite filtrar y cargar el select tipologia de forma dinamica de forma dinamica.
		$('#tanque_m').change(function(event){

		var finca_id = @json($finca->id_finca);	
	
	    $.get(`/home/sisga-admin/finca/`+finca_id+`/tanque/${event.target.value}`, function(resp,id){
	    	
		        //Variables de la consulta
	    
		        var tanque_id         	  = resp[0].id;
		        var capacidad_tanque   	  = resp[0].capacidad;
		        var queda_tanque       	  = resp[0].queda;
		        
		        $("#capacidad_m").val(capacidad_tanque);   
		    	$("#queda_m").val(queda_tanque);
		    	  
	    	}); 
		});

		$('#tanque_m').trigger('change');

		$('#lam_m').on('change', function() {
		    var lt_am_m = parseFloat($("#lam_m").val()); 
		    var lt_pm_m = parseFloat($("#lpm_m").val()); 
		    
		    var lt_cria_am_m = parseFloat($("#lcrias_am_m").val());
		    var lt_cria_pm_m = parseFloat($("#lcrias_pm_m").val()); 
		    
		    var lt_disponible_m = parseFloat($("#queda_m").val());
		    var capacidad_m 	  = parseFloat($("#capacidad_m").val());

		    var lt_total_m = (lt_am_m + lt_pm_m + lt_cria_am_m + lt_cria_pm_m);
		    var entrada_m  = (lt_am_m + lt_pm_m);

		    var dispo_entrada_m = (lt_disponible_m + entrada_m);

	    	$("#lttotales_m").val(lt_total_m);
	    	$("#lentrada_m").val(entrada_m);
	    
	    	/*
	    	if ( (dispo_entrada_m > capacidad_m) ) {
	        Swal.fire({
	                text:'Se sugiere revisar la información ingresada o realizar un registro de salida',
	                icon: 'error',
	                title:'La Cantidad de Entrada supera la capacidad del Tanque'
	            });
	    	} 
	        */    	        
		}); 

		$('#lpm_m').on('change', function() {
	    
	    var lt_am_m = parseFloat($("#lam_m").val()); 
	    var lt_pm_m = parseFloat($("#lpm_m").val()); 

	    var lt_cria_am_m = parseFloat($("#lcrias_am_m").val());
	    var lt_cria_pm_m = parseFloat($("#lcrias_pm_m").val()); 
	    
	    var lt_disponible_m = parseFloat($("#queda_m").val());
	    var capacidad_m 	  = parseFloat($("#capacidad_m").val());

	    var lt_total_m = (lt_am_m + lt_pm_m + lt_cria_am_m + lt_cria_pm_m);
		
		var entrada_m  = (lt_am_m + lt_pm_m);

		var dispo_entrada_m = (lt_disponible_m + entrada_m); 

	    $("#lttotales_m").val(lt_total_m);
		$("#lentrada_m").val(entrada_m);
	    	/*
		    if ( (dispo_entrada_m > capacidad_m) ) {
		        Swal.fire({
		                text:'Se sugiere revisar la información ingresada o realizar un registro de salida',
		                icon: 'error',
		                title:'La Cantidad de Entrada supera la capacidad del Tanque'
		            });
		    } 
    		*/
		});

	$('#lcrias_am_m').on('change', function() {


	    var lt_am_m = parseFloat($("#lam_m").val()); 
	    var lt_pm_m = parseFloat($("#lpm_m").val()); 

	    var lt_cria_am_m = parseFloat($("#lcrias_am_m").val());
	    var lt_cria_pm_m = parseFloat($("#lcrias_pm_m").val()); 
	    
	    var lt_disponible_m = parseFloat($("#queda_m").val());
	    var capacidad_m 	= parseFloat($("#capacidad_m").val());

	    var lt_total_m = (lt_am_m + lt_pm_m + lt_cria_am_m + lt_cria_pm_m);
	    var entrada_m  = (lt_am_m + lt_pm_m);
	    
	    var dispo_entrada_m = (lt_disponible_m + entrada_m); 

	    $("#lttotales_m").val(lt_total_m);
		$("#lentrada_m").val(entrada_m);

		/*
	    if ( (dispo_entrada_m > capacidad_m) ) {
	        Swal.fire({
	                text:'Se sugiere revisar la información ingresada o realizar un registro de salida',
	                icon: 'error',
	                title:'La Cantidad de Entrada supera la capacidad del Tanque'
	            });
	    } 
	    */
	}); 

	$('#lcrias_pm_m').on('change', function() {
	    var lt_am_m = parseFloat($("#lam_m").val()); 
	    var lt_pm_m = parseFloat($("#lpm_m").val());

	    var lt_cria_am_m = parseFloat($("#lcrias_am_m").val());
	    var lt_cria_pm_m = parseFloat($("#lcrias_pm_m").val()); 
	    
	    var lt_disponible_m = parseFloat($("#queda_m").val());
	    var capacidad_m 	  = parseFloat($("#capacidad_m").val());

	    var lt_total_m = (lt_am_m + lt_pm_m + lt_cria_am_m + lt_cria_pm_m);
	    
	    var entrada_m  = (lt_am_m + lt_pm_m);
	    
	    var dispo_entrada_m = (lt_disponible_m + entrada_m); 

	    $("#lttotales_m").val(lt_total_m);
		$("#lentrada_m").val(entrada_m);

		/*
	    if ( (dispo_entrada_m > capacidad_m) ) {
	        Swal.fire({
	                text:'Se sugiere revisar la información ingresada o realizar un registro de salida',
	                icon: 'error',
	                title:'La Cantidad de Entrada supera la capacidad del Tanque'
	            });
	    } 
	    */
	}); 



	}); 
</script> 





@stop
