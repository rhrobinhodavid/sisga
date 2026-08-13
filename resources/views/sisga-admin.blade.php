@extends('adminlte::page')

@section('title', 'Sistema de Gestión Agropecuaría')

@section('content_header')


@stop

@section('content')
<div class="row">
  <div class="col-12 col-sm-6 col-md-4 min-cards">
    <div class="info-box">
      <span class="info-box-icon bg-info elevation-1"><i class="fas fa-venus-mars"></i></span> 

      <div class="info-box-content">
        <span class="info-box-text">Series Activas 
          @foreach($sexoSeriesAct as $key => $value)
            @if($key==0)
               {{$value}} H |
            @else
               {{$value}} M
            @endif
          @endforeach
        </span> 
      
        <a href="{{ route ('series_activas', $finca->id_finca) }}">
          <span class="info-box-number">
            {{ $cantregisactiv }}
          </span>
        </a>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  <!-- /.col -->
  <div class="col-12 col-sm-6 col-md-4 min-cards">
    <div class="info-box mb-3">
      <span class="info-box-icon bg-secondary elevation-1"><i class="fas fa-venus-mars"></i></span>

      <div class="info-box-content">
        <span class="info-box-text">Series Inactivas
          @foreach($sexoSeriesInact as $key => $value)
            @if($key==0)
               {{$value}} H |
            @else
               {{$value}} M
            @endif
          @endforeach
        </span>
        <a href="{{ route ('series_inactivas', $finca->id_finca) }}">
          <span class="info-box-number">{{ $cantregisinactiv }}</span>
        </a>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  <!-- /.col -->

  <div class="col-12 col-sm-6 col-md-4 min-cards">
    <div class="info-box mb-3">
      <span class="info-box-icon bg-success elevation-1">
       <i class="far fa-object-ungroup"></i>
      </span>

      <div class="info-box-content">
        <span class="info-box-text">Series por Destetar
          @foreach($sexoSeriesNoDestetado as $key => $value)
            @if($key==0)
               {{$value}} H |
            @else
               {{$value}} M
            @endif
          @endforeach
        </span>
        <a href="{{ route('series_pordestetar', $finca->id_finca) }}">
          <span class="info-box-number">{{$cantnodestetado}}</span>
        </a>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  <!-- /.col -->
  
  <div class="col-12 col-sm-6 col-md-4 min-cards">
    <div class="info-box">
      <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-external-link-alt"></i></span> 

      <div class="info-box-content">
        <span class="info-box-text">Series a Secar
          
          @foreach($iniArray as $arrkey)
            @foreach($arrkey as $key => $value)
              {{$key}} {{$value}}   
            @endforeach   
          @endforeach
          
        </span> 
      
        <a href="{{ route ('series_proximas_secar', $finca->id_finca) }}">
          <span class="info-box-number">
            {{$proximasSecar->count()}}
          </span>
        </a>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>
  
  <div class="col-12 col-sm-6 col-md-4 min-cards">
    <div class="info-box">
      <span class="info-box-icon bg-info elevation-1 bg-danger "><i class="far fa-clock"></i></span> 

      <div class="info-box-content">
        <span class="info-box-text">Casos Pendientes</span> 
      
        <a href="{{ route ('casos_pendientes_home', $finca->id_finca) }}">
          <span class="info-box-number">
            {{$countCasosPendientes}}
          </span>
        </a>
      </div>
      <!-- /.info-box-content -->
    </div>
    <!-- /.info-box -->
  </div>

</div>

<div class="row">
  
</div>

