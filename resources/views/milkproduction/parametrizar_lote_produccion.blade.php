@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
	
@stop

@section('content')

<div class="container">	
	<div class="row">
		<div class="col my-4">
			@if(!$lotesParametrizados->count()>0)
			<!-- Button trigger modal -->
			<button type="button" class="btn btn-primary float-right" data-bs-toggle="modal" data-bs-target="#exampleModal">
			<i class="fas fa-plus"></i> Parametrizar </button>
			@endif
		</div>
		
	</div>
	<div class="row">
		<div class="col my-2">
			<div class="card">
	              <div class="card-header">
	                <h3 class="card-title">Lotes Paramétrizados</h3>
	              </div>
	              <!-- /.card-header -->
	              <div class="card-body table-responsive p-0" style="height: 180px;">
					<table class="table table-head-fixed text-nowrap">
						<thead>
							<tr>
							<th style="text-align: center;">ID</th>
							<th style="text-align: left;">LOTE</th>
							<th style="text-align: center;">INDICADOR</th>
							<th style="text-align: center;">ACCIÓN</th>
							</tr>
						</thead>
						<tbody>
							@foreach($lotesParametrizados as $item)
							<tr>
								<td style="text-align: center;">{{$item->id}}</td>
								<td style="text-align: left;">{{$item->nombre_lote}}</td>
								<td style="text-align: center;">{{$item->indicador}}</td>
								<td style="text-align: center;">
									<!-- Button trigger modal -->
									<button type="button" class="btn alert-success btn-sm editmodal" data-bs-toggle="modal" data-bs-target="#editparametro" data-item-id="{{$item->id}}" data-item-lote="{{$item->nombre_lote}}" data-item-indicador="{{$item->indicador}}" data-item-loteid="{{$item->lote_id}}">
									 	<i class="fas fa-edit"></i>
									</button>
								</td>
							</tr>
							@endforeach
							
						</tbody>
					</table>
	              </div>
	              <!-- /.card-body -->
	              <div class="card-footer clearfix">
						<div class="row">
							<div class="col">
								 <a href="{{route('producionporserie',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left text-primary"></i></a>
							</div>
						</div>
	              </div>
	        </div> <!--Col2 -->
		</div>
	</div>
</div>



<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">CONFIGURACIÓN DE UMBRAL DE PRODUCCIÓN</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
	  <form action="{{ route('saveParametrosLoteProd', [$finca->id_finca]) }}" method="POST">
      @csrf	
		<div class="modal-body">
			<div class="row">
				<div class="col">
					<label class="form-label title-filed">Lote Alta Producción</label>
					<select name="filtros[0][lote]" class="form-select" id="select_0">
						<option value="">Seleccione un Lote </option>
						
						{{--@foreach($lotesProduccion  as $lote)
						<option value="{{$lote->id_lote}}">{{$lote->nombre_lote}}</option>
						@endforeach--}}
					</select>
				</div>
				<div class="col">
					<label class="form-label title-filed">Mínimo para Alta Producción</label>
					<input type="text" name="filtros[0][valor]" class="form-control" value="{{$pP->produccionideal}}" readonly required>
				</div>
			</div>
			<div class="row">
				<div class="col">
					<label class="form-label title-filed">Lote Mediana Producción</label>
					<select name="filtros[1][lote]" class="form-select" id="select_1">
						<option value="">Seleccione un Lote </option>
						<option value="<">Menor que (<)</option>
					</select>
				</div>
				<div class="col">
					<label class="form-label title-filed">Mínimo para Mediana Producción</label>
					<input type="text" name="filtros[1][valor]" class="form-control" value="{{$pP->litrospromedioaldia}}" readonly required>
				</div>
			</div>
			<div class="row">
				<div class="col">
					<label class="form-label title-filed">Lote Baja Producción</label>
					<select name="filtros[2][lote]" class="form-select" id="select_2">
						<option value="">Seleccione un Lote </option>
						<option value="like">Contiene (LIKE)</option>
					</select>
				</div>
				<div class="col">
					<label class="form-label title-filed">Mínimo para Baja Producción</label>
					<input type="text" name="filtros[2][valor]" class="form-control" value="0" readonly required>
				</div>
			</div>
		</div>
		<div class="modal-footer">
			<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times"></i> Cerrar</button>
			<button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
		</div>
	  </form>	

    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="editparametro" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="editparametroLabel">EDITAR UMBRAL DE PRODUCCIÓN</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

	  <form action="{{ route('updateParametrosLoteProd', [$finca->id_finca]) }}" method="POST">
      @csrf	
		<div class="modal-body">
				<div class="row">
		
					<div class="col oculto">
						<label class="form-label title-filed oculto">Id</label>
						<input type="text" name="id_reg" id="id_reg" class="form-control oculto" value="" readonly>
					</div>

					<div class="col">
						<label class="form-label title-filed" id="etiquetaLote"></label>
						<select name="lote" class="form-select" id="lote">

						</select>
					</div>

					<div class="col">
						<label class="form-label title-filed" id="etiquetaValor"></label>
						<input type="text" name="valor" id="valor" class="form-control" value="" readonly required>
					</div>
					
				</div>
		</div>
		<div class="modal-footer">
			<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
			<button type="submit" class="btn btn-primary">Guardar</button>
		</div>
	  </form>	
    </div>
  </div>
