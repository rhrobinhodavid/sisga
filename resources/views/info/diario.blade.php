@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
  <div class="row">
    <div class="col-md-12 my-4"> <!-- Col1 -->
      <div class="row">
          <div class="col">
           <a href="{{route('diario.form',$finca->id_finca)}}" class="btn btn-success float-right mr-2" title="Crear Actividad del Día" alt="Crear Actividad del Día"><i class="fas fa-plus"></i></a>
          </div>
        </div>
      <div class="card my-2">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-fw fa-clipboard text-primary"></i> Control Diario</h3>  
          
          <div class="card-tools">
            <form method="GET" action="{{ route('diario', $finca->id_finca) }} " role="search">
              <div class="card-tools search-table">
                <div class="input-group input-group-sm">
                  
                  <input type="text" name="title" id="buscatitle" class="form-control float-right" placeholder="Buscar Diario">
                  <div class="input-group-append">
                    <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                  </div>

                </div>
              </div>
            </form>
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
          <!-- /.card-header -->
          <div class="card-body">
            <table class="table table-bordered">
                  <thead>                  
                    <tr>
                      <th>ID</th>
                      <th>Título</th>
                      <th>Descripción</th>
                      <th>Creado por</th>
                      <th>F. Creación</th>
                      <th>Acción</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($diario as $item)
                      <tr>
                      <td>{{$item->id}}</td>
                      <td>
                        <a href="{{route('vista.subir_imagenes',[$finca->id_finca,$item->id])}}">
                            {{$item->title}}
                        </a>
                      </td>
                      <td>{{$item->descripcion}}</td>
                      <td>{{$item->name}}</td>
                      <td>{{$item->fecha_reg}}</td>
                      <td>
                        <a href="{{ route ('diario.editar', [$finca->id_finca, $item->id] ) }}" class="btn alert-success btn-sm"> <i class="fas fa-edit"></i></a>
                        
                        <form action="{{ route ('diario.eliminar', [$finca->id_finca, $item->id]) }}" class="d-inline form-delete" method="POST">
                        @method('DELETE')
                        @csrf
                          <button type="submit" class="btn btn-danger btn-sm">
                          <i class="fas far fa-trash"></i>
                          </button>
                        </form>
                      </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>

          </div>
          <!-- /.card-body -->
          <div class="card-footer clearfix">
            <div class="row">
              <div class="col-8">
                  {{ $diario->withQueryString()->links() }}  
              </div>
            </div>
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
   
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.bundle.js" integrity="sha512-zO8oeHCxetPn1Hd9PdDleg5Tw1bAaP0YmNvPY8CwcRyUk7d7/+nyElmFrB6f7vg4f7Fv4sui1mcep8RIEShczg==" crossorigin="anonymous"></script>
	
    <script type="text/javascript">
      $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
           $(".alert-dismissible").alert('close');
    	});
    </script>
    
	{!! Html::script('js/jquery-3.5.1.min.js')!!}
  {!! Html::script('js/dropdown.js')!!} 
  {!! Html::script('js/sweetalert2.js')!!}  

@if (session('msj')=='search')
      <script>
        Swal.fire({
        text:'Está intentando buscar una serie por dos identificadores únicos, se sugiere utilizar un sólo campo para la búsqueda',
        icon: 'info',
        title:'¡Busqueda equivocada!'
      })
      </script>
@endif  

<script>
    
    $('.form-delete').submit(function(e){
      e.preventDefault();
      Swal.fire({
      title:'¿Está seguro que desea Eliminar el Registro?',
      text:"Este cambio es irreversible",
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
       

@stop
