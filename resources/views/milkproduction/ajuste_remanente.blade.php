@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')
 
<div class="container">
  
  <div class="row">
    <div class="col my-2">
      <a href="{{route('admin',$finca->id_finca)}}" class="btn btn-warning"><i class="fas fa-arrow-left"></i> Volver</a>  
    </div>
    <div class="col my-2">
      <button type="submit" class="btn alert-success aling-boton" data-bs-toggle="modal" data-bs-target="#exampleModal">
        <i class="fas fa-save"></i> Crear Ajuste</button>
    </div>
  </div>

  <div class="row">
    <div class="col my-4">
      <div class="card">
                <!-- 
                  <div class="card-header">
                    <h3 class="card-title">Title Form</h3>
                  </div>
          -->

                <!-- /.card-header -->
                <div class="card-body">
                  <div class="row">
            <div class="col">
              <fieldset class="block-fieldset">
                
              
                <div class="row">
                  <div class="col my-2">
                    <div class="card-body table-responsive p-0" style="height:250px">
                      <table class="table table-head-fixed text-nowrap">
                          <thead>
                            <tr>
                              <th style="text-align:center;">#</th>
                              <th style="text-align:center;">Fecha</th>
                              <th style="text-align:center;">Cant. Ajustada</th>
                              <th style="text-align:center;">Observación</th>
                              <th style="text-align:center;">Responsable</th>
                              <th style="text-align:center;">Tanque</th>
                              <th style="background-color:#eaeaea; text-align:center;">Creado por</th>
                              <th style="text-align:center;">Acción</th>
                            </tr>
                          </thead>
                          <tbody>
                            @foreach($ajusteRemanente as $ajuste)
                              <tr>
                                <th style="text-align:center;">{{$loop->iteration}}</th>

                                <th style="text-align:center;">
                                  @if(!is_null($ajuste->fecha))
                                    {{\Carbon\Carbon::parse($ajuste->fecha)->format('d-m-Y')}}
                                  @endif  
                                </th>
                                
                                <th style="text-align:center;">{{$ajuste->cant_ajustada}}</th>
                                <th style="text-align:center;">{{$ajuste->observ}}</th>
                                <th style="text-align:center;">{{$ajuste->sigla_user}}</th>
                                <th style="text-align:center;">{{$ajuste->nombre}}</th>
                                <th style="background-color:#eaeaea; text-align:center;">
                                  {{$ajuste->sigla_user}}  {{\Carbon\Carbon::parse($ajuste->created_at)->diffForHumans()}}
                                </th>
                                <th style="text-align:center;">
                                  <form action="{{ route ('ajuste.eliminar', [$finca->id_finca, $ajuste->id]) }}" class="d-inline form-delete" method="POST">
                                    @method('DELETE')
                                    @csrf
                                  <button type="submit" class="btn btn-danger btn-sm form-delete" title="Eliminar registro" data-item-id="{{$ajuste->id}}">
                                      <i class="fa fa-solid fa-trash"></i>
                                  </button>
                                  </form>
                                </th>
                            </tr>
                            @endforeach
                          </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </fieldset>
            </div>
          </div>


                </div>
                <!-- /.card-body -->
                <div class="card-footer clearfix">

                </div>
          </div> <!--Col2 -->
    </div>
  </div>
  
</div>


<!-- Modal Registro -->
<div class="modal" tabindex="-1" id="exampleModal" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-scrollable">
    <form action="{{ route ('save_ajuste_remanente', $finca->id_finca) }}" method="POST">
  @csrf 
    <div class="modal-content">
        <div class="modal-header">
          <label class="modal-title">AJUSTE REMANENTE</label>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="container">
            <fieldset class="block-fieldset">
              <div class="row">
                <div class="col">
                  <label for="check_in" class="title-header">Fecha Registro:</label>
                  <input  class="form-control text-input" id="fecha" type="date" name="fecha" max="{{$fechaHoy}}" value="">
                </div>  
              </div>
            </fieldset>

            <fieldset class="block-fieldset my-2">
            <div class="row my-2">
              <div class="col">
                <label class="col-form-label title-header">Tanque</label>  
                <div class="input-group">
                  <select class="form-select" aria-label="Default select example" name="tanque" id="taque">
                    @foreach($tanque as $item)
                      <option value="{{$item->id}}">{{$item->nombre}}</option>
                    @endforeach
                  </select>
                </div>  
              </div>  
            </div>  
            </fieldset>

            <fieldset class="block-fieldset my-2" id="tanque">
            <div class="row">
             
              <div class="col">
                <label class="col-form-label title-header">Capacidad Tanque(L)</label>
                <div class="input-group">
                  <input  class="form-control" id="capacidad" type="number" name="capacidad" min="0" step="any" placeholder="Capacidad del Tanque" value="0" readonly="true">   
                </div>
              </div>
              {{-- 
              <div class="col mb-2">
                <label class="col-form-label title-header">Últ. Leche Ingresada (L)</label>
                  <div class="input-group">
                    <input  class="form-control" id="entrada" type="number" name="entrada" min="0" step="any" placeholder="Entrada" value="0" readonly="true">    
                </div>
              </div>
              --}}
              <div class="col">
                <label class="col-form-label title-header">Leche en Tanque (L)</label>
                  <div class="input-group">
                    <input  class="form-control" id="queda" type="number" name="queda" min="0" step="any" placeholder="Queda" value="0" readonly="true">    
                </div>
              </div>
              
              <div class="col">
                <label class="col-form-label title-header">Remanente Tanq (L)</label>
                  <div class="input-group">
                    <input  class="form-control" id="remanente" type="number" name="remanente" min="0" step="any" placeholder="Remanente" value="0" readonly="true">   
                  </div>
              </div>

            </div>
            </fieldset> 

            <fieldset class="block-fieldset my-2 mb-2">
              <div class="row">
                <div class="col">
                    <label class="col-form-label title-header">Cant. Ajustar (L)</label>
                    <div class="input-group">
                      <input  class="form-control" id="cant_ajuste" type="number" name="cant_ajuste" min="0" step="any" placeholder="Cantidad" value="0">   
                    </div>
                </div>
              </div>
            </fieldset>  
            <fieldset class="block-fieldset my-2 mb-2">
              <div class="row">
                <div class="col">
                    <label class="col-form-label title-header">Observación</label>
                    <div class="input-group">
                      <input  class="form-control" id="obser" type="text" name="obser" placeholder="Observación" value="">   
                    </div>
                </div>
              </div>
            </fieldset>  
          </div>  
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal"> <i class="fas fa-window-close"></i> Cerrar</button>
          <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Registrar</button>
        </div>
    </div>
  </form>
  </div>
