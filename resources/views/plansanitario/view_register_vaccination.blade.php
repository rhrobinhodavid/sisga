@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')

@stop

@section('content')
<div class="container">
<div class="row">
    <div class="col-3 my-2">
        <a href="{{ route('admin',$finca->id_finca) }}" class="btn btn-warning"><i class="fas fa-arrow-left"></i> Volver</a>
    </div> 
</div>
<div class="row">  
  <div class="col">
      <div class="card my-2">
            <div class="card-header">
              <h3 class="card-title">Registro de Vacunación</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <!-- Buscador --> 
              <fieldset class="block-fieldset">
                <div class="row">
                 <div class="col my-2">
                    <form method="GET" action="{{route('vacunacion.index',$finca->id_finca)}}" role="search" class="form-trans">    
                    @csrf    
                      <div class="input-group">
                        <input type="text" name="buscador" id="buscador" class="form-control float-right  mb-2" placeholder="Busar una o varias series" value="{{ old('serie') }}" data-role="tagsinput">
                        <button type="submit" class="btn btn-primary"> <i class="fas fa-search"></i></button>
                      </div>
                    </form>
                  </div>
                 <div class="col-3 my-2">
                    <a href="{{route('vacunatipo.index',$finca->id_finca)}}" class="btn btn-primary float-right" title="Tipo Vacunación"><i class="fas fa-plus-square"></i> Tipo de Vacunación</a>
                 </div>
                </div>                 
              </fieldset>

              <!--End Buscador -->
              <form method="POST" action="{{route('vacunacion.store',$finca->id_finca)}}" role="search"  class="form-trans"> 
              @csrf
                
                <div class="row">
                  <div class="col my-2">
                    <fieldset class="block-fieldset">
                      <legend class="title-label"> Tipo Registro</legend>
                      <div class="row">
                        <div class="col-6 my-2">
                          <div class="form-check">
                              <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios1" value="option1" checked>
                              <label class="form-check-label" for="exampleRadios1">
                                Masivo
                              </label>
                            </div>
                            <div class="form-check">
                              <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios2" value="option2">
                              <label class="form-check-label" for="exampleRadios2">
                                Específico
                              </label>
                            </div>
                            <!--
                            <div class="form-check">
                              <input class="form-check-input" type="radio" name="exampleRadios" id="exampleRadios3" value="option3">
                              <label class="form-check-label" for="exampleRadios3">
                                Combinado
                              </label>
                            </div>
                            -->
                          </div>  
                      </div>
                    </fieldset>  
                  </div>
                </div>

                <div class="row">
                  <div class="col my-2">
                    <fieldset class="block-fieldset">
                      <div class="row">
                        <div class="col">
                          <div class="form-group">
                            <label class="col-form-label title-filed">Vacuna a Aplicar</label>
                            <select class="select2bs4 select2-hidden-accessible" multiple="" data-placeholder="Seleccione una o varias opciones" style="width: 100%;" data-select2-id="23" tabindex="-1" aria-hidden="true" name="tipo[]" id="tipo">
                              @foreach($tipoVacuna as $vacuna)
                                <option value="{{$vacuna->tipo}}"> {{$vacuna->tipo}}
                                </option>
                              @endforeach
                            </select>
                          </div> 
                        </div>
                        <div class="col">
                          <div class="form-group">
                            <label class="col-form-label title-filed">Medicamento (s)</label>
                            <select class="select2bs4 select2-hidden-accessible" multiple="" data-placeholder="Seleccione una o varias opciones" style="width: 100%;" data-select2-id="24" tabindex="-1" aria-hidden="true" name="medicina[]" id="medicina">
                              @foreach($tipoVacuna as $vacuna)
                                <option value="{{$vacuna->tipo}}"> {{$vacuna->tipo}}
                                </option>
                              @endforeach
                            </select>
                          </div> 
                        </div>
                      </div>
                    </fieldset>
                  </div>
                </div>
                <!--Tabla y Form -->
                <div class="row">
                  <div class="col my-2">
                    <fieldset class="block-fieldset">
                      <div class="row">
                        <div class="col my-4">
                          <div class="card-body table-responsive p-0" style="height: 450px;">
                            <table class="table  table-bordered table-head-fixed text-nowrap"  id="result">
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
                                  <th style="text-align: center;">Serie</th>
                                  <th style="text-align: center;">Tipo</th>
                                  <th style="text-align: center;">Lote</th>
                                  <th style="text-align: center;">Raza | Edad</th>
                                  <th style="text-align: center;">Última Vacunación</th>
                                  <th style="text-align: center;">Vacuna a Aplicar</th>
                                  <th style="text-align: center;">Medicamento</th>
                                  <th style="text-align: center;">Dosis | ml</th>
                                  <th style="text-align: center;">Observación</th>
                                </tr>
                              </thead>
                              <tbody>

                                @if($hayResquest)  
                                  @foreach($seriesactivas as $item)
                                  <tr>
                                    <td style="width: 8%;text-align: center;">
                                      <div class="form-check">        
                                            <input 
                                            class="form-check-input idserie" 
                                            type="checkbox" 
                                            value="{{$item->id}}" id="{{$item->id}}"
                                            name="id[]">
                                      </div>  
                                    </td>

                                    <td style="text-align: center;">{{$item->serie}}</td>
                                    <td style="text-align: center;">{{$item->nomenclatura}}</td>
                                    <td style="text-align: center;">{{$item->nombrelote}}</td>
                                    <td style="text-align: center;">{{$item->nombreraza}} | {{$item->edadcal}}</td>
                                    <td style="text-align: center;">Última Vacunación</td>
                                    <td>
                                        <div class="custom-multiselect" id="multiselect-{{ $item->id}}">
                                          <input type="hidden" 
                                            name="tipoVacuna[{{ $item->id }}]" 
                                            id="hidden-input-{{ $item->id }}" 
                                            value="">

                                          <div class="select-box" onclick="toggleDropdown('{{ $item->id}}')">
                                              <div class="selected-options" id="selected-{{$item->id}}">
                                                  <span class="placeholder">Seleccionar Tipo Vacuna </span>
                                              </div>
                                              <i class="fas fa-chevron-down"></i>
                                          </div>

                                          <div class="dropdown-content" id="dropdown-{{ $item->id }}">
                                              <div class="search-container">
                                                  <input type="text" placeholder="Buscar Vacuna..." onkeyup="filterOptions('{{ $item->id }}', this)">
                                              </div>
                                              <div class="options-list">
                                              
                                                  @foreach($tipoVacuna as $val)
                                                      <label class="option-item">
                                                          <input type="checkbox" 
                                                                name="tipoVacunachecks[{{ $item->id }}][]" 
                                                                value="{{ $val->tipo }}"
                                                                data-label="{{ $val->tipo }}"
                                                                onchange="updateSelection('{{ $item->id }}')">
                                                          <span>{{ $val->tipo }}</span>
                                                      </label>
                                                  @endforeach
                                                  
                                              </div>
                                          </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="custom-multiselect" id="multiselect_med-{{ $item->id}}">
                                          <input type="hidden" 
                                            name="medicina[{{ $item->id }}]" 
                                            id="hidden-input-med-{{ $item->id }}" 
                                            value="">

                                          <div class="select-box" onclick="toggleDropdownMed('{{ $item->id}}')">
                                              <div class="selected-options" id="selected-med-{{$item->id}}">
                                                  <span class="placeholder">Seleccionar Medicina </span>
                                              </div>
                                              <i class="fas fa-chevron-down"></i>
                                          </div>

                                          <div class="dropdown-content" id="dropdown-med-{{ $item->id }}">
                                              <div class="search-container">
                                                  <input type="text" placeholder="Buscar Medicina..." onkeyup="filterOptionsMed('{{ $item->id }}', this)">
                                              </div>
                                              <div class="options-list">
                                              
                                                  @foreach($productosMed as $med)
                                                      <label class="option-item">
                                                          <input type="checkbox" 
                                                                name="medicinachecks[{{ $item->id }}][]" 
                                                                value="{{ $med->nombreproducto }}"
                                                                data-label="{{ $med->nombreproducto }}"
                                                                onchange="updateSelectionMed('{{ $item->id }}')">
                                                          <span>{{ $med->nombreproducto }} ({{ $med->stock }})</span>
                                                      </label>
                                                  @endforeach
                                                  
                                              </div>
                                          </div>
                                        </div>
                                    </td>
                                    <td style="text-align: center;">
                                        <input  class="form-control"  id="serie" type="text" name="dosis[{{ $item->id }}][]"  value="" data-role="tagsinput">
                                    </td>
                                    <td style="text-align: center;">
                                      <div class="input-group mb-3">
                                          <input type="text" class="form-control" placeholder="Observación" aria-label="observacion" aria-describedby="basic-addon1" name="observacion[{{ $item->id }}][]">
                                        </div>
                                    </td>
                                  </tr>  
                                  @endforeach
                                @endif
                              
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
                    <label class="title-filed">Fecha de Registro</label>
                    <div class="input-group mb-3">
                        <input type="date" id="freg" name="freg" class="form-control" min="1980-01-01" max="{{$fechaHoy}}"
                          aria-label="freg" aria-describedby="basic-addon2">  
                    </div>    
                  </div>
                  
                  <div class="col-3">
                    <label class="title-filed">Palpador | Veterinario Resposable</label>
                    <select class="form-select width-field" name="responsable" aria-label="select example" >
                      <option value="" selected>Seleccione una Opción</option>
                        @foreach($palpador as $resp)
                          <option value="{{$resp->sigla_user}}">{{$resp->name}} ({{$resp->sigla_user}})</option>
                        @endforeach
                    </select>        
                  </div>

                  <div class="col my-4">
                    <button type="submit" class="btn alert-success aling-boton">
                      <i class="fas fa-save"></i> Registar</button>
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

  <link rel="stylesheet" href="/select2/css/select2.min.css">

  <link rel="stylesheet" href="/select2-bootstrap4-theme/select2-bootstrap4.min.css">

  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script> 

  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.bundle.js" integrity="sha512-zO8oeHCxetPn1Hd9PdDleg5Tw1bAaP0YmNvPY8CwcRyUk7d7/+nyElmFrB6f7vg4f7Fv4sui1mcep8RIEShczg==" crossorigin="anonymous"></script>

  <script type="text/javascript">
    $(".alert-dismissible").fadeTo(500, 500).slideUp(500, function(){
       $(".alert-dismissible").alert('close');
	   });
  </script>
      
  {!! Html::script('js/jquery-3.5.1.min.js')!!}
  {!! Html::script('js/bootstrap-tagsinput.min.js')!!}
  {!! Html::script('select2/js/select2.full.min.js')!!} 
  {!! Html::script('js/dropdown.js')!!} 
  {!! Html::script('js/sweetalert2.js')!!}  
  {!! Html::script('js/metodos.js')!!}
  <!-- Page script -->





