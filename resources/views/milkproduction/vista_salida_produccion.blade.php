@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')
<div class="container">
  <div class="row">
    <div class="col my-4">
      <a href="{{route('admin',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left text-primary"></i></a>
    </div>
    <div class="col">
      @if(Gate::check('haveaccess','operationmilk.create'))
        <div class="col my-3">
           <a href="{{route('salida_lecherebanho.create',$finca->id_finca)}}" class="btn btn-primary float-right" title="Crear Registro"><i class="fas fa-solid fa-plus"></i> Registro Salida de Leche</a>
        </div>
      @endif
    </div>
  </div>
  <div class="row">
    <div class="col-md-12 my-2">
      <div class="card">
                <!--  
                <div class="card-header">
                  <h3 class="card-title"></h3>
                </div>
                -->
                
                <!-- /.card-header -->
                <div class="card-body table-responsive p-0" style="height:375px">
                   <table class="table table-hover text-nowrap">
                      <thead>
                        <tr>
                          <th class="column-header-table" style="text-align:center;">ID</th>
                          <th class="column-header-table" style="text-align:center;">Fecha</th>
                          <th class="column-header-table" style="text-align:center;">Cant Seleccionada (L)</th>
                          <th class="column-header-table" style="text-align:center;">Cant Entregada (L)</th>
                          <th class="column-header-table" style="text-align:center;">Cliente</th>
                          <th class="column-header-table" style="text-align:center;">Caso</th>
                          <th class="column-header-table" style="text-align:center;">Dif. Manejo Leche</th>
                          <th class="column-header-table" style="text-align:center;">Responsable</th>
                          <th class="column-header-table" style="text-align:center;">Tanque</th>
                          <th class="column-header-table" style="text-align:center;">Creado Por</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($detalleSalida as $item)
                        <tr>
                          <td style="text-align:center;">{{$item->id}}</td>
                          <td style="text-align:center;">
                            @if(!is_null($item->fecha))
                              {{\Carbon\Carbon::parse($item->fecha)->format('d-m-Y')}}
                            @endif
                          </td>
                          <td style="text-align:center;">{{$item->cant_salida}}</td>
                          <td style="text-align:center;">{{$item->cant_entregada}}</td>
                          <td style="text-align:center;">{{$item->cliente}}</td>
                          <td style="text-align:center;">
                            @if($item->caso=="V")
                              Cliente - Venta
                            @endif

                            @if($item->caso=="Q")
                              Quesera
                            @endif

                            @if($item->caso=="O")
                              Otros
                            @endif
                          </td>
                          <td style="text-align:center;">{{$item->difmanejo}}</td>
                          <td style="text-align:center;">{{$item->name}}</td>
                          <td style="text-align:center;">{{$item->nombre}}</td>
                         
                          <td class="column-header-table" style="text-align:center;">
                           {{$item->sigla_user}}  {{\Carbon\Carbon::parse($item->created_at)->diffForHumans()}}
                          </td>
                        </tr>
                        @endforeach
                      </tbody>
                    </table>
                </div>
                
                <!-- /.card-body -->
                <div class="card-footer clearfix">

                </div>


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





@stop
