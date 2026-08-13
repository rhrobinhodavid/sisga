@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<!--Boton de Volver -->
<div class="row">
  <div class="col my-3">
    <a href="{{route('operation_prenez',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left text-primary"></i></a>
  </div>
</div>
<!--/.Volver -->

<!--Creamos el Buscador de Series --> 

<div class="row">
	<div class="col-8">
		<fieldset class="block-fieldset">
			<form method="GET" action="{{route('view_op_prenez_register',[$finca->id_finca])}}" role="search"  class="form-trans">	
				<div class="row">
					<div class="col-6 my-3">
					<div class="input-group mb-2 ">
					  <input type="text" class="form-control" name ="serie" id="serie" placeholder="Buscar serie o número de chip" aria-label="Buscar Serie" aria-describedby="button-addon2">
					  <button class="btn btn-outline-secondary" type="submit" id="button-addon2"><i class="fas fa-search"></i></button>
					</div>					
					</div>
				</div>
			</form>
		</fieldset>
	</div>
</div>
<!--/End. Buscador--> 
<form method="POST" action="{{route('save_op_prenez_register',[$finca->id_finca])}}" class="form-trans">    
@csrf
<!-- Campos de referencias -->
<div class="row">
	<div class="col my-2">
		<fieldset class="block-fieldset">
			@foreach($vientres as $vientre)
				<div class="row">
				<div class="col my-2 mb-2 oculto">
					<div class="input-group flex-nowrap">
					  <span class="input-group-text title-filed" id="addon-wrapping">idSerie</span>
					  <input type="text" class="form-control" name="idserie" id="idserie" placeholder="Id Serie" aria-label="serie" aria-describedby="addon-wrapping" readonly value="{{$vientre->id}}">
					</div>
				</div>
					
				<div class="col my-2 mb-2">
					<div class="input-group flex-nowrap">
					  <span class="input-group-text title-filed" id="addon-wrapping">Serie</span>
					  <input type="text" class="form-control" name="serie" id="serie" placeholder="Serie" aria-label="serie" aria-describedby="addon-wrapping" readonly value="{{$vientre->serie}}">
					</div>
				</div>
				<div class="col my-2 mb-2">
					<div class="input-group flex-nowrap">
					  <span class="input-group-text title-filed" id="addon-wrapping">Edad</span>
					  <input type="text" class="form-control" name="edad" id="edad" placeholder="Edad" aria-label="edad" aria-describedby="addon-wrapping" readonly value="{{$vientre->edad}}">
					</div>
				</div>
				<div class="col my-2 mb-2">
					<div class="input-group flex-nowrap">
					  <span class="input-group-text title-filed" id="addon-wrapping">Tipología</span>
					  <input type="text" class="form-control" name="tipologia" id="tipologia" placeholder="Tipología" aria-label="tipologia" aria-describedby="addon-wrapping" readonly value="{{$vientre->tipo}}">
					</div>
				</div>
				<div class="col my-2 mb-2">
						<div class="input-group flex-nowrap">
					  <span class="input-group-text title-filed" id="addon-wrapping">Peso Actual</span>
					  <input type="number" class="form-control" name="pesoactual" id="pesoactual" placeholder="Peso actual" aria-label="pesoactual" aria-describedby="addon-wrapping" readonly value="{{$vientre->pesoactual}}">
					</div>
				</div>
				</div>

				<div class="row">
				<div class="col my-2 mb-2">
					<div class="input-group flex-nowrap">
					  <span class="input-group-text title-filed" id="addon-wrapping">Último Servicio</span>
					  <input type="date" class="form-control" name="fecus" id="fecus" placeholder="Último Servicio" aria-label="ultservicio" aria-describedby="addon-wrapping" readonly value="{{$vientre->fecus}}">
					</div>
				</div>
				<div class="col my-2 mb-2">
					<div class="input-group flex-nowrap">
					  <span class="input-group-text title-filed" id="addon-wrapping">Último Parto</span>
					  <input type="date" class="form-control" name="ultparto" id="ultparto" placeholder="Último Parto" aria-label="ultparto" aria-describedby="addon-wrapping" readonly value="{{$vientre->fecup}}">
					</div>
				</div>
				
				<div class="col my-2 mb-2">
					<div class="input-group flex-nowrap">
					  <span class="input-group-text title-filed" id="addon-wrapping">F. Estimada Preñez</span>
					  <input type="date" class="form-control" name="festipre" id="festiprenez" placeholder="Fecha Estimada Preñez" aria-label="festipre" aria-describedby="addon-wrapping" readonly>
					</div>
				</div>
				

				<div class="col-4 my-2 mb-2">
					<div class="input-group">
						<span class="input-group-text title-filed">F. Aproximada Parto</span>
						<input type="date" aria-label="First name" class="form-control" name="fapropartoini" id="fapropartoini"   value ="" readonly>
						<input type="date" aria-label="Last name" class="form-control" name="fapropartofin" id="fapropartofin"  value ="" readonly>
					</div>
				</div>

				<div class="col-4 my-2 mb-2 oculto">
					<div class="input-group">
						<span class="input-group-text title-filed">F. Aproximada Parto</span>
						<input type="text" aria-label="First name" class="form-control" name="faproparto" id="faproparto"   value ="" readonly>
					</div>
				</div>

				</div>
			@endforeach
		</fieldset>
	</div>
