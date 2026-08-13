@extends('layouts.layouts')

@section('title', 'SISGA | Reporte Personalizado Catálago de Ganado')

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
                          @if($k=="option1")
                            <th>
                              Serie
                            </th>                                  
                          @endif
                        @endforeach()

                        <!--Recorremos el array -->   
                        @foreach($option as $k)
                        <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                          @if($k=="option2")
                            <th>
                              Raza                                
                            </th>
                          @endif
                        @endforeach()   
                        <!--Recorremos el array -->   
                        @foreach($option as $k)
                        <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                          @if($k=="option3")
                            <th>
                              F. Nac
                            </th>                                  
                          @endif
                        @endforeach()

                        <!--Recorremos el array -->   
                        @foreach($option as $k)
                        <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                          @if($k=="option4")
                            <th>
                              Sexo                              
                            </th>
                          @endif
                        @endforeach()

                        <!--Recorremos el array -->   
                        @foreach($option as $k)
                        <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                          @if($k=="option5")
                            <th>
                              Tipología                                
                            </th>
                          @endif
                        @endforeach()

                        <!--Recorremos el array -->   
                        @foreach($option as $k)
                        <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                          @if($k=="option6")
                            <th>
                              Cod. Madre                                
                            </th>
                          @endif
                        @endforeach()

                        <!--Recorremos el array -->   
                        @foreach($option as $k)
                        <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                          @if($k=="option7")
                            <th>
                              Cod. Padre                                
                            </th>
                          @endif
                        @endforeach()

                        <!--Recorremos el array -->   
                        @foreach($option as $k)
                        <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                          @if($k=="option8")
                            <th>
                              F. Registro                                
                            </th>  
                          @endif
                        @endforeach()

                        <!--Recorremos el array -->   
                        @foreach($option as $k)
                        <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                          @if($k=="option9")
                            <th>
                              P. Nac                                
                            </th>
                          @endif
                        @endforeach()

                        <!--Recorremos el array -->   
                        @foreach($option as $k)
                        <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                          @if($k=="option10")
                            <th>
                              Ult. Pesaje                                
                            </th>
                          @endif
                        @endforeach()

                        <!--Recorremos el array -->   
                        @foreach($option as $k)
                        <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                          @if($k=="option11")
                            <th>
                              F. Destete                                
                            </th>
                          @endif
                        @endforeach()

                        <!--Recorremos el array -->   
                        @foreach($option as $k)
                        <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                          @if($k=="option12")
                            <th>
                              P. Destete                                
                            </th>
                          @endif
                        @endforeach()

                        <!--Recorremos el array -->   
                        @foreach($option as $k)
                        <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                          @if($k=="option13")
                            <th>
                              Lote                                
                            </th>
                          @endif
                        @endforeach()

                        <!--Recorremos el array -->   
                        @foreach($option as $k)
                        <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                          @if($k=="option14")
                            <th>
                              P. Actual                                
                            </th>
                          @endif
                        @endforeach()
                            <th>
                              Observ
                            </th>
                    </tr>
                    @foreach($reportGanaderia as $item)
                        <tr>
                            <!--Recorremos el array -->   
                            @foreach($option as $k)
                            <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                              @if($k=="option1")
                              <td>
                                {{ $item->serie}}                                
                              </td>  
                              @endif
                            @endforeach()   

                            @foreach($option as $k)
                              @if($k=="option2")
                              <td>
                                {{ $item->nombreraza}}                                
                              </td>
                              @endif
                            @endforeach()     
                        
                            @foreach($option as $k)
                              @if($k=="option3")
                                <td>
                                  @if( !is_null($item->fnac)) 
                                    {{\Carbon\Carbon::parse( $item->fnac)->format('d-m-Y')}}              
                                  @endif              
                                </td>    
                              @endif
                            @endforeach() 
                        
                            @foreach($option as $k)  
                              @if($k=="option4")   
                                <td>                           
                                  {!!$item->sexo?"M":"H"!!}                                
                                </td>   
                              @endif
                            @endforeach() 

                            @foreach($option as $k)  
                              @if($k=="option5")
                                <td>
                                  {{ $item->nomenclatura }}                                
                                </td>
                              @endif
                            @endforeach() 
                              
                            @foreach($option as $k)   
                              @if($k=="option6")
                                <td>
                                  {{ $item->codmadre }}                                
                                </td> 
                              @endif
                            @endforeach() 
                              
                            @foreach($option as $k)  
                              @if($k=="option7")
                                <td>
                                  {{ $item->codpadre}}                                
                                </td> 
                              @endif
                            @endforeach() 
                              
                              @foreach($option as $k)  
                                @if($k=="option8")
                                  <td>
                                    @if( !is_null($item->fecr)) 
                                    {{\Carbon\Carbon::parse($item->fecr)->format('d-m-Y')}}
                                    @endif
                                  </td>                                   
                                @endif
                              @endforeach() 
                              
                              @foreach($option as $k)  
                                @if($k=="option9")
                                  <td>
                                    {{ $item->pesoi}}                                
                                  </td> 
                                @endif
                              @endforeach() 
                              
                              @foreach($option as $k)  
                                @if($k=="option10")
                                  <td>
                                    @if( !is_null($item->fulpes)) 
                                      {{\Carbon\Carbon::parse($item->fulpes)->format('d-m-Y')}}                 
                                    @endif  
                                  </td> 
                                @endif
                              @endforeach() 
                          
                              @foreach($option as $k)  
                                @if($k=="option11")
                                  <td>
                                    @if( !is_null($item->fecdes)) 
                                      {{\Carbon\Carbon::parse($item->fecdes)->format('d-m-Y')}}                 
                                    @endif  
                                  </td> 
                                @endif
                              @endforeach() 
                          
                              @foreach($option as $k)  
                                @if($k=="option12")
                                  <td>
                                    {{ $item->pesodestete}}                                
                                  </td> 
                                @endif
                              @endforeach() 
                          
                              @foreach($option as $k)  
                                @if($k=="option13")
                                  <td>
                                    {{ $item->nombrelote}}                                
                                  </td> 
                                @endif
                              @endforeach() 
                      
                              @foreach($option as $k)  
                                @if($k=="option14")
                                  <td>
                                    {{ $item->pesoactual}}                                
                                  </td> 
                                @endif
                              @endforeach()
                                <td>
                                    
                                </td>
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