<!-- 
Aqui colocaremos las estadistica de produccion por año de cada finca
-->
<div class="row">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header border-0">
        <div class="row"> 
            <div class="col my-2"> 
                <div class="d-flex justify-content-between">
                    <h3 class="card-title">Gestión Reproductiva por Año</h3>
                </div>
            </div>
            <div class="col-2 my-2">
                  
                  <select class="form-select" aria-label="Default select example" name="anhogr" id="anhogr">
                      @foreach($RegisterYearAll as $key => $year) 
                        <option value="{{$key}}">{{$key}}</option>
                      @endforeach
                  </select>
              </div>
        </div>   
      </div>
      <!-- /.card-header -->
      <div class="card-body table-responsive p-0">
             
            <div class="row">
              <div class="col my-4">
                <div>
                  <canvas id="gestionReproductiva" style="display: block; width: 612px; height: 240px;" class="chartjs-render-monitor" width="612" height="247"></canvas>
                </div>
              </div>
            </div>


        
      </div>
      <!-- /.card-body -->
    </div>
    <!-- /.card -->
  </div>
  <!-- Gráfica de Producción -->

  <div class="col-lg-6">
    <div class="card">
      <div class="card-header border-0">
        <div class="d-flex justify-content-between">
          <h3 class="card-title">Comportamiento Anual de Nacimientos</h3>
        </div>
      </div>
      <div class="card-body">
        <div class="d-flex">
          <p class="d-flex flex-column">
            <span class="text-bold text-lg">{{$promNac}}</span>
            <span>Prom. Nacimiento x año</span>
          </p>
          <!--
          <p class="ml-auto d-flex flex-column text-right">
            <span class="text-success">
              <i class="fas fa-arrow-up"></i> 12.5%
            </span>
            <span class="text-muted">Since last week</span>
          </p>
        -->
        </div>
        <!-- /.d-flex -->

        <div class="position-relative mb-4"><div class="chartjs-size-monitor"><div class="chartjs-size-monitor-expand"><div class=""></div></div><div class="chartjs-size-monitor-shrink"><div class=""></div></div></div>
          <canvas id="visitors-chart" style="display: block; width: 712px; height: 200px;" class="chartjs-render-monitor" width="712" height="200"></canvas>
        </div>

        <div class="d-flex flex-row justify-content-end">
          <span class="mr-2">
            <i class="fas fa-square text-primary"></i> Nacimiento/año
          </span>
          <span class="mr-2">
            <i class="fas fa-square text-success"></i> Preñeces/año
          </span>
          <!--
          <span>
            <i class="fas fa-square text-gray"></i> Last Week
          </span>
          -->
        </div>
      </div>
    </div>
    <!-- /.card -->
  </div>
  <!-- EndGráfica -->
</div>


<!-- Fin de Estadistica Anual de Produccion -->


<div class="row">
  @if($contTemp>0)
    <div class="col-6">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title">Temporada de Monta</h5>

        <div class="card-tools">
          <div class="col">
            <select class="form-select" aria-label="Default select example" name="idtemporada" id="idtemporada">
              @foreach($temp_reprod as $value) 
                <option value="{{$value->id}}">{{$value->nombre}}</option>
              @endforeach
            </select>    
          </div>
        </div>

      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <div class="row">
          <div class="col">
            

           <canvas id="myChartTemp" height="180" style="height: 180px; display: block; width: 478px;" width="478" class="chartjs-render-monitor"></canvas>
          <!-- /.chart-responsive -->
        </div>
        <!-- /.col -->
       {{-- 
        <div class="col-md-4">
          <p class="text-center">
            <strong>Avances Reproductivos</strong>
          </p>

          <div class="progress-group">
            Servicios Realizados
            <span class="float-right"><b>{{$ts}}</b>/{{$cantseries}}</span>
            <div class="progress progress-sm">
              <div class="progress-bar bg-ser" style="width:{{$tser_p}}%"></div>
            </div>
          </div>
          <!-- /.progress-group -->

          <div class="progress-group">
            Series en Preñez
            <span class="float-right"><b>{{$tp}}</b>/{{$cantseries}}</span>
            <div class="progress progress-sm">
              <div class="progress-bar bg-pre" style="width:{{$tp_p}}%"></div>
            </div>
          </div>

          <!-- /.progress-group -->
          <div class="progress-group">
            <span class="progress-text">Partos Registrados</span>
            <span class="float-right"><b>{{$tpa}}</b>/{{$cantseries}}</span>
            <div class="progress progress-sm">
              <div class="progress-bar bg-par" style="width: {{$tpa_p}}%"></div>
            </div>
          </div>

          <!-- /.progress-group -->
          <div class="progress-group">
            Abortos Registrados
            <span class="float-right"><b>{{$tab}}</b>/{{$cantseries}}</span>
            <div class="progress progress-sm">
              <div class="progress-bar bg-abo" style="width: {{$tabo_p}}%"></div>
            </div>
          </div>
          <div class="progress-group">
            Preñez N.C Registradas
            <span class="float-right"><b>{{$tpnc}}</b>/{{$cantseries}}</span>
            <div class="progress progress-sm">
              <div class="progress-bar bg-pnc" style="width: {{$tpnc_p}}%"></div>
            </div>
          </div>
          <!-- /.progress-group -->
        </div>
       --}} 
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- ./card-body -->
    <div class="card-footer">
      <div class="row">
        <div class="col-sm col-6">
          <div class="description-block border-right">
            <span class="description-percentage text-ser" id="spanServ"><i class="fas fa-caret-up"></i></span>
            <h5 class="description-header" id="hServ"></h5>
            <span class="description-text description-graf">SERVICIOS</span>
          </div>
          <!-- /.description-block -->
        </div>

        <div class="col-sm col-6">
          <div class="description-block border-right">
            <span class="description-percentage text-pre" id="spanPren"><i class="fas fa-caret-up"></i></span>
            <h5 class="description-header" id="hPren"></h5>
            <span class="description-text description-graf">PREÑECES</span>
          </div>
          <!-- /.description-block -->
        </div>
        <!-- /.col -->
        <div class="col-sm col-6">
          <div class="description-block border-right">
            <span class="description-percentage text-par" id="spanPart"><i class="fas fa-caret-left"></i></span>
            <h5 class="description-header" id="hPart"></h5>
            <span class="description-text description-graf">PARTOS</span>
          </div>
          <!-- /.description-block -->
        </div>
        <!-- /.col -->
        
        <!-- /.col -->
        <div class="col-sm col-6">
          <div class="description-block border-right">
            <span class="description-percentage text-abo" id="spanAbor"><i class="fas fa-caret-down"></i></span>
            <h5 class="description-header" id="hAbor"></h5>
            <span class="description-text description-graf">ABORTOS</span>
          </div>
          <!-- /.description-block -->
        </div>
         <div class="col-sm col-6">
          <div class="description-block">
            <span class="description-percentage tex-pnc" id="spanGNC"><i class="fas fa-caret-down"></i></span>
            <h5 class="description-header" id="hGNC"></h5>
            <span class="description-text description-graf">GESTACIÓN NC.</span>
          </div>
          <!-- /.description-block -->
        </div>
      </div>

      </div>
      <!-- /.row -->
    </div>
    <!-- /.card-footer -->
    <!-- /.card -->
    </div>
  @endif    
  <div class="col-6">
       <div class="card">
              <div class="card-header">
                <div class="row">
                  <div class="col">
                    <h3 class="card-title">Indicadores Productivo </h3>    
                  </div>
                  <div class="col-2">
                    <select class="form-select" aria-label="Default select example" name="anhoindicadores" id="anhoindicadores">
                      @foreach($RegisterYearAll as $key => $year) 
                        <option value="{{$key}}">{{$key}}</option>
                      @endforeach
                  </select>    
                  </div>
                </div>
                
                
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="row">
                  <div class="col">
                    <canvas id="pieChart" style="display:block; width: 620px; height: 300px;" class="chartjs-render-monitor" width="200" height="100"></canvas>
                    <!-- ./chart-responsive -->
                  </div>
                  <!-- /.col -->
                 
                  <!-- /.col -->
                </div>
                <!-- /.row -->
              </div>
              <!-- /.card-body -->
            
              <!-- /.footer -->
            </div>

  </div>

