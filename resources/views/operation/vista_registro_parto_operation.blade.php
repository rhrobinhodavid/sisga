@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<!--Boton de Volver -->
<div class="row">
  <div class="col my-3">
    <a href="{{route('admin',$finca->id_finca)}}" class="btn btn-default" title="Volver"><i class="fas fa-solid fa-arrow-left text-primary"></i></a>
  </div>
  @if(Gate::check('haveaccess','operation.reproduccion.create'))
  <div class="col my-3">
  	 <a href="{{route('view_op_parto_register',$finca->id_finca)}}" class="btn btn-primary float-right" title="Crear Registro"><i class="fas fa-solid fa-plus"></i> Registro de Parto</a>
  </div>
  @endif
</div>
<!--/.Volver -->

<div class="row">
  <div class="col-12">
   
    <div class="card">
      <div class="card-header">
        <div class="row">
          <div class="col">
            @foreach($operationsProcess->countBy('status') as $key => $value)
              @if($key=="0")
                <span data-toggle="tooltip" title="{{$value}} Registro (s) pendientes por procesar" class="badge badge-danger">  {{$value}}
                </span>
              @endif
            @endforeach
          </div>
          <div class="col-3">
            <form method="GET" action="{{route('operation_parto',[$finca->id_finca])}}" role="search">
            <div class="card-tools search-table">
                <div class="input-group input-group-sm">
                  <input type="text" name="serie" id="buscaserie" class="form-control float-right" placeholder="Buscar serie..." data-role="tagsinput">
                    <div class="input-group-append">
                      <button type="submit" class="btn btn-outline-secondary"><i class="fas fa-search"></i></button> 
                    </div>
                </div>
            </div>
          </form> 
          </div>

        </div>
      </div>

    <form action="{{route('autoop_parto.ejecutar',[$finca->id_finca]) }}" class="d-inline form-ejecutar" method="POST">
    @csrf 
    <!-- /.card-header -->
    <div class="card-body table-responsive p-0" style="height:375px">
        <table class="table table-hover text-nowrap">
          <thead>
            <tr>
              <th colspan="2" style="text-align: center;"></th>
              <th colspan="5" style="text-align: center; background-color: #eaeaea;">DATOS VIENTRE</th>
              <th colspan="6" style="text-align: center;">CRÍA 1</th>
              <th colspan="6" style="text-align: center; background-color: #eaeaea;">CRÍA 2</th>
              <th colspan="2" style="text-align: center;">DATOS DE MUERTE</th>
              <th colspan="3" style="text-align: center; background-color: #eaeaea;"></th>
            </tr>
            <tr>
              <th style="width: 8%;text-align: center;">
              	@if(Gate::check('haveaccess','operation.approve')) 
	                <div class="form-check">        
	                  <input 
	                    class="form-check-input" 
	                    type="checkbox" 
	                    id="idselectall"
	                    title="Seleccionar Todos"
	                    name="idselectall[]">
	                </div>
                @endif
              </th>
              <th class="column-header-table" style="text-align:center;">Status</th>

              <th class="column-header-table" style="text-align:center;">Serie Madre</th>
              <th class="column-header-table" style="text-align:center;">Chip Nro.</th>
              <th class="column-header-table" style="text-align:center;">Tipología</th>
              <th class="column-header-table" style="text-align:center;">Tipo de Caso</th>
              <th class="column-header-table" style="text-align:center;">Fecha Parto</th>


              <th class="column-header-table" style="text-align:center;">Serie</th>
              <th class="column-header-table" style="text-align:center;">Chip Nro</th>
              <th class="column-header-table" style="text-align:center;">Sexo</th>
              <th class="column-header-table" style="text-align:center;">Peso Nac</th>
              <th class="column-header-table" style="text-align:center;">Lote</th>
              <th class="column-header-table" style="text-align:center;">Observación</th>

              <th class="column-header-table" style="text-align:center;">Serie</th>
              <th class="column-header-table" style="text-align:center;">Chip Nro</th>
              <th class="column-header-table" style="text-align:center;">Sexo</th>
              <th class="column-header-table" style="text-align:center;">Peso Nac</th>
              <th class="column-header-table" style="text-align:center;">Lote</th>
              <th class="column-header-table" style="text-align:center;">Observación</th>


              <th class="column-header-table" style="text-align:center;">Causa</th>
              <th class="column-header-table" style="text-align:center;">Observación</th>


              <th class="column-header-table" style="text-align:center;">Acción</th>
              <th class="column-header-table" style="text-align:center;">Fecha Creación</th>
              <th class="column-header-table" style="text-align:center;">Creado por</th>
            </tr>
          </thead>
          <tbody>
          @foreach($operationsProcess as $item)
            <tr>
                <td style="width: 8%;text-align: center;">
                @if(Gate::check('haveaccess','operation.approve')) 
                  @if(!($item->status=="1"))
                    <div class="form-check">        
                          <input 
                          class="form-check-input idserie" 
                          type="checkbox" 
                          value="{{$item->id}}" id="{{$item->id}}"
                          name="idoperation[]" onclick="inputnumber({{$item->id}})">
                    </div>
                  @endif
                @endif  

                </td>
              <td style="text-align:center;">
              	
                @if($item->status=="1")
                  <i class="fa fa-solid fa-check text-success" title="Aprobado"> APROBADO</i>
                @endif
                @if($item->status=="0")
                  <i class="fa fas fa-circle text-red" title="Pendiente"> PENDIENTE</i>
                @endif
                @if($item->status=="2") 
                  <i class="fa fa-solid fa-info text-primary" title="Revisión"> REVISIÓN</i>
                @endif
              </td>
              <td style="text-align:center;">{{$item->serie}}</td>
              <td style="text-align:center;">{{$item->chipt_id}}</td>
              <td style="text-align:center;">{{$item->tipo}}</td>
              <td style="text-align:center;">
                @if($item->caso_tipo=="PR")
                  Reg. de Preñez
                @elseif ($item->caso_tipo=="PG")
                  Reg. Peso General
                @elseif ($item->caso_tipo=="PD")
                  Reg. Peso de Destete
                @elseif ($item->caso_tipo=="PP")
                  Reg. Peso General y Preñez
                @elseif ($item->caso_tipo=="RA")
                  Reg. Aborto   
                @elseif ($item->caso_tipo=="RP")
                  Reg. Parto       
                @endif
              </td>
              <td style="text-align:center;">
                  @if( !is_null($item->fecha) )
                    {{\Carbon\Carbon::parse($item->fecha)->format('d-m-Y')}}
                  @endif
              </td>

              <!--Datos Cria 1 -->
              <td style="text-align:center;">
                {{$item->cria1}}
              </td>
              <td style="text-align:center;">
                {{$item->cria_chipt1}}
              </td>
              <td style="text-align:center;">
                @if($item->sexo1==0 && !(is_null($item->sexo1)) )
                  H
                @endif
                @if($item->sexo1==1 && !(is_null($item->sexo1)) )
                  M
                @endif
              </td>
              <td style="text-align:center;">
                {{$item->peso_nac1}}
              </td>
              <td style="text-align:center;">
                {{$item->lote}}
              </td>
              <td style="text-align:center;">
                {{$item->obser}}
              </td>
              <!--/End Cfria 1 -->

              <!--Datos Cria 1 -->
              <td style="text-align:center;">
                {{$item->cria2}}
              </td>
              <td style="text-align:center;">
                {{$item->cria_chipt2}}
              </td>
              <td style="text-align:center;">
                 @if($item->sexo2==0 && !(is_null($item->sexo2)) )
                  H
                @endif
                @if($item->sexo2==1 && !(is_null($item->sexo2)) )
                  M
                @endif
              </td>
              <td style="text-align:center;">
                {{$item->peso_nac2}}
              </td>
              <td style="text-align:center;">
                {{$item->lote}}
              </td>
              <td style="text-align:center;">
                {{$item->obser2}}
              </td>
              <!-- /.End Cria 2-->

              <!--Datos de Muerte -->
              <td style="text-align:center;">
                {{$item->causa}}
              </td>
              <td style="text-align:center;">
                {{$item->obser_muerte}}
              </td>
              <!--/.End Muerte -->

              <!--Accion -->
              <td style="text-align:center;">
                @if($item->status=="2")
                  <button type="button" class="btn btn-default btn-sm modalsal" id="{{$item->id}}" title="Editar registro" alt="Editar registro" data-bs-toggle="modal" data-bs-target="#exampleModal" data-item-id ="{{$item->id}}" 
                  data-item-idserie ="{{$item->id_serie}}" data-item-serie ="{{$item->serie}}" data-item-codmadre ="{{$item->codmadre}}" data-item-chipt_id ="{{$item->chipt_id}}" data-item-tipocaso="{{$item->caso_tipo}}" data-item-cria1="{{$item->cria1}}" data-item-cria_chipt1="{{$item->cria_chipt1}}" data-item-peso_nac1="{{$item->peso_nac1}}" data-item-sexo1="{{$item->sexo1}}" data-item-color_pelaje1="{{$item->color_pelaje1}}" data-item-condi_corp1="{{$item->condi_corp1}}" data-item-parto_morocho="{{$item->parto_morocho}}"  data-item-condi_naci="{{$item->condi_naci}}" data-item-cria2="{{$item->cria2}}" data-item-cria_chipt2="{{$item->cria_chipt2}}" data-item-peso_nac2="{{$item->peso_nac2}}" data-item-sexo2="{{$item->sexo2}}" data-item-color_pelaje2="{{$item->color_pelaje2}}" data-item-condi_corp2="{{$item->condi_corp2}}" data-item-obser2="{{$item->obser2}}" data-item-raza_crias="{{$item->raza_crias}}" data-item-obser="{{$item->obser}}" data-item-condi_naci2="{{$item->condi_naci2}}" data-item-lote="{{$item->lote}}" data-item-fecha="{{$item->fecha}}" data-item-causa="{{$item->causa}}" data-item-obser_muerte="{{$item->obser_muerte}}"><i class="fa fal fa-edit"></i>
                  </button>
                @endif  
                

                @if($item->status=="2" || $item->status=="0")
                  @if(Gate::check('haveaccess','operation.delete')) 
                    <button type="button" class="btn btn-default btn-sm form-delete" title="Eliminar registro" data-item-id="{{$item->id}}">
                        <i class="fa fa-solid fa-trash"></i>
                    </button>
                  @endif 
                @endif 
                
              </td>
              <td style="text-align:center;">
                {{\Carbon\Carbon::parse($item->created_at)->format('d-m-Y')}}
              </td>
              <td style="text-align:center;" title="{{$item->name}}">
                {{$item->sigla_user}}  {{\Carbon\Carbon::parse($item->created_at)->diffForHumans()}}
              </td>
            </tr>
          @endforeach
          </tbody>
        </table>
    </div>
      <!-- /.card-body -->
    <div class="card-footer clearfix">
      @if(Gate::check('haveaccess','operation.approve')) 
      	<div class="row">
	      	<div class="col">
	      		<div class="form-check">
						  <input class="form-check-input" type="radio" name="status" id="status1" value="1" checked>
						  <label class="form-check-label title-filed" for="status1">
						    Aprobar
						  </label>
						</div>
						<div class="form-check">
						  <input class="form-check-input" type="radio" name="status" id="status2" value="2">
						  <label class="form-check-label title-filed" for="status2">
						    Desaprobar
						  </label>
						</div>
	      	</div>
	      	<div class="col">
	      			<button type="submit" class="btn alert-success btn-sm float-right" title="Ejecutar"> 
	          		<i class="fa fa-solid fa-eject"></i> 
	          	 	EJECUTAR
	      			</button> 
	      	</div>
      	</div>
      @endif
    </form>
    </div>  

    </div>
    <!-- /.card -->
  </div>



