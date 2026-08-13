@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')
<div class="container">

  <div class="row">
    <div class="col-3">
       <a href="{{route('operation_outmilk',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left text-primary"></i></a>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12"> <!-- Col1 -->
      <div class="card">
        <form action="{{ route('save_op_ajuste_register', [$finca->id_finca]) }}" method="POST">
        @csrf
        <div class="card-header">
          <h3 class="card-title">Ajuste Remanente</h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
           <fieldset class="block-fieldset">
              <div class="row">
                
                <div class="col">
                  <label  class="col-form-label title-header">Fecha Registro</label>
                  <input  class="form-control text-input" id="fecha" type="date" name="fecha" max="{{$fechaHoy}}" value="">
                </div> 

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
               
                <div class="col mb-2">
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
                <div class="col mb-2">
                  <label class="col-form-label title-header">Leche en Tanque (L)</label>
                    <div class="input-group">
                      <input  class="form-control" id="queda" type="number" name="queda" min="0" step="any" placeholder="Queda" value="0" readonly="true">    
                  </div>
                </div>

                 <div class="col mb-2">
                  <label class="col-form-label title-header">Remanente en Tanq (L)</label>
                    <div class="input-group">
                      <input  class="form-control" id="remanente" type="number" name="remanente" min="0" step="any" placeholder="Remanente" value="0" readonly="true">   
                    </div>
                </div>


              </div>
            </fieldset> 
            
            <fieldset class="block-fieldset my-2">
              <div class="row">
                
                <div class="col-3 mb-2">
                    <label class="col-form-label title-header">Cant. Ajustar (L)</label>
                    <div class="input-group">
                      <input  class="form-control" id="cant_ajuste" type="number" name="cant_ajuste" min="0" step="any" placeholder="Cantidad" value="0">   
                    </div>
                </div>

                <div class="col mb-2">
                    <label class="col-form-label title-header">Observación</label>
                    <div class="input-group">
                      <input  class="form-control" id="obser" type="text" name="obser" placeholder="Observación" value="">   
                    </div>
                </div>


              </div>
            </fieldset>  


        </div>
        <!-- /.card-body -->
        <div class="card-footer clearfix">
          <div class="row">
              <div class="col">
                <button type="submit" class="btn alert-success float-right btn-sm" title="Registrar"><i class="far fa-save"></i> Registrar</button>
              </div>
            </div>
        </div>
        </form>

      </div>
    </div>
  </div>
 
</div>

@stop

@section('css')
<!-- CSS only -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">


<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
<link rel="stylesheet" href="/css/bootstrap-tagsinput.css">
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
      {!! Html::script('js/bootstrap-tagsinput.min.js')!!}
      {!! Html::script('js/metodos.js')!!} 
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
      text:'Oops!, algo no está bien, el registro no pudo ser creado',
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
            var remanente = lechetanque; // - entrada;  
          }
          
        
          //$("#entrada").val(entrada);   
          $("#remanente").val(remanente);
           
      }); 

  });

  $('#taque').trigger('change');



  </script>

  <script>

    //Permite filtrar y cargar el select tipologia de forma dinamica de forma dinamica.
    $('#cant_ajuste').change(function(event){

        var remanente = $("#remanente").val();
        var cantajustar = $("#cant_ajuste").val();

        if (cantajustar>remanente) {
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
