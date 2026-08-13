@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
  <div class="row">
    <div class="col-md-12 min-cards"> <!-- Col1 -->
      <div class="card">
          <div class="card-header">
            <h3 class="card-title title-header">Traslado de Pajuela</h3>
            <div class="card-tools">
              <form method="GET" action="{{route('traslado',$finca->id_finca) }}" role="search">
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
              <div class="form-registro">
                <form action="{{ route ('pajuela.trasladar', $finca->id_finca) }}" method="POST">
                @csrf
                @error('id')
                  <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span>
                      <strong>¡Atención! </strong>Debe seleccionar al menos un Nro. de Serie.
                    </span>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                @enderror
                @error('fecs')
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                  <span>
                    <strong>Atención! </strong>El Campo Fecha de Traslado es requerido.
                  </span>         
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                @enderror
                
                @error('destino')
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                  <span>
                    <strong>Atención! </strong>El Campo destino es requerido.
                  </span>         
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                @enderror

               
                @error('obser')
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                  <span>
                    <strong>Atención! </strong>El Campo Observacion es requerido.
                  </span>         
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                @enderror
            <div class="row">
              <div class="col">
                <!-- Aqui va la tabla --> 
    <div class="card-body table-responsive p-0" style="height: 300px;">
      <table class="table table-head-fixed text-nowrap">
          <thead>
            <tr>
              <th style="width: 5%;text-align: center;">
                  <div class="form-check">        
                    <input 
                      class="form-check-input" 
                      type="checkbox" 
                      id="idselectall"
                      title="Seleccionar Todos"
                      name="idselectall">
                  </div>
              </th>
              <th scope="col" style="text-align: left;">Serie</th>
              <th scope="col" style="text-align: center;">Nombre Corto</th>
              <th scope="col" style="text-align: center;">Raza</th>
              <th scope="col" style="text-align: center;">Sexada</th>
              <th scope="col" style="text-align: center;">Disponible</th>
              <th scope="col" style="text-align: center;">Fecha Reg</th>
              <th scope="col" style="text-align: center;">Origen</th>
              <th scope="col" style="text-align: center;">Cant</th>

            </tr>
         </thead>
            <tbody>
              @foreach($pajuela as $item)
                  <tr>
                    <td style="text-align: center;">
                      <div class="form-check">        
                            <input 
                            class="form-check-input idserie" 
                            type="checkbox" 
                            value="{{ $item->id}}" id="{{$item->id}}"
                            name="id[]" onclick="inputnumber({{$item->id}})">
                      </div>  
                    </td>
                    <td style="text-align: left;">
                      {{ $item->serie }}
                    </td>
                     <td style="text-align: center;">
                      {{ $item->nomb }}
                    </td>
                    <td style="text-align: center;">
                      {{ $item->nombreraza}}
                    </td>
                     <td style="text-align: center;">
                      @if($item->sexada)
                        SI
                      @else
                        NO 
                      @endif
                    </td>
                     <td style="text-align: center;">
                      {{ $item->cant}}
                    </td>
                    <td style="text-align: center;">
                      @if(!is_null($item->fecr))
                        {{\Carbon\Carbon::parse($item->fecr)->format('d-m-Y')}}
                      @endif
                    </td>
                    <td style="text-align: center;">
                      {{ $item->orig }}
                    </td>
                    <td>
                        <div class="form-input">        
                              <input 
                              class="form-control"  
                                  id="cant_{{$item->id}}" 
                                  type="number" 
                                  name="cant[{{$item->id}}]" 
                                  min="0" 
                                  max="{{$item->cant}}"
                                  pattern="^[0-9]+" 
                                  placeholder="cantidad" 
                                  style="width:85%; margin-right:auto; margin-left:auto;" onclick="checkbox({{$item->id}})" data-item-cant="{{$item->cant}}">
                        </div>  
                    </td>
                  </tr>
               
              @endforeach 
            </tbody>
      </table>
    </div>
              <hr>
              <div class="row">
                  <div class="col-3">
                    <label class="col-form-label">Fec. Traslado:
                    </label>
                    <div class="input-group mb-3">
                      <input 
                      type="date" 
                      name="fecs"
                      id="fecs_id"
                      min="1980-01-01" 
                      max="{{$fechaHoy}}"
                      class="form-control" 
                      aria-label="fnac" aria-describedby="basic-addon2">
                    </div>
                  </div>  
                  
                  <div class="col-3 ">
                    <label class="col-form-label">Finca Destino:</label>
                    <select class="form-select" name="destino" aria-label="select example" id="destino">
                        <option value="" selected>Seleccione una opción</option>
                        @foreach($destino as $item)
                        <option value="{{ $item->id_finca}}"> {{ $item->nombre }}
                        </option>
                        @endforeach()
                    </select>
                  </div>
                  

                  <div class="col">
                    <label class="col-form-label">Observación:</label>
                        <input 
                        class="form-control" 
                        id="obser" 
                        type="text"
                        name="obser"
                        maxlength="130"                   
                        value="{{ old('obser') }}">
                  </div>
              </div> <!--/.row -->
          </div>  
      </div>
    </div>       
  </div>
  <!-- /.card-body -->
  <div class="card-footer clearfix">
    <button type="submit" class="btn alert-success aling-boton">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-right" viewBox="0 0 16 16">
      <path fill-rule="evenodd" d="M1 11.5a.5.5 0 0 0 .5.5h11.793l-3.147 3.146a.5.5 0 0 0 .708.708l4-4a.5.5 0 0 0 0-.708l-4-4a.5.5 0 0 0-.708.708L13.293 11H1.5a.5.5 0 0 0-.5.5zm14-7a.5.5 0 0 1-.5.5H2.707l3.147 3.146a.5.5 0 1 1-.708.708l-4-4a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 4H14.5a.5.5 0 0 1 .5.5z"/>
      </svg> Trasladar</button>
  </div>
