@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')
<div class="container">

  <div class="row">
    <div class="col my-2">
      
      <a href="{{route('view_pedigree_paju.index',$finca->id_finca)}}" class="btn btn-primary btn-sm mr-2"><i class="fas fa-arrow-up"></i> Pedigree
      </a>

    </div>
    <div class="col my-2">
        <button type="button" class="btn btn-primary btn-sm float-right mostrar" title="Ver listado de Pajuela"><i class="fas fa-eye"></i> Listado de Pajuela
        </button>
         <a href="{{route('salidapajuela',$finca->id_finca)}}" class="btn btn-success btn-sm float-right mr-2" title="Ver listado de Pajuela"><i class="fas fa-arrow-up"></i> Crear Salida 
        </a>
    </div>
  </div>
  
  <div class="row">
    <div class="col my-2">
      <div class="card">
          <!-- /.card-header -->
          <div class="card-body">
            <select class="js-example-basic-simple" name="states" id="states">
              @foreach($pajuela as $value)
                <option value=""></option>
                <option value="{{$value->serie}} @if($value->sexada) |  Sexado @endif">{{$value->serie}} @if($value->sexada) |  Sexado @endif</option>
              @endforeach
            </select>
          </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col my-2">
      <div class="card entradaoculta entrada">
        <form action="{{ route ('pajuela.entrada', $finca->id_finca) }}" method="POST">
        @csrf
          <div class="card-header">
              <h3 class="card-title">Entrada de Pajuela</h3>
              <button type="button" class="btn-close float-right ocultarentrada" aria-label="Close"></button>
          </div>
          @if(session('msj'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong>¡Felicidades!</strong> {{ session('msj') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
          </div>
          @endif
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col">
                  <div class="form-group">
                    <label class="col-form-label">Fecha Registro:</label>
                      <input class="form-control" id="fecr" type="date" name="fechaentrada">   
                  </div>
              </div>
              <div class="col">
                  <div class="form-group">
                    <label class="col-form-label">Nota Entrega | Factura:</label>
                      <input class="form-control" id="notafactura" type="text" name="notafactura">   
                  </div>
              </div>
              <div class="col">
                <div class="form-group">
                    <label class="col-form-label">Costo:</label>
                      <input class="form-control" id="costoe" type="text" name="costoe">   
                  </div>
              </div>
            </div>
            <div class="row">
              <div class="col-3">
                <div class="form-group">
                  <label class="col-form-label">Serie:</label>
                        <input class="form-control" id="serieentrada" 
                        type="text" name="serieentrada" placeholder="Ingrese el Nro. de Pajuela" value="{{ old('serie') }}"readonly="true"> 
                </div>
              </div>
              <div class="col-3">
                <div class="form-group">
                  <label class="col-form-label">Cantidad:</label>
                        <input class="form-control" id="cantidadentrada" 
                        type="number" name="cantidadentrada" placeholder="Cant Pajuela" value="{{ old('serie') }}" min="0" pattern="^[0-9]+"> 
                </div>
              </div>
              <div class="col">
                <div class="form-group">
                  <label class="col-form-label">Observación:</label>
                        <input class="form-control" id="obserentrada" 
                        type="text" name="obserentrada" placeholder="Observación | Nota informativa" value="{{ old('serie') }}"> 
                </div>
              </div>
            </div>
          </div>
          <!-- /.card-body -->
          <div class="card-footer clearfix">
            <button type="submit" class="btn alert-success aling-boton">
            <i class="fas fa-save"></i> Registrar</button>
          </div>
        </form>
      </div>
      
    </div>
  </div>

  <div class="row">
    <div class="col my-2">
      <div class="card form_newpaju newoculto">
        <form action="{{ route ('pajuela.crear', $finca->id_finca) }}" method="POST">
        @csrf
        <div class="card-header">
            <h3 class="card-title">Registar Nueva Pajuela</h3>
            <button type="button" class="btn-close float-right ocultarform" aria-label="Close"></button>
        </div>
        @if(session('msj'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>¡Felicidades!</strong> {{ session('msj') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
          </div>
        @endif
        <!-- /.card-header -->
        <div class="card-body">
          <fieldset class="block-fieldset my-2">
          <div class="row">
            <div class="col">
               <div class="form-group">
                  <label class="col-form-label">Serie:</label>
                      <input class="form-control" id="serie" type="text" name="serie" placeholder="Ingrese el Nro. de Pajuela" value="{{ old('serie') }}"> 
                </div>
            </div>
            <div class="col">
              <div class="form-group">
                <label class="col-form-label">Nombre Corto:</label>
                      <input class="form-control" id="nomb" type="text" name="nomb" placeholder="Nombre Corto" value="{{ old('nomb') }}">
              </div>
            </div>
            <div class="col">
              <div class="form-group">
                <label class="col-form-label">Nombre Largo:</label>
                  <input class="form-control" id="nombrelargo" type="text" name="nombrelargo" placeholder="Ingrese nombre largo de pajuela" value="{{ old('nombrelargo') }}">
              </div>
            </div>
          </div>
          <div class="row">
               <div class="col">
                  <div class="form-group">
                    <label class="col-form-label">Nota Entrega | Factura:</label>
                      <input class="form-control" id="fecr" type="text" name="notafactura">   
                  </div>
              </div>
              <div class="col">
                <div class="form-group">
                  <label class="col-form-label title-filed">Origen | Proveedor:</label>
                  <select class="form-select" aria-label="Default select example" name="orig">
                  <option value ="" selected>Seleccione una opción</option>
                  @foreach($proveedores as $item)
                    <option value="{{$item->nombre_empresa}}">{{$item->nombre_empresa}}</option>
                  @endforeach
                  
                </select>
                </div>
              </div>
              <div class="col">
                <div class="form-group">
                    <label class="col-form-label">Costo:</label>
                      <input class="form-control" id="costo" type="text" name="costo">   
                  </div>
              </div>
          </div>

          <div class="row">
            <div class="col">
              <div class="form-group">
                  <!--Se utiliza para filtrar la raza segun la especie-->   
                  <label class="col-form-label">Especie:</label> 
                  <select class="form-select" name="especie" aria-label="select example">
                    <option value="">Seleccione una opción</option>
                    @foreach ($especie as $item)
                      <option value="{{ $item->id }}"
                        @if( $item->id == $especie_finca)
                          selected
                        @endif   
                        >{{ $item->nombre." (".$item->nomenclatura.")" }}
                      </option>
                    @endforeach() 
                  </select> 
              </div>  
            </div>
            <div class="col">
              <div class="form-group">
                <label class="col-form-label">Raza:</label> 
                  <select class="form-select" name="raza" aria-label="select example">
                    <option value="" selected>Seleccione una Raza</option>
                      @foreach ($raza as $item) 
                        <option value="{{ $item->nombreraza }}">{{ $item->descripcion." (".$item->nombreraza.")" }}
                        </option>
                      @endforeach() 
                  </select>  
              </div>  
            </div>
            <div class="col">
              <div class="form-group">
                <label class="col-form-label">Sexado:</label> 
                  <select class="form-select" name="sexado" aria-label="select example">
                    <option value="" selected>Seleccione una Opción</option> 
                      <option value="0">No</option>
                      <option value="1">Si</option>
                  </select>  
              </div>  
            </div>

          </div>

          <div class="row">
            <div class="col">
               <div class="form-group">
                  <label class="col-form-label">Fecha Registro:</label>
                      <input class="form-control" id="fecr" type="date" name="fecr">   
                </div>
            </div>
            <div class="col">
              <div class="form-group">
                <label class="col-form-label">Fecha Nacimiento:</label>
                  <input class="form-control" id="fnac" type="date" name="fnac"> 
              </div>
            </div>
            <div class="col">
              <div class="form-group">
                <label class="col-form-label">Ubicación:</label>
                  <input class="form-control" id="ubica" type="text" name="ubica" placeholder="Ubicación" value="{{ old('ubica') }}">
              </div>
            </div>
              <!--
            <div class="col">
              <div class="form-group">
                  <label class="col-form-label">Origen:</label>
                      <input class="form-control" id="orig" type="text" name="orig" placeholder="Origen" value="{{ old('orig') }}">
              </div>
            </div>
            -->
          </div>
          </fieldset>  
          <fieldset class="block-fieldset">
            <div class="row">
              <div class="col">
                 <div class="form-group">
                   <label class="col-form-label">Unidad:</label>
                      <input class="form-control" id="unid" type="text" name="unid" placeholder="Unidad" value="{{ old('unid') }}"> 
                 </div>
              </div>
              <div class="col">
                <div class="form-group">
                  <label class="col-form-label">Cant. Entrada:</label>
                    <input class="form-control" id="mini" type="number" name="mini" min="0" pattern="^[0-9]+" placeholder="Cantidad Entrada" value="{{ old('mini') }}" id="mini">
                </div>
              </div>
              <div class="col">
                <div class="form-group">
                  <label class="col-form-label">Cant. Salida:</label>
                        <input class="form-control" 
                        id="maxi" type="number" name="maxi" min="0" pattern="^[0-9]+" placeholder="Cantidad Salida" value="{{ old('maxi') }}" readonly="true" id="maxi">
                </div>
              </div>
              <div class="col">
                <div class="form-group">
                  <label class="col-form-label">Cantidad Disponible:</label>
                    <input class="form-control" id="cant" type="number" name="cant" min="0"pattern="^[0-9]+" placeholder="Cantidad Disponible" value="{{ old('cant') }}" readonly="true" id="cant">
                </div>
              </div>
            </div>
          </fieldset>
          <fieldset class="block-fieldset">
            <div class="row">
              <div class="col">
                <div class="form-group">
                  <label class="col-form-label">Observación:</label>
                    <input class="form-control text-area" id="obser" type="text" name="obser"
                        maxlength="130" value="{{ old('obser') }}">
                </div>
              </div>
            </div>
          </fieldset>

        </div>
        <!-- /.card-body -->
        <div class="card-footer clearfix">
           <button type="submit" class="btn alert-success aling-boton">
            <i class="fas fa-save"></i> Registrar</button>
            <a href="{{ route('admin',$finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Escritorio</a>
        </div>
        </form>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col  tablacard oculto">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Pajuelas Registradas</h3>
          <button type="button" class="btn-close float-right ocultar" aria-label="Close"></button>
        </div>
        <!-- /.card-header -->
        <div class="card-body table-responsive p-0" style="height: 300px;">
          <table class="table table-head-fixed text-nowrap">
            <thead>
              <tr>
                <th scope="col">Id</th>
                <th scope="col">Serie</th>
                <th scope="col">Raza</th>
                <th scope="col">F. de Reg</th>
                <th scope="col">F. de Nac</th>
                <th scope="col">Ubica</th>
                <th scope="col">C. Entrada</th>
                <th scope="col">C. Salida</th>
                <th scope="col">C. Disp</th>
                <th scope="col">Unid</th>
                 <th scope="col">Sexada</th>
                <th scope="col">Observación</th>
                <th scope="col">Acción</th>
              </tr>
            </thead>
            <tbody>   
            @foreach($pajuela as $item)
              <tr>
                <td>
                  {{ $item->id }}
                </td>
                <td>
                  {{ $item->serie }}
                </td>
                <td>
              {{ $item->nombreraza }}         
                </td>
                <td>
                  {{\Carbon\Carbon::parse($item->fecr)->format('d-m-Y')}}
                </td>
                <td>
                  {{\Carbon\Carbon::parse($item->fnac)->format('d-m-Y')}}
                </td>
                <td style="text-align: center;">
                  {{ $item->ubica }}
                </td>
                <td style="text-align: center;">
                  {{ $item->mini }}
                </td>
                <td style="text-align: center;">
                  {{ $item->maxi }}
                </td>
                <td style="text-align: center;">
                  {{ $item->cant }}
                </td>
                <td>
                  {{ $item->unid }}
                </td>
                <td>
                  @if($item->sexada)
                    Sexada
                  @endif
                </td>
                 <td>
                  {{ $item->obser }}
                </td>
                <td>
                    <a href="{{ route ('pajuela.editar', [$finca->id_finca, $item->id] ) }}" class="btn alert-success btn-sm"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456l-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                    <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z"/>
                </svg> </a>
                        
                    <form action="{{ route ('pajuela.eliminar', [$finca->id_finca, $item->id]) }}" class="d-inline form-delete" method="POST">
                      @method('DELETE')
                      @csrf
                      <button type="submit" class="btn btn-danger btn-sm">
                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                      <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                    <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4L4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                    </svg> 
                    </button>
                    </form>
                </td>
              </tr>
           @endforeach()
            </tbody>
          </table>
        </div>
        <!-- /.card-body -->
      </div>
    </div>
  </div>
</div>

@stop

@section('css')
<!-- CSS only -->
<!--<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />-->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">

<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
<link rel="stylesheet" href="/select2-bootstrap4-theme/select2-bootstrap4.min.css">
<link rel="stylesheet" href="/css/select2.min.css">
<!--<link rel="stylesheet" href="/select2/css/select2.min.css">-->
<link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
  
  {!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}
  {!! Html::script('js/jquery.min.js')!!}
  {!! Html::script('js/select2.min.js')!!} 
  {!! Html::script('js/metodos.js')!!} 
   
  {!! Html::script('js/sweetalert2.js')!!} 
  <script type="text/javascript">
      $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
         $(".alert-dismissible").alert('close');
      });
  </script>
    
      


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
    $(document).ready(function() {
      $('#states').select2({
          allowClear:true,
          width:'50%',
          language: {
            inputTooShort: function () {
              $( '.entrada' ).addClass( 'entradaoculta' ); 
              $( '.form_newpaju' ).addClass( 'newoculto' ); 
              return "Ingrese 2 o más caracteres...";
            },
            noResults: function(){
              $( '.form_newpaju' ).removeClass( 'newoculto' ); 
              return "Pajuela no encontrada | Crear un nuevo registro";
            },
          },
          placeholder: 'Busca código de pajuela',
          minimumInputLength: 2
        });
      });
  </script>
  <script>
    $(document).on("click", ".mostrar" ,function () {
      $( '.oculto' ).removeClass( 'oculto' );  
          
    }); 

    $(document).on("click", ".ocultar" ,function () {
      $( '.tablacard' ).addClass( 'oculto' ); 
    });
    $(document).on("click", ".ocultarentrada" ,function () {
      $( '.entrada' ).addClass( 'entradaoculta' ); 
    });

    $(document).on("click", ".ocultarform" ,function () {
      $( '.form_newpaju' ).addClass( 'newoculto' ); 
    });

    $(document).on("change", "#states" ,function () {
      
      var valorselect = $('#states').val();

      console.log(valorselect);
      //si existe se mestra la ventana de actualizacion 
    
      if (isNaN(valorselect)) {
          $( '.entrada' ).removeClass( 'entradaoculta' ); 
          $('#serieentrada').val(valorselect);
          $( '.form_newpaju' ).addClass( 'newoculto' );   
      } 

    }); 

    $(document).on("change", "#mini" ,function () {
        var cantE =  $('#mini').val();
        $('#cant').val(cantE);  
    }); 
  </script>
  <script>
    $("#costo").on({
        "focus": function (event) {
            $(event.target).select();
        },
        "keyup": function (event) {
            $(event.target).val(function (index, value ) {
                return value.replace(/\D/g, "")
                            .replace(/([0-9])([0-9]{2})$/, '$1.$2')
                            .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ",");
            });
        }
    });

     $("#costoe").on({
        "focus": function (event) {
            $(event.target).select();
        },
        "keyup": function (event) {
            $(event.target).val(function (index, value ) {
                return value.replace(/\D/g, "")
                            .replace(/([0-9])([0-9]{2})$/, '$1.$2')
                            .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ",");
            });
        }
    });
  </script>


@stop
