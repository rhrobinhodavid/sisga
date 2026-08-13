@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')
<div class="row mb-2">
	<div class="col min-cards">
		<a href="{{ route('catalogodeganado.reporte', $finca->id_finca) }}" target="_blank" class="btn btn-default float-right"><i class="fas fa-print"></i></a>
		
		<a href="{{route('ficha', $finca->id_finca)}}" class="btn btn-success float-right mr-2" title="Crear Serie" alt="Crear Serie"><i class="fas fa-plus"></i></a>

		<a href="{{route('admin',$finca->id_finca)}}" class="btn btn-warning"><i class="fas fa-arrow-left"></i> </a>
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
	                    <div class="input-group input-group-sm" style="width: 185px;">
	                      <input type="text" name="serie" id="buscaserie" class="form-control float-right" placeholder="Buscar serie...">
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
                      <th>Serie</th>
                      <th>Cod. Madre</th>
                      <th>Cod. Padre</th>
                      <th>Tipología</th>
                      <th>Peso Actual</th>
                      <th>Lote</th>
                      <th>Acción</th>
                    </tr>
                  </thead>
                  <tbody>
                  	@foreach($seriesactivas as $item)
                    <tr>
                      <td>{{ $item->serie }}</td>
                      <td>{{ $item->codmadre }}</td>
                      <td>{{ $item->codpadre }}</td>
                      <td>{{ $item->tipo }}</td>
                      <td>{{ $item->pesoactual }}</td>
                      <td>{{ $item->nombrelote }}</td>
                      <td>
                      	<a href="{{ route('fichaganado.editar', [$finca->id_finca, $item->serie]) }}" class="btn btn-default btn-sm"><i class="fas fa-edit"></i></a>
                        @if ( ($item->sexo == 0) and ($item->destatado == 1) and ($item->pesoactual > $pProm) )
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
                                <a class="dropdown-item" href="{{route('partonc_ft',[$finca->id_finca, $item->id])}}">R. Parto No Culminado</a>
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
               		{{ $seriesactivas->links() }}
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
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
   
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.bundle.js" integrity="sha512-zO8oeHCxetPn1Hd9PdDleg5Tw1bAaP0YmNvPY8CwcRyUk7d7/+nyElmFrB6f7vg4f7Fv4sui1mcep8RIEShczg==" crossorigin="anonymous"></script>
	
    <script type="text/javascript">
    $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
       $(".alert-dismissible").alert('close');
	});
    </script>
    
	{!! Html::script('js/jquery-3.5.1.min.js')!!}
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
  @if (session('info')=='oka')
      <script>
        Swal.fire({
        text:'Esta serie no posee un registro de preñez reciente. ¡Por favor! Realice un nuevo registro antes de continuar',
        icon: 'info',
        title:'¡No posee Preñez Registrada!'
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

@stop
