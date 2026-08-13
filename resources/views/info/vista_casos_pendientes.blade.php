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
          <h3 class="card-title title-header">Casos Pendientes - Buscador</h3>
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
        
        <!-- /.card-header -->
        <div class="card-body">
          <form method="GET" action="{{route('casos',[$finca->id_finca])}}" role="search"  class="form-trans">    
          @csrf
            <div class="row">
              <div class="col-3">
                <label class="col-form-label title-filed">Serie</label>
                    <input 
                        type="text" 
                        id="buscaserie"
                        name="serie"
                        class="form-control" 
                        placeholder="Serie...">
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
        <form method="POST" action="{{route('casos.update',$finca->id_finca)}}"  class="form-trans">        
        @csrf  
        <div class="card-header">  
          <div class="row"> 
             <div class="col-3 oculto">
                <label class="col-form-label title-filed">Serie Oculta</label>
                  <input 
                      type="text" 
                      id="serieHiden"
                      name="serieHiden"
                      class="form-control"
                      value="{{$serieHiden}}" 
                      placeholder="Serie...">
              </div>
          </div>   
        </div>          
        <!-- /.card-header -->
        <div class="card-body">
            <div class="row">
              <table class="table table-head-fixed text-nowrap">
                <thead class="title-table">
                  <tr>
                    <th scope="col" style="text-align: center; ">F. Registro</th>
                    <th scope="col" style="text-align: left;">Caso</th>
                    <!--<th scope="col" style="text-align: center;">Trabajo de Campo</th>-->
                    <th scope="col" style="text-align: center;">Responsable</th>
                    <th scope="col" style="text-align: center;">Diagnóstico</th>
                    <th scope="col" style="text-align: center;">¿Resuelto?</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($casosPendientes as $value)
                    @foreach($value->detalle_trabajo_campos as $item)
                    <tr class="text-body-table">
                        <td style="width: 5%;text-align: center;">
                          {{$item->freg_tc}}
                        </td>
                        <td style="width: 5%;text-align: left;">                
                           {{$item->observacion}}
                        </td>
                        <!--
                        <td style="width: 5%;text-align: center;">
                          
                        </td> 
                        -->
                        <td style="width: 5%;text-align: center;">
                          {{$item->resp}}
                        </td>
                        <td style="width: 5%;text-align: center;">
                          {{$item->diagnostico}} 
                        </td>
                        <td style="width: 5%;text-align: center;">
                          <div class="form-check">        
                            <input 
                              class="form-check-input idserie" 
                                type="checkbox" 
                                id="id_serie"
                                value="{{$item->id}}"
                                name="id[]" {!!$item->status?"checked":"" !!}>
                          </div> 
                        </td>
                      </tr>
                      @endforeach
                   @endforeach   
                </tbody>
              </table>
              <tfoot class="title-table">
                
              </tfoot>
            </div>  
        </div>
        <!-- /.card-body -->
        <div class="card-footer clearfix">
          <button type="submit" class="btn btn-default aling-boton" title="Guardar">
            <i class="fas fa-save"></i> Guardar</button>
            <a href="{{route('admin', $finca->id_finca)}}" class="btn btn-default aling-boton" title="Volver"><i class="fas fa-arrow-left"></i> Volver</a>
        </div>
        </form>  
      </div>
    </div>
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
        text:'La serie que intenta buscar no existe o no posee registros de Trabajo de Campo',
        icon: 'error',
        title:'¡Serie No Encontrada!'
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
    
 <!--   <script>
      $('#buscaserie').tagsinput({
        maxTags: 7
      });
    </script>-->



@stop
