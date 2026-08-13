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
            <h3 class="card-title title-header">Salida de Series</h3>
            <div class="card-tools">
              <form method="GET" action="{{route('salida',$finca->id_finca) }}" role="search" id="salida">
                <div class="card-tools search-table">
                  <div class="input-group input-group-sm">
                    <input type="text" name="serie" id="buscaserie" class="form-control float-right" placeholder="Buscar serie..." data-role="tagsinput">

                     <input type="text" name="chiptid" id="chiptid" class="form-control float-right" placeholder="Buscar N° de Chip" data-role="tagsinput">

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
             @if(session('ms'))
              <div class="alert alert-warning alert-dismissible fade show" role="alert">
                  <strong>¡ATENCIÓN!</strong> {{ session('ms') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
              </div>
            @endif
            <!-- /.card-header -->
          <div class="card-body">
              <div class="form-registro">
                <form action="{{ route ('serie.salida', $finca->id_finca) }}" method="POST">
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
                    <strong>Atención! </strong>El Campo Fecha de Salida es requerido.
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
                <div class="table">
                  <table class="table">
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
                        <th scope="col" style="width: 8%;text-align: center;">Serie</th>
                        <th scope="col" style="width: 8%;text-align: center;">Chip N°</th>
                        <th scope="col" style="width: 8%;text-align: center;">C. Mad</th>
                        <th scope="col" style="width: 8%;text-align: center;">C. Pad</th>
                        <th scope="col" style="width: 8%;text-align: center;">C. Paj</th>
                        <th scope="col" style="width: 12%;text-align: center;">Tipología</th>
                        <th scope="col" style="width: 8%;text-align: center;">Edad</th>
                        <th scope="col" style="width: 8%;text-align: center;">P. Ini</th>
                        <th scope="col" style="width: 8%;text-align: center;">P. act</th>
                         <th scope="col" style="width: 8%;text-align: center;">Sexo</th>
                        <th scope="col">Lote</th>   
                      </tr>
                   </thead>
                    <tbody>
                   @foreach($transferseries as $item)
                      <tr>
                        <td style="width: 5%;text-align: center;">
                          <div class="form-check">        
                            <input 
                              class="form-check-input idserie" 
                              type="checkbox" 
                              value="{{ $item->id }}" id="id_serie_{{ $item->id }}"
                              name="id[]">
                          </div>  
                        </td>
                        <td style="width: 8%;text-align: center;">
                          {{ $item->serie }}
                        </td>
                         <td style="width: 8%;text-align: center;">
                          {{ $item->chipt_id}}
                        </td>
                        <td style="width: 8%;text-align: center;">
                          {{ $item->codmadre}}
                        </td>
                        <td style="width: 8%;text-align: center;">
                          {{ $item->codpadre}}
                        </td>
                        <td style="width: 8%;text-align: center;">
                         {{ $item->pajuela}}
                        </td>
                        <td style="width: 12%;text-align: center;">
                          {{ $item->tipo }}
                        </td>
                        <td style="width: 8%;text-align: center;">
                          {{ $item->edad }}
                        </td>
                        <td style="width: 8%;text-align: center;">
                           {{ $item->pesoi }}
                        </td>
                        <td style="width: 8%;text-align: center;">
                          {{ $item->pesoactual }}
                        </td>
                        <td style="width: 8%;text-align: center;">
                          {!! $item->sexo?"Macho":"Hembra" !!}  
                        </td>
                        <td style="width: 8%;text-align: center;">
                          {{ $item->nombrelote }}
                        </td>
                      </tr>
                    </tbody>
                    @endforeach()
                  </table>
              </div>  
              <hr>
              <div class="row">
                  <div class="col-3">
                    <label class="col-form-label">Fec. Salida:
                    </label>
                    <div class="input-group mb-3">
                      <input 
                      type="date" 
                      name="fecs"
                      min="1980-01-01" 
                      max="{{$fecsalida}}"
                      class="form-control" 
                      aria-label="fnac" aria-describedby="basic-addon2">
                      <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar"></i></span> 
                    </div>
                  </div>  
                  
                  <div class="col-3">
                    <label class="col-form-label">Motivo</label>
                    <select class="form-select" name="motivo" aria-label="select example">
                        <option value="" selected>Seleccione una opción</option>
                        @foreach($motivo as $item)
                        <option value="{{ $item->id}}"> {{ $item->nombremotivo }} ({{ $item->nomenclatura }})
                        </option>
                        @endforeach()
                    </select>    
                  </div>

                  <div class="col-3 ">
                    <label class="col-form-label">Destino:</label>
                    <select class="form-select" name="destino" aria-label="select example">
                        <option value="" selected>Seleccione una opción</option>
                        @foreach($destino as $item)
                        <option value="{{ $item->nombre}}"> {{ $item->nombre }}
                        </option>
                        @endforeach()
                    </select>
                  </div>
                  <div class="col-3">
                      <label class="col-form-label">Peso Promedio:</label>
                      <input 
                      class="form-control" 
                      id="pesoprom" 
                      type="number" 
                      name="pesoprom" 
                      min="0" 
                      step="any"
                      placeholder="Peso Promedio" 
                      value="{{ old('peso') }}">   
                  </div>
                  <div class="col">
                    <label class="col-form-label">Observación:</label>
                        <input 
                        class="form-control" 
                        id="obser" 
                        type="text"
                        name="obser"
                        maxlength="298"                   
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
      </svg> Retirar</button>
  </div>
</form>
</div>
    </div>
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title title-header">Series Retiradas</h3>
          
         <!-- <a href="{{ route ('reportes_histsalida', $finca->id_finca) }}" title="Ver Reporte" class="btn btn-default float-right"><i class="fas fa-poll"></i></a>
          -->
           <form method="GET" action="{{route('salida',$finca->id_finca) }}" role="search">
                <div class="card-tools search-table">
                  <div class="input-group input-group-sm">

                    <input type="text" name="out_serie" id="out_serie" class="form-control float-right" placeholder="Buscar serie...">

                    <input type="text" name="out_chiptid" id="out_chiptid" class="form-control float-right" placeholder="Buscar N° de Chip">
                    
                      <div class="input-group-append">
                        <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                      </div>
                  </div>
                </div>
            </form>

        </div>
        <!-- /.card-header -->
        <div class="card-body">
              <div class="table">
                  <table class="table">
                    <thead>
                      <tr>
                        <th scope="col" style="text-align: center;">Serie</th>
                        <th scope="col" style="text-align: center;">F. Sal</th>
                        <th scope="col" style="text-align: left;">Motivo</th>
                        <th scope="col" style="text-align: left;">Destino</th>
                        <th scope="col" style="text-align: left;">Peso</th>
                        <th scope="col" style="text-align: left;">Observación</th>
                        <th scope="col" style="text-align: left;">Acción</th>
                      </tr>
                   </thead>
                    <tbody>
                   @foreach($salidarealizada as $item)
                      <tr>
                        <td style="text-align: center;">
                          {{ $item->serie }}
                        </td>
                        <td style="text-align: center;">
                          {{\Carbon\Carbon::parse($item->fechs)->format('d-m-Y')}}
                        </td>
                        <td style="text-align: left; width:5%;">
                          {{ $item->motivo }}
                        </td>
                        <td style="text-align: left; width:5%;">
                          {{ $item->destino}}
                        </td>
                        <td style="text-align: left; width:5%;">
                          {{ $item->peso }}
                        </td>
                        <td style="text-align: left;">
                          {{ $item->obser}}
                        </td>
                        <td style="text-align: center;">
                          <a href="{{ route ('salida.editar', [$finca->id_finca, $item->id] ) }}" class="btn alert-default btn-sm" title="Editar Salida del Animal" alt="Editar Salida del Animal"><i class="fas fa-edit"></i></a>
                          
                          <form action="{{ route ('salida.eliminar', [$finca->id_finca, $item->id]) }}" class="d-inline form-delete" method="POST">
                            @method('DELETE')
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm" title="Eliminar Salida del Animal" alt="Eliminar Salida del Animal"><i class="fas fa-trash-alt"></i> 
                            </button>
                          </form>
                        </td>
                      </tr>
                    </tbody>
                    @endforeach()
                  </table>
              </div>
        </div>
        <!-- /.card-body -->
        <div class="card-footer clearfix">
          {{ $salidarealizada->withQueryString()->links() }}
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
<script> console.log('Hi!'); </script>
<script type="text/javascript">
  $(".alert-dismissible").fadeTo(5000, 500).slideUp(500, function(){
     $(".alert-dismissible").alert('close');
  });
</script>
{!! Html::script('js/bootstrap-tagsinput.min.js')!!}
{!! Html::script('js/metodos.js')!!} 
{!! Html::script('js/sweetalert2.js')!!} 


@if (session('mensaje')=='search')
      <script>
        Swal.fire({
        text:'Está intentando buscar una serie por dos identificadores únicos, se sugiere utilizar un sólo campo para la búsqueda',
        icon: 'info',
        title:'¡Busqueda equivocada!'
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



@if(Session::has('sindestetar'))
  <script>
   
    let stringparametros = '{{ Session::get('sindestetar') }}';
    
    seriesindestete = stringparametros;
                  
    Swal.fire({
      title: 'Acción no permitida',
      text:  'Estás intentando dar salida a la serie ' + seriesindestete +' que aún no ha sido destetada. Por favor, realiza el destete primero y luego intenta registrar la salida.',
      icon:  'warning'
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

@if(Session::has('serieprod'))
  <script>

      // Obtenemos los parametros de la salida vienen del controlador
      let stringparametros = '{{ Session::get('serieprod') }}';
      
      // Obtenemos el id de la finca en current
      var id_finca = @json($finca->id_finca);
      // agreganmos la ruta donde se hara la salida
      var url_data = '/home/sisga-admin/finca/'+id_finca+'/ganaderia/salida-de-series-produccion';
      // Agregamos el token del form
      var _token = $("input[name=_token]").val();


      let arrparametros = stringparametros.split('~');
       
      /*Obtenemos los valores de*/
      idVientre   = arrparametros[0];
      serie       = arrparametros[1];
      fecs        = arrparametros[2];
      motivo      = arrparametros[3];
      feche       = arrparametros[4];
      procede     = arrparametros[5];
      destino     = arrparametros[6];
      pesoProm    = arrparametros[7];
      e_s         = arrparametros[8];
      idmotivo    = arrparametros[9];
      observ      = arrparametros[10];
      idfinca     = arrparametros[11];
      idcria      = arrparametros[12];
      
      Swal.fire({
          title:'¿Desea dar salida a la serie '+serie+'?',
          text:"Está intentando dar salida a una Serie que se encuentra en proceso de lactancia.",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Aceptar',
          cancelButtonText: 'Cancelar'
        }).then((result)=>{
        if (result.value){
           // Ajax
            $.ajax({
                type:'POST',
                url: url_data,
                data: {idVientre, serie, fecs, motivo, feche, procede, destino, pesoProm, e_s, idmotivo, observ, idfinca, idcria, 
                     _token: _token  
                },               
                success:function(e){
                      
                    Swal.fire({
                        text:'Registro Agregado con Exito',
                        icon: 'success',
                        title:'¡Registro de Salida!'
                    }).then((e)=>{
                        if(e.value){
                            location.reload(true);
                        }
                    })
                }
            });  

        }
      })  
  </script>  
@endif



@if(Session::has('cria'))
  <script>

      // Obtenemos los parametros de la salida vienen del controlador
      let stringparametros = '{{ Session::get('cria') }}';
      
      // Obtenemos el id de la finca en current
      var id_finca = @json($finca->id_finca);
      // agreganmos la ruta donde se hara la salida
      var url_data = '/home/sisga-admin/finca/'+id_finca+'/ganaderia/salida-de-series-sute';
      // Agregamos el token del form
      var _token = $("input[name=_token]").val();


      let arrparametros = stringparametros.split('~');


      /*Obtenemos los valores de*/
      idVientre = arrparametros[0];
      serie     = arrparametros[1];
      idcria    = arrparametros[2];
      fecs      = arrparametros[3];
      idmotivo  = arrparametros[4];
      destino   = arrparametros[5];
      pesoProm  = arrparametros[6];
      observ    = arrparametros[7];
      idfinca   = arrparametros[8];

      Swal.fire({
          title:'¿Desea dar salida a la serie '+serie+'?',
          text:"Está intentando dar salida a una Serie que posee una cría sin destetar, ésta cría será identificada como Sute.",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Aceptar',
          cancelButtonText: 'Cancelar'
        }).then((result)=>{
        if (result.value){
           // Ajax
            $.ajax({
                type:'POST',
                url: url_data,
                data: {idVientre,serie,idcria,fecs,idmotivo,destino,pesoProm,observ,idfinca, 
                     _token: _token  
                },               
                success:function(e){
                      
                    Swal.fire({
                        text:'Registro Agregado con Exito',
                        icon: 'success',
                        title:'¡Registro de Salida!'
                    }).then((e)=>{
                        if(e.value){
                            location.reload(true);
                        }
                    })
                }
            });  

        }
      })  
  </script>  
@endif


@if(Session::has('serie'))
  <script>

      // Obtenemos los parametros de la salida vienen del controlador
      let stringparametrosseries = '{{ Session::get('serie') }}';
     
      // Obtenemos el id de la finca en current
      var id_finca = @json($finca->id_finca);
      // agreganmos la ruta donde se hara la salida
      var url_data = '/home/sisga-admin/finca/'+id_finca+'/ganaderia/salida-de-series-monta';

      // Agregamos el token del form
      var _token = $("input[name=_token]").val();

      let arrparametros = stringparametrosseries.split('~');
  
      serieId        = arrparametros[0];
      serieNro       = arrparametros[1];
      fechaSalida    = arrparametros[2];
      motivo         = arrparametros[3];
      feche          = arrparametros[4];
      procede        = arrparametros[5];
      destino        = arrparametros[6];
      peso           = arrparametros[7];
      e_s            = arrparametros[8];
      id_motsal      = arrparametros[9];
      obser          = arrparametros[10];
      finca_id       = arrparametros[11];
      idcria         = arrparametros[12];
  
      if(idcria!=0){
        string = "  y posee una serie sin destetar."
      }else{
        string = "";
      }

      Swal.fire({
          title:'¿Desea dar salida a la serie '+serieNro+'?',
          text:"Esta Serie se encuentra en una monta activa"+string,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Aceptar',
          cancelButtonText: 'Cancelar'
        }).then((result)=>{
        if (result.value){
           // Ajax
            $.ajax({
                type:'POST',
                url: url_data,
                data: {serieId, serieNro, fechaSalida, motivo, feche, procede, destino, peso, e_s, id_motsal, obser, finca_id, idcria, 
                     _token: _token  
                },               
                success:function(e){
                      
                    Swal.fire({
                        text:'Registro Agregado con Exito',
                        icon: 'success',
                        title:'¡Registro de Salida!'
                    }).then((e)=>{
                        if(e.value){
                            location.reload(true);
                        }
                    })
                }
            });  

        }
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
  $('#buscaserie').tagsinput({
    maxTags: 7
  });
</script>   

@stop
