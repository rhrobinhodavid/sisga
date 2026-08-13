@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')
<div class="container">

  <div class="row">
    <div class="col my-2">
        <button type="button" class="btn btn-primary btn-sm float-right mostrar" title="Ver listado de Pajuela"><i class="fas fa-eye"></i> Listado de Producto
        </button>
        
    </div>
  </div>
  
  <div class="row">
    <div class="col my-2">
      <div class="card">
          <!-- /.card-header -->
          <div class="card-body">
            <select class="js-example-basic-simple" name="states" id="states">
              @foreach($producto as $value)
                <option value=""></option>
                <option value="{{$value->nombre}}">{{$value->nombre}}</option>
              @endforeach
            </select>
          </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col my-2">
      <div class="card entradaoculta entrada">
        <form action="{{ route ('producto.entrada', $finca->id_finca) }}" method="POST">
        @csrf
          <div class="card-header">
              <h3 class="card-title">Entrada de Producto</h3>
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
                  <label class="col-form-label">Producto:</label>
                        <input class="form-control" id="producto" 
                        type="text" name="productonew" placeholder="Ingrese el Nombre del Producto" value="{{ old('nombre') }}"readonly="true"> 
                </div>
              </div>
              <div class="col-3">
                <div class="form-group">
                  <label class="col-form-label">Cantidad:</label>
                        <input class="form-control" id="cantidadentrada" 
                        type="number" name="cantidadentrada" placeholder="Cantidad" value="{{ old('stock') }}" min="0" pattern="^[0-9]+"> 
                </div>
              </div>
              <div class="col">
                <div class="form-group">
                  <label class="col-form-label">Observación:</label>
                        <input class="form-control" id="obserentrada" 
                        type="text" name="obserentrada" placeholder="Observación | Nota informativa" value="{{ old('obser') }}"> 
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
        <form action="{{ route ('producto.crear', $finca->id_finca) }}" method="POST">
        @csrf
        <div class="card-header">
            <h3 class="card-title">Registar Nuevo Producto</h3>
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
                  <label class="col-form-label">Producto:</label>
                      <input class="form-control" id="productnew" type="text" name="nombre" placeholder="Nombre del Producto" value="{{ old('nombre') }}"> 
                </div>
            </div>

            <div class="col">
                <div class="form-group">
                  <label class="col-form-label">Nota Entrega | Factura:</label>
                    <input class="form-control" id="notafacturaentrada" type="text" name="notafactura">   
                </div>
            </div>

            <div class="col">
                <div class="form-group">
                  <label class="col-form-label title-filed">Categoría:</label>
                  <select class="form-select" aria-label="Default select example" name="categoria">
                  <option value ="" selected>Seleccione una opción</option>
                  @foreach($categoria as $item)
                    <option value="{{$item->id}}">{{$item->nombre}}</option>
                  @endforeach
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
                  <label class="col-form-label title-filed">Origen | Proveedor:</label>
                  <select class="form-select" aria-label="Default select example" name="orig">
                  <option value ="" selected>Seleccione una opción</option>
                  @foreach($proveedores as $item)
                    <option value="{{$item->id}}">{{$item->nombre_empresa}}</option>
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
                    <input class="form-control" id="entrada" type="number" name="entrada" min="0" pattern="^[0-9]+" placeholder="Cantidad Entrada" value="{{ old('entrada') }}" id="entrada">
                </div>
              </div>
              <div class="col">
                <div class="form-group">
                  <label class="col-form-label">Cant. Salida:</label>
                        <input class="form-control" 
                        id="maxi" type="number" name="salida" min="0" pattern="^[0-9]+" placeholder="Cantidad Salida" value="{{ old('salida') }}" readonly="true" id="salida">
                </div>
              </div>
              <div class="col">
                <div class="form-group">
                  <label class="col-form-label">Cantidad Disponible:</label>
                    <input class="form-control" id="stock" type="number" name="stock" min="0"pattern="^[0-9]+" placeholder="Cantidad Disponible" value="{{ old('stock') }}" readonly="true" id="stock">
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
          <h3 class="card-title">Productos Registrados</h3>
          <button type="button" class="btn-close float-right ocultar" aria-label="Close"></button>
        </div>
        <!-- /.card-header -->
        <div class="card-body table-responsive p-0" style="height: 300px;">
          <table class="table table-head-fixed text-nowrap">
            <thead>
              <tr>
                <th scope="col" style="text-align: center;">Id</th>
                <th scope="col">Producto</th>
                <th scope="col" style="text-align: center;">Unidad</th>
                <th scope="col" style="text-align: center;">Costo</th>
                <th scope="col" style="text-align: center;">Entrada</th>
                <th scope="col" style="text-align: center;">Salida</th>
                <th scope="col" style="text-align: center;">Disponibilidad</th>
                <th scope="col">Proveedor</th>
                <th scope="col">Observación</th>
              </tr>
            </thead>
            <tbody>   
            @foreach($producto as $item)
              <tr>
                <td style="text-align: center;">
                  {{ $item->id }}
                </td>
                <td>
                  {{ $item->nombre }}
                </td>
                <td style="text-align: center;">
                  {{ $item->unidad }}
                </td>
                <td style="text-align: center;">
                  {{$item->precio}}
                </td>
                <td style="text-align: center;">
                  {{$item->entrada}}
                </td>
                <td style="text-align: center;">
                  {{$item->salida}}
                </td>
                <td style="text-align: center;">
                  {{$item->stock}}
                </td>
                <td style="text-align: lefts;">
                  @foreach($item->sgproveedor as $pr)
                    {{$pr->nombre_apellido}}
                  @endforeach
                </td>
                <td>
                  {{$item->obser}}
                </td>
                 
                <td>
                    <a href="{{ route ('producto.editar', [$finca->id_finca, $item->id] ) }}" class="btn alert-success btn-sm"><i class="fas fa-edit"></i> </a>
                        
                    <form action="{{ route ('producto.eliminar', [$finca->id_finca, $item->id]) }}" class="d-inline form-delete" method="POST">
                      @method('DELETE')
                      @csrf
                      <button type="submit" class="btn btn-danger btn-sm">
                      <i class="fas fa-trash"></i>
                    </button>
                    </form>
                </td>
              </tr>
           @endforeach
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
    
      
  @if(session('reg')=='ok')
      <script>
        Swal.fire({
        title: 'Producto!',
        text:  'Registro agregado Satisfactoriamente',
        icon:  'success'
      })
      </script>
  @endif

  @if(session('mensaje')=='ok')
      <script>
        Swal.fire({
        title: '¡Eliminado!',
        text:  'Registro Eliminado Satisfactoriamente',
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

  @error('nombre')
      <script>
        Swal.fire({
        text:'El campo Nombre de es obligatorio o ya existe',
        icon: 'error',
        title:'¡Ups! Ha fallado el Registro de Producto'
      })
      </script>
  @enderror

  @error('fecr')
      <script>
        Swal.fire({
        text:'El campo Fecha de Registro es obligatorio',
        icon: 'error',
        title:'¡Ups! Ha fallado el Registro de Producto'
      })
      </script>
  @enderror

  @error('entrada')
      <script>
        Swal.fire({
        text:'El campo Cantidad Entrada es obligatorio',
        icon: 'error',
        title:'¡Ups! Ha fallado el Registro de Producto'
      })
      </script>
  @enderror

    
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
              return "Producto no encontrado | Crear un nuevo registro";
            },
          },
          placeholder: 'Buscar producto',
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
      //si existe se mestra la ventana de actualizacion 
      console.log(valorselect);
      if (isNaN(valorselect)) {
          $( '.entrada' ).removeClass( 'entradaoculta' ); 
          $('#producto').val(valorselect);
          $( '.form_newpaju' ).addClass( 'newoculto' );   
      } 

    }); 

    $(document).on("change", "#entrada" ,function () {
        var cantE =  $('#entrada').val();
        $('#stock').val(cantE);  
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
