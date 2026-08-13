@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop

@section('content')
<div class="container">
    <ul class="nav nav-tabs">
      <li class="nav-item min-cards">
        <a class="nav-link active title-table" aria-current="page" href="#">Campaña Destete
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="green" class="bi bi-check-all" viewBox="0 0 16 16">
        <path d="M8.97 4.97a.75.75 0 0 1 1.071 1.05l-3.992 4.99a.75.75 0 0 1-1.08.02L2.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093L8.95 4.992a.252.252 0 0 1 .02-.022zm-.92 5.14l.92.92a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 1 0-1.091-1.028L9.477 9.417l-.485-.486-.943 1.179z"/>
        </svg>
        </a>
      </li>
    </ul>
<!--  <form method="GET" action="#" role="search"  class="form-trans">    -->
<form method="GET" action="{{ route('jornada.destete', $finca->id_finca) }}" role="search"  class="form-trans"> 
  <div class="row my-2 mr-4 ml-4">
    <div class="col column-space">
      <div class="row">
        <div class="col">
            <label class="col-form-label title-filed">Serie</label>
              <input 
                class="form-control" 
                id="buscaserie" 
                type="text" 
                name="serie"  
                placeholder="Serie" 
                value="{{ old('serie') }}" data-role="tagsinput">       
        </div>
        <div class="col">
            <label class="col-form-label title-filed">chip N°</label>
              <input type="text" name="chiptid" id="chiptid" class="form-control float-right" placeholder="Buscar N° de Chip" data-role="tagsinput">
        </div>
      </div>
      <div class="row">  
        <div class="col">
          <label class="col-form-label title-filed">Código Madre</label>
            <input 
              class="form-control" 
              id="codmadre" 
              type="text" 
              name="codmadre"  
              placeholder="Código Madre" 
              value="{{ old('serie') }}">       
        </div>

        <div class="col">
          <label class="col-form-label title-filed">Lote Origen</label>
            <select class="form-select width-field" name="lote" aria-label="select example">
              <option value="" selected>Seleccione una Opción</option>
              @foreach($lote as $item)
                <option value="{{$item->nombre_lote}}">{{$item->nombre_lote}}</option>
              @endforeach
            </select>    
        </div>

        <div class="col">
          <label class="title-filed">Desde</label>
          <div class="input-group mb-3">
            <input 
                type="date"
                id="desde" 
                name="desde"
                class="form-control" 
                min="1980-01-01" 
                max="2031-12-31"
                aria-label="desde" aria-describedby="basic-addon2">
                <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar"></i></span>  
          </div>    
        </div>

        <div class="col">
          <label class="title-filed">Hasta</label>
          <div class="input-group mb-3">
            <input 
                type="date" 
                name="hasta"
                id="hasta"
                class="form-control" 
                min="1980-01-01" 
                max="2031-12-31"
                aria-label="hasta" aria-describedby="basic-addon2">
                <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar"></i></span> 
          </div>   
        </div>

        <div class="col">
          <div class="form-group">
              <button type="submit" class="btn alert-success float-left btn-ver">
              <i class="fas fa-search"></i></button>
          </div>
        </div>     
      </div>
  </div> <!--/.columm-space-->    
