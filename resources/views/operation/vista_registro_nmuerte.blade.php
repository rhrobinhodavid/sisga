@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<!--Boton de Volver -->
<div class="row">
  <div class="col my-3">
    <a href="{{route('operation_nmuerte',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left text-primary"></i></a>
  </div>
</div>
<!--/.Volver -->

<!-- row para los selectores -->
<div class="row">
	<div class="col">
		  
	</div>
</div>

<!-- Form 0 Buscador -->
  <form method="GET" action="{{ route('view_op_nmuerte_register', $finca->id_finca) }}" role="search"  class="form-trans">
    	<div class="row">
		    	<div class="col-6  my-2">
		        <fieldset class="block-fieldset">
		            <div class="row">
		                <div class="col my-4 mb-2">

		                	<div class="input-group mb-3">
											  <input type="text" class="form-control" aria-label="Recipient's username" aria-describedby="basic-addon2" id="buscaserie" name="serie" placeholder="Ingresa # de Serie o Chip" data-role="tagsinput">
											  <button class="btn btn-outline-secondary" type="submit" id="button-addon2"><i class="fas fa-search"></i></button>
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
          <form method="POST" action="{{route('save_op_nmuerte_register',[$finca->id_finca])}}" class="form-trans">    
          @csrf
          <div class="card-body table-responsive p-0" style="height: 300px;"">
            <div class="row">
              <div class="col">

                <fieldset class="block-fieldset my-2">
                  <div class="row">
                    <table class="table table-head-fixed text-nowrap">
							        <thead>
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
                        <th scope="col" style="width: 8%;text-align: center;">Sexo</th>
                        <th scope="col" style="width: 8%;text-align: center;">C. Mad</th>
                        <th scope="col" style="width: 8%;text-align: center;">C. Pad</th>
                        <th scope="col" style="width: 8%;text-align: center;">C. Paj</th>
                        <th scope="col" style="width: 12%;text-align: center;">Tipología</th>
                        <th scope="col" style="width: 8%;text-align: center;">Edad</th>
                        <th scope="col" style="width: 8%;text-align: center;">P. Ini</th>
                        <th scope="col" style="width: 8%;text-align: center;">P. act</th>
                        <th scope="col" style="width: 8%;text-align: center;">Lote</th>   
                      	</tr>
                   		</thead>
							        <tbody>
							            @foreach($series as $item)
							            <tr>
                        <td style="width: 5%;text-align: center;">
                          <div class="form-check">        
                            <input 
                              class="form-check-input idserie" 
                              type="checkbox" 
                              value="{{ $item->id }}" id="{{ $item->id }}"
                              name="id[]">
                          </div>  
                        </td>
                        <td style="width: 8%;text-align: center;">
                          {{ $item->serie }}
                        </td>
                         <td style="width: 8%;text-align: center;">
                          {{ $item->chipt_id}}
                        </td>
                        <td style="width: 8%;text-align: center;">
                          {!! $item->sexo?"Macho":"Hembra" !!}  
                        </td>
                        <td style="width: 8%;text-align: center;">
                          {{ $item->codmadre}}
                        </td>
                        <td style="width: 8%;text-align: center;">
                          {{ $item->codpadre}}
                        </td>
                        <td style="width: 8%;text-align: center;">
                         {{ $item->pajuela}}
                        </td>
                        <td style="width: 12%;text-align: center;">
                          {{ $item->tipo }}
                        </td>
                        <td style="width: 8%;text-align: center;">
                          {{ $item->edad }}
                        </td>
                        <td style="width: 8%;text-align: center;">
                           {{ $item->pesoi }}
                        </td>
                        <td style="width: 8%;text-align: center;">
                          {{ $item->pesoactual }}
                        </td>
                        <td style="width: 8%;text-align: center;">
                          {{ $item->nombrelote }}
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
                    <label class="col-form-label title-filed">Motivo</label>
                    <select class="form-select" aria-label="Default select example" name="motivo">
                    	
										  <option value="{{$motivoSalida->nombremotivo}}" selected >{{$motivoSalida->nombremotivo}}</option>
									
										</select>    
                  <!--/.End -->
              </div>
              <div class="col-3 my-2 mb-2">
                    <label class="title-filed">Fecha de Registro</label>
                    <div class="input-group mb-2">
                        <input type="date" id="freg" name="freg" class="form-control" min="1980-01-01" max="{{$fechaHoy}}" aria-label="freg" aria-describedby="basic-addon2">  
                    </div>    
              </div>
              <div class="col my-2 mb-2">
                    <label class="title-filed">Observación</label>
                    <div class="input-group mb-2">
                        <input type="text" id="obser" name="obser" class="form-control" placeholder="Escriba una obsdervación (Opcional)" aria-label="freg" aria-describedby="basic-addon2">  
                    </div>    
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
	        text:'Debe seleccionar una fecha de registro de salida, campo es de caracter obligatorio ',
	        icon: 'info',
	        title:'Notificación de Muerte sin fecha de registro'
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
 			$('.bootstrap-tagsinput').addClass('input-width');
 		</script>


@stop