</div>

<div class="row">
	<div class="col">
	  <div class="card">
	  	<div class="card-body">
	  		<!-- Campos de registros-->
			<div class="row">
				<div class="col">
					<fieldset class="block-fieldset">
			
					<div class="row">

						<div class="col oculto">
							<label class="col-form-label oculto">tgesta:</label>
							<input class="form-control oculto" id="tgesta"  type="text" name="tgesta" readonly="true" value="{{$tgesta}}">   
						</div>

						<div class="col my-2 mb-2">
							<div class="input-group flex-nowrap">
							<span class="input-group-text title-filed" id="addon-wrapping">Meses Probable de Preñez</span>
							<input type="number" class="form-control" name="mesesprenez" id="mprenez" placeholder="Meses Preñez" aria-label="mesesprenez" aria-describedby="addon-wrapping" min="1" max="9" step="any">
							</div>
						</div>	

						<div class="col my-2 mb-2">
							<div class="input-group flex-nowrap">
								<span class="input-group-text title-filed" id="addon-wrapping">Fecha Registro</span>
								<input type="date" class="form-control" name="fecreg" id="fecreg" placeholder="Fecha Registro" aria-label="fecreg" aria-describedby="addon-wrapping" min="1980-01-01" max="{{$fechaHoy}}">
							</div>
						</div>
					</div>
					</fieldset>
				</div>
			</div>
			<!-- /End. Campo de Registros-->
	  	</div>

	  	<div class="card-footer clearfix">
	  		<div class="row">
	  			<div class="col">
            <button type="submit" class="btn alert-success float-right btn-sm" title="Registrar"><i class="far fa-save"></i> Registrar</button>
          </div>
	  		</div>
	  	</div>
	  </div>
	</div>  <!-- /End. Col-->
</div>