</div>
<!--/. End Modal -->


@stop

@section('css')
<!-- CSS only -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
  <link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">  
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.css">
    <link rel="stylesheet" href="/css/admin_custom.css">


@stop

@section('js')
    <script> console.log('Hi!'); </script>
    
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.js"></script> 
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- JavaScript Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>

    <script type="text/javascript">
      $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
          $(".alert-dismissible").alert('close');
    });
    </script>


    {!! Html::script('js/jquery-3.5.1.min.js')!!}
    {!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}
    {!! Html::script('js/dropdown.js')!!}
    {!! Html::script('js/sweetalert2.js')!!}  

  <script src="http://momentjs.com/downloads/moment.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

  @if(session('msj')=='deleteok')
      <script>
        Swal.fire({
        title: '¡Eliminado!',
        text:  'Registro Eliminado Satisfactoriamente',
        icon:  'success',
        allowOutsideClick: false
      })
      </script>
  @endif

  @if (session('msj')=='succes')
    <script>
      Swal.fire({
      text:'Información registrada satisfactoriamente',
      icon: 'success',
      title:'¡Registro Satisfactorio!',
      allowOutsideClick: false
    })
    </script>
  @endif

  @if (session('msj')=='error')
    <script>
      Swal.fire({
      text:'Oops!, algo no está bien, el registro que intenta crear no pudo ser guardardo',
      icon: 'error',
      title:'¡Ajuste de Remenante!',
      allowOutsideClick: false
    })
    </script>
  @endif

  @if (session('mensaje')=='error')
    <script>
      Swal.fire({
      text:'Oops!, algo no está bien, el registro no pudo ser Eliminado',
      icon: 'error',
      title:'¡Ajuste de Remenante!',
      allowOutsideClick: false
    })
    </script>
  @endif

  @if(session('campofecha')=='vacio')
      <script>
        Swal.fire({
        title: '¡Ajuste de Remenante!',
        text:  'Oops!, algo no está bien, Debe seleccionar una fecha válida para continuar e inténtelo de nuevo.',
        icon:  'error',
        allowOutsideClick: false
      })
      </script>
  @endif

  @if(session('campoCant')=='vacio')
      <script>
        Swal.fire({
        title: '¡Ajuste de Remenante!',
        text:  'Oops!, algo no está bien, Debe ingresar una Cantidad de Ajuste para continuar e inténtelo de nuevo.',
        icon:  'error',
        allowOutsideClick: false
      })
      </script>
  @endif

  @if(session('campoObserv')=='vacio')
      <script>
        Swal.fire({
        title: '¡Ajuste de Remenante!',
        text:  'Oops!, algo no está bien, Debe ingresar una Observación de Ajuste para continuar e inténtelo de nuevo.',
        icon:  'error',
        allowOutsideClick: false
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

  //Permite filtrar y cargar el select tipologia de forma dinamica de forma dinamica.
  $('#taque').change(function(event){

    var finca_id = @json($finca->id_finca);

    $.get(`/home/sisga-admin/finca/`+finca_id+`/tanque/${event.target.value}`, function(resp,id){
          
          //Variables de la consulta
          var tanque_id       = resp[0].id;
          var capacidad       = resp[0].capacidad;
          var queda           = resp[0].queda;
         // var capdisp         = capacidad - queda;
          
          $("#capacidad").val(capacidad);   
          $("#queda").val(queda);
       // $("#capdisp").val(capdisp);
           
      }); 

    $.get(`/home/sisga-admin/finca/`+finca_id+`/registro-entrada/${event.target.value}`, function(respuesta,id){
          
          //Variables de la consulta
          var entrada         = respuesta.cant_entrada;
          var lechetanque     = $("#queda").val();
          if(lechetanque==0){
            var remanente = 0;
          }else{
            var remanente = lechetanque - entrada;  
          }
          
        
         // $("#entrada").val(entrada);   
          $("#remanente").val(remanente);
           
      }); 

  });

  $('#taque').trigger('change');



  </script>

  <script>

    //Permite filtrar y cargar el select tipologia de forma dinamica de forma dinamica.
    $('#cant_ajuste').change(function(event){

        var remanente = parseInt($("#remanente").val());
        var cantajustar = parseInt($("#cant_ajuste").val());



        if (cantajustar > remanente) {
            Swal.fire({
              text:'Oops! algo no está bien, la cantidad que desea ajustar no puede ser mayor a la cantidad remanente',
              icon: 'info',
              title:'¡Ajuste de Remenante en el Tanque!',
              allowOutsideClick: false
            });
        }
     });    
  </script>


 



@stop
