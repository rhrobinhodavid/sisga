@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop

@section('content')
<div class="container">
    <div class="row">
      <div class="col-md-12 my-4">
        <label class="form-check-label title-filed my-2">Reporte Gestacíón No Culminada</label>
        <div class="card">
          <form method="POST" action="{{ route('print_partosnc', $finca->id_finca) }}" role="search" target="_blank" class="form-trans">    
          @csrf
          <div class="card-body">
            <div class="row">
              <div class="col">
                 <fieldset class="block-fieldset my-2">
                   <div class="row">
                      <div class="col my-2 mb-2">
                        <label class="col-form-label title-filed">Serie</label>
                          <input  class="form-control"  id="serie" type="text" name="serie" placeholder="Introduzca uno o varios números de series"value="{{ old('serie') }}" data-role="tagsinput">       
                      </div>
                     <div class="col-2 my-2">
                      <label class="col-form-label title-filed">Razón</label>
                       <select class="form-select" aria-label="Default select example" name="razon">
                          <option value ="AB,NC,RE,OT"selected>Seleccione una opción</option>
                          <option value="AB">Aborto (AB)</option>
                          <option value="NC">G. No Culminada (NC)</option>
                          <option value="RE">Reabsorción Embrionaria (RE)</option>
                          <!--<option value="OT">Otros (OT)</option>-->
                        </select>
                     </div>
                     <div class="col my-2">
                        <label class="col-form-label title-filed">Fecha Registro Aborto | Gestación No Culminada</label>
                        <div class="input-group">
                          <span class="input-group-text title-filed">Desde</span>
                          <input type="date" id="fregdesde" name="fregdesde" class="form-control" min="1980-01-01" max="{{$fechaHoy}}" aria-label="fregistrodesde" aria-describedby="basic-addon2">
                          <input type="date" id="freghasta" name="freghasta" class="form-control" min="1980-01-01" max="{{$fechaHoy}}" aria-label="fregistrohasta" aria-describedby="basic-addon2">
                        </div>
                      </div> 
                    <!--
                    <div class="col my-2">
                      <label class="col-form-label title-filed">Fecha Aproximada Parto</label>
                      <div class="input-group">
                        <span class="input-group-text title-filed">Desde</span>
                        <input type="date" id="fapdesde" name="fapdesde" class="form-control" min="1980-01-01" max="{{$fechaHoy}}" aria-label="fapdesde" aria-describedby="basic-addon2">

                        <input type="date" id="fahasta" name="faphasta" class="form-control" min="1980-01-01" max="{{$fechaHoy}}" aria-label="fahasta" aria-describedby="basic-addon2">
                      </div>
                    </div>
                    -->  
                   </div>
                   <div class="row">
                      <div class="col my-2">
                        <label class="col-form-label title-filed">Fecha Registro Preñez</label>
                        <div class="input-group">
                          <span class="input-group-text title-filed">Desde</span>
                         <input type="date" id="fregistrodesde" name="fregistrodesde" class="form-control" min="1980-01-01" max="{{$fechaHoy}}" aria-label="fregistrodesde" aria-describedby="basic-addon2">

                          <input type="date" id="fregistrohasta" name="fregistrohasta" class="form-control" min="1980-01-01" max="{{$fechaHoy}}" aria-label="fregistrohasta" aria-describedby="basic-addon2">
                        </div>
                      </div>
                      <div class="col my-2">
                        <label class="col-form-label title-filed">Fecha Estimada Preñez</label>
                        <div class="input-group">
                          <span class="input-group-text title-filed">Desde</span>
                        <input type="date" id="fepdesde" name="fepdesde" class="form-control" min="1980-01-01" max="{{$fechaHoy}}" aria-label="fepdesde" aria-describedby="basic-addon2">

                          <input type="date" id="fephasta" name="fephasta" class="form-control" min="1980-01-01" max="{{$fechaHoy}}" aria-label="fephasta" aria-describedby="basic-addon2">
                        </div>
                      </div>
                   </div>
                 </fieldset>
              </div>
            </div>

            <!--
            <div class="row">
              <div class="col">

                <fieldset class="block-fieldset my-2">
                  <div class="row">
                    
                
                    <div class="col my-2">
                      <label class="col-form-label title-filed">Fecha. Registro Preñez NC</label>
                      <div class="input-group">
                        <span class="input-group-text title-filed">Desde</span>
                        <input type="date" id="fpncdesde" name="fpncdesde" class="form-control" min="1980-01-01" max="{{$fechaHoy}}" aria-label="fpncdesde" aria-describedby="basic-addon2">

                        <input type="date" id="fpnchasta" name="fpnchasta" class="form-control" min="1980-01-01" max="{{$fechaHoy}}" aria-label="fpnchasta" aria-describedby="basic-addon2">
                      </div>
                    </div>
                 
                  
                  
                     <div class="col my-2">
                      <label class="col-form-label title-filed">Fecha de Aborto</label>
                      <div class="input-group">
                        <span class="input-group-text title-filed">Desde</span>
                        <input type="date" id="fabortodesde" name="fabortodesde" class="form-control" min="1980-01-01" max="{{$fechaHoy}}" aria-label="fabortodesde" aria-describedby="basic-addon2">

                        <input type="date" id="fabortohasta" name="fabortohasta" class="form-control" min="1980-01-01" max="{{$fechaHoy}}" aria-label="fabortohasta" aria-describedby="basic-addon2">
                      </div>
                    </div>
                    

                  </div>
                </fieldset>

              </div>
            </div> 
            -->
            <!--
            <div class="row">
              <div class="col">
                 <fieldset class="block-fieldset my-2">
                   <div class="row">
                     <div class="col-3 my-2">
                       <label class="col-form-label title-filed">Tiempo de Preñez</label>
                       <input class="form-control" type="number" placeholder="0" name="tiempoprenez" id="tiempoprenez"aria-label="default input example" min="0" max="9">
                     </div>
                      <div class="col my-2">
                       <label class="col-form-label title-filed">Observación</label>
                       <input class="form-control" type="text" placeholder="Observación" name="obser"aria-label="default input example">
                     </div>
                   </div>
                 </fieldset>
              </div>
            </div>
            -->
          </div> <!--./card -->

          <div class="card-footer clearfix">
            <div class="row">
            
            <div class="col-4 border-right">
              <label class="form-check-label title-filed my-2">Ordenar por: </label>
              <div class="row">
                <div class="col">
                  <select class="form-select" aria-label="Default select example" name="orderby">
                    <option value="ordenserie" selected>Serie</option>
                    <option value="sganims.chipt_id">Chip N°</option>
                    <option value="sgprenhez_historicos.fepre">Fecha Estimada Preñez</option>
                    <option value="sgprenhez_historicos.razon">Tipo de Registro</option>
                    <option value="sgprenhez_historicos.fechculm">Fecha de Registro</option>
                    <option value="sgprenhez_historicos.fecap">Fecha Aproximada de Parto</option>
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
</script>


@stop
