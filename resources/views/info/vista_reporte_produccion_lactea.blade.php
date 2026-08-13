@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop

@section('content')

<div class="container">
  <div class="row">
    <div class="col my-3"> <!-- Col1 -->
      <label class="col-form-label title-filed">Reporte Analítico de Producción</label>
      <div class="card">
          <form method="GET" action="{{ route('produccionleche.reporte', $finca->id_finca) }}" role="search" target="_blank" class="form-trans">    
          @csrf    
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col">
                <fieldset class="block-fieldset">
                  
                  <div class="row">
                    
                    <div class="col my-2 mb-2">
                      <label class="col-form-label title-filed">Serie</label>
                        <input  class="form-control"  id="serie" type="text" name="serie" placeholder="Introduzca uno o varios números de series"value="{{ old('serie') }}" data-role="tagsinput">      
                    </div>
                    <div class="col my-2 mb-2">
                      <label class="title-filed" style="text-align: center;" >Fecha Pesaje</label>
                      <div class="input-group">
                        <span class="input-group-text title-filed">Desde</span>
                        <input type="date" id="fadesde" name="fadesde" class="form-control" min="1980-01-01" max="2031-12-31" aria-label="fadesde" aria-describedby="basic-addon2">

                        <input type="date" id="fahasta" name="fahasta" class="form-control" min="1980-01-01" max="2031-12-31" aria-label="fahasta" aria-describedby="basic-addon2">
                      </div>
                    </div>
                    <div class="col my-2 mb-2">
                      <label class="col-form-label title-filed">Lote Producción</label>
                      <select class="form-select" aria-label="Default select example" name="loteprodu">
                        <option value ="" selected>Seleccione una opción</option>
                          @foreach($lotesOrdeno as $lte)
                            <option value="{{$lte->id_lote}}">{{$lte->nombre_lote}}</option>
                          @endforeach
                      </select>
                    </div>
                    <div class="col my-2 mb-2">
                      <label class="col-form-label title-filed">Potrero</label>
                      <select class="form-select" aria-label="Default select example" name="potrero">
                        <option value ="" selected>Seleccione una opción</option>
                          @foreach($potreros as $potrero)
                            <option value="{{$potrero->id}}">{{$potrero->nombre}}</option>
                          @endforeach
                      </select>
                    </div>
                    

                  </div>

                </fieldset>
              </div>
            </div>
            <div class="row">
              <div class="col my-2">
                <fieldset class="block-fieldset">
                  <div class="row">
                    <div class="col my-2 border-right">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="SOL" name = "tipo1" id="defaultCheck1">
                        <label class="form-check-label" for="defaultCheck1">
                          Día Soleado
                        </label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="LLU" name = "tipo2" id="defaultCheck2">
                        <label class="form-check-label" for="defaultCheck2">
                          Día Lluviso
                        </label>
                      </div>
                       <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="NUB"name = "tipo3"  id="defaultCheck3">
                        <label class="form-check-label" for="defaultCheck3">
                          Día Nublado
                        </label>
                      </div>
                    </div>
                    <div class="col my-4 border-right">
                        <label class="title-label">Humedad (%)</label>
                        <div class="input-group input-group-sm mb-3">
                          <input type="text" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="humedad" id="humedad">
                        </div>
                    </div>
                    <div class="col my-4">
                        <label class="title-label">Temperatura (°C)</label>
                        <div class="input-group input-group-sm mb-3">
                          <input type="number" min="0.00" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-sm" name="temperatura" id="temperatura">
                        </div>
                    </div>
                    <div class="col my-4 border-right">
                        <label class="title-label">Nutrición</label>
                          <select class="select2bs4 select2-hidden-accessible alimentogeneal" multiple="multiple" data-placeholder="Seleccione una opción" style="width: 100%;" data-select2-id="23" tabindex="-1" aria-hidden="true" name="alimentogeneal[]">
                            @foreach($concentrados as $group => $concentrado)
                              <optgroup label="{{$group}}">
                                @foreach($concentrado as $item)
                                  <option value="{{$item->nombre_producto}}">{{$item->nombre_producto}} ({{$item->stock}} {{$item->unidad}})</option>
                                @endforeach 
                              </optgroup> 
                            @endforeach
                        </select>
                      </div>


                  </div>
                </fieldset>
              </div>
            </div>
            <div class="row">
              <div class="col">
                <fieldset class="block-fieldset">
                  <div class="col my-2">
                    <div class="row">
                       <label class="col-form-label title-filed">Observación</label>
                          <input  class="form-control"  id="obser" type="text" name="obser" placeholder="Introduzca una observación"value="{{ old('obser') }}" >      
                    </div>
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
                      <option value="sglecas.fecha" selected>Fecha</option>
                      <option value="sglecas.lttotal">Producción Total</option>
                      <option value="sglecas.lt_am">Producción AM</option>
                      <option value="sglecas.lt_pm">Producción PM</option>
                      <option value="sglecas.difdia">Diferencia de Días</option>
                      <option value="sglecas.lactancia_acumulada">Lactancia Acumulada</option>
                      <option value="sglecas.dias_acumulado">Días Acumulados</option>
                      <option value="sglecas.lactancia_estimada">Lactancia Estimada</option>
                      <option value="sglecas.cant_pezones" >Cantidad de Pezones</option>
                      <option value="sglecas.dias_tipo" >Días Tipo</option>
                      <option value="sglecas.humedad" >Humedad</option>
                      <option value="sglecas.temperatura" >Temperatura</option>
                      <option value="sglecas.potrero_id" >Potrero</option>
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
