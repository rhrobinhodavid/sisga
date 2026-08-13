@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop 

@section('content')

<div class="container">
    <div class="row">
      <div class="col-md-12 my-4">
        <label class="form-check-label title-filed my-2">Reporte Manejo de Vientre </label>
        <div class="card">
          <form method="POST" action="{{ route('print_mv', $finca->id_finca) }}" role="search" target="_blank" class="form-trans">    
          @csrf
          <div class="card-body">
            <div class="row">
              <div class="col">

                <fieldset class="block-fieldset my-2">
                  <div class="row">
                    <!-- Campos Resumen | Detalle -->

                    <div class="col my-2"></div>
                      <div class="col my-2">
                          
                          <fieldset class="block-fieldset mb-2">
                              <label class="form-check-label title-filed my-2">Tipo de Reporte: </label>
                              
                              <div class="form-check form-check-inline float-right my-2">
                                  <input class="form-check-input" type="radio" value ="2" name="tipe" id="tipe2" >
                                  <label class="form-check-label title-filed"  for="tipe2">Resumen</label>
                              </div>
                               <div class="form-check form-check-inline float-right my-2">
                                  <input class="form-check-input" type="radio" value ="1" name="tipe" id="tipe1" checked>
                                  <label class="form-check-label title-filed" for="tipe1">Detallado</label>
                              </div> 
                          </fieldset> 
                          <fieldset class="block-fieldset mb-2">
                              <label class="form-check-label title-filed my-2">Estatus: </label>
                              
                              <div class="form-check form-check-inline float-right my-2">
                                  <input class="form-check-input" type="radio" value ="0" name="status" id="status2" >
                                  <label class="form-check-label title-filed"  for="status2">Inactivo</label>
                              </div>
                               <div class="form-check form-check-inline float-right my-2">
                                  <input class="form-check-input" type="radio" value ="1" name="status" id="status1" checked>
                                  <label class="form-check-label title-filed" for="status1">Activo</label>
                              </div> 
                          </fieldset>       
                      </div>
                  </div>
                </fieldset>


              </div>
            </div>

            <div class="row">
              <div class="col">

                <fieldset class="block-fieldset my-2">
                  <div class="row">
                    <!-- Campos Filtros -->

                    <div class="col my-4">
                      <label class="col-form-label title-filed">Serie</label>
                        <input  class="form-control"  id="serie" type="text" name="serie" placeholder="Introduzca uno o varios números de series"value="{{ old('serie') }}" data-role="tagsinput">      
                    </div>

                    <div class="col my-4">
                      <label class="col-form-label title-filed">Tipología</label>
                      <select class="select2bs4 select2-hidden-accessible" multiple="" data-placeholder="Seleccione una o varias opciones"  style="width:100%;" data-select2-id="23" tabindex="-1" aria-hidden="true" name="tipo[]" id="tipo">
                      <!--<option value="" selected>Seleccione una opción</option>-->
                          @foreach($tipologia as $item)
                            <option value="{{$item->id_tipologia}}"> {{$item->nombre_tipologia}}
                            </option>
                          @endforeach
                      </select>    
                    </div> 
                   
                    <div class="col my-4">
                      <label class="col-form-label title-filed">Lote Estratégico</label>
                        <select class="form-select width-field " name="lote" aria-label="select example">
                          <option value="" selected>Lote estratégico</option>
                            @foreach($lotes as $lote)
                              <option value="{{$lote->nombre_lote}}"> {{$lote->nombre_lote}}
                              </option>
                            @endforeach()
                        </select>    
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-4 mb-4">
                      <label class="title-filed">Tiempo de Gestación</label>
                      <div class="input-group">
                        <span class="input-group-text title-filed">Desde</span>
                        <input class="form-control" id="tgdesde" type="number" name="tgdesde" min="0" max="9" step="any" placeholder="0" value="{{ old('tiempogesta') }}">

                        <input class="form-control" id="tghasta" type="number" name="tghasta" min="0" max="9" step="any" placeholder="0" value="{{ old('tiempogesta') }}"> 

                      </div>
                    </div>
                    <div class="col">
                      <fieldset class="block-fieldset my-2">
                        <div class="row">
                          <div class="col my-2">
                            <label class="col-form-label title-filed">Operador</label>
                            <select class="form-select" id="operatorSelect01" name="operatorSelect">
                              <option selected value ="=">Igual</option>
                              <option value="<">Menor que</option>
                              <option value="<=">Menor o igual que</option>
                              <option value=">">Mayor que</option>
                              <option value=">=">Mayor o igual que</option>
                            </select>
                          </div>  
                          <div class="col my-2">
                            <label class="title-filed">Nro. de Partos</label>
                            <input class="form-control" id="nroparto" type="number" name="nroparto" min="0" max="100" step="any" placeholder="0" value="{{ old('tiempogesta') }}"> 
                          </div>

                          <div class="col my-2">
                            <label class="title-filed">IDA</label>
                            <input class="form-control" id="ida" type="number" name="ida" min="0" step="any" placeholder="0" value="{{ old('tiempogesta') }}"> 
                          </div>
                        </div>
                      </fieldset>
                    </div>  
                </fieldset>
                      
                </div>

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
                  <option value="sganims.chipt_id">Chip N°</option>
                  <option value="sganims.tipo">Tipología</option>
                  <option value="sganims.fnac">Fecha Nacimiento Vientre</option>
                  <option value="sganims.edad">Edad</option>
                  <option value="sganims.nparto">Nro. Parto</option>
                  <option value="sganims.nombrelote">Nombre Lote</option>
                  <option value="sganims.fecup">Fecha Último Parto</option>
                  <option value="sganims.nservi">Nro. Servicio</option>
                  <option value="sganims.fecs">Último Servicio</option>
                  <option value="sganims.npartonc">Nro. Gestación No Culminadas</option>
                  <option value="sganims.nabortoreport">Nro. Aborto</option>
                  <option value="sganims.torotemp">Toro</option>
                  <option value="sganims.toropaj">Pajuela</option>
                  <option value="fecaproxparto">Fecha Aproximada Parto</option>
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
                  <!--
                  <input type="radio" aria-label="Radio button for following text input" name="formato"
                  id="formato3" value="xls">
                  <label class="checkbox-inline title-filed"  for="formato3">Excel</label>
                  -->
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
    $('#serie').tagsinput({
      maxTags: 7
    });
</script>


@stop
