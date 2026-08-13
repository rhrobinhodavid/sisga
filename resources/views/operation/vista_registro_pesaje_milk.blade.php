@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<!--Boton de Volver -->
<div class="row">
  <div class="col my-3">
    <a href="{{route('admin',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left text-primary"></i></a>
  </div>
  @if(Gate::check('haveaccess','operation.produccion.create'))

  <div class="col my-3">
    <a href="{{route('view_op_pesaje_register',$finca->id_finca)}}" class="btn btn-primary float-right" title="Crear Registro"><i class="fas fa-solid fa-plus"></i> Pesaje de Leche Específico</a>

    <a href="{{route('crearloteordenho',$finca->id_finca)}}" class="btn btn-primary float-right mr-2" title="Crear Registro"><i class="fas fa-solid fa-plus"></i> Crear Lote de Ordeño</a>

  </div>
  @endif
</div>
<!--/.Volver -->

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <div class="row">
          <div class="col">
            @foreach($operationsProcess->countBy('status') as $key => $value)
              @if($key=="0")
                <span data-toggle="tooltip" title="{{$value}} Registro (s) pendientes por procesar" class="badge badge-danger">  {{$value}}
                </span>
              @endif
            @endforeach
          </div>
           <div class="col">
							 <input type="text" name="chipt_id" id="chipt_id" class="form-control float-right mb-2" placeholder="Buscar Información de Pesaje..."> 
						</div>
        </div>
       
      </div>

    <form action="{{route('autoop_pesajemilk.ejecutar',[$finca->id_finca]) }}" class="d-inline form-ejecutar" method="POST">
    @csrf 
    <!-- /.card-header -->
    <div class="card-body table-responsive p-0" style="height:375px">
        <table class="table table-hover text-nowrap" id="resultTable">
          <thead>
            <tr>
              <th colspan="11">
                
              </th>
              <th colspan="3">
                CONDICIONES CLIMÁTICAS
              </th>
              <th colspan="2">
                NUTRICIÓN GENERAL
              </th>
              <th colspan="2">
                NUTRICIÓN ESPECÍFICA
              </th>
              <th colspan="4">
                
              </th>
            </tr>
            <tr>
              <th style="width: 8%;text-align: center;">
                @if(Gate::check('haveaccess','operationmilk.approve')) 
                  <div class="form-check">        
                    <input 
                      class="form-check-input" 
                      type="checkbox" 
                      id="idselectall"
                      title="Seleccionar Todos"
                      name="idselectall[]">
                  </div>
                @endif
              </th>
              <th class="column-header-table" style="text-align:center;">Status</th>
              <th class="column-header-table" style="text-align:center;">ID</th>
              <th class="column-header-table" style="text-align:center;">Serie</th>
              <th class="column-header-table" style="text-align:center;">Chip Nro.</th>
              <th class="column-header-table" style="text-align:center;">Tipo</th>
              <th class="column-header-table" style="text-align:center;">Fecha</th>
              <th class="column-header-table" style="text-align:center;">Pezones Act</th>
              <th class="column-header-table" style="text-align:center;">Lts am</th>
              <th class="column-header-table" style="text-align:center;">Lts pm</th>
              <th class="column-header-table" style="text-align:center;">Lts Total</th>
              
              <th class="column-header-table" style="text-align:center;">Día Tipo</th>
              <th class="column-header-table" style="text-align:center;">Humedad (%)</th>
              <th class="column-header-table" style="text-align:center;">Temperatura (°C)</th>

              <th class="column-header-table" style="text-align:center;">Alimento</th>
              <th class="column-header-table" style="text-align:center;">Cant. (Kg)</th>

              <th class="column-header-table" style="text-align:center;">Alimento</th>
              <th class="column-header-table" style="text-align:center;">Cant. (Kg)</th>


              <th class="column-header-table" style="text-align:center;">Observación</th>
              <th class="column-header-table" style="text-align:center;">Acción</th>
              <th class="column-header-table" style="text-align:center;">Fecha Creación</th>
              <th class="column-header-table" style="text-align:center;">Creado por</th>
            </tr>
          </thead>
          <tbody>
          @foreach($operationsProcess as $item)
            <tr>
                <td style="width: 8%;text-align: center;">
                @if(Gate::check('haveaccess','operation.approve')) 
                  @if(!($item->status=="1"))
                    <div class="form-check">        
                          <input 
                          class="form-check-input idserie" 
                          type="checkbox" 
                          value="{{$item->id}}" id="{{$item->id}}"
                          name="idoperation[]" onclick="inputnumber({{$item->id}})">
                    </div>
                  @endif
                @endif  

                </td>
              <td style="text-align:center;">
                
                @if($item->status=="1")
                  <i class="fa fa-solid fa-check text-success" title="Aprobado"> APROBADO</i>
                @endif
                @if($item->status=="0")
                  <i class="fa fas fa-circle text-red" title="Pendiente"> PENDIENTE</i>
                @endif
                @if($item->status=="2") 
                  <i class="fa fa-solid fa-info text-primary" title="Revisión"> REVISIÓN</i>
                @endif
              </td>
              <td style="text-align:center;"> 
                {{$item->id}}
              </td>
              <td style="text-align:center;">{{$item->serie}}</td>
              <td style="text-align:center;">{{$item->chipt_id}}</td>
              <td style="text-align:center;">
                {{$item->nomenclatura}}
              </td>
              <td style="text-align:center;"> 
                  @if( !is_null($item->fecha) )
                    {{\Carbon\Carbon::parse($item->fecha)->format('d-m-Y')}}
                  @endif
              </td>
              
              <td style="text-align:center;">
               {{$item->cant_pezones}}
              </td>
              <td style="text-align:center;">
                {{$item->lt_am}}
              </td>
              <td style="text-align:center;">
               {{$item->lt_pm}}
              </td>
              <td style="text-align:center;">
               {{$item->lttotal}}
              </td>
              <td style="text-align:center;">
                 {{$item->dia_tipo}}
              </td>
              <td style="text-align:center;">
                 {{$item->humedad}}
              </td>
              <td style="text-align:center;">
                 {{$item->temperatura}}
              </td>
              <td style="text-align:center;">
                 {{$item->product_gen}}
              </td>
              <td style="text-align:center;">
                 {{$item->cant_gen}}
              </td>
              <td style="text-align:center;">
                 {{$item->product_esp}}
              </td>
              <td style="text-align:center;">
                 {{$item->cant_esp}}
              </td>
              <td style="text-align:center;">
                 {{$item->obser}}
              </td>

              <td style="text-align:center;">
                @if($item->status=="2")
                  <button type="button" class="btn btn-default btn-sm modalsal" id="{{$item->id}}" title="Editar registro" alt="Editar registro" data-bs-toggle="modal" data-bs-target="#exampleModal" data-item-id="{{$item->id}}" data-item-id_serie="{{$item->id_serie}}" data-item-serie="{{$item->serie}}" data-item-dia_tipo="{{$item->dia_tipo}}" data-item-humedad = "{{$item->humedad}}" data-item-temperatura = "{{$item->temperatura}}" data-item-fecha ="{{$item->fecha}}" data-item-potrero="{{$item->potrero_id}}" data-item-lote = "{{$item->lote_id}}"  data-item-pezones ="{{$item->cant_pezones}}" data-item-prod_am ="{{$item->lt_am}}" data-item-prod_pm ="{{$item->lt_pm}}" data-item-prod_total ="{{$item->lttotal}}" data-item-product_esp ="{{$item->product_esp}}" data-item-cant_esp ="{{$item->cant_esp}}" data-item-product_gen ="{{$item->product_gen}}" data-item-cant_gen ="{{$item->cant_gen}}" data-item-obser ="{{$item->obser}}" data-item-fecha="{{$item->fecha}}"
                  data-item-user_id = "{{$item->user_id}}"  
                    ><i class="fa fal fa-edit"></i>
                  </button>
                @endif 

                @if($item->status=="2" || $item->status=="0")
                  @if(Gate::check('haveaccess','operation.delete')) 
                    <button type="button" class="btn btn-default btn-sm form-delete" title="Eliminar registro" data-item-id="{{$item->id}}">
                        <i class="fa fa-solid fa-trash"></i>
                    </button>
                  @endif 
                @endif 
                
              </td>
              <td style="text-align:center;" title="{{$item->name}}">
                {{\Carbon\Carbon::parse($item->created_at)->format('d-m-Y')}}
              </td>
              <td style="text-align:center;" title="{{$item->name}}">
                {{$item->sigla_user}}  {{\Carbon\Carbon::parse($item->created_at)->diffForHumans()}}
              </td>
            </tr>
          @endforeach
          </tbody>
        </table>
    </div>
      <!-- /.card-body -->
    <div class="card-footer clearfix">
      @if(Gate::check('haveaccess','operation.approve')) 
        <div class="row">
          <div class="col">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="status" id="status1" value="1" checked>
              <label class="form-check-label title-filed" for="status1">
                Aprobar
              </label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="radio" name="status" id="status2" value="2">
              <label class="form-check-label title-filed" for="status2">
                Desaprobar
              </label>
            </div>
             <div class="form-check">
              <input class="form-check-input" type="radio" name="status" id="status3" value="3">
              <label class="form-check-label title-filed" for="status3">
                Eliminar
              </label>
            </div>

          </div>
          <div class="col">
              <button type="submit" class="btn alert-success btn-sm float-right" title="Ejecutar"> 
                <i class="fa fa-solid fa-eject"></i> 
                EJECUTAR
              </button> 
          </div>
        </div>
      @endif
    </form>
    </div>  

    </div>
    <!-- /.card -->
  </div>