</div> <!-- /.row -->

<!-- Grafica de Produccion -->
<div class="row">
  @if($lecheRebanho->count()>0) 
  <div class="col">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Producción Láctea</h3>

        <div class="card-tools">
          <div class="col">
              <select class="form-select" aria-label="Default select example" name="tiempoprod" id="tiempoprod">
                  @foreach($yearOrdenho as $key => $year) 
                    <option value="{{$key}}" selected>{{$key}}</option>
                  @endforeach
              </select>
          </div>
        </div>    
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <div class="row">
          <div class="col">
            <canvas id="myChartProd" height="180" style="height: 380px; display: block; width: 478px;" width="478" class="chartjs-render-monitor"></canvas>
          </div>
        </div>

      </div>
      <!-- /.card-body -->
      
    </div> <!--Col2 -->
  </div>
  @else
    <div class="col">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Producción Láctea</h3>

        <div class="card-tools">
          <div class="col">
          </div>
        </div>    
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <span style="text-align:center; font-size: 13px; font-weight: 600;" class="text-blue">
          <strong>
            Esta finca no posee registros o información de ordeño
          </strong>
        </span>
      </div>
      <!-- /.card-body -->
      
    </div> <!--Col2 -->
  </div>
  @endif
</div>




@stop

@section('css')
<!-- CSS only -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
<link rel="stylesheet" href="/css/admin_custom.css">

@stop

@section('js')
<script> console.log('Hi!'); </script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.6.0/dist/umd/popper.min.js" integrity="sha384-KsvD1yqQ1/1+IA7gi3P0tyJcT3vR+NdBTt13hSJ2lnve8agRGXTTyNaBYmCR/Nwi" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.min.js" integrity="sha384-nsg8ua9HAw1y0W1btsyWgBklPnCUAFLuTMS2G72MMONqmOymq585AcH49TLBQObG" crossorigin="anonymous"></script>


<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.bundle.js" integrity="sha512-zO8oeHCxetPn1Hd9PdDleg5Tw1bAaP0YmNvPY8CwcRyUk7d7/+nyElmFrB6f7vg4f7Fv4sui1mcep8RIEShczg==" crossorigin="anonymous"></script>

<script type="text/javascript">
  $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
   $(".alert-dismissible").alert('close');
 });
</script>

<!--{!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}-->

{!! Html::script('js/jquery-3.5.1.min.js')!!}
{!! Html::script('js/dropdown.js')!!}
{!! Html::script('js/sweetalert2.js')!!}	

