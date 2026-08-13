@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="row">
  <div class="col my-3">
    
    <a href="{{route('autoprocess',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left text-primary"></i></a>
  </div>
</div>
<div class="row">
          <div class="col-12">
            @if(session('alert')) 
               <div class="alert alert-warning alert-dismissible fade show my-2" role="alert">
                   <strong>¡Atención!</strong> {{ session('alert') }}
                 <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                     <span aria-hidden="true">&times;</span>
                 </button>
               </div>
            @endif

            <div class="card">
              <div class="card-header">
                <!-- <h3 class="card-title">Series Inactivas</h3> -->
                <div class="card-tools">
                  <form method="GET" action="{{route('autoprocess.detalle',[$finca->id_finca, $tc->id])}}" role="search">
                    <div class="card-tools search-table">
                      <div class="input-group input-group-sm">
                        
                        <input type="text" name="serie" id="buscaserie" class="form-control float-right" placeholder="Buscar serie..." data-role="tagsinput">
                          <div class="input-group-append">
                            <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                          </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
             <form action="{{route('autoprocess.ejecutar',[$finca->id_finca, $tc->id]) }}" class="d-inline form-ejecutar" method="POST">
              @csrf 
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0" style="height:375px">
                <table class="table table-hover text-nowrap" >
                  <thead>
                    <tr>
                      <th style="width: 8%;text-align: center;">
                        <div class="form-check">        
                          <input 
                            class="form-check-input" 
                            type="checkbox" 
                            id="idselectall"
                            title="Seleccionar Todos"
                            name="idselectall[]">
                        </div>
                      </th>
                      <th class="column-header-table" style="text-align:center;">Estado</th>
                      <th class="column-header-table" style="text-align:center;">Serie</th>
                       <th class="column-header-table" style="text-align:center;">Cód Madre</th>
                      <th class="column-header-table" style="text-align:center;">Tipo de Caso</th>
                      <th class="column-header-table" style="text-align:center;">Fecha Reg</th>
                      <th class="column-header-table" style="text-align:center;">Peso</th>
                      <th class="column-header-table" style="text-align:center;">T Preñez (M)</th>
                      <th class="column-header-table" style="text-align:center;">Trabajo de Campo</th>
                      <th class="column-header-table" style="text-align:center;">Observación</th>
                      <th class="column-header-table" style="text-align:center;">Acción</th>
                    </tr>
                  </thead>
                  <tbody>
                  @foreach($auto_process as $item)
                    <tr>
                        <td style="width: 8%;text-align: center;">
                          @if(!$item->status)
                            <div class="form-check">        
                                  <input 
                                  class="form-check-input idserie" 
                                  type="checkbox" 
                                  value="{{$item->id}}" id="{{$item->id}}"
                                  name="id[]" onclick="inputnumber({{$item->id}})">
                            </div>
                          @endif  
                        </td>
                      <td style="text-align:center;">
                        @if($item->status)
                          <i class="fa fa-solid fa-check text-success" title="Procesado"></i>
                        @else
                          <i class="fa fas fa-circle text-red" title="No procesado"></i>
                        @endif
                      </td>
                      <td style="text-align:center;">{{$item->serie}}</td>
                      <td style="text-align:center;">{{$item->codmadre}}</td>
                      <td style="text-align:center;">
                        @if($item->caso_tipo=="PR")
                          Reg. de Preñez
                        @elseif ($item->caso_tipo=="PG")
                          Reg. Pesaje General
                        @elseif ($item->caso_tipo=="PD")
                          Reg. Peso de Destete
                        @elseif ($item->caso_tipo=="PP")
                          Reg. Peso General y Preñez   
                        @endif
                      </td>
                      <td style="text-align:center;">
                          @if( !is_null($item->fecha) )
                            {{\Carbon\Carbon::parse($item->fecha)->format('d-m-Y')}}
                          @endif
                      </td>
                      <td style="text-align:center;">
                        @if(! is_null($item->peso))
                          {{$item->peso}}
                        @else
                          N/A
                        @endif
                      </td>
                      <td style="text-align:center;">
                         @if(! is_null($item->mesespre))
                          {{$item->mesespre}}
                        @else
                          N/A
                        @endif
                      </td>
                      
                      <td style="text-align:center;">
                        {{$item->nombre}}
                      </td>
                      <td style="text-align:center;">
                        {{$item->observacion}}
                      </td>
                      <td style="text-align:center;">
                        @if(!$item->status)
                          <button type="button" class="btn btn-default btn-sm modalsal" id="{{$item->id}}" title="Editar registro" alt="Editar registro" data-bs-toggle="modal" data-bs-target="#exampleModal" 
                            data-item-codmadre ="{{$item->codmadre}}" data-item-fechs="{{$item->fecha}}" data-item-tipocaso="{{$item->caso_tipo}}" data-item-obser="{{$item->observacion}}" data-item-serie="{{$item->serie}}" data-item-idserie="{{$item->id_serie}}" data-item-peso="{{$item->peso}}" data-item-tiempoprenez="{{$item->mesespre}}" data-item-lotedestino="{{$item->lote}}"
                            ><i class="fa fal fa-edit"></i>
                          </button>

                          <button type="button" class="btn btn-default btn-sm form-delete" title="Eliminar registro" data-item-id="{{$item->id}}">
                              <i class="fa fa-solid fa-trash"></i>
                          </button>
                        @endif
                      </td>
                    </tr>
                  @endforeach()
                  </tbody>
                </table>
            </div>
              <!-- /.card-body -->
            <div class="card-footer clearfix">
             
              <button type="submit" class="btn btn-primary btn-sm float-right" title="Procesar Registro"> 
                  <i class="fa fa-solid fa-eject"></i>
              </button>
            </form>
            </div>  

            </div>
            <!-- /.card -->
          </div>


