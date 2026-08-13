@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
  <div class="row">
    <div class="col-3 my-2">
      {{-- Boton Regresar --}}
      <a href="{{route('admin',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left text-primary"></i></a>
    </div>
    <div class="col my-2">
      {{-- Boton Crear Modal --}}
      <button type="button" class="btn btn-primary float-right" data-bs-toggle="modal" data-bs-target="#addRegister">
       <i class="fas fa-plus"> </i>  Crear Registro
      </button>

    </div>
  </div>

  {{-- Tabla de registro--}}

  <div class="row">
    <div class="col-md-12"> <!-- Col1 -->
      <div class="card">
          <div class="card-header">
            <h3 class="card-title">Registros Publiométricos</h3>
          </div>
         
          <!-- /.card-header -->
          <div class="card-body table-responsive p-0" style="height: 300px;">
            <table class="table table-head-fixed text-nowrap">
                  <thead>
                    <tr>
                      <th style="text-align: center;">ID</th>
                      <th style="text-align: center;">Fecha</th>
                      <th style="text-align: center;">Cantidad (mm)</th>
                      <th style="text-align: center;">Temperatura (°C)</th>
                      <th style="text-align: center;">Observación</th>
                      <th style="text-align: center;">Creado Por</th>
                      <th style="text-align: center;">Acción</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($registroPubli as $item)
                     <tr>
                      <td style="text-align: center;">{{$item->id}}</td>
                      <td style="text-align: center;">{{$item->fecha}}</td>
                      <td style="text-align: center;">{{$item->cant_lluvia}}</td>
                      <td style="text-align: center;">{{$item->temperatura}}</td>
                      <td style="text-align: center;">{{$item->observacion}}</td>
                      <td style="text-align: center;">{{$item->sigla_user}} {{\Carbon\Carbon::parse($item->created_at)->diffForHumans()}}</td>
                      <td style="text-align: center;">
                        <button type="button" class="btn btn-primary btn-sm modaledit" data-bs-toggle="modal" data-bs-target="#editRegister" data-item-id = "{{$item->id}}" data-item-fecha = "{{$item->fecha}}" data-item-cant_lluvia = "{{$item->cant_lluvia}}" data-item-temperatura = "{{$item->temperatura}}" data-item-observacion = "{{$item->observacion}}"><i class="fas fa-edit"></i>
                        </button>

                        <form action="{{ route ('eliminar_publiometrico_register', [$finca->id_finca, $item->id]) }}" class="d-inline form-delete" method="POST">
                        @method('DELETE')
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">
                          <i class="fas fa-trash-alt"></i> 
                        </button>
                        </form>

                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
          </div>
          <!-- /.card-body -->
          <div class="card-footer clearfix">

          </div>
      </div>
    </div>
  </div>  

  <div class="row">
    <div class="col my-2">
      <fieldset class="block-fieldset">
        <div class="row">
          <div class="col my-2">
              <label> Registro Publiométrico</label>
          </div>
          <div class="col-3">
            <label>Año</label>
            <select class="form-select" aria-label="Default select example" name="yearpubli" id="yearpubli">
              
              <option selected>Seleccione una opción</option>
              
              @foreach($regPubliYear as $item)
              
                  <option value="{{$item->anho}}" selected>{{$item->anho}}</option>
                
              @endforeach
            </select>
          </div>
        </div>
        <div class="row">
          <div class="col">
            <div>
             <!-- <canvas id="myChart"></canvas> -->
             <canvas id="myChart" width="400" height="200"></canvas>
            </div>
          </div>
        </div>
      </fieldset>
    </div>
  </div>

</div>


<!-- Modal de Registro-->
<div class="modal fade" id="addRegister" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static" >
  <form action="{{ route('save_publiometrico_register', [$finca->id_finca]) }}" method="POST">
  @csrf
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Crear Registro</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col">
              <fieldset class="block-fieldset my-2">
                <div class="row">
                  <div class="col">
                    <label class="col-form-label title-filed">Fecha</label>
                    <input class="form-control" id="fecha" type="date" name="fecha" placeholder="Fecha" value="{{ old('fecha') }}"> 
                  </div>
                  <div class="col">
                    <label class="col-form-label title-filed">Temperatura °C</label>
                    <input class="form-control" id="temperatura" type="number" name="temperatura" placeholder="Temperatura" value="{{ old('temperatura') }}" step="any"> 
                  </div>
                  <div class="col">
                    <label class="col-form-label title-filed">Cantidad (mm)</label>
                    <input class="form-control" id="cant_lluvia" type="number" name="cant_lluvia" placeholder="Cantidad Lluvia" value="{{ old('cant_lluvia') }}" step="any"> 
                  </div>
                </div>
                <div class="row">
                  <div class="col mb-2">
                     <label class="col-form-label title-filed">Observación</label>
                    <input class="form-control" id="observacion" type="text" name="observacion" placeholder="Observacion" value="{{ old('observacion') }}"> 
                  </div>
                </div>
              </fieldset>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="fas fa-window-close"></i> Cerrar</button>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
        </div>
      </div>
    </div>
  </form>