</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-xl">
    <form action="{{ route ('operation_pesaje.update', [$finca->id_finca]) }}" method="POST">
    @csrf
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Editar Registro de Lactancia</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
        <div class="col">
          <label class="title-label">Condiciones Climáticas</label>
          <fieldset class="block-fieldset">
            <div class="row">
              <div class="col my-4 border-right">
                <div class="form-check">
                <input class="form-check-input" type="radio" name="tipodias" id="tipodias3"
                 value="SOL">
                <label class="form-check-label" for="flexRadioDefault3">
                  Día Soleado
                </label>
              </div>
                <div class="form-check">
                <input class="form-check-input" type="radio" name="tipodias" id="tipodias1" value="LLU">
                <label class="form-check-label" for="flexRadioDefault1">
                  Día Lluvioso
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="tipodias" id="tipodias2" value="NUB">
                <label class="form-check-label" for="flexRadioDefault2">
                  Día Nublado
                </label>
              </div>
              </div>
              <div class="col my-4 border-right">
                <label class="title-label">Humedad (%)</label>
                <div class="input-group input-group-sm mb-3">
                <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="humedad" id="humedad">
              </div>
              </div>
              <div class="col my-4">
                <label  class="title-label">Temperatura (°C)</label>
                <div class="input-group input-group-sm mb-3">
                <input type="number" min="0.00" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="temperatura" id="temperatura">
              </div>
              </div>
            </div>
          </fieldset>
        </div>
        {{--      
        <div class="col">
          <label class="title-label">Información de la Leche</label>
          <fieldset class="block-fieldset">
            <div class="row">
              <div class="col my-4 border-right">
                <label class="title-label">% Grasa</label>
                <div class="input-group input-group-sm mb-3">
                <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="grasa" id="grasa">
              </div>
              </div>
              <div class="col my-4">
                <label  class="title-label">Ph</label>
                <div class="input-group input-group-sm mb-3">
                <input type="number" min="0" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" step="any" name="ph" id="ph">
              </div>
              </div>
            </div>
          </fieldset>     
        </div>
        --}}
        <div class="col">
          <label class="title-label">Nutrición General</label>
          <fieldset class="block-fieldset">
            <div class="row">
              <div class="col mb-2">
                <label  class="title-label">Concentrado</label>
              <select class="select2bs4 select2-hidden-accessible" multiple="multiple" data-placeholder="Seleccione una o varias opciones"  style="width: 100%;" tabindex="-1" aria-hidden="true" name="alimento_gen[]" id="alimento_gen">
                
                @foreach($concentrados as $group => $concentrado)
                  <optgroup label="{{$group}}">
                    @foreach($concentrado as $producto)
                      <option value="{{$producto->nombre_producto}}">{{$producto->nombre_producto}} ({{$producto->stock}} {{$producto->unidad}})</option>
                    @endforeach 
                  </optgroup> 
                @endforeach
              </select>
              </div>
              <div class="col mb-2">
                <label  class="title-label">Cantidad (Kg)</label>
                <input  class="form-control" type="text" name="cant_gen" id="cant_gen" placeholder="Introduzca uno o varias cantidades" value="" > 
              </div>
            </div>
          </fieldset>
        </div>      

      </div>
        <div class="row">
          <div class="col my-3">
            <label class="title-label">Datos de Registros</label>
            <fieldset class="block-fieldset">
              <div class="row">
                <div class="col my-2">
                  <label class="title-label">Fecha Registro</label>
                  <div class="input-group input-group-sm mb-3">
                <input type="date" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="fecha" id="fecha" max="{{$fechaHoy}}">
              </div>
                </div>
                <div class="col my-2 oculto">
                  <label class="title-label">Lote de Ordeño</label>
                  <select class="form-select" aria-label="Default select example" name="lprod" id="lprod">
                    <option selected>Seleccione una opción</option>
                    @foreach($loteOrdeno as $lote)  
                      <option value="{{$lote->id_lote}}">{{$lote->nombre_lote}}</option>
                    @endforeach
                  </select>
                </div>

                <div class="col my-2">
                  <label class="title-label">Potrero</label>
                  <select class="form-select" aria-label="Default select example" name="potrero" id="potrero">
                    <option selected>Seleccione una opción</option>
                    @foreach($potreros as $potrero) 
                      <option value="{{$potrero->id}}">{{$potrero->nombre}}</option>
                    @endforeach
                  </select>
                </div>
              </div>  
            </fieldset>
          </div>
        </div>
    
        <div class="row">
          <div class="col my-2">
            <fieldset class="block-fieldset">
              <div class="row">
                <div class="col oculto">
                  <label  class="title-label">Id</label>
                    <div class="input-group input-group-sm mb-3">
                    <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" step="any" name="idop" id="id" readonly="true">
                  </div>
                </div>
               
                <div class="col">
                    <label  class="title-label">Serie</label>
                  <div class="input-group input-group-sm mb-3">
                    <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" step="any" name="serie" id="serie" readonly="true">
                  </div>
                </div>
                <div class="col">
                  <label  class="title-label">Nutrición</label>
                  <select class="select2bs4 select2-hidden-accessible" multiple="multiple" data-placeholder="Seleccione una o varias opciones"  style="width: 100%;" tabindex="-1" aria-hidden="true" name="alimento[]" id="alimento">
                    
                    @foreach($concentrados as $group => $concentrado)
                      <optgroup label="{{$group}}">
                        @foreach($concentrado as $producto)
                          <option value="{{$producto->nombre_producto}}">{{$producto->nombre_producto}} ({{$producto->stock}} {{$producto->unidad}})</option>
                        @endforeach 
                      </optgroup> 
                    @endforeach
                  </select>
                </div>

                <div class="col">
                  <label  class="title-label">Cantidad (Kg)</label>
                    <input  class="form-control cant_esp" type="text" name="cant_esp" id="cant_esp" placeholder="Introduzca uno o varias cantidades" value=""> 
                </div>

                <div class="col">
                  <label  class="title-label">Pezones Activo</label>
                  <input class="form-control" id="pezonesactivo" type="number" name="pezonesactivo" min="0" pattern="^[0-9]+" step="any" placeholder="0">
                </div>
              <div class="col">
                <label  class="title-label">Producción AM</label>
                <input class="form-control" id="prodam" type="number" name="prodam" min="0" pattern="^[0-9]+" step="any" placeholder="0">
              </div>
              <div class="col">
                <label  class="title-label">Producción PM</label>
                <input class="form-control" id="prodpm" type="number" name="prodpm" min="0" pattern="^[0-9]+" step="any" placeholder="0">
              </div>
              <div class="col">
                <label  class="title-label">Producción Total</label>
                <input class="form-control" id="prodtotal" type="number" name="prodtotal" min="0" pattern="^[0-9]+" step="any" placeholder="0" readonly="true">
              </div>
            </div>
            <div class="row">
              <div class="col mb-2">
                 <input class="form-control" id="obser" type="text" name="obser" placeholder="Observación" style=" margin-right:auto; margin-left:auto;">
              </div>
            </div>
            </fieldset>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal"> <i class="fas fa-window-close"></i> Cerrar</button>
        <button type="submit" class="btn alert-success"><i class="far fa-save"></i> Guardar</button>
      </div>
    </div>
    </form>
  </div>