@if (session('anho')=='contable')
    <script>
        Swal.fire({
        text:'Finca no posee registros para mostrar indicadores reproductivos',
        icon: 'info',
        title:'Sin indicadores',
        allowOutsideClick: false
      })
    </script>
@endif

@if (session('finca')=='sin')
    <script>
        Swal.fire({
        text:'Finca no posee parámetros de Producción configurados',
        icon: 'info',
        title:'Sin Parámetros de Producción',
        allowOutsideClick: false
      })
    </script>
@endif


<!-- Indicadores Reproductivos-->
<script>
  
  const ptx = document.getElementById('pieChart').getContext('2d');
  let myCharta = null;
  
  document.getElementById('anhoindicadores').addEventListener('change', function() {

  var years = this.value;

  var valorIds = @json($finca->id_finca); 

  var dataValor     = [];
  var labelsValor   = [];
  var nombreGraf = "";
  

  labelsValor  = ['% Preñeces','% Servicios Eficientes', '% Partos',' % Perdidas Prenatales','% Abortos'];

  if (years) {
      //Grafica si cambia el a;o de registro
    
        fetch(`/home/sisga-admin/finca/${valorIds}/indicadores-reproductivos/${years}`)

            .then(response => response.json())
            .then(data => {
              
                for (var i = 0; i < data.length; i++) {
                  //dataValue.push(data[i].total_cant_leche);
                  nombreGraf = 'Registros en el Año '+year;
                }
                  
                // Suponiendo que tus datos tienen 'labels' y 'values'
                var labels    = labelsValor; 
                var values    = data;
              
            
                if (myCharta) {
                    myCharta.destroy(); // Elimina la gráfica anterior si existe
                } 

               myCharta = new Chart(ptx, {
                  type: 'pie',
                  data: {
                    labels: labels,//['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
                    datasets: [{
                      label: nombreGraf,//'',
                      data: values,//[12, 19, 3, 5, 2, 3],
                      borderWidth: 1,
                      backgroundColor: [
                        'rgba(87, 17, 53, 0.48)',
                        'rgba(41, 39, 245, 0.38)',
                        'rgba(248, 73, 4, 0.38)',
                        'rgba(189, 4, 13, 0.38)',
                        'rgba(114, 4, 189, 0.38)',
                      ],
                    }]
                  },
                  options: {
                    indexAxis: 'y', // Esta línea hace que las barras sean horizontales
                    responsive: true,
                    
                  }
                });

            })
            .catch(error => console.error('Error:', error));
  }
  });

</script>

<!--Indicadores Reproductivos -->
<script>
  
  //const ctx = document.getElementById('pieChart').getContext('2d');
  const years = $('#anhoindicadores').val();

  //let myChart = null;
  var valorIds = @json($finca->id_finca); 

  var dataValor     = [];
  var labelsValor   = [];
  var nombreGraf = "";
  

  labelsValor  = ['% Preñeces','% Servicios Eficientes', '% Partos',' % Perdidas Prenatales','% Abortos'];
  if (years) {
      //Grafica si cambia el a;o de registro
    
        fetch(`/home/sisga-admin/finca/${valorIds}/indicadores-reproductivos/${years}`)

            .then(response => response.json())
            .then(data => {
              
                for (var i = 0; i < data.length; i++) {
                  //dataValue.push(data[i].total_cant_leche);
                  nombreGraf = 'Registros en el Año '+years;
                }
                  
                // Suponiendo que tus datos tienen 'labels' y 'values'
                var labels    = labelsValor; 
                var valor    = data;
              
            
                if (myCharta) {
                    myCharta.destroy(); // Elimina la gráfica anterior si existe
                } 

               myCharta = new Chart(ptx, {
                  type: 'pie',
                  data: {
                    labels: labels,//['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
                    datasets: [{
                      label: nombreGraf,//'',
                      data: valor,//[12, 19, 3, 5, 2, 3],
                      borderWidth: 1,
                      backgroundColor: [
                        'rgba(87, 17, 53, 0.48)',
                        'rgba(41, 39, 245, 0.38)',
                        'rgba(248, 73, 4, 0.38)',
                        'rgba(189, 4, 13, 0.38)',
                        'rgba(114, 4, 189, 0.38)',
                      ],
                    }]
                  },
                  options: {
                    indexAxis: 'y', // Esta línea hace que las barras sean horizontales
                    responsive: true,
                    
                  }
                });

            })
            .catch(error => console.error('Error:', error));
  } 
</script>

