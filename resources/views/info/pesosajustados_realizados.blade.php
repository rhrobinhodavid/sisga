@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop

@section('content')

<div class="container">
    <div class="row">
      <div class="col-md-12 my-4">
        <label class="col-form-label title-filed">Reporte Analítico de Peso</label>
        <div class="card">
          <form method="GET" action="{{ route('pa.reporte', $finca->id_finca) }}" role="search" target="_blank" class="form-trans">    
          @csrf
          <div class="card-body">
            
            <div class="row">
              {{-- 
              <div class="col">
                  <fieldset class="block-fieldset">
                    <label class="form-check-label title-filed my-2 form-check-inline">Mostrar Peso Ajustado a</label>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="checkbox" id="inlineCheckbox1" name="paj205"value="205" title="Peso Ajustado a los 205 días (7 Meses)" checked disabled>
                      <label class="form-check-label" for="inlineCheckbox1">P. Aj 205</label>
                    </div>

                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="checkbox" id="inlineCheckbox2" name="paj365" value="365" title="Peso Ajustado a los 365 días (12 Meses)">
                      <label class="form-check-label" for="inlineCheckbox2">P. Aj 365</label>
                    </div>

                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="checkbox" id="inlineCheckbox3" name="paj540"value="540" title="Peso Ajustado a los 540 días (18 Meses)">
                      <label class="form-check-label" for="inlineCheckbox3">P. Aj 540</label>
                    </div>

                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="checkbox" id="inlineCheckbox4" name="paj730" value="730" title="Peso Ajustado a los 730 días (24 Meses)">
                      <label class="form-check-label" for="inlineCheckbox3">P. Aj 730 </label>
                    </div>
                  </fieldset>    
              </div>
              --}}
              <div class="col"></div>
              <div class="col">
                  <fieldset class="block-fieldset mb-2">
                        <label class="form-check-label title-filed my-2">Sexo </label>
                        
                        <div class="form-check form-check-inline float-right my-2">
                            <input class="form-check-input" type="radio" value ="1" name="sexo" id="sexo2" >
                            <label class="form-check-label title-filed"  for="sexo2">Macho</label>
                        </div>
                         <div class="form-check form-check-inline float-right my-2">
                            <input class="form-check-input" type="radio" value ="0" name="sexo" id="sexo1" checked>
                            <label class="form-check-label title-filed" for="sexo1">Hembra</label>
                        </div> 
                  </fieldset>    
                </div>
            </div>

            <div class="row">
              <div class="col">

                <fieldset class="block-fieldset my-2">
                  <div class="row">
                    <!-- Campos Filtros -->
                    <div class="col my-2 mb-2">
                       <label class="col-form-label title-filed">Serie</label>
                        <input  class="form-control"  id="serie" type="text" name="serie" placeholder="Introduzca uno o varios números de series"value="{{ old('serie') }}" data-role="tagsinput"> 
                    </div>
                    <div class="col my-2 mb-2">
                      <div class="form-group">
                          <label class="col-form-label title-filed">Tipología</label>
                          <select class="select2bs4 select2-hidden-accessible" multiple="" data-placeholder="Seleccione una o varias opciones" style="width: 100%;" data-select2-id="23" tabindex="-1" aria-hidden="true" name="tipo[]" id="tipo">
                            <option value=""></option>
                            {{--   
                            @foreach($tipologia as $item)
                              <option value="{{$item->id_tipologia}}"> {{$item->nombre_tipologia}}
                              </option>
                            @endforeach
                            --}}
                          </select>
                        </div>    
                    </div>

                    <div class="col my-2 mb-2">
                      <label class="title-filed">Fecha de Registro</label>
                      <div class="input-group">
                        <span class="input-group-text title-filed">Desde</span>
                        <input type="date" id="desde" name="desde" class="form-control" min="1980-01-01" max="2031-12-31" aria-label="desde" aria-describedby="basic-addon2">
                       
                        <input type="date" name="hasta" id="hasta" class="form-control" min="1980-01-01" max="2031-12-31" aria-label="hasta" aria-describedby="basic-addon2">  
                      </div>
                    </div>  


                  </div>
                </fieldset>

              </div>
            </div> 
          </div> <!--./card -->

          <div class="card-footer clearfix">
            <div class="row">
            
           <div class="col-4 border-right">
                <label class="form-check-label title-filed my-2">Ordenar por: </label>
                <div class="row">
                  <div class="col">
                    <select class="form-select" aria-label="Default select example" name="orderby">
                   
                    <option value="ordenserie" selected>Serie</option>
                    <option value="sgtipologias.nomenclatura">Tipología</option>
                    <option value="sganims.codmadre">Cód Madre</option>
                    <option value="sgajusts.fecha">Fecha Registro</option>
                    <option value="sgajusts.peso">Peso</option>
                    <option value="sgajusts.gdp">GDP</option>
                    <option value="sgajusts.difdia">Diferecia de Días</option>
                    <option value="sgajusts.pa1">Paj. 205</option>
                    <option value="sgajusts.pa2">Paj. 365</option>
                    <option value="sgajusts.pa3">Paj. 540</option>
                    <option value="sgajusts.pa4">Paj. 730</option>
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
  {!! Html::script('select2/js/select2.full.min.js')!!}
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
  @if (session('mensaje')=='info')
    <script>
      Swal.fire({
      text:'Seleccione un Parámetro para el Ajuste',
      icon: 'info',
      title:'¡Ajuste de Peso!'
    })
    </script>
  @endif

<script>
    $('#serie').tagsinput({
      maxTags: 7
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


@stop
