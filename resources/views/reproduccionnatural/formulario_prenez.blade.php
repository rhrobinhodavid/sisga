@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
  <div class="row">
    <div class="col-md-12"> <!-- Col1 -->
      <div class="card min-cards">
        <form action="{{ route('prenez_ft.crear',[$finca->id_finca, $series->id]) }}" method="POST" class="form-trans 
          @if( is_null($preconcluida) and !is_null($fregprenez) and ($tgc < $tgesta) )
          form-pnc 
          @endif
          @if( is_null($preconcluida) and !is_null($fregprenez) and ($tgc >= $tgesta) )
          form-pnc 
          @endif
          " id="form_prenez">
        @csrf
        <div class="card-header">
        	<div class="col">
        		<h3 class="card-title title-header">Registro de Preñez</h3>		
        	</div>
        	<div class="col">
        		<div class="form-check aling-boton my-2">
        			<label class="col-form-label mr-3">Método de Preñez:</label>
      
                @foreach($tipomonta as $item)
                <input 
                    type="radio" 
                    aria-label="Radio button for following text input"
                    name="metodo_prenez"
                    id="{{$item->nomenclatura}}" 
                    value="{{$item->id}}"

                    @if( ($item->nomenclatura=="mia") and ($servicioActivo==1) )
                      checked="true"
                    @endif

                    @if( ($item->nomenclatura=="nral") and ($servicioActivo==0) )
                      checked="true"
                    @endif
                    > <!--hardcode-->
                    <label class="checkbox" for= "metodo_prenez">{{$item->nombre}}</label>
                @endforeach
  
	            </div>	
        	</div>
        </div>
        @if(session('msj'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong>¡Felicidades!</strong> {{ session('msj') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
          </div>
        @endif
        @error('fecharegistro')
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
          <span>
            <strong>¡Atención! </strong>El campo Fecha Registro es Obligatorio.
          </span>
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        @enderror
         @error('diaprenez')
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
          <span>
            <strong>¡Atención! </strong>El campo Día de Preñez es Obligatorio.
          </span>
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        @enderror
         @error('mesesprenez')
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
          <span>
            <strong>¡Atención! </strong>El campo Meses de Preñez es Obligatorio.
          </span>
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        @enderror
          <!-- /.card-header -->
          <div class="card-body">
              <div class="row">
                <div class="col oculto">
                  <label class="col-form-label oculto">idSerie:</label>
                        <input 
                        class="form-control oculto" 
                        id="idserie" 
                        type="text" 
                        name="idserie"
                        readonly="true" 
                        value="{{$series->id}}">   
                </div>
                <div class="col oculto">
                  <label class="col-form-label oculto">tgesta:</label>
                        <input 
                        class="form-control oculto" 
                        id="tgesta" 
                        type="text" 
                        name="tgesta"
                        readonly="true" 
                        value="{{$tgesta}}">   
                </div>
                <div class="col oculto">
                  <label class="col-form-label oculto">tsecado:</label>
                        <input 
                        class="form-control oculto" 
                        id="tsecado" 
                        type="text" 
                        name="tsecado"
                        readonly="true" 
                        value="{{$tsecado}}">   
                </div>
                <div class="col oculto">
                  <label class="col-form-label">Fec. Maxi.:
                  </label>
                  <div class="input-group mb-3">
                  <input 
                  type="date" 
                  name="fechaMaxi"
                  id="fechaMaxi"
                  min="1980-01-01" 
                  max="2031-12-31"
                  class="form-control" 
                  readonly="true"
                  value="0"
                  title="0"
                  aria-label="fnac" aria-describedby="basic-addon2">
                  <span class="input-group-text" id="basic-addon2"></span></div>
                </div>
                <div class="col">
                  <label class="col-form-label">Serie:</label>
                        <input 
                        class="form-control" 
                        id="serie" 
                        type="text" 
                        name="serie"
                        readonly="true" 
                        value="{{$series->serie}}">   
                </div>
                <div class="col">
                  <label class="col-form-label">Fec. Nac.:
                  </label>
                  <div class="input-group mb-3">
                  <input 
                  type="date" 
                  name="fnac"
                  id="fnac"
                  min="1980-01-01" 
                  max="2031-12-31"
                  class="form-control" 
                  readonly="true"
                  value="{{$series->fnac}}"
                  title="{{$series->fnac}}"
                  aria-label="fnac" aria-describedby="basic-addon2">
                  <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span></div>
                </div>
                <div class="col">
                  <label class="col-form-label">Edad (A-M):</label>
                        <input 
                        class="form-control" 
                        id="edad" 
                        type="text" 
                        name="edad"
                        readonly="true"
                        value="{{$edad}}">   
                </div>
                <div class="col">
                  <label class="col-form-label">Raza:</label>
                        <input 
                        class="form-control" 
                        id="raza" 
                        type="text" 
                        name="raza"
                        readonly="true"
                        value="{{$raza->nombreraza}}">   
                </div>
                <div class="col">
                  <label class="col-form-label">Peso Actual:</label>
                        <input 
                        class="form-control" 
                        id="pesoactual" 
                        type="text" 
                        name="pesoactual"
                        readonly="true" 
                        value="{{$series->pesoactual}}">
                </div>
              </div>
            <div class="row">
            	<div class="col">
                  <label class="col-form-label">Condición Corporal:</label>
                        <input 
                        class="form-control" 
                        id="condicorpo" 
                        type="text" 
                        name="condicorpo"
                        readonly="true"
                        value="{{$condicorpo->nombre_condicion}}">   
                </div>
                <div class="col">
	  				<label class="col-form-label">Fec. Ultimo Servicio:</label>
				    	<div class="input-group mb-3">
						  	<input 
						  	type="date" 
						  	id="fecus"
						  	name="fecus"
						  	min="1980-01-01" 
					  		max="2031-12-31"
						  	class="form-control" 
						  	readonly="true"
						  	value="{{$series->fecus}}"
						  	aria-label="fecu" aria-describedby="basic-addon2">
							<span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
						</div>
	  			</div>
		        <div class="col">
	  				<label class="col-form-label">Fec. Ultimo Parto:</label>
				    	<div class="input-group mb-3">
						  	<input 
						  	type="date" 
						  	id="fecup"
						  	name="fecup"
						  	min="1980-01-01" 
					  		max="2031-12-31"
						  	class="form-control" 
						  	readonly="true"
						  	value="{{$series->fecup}}"
						  	aria-label="fecup" aria-describedby="basic-addon2">
							<span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
						</div>
	  			</div>
	            <div class="col">
					<label class="col-form-label">IEE Parto:</label>
	              	<input 
	              	class="form-control" 
	              	id="ier" 
	              	type="text" 
	              	name="ier"
	              	readonly="true" 
	              	value="">
				</div>
				<div class="col">
					<label class="col-form-label">IDA:</label>
	              	<input 
	              	class="form-control" 
	              	id="ida" 
	              	type="text" 
	              	name="ida"
	              	readonly="true" 
	              	value="">
				</div>
            </div>  
            <div class="row">
                <div class="col">
	                <label class="col-form-label">F. Estimada de Preñez:
	                </label>
                  <div class="input-group mb-3">
                    <input 
                    type="date" 
                    id="festipre"
                    name="festipre"
                    min="1980-01-01" 
                    max="2031-12-31"
                    class="form-control" 
                    readonly="true"
                    aria-label="festipre" aria-describedby="basic-addon2">
                    <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                </div>	
                </div>
                <div class="col">
                    <label class="col-form-label">F. Apróx de Secado:
                  	</label>
                  	<div class="input-group mb-3">
                    <input 
                    type="date" 
                    id="faprosecado"
                    name="faprosecado"
                    min="1980-01-01" 
                    max="2031-12-31"
                    class="form-control" 
                    readonly="true"
                    aria-label="faprosecado" aria-describedby="basic-addon2">
                    <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                  </div>
                </div>
                <div class="col">
                	<label class="col-form-label">F. Apróx de Parto:</label>
                  	<div class="input-group mb-3">
                    <input 
                    type="date" 
                    id="faproparto"
                    name="faproparto"
                    min="1980-01-01" 
                    max="2031-12-31"
                    class="form-control" 
                    readonly="true"
                    aria-label="faproparto" aria-describedby="basic-addon2">
                    <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                  </div>
                </div>
                <div class="col">
                  <label class="col-form-label">F. Registro:
                  </label>
                  <div class="input-group mb-3">
                    <input 
                    type="date" 
                    id="fecharegistro"
                    name="fecharegistro"
                    min="1980-01-01" 
                    max="{{$fechaHoy}}"
                    class="form-control fregistro" 
                    aria-label="fecharegistro" aria-describedby="basic-addon2">
                    <span class="input-group-text" id="basic-addon2"><i class="fas fa-calendar-alt"></i></span>
                  </div>  
                </div>
                <div class="col">
                	<label class="col-form-label" id="labeldias">Días de Preñez:</label>
                        <input 
                        class="form-control" 
                        id="diaprenez" 
                        type="number" 
                        name="diaprenez"
                        min="0"
                        max="365"
                        > 
                    <label class="col-form-label" id="labelmeses">Meses de Preñez:</label>
                        <input 
                        class="form-control" 
                        id="mesesprenez" 
                        type="number" 
                        name="mesesprenez"
                        min="0"
                        max="9"
                        step="any">     
                </div>
            </div>
          </div>
          <!-- /.card-body -->
          <div class="card-footer clearfix">
            <button type="submit" class="btn alert-success aling-boton" id="register">
            <i class="fas fa-save"></i> Registrar</button>
            <a href="{{route('series_activas',$finca->id_finca)}}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> volver</a>
          </div>
        </form>
      </div>
  </div>
  <div class="col-md-12"> <!-- Col1 -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title title-header">Lista de Preñeces Registradas</h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
        <table class="table">
        <thead>
           <tr>
            <th scope="col" style="text-align:center;">Serie</th>
            <th scope="col" style="text-align:center;">F. Registro</th>
            <th scope="col" style="text-align:center;">F. E. Preñez</th>
            <th scope="col" style="text-align:center;">F. A. Secado</th>
            <th scope="col" style="text-align:center;">F. A. Parto</th>
            <th scope="col" style="text-align:center;">Toro/Pajuela</th>
            <th scope="col" style="text-align:center;">IDA</th>
            <th scope="col" style="text-align:center;">IERP</th>
            <th scope="col" style="text-align:center;">Estatus</th>
            <th scope="col" style="text-align:center;">Razón</th>
            <th scope="col" style="text-align:center;">F. Culminación</th>
            <th scope="col" style="text-align: center;">Tiempo Preñez</th>
            <th scope="col" style="text-align: center;">Temporada</th>
            <th scope="col" style="text-align:center;">P. Toro</th>
            <th scope="col" style="text-align:center;">Acción</th>
          </tr>
        </thead>
        <tbody>
         @foreach($prenhez as $item)
          <tr>
            <td style="text-align:center;">
              {{ $item->serie }}
            </td>
            <td style="text-align:center;">
              {{\Carbon\Carbon::parse($item->fregp )->format('d-m-Y')}}
            </td>
            <td style="text-align:center;">
              {{\Carbon\Carbon::parse($item->fepre)->format('d-m-Y')}}
            </td>
            <td style="text-align:center;">
              {{\Carbon\Carbon::parse($item->fecas)->format('d-m-Y')}}
            </td>
            <td style="text-align:center;">
              {{\Carbon\Carbon::parse($item->fecap)->format('d-m-Y')}}
            </td>
            <td style="text-align:center;">
              {!! !is_null($item->toropaj)? $item->toropaj: $item->torotemp !!}
            </td>
             <td style="text-align:center;">
              {{ $item->intdiaabi }}
            </td>
            <td style="text-align:center;">
              {{ $item->intestpar }}
            </td>
            <td class="
             @if(is_null($item->pre_culminada))
              text-warning
             @endif
             @if(!(is_null($item->pre_culminada)) and ($item->pre_culminada==0) )
              text-danger
             @endif
             @if(!(is_null($item->pre_culminada)) and ($item->pre_culminada==1) )
              text-success
             @endif
              " style="font-weight:600;">
             @if(is_null($item->pre_culminada))
              Activa
             @endif
             @if(!(is_null($item->pre_culminada)) and ($item->pre_culminada==0) )
              No Culminada
             @endif
             @if(!(is_null($item->pre_culminada)) and ($item->pre_culminada==1) )
              Culminada
             @endif 
            </td>

            <td style="text-align:center;">
              {{ $item->razon }}
            </td>
             <td style="text-align:center;">
              @if(!is_null($item->fechculm))
                {{\Carbon\Carbon::parse($item->fechculm)->format('d-m-Y')}}
              @endif
            </td>


            <td style="text-align: center;">
              {{$item->dias_prenez}} (D) / {{$item->mesespre}} (M) 
            </td>
            <td style="text-align: center;">
              {!!$item->estemporada?"Si":"No"!!}
            </td>
            <td style="text-align:center;">
              {{$item->data}}
            </td>
            <td style="text-align:center;">
              @if(!$item->estemporada)
              <a href="{{route('prenez_ft.editar',[$finca->id_finca, $series->id, $item->id]) }}" class="btn alert-success btn-sm">
                <i class="fas fa-edit"></i> 
            </a>
              <form action="{{route('prenez_ft.eliminar',[$finca->id_finca, $series->id, $item->id]) }}" class="d-inline form-delete" method="POST">
              @method('DELETE')
              @csrf
                <button type="submit" class="btn btn-danger btn-sm">
                  <i class="far fa-trash-alt"></i> 
                </button>
            </form> 
              @endif
            </td>
          </tr>
          @endforeach()
        </tbody>
        </table>  
        </div>
        <!-- /.card-body -->
        <div class="card-footer clearfix">
          
        </div>
      </div>
  </div>
</div>
</div>
@stop

@section('css')
<!-- CSS only -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
    <link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
  <!-- JavaScript Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js" integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous"></script>

   <script> console.log('Hi!'); </script>
   <script type="text/javascript">
    $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
       $(".alert-dismissible").alert('close');
    });
   </script>


   {!! Html::script('js/jquery-3.5.1.min.js')!!}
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
  @if (session('mensaje')=='info')
      <script>
        Swal.fire({
        text:'El registro no pudeo ser guardado',
        icon: 'error',
        title:'¡Registro no Salvado!'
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
   @if (session('info')=='ok')
      <script>
        Swal.fire({
        text:'Esta serie posee un Registro de Preñez en Curso',
        icon: 'info',
        title:'¡Registro de Preñez!'
      })
      </script>
   @endif

   <script>
    $('.form-pnc').submit(function(e){
      e.preventDefault();
      Swal.fire({
          title: '¡Preñez No Concluida!',
          text:  'La Serie posee un Registro de Preñez en Proceso. ¿Desea Registrar ésta preñez como no concluida y crear un nuevo Registro de Preñez?',
          icon:  'info',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Registrar',
          cancelButtonText: 'Cancelar',
          allowOutsideClick: true
    }).then((result)=>{
      if (result.value){
        //this.submit();
        //Variables a Guardar en el Record set
        var _token = $("input[name=_token]").val();
        
        //Obtenemos el Json de Preñez
        var _prenez = @json($prenhez);

  
        //| Variables del Form |//
        var metodo = $("input[name='metodo_prenez']:checked").val();
        var tgesta = $('#tgesta').val();
        var tsecado = $('#tsecado').val();
        var serie  = $('#serie').val();
        var fnac   = $('#fnac').val();
        var edad   = $('#edad').val();
        var raza   = $('#raza').val();
        var pesoactual  = $('#pesoactual').val();
        var condicorp   = $('#condicorp').val();
        var fecus       = $('#fecus').val();
        var fecup       = $('#fecup').val();
        var ier       = $('#ier').val();
        var ida       = $('#ida').val();
        var festipre       = $('#festipre').val();
        var faprosecado     = $('#faprosecado').val();
        var faproparto      = $('#faproparto').val();
        var fecharegistro   = $('#fecharegistro').val();
        var diaprenez       = $('#diaprenez').val();
        var mesesprenez     = $('#mesesprenez').val();

        //Variables del registro anterior
        var serie_a           = _prenez[0].serie;
        var fecharegistro_a   = _prenez[0].fregp;
        var diaprenez_a       = _prenez[0].dias_prenez;
        var mesesprenez_a     = _prenez[0].mesespre;
        var estemporada_a     = _prenez[0].estemporada;

        /*Se crea esta condicion ya que al pasar un valor null rechaza el ajax*/  

        if(_prenez[0].dias_prenez == null){
            diaprenez_a =  Math.round(_prenez[0].mesespre*30,0);
        } 

        if(_prenez[0].mesespre == null){
            mesesprenez_a =  Math.round(_prenez[0].dias_prenez/30,0);
        }

        $.ajax({
          type:'POST',
          url:"{{ route('prenez_auto_ft.crear',[$finca->id_finca, $series->id]) }}",
          data: {metodo, tgesta, tsecado, serie, fnac, edad, raza, pesoactual, condicorp,
                 fecus, fecup, ier, ida, festipre, faprosecado, faproparto, fecharegistro,
                 diaprenez, mesesprenez, serie_a, fecharegistro_a, diaprenez_a, mesesprenez_a,
                 estemporada_a,
                 _token: _token  
          },
          success:function(e){
            //$('#respuesta').html(data).fadeIn();
            window.location.reload();
            if (e==1){
              alert('Agregado con Exito'); 
            } else {
             // alert('Fallo el Server');
            }
          }
        });
        return false;
      }
    })
    }); 
  </script> 
   

   @if (session('info')=='prenez')
      <script>
        Swal.fire({
        text:'Esta Intentando registra un Parto que no tiene registro de preñez',
        icon: 'info',
        title:'¡Registro de Parto!'
      })
      </script>
   @endif
   @if (session('infoser')=='ok')
      <script>
        Swal.fire({
        text:'Este Registro de Preñez no tiene un Servicio Registrado',
        icon: 'error',
        title:'¡Registro de Preñez Sin Servicio Previo!'
      })
      </script>
   @endif
   @if(session('prenez')=='tempactiva')
      <script>
        Swal.fire({
        title: '¡Serie en Temporada de Monta Activa!',
        text:  'No se puede registrar una preñez por esta vía, ya que esta serie está en una temporada de Monta que no se ha cerrado',
        icon:  'info'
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

    $('.form-trans').submit(function(e){
  
      var fecus = new Date(document.getElementById('fecus').value);    
      var fecharegistro = new Date(document.getElementById('fecharegistro').value);
      
      if (fecus > fecharegistro) {
        e.preventDefault();
        Swal.fire({
        text:'La Fecha "Último Servicio" no puede ser posterior a la fecha "Registro" del servicio',
        icon: 'error',
        title:'¡Rango de Fecha No valido!'
        })
      }
    }); 
    
    </script>  

    @if(session('prenez')=='noregistro')
      <script>
        Swal.fire({
          title: '¡Preñez Sin Servicio Registrado!',
          text:  'Está intentando registrar una preñez con Inseminación Artificial y la serie no posee Servicio Registrado. ¡Por favor! Realice un nuevo Registro de Servicio antes de continuar',
          icon:  'info',
        })
      </script>
  @endif
  @if(session('msj_t')=='tG')
  <script>
      Swal.fire({
      title: '¡Tiempos de Gestación!',
      text:  'Finca sin Tiempo de Gestación , ¡Valla! a la Sección Variables de Control y Agregue un Valor.  ',
      icon:  'info'
      })
  </script>
@endif  


@stop