</div>
</form> <!-- Fin de Form para busqueda  --> 
<form method="POST" action="{{ route('save_destete', $finca->id_finca) }}" role="search"  class="form-trans"> 
 @csrf
  <div class="row mr-4 ml-4">
    @if(session('msj'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
          <strong>¡Felicidades!</strong> {{ session('msj') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
      </div>
    @endif
    @if(session('alert'))
      <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <strong>Atención!</strong> {{ session('alert') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
    </div>
    @endif
    @error('id')
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
      <strong>Atención!</strong> Debe seleccionar al menos un Nro de Serie.
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    @enderror
    @error('pesodestete')
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
      <strong>Atención!</strong> Debe Ingresr un valor para el Peso de Destete.
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    @enderror
    
    @error('freg')
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
      <strong>Atención!</strong> Debe seleccionar una fecha de registro.
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    @enderror
    @error('lotedestino')
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
      <strong>Atención!</strong> Debe seleccionar un Lote de Destino.
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    @enderror
    <!-- Aqui va la tabla --> 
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
            <th scope="col" style="width: 8%;text-align: center;">Serie</th>
            <th scope="col" style="width: 8%;text-align: center;">Chip N°</th>
            <th scope="col" style="text-align: center;">Sexo</th>
            <th scope="col" style="text-align: center;">Fec. Nac</th>
            <th scope="col" style="text-align: center;">Cod. Madre</th>
            <th scope="col" style="text-align: center;">Tipología</th>
            <th scope="col" style="text-align: center;">Días al Destete</th>
            <th scope="col" style="text-align: center;">F. Apróx</th>
            <th scope="col" style="text-align: center;">Lote</th>
            <th scope="col" style="text-align: center;">Peso Destete (Kg)</th>
          </tr>
        </thead>
        <tbody>
          @foreach($seriesdestetar as $item)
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
            <td>
              {{\Carbon\Carbon::parse($item->fnac)->format('d-m-Y')}}
            </td>
            <td>{{$item->codmadre}}</td>
            <td>{{$item->tipo}}</td>
            <td>{{$item->edaddias}}</td>
            <td>
              {{\Carbon\Carbon::parse($item->fechaproxdestete)->format('d-m-Y')}}
            </td>
            <td>{{$item->nombrelote}}</td>
            <td>
              <div class="form-input">        
                    <input 
                    class="form-control"  
                        id="pesodestete_{{$item->id}}" 
                        type="number" 
                        name="pesodestete[{{ $item->id}}]" 
                        min="0" 
                        pattern="^[0-9]+" 
                        placeholder="Peso Destete" 
                        style="width:70%; margin-right:auto; margin-left:auto;" onclick="checkbox({{$item->id}})">
              </div>  
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
        <!-- Aqui termina la tabla -->
  </div>
  <!-- Aquí los botones  -->
  <div class="card-footer clearfix my-4">
    <div class="row">
      <div class="col">
        <label class="title-filed">Fecha Destete</label>
        <div class="input-group mb-3">
            <input 
              type="date"
              id="freg" 
              name="freg"
              class="form-control" 
              min="1980-01-01" 
              max="{{$fechaHoy}}"
              aria-label="freg" aria-describedby="basic-addon2">
              <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>  
        </div>    
      </div>
      <div class="col">
      <label class="col-form-label title-filed">Lote Destino</label>
        <select class="form-select width-field" name="lotedestino" aria-label="select example">
          <option value="" selected>Seleccione una Opción</option>
          @foreach($lote as $item)
            <option value="{{$item->nombre_lote}}">{{$item->nombre_lote}}</option>
          @endforeach
        </select>    
      </div>
      <div class="col my-4">
        <button type="submit" class="btn alert-success aling-boton">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left-right" viewBox="0 0 16 16">
        <path fill-rule="evenodd" d="M1 11.5a.5.5 0 0 0 .5.5h11.793l-3.147 3.146a.5.5 0 0 0 .708.708l4-4a.5.5 0 0 0 0-.708l-4-4a.5.5 0 0 0-.708.708L13.293 11H1.5a.5.5 0 0 0-.5.5zm14-7a.5.5 0 0 1-.5.5H2.707l3.147 3.146a.5.5 0 1 1-.708.708l-4-4a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 4H14.5a.5.5 0 0 1 .5.5z"/>
        </svg> Destetar</button>
          <a href="{{ route('admin',$finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
      </div>
    </div>
  </div>
</form>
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
    $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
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

    @if (session('destete')=='info')
      <script>
        Swal.fire({
        text:'Debe Ingresar un Peso de Destete',
        icon: 'info',
        title:'¡Peso de Destete - Campo Vacío!'
      })
      </script>
    @endif

    <script>
      $('#buscaserie').tagsinput({
        maxTags: 7
      });
      $('#chiptid').tagsinput({
        maxTags: 7
      });
    </script>

@stop
