@extends('layouts.layouts')

@section('title', 'SISGA | Reporte Comportamiento Anual de Nacimiento')

@section('content')
<div>
    <table class="table table-bordered table-body">
        <tbody>
            @foreach($RegisterYearAll as $anho)
            <tr style="text-align: center;">
                <td style="width: 10%;">
                    {{$anho->year}}
                </td>
                <td style="width: 10%;">
                    @foreach($prenezAnuales as $prenez)
                      @if($prenez->anhoprenez == $anho->year)
                        {{$prenez->cantPrenez}}  
                      @endif
                    @endforeach
                </td>
                <td style="width: 10%;">
                    @foreach($partosAnuales as $partos)
                      @if($partos->anhoparto == $anho->year)
                        {{$partos->cantPartos}}  
                      @endif
                    @endforeach
                  </td>
              <td style="width: 10%;">
                @foreach($partosNcAnuales as $partosnc)
                  @if($partosnc->anhopartonc == $anho->year)
                    {{$partosnc->cantPartosnc}}  
                  @endif
                @endforeach
              </td>
              <td style="width: 10%;">
                @foreach($abortosAnuales as $abortos)
                  @if($abortos->anhoaborto == $anho->year)
                    {{$abortos->cantAbortos}}  
                  @endif
                @endforeach
              </td>
            </tr>
           @endforeach                                    
        </tbody>
    </table>
</div> 
<div style="page-break-after: always;"></div>
<div class="row">
    <div class="resumen-data">
        <label class="content-resumen-data">Cant. registro: {{$cantregistro}} </label>
        <label class="content-resumen-data">Promedio Nacimiento x año: {{$promNac}}</label>
        <br>
    </div>
</div>     
@stop
