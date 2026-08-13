@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop

@section('content')

<div class="container">
  <div class="row">
    <div class="col my-3"> <!-- Col1 -->
      <label class="title-filed" style="text-align: center;" >Reporte Historial Secado</label>
      <div class="card">
          <form method="GET" action="{{ route('historialsecado.reporte', $finca->id_finca) }}" role="search" target="_blank" class="form-trans">    
          @csrf    
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col">
                <fieldset class="block-fieldset">
                  
                  <div class="row">
                    <div class="col my-2 mb-2">
                      <label class="title-filed" style="text-align: center;" >Serie</label>
                      <input  class="form-control"  id="serie" type="text" name="serie" placeholder="Introduzca uno o varios números de series"value="{{ old('serie') }}" data-role="tagsinput"> 
                    </div>
                    
                    <div class="col my-2 mb-2">
                      <label class="title-filed" style="text-align: center;" >Inicio de Ordeño</label>
                      <div class="input-group">
                        <span class="input-group-text title-filed">Desde</span>
                        <input type="date" id="fadesde" name="fadesde" class="form-control" min="1980-01-01" max="2031-12-31" aria-label="fadesde" aria-describedby="basic-addon2">

                        <input type="date" id="fahasta" name="fahasta" class="form-control" min="1980-01-01" max="2031-12-31" aria-label="fahasta" aria-describedby="basic-addon2">
                      </div>
                    </div>
                    <!--
                    <div class="col my-2 mb-2">
                      <label class="title-filed" style="text-align: center;" >Fecha de secado</label>
                      <div class="input-group">
                        <span class="input-group-text title-filed">Desde</span>
                        <input type="date" id="fsdodesde" name="fsdodesde" class="form-control" min="1980-01-01" max="2031-12-31" aria-label="fsdodesde" aria-describedby="basic-addon2">

                        <input type="date" id="fsdohasta" name="fsdohasta" class="form-control" min="1980-01-01" max="2031-12-31" aria-label="fsdohasta" aria-describedby="basic-addon2">
                      </div>
                    </div>
                    -->


                  </div>
                  
                </fieldset>
              </div>
            </div>
           
          </div>
          <!-- /.card-body -->
          <div class="card-footer clearfix">
            <div class="row">
            
            <div class="col-4 border-right">
                <label class="form-check-label title-filed my-2">Ordenar por: </label>
                <div class="row">
                  <div class="col">
                    <select class="form-select" aria-label="Default select example" name="orderby">
                      <option value="sghistsecados.serie" selected>Serie</option>
                      <option value="sghistsecados.inicio_lact">Inicio de Lactancia</option>
                      <option value="sghistsecados.fecha_secado">Fecha de Secado</option>
                      <option value="sghistsecados.la305">Lactancia Ajustada a 305 días</option>
                    </select>
                  </div> 
                <div class="col">
                   <select class="form-select" aria-label="Default select example" name="ordertype">
                      <option value="ASC">Ascendente </option>
                      <option value="DESC">Descendente </option>
                  </select>
                </div>
                </div>
                
            </div>
            <div class="col-4 border-right">
                <label class="form-check-label title-filed my-2">Formato tipo: </label>
                <div class="col">
                  
                  <input type="radio" aria-label="Radio button for following text input" name="formato"
                  id="formato1" value="html" checked>
                  <label class="checkbox-inline title-filed"  for="formato1">Html</label>

                  <input type="radio" aria-label="Radio button for following text input" name="formato"
                  id="formato2" value="Pdf">
                  <label class="checkbox-inline title-filed"  for="formato2">PDF</label>

                  <input type="radio" aria-label="Radio button for following text input" name="formato"
                  id="formato3" value="xls">
                  <label class="checkbox-inline title-filed"  for="formato3">Excel</label>

                </div>     
            </div>
            <div class="col my-4">
              <button type="submit" class="btn alert-success float-right btn-sm" title="Generar Reporte"><i class="far fa-sticky-note"></i></button>
               <a href="{{ route('admin',$finca->id_finca) }}" class="btn btn-warning aling-boton btn-sm float-right" title="Volver"> <i class="fas fa-arrow-left"></i></a>
            </div>
          </div>  
          </div>
        </form>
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

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />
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

  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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
  {!! Html::script('js/bootstrap-tagsinput.min.js')!!}
  {!! Html::script('daterangepicker/daterangepicker.js')!!}  
  {!! Html::script('js/sweetalert2.js')!!}  
  {!! Html::script('select2/js/select2.full.min.js')!!}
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
    $('#serie').tagsinput({
      maxTags: 7
    });
    
    $('.select2bs4').select2({
        theme: 'bootstrap4'
    });

</script>


@stop