</div>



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

	
	@if (session('mensaje')=='search')
      <script>
        Swal.fire({
        text:'Está intentando buscar una serie por dos identificadores únicos, se sugiere utilizar un sólo campo para la búsqueda',
        icon: 'info',
        title:'¡Busqueda equivocada!'
      })
      </script>
	@endif 


	@if (session('msj')=='succes')
      <script>
        Swal.fire({
        text:'Registro actualizado satisfactoriamente,
        icon: 'succes',
        title:'Actualización de Registro'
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

		const lotesOriginales = @json($lotesProduccion);


		$(document).ready(function() {
			const $s1 = $('#select_0');
			const $s2 = $('#select_1');
			const $s3 = $('#select_2');

			
			$s2.prop('disabled', true);
			$s3.prop('disabled', true);
			

			// Función auxiliar para llenar un select filtrando valores
			function rellenarSelect($target, data, excluidos) {
				// Guardamos el valor seleccionado actualmente para no perderlo si aún es válido
				const valorActual = $target.val();
				
				// Limpiamos el select (excepto la opción por defecto)
				$target.find('option:not(:first)').remove();

				data.forEach(lote => {
					// Solo agregamos si el ID no está en la lista de excluidos
					if (!excluidos.includes(lote.id_lote.toString())) {
						$target.append(new Option(lote.nombre_lote, lote.id_lote));
					}
				});

				// Intentamos mantener la selección previa si el valor no fue excluido
				if (excluidos.includes(valorActual)) {
					$target.val("");
				} else {
					$target.val(valorActual);
				}
			}

			// 1. Población inicial del primer Select
			rellenarSelect($s1, lotesOriginales, []);

			// 2. Evento al cambiar el Select 1
			$s1.on('change', function() {
				const val1 = $(this).val();
				
				// Actualizamos Select 2 excluyendo el valor de Select 1
				rellenarSelect($s2, lotesOriginales, [val1]);
				
				// Actualizamos Select 3 excluyendo Select 1 y el valor actual de Select 2
				rellenarSelect($s3, lotesOriginales, [val1, $s2.val()]);
				$s2.prop('disabled', false);
			});

		// 3. Evento al cambiar el Select 2
		$s2.on('change', function() {
			const val1 = $s1.val();
			const val2 = $(this).val();
			
			// Actualizamos Select 3 excluyendo valores de 1 y 2
			rellenarSelect($s3, lotesOriginales, [val1, val2]);

			$s3.prop('disabled', false);
		});

	});	

	</script>	
	

	<script>
	//Agregamos los datos al modal
	$('.editmodal').on("click",  function () {
	

		const loteProduccion = @json($lotesProduccion);
		const lotesParametrizados = @json($lotesParametrizados);

		var id  		= $(this).attr("data-item-id");
		var loteid  	= $(this).attr("data-item-loteid");
		var lote  	   	= $(this).attr("data-item-lote");
		var indicador   = $(this).attr("data-item-indicador");
	
		$('#id_reg').val(id);
		$('#valor').val(indicador);
		$("#lote").empty().append("<option value='"+loteid+"' selected>"+lote+"</option>");

		const listaDeLotesParame = lotesParametrizados.map(objeto => objeto.lote_id);
		// Filtramos el array de objetos
		const lotesFiltrados = loteProduccion.filter(lote => !listaDeLotesParame.includes(lote.id_lote));

		$.each(lotesFiltrados, function(index, item) {
			$('#lote').append($('<option>', {
				value: item.id_lote,
				text: item.nombre_lote
			}));
		});
		
		var textoTipoTituloLote = lote.toLowerCase().replace(/(^|\s)\S/g, function(primeraLetra) {
    		return primeraLetra.toUpperCase();
		});

		$("#etiquetaLote").text("Lote "+textoTipoTituloLote);
		$("#etiquetaValor").text("Mínimo para "+textoTipoTituloLote);

	}); 
</script> 

@stop