<!--Grafica Comportamiento Anual de Nacimientos -->
<script>
  $(function () {
      'use strict'
      var ticksStyle = {
        fontColor: '#495057',
        fontStyle: 'bold'
      }    

      //|---------------------
      //|-----Line Chart------

      var years =<?php echo json_encode($anhos); ?>;
      var cant =<?php echo json_encode($cantReg); ?>;
      var cantpre = <?php echo json_encode($cantRegPre); ?>;

      var $visitorsChart = $('#visitors-chart')
      var visitorsChart  = new Chart($visitorsChart, {
      
      data   : {
        labels  : years,//['18th', '20th', '22nd', '24th', '26th', '28th', '30th'],
        datasets: [{
          type                : 'line',
          data                :  cant,//,[100, 120, 170, 167, 180, 177, 160],
          backgroundColor     : 'transparent',
          borderColor         : '#007bff',
          pointBorderColor    : '#007bff',
          pointBackgroundColor: '#007bff',
          fill                : false
          // pointHoverBackgroundColor: '#007bff',
          // pointHoverBorderColor    : '#007bff'
        },
        {
          type                : 'line',
          data                :  cantpre,//,[100, 120, 170, 167, 180, 177, 160],
          backgroundColor     : 'transparent',
          borderColor         : '#0D7804',
          pointBorderColor    : '#0D7804',
          pointBackgroundColor: '#0D7804',
          fill                : false
          // pointHoverBackgroundColor: '#007bff',
          // pointHoverBorderColor    : '#007bff'
        }

        
        ]},

      options: {
        maintainAspectRatio: false,
        tooltips           : {
          mode     : mode,
          intersect: intersect
        },
        hover              : {
          mode     : mode,
          intersect: intersect
        },
        legend             : {
          display: false
        },
        scales             : {
          yAxes: [{
            // display: false,
            gridLines: {
              display      : true,
              lineWidth    : '4px',
              color        : 'rgba(0, 0, 0, .2)',
              zeroLineColor: 'transparent'
            },
            ticks    : $.extend({
              beginAtZero : true,
              suggestedMax: 200
            }, ticksStyle)
          }],
          
          xAxes: [{
            display  : true,
            gridLines: {
              display: false
            },
            ticks    : ticksStyle
          }]
          
        }
      }
    })  
      
      
  })
</script>


<!--Grafica Gestion Reproductiva por año -->
<script>
  const ctx = document.getElementById('gestionReproductiva').getContext('2d');
  let myChart = null;
  
  document.getElementById('anhogr').addEventListener('change', function() {

    var valorId = @json($finca->id_finca); 

    var dataValue     = [];
    var labelsValue   = [];
    var nombreGrafica = "";

    const year = this.value;

    labelsValue  = ['Preñeces','Partos','Gestión NC','Abortos'];

  
    if (year) {
      //Grafica si cambia el a;o de registro
    
        fetch(`/home/sisga-admin/finca/${valorId}/gestion-reproductiva/${year}`)

            .then(response => response.json())
            .then(datas => {
                console.log(datas);
                for (var i = 0; i < datas.length; i++) {
                  //dataValue.push(data[i].total_cant_leche);
                  nombreGrafica = 'Registros en el Año '+year;
                }
                  
                // Suponiendo que tus datos tienen 'labels' y 'values'
                var labels    = labelsValue; 
                var values    = datas;
              

               if (myChart) {
                    myChart.destroy(); // Elimina la gráfica anterior si existe
                } 
 
               myChart = new Chart(ctx, {
                  type: 'bar',
                  data: {
                    labels: labels,//['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
                    datasets: [{
                      label: nombreGrafica,//'',
                      data: values,//[12, 19, 3, 5, 2, 3],
                      borderWidth: 1,
                      backgroundColor: [
                        'rgba(87, 17, 53, 0.48)',
                        'rgba(41, 39, 245, 0.38)',
                        'rgba(248, 73, 4, 0.38)',
                        'rgba(189, 4, 13, 0.38)',
                        'rgba(114, 4, 189, 0.38)',
                      ],
                    }]
                  },
                  options: {
                    indexAxis: 'y', // Esta línea hace que las barras sean horizontales
                    responsive: true,
                    
                  }
                });

            })
            .catch(error => console.error('Error:', error));
    }
  });
</script>

