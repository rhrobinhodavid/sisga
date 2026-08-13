@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
<div class="row my-2">
	<div class="col min-cards">
		<a href="{{ route('ciclo',[$finca->id_finca, $temp_reprod->id]) }}" class="btn btn-success float-right mr-2" title="Crear Ciclo" alt="Crear Ciclo"><i class="fas fa-plus"></i></a>
	</div>
</div>
<div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title title-header">Temporada de Monta</h3>
                <form method="GET" action="{{route('temporada.detalle', [$finca->id_finca, $temp_reprod->id]) }}" role="search">
               	 	<div class="card-tools search-table">
                    <div class="input-group input-group-sm" style="width: 250px;">
                      <input type="text" name="ciclo" id="ciclo" class="form-control float-right" placeholder="Buscar Ciclo...">
                        <div class="input-group-append">
                          <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                	</div>
	            </form>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                  <thead>
                    <tr>
                      <th style="width: 30%">Nombre de Monta</th>
                      <th style="width: 10%">F. Inicial</th>
                      <th style="width: 10%">F. Final</th>
                      <th style="width: 10%; text-align: center;">Duración (M-D)</th>
                      <th style="width: 10%;">Tipo de Monta</th>
                      <th style="width: 20%; text-align: center;">Acción</th>
                    </tr>
                  </thead>
                  <tbody>
                  	@foreach($ciclo as $item)
	                    <tr> 	
	                      <td>
	                       	<a href=" {{route('ciclo.detalle',[$finca->id_finca , $temp_reprod->id, $item->id_ciclo]) }}">
	                      		{{ $item->ciclo }}
	                        </a>
	                      </td>
	                     
	                      <td>
	                      	{{\Carbon\Carbon::parse($item->fechainicialciclo )->format('d-m-Y')}}
	                      </td>
	                      <td>
	                      	{{\Carbon\Carbon::parse($item->fechafinalciclo)->format('d-m-Y')}}
	                      </td>
	                      <td style="width: 10%; text-align: center;">
	                      	{{ $item->duracion }}
	                      </td>
                         <td>
                          {{ $item->nombre }}
                        </td>
                      <td style="width: 20%; text-align: center;">
                      	<a href=" {{ route ('serieslotemonta',[$finca->id_finca, $temp_reprod->id, $item->id_ciclo]) }}" class="btn alert-success btn-sm" title="Series para Reproducción">
                        <i class="fas fa-solid fa-plus"></i>
                        Agregar Series a la Monta
          						  </a>
                        <a href="{{ route ('lotemonta',[$finca->id_finca, $temp_reprod->id, $item->id_ciclo]) }} " class="btn alert-success btn-sm" title="Crear Lote de Monta">
                          <i class="fas fa-chart-pie mr-1"></i>Crear Lote de Monta
                        </a>
                      </td>
                    </tr>
                    @endforeach()
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
</div>

</div>
@stop

@section('css')
<!-- CSS only -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
    <link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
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
    {!! Html::script('js/jquery-3.5.1.min.js')!!}
  	{!! Html::script('js/dropdown.js')!!}
  	{!! Html::script('js/sweetalert2.js')!!}
    {!! Html::script('bootstrap4-duallistbox/jquery.bootstrap-duallistbox.js')!!}  	
    
  	@if(session('mensaje')=='ok')
	  	<script>
	  		Swal.fire({
				title: '¡Eliminado!',
				text:  'Registro Eliminado Satisfacoriamente',
				icon:  'success'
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

  		@if (session('msj_monta')=='n_lotemonta')
	  	<script>
	  		Swal.fire({
				text:'Debe crear un lote de monta para este ciclo',
				icon: 'info',
				title:'¡Ciclo sin lote de monta asignado!'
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
			cancelButtonText: 'Cancelar',
			allowOutsideClick: true
		}).then((result)=>{
			if (result.value){
				this.submit();
			}
		})
    });	
    </script>  
    

@stop
