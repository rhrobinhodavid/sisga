@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')
<div class="row">
	<div class="col my-3">
		<a href="{{ route('catalogoganadoinactivo.reporte', $finca->id_finca) }}" target="_blank" class="btn btn-default float-right" title="Imprimir Cátalogo"><i class="fas fa-print"></i></a>
		
		<a href="{{route('admin',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left"></i></a>
	</div>
</div>
<div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Series Inactivas</h3>
                <div class="card-tools">
	                <form method="GET" action="{{route('series_inactivas',$finca->id_finca) }}" role="search">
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
                      <th class="column-header-table" style="text-align:center;">Serie</th>
                      <th class="column-header-table" style="text-align:center;">Chip N°</th>
                      <th class="column-header-table" style="text-align:center;">Cod. Madre</th>
                      <th class="column-header-table" style="text-align:center;">Cod. Padre</th>
                      <th class="column-header-table" style="text-align:center;">Edad (A-M)</th>
                      <th class="column-header-table" style="text-align:center;">Tipología</th>
                      <th class="column-header-table" style="text-align:center;">Peso Actual</th>
                      <th class="column-header-table" style="text-align:center;">Lote</th>
                      <th class="column-header-table" style="text-align:center;">Motivo Salida</th>
                      <th class="column-header-table" style="text-align:center;">Acción</th>
                    </tr>
                  </thead>
                  <tbody>
                  	@foreach($seriesinactivas as $item)
                    <tr>
                      <td style="text-align:center;  @if(!is_null($item->reg_asoc)) color:#0d6efd; @endif">{{ $item->serie }}</td>
                      <td style="text-align:center;  @if(!is_null($item->reg_asoc)) color:#0d6efd; @endif">{{ $item->chipt_id }}</td>
                      <td style="text-align:center;">{{ $item->codmadre }}</td>
                      <td style="text-align:center;">{{ $item->codpadre }} {{$item->pajuela}}</td>
                      <td style="text-align:center;">{{ $item->edad }}</td>
                      <td style="text-align:center;">{{ $item->nomenclatura}}</td>
                      <td style="text-align:center;">{{ $item->pesoactual }}</td>
                      <td style="text-align:center;">{{ $item->nombrelote }}</td>
                      <td style="text-align:center;">{{ $item->motivo }}</td>
                      <td style="text-align:center;">
                      	<a href="{{ route('fichaganado.editar', [$finca->id_finca, $item->serie]) }}" class="btn btn-default btn-sm" title="Ver Ficha de Ganado" alt="Ver Ficha de Ganado"><i class="fas fa-edit"></i></a>
                        <button type="button" class="btn btn-default btn-sm modalsal" id="{{$item->id}}" title="Ver datos de salida" alt="Ver datos de salida" data-bs-toggle="modal" data-bs-target="#exampleModal" 
                          data-item-motivo ="{{ $item->motivo }}" data-item-fechs="{{ $item->fechs }}" data-item-destino="{{ $item->destino }}" data-item-obser="{{ $item->obser }}" data-item-serie="{{ $item->serie }}"
                          ><i class="fas fa-eye"></i>
                        </button>
                      </td>
                    </tr> 
                    @endforeach()
                  </tbody>
                </table>
            </div>
              <!-- /.card-body -->
            <div class="card-footer clearfix">
               		{{ $seriesinactivas->onEachSide(0)->links() }}
            </div>  

            </div>
            <!-- /.card -->
          </div>


<!-- Aquí comienza el modal -->

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title title-header" id="exampleModalLabel">Datos de Salida</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <div class="row">
                <div class="col">
                  <div class="form-group">
                    <label class="col-form-label title-tipo">Motivo:</label>
                        <input 
                        class="form-control" 
                        id="motivo" 
                        type="text" 
                        name="motivo"  
                        readonly = "true"
                        data-role="tagsinput"
                        value="">
                 </div>
                </div>  
                <div class="col">
                  <label class="col-form-label form-group title-tipo">F. Salida.</label>
                  <div class="input-group mb-3 form-group">
                    <input 
                    type="date" 
                    id="fechasalida"
                    name="fechasalida"
                    min="1950-01-01" 
                    max="2031-12-31"
                    readonly = "true"
                    class="form-control" 
                    aria-label="fechasalida" aria-describedby="basic-addon2"
                    value="">
                  <span class="input-group-text" id="basic-addon2">
                      <i class="fas fa-calendar-alt"></i>
                  </span> 
                </div>  
                </div>
            </div>
            <div class="row">
              <div class="col">
                <div class="form-group">
                  <label class="col-form-label title-tipo">Destino:</label>
                      <input 
                      class="form-control" 
                      id="destino" 
                      type="text" 
                      name="destino"  
                      readonly = "true"
                      data-role="tagsinput"
                      value="">
               </div>
              </div>
            </div>
        </div>
        <div class="mb-3">
            <div class="form-group">
              <label class="col-form-label title-tipo">Observación:</label>
                  <input 
                  class="form-control" 
                  id="observa" 
                  type="text" 
                  name="observa" 
                  readonly= "true" 
                  value="">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
    </div>
  </div>
</div>

<!-- Aqui termina el modal-->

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>   
	   
    <script type="text/javascript">
      $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
         $(".alert-dismissible").alert('close');
  	 });
    </script>
    {!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}
  	{!! Html::script('js/jquery-3.5.1.min.js')!!}
    {!! Html::script('js/dropdown.js')!!} 
    {!! Html::script('js/sweetalert2.js')!!}  

<script>


  //Agregamos los datos al modal
  $(document).on("click", ".modalsal" ,function () {
      //Variables desde el foreach
      var serie   = $(this).attr('data-item-serie');      
      var motivo  = $(this).attr('data-item-motivo');
      var fechs   = $(this).attr('data-item-fechs');
      var destino = $(this).attr('data-item-destino');
      var obser   = $(this).attr('data-item-obser');
    
      $("#motivo").val(motivo);
      $("#fechasalida").val(fechs);
      $("#destino").val(destino);
      $("#observa").val(obser);
      
  }); 

</script>  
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
