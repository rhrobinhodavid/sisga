@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')
<div class="row">
  <div class="col my-3">
    <!--
    <a href="{{ route('ganadopordestete.reporte', $finca->id_finca) }}" target="_blank" class="btn btn-default float-right"><i class="fas fa-print"></i></a>
    
    <a href="{{route('ficha', $finca->id_finca)}}" class="btn btn-success float-right mr-2" title="Crear Serie" alt="Crear Serie"><i class="fas fa-plus"></i></a>
    -->

    <a href="{{route('admin',$finca->id_finca)}}" class="btn btn-default"><i class="fas fa-solid fa-arrow-left" title="Volver"></i></a>
  </div>
</div>
<div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Series por Destetar</h3>
                <div class="card-tools">
                  <form method="GET" action="{{route('series_pordestetar',$finca->id_finca) }}" role="search">
                    <div class="card-tools search-table">
                      <div class="input-group input-group-sm">
                        <input type="text" name="serie" id="buscaserie" class="form-control float-right" placeholder="Buscar serie...">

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
                      <th class="column-header-table " style="text-align:center;">Serie</th>
                      <th class="column-header-table " style="text-align:center;">Chip N°</th>
                      <th class="column-header-table " style="text-align:center;">Cod. Madre</th>
                      <th class="column-header-table " style="text-align:center;">Cod. Padre</th>
                      <th class="column-header-table " style="text-align:center;">Tipología</th>
                      <th class="column-header-table " style="text-align:center;">Fecha Nac.</th>
                      <th class="column-header-table " style="text-align:center;">Edad (A-M-D)</th>
                      <th class="column-header-table " style="text-align:center;">Peso Actual</th>
                      <th class="column-header-table " style="text-align:center;">Lote</th>
                      <th class="column-header-table " style="text-align:center;">Acción</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($seriesnodestetado as $item)
                    <tr>
                      <td style="text-align:center;  @if(!is_null($item->reg_asoc)) color:#0d6efd; @endif">{{ $item->serie }}</td>
                      <td style="text-align:center;  @if(!is_null($item->reg_asoc)) color:#0d6efd; @endif">{{ $item->chipt_id }}</td>
                      <td style="text-align:center;">{{ $item->codmadre }}</td>
                      <td style="text-align:center;">{{ $item->codpadre }}</td>
                      <td style="text-align:center;">{{ $item->nomenclatura }}</td>
                      <td style="text-align:center;">{{ $item->fnac }}</td>
                      <td style="text-align:center;">
                        {{ $item->edadcal }}-{{$item->daysnac}}
                      </td>
                      <td style="text-align:center;">{{ $item->pesoactual }}</td>
                      <td style="text-align:center;">{{ $item->nombrelote }}</td>
                      <td style="text-align:center;">
                        <a href="{{ route('fichaganado.editar', [$finca->id_finca, $item->serie]) }}" class="btn alert-default btn-sm" title="Ver Ficha de Ganado"><i class="fas fa-edit"></i> </a>
                      </td>
                    </tr>
                    @endforeach()
                  </tbody>
                </table>
            </div>
              <!-- /.card-body -->
            <div class="card-footer clearfix">
                  {{ $seriesnodestetado->onEachSide(0)->links() }}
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

@if (session('msj')=='search')
      <script>
        Swal.fire({
        text:'Está intentando buscar una serie por dos identificadores únicos, se sugiere utilizar un sólo campo para la búsqueda',
        icon: 'info',
        title:'¡Busqueda equivocada!'
      })
      </script>
@endif  
       

@stop
