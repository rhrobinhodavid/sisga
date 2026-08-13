<?php

namespace App\Exports;

//use Maatwebsite\Excel\Concerns\FromQuery;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithProperties;

use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeExport;
use Maatwebsite\Excel\Events\BeforeWriting;
use Maatwebsite\Excel\Events\BeforeSheet;
use Illuminate\Contracts\Queue\ShouldQueue;


class PersonReprodPalpaciones implements FromView, ShouldQueue
{
    use Exportable;

    public function __construct($nombrefinca,$reporteReproducion,$fechadereporte,$cantregistro, $option,$indicador){
        
        $this->nombrefinca          = $nombrefinca;
        $this->reporteReproducion   = $reporteReproducion;
        $this->fechadereporte       = $fechadereporte;
        $this->cantregistro         = $cantregistro;
        $this->option               = $option;
        $this->indicador            = $indicador; 
    }

    public function view(): View
    {
        return view('reports.xls.person_repro_palpaciones', [
            'reporteReproducion'    => $this->reporteReproducion,
            'nombrefinca'           => $this->nombrefinca,
            'fechadereporte'        => $this->fechadereporte,
            'cantregistro'          => $this->cantregistro,
            'option'                => $this->option,
            'indicador'             => $this->indicador,
        ]);
    }
}
