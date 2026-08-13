@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row">
		<!-- Buscador -->
    <div class="col-md-12"> <!-- Col1 -->
			<div class="card my-4">
        <div class="card-header">
          <h3 class="card-title title-header">Trabajo de Campo - Buscador</h3>
        </div>
          
        @if(session('msj'))
         <div class="alert alert-success alert-dismissible fade show" role="alert">
             <strong>¡Felicidades!</strong> {{ session('msj') }}
           <button type="button" class="close" data-dismiss="alert" aria-label="Close">
               <span aria-hidden="true">&times;</span>
           </button>
         </div>
        @endif
        @if(session('mesaj'))
         <div class="alert alert-warning alert-dismissible fade show" role="alert">
             <strong>¡información!</strong> {{ session('mesaj') }}
           <button type="button" class="close" data-dismiss="alert" aria-label="Close">
               <span aria-hidden="true">&times;</span>
           </button>
         </div>
        @endif
        @error('id')
         <div class="alert alert-warning alert-dismissible fade show" role="alert">
           <strong>Atención!</strong> La serie ya fue registrada.
           <button type="button" class="close" data-dismiss="alert" aria-label="Close">
             <span aria-hidden="true">&times;</span>
           </button>
         </div>
        @enderror
        
        <!-- /.card-header -->
        <div class="card-body">
          <form method="GET" action="{{route ('tc.detalle',[$finca->id_finca,$tc->id]) }}" role="search"  class="form-trans">    
          @csrf
            <div class="row">
              <div class="col">
                <label class="col-form-label title-filed">Serie</label>
                    <input 
                        type="text" 
                        id="buscaserie"
                        name="serie"
                        class="form-control" 
                        placeholder="Serie..." data-role="tagsinput">
              </div>
              <div class="col tip">
                  <label class="col-form-label title-filed">Lote Estratégico</label>
                    <select class="form-select width-field" name="lote" aria-label="select example">
                      <option value="" selected>Seleccione una opción</option>
                        @foreach($loteEstrategico as $item)
                          <option value="{{$item->nombre_lote}}">{{$item->nombre_lote}}</option>
                        @endforeach()
                    </select>    
              </div>
              <div class="col tip">
                  <label class="col-form-label title-filed">Tipología</label>
                    <select class="form-select width-field" name="tipo" aria-label="select example">
                      <option value="" selected>Seleccione una opción</option>
                        @foreach($tipologia as $item)
                          <option value="{{$item->id_tipologia}}"> {{$item->nombre_tipologia}}
                          </option>
                        @endforeach()
                    </select>    
              </div>
              <div class="col">
                  <div class="form-group">              
                      <button type="submit" class="btn alert-success float-left btn-ver">
                      <i class="fas fa-search"></i></button>
                  </div>
              </div>
            </div>
          </form>
        </div> 
	    </div>
		</div>

    <div class="col-md-12"> <!-- Col1 -->
			<div class="card">
        <form method="POST" action="{{route ('tc.guardar',[$finca->id_finca, $tc->id]) }}" role="search"  class="form-trans">        
        @csrf  
        <div class="card-header">  
          <div class="row">
            <div class="col-3">
              <label class="col-form-label title-filed">Fec. Registro</label>
              <div class="input-group">
                <input 
                type="date" 
                name="freg_tc"
                min="1980-01-01" 
                max="{{$fechaHoy}}"
                class="form-control" 
                value="{{$fechaHoy}}"
                aria-label="freg_tc" aria-describedby="basic-addon2">
                <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar"></i></span> 
              </div>
            </div>    
          </div>   
        </div>        	
        <!-- /.card-header -->
        <div class="card-body">
            <div class="row">
              <table class="table table-head-fixed text-nowrap">
                <thead class="title-table">
                  <tr>
                    <th scope="col" style="text-align: center;">
                       <div class="form-check">        
                          <input 
                            class="form-check-input" 
                            type="checkbox" 
                            id="idselectall"
                            title="Seleccionar Todos"
                            name="idselectall">
                        </div>
                    </th>
                    <th scope="col" style="text-align: center;">Serie</th>
                    <th scope="col" style="text-align: center;">Sexo</th>
                    <th scope="col" style="text-align: center;">Edad</th>
                    <th scope="col" style="text-align: center;">Color</th>
                    <!--
                    <th scope="col" style="text-align: center;">C. Padre</th>
                  -->
                    <th scope="col" style="text-align: center;">Tipología</th>
                    <th scope="col" style="text-align: center;">C. Mad</th>
                    <th scope="col" style="text-align: center;">Lote</th>
                  </tr>
                  <tr>
                    
                    <th scope="col" colspan="2" style="text-align: center;">Mostrar</th>
                    <th scope="col" style="text-align: center;">¿Pasó?</th>
                    <th scope="col" style="text-align: center;">Diagnóstico</th>
                    <th scope="col" style="text-align: center;">Patología</th>
                    <th scope="col" style="text-align: center;">Palpador</th>
                    <th scope="col" colspan="2" style="text-align: center;">Observación</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($series as $item)
                    <tr class="text-body-table">
                        <td style="width: 5%;text-align: center;">
                          <div class="form-check">        
                            <input 
                              class="form-check-input idserie" 
                                type="checkbox" 
                                value="{{ $item->id}}" id="id_serie"
                                name="id[]">
                          </div> 
                        </td>
                        <td style="width: 5%;text-align: center; font-weight: 700;">
                            {{ $item->serie }}
                        </td>
                        <td style="width: 5%;text-align: center; font-weight: 700;">                
                            {!!$item->sexo?"M":"H" !!}
                        </td>
                        <td style="width: 5%;text-align: center; font-weight: 700;">
                              {{ $item->edad }}
                        </td>
                        <td style="width: 5%;text-align: center; font-weight: 700;">
                              {{ $item->color_pelaje }}
                        </td>
                       <!--
                        <td style="width: 5%;text-align: center;">
                              {{ $item->codpadre }}
                              {{ $item->pajuela }}
                        </td>
                        -->
                        <td style="width: 5%; text-align: center; font-weight: 700;">
                            {{ $item->tipo }}
                        </td>
                        <td style="width: 8%;text-align: center; font-weight: 700;">
                            {{ $item->codmadre}}
                        </td>
                        <td style="width: 8%;text-align: center; font-weight: 700;">
                            {{ $item->nombrelote}}
                        </td>
                      </tr>
                      <tr>
                        <td style="width: 9%;text-align: center;">
                          <select class="form-select" name="status[{{$item->id}}]" id="status" aria-label="select example">
                            <option value="0" selected>Seleccione una Opción</option>
                            <option value="0">Como un caso pendiente</option>
                          </select>
                        </td>
                         <td style="width: 9%;text-align: center;">
                          
                          <select class="form-select" name="statusobs[{{$item->id}}]" id="statusobs" aria-label="select example">
                            <option value="0" selected>Seleccione una Opción</option>
                            <option value="1">Como observación en ficha de ganado</option>
                          </select>
                        </td>
                        <td style="width: 9%;text-align: center;">
                          <select class="form-select" name="paso[{{$item->id}}]" id="paso" aria-label="select example">
                            <option value="" selected>Seleccione una Opción</option>
                            <option value="0">No</option>
                            <option value="1">Sí</option>
                          </select>    
                        </td>
                        <td style=" width: 12%; text-align: center;">
                          <select class="form-select" name="diagnostico[{{$item->id}}]" id="diagnostico" aria-label="select example">
                            <option value="" selected>Seleccione una opción</option>
                              @foreach($diagnostic as $value)
                            <option value="{{ $value->nombre}}">{{ $value->nombre }}</option>
                              @endforeach
                          </select>    
                        </td>
                        <td style="width: 12%; text-align: center;">
                          <select class="form-select" name="patologia[{{$item->id}}]" id="patologia" aria-label="select example">
                            <option value="" selected>Seleccione una opción</option>
                            @foreach($patologias as $val)
                            <option value="{{ $val->patologia}}">{{ $val->patologia }}</option>
                            @endforeach
                          </select>
                        </td>
                        <td style=" width: 12%; text-align: center;">
                          <select class="form-select" name="resp[{{$item->id}}]" id="resp" aria-label="select example">
                            <option value="" selected>Seleccione una opción</option>
                              @foreach($palpador as $vp)
                                <option value="{{ $vp->sigla_user}}">{{ $vp->name }} ({{$vp->sigla_user}})</option>
                              @endforeach()
                          </select>    
                        </td>  
                        <td  colspan="2" style="text-align: center;">
                            <input 
                              class="form-control" 
                              type="text" 
                              value="{{ old('observacion') }}" id="observacion"
                              name="observacion[{{$item->id}}]">
                        </td>
                      </tr>
                  @endforeach()
                </tbody>
              </table>
              <tfoot class="title-table">
                {{ $series->withQueryString()->links() }}
              </tfoot>
            </div>  
        </div>
	      <!-- /.card-body -->
        <div class="card-footer clearfix">
          <button type="submit" class="btn alert-success aling-boton">
            <i class="fas fa-save"></i> Registrar</button>
            <a href="{{route('inventario',$finca->id_finca)}}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> Volver</a>
        </div>
        </form>  
	    </div>
		</div>

    <!-- -->
		<div class="col-md-12">
			<div class="card">
        <div class="card-header">
          <h3 class="card-title title-header">Detalle de Trabajo de Campo 
            <br>
            
              @foreach ($tcdetalle->countBy('paso') as $i => $valor)
                      {!!$i==1?"Cant. que han Pasado":"Cant. que No han Pasado"!!} : {{$valor}} 
              @endforeach

              <br>
            
              @foreach ($tcdetalle->countBy('diagnostico') as $d => $dvalor)
                @if($d=='VC')
                  Cantidad {{$d}}: {{$dvalor}}
                @elseif ($d=='PÑ')
                  Cantidad {{$d}}: {{$dvalor}}
                @endif
              @endforeach
            
          </h3>
          <form method="GET" action="{{route('tc.detalle',[$finca->id_finca, $tc->id]) }}" role="search">
            <div class="card-tools search-table">
              <div class="input-group input-group-sm" style="width: 185px;">
                <input type="text" name="serie_animal" id="buscaserie_animal" class="form-control float-right" placeholder="Buscar serie...">
                  <div class="input-group-append">
                    <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                  </div>
              </div>
            </div>
          </form>
        </div>
	      <!-- /.card-header -->
	      <div class="card-body table-responsive p-0" style="height: 300px;">
        <!--Tabla detalle -->
        <div class="row">
          <div class="table">
              <table class="table table-head-fixed text-nowrap">
                <thead class="title-table">
                  <tr>
                    <th scope="col" style="text-align: center;">Serie</th>
                    <th scope="col" style="text-align: center;">Sexo</th>
                    <th scope="col" style="text-align: center;">Edad</th>
                    <th scope="col" style="text-align: center;">Tipología</th>
                    <th scope="col" style="text-align: center;">C. Mad</th>
                    <th scope="col" style="text-align: center;">¿Pasó?</th>
                    <th scope="col" style="text-align: center;">Diagnóstico</th>
                    <th scope="col" style="text-align: center;">Evaluación</th>
                    <th scope="col" style="text-align: left;">Observación</th>
                    <th scope="col" style="text-align: center;">Acción</th>
                  </tr>
              </thead>
                <tbody>
                @foreach($tcdetalle as $item)
                  <tr class="text-body-table">
                    <td style="width: 5%;text-align: center;">
                        {{ $item->serie }}
                    </td>
                      <td style="width: 5%;text-align: center;">                
                        {!!$item->sexo?"M":"H" !!}
                      </td>
                      <td style="width: 5%;text-align: center;">
                          {{ $item->edad }}
                      </td>
                      <td style="width: 10%; text-align: center;">
                        {{ $item->tipo }}
                      </td>
                      <td style="width: 8%;text-align: center;">
                        {{ $item->codmadre}}
                      </td>
                      <td style="width: 9%;text-align: center;">
                          {!! $item->paso?"Si":"No"!!}
                      </td>
                      <td style=" width: 12%; text-align: center;">
                      {{$item->diagnostico}}   
                      </td>
                      <td style="width: 12%; text-align: left;">
                        {{$item->evaluacion}}
                      </td>
                      <td style="text-align: left;">
                          {{$item->observacion}}
                      </td>
                      <td style="text-align: center;">
                        <form action="{{route('detalle_tc.eliminar',[$finca->id_finca, $tc->id, $item->id_serie])}}" class="d-inline form-delete" method="POST">
                        @method('DELETE')
                        @csrf
                          <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash-alt"></i> 
                        </button>
                        </form>
                      </td>
                  </tr>
                </tbody>
                @endforeach()
              </table>
              <div class="footer-table title-table">
                
              </div>             
          </div>
        </div>
	       </div>            
	  </div> <!--Col2 -->
		</div>
	</div>
