@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
    <div class="row"> <!-- Datos de Preñez-->
        <div class="col-md-12"> <!-- Col1 -->
            <div class="card min-cards">
            <form action="{{ route('aborto_ft.crear', [$finca->id_finca, $series->id]) }}" method="POST" class="form-trans">
                @csrf
                <div class="card-header">
                	<div class="col">
                		<h3 class="card-title title-header">Registro de Aborto</h3>	
                	</div>
                    @if(session('msj'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>¡Felicidades!</strong> {{ session('msj') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    @error('freg')
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                      <span>
                        <strong>¡Atención! </strong>El campo Fecha Registro es Requerido.
                      </span>
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    @enderror
                    @error('tgv')
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                      <span>
                        <strong>¡Atención! </strong>El campo Trimestre es Requerido.
                      </span>
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    @enderror
                    @error('causa')
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                      <span>
                        <strong>¡Atención! </strong>El campo Causa es Requerido.
                      </span>
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    @enderror
                    @error('observacion')
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                      <span>
                        <strong>Atención! </strong>El campo Observación es Requerido.
                      </span>         
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    @enderror    
                	<div class="col">
                		<div class="form-check aling-boton my-2">
                			<label class="col-form-label mr-3">Método de Preñez:</label>
        	              	<input 
        	                  type="radio" 
        	                  aria-label="Radio button for following text input"
        	                  name="metodo_prenez"
        	                  id="mia" 
        	                  readonly="true" 
                            value="Inseminación Artificial / Monta Natural Controlada" 
        	                  {!! $servicioActivo?"checked":"" !!}>
        	                  
        	                  <label class="checkbox"  for= "metodo_prenez">Inseminación Artificial / Monta Natural Controlada</label>
        	              	<input 
        	                  type="radio" 
        	                  aria-label="Radio button for following text input"
        	                  name="metodo_prenez"
        	                  id="nral"
                            readonly="true"
                            value="Monta Natural (Libre)"
        	                  {!! $servicioActivo?"":"checked" !!}>
        	                  <label class="checkbox"  for="metodo_prenez">Monta Natural (Libre)</label>
        	           </div>	
                	</div>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col oculto">
                          <label class="col-form-label oculto">idSerie:</label>
                                <input 
                                class="form-control oculto" 
                                id="idserie" 
                                type="text" 
                                name="idserie"
                                readonly="true" 
                                value="{{$series->id}}">   
                        </div>
                        <div class="col oculto">
                          <label class="col-form-label oculto">tgesta:</label>
                                <input 
                                class="form-control oculto" 
                                id="tgesta" 
                                type="text" 
                                name="tgesta"
                                readonly="true" 
                                value="{{$tgesta}}">   
                        </div>
                        <div class="col oculto">
                          <label class="col-form-label oculto">tsecado:</label>
                                <input 
                                class="form-control oculto" 
                                id="tsecado" 
                                type="text" 
                                name="tsecado"
                                readonly="true" 
                                value="{{$tsecado}}">   
                        </div>
                        <div class="col">
                          <label class="col-form-label">Serie:</label>
                                <input 
                                class="form-control" 
                                id="serie" 
                                type="text" 
                                name="serie"
                                readonly="true" 
                                value="{{$series->serie}}">   
                        </div>
                        <div class="col">
                          <label class="col-form-label">Fec. Nac.:
                          </label>
                          <div class="input-group mb-3">
                          <input 
                          type="date" 
                          name="fnac"
                          id="fnac"
                          min="1980-01-01" 
                          max="2031-12-31"
                          class="form-control" 
                          readonly="true"
                          value="{{$series->fnac}}"
                          title="{{$series->fnac}}"
                          aria-label="fnac" aria-describedby="basic-addon2">
                          <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span></div>
                        </div>
                        <div class="col">
                          <label class="col-form-label">Edad (A-M):</label>
                                <input 
                                class="form-control" 
                                id="edad" 
                                type="text" 
                                name="edad"
                                readonly="true"
                                value="{{$edad}}">   
                        </div>
                        <div class="col">
                          <label class="col-form-label">Raza:</label>
                                <input 
                                class="form-control" 
                                id="raza" 
                                type="text" 
                                name="raza"
                                readonly="true"
                                value="{{$raza->nombreraza}}">   
                        </div>
                        <div class="col">
                          <label class="col-form-label">Peso Actual:</label>
                                <input 
                                class="form-control" 
                                id="pesoactual" 
                                type="text" 
                                name="pesoactual"
                                readonly="true" 
                                value="{{$series->pesoactual}}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                                <label class="col-form-label">Condición Corporal:</label>
                                    <input 
                                    class="form-control" 
                                    id="condicorpo" 
                                    type="text" 
                                    name="condicorpo"
                                    readonly="true"
                                    value="{{$condicorpo->nombre_condicion}}">   
                        </div>
                        <div class="col">
                	  		<label class="col-form-label">Fec. Ultimo Servicio:</label>
                			    <div class="input-group mb-3">
            					  	<input 
            					  	type="date" 
            					  	id="fecus"
            					  	name="fecus"
            					  	min="1980-01-01" 
            				  		max="2031-12-31"
            					  	class="form-control" 
            					  	readonly="true"
            					  	value="{{$series->fecus}}"
            					  	aria-label="fecu" aria-describedby="basic-addon2">
            						<span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                				</div>
            	  		</div>
            		    <div class="col">
            	  			<label class="col-form-label">Fec. Ultimo Parto:</label>
            			    <div class="input-group mb-3">
            				  	<input 
            				  	type="date" 
            				  	id="fecup"
            				  	name="fecup"
            				  	min="1980-01-01" 
            			  		max="2031-12-31"
            				  	class="form-control" 
            				  	readonly="true"
            				  	value="{{$series->fecup}}"
            				  	aria-label="fecup" aria-describedby="basic-addon2">
            					<span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
            				</div>
            	  		</div>
                        <div class="col">
                            <label class="col-form-label">F. Estimada de Preñez:
                                </label>
                            <div class="input-group mb-3">
                                <input 
                                type="date" 
                                id="festipre"
                                name="festipre"
                                min="1980-01-01" 
                                max="2031-12-31"
                                class="form-control" 
                                readonly="true"
                                value="{{$festipre}}"
                                aria-label="festipre" aria-describedby="basic-addon2">
                                <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                            </div>  
                        </div>  
                    </div>
                    <div class="row">
                            <div class="col">
                            	<label class="col-form-label">F. Apróx de Parto:</label>
                              	<div class="input-group mb-3">
                                <input 
                                type="date" 
                                id="faproparto"
                                name="faproparto"
                                min="1980-01-01" 
                                max="2031-12-31"
                                class="form-control" 
                                readonly="true"
                                value="{{$faproparto}}"
                                aria-label="faproparto" aria-describedby="basic-addon2">
                                <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                              </div>
                            </div>
                            <div class="col">
                            	<label class="col-form-label" id="labeldias">Días de Preñez:</label>
                                    <input 
                                    class="form-control" 
                                    id="diaprenez" 
                                    type="number" 
                                    name="diaprenez"
                                    min="0"
                                    max="365"
                                    readonly="true" 
                                    value="{{$diasprenez}}"
                                    > 
                                <label class="col-form-label" id="labelmeses">Meses de Preñez:</label>
                                    <input 
                                    class="form-control" 
                                    id="mesesprenez" 
                                    type="number" 
                                    name="mesesprenez"
                                    min="0"
                                    max="9"
                                    {!!$mesesprenez==null?" ":"readonly " !!}
                                    value="{{$mesesprenez}}"
                                    >     
                            </div>
                            <div class="col">
                                <label class="col-form-label">F. Registro:</label>
                                <div class="input-group mb-3">
                                    <input 
                                    type="date" 
                                    id="freg"
                                    name="freg"
                                    min="1980-01-01" 
                                    max="{{$fechaHoy}}"
                                    class="form-control" 
                                    value="{{old('fecr')}}"
                                    aria-label="freg" aria-describedby="basic-addon2">
                                    <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span> 
                                </div>
                            </div>
                            <div class="col">
                                <label class="col-form-label title-tipo">Causa:</label>
                                    <select class="form-select" name="causa" aria-label="select example">
                                      <option value="" selected>Seleccione una opción</option>
                                      @foreach ($causa as $item)
                                      <option value="{{ $item->nombre }}">{{ $item->nombre }}
                                      </option>
                                      @endforeach() 
                                    </select>  
                            </div>
                             <div class="col">
                                <label class="col-form-label title-tipo">Trimestre:</label>
                                    <select class="form-select" name="tgv" aria-label="select example">
                                      <option value="" selected>Seleccione una opción</option>
                                      @foreach ($trimestreG as $item)
                                      <option value="{{ $item->t1_name }}">{{ $item->t1_name }}
                                      </option>
                                      <option value="{{ $item->t2_name }}">{{ $item->t2_name }}
                                      </option>
                                      <option value="{{ $item->t3_name }}">{{ $item->t3_name }}
                                      </option>
                                      @endforeach() 
                                    </select>  
                            </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label class="col-form-label" id="labeldias">Observación:</label>
                                <input 
                                class="form-control" 
                                id="observacion" 
                                type="text" 
                                name="observacion"
                                value="{{old('obser')}}"
                                > 
                        </div>
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer clearfix">
                  <button type="submit" class="btn alert-success aling-boton">
                  <i class="fas fa-save"></i> Registrar</button>
                  <a href="{{ route('series_activas',$finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> volver</a>
                </div> <!-- /.card footer-->
        </form>
            </div>
        </div>
    </div>
    <div class="row">
          <div class="col-md-12"> <!-- Listado de Nacimiento para la serie -->
              <div class="card ">
                <div class="card-header">
                  <h3 class="card-title title-header">Lista de Abortos Registrados</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                <thead>
                   <tr>
                    <th scope="col">Serie</th>
                    <th scope="col">Fecha de Registro</th>
                    <th scope="col">Causa</th>
                    <th scope="col" style="text-align: center; ">D.Preñez</th>
                    <th scope="col">Observación</th>
                    <th scope="col">Acción</th>
                  </tr>
                </thead>
                <tbody>
                 @foreach($aborto as $item)
                  <tr>
                    <td>
                      {{ $item->serie }}
                    </td>
                    <td>                      
                      {{\Carbon\Carbon::parse($item->fecr)->format('d-m-Y')}}
                    </td>
                    <td>
                      {{ $item->causa}}
                    </td>
                    <td style="text-align: center; ">
                      {{ $item->diap}}
                    </td>
                    <td>
                      {{ $item->obser }}
                    </td>
                    <td>
                      @if(!$item->estemporada)
                        @if($loop->first)
                          <form action="{{route('aborto_ft.eliminar',[$finca->id_finca, $series->id, $item->id]) }}" class="d-inline form-delete" method="POST">
                          @method('DELETE')
                          @csrf
                            <button type="submit" class="btn btn-danger btn-sm">
                              <i class="far fa-trash-alt"></i>
                            </button>
                          </form> 
                        @endif
                      @endif
                    </td>
                  </tr>
                  @endforeach()
                </tbody>
                </table>  
                </div>
                <!-- /.card-body -->
                <div class="card-footer clearfix">
               
                </div>
              </div>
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
  <!-- JavaScript Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>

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

    @if(session('aborto')=='tempactiva')
      <script>
        Swal.fire({
        title: '¡Serie en Temporada de Monta Activa!',
        text:  'No se puede registrar un aborto por esta vía, ya que esta serie está en una temporada de Monta que no se ha cerrado',
        icon:  'info'
      })
      </script>
    @endif

  @if (session('mensaje')=='info')
      <script>
        Swal.fire({
        text:'El registro no pudeo ser guardado',
        icon: 'error',
        title:'¡Registro no Salvado!'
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
   @if (session('info')=='ok')
      <script>
        Swal.fire({
        text:'Esta serie No posee un Registro de Preñez Registrado',
        icon: 'info',
        title:'¡Registro de Parto!'
      })
      </script>
   @endif
   @if (session('infoser')=='ok')
      <script>
        Swal.fire({
        text:'Este Registro de Preñez no tiene un Servicio Registrado',
        icon: 'error',
        title:'¡Registro de Preñez Sin Servicio Previo!'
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

    $('.form-trans').submit(function(e){
  
      var fecus = new Date(document.getElementById('fecus').value);    
      var fecharegistro = new Date(document.getElementById('fecharegistro').value);
      
      if (fecus > fecharegistro) {
        e.preventDefault();
        Swal.fire({
        text:'La Fecha "Último Servicio" no puede ser posterior a la fecha "Registro" del servicio',
        icon: 'error',
        title:'¡Rango de Fecha No valido!'
        })
      }
    }); 
    </script>  

@stop
