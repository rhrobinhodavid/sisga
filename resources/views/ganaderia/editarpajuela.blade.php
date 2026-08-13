@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row">
		<div class="col-md-12 min-cards"> <!-- Col1 -->
			<div class="card">
	              	<div class="card-header">
	                	<div class="col title-header">Editando Ficha de Pajuela</div>
	              	</div>
	              	@if(session('msj'))
		 			<div class="alert alert-success alert-dismissible fade show" role="alert">
				  		<strong>¡Felicidades!</strong> {{ session('msj') }}
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;</span>
						</button>
					</div>
		 			@endif
	              <!-- /.card-header -->
	              <div class="card-body">
	              	<div class="row">
	              		<div class="col">
	              			<div class="col title-header">Datos de Pajuela</div>
	              			        <div class="form-registro">
          				<form action="{{ route ('pajuela.update', [$pajuela->id, $finca->id_finca]) }}" method="POST">
			            @method('PUT')
			            @csrf
			            @error('serie')
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                  <span>
                    <strong>¡Atención! </strong>El campo Serie de Pajuela es obligatorio o <strong>Ya existe</strong>
                  </span>
                  
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                @enderror
                @error('raza')
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                  <span>
                    <strong>Atención! </strong>El campo Raza es obligatorio.
                  </span>         
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                @enderror
                <div class="row">
                  <div class="col-3">
                    <div class="form-group">
                      <label class="col-form-label">Serie:</label>
                            <input 
                            class="form-control" 
                            id="serie" 
                            type="text" 
                            name="serie"
                            readonly="true"  
                            placeholder="Ingrese el Nro. de Pajuela" 
                            value="{{ $pajuela->serie }}"> 
                    </div>
                  </div>
                  <div class="col-3">
                    <div class="form-group">
                      <label class="col-form-label">Nombre Corto:</label>
                            <input 
                            class="form-control" 
                            id="nomb" 
                            type="text" 
                            name="nomb"  
                            placeholder="Nombre Corto"
                            value="{{ $pajuela->nomb }}">
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="form-group">
                    <label class="col-form-label">Nombre Largo:</label>
                            <input 
                            class="form-control" 
                            id="nombrelargo" 
                            type="text" 
                            name="nombrelargo"  
                            placeholder="Nombre largo de Pajuela" value="{{ $pajuela->nombrelargo }}">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col"> 
                    <div class="form-group">
                      <!--Se utiliza para filtrar la raza segun la especie-->   
                      <label class="col-form-label">Especie:</label> 
                              <select class="form-select" name="especie" aria-label="select example">
                                      <option value="">Seleccione una opción</option>
                                      @foreach ($especie as $item)
                                        <option value="{{ $item->id }}"
                                          @if($item->id == $especie_finca)
                                          selected
                                          @endif 
                                          >{{ $item->nombre." (".$item->nomenclatura.")" }}
                                        </option>
                                    @endforeach() 
                                  </select> 
                              </div>  
                  </div>
                  <div class="col">
                    <div class="form-group">
                      <label class="col-form-label">Raza:</label> 
                        <select class="form-select" name="raza" aria-label="select example">
                            <option value="">Seleccione una Raza</option>
                            <option value="{{$pajuela->nombreraza}}"selected>{{$pajuela->nombreraza}}</option>
                                
                            @foreach ($raza as $item)
                              <option value="{{ $item->nombreraza }}">{{ $item->descripcion." (".$item->nombreraza.")" }}
                              </option>
                            @endforeach() 
                        </select>  
                    </div>    
                  </div>
                  <div class="col">
                    <div class="form-group">
                      <label class="col-form-label">SEXADA:</label> 
                        <select class="form-select" name="sexado" aria-label="select example">
                            <option value="{{$pajuela->sexada}}"selected>
                              @if($pajuela->sexada) SI @else NO @endif</option>
                              @if($pajuela->sexada)
                                <option value="0">NO</option>
                              @else
                                <option value="1">SI</option>
                              @endif
                        </select>  
                    </div>    
                  </div>

                </div>
                <div class="row">
                  <div class="col">
                    <div class="form-group">
                      <label class="col-form-label">Fecha Registro:</label>
                            <input 
                            class="form-control" 
                            id="fecr" 
                            type="date" 
                            name="fecr"  
                            value="{{ $pajuela->fecr }}">   
                    </div>
                    
                  </div>
                  <div class="col">
                    <div class="form-group">
                      <label class="col-form-label">Fecha Nacimiento:</label>
                            <input 
                            class="form-control" 
                            id="fnac" 
                            type="date" 
                            name="fnac"  
                            value="{{ $pajuela->fnac  }}"> 
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col">
                    <div class="form-group">
                      <label class="col-form-label">Ubicación:</label>
                            <input 
                            class="form-control" 
                            id="ubica" 
                            type="text" 
                            name="ubica"  
                            placeholder="Ubicación" value="{{ $pajuela->ubica }}">
                    </div>
                  </div>
                  <div class="col">
                    <div class="form-group">
                      <label class="col-form-label">Origen:</label>
                            <input 
                            class="form-control" 
                            id="orig" 
                            type="text" 
                            name="orig"  
                            placeholder="Origen" value="{{ $pajuela->orig }}">
                </div>
                  </div>
                </div> 
        </div>
	              		</div>
	              		<div class="col">
	              			 <div class="col title-header">Stock de Pajuela</div>

	              			  <div class="form-group">
                  <label class="col-form-label">Cant. Entrada:</label>
                        <input 
                        class="form-control" 
                        id="min" 
                        type="number" 
                        name="mini"  
                        min="0" 
                        pattern="^[0-9]+"
                        placeholder="Cantidad Entrada" 
                        value="{{ $pajuela->mini }}">
                  <label class="col-form-label">Cant. Salida:</label>
                        <input 
                        class="form-control" 
                        id="maxi" 
                        type="number" 
                        name="maxi" 
                        min="0" 
                        pattern="^[0-9]+" 
                        placeholder="Cantidad Salida" 
                        value="{{ $pajuela->maxi }}">      
                   <label class="col-form-label">Cantidad Disponible:</label>
                        <input 
                        class="form-control" 
                        id="cant" 
                        type="number" 
                        name="cant"
                        min="0" 
                        pattern="^[0-9]+" 
                        placeholder="Cantidad Disponible" 
                        value="{{ $pajuela->cant }}">
                  <label class="col-form-label">Unidad:</label>
                        <input 
                        class="form-control" 
                        id="unid" 
                        type="text" 
                        name="unid"  
                        placeholder="Unidad" value="{{ $pajuela->unid }}"> 
                    <label class="col-form-label">Observación:</label>
                        <input 
                        class="form-control text-area" 
                        id="obser" 
                        type="text"
                        name="obser"
                        maxlength="130"                   
                        value="{{ $pajuela->obser }}">
          </div>
	              		</div>
	              	</div>

	              </div>
	              	<!-- /.card-body -->
	              	<div class="card-footer clearfix">
	              	<button type="submit" class="btn alert-success aling-boton">
			            <i class="fas fa-save"></i> 
			        	    Guardar</button>
			            <a href="{{ route('pajuela',$finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
 					</div>
				</div>  
				</form>
	        </div>
	        </div>
		</div>
	</div>