</div>


@stop

@section('css')
<!-- CSS only -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
<link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    <script> console.log('Hi!'); </script>
    <script type="text/javascript">
      $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
      $(".alert-dismissible").alert('close');
    });
    </script>
    	{!! Html::script('js/jquery-3.5.1.min.js')!!}
      {!! Html::script('js/bootstrap-tagsinput.min.js')!!}
      {!! Html::script('js/metodos.js')!!} 
      {!! Html::script('js/dropdown.js')!!} 
      {!! Html::script('js/sweetalert2.js')!!} 
      

    
    @if(session('mensaje')=='ok')
      <script>
        Swal.fire({
        title: '¡Eliminado!',
        text:  'Registro Eliminado Satisfacoriamente',
        icon:  'success'
      })
      </script>
    @endif
    @if (session('mensaje')=='error')
      <script>
        Swal.fire({
        text:'Está siendo usado por otro recurso',
        icon: 'error',
        title:'¡No Eliminado!'
      })
      </script>
    @endif
    
    <script>
    
        $('.form-delete').submit(function(e){
          e.preventDefault();
          Swal.fire({
          title:'¿Está seguro que desea Eliminar el Registro?',
          text:"Este cambio es irreverible",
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
      $('#buscaserie').tagsinput({
        maxTags: 7
      });
    </script>



@stop
