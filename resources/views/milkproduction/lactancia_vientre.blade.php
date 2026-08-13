@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
	
@stop

@section('content')

<div class="container">
	
	<div class="row">

		<div class="col my-3">
			<div class="btn-group" role="group" aria-label="Basic example">
				<a href="{{route('crearloteordenho',$finca->id_finca)}}" class="btn alert-success float-right mr-2" title="Lote de Ordeño" alt="Lote de Ordeño"><i class="fas fa-plus"></i> Lote de Ordeño</a>

				<a href="{{route('vistapesaje',$finca->id_finca)}}" class="btn alert-success float-right mr-2" title="Crear Pesaje" alt="Crear Pesaje"><i class="fas fa-plus"></i> Crear Pesaje</a>

				<a href="{{route('parametrizarloteprod',$finca->id_finca)}}" class="btn alert-success float-right mr-2" title="Parametrizar Lote de Producción" alt="Pametrizar Lote Producción"><i class="fas fa-plus"></i> Parametrizar Lote</a>

			</div>	
		</div>		
	</div>

	<div class="row">
		<div class="col-md-12"> <!-- Col1 -->
			<div class="card">
      	<div class="card-header">
        	<h3 class="card-title">Producción Lactea</h3>
      	</div>
              	
        <!-- /.card-header -->
        <div class="card-body table-responsive p-0" style="height:300px;">
        	<table class="table table-bordered table-hover table-head-fixed text-nowrap">
                  <thead>
                    <tr>
                      <th style="text-align:center;">#</th>
                      <th style="text-align:center;">Lote de Ordeño</th>
                      <th style="text-align:center;">Animales en Ordeño</th>
                      <th style="text-align:center;">Prod. Acumulada AM (L)</th>
                      <th style="text-align:center;">Prod. Acumulada PM (L)</th>
                      <th style="text-align:center;">Prod. Acumulada Total (L)</th>
                      <th style="text-align:center;">Último Pesaje</th>
                    
                    </tr>
                  </thead>
                  <tbody>
                  	@if($ordenhoRebano->count()>0)
	                  	@foreach($ordenhoRebano as $key => $item)
	                    <tr data-widget="expandable-table" aria-expanded="false">
	                      <td style="text-align:center;">{{$loop->iteration}}</td>
	                      <td style="text-align:center; text-transform: uppercase;">
				                    <a href="{{route('detalleloteordeno',[$finca->id_finca, encrypt($key)])}}">
				                     	{{$key}}
				                    </a>
	                    	</td>
	                      <td style="text-align:center;">{{$item->unique('id_serie')->count()}}</td>
	                      <td style="text-align:center;">{{$item->sum('lt_am')}}</td>
	                      <td style="text-align:center;">{{$item->sum('lt_pm')}}</td>
	                      <td style="text-align:center;">{{$item->sum('lttotal')}}</td>
	                      <td style="text-align:center;">
	                      	 {{\Carbon\Carbon::parse($item->max('fecha'))->format('d-m-Y')}} 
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
        
        </div>
	  	</div>
		</div>
	</div>

	<div class="row">
		<div class="col my-2">
			<fieldset class="block-fieldset">
				<div class="row">
					<div class="col my-2">
							<label> Producción Láctea</label>
					</div>
					<div class="col-3">
						<label>Lote de ordeño</label>
						<select class="form-select" aria-label="Default select example" name="loteprod" id="loteprod">
						  
						  <option selected>Seleccione una opción</option>
						  
						  @foreach($lotesOrdeno as $item)
						  
						  		<option value="{{$item->id_lote}}" selected>{{$item->nombre_lote}}</option>
						  	
						  @endforeach
						</select>
					</div>
				</div>
				<div class="row">
					<div class="col">
						<div>
						 <!-- <canvas id="myChart"></canvas> -->
						 <canvas id="myChart" width="400" height="200"></canvas>
						</div>
					</div>
				</div>
			</fieldset>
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

	@if (session('lotes')=='sinparametros')
		<script>
			Swal.fire({
				text:'Antes de crear un pesaje de lactancia, es necesario configurar los parámetros para cada lote en producción',
				icon: 'error',
				title:'¡Pesaje de Leche sin Parámetros!',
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
  let myChart;
  var valorId = @json($finca->id_finca); 

  var dataValue     = [];
	var labelsValue   = [];
	var nombreGrafica = "";

  document.getElementById('loteprod').addEventListener('change', function() {
        const id = this.value;
        dataValue    = [];
				labelsValue  = [];
        
        if (id) {
            fetch(`/home/sisga-admin/finca/${valorId}/lote-produccion/${id}`)
                .then(response => response.json())
                .then(data => {
                	
                		for (var i = 0; i < data.length; i++) {
                			dataValue.push(data[i].lttotal);
                			labelsValue.push(data[i].fecha);
                			nombreGrafica = data[i].nombre_lote;
                		}
                			
                    // Suponiendo que tus datos tienen 'labels' y 'values'
                    var  labels 	= labelsValue; 
                    var values 	  = dataValue; 

                    if (myChart) {
                        myChart.destroy(); // Elimina la gráfica anterior si existe
                    }

                    myChart = new Chart(ctx, {
                        type: 'line', // Tipo de gráfica
                        data: {
                            labels: labels,
                            datasets: [{
                                label: nombreGrafica,
                                data: values,
                                borderColor: 'rgb(75, 192, 192)',
                                tension: 0.1
                            }]
                        }
                    });
                })
                .catch(error => console.error('Error:', error));
        }
  });

</script>

<script>
	const id = $('#loteprod').val();
    dataValue    = [];
	labelsValue  = [];
        
    if (id) {
            fetch(`/home/sisga-admin/finca/${valorId}/lote-produccion/${id}`)
                .then(response => response.json())
                .then(data => {
                	
                		for (var i = 0; i < data.length; i++) {
                			dataValue.push(data[i].lttotal);
                			labelsValue.push(data[i].fecha);
                			nombreGrafica = data[i].nombre_lote;
                		}
                			
                    // Suponiendo que tus datos tienen 'labels' y 'values'
                    var  labels 	= labelsValue; 
                    var values 	  = dataValue; 

                    if (myChart) {
                        myChart.destroy(); // Elimina la gráfica anterior si existe
                    }

                    myChart = new Chart(ctx, {
                        type: 'line', // Tipo de gráfica
                        data: {
                            labels: labels,
                            datasets: [{
                                label: nombreGrafica,
                                data: values,
                                borderColor: 'rgb(75, 192, 192)',
                                tension: 0.1
                            }]
                        }
                    });
                })
                .catch(error => console.error('Error:', error));
    }
</script>	


@stop
