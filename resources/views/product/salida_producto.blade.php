@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')
<div class="container">

  <div class="row">
    <div class="col my-2">
        <button type="button" class="btn btn-primary btn-sm float-right mostrar" title="Ver listado de producto"><i class="fas fa-eye"></i> Listado de Producto
        </button>
        <a href="{{ route('productos',$finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> </a>
        <!--
         <a href="{{route('salidapajuela',$finca->id_finca)}}" class="btn btn-success btn-sm float-right mr-2" title="Ver listado de Pajuela"><i class="fas fa-arrow-up"></i> Crear Salida 
        </a>
      -->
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
        <form action="{{ route ('producto.salida', $finca->id_finca) }}" method="POST">
        @csrf
          <div class="card-header">
              <h3 class="card-title">Crear Salida de Producto</h3>
              <button type="button" class="btn-close float-right ocultarentrada" aria-label="Close"></button>
          </div>
          
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col">
                  <div class="form-group">
                    <label class="col-form-label">Fecha Salida:</label>
                      <input class="form-control" id="fecr" type="date" name="fechaentrada">   
                  </div>
              </div>
              <div class="col">
                  
              </div>
              <div class="col">
                
              </div>
              <div class="col">
                
              </div>
            </div>
            <div class="row">
              <div class="col-3">
                <div class="form-group">
                  <label class="col-form-label">Producto:</label>
                        <input class="form-control" id="nombreproducto" 
                        type="text" name="nombreproducto" placeholder="Ingrese el nombre del producto" value="{{ old('nombre') }}"readonly="true"> 
                </div>
              </div>
              <div class="col-3">
                <div class="form-group">
                  <label class="col-form-label">Cantidad:</label>
                        <input class="form-control" id="cantidadentrada" 
                        type="number" name="cantidadentrada" placeholder="Cant Producto" value="{{ old('cant') }}" min="0" pattern="^[0-9]+"> 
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

      
  @if(session('salida')=='error')
      <script>
        Swal.fire({
        title: '¡Cantidad no disponible!',
        text:  'La cantidad a salir no puede ser superior a la cantidad disponible',
        icon:  'error'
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
              return "Producto no encontrado ";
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
          $('#nombreproducto').val(valorselect);
          $( '.form_newpaju' ).addClass( 'newoculto' );   
      } 

    });  
  </script>


@stop