<div class="row my-4">
    <div class="col">
        <ul class="nav nav-tabs">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="#listipo"><label class="title-table">Listado de Pajuelas</label></a>
            </li>
        </ul>
        <div class="row mr-4 ml-4">
          <table class="table table-tipologia">
      <thead class="bck-ground">
        <tr>
          <th scope="col">Serie</th>
          <th scope="col">Raza</th>
          <th scope="col">F. de Reg</th>
          <th scope="col">F. de Nac</th>
          <th scope="col" style="text-align:center;">Ubica</th>
          <th scope="col" style="text-align:center;">C. Entrada</th>
          <th scope="col" style="text-align:center;">C. Salida</th>
          <th scope="col" style="text-align:center;">C. Disp</th>
          <th scope="col" style="text-align:center;">Unid</th>
          <th scope="col">Observación</th>
        </tr>
      </thead>
      <tbody>   
          <tr>
            <td>
              {{ $pajuela->serie }}
            </td>
            <td>
           {{ $pajuela->nombreraza }}         
            </td>
            <td>
              {{\Carbon\Carbon::parse($pajuela->fecr)->format('d-m-Y')}}
            </td>
            <td>
              {{\Carbon\Carbon::parse($pajuela->fnac)->format('d-m-Y')}}
            </td>
            <td style="text-align:center;">
              {{ $pajuela->ubica }}
            </td>
            <td style="text-align:center;">
              {{ $pajuela->mini }}
            </td>
            <td style="text-align:center;">
              {{ $pajuela->maxi }}
            </td>
             <td style="text-align:center;">
              {{ $pajuela->cant }}
            </td>
            <td style="text-align:center;">
              {{ $pajuela->unid }}
            </td>
             <td>
              {{ $pajuela->obser }}
            </td>
          </tr>
      </tbody>
    </table>
        </div>
</div>

</div>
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
    

@stop
