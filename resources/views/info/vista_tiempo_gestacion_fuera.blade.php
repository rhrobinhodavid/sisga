@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop

@section('content')
<div class="container">
  
  <div class="row">
     <div class="col-3 my-4">
       <a href="{{route('admin',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left text-primary"></i></a>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12"> <!-- Col1 -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Preñeces Fuera de Tiempo de Gestación</h3>
        </div>
                  
        <!-- /.card-header -->
        <div class="card-body table-responsive p-0" style="height:375px">
          <table class="table table-hover text-nowrap">
            <thead>
              <tr>
                <th class="column-header-table" style="text-align:center;">#</th>
                <th class="column-header-table" style="text-align:center;">Serie</th>
                 <th class="column-header-table" style="text-align:center;">Fecha Est. PÑ</th>
                <th class="column-header-table" style="text-align:center;">Fecha Apr. Parto</th>
                <th class="column-header-table" style="text-align:center;">Tiempo Gestación (M-D)</th>
                <th class="column-header-table" style="text-align:center;">Acción</th>
          
              </tr>
            </thead>
            <tbody>
              @foreach($seriesGestacionOut as $item)
                <tr>
                  <th class="column-header-table" style="text-align:center;">{{$loop->iteration}}</th>
                  <th class="column-header-table" style="text-align:center;">{{$item->serie}}</th>
                   <th class="column-header-table" style="text-align:center;">{{$item->fepre}}</th>
                  <th class="column-header-table" style="text-align:center;">{{\Carbon\Carbon::parse($item->fechapartoini)->format('d-m-Y')}} - {{\Carbon\Carbon::parse($item->
fechapartofin)->format('d-m-Y')}}</th>
                  <th class="column-header-table" style="text-align:center;">{{$item->mesespre.'-'.$item->masdias}}</th>
                  <th class="column-header-table" style="text-align:center;">
                    <div class="btn-group dropend">
                              <button type="button" class="btn dropdown-toggle mr-2" data-toggle="dropdown" aria-expanded="false">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-list" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M2.5 11.5A.5.5 0 0 1 3 11h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4A.5.5 0 0 1 3 7h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4A.5.5 0 0 1 3 3h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/>
                                </svg>
                              </button>
                              <div class="dropdown-menu" style="">
                                <!--Si la prenez es de temporada este ira al parto  -->
                                <a class="dropdown-item" href="
                                  @if($item->estemporada)
                                    {{ route('parto', [$finca->id_finca,$item->tempid,$item->id_ciclo,$item->id]) }}
                                  @else
                                    {{ route('parto_ft', [$finca->id_finca,$item->id]) }}
                                  @endif
                                  ">R. Parto</a>
                                 
                                  <a class="dropdown-item" href="
                                  @if($item->estemporada)
                                    {{ route('prenez', [$finca->id_finca,$item->tempid,$item->id_ciclo,$item->id]) }}
                                  @else
                                    {{ route('prenez_ft', [$finca->id_finca,$item->id]) }}
                                  @endif
                                  ">R. Preñez</a>
                                   
                                  <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="
                                   @if($item->estemporada)
                                    {{ route('aborto', [$finca->id_finca,$item->tempid,$item->id_ciclo,$item->id]) }}
                                  @else
                                    {{ route('aborto_ft', [$finca->id_finca,$item->id]) }}
                                  @endif

                                ">R. Aborto</a>
                              </div>
                            </div>  <!-- /btn-group -->
                  </th>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
    </div>
    </div>
  </div>

</div>
@stop

@section('css')

<!-- CSS only -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
<!-- daterange picker -->
<link rel="stylesheet" href="/daterangepicker/daterangepicker.css">
  
<!-- Bootstrap Color Picker -->
<link rel="stylesheet" href="/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css">

<!-- Tempusdominus Bbootstrap 4 -->
<link rel="stylesheet" href="/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  
<!-- Select2 -->
<link rel="stylesheet" href="/select2/css/select2.min.css">
<link rel="stylesheet" href="/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  
<!-- Bootstrap4 Duallistbox -->
<link rel="stylesheet" href="/bootstrap4-duallistbox/bootstrap-duallistbox.min.css">

<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
<link rel="stylesheet" href="/css/admin_custom.css">

@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
   
  
<!-- Todo esto para e date picker-->
  <!-- bootstrap color picker -->
  <script src="/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
  <!-- moment -->
  <script src="/moment/moment.min.js"></script>

  <!-- Tempusdominus Bootstrap 4 -->
  <script src="/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
  <!--Todo esto para el date picker-->

  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 

  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.bundle.js" integrity="sha512-zO8oeHCxetPn1Hd9PdDleg5Tw1bAaP0YmNvPY8CwcRyUk7d7/+nyElmFrB6f7vg4f7Fv4sui1mcep8RIEShczg==" crossorigin="anonymous"></script>

  
	{!! Html::script('js/jquery-3.5.1.min.js')!!}
  {!! Html::script('js/dropdown.js')!!} 
  {!! Html::script('js/sweetalert2.js')!!}  
  <!-- Page script -->

@if (session('sin')=='parametros')
  <script>
    Swal.fire({
      text:'Esta Finca no posee parámeteros de Reproducción Registrados. Antes de continuar, Por favor configure los parámetros de reproducción para ésta finca.',
      icon: 'info',
      title:'¡Finca sin Parámetros de Reproducción Registrado!'
    })
  </script>
@endif


@stop