<!--Grafica Gestion Reproductiva por año -->
<script>
  
  const year = $('#anhogr').val();

  //let myChart = null;
  var valorId = @json($finca->id_finca); 

  var dataValue     = [];
  var labelsValue   = [];
  var nombreGrafica = "";

  labelsValue  = ['Preñeces','Partos','Gestión NC','Abortos'];

  
  if (year) {
      //Grafica si cambia el a;o de registro
    
        fetch(`/home/sisga-admin/finca/${valorId}/gestion-reproductiva/${year}`)

            .then(response => response.json())
            .then(datas => {
              
          

                for (var i = 0; i < datas.length; i++) {
                  //dataValue.push(data[i].total_cant_leche);
                  nombreGrafica = 'Registros en el Año '+year;
                }
                  
                // Suponiendo que tus datos tienen 'labels' y 'values'
                var labels    = labelsValue; 
                var values    = datas;
                

               if (myChart) {
                    myChart.destroy(); // Elimina la gráfica anterior si existe
                } 
 
               myChart = new Chart(ctx, {
                  type: 'bar',
                  data: {
                    labels: labels,//['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
                    datasets: [{
                      label: nombreGrafica,//'',
                      data: values,//[12, 19, 3, 5, 2, 3],
                      borderWidth: 1,
                      backgroundColor: [
                        'rgba(30, 126, 3, 0.38)',
                        'rgba(30, 126, 3, 0.38)',
                        'rgba(30, 126, 3, 0.38)',
                        'rgba(30, 126, 3, 0.38)',
                      ]
                    }]
                  },
                  options: {
                    indexAxis: 'y', // Esta línea hace que las barras sean horizontales
                    responsive: true,
                    
                  }
                });

            })
            .catch(error => console.error('Error:', error));
  }
</script> 

<!--Comportamiento Anual de Nacimiento -->
<script>


  var nroservicio =<?php echo json_encode($ns); ?>;
  var nropre =<?php echo json_encode($np); ?>;
  var nropar =<?php echo json_encode($npa); ?>;
  var nroaborto =<?php echo json_encode($na); ?>;
  var nroparnc =<?php echo json_encode($npanc); ?>;
  var graficafecha= <?php echo json_encode($meses); ?>;

  var mode      = 'index'
  var intersect = true

  var $salesChart = $('#salesChart')
  var salesChart  = new Chart($salesChart, {
    type   : 'bar',
    data   : {
      labels  : graficafecha,//['JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'],
      datasets: [
        {
          backgroundColor: '#d7c3c3',
          borderColor    : '#3498db',
          data           : nroservicio//[18, 15, 23, 21, 17, 13, 10] //Nro. Servicios
        },
        {
          backgroundColor: '#97d6d6',
          borderColor    : '#f9e79f',
          data           : nropre//[18, 15, 23, 21, 17, 13, 10] //Nro. preñeces
        },
        {
          backgroundColor: '#d2cae2',
          borderColor    : '#2ecc71',
          data           : nropar//[8, 15, 23, 21, 17, 13, 10] //Nro. Partos
        },
        {
          backgroundColor: '#ecada6',
          borderColor    : '#ec7063',
          data           : nroaborto//[8, 15, 23, 21, 17, 13, 10] //Nro. Abortos
        },
        {
          backgroundColor: '#aab7b8',
          borderColor    : '#99a3a4',
          data           : nroparnc//[8, 15, 23, 21, 17, 13, 10] //Nro. partos N C
        }
      ]
    },
    options: {
      maintainAspectRatio: false,
      tooltips           : {
        mode     : mode,
        intersect: intersect
      },
      hover              : {
        mode     : mode,
        intersect: intersect
      },
      legend             : {
        display: false
      },
      scales             : {
        yAxes: [{
          // display: false,
          gridLines: {
            display      : true,
            lineWidth    : '4px',
            color        : 'rgba(0, 0, 0, .2)',
            zeroLineColor: 'transparent'
          },
          ticks    : $.extend({
            beginAtZero: true,

            // Include a dollar sign in the ticks
            callback: function (value, index, values) {
              if (value >= 100) {
                value /= 100
                value += ''
              }
              return '' + value
            }
          }, ticksStyle)
        }],
        xAxes: [{
          display  : true,
          gridLines: {
            display: false
          },
          ticks    : ticksStyle
        }]
      }
    }
  })

</script>


