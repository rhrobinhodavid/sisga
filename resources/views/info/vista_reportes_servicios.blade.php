@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop

@section('content')
<div class="container">
    <div class="row">
      <div class="col-md-12 my-4">
        <div class="card">
          <form method="POST" action="{{ route('print_servicios', $finca->id_finca) }}" role="search" target="_blank" class="form-trans">    
          @csrf
          <div class="card-body">
            <div class="row">
              <div class="col"></div>
              <div class="col">

                 <fieldset class="block-fieldset mb-2">
                    <label class="form-check-label title-filed my-2">Reporte Tipo: </label>
                    <div class="form-check form-check-inline float-right my-2">
                        <input class="form-check-input" type="radio" name="tipe" id="tipo2" value="2" >
                        <label class="form-check-label title-filed" for="tipo2">Servicios</label>
                    </div>
                     <div class="form-check form-check-inline float-right my-2">
                        <input class="form-check-input" type="radio" name="tipe" id="tipo1" value="1" checked>
                        <label class="form-check-label title-filed" for="tipo1">Serie</label>
                    </div> 
                  </fieldset> 
                   <fieldset class="block-fieldset mb-2" id="fieldset_1">
                    <label class="form-check-label title-filed my-2">Mostrar: </label>
                    

                    <div class="form-check form-check-inline float-right my-2">
                        <input class="form-check-input" type="radio" name="mostrar" id="show4" value="1,2,3,4" >
                        <label class="form-check-label title-filed" for="show4">Diagnóstico</label>
                    </div>
                    <div class="form-check form-check-inline float-right my-2">
                        <input class="form-check-input" type="radio" name="mostrar" id="show3" value="1,2,3" >
                        <label class="form-check-label title-filed" for="show3">Repaso</label>
                    </div>
                    <div class="form-check form-check-inline float-right my-2">
                        <input class="form-check-input" type="radio" name="mostrar" id="show2" value="1,2" >
                        <label class="form-check-label title-filed" for="show2">2do Servicio</label>
                    </div>
                     <div class="form-check form-check-inline float-right my-2">
                        <input class="form-check-input" type="radio" name="mostrar" id="show1" value="1"checked>
                        <label class="form-check-label title-filed" for="show1">1er Servicio</label>
                    </div>

                  </fieldset>      

              </div>
            </div>

            <div class="row">
              <div class="col">

                <fieldset class="block-fieldset">
                  <div class="row">
                      <div class="col my-4">
                        <label class="col-form-label title-filed">Serie</label>
                          <input  class="form-control"  id="serie" type="text" name="serie" placeholder="Introduzca uno o varios números de series"value="{{ old('serie') }}" data-role="tagsinput">      
                      </div>

                    <div class="col my-4">
                      <label class="col-form-label title-filed">Operador</label>
                      <select class="form-select" id="operatorSelect01" name="operatorSelect">
                        <option selected value ="=">Igual</option>
                        <option value="<">Menor que</option>
                        <option value="<=">Menor o igual que</option>
                        <option value=">">Mayor que</option>
                        <option value=">=">Mayor o igual que</option>
                      </select>
                    </div> 

                    <div class="col my-4">
                      <label class="col-form-label title-filed">T. Servicio (Día)</label>
                        <input 
                          class="form-control" id="tserv" type="number" min = "0" max="10000" name="tserv"  
                          placeholder="0" value="">       
                    </div>

                    <div class="col-5 my-4" id="rangofecha"> <!--Rango Fecha de Registro -->
                      <label class="col-form-label title-filed">Fecha de Registro</label>
                      <div class="input-group">
                          <span class="input-group-text title-filed">Desde:</span>
                              <input type="date" id="fsdesde" name="fsdesde" class="form-control" min="1980-01-01" max="2031-12-31" aria-label="fsdesde" aria-describedby="basic-addon2" placeholder="Desde">   
                              <input type="date" id="fshasta" name="fshasta" class="form-control"  min="1980-01-01" max="2031-12-31" aria-label="fshasta" aria-describedby="basic-addon2" placeholder="Hasta">
                      </div>
                    </div>

                  </div> 
                  <!--<div class="row">
                    <div class="col mb-4">
                       <label class="col-form-label title-filed">Pajuela</label>
                          <select class="select2bs4 select2-hidden-accessible" multiple="" data-placeholder="Seleccione una o varias opciones"  style="width:100%;" data-select2-id="23" tabindex="-1" aria-hidden="true" name="paju[]" id="paju">
                         
                              @foreach($pajuelas as $item)
                                <option value="{{$item->nomb}}"> {{$item->serie}}
                                </option>
                              @endforeach
                          </select>    
                    </div>
                  </div> --> 
              </fieldset>
              </div>
            </div> 
          </div> <!--./card -->

          <div class="card-footer clearfix">
            <div class="row">
            
            <div class="col-4 border-right serie">
              <label class="form-check-label title-filed my-2">Ordenar por: </label>
              <div class="row">
                <div class="col">
                  <select class="form-select" aria-label="Default select example" name="orderbyserie">
                    <option value="ordenserie" selected>Serie</option>
                    <option value="sganims.codmadre">Código Madre</option>
                    <option value="sgtipologias.nomenclatura">Tipología</option>
                    <option value="sgservs.iers">Intervalo Entre Servicio (IES)</option>
                    <option value="tiempo_servicio">Tiempo de Servicio</option>
                  </select>
                </div> 
              <div class="col">
                 <select class="form-select" aria-label="Default select example" name="ordertypeserie">
                    <option value="ASC">Ascendente </option>
                    <option value="DESC">Descendente </option>
                </select>
              </div>
              </div>
            </div>

            <div class="col-4 border-right servicio">
              <label class="form-check-label title-filed my-2">Ordenar por: </label>
              <div class="row">
                <div class="col">
                  <select class="form-select" aria-label="Default select example" name="orderbyservicio">
                    <option value="ordenserie" selected>Serie</option>
                    <option value="fecha">Fecha Registro</option>
                    <option value="snro">N° Servicio</option>
                    <option value="nomi">Responsable | Inseminador</option>
                    <option value="peso">Peso</option>
                    <option value="toro">Toro</option>
                    <option value="paju">Pajuela</option>
                    <option value="cant_paju">Cantidad Pajuela</option>
                    <option value="iers">IES</option>
                    <option value="tiempo_servicio">Tiempo Servicio</option>
                  </select>
                </div> 
              <div class="col">
                 <select class="form-select" aria-label="Default select example" name="ordertypeservicio">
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

<!-- Bootstrap CSS-->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">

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

<!--<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">-->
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
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
  <!--Todo esto para el date picker-->
  
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 

  <!-- Select2 -->
<link rel="stylesheet" href="/select2/css/select2.min.css">
<link rel="stylesheet" href="/select2-bootstrap4-theme/select2-bootstrap4.min.css">

  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.bundle.js" integrity="sha512-zO8oeHCxetPn1Hd9PdDleg5Tw1bAaP0YmNvPY8CwcRyUk7d7/+nyElmFrB6f7vg4f7Fv4sui1mcep8RIEShczg==" crossorigin="anonymous"></script>

  <script type="text/javascript">
    $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
       $(".alert-dismissible").alert('close');
	   });
  </script>
    
	{!! Html::script('js/jquery-3.5.1.min.js')!!}
  {!! Html::script('js/metodos.js')!!}
  {!! Html::script('js/bootstrap-tagsinput.min.js')!!}
  {!! Html::script('select2/js/select2.full.min.js')!!} 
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

@if(session('msj')=='rangofecha')
<script>
  Swal.fire({
    title: '¡Campos Fecha de Registro Vacíos!',
    text:  '¡Por favor! Indique al menos un rango de fecha para la búsqueda',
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
