@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop

@section('content')
<div class="container">
  <div class="row">
    <div class="col-md-12 my-4">
      <label class="form-check-label title-filed my-2">Reporte Trabajo de Campo</label>
       <div class="card">
        <form method="GET" action="{{ route('print.tc', $finca->id_finca) }}" role="search" target="_blank" class="form-trans">    
        @csrf
          <div class="card-body">
            <div class="row">
                <div class="col"></div>
                <div class="col">
                    <fieldset class="block-fieldset mb-2">
                        <label class="form-check-label title-filed my-2">Tipo de Reporte: </label>
                        
                        <div class="form-check form-check-inline float-right my-2">
                            <input class="form-check-input" type="radio" value ="2" name="tipe" id="tipo2" >
                            <label class="form-check-label title-filed"  for="tipo2">Detallado</label>
                        </div>
                         <div class="form-check form-check-inline float-right my-2">
                            <input class="form-check-input" type="radio" value ="1" name="tipe" id="tipo1" checked>
                            <label class="form-check-label title-filed" for="tipo1">Resumen</label>
                        </div> 
                    </fieldset>    
                </div>
            </div>
            <div class="row">
              <div class="col">
                <fieldset class="block-fieldset my-2">
                  <div class="row">
                    <div class="col">
                      <label class="col-form-label title-filed">Trabajo de Campo</label>
                      <select class="form-select width-field" name="tc" aria-label="select example">
                        <option value="" selected>Seleccione una opción</option>
                          @foreach($trabajoCampo as $item)
                            <option value="{{$item->id}}"> {{$item->nombre}}
                            </option>
                          @endforeach()
                      </select>    
                    </div>
                    <div class="col">
                      <label class="col-form-label title-filed">Lote</label>
                      <select class="form-select width-field" name="tc_lote" aria-label="select example">
                        <option value="" selected>Seleccione una opción</option>
                          @foreach($lote as $item)
                            <option value="{{$item->nombre_lote}}"> {{$item->nombre_lote}}
                            </option>
                          @endforeach()
                      </select>    
                    </div>  
                    <div class="col">
                      <label class="col-form-label title-filed">Diagnóstico</label>
                        <select class="form-select" name="diagnostico" aria-label="select example" id="diagnosticomodal">
                            <option value="">Seleccione una opión</option>
                            @foreach($diagnostic as $value)
                              <option value="{{$value->nombre}}">{{$value->nombre}}</option>
                            @endforeach
                        </select> 
                    </div>
                    <div class="col">
                      <label class="col-form-label title-filed">¿Pasó?</label>
                        <select class="form-select" name="paso" aria-label="select example" id="paso">
                            <option value="">Seleccione una opión</option>
                            <option value="1">Si</option>
                            <option value="0">No</option>
                        </select> 
                    </div>         
                  </div>
                </fieldset>
                <div class="row">
                  <div class="col">
                    <fieldset class="block-fieldset">
                    <div class="row">
                      <div class="col">
                          <div class="form-group">
                                  <label class="col-form-label title-filed">Patología</label>
                                  <select class="select2bs4 select2-hidden-accessible" multiple="" data-placeholder="Seleccione una o varias opciones" style="width: 100%;" data-select2-id="23" tabindex="-1" aria-hidden="true" name="patologia[]">
                                      @foreach($patologias as $val)
                                          <option value="{{ $val->nomenclatura}}">{{ $val->patologia }}</option>
                                      @endforeach
                                  </select>
                          </div>  
                      </div>  
                    </div>
                    </fieldset>
                  </div>
                </div>

                <div class="row">
                  <div class="col">
                    <fieldset class="block-fieldset my-2">
                    <div class="row">
                      <div class="col mb-2">
                        <label class="col-form-label title-filed">Observación:</label>
                              <input class="form-control text-area" id="observa" type="text" name="observa"maxlength="150" value="">  
                      </div>
                    </div>
                    </fieldset>
                  </div>
                </div>
              </div>
            </div> 
          </div>
          <div class="card-footer clearfix">
            <div class="row">
            <div class="col-4 border-right">
              <label class="form-check-label title-filed my-2">Ordenar por: </label>
              <div class="row">
                <div class="col">
                  <select class="form-select" aria-label="Default select example" name="orderby">
                    <option value="detalle_trabajo_campos.serie" selected>Serie</option>
                    <option value="sganims.chipt_id">Chip</option>
                    <option value="detalle_trabajo_campos.sexo">Sexo</option>
                    <option value="sganims.codmadre">Código Madre</option>
                    <option value="sgtipologias.nomenclatura">Tipología</option>
                    <option value="detalle_trabajo_campos.diagnostico">Diagnóstico</option>
                    <option value="detalle_trabajo_campos.evaluacion">Patología</option>
                    <option value="sganims.nparto">N° de Partos</option>
                    <option value="sganims.fecup">Último Parto</option>
                    <option value="detalle_trabajo_campos.paso">¿Pasó?</option>
                    <option value="detalle_trabajo_campos.ltr">Lote Trabajado</option>
                    <option value="detalle_trabajo_campos.ldtr">Lote Destino</option>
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
                  
                   <input 
                  type="radio"  
                  aria-label="Radio button for following text input"
                  name="formato"
                  id="formato1" value="html" checked>
                  <label class="checkbox-inline title-filed"  for="formato1">Html</label>

                  <input 
                  type="radio"  
                  aria-label="Radio button for following text input"
                  name="formato"
                  id="formato2" value="Pdf">
                  <label class="checkbox-inline title-filed"  for="formato2">PDF</label>

                  <input 
                  type="radio" 
                  aria-label="Radio button for following text input"
                  name="formato"
                  id="formato3" value="xls">
                  <label class="checkbox-inline title-filed"  for="formato3">Excel</label>

                </div>     
            </div>
            <div class="col my-4">
              <button type="submit" class="btn alert-success float-right btn-sm" title="Generar Reporte"><i class="fas fa-print"></i></button>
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
  {!! Html::script('daterangepicker/daterangepicker.js')!!}  
  {!! Html::script('js/sweetalert2.js')!!}  
  {!! Html::script('js/bootstrap-tagsinput.min.js')!!}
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

@if(session('msj')=='campo_null')
<script>
  Swal.fire({
    title: '¡Campo Requerido!',
    text:  '¡Por favor! Seleccione un trabajo de campo para que sea emitido su reporte',
    icon:  'info',               
      }).then((result)=>{
        if (result.value){
          window.close();
        }
    })
</script>
@endif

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
