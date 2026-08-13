@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row my-2">
		<!--<h3 class="title-header">Tiempos de Gestación</h3>-->
  		<div class="col"> 
    		<div role="tabpanel">
			    <ul class="nav nav-tabs" role="tablist">
			      <li class="nav-item title-tipo" role="presentation">
			        <a class="nav-link active" href="#seccion1" arial-controls="seccion1" data-toggle="tab" role="tab">Trimestres Gestación </i></a>
			      </li>
			    </ul>
    			<div class="tab-content">
      			<div class="tab-pane active" role="tabpanel" id="seccion1">
      				<form action="{{ route('trimestre.crear', $finca->id_finca) }}" method="POST" class="form-trans">
        			@csrf
      					<div class="col-md-12 my-2"> <!-- Col1 -->
      				@if(session('msj'))
			          <div class="alert alert-success alert-dismissible fade show" role="alert">
			              <strong>¡Felicidades!</strong> {{ session('msj') }}
			            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
			                <span aria-hidden="true">&times;</span>
			            </button>
			          </div>
			        @endif
					@error('name1')
						<div class="alert alert-warning alert-dismissible fade show" role="alert">
							<span>
								<strong>Atención! </strong>El campo Nombre 1 es requerido.
							</span>         
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
					@enderror		
					@error('valor1')
						<div class="alert alert-warning alert-dismissible fade show" role="alert">
							<span>
								<strong>Atención! </strong>El campo Valor 1 es requerido.
							</span>         
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
					@enderror
					
					@error('name2')
						<div class="alert alert-warning alert-dismissible fade show" role="alert">
							<span>
								<strong>Atención! </strong>El campo Nombre 2 es requerido.
							</span>         
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
					@enderror		
					@error('valor2')
						<div class="alert alert-warning alert-dismissible fade show" role="alert">
							<span>
								<strong>Atención! </strong>El campo Valor 2 es requerido.
							</span>         
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
					@enderror
					@error('name3')
						<div class="alert alert-warning alert-dismissible fade show" role="alert">
							<span>
								<strong>Atención! </strong>El campo Nombre 3 es requerido.
							</span>         
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
					@enderror		
					@error('valor3')
						<div class="alert alert-warning alert-dismissible fade show" role="alert">
							<span>
								<strong>Atención! </strong>El campo Valor 3 es requerido.
							</span>         
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
					@enderror		

					<div class="row my-4">
						<div class="col">
							<label class="col-form-label title-tipo">Nombre 1: </label>
							<input 
			              	class="form-control" 
			              	id="name1" 
			              	type="text" 
			              	name="name1"
							placeholder="1er Trimestre"  
			              	value="{{old('$tG->t1_name')}}"
							  {!! $count_tG>0?"readonly=true":"" !!}
			              	>
							
							<label class="col-form-label title-tipo">Valor 1: </label>
							<input 
			              	class="form-control" 
			              	id="valor1" 
			              	type="number" 
			              	min="1"
			              	max="999"
			              	placeholder="1"
			              	name="valor1"
			              	value="{{old('$tG->t1')}}"
							  {!! $count_tG>0?"readonly=true":"" !!}
			              	>
						</div>
						<div class="col">
							<label class="col-form-label title-tipo">Nombre 2: </label>
							<input 
			              	class="form-control" 
			              	id="name2" 
			              	type="text" 
			              	name="name2"
							placeholder="2do Trimestre"  
			              	value="{{old('$tG->t2_name')}}"
							  {!! $count_tG>0?"readonly=true":"" !!}
			              	>

							<label class="col-form-label title-tipo">Valor 2: </label>
			              	<input 
			              	class="form-control" 
			              	id="valor2" 
			              	type="number" 
			              	min="1"
			              	max="999"
			              	name="valor2"
			              	placeholder="1"
			              	value="{{old('$tG->t2')}}"
							  {!! $count_tG>0?"readonly=true":"" !!}
			              	>
						</div>
						<div class="col">
							<label class="col-form-label title-tipo">Nombre 3: </label>
							<input 
			              	class="form-control" 
			              	id="name3" 
			              	type="text" 
			              	name="name3"
							placeholder="3er Trimestre"  
			              	value="{{old('$tG->t3_name')}}"
							  {!! $count_tG>0?"readonly=true":"" !!}
			              	>
							<label class="col-form-label title-tipo">Valor 3: </label>
			              	<input 
			              	class="form-control" 
			              	id="valor3" 
			              	type="number" 
			              	min="1"
			              	max="999"
			              	placeholder="1" 
			              	name="valor3"
			              	value="{{old('$tG->t3')}}"
							  {!! $count_tG>0?"readonly=true":"" !!}
			              	>	
						</div>
					</div>
					<div class="row">
						<div class="card-footer clearfix">
				            
				            <button type="submit" class="btn alert-success aling-boton" title="Registrar Información">
				            <i class="fas fa-save"></i> Registrar</button>
				            
				            <a href="{{ route('admin',$finca->id_finca) }}" class="btn btn-warning aling-boton" title="Volver"><i class="fas fa-arrow-left"></i> Volver</a>
  						</div>
					</div>
				</div>
				</form>	
				<div class="col-md-12 my-4">
					<table class="table table-striped title-tipo">
	                  <thead>
	                    <tr>
	                      <th style="width: 15%; text-align: center;">Nombre 1</th>
	                      <th style="width: 15%; text-align: center;">Valor 1 (días)</th>
	                      <th style="width: 15%; text-align: center;">Nombre 2</th>
	                      <th style="width: 15%; text-align: center;">Valor 2 (días)</th>
                          <th style="width: 15%; text-align: center;">Nombre 3</th>
	                      <th style="width: 15%; text-align: center;">Valor 3 (días)</th>
	                      <th style="width: 20%; text-align: center;">Acción</th>
	                    </tr>
	                  </thead>
	                  <tbody>
	                  	@foreach($tG as $item)
	                    <tr>
	                      <td style="text-align: center;">
							{{$item->t1_name}}
	                      </td>
	                      <td style="text-align: center;">
							{{$item->t1}}
	                      </td>
	                      <td style="text-align: center;">
							{{$item->t2_name}}
	                      </td>
	                      <td style="text-align: center;">
							{{$item->t2}}
	                      </td>
	                      <td style="text-align: center;">
							{{$item->t3_name}}
	                      </td>
						  <td style="text-align: center;">
							{{$item->t3}}
						</td>
	                      <td style="text-align: center;">
	                      	<a href="{{route('trimestre.editar', [$finca->id_finca, $item->id] ) }}" class="btn alert-success btn-sm" title="Editar Tiempo de Gestación">
								<i class="fas fa-solid fa-edit"></i>
				            </a>
	                      </td>
	                    </tr>
	                  </tbody>
	                  @endforeach()
	            	</table>
				</div>
      			</div>
    		</div>
  		</div>
	</div>
</div><!-- /.container-->	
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
    {!! Html::script('js/jquery-3.5.1.min.js')!!}
  	{!! Html::script('js/dropdown.js')!!}
  	{!! Html::script('js/sweetalert2.js')!!}	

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

      
    @if(session('msj_t')=='tG')
        <script>
            Swal.fire({
            title: '¡Tiempos de Gestación!',
            text:  'Finca sin Tiempo de Gestación , ¡Valla! a la Sección Variables de Control y Agregue un Valor.  ',
            icon:  'info'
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
  

@stop
