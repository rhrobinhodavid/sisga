@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop


@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12 my-4"> <!-- Col1 -->
              <label class="form-check-label title-filed my-2">Reporte Temporada de Monta </label>
            <div class="card">
                <!--Form para el reporte --> 
                <form method="POST" action="{{ route('print_temporada_reproductiva', $finca->id_finca) }}" role="search" target="_blank" class="form-trans">    
                @csrf
                    <div class="card-body">
                         <div class="row">
                            <div class="col"></div>
                            <div class="col">
                                <fieldset class="block-fieldset mb-2">
                                <label class="form-check-label title-filed my-2">Tipo de Reporte: </label>
                                  <div class="form-check form-check-inline float-right">
                                    <input  type="radio" aria-label="Radio button for following text input" name="tiporeporte" id="tiporeporte1" value="0" >
                                    <label class="checkbox-inline title-filed my-2"  for="campo1">Detallado</label>
                                  </div>
                                    
                                  <div class="form-check form-check-inline float-right">
                                    <input type="radio" aria-label="Radio button for following text input" name="tiporeporte" id="tiporeporte2" value="1" checked>
                
                                    <label class="checkbox-inline title-filed my-2"  for="campo2">Resumen</label>
                                  </div>
                                </fieldset>    
                            </div>
                        </div>
                        <fieldset class="block-fieldset">
                            <div class="row">
                            <div class="col-3 my-2"> <!--Rango Fecha de Registro -->
                              <label class="col-form-label title-filed">Campaña de Reproducción</label>
                                <select class="form-select" aria-label="Default select example" name="tempReprod">
                                <option value="" selected>Seleccione una Opción</option>
                                    @foreach($tempReprod as $item)
                                      <option value="{{$item->id}}">{{$item->nombre}}</option>
                                    @endforeach   
                                </select>
                            </div>
  
                            
                        
                            </div>
                        </fieldset>
                    </div>
                    <div class="card-footer clearfix">
                        <div class="row">
                            <div class="col-4 border-right">
                              <label class="form-check-label title-filed my-2">Ordenar por: </label>
                              <div class="row">
                                <div class="col">
                                  <select class="form-select" aria-label="Default select example" name="orderby">
                                    <option value="ordenserie" selected>Serie</option>
                                    <option value="sganims.chipt_id">Chip N°</option>
                                    <option value="sgmontas.fecreg">Fecha Entrada</option>
                                    <option value="tipoentrante">Tipología Entrada</option>
                                    <option value="sgmontas.fecfinrepaso">Fecha de Salida</option>
                                    <option value="tipologia_salida">Tipología Salida</option>
                                    <option value="tipoactual">Tipología Actual</option>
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

                            <div class="col border-right">
                                    <label class="form-check-label title-filed my-2">Tipo de Formato: </label>
                                    <div class="col">
                                        <input type="radio" aria-label="Radio button for following text input" name="formato" id="formato1" value="html" checked>
                                        <label class="checkbox-inline title-filed"  for="formato1">HTML</label>
                
                                        <input type="radio" aria-label="Radio button for following text input" name="formato" id="formato2" value="Pdf">
                                        <label class="checkbox-inline title-filed"  for="formato2">PDF</label>

                                        <input type="radio" aria-label="Radio button for following text input" name="formato" id="formato3" value="xls">
                                        <label class="checkbox-inline title-filed"  for="formato3">Excel</label>
                                    </div>     
                            </div>

                            <div class="col my-4">
                                <button type="submit" class="btn alert-success float-right btn-sm" title="Generar Reporte"><i class="far fa-sticky-note"></i></button>

                                <a href="{{ route('admin',$finca->id_finca) }}" class="btn btn-warning aling-boton btn-sm"title="Volver"><i class="fas far fa-arrow-left"></i> </a>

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

    @if (session('msj')=='temp')
      <script>
        Swal.fire({
        text:'Seleccione una temporada para mostrar su reporte',
        icon: 'info',
        title:'Campo de Temporada Vacío',
        allowOutsideClick: false
      }).then((result)=>{
        if (result.value){
          window.close();
        }
    })
      </script>
    @endif

    @if (session('sin')=='parametro')
      <script>
        Swal.fire({
        text:'Verifique las variables de control > Parametros de Ganadería o Reproducción',
        icon: 'info',
        title:'Finca no posee parámetros de Ganadería o Reproductivos configurados',
        allowOutsideClick: false
      }).then((result)=>{
        if (result.value){
          window.close();
        }
    })
      </script>
    @endif



@stop