<script>
  $('#buscador').tagsinput({
    maxTags: 15
  });
</script>


<script>
  // Abrir/Cerrar Dropdown
  function toggleDropdown(id) {
      document.getElementById(`dropdown-${id}`).classList.toggle("show");
  }

  // Filtrar opciones en el buscador
  function filterOptions(id, input) {
      const filter = input.value.toLowerCase();
      const options = document.querySelectorAll(`#dropdown-${id} .option-item`);
      
      options.forEach(option => {
          const text = option.textContent.toLowerCase();
          option.style.display = text.includes(filter) ? "flex" : "none";
      });
  }

  // Actualizar las "Pills" seleccionadas
  function updateSelection(id) {
      const container = document.getElementById(`selected-${id}`);
      const checkboxes = document.querySelectorAll(`#dropdown-${id} input[type="checkbox"]:checked`);
      const hiddenInput = document.getElementById(`hidden-input-${id}`);

      container.innerHTML = ''; // Limpiar
      let selectedValues = [];


      if (checkboxes.length === 0) {
          container.innerHTML = '<span class="placeholder">Seleccionar Patologías</span>';
          hiddenInput.value = ""; // Enviará una cadena vacía (null en Laravel)
          return;
      }

      checkboxes.forEach(cb => {
          
          selectedValues.push(cb.value);
          
          const label = cb.getAttribute('data-label');
          const pill = document.createElement('span');
          pill.className = 'badge-pill';
          pill.innerHTML = `${label}`;
          container.appendChild(pill);
      });

      // Sincronizamos con el input oculto
      hiddenInput.value = selectedValues.join(',');

  }

  // Cerrar si se hace click fuera
  window.onclick = function(event) {
      if (!event.target.closest('.custom-multiselect')) {
          document.querySelectorAll('.dropdown-content').forEach(d => d.classList.remove('show'));
      }
  }
  
  

