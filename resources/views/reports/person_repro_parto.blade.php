@extends('layouts.layouts')

@section('title', 'SISGA | Reporte Personalizado - Reproducción Partos ')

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
                        @if($k=="pa1")
                          <th>
                            Serie
                          </th>                                  
                        @endif
                      @endforeach()

                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pa2")
                          <th>
                           Tipología                            
                          </th>
                        @endif
                      @endforeach()   
                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pa3")
                          <th>
                            Estado
                          </th>                                  
                        @endif
                      @endforeach()

                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pa4")
                          <th>
                           Edad                       
                          </th>
                        @endif
                      @endforeach()

                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pa5")
                          <th>
                            F.U. Parto                         
                          </th>
                        @endif
                      @endforeach()

                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pa6")
                          <th>
                            F. Parto                               
                          </th>
                        @endif
                      @endforeach()
                     
                      <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pa8")
                          <th>
                            Cría 1                            
                          </th>
                        @endif
                      @endforeach()

                       <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pa9")
                          <th>
                            Cría 2                             
                          </th>
                        @endif
                      @endforeach()

                       <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pa10")
                          <th>
                            Obs. Parto
                          </th>
                        @endif
                      @endforeach()

                       <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pa11")
                          <th>
                            IERP                               
                          </th>
                        @endif
                      @endforeach()

                       <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pa12")
                          <th>
                            Condición
                          </th>
                        @endif
                      @endforeach()
                       <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pa13")
                          <th>
                            Causa M                           
                          </th>
                        @endif
                      @endforeach()
                       <!--Recorremos el array -->   
                      @foreach($option as $k)
                      <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                        @if($k=="pa14")
                          <th>
                           Obs. Muerte                         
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
                              @if($k=="pa1")
                              <td>
                                {{ $item->serie}}                                
                              </td>  
                              @endif
                            @endforeach()   

                            @foreach($option as $k)
                              @if($k=="pa2")
                              <td>
                                {{ $item->tipo}}                                
                              </td>
                              @endif
                            @endforeach()     
                            
                            @foreach($option as $k)
                              @if($k=="pa3")
                                <td>
                                  {{ $item->estado}}                                
                                </td>    
                              @endif
                            @endforeach() 
                            
                            @foreach($option as $k)  
                              @if($k=="pa4")   
                                <td>                           
                                  {{ $item->edad }}                                
                                </td>   
                              @endif
                            @endforeach() 

                            @foreach($option as $k)  
                              @if($k=="pa5")
                                <td>
                                  @if( !is_null($item->fecup)) 
                                  {{\Carbon\Carbon::parse($item->fecup)->format('d-m-Y')}}
                                  @endif
                                </td>
                              @endif
                            @endforeach() 
                              
                            @foreach($option as $k)   
                              @if($k=="pa6")
                                <td>
                                  @if( !is_null($item->fecpar)) 
                                    {{\Carbon\Carbon::parse($item->fecpar)->format('d-m-Y')}}
                                  @endif
                                </td> 
                              @endif
                            @endforeach() 
                           
                            @foreach($option as $k)   
                              @if($k=="pa8")
                                <td>
                                  {{ $item->becer}} 
                                   
                                  @if(($item->sexo==null) && ($item->sexo==0))
                                  H
                                  @else
                                  M
                                  @endif                               
                                </td> 
                              @endif
                            @endforeach() 
                            @foreach($option as $k)   
                              @if($k=="pa9")
                                <td>
                                  {{ $item->becer1}} 
                                 @if(($item->sexo1==null) && ($item->sexo1==0))
                                  H
                                  @else
                                  M
                                  @endif   
                                 </td> 
                              @endif
                            @endforeach() 
                            @foreach($option as $k)   
                              @if($k=="pa10")
                                <td>
                                  {!!$item->obspar==null?$item->obspar1:$item->obspar !!}                                
                                </td> 
                              @endif
                            @endforeach() 
                            @foreach($option as $k)   
                              @if($k=="pa11")
                                <td>
                                  {{$item->ientpar}}                            
                                </td> 
                              @endif
                            @endforeach()

                            @foreach($option as $k)   
                              @if($k=="pa12")
                                <td>
                                  {!!$item->marcabec1==null?$item->marcabec2:$item->marcabec1!!}                           
                                </td> 
                              @endif
                            @endforeach()  
                            @foreach($option as $k)   
                              @if($k=="pa13")
                                <td>
                                  {!!$item->causanm==null?$item->causanm1:$item->causanm!!}                           
                                </td> 
                              @endif
                            @endforeach()  
                            @foreach($option as $k)   
                              @if($k=="pa14")
                                <td>
                                  {!!$item->obsernm==null?$item->obsernm1:$item->obsernm!!}                           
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
