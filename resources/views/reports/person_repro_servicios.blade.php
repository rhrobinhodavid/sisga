@extends('layouts.layouts')

@section('title', 'SISGA | Reporte Personalizado - Reproducción Celos ')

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
                        @if($k=="s1")
                          <th>
                            Serie
                          </th>                                  
                        @endif
                      @endforeach()

                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="s2")
                          <th>
                            F. Reg                              
                          </th>
                        @endif
                      @endforeach()   
                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="s3")
                          <th>
                            Toro
                          </th>                                  
                        @endif
                      @endforeach()

                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="s4")
                          <th>
                           Pajuela                           
                          </th>
                        @endif
                      @endforeach()

                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="s5")
                          <th>
                            Nro. Servicio                              
                          </th>
                        @endif
                      @endforeach()

                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="s6")
                          <th>
                            Edad                               
                          </th>
                        @endif
                      @endforeach()
                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="s7")
                          <th>
                            Peso Actual                               
                          </th>
                        @endif
                      @endforeach()
                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="s8")
                          <th>
                            Responsable                               
                          </th>
                        @endif
                      @endforeach()
                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="s9")
                          <th>
                            IERS                              
                          </th>
                        @endif
                      @endforeach()
                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="s10")
                          <th>
                            Tipología                               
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
                        @if($k=="s1")
                        <td>
                          {{ $item->serie}}                                
                        </td>  
                        @endif
                      @endforeach()   

                      @foreach($option as $k)
                        @if($k=="s2")
                        <td>
                          @if( !is_null($item->fecha))
                            {{\Carbon\Carbon::parse($item->fecha)->format('d-m-Y')}}            
                          @endif                 
                        </td>
                        @endif
                      @endforeach()     
                      
                      @foreach($option as $k)
                        @if($k=="s3")
                          <td>
                            {{ $item->toro}}                                
                          </td>    
                        @endif
                      @endforeach() 
                      
                      @foreach($option as $k)  
                        @if($k=="s4")   
                          <td>                           
                            {{ $item->paju }}                                
                          </td>   
                        @endif
                      @endforeach() 

                      @foreach($option as $k)  
                        @if($k=="s5")
                          <td>
                            {{ $item->snro }}                                
                          </td>
                        @endif
                      @endforeach() 
                        
                      @foreach($option as $k)   
                        @if($k=="s6")
                          <td>
                            {{ $item->edad}}                                
                          </td> 
                        @endif
                      @endforeach() 
                       @foreach($option as $k)   
                        @if($k=="s7")
                          <td>
                            {{ $item->peso}}                                
                          </td> 
                        @endif
                      @endforeach() 
                       @foreach($option as $k)   
                        @if($k=="s8")
                          <td>
                            {{ $item->nomi}}                                
                          </td> 
                        @endif
                      @endforeach() 
                       @foreach($option as $k)   
                        @if($k=="s9")
                          <td>
                            {{ $item->iers}}                                
                          </td> 
                        @endif
                      @endforeach() 
                       @foreach($option as $k)   
                        @if($k=="s10")
                          <td>
                            {{ $item->nomenclatura}}                                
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
