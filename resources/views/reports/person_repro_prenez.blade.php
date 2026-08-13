@extends('layouts.layouts')

@section('title', 'SISGA | Reporte Personalizado - Reproducción Preñez ')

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
                      @if($k=="pre1")
                        <th>
                          Serie
                        </th>                                  
                      @endif
                    @endforeach()

                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="pre2")
                        <th>
                          F. Reg                              
                        </th>
                      @endif
                    @endforeach()   
                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="pre3")
                        <th>
                          F. Preñez
                        </th>                                  
                      @endif
                    @endforeach()

                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="pre4")
                        <th>
                         F. Servicio                       
                        </th>
                      @endif
                    @endforeach()

                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="pre5")
                        <th>
                          Paju                            
                        </th>
                      @endif
                    @endforeach()

                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="pre6")
                        <th>
                          Resp                               
                        </th>
                      @endif
                    @endforeach()
                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="pre7")
                        <th>
                          IEDA                               
                        </th>
                      @endif
                    @endforeach()

                     <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="pre8")
                        <th>
                          IEP                               
                        </th>
                      @endif
                    @endforeach()

                     <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="pre9")
                        <th>
                          F. Apróx. Parto                              
                        </th>
                      @endif
                    @endforeach()

                     <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="pre10")
                        <th>
                          Tiempo de Preñez                            
                        </th>
                      @endif
                    @endforeach()

                     <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="pre11")
                        <th>
                          Toro Temp.                               
                        </th>
                      @endif
                    @endforeach()

                     <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="pre12")
                        <th>
                          Método de Preñez                           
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
                        @if($k=="pre1")
                        <td>
                          {{ $item->serie}}                                
                        </td>  
                        @endif
                      @endforeach()   

                      @foreach($option as $k)
                        @if($k=="pre2")
                        <td>
                          @if( !is_null($item->fregp)) 
                            {{\Carbon\Carbon::parse($item->fregp)->format('d-m-Y')}}
                          @endif
                        </td>
                        @endif
                      @endforeach()     
                      
                      @foreach($option as $k)
                        @if($k=="pre3")
                          <td>
                            @if( !is_null($item->fepre)) 
                            {{\Carbon\Carbon::parse($item->fepre)->format('d-m-Y')}}
                            @endif
                          </td>    
                        @endif
                      @endforeach() 
                      
                      @foreach($option as $k)  
                        @if($k=="pre4")   
                          <td>                         
                          @if( !is_null($item->fecser))  
                            {{\Carbon\Carbon::parse($item->fecser)->format('d-m-Y')}}
                          @endif
                          </td>   
                        @endif
                      @endforeach() 

                      @foreach($option as $k)  
                        @if($k=="pre5")
                          <td>
                            {{ $item->toropaj }}                                
                          </td>
                        @endif
                      @endforeach() 
                        
                      @foreach($option as $k)   
                        @if($k=="pre6")
                          <td>
                            {{ $item->nomi}}                                
                          </td> 
                        @endif
                      @endforeach() 
                      @foreach($option as $k)   
                        @if($k=="pre7")
                          <td>
                            {{ $item->intdiaabi}}                                
                          </td> 
                        @endif
                      @endforeach() 
                      @foreach($option as $k)   
                        @if($k=="pre8")
                          <td>
                            {{ $item->intestpar}}                                
                          </td> 
                        @endif
                      @endforeach() 
                      @foreach($option as $k)   
                        @if($k=="pre9")
                          <td>
                            @if( !is_null($item->fecap))
                              {{\Carbon\Carbon::parse($item->fecap)->format('d-m-Y')}}            
                            @endif             
                          </td> 
                        @endif
                      @endforeach() 
                      @foreach($option as $k)   
                        @if($k=="pre10")
                          <td>
                            {!!$item->dias_prenez==null? $item->mesespre." M" : $item->dias_prenez." D"!!}                                
                          </td> 
                        @endif
                      @endforeach() 
                      @foreach($option as $k)   
                        @if($k=="pre11")
                          <td>
                            {{$item->torotemp}}                            
                          </td> 
                        @endif
                      @endforeach()

                      @foreach($option as $k)   
                        @if($k=="pre12")
                          <td>
                            {{$item->metodo}}                            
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
