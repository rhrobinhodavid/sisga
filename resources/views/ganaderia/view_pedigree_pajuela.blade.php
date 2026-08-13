@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row">
		<div class="col my-2">
			 <a href="{{url(url()->previous())}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left text-primary"></i></a>
		</div>
		<div class="col my-2">
			<!-- Button trigger modal -->
			<button type="button" class="btn btn-primary btn-sm float-right crearModal" data-bs-toggle="modal" data-bs-target="#crearModal"><i class="fas fa-prescription-bottle"></i>
        Crear Pedigree
			</button>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12 my-3"> <!-- Col1 -->
			<div class="card">
	              	<div class="card-header">
	              		<div class="row">
	              			<div class="col">
	              				<label class="card-title title-label">Registro de Pedigree de Toro | Pajuela</label>
	              			</div>
	              			<div class="col-4">
	              				<input type="text" name="categoria_search" id="categoria_search" class="form-control float-right" placeholder="Buscar información de Toro | Pajuela">	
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
			                      <th>SERIE | PAJUELA</th>
                                  <th>PADRE</th>
                                  <th>ABUELO PATERNO</th>
                                  <th>PADRE DE ABUELO PATERNO (PGS)</th>
								  <th>MADRE DE ABUELO PATERNO (PGD)</th>

                                  <th>ABUELA PATERNA</th>
                                  <th>PADRE ABUELA PATERNA (MGS)</th>
								  <th>MADRE ABUELA PATERNA (MGD)</th>

								  <th>MADRE</th>
                                  <th>ABUELO MATERNO</th>
                                  <th>PADRE DE ABUELO MATERNO (PGS)</th>
								  <th>MADRE DE ABUELO MATERNO (PGD)</th>

                                  <th>ABUELA MATERNA</th>
                                  <th>PADRE ABUELA MATERNA (MGS)</th>
								  <th>MADRE ABUELA MATERNA (MGD)</th>
                                  <th>TIPO REGISTRO</th>

			                      <th style="text-align:center;">Acción</th>
			                    </tr>
			                  </thead>
			                  <tbody>
                                @foreach($pedigreePajuela as $pedigree)
                                    <tr>
                                        <td>{{$pedigree->id}}</td>
                                        <td>{{$pedigree->serie}}</td>
                                        
										<td>{{$pedigree->padre}}</td>
                                        
										<td>{{$pedigree->padre_p}}</td>
										<td>{{$pedigree->padre_p_p}}</td>
										<td>{{$pedigree->padre_p_m}}</td>
                                        
										<td>{{$pedigree->padre_m}}</td>
                                        <td>{{$pedigree->padre_m_p}}</td>
										<td>{{$pedigree->padre_m_m}}</td>
                                        
										<td>{{$pedigree->madre}}</td>
                                        <td>{{$pedigree->madre_p}}</td>
										<td>{{$pedigree->madre_p_p}}</td>
										<td>{{$pedigree->madre_p_m}}</td>

										<td>{{$pedigree->madre_m}}</td>
										<td>{{$pedigree->madre_m_p}}</td>
										<td>{{$pedigree->madre_m_m}}</td>
										<td>
                                            @if($pedigree->tipo_pedigree=='T')    
                                                TORO
                                            @else
                                                PAJUELA    
                                            @endif
                                        </td>
                                        <td style="text-align:center;">
                                            <!-- Button trigger modal -->
                                            <button type="button" class="btn alert-success btn-sm editmodal" data-bs-toggle="modal" data-bs-target="#editmodal" data-pedigree-id="{{$pedigree->id}}" data-pedigree-serie="{{$pedigree->serie}}" data-pedigree-padre="{{$pedigree->padre}}"  
                                            data-pedigree-padre-p="{{$pedigree->padre_p}}" data-pedigree-padre-p-p="{{$pedigree->padre_p_p}}" data-pedigree-padre-p-m="{{$pedigree->padre_p_m}}" data-pedigree-padre-m="{{$pedigree->padre_m}}"  data-pedigree-padre-m-p="{{$pedigree->padre_m_p}}" 
                                            data-pedigree-padre-m-m="{{$pedigree->padre_m_m}}" data-pedigree-madre="{{$pedigree->madre}}"  data-pedigree-madre-p="{{$pedigree->madre_p}}" data-pedigree-madre-p-p="{{$pedigree->madre_p_p}}" data-pedigree-madre-p-m="{{$pedigree->madre_p_m}}" 
                                            data-pedigree-madre-m="{{$pedigree->madre_m}}" data-pedigree-madre-m-p="{{$pedigree->madre_m_p}}" data-pedigree-madre-m-m="{{$pedigree->madre_m_m}}" data-pedigree-tipo-pedigree="{{$pedigree->tipo_pedigree}}"><i class="fas fa-edit"></i>
                                            </button>

                                            <form action="{{route('view_pedigree_paju.destroy',[$finca->id_finca, $pedigree->id])}}" class="d-inline form-delete" method="POST">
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
  <div class="modal-dialog  modal-lg">
  	<form action="{{ route ('view_pedigree_paju.store', $finca->id_finca) }}" method="POST">
	@csrf
    	<div class="modal-content">
      <div class="modal-header">
        <label class="modal-title fs-5 title-label" id="exampleModalLabel">Registro  Pedigree</label>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
            <div class="col my-2">
                <fieldset class="block-fieldset">
                    <div class="row">
                        <div class="col">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="tipopedigree" id="tipopedigree1" value="T" checked>
                                <label class="form-check-label title-label" for="tipopedigree1">
                                    Toro
                                </label>
                                </div>
                                <div class="form-check">
                                <input class="form-check-input" type="radio" name="tipopedigree" id="tipopedigree2" value="P">
                                <label class="form-check-label title-label" for="tipopedigree2">
                                    Pajuela
                                </label>
                                </div>
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <fieldset class="block-fieldset">
                    <div class="row">
                        <div class="col  my-2" id="col-pajuela">
                            <select class="form-select" aria-label="Default select example" name="pajuela" id="idpajuela">
                                <option selected>Seleccione una Pajuela</option>
                                    @foreach($pajuela as $item)
                                        <option value="{{$item->serie}}">{{$item->serie}}</option>
                                    @endforeach        
                            </select>
                        </div>

                         <div class="col  my-2" id="col-toro">
                            <select class="form-select" aria-label="Default select example" name="toro" id="idtoro">
                                <option selected>Seleccione una Toro</option>
                                    @foreach($toro as $item)
                                        <option value="{{$item->serie}}">{{$item->serie}}</option>
                                    @endforeach        
                            </select>
                        </div>

                    </div>
                </fieldset>
            </div>
        </div>
        
        <div class="row">
            <div class="col my-2 mb-4">
             
                    <div class="row">
                        <div class="col mb-4">
                           <div class="family-tree">
                                <div class="tree-nodo">
                                    <div class="tree-padres nodo">
                                        <p class="title-header">Serie Padre:
                                            <input type="text" class="form-control" placeholder="Padre" aria-label="padre" aria-describedby="basic-addon1" name="padre">
                                        </p>
                                    </div>
                                    <div class="tree-padres nodo">
                                        <p class="title-header">Serie Madre:
                                            <input type="text" class="form-control" placeholder="Madre" aria-label="madre" aria-describedby="basic-addon1" name="madre">   
                                        </p>
                                    </div>
                                </div>
                                <div class="tree-nodo">
                                    <div class="tree-abuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Padre" aria-label="padre" aria-describedby="basic-addon1" name="pp">
                                        </p>
                                    </div>
                                    <div class="tree-abuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Madre" aria-label="madre" aria-describedby="basic-addon1" name="pm"> 
                                        </p>
                                    </div>
                                    <div class="tree-abuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Padre" aria-label="padre" aria-describedby="basic-addon1" name="mp">
                                        </p>
                                    </div>
                                    <div class="tree-abuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Madre" aria-label="madre" aria-describedby="basic-addon1" name="mm">
                                        </p>
                                    </div>
                                </div>
                                <div class="tree-nodo">
                                    <div class="tree-bisabuelos nodo" >
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Padre" aria-label="padre" aria-describedby="basic-addon1" name="ppp">
                                        </p>
                                    </div>
                                    <div class="tree-bisabuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Madre" aria-label="madre" aria-describedby="basic-addon1" name="ppm">
                                        </p>
                                    </div>
                                    <div class="tree-bisabuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Padre" aria-label="padre" aria-describedby="basic-addon1" name="pmp">
                                        </p>
                                    </div>
                                    <div class="tree-bisabuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Madre" aria-label="madre" aria-describedby="basic-addon1" name="pmm">
                                        </p>
                                    </div>
                                    <div class="tree-bisabuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Padre" aria-label="padre" aria-describedby="basic-addon1" name="mpp">
                                        </p>
                                    </div>
                                    <div class="tree-bisabuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Madre" aria-label="madre" aria-describedby="basic-addon1" name="mpm">
                                        </p>
                                    </div>
                                    <div class="tree-bisabuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Padre" aria-label="padre" aria-describedby="basic-addon1" name="mmp">
                                        </p>
                                    </div>
                                    <div class="tree-bisabuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Madre" aria-label="madre" aria-describedby="basic-addon1" name="mmm">
                                        </p>
                                    </div>
                                </div>	
                            </div>
                        </div>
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
	<form action="{{ route ('view_pedigree_paju.create', [$finca->id_finca]) }}" method="GET">
	@csrf
  	<div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Editar Pedigree</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
        	<div class="col">
    			<div class="input-group input-group-sm mb-3 oculto">
				  <span class="input-group-text" id="inputGroup-sizing-sm-id">Id</span>
				  <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="idreg" id="idreg">
				</div>
        	</div>
        </div>

        <div class="row">
            <div class="col my-2">
                <fieldset class="block-fieldset">
                    <div class="row">
                        <div class="col">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="tipopedigree_modal" id="tipopedigree_modal1" value="T" checked>
                                <label class="form-check-label title-label" for="tipopedigree_modal1">
                                    Toro
                                </label>
                                </div>
                                <div class="form-check">
                                <input class="form-check-input" type="radio" name="tipopedigree_modal" id="tipopedigree_modal2" value="P">
                                <label class="form-check-label title-label" for="tipopedigree_modal2">
                                    Pajuela
                                </label>
                                </div>
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>

		<div class="row">
            <div class="col">
                <fieldset class="block-fieldset">
                    <div class="row">
                        <div class="col  my-2" id="col-pajuela-modal">
                            <select class="form-select" aria-label="Default select example" name="pajuelamodal" id="idpajuelamodal">
                                <option selected>Seleccione una Pajuela</option>
                                    @foreach($pajuela as $item)
                                        <option value="{{$item->serie}}">{{$item->serie}}</option>
                                    @endforeach        
                            </select>
                        </div>

                         <div class="col  my-2" id="col-toro-modal">
                            <select class="form-select" aria-label="Default select example" name="toromodal" id="idtoromodal">
                                <option selected>Seleccione una Toro</option>
                                    @foreach($toro as $item)
                                        <option value="{{$item->serie}}">{{$item->serie}}</option>
                                    @endforeach        
                            </select>
                        </div>

                    </div>
                </fieldset>
            </div>
        </div>

         <div class="row">
            <div class="col my-2 mb-4">
             
                    <div class="row">
                        <div class="col mb-4">
                           <div class="family-tree">
                                <div class="tree-nodo">
                                    <div class="tree-padres nodo">
                                        <p class="title-header">Serie Padre:
                                            <input type="text" class="form-control" placeholder="Padre" aria-label="padre" aria-describedby="basic-addon1" name="padre_modal" id="padre_modal">
                                        </p>
                                    </div>
                                    <div class="tree-padres nodo">
                                        <p class="title-header">Serie Madre:
                                            <input type="text" class="form-control" placeholder="Madre" aria-label="madre" aria-describedby="basic-addon1" name="madre_modal" id="madre_modal">   
                                        </p>
                                    </div>
                                </div>
                                <div class="tree-nodo">
                                    <div class="tree-abuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Padre" aria-label="padre" aria-describedby="basic-addon1" name="pp_modal" id="pp_modal">
                                        </p>
                                    </div>
                                    <div class="tree-abuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Madre" aria-label="madre" aria-describedby="basic-addon1" name="pm_modal" id="pm_modal"> 
                                        </p>
                                    </div>
                                    <div class="tree-abuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Padre" aria-label="padre" aria-describedby="basic-addon1" name="mp_modal" id="mp_modal">
                                        </p>
                                    </div>
                                    <div class="tree-abuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Madre" aria-label="madre" aria-describedby="basic-addon1" name="mm_modal" id="mm_modal">
                                        </p>
                                    </div>
                                </div>
                                <div class="tree-nodo">
                                    <div class="tree-bisabuelos nodo" >
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Padre" aria-label="padre" aria-describedby="basic-addon1" name="ppp_modal" id="ppp_modal">
                                        </p>
                                    </div>
                                    <div class="tree-bisabuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Madre" aria-label="madre" aria-describedby="basic-addon1" name="ppm_modal" id="ppm_modal">
                                        </p>
                                    </div>
                                    <div class="tree-bisabuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Padre" aria-label="padre" aria-describedby="basic-addon1" name="pmp_modal" id="pmp_modal">
                                        </p>
                                    </div>
                                    <div class="tree-bisabuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Madre" aria-label="madre" aria-describedby="basic-addon1" name="pmm_modal" id="pmm_modal">
                                        </p>
                                    </div>
                                    <div class="tree-bisabuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Padre" aria-label="padre" aria-describedby="basic-addon1" name="mpp_modal" id="mpp_modal">
                                        </p>
                                    </div>
                                    <div class="tree-bisabuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Madre" aria-label="madre" aria-describedby="basic-addon1" name="mpm_modal" id="mpm_modal">
                                        </p>
                                    </div>
                                    <div class="tree-bisabuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Padre" aria-label="padre" aria-describedby="basic-addon1" name="mmp_modal" id="mmp_modal">
                                        </p>
                                    </div>
                                    <div class="tree-bisabuelos nodo">
                                        <p class="title-header">
                                            <input type="text" class="form-control" placeholder="Madre" aria-label="madre" aria-describedby="basic-addon1" name="mmm_modal" id="mmm_modal">
                                        </p>
                                    </div>
                                </div>	
                            </div>
                        </div>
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
				title: '¡Registro Pedigree!',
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
	    
        
        if ($('#tipopedigree_modal1').is(':checked')) {
            // $('#idpajuela').empty();
            $("#col-pajuela-modal").addClass("oculto");
            $("#col-toro-modal").removeClass("oculto");
        }

        if ($('#tipopedigree_modal2').is(':checked')) {
            // $('#idtoro').empty();
            $("#col-toro-modal").addClass("oculto");
            $("#col-pajuela-modal").removeClass("oculto");
        }
           
        $('#tipopedigree_modal1').on('change', function() {
            if ($(this).is(':checked') ) {
             // $('#idpajuela').empty();
                $("#col-pajuela-modal").addClass("oculto");
                $("#col-toro-modal").removeClass("oculto");
            }
        })
        
        $('#tipopedigree_modal2').on('change', function() {
            if ($(this).is(':checked') ) {
            //  $('#idtoro').empty();
                $("#col-toro-modal").addClass("oculto");
                $("#col-pajuela-modal").removeClass("oculto");
            }
        })

		//Variables para los campos
		var id            = $(this).attr('data-pedigree-id');  
		var serie         = $(this).attr('data-pedigree-serie');  
		var padre   	  = $(this).attr('data-pedigree-padre');
       

        var padre_p   	  = $(this).attr('data-pedigree-padre-p');
		var padre_p_p     = $(this).attr('data-pedigree-padre-p-p');
        var padre_p_m     = $(this).attr('data-pedigree-padre-p-m');

        var padre_m       = $(this).attr('data-pedigree-padre-m');
        var padre_m_p     = $(this).attr('data-pedigree-padre-m-p');
        var padre_m_m     = $(this).attr('data-pedigree-padre-m-m');

        var madre   	  = $(this).attr('data-pedigree-madre');

        var madre_p   	  = $(this).attr('data-pedigree-madre-p');
        var madre_p_p     = $(this).attr('data-pedigree-madre-p-p');
        var madre_p_m     = $(this).attr('data-pedigree-madre-p-m');

        var madre_m       = $(this).attr('data-pedigree-madre-m');
        var madre_m_p     = $(this).attr('data-pedigree-madre-m-p');
        var madre_m_m     = $(this).attr('data-pedigree-madre-m-m');

        var tipopedigree     = $(this).attr('data-pedigree-tipo-pedigree');
	
		$("#idreg").val(id);
		$("#padre_modal").val(padre);
        $("#madre_modal").val(madre);
        $("#pp_modal").val(padre_p);
        $("#pm_modal").val(padre_m);
        $("#mp_modal").val(madre_p);
        $("#mm_modal").val(madre_m);
        $("#ppp_modal").val(padre_p_p);
        $("#ppm_modal").val(padre_p_m);
        $("#pmp_modal").val(padre_m_p);
        $("#pmm_modal").val(padre_m_m);
        $("#mpp_modal").val(madre_p_p);
        $("#mpm_modal").val(madre_p_m);
        $("#mmp_modal").val(madre_m_p);
        $("#mmm_modal").val(madre_m_m);
        

        if(tipopedigree=="T"){
            $("#tipopedigree_modal1").prop("checked", true);
            $("#col-pajuela-modal").addClass("oculto");
            $("#col-toro-modal").removeClass("oculto");
            $("#idtoromodal").val(serie);
            
        }
        if(tipopedigree=="P"){
           $("#tipopedigree_modal2").prop("checked", true);
           $("#col-toro-modal").addClass("oculto");
           $("#col-pajuela-modal").removeClass("oculto");
           $("#idpajuelamodal").val(serie);
        }
         

	  }); 

	</script> 

    <script>
	  //Agregamos los datos al modal
	  $(document).on("click", ".crearModal" ,function () {
      
        if ($('#tipopedigree1').is(':checked')) {
            // $('#idpajuela').empty();
            $("#col-pajuela").addClass("oculto");
            $("#col-toro").removeClass("oculto");
        }
        if ($('#tipopedigree2').is(':checked')) {
            // $('#idtoro').empty();
            $("#col-toro").addClass("oculto");
            $("#col-pajuela").removeClass("oculto");
        }
                
        $('#tipopedigree1').on('change', function() {
            if ($(this).is(':checked') ) {
             // $('#idpajuela').empty();
                $("#col-pajuela").addClass("oculto");
                $("#col-toro").removeClass("oculto");
            }
        })
        
        $('#tipopedigree2').on('change', function() {
            if ($(this).is(':checked') ) {
            //  $('#idtoro').empty();
                $("#col-toro").addClass("oculto");
                $("#col-pajuela").removeClass("oculto");
            }
        })
               
       
	  }); 

	</script> 



@stop
