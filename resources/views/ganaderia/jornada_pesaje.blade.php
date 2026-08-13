@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop

@section('content')
<div class="container">

<div class="row">  
  <div class="col">
      <div class="card my-4">
            <div class="card-header">
              <h3 class="card-title">Pesaje General de Animales</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <!-- Buscador --> 
              <div class="row">
                 <div class="col">
                  <form method="GET" action="{{ route('jornada.pesaje', $finca->id_finca) }}" role="search"  class="form-trans"> 
                      <fieldset class="block-fieldset">
                      <div class="row">

                        <div class="col mb-2">
                          <label class="col-form-label title-filed">Serie</label>
                            <input class="form-control" id="buscaserie" type="text" name="serie" placeholder="Serie" value="{{ old('serie') }}" data-role="tagsinput"> 
                        </div>

                        <div class="col mb-2">
                          <label class="col-form-label title-filed">Chip N°</label>
                            <input type="text" name="chiptid" id="chiptid" class="form-control float-right" placeholder="Buscar N° de Chip" data-role="tagsinput">
                        </div>

                        <div class="col mb-2">
                          <label class="col-form-label title-filed">Código Madre</label>
                            <input class="form-control" id="codmadre" type="text" name="codmadre" placeholder="Código Madre" value="{{ old('serie') }}">       
                        </div>    

                        <div class="col mb-2">
                          <label class="col-form-label title-filed">Lote</label>
                          <select class="form-select width-field" name="lote" aria-label="select example">
                            <option value="" selected>Seleccione una Opción</option>
                            @foreach($lote as $item)
                              <option value="{{$item->nombre_lote}}">{{$item->nombre_lote}}</option>
                            @endforeach
                          </select>    
                        </div> 

                        <div class="col mb-2">
                          <div class="form-group">
                              <button type="submit" class="btn alert-success float-left btn-ver">
                              <i class="fas fa-search"></i></button>
                          </div>
                        </div> 

                     </div>
                      </fieldset>
                  </form> <!-- Fin de Form para busqueda  -->   
                 </div>
              </div>
              <!--End Buscador -->
              <form method="POST" action="{{ route('save_pesaje', $finca->id_finca) }}" role="search"  class="form-trans"> 
              @csrf
                
                <!--Tabla y Form -->
                <div class="row">
                <div class="col my-2">
                  <fieldset class="block-fieldset">
                    <div class="row">
                      <div class="col my-4">
                        <div class="card-body table-responsive p-0" style="height: 300px;">
                          <table class="table table-head-fixed text-nowrap">
                            <thead class="title-table">
                              <tr>
                                <th style="width: 5%;text-align: center;">
                                    <div class="form-check">        
                                      <input 
                                        class="form-check-input" 
                                        type="checkbox" 
                                        id="idselectall"
                                        title="Seleccionar Todos"
                                        name="idselectall">
                                    </div>
                                </th>
                                <th scope="col" style="width: 8%; text-align: center;">Serie</th>
                                <th scope="col" style="width: 8%; text-align: center;">Chip N°</th>
                                <th scope="col" style="text-align: center;">Sexo</th>
                                <th scope="col" style="text-align: center;">Edad (A-M)</th>
                                <th scope="col" style="text-align: center;">Cod. Madre</th>
                                <th scope="col" style="text-align: center;">Tipología</th>
                                <th scope="col" style="text-align: center;">Peso Actual (Kg)</th>
                                <th scope="col" style="text-align: center;">Lote</th>
                                <th scope="col" style="text-align: center;">Peso (Kg)</th>
                                
                              </tr>
                            </thead>
                            <tbody>
                                @foreach($series as $item)
                                <tr style="text-align: center; ">
                                  <td style="width: 8%;text-align: center;">
                                    <div class="form-check">        
                                          <input 
                                          class="form-check-input idserie" 
                                          type="checkbox" 
                                          value="{{ $item->id}}" id="{{$item->id}}"
                                          name="id[]" onclick="inputnumber({{$item->id}})">
                                    </div>  
                                  </td>
                                  <td>{{$item->serie}}</td>
                                  <td>{{$item->chipt_id}}</td>
                                  <td>
                                    @if(is_null($item->sexo))

                                    @elseif($item->sexo==0)
                                    H
                                    @elseif($item->sexo==1)
                                    M
                                    @endif
                                  </td>
                                  <td>{{$item->edad}}</td>
                                  <td>{{$item->codmadre}}</td>
                                  <td>{{$item->tipo}}</td>
                                  <td>{{$item->pesoactual}}</td>
                                  <td>{{$item->nombrelote}}</td>
                                  <td>
                                    <div class="form-input">        
                                          <input 
                                          class="form-control"  
                                              id="pesodestete_{{$item->id}}" 
                                              type="number" 
                                              name="pesodestete[{{$item->id}}]" 
                                              min="0" 
                                              pattern="^[0-9]+" 
                                              placeholder="Ingrese Peso" 
                                              style="width:70%; margin-right:auto; margin-left:auto;" onclick="checkbox({{$item->id}})">
                                    </div>  
                                  </td>
                                </tr>
                              @endforeach
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </fieldset>
                </div>
                </div>
                <!--Tabla y Form -->
            </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
                <div class="row">
                  <div class="col-3">
                    <label class="title-filed">Fecha de Pesaje</label>
                    <div class="input-group mb-3">
                        <input type="date" id="freg" name="freg" class="form-control" min="1980-01-01" max="{{$fechaHoy}}"
                          aria-label="freg" aria-describedby="basic-addon2">  
                    </div>    
                  </div>
                  <div class="col my-4">
                    <button type="submit" class="btn alert-success aling-boton">
                      <i class="fas fa-save"></i> Registar</button>
                      <a href="{{ route('admin',$finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
                  </div>
                </div>
              </div>
            </form>
      </div> <!--Col2 -->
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />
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
    $(".alert-dismissible").fadeTo(500, 500).slideUp(500, function(){
       $(".alert-dismissible").alert('close');
	   });
  </script>
      
	{!! Html::script('js/jquery-3.5.1.min.js')!!}
  {!! Html::script('js/bootstrap-tagsinput.min.js')!!}
  {!! Html::script('js/dropdown.js')!!} 
  {!! Html::script('js/sweetalert2.js')!!}  
  {!! Html::script('js/metodos.js')!!}
  <!-- Page script -->

