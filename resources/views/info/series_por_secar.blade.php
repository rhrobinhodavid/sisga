@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')
<div class="row">
	<div class="col my-3">
		
		<a href="{{route('admin',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left"></i></a>
	</div>
</div>
<div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Series Próximas a Secar</h3>
                <div class="card-tools">
	               
	               	 	<div class="card-tools search-table">
	                    <div class="input-group input-group-sm">
	                       <input type="text" name="busca_serie_chipt_id" id="busca_serie_chipt_id" class="form-control float-right mb-2" placeholder="Buscar serie...">  
	                    </div>
	                	</div>
	      
                </div>
              </div>
              <!-- /.card-header -->
            <div class="card-body table-responsive p-0" style="height:450px">
                <table class="table table-hover text-nowrap" id="resultTable">
                  <thead>
                    <tr>
                      <th class="column-header-table" style="text-align:center;">Serie</th>
                      <th class="column-header-table" style="text-align:center;">Chip N°</th>
                      <th class="column-header-table" style="text-align:center;">Cod. Madre</th>
                      <th class="column-header-table" style="text-align:center;">Edad (A-M)</th>
                      <th class="column-header-table" style="text-align:center;">Tipología</th>
                      <th class="column-header-table" style="text-align:center;">IDA</th>
                      <th class="column-header-table" style="text-align:center;">Tiempo en Producción</th>
                      <th class="column-header-table" style="text-align:center;">Lote Prod</th>
                      <th class="column-header-table" style="text-align:center;">Fecha Aprox. Secado</th>
                      <th class="column-header-table" style="text-align:center;">Acción</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($proximasSecar as $item)
                      <tr>
                      <td class="column-header-table" style="text-align:center;">{{$item->serie}}</td>
                      <td class="column-header-table" style="text-align:center;">{{$item->chipt_id}}</td>
                      <td class="column-header-table" style="text-align:center;">{{$item->codmadre}}</td>
                      <td class="column-header-table" style="text-align:center;">{{$item->edadcal}}</td>
                      <td class="column-header-table" style="text-align:center;">{{$item->nomenclatura}}</td>
                      <td class="column-header-table" style="text-align:center;">
                        @if($item->pre_culminada)
                          {{$item->intdiaabi}}
                        @else
                          {{$item->idacal}}
                        @endif
                      </td>
                      <td class="column-header-table" style="text-align:center;">{{$item->timeprod}}</td>
                      <td class="column-header-table" style="text-align:center;">{{$item->lprod}}</td>
                      <td class="column-header-table" style="text-align:center;">
                        @if(!is_null($item->timeaproxsecado))
                          {{\Carbon\Carbon::parse($item->timeaproxsecado)->format('d-m-Y')}}  
                        @endif  
                      </td>
                      <td class="column-header-table" style="text-align:center;">
                          <a href="{{ route('fichaganado.editar', [$finca->id_finca, $item->serie]) }}" class="btn btn-default btn-sm" title="Ver Ficha de Ganado" alt="Ver Ficha de Ganado"><i class="fas fa-edit"></i></a>
                          <button type="button" class="btn btn-default btn-sm modalsal" id="{{$item->id}}" title="Ver datos de Producción" alt="Ver datos de Producción" data-bs-toggle="modal" data-bs-target="#exampleModal"
                          data-item-id ="{{$item->id}}"
                          ><i class="fas fa-eye"></i>
                          </button>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
            </div>
              <!-- /.card-body -->
            <div class="card-footer clearfix">
           
            </div>  

            </div>
            <!-- /.card -->
          </div>


<!-- Aquí comienza el modal -->

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title title-header" id="exampleModalLabel">Datos de Producción</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <fieldset class="block-fieldset">
              <div class="row">
                <div class="col">
                  <div class="row">
                      <span id="serie-label"></span>  
                  </div>
                  <div class="row">
                    <span id="fechapesaje-label"></span>  
                  </div>
                  <div class="row">
                    <span id="ltam-label"></span> <span id="ltpm-label"></span>  
                  </div>
                  <div class="row">
                    <span id="lttotal-label"></span>  
                  </div>  
                </div>
              </div>
           </fieldset> 
        <hr>
          <!--Grafica  -->
        <fieldset class="block-fieldset">
          <canvas id="myGrafica"></canvas>
        </fieldset>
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
    $(document).ready(function(){
      $("#busca_serie_chipt_id").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#resultTable tbody tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
      });
    });
</script> 


<script>


  //Agregamos los datos al modal
  $(document).on("click", ".modalsal" ,function () {
      
      var ultimoPesaje = @json($ultimosPesajes);
      var ultimoCiclo  = @json($ultimosCiclos);
      
      //Variables desde el foreach
      const idserie   = parseInt($(this).attr('data-item-id'));      
      const pesajesVaca = ultimoPesaje.filter(item => item.id_serie === idserie);
      const cicloOrdenho = ultimoCiclo.filter(item => item.id_serie === idserie);

      
      //$("#motivo").val(motivo);
      if (pesajesVaca.length > 0) {
        
        const registro = pesajesVaca[0]; // Extraemos el objeto de la posición 0

        document.getElementById('serie-label').innerText = "SERIE.: "+registro.serie;
        document.getElementById('fechapesaje-label').innerText = "ÚLTIMO PESAJE.: "+registro.fecha;
        document.getElementById('ltam-label').innerText = "AM (L).: "+registro.lt_am;
        document.getElementById('ltpm-label').innerText = "PM (L).: "+registro.lt_pm;
        document.getElementById('lttotal-label').innerText = "TOTAL (L).: "+registro.lttotal;
      }

      // Datos de la Grafica
      const ctx = document.getElementById('myGrafica');
      const etiquetas = cicloOrdenho.map(item => item.fecha);

      // Extraer los litros para el eje Y
      const valores = cicloOrdenho.map(item => item.lttotal);

      const labelValue = etiquetas;
      const dataValue  = valores;


      new Chart(ctx, {
        type: 'line',
        data: {
          labels: labelValue,//['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
          datasets: [{
            label: 'Curva de Producción',
            data: dataValue,//[12, 19, 3, 5, 2, 3],
            borderWidth: 1
          }]
        },
        options: {
          scales: {
            y: {
              beginAtZero: true
            }
          }
        }
      });


      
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
