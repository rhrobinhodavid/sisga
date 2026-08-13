@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')
<div class="container">

  <div class="row">
    <div class="col-3">
       <a href="{{route('lecherebanho',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left text-primary"></i></a>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12 my-4">
      <div class="card">
        <form action="{{ route('salida_lecherebanho.save', [$finca->id_finca]) }}" method="POST">
        @csrf
          <div class="card-header">
            <h3 class="card-title">Salida Diario de Leche</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">

            <div class="row">
              <div class="col">
                <fieldset class="block-fieldset">
                  <div class="row">
                    <div class="col my-2 border-right">
                      <label class="col-form-label">Fecha</label>
                      <input  class="form-control text-input"  id="fecha" type="date"  name="fecha" value="{{ old('fecha') }}" max="{{$fechaHoy}}">
                    </div>
                    <div class="col my-2 border-right">
                      <label class="col-form-label">Destino</label>
                      <div class="row">
                        <div class="col">
                        <div class="form-check form-check-inline">
                          <input class="form-check-input" type="radio" name="caso" id="caso1" value="V" checked>
                          <label class="form-check-label" for="caso1">Venta - Cliente</label>
                        </div>
                        <div class="form-check form-check-inline">
                          <input class="form-check-input" type="radio" name="caso" id="caso2" value="Q">
                          <label class="form-check-label" for="caso2">Quesera</label>
                        </div>
                        <div class="form-check form-check-inline">
                          <input class="form-check-input" type="radio" name="caso" id="caso3" value="O">
                          <label class="form-check-label" for="caso3">Otros</label>
                        </div>
                        </div>
                      </div>
                    </div>
                    <div class="col my-2">
                      <label  class="title-label">Temperatura Leche (°C)</label>
                        <div class="input-group input-group-sm mb-3">
                        <input type="number" min="0.00" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="temperatura" id="temperatura">
                      </div>
                    </div>
                  </div>
                </fieldset>
              </div>
            </div>

            <div class="row">
              <div class="col my-3">
                <fieldset class="block-fieldset">
                  <div class="row">
                    <div class="col border-right mb-2">
                      <label class="col-form-label title-header">Tanque</label>  
                      <div class="input-group">
                          <select class="form-select" aria-label="Default select example" name="tanque" id="tanque" onchange="filtrar()">
                          {{--<option selected value="">Seleccione una opción</option>--}}
                          @foreach($tanque as $item)
                            <option value="{{$item->id}}">{{$item->nombre}}</option>
                          @endforeach
                        </select>
                      </div>  
                    </div>
                      <div class="col mb-2">
                        <label class="col-form-label title-header">Capacidad (L)</label>
                        <div class="input-group">
                          <input  class="form-control" id="capacidad" type="number" name="capacidad" min="0" step="any" placeholder="Capacidad del Tanque" value="0" readonly="true">   
                        </div>
                      </div>
                      <div class="col mb-2">
                        <label class="col-form-label title-header">Leche Disponible Tanque (L)</label>
                          <div class="input-group">
                            <input  class="form-control" id="queda" type="number" name="queda" min="0" step="any" placeholder="Disponible" value="0" readonly="true">    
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
                    <div class="col my-3 table-responsive p-0" style="height:225px">
                      <table class="table table-head-fixed">
                    
                        <thead>
                          <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Fecha</th>
                            <th scope="col">Producción AM | PM</th>
                            <th scope="col">Producción Disponible</th>
                          </tr>
                        </thead>
                        
                        <tbody id="usuarios-table-body">
                        
                        </tbody>
                      </table>
                    </div>
                  </div>
                </fieldset>  
              </div>
            </div>

            <div class="row">
              <!--Campo Cliente -->
              <div class="col my-2">
                <fieldset class="block-fieldset">
                  <div class="row">
                    <div class="col quesera">
                      <label class="col-form-label title-header">Tipo:</label>
                      <div class="input-group">
                        <select class="form-select" aria-label="Default select example" name="tipoqueso" id="tipoqueso">
                        <option selected value="">Seleccione una opción</option>
                        @foreach($tipoQueso as $item)
                          <option value="{{$item->id}}">{{$item->queso}}</option>
                        @endforeach
                      </select>
                      </div>
                    </div>
                    <div class="col cliente">
                      <label class="col-form-label">Cliente</label>
                      <select class="form-select" aria-label="Default select example" id="cliente" name="cliente">
                        <option selected value="">Seleccione una opción</option>
                        @foreach($destinoSalida as $item)
                          <option value="{{$item->nombre}}">{{$item->nombre}}</option>
                        @endforeach
                      </select>

                    </div>

                   <div class="col">
                      <label class="col-form-label">Cant. Seleccionada (L)</label>
                      <input  class="form-control text-input"  id="cant" type="number"  name="cant" value="{{ old('cant') }}" readonly step="any">
                    </div>
                    
                    <div class="col">
                      <label class="col-form-label">Remanente en el Tanque (L)</label>
                      <input  class="form-control text-input"  id="cant_rema" type="number"  name="cant_rema" value="{{ old('cant') }}" readonly step="any">
                    </div>
                    
                    <div class="col">
                      <label class="col-form-label">Cant. Disponible Salida (L)</label>
                      <input  class="form-control text-input"  id="cantsalida" type="number"  name="cantdisponsalida" value="{{ old('cant') }}" readonly step="any">
                    </div>


                    <div class="col">
                      <label class="col-form-label cliente">Cantidad Entregada (L)</label><label class="col-form-label quesera"> Leche Recibida (L)</label>
                      <input  class="form-control text-input"  id="cant_entregada" type="number"  name="cant_entregada" value="{{ old('cant_entregada') }}"  step="any">
                    </div>
                    <div class="col">
                      <label class="col-form-label">Dif. Manejo (L)</label>
                      <input  class="form-control text-input"  id="difmanejo" type="number"  name="difmanejo" value="{{ old('difmanejo') }}" readonly  step="any">
                    </div>

                  </div>

                  <div class="row quesera">
                    
                    <div class="col">
                      <label class="col-form-label">Leche Procesada (L)</label>
                      <input  class="form-control text-input"  id="leche_procesada" type="number"  name="leche_procesada" value="{{ old('leche_procesada') }}" step="any">
                    </div>

                    <div class="col">
                      <label class="col-form-label"> Remanente (L)</label>
                      <input  class="form-control text-input"  id="remanente" type="number"  name="remanente" value="{{ old('remanente') }}" readonly  step="any">
                    </div>

                    <div class="col">
                      <label class="col-form-label title-header">Queso Producido (Kg):</label>
                      <div class="input-group">
                        <input  class="form-control" id="qproducido" type="number" name="qproducido" min="0" step="any" placeholder="Queso Producido" value="0">    
                      </div>
                    </div>

                    <div class="col">
                      <label class="col-form-label title-header">Factor de Conversión (L/Kg):</label>
                        <div class="input-group">
                          <input  class="form-control" id="factor" type="number" name="factor" min="0" step="any" placeholder="Factor de Conversión" value="0" readonly="true">   
                        </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col">
                      <label class="col-form-label">Observación</label>
                      <input  class="form-control text-input"  id="observ" type="text"  name="observ" value="{{ old('observ') }}">
                    </div>
                  </div>

                  <div class="row oculto">
                    <div class="col">
                      <label class="col-form-label">idsalida</label>
                      <input  class="form-control text-input"  id="idsalida" type="text"  name="idsalida" value="{{ old('id') }}">
                    </div>
                  </div>

                </fieldset>
              </div>
            </div>  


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
        
      </div> <!--Col2 -->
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
      
     @error('fecha')
      <script>
        Swal.fire({
          title: 'Oops!, Algo no está bien',
          text:  'Debe ingresar un valor para el campo Fecha',
          icon:  'info',
          allowOutsideClick: false
        })
      </script>
    @enderror  

    @error('tanque')
      <script>
        Swal.fire({
          title: 'Oops!, Algo no está bien',
          text:  'Debe ingresar un valor para el campo Tanque',
          icon:  'info',
          allowOutsideClick: false
        })
      </script>
    @enderror  

    @error('cliente')
      <script>
        Swal.fire({
          title: 'Oops!, Algo no está bien',
          text:  'Debe ingresar un valor para el campo Cliente',
          icon:  'info',
          allowOutsideClick: false
        })
      </script>
    @enderror

    @error('cant')
      <script>
        Swal.fire({
          title: 'Oops!, Algo no está bien',
          text:  'El campo Cantidad su valor es 0 o es nulo',
          icon:  'info',
          allowOutsideClick: false
        })
      </script>
    @enderror

    @error('tipoqueso')
      <script>
        Swal.fire({
          title: 'Oops!, Algo no está bien',
          text:  'Debe ingresar un valor para el campo Tipo de Queso',
          icon:  'info',
          allowOutsideClick: false
        })
      </script>
    @enderror

    @error('qproducido')
      <script>
        Swal.fire({
          title: 'Oops!, Algo no está bien',
          text:  'Debe ingresar un valor para el campo Queso Producido',
          icon:  'info',
          allowOutsideClick: false
        })
      </script>
    @enderror

    @error('leche_procesada')
      <script>
        Swal.fire({
          title: 'Oops!, Algo no está bien',
          text:  'Debe ingresar un valor para el campo Leche Procesada',
          icon:  'info',
          allowOutsideClick: false
        })
      </script>
    @enderror

    @error('observ')
      <script>
        Swal.fire({
          title: 'Oops!, Algo no está bien',
          text:  'Debe ingresar un valor para el campo Observación',
          icon:  'info',
          allowOutsideClick: false
        })
      </script>
    @enderror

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
    

    <!--Carga el stock del tanque seleccionado -->
    <script>

      $('#tanque').change(function(event){

        $('#cant').val("");
        
        //Barrer todos los checkbox y quitarles el checked
        $('.cantsalida').prop('checked', false);

        var finca_id = @json($finca->id_finca); 
      
        $.get(`/home/sisga-admin/finca/`+finca_id+`/tanque/${event.target.value}`, function(resp,id){
          
              //Variables de la consulta
              var tanque_id       = resp[0].id;
              var capacidad       = resp[0].capacidad;
              var queda           = resp[0].queda;

              $("#capacidad").val(capacidad);   
            $("#queda").val(queda);  
          });

      });

      $('#tanque').trigger('change');

    </script>

   
    <script>
      window.onload=filtrar;
      function filtrar(){
            $('#usuarios-table-body').empty();
            var tanque    = document.getElementById('tanque').value;
            var id_finca  = @json($finca->id_finca); 

            var url = "/home/sisga-admin/finca/"+id_finca+"/crear-salida-leche-rebanho";
      
            $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                type: "GET",
                url: url,
                data: {'tanque': tanque},
                    beforeSend: function(){
                        //$("#laGrafica").html("<div id='loader'></div>")
                    },
                    success: function (data){

                        $.each(data, function(index, salidas) {
                  
                        /*
                        let date = new Date(salidas.fecha)     
                        const day = date.getDate();
                        const month = date.getMonth();
                        const year = date.getFullYear();
                        */

                        const [year, month, day] = salidas.fecha.split('-');
                       
                        if(month < 10){
                            if(day<10){
                              //console.log(`0${day}-0${month}-${year}`)
                              fecha = `${day}-${month}-${year}`;

                            }else{
                              //console.log(`${day}-0${month}-${year}`)
                              fecha = `${day}-${month}-${year}`;  
                            }
                           
                          }else{
                            if(day<10){
                              //console.log(`0${day}-${month}-${year}`)
                              fecha = `${day}-${month}-${year}`;
                            }else{
                              //console.log(`${day}-${month}-${year}`)
                              fecha = `${day}-${month}-${year}`;  
                            }
                            console.log(day,month,year);
                        }
 
                        $('#usuarios-table-body').append(`
                                <tr>
                                    <td>${salidas.id}</td>
                                    <td>
                                      ${fecha}
                                    </td>
                                    <td> 

                                    <input class="form-check-input cantsalida" type="checkbox" value="${salidas.ltam}" id="ltam_${salidas.id}" name="cant_ltam[]" data-item-id="${salidas.id}" data-item-fecha="${salidas.fecha}" data-item-am="${salidas.ltam}" data-item-status-am="${salidas.status_am}">
                                    <label class="form-check-label" style="font-weight: 600;">AM ${salidas.ltam} Litros</label> &nbsp | &nbsp &nbsp &nbsp

                                    <input class="form-check-input cantsalida" type="checkbox" value="${salidas.ltpm}" id="ltpm_${salidas.id}" name="cant_ltpm[]" data-item-id="${salidas.id}" data-item-fecha="${salidas.fecha}" data-item-pm="${salidas.ltpm}" data-item-status-pm="${salidas.status_pm}" ><label class="form-check-label" style="font-weight: 600;">PM ${salidas.ltpm} Litros</label> 

                                    </td> 

                                    <td>
                                      <div class="form-check">     
                                        <label class="form-check-label"  style="font-weight: 600;">${salidas.cant_entrada} Litros</label>
                                        
                                      </div> 
                                    </td>
                                             
                                </tr>
                            `);
                        });

                        // Creamos el Vector para el Input
                        var idSalida = [];
                        $('.cantsalida').change(function(event){
        
                          capacidadTanque = $('#capacidad').val();

                          cantSeleccionada = 0;
                          
                          $('input[type=checkbox]:checked').each(function() {
                            cantSeleccionada += parseInt($(this).val());
                          });

                          $('#cant').val(cantSeleccionada);

                          if(cantSeleccionada > capacidadTanque){

                            Swal.fire({
                              text:'La cantidad seleccionada no debe ser mayor a la capacidad del Tanque',
                              icon: 'info',
                              title:'¡Oops! Algo no está bien!',
                              allowOutsideClick: false
                            })
                          }

                        idSalida = [];
                       
                        const checkboxes = document.querySelectorAll('.cantsalida');
                        // Crear el array de objetos
                        const selectedItems = Array.from(checkboxes)
                            .filter(checkbox => checkbox.checked) // Filtrar los seleccionados
                            .map(checkbox => ({ id: checkbox.getAttribute('data-item-id'), fecha: checkbox.getAttribute('data-item-fecha'), am: checkbox.getAttribute('data-item-am'), pm: checkbox.getAttribute('data-item-pm') })); // Crear objetos

                        const stringArray = JSON.stringify(selectedItems);    
                        $("#idsalida").val(stringArray);
                       // console.log($("#idsalida").val());

                        /* Por cada cambio en los checks calculamos el remanete del tanque*/
                        var lechedisponible = $('#queda').val();
                        var cant_remanente = lechedisponible - cantSeleccionada;
                        var cantsalida = cant_remanente + cantSeleccionada;

                        $('#cant_rema').val(cant_remanente);
                        $('#cantsalida').val(cantsalida);
                        });

                       $(document).ready(function() {
                          // Selecciona todos los checkboxes de 'cant_ltam[]'
                          $('input[type=checkbox]').each(function() {
                              // Obtiene el valor del atributo 'data-item-status-am'
                              var statusam = $(this).attr('data-item-status-am');
                              // Si el estado es "1", deshabilita el checkbox
                              if ((statusam === "1") || (statusam === "null")) {
                                  $(this).prop('disabled', true);
                              }
                          });
                          $('input[type=checkbox]').each(function() {
                              // Obtiene el valor del atributo 'data-item-status-am'
                              var statuspm = $(this).attr('data-item-status-pm');
                           
                              // Si el estado es "1", deshabilita el checkbox
                              if ((statuspm === "1") || (statuspm === "null")) {
                                  $(this).prop('disabled', true);
                              }
                          });
                       });
                    },
            });
      }
    </script>
  
     <script>
      $('#cant_entregada').change(function(event){
          var cantidadSeleccion = $('#cant').val();
          var cantidadEntregada = $('#cant_entregada').val();  
          var difmanejo         = (cantidadEntregada - cantidadSeleccion);
          var lecheProcesada    = $('#leche_procesada').val();
          var remanente         = (cantidadEntregada - lecheProcesada);

          $('#difmanejo').val(difmanejo);
          $('#remanente').val(remanente);
      });

      $('#leche_procesada').change(function(event){
        
          var cantidadEntregada = $('#cant_entregada').val();  
          var lecheProcesada    = $('#leche_procesada').val();
          var remanente         = (cantidadEntregada - lecheProcesada);
          $('#remanente').val(remanente);
      });

      $('#qproducido').change(function(event){
        
          var lecheProcesada    = $('#leche_procesada').val();
          var quesoProducido    = $('#qproducido').val();
         
          if (quesoProducido>0) {
            var factor          = (lecheProcesada/quesoProducido);
            var factorRound     = +(Math.round(factor + "e+2")  + "e-2");
          }else{
            Swal.fire({
              text:'El Valor del Queso producido debe ser mayor a cero (0)',
              icon: 'error',
              title:'¡Oops! algo no está bien',
              allowOutsideClick: false
            })
          }
                  
          $('#factor').val(factorRound);
      });

    </script>   

    <script>
      $(document).ready(function () {
        
        var radios = $("#caso1").val(); 
        
        if(radios=="V"){
          $(".cliente").removeClass("oculto");
          $(".quesera").addClass("oculto");
          $('#cliente').removeAttr('disabled');
          $('#cant_rema').removeClass("oculto");
        }

      
        $('#caso1').change(function(event){
        
          $(".cliente").removeClass("oculto");
          $(".quesera").addClass("oculto");
          $('#cliente').removeAttr('disabled');

            
        });

        $('#caso2').change(function(event){
         
          $(".quesera").removeClass("oculto");
          $(".cliente").addClass("oculto");
          $('#cliente').val("");
        });
       

       $('#caso3').change(function(event){
         
          $(".cliente").removeClass("oculto");
          $(".quesera").addClass("oculto");
          $('#cliente').attr('disabled', 'disabled');
       });

      });
    </script>


@stop