<!--Grafica Gestion Temporada-->
<script>
  const ttx = document.getElementById('myChartTemp').getContext('2d');
  let myChartt = null;
  
  document.getElementById('idtemporada').addEventListener('change', function() {

    var valorId = @json($finca->id_finca); 

    var dataValue     = [];
    var labelsValue   = [];
    var nombreGrafica = "";

    const idtempo = this.value;

    labelsValue  = ['SERVICIOS','PREÑECES','PARTOS','ABORTOS','GESTACIÓN NC'];

  
    if (idtempo) {
      //Grafica si cambia el a;o de registro
    
        fetch(`/home/sisga-admin/finca/${valorId}/data-temporada/${idtempo}`)

            .then(response => response.json())
            .then(dataTemp => {

                for (var i = 0; i < dataTemp.length - 1 ; i++) {
                  dataValue.push(dataTemp[i]);
                }
                
                /*Datos de las variables*/
                // Obtenemos las cantidades y Mostrar en el Titulo. 
                document.getElementById('hServ').innerText = dataTemp[0];
                document.getElementById('hPren').innerText = dataTemp[1];
                document.getElementById('hPart').innerText = dataTemp[2];
                document.getElementById('hAbor').innerText = dataTemp[3];
                document.getElementById('hGNC').innerText  = dataTemp[4]; 

                var nombreGrafica = dataTemp[5];

                // Suponiendo que tus datos tienen 'labels' y 'values'
                var labels    = labelsValue; 
                var values    = dataValue;
              

               if (myChartt) {
                    myChartt.destroy(); // Elimina la gráfica anterior si existe
                } 
 
               myChartt = new Chart(ttx, {
                  type: 'bar',
                  data: {
                    labels: labels,//['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
                    datasets: [{
                      label: nombreGrafica,//'',
                      data: values,//[12, 19, 3, 5, 2, 3],
                      borderWidth: 1,
                      backgroundColor: [
                        'rgba(87, 17, 53, 0.48)',
                        'rgba(41, 39, 245, 0.38)',
                        'rgba(248, 73, 4, 0.38)',
                        'rgba(189, 4, 13, 0.38)',
                        'rgba(114, 4, 189, 0.38)',
                      ],
                    }]
                  },
                  options: {
                    indexAxis: 'y', // Esta línea hace que las barras sean horizontales
                    responsive: true,
                    
                  }
                });

            })
            .catch(error => console.error('Error:', error));

              

    }
  });
</script>

<!--Grafica Gestion Temporada-->
<script>
  
  const idtempo = $('#idtemporada').val();

  //let myChart = null;
  var valorId = @json($finca->id_finca); 

  var dataValue     = [];
  var labelsValue   = [];
  var nombreGrafica = "";

  labelsValue  = ['SERVICIOS','PREÑECES','PARTOS','ABORTOS','GESTACIÓN NC'];

  
  if (idtempo) {
      //Grafica si cambia el a;o de registro
    
        fetch(`/home/sisga-admin/finca/${valorId}/data-temporada/${idtempo}`)

            .then(response => response.json())
            .then(dataTemp => {
              
              
                for (var i = 0; i < dataTemp.length - 1; i++) {
                  dataValue.push(dataTemp[i]);
                  
                }

                /*Datos de las variables*/
                // Obtenemos las cantidades y Mostrar en el Titulo. 
                document.getElementById('hServ').innerText = dataTemp[0]; 
                document.getElementById('hPren').innerText = dataTemp[1];
                document.getElementById('hPart').innerText = dataTemp[2];
                document.getElementById('hAbor').innerText = dataTemp[3];
                document.getElementById('hGNC').innerText  = dataTemp[4]; 



                // Suponiendo que tus datos tienen 'labels' y 'values'
                var labels    = labelsValue; 
                var values    = dataValue;
        
                var nombreGrafica = dataTemp[5];

                if (myChartt) {
                    myChartt.destroy(); // Elimina la gráfica anterior si existe
                } 
 
               myChartt = new Chart(ttx, {
                  type: 'bar',
                  data: {
                    labels: labels,//['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
                    datasets: [{
                      label: nombreGrafica,//'',
                      data: values,//[12, 19, 3, 5, 2, 3],
                      borderWidth: 1,
                      backgroundColor: [
                        'rgba(87, 17, 53, 0.48)',
                        'rgba(41, 39, 245, 0.38)',
                        'rgba(248, 73, 4, 0.38)',
                        'rgba(189, 4, 13, 0.38)',
                        'rgba(114, 4, 189, 0.38)',
                      ]
                    }]
                  },
                  options: {
                    indexAxis: 'y', // Esta línea hace que las barras sean horizontales
                    responsive: true,
                    
                  }
                });

            })
            .catch(error => console.error('Error:', error));
  }
</script> 


<!-- Precent-->
<script>
  const idt = $('#idtemporada').val();

  //let myChart = null;
  var valorId = @json($finca->id_finca); 

  if (idt) {
      //Grafica si cambia el a;o de registro
    
        fetch(`/home/sisga-admin/finca/${valorId}/data-temporada-percent/${idt}`)

            .then(response => response.json())
            .then(dataTemp => {

              /*Datos de las variables*/
              // Obtenemos las cantidades y Mostrar en el Titulo. 
              document.getElementById('spanServ').innerText = dataTemp[0] + '%'; 
              document.getElementById('spanPren').innerText = dataTemp[1] + '%';
              document.getElementById('spanPart').innerText = dataTemp[2] + '%';
              document.getElementById('spanAbor').innerText = dataTemp[3] + '%';
              document.getElementById('spanGNC').innerText  = dataTemp[4] + '%'; 
            })
  }
</script>