</div>



<!-- Modal de Registro-->
<div class="modal fade" id="editRegister" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static" >
  <form action="{{ route('update_publiometrico_register', [$finca->id_finca]) }}" method="POST">
    @csrf
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Editar Registro</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col">
              <fieldset class="block-fieldset my-2">
                <div class="row">
                  <div class="col oculto">
                    <label class="col-form-label title-filed">ID</label>
                    <input class="form-control" id="idreg" type="text" name="idreg" placeholder="Fecha" value="{{ old('id') }}">
                  </div>

                  <div class="col">
                    <label class="col-form-label title-filed">Fecha</label>
                    <input class="form-control" id="fechaedit" type="date" name="fechaedit" placeholder="Fecha" value="{{ old('fecha') }}"> 
                  </div>
                  <div class="col">
                    <label class="col-form-label title-filed">Temperatura °C</label>
                    <input class="form-control" id="temperaturaedit" type="number" name="temperaturaedit" placeholder="temperatura" value="{{ old('temperatura') }}"> 
                  </div>
                  <div class="col">
                    <label class="col-form-label title-filed">Cantidad (mm)</label>
                    <input class="form-control" id="cant_lluviaedit" type="number" name="cant_lluviaedit" placeholder="Cantidad Lluvia" value="{{ old('cant_lluvia') }}" step="any"> 
                  </div>
                </div>
                <div class="row">
                  <div class="col mb-2">
                     <label class="col-form-label title-filed">Observación</label>
                    <input class="form-control" id="observacionedit" type="text" name="observacionedit" placeholder="observacion" value="{{ old('observacion') }}"> 
                  </div>
                </div>
              </fieldset>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="fas fa-window-close"></i> Cerrar</button>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
        </div>
      </div>
    </div>
  </form>
</div>




@stop

@section('css')
<!-- CSS only -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">


<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
<link rel="stylesheet" href="/css/bootstrap-tagsinput.css">
<link rel="stylesheet" href="/css/admin_custom.css">


@stop

@section('js')

    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
   
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.bundle.js" integrity="sha512-zO8oeHCxetPn1Hd9PdDleg5Tw1bAaP0YmNvPY8CwcRyUk7d7/+nyElmFrB6f7vg4f7Fv4sui1mcep8RIEShczg==" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>   

  {!! Html::script('js/jquery-3.5.1.min.js')!!}
  {!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}
  {!! Html::script('js/bootstrap-tagsinput.min.js')!!}
  {!! Html::script('js/metodos.js')!!} 
  {!! Html::script('js/dropdown.js')!!} 
  {!! Html::script('js/sweetalert2.js')!!} 
      
  @if(session('ok')=='registro')
    <script>
      Swal.fire({
      title: 'Registro Publiométrico',
      text:  'Creado Satisfactoriamente',
      icon:  'success',
      allowOutsideClick: false
    })
    </script>
  @endif

  @if(session('ok')=='update')
    <script>
      Swal.fire({
      title: 'Registro Publiométrico',
      text:  'Actualizado Satisfactoriamente',
      icon:  'success',
      allowOutsideClick: false
    })
    </script>
  @endif

  @if(session('error')=='update')
    <script>
      Swal.fire({
      title: 'Registro Publiométrico',
      text:  'Oops!, algo no ha salido bien, registro no pudo ser actualizado',
      icon:  'error',
      allowOutsideClick: false
    })
    </script>
  @endif

  @if(session('ok')=='delete')
    <script>
      Swal.fire({
      title: 'Registro Publiométrico',
      text:  'Eliminando Satisfactoriamente',
      icon:  'success',
      allowOutsideClick: false
    })
    </script>
  @endif
  @if(session('error')=='delete')
    <script>
      Swal.fire({
      title: 'Registro Publiométrico',
      text:  'Oops!, algo no ha salido bien, registro no pudo ser eliminando',
      icon:  'success',
      allowOutsideClick: false
    })
    </script>
  @endif