</div>


<!-- Aquí comienza el modal -->
<form action="{{route('autooperation_parto.update',[$finca->id_finca]) }}" class="d-inline" method="POST">
@csrf
  <div class="modal fade" id="exampleModal" data-bs-backdrop="static" data-bs-keyboard="false"  tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title title-header" id="exampleModalLabel">Editar Datos</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          
        <!--Datos de lectura-->
        <div class="row">
            <div class="col my-2">
              <fieldset class="block-fieldset">

                <div class="row">

                  <div class="col my-2 mb-2 oculto">
                    <div class="input-group flex-nowrap">
                      <span class="input-group-text title-filed" id="addon-wrapping_id">id</span>
                      <input type="text" class="form-control" name="idop" id="idop" placeholder="Id Serie" aria-label="idop" aria-describedby="addon-wrapping" readonly value="">
                    </div>
                  </div>

                  <div class="col my-2 mb-2 oculto">
                    <div class="input-group flex-nowrap">
                      <span class="input-group-text title-filed" id="addon-wrapping_idSerie">id Serie</span>
                      <input type="text" class="form-control" name="id_seriemodal" id="id_seriemodal" placeholder="Id Serie" aria-label="serie" aria-describedby="addon-wrapping" readonly value="">
                    </div>
                  </div>

                  <div class="col my-2 mb-2">
                    <div class="input-group flex-nowrap">
                      <span class="input-group-text title-filed" id="addon-wrapping_serie">Serie</span>
                      <input type="text" class="form-control" name="seriemodal" id="seriemodal" placeholder="Serie" aria-label="serie" aria-describedby="addon-wrapping" readonly value="">
                    </div>
                  </div>

                   <div class="col my-2 mb-2">
                    <div class="input-group flex-nowrap">
                      <span class="input-group-text title-filed" id="addon-wrapping_serie">Chipt_id</span>
                      <input type="text" class="form-control" name="chipt_idmodal" id="chipt_idmodal" placeholder="Nro. Chip" aria-label="Chip" aria-describedby="addon-wrapping" readonly value="">
                    </div>
                  </div>


                  <div class="col my-2 mb-2">
                    <div class="input-group flex-nowrap">
                      <span class="input-group-text title-filed" id="addon-wrapping_codmadre">Código Madre</span>
                      <input type="text" class="form-control" name="codmadremodal" id="codmadremodal" placeholder="Serie" aria-label="serie" aria-describedby="addon-wrapping" readonly value="">
                    </div>
                  </div>

                </div> {{--/End. row --}}

              </fieldset>

            </div>
        </div>
        <!--/End. Datos de lectura -->
        {{--Condicion de parto--}}
        <div class="row">
            <div class="col-6 my-2">
              <label class="title-filed">Condición de parto</label>
              <fieldset class="block-fieldset">
                <div class="row">
                  <div class="col my-2 mb-2">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="" name="partomorocho" id="partomorocho">
                      <label class="form-check-label title-filed" for="partomorocho">
                        ¿Parto Morocho?
                      </label>
                    </div>
                  </div>
                </div> {{--/End. row --}}
              </fieldset>
            </div>
        </div>

        {{--Tipo de Nacimiento --}}
        <div class="row">
            <div class="col">
              
              <fieldset class="block-fieldset">
                <div class="row">
                  <div class="col my-2 mb-2">
                    <label class="title-filed mr-4">Primera Cría:</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="condinac" id="condinac1" value="1" checked>
                        <label class="form-check-label title-filed" for="condinac1">
                          Vivo
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="condinac" id="condinac2" value="0">
                        <label class="form-check-label title-filed" for="condinac2">
                          Muerto
                        </label>
                    </div>
                    </div>
                </div>
              </fieldset>
            </div>
        </div>
        
        <!-- Form de Cria 1 Viva -->
        <div class="row">
          <div class="col mb-2" id="primeracria">
          
            <fieldset class="block-fieldset">
              <div class="row">
                <div class="col my-2 mb-2">
                  <div class="input-group flex-nowrap">
                    <span class="input-group-text title-filed" id="addon-wrapping">Cría 1</span>
                    <input type="text" class="form-control" name="cria1" id="cria1" placeholder="Nro. de Serie" aria-label="serie" aria-describedby="addon-wrapping" value="">
                  </div>
                </div>
                <div class="col my-2 mb-2">
                  <div class="input-group flex-nowrap">
                    <span class="input-group-text title-filed" id="addon-wrapping">Nro. Chip</span>
                    <input type="text" class="form-control" name="cria_chipt1" id="cria_chipt1" placeholder="Nro. de Serie" aria-label="serie" aria-describedby="addon-wrapping" value="">
                  </div>
                </div>
                <div class="col my-2 mb-2">
                    <div class="input-group mb-3">
                      <label class="input-group-text title-filed" for="causa">Sexo</label>
                      <select class="form-select" id="sexo1" name="sexo1">
                        
                        <option value="0">Hembra</option>
                        <option value="1" >Macho</option>
                      </select>
                    </div>
                </div>
              </div>

              <div class="row">
                <div class="col my-2 mb-2">
                  <div class="input-group mb-3">
                      <label class="input-group-text title-filed" >Condición Corporal</label>
                      <select class="form-select" id="condicorp1" name="condicorp1">
                        
                        @foreach($condicionCorp as $item)
                          <option value="{{$item->nombre_condicion}}">{{$item->nombre_condicion}}</option>
                        @endforeach
                      </select>
                  </div>
                </div>
                <div class="col my-2 mb-2">
                  <div class="input-group mb-3">
                      <label class="input-group-text title-filed" >Color del Pelaje</label>
                      <select class="form-select" id="color_pelaje1" name="color_pelaje1">
                        
                        @foreach($colorPelaje as $item)
                          <option value="{{$item->nombre}}">{{$item->nombre}}</option>
                        @endforeach
                      </select>
                  </div>
                </div>
                <div class="col my-2 mb-2">
                  <div class="input-group flex-nowrap">
                    <span class="input-group-text title-filed" id="addon-wrapping">Peso al Nacer</span>
                    <input type="number" class="form-control" name="peso_nac1" id="peso_nac1" placeholder="Peso Nac" aria-label="peso_nac1" aria-describedby="addon-wrapping" min="0" value="">
                  </div>
                </div>
              </div>

               <div class="row">
                <div class="col my-2 mb-2">
                  <div class="input-group flex-nowrap">
                    <span class="input-group-text title-filed" id="addon-wrapping">Observación</span>
                    <input type="text" class="form-control" name="obser" id="obser" placeholder="Observación Cría " aria-label="obser" aria-describedby="addon-wrapping"  value="">
                  </div>
                </div>
              </div>

            </fieldset>    
          </div>
        </div>
        <!-- /end.Form de Cria 1 Viva -->

        {{--Tipo de Nacimiento Segunda Cria--}}
        <div class="row">
          <div class="col condinaccria2"> 
            <fieldset class="block-fieldset">
              <div class="row">
                <div class="col my-2 mb-2">
                  <label class="title-filed mr-4">Segunda Cría:</label>
                  <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="condinac2" id="condinac21" value="1">
                      <label class="form-check-label title-filed" for="condinac2">
                        Vivo
                      </label>
                  </div>
                  <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="condinac2" id="condinac22" value="0">
                      <label class="form-check-label title-filed" for="condinac2">
                        Muerto
                      </label>
                  </div>
                  </div>
              </div>
            </fieldset>
          </div>
        </div>

        <!-- Form de Cria 2 Viva -->
        <div class="row">
          <div class="col mb-2 segundacria">
            <fieldset class="block-fieldset">
              <div class="row">
                <div class="col my-2 mb-2">
                  <div class="input-group flex-nowrap">
                    <span class="input-group-text title-filed" id="addon-wrapping">Cría 2</span>
                    <input type="text" class="form-control" name="cria2" id="cria2" placeholder="Nro. de Serie" aria-label="serie" aria-describedby="addon-wrapping" value="">
                  </div>
                </div>
                <div class="col my-2 mb-2">
                  <div class="input-group flex-nowrap">
                    <span class="input-group-text title-filed" id="addon-wrapping">Nro. Chip</span>
                    <input type="text" class="form-control" name="cria_chipt2" id="cria_chipt2" placeholder="Nro. de Serie" aria-label="serie" aria-describedby="addon-wrapping" value="">
                  </div>
                </div>
                <div class="col my-2 mb-2">
                    <div class="input-group mb-3">
                      <label class="input-group-text title-filed" for="causa">Sexo</label>
                      <select class="form-select" id="sexo2" name="sexo2">
                        <option value="" selected>Seleccione una Opción</option>
                        <option value="0">Hembra</option>
                        <option value="1" >Macho</option>
                      </select>
                    </div>
                </div>
              </div>
              <div class="row">
                <div class="col my-2 mb-2">
                  <div class="input-group mb-3">
                      <label class="input-group-text title-filed" >Condición Corporal</label>
                      <select class="form-select" id="condicorp2" name="condicorp2">
                        <option value="" selected>Seleccione una opción</option>
                        @foreach($condicionCorp as $item)
                          <option value="{{$item->nombre_condicion}}">{{$item->nombre_condicion}}</option>
                        @endforeach
                      </select>
                  </div>
                </div>
                <div class="col my-2 mb-2">
                  <div class="input-group mb-3">
                      <label class="input-group-text title-filed" >Color del Pelaje</label>
                      <select class="form-select" id="color_pelaje2" name="color_pelaje2">
                        <option value="" selected>Seleccione una opción</option>
                        @foreach($colorPelaje as $item)
                          <option value="{{$item->nombre}}">{{$item->nombre}}</option>
                        @endforeach
                      </select>
                  </div>
                </div>
                <div class="col my-2 mb-2">
                  <div class="input-group flex-nowrap">
                    <span class="input-group-text title-filed" id="addon-wrapping">Peso al Nacer</span>
                    <input type="number" class="form-control" name="peso_nac2" id="peso_nac2" placeholder="Peso Nac" aria-label="peso_nac1" aria-describedby="addon-wrapping" min="0" value="">
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col my-2 mb-2">
                  <div class="input-group flex-nowrap">
                    <span class="input-group-text title-filed" id="addon-wrapping">Observación</span>
                    <input type="text" class="form-control" name="obser2" id="obser2" placeholder="Observación Cría 2" aria-label="obser2" aria-describedby="addon-wrapping"  value="">
                  </div>
                </div>
              </div>
            </fieldset>    
          </div>
        </div>

         <!-- Form Nacimiento Muerto -->
        <div class="row">
          <div class="col mb-2" id="nacmuerto">
            <label class="title-filed">Nacimiento Muerto</label>
            <fieldset class="block-fieldset">
              <div class="row">
                <div class="col my-2 mb-2">
                    <div class="input-group flex-nowrap">
                      <span class="input-group-text title-filed" id="addon-obser">Observación</span>
                      <input type="text" class="form-control" name="obser_muerte" id="obser_muerte" placeholder="Observación" aria-label="obser_muerte" aria-describedby="addon-wrapping">
                    </div>
                </div>
                <div class="col my-2 mb-2" id="colcausam">
                  <div class="input-group mb-3">
                    <label class="input-group-text title-filed" for="causa">Causa</label>
                    <select class="form-select" id="causam" name="causa">
                      @foreach($causa as $item)
                        <option value="{{$item->nombre}}">{{$item->nombre}}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>
            </fieldset>
          </div>
        </div>
        <!-- /end. Form Nacimiento Muerto -->


        <!-- Campos comunes entre los form-->
        <div class="row">
            <div class="col">
              <fieldset class="block-fieldset">
            
                <div class="row">

                  <div class="col my-2 mb-2">
                    <div class="input-group mb-3">
                      <label class="input-group-text title-filed" for="raza">Raza</label>
                      <select class="form-select" id="raza_crias" name="raza_crias">
                        
                        @foreach($raza as $item)
                          <option value="{{$item->nombreraza}}">{{$item->descripcion}}</option>
                        @endforeach
                      </select>
                    </div>  
                  </div>
                  
                  <div class="col my-2 mb-2" id="collote">
                    <div class="input-group mb-3">
                      <label class="input-group-text title-filed" for="raza">Lote Estratégico</label>
                      <select class="form-select" id="lote" name="lote">
                        @foreach($lote as $item)
                          <option value="{{$item->nombre_lote}}">{{$item->nombre_lote}}</option>
                        @endforeach
                      </select>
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
        <!-- /End. comunes-->

      </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Guardar</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
    </div>
  </div>
  </div>