</form>
</div>
    </div>
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title title-header">Pajuelas Trasladadas</h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
                          <div class="table">
                  <table class="table">
                    <thead>
                      <tr>
                        <th scope="col" style="text-align: center;">Pajuela</th>
                        <th scope="col" style="text-align: center;">Cant</th>
                        <th scope="col" style="text-align: center;">Fecha</th>
                        <th scope="col" style="text-align: center;">Destino</th>
                        <th scope="col" style="width: 15%;text-align: left;">Observación</th>
                      </tr>
                   </thead>
                    <tbody>
                   @foreach($histSalidaP as $item)
                      <tr>
                        <td style="text-align: center;">
                          {{ $item->serie }}
                        </td>
                        <td style="text-align: center;">
                          {{ $item->cant}}
                        </td>
                        <td style="text-align: center;">
                          @if( !(is_null($item->fechs) ) )
                            {{\Carbon\Carbon::parse($item->fechs)->format('d-m-Y')}}
                          @endif
                        </td>
                        <td style="text-align: center;">
                          {{ $item->destino}}
                        </td>
                        <td style="width: 15%;text-align: left;">
                          {{ $item->obser }}
                        </td>
                      </tr>
                    </tbody>
                    @endforeach
                  </table>
              </div>

        </div>
        <!-- /.card-body -->
        <div class="card-footer clearfix">
          {{$histSalidaP->links()}}
        </div>
      </div> <!--Col2 -->
    </div>
  </div>
</div>
@stop

@section('css')
<!-- CSS only -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />
    <link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    
    <script type="text/javascript">
      $(".alert-dismissible").fadeTo(5000, 500).slideUp(500, function(){
        $(".alert-dismissible").alert('close');
      });
    </script>
      {!! Html::script('js/bootstrap-tagsinput.min.js')!!}
      {!! Html::script('js/metodos.js')!!}    
      {!! Html::script('js/sweetalert2.js')!!}  

    @if(session('msj_null')=='nulo')
    <script>
      Swal.fire({
        title: '¡Campo vacío!',
        text:  'El Campo Motivo es Obligatorio',
        icon:  'info',               
        })
    </script>
    @endif
     @if(session('traslado')=='ok')
    <script>
      Swal.fire({
        title: '¡Traslado de Pajuelas!',
        text:  'Traslado realizado satisfactoriamente',
        icon:  'success',               
        })
    </script>
    @endif

    @if (session('mensaje')=='search')
      <script>
        Swal.fire({
        text:'Está intentando buscar una serie por dos identificadores únicos, se sugiere utilizar un sólo campo para la búsqueda',
        icon: 'info',
        title:'¡Busqueda equivocada!'
      })
      </script>
    @endif  


    <script>
      $('#buscaserie').tagsinput({
        maxTags: 7
      });
    </script>

@stop