</script>


<script>

  // Abrir/Cerrar Dropdown
  function toggleDropdownMed(id) {
      document.getElementById(`dropdown-med-${id}`).classList.toggle("show");
  }

  // Filtrar opciones en el buscador
  function filterOptionsMed(id, input) {
      const filter = input.value.toLowerCase();
      const options = document.querySelectorAll(`#dropdown-med-${id} .option-item`);
      
      options.forEach(option => {
          const text = option.textContent.toLowerCase();
          option.style.display = text.includes(filter) ? "flex" : "none";
      });
  }

  // Actualizar las "Pills" seleccionadas
  function updateSelectionMed(id) {
      const container = document.getElementById(`selected-med-${id}`);
      const checkboxes = document.querySelectorAll(`#dropdown-med-${id} input[type="checkbox"]:checked`);
      const hiddenInput = document.getElementById(`hidden-input-med-${id}`);

      container.innerHTML = ''; // Limpiar
      let selectedValues = [];


      if (checkboxes.length === 0) {
          container.innerHTML = '<span class="placeholder">Seleccionar Patologías</span>';
          hiddenInput.value = ""; // Enviará una cadena vacía (null en Laravel)
          return;
      }

      checkboxes.forEach(cb => {
          
          selectedValues.push(cb.value);
          
          const label = cb.getAttribute('data-label');
          const pill = document.createElement('span');
          pill.className = 'badge-pill';
          pill.innerHTML = `${label}`;
          container.appendChild(pill);
      });

      // Sincronizamos con el input oculto
      hiddenInput.value = selectedValues.join(',');

  }

  // Cerrar si se hace click fuera
  window.onclick = function(event) {
      if (!event.target.closest('.custom-multiselect')) {
          document.querySelectorAll('.dropdown-content').forEach(d => d.classList.remove('show'));
      }
  }
  
  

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


@stop
