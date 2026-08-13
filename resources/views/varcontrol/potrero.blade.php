@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row">
		<div class="col my-2">
			 <a href="{{route('admin',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left text-primary"></i></a>
		</div>
		<div class="col my-2">
			<!-- Button trigger modal -->
			<button type="button" class="btn btn-primary btn-sm float-right" data-bs-toggle="modal" data-bs-target="#crearModal"><i class="fas fa-plus"></i> 
			  Crear Potrero
			</button>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12 my-3"> <!-- Col1 -->
			<div class="card">
	              	<div class="card-header">
	              		<div class="row">
	              			<div class="col">
	              				<label class="card-title title-label">Potrero</label>
	              			</div>
	              			<div class="col-4">
	              				<input type="text" name="potrero_search" id="potrero_search" class="form-control float-right" placeholder="Buscar Potrero">	
	              			</div>
	              		</div>
	              	</div>
	              
	              <!-- /.card-header -->
	              <div class="card-body table-responsive p-0" 	style="height: 420px;">
	              	<div class="row">
	              		<div class="col">
	              			<table class="table table-hover text-nowrap table-bordered" id="resultTable">
			                  <thead>
			                    <tr>
			                      <th>Id</th>
			                      <th>Nombre</th>
			                      <th>Pasto</th>
			                      <th style="text-align:center;">Acción</th>
			                    </tr>
			                  </thead>
			                  <tbody>
			                    @foreach($potrero as $item)
			                    <tr>
			                      <td>{{$item->id}}</td>
			                      <td>{{$item->nombre}}</td>
			                      <td>
		                      		@php
		                      			$arrPasto = [];
		                      			$stringPasto = null;
		                      		@endphp
			                      	@foreach($item->sgPasto as $itemPasto)
			                      		[{{$itemPasto->nombre}}]
			                      		@php
			                      			$arrPasto [] = $itemPasto->id;
			                      			$stringPasto = implode(',',$arrPasto);
			                      		@endphp
			                      	@endforeach
			                      </td>
			                      <td style="text-align:center;"> 
			                      	<!-- Button trigger modal -->
															<button type="button" class="btn alert-success btn-sm editmodal" data-bs-toggle="modal" data-bs-target="#editmodal" data-item-id="{{$item->id}}" data-item-nombre="{{$item->nombre}}" data-item-idpasto="{{$stringPasto}}" ><i class="fas fa-edit"></i>
															</button>
							                <form action="{{route('potrero.eliminar',[$finca->id_finca, $item->id])}}" class="d-inline form-delete" method="POST">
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
  	<form action="{{ route ('potrero.crear', $finca->id_finca) }}" method="POST">
	@csrf
    	<div class="modal-content">
      <div class="modal-header">
        <label class="modal-title fs-5 title-label" id="exampleModalLabel">Crear Registro de Potrero</label>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
        	<div class="col">        		
	    			<div class="input-group input-group-sm mb-3">
					  <span class="input-group-text" id="pasto">Nombre Potrero</span>
					  <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="nombre" id="nombre">
						</div>
        	</div>
        	
        </div>	
        <div class="row">
        	<fieldset class="block-fieldset">
        		<div class="row">
        			
        				@foreach($pasto as $item)
			        		<div class="col-4 my-2">        		
				        		<div class="form-check">
										  <input class="form-check-input" type="checkbox" value="{{$item->id}}" name="idpasto[]" id="pasto_{{$item->id}}">
										  <label class="form-check-label" for="flexCheckDefault">
										    {{$item->nombre}}
										  </label>
										</div>
			        		</div>
        				@endforeach
       
        		</div>
        	</fieldset>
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
	<form action="{{ route ('potrero.editar', $finca->id_finca) }}" method="POST">
	@csrf
  	<div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Editar Registro de Potrero</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">

        	<div class="col oculto">
        		
						<div class="input-group input-group-sm mb-3">
						  <span class="input-group-text" id="inputGroup-sizing-sm-editar">Id</span>
						  <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="idpotrero" id="idpotrero">
						</div>

        		
        	</div>

        	<div class="col">
        		
						<div class="input-group input-group-sm mb-3">
						  <span class="input-group-text" id="inputGroup-sizing-sm-editar">Nombre Potrero</span>
						  <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="nombre" id="editnombre">
						</div>

        		
        	</div>
        </div>
        
        <div class="row">
        	<fieldset class="block-fieldset">
        		<div class="row">
        			
        				@foreach($pasto as $item)
			        		<div class="col-4 my-2">        		
				        		<div class="form-check">
										  <input class="form-check-input" type="checkbox" value="{{$item->id}}" name="idpastoedit[]" id="pastoedit_{{$item->id}}">
										  <label class="form-check-label" for="flexCheckDefault">
										    {{$item->nombre}}
										  </label>
										</div>
			        		</div>
        				@endforeach
       
        		</div>
        	</fieldset>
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
				title: 'Potrero!',
				text:  'Registro agregado Satisfacoriamente',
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

  	@error('nombre')
    	<script>
	  		Swal.fire({
				text:'El campo Nombre de es obligatorio o ya existe',
				icon: 'error',
				title:'¡Ups! Ha fallado el Registro de Potrero'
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
	      $("#potrero_search").on("keyup", function() {
	        var value = $(this).val().toLowerCase();
	        $("#resultTable tr").filter(function() {
	          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
	        });
	      });
	    });
	</script>

	<script>
	  //Agregamos los datos al modal
	  $(document).on("click", ".editmodal" ,function () {
	     
	     	
	      //Variables desde el foreach
	      var id            	= $(this).attr('data-item-id');  
	      var nombre        	= $(this).attr('data-item-nombre'); 
	      var stringIdPasto  	= $(this).attr('data-item-idpasto');  
	      
	      let arr = stringIdPasto.split(',');  
	      const checkboxes = document.querySelectorAll('input[name="idpastoedit[]"]');
	      
	      $("#idpotrero").val(id);
	      $("#editnombre").val(nombre);
	
      	/*Limpiamos todos los checkbox*/
				document.querySelectorAll('input[type=checkbox]').forEach(function(checkElement) {
       	 checkElement.checked = false;
    		});

	      checkboxes.forEach(checkbox => {
	        if (arr.includes(checkbox.value)) {
	          checkbox.checked = true;
	        }
	      });
	  }); 

	</script> 


@stop