</form>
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

 

    <script> console.log('Hi!'); </script>
    <script type="text/javascript">
      $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
      $(".alert-dismissible").alert('close');
    });
    </script>
      {!! Html::script('js/jquery-3.5.1.min.js')!!}
      {!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}
      {!! Html::script('js/bootstrap-tagsinput.min.js')!!}
      {!! Html::script('js/metodos.js')!!} 
      {!! Html::script('js/dropdown.js')!!} 
      {!! Html::script('js/sweetalert2.js')!!} 
      
    @if(Session::has('prenez'))  
    
      <script>

      	// Obtenemos los parametros de la salida vienen del controlador
      	var serie = '{{ Session::get('prenez') }}';
        Swal.fire({
	        text:'Está intentando crear un registro de preñez a un vientre que posee una preñez activa',
	        icon: 'info',
	        title:'Serie '+serie+' ya posee un registro de preñez'
	      })
      </script>
	@endif 
	
 	@if (session('serie')=='noexiste')
      <script>
        Swal.fire({
	        text:'El número de serie que intenta buscar no está registrado o no existe',
	        icon: 'info',
	        title:'¡Oops, Algo no está bien!'
	      })
      </script>
	@endif

		
   	@if (session('mensaje')=='search')
      <script>
        Swal.fire({
	        text:'Está intentando buscar una serie por dos identificadores únicos, se sugiere utilizar un sólo campo para la búsqueda',
	        icon: 'info',
	        title:'¡Busqueda equivocada!'
	      })
      </script>
	@endif  

		@if (session('sin')=='tipo')
      <script>
        Swal.fire({
	        text:'Debe seleccionar que tipo de Peso desea registrar General o Destete',
	        icon: 'info',
	        title:'Registro de peso sin Tipo'
	      })
      </script>
		@endif  

	


		@if (session('sin')=='fecha')
      <script>
        Swal.fire({
	        text:'Debe seleccionar una fecha de registro, éste campo es de caracter obligatorio ',
	        icon: 'info',
	        title:'Registro de Preñez sin fecha de registro'
	      })
      </script>
		@endif  

		@if (session('sin')=='meses')
      <script>
        Swal.fire({
	        text:'Se detectó que está intentando crear un registro de preñez para un animal sin indicar el tiempo de preñez',
	        icon: 'info',
	        title:'Campo Mes (es) de Preñez vacío '
	      })
      </script>
		@endif

		@if (session('update')=='ok')
      <script>
        Swal.fire({
	        text:'Registro (s) de peso (s) realizado (s) Satisfactoriamente',
	        icon: 'success',
	        title:'Registro (s) de Peso (s)'
	      })
      </script>
		@endif

   	@if (session('mensaje')=='error')
      <script>
        Swal.fire({
	        text:'Valide nuevamente los parámetros introducidos o consulte con su administrador',
	        icon: 'error',
	        title:'Algo inesperado ha ocurrido'
	      })
      </script>
		@endif

    <script>
      $(document).on("click", ".form-delete" ,function () {

        var id  = $(this).attr('data-item-id');  
        var _token = $("input[name=_token]").val();

        //url_data = 
        Swal.fire({
          title:'¿Está seguro que desea Eliminar el Registro?',
          text:"Este cambio es irreverible",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Eliminar',
          cancelButtonText: 'Cancelar',
          allowOutsideClick: false
        }).then((result)=>{
            if (result.value){
              $.ajax({
                type:'POST',
                
                url:"",
                data: {id, 
                      _token: _token  
                },
                success:function(e){
                  window.location.reload();
                  if(e){
                    Swal.fire({
                      title: '¡Eliminado!',
                      text:  'Registro Eliminado Satisfactoriamente',
                      icon:  'success',
                      allowOutsideClick: false
                    })  
                  }else{
                    Swal.fire({
                      text:'Está siendo usado por otro recurso',
                      icon: 'error',
                      title:'¡No Eliminado!',
                      allowOutsideClick: false
                    })
                  }
                }
              });
            }
          })
      }); 
    </script> 

    <script>
        
      $('.form-ejecutar').submit(function(e){
        e.preventDefault();
        Swal.fire({
        title:'¿Está seguro que desea ejecutar este proceso automático?',
        text:"Este proceso automático realizará cambios irreveribles en el sistema",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ejecutar',
        cancelButtonText: 'Cancelar'
      }).then((result)=>{
        if (result.value){
          this.submit();
        }
      })
      }); 

    </script>     
       
   	<script>
   		let tipopeso = $('input[name="tipo_peso"]:checked').val();

			if (tipopeso=="PG"){
			   $("#pesotipo").val(tipopeso); 
			      $("#pesotipo1").val(tipopeso);  
			} else if(tipopeso=="PD"){
			   $("#pesotipo").val(tipopeso); 
			      $("#pesotipo1").val(tipopeso);  
			}

			$('#tipo_peso2').on('click', function(){
    			var tipopeso = $("#tipo_peso2").val();
			     $("#pesotipo").val(tipopeso);
			     $("#pesotipo1").val(tipopeso); 
			});

			$('#tipo_peso1').on('click', function(){
    			var tipopeso = $("#tipo_peso1").val();
			     $("#pesotipo").val(tipopeso); 
			     $("#pesotipo1").val(tipopeso); 
			});

		


 	</script>  

	<script> 
	
	$('#fecreg').on('change',function(){
	
		var _dapi = @json($dapi);
		var _dapf = @json($dapf);

		var fechaR  = new Date(document.getElementById('fecreg').value);		
		var mesesP  = (document.getElementById('mprenez').value)*30;

		var tgesta  = document.getElementById('tgesta').value;
	
		var contdia = parseInt(mesesP);
		//Con esto calculamos en este mismo procedimiento la fecha aproximada de preñez        
		fechaR.setDate(fechaR.getDate() - contdia);
		var fecprenez = fechaR.toJSON().slice(0,10); 
		
		$("#festiprenez").val(fecprenez);  

		// Calculamos ahora el tiempo aproximado de parto
		var fprenezini = new Date(document.getElementById('festiprenez').value);  
		var fprenezfin = new Date(document.getElementById('festiprenez').value);      
		var fprenez = new Date(document.getElementById('festiprenez').value);

		var daysini = parseInt(_dapi);
		var daysfin = parseInt(_dapf);
		var days = parseInt(tgesta);

		fprenezini.setDate(fprenezini.getDate() + daysini);
		fprenezfin.setDate(fprenezfin.getDate() + daysfin);

		fprenez.setDate(fprenez.getDate() + days);


		var fechaproxpartoini = fprenezini.toJSON().slice(0,10);
		var fechaproxpartofin = fprenezfin.toJSON().slice(0,10);

		var fechaproxparto = fprenez.toJSON().slice(0,10);


		$("#fapropartoini").val(fechaproxpartoini);
		$("#fapropartofin").val(fechaproxpartofin);

		$("#faproparto").val(fechaproxparto);


	});

	</script>
 	<script> 

 		$('#mprenez').on('change',function(){
    	
    		// Si se cambia la fecha de registro debe cambiar la fecha estimada de prenez y aproximada de parto, segun los meses. 
 				var fechaR  = new Date(document.getElementById('fecreg').value);
 				var mesesP  = (document.getElementById('mprenez').value)*30;
 				var tgesta  = document.getElementById('tgesta').value;
    		
    		// Calculamos 
 				var contdia = parseInt(mesesP); 
			//Con esto calculamos en este mismo procedimiento la fecha aproximada de preñez        
			fechaR.setDate(fechaR.getDate() - contdia);
			var fecprenez = fechaR.toJSON().slice(0,10); 
    		
    		$("#festiprenez").val(fecprenez);  

    		// Calculamos ahora el tiempo aproximado de parto
    		var fprenez = new Date(document.getElementById('festiprenez').value);    
    		var days = parseInt(tgesta);

    		fprenez.setDate(fprenez.getDate() + days);
    		var fechaaproxparto = fprenez.toJSON().slice(0,10);
            $("#faproparto").val(fechaaproxparto);
				
				});

 	
 	</script>
 		

@stop
