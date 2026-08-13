@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<!--Boton de Volver -->
<div class="row">
  <div class="col my-3">
    <a href="{{route('rg_operation',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left text-primary"></i></a>
  </div>
</div>
<!--/.Volver -->

<!-- row para los selectores -->
<div class="row">
	<div class="col">
		  <fieldset class="block-fieldset">
	        <div class="form-check form-check-inline  my-2  mb-2">
	          <input class="form-check-input" type="radio" value="PG" name="tipo_peso" id="tipo_peso2" checked>
		          <label class="form-check-label title-filed" for="tipo_peso2">Peso General
	            </label>
	        </div>

	        <div class="form-check form-check-inline  my-2  mb-2">
            <input class="form-check-input" type="radio" value="PD" name="tipo_peso" id="tipo_peso1"
            {!!$operador=="PD"? "checked":" " !!} >
            <label class="form-check-label title-filed" for="tipo_peso1">
              Peso de Destete
            </label>
          </div>
	    </fieldset> 
	</div>
</div>

<!-- Form 0 Buscador -->
  <form method="GET" action="{{ route('view_operation_register', $finca->id_finca) }}" role="search"  class="form-trans">
    	<div class="row">
		    	<div class="col  my-2">
		        <fieldset class="block-fieldset">
		            <div class="row">
		            		<div class="col my-2 mb-2 oculto">
		                    <!--Campos para el registro de pesos general -->
		                      <label class="col-form-label title-filed">Tipo de Peso</label>
		                      <input class="form-control" id="pesotipo" type="text" name="pesotipo" placeholder="Serie" value="">    
		                    <!--/.End -->
		                </div>
		                <div class="col my-2 mb-2">
		                    <!--Campos para el registro de pesos general -->
		                        <label class="col-form-label title-filed">Serie</label>
		                      <input class="form-control" id="buscaserie" type="text" name="serie" placeholder="Serie" value="{{ old('serie') }}"  data-role="tagsinput">    
		                    <!--/.End -->
		                </div>
		                <div class="col my-2 mb-2">
		                    <label class="col-form-label title-filed">Chip N°</label>
		                	<input type="text" name="chiptid" id="chiptid" class="form-control float-right" placeholder="Buscar N° de Chip" data-role="tagsinput">
		                </div>
		                <div class="col my-2 mb-2">
		                    <label class="col-form-label title-filed">Código Madre</label>
		              			<input class="form-control" id="codmadre" type="text" name="codmadre" placeholder="Código Madre" value="{{ old('serie') }}">
		                </div>
		                <div class="col my-2 mb-2">
		                    <div class="form-group">
							              <button type="submit" class="btn alert-success float-left btn-ver" title="Buscar"><i class="fas fa-search"></i></button>
							          </div>
		                </div>
		            </div>
		        </fieldset>
		    	</div>
			</div>
  </form>	
<!-- Form para proporcionar los pesos -->

<div class="row">
      <div class="col-md-12 my-4">
        <div class="card">
          <form method="POST" action="{{route('save_operation_register',[$finca->id_finca])}}" class="form-trans">    
          @csrf
          <div class="card-body table-responsive p-0" style="height: 300px;"">
            <div class="row">
              <div class="col">

                <fieldset class="block-fieldset my-2">
                  <div class="row">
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
                </fieldset>
              </div>
            </div> 
          </div> <!--./card -->

          <div class="card-footer clearfix">
            <div class="row">
            	<div class="col my-2 mb-2 oculto">
                  <!--Campos para el registro de pesos general -->
                    <label class="col-form-label title-filed">Tipo de Peso</label>
                    <input class="form-control" id="pesotipo1" type="text" name="pesotipo1" placeholder="Serie" value="">    
                  <!--/.End -->
              </div>
              <div class="col-3 my-2 mb-2">
                    <label class="title-filed">Fecha de Pesaje</label>
                    <div class="input-group mb-2">
                        <input type="date" id="freg" name="freg" class="form-control" min="1980-01-01" max="{{$fechaHoy}}" aria-label="freg" aria-describedby="basic-addon2">  
                    </div>    
              </div>
              <div class="col-3 my-2">
                    <label class="col-form-label title-filed" id="lotedestinolabel">Lote Destino</label>
                      <select class="form-select width-field" id="lotedestino" name="lotedestino" aria-label="select example">
                        <option value="" selected>Seleccione una Opción</option>
                        @foreach($lote as $item)
                          <option value="{{$item->nombre_lote}}">{{$item->nombre_lote}}</option>
                        @endforeach
                      </select>    
                  </div>
         

	            <div class="col my-4">
	              <button type="submit" class="btn alert-success float-right btn-sm" title="Registrar"><i class="far fa-save"></i> Registrar</button>
	              
	            </div>
          </div>  
          </div>
        </form> 


        </div>
      </div>
    </div>

<!-- -->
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
	        text:'Debe seleccionar una fecha de registro de peso, campo es de caracter obligatorio ',
	        icon: 'info',
	        title:'Registro de peso sin fecha de registro'
	      })
      </script>
		@endif  

		@if (session('sin')=='lote')
      <script>
        Swal.fire({
	        text:'Debe seleccionar un lote de destino para los registros de pesos de destetes',
	        icon: 'info',
	        title:'Registro de peso de destete  sin lote de destino'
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
      $('#buscaserie').tagsinput({
        maxTags: 7
      });

      $('#chiptid').tagsinput({
        maxTags: 7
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


@stop
