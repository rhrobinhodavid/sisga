@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop

@section('content')


<div class="container">
	<div class="row">
		<div class="col my-4">
			<a href="{{route('admin',$finca->id_finca)}}" class="btn btn-warning btn-sm float-left"><i class="fas fa-arrow-left"></i> Volver</a>
		</div>
		<div class="col my-4">
			<a href="{{route('crear_reporte_person',$finca->id_finca)}}" type="button" class="btn btn-primary float-right btn-sm"><i class="fas fw fa-solid fa-plus"></i> Crear Reporte</a>
		</div>
	</div>
	<div class="card">
		<div class="card-body table-responsive p-0" style="height:375px;">
			<div class="row">
				<div class="col my-4 mr-3 ml-3">
							<table class="table table-bordered table-hover text-nowrap">
	                   			<thead>
				                    <tr>
				                      <th class="title-filed" style="text-align:center;">ID</th>
				                      <th class="title-filed" style="text-align:center;">Título Reporte</th>
				                      <th class="title-filed" style="text-align:center;">Fecha de Creación</th>
				                      <th class="title-filed" style="text-align:center;">Creado Por</th>
				                      <th class="title-filed" style="text-align:center;">Acción</th>
				                    </tr>
	                  			</thead>
	                  			<tbody>
			                    	@foreach($personalReporte as $reporte)
			                    	<tr>
			                      <td style="text-align:center; font-size: 14px;">
			                      	{{$reporte->id}}
			                      </td>
			                      <td style="text-align:center; font-size: 13px;">
			                      	{{$reporte->titulo}}
			                  	  </td>
			                      <td style="text-align:center; font-size: 14px;">
			                      	 {{\Carbon\Carbon::parse($reporte->created_at)->format('d-m-Y')}}
			                      </td>
			                      <td style="text-align:center; font-size: 14px;" class="text-primary">
			                      	{{$reporte->name}} {{\Carbon\Carbon::parse($reporte->created_at)->diffForHumans()}}
			                  		</td>
			                      <td style="text-align:center; font-size: 14px;">
			                      	 	<!--
			                      	 	<a href="#" class="btn alert-success btn-sm" title="Editar">
						                	<i class="fas fa-edit"></i> 
						           	 	</a>
										-->	
						           	 	<button type="button" class="btn btn-primary btn-sm modalreport" data-bs-toggle="modal" data-bs-target="#exampleModal" data-report-id="{{$reporte->id}}" title="Descargar Reporte">
										  <i class="fas fa-download"></i>
										</button>

						            	<form action="{{route('reportepersonal.eliminar',[$finca->id_finca,$reporte->id])}}" class="d-inline form-delete" method="POST">
						                @method('DELETE')
						                @csrf
						                <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i class="fa fa-solid fa-trash"></i></button>
						            	</form> 

			                      </td>
			                    	</tr>
			                    	@endforeach
	                  			</tbody>
	                		</table>
				</div>
			</div>
		</div>
		<div class="card-footer clearfix">
	    </div>		
	</div>

</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
   	<form action="{{route('print_report_new',[$finca->id_finca])}}" method="POST" target="_blank">
   	@csrf
    <div class="modal-content">
      <div class="modal-header">
        <label class="modal-title fs-5 title-filed" id="exampleModalLabel">Tipo de Reporte</label>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      	<div class="row">
      		<div class="col mb-2 oculto">
      			<input type="text" class="form-control" placeholder="id" aria-label="id" aria-describedby="basic-addon1" name="idreport" id="idreporte">
      		</div>
      	</div>
        <div class="form-check form-check-inline">
			  <input class="form-check-input" type="radio" name="formato" id="html" value="html" checked>
			  <label class="form-check-label" for="html">Html</label>
		</div>
		<div class="form-check form-check-inline">
			  <input class="form-check-input" type="radio" name="formato" id="Pdf" value="Pdf">
			  <label class="form-check-label" for="Pdf">PDF</label>
		</div>
		<!--
		<div class="form-check form-check-inline">
			  <input class="form-check-input" type="radio" name="formato" id="excel" value="excel">
			  <label class="form-check-label" for="excel">Excel</label>
		</div>

	-->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary" id="imprimir"> Imprimir</button>
      </div>
    </div>
	</form>
  </div>
</div>


<!--/End. Modal -->



@stop


@section('css')

<!-- CSS only -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">

<!-- daterange picker -->
<link rel="stylesheet" href="/css/daterangepicker.css">
<link rel="stylesheet" href="/css/tempusdominus-bootstrap-4.css">
<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">

<link rel="stylesheet" href="/css/admin_custom.css">

@stop

@section('js')

{!! Html::script('js/jquery.min.js')!!}
{!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}
<!--{!! Html::script('js/moment.min.js')!!}-->
<!--{!! Html::script('js/package.js')!!}-->
<!--{!! Html::script('js/website.js')!!}-->
<!--{!! Html::script('js/daterangepicker.js')!!}-->
<!--{!! Html::script('js/tempusdominus-bootstrap-4.min.js')!!}-->
{!! Html::script('js/sweetalert2.js')!!}  
{!! Html::script('js/metodos.js')!!}


@if (session('reporte')=='nofound')
	<script>
		Swal.fire({
			text:'El tipo de reporte no ha sido encontrado',
			icon: 'error',
			title:'¡Reporte Personalizado!'
		})
	</script>
@endif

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

<script>

  //Agregamos los datos al modal para editar los datos
  $(document).on("click", ".modalreport" ,function () {
      
      //Variables desde el foreach
      var id   			= $(this).attr('data-report-id');      
      $("#idreporte").val(id);
      
  }); 

</script> 

<script>
 	$(document).on("click", "#imprimir" ,function () {
 		$('#exampleModal').modal('hide');
  	}); 		
</script>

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


@stop




