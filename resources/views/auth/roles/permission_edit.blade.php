@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
  <div class="row">
    <div class="col-md-6"> <!-- Col1 -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title title-header">Editar Permiso</h3>
        </div>
        @if(session('msj'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong>¡Felicidades!</strong> {{ session('msj') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
          </div>
        @endif
        <form action="{{ route('permiso.update',[$finca->id_finca, $permiso->id]) }}" method="POST">
          	@method('PUT')	
          	@csrf
          	@error('name')
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
              <strong>Atención!</strong> El nombre del permiso es obligatorio o ya existe.
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          	@enderror
        <!-- /.card-header -->
        <div class="card-body">
            <div class="col">
              <div class="form-group">
                <label>Nombre del permiso</label>
                  <input 
                  class="form-control" 
                  id="name" 
                  type="text" 
                  name="name"  
                  placeholder="Ingrese el nombre del permiso" 
                  value="{{ $permiso->name }}">
              </div>            
            </div>
            <div class="col oculto">
              <div class="form-group">
                <label>slug</label>
                  <input 
                  class="form-control" 
                  id="slug" 
                  type="text" 
                  name="slug"
                  readonly="true"  
                  placeholder="slug" 
                  value="{{ $permiso->slug }}">
               </div>
            </div>
            <div class="col">
              <div class="form-group">
                <label class="my-2">Descripción</label>
                  <input 
                  class="form-control" 
                  id="description" 
                  type="text" 
                  name="description" 
                  placeholder="Descripción del permiso" 
                  value="{{ $permiso->description }}">
              </div>
            </div>
        </div>
        <!-- /.card-body -->
        <div class="card-footer clearfix">
          <button type="submit" class="btn alert-success aling-boton">
            <i class="fas fa-save"></i> Guardar</button>
            <a href="{{ route('permisos',$finca->id_finca) }}" class="btn btn-warning aling-boton"><i class="fas fa-arrow-left"></i> volver</a>  
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title title-header">Permiso Editado</h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body table-responsive p-0">
          <table class="table table-hover text-nowrap">
            <thead>
              <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Slug</th>
                <th>Descripción</th>
              </tr>
            </thead>
            <tbody>
                <tr>
                  <td>{{$permiso->id}}</td>
                  <td>{{$permiso->name}}</td>
                  <td>{{$permiso->slug}}</td>
                  <td style="width: 35%;">{{$permiso->description}}</td>  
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
    <script> console.log('Hi!'); </script>
    <script type="text/javascript">
    $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
       $(".alert-dismissible").alert('close');
});
    </script>
    

@stop