<script>
  //Agregamos los datos al modal
  $(document).on("click", ".modaledit" ,function () {
      //Variables desde el foreach

      var id          = $(this).attr('data-item-id');  
      var fecha       = $(this).attr('data-item-fecha');      
      var cant_lluvia = $(this).attr('data-item-cant_lluvia');
      var temperatura = $(this).attr('data-item-temperatura');
      var observacion = $(this).attr('data-item-observacion');
      
      $("#idreg").val(id);
      $("#fechaedit").val(fecha);
      $("#temperaturaedit").val(temperatura);
      $("#cant_lluviaedit").val(cant_lluvia);
      $("#observacionedit").val(observacion);
     
  }); 

</script>  

<script>
  $('.form-delete').submit(function(e){
      e.preventDefault();
      Swal.fire({
      title:'¿Está seguro que desea Eliminar el Registro?',
      text:"Este cambio es irreversible",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Eliminar',
      cancelButtonText: 'Cancelar'
    }).then((result)=>{
      if (result.value){
        this.submit();
      }
    })
  }); 
</script>

<script>

  const ctx = document.getElementById('myChart').getContext('2d');
  let myChart;
  var valorId = @json($finca->id_finca); 

  var dataValue     = [];
  var labelsValue   = [];
  var nombreGrafica = "";


   
  document.getElementById('yearpubli').addEventListener('change', function() {
        const nombresMeses = ['ENE','FEB','MAR','ABR','MAY','JUN','JUL','AGO','SEP','OCT','NOV','DIC'];
        const year = this.value;
        dataValue    = [];
        labelsValue  = [];
        
        if (year) {
            fetch(`/home/sisga-admin/finca/${valorId}/anho-publiometrico/${year}`)
                .then(response => response.json())
                .then(data => {
                  
                    for (var i = 0; i < data.length; i++) {
                      dataValue.push(data[i].total_lluvia);
                      labelsValue.push(nombresMeses[data[i].mes - 1]);
                      nombreGrafica = data[i].anho;
                    }
                      
                    // Suponiendo que tus datos tienen 'labels' y 'values'
                    var  labels   = labelsValue; 
                    var values    = dataValue; 

                    if (myChart) {
                        myChart.destroy(); // Elimina la gráfica anterior si existe
                    }

                    myChart = new Chart(ctx, {
                        type: 'line', // Tipo de gráfica
                        data: {
                            labels: labels,
                            datasets: [{
                                label: nombreGrafica,
                                data: values,
                                borderColor: 'rgb(75, 192, 192)',
                                tension: 0.1
                            }]
                        }
                    });
                })
                .catch(error => console.error('Error:', error));
        }
  });

</script>

<script>
  const year = $('#yearpubli').val();
    dataValue    = [];
    labelsValue  = [];
    var valorId = @json($finca->id_finca);  

    const nombresMeses = ['ENE','FEB','MAR','ABR','MAY','JUN','JUL','AGO','SEP','OCT','NOV','DIC'];

    if (year) {
            fetch(`/home/sisga-admin/finca/${valorId}/anho-publiometrico/${year}`)
                .then(response => response.json())
                .then(data => {
                  
                    
                    for (var i = 0; i < data.length; i++) {
                      dataValue.push(data[i].total_lluvia);
                      labelsValue.push(nombresMeses[data[i].mes - 1]);
                      // Convertimos los números a los nombres usando map             
                      nombreGrafica = data[i].anho;
                    }
  
                    // Suponiendo que tus datos tienen 'labels' y 'values'
                    var  labels   = labelsValue; 
                    var values    = dataValue; 

                    if (myChart) {
                        myChart.destroy(); // Elimina la gráfica anterior si existe
                    }

                    myChart = new Chart(ctx, {
                        type: 'line', // Tipo de gráfica
                        data: {
                            labels: labels,
                            datasets: [{
                                label: nombreGrafica,
                                data: values,
                                borderColor: 'rgb(75, 192, 192)',
                                tension: 0.1
                            }]
                        }
                    });
                })
                .catch(error => console.error('Error:', error));
    }
</script> 


    


@stop
