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
                      @if($k=="c1")
                        <th>
                          Serie
                        </th>                                  
                      @endif
                    @endforeach() 

                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="c2")
                        <th>
                          F. Reg                              
                        </th>
                      @endif
                    @endforeach()   
                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="c3")
                        <th>
                          IE Celos
                        </th>                                  
                      @endif
                    @endforeach()

                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="c4")
                        <th>
                          Responsable                            
                        </th>
                      @endif
                    @endforeach()

                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="c5")
                        <th>
                          F. E. Próx. Celo                               
                        </th>
                      @endif
                    @endforeach()

                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="c6")
                        <th>
                          IEDA                                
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
                      @if($k=="c1")
                        <td>
                          {{ $item->serie}}                                
                        </td>  
                        @endif
                      @endforeach()   

                      @foreach($option as $k)
                        @if($k=="c2")
                        <td>
                          @if( !is_null($item->fechr))
                            {{\Carbon\Carbon::parse($item->fechr)->format('d-m-Y')}}                              
                          @endif
                        </td>
                        @endif
                      @endforeach()     
                      
                      @foreach($option as $k)
                        @if($k=="c3")
                          <td>
                            {{ $item->dias}}                                
                          </td>    
                        @endif
                      @endforeach() 
                      
                      @foreach($option as $k)  
                        @if($k=="c4")   
                          <td>                           
                            {{ $item->resp }}                                
                          </td>   
                        @endif
                      @endforeach() 

                      @foreach($option as $k)  
                        @if($k=="c5")
                          <td>
                            @if( !is_null($item->fecestprocel)) 
                              {{\Carbon\Carbon::parse($item->fecestprocel)->format('d-m-Y')}}
                            @endif  
                          </td>
                        @endif
                      @endforeach() 
                        
                      @foreach($option as $k)   
                        @if($k=="c6")
                          <td>
                            {{ $item->intdiaabi}}                                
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