<script>
  document.getElementById('idtemporada').addEventListener('change', function() {

      var valorId = @json($finca->id_finca); 
      const idt = this.value;

      if (idt) {
        //Grafica si cambia el a;o de registro
      
          fetch(`/home/sisga-admin/finca/${valorId}/data-temporada-percent/${idt}`)

            .then(response => response.json())
            .then(dataTemp => {

              /*Datos de las variables*/
              // Obtenemos las cantidades y Mostrar en el Titulo. 
              document.getElementById('spanServ').innerText = dataTemp[0] + '%'; 
              document.getElementById('spanPren').innerText = dataTemp[1] + '%';
              document.getElementById('spanPart').innerText = dataTemp[2] + '%';
              document.getElementById('spanAbor').innerText = dataTemp[3] + '%';
              document.getElementById('spanGNC').innerText  = dataTemp[4] + '%';  
            })    
      }
  });
</script>
<!-- -->


<!-- Grafica de Produccion  -->
<script>
  const ltx = document.getElementById('myChartProd').getContext('2d');
  let myChartP = null;
  
  document.getElementById('tiempoprod').addEventListener('change', function() {

    var valorId = @json($finca->id_finca); 

    var dataValueProd    = [];
    var labelsValueProd   = [];
    var nombreGraficaProd = "";

    const yearprod = this.value;

    dataValueProd    = [];
    labelsValueProd  = [];
   // data_lam     = [];
   // data_lpm     = [];
 
    if (yearprod) {
      //Grafica si cambia el a;o de registro
    
        fetch(`/home/sisga-admin/finca/${valorId}/leche-rebanho/${yearprod}`)

            .then(response => response.json())
            .then(data => {
          

                for (var i = 0; i < data.length; i++) {
                  dataValueProd.push(data[i].total_cant_leche);
                 // data_lam.push(data[i].total_cant_lam);
                 // data_lpm.push(data[i].total_cant_lpm);
                  labelsValueProd.push(data[i].nombre_mes);
                  nombreGraficaProd = 'Curva de Producción Año '+yearprod;
                }
                  
                // Suponiendo que tus datos tienen 'labels' y 'values'
                var labelsProd    = labelsValueProd; 
                var valuesProd    = dataValueProd;
                //  var valuesAm    = data_lam;
                //  var valuesPm    = data_lpm;

               if (myChartP) {
                    myChartP.destroy(); // Elimina la gráfica anterior si existe
                } 
 
                myChartP = new Chart(ltx, {
                  type: 'line',
                  data: {
                    labels: labelsProd,//['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
                    datasets: [{
                      label: 'Producción Total Mensual',
                      data: valuesProd,//[12, 19, 3, 5, 2, 3],
                      //borderWidth: 1
                      backgroundColor: [
                        'rgba(41, 39, 245, 0.38)',
                      ]
                    }]
                  }/*,
                  
                  options: {
                    scales: {
                      y: {
                        beginAtZero: true
                      }
                    }
                  }*/
                });

            })
            .catch(error => console.error('Error:', error));
    }
  });

</script>
 
<script>
  
  const yearprod = $('#tiempoprod').val();
  
  //let myChart = null;
  var valorId = @json($finca->id_finca); 

  var dataValueProd     = [];
  var labelsValueProd   = [];
  var nombreGraficaProd = "";


  dataValueProd    = [];
  labelsValueProd  = [];
 // data_lam     = [];
 // data_lpm     = [];
  
  if (yearprod) {
      //Grafica si cambia el a;o de registro
    
        fetch(`/home/sisga-admin/finca/${valorId}/leche-rebanho/${yearprod}`)

            .then(response => response.json())
            .then(data => {

                for (var i = 0; i < data.length; i++) {
                  dataValueProd.push(data[i].total_cant_leche);
                 // data_lam.push(data[i].total_cant_lam);
                 // data_lpm.push(data[i].total_cant_lpm);
                  labelsValueProd.push(data[i].nombre_mes);
                  nombreGrafica = 'Curva de Producción Año '+yearprod;
                }
                  
                // Suponiendo que tus datos tienen 'labels' y 'values'
                var labelsProd    = labelsValueProd; 
                var valuesProd    = dataValueProd;
              //  var valuesAm    = data_lam;
              //  var valuesPm    = data_lpm;

               if (myChartP) {
                    myChartP.destroy(); // Elimina la gráfica anterior si existe
                } 
 
               myChartP = new Chart(ltx, {
                  type: 'line',
                  data: {
                    labels: labelsProd,//['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
                    datasets: [{
                      label: 'Producción Total Mensual',
                      data: valuesProd,//[12, 19, 3, 5, 2, 3],
                      //borderWidth: 1
                      backgroundColor: [
                        'rgba(41, 39, 245, 0.38)',
                      ]

                    }]
                  }
                });

            })
            .catch(error => console.error('Error:', error));
  }
</script> 


@stop
