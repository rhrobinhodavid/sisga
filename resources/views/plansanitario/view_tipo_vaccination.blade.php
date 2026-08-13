@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row">
		<div class="col my-2">
			 <a href="{{route('vacunacion.index',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left text-primary"></i></a>
		</div>
		<div class="col my-2">
			<!-- Button trigger modal -->
			<button type="button" class="btn btn-primary btn-sm float-right" data-bs-toggle="modal" data-bs-target="#crearModal"><i class="fas fa-plus"></i> 
			  Crear Tipo Vacunación
			</button>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12 my-3"> <!-- Col1 -->
			<div class="card">
	              	<div class="card-header">
	              		<div class="row">
	              			<div class="col">
	              				<label class="card-title title-label">Tipo de Vacunación</label>
	              			</div>
	              			<div class="col-4">
	              				<input type="text" name="categoria_search" id="categoria_search" class="form-control float-right" placeholder="Buscar información de vacunación">	
	              			</div>
	              		</div>
	              	</div>
	              
	              <!-- /.card-header -->
	              <div class="card-body table-responsive p-0" style="height:300px;" >
	              	<div class="row">
	              		<div class="col">
	              			<table class="table table-hover text-nowrap" id="resultTable">
			                  <thead>
			                    <tr>
			                      <th>ID</th>
			                      <th>Tipo de Vacunación</th>
                                  <th>Categoría</th>
			                      <th style="text-align:center;">Acción</th>
			                    </tr>
			                  </thead>
			                  <tbody>
			                    @foreach($tipoVacunacion as $item)
			                    <tr>
			                      <td>{{$loop->iteration}}</td>
			                      <td>{{$item->tipo}}</td>
                                  <td>{{$item->nombre}}</td>
			                      <td style="text-align:center;"> 
			                      	<!-- Button trigger modal -->
									<button type="button" class="btn alert-success btn-sm editmodal" data-bs-toggle="modal" data-bs-target="#editmodal" data-item-id="{{$item->id}}" data-item-tipo="{{$item->tipo}}" data-item-categoria="{{$item->categoria_id}}" data-item-nombrecategoria="{{$item->nombre}}" ><i class="fas fa-edit"></i>
									</button>

					                <form action="{{route('vacunatipo.destroy',[$finca->id_finca, $item->id])}}" class="d-inline form-delete" method="POST">
					                @method('DELETE')
					                @csrf
					                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
					            	</form> 
					            	</td>
			                    </tr>
			                   	@endforeach
			                  </tbody>
			                </table>
	              		</div>
	              	</div>
	              </div>
	              <!-- /.card-body -->
	              <div class="card-footer clearfix">

	              </div>
	        </div>
		</div>
	</div>
</div>


<!-- Modal Crear-->
<div class="modal fade" id="crearModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog">
  	<form action="{{ route ('vacunatipo.store', $finca->id_finca) }}" method="POST">
	@csrf
    	<div class="modal-content">
      <div class="modal-header">
        <label class="modal-title fs-5 title-label" id="exampleModalLabel">Crear Tipo Vacunación</label>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
        	<div class="col">
        		
    			<div class="input-group input-group-sm mb-3">
				  <span class="input-group-text" id="inputGroup-sizing-sm">Vacunación</span>
				  <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="vacunacion" id="vacunacion">
				</div>
        		
        	</div>
        </div>
		<div class="row">
			<div class="col">
				<div class="form-floating">
                    
				<select class="form-select" id="floatingSelect" aria-label="Floating label select example" name="categoria">
					<option value="" selected>Selecciona un Grupo</option>
					@foreach($categoria as $cat)
					<option value="{{$cat->id}}">{{$cat->nombre}}</option>
					@endforeach
				</select>
				<label for="floatingSelect">Grupo de Vacunación</label>
				</div>
			</div>
		</div>	
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary">Registrar</button>
      </div>
    	</div>
	</form>
  </div>
</div>

<!--/END Modal  -->