</div>

@stop

@section('css')
<!-- CSS only -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">

<link rel="stylesheet" href="/select2/css/select2.min.css">

<link rel="stylesheet" href="/select2-bootstrap4-theme/select2-bootstrap4.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">

<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
<link rel="stylesheet" href="/css/bootstrap-tagsinput.css">
<link rel="stylesheet" href="/css/admin_custom.css">


@stop

@section('js')

    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
   
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.bundle.js" integrity="sha512-zO8oeHCxetPn1Hd9PdDleg5Tw1bAaP0YmNvPY8CwcRyUk7d7/+nyElmFrB6f7vg4f7Fv4sui1mcep8RIEShczg==" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>   
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  


  <script src="http://momentjs.com/downloads/moment.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
 

    <script> console.log('Hi!'); </script>
    <script type="text/javascript">
      $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
      $(".alert-dismissible").alert('close');
    });
    </script>
      {!! Html::script('js/jquery-3.5.1.min.js')!!}
      {!! Html::script('select2/js/select2.full.min.js')!!}
      {!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}
      {!! Html::script('js/bootstrap-tagsinput.min.js')!!}
      {!! Html::script('js/metodos.js')!!} 
      {!! Html::script('js/dropdown.js')!!} 
      {!! Html::script('js/sweetalert2.js')!!} 
      
    @if(session('msjinfo')=='ok')
      <script>
        Swal.fire({
        title: 'Procesamiento Automático',
        text:  'No existen registros para procesar',
        icon:  'info',
        allowOutsideClick: false
      })
      </script>
    @endif

    @if(session('proccess')=='sr')
      <script>
        Swal.fire({
        title: 'Procesamiento Automático sin registro',
        text:  'Debe seleccionar al menos un registo para procesar',
        icon:  'info',
        allowOutsideClick: false
      })
      </script>
    @endif

    @if(session('proccess')=='ok')
      <script>
        Swal.fire({
        title: 'Procesamiento Automático',
        text:  'Registros Procesados Satisfactoriamente',
        icon:  'success',
        allowOutsideClick: false
      })
      </script>
    @endif

    @if(session('mensaje')=='ok')
      <script>
        Swal.fire({
        title: '¡Eliminado!',
        text:  'Registro Eliminado Satisfactoriamente',
        icon:  'success',
        allowOutsideClick: false
      })
      </script>
    @endif

    @if(session('sin')=='prenez')
      <script>
        Swal.fire({
        title: '¡Vientre sin preñez activa!',
        text:  '¡Algo no está bien! Éste vientre no posee una preñez activa',
        icon:  'warning',
        allowOutsideClick: false
      })
      </script>
    @endif

    @if(Session::has('capacidad'))
      <script>
          // Obtenemos los parametros de la salida vienen del controlador
          var id = '{{ Session::get('capacidad') }}';
          Swal.fire({
              title:'¡Oops! algo no esta bien para el Registro ID '+id+'',
              text:"La cantidad de Entrada que está intentando registrar supera la capacidad del Tanque",
              icon: 'warning',
              allowOutsideClick: false
            })
      </script>  
    @endif

    @if(session('update')=='ok')
      <script>
        Swal.fire({
        title: 'Procesamiento Automático!',
        text:  'Registro Actualiado Satisfactoriamente',
        icon:  'success',
        allowOutsideClick: false
      })
      </script>
    @endif

    @if(session('ejecutar')=='ok')
      <script>
        Swal.fire({
        title: 'Procesamiento Automático!',
        text:  'Registros Procesados Satisfactoriamente',
        icon:  'success',
        allowOutsideClick: false
      })
      </script>
    @endif

    @if(session('ejecutar')=='error')
      <script>
        Swal.fire({
        title: '¡Error inesperado en el Procesamiento Automático!',
        text:  'Ha ocurrido un error en el procesamiento automático de registros, notifique a su administrador de sistema',
        icon: 'error',
        allowOutsideClick: false
      })
      </script>
    @endif

    @if (session('mensaje')=='error')
      <script>
        Swal.fire({
        text:'Está siendo usado por otro recurso',
        icon: 'error',
        title:'¡No Eliminado!',
        allowOutsideClick: false
      })
      </script>
    @endif

    @if(Session::has('peso'))
      <script>
          // Obtenemos los parametros de la salida vienen del controlador
          var serie = '{{ Session::get('peso') }}';
          Swal.fire({
              title:'Valor del Peso vacío para la '+serie+'',
              text:"El peso para ésta serie está en 0 o no posee valor",
              icon: 'warning',
              allowOutsideClick: false
            })
      </script>  
    @endif

    @if (session('registro')=='revision')
      <script>
        Swal.fire({
        text:'El registro que intenta aprobar está en estatus Revisión, actualice su estatus y ejecute nuevamente',
        icon: 'error',
        title:'¡Registro de Peso en Revisión!',
        allowOutsideClick: false
      })
      </script>
    @endif
     

    <script>
      $(document).on("click", ".form-delete" ,function () {


        var id  = $(this).attr('data-item-id');  
        var _token = $("input[name=_token]").val();
        
        //url_data = 
        Swal.fire({
          title:'¿Está seguro que desea Eliminar el Registro?',
          text:"Este cambio es irreverible",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Eliminar',
          cancelButtonText: 'Cancelar',
          allowOutsideClick: false
        }).then((result)=>{
            if (result.value){
              $.ajax({
                type:'POST',
                
                url:"{{route('operation_pesaje.eliminar',[$finca->id_finca])}}",
                data: {id, 
                      _token: _token  
                },
                success:function(e){
                  window.location.reload();
                  if(e){
                    Swal.fire({
                      title: '¡Eliminado!',
                      text:  'Registro Eliminado Satisfactoriamente',
                      icon:  'success',
                      allowOutsideClick: false
                    })  
                  }else{
                    Swal.fire({
                      text:'Algo no ha salido bien, el registro no pudo ser eliminado',
                      icon: 'error',
                      title:'¡No Eliminado!',
                      allowOutsideClick: false
                    })
                  }
                }
              });
            }
          })
      }); 
    </script> 

    <script>
        $('.form-ejecutar').submit(function(e){
          e.preventDefault();
          Swal.fire({
            title:'¿Está seguro que desea ejecutar este proceso automático?',
            text:"Este proceso automático realizará cambios irreveribles en el sistema",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ejecutar',
            cancelButtonText: 'Cancelar'
          }).then((result)=>{
            if (result.value){
              this.submit();
            }
        })
      }); 
    </script> 

    <!-- Calculo de Litros de Producción-->
  <script>
    $('#prodam').on('change', function() {

        var lt_am = parseFloat($('#prodam').val()); 
        var lt_pm = parseFloat($('#prodpm').val()); 
        var lt_total = (lt_am + lt_pm);

       
        if ( (lt_total< 0) ) {
            Swal.fire({
                    text:'Se sugiere revisar la información ingresada',
                    icon: 'error',
                    title:'Litros totales en deficit'
                });
        } else {
            $('#prodtotal').val(lt_total);    
        }
    
    }); 

    $('#prodpm').on('change', function() {

        var lt_am = parseFloat($('#prodam').val()); 
        var lt_pm = parseFloat($('#prodpm').val()); 
        var lt_total = (lt_am + lt_pm);

       
        if ( (lt_total< 0) ) {
            Swal.fire({
                    text:'Se sugiere revisar la información ingresada',
                    icon: 'error',
                    title:'Litros totales en deficit'
                });
        } else {
            $('#prodtotal').val(lt_total);    
        }
    
    }); 
  </script>
  <script>
    $(document).ready(function(){
      $("#chipt_id").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#resultTable tbody tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
      });
    });
  </script>

  <script>
    $(document).on("click", ".modalsal" ,function () {
      
    //Variables desde el foreach
      var id            = $(this).attr('data-item-id');  
      var serie         = $(this).attr('data-item-serie');
      var tipoDia       = $(this).attr('data-item-dia_tipo');
      var humedad       = $(this).attr('data-item-humedad') 
      var temperatura   = $(this).attr('data-item-temperatura');  
      var fecha         = $(this).attr('data-item-fecha');
      var potrero       = $(this).attr('data-item-potrero');
      var lote          = $(this).attr('data-item-lote');
      var alimento_esp  = $(this).attr('data-item-product_esp');
      var cant_esp      = $(this).attr('data-item-cant_esp');

      var alimento_gen  = $(this).attr('data-item-product_gen');
      var cant_gen      = $(this).attr('data-item-cant_gen');

      var pezones       = $(this).attr('data-item-pezones');
      var prodam      = $(this).attr('data-item-prod_am');
      var prodpm      = $(this).attr('data-item-prod_pm');
      var obser       = $(this).attr('data-item-obser');
      var prodtotal   = $(this).attr('data-item-prod_total');
      var userId      = $(this).attr('data-item-user_id');

      $("#id").val(id); 
      $("#serie").val(serie);
      $("#humedad").val(humedad);
      $("#temperatura").val(temperatura);
      $("#fecha").val(fecha);
      $("#potrero").val(potrero);
      $("#lprod").val(lote);
      $("#alimento").val(alimento);

      $("#pezonesactivo").val(pezones);
      $("#prodam").val(prodam);
      $("#prodpm").val(prodpm);
      $("#prodtotal").val(prodtotal);
      $("#obser").val(obser);
      $("#iduser").val(userId);

       //Alimento especifico
      if(!(alimento_esp == null)){

        let arrAliEsp = alimento_esp.split(','); 
        $("#alimento").val(arrAliEsp).trigger('change');  
        $(".cant_esp").val(cant_esp);
     
      }
     

      //Alimento General
      if(!(alimento_gen == null )){
        let arrAliGen = alimento_gen.split(','); 
        $('#alimento_gen').val(arrAliGen).trigger('change');
        $('#cant_gen').val(cant_gen);
        
      }


      if(tipoDia=="SOL"){

        radiobtn = document.getElementById("tipodias3");
        radiobtn.checked = true;

      }
      
      if(tipoDia=="LLU"){

        radiobtn = document.getElementById("tipodias1");
        radiobtn.checked = true;

      }

      if(tipoDia=="NUB"){

        radiobtn = document.getElementById("tipodias2");
        radiobtn.checked = true;
      }
      

      $('.select2bs4').select2({
          theme: 'bootstrap4',
      });

    }); 
  </script>
  

  



@stop
