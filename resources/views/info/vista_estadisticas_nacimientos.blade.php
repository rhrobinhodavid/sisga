@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12 my-4"> <!-- Col1 -->
             <label class="form-check-label title-filed my-2">Reporte Estadística de Nacimiento</label>
            <div class="card">
                <!--Form para el reporte --> 
                <form method="POST" action="{{ route('print_estadisticas_nacimientos', $finca->id_finca) }}" role="search" target="_blank" class="form-trans">    
                @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col"></div>
                            <div class="col">
                                <fieldset class="block-fieldset mb-2">
                                    <label class="form-check-label title-filed my-2">Filtar por: </label>
                                    
                                    <div class="form-check form-check-inline float-right my-2">
                                        <input class="form-check-input" type="radio" name="tipe" id="tipo3">
                                        <label class="form-check-label title-filed" for="tipo3">Año Productivo</label>
                                    </div>
                                    <div class="form-check form-check-inline float-right my-2">
                                        <input class="form-check-input" type="radio" name="tipe" id="tipo2" checked>
                                        <label class="form-check-label title-filed" for="tipo2">Año Calendario</label>
                                    </div>
                                
                                </fieldset>
                                <fieldset class="block-fieldset mb-2">
                                    <label class="form-check-label title-filed my-2">Padres: </label>
                                    
                                    <div class="form-check form-check-inline float-right my-2">
                                        <input class="form-check-input" type="radio" name="codpadre" id="codpadre2" value="pajuela">
                                        <label class="form-check-label title-filed" for="codpadre2">Pajuela</label>
                                    </div>

                                    <div class="form-check form-check-inline float-right my-2">
                                        <input class="form-check-input" type="radio" name="codpadre" id="codpadre1"  checked value="todos">
                                        <label class="form-check-label title-filed" for="codpadre1">Todos</label>
                                    </div>

                                </fieldset>    
                            </div>
                        </div>
                        <fieldset class="block-fieldset">
                            <div class="row">
                            <label class="form-check-label title-filed my-2">Buscador: </label> 
                           
                            <div class="col-4 my-2" id="acalendario">
                                    <label class="col-form-label title-filed">Año Calendario</label>
                                   <!--
                                    <input class="form-control date-picker" id="startDate" name="startDate" placeholder="Año Calendario">-->

                                    <div class="input-group">
                                      <span class="input-group-text title-filed">Desde</span>
                                      <input type="text" aria-label="Desde" class="form-control date-picker" id="startDateDesde" name="startDateDesde" placeholder="Año Desde">
                                      <input type="text" aria-label="Hasta" class="form-control date-picker" id="startDateHasta" name="startDateHasta" placeholder="Año Hasta">
                                    </div>
                                  
                            </div>
                            <div class="col-4 my-2" id="acontable">
                                    <label class="col-form-label title-filed">Año Contable</label>
                                    <select class="form-select" aria-label="Default select example" name="years" id="years">
                                    <option value="" selected>Seleccione una Opción</option>
                                    @if($tempReprod->count()>0)
                                      @foreach($tempReprod as $item)
                                        <option value="{{$item->yearini}}-{{$item->yearfin}}">[{{$item->yearini}} - {{$item->yearfin}}]  </option>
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

                           <div class="col">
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

        $('#startDateDesde').datepicker( {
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

        $('#startDateHasta').datepicker( {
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
       // document.getElementById('arango').classList.add('oculto');

       // $('#startDate').val("");
        $('#years').val("");
        $('#startDateDesde').val("");
        $('#startDateHasta').val("");
    } 

    

    $('#tipo2').on('change', function() {
        if ($(this).is(':checked') ) {
            document.getElementById('acalendario').classList.remove('oculto');
            document.getElementById('acontable').classList.add('oculto');
         //   document.getElementById('arango').classList.add('oculto');
            
          //  $('#startDate').val("");
            $('#years').val("");

            $('#startDateDesde').val("");
            $('#startDateHasta').val("");

        } 
    });

    $('#tipo3').on('change', function() {
        if ($(this).is(':checked') ) {
            document.getElementById('acalendario').classList.add('oculto');
            document.getElementById('acontable').classList.remove('oculto');
         //   document.getElementById('arango').classList.add('oculto');
            
         //   $('#startDate').val("");
            $('#years').val("");

            $('#startDateDesde').val("");
            $('#startDateHasta').val("");   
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