<!-- Edit Modal -->
<div class="modal fade" id="editmodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
	<form action="{{ route ('vacunatipo.show', [$finca->id_finca, $item->id]) }}" method="PUT">
	@csrf
  	<div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Editar Tipo Vacunación</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
        	<div class="col">
        		
    			<div class="input-group input-group-sm mb-3 oculto">
				  <span class="input-group-text" id="inputGroup-sizing-sm-id">Id</span>
				  <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="idtipovacuna" id="idtipovacuna">
				</div>
				
				<div class="input-group input-group-sm mb-3">
				  <span class="input-group-text" id="inputGroup-sizing-sm-editar">Vacunación</span>
				  <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="tipovacuna" id="tipovacuna">
				</div>
        		
        	</div>
        </div>
		<div class="row">
			<div class="col">
				<div class="form-floating">
				<select class="form-select" aria-label="Floating label select example" name="categoriamodal" id="categoriamodal">
					
					<option value=" ">Seleccione una categoria</option>

					@foreach($categoria as $cat)
						<option value="{{$cat->id}}">{{$cat->nombre}}</option>
					@endforeach
				</select>
				<label for="floatingSelect">Grupo de Vacunación</label>
				</div>
			</div>
		</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary">Guardar</button>
      </div>
    </div>
  	</div>
  </form>
</div>


@stop

@section('css')
<!-- CSS only -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
    <link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/admin_custom.css">
    
@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
   
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.bundle.js" integrity="sha512-zO8oeHCxetPn1Hd9PdDleg5Tw1bAaP0YmNvPY8CwcRyUk7d7/+nyElmFrB6f7vg4f7Fv4sui1mcep8RIEShczg==" crossorigin="anonymous"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>

<script> console.log('Hi!'); </script>

<script type="text/javascript">
    $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
    $(".alert-dismissible").alert('close');
	});
</script>
    {!! Html::script('js/jquery-3.5.1.min.js')!!}
    {!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}
  	{!! Html::script('js/dropdown.js')!!}
  	{!! Html::script('js/sweetalert2.js')!!}	


  	@if(session('reg')=='ok')
	  	<script>
	  		Swal.fire({
				title: '¡Tipo de Vacunación!',
				text:  'Registro agregado Satisfactoriamente',
				icon:  'success'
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

  	@error('vacunacion')
    	<script>
	  		Swal.fire({
				text:'El nombre o tipo de vacunación es obligatorio o ya existe',
				icon: 'error',
				title:'¡Ops! Ha fallado el Registro de Tipo de Vacunacion'
			})
	  	</script>
    @enderror

	@error('categoria')
    	<script>
	  		Swal.fire({
				text:'El grupo de Vacunación es un campo obligatorio',
				icon: 'error',
				title:'¡Ops! Ha fallado el Registro de Grupo de Vacunación'
			})
	  	</script>
    @enderror

	@error('tipovacuna')
    	<script>
	  		Swal.fire({
				text:'El nombre o tipo de vacunación es obligatorio o ya existe',
				icon: 'error',
				title:'¡Ops! Ha fallado el Registro de Tipo de Vacunacion'
			})
	  	</script>
    @enderror

	@error('categoriamodal')
    	<script>
	  		Swal.fire({
				text:'El grupo de Vacunación es un campo obligatorio',
				icon: 'error',
				title:'¡Ops! Ha fallado el Registro de Grupo de Vacunación'
			})
	  	</script>
    @enderror



    @error('nomcategoria')
    	<script>
	  		Swal.fire({
				text:'El nombre de la Categoría es obligatorio o ya existe',
				icon: 'error',
				title:'¡Ups! Ha fallado el Registro de Categoría'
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
	      $("#categoria_search").on("keyup", function() {
	        var value = $(this).val().toLowerCase();
	        $("#resultTable tbody tr").filter(function() {
	          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
	        });
	      });
	    });
	</script>

	<script>
	  //Agregamos los datos al modal
	  $(document).on("click", ".editmodal" ,function () {
	    
	      //Variables desde el foreach
	      var id            = $(this).attr('data-item-id');  
	      var tipo        	= $(this).attr('data-item-tipo');  
	      var idcategoria   = $(this).attr('data-item-categoria');
		  var categoria   	= $(this).attr('data-item-nombrecategoria');  

	      $("#idtipovacuna").val(id);
	      $("#tipovacuna").val(tipo);
		  $("#categoriamodal").val(idcategoria);

	  }); 

	</script> 


@stop
