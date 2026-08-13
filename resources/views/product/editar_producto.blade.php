@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row">
		<div class="col-md-12 min-cards"> <!-- Col1 -->
			<form action="{{ route ('producto.update', [$finca->id_finca, $producto->id]) }}" method="POST">
      @method('PUT')
      @csrf
      <div class="card">
        	<div class="card-header">
          	<div class="col title-header">Editando Producto</div>
        	</div>     	
          <!-- /.card-header -->
          <div class="card-body">
          	<div class="row">
              
              <div class="col">
                <div class="form-group">
                  <label class="col-form-label">Producto:</label>
                  <input class="form-control" id="nombre" type="text" name="nombre" placeholder="Ingrese el Producto" value="{{ $producto->nombre}}"> 
                </div>
              </div>

              <div class="col">
                <div class="form-group">
                  <label class="col-form-label title-filed">Categoría:</label>
                  <select class="form-select" aria-label="Default select example" name="categoria">
                  <option value ="" selected>Seleccione una opción</option>
                    @foreach ($categoria as $item)
                        <option value="{{ $item->id }}"
                          @if($item->id == $producto->categoria_id)
                          selected
                          @endif 
                          >{{ $item->nombre}}
                        </option>
                    @endforeach
                </select>
                </div>
              </div>

              <div class="col">
                <div class="form-group">
                  <label class="col-form-label title-filed">Origen | Proveedor:</label>
                  <select class="form-select" aria-label="Default select example" name="orig">
                 
                  @foreach($producto->sgproveedor as $item)
                    <option value="{{$item->id}}" selected
                     
                      >{{$item->nombre_empresa}}</option>
                  @endforeach

                  @foreach($proveedores as $item)
                    <option value="{{$item->id}}">{{$item->nombre_empresa}}</option>
                  @endforeach
                  
                </select>
                </div>
              </div>
   
            </div>

            <fieldset class="block-fieldset">
              <div class="row">
                <div class="col">
                 <div class="form-group">
                   <label class="col-form-label">Unidad:</label>
                      <input class="form-control" id="unid" type="text" name="unid" placeholder="Unidad" value="{{ $producto->unidad }}"> 
                 </div>
                </div>
                <div class="col">
                  <div class="form-group">
                    <label class="col-form-label">Costo:</label>
                      <input class="form-control" id="costo" type="text" name="costo" value="{{$producto->precio}}">   
                  </div>
                </div>

                <div class="col">
                <div class="form-group">
                  <label class="col-form-label">Cant. Entrada:</label>
                    <input class="form-control" id="entrada" type="number" name="entrada" min="0" pattern="^[0-9]+" placeholder="Cantidad Entrada" value="{{ $producto->entrada }}" id="entrada">
                </div>
                </div>
              
                <div class="col">
                <div class="form-group">
                  <label class="col-form-label">Cant. Salida:</label>
                        <input class="form-control" 
                        id="maxi" type="number" name="salida" min="0" pattern="^[0-9]+" placeholder="Cantidad Salida" value="{{ $producto->salida }}"  id="salida">
                </div>
                </div>
              
                <div class="col">
                <div class="form-group">
                  <label class="col-form-label">Cantidad Disponible:</label>
                    <input class="form-control" id="stock" type="number" name="stock" min="0"pattern="^[0-9]+" placeholder="Cantidad Disponible" value="{{ $producto->stock }}"  id="stock">
                </div>
                </div>

              </div>
            </fieldset>
            <fieldset class="block-fieldset my-2">
            <div class="row">
              <div class="col">
                <div class="form-group">
                  <label class="col-form-label">Observación:</label>
                    <input class="form-control text-area" id="obser" type="text" name="obser"
                        maxlength="130" value="{{ $producto->obser }}">
                </div>
              </div>
            </div>
            </fieldset>

          </div>
	       <!-- /.card-body -->
        	<div class="card-footer clearfix">
        	 <button type="submit" class="btn alert-success aling-boton">
            <i class="fas fa-save"></i> 
      	     Guardar</button>
            <a href="{{ route('productos',$finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
 					</div>
		  </div>  
		  </form>
	 </div>
	</div>
</div>

<!-- Table-->
<div class="row">
  <div class="col">
    <fieldset class="block-fieldset">
      <div class="row">
        <div class="col my-3">
           <table class="table table-head-fixed text-nowrap">
            <thead>
              <tr>
                <th scope="col" style="text-align: center; font-size: 0.78rem;">Id</th>
                <th scope="col" style="text-align: left; font-size: 0.78rem;">Producto</th>
                <th scope="col" style="text-align: center; font-size: 0.78rem;">Unidad</th>
                <th scope="col" style="text-align: center; font-size: 0.78rem;">Costo</th>
                <th scope="col" style="text-align: center; font-size: 0.78rem;">Entrada</th>
                <th scope="col" style="text-align: center; font-size: 0.78rem;">Salida</th>
                <th scope="col" style="text-align: center; font-size: 0.78rem;">Disponibilidad</th>
                <th scope="col" style="text-align: left; font-size: 0.78rem;">Proveedor</th>
                <th scope="col" style="text-align: left; font-size: 0.78rem;">Observación</th>
              </tr>
            </thead>
            <tbody>   
           
              <tr>
                <td style="text-align: center; font-size: 0.78rem;">
                  {{ $producto->id }}
                </td>
                <td style="text-align: left; font-size: 0.78rem;">
                  {{ $producto->nombre }}
                </td>
                <td style="text-align: center; font-size: 0.78rem;">
                  {{ $producto->unidad }}
                </td>
                <td style="text-align: center; font-size: 0.78rem;">
                  {{$producto->precio}}
                </td>
                <td style="text-align: center; font-size: 0.78rem;">
                  {{$producto->entrada}}
                </td>
                <td style="text-align: center; font-size: 0.78rem;">
                  {{$producto->salida}}
                </td>
                <td style="text-align: center; font-size: 0.78rem;">
                  {{$producto->stock}}
                </td>
                <td style="text-align: left; font-size: 0.78rem;">
                  @foreach($producto->sgproveedor as $pr)
                    {{$pr->nombre_apellido}}
                  @endforeach
                </td>
                <td style="text-align: left; font-size: 0.78rem;">
                  {{$producto->obser}}
                </td>
                 
                
              </tr>

            </tbody>
          </table>

        </div>
      </div>
    </fieldset>
  </div> 
</div>



@stop

@section('css')
<!-- CSS only -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
    <!--<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />-->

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

   
  <script> console.log('Hi!'); </script>
  <script type="text/javascript">
    $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
       $(".alert-dismissible").alert('close');
    });
  </script>
  
  @if(session('reg')=='ok')
      <script>
        Swal.fire({
        title: 'Producto!',
        text:  'Registro actualizado Satisfacoriamente',
        icon:  'success'
      })
      </script>
  @endif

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

  @error('nombre')
      <script>
        Swal.fire({
        text:'El campo Nombre de es obligatorio o ya existe',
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