</form>  

<!-- Aqui termina el modal-->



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
      
  @if(session('msjinfo')=='ok')
    <script>
      Swal.fire({
      title: 'Procesamiento Automático',
      text:  'No existen registros para procesar',
      icon:  'info',
      allowOutsideClick: false
    })
    </script>
  @endif

  @if(session('proccess')=='sr')
    <script>
      Swal.fire({
      title: 'Procesamiento Automático sin registro',
      text:  'Debe seleccionar al menos un registo para procesar',
      icon:  'info',
      allowOutsideClick: false
    })
    </script>
  @endif

  @if(session('proccess')=='ok')
    <script>
      Swal.fire({
      title: 'Procesamiento Automático',
      text:  'Registros Procesados Satisfactoriamente',
      icon:  'success',
      allowOutsideClick: false
    })
    </script>
  @endif

  @if(session('mensaje')=='ok')
    <script>
      Swal.fire({
      title: '¡Eliminado!',
      text:  'Registro Eliminado Satisfactoriamente',
      icon:  'success',
      allowOutsideClick: false
    })
    </script>
  @endif

  @if(session('sin')=='prenez')
    <script>
      Swal.fire({
      title: '¡Vientre sin preñez activa!',
      text:  '¡Algo no está bien! Éste vientre no posee una preñez activa',
      icon:  'warning',
      allowOutsideClick: false
    })
    </script>
  @endif

  @if(session('update')=='ok')
    <script>
      Swal.fire({
      title: 'Procesamiento Automático!',
      text:  'Registro Actualiado Satisfactoriamente',
      icon:  'success',
      allowOutsideClick: false
    })
    </script>
  @endif

  @if(session('ejecutar')=='ok')
    <script>
      Swal.fire({
      title: 'Procesamiento Automático!',
      text:  'Registros Procesados Satisfactoriamente',
      icon:  'success',
      allowOutsideClick: false
    })
    </script>
  @endif

  @if(session('ejecutar')=='error')
    <script>
      Swal.fire({
      title: '¡Error inesperado en el Procesamiento Automático!',
      text:  'Ha ocurrido un error en el procesamiento automático de registros, notifique a su administrador de sistema',
      icon: 'error',
      allowOutsideClick: false
    })
    </script>
  @endif

  @if (session('mensaje')=='error')
    <script>
      Swal.fire({
      text:'Está siendo usado por otro recurso',
      icon: 'error',
      title:'¡No Eliminado!',
      allowOutsideClick: false
    })
    </script>
  @endif

  @if(Session::has('peso'))
		  <script>
		      // Obtenemos los parametros de la salida vienen del controlador
		      var serie = '{{ Session::get('peso') }}';
		      Swal.fire({
		          title:'Valor del Peso vacío para la '+serie+'',
		          text:"El peso para ésta serie está en 0 o no posee valor",
		          icon: 'warning',
		          allowOutsideClick: false
		        })
		  </script>  
	@endif

  @if (session('registro')=='revision')
    <script>
      Swal.fire({
      text:'El registro que intenta aprobar está en estatus Revisión, actualice su estatus y ejecute nuevamente',
      icon: 'error',
      title:'¡Registro de Peso en Revisión!',
      allowOutsideClick: false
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
                
                url:"{{route('autooperation.eliminar',[$finca->id_finca])}}",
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
                      text:'Algo no ha salido bien, registro no pudo ser eliminado',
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
      //Agregamos los datos al modal
      $(document).on("click", ".modalsal" ,function () {
          //Variables desde el foreach
          var idop        = $(this).attr('data-item-id');
          var idserie     = $(this).attr('data-item-idserie');  
          
          var serie       = $(this).attr('data-item-serie');      
          var codmadre    = $(this).attr('data-item-codmadre');
          var chiptid     = $(this).attr('data-item-chipt_id');

          var partomorcho = $(this).attr('data-item-parto_morocho');
          var condi_naci  = $(this).attr('data-item-condi_naci');
          var condi_naci2  = $(this).attr('data-item-condi_naci2');
           
          /*Datos de la primera cria*/
          var cria1         = $(this).attr('data-item-cria1');
          var cria_chipt1   = $(this).attr('data-item-cria_chipt1');
          var sexo1         = $(this).attr('data-item-sexo1');
          var condicorp1    = $(this).attr('data-item-condi_corp1');
          var color_pelaje1 = $(this).attr('data-item-color_pelaje1');
          var peso_nac1     = $(this).attr('data-item-peso_nac1');
          var obser         = $(this).attr('data-item-obser');

          /*Datos de la segunda cria*/
          var cria2         = $(this).attr('data-item-cria2');
          var cria_chipt2   = $(this).attr('data-item-cria_chipt2');
          var sexo2         = $(this).attr('data-item-sexo2');
          var condicorp2    = $(this).attr('data-item-condi_corp2');
          var color_pelaje2 = $(this).attr('data-item-color_pelaje2');
          var peso_nac2     = $(this).attr('data-item-peso_nac2');
          var obser2        = $(this).attr('data-item-obser2');



          var raza_crias    = $(this).attr('data-item-raza_crias');
          var lote          = $(this).attr('data-item-lote');
          var fechaparto    = $(this).attr('data-item-fecha');
         

          var causam        = $(this).attr('data-item-causa');
          var obser_muerte  = $(this).attr('data-item-obser_muerte');


        	$("#idop").val(idop);
          $("#id_seriemodal").val(idserie);
          $("#seriemodal").val(serie);
          $("#codmadremodal").val(codmadre);
          $("#chipt_idmodal").val(chiptid);

          /*Datos de la Cria 1*/
          $("#cria1").val(cria1);
          $("#cria_chipt1").val(cria_chipt1);
          $("#sexo1").val(sexo1);
          $("#condicorp1").val(condicorp1);
          $("#color_pelaje1").val(color_pelaje1);
          $("#peso_nac1").val(peso_nac1);
          $("#obser").val(obser);  
      
          /*Datos de la Cria 2*/
          $("#cria2").val(cria2);
          $("#cria_chipt2").val(cria_chipt2);
          $("#sexo2").val(sexo2);
          $("#condicorp2").val(condicorp2);
          $("#color_pelaje2").val(color_pelaje2);
          $("#peso_nac2").val(peso_nac2);  
          $("#obser2").val(obser2);

          /*Datos comunes*/
          $("#raza_crias").val(raza_crias);
          $("#lote").val(lote);
          $("#causam").val(causam);
          $("#fecreg").val(fechaparto);
          $("#obser_muerte").val(obser_muerte);


          /*Validamos el valor de la variable parto morocho*/
          if (partomorcho=="1") {
            /*Si es parto morocho*/
            $("#partomorocho").val(partomorcho); 
            $('input[name="partomorocho"]').prop('checked', true); 
          
            // Vivo | Vivo
            if(condi_naci=="1" && condi_naci2=="1"){
                $('.segundacria').removeClass('oculto');
                $('.condinaccria2').removeClass('oculto'); 

                $('#colcausam').addClass('oculto'); 
                $('#nacmuerto').addClass('oculto'); 

                $("#condinac1").val(condi_naci); 
                $("#condinac1").prop('checked', true); 

                $("#condinac21").val(condi_naci2); 
                $("#condinac21").prop('checked', true); 

            }
            // Vivo | Muerto
            if(condi_naci=="1" && condi_naci2=="0"){
                $('.segundacria').addClass('oculto');
                $('.condinaccria2').removeClass('oculto'); 
                
                $("#condinac1").val(condi_naci); 
                $("#condinac1").prop('checked', true); 

                $("#condinac22").val(condi_naci2); 
                $("#condinac22").prop('checked', true); 

                $('#colcausam').removeClass('oculto'); 
                $('#nacmuerto').removeClass('oculto'); 

                $('#collote').addClass('oculto');
            }

            // Muerto | Vivo
            if(condi_naci=="0" && condi_naci2=="1"){

                $('#primeracria').addClass('oculto'); 
               
                $('.segundacria').removeClass('oculto');
                $('.condinaccria2').removeClass('oculto'); 
                
                $("#condinac2").val(condi_naci); 
                $("#condinac2").prop('checked', true); 

                $("#condinac21").val(condi_naci2); 
                $("#condinac21").prop('checked', true); 

                $('#colcausam').removeClass('oculto'); 
                $('#nacmuerto').removeClass('oculto'); 

                $('#collote').addClass('oculto');
            }

             // Muerto | Muerto
            if(condi_naci=="0" && condi_naci2=="0"){

                $('#primeracria').addClass('oculto'); 
               
                $('.segundacria').addClass('oculto');
                $('.condinaccria2').removeClass('oculto'); 
                
                $("#condinac2").val(condi_naci); 
                $("#condinac2").prop('checked', true); 

                $("#condinac22").val(condi_naci2); 
                $("#condinac22").prop('checked', true); 

                $('#colcausam').removeClass('oculto'); 
                $('#nacmuerto').removeClass('oculto'); 

                $('#collote').addClass('oculto');
            }
          }else{
            $("#partomorcho").val(partomorcho); 
            $('input[name="partomorocho"]').prop('checked', false);

            if (condi_naci=="1") {
              $("#condinac1").val(condi_naci); 
              $("#condinac1").prop('checked', true); 
              $('#primeracria').removeClass('oculto'); 
              $('#collote').removeClass('oculto'); 
              $('#nacmuerto').addClass('oculto'); 
              $('#colcausam').addClass('oculto');
              $('.segundacria').addClass('oculto');
              $('.condinaccria2').addClass('oculto'); 


            }else{
              $("#condinac2").val(condi_naci); 
              $("#condinac2").prop('checked', true); 

              $('#nacmuerto').removeClass('oculto'); 
              $('#colcausam').removeClass('oculto'); 
              $('#collote').addClass('oculto'); 
              $('#primeracria').addClass('oculto');
              $('.segundacria').addClass('oculto');
              $('.condinaccria2').addClass('oculto');  
            }       

          }

  

      }); 

  </script> 

  <script>
    //Marcamos parto morocho
    /*Marcamos que es parto morocho por defecto las dos crias estan viva*/
    $('input[name="partomorocho"]').on('click', function(e){
      if (this.checked) {

          $('.segundacria').removeClass('oculto'); 
          $('#primeracria').removeClass('oculto');
          $('#collote').removeClass('oculto');
          $('.condinaccria2').removeClass('oculto');
          $('#colcausam').addClass('oculto'); 
          $('#nacmuerto').addClass('oculto');
          //$("#condinac1").val(condi_naci); 
          $("#condinac1").prop('checked', true); 
          //$("#condinac21").val(condi_naci2); 
          $("#condinac21").prop('checked', true); 

      } else {

      
        // Si ha cambiado el check a no es morocho y esta marcado en vivo
        if ( document.getElementById('condinac1').checked)  {
            $('#primeracria').removeClass('oculto');
            $('.segundacria').addClass('oculto'); 
            $('#colcausam').addClass('oculto'); 
            $('#nacmuerto').addClass('oculto');
            $('.condinaccria2').addClass('oculto');  
        } 

        // Si ha cambiado el check a no es morocho y esta marcado en vivo
        if ( document.getElementById('condinac2').checked)  {
            $('.segundacria').addClass('oculto'); 
            $('#primeracria').addClass('oculto');
            $('#colcausam').removeClass('oculto'); 
            $('#nacmuerto').removeClass('oculto'); 
            $('.condinaccria2').addClass('oculto'); 
        } 


      }
    }); 

    $('#condinac1').on('click', function(e){
      if (this.checked) {

          // Parto Morocho
          if($('input[name="partomorocho"]').prop('checked') ){

            //Vivo | Vivo
            if($('#condinac1').prop('checked') && $('#condinac21').prop('checked') ) {
              $('#primeracria').removeClass('oculto'); 
              $('#collote').removeClass('oculto');
              $('#nacmuerto').addClass('oculto'); 
              $('#colcausam').addClass('oculto');
              $('.segundacria').removeClass('oculto'); 
              $('.condinaccria2').removeClass('oculto');
            }

            //Vivo | Muerto
            if($('#condinac1').prop('checked') && $('#condinac22').prop('checked') ) {
              $('#primeracria').removeClass('oculto'); 
              $('#collote').removeClass('oculto');
              $('#nacmuerto').removeClass('oculto'); 
              $('#colcausam').removeClass('oculto');
              $('.segundacria').addClass('oculto'); 
              $('.condinaccria2').removeClass('oculto');
            }
          
          } else{
          // No es parto morocho  
            $('#primeracria').removeClass('oculto'); 
            $('#collote').removeClass('oculto');
            $('#nacmuerto').addClass('oculto'); 
            $('#colcausam').addClass('oculto');
            $('.segundacria').addClass('oculto'); 
            $('.condinaccria2').addClass('oculto');
          }                 
          
      } else {
         $('#collote').removeClass('oculto');   
      }
    });

    $('#condinac2').on('click', function(e){
      if (this.checked) {
        

        if($('input[name="partomorocho"]').prop('checked')){

            //Muerto| Vivo
            if($('#condinac2').prop('checked') && $('#condinac21').prop('checked') ) {
              $('#primeracria').addClass('oculto'); 
              $('#collote').removeClass('oculto');
              $('#nacmuerto').removeClass('oculto'); 
              $('#colcausam').removeClass('oculto');
              $('.segundacria').removeClass('oculto'); 
              $('.condinaccria2').removeClass('oculto');
            }

            //Muerto | Muerto
            if($('#condinac2').prop('checked') && $('#condinac22').prop('checked') ) {
              $('#primeracria').addClass('oculto'); 
              $('#collote').addClass('oculto');
              $('#nacmuerto').removeClass('oculto'); 
              $('#colcausam').removeClass('oculto');
              $('.segundacria').addClass('oculto'); 
              $('.condinaccria2').removeClass('oculto');
            }

          } else{
            //Parto Unico Muerto
            $('#primeracria').addClass('oculto'); 
            $('#collote').addClass('oculto');
            $('#nacmuerto').removeClass('oculto'); 
            $('#colcausam').removeClass('oculto');
            $('.segundacria').addClass('oculto'); 
            $('.condinaccria2').addClass('oculto');
          }            
      } else {
        $('#nacmuerto').addClass('oculto');  
      }
    });

    $('#condinac21').on('click', function(e){
      if (this.checked) {
        

        if($('input[name="partomorocho"]').prop('checked') ){

          //Vivo | Vivo
          if($('#condinac1').prop('checked') && $('#condinac21').prop('checked') ) {
              $('#primeracria').removeClass('oculto'); 
              $('#collote').removeClass('oculto');
              $('#nacmuerto').addClass('oculto'); 
              $('#colcausam').addClass('oculto');
              $('.segundacria').removeClass('oculto'); 
              $('.condinaccria2').removeClass('oculto');
          }

          //Muerto | vivo
          if($('#condinac21').prop('checked') && $('#condinac2').prop('checked') ) {
              
              $('#primeracria').addClass('oculto'); 
              $('#collote').removeClass('oculto');
              $('#nacmuerto').removeClass('oculto'); 
              $('#colcausam').removeClass('oculto');
              $('.segundacria').removeClass('oculto'); 
              $('.condinaccria2').removeClass('oculto');
          }
           
          
          }            
      } else {
        $('#nacmuerto').addClass('oculto');  
      }
    });

    $('#condinac22').on('click', function(e){
      if (this.checked) {
        
        // Viva | Muerta
        if($('input[name="partomorocho"]').prop('checked') && $('#condinac1').prop('checked')){

            $('#primeracria').removeClass('oculto'); 
            $('#collote').removeClass('oculto');
            $('#nacmuerto').removeClass('oculto'); 
            $('#colcausam').removeClass('oculto');
            $('.segundacria').addClass('oculto'); 
            $('.condinaccria2').removeClass('oculto');
          } 

          // Muerta | Muerta
        if($('input[name="partomorocho"]').prop('checked') && $('#condinac2').prop('checked')){

            $('#primeracria').addClass('oculto'); 
            $('#collote').addClass('oculto');
            $('#nacmuerto').removeClass('oculto'); 
            $('#colcausam').removeClass('oculto');
            $('.segundacria').addClass('oculto'); 
            $('.condinaccria2').removeClass('oculto');
          } 


      } else {
        $('#nacmuerto').addClass('oculto');  
      }
    });



   
  </script>
   
@if(Session::has('msj_pre'))
  <script>

    
      // Obtenemos los parametros de la salida vienen del controlador
      let stringparametros = '{{ Session::get('msj_pre') }}';
      
      let arrparametros = stringparametros.split('~');

      
      /*Obtenemos los valores de*/
      parto_morocho = arrparametros[0];
      datos          = arrparametros[1];
      requestvar    = JSON.parse(datos.replace(/&quot;/g,'"'))   
      
      id_finca      = requestvar.id_finca;
      serie         = requestvar.serie;
     
      toroTemporada = arrparametros[2];
      toroPajuela   = arrparametros[3];
      resp          = arrparametros[4];
      esTemporada   = arrparametros[5];
      toros         = arrparametros[6];
      metodoPrenez  = arrparametros[7];

      // agreganmos la ruta donde se hara la salida
      var url_data = '/home/sisga-admin/finca/'+id_finca+'/ganaderia/parto-fuera-tiempo-gestacion';
      
      // Agregamos el token del form
      var _token = $("input[name=_token]").val();
                    
      // Ajax
      $.ajax({
          type:'POST',
          url: url_data,
          data: {parto_morocho,id_finca, requestvar, toroTemporada, toroPajuela, resp, esTemporada, toros, metodoPrenez,
                _token: _token  
          },               
          success:function(e){
                  Swal.fire({
                  text:'Registro Agregado con Exito',
                  icon: 'success',
                  title:'¡Registro de Parto!'
              }).then((e)=>{
                  if(e.value){
                      location.reload(true);
                  }
              })
          }
      });  

  </script>  
@endif




@stop
