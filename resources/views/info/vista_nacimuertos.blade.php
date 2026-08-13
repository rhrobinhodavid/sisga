@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12 my-4"> <!-- Col1 -->
              <label class="form-check-label title-filed my-2">Reporte Nacimientos Muertos </label> 
            <div class="card">
                <!--Form para el reporte --> 
                <form method="POST" action="{{ route('print_nacimientosmuertos', $finca->id_finca) }}" role="search" target="_blank" class="form-trans">    
                @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col"></div>
                            <div class="col">
                                <fieldset class="block-fieldset mb-2">
                                      <label class="form-check-label title-filed my-2">Filtar por: </label>
                                    <div class="form-check form-check-inline float-right my-2">
                                        <input class="form-check-input" type="radio" name="tipe" id="tipo3">
                                        <label class="form-check-label title-filed" for="tipo3">Año Contable</label>
                                    </div>
                                    <div class="form-check form-check-inline float-right my-2">
                                        <input class="form-check-input" type="radio" name="tipe" id="tipo2" >
                                        <label class="form-check-label title-filed" for="tipo2">Año Calendario</label>
                                    </div>
                                     <div class="form-check form-check-inline float-right my-2">
                                        <input class="form-check-input" type="radio" name="tipe" id="tipo1" checked>
                                        <label class="form-check-label title-filed" for="tipo1">Fecha</label>
                                    </div> 
                                </fieldset>    
                            </div>
                        </div>
                        <fieldset class="block-fieldset">
                            <div class="row">
                            <label class="form-check-label title-filed my-2">Buscador: </label> 
                            <div class="col-4 my-2">
                              <label class="col-form-label title-filed">Serie</label>
                                <input  class="form-control"  id="serie" type="text" name="serie" placeholder="Introduzca uno o varios números de series"value="{{ old('serie') }}" data-role="tagsinput">       
                            </div>
                            <div class="col-5 my-2" id="rangofecha"> <!--Rango Fecha de Registro -->
                                    <label class="col-form-label title-filed">Fecha de Nacimiento</label>
                                    <div class="input-group">
                                        <span class="input-group-text title-filed">Desde:</span>
                                            <input type="date" id="fadesde" name="fadesde" class="form-control" min="1980-01-01" max="2031-12-31" aria-label="fadesde" aria-describedby="basic-addon2" placeholder="Desde">   
                                            <input type="date" id="fahasta" name="fahasta" class="form-control"  min="1980-01-01" max="2031-12-31" aria-label="fahasta" aria-describedby="basic-addon2" placeholder="Hasta">
                                    </div>
                            </div>
                            <div class="col-4 my-2" id="acalendario">
                                    <label class="col-form-label title-filed">Año Calendario</label>
                                    <input class="form-control date-picker" id="startDate" name="startDate" placeholder="Año Calendario"> 
                            </div>
                            <div class="col-4 my-2" id="acontable">
                                    <label class="col-form-label title-filed">Año Contable</label>
                                    <select class="form-select" aria-label="Default select example" name="years" id="aniocontable">
                                    <option value="" selected>Seleccione una Opción</option>
                                    @if($tempReprod->count()>0)
                                      @foreach($tempReprod as $item)
                                        <option value="{{$item->yearini}}-{{$item->yearfin}}">[{{$item->yearini}}-{{$item->yearfin}}]</option>
                                      @endforeach   
                                    @else
                                      @foreach($minFech as $key =>$value)
                                        
                                          <option value="{{\Carbon\Carbon::parse($value)->format('Y-m-d')}};">[{{$key}}]  </option>
                                        
                                      @endforeach   
                                    @endif  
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
                                        <option value="sgpartos.fecpar">Fecha de Parto</option>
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
                                <a href="{{ route('admin',$finca->id_finca) }}" class="btn btn-warning aling-boton btn-sm"title="Volver al Escritorio"><i class="fas far fa-arrow-left"></i> </a>
                                <button type="submit" class="btn alert-success float-right btn-sm" title="Visualizar Reporte"><i class="far fa-sticky-note"></i></button>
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

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.9.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
    <link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">  
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.css">
    <link rel="stylesheet" href="/css/admin_custom.css">

@stop

@section('js')

    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.js"></script> 
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- JavaScript Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>

    <script type="text/javascript">
        $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
            $(".alert-dismissible").alert('close');
        });
    </script>


    {!! Html::script('js/jquery-3.5.1.min.js')!!}
    {!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}
    {!! Html::script('js/bootstrap-tagsinput.min.js')!!}
    {!! Html::script('js/dropdown.js')!!}
    {!! Html::script('js/sweetalert2.js')!!}    

    <script src="http://momentjs.com/downloads/moment.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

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
    if ($('#tipo1').prop('checked') ) {
        document.getElementById('acalendario').classList.add('oculto');
        document.getElementById('acontable').classList.add('oculto');

        $('#startDate').val("");
        $('#aniocontable').val("");

        
          
    } 

    $('#tipo1').on('change', function() {
        if ($(this).is(':checked') ) {
            document.getElementById('acalendario').classList.add('oculto');
            document.getElementById('acontable').classList.add('oculto');
            document.getElementById('rangofecha').classList.remove('oculto');
            
            $('#startDate').val("");
            $('#aniocontable').val("");

            $('#fadesde').val("");
            $('#fahasta').val("");

        } 
    });   

    $('#tipo2').on('change', function() {
        if ($(this).is(':checked') ) {
            document.getElementById('acalendario').classList.remove('oculto');
            document.getElementById('acontable').classList.add('oculto');
            document.getElementById('rangofecha').classList.add('oculto');
            $('#startDate').val("");
            $('#aniocontable').val("");

            $('#fadesde').val("");
            $('#fahasta').val("");
        } 
    });

    $('#tipo3').on('change', function() {
        if ($(this).is(':checked') ) {
            document.getElementById('acalendario').classList.add('oculto');
            document.getElementById('acontable').classList.remove('oculto');
            document.getElementById('rangofecha').classList.add('oculto');

            $('#startDate').val("");
            $('aniocontable').val("");
            $('#fadesde').val("");
            $('#fahasta').val("");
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

@stop
