@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop

@section('content')
<div class="container">
  <div class="row">
    <div class="col my-3">
      <a href="{{route('admin',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left"></i></a>
    </div>
  </div>
  <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Casos Pendientes</h3>
            <div class="card-tools">
             
                <div class="card-tools search-table">
                  <div class="input-group input-group-sm">
                     <input type="text" name="busca_serie_chipt_id" id="busca_serie_chipt_id" class="form-control float-right mb-2" placeholder="Buscar...">  
                  </div>
                </div>
    
            </div>
          </div>
          <!-- /.card-header -->
        <div class="card-body table-responsive p-0" style="height:450px">
            <table class="table table-bordered table-hover" id="resultTable">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Fecha Registro</th>
                      <th>Serie | Caso</th>
                      <th style="text-align: center;">Acción</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($casosPendientes as $item)
                    <tr data-widget="expandable-table" aria-expanded="true">
                      <td>{{$item->id}}</td>
                      <td>
                        @if(!is_null($item->freg_tc))
                          {{\Carbon\Carbon::parse($item->freg_tc)->format('d-m-Y')}}
                        @endif
                      </td>
                      <td>{{$item->serie}}</td>
                      <td style="text-align: center;">

                        <form method="GET" action="{{route('casos',[$finca->id_finca])}}" role="search"  class="form-trans">
                        @csrf
                          <input type="text" id="buscaserie_{{$item->id_serie}}" name="serie" value="{{$item->serie}}" class="form-control oculto" placeholder="Serie...">
                          <button type="submit" class="btn alert-success"><i class="fas fa-eye"></i></button>
                        </form>

                      </td>
                    </tr>
                    <tr class="expandable-body">
                      <td colspan="4">
                        <p style="">
                          {{$item->caso}} {{$item->observacion}}  {{$item->diagnostico}}  {{$item->evaluacion}}
                        </p>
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

  <script type="text/javascript">
    $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
       $(".alert-dismissible").alert('close');
     });
  </script>
    
  {!! Html::script('js/jquery-3.5.1.min.js')!!}
  {!! Html::script('js/dropdown.js')!!}
  {!! Html::script('select2/js/select2.full.min.js')!!} 
  {!! Html::script('daterangepicker/daterangepicker.js')!!}  
  {!! Html::script('js/sweetalert2.js')!!}  
  <!-- Page script -->

<script>
    
    $('.form-trans').submit(function(e){
  
      var desde = new Date(document.getElementById('desde').value);    
      var hasta = new Date(document.getElementById('hasta').value);
      
      if (desde > hasta) {
        e.preventDefault();
        Swal.fire({
        text:'La Fecha "Hasta" no puede ser anterior a la fecha "Desde"',
        icon: 'error',
        title:'¡Rango de Fecha No valido!'
        })
      }
    }); 
</script>
<script>
  $(function () {
      //Initialize Select2 Elements
      $('.select2').select2()

      //Initialize Select2 Elements
      $('.select2bs4').select2({
        theme: 'bootstrap4'
      })
  });
</script>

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

@stop
