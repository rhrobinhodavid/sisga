@extends('layouts.layouts')

@section('title', 'SISGA | Reporte Series Próximas a Palpar (Post-Servicio)')

@section('content')
<div>
    <table class="table table-bordered table-body">
       <tbody>
            @foreach($palpacionPostParto as $item)
            <tr>
                <td style="text-align:center; width: 3%;"> 
                    {{$loop->iteration}}
                </td>
                <td style="text-align:center; width: 10%;"> 
                    {{$item->serie}}
                </td>
                <td style="text-align:center; width: 6%;">
                    {{$item->snro}}
                </td>
                <td style="text-align:center; width: 6%;">
                    {{$item->nparto}}
                </td>
                <td style="text-align:center; width: 6%;">
                    {{$item->abort}}
                </td>
                <td style="text-align:center; width: 9%;">
                    @if( !is_null($item->fecup)) 
                        {{\Carbon\Carbon::parse($item->fecup)->format('d-m-Y')}}
                    @endif
                </td>
                <td style="text-align:center; width: 10%;">
                    @if( !is_null($item->fecha)) 
                        {{\Carbon\Carbon::parse($item->fecha)->format('d-m-Y')}}
                    @endif
                </td>
                <td style="text-align:center; width: 10%;">
                    {{$item->toro}}
                    {{$item->paju}}
                </td>
                 <td style="text-align:center; width: 10%;">
                    @if( !is_null($item->fechr)) 
                        {{\Carbon\Carbon::parse($item->fechr)->format('d-m-Y')}}
                    @endif
                </td>
                 <td style="text-align:center; width: 12%;">
                    {{$item->eval}}
                </td>
                <td style="text-align:center; width: 12%;">
                    {{$item->nombre}}
                </td>
                <td style="text-align:center; width: 10%;">
                    {{$item->prcita}}
                </td>
            </tr>  
          @endforeach()                                        
        </tbody>   
    </table>
</div> 
<div style="page-break-after: always;"></div>
<div class="row">
    <div class="resumen-data">
        <label class="content-resumen-data">Cant. registro: {{$cantregistro}} </label>
        <br>
    </div>
</div>     
@stop
