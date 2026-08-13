@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop


@section('content')
<div class="container">
    <div class="row">
      <div class="col-md-12 my-4">
        <label class="col-form-label title-filed">Reporte Indicadores Productivos</label>
        <div class="card">
          <form method="POST" action="{{ route('print.indicadores', $finca->id_finca) }}" role="search" target="_blank" class="form-trans">    
          @csrf
          <div class="card-body">
          
            <div class="row">
               <div class="col"></div>
              <div class="col my-2">
                  <fieldset class="block-fieldset mb-2">
                      <label class="form-check-label title-filed my-2">Filtar por: </label>
                      <div class="form-check form-check-inline float-right my-2">
                          <input class="form-check-input" type="radio" name="tipe" id="tipo3">
                          <label class="form-check-label title-filed" for="tipo3">Año Contable</label>
                      </div>
                      <div class="form-check form-check-inline float-right my-2">
                          <input class="form-check-input" type="radio" name="tipe" id="tipo2" checked>
                          <label class="form-check-label title-filed" for="tipo2">Año Calendario</label>
                      </div>
                  </fieldset>    
              </div>
            </div>
            <div class="row">  
              <div class="col">
                <fieldset class="block-fieldset my-2">
                  <div class="row">
                    
                    <div class="col-4 my-2" id="acalendario">
                        <label class="col-form-label title-filed">Año Calendario</label>
                        <input class="form-control date-picker" id="startDate" name="startDate" placeholder="Año Calendario"> 
                    </div>

                    <div class="col-3 my-2" id="acontable"> 
                      <label class="col-form-label title-filed">Año Contable</label>
                      <select class="form-select" aria-label="Default select example" name="years" id="aniocontable">
                       

                          @if($tempReprod->count()>0)
                            <option value="" selected>Seleccione una Opción</option>
                            @foreach($tempReprod as $item)
                              <option value="{{$item->fecini}}|{{$item->fecfin}}">[{{$item->yearini}} - {{$item->yearfin}}] </option>
                            @endforeach   
                          @else
                            <option value="" selected>Seleccione una Opción</option>
                          @endif  
                      </select>
                    </div>
                  </div>
                </fieldset>

              </div>
            </div> 
          </div> <!--./card -->

          <div class="card-footer clearfix">
            <div class="row">
            
            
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

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">

<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.css">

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

  
  
	{!! Html::script('js/jquery-3.5.1.min.js')!!}
  {!! Html::script('js/dropdown.js')!!}
  {!! Html::script('daterangepicker/daterangepicker.js')!!}  
  {!! Html::script('js/sweetalert2.js')!!}  
  <!-- Page script -->

  <script src="http://momentjs.com/downloads/moment.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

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
    $(function() {

        var defaults = {
            closeText: 'Cerrar',
            prevText: '<Ant',
            nextText: 'Sig>',
            currentText: 'Hoy',
            monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
            monthNamesShort: ['Ene','Feb','Mar','Abr', 'May','Jun','Jul','Ago','Sep', 'Oct','Nov','Dic'],
            dayNames: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
            dayNamesShort: ['Dom','Lun','Mar','Mié','Juv','Vie','Sáb'],
            dayNamesMin: ['Do','Lu','Ma','Mi','Ju','Vi','Sá'],
            weekHeader: 'Sm',
            dateFormat: 'dd/mm/yy', //'yy/mm/dd', 
            firstDay: 1,
            isRTL: false,
            showMonthAfterYear: false,
            yearSuffix: ''
        };
        $.datepicker.setDefaults(defaults);

        $('#startDate').datepicker( {
        changeMonth: false,
        changeYear: true,
        showButtonPanel: false,
        dateFormat: 'yy',
        onClose: function(dateText, inst) { 
            $(this).datepicker('setDate', new Date(inst.selectedYear, inst.selectedMonth, 1));
        }
        });
    });
</script>

<!--Se crea script para mostrar los tipos de filtros  -->

<script>
    if ($('#tipo2').prop('checked') ) {
        document.getElementById('acalendario').classList.remove('oculto');
        document.getElementById('acontable').classList.add('oculto');

        $('#startDate').val("");
        $('#aniocontable').val("");

        
          
    } 

    $('#tipo1').on('change', function() {
        if ($(this).is(':checked') ) {
            document.getElementById('acalendario').classList.add('oculto');
            document.getElementById('acontable').classList.add('oculto');
            
            
            $('#startDate').val("");
            $('#aniocontable').val("");

           

        } 
    });   

    $('#tipo2').on('change', function() {
        if ($(this).is(':checked') ) {
            document.getElementById('acalendario').classList.remove('oculto');
            document.getElementById('acontable').classList.add('oculto');
            
            $('#startDate').val("");
            $('#aniocontable').val("");

        } 
    });

    $('#tipo3').on('change', function() {
        if ($(this).is(':checked') ) {
            document.getElementById('acalendario').classList.add('oculto');
            document.getElementById('acontable').classList.remove('oculto');

            $('#startDate').val("");
            $('aniocontable').val("");
         
        } 
    });


    /*
    else if ($('#tipo2').on('change') ) {
        
        document.getElementById('acalendario').classList.remove('oculto');
        document.getElementById('acontable').classList.add('oculto');
        document.getElementById('rangofecha').classList.add('oculto');

    } else {

        document.getElementById('acalendario').classList.add('oculto');
        document.getElementById('acontable').classList.remove('oculto');
        document.getElementById('rangofecha').classList.add('oculto');
    }
  */  
</script>


  @if (session('msj')=='campo_null')
      <script>
        Swal.fire({
        text:'Seleccione un año para mostrar su reporte',
        icon: 'info',
        title:'Campo Año Contable o Productivo Vacío',
        allowOutsideClick: false
      }).then((result)=>{
        if (result.value){
          window.close();
        }
    })
      </script>
  @endif


@stop
