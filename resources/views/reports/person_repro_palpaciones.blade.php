@extends('layouts.layouts')

@section('title', 'SISGA | Reporte Personalizado - Reproducción Palpaciones ')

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
                      @if($k=="p1")
                        <th>
                          Serie
                        </th>                                  
                      @endif
                    @endforeach()

                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="p2")
                        <th>
                          F. Reg                              
                        </th>
                      @endif
                    @endforeach()   
                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="p3")
                        <th>
                          Responsable
                        </th>                                  
                      @endif
                    @endforeach()

                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="p4")
                        <th>
                         Evaluación                         
                        </th>
                      @endif
                    @endforeach()

                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="p5")
                        <th>
                          Próxima Cita                              
                        </th>
                      @endif
                    @endforeach()

                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="p6")
                        <th>
                          Diagnóstico                               
                        </th>
                      @endif
                    @endforeach()
                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="p7")
                        <th>
                          Patología                               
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
                        @if($k=="p1")
                        <td>
                          {{ $item->serie}}                                
                        </td>  
                        @endif
                      @endforeach()   

                      @foreach($option as $k)
                        @if($k=="p2")
                        <td>
                          @if( !is_null($item->fechr)) 
                            {{\Carbon\Carbon::parse($item->fechr)->format('d-m-Y')}}                 
                          @endif            
                        </td>
                        @endif
                      @endforeach()     
                      
                      @foreach($option as $k)
                        @if($k=="p3")
                          <td>
                            {{ $item->resp}}                                
                          </td>    
                        @endif
                      @endforeach() 
                      
                      @foreach($option as $k)  
                        @if($k=="p4")   
                          <td>                           
                            {{ $item->eval }}                                
                          </td>   
                        @endif
                      @endforeach() 

                      @foreach($option as $k)  
                        @if($k=="p5")
                          <td>
                            @if( !is_null($item->prcita)) 
                              {{\Carbon\Carbon::parse($item->prcita)->format('d-m-Y')}}
                            @endif    
                          </td>
                        @endif
                      @endforeach() 
                        
                      @foreach($option as $k)   
                        @if($k=="p6")
                          <td>
                            {{ $item->nombre}}                                
                          </td> 
                        @endif
                      @endforeach() 
                       @foreach($option as $k)   
                        @if($k=="p7")
                          <td>
                            {{ $item->patologia}}                                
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