@if (session('mensaje')=='search')
  <script>
    Swal.fire({
      text:'Está intentando buscar una serie por dos identificadores únicos, se sugiere utilizar un sólo campo para la búsqueda',
      icon: 'info',
      title:'¡Busqueda equivocada!'
    })
  </script>
@endif  

@if(session('msj')=='ok')
   <script>
    Swal.fire({
      text:'Registros de pesos realizados satisfactoriamente',
      icon: 'success',
      title:'¡Registro de Peso!'
    })
  </script>
@endif

@if(Session::has('alert'))  
  <script>
     // Obtenemos los parametros de la salida vienen del controlador
    var serie = '{{ Session::get('alert') }}';
    Swal.fire({
      text:'El peso para la serie '+serie+' está en 0 o vacío',
      icon: 'warning',
      title:'¡Atención! Algo no ha salido bien para la serie '+serie+'',
      allowOutsideClick: false 
    })
  </script>
@endif

@error('id')
  <script>
      Swal.fire({
      text:'Debe seleccionar al menos un número de serie.',
      icon: 'warning',
      title:'¡Atención!'
    })
  </script>
@enderror

@error('freg')
  <script>
      Swal.fire({
      text:'Debe seleccionar una fecha de registro.',
      icon: 'warning',
      title:'¡Atención!'
    })
  </script>
@enderror

@error('lotedestino')
  <script>
      Swal.fire({
      text:'Debe seleccionar un lote de destino.',
      icon: 'warning',
      title:'¡Atención!'
    })
  </script>
@enderror    

<script>
    
    $('.form-trans').submit(function(e){
  
      var desde = new Date(document.getElementById('desde').value);    
      var hasta = new Date(document.getElementById('hasta').value);
      
      if (desde > hasta) {
        e.preventDefault();
        Swal.fire({
        text:'La Fecha "Hasta" no puede ser anterior a la fecha "Desde"',
        icon: 'error',
        title:'¡Rango de Fecha Novalido!'
        })
      }
    }); 
</script>

<script>
  $('#buscaserie').tagsinput({
    maxTags: 7
  });

  $('#chiptid').tagsinput({
    maxTags: 7
  });
</script>

@stop
