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
  	 <a href="{{route('view_op_ajuste_register',$finca->id_finca)}}" class="btn btn-primary float-right" title="Crear Registro"><i class="fas fa-solid fa-plus"></i> Crear Ajuste de Remanente</a>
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
        </div>
       
      </div>

    <form action="{{route('auto_op_ajuste.ejecutar',[$finca->id_finca]) }}" class="d-inline form-ejecutar" method="POST">
    @csrf 
    <!-- /.card-header -->
    <div class="card-body table-responsive p-0" style="height:375px">
        <table class="table table-hover text-nowrap">
          <thead>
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
              <th class="column-header-table" style="text-align:center;">Fecha</th>
              <th class="column-header-table" style="text-align:center;">Cant. Ajustada</th>
              <th class="column-header-table" style="text-align:center;">Responsable</th>
              <th class="column-header-table" style="text-align:center;">Tanque</th>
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
              <td style="text-align:center;"> 
                  @if( !is_null($item->fecha) )
                    {{\Carbon\Carbon::parse($item->fecha)->format('d-m-Y')}}
                  @endif
              </td>
              <td style="text-align:center;">{{$item->cant_ajustada}}</td>
              <td style="text-align:center;">{{$item->resp}}</td>

              <td style="text-align:center;">{{$item->nombre}}</td>

              <td style="text-align:center;">
                @if($item->status=="2")
                  <button type="button" class="btn btn-default btn-sm modalsal" id="{{$item->id}}" title="Editar registro" alt="Editar registro" data-bs-toggle="modal" data-bs-target="#exampleModal" data-item-id ="{{$item->id}}" data-item-fecha ="{{$item->fecha}}" data-item-cant ="{{$item->cant_ajustada}}" data-item-observ ="{{$item->observ}}"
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
              <td style="text-align:center;">
                {{\Carbon\Carbon::parse($item->created_at)->format('d-m-Y')}}
              </td>
              <td style="text-align:center;">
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
        @if($operationsProcess->count()>0)
          @foreach($operationsProcess->countBy('status') as $key => $value)
            @if($key=="0" && $value>0)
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
  	      	</div>
  	      	<div class="col">
  	      			<button type="submit" class="btn alert-success btn-sm float-right" title="Ejecutar"> 
  	          		<i class="fa fa-solid fa-eject"></i> 
  	          	 	EJECUTAR
  	      			</button> 
  	      	</div>
        	   </div>
            @endif
          @endforeach    
        @endif
      @endif
    </form>
    </div>  

    </div>
    <!-- /.card -->
  </div>



</div>


<!-- Aquí comienza el modal -->
<form action="{{route('operation_ajuste.update',[$finca->id_finca]) }}" class="d-inline" method="POST">
@csrf
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title title-header" id="exampleModalLabel">Editar Datos</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
 
          <div class="row my-2">
          	<div class="col oculto">
                <label class="col-form-label">id</label>
                <input class="form-control oculto" id="idop" type="text"  name="idop" readonly  value="" >
            </div>
          </div>

          <div class="row my-2">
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
             
              <div class="col">
                <label class="col-form-label title-header">Capacidad Tanque(L)</label>
                <div class="input-group">
                  <input  class="form-control" id="capacidad" type="number" name="capacidad" min="0" step="any" placeholder="Capacidad del Tanque" value="0" readonly="true">   
                </div>
              </div>

              <div class="col">
                <label class="col-form-label title-header">Leche Ingresada (L)</label>
                  <div class="input-group">
                    <input  class="form-control" id="entrada" type="number" name="entrada" min="0" step="any" placeholder="Entrada" value="0" readonly="true">    
                </div>
              </div>
             
              <div class="col">
                <label class="col-form-label title-header">Remanente Tanq (L)</label>
                  <div class="input-group">
                    <input  class="form-control" id="remanente" type="number" name="remanente" min="0" step="any" placeholder="Remanente" value="0" readonly="true">   
                  </div>
              </div>

               <div class="col">
                <label class="col-form-label title-header">Leche en Tanque (L)</label>
                  <div class="input-group">
                    <input  class="form-control" id="queda" type="number" name="queda" min="0" step="any" placeholder="Queda" value="0" readonly="true">    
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
      </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Guardar</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
    </div>
  </div>
  </div>
</form>  

<!-- Aqui termina el modal-->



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
                
                url:"{{route('operation_ajuste_remanente.eliminar',[$finca->id_finca])}}",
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
                      text:'Oops!, algo no ha salido bien, el registro no pudo ser eliminado',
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

   
       
  <script>
    //Agregamos los datos al modal
    $(document).on("click", ".modalsal" ,function () {
        //Variables desde el foreach

    
        var id          = $(this).attr('data-item-id');  
        var fecha       = $(this).attr('data-item-fecha');      
        var cant        = $(this).attr('data-item-cant');
        var observ      = $(this).attr('data-item-observ');
        
      	$("#idop").val(id);
        $("#fecha").val(fecha);
        $("#cant_ajuste").val(cant);
        $("#obser").val(observ);

       
    }); 
  </script>

  <!--Carga el stock del tanque seleccionado -->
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
          var remanente       = lechetanque - entrada;
        
          $("#entrada").val(entrada);   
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
