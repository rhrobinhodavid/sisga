@extends('layouts.layouts')

@section('title', 'SISGA | Reporte Personalizado - Reproducción Abortos ')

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
                      @if($k=="a1")
                        <th>
                          Serie
                        </th>                                  
                      @endif
                    @endforeach()

                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="a2")
                        <th>
                         Fecha Aborto                        
                        </th>
                      @endif
                    @endforeach()   
                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="a3")
                        <th>
                          Causa
                        </th>                                  
                      @endif
                    @endforeach()

                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="a4")
                        <th>
                         Días de Preñez                      
                        </th>
                      @endif
                    @endforeach()

                    <!--Recorremos el array -->   
                    @foreach($option as $k)
                    <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                      @if($k=="a5")
                        <th>
                         Observación                        
                        </th>
                      @endif
                    @endforeach()
                      <th>
                        Observ
                      </th>
                  </tr>
                  @foreach($reporteReproducion as $item)
                      <tr>
                        <!--Recorremos el array -->   
                        @foreach($option as $k)
                        <!--Comparamos si una de las opciones de igual a la primera para mostrar-->
                          @if($k=="a1")
                          <td>
                            {{ $item->serie}}                                
                          </td>  
                          @endif
                        @endforeach()   

                        @foreach($option as $k)
                          @if($k=="a2")
                          <td>
                            @if( !is_null($item->fecr)) 
                              {{\Carbon\Carbon::parse($item->fecr)->format('d-m-Y')}}                            
                            @endif   
                          </td>
                          @endif
                        @endforeach()     
                        
                        @foreach($option as $k)
                          @if($k=="a3")
                            <td>
                              {{ $item->causa}}                                
                            </td>    
                          @endif
                        @endforeach() 
                        
                        @foreach($option as $k)  
                          @if($k=="a4")   
                            <td>                           
                              {{ $item->diap }}                                
                            </td>   
                          @endif
                        @endforeach() 

                        @foreach($option as $k)  
                          @if($k=="a5")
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
