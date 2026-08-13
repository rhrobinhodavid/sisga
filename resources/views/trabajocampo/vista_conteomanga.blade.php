@extends('adminlte::page')

@section('title', 'SISGA')

@section('content_header')
    
@stop

@section('content')

<div class="container">
	<div class="row">
   <div class="col my-4">
     <fieldset class="block-fieldset">
      <form action="{{route('conteo_manga.save',[$finca->id_finca, $tc->id]) }}" class="d-inline" method="POST">
      @csrf
       <div class="row">
         <div class="col">
           <label class="col-form-label title-filed">Chip ID</label>
           <input  class="form-control text-area" id="observamodal" type="text" name="chipidmodal" id="chipidmodal" value=""> 
         </div>
         <div class="col my-4">
           <button type="submit" class="btn btn-success">Guardar</button>
         </div>
       </div>
       </form>
     </fieldset>
   </div> 
  </div>

  <div class="row">
    <div class="col my-2">
      <fieldset class="block-fieldset">
        {{--Buscador--}}
        <div class="row">
          <div class="col">
            
          </div>
          <div class="col-4">
            <form method="GET" action="{{route('tc.detalle',[$finca->id_finca, $tc->id]) }}" role="search">
              <div class="card-tools search-table">
                <div class="input-group input-group-sm">    
                  <input type="text" name="chipt_id" id="chipt_idmanga" class="form-control float-right" placeholder="Buscar serie...">
                </div>
              </div>
            </form>  
          </div>
        </div>
        {{--End Buscador --}}


        <div class="row">
          <div class="col">
            <div class="card-body table-responsive p-0" style="height: 300px;">
              <!--Tabla detalle -->
                <div class="row">
                  <div class="table">
                    <table class="table table-head-fixed text-nowrap " id="resultManga">
                      <thead class="title-table">
                        <tr>
                          <th scope="col" style="text-align: center;">#</th>
                          <th scope="col" style="text-align: center;">Serie</th>
                          <th scope="col" style="text-align: center;">Chip N°</th>
                          <th scope="col" style="text-align: center;">Sexo</th>
                          <th scope="col" style="text-align: center;">Tipología</th>
                        </tr>
                      </thead>
                     
                      <tbody>
                        @foreach($manga as $item)
                        <tr class="text-body-table">
                            <td style="width: 5%;text-align: center;">
                                {{ $item->posicion }}
                            </td>
                            <td style="width: 5%;text-align: center;">
                              <a href="{{route('tc_search.detalle',[$finca->id_finca,$tc->id,$item->serie])}}" class="buscacodigo" data-item-serie="{{$item->serie}}" >{{$item->serie}}</a> 
                            </td>
                            <td style="width: 8%;text-align: center;">
                              {{ $item->chipt_id }}
                            </td>
                            <td style="width: 5%;text-align: center;">                
                              {!!$item->sexo?"M":"H" !!}
                            </td>
                            <td style="width: 10%; text-align: center;">
                              {{ $item->tipo }}
                            </td>
                        </tr>
                        @endforeach
                      </tbody>
                               
                    </table>
                        
                    <div class="footer-table title-table">
                      
                    </div>             
                  </div>
                </div>
            </div>  
          </div>
        </div>
      </fieldset>
    </div>
  </div>

  <div class="row">
    <div class="col my-4">
      <fieldset class="block-fieldset">
        <div class="row">
          <div class="col">
            <a href="{{route('tc.detalle',[$finca->id_finca, $tc->id])}}" class="btn btn-warning float-right"><i class="fas fa-arrow-left"></i></a> 
          </div>
        </div>
      </fieldset>
    </div>
  </div>
</div>


@stop

@section('css')
<!-- CSS only -->


<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.css" rel="stylesheet"/>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css" />

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />


<!-- Select2 -->
<!--<link rel="stylesheet" href="/css/select2.min.css">-->
<link rel="stylesheet" href="/css/bootstrap-tagsinput.css">

<link rel="stylesheet" href="/select2/css/select2.min.css">

<link rel="stylesheet" href="/select2-bootstrap4-theme/select2-bootstrap4.min.css">

<link rel="stylesheet" href="/css/bootstrap5/css/bootstrap.min.css">
<link rel="stylesheet" href="/css/admin_custom.css">

@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    {!! Html::script('js/jquery.min.js')!!}
    {!! Html::script('css/bootstrap5/js/bootstrap.min.js') !!}
    {!! Html::script('js/bootstrap-tagsinput.min.js')!!}

    {!! Html::script('select2/js/select2.full.min.js')!!} 
    {!! Html::script('js/metodos.js')!!} 
    {!! Html::script('js/dropdown.js')!!} 
    {!! Html::script('js/sweetalert2.js')!!} 


<script type="text/javascript">
    $(".alert-dismissible").fadeTo(3000, 500).slideUp(500, function(){
        $(".alert-dismissible").alert('close');
    });
</script>

    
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
    @if(session('serie')=='duplicado')
    <script>
        Swal.fire({
            title: '¡N° de Serie Encontrado!',
            text:  'Esta serie ya pasó por manga',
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
        $(document).ready(function(){
          $("#chipt_idmanga").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#resultManga tbody tr").filter(function() {
              $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
          });
        });
    </script> 




@stop
