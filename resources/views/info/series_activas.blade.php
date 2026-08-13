@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')
<div class="row mb-2">
	<div class="col min-cards">
	
  	{{--<a href="{{ route('catalogodeganado.reporte', $finca->id_finca) }}" target="_blank" class="btn btn-default float-right"><i class="fas fa-print" title="Imprimir"></i></a>
		--}}
		<a href="{{route('ficha', $finca->id_finca)}}" class="btn btn-primary float-right mr-2" title="Crear Ficha de Animal" alt="Crear Serie"><i class="fas fa-plus"></i></a>

		<a href="{{route('admin',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-arrow-left"></i> </a>
	</div>
</div>
<div class="row">
          <div class="col-12">
            <div class="card" style="height: 565px;">
              <div class="card-header">
                <h3 class="card-title">Series Activas</h3>
                <div class="card-tools">
	                <form method="GET" action="{{route('series_activas',$finca->id_finca) }}" role="search">
	               	 	<div class="card-tools search-table">
	                    <div class="input-group input-group-sm">
	                      <input type="text" name="serie" id="buscaserie" class="form-control float-right" placeholder="Buscar N° de serie">

                        <input type="text" name="chiptid" id="chiptid" class="form-control float-right" placeholder="Buscar N° de Chip">
	                        <div class="input-group-append">
	                          <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
	                        </div>
	                    </div>
	                	</div>
	              	</form>
                </div>
              </div>
              <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                  <thead>
                    <tr>
                      <th class="column-header-table" style="text-align:center;">Serie</th>
                      <th class="column-header-table" style="text-align:center;">Chip N°</th>
                      <th class="column-header-table" style="text-align:center;">Cod. Madre</th>
                      <th class="column-header-table" style="text-align:center;">Cod. Padre</th>
                      <th class="column-header-table" style="text-align:center;">Edad (A-M-D)</th>
                      <th class="column-header-table" style="text-align:center;">Tipología</th>
                      <th class="column-header-table" style="text-align:center;">Peso Actual</th>
                      <th class="column-header-table" style="text-align:center;">Lote</th>
                      <th class="column-header-table">Acción</th>
                    </tr>
                  </thead>
                  <tbody>
                  	@foreach($seriesactivas as $item)

                    <tr>
                      <td style="text-align:center; @if(!is_null($item->reg_asoc)) color:#0d6efd; @endif ">{{ $item->serie }}</td>
                      <td style="text-align:center; @if(!is_null($item->reg_asoc)) color:#0d6efd; @endif ">{{ $item->chipt_id }}</td>
                      <td style="text-align:center;">{{ $item->codmadre }}</td>
                      <td style="text-align:center;">
                        {{ $item->codpadre }} {{$item->pajuela}}
                      </td>
                      <td style="text-align:center;">
                        @if(!$item->destatado)
                          {{ $item->edad }}-{{$item->daysnac}} 
                        @else
                           {{ $item->edadcal}}
                        @endif

                      </td>
                      <td style="text-align:center;">{{ $item->nomenclatura }}
                        @if(!is_null($item->lprod))
                          <strong>ORD</strong>
                        @endif
                        @if($item->sexo=="0") 
                          @if( !is_null($item->fepre) && is_null($item->pre_culminada))
                            <strong> {{$item->mesespre}} M - {{$item->masdias}} D</strong>
                          @else
                            [{{$item->idacal}}]
                          @endif 
                        @endif 
                      </td>
                      <td style="text-align:center;">{{ $item->pesoactual }}</td>
                      <td style="text-align:center;">{{ $item->nombrelote }}</td>
                      <td > 
                      	<a href="{{ route('fichaganado.editar', [$finca->id_finca, $item->serie]) }}" class="btn btn-default btn-sm"><i class="fas fa-edit"></i></a>
                        @if ( ($item->sexo == 0) and ($item->destatado == 1) and ($item->pesoactual >= $pProm) )
                            <div class="btn-group dropend">
                              <button type="button" class="btn dropdown-toggle mr-2" data-toggle="dropdown" aria-expanded="false">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-list" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M2.5 11.5A.5.5 0 0 1 3 11h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4A.5.5 0 0 1 3 7h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4A.5.5 0 0 1 3 3h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/>
                                </svg>
                              </button>
                              <div class="dropdown-menu" style="">
                               <a class="dropdown-item" href="{{route('celos_ft',[$finca->id_finca, $item->id])}}">R. Celo
                               </a>
                                
                                <a class="dropdown-item" href="{{route('servicio_ft',[$finca->id_finca, $item->id])}}">R. Servicio</a>
                                <div class="dropdown-divider"></div>
                           
                                <a class="dropdown-item" href="{{route('palpacion_ft',[$finca->id_finca, $item->id])}}">R. Palpaciones</a>
                                  <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{route('prenez_ft',[$finca->id_finca, $item->id])}}">R. Preñez</a>
                                <a class="dropdown-item" href="{{route('parto_ft',[$finca->id_finca, $item->id])}}">R. Parto</a>
                                  <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{route('aborto_ft',[$finca->id_finca, $item->id])}}">R. Aborto</a>
                              <!--  <a class="dropdown-item" href="{{route('partonc_ft',[$finca->id_finca, $item->id])}}">R. Preñez No Concluida</a>-->
                              </div>
                            </div>  <!-- /btn-group -->
                          @endif()
                      </td>
                    </tr>
                    @endforeach()
                  </tbody>
                </table>
            </div>
              <!-- /.card-body -->
            <div class="card-footer clearfix">
               		{{ $seriesactivas->onEachSide(0)->links() }}
            </div>  

            </div>
            <!-- /.card -->
          </div>
