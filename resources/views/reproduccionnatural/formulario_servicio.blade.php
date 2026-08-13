@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
  <div class="row">
    <div class="col-md-12"> <!-- Col1 -->
      <div class="card min-cards">
        <form action="{{ route('servicio_ft.crear',[$finca->id_finca, $series->id]) }}" method="POST" class="form-trans">
        @csrf
        <div class="card-header">
          <h3 class="card-title title-header">Registro de Servicio</h3>
            <div class="form-check form-switch aling-boton my-2">
              <input 
                  type="radio" 
                  aria-label="Radio button for following text input"
                  name="serie_macho"
                  id="serie_paju" value="1" checked>
                  <label class="checkbox"  for= "serie_macho">Pajuela</label>
              <input 
                  type="radio" 
                  aria-label="Radio button for following text input"
                  name="serie_macho"
                  id="serie_toro" value="0">
                  <label class="checkbox"  for="serie_macho">Toro</label>
            </div>
        </div>
        @if(session('msj'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong>¡Felicidades!</strong> {{ session('msj') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
          </div>
        @endif
    
        @error('fregistro')
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
          <span>
            <strong>¡Atención! </strong>El campo Fecha Registro es Obligatorio.
          </span>
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        @enderror
        @error('resp')
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
          <span>
            <strong>Atención! </strong>El campo Responsable es Requerido.
          </span>         
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        @enderror
        @error('paju')
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
          <span>
            <strong>Atención! </strong>El campo Pajuela es Requerido.
          </span>         
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        @enderror
        @error('cantpaju')
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
          <span>
            <strong>Atención! </strong>El campo Cantidad es Requerido.
          </span>         
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        @enderror
        @error('seriepadre')
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
          <span>
            <strong>Atención! </strong>El campo Toro es Requerido.
          </span>         
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        @enderror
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
                  <label class="col-form-label oculto">dec:</label>
                        <input 
                        class="form-control oculto" 
                        id="dec" 
                        type="text" 
                        name="dec"
                        readonly="true" 
                        value="0">   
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
                  <label class="col-form-label">Condición Corporal:</label>
                        <input 
                        class="form-control" 
                        id="condicorpo" 
                        type="text" 
                        name="condicorpo"
                        readonly="true"
                        value="{{$condicorpo->nombre_condicion}}">   
                </div>
              </div>
              <div class="row">
                <div class="col">
                  <label class="col-form-label">Peso Actual (Kg):</label>
                        <input 
                        class="form-control" 
                        id="pesoactual" 
                        type="text" 
                        name="pesoactual"
                        readonly="true" 
                        value="{{$series->pesoactual}}">
                </div>
                <div class="col">
                  <label class="col-form-label">IER Servicio (Días):</label>
                        <input 
                        class="form-control" 
                        id="ier" 
                        type="text" 
                        name="ier"
                        readonly="true" 
                        value="{{old('$servicio->iers')}}">
                </div>
                <div class="col">
                  <label class="col-form-label">Nro. Servicios: </label>
                        <input 
                        class="form-control" 
                        id="nservi" 
                        type="text" 
                        name="nservi"
                        readonly="true" 
                        value="{{$series->nservi}}">
                </div>
                <div class="col">
                  <label class="col-form-label">Fec. Ultimo Servicio:
                  </label>
                    <div class="input-group mb-3">
                    <input 
                    type="date" 
                    id="fecu"
                    name="fecu"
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
                  <label class="col-form-label">F. Registro:
                  </label>
                  <div class="input-group mb-3">
                    <input 
                    type="date" 
                    id="fregistro"
                    name="fregistro"
                    min="1980-01-01" 
                    max="{{$fechaHoy}}"
                    class="form-control fregistro" 
                    aria-label="fregistro" aria-describedby="basic-addon2">
                    <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                  </div>
                </div>
                <div class="col col-toro">
                  <label class="col-form-label">Toro
                  </label>
                  <select class="form-select" id="seriepadre" name="seriepadre" aria-label="select example">
                      <option value="" selected>Seleccione una opción</option>
                      @foreach ($serietoro as $item)
                          <option value="{{ $item->serie }}">{{ $item->serie }}
                          </option>
                      @endforeach()
                  </select>     
                </div>
              </div>
              <div class="row">
                <div class="col col-paju">
                  <label class="col-form-label">IATF</label>
                  <select class="form-select" name="iatf" id="iatf" aria-label="select example">
                          <!-- <option value="" >Seleccione una opción</option> -->
                          <option value="0" selected>No</option>
                          <option value="1">Sí</option>
                        
                  </select>   
                </div>
                <div class="col col-paju">
                  <label class="col-form-label">Pajuela</label>
                  <select class="form-select" name="paju" id="paju" aria-label="select example">
                          <option value="" selected>Seleccione una opción</option>
                          @foreach($pajuela as $item)
                          <option value="{{ $item->serie}} @if($item->sexada) | 1 @endif">{{ $item->serie }}  @if($item->sexada) [SEXADA] @endif  <strong>({{ $item->cant }})</strong> </option>
                          @endforeach()
                  </select>    
                </div>
                <div class="col col-paju">
                  <label class="col-form-label">Cant. Pajuela</label>
                    <input 
                    class="form-control" 
                    id="cantpaju" 
                    type="number" 
                    name="cantpaju"
                    min="0"
                    value="0">
                </div>
                <div class="col col-paju">
                  <label class="col-form-label">Inseminador</label>
                  <select class="form-select" name="resp" id="resp" aria-label="select example">
                          <option value="" selected>Seleccione una opción</option>
                          @foreach($usuario as $item)
                          <option value="{{ $item->sigla_user}}">{{ $item->name }}</option>
                          @endforeach
                  </select>   
                </div>
              </div>
          </div>
          <!-- /.card-body -->
          <div class="card-footer clearfix">
            <button type="submit" class="btn alert-success aling-boton">
            <i class="fas fa-save"></i> Registrar</button>
            <a href="{{route('series_activas',$finca->id_finca)}}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> volver</a>
          </div>
        </form>
      </div>
  </div>
  <div class="col-md-12"> <!-- Col1 -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title title-header">Lista de Servicios Registrados</h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
        <table class="table">
        <thead>
          <tr>
            <th scope="col" style="text-align:center;">Serie</th>
            <th scope="col" style="text-align:center;">F. Registro</th>
            <th scope="col" style="text-align:center;">Insemininador</th>
            <th scope="col" style="text-align:center;">Cod. Toro</th>
            <th scope="col" style="text-align:center;">Cod. Pajuela</th>
            <th scope="col" style="text-align:center;">Edad</th>
            <th scope="col" style="text-align:center;">Tipología</th>
            <th scope="col" style="text-align:center;">Peso</th>
            <th scope="col" style="text-align:center;">Servicio Nro.</th>
            <th scope="col" style="text-align:center;">Temporada</th>
            <th scope="col" style="text-align:center;">Iatf</th>
            <th scope="col" style="text-align:center;">Acción</th>
          </tr>
        </thead>
        <tbody>
         @foreach($servicio as $item)
          <tr>
            <td style="text-align:center;">
              {{ $item->serie }}
            </td>
            <td style="text-align:center;">
              {{\Carbon\Carbon::parse($item->fecha)->format('d-m-Y')}}
            </td>
            <td style="text-align:center;">
              {{ $item->nomi }}
            </td>
            <td style="text-align:center;">
              {{ $item->toro }}
            </td>
             <td style="text-align:center;">
              {{ $item->paju }}
            </td>
            <td style="text-align:center;">
              {{ $item->edad }}
            </td>
            <td style="text-align:center;">
              {{ $item->nomenclatura }}
            </td>
            <td style="text-align:center;">
              {{ $item->peso}}
            </td>
            <td style="text-align:center;">
              {{ $item->snro}}
            </td>
            <td style="text-align:center;">
              {!! $item->estemporada?"Si":"No"!!}
            </td>
            <td style="text-align:center;">
              {!! $item->iatf? "Si":"No"!!}
            </td>

            <td style="text-align:center;">
              @if(!$item->estemporada)
                @if($loop->first)
                  <a href="{{route('servicio_ft.editar',[$finca->id_finca, $series->id, $item->id]) }}" class="btn alert-success btn-sm">
                    <i class="fas fa-edit"></i>
                  </a>
                  <form action="{{route('servicio_ft.eliminar',[$finca->id_finca,$series->id, $item->id]) }}" class="d-inline form-delete" method="POST">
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
          @endforeach
        </tbody>
        </table>  
        </div>
       <!-- /.card-body -->
        <div class="card-footer clearfix">
          {{$servicio->links()}}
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

  @if(session('serv')=='tempactiva')
      <script>
        Swal.fire({
        title: '¡Serie en Temporada de Monta Activa!',
        text:  'No se puede registrar un servicio por esta vía, ya que esta serie está en una temporada de Monta que no se ha cerrado',
        icon:  'info'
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
