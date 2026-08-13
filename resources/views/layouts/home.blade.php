@extends('layouts.master')
@section ('title', 'Sistema de Gestión Agropecuaria')

@section ('content')
<div class="container">
	<div class="row">
		<div class="col-md-6 finca-table" style="margin-left: auto;margin-right: auto; margin-top: 10%;  margin-bottom: 11%;">
			<div class="card" style="background-color: #ffffffb3;">
			  <div class="card-header">
			  	<div class="row">
				  	<div class="col">
				  		<h3 class="card-title title-header">Fincas Registradas</h3>	
				  	</div>
				  	<div class="col">
				  		<a href="{{ route('fincas.crear') }}" class="btn alert-success btn-sm aling-boton">
						<i class="far fa-plus-square"></i> Crear Finca</a>
				  	</div>
			  	</div>
			  </div>
			  <!-- /.card-header -->
			  <div class="card-body">
			    <table class="table table-bordered table-especie text-nowrap table-head-fixed text-nowrap table-fincas" style="border-color: #aeaeae;">
			      <thead>                  
			        <tr>
			          <th style="width: 10px">#</th>
			          <th>Finca</th>
			          <th>Propósito</th>
			          <th style="width: 40px">Acción</th>
			        </tr>
			      </thead>
			      	<tbody>
	  			@foreach($finca as $item)
		    		<tr>
				      <th scope="row">
				      	{{ $item->id_finca }}
				      </th>
				      <td>
				      	{{ $item->nombre }}
				      	
				      </td>
				        <td>
				      	<div class="tags-container">
							@foreach($item->proposito as $vlr)
								<span class="tag tag-genetica">{{$vlr->nombre}}</span>
							@endforeach
						</div>
				      </td>
				      <td>
				      <a href="{{ route('admin',$item->id_finca) }}" title="Entrar a la Finca" class="btn btn-sm">
				      <i class="fas fa-door-open"></i></a>
				      	
				      </td>
				    </tr>
				@endforeach
	  			</tbody>	
			    </table>
			  </div>
			  <!-- /.card-body -->
			  <div class="card-footer clearfix">
			    <ul class="pagination pagination-sm m-0 float-right">
			      {{ $finca->onEachSide(0)->links() }}
			    </ul>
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
    <script> console.log('Hi!'); </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW" crossorigin="anonymous"></script>
    
    {!! Html::script('js/jquery-3.5.1.min.js')!!}
  	{!! Html::script('js/dropdown.js')!!}
  	{!! Html::script('js/sweetalert2.js')!!}	
    
  	@if(session('finca')=='nofinca')
	  	<script>
	  		Swal.fire({
				title: '¡Usuario no posee una finca asociada!',
				text:  'Este Usuario no está asociado a una Finca, consulte con el administrador del sistema',
				icon:  'info'
			})
	  	</script>
	@endif
	<script type='text/javascript'>santyLibBgAleat=function(){this.v="1.0";this.imagenes=function(){var x=arguments,img=this.a(x);this.s(img)};this.a=function(r){var a=Math.random()*r.length;a=Math.floor(a);return(r[a])};this.c=function(b){head=document.getElementsByTagName("head")[0];if(!head)return;var s=document.createElement("style");s.type='text/css';s.innerHTML=b;head.appendChild(s)};this.s=function(b){var o=undefined;b.css=(b.css!==o)?b.css:"";b.url=(b.url!==o)?b.url:"";this.c("body{background:url('"+b.url+"') "+b.css+"}")}};$santyBA=new santyLibBgAleat();
	$santyBA.imagenes(
	{url:"/imagenes/banner1.jpg"},
	{url:"/imagenes/banner2.jpg"},
	{url:"/imagenes/banner3.jpg"},
	{url:"/imagenes/banner4.jpg"},
	{url:"/imagenes/banner5.jpg"},
	{url:"/imagenes/banner6.jpg"}
	);
</script>
@stop
