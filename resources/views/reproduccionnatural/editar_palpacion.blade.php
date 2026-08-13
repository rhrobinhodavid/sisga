@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
  <div class="row">
    <div class="col-md-12"> <!-- Col1 -->
      <div class="card min-cards">
        <form action="{{ route('palpacion_ft.update',[$finca->id_finca, $series->id, $palpacion->id]) }}" method="POST" class="form-trans">
        @method ('PUT')
        @csrf
        <div class="card-header">
          <h3 class="card-title title-header">Editar Palpación</h3>
        </div>
        @if(session('msj'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong>¡Felicidades!</strong> {{ session('msj') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
          </div>
        @endif
        @error('fecharegistro')
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
          <span>
            <strong>¡Atención! </strong>El campo Fecha Registro es Obligatorio.
          </span>
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        @enderror
        @error('diagnostico')
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
          <span>
            <strong>¡Atención! </strong>El campo Diagnóstico es Requerido.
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
                        value="{{$palpacion->id}}">   
                </div>
                <div class="col">
                  <label class="col-form-label">Serie:</label>
                        <input 
                        class="form-control" 
                        id="serie" 
                        type="text" 
                        name="serie"
                        readonly="true" 
                        value="{{$palpacion->serie}}">   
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
                  <label class="col-form-label">F. Registro:
                  </label>
                  <div class="input-group mb-3">
                    <input 
                    type="date" 
                    id="fecharegistro_id"
                    name="fecharegistro"
                    min="1980-01-01" 
                    max="{{$fechaHoy}}"
                    value="{{$palpacion->fechr}}"
                    class="form-control fregistro" 
                    aria-label="fregistro" aria-describedby="basic-addon2">
                    <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                  </div>
                </div>
                <div class="col">
                  <label class="col-form-label">Diagnóstico</label>
                  <select class="form-select" name="diagnostico" id="diagnostico" aria-label="select example">
                    <option value="{{$palpacion->id_diagnostico}}" selected>
                      @foreach($diagnosticopalpa as $item)
                        {{$item->nombre}}
                      @endforeach()
                    </option>

                    @foreach($diagnostico as $item)
                    <option value="{{ $item->id_diagnostico}}">{{ $item->nombre }}</option>
                    @endforeach()
                  </select>    
                </div>
                <div class="col">
                  <label class="col-form-label">Patología Detectada</label>
                  <select class="form-select" name="patologia" id="patologia" aria-label="select example">
                    <option value="{{$palpacion->patologia}}" selected>{{$palpacion->patologia}}</option>
                     <option value="Ninguna">Ninguna</option>
                    @foreach($patologia as $item)
                    <option value="{{ $item->patologia}}">{{ $item->patologia }}</option>
                    @endforeach()
                  </select>    
                </div>
                <div class="col">
                  <label class="col-form-label">Inseminador</label>
                  <select class="form-select" name="resp" id="resp" aria-label="select example">
                            <option value="{{$palpacion->resp}}" selected>{{$palpacion->resp}}</option>
                          @foreach($usuario as $item)
                            <option value="{{$item->sigla_user}}">{{$item->name}} - {{$item->sigla_user}}</option>
                          @endforeach
                  </select>   
                </div>
                <div class="col">
                  <label class="col-form-label">Próx Cita:
                  </label>
                  <div class="input-group mb-3">
                    <input 
                    type="date" 
                    id="prcita"
                    name="prcita"
                    min="{{$palpacion->fechr}}" 
                    max="2031-12-31"
                    class="form-control"
                    value="{{$palpacion->prcita}}" 
                    aria-label="prcita" aria-describedby="basic-addon2">
                    <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col">
                  <label class="col-form-label">Evaluación</label>
                    <input 
                    class="form-control" 
                    id="eval" 
                    type="text" 
                    name="eval"
                    placeholder="Ingrese las observaciones diagnosticadas" 
                    value="{{$palpacion->eval}}">
                </div>
              </div>
          </div>
          <!-- /.card-body -->
          <div class="card-footer clearfix">
            <button type="submit" class="btn alert-success aling-boton">
              <i class="fas fa-save"></i>  Guardar</button>
              <a href="{{route('palpacion_ft',[$finca->id_finca, $series->id, $palpacion->id ])}}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> volver</a>
          </div>
        </form>
      </div>
  </div>
  <div class="col-md-12"> <!-- Col1 -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title title-header">Lista de Palpaciones Registradas</h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
        <table class="table">
        <thead>
          <tr>
            <th scope="col">Serie</th>
            <th scope="col">F. Registro</th>
            <th scope="col">Responsable</th>
            <th scope="col">Evaluación</th>
            <th scope="col">Patología</th>
            <th scope="col">Próx. Cita</th>
            <th scope="col">Diagnóstico</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              {{ $palpacion->serie }}
            </td>
            <td>
              {{\Carbon\Carbon::parse($palpacion->fechr)->format('d-m-Y')}}
            </td>
            <td>
              {{ $palpacion->resp }}
            </td>
            <td>
              {{ $palpacion->eval }}
            </td>
            <td>
              {{ $palpacion->patologia }}
            </td>
             <td>
              {{ $palpacion->prcita }}
            </td>
            <td>
              @foreach($diagnosticopalpa as $item)
                {{$item->nombre}}
              @endforeach()
            </td>
          </tr>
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

<script>  

  $('#fecharegistro_id').on('change',function(){ 
      //Que nos cambie el atributo del campo prcita
      let fecha_r = document.getElementById('fecharegistro_id').value;
      document.getElementById('prcita').setAttribute('min',fecha_r);  
  });
 
  </script>

@stop