<!-- Aquí comienza el modal -->
<form action="{{route('autoprocess.update',[$finca->id_finca, $tc->id]) }}" class="d-inline" method="POST">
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
                <label class="col-form-label oculto">id Serie</label>
                <input class="form-control oculto" id="id_serie" type="text"  name="idseriemodal" readonly  value="" >
            </div>
            <div class="col">
                <label class="col-form-label title-filed">Serie.:</label>
                <input class="form-control" id="serie" type="text"  name="seriemodal" readonly  value="" >
            </div>
            <div class="col">
                <label class="col-form-label title-filed">Cód Madre.:</label>
                <input class="form-control" id="codmadre" type="text"  name="codmadremodal" readonly   value="">
            </div>
          </div>

          <div class="row my-2">
            <div class="col">
              <label class="col-form-label title-filed">Fecha.:</label>
              <div class="input-group mb-3">
                <input 
                type="date" 
                id="fechamodal"
                name="fecha"
                class="form-control" 
                min="1980-01-01" 
                max="{{$fechaHoy}}"
                value=""
                aria-label="Recipient's username" aria-describedby="basic-addon2" >
                <span class="input-group-text" id="basic-addon2">
                  <i class="fas fa-calendar-alt"></i>
                </span>
              </div>      
            </div>
            <div class="col">
              <label class="col-form-label title-filed">Tipo de Caso</label>
                <select class="form-select" name="tipocaso" aria-label="select example" id="tipocaso">
                    <option value="PR">R. Preñez</option>
                    <option value="PG">R. Pesaje General</option>
                    <option value="PD">R. Peso Destete</option>
                    <option value="PP">R. Peso General y Preñez</option>
                </select> 
            </div>
             <div class="col">
              <label class="col-form-label title-filed">Lote Est</label>
                <select class="form-select" name="lotedestino" aria-label="select example" id="lotedestino">
                    @foreach($loteEstrategico as $le)
                      <option value ="{{$le->nombre_lote}}" >{{$le->nombre_lote}}</option>
                    @endforeach
                    
                </select> 
            </div>
            <div class="col">
              <label class="col-form-label title-filed">Peso:</label>
              <input 
              class="form-control" 
              id="pesomodal" 
              type="number" 
              name="pesomodal"
              min="0"  
              value="">   
            </div>
            <div class="col">
              <label class="col-form-label title-filed">Tiempo Preñez:</label>
              <input 
              class="form-control" 
              id="tiempoprenezmodal" 
              type="number" 
              name="tiempoprenezmodal"
              min="1"  
              value=""
              step="any">   
            </div>
          </div>  
          <div class="row my-2">
            <div class="col">
              <label class="col-form-label title-filed">Observación:</label>
                  <input 
                  class="form-control text-area" 
                  id="observa" 
                  type="text"
                  name="observa"
                  maxlength="130"                   
                  value="">  
            </div>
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


</div>


@stop

@section('css')
<!-- CSS only -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">


<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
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
                url:"{{route('autoprocess.eliminar',[$finca->id_finca, $tc->id])}}",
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
                      text:'Está siendo usado por otro recurso',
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
          var idserie     = $(this).attr('data-item-idserie');  
          var serie       = $(this).attr('data-item-serie');      
          var codmadre    = $(this).attr('data-item-codmadre');
          var fecha       = $(this).attr('data-item-fechs');
          var tipocaso    = $(this).attr('data-item-tipocaso');
          var obser       = $(this).attr('data-item-obser');
          var lote        = $(this).attr('data-item-lotedestino');
          
          var peso           = $(this).attr('data-item-peso');
          var tiempoprenez   = $(this).attr('data-item-tiempoprenez');
        
          $("#id_serie").val(idserie);
          $("#serie").val(serie);
          $("#codmadre").val(codmadre);
          $("#fechamodal").val(fecha);
          $("#tipocaso").val(tipocaso);
          $("#lotedestino").val(lote);
          $("#observa").val(obser);

          $("#pesomodal").val(peso);
          $("#tiempoprenezmodal").val(tiempoprenez);
          
      }); 

    </script> 

    <script>
      $('#buscaserie').tagsinput({
        maxTags: 7
      });
    </script>




@stop