</div>

@stop

@section('css')
<!-- CSS only -->
	  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
    <link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
   
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.bundle.js" integrity="sha512-zO8oeHCxetPn1Hd9PdDleg5Tw1bAaP0YmNvPY8CwcRyUk7d7/+nyElmFrB6f7vg4f7Fv4sui1mcep8RIEShczg==" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>


    <script type="text/javascript">
    $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
       $(".alert-dismissible").alert('close');
	});
    </script>
    
	{!! Html::script('js/jquery-3.5.1.min.js')!!}
  {!! Html::script('js/bootstrap-tagsinput.min.js')!!}
  {!! Html::script('js/dropdown.js')!!} 
  {!! Html::script('js/sweetalert2.js')!!}  
  
  @if (session('info')=='ok')
      <script>
        Swal.fire({
        text:'Esta serie no posee registro de preñez. ¡Por favor! Realice un nuevo registro antes de continuar',
        icon: 'info',
        title:'¡No posee Preñez Registrada!'
      })
      </script>
  @endif

  @if (session('msj')=='search')
      <script>
        Swal.fire({
        text:'Está intentando buscar una serie por dos identificadores únicos, se sugiere utilizar un sólo campo para la búsqueda',
        icon: 'info',
        title:'¡Busqueda equivocada!'
      })
      </script>
  @endif
  
  @if (session('info')=='oka')
      <script>
        Swal.fire({
        text:'Esta serie no posee un registro de preñez reciente. ¡Por favor! Realice un nuevo registro antes de continuar',
        icon: 'info',
        title:'¡No posee Preñez Registrada!'
      })
      </script>
  @endif

  @if (session('sin')=='parametros')
      <script>
        Swal.fire({
        text:'Esta Finca no posee parámeteros de Reproducción Registrados. Antes de continuar, Por favor configure los parámetros de reproducción para ésta finca.',
        icon: 'info',
        title:'¡Finca sin Parámetros de Reproducción Registrado!'
      })
      </script>
  @endif


  @if(session('celos')=='noregistro')
    <script>
      Swal.fire({
        title: '¡Servicio Sin Celos Registrado!',
        text:  'Esta serie no posee registros de celos menor a 24 Horas. ¡Por favor! Realice un nuevo registro de Celos antes de continuar',
        icon:  'info',               
      })
    </script>
  @endif

  @if (session('info')=='int')
    <script>
        Swal.fire({
        text:'No se puede registrar un parto donde el Tiempo de Preñez Estimada, es menor al Tiempo de Gestación',
        icon: 'info',
        title:'¡Registro de Parto!'
      })
    </script>
  @endif

  @if(session('msj_p')=='pR')
  <script>
    Swal.fire({
    title: '¡Parámetros de Reproducción!',
    text:  'Finca sin parámetros de Reproducción , ¡Valla! a la Sección Variables de Control y Agregue un Valor.  ',
    icon:  'info'
    })
  </script>
  @endif

@if(session('msj_p')=='pP')
  <script>
    Swal.fire({
    title: '¡Parámetros de Producción Lactea!',
    text:  'Finca sin parámetros de Producción Lactea, ¡Valla! a la Sección Variables de Control y Agregue un Valor.  ',
    icon:  'info'
    })
  </script>
@endif

@stop