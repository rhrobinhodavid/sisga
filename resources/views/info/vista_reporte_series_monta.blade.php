@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop

@section('content')
<div class="container">
   <div class="row">
      <div class="col-md-12 my-4">
        <label class="col-form-label title-filed">Reporte de Selección Genética: Índice de Habilidad Materna</label>
        <div class="card">
          <form method="POST" action="{{ route('reporte_habilidad_materna', $finca->id_finca) }}" role="search" target="_blank" class="form-trans">    
          @csrf
          <div class="card-body">
             <div class="row">
                <div class="col">
                  <fieldset class="block-fieldset my-2">
                    <div class="row">
                        <div class="col my-4">
                           
                                <label class="col-form-label title-filed">Serie</label>
                                <input  class="form-control"  id="serie" type="text" name="serie" placeholder="Introduzca uno o varios números de series"value="{{ old('serie') }}" data-role="tagsinput">       
                            
                        </div>
                        <div class="col my-4">
                           
                                <label class="col-form-label title-filed">Tipología</label>
                                <select class="select2bs4 select2-hidden-accessible" multiple="" data-placeholder="Seleccione una o varias opciones" style="width: 100%;" data-select2-id="23" tabindex="-1" aria-hidden="true" name="tipo[]" id="tipo">
                                    @foreach($tipologia as $item)
                                    <option value="{{$item->nombre_tipologia}}"> {{$item->nombre_tipologia}}
                                    </option>
                                    @endforeach
                                </select>
                        
                        </div>
                        <div class="col my-4">
                            <label class="col-form-label title-filed" for="floatingSelect">Lote Estratégico</label>
                            <select class="form-select" id="floatingSelect" aria-label="Floating label select example" name="lote">
                              <option value = "" selected>Selección una Opción</option>
                                @foreach($loteEstrategico as $lote)
                                  <option value="{{$lote->nombre_lote}}"> {{$lote->nombre_lote}}
                                  </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                  </fieldset>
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
                        <option value="ordenserie" selected>Serie</option>
                        <option value="main.chipt_id">Nro. Chip</option>
                        <option value="main.codmadre">Cód Madre</option>
                        <option value="main.edadcal">Edad</option>
                        <option value="sgtipologias.nomenclatura">Tipología</option>
                        <option value="main.codpadre">Cód Toro</option>
                        <option value="main.pajuela">Pajuela</option>
                        <option value="main.pesodestete">Peso de Destete</option>
                        <option value="promDesteteCria" >Peso Prom Destete en Cría</option>
                        <option value="pesodestete_madre">Peso Destete Madre</option>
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
               <label class="checkbox-inline title-filed"  for="campo1">Formato tipo:</label>
                <div class="col">

                  <input type="radio" aria-label="Radio button for following text input" name="formato"
                  id="formato1" value="html" checked>
                  <label class="checkbox-inline title-filed"  for="formato1">HTML</label>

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

                  <a href="{{ route('admin',$finca->id_finca) }}" class="btn btn-warning aling-boton btn-sm" title="Volver"> <i class="fas fa-arrow-left"></i> </a>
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

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />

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
  
  <!-- Estilos para el select-->
  <link rel="stylesheet" href="/select2/css/select2.min.css">  
  <link rel="stylesheet" href="/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!--Todo esto para el date picker-->
  
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 

  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.bundle.js" integrity="sha512-zO8oeHCxetPn1Hd9PdDleg5Tw1bAaP0YmNvPY8CwcRyUk7d7/+nyElmFrB6f7vg4f7Fv4sui1mcep8RIEShczg==" crossorigin="anonymous"></script>

 
  
  {!! Html::script('js/jquery-3.5.1.min.js')!!}
  {!! Html::script('js/dropdown.js')!!}
  {!! Html::script('select2/js/select2.full.min.js')!!} 
  {!! Html::script('daterangepicker/daterangepicker.js')!!}  
  {!! Html::script('js/bootstrap-tagsinput.min.js')!!}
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
<script >
  $(document).ready(function(){
  $.fn.datepicker.defaults.language = 'es';
  //$('.datepicker').datepicker();
});
</script>

<script>
    $('#serie').tagsinput({
      maxTags: 7
    });
</script>


@stop
