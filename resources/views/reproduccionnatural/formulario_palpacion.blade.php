@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
  <div class="row">
    <div class="col-md-12"> <!-- Col1 -->
      <div class="card min-cards">
        <form action="{{ route('palpacion_ft.crear',[$finca->id_finca, $series->id]) }}" method="POST" class="form-trans">
        @csrf
        <div class="card-header">
          <h3 class="card-title title-header">Registro de Palpación</h3>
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
                        value="{{$series->id}}">   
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
                    class="form-control fregistro" 
                    aria-label="fregistro" aria-describedby="basic-addon2">
                    <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                  </div>
                </div>
                <div class="col">
                  <label class="col-form-label">Diagnóstico</label>
                  <select class="form-select" name="diagnostico" id="diagnostico" aria-label="select example">
                    <option value="" selected>Seleccione una opción</option>
                    @foreach($diagnostico as $item)
                    <option value="{{ $item->id_diagnostico}}">{{ $item->nombre }}</option>
                    @endforeach()
                  </select>    
                </div>
              
                <div class="col-6">
                  <div class="form-group">
                      <label class="col-form-label title-filed">Patología</label>
                      <select class="select2bs4 select2-hidden-accessible" multiple="" data-placeholder="Seleccione una o varias opciones" style="width: 100%;" data-select2-id="2" tabindex="-1" aria-hidden="true" name="patologia[]">
                          @foreach($patologia as $val)
                              <option value="{{ $val->nomenclatura}}">{{ $val->patologia }}</option>
                          @endforeach
                      </select>
                  </div>  
              </div>

                
                
              </div>
             

              <div class="row">
                
                <div class="col">
                  <label class="col-form-label">Inseminador</label>
                  <select class="form-select" name="resp" id="resp" aria-label="select example">
                          <option value="" selected>Seleccione una opción</option>
                          @foreach($usuario as $item)
                          <option value="{{ $item->sigla_user}}">{{ $item->name }} - ({{$item->sigla_user}})</option>
                          @endforeach
                  </select>   
                </div>

                <div class="col">
                  <label class="col-form-label">Próx Cita:
                  </label>
                  <div class="input-group mb-3"> <input type="date" id="prcita" name="prcita" min="1980-01-01" max="2031-12-31"
                    class="form-control" aria-label="prcita" aria-describedby="basic-addon2">
                    <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                  </div>
                </div>

                <div class="col">
                  <label class="col-form-label">Evaluación</label>
                    <input 
                    class="form-control" 
                    id="eval" 
                    type="text" 
                    name="eval"
                    maxlength="180"
                    placeholder="Ingrese las observaciones diagnosticadas" 
                    value="{{old('eval')}}">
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
          <h3 class="card-title title-header">Lista de Palpaciones Registrados</h3>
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
            <th scope="col">Status</th>
            <th scope="col">Temporada</th>
            <th scope="col">Acción</th>
          </tr>
        </thead>
        <tbody>
         @foreach($palpacion as $item)
          <tr>
            <td>
              {{ $item->serie }}
            </td>
            <td>
              {{\Carbon\Carbon::parse($item->fechr)->format('d-m-Y')}}
            </td>
            <td>
              {{ $item->resp }}
            </td>
            <td>
              {{ $item->eval }}
            </td>
            <td>
              {{ $item->patologia }}
            </td>
             <td>
              {{ $item->prcita }}
            </td>
            <td>
              {{ $item->nombre }}
            </td>
            <td>
              {{ $item->diagnostico_status }}
            </td>
            <td>
              {!!$item->estemporada?"Si":"No"!!}
            </td>
            <td>
              @if(!$item->estemporada)
                @if($loop->first)
                  <a href="{{route('palpacion_ft.editar',[$finca->id_finca, $series->id, $item->id]) }}" class="btn alert-success btn-sm">
                    <i class="fas fa-edit"></i>
                  </a>
                  <form action="{{route('palpacion_ft.eliminar',[$finca->id_finca, $series->id, $item->id]) }}" class="d-inline form-delete" method="POST">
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
          {{$palpacion->links()}}
        </div>
      </div>
  </div>
</div>
</div>
@stop

@section('css')
<!-- CSS only -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
  
  <link rel="stylesheet" href="/select2/css/select2.min.css">
  <link rel="stylesheet" href="/select2-bootstrap4-theme/select2-bootstrap4.min.css">

  <link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
  <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
  <!-- JavaScript Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>

   <script> console.log('Hi!'); </script>
   <script type="text/javascript">
    $(".alert-dismissible").fadeTo(500, 500).slideUp(500, function(){
       $(".alert-dismissible").alert('close');
    });
   </script>


   {!! Html::script('js/jquery-3.5.1.min.js')!!}
   {!! Html::script('select2/js/select2.full.min.js')!!}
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

  @if(session('palpa')=='tempactiva')
      <script>
        Swal.fire({
        title: '¡Serie en Temporada de Monta Activa!',
        text:  'No se puede registrar una palpación por esta vía, ya que esta serie está en una temporada de Monta que no se ha cerrado',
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
    
  @if(session('palp')=='encontrada')
    <script>
      Swal.fire({
        allowOutsideClick: false,
        title: '¡Registro de Palpación!',
        text:  'Ya existe un registro de palpación para esta fecha',
        icon:  'info'
      })
    </script>
  @endif

  @if(session('palp')=='cp')
    <script>
      Swal.fire({
        allowOutsideClick: false,
        title: '¡Registro de Palpación Exitosa!',
        text:  '¡Preñez confirmada!',
        icon:  'success'
      })
    </script>
  @endif


  @if(session('palp')=='prenez')
      <script>

        var id_finca = <?php echo json_encode($finca->id_finca); ?>;
        var id_serie = <?php echo json_encode($series->id); ?>;

        var _token = $("input[name=_token]").val();

        var url_data = '/home/sisga-admin/finca/'+id_finca+'/reproduccion-natural/serie/'+id_serie+'/prenez';
        
         Swal.fire({
          title:'Se está diagnosticándo ésta serie como preñada',
          text:"Presione continuar para realizar el registro preñez de esta serie",
          icon: 'info',
          showCancelButton: false,
          allowOutsideClick: false,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Continuar',
          cancelButtonText: 'Cancelar'
        }).then((result)=>{
          if (result.value){
            //$('#prenezModal').modal('show');   
            //this.submit();
            window.location.href = url_data;
          }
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

<script>
    $(function () {
        //Initialize Select2 Elements
        //$('.select2').select2()

        //Initialize Select2 Elements
        $('.select2bs4').select2({
          theme: 'bootstrap4'
        })
    });
</script>

@stop
