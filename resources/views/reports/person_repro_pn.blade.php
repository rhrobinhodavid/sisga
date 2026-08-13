@extends('layouts.layouts')

@section('title', 'SISGA | Reporte Personalizado - Reproducción Preñez No Culminada ')

@section('content')

@if($indicador==0)
    <h5 style="text-align: center;"> No se seleccionó ningún campo para este reporte</h5>
@else
    <div>
        <table class="table table-bordered table-body">
            @if( ($option->count()>0) )
                <thead>                  
                </thead>
                <tbody>
                  <tr class="title-header-table">  
                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                        <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pnc1")
                          <th>
                            Serie
                          </th>                                  
                        @endif
                      @endforeach()

                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pnc2")
                          <th>
                           Fecha                     
                          </th>
                        @endif
                      @endforeach()   
                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pnc3")
                          <th>
                            Causa
                          </th>                                  
                        @endif
                      @endforeach()

                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pnc4")
                          <th>
                           Días de Preñez                      
                          </th>
                        @endif
                      @endforeach()

                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pnc5")
                          <th>
                           Trimestre                        
                          </th>
                        @endif
                      @endforeach()
                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pnc6")
                          <th>
                           Observación                        
                          </th>
                        @endif
                      @endforeach()
                      <th>Observ</th>
                  </tr>
                  @foreach($reporteReproducion as $item)
                    <tr>
                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pnc1")
                        <td>
                          {{ $item->serie}}                                
                        </td>  
                        @endif
                      @endforeach()   

                      @foreach($option as $k)
                        @if($k=="pnc2")
                        <td>
                          @if( !is_null($item->fecregistro)) 
                            {{\Carbon\Carbon::parse($item->fecregistro)->format('d-m-Y')}}             
                          @endif                  
                        </td>
                        @endif
                      @endforeach()     
                      
                      @foreach($option as $k)
                        @if($k=="pnc3")
                          <td>
                            {{ $item->causa}}                                
                          </td>    
                        @endif
                      @endforeach() 
                      
                      @foreach($option as $k)  
                        @if($k=="pnc4")   
                          <td>                           
                            {{ $item->diaprenez }}                                
                          </td>   
                        @endif
                      @endforeach() 

                      @foreach($option as $k)  
                        @if($k=="pnc5")
                          <td>
                            {{ $item->trimestre }}                                
                          </td>
                        @endif
                      @endforeach()

                      @foreach($option as $k)  
                        @if($k=="pnc6")
                          <td>
                            {{ $item->obser }}                                
                          </td>
                        @endif
                      @endforeach() 
                      <td></td>
                    </tr>
                  @endforeach()
                </tbody>
            @endif
        </table>
    </div> 
    <div style="page-break-after: always;"></div>
    <div class="row">
        <div class="resumen-data">
            <label class="content-resumen-data">Cant. registro: {{$cantregistro}} </label>
            <br>
        </div>
    </div>
@endif         
@stop
